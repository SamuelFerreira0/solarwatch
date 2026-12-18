<?php

use App\Models\Alerta;
use App\Models\Edificio;
use App\Models\Leitura;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;

$valores = function (Carbon $t, bool $falha = false) {
    $h = $t->hour + $t->minute / 60;
    $nuvens = 0.55 + 0.45 * abs(sin($t->dayOfYear * 1.7));
    $sol = ($h > 7.5 && $h < 17.5) ? sin(M_PI * ($h - 7.5) / 10) : 0;
    $producao = max(0, 15 * 0.82 * $nuvens * $sol * (1 + mt_rand(-30, 30) / 1000));
    if ($falha) {
        $producao *= 0.03;
    }
    $consumo = 1.8 + 3 * max(0, sin(M_PI * ($h - 6) / 16)) + mt_rand(0, 60) / 100;

    return [round($producao, 2), round($consumo, 2)];
};

$fatia = fn (Carbon $t) => $t->copy()->minute(intdiv($t->minute, 15) * 15)->second(0);

Artisan::command('simular:historico {dias=7}', function ($dias) use ($valores, $fatia) {
    $edificio = Edificio::firstOrFail();
    $fim = $fatia(now());
    $linhas = [];
    for ($t = $fim->copy()->subDays((int) $dias); $t <= $fim; $t->addMinutes(15)) {
        [$p, $c] = $valores($t);
        $linhas[] = [
            'edificio_id' => $edificio->id,
            'medido_em' => $t->format('Y-m-d H:i:s'),
            'producao_kw' => $p,
            'consumo_kw' => $c,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
    foreach (array_chunk($linhas, 500) as $bloco) {
        Leitura::upsert($bloco, ['edificio_id', 'medido_em'], ['producao_kw', 'consumo_kw', 'updated_at']);
    }
    $this->info(count($linhas).' leituras gravadas.');
})->purpose('Gera histórico simulado do inversor e do contador');

Artisan::command('simular:tick {--falha}', function () use ($valores, $fatia) {
    $edificio = Edificio::firstOrFail();
    $t = $fatia(now());
    [$p, $c] = $valores($t, (bool) $this->option('falha'));
    Leitura::updateOrCreate(
        ['edificio_id' => $edificio->id, 'medido_em' => $t],
        ['producao_kw' => $p, 'consumo_kw' => $c]
    );
    $this->info($t->format('H:i').' produção '.$p.' kW, consumo '.$c.' kW');
})->purpose('Grava uma leitura simulada na janela de 15 minutos atual');

Artisan::command('alertas:verificar {--forcar}', function () {
    $emails = User::pluck('email')->all();
    foreach (Edificio::all() as $edificio) {
        $ultima = $edificio->leituras()->latest('medido_em')->first();
        $semDados = ! $ultima || $ultima->medido_em->lt(now()->subMinutes($edificio->minutos_sem_dados));
        $emHorasDeSol = $ultima && $ultima->medido_em->hour >= 10 && $ultima->medido_em->hour < 15;

        $problemas = [
            'sem_dados' => $semDados
                ? 'Não chegam dados do pavilhão há mais de '.$edificio->minutos_sem_dados.' minutos.'
                : null,
            'producao_baixa' => (! $semDados && ($emHorasDeSol || $this->option('forcar')) && $ultima->producao_kw < $edificio->limite_producao_kw)
                ? 'A produção está em '.$ultima->producao_kw.' kW, abaixo do limite de '.$edificio->limite_producao_kw.' kW.'
                : null,
        ];

        foreach ($problemas as $tipo => $mensagem) {
            $abertos = $edificio->alertas()->where('tipo', $tipo)->whereNull('resolvido_em');
            if ($mensagem && ! $abertos->exists()) {
                $edificio->alertas()->create(['tipo' => $tipo, 'mensagem' => $mensagem]);
                Mail::raw($edificio->nome."\n\n".$mensagem, function ($m) use ($emails) {
                    $m->to($emails)->subject('SolarWatch: alerta');
                });
                $this->warn($tipo.': '.$mensagem);
            }
            if (! $mensagem) {
                $abertos->update(['resolvido_em' => now()]);
            }
        }
    }
    $this->info('Verificação concluída.');
})->purpose('Verifica produção e chegada de dados e envia alertas por e-mail');

Schedule::command('simular:tick')->everyMinute();
Schedule::command('alertas:verificar')->everyFiveMinutes();
