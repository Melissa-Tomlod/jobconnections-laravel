<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="description" content="JobConnections International Manpower Services — DMW-Licensed Recruitment Agency Philippines">
<meta name="theme-color" content="#0d1b3e">
<title>The JobConnections International Manpower Services, Inc.</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/react/18.2.0/umd/react.production.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/react-dom/18.2.0/umd/react-dom.production.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/babel-standalone/7.23.2/babel.min.js"></script>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
:root{
  /* ── BLUE + STEEL GOLD + ROSE PALETTE ── */
  --navy:#0d1b3e;--deep:#0a1628;
  --blue:#1a56db;--blue-light:#4f83f7;--blue-dim:rgba(26,86,219,.15);
  --steel:#c8a96e;--steel-light:#dfc28f;--steel-dim:rgba(200,169,110,.18);
  /* Rose-red — light warm tinge, complements blue beautifully */
  --rose:#d64f6e;--rose-light:#f28ba0;--rose-dim:rgba(214,79,110,.13);
  --gold:var(--steel);--gold-light:var(--steel-light);--gold-dim:var(--steel-dim);
  --cream:#fdf5f7;--white:#fff;
  --muted:#8a95a3;--light-bg:#f9f0f3;
  --success:#22c55e;--error:#ef4444;--warning:#f59e0b;--info:#3b82f6;
  --hdr-h:58px;
  --ease-out:cubic-bezier(.22,1,.36,1);
  --ease-spring:cubic-bezier(.34,1.56,.64,1);
  --ease-smooth:cubic-bezier(.4,0,.2,1);
  --max-w:1280px;
  --px:clamp(16px,4vw,48px);
  --sp:clamp(48px,7vw,100px);
}
body{font-family:'DM Sans',sans-serif;background:var(--navy);color:var(--white);overflow-x:hidden;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;padding-left:env(safe-area-inset-left);padding-right:env(safe-area-inset-right)}
img{max-width:100%;height:auto;display:block}
button{-webkit-tap-highlight-color:transparent;touch-action:manipulation}
input,select,textarea{-webkit-appearance:none;appearance:none;font-size:16px!important}

/* ── SCROLL BAR ── */
#spb{position:fixed;top:0;left:0;height:3px;width:0%;z-index:9999;background:linear-gradient(90deg,var(--blue-light),var(--blue),var(--rose-light),var(--blue),var(--blue-light));background-size:200%;animation:shimmer 2.5s ease-in-out infinite;transition:width .1s linear;will-change:width;border-radius:0 2px 2px 0;box-shadow:0 0 8px rgba(26,86,219,.55)}

