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
<title>RackSeven Technology — AI Web Apps & Software Agency</title>
<meta name="description" content="We build AI-powered web apps, software & automations for ambitious businesses worldwide. Claude · GPT-4 · OpenAI — live in weeks."/>
<link rel="canonical" href="https://rackseventech.co.uk/"/>
<meta name="robots" content="index,follow"/>
<!-- Open Graph -->
<meta property="og:type"        content="website"/>
<meta property="og:url"         content="https://rackseventech.co.uk/"/>
<meta property="og:title"       content="RackSeven Technology — AI Web Apps & Software Agency"/>
<meta property="og:description" content="We build AI-powered web apps, software & automations for ambitious businesses worldwide. Claude · GPT-4 · OpenAI — live in weeks."/>
<meta property="og:image"       content="https://rackseventech.co.uk/assets/img/og-image.jpg"/>
<meta property="og:site_name"   content="RackSeven Technology"/>
<!-- Twitter Card -->
<meta name="twitter:card"        content="summary_large_image"/>
<meta name="twitter:site"        content="@rack_seven"/>
<meta name="twitter:title"       content="RackSeven Technology — AI Web Apps & Software Agency"/>
<meta name="twitter:description" content="We build AI-powered web apps, software & automations for ambitious businesses worldwide. Claude · GPT-4 · OpenAI — live in weeks."/>
<meta name="twitter:image"       content="https://rackseventech.co.uk/assets/img/og-image.jpg"/>
<!-- Favicon -->
<link rel="icon" type="image/x-icon" href="images/favicon.ico"/>
<link rel="icon" type="image/png" sizes="96x96" href="images/favicon-32x32.png"/>
<link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon.png"/>
<link rel="manifest" href="images/site.webmanifest"/>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://rackseventech.co.uk/#organization",
      "name": "RackSeven Technology",
      "url": "https://rackseventech.co.uk",
      "logo": "https://rackseventech.co.uk/assets/img/logo.png",
      "email": "hello@rackseventech.co.uk",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "London",
        "addressCountry": "GB"
      },
      "sameAs": [
        "https://www.linkedin.com/company/racksevenonline/",
        "https://twitter.com/rack_seven",
        "https://www.facebook.com/racksevenonline/",
        "https://www.instagram.com/rack_seven_technology/"
      ]
    },
    {
      "@type": "LocalBusiness",
      "@id": "https://rackseventech.co.uk/#localbusiness",
      "name": "RackSeven Technology",
      "url": "https://rackseventech.co.uk",
      "description": "AI-powered web apps, software and automation agency based in London, UK.",
      "email": "hello@rackseventech.co.uk",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "London",
        "addressCountry": "GB"
      },
      "areaServed": "GB",
      "priceRange": "££"
    }
  ]
}
</script>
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
.mob-menu a.active{color:var(--accent);}

