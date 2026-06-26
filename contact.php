<?php
// ── Session (required for CSRF) ────────────────────────────────
session_start();

// ── Config ─────────────────────────────────────────────────────
$to                  = "rackseven@gmail.com";
$recaptcha_secret    = "YOUR_RECAPTCHA_SECRET_KEY";   // ← replace with your secret key
$recaptcha_site_key  = "YOUR_RECAPTCHA_SITE_KEY";     // ← replace with your site key
$recaptcha_threshold = 0.5;                            // 0.0 (bot) to 1.0 (human)

$errors = [];
$sent   = false;

// ── Generate CSRF token ────────────────────────────────────────
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// ── Rate limiting (max 5 submissions per IP per hour) ──────────
$ip         = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rate_key   = 'rate_' . md5($ip);
$rate_limit = 5;
$rate_window = 3600; // 1 hour in seconds

if (!isset($_SESSION[$rate_key])) {
    $_SESSION[$rate_key] = ['count' => 0, 'window_start' => time()];
}
if (time() - $_SESSION[$rate_key]['window_start'] > $rate_window) {
    $_SESSION[$rate_key] = ['count' => 0, 'window_start' => time()];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ── 1. CSRF check ──────────────────────────────────────────
    if (empty($_POST['csrf_token']) || !hash_equals($csrf_token, $_POST['csrf_token'])) {
        $errors[] = "Invalid form submission. Please refresh and try again.";
    }

    // ── 2. Honeypot check (bots fill this, humans don't see it) ─
    if (!empty($_POST['website'])) {
        // Silent reject — looks like success to the bot
        $sent = true;
    }

    // ── 3. Rate limit check ────────────────────────────────────
    if ($_SESSION[$rate_key]['count'] >= $rate_limit) {
        $errors[] = "Too many submissions. Please try again later or contact us via WhatsApp.";
    }

    if (empty($errors) && !$sent) {

        // ── 4. reCAPTCHA v3 verification ──────────────────────
        $recaptcha_response = trim($_POST['g-recaptcha-response'] ?? '');
        if (empty($recaptcha_response)) {
            $errors[] = "reCAPTCHA verification failed. Please try again.";
        } else {
            $verify = file_get_contents(
                "https://www.google.com/recaptcha/api/siteverify?secret=" .
                urlencode($recaptcha_secret) . "&response=" .
                urlencode($recaptcha_response) . "&remoteip=" . urlencode($ip)
            );
            $recaptcha_data = json_decode($verify, true);
            if (!$recaptcha_data['success'] || $recaptcha_data['score'] < $recaptcha_threshold) {
                $errors[] = "Security check failed. Please try again.";
            }
        }

        // ── 5. Sanitise & validate fields ─────────────────────
        $name    = trim(strip_tags($_POST["name"]    ?? ""));
        $email   = trim(strip_tags($_POST["email"]   ?? ""));
        $phone   = trim(strip_tags($_POST["phone"]   ?? ""));
        $service = trim(strip_tags($_POST["service"] ?? ""));
        $budget  = trim(strip_tags($_POST["budget"]  ?? ""));
        $message = trim(strip_tags($_POST["message"] ?? ""));

        if (empty($name))                                    $errors[] = "Name is required.";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))      $errors[] = "A valid email is required.";
        if (empty($message))                                 $errors[] = "Message is required.";

        // ── 6. Send email ──────────────────────────────────────
        if (empty($errors)) {
            $subject  = "New Enquiry from $name — RackSeven";
            $body     = "Name:    $name\n";
            $body    .= "Email:   $email\n";
            $body    .= "Phone:   $phone\n";
            $body    .= "Service: $service\n";
            $body    .= "Budget:  $budget\n\n";
            $body    .= "Message:\n$message\n";
            $body    .= "\n---\nSubmitted from: " . ($_SERVER['HTTP_REFERER'] ?? 'direct') . "\n";
            $body    .= "IP: $ip\n";

            $headers  = "From: RackSeven Website <$to>\r\n";
            $headers .= "Reply-To: $name <$email>\r\n";
            $headers .= "X-Mailer: PHP/" . phpversion();

            if (mail($to, $subject, $body, $headers)) {
                $_SESSION[$rate_key]['count']++;
                // Regenerate CSRF token after successful submission
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                $sent = true;
            } else {
                $errors[] = "Mail could not be sent. Please try WhatsApp or email directly.";
            }
        }
    }
}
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
<title>Contact — RackSeven Technology</title>
<meta name="description" content="Get in touch with RackSeven Technology. Book a free discovery call or send a project enquiry."/>
<link rel="canonical" href="https://rackseventech.co.uk/contact"/>
<meta name="robots" content="index,follow"/>
<!-- Open Graph -->
<meta property="og:type"        content="website"/>
<meta property="og:url"         content="https://rackseventech.co.uk/contact"/>
<meta property="og:title"       content="Contact — RackSeven Technology"/>
<meta property="og:description" content="Get in touch with RackSeven Technology. Book a free discovery call or send a project enquiry."/>
<meta property="og:image"       content="https://rackseventech.co.uk/assets/img/og-image.jpg"/>
<meta property="og:site_name"   content="RackSeven Technology"/>
<!-- Twitter Card -->
<meta name="twitter:card"        content="summary_large_image"/>
<meta name="twitter:site"        content="@rack_seven"/>
<meta name="twitter:title"       content="Contact — RackSeven Technology"/>
<meta name="twitter:description" content="Get in touch with RackSeven Technology. Book a free discovery call or send a project enquiry."/>
<meta name="twitter:image"       content="https://rackseventech.co.uk/assets/img/og-image.jpg"/>
<!-- Favicon -->
<link rel="icon" type="image/x-icon" href="images/favicon.ico"/>
<link rel="icon" type="image/png" sizes="96x96" href="images/favicon-32x32.png"/>
<link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon.png"/>
<link rel="manifest" href="images/site.webmanifest"/>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ContactPage",
  "name": "Contact RackSeven Technology",
  "url": "https://rackseventech.co.uk/contact",
  "description": "Get in touch with RackSeven Technology for AI web app development and software projects."
}
</script>
<script src="https://www.google.com/recaptcha/api.js?render=<?php echo htmlspecialchars($recaptcha_site_key); ?>"></script>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"/>
<style>
/* ── RESET & ROOT ── */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
  --bg:#f0f5ff;--bg2:#e8effd;--surface:#ffffff;--card:#ffffff;--card2:#f4f7ff;
  --border:rgba(59,130,246,.13);--border2:rgba(59,130,246,.22);
  --accent:#2563eb;--accent2:#3b82f6;--alo:rgba(37,99,235,.08);--amd:rgba(37,99,235,.2);
  --sky:#0ea5e9;--indigo:#4f46e5;--green:#16a34a;--red:#dc2626;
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
.reveal{opacity:0;transform:translateY(28px);transition:opacity .65s ease,transform .65s ease;}
.reveal.visible{opacity:1;transform:none;}
.d1{transition-delay:.1s;}.d2{transition-delay:.2s;}

