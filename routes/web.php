<?php

use App\Models\Alerta;
use App\Models\Edificio;
use App\Models\Leitura;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('login'))->name('login');

    Route::post('/login', function (Request $request) {
        $dados = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($dados)) {
            return back()->withErrors(['email' => 'Credenciais inválidas.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect('/');
    });
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->middleware('auth');

Route::middleware('auth')->group(function () {
    $soAdministrador = fn () => abort_unless(Auth::user()->perfil === 'administrador', 403);

    Route::get('/', fn () => view('dashboard', ['edificio' => Edificio::firstOrFail()]));

    Route::get('/dados/atual', function () {
        $edificio = Edificio::firstOrFail();
        $serie = $edificio->leituras()
            ->where('medido_em', '>=', now()->subHours(24))
            ->orderBy('medido_em')
            ->get();
        $ultima = $serie->last();
        $hoje = $edificio->leituras()->where('medido_em', '>=', today())->get();
        $producaoHoje = $hoje->sum('producao_kw') * 0.25;
        $consumoHoje = $hoje->sum('consumo_kw') * 0.25;
        $autoconsumoHoje = $hoje->sum(fn ($l) => min($l->producao_kw, $l->consumo_kw)) * 0.25;

        return response()->json([
            'atualizado_em' => $ultima?->medido_em->format('H:i'),
            'minutos_atraso' => $ultima ? (int) abs($ultima->medido_em->diffInMinutes(now())) : null,
            'producao_kw' => $ultima?->producao_kw,
            'consumo_kw' => $ultima?->consumo_kw,
            'autoconsumo_kw' => $ultima ? min($ultima->producao_kw, $ultima->consumo_kw) : null,
            'rede_kw' => $ultima ? max($ultima->producao_kw - $ultima->consumo_kw, 0) : null,
            'importada_kw' => $ultima ? max($ultima->consumo_kw - $ultima->producao_kw, 0) : null,
            'producao_hoje_kwh' => round($producaoHoje, 1),
            'consumo_hoje_kwh' => round($consumoHoje, 1),
            'autoconsumo_hoje_pct' => $producaoHoje > 0 ? round($autoconsumoHoje / $producaoHoje * 100) : 0,
            'alertas_abertos' => Alerta::whereNull('resolvido_em')->count(),
            'rotulos' => $serie->map(fn ($l) => $l->medido_em->format('H:i'))->values(),
            'producao' => $serie->pluck('producao_kw')->values(),
            'consumo' => $serie->pluck('consumo_kw')->values(),
        ]);
    });

    Route::get('/historico', function (Request $request) {
        $request->validate([
            'vista' => ['nullable', 'in:dia,mes'],
            'data' => ['nullable', 'date'],
        ]);

        $vista = $request->query('vista', 'dia');
        $data = Carbon::parse($request->query('data', today()->toDateString()));
        $inicio = $vista === 'dia' ? $data->copy()->startOfDay() : $data->copy()->startOfMonth();
        $fim = $vista === 'dia' ? $data->copy()->endOfDay() : $data->copy()->endOfMonth();

        $grupos = Leitura::whereBetween('medido_em', [$inicio, $fim])
            ->orderBy('medido_em')
            ->get()
            ->groupBy(fn ($l) => $vista === 'dia' ? $l->medido_em->format('H').'h' : $l->medido_em->format('d/m'));

        $producao = $grupos->map(fn ($g) => round($g->sum('producao_kw') * 0.25, 1));
        $consumo = $grupos->map(fn ($g) => round($g->sum('consumo_kw') * 0.25, 1));

        return view('historico', [
            'vista' => $vista,
            'data' => $data,
            'titulo' => $vista === 'dia' ? $data->format('d/m/Y') : $data->format('m/Y'),
            'anterior' => ($vista === 'dia' ? $data->copy()->subDay() : $data->copy()->subMonth())->toDateString(),
            'seguinte' => ($vista === 'dia' ? $data->copy()->addDay() : $data->copy()->addMonth())->toDateString(),
            'rotulos' => $grupos->keys()->values(),
            'producao' => $producao->values(),
            'consumo' => $consumo->values(),
            'totalProducao' => round($producao->sum(), 1),
            'totalConsumo' => round($consumo->sum(), 1),
            'de' => $inicio->toDateString(),
            'ate' => $fim->toDateString(),
        ]);
    });

    Route::get('/historico/exportar', function (Request $request) {
        $dados = $request->validate([
            'de' => ['required', 'date'],
            'ate' => ['required', 'date', 'after_or_equal:de'],
        ]);

        $leituras = Leitura::whereBetween('medido_em', [
            Carbon::parse($dados['de'])->startOfDay(),
            Carbon::parse($dados['ate'])->endOfDay(),
        ])->orderBy('medido_em')->get();

        $numero = fn ($v) => str_replace('.', ',', (string) round($v, 2));

        return response()->streamDownload(function () use ($leituras, $numero) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            fputcsv($f, ['data_hora', 'producao_kw', 'consumo_kw', 'autoconsumo_kw', 'energia_para_rede_kw'], ';', '"', '');
            foreach ($leituras as $l) {
                fputcsv($f, [
                    $l->medido_em->format('Y-m-d H:i'),
                    $numero($l->producao_kw),
                    $numero($l->consumo_kw),
                    $numero(min($l->producao_kw, $l->consumo_kw)),
                    $numero(max($l->producao_kw - $l->consumo_kw, 0)),
                ], ';', '"', '');
            }
            fclose($f);
        }, 'solarwatch_'.$dados['de'].'_'.$dados['ate'].'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    });

    Route::get('/alertas', fn () => view('alertas', ['alertas' => Alerta::latest()->limit(50)->get()]));

    Route::get('/configuracao', function () use ($soAdministrador) {
        $soAdministrador();

        return view('configuracao', ['edificio' => Edificio::firstOrFail()]);
    });

    Route::post('/configuracao', function (Request $request) use ($soAdministrador) {
        $soAdministrador();

        $dados = $request->validate([
            'limite_producao_kw' => ['required', 'numeric', 'min:0'],
            'minutos_sem_dados' => ['required', 'integer', 'min:5', 'max:1440'],
        ]);

        Edificio::firstOrFail()->update($dados);

        return redirect('/configuracao')->with('ok', 'Limites guardados.');
    });
});
