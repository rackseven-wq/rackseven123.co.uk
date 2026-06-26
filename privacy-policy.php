<?php
$h=isset($_SERVER["HTTP_HOST"])?$_SERVER["HTTP_HOST"]:"";
$local=($h==="localhost"||strpos($h,"localhost")===0||strpos($h,"127.")===0);
$p=[
  "home"     =>$local?"index.php":"/v3/",
  "services" =>$local?"services.php":"/v3/services",
  "portfolio"=>$local?"portfolio.php":"/v3/portfolio",
  "about"    =>$local?"about.php":"/v3/about",
  "contact"  =>$local?"contact.php":"/v3/contact",
  "privacy"  =>$local?"privacy-policy.php":"/v3/privacy-policy",
  "terms"    =>$local?"terms.php":"/v3/terms",
  "pricing"  =>$local?"index.php#pricing":"/v3/#pricing",
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Privacy Policy & Cookie Notice — RackSeven Technology</title>
<meta name="description" content="RackSeven Technology Privacy Policy and Cookie Notice. How we collect, use and protect your personal data under UK GDPR."/>
<link rel="canonical" href="https://rackseventech.co.uk/privacy-policy"/>
<meta name="robots" content="noindex,follow"/>
<!-- Open Graph -->
<meta property="og:type"        content="website"/>
<meta property="og:url"         content="https://rackseventech.co.uk/privacy-policy"/>
<meta property="og:title"       content="Privacy Policy & Cookie Notice — RackSeven Technology"/>
<meta property="og:description" content="RackSeven Technology Privacy Policy and Cookie Notice. How we collect, use and protect your personal data under UK GDPR."/>
<meta property="og:image"       content="https://rackseventech.co.uk/assets/img/og-image.jpg"/>
<meta property="og:site_name"   content="RackSeven Technology"/>
<!-- Twitter Card -->
<meta name="twitter:card"        content="summary_large_image"/>
<meta name="twitter:site"        content="@rack_seven"/>
<meta name="twitter:title"       content="Privacy Policy & Cookie Notice — RackSeven Technology"/>
<meta name="twitter:description" content="RackSeven Technology Privacy Policy and Cookie Notice. How we collect, use and protect your personal data under UK GDPR."/>
<meta name="twitter:image"       content="https://rackseventech.co.uk/assets/img/og-image.jpg"/>
<!-- Favicon -->
<link rel="icon" type="image/x-icon" href="images/favicon.ico"/>
<link rel="icon" type="image/png" sizes="96x96" href="images/favicon-32x32.png"/>
<link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon.png"/>
<link rel="manifest" href="images/site.webmanifest"/>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"/>
<style>
/* ── RESET & ROOT ── */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
  --bg:#f0f5ff;--bg2:#e8effd;--surface:#ffffff;--card:#ffffff;--card2:#f4f7ff;
  --border:rgba(59,130,246,.13);--border2:rgba(59,130,246,.22);
  --accent:#2563eb;--accent2:#3b82f6;--alo:rgba(37,99,235,.08);--amd:rgba(37,99,235,.2);
  --sky:#0ea5e9;--indigo:#4f46e5;--green:#16a34a;
  --text:#0f172a;--muted:#475569;--muted2:#94a3b8;
  --head:'Outfit',sans-serif;--body:'Plus Jakarta Sans',sans-serif;
}
html{scroll-behavior:smooth;}
body{background:var(--bg);color:var(--text);font-family:var(--body);font-size:16px;line-height:1.65;overflow-x:hidden;}
::-webkit-scrollbar{width:4px;}::-webkit-scrollbar-track{background:var(--bg);}::-webkit-scrollbar-thumb{background:var(--accent);border-radius:2px;}

/* ── ANIMATED BACKGROUND ── */
.bg-mesh{position:fixed;inset:0;z-index:0;pointer-events:none;overflow:hidden;}
.bg-mesh::before{content:'';position:absolute;width:900px;height:900px;border-radius:50%;background:radial-gradient(circle,rgba(37,99,235,.12) 0%,transparent 70%);top:-300px;right:-200px;animation:meshDrift 18s ease-in-out infinite alternate;}
.bg-mesh::after{content:'';position:absolute;width:700px;height:700px;border-radius:50%;background:radial-gradient(circle,rgba(14,165,233,.1) 0%,transparent 70%);bottom:-200px;left:-150px;animation:meshDrift 22s ease-in-out infinite alternate-reverse;}
@keyframes meshDrift{to{transform:translate(60px,40px);}}
.grid-lines{position:fixed;inset:0;z-index:0;pointer-events:none;background-image:linear-gradient(rgba(37,99,235,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(37,99,235,.04) 1px,transparent 1px);background-size:60px 60px;}

/* ── NAV ── */
nav{position:fixed;top:0;left:0;right:0;z-index:200;display:flex;align-items:center;justify-content:space-between;padding:0 5%;height:70px;background:rgba(240,245,255,.85);backdrop-filter:blur(20px) saturate(1.8);border-bottom:1px solid var(--border);transition:background .3s,box-shadow .3s;}
nav.scrolled{background:rgba(255,255,255,.95);box-shadow:0 2px 20px rgba(37,99,235,.08);}
.nav-logo{font-family:var(--head);font-weight:800;color:var(--text);text-decoration:none;display:flex;align-items:center;gap:.45rem;letter-spacing:-.02em;}
.logo-text{display:flex;flex-direction:column;line-height:1;}
.logo-main{font-size:1.3rem;font-weight:800;color:var(--text);letter-spacing:-.02em;}
@media(min-width:769px){.logo-main{font-size:1.65rem;}}
.logo-sub{font-size:.68rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--accent);margin-top:.05rem;}
.logo-dot{width:9px;height:9px;border-radius:50%;background:var(--accent);display:inline-block;animation:blink 2.4s ease-in-out infinite;}
@keyframes blink{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(.7)}}
.nav-links{display:flex;gap:1.6rem;list-style:none;}
.nav-links a{color:var(--muted);text-decoration:none;font-size:.88rem;font-weight:600;letter-spacing:.04em;text-transform:uppercase;transition:color .2s;}
.nav-links a:hover,.nav-links a.active{color:var(--accent);}
.nav-cta{background:var(--accent);color:#fff;padding:.52rem 1.2rem;border-radius:8px;font-weight:700;font-size:.8rem;text-decoration:none;transition:all .2s;box-shadow:0 4px 14px rgba(37,99,235,.3);white-space:nowrap;}
.nav-cta:hover{background:var(--indigo);transform:translateY(-1px);box-shadow:0 6px 20px rgba(37,99,235,.4);}
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;background:none;border:1px solid var(--border2);border-radius:8px;padding:8px 9px;}
.hamburger span{display:block;width:20px;height:2px;background:var(--text);border-radius:2px;transition:all .3s;}
.mob-overlay{display:none;position:fixed;inset:0;z-index:209;background:rgba(15,23,42,.4);backdrop-filter:blur(2px);}
.mob-overlay.open{display:block;}
.mob-menu{display:none;position:fixed;top:0;right:0;bottom:0;z-index:210;background:#fff;flex-direction:column;align-items:flex-end;justify-content:flex-start;gap:0;width:78%;max-width:300px;padding:1.5rem 1.75rem 3rem;box-shadow:-4px 0 40px rgba(37,99,235,.12);border-left:1px solid var(--border);}
.mob-menu.open{display:flex;}
.mob-menu-header{display:flex;justify-content:space-between;align-items:center;width:100%;margin-bottom:1.5rem;padding-bottom:1rem;border-bottom:1px solid var(--border);}
.mob-logo{font-family:var(--head);font-size:1rem;font-weight:800;color:var(--text);}
.mob-close{background:none;border:1px solid var(--border2);border-radius:6px;padding:.3rem .6rem;cursor:pointer;color:var(--muted);font-size:.9rem;line-height:1;}
.mob-menu a{color:var(--text);text-decoration:none;font-family:var(--head);font-size:1.05rem;font-weight:700;width:100%;text-align:right;padding:.75rem 0;border-bottom:1px solid var(--border);transition:color .2s;display:block;}
.mob-menu a:last-child{border-bottom:none;}
.mob-menu a:hover{color:var(--accent);}
.mob-menu a.mob-cta{color:var(--accent);}

/* ── LAYOUT ── */
section,main{position:relative;z-index:1;}
.container{max-width:880px;margin:0 auto;padding:0 5%;}

/* ── PAGE HEADER ── */
.page-header{margin-top:70px;padding:3.5rem 0 2.5rem;position:relative;z-index:1;}
.page-header .container{display:flex;flex-direction:column;align-items:flex-start;}
.stag{display:inline-flex;align-items:center;gap:.5rem;font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--accent);margin-bottom:1rem;}
.stag::before{content:'';width:18px;height:2px;background:var(--accent);border-radius:1px;}
.page-header h1{font-family:var(--head);font-size:clamp(2rem,4vw,3rem);font-weight:800;letter-spacing:-.03em;line-height:1.1;color:var(--text);margin-bottom:.75rem;}
.page-header .meta{font-size:.82rem;color:var(--muted2);font-weight:500;display:flex;flex-wrap:wrap;gap:1.5rem;}
.page-header .meta span{display:flex;align-items:center;gap:.4rem;}

