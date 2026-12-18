@extends('layout')

@section('conteudo')
<div class="centro">
    <h1>SolarWatch</h1>
    <p class="sub">Monitorização energética do pavilhão municipal</p>
    <form method="POST" action="/login" class="painel">
        @csrf
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email')<div class="erro">{{ $message }}</div>@enderror
        <label for="password">Palavra-passe</label>
        <input type="password" id="password" name="password" required>
        <p><button type="submit">Entrar</button></p>
    </form>
</div>
@endsection
