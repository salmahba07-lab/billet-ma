<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f6f1">
    <title>Billet.ma — Les sorties commencent ici</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#17251e;--muted:#6d776f;--paper:#f8f6f1;--white:#fff;--green:#173f32;--lime:#d7f36a;--line:#e8e5dc;--orange:#e78354}*{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}a{color:inherit;text-decoration:none}.shell{width:min(1200px,92%);margin:auto}.topbar{height:82px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--line)}.brand{font:800 27px Manrope;letter-spacing:-1.5px}.brand span{color:#7f9a49}.nav{display:flex;align-items:center;gap:30px;color:#48544c;font-weight:600}.nav a:hover{color:#78983b}.nav-cta{display:flex;align-items:center;gap:12px}.text-link{font-weight:700}.button{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:999px;padding:13px 21px;background:var(--green);color:white;font:700 14px 'DM Sans';cursor:pointer;transition:.2s}.button:hover{transform:translateY(-2px);box-shadow:0 9px 22px #173f3224}.button.lime{background:var(--lime);color:var(--ink)}.button.outline{background:transparent;border:1px solid var(--line);color:var(--ink)}.hero{padding:58px 0 34px;display:grid;grid-template-columns:1.03fr .97fr;gap:44px;align-items:center}.eyebrow{font-size:11px;letter-spacing:.15em;text-transform:uppercase;color:#71864a;font-weight:800}.hero h1{font:800 clamp(44px,6vw,76px)/.99 Manrope;letter-spacing:-4px;margin:18px 0 20px;max-width:660px}.hero h1 em{font-style:normal;color:#7b9148}.hero p{color:var(--muted);font-size:17px;line-height:1.7;max-width:500px}.searchbox{display:flex;align-items:center;gap:10px;padding:9px;background:white;border:1px solid var(--line);border-radius:15px;box-shadow:0 12px 35px #29351d0b;margin-top:26px;max-width:610px}.searchbox .glass{font-size:20px;padding:0 5px 0 10px;color:#74816f}.searchbox input{border:0;outline:0;min-width:0;flex:1;font:inherit;background:transparent;padding:10px 3px}.hero-note{display:flex;gap:18px;flex-wrap:wrap;color:#687267;font-size:12px;font-weight:600;margin-top:18px}.hero-note span:before{content:'✓';display:inline-grid;place-items:center;background:#e8efda;color:#45632f;width:18px;height:18px;border-radius:50%;margin-right:6px}.visual{height:440px;position:relative;border-radius:30px;overflow:hidden;background:linear-gradient(140deg,#dce5c8 0%,#b7c99e 45%,#68805d 100%)}.visual:before{content:'';position:absolute;width:320px;height:320px;right:-55px;top:-90px;border-radius:50%;background:#f4cf8b;opacity:.9}.visual:after{content:'';position:absolute;width:115%;height:240px;left:-8%;bottom:-90px;background:#234a3b;border-radius:50% 50% 0 0;transform:rotate(-9deg)}.visual-art{position:absolute;z-index:1;inset:0;display:grid;place-items:center;color:#f8f6f1;font-size:140px;text-shadow:0 8px 30px #192d1d55}.floating-card{position:absolute;z-index:2;background:#fff;border-radius:17px;padding:15px 18px;box-shadow:0 14px 40px #1422162b}.floating-card.top{left:22px;top:23px}.floating-card.bottom{right:22px;bottom:24px}.floating-card small{display:block;color:var(--muted);margin-bottom:4px}.floating-card strong{font:700 15px Manrope}.spark{color:#f0b84e}.section{padding:45px 0 66px}.section-head{display:flex;justify-content:space-between;align-items:end;gap:18px;margin-bottom:22px}.section-head h2{font:800 clamp(27px,4vw,38px) Manrope;letter-spacing:-1.6px;margin:8px 0 0}.section-head p{margin:0;color:var(--muted)}.categories{display:grid;grid-template-columns:repeat(5,1fr);gap:13px}.category{min-height:126px;border-radius:17px;background:white;border:1px solid var(--line);padding:18px;display:flex;flex-direction:column;justify-content:space-between;transition:.2s}.category:hover{transform:translateY(-4px);border-color:#b8c79a;box-shadow:0 12px 25px #263b200e}.category-icon{width:40px;height:40px;display:grid;place-items:center;border-radius:13px;background:#eff3e5;font-size:20px}.category strong{font:700 15px Manrope}.arrow{color:#819747}.feature{display:grid;grid-template-columns:1fr 1fr;gap:36px;align-items:center;padding:32px;border-radius:27px;background:#e8eddc}.feature-visual{height:270px;border-radius:20px;background:linear-gradient(145deg,#d58e60,#9d5438 55%,#412e2a);position:relative;overflow:hidden;display:grid;place-items:center;color:#f6e2c5;font-size:90px}.feature-visual:after{content:'';position:absolute;width:250px;height:250px;border:1px solid #ffffff55;border-radius:50%;box-shadow:0 0 0 25px #ffffff12,0 0 0 55px #ffffff0b}.feature-copy h2{font:800 clamp(29px,4vw,45px)/1.05 Manrope;letter-spacing:-1.8px;margin:11px 0}.feature-copy p{color:var(--muted);line-height:1.75}.footer{padding:27px 0;border-top:1px solid var(--line);display:flex;justify-content:space-between;gap:14px;color:var(--muted);font-size:13px}.footer b{color:var(--ink)}@media(max-width:800px){.nav{display:none}.hero{grid-template-columns:1fr;gap:25px;padding-top:38px}.hero h1{letter-spacing:-2.5px}.visual{height:330px}.categories{grid-template-columns:repeat(2,1fr)}.category:last-child{grid-column:span 2}.feature{grid-template-columns:1fr;padding:20px}.feature-visual{height:220px}.section-head{align-items:flex-start;flex-direction:column}.topbar{height:70px}.nav-cta .text-link{display:none}}@media(max-width:430px){.shell{width:90%}.hero h1{font-size:43px}.searchbox{flex-wrap:wrap}.searchbox .button{width:100%}.visual{height:280px}.categories{gap:9px}.category{min-height:112px;padding:14px}.footer{flex-direction:column}}
    </style>
