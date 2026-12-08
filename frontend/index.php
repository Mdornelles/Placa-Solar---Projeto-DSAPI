<?php
ini_set('session.use_strict_mode', '1');
session_name('ELEKEEPER_SESSION');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'secure' => false, 'samesite' => 'Lax']);
header('Cache-Control: no-store');
if (!session_start()) { http_response_code(500); exit('Erro ao iniciar sessão.'); }
if (empty($_SESSION['usuario_id'])) { header('Location: /login.html'); exit; }
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) { http_response_code(403); exit('Solicitação inválida.'); }
    $_SESSION = [];
    setcookie(session_name(), '', ['expires' => time()-3600, 'path' => '/', 'httponly' => true, 'secure' => false, 'samesite' => 'Lax']);
    if (!session_destroy()) { http_response_code(500); exit('Erro ao encerrar sessão.'); }
    header('Location: /login.html', true, 303); exit;
}
$nome = (string) ($_SESSION['nome'] ?? 'Usuário');
$csrf = $_SESSION['csrf'];
session_write_close();
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elekeeper Solar</title>
    <link rel="icon" type="image/png" href="./logo.png?v=12">
    <link rel="apple-touch-icon" href="./logo.png">
    <link rel="stylesheet" href="./index.css?v=13">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>try { document.documentElement.dataset.theme = localStorage.getItem('solar-theme') === 'light' ? 'light' : 'dark'; } catch (e) { }</script>
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="#overview"><img src="./logo.png" alt="" width="44" height="44">
            <div>Elekeeper <strong>Solar</strong><small>ENERGY MONITOR</small></div>
        </a>
        <p class="nav-label">MONITORAMENTO</p>
        <nav><a class="active" href="#overview"><i class="fa-solid fa-table-columns"></i> Visão geral</a><a
href="#production"><i class="fa-solid fa-chart-column"></i> Produção</a><a href="#impact"><i
class="fa-solid fa-leaf"></i> Sustentabilidade</a></nav>
        <p class="nav-label">CONTA</p>
        <nav><a href="#overview"><i class="fa-solid fa-user"></i> <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?></a></nav>
       <form method="post" action="./index.php">
           <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
           <button type="submit" style="width:100%;padding:12px;border:1px solid var(--border);border-radius:10px;background:var(--panel);color:var(--text);cursor:pointer"><i class="fa-solid fa-right-from-bracket"></i> Sair da conta</button>
       </form>
        <div class="sidebar-bottom"><i class="fa-solid fa-solar-panel"></i>
            <div>Energia inteligente<small>Monitoramento solar</small></div>
        </div>
    </aside>
    <main class="workspace" id="overview">
        <header class="topbar">
            <div class="top-title"><button class="menu-toggle" id="menu-toggle" aria-label="Abrir menu"
aria-expanded="false"><i class="fa-solid fa-bars"></i></button>
                <div><span class="eyebrow">PAINEL DE CONTROLE</span>
                    <h1>Visão geral</h1>
                </div>
            </div>
            <div class="actions"><span id="status-badge" class="status-badge" role="status"><span
class="status-dot"></span> Conectando...</span><button class="theme-toggle" id="theme-toggle"
aria-label="Alternar tema"><i id="theme-icon" class="fa-solid fa-sun"></i></button><button
id="btn-refresh"><i id="refresh-icon"
class="fa-solid fa-arrows-rotate"></i><span>Atualizar</span></button><a class="profile" href="#sidebar" aria-label="Conta conectada" title="<?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>"><i class="fa-solid fa-user"></i></a></div>
        </header>
        <section class="hero">
            <div><span class="eyebrow">ENERGIA RENOVÁVEL</span>
                <h2>Sua energia, seu futuro.</h2>
                <p>Acompanhe o desempenho da sua instalação solar em um só lugar.</p>
            </div><img src="./logo.png" alt="" width="130" height="130">
        </section>
        <section class="metrics" aria-label="Indicadores de geração">
            <article class="metric gold">
                <div class="metric-head"><span>Gerado hoje</span><i class="fa-solid fa-sun"></i></div>
                <div class="metric-value"><strong id="val-hoje">—</strong> <small class="energy-unit">kWh</small></div>
                <p>Produção diária na data informada pela API</p>
            </article>
            <article class="metric blue">
                <div class="metric-head"><span>Gerado no mês</span><i class="fa-solid fa-calendar-days"></i></div>
                <div class="metric-value"><strong id="val-mes">—</strong> <small class="energy-unit">kWh</small></div>
                <p>Acumulado do mês de referência</p>
            </article>
            <article class="metric green">
                <div class="metric-head"><span>Eletricidade total</span><i class="fa-solid fa-bolt"></i></div>
                <div class="metric-value"><strong id="val-total">—</strong> <small class="energy-unit">kWh</small></div>
                <p>Desde a instalação</p>
            </article>
        </section>
        <section class="panel" id="production">
            <div class="panel-heading">
                <div>
                    <h2>Geração de energia</h2>
                    <p>Histórico mensal de produção</p>
                </div><span class="period" id="period">—</span>
            </div>
            <div class="chart"><svg id="energy-chart" viewBox="0 0 720 280" role="img"
