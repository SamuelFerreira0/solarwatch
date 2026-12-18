@extends('layout')

@section('conteudo')
<h1>{{ $edificio->nome }}</h1>
<p class="sub">Dados em tempo real. <span id="estado">A carregar...</span></p>

<div id="aviso" class="aviso" style="display:none"></div>

<div class="grelha">
    <div class="cartao"><div class="rotulo">Produção</div><div class="valor"><span id="producao">-</span> <small>kW</small></div></div>
    <div class="cartao"><div class="rotulo">Consumo</div><div class="valor"><span id="consumo">-</span> <small>kW</small></div></div>
    <div class="cartao"><div class="rotulo">Autoconsumo</div><div class="valor"><span id="autoconsumo">-</span> <small>kW</small></div></div>
    <div class="cartao"><div class="rotulo">Energia para a rede</div><div class="valor"><span id="rede">-</span> <small>kW</small></div></div>
</div>

<div class="grelha">
    <div class="cartao"><div class="rotulo">Produzido hoje</div><div class="valor"><span id="producaoHoje">-</span> <small>kWh</small></div></div>
    <div class="cartao"><div class="rotulo">Consumido hoje</div><div class="valor"><span id="consumoHoje">-</span> <small>kWh</small></div></div>
    <div class="cartao"><div class="rotulo">Autoconsumo hoje</div><div class="valor"><span id="autoconsumoPct">-</span> <small>%</small></div></div>
    <div class="cartao"><div class="rotulo">Alertas abertos</div><div class="valor"><a href="/alertas" style="color:inherit;text-decoration:none"><span id="alertas">-</span></a></div></div>
</div>

<div class="painel">
    <strong>Últimas 24 horas (kW)</strong>
    <canvas id="grafico" height="110"></canvas>
</div>
@endsection

@push('scripts')
<script>
    const grafico = new Chart(document.getElementById('grafico'), {
        type: 'line',
        data: { labels: [], datasets: [
            { label: 'Produção', data: [], borderColor: '#e8912d', backgroundColor: 'rgba(232,145,45,.15)', fill: true, pointRadius: 0, tension: .3 },
            { label: 'Consumo', data: [], borderColor: '#2c6a8f', pointRadius: 0, tension: .3 }
        ]},
        options: { scales: { x: { ticks: { maxTicksLimit: 12 } }, y: { beginAtZero: true } }, interaction: { intersect: false, mode: 'index' } }
    });

    const texto = (id, v) => document.getElementById(id).textContent = v === null || v === undefined ? '-' : String(v).replace('.', ',');

    async function atualizar() {
        const r = await fetch('/dados/atual', { headers: { 'Accept': 'application/json' } });
        if (!r.ok) return;
        const d = await r.json();
        texto('producao', d.producao_kw);
        texto('consumo', d.consumo_kw);
        texto('autoconsumo', d.autoconsumo_kw);
        texto('rede', d.rede_kw);
        texto('producaoHoje', d.producao_hoje_kwh);
        texto('consumoHoje', d.consumo_hoje_kwh);
        texto('autoconsumoPct', d.autoconsumo_hoje_pct);
        texto('alertas', d.alertas_abertos);
        document.getElementById('estado').textContent = d.atualizado_em
            ? 'Última leitura às ' + d.atualizado_em + ' (há ' + d.minutos_atraso + ' min).'
            : 'Ainda não há leituras.';
        const aviso = document.getElementById('aviso');
        if (d.minutos_atraso !== null && d.minutos_atraso > 30) {
            aviso.textContent = 'Os dados estão desatualizados há ' + d.minutos_atraso + ' minutos.';
            aviso.style.display = 'block';
        } else {
            aviso.style.display = 'none';
        }
        grafico.data.labels = d.rotulos;
        grafico.data.datasets[0].data = d.producao;
        grafico.data.datasets[1].data = d.consumo;
        grafico.update();
    }

    atualizar();
    setInterval(atualizar, 30000);
</script>
@endpush