/* ── PAGE HERO ── */
.page-hero{position:relative;z-index:1;padding:8rem 5% 4.5rem;margin-top:70px;background:linear-gradient(135deg,#fff 0%,var(--bg2) 100%);border-bottom:1px solid var(--border);}
.breadcrumb{font-size:.76rem;color:var(--muted2);margin-bottom:.75rem;}
.breadcrumb a{color:var(--accent);text-decoration:none;}
.breadcrumb a:hover{text-decoration:underline;}
.page-hero h1{font-family:var(--head);font-size:clamp(2.4rem,4.5vw,3.8rem);font-weight:900;letter-spacing:-.04em;line-height:1.05;margin-bottom:1rem;color:var(--text);}
.page-hero h1 span{background:linear-gradient(135deg,var(--accent),var(--sky));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
.page-hero p{color:var(--muted);max-width:560px;font-size:1.05rem;}

/* ── CONTACT GRID ── */
.contact-grid{display:grid;grid-template-columns:1fr 1.45fr;gap:5rem;align-items:start;}
.contact-grid .col-info{order:1;}
.contact-grid .col-form{order:2;}

/* Info side */
.ci{display:flex;gap:1rem;align-items:flex-start;margin-bottom:1.75rem;}
.ci-icon{width:48px;height:48px;background:var(--alo);border:1.5px solid var(--amd);border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;margin-top:.1rem;}
.ci-body h4{font-family:var(--head);font-size:.9rem;font-weight:700;margin-bottom:.25rem;color:var(--text);}
.ci-body a,.ci-body p{color:var(--muted);font-size:.9rem;text-decoration:none;line-height:1.6;}
.ci-body a:hover{color:var(--accent);}

.social-row{display:flex;gap:.6rem;flex-wrap:wrap;margin-top:2rem;}
.soc-btn{border:1.5px solid var(--border2);border-radius:9px;padding:.5rem .95rem;color:var(--muted);text-decoration:none;font-size:.8rem;font-weight:600;transition:border-color .2s,color .2s,background .2s;}
.soc-btn:hover{border-color:var(--accent);color:var(--accent);background:var(--alo);}

.avail-box{background:#fff;border:1.5px solid var(--border);border-radius:14px;padding:1.25rem 1.5rem;margin-top:2rem;display:flex;align-items:center;gap:.85rem;box-shadow:0 2px 16px rgba(37,99,235,.06);}
.avail-dot{width:9px;height:9px;border-radius:50%;background:var(--green);flex-shrink:0;animation:blink 2s infinite;}
.avail-box p{font-size:.84rem;color:var(--muted);line-height:1.55;}
.avail-box p strong{color:var(--text);font-weight:600;}

/* Form card */
.form-card{background:#fff;border:1.5px solid var(--border);border-radius:24px;padding:2.75rem;box-shadow:0 8px 48px rgba(37,99,235,.09);}
.form-card h3{font-family:var(--head);font-size:1.25rem;font-weight:800;margin-bottom:.35rem;color:var(--text);}
.form-card .form-sub{color:var(--muted);font-size:.86rem;margin-bottom:2rem;}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
.fg{display:flex;flex-direction:column;gap:.4rem;margin-bottom:1rem;}
.fg label{font-size:.78rem;font-weight:600;color:var(--muted);letter-spacing:.02em;text-transform:uppercase;}
.fg input,.fg textarea,.fg select{background:var(--bg);border:1.5px solid var(--border2);border-radius:10px;color:var(--text);font-family:var(--body);font-size:.9rem;padding:.8rem 1rem;outline:none;transition:border-color .2s,box-shadow .2s;resize:vertical;appearance:none;-webkit-appearance:none;}
.fg input::placeholder,.fg textarea::placeholder{color:var(--muted2);}
.fg input:focus,.fg textarea:focus,.fg select:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(37,99,235,.1);background:#fff;}
.fg textarea{min-height:128px;}
.req{color:var(--accent);}
.submit-btn{width:100%;background:var(--accent);color:#fff;border:none;border-radius:12px;padding:1.05rem;font-weight:700;font-size:.95rem;cursor:pointer;font-family:var(--body);transition:background .2s,transform .2s,box-shadow .2s;margin-top:.5rem;letter-spacing:.02em;box-shadow:0 4px 18px rgba(37,99,235,.3);}
.submit-btn:hover{background:var(--indigo);transform:translateY(-2px);box-shadow:0 8px 28px rgba(37,99,235,.4);}
.submit-btn:active{transform:translateY(0);}

/* Alerts */
.alert{border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;font-size:.88rem;line-height:1.6;}
.alert-success{background:rgba(22,163,74,.08);border:1.5px solid rgba(22,163,74,.25);color:#166534;}
.alert-error{background:rgba(220,38,38,.08);border:1.5px solid rgba(220,38,38,.25);color:#991b1b;}
.alert ul{margin-left:1.2rem;margin-top:.4rem;}

/* Success state */
.success-card{background:#fff;border:1.5px solid rgba(22,163,74,.3);border-radius:24px;padding:3.5rem;text-align:center;box-shadow:0 8px 40px rgba(22,163,74,.08);}
.success-icon{font-size:3.5rem;margin-bottom:1rem;}
.success-card h3{font-family:var(--head);font-size:1.6rem;font-weight:800;margin-bottom:.75rem;color:var(--text);}
.success-card p{color:var(--muted);margin-bottom:2rem;line-height:1.7;}
.btn-g{display:inline-flex;align-items:center;gap:.5rem;font-weight:700;font-size:.95rem;border-radius:10px;text-decoration:none;transition:all .22s;border:2px solid var(--border2);color:var(--accent);padding:.85rem 2rem;background:#fff;}
.btn-g:hover{border-color:var(--accent);background:var(--alo);}

/* FAQ */
#faq{background:#fff;}
.faq-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-top:2.5rem;}
.faq-item{background:var(--bg);border:1.5px solid var(--border);border-radius:16px;padding:1.75rem;transition:border-color .25s,transform .25s,box-shadow .25s;}
.faq-item:hover{border-color:var(--border2);transform:translateY(-3px);box-shadow:0 8px 28px rgba(37,99,235,.08);}
.faq-item h4{font-family:var(--head);font-size:.98rem;font-weight:700;margin-bottom:.5rem;color:var(--text);}
.faq-item p{color:var(--muted);font-size:.86rem;line-height:1.65;}

/* CTA Section */
#cta-sec{background:linear-gradient(135deg,var(--accent) 0%,var(--indigo) 100%);color:#fff;}
#cta-sec h2{color:#fff;font-size:clamp(2rem,4vw,3rem);}
.cta-in{text-align:center;padding:6rem 0;}
.cta-in p{color:rgba(255,255,255,.8);max-width:480px;margin:0 auto 2.5rem;font-size:1.05rem;}
.cta-actions{display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;}
.btn-white{background:#fff;color:var(--accent);padding:.9rem 2.2rem;border-radius:10px;font-weight:700;font-size:.95rem;text-decoration:none;transition:all .2s;}
.btn-white:hover{background:var(--bg);transform:translateY(-2px);}

/* Footer */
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
  .contact-grid{grid-template-columns:1fr;gap:2.5rem;}
  .contact-grid .col-info{order:2;}
  .contact-grid .col-form{order:1;}
  footer .ft{grid-template-columns:1fr 1fr;gap:2rem;}
}
@media(max-width:768px){
  .nav-links,.nav-cta{display:none;}
  .hamburger{display:flex;}
  .sp{padding:4rem 0;}
  .row2{grid-template-columns:1fr;}
  .faq-grid{grid-template-columns:1fr;}
  footer .ft{grid-template-columns:1fr;gap:2rem;}
  .cta-actions{flex-direction:column;align-items:center;}
  .btn-white{width:100%;text-align:center;}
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
    <li><a href="<?=$p['contact']?>" class="active">Contact</a></li>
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
  <a href="<?=$p['contact']?>" class="active">Contact</a>
  <a href="<?=$p['contact']?>" class="mob-cta" style="font-weight:700;margin-top:.5rem;">Book a Call →</a>
</div>

<!-- PAGE HERO -->
<div class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?=$p['home']?>">Home</a> / Contact</div>
    <div class="stag">Get in touch</div>
    <h1>Let's Build <span>Something</span><br>Together.</h1>
    <p>Book a free 30-minute discovery call or send us your project details. We respond within one business day.</p>
  </div>
</div>

<!-- CONTACT SECTION -->
<section class="sp">
<div class="container">
  <div class="contact-grid">

    <!-- Form column (first in HTML = shows first on mobile) -->
    <div class="col-form reveal d1">
      <?php if ($sent): ?>
      <div class="success-card">
        <div class="success-icon">🎉</div>
        <h3>Message Received!</h3>
        <p>Thanks for reaching out. We'll review your enquiry and get back to you within one business day. For urgent matters, WhatsApp is the fastest way to reach us.</p>
        <a href="<?=$p['home']?>" class="btn-g">← Back to Home</a>
      </div>
      <?php else: ?>

      <div class="form-card">
        <h3>Send a Project Enquiry</h3>
        <p class="form-sub">Fill in the details below and we'll come back to you with a clear next step.</p>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
          <strong>Please fix the following:</strong>
          <ul>
            <?php foreach ($errors as $e): ?>
              <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?=$p['contact']?>" novalidate id="contact-form">

          <!-- CSRF token -->
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>"/>

          <!-- Honeypot — hidden from real users, bots fill it in -->
          <div style="display:none;visibility:hidden;position:absolute;left:-9999px;" aria-hidden="true">
            <input type="text" name="website" tabindex="-1" autocomplete="off" value=""/>
          </div>

          <!-- reCAPTCHA v3 token (populated by JS before submit) -->
          <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response"/>
          <div class="row2">
            <div class="fg">
              <label for="name">Full Name <span class="req">*</span></label>
              <input type="text" id="name" name="name" placeholder="Your Name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required/>
            </div>
            <div class="fg">
              <label for="email">Email Address <span class="req">*</span></label>
              <input type="email" id="email" name="email" placeholder="you@company.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required/>
            </div>
          </div>

          <div class="row2">
            <div class="fg">
              <label for="phone">Phone / WhatsApp</label>
              <input type="tel" id="phone" name="phone" placeholder="+44 7700 900000" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"/>
            </div>
            <div class="fg">
              <label for="service">Service Interested In</label>
              <select id="service" name="service">
                <option value="" disabled <?= empty($_POST['service']) ? 'selected' : '' ?>>Select a service…</option>
                <option value="AI Web App" <?= ($_POST['service'] ?? '') === 'AI Web App' ? 'selected' : '' ?>>AI Web Application</option>
                <option value="AI Automation" <?= ($_POST['service'] ?? '') === 'AI Automation' ? 'selected' : '' ?>>AI Automation &amp; Software</option>
                <option value="Mobile App" <?= ($_POST['service'] ?? '') === 'Mobile App' ? 'selected' : '' ?>>Mobile App</option>
                <option value="AI Chatbot" <?= ($_POST['service'] ?? '') === 'AI Chatbot' ? 'selected' : '' ?>>AI Chatbot / Assistant</option>
                <option value="Consultation" <?= ($_POST['service'] ?? '') === 'Consultation' ? 'selected' : '' ?>>AI Consultation</option>
                <option value="Web CMS" <?= ($_POST['service'] ?? '') === 'Web CMS' ? 'selected' : '' ?>>Web &amp; CMS</option>
                <option value="Other" <?= ($_POST['service'] ?? '') === 'Other' ? 'selected' : '' ?>>Other / Not Sure</option>
              </select>
            </div>
          </div>

          <div class="fg">
            <label for="budget">Approximate Budget</label>
            <select id="budget" name="budget">
              <option value="" disabled <?= empty($_POST['budget']) ? 'selected' : '' ?>>Select a range…</option>
              <option value="Under £1,000" <?= ($_POST['budget'] ?? '') === 'Under £1,000' ? 'selected' : '' ?>>Under £1,000</option>
              <option value="£1,200 – £3,500" <?= ($_POST['budget'] ?? '') === '£1,200 – £3,500' ? 'selected' : '' ?>>£1,200 – £3,500</option>
              <option value="£3,500 – £7,500" <?= ($_POST['budget'] ?? '') === '£3,500 – £7,500' ? 'selected' : '' ?>>£3,500 – £7,500</option>
              <option value="£7,500+" <?= ($_POST['budget'] ?? '') === '£7,500+' ? 'selected' : '' ?>>£7,500+</option>
              <option value="Not sure yet" <?= ($_POST['budget'] ?? '') === 'Not sure yet' ? 'selected' : '' ?>>Not sure yet</option>
            </select>
          </div>

          <div class="fg">
            <label for="message">Tell Us About Your Project <span class="req">*</span></label>
            <textarea id="message" name="message" placeholder="Describe what you're building, the problem you're solving, and any relevant timeline or technical details…" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
          </div>

          <button type="submit" class="submit-btn">Send Enquiry →</button>

          <p style="text-align:center;font-size:.76rem;color:var(--muted2);margin-top:1.25rem;">
            Or reach us directly on <a href="https://api.whatsapp.com/send?phone=+447947272799" target="_blank" style="color:var(--accent);text-decoration:none;font-weight:600;">WhatsApp</a> for a faster response.
          </p>
        </form>
      </div>
      <?php endif; ?>
    </div>

    <!-- Info column (second in HTML = shows second on mobile, first on desktop via order) -->
    <div class="col-info reveal">
      <div class="stag">Reach us</div>
      <h2>We'd Love to Hear<br>About Your Project</h2>

      <div class="ci">
        <div class="ci-icon">✉️</div>
        <div class="ci-body">
          <h4>Email</h4>
          <a href="mailto:hello@rackseventech.co.uk">hello@rackseventech.co.uk</a>
        </div>
      </div>
      <div class="ci">
        <div class="ci-icon">📞</div>
        <div class="ci-body">
          <h4>Phone</h4>
          <a href="tel:+447947272799">+44 7947 272 799</a>
        </div>
      </div>
      <div class="ci">
        <div class="ci-icon">💬</div>
        <div class="ci-body">
          <h4>WhatsApp</h4>
          <a href="https://api.whatsapp.com/send?phone=+447947272799" target="_blank">Message us on WhatsApp</a>
        </div>
      </div>
      <div class="ci">
        <div class="ci-icon">📍</div>
        <div class="ci-body">
          <h4>Location</h4>
          <p>London, United Kingdom<br>Registered in England &amp; Wales</p>
        </div>
      </div>
      <div class="ci">
        <div class="ci-icon">🕐</div>
        <div class="ci-body">
          <h4>Hours</h4>
          <p>GMT/BST · Monday – Friday</p>
        </div>
      </div>

      <div class="social-row">
        <a href="https://www.linkedin.com/company/racksevenonline/" class="soc-btn" target="_blank">LinkedIn</a>
        <a href="https://twitter.com/rack_seven" class="soc-btn" target="_blank">Twitter / X</a>
        <a href="https://www.facebook.com/racksevenonline/" class="soc-btn" target="_blank">Facebook</a>
        <a href="https://www.instagram.com/rack_seven_technology/" class="soc-btn" target="_blank">Instagram</a>
      </div>

      <div class="avail-box">
        <span class="avail-dot"></span>
        <p><strong>Currently accepting new projects.</strong> Typical response within 12–24 hours. Discovery calls available Mon–Fri.</p>
      </div>
    </div>

  </div>
</div>
</section>

<!-- FAQ -->
<section id="faq" class="sp" style="padding-top:0;">
<div class="container">
  <div class="stag reveal">FAQ</div>
  <h2 class="reveal">Common Questions</h2>
  <div class="faq-grid">
    <div class="faq-item reveal"><h4>How quickly can you start?</h4><p>Most projects start within 1–2 weeks of the discovery call. For urgent projects, rush delivery is available at a 30% surcharge.</p></div>
    <div class="faq-item reveal d1"><h4>Do you work with clients outside the UK?</h4><p>Yes — we work with clients across Europe, the USA, Australia, and beyond. We work fully remote and async, with calls scheduled across timezones.</p></div>
    <div class="faq-item reveal"><h4>What's included in the discovery call?</h4><p>A free 30-minute video call where we understand your project, ask the right questions, and give you a clear scope and timeline — no strings attached.</p></div>
    <div class="faq-item reveal d1"><h4>Do you sign NDAs?</h4><p>Absolutely. We sign NDAs before any project discussion if requested. Your ideas and business details are fully confidential.</p></div>
    <div class="faq-item reveal"><h4>Who owns the code after delivery?</h4><p>You own 100% of the code, assets, and IP upon final payment. We hand over everything — source code, credentials, documentation, the works.</p></div>
    <div class="faq-item reveal d1"><h4>Can you maintain the project after launch?</h4><p>Yes — we offer monthly maintenance retainers starting at £500/month. Most clients move to a retainer to keep their AI models updated and features growing.</p></div>
  </div>
</div>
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
        <a href="https://api.whatsapp.com/send?phone=+447947272799" class="sl" target="_blank">wa</a>
      </div>
    </div>
    <div class="fc"><h4>Services</h4><a href="<?=$p['services']?>">AI Web Apps</a><a href="<?=$p['services']?>">Automation</a><a href="<?=$p['services']?>">Mobile Apps</a><a href="<?=$p['services']?>">Consultation</a><a href="<?=$p['services']?>">Chatbots</a></div>
    <div class="fc"><h4>Company</h4><a href="<?=$p['about']?>">About</a><a href="<?=$p['portfolio']?>">Portfolio</a><a href="<?=$p['pricing']?>">Pricing</a><a href="<?=$p['contact']?>">Contact</a></div>
    <div class="fc"><h4>Contact</h4><a href="mailto:hello@rackseventech.co.uk">hello@rackseventech.co.uk</a><a href="tel:+447947272799">+44 7947 272 799</a><a href="https://api.whatsapp.com/send?phone=+447947272799" target="_blank">WhatsApp</a><a href="<?=$p['contact']?>">Book a call</a></div>
  </div>
  <div class="fb-bot">
    <p>© 2018–2025 RackSeven Technology™. All rights reserved.</p>
    <div style="display:flex;gap:1.5rem"><a href="<?=$p['privacy']?>">Privacy Policy</a><a href="<?=$p['terms']?>">Terms of Service</a></div>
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

/* ── RECAPTCHA v3 ── */
const contactForm=document.getElementById('contact-form');
if(contactForm){
  contactForm.addEventListener('submit',function(e){
    e.preventDefault();
    grecaptcha.ready(function(){
      grecaptcha.execute('<?php echo htmlspecialchars($recaptcha_site_key); ?>',{action:'contact'}).then(function(token){
        document.getElementById('g-recaptcha-response').value=token;
        contactForm.submit();
      });
    });
  });
}
</script>
</body>
</html>