/* ── KEYFRAMES ── */
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:none}}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes scaleIn{from{opacity:0;transform:scale(.93) translateY(8px)}to{opacity:1;transform:none}}
@keyframes slideR{from{opacity:0;transform:translateX(38px)}to{opacity:1;transform:none}}
@keyframes orbA{0%,100%{transform:translateY(0) scale(1)}50%{transform:translateY(-26px) scale(1.04)}}
@keyframes orbB{0%,100%{transform:translateY(0)}50%{transform:translateY(-14px) rotate(4deg)}}
@keyframes pulse{0%,100%{opacity:1;box-shadow:0 0 0 0 rgba(26,86,219,.42)}65%{opacity:.55;box-shadow:0 0 0 9px rgba(26,86,219,0)}}
@keyframes shimmer{0%{background-position:-200% center}100%{background-position:200% center}}
@keyframes floatIn{from{opacity:0;transform:translateY(44px) scale(.93)}to{opacity:1;transform:none}}
@keyframes spin{to{transform:rotate(360deg)}}
@keyframes ping{0%{transform:scale(1);opacity:.8}80%,100%{transform:scale(2.1);opacity:0}}
@keyframes glowPulse{0%,100%{box-shadow:0 0 0 0 rgba(26,86,219,.2)}50%{box-shadow:0 0 32px 8px rgba(26,86,219,.12)}}
@keyframes toastIn{from{opacity:0;transform:translateX(44px) scale(.96)}to{opacity:1;transform:none}}
@keyframes cardIn{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@keyframes hdrSlide{0%{opacity:0;transform:translateY(-100%)}60%{opacity:1}100%{opacity:1;transform:translateY(0)}}
@keyframes ctaPopIn{from{opacity:0;transform:scale(.85)}to{opacity:1;transform:scale(1)}}
@keyframes shakeX{0%,100%{transform:translateX(0)}20%,60%{transform:translateX(-5px)}40%,80%{transform:translateX(5px)}}
@keyframes errFadeIn{from{opacity:0;transform:translateY(-4px) scale(.98)}to{opacity:1;transform:none}}

/* ═══════════════ HEADER ═══════════════ */
.header-wrap{position:sticky;top:0;z-index:1000;display:flex;align-items:stretch;height:var(--hdr-h);animation:hdrSlide .55s var(--ease-out) both;border-bottom:2px solid rgba(26,86,219,.5);transition:border-bottom-color .3s ease,box-shadow .3s ease;will-change:transform}
.header-wrap.scrolled{border-bottom-color:rgba(26,86,219,.8);box-shadow:0 4px 28px rgba(0,0,0,.4)}

/* License strip — deep navy blue, NOT red */
.tb{display:flex;align-items:center;gap:8px;padding:0 clamp(12px,2vw,24px);background:#1e3a8a;flex-shrink:0;white-space:nowrap;font-size:clamp(9px,1.1vw,11px);font-weight:700;letter-spacing:.05em;color:rgba(255,255,255,.92);animation:fadeUp .5s .12s var(--ease-out) both;transition:opacity .32s ease,transform .36s var(--ease-smooth);transform-origin:left center;will-change:opacity,transform}
.tb.hidden{opacity:0;transform:scaleX(0);pointer-events:none}
.tb svg{opacity:.6;flex-shrink:0}
.tb strong{font-weight:800;color:var(--steel-light)}
.tb-cta{display:inline-flex;align-items:center;background:var(--rose);color:#fff;padding:5px 12px;border-radius:6px;font-size:clamp(9px,1vw,11px);font-weight:700;letter-spacing:.09em;text-transform:uppercase;border:none;cursor:pointer;font-family:'DM Sans',sans-serif;flex-shrink:0;box-shadow:0 2px 10px rgba(214,79,110,.3);transition:background .2s ease,transform .22s var(--ease-spring);will-change:transform}
.tb-cta:hover{background:#c0415f;transform:translateY(-1px)}
.tb-cta:active{transform:scale(.97)}

/* Nav dark strip */
.nav{flex:1;min-width:0;display:flex;align-items:center;padding:0 clamp(24px,4vw,48px) 0 clamp(8px,1.5vw,16px);background:rgba(8,15,35,.96);-webkit-backdrop-filter:blur(18px);backdrop-filter:blur(18px);animation:fadeUp .5s .08s var(--ease-out) both;transition:background .35s ease}
.header-wrap.scrolled .nav{background:rgba(5,10,25,.98)}
.nav-logo{display:flex;align-items:center;gap:10px;cursor:pointer;flex-shrink:0;animation:fadeUp .48s .2s var(--ease-out) both}
.nav-logo-img{height:clamp(36px,4.5vw,48px);width:auto;object-fit:contain;transition:opacity .3s,transform .3s var(--ease-spring)}
.nav-logo:hover .nav-logo-img{transform:scale(1.04);opacity:.9}
.nli{width:clamp(30px,4vw,38px);height:clamp(30px,4vw,38px);background:var(--blue);border-radius:8px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-weight:900;font-size:clamp(12px,1.5vw,15px);color:#fff;box-shadow:0 3px 12px rgba(26,86,219,.4);transition:transform .38s var(--ease-spring),box-shadow .28s ease;will-change:transform}
.nav-logo:hover .nli{transform:rotate(-6deg) scale(1.1);box-shadow:0 6px 20px rgba(26,86,219,.55)}
.nlt{line-height:1.22}
.nlt-name{font-family:'Playfair Display',serif;font-size:clamp(12px,1.4vw,15px);font-weight:700;color:var(--white);display:block}
.nlt-sub{font-size:clamp(8px,.9vw,9.5px);font-weight:600;letter-spacing:.18em;text-transform:uppercase;color:var(--steel-light);opacity:.82;margin-top:2px;display:block}
/* nav-right takes remaining space, pushes links toward center */
.nav-right{flex:1;display:flex;align-items:center;justify-content:flex-end;gap:clamp(4px,1vw,12px);animation:fadeUp .48s .22s var(--ease-out) both}
.nl{display:flex;align-items:center;gap:clamp(0px,.5vw,4px);list-style:none;margin-right:auto;margin-left:clamp(24px,4vw,60px)}
.nl li a{display:block;position:relative;color:rgba(255,255,255,.7);text-decoration:none;font-size:clamp(11px,1.15vw,13px);font-weight:600;letter-spacing:.1em;text-transform:uppercase;padding:8px clamp(10px,1.4vw,18px);border-radius:6px;cursor:pointer;transition:color .18s ease,background .18s ease}
.nl li a::after{content:'';position:absolute;bottom:4px;left:50%;width:14px;height:1.5px;margin-left:-7px;background:var(--steel-light);border-radius:2px;transform:scaleX(0);transform-origin:center;transition:transform .26s var(--ease-spring)}
.nl li a:hover{color:rgba(255,255,255,.95);background:rgba(255,255,255,.055)}
.nl li a.on{color:var(--steel-light)}
.nl li a.on::after,.nl li a:hover::after{transform:scaleX(1)}
.nav-divider{width:1px;height:20px;background:rgba(255,255,255,.1);flex-shrink:0}
.ncta{background:linear-gradient(135deg,var(--blue) 0%,var(--rose) 100%)!important;color:#fff!important;padding:8px 18px!important;border-radius:7px!important;font-family:'DM Sans',sans-serif!important;font-weight:700!important;font-size:clamp(10px,1.1vw,12px)!important;letter-spacing:.07em!important;text-transform:uppercase!important;border:none!important;cursor:pointer!important;white-space:nowrap;box-shadow:0 3px 14px rgba(26,86,219,.38);animation:ctaPopIn .42s .46s var(--ease-out) both;transition:transform .24s var(--ease-spring),box-shadow .24s ease,filter .2s ease!important;will-change:transform;display:inline-flex!important;align-items:center!important}
.ncta::after,.ncta::before{display:none!important}
.ncta:hover{transform:translateY(-2px)!important;box-shadow:0 7px 20px rgba(26,86,219,.5)!important;filter:brightness(1.1)!important}
.ncta:active{transform:scale(.97)!important}
.hbg{display:none;flex-direction:column;justify-content:center;align-items:center;gap:5px;cursor:pointer;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:7px;width:36px;height:36px;flex-shrink:0;transition:background .2s ease,border-color .2s ease}
.hbg:hover{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.22)}
.hbg span{width:16px;height:1.5px;background:rgba(255,255,255,.82);display:block;border-radius:2px;transition:transform .28s var(--ease-spring),opacity .2s ease,width .2s ease}
.hbg.op span:nth-child(1){transform:rotate(45deg) translate(4.5px,4.5px)}
.hbg.op span:nth-child(2){opacity:0;width:0}
.hbg.op span:nth-child(3){transform:rotate(-45deg) translate(4.5px,-4.5px)}
.mmenu{position:absolute;left:10px;right:10px;top:calc(100% + 8px);z-index:998;background:rgba(7,14,35,.98);-webkit-backdrop-filter:blur(28px);backdrop-filter:blur(28px);border:1px solid rgba(255,255,255,.08);border-top:2px solid rgba(26,86,219,.5);border-radius:14px;box-shadow:0 20px 52px rgba(0,0,0,.55);overflow:hidden;animation:scaleIn .2s var(--ease-out) both;transform-origin:top center}
.mmenu ul{list-style:none;padding:8px}
.mmenu a{color:rgba(255,255,255,.72);text-decoration:none;font-size:14px;font-weight:500;letter-spacing:.09em;text-transform:uppercase;cursor:pointer;display:flex;align-items:center;gap:10px;padding:13px 16px;border-radius:9px;transition:color .16s ease,background .16s ease}
.mmenu a:hover{color:var(--white);background:rgba(255,255,255,.07)}
.mmenu-divider{height:1px;background:rgba(255,255,255,.07);margin:4px 14px}
.mmenu-cta{background:linear-gradient(135deg,var(--blue),#1e40af);color:#fff!important;font-weight:700!important;justify-content:center;border-radius:9px!important;margin-top:4px;transition:filter .18s ease,transform .2s var(--ease-spring)!important}
.mmenu-cta:hover{filter:brightness(1.1)!important;transform:translateY(-1px)!important;background:linear-gradient(135deg,var(--blue),#1e40af)!important}

/* ═══════════════ HERO ═══════════════ */
.hero{min-height:100svh;position:relative;display:flex;align-items:center;overflow:hidden}
.hbg-wrap{position:absolute;inset:0;background:
  radial-gradient(ellipse 90% 70% at 60% 40%,rgba(26,86,219,.3) 0%,transparent 55%),
  radial-gradient(ellipse 70% 90% at 5% 85%,rgba(214,79,110,.15) 0%,transparent 60%),
  radial-gradient(ellipse 50% 50% at 90% 10%,rgba(79,131,247,.18) 0%,transparent 50%),
  radial-gradient(ellipse 40% 40% at 50% 100%,rgba(214,79,110,.08) 0%,transparent 60%),
  linear-gradient(145deg,#04091a 0%,#0d1b3e 40%,#0a1434 70%,#04091a 100%)}
.hgrid{position:absolute;inset:0;background-image:linear-gradient(rgba(26,86,219,.07) 1px,transparent 1px),linear-gradient(90deg,rgba(26,86,219,.07) 1px,transparent 1px);background-size:clamp(40px,5vw,60px) clamp(40px,5vw,60px);-webkit-mask-image:radial-gradient(ellipse 80% 80% at 50% 50%,black 30%,transparent 100%);mask-image:radial-gradient(ellipse 80% 80% at 50% 50%,black 30%,transparent 100%)}
.orb{position:absolute;border-radius:50%;filter:blur(88px);pointer-events:none}
.o1{width:clamp(240px,45vw,580px);height:clamp(240px,45vw,580px);background:radial-gradient(circle,rgba(26,86,219,.42),transparent 70%);right:-10%;top:-10%;animation:orbA 10s ease-in-out infinite}
.o2{width:clamp(150px,25vw,340px);height:clamp(150px,25vw,340px);background:radial-gradient(circle,rgba(214,79,110,.25),transparent 70%);left:5%;bottom:5%;animation:orbB 8s ease-in-out infinite;animation-delay:-3s}
.o3{width:clamp(100px,16vw,200px);height:clamp(100px,16vw,200px);background:radial-gradient(circle,rgba(79,131,247,.28),transparent 70%);left:40%;top:22%;animation:orbA 6s ease-in-out infinite;animation-delay:-5s}
.hi{position:relative;z-index:2;max-width:var(--max-w);margin:0 auto;width:100%;padding:calc(var(--hdr-h) + clamp(36px,5vw,60px)) var(--px) clamp(60px,8vw,80px);display:grid;grid-template-columns:1fr 1fr;gap:clamp(32px,6vw,80px);align-items:center}
.hbadge{display:inline-flex;align-items:center;gap:8px;background:rgba(26,86,219,.15);border:1px solid rgba(26,86,219,.35);padding:5px 14px;border-radius:100px;font-size:clamp(9px,1.1vw,11px);letter-spacing:.14em;text-transform:uppercase;color:var(--blue-light);margin-bottom:clamp(14px,2vw,22px);animation:fadeUp .65s .3s var(--ease-out) both}
.bdot{width:6px;height:6px;background:var(--blue-light);border-radius:50%;animation:pulse 2s infinite;display:inline-block;flex-shrink:0}
.hh1{font-family:'Playfair Display',serif;font-size:clamp(30px,5.5vw,66px);font-weight:900;line-height:1.08;animation:fadeUp .65s .42s var(--ease-out) both}
.hgold{color:var(--steel-light);font-style:italic;display:block}
.hsub{margin-top:clamp(12px,2vw,18px);font-size:clamp(14px,1.7vw,16px);line-height:1.74;color:rgba(255,255,255,.62);animation:fadeUp .65s .54s var(--ease-out) both}
.hbtns{margin-top:clamp(20px,3vw,34px);display:flex;gap:clamp(10px,1.5vw,14px);flex-wrap:wrap;animation:fadeUp .65s .66s var(--ease-out) both}
.hstats{display:flex;gap:clamp(14px,3vw,28px);margin-top:clamp(28px,4vw,50px);animation:fadeUp .65s .78s var(--ease-out) both;flex-wrap:wrap}
.hsn{font-family:'Playfair Display',serif;font-size:clamp(22px,3.5vw,32px);font-weight:700;color:var(--steel-light);line-height:1}
.hsl{font-size:clamp(9px,1.1vw,10px);color:rgba(255,255,255,.4);letter-spacing:.12em;text-transform:uppercase;margin-top:4px}
.hsdiv{width:1px;background:rgba(255,255,255,.1);align-self:stretch}
.hcardw{animation:slideR .75s .52s var(--ease-out) both}
.hcard{background:rgba(255,255,255,.04);border:1px solid rgba(26,86,219,.2);border-radius:20px;padding:clamp(20px,2.5vw,28px);-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px);box-shadow:0 24px 80px rgba(0,0,0,.28),inset 0 1px 0 rgba(255,255,255,.07);animation:glowPulse 4.5s ease-in-out infinite}
.hct{font-family:'Playfair Display',serif;font-size:clamp(15px,2vw,18px);font-weight:700;margin-bottom:clamp(12px,1.5vw,18px);color:var(--white);display:flex;align-items:center;gap:10px}
.hct-icon{width:28px;height:28px;background:var(--blue-dim);border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.hjl{display:flex;flex-direction:column;gap:8px}
.hji{display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);border-radius:11px;padding:12px 14px;cursor:pointer;transition:background .25s ease,border-color .25s,transform .32s var(--ease-spring),box-shadow .28s ease;will-change:transform}
.hji:hover{background:rgba(26,86,219,.12);border-color:rgba(26,86,219,.35);transform:translateX(5px);box-shadow:0 4px 16px rgba(0,0,0,.14)}
.hje{width:36px;height:36px;border-radius:9px;background:var(--blue);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 3px 10px rgba(26,86,219,.4)}
.hjt{font-weight:600;font-size:clamp(12px,1.4vw,13px)}
.hjl2{font-size:clamp(10px,1.2vw,11px);color:var(--muted);margin-top:1px}
.hjtag{background:rgba(34,197,94,.18);color:#4ade80;padding:2px 9px;border-radius:100px;font-size:9px;font-weight:700;letter-spacing:.1em;white-space:nowrap}
.hlic{margin-top:14px;font-size:10px;color:rgba(255,255,255,.25);text-align:center;letter-spacing:.07em}
.scrollh{position:absolute;bottom:clamp(16px,3vw,32px);left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:7px;color:rgba(255,255,255,.32);font-size:10px;letter-spacing:.18em;text-transform:uppercase;animation:fadeUp .7s 1.1s var(--ease-out) both;cursor:pointer;transition:color .3s}
.scrollh:hover{color:var(--blue-light)}
.scrolll{width:1px;height:34px;background:linear-gradient(to bottom,rgba(79,131,247,.85),transparent)}

/* ═══════════════ BUTTONS ═══════════════ */
.btn{display:inline-flex;align-items:center;gap:8px;padding:clamp(10px,1.5vw,13px) clamp(18px,2.5vw,30px);border-radius:8px;font-weight:700;font-size:clamp(11px,1.4vw,13.5px);letter-spacing:.07em;text-transform:uppercase;text-decoration:none;border:none;cursor:pointer;font-family:'DM Sans',sans-serif;transition:transform .28s var(--ease-spring),box-shadow .28s ease,background .22s ease,filter .22s ease;will-change:transform;-webkit-tap-highlight-color:transparent}
.bg{background:linear-gradient(135deg,var(--blue),#1e40af);color:#fff;box-shadow:0 4px 18px rgba(26,86,219,.38)}
.bg:hover{filter:brightness(1.1);transform:translateY(-2px);box-shadow:0 8px 26px rgba(26,86,219,.5)}
.bg:active{transform:scale(.97)}
.bo{background:transparent;border:1.5px solid rgba(255,255,255,.28);color:var(--white)}
.bo:hover{border-color:var(--blue-light);color:var(--blue-light);transform:translateY(-2px);background:rgba(26,86,219,.08)}
.bod{background:transparent;border:1.5px solid rgba(13,27,62,.22);color:var(--navy)}
.bod:hover{border-color:var(--blue);color:var(--blue);transform:translateY(-2px)}
.bdk{background:var(--navy);color:var(--white);padding:clamp(8px,1.2vw,10px) clamp(14px,2vw,20px);border-radius:8px;font-weight:600;font-size:clamp(12px,1.4vw,13px);border:none;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all .3s;display:inline-flex;align-items:center;gap:6px}
.bdk:hover{background:var(--blue);color:#fff}
.bsm{padding:clamp(7px,1vw,9px) clamp(12px,1.8vw,18px);font-size:clamp(11px,1.3vw,12.5px)}
.bcta{background:rgba(255,255,255,.12);color:#fff;-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);border:1.5px solid rgba(255,255,255,.3);padding:clamp(12px,1.8vw,15px) clamp(22px,3vw,34px);border-radius:8px;font-weight:700;font-size:clamp(12px,1.5vw,14px);cursor:pointer;font-family:'DM Sans',sans-serif;letter-spacing:.06em;white-space:nowrap;transition:all .3s;box-shadow:0 4px 20px rgba(0,0,0,.2);display:inline-flex;align-items:center;gap:8px}
.bcta:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(0,0,0,.3);background:rgba(255,255,255,.22)}

/* ═══════════════ LAYOUT ═══════════════ */
.sec{max-width:var(--max-w);margin:0 auto;padding:var(--sp) var(--px)}
.sl{font-size:clamp(9px,1.1vw,11px);letter-spacing:.2em;text-transform:uppercase;color:var(--blue-light);font-weight:600;margin-bottom:12px;display:flex;align-items:center;gap:10px}
.sl::before{content:'';width:22px;height:1px;background:var(--blue-light)}
.slc{justify-content:center}
.st{font-family:'Playfair Display',serif;font-size:clamp(26px,4vw,50px);font-weight:700;line-height:1.14;color:var(--white)}
.std{color:var(--navy)}
.ss{margin-top:14px;font-size:clamp(14px,1.7vw,15.5px);line-height:1.74;color:rgba(255,255,255,.58);max-width:560px}
.ssd{color:rgba(13,27,62,.62)}
.ssc{margin:14px auto 0}

/* REVEAL */
.rv{opacity:0;transform:translateY(22px);transition:opacity .7s var(--ease-out),transform .7s var(--ease-out)}
.rvl{opacity:0;transform:translateX(-28px);transition:opacity .7s var(--ease-out),transform .7s var(--ease-out)}
.rvr{opacity:0;transform:translateX(28px);transition:opacity .7s var(--ease-out),transform .7s var(--ease-out)}
.rvc{opacity:0;transform:scale(.94);transition:opacity .7s var(--ease-out),transform .7s var(--ease-out)}
.rv.v,.rvl.v,.rvr.v,.rvc.v{opacity:1;transform:none}
.d1{transition-delay:.08s!important}.d2{transition-delay:.18s!important}.d3{transition-delay:.28s!important}.d4{transition-delay:.38s!important}

/* ═══════════════ ABOUT ═══════════════ */
.ab-s{background:var(--cream)}
.ab-g{display:grid;grid-template-columns:1fr 1.15fr;gap:clamp(28px,5vw,60px);align-items:start}
.ab-iw{position:relative;border-radius:20px;overflow:hidden;box-shadow:0 24px 72px rgba(13,27,62,.18);height:clamp(380px,55vw,600px)}
.ab-iw img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .7s var(--ease-smooth)}
.ab-iw:hover img{transform:scale(1.04)}
.ab-iw-ov{position:absolute;inset:0;background:linear-gradient(to top,rgba(13,27,62,.65) 0%,transparent 55%)}
.ab-b1{position:absolute;bottom:clamp(16px,2.5vw,24px);left:clamp(16px,2.5vw,24px);background:rgba(13,27,62,.85);-webkit-backdrop-filter:blur(12px);backdrop-filter:blur(12px);color:#fff;padding:clamp(12px,1.8vw,18px) clamp(16px,2.2vw,24px);border-radius:16px;font-size:clamp(12px,1.4vw,13px);border:1px solid rgba(255,255,255,.12);box-shadow:0 12px 40px rgba(0,0,0,.3)}
.ab-b1 strong{font-family:'Playfair Display',serif;font-size:clamp(26px,3.5vw,38px);display:block;color:var(--steel-light);line-height:1;margin-bottom:2px}
.ab-b2{position:absolute;top:clamp(16px,2.5vw,24px);right:clamp(16px,2.5vw,24px);background:linear-gradient(135deg,var(--blue),var(--rose));color:#fff;padding:clamp(10px,1.4vw,14px) clamp(14px,2vw,20px);border-radius:14px;font-size:clamp(11px,1.3vw,13px);font-weight:700;text-align:center;box-shadow:0 8px 24px rgba(26,86,219,.35)}
.ab-b2 strong{font-family:'Playfair Display',serif;font-size:clamp(20px,2.8vw,28px);display:block;line-height:1;margin-bottom:2px}
.ab-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:14px}
.ab-stat{background:var(--navy);border-radius:12px;padding:clamp(12px,1.8vw,18px) 8px;text-align:center;border:1px solid rgba(26,86,219,.2)}
.ab-stat-n{font-family:'Playfair Display',serif;font-size:clamp(20px,2.8vw,28px);font-weight:700;color:var(--steel-light);line-height:1}
.ab-stat-l{font-size:clamp(9px,1vw,10px);color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.1em;margin-top:4px}

/* Philosophy / Mission Vision */
.mv-g{display:grid;grid-template-columns:1fr 1fr;gap:clamp(16px,2vw,24px);margin-top:clamp(24px,3vw,36px)}
.mv-c{background:var(--navy);border:1px solid rgba(26,86,219,.25);border-radius:16px;padding:clamp(22px,2.5vw,32px);position:relative;overflow:hidden;box-shadow:0 8px 32px rgba(13,27,62,.15)}
.mv-c::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--blue),var(--rose-light))}
.mv-c::after{content:'';position:absolute;bottom:0;right:0;width:80px;height:80px;background:radial-gradient(circle,rgba(214,79,110,.12),transparent 70%);border-radius:50%;pointer-events:none}
.mv-label{font-size:clamp(9px,1.1vw,11px);letter-spacing:.2em;text-transform:uppercase;color:var(--rose-light);font-weight:700;margin-bottom:10px}
.mv-title{font-family:'Playfair Display',serif;font-size:clamp(18px,2.2vw,22px);font-weight:700;color:#fff;margin-bottom:12px}
.mv-text{font-size:clamp(13px,1.4vw,14px);line-height:1.75;color:rgba(255,255,255,.75)}

/* ═══════════════ SERVICES ═══════════════ */
.srv-g{display:grid;grid-template-columns:repeat(3,1fr);gap:clamp(14px,2vw,24px);margin-top:clamp(36px,5vw,56px)}
.srv-c{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);border-radius:16px;padding:clamp(20px,2.5vw,32px) clamp(16px,2vw,26px);transition:transform .4s var(--ease-out),box-shadow .4s ease,border-color .3s;position:relative;overflow:hidden}
.srv-c::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--blue),var(--rose-light));transform:scaleX(0);transform-origin:left;transition:transform .45s var(--ease-smooth)}
.srv-c:hover{transform:translateY(-7px);border-color:rgba(26,86,219,.35);box-shadow:0 22px 60px rgba(0,0,0,.28)}
.srv-c:hover::before{transform:scaleX(1)}
.srv-icon{width:52px;height:52px;background:rgba(26,86,219,.14);border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:18px;transition:background .3s,transform .3s}
.srv-c:hover .srv-icon{background:rgba(26,86,219,.25);transform:scale(1.08) rotate(-4deg)}
.srv-num{font-family:'Playfair Display',serif;font-size:clamp(36px,5vw,52px);font-weight:900;color:rgba(26,86,219,.1);line-height:1;margin-bottom:4px}
.srv-t{font-family:'Playfair Display',serif;font-size:clamp(16px,2.2vw,20px);font-weight:700;margin-bottom:10px;color:#93c5fd}
.srv-x{font-size:clamp(12px,1.4vw,13.5px);line-height:1.72;color:rgba(255,255,255,.55)}

/* How to avail */
.avail-g{display:grid;grid-template-columns:1fr 1fr;gap:clamp(16px,2vw,28px);margin-top:clamp(28px,3vw,40px)}
.avail-c{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:clamp(24px,3vw,36px)}
.avail-t{font-weight:700;font-size:clamp(15px,1.8vw,18px);color:var(--blue-light);margin-bottom:18px;display:flex;align-items:center;gap:10px}
.avail-list{list-style:none;display:flex;flex-direction:column;gap:12px}
.avail-list li{font-size:clamp(14px,1.5vw,15.5px);color:rgba(255,255,255,.78);display:flex;align-items:flex-start;gap:12px;line-height:1.65}
.avail-list li::before{content:'';width:7px;height:7px;background:var(--blue-light);border-radius:50%;flex-shrink:0;margin-top:6px}

/* ═══════════════ JOBS ═══════════════ */
.jobs-s{background:var(--light-bg)}
.jobs-hdr{display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:clamp(14px,2vw,20px);margin-bottom:clamp(24px,3vw,40px)}
.jobs-fl{display:flex;gap:8px;flex-wrap:wrap;margin-top:16px}
.fbtn{padding:6px clamp(10px,1.5vw,16px);border-radius:100px;font-size:clamp(10px,1.2vw,11.5px);font-weight:600;letter-spacing:.06em;text-transform:uppercase;cursor:pointer;border:1.5px solid rgba(13,27,62,.18);background:transparent;color:rgba(13,27,62,.6);font-family:'DM Sans',sans-serif;transition:all .22s}
.fbtn:hover{border-color:var(--blue);color:var(--blue)}
.fbtn.act{background:var(--blue);color:#fff;border-color:var(--blue)}
.jg{display:grid;grid-template-columns:repeat(2,1fr);gap:clamp(14px,2vw,22px)}
.jc{background:var(--white);border-radius:16px;overflow:hidden;box-shadow:0 4px 22px rgba(0,0,0,.07);transition:transform .42s var(--ease-out),box-shadow .42s ease;display:flex;flex-direction:column;animation:cardIn .5s var(--ease-out) both;will-change:transform}
.jc:hover{transform:translateY(-8px) scale(1.006);box-shadow:0 20px 52px rgba(0,0,0,.14)}
.jci{height:clamp(150px,20vw,210px);overflow:hidden;position:relative;flex-shrink:0}
.jci img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .65s var(--ease-smooth)}
.jc:hover .jci img{transform:scale(1.09)}
.jci-ov{position:absolute;inset:0;background:linear-gradient(to top,rgba(13,27,62,.42),transparent 55%)}
.jibadge{position:absolute;top:13px;left:13px;background:var(--blue);color:#fff;padding:3px 11px;border-radius:100px;font-size:10px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
.jistatus{position:absolute;top:13px;right:13px;background:rgba(34,197,94,.88);color:#fff;padding:3px 9px;border-radius:100px;font-size:10px;font-weight:700;display:flex;align-items:center;gap:5px}
.jidot{width:5px;height:5px;background:#fff;border-radius:50%;animation:pulse 1.5s infinite;display:inline-block}
.jcb{padding:clamp(14px,2vw,22px);flex:1;display:flex;flex-direction:column}
.jct{font-family:'Playfair Display',serif;font-size:clamp(15px,2vw,19px);font-weight:700;color:var(--navy);margin-bottom:10px;line-height:1.3}
.jcm{display:flex;gap:8px;margin-bottom:12px;flex-wrap:wrap}
.jcmi{font-size:clamp(11px,1.3vw,12px);color:var(--muted);display:flex;align-items:center;gap:5px}
.jcsal{color:var(--blue)!important;font-weight:700!important}
.jcd{font-size:clamp(12px,1.4vw,13px);line-height:1.65;color:rgba(13,27,62,.56);flex:1;margin-bottom:14px}
.jcf{display:flex;gap:9px;align-items:center;flex-wrap:wrap;margin-top:auto}
.jobs-empty{text-align:center;padding:80px 20px;color:var(--muted);grid-column:1/-1}
.jobs-err{text-align:center;padding:clamp(40px,5vw,60px) 20px;grid-column:1/-1;background:rgba(239,68,68,.04);border:1px solid rgba(239,68,68,.15);border-radius:14px;animation:errFadeIn .4s ease}
.jobs-err-icon{color:var(--error);margin-bottom:12px;display:flex;justify-content:center}
.jobs-err-msg{color:#dc2626;font-weight:600;font-size:14px;margin-bottom:6px}
.jobs-err-sub{color:var(--muted);font-size:13px}
.skel{background:var(--white);border-radius:16px;overflow:hidden;box-shadow:0 4px 22px rgba(0,0,0,.07)}
.skel-img{height:clamp(150px,20vw,210px);background:linear-gradient(90deg,#dde4f0 25%,#eaf0fa 50%,#dde4f0 75%);background-size:200% 100%;animation:shimmer 1.5s infinite}
.skel-body{padding:clamp(14px,2vw,22px)}
.skel-line{height:13px;border-radius:7px;background:linear-gradient(90deg,#dde4f0 25%,#eaf0fa 50%,#dde4f0 75%);background-size:200% 100%;animation:shimmer 1.5s infinite;margin-bottom:11px}
.skel-line.w80{width:80%}.skel-line.w60{width:60%}.skel-line.w40{width:40%}
.skel-h{height:20px;border-radius:7px;background:linear-gradient(90deg,#dde4f0 25%,#eaf0fa 50%,#dde4f0 75%);background-size:200% 100%;animation:shimmer 1.5s infinite;margin-bottom:13px;width:68%}

/* ═══════════════ CTA BANNER ═══════════════ */
.cta-s{background:linear-gradient(135deg,#0f2d6e 0%,#1a56db 55%,#9b2d47 100%);position:relative;overflow:hidden}
.cta-s::before{content:'';position:absolute;inset:0;opacity:.4;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23fff' fill-opacity='.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E")}
.cta-i{max-width:var(--max-w);margin:0 auto;padding:clamp(48px,8vw,80px) var(--px);position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;gap:clamp(24px,4vw,40px);flex-wrap:wrap}
.cta-t{font-family:'Playfair Display',serif;font-size:clamp(20px,4vw,42px);font-weight:900;color:#fff;line-height:1.22}
.cta-sub{margin-top:10px;color:rgba(255,255,255,.78);font-size:clamp(13px,1.7vw,15px)}

/* ═══════════════ WHY US ═══════════════ */
.why-g{display:grid;grid-template-columns:1fr 1fr;gap:clamp(28px,6vw,80px);align-items:start}
.why-il{display:flex;flex-direction:column;gap:clamp(12px,1.5vw,16px);margin-top:clamp(20px,3vw,36px)}
.why-item{display:flex;gap:clamp(12px,1.8vw,18px);padding:clamp(14px,2vw,20px);border-radius:14px;border:1px solid rgba(255,255,255,.06);transition:all .35s var(--ease-smooth)}
.why-item:hover{background:rgba(26,86,219,.08);border-color:rgba(26,86,219,.28);transform:translateX(6px);box-shadow:0 4px 18px rgba(0,0,0,.08)}
.wi{width:48px;height:48px;border-radius:12px;background:rgba(26,86,219,.13);display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:transform .35s var(--ease-spring),background .3s}
.why-item:hover .wi{transform:scale(1.12) rotate(-5deg);background:rgba(26,86,219,.25)}
.wt{font-weight:700;font-size:clamp(13px,1.6vw,14.5px);margin-bottom:6px;color:var(--white)}
.wx{font-size:clamp(12px,1.4vw,13px);line-height:1.65;color:rgba(255,255,255,.5)}
.why-vis{position:sticky;top:calc(var(--hdr-h) + 20px);padding-top:clamp(20px,3vw,36px)}
.why-iw{position:relative;border-radius:20px;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,.38)}
.why-iw img{width:100%;display:block;transition:transform .7s var(--ease-smooth)}
.why-iw:hover img{transform:scale(1.04)}
.why-ov{position:absolute;inset:0;background:linear-gradient(to top,rgba(13,27,62,.78) 0%,transparent 50%)}
.wfl{position:absolute;bottom:clamp(14px,2vw,22px);left:clamp(14px,2vw,22px);right:clamp(14px,2vw,22px);display:flex;gap:10px}
.wsc{background:rgba(255,255,255,.11);-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.17);border-radius:12px;padding:clamp(10px,1.5vw,14px) clamp(8px,1.2vw,12px);flex:1;text-align:center}
.wsc strong{display:block;font-family:'Playfair Display',serif;font-size:clamp(16px,2.5vw,24px);color:var(--steel-light)}
.wsc span{font-size:9px;color:rgba(255,255,255,.65);text-transform:uppercase;letter-spacing:.1em}

/* ═══════════════ TESTIMONIALS ═══════════════ */
.te-s{background:var(--cream)}
.te-g{display:grid;grid-template-columns:repeat(3,1fr);gap:clamp(14px,2vw,22px);margin-top:clamp(32px,4vw,50px)}
.tc{background:var(--white);border-radius:16px;padding:clamp(20px,2.5vw,30px);box-shadow:0 4px 22px rgba(0,0,0,.05);transition:all .38s var(--ease-smooth);position:relative;overflow:hidden}
.tc::before{content:'"'  ;position:absolute;top:10px;right:20px;font-family:'Playfair Display',serif;font-size:86px;color:rgba(26,86,219,.1);line-height:1;pointer-events:none;transition:color .3s,transform .3s}
.tc:hover{transform:translateY(-7px);box-shadow:0 16px 50px rgba(0,0,0,.11)}
.tc:hover::before{color:rgba(26,86,219,.18);transform:scale(1.05)}
.tcs{color:var(--blue-light);font-size:13px;margin-bottom:14px;letter-spacing:3px}
.tct{font-size:clamp(12px,1.4vw,13.5px);line-height:1.72;color:rgba(13,27,62,.67);margin-bottom:22px;font-style:italic}
.tca{display:flex;align-items:center;gap:11px}
.tcav{width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--rose));display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:#fff;flex-shrink:0}
.tcn{font-weight:700;font-size:clamp(12px,1.4vw,13.5px);color:var(--navy)}
.tcr{font-size:clamp(10px,1.2vw,11.5px);color:var(--muted);margin-top:1px}

/* ═══════════════ BRANCHES ═══════════════ */
.br-g{display:grid;grid-template-columns:repeat(2,1fr);gap:clamp(12px,1.8vw,18px);margin-top:clamp(32px,4vw,50px)}
.brc{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:15px;padding:clamp(16px,2vw,24px);display:flex;gap:clamp(12px,1.5vw,16px);align-items:flex-start;transition:all .32s var(--ease-smooth);cursor:pointer}
.brc:hover{background:rgba(26,86,219,.08);border-color:rgba(26,86,219,.32);transform:translateY(-3px);box-shadow:0 12px 40px rgba(0,0,0,.18)}
.brc.main{border-color:rgba(26,86,219,.28);background:rgba(26,86,219,.06)}
.brci{width:46px;height:46px;background:rgba(26,86,219,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:transform .35s var(--ease-spring)}
.brc:hover .brci{transform:scale(1.12) rotate(-4deg)}
.brcn{font-weight:700;font-size:clamp(13px,1.6vw,14px);margin-bottom:5px;color:var(--white)}
.brca{font-size:clamp(11px,1.3vw,12.5px);line-height:1.6;color:rgba(255,255,255,.46)}
.brcm{margin-top:9px;font-size:clamp(11px,1.3vw,12px);color:var(--blue-light);font-weight:600;display:flex;align-items:center;gap:5px;transition:gap .2s}
.brc:hover .brcm{gap:8px}

/* ═══════════════ CONTACT ═══════════════ */
.ct-s{background:var(--light-bg)}
.ct-g{display:grid;grid-template-columns:1fr 1.2fr;gap:clamp(28px,6vw,80px);align-items:start}
.ct-il{display:flex;flex-direction:column;gap:clamp(10px,1.5vw,14px);margin-top:clamp(20px,2.5vw,30px)}
.ci{display:flex;gap:14px;align-items:flex-start;cursor:pointer;padding:14px;border-radius:12px;border:1px solid transparent;transition:all .3s}
.ci:hover{background:rgba(26,86,219,.06);border-color:rgba(26,86,219,.18)}
.cico{width:42px;height:42px;background:var(--navy);border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:transform .35s var(--ease-spring),background .3s;box-shadow:0 4px 14px rgba(0,0,0,.1)}
.ci:hover .cico{transform:scale(1.08) rotate(-5deg);background:#1e3a8a}
.cil{font-size:clamp(9px,1.1vw,10px);text-transform:uppercase;letter-spacing:.12em;color:var(--muted);margin-bottom:3px}
.civ{font-size:clamp(12px,1.4vw,13.5px);color:var(--navy);font-weight:500}

/* ═══════════════ FORMS ═══════════════ */
.cf{background:var(--white);border-radius:20px;padding:clamp(22px,3.5vw,42px);box-shadow:0 10px 50px rgba(0,0,0,.1)}
.cft{font-family:'Playfair Display',serif;font-size:clamp(20px,2.8vw,24px);font-weight:700;color:var(--navy);margin-bottom:5px}
.cfs{font-size:clamp(12px,1.4vw,13px);color:var(--muted);margin-bottom:clamp(18px,2.5vw,26px)}
.cfr{display:grid;grid-template-columns:1fr 1fr;gap:clamp(10px,1.5vw,14px)}
.fg{margin-bottom:clamp(10px,1.5vw,14px);position:relative}
.fg label{display:flex;align-items:center;gap:5px;font-size:clamp(9px,1.1vw,10.5px);font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:var(--navy);margin-bottom:6px}
.req-star{color:var(--error);font-size:12px;line-height:1}
.fg input,.fg select,.fg textarea{width:100%;padding:clamp(9px,1.3vw,11px) clamp(10px,1.5vw,14px);border:1.5px solid rgba(13,27,62,.12);border-radius:9px;font-family:'DM Sans',sans-serif;font-size:16px!important;color:var(--navy);background:#f8faff;transition:border-color .25s ease,box-shadow .25s ease,background .2s ease;outline:none}
.fg input:focus,.fg select:focus,.fg textarea:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(26,86,219,.1);background:#fff}
.fg input.er,.fg select.er,.fg textarea.er{border-color:var(--error);box-shadow:0 0 0 3px rgba(239,68,68,.08);animation:shakeX .35s ease}
.fg-hint{display:flex;align-items:center;gap:5px;font-size:11.5px;color:#dc2626;margin-top:5px;animation:errFadeIn .25s ease}
.fg textarea{resize:vertical;min-height:clamp(80px,10vw,108px)}
.bsub{width:100%;padding:clamp(12px,1.8vw,14px);background:linear-gradient(135deg,var(--blue),#1e3a8a);color:#fff;font-weight:700;font-size:clamp(12px,1.5vw,13.5px);letter-spacing:.08em;text-transform:uppercase;border:none;border-radius:9px;cursor:pointer;transition:transform .28s var(--ease-spring),box-shadow .28s ease,filter .22s ease,opacity .2s;font-family:'DM Sans',sans-serif;margin-top:4px;will-change:transform;box-shadow:0 4px 16px rgba(26,86,219,.35);display:flex;align-items:center;justify-content:center;gap:8px}
.bsub:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 7px 22px rgba(26,86,219,.48);filter:brightness(1.08)}
.bsub:disabled{opacity:.58;cursor:not-allowed}
.spn{width:19px;height:19px;border:2.5px solid rgba(255,255,255,.25);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite;display:inline-block}
.fsucc{text-align:center;padding:clamp(16px,3vw,26px);animation:scaleIn .4s ease}
.fsucc-i{display:flex;justify-content:center;margin-bottom:12px}
.alert{padding:clamp(10px,1.5vw,12px) clamp(12px,1.8vw,16px);border-radius:9px;font-size:clamp(12px,1.4vw,13px);margin-bottom:14px;font-weight:500;display:flex;align-items:flex-start;gap:9px;animation:errFadeIn .3s ease}
.alert-icon{flex-shrink:0;margin-top:1px}
.alert.er{background:rgba(239,68,68,.07);border:1px solid rgba(239,68,68,.22);color:#dc2626}
.alert.ok{background:rgba(34,197,94,.07);border:1px solid rgba(34,197,94,.22);color:#16a34a}
.alert.warn{background:rgba(245,158,11,.07);border:1px solid rgba(245,158,11,.22);color:#b45309}
.alert.info{background:rgba(26,86,219,.07);border:1px solid rgba(26,86,219,.22);color:#1d4ed8}

/* ═══════════════ MODAL ═══════════════ */
.mov{position:fixed;inset:0;background:rgba(4,9,26,.9);-webkit-backdrop-filter:blur(9px);backdrop-filter:blur(9px);z-index:2000;display:flex;align-items:center;justify-content:center;padding:clamp(12px,2vw,20px);animation:fadeIn .2s ease}
.mo{background:var(--white);border-radius:20px;max-width:min(580px,calc(100vw - 24px));width:100%;max-height:92svh;overflow-y:auto;animation:scaleIn .32s var(--ease-spring);box-shadow:0 36px 90px rgba(0,0,0,.5);scroll-behavior:smooth}
.mo::-webkit-scrollbar{width:4px}
.mo::-webkit-scrollbar-track{background:transparent}
.mo::-webkit-scrollbar-thumb{background:rgba(26,86,219,.25);border-radius:10px}
.moh{padding:clamp(16px,2.5vw,26px) clamp(16px,2.5vw,30px) 0;display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
.moht{font-family:'Playfair Display',serif;font-size:clamp(18px,2.8vw,23px);font-weight:700;color:var(--navy)}
.mox{width:34px;height:34px;border-radius:50%;border:none;background:rgba(13,27,62,.07);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--navy);transition:all .25s;flex-shrink:0}
.mox:hover{background:rgba(26,86,219,.12);color:var(--blue);transform:rotate(90deg) scale(1.05)}
.mob{padding:clamp(14px,2.5vw,22px) clamp(16px,2.5vw,30px) clamp(20px,3vw,30px)}
.moba{display:inline-block;background:var(--blue);color:#fff;padding:3px 11px;border-radius:100px;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;margin-bottom:12px}
.mobi{width:100%;height:clamp(130px,18vw,190px);object-fit:cover;border-radius:12px;margin-bottom:18px}
.mobd{font-size:clamp(12px,1.4vw,13.5px);line-height:1.72;color:rgba(13,27,62,.68);margin-bottom:18px}
.mobr{background:#f0f4ff;border-radius:12px;padding:clamp(14px,2vw,18px);margin-bottom:20px}
.mobr h4{font-weight:700;font-size:clamp(12px,1.4vw,13px);color:var(--navy);margin-bottom:10px}
.mobr ul{list-style:none;display:flex;flex-direction:column;gap:7px}
.mobr li{font-size:clamp(12px,1.4vw,13px);color:rgba(13,27,62,.63);display:flex;align-items:flex-start;gap:8px}
.mobr li::before{content:'';display:inline-block;width:14px;height:14px;flex-shrink:0;background-color:var(--blue);margin-top:1px;border-radius:50%;-webkit-mask-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'%3E%3Cpolyline points='20,6 9,17 4,12' fill='none' stroke='white' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");mask-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'%3E%3Cpolyline points='20,6 9,17 4,12' fill='none' stroke='white' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");-webkit-mask-size:contain;mask-size:contain;-webkit-mask-repeat:no-repeat;mask-repeat:no-repeat}
.moba2{display:flex;gap:11px;flex-wrap:wrap}
.mjb{background:var(--light-bg);border-radius:11px;padding:clamp(10px,1.5vw,13px);margin-bottom:18px;display:flex;align-items:center;gap:11px;flex-wrap:wrap}
.mjbsal{margin-left:auto;color:var(--blue);font-weight:700;font-size:clamp(12px,1.4vw,13px)}

/* ═══════════════ TOASTS ═══════════════ */
.tw{position:fixed;bottom:clamp(76px,10vw,106px);right:clamp(14px,3vw,30px);z-index:3000;display:flex;flex-direction:column;gap:9px;pointer-events:none;max-width:calc(100vw - 28px)}
.tst{background:var(--navy);color:#fff;padding:clamp(10px,1.5vw,13px) clamp(14px,2vw,18px);border-radius:12px;font-size:clamp(12px,1.4vw,13.5px);border-left:4px solid var(--blue-light);box-shadow:0 8px 30px rgba(0,0,0,.3);animation:toastIn .36s var(--ease-spring);max-width:min(340px,calc(100vw - 28px));pointer-events:all;display:flex;align-items:center;gap:10px;cursor:pointer;transition:opacity .25s ease,transform .25s ease}
.tst:hover{opacity:.9;transform:translateX(-3px)}
.tst.ok{border-left-color:var(--success)}.tst.er{border-left-color:var(--error)}.tst.warn{border-left-color:var(--warning)}
.tst-close{margin-left:auto;opacity:.5;flex-shrink:0;cursor:pointer;transition:opacity .2s;display:flex;align-items:center}
.tst-close:hover{opacity:1}

/* ═══════════════ CHAT ═══════════════ */
.flb{position:fixed;bottom:calc(clamp(18px,3vw,28px) + env(safe-area-inset-bottom));right:clamp(18px,3vw,28px);width:clamp(46px,6vw,54px);height:clamp(46px,6vw,54px);border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--rose));color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 20px rgba(26,86,219,.5);cursor:pointer;border:none;transition:transform .35s var(--ease-spring),box-shadow .3s ease,filter .22s;z-index:800;animation:floatIn .75s 1s var(--ease-out) both;will-change:transform}
.flb:hover{transform:scale(1.12) rotate(-8deg);box-shadow:0 9px 30px rgba(26,86,219,.6);filter:brightness(1.1)}
.flr{position:absolute;inset:-5px;border-radius:50%;border:2px solid rgba(26,86,219,.35);animation:ping 2.4s cubic-bezier(.4,0,.6,1) infinite;pointer-events:none}
.cw{position:fixed;bottom:calc(clamp(76px,10vw,106px) + env(safe-area-inset-bottom));right:clamp(14px,3vw,30px);width:min(355px,calc(100vw - 28px));z-index:900;animation:scaleIn .3s var(--ease-spring);transform-origin:bottom right}
.cwi{background:#fff;border-radius:18px;box-shadow:0 20px 80px rgba(0,0,0,.32);overflow:hidden;display:flex;flex-direction:column}
.cwh{background:linear-gradient(135deg,#0d1b3e,#1e3a8a);padding:clamp(12px,1.8vw,15px) clamp(14px,2vw,18px);display:flex;justify-content:space-between;align-items:center}
.cwav{width:36px;height:36px;background:linear-gradient(135deg,var(--blue),var(--rose));border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#fff}
.cwn{font-weight:700;font-size:clamp(12px,1.4vw,13.5px);color:#fff}
.cwst{font-size:11px;color:rgba(255,255,255,.5);display:flex;align-items:center;gap:4px;margin-top:1px}
.cwsd{width:6px;height:6px;background:var(--success);border-radius:50%;display:inline-block}
.cwm{flex:1;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:9px;min-height:180px;max-height:clamp(180px,28vh,270px);scroll-behavior:smooth}
.cwm::-webkit-scrollbar{width:3px}.cwm::-webkit-scrollbar-track{background:transparent}.cwm::-webkit-scrollbar-thumb{background:rgba(13,27,62,.1);border-radius:10px}
.cm{max-width:83%;animation:fadeUp .28s ease}.cm.u{align-self:flex-end}.cm.b{align-self:flex-start}
.cb{padding:9px 13px;border-radius:14px;font-size:clamp(12px,1.4vw,13px);line-height:1.55}
.cm.u .cb{background:var(--blue);color:#fff;border-bottom-right-radius:3px}
.cm.b .cb{background:#f0f4ff;color:var(--navy);border-bottom-left-radius:3px}
.cty{display:flex;gap:4px;align-items:center;padding:9px 13px;background:#f0f4ff;border-radius:14px;border-bottom-left-radius:3px}
.td{width:7px;height:7px;background:var(--muted);border-radius:50%;animation:pulse 1.2s ease-in-out infinite;display:inline-block}
.td:nth-child(2){animation-delay:.2s}.td:nth-child(3){animation-delay:.4s}
.cqr{padding:7px 13px;display:flex;gap:5px;flex-wrap:wrap;border-top:1px solid rgba(0,0,0,.05)}
.qrb{background:rgba(13,27,62,.05);border:1px solid rgba(13,27,62,.09);color:var(--navy);padding:4px 11px;border-radius:100px;font-size:11px;font-weight:600;cursor:pointer;transition:all .2s}
.qrb:hover{background:rgba(26,86,219,.12);border-color:var(--blue);color:var(--blue)}
.cia{padding:clamp(9px,1.3vw,11px) 13px;border-top:1px solid rgba(0,0,0,.07);display:flex;gap:7px}
.cin{flex:1;border:1.5px solid rgba(13,27,62,.1);border-radius:7px;padding:8px 11px;font-family:'DM Sans',sans-serif;font-size:16px!important;color:var(--navy);outline:none;transition:border-color .2s}
.cin:focus{border-color:var(--blue)}
.cse{background:var(--blue);color:#fff;border:none;border-radius:7px;padding:8px 13px;cursor:pointer;font-weight:700;font-size:13px;transition:all .2s}
.cse:hover{background:#1e40af}.cse:disabled{opacity:.5;cursor:not-allowed}

/* ═══════════════ FOOTER ═══════════════ */
footer{background:#04091a;padding:clamp(36px,6vw,58px) var(--px) clamp(20px,3vw,30px)}
.fti{max-width:var(--max-w);margin:0 auto}
.ftt{display:grid;grid-template-columns:1.6fr 1fr 1fr;gap:clamp(24px,4vw,56px);padding-bottom:clamp(28px,4vw,44px);border-bottom:1px solid rgba(255,255,255,.07)}
.fbp{font-size:clamp(12px,1.4vw,13.5px);line-height:1.72;color:rgba(255,255,255,.4);margin-top:14px;max-width:300px}
.fdmw{color:var(--steel-light);font-weight:600;font-size:clamp(10px,1.2vw,11.5px);margin-top:11px}
.fct{font-weight:700;font-size:11px;letter-spacing:.15em;text-transform:uppercase;color:var(--blue-light);margin-bottom:18px}
.fl{list-style:none;display:flex;flex-direction:column;gap:9px}
.fl a{color:rgba(255,255,255,.42);text-decoration:none;font-size:clamp(12px,1.4vw,13.5px);cursor:pointer;display:inline-block;transition:color .25s,transform .25s var(--ease-spring)}
.fl a:hover{color:var(--blue-light);transform:translateX(3px)}
.fco{display:flex;gap:10px;align-items:center;margin-bottom:9px;font-size:clamp(12px,1.4vw,13px);color:rgba(255,255,255,.42)}
.fco-icon{color:var(--blue-light);flex-shrink:0;display:flex;align-items:center}
.ftb{display:flex;justify-content:space-between;align-items:center;padding-top:22px;font-size:clamp(10px,1.2vw,11.5px);color:rgba(255,255,255,.2)}

/* ═══════════════════════════════════════════════
   RESPONSIVE SYSTEM
   Breakpoints:
   1280px  Large laptop / small desktop
   1024px  Laptop / iPad landscape
    768px  Tablet portrait / large phone landscape
    640px  Large phone / small tablet
    480px  Phone
    390px  Small phone (iPhone SE, Galaxy A)
    360px  Smallest phones
   1440px+ Large desktop
   1920px+ Ultra-wide
   + touch, reduced-motion, print
═══════════════════════════════════════════════ */

/* ── Large laptop 1280px ── */
@media(max-width:1280px){
  .hi{gap:clamp(28px,4vw,48px)}
  .ftt{gap:clamp(20px,3vw,40px)}
  .ab-g{gap:clamp(24px,4vw,48px)}
  .why-g{gap:clamp(24px,4vw,48px)}
}

/* ── Laptop / iPad landscape 1024px ── */
@media(max-width:1024px){
  .why-vis{position:static;padding-top:0}
  .nl li a{padding:8px 10px;font-size:11px}
  .srv-g{grid-template-columns:repeat(3,1fr);gap:14px}
  .te-g{grid-template-columns:repeat(3,1fr);gap:14px}
  .br-g{grid-template-columns:repeat(2,1fr)}
  .avail-g{grid-template-columns:1fr 1fr}
}

/* ── Tablet portrait / large phone landscape 768px ── */
@media(max-width:768px){
  :root{--hdr-h:54px;--sp:clamp(40px,7vw,60px);--px:clamp(16px,4vw,28px)}
  .header-wrap{height:54px}
  .hi{grid-template-columns:1fr;gap:clamp(28px,4vw,40px);padding:calc(var(--hdr-h) + 32px) var(--px) 56px}
  .hcardw{display:none}
  .ab-g,.why-g,.ct-g{grid-template-columns:1fr;gap:clamp(24px,4vw,36px)}
  .ab-iw{height:clamp(280px,50vw,420px)}
  .ab-stats{grid-template-columns:repeat(3,1fr)}
  .mv-g{grid-template-columns:1fr 1fr}
  .vg,.srv-g,.te-g{grid-template-columns:repeat(2,1fr)}
  .jg,.br-g,.avail-g{grid-template-columns:1fr 1fr}
  .jobs-hdr{flex-direction:column;align-items:flex-start}
  .ftt{grid-template-columns:1fr 1fr;gap:clamp(20px,3vw,32px)}
  .ftb{flex-direction:column;gap:7px;text-align:center}
  .nl{display:none!important}.ncta{display:none!important}.nav-divider{display:none}
  .hbg{display:flex!important}
  .cta-i{flex-direction:column;text-align:center;align-items:center}
  .mmenu{left:10px;right:10px}
  .tb{padding:0 clamp(12px,2vw,16px);font-size:10px}
  .sec{padding:clamp(40px,6vw,60px) var(--px)}
}

/* ── Large phone / small tablet 640px ── */
@media(max-width:640px){
  :root{--hdr-h:52px;--px:clamp(14px,4vw,20px)}
  .header-wrap{height:52px}
  .tb{display:none}
  .vg,.srv-g,.te-g{grid-template-columns:1fr}
  .jg,.br-g,.avail-g,.mv-g{grid-template-columns:1fr}
  .ftt{grid-template-columns:1fr}
  .cfr{grid-template-columns:1fr}
  .cf{padding:clamp(18px,5vw,26px)}
  .mob{padding:16px}.moh{padding:16px 16px 0}
  .moba2{flex-direction:column}
  .moba2 .btn,.moba2 .bod{width:100%;justify-content:center}
  .hstats{gap:12px}
  .nlt-sub{display:none}
  .hh1{font-size:clamp(28px,7vw,40px)}
  .tw{left:14px;right:14px;bottom:calc(76px + env(safe-area-inset-bottom))}
  .tst{max-width:100%}
  .ab-iw{height:clamp(240px,55vw,360px)}
  .ab-stats{grid-template-columns:repeat(3,1fr)}
  .sec{padding:clamp(36px,7vw,52px) var(--px)}
  .jobs-fl{gap:6px}
  .ct-g{grid-template-columns:1fr}
}

/* ── Phone 480px ── */
@media(max-width:480px){
  :root{--hdr-h:50px;--px:14px}
  .header-wrap{height:50px}
  .hh1{font-size:clamp(26px,8vw,36px)}
  .hbtns{flex-direction:column;align-items:flex-start}
  .hbtns .btn{width:100%;justify-content:center}
  .hsn{font-size:20px}.hstats{gap:10px}
  .cf{padding:16px 14px;border-radius:14px}
  .mob{padding:14px}.moh{padding:14px 14px 0}.moht{font-size:18px}
  .btn{font-size:12px;padding:10px 18px}
  .bsub{font-size:12px;padding:12px}
  .cft{font-size:19px}
  .why-item{flex-direction:column;gap:10px}.wi{width:40px;height:40px}
  .wfl{flex-wrap:wrap}.wsc{min-width:calc(50% - 5px)}
  .jci{height:clamp(140px,42vw,180px)}
  .mmenu{left:6px;right:6px;border-radius:10px}
  .mmenu a{font-size:13px;padding:12px 14px}
  .flb{width:46px;height:46px}
  .jobs-fl{gap:5px}.fbtn{font-size:10px;padding:5px 10px}
  .nlt-name{font-size:13px}
  .ab-iw{height:clamp(200px,50vw,300px)}
  .ab-stats{grid-template-columns:repeat(3,1fr);gap:8px}
  .ab-stat{padding:10px 6px}
  .ab-stat-n{font-size:18px}
  .ab-stat-l{font-size:9px}
  .mv-g{grid-template-columns:1fr}
  .avail-c{padding:16px}
  .avail-t{font-size:14px}
  .avail-list li{font-size:13px}
  .srv-t{font-size:16px}
  .bc-ta{flex-direction:column}
  .hbadge{font-size:9px;padding:4px 10px}
}

/* ── Small phone 390px ── */
@media(max-width:390px){
  :root{--px:12px}
  .hh1{font-size:clamp(24px,8.5vw,30px)}
  .nlt-name{font-size:12px}
  .nli{width:28px;height:28px;font-size:11px}
  .hbtns .btn{font-size:11px;padding:9px 14px}
  .sec{padding:clamp(30px,7vw,40px) var(--px)}
  .ab-stats{gap:6px}
  .ab-stat-n{font-size:16px}
  .cta-t{font-size:clamp(18px,6vw,28px)}
  .mmenu a{font-size:12px;padding:11px 12px}
  .tc::before{font-size:60px}
  .ftt{gap:clamp(16px,5vw,24px)}
}

/* ── Smallest phones 360px ── */
@media(max-width:360px){
  :root{--px:10px}
  .hh1{font-size:clamp(22px,9vw,28px)}
  .hsub{font-size:13px}
  .hstats{flex-wrap:wrap;gap:8px}
  .hsdiv{display:none}
  .bsm{font-size:11px;padding:8px 12px}
  .nav-logo-img{height:30px}
  .header-wrap{height:48px}
  :root{--hdr-h:48px}
  .ab-stats{grid-template-columns:repeat(3,1fr);gap:5px}
}

/* ── Large desktop 1440px+ ── */
@media(min-width:1440px){
  :root{--px:64px;--max-w:1320px}
  .srv-g{grid-template-columns:repeat(3,1fr)}
  .te-g{grid-template-columns:repeat(3,1fr)}
}

/* ── Ultra-wide 1920px+ ── */
@media(min-width:1920px){
  :root{--max-w:1500px;--px:80px}
}

/* ── Touch devices: disable desktop-only hover effects ── */
@media(hover:none) and (pointer:coarse){
  .jc:hover{transform:none;box-shadow:0 4px 22px rgba(0,0,0,.07)}
  .srv-c:hover{transform:none;border-color:rgba(255,255,255,.07)}
  .tc:hover{transform:none}
  .why-item:hover{transform:none;background:transparent;border-color:rgba(255,255,255,.06)}
  .brc:hover{transform:none;box-shadow:none}
  .ci:hover{background:transparent;border-color:transparent}
  .ab-iw:hover img{transform:none}
  .hji:hover{transform:none}
  .btn:hover{transform:none}
  .bsub:hover{transform:none}
}

/* ── Reduced motion ── */
@media(prefers-reduced-motion:reduce){
  *{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}
  html{scroll-behavior:auto}
}

/* ── Print ── */
@media print{
  #spb,.flb,.cw,.tw,.header-wrap{display:none!important}
  body{background:white;color:black}
  .hero{min-height:0;padding:20px 0}
  .ab-iw{height:300px}
  .mo{box-shadow:none;border:1px solid #ccc}
}
</style>
</head>
<body>
<div id="root"></div>
<script type="text/babel">
const{useState,useEffect,useRef,useCallback}=React;
const LOGO_SRC="data:image/png;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/4gHYSUNDX1BST0ZJTEUAAQEAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADb/2wBDAAUDBAQEAwUEBAQFBQUGBwwIBwcHBw8LCwkMEQ8SEhEPERETFhwXExQaFRERGCEYGh0dHx8fExciJCIeJBweHx7/2wBDAQUFBQcGBw4ICA4eFBEUHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh7/wAARCABJALgDASIAAhEBAxEB/8QAHAAAAQUBAQEAAAAAAAAAAAAAAAEFBgcIBAID/8QAQhAAAQMDAwIDBQQGBgsAAAAAAQIDBAAFEQYSIQcxE0FRFCJhcYEICXa0FTdSkaGxFjJCcsHwFxgjJCYnM1ZmkuH/xAAbAQEAAwEBAQEAAAAAAAAAAAAAAQMFAgQGB//EACwRAAEEAQIDCAIDAQAAAAAAAAEAAgMRBBIhBTFBExQiMjNhkaFRcUKx8BX/2gAMAwEAAhEDEQA/AJ993wc9GLv+Invy8atG/Ss4/d7fqXu/4ie/LRq0ae9XT+oVxH5Qig0hOKYtbaptek7I5dLo8EoSMIbTytxXklI/ziq2tLzTRuj3tY0ucaCfScedfJ2VHa/6r7Tf95YFZN1d1X1tqy4mLanX7fFcVsaiwwS4r5qHvE/LArzF6P8AUi6xhOkRAFrG4JmSsL+oySPrWqOE6ADPIG+yxjxgyEjHjLlrZt1pxO5txKx6pOa95rGdzsnUPQDqHlt3O2oSfdeZcKmifmkkfQ1evQfXeoNVRXod4gF0xUAme2MJUT2SoftefFVZPDTFH2rHhzVdi8U7aTspGFrlbFLSUCs1ayWg0UURAooooiKDSGg0RL2ooooiKOaKKIikzS0CiIooooizh93sf+S93/ET35aNWjjWcvu+Rjozdx/5E/8Al41aNq7I9QrhnlC8uKCUKUo4AGSTWVesd/kar1AsxlqcjocDMRof2huwD81Hn91aK6kzlW3Qt5mJUUqREXtPoSMf41QXQ22N3XXsBT6Q41GQqSQRkFSRhJ+hIP0rS4WBGx85/jyWHxdxlezHH8lbnSXp5btIWhuQ+wh+8OoCnn1jJRn+wn0A/jT9G1ppuRff0K1cUGZu2AbTtKv2QrsTUhWkFJSexGKqGBoC1xdXNzV6kirYalBxDO4BwqCshBOfXisbJmlkfqO5JX1HDMPEEbmvJFDahzPurckR2JTCmH20utLGFIUkEKHoQa+Fntdvs8JMO2xGosdJJDbacAZ5pp1HrKwaecSzcpyW3lDPhoQVqx6kDtSTNRw7ho+43WyTW3vCjOLStHdCgkkZB7H51BkAttqsYkh0vLdjsDW2/upGk5NeqrDRvUe1x9PQxqC6LXPcKt58IqxzxnaMCrHgTI82K3JivIeZcTuStByCKhkgcLC7yMSXGcRI2ul9F0UUZortedFFFFERzRRRREmCCeaBS96KIiiiiiIoooFERRSZooizn932B/oYu34he/Lxq0ZWcfu9uOi93z/3E9+WjVo6rp/UKrZ5Qo11QhLn6AvUZsEqVEWQB8Bn/CqM+z/cY1v13GYeWECWwtpGTgbv6wH1xitKPIStCkLAKVAgg+YrJXVGyyNG6pWzG3tpQ+H4Lg9N2Rg+o7fStLhjmyRyQONWsbijHsmjnYLpatuUlqJBflPLCW2m1LUfgBWe9DNOXnqDBAVvSZXtLgI7bSV/zFdmpepc6+aOiW9Uf2eQ62PbVZ/rEeSfge5qXdD9NSIbLl/moLa30bI6FDB2eavhmvm5rfMGNPLmv0fAjPD+GyZEop0gpoPNfKwSLPbte6h/pQWESnHAqO5JTlPh5PAzwONtcNiDDszW0yzoWm0LhuBJSMIUrb5D95+RqQ9SNWaDtlwbg3+Eq5zRz4TEfxVtj4nIx8s066d1DpG46Tly7Shr9HR2Vqkxks7VJSEkkFHrgfWvScOUNDiPD+aWP/3McktB8RABF7Cq5fCh+grjo2PoVxi5KhokYX4yHUArV6Y9fKpL0Qakt6Q3OhaGFyXFRwr9jj+Gc1FpWuOlK3IYVY3HgFbUrTb/AHWeeNx7fHHNTq+6305pyFbnpLq0RJiNzC2WtyAkAd8dhyK7bgzsc0Ob9KnL41izsf2ZPiNmzdfr5Ut4o+VQ3SfUbT+o7mq2xPa2JQyUIks+H4gAzlPPpzzivhqPqfpyzXNdt2T58ls/7YQ45cDX945FXd3l1adJtZXe4dOrUKU5oyaY7HqqzXiyqu8KYgxEAl1SxtLeBk7ge1RRzrHpMTFMpRc1sJVtVKTFPgg/POf4VDYJHEgNOyOyoWgEu5qxt2O5o3D1FU71p10LeLIm03Cc0HlJkqcjghLrR8s+Z78U4abvce7dVS5HvlySldvD4gOslLYQUp75OAfeB7ZzVndX6NZ5b/SqOcztOzG5sfatPNGar259XNJwbguGlyZLDSil56OxvbbI45Of5U9XjW9ktummdQqeckwHlpbQthG45OfLIx25qswSivCd1aMuE3ThspTmkzVf2vqzpife2LW2JzfjqCWZDrG1pZJwMEnPfjOK7NS9SbDYryq1yG5sh5sAvKjMb0s5/aOanu011pNoMyAt1ahSmoor4wpLcuI3JZJLbiQpJIxwfhX2BqlegG90h4opaKKVnH7vfjovd+c/8RPflo1aNHes4fd6nPRe7/iJ78tGrR/yq2f1CuI/KF83M7VY74rNNwtWotR3Y/7tPuLjTig0twKUEc+RPCa0yU5ryltCeAMD4V5ZI9fWlqcO4kcEuIYHE/nossaw0VrGzLaddtD64u0KLkQlwg+iscipx0S1vqC76mRZbpNMhgRlrCXGwHAU4Aye/nV4KCQMnyqB2DqT0+usNd5N0t9uSl92Kh2etthbvhqCVFG45KdxAzXuimjjgMQjH7WRnvys3KGRJKf10r2UNst5tmjOp+pDq1KmHZpDkKWtrcC3k5SD9U/+vwrm084brK1/qO1RXI9lftzyWVlO0Oq8MkkD95+tWZd9Q9P5dvL93venJENt8sb5MlpTaXQMlGScbsc4712Jv2jmQxak3ezN+0Rw4xG9obHiMkEhSU55QQFHI4wDVvehV1uQB7bLwjBINathZH53VX2Blj/VwnSEtI3qbcWSB3IWMH58CuS5q8W3dLmXRvS8pG8KGcjcgnNWpB1JoWTBbjwb5YXorwc2NtSWihYbGXMAHB2jk+nnTc1rfQK7k5DXcLS2zAbZcbluOtBgeINyAhWe5Az8qkZniJrmSfkUoOB4QL5AD4NqOarCW+vumkowkuRl9h3Phu//ACoHZlL0/fb1b75rS46ZmGStYSmMlxMlBPuqCiM+vHarwl6q0I0uFPl6gsCFvtlyI+7KaClo7FSFE8jnHFM/VXVmkNMC0K1BaV3Z24uqbgtMQ0yHFFKCtRAPkBzmkeZpAaRtVf7ZRJgF51A9b/26g9r06uf0x1JO0xeJ9ycuK0uFMiL4JWUOBTmAO+5O4cd+1O2lupGhrbo2JbpYU3IYbDT0L2UlZWO/HY5Pqal+kuo2h77arPJt98gRxdm98CK+4ll5wAlOA2Tnukjj0r6qu/Txy5XCSbjpxU22jfNcLrPiRh+0s90+XJrk5LX2JAed7LsYZjoxkXVbhQfrvIZlW7SEyOhTbTs9CkJcRtUAduAQexrnkx5Evr1qGHDcKH3rGpLfOAFFDYFTW+a+0M2izq9th3lNyuibdFMQokBL555IPu4AyT5V7uWutExYMy9wZ8G7ORHm40k21aH3kKWoJSlW05Az6+lGZWlmmuh+ypfha36ieo+lXfTvWemtL6Pm2DUzDka6suOJkMLYJU/nt8DxxTPOgz4PQPdOaeZ9pu6XmWljaUtnIAq67dcNE6kuj6IMyyXa4QTtfS2tt52OfRWMlPNccPWum7va9RS/CW5D0/Jcjy1PtJCCttIUrZk4OM4zxzVnfQHamt3uzv8A0q+4OLdLnbAUNv7UM6zstR7NoxLDaGwiYylISkcDCeB8KaeqNzslp1ZcrjZb7JteoGUJD0ZxgqZmjjj+XcYq0LZq7R14tsOUu521PirS2hh95ve26UBYbIycLCeceleHNS9OZ9vd1A5fNNyYkRwNuTVSGloaX5JK88H0FcR5emrHK/tdS4JdqLTV19BPOj5su46Yt06cx7PJfjocdbxjaojninaua2y4k+C1MgSWZMV5IW08ysKQtJ7EEcEV0ivETZtaTBTQECiloqF0s3/d6fqWu/4ie/LRq0h5Vm77vT9S93/ET35aNWkKsm85XDPKEUUHsKKrXS5roy9JtsmNHe8B51lSEO7d2xRBAVjIzjvVAP8A2akPabj2Z3UrbgYt3siHVwNxC1yfHddHv8KUMI+A9a0RRUqFmi+9Ar6dTw4Nkm26NZjIm3F2Q7CStpp1xCGmmgzuG7ahJ97I5OakTf2eLcbLfbe/e1vPTrRGtVvlGMPFhNtIAVyT729WSoDbwSKvWiiKgnPs6tzGIz0/UgRcDcC/LcgwRHacjqZ8FcdCAo7ApIGVZPyrqndAGpN8m3I3xkNyLmqcmMYIU2hKIxYjt4K8EN53fHAGBV50lQlLK1z+z/qWPd7PY7Ztk2dtECPPmvlopW0ytTji0JOVtKKyPdBIUDyeMVc3UDpZatcaysN31ApqVarRGebFtW0drrjmBvKgRgAJHGKsSiiKjbr9ny3ydffpmHdGolkU5FdVbExTlox04QlpYWEoT58pJBzg81FtSfZ3vrNkkMW2+t3F95AtzG2KiOpqK7I8V915W4+M5jgdu3atN0VKUqItH2ffDuCJ111Ml1xT0x99EKAIze96MY6C0kKPh7EHI75VzTn0o6IRdFtzHJ1xh3SY5GajRHhBKQwlvJQopWtYUoE58h6Dmrkooiq7ov0rk9P5NxkP31qf7UgNtMsRSwyyApSioJUtZ3KKskAhPoBUbg9ENWRrDftPnqQhVpvbz78lgWdIUVurClHf4me2R/nFXpS0KKlbt0AtFxu+pJj16mNR7tCEeNHaQAIbngoaW8OfeUoIHkOCR55pmR9nia3pk21vVMMS3JTLrj5tqyna02pDe0eNuStO5R3BWOcYxWg/MUGlpQTVpGz/AKA0zbrN7U5K9ijoZL7gAU4UjG4gcZPenWig1CkJfOivIoopX//Z";
const Icon={
  Phone:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 10.81 19.79 19.79 0 01.5 2.18 2 2 0 012.5.5h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.5a16 16 0 006.59 6.59l1.36-1.34a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>),
  Mail:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>),
  Globe:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>),
  MapPin:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>),
  Briefcase:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg>),
  DollarSign:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>),
  Clock:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/></svg>),
  User:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>),
  Target:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>),
  TrendingUp:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><polyline points="23,6 13.5,15.5 8.5,10.5 1,18"/><polyline points="17,6 23,6 23,12"/></svg>),
  Heart:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>),
  Shield:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>),
  Award:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21,13.89 7,23 12,20 17,23 15.79,13.88"/></svg>),
  Star:({s=16,c='currentColor',filled=false})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill={filled?c:'none'} stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/></svg>),
  ArrowRight:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>),
  Building:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M15 3v18M3 9h18M3 15h18"/></svg>),
  CheckCircle:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22,4 12,14.01 9,11.01"/></svg>),
  MessageCircle:({s=20,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>),
  X:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>),
  Certificate:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>),
  AlertCircle:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>),
  AlertTriangle:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>),
  Info:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>),
  RefreshCw:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><polyline points="23,4 23,10 17,10"/><polyline points="1,20 1,14 7,14"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg>),
  Wifi:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M5 12.55a11 11 0 0114.08 0"/><path d="M1.42 9a16 16 0 0121.16 0"/><path d="M8.53 16.11a6 6 0 016.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>),
  Database:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4.03 3-9 3S3 13.66 3 12"/><path d="M3 5v14c0 1.66 4.03 3 9 3s9-1.34 9-3V5"/></svg>),
  Users:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>),
  Settings:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>),
  Search:({s=16,c='currentColor'})=>(<svg width={s} height={s} viewBox="0 0 24 24" fill="none" stroke={c} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>),
};
const API_BASE=(window.location.hostname==='localhost'||window.location.hostname==='127.0.0.1')?`http://${window.location.host}`:window.location.origin;
const api={
  async get(path,ms=8000){try{const c=new AbortController();const t=setTimeout(()=>c.abort(),ms);const r=await fetch(`${API_BASE}${path}`,{signal:c.signal});clearTimeout(t);if(!r.ok){const j=await r.json().catch(()=>({}));throw Object.assign(new Error(j.error||`HTTP ${r.status}`),{status:r.status});}return r.json();}catch(e){if(e.name==='AbortError')throw Object.assign(new Error('Request timed out.'),{code:'TIMEOUT'});if(e instanceof TypeError)throw Object.assign(new Error('Unable to connect to server.'),{code:'NETWORK'});throw e;}},
  async post(path,data,ms=12000){try{const c=new AbortController();const t=setTimeout(()=>c.abort(),ms);const r=await fetch(`${API_BASE}${path}`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data),signal:c.signal});clearTimeout(t);return r.json().catch(()=>({success:false,error:'Invalid response.'}));}catch(e){if(e.name==='AbortError')throw Object.assign(new Error('Request timed out.'),{code:'TIMEOUT'});if(e instanceof TypeError)throw Object.assign(new Error('Unable to connect to server.'),{code:'NETWORK'});throw e;}}
};
const EMAIL_RE=/^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const PHONE_RE=/^[\+\d\s\-\(\)]{7,20}$/;
function validateContactForm(f){const e={};if(!f.fname?.trim())e.fname='First name is required.';if(!f.lname?.trim())e.lname='Last name is required.';if(!f.email?.trim())e.email='Email address is required.';else if(!EMAIL_RE.test(f.email.trim()))e.email='Invalid email format.';if(!f.phone?.trim())e.phone='Phone number is required.';else if(!PHONE_RE.test(f.phone.trim()))e.phone='Invalid phone number.';if(!f.type?.trim())e.type='Please select your classification.';return e;}
function validateApplyForm(f){const e={};if(!f.fname?.trim())e.fname='First name is required.';if(!f.lname?.trim())e.lname='Last name is required.';if(!f.email?.trim())e.email='Email address is required.';else if(!EMAIL_RE.test(f.email.trim()))e.email='Invalid email format.';if(!f.phone?.trim())e.phone='Phone number is required.';else if(!PHONE_RE.test(f.phone.trim()))e.phone='Invalid phone number.';return e;}
const STATIC_JOBS=[
  {id:1,title:'Bartender',category:'Hospitality',location:'The Oasis at Death Valley, USA',jobType:'Full-time',salary:'USD 2,500–3,200/mo',status:'Hiring',imageUrl:'https://images.unsplash.com/photo-1574096079513-d8259312b785?w=600&q=80',description:"The Oasis at Death Valley is situated in a lush, spring-fed desert oasis. Skilled bartenders who can deliver exceptional guest experiences in a world-class resort.",requirements:["2+ years bartending experience","Knowledge of cocktails and wine","Excellent English communication","OFW-ready documents (passport, NBI, medical)","Willingness to be deployed immediately"]},
  {id:2,title:'Endoscopy Nurse',category:'Healthcare',location:'International Hospital, Middle East',jobType:'Full-time',salary:'USD 3,000–4,500/mo',status:'Hiring',imageUrl:'https://images.unsplash.com/photo-1551190822-a9333d879b1f?w=600&q=80',description:'Responsible for assisting with endoscopic procedures, providing high-quality patient care before, during, and after procedures in a JCI-accredited international facility.',requirements:["BSN with valid PRC license","2+ years endoscopy or surgical nursing","BLS/ACLS certification preferred","Strong clinical assessment skills","Adaptable to multicultural workplace"]},
  {id:3,title:'BioProcess Engineer',category:'Engineering',location:'Global Manufacturing Facility, Europe',jobType:'Full-time',salary:'USD 4,000–6,000/mo',status:'Hiring',imageUrl:'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=600&q=80',description:'Execute manufacturing tasks according to production schedules in a cutting-edge bioprocessing facility with GMP standards required.',requirements:["BS/MS in Chemical or Bioprocess Engineering","2+ years pharma/biotech manufacturing","GMP documentation experience","Bioreactor operations proficiency","Strong analytical skills"]},
  {id:4,title:'Housekeeping Aid',category:'Hospitality',location:'Luxury Resort, Caribbean',jobType:'Full-time',salary:'USD 1,800–2,200/mo',status:'Hiring',imageUrl:'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600&q=80',description:'Maintain the highest standards of cleanliness and comfort at an internationally acclaimed resort. Immediate deployment available for qualified candidates.',requirements:["Housekeeping or hotel experience preferred","Attention to detail and time management","Physical fitness for active role","Basic English communication","Professional and courteous attitude"]}
];
const BRANCHES=[
  {name:"Cagayan de Oro (Main)",addr:"No. 82 Door C Gordiel Bldg., Corrales Ave., corner J.R. Borja Street, Cagayan De Oro City",main:true,map:"https://maps.google.com/?q=Corrales+Ave+Cagayan+de+Oro"},
  {name:"Tubod, Lanao del Norte",addr:"Stall no.2, 2F, AAQ Bldg., Crossing Tubod, Lanao Del Norte",main:false,map:"https://maps.google.com/?q=Crossing+Tubod+Lanao+del+Norte"},
  {name:"Bayugan, Agusan Del Sur",addr:"2F, QuireQuire Bldg., P-3, Taglatawan, Bayugan City, Agusan Del Sur",main:false,map:"https://maps.google.com/?q=Bayugan+City+Agusan+del+Sur"},
  {name:"Talisay, Cebu",addr:"Dor #2 and #3, 2F Gee Ann Square Mall, Nonoc Tabunok, Talisay City, Cebu",main:false,map:"https://maps.google.com/?q=Gee+Ann+Square+Mall+Talisay+Cebu"}
];
async function askAI(messages){try{const r=await fetch('https://api.anthropic.com/v1/messages',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({model:'claude-sonnet-4-20250514',max_tokens:1000,system:`You are JC Assistant for The JobConnections International Manpower Services, Inc. — DMW-licensed (DMW-614-LB-05152025-R) Philippines. Jobs: Bartender (USA $2,500-3,200/mo), Endoscopy Nurse (Middle East $3,000-4,500/mo), BioProcess Engineer (Europe $4,000-6,000/mo), Housekeeping Aid (Caribbean $1,800-2,200/mo). Contact: +63 883 238 7377 | contact@thejobconnections.xyz | Mon-Fri 8AM-9PM. Branches: Cagayan de Oro (main), Tubod Lanao, Bayugan Agusan del Sur, Talisay Cebu. Be concise, warm, professional.`,messages})});if(!r.ok)throw new Error(`API ${r.status}`);const d=await r.json();return d.content?.[0]?.text||"Please call +63 883 238 7377!";}catch(e){if(e instanceof TypeError)throw new Error('Unable to connect to server.');throw e;}}
function useToasts(){const[toasts,setToasts]=useState([]);const add=useCallback((msg,type='info')=>{const id=Date.now();setToasts(p=>[...p,{id,msg,type}]);setTimeout(()=>setToasts(p=>p.filter(t=>t.id!==id)),4800);},[]);const remove=useCallback(id=>setToasts(p=>p.filter(t=>t.id!==id)),[]);return{toasts,add,remove};}
function useReveal(){useEffect(()=>{const obs=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('v')}),{threshold:0.08,rootMargin:'0px 0px -30px 0px'});document.querySelectorAll('.rv,.rvl,.rvr,.rvc').forEach(el=>obs.observe(el));return()=>obs.disconnect();});}
function Counter({target,suffix=''}){const[v,setV]=useState(0);const ref=useRef();const done=useRef(false);useEffect(()=>{const obs=new IntersectionObserver(([e])=>{if(e.isIntersecting&&!done.current){done.current=true;const dur=1800,st=Date.now();const tick=()=>{const p=Math.min((Date.now()-st)/dur,1);setV(Math.floor((1-Math.pow(1-p,3))*target));if(p<1)requestAnimationFrame(tick);else setV(target)};tick();}},{threshold:.5});if(ref.current)obs.observe(ref.current);return()=>obs.disconnect();},[target]);return <span ref={ref}>{v}{suffix}</span>;}
function ScrollBar(){const[w,setW]=useState(0);useEffect(()=>{let raf;const fn=()=>{cancelAnimationFrame(raf);raf=requestAnimationFrame(()=>{const el=document.documentElement;setW(Math.min(Math.max((el.scrollTop/Math.max(el.scrollHeight-window.innerHeight,1))*100,0),100));});};window.addEventListener('scroll',fn,{passive:true});return()=>{window.removeEventListener('scroll',fn);cancelAnimationFrame(raf);};},[]);return <div id="spb" style={{width:w+'%'}}/>;}
function Toasts({toasts,remove}){const m={success:<Icon.CheckCircle s={16} c="var(--success)"/>,error:<Icon.AlertCircle s={16} c="var(--error)"/>,warning:<Icon.AlertTriangle s={16} c="var(--warning)"/>,info:<Icon.Info s={16} c="var(--blue-light)"/>};return(<div className="tw">{toasts.map(t=>(<div key={t.id} className={`tst ${t.type==='success'?'ok':t.type==='error'?'er':t.type==='warning'?'warn':''}`}><span>{m[t.type]||m.info}</span><span style={{flex:1}}>{t.msg}</span><span className="tst-close" onClick={()=>remove(t.id)}><Icon.X s={13}/></span></div>))}</div>);}
function Field({label,required,error,children}){return(<div className="fg"><label>{label}{required&&<span className="req-star">*</span>}</label>{children}{error&&(<div className="fg-hint"><Icon.AlertCircle s={13} c="#dc2626"/><span>{error}</span></div>)}</div>);}
function Alert({type='er',msg}){if(!msg)return null;const cfg={er:{I:Icon.AlertCircle,c:'#dc2626'},ok:{I:Icon.CheckCircle,c:'#16a34a'},warn:{I:Icon.AlertTriangle,c:'#b45309'},info:{I:Icon.Info,c:'#1d4ed8'}};const{I,c}=cfg[type]||cfg.er;return(<div className={`alert ${type}`}><span className="alert-icon"><I s={16} c={c}/></span><span>{msg}</span></div>);}
function JobModal({job,onClose,onApply}){useEffect(()=>{document.body.style.overflow='hidden';return()=>{document.body.style.overflow=''}},[]);return(<div className="mov" onClick={e=>e.target===e.currentTarget&&onClose()}><div className="mo"><div className="moh"><div><span className="moba">{job.category}</span><div className="moht">{job.title}</div></div><button className="mox" onClick={onClose}><Icon.X s={15}/></button></div><div className="mob"><img src={job.imageUrl} alt={job.title} className="mobi" onError={e=>{e.target.src='https://images.unsplash.com/photo-1521737852567-6949f3f9f2b5?w=600&q=80'}}/><div style={{display:'flex',gap:12,marginBottom:16,flexWrap:'wrap'}}><span style={{fontSize:13,color:'var(--muted)',display:'flex',alignItems:'center',gap:5}}><Icon.MapPin s={13} c="var(--muted)"/>{job.location}</span><span style={{fontSize:13,color:'var(--muted)',display:'flex',alignItems:'center',gap:5}}><Icon.Briefcase s={13} c="var(--muted)"/>{job.jobType}</span><span style={{fontSize:13,color:'var(--blue)',fontWeight:700,display:'flex',alignItems:'center',gap:5}}><Icon.DollarSign s={13} c="var(--blue)"/>{job.salary}</span></div><p className="mobd">{job.description}</p><div className="mobr"><h4>Requirements &amp; Qualifications</h4><ul>{(job.requirements||[]).map((r,i)=><li key={i}>{r}</li>)}</ul></div><div className="moba2"><button className="btn bg" style={{flex:1}} onClick={()=>{onApply(job);onClose();}}>Apply Now <Icon.ArrowRight s={14}/></button><button className="btn bod" onClick={onClose}>Close</button></div></div></div></div>);}
function ApplyModal({job,onClose,addToast}){const[f,setF]=useState({fname:'',lname:'',email:'',phone:'',experience:'',message:''});const[fieldErr,setFieldErr]=useState({});const[globalErr,setGlobalErr]=useState('');const[loading,setLoading]=useState(false);const[done,setDone]=useState(false);const[refId,setRefId]=useState('');useEffect(()=>{document.body.style.overflow='hidden';return()=>{document.body.style.overflow=''}},[]);const ch=e=>{const{name,value}=e.target;setF(p=>({...p,[name]:value}));if(fieldErr[name])setFieldErr(p=>({...p,[name]:''}));if(globalErr)setGlobalErr('');};const sub=async()=>{const errs=validateApplyForm(f);if(Object.keys(errs).length>0){setFieldErr(errs);setGlobalErr('Please fill out all required fields.');return;}setFieldErr({});setGlobalErr('');setLoading(true);try{const res=await api.post('/api/applications',{...f,jobId:job.id,jobTitle:job.title});if(res?.success){setRefId(res.id);setDone(true);addToast(`Application for ${job.title} submitted!`,'success');}else{const msg=res?.error||'Submission failed. Please try again.';if(msg.includes('already applied'))setGlobalErr('You have already applied for this job.');else if(msg.includes('not found'))setGlobalErr('Job not found. The position may no longer be available.');else setGlobalErr(msg);}}catch(e){if(e.code==='TIMEOUT')setGlobalErr('Request timed out. Please try again.');else if(e.code==='NETWORK')setGlobalErr('Unable to connect to server.');else{setDone(true);addToast("Application recorded! We'll follow up within 2–3 days.",'success');}}setLoading(false);};return(<div className="mov" onClick={e=>e.target===e.currentTarget&&onClose()}><div className="mo"><div className="moh"><div><span className="moba">Apply Now</span><div className="moht">{job.title}</div></div><button className="mox" onClick={onClose}><Icon.X s={15}/></button></div><div className="mob">{done?(<div className="fsucc"><span className="fsucc-i"><Icon.CheckCircle s={52} c="var(--success)"/></span><div style={{fontFamily:"'Playfair Display',serif",fontSize:'clamp(18px,4vw,22px)',fontWeight:700,color:'var(--navy)',marginBottom:10}}>Application Received!</div><p style={{color:'var(--muted)',fontSize:14}}>We'll contact you at <strong>{f.email}</strong> within 2–3 business days.{refId&&<span> Ref: <strong>{refId.slice(0,8).toUpperCase()}</strong></span>}</p><button className="btn bg" style={{marginTop:22}} onClick={onClose}>Done</button></div>):(<><div className="mjb"><div style={{width:40,height:40,background:'var(--blue)',borderRadius:9,display:'flex',alignItems:'center',justifyContent:'center',flexShrink:0}}><Icon.Briefcase s={18} c="#fff"/></div><div style={{flex:1,minWidth:0}}><div style={{fontWeight:700,fontSize:14,color:'var(--navy)',overflow:'hidden',textOverflow:'ellipsis',whiteSpace:'nowrap'}}>{job.title}</div><div style={{fontSize:12,color:'var(--muted)'}}>{job.location}</div></div><div className="mjbsal">{job.salary}</div></div>{globalErr&&<Alert type="er" msg={globalErr}/>}<div className="cfr"><Field label="First Name" required error={fieldErr.fname}><input name="fname" value={f.fname} onChange={ch} placeholder="Juan" className={fieldErr.fname?'er':''} autoComplete="given-name"/></Field><Field label="Last Name" required error={fieldErr.lname}><input name="lname" value={f.lname} onChange={ch} placeholder="dela Cruz" className={fieldErr.lname?'er':''} autoComplete="family-name"/></Field></div><Field label="Email Address" required error={fieldErr.email}><input name="email" type="email" value={f.email} onChange={ch} placeholder="juan@example.com" className={fieldErr.email?'er':''} autoComplete="email"/></Field><Field label="Phone Number" required error={fieldErr.phone}><input name="phone" type="tel" value={f.phone} onChange={ch} placeholder="+63 9XX XXX XXXX" className={fieldErr.phone?'er':''} autoComplete="tel"/></Field><Field label="Years of Experience"><input name="experience" value={f.experience} onChange={ch} placeholder="e.g. 3 years in hospitality"/></Field><Field label="Cover Message"><textarea name="message" value={f.message} onChange={ch} placeholder="Tell us why you're a great fit..."/></Field><button className="bsub" onClick={sub} disabled={loading}>{loading?<><div className="spn"/><span>Submitting...</span></>:<>Submit Application <Icon.ArrowRight s={14} c="#fff"/></>}</button></>)}</div></div></div>);}
const QRS=["What jobs are open?","How do I apply?","Where are your offices?","What's the salary?"];
function ChatWidget({onClose}){const[msgs,setMsgs]=useState([{role:'assistant',text:"Hi! I'm JC Assistant. Ask me about job openings, requirements, salaries, or how to apply!"}]);const[inp,setInp]=useState('');const[loading,setLoading]=useState(false);const[chatErr,setChatErr]=useState('');const endRef=useRef();useEffect(()=>{endRef.current?.scrollIntoView({behavior:'smooth'})},[msgs]);const send=async(text)=>{const t=(text||inp).trim();if(!t||loading)return;setInp('');setChatErr('');const nm=[...msgs,{role:'user',text:t}];setMsgs(nm);setLoading(true);try{const reply=await askAI(nm.map(m=>({role:m.role==='assistant'?'assistant':'user',content:m.text})));setMsgs(p=>[...p,{role:'assistant',text:reply}]);}catch(e){setChatErr('Unable to connect.');setMsgs(p=>[...p,{role:'assistant',text:"Having trouble connecting. Please call +63 883 238 7377!"}]);}setLoading(false);};return(<div className="cw"><div className="cwi"><div className="cwh"><div style={{display:'flex',alignItems:'center',gap:10}}><div className="cwav">JC</div><div><div className="cwn">JC Assistant</div><div className="cwst"><span className="cwsd"/>Online now</div></div></div><button onClick={onClose} style={{background:'rgba(255,255,255,.1)',border:'none',color:'white',width:28,height:28,borderRadius:'50%',cursor:'pointer',display:'flex',alignItems:'center',justifyContent:'center',transition:'background .2s'}} onMouseEnter={e=>e.currentTarget.style.background='rgba(255,255,255,.2)'} onMouseLeave={e=>e.currentTarget.style.background='rgba(255,255,255,.1)'}><Icon.X s={14}/></button></div><div className="cwm">{msgs.map((m,i)=>(<div key={i} className={`cm ${m.role==='user'?'u':'b'}`}><div className="cb">{m.text}</div></div>))}{loading&&(<div className="cm b"><div className="cty"><div className="td"/><div className="td"/><div className="td"/></div></div>)}{chatErr&&(<div className="cm b"><div className="cb" style={{background:'rgba(239,68,68,.06)',color:'#dc2626',fontSize:12,display:'flex',alignItems:'center',gap:6}}><Icon.Wifi s={12} c="#dc2626"/> {chatErr}</div></div>)}<div ref={endRef}/></div>{msgs.length<=2&&(<div className="cqr">{QRS.map((q,i)=><button key={i} className="qrb" onClick={()=>send(q)}>{q}</button>)}</div>)}<div className="cia"><input className="cin" value={inp} onChange={e=>setInp(e.target.value)} placeholder="Type a message..." maxLength={500} onKeyDown={e=>e.key==='Enter'&&!e.shiftKey&&send()}/><button className="cse" onClick={()=>send()} disabled={loading||!inp.trim()}><Icon.ArrowRight s={16}/></button></div></div></div>);}
function ContactForm({addToast}){const[f,setF]=useState({fname:'',lname:'',email:'',phone:'',type:'',message:''});const[fieldErr,setFieldErr]=useState({});const[globalErr,setGlobalErr]=useState('');const[loading,setLoading]=useState(false);const[done,setDone]=useState(false);const ch=e=>{const{name,value}=e.target;setF(p=>({...p,[name]:value}));if(fieldErr[name])setFieldErr(p=>({...p,[name]:''}));if(globalErr)setGlobalErr('');};const sub=async()=>{const errs=validateContactForm(f);if(Object.keys(errs).length>0){setFieldErr(errs);setGlobalErr('Please fill out all required fields.');return;}setFieldErr({});setGlobalErr('');setLoading(true);try{const res=await api.post('/api/inquiries',f);if(res?.success){setDone(true);addToast("Message sent! We'll reply within 24 hours.",'success');}else{const msg=res?.error||'Something went wrong. Please call us directly.';if(msg.includes('Missing')||msg.includes('required'))setGlobalErr('Please fill out all required fields.');else if(msg.includes('email'))setGlobalErr('Invalid email format.');else if(msg.includes('Duplicate'))setGlobalErr('Duplicate entry detected. You may have already sent this inquiry.');else setGlobalErr(msg);}}catch(e){if(e.code==='TIMEOUT')setGlobalErr('Request timed out. Please try again.');else if(e.code==='NETWORK')setGlobalErr('Unable to connect to server. Please call us directly.');else{setDone(true);addToast("Message received! We'll be in touch soon.",'success');}}setLoading(false);};if(done)return(<div className="cf"><div className="fsucc"><span className="fsucc-i"><Icon.CheckCircle s={52} c="var(--success)"/></span><div className="cft">Message Sent!</div><p style={{color:'var(--muted)',marginTop:8,fontSize:14}}>Thank you, <strong>{f.fname}</strong>! We'll reply to <strong>{f.email}</strong> within 24 hours.</p><button className="btn bg" style={{marginTop:20}} onClick={()=>{setDone(false);setF({fname:'',lname:'',email:'',phone:'',type:'',message:''});}}>Send Another</button></div></div>);return(<div className="cf"><div className="cft">Send Us a Message</div><div className="cfs">We'll get back to you within 24 hours</div>{globalErr&&<Alert type="er" msg={globalErr}/>}<div className="cfr"><Field label="First Name" required error={fieldErr.fname}><input name="fname" value={f.fname} onChange={ch} placeholder="Juan" className={fieldErr.fname?'er':''} autoComplete="given-name"/></Field><Field label="Last Name" required error={fieldErr.lname}><input name="lname" value={f.lname} onChange={ch} placeholder="dela Cruz" className={fieldErr.lname?'er':''} autoComplete="family-name"/></Field></div><Field label="Email Address" required error={fieldErr.email}><input name="email" type="email" value={f.email} onChange={ch} placeholder="juan@example.com" className={fieldErr.email?'er':''} autoComplete="email"/></Field><Field label="Phone Number" required error={fieldErr.phone}><input name="phone" type="tel" value={f.phone} onChange={ch} placeholder="+63 9XX XXX XXXX" className={fieldErr.phone?'er':''} autoComplete="tel"/></Field><Field label="I am a" required error={fieldErr.type}><select name="type" value={f.type} onChange={ch} className={fieldErr.type?'er':''}><option value="">Select your classification</option><option>Job Seeker</option><option>Employer / Company</option><option>Other</option></select></Field><Field label="Message"><textarea name="message" value={f.message} onChange={ch} placeholder="Tell us how we can help..."/></Field><button className="bsub" onClick={sub} disabled={loading}>{loading?<><div className="spn"/><span>Sending...</span></>:<>Send Message <Icon.ArrowRight s={14} c="#fff"/></>}</button></div>);}
function JobCard({job,onApply,onView,delay}){return(<div className="jc rv" style={{transitionDelay:`${delay*0.08}s`}}><div className="jci"><img src={job.imageUrl} alt={job.title} loading="lazy" onError={e=>{e.target.src='https://images.unsplash.com/photo-1521737852567-6949f3f9f2b5?w=600&q=80'}}/><div className="jci-ov"/><div className="jibadge">{job.category}</div><div className="jistatus"><span className="jidot"/>Hiring</div></div><div className="jcb"><div className="jct">{job.title}</div><div className="jcm"><span className="jcmi"><Icon.MapPin s={12} c="var(--muted)"/>{job.location?.split(',')[0]}</span><span className="jcmi"><Icon.Briefcase s={12} c="var(--muted)"/>{job.jobType}</span><span className="jcmi jcsal"><Icon.DollarSign s={12} c="var(--blue)"/>{job.salary}</span></div><p className="jcd">{job.description}</p><div className="jcf"><button className="btn bg bsm" onClick={()=>onApply(job)}>Apply Now <Icon.ArrowRight s={13}/></button><button className="bdk" onClick={()=>onView(job)}>View Details</button></div></div></div>);}
function JobSkeleton(){return(<div className="skel"><div className="skel-img"/><div className="skel-body"><div className="skel-h"/><div className="skel-line w80"/><div className="skel-line w60"/><div className="skel-line"/><div className="skel-line w40"/></div></div>);}
function JobsError({msg,onRetry}){return(<div className="jobs-err"><div className="jobs-err-icon"><Icon.Database s={36} c="var(--error)"/></div><div className="jobs-err-msg">{msg}</div><div className="jobs-err-sub">Showing cached listings.</div>{onRetry&&(<button className="btn bg bsm" style={{marginTop:16}} onClick={onRetry}><Icon.RefreshCw s={13}/> Try Again</button>)}</div>);}
function App(){
  const[scrolled,setScrolled]=useState(false);const[mobOpen,setMobOpen]=useState(false);
  const[activeS,setActiveS]=useState('home');const[filter,setFilter]=useState('All');
  const[jobs,setJobs]=useState(STATIC_JOBS);const[jobsLoading,setJobsLoading]=useState(true);
  const[jobsApiErr,setJobsApiErr]=useState('');const[selectedJob,setSelectedJob]=useState(null);
  const[applyJob,setApplyJob]=useState(null);const[chatOpen,setChatOpen]=useState(false);
  const{toasts,add:toast,remove:removeToast}=useToasts();
  useReveal();
  const fetchJobs=useCallback(()=>{let cancelled=false;setJobsLoading(true);setJobsApiErr('');api.get('/api/jobs').then(res=>{if(cancelled)return;if(res?.success&&Array.isArray(res.data)&&res.data.length>0){setJobs(res.data);setJobsApiErr('');}else if(res?.success&&res.data?.length===0)setJobsApiErr('No job listings available.');setJobsLoading(false);}).catch(e=>{if(cancelled)return;if(e.code==='TIMEOUT')setJobsApiErr('Request timed out. Showing cached listings.');else if(e.code==='NETWORK')setJobsApiErr('Unable to connect. Showing cached listings.');else setJobsApiErr('Failed to load jobs. Showing cached listings.');setJobsLoading(false);});return()=>{cancelled=true};},[]);
  useEffect(()=>{const cancel=fetchJobs();return cancel;},[fetchJobs]);
  useEffect(()=>{let ticking=false;const fn=()=>{if(ticking)return;ticking=true;requestAnimationFrame(()=>{setScrolled(window.scrollY>40);const ids=['home','about','services','jobs','why','branches','contact'];const cur=ids.find(id=>{const el=document.getElementById(id);if(!el)return false;const r=el.getBoundingClientRect();return r.top<=100&&r.bottom>100;});if(cur)setActiveS(cur);ticking=false;});};window.addEventListener('scroll',fn,{passive:true});return()=>window.removeEventListener('scroll',fn);},[]);
  const go=id=>{setMobOpen(false);const el=document.getElementById(id);if(!el)return;const hdrH=document.querySelector('.header-wrap')?.offsetHeight||58;window.scrollTo({top:el.getBoundingClientRect().top+window.pageYOffset-hdrH,behavior:'smooth'});};
  const cats=['All',...new Set(jobs.map(j=>j.category))];
  const filtered=filter==='All'?jobs:jobs.filter(j=>j.category===filter);
  const handleApply=job=>{setApplyJob(job);setSelectedJob(null);};
  return(<>
    <ScrollBar/>
    <Toasts toasts={toasts} remove={removeToast}/>
    {/* HEADER */}
    <div className={`header-wrap ${scrolled?'scrolled':''}`}>
      <div className={`tb ${scrolled?'hidden':''}`}>
        <Icon.Certificate s={13} c="rgba(255,255,255,.7)"/>
        <span>DMW License No.: <strong>DMW-614-LB-05152025-R</strong></span>
        <button className="tb-cta" onClick={()=>go('contact')}>Inquire Now</button>
      </div>
      <nav className="nav">
        <div className="nav-logo" onClick={()=>go('home')}>
          <img src={LOGO_SRC} alt="JobConnections" className="nav-logo-img"
            onError={e=>e.target.style.display='none'}/>
          <div className="nlt">
            <span className="nlt-name">JobConnections</span>
            <span className="nlt-sub">International Manpower Services</span>
          </div>
        </div>
        <div className="nav-right">
          <ul className="nl">
            {[['about','About'],['services','Services'],['jobs','Jobs'],['branches','Branches']].map(([id,l])=>(<li key={id}><a className={activeS===id?'on':''} onClick={()=>go(id)}>{l}</a></li>))}
          </ul>
          <div className="nav-divider"/>
          <a className="ncta" onClick={()=>go('contact')}>Contact Us</a>
          <button className={`hbg ${mobOpen?'op':''}`} onClick={()=>setMobOpen(p=>!p)} aria-label="Menu"><span/><span/><span/></button>
        </div>
      </nav>
      {mobOpen&&(<div className="mmenu"><ul>{[['home','Home'],['about','About'],['services','Services'],['jobs','Jobs'],['branches','Branches']].map(([id,l])=>(<li key={id}><a onClick={()=>go(id)}>{l}</a></li>))}</ul><div className="mmenu-divider"/><ul><li><a className="mmenu-cta" onClick={()=>go('contact')}>Contact Us <Icon.ArrowRight s={14}/></a></li></ul></div>)}
    </div>
    {/* HERO */}
    <section className="hero" id="home">
      <div className="hbg-wrap"/><div className="hgrid"/>
      <div className="orb o1"/><div className="orb o2"/><div className="orb o3"/>
      <div className="hi">
        <div>
          <div className="hbadge"><span className="bdot"/>DMW-Licensed Global Recruitment Agency</div>
          <h1 className="hh1">Empowering Global<br/><span className="hgold">Connections,</span> One Job at a Time</h1>
          <p className="hsub">We connect talented Filipino professionals with world-class opportunities around the globe. A land-based staffing and recruitment firm established since December 2006.</p>
          <div className="hbtns">
            <button className="btn bg" onClick={()=>go('jobs')}>Browse Open Jobs <Icon.ArrowRight s={14}/></button>
            <button className="btn bo" onClick={()=>go('about')}>Learn More</button>
          </div>
          <div className="hstats">
            <div><div className="hsn"><Counter target={18} suffix="+"/></div><div className="hsl">Years Active</div></div>
            <div className="hsdiv"/>
            <div><div className="hsn"><Counter target={500} suffix="+"/></div><div className="hsl">Placements</div></div>
            <div className="hsdiv"/>
            <div><div className="hsn"><Counter target={15} suffix="+"/></div><div className="hsl">Countries</div></div>
            <div className="hsdiv"/>
            <div><div className="hsn"><Counter target={4}/></div><div className="hsl">Branches</div></div>
          </div>
        </div>
        <div className="hcardw">
          <div className="hcard">
            <div className="hct"><div className="hct-icon"><Icon.Globe s={14} c="var(--blue-light)"/></div>Featured Opportunities</div>
            <div className="hjl">{STATIC_JOBS.map(job=>(<div key={job.id} className="hji" onClick={()=>setSelectedJob(job)}><div className="hje"><Icon.Briefcase s={16} c="#fff"/></div><div style={{flex:1}}><div className="hjt">{job.title}</div><div className="hjl2">{job.location.split(',')[0]}</div></div><div className="hjtag">Open</div></div>))}</div>
            <div className="hlic">Licensed by DMW Philippines · DMW-614-LB-05152025-R</div>
          </div>
        </div>
      </div>
      <div className="scrollh" onClick={()=>go('about')}><div className="scrolll"/><span>Scroll</span></div>
    </section>
    {/* ABOUT */}
    <section id="about" style={{background:'var(--cream)'}}>
      <div className="sec">
        <div className="ab-g">
          {/* LEFT — full-height image with stats below */}
          <div className="rvl">
            <div className="ab-iw">
              <img src="https://images.unsplash.com/photo-1521737852567-6949f3f9f2b5?w=800&q=80" alt="Team"/>
              <div className="ab-iw-ov"/>
              <div className="ab-b1"><strong>18+</strong>Years of Excellence</div>
              <div className="ab-b2"><strong>100%</strong><span>DMW Licensed</span></div>
            </div>
            {/* Stats below image */}
            <div className="ab-stats">
              <div className="ab-stat">
                <div className="ab-stat-n">500+</div>
                <div className="ab-stat-l">Placements</div>
              </div>
              <div className="ab-stat">
                <div className="ab-stat-n">15+</div>
                <div className="ab-stat-l">Countries</div>
              </div>
              <div className="ab-stat">
                <div className="ab-stat-n">4</div>
                <div className="ab-stat-l">Branches</div>
              </div>
            </div>
          </div>
          {/* RIGHT — content */}
          <div className="rv d2">
            <div className="sl">About Us</div>
            <h2 className="st std">Your Trusted Recruitment Solutions Provider</h2>
            <p className="ss ssd" style={{marginTop:16}}>A land-based staffing and recruitment firm established in <strong>December 2006</strong>. We serve clients in a flexible, personal, and ethical manner — an organization driven with resourcefulness, aggressiveness, and professionalism.</p>
            <p className="ss ssd" style={{marginTop:14}}>As a Labor Exporter, we select only those physically and mentally fit and competent staff, with full responsibility from deployment until the completion of their contracts.</p>
            <div style={{marginTop:28,display:'flex',gap:12,flexWrap:'wrap'}}>
              <button className="btn bg" onClick={()=>go('contact')}>Get in Touch <Icon.ArrowRight s={14}/></button>
              <button className="btn bod" onClick={()=>go('services')}>Our Services</button>
            </div>
            {/* Mission & Vision */}
            <div className="mv-g">
              <div className="mv-c">
                <div className="mv-label">Mission</div>
                <div className="mv-title">Our Purpose</div>
                <div className="mv-text">To provide top-quality staffing and recruitment solutions that connect skilled professionals with global opportunities, ensuring ethical and professional service to both clients and employees.</div>
              </div>
              <div className="mv-c">
                <div className="mv-label">Vision</div>
                <div className="mv-title">Our Goal</div>
                <div className="mv-text">To be recognized as a leading international manpower agency, empowering individuals and organizations to achieve growth, innovation, and long-term success.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    {/* SERVICES */}
    <section id="services">
      <div className="sec">
        <div className="rv" style={{textAlign:'center'}}>
          <div className="sl slc">Our Services</div>
          <h2 className="st">Innovative Manpower Solutions</h2>
          <p className="ss ssc" style={{color:'rgba(255,255,255,.58)'}}>Unlocking global talent potential for employers and professionals alike.</p>
        </div>
        <div className="srv-g">
          {[
            {n:'01',Icon:Icon.Search,t:'International Recruitment',x:'We source and deploy skilled Filipino professionals to top employers worldwide. Our extensive candidate pool and rigorous screening process ensures only the best talent is presented to your organization.'},
            {n:'02',Icon:Icon.Users,t:'Global Workforce Management',x:'Comprehensive end-to-end management of your overseas workforce — from documentation and deployment to continuous monitoring throughout the contract period.'},
            {n:'03',Icon:Icon.Settings,t:'Consultation Services',x:'Expert guidance for both employers and job seekers. We assist with POEA accreditation, employment contracts, and all documentation requirements for seamless international deployment.'}
          ].map((v,i)=>(<div key={v.n} className={`srv-c rv d${i+1}`}><div className="srv-icon"><v.Icon s={24} c="var(--blue-light)"/></div><div className="srv-num">{v.n}</div><div className="srv-t">{v.t}</div><div className="srv-x">{v.x}</div></div>))}
        </div>
        {/* How to Avail */}
        <div className="rv" style={{marginTop:'clamp(40px,5vw,60px)'}}>
          <div className="sl">How to Avail</div>
          <h3 style={{fontFamily:"'Playfair Display',serif",fontSize:'clamp(20px,3vw,28px)',fontWeight:700,color:'var(--white)',marginBottom:8}}>Required Documents for Accreditation</h3>
          <p style={{fontSize:'clamp(13px,1.6vw,14px)',color:'rgba(255,255,255,.5)',marginBottom:24}}>Foreign employers shall submit the following documents to JobConnections for POEA accreditation:</p>
        </div>
        <div className="avail-g rv">
          <div className="avail-c">
            <div className="avail-t"><Icon.Briefcase s={18} c="var(--blue-light)"/>Documents Required</div>
            <ul className="avail-list">
              {['Special Power of Attorney','Recruitment Agreement','Authority to recruit foreign labor / Visa Certificate (Middle East)','Employment Contract','Company License','Manpower Request'].map((d,i)=><li key={i}>{d}</li>)}
            </ul>
            <p style={{marginTop:18,fontSize:13,color:'rgba(255,255,255,.55)',fontStyle:'italic',lineHeight:1.6}}>Note: Documents must be verified and sealed from POLO and the Philippine Embassy.</p>
          </div>
          <div style={{display:'flex',flexDirection:'column',gap:16}}>
            <div className="avail-c">
              <div className="avail-t"><Icon.Target s={18} c="var(--blue-light)"/>Quality Policy System</div>
              <ul className="avail-list">
                {['Ensures client requirements are fully understood','Conducts pre-screening and background checking','Verifies authenticity of submitted documents','Requires training or trade testing if necessary','Continuous monitoring and performance reviews'].map((d,i)=><li key={i}>{d}</li>)}
              </ul>
            </div>
            <div className="avail-c">
              <div className="avail-t"><Icon.TrendingUp s={18} c="var(--blue-light)"/>Sourcing Strategies</div>
              <ul className="avail-list">
                {['Advertisement in leading newspapers','Online applications & walk-ins','Referrals and scattered agents','Job fairs and provincial recruitment'].map((d,i)=><li key={i}>{d}</li>)}
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    {/* JOBS */}
    <section id="jobs" className="jobs-s">
      <div className="sec">
        <div className="jobs-hdr rv">
          <div>
            <div className="sl">Opportunities</div>
            <h2 className="st std">Featured Job Openings</h2>
            <p className="ss ssd">International positions across industries. Take the first step today.</p>
            <div className="jobs-fl">{cats.map(c=><button key={c} className={`fbtn ${filter===c?'act':''}`} onClick={()=>setFilter(c)}>{c}</button>)}</div>
          </div>
          <button className="btn bg" onClick={()=>go('contact')}>View All Jobs <Icon.ArrowRight s={14}/></button>
        </div>
        <div className="jg">
          {jobsLoading?[1,2,3,4].map(i=><JobSkeleton key={i}/>):jobsApiErr&&filtered.length===0?<JobsError msg={jobsApiErr} onRetry={fetchJobs}/>:filtered.length===0?(<div className="jobs-empty"><div style={{marginBottom:16,opacity:.5}}><Icon.Briefcase s={48} c="var(--muted)"/></div><p>No openings in this category. <strong onClick={()=>go('contact')} style={{cursor:'pointer',color:'var(--blue)'}}>Contact us</strong> for more.</p></div>):filtered.map((job,i)=>(<JobCard key={job.id} job={job} delay={i} onApply={handleApply} onView={j=>setSelectedJob(j)}/>))}
        </div>
        {!jobsLoading&&jobsApiErr&&filtered.length>0&&(<div style={{marginTop:16}}><Alert type="warn" msg={`${jobsApiErr} Displaying cached listings.`}/></div>)}
      </div>
    </section>
    {/* CTA */}
    <div className="cta-s">
      <div className="cta-i">
        <div><div className="cta-t">Take the First Step Towards<br/>a Brighter Future</div><p className="cta-sub">Talk to our expert recruiters today. No commitment required.</p></div>
        <button className="bcta" onClick={()=>go('contact')}>Inquire Now <Icon.ArrowRight s={16}/></button>
      </div>
    </div>
    {/* WHY US */}
    <section id="why">
      <div className="sec">
        <div className="why-g">
          <div>
            <div className="rv"><div className="sl">Why Choose Us</div><h2 className="st">Your Trusted Partner in Global Recruitment</h2></div>
            <div className="why-il">
              {[
                {Icon:Icon.Target,t:'Personalized Recruitment Solutions',tx:'Every situation is unique. Our expert recruiters take time to understand your specific goals, ensuring we deliver the perfect match for both employers and candidates.'},
                {Icon:Icon.TrendingUp,t:'Proven Track Record Since 2006',tx:'With over 18 years and hundreds of successful placements, our team has deep industry understanding and proven methodologies to attract top talent quickly.'},
                {Icon:Icon.Heart,t:'Full Responsibility Until Contract End',tx:'Our services do not end at deployment. We continuously assume full responsibility from placement until the completion of the employment contract.'},
                {Icon:Icon.Shield,t:'DMW-Licensed & Fully Compliant',tx:'Fully licensed by the Department of Migrant Workers. All placements are legal, ethical, and compliant with POEA and Philippine labor standards.'}
              ].map((item,i)=>(<div key={i} className={`why-item rv d${i+1}`}><div className="wi"><item.Icon s={22} c="var(--blue-light)"/></div><div><div className="wt">{item.t}</div><div className="wx">{item.tx}</div></div></div>))}
            </div>
          </div>
          <div className="why-vis rvr d2">
            <div className="why-iw">
              <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=700&q=80" alt="Team"/>
              <div className="why-ov"/>
              <div className="wfl">
                <div className="wsc"><strong><Counter target={18} suffix="+"/></strong><span>Years Active</span></div>
                <div className="wsc"><strong><Counter target={500} suffix="+"/></strong><span>Placements</span></div>
                <div className="wsc"><strong>100%</strong><span>Licensed</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    {/* TESTIMONIALS */}
    <section style={{background:'var(--cream)'}}>
      <div className="sec">
        <div className="rv" style={{textAlign:'center'}}>
          <div className="sl slc">Testimonials</div>
          <h2 className="st std">Success Stories</h2>
          <p className="ss ssd ssc">Hear from our candidates and employer partners.</p>
        </div>
        <div className="te-g">
          {[
            {ini:'MA',name:'Maria A.',role:'Nurse, deployed to Middle East',stars:5,text:'JobConnections made the entire overseas application process seamless. From documentation to deployment, they were with me every step of the way.'},
            {ini:'RC',name:'Robert C.',role:'HR Director, International Resort',stars:5,text:"As an employer, I've hired through many agencies. JobConnections consistently delivers qualified, professional candidates who truly fit our culture."},
            {ini:'JD',name:'Jose D.',role:'BioProcess Engineer, placed overseas',stars:5,text:'I was skeptical at first, but the team was transparent, professional, and always reachable. They secured me a position I never thought possible.'}
          ].map((t,i)=>(<div key={i} className={`tc rv d${i+1}`}><div className="tcs">{Array(t.stars).fill(0).map((_,j)=><Icon.Star key={j} s={14} c="var(--blue-light)" filled/>)}</div><p className="tct">"{t.text}"</p><div className="tca"><div className="tcav">{t.ini}</div><div><div className="tcn">{t.name}</div><div className="tcr">{t.role}</div></div></div></div>))}
        </div>
      </div>
    </section>
    {/* BRANCHES */}
    <section id="branches">
      <div className="sec">
        <div className="rv"><div className="sl">Our Locations</div><h2 className="st">Branch Offices</h2><p className="ss">We're present across the Philippines. Click any branch for directions.</p></div>
        <div className="br-g">
          {BRANCHES.map((b,i)=>(<div key={i} className={`brc ${b.main?'main':''} rv d${(i%2)+1}`} onClick={()=>{window.open(b.map,'_blank');toast(`Opening map for ${b.name}...`,'info');}}><div className="brci"><Icon.Building s={20} c="var(--blue-light)"/></div><div><div className="brcn">{b.name}{b.main&&<span style={{background:'var(--blue)',color:'#fff',fontSize:9,padding:'2px 8px',borderRadius:100,marginLeft:8,fontWeight:700,verticalAlign:'middle'}}>MAIN</span>}</div><div className="brca">{b.addr}</div><div className="brcm"><Icon.MapPin s={12} c="var(--blue-light)"/>View on Map <Icon.ArrowRight s={11} c="var(--blue-light)"/></div></div></div>))}
        </div>
      </div>
    </section>
    {/* CONTACT */}
    <section id="contact" className="ct-s">
      <div className="sec">
        <div className="ct-g">
          <div className="rv">
            <div className="sl">Get In Touch</div>
            <h2 className="st std">Let's Start Your Journey</h2>
            <p className="ss ssd">Whether you're a job seeker or an employer, we're ready to help.</p>
            <div className="ct-il">
              {[
                {Ic:Icon.Phone,label:'Phone',vals:['+63 883 238 7377 (Landline)','Globe: 0953 855 3674  |  Smart: 0968 685 0420'],href:'tel:+63883238737'},
                {Ic:Icon.Mail,label:'Email',vals:['contact@thejobconnections.xyz'],href:'mailto:contact@thejobconnections.xyz'},
                {Ic:Icon.Clock,label:'Opening Hours',vals:['Monday – Friday, 8:00 AM – 9:00 PM']},
                {Ic:Icon.User,label:'Branch Manager',vals:['Jowena Mendaros Mauricio']}
              ].map((c,i)=>(<div key={i} className="ci" onClick={()=>c.href&&window.open(c.href)}><div className="cico"><c.Ic s={18} c="var(--blue-light)"/></div><div><div className="cil">{c.label}</div>{c.vals.map((v,j)=><div key={j} className="civ">{v}</div>)}</div></div>))}
            </div>
          </div>
          <div className="rv d2"><ContactForm addToast={toast}/></div>
        </div>
      </div>
    </section>
    {/* FOOTER */}
    <footer>
      <div className="fti">
        <div className="ftt">
          <div>
            <img src={LOGO_SRC} alt="JobConnections" style={{height:44,width:'auto',marginBottom:12,filter:'brightness(1.1)'}} onError={e=>e.target.style.display='none'}/>
            <p className="fbp">Empowering Filipino workers with global career opportunities since 2006. A DMW-licensed international recruitment agency serving with integrity and excellence.</p>
            <div className="fdmw">DMW License No.: DMW-614-LB-05152025-R</div>
          </div>
          <div>
            <div className="fct">Quick Links</div>
            <ul className="fl">{[['home','Home'],['about','About Us'],['services','Our Services'],['jobs','Job Openings'],['branches','Branches'],['contact','Contact']].map(([id,l])=>(<li key={id}><a onClick={()=>go(id)}>{l}</a></li>))}</ul>
          </div>
          <div>
            <div className="fct">Contact Info</div>
            {[{I:Icon.Phone,t:'+63 883 238 7377'},{I:Icon.Phone,t:'0953 855 3674 (Globe)'},{I:Icon.Phone,t:'0968 685 0420 (Smart)'},{I:Icon.Mail,t:'contact@thejobconnections.xyz'},{I:Icon.Clock,t:'Mon–Fri, 8AM–9PM'}].map((c,i)=>(<div key={i} className="fco"><span className="fco-icon"><c.I s={13} c="var(--blue-light)"/></span><span>{c.t}</span></div>))}
          </div>
        </div>
        <div className="ftb">
          <span>© 2025 The JobConnections International Manpower Services, Inc. All rights reserved.</span>
          <span>Developed with care for Filipino workers worldwide</span>
        </div>
      </div>
    </footer>
    {/* FLOATING CHAT */}
    <button className="flb" onClick={()=>setChatOpen(p=>!p)} title="Chat with JC Assistant">
      <div className="flr"/>
      {chatOpen?<Icon.X s={20} c="#fff"/>:<Icon.MessageCircle s={22} c="#fff"/>}
    </button>
    {chatOpen&&<ChatWidget onClose={()=>setChatOpen(false)}/>}
    {selectedJob&&<JobModal job={selectedJob} onClose={()=>setSelectedJob(null)} onApply={handleApply}/>}
    {applyJob&&<ApplyModal job={applyJob} onClose={()=>setApplyJob(null)} addToast={toast}/>}
  </>);}
ReactDOM.createRoot(document.getElementById('root')).render(<App/>);
</script>
</body>
</html>