<?php defined('SITE_DIR') || exit; ?><!DOCTYPE html>
<html lang="bs">
<head>
<meta charset="utf-8">
<script>document.documentElement.style.background='#FF5F25'</script>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> – ZOI'84</title>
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

.ptop{padding:calc(44*var(--u)) calc(128*var(--u) + var(--sx)) 0}
.ptop .over{margin-bottom:calc(54*var(--u))}
.ptop .h{font-size:calc(150*var(--u));line-height:.92;margin:0 0 0 calc(-4*var(--u))}
.ptop .bar{display:flex;justify-content:space-between;align-items:flex-end;gap:60px}
.ptop .lead{margin:0;max-width:calc(560*var(--u));font-size:16px;line-height:1.7;color:var(--gr)}
@media(max-width:900px){.ptop{padding:110px 20px 0}.ptop .over{margin-bottom:14px}.ptop .h{font-size:clamp(52px,14vw,96px)}.ptop .bar{flex-direction:column;align-items:flex-start;gap:20px}.ptop .lead{max-width:none}}

/* ================= DOKUMENTI ================= */
.dwrap{display:grid;grid-template-columns:calc(330*var(--u)) minmax(0,1fr);gap:calc(110*var(--u));padding:calc(110*var(--u)) calc(128*var(--u) + var(--sx)) calc(150*var(--u))}
.dside{position:sticky;top:calc(40*var(--u));align-self:start}
.dside h4{margin:0 0 calc(18*var(--u));font:700 13px 'Poppins';letter-spacing:.14em;text-transform:uppercase;color:var(--mg)}
.dside ul{list-style:none;margin:0;padding:0;border-top:1px solid #D6D6D6}
.dside a{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:15px 0;border-bottom:1px solid #D6D6D6;font:600 16px 'Poppins';color:var(--bk)}
.dside a span{font-size:13px;color:var(--mg)}
.dside a.on{color:var(--or)}.dside a.on span{color:var(--or)}
.dtools{display:flex;gap:12px;margin-bottom:calc(70*var(--u))}
.dsearch{flex:1;position:relative}
.dsearch input{width:100%;height:56px;border:1.5px solid #D6D6D6;border-radius:30px;padding:0 22px 0 52px;font:500 16px 'Poppins';color:var(--bk);background:#fff;outline:none}
.dsearch input:focus{border-color:var(--bk)}
.dsearch svg{position:absolute;left:20px;top:50%;width:20px;height:20px;transform:translateY(-50%);color:var(--mg)}
.dyear{height:56px;border:1.5px solid #D6D6D6;border-radius:30px;padding:0 44px 0 22px;font:600 15px 'Poppins';color:var(--bk);background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23111' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E") right 18px center/16px no-repeat;appearance:none;cursor:pointer}
.dsec{margin-bottom:calc(100*var(--u));scroll-margin-top:40px}
.dsec[hidden]{display:none}
.dsh{display:flex;justify-content:space-between;align-items:baseline;gap:30px;margin-bottom:calc(26*var(--u))}
.dsh h2{margin:0;font:600 calc(48*var(--u))/1.15 'Poppins';font-size:max(26px,calc(48*var(--u)));letter-spacing:-.02em}
.dsh p{margin:0;max-width:calc(420*var(--u));font-size:15px;line-height:1.6;color:var(--gr);text-align:right}
.dlist{list-style:none;margin:0;padding:0;border-top:1px solid #D6D6D6}
.doc{border-bottom:1px solid #D6D6D6}.doc[hidden]{display:none}
.doc a{display:grid;grid-template-columns:56px minmax(0,1fr) 48px;align-items:center;gap:22px;padding:18px 0;color:var(--bk)}
.ico{display:grid;place-items:center;width:56px;height:64px;background:var(--bg2);font:700 11px 'Poppins';letter-spacing:.08em;color:var(--bk);clip-path:polygon(0 0,72% 0,100% 22%,100% 100%,0 100%)}
.dt b{display:block;font:600 17px/1.4 'Poppins'}
.dt small{display:block;margin-top:5px;font-size:13px;color:var(--mg)}
.dlb{display:grid;place-items:center;width:48px;height:48px;border-radius:50%;background:var(--or);color:#fff}
.dlb .ar{width:20px;height:20px}
.dnone{padding:40px 0;color:var(--gr)}
.dpi{background:#fff;color:var(--bk);position:relative;padding:calc(130*var(--u)) calc(128*var(--u) + var(--sx)) calc(150*var(--u));display:grid;grid-template-columns:minmax(0,1fr) calc(560*var(--u));gap:calc(110*var(--u));align-items:end}
.dpi::before{content:'';position:absolute;top:0;left:calc(128*var(--u) + var(--sx));right:calc(128*var(--u) + var(--sx));height:1.5px;background:#D6D6D6}
.dpi .over{margin-bottom:calc(40*var(--u))}
.dpi .h{font-size:calc(120*var(--u));line-height:1.08;margin:0}.dpi .h .ln{padding-top:.08em}
.dpi p{margin:0 0 calc(30*var(--u));font-size:16px;line-height:1.7;color:var(--gr)}
.dpi .btns{display:flex;flex-wrap:wrap;gap:12px}
.dpi small{display:block;margin-top:calc(30*var(--u));font-size:14px;line-height:1.7;color:var(--gr)}
@media(max-width:900px){
.dwrap{grid-template-columns:minmax(0,1fr);gap:0;padding:36px 20px 72px}
.dside{position:static;margin-bottom:28px}.dside h4{display:none}
.dside ul{display:flex;gap:8px;overflow-x:auto;border:0;margin:0 -20px;padding:0 20px;scrollbar-width:none}.dside li{flex:none}.dside ul::-webkit-scrollbar{display:none}
.dside a{flex:none;height:42px;padding:0 16px;border:1.5px solid #D6D6D6;border-radius:30px;font-size:14px;white-space:nowrap}
.dside a.on{background:var(--or);border-color:var(--or);color:#fff}.dside a.on span{color:rgba(255,255,255,.8)}
.dtools{flex-direction:column;margin-bottom:40px}.dyear{width:100%}
.dsec{margin-bottom:56px;scroll-margin-top:20px}.dsh{flex-direction:column;gap:6px}.dsh p{text-align:left;max-width:none}
.doc a{grid-template-columns:44px minmax(0,1fr) 40px;gap:14px;padding:14px 0}.ico{width:44px;height:52px;font-size:10px}.dt b{font-size:15px}.dlb{width:40px;height:40px}
.dpi{grid-template-columns:minmax(0,1fr);gap:24px;padding:72px 20px}.dpi::before{left:20px;right:20px}.dpi .h{font-size:clamp(46px,12vw,80px)}
}

/* zaštita ličnih podataka: lista dokumenata i tekst dokumenta */
.lwrap{padding:calc(110*var(--u)) calc(128*var(--u) + var(--sx)) calc(150*var(--u))}
.lwrap .dlist{max-width:calc(1100*var(--u))}
.doc .a{display:grid;grid-template-columns:56px minmax(0,1fr) auto;align-items:center;gap:22px;padding:18px 0;color:var(--mg)}
.doc .ico.n{font-size:13px}
.doc .soon{padding:9px 16px;border-radius:40px;background:var(--bg2);font:600 12px 'Poppins';letter-spacing:.06em;text-transform:uppercase;color:var(--mg);white-space:nowrap}
.lback{display:inline-flex;align-items:center;gap:10px;margin-bottom:calc(40*var(--u));font:600 14px 'Poppins';color:var(--gr)}
.lback svg{width:18px;height:18px;transform:rotate(180deg)}
.lp .h{font-size:calc(110*var(--u));line-height:.95}
.prose{padding:calc(90*var(--u)) calc(128*var(--u) + var(--sx)) calc(150*var(--u));max-width:calc(880*var(--u) + 2*(128*var(--u) + var(--sx)));font-size:16px;line-height:1.75;color:var(--gr)}
.prose>*:first-child{margin-top:0}
.prose h2{margin:2.4em 0 .7em;font:600 24px/1.3 'Poppins';color:var(--bk)}
.prose h3{margin:1.8em 0 .5em;font:600 18px/1.35 'Poppins';color:var(--bk)}
.prose p{margin:0 0 1em}
.prose strong{color:var(--bk)}
.prose ul{margin:0 0 1.2em;padding-left:1.2em}
.prose li{margin:.35em 0}
.prose li p{margin:0}
.prose a{color:var(--or);text-decoration:underline;text-underline-offset:3px}
.prose .tw{overflow-x:auto;margin:1.6em 0;border-top:1.5px solid var(--bk)}
.prose table{border-collapse:collapse;width:100%;min-width:680px;font-size:14px;line-height:1.6}
.prose th,.prose td{text-align:left;vertical-align:top;padding:14px 16px 14px 0;border-bottom:1px solid #D6D6D6}
.prose th{font:600 13px 'Poppins';color:var(--bk)}
.prose td:first-child{font-weight:600;color:var(--bk)}
@media(max-width:900px){
  .lwrap{padding:36px 20px 72px}
  .doc .a{grid-template-columns:44px minmax(0,1fr);gap:14px;padding:14px 0}
  .doc .a .soon{grid-column:2;justify-self:start}
  .lback{margin-bottom:24px}
  .lp .h{font-size:clamp(40px,11vw,72px)}
  .prose{padding:40px 20px 72px}
  .prose h2{font-size:20px}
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
  <div class="nlang"><a href="#top" class="on" aria-current="true" lang="bs">Bosanski</a><a href="index-en.html" lang="en" hreflang="en">English</a></div>
  <ul>
    <li><a href="index.html">Početna</a></li>
    <li><a href="o-nama.html">O nama</a></li>
    <li><a href="nasljedje.html">Naslijeđe '84</a></li>
    <li><a href="novosti.html">Novosti</a></li>
    <li><a href="dokumenti.html">Dokumenti</a></li>
    <li><a href="konkursi.html">Konkursi</a></li>
  </ul>
  </div>
  <aside><b>KONTAKT</b>033 212 035<br>marketing@zoi84.ba<b>ADRESA</b>Alipašina b.b.<br>71 000 Sarajevo, BiH</aside>
</nav>
<div class="page" id="top">

<?php if (!empty($hub)): ?><section class="ptop">
  <div class="bar">
    <h1 class="h"><?= $naslov ?></h1>
    <p class="lead"><?= e($lead) ?></p>
  </div>
</section>
<div class="lwrap">
<?= $content ?>
</div>
<?php else: ?><section class="ptop lp">
  <a class="lback" href="zastita-podataka.html"><svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg> Zaštita ličnih podataka</a>
  <div class="bar">
    <h1 class="h"><?= e($title) ?></h1>
    <?php if (!empty($datum)): ?><p class="lead">Datum objavljivanja: <?= bs_date($datum) ?></p><?php endif; ?>
  </div>
</section>
<article class="prose">
<?= wrap_tables($content) ?>
</article>
<?php endif; ?>
<section class="dpi">
  <div><p class="over">Kontakt</p><h2 class="h">Pitanja o<br>ličnim podacima?</h2></div>
  <div>
    <p>Za sva pitanja o obradi ličnih podataka i za ostvarivanje svojih prava obratite se službeniku za zaštitu ličnih podataka.</p>
    <div class="btns"><a class="btn" href="mailto:zastitapodataka@zoi84.ba">zastitapodataka@zoi84.ba <svg class="ar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
    <small>Kontakt za zaštitu ličnih podataka: zastitapodataka@zoi84.ba</small>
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
  const brand=$('#brand'), nav=$('#nav'), mb=$('#mb');
  const setNav=o=>{brand.classList.toggle('open',o);nav.classList.toggle('open',o);nav.inert=!o;mb.setAttribute('aria-expanded',o);document.body.style.overflow=o?'hidden':''};
  mb.addEventListener('click',()=>setNav(!nav.classList.contains('open')));
  $$('#nav a').forEach(a=>a.addEventListener('click',()=>setNav(false)));
  document.addEventListener('keydown',e=>{if(e.key==='Escape')setNav(false)});
  window.PAGE={$,$$,reduce};
  
  window.PAGE.$$('[data-dl][href="#"]').forEach(a=>a.addEventListener('click',e=>e.preventDefault()));

  const lineSplit=el=>{if(!el.dataset.src)el.dataset.src=el.innerHTML.trim();
    const segs=el.dataset.src.split(/<br\s*\/?>/i).map(t=>t.replace(/<[^>]+>/g,'').trim());
    el.innerHTML=segs.map(t=>t.split(/\s+/).map(w=>`<span class="w" style="white-space:nowrap">${w}</span>`).join(' ')).join('<br>');
    const rows=[];let top=null;el.querySelectorAll('.w').forEach(w=>{const t=w.offsetTop;if(top===null||Math.abs(t-top)>4){rows.push([]);top=t}rows[rows.length-1].push(w.textContent)});
    el.innerHTML=rows.map((r,i)=>`<span class="ln"><span style="--i:${i}">${r.join(' ')}</span></span>`).join('')};
  const lp=$$('h1.h, h2.h');
  const doLines=()=>lp.forEach(lineSplit);
  (document.fonts?document.fonts.ready:Promise.resolve()).then(doLines);
  let rt,lw=innerWidth;addEventListener('resize',()=>{clearTimeout(rt);rt=setTimeout(()=>{if(innerWidth!==lw){lw=innerWidth;doLines()}},200)});
  const mark=(sel,cls,step=0,base=0)=>$$(sel).forEach((el,i)=>{el.classList.add(cls);if(step||base)el.style.setProperty('--d',(base+i*step)+'ms')});
  const group=(p,c,cls,step,base=0)=>$$(p).forEach(pp=>[...pp.querySelectorAll(c)].forEach((el,i)=>{el.classList.add(cls);el.style.setProperty('--d',(base+Math.min(i,10)*step)+'ms')}));
  mark('.over','fx');
  
  mark('.ptop .lead, .lback','fu',0,250);
  group('.dlist','.doc','fu',60);
  mark('.dpi p, .dpi .btns, .dpi small','fu',120,200);

  mark('.ftop p','fu',0,250);mark('.ftop .btn','fu',0,400);
  group('.clist','li','fu',110,200);group('.fcols','.fcols>div','fu',110);mark('.fbot','fu',0,200);
  const io=new IntersectionObserver(es=>es.forEach(e=>{if(!e.isIntersecting)return;const el=e.target;el.classList.add('in');io.unobserve(el);
    const d=parseFloat(el.style.getPropertyValue('--d'))||0;setTimeout(()=>el.style.setProperty('--d','0ms'),d+1600)}),{threshold:.1,rootMargin:'0px 0px -4% 0px'});
  window.PAGE.observe=el=>io.observe(el);
  const revealAll=()=>{[...lp,...$$('.fu,.fx')].forEach(el=>io.observe(el));window.PAGE.onReveal&&window.PAGE.onReveal()};
  const intro=$('#intro');
  if(reduce||!intro){intro&&intro.remove();document.body.classList.remove('intro');revealAll()}
  else{
    scrollTo(0,0);
    const go=()=>{if(intro.dataset.go||!document.body.contains(intro))return;intro.dataset.go=1;
      document.body.classList.add('brandwait');document.body.classList.remove('intro');intro.classList.add('go');
      setTimeout(revealAll,600);setTimeout(()=>{intro.remove();document.body.classList.remove('brandwait');if(location.hash){const t=document.querySelector(location.hash);t&&t.scrollIntoView({behavior:'smooth'})}},1250)};
    const t0=performance.now(),bar=$('#ibar');let done=0;
    const tick=()=>{done++;bar.style.transform=`scaleX(${Math.min(1,done/2)})`};
    const fontsReady=(document.fonts?document.fonts.ready:Promise.resolve()).then(tick);
    const pageReady=new Promise(r=>document.readyState==='complete'?r():addEventListener('load',r,{once:true})).then(tick);
    Promise.all([fontsReady,pageReady]).then(()=>{bar.style.transform='scaleX(1)';setTimeout(go,Math.max(450,1000-(performance.now()-t0)))});
    setTimeout(go,15000);
  }
}
</script>
<script src="js/lightbox.js"></script>
<script src="js/lenis.min.js"></script>
<script src="js/smooth.js"></script>
<script src="js/menu.js"></script>
</body>
</html>

