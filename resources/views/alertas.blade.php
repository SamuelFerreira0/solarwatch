@extends('layout')

@section('conteudo')
<h1>Alertas</h1>
<p class="sub">Os alertas são enviados por e-mail quando abrem.</p>

<div class="painel">
    @if ($alertas->isEmpty())
        <p>Ainda não há alertas.</p>
    @else
        <table>
            <tr><th>Data</th><th>Tipo</th><th>Mensagem</th><th>Estado</th></tr>
            @foreach ($alertas as $a)
                <tr>
                    <td>{{ $a->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $a->tipo === 'sem_dados' ? 'Sem dados' : 'Produção baixa' }}</td>
                    <td>{{ $a->mensagem }}</td>
                    <td>
                        @if ($a->resolvido_em)
                            <span class="etiqueta fechado">Resolvido {{ $a->resolvido_em->format('d/m H:i') }}</span>
                        @else
                            <span class="etiqueta aberto">Aberto</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
    @endif
</div>
@endsection
