@extends('layout')

@section('conteudo')
<h1>Configuração</h1>
<p class="sub">{{ $edificio->nome }} ({{ $edificio->potencia_kwp }} kWp). Só o administrador técnico altera os limites dos alertas.</p>

@if (session('ok'))
    <div class="ok">{{ session('ok') }}</div>
@endif

<form method="POST" action="/configuracao" class="painel" style="max-width:420px">
    @csrf
    <label for="limite">Produção mínima entre as 10h e as 15h (kW)</label>
    <input type="number" step="0.1" min="0" id="limite" name="limite_producao_kw" value="{{ old('limite_producao_kw', $edificio->limite_producao_kw) }}" required>
    @error('limite_producao_kw')<div class="erro">{{ $message }}</div>@enderror
    <label for="minutos">Minutos sem dados até abrir alerta</label>
    <input type="number" min="5" max="1440" id="minutos" name="minutos_sem_dados" value="{{ old('minutos_sem_dados', $edificio->minutos_sem_dados) }}" required>
    @error('minutos_sem_dados')<div class="erro">{{ $message }}</div>@enderror
    <p><button type="submit">Guardar</button></p>
</form>
@endsection
