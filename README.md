# SolarWatch MVP

Plataforma web de monitorização energética do pavilhão municipal (Gestão de Projetos 2026/27, Grupo L: Samuel Ferreira e Miguel Mota).
Laravel, Eloquent, SQLite por omissão (MariaDB possível mudando o .env). Os dados vêm de um simulador do inversor e do contador.

## Requisitos
PHP 8.2 ou superior (com as extensões sqlite3, mbstring, xml, curl), Composer e ligação à internet na primeira instalação.

## Instalar
```
bash instalar.sh
cd solarwatch
php artisan serve
```
Se a porta 8000 estiver ocupada: `php artisan serve --port=8001`.
Noutro terminal, dentro de `solarwatch`, deixar a correr o agendador (grava uma leitura simulada por minuto e verifica alertas a cada 5 minutos):
```
php artisan schedule:work
```

## Contas de teste
| Perfil | E-mail | Palavra-passe |
|---|---|---|
| Administrador técnico | admin@solarwatch.test | password |
| Responsável do pavilhão | responsavel@solarwatch.test | password |

## O que faz (histórias US01 a US14)
- Login e perfis: o responsável não abre a Configuração (403).
- Dashboard: produção, consumo, autoconsumo e energia para a rede em kW, energia de hoje em kWh, gráfico das últimas 24 h, atualização a cada 30 s.
- Histórico por dia e por mês, com gráfico e navegação anterior e seguinte.
- Exportação CSV de um intervalo de datas (UTF-8, separador «;», vírgula decimal).
- Alertas por e-mail quando deixam de chegar dados ou a produção está abaixo do limite entre as 10h e as 15h. Lista de alertas na plataforma. Limites configuráveis pelo administrador.

Os e-mails vão para o ficheiro `storage/logs/laravel.log` (MAIL_MAILER=log). Para envio real falta configurar SMTP (US17, no backlog).

## Como provar os alertas
1. Simular uma falha do inversor: `php artisan simular:tick --falha`
2. Verificar: `php artisan alertas:verificar --forcar`
3. Ver o alerta em `/alertas` e o e-mail em `storage/logs/laravel.log`.
4. Para o alerta de falta de dados: parar o `schedule:work`, pôr «minutos sem dados» a 5 em `/configuracao`, esperar 6 minutos e correr `php artisan alertas:verificar`.

## Estrutura
- `routes/web.php`: rotas e lógica das páginas (login, dashboard, histórico, CSV, alertas, configuração).
- `routes/console.php`: comandos `simular:tick`, `simular:historico`, `alertas:verificar` e o agendador.
- `app/Models`, `database/migrations`, `database/seeders`, `resources/views`.

## Fora do MVP (backlog)
Vista anual, relatório mensal em PDF por e-mail, SMTP real, recuperação de palavra-passe, ecrã público e leitura Modbus do equipamento real.
