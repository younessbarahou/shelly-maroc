<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0b6fb8">
  <meta name="description" content="Make your home smarter with Nexa connected switches, sensors and automation devices.">
  <title>Nexa — Smart Home, Made Simple</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap');
:root{--blue:#0878c9;--blue2:#39a9ed;--navy:#0d1b27;--ink:#14202b;--muted:#687887;--pale:#eff7fc;--line:#e6edf2;--white:#fff;--radius:18px;--nav-text:#17191D}
*{box-sizing:border-box}html{scroll-behavior:smooth;scroll-padding-top:140px}body{margin:0;color:var(--ink);font-family:"DM Sans",sans-serif;background:#fff;overflow-x:hidden}a{color:inherit;text-decoration:none}button,input{font:inherit}

/* ---------- Shelly-style header ---------- */
.shelly-header{position:absolute;top:0;left:0;right:0;z-index:100;font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif}
.utility-bar{height:45px;width:100%;padding:0 max(2vw,16px);display:flex;align-items:center;justify-content:flex-end;background:linear-gradient(90deg,#479BD2 0%,#07509B 100%);color:#fff;font-size:16px}
.utility-actions{display:flex;align-items:center;gap:28px}
.utility-dropdown{position:relative}
.utility-trigger{display:inline-flex;align-items:center;gap:8px;border:0;padding:0;background:transparent;color:#fff;font:500 16px/1 Inter,sans-serif;cursor:pointer;transition:opacity .2s}
.utility-trigger:hover{opacity:.88}
.utility-trigger .chevron{width:15px;height:15px;flex:0 0 auto}
.flag-ma{width:22px;height:15px;border-radius:2px;flex:0 0 auto;box-shadow:0 0 0 1px rgba(255,255,255,.18)}
.utility-menu{position:absolute;top:calc(100% + 10px);right:0;min-width:170px;padding:8px;background:#fff;color:var(--nav-text);border-radius:10px;box-shadow:0 14px 34px rgba(10,34,58,.16);display:flex;flex-direction:column;gap:2px}
.utility-menu[hidden]{display:none}
.utility-menu button{border:0;background:transparent;text-align:left;padding:10px 12px;border-radius:7px;font:500 15px Inter,sans-serif;color:var(--nav-text);cursor:pointer;transition:background .18s,color .18s}
.utility-menu button:hover{background:#f0f6fb;color:#07509B}

.main-nav-bar{position:relative;width:96%;max-width:1840px;height:72px;margin:14px auto 0;background:#fff;border-radius:15px;box-shadow:0 10px 30px rgba(9,33,56,.08);color:var(--nav-text)}
.main-nav-inner{height:100%;padding:0 24px;display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:20px}
.nav-toggle{display:none;width:42px;height:42px;border:0;border-radius:10px;background:transparent;color:var(--nav-text);padding:9px;cursor:pointer;transition:background .2s}
.nav-toggle:hover{background:#f3f6f8}
.nav-toggle svg{display:block;width:100%;height:100%}
.nav-links{display:flex;align-items:center;gap:28px;min-width:0}
.nav-left{justify-content:flex-start}
.nav-right{justify-content:flex-end}
.nav-links a{font:500 16px/1.2 Inter,sans-serif;color:var(--nav-text);white-space:nowrap;transition:color .2s}
.nav-links a:hover{color:#07509B}
.nav-logo{display:inline-flex;align-items:center;justify-content:center;justify-self:center;text-decoration:none;width:105px}
.nav-logo img{display:block;width:105px;height:auto}
.nav-right-wrap{display:flex;align-items:center;justify-content:flex-end;gap:22px;min-width:0}
.nav-icons{display:flex;align-items:center;gap:12px;flex:0 0 auto}
.icon-pill{width:42px;height:42px;border:0;border-radius:999px;background:#f1f3f5;color:var(--nav-text);display:grid;place-items:center;padding:10px;cursor:pointer;transition:background .2s,color .2s}
.icon-pill:hover{background:#e6ebef;color:#07509B}
.icon-plain{width:34px;height:34px;border:0;background:transparent;color:var(--nav-text);display:grid;place-items:center;padding:4px;cursor:pointer;transition:color .2s,transform .2s}
.icon-plain:hover{color:#07509B}
.icon-pill svg,.icon-plain svg{display:block;width:100%;height:100%}
.mobile-drawer{display:none}
/* ---------- Hero slider ---------- */
.hero{min-height:680px;background:#06324f;color:#fff;position:relative;overflow:hidden;isolation:isolate}
.hero-track{display:flex;height:100%;transition:transform .85s cubic-bezier(.72,0,.18,1);will-change:transform;touch-action:pan-y}
.hero-slide{flex:0 0 100%;min-height:680px;position:relative;display:flex;align-items:center;padding:175px max(8vw,28px) 100px;background-image:linear-gradient(90deg,rgba(3,26,43,.92) 0%,rgba(3,26,43,.72) 38%,rgba(3,26,43,.24) 70%,rgba(3,26,43,.05) 100%),var(--slide-bg);background-size:cover;background-position:center;background-repeat:no-repeat}
.hero-slide:after{content:"";position:absolute;inset:0;background:linear-gradient(0deg,rgba(2,20,34,.5),transparent 45%);pointer-events:none}
.hero-copy{position:relative;z-index:2;width:48%;max-width:560px;text-shadow:0 2px 24px rgba(2,20,34,.35);opacity:0;transform:translateY(14px);transition:opacity .6s ease .12s,transform .6s ease .12s}
.hero-slide.is-active .hero-copy{opacity:1;transform:none}
.eyebrow{text-transform:uppercase;letter-spacing:.17em;font-size:9px;font-weight:700;color:#1388d0;margin:0 0 17px}
.eyebrow.light{color:#b8e4ff}
.hero h1{font:700 clamp(38px,5vw,66px)/1.08 Manrope,sans-serif;letter-spacing:-2.8px;margin:0 0 20px}
.hero h1 em{font-style:normal;color:#a7ddff}
.hero-description{font-size:14px;line-height:1.8;color:#e0f3ff;max-width:390px}
.hero-buttons{display:flex;align-items:center;gap:27px;margin-top:29px}
.button{display:inline-flex;align-items:center;gap:22px;padding:15px 20px;border-radius:5px;font-size:11px;font-weight:700;transition:.2s}
.button:hover,.nav-cta:hover{transform:translateY(-2px)}
.button-white{background:#fff;color:#0965a5}
.button-blue{background:#0878c9;color:#fff}
.text-link{font-size:11px;font-weight:700;color:#0878c9}
.text-link span{margin-left:7px}
.light-link{color:#fff}
.hero-bottom{position:absolute;z-index:3;bottom:25px;left:8%;right:8%;display:flex;align-items:center;gap:15px;color:#d7efff;font-size:8px;letter-spacing:1px}
.hero-count{white-space:nowrap}
.hero-count b{font:700 12px Manrope;color:#fff}
.hero-progress{width:90px;height:2px;background:#ffffff55;border-radius:2px;overflow:hidden}
.hero-progress i{display:block;width:33.333%;height:2px;background:#fff;transition:width .6s cubic-bezier(.72,0,.18,1)}
.hero-tagline{white-space:nowrap}
.hero-controls{margin-left:auto;display:flex;align-items:center;gap:12px}
.hero-arrow{width:34px;height:34px;border-radius:50%;border:1px solid #ffffff66;background:#0b3552aa;color:#fff;display:grid;place-items:center;font-size:13px;cursor:pointer;backdrop-filter:blur(8px);transition:background .2s,color .2s,transform .2s}
.hero-arrow:hover{background:#fff;color:#07558d;transform:translateY(-1px)}
.hero-arrow:focus-visible,.hero-dot:focus-visible{outline:2px solid #fff;outline-offset:3px}
.hero-dots{display:flex;align-items:center;gap:7px}
.hero-dot{width:7px;height:7px;padding:0;border:0;border-radius:50%;background:#ffffff66;cursor:pointer;transition:width .25s,background .25s,border-radius .25s}
.hero-dot:hover{background:#ffffffcc}
.hero-dot.is-active{width:22px;border-radius:6px;background:#fff}
@media(prefers-reduced-motion:reduce){.hero-track,.hero-copy,.hero-progress i{transition:none}.hero-copy{opacity:1;transform:none}}
.stats-strip{padding:25px 8%;display:grid;grid-template-columns:repeat(4,1fr) 1.4fr;gap:20px;align-items:center;background:#f2f8fc}.stats-strip>div{border-right:1px solid #dbe7ef}.stats-strip strong{display:block;font:800 27px Manrope;color:#0878c9}.stats-strip strong span{font-size:15px}.stats-strip small{font-size:9px;color:#71808c}.stats-link{background:#0878c9;color:white;border-radius:5px;padding:18px;font-size:10px;font-weight:700;display:flex;justify-content:space-between;gap:10px}
.section{padding:90px 8%}.section-heading{display:flex;justify-content:space-between;align-items:end;margin-bottom:30px}.section-heading h2,.living-copy h2,.app-copy h2,.compat-copy h2,.steps-heading h2{font:700 clamp(30px,3.5vw,43px)/1.15 Manrope;letter-spacing:-1.7px;margin:0}.section-heading h2 span,.living-copy h2 span,.app-copy h2 span,.compat-copy h2 span,.steps-heading h2 span{color:#168bd2}.product-tabs{display:flex;gap:8px;margin-bottom:22px;flex-wrap:wrap}.tab{border:1px solid #e1eaf0;background:#fff;border-radius:30px;padding:9px 15px;font-size:10px;color:#62717c;cursor:pointer}.tab.active,.tab:hover{background:#eaf6fd;color:#0878c9;border-color:#b7e0f7}.product-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:15px}.product-card{border:1px solid #e8eef2;border-radius:9px;padding:10px;transition:.25s}.product-card:hover{transform:translateY(-5px);box-shadow:0 14px 35px #12334c12}.product-visual{height:175px;border-radius:6px;background:#f3f7f9;display:grid;place-items:center;position:relative;overflow:hidden}.product-tag{position:absolute;top:10px;left:10px;background:#dff3ff;color:#0878c9;border-radius:3px;padding:4px 6px;font-size:7px;font-weight:700}.product-type{font-size:7px;letter-spacing:1px;color:#84929d;margin:14px 0 6px}.product-card h3{font:700 13px Manrope;margin:0 0 5px}.product-desc{font-size:9px;color:#7b8994;margin:0 0 15px}.product-bottom{border-top:1px solid #edf1f4;padding-top:10px;display:flex;justify-content:space-between;align-items:center;font-size:8px;color:#7b8994}.product-bottom b{color:#192b38}.product-bottom a{width:24px;height:24px;border-radius:50%;background:#eaf6fd;color:#0878c9;display:grid;place-items:center;font-size:13px}.camera-body{width:91px;height:91px;border-radius:50%;background:linear-gradient(145deg,#343c43,#090e13);box-shadow:12px 18px 25px #152d3c33;position:relative}.camera-lens{position:absolute;left:28px;top:25px;width:36px;height:36px;border-radius:50%;background:radial-gradient(circle at 40% 35%,#6c8b9e 0 9%,#1a2935 18%,#05090e 65%);border:5px solid #222d35}.camera-dot{position:absolute;right:17px;top:17px;width:6px;height:6px;background:#50b7e8;border-radius:50%}.sensor-body{width:120px;height:48px;border-radius:25px;background:linear-gradient(#fff,#dfe7eb);box-shadow:0 14px 20px #324f5b22;position:relative}.sensor-light{position:absolute;left:17px;top:20px;width:5px;height:5px;border-radius:50%;background:#74bce3}.sensor-grille{position:absolute;right:15px;top:12px;width:32px;height:24px;border-left:1px solid #d3dce1;border-right:1px solid #d3dce1}.relay-body{width:100px;height:105px;background:linear-gradient(145deg,#363f48,#101820);border-radius:10px;box-shadow:9px 15px 20px #20394b33;padding:12px}.relay-screen{height:34px;background:#152b3a;color:#70d2ff;border-radius:4px;font:700 9px Manrope;display:grid;place-items:center}.relay-buttons{display:flex;gap:10px;margin:17px 8px}.relay-buttons i{width:22px;height:22px;border-radius:50%;background:#d6e1e6;border:3px solid #8b9aa4}.wall-switch{width:90px;height:130px;border-radius:10px;background:linear-gradient(135deg,#fff,#dfe6ea);box-shadow:8px 12px 20px #20394b22;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px}.wall-switch span{width:52px;height:43px;border-radius:5px;background:linear-gradient(135deg,#fff,#edf2f4);border:1px solid #dce5e9;box-shadow:inset 0 1px 3px #b9c6ce}.bulb-shape{width:70px;height:70px;border-radius:50% 50% 44% 44%;background:radial-gradient(circle at 35% 25%,#fff 0 5%,#e5f5ff 30%,#a7d9f4 75%);box-shadow:0 0 45px #9cdcff88;position:relative}.bulb-shape:after{content:"";position:absolute;bottom:-19px;left:23px;width:24px;height:24px;background:repeating-linear-gradient(0deg,#c6d4dd 0 3px,#eef3f6 3px 6px);border-radius:0 0 5px 5px}
.living-section{padding:75px 8%;display:grid;grid-template-columns:.8fr 1.2fr;gap:7%;align-items:center;background:#f6fafc}.living-copy p:not(.eyebrow){font-size:13px;line-height:1.8;color:#6b7b87;max-width:390px;margin:22px 0 27px}.living-photo{height:330px;border-radius:12px;overflow:hidden;position:relative;background:linear-gradient(120deg,#152b33aa,#0a2832aa),url('https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1400&q=85') center/cover}.photo-overlay{position:absolute;inset:0;background:linear-gradient(90deg,#0b202d99,transparent)}.photo-text{position:absolute;left:8%;top:30%;color:#fff}.photo-text span{font-size:8px;letter-spacing:2px;color:#aee0ff}.photo-text h3{font:700 35px/1.1 Manrope;margin:12px 0}.photo-pill{position:absolute;bottom:20px;right:20px;padding:11px 14px;border-radius:30px;background:#ffffffdc;color:#18384b;font-size:9px;font-weight:700}
.app-section{padding:100px 8%;display:grid;grid-template-columns:1.15fr .85fr;gap:8%;align-items:center}.app-mockup{height:330px;position:relative;display:flex;align-items:center;justify-content:center}.laptop{width:82%;position:relative}.laptop-screen{height:245px;background:#172b3b;border:8px solid #263845;border-bottom-width:13px;border-radius:13px 13px 4px 4px;display:flex;padding:14px;color:white;box-shadow:0 15px 30px #18384a22}.laptop-base{height:12px;width:108%;margin-left:-4%;background:linear-gradient(#dce4e9,#aebbc4);border-radius:0 0 13px 13px;clip-path:polygon(0 0,100% 0,96% 100%,4% 100%)}.dash-sidebar{width:40px;border-right:1px solid #ffffff1c;display:flex;flex-direction:column;gap:18px;padding:5px}.dash-sidebar b{color:#68c8ff;font:700 20px Manrope}.dash-sidebar i{width:15px;height:5px;background:#5e8298;border-radius:5px}.dash-content{padding:6px 15px;flex:1}.dash-content small{font-size:6px;color:#7ca8c2;letter-spacing:1px}.dash-content h4{font:600 14px Manrope;margin:9px 0}.dash-cards{display:flex;gap:9px}.dash-cards i{height:48px;flex:1;border-radius:6px;background:linear-gradient(135deg,#284e66,#1c394c)}.dash-chart{height:80px;margin-top:12px;background:#1b3749;border-radius:7px;display:flex;align-items:end;gap:12px;padding:10px}.dash-chart span{width:10%;background:#46b3ed;border-radius:4px 4px 0 0;height:35%}.dash-chart span:nth-child(2){height:65%}.dash-chart span:nth-child(3){height:48%}.dash-chart span:nth-child(4){height:80%}.dash-chart span:nth-child(5){height:58%}.dash-chart span:nth-child(6){height:90%}.dash-chart span:nth-child(7){height:72%}.app-phone{position:absolute;right:2%;bottom:0;width:105px;height:210px;border:5px solid #172b38;background:#f5f9fb;border-radius:20px;padding:24px 9px 9px;box-shadow:0 12px 25px #19394c33;font-size:10px}.app-phone-top{position:absolute;top:6px;left:33px;width:30px;height:6px;background:#172b38;border-radius:5px}.app-phone b{font:700 11px Manrope}.app-room{height:37px;background:#dcecf5;border-radius:6px;margin-top:10px}.app-copy>p:not(.eyebrow){font-size:12px;line-height:1.8;color:#71808a;margin:20px 0}.check-list{list-style:none;padding:0;margin:0 0 24px}.check-list li{font-size:10px;margin:12px 0;color:#41515d}.check-list li:before{content:"✓";color:#0b8fd5;font-weight:700;margin-right:10px}.store-links{display:flex;gap:9px;margin-top:18px}.store-links span{border:1px solid #e0e8ed;border-radius:5px;padding:7px 10px;font-size:7px;color:#73818b}.store-links b{color:#253746;margin-left:3px}
.benefits{background:#eaf5fc;padding:35px 8%;display:grid;grid-template-columns:repeat(4,1fr);gap:30px}.benefits>div{border-right:1px solid #d4e6f1;padding-right:20px}.benefits>div:last-child{border:0}.benefit-icon{font-size:23px;color:#138bd1}.benefits h3{font:700 12px Manrope;margin:12px 0 7px}.benefits p{font-size:9px;line-height:1.7;color:#71818d;margin:0;max-width:210px}
.solutions-section{background:#0c1b26;color:#fff;padding:85px 8%}.inverse{align-items:end}.inverse h2{color:#fff}.inverse h2 span{color:#65c7ff}.solution-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:13px}.solution-card{height:270px;border-radius:9px;overflow:hidden;position:relative;background-size:cover;background-position:center;display:flex;align-items:end;padding:22px;isolation:isolate}.solution-card:before{content:"";position:absolute;inset:0;background:linear-gradient(0deg,#06121ddc,transparent 80%);z-index:-1;transition:.3s}.solution-card:hover:before{background:linear-gradient(0deg,#06121df0,#06121d22)}.solution-home{background-image:url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=85')}.solution-business{background-image:url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=900&q=85')}.solution-energy{background-image:url('https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=900&q=85')}.solution-card small,.news-card small{font-size:7px;letter-spacing:1.4px;color:#b8e3ff}.solution-card h3{font:700 22px/1.15 Manrope;margin:9px 0 0}.round-arrow{position:absolute;right:20px;bottom:20px;border:1px solid #ffffff88;width:30px;height:30px;border-radius:50%;display:grid;place-items:center}.news-row{margin-top:75px;display:grid;grid-template-columns:1fr 1fr 1fr;gap:15px;align-items:stretch}.news-intro h2{font:700 28px/1.2 Manrope;margin:0 0 22px}.news-intro h2 span{color:#62c5ff}.news-card{min-height:175px;border-radius:8px;padding:20px;display:flex;flex-direction:column;align-items:flex-start;background:linear-gradient(120deg,#225477,#142b3c);position:relative;overflow:hidden}.news-one{background:linear-gradient(120deg,#214a68aa,#101e2cdd),url('https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=800&q=80') center/cover}.news-two{background:linear-gradient(120deg,#1a384acc,#101e2cdd),url('https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=800&q=80') center/cover}.news-card h3{font:700 18px/1.2 Manrope;margin:17px 0}.news-card a{margin-top:auto;font-size:9px;font-weight:700;color:#a7ddff}
.compat-section{padding:90px 8%;display:grid;grid-template-columns:1.1fr .9fr;gap:8%;align-items:center}.compat-image{height:310px;border-radius:10px;background:linear-gradient(90deg,#07131c44,#07131c33),url('https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=85') center/cover;position:relative;overflow:hidden}.speaker{position:absolute;left:28%;top:16%;height:215px;width:120px;border-radius:30px;background:linear-gradient(110deg,#111a21,#39434a,#10171d);box-shadow:20px 20px 35px #0007;padding:12px}.speaker-top{height:12px;border-radius:50%;background:#222}.speaker-grill{position:absolute;inset:35px 15px 15px;border-radius:20px;background:repeating-linear-gradient(0deg,#65717a 0 1px,#202a31 1px 3px)}.compat-floating{position:absolute;right:9%;bottom:14%;background:#ffffffdf;padding:16px 20px;border-radius:8px;font-size:10px;color:#5e707c}.compat-floating b{font:700 18px Manrope;color:#172c3c}.compat-copy>p:not(.eyebrow){font-size:12px;line-height:1.8;color:#71808a;margin:20px 0}.platforms{display:flex;gap:7px;flex-wrap:wrap;margin:22px 0}.platforms span{padding:8px 10px;background:#f1f7fa;border-radius:5px;font-size:8px;font-weight:700;color:#466070}
.steps-section{padding:85px 8%;background:#f4f9fc}.steps-heading{text-align:center}.steps-heading p:last-child{font-size:11px;color:#778792}.steps-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:40px}.step-card{background:#fff;border:1px solid #e6eef3;border-radius:9px;padding:22px;position:relative}.step-number{font:700 10px Manrope;color:#1591d8}.step-illustration{height:115px;margin:12px 0;display:grid;place-items:center;border-radius:7px;background:linear-gradient(135deg,#e6f5fd,#f5f9fb);font-size:55px;color:#168bd2}.step-two{background:linear-gradient(135deg,#eaf7fd,#e3eff6);color:#0878c9}.step-three{background:linear-gradient(135deg,#eaf6fc,#d9edfa);color:#168bd2}.step-card h3{font:700 15px Manrope;margin:10px 0}.step-card p{font-size:10px;color:#71808a;line-height:1.7;min-height:34px}.step-card a{font-size:9px;color:#0878c9;font-weight:700}
.final-cta{padding:75px 10%;background:linear-gradient(110deg,#07558d,#087fc2 65%,#42b0e9);color:#fff;display:flex;align-items:center;justify-content:space-between;overflow:hidden;position:relative}.final-cta h2{font:700 clamp(32px,4vw,48px)/1.1 Manrope;letter-spacing:-1.5px;margin:0}.final-cta h2 em{font-style:normal;color:#b8e5ff}.final-cta>div>p:not(.eyebrow){font-size:11px;color:#d9f0ff;margin:17px 0 24px}.cta-decoration{width:250px;height:200px;position:relative;display:grid;place-items:center}.cta-ring{width:190px;height:190px;border:1px solid #ffffff66;border-radius:50%;box-shadow:0 0 0 25px #ffffff0b,0 0 0 50px #ffffff08}.cta-house{position:absolute;font-size:90px;color:#d4efff}.cta-decoration span{position:absolute;bottom:0;right:0;font-size:8px;letter-spacing:2px;color:#c8eaff}
.site-footer{background:#0a151e;color:#dce7ed;padding:55px 8% 20px}.footer-main{display:grid;grid-template-columns:1.5fr 1fr 1fr 1.2fr 1.5fr;gap:35px;padding-bottom:45px}.brand-light{color:#fff}.footer-brand p{font-size:10px;line-height:1.8;color:#8799a6;margin:18px 0}.socials{display:flex;gap:8px}.socials a{width:26px;height:26px;border:1px solid #40505b;border-radius:50%;display:grid;place-items:center;font-size:8px}.footer-col h4,.footer-newsletter h4{font:700 11px Manrope;color:#fff;margin:5px 0 18px}.footer-col a{display:block;font-size:9px;color:#92a2ad;margin:12px 0}.footer-newsletter p{font-size:9px;color:#92a2ad;line-height:1.7}.newsletter-form{display:flex;border-bottom:1px solid #53616a;margin-top:18px}.newsletter-form input{min-width:0;flex:1;background:none;border:0;padding:10px 0;color:#fff;font-size:9px;outline:none}.newsletter-form button{background:none;border:0;color:#7bcfff;font-size:18px;cursor:pointer}.form-message{display:block;color:#8ed7ff;font-size:8px;margin-top:8px}.footer-bottom{border-top:1px solid #26343e;padding-top:18px;display:flex;justify-content:space-between;font-size:8px;color:#73838f}.footer-bottom div{display:flex;gap:22px}.footer-bottom a:hover{color:#fff}.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
@media(max-width:1280px){.nav-links{gap:18px}.nav-links a{font-size:15px}.nav-right-wrap{gap:14px}.main-nav-inner{padding:0 18px;gap:14px}}
@media(max-width:1100px){.nav-links a{font-size:14px}.nav-links{gap:14px}.product-grid{grid-template-columns:repeat(3,1fr)}.footer-main{grid-template-columns:repeat(3,1fr)}.footer-brand{grid-row:span 2}}
@media(max-width:980px){
  .utility-bar{font-size:14px;padding:0 14px}.utility-actions{gap:18px}.utility-trigger{font-size:14px}
  .main-nav-bar{height:66px;margin-top:10px;width:calc(100% - 24px);border-radius:13px}
  .main-nav-inner{grid-template-columns:auto 1fr auto;padding:0 12px;gap:10px}
  .nav-toggle{display:grid;place-items:center}
  .nav-links{display:none}
  .nav-logo{grid-column:2;justify-self:center}.nav-logo span{font-size:30px}
  .nav-right-wrap{justify-content:flex-end;gap:0}
  .mobile-hide{display:none}
  .nav-icons{gap:8px}
  .mobile-drawer{display:block;position:absolute;left:0;right:0;top:calc(100% + 10px);margin:0;background:#fff;border-radius:14px;box-shadow:0 16px 38px rgba(9,33,56,.14);padding:14px 16px 16px}
  .mobile-drawer[hidden]{display:none}
  .mobile-drawer-links{display:flex;flex-direction:column}
  .mobile-drawer-links a{padding:13px 4px;border-bottom:1px solid #eef2f5;font:500 17px Inter,sans-serif;color:var(--nav-text)}
  .mobile-drawer-links a:last-child{border-bottom:0}
  .mobile-drawer-links a:hover{color:#07509B}
  .mobile-drawer-actions{display:flex;gap:10px;margin-top:14px}
  .mobile-drawer-actions button{flex:1;display:inline-flex;align-items:center;justify-content:center;gap:8px;border:1px solid #e4eaef;background:#f8fafc;border-radius:10px;padding:10px;color:var(--nav-text);font:500 14px Inter,sans-serif;cursor:pointer}
  .mobile-drawer-actions svg{width:18px;height:18px}
  .shelly-header.menu-open .nav-toggle{background:#f3f6f8}
  .hero{min-height:640px}.hero-slide{min-height:640px;padding:155px 25px 120px}
  .hero-copy{width:100%;max-width:540px}.hero h1{font-size:43px;letter-spacing:-2px}
  .hero-description{font-size:12px;max-width:330px}.hero-buttons{flex-wrap:wrap;gap:18px}
  .hero-bottom{left:25px;right:25px;bottom:18px}.hero-tagline{display:none}.hero-progress{flex:1;max-width:120px}.hero-controls{gap:10px}
  .stats-strip{padding:22px 7%;grid-template-columns:repeat(2,1fr);gap:18px}.stats-strip>div{border:0}.stats-strip strong{font-size:24px}.stats-link{grid-column:span 2}
  .section{padding:65px 6%}.section-heading{align-items:flex-start;gap:20px;flex-direction:column}
  .section-heading h2,.living-copy h2,.app-copy h2,.compat-copy h2,.steps-heading h2{font-size:33px}
  .product-grid{grid-template-columns:repeat(2,1fr);gap:10px}.product-visual{height:145px}.product-card{padding:8px}.product-card h3{font-size:12px}
  .living-section,.app-section,.compat-section{padding:65px 6%;grid-template-columns:1fr;gap:35px}
  .living-photo{height:270px;grid-row:1}.living-copy p:not(.eyebrow){font-size:12px}
  .app-mockup{height:280px;max-width:520px;width:100%;margin:auto}.laptop-screen{height:205px}.app-phone{right:0}
  .benefits{padding:30px 6%;grid-template-columns:repeat(2,1fr);gap:25px 18px}.benefits>div:nth-child(2){border:0}
  .solutions-section{padding:65px 6%}.solution-grid{grid-template-columns:1fr 1fr}.solution-card{height:220px;padding:15px}
  .solution-card h3{font-size:18px}.solution-card:last-child{grid-column:span 2;height:180px}
  .news-row{grid-template-columns:1fr 1fr;margin-top:50px}.news-intro{grid-column:span 2}.news-card{min-height:170px;padding:15px}.news-card h3{font-size:15px}
  .compat-image{height:260px}.steps-section{padding:65px 6%}.steps-grid{grid-template-columns:1fr;gap:12px;margin-top:28px}
  .step-card{display:grid;grid-template-columns:55px 1fr;column-gap:14px;padding:16px}
  .step-number{grid-row:span 3}.step-illustration{grid-column:2;height:80px;margin:5px 0}
  .step-card h3,.step-card p,.step-card a{grid-column:2}.step-card p{min-height:0}
  .final-cta{padding:60px 7%}.cta-decoration{position:absolute;right:-80px;opacity:.35}.final-cta>div:first-child{position:relative;z-index:1}
  .footer-main{grid-template-columns:1fr 1fr;gap:28px 20px}.footer-brand{grid-column:span 2;grid-row:auto}.footer-newsletter{grid-column:span 2}
  .footer-bottom{gap:15px;flex-direction:column}.footer-bottom div{gap:18px}
}
@media(max-width:520px){.utility-bar{height:auto;min-height:45px;padding:8px 12px}.utility-actions{width:100%;justify-content:flex-end;gap:12px;flex-wrap:wrap}.utility-trigger{font-size:13px}.flag-ma{width:20px;height:13px}.main-nav-bar{margin-top:8px}.nav-logo span{font-size:27px}.icon-pill{width:38px;height:38px;padding:9px}.icon-plain{width:30px;height:30px}}
@media(max-width:420px){.hero h1{font-size:34px}.hero{min-height:620px}.hero-slide{min-height:620px;padding:170px 22px 115px}.hero-arrow{width:30px;height:30px}.product-grid{grid-template-columns:1fr 1fr}.product-visual{height:125px}.solution-grid{grid-template-columns:1fr}.solution-card,.solution-card:last-child{grid-column:auto;height:210px}.news-row{grid-template-columns:1fr}.news-intro{grid-column:auto}.news-card{min-height:150px}.final-cta h2{font-size:34px}.footer-main{grid-template-columns:1fr 1fr}.footer-brand,.footer-newsletter{grid-column:span 2}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*,*:before,*:after{transition:none!important;animation:none!important}}

.reveal{opacity:0;transform:translateY(16px);transition:opacity .55s ease,transform .55s ease}.reveal.is-visible{opacity:1;transform:translateY(0)}.product-card[hidden]{display:none}@media(prefers-reduced-motion:reduce){.reveal{opacity:1;transform:none}}
</style>
<body>
  <div class="shelly-header" id="site-navigation">
    <div class="utility-bar" aria-label="Language and region">
      <div class="utility-actions">
        <div class="utility-dropdown">
          <button class="utility-trigger" type="button" aria-haspopup="menu" aria-expanded="false" aria-controls="language-menu">
            <span>Français</span>
            <svg class="chevron" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
          <div class="utility-menu" id="language-menu" role="menu" hidden>
            <button type="button" role="menuitem">Français</button>
            <button type="button" role="menuitem">English</button>
            <button type="button" role="menuitem">العربية</button>
          </div>
        </div>
        <div class="utility-dropdown">
          <button class="utility-trigger" type="button" aria-haspopup="menu" aria-expanded="false" aria-controls="country-menu">
            <svg class="flag-ma" viewBox="0 0 900 600" aria-hidden="true" focusable="false">
              <rect width="900" height="600" fill="#c1272d"/>
              <path d="M450 173.205l72.524 223.236-189.867-137.966h234.686L377.476 396.441z" fill="none" stroke="#006233" stroke-width="42.5" stroke-linejoin="round"/>
            </svg>
            <span>Maroc (MAD)</span>
            <svg class="chevron" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
          <div class="utility-menu" id="country-menu" role="menu" hidden>
            <button type="button" role="menuitem">Maroc (MAD)</button>
            <button type="button" role="menuitem">France (EUR)</button>
            <button type="button" role="menuitem">United States (USD)</button>
          </div>
        </div>
      </div>
    </div>

    <header class="main-nav-bar">
      <div class="main-nav-inner">
        <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-drawer">
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        </button>

        <nav class="nav-links nav-left" aria-label="Primary">
          <a href="#products">Produits</a>
          <a href="#solutions">Exemples d'utilisation</a>
          <a href="#app">Shelly App</a>
          <a href="#inspiration">Shelly X</a>
        </nav>

        <a class="nav-logo" href="#" aria-label="Shelly home">
          <img src="logo.svg" alt="Shelly" width="88" height="24">
        </a>

        <div class="nav-right-wrap">
          <nav class="nav-links nav-right" aria-label="Secondary">
            <a href="#contact">Partenaires</a>
            <a href="#contact">Entreprise</a>
            <a href="#support">Aide et ressources</a>
          </nav>
          <div class="nav-icons" aria-label="Quick actions">
            <button class="icon-pill" type="button" aria-label="Search">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M16 16l4.2 4.2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
            <button class="icon-plain mobile-hide" type="button" aria-label="Account">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="3.8" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M4.5 19.2a7.6 7.6 0 0 1 15 0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
            <button class="icon-plain mobile-hide" type="button" aria-label="Wishlist">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 19s-6.7-4.35-8.6-8.2C2 8 3.6 5.6 6.2 5.3c1.9-.2 3.5.8 4.3 2 .8-1.2 2.4-2.2 4.3-2 2.6.3 4.2 2.7 2.8 5.5C18.7 14.65 12 19 12 19z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
            </button>
            <button class="icon-plain" type="button" aria-label="Cart">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="9" cy="19" r="1.5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17" cy="19" r="1.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M3 4h2l2.2 10.2a1 1 0 0 0 1 .8h8.9a1 1 0 0 0 1-.8L19.5 7H6.2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
          </div>
        </div>
      </div>

      <div class="mobile-drawer" id="mobile-drawer" hidden>
        <nav class="mobile-drawer-links" aria-label="Mobile">
          <a href="#products">Produits</a>
          <a href="#solutions">Exemples d'utilisation</a>
          <a href="#app">Shelly App</a>
          <a href="#inspiration">Shelly X</a>
          <a href="#contact">Partenaires</a>
          <a href="#contact">Entreprise</a>
          <a href="#support">Aide et ressources</a>
        </nav>
        <div class="mobile-drawer-actions">
          <button type="button" aria-label="Account">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="3.8" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M4.5 19.2a7.6 7.6 0 0 1 15 0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            <span>Compte</span>
          </button>
          <button type="button" aria-label="Wishlist">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 19s-6.7-4.35-8.6-8.2C2 8 3.6 5.6 6.2 5.3c1.9-.2 3.5.8 4.3 2 .8-1.2 2.4-2.2 4.3-2 2.6.3 4.2 2.7 2.8 5.5C18.7 14.65 12 19 12 19z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
            <span>Favoris</span>
          </button>
        </div>
      </div>
    </header>
  </div>

  <main>
    <section class="hero" aria-roledescription="carousel" aria-label="Nexa highlights">
      <!-- Hero slider: swap each slide's --slide-bg URL for your own background image -->
      <div class="hero-track">
        <article class="hero-slide is-active" style="--slide-bg:url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1800&q=85')">
          <div class="hero-copy">
            <p class="eyebrow light">A smarter way to live</p>
            <h1>Turn every switch<br>into a <em>powerful</em><br>automation trigger.</h1>
            <p class="hero-description">Simple devices. Intelligent possibilities. Make your home work around you with effortless smart automation.</p>
            <div class="hero-buttons"><a class="button button-white" href="#products">Shop devices <span>→</span></a><a class="text-link light-link" href="#solutions">Explore what’s possible <span>↗</span></a></div>
          </div>
        </article>
        <article class="hero-slide" style="--slide-bg:url('https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1800&q=85')" aria-hidden="true" inert>
          <div class="hero-copy">
            <p class="eyebrow light">Comfort, on autopilot</p>
            <h1>A home that<br>learns your <em>rhythm</em><br>every day.</h1>
            <p class="hero-description">Lighting, climate and security that adapt to your day — so every room feels just right, exactly when you need it.</p>
            <div class="hero-buttons"><a class="button button-white" href="#solutions">Discover scenes <span>→</span></a><a class="text-link light-link" href="#app">Explore the app <span>↗</span></a></div>
          </div>
        </article>
        <article class="hero-slide" style="--slide-bg:url('https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1800&q=85')" aria-hidden="true" inert>
          <div class="hero-copy">
            <p class="eyebrow light">One app. Your whole home.</p>
            <h1>Your whole home,<br>right in the<br><em>palm of your hand.</em></h1>
            <p class="hero-description">Check in from anywhere, set the mood and keep every device in sync with the Nexa app.</p>
            <div class="hero-buttons"><a class="button button-white" href="#app">Get the Nexa app <span>→</span></a><a class="text-link light-link" href="#products">Browse devices <span>↗</span></a></div>
          </div>
        </article>
      </div>
      <div class="hero-bottom">
        <span class="hero-count"><b>01</b> / 03</span>
        <div class="hero-progress"><i></i></div>
        <span class="hero-tagline">Designed for everyday life</span>
        <div class="hero-controls">
          <button class="hero-arrow" type="button" data-slide-prev aria-label="Previous slide">←</button>
          <div class="hero-dots" aria-label="Choose a slide">
            <button class="hero-dot is-active" type="button" data-slide-to="0" aria-label="Go to slide 1" aria-current="true"></button>
            <button class="hero-dot" type="button" data-slide-to="1" aria-label="Go to slide 2"></button>
            <button class="hero-dot" type="button" data-slide-to="2" aria-label="Go to slide 3"></button>
          </div>
          <button class="hero-arrow" type="button" data-slide-next aria-label="Next slide">→</button>
        </div>
      </div>
    </section>

    <section class="stats-strip" aria-label="Nexa at a glance">
      <div><strong>6.7<span>M+</span></strong><small>Connected devices</small></div>
      <div><strong>30<span>M+</span></strong><small>Automations created</small></div>
      <div><strong>100<span>+</span></strong><small>Countries reached</small></div>
      <div><strong>40<span>%</span></strong><small>Potential energy savings*</small></div>
      <a href="#solutions" class="stats-link">Discover the Nexa ecosystem <span>→</span></a>
    </section>

    <section class="section products-section" id="products">
      <div class="section-heading">
        <div><p class="eyebrow">Small devices. Big possibilities.</p><h2>Explore our <span>products</span></h2></div>
        <a class="text-link" href="#products">View all products <span>↗</span></a>
      </div>
      <div class="product-tabs" role="group" aria-label="Filter products">
        <button class="tab active" data-filter="all">All products</button>
        <button class="tab" data-filter="switches">Switches &amp; relays</button>
        <button class="tab" data-filter="sensors">Sensors</button>
        <button class="tab" data-filter="lighting">Lighting</button>
      </div>
      <div class="product-grid">
        <article class="product-card" data-category="sensors"><div class="product-visual visual-camera"><span class="product-tag">NEW</span><div class="camera-body"><div class="camera-lens"></div><div class="camera-dot"></div></div></div><p class="product-type">SECURITY · CAMERA</p><h3>Nexa Cam Indoor</h3><p class="product-desc">A clearer view of what matters.</p><div class="product-bottom"><span>From <b>$49.00</b></span><a href="#contact" aria-label="Discover Nexa Cam Indoor">↗</a></div></article>
        <article class="product-card" data-category="sensors"><div class="product-visual visual-sensor"><div class="sensor-body"><div class="sensor-light"></div><div class="sensor-grille"></div></div></div><p class="product-type">SAFETY · SENSOR</p><h3>Nexa Smoke Sense</h3><p class="product-desc">A little peace of mind, 24/7.</p><div class="product-bottom"><span>From <b>$32.00</b></span><a href="#contact" aria-label="Discover Nexa Smoke Sense">↗</a></div></article>
        <article class="product-card" data-category="switches"><div class="product-visual visual-relay"><div class="relay-body"><div class="relay-screen">NEXA</div><div class="relay-buttons"><i></i><i></i></div></div></div><p class="product-type">CONTROL · RELAY</p><h3>Nexa Dual Relay</h3><p class="product-desc">Make existing switches smarter.</p><div class="product-bottom"><span>From <b>$24.00</b></span><a href="#contact" aria-label="Discover Nexa Dual Relay">↗</a></div></article>
        <article class="product-card" data-category="switches"><div class="product-visual visual-switch"><div class="wall-switch"><span></span><span></span></div></div><p class="product-type">CONTROL · WALL SWITCH</p><h3>Nexa Touch Panel</h3><p class="product-desc">Beautiful control at your fingertips.</p><div class="product-bottom"><span>From <b>$39.00</b></span><a href="#contact" aria-label="Discover Nexa Touch Panel">↗</a></div></article>
        <article class="product-card" data-category="lighting"><div class="product-visual visual-bulb"><div class="bulb-shape"><span></span></div></div><p class="product-type">LIGHTING · BULB</p><h3>Nexa Smart Bulb</h3><p class="product-desc">Set the mood, your way.</p><div class="product-bottom"><span>From <b>$18.00</b></span><a href="#contact" aria-label="Discover Nexa Smart Bulb">↗</a></div></article>
      </div>
    </section>

    <section class="living-section">
      <div class="living-copy"><p class="eyebrow">A home that gets you</p><h2>Smart home automation<br>with <span>everyday comfort.</span></h2><p>From the first light in the morning to the last switch at night, create routines that make every moment feel a little easier.</p><a class="button button-blue" href="#solutions">Find your smart solution <span>→</span></a></div>
      <div class="living-photo"><div class="photo-overlay"></div><div class="photo-text"><span>YOUR HOME, IN HARMONY</span><h3>Comfort comes<br>naturally.</h3></div><div class="photo-pill">⌁ &nbsp; Scene · Relax</div></div>
    </section>

    <section class="app-section" id="app">
      <div class="app-mockup">
        <div class="laptop"><div class="laptop-screen"><div class="dash-sidebar"><b>n.</b><i></i><i></i><i></i><i></i></div><div class="dash-content"><small>OVERVIEW / MY HOME</small><h4>Good morning, Alex</h4><div class="dash-cards"><i></i><i></i><i></i></div><div class="dash-chart"><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div></div></div><div class="laptop-base"></div></div>
        <div class="app-phone"><div class="app-phone-top"></div><b>My home</b><div class="app-room"></div><div class="app-room"></div><div class="app-room"></div></div>
      </div>
      <div class="app-copy"><p class="eyebrow">One app. Your whole home.</p><h2>Meet your new<br><span>control center.</span></h2><p>Bring your devices together, check in from anywhere and create automations that fit your routine. Simple to use, powerful when you need it.</p><ul class="check-list"><li>Control your home from anywhere</li><li>Build scenes around your day</li><li>See what’s happening at a glance</li></ul><a href="#contact" class="button button-blue">Discover the Nexa app <span>→</span></a><div class="store-links"><span>Available on <b>App Store</b></span><span>Get it on <b>Google Play</b></span></div></div>
    </section>

    <section class="benefits">
      <div><span class="benefit-icon">⌁</span><h3>No hub required</h3><p>Get started with a simple setup. No complicated extra equipment.</p></div>
      <div><span class="benefit-icon">◇</span><h3>Highly compatible</h3><p>Connect with the platforms and devices you already use.</p></div>
      <div><span class="benefit-icon">◷</span><h3>Energy conscious</h3><p>Automate routines and make more mindful use of energy.</p></div>
      <div><span class="benefit-icon">♧</span><h3>Built for real life</h3><p>Thoughtful technology that feels natural every day.</p></div>
    </section>

    <section class="solutions-section" id="solutions">
      <div class="section-heading inverse"><div><p class="eyebrow light">One ecosystem, many possibilities</p><h2>Find your <span>smart solution.</span></h2></div><a class="text-link light-link" href="#contact">Explore all solutions ↗</a></div>
      <div class="solution-grid">
        <a href="#contact" class="solution-card solution-home"><div><small>01 / RESIDENTIAL</small><h3>Smart home<br>automation</h3><span class="round-arrow">↗</span></div></a>
        <a href="#contact" class="solution-card solution-business"><div><small>02 / COMMERCIAL</small><h3>Smart business<br>&amp; facilities</h3><span class="round-arrow">↗</span></div></a>
        <a href="#contact" class="solution-card solution-energy"><div><small>03 / ENERGY</small><h3>Smarter energy<br>management</h3><span class="round-arrow">↗</span></div></a>
      </div>
      <div class="news-row" id="inspiration"><div class="news-intro"><p class="eyebrow light">Ideas for better living</p><h2>Discover what’s<br><span>new with Nexa.</span></h2><a class="text-link light-link" href="#contact">Visit our journal ↗</a></div><article class="news-card news-one"><small>INSPIRATION · 5 MIN READ</small><h3>Little automations.<br>Big everyday wins.</h3><a href="#contact">Read story ↗</a></article><article class="news-card news-two"><small>PRODUCT GUIDE · 4 MIN READ</small><h3>A more thoughtful<br>way to use energy.</h3><a href="#contact">Read story ↗</a></article></div>
    </section>

    <section class="compat-section">
      <div class="compat-image"><div class="speaker"><div class="speaker-top"></div><div class="speaker-grill"></div></div><div class="compat-floating">Works with the<br><b>things you love.</b></div></div>
      <div class="compat-copy"><p class="eyebrow">Works better together</p><h2>Your home.<br><span>Your ecosystem.</span></h2><p>Connect Nexa with popular smart home platforms and build a setup that works for you. Your routines, your rules.</p><div class="platforms"><span>Google Home</span><span>Alexa</span><span>Apple Home</span><span>Matter</span><span>SmartThings</span></div><a href="#contact" class="text-link">Explore compatibility ↗</a></div>
    </section>

    <section class="steps-section">
      <div class="steps-heading"><p class="eyebrow">Getting started</p><h2>Smart living is <span>that easy.</span></h2><p>Three simple steps between you and a home that works smarter.</p></div>
      <div class="steps-grid">
        <article class="step-card"><span class="step-number">01</span><div class="step-illustration step-one">⌕</div><h3>Choose your device</h3><p>Find the right device for your room, routine or project.</p><a href="#products">Explore products ↗</a></article>
        <article class="step-card"><span class="step-number">02</span><div class="step-illustration step-two">⌁</div><h3>Connect in minutes</h3><p>Follow the simple setup and bring your device online.</p><a href="#app">See how it works ↗</a></article>
        <article class="step-card"><span class="step-number">03</span><div class="step-illustration step-three">✧</div><h3>Make life flow</h3><p>Create scenes and automations that make your day easier.</p><a href="#solutions">Get inspired ↗</a></article>
      </div>
    </section>

    <section class="final-cta" id="contact"><div><p class="eyebrow light">Your next chapter starts here</p><h2>Ready to make your<br>home a little <em>smarter?</em></h2><p>Start with one device. Discover a whole new way to live.</p><a class="button button-white" href="mailto:hello@nexa.example">Talk to our team <span>→</span></a></div><div class="cta-decoration"><div class="cta-ring"></div><div class="cta-house">⌂</div><span>CONNECTED<br>BY DESIGN</span></div></section>
  </main>

  <footer class="site-footer" id="support">
    <div class="footer-main"><div class="footer-brand"><a class="brand brand-light" href="#"><span class="brand-mark">n</span><span>NEXA<span class="brand-period">.</span></span></a><p>Technology that makes<br>everyday living feel effortless.</p><div class="socials"><a href="#" aria-label="Instagram">ig</a><a href="#" aria-label="Facebook">f</a><a href="#" aria-label="LinkedIn">in</a></div></div>
      <div class="footer-col"><h4>Explore</h4><a href="#products">Products</a><a href="#solutions">Solutions</a><a href="#app">Nexa app</a><a href="#inspiration">Inspiration</a></div>
      <div class="footer-col"><h4>Company</h4><a href="#contact">About Nexa</a><a href="#contact">Our story</a><a href="#contact">Careers</a><a href="#contact">Contact</a></div>
      <div class="footer-col"><h4>Help &amp; support</h4><a href="#support">Help center</a><a href="#support">Downloads</a><a href="#support">Compatibility</a><a href="#support">Warranty</a></div>
      <div class="footer-newsletter"><h4>Stay in the loop.</h4><p>Get product news and smart living ideas in your inbox.</p><form class="newsletter-form"><label class="sr-only" for="email">Email address</label><input id="email" type="email" placeholder="Your email address" required><button type="submit" aria-label="Subscribe">→</button></form><small class="form-message" aria-live="polite"></small></div>
    </div>
    <div class="footer-bottom"><span>© 2026 Nexa. Concept website for demonstration.</span><div><a href="#support">Privacy</a><a href="#support">Terms</a><a href="#">Back to top ↑</a></div></div>
  </footer>
  <script src="script.js"></script>
</body>
</html>