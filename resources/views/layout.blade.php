<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SolarWatch</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        :root { --navy: #0f2a43; --azul: #2c6a8f; --laranja: #e8912d; --fundo: #f4f7fa; --borda: #d5dde5; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, "Segoe UI", sans-serif; background: var(--fundo); color: #1f2933; }
        header { background: var(--navy); color: #fff; display: flex; align-items: center; gap: 24px; padding: 0 24px; height: 56px; }
        header strong { font-size: 18px; margin-right: 12px; }
        header a { color: #cfe0ee; text-decoration: none; font-size: 14px; padding: 18px 0; }
        header a:hover, header a.ativo { color: #fff; border-bottom: 2px solid var(--laranja); }
        header form { margin-left: auto; display: flex; align-items: center; gap: 12px; font-size: 13px; }
        main { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        h1 { font-size: 22px; margin: 0 0 4px; color: var(--navy); }
        .sub { color: #5b6b7a; margin: 0 0 18px; font-size: 14px; }
        .grelha { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 18px; }
        .cartao { background: #fff; border: 1px solid var(--borda); border-radius: 8px; padding: 14px 16px; }
        .cartao .rotulo { font-size: 12px; color: #5b6b7a; text-transform: uppercase; letter-spacing: .04em; }
        .cartao .valor { font-size: 28px; font-weight: 700; color: var(--navy); margin-top: 4px; }
        .cartao .valor small { font-size: 14px; font-weight: 400; color: #5b6b7a; }
        .painel { background: #fff; border: 1px solid var(--borda); border-radius: 8px; padding: 16px; margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background: var(--navy); color: #fff; text-align: left; padding: 8px 10px; font-weight: 600; }
        td { padding: 8px 10px; border-bottom: 1px solid var(--borda); }
        label { display: block; font-size: 13px; margin: 10px 0 4px; color: #3d4b59; }
        input[type=email], input[type=password], input[type=number], input[type=date] { width: 100%; padding: 8px 10px; border: 1px solid var(--borda); border-radius: 6px; font-size: 14px; }
        button, .botao { background: var(--azul); color: #fff; border: 0; border-radius: 6px; padding: 8px 14px; font-size: 14px; cursor: pointer; text-decoration: none; display: inline-block; }
        button.claro { background: transparent; color: #cfe0ee; border: 1px solid #4a6a88; padding: 4px 10px; }
        .botao.sec { background: #fff; color: var(--azul); border: 1px solid var(--azul); }
        .barra { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 14px; }
        .erro { color: #b3261e; font-size: 13px; margin-top: 4px; }
        .ok { background: #e3f4e8; color: #1e6b36; padding: 8px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
        .aviso { background: #fdecea; color: #8a1c14; padding: 8px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
        .etiqueta { padding: 2px 8px; border-radius: 10px; font-size: 12px; }
        .aberto { background: #fdecea; color: #8a1c14; }
        .fechado { background: #e3f4e8; color: #1e6b36; }
        .centro { max-width: 380px; margin: 80px auto; }
    </style>
</head>
<body>
@auth
    <header>
        <strong>SolarWatch</strong>
        <a href="/" class="{{ request()->is('/') ? 'ativo' : '' }}">Dashboard</a>
        <a href="/historico" class="{{ request()->is('historico*') ? 'ativo' : '' }}">Histórico</a>
        <a href="/alertas" class="{{ request()->is('alertas') ? 'ativo' : '' }}">Alertas</a>
        @if (auth()->user()->perfil === 'administrador')
            <a href="/configuracao" class="{{ request()->is('configuracao') ? 'ativo' : '' }}">Configuração</a>
        @endif
        <form method="POST" action="/logout">
            @csrf
            <span>{{ auth()->user()->name }}</span>
            <button type="submit" class="claro">Sair</button>
        </form>
    </header>
@endauth
<main>
    @yield('conteudo')
</main>
@stack('scripts')
</body>
</html>
