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
<title>About — RackSeven Technology</title>
<meta name="description" content="Meet the AI engineering team behind RackSeven Technology. Based in London, UK, serving clients globally."/>
<link rel="canonical" href="https://rackseventech.co.uk/about"/>
<meta name="robots" content="index,follow"/>
<!-- Open Graph -->
<meta property="og:type"        content="website"/>
<meta property="og:url"         content="https://rackseventech.co.uk/about"/>
<meta property="og:title"       content="About — RackSeven Technology"/>
<meta property="og:description" content="Meet the AI engineering team behind RackSeven Technology. Based in London, UK, serving clients globally."/>
<meta property="og:image"       content="https://rackseventech.co.uk/assets/img/og-image.jpg"/>
<meta property="og:site_name"   content="RackSeven Technology"/>
<!-- Twitter Card -->
<meta name="twitter:card"        content="summary_large_image"/>
<meta name="twitter:site"        content="@rack_seven"/>
<meta name="twitter:title"       content="About — RackSeven Technology"/>
<meta name="twitter:description" content="Meet the AI engineering team behind RackSeven Technology. Based in London, UK, serving clients globally."/>
<meta name="twitter:image"       content="https://rackseventech.co.uk/assets/img/og-image.jpg"/>
<!-- Favicon -->
<link rel="icon" type="image/x-icon" href="/favicon.ico"/>
<link rel="icon" type="image/png" sizes="32x32" href="/assets/img/favicon-32.png"/>
<link rel="icon" type="image/png" sizes="16x16" href="/assets/img/favicon-16.png"/>
<link rel="apple-touch-icon" sizes="180x180" href="/assets/img/apple-touch-icon.png"/>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/d3/7.8.5/d3.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/topojson/3.0.2/topojson.min.js"></script>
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
.mob-menu{display:none;position:fixed;top:0;right:0;bottom:0;z-index:210;background:#fff;flex-direction:column;align-items:flex-end;justify-content:flex-start;width:78%;max-width:300px;padding:1.5rem 1.75rem 3rem;box-shadow:-4px 0 40px rgba(37,99,235,.12);border-left:1px solid var(--border);}
.mob-menu.open{display:flex;}
.mob-menu-header{display:flex;justify-content:space-between;align-items:center;width:100%;margin-bottom:1.5rem;padding-bottom:1rem;border-bottom:1px solid var(--border);}
.mob-logo{font-family:var(--head);font-size:1rem;font-weight:800;color:var(--text);}
.mob-close{background:none;border:1px solid var(--border2);border-radius:6px;padding:.3rem .6rem;cursor:pointer;color:var(--muted);font-size:.9rem;line-height:1;}
.mob-menu a{color:var(--text);text-decoration:none;font-family:var(--head);font-size:1.05rem;font-weight:700;width:100%;text-align:right;padding:.75rem 0;border-bottom:1px solid var(--border);transition:color .2s;display:block;}
.mob-menu a:last-child{border-bottom:none;}
.mob-menu a:hover{color:var(--accent);}
.mob-menu a.mob-cta{color:var(--accent);}
.mob-menu a.active{color:var(--accent);}

/* ── LAYOUT ── */
section{position:relative;z-index:1;}
.container{max-width:1200px;margin:0 auto;padding:0 5%;}
.sp{padding:6rem 0;}
.stag{display:inline-flex;align-items:center;gap:.5rem;font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--accent);margin-bottom:1.25rem;}
.stag::before{content:'';width:18px;height:2px;background:var(--accent);border-radius:1px;}
h2{font-family:var(--head);font-size:clamp(1.9rem,3.5vw,2.8rem);font-weight:800;letter-spacing:-.03em;line-height:1.08;margin-bottom:1rem;color:var(--text);}
.btn{display:inline-flex;align-items:center;gap:.5rem;font-weight:700;font-size:.95rem;border-radius:10px;text-decoration:none;transition:all .22s;font-family:var(--body);}
.btn-p{background:var(--accent);color:#fff;padding:.85rem 2rem;box-shadow:0 4px 20px rgba(37,99,235,.3);}
.btn-p:hover{background:var(--indigo);transform:translateY(-2px);box-shadow:0 8px 30px rgba(37,99,235,.4);}
.btn-g{border:2px solid var(--border2);color:var(--accent);padding:.83rem 2rem;background:#fff;}
.btn-g:hover{border-color:var(--accent);background:var(--alo);}
.reveal{opacity:0;transform:translateY(28px);transition:opacity .65s ease,transform .65s ease;}
.reveal.visible{opacity:1;transform:none;}
.d1{transition-delay:.1s;}.d2{transition-delay:.2s;}.d3{transition-delay:.3s;}

/* ── PAGE HERO ── */
.page-hero{position:relative;z-index:1;padding:8rem 5% 5rem;margin-top:70px;background:linear-gradient(135deg,#fff 0%,var(--bg2) 100%);border-bottom:1px solid var(--border);}
.breadcrumb{font-size:.76rem;color:var(--muted2);margin-bottom:.75rem;}
.breadcrumb a{color:var(--accent);text-decoration:none;}
.breadcrumb a:hover{text-decoration:underline;}
.page-hero h1{font-family:var(--head);font-size:clamp(2.4rem,4.5vw,3.8rem);font-weight:900;letter-spacing:-.04em;line-height:1.05;margin-bottom:1rem;color:var(--text);}
.page-hero h1 span{background:linear-gradient(135deg,var(--accent),var(--sky));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
.page-hero p{color:var(--muted);max-width:560px;font-size:1.05rem;}

/* ── ABOUT INTRO ── */
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:5rem;align-items:center;}
.about-visual{border-radius:24px;overflow:hidden;aspect-ratio:4/3;background:#fff;border:1.5px solid var(--border);display:flex;align-items:center;justify-content:center;position:relative;box-shadow:0 8px 40px rgba(37,99,235,.08);}
.orb{width:220px;height:220px;position:relative;}
.orb div{position:absolute;border-radius:50%;border:1.5px solid rgba(37,99,235,.18);}
.orb div:nth-child(1){inset:0;animation:spin 20s linear infinite;}
.orb div:nth-child(2){inset:22%;animation:spin 14s linear infinite reverse;border-color:rgba(79,70,229,.22);}
.orb div:nth-child(3){inset:44%;background:rgba(37,99,235,.06);}
.orb::after{content:'R7';position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);font-family:var(--head);font-size:2rem;font-weight:900;color:var(--accent);}
@keyframes spin{to{transform:rotate(360deg);}}
.about-text p{color:var(--muted);margin-bottom:1.25rem;font-size:.95rem;line-height:1.75;}

/* ── SKILL BARS ── */
.skill{margin-bottom:1.2rem;}
.skill-label{display:flex;justify-content:space-between;font-size:.8rem;margin-bottom:.4rem;color:var(--muted);}
.skill-label strong{color:var(--text);font-weight:600;}
.bar{height:4px;background:var(--border2);border-radius:2px;overflow:hidden;}
.bar-fill{height:100%;border-radius:2px;background:linear-gradient(90deg,var(--accent),var(--sky));transition:width 1.2s ease;}

/* ── STATS ── */
.stats-bar{background:#fff;border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:3.5rem 5%;display:flex;justify-content:space-around;flex-wrap:wrap;gap:2rem;text-align:center;position:relative;z-index:1;}
.stat strong{display:block;font-family:var(--head);font-size:2.8rem;font-weight:900;color:var(--accent);letter-spacing:-.03em;}
.stat span{color:var(--muted);font-size:.8rem;text-transform:uppercase;letter-spacing:.06em;font-weight:600;margin-top:.2rem;display:block;}

/* ── VALUES ── */
#values{background:#fff;}
.val-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1.25rem;margin-top:2.5rem;}
.val{background:var(--bg);border:1.5px solid var(--border);border-radius:18px;padding:1.75rem;transition:border-color .25s,transform .25s,box-shadow .25s;}
.val:hover{border-color:var(--border2);transform:translateY(-4px);box-shadow:0 12px 36px rgba(37,99,235,.1);}
.val-icon{font-size:2rem;margin-bottom:.85rem;}
.val h3{font-family:var(--head);font-size:.98rem;font-weight:700;margin-bottom:.5rem;color:var(--text);}
.val p{color:var(--muted);font-size:.84rem;line-height:1.6;}

/* ── SOLO / STACK ── */
.solo-grid{display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;}
.solo-point{display:flex;gap:1rem;align-items:flex-start;margin-bottom:1.75rem;}
.solo-icon{width:44px;height:44px;border-radius:12px;background:var(--alo);border:1.5px solid var(--amd);display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;}
.solo-point h4{font-family:var(--head);font-size:.95rem;font-weight:700;margin-bottom:.3rem;color:var(--text);}
.solo-point p{color:var(--muted);font-size:.86rem;line-height:1.6;}
.stack-card{background:#fff;border:1.5px solid var(--border);border-radius:22px;padding:2.25rem;box-shadow:0 4px 30px rgba(37,99,235,.07);}
.stack-card h3{font-family:var(--head);font-size:1.05rem;font-weight:700;margin-bottom:1.25rem;color:var(--text);}
.stack-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:.6rem;}
.stk{background:var(--bg);border:1.5px solid var(--border);border-radius:8px;padding:.55rem .7rem;font-size:.74rem;font-weight:600;color:var(--muted);text-align:center;transition:border-color .2s,color .2s,background .2s;}
.stk:hover{border-color:var(--amd);color:var(--accent);background:var(--alo);}

/* ── CTA SECTION ── */
#cta-sec{background:linear-gradient(135deg,var(--accent) 0%,var(--indigo) 100%);color:#fff;}
#cta-sec h2{color:#fff;font-size:clamp(2rem,4vw,3rem);}
.cta-in{text-align:center;padding:6rem 0;}
.cta-in p{color:rgba(255,255,255,.8);max-width:480px;margin:0 auto 2.5rem;font-size:1.05rem;}
.cta-actions{display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;}
.btn-white{background:#fff;color:var(--accent);padding:.9rem 2.2rem;border-radius:10px;font-weight:700;font-size:.95rem;text-decoration:none;transition:all .2s;box-shadow:0 4px 20px rgba(0,0,0,.15);}
.btn-white:hover{background:var(--bg);transform:translateY(-2px);}
.btn-outline-white{border:2px solid rgba(255,255,255,.5);color:#fff;padding:.88rem 2.2rem;border-radius:10px;font-weight:700;font-size:.95rem;text-decoration:none;transition:all .2s;}
.btn-outline-white:hover{border-color:#fff;background:rgba(255,255,255,.1);}

/* ── FOOTER ── */
footer{background:var(--surface);border-top:1px solid var(--border);padding:4rem 0 2rem;}
footer .ft{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:3rem;margin-bottom:3rem;}
.footer-logo-text{font-family:var(--head);font-size:1.2rem;font-weight:800;color:var(--text);display:flex;align-items:center;gap:.4rem;}
.fb-brand p{color:var(--muted);font-size:.87rem;line-height:1.7;margin:1rem 0 1.5rem;max-width:280px;}
.fsoc{display:flex;gap:.75rem;}
.sl{width:36px;height:36px;border:1px solid var(--border2);border-radius:8px;display:flex;align-items:center;justify-content:center;text-decoration:none;color:var(--muted);font-size:.83rem;font-weight:700;transition:border-color .2s,color .2s,background .2s;}
.sl:hover{border-color:var(--accent);color:var(--accent);background:var(--alo);}
.fc h4{font-family:var(--head);font-size:.84rem;font-weight:700;margin-bottom:1.2rem;color:var(--text);}
.fc a{display:block;color:var(--muted);text-decoration:none;font-size:.84rem;margin-bottom:.6rem;transition:color .2s;}
.fc a:hover{color:var(--accent);}
.fb-bot{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;padding-top:2rem;border-top:1px solid var(--border);}
.fb-bot p,.fb-bot a{color:var(--muted2);font-size:.78rem;text-decoration:none;}
.fb-bot a:hover{color:var(--accent);}

/* ── D3 WORLD MAP ── */
#world-map-d3{width:100%;height:440px;position:relative;background:linear-gradient(135deg,#f8faff,#eff6ff);border-radius:18px;overflow:hidden;}
#world-map-d3 svg{width:100%;height:100%;}
#world-map-d3 .country{fill:#dbeafe;stroke:#fff;stroke-width:.5;transition:fill .2s;}
#world-map-d3 .country:hover{fill:#bfdbfe;}
.map-pin{cursor:pointer;}
.map-pin circle.pulse{animation:mapPulse 2s ease-out infinite;}
.map-pin:nth-child(2) circle.pulse{animation-delay:.3s;}
.map-pin:nth-child(3) circle.pulse{animation-delay:.6s;}
.map-pin:nth-child(4) circle.pulse{animation-delay:.9s;}
.map-pin:nth-child(5) circle.pulse{animation-delay:1.2s;}
.map-pin:nth-child(6) circle.pulse{animation-delay:1.5s;}
.map-pin:nth-child(7) circle.pulse{animation-delay:1.8s;}
.map-pin-tooltip{
  position:absolute;
  background:var(--text);
  color:#fff;
  font-size:.72rem;
  font-weight:700;
  padding:.35rem .8rem;
  border-radius:7px;
  pointer-events:none;
  white-space:nowrap;
  opacity:0;
  transition:opacity .2s;
  z-index:10;
  transform:translate(-50%,-110%);
}
.map-pin-tooltip::after{
  content:'';
  position:absolute;
  top:100%;left:50%;
  transform:translateX(-50%);
  border:5px solid transparent;
  border-top-color:var(--text);
}

/* ── CAREERS ── */
#careers{background:var(--bg);}
.careers-intro{max-width:600px;margin-bottom:3rem;}
.careers-intro p{color:var(--muted);font-size:.95rem;line-height:1.75;margin-top:.75rem;}
.career-cards{display:grid;grid-template-columns:repeat(2,1fr);gap:1.25rem;margin-bottom:2.5rem;}
.career-card{background:#fff;border:1.5px solid var(--border);border-radius:18px;padding:1.75rem;transition:border-color .25s,transform .25s,box-shadow .25s;position:relative;overflow:hidden;}
.career-card:hover{border-color:var(--border2);transform:translateY(-4px);box-shadow:0 12px 36px rgba(37,99,235,.1);}
.career-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--accent),var(--sky));}
.career-badge{display:inline-flex;align-items:center;gap:.4rem;background:rgba(37,99,235,.08);border:1px solid rgba(37,99,235,.2);color:var(--accent);border-radius:99px;padding:.25rem .75rem;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.85rem;}
.career-badge.remote{background:rgba(22,163,74,.08);border-color:rgba(22,163,74,.2);color:#16a34a;}
.career-card h3{font-family:var(--head);font-size:1.05rem;font-weight:800;color:var(--text);margin-bottom:.5rem;}
.career-card p{color:var(--muted);font-size:.84rem;line-height:1.65;margin-bottom:1rem;}
.career-tags{display:flex;flex-wrap:wrap;gap:.4rem;}
.ctag{background:var(--bg);border:1.5px solid var(--border);color:var(--muted);padding:.25rem .7rem;border-radius:99px;font-size:.7rem;font-weight:600;}
.career-note{background:linear-gradient(135deg,#eff6ff,#e0e7ff);border:1.5px solid var(--border2);border-radius:16px;padding:1.5rem 2rem;display:flex;align-items:center;gap:1.5rem;flex-wrap:wrap;}
.career-note-icon{font-size:2rem;flex-shrink:0;}
.career-note h4{font-family:var(--head);font-weight:800;font-size:1rem;color:var(--text);margin-bottom:.3rem;}
.career-note p{color:var(--muted);font-size:.85rem;line-height:1.65;margin:0;}
.career-note a{color:var(--accent);font-weight:700;text-decoration:none;}
.career-note a:hover{text-decoration:underline;}

/* ── CITY BOXES ── */
.client-count-row{display:flex;gap:.85rem;justify-content:center;flex-wrap:wrap;margin-top:2rem;}
.cc{background:#fff;border:1.5px solid var(--border);border-radius:14px;padding:.85rem 1.25rem;text-align:center;transition:border-color .2s,transform .2s,box-shadow .2s;min-width:110px;display:flex;flex-direction:column;align-items:center;gap:.3rem;}
.cc:hover{border-color:var(--border2);transform:translateY(-3px);box-shadow:0 8px 24px rgba(37,99,235,.1);}
.cc-flag{font-size:1.6rem;line-height:1;margin-bottom:.15rem;}
.cc strong{display:block;font-family:var(--head);font-size:.95rem;font-weight:900;color:var(--accent);}
.cc span{font-size:.68rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;}

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  .val-grid{grid-template-columns:repeat(2,1fr);}
  footer .ft{grid-template-columns:1fr 1fr;gap:2rem;}
}
@media(max-width:768px){
  .nav-links,.nav-cta{display:none;}
  .hamburger{display:flex;}
  .sp{padding:4rem 0;}
  .about-grid{grid-template-columns:1fr;gap:2.5rem;}
  .about-visual{aspect-ratio:16/9;}
  .stats-bar{gap:1.5rem;}
  .val-grid{grid-template-columns:1fr 1fr;}
  .solo-grid{grid-template-columns:1fr;gap:2.5rem;}
  .career-cards{grid-template-columns:1fr;}
  footer .ft{grid-template-columns:1fr;gap:2rem;}
  .cta-actions{flex-direction:column;align-items:center;}
  .btn-white,.btn-outline-white{width:100%;text-align:center;}
}
@media(max-width:480px){
  .val-grid{grid-template-columns:1fr;}
  .stack-grid{grid-template-columns:repeat(2,1fr);}
}

/* ── COOKIE BANNER ── */
#cookie-banner{
  position:fixed;
  bottom:0;left:0;right:0;
  z-index:9999;
  display:flex;
  justify-content:center;
  padding:1rem 1.25rem 1.25rem;
  background:transparent;
  pointer-events:none;
  transform:translateY(110%);
  transition:transform .5s cubic-bezier(.34,1.3,.64,1);
}
#cookie-banner.show{transform:translateY(0);pointer-events:all;}
.ck-card{
  width:100%;
  max-width:840px;
  background:rgba(255,255,255,.97);
  backdrop-filter:blur(24px) saturate(1.8);
  border:1.5px solid var(--border2);
  border-radius:20px;
  box-shadow:0 8px 48px rgba(37,99,235,.14),0 2px 12px rgba(37,99,235,.08);
  padding:1.5rem 1.75rem;
  display:flex;
  align-items:center;
  gap:1.5rem;
  flex-wrap:wrap;
}
.ck-icon{
  width:44px;height:44px;border-radius:12px;
  background:var(--alo);border:1.5px solid var(--amd);
  display:flex;align-items:center;justify-content:center;
  font-size:1.3rem;flex-shrink:0;
}
.ck-body{flex:1;min-width:200px;}
.ck-body h3{
  font-family:var(--head);font-size:.98rem;font-weight:800;
  color:var(--text);letter-spacing:-.01em;margin-bottom:.3rem;
}
.ck-body p{
  font-size:.8rem;color:var(--muted);line-height:1.6;margin:0;
}
.ck-body a{color:var(--accent);font-weight:600;text-decoration:none;}
.ck-body a:hover{text-decoration:underline;}
.ck-actions{display:flex;gap:.6rem;flex-shrink:0;align-items:center;flex-wrap:wrap;}
.ck-btn{
  display:inline-flex;align-items:center;justify-content:center;
  gap:.4rem;
  border-radius:10px;
  font-family:var(--body);font-size:.82rem;font-weight:700;
  padding:.6rem 1.35rem;
  cursor:pointer;
  border:none;
  transition:all .2s;
  white-space:nowrap;
  letter-spacing:.01em;
}
.ck-accept{
  background:var(--accent);color:#fff;
  box-shadow:0 4px 16px rgba(37,99,235,.28);
}
.ck-accept:hover{background:var(--indigo);transform:translateY(-1px);box-shadow:0 6px 22px rgba(37,99,235,.38);}
.ck-reject{
  background:transparent;
  color:var(--muted);
  border:1.5px solid var(--border2)!important;
  box-shadow:none;
}
.ck-reject:hover{border-color:var(--muted2)!important;color:var(--text);background:var(--bg);}
.ck-close{
  background:none;border:none;
  color:var(--muted2);font-size:1rem;
  cursor:pointer;padding:.25rem;
  line-height:1;border-radius:6px;
  transition:color .2s,background .2s;
  flex-shrink:0;
  margin-left:.25rem;
}
.ck-close:hover{color:var(--text);background:var(--bg2);}
.ck-toast{
  position:fixed;
  bottom:1.5rem;right:1.5rem;
  z-index:9999;
  background:#fff;
  border:1.5px solid rgba(22,163,74,.25);
  border-left:4px solid #16a34a;
  border-radius:12px;
  padding:.9rem 1.2rem;
  font-size:.82rem;color:var(--muted);
  font-family:var(--body);
  box-shadow:0 4px 24px rgba(22,163,74,.12);
  display:flex;align-items:center;gap:.6rem;
  opacity:0;transform:translateY(10px);
  transition:opacity .3s ease,transform .3s ease;
  pointer-events:none;
  max-width:280px;
}
.ck-toast.show{opacity:1;transform:translateY(0);}
.ck-toast strong{color:#15803d;}
@media(max-width:600px){
  .ck-card{padding:1.25rem;gap:1rem;border-radius:16px;}
  .ck-icon{display:none;}
  .ck-actions{width:100%;justify-content:stretch;}
  .ck-btn{flex:1;text-align:center;}
  .ck-close{position:absolute;top:.85rem;right:.85rem;}
  .ck-card{position:relative;}
}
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
    <li><a href="<?=$p['about']?>" class="active">About</a></li>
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
  <a href="<?=$p['about']?>" class="active">About</a>
  <a href="<?=$p['contact']?>">Contact</a>
  <a href="<?=$p['contact']?>" class="mob-cta" style="font-weight:700;margin-top:.5rem;">Book a Call →</a>
</div>

<!-- PAGE HERO -->
<div class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?=$p['home']?>">Home</a> / About</div>
    <div class="stag">Our story</div>
    <h1>Built on <span>Precision</span>,<br>Powered by AI.</h1>
    <p>RackSeven is a solo AI engineering studio based in London, UK. We specialise in building AI-powered software that delivers real, measurable results for businesses worldwide.</p>
  </div>
</div>

<!-- ABOUT INTRO -->
<section class="sp">
<div class="container">
  <div class="about-grid">
    <div class="about-visual reveal">
      <div class="orb">
        <div></div><div></div><div></div>
      </div>
    </div>
    <div class="about-text reveal d1">
      <div class="stag">Who we are</div>
      <h2>A Studio Built Around Your Results</h2>
      <p>RackSeven isn't a traditional agency. We're a focused AI engineering practice — one senior engineer, one point of contact, and complete ownership of every project from discovery to deployment.</p>
      <p>Since 2018, we've delivered 50+ projects across SaaS, e-commerce, healthcare, and professional services — always with the same commitment: ship quality software on time, with full transparency.</p>
      <p>We work with founders, CTOs, and operations leaders who need AI built right — not rushed, not outsourced, not over-engineered.</p>
      <div style="margin-top:2rem;">
        <div class="skill">
          <div class="skill-label"><strong>AI &amp; LLM Integration</strong><span>95%</span></div>
          <div class="bar"><div class="bar-fill" style="width:95%"></div></div>
        </div>
        <div class="skill">
          <div class="skill-label"><strong>Full-Stack Web Development</strong><span>92%</span></div>
          <div class="bar"><div class="bar-fill" style="width:92%"></div></div>
        </div>
        <div class="skill">
          <div class="skill-label"><strong>Mobile Apps (React Native / Flutter)</strong><span>85%</span></div>
          <div class="bar"><div class="bar-fill" style="width:85%"></div></div>
        </div>
        <div class="skill">
          <div class="skill-label"><strong>Cloud &amp; DevOps</strong><span>80%</span></div>
          <div class="bar"><div class="bar-fill" style="width:80%"></div></div>
        </div>
      </div>
    </div>
  </div>
</div>
</section>

<!-- STATS -->
<div class="stats-bar">
  <div class="stat reveal"><strong>6+</strong><span>Years in operation</span></div>
  <div class="stat reveal d1"><strong>50+</strong><span>Projects delivered</span></div>
  <div class="stat reveal d2"><strong>5+</strong><span>Countries served</span></div>
  <div class="stat reveal d3"><strong>7</strong><span>Service domains</span></div>
</div>

<!-- VALUES -->
<section id="values" class="sp">
<div class="container">
  <div class="stag reveal">What drives us</div>
  <h2 class="reveal">Core Values</h2>
  <p class="reveal" style="color:var(--muted);max-width:480px;margin-bottom:2.5rem;">The principles we apply to every project, every client, every line of code.</p>
  <div class="val-grid">
    <div class="val reveal"><div class="val-icon">🎯</div><h3>Precision</h3><p>Every line of code, every prompt, every design decision is intentional. We don't ship sloppy.</p></div>
    <div class="val reveal d1"><div class="val-icon">🤝</div><h3>Partnership</h3><p>We're an extension of your team — not just a vendor. Your success determines ours.</p></div>
    <div class="val reveal d2"><div class="val-icon">🚀</div><h3>Speed</h3><p>AI-native development means we build faster. We pass that advantage directly to our clients.</p></div>
    <div class="val reveal d3"><div class="val-icon">🔍</div><h3>Honesty</h3><p>We tell you what AI can and can't do for you. No hype, no over-promising — just clear advice.</p></div>
  </div>
</div>
</section>

<!-- WHY SOLO -->
<section class="sp" style="background:#fff;">
<div class="container">
  <div class="stag reveal">Why solo works</div>
  <h2 class="reveal">The Solo Agency Advantage</h2>
  <div class="solo-grid">
    <div class="reveal d1">
      <div class="solo-point">
        <div class="solo-icon">👤</div>
        <div><h4>You talk to the builder</h4><p>No account manager relay race. Every conversation is with the person writing your code and making decisions.</p></div>
      </div>
      <div class="solo-point">
        <div class="solo-icon">⚡</div>
        <div><h4>Faster decisions, faster delivery</h4><p>No internal approvals, no team synchronisation overhead. When you need something changed, it happens the same day.</p></div>
      </div>
      <div class="solo-point">
        <div class="solo-icon">💸</div>
        <div><h4>No agency markup</h4><p>You pay for work, not for layers of overhead. Our pricing reflects that — senior-level output at honest rates.</p></div>
      </div>
      <div class="solo-point">
        <div class="solo-icon">🧠</div>
        <div><h4>Deep context retention</h4><p>One engineer holds your entire project in their head. No onboarding lost every time a team member rotates off.</p></div>
      </div>
    </div>
    <div class="stack-card reveal">
      <h3>Our Tech Stack</h3>
      <div class="stack-grid">
        <span class="stk">Claude API</span><span class="stk">GPT-4</span><span class="stk">OpenAI</span>
        <span class="stk">Next.js</span><span class="stk">React</span><span class="stk">Node.js</span>
        <span class="stk">Python</span><span class="stk">FastAPI</span><span class="stk">Supabase</span>
        <span class="stk">PostgreSQL</span><span class="stk">Pinecone</span><span class="stk">Redis</span>
        <span class="stk">React Native</span><span class="stk">Flutter</span><span class="stk">Firebase</span>
        <span class="stk">Vercel</span><span class="stk">AWS</span><span class="stk">Cloudflare</span>
        <span class="stk">WordPress</span><span class="stk">Webflow</span><span class="stk">Stripe</span>
      </div>
    </div>
  </div>
</div>
</section>

<!-- WORLD MAP -->
<section id="world-map" class="sp">
<div class="container">
  <div class="stag reveal">Global reach</div>
  <h2 class="reveal">Clients Across the World</h2>
  <p class="reveal" style="color:var(--muted);max-width:520px;margin-bottom:0;">Based in London — delivering AI software to ambitious businesses across the UK, USA, Australia, Canada, Europe and beyond.</p>

  <div class="map-wrap reveal">
    <div id="world-map-d3"></div>
  </div>

  <div class="client-count-row reveal">
    <div class="cc"><div class="cc-flag">🏢</div><strong>London</strong><span>United Kingdom — HQ</span></div>
    <div class="cc"><div class="cc-flag">🇺🇸</div><strong>New York</strong><span>United States</span></div>
    <div class="cc"><div class="cc-flag">🇦🇺</div><strong>Sydney</strong><span>Australia</span></div>
    <div class="cc"><div class="cc-flag">🇨🇦</div><strong>Toronto</strong><span>Canada</span></div>
    <div class="cc"><div class="cc-flag">🇦🇪</div><strong>Dubai</strong><span>UAE</span></div>
    <div class="cc"><div class="cc-flag">🇸🇬</div><strong>Singapore</strong><span>Singapore</span></div>
    <div class="cc"><div class="cc-flag">🇳🇱</div><strong>Amsterdam</strong><span>Europe</span></div>
  </div>
</div>
</section>

<!-- CAREERS -->
<section id="careers" class="sp">
<div class="container">
  <div class="stag reveal">Join us</div>
  <h2 class="reveal">Careers at RackSeven</h2>
  <div class="careers-intro reveal">
    <p>We're a lean, high-output studio. We don't hire often — but when we do, we look for exceptional people who care deeply about craft, take ownership, and thrive working autonomously in a fast-moving environment.</p>
  </div>

  <div class="career-cards">
    <div class="career-card reveal">
      <div class="career-badge remote">🌍 Remote</div>
      <h3>AI Engineer — Contract</h3>
      <p>We occasionally bring in talented engineers for specific client projects. You'll work directly on production AI systems — LLM integrations, RAG pipelines, and full-stack AI web apps.</p>
      <div class="career-tags">
        <span class="ctag">Claude API</span>
        <span class="ctag">GPT-4</span>
        <span class="ctag">Python</span>
        <span class="ctag">Next.js</span>
        <span class="ctag">Supabase</span>
      </div>
    </div>

    <div class="career-card reveal d1">
      <div class="career-badge remote">🌍 Remote</div>
      <h3>Automation Specialist — Freelance</h3>
      <p>Looking for automation experts who can build n8n and Python-based workflow systems. Projects range from simple API glue to complex multi-step AI agent pipelines.</p>
      <div class="career-tags">
        <span class="ctag">n8n</span>
        <span class="ctag">Python</span>
        <span class="ctag">REST APIs</span>
        <span class="ctag">AI Agents</span>
      </div>
    </div>

    <div class="career-card reveal d2">
      <div class="career-badge remote">🌍 Remote</div>
      <h3>Mobile Developer — React Native</h3>
      <p>Cross-platform mobile developer for AI-powered iOS and Android apps. Strong React Native skills required. Experience with Firebase and device AI APIs a bonus.</p>
      <div class="career-tags">
        <span class="ctag">React Native</span>
        <span class="ctag">Firebase</span>
        <span class="ctag">TypeScript</span>
        <span class="ctag">iOS/Android</span>
      </div>
    </div>

    <div class="career-card reveal d3">
      <div class="career-badge" style="background:rgba(217,119,6,.08);border-color:rgba(217,119,6,.2);color:#d97706;">💡 Future Role</div>
      <h3>Business Development — Part Time</h3>
      <p>As RackSeven grows, we'll be looking for someone to help develop client relationships and manage inbound leads. UK-based preferred. Experience in tech sales or agency BD a plus.</p>
      <div class="career-tags">
        <span class="ctag">Sales</span>
        <span class="ctag">Client Relations</span>
        <span class="ctag">Tech Background</span>
      </div>
    </div>
  </div>

  <div class="career-note reveal">
    <div class="career-note-icon">✉️</div>
    <div>
      <h4>Don't see the right role? Send an open application.</h4>
      <p>We're always interested in hearing from talented people. Send your CV and a short note about what you can bring to <a href="mailto:hello@rackseventech.co.uk">hello@rackseventech.co.uk</a> — we read every email.</p>
    </div>
  </div>
</div>
</section>

<!-- CTA -->
<section id="cta-sec">
<div class="container"><div class="cta-in">
  <div class="stag reveal" style="justify-content:center;color:rgba(255,255,255,.7);">Work with us</div>
  <h2 class="reveal">Let's Build Something Together</h2>
  <p class="reveal">Book a free 30-minute discovery call. Tell us what you're building and we'll tell you exactly how we can help.</p>
  <div class="cta-actions reveal">
    <a href="<?=$p['contact']?>" class="btn-white">Book a Free Call →</a>
    <a href="<?=$p['portfolio']?>" class="btn-outline-white">See Our Work</a>
  </div>
</div></div>
</section>

<!-- FOOTER -->
<footer>
<div class="container">
  <div class="ft">
    <div class="fb-brand">
      <div class="footer-logo-text" style="margin-bottom:.75rem"><span class="logo-dot"></span> RackSeven</div>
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
    <div class="fc"><h4>Contact</h4><a href="mailto:hello@rackseventech.co.uk">hello@rackseventech.co.uk</a><a href="tel:+441234567890">+44 1234 567 890</a><a href="https://api.whatsapp.com/send?phone=+441234567890" target="_blank">WhatsApp</a><a href="<?=$p['contact']?>">Book a call</a></div>
  </div>
  <div class="fb-bot">
    <p>© 2018–2025 RackSeven Technology™. All rights reserved.</p>
    <div style="display:flex;gap:1.5rem"><a href="<?=$p['privacy']?>">Privacy</a><a href="<?=$p['terms']?>">Terms</a></div>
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
const obs=new IntersectionObserver(es=>{es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');obs.unobserve(e.target);}});},{threshold:.1});
document.querySelectorAll('.reveal').forEach(el=>obs.observe(el));

/* ── COOKIE CONSENT ── */
const CONSENT_KEY = 'rs7_cookie_consent';
const CONSENT_VER = '1';

const banner     = document.getElementById('cookie-banner');
const toast      = document.getElementById('ck-toast');
const btnAccept  = document.getElementById('ck-accept');
const btnReject  = document.getElementById('ck-reject');
const btnDismiss = document.getElementById('ck-dismiss');

function getConsent(){
  try{
    const raw=localStorage.getItem(CONSENT_KEY);
    if(!raw) return null;
    const d=JSON.parse(raw);
    return d.ver===CONSENT_VER ? d : null;
  }catch(e){return null;}
}

function saveConsent(analytics){
  try{
    localStorage.setItem(CONSENT_KEY,JSON.stringify({ver:CONSENT_VER,analytics,ts:Date.now()}));
  }catch(e){}
}

function hideBanner(){banner.classList.remove('show');}

function showToast(){
  toast.classList.add('show');
  setTimeout(()=>toast.classList.remove('show'), 3800);
}

function loadAnalytics(){
  if(document.getElementById('ga-script')) return;
  const s=document.createElement('script');
  s.id='ga-script';s.async=true;
  s.src='https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX';
  document.head.appendChild(s);
  window.dataLayer=window.dataLayer||[];
  function gtag(){dataLayer.push(arguments);}
  window.gtag=gtag;
  gtag('js',new Date());
  gtag('config','G-XXXXXXXXXX',{anonymize_ip:true});
}

btnAccept.addEventListener('click',()=>{saveConsent(true);hideBanner();loadAnalytics();showToast();});
btnReject.addEventListener('click',()=>{saveConsent(false);hideBanner();showToast();});
btnDismiss.addEventListener('click',()=>{hideBanner();});

window.addEventListener('DOMContentLoaded',()=>{
  const existing=getConsent();
  if(!existing){
    setTimeout(()=>banner.classList.add('show'), 900);
  } else if(existing.analytics){
    loadAnalytics();
  }
});

/* ── D3 WORLD MAP ── */
(function(){
  const locations = [
    {flag:'🏢', city:'London',    country:'UK — HQ',    lat:51.5,  lon:-0.12,  hq:true},
    {flag:'🇺🇸', city:'New York', country:'USA',         lat:40.7,  lon:-74.0},
    {flag:'🇦🇺', city:'Sydney',   country:'Australia',   lat:-33.9, lon:151.2},
    {flag:'🇨🇦', city:'Toronto',  country:'Canada',      lat:43.7,  lon:-79.4},
    {flag:'🇦🇪', city:'Dubai',    country:'UAE',         lat:25.2,  lon:55.3},
    {flag:'🇸🇬', city:'Singapore',country:'Singapore',   lat:1.35,  lon:103.8},
    {flag:'🇳🇱', city:'Amsterdam',country:'Europe',      lat:52.4,  lon:4.9},
  ];

  const wrap = document.getElementById('world-map-d3');
  if(!wrap) return;
  const W = wrap.offsetWidth || 900;
  const H = 420;

  // Add CSS keyframes for pulse animation dynamically
  const style = document.createElement('style');
  style.textContent = `
    @keyframes pinPulse {
      0%   { r: 8;  opacity: .7; }
      70%  { r: 22; opacity: 0;  }
      100% { r: 22; opacity: 0;  }
    }
    @keyframes pinPulse2 {
      0%   { r: 12; opacity: .5; }
      70%  { r: 28; opacity: 0;  }
      100% { r: 28; opacity: 0;  }
    }
    .pin-pulse { animation: pinPulse 2.2s ease-out infinite; }
    .pin-pulse2 { animation: pinPulse2 2.2s ease-out infinite; }
    .pin-pulse-hq { animation: pinPulse2 1.8s ease-out infinite; }
    .map-pin-g { cursor: pointer; }
    .map-pin-g:hover .pin-inner { fill: #4f46e5; }
    .map-pin-g .pin-inner { transition: fill .2s; }
  `;
  document.head.appendChild(style);

  const svg = d3.select('#world-map-d3').append('svg')
    .attr('viewBox', `0 0 ${W} ${H}`)
    .attr('preserveAspectRatio', 'xMidYMid meet')
    .style('width','100%')
    .style('height','100%');

  const proj = d3.geoNaturalEarth1()
    .scale(W / 6.2)
    .translate([W / 2, H / 2]);

  const pathGen = d3.geoPath().projection(proj);



  fetch('https://cdn.jsdelivr.net/npm/world-atlas@2/countries-110m.json')
    .then(r => r.json())
    .then(world => {
      const countries = topojson.feature(world, world.objects.countries);

      // Ocean background
      svg.append('rect')
        .attr('width', W).attr('height', H)
        .attr('fill', 'rgba(37,99,235,.03)');

      // Graticule
      svg.append('path')
        .datum(d3.geoGraticule()())
        .attr('fill','none')
        .attr('stroke','rgba(37,99,235,.07)')
        .attr('stroke-width','0.4')
        .attr('d', pathGen);

      // Countries
      svg.append('g')
        .selectAll('path')
        .data(countries.features)
        .enter().append('path')
        .attr('class','country')
        .attr('fill','#dbeafe')
        .attr('stroke','#fff')
        .attr('stroke-width','0.6')
        .attr('d', pathGen);

      // Sphere border
      svg.append('path')
        .datum({type:'Sphere'})
        .attr('fill','none')
        .attr('stroke','rgba(37,99,235,.15)')
        .attr('stroke-width','1')
        .attr('d', pathGen);

      // Pins
      locations.forEach((loc, i) => {
        const coords = proj([loc.lon, loc.lat]);
        if (!coords) return;
        const [x, y] = coords;
        const delay = `${i * 0.35}s`;
        const isHQ = loc.hq;

        const g = svg.append('g')
          .attr('class','map-pin-g')
          .attr('transform', `translate(${x},${y})`);

        // Outer pulse ring 2 (slowest, biggest)
        g.append('circle')
          .attr('class', isHQ ? 'pin-pulse2' : 'pin-pulse')
          .attr('r', isHQ ? 12 : 8)
          .attr('fill', isHQ ? 'rgba(79,70,229,.18)' : 'rgba(37,99,235,.15)')
          .attr('stroke','none')
          .style('animation-delay', delay);

        // Inner pulse ring
        g.append('circle')
          .attr('class', 'pin-pulse')
          .attr('r', isHQ ? 8 : 6)
          .attr('fill', isHQ ? 'rgba(79,70,229,.25)' : 'rgba(37,99,235,.2)')
          .attr('stroke','none')
          .style('animation-delay', `${i * 0.35 + 0.4}s`);

        // Outer visible ring
        g.append('circle')
          .attr('r', isHQ ? 9 : 6)
          .attr('fill', isHQ ? 'rgba(79,70,229,.2)' : 'rgba(37,99,235,.15)')
          .attr('stroke', isHQ ? '#4f46e5' : '#2563eb')
          .attr('stroke-width', 1.5);

        // Inner solid dot
        g.append('circle')
          .attr('class','pin-inner')
          .attr('r', isHQ ? 5 : 3.5)
          .attr('fill', isHQ ? '#4f46e5' : '#2563eb')
          .attr('stroke','#fff')
          .attr('stroke-width', isHQ ? 2 : 1.5);

        // City label
        g.append('text')
          .attr('x', 0)
          .attr('y', isHQ ? -14 : -11)
          .attr('text-anchor','middle')
          .attr('font-family','Outfit,sans-serif')
          .attr('font-size', isHQ ? '11' : '9.5')
          .attr('font-weight', isHQ ? '800' : '700')
          .attr('fill', isHQ ? '#4f46e5' : '#2563eb')
          .attr('letter-spacing','0.04em')
          .style('pointer-events','none')
          .text(loc.city);

      });
    })
    .catch(() => {
      wrap.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#94a3b8;font-size:.9rem;padding:2rem;">Could not load map — please check your internet connection.</div>';
    });
})();

</script>
</body>
</html>