aria-label="Histórico mensal de energia" hidden></svg>
                <div class="chart-empty" id="chart-empty"><i class="fa-solid fa-chart-column"></i><strong>Histórico
                        indisponível</strong><span>Aguardando dados da API.</span></div>
            </div>
            <p class="chart-note" id="chart-note"></p>
        </section>
        <section class="impact" id="impact">
            
            <article class="panel finance-carousel" id="financeCarousel">

                <div class="metric-head">
                    <span id="financeTitle">Economia diária</span>
                    <i class="fa-solid fa-wallet"></i>
                </div>

                <div class="finance-content" id="financeContent">

                    <div class="impact-value" id="financeValue">
                        R$ —
                    </div>

                    <p id="financeDescription">
                        Carregando dados financeiros...
                    </p>

                </div>

                <div class="finance-indicators">

                    <button class="finance-dot active"
                            data-index="0"
                            aria-label="Economia diária">
                    </button>

                    <button class="finance-dot"
                            data-index="1"
                            aria-label="Economia mensal">
                    </button>

                    <button class="finance-dot"
                            data-index="2"
                            aria-label="Economia anual">
                    </button>

                </div>

            </article>

            <article class="panel">
                <div class="metric-head"><span>Impacto ambiental</span><i class="fa-solid fa-leaf"></i></div>
                <div class="impact-value">— <small>kg CO₂e</small></div>
                <p>Aguardando fator de emissão para o cálculo.</p>
            </article>
        </section>
        <footer><span>Data dos dados: <strong id="val-update">—</strong></span><span id="source-label">Elekeeper Solar ·
                Monitoramento de energia</span></footer>
    </main>
    <script>
        
        const API = 'http://localhost:3000/api/energy/summary';
        const $ = id => document.getElementById(id);
        const fmt = new Intl.NumberFormat('pt-BR', { maximumFractionDigits: 2, minimumFractionDigits: 2 });
        const number = v => typeof v === 'number' && Number.isFinite(v) ? fmt.format(v) : '—';
        function setStatus(text, state) { const badge = $('status-badge'); badge.className = 'status-badge ' + state; const dot = document.createElement('span'); dot.className = 'status-dot'; badge.replaceChildren(dot, document.createTextNode(' ' + text)); }
        function aplicarTema(tema) { document.documentElement.dataset.theme = tema; $('theme-icon').className = 'fa-solid ' + (tema === 'light' ? 'fa-moon' : 'fa-sun'); }
        $('theme-toggle').addEventListener('click', () => { const tema = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light'; aplicarTema(tema); try { localStorage.setItem('solar-theme', tema); } catch (e) { } });
        function recuperarTema() { try { aplicarTema(localStorage.getItem('solar-theme') === 'light' ? 'light' : 'dark'); } catch (e) { aplicarTema('dark'); } }
        window.addEventListener('storage', e => { if (e.key === 'solar-theme') recuperarTema(); }); window.addEventListener('pageshow', recuperarTema); recuperarTema();
        function renderChart(history, year, unit) {
            const svg = $('energy-chart'); svg.replaceChildren();
            const chart = svg.parentElement;
            chart.querySelector('.chart-tooltip')?.remove();
            const tooltip = document.createElement('div'); tooltip.className = 'chart-tooltip'; tooltip.hidden = true; chart.append(tooltip);
            const fullMonths = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
            const rows = Array.isArray(history) ? history.filter(x => x.year === year && Number.isInteger(x.month) && x.month >= 1 && x.month <= 12 && typeof x.energy === 'number' && Number.isFinite(x.energy) && x.energy >= 0) : [];
            svg.style.display = rows.length ? 'block' : 'none';
            svg.removeAttribute('hidden');
            $('chart-empty').hidden = !!rows.length;
            $('period').textContent = year || '—';
            $('chart-note').textContent = rows.length
                ? 'Produção mensal em ' + unit
                : '';
            if (!rows.length) return; const ns = 'http://www.w3.org/2000/svg';
            function add(tag, attrs, text, parent = svg) { const el = document.createElementNS(ns, tag); for (const [k, v] of Object.entries(attrs)) el.setAttribute(k, v); if (text !== undefined) el.textContent = text; parent.append(el); return el; }
            const defs = add('defs', {});
            const gradient = add('linearGradient', { id: 'solar-gradient', x1: '0%', y1: '0%', x2: '0%', y2: '100%' }, undefined, defs);
            add('stop', { offset: '0%', 'stop-color': 'var(--gold)' }, undefined, gradient);
            add('stop', { offset: '100%', 'stop-color': 'var(--gold)', 'stop-opacity': '.65' }, undefined, gradient);
            const max = Math.max(1, ...rows.map(x => x.energy)); const step = Math.pow(10, Math.floor(Math.log10(max / 4))); const top = Math.ceil(max / (4 * step)) * 4 * step;
            for (let i = 0; i <= 4; i++) { const y = 240 - i * 52; add('line', { x1: 65, x2: 708, y1: y, y2: y, stroke: 'var(--border)' }); add('text', { x: 57, y: y + 4, fill: 'var(--muted)', 'font-size': 11, 'text-anchor': 'end' }, (top * i / 4).toLocaleString('pt-BR')); }
            const months = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
            months.forEach((m, i) => {
                const x = 69 + i * 53; const row = rows.find(r => r.month === i + 1); add('text', { x: x + 20, y: 260, fill: 'var(--muted)', 'font-size': 11, 'text-anchor': 'middle' }, m); if (!row) return; const h = row.energy / top * 208; const bar = add('rect', { x: x + 4, y: 240 - Math.max(h, 1), width: 32, height: Math.max(h, 1), rx: 4, fill: 'url(#solar-gradient)', opacity: .95 }); bar.setAttribute('tabindex', '0'); bar.setAttribute('aria-label', m + ': ' + number(row.energy) + ' ' + unit);
                const show = () => {
                    tooltip.replaceChildren();
                    for (const [cls, value] of [['tooltip-month', fullMonths[i] + ' de ' + year], ['tooltip-label', 'Energia gerada no mês'], ['tooltip-value', number(row.energy) + ' ' + unit]]) {
                        const el = document.createElement('div'); el.className = cls; el.textContent = value; tooltip.append(el);
                    }
                    tooltip.hidden = false;
                    const b = bar.getBoundingClientRect(), r = chart.getBoundingClientRect();
                    tooltip.style.left = (chart.scrollLeft + Math.max(4, Math.min(chart.clientWidth - tooltip.offsetWidth - 4, b.left - r.left + b.width / 2 - tooltip.offsetWidth / 2))) + 'px';
                    tooltip.style.top = Math.max(4, b.top - r.top - tooltip.offsetHeight - 10) + 'px';
                };
                bar.addEventListener('pointerenter', show); bar.addEventListener('focus', show); bar.addEventListener('click', show);
                bar.addEventListener('pointerleave', () => tooltip.hidden = true); bar.addEventListener('blur', () => tooltip.hidden = true);
            });
        }
        let loading = false;
        async function carregarDadosDashboard() {
            if (loading) return; loading = true; $('btn-refresh').disabled = true; $('refresh-icon').classList.add('fa-spin');
            try {
    const response = await fetch(API, {
        credentials: 'include',
        cache: 'no-store',
        signal: AbortSignal.timeout(20000)
    });

    if (!response.ok) throw new Error('HTTP ' + response.status);

    const d = await response.json();

    if (d.status === 'error' || !['mock', 'live'].includes(d.source))
        throw new Error('Resposta inválida');

    const unit = typeof d.unit === 'string' ? d.unit : 'kWh';

    document.querySelectorAll('.energy-unit').forEach(e => e.textContent = unit);

    $('val-hoje').textContent = number(d.daily);
    $('val-mes').textContent = number(d.monthly);
    $('val-total').textContent = number(d.total);

    const date = typeof d.updatedAt === 'string' ? d.updatedAt.slice(0, 10) : '';
    const valid = /^\d{4}-\d{2}-\d{2}$/.test(date);

    $('val-update').textContent = valid ? date.split('-').reverse().join('/') : '—';

    renderChart(d.history, valid ? Number(date.slice(0, 4)) : null, unit);

    setStatus(
        d.source === 'mock' ? 'API online · Simulação' : 'API conectada',
        'connected'
    );

    $('source-label').textContent = d.source === 'mock'
        ? 'Modo demonstração · Dados simulados'
        : 'Elekeeper Solar · Dados da API';

} catch (e) {
    setStatus('API indisponível', 'offline');

    $('source-label').textContent = 'Sem conexão · Valores anteriores, se disponíveis';

    console.error('Erro ao consultar API:', e);

} finally {
    loading = false;
    $('btn-refresh').disabled = false;
    $('refresh-icon').classList.remove('fa-spin');
}
}
        $('btn-refresh').addEventListener('click', carregarDadosDashboard);
        const menu = $('menu-toggle'); menu.addEventListener('click', () => { const open = document.body.classList.toggle('menu-open'); menu.setAttribute('aria-expanded', String(open)); }); document.querySelectorAll('.sidebar nav a').forEach(a => a.addEventListener('click', () => { document.body.classList.remove('menu-open'); menu.setAttribute('aria-expanded', 'false'); }));
        carregarDadosDashboard(); setInterval(carregarDadosDashboard, 30000);
    </script>
    <script src="finance.js"></script>
</body>
</html>