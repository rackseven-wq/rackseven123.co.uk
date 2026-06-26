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
<title>Terms &amp; Conditions — RackSeven Technology</title>
<meta name="description" content="RackSeven Technology Terms and Conditions governing client engagements for software development and AI services."/>
<link rel="canonical" href="https://rackseventech.co.uk/terms"/>
<meta name="robots" content="noindex,follow"/>
<!-- Open Graph -->
<meta property="og:type"        content="website"/>
<meta property="og:url"         content="https://rackseventech.co.uk/terms"/>
<meta property="og:title"       content="Terms & Conditions — RackSeven Technology"/>
<meta property="og:description" content="RackSeven Technology Terms and Conditions governing client engagements for software development and AI services."/>
<meta property="og:image"       content="https://rackseventech.co.uk/assets/img/og-image.jpg"/>
<meta property="og:site_name"   content="RackSeven Technology"/>
<!-- Twitter Card -->
<meta name="twitter:card"        content="summary_large_image"/>
<meta name="twitter:site"        content="@rack_seven"/>
<meta name="twitter:title"       content="Terms & Conditions — RackSeven Technology"/>
<meta name="twitter:description" content="RackSeven Technology Terms and Conditions governing client engagements for software development and AI services."/>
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
    <h1>Terms &amp;<br>Conditions</h1>
    <div class="meta">
      <span>📅 Effective: 1 January 2025</span>
      <span>📋 Last reviewed: June 2025</span>
      <span>🇬🇧 Governed by English law</span>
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
      <li><a href="#t1">Definitions</a></li>
      <li><a href="#t2">Acceptance &amp; Formation</a></li>
      <li><a href="#t3">Scope of Services</a></li>
      <li><a href="#t4">Project Process &amp; Timelines</a></li>
      <li><a href="#t5">Fees &amp; Payment</a></li>
      <li><a href="#t6">Client Obligations</a></li>
      <li><a href="#t7">Intellectual Property</a></li>
      <li><a href="#t8">Confidentiality</a></li>
      <li><a href="#t9">Warranties &amp; Representations</a></li>
      <li><a href="#t10">Liability &amp; Indemnity</a></li>
      <li><a href="#t11">AI-Specific Provisions</a></li>
      <li><a href="#t12">Termination</a></li>
      <li><a href="#t13">Dispute Resolution</a></li>
      <li><a href="#t14">General</a></li>
    </ol>
  </div>

  <div class="info-box">
    <strong>Plain-English Summary:</strong> These Terms govern all paid client engagements with RackSeven Technology. They set out how projects are scoped, invoiced, and delivered; who owns the final work; and how disputes are handled. A project begins when both parties agree to a written proposal or Statement of Work. English law applies to all engagements.
  </div>

  <!-- DOCUMENT -->
  <div class="doc-content">

    <section id="t1">
      <h2><span class="sec-num">1</span> Definitions</h2>
      <p>In these Terms and Conditions:</p>
      <ul>
        <li><strong>"RackSeven"</strong> means RackSeven Technology Ltd, a company registered in England and Wales, with its principal place of business in London, UK.</li>
        <li><strong>"Client"</strong> means the individual, company, or organisation that has engaged RackSeven for services as set out in a Proposal or Statement of Work.</li>
        <li><strong>"Agreement"</strong> means these Terms and Conditions together with any applicable Proposal, Statement of Work, or written confirmation of engagement.</li>
        <li><strong>"Services"</strong> means the software development, AI integration, consultation, automation, or related technology services to be provided by RackSeven as described in the Proposal.</li>
        <li><strong>"Deliverables"</strong> means the code, software, designs, documentation, and other work products produced by RackSeven in performance of the Services.</li>
        <li><strong>"Proposal" / "Statement of Work (SOW)"</strong> means the written document (including email confirmation) setting out the scope, fees, timeline, and specific requirements of a particular engagement.</li>
        <li><strong>"Intellectual Property Rights"</strong> means all patents, copyrights, database rights, design rights, trademarks, trade secrets, and any other intellectual or industrial property rights, whether registered or unregistered.</li>
        <li><strong>"Confidential Information"</strong> means any non-public information disclosed by one party to the other in connection with the Agreement, whether marked as confidential or not.</li>
      </ul>
    </section>

    <section id="t2">
      <h2><span class="sec-num">2</span> Acceptance &amp; Formation of Contract</h2>
      <p>A binding contract is formed between RackSeven and the Client when:</p>
      <ul>
        <li>the Client accepts a Proposal or SOW in writing (including by email); <strong>and</strong></li>
        <li>the required deposit payment (as stated in the Proposal) has been received and cleared by RackSeven.</li>
      </ul>
      <p>These Terms and Conditions are incorporated by reference into every Proposal and SOW issued by RackSeven. By accepting a Proposal, the Client agrees to be bound by these Terms.</p>
      <p>Where there is a conflict between these Terms and the specific terms of a Proposal or SOW, the Proposal or SOW shall take precedence.</p>
      <p>RackSeven reserves the right to decline any engagement at its discretion, including prior to acceptance of a deposit.</p>
    </section>

    <section id="t3">
      <h2><span class="sec-num">3</span> Scope of Services</h2>

      <h3>3.1 Project scope</h3>
      <p>The Services to be performed are those described in the applicable Proposal or SOW. Any work not expressly included in the agreed scope is out of scope and will be subject to a separate written estimate and agreement.</p>

      <h3>3.2 Change requests</h3>
      <p>Either party may request a change to the agreed scope by submitting a written change request. RackSeven will assess the impact on timeline and fees and provide a written change order. No change to scope takes effect until both parties confirm it in writing.</p>
      <p>RackSeven is not obligated to commence out-of-scope work without a signed change order, and the Client is not obligated to approve any change order.</p>

      <h3>3.3 Website hosting and third-party services</h3>
      <p>Unless expressly stated in the Proposal, RackSeven does not provide hosting, domain registration, or ongoing subscription services. The Client is responsible for procuring and maintaining any third-party accounts (e.g., cloud hosting, API subscriptions) required to operate the Deliverables after launch.</p>
    </section>

    <section id="t4">
      <h2><span class="sec-num">4</span> Project Process &amp; Timelines</h2>

      <h3>4.1 Estimated timelines</h3>
      <p>Delivery timelines stated in a Proposal are estimates made in good faith. Actual timelines depend on the prompt receipt of Client materials, timely feedback, and the absence of significant scope changes. RackSeven will notify the Client as soon as reasonably practicable if a timeline is likely to be affected.</p>

      <h3>4.2 Client delays</h3>
      <p>Where a delay to the project is caused by the Client's failure to provide required information, access, approvals, or feedback within the timeframes agreed, RackSeven reserves the right to adjust the project timeline accordingly. Any additional costs caused by Client-side delays may be charged at RackSeven's then-current day rate.</p>

      <h3>4.3 Revisions</h3>
      <p>The number of revision rounds included in a project is stated in the Proposal. Additional revision rounds beyond those included will be quoted and charged separately. A "revision" means changes within the originally agreed scope; changes to scope are governed by clause 3.2.</p>

      <h3>4.4 Acceptance</h3>
      <p>Upon delivery of Deliverables, the Client has five (5) business days to notify RackSeven in writing of any material defects or non-conformances. Silence or use of the Deliverables after this period constitutes acceptance. Upon acceptance, final payment becomes due as per clause 5.</p>
    </section>

    <section id="t5">
      <h2><span class="sec-num">5</span> Fees &amp; Payment</h2>

      <h3>5.1 Fee structure</h3>
      <p>The fees for the Services are as set out in the Proposal. All fees are quoted in British Pounds Sterling (GBP) and exclusive of VAT unless otherwise stated. Where RackSeven is registered for VAT, applicable VAT will be added to invoices.</p>

      <h3>5.2 Payment schedule</h3>
      <p>Unless the Proposal specifies otherwise, the default payment schedule is:</p>
      <ul>
        <li><strong>50% deposit</strong> — due upon signing, before project work commences;</li>
        <li><strong>50% final payment</strong> — due upon delivery and acceptance of the final Deliverables.</li>
      </ul>
      <p>For larger projects, the Proposal may specify milestone-based payments. All milestone payments are due upon completion of the relevant milestone.</p>

      <h3>5.3 Payment terms</h3>
      <p>Invoices are payable within <strong>7 days</strong> of the invoice date unless otherwise specified. Accepted payment methods include bank transfer (BACS/CHAPS), Stripe, and PayPal. Specific payment details will be included on each invoice.</p>

      <h3>5.4 Late payment</h3>
      <p>In the event of late payment, RackSeven reserves the right to:</p>
      <ul>
        <li>charge interest on overdue amounts at the rate of 8% per annum above the Bank of England base rate, pursuant to the Late Payment of Commercial Debts (Interest) Act 1998;</li>
        <li>suspend all project work until outstanding invoices are settled;</li>
        <li>withhold delivery of code, files, or access credentials pending full payment.</li>
      </ul>

      <h3>5.5 Expenses</h3>
      <p>Any reasonable out-of-pocket expenses incurred by RackSeven in performing the Services (e.g., stock photography licences, required API credits, travel if agreed in advance) will be invoiced separately at cost, with receipts provided.</p>

      <h3>5.6 No refunds on deposits</h3>
      <p>Deposit payments are non-refundable once project work has commenced, except in the circumstances described in clause 12 (Termination by RackSeven). The deposit covers planning, scoping, and initial development work.</p>
    </section>

    <section id="t6">
      <h2><span class="sec-num">6</span> Client Obligations</h2>
      <p>The Client agrees to:</p>
      <ul>
        <li>provide all necessary information, content, access credentials, and materials required by RackSeven to perform the Services in a timely manner;</li>
        <li>designate a single named point of contact with authority to give instructions and approvals on behalf of the Client;</li>
        <li>review and provide feedback on Deliverables within the agreed timeframes;</li>
        <li>ensure that any materials, data, or content provided to RackSeven do not infringe any third-party Intellectual Property Rights, privacy rights, or applicable laws;</li>
        <li>obtain all necessary licences, permissions, and consents required for any third-party content or data provided to RackSeven;</li>
        <li>maintain the security of any access credentials provided by RackSeven and notify RackSeven immediately of any suspected unauthorised access.</li>
      </ul>
    </section>

    <section id="t7">
      <h2><span class="sec-num">7</span> Intellectual Property</h2>

      <h3>7.1 Client ownership upon full payment</h3>
      <p>Upon receipt of all fees due under the Agreement in full, RackSeven assigns to the Client all right, title, and interest in the custom-developed Deliverables produced specifically for the Client under this engagement (the "Bespoke Work"), including all Intellectual Property Rights therein.</p>

      <h3>7.2 RackSeven retained rights</h3>
      <p>Notwithstanding clause 7.1, RackSeven retains all right, title, and interest in:</p>
      <ul>
        <li><strong>Pre-existing IP:</strong> any tools, libraries, frameworks, code templates, methodologies, or know-how owned by RackSeven prior to or independently of this engagement;</li>
        <li><strong>Generic components:</strong> reusable components, utilities, or boilerplate code that are not specific to the Client's project and could reasonably be used in other projects;</li>
        <li><strong>Third-party software:</strong> any open-source libraries or third-party software incorporated into the Deliverables (which remain subject to their respective licences).</li>
      </ul>
      <p>RackSeven grants the Client a perpetual, royalty-free, non-exclusive licence to use the retained RackSeven components as incorporated in the final Deliverables.</p>

      <h3>7.3 Portfolio rights</h3>
      <p>RackSeven reserves the right to reference the Client engagement and display representative screenshots of the project in its portfolio, website, and marketing materials, unless the Client expressly requests otherwise in writing.</p>

      <h3>7.4 Client materials</h3>
      <p>The Client retains all Intellectual Property Rights in materials, data, and content supplied to RackSeven. The Client grants RackSeven a limited licence to use such materials solely for the purpose of performing the Services.</p>
    </section>

    <section id="t8">
      <h2><span class="sec-num">8</span> Confidentiality</h2>
      <p>Each party agrees to keep confidential all Confidential Information disclosed by the other party and not to disclose it to any third party without prior written consent, except:</p>
      <ul>
        <li>to employees, contractors, or advisers who need to know for the purposes of the Agreement, provided they are bound by equivalent confidentiality obligations;</li>
        <li>as required by law, court order, or regulatory authority; or</li>
        <li>information that is or becomes publicly available other than through a breach of this clause.</li>
      </ul>
      <p>This obligation survives termination of the Agreement for a period of <strong>three (3) years</strong>.</p>
      <p>Where a Client requires a separate Non-Disclosure Agreement (NDA) prior to sharing particularly sensitive information, this can be arranged upon request before the discovery call.</p>
    </section>

    <section id="t9">
      <h2><span class="sec-num">9</span> Warranties &amp; Representations</h2>

      <h3>9.1 RackSeven's warranties</h3>
      <p>RackSeven warrants that:</p>
      <ul>
        <li>the Services will be performed with reasonable skill and care, in accordance with good industry practice;</li>
        <li>RackSeven has the right to enter into the Agreement and perform the Services;</li>
        <li>the Deliverables, as produced by RackSeven, will not knowingly infringe any third-party Intellectual Property Rights.</li>
      </ul>

      <h3>9.2 Post-delivery support period</h3>
      <p>Unless otherwise stated in the Proposal, RackSeven will provide a limited bug-fix warranty for a period of <strong>14 days</strong> (Starter), <strong>14 days</strong> (Growth), or <strong>30 days</strong> (Premium) from the date of final delivery, as applicable to the package engaged. During this period, RackSeven will remedy defects that are directly attributable to RackSeven's work, at no additional charge. This warranty does not cover defects arising from Client modifications, third-party service outages, misuse, or issues outside RackSeven's reasonable control.</p>

      <h3>9.3 Client's warranties</h3>
      <p>The Client warrants that:</p>
      <ul>
        <li>it has the authority to enter into the Agreement;</li>
        <li>all information and materials provided to RackSeven are accurate and do not infringe third-party rights;</li>
        <li>the Client's use of the Deliverables will comply with all applicable laws and regulations.</li>
      </ul>

      <h3>9.4 No other warranties</h3>
      <p>Except as expressly stated in this clause 9, all warranties, conditions, and terms (whether express or implied by statute, common law, or otherwise) are excluded to the fullest extent permitted by law.</p>
    </section>

    <section id="t10">
      <h2><span class="sec-num">10</span> Liability &amp; Indemnity</h2>

      <h3>10.1 Limitation of liability</h3>
      <p>To the maximum extent permitted by English law, RackSeven's total aggregate liability to the Client under or in connection with the Agreement (whether in contract, tort including negligence, breach of statutory duty, or otherwise) shall not exceed the total fees paid by the Client to RackSeven under the relevant Proposal during the twelve (12) months preceding the claim.</p>

      <h3>10.2 Excluded losses</h3>
      <p>In no event shall RackSeven be liable for:</p>
      <ul>
        <li>loss of profits, revenue, contracts, anticipated savings, or business;</li>
        <li>loss of or damage to data;</li>
        <li>loss of goodwill or reputation;</li>
        <li>any indirect, consequential, or special loss;</li>
        <li>any loss arising from a third-party service (including AI model APIs, hosting platforms, or payment processors) that is outside RackSeven's control.</li>
      </ul>

      <h3>10.3 Nothing in these Terms limits liability for</h3>
      <ul>
        <li>death or personal injury caused by negligence;</li>
        <li>fraud or fraudulent misrepresentation;</li>
        <li>any other liability that cannot be excluded or limited under English law.</li>
      </ul>

      <h3>10.4 Client indemnity</h3>
      <p>The Client shall indemnify and hold harmless RackSeven from and against any claims, losses, damages, costs (including reasonable legal fees), and liabilities arising out of or in connection with:</p>
      <ul>
        <li>the Client's breach of these Terms;</li>
        <li>any claim that materials or data provided by the Client infringe a third party's rights; or</li>
        <li>the Client's use or misuse of the Deliverables.</li>
      </ul>
    </section>

    <section id="t11">
      <h2><span class="sec-num">11</span> AI-Specific Provisions</h2>

      <div class="warn-box">
        <strong>Important:</strong> Projects involving AI and large language models carry specific considerations that differ from conventional software. Please read this section carefully.
      </div>

      <h3>11.1 AI model outputs</h3>
      <p>Where Deliverables incorporate third-party AI models (including but not limited to OpenAI GPT-4, Anthropic Claude, or similar), the Client acknowledges that:</p>
      <ul>
        <li>AI model outputs may be unpredictable, inaccurate, or change over time due to model updates by the relevant AI provider;</li>
        <li>RackSeven does not control the underlying AI models and cannot guarantee their continued availability, performance, or output quality;</li>
        <li>the Client is responsible for reviewing and validating AI-generated outputs before relying on them for business-critical decisions.</li>
      </ul>

      <h3>11.2 AI API costs</h3>
      <p>The cost of third-party AI API usage (e.g., OpenAI, Anthropic) is not included in RackSeven's fees unless expressly stated in the Proposal. The Client is responsible for establishing and funding their own API accounts and for ongoing API costs after the project is delivered.</p>

      <h3>11.3 Compliance</h3>
      <p>The Client is responsible for ensuring that their use of any AI-powered Deliverables complies with all applicable laws and regulations, including but not limited to the UK AI Safety Framework, the EU AI Act (where applicable), UK GDPR, and any sector-specific regulations governing the Client's industry.</p>

      <h3>11.4 Prompt engineering and fine-tuning</h3>
      <p>Where RackSeven provides prompt engineering, fine-tuning, or custom training as part of the Services, the resulting prompts and configurations form part of the Deliverables and are subject to the IP provisions in clause 7.</p>
    </section>

    <section id="t12">
      <h2><span class="sec-num">12</span> Termination</h2>

      <h3>12.1 Termination by the Client</h3>
      <p>The Client may terminate the Agreement by giving RackSeven written notice at any time. Upon termination:</p>
      <ul>
        <li>the Client shall pay for all work completed and expenses incurred up to the date of notice, at the rates set out in the Proposal;</li>
        <li>the deposit is non-refundable once work has commenced;</li>
        <li>RackSeven will deliver all completed Deliverables to the Client upon receipt of payment for work done to date.</li>
      </ul>

      <h3>12.2 Termination by RackSeven</h3>
      <p>RackSeven may terminate the Agreement with immediate effect by written notice if:</p>
      <ul>
        <li>the Client fails to pay any invoice within 14 days of the due date after being given written notice to do so;</li>
        <li>the Client commits a material breach of these Terms and fails to remedy it within 10 business days of written notice;</li>
        <li>the Client behaves in a manner that RackSeven reasonably considers to be threatening, abusive, or otherwise unacceptable; or</li>
        <li>the Client becomes insolvent, enters administration, or makes arrangements with creditors.</li>
      </ul>
      <p>In the event of termination by RackSeven for the Client's breach or non-payment, all outstanding fees become immediately due and payable.</p>

      <h3>12.3 Effect of termination</h3>
      <p>Termination does not affect any rights, remedies, or obligations that have accrued prior to the date of termination. Clauses 7 (IP, subject to payment), 8 (Confidentiality), 9 (Warranties), 10 (Liability), and 13 (Governing Law) survive termination.</p>
    </section>

    <section id="t13">
      <h2><span class="sec-num">13</span> Dispute Resolution</h2>

      <h3>13.1 Good faith negotiation</h3>
      <p>In the event of any dispute arising out of or in connection with the Agreement, the parties agree to first attempt to resolve it by good-faith negotiation. Either party may initiate this process by sending a written notice describing the dispute. The parties shall meet (in person, by video call, or by telephone) within 10 business days of such notice to attempt resolution.</p>

      <h3>13.2 Mediation</h3>
      <p>If the dispute is not resolved within 20 business days of the initial notice, either party may refer the matter to mediation administered by a mediator mutually agreed upon by the parties, or failing agreement, appointed by the Centre for Effective Dispute Resolution (CEDR).</p>

      <h3>13.3 Governing law and jurisdiction</h3>
      <p>The Agreement and any dispute or claim (including non-contractual disputes or claims) arising out of or in connection with it shall be governed by and construed in accordance with the law of England and Wales.</p>
      <p>Each party irrevocably agrees that the courts of England and Wales shall have exclusive jurisdiction to settle any dispute or claim arising out of or in connection with the Agreement.</p>
    </section>

    <section id="t14">
      <h2><span class="sec-num">14</span> General</h2>

      <h3>14.1 Entire agreement</h3>
      <p>The Agreement (comprising these Terms and Conditions and the relevant Proposal or SOW) constitutes the entire agreement between the parties in respect of its subject matter and supersedes all prior representations, agreements, or understandings.</p>

      <h3>14.2 Variation</h3>
      <p>No variation to these Terms shall be effective unless agreed in writing and signed (or confirmed by email) by both parties.</p>

      <h3>14.3 Waiver</h3>
      <p>No failure or delay by RackSeven in exercising any right or remedy shall constitute a waiver of that or any other right or remedy.</p>

      <h3>14.4 Severance</h3>
      <p>If any provision of these Terms is found by a court of competent jurisdiction to be invalid or unenforceable, the remaining provisions shall continue in full force and effect.</p>

      <h3>14.5 Independent contractors</h3>
      <p>The parties are independent contractors. Nothing in the Agreement creates a partnership, joint venture, employment, or agency relationship between them.</p>

      <h3>14.6 Assignment</h3>
      <p>The Client may not assign or transfer any rights or obligations under the Agreement without RackSeven's prior written consent. RackSeven may sub-contract any part of the Services, provided RackSeven remains responsible for the performance of those Services.</p>

      <h3>14.7 Force majeure</h3>
      <p>Neither party shall be liable for any failure or delay in performing its obligations to the extent that such failure or delay is caused by events beyond its reasonable control (including, but not limited to, natural disasters, acts of government, internet outages, or third-party service failures). The affected party must notify the other as soon as practicable and resume performance as soon as the event ceases.</p>

      <h3>14.8 Notices</h3>
      <p>Notices under the Agreement may be given by email. Notices to RackSeven should be sent to <a href="mailto:hello@rackseventech.co.uk">hello@rackseventech.co.uk</a>. Notices to the Client will be sent to the email address provided during the engagement.</p>

      <h3>14.9 Updates to these Terms</h3>
      <p>RackSeven may update these Terms from time to time. The version in force at the date of a Proposal governs that engagement. The current version is always available at <a href="https://rackseventech.co.uk/terms">rackseventech.co.uk/terms</a>.</p>

      <div class="info-box" style="margin-top:1.5rem;">
        <strong>Questions about these Terms?</strong> Contact us at <a href="mailto:hello@rackseventech.co.uk">hello@rackseventech.co.uk</a> before entering into an engagement. We're happy to discuss any provisions.
      </div>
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
    <div class="fc"><h4>Legal</h4><a href="<?=$p['privacy']?>">Privacy Policy</a><a href="<?=$p['terms']?>" style="color:var(--accent)">Terms &amp; Conditions</a><a href="<?=$p['contact']?>">Contact Us</a></div>
  </div>
  <div class="fb-bot">
    <p>© 2018–2025 RackSeven Technology Ltd · London, UK. All rights reserved.</p>
    <div><a href="<?=$p['privacy']?>">Privacy</a><a href="<?=$p['terms']?>" style="color:var(--accent)">Terms</a></div>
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
window.addEventListener('DOMContentLoaded',()=>{const e=getConsent();if(!e){setTimeout(()=>banner.classList.add('show'),900);}else if(e.analytics){loadAnalytics();}});
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&banner.classList.contains('show'))hideBanner();});
</script>
</body>
</html>