/* ── LAYOUT ── */
section{position:relative;z-index:1;}
.container{max-width:1200px;margin:0 auto;padding:0 5%;}
.sp{padding:7rem 0;}
.stag{display:inline-flex;align-items:center;gap:.5rem;font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--accent);margin-bottom:1.25rem;}
.stag::before{content:'';width:18px;height:2px;background:var(--accent);border-radius:1px;}
h2{font-family:var(--head);font-size:clamp(1.9rem,3.5vw,2.8rem);font-weight:800;letter-spacing:-.03em;line-height:1.08;margin-bottom:1rem;color:var(--text);}
.lead{color:var(--muted);font-size:1.05rem;max-width:520px;line-height:1.75;}
.btn{display:inline-flex;align-items:center;gap:.5rem;font-weight:700;font-size:.95rem;border-radius:10px;text-decoration:none;transition:all .22s;font-family:var(--body);}
.btn-p{background:var(--accent);color:#fff;padding:.85rem 2rem;box-shadow:0 4px 20px rgba(37,99,235,.3);}
.btn-p:hover{background:var(--indigo);transform:translateY(-2px);box-shadow:0 8px 30px rgba(37,99,235,.4);}
.btn-g{border:2px solid var(--border2);color:var(--accent);padding:.83rem 2rem;background:#fff;}
.btn-g:hover{border-color:var(--accent);background:var(--alo);}
.reveal{opacity:0;transform:translateY(28px);transition:opacity .65s ease,transform .65s ease;}
.reveal.visible{opacity:1;transform:none;}
.d1{transition-delay:.1s;}.d2{transition-delay:.2s;}.d3{transition-delay:.3s;}.d4{transition-delay:.4s;}

/* ── TICKER ── */
.ticker-wrap{position:relative;z-index:1;background:var(--accent);overflow:hidden;padding:.7rem 0;border-bottom:1px solid rgba(255,255,255,.15);}
.ticker-wrap::before,.ticker-wrap::after{content:'';position:absolute;top:0;bottom:0;width:80px;z-index:2;}
.ticker-wrap::before{left:0;background:linear-gradient(to right,var(--accent),transparent);}
.ticker-wrap::after{right:0;background:linear-gradient(to left,var(--accent),transparent);}
.ticker-track{display:flex;animation:ticker 30s linear infinite;width:max-content;}
.ticker-track:hover{animation-play-state:paused;}
.ticker-item{display:flex;align-items:center;gap:.75rem;padding:0 2rem;white-space:nowrap;font-size:.78rem;font-weight:600;color:rgba(255,255,255,.9);letter-spacing:.04em;}
.ticker-item .ti{color:rgba(255,255,255,.5);font-size:.6rem;}
@keyframes ticker{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}

/* ── HERO ── */
#hero{display:flex;flex-direction:column;padding:0;overflow:hidden;}
.hero-main{flex:1;display:flex;align-items:flex-start;padding:2rem 0 3rem;margin-top:70px;}
.hero-center{text-align:center;width:100%;max-width:1160px;margin:0 auto;padding:0 5%;}
.eyebrow{display:inline-flex;align-items:center;gap:.6rem;background:rgba(37,99,235,.08);border:1px solid rgba(37,99,235,.2);color:var(--accent);border-radius:100px;padding:.4rem 1.15rem;font-size:.75rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;margin-bottom:2rem;}
.pulse{width:6px;height:6px;border-radius:50%;background:var(--accent);animation:blink 2s infinite;}
h1{font-family:var(--head);font-size:clamp(3.4rem,9vw,7.5rem);font-weight:900;letter-spacing:-.05em;line-height:.95;margin-bottom:2rem;color:var(--text);}
.grad{background:linear-gradient(135deg,var(--accent) 0%,var(--sky) 55%,var(--indigo) 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
.hero-sub{color:var(--muted);font-size:1.15rem;line-height:1.75;max-width:600px;margin:0 auto 2.5rem;font-weight:400;}
.hero-actions{display:flex;gap:1rem;flex-wrap:wrap;justify-content:center;margin-bottom:2.5rem;}
.tech-row{display:flex;align-items:center;gap:.6rem;flex-wrap:wrap;justify-content:center;}
.tech-row>span{font-size:.75rem;color:var(--muted2);font-weight:500;}
.pill{background:#fff;border:1.5px solid var(--border2);color:var(--accent);padding:.28rem .85rem;border-radius:100px;font-size:.73rem;font-weight:600;transition:border-color .2s,background .2s;box-shadow:0 1px 4px rgba(37,99,235,.08);}
.pill:hover{border-color:var(--accent);background:var(--alo);}
.hero-stats{display:flex;justify-content:center;gap:1.25rem;margin-top:3rem;flex-wrap:wrap;}
.hstat{background:#fff;border:1.5px solid var(--border);border-radius:16px;padding:1rem 2rem;text-align:center;box-shadow:0 2px 16px rgba(37,99,235,.07);transition:transform .2s,box-shadow .2s;}
.hstat:hover{transform:translateY(-3px);box-shadow:0 8px 28px rgba(37,99,235,.12);}
.hstat strong{display:block;font-family:var(--head);font-size:1.8rem;font-weight:900;color:var(--accent);letter-spacing:-.03em;line-height:1;}
.hstat span{font-size:.73rem;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;font-weight:600;margin-top:.25rem;display:block;}
.hero-vis{display:flex;align-items:center;justify-content:center;margin-top:3.5rem;position:relative;}
.chat-card{width:100%;max-width:540px;background:#fff;border:1.5px solid var(--border2);border-radius:22px;overflow:hidden;box-shadow:0 24px 80px rgba(37,99,235,.14),0 4px 16px rgba(37,99,235,.08);animation:float 6s ease-in-out infinite;}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-14px)}}
.chat-hd{background:linear-gradient(135deg,#eff6ff,#e0e7ff);padding:1rem 1.2rem;display:flex;align-items:center;gap:.7rem;border-bottom:1px solid var(--border);}
.chat-av{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--sky));display:flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:800;color:#fff;flex-shrink:0;box-shadow:0 2px 8px rgba(37,99,235,.3);}
.chat-hd strong{display:block;font-size:.85rem;font-weight:700;color:var(--text);}
.chat-hd em{font-size:.7rem;color:#16a34a;font-style:normal;font-weight:600;}
.chat-body{padding:1.1rem;display:flex;flex-direction:column;gap:.7rem;background:#fff;}
.bb{max-width:90%;padding:.75rem 1rem;border-radius:14px;font-size:.8rem;line-height:1.55;font-family:var(--body);}
.bot{background:var(--card2);color:var(--text);border-bottom-left-radius:3px;align-self:flex-start;border:1px solid var(--border);}
.usr{background:var(--accent);color:#fff;border-bottom-right-radius:3px;align-self:flex-end;}
.typing{background:var(--card2);padding:.7rem 1.1rem;border-radius:14px;border-bottom-left-radius:3px;align-self:flex-start;display:flex;gap:4px;align-items:center;border:1px solid var(--border);}
.td{width:6px;height:6px;border-radius:50%;background:var(--muted2);animation:ta 1.2s ease-in-out infinite;}
.td:nth-child(2){animation-delay:.2s;}.td:nth-child(3){animation-delay:.4s;}
@keyframes ta{0%,100%{transform:translateY(0);opacity:.4}50%{transform:translateY(-4px);opacity:1}}
.chat-in{margin:0 1.1rem 1.1rem;display:flex;align-items:center;gap:.5rem;background:var(--bg2);border:1.5px solid var(--border);border-radius:10px;padding:.55rem .7rem;}
.chat-in span{flex:1;font-size:.77rem;color:var(--muted2);}
.chat-send{width:28px;height:28px;border-radius:7px;background:var(--accent);display:flex;align-items:center;justify-content:center;font-size:.75rem;color:#fff;box-shadow:0 2px 8px rgba(37,99,235,.3);}

/* ── TRUST BAR ── */
#trust{border-top:1px solid var(--border);border-bottom:1px solid var(--border);background:#fff;padding:2rem 0;}
.trust-in{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:2rem;}
.trust-label{font-size:.7rem;color:var(--muted2);text-transform:uppercase;letter-spacing:.1em;font-weight:600;}
.trust-logos{display:flex;gap:2rem;flex-wrap:wrap;align-items:center;}
.tl{font-family:var(--head);font-size:.9rem;font-weight:800;color:var(--muted2);opacity:.45;cursor:default;transition:opacity .2s;}
.tl:hover{opacity:.8;}
.trust-stats{display:flex;gap:2.5rem;}
.ts strong{font-family:var(--head);font-size:1.7rem;font-weight:900;color:var(--accent);display:block;letter-spacing:-.02em;}
.ts span{font-size:.7rem;color:var(--muted2);text-transform:uppercase;letter-spacing:.06em;font-weight:600;}

/* ── SERVICES ── */
#services{background:var(--bg);}
.svc-grid{display:grid;grid-template-columns:repeat(3,1fr);column-gap:.75rem;row-gap:.75rem;margin-top:3.5rem;}
.sc{background:#fff;border:1.5px solid var(--border);border-radius:20px;padding:2rem;position:relative;overflow:hidden;transition:border-color .25s,transform .25s,box-shadow .25s;cursor:default;display:flex;flex-direction:column;}
.sc::before{content:'';position:absolute;inset:0;opacity:0;background:radial-gradient(circle at 30% 30%,rgba(37,99,235,.06),transparent 70%);transition:opacity .3s;}
.sc:hover{border-color:var(--border2);transform:translateY(-5px);box-shadow:0 16px 48px rgba(37,99,235,.1);}
.sc:hover::before{opacity:1;}
.sc.ft{border-color:rgba(37,99,235,.3);grid-column:span 1;}
.sc.ft::after{content:'Most Requested';position:absolute;top:0;left:50%;transform:translateX(-50%);background:var(--accent);color:#fff;font-size:.66rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;padding:.3rem 1.1rem;border-radius:0 0 10px 10px;}
.si{width:52px;height:52px;border-radius:14px;background:var(--alo);border:1.5px solid var(--amd);display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:.75rem;flex-shrink:0;align-self:flex-start;}
.sc h3{font-family:var(--head);font-size:1.08rem;font-weight:700;margin-bottom:.4rem;color:var(--text);}
.sc p{color:var(--muted);font-size:.87rem;line-height:1.65;margin-bottom:0;flex:1;}
.tags{display:flex;flex-wrap:wrap;gap:.4rem;padding-top:.75rem;margin-top:auto;}
.tag{background:rgba(37,99,235,.1);border:1.5px solid rgba(37,99,235,.25);color:var(--accent);padding:.3rem 1rem;border-radius:100px;font-size:.72rem;font-weight:700;white-space:nowrap;display:inline-block;line-height:1.4;}

/* ── HOW IT WORKS ── */
#how{background:#fff;}
.how-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:2rem;margin-top:3.5rem;position:relative;}
.how-grid::before{content:'';position:absolute;top:40px;left:calc(16.66% + 1rem);right:calc(16.66% + 1rem);height:2px;background:linear-gradient(90deg,transparent,var(--amd),transparent);}
.hs{text-align:center;padding:2rem 1.5rem;}
.snum{width:68px;height:68px;border-radius:50%;margin:0 auto 1.5rem;background:linear-gradient(135deg,var(--alo),rgba(37,99,235,.06));border:2px solid var(--amd);display:flex;align-items:center;justify-content:center;font-family:var(--head);font-size:1.3rem;font-weight:900;color:var(--accent);position:relative;z-index:1;box-shadow:0 4px 20px rgba(37,99,235,.1);}
.hs h3{font-family:var(--head);font-size:1.08rem;font-weight:700;margin-bottom:.6rem;color:var(--text);}
.hs p{color:var(--muted);font-size:.87rem;line-height:1.65;}

/* ── CASE STUDY ── */
#case{background:var(--bg);}
.case-card{background:#fff;border:1.5px solid var(--border);border-radius:26px;padding:3rem;display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;margin-top:3.5rem;box-shadow:0 4px 40px rgba(37,99,235,.06);}
.case-lbl{font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--accent);margin-bottom:.75rem;}
.case-card h3{font-family:var(--head);font-size:1.75rem;font-weight:800;letter-spacing:-.02em;margin-bottom:1rem;line-height:1.15;color:var(--text);}
.case-card p{color:var(--muted);font-size:.9rem;line-height:1.7;margin-bottom:1.25rem;}
.ctags{display:flex;gap:.5rem;flex-wrap:wrap;}
.ctag{background:var(--alo);border:1px solid var(--amd);color:var(--accent);padding:.28rem .75rem;border-radius:100px;font-size:.73rem;font-weight:600;}
.metrics{display:flex;flex-direction:column;gap:1.1rem;}
.metric{background:linear-gradient(135deg,#eff6ff,#e0e7ff);border:1.5px solid var(--border2);border-radius:16px;padding:1.35rem;display:flex;align-items:center;gap:1.1rem;}
.mic{width:44px;height:44px;border-radius:11px;background:rgba(37,99,235,.1);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;}
.mv{font-family:var(--head);font-size:1.8rem;font-weight:900;color:var(--accent);display:block;line-height:1;letter-spacing:-.02em;}
.ml{font-size:.78rem;color:var(--muted);margin-top:.2rem;font-weight:500;}

/* ── PRICING ── */
#pricing{background:#fff;}
.price-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;margin-top:3.5rem;}
.pc{background:var(--bg);border:1.5px solid var(--border);border-radius:20px;padding:2rem;transition:border-color .25s,transform .25s,box-shadow .25s;position:relative;overflow:hidden;display:flex;flex-direction:column;}
.pc:hover{border-color:var(--border2);transform:translateY(-4px);box-shadow:0 16px 48px rgba(37,99,235,.1);}
.pc.pop{border-color:var(--accent);background:linear-gradient(145deg,#eff6ff,#e0e7ff);box-shadow:0 8px 40px rgba(37,99,235,.15);}
.pop-badge{position:absolute;top:0;left:50%;transform:translateX(-50%);background:var(--accent);color:#fff;font-size:.66rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;padding:.3rem 1.1rem;border-radius:0 0 10px 10px;}
.pname{font-family:var(--head);font-size:1.1rem;font-weight:800;margin-bottom:.2rem;margin-top:.7rem;color:var(--text);}
.psub{font-size:.8rem;color:var(--muted);margin-bottom:1.5rem;font-weight:500;}
.pamt{font-family:var(--head);font-size:2.6rem;font-weight:900;color:var(--text);letter-spacing:-.04em;line-height:1;}
.pamt sup{font-size:1.2rem;vertical-align:top;margin-top:.4rem;margin-right:.1rem;color:var(--muted);}
.pperiod{font-size:.78rem;color:var(--muted);margin-top:.3rem;margin-bottom:1.25rem;}
.pdiv{border:none;border-top:1.5px solid var(--border2);margin:1.2rem 0;}
.pf{font-size:.85rem;color:var(--muted);padding:.35rem 0;display:flex;align-items:center;gap:.6rem;}
.pf::before{content:'✓';color:var(--accent);font-weight:800;font-size:.8rem;flex-shrink:0;}
.pf.no{opacity:.45;}.pf.no::before{content:'×';color:var(--muted2);}
.pc-cta{display:block;text-align:center;background:var(--bg2);border:2px solid var(--border2);color:var(--accent);border-radius:10px;padding:.8rem;font-weight:700;font-size:.88rem;text-decoration:none;margin-top:auto;padding-top:1.2rem;transition:all .2s;}
.pc-cta:hover{background:var(--accent);color:#fff;border-color:var(--accent);}
.pc-cta.ft{background:var(--accent);color:#fff;border-color:var(--accent);}
.pc-cta.ft:hover{background:var(--indigo);border-color:var(--indigo);}

/* ── TESTIMONIALS ── */
.testi-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;margin-top:3rem;}
.tc{background:#fff;border:1.5px solid var(--border);border-radius:20px;padding:2rem;transition:border-color .25s,transform .25s;}
.tc:hover{border-color:var(--border2);transform:translateY(-4px);}
.stars{color:#f59e0b;font-size:1rem;margin-bottom:1rem;letter-spacing:.1em;}
.tc blockquote{color:var(--muted);font-size:.9rem;line-height:1.7;margin-bottom:1.5rem;font-style:italic;}
.ta{display:flex;align-items:center;gap:.75rem;}
.tav{width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--sky));display:flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:800;color:#fff;flex-shrink:0;}
.ta strong{display:block;font-size:.88rem;font-weight:700;color:var(--text);}
.ta span{font-size:.78rem;color:var(--muted2);display:block;}

/* ── CTA SECTION ── */
#cta-sec{background:linear-gradient(135deg,var(--accent) 0%,var(--indigo) 100%);color:#fff;}
#cta-sec h2{color:#fff;font-size:clamp(2rem,4vw,3rem);}
#cta-sec p{color:rgba(255,255,255,.8);max-width:480px;margin:0 auto 2.5rem;font-size:1.05rem;}
.cta-in{text-align:center;padding:6rem 0;}
.cta-actions{display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;margin-bottom:1.5rem;}
.btn-white{background:#fff;color:var(--accent);padding:.9rem 2.2rem;border-radius:10px;font-weight:700;font-size:.95rem;text-decoration:none;transition:all .2s;box-shadow:0 4px 20px rgba(0,0,0,.15);}
.btn-white:hover{background:var(--bg);transform:translateY(-2px);}
.btn-outline-white{border:2px solid rgba(255,255,255,.5);color:#fff;padding:.88rem 2.2rem;border-radius:10px;font-weight:700;font-size:.95rem;text-decoration:none;transition:all .2s;}
.btn-outline-white:hover{border-color:#fff;background:rgba(255,255,255,.1);}
.cta-note{color:rgba(255,255,255,.55);font-size:.82rem;}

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

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  .svc-grid{grid-template-columns:repeat(2,1fr);}
  footer .ft{grid-template-columns:1fr 1fr;gap:2rem;}
}
@media(max-width:768px){
  .nav-links,.nav-cta{display:none;}
  .hamburger{display:flex;}
  h1{font-size:clamp(2.8rem,11vw,4.5rem);}
  .sp{padding:4.5rem 0;}
  .hero-stats{gap:.75rem;}
  .hstat{padding:.75rem 1.25rem;}
  .svc-grid{grid-template-columns:1fr;}
  .how-grid{grid-template-columns:1fr;gap:1.5rem;}
  .how-grid::before{display:none;}
  .case-card{grid-template-columns:1fr;gap:2rem;padding:2rem;}
  .price-grid{grid-template-columns:1fr;}
  .testi-grid{grid-template-columns:1fr;}
  footer .ft{grid-template-columns:1fr;gap:2rem;}
  .trust-in{flex-direction:column;align-items:flex-start;gap:1.25rem;}
  .trust-stats{gap:1.5rem;}
}
@media(max-width:480px){
  .hero-actions{flex-direction:column;align-items:center;}
  .btn-p,.btn-g{width:100%;justify-content:center;}
  .cta-actions{flex-direction:column;align-items:center;}
  .btn-white,.btn-outline-white{width:100%;text-align:center;display:block;}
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
/* Accepted confirmation toast */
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
    <li><a href="<?=$p['home']?>" class="active">Home</a></li>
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
  <a href="<?=$p['home']?>" class="active">Home</a>
  <a href="<?=$p['services']?>">Services</a>
  <a href="<?=$p['portfolio']?>">Work</a>
  <a href="<?=$p['about']?>">About</a>
  <a href="<?=$p['contact']?>">Contact</a>
  <a href="<?=$p['contact']?>" class="mob-cta" style="font-weight:700;margin-top:.5rem;">Book a Call →</a>
</div>

<!-- TICKER -->
<div class="ticker-wrap" style="margin-top:70px;">
  <div class="ticker-track">
    <div class="ticker-item">AI Web Apps <span class="ti">✦</span></div>
    <div class="ticker-item">Automation <span class="ti">✦</span></div>
    <div class="ticker-item">Mobile Apps <span class="ti">✦</span></div>
    <div class="ticker-item">GPT-4 Integration <span class="ti">✦</span></div>
    <div class="ticker-item">Claude API <span class="ti">✦</span></div>
    <div class="ticker-item">Custom Software <span class="ti">✦</span></div>
    <div class="ticker-item">SaaS Builds <span class="ti">✦</span></div>
    <div class="ticker-item">AI Chatbots <span class="ti">✦</span></div>
    <div class="ticker-item">Based in London, UK <span class="ti">✦</span></div>
    <div class="ticker-item">AI Web Apps <span class="ti">✦</span></div>
    <div class="ticker-item">Automation <span class="ti">✦</span></div>
    <div class="ticker-item">Mobile Apps <span class="ti">✦</span></div>
    <div class="ticker-item">GPT-4 Integration <span class="ti">✦</span></div>
    <div class="ticker-item">Claude API <span class="ti">✦</span></div>
    <div class="ticker-item">Custom Software <span class="ti">✦</span></div>
    <div class="ticker-item">SaaS Builds <span class="ti">✦</span></div>
    <div class="ticker-item">AI Chatbots <span class="ti">✦</span></div>
    <div class="ticker-item">Based in London, UK <span class="ti">✦</span></div>
  </div>
</div>

<!-- HERO -->
<section id="hero">
  <div class="hero-main">
    <div class="hero-center">
      <div class="eyebrow reveal"><span class="pulse"></span> AI-native development studio · London, UK</div>
      <h1 class="reveal">We Build<br><span class="grad">AI Software</span><br>That Ships.</h1>
      <p class="hero-sub reveal">From idea to live product in weeks — not months. AI web apps, automations, and mobile software for ambitious businesses worldwide.</p>
      <div class="hero-actions reveal">
        <a href="<?=$p['contact']?>" class="btn btn-p">Book a Free Call →</a>
        <a href="<?=$p['portfolio']?>" class="btn btn-g">See Our Work</a>
      </div>
      <div class="tech-row reveal">
        <span>Built with:</span>
        <span class="pill">Claude API</span>
        <span class="pill">GPT-4</span>
        <span class="pill">Next.js</span>
        <span class="pill">React Native</span>
        <span class="pill">Supabase</span>
        <span class="pill">AWS</span>
      </div>
      <div class="hero-stats">
        <div class="hstat reveal"><strong>50+</strong><span>Projects Delivered</span></div>
        <div class="hstat reveal d1"><strong>6+</strong><span>Years Active</span></div>
        <div class="hstat reveal d2"><strong>5+</strong><span>Countries Served</span></div>
        <div class="hstat reveal d3"><strong>£1.2k</strong><span>Starting From</span></div>
      </div>
      <div class="hero-vis">
        <div class="chat-card">
          <div class="chat-hd">
            <div class="chat-av">R7</div>
            <div><strong>RackSeven AI</strong><em>● Online</em></div>
          </div>
          <div class="chat-body">
            <div class="bb bot">Hi! I'm your custom AI assistant. How can I help your customers today?</div>
            <div class="bb usr">Can you handle support queries automatically?</div>
            <div class="bb bot">Absolutely — I'm trained on your docs, FAQs, and product data. I can resolve ~80% of tickets without human intervention.</div>
            <div class="typing"><div class="td"></div><div class="td"></div><div class="td"></div></div>
          </div>
          <div class="chat-in"><span>Ask anything about your project…</span><div class="chat-send">↑</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TRUST BAR -->
<div id="trust">
<div class="container"><div class="trust-in">
  <span class="trust-label">Built with</span>
  <div class="trust-logos">
    <span class="tl">Anthropic</span><span class="tl">OpenAI</span>
    <span class="tl">Vercel</span><span class="tl">Supabase</span><span class="tl">AWS</span>
  </div>
  <div class="trust-stats">
    <div class="ts"><strong>50+</strong><span>Projects</span></div>
    <div class="ts"><strong>6+</strong><span>Years</span></div>
    <div class="ts"><strong>5+</strong><span>Countries</span></div>
  </div>
</div></div>
</div>

<!-- SERVICES -->
<section id="services" class="sp">
<div class="container">
  <div class="stag reveal">What we do</div>
  <h2 class="reveal">AI Solutions That Move<br>Your Business Forward</h2>
  <p class="lead reveal">From a single chatbot to a full AI-powered SaaS — we build, integrate, and deploy.</p>
  <div class="svc-grid">
    <div class="sc ft reveal"><div class="si">🤖</div><h3>AI Web Applications</h3><p>Full-stack AI web apps with multi-model support — dashboards, auth, real-time responses, scalable from day one.</p><div class="tags"><span class="tag">GPT-4</span><span class="tag">Claude</span><span class="tag">Next.js</span><span class="tag">Supabase</span></div></div>
    <div class="sc reveal d1"><div class="si">⚙️</div><h3>AI Automation &amp; Software</h3><p>Automate repetitive workflows, build AI agents, and connect your tools. Cut manual work by 60–80%.</p><div class="tags"><span class="tag">AI Agents</span><span class="tag">n8n</span><span class="tag">Python</span><span class="tag">APIs</span></div></div>
    <div class="sc reveal d2"><div class="si">📱</div><h3>Mobile Apps</h3><p>Cross-platform iOS &amp; Android with AI baked in. Voice, image recognition, smart recommendations — shipped fast.</p><div class="tags"><span class="tag">React Native</span><span class="tag">Flutter</span><span class="tag">Firebase</span></div></div>
    <div class="sc reveal"><div class="si">🧠</div><h3>AI Consultation</h3><p>We audit your operations, identify high-ROI AI opportunities, and deliver a clear actionable roadmap.</p><div class="tags"><span class="tag">Strategy</span><span class="tag">Roadmap</span><span class="tag">ROI Analysis</span></div></div>
    <div class="sc reveal d1"><div class="si">💬</div><h3>AI Chatbots &amp; Assistants</h3><p>Custom chatbots trained on your data — support, sales, internal knowledge — integrated into your existing site.</p><div class="tags"><span class="tag">RAG</span><span class="tag">Fine-tuning</span><span class="tag">Embed</span></div></div>
    <div class="sc reveal d2"><div class="si">🌐</div><h3>Web &amp; CMS</h3><p>High-performance sites, SaaS pages, and CMS builds. SEO-optimised, fast, designed to convert globally.</p><div class="tags"><span class="tag">Next.js</span><span class="tag">WordPress</span><span class="tag">Webflow</span></div></div>
  </div>
  <div style="text-align:center;margin-top:2.5rem"><a href="<?=$p['services']?>" class="btn btn-g reveal">View All Services →</a></div>
</div>
</section>

<!-- HOW IT WORKS -->
<section id="how" class="sp">
<div class="container">
  <div class="stag reveal">The process</div>
  <h2 class="reveal">From Idea to Live<br>in Three Steps</h2>
  <p class="lead reveal">No bloated teams. No endless meetings. Fast, focused delivery — directly with the engineer building your product.</p>
  <div class="how-grid">
    <div class="hs reveal"><div class="snum">01</div><h3>Discovery Call</h3><p>A free 30-minute call to understand your goals, budget, and timeline. You leave with clarity — no obligation.</p></div>
    <div class="hs reveal d1"><div class="snum">02</div><h3>We Build</h3><p>Weekly updates, Loom walkthroughs, and a staging link to test throughout. Full transparency every step.</p></div>
    <div class="hs reveal d2"><div class="snum">03</div><h3>You Launch</h3><p>Deployed to production, full code handover, and optional ongoing support. You own everything.</p></div>
  </div>
</div>
</section>

<!-- CASE STUDY -->
<section id="case" class="sp">
<div class="container">
  <div class="stag reveal">Featured work</div>
  <h2 class="reveal">Real Results for Real Businesses</h2>
  <div class="case-card reveal">
    <div>
      <div class="case-lbl">Case Study — SaaS AI Support Bot</div>
      <h3>Automated 78% of Customer Support with AI</h3>
      <p>A SaaS company handling 2,000+ monthly support tickets needed to scale without hiring. We built a Claude-powered assistant trained on their docs, integrated directly into their Intercom setup.</p>
      <p>Result: 78% of tickets resolved automatically, response time dropped from 4 hours to under 30 seconds, support costs cut by 60%.</p>
      <div class="ctags"><span class="ctag">Claude API</span><span class="ctag">RAG Pipeline</span><span class="ctag">Next.js</span><span class="ctag">Pinecone</span><span class="ctag">Intercom</span></div>
    </div>
    <div class="metrics">
      <div class="metric"><div class="mic">⚡</div><div><span class="mv">78%</span><span class="ml">Tickets resolved automatically</span></div></div>
      <div class="metric"><div class="mic">⏱️</div><div><span class="mv">&lt;30s</span><span class="ml">Average response time</span></div></div>
      <div class="metric"><div class="mic">💰</div><div><span class="mv">60%</span><span class="ml">Reduction in support costs</span></div></div>
    </div>
  </div>
  <div style="text-align:center;margin-top:2rem"><a href="<?=$p['portfolio']?>" class="btn btn-g reveal">View All Projects →</a></div>
</div>
</section>

<!-- PRICING -->
<section id="pricing" class="sp">
<div class="container">
  <div class="stag reveal">Transparent pricing</div>
  <h2 class="reveal">Clear Packages. No Surprises.</h2>
  <p class="lead reveal">Fixed-price projects in GBP — you always know exactly what you're getting.</p>
  <div class="price-grid">
    <div class="pc reveal">
      <div class="pname">Starter</div><div class="psub">AI integration or chatbot embed</div>
      <div class="pamt"><sup>£</sup>1,200</div><div class="pperiod">Delivery: 1–2 weeks</div>
      <hr class="pdiv"/>
      <div class="pf">AI chatbot on your existing site</div>
      <div class="pf">1 API integration (OpenAI / Claude)</div>
      <div class="pf">Prompt engineering &amp; tuning</div>
      <div class="pf">1 round of revisions</div>
      <div class="pf no">Admin dashboard</div>
      <div class="pf no">Mobile app</div>
      <a href="<?=$p['contact']?>" class="pc-cta">Get Started</a>
    </div>
    <div class="pc pop reveal d1">
      <div class="pop-badge">Most Popular</div>
      <div class="pname">Growth</div><div class="psub">Full AI web app or automation</div>
      <div class="pamt"><sup>£</sup>3,500</div><div class="pperiod">Delivery: 3–5 weeks</div>
      <hr class="pdiv"/>
      <div class="pf">Custom AI web app, full stack</div>
      <div class="pf">Multi-model (GPT-4 + Claude)</div>
      <div class="pf">Database, auth, admin dashboard</div>
      <div class="pf">3 rounds of revisions</div>
      <div class="pf">14-day post-launch support</div>
      <div class="pf no">Mobile app</div>
      <a href="<?=$p['contact']?>" class="pc-cta ft">Get Started</a>
    </div>
    <div class="pc reveal d2">
      <div class="pname">Premium</div><div class="psub">End-to-end AI SaaS or product</div>
      <div class="pamt"><sup>£</sup>7,500</div><div class="pperiod">Delivery: 6–10 weeks</div>
      <hr class="pdiv"/>
      <div class="pf">Full SaaS or AI product build</div>
      <div class="pf">Web + mobile app included</div>
      <div class="pf">Custom AI agents &amp; workflows</div>
      <div class="pf">Payment integration</div>
      <div class="pf">30-day post-launch support</div>
      <a href="<?=$p['contact']?>" class="pc-cta">Get Started</a>
    </div>
  </div>
</div>
</section>

<!-- TESTIMONIALS -->
<section id="testi" class="sp">
<div class="container">
  <div class="stag reveal">What clients say</div>
  <h2 class="reveal">Trusted by Founders Worldwide</h2>
  <div class="testi-grid">
    <div class="tc reveal"><div class="stars">★★★★★</div><blockquote>"Built our AI support bot in under 3 weeks. It now handles 80% of tickets automatically. ROI was immediate."</blockquote><div class="ta"><div class="tav">JM</div><div><strong>James M.</strong><span>Founder, SaaS — UK</span></div></div></div>
    <div class="tc reveal d1"><div class="stars">★★★★★</div><blockquote>"The consultation gave us clarity on our AI roadmap that we'd been debating internally for months. Worth every penny."</blockquote><div class="ta"><div class="tav">SR</div><div><strong>Sara R.</strong><span>COO, E-commerce — Australia</span></div></div></div>
    <div class="tc reveal d2"><div class="stars">★★★★★</div><blockquote>"Working directly with the developer is a completely different experience. No middlemen, shipped on time and budget."</blockquote><div class="ta"><div class="tav">DK</div><div><strong>David K.</strong><span>CTO, Startup — USA</span></div></div></div>
  </div>
</div>
</section>

<!-- CTA -->
<section id="cta-sec">
<div class="container"><div class="cta-in">
  <div class="stag reveal" style="justify-content:center;color:rgba(255,255,255,.7);">Let's work together</div>
  <h2 class="reveal">Ready to Ship Your AI Idea?</h2>
  <p class="reveal">Book a free 30-minute discovery call. No pitch, no pressure — just a straight conversation about what you need.</p>
  <div class="cta-actions reveal">
    <a href="<?=$p['contact']?>" class="btn-white">Book a Free Call →</a>
    <a href="<?=$p['portfolio']?>" class="btn-outline-white">View Our Work</a>
  </div>
  <p class="cta-note reveal">Based in London, UK (GMT/BST) · Mon–Fri · Responds within 24h</p>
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
    <p>© 2018–2025 RackSeven Technology Ltd · London, UK. All rights reserved.</p>
    <div style="display:flex;gap:1.5rem"><a href="<?=$p['privacy']?>">Privacy</a><a href="<?=$p['terms']?>">Terms</a></div>
  </div>
</div>
</footer>

<script>
/* ── NAV SCROLL ── */
const nav=document.getElementById('nav');
window.addEventListener('scroll',()=>nav.classList.toggle('scrolled',window.scrollY>60));

/* ── MOBILE MENU ── */
const hbg=document.getElementById('hbg'),mob=document.getElementById('mob'),mclose=document.getElementById('mclose'),overlay=document.getElementById('mobOverlay');
function openMenu(){mob.classList.add('open');overlay.classList.add('open');document.body.style.overflow='hidden';}
function closeMenu(){mob.classList.remove('open');overlay.classList.remove('open');document.body.style.overflow='';}
hbg.addEventListener('click',openMenu);
mclose.addEventListener('click',closeMenu);
overlay.addEventListener('click',closeMenu);
mob.querySelectorAll('a').forEach(a=>a.addEventListener('click',closeMenu));

/* ── SCROLL REVEAL ── */
function initReveal(){
  const obs=new IntersectionObserver(es=>{es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');obs.unobserve(e.target);}});},{threshold:.05,rootMargin:'0px 0px -20px 0px'});
  document.querySelectorAll('.reveal').forEach(el=>obs.observe(el));
}
if(document.readyState==='loading'){
  document.addEventListener('DOMContentLoaded',initReveal);
}else{
  initReveal();
}

/* ── COOKIE CONSENT ── */
const CONSENT_KEY = 'rs7_cookie_consent';      // localStorage key
const CONSENT_VER = '1';                        // bump to re-prompt on policy change

const banner  = document.getElementById('cookie-banner');
const toast   = document.getElementById('ck-toast');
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

function hideBanner(){
  banner.classList.remove('show');
}

function showToast(){
  toast.classList.add('show');
  setTimeout(()=>toast.classList.remove('show'), 3800);
}

function loadAnalytics(){
  /* Load Google Analytics only after consent is given.
     Replace UA-XXXXXXXX-X with your actual GA4 Measurement ID (e.g. G-XXXXXXXXXX) */
  if(document.getElementById('ga-script')) return;
  const s=document.createElement('script');
  s.id='ga-script';
  s.async=true;
  s.src='https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX';
  document.head.appendChild(s);
  window.dataLayer=window.dataLayer||[];
  function gtag(){dataLayer.push(arguments);}
  window.gtag=gtag;
  gtag('js',new Date());
  gtag('config','G-XXXXXXXXXX',{anonymize_ip:true});
}

/* Accept All */
btnAccept.addEventListener('click',()=>{
  saveConsent(true);
  hideBanner();
  loadAnalytics();
  showToast();
});

/* Essential Only (Reject analytics) */
btnReject.addEventListener('click',()=>{
  saveConsent(false);
  hideBanner();
  showToast();
});

/* Dismiss (counts as essential-only, banner won't show again this session) */
btnDismiss.addEventListener('click',()=>{
  hideBanner();
  /* Not saving to localStorage so banner shows again on next visit */
});

/* On load: show banner after short delay if no prior consent */
window.addEventListener('DOMContentLoaded',()=>{
  const existing=getConsent();
  if(!existing){
    /* Small delay so page has a moment to render before banner slides up */
    setTimeout(()=>banner.classList.add('show'), 900);
  } else if(existing.analytics){
    /* Returning visitor who accepted — silently load analytics */
    loadAnalytics();
  }
});

/* Keyboard: Escape closes banner */
document.addEventListener('keydown',e=>{
  if(e.key==='Escape' && banner.classList.contains('show')) hideBanner();
});
</script>
</body>
</html>