/* ── TOC ── */
.toc-card{background:#fff;border:1.5px solid var(--border2);border-radius:18px;padding:1.75rem 2rem;margin-bottom:2.5rem;box-shadow:0 4px 24px rgba(37,99,235,.07);}
.toc-card h2{font-family:var(--head);font-size:1rem;font-weight:700;color:var(--text);margin-bottom:1rem;letter-spacing:-.01em;}
.toc-list{list-style:none;display:grid;grid-template-columns:1fr 1fr;gap:.3rem .5rem;}
.toc-list li a{color:var(--accent);text-decoration:none;font-size:.85rem;font-weight:600;transition:color .2s;}
.toc-list li a:hover{color:var(--indigo);}
.toc-list li::before{content:'→ ';color:var(--muted2);font-size:.75rem;}

/* ── CONTENT ── */
.doc-content{background:#fff;border:1.5px solid var(--border);border-radius:24px;padding:2.75rem 3rem;margin-bottom:3rem;box-shadow:0 4px 40px rgba(37,99,235,.06);}
.doc-content section{margin-bottom:2.75rem;}
.doc-content section:last-child{margin-bottom:0;}
.doc-content h2{font-family:var(--head);font-size:1.3rem;font-weight:800;color:var(--text);letter-spacing:-.02em;margin-bottom:.9rem;padding-top:1.5rem;border-top:1.5px solid var(--border);display:flex;align-items:center;gap:.65rem;}
.doc-content section:first-child h2{padding-top:0;border-top:none;}
.sec-num{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:var(--alo);border:1.5px solid var(--amd);font-family:var(--head);font-size:.72rem;font-weight:800;color:var(--accent);flex-shrink:0;}
.doc-content h3{font-family:var(--head);font-size:1rem;font-weight:700;color:var(--text);margin:1.25rem 0 .5rem;}
.doc-content p{color:var(--muted);font-size:.93rem;line-height:1.75;margin-bottom:.75rem;}
.doc-content p:last-child{margin-bottom:0;}
.doc-content ul,.doc-content ol{padding-left:1.4rem;color:var(--muted);font-size:.93rem;line-height:1.75;margin-bottom:.75rem;}
.doc-content li{margin-bottom:.35rem;}
.doc-content a{color:var(--accent);font-weight:600;text-decoration:none;}
.doc-content a:hover{text-decoration:underline;}
.doc-content strong{color:var(--text);font-weight:700;}

/* ── HIGHLIGHT BOXES ── */
.info-box{background:linear-gradient(135deg,#eff6ff,#e8effd);border:1.5px solid var(--border2);border-radius:14px;padding:1.25rem 1.5rem;margin:1.25rem 0;font-size:.88rem;color:var(--muted);line-height:1.65;}
.info-box strong{color:var(--accent);}
.warn-box{background:rgba(37,99,235,.05);border-left:4px solid var(--accent);border-radius:0 10px 10px 0;padding:1rem 1.25rem;margin:1.25rem 0;font-size:.88rem;color:var(--muted);}
.warn-box strong{color:var(--text);}

/* ── COOKIE TABLE ── */
.cookie-table{width:100%;border-collapse:collapse;margin:1rem 0;font-size:.85rem;}
.cookie-table th{background:var(--alo);color:var(--accent);font-family:var(--head);font-weight:700;font-size:.75rem;letter-spacing:.06em;text-transform:uppercase;padding:.65rem .9rem;text-align:left;border-bottom:2px solid var(--border2);}
.cookie-table td{padding:.65rem .9rem;border-bottom:1px solid var(--border);color:var(--muted);vertical-align:top;}
.cookie-table tr:last-child td{border-bottom:none;}
.cookie-table tr:hover td{background:var(--card2);}
.ct-badge{display:inline-block;padding:.18rem .65rem;border-radius:100px;font-size:.7rem;font-weight:700;letter-spacing:.04em;}
.ct-ess{background:rgba(22,163,74,.12);color:#15803d;}
.ct-ana{background:rgba(37,99,235,.1);color:var(--accent);}
.ct-mkt{background:rgba(79,70,229,.1);color:var(--indigo);}

/* ── DIVIDER ── */
.doc-divider{border:none;border-top:1.5px solid var(--border);margin:3rem 0;}

/* ── FOOTER ── */
footer{position:relative;z-index:1;background:#fff;border-top:1px solid var(--border);padding:3rem 0 2rem;}
.ft{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:3rem;margin-bottom:2.5rem;}
.fb-brand p{color:var(--muted);font-size:.85rem;line-height:1.65;margin-top:.5rem;}
.footer-logo-text{font-family:var(--head);font-size:1.3rem;font-weight:800;color:var(--text);display:flex;align-items:center;gap:.4rem;}
.fsoc{display:flex;gap:.5rem;margin-top:1.25rem;}
.sl{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:8px;border:1.5px solid var(--border2);color:var(--muted);font-size:.78rem;font-weight:700;text-decoration:none;transition:all .2s;}
.sl:hover{border-color:var(--accent);color:var(--accent);background:var(--alo);}
.fc h4{font-family:var(--head);font-size:.78rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted2);margin-bottom:1rem;}
.fc a{display:block;color:var(--muted);text-decoration:none;font-size:.85rem;margin-bottom:.5rem;transition:color .2s;}
.fc a:hover{color:var(--accent);}
.fb-bot{border-top:1px solid var(--border);padding-top:1.5rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;}
.fb-bot p{font-size:.78rem;color:var(--muted2);}
.fb-bot div{display:flex;gap:1.5rem;}
.fb-bot a{color:var(--muted2);font-size:.78rem;text-decoration:none;transition:color .2s;}
.fb-bot a:hover{color:var(--accent);}

/* ── RESPONSIVE ── */
@media(max-width:768px){
  .nav-links,.nav-cta{display:none;}
  .hamburger{display:flex;}
  .toc-list{grid-template-columns:1fr;}
  .doc-content{padding:1.75rem 1.25rem;}
  .ft{grid-template-columns:1fr 1fr;gap:2rem;}
  .fb-bot{flex-direction:column;align-items:flex-start;}
}
@media(max-width:480px){
  .ft{grid-template-columns:1fr;}
  .cookie-table{font-size:.78rem;}
}

/* ── COOKIE BANNER ── */
#cookie-banner{position:fixed;bottom:0;left:0;right:0;z-index:9999;display:flex;justify-content:center;padding:1rem 1.25rem 1.25rem;background:transparent;pointer-events:none;transform:translateY(110%);transition:transform .5s cubic-bezier(.34,1.3,.64,1);}
#cookie-banner.show{transform:translateY(0);pointer-events:all;}
.ck-card{width:100%;max-width:840px;background:rgba(255,255,255,.97);backdrop-filter:blur(24px) saturate(1.8);border:1.5px solid var(--border2);border-radius:20px;box-shadow:0 8px 48px rgba(37,99,235,.14),0 2px 12px rgba(37,99,235,.08);padding:1.5rem 1.75rem;display:flex;align-items:center;gap:1.5rem;flex-wrap:wrap;}
.ck-icon{width:44px;height:44px;border-radius:12px;background:var(--alo);border:1.5px solid var(--amd);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;}
.ck-body{flex:1;min-width:200px;}
.ck-body h3{font-family:var(--head);font-size:.98rem;font-weight:800;color:var(--text);letter-spacing:-.01em;margin-bottom:.3rem;}
.ck-body p{font-size:.8rem;color:var(--muted);line-height:1.6;margin:0;}
.ck-body a{color:var(--accent);font-weight:600;text-decoration:none;}
.ck-body a:hover{text-decoration:underline;}
.ck-actions{display:flex;gap:.6rem;flex-shrink:0;align-items:center;flex-wrap:wrap;}
.ck-btn{display:inline-flex;align-items:center;justify-content:center;gap:.4rem;border-radius:10px;font-family:var(--body);font-size:.82rem;font-weight:700;padding:.6rem 1.35rem;cursor:pointer;border:none;transition:all .2s;white-space:nowrap;letter-spacing:.01em;}
.ck-accept{background:var(--accent);color:#fff;box-shadow:0 4px 16px rgba(37,99,235,.28);}
.ck-accept:hover{background:var(--indigo);transform:translateY(-1px);box-shadow:0 6px 22px rgba(37,99,235,.38);}
.ck-reject{background:transparent;color:var(--muted);border:1.5px solid var(--border2)!important;box-shadow:none;}
.ck-reject:hover{border-color:var(--muted2)!important;color:var(--text);background:var(--bg);}
.ck-close{background:none;border:none;color:var(--muted2);font-size:1rem;cursor:pointer;padding:.25rem;line-height:1;border-radius:6px;transition:color .2s,background .2s;flex-shrink:0;margin-left:.25rem;}
.ck-close:hover{color:var(--text);background:var(--bg2);}
.ck-toast{position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;background:#fff;border:1.5px solid rgba(22,163,74,.25);border-left:4px solid #16a34a;border-radius:12px;padding:.9rem 1.2rem;font-size:.82rem;color:var(--muted);font-family:var(--body);box-shadow:0 4px 24px rgba(22,163,74,.12);display:flex;align-items:center;gap:.6rem;opacity:0;transform:translateY(10px);transition:opacity .3s ease,transform .3s ease;pointer-events:none;max-width:280px;}
.ck-toast.show{opacity:1;transform:translateY(0);}
.ck-toast strong{color:#15803d;}
@media(max-width:600px){.ck-card{padding:1.25rem;gap:1rem;border-radius:16px;position:relative;}.ck-icon{display:none;}.ck-actions{width:100%;justify-content:stretch;}.ck-btn{flex:1;text-align:center;}.ck-close{position:absolute;top:.85rem;right:.85rem;}}
</style>
</head>
<body>
<div class="bg-mesh"></div>
<div class="grid-lines"></div>

<!-- ── COOKIE CONSENT BANNER ── -->
<div id="cookie-banner" role="dialog" aria-modal="true" aria-label="Cookie consent">
  <div class="ck-card">
    <div class="ck-icon">🍪</div>
    <div class="ck-body">
      <h3>We use cookies</h3>
      <p>We use essential cookies to keep the site running and optional analytics cookies to understand how visitors use it. No data is sold. Read our <a href="<?=$p['privacy']?>">Privacy Policy &amp; Cookie Notice</a> for full details.</p>
    </div>
    <div class="ck-actions">
      <button class="ck-btn ck-accept" id="ck-accept">✓ Accept All</button>
      <button class="ck-btn ck-reject" id="ck-reject">Essential Only</button>
      <button class="ck-close" id="ck-dismiss" aria-label="Dismiss">✕</button>
    </div>
  </div>
</div>
<!-- ── COOKIE ACCEPTED TOAST ── -->
<div class="ck-toast" id="ck-toast">
  <span>✅</span> <span><strong>Preferences saved.</strong> You can change this anytime via the Privacy link in the footer.</span>
</div>

<!-- NAV -->
<nav id="nav">
  <a href="<?=$p['home']?>" class="nav-logo">
    <span class="logo-dot"></span>
    <span class="logo-text">
      <span class="logo-main">RackSeven</span>
      <span class="logo-sub">Technology</span>
    </span>
  </a>
  <ul class="nav-links">
    <li><a href="<?=$p['home']?>">Home</a></li>
    <li><a href="<?=$p['services']?>">Services</a></li>
    <li><a href="<?=$p['portfolio']?>">Work</a></li>
    <li><a href="<?=$p['about']?>">About</a></li>
    <li><a href="<?=$p['contact']?>">Contact</a></li>
  </ul>
  <a href="<?=$p['contact']?>" class="nav-cta">Book a Call →</a>
  <button class="hamburger" id="hbg" aria-label="Open menu"><span></span><span></span><span></span></button>
</nav>
<div class="mob-overlay" id="mobOverlay"></div>
<div class="mob-menu" id="mob">
  <div class="mob-menu-header">
    <span class="mob-logo">RackSeven</span>
    <button class="mob-close" id="mclose" aria-label="Close menu">✕</button>
  </div>
  <a href="<?=$p['home']?>">Home</a>
  <a href="<?=$p['services']?>">Services</a>
  <a href="<?=$p['portfolio']?>">Work</a>
  <a href="<?=$p['about']?>">About</a>
  <a href="<?=$p['contact']?>">Contact</a>
  <a href="<?=$p['contact']?>" class="mob-cta" style="font-weight:700;margin-top:.5rem;">Book a Call →</a>
</div>

<!-- PAGE HEADER -->
<div class="page-header">
  <div class="container">
    <div class="stag">Legal</div>
    <h1>Privacy Policy &amp;<br>Cookie Notice</h1>
    <div class="meta">
      <span>📅 Effective: 1 January 2025</span>
      <span>📋 Last reviewed: June 2025</span>
      <span>🏛️ UK GDPR compliant</span>
    </div>
  </div>
</div>

<!-- MAIN CONTENT -->
<main>
<div class="container">

  <!-- TOC -->
  <div class="toc-card">
    <h2>Contents</h2>
    <ol class="toc-list">
      <li><a href="#s1">Who We Are</a></li>
      <li><a href="#s2">Data We Collect</a></li>
      <li><a href="#s3">How We Use Your Data</a></li>
      <li><a href="#s4">Legal Basis for Processing</a></li>
      <li><a href="#s5">Who We Share Data With</a></li>
      <li><a href="#s6">International Transfers</a></li>
      <li><a href="#s7">How Long We Keep Data</a></li>
      <li><a href="#s8">Your Rights</a></li>
      <li><a href="#s9">Cookie Notice</a></li>
      <li><a href="#s10">Security</a></li>
      <li><a href="#s11">Children</a></li>
      <li><a href="#s12">Changes to This Policy</a></li>
      <li><a href="#s13">Contact &amp; Complaints</a></li>
    </ol>
  </div>

  <div class="info-box">
    <strong>Plain-English Summary:</strong> RackSeven Technology is a UK-based software agency. We collect only the personal data we need to deliver our services and respond to enquiries. We do not sell your data. You have rights over your data under UK GDPR and can exercise them by emailing us at any time.
  </div>

  <!-- DOCUMENT -->
  <div class="doc-content">

    <section id="s1">
      <h2><span class="sec-num">1</span> Who We Are</h2>
      <p>RackSeven Technology Ltd ("<strong>RackSeven</strong>", "<strong>we</strong>", "<strong>us</strong>") is a technology agency registered in England and Wales, operating from London, UK. We provide AI-powered web applications, software development, automation, and technology consultation services to clients worldwide.</p>
      <p>For the purposes of UK data protection law, RackSeven Technology Ltd is the <strong>Data Controller</strong> in respect of personal data collected through this website and in connection with our services.</p>
      <p><strong>Registered address:</strong> London, United Kingdom<br/>
      <strong>Contact:</strong> <a href="mailto:hello@rackseventech.co.uk">hello@rackseventech.co.uk</a></p>
      <p>We are not currently required to register with the Information Commissioner's Office (ICO) but will do so if our processing activities require it. You can check the ICO register at <a href="https://ico.org.uk" target="_blank">ico.org.uk</a>.</p>
    </section>

    <section id="s2">
      <h2><span class="sec-num">2</span> Data We Collect</h2>

      <h3>2.1 Information you provide directly</h3>
      <ul>
        <li><strong>Enquiry and contact data:</strong> name, email address, telephone number, company name, and the content of your message when you complete our contact form or book a discovery call.</li>
        <li><strong>Project brief data:</strong> details about your project requirements, budget, timelines, and business context that you share during consultations or via email.</li>
        <li><strong>Communication data:</strong> the content of emails, messages, and calls exchanged between you and us in connection with a project.</li>
        <li><strong>Contractual data:</strong> billing address, company registration details, and payment references required to execute a client engagement agreement.</li>
      </ul>

      <h3>2.2 Information collected automatically</h3>
      <ul>
        <li><strong>Technical data:</strong> IP address, browser type and version, operating system, referral source, pages visited, time on site, and clickstream data collected via cookies and analytics tools.</li>
        <li><strong>Device data:</strong> device type, screen resolution, and locale.</li>
      </ul>

      <h3>2.3 Information from third parties</h3>
      <ul>
        <li>If you contact us via LinkedIn, Fiverr, Upwork, or similar platforms, we may receive the information you choose to share through those channels, subject to those platforms' own privacy policies.</li>
        <li>We do not purchase personal data from data brokers or third-party list providers.</li>
      </ul>
    </section>

    <section id="s3">
      <h2><span class="sec-num">3</span> How We Use Your Data</h2>
      <p>We use personal data for the following purposes:</p>
      <ul>
        <li><strong>Responding to enquiries</strong> — to reply to questions submitted via our contact form or email.</li>
        <li><strong>Delivering services</strong> — to provide software development, consultancy, and related services you have engaged us for under a contract.</li>
        <li><strong>Project management</strong> — to manage project milestones, communicate progress, and issue invoices.</li>
        <li><strong>Improving our website</strong> — to understand how visitors interact with rackseventech.co.uk and to fix technical issues.</li>
        <li><strong>Legal and compliance obligations</strong> — to comply with applicable UK law, including accounting, tax, and fraud-prevention requirements.</li>
        <li><strong>Marketing (with consent)</strong> — to send you relevant updates about our services, only where you have explicitly opted in. You may withdraw consent at any time.</li>
      </ul>
      <p>We do <strong>not</strong> use your data to make automated decisions that produce legal or similarly significant effects, and we do not profile you for advertising purposes.</p>
    </section>

    <section id="s4">
      <h2><span class="sec-num">4</span> Legal Basis for Processing</h2>
      <p>Under UK GDPR, we rely on the following legal bases:</p>
      <ul>
        <li><strong>Contract (Article 6(1)(b))</strong> — processing necessary to perform a contract with you or to take steps prior to entering a contract (e.g., responding to a project enquiry).</li>
        <li><strong>Legitimate interests (Article 6(1)(f))</strong> — processing necessary for our legitimate interests, such as improving our website and services, preventing fraud, and maintaining security, where these are not overridden by your interests or rights.</li>
        <li><strong>Legal obligation (Article 6(1)(c))</strong> — processing necessary to comply with UK law, including tax, accounting, and Companies House requirements.</li>
        <li><strong>Consent (Article 6(1)(a))</strong> — processing based on your explicit, freely given consent, such as the use of non-essential cookies or receipt of marketing communications. You may withdraw consent at any time without affecting the lawfulness of processing carried out prior to withdrawal.</li>
      </ul>
    </section>

    <section id="s5">
      <h2><span class="sec-num">5</span> Who We Share Data With</h2>
      <p>We do not sell, rent, or trade your personal data. We may share data with the following categories of trusted third parties, strictly for the purposes described in this policy:</p>
      <ul>
        <li><strong>Cloud and infrastructure providers</strong> (e.g., AWS, Vercel, Supabase) — to host our website and client project infrastructure.</li>
        <li><strong>Communication tools</strong> (e.g., Google Workspace, Calendly) — to manage email and schedule discovery calls.</li>
        <li><strong>Analytics providers</strong> (e.g., Google Analytics) — to understand website usage in aggregated, anonymised form.</li>
        <li><strong>Payment processors</strong> (e.g., Stripe, PayPal) — to process project invoices securely. We do not store card details ourselves.</li>
        <li><strong>Accounting and legal advisers</strong> — where required to fulfil our legal and professional obligations.</li>
        <li><strong>Law enforcement or regulatory authorities</strong> — where we are legally required or compelled to do so.</li>
      </ul>
      <p>All third-party processors are subject to appropriate data processing agreements and are required to protect personal data in accordance with UK GDPR.</p>
    </section>

    <section id="s6">
      <h2><span class="sec-num">6</span> International Transfers</h2>
      <p>Some of our third-party service providers are based outside the UK and the European Economic Area (EEA). Where personal data is transferred internationally, we ensure appropriate safeguards are in place, including:</p>
      <ul>
        <li>Transfers to countries deemed adequate by the UK Secretary of State;</li>
        <li>Standard Contractual Clauses (SCCs) approved for UK transfers (the UK Addendum to EU SCCs); or</li>
        <li>Binding Corporate Rules or other recognised transfer mechanisms.</li>
      </ul>
      <p>You may request further information about the specific safeguards applied to any international transfer by contacting us at <a href="mailto:hello@rackseventech.co.uk">hello@rackseventech.co.uk</a>.</p>
    </section>

    <section id="s7">
      <h2><span class="sec-num">7</span> How Long We Keep Data</h2>
      <p>We retain personal data only for as long as necessary for the purposes for which it was collected, or as required by applicable law.</p>
      <ul>
        <li><strong>Enquiry data (no engagement):</strong> 12 months from the date of last contact.</li>
        <li><strong>Client and project data:</strong> 6 years from the end of the engagement, as required under UK tax and contract law.</li>
        <li><strong>Financial and accounting records:</strong> 6 years from the end of the relevant tax year (as required by HMRC).</li>
        <li><strong>Website analytics data:</strong> 26 months (Google Analytics default, configured accordingly).</li>
        <li><strong>Marketing correspondence:</strong> Until you unsubscribe or withdraw consent.</li>
      </ul>
      <p>After the relevant retention period, data is securely deleted or anonymised.</p>
    </section>

    <section id="s8">
      <h2><span class="sec-num">8</span> Your Rights</h2>
      <p>Under UK GDPR, you have the following rights in relation to your personal data:</p>
      <ul>
        <li><strong>Right of access</strong> — to request a copy of the personal data we hold about you (Subject Access Request).</li>
        <li><strong>Right to rectification</strong> — to ask us to correct inaccurate or incomplete data.</li>
        <li><strong>Right to erasure</strong> — to request deletion of your data where there is no compelling reason for continued processing.</li>
        <li><strong>Right to restrict processing</strong> — to ask us to limit how we use your data in certain circumstances.</li>
        <li><strong>Right to data portability</strong> — to receive your data in a structured, machine-readable format where processing is based on consent or contract and is carried out automatically.</li>
        <li><strong>Right to object</strong> — to object to processing based on legitimate interests or for direct marketing purposes.</li>
        <li><strong>Rights related to automated decision-making</strong> — not to be subject to solely automated decisions that have a significant effect on you.</li>
        <li><strong>Right to withdraw consent</strong> — at any time, where processing is based on consent.</li>
      </ul>
      <div class="info-box">
        <strong>How to exercise your rights:</strong> Send a request to <a href="mailto:hello@rackseventech.co.uk">hello@rackseventech.co.uk</a>. We will respond within 30 days (one calendar month) as required by UK GDPR. We do not charge a fee for reasonable requests. We may need to verify your identity before acting on a request.
      </div>
    </section>

    <section id="s9">
      <h2><span class="sec-num">9</span> Cookie Notice</h2>

      <h3>9.1 What are cookies?</h3>
      <p>Cookies are small text files stored on your device when you visit a website. They help websites function correctly, remember your preferences, and provide anonymous usage statistics.</p>

      <h3>9.2 Cookies we use</h3>
      <table class="cookie-table">
        <thead>
          <tr>
            <th>Cookie / Tool</th>
            <th>Type</th>
            <th>Purpose</th>
            <th>Duration</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Session cookie</strong></td>
            <td><span class="ct-badge ct-ess">Essential</span></td>
            <td>Maintains your session state while browsing the site.</td>
            <td>Session</td>
          </tr>
          <tr>
            <td><strong>CSRF token</strong></td>
            <td><span class="ct-badge ct-ess">Essential</span></td>
            <td>Protects the contact form against cross-site request forgery attacks.</td>
            <td>Session</td>
          </tr>
          <tr>
            <td><strong>Google Analytics (_ga, _gid)</strong></td>
            <td><span class="ct-badge ct-ana">Analytics</span></td>
            <td>Tracks anonymous page views, referral sources, and session data to help us improve the website.</td>
            <td>Up to 2 years</td>
          </tr>
          <tr>
            <td><strong>Google Analytics (_gat)</strong></td>
            <td><span class="ct-badge ct-ana">Analytics</span></td>
            <td>Throttles the request rate to Google's servers.</td>
            <td>1 minute</td>
          </tr>
          <tr>
            <td><strong>Calendly</strong></td>
            <td><span class="ct-badge ct-ana">Analytics</span></td>
            <td>Set by the Calendly booking widget to track booking conversions, if embedded on the contact page.</td>
            <td>Up to 1 year</td>
          </tr>
        </tbody>
      </table>

      <h3>9.3 Your cookie choices</h3>
      <p>When you first visit our website, a cookie consent banner will request your consent for non-essential (analytics) cookies. You may:</p>
      <ul>
        <li><strong>Accept all cookies</strong> — to allow essential and analytics cookies.</li>
        <li><strong>Accept essential only</strong> — to block analytics and marketing cookies while still using the site.</li>
        <li><strong>Change your preferences</strong> — at any time by clicking the "Cookie Settings" link in the footer or by clearing your browser cookies and revisiting the site.</li>
      </ul>
      <p>You can also control cookies through your browser settings. Note that disabling all cookies may affect the functionality of this website. For more information on managing cookies, visit <a href="https://www.aboutcookies.org" target="_blank">aboutcookies.org</a>.</p>

      <div class="warn-box">
        <strong>Note:</strong> Essential cookies do not require consent as they are strictly necessary for the website to function. Consent is only required for analytics and marketing cookies.
      </div>
    </section>

    <section id="s10">
      <h2><span class="sec-num">10</span> Security</h2>
      <p>We implement appropriate technical and organisational measures to protect your personal data against unauthorised access, accidental loss, alteration, or disclosure. These include:</p>
      <ul>
        <li>HTTPS/TLS encryption across all web communications;</li>
        <li>Access controls limiting who within our team can access client data;</li>
        <li>Secure, encrypted storage for sensitive project files;</li>
        <li>Use of reputable, ISO 27001-certified cloud infrastructure providers.</li>
      </ul>
      <p>No method of transmission over the internet is 100% secure. If you have reason to believe that your interaction with us is no longer secure, please contact us immediately at <a href="mailto:hello@rackseventech.co.uk">hello@rackseventech.co.uk</a>.</p>
    </section>

    <section id="s11">
      <h2><span class="sec-num">11</span> Children</h2>
      <p>Our website and services are not directed at children under the age of 16. We do not knowingly collect personal data from children. If you believe a child has submitted personal data to us, please contact us and we will delete it promptly.</p>
    </section>

    <section id="s12">
      <h2><span class="sec-num">12</span> Changes to This Policy</h2>
      <p>We may update this Privacy Policy from time to time to reflect changes in our practices or in applicable law. When we make material changes, we will update the "Last reviewed" date at the top of this page and, where appropriate, notify you by email.</p>
      <p>We encourage you to review this policy periodically. Continued use of our website after any update constitutes your acknowledgement of the revised policy.</p>
    </section>

    <section id="s13">
      <h2><span class="sec-num">13</span> Contact &amp; Complaints</h2>
      <p>If you have any questions about this Privacy Policy, wish to exercise your rights, or have a concern about how we handle your personal data, please contact us:</p>
      <p>
        <strong>RackSeven Technology Ltd</strong><br/>
        London, United Kingdom<br/>
        <a href="mailto:hello@rackseventech.co.uk">hello@rackseventech.co.uk</a>
      </p>
      <p>If you are not satisfied with our response, you have the right to lodge a complaint with the <strong>Information Commissioner's Office (ICO)</strong>, the UK supervisory authority for data protection:</p>
      <ul>
        <li>Website: <a href="https://ico.org.uk" target="_blank">ico.org.uk</a></li>
        <li>Helpline: 0303 123 1113</li>
        <li>ICO, Wycliffe House, Water Lane, Wilmslow, Cheshire, SK9 5AF</li>
      </ul>
    </section>

  </div><!-- /doc-content -->

</div><!-- /container -->
</main>

<!-- FOOTER -->
<footer>
<div class="container">
  <div class="ft">
    <div class="fb-brand">
      <div class="footer-logo-text"><span class="logo-dot"></span> RackSeven</div>
      <p>AI-powered web apps, software &amp; automations for ambitious businesses worldwide. Based in London, UK. Serving globally.</p>
      <div class="fsoc">
        <a href="https://www.linkedin.com/company/racksevenonline/" class="sl" target="_blank">in</a>
        <a href="https://twitter.com/rack_seven" class="sl" target="_blank">𝕏</a>
        <a href="https://www.facebook.com/racksevenonline/" class="sl" target="_blank">f</a>
        <a href="https://www.instagram.com/rack_seven_technology/" class="sl" target="_blank">ig</a>
        <a href="https://api.whatsapp.com/send?phone=+441234567890" class="sl" target="_blank">wa</a>
      </div>
    </div>
    <div class="fc"><h4>Services</h4><a href="<?=$p['services']?>">AI Web Apps</a><a href="<?=$p['services']?>">Automation</a><a href="<?=$p['services']?>">Mobile Apps</a><a href="<?=$p['services']?>">Consultation</a><a href="<?=$p['services']?>">Chatbots</a></div>
    <div class="fc"><h4>Company</h4><a href="<?=$p['about']?>">About</a><a href="<?=$p['portfolio']?>">Portfolio</a><a href="<?=$p['pricing']?>">Pricing</a><a href="<?=$p['contact']?>">Contact</a></div>
    <div class="fc"><h4>Legal</h4><a href="<?=$p['privacy']?>" style="color:var(--accent)">Privacy Policy</a><a href="<?=$p['terms']?>">Terms &amp; Conditions</a><a href="<?=$p['contact']?>">Contact Us</a></div>
  </div>
  <div class="fb-bot">
    <p>© 2018–2025 RackSeven Technology Ltd · London, UK. All rights reserved.</p>
    <div><a href="<?=$p['privacy']?>" style="color:var(--accent)">Privacy</a><a href="<?=$p['terms']?>">Terms</a></div>
  </div>
</div>
</footer>

<script>
const nav=document.getElementById('nav');
window.addEventListener('scroll',()=>nav.classList.toggle('scrolled',window.scrollY>60));
const hbg=document.getElementById('hbg'),mob=document.getElementById('mob'),mclose=document.getElementById('mclose'),overlay=document.getElementById('mobOverlay');
function openMenu(){mob.classList.add('open');overlay.classList.add('open');document.body.style.overflow='hidden';}
function closeMenu(){mob.classList.remove('open');overlay.classList.remove('open');document.body.style.overflow='';}
hbg.addEventListener('click',openMenu);
mclose.addEventListener('click',closeMenu);
overlay.addEventListener('click',closeMenu);
mob.querySelectorAll('a').forEach(a=>a.addEventListener('click',closeMenu));

/* ── COOKIE CONSENT ── */
const CONSENT_KEY='rs7_cookie_consent',CONSENT_VER='1';
const banner=document.getElementById('cookie-banner'),toast=document.getElementById('ck-toast');
const btnAccept=document.getElementById('ck-accept'),btnReject=document.getElementById('ck-reject'),btnDismiss=document.getElementById('ck-dismiss');
function getConsent(){try{const r=localStorage.getItem(CONSENT_KEY);if(!r)return null;const d=JSON.parse(r);return d.ver===CONSENT_VER?d:null;}catch(e){return null;}}
function saveConsent(a){try{localStorage.setItem(CONSENT_KEY,JSON.stringify({ver:CONSENT_VER,analytics:a,ts:Date.now()}));}catch(e){}}
function hideBanner(){banner.classList.remove('show');}
function showToast(){toast.classList.add('show');setTimeout(()=>toast.classList.remove('show'),3800);}
function loadAnalytics(){if(document.getElementById('ga-script'))return;const s=document.createElement('script');s.id='ga-script';s.async=true;s.src='https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX';document.head.appendChild(s);window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}window.gtag=gtag;gtag('js',new Date());gtag('config','G-XXXXXXXXXX',{anonymize_ip:true});}
btnAccept.addEventListener('click',()=>{saveConsent(true);hideBanner();loadAnalytics();showToast();});
btnReject.addEventListener('click',()=>{saveConsent(false);hideBanner();showToast();});
btnDismiss.addEventListener('click',()=>{hideBanner();});
window.addEventListener('DOMContentLoaded',()=>{const e=getConsent();/* No banner on privacy page */if(e&&e.analytics){loadAnalytics();}});
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&banner.classList.contains('show'))hideBanner();});
</script>
</body>
</html>
