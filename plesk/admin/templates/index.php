<?php defined('SITE_DIR') || exit; ?><!DOCTYPE html>
<html lang="bs">
<head>
<meta charset="utf-8">
<script>document.documentElement.style.background='#FF5F25'</script>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ZOI'84 – Naslovna</title>
<link rel="alternate" hreflang="en" href="index-en.html">
<link rel="preload" href="fonts/anton-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="fonts/fonts.css">
<style>
/* VOICE: sportski, samouvjeren, uredan – plakat Igara '84 danas.
   IDEA: 1:1 prema Figma frameu "ZOI84 – Naslovna v2" (1920 px), skalirano po širini ekrana.
   PICTURE: hero s dvije fotografije, 3D znak Igara na narandžastoj.
   COLOUR and TYPE: #FF5C34, crna, #F3F3F3; Anton + Poppins.
   LAYOUT: sve mjere iz Figme u jedinici --u (1/1920 širine). */
:root{color-scheme:light;--or:#FF5C34;--or-d:#D8462A;--bk:#0B0B0B;--gr:#656565;--mg:#8C8C8C;--bg2:#F3F3F3;--card:#F2F2F0;
--u:calc(min(100vw,1615px) / 1920);--sx:max(0px,calc((100vw - 1920 * var(--u)) / 2));--hf:'Anton',Impact,'Arial Narrow',sans-serif}
*{box-sizing:border-box;min-width:0}
html{scroll-behavior:smooth}
body{margin:0;background:#fff;color:var(--bk);font:500 17px/1.6 'Poppins',system-ui,sans-serif;overflow-x:clip}
img{display:block;max-width:100%}
a{color:inherit;text-decoration:none}
.page{margin:0 auto}
.h{font-family:var(--hf);font-weight:400;text-transform:uppercase;margin:0}
.over{display:flex;align-items:center;gap:calc(16*var(--u));font:700 calc(15*var(--u))/calc(23*var(--u)) 'Poppins';letter-spacing:.08em;text-transform:uppercase;color:var(--mg);margin:0}
.over::before{content:"";width:calc(40*var(--u));height:2px;background:var(--or);flex:none}
.over.w{color:#fff}.over.w::before{background:#fff}
.ar{width:calc(20*var(--u));height:calc(20*var(--u));min-width:16px;min-height:16px;flex:none;transition:transform .25s}
.btn{display:inline-flex;align-items:center;gap:calc(16*var(--u));height:calc(62*var(--u));min-height:48px;padding:0 calc(24*var(--u)) 0 calc(32*var(--u));border-radius:40px;background:var(--or);color:#fff;font:600 calc(17*var(--u)) 'Poppins';border:0;cursor:pointer;white-space:nowrap;transition:background .25s}
.btn:hover{background:var(--or-d)}.btn:hover .ar{transform:translateX(4px)}
.btn.ol{background:transparent;border:3px solid #fff;height:calc(70*var(--u))}
.btn.ol:hover{background:#fff;color:var(--or)}
.circ{width:calc(64*var(--u));height:calc(64*var(--u));min-width:44px;min-height:44px;border-radius:50%;display:grid;place-items:center;background:var(--or);color:#fff;border:0;cursor:pointer;flex:none;transition:transform .25s,background .25s}
.circ:hover{transform:scale(1.06);background:var(--or-d)}.circ.l .ar{transform:rotate(180deg)}
:focus-visible{outline:3px solid var(--bk);outline-offset:3px}

/* brand (fixed) */
.brand{position:fixed;top:0;right:0;z-index:80;width:calc(123*var(--u));min-width:76px}
.brand .logo{display:block;background:var(--or);height:calc(181*var(--u));min-height:112px;position:relative}
.brand .logo img{position:absolute;left:17%;top:13.8%;width:66%}
.mbtn{display:block;width:100%;height:calc(70*var(--u));min-height:52px;background:var(--or-d);border:0;color:#fff;cursor:pointer;position:relative;padding:0}
.burger{position:absolute;left:50%;top:25.7%;width:40%;height:calc(15*var(--u));min-height:10px;transform:translateX(-50%)}
.burger i{position:absolute;left:0;width:100%;height:2px;background:#fff;transition:transform .45s cubic-bezier(.7,0,.2,1),top .45s cubic-bezier(.7,0,.2,1)}
.burger i:first-child{top:0}.burger i:last-child{top:calc(100% - 2px)}
.open .burger i:first-child{top:calc(50% - 1px);transform:rotate(45deg) scaleX(.62)}
.open .burger i:last-child{top:calc(50% - 1px);transform:rotate(-45deg) scaleX(.62)}
.mlbl{position:absolute;left:0;right:0;top:58.6%;font:600 calc(13*var(--u))/1 'Poppins';font-size:max(9px,calc(13*var(--u)));letter-spacing:.12em;text-align:center}
.mlbl span{transition:opacity .3s}.mlbl span+span{position:absolute;left:0;right:0;opacity:0}
.open .mlbl span{opacity:0}.open .mlbl span+span{opacity:1}
.nav{position:fixed;inset:0;z-index:70;background:var(--or);color:#fff;display:grid;grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);gap:40px;align-items:end;padding:clamp(100px,calc(150*var(--u)),150px) calc(260*var(--u) + var(--sx)) calc(80*var(--u)) calc(128*var(--u) + var(--sx));clip-path:inset(0 0 100% 0);transition:clip-path .7s cubic-bezier(.7,0,.2,1);overflow:auto}
.nav.open{clip-path:inset(0)}
.nav ul{list-style:none;margin:0;padding:0}.nmain{align-self:start;padding-top:calc(40*var(--u))}
.nlang{display:flex;gap:24px;height:16px;margin-bottom:30px;font:700 13px/16px 'Poppins';letter-spacing:.14em;text-transform:uppercase;opacity:0;transition:opacity .3s}
.nav.open .nlang{opacity:1;transition:opacity .6s .3s}
.nlang a{opacity:.5;transition:opacity .25s}.nlang a.on,.nlang a:hover{opacity:1}.nav li{overflow:hidden}
.nav li a{display:inline-block;font-family:var(--hf);font-size:clamp(40px,min(5vw,8.2vh),96px);line-height:1.22;padding-top:.08em;text-transform:uppercase;transform:translateY(110%);opacity:0;transition:transform .25s ease-in,opacity .2s}
.nav.open li a{transform:none;opacity:1;transition:transform .8s cubic-bezier(.19,1,.22,1),opacity .6s;transition-delay:calc(.35s + var(--n) * .12s)}
.nav li:nth-child(1){--n:0}.nav li:nth-child(2){--n:1}.nav li:nth-child(3){--n:2}.nav li:nth-child(4){--n:3}.nav li:nth-child(5){--n:4}.nav li:nth-child(6){--n:5}.nav li:nth-child(7){--n:6}.nav li:nth-child(8){--n:7}
.nav.open li a{opacity:.8}.nav.open li a.on{opacity:1}
.nav.open ul a:hover{opacity:1;transition-delay:0s}
.nav aside{font-size:16px;line-height:1.7;opacity:0;transition:opacity .3s}.nav.open aside{opacity:1;transition:opacity .6s 1.1s}
.nav aside b{display:block;font-size:13px;letter-spacing:.1em;margin:26px 0 6px;opacity:.8}
@media(min-width:901px){.nav aside{align-self:start;padding-top:calc(40*var(--u) + 46px + clamp(40px,min(5vw,8.2vh),96px) * .1)}.nav aside b:first-child{margin-top:0}}

/* hero 1920x1080 */
.hero{position:relative;height:calc(100vh - 70 * var(--u));height:calc(100svh - 70 * var(--u));min-height:460px;background:var(--bk);color:#fff;overflow:hidden}
.slide{position:absolute;inset:0;opacity:0;transition:opacity .5s ease}.slide.on{opacity:1}
.slide picture{display:block;width:100%;height:100%}.slide img{width:100%;height:100%;object-fit:cover;object-position:50% 30%;transform:scale(1.06);transition:transform 8s ease-out}.slide.on img{transform:scale(1)}
.hero .shade{position:absolute;inset:0;background:radial-gradient(ellipse 78% 125% at 0% 72%,rgba(245,90,51,1) 0%,rgba(245,90,51,.92) 26%,rgba(245,90,51,.55) 52%,rgba(245,90,51,0) 100%)}
.lang{position:absolute;left:calc(128*var(--u) + var(--sx));top:calc(60*var(--u));z-index:3;font:600 calc(15*var(--u)) 'Poppins';font-size:max(12px,calc(15*var(--u)));letter-spacing:.04em}
.hero .tx{position:absolute;z-index:2;left:calc(120*var(--u) + var(--sx));bottom:calc(95*var(--u))}
.hero .over{font-weight:800;color:#fff;margin:0 0 calc(75*var(--u)) calc(23*var(--u))}
.hero .h{font-size:min(calc(200*var(--u)),calc((100svh - 70*var(--u)) * .2));line-height:.9}
@media(min-width:901px){.hero .over{margin-bottom:min(calc(75*var(--u)),calc((100svh - 70*var(--u)) * .06))}}
@keyframes up{from{opacity:0;transform:translateY(50px)}}
.cap{position:absolute;z-index:2;right:calc(128*var(--u));top:calc(919*var(--u));display:flex;align-items:center;gap:14px;font:500 calc(15*var(--u)) 'Poppins';font-size:max(12px,calc(15*var(--u)));color:rgba(255,255,255,.85);opacity:0;transition:opacity .8s}
.cap.on{opacity:1}
.cap i{display:block;height:2px;width:16px;background:rgba(255,255,255,.4)}.cap i.on{width:36px;background:#fff}

/* ko smo mi 701 */
.about{display:grid;grid-template-columns:calc(511*var(--u)) calc(1070*var(--u));padding:calc(160*var(--u)) 0 calc(143*var(--u)) calc(128*var(--u) + var(--sx))}
.dj{display:grid;grid-template-columns:repeat(3,calc(317*var(--u)));gap:calc(40*var(--u));margin:0 0 calc(53*var(--u))}
.dj>div{border-top:1.5px solid #D6D6D6;padding-top:calc(28*var(--u))}
.dj .h{font-size:calc(64*var(--u));line-height:1;margin-bottom:calc(14*var(--u))}
.dj p{margin:0;width:calc(300*var(--u));color:var(--gr);font-size:calc(19*var(--u));line-height:1.55}
.about .over{margin-top:calc(16*var(--u))}
.about .st{font-size:calc(44*var(--u));line-height:1.36;margin:0 0 calc(66*var(--u))}

/* objekti 1633 */
.centri{padding:calc(115*var(--u)) calc(128*var(--u) + var(--sx)) calc(187*var(--u))}
.centri .head .over{margin-bottom:calc(61*var(--u))}
.head{display:flex;justify-content:space-between;align-items:flex-end;gap:40px}
.head .over{margin-bottom:calc(21*var(--u))}
.head .h{font-size:calc(150*var(--u));line-height:.92;margin-left:calc(-4*var(--u))}
.head .lead{width:calc(540*var(--u));margin:0 0 calc(10*var(--u));color:var(--gr);font-size:calc(22*var(--u));line-height:1.65}
.cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:calc(32*var(--u));margin-top:calc(80*var(--u))}
.gw{position:relative;height:calc(1000*var(--u));overflow:hidden;color:#fff;display:block;background:var(--bk)}
.gw img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 1.2s cubic-bezier(.2,.7,.2,1)}
.gw:hover img{transform:scale(1.05)}
.gw::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,0) 45%,rgba(0,0,0,.5) 75%,rgba(0,0,0,.85) 100%)}
.gw .bt{position:absolute;z-index:2;left:calc(48*var(--u));bottom:calc(69*var(--u))}
.gw .go{position:absolute;z-index:2;right:calc(51*var(--u));bottom:calc(50*var(--u));width:calc(114*var(--u));height:calc(114*var(--u))}
.gw .go .ar{width:calc(30*var(--u));height:calc(30*var(--u))}
.gw:hover .go{background:var(--or-d);transform:scale(1.06)}
.gw .h{font-size:calc(120*var(--u));line-height:.92;margin:0 0 calc(20*var(--u)) calc(-2*var(--u))}
.gw p{margin:0;width:calc(500*var(--u));font-size:calc(21*var(--u));line-height:1.6}

/* sarajevo 1984 – 1120 */
.games{position:relative;background:#FF5F25;color:#fff;height:calc(1120*var(--u));overflow:hidden}
.games .tx{position:absolute;z-index:2;left:calc(117*var(--u) + var(--sx));top:calc(129*var(--u));width:calc(860*var(--u))}
.games .h{font-size:calc(150*var(--u));line-height:.94;width:calc(846*var(--u));margin:calc(71*var(--u)) 0 0 calc(8*var(--u))}
.games .tx2{position:absolute;z-index:2;left:calc(1197*var(--u) + var(--sx));top:calc(560*var(--u));width:calc(530*var(--u))}
.games p{margin:0 0 calc(34*var(--u));font-size:calc(27*var(--u));line-height:1.65}
.emb{position:absolute;inset:0;z-index:1;cursor:grab;touch-action:pan-y}.emb.drag{cursor:grabbing}.games .tx,.games .tx2{pointer-events:none}.games .tx2 a{pointer-events:auto}

/* direktor 1135 */
.dir{display:grid;grid-template-columns:calc(642*var(--u)) calc(812*var(--u));column-gap:calc(112*var(--u));padding:calc(142*var(--u)) 0 calc(170*var(--u)) calc(119*var(--u) + var(--sx));align-items:start}
.dir .ph{margin-top:calc(21*var(--u));height:calc(802*var(--u));background:linear-gradient(160deg,#2c323d,#141820);position:relative;overflow:hidden;display:grid;place-items:center;color:#9aa1ad;font-size:15px}
.dir .ph img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.dir .q{font-family:var(--hf);color:#FF6731;font-size:calc(300*var(--u));line-height:1;height:calc(163*var(--u));overflow:hidden}
.dir blockquote{margin:0 0 calc(36*var(--u));font-size:calc(40*var(--u));line-height:1.4}
.dir .nm{font-family:var(--hf);font-size:calc(72*var(--u));line-height:1.5;text-transform:uppercase}
.dir small{display:block;color:var(--gr);font-size:calc(20*var(--u));margin:calc(6*var(--u)) 0 0 2px}

/* novosti 1364 */
.news{background:var(--bg2);padding:calc(123*var(--u)) 0 calc(145*var(--u))}
.news .top{padding:0 calc(128*var(--u) + var(--sx))}
.news .over{margin-bottom:calc(54*var(--u))}
.news .h{font-size:calc(150*var(--u));line-height:.92;margin-left:calc(-4*var(--u))}
.news .bar{display:flex;justify-content:space-between;align-items:flex-end;margin:0 0 calc(107*var(--u))}.news .ctl{margin-right:calc(8*var(--u))}
.chips{display:flex;gap:calc(12*var(--u));flex-wrap:wrap}
.chips button{height:calc(64*var(--u));min-height:44px;padding:0 calc(22*var(--u));border-radius:30px;border:1.5px solid #D6D6D6;background:transparent;color:var(--bk);font:600 calc(15*var(--u)) 'Poppins';font-size:max(13px,calc(15*var(--u)));cursor:pointer;transition:background .2s,color .2s,border-color .2s}
.chips button.on,.chips button:hover{background:var(--bk);color:#fff;border-color:var(--bk)}
.ctl{display:flex;align-items:center;gap:calc(9*var(--u))}
.ctl .btn{height:calc(64*var(--u));margin-right:calc(29*var(--u))}
.track{display:flex;gap:calc(32*var(--u));overflow-x:auto;overflow-y:hidden;scroll-snap-type:x mandatory;scrollbar-width:none;padding:0 calc(128*var(--u) + var(--sx));scroll-padding-inline:calc(128*var(--u) + var(--sx));cursor:grab}.track.drag{cursor:grabbing;scroll-snap-type:none;user-select:none}.track.drag .nc{pointer-events:none}
.track::-webkit-scrollbar{display:none}
.nc{flex:0 0 calc(420*var(--u));height:calc(580*var(--u));scroll-snap-align:start;background:#fff;padding:calc(36*var(--u));display:flex;flex-direction:column;justify-content:space-between;transition:transform .35s,box-shadow .35s}
.nc:hover{transform:none}
.nc[hidden]{display:none}.nc.alt{background:var(--card)}
.nc .meta{display:flex;align-items:center;gap:calc(16*var(--u));font-size:calc(15*var(--u));color:var(--mg);margin-bottom:calc(36*var(--u))}
.nc .meta span{background:#fff;color:var(--bk);border-radius:20px;padding:calc(7*var(--u)) calc(14*var(--u));font:700 calc(12*var(--u))/1.2 'Poppins';letter-spacing:.08em}
.nc h3{margin:0;font-size:calc(34*var(--u));line-height:1.24;font-weight:600;letter-spacing:-.01em}
.nc .bt{display:flex;align-items:flex-end;justify-content:space-between;min-height:calc(26*var(--u))}
.nc .more{color:var(--gr);font-weight:600;font-size:calc(16*var(--u));display:flex;align-items:center;gap:8px}
.nc .more .ar{width:calc(16*var(--u));height:calc(16*var(--u));min-width:12px;min-height:12px}
.nc .circ{width:calc(72*var(--u));height:calc(72*var(--u))}
.nc.hi{background:var(--or);color:#fff}.nc.hi .meta,.nc.hi .more{color:#fff}
.nc.hi .meta span{background:transparent;color:#fff;box-shadow:inset 0 0 0 1.5px #fff}
.nc.hi .circ{background:transparent;box-shadow:inset 0 0 0 2px #fff}

/* footer 1201 */
footer{background:var(--or);color:#fff;padding:calc(140*var(--u)) calc(128*var(--u) + var(--sx)) calc(44*var(--u))}
.ftop{display:grid;grid-template-columns:calc(972*var(--u)) 1fr;height:calc(534*var(--u));border-bottom:1px solid rgba(255,255,255,.35)}
footer .over{color:rgba(255,255,255,.85);margin-bottom:calc(21*var(--u))}
.ftop .h{font-size:calc(104*var(--u));line-height:.94;margin:0 0 calc(32*var(--u)) calc(-4*var(--u))}
.ftop p{margin:0 0 calc(40*var(--u));width:calc(600*var(--u));font-size:calc(21*var(--u));line-height:1.6;color:rgba(255,255,255,.85)}
footer .btn.ol{height:calc(68*var(--u))}
.clist{list-style:none;margin:calc(70*var(--u)) 0 0 calc(128*var(--u));padding:0;display:grid;gap:calc(22*var(--u));align-content:start;align-self:start}
.clist li{display:flex;align-items:center;gap:calc(16*var(--u));font:600 calc(22*var(--u))/1.5 'Poppins'}
.clist svg{width:calc(26*var(--u));height:calc(26*var(--u));min-width:18px;min-height:18px;flex:none}
.fcols{display:grid;grid-template-columns:calc(852*var(--u)) calc(280*var(--u)) calc(288*var(--u)) 1fr;height:calc(432*var(--u));padding-top:calc(49*var(--u));border-bottom:1px solid rgba(255,255,255,.35)}
.fcols .flogo img{width:calc(177*var(--u))}
.fcols h5{font:700 calc(13*var(--u)) 'Poppins';font-size:max(11px,calc(13*var(--u)));letter-spacing:.1em;color:rgba(255,255,255,.85);margin:calc(23*var(--u)) 0 calc(34*var(--u))}
.fcols a,.fcols p{display:block;margin:0 0 calc(14*var(--u));font-size:calc(17*var(--u));line-height:calc(26*var(--u))}
.fcols a:hover{text-decoration:underline;text-underline-offset:4px}
.soc{display:flex;gap:calc(12*var(--u));margin-top:calc(-14*var(--u))}
.soc a{width:calc(52*var(--u));height:calc(52*var(--u));min-width:40px;min-height:40px;border-radius:50%;background:rgba(255,255,255,.18);display:grid;place-items:center;margin:0;transition:background .25s,color .25s}
.soc a:hover{background:#fff;color:var(--or);text-decoration:none}
.soc svg{width:42%;height:42%}
.fbot{display:flex;justify-content:space-between;gap:12px 30px;padding-top:calc(30*var(--u));font-size:calc(14*var(--u));color:rgba(255,255,255,.85)}
.fbot nav{display:flex;gap:calc(26*var(--u))}

/* scroll ikonica */
.scrollhint{position:absolute;z-index:3;left:50%;bottom:calc(46*var(--u));transform:translate(-50%,14px);display:flex;flex-direction:column;align-items:center;gap:10px;color:#fff;font:700 11px/1 'Poppins';letter-spacing:.24em;text-transform:uppercase;opacity:0;transition:opacity 1s .9s,transform 1s .9s cubic-bezier(.19,1,.22,1)}
.scrollhint span{padding-left:.24em}
.scrollhint.in{opacity:.9;transform:translate(-50%,0)}.scrollhint:hover{opacity:1}
.scrollhint svg{width:12px;height:20px;animation:sarrow 1.8s cubic-bezier(.6,0,.4,1) infinite}
@keyframes sarrow{0%{transform:translateY(-6px);opacity:0}25%{opacity:1}70%{transform:translateY(6px);opacity:1}100%{transform:translateY(8px);opacity:0}}
/* intro */
#intro{position:fixed;inset:0;z-index:200;background:var(--or);clip-path:inset(0 0 0 0);transition:clip-path 1.2s cubic-bezier(.77,0,.18,1)}
#intro.go{clip-path:inset(0 0 100% 100%)}
#intro img{position:absolute;left:50%;top:50%;width:min(130px,30vw);transform:translate(-50%,-50%);animation:introIn 1.1s ease both}
@keyframes introIn{from{opacity:0}}
#intro .bar{position:absolute;left:50%;top:calc(50% + min(130px,30vw)*.85);width:min(130px,30vw);height:2px;transform:translateX(-50%);background:rgba(255,255,255,.28);overflow:hidden;animation:introIn 1.1s ease both;transition:opacity .4s}
#intro .bar b{display:block;height:100%;width:100%;background:#fff;transform:scaleX(0);transform-origin:left;transition:transform .4s ease-out}
#intro.go .bar{opacity:0}
body.intro{overflow:hidden}
.brand{transition:transform 1s cubic-bezier(.19,1,.22,1)}
body.intro .brand,body.brandwait .brand{transform:translateY(-105%)}
/* pojavljivanje elemenata */
.ln{display:block;clip-path:inset(-.5em -.3em -.06em -.3em)}
.ln>span{display:block;transform:translateY(125%) rotate(3deg);transform-origin:0 100%;opacity:0;filter:blur(3px);transition:transform 1.3s cubic-bezier(.19,1,.22,1),opacity 1.2s ease-out,filter 1.3s ease-out;transition-delay:calc(var(--i,0)*130ms + var(--d,0ms))}
.in .ln>span,.ln.in>span{transform:none;opacity:1;filter:blur(0)}
.fu{opacity:0;transform:translateY(70px);filter:blur(3px);transition:opacity 1.1s cubic-bezier(.19,1,.22,1),transform 1.3s cubic-bezier(.19,1,.22,1),filter 1.1s;transition-delay:var(--d,0ms)}
.fu.in{opacity:1;transform:none;filter:blur(0)}
.over.fx{opacity:0;transform:translateX(-24px);transition:opacity .9s,transform 1.1s cubic-bezier(.19,1,.22,1);transition-delay:var(--d,0ms)}
.over.fx::before{transform:scaleX(0);transform-origin:left;transition:transform 1.1s cubic-bezier(.19,1,.22,1);transition-delay:calc(var(--d,0ms) + 150ms)}
.over.fx.in{opacity:1;transform:none}.over.fx.in::before{transform:none}
.im{clip-path:inset(0 100% 0 0);transition:clip-path .45s cubic-bezier(.77,0,.18,1);transition-delay:var(--d,0ms)}
.im.in{clip-path:inset(0 0 0 0)}
.im .cov{position:absolute;inset:0;z-index:6;background:var(--or);transform-origin:100% 50%;transition:transform .5s cubic-bezier(.77,0,.18,1);transition-delay:calc(var(--d,0ms) + 475ms);pointer-events:none}
.im.in .cov{transform:scaleX(0)}
.im img{transform:scale(1.25);transition:transform 1.2s cubic-bezier(.19,1,.22,1)!important;transition-delay:calc(var(--d,0ms) + 450ms)!important}
.im.in img{transform:none}
.im.done img{transition:transform .9s cubic-bezier(.2,.7,.2,1)!important;transition-delay:0ms!important}
.gw.im.in:hover img{transform:scale(1.05)}
.dj>div.fu{border-top-color:transparent;transition:opacity 1.1s,transform 1.3s cubic-bezier(.19,1,.22,1),filter 1.1s,border-color 1.2s;transition-delay:var(--d,0ms)}
.dj>div.fu.in{border-top-color:#D6D6D6}
.slide.on img{transition:transform 3s ease-out}
body.intro .slide.on img{transform:scale(1.18)}
/* novosti hover */
.nc.fu.in{transition:opacity 1.1s,transform .45s cubic-bezier(.2,.7,.2,1),filter 1.1s,box-shadow .35s;transition-delay:var(--d,0ms)}
.nc:hover{background:var(--or);color:#fff}
.nc.in:hover{transform:none;box-shadow:none}
.nc:hover .meta,.nc:hover .more{color:#fff}
.nc,.nc .meta,.nc .more,.nc h3,.nc .ar{transition-property:opacity,transform,filter,box-shadow!important}

/* tablet / mobile */
@media(max-width:900px){
:root{--u:calc(100vw / 760);--sx:0px}.scrollhint{left:20px;bottom:24px;flex-direction:row;gap:8px;font-size:10px;transform:translateY(10px)}.scrollhint.in{transform:none}.scrollhint svg{width:10px;height:16px}
.brand{min-width:72px;width:72px}.brand .logo{min-height:104px;height:104px}.mbtn{min-height:50px;height:50px}.mlbl{top:62%;font-size:9px}.burger{top:24%;height:9px;min-height:9px}
.hero{height:calc(100vh - 112px);height:calc(100svh - 112px);min-height:540px}.hero .tx{left:20px;right:20px;bottom:64px}.hero .over{margin:0 0 22px 4px;font-size:12px}.hero .h{font-size:clamp(64px,19vw,120px)}
.lang{left:20px;top:24px;font-size:12px}.cap{top:auto;bottom:26px;left:20px;right:auto;font-size:12px}
.over{font-size:12px;line-height:18px}
.about{grid-template-columns:minmax(0,1fr);padding:64px 20px 72px}.about .over{margin:0 0 22px}.about .st{font-size:24px;line-height:1.4;margin-bottom:28px}
.dj{grid-template-columns:minmax(0,1fr);gap:0;margin:8px 0 28px}.dj>div{padding:22px 0 24px}.dj .h{font-size:40px;margin-bottom:8px}.dj p{width:auto;font-size:15px}
.centri{padding:72px 20px 72px}.head{flex-direction:column;align-items:flex-start;gap:16px}.head .over{margin-bottom:14px}.head .h,.news .h{font-size:clamp(52px,14vw,96px)}.head .lead{width:auto;font-size:16px;margin:0}
.cards{grid-template-columns:minmax(0,1fr);gap:16px;margin-top:36px}.gw{height:auto;aspect-ratio:4/5}.gw .bt{left:22px;right:96px;bottom:26px}.gw .h{font-size:clamp(48px,13vw,80px);margin-bottom:10px}.gw p{width:auto;font-size:14px}.gw .go{width:60px;height:60px;right:22px;bottom:26px}.gw .go .ar{width:20px;height:20px}
.games{height:auto;padding:64px 20px 56px;display:flex;flex-direction:column}.games .tx,.games .tx2{position:relative;left:0;top:0;width:auto;margin-top:28px}.games .h{width:auto;margin:16px 0 0;font-size:clamp(52px,14vw,96px)}
.emb{position:absolute;left:0;right:0;top:36px;bottom:auto;height:100vw}.games{padding-top:calc(36px + 54vw)!important}.games p{font-size:19px;line-height:1.55;margin-bottom:26px}.btn.ol{height:56px}
.dir{grid-template-columns:minmax(0,1fr);padding:64px 20px 72px;row-gap:28px}.dir .ph{height:auto;aspect-ratio:642/802;margin:0}.dir .q{font-size:150px;height:82px}
.dir blockquote{font-size:22px;margin-bottom:20px}.dir .nm{font-size:44px}.dir small{font-size:14px}
.news{padding:64px 0 72px}.news .top{padding:0 20px}.news .over{margin-bottom:14px}.news .bar{flex-direction:column;align-items:flex-start;gap:24px;margin:0 0 28px}
.chips{flex-wrap:nowrap;overflow-x:auto;width:calc(100% + 20px);padding-right:20px;scrollbar-width:none}.chips::-webkit-scrollbar{display:none}.chips button{flex:none;height:44px;font-size:14px}
.ctl .circ{display:none}.ctl .btn{margin:0;height:50px;font-size:15px}
.track{padding:0 20px;gap:12px;scroll-padding-inline:20px;scroll-snap-type:x mandatory}.nc{flex-basis:38vw;scroll-snap-align:start;height:auto;aspect-ratio:auto;min-height:290px;padding:14px}.nc .meta{font-size:11px;gap:6px 8px;margin-bottom:12px;flex-wrap:wrap}.nc .meta span{font-size:10px;padding:4px 8px}.nc h3{font-size:16.5px;line-height:1.28}.nc .more{font-size:13px;gap:6px}.nc .bt{min-height:0}
footer{padding:64px 20px 28px}.ftop{grid-template-columns:minmax(0,1fr);height:auto;padding-bottom:44px}footer .over{margin-bottom:14px}.ftop .h{font-size:clamp(44px,12vw,80px);margin-bottom:18px}.ftop p{width:auto;font-size:16px;margin-bottom:26px}footer .btn.ol{height:54px}
.clist{margin:40px 0 0;gap:16px}.clist li{font-size:17px}.clist svg{width:22px;height:22px}
.fcols{grid-template-columns:repeat(2,minmax(0,1fr));height:auto;gap:8px 20px;padding:40px 0 36px}.fcols .flogo{grid-column:1/-1;margin-bottom:20px}.fcols .flogo img{width:96px}
.fcols h5{font-size:11px;margin:16px 0 16px}.fcols a,.fcols p{font-size:15px;line-height:1.45;margin-bottom:10px}.soc{margin-top:0}
.fbot{flex-direction:column;font-size:12px;padding-top:22px;gap:10px}.fbot nav{gap:14px}
.nav{grid-template-columns:minmax(0,1fr);padding:110px 20px 36px}.nmain{align-self:end;padding-top:0}.nav aside{font-size:14px}
.btn{font-size:15px;height:52px;padding:0 20px 0 24px}.about .btn{height:52px}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important}.im .cov{display:none}.ln>span,.fu,.fx,.im,.im img{opacity:1!important;transform:none!important;filter:none!important;clip-path:none!important}#intro{display:none}}
.lb{position:fixed;inset:0;z-index:300;background:rgba(10,10,10,.72);overflow-y:auto;overscroll-behavior:contain;padding:clamp(20px,7vh,90px) 20px;opacity:0;transition:opacity .35s}
.lb.on{opacity:1}
@keyframes navOut{to{opacity:0}}.nav.leave>*{animation:navOut .45s ease forwards}
body.navleave .brand{animation:navOut .45s ease forwards}
.lbp{position:relative;margin:0 auto;background:#fff;color:var(--bk);width:min(calc(900*var(--u)),100%);min-width:min(560px,100%);transform:translateY(24px);transition:transform .5s cubic-bezier(.2,.7,.2,1)}
.lbs{padding:calc(80*var(--u)) calc(80*var(--u)) calc(76*var(--u))}
.lb.on .lbp{transform:none}
.lbm{display:flex;align-items:center;gap:16px;font-size:14px;color:var(--mg);margin-bottom:26px}
.lbm span{background:var(--bg2);color:var(--bk);border-radius:20px;padding:6px 12px;font:700 12px/1.2 'Poppins';letter-spacing:.08em}
.lbh{margin:0 0 24px;padding-right:60px;font:600 calc(48*var(--u))/1.18 'Poppins';font-size:max(24px,calc(48*var(--u)));letter-spacing:-.02em}
.lbt p{margin:0 0 18px;font-size:16px;line-height:1.7;color:var(--gr)}.lbt p:last-child{margin:0}
.lbd:empty{display:none}.lbd{margin-top:32px;padding-top:26px;border-top:1px solid #E4E4E4;display:flex;flex-wrap:wrap;gap:8px}
.lbd h4{width:100%;margin:0 0 6px;font:700 12px 'Poppins';letter-spacing:.12em;text-transform:uppercase;color:var(--mg)}
.lbd a{display:inline-flex;align-items:center;gap:8px;height:42px;padding:0 16px;border:1.5px solid #D6D6D6;border-radius:30px;font:600 14px 'Poppins';color:var(--bk)}
.lbd em{font-style:normal;font-size:11px;color:var(--mg)}.lbd .ar{width:15px;height:15px;color:var(--or)}
.lbm .lbs-st{background:var(--bg2);color:var(--gr)}.lbm .lbs-st.on{background:var(--or);color:#fff}
.lbx{position:absolute;z-index:2;top:22px;right:22px;width:52px;height:52px;border-radius:50%;border:0;background:transparent;box-shadow:inset 0 0 0 2px var(--bk);color:var(--bk);display:grid;place-items:center;cursor:pointer;transition:background .3s,color .3s}
.lbx:hover{background:var(--bk);color:#fff}
@media(max-width:900px){.lb{padding:14px}.lbs{padding:76px 22px 30px}.lbh{padding-right:0}.lbx{top:14px;right:14px;width:46px;height:46px;background:#fff}.lbx:hover{background:var(--bk)}}
@view-transition{navigation:auto}
::view-transition-old(root),::view-transition-new(root){animation-duration:.35s}

/* paralaksa glavnog banera */
.hero .slide picture{will-change:transform;transform:translate3d(0,var(--px,0px),0)}
@media(prefers-reduced-motion:reduce){.hero .slide picture{transform:none}}
</style>
</head>
<body class="intro">
<div id="intro" role="status" aria-label="Učitavanje"><img src="img/logo-white.svg" alt=""><i class="bar"><b id="ibar"></b></i></div>

<div class="brand" id="brand">
  <a class="logo" href="#top" aria-label="ZOI'84 – naslovna"><img src="img/logo-white.svg" alt="ZOI'84"></a>
  <button class="mbtn" id="mb" aria-expanded="false" aria-controls="nav" aria-label="Meni">
    <span class="burger" aria-hidden="true"><i></i><i></i></span>
    <span class="mlbl"><span>MENU</span><span>ZATVORI</span></span>
  </button>
</div>

<nav class="nav" id="nav" aria-label="Glavni meni" inert>
  <div class="nmain">
  <div class="nlang"><a href="#top" class="on" aria-current="true" lang="bs">Bosanski</a><a href="index-en.html" lang="en" hreflang="en">English</a></div>
  <ul>
    <li><a href="#top" class="on" aria-current="page">Početna</a></li>
    <li><a href="o-nama.html">O nama</a></li>
    <li><a href="nasljedje.html">Naslijeđe '84</a></li>
    <li><a href="novosti.html">Novosti</a></li>
    <li><a href="dokumenti.html">Dokumenti</a></li>
    <li><a href="konkursi.html">Konkursi</a></li>
  </ul>
  </div>
  <aside><b>KONTAKT</b>033 212 035<br>marketing@zoi84.ba<b>ADRESA</b>Alipašina b.b.<br>71 000 Sarajevo, BiH</aside>
</nav>

<div class="page">
<header class="hero" id="top">
  <div class="slide on"><picture><source media="(max-width:900px)" srcset="img/hero-kosarka-mob.jpg"><img src="img/hero-kosarka-desktop.jpg" alt="Košarkaška utakmica u Olimpijskoj dvorani Zetra"></picture></div>
  <div class="slide"><picture><source media="(max-width:900px)" srcset="img/hero-skijanje-mob.jpg"><img src="img/hero-skijanje-desktop.jpg" alt="Skijaš na FIS Europa Cupu na Bjelašnici"></picture></div>
  <div class="slide"><picture><source media="(max-width:900px)" srcset="img/hero-koncerti-mob.jpg"><img src="img/hero-koncerti-desktop.jpg" alt="Publika na koncertu u dvorani Zetra"></picture></div>
  <div class="shade"></div>
  <a class="lang" href="index-en.html" hreflang="en">BS / <span style="opacity:.55">EN</span></a>
  <a class="scrollhint" href="#ko-smo-mi" aria-label="Skrolajte dolje"><span>Scroll</span><svg viewBox="0 0 12 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 1v17M1.5 13.5 6 18l4.5-4.5"/></svg></a>
  <div class="tx"><p class="over w">KJP ZOI'84</p><h1 class="h">Mjesto<br>velikih<br>događaja</h1></div>
</header>

<section class="about" id="ko-smo-mi">
  <div><p class="over">O nama</p></div>
  <div>
    <p class="st">Od 1984. godine povezujemo Sarajevo sa sportom, planinama i velikim događajima. Upravljamo olimpijskim centrima Bjelašnica–Igman i Zetra, čuvajući njihovo naslijeđe i razvijajući prostore za nove generacije.</p>
    <div class="dj">
      <div><h3 class="h">Sport</h3><p>Prostori za rekreaciju, treninge i sportska takmičenja.</p></div>
      <div><h3 class="h">Događaji</h3><p>Koncerti, sajmovi i susreti koji okupljaju ljude.</p></div>
      <div><h3 class="h">Turizam</h3><p>Olimpijske planine i aktivan odmor nadomak Sarajeva.</p></div>
    </div>
    <a class="btn" href="o-nama.html">Više o nama <svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
  </div>
</section>

<section class="games" id="sarajevo-1984">
  <div class="tx">
    <p class="over w">Sarajevo 1984</p>
    <h2 class="h">Igre koje su<br>oblikovale<br>Sarajevo</h2>
  </div>
  <div class="tx2">
    <p>U februaru 1984. Sarajevo je ugostilo XIV Zimske olimpijske igre i postalo centar svjetskog sporta. Igre su ostavile naslijeđe koje i danas živi kroz naše olimpijske objekte. Po tim igrama ZOI'84 nosi svoje ime.</p>
    <a class="btn ol" href="nasljedje.html">Istražite naslijeđe <svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
  </div>
  <div class="emb" id="zoi3d" data-color="#D8462A" aria-hidden="true"></div>
</section>

<section class="centri" id="centri">
  <div class="head">
    <div><p class="over">Olimpijski centri</p><h2 class="h">Dva olimpijska<br>centra</h2></div>
    <p class="lead">Od planinskih staza do velike gradske dvorane. Dva olimpijska centra, različiti sadržaji i jedno zajedničko naslijeđe.</p>
  </div>
  <div class="cards">
    <a class="gw" href="o-nama.html#bjelasnica">
      <img src="img/bjelasnica-dron.jpg" alt="Bjelašnica pod snijegom iz zraka" style="object-position:24% 50%">
      <div class="bt"><h3 class="h">Bjelašnica</h3><p>Olimpijska planina s vrhunskim skijaškim stazama i jedinstvenom prirodom. Destinacija za sport i rekreaciju tokom cijele godine.</p></div>
      <span class="circ go" aria-label="Otkrijte Bjelašnicu"><svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
    </a>
    <a class="gw" href="o-nama.html#zetra">
      <img src="img/zetra-zrak.jpg" alt="Olimpijski centar Zetra iz zraka" style="object-position:47% 40%">
      <div class="bt"><h3 class="h">Zetra</h3><p>Olimpijska dvorana i jedan od simbola Sarajeva 1984. godine. Središte sportskih, kulturnih i zabavnih događaja tokom cijele godine.</p></div>
      <span class="circ go" aria-label="Otkrijte Zetru"><svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
    </a>
  </div>
</section>



<section class="news" id="novosti">
  <div class="top">
    <p class="over">Novosti</p>
    <div class="bar">
      <h2 class="h">Novosti i<br>obavijesti</h2>
      <div class="ctl">
        <a class="btn" href="novosti.html">Sve obavijesti <svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <button class="circ l" id="np" aria-label="Prethodne"><svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
        <button class="circ" id="nn" aria-label="Sljedeće"><svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
      </div>
    </div>
  </div>
  <div class="track" id="tr"></div>
</section>
<section class="dir">
  <div class="ph"><img src="img/direktor.jpg" alt="Admir Bukva, direktor KJP ZOI'84" onerror="this.remove()"></div>
  <div>
    <div class="q" aria-hidden="true">“</div>
    <blockquote>Naša odgovornost nije samo čuvati ono što su nam Olimpijske igre 1984. ostavile, već stvarati novu vrijednost za generacije koje dolaze. Želimo da olimpijski objekti Sarajeva budu mjesta koja žive, okupljaju ljude i razvijaju se zajedno s gradom.</blockquote>
    <div class="nm">Admir Bukva</div>
    <small>Direktor KJP ZOI'84 Olimpijski centar Sarajevo</small>
  </div>
</section>

<footer id="kontakt">
  <div class="ftop">
    <div>
      <p class="over w">Kontakt</p>
      <h2 class="h">Imate pitanje ili<br>poslovnu ponudu?</h2>
      <p>Javite nam se za zakup prostora, saradnju, medijske upite ili bilo koje pitanje o našem radu.</p>
      <a class="btn ol" href="#kontakt">Kontaktirajte nas <svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
    <ul class="clist">
      <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1z"/></svg>033 212 035</li>
      <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5L12 13l8.5-6.5"/></svg>marketing@zoi84.ba</li>
      <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>Alipašina b.b., 71 000 Sarajevo, BiH</li>
    </ul>
  </div>
  <div class="fcols">
    <div class="flogo"><img src="img/logo-footer.svg" alt="ZOI'84 – OCS"></div>
    <div><h5>ZOI'84</h5><a href="o-nama.html">O nama</a><a href="nasljedje.html">Naslijeđe '84</a><a href="novosti.html">Novosti</a><a href="konkursi.html">Karijere</a></div>
    <div><h5>DOKUMENTI</h5><a href="dokumenti.html#nabavke">Javne nabavke</a><a href="konkursi.html">Konkursi za posao</a><a href="dokumenti.html#izvjestaji">Izvještaji</a><a href="dokumenti.html#pristup">Pristup informacijama</a></div>
    <div><h5>PRATITE NAS</h5><div class="soc">
      <a href="https://www.facebook.com/zoi84ocs/" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M14.5 8H17V4.2h-2.9C11.2 4.2 10 6 10 8.5V11H7.5v3.8H10V22h4v-7.2h2.8l.6-3.8H14V9c0-.6.3-1 .5-1z"/></svg></a>
      <a href="https://www.instagram.com/zoi84ocs/" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r="1" fill="currentColor"/></svg></a>
      <a href="https://www.youtube.com/channel/UC6n0Kcd6Ip3v-0Ez6NFuIew" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="M10 9.2l5 2.8-5 2.8z" fill="currentColor" stroke="none"/></svg></a>
    </div></div>
  </div>
  <div class="fbot"><span>© 2026 KJP ZOI'84 Olimpijski centar Sarajevo d.o.o.</span><nav aria-label="Pravne stranice"><a href="zastita-podataka.html">Zaštita ličnih podataka</a></nav><span>Dizajn i razvoj: MANZEN</span></div>
</footer>
</div>

<script>
{
  const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
  const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
  // menu
  const brand=$('#brand'), nav=$('#nav'), mb=$('#mb');
  const setNav=o=>{brand.classList.toggle('open',o);nav.classList.toggle('open',o);nav.inert=!o;mb.setAttribute('aria-expanded',o);document.body.style.overflow=o?'hidden':''};
  mb.addEventListener('click',()=>setNav(!nav.classList.contains('open')));
  $$('#nav a').forEach(a=>a.addEventListener('click',()=>setNav(false)));
  document.addEventListener('keydown',e=>{if(e.key==='Escape')setNav(false)});
  // hero: tri fotografije (skijanje, košarka, koncerti) se izmjenjuju
  const slides=$$('.slide'); let cur=0;
  const show=i=>{cur=i;slides.forEach((s,k)=>s.classList.toggle('on',k===i))};
  const startSlider=()=>{if(!reduce&&!window._sl)window._sl=setInterval(()=>show((cur+1)%slides.length),1500)};
  // news
  const arrow='<svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
  const news=<?= news_json($db, 9) ?>;
  const tr=$('#tr');
  tr.innerHTML=news.map(n=>`<a class="nc ${n.c||''}" href="#" data-k="${n.k}" data-p="${(n.p||'').replace(/"/g,'&quot;')}" data-docs="${(n.docs||'').replace(/"/g,'&quot;')}"><div><div class="meta"><span>${n.t}</span>${n.d}</div><h3>${n.h}</h3></div><div class="bt"><span class="more">Pročitaj više ${arrow}</span></div></a>`).join('');
  const step=()=>{const c=tr.querySelector('.nc:not([hidden])');return c?c.getBoundingClientRect().width+parseFloat(getComputedStyle(tr).columnGap||0):400};
  // povlačenje novosti mišem
  {let down=false,sx=0,sl=0,moved=false;
   tr.addEventListener('pointerdown',e=>{if(e.pointerType!=='mouse'||e.button!==0)return;down=true;moved=false;sx=e.clientX;sl=tr.scrollLeft});
   addEventListener('pointermove',e=>{if(!down)return;const dx=e.clientX-sx;if(!moved&&Math.abs(dx)>5){moved=true;tr.classList.add('drag')}if(moved){tr.scrollLeft=sl-dx;e.preventDefault()}});
   addEventListener('pointerup',()=>{if(!down)return;down=false;if(moved){const snap=step();const tgt=Math.round(tr.scrollLeft/snap)*snap;tr.classList.remove('drag');tr.scrollTo({left:tgt,behavior:'smooth'})}});
   tr.addEventListener('click',e=>{if(moved){e.preventDefault();e.stopPropagation();moved=false}},true);
   tr.addEventListener('dragstart',e=>e.preventDefault());}
  $('#nn').addEventListener('click',()=>tr.scrollBy({left:step(),behavior:'smooth'}));
  $('#np').addEventListener('click',()=>tr.scrollBy({left:-step(),behavior:'smooth'}));
  // reveal
  // ===== pojavljivanje elemenata =====
  // svi naslovi i prvi paragraf: stvarni redovi (riječi grupirane po visini), red po red s blurom
  const lineSplit=el=>{if(!el.dataset.src)el.dataset.src=el.innerHTML.trim();
    const segs=el.dataset.src.split(/<br\s*\/?>/i).map(t=>t.replace(/<[^>]+>/g,'').trim());
    el.innerHTML=segs.map(t=>t.split(/\s+/).map(w=>`<span class="w" style="white-space:nowrap">${w}</span>`).join(' ')).join('<br>');
    const rows=[];let top=null;el.querySelectorAll('.w').forEach(w=>{const t=w.offsetTop;if(top===null||Math.abs(t-top)>4){rows.push([]);top=t}rows[rows.length-1].push(w.textContent)});
    el.innerHTML=rows.map((r,i)=>`<span class="ln"><span style="--i:${i}">${r.join(' ')}</span></span>`).join('')};
  const lp=$$('h1.h, h2.h, .gw .h, .dj .h, .dir .nm, .about .st');
  $$('.about .st').forEach(el=>el.style.setProperty('--d','150ms'));
  const doLines=()=>lp.forEach(lineSplit);
  (document.fonts?document.fonts.ready:Promise.resolve()).then(doLines);
  let rt,lw=innerWidth;addEventListener('resize',()=>{clearTimeout(rt);rt=setTimeout(()=>{if(innerWidth!==lw){lw=innerWidth;doLines()}},200)});
  const mark=(sel,cls,step=0,base=0)=>$$(sel).forEach((el,i)=>{el.classList.add(cls);if(step||base)el.style.setProperty('--d',(base+i*step)+'ms')});
  const group=(parentSel,childSel,cls,step,base=0)=>$$(parentSel).forEach(p=>[...p.querySelectorAll(childSel)].forEach((el,i)=>{el.classList.add(cls);el.style.setProperty('--d',(base+i*step)+'ms')}));
  mark('.over','fx');
  mark('.games .tx2 p, .head .lead, .dir blockquote, .ftop p','fu',0,250);
  mark('.about>div>.btn, .games .tx2 .btn, .ftop .btn','fu',0,450);
  mark('.dir small','fu',0,350);
  mark('.news .ctl','fu',0,300);
  mark('.dir .q','fu');
  mark('.lang','fu',0,0);
  group('.dj','.dj>div','fu',140,150);
  group('.cards','.gw','im',90);
  mark('.dir .ph','im');
  mark('.nc','fu');
  group('.clist','li','fu',110,200);
  group('.fcols','.fcols>div','fu',110);
  mark('.fbot','fu',0,200);
  const heads=lp.filter(h=>!h.closest('.hero'));
  const io=new IntersectionObserver(es=>es.forEach(e=>{if(!e.isIntersecting)return;const el=e.target;el.classList.add('in');io.unobserve(el);
    const d=parseFloat(el.style.getPropertyValue('--d'))||0;setTimeout(()=>el.style.setProperty('--d','0ms'),d+1600)}),{threshold:.18,rootMargin:'0px 0px -6% 0px'});
  const late=$$('.games .tx .h, .games .tx .over, .games .tx2 p, .games .tx2 .btn');
  // animacije ispod bannera kreću tek kad preloader nestane
  const revealQ=[];const whenReady=f=>revealQ.push(f);
  whenReady(()=>[...heads,...$$('.fu,.fx')].filter(el=>!el.closest('.hero')&&!el.classList.contains('nc')&&!late.includes(el)).forEach(el=>io.observe(el)));
  // naslov o Olimpijskim igrama kreće tek kad se odskrola još ~20% ekrana
  // (rootMargin se ignorira kad je stranica u iframeu, pa se mjeri ručno pri skrolu)
  const lh=$('.games .tx .h');let lateDone=false;
  const chkLate=()=>{if(lateDone||!lh)return;if(lh.getBoundingClientRect().top<innerHeight*.55){lateDone=true;late.forEach(el=>el.classList.add('in'));removeEventListener('scroll',chkLate)}};
  addEventListener('scroll',chkLate,{passive:true});addEventListener('resize',chkLate);whenReady(chkLate);
  const io3=new IntersectionObserver(es=>es.forEach(e=>{if(!e.isIntersecting)return;io3.unobserve(e.target);e.target.querySelectorAll('.nc').forEach(c=>c.classList.add('in'))}),{threshold:.15});
  whenReady(()=>$$('.track').forEach(t=>io3.observe(t)));
  // elementi s clip-pathom nisu "vidljivi" za IntersectionObserver, pa se prati roditelj
  // fotografije: narančasta ploha pa slika; svaka se otkriva tek kad dođe u ekran (getBoundingClientRect ne ovisi o clip-pathu)
  $$('.im').forEach(el=>el.insertAdjacentHTML('beforeend','<span class="cov" aria-hidden="true"></span>'));
  let pend=$$('.im');
  const chkIm=()=>{if(!pend.length)return;const lim=innerHeight*.88;pend=pend.filter(c=>{const r=c.getBoundingClientRect();if(r.top<lim&&r.bottom>0){c.classList.add('in');const d=parseFloat(c.style.getPropertyValue('--d'))||0;setTimeout(()=>{c.classList.add('done');c.style.setProperty('--d','0ms')},d+1700);return false}return true})};
  addEventListener('scroll',chkIm,{passive:true});addEventListener('resize',chkIm);whenReady(chkIm);
  // ===== intro: mali logo na narančastoj (fade in), ploha se povuče u gornji desni kut, pa se spusti logo s menijem =====
  const intro=$('#intro');
  const heroIn=()=>{$$('.hero .over, .hero .h, .hero .lang, .scrollhint').forEach(el=>el.classList.add('in'));startSlider()};
  const revealAll=()=>{revealQ.splice(0).forEach(f=>f());$$('.about .over').forEach(el=>{if(el.getBoundingClientRect().bottom<=innerHeight)el.classList.add('in')})};
  $$('.hero .over').forEach(el=>el.classList.add('fx'));$('.hero .over').style.setProperty('--d','500ms');
  if(reduce||!intro){intro&&intro.remove();document.body.classList.remove('intro');heroIn();revealAll()}
  else{
    scrollTo(0,0);
    const go=()=>{
      if(intro.dataset.go||!document.body.contains(intro))return;intro.dataset.go=1;
      document.body.classList.add('brandwait');document.body.classList.remove('intro');
      intro.classList.add('go');
      setTimeout(heroIn,500);
      setTimeout(()=>{intro.remove();document.body.classList.remove('brandwait');setTimeout(revealAll,250)},1250);
    };
    // preloader: čeka da se učitaju sve slike, fontovi i stranica (najmanje 1,2 s zbog fade ina)
    const t0=performance.now(), bar=$('#ibar');
    const imgs=$$('img').filter(i=>!intro.contains(i));
    let done=0;const total=imgs.length+1;
    const tick=()=>{done++;bar.style.transform=`scaleX(${Math.min(1,done/total)})`};
    const imgReady=imgs.map(i=>i.complete&&i.naturalWidth?(tick(),Promise.resolve()):new Promise(r=>{const f=()=>{tick();r()};i.addEventListener('load',f,{once:true});i.addEventListener('error',f,{once:true})}));
    const fontsReady=(document.fonts?document.fonts.ready:Promise.resolve()).then(tick);
    const pageReady=new Promise(r=>document.readyState==='complete'?r():addEventListener('load',r,{once:true}));
    Promise.all([...imgReady,fontsReady,pageReady]).then(()=>{bar.style.transform='scaleX(1)';setTimeout(go,Math.max(450,1200-(performance.now()-t0)))});
    setTimeout(go,20000); // sigurnosni izlaz ako nešto zapne
  }
}
</script>
<script src="js/three.min.js"></script>
<script src="js/zoi3d.js"></script>
<script src="js/lightbox.js"></script>
<script src="js/lenis.min.js"></script>
<script src="js/smooth.js"></script>
<script src="js/menu.js"></script>
<script>
/* paralaksa glavnog banera: slika se pomiče sporije od stranice */
(function(){
  var h=document.querySelector('header.hero');if(!h||matchMedia('(prefers-reduced-motion: reduce)').matches)return;
  var q=0;function upd(){q=0;var r=h.getBoundingClientRect();if(r.bottom<0)return;h.style.setProperty('--px',(Math.max(0,-r.top)*.4).toFixed(1)+'px')}
  addEventListener('scroll',function(){if(!q)q=requestAnimationFrame(upd)},{passive:true});addEventListener('resize',upd);upd();
})();
</script>
</body>
</html>

