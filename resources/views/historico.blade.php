@extends('layout')

@section('conteudo')
<h1>Histórico</h1>
<p class="sub">Energia produzida e consumida em kWh.</p>

<div class="barra">
    <a class="botao {{ $vista === 'dia' ? '' : 'sec' }}" href="/historico?vista=dia&data={{ $data->toDateString() }}">Diário</a>
    <a class="botao {{ $vista === 'mes' ? '' : 'sec' }}" href="/historico?vista=mes&data={{ $data->toDateString() }}">Mensal</a>
    <a class="botao sec" href="/historico?vista={{ $vista }}&data={{ $anterior }}">&larr;</a>
    <strong>{{ $titulo }}</strong>
    <a class="botao sec" href="/historico?vista={{ $vista }}&data={{ $seguinte }}">&rarr;</a>
    <a class="botao" style="margin-left:auto" href="/historico/exportar?de={{ $de }}&ate={{ $ate }}">Exportar CSV</a>
</div>

<div class="grelha">
    <div class="cartao"><div class="rotulo">Produzido no período</div><div class="valor">{{ number_format($totalProducao, 1, ',', ' ') }} <small>kWh</small></div></div>
    <div class="cartao"><div class="rotulo">Consumido no período</div><div class="valor">{{ number_format($totalConsumo, 1, ',', ' ') }} <small>kWh</small></div></div>
</div>

<div class="painel">
    @if ($rotulos->isEmpty())
        <p>Sem leituras neste período.</p>
    @else
        <canvas id="grafico" height="110"></canvas>
    @endif
</div>
@endsection

@push('scripts')
@if (! $rotulos->isEmpty())
<script>
    new Chart(document.getElementById('grafico'), {
        type: 'bar',
        data: {
            labels: @json($rotulos),
            datasets: [
                { label: 'Produção (kWh)', data: @json($producao), backgroundColor: '#e8912d' },
                { label: 'Consumo (kWh)', data: @json($consumo), backgroundColor: '#2c6a8f' }
            ]
        },
        options: { scales: { y: { beginAtZero: true } } }
    });
</script>
@endif
@endpush
