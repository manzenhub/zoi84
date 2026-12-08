<?php defined('SITE_DIR') || exit; ?><!DOCTYPE html>
<html lang="bs">
<head>
<meta charset="utf-8">
<script>document.documentElement.style.background='#FF5F25'</script>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>O nama – ZOI'84</title>
<link rel="alternate" hreflang="en" href="o-nama-en.html">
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

/* ================= O NAMA ================= */
.hero.on-h{height:50vh;height:50svh;min-height:400px}
.hero.on-h .h{font-size:min(calc(150*var(--u)),calc(50svh * .19))}
.hero.on-h .tx{bottom:calc(70*var(--u))}
.mvv{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:calc(40*var(--u));padding:calc(150*var(--u)) calc(128*var(--u) + var(--sx)) calc(160*var(--u));background:var(--or);color:#fff}
.mvv{position:relative;overflow:hidden}.mvv>div{position:relative;z-index:2;border-top:0;padding-top:0;pointer-events:none}
@media(min-width:901px){.mvv{padding-top:calc(215*var(--u))!important;padding-bottom:calc(215*var(--u))!important}}
.mvvflake{position:absolute;z-index:1;top:50%;left:0;height:100%;width:auto;transform:translate(-50%,calc(-50% + var(--py,0px)));pointer-events:none;will-change:transform}
@media(min-width:901px){.mvvflake{top:100%;left:50%;height:185%}}
.mvv .h{font-size:calc(64*var(--u));line-height:1;margin-bottom:calc(18*var(--u))}
.mvv .h{color:#fff}.mvv p{margin:0;color:#fff;font-size:16px;line-height:1.65;max-width:calc(440*var(--u))}
.jump{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:calc(32*var(--u));padding:0 calc(128*var(--u) + var(--sx)) calc(160*var(--u))}
.jump a{position:relative;display:flex;align-items:flex-end;justify-content:space-between;height:calc(300*var(--u));min-height:170px;padding:calc(44*var(--u));background:var(--or);color:#fff;overflow:hidden}
.jump a:nth-child(2){background:var(--bk)}
.jump b{font:400 calc(96*var(--u))/.95 var(--hf);text-transform:uppercase}
.jump .circ{background:#fff;color:var(--or)}.jump a:nth-child(2) .circ{color:var(--bk)}
.ctr{padding:calc(150*var(--u)) 0 calc(160*var(--u))}
.ctr.gray{background:var(--bg2)}
.ctr.line{position:relative;padding-top:calc(150*var(--u))}
.ctr.line::before{content:'';position:absolute;top:0;left:calc(128*var(--u) + var(--sx));right:calc(128*var(--u) + var(--sx));height:1.5px;background:#D6D6D6}
#bjelasnica{padding-bottom:calc(150*var(--u))}
.ctr .inv .nc:hover{background:var(--or)}
.ctr .head{padding:0 calc(128*var(--u) + var(--sx))}
.gbar,.ibar{display:flex;justify-content:space-between;align-items:center;padding:0 calc(128*var(--u) + var(--sx));margin:calc(80*var(--u)) 0 calc(36*var(--u))}
.gc{font:600 14px 'Poppins';letter-spacing:.14em;color:var(--mg)}
.gal .gi{flex:0 0 calc(980*var(--u));height:calc(660*var(--u));margin:0;position:relative;overflow:hidden;scroll-snap-align:start;background:#222}
.gal .gi img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;pointer-events:none}
.gal.drag .gi{pointer-events:none}
.gal{user-select:none;-webkit-user-select:none}.gal img{-webkit-user-drag:none}
.cdesc{display:grid;grid-template-columns:minmax(0,1fr) calc(460*var(--u));gap:calc(110*var(--u));padding:calc(90*var(--u)) calc(128*var(--u) + var(--sx)) 0}
.about{padding:calc(150*var(--u)) calc(128*var(--u) + var(--sx)) calc(150*var(--u))}.about .st{margin:0}
.ctr,.ctr.line,.upr,.mvv{padding-top:calc(150*var(--u));padding-bottom:calc(150*var(--u))}
.kul li{padding:0}.kul ul{border-bottom:1px solid #D6D6D6}.kul li:last-child{border-bottom:0}
.ki{display:grid;grid-template-columns:calc(90*var(--u)) minmax(0,1fr) 18px;align-items:center;gap:16px;padding:calc(18*var(--u)) 0;color:inherit;cursor:pointer}
.ki .meta{font:600 13px 'Poppins';color:var(--mg)}.ki .meta span{display:none}
.ki h3{margin:0;font:600 16px/1.4 'Poppins';transition:color .3s}
.ki .ar{width:18px;height:18px;color:var(--mg);transition:transform .3s,color .3s}

.kmore{margin-top:calc(26*var(--u));display:inline-flex;align-items:center;gap:10px;background:none;border:0;padding:0;font:700 13px 'Poppins';letter-spacing:.12em;text-transform:uppercase;color:var(--bk);cursor:pointer}
.kmore span{display:grid;place-items:center;width:28px;height:28px;border-radius:50%;background:var(--or);color:#fff;font-size:18px;line-height:1}
@media(min-width:901px){.cdesc{grid-template-columns:minmax(0,1fr) calc(560*var(--u))!important}}
.cp2{margin:calc(44*var(--u)) 0 0;max-width:calc(820*var(--u));font-size:16px;line-height:1.75;color:var(--gr)}
.cbtn{margin-top:calc(50*var(--u))}
.ctr .head .over{margin-bottom:calc(44*var(--u))}
.clink{display:inline-flex;align-items:center;gap:10px;margin-top:calc(36*var(--u));font:700 15px 'Poppins';color:var(--bk);border-bottom:2px solid var(--or);padding-bottom:6px;transition:gap .3s}
.clink .ar{width:16px;height:16px}.clink:hover{gap:16px}
.cp{margin:0;font-size:calc(34*var(--u));line-height:1.45;font-weight:500;letter-spacing:-.01em}
.offer h4{margin:0 0 calc(18*var(--u));font:700 13px 'Poppins';letter-spacing:.14em;text-transform:uppercase;color:var(--mg)}
.offer ul{list-style:none;margin:0;padding:0}
.offer li{padding:calc(16*var(--u)) 0;border-top:1px solid #D6D6D6;font-size:16px;font-weight:600}
.offer li:last-child{border-bottom:1px solid #D6D6D6}
.ih{margin:0;font:400 calc(84*var(--u))/1 var(--hf);text-transform:uppercase}
.ibar{margin-top:calc(130*var(--u))}
.ctr .inv .nc{background:var(--bg2)}.ctr.gray .inv .nc{background:#fff}
.ctr.gray .nc .meta span{background:var(--bg2)}
.nc .val{font:600 13px 'Poppins';letter-spacing:.08em;text-transform:uppercase;color:var(--mg)}
.nc:hover .val{color:#fff}
.upr{padding:calc(150*var(--u)) calc(128*var(--u) + var(--sx)) calc(160*var(--u));background:var(--bg2)}
.uhead{display:grid;grid-template-columns:calc(560*var(--u)) minmax(0,1fr);gap:calc(110*var(--u));align-items:center}
.upr .ph{position:relative;aspect-ratio:642/802;overflow:hidden;background:linear-gradient(160deg,#2c323d,#141820)}
.upr .ph img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.uhead{margin-top:calc(90*var(--u))}
.unm{margin:0;font:600 calc(54*var(--u))/1.15 'Poppins';letter-spacing:-.025em}
.ubio small{display:block;margin:calc(18*var(--u)) 0 calc(44*var(--u));color:var(--mg);font:600 14px 'Poppins';letter-spacing:.04em}
.ubio .bio{margin:0 0 calc(22*var(--u));max-width:calc(680*var(--u));font-size:16px;line-height:1.7;color:var(--gr)}
.tlist{margin-top:calc(110*var(--u))}
.tlh{margin:0 0 calc(40*var(--u));font:400 calc(84*var(--u))/1 var(--hf);text-transform:uppercase}
.tlist ul{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));column-gap:calc(80*var(--u))}
.tlist li{display:flex;flex-direction:column;align-items:flex-start;gap:6px;padding:calc(26*var(--u)) 0;border-top:1px solid #D6D6D6}
.tlist li:nth-last-child(-n+2){border-bottom:1px solid #D6D6D6}
.tlist b{font:600 calc(36*var(--u))/1.25 'Poppins';font-size:max(20px,calc(36*var(--u)))}
.tlist li span{font-size:15px;color:var(--gr);text-align:left}
.org{padding:calc(150*var(--u)) calc(128*var(--u) + var(--sx)) calc(160*var(--u))}
.org .head{margin-bottom:calc(80*var(--u))}
.ogrid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:calc(32*var(--u))}
.ogrid a{display:flex;flex-direction:column;justify-content:space-between;min-height:calc(340*var(--u));padding:calc(40*var(--u));background:var(--bg2);transition:background .35s,color .35s}
.ogrid a:hover{background:var(--or);color:#fff}
.ogrid h3{margin:0 0 calc(16*var(--u));font:600 calc(34*var(--u))/1.2 'Poppins'}
.ogrid p{margin:0;font-size:16px;line-height:1.6;color:var(--gr);transition:color .35s}
.ogrid a:hover p{color:rgba(255,255,255,.9)}
.ogrid .circ{align-self:flex-end;margin-top:calc(30*var(--u))}
.ogrid a:hover .circ{background:#fff;color:var(--or)}
.cta{background:linear-gradient(90deg,rgba(10,10,10,.82),rgba(10,10,10,.45)),url(img/kosarka.jpg) center 40%/cover no-repeat #0B0B0B;color:#fff;padding:calc(170*var(--u)) calc(128*var(--u) + var(--sx));display:grid;grid-template-columns:minmax(0,1fr) calc(520*var(--u));gap:calc(80*var(--u));align-items:end}
.cta .over{color:rgba(255,255,255,.7);margin-bottom:calc(40*var(--u))}
.cta .h{font-size:calc(150*var(--u));line-height:.92}
.cta p{margin:0 0 calc(34*var(--u));font-size:16px;line-height:1.65}
@media(max-width:900px){
.mvv{grid-template-columns:minmax(0,1fr);gap:32px;padding:72px 20px!important}.mvv>div{padding:0}.mvv .h{font-size:40px;margin-bottom:8px}.mvv p{max-width:none}
.jump{grid-template-columns:minmax(0,1fr);gap:12px;padding:0 20px 72px}.jump a{height:150px;padding:22px}.jump b{font-size:44px}
.ctr{padding:72px 0}.ctr .head{padding:0 20px}
.gbar,.ibar{padding:0 20px;margin:32px 0 18px}
.gal .gi{flex-basis:82vw;height:auto;aspect-ratio:4/3}
.cdesc{grid-template-columns:minmax(0,1fr);gap:32px;padding:36px 20px 0}.cp{font-size:20px}
.ih{font-size:36px}.ibar{margin-top:56px}
.upr{padding:72px 20px}.uhead{grid-template-columns:minmax(0,1fr);gap:28px}.uhead{margin-top:36px}.unm{font-size:30px}.tlist b{font-size:22px!important}.cbtn{margin-top:26px}.ctr .head .over{margin-bottom:20px}.ubio small{margin:10px 0 24px}
.tlist{margin-top:48px}.tlh{font-size:36px;margin-bottom:18px}.tlist ul{grid-template-columns:minmax(0,1fr)}.tlist li:nth-last-child(2){border-bottom:0}.tlist li{flex-direction:column;gap:4px;padding:16px 0}.tlist li span{text-align:left}
.hero.on-h{height:50svh;min-height:380px}.hero.on-h .tx{bottom:48px}
.ctr.line::before{left:20px;right:20px}#bjelasnica{padding-bottom:72px}
.about{padding:64px 20px!important}.ctr,.ctr.line,.upr{padding-top:72px!important;padding-bottom:72px!important}.ki{grid-template-columns:52px minmax(0,1fr) 16px;padding:14px 0}.kmore{margin-top:18px}
.org{padding:72px 20px}.org .head{margin-bottom:32px}.ogrid{grid-template-columns:minmax(0,1fr);gap:12px}.ogrid a{min-height:0;padding:24px}.ogrid h3{font-size:22px}
.cta{grid-template-columns:minmax(0,1fr);gap:28px;padding:80px 20px;background:linear-gradient(180deg,rgba(10,10,10,.55),rgba(10,10,10,.85)),url(img/kosarka.jpg) center 40%/cover no-repeat #0B0B0B}.hero.on-h .h{font-size:clamp(46px,12.5vw,84px)}.inv .nc .bt{flex-direction:column;align-items:flex-start;gap:6px}.cta .h{font-size:clamp(52px,14vw,96px)}
}

/* paralaksa glavnog banera */
.hero .slide picture{will-change:transform;transform:translate3d(0,var(--px,0px),0)}
@media(prefers-reduced-motion:reduce){.hero .slide picture{transform:none}}

/* organi upravljanja: grupe (izvršni direktori, nadzorni odbor, odbor za reviziju) */
.tgrp+.tgrp{margin-top:calc(80*var(--u))}
.tgrp h4{margin:0 0 calc(22*var(--u));font:600 13px 'Poppins';letter-spacing:.18em;text-transform:uppercase;color:var(--mg)}
.tgrp ul{border-bottom:1px solid #D6D6D6}
.tlist .tgrp li:nth-last-child(-n+2){border-bottom:0}
@media(max-width:900px){.tgrp+.tgrp{margin-top:44px}.tgrp h4{margin-bottom:12px}}

/* organizaciona shema: razine povezane linijom, u svakoj razini kutije s imenima */
.osh{margin-top:calc(110*var(--u));display:flex;flex-direction:column;gap:calc(56*var(--u))}
.olvl{position:relative;display:grid;grid-template-columns:repeat(var(--n),minmax(0,1fr));gap:calc(30*var(--u));max-width:calc(1100*var(--u))}
.olvl[style*="--n:1"]{max-width:calc(535*var(--u))}
.olvl+.olvl::before{content:'';position:absolute;left:calc(30*var(--u));top:calc(-56*var(--u));height:calc(56*var(--u));width:1.5px;background:var(--or)}
.obox{background:#fff;padding:calc(30*var(--u)) calc(34*var(--u));border-top:3px solid var(--or)}
.obox.top{background:var(--bk);border-top-color:var(--bk)}
.obox.top h4{color:#fff;margin:0}
.obox h4{margin:0 0 calc(18*var(--u));font:600 13px 'Poppins';letter-spacing:.16em;text-transform:uppercase;color:var(--mg)}
.obox ul{list-style:none;margin:0;padding:0}
.obox li{display:flex;flex-direction:column;gap:2px;padding:12px 0;border-top:1px solid #E2E2E2}
.obox li:first-child{border-top:0;padding-top:0}
.obox li:last-child{padding-bottom:0}
.obox b{font:600 22px/1.3 'Poppins'}
.obox span{font-size:15px;color:var(--gr)}
@media(max-width:900px){
  .osh{margin-top:48px;gap:28px}
  .olvl,.olvl[style*="--n:1"]{grid-template-columns:minmax(0,1fr);gap:12px;max-width:none}
  .olvl+.olvl::before{left:24px;top:-28px;height:28px}
  .obox{padding:20px 22px}
  .obox b{font-size:19px}
}
</style>
</head>
<body class="intro">
<div id="intro" role="status" aria-label="Učitavanje"><img src="img/logo-white.svg" alt=""><i class="bar"><b id="ibar"></b></i></div>

<div class="brand" id="brand">
  <a class="logo" href="index.html" aria-label="ZOI'84 – naslovna"><img src="img/logo-white.svg" alt="ZOI'84"></a>
  <button class="mbtn" id="mb" aria-expanded="false" aria-controls="nav" aria-label="Meni">
    <span class="burger" aria-hidden="true"><i></i><i></i></span>
    <span class="mlbl"><span>MENU</span><span>ZATVORI</span></span>
  </button>
</div>

<nav class="nav" id="nav" aria-label="Glavni meni" inert>
  <div class="nmain">
  <div class="nlang"><a href="#top" class="on" aria-current="true" lang="bs">Bosanski</a><a href="o-nama-en.html" lang="en" hreflang="en">English</a></div>
  <ul>
    <li><a href="index.html">Početna</a></li>
    <li><a href="#top" class="on" aria-current="page">O nama</a></li>
    <li><a href="nasljedje.html">Naslijeđe '84</a></li>
    <li><a href="novosti.html">Novosti</a></li>
    <li><a href="dokumenti.html">Dokumenti</a></li>
    <li><a href="konkursi.html">Konkursi</a></li>
  </ul>
  </div>
  <aside><b>KONTAKT</b>033 212 035<br>marketing@zoi84.ba<b>ADRESA</b>Alipašina b.b.<br>71 000 Sarajevo, BiH</aside>
</nav>

<div class="page">
<header class="hero on-h" id="top">
  <div class="slide on"><picture><img src="img/zetra-zrak.jpg" alt="Olimpijski centar Zetra iz zraka" style="object-position:50% 45%"></picture></div>
  <div class="shade"></div>
  <a class="lang" href="o-nama-en.html" hreflang="en">BS / <span style="opacity:.55">EN</span></a>
  <div class="tx"><p class="over w">O nama</p><h1 class="h">Čuvari<br>olimpijskog<br>naslijeđa</h1></div>
</header>

<section class="about" id="ko-smo-mi">
  <div><p class="over">Ko smo mi</p></div>
  <div>
    <p class="st">KJP ZOI'84 Olimpijski centar Sarajevo javno je preduzeće koje upravlja olimpijskim objektima Sarajeva: planinama Bjelašnica i Igman te kompleksom Zetra. Čuvamo naslijeđe XIV Zimskih olimpijskih igara i razvijamo ga za nove generacije.</p>
  </div>
</section>

<section class="mvv">
  <svg class="mvvflake" viewBox="166 582 748 756" aria-hidden="true" fill="#D8462A"><path d="M330.3 633.5 L330.3 726.9 L437.4 834.1 L638.0 834.1 L746.9 725.1 L746.9 632.7 L609.5 757.1 L466.1 757.1Z"/><path d="M465.1 588.6 L610.3 588.6 L610.3 733.8 L465.1 733.8Z"/><path d="M216.9 1167.2 L310.2 1167.2 L417.4 1060.0 L417.4 859.5 L308.5 750.6 L216.1 750.6 L340.5 888.0 L340.5 1031.4Z"/><path d="M172.0 887.2 L317.2 887.2 L317.2 1032.4 L172.0 1032.4Z"/><path d="M744.5 1286.5 L744.5 1193.1 L637.3 1086.0 L436.8 1086.0 L327.9 1194.9 L327.9 1287.3 L465.2 1162.9 L608.8 1162.9Z"/><path d="M464.5 1186.2 L609.7 1186.2 L609.7 1331.4 L464.5 1331.4Z"/><path d="M863.1 755.9 L769.8 755.9 L662.5 863.1 L662.5 1063.6 L771.5 1172.5 L864.0 1172.5 L739.5 1035.2 L739.5 891.7Z"/><path d="M762.8 890.8 L908.0 890.8 L908.0 1036.0 L762.8 1036.0Z"/></svg>
  <div><h3 class="h">Misija</h3><p>Upravljati olimpijskim objektima odgovorno i otvoreno, tako da služe građanima, sportistima i posjetiocima tokom cijele godine.</p></div>
  <div><h3 class="h">Vizija</h3><p>Sarajevo kao regionalni centar sporta, rekreacije i velikih događaja, s olimpijskim objektima koji žive i rastu zajedno s gradom.</p></div>
  <div><h3 class="h">Vrijednosti</h3><p>Naslijeđe koje poštujemo, javni interes kojem služimo, transparentnost u radu i ulaganje u budućnost.</p></div>
</section>


<section class="ctr" id="bjelasnica">
  <div class="head">
    <div><p class="over">Olimpijski centar</p><h2 class="h">Bjelašnica –<br>Igman</h2></div>
    <p class="lead">Olimpijske planine nadomak Sarajeva: skijanje zimi, planinarenje i biciklizam ljeti.</p>
  </div>
  <div class="gbar"><span class="gc" id="galbjc">01 / 07</span><div class="ctl"><button class="circ l" data-t="galbj" data-d="-1" aria-label="Prethodna"><svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button><button class="circ" data-t="galbj" data-d="1" aria-label="Sljedeća"><svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button></div></div>
  <div class="track gal" id="galbj">
    <figure class="gi im"><img src="img/bjelasnica-dron.jpg" alt="Bjelašnica iz zraka" style="object-position:24% 50%"></figure>
    <figure class="gi im"><img src="img/hero-skijanje-desktop.jpg" alt="Spust na Bjelašnici" style="object-position:60% 40%"></figure>
    <figure class="gi im"><img src="img/slalom-staza.jpg" alt="Staza i žičara" style="object-position:50% 50%"></figure>
    <figure class="gi im"><img src="img/fis-c.jpg" alt="FIS Europa Cup" style="object-position:50% 40%"></figure>
    <figure class="gi im"><img src="img/staza-zastave.jpg" alt="Takmičenje na stazi" style="object-position:50% 50%"></figure>
    <figure class="gi im"><img src="img/fis-a.jpg" alt="Veleslalom" style="object-position:50% 40%"></figure>
    <figure class="gi im"><img src="img/slalom-c.jpg" alt="Slalom" style="object-position:50% 40%"></figure>
  </div>
  <div class="cdesc">
    <div class="ctext"><p class="cp">Na Bjelašnici su 1984. održana sva muška takmičenja u alpskom skijanju, a na Igmanu skijaški skokovi i nordijske discipline. Danas su to planine za sve: od rekreativaca i porodica do takmičara na FIS Europa Cupu. Upravljamo stazama, žičarama i olimpijskim objektima i ulažemo u ponudu tokom cijele godine.</p><a class="btn cbtn" href="https://www.ocbjelasnica.com" target="_blank" rel="noopener">Posjetite web <svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
    <div class="offer kul"><h4>Kapitalna ulaganja</h4><ul id="invbj">
<?= inv_items($db, 'bjelasnica', 'bs') ?>      </ul><button class="kmore" type="button" data-t="invbj">Prikaži više</button></div>
  </div>
</section>

<section class="ctr line" id="zetra">
  <div class="head">
    <div><p class="over">Olimpijski centar</p><h2 class="h">Zetra</h2></div>
    <p class="lead">Olimpijska dvorana u srcu grada, mjesto sporta, koncerata, sajmova i susreta.</p>
  </div>
  <div class="gbar"><span class="gc" id="galzec">01 / 07</span><div class="ctl"><button class="circ l" data-t="galze" data-d="-1" aria-label="Prethodna"><svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button><button class="circ" data-t="galze" data-d="1" aria-label="Sljedeća"><svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button></div></div>
  <div class="track gal" id="galze">
    <figure class="gi im"><img src="img/zetra-zrak.jpg" alt="Kompleks Zetra iz zraka" style="object-position:47% 40%"></figure>
    <figure class="gi im"><img src="img/kosarka.jpg" alt="Košarka u Olimpijskoj dvorani" style="object-position:50% 50%"></figure>
    <figure class="gi im"><img src="img/hero-koncerti-desktop.jpg" alt="Koncert u Zetri" style="object-position:50% 40%"></figure>
    <figure class="gi im"><img src="img/sajam-zetra.jpg" alt="Sajam u Zetri" style="object-position:50% 50%"></figure>
    <figure class="gi im"><img src="img/kuglana.jpg" alt="Kuglana Zetra" style="object-position:50% 50%"></figure>
    <figure class="gi im"><img src="img/streljastvo.jpg" alt="Streljaštvo" style="object-position:50% 50%"></figure>
    <figure class="gi im"><img src="img/publika.jpg" alt="Publika" style="object-position:50% 40%"></figure>
  </div>
  <div class="cdesc">
    <div class="ctext"><p class="cp">Zetra je otvorena 1982. kao najveći građevinski projekt sarajevskih Igara, a 1984. bila je dom umjetničkog klizanja i brzog klizanja te ceremonije zatvaranja. Danas kompleks okuplja hiljade posjetilaca na utakmicama, koncertima, sajmovima i rekreaciji na ledu.</p><a class="btn cbtn" href="https://www.oczetra.ba/" target="_blank" rel="noopener">Posjetite web <svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
    <div class="offer kul"><h4>Kapitalna ulaganja</h4><ul id="invze">
<?= inv_items($db, 'zetra', 'bs') ?>      </ul><button class="kmore" type="button" data-t="invze">Prikaži više</button></div>
  </div>
</section>

<section class="upr" id="uprava">
  <div class="head"><div><p class="over">Uprava</p><h2 class="h">Organi upravljanja</h2></div></div>
<?= upr_direktor($db, 'bs') ?>  <?= upr_shema($db, 'bs') ?></section>

<section class="cta">
  <div><p class="over w">Karijere</p><h2 class="h">Postanite<br>dio tima</h2></div>
  <div><p>Tražimo ljude koji vole sport, planine i Sarajevo. Pogledajte otvorene konkurse i prijavite se.</p><a class="btn" href="konkursi.html">Otvoreni konkursi <svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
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
    <div><h5>ZOI'84</h5><a href="#top">O nama</a><a href="nasljedje.html">Naslijeđe '84</a><a href="novosti.html">Novosti</a><a href="konkursi.html">Karijere</a></div>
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
  const brand=$('#brand'), nav=$('#nav'), mb=$('#mb');
  const setNav=o=>{brand.classList.toggle('open',o);nav.classList.toggle('open',o);nav.inert=!o;mb.setAttribute('aria-expanded',o);document.body.style.overflow=o?'hidden':''};
  mb.addEventListener('click',()=>setNav(!nav.classList.contains('open')));
  $$('#nav a').forEach(a=>a.addEventListener('click',()=>setNav(false)));
  document.addEventListener('keydown',e=>{if(e.key==='Escape')setNav(false)});
  // slideri (galerije i kapitalna ulaganja): strelice + povlačenje mišem
  $$('.track').forEach(tr=>{
    const items=()=>[...tr.children];
    const step=()=>{const c=tr.children[0];return c?c.getBoundingClientRect().width+parseFloat(getComputedStyle(tr).columnGap||0):400};
    const cnt=$('#'+tr.id+'c');
    const upd=()=>{if(!cnt)return;const n=items().length,i=Math.min(n-1,Math.round(tr.scrollLeft/step()));cnt.textContent=String(i+1).padStart(2,'0')+' / '+String(n).padStart(2,'0')};
    tr.addEventListener('scroll',()=>requestAnimationFrame(upd),{passive:true});
    // povlačenje mišem: prati kursor 1:1, na puštanje klizne na sljedeću/prethodnu sliku prema smjeru i brzini
    let down=false,sx=0,sl=0,moved=false,lastX=0,lastT=0,vel=0,anim=0;
    const maxL=()=>tr.scrollWidth-tr.clientWidth;
    const glide=to=>{cancelAnimationFrame(anim);tr.classList.add('drag');const from=tr.scrollLeft,d=Math.max(0,Math.min(maxL(),to))-from,t0=performance.now(),D=Math.min(700,320+Math.abs(d)*.35);
      const f=t=>{const k=Math.min(1,(t-t0)/D),e=1-Math.pow(1-k,3);tr.scrollLeft=from+d*e;if(k<1)anim=requestAnimationFrame(f);else{tr.classList.remove('drag');upd()}};anim=requestAnimationFrame(f)};
    tr.addEventListener('pointerdown',e=>{if(e.pointerType!=='mouse'||e.button!==0)return;cancelAnimationFrame(anim);down=true;moved=false;sx=lastX=e.clientX;lastT=performance.now();vel=0;sl=tr.scrollLeft;tr.classList.add('drag');e.preventDefault()});
    addEventListener('pointermove',e=>{if(!down)return;const dx=e.clientX-sx;if(!moved&&Math.abs(dx)>4)moved=true;const now=performance.now(),dt=Math.max(1,now-lastT);vel=vel*.6+((e.clientX-lastX)/dt)*.4;lastX=e.clientX;lastT=now;tr.scrollLeft=sl-dx});
    addEventListener('pointerup',()=>{if(!down)return;down=false;const s=step(),start=Math.round(sl/s);
      if(!moved){tr.classList.remove('drag');return}
      const dx=tr.scrollLeft-sl;let i=start;if(Math.abs(dx)>s*.15||Math.abs(vel)>.35)i=start+(dx>0?1:-1)*Math.max(1,Math.round(Math.abs(dx)/s));
      i=Math.max(0,Math.min(tr.children.length-1,i));glide(i*s)});
    tr.addEventListener('click',e=>{if(moved){e.preventDefault();e.stopPropagation();moved=false}},true);
    tr.addEventListener('dragstart',e=>e.preventDefault());
    $$(`[data-t="${tr.id}"]`).forEach(b=>b.addEventListener('click',()=>{const s=step();glide((Math.round(tr.scrollLeft/s)+ +b.dataset.d)*s)}));
  });
  // naslovi i paragraf red po red
  const lineSplit=el=>{if(!el.dataset.src)el.dataset.src=el.innerHTML.trim();
    const segs=el.dataset.src.split(/<br\s*\/?>/i).map(t=>t.replace(/<[^>]+>/g,'').trim());
    el.innerHTML=segs.map(t=>t.split(/\s+/).map(w=>`<span class="w" style="white-space:nowrap">${w}</span>`).join(' ')).join('<br>');
    const rows=[];let top=null;el.querySelectorAll('.w').forEach(w=>{const t=w.offsetTop;if(top===null||Math.abs(t-top)>4){rows.push([]);top=t}rows[rows.length-1].push(w.textContent)});
    el.innerHTML=rows.map((r,i)=>`<span class="ln"><span style="--i:${i}">${r.join(' ')}</span></span>`).join('')};
  const lp=$$('h1.h, h2.h, .mvv .h, .about .st');
  $$('.about .st').forEach(el=>el.style.setProperty('--d','150ms'));
  const doLines=()=>lp.forEach(lineSplit);
  (document.fonts?document.fonts.ready:Promise.resolve()).then(doLines);
  let rt,lw=innerWidth;addEventListener('resize',()=>{clearTimeout(rt);rt=setTimeout(()=>{if(innerWidth!==lw){lw=innerWidth;doLines()}},200)});
  const mark=(sel,cls,step=0,base=0)=>$$(sel).forEach((el,i)=>{el.classList.add(cls);if(step||base)el.style.setProperty('--d',(base+i*step)+'ms')});
  const group=(p,c,cls,step,base=0)=>$$(p).forEach(pp=>[...pp.querySelectorAll(c)].forEach((el,i)=>{el.classList.add(cls);el.style.setProperty('--d',(base+i*step)+'ms')}));
  mark('.over','fx');
  mark('.head .lead, .cp, .cta p, .ftop p','fu',0,250);
  mark('.cta .btn, .ftop .btn, .gbar, .ibar .ctl','fu',0,400);
  group('.mvv','.mvv>div','fu',140,100);
  // paralaksa pahuljice u sekciji Misija, vizija, vrijednosti
  { const fl=$('.mvvflake'),sec=$('.mvv');
    if(fl&&!reduce){let tk=false;const px=()=>{tk=false;const r=sec.getBoundingClientRect();if(r.bottom<0||r.top>innerHeight)return;const c=(r.top+r.height/2-innerHeight/2);fl.style.setProperty('--py',(c*-.35).toFixed(1)+'px')};
      addEventListener('scroll',()=>{if(!tk){tk=true;requestAnimationFrame(px)}},{passive:true});addEventListener('resize',px);px()} }
  group('.offer','li:not([hidden])','fu',90,200);
  $$('.kmore').forEach(b=>b.addEventListener('click',()=>{const ul=$('#'+b.dataset.t);[...ul.querySelectorAll('li[hidden]')].slice(0,5).forEach((li,i)=>{li.hidden=false;li.animate([{opacity:0,transform:'translateY(14px)'},{opacity:1,transform:'none'}],{duration:500,delay:i*60,easing:'cubic-bezier(.2,.7,.2,1)',fill:'backwards'})});if(!ul.querySelector('li[hidden]'))b.remove()}));
  group('.tlist','.tlist li','fu',70);
  mark('.unm, .ubio small, .ubio .bio','fu',0,250);
  mark('.upr .ph','im');
  group('.clist','li','fu',110,200);
  group('.fcols','.fcols>div','fu',110);
  mark('.fbot','fu',0,200);
  mark('.lang','fu');
  const heads=lp.filter(h=>!h.closest('.hero'));
  const io=new IntersectionObserver(es=>es.forEach(e=>{if(!e.isIntersecting)return;const el=e.target;el.classList.add('in');io.unobserve(el);
    const d=parseFloat(el.style.getPropertyValue('--d'))||0;setTimeout(()=>el.style.setProperty('--d','0ms'),d+1600)}),{threshold:.15,rootMargin:'0px 0px -6% 0px'});
  const revealQ=[];const whenReady=f=>revealQ.push(f);
  whenReady(()=>[...heads,...$$('.fu,.fx')].filter(el=>!el.closest('.hero')).forEach(el=>io.observe(el)));
  // fotografije: narančasta ploha pa slika
  $$('.im').forEach(el=>el.insertAdjacentHTML('beforeend','<span class="cov" aria-hidden="true"></span>'));
  let pend=$$('.im');
  const chkIm=()=>{if(!pend.length)return;const lim=innerHeight*.88;pend=pend.filter(c=>{const r=c.getBoundingClientRect();if(r.top<lim&&r.bottom>0){c.classList.add('in');const i=[...c.parentElement.children].indexOf(c);c.style.setProperty('--d',Math.min(i,3)*90+'ms');setTimeout(()=>{c.classList.add('done');c.style.setProperty('--d','0ms')},2000);return false}return true})};
  addEventListener('scroll',chkIm,{passive:true});addEventListener('resize',chkIm);whenReady(chkIm);
  // preloader + intro
  const intro=$('#intro');
  const heroIn=()=>$$('.hero .over, .hero .h, .hero .lang, .scrollhint').forEach(el=>el.classList.add('in'));
  const revealAll=()=>revealQ.splice(0).forEach(f=>f());
  $$('.hero .over').forEach(el=>el.classList.add('fx'));$('.hero .over').style.setProperty('--d','500ms');
  if(reduce||!intro){intro&&intro.remove();document.body.classList.remove('intro');heroIn();revealAll()}
  else{
    scrollTo(0,0);
    const go=()=>{if(intro.dataset.go||!document.body.contains(intro))return;intro.dataset.go=1;
      document.body.classList.add('brandwait');document.body.classList.remove('intro');intro.classList.add('go');
      setTimeout(heroIn,500);setTimeout(()=>{intro.remove();document.body.classList.remove('brandwait');setTimeout(revealAll,250)},1250)};
    const t0=performance.now(),bar=$('#ibar');const imgs=$$('img').filter(i=>!intro.contains(i));let done=0;const total=imgs.length+1;
    const tick=()=>{done++;bar.style.transform=`scaleX(${Math.min(1,done/total)})`};
    const imgReady=imgs.map(i=>i.complete&&i.naturalWidth?(tick(),Promise.resolve()):new Promise(r=>{const f=()=>{tick();r()};i.addEventListener('load',f,{once:true});i.addEventListener('error',f,{once:true})}));
    const fontsReady=(document.fonts?document.fonts.ready:Promise.resolve()).then(tick);
    const pageReady=new Promise(r=>document.readyState==='complete'?r():addEventListener('load',r,{once:true}));
    Promise.all([...imgReady,fontsReady,pageReady]).then(()=>{bar.style.transform='scaleX(1)';setTimeout(go,Math.max(450,1200-(performance.now()-t0)))});
    setTimeout(go,20000);
  }
}
</script>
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