</head>
<body>
<div class="shell">
    <header class="topbar">
        <a class="brand" href="/">billet<span>.ma</span></a>
        <nav class="nav" aria-label="Navigation principale"><a href="#evenements">Événements</a><a href="#categories">Catégories</a><a href="#organisateurs">Organisateurs</a></nav>
        <div class="nav-cta">@auth @if(auth()->user()->role === 'organizer')<a class="text-link" href="{{ route('organizer.dashboard') }}">Mon espace organisateur</a>@else<a class="text-link" href="#">{{ auth()->user()->name }}</a>@endif<form method="post" action="{{ route('logout') }}">@csrf<button class="button outline" type="submit">Déconnexion</button></form>@else<a class="text-link" href="{{ route('login') }}">Se connecter</a><a class="button" href="{{ route('register') }}">Créer un compte <span aria-hidden="true">↗</span></a>@endauth</div>
    </header>
    <main>
        @if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
        <section class="hero">
            <div>
                <div class="eyebrow">La billetterie des belles sorties</div>
                <h1>Le Maroc a rendez-vous <em>avec vous.</em></h1>
                <p>Concerts, culture, festivals et expériences à vivre. Trouvez votre prochain événement et gardez vos billets dans la poche.</p>
                <form class="searchbox" action="#evenements" method="get"><span class="glass" aria-hidden="true">⌕</span><input name="q" placeholder="Un événement, une ville, une date…" aria-label="Rechercher un événement"><button class="button lime" type="submit">Trouver une sortie <span aria-hidden="true">→</span></button></form>
                <div class="hero-note"><span>Billets avec QR sécurisé</span><span>Événements vérifiés</span></div>
            </div>
            <div class="visual" role="img" aria-label="Ambiance d’un événement au Maroc"><div class="visual-art" aria-hidden="true">✳</div><div class="floating-card top"><small>À vivre bientôt <span class="spark">✦</span></small><strong>Des moments qui restent</strong></div><div class="floating-card bottom"><small>Prochaine destination</small><strong>Casablanca · Rabat · partout</strong></div></div>
        </section>
        <section class="section" id="categories">
            <div class="section-head"><div><div class="eyebrow">À chacun sa sortie</div><h2>Qu’est-ce qui vous tente ?</h2></div><p>Explorez par ambiance</p></div>
            <div class="categories">
                <a class="category" href="#evenements"><span class="category-icon">♫</span><strong>Concerts <span class="arrow">↗</span></strong></a>
                <a class="category" href="#evenements"><span class="category-icon">✦</span><strong>Festivals <span class="arrow">↗</span></strong></a>
                <a class="category" href="#evenements"><span class="category-icon">◉</span><strong>Culture <span class="arrow">↗</span></strong></a>
                <a class="category" href="#evenements"><span class="category-icon">☻</span><strong>Humour <span class="arrow">↗</span></strong></a>
                <a class="category" href="#evenements"><span class="category-icon">✺</span><strong>Expériences <span class="arrow">↗</span></strong></a>
            </div>
        </section>
        <section class="section" id="evenements">
            <div class="feature">
                <div class="feature-visual" aria-hidden="true">✺</div>
                <div class="feature-copy"><div class="eyebrow">Vous organisez un événement ?</div><h2>Votre événement mérite sa scène.</h2><p>Présentez votre événement, gérez vos billets et suivez vos réservations depuis un espace organisateur dédié.</p>@auth @if(auth()->user()->role === 'organizer')<a class="button" href="{{ route('organizer.dashboard') }}">Ouvrir mon espace <span aria-hidden="true">→</span></a>@else<a class="button" href="{{ route('register') }}">Créer un compte organisateur <span aria-hidden="true">→</span></a>@endif @else<a class="button" href="{{ route('register') }}">Créer un compte organisateur <span aria-hidden="true">→</span></a>@endauth</div>
            </div>
        </section>
    </main>
    <footer class="footer"><b>billet.ma</b><span>Les sorties commencent ici · Maroc</span><span>© {{ date('Y') }} Billet.ma</span></footer>
</div>
</body>
</html>
