<!doctype html>
<?php $startHref = (defined('FOIA_WORLD_PREFIX') ? FOIA_WORLD_PREFIX : '') . '/home'; ?>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#1a2016"><title>Travian FOIA — A lenda começa na foia</title>
<meta name="description" content="Um reino medieval, uma turma de amigos e muita estratégia. Descubra os mundos do Travian FOIA.">
<style>:root{--dark:#151b15;--dark2:#212a1d;--paper:#f3eee0;--gold:#dcc17c;--gold2:#ae8541;--olive:#738f44;--text:#e9e4d5;--muted:#b6b9a6;--line:rgba(221,193,124,.23);--radius:9px;--serif:Georgia,'Times New Roman',serif;--sans:system-ui,-apple-system,Segoe UI,sans-serif}*{box-sizing:border-box}html{scroll-behavior:smooth;scroll-padding-top:90px}body{margin:0;background:var(--dark);color:var(--text);font-family:var(--sans);font-size:16px;line-height:1.55}button,input{font:inherit}button,a{-webkit-tap-highlight-color:transparent}button{cursor:pointer}a{color:inherit;text-decoration:none}a:hover{color:var(--gold)}button:focus-visible,a:focus-visible,input:focus-visible{outline:3px solid #d6bd76;outline-offset:3px}img{display:block;max-width:100%}h1,h2,h3,p{margin:0}h1,h2,h3{font-family:var(--serif);font-weight:700}h2{font-size:clamp(2.2rem,4vw,3.25rem);line-height:1.08}h3{font-size:1.45rem}em{color:var(--gold);font-style:normal}.container{width:min(1160px,calc(100% - 64px));margin-inline:auto}.header{position:sticky;top:0;z-index:10;background:rgba(19,25,18,.96);border-bottom:1px solid var(--line);backdrop-filter:blur(12px)}.header-inner{width:min(1320px,calc(100% - 50px));height:88px;display:flex;align-items:center;justify-content:space-between;gap:28px;margin:auto}.brand{width:200px;flex-shrink:0}.brand img{width:100%;max-height:78px;object-fit:contain}.header nav{display:flex;align-items:center;gap:31px;font-size:.95rem;font-weight:600}.header nav a{position:relative;color:#d6d9cb;white-space:nowrap}.header nav a.active,.header nav a:hover{color:var(--gold)}.header nav a.active:after{content:'';position:absolute;left:0;right:0;bottom:-18px;height:2px;background:var(--gold)}.header-actions{display:flex;align-items:center;gap:12px}.button{border-radius:6px;border:1px solid transparent;display:inline-flex;align-items:center;justify-content:center;padding:11px 20px;font-weight:750;letter-spacing:.015em;white-space:nowrap;transition:filter .18s,transform .18s,background .18s;min-height:44px}.button:hover{transform:translateY(-1px);filter:brightness(1.1)}.gold{color:#292416;background:linear-gradient(180deg,#e5c984,#c69b51);border-color:#f2d79b;box-shadow:0 2px 0 #76572b,0 8px 22px #0a0e0a30}.outline{color:var(--gold);border-color:#a88d51;background:rgba(33,39,29,.46)}.ghost{background:#171d1859;color:#f8f1db;border-color:#b3b79b83;backdrop-filter:blur(6px)}.large{padding:14px 24px;min-height:53px}.full{width:100%}.mobile-toggle{display:none;background:none;color:var(--gold);border:1px solid var(--line);font-size:1.4rem;border-radius:5px;width:44px;height:44px}.hero{min-height:700px;position:relative;display:flex;align-items:center;isolation:isolate;background:#202b1e url('/img/foia-fortaleza.png') center center/cover no-repeat}.hero-shade{position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,rgba(14,20,13,.93) 0%,rgba(15,21,14,.83) 27%,rgba(15,21,14,.44) 51%,transparent 78%),linear-gradient(0deg,#111813 0%,#11181300 29%)}.hero-content{padding:55px 0 85px}.hero-copy{max-width:605px}.eyebrow{font-size:.78rem;letter-spacing:.18em;color:var(--gold);font-weight:800;text-transform:uppercase;display:flex;align-items:center;gap:9px}.leaf{color:#a9c066;font-size:1.1rem}.hero-logo{width:min(420px,88%);margin:18px 0 22px;filter:drop-shadow(0 5px 10px #03060090)}.hero h1{font-size:clamp(3rem,6vw,5.15rem);line-height:.98;letter-spacing:-.04em;color:#f6efda;text-shadow:0 3px 25px #0008}.hero h1 em{color:#e4c982}.hero p{margin:22px 0 26px;color:#e0dfd2;max-width:490px;font-size:1.12rem;line-height:1.65}.hero-actions{display:flex;gap:14px;flex-wrap:wrap}.hero-note{font-size:.83rem;color:#c6c9b5;margin-top:24px;display:flex;align-items:center;gap:9px}.dot{width:8px;height:8px;background:#92aa5c;border-radius:50%;box-shadow:0 0 10px #96ad6570}.hero-bottom{position:absolute;bottom:0;left:0;right:0;background:#161c16d9;border-top:1px solid #a38b4e55}.hero-bottom-inner{display:flex;gap:24px;justify-content:center;align-items:center;padding:18px 0;font-size:.82rem;font-weight:750;letter-spacing:.16em;color:#dcd5be}.diamond{font-size:.66rem;color:#c2a66d}.world-section{padding:80px 0 72px;background:radial-gradient(ellipse at 0 0,#323c26 0,transparent 40%),#1b2017}.section-head{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:30px}.section-head h2{margin:10px 0 8px;color:#f1e6cc}.section-head p{max-width:675px;color:var(--muted)}.world-tabs{display:flex;padding:4px;border:1px solid #8c85504d;background:#11171180;border-radius:7px;gap:4px;white-space:nowrap}.filter{padding:8px 13px;border:0;background:transparent;color:var(--muted);font-weight:700;font-size:.9rem;border-radius:4px}.filter:hover{color:#f1e6cc}.filter.active{background:#536338;color:#f7efd9}.world-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}.world-card{overflow:hidden;border:1px solid #8c855052;border-radius:var(--radius);background:linear-gradient(145deg,#2a3525,#1c251a);box-shadow:0 10px 28px #060a0630}.world-banner{position:relative;height:112px;display:flex;align-items:center;justify-content:center;overflow:hidden;border-bottom:1px solid #9f925747;background:radial-gradient(circle at 50% 62%,#6f8343 0%,#394c28 42%,#24341e 74%)}.speed .world-banner{background:radial-gradient(circle at 50% 62%,#ba8b43 0%,#745936 42%,#382e20 76%)}.hardcore .world-banner{background:radial-gradient(circle at 50% 62%,#a27251 0%,#67422f 42%,#37261d 76%)}.world-banner:before,.world-banner:after{position:absolute;content:'';width:200px;height:200px;border:1px solid #d9c08b25;transform:rotate(45deg)}.world-banner:after{width:162px;height:162px}.world-crest{font:4rem var(--serif);color:#e4c782;text-shadow:0 3px 0 #6a5427,0 0 30px #e0bb6988;z-index:1}.world-status{position:absolute;top:14px;right:14px;background:#211f16cc;color:#e9cf88;padding:5px 9px;font-weight:800;font-size:.73rem;letter-spacing:.06em;border:1px solid #b9a06865;border-radius:4px;z-index:2}.world-status.open{background:#49662b;color:#f3ffdd}.world-body{padding:22px}.world-body h3{font-size:1.65rem;color:#f3e8ca}.world-subtitle{font-size:.89rem;font-weight:650;color:var(--gold)}.world-description{min-height:81px;color:#c6cbbb;font-size:.94rem;margin:16px 0}.world-meta{display:grid;grid-template-columns:1fr 1fr;border-top:1px solid var(--line);border-bottom:1px solid var(--line);padding:12px 0;margin:0 0 18px;gap:12px}.world-meta span{display:block;font-size:.82rem;color:#a7b09c}.world-meta strong{color:#e3d9b8;font-size:.98rem}.world-foot{color:#a5ac99;margin-top:20px;font-size:.86rem}.empty{border:1px dashed #9b956a77;padding:25px;text-align:center;color:var(--muted);border-radius:8px}.game-section{padding:80px 0;background:#e8e0cf;color:#323728;background-image:radial-gradient(ellipse at 0% 100%,#cfc1a4a0,transparent 65%)}.game-grid{display:grid;grid-template-columns:1.03fr 1fr;gap:60px;align-items:center}.game-photo{min-height:510px;position:relative;background:url('/img/foia-fortaleza.png') 79% 50%/cover no-repeat;border-radius:8px;box-shadow:0 16px 35px #5c513445;border:1px solid #b7a481}.game-photo:after{content:'';position:absolute;inset:0;background:linear-gradient(0deg,#151a13a8,transparent 40%);border-radius:7px}.photo-caption{position:absolute;z-index:1;bottom:24px;left:24px;color:#f7edd9;display:flex;flex-direction:column}.photo-caption span{font:700 2.4rem var(--serif);color:#e7c67d}.photo-caption small{font-size:.88rem}.game-copy .eyebrow{color:#637641}.game-copy h2{color:#2b3327;margin:10px 0 16px}.game-copy h2 em{color:#7a602d}.game-copy>p{color:#525845;line-height:1.7}.feature-list{margin:26px 0;display:grid;gap:18px}.feature-list>div{display:flex;align-items:flex-start;gap:14px}.feature-icon{flex:0 0 46px;height:46px;display:flex;align-items:center;justify-content:center;background:#d2c4a4;border:1px solid #bcb18e;border-radius:50%;font-size:1.5rem;color:#5d6736}.feature-list h3{font-size:1.2rem;color:#343b28}.feature-list p{font-size:.94rem;color:#555c49;margin-top:2px}.news-section{padding:72px 0;background:#1b241a}.news-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}.news-card{padding:26px 24px;background:#222d21;border:1px solid #53644770;border-radius:8px;display:flex;flex-direction:column;min-height:230px;align-items:flex-start}.news-tag{font-size:.75rem;color:#c5ae72;letter-spacing:.12em;font-weight:800}.news-card h3{font-size:1.45rem;color:#efe5cc;line-height:1.2;margin:14px 0 12px}.news-card p{color:#b8c2ae;margin-bottom:22px}.news-card a,.text-button,.news-date{font-size:.9rem;font-weight:700;color:#d4ba76;margin-top:auto}.text-button{background:none;border:0;padding:0;text-decoration:underline;text-underline-offset:3px}.news-date{color:#a4b294;font-size:.83rem;font-weight:500}.end-section{padding:48px 0;border-block:1px solid #ad995659;background:linear-gradient(105deg,#35482c,#202a1d)}.end-inner{display:flex;align-items:center;justify-content:space-between;gap:20px}.end-inner h2{font-size:clamp(1.9rem,4vw,2.9rem);margin:9px 0 7px}.end-inner p{color:#c0cbb2}footer{background:#111711;padding:28px 0;color:#b2bcab}.footer-inner{display:flex;align-items:center;gap:25px}.footer-inner img{width:145px}.footer-inner strong{color:#eee4c9;font:700 1.25rem var(--serif)}.footer-inner p{font-size:.9rem}.footer-right{margin-left:auto;display:flex;align-items:center;gap:22px;flex-wrap:wrap;font-size:.9rem}.footer-right span{color:#82917b;font-size:.82rem}.modal{border:1px solid #a98b49;background:#222c1f;color:#f0e6cb;border-radius:12px;box-shadow:0 22px 75px #0009;padding:32px;max-width:min(460px,calc(100% - 32px));width:100%;max-height:calc(100dvh - 32px);overflow:auto}.modal::backdrop{background:#0b110bd9;backdrop-filter:blur(5px)}.modal h2{font-size:2rem;margin:7px 0}.modal p{font-size:.96rem;color:#bac5ac;margin:10px 0 16px}.modal .eyebrow{margin:6px 0 14px}.close{position:absolute;right:13px;top:9px;border:0;background:none;color:#d0c3a1;font-size:2rem;line-height:1;z-index:1}.modal-brand{width:180px;margin-bottom:15px}.modal form{display:grid;gap:14px}.modal label{display:grid;font-size:.92rem;color:#ded9c7;font-weight:600;gap:6px}.modal label input{min-width:0;width:100%;padding:12px 11px;border:1px solid #7d855a;border-radius:5px;background:#151d14;color:#f3ead6}.modal label input::placeholder{color:#939f89}.modal .check{display:flex;align-items:flex-start;gap:10px;font-size:.82rem;font-weight:500}.modal .check input{width:17px;flex:0 0 17px;height:17px;margin:3px 0 0;accent-color:#82984d}.modal-switch{border-top:1px solid var(--line);padding-top:18px;margin-top:22px;font-size:.88rem;color:#bec7b3}.modal .form-message{background:#d9c78d19;color:#ead69f;border:1px solid #a68f543d;margin:0;padding:10px;border-radius:5px;font-size:.85rem}.rules-list{padding-left:22px;color:#d3ddc8;margin:18px 0 24px;display:grid;gap:11px}.world-details{color:var(--gold)!important}.world-card[hidden],.world-grid[hidden],.empty[hidden],.form-message[hidden]{display:none}
@media(max-width:1000px){.header-inner{gap:16px}.header nav{gap:18px}.brand{width:156px}.header-actions{gap:8px}.header-actions .button{padding:10px 14px}.game-grid{gap:35px}.world-body{padding:18px}.hero{min-height:660px}}
@media(max-width:760px){.container{width:calc(100% - 36px)}.header-inner{width:calc(100% - 26px);height:72px;gap:10px}.brand{width:112px}.mobile-toggle{display:block;order:3;flex-shrink:0}.header nav{display:none;position:absolute;left:0;right:0;top:72px;background:#192119;border-bottom:1px solid var(--line);padding:18px 20px;flex-direction:column;align-items:stretch;gap:18px}.header nav.open{display:flex}.header nav a.active:after{display:none}.header-actions{margin-left:auto;gap:6px}.header-actions .button{padding:8px 10px;font-size:.83rem;min-height:40px}.hero{min-height:640px;background-position:62% center}.hero-shade{background:linear-gradient(90deg,#141a13e8,#141a13ad 67%,#141a1355),linear-gradient(0deg,#111813,transparent 46%)}.hero-copy{padding-top:15px}.hero-logo{max-width:300px;margin-bottom:18px}.hero h1{font-size:clamp(2.85rem,10vw,4rem)}.hero p{font-size:1rem}.hero-actions .button{width:100%}.hero-bottom-inner{gap:9px;letter-spacing:.04em;font-size:.67rem;padding:14px 0}.hero-note{font-size:.75rem}.world-section,.news-section,.game-section{padding:50px 0}.section-head{display:block}.world-tabs{margin-top:20px;width:fit-content}.world-grid,.news-grid{grid-template-columns:1fr}.world-description{min-height:auto}.game-grid{grid-template-columns:1fr}.game-photo{min-height:290px}.game-copy{order:-1}.news-card{min-height:190px}.end-inner{align-items:flex-start;flex-direction:column;gap:22px}.end-inner>.button{width:100%}.footer-inner{flex-wrap:wrap;gap:14px}.footer-inner img{width:120px}.footer-right{margin-left:0;width:100%;gap:14px}.modal{padding:25px}.button{white-space:normal}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*{transition:none!important}}
</style>
</head>
<body>
<header class="header"><div class="header-inner">
<a class="brand" href="<?= htmlspecialchars($startHref, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Travian FOIA — início"><img src="/img/foia-logo.png" alt="Travian FOIA"></a>
<button class="mobile-toggle" type="button" aria-label="Abrir menu" aria-expanded="false">☰</button>
<nav aria-label="Navegação principal"><a href="<?= htmlspecialchars($startHref, ENT_QUOTES, 'UTF-8'); ?>" class="active">Início</a><a href="#mundos">Mundos</a><a href="#jogo">O jogo</a><a href="#noticias">Notícias</a></nav>
<div class="header-actions"><button class="button outline" data-open="login">Entrar</button><button class="button gold" data-open="register">Criar conta</button></div>
</div></header>
<main id="inicio">
<section class="hero">
<div class="hero-shade"></div><div class="container hero-content">
<div class="hero-copy">
<div class="eyebrow"><span class="leaf">❋</span> O SERVIDOR DA GALERA</div>
<img class="hero-logo" src="/img/foia-logo.png" alt="Travian FOIA">
<h1>A lenda começa<br>com uma <em>foia.</em></h1>
<p>Erga sua aldeia, junte os parças e conquiste o mapa. Aqui, o inimigo de hoje pode ser o parceiro de ataque de amanhã.</p>
<div class="hero-actions"><button data-open="register" class="button gold large">Começar minha jornada</button><button data-scroll="mundos" class="button ghost large">Explorar mundos</button></div>
<div class="hero-note"><span class="dot"></span> Projeto independente · Rede privada da galera</div>
</div>
</div>
<div class="hero-bottom"><div class="container hero-bottom-inner"><span>ESTRATÉGIA</span><span class="diamond">◆</span><span>ALIANÇAS</span><span class="diamond">◆</span><span>CONQUISTAS</span><span class="diamond">◆</span><span>RESENHA</span></div></div>
</section>
<section class="world-section" id="mundos"><div class="container">
<div class="section-head"><div><div class="eyebrow">ESCOLHA O SEU DESTINO</div><h2>Mundos de jogo</h2><p>Confira a abertura e a velocidade da rodada.</p></div><div class="world-tabs" role="group" aria-label="Filtrar mundos"><button class="filter active" data-filter="all">Todos</button><button class="filter" data-filter="open">Abertos</button><button class="filter" data-filter="upcoming">Em breve</button></div></div>
<?php $worldText = static function ($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }; ?>
<div id="worlds" class="world-grid" aria-live="polite">
<?php foreach ($worlds as $index => $card): ?>
    <article class="world-card <?= $worldText($card['theme']); ?>" data-status="<?= $worldText($card['status']); ?>">
        <div class="world-banner">
            <span class="world-crest" aria-hidden="true"><?= $card['theme'] === 'speed' ? '⚡' : '❋'; ?></span>
            <span class="world-status <?= $worldText($card['status']); ?>"><?= $worldText($card['badge']); ?></span>
        </div>
        <div class="world-body">
            <h3><?= $worldText($card['name']); ?></h3>
            <p class="world-subtitle"><?= $worldText($card['subtitle']); ?></p>
            <div class="world-description">
                <p><?= $worldText($card['desc']); ?></p>
                <?php if ($card['nextLaunch']): ?>
                    <p>Próxima rodada em <?= $worldText($card['nextLaunch']); ?>.</p>
                <?php endif; ?>
            </div>
            <div class="world-meta">
                <div><span>Velocidade</span><strong><?= $worldText($card['speed']); ?></strong></div>
                <div><span>Abertura</span><strong><?= $worldText($card['launch']); ?></strong></div>
            </div>
            <a class="button <?= $card['status'] === 'open' ? 'gold' : 'outline'; ?> full"
               data-world="<?= $index; ?>" href="<?= $worldText($card['home']); ?>">Ver mundo</a>
        </div>
    </article>
<?php endforeach; ?>
</div>
<div id="empty" class="empty" <?= $worlds ? 'hidden' : ''; ?>>Nenhum mundo neste filtro.</div>
<p class="world-foot">Horários de Brasília.</p>
</div></section>
<section id="jogo" class="game-section"><div class="container game-grid">
<div class="game-photo"><div class="photo-caption"><span>FOIA</span><small>Um reino, muitas histórias.</small></div></div>
<div class="game-copy"><div class="eyebrow">DO PRIMEIRO GALHO AO IMPÉRIO</div><h2>Às armas,<br><em>senhores da foia!</em></h2><p>Comece pequeno, acumule recursos e faça da sua aldeia uma potência. A verdadeira graça é descobrir quem da turma vai virar seu aliado — e quem vai tentar farmar você enquanto dorme.</p>
<div class="feature-list">
<div><span class="feature-icon">⚒</span><div><h3>Construa sua aldeia</h3><p>Invista na produção, fortaleça as muralhas e evolua no seu ritmo.</p></div></div>
<div><span class="feature-icon">⚔</span><div><h3>Forme alianças</h3><p>Organize sua turma, combine estratégias e lute pelo domínio.</p></div></div>
<div><span class="feature-icon">♜</span><div><h3>Conquiste o reino</h3><p>Planeje cada movimento. Na dúvida, não mande o herói sozinho.</p></div></div>
</div><button data-open="register" class="button gold large">Bora plantar essa foia</button></div>
</div></section>
<section id="noticias" class="news-section"><div class="container"><div class="section-head"><div><div class="eyebrow">MURAL DO REINO</div><h2>Notícias e avisos</h2></div></div>
<div class="news-grid"><article class="news-card"><span class="news-tag">COMUNICADO</span><h3>Bem-vindos ao Travian FOIA!</h3><p>Um portal feito para a nossa turma. As próximas temporadas serão anunciadas aqui.</p><span class="news-date">Aviso da administração</span></article>
<article class="news-card"><span class="news-tag">MUNDOS</span><h3>A próxima aventura vem aí</h3><p>Acompanhe a lista de mundos para saber quando o próximo reino abrirá suas portas.</p><a href="#mundos">Consultar mundos</a></article>
<article class="news-card"><span class="news-tag">COMUNIDADE</span><h3>Regras da resenha</h3><p>Joguem limpo, respeitem a turma e lembrem-se: a guerra termina quando fechamos o navegador.</p><button class="text-button" data-open="rules">Ver regras</button></article></div>
</div></section>
<section class="end-section"><div class="container end-inner"><div><div class="eyebrow">O REINO ESTÁ À SUA ESPERA</div><h2>Não deixe a foia cair.</h2><p>Crie sua conta e esteja pronto para a próxima temporada.</p></div><button class="button gold large" data-open="register">Criar minha conta</button></div></section>
</main>
<footer><div class="container footer-inner"><img src="/img/foia-logo.png" alt="Travian FOIA"><div><strong>Travian FOIA</strong><p>Feito para a galera, pela galera.</p></div><div class="footer-right"><a href="#mundos">Mundos</a><button class="text-button" data-open="rules">Regras</button><span>Projeto de fãs não oficial.</span></div></div></footer>
<dialog id="modal" class="modal" aria-labelledby="modal-title"><button class="close" aria-label="Fechar" data-close>×</button><div id="modal-content"></div></dialog>
<template id="login-template"><div class="modal-brand"><img src="/img/foia-logo.png" alt="Travian FOIA"></div><h2>Bem-vindo de volta!</h2><p>A sua aldeia sentiu sua falta.</p><form id="login-form" action="/login.php?from=home" method="post"><input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['home_csrf'], ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="world" value="<?= (int)($config['worldUniqueId'] ?? 0) ?>"><label>Usuário ou e-mail<input name="name" autocomplete="username" required placeholder="Seu usuário ou e-mail"></label><label>Senha<input name="password" type="password" autocomplete="current-password" required placeholder="Sua senha"></label><button class="button gold large full" type="submit">Entrar no reino</button><p class="form-message" role="alert" hidden></p></form><div class="modal-switch">Ainda não tem conta? <button class="text-button" data-open="register">Criar conta</button></div></template>
<template id="register-template"><div class="modal-brand"><img src="/img/foia-logo.png" alt="Travian FOIA"></div><h2>Nasce uma lenda!</h2><p>Escolha seu nome e prepare-se para a próxima aventura.</p><form id="register-form" method="post" action="/home"><input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['home_csrf'], ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="world" value="<?= (int)($config['worldUniqueId'] ?? 0) ?>"><label>Nome de jogador<input name="username" autocomplete="username" minlength="3" maxlength="15" required placeholder="Ex.: ReiDaFoia"></label><label>E-mail<input type="email" name="email" autocomplete="email" required placeholder="seu@email.com"></label><label>Senha<input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="20" required placeholder="Mínimo de 8 caracteres"></label><label>Confirmar senha<input type="password" name="confirmPassword" autocomplete="new-password" minlength="8" maxlength="20" required></label><label class="check"><input type="checkbox" name="acceptRules" required> Li e aceito as regras da comunidade.</label><button class="button gold large full" type="submit">Criar minha conta</button><p class="form-message" role="alert" hidden></p></form><div class="modal-switch">Já tem conta? <button class="text-button" data-open="login">Fazer login</button></div></template>
<template id="rules-template"><h2>Regras da comunidade</h2><p>O FOIA é para jogar entre amigos. A ideia é competir e se divertir.</p><ol class="rules-list"><li>Respeite todos os jogadores, mesmo os rivais.</li><li>Não use bots, exploits ou contas extras para obter vantagens.</li><li>Não compartilhe senhas, dados pessoais ou o acesso à rede privada sem autorização.</li><li>Comunique problemas à administração.</li><li>Divirta-se. A aldeia passa, a amizade fica.</li></ol><button data-close class="button gold full">Fechar</button></template>
<script>window.FOIA_CONFIG = <?= json_encode($portal, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;</script><script>'use strict';
const cfg = window.FOIA_CONFIG;
const modal = document.getElementById('modal');
const modalContent = document.getElementById('modal-content');
const nav = document.querySelector('nav');
const mobile = document.querySelector('.mobile-toggle');
function insertText(parent, tag, val, cls='') { const el=document.createElement(tag); if(cls)el.className=cls; el.textContent=val; parent.append(el); return el; }
function filterWorlds(status) {
  let visible = 0;
  document.querySelectorAll('.world-card').forEach(card => {
    card.hidden = status !== 'all' && card.dataset.status !== status;
    if (!card.hidden) visible++;
  });
  document.getElementById('empty').hidden = visible > 0;
}
function showWorld(world) {
  modalContent.replaceChildren();
  insertText(modalContent, 'h2', world.name).id = 'modal-title';
  insertText(modalContent, 'p', world.desc);
  insertText(modalContent, 'p', 'Velocidade: ' + world.speed + ' · Abertura: ' + world.launch, 'world-details');
  if (world.nextLaunch) insertText(modalContent, 'p', 'Próxima rodada em ' + world.nextLaunch + '.');
  if (world.status === 'open') {
    const actions = document.createElement('div');
    actions.className = 'hero-actions';
    for (const [name, label, style] of [['login', 'Entrar', 'gold'], ['register', 'Criar conta', 'outline']]) {
      if (name === 'register' && !world.registrationOpen) continue;
      const control = insertText(actions, world.local ? 'button' : 'a', label, 'button ' + style);
      if (world.local) {
        control.type = 'button';
        control.dataset.open = name;
      } else {
        control.href = world.home + '#' + name;
      }
    }
    const worldPage = insertText(actions, 'a', 'Página do mundo', 'button ghost');
    worldPage.href = world.url;
    modalContent.append(actions);
  }
  if (!modal.open) modal.showModal();
}
function openModal(name, error = '') {
  const template = document.getElementById(name + '-template');
  if (!template) return;
  modalContent.replaceChildren(template.content.cloneNode(true));
  modalContent.querySelector('h2').id = 'modal-title';
  const form = modalContent.querySelector('form');
  if (form) {
    const world = insertText(modalContent, 'p', cfg.activeWorld || 'Nenhuma rodada aberta no momento.', 'world-details');
    form.before(world);
    if (!cfg.activeWorld || (name === 'register' && !cfg.registrationOpen)) {
      form.querySelector('button[type="submit"]').disabled = true;
      if (!error && cfg.activeWorld) error = 'Novos cadastros estão fechados neste mundo.';
    }
    if (error) {
      const message = form.querySelector('.form-message');
      message.textContent = error;
      message.hidden = false;
    }
  }
  if (!modal.open) modal.showModal();
  if (form && cfg.activeWorld) form.querySelector('input:not([type="hidden"])').focus();
}
document.addEventListener('click',e=>{const open=e.target.closest('[data-open]');const close=e.target.closest('[data-close]');const scroll=e.target.closest('[data-scroll]');const filter=e.target.closest('[data-filter]');
 const worldLink = e.target.closest('[data-world]');
 if (worldLink && !e.ctrlKey && !e.metaKey && !e.shiftKey && !e.altKey) {
   e.preventDefault();
   showWorld(cfg.worlds[Number(worldLink.dataset.world)]);
 }
 if(open)openModal(open.dataset.open); if(close&&modal.open)modal.close();
 if(scroll)document.getElementById(scroll.dataset.scroll)?.scrollIntoView({behavior:'smooth'});
 if(filter){document.querySelectorAll('.filter').forEach(b=>{b.classList.toggle('active',b===filter);b.setAttribute('aria-pressed',b===filter?'true':'false');});filterWorlds(filter.dataset.filter);}
 if(e.target===modal)modal.close();
});
mobile.addEventListener('click',()=>{const state=mobile.getAttribute('aria-expanded')!=='true';mobile.setAttribute('aria-expanded',String(state));nav.classList.toggle('open',state);});
nav.addEventListener('click',e=>{if(e.target.matches('a')){nav.classList.remove('open');mobile.setAttribute('aria-expanded','false');document.querySelectorAll('nav a').forEach(a=>a.classList.toggle('active',a===e.target));}});
function openRequestedModal() {
  if (location.hash === '#login') openModal('login', cfg.loginError);
  if (location.hash === '#register') openModal('register', cfg.registerError);
}
if (cfg.registerError) openModal('register', cfg.registerError);
else openRequestedModal();
window.addEventListener('hashchange', openRequestedModal);
</script></body></html>
