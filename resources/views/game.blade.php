<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
<title>CARTOON MANAGER FOOTBALL 26/27 — LUXURY EDITION</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<style>
  :root {
    --bg: #050814;
    --glass-bg: linear-gradient(145deg, rgba(255, 255, 255, 0.13) 0%, rgba(255, 255, 255, 0.03) 100%);
    --glass-dark: linear-gradient(160deg, rgba(16, 22, 48, 0.78) 0%, rgba(8, 12, 28, 0.88) 100%);
    --glass-border: rgba(255, 255, 255, 0.22);
    --glass-highlight: rgba(255, 255, 255, 0.35);
    --gold: #f5c542;
    --gold-light: #ffe885;
    --gold-glow: rgba(245, 197, 66, 0.35);
    --emerald: #38e58c;
    --crimson: #ff4d6d;
    --azure: #4cc9f0;
    --text: #f8fafc;
    --muted: #94a3b8;
  }
  * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
  html, body {
    margin: 0; padding: 0; width: 100%; height: 100%;
    background: var(--bg);
    color: var(--text); font-family: 'Plus Jakarta Sans', sans-serif;
    overflow: hidden;
  }

  /* Ambient Liquid Orbs Background */
  .liquid-bg {
    position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden;
    background: radial-gradient(circle at 50% 0%, #131c42 0%, #050814 80%);
  }
  .orb {
    position: absolute; border-radius: 50%; filter: blur(65px); opacity: 0.45;
    animation: floatOrb 16s infinite alternate ease-in-out;
  }
  .orb.o1 { width: 320px; height: 320px; background: #3b82f6; top: -80px; left: -60px; }
  .orb.o2 { width: 280px; height: 280px; background: #d97706; bottom: 10%; right: -70px; animation-delay: -5s; }
  .orb.o3 { width: 240px; height: 240px; background: #10b981; top: 45%; left: 15%; opacity: 0.28; animation-delay: -9s; }
  @keyframes floatOrb {
    0% { transform: translate(0, 0) scale(1); }
    100% { transform: translate(35px, 45px) scale(1.15); }
  }

  #app { width: 100%; height: 100%; display: flex; flex-direction: column; max-width: 540px; margin: 0 auto; position: relative; z-index: 2; }

  /* Liquid Glass Core Class */
  .glass {
    background: var(--glass-bg);
    backdrop-filter: blur(22px) saturate(160%);
    -webkit-backdrop-filter: blur(22px) saturate(160%);
    border: 1px solid var(--glass-border);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.45), inset 0 1px 1px var(--glass-highlight);
  }

  /* Intro Gol Pembuka */
  #intro {
    position: fixed; inset: 0; z-index: 999;
    background: radial-gradient(circle at 50% 35%, #162656, #040712 85%);
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    transition: opacity 0.6s ease;
  }
  #intro.hide { opacity: 0; pointer-events: none; }
  .intro-stage { width: 300px; height: 170px; position: relative; margin-bottom: 18px; }
  .intro-goal {
    position: absolute; right: 20px; top: 28px; width: 76px; height: 96px;
    border: 5px solid #fff; border-left: none; border-radius: 0 10px 10px 0;
    background: repeating-linear-gradient(45deg, rgba(255,255,255,.18) 0 6px, transparent 6px 12px);
    box-shadow: 0 0 25px rgba(255,255,255,0.2);
    transition: transform 0.2s, border-color 0.2s;
  }
  .intro-goal.net-hit { transform: scale(1.08) translateX(6px); border-color: var(--gold); box-shadow: 0 0 35px var(--gold-glow); }
  .intro-ball {
    position: absolute; left: 26px; top: 75px; width: 34px; height: 34px; border-radius: 50%;
    background: radial-gradient(circle at 30% 30%, #fff, #cbd5e1);
    border: 2px solid #0f172a; box-shadow: 0 10px 24px rgba(0,0,0,.6);
    animation: shootIntro 2.1s cubic-bezier(.22,.9,.34,1) forwards;
  }
  @keyframes shootIntro {
    0% { transform: translate(0, 0) rotate(0deg) scale(1); }
    65% { transform: translate(165px, -38px) rotate(540deg) scale(1.12); }
    100% { transform: translate(205px, -8px) rotate(720deg) scale(0.95); }
  }
  .intro-title {
    font-family: 'Lilita One', cursive; font-size: 28px; letter-spacing: 1px;
    background: linear-gradient(180deg, #fff6cc 0%, #f5c542 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    filter: drop-shadow(0 4px 10px rgba(0,0,0,0.6)); text-align: center;
  }

  /* Lobi Utama Mewah */
  #app.lobby { justify-content: center; align-items: center; text-align: center; padding: 24px; }
  .scene { position: absolute; inset: 0; overflow: hidden; pointer-events: none; z-index: 0; }
  .sun { position: absolute; top: 36px; right: 32px; width: 76px; height: 76px; border-radius: 50%; background: radial-gradient(circle, #fff3b0, #f5c542); box-shadow: 0 0 55px rgba(245, 197, 66, 0.55); }
  .sun,.moon { transition: transform 1.35s cubic-bezier(.2,.75,.25,1), opacity .9s ease; }
  .moon { position:absolute; top:24px; right:28px; font-size:78px; line-height:1; filter:drop-shadow(0 0 24px rgba(192,214,255,.7)); opacity:0; transform:translateY(110vh); }
  html[data-theme="dark"] .sun { opacity:0; transform:translateY(110vh); }
  html[data-theme="dark"] .moon { opacity:1; transform:translateY(0); }
  .theme-toggle { position:absolute; z-index:5; top:max(14px,env(safe-area-inset-top)); right:16px; width:48px; height:48px; border-radius:50%; border:1px solid rgba(255,255,255,.38); color:#302008; background:rgba(255,245,204,.88); box-shadow:0 8px 24px rgba(0,0,0,.2); font-size:23px; cursor:pointer; backdrop-filter:blur(12px); }
  .field { position: absolute; bottom: 0; left: -10%; right: -10%; height: 32%; background: linear-gradient(180deg, rgba(56, 229, 140, 0.25), rgba(16, 185, 129, 0.08)); border-top: 1px solid rgba(255,255,255,0.25); border-radius: 50% 50% 0 0 / 28px 28px 0 0; backdrop-filter: blur(8px); }
  .rball { position: absolute; bottom: 25%; left: 50%; width: 40px; height: 40px; margin-left: -20px; border-radius: 50%; background: radial-gradient(circle at 35% 35%, #fff, #cbd5e1); box-shadow: 0 12px 24px rgba(0,0,0,0.5); animation: bounce 1.4s infinite ease-in-out; }
  @keyframes bounce { 0%,100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-28px) rotate(180deg); } }
  .lobby-ui { position: relative; z-index: 2; width: 100%; }
  .lux-pill {
    display: inline-block; padding: 5px 14px; border-radius: 99px; font-size: 10px; font-weight: 800;
    letter-spacing: 1.5px; text-transform: uppercase; color: var(--gold-light);
    background: rgba(245, 197, 66, 0.14); border: 1px solid rgba(245, 197, 66, 0.4);
    margin-bottom: 12px; backdrop-filter: blur(12px);
  }
  .ltitle { font-family: 'Lilita One', cursive; font-size: 42px; line-height: 1.02; margin: 0 0 10px; color: #fff; text-shadow: 0 8px 24px rgba(0,0,0,.6); }
  .ltitle .w { display: block; }
  .ltitle .w:nth-child(2) {
    background: linear-gradient(180deg, #fff3b0 0%, #f5c542 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
  }
  .ltitle i { font-style: normal; display: inline-block; animation: popIn .5s backwards; animation-delay: var(--d); }
  @keyframes popIn { from { opacity: 0; transform: translateY(16px) scale(.8); } to { opacity: 1; transform: none; } }
  .tag2 { color: var(--muted); font-size: 13px; margin-bottom: 24px; }
  .menu { display: flex; flex-direction: column; gap: 12px; max-width: 310px; margin: 0 auto 20px; }
  .ver { color: var(--muted); font-size: 11px; }

  /* Tombol Liquid Glass & Gold */
  .btn {
    background: linear-gradient(135deg, #ffe270 0%, #f5b82e 50%, #d99116 100%);
    color: #141105; border: 1px solid rgba(255, 255, 255, 0.65); border-radius: 16px;
    padding: 12px 18px; font-weight: 800; font-size: 14px; cursor: pointer;
    box-shadow: 0 8px 22px rgba(245, 184, 46, 0.35), inset 0 1px 1px rgba(255,255,255,0.85);
    transition: transform .15s, box-shadow .15s; font-family: inherit;
  }
  .btn:active { transform: scale(0.97); }
  .btn.big { font-size: 16px; padding: 15px 22px; }
  .btn.sm { padding: 7px 12px; font-size: 12px; border-radius: 12px; }
  .btn.wide { width: 100%; }
  .btn.ghost {
    background: linear-gradient(145deg, rgba(255,255,255,0.14), rgba(255,255,255,0.04));
    backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
    color: #fff; border: 1px solid rgba(255,255,255,0.24);
    box-shadow: 0 6px 18px rgba(0,0,0,0.25), inset 0 1px 0 rgba(255,255,255,0.3);
  }
  .btn.danger {
    background: linear-gradient(135deg, #ff758f, #e11d48); color: #fff;
    border: 1px solid rgba(255,255,255,0.4); box-shadow: 0 8px 20px rgba(225, 29, 72, 0.35);
  }
  input, select {
    width: 100%; background: rgba(8, 12, 28, 0.65); backdrop-filter: blur(12px); color: #fff;
    border: 1px solid rgba(255,255,255,0.22); border-radius: 12px; padding: 10px 12px;
    font-size: 14px; font-family: inherit; margin-top: 4px;
    box-shadow: inset 0 2px 6px rgba(0,0,0,0.35);
  }
  label { display: block; font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 10px; }

  /* Layar Pilih Klub */
  #app.start { padding: 14px; overflow-y: auto; gap: 12px; }
  .hero { text-align: center; margin-top: 4px; }
  .hero h1 { font-family: 'Lilita One', cursive; margin: 4px 0; font-size: 28px; color: var(--gold); }
  .hero p { margin: 0; font-size: 13px; color: var(--muted); }
  .panel, .card {
    background: var(--glass-bg);
    backdrop-filter: blur(22px) saturate(160%); -webkit-backdrop-filter: blur(22px) saturate(160%);
    border: 1px solid var(--glass-border); border-radius: 22px; padding: 15px;
    box-shadow: 0 12px 32px rgba(0,0,0,.38), inset 0 1px 1px var(--glass-highlight);
  }
  .card.gold {
    border-color: rgba(245, 197, 66, 0.55);
    background: linear-gradient(145deg, rgba(245, 197, 66, 0.22), rgba(255, 255, 255, 0.04));
    box-shadow: 0 12px 32px rgba(245, 197, 66, 0.18), inset 0 1px 1px rgba(255,255,255,0.45);
  }
  .eyebrow { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--gold-light); margin-bottom: 8px; }
  .lgpick { display: flex; gap: 8px; overflow-x: auto; overflow-y: hidden; padding: 2px 2px 8px; margin-bottom: 10px; scrollbar-width: none; -ms-overflow-style: none; overscroll-behavior-x: contain; scroll-snap-type: x mandatory; }
  .lgpick::-webkit-scrollbar { display: none; }
  .lgcard {
    flex: 0 0 180px; min-height: 100px; scroll-snap-align: start; white-space: normal; text-align: left; background: rgba(255,255,255,.07);
    border: 1px solid rgba(255,255,255,.15); border-radius: 16px; padding: 10px; color: #fff; cursor: pointer;
    backdrop-filter: blur(12px); transition: all .15s;
  }
  .lgcard.on { border-color: var(--gold); background: rgba(245, 197, 66, .18); box-shadow: 0 6px 18px rgba(245,197,66,0.2); }
  .lgcard .cc { font-size: 10px; color: var(--gold-light); font-weight: 800; display: block; }
  .lgcard b { font-size: 13px; line-height: 1.2; min-height: 31px; display: block; margin: 4px 0; white-space: normal; }
  .lgcard small { font-size: 10px; line-height: 1.25; color: var(--muted); white-space: normal; }
  .clubgrid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; max-height: 44vh; overflow-y: auto; }
  .clubpick {
    background: linear-gradient(145deg, rgba(255,255,255,0.1), rgba(255,255,255,0.03));
    border: 1px solid rgba(255,255,255,0.18); border-radius: 16px;
    padding: 10px; color: #fff; display: flex; flex-direction: column; align-items: center; gap: 4px; cursor: pointer; text-align: center;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.25);
  }
  .clubpick b { font-size: 12px; }
  .clubpick .stars { color: var(--gold); font-size: 11px; }
  .clubpick .bonus { font-style: normal; font-size: 10px; background: var(--emerald); color: #051b11; padding: 2px 7px; border-radius: 8px; font-weight: 800; }

  /* Header & Floating Liquid Nav */
  #top {
    display: flex; align-items: center; gap: 10px; padding: 10px 14px;
    background: rgba(10, 15, 34, 0.72); backdrop-filter: blur(24px) saturate(180%); -webkit-backdrop-filter: blur(24px) saturate(180%);
    border-bottom: 1px solid rgba(255,255,255,0.16); z-index: 10;
  }
  #top .tt { flex: 1; min-width: 0; }
  #top .tt b { display: block; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  #top .tt span { font-size: 11px; color: var(--muted); }
  #top .money { text-align: right; background: rgba(56, 229, 140, 0.12); border: 1px solid rgba(56, 229, 140, 0.3); padding: 4px 10px; border-radius: 12px; }
  #top .money span { display: block; font-size: 9px; color: var(--muted); text-transform: uppercase; }
  #top .money b { font-size: 13px; color: var(--emerald); }
  #top .icon { background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.2); color: #fff; width: 36px; height: 36px; border-radius: 12px; font-size: 16px; cursor: pointer; }

  #main { flex: 1; overflow-y: auto; padding: 12px 12px 84px; display: flex; flex-direction: column; gap: 12px; }
  #nav {
    position: absolute; bottom: 10px; left: 12px; right: 12px; z-index: 20;
    display: grid; grid-template-columns: repeat(5, 1fr);
    background: rgba(12, 18, 40, 0.78); backdrop-filter: blur(24px) saturate(180%); -webkit-backdrop-filter: blur(24px) saturate(180%);
    border: 1px solid rgba(255,255,255,0.24); border-radius: 22px; padding: 6px 4px;
    box-shadow: 0 12px 32px rgba(0,0,0,0.55), inset 0 1px 1px rgba(255,255,255,0.3);
  }
  #nav button {
    background: none; border: none; color: var(--muted); font-size: 11px; font-weight: 700;
    display: flex; flex-direction: column; align-items: center; gap: 2px; cursor: pointer; padding: 5px; border-radius: 14px; transition: all .15s;
  }
  #nav button i { font-style: normal; font-size: 17px; }
  #nav button.on { color: #141105; background: linear-gradient(135deg, #ffe270, #f5b82e); box-shadow: 0 4px 12px rgba(245, 184, 46, 0.35); }

  /* Komponen Umum */
  .wbanner { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 16px; font-size: 12px; backdrop-filter: blur(16px); }
  .wbanner.open { background: rgba(56, 229, 140, 0.14); border: 1px solid rgba(56, 229, 140, 0.4); }
  .wbanner.shut { background: rgba(255, 77, 109, 0.14); border: 1px solid rgba(255, 77, 109, 0.35); }
  .wbanner i { font-style: normal; font-size: 18px; }
  .wbanner b { display: block; }
  .wbanner small { color: var(--muted); }

  .vs { display: flex; align-items: center; justify-content: space-around; text-align: center; margin: 8px 0; }
  .vs div { display: flex; flex-direction: column; align-items: center; gap: 4px; width: 40%; }
  .vs b { font-size: 13px; }
  .vs em { font-style: normal; font-size: 12px; color: var(--gold); font-weight: 800; }
  .vs span { font-family: 'Lilita One', cursive; font-size: 20px; color: var(--muted); }
  .hint { font-size: 12px; color: var(--muted); margin: 4px 0; }
  .center { text-align: center; }

  .seg { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; background: rgba(0,0,0,.32); border: 1px solid rgba(255,255,255,0.1); padding: 4px; border-radius: 14px; margin: 8px 0; }
  .seg button { background: none; border: none; color: var(--muted); padding: 7px 4px; border-radius: 10px; font-weight: 700; font-size: 12px; cursor: pointer; transition: all .15s; }
  .seg button.on { background: linear-gradient(135deg, #ffe270, #f5b82e); color: #141105; box-shadow: 0 3px 10px rgba(245,184,46,0.3); }

  .row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 8px; }
  .row3 { display: flex; gap: 8px; align-items: center; justify-content: space-between; }
  .col { display: flex; flex-direction: column; gap: 8px; }

  .score { display: flex; align-items: center; justify-content: space-between; font-weight: 800; font-size: 14px; gap: 8px; }
  .score b { padding: 4px 12px; border-radius: 10px; background: rgba(255,255,255,.12); }
  .score b.W { background: var(--emerald); color: #051b11; }
  .score b.L { background: var(--crimson); color: #fff; }
  .evs { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; font-size: 11px; }
  .evs span { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); padding: 3px 8px; border-radius: 8px; }

  .big { font-family: 'Lilita One', cursive; font-size: 32px; color: var(--gold); }
  .big small { font-size: 14px; color: var(--muted); }
  .bar { height: 7px; background: rgba(255,255,255,.12); border-radius: 6px; overflow: hidden; margin: 6px 0; }
  .bar i { display: block; height: 100%; background: var(--emerald); border-radius: 6px; }
  .chem { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 8px; }
  .chem > div { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); padding: 8px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; font-size: 11px; }
  .chem small { display: block; color: var(--muted); font-size: 10px; }
  .pos2 { color: var(--emerald); }
  .neg { color: var(--crimson); }

  .news { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; font-size: 12px; }
  .news li { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); padding: 9px 11px; border-radius: 14px; line-height: 1.4; }
  .fab-badge { color: var(--azure); font-weight: 800; font-size: 11px; margin-bottom: 2px; }
  .fab-here { color: var(--gold); font-weight: 800; }

  /* ===== LUXURY FIFA/FUT PLAYER CARD ===== */
  .fut-card {
    position: relative; width: 230px; margin: 0 auto 14px; padding: 16px 16px 14px;
    border-radius: 22px 22px 34px 34px;
    color: #fff; overflow: hidden;
    box-shadow: 0 18px 40px rgba(0,0,0,0.6), inset 0 1px 2px rgba(255,255,255,0.65);
    border: 1.5px solid rgba(255,255,255,0.45);
    backdrop-filter: blur(20px);
  }
  .fut-card.tier-icon {
    background: linear-gradient(145deg, rgba(255, 248, 220, 0.34) 0%, rgba(212, 175, 55, 0.28) 50%, rgba(30, 25, 12, 0.85) 100%);
    border-color: #ffe885;
    box-shadow: 0 18px 45px rgba(245, 197, 66, 0.35), inset 0 1px 2px #fff;
  }
  .fut-card.tier-gold {
    background: linear-gradient(145deg, rgba(245, 197, 66, 0.35) 0%, rgba(180, 120, 20, 0.25) 55%, rgba(18, 16, 10, 0.88) 100%);
    border-color: rgba(245, 197, 66, 0.75);
  }
  .fut-card.tier-silver {
    background: linear-gradient(145deg, rgba(226, 232, 240, 0.32) 0%, rgba(148, 163, 184, 0.22) 55%, rgba(15, 23, 42, 0.88) 100%);
    border-color: rgba(226, 232, 240, 0.7);
  }
  .fut-card.tier-bronze {
    background: linear-gradient(145deg, rgba(217, 119, 6, 0.32) 0%, rgba(146, 64, 14, 0.24) 55%, rgba(20, 12, 8, 0.88) 100%);
    border-color: rgba(251, 191, 36, 0.5);
  }
  .fut-shimmer {
    position: absolute; inset: -50%; width: 200%; height: 200%; pointer-events: none;
    background: linear-gradient(115deg, transparent 40%, rgba(255,255,255,0.28) 50%, transparent 60%);
    animation: cardShimmer 4.5s infinite linear;
  }
  @keyframes cardShimmer {
    0% { transform: translateX(-60%) translateY(-20%); }
    100% { transform: translateX(60%) translateY(20%); }
  }
  .fut-top { display: flex; justify-content: space-between; align-items: flex-start; position: relative; z-index: 2; }
  .fut-left { display: flex; flex-direction: column; align-items: center; line-height: 1; }
  .fut-ovr { font-family: 'Lilita One', cursive; font-size: 38px; color: #fff; text-shadow: 0 3px 10px rgba(0,0,0,0.55); }
  .fut-pos { font-size: 13px; font-weight: 800; letter-spacing: 1px; color: var(--gold-light); margin-top: 2px; }
  .fut-nat { font-size: 10px; font-weight: 800; background: rgba(0,0,0,0.45); padding: 2px 6px; border-radius: 6px; margin-top: 6px; border: 1px solid rgba(255,255,255,0.2); }
  .fut-avatar { flex: 1; display: flex; justify-content: center; align-items: center; }
  .fut-name {
    position: relative; z-index: 2; text-align: center; font-family: 'Lilita One', cursive;
    font-size: 17px; letter-spacing: 0.6px; text-transform: uppercase; margin: 6px 0 8px;
    padding-bottom: 6px; border-bottom: 1px solid rgba(255,255,255,0.28);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  }
  .fut-stats {
    position: relative; z-index: 2; display: grid; grid-template-columns: 1fr 1fr; gap: 3px 14px;
    font-size: 12px; font-weight: 800;
  }
  .fut-stats div { display: flex; justify-content: space-between; }
  .fut-stats span { color: rgba(255,255,255,0.72); font-weight: 600; }

  /* Mini Card Grid di Skuad & Transfer */
  .card-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; }
  .mini-fut {
    position: relative; border-radius: 18px; padding: 10px; color: #fff; text-align: left; cursor: pointer;
    background: linear-gradient(155deg, rgba(255,255,255,0.13) 0%, rgba(255,255,255,0.03) 100%);
    backdrop-filter: blur(18px); border: 1px solid rgba(255,255,255,0.22);
    box-shadow: 0 8px 20px rgba(0,0,0,0.35), inset 0 1px 0 rgba(255,255,255,0.32);
    display: flex; flex-direction: column; gap: 6px; transition: transform .12s;
  }
  .mini-fut:active { transform: scale(0.97); }
  .mini-fut.tier-icon { border-color: rgba(255, 232, 133, 0.7); background: linear-gradient(155deg, rgba(245,197,66,0.25), rgba(255,255,255,0.04)); }
  .mini-fut.tier-gold { border-color: rgba(245, 197, 66, 0.48); }
  .mini-fut-head { display: flex; align-items: center; justify-content: space-between; gap: 6px; }
  .mini-fut-ovr { font-family: 'Lilita One', cursive; font-size: 22px; line-height: 1; color: var(--gold-light); }
  .mini-fut-name { font-weight: 800; font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .mini-fut-meta { font-size: 10px; color: var(--muted); display: flex; justify-content: space-between; align-items: center; }

  /* Lapangan Taktik & Edit Posisi */
  .pitchwrap { position: relative; width: 100%; aspect-ratio: 3 / 4; max-height: 410px; margin: 6px auto; }
  .pitch {
    position: relative; width: 100%; height: 100%; border-radius: 20px;
    background: repeating-linear-gradient(0deg, #2d8a3e 0 10%, #379c49 10% 20%);
    border: 2px solid rgba(255,255,255,.75); overflow: hidden; touch-action: none;
    box-shadow: 0 14px 30px rgba(0,0,0,0.45);
  }
  .pl.c { position: absolute; left: 0; right: 0; top: 50%; border-top: 2px solid rgba(255,255,255,.55); }
  .pl.b1 { position: absolute; left: 22%; right: 22%; top: 0; height: 15%; border: 2px solid rgba(255,255,255,.55); border-top: none; }
  .pl.b2 { position: absolute; left: 22%; right: 22%; bottom: 0; height: 15%; border: 2px solid rgba(255,255,255,.55); border-bottom: none; }
  .links { position: absolute; inset: 0; width: 100%; height: 100%; pointer-events: none; }
  .lk2 { stroke: #38e58c; stroke-width: .9; }
  .lk1 { stroke: #f5c542; stroke-width: .7; stroke-dasharray: 2 1; }
  .lk0 { stroke: rgba(255,77,109,.55); stroke-width: .6; }
  .slot {
    position: absolute; transform: translate(-50%, -50%); display: flex; flex-direction: column;
    align-items: center; cursor: grab; user-select: none; z-index: 3; transition: transform .12s;
  }
  .slot.sel { transform: translate(-50%, -50%) scale(1.16); z-index: 5; }
  .slot i {
    font-style: normal; width: 40px; height: 40px; border-radius: 50%;
    background: rgba(12, 18, 40, 0.85); backdrop-filter: blur(8px);
    border: 2.5px solid var(--emerald); color: #fff; font-weight: 800; font-size: 12px;
    display: flex; flex-direction: column; align-items: center; justify-content: center; line-height: 1;
    box-shadow: 0 6px 14px rgba(0,0,0,.5);
  }
  .slot.sel i { background: var(--gold); color: #141105; }
  .slot i em { font-style: normal; font-size: 8px; opacity: .9; }
  .slot b {
    margin-top: 2px; background: rgba(8,12,28,.85); backdrop-filter: blur(6px); color: #fff; font-size: 10px;
    padding: 1px 6px; border-radius: 6px; white-space: nowrap; max-width: 72px; overflow: hidden; text-overflow: ellipsis;
    border: 1px solid rgba(255,255,255,0.18);
  }
  .pos-editor-bar { background: rgba(245, 197, 66, .16); backdrop-filter: blur(16px); border: 1px solid var(--gold); border-radius: 16px; padding: 10px; }
  .top-edit { display: flex; justify-content: space-between; align-items: center; font-size: 12px; margin-bottom: 6px; }
  .pos-grid-pick { display: grid; grid-template-columns: repeat(5, 1fr); gap: 5px; }
  .pos-grid-pick button {
    background: rgba(12,18,40,.8); border: 1px solid rgba(255,255,255,0.2); color: #fff;
    border-radius: 8px; padding: 6px 2px; font-size: 11px; font-weight: 800; cursor: pointer;
  }
  .pos-grid-pick button.on { background: var(--gold); color: #141105; border-color: var(--gold); }
  .legend { display: flex; justify-content: space-between; font-size: 11px; color: var(--muted); padding: 4px 2px; }

  /* Daftar Pemain & Tabel Liga */
  .chips { display: flex; gap: 6px; overflow-x: auto; padding-bottom: 4px; }
  .chips button {
    flex: 0 0 auto; background: rgba(255,255,255,.08); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,.16);
    color: var(--muted); padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; cursor: pointer;
  }
  .chips button.on { background: linear-gradient(135deg, #ffe270, #f5b82e); color: #141105; border-color: transparent; }
  .league-chips { display: flex; flex-wrap: nowrap; gap: 8px; overflow-x: auto; overflow-y: hidden; padding: 5px 2px 10px; scrollbar-width: none; -ms-overflow-style: none; overscroll-behavior-x: contain; scroll-snap-type: x mandatory; }
  .league-chips::-webkit-scrollbar { display: none; }
  .league-chips button { flex: 0 0 160px; min-height: 48px; white-space: normal; line-height: 1.2; scroll-snap-align: start; border-radius: 14px; }
  .market-position { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; overflow: visible; padding: 6px 0 10px; }
  .market-position button { width: 100%; min-height: 56px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px; white-space: normal; border-radius: 13px; color: #f0f4ff; background: linear-gradient(145deg, rgba(79,98,140,.36), rgba(33,44,72,.92)); border-color: rgba(188,203,233,.28); }
  .market-position button:first-child { grid-column: 1 / -1; min-height: 48px; }
  .market-position button small { color: #c6d1e6; font-size: 11px; font-weight: 600; opacity: 1; line-height: 1.1; }
  .market-position button.on { background: linear-gradient(135deg,#ffe270,#f5b82e); color: #141105; border-color: transparent; box-shadow: 0 4px 12px rgba(245,197,66,.25); }
  .market-position button.on small { color: #352b10; }
  .market-position button:focus-visible { outline: 2px solid #ffe270; outline-offset: 2px; }
  .market-result { color: var(--muted); font-size: 11px; margin: -2px 2px 8px; }
  .list { display: flex; flex-direction: column; gap: 6px; }
  .prow {
    display: flex; align-items: center; gap: 8px; background: rgba(255,255,255,.07); backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,.15); border-radius: 14px; padding: 8px 10px; color: #fff; text-align: left; cursor: pointer;
  }
  .prow.sel { border-color: var(--gold); background: rgba(245, 197, 66, .16); }
  .prow .num { width: 22px; font-size: 11px; color: var(--muted); font-weight: 800; text-align: center; }
  .pos { background: var(--c); color: #141105; font-weight: 800; font-size: 10px; padding: 3px 6px; border-radius: 6px; min-width: 30px; text-align: center; }
  .prow .nm { flex: 1; min-width: 0; }
  .prow .nm b { display: block; font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .prow .nm small { font-size: 11px; color: var(--muted); }
  .prow .en { width: 42px; }
  .ovr { color: #141105; font-weight: 900; font-size: 12px; padding: 3px 7px; border-radius: 8px; }
  .price { font-size: 11px; font-weight: 800; color: var(--emerald); }

  .tblwrap { overflow-x: auto; background: var(--glass-bg); backdrop-filter: blur(20px); border-radius: 18px; border: 1px solid var(--glass-border); }
  .tbl { width: 100%; border-collapse: collapse; font-size: 12px; }
  .tbl th, .tbl td { padding: 8px 6px; text-align: center; border-bottom: 1px solid rgba(255,255,255,.07); }
  .tbl th.l, .tbl td.l { text-align: left; display: flex; align-items: center; gap: 6px; }
  .tbl tr.me { background: rgba(245, 197, 66, 0.18); font-weight: 700; }
  .tbl tr.cont td:first-child { border-left: 3px solid var(--azure); }
  .tbl tr.pro td:first-child { border-left: 3px solid var(--emerald); }
  .tbl tr.rel td:first-child { border-left: 3px solid var(--crimson); }
  .qbadge { font-size: 9px; padding: 1px 5px; border-radius: 5px; margin-left: 4px; font-weight: 800; background: rgba(76, 201, 240, .25); color: #bae6fd; }
  .qbadge.pr { background: rgba(56, 229, 140, .25); color: #bbf7d0; }
  .qbadge.rl { background: rgba(255, 77, 109, .25); color: #fecdd3; }
  .fx { display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); padding: 8px 10px; border-radius: 12px; margin-bottom: 6px; font-size: 12px; }
  .fx.me { border-color: var(--gold); background: rgba(245,197,66,0.12); }
  .fx .rs { font-size: 11px; padding: 3px 9px; border-radius: 8px; background: rgba(255,255,255,.12); white-space: nowrap; }
  .fx .rs.W { background: var(--emerald); color: #051b11; }
  .fx .rs.L { background: var(--crimson); color: #fff; }

  /* Overlay Match 3D, Modal, Toast */
  #match, #modal {
    position: fixed; inset: 0; z-index: 100; display: none; flex-direction: column;
    background: rgba(5, 8, 20, 0.86); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);
  }
  #match.on, #modal.on { display: flex; }
  #modal { align-items: center; justify-content: center; padding: 16px; z-index: 120; }
  .sheet {
    width: 100%; max-width: 440px; max-height: 88vh; overflow-y: auto;
    background: var(--glass-dark); backdrop-filter: blur(28px) saturate(180%); -webkit-backdrop-filter: blur(28px) saturate(180%);
    border: 1px solid rgba(255,255,255,0.26); border-radius: 26px; padding: 18px;
    box-shadow: 0 24px 60px rgba(0,0,0,0.7), inset 0 1px 1px rgba(255,255,255,0.35);
  }
  .mh { display: flex; justify-content: space-between; align-items: center; padding: 10px 14px; background: rgba(10, 15, 34, 0.85); border-bottom: 1px solid rgba(255,255,255,0.15); }
  .mh .tm { display: flex; align-items: center; gap: 6px; font-size: 12px; width: 36%; }
  .mh .tm.r { justify-content: flex-end; text-align: right; }
  .mh .sb { text-align: center; }
  .mh .sb b { font-family: 'Lilita One', cursive; font-size: 22px; color: var(--gold); display: block; }
  #v3d { width: 100%; height: 46vh; position: relative; background: #6ab8ff; }
  .carrier { text-align: center; font-size: 12px; font-weight: 700; padding: 6px; background: rgba(255,255,255,.08); }
  .mc { flex-wrap: wrap; display: flex; gap: 6px; padding: 8px 12px; justify-content: center; }
  .mc button { background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2); color: #fff; border-radius: 10px; padding: 6px 10px; font-weight: 700; font-size: 12px; cursor: pointer; }
  .mc button.on { background: var(--gold); color: #141105; }
  .comm { flex: 1; overflow-y: auto; list-style: none; padding: 8px 14px; margin: 0; font-size: 12px; display: flex; flex-direction: column; gap: 5px; }
  .comm li.goal { color: var(--gold); font-weight: 800; }
.comm li.foul,.comm li.yellow,.comm li.red,.comm li.injury,.comm li.penalty,.comm li.freekick,.comm li.corner,.comm li.varcheck,.comm li.varcancel{font-weight:800;color:#ffd96a}
.comm li.red{color:#ff6b81}.comm li.injury{color:#ffad7a}
.teamphoto{position:absolute;inset:0;z-index:12;display:flex;flex-direction:column;align-items:center;justify-content:flex-start;padding:7vh 12px 0;box-sizing:border-box;gap:8px;background:linear-gradient(180deg,rgba(8,15,34,.08),rgba(8,15,34,.36));color:#fff;text-align:center;opacity:0;pointer-events:none;transition:opacity .35s}.teamphoto.on{opacity:1;pointer-events:auto}.teamphoto b{font-size:clamp(15px,4vw,24px);letter-spacing:.12em;color:var(--gold);text-shadow:0 2px 9px #000}.teamphoto span{font-size:12px;text-shadow:0 1px 5px #000}.teamphoto button{border:1px solid rgba(255,255,255,.45);border-radius:999px;padding:9px 16px;color:#fff;background:rgba(12,18,40,.82);font-weight:800}
  .goalfx, .varbox { position: absolute; left: 50%; transform: translateX(-50%); pointer-events: none; opacity: 0; transition: opacity .25s; font-weight: 900; }
  .goalfx { top: 31%; left: 50%; width: min(86vw, 340px); box-sizing: border-box; padding: 9px 16px 11px; display: flex; flex-direction: column; align-items: center; gap: 2px; border: 1px solid rgba(255,226,122,.72); border-radius: 16px; background: linear-gradient(135deg,rgba(10,20,44,.94),rgba(22,35,68,.90)); box-shadow: 0 8px 28px rgba(0,0,0,.42), inset 0 1px 0 rgba(255,255,255,.18); color: #fff; text-align: center; font-family: inherit; font-size: 14px; line-height: 1.25; text-shadow: none; z-index: 8; }
  .goalfx .goal-label { color: var(--gold); font-size: 11px; font-weight: 900; letter-spacing: .13em; }
  .goalfx .goal-scorer { max-width: 100%; overflow-wrap: anywhere; font-size: 16px; font-weight: 900; }
  .goalfx .goal-assist { color: #d5def2; font-size: 11px; font-weight: 700; }
  .goalfx.on { animation: goalCardIn .28s ease-out both; }
  @keyframes goalCardIn { from { opacity: 0; transform: translate(-50%,8px) scale(.96); } to { opacity: 1; transform: translate(-50%,0) scale(1); } }
  .goalfx.on, .varbox.on { opacity: 1; }
  .varbox { top: 34%; background: rgba(12,18,40,0.92); backdrop-filter: blur(12px); border: 2px solid var(--gold); padding: 8px 14px; border-radius: 14px; text-align: center; }
  .varbox b { display: block; color: var(--gold); }

  .kitprev { display: flex; align-items: center; justify-content: space-around; }
  .colors { display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; }
  .colr { font-size: 10px; text-align: center; }
  .colr input { height: 34px; padding: 2px; }
  .motm { display: flex; align-items: center; gap: 8px; background: rgba(245,197,66,.16); border: 1px solid var(--gold); padding: 8px 10px; border-radius: 12px; margin: 8px 0; font-size: 12px; }
  .motm b { flex: 1; }
  .coach, .slotrow, .aw { display: flex; justify-content: space-between; align-items: center; gap: 8px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.12); padding: 9px 11px; border-radius: 14px; font-size: 12px; margin-bottom: 6px; }
  .tag { background: rgba(245,197,66,.22); color: var(--gold-light); padding: 2px 7px; border-radius: 6px; font-size: 10px; font-weight: 800; margin-left: 4px; }
  .bubble { background: rgba(76, 201, 240, .16); border: 1px solid var(--azure); padding: 10px; border-radius: 14px; margin-bottom: 10px; font-size: 12px; }
  #toast {
    position: fixed; bottom: 82px; left: 50%; transform: translateX(-50%) translateY(20px);
    background: rgba(12, 18, 40, 0.88); backdrop-filter: blur(18px); border: 1px solid var(--gold);
    color: #fff; padding: 10px 18px; border-radius: 16px; font-size: 12px; font-weight: 700;
    opacity: 0; pointer-events: none; transition: all .22s; z-index: 200; white-space: nowrap;
    box-shadow: 0 10px 28px rgba(0,0,0,0.5);
  }
  #toast.on { opacity: 1; transform: translateX(-50%) translateY(0); }

/* ===== V2 UPGRADE ===== */
.lobby-ui{max-width:420px;margin-bottom:60px}
.ltitle{font-size:52px;letter-spacing:1px;filter:drop-shadow(0 10px 30px rgba(245,197,66,.25))}
.lobby-chips{display:flex;flex-wrap:wrap;gap:6px;justify-content:center;margin:0 0 22px}
.lobby-chips span{font-size:11px;font-weight:700;padding:6px 11px;border-radius:99px;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.2);backdrop-filter:blur(10px)}
.menu .btn.big{padding:17px 22px;font-size:17px;border-radius:20px;animation:pulseGold 2.4s infinite}
@keyframes pulseGold{0%,100%{box-shadow:0 8px 22px rgba(245,184,46,.35)}50%{box-shadow:0 8px 40px rgba(245,184,46,.7)}}
.beam{position:absolute;top:-10%;width:34%;height:80%;background:linear-gradient(180deg,rgba(255,244,180,.32),transparent 85%);clip-path:polygon(42% 0,58% 0,100% 100%,0 100%);filter:blur(6px);animation:sway 7s ease-in-out infinite alternate}
.beam.b1{left:-4%;transform-origin:top}.beam.b2{right:-4%;animation-delay:-3s;transform-origin:top}
@keyframes sway{from{transform:rotate(-6deg)}to{transform:rotate(6deg)}}
.crowd{position:absolute;left:0;right:0;bottom:30%;height:70px;background:radial-gradient(circle at 10px 100%,#22305f 9px,transparent 10px) 0 0/22px 30px repeat-x,radial-gradient(circle at 20px 100%,#2c3c72 9px,transparent 10px) 0 22px/22px 30px repeat-x;opacity:.7}
.field{height:34%;background:repeating-linear-gradient(90deg,rgba(56,229,140,.30) 0 12%,rgba(16,185,129,.16) 12% 24%)!important}
.rball{bottom:7%!important;left:30%!important;width:28px!important;height:28px!important}
.runner{position:absolute;bottom:4%;width:34px;height:80px;animation:run 7s linear infinite;z-index:2}
.runner>*{position:absolute;border:2px solid #14172b}
.runner .hd{left:7px;top:0;width:20px;height:20px;border-radius:50%;background:var(--sk)}
.runner .bd{left:5px;top:19px;width:24px;height:28px;border-radius:9px;background:var(--jc)}
.runner .ar{top:21px;width:8px;height:24px;border-radius:6px;background:var(--sk);transform-origin:50% 4px;animation:swing .45s ease-in-out infinite alternate}
.runner .ar.l{left:-3px}.runner .ar.r{right:-3px;animation-direction:alternate-reverse}
.runner .lg{top:45px;width:9px;height:28px;border-radius:6px;background:var(--sh);transform-origin:50% 4px;animation:swing .45s ease-in-out infinite alternate}
.runner .lg.l{left:6px;animation-direction:alternate-reverse}.runner .lg.r{left:19px}
@keyframes swing{from{transform:rotate(-40deg)}to{transform:rotate(40deg)}}
@keyframes run{0%{left:-14%}100%{left:106%}}
#top{background:linear-gradient(180deg,rgba(14,20,46,.95),rgba(14,20,46,.6));backdrop-filter:blur(18px);border-bottom:1px solid rgba(245,197,66,.25)}
#nav{margin:0 10px 10px;border-radius:22px;background:rgba(10,15,36,.82);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,.18);box-shadow:0 10px 30px rgba(0,0,0,.55)}
.card{border-radius:20px;position:relative}
.card::before{content:"";position:absolute;inset:0 0 auto 0;height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.55),transparent)}
.hero{display:flex;gap:14px;align-items:center;padding:16px;border-radius:24px;margin-bottom:10px;background:linear-gradient(135deg,rgba(245,197,66,.28),rgba(76,201,240,.16) 60%,rgba(8,12,28,.7));border:1px solid rgba(255,232,133,.45);box-shadow:0 16px 36px rgba(0,0,0,.5),inset 0 1px 1px rgba(255,255,255,.4)}
.hero-crest{filter:drop-shadow(0 8px 14px rgba(0,0,0,.6))}
.hero-info{flex:1;min-width:0}.hero-info>b{display:block;font-family:'Lilita One',cursive;font-size:22px;line-height:1.1}
.hero-info>span{font-size:11px;color:var(--gold-light)}
.hero-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin-top:10px}
.hero-stats em{font-style:normal;font-size:9px;text-transform:uppercase;color:var(--muted);background:rgba(0,0,0,.28);border-radius:10px;padding:6px 2px;text-align:center}
.hero-stats strong{display:block;font-size:16px;color:#fff}
.pitchwrap{aspect-ratio:3/4.1;max-height:560px}
.pitch::before{content:"";position:absolute;inset:0;background:linear-gradient(to bottom,transparent calc(33.3% - 1px),rgba(255,255,255,.2) calc(33.3% - 1px) 33.3%,transparent 33.3% calc(66.6% - 1px),rgba(255,255,255,.2) calc(66.6% - 1px) 66.6%,transparent 66.6%);pointer-events:none}
.slot i{width:50px;height:50px;font-size:16px;font-weight:900;border-width:3px;background:linear-gradient(160deg,#1b2a5c,#0a1030);box-shadow:0 6px 16px rgba(0,0,0,.65),0 0 0 2px rgba(0,0,0,.35)}
.slot i em{font-size:10px;font-weight:800;color:var(--gold-light);margin-top:2px}
.slot b{font-size:11px;font-weight:800;max-width:84px;padding:2px 8px;background:rgba(0,0,0,.82);border-color:rgba(255,255,255,.35)}
.slot.sel{z-index:9}.slot.sel i{box-shadow:0 0 0 4px rgba(245,197,66,.55),0 0 26px rgba(245,197,66,.9);animation:selp 1s infinite}
@keyframes selp{50%{box-shadow:0 0 0 8px rgba(245,197,66,.2),0 0 34px rgba(245,197,66,.9)}}
.pos-editor-bar{position:sticky;top:4px;z-index:30;box-shadow:0 12px 30px rgba(0,0,0,.65);background:rgba(20,16,4,.88)}
.pos-grid-pick button{padding:9px 0;font-size:13px;font-weight:800}
.prow.sel{outline:2px solid var(--gold)}
.chips{flex-wrap:nowrap;-webkit-overflow-scrolling:touch}.chips button{flex:0 0 auto;white-space:nowrap}
.squad-position-filter{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:7px;overflow:visible;padding:0;margin:10px 0 12px;align-items:stretch}
.squad-position-filter button{width:100%;min-width:0;min-height:40px;padding:8px 6px;display:flex;align-items:center;justify-content:center;white-space:normal;border-radius:12px;background:rgba(255,255,255,.09);border:1px solid rgba(190,207,240,.22);color:#dce5f5;font-size:12px;line-height:1.1}
.squad-position-filter button.on{background:linear-gradient(135deg,#ffe270,#f5b82e);border-color:transparent;color:#141105;box-shadow:0 3px 10px rgba(245,184,46,.28)}
.squad-create-player{display:block;margin:0 0 12px;min-height:46px}
@media(max-width:380px){.squad-position-filter{grid-template-columns:repeat(2,minmax(0,1fr))}.squad-position-filter button:last-child{grid-column:1/-1}}
/* Pilihan tema */
:root[data-theme="light"]{--bg:#edf3fc;--glass-bg:linear-gradient(145deg,rgba(255,255,255,.94),rgba(234,241,252,.88));--glass-dark:linear-gradient(160deg,rgba(255,255,255,.96),rgba(228,237,250,.95));--glass-border:rgba(91,112,151,.22);--glass-highlight:rgba(255,255,255,.9);--text:#17243b;--muted:#60718d}
html[data-theme="light"] body{background:var(--bg);color:var(--text)}
html[data-theme="light"] .liquid-bg{background:radial-gradient(circle at 12% 8%,#c7e2ff 0,transparent 34%),radial-gradient(circle at 90% 82%,#ffe3b5 0,transparent 28%),linear-gradient(145deg,#f8fbff,#e8f0fc 70%,#f7f3eb)}
html[data-theme="light"] #top{background:rgba(247,250,255,.9);border-bottom-color:rgba(80,103,145,.2);color:#17243b}
html[data-theme="light"] #nav{background:rgba(250,252,255,.93);border-color:rgba(80,103,145,.2);box-shadow:0 10px 28px rgba(46,66,103,.18)}
html[data-theme="light"] #nav button.on{color:#302300}
html[data-theme="light"] .panel,html[data-theme="light"] .card{color:#17243b;box-shadow:0 10px 26px rgba(46,66,103,.12),inset 0 1px 1px #fff}
html[data-theme="light"] .mini-fut{color:#17243b;background:linear-gradient(155deg,rgba(255,255,255,.98),rgba(230,238,250,.94));border-color:rgba(91,112,151,.24);box-shadow:0 7px 18px rgba(46,66,103,.13)}
html[data-theme="light"] .mini-fut-name{color:#17243b}
html[data-theme="light"] .mini-fut-meta{color:#60718d}
html[data-theme="light"] .seg{background:rgba(75,96,133,.08);border-color:rgba(75,96,133,.14)}
html[data-theme="light"] .seg button{color:#60718d}
html[data-theme="light"] .squad-position-filter button{background:#fff;color:#40516d;border-color:rgba(91,112,151,.22)}
html[data-theme="light"] .squad-position-filter button.on{background:linear-gradient(135deg,#ffe270,#f5b82e);color:#141105}
html[data-theme="light"] .ltitle{color:#17315c;text-shadow:0 5px 18px rgba(255,255,255,.8);filter:none}
html[data-theme="light"] .lux-pill{color:#815600;background:rgba(255,248,220,.85);border-color:rgba(190,142,24,.32)}
html[data-theme="light"] .lobby-chips span{color:#30415e;background:rgba(255,255,255,.72);border-color:rgba(91,112,151,.2)}
html[data-theme="light"] .ver{color:#526580}
html[data-theme="light"] .theme-toggle{color:#fff;background:rgba(29,43,75,.88);border-color:rgba(255,255,255,.4)}
.theme-changing #app,.theme-changing .liquid-bg,.theme-changing #top,.theme-changing #nav,.theme-changing .card,.theme-changing .panel{transition:background-color .8s ease,color .8s ease,border-color .8s ease,box-shadow .8s ease}
@media(max-width:700px){
  #app{width:100%;max-width:none;height:100vh;height:100dvh}
  #app.lobby{padding:calc(20px + env(safe-area-inset-top)) 18px calc(24px + env(safe-area-inset-bottom))}
  .lobby-ui{width:min(100%,520px);max-width:520px;margin:0 auto}
  .ltitle{font-size:clamp(38px,11vw,58px)}
  .lobby-chips{gap:7px;margin-bottom:18px}
  .lobby-chips span{font-size:clamp(10px,2.8vw,12px)}
  #app.start{width:100%;padding:calc(12px + env(safe-area-inset-top)) 12px calc(16px + env(safe-area-inset-bottom))}
  #main{padding:10px 12px calc(100px + env(safe-area-inset-bottom));gap:10px;overscroll-behavior-y:contain}
  #top{padding:calc(8px + env(safe-area-inset-top)) 12px 9px}
  #nav{bottom:calc(8px + env(safe-area-inset-bottom));left:10px;right:10px;padding:5px 4px}
  #nav button{min-height:48px;padding:6px 2px;font-size:clamp(10px,2.7vw,12px)}
  #nav button i{font-size:19px}
  .card-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
  .mini-fut{min-width:0;padding:9px;border-radius:15px}
  .panel,.card{padding:12px;border-radius:18px}
  .seg button{min-width:0;font-size:clamp(10px,2.7vw,12px);padding:8px 3px;line-height:1.2}
  .sun{top:12%;right:9%;width:58px;height:58px}
  .moon{top:11%;right:8%;font-size:62px}
}
@media(max-width:380px){#top .tt b{font-size:12px}#top .tt span{font-size:9px}.money{padding:4px 7px!important}.card-grid{gap:7px}.mini-fut-name{font-size:11px}}
@media(prefers-reduced-motion:reduce){.sun,.moon{transition-duration:.01ms}.theme-changing #app,.theme-changing .liquid-bg,.theme-changing #top,.theme-changing #nav,.theme-changing .card,.theme-changing .panel{transition-duration:.01ms}}
.cer{position:fixed;inset:0;z-index:9999;overflow:hidden;background:#07101f;font-family:inherit}
.cer-sky{position:absolute;inset:0;background:radial-gradient(circle at 50% 30%,#2a3f7a,#0a1330 70%)}
.cer-rays{position:absolute;left:50%;top:26%;width:220vmax;height:220vmax;margin:-110vmax 0 0 -110vmax;background:repeating-conic-gradient(rgba(255,226,122,.16) 0 7deg,transparent 7deg 20deg);animation:cerspin 24s linear infinite;opacity:.8}
@keyframes cerspin{to{transform:rotate(360deg)}}
.cer i{position:absolute;top:-10px;width:8px;height:14px;border-radius:2px;animation:cerfall var(--t) linear var(--d) infinite}
@keyframes cerfall{to{transform:translateY(110vh) rotate(720deg)}}
.cer-title{position:absolute;top:7%;left:0;right:0;text-align:center;color:#fff;animation:cerpop .9s cubic-bezier(.2,1.6,.4,1) both}
.cer-title small{letter-spacing:.4em;color:#ffe27a;font-weight:800}
.cer-title h2{margin:4px 14px;font-size:28px;line-height:1.1;text-shadow:0 4px 18px rgba(255,226,122,.55)}
.cer-title p{margin:0;opacity:.8;font-size:13px}
@keyframes cerpop{from{transform:scale(.2);opacity:0}}
.cer-trophy{position:absolute;left:50%;bottom:36%;width:150px;height:190px;margin-left:-75px;filter:drop-shadow(0 0 26px var(--glow));animation:cerlift 3.2s cubic-bezier(.3,1.2,.4,1) both,cersway 2.4s ease-in-out 3.2s infinite}
.cer-trophy svg{width:100%;height:100%;overflow:visible}
@keyframes cerlift{0%{transform:translateY(170px) scale(.5) rotate(-8deg)}60%{transform:translateY(-34px) scale(1.18) rotate(6deg)}100%{transform:translateY(-14px) scale(1.1) rotate(0)}}
@keyframes cersway{0%,100%{transform:translateY(-14px) scale(1.1) rotate(-3deg)}50%{transform:translateY(-26px) scale(1.14) rotate(3deg)}}
.cer-team{position:absolute;left:0;right:0;bottom:12%;height:150px}
.cp{position:absolute;bottom:0;left:calc(6% + var(--i) * 10.5%);width:34px;height:84px;animation:cerjump .7s ease-in-out calc(var(--i) * .09s) infinite alternate}
.cp b{position:absolute;display:block}
.cp .h{left:7px;top:0;width:20px;height:20px;border-radius:50%;background:var(--sk)}
.cp .h i{position:absolute;display:block}
.cp .h .eye{top:8px;width:4px;height:4px;border-radius:50%;background:#fff}
.cp .h .eye:after{content:"";position:absolute;left:1px;top:1px;width:2px;height:2px;border-radius:50%;background:#172033}
.cp .h .eye.l{left:4px}.cp .h .eye.r{right:4px}
.cp .h .brow{top:5px;width:5px;height:1.5px;border-radius:2px;background:#34251f}
.cp .h .brow.l{left:3.5px}.cp .h .brow.r{right:3.5px}
.cp .h .nose{left:9px;top:10px;width:2px;height:3px;border-radius:2px;background:rgba(126,67,49,.7)}
.cp .h .smile{left:7px;top:14px;width:6px;height:3px;border-bottom:1px solid #632f2a;border-radius:50%;background:transparent}
.cp .bd{left:5px;top:22px;width:24px;height:30px;border-radius:8px;background:var(--jc)}
.cp .a{top:22px;width:8px;height:30px;border-radius:5px;background:var(--sk);transform-origin:50% 4px}
.cp .a.l{left:-3px;transform:rotate(155deg)}.cp .a.r{right:-3px;transform:rotate(-155deg)}
.cp .g{top:52px;width:9px;height:30px;border-radius:4px;background:var(--sh)}
.cp .g.l{left:6px}.cp .g.r{left:19px}
@keyframes cerjump{to{transform:translateY(-22px)}}
.cer-grass{position:absolute;left:0;right:0;bottom:0;height:15%;background:linear-gradient(#1c7c3c,#0f4d25)}
.cer-x{position:absolute;left:50%;bottom:3%;transform:translateX(-50%);z-index:3;min-width:170px}
.cer-trophy.mv{left:calc(50% + 17px);bottom:23%;width:78px;height:102px;margin-left:0;z-index:4;transform-origin:24% 85%;animation:mvphold .7s cubic-bezier(.2,1.6,.4,1) both,mvpsway 2.2s ease-in-out .7s infinite}
@keyframes mvphold{from{transform:translateY(100px) rotate(-28deg) scale(.45);opacity:0}to{transform:translateY(0) rotate(7deg) scale(1);opacity:1}}
@keyframes mvpsway{0%,100%{transform:rotate(5deg)}50%{transform:rotate(12deg) translateY(-4px)}}
.cer-team.solo{bottom:10%;height:200px;z-index:2}
.cer-grass{z-index:1}
.cp.big{left:50%;margin-left:-38px;transform-origin:50% 100%;scale:2.3;animation:cerjump .8s ease-in-out infinite alternate}
.cp.big .a.l{transform:rotate(172deg)}.cp.big .a.r{transform:rotate(-172deg)}
.cp .bd{background:var(--jersey,var(--jc))}
.cer-press{position:absolute;z-index:3;left:0;right:0;bottom:12%;height:112px;pointer-events:none}
.press-person{position:absolute;left:var(--px);bottom:0;width:48px;height:82px;transform:scale(var(--ps,.85));transform-origin:bottom center;animation:presscheer 1.1s ease-in-out var(--pd,0s) infinite alternate}
@keyframes presscheer{to{transform:scale(var(--ps,.85)) translateY(-4px) rotate(-3deg)}}
.press-head{position:absolute;left:14px;top:0;width:20px;height:20px;border-radius:50%;background:var(--skin);border:2px solid #11172b}
.press-body{position:absolute;left:9px;top:20px;width:30px;height:40px;border-radius:8px 8px 4px 4px;background:var(--press);border:2px solid #11172b}
.press-leg{position:absolute;top:57px;width:11px;height:23px;border-radius:4px;background:#17243b;border:2px solid #11172b}
.press-leg.l{left:11px}.press-leg.r{right:11px}
.press-camera{position:absolute;left:30px;top:25px;width:24px;height:16px;border-radius:4px;background:#f5c542;border:3px solid #11172b;box-shadow:0 0 0 2px #fff4}
.press-camera:after{content:"";position:absolute;left:6px;top:2px;width:7px;height:7px;border-radius:50%;background:#18243b;border:2px solid #dce7f6}
.press-flash{position:absolute;left:43px;top:15px;width:22px;height:22px;border-radius:50%;background:#fff8bb;filter:blur(5px);opacity:0;animation:cameraflash 2.4s ease-in-out var(--pd,0s) infinite}
@keyframes cameraflash{0%,72%,100%{opacity:0;transform:scale(.3)}76%{opacity:1;transform:scale(1.5)}82%{opacity:.1;transform:scale(2)}}
.press-tag{position:absolute;left:2px;bottom:-14px;color:#f7d876;font:900 7px Arial;letter-spacing:.12em;text-shadow:0 1px 3px #000}
@media(max-width:560px){.cer-title h2{font-size:24px}.cer-trophy.mv{left:calc(50% + 9px);bottom:22%;width:65px;height:88px}.cer-press{bottom:12%;height:92px}.press-person{transform:scale(var(--ps,.7));transform-origin:bottom center}}

.contract-scene{position:fixed;inset:0;z-index:10001;overflow:hidden;background:radial-gradient(circle at 50% 22%,#263c72,#101a3c 48%,#060a18);color:#fff;display:grid;place-items:center}
.contract-scene:before{content:"";position:absolute;inset:auto -10% -10%;height:40%;background:repeating-linear-gradient(90deg,rgba(52,196,110,.28) 0 12%,rgba(22,129,70,.34) 12% 24%);transform:perspective(300px) rotateX(12deg)}
.contract-lights{position:absolute;inset:0;background:radial-gradient(ellipse at 50% 42%,rgba(255,221,105,.25),transparent 45%);animation:cGlow 2s infinite alternate}@keyframes cGlow{to{opacity:.5;transform:scale(1.08)}}
.contract-confetti{position:absolute;inset:0;pointer-events:none}.contract-confetti i{position:absolute;top:-12px;width:8px;height:15px;animation:cFall var(--d) linear var(--delay) infinite}@keyframes cFall{to{transform:translateY(110vh) rotate(620deg)}}
.contract-title{position:absolute;top:5%;left:5%;right:5%;z-index:2;text-align:center;animation:cPop .75s cubic-bezier(.2,1.5,.4,1) both}.contract-title small{color:#ffe27a;font-size:11px;font-weight:900;letter-spacing:.22em}.contract-title h2{font-size:clamp(25px,6vw,42px);line-height:1.06;margin:8px 0;text-shadow:0 5px 20px #0008}.contract-title p{margin:2px;color:#d7e2ff;font-size:13px}@keyframes cPop{from{opacity:0;transform:translateY(24px) scale(.8)}}
.contract-stage{position:absolute;z-index:2;left:3%;right:3%;top:24%;bottom:16%;display:flex;align-items:center;justify-content:center;gap:clamp(8px,5vw,60px)}
.contract-person{position:relative;width:clamp(90px,25vw,170px);height:clamp(130px,40vw,240px);display:grid;place-items:center;animation:cSign .9s ease-out both}.contract-person canvas{width:min(100%,170px)!important;height:auto!important;filter:drop-shadow(0 12px 18px #0008)}@keyframes cSign{from{transform:translateX(-70px) rotate(-8deg);opacity:0}to{transform:none;opacity:1}}
.contract-coach-avatar{position:relative;width:90px;height:165px}.contract-coach-avatar .head{position:absolute;left:28px;top:0;width:38px;height:38px;border:3px solid #18213a;border-radius:50%;background:#d99b67;box-shadow:inset 0 10px #332218}.contract-coach-avatar .body{position:absolute;left:14px;top:39px;width:66px;height:78px;border:3px solid #18213a;border-radius:20px 20px 7px 7px;background:linear-gradient(90deg,#16203c 0 42%,#f4f4f2 43% 58%,#16203c 59%)}.contract-coach-avatar .arm{position:absolute;top:51px;left:68px;width:52px;height:14px;border:3px solid #18213a;border-radius:9px;background:#d99b67;transform:rotate(-28deg);transform-origin:left}.contract-coach-avatar .legs{position:absolute;left:24px;top:112px;width:18px;height:49px;border-radius:9px;background:#202a44;box-shadow:24px 0 #202a44}
.contract-shirt{position:relative;width:clamp(120px,34vw,220px);height:clamp(150px,42vw,250px);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:7px;padding:12px 14px 16px;clip-path:polygon(27% 0,41% 7%,59% 7%,73% 0,100% 20%,84% 43%,74% 36%,74% 100%,26% 100%,26% 36%,16% 43%,0 20%);background:var(--shirt);filter:drop-shadow(0 16px 18px #0008);color:#fff;text-align:center;text-shadow:0 2px 4px #000b;animation:cShirt .9s .2s cubic-bezier(.2,1.2,.4,1) both}@keyframes cShirt{from{opacity:0;transform:translateY(70px) rotate(8deg) scale(.6)}to{opacity:1;transform:none}}
.contract-shirt:before{content:"";position:absolute;inset:8% 18% 7%;background:linear-gradient(90deg,#fff2,transparent 30% 70%,#0002);pointer-events:none}.contract-shirt .shirt-club{font-size:clamp(8px,2vw,12px);font-weight:900;max-width:90%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.contract-shirt strong{font-family:'Lilita One',cursive;font-size:clamp(42px,12vw,78px);line-height:.9}.contract-shirt small{font-size:clamp(9px,2.5vw,13px);font-weight:900;text-transform:uppercase;max-width:88%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.contract-paper{position:absolute;left:50%;bottom:-4%;transform:translateX(-50%) rotate(-3deg);width:min(78vw,350px);padding:8px 12px;border-radius:6px;background:linear-gradient(145deg,#fff8dc,#e8d39e);color:#27314c;box-shadow:0 12px 28px #0007;text-align:center;animation:cPaper .7s .4s both}.contract-paper b{display:block;font-size:11px;letter-spacing:.1em}.contract-paper span{display:block;font-family:cursive;font-size:21px;color:#213b79}.contract-paper small{font-size:9px;font-weight:800;color:#7a6024}@keyframes cPaper{from{opacity:0;transform:translate(-50%,35px) rotate(5deg)}to{opacity:1;transform:translate(-50%,0) rotate(-3deg)}}
.contract-next{position:absolute;z-index:4;bottom:calc(3% + env(safe-area-inset-bottom));left:50%;transform:translateX(-50%);min-width:220px}
@media(max-width:560px){.contract-title{top:4%}.contract-stage{left:2%;right:2%;top:23%;bottom:18%;gap:3px}.contract-person{width:30vw;height:42vw}.contract-shirt{width:39vw;height:48vw}.contract-paper{bottom:-9%;width:84vw}.contract-next{bottom:calc(2% + env(safe-area-inset-bottom))}}
/* Contract scene: readable signing table with player, coach, CEO and club crest backdrop */
.contract-title{top:max(4%,env(safe-area-inset-top));z-index:7;max-width:620px;margin:auto;padding:0 14px}.contract-title h2{display:table;margin:9px auto 7px;padding:7px 18px;border:1px solid #ffffff40;border-radius:999px;background:#08132cdb;box-shadow:0 8px 24px #0006;font-size:clamp(23px,5.5vw,40px);overflow-wrap:anywhere;max-width:100%}.contract-title p{display:table;margin:5px auto;padding:4px 12px;border-radius:999px;background:#0b183bd9;line-height:1.35}.contract-title p+p{color:#f6e8b2}.contract-confetti{z-index:6;opacity:.8}.contract-stage{top:25%;bottom:17%;left:4%;right:4%;display:grid;grid-template-columns:1fr;align-items:end;justify-items:center}.contract-logo{position:absolute;inset:4% 0 auto;display:flex;justify-content:center;opacity:.15;filter:drop-shadow(0 12px 28px #0009);transform:scale(1.5);pointer-events:none}.contract-logo>*{width:clamp(120px,32vw,230px)!important;height:auto!important}.contract-people{position:absolute;z-index:2;left:4%;right:4%;bottom:3%;display:flex;align-items:flex-end;justify-content:center;gap:clamp(8px,3vw,28px)}.contract-seat{position:relative;width:clamp(65px,19vw,130px);height:clamp(145px,35vw,220px);display:flex;flex-direction:column;align-items:center;justify-content:flex-end}.contract-seat:before{content:"";position:absolute;bottom:0;left:4%;right:4%;height:37%;border:3px solid #172342;border-radius:24px 24px 5px 5px;background:linear-gradient(90deg,#9a743d,#e0bd72 48%,#86612f);box-shadow:0 7px 0 #503b26}.contract-seat:after{content:"";position:absolute;bottom:-10px;left:24%;width:8px;height:18px;background:#4c3927;box-shadow:clamp(34px,9vw,58px) 0 #4c3927}.contract-seat-label{position:relative;z-index:3;margin-bottom:4px;padding:3px 8px;border-radius:999px;background:#0b1735;color:#fff;font-size:10px;font-weight:900;white-space:nowrap}.contract-person{position:relative;z-index:2;width:clamp(65px,18vw,125px);height:clamp(110px,28vw,175px);display:grid;place-items:center;animation:cSign .9s ease-out both}.contract-person canvas{width:min(100%,130px)!important;height:auto!important;max-height:100%;object-fit:contain;filter:drop-shadow(0 8px 8px #0007)}.contract-coach-avatar,.contract-ceo-avatar{position:absolute;bottom:0;width:86px;height:142px;transform:scale(.82);transform-origin:bottom center}.contract-coach-avatar .body{background:linear-gradient(90deg,#172b50 0 42%,#f5f5ef 43% 58%,#172b50 59%)}.contract-ceo-avatar .head{position:absolute;left:27px;top:1px;width:38px;height:38px;border:3px solid #18213a;border-radius:50%;background:#d99b67;box-shadow:inset 0 10px #29221f}.contract-ceo-avatar .body{position:absolute;left:10px;top:39px;width:70px;height:82px;border:3px solid #18213a;border-radius:20px 20px 8px 8px;background:linear-gradient(90deg,#161b2c 0 40%,#f8f4e9 41% 59%,#161b2c 60%)}.contract-ceo-avatar .tie{position:absolute;left:40px;top:45px;width:12px;height:50px;background:#b53044;clip-path:polygon(50% 0,100% 20%,70% 100%,30% 100%,0 20%)}.contract-ceo-avatar .arm{position:absolute;top:57px;left:64px;width:44px;height:13px;border:3px solid #18213a;border-radius:9px;background:#d99b67;transform:rotate(-22deg);transform-origin:left}.contract-ceo-avatar .legs{position:absolute;left:21px;top:113px;width:20px;height:31px;border-radius:8px;background:#18213a;box-shadow:25px 0 #18213a}.contract-shirt{position:absolute;z-index:4;right:6%;bottom:12%;width:clamp(76px,22vw,135px);height:clamp(100px,28vw,160px);padding:8px;gap:4px;transform:rotate(5deg)}.contract-shirt strong{font-size:clamp(30px,8vw,52px)}.contract-shirt small{font-size:clamp(7px,1.9vw,10px)}.contract-paper{z-index:5;bottom:-3%;width:min(76vw,350px)}
@media(max-width:560px){.contract-title{top:max(3%,env(safe-area-inset-top));left:3%;right:3%}.contract-title small{font-size:9px;letter-spacing:.15em}.contract-title h2{font-size:clamp(20px,6vw,30px);padding:6px 13px;margin:7px auto}.contract-title p{font-size:11px;max-width:95%;white-space:normal}.contract-stage{top:27%;bottom:20%;left:1%;right:1%}.contract-logo{top:12%;opacity:.13}.contract-logo>*{width:clamp(105px,34vw,160px)!important}.contract-people{left:0;right:0;bottom:1%;gap:0}.contract-seat{width:29vw;height:clamp(125px,36vw,175px)}.contract-seat:before{height:35%}.contract-person{width:28vw;height:clamp(100px,28vw,140px)}.contract-coach-avatar,.contract-ceo-avatar{transform:scale(.68)}.contract-seat-label{font-size:8px;padding:3px 6px}.contract-shirt{right:1%;bottom:12%;width:22vw;height:29vw;min-height:92px;min-width:68px}.contract-paper{bottom:-7%;width:82vw}.contract-next{bottom:calc(2% + env(safe-area-inset-bottom))}}
/* Team themed contract press conference */
.contract-scene{background:radial-gradient(ellipse at 50% 34%,color-mix(in srgb,var(--team) 48%,#26314d),#11182b 72%,#090d18)}
.contract-scene:before{display:none}.contract-sponsor-wall{position:absolute;z-index:1;inset:17% 0 29%;display:grid;grid-template-columns:repeat(4,1fr);grid-template-rows:repeat(4,1fr);align-items:center;justify-items:center;overflow:hidden;padding:10px 4%;background:linear-gradient(180deg,#08101a66,#101826bb);border-top:2px solid color-mix(in srgb,var(--accent) 65%,transparent);border-bottom:2px solid color-mix(in srgb,var(--accent) 45%,transparent)}.contract-sponsor-wall span{display:flex;align-items:center;gap:5px;color:#ffffffc9;font-size:clamp(7px,1.5vw,12px);font-weight:900;text-align:center;text-shadow:0 2px 5px #000}.contract-sponsor-wall canvas{width:clamp(17px,4vw,29px)!important;height:clamp(17px,4vw,29px)!important;filter:drop-shadow(0 1px 3px #000)}.contract-scene .contract-title{top:max(3%,env(safe-area-inset-top));left:4%;right:4%;z-index:8}.contract-scene .contract-title small{color:var(--accent);text-shadow:0 2px 8px #000}.contract-scene .contract-title h2{background:#0b1326eF;border-color:color-mix(in srgb,var(--accent) 65%,#fff);box-shadow:0 4px 22px #0009}.contract-scene .contract-title p{background:#0b1326eF}.contract-scene .contract-stage{position:absolute;z-index:3;inset:18% 0 16%;display:block;overflow:hidden}.contract-scene .contract-stage canvas{position:absolute;inset:0;width:100%;height:100%;z-index:3}.contract-back-crest{position:absolute;z-index:2;left:50%;top:16%;transform:translateX(-50%);opacity:.2;filter:drop-shadow(0 8px 15px #000);pointer-events:none}.contract-back-crest canvas{width:clamp(90px,24vw,170px)!important;height:clamp(90px,24vw,170px)!important}.contract-table{position:absolute;z-index:5;left:0;right:0;bottom:14%;height:25%;background:linear-gradient(180deg,color-mix(in srgb,var(--team) 75%,#111a2d),color-mix(in srgb,var(--team) 88%,#050914));border-top:5px solid var(--accent);box-shadow:0 -10px 28px #0008}.contract-table:before{content:"";position:absolute;inset:0;background:repeating-linear-gradient(90deg,#ffffff0c 0 2px,transparent 2px 18%)}.contract-table-front{position:absolute;left:0;right:0;bottom:0;height:32%;display:flex;align-items:center;justify-content:center;gap:9px;background:#07101de8;border-top:1px solid #ffffff30;color:#fff;font-size:clamp(8px,2vw,12px);font-weight:1000;letter-spacing:.13em;text-transform:uppercase}.contract-table-front canvas{width:clamp(23px,5vw,36px)!important;height:clamp(23px,5vw,36px)!important}.contract-scene .contract-paper{z-index:7;left:50%;bottom:calc(14% + 10%);width:min(63vw,340px);padding:8px 14px;transform:translateX(-50%) rotate(-2deg);animation:cPaper .7s .4s both}.contract-scene .contract-shirt{z-index:7;right:5%;bottom:calc(14% + 2%);width:clamp(64px,17vw,105px);height:clamp(82px,23vw,130px);transform:rotate(7deg)}.contract-scene .contract-next{z-index:12;bottom:calc(2% + env(safe-area-inset-bottom));background:linear-gradient(100deg,var(--accent),var(--team));border:1px solid #ffffff66;box-shadow:0 5px 20px color-mix(in srgb,var(--team) 60%,transparent)}.contract-scene .contract-lights{z-index:0}.contract-scene .contract-confetti{z-index:9;opacity:.7}
@media(max-width:560px){.contract-sponsor-wall{inset:18% 0 30%;grid-template-columns:repeat(3,1fr);grid-template-rows:repeat(5,1fr);padding:8px 2%}.contract-sponsor-wall span{font-size:7px;gap:3px}.contract-sponsor-wall canvas{width:17px!important;height:17px!important}.contract-scene .contract-title{top:max(2%,env(safe-area-inset-top))}.contract-scene .contract-title small{font-size:8px;letter-spacing:.13em}.contract-scene .contract-title h2{font-size:clamp(20px,6vw,29px);margin:5px auto;padding:5px 14px}.contract-scene .contract-title p{font-size:10px;margin:3px auto;padding:3px 9px}.contract-scene .contract-stage{inset:20% 0 15%}.contract-back-crest{top:17%}.contract-table{bottom:14%;height:24%}.contract-table-front{height:28%;font-size:8px}.contract-scene .contract-paper{bottom:calc(14% + 9%);width:66vw;padding:6px 8px}.contract-scene .contract-paper b{font-size:9px}.contract-scene .contract-paper span{font-size:17px}.contract-scene .contract-paper small{font-size:7px}.contract-scene .contract-shirt{right:3%;bottom:calc(14% + 1%);width:19vw;height:25vw;min-width:57px;min-height:72px}.contract-scene .contract-next{min-width:190px}}
.offer-list{display:grid;gap:9px;max-height:48vh;overflow:auto;margin:12px 0}.offer-card{display:grid;grid-template-columns:1fr auto;align-items:center;gap:8px;padding:10px;border:1px solid #ffffff24;border-radius:14px;background:#ffffff0a}.offer-card>div{display:grid;grid-template-columns:36px 1fr;align-items:center;column-gap:8px}.offer-card>div canvas{grid-row:span 2}.offer-card small{color:var(--muted,#aab5cc);font-size:11px}.offer-card>strong{color:#37e899}.offer-card>button{grid-column:1/-1}.trust-meter{margin:12px 0;padding:11px;border-radius:12px;background:#ffffff0b}.trust-meter>div{display:flex;justify-content:space-between;align-items:center}.trust-meter b{color:#44e7a0;font-size:20px}.trust-meter>i{display:block;height:8px;margin:6px 0;border-radius:9px;background:#ffffff1c;overflow:hidden}.trust-meter>i>span{display:block;height:100%;border-radius:9px;background:linear-gradient(90deg,#f0ad3d,#39e599);transition:width .25s}.trust-meter small{font-size:11px;color:var(--muted,#aab5cc)}.deal-promise{display:flex;align-items:center;gap:7px}.deal-promise input{width:auto;min-width:18px;accent-color:#35d996}
.contract-table .contract-shirt{display:none!important}.contract-scene .contract-sponsor-wall span b{max-width:110px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
/* Klasemen nyaman dibaca di layar ponsel */
@media(max-width:700px){
  .league-chips{gap:9px;padding:7px 2px 12px}
  .league-chips button{flex-basis:178px;min-height:54px;font-size:13px;padding:10px 12px}
  .seg[style*="repeat(5,1fr)"]{grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:7px}
  .seg[style*="repeat(5,1fr)"] button{min-height:42px;font-size:12px;padding:8px 5px}
  .tblwrap{max-width:100%;overflow-x:auto;overscroll-behavior-x:contain;-webkit-overflow-scrolling:touch;scrollbar-width:thin;scrollbar-color:rgba(255,210,70,.65) rgba(255,255,255,.08)}
  .tbl{width:max-content;min-width:650px;table-layout:auto;font-size:13px}
  .tbl th,.tbl td{padding:10px 9px;white-space:nowrap}
  .tbl th.l,.tbl td.l{min-width:230px;max-width:270px}
  .tbl td.l>span{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  .tbl td.l .qbadge{display:inline-block;vertical-align:middle;font-size:10px}
  .table-scroll-note{display:block;margin:-2px 3px 6px;font-size:11px;color:var(--muted);font-weight:700}
}
.table-scroll-note{display:none}
@media(max-width:380px){
  .tbl{min-width:620px;font-size:12px}
  .tbl th.l,.tbl td.l{min-width:210px}
}
/* Pilihan liga dan tab kompetisi sejajar, tanpa saling menutupi */
@media(max-width:700px){
  .league-chips{display:flex!important;flex:0 0 68px;height:68px;min-height:68px;align-items:center;gap:8px;margin:0 0 8px;padding:4px 2px 6px;overflow-x:auto;overflow-y:hidden;overscroll-behavior-x:contain}
  .league-chips button{flex:0 0 150px;height:56px;min-height:56px;max-height:56px;white-space:normal;line-height:1.15;font-size:12px;padding:7px 9px}
  .seg[style*="repeat(5,1fr)"]{display:grid;flex:0 0 auto;width:100%;grid-template-columns:repeat(5,minmax(0,1fr))!important;gap:3px;margin:2px 0 8px;padding:3px}
  .seg[style*="repeat(5,1fr)"] button{min-width:0;min-height:40px;padding:6px 1px;font-size:clamp(8.5px,2.6vw,10px);line-height:1;white-space:nowrap;letter-spacing:-.2px}
  .league-chips,.seg[style*="repeat(5,1fr)"],.tblwrap{flex-shrink:0}
}
</style>
</head>
<body>
<div class="liquid-bg">
  <div class="orb o1"></div>
  <div class="orb o2"></div>
  <div class="orb o3"></div>
</div>
<div id="intro">
  <div class="intro-stage">
    <div id="introGoal" class="intro-goal"></div>
    <div class="intro-ball"></div>
  </div>
  <div class="intro-title">GOOOAL! CARTOON MANAGER 26/27</div>
  <button id="enterLobbyBtn" class="btn sm" style="margin-top:16px">Masuk ke Lobi →</button>
</div>
<div id="app"></div>
<div id="match"></div>
<div id="modal"></div>
<div id="toast"></div>

<script>
/* ===== Utilitas & Konstanta ===== */
const SAVE_KEY = 'cmf_2627_lux_save';
const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
const hashStr = s => { let h = 2166136261; for (let i = 0; i < s.length; i++) { h ^= s.charCodeAt(i); h = Math.imul(h, 16777619); } return h >>> 0; };
const RNG = seed => () => { seed |= 0; seed = seed + 0x6D2B79F5 | 0; let t = Math.imul(seed ^ seed >>> 15, 1 | seed); t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t; return ((t ^ t >>> 14) >>> 0) / 4294967296; };
const pick = (r, a) => a[Math.floor(r() * a.length)];
const money = n => n >= 1e6 ? '€' + (n / 1e6).toFixed(1).replace(/\.0$/, '') + 'M' : n >= 1e3 ? '€' + Math.round(n / 1e3) + 'K' : '€' + n;
const starsHTML = s => '★'.repeat(Math.floor(s)) + (s % 1 >= .5 ? '½' : '');

const KFM_CAREER_BOOT = @json($careerBoot ?? null);
const ALL_POS = ['GK','CB','LB','RB','DM','CM','AM','LW','RW','ST'];
const SQUAD = ['GK','GK','CB','CB','CB','CB','LB','LB','RB','RB','DM','DM','CM','CM','CM','AM','AM','LW','LW','RW','RW','ST','ST','ST'];
const POS_GROUP = p => p === 'GK' ? 'GK' : ['CB','LB','RB'].includes(p) ? 'DEF' : ['DM','CM','AM'].includes(p) ? 'MID' : 'FWD';
const SKINS = ['#ffdfc4','#f0c097','#d89b6c','#a66a44','#683e26'];
const HAIRS = ['#1b1614','#3d2618','#7c4a27','#d4a24c','#b83227','#e5e7eb'];
const PATTERNS = [['solid','Polos'],['stripes','Garis Vertikal'],['hoops','Garis Horizontal'],['halves','Belah Dua'],['sash','Selempang'],['checks','Kotak-kotak']];
const CRESTS = [['shield','Perisai'],['circle','Lingkaran'],['diamond','Wajik'],['hex','Segi Enam']];
const ICONS = [['none','Inisial Klub'],['star','Bintang'],['bolt','Petir'],['crown','Mahkota'],['ball','Bola'],['heart','Hati'],['moon','Bulan Sabit']];

const STYLES = {
  gegen: { n: 'Gegenpressing', d: 'Tekanan tinggi & transisi cepat.' },
  tiki:  { n: 'Tiki-Taka', d: 'Penguasaan bola & umpan pendek.' },
  caten: { n: 'Catenaccio', d: 'Pertahanan rapat & serangan balik.' },
  wing:  { n: 'Sayap Cepat', d: 'Eksploitasi sisi lapangan & umpan silang.' },
  bal:   { n: 'Seimbang', d: 'Fleksibel di semua fase permainan.' }
};

const FORMATIONS = {
  '433':  { n: '4-3-3',   s: [['GK',50,91],['LB',16,74],['CB',38,77],['CB',62,77],['RB',84,74],['DM',50,58],['CM',32,48],['CM',68,48],['LW',18,24],['ST',50,18],['RW',82,24]] },
  '4231': { n: '4-2-3-1', s: [['GK',50,91],['LB',16,74],['CB',38,77],['CB',62,77],['RB',84,74],['DM',36,59],['DM',64,59],['LW',18,36],['AM',50,35],['RW',82,36],['ST',50,17]] },
  '442':  { n: '4-4-2',   s: [['GK',50,91],['LB',16,74],['CB',38,77],['CB',62,77],['RB',84,74],['LW',16,47],['CM',38,50],['CM',62,50],['RW',84,47],['ST',38,20],['ST',62,20]] },
  '352':  { n: '3-5-2',   s: [['GK',50,91],['CB',26,77],['CB',50,79],['CB',74,77],['LB',12,50],['DM',38,58],['DM',62,58],['RB',88,50],['AM',50,38],['ST',38,20],['ST',62,20]] },
  '532':  { n: '5-3-2',   s: [['GK',50,91],['LB',12,68],['CB',30,78],['CB',50,80],['CB',70,78],['RB',88,68],['CM',30,49],['CM',50,52],['CM',70,49],['ST',38,21],['ST',62,21]] }
};

function roleFromCoords(x, y) {
  if (y >= 85) return 'GK';
  if (y >= 66) return x < 26 ? 'LB' : x > 74 ? 'RB' : 'CB';
  if (y >= 54) return x < 22 ? 'LB' : x > 78 ? 'RB' : 'DM';
  if (y >= 41) return x < 22 ? 'LW' : x > 78 ? 'RW' : 'CM';
  if (y >= 29) return x < 25 ? 'LW' : x > 75 ? 'RW' : 'AM';
  return x < 28 ? 'LW' : x > 72 ? 'RW' : 'ST';
}

/* ===== Database Liga & Klub Dunia 26/27 ===== */
const LEAGUES = [
  { id:'id1', name:'BRI Super League 1', country:'IDN', conf:'AS', strength:64, licensed:true, child:'id2',
    clubs:['Persib Bandung','Persija Jakarta','Persebaya Surabaya','Bali United','Borneo FC','PSM Makassar','Arema FC','Dewa United','Malut United','Madura United','PSIS Semarang','Persik Kediri','Barito Putera','PSS Sleman','Persita Tangerang','Semen Padang','PSBS Biak','Persis Solo'] },
  { id:'id2', name:'Pegadaian Liga 2', country:'IDN', conf:'AS', strength:52, licensed:false, level:2, parent:'id1',
    clubs:['PSIM Yogyakarta','Bekasi City','Persijap Jepara','Adhyaksa FC','Persela Lamongan','Deltras FC','Gresik United','Sriwijaya FC','PSMS Medan','Persiraja Banda Aceh','Bhayangkara FC','RANS Nusantara','Nusantara United','Persekat Tegal','Persiku Kudus','Persipa Pati'] },
  { id:'epl', name:'Premier League', country:'ENG', conf:'EU', strength:92, licensed:true,
    clubs:['Liverpool','Arsenal','Manchester City','Chelsea','Manchester United','Tottenham','Newcastle','Aston Villa','Brighton','West Ham','Bournemouth','Fulham','Brentford','Crystal Palace','Everton','Nottingham Forest','Wolves','Leicester City'] },
  { id:'laliga', name:'LaLiga EA Sports', country:'ESP', conf:'EU', strength:90, licensed:true,
    clubs:['Real Madrid','Barcelona','Atletico Madrid','Athletic Bilbao','Real Sociedad','Villarreal','Real Betis','Girona','Sevilla','Valencia','Celta Vigo','Osasuna','Getafe','Mallorca','Rayo Vallecano','Alaves'] },
  { id:'seriea', name:'Serie A Enilive', country:'ITA', conf:'EU', strength:88, licensed:true,
    clubs:['Inter Milan','Napoli','AC Milan','Juventus','Atalanta','Lazio','AS Roma','Fiorentina','Bologna','Torino','Udinese','Genoa','Monza','Cagliari','Parma','Como'] },
  { id:'bundes', name:'Bundesliga', country:'GER', conf:'EU', strength:87, licensed:true,
    clubs:['Bayern Munchen','Bayer Leverkusen','Borussia Dortmund','RB Leipzig','VfB Stuttgart','Eintracht Frankfurt','SC Freiburg','VfL Wolfsburg','Borussia Mgladbach','Werder Bremen','Mainz 05','Union Berlin','Augsburg','Hoffenheim'] },
  { id:'ligue1', name:'Ligue 1 McDonalds', country:'FRA', conf:'EU', strength:84, licensed:true,
    clubs:['Paris Saint-Germain','AS Monaco','Olympique Marseille','Lille OSC','OGC Nice','Olympique Lyon','RC Lens','Stade Rennais','Stade Brestois','RC Strasbourg','Toulouse FC','Montpellier'] },
  { id:'ered', name:'Eredivisie', country:'NED', conf:'EU', strength:78, licensed:true,
    clubs:['PSV Eindhoven','Ajax Amsterdam','Feyenoord','AZ Alkmaar','FC Twente','FC Utrecht','Go Ahead Eagles','Sparta Rotterdam','NEC Nijmegen','SC Heerenveen'] },
  { id:'liga_pt', name:'Liga Portugal', country:'POR', conf:'EU', strength:79, licensed:true,
    clubs:['Sporting CP','SL Benfica','FC Porto','SC Braga','Vitoria Guimaraes','Famalicao','Moreirense','Rio Ave','Estoril','Boavista'] },
  { id:'spl', name:'Saudi Pro League', country:'KSA', conf:'AS', strength:81, licensed:true,
    clubs:['Al-Hilal','Al-Nassr','Al-Ittihad','Al-Ahli','Al-Qadsiah','Al-Shabab','Al-Ettifaq','Al-Taawoun','Al-Fateh','Damac FC'] },
  { id:'j1', name:'J1 League', country:'JPN', conf:'AS', strength:74, licensed:true,
    clubs:['Vissel Kobe','Sanfrecce Hiroshima','Machida Zelvia','Gamba Osaka','Kashima Antlers','Urawa Red Diamonds','Kawasaki Frontale','Yokohama F. Marinos','FC Tokyo','Cerezo Osaka'] },
  { id:'kleague', name:'K League 1', country:'KOR', conf:'AS', strength:72, licensed:true,
    clubs:['Ulsan HD','Gangwon FC','Gimcheon Sangmu','FC Seoul','Pohang Steelers','Suwon FC','Jeju United','Jeonbuk Hyundai'] }
];

const REAL_ROSTERS = {
  'Persib Bandung': [['Kevin Ray Mendoza','GK'],['Teja Paku Alam','GK'],['Nick Kuipers','CB'],['Gustavo Franca','CB'],['Kakang Rudianto','CB'],['Achmad Jufriyanto','CB'],['Edo Febriansah','LB'],['Rezaldi Hehanussa','LB'],['Henhen Herdiana','RB'],['Robi Darwis','RB'],['Marc Klok','DM'],['Dedi Kusnandar','DM'],['Mateo Kocijan','CM'],['Adam Alis','CM'],['Rachmat Irianto','CM'],['Tyronne del Pino','AM'],['Beckham Putra','AM'],['Ciro Alves','LW'],['Ryan Kurnia','LW'],['Febri Hariyadi','RW'],['Ferdiansyah','RW'],['David da Silva','ST'],['Dimas Drajad','ST'],['Mailson Lima','ST']],
  'Persija Jakarta': [['Carlos Eduardo','GK'],['Andritany Ardhiyasa','GK'],['Ondrej Kudela','CB'],['Rizky Ridho','CB'],['Muhammad Ferarri','CB'],['Hansamu Yama','CB'],['Firza Andika','LB'],['Dony Tri Pamungkas','LB'],['Rio Fahmi','RB'],['Akbar Arjunsyah','RB'],['Maciej Gajos','CM'],['Ramon Bueno','DM'],['Hanif Sjahbandi','DM'],['Syahrian Abimanyu','CM'],['Resky Fandi','CM'],['Ryo Matsumura','AM'],['Rayhan Hannan','AM'],['Witan Sulaeman','LW'],['Riko Simanjuntak','RW'],['Yandi Sofyan','RW'],['Zahaby Gholy','LW'],['Gustavo Almeida','ST'],['Marko Simic','ST'],['Aji Kusuma','ST']],
  'Liverpool': [['Alisson Becker','GK'],['Caoimhin Kelleher','GK'],['Virgil van Dijk','CB'],['Ibrahima Konate','CB'],['Jarell Quansah','CB'],['Joe Gomez','CB'],['Andrew Robertson','LB'],['Kostas Tsimikas','LB'],['Trent Alexander-Arnold','RB'],['Conor Bradley','RB'],['Ryan Gravenberch','DM'],['Wataru Endo','DM'],['Alexis Mac Allister','CM'],['Curtis Jones','CM'],['Dominik Szoboszlai','AM'],['Harvey Elliott','AM'],['Luis Diaz','LW'],['Cody Gakpo','LW'],['Mohamed Salah','RW'],['Federico Chiesa','RW'],['Diogo Jota','ST'],['Darwin Nunez','ST']],
  'Real Madrid': [['Thibaut Courtois','GK'],['Andriy Lunin','GK'],['Antonio Rudiger','CB'],['Eder Militao','CB'],['David Alaba','CB'],['Raul Asencio','CB'],['Ferland Mendy','LB'],['Fran Garcia','LB'],['Dani Carvajal','RB'],['Lucas Vazquez','RB'],['Aurelien Tchouameni','DM'],['Eduardo Camavinga','DM'],['Federico Valverde','CM'],['Jude Bellingham','AM'],['Luka Modric','CM'],['Arda Guler','AM'],['Vinicius Junior','LW'],['Rodrygo','RW'],['Brahim Diaz','RW'],['Kylian Mbappe','ST'],['Endrick','ST']],
  'Manchester City': [['Ederson','GK'],['Stefan Ortega','GK'],['Ruben Dias','CB'],['Josko Gvardiol','CB'],['John Stones','CB'],['Manuel Akanji','CB'],['Nathan Ake','LB'],['Rico Lewis','RB'],['Kyle Walker','RB'],['Rodri','DM'],['Mateo Kovacic','DM'],['Kevin De Bruyne','AM'],['Bernardo Silva','CM'],['Phil Foden','AM'],['Matheus Nunes','CM'],['Jeremy Doku','LW'],['Jack Grealish','LW'],['Savinho','RW'],['Oscar Bobb','RW'],['Erling Haaland','ST'],['Omar Marmoush','ST']],
  'Barcelona': [['Marc-Andre ter Stegen','GK'],['Inaki Pena','GK'],['Pau Cubarsi','CB'],['Ronald Araujo','CB'],['Inigo Martinez','CB'],['Eric Garcia','CB'],['Alejandro Balde','LB'],['Gerard Martin','LB'],['Jules Kounde','RB'],['Hector Fort','RB'],['Marc Casado','DM'],['Frenkie de Jong','CM'],['Pedri','CM'],['Gavi','CM'],['Dani Olmo','AM'],['Fermin Lopez','AM'],['Raphinha','LW'],['Ansu Fati','LW'],['Lamine Yamal','RW'],['Ferran Torres','RW'],['Robert Lewandowski','ST'],['Pau Victor','ST']]
};


/* ===== Data Transfer & Kekuatan 2026/27 ===== */
const CLUB_BONUS = {'Persija Jakarta':7,'Persib Bandung':4,'Manchester City':8,'Real Madrid':9,'Barcelona':8,'Bayern Munchen':9,'Paris Saint-Germain':8,'Arsenal':9,'Liverpool':8,'Inter Milan':8,'Chelsea':6,'Napoli':5,'AC Milan':4,'Juventus':4,'Atletico Madrid':5,'Bayer Leverkusen':5,'Tottenham':4,'Manchester United':3,'Newcastle':3,'Borussia Dortmund':3,'Al-Hilal':5,'Al-Nassr':4,'Sporting CP':4,'SL Benfica':3,'FC Porto':3,'Leicester City':-6,'Wolves':-4,'Persebaya Surabaya':2,'Borneo FC':2,'Bali United':1};
Object.assign(REAL_ROSTERS, {
 'Arsenal':[['David Raya','GK'],['Illan Meslier','GK'],['William Saliba','CB'],['Gabriel Magalhaes','CB'],['Jurrien Timber','RB'],['Ben White','RB'],['Riccardo Calafiori','LB'],['Declan Rice','DM'],['Martin Zubimendi','DM'],['Martin Odegaard','AM'],['Eberechi Eze','AM'],['Bukayo Saka','RW'],['Noni Madueke','RW'],['Gabriel Martinelli','LW'],['Viktor Gyokeres','ST'],['Kai Havertz','ST']],
 'Chelsea':[['Robert Sanchez','GK'],['Levi Colwill','CB'],['Wesley Fofana','CB'],['Reece James','RB'],['Marc Cucurella','LB'],['Moises Caicedo','DM'],['Cole Palmer','AM'],['Pedro Neto','RW'],['Estevao','RW'],['Jamie Gittens','LW'],['Joao Pedro','ST'],['Liam Delap','ST']],
 'Bayern Munchen':[['Manuel Neuer','GK'],['Dayot Upamecano','CB'],['Jonathan Tah','CB'],['Alphonso Davies','LB'],['Konrad Laimer','RB'],['Joshua Kimmich','DM'],['Aleksandar Pavlovic','CM'],['Jamal Musiala','AM'],['Michael Olise','RW'],['Serge Gnabry','LW'],['Harry Kane','ST']],
 'Paris Saint-Germain':[['Lucas Chevalier','GK'],['Marquinhos','CB'],['Willian Pacho','CB'],['Achraf Hakimi','RB'],['Nuno Mendes','LB'],['Vitinha','CM'],['Joao Neves','CM'],['Fabian Ruiz','CM'],['Warren Zaire-Emery','CM'],['Desire Doue','RW'],['Khvicha Kvaratskhelia','LW'],['Ousmane Dembele','ST']],
 'Inter Milan':[['Yann Sommer','GK'],['Alessandro Bastoni','CB'],['Francesco Acerbi','CB'],['Benjamin Pavard','CB'],['Federico Dimarco','LB'],['Denzel Dumfries','RB'],['Nicolo Barella','CM'],['Hakan Calhanoglu','DM'],['Henrikh Mkhitaryan','CM'],['Lautaro Martinez','ST'],['Marcus Thuram','ST']],
 'Manchester United':[['Senne Lammens','GK'],['Lisandro Martinez','CB'],['Leny Yoro','CB'],['Matthijs de Ligt','CB'],['Luke Shaw','LB'],['Diogo Dalot','RB'],['Casemiro','DM'],['Kobbie Mainoo','CM'],['Bruno Fernandes','AM'],['Matheus Cunha','AM'],['Bryan Mbeumo','RW'],['Benjamin Sesko','ST']],
 'Tottenham':[['Guglielmo Vicario','GK'],['Cristian Romero','CB'],['Micky van de Ven','CB'],['Pedro Porro','RB'],['Destiny Udogie','LB'],['Joao Palhinha','DM'],['James Maddison','AM'],['Xavi Simons','AM'],['Mohammed Kudus','RW'],['Dominic Solanke','ST'],['Richarlison','ST']]
});
/* [nama, posisi, klub tujuan (null = keluar dari liga game)] — musim panas 2026 + transfer 2025 yang masih berlaku */
const TRANSFERS_2627 = [
 ['Morgan Rogers','AM','Chelsea'],['Enzo Fernandez','CM','Manchester City'],['Elliot Anderson','CM','Manchester City'],['Sandro Tonali','CM','Tottenham'],
 ['Bradley Barcola','LW','Liverpool'],['Anthony Gordon','LW','Barcelona'],['Bruno Guimaraes','CM','Arsenal'],['Christos Tzolis','LW','Arsenal'],['Piero Hincapie','LB','Arsenal'],['Illan Meslier','GK','Arsenal'],
 ['Facundo Medina','CB','Bayer Leverkusen'],['Marc-Andre ter Stegen','GK','Ajax Amsterdam'],['Robert Lewandowski','ST',null],
 ['Florian Wirtz','AM','Liverpool'],['Alexander Isak','ST','Liverpool'],['Hugo Ekitike','ST','Liverpool'],['Milos Kerkez','LB','Liverpool'],['Jeremie Frimpong','RB','Liverpool'],
 ['Trent Alexander-Arnold','RB','Real Madrid'],['Dean Huijsen','CB','Real Madrid'],['Alvaro Carreras','LB','Real Madrid'],['Franco Mastantuono','RW','Real Madrid'],
 ['Luis Diaz','LW','Bayern Munchen'],['Darwin Nunez','ST','Al-Hilal'],['Diogo Jota','ST',null],['Kevin De Bruyne','AM','Napoli'],['Luka Modric','CM','AC Milan'],
 ['Gianluigi Donnarumma','GK','Manchester City'],['Tijjani Reijnders','CM','Manchester City'],['Rayan Cherki','AM','Manchester City'],['Rayan Ait-Nouri','LB','Manchester City'],
 ['Ederson','GK',null],['Kyle Walker','RB',null],['Joan Garcia','GK','Barcelona'],['Marcus Rashford','LW','Barcelona'],
 ['Marselino Ferdinan','CM','Persija Jakarta'],['Pratama Arhan','LB','Persija Jakarta'],['Hanif Sjahbandi','CM','Arema FC'],['Gustavo Franca','CB','Arema FC'],['Amar Brkic','LB','Borneo FC'],['Daniel Mikolajewski','ST','Borneo FC']
];
TRANSFERS_2627.forEach(([nm, pos, to]) => {
  Object.values(REAL_ROSTERS).forEach(a => { const i = a.findIndex(x => x[0] === nm); if (i >= 0) a.splice(i, 1); });
  if (to) (REAL_ROSTERS[to] = REAL_ROSTERS[to] || []).push([nm, pos]);
});
/* ===== Skuad resmi 2026/27 (sumber: UEFA.com & beIN SPORTS, per Des 2026) — [nama, posisi, OVR game, usia] ===== */
['Rodri','Bernardo Silva','Ibrahima Konate','Marc Cucurella','Denzel Dumfries'].forEach(nm => Object.values(REAL_ROSTERS).forEach(a => { const i = a.findIndex(x => x[0] === nm); if (i >= 0) a.splice(i, 1); }));
(REAL_ROSTERS['Paris Saint-Germain'] = REAL_ROSTERS['Paris Saint-Germain'] || []).push(['Ferran Torres', 'ST']);
REAL_ROSTERS['Arsenal'] = [['David Raya','GK',86,31],['Kepa Arrizabalaga','GK',78,32],['Illan Meslier','GK',76,26],['William Saliba','CB',88,25],['Cristhian Mosquera','CB',79,22],['Ben White','RB',82,29],['Piero Hincapié','LB',82,24],['Gabriel','CB',87,28],['Jurriën Timber','RB',84,25],['Ezri Konsa','CB',82,29],['Riccardo Calafiori','LB',84,24],['Martin Ødegaard','AM',87,27],['Eberechi Eze','AM',84,28],['Noni Madueke','RW',82,24],['Mikel Merino','CM',83,30],['Kai Havertz','AM',83,27],['Martín Zubimendi','DM',85,27],['Bruno Guimarães','CM',85,29],['Declan Rice','DM',88,27],['Myles Lewis-Skelly','CM',76,20],['Ethan Nwaneri','AM',76,19],['Max Dowman','AM',70,16],['Bukayo Saka','RW',88,25],['Viktor Gyökeres','ST',86,28],['Christos Tzolis','LW',77,24]];
REAL_ROSTERS['Barcelona'] = [['Joan García','GK',83,25],['Wojciech Szczęsny','GK',78,36],['Dominik Livaković','GK',77,31],['João Cancelo','RB',82,32],['Alejandro Balde','LB',82,23],['Pau Cubarsí','CB',86,19],['Xavi Espart','CB',66,19],['Andreas Christensen','CB',80,30],['Gerard Martín','LB',76,24],['Jules Koundé','RB',86,28],['Eric García','CB',77,25],['Brian Fariñas','CM',66,20],['Gavi','CM',82,22],['Pedri','CM',88,24],['Rodri','DM',88,30],['Frenkie de Jong','CM',85,29],['Marc Bernal','DM',76,19],['Fermín López','AM',83,23],['Gabriel Jesus','ST',80,29],['Lamine Yamal','RW',90,19],['Raphinha','LW',88,29],['Karim Adeyemi','LW',81,24],['Anthony Gordon','LW',84,25],['Dani Olmo','AM',84,28],['Jesse Bisiwu','ST',62,18],['Hamza Abdelkarim','LW',62,18]];
REAL_ROSTERS['Real Madrid'] = [['Thibaut Courtois','GK',89,34],['Andriy Lunin','GK',80,27],['Raúl Asencio','CB',78,23],['Éder Militão','CB',84,28],['Dean Huijsen','CB',82,21],['Trent Alexander-Arnold','RB',86,27],['Ibrahima Konaté','CB',85,27],['Marc Cucurella','LB',84,28],['Álvaro Carreras','LB',80,23],['Antonio Rüdiger','CB',85,33],['Denzel Dumfries','RB',83,30],['Ousmane Diomande','CB',78,22],['Jude Bellingham','AM',89,23],['Eduardo Camavinga','DM',85,24],['Federico Valverde','CM',88,28],['Aurélien Tchouaméni','DM',85,26],['Arda Güler','AM',83,21],['Thiago Pitarch','CM',66,18],['Bernardo Silva','AM',86,32],['Vinícius Jr.','LW',89,26],['Endrick','ST',80,20],['Kylian Mbappé','ST',91,27],['Rodrygo','RW',83,25],['Carlos Espí','ST',70,20],['Brahim Díaz','RW',82,27]];
/* OVR & usia pemain bintang [ovr, usia] */
const REAL_OVR = {'Kylian Mbappe':[91,27],'Erling Haaland':[91,26],'Lamine Yamal':[90,19],'Ousmane Dembele':[90,29],'Harry Kane':[90,32],'Jude Bellingham':[89,23],'Vinicius Junior':[89,26],'Rodri':[88,30],'Mohamed Salah':[88,34],'Raphinha':[88,29],'Pedri':[88,23],'Jamal Musiala':[89,23],'Florian Wirtz':[87,23],'Bukayo Saka':[88,25],'Declan Rice':[88,27],'Martin Odegaard':[87,27],'William Saliba':[88,25],'Gabriel Magalhaes':[87,28],'Virgil van Dijk':[87,35],'Thibaut Courtois':[89,34],'Alisson Becker':[87,33],'Gianluigi Donnarumma':[88,27],'Lautaro Martinez':[88,28],'Nicolo Barella':[86,29],'Alessandro Bastoni':[87,27],'Pau Cubarsi':[86,19],'Michael Olise':[87,24],'Joshua Kimmich':[87,31],'Cole Palmer':[87,24],'Moises Caicedo':[86,25],'Vitinha':[87,26],'Joao Neves':[85,21],'Achraf Hakimi':[87,27],'Marquinhos':[86,32],'Khvicha Kvaratskhelia':[86,25],'Desire Doue':[84,21],'Viktor Gyokeres':[86,28],'Alexander Isak':[87,27],'Hugo Ekitike':[84,24],'Morgan Rogers':[85,24],'Enzo Fernandez':[86,25],'Elliot Anderson':[83,23],'Sandro Tonali':[85,26],'Bradley Barcola':[85,24],'Anthony Gordon':[84,25],'Bruno Guimaraes':[85,28],'Piero Hincapie':[82,24],'Christos Tzolis':[77,24],'Illan Meslier':[75,26],'Jeremie Frimpong':[83,25],'Milos Kerkez':[79,22],'Franco Mastantuono':[80,18],'Dean Huijsen':[82,20],'Trent Alexander-Arnold':[86,27],'Bruno Fernandes':[87,31],'Matheus Cunha':[84,27],'Bryan Mbeumo':[84,26],'Benjamin Sesko':[82,23],'Phil Foden':[86,26],'Rayan Cherki':[83,22],'Tijjani Reijnders':[84,27],'Rayan Ait-Nouri':[82,25],'Kevin De Bruyne':[86,35],'Luka Modric':[82,40],'Marcus Rashford':[82,28],'Manuel Neuer':[82,40],'Martin Zubimendi':[85,27],'Eberechi Eze':[84,28],'Luis Diaz':[86,29],'Jonathan Tah':[83,30],'Hakan Calhanoglu':[85,32],'Federico Dimarco':[85,28],'Marcus Thuram':[85,28],'Mohammed Kudus':[83,25],'James Maddison':[83,29],'Xavi Simons':[83,23],'Cristian Romero':[85,28],'Robert Sanchez':[77,28],'Joan Garcia':[80,25],'Ronald Araujo':[84,27],'Jules Kounde':[85,27],'Frenkie de Jong':[85,29],'Alphonso Davies':[84,25],'Eduardo Camavinga':[85,24],'Federico Valverde':[88,28],'Aurelien Tchouameni':[85,26],'Endrick':[80,20],'Josko Gvardiol':[86,24],'Ruben Dias':[87,29],'Bernardo Silva':[86,31],'Jeremy Doku':[83,24],'Omar Marmoush':[85,27],'Dominik Szoboszlai':[86,25],'Alexis Mac Allister':[86,27],'Ryan Gravenberch':[86,24],'Ibrahima Konate':[85,27],'Cody Gakpo':[84,27],'Andrew Robertson':[83,32]};
function applyRealOvr(p, ov, ag) {
  const v = ov ? [ov, ag || p.age] : REAL_OVR[p.name]; if (!v) return;
  const d = v[0] - p.ovr; p.ovr = v[0]; p.age = v[1]; p.pot = Math.min(95, v[0] + (v[1] <= 22 ? 5 : v[1] <= 26 ? 2 : 0));
  ['pace', 'shoot', 'pass', 'def', 'phys'].forEach(k => p[k] = clamp(p[k] + d, 35, 98));
  p.val = Math.max(5e4, Math.round(Math.pow(p.ovr / 100, 7.2) * 150e6 * (p.age <= 21 ? 1.35 : p.age <= 27 ? 1.1 : p.age <= 30 ? .8 : p.age <= 33 ? .45 : .2) / 1e4) * 1e4);
  p.wage = Math.max(500, Math.round(p.val * 0.0012 / 10) * 10);
}
/* Pelatih klub 2026/27 [nama, gaya, formasi, ovr] */
const COACH_REAL = {'Arsenal':['Mikel Arteta','bal','433',90],'Chelsea':['Xabi Alonso','tiki','433',87],'Liverpool':['Andoni Iraola','gegen','433',84],'Manchester City':['Enzo Maresca','tiki','4231',86],'Manchester United':['Michael Carrick','bal','4231',76],'Tottenham':['Roberto De Zerbi','tiki','433',83],'Bournemouth':['Marco Rose','gegen','4231',80],'Crystal Palace':['Pierre Sage','bal','433',77],'Fulham':['Alvaro Arbeloa','bal','442',72],'Newcastle':['Matthias Jaissle','gegen','433',78],'Brighton':['Fabian Hurzeler','tiki','433',80],'Barcelona':['Hansi Flick','gegen','433',90],'Bayern Munchen':['Vincent Kompany','gegen','433',88],'Paris Saint-Germain':['Luis Enrique','tiki','433',92],'Inter Milan':['Cristian Chivu','bal','352',82],'Atletico Madrid':['Diego Simeone','caten','442',88],'Napoli':['Antonio Conte','caten','352',88],'Juventus':['Luciano Spalletti','bal','433',86],'AC Milan':['Massimiliano Allegri','caten','352',86],'Persib Bandung':['Bojan Hodak','bal','433',70],'Persija Jakarta':['Mauricio Souza','bal','433',68]};
/* Bursa pelatih (bisa direkrut di tab Transfer) */
const REAL_COACHES = [['Pep Guardiola','tiki','433',95],['Jurgen Klopp','gegen','433',93],['Carlo Ancelotti','bal','433',91],['Arne Slot','gegen','433',86],['Ruben Amorim','wing','352',82],['Eddie Howe','gegen','433',84],['Oliver Glasner','bal','352',83],['Jose Mourinho','caten','442',85],['Mauricio Pochettino','gegen','433',84],['Thomas Tuchel','bal','433',86],['Julian Nagelsmann','gegen','433',86],['Simone Inzaghi','bal','352',87],['Zinedine Zidane','bal','433',87],['Xavi Hernandez','tiki','433',80],['Ange Postecoglou','wing','433',78],['Shin Tae-yong','bal','433',72]];

/* ===== Pembaruan Transfer Musim Panas 2026 (sumber: ESPN, Sky Sports, Squawka, Bundesliga.com, Ligue1.com, LaLiga, DAZN, Antara; per 4 Des 2026) ===== */
Object.assign(REAL_OVR, {'Yan Diomande':[84,19],'Goncalo Ramos':[82,25],'Maghnes Akliouche':[84,24],'Mika Godts':[79,21],'Ferran Torres':[82,26],'Ismael Saibari':[80,25],'Rasmus Hojlund':[78,23],'Rodrigo Mora':[80,19],'Santiago Castro':[80,22],'Ayyoub Bouaddi':[81,19],'Iliman Ndiaye':[81,26],'Jeremy Jacquet':[79,20],'Matthis Abline':[78,23],'Karim Adeyemi':[80,24],'Kang-in Lee':[80,25],'Cristian Romero':[86,28],'Diego Moreira':[79,21],'Mario Gila':[80,25],'Randal Kolo Muani':[81,27],'Kerim Alajbegovic':[79,20],'Donyell Malen':[81,27],'Curtis Jones':[80,25],'Johan Manzambi':[79,21],'Ibrahim Mbaye':[78,18],'Nicolas Jackson':[81,25],'Liam Delap':[79,23],'Maxence Lacroix':[82,26],'Marco Palestra':[80,21],'Alex Grimaldo':[84,31],'Morten Hjulmand':[82,27],'Konstantinos Karetsas':[77,19],'Giannis Konstantelias':[79,22],'Maxime Esteve':[79,24],'Bazoumana Toure':[78,21],'Luka Vuskovic':[80,19],'Lucca Brughmans':[78,20]});
const TRANSFERS_DES26 = [
 ['Nicolas Jackson','ST','Aston Villa'],['Johan Manzambi','CM','Aston Villa'],['Ibrahim Mbaye','RW','Aston Villa'],['Taylor Harwood-Bellis','CB','Aston Villa'],['Joao Gomes','DM','Aston Villa'],['Zion Suzuki','GK','Aston Villa'],['Matteo Ruggeri','LB','Aston Villa'],['Leon Goretzka','CM','Aston Villa'],['Alejandro Garnacho','LW','Aston Villa'],
 ['Youri Tielemans','CM','Manchester United'],['Andrey Santos','CM','Manchester United'],['Carlos Baleba','DM','Manchester United'],['Karl Darlow','GK','Manchester United'],['Rasmus Hojlund','ST','Napoli'],['Andre Onana','GK',null],
 ['Maxence Lacroix','CB','Chelsea'],['Marco Palestra','RB','Chelsea'],['Trevoh Chalobah','CB','Como'],
 ['Liam Delap','ST','Nottingham Forest'],['Xaver Schlager','DM','Nottingham Forest'],['Ousmane Diomande','CB','Nottingham Forest'],
 ['Tyrique George','LW','Everton'],['Hayden Hackney','CM','Everton'],['Merlin Rohl','CM','Everton'],['Jack Grealish','LW','Everton'],['Dwight McNeil','LW','Crystal Palace'],['Iliman Ndiaye','RW','Manchester City'],
 ['Ayyoub Bouaddi','DM','Manchester City'],['Geronimo Rulli','GK','Manchester City'],['Jeremy Monga','LW','Manchester City'],
 ['Jeremy Jacquet','CB','Liverpool'],['Victor Munoz','RW','Liverpool'],['Ronald Araujo','CB','Liverpool'],['Lucca Brughmans','ST','Liverpool'],['Mohamed Salah','RW',null],['Andrew Robertson','LB','Tottenham'],['Curtis Jones','CM','Inter Milan'],
 ['Mateus Fernandes','CM','Tottenham'],['Jan Paul van Hecke','CB','Tottenham'],['Martin Dubravka','GK','Tottenham'],['Marcos Senesi','CB','Tottenham'],['Cristian Romero','CB','Atletico Madrid'],['Djed Spence','RB','Inter Milan'],['Kevin Danso','CB','Sunderland'],
 ['Luka Vuskovic','CB','Brighton'],['Pascal Struijk','CB','Brighton'],
 ['Bazoumana Toure','RW','Newcastle'],['Lukas Hornicek','GK','Newcastle'],['Amar Dedic','RB','Newcastle'],['Sean Steur','CM','Newcastle'],
 ['Harry Wilson','RW','Leeds United'],['James Trafford','GK','Leeds United'],['Tarik Muharemovic','CB','Leeds United'],
 ['Oscar Mingueza','RB','Crystal Palace'],['Takehiro Tomiyasu','RB','Crystal Palace'],['Ben Chilwell','LB','Crystal Palace'],
 ['Malick Fofana','LW','Sunderland'],['Thomas Meunier','RB','Sunderland'],['Alex Jimenez','RB','Bournemouth'],['Jakub Kiwior','CB',null],['Leandro Trossard','LW',null],
 ['Goncalo Ramos','ST','AC Milan'],['Diego Moreira','RW','AC Milan'],['Mario Gila','CB','AC Milan'],['Rafael Leao','LW',null],
 ['Randal Kolo Muani','ST','Juventus'],['Kerim Alajbegovic','RW','Juventus'],['Jhon Lucumi','CB','Juventus'],['Jeff Ekhator','ST','Juventus'],['Lois Openda','ST','Olympique Lyon'],
 ['Santiago Castro','ST','AS Roma'],['Donyell Malen','RW','AS Roma'],['Rodrigo Mora','RW','AS Roma'],['Konstantinos Koulierakis','CB','AS Roma'],
 ['Alisson Santos','LW','Napoli'],['Aleksandar Stankovic','CM','Inter Milan'],['Ivan Provedel','GK','Inter Milan'],['John Stones','CB','Inter Milan'],['Yann Sommer','GK',null],
 ['Beto','ST','Fiorentina'],['Arthur Atta','CM','Fiorentina'],['Mateo Pellegrino','ST','Fiorentina'],
 ['Yan Diomande','LW','Real Madrid'],['Karim Adeyemi','LW','Barcelona'],['Ansu Fati','LW','AS Monaco'],
 ['Kang-in Lee','RW','Atletico Madrid'],['Morten Hjulmand','DM','Atletico Madrid'],['Alex Grimaldo','LB','Atletico Madrid'],['Antoine Griezmann','ST',null],
 ['Ismael Saibari','CM','Bayern Munchen'],['Nathaniel Brown','LB','Bayern Munchen'],['Miguel Gutierrez','LB','Bayer Leverkusen'],
 ['Konstantinos Karetsas','AM','Borussia Dortmund'],['Giannis Konstantelias','AM','Borussia Dortmund'],['Ethan Nwaneri','AM','Borussia Dortmund'],
 ['Maxime Esteve','CB','RB Leipzig'],['Neil El Aynaoui','CM','RB Leipzig'],['Raphael Onyedika','DM','Eintracht Frankfurt'],['Noel Aseko','CM','Eintracht Frankfurt'],
 ['Maghnes Akliouche','AM','Paris Saint-Germain'],['Mika Godts','RW','Paris Saint-Germain'],['Lucas Digne','LB','Paris Saint-Germain'],
 ['Matthis Abline','ST','AS Monaco'],['Sadibou Sane','CB','AS Monaco'],['Mads Bidstrup','CM','Olympique Lyon'],['Julien Duranville','LW','Olympique Lyon'],
 ['Mariano Peralta','ST','Persib Bandung'],['Sandy Walsh','RB','Persib Bandung'],['Ragnar Oratmangoen','LW','Persib Bandung'],['Danijel Loncar','CB','Persib Bandung'],
 ['Nadeo Argawinata','GK','Persija Jakarta'],['Kwon Chang-hoon','CM','Persija Jakarta'],['Ryo Matsumura','AM',null],
 ['Ramadhan Sananta','ST','Persebaya Surabaya'],['Alex Martins','ST','Persebaya Surabaya'],['Dimas Drajad','ST','PSS Sleman']
];
(function () {
  const nrm = s => String(s).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z]/g, '');
  // Perbaikan: Real Madrid mendatangkan Yan Diomande (sayap), bukan Ousmane Diomande (bek) yang ke Nottingham Forest
  const rmRoster = REAL_ROSTERS['Real Madrid']; if (rmRoster) { const i = rmRoster.findIndex(x => nrm(x[0]) === 'ousmanediomande'); if (i >= 0) rmRoster.splice(i, 1); }
  TRANSFERS_DES26.forEach(([nm, pos, to]) => {
    Object.values(REAL_ROSTERS).forEach(a => { for (let i = a.length - 1; i >= 0; i--) if (nrm(a[i][0]) === nrm(nm)) a.splice(i, 1); });
    if (to) { const dst = (REAL_ROSTERS[to] = REAL_ROSTERS[to] || []); dst.push([nm, pos]); }
  });
  Object.assign(COACH_REAL, { 'Real Madrid': ['José Mourinho', 'caten', '442', 88], 'Napoli': ['Massimiliano Allegri', 'caten', '352', 86], 'AC Milan': ['Ruben Amorim', 'wing', '352', 82], 'AS Monaco': ['Filipe Luis', 'bal', '433', 74] });
  Object.assign(CLUB_BONUS, { 'AS Roma': 4, 'Aston Villa': 3, 'AS Monaco': 2, 'Olympique Lyon': 2 });
})();

/* ===== Liga 1 / BRI Super League 2026/27 (sumber: ANTARA "Daftar lengkap transfer awal musim", bursa ditutup 23 Sep 2026) ===== */
(function () {
  const L1 = LEAGUES.find(l => l.id === 'id1'), L2 = LEAGUES.find(l => l.id === 'id2');
  L1.clubs = ['Persib Bandung','Persija Jakarta','Persebaya Surabaya','Bali United','Borneo FC','PSM Makassar','Arema FC','Dewa United','Madura United','Persik Kediri','PSS Sleman','Persita Tangerang','PSIM Yogyakarta','Bhayangkara FC','Persijap Jepara','Garudayaksa FC','Java United FC','Isenmulang Kalteng FC'];
  L2.clubs = ['Malut United','PSIS Semarang','Barito Putera','Semen Padang','PSBS Biak','Persis Solo','Bekasi City','Adhyaksa FC','Persela Lamongan','Deltras FC','Gresik United','Sriwijaya FC','PSMS Medan','Persiraja Banda Aceh','RANS Nusantara','Persiku Kudus'];
  const nrm = s => String(s).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z]/g, '');
  const drop = (club, names) => { const a = REAL_ROSTERS[club]; if (!a) return; names.forEach(n => { for (let i = a.length - 1; i >= 0; i--) if (nrm(a[i][0]) === nrm(n)) a.splice(i, 1); }); };
  // Persib Bandung: keluar & masuk
  drop('Persib Bandung', ['Gustavo Franca','Nick Kuipers','Achmad Jufriyanto','Rezaldi Hehanussa','Henhen Herdiana','Robi Darwis','Tyronne del Pino','Dimas Drajad','Ferdiansyah','David da Silva','Mailson Lima','Ciro Alves','Mateo Kocijan','Kevin Ray Mendoza']);
  REAL_ROSTERS['Persib Bandung'].push(['Fitrah Maulana','GK'],['Gabriel Mutombo','CB'],['Danijel Loncar','CB'],['Dion Markx','CB'],['Sandy Walsh','RB'],['Gakuto Notsuda','CM'],['Luka Menalo','LW'],['Ragnar Oratmangoen','LW'],['Mariano Peralta','ST'],['Balsa Sekulic','ST']);
  // Persija Jakarta: keluar & masuk
  drop('Persija Jakarta', ['Carlos Eduardo','Hansamu Yama','Hanif Sjahbandi','Akbar Arjunsyah','Riko Simanjuntak','Ryo Matsumura','Gustavo Almeida','Zahaby Gholy','Yandi Sofyan','Ramon Bueno']);
  REAL_ROSTERS['Persija Jakarta'].push(['Aqil Savik','GK'],['Nadeo Argawinata','GK'],['Denis Kolinger','CB'],['Radovan Pankov','CB'],['Kyohei Yoshino','CB'],['Pratama Arhan','LB'],['Stjepan Loncar','DM'],['Ivan Mamut','AM'],['Marselino Ferdinan','AM'],['Victor Dethan','LW'],['Kerim Memija','RW'],['Alexander Jeremejeff','ST']);
  // Klub lain: nama pemain nyata dari daftar pemain masuk (posisi '?' diisi otomatis)
  const R = {
   'Madura United':['B. Scheunemann','A. Idrus','D. Mitkov','M. Yagalo','Jaja','D. Santacruz','Bima Koto','Rifqi Ray','A. Saputro','A. Devangga','D. Sapari','G. Freitas','Kemaluddin','F. Ramzy','Balotelli','F. Hanif','F. Al Radlin'],
   'Isenmulang Kalteng FC':['M. Manneh','S. Mendonça','Douglas Cruz','Rafael Ribeiro','Ramadhan','K. Nishioka','M. Ridwan','F. Ramadhan','A. Fernández','Vinícius Baiano','Léo Lelis','G. Al Maruf','Lucas Frigeri','A. Arido','I. Feri','R. Muhammad'],
   'Java United FC':['F. Sudin','A. Oropa','J. Machado','Jorge Meurer','Vander','M. Saputra','K. Hirose','Kaio Nunes','Y. Roni','C. Gomis','M. Firly','Cleyton','S. Ramadhani','Gustavo Almeida','C. Margono','A. Kurung','A. Bernadus','R. Lastori','A. Wadil','R. Salmon','R. Ardiansyah'],
   'Garudayaksa FC':['A. Nico','D. Holec','W. Prasetyo','D. Fasya','M. Sihran','T. Numberi','S. Bagaskara','N. Yakubu','P. Ricardo','S. David','J. Jean','A. Setiawan','A. Kaka','A. Busnić','C. Armiento','Ryo Matsumura','F. Stamenkovic','B. Rubio','A. Milanesta','H. Hehanussa'],
   'Dewa United':['Jean Mangabeira','R. Wahyudi','Denilson Junior','M. Ko','Carlos Iury','M. Riyandi','S. Sanggasi','Pedro','A. Buffon','S. Yudha','R. Rezqi','F. Iqbal','F. Saviola','L. Widiyanto','N. Ardanan','J. Gumelar','F. Pratama','S. Rasya'],
   'PSIM Yogyakarta':['A. Fadilah','O. Rudzan','A. Agung','A. Purzycki','M. Loría','M. Caballero','A. Dalmau','A. Daib','K. Botan','D. Diaz'],
   'Bhayangkara FC':['M. Ocampo','Allano','G. Brown','Yano Putra','M. Vera','K. Sibille','Fahri','M. Ristovski','A. Søjberg','J. Brenes','Luke Keet','M. Andhika','D. Wibowo','R. Nugraha','G. Akbar','A. Satria','T. Agung','M. Ragil'],
   'Borneo FC':['H. Samir','A. Figo','Daniel Mikolajewski','Rubio','Rei Okada','K. N\'Goma','I. Mendoca','M. Darmawan','R. Handika','Christian','Gabriel Oliveira','Arthur','Patrick','Amar Brkic','M. Ridho','R. Varanda','N. Blom','Kadu','R. Marasabessy','M. Diarra','A. Warman','Sousa','Reva Adi'],
   'Bali United':['T. Geypens','T. Lam','R. Balk','M. Dugandzic','Queven','J. van der Sande','Jay Herdman','Agung Dwi','Y. Roni','Nathan Ari','A. Krisna','D. Rinaldi'],
   'Arema FC':['L. Guntara','G. Pandeynuwu','Hanif Sjahbandi','Hansamu Yama','Robi Darwis','Gustavo Henrique','E. Setyo','S. Trisna','D. Landis','Careca','S. Otusanya','MV','Alfeandra Dewangga','A. Pratista','A. Aziz','M. Zijlstra','Tito Hamzah','Thales Lira'],
   'PSS Sleman':['I. Abdillah','M. Bagayoko','P. Caracoci','M. Lorenzen','H. Tanaka','Lucao','Dimas Drajad','C. Nduwarugira','Riko Simanjuntak','Matheus Fornazari','S. Ashkovski','F. Luckyta','M. Madjar','F. Dennis','J. Pahlevi'],
   'Persebaya Surabaya':['S. Lasinari','L. Masrohan','Y. Mabella','Alex Martins','Yuran Fernandes','Gledson','Y. Meilana','R. Pratama','Reza Arya','D. Kurniawan','M. Pereira','Ramalho','Walber','Ramadhan Sananta','Matheus Lagoa','Dimas Adi','Saddil Ramdani'],
   'Persita Tangerang':['Tyronne','A. Ramalingom','Zalnando','S. Tan','W. Hamisi','Luquinhas','D. Rafly','A. Nursofyan','Dion Markx'],
   'Persijap Jepara':['Pirulo','A. Wadil','R. Rakhmatzoda','A. Umanailo','S. Ofori','P. Santamaría','R. Bukit','D. Galeh','R. Apriansyah','R. Abizal','Z. Afandi','S. Chica','China','V. Kalezic','T. Infantrie','Y. Sogodogo','N. Yakubu','A. Fadlillah'],
   'Persik Kediri':['Sergio Castel','J. Park','A. Alrizky','Z. Fariz','M. Ama Ola','D. Asraf','D. Pamungkas','A. Zidane','B. Ilham','D. Salman','F. Alessandro','S. Azhar','A. Ramadhani','M. Dialo','R. Piscopo','E. Barbosa'],
   'PSM Makassar':['N. Lalic','A. Mannan','S. Jevtovski','S. Aguero','L. Bulatovic','N. Foor','K. Tanaka','L. Veldwijk','S. Syamsuddin','J. Kawalo','R. Aditya','K. Amrullah','Henhen Herdiana']
  };
  const CYC = ['GK','CB','CB','RB','LB','DM','CM','CM','AM','LW','RW','ST','ST','GK','CB','CB','LB','RB','CM','AM','LW','RW','ST','CM'];
  Object.entries(R).forEach(([club, names]) => { REAL_ROSTERS[club] = names.map((n, i) => [n, CYC[i % CYC.length]]); });
  Object.keys(REAL_ROSTERS).forEach(c => { const seen = new Set(); REAL_ROSTERS[c] = REAL_ROSTERS[c].filter(x => { const k = nrm(x[0]); if (seen.has(k)) return false; seen.add(k); return true; }); });
  Object.assign(COACH_REAL, { 'Persib Bandung': ['Igor Tolic', 'bal', '433', 72] });
})();

/* ===== Database Skuad Resmi 2026/27 (sumber: PDF "Master Database Skuad Liga Dunia Musim 2026/2027") ===== */
const TXT_DB = {"id1":[["PERSIB BANDUNG","Teja Paku Alam|Rhaka Bilhuda|Fitrah Maulana","Patricio Matricardi|Danijel Lončar|Gabriel Mutombo|J. Freitas Filho|Kakang Rudianto|Faris Abdul Hafizh|Kevin Pasha","Febri Hariyadi|Berguinho|Ragnar Oratmangoen|Eliano Reijnders|Beckham Putra|Ikhwan Tanamal|Nazriel Alvaro|Adam Alis|Thom Haye|Dedi Kusnandar|Gakuto Notsuda|Sandy Walsh|Luciano Guaycochea|Marc Klok","Uilliam Barros Pereira|Balsa Sekulic|Luka Menalo|Mariano Peralta|Rafi Rasyiq|Athaya Zahran","Persib Bandung"],["PERSIJA JAKARTA","Nadeo Argawinata|Aqil Savik|Hafizh Rizkianur|Andritany Ardhiyasa","Kerim Memija|Stjepan Lončar|Shayne Pattynama|Rizky Ridho|Pratama Arhan|Dia Syayid|Dony Tri Pamungkas|Rio Fahmi|Figo Dennis|Farhan Sopiulloh|Radovan Pankov|Denis Kolinger|Jordi Amat","Kyohei Yoshino|Fábio Calonego|Witan Sulaeman|Fajar Fathur Rahman|Marselino Ferdinan|Muhammad Rayhan Hannan|Kwon Chang-hoon","Ivan Mamut|Jehan Pahlevi|Victor Dethan|Eksel Runtukahu|Nathan Fariel|Arlyansyah Abdulmanan|Agi Firmansyah|Alexander Jeremejeff","Persija Jakarta"],["BORNEO FC","Muhamad Darmawan|Andhika Setiawan|Risnanda Fausta Rafa|Muhammad Ridho|Kadú","Rifad Marasabessy|Reva Adi Utama|Daniel Mikołajewski|Caxambu|Komang Teguh|Iago Mendonça|Dika Kuswardani|Rei Okada|Achmad Figo|C. Da Silva|Ibrah Ohorella","Sousa|Njabulo Blom|Juan Villa|Ikhsan Zikrak|Rivaldo Pakpahan|Amar Rayhan Brkic|Aditya Warman|Dwiky Hardiansyah|Gabriel Oliveira|Hermawan Widodo|C. de Sa|Diego Michiels","Kablan N'Goma|Rubio|Hugo Samir|Rodrigo Varanda|Habibi Jusuf|Arthur de Moura|Ousmane Maiket Camara|Asgal Habib|Dika Nurdiansyah|Muhammad Redzuan Fachgi|Moussa Diarra|Rangga Sumarna|Dandy Sonriza|Marcos Astina","Borneo FC Samarinda"],["PERSEBAYA SURABAYA","Ernando Ari Sutaryadi|Lutfi Masrohan|M. Reza Arya Pratama|Ilham Al-Arif","Yusuf Meilana|Walber Mota|Arief Catur Pamungkas|Jefferson Silva|Syahrul Lasinari|Yuran Fernandes|Rachmat Irianto|Koko Ari Araya|Risto Mitrevski|Mikael Alfredo Tata|Rizki Ilman Naya|Rizki Kurniawan|Naufal Abdul Hakin|I Putu Bagus Ananda|Randy Harson Cristian May","Gledson Paixao|Toni Firmansyah|Francisco Rivera|Diogo Ramalho|Dicky Kurniawan|Alfan Suaib|Sadida Nugraha|M. Satria Choirul|Paulinus Apli Kapi|M. Ichsas","Alex Martins Fereira|Dava Yunna|Saddil Ramdani|Matheus Lagoa|Miguel Pereira|Yann Mabella|M. Ramadhan Sananta|Ricky Pratama|Aleandro Alan Maulana|Sean Rahman Kastor|Dzakwan Irsyadulloh Javier|Malik Risaldi","Persebaya Surabaya"],["DEWA UNITED","Muhammad Riyandi|Sonny Stevens|Dafa Setiawarman|Sheva Sanggasi|Fais Iqbal Pratama Putra","Nick Kuipers|Johnathan|Brian Fatari|Damion Lowe|Myeong-Seok Go|Ady Setiawan|Edo Febriansah|Alfharezzi Buffon|Altalariq Ballah|Tores Khadafi|Jagat Gumelar|Surya Yudha|Reyvan Rezqi","Alexis Messidoro|Jean|Ricky Kambuaya|Ivar Jenner|Ripal Wahyudi|Lotra Widiyanto|Kafiatur Rizky|Farhan Saviola|Nur Fajar Pratama|Syafiruddin Rasya|Noah Sadaoui|J. Mangabeira","Egy Maulana Vikri|Pedro|Taisei Marukawa|Nofalio Ardanan|Rafael Struick|Denílson","Dewa United Banten FC"],["BALI UNITED","Mike Hauptmeijer|Fitrul Dwi Rustapa|I Wayan Arta Wiguna|Noah Leo Duvert","João Vitor Ferrari Silva|Kadek Arel Priyatna|Bagas Adi Nugroho|I Putu Panji Apriawan|Rizky Dwi Febrianto|A. Trisna Putra|Ricky Fajrin Saputra|Tim Henri Victor Geypens|Made Arbi|Thomas Anton Rudolph Lam","T. Pieter Receveur|Brandon James Wilson|Teppei Yachida|Jay Joshua Herdman|I. Widnyana Putra|I Made Tito Wiratama|M. Ramli Simon|Queven da Silva Inacio|Reyner Immanuelo Barusu|Dewa Gede Aris Sanjaya|Nathan Ari|Ananta Krisna","Thijmen Goppel|Remco Balk|Irfan Jaya|Rahmat Arjuna Reski|Jort van der Sande|Jens Raven|Marko Dugandžić|Dillan Rinaldi","Bali United FC"],["PSM MAKASSAR","Saiful Syamsuddin|Hilman Syah|Muhammad Ardiansyah|Poetro Negoro","Aloisio Neto|Henhen Herdiana|Victor Luiz|Nenad Lalić|Agung Mannan|Mufli Hidayat|Jonathan Kawalo","Stefan Jevtoski|Dušan Lagator|Muhammad Arfan|Akbar Tanjung|Rizky Eka Pratama|Resky Fandi|Kaka Amrullah|Ananda Raehan|Navarone Foor|Rasyid Bakri","S. Ezequiel Agüero|Luka Cumic|Luka Bulatović|Abdul Rahman|Achmat Fahrul Aditia|Riski Aditya|Kodai Tanaka|Muhammad Arham Darmawan|Gala Pagamo|Muh Fahrul|Lars Veldwijk","PSM Makassar"],["AREMA FC","G. Claudio Pandeynuwu|Syahrul Fadil|Adi Satryo|Erlangga Setyo","Leo Guntara|Matheus|Diego Landis|Alfeandra Dewangga|Bayu Setiawan|Achmad Maulana|Azmiy Aziz|Hansamu Yama|W. Farias Maia|Johan Ahmad Farizi","Hanif Sjahbandi|Betinho|Julián Guevara|Jayus Hariono|Abyan Pratista|Arkhan Fikri|Robi Darwis","Gustavo França Amadio|Careca|Oluwasegun Samuel Otusanya|MV|Mauro Zijlstra|Salim Tuharea|Gabriel Silva|Gustavo Henrique Rodrigues|Alfiansyah Alfiansyah|Fikri Arjidan|Dimas Aryaguna|Hamzah Tito|Dendi Santoso","Arema FC"],["MADURA UNITED","Angga Saputra|Mochammad Dicky Indrayana|Rendy Razzaqu|Bimasakti Andiko|Aria Devangga|Aditya Harlan|Bima Koto","Mendonça|Ardi Idrus|Taufik Hidayat|Brandon Scheunemann|Giovani Numberi|Ahmad Rusadi|Dede Sapari|Fairuz Al Radlin|Pedro Monteiro","Jaja|I. Goncalves Junior|Jordy Wehrmann|Ilhamsyah|Riski Afrisal|Feby Ramzy|Taufany Muslihuddin|Ray Rifqi|M. Hanif Zulkarnain|Danilo Santacruz|Paulo Sitanggang|Lulinha","Dimitar Mitkov|Gali Freitas|P. Costa Freitas|Balotelli|Aji Kusuma|Make Aldo Maulidino|Arsan Makarin|Jasey Wehrmann","Madura United FC"],["PSIM YOGYAKARTA","A. Daib|K. Fikri|H. Suardi|Cahya Supriadi","A. Fadilah|F. Mingo|O. Rudzan|Yusaku Yamadera","A. Agung|R. Cahyana|D. Dewari|G. Fatkur|Marvin Loria|Savio Sheva","R. Abiyoso|M. Caballero|A. Dalmau|A. Irfan|Rafael Rodrigues","PSIM Yogyakarta"],["PERSIJAP JEPARA","Sendri Johansyah|Rakasurya Handika|R. Apriansyah","Tiri|R. Rakhmatzoda|Fikron Afriyanto|R. Bukit|D. Galeh","Pirulo|A. Wadil|S. Ofori|Adzikry Fadlillah","Vasko Kalezic|A. Umanailo|P. Santamaría|Rosalvo","Persijap Jepara"],["BHAYANGKARA FC","Awan Setho Raharjo|M. Fahri|G. Akbar|L. Manurung","Putu Gede|N. Sadiki|K. Sibille|Firza Andika|Andhika W.|Muhammad Ferarri|Frengky Missa|I. Pradana Wijaya","Moises|Allano|TM. Ichsan|Sani Rizki Fauzi|Wahyu Subo Seto|M. Vera|Gyanendra|Keet|Brenes|Evandra Florasta","M. Ristovski|A. Horup|R. Nugraha|Moussa Sidibé|Raheem|George Brown|Ginanjar Wahyu Ramadhani|Ferre Murari|Yano Putra|Ryan Kurnia|Ocampo","Bhayangkara Presisi Lampung FC"],["PERSIK KEDIRI","Andhika Ramadhani|Satrio Azhar|Husna Al Malik|Rizqi Abhirama|Leonardo Navacchio","Park Jun-heong|Kiko|Yoga Adiatama|Dimas Pamungkas|Daffa Salman|Marcelo Djalo|Vava Mario Yagalo","Imanol García|Eduardo Barbosa|Krisna Bayu Otto|Adi Eko Jayanto|Badrian Ilham|Zanadin Fariz|Riza Alfin Zidane|Jon Toral|Telmo Castanheira","Ernesto Gómez|Reno Piscopo|Jose Enrique Rodriguez|Sergio Castel|Althaf Indie|Mohammad Khanafi|Dzaky Asraf|Rendy Sanjaya|Marselinus Ama Ola|Fransiskus Alesandro|Ezra Walian","Persik Kediri"],["PERSITA TANGERANG","Kurniawan Kartika Ajie|Igor Rodrigues|Rizwan Haikal","Tamirlan Kozubaev|Ryuji Utomo|Zalnando|Javlon Guseynov|Mario Jardel|Azwan Zulkarami|Charisma Fathoni|Dion Markx|Diovani Rafly|Zulfan Djiaulhaq|Aep Nursofyan|Sandro Magenta","Éber Bessa|Wahyudi Hamisi|Rayco Rodríguez|Luquinhas|Rifky Dwi Septiawan|Aleksa Andrejić|Sutanto Tan|Pablo Ganet|Tyronne del Pino","Ahmad Nur Hardianto|Alexandre Ramalingom|Esal Sahrul|Hokky Caraka|Yardan Yafi|Dafiq Firdaus|Andriano Saputra","Persita Tangerang"],["PSS SLEMAN","Fidelis Davin|Safaat Romadhona|Ega Rizky|Pedro Caracoci","Saiful Djoge|Stefan Ashkovski|Jajang Mulyana|Fachruddin Aryanto|Cleberson|Lucao|Christophe Nduwarugira|Kevin Gomes|Muhammad Salman","M. Kanu|Kim Kurniawan|Arda Alfareza|Dominikus Dion|Frederic Injai|Moussa Bagayoko|M. Isfandyar|Hiromu Tanaka|Fadel Ahmad Fadhilah|Tegar Farrel Luckyta","Cloudio Freira|Riko Simanjuntak|M. Junior Haqi|Melvyn Lorenzen|Gustavo Tocantins|Dimas Drajad|Matheus Fornazari|Farrel Arda|Joseph Alexander Relosa|Rivan Lukman Adi Nugroho","PSS Sleman"],["GARUDAYAKSA FC","Daffa Fasya|Dominik Holec|Yoewanto Setya Beny","Filip Stamenković|Al Hamra Hehanussa|Arif Setiawan|Wahyu Prasetyo|Aldo Claudio|Azizu Milanesta|Alfin Kelilauw|Paulo Ricardo","Septian David Maulana|Christián Frýdek|Aleksandar Busnić|Arapenta Poerba|Theo Fillo Numberi|Adittia Gigis Hermawan|Sidik Saimima|C. da Silva|Tristan Ibrahim|Alfriyanto Nico|Andik Vermansah|Ryo Matsumura","Brian Rubio|Carlo Armiento|Muhammad Sihran|Septian Bagaskara|Jayro Jean|Arkhan Kaka|Dheco Hari Zacky","Garudayaksa FC"],["JAVA UNITED FC","Jorge Meurer|N. Ichsan|Miswar Saputra|Cyrus Margono","Cleylton|Gustavo França|Christian Gomis|R. Ardiansyah|Muhammad Firly|Ariel Kurung","Jonata Machado|Kei Hirose|Kaio Nunes|Lukas Brambilla|Syahrul Ramadhani|Fahreza Sudin","Ciro Alves|Y. Roni|Yakob Sayuri|David Da Silva|Gustavo Almeida|Vico Duarte","Java United FC"],["ISENMULANG KALTENG FC","Lucas Frigeri|J. Wibowo|A. Arido|I. Nadzhofa","L. Lelis|H. Cahya|Fayrushi|I. Feri|Douglas Cruz|S. Mendonça|Rafael Ribeiro","S. Abdillah|Makan Konate|M. Manneh|Ardi Ramdani|R. Sandy|K. Nishioka|Ramadhan|R. Muhammad","Adilson Silva|Vinicius Baiano|M. Ridwan|S. Mega","Isenmulang Kalteng FC"]],"id2":[["PSIS SEMARANG","Reky Rahayu|Rizky Darmawan|Syahrul Trisna","Agus Nova|Nuri Fasya|Bayu Fiqri|Fabiano Beltrame|Abduh Lestaluhu|Habil Akbar|Akbar Arjunsyah|Amirul|Komang Tri","Syahrian Abimanyu|Jonathan Bustos|Muammar Khadafi|Ricki Ariansyah|Rifky Septian","Deri Corfe|Miftahul Hamdi|Ahmad Nufiandani|Hari Nur Yulianto|Jack Brown|Krisna John","PSIS Semarang"],["SEMEN PADANG","Achmad Iqbal Bachtiar|Dikri Yusron Afafa|Ikram Aliffari|Mulyadi Rani","Igor Cukovic|Erwin Gutawa|M. Anwar Rifai|Safrudin Tahar|Nur Diansyah|Mohamad Andre Pangestu|Bagas Kaffa|Agim Fariansyah|Novri Setiawan|Octovianus Otto Kapisa","Muhammad Hargianto|Muhammad Kemaluddin|David Maulana|Alwi Slamat|Lazar Zlicic|Gian Zola Nasrulloh|Rahmat|Muhamad Kasim Botan|Risman Ariyanto Maring|Muh Ilham Pratama|Ghifari Azhari|Esteban Gabriel Vizcarra","Firman Juliansyah|Zulkifli Lukmansyah|E. Conceicao Junior|Ilija Spasojevic|Irvan Yunus Mofu|M. Arif Rahman Hakim|M. Rezaldi Hehanussa|Stefano Jantje Lilipaly|M. Mierza Firjatullah","Semen Padang FC"],["PERSIS SOLO","Teguh Amiruddin|Rizky Maulana|Risnanda Rafa|Pualam Bahari","Slavko Damjanovic|Kadek Raditya|Riswan Lauhin|Hasim Kipuw|Novan Sasongko|Oliver Leeming|Daffa Habibullah|Eky Taufik|Andrean Rindorindo|Rafa Abdurahman|Dodi Alekvan Djin","Rizky Nasution|Wbeymar Angulo|Samuel Balinsa|Asep Berlian|Alkelvin Baghi|Faizul Mukhlisin|Fandi Ahmad","Saldi Amiruddin|Irsyad Maulana|Feby Eka|Yohanes Baghi|Terens Puhiri|Oktafianus Fernando|Henry Doumbia|Andy Harjito|Ahmad Mujadid|Theodore Leeming","Persis Solo"],["PERSIPURA JAYAPURA","Fitrul Dwi Rustapa|Dede Sulaiman|G. Millian Mandagi|Mariyo Fabiyo Londok","Diego Aldair Werbabkay|Donny Harold Monim|Ricardo Salampessy|Reno Salampessy|Brian Fatari|Theo Fillo B.D. Numberi|David Kevin Wato Rumakeik|Yosse Andre|Yustinus Pae|Marcio Nascimento Rozario|Evraim Toncy Awes|Israel Wamiau|Muhammad Tahir|Inyoman N. Ansanay|Arthur Cunha Da Roja|B. Valentinus Telaubun|Wulf Horota","Fridolin Yoku|Imanuel Wanggai|Patrick Alfredo Womsiwor|Ian Louis Kabes|Ronaldo Mesido|G. Komboy Mnumumes|Marcel Alexander Kararbo|Yohanes Ferinando Pahabol|Darnus Tabuni|Imanuel Rumbiak|Thiago Eduardo Do Amaral|Takuya Matsunaga|Todd Rivaldo Albert Ferre","Marinus Mariyanto Wanewar|Addison Alves De Oliveira|Samassa Mahamadou|Titus Jhon Londouw Bonai|Gunansar Papua Mandowen|B. Erwin Solossa|S. Dominique Comvalius","Persipura Jayapura"],["BARITO PUTERA","Muhammad Ridho|Satria Tama|Nor Halid","Renan Alves|Lucas Morelatto|Bagas Kaffa|Yuswanto Aditya|Buyung Ismu Lessy|Iqbal Gwijangge|Novan Sasongko","Bayu Pradana|Levy Madinda|Natanael Siringoringo|Nazar Nurzaidin|Ferdiansyah","Murilo Mendes|Alhaji Gero|Rizky Pora|Bagus Kahfi","PS Barito Putera"],["PSMS MEDAN","Fakhrurrazi Quba|Ahmad Gunandi Pradana|M. Fadhil Mahbuby|Rudi Nurdin Narjak","S. Simanjuntak|Bintang Arrahim|Aziz Hutagalung|Rizdjar Nurviat Subagja|Rayhan Utina|Angelo Meneses|Sulthan Zaky|Asyraq Gufron|Haykal Alhafiz|Rizky Syahputra|Dani Saputra","Manahati Lestusen|Muhammad Farhan Rahman|Adlin Cahya|Abdul Zaki Alim|Rangga Muslim|Pramoedya Putra|Muhammad Akram","Rachmad Hidayat|Irfan Jauhari|Javi Siverio|Phillerson Oliveira|Raihan Utama|Taufik Hidayat|Iksan Chan|Muhammad Ragil|Roken Tampubolon","PSMS Medan"],["PERSELA LAMONGAN","Rafli Mahreza|Bima Koto","M. Wahyu Pratama|Indra Rianto|Daniel Goncalves|Rafiud Drajat|Hasim Kipuw|Ezechiel N'Douassel","Hendro Siswanto|Haikal Rihka Riza|Muhammad Hambali Tolib|Esteban Vizcarra","Mochamad Adam Malik|Rabbani Tasnim Siddiq|Muhammad Affani Ubaidillah|Risqki Putra Utomo|J. Cabral|Dendy Sulistyawan","Persela Lamongan"],["PERSIRAJA BANDA ACEH","Aditya Arya Nugraha|Andriyas Francisco|I Gede Aditya Juli Antara|Muhammad Aulia Marsel","Aditya Angga Saputra|Daniel Alemao|Mohammad Fazri|Muharir|Rangga Bolang|Said Kaysa Qusairy|Tegar Islami|Wahyu Jati Nugraho|Ade Kristiano","Andhika Maulana|Azyah Nur Faizin Madilesa|Faris Adit Saputra|Jayus Hariono|M. Raffa Fathary|M. Rafif Putra Adri|Martín Cháves|Mujahidin Ilyas|Ridha Umami","Achmad Nabil Muannisi|Djakaridja Junior Traoré|Dwiki Mardianto|Faiz Wafi|Ibrahim Faisal|Ilham Udin Armaiyn|Indra Arya|Khalidin|M. Risky Safri|M. Tedja Kusuma Aryatama|Pitian Husni","Persiraja Banda Aceh"],["ADHYAKSA FC","Dimas Fani Firmansyah|Jefri Wibowo|Chairil Zul Azhar","Muhammad Fariz|Artur Vieira|Adhe Owen|Rangga Widiansyah|Arif Budiyono|Nazar Nurzaidin|Didik Wahyu|Fabio Azka|Muhammad Indra Feri Faroni","Mirza Zakaria|Tatsuhide Shimizu|Algazani Dwi|Hapit Ibrahim|Galuh Nata","Zahaby Gholy|Rundell Winchester|Evan Tuhuteru|Andrejic Aleksa|Makan Konate","Adhyaksa FC Bekasi"],["RANS NUSANTARA","Andrian Casvari|Tri Hamdani Goentara|Wahyudi","Arif Satria|Muhammad Syukron|Angelo Rafael Teixeira|Dallen Ramadhan Rovani|Samsul Arifin|Marckho Sandi|Zidane Pramudiya|Francisco Pereira|Dandi Maulana|M. Iqbal Nugraha","Lee Yu-jun|Rosad Setiawan|Muhammad Rafli|Slamet Nurcahyono|Refan Nadief|Aswin|Ruy Arianto|Mitsuru Maruoka","Martin Hoel Andersen|Ladji Malle|Dedik Setiawan|Sílvio Escobar|Rivaldi Bawuo|Aqsa Aqyuba|Racksa Surya Wijaya|Rendi Irawan|Kenshiro Michael Daniels|Kushedya Hari Yudo","RANS Nusantara FC"],["PSBS BIAK","Rengga Rihhadatul Hazim|Pasha Wicaksono Susilo","Patrias Rumere|Ians Mordekhai Rumbewas|A. Sakti Wardyansyah|G. Rizki Suparman|Gavin Ganendra Maheswara","Nelson Alom|Moses Elias Almendo Madjar|Fajar Galih Utomo|Raissa Oktavian|Rahel Aji Saputra|Fathan Nabil Pradipta|Samuel Viktor Gwijangge|Muhammad Kevin Maheswara","T. Junior Solossa|Wafi Naufal Rinaldi|Muhammad Ilham|Leo Andreas Mosey|Muhammad Naufal Al-Ghani|Muhamad Syathir Alwansyah|Rayshal Keanu Zidan|B. Putra Negara|A. Putra Sumantri","PSBS Biak"],["DELTRAS FC","Samuel Reimas|Abdul Rohim|Hafizd Fauzan Muzakki|Rafi Ardiono","Muhammad Idris|Reza Wili Saputra|Christian Deo Putra Lambok|Taher Jahanbakhsh|Muhammad Dani Ibrohim|Marsel Yusuf Usemahu|Raditya Rahardjo|Marckho Sandi Merauje|Achmad Dwi Firmansyah|Mohammad Bagus Nirwanto","Mochammad Shulton Fajar|Rizky A. S. Pellu|Rafly Juniar Dwi Udayana|Ichlasul Qadri|Gading Mahardian Kristanto|Ichsan Pratama|Rian Lopes|Takuya Matsunaga","Hamdi Sula|Nathan Ari|Aqil Agustian|Wigi Pratama|I Ketut Dedi|Muhammad Aulia Rahman Arif|Nader Mohcine Hassan|Muhammad Irman|Martinus Novianto","Deltras FC"],["PERSIBA BALIKPAPAN","Pancar Nur Widiastono|Risky Muhammad Sudirman","Muhammad Ilham|Meru Kimura|Salmani|Valda Uzlah|Muhammad Yudha Firdanna|Andi Mukhram Pamungkas|Muh. Yusran Al Makassar|Cerilus Seran","Ryohei Yoshihama|Bryan Cesar Rahmadhan|S. Ravshanbek Ugli|F. Fadhilah Agustiansyah|Achmad Alfarizi|Tomoki Taniguchi|Ghardika Arya Putra|Jay Amru Ghoni|Evan Anwar|Cois Artomoro Raya|I. Nirwan Achdiat","Abdul Rahman|Ardi Ardiana|Takumu Nishihara|Prince Patrick Kallon|Arsa Ramadan Ahmad|Akbar Hermawan|Ahmad Mujtaba Ilham Akbar|Rizal|Fatihul Alif|Flavio Cameron Sigah","Persiba Balikpapan"],["PSPS PEKANBARU","Erlangga Setyo|Rudi N. Rajak|Ismail Hanafi","Vieri Donny|Ilham Syafri|Alfin Tuasalamony|Douglas Cruz|Maman Abdurahman|Birrul Walidain","Matheus Henrique|Misbakus Solikin|Pramudya Dwi|Natanael Siringo Ringo|Yudhi Adytia Pratama|Fitra Ridwan","Antonio Gamaroni|Ilham Fathoni|Asir Azis|Hari Nur Yulianto|Lerby Eliandry","PSPS Pekanbaru"],["PERSIKAD DEPOK","Lutfi Masrohan|Yehezkiel Petra|Ridho Al Wafaa","Mochammad Zaenuri|Riad Belhadj|Reza Lubis|Imus Wiranda|Nasir|Fikron Afriyanto|Yudi Safrizal|Dolly Gultom","Adriano Castanheira|Fikri Ardiansyah|Ghozali Akbar|Alif Eka Rizky|Reza Alfariz|Ardian Syahputra|Aulia Lubis|Luthfi Kamal|Muhammad Rafif","Hamzah Depa|Rosalvo Junior|Muhamad Ridwan|Marselinus Ama Ola|Faisal Ramadoni|Braif Fatari|Bil'asqan Hi Tenang|Mamadou Barry|Daniel Alfrido|Eros Dermawan","Persikad Depok"],["SUMSEL UNITED","Dicki Agung|Mulyadi Rani|Panggih Triatmojo|Rizky Maulana Putra","Otto Kapisa|Muhammad Fatchurohman|Fernando Barbosa|Didik Wahyu|Agim Fariansyah|Zakaria|Ahmad Zidane Wahyudi|Irwanto Bajo|Aziz Hutagalung|Arif Satria|Frank Sokoy","Jalesh Gagarin|Diego Dall'oca|Kurniawan Karman|Dimas Ragil|Tegar Pangestu|Fedly Damara|Razan Akbar|Kartika Vedhayanto|Hibiki Mochizuki","Ramadhan|Wafa Habibi|Duta|Daffa Trihardi|Wahyu Porro|Rizky Ramadhan|Dedi Hartono|Tomi Darmawan|Fajar Firdaus|Kenneth Ngwoe|Gilberto Carrara","Sumsel United"],["PSGC CIAMIS","Adinda Mustika Suryatama|Iyan Purnama","Zikri Ferdiansyah|Iman Fathurohman|M. Fardan|O. Puncak Gede|Alvin Daffa Kurniawan|Hercules","Darrell Nathan Ang|Ichsan Kurniawan|Achmad Subagja Baasith|J. Bonilla Calderon|M. Cahaya Islami|A. Raffa Abubakar|Muhammad Darel Valentino|Ganjar Kurniawan","Ezechiel N'Douassel|Ferdiansyah|Yandi Sofyan Munawar|Kaka Reda Depriadi|Ghani Fathir Nuralbani|Muhammad Rokhmat","PSGC Ciamis"],["PERSIKU KUDUS","Muhammad Ridwan|Eko Saputro|Nuri Agus Wibowo|Riki Pambudi","Willian Correia|Nurhidayat|Yulius Pamungkas|Tirto Wicaksono|Aldo Claudio|Bhima Wibnu|Jaime Xavier|Syiha Buddin","Vítor Barata|Dheo Budi|Arjuna Agung|Rezal Pohan|Dwi Aditia|Krisna Suila|Restu Akbar|Mohammad Kanu|Safna Delpi|David Maulana|Caíque Souza","Ivan Veras|Muhammad Isa|Bagus Pradana|Bagas Umar|Igor Costa","Persiku Kudus"],["KENDAL TORNADO FC","Try Hamdani Goentara|Harlan Suardi","Ahmad Birrul Walidain|Ferian Rizky Maulana|Er Deva Aulia Egon|Joiner Kareth|Rangga Dwi Lesmana|Alfath Diaz Ardika","Andre Oktaviansyah|Aziz Luayyan|Irpan Abadi Siregar|M. Ghiyas Zico Salmon|Afnan Irzandy Hafidz","Ousmane Camara Maiket|Patrick Cruz|Gufroni Al Maruf","Kendal Tornado FC"],["DE RED FC","Panggih Prio Sembodho|Dimas Galih Pratama|M. Fajar Ali Syahbana|Ruben Rafli Hartanto","Keven Alleson Rubim de MC|Wisal El Burji|Rizky Dwi Nugraha Asyari|Fava Sheva Rustanto|Achmad Riyadi|Moch Irvan Febrianto|Rical Vieri|Irwanto Bajo|Rayhan Putra Bayu Aji|Hattam Pratama|Rangga Wijaya","Adam Maulana|Ahmad Fahd Alchoir|Genta Alparedo|Braif Fatari|Abdul Aziz|Hanis Sagara Putra|Ji Da-bin|Muhammad Danial El Zeno","Moch. Supriadi|Muh. Sadewa|Umar Thoriq|Giofani|Ryanata Yoga Permana|Moh Atha Jabrani|Fellipe Cabral Veloso Dos|Titan Agung Bagus Fawwaz|Kahar Kalu","De Red FC"]],"epl":[["ARSENAL","David Raya|Kepa Arrizabalaga|Tommy Setford","William Saliba|Gabriel Magalhães|Jurriën Timber|Riccardo Calafiori|Ben White|Piero Hincapié|Cristhian Mosquera|Ezri Konsa","Declan Rice|Martin Ødegaard|Martín Zubimendi|Bruno Guimarães|Eberechi Eze|Mikel Merino|Kai Havertz|Myles Lewis-Skelly|Max Dowman","Bukayo Saka|Viktor Gyökeres|Gabriel Martinelli|Noni Madueke|Christos Tzolis","Arsenal"],["MANCHESTER CITY","Gianluigi Donnarumma|Gerónimo Rulli|Stefan Ortega","Rúben Dias|Joško Gvardiol|Manuel Akanji|Nathan Aké|Rayan Aït-Nouri|Rico Lewis","Enzo Fernández|Elliot Anderson|Kevin De Bruyne|Phil Foden|Rayan Cherki|Ayyoub Bouaddi|Mateo Kovačić|İlkay Gündoğan|Matheus Nunes|James McAtee","Erling Haaland|Savinho|Jérémy Doku|Omar Marmoush|Iliman Ndiaye|Jeremy Monga|Oscar Bobb","Manchester City"],["LIVERPOOL","Alisson Becker|Giorgi Mamardashvili|Caoimhín Kelleher|Vitezslav Jaros","Virgil van Dijk|Jérémy Jacquet|Ronald Araújo|Milos Kerkez|Jeremie Frimpong|Kostas Tsimikas|Joe Gomez|Jarell Quansah|Conor Bradley","Ryan Gravenberch|Alexis Mac Allister|Dominik Szoboszlai|Florian Wirtz|Harvey Elliott|Wataru Endo","Alexander Isak|Hugo Ekitike|Bradley Barcola|Cody Gakpo|Víctor Muñoz|Lucca Brughmans|Federico Chiesa","Liverpool"],["CHELSEA","Emiliano Martínez|Robert Sánchez|Filip Jörgensen|Mike Penders","Levi Colwill|Wesley Fofana|Maxence Lacroix|Malo Gusto|Reece James|Marco Palestra|Tosin Adarabioyo|Renato Veiga","Moisés Caicedo|Cole Palmer|Morgan Rogers|Roméo Lavia|Kiernan Dewsbury-Hall","João Pedro|Pedro Neto|Christopher Nkunku|João Félix|Estêvão Willian|Jamie Gittens|Kendry Páez","Chelsea"],["MANCHESTER UNITED","Senne Lammens|Karl Darlow|Altay Bayındır","Lisandro Martínez|Matthijs de Ligt|Leny Yoro|Noussair Mazraoui|Diogo Dalot|Luke Shaw|Harry Maguire|Patrick Dorgu|Tyrell Malacia","Bruno Fernandes|Youri Tielemans|Carlos Baleba|Andrey Santos|Manuel Ugarte|Kobbie Mainoo|Mason Mount|Toby Collyer","Benjamin Šeško|Matheus Cunha|Bryan Mbeumo|Amad Diallo|Joshua Zirkzee","Manchester United"],["TOTTENHAM HOTSPUR","Guglielmo Vicario|Martin Dúbravka|Antonín Kinský","Micky van de Ven|Jan Paul van Hecke|Marcos Senesi|Pedro Porro|Destiny Udogie|Andrew Robertson|Radu Drăgușin|Ben Davies|Archie Gray","James Maddison|Sandro Tonali|Xavi Simons|Dejan Kulusevski|Pape Matar Sarr|Yves Bissouma|Rodrigo Bentancur|Mateus Fernandes|Lucas Bergvall","Son Heung-min|Dominic Solanke|Mohammed Kudus|Brennan Johnson|Richarlison|Wilson Odobert|Mikey Moore","Tottenham Hotspur"],["NEWCASTLE UNITED","Nick Pope|Lukáš Horníček|Odysseas Vlachodimos","Sven Botman|Fabian Schär|Dan Burn|Tino Livramento|Lewis Hall|Amar Dedić|Kieran Trippier|Lloyd Kelly|Jamaal Lascelles","Joelinton|Joe Willock|Sean Longstaff|Sean Steur|Lewis Miley","Bazoumana Touré|Harvey Barnes|Jacob Murphy|Callum Wilson","Newcastle United"],["ASTON VILLA","Zion Suzuki|Robin Olsen|Joe Gauci","Pau Torres|Ian Maatsen|Matty Cash|Matteo Ruggeri|Tyrone Mings|Taylor Harwood-Bellis|Lamare Bogarde","Amadou Onana|Boubacar Kamara|João Gomes|Leon Goretzka|Johan Manzambi|John McGinn|Ross Barkley|Jacob Ramsey","Nicolas Jackson|Alejandro Garnacho|Ibrahim Mbaye|Leon Bailey|Emiliano Buendía","Aston Villa"],["CRYSTAL PALACE","Dean Henderson|Matt Turner|Remi Matthews","Marc Guéhi|Daniel Muñoz|Tyrick Mitchell|Óscar Mingueza|Takehiro Tomiyasu|Ben Chilwell|Chadi Riad|Chris Richards|Nathaniel Clyne","Adam Wharton|Daichi Kamada|Jefferson Lerma|Will Hughes|Cheick Doucouré","Jean-Philippe Mateta|Ismaïla Sarr|Dwight McNeil|Eddie Nketiah|Matheus França","Crystal Palace"],["BRIGHTON & HOVE ALBION","Bart Verbruggen|Jason Steele|Carl Rushworth","Luka Vušković|Pascal Struijk|Lewis Dunk|Pervis Estupiñán|Ferdi Kadıoğlu|Joël Veltman|Igor Julio|Tariq Lamptey","Mats Wieffer|Matt O'Riley|Jack Hinshelwood|Yasin Ayari","Kaoru Mitoma|Yankuba Minteh|Georginio Rutter|Danny Welbeck|Simon Adingra|Brajan Gruda|Evan Ferguson","Brighton & Hove Albion"],["BOURNEMOUTH","Mark Travers|Will Dennis","Illia Zabarnyi|Julián Araujo|Álex Jiménez|Adam Smith|James Hill","Tyler Adams|Ryan Christie|Lewis Cook|Alex Scott|Philip Billing|Marcus Tavernier","Evanilson|Antoine Semenyo|Justin Kluivert|Dango Ouattara|Enes Ünal|Luis Sinisterra","AFC Bournemouth"],["BRENTFORD","Mark Flekken|Hákon Valdimarsson|Matthew Cox","Nathan Collins|Ethan Pinnock|Sepp van den Berg|Kristoffer Ajer|Rico Henry|Aaron Hickey|Mads Roerslev","Christian Nørgaard|Vitaly Janelt|Mathias Jensen|Mikkel Damsgaard|Fábio Carvalho|Yehor Yarmoliuk","Yoane Wissa|Kevin Schade|Igor Thiago|Keane Lewis-Potter","Brentford"],["FULHAM","Bernd Leno|Steven Benda","Joachim Andersen|Calvin Bassey|Antonee Robinson|Kenny Tete|Timothy Castagne|Issa Diop|Jorge Cuenca","Emile Smith Rowe|Andreas Pereira|Sander Berge|Saša Lukić|Harrison Reed|Tom Cairney","Raúl Jiménez|Rodrigo Muniz|Alex Iwobi|Adama Traoré|Reiss Nelson","Fulham"],["EVERTON","Jordan Pickford|João Virgínia","Jarrad Branthwaite|James Tarkowski|Vitalii Mykolenko|Jake O'Brien|Nathan Patterson|Séamus Coleman","Idrissa Gueye|Abdoulaye Doucouré|James Garner|Hayden Hackney|Merlin Röhl|Tim Iroegbunam|Orel Mangala","Dominic Calvert-Lewin|Jack Grealish|Tyrique George|Jesper Lindstrøm|Jack Harrison|Armando Broja","Everton"],["NOTTINGHAM FOREST","Matz Sels|Carlos Miguel","Murillo|Nikola Milenković|Ousmane Diomande|Ola Aina|Álex Moreno|Neco Williams|Morato|Willy Boly","Morgan Gibbs-White|Xaver Schlager|Ryan Yates|Nicolás Domínguez|Danilo|James Ward-Prowse","Liam Delap|Chris Wood|Anthony Elanga|Callum Hudson-Odoi|Taiwo Awoniyi|Ramón Sosa|Jota Silva","Nottingham Forest"],["LEEDS UNITED","James Trafford|Alex Cairns","Joe Rodon|Junior Firpo|Tarik Muharemović|Jayden Bogle|Ethan Ampadu|Max Wöber|Sam Byram","Ao Tanaka|Ilia Gruev|Brenden Aaronson|Joe Rothwell|Charlie Crew","Harry Wilson|Wilfried Gnonto|Daniel James|Largie Ramazani|Joël Piroe|Mateo Joseph|Manor Solomon","Leeds United"],["WEST HAM UNITED","Alphonse Areola|Wes Foderingham","Max Kilman|Jean-Clair Todibo|Aaron Wan-Bissaka|Emerson Palmieri|Konstantinos Mavropanos|Vladimír Coufal","Lucas Paquetá|Edson Álvarez|Tomáš Souček|Carlos Soler|Guido Rodríguez","Jarrod Bowen|Niclas Füllkrug|Michail Antonio|Danny Ings","West Ham United"],["WOLVERHAMPTON WANDERERS","José Sá|Sam Johnstone|Dan Bentley","Nélson Semedo|Toti Gomes|Santiago Bueno|Craig Dawson|Yerson Mosquera|Emmanuel Agbadou","Mario Lemina|André|Tommy Doyle|Jean-Ricner Bellegarde","Jørgen Strand Larsen|Hwang Hee-chan|Pablo Sarabia|Rodrigo Gomes|Gonçalo Guedes","Wolverhampton Wanderers"],["BURNLEY","Václav Hladký|Etienne Green","CJ Egan-Riley|Bashir Humphreys|Connor Roberts|Lucas Pires|Hjalmar Ekdal|Joe Worrall","Josh Brownhill|Josh Cullen|Hannibal Mejbri|Zian Flemming|Jeremy Sarmiento|Aaron Ramsey","Lyle Foster|Jaidon Anthony|Luca Koleosho|Mike Trésor|Jay Rodriguez","Burnley"],["SHEFFIELD UNITED","Michael Cooper|Adam Davies","Anel Ahmedhodžić|Harry Souttar|Alfie Gilchrist|Harrison Burrows|Jack Robinson|Rhys Norrington-Davies","Gustavo Hamer|Vinicius Souza|Ollie Arblaster|Callum O'Hare|Tom Davies|Sydie Peck","Tyrese Campbell|Kieffer Moore|Jesurun Rak-Sakyi|Rhian Brewster|Andre Brooks","Sheffield United"]],"laliga":[["REAL MADRID","Thibaut Courtois|Andriy Lunin","Antonio Rüdiger|Éder Militão|Ibrahima Konaté|Dean Huijsen|Trent Alexander-Arnold|Marc Cucurella|Álvaro Carreras|Denzel Dumfries|Raúl Asencio","Jude Bellingham|Federico Valverde|Eduardo Camavinga|Aurélien Tchouaméni|Bernardo Silva|Arda Güler|Thiago Pitarch","Kylian Mbappé|Vinícius Júnior|Yan Diomande|Rodrygo|Brahim Díaz|Endrick|Franco Mastantuono|Carlos Espí","Real Madrid"],["BARCELONA","Joan García|Wojciech Szczęsny|Dominik Livaković","Pau Cubarsí|Jules Koundé|Alejandro Balde|João Cancelo|Andreas Christensen|Eric García|Gerard Martín|Xavi Espart","Pedri|Rodri|Frenkie de Jong|Gavi|Dani Olmo|Fermín López|Marc Bernal|Brian Fariñas","Lamine Yamal|Raphinha|Anthony Gordon|Karim Adeyemi|Gabriel Jesus|Jesse Bisiwu|Hamza Abdelkarim","FC Barcelona"],["ATLETICO MADRID","Jan Oblak|Juan Musso","Cristian Romero|José María Giménez|Robin Le Normand|Álex Grimaldo|Clément Lenglet|Nahuel Molina|Marcos Llorente|Javi Galán|Reinildo Mandava","Rodrigo De Paul|Conor Gallagher|Morten Hjulmand|Pablo Barrios|Koke|Samuel Lino|Rodrigo Riquelme","Julián Alvarez|Alexander Sørloth|Lee Kang-in|Giuliano Simeone|Ángel Correa","Atlético Madrid"],["ATHLETIC BILBAO","Unai Simón|Julen Agirrezabala","Dani Vivian|Aitor Paredes|Yeray Álvarez|Yuri Berchiche|Andoni Gorosabel|Adama Boiro","Oihan Sancet|Iñigo Ruiz de Galarreta|Beñat Prados|Mikel Jauregizar|Mikel Vesga|Unai Gómez","Nico Williams|Iñaki Williams|Gorka Guruzeta|Álex Berenguer|Álvaro Djaló","Athletic Bilbao"],["VILLARREAL CF","Diego Conde|Luiz Júnior","Logan Costa|Sergi Cardona|Kiko Femenía|Juan Foyth|Alfonso Pedraza|Willy Kambwala","Álex Baena|Santi Comesaña|Pape Gueye|Denis Suárez","Ayoze Pérez|Gerard Moreno|Nicolas Pépé|Thierno Barry|Yeremy Pino|Ilias Akhomach","Villarreal CF"],["REAL SOCIEDAD","Álex Remiro|Unai Marrero","Nayef Aguerd|Igor Zubeldia|Jon Aramburu|Aihen Muñoz|Javi López|Aritz Elustondo","Brais Méndez|Luka Sučić|Sergio Gómez|Beñat Turrientes|Jon Ander Olasagasti","Takefusa Kubo|Mikel Oyarzabal|Orri Óskarsson|Ander Barrenetxea|Sheraldo Becker","Real Sociedad"],["REAL BETIS","Rui Silva|Adrián|Fran Vieites","Diego Llorente|Marc Bartra|Natan|Romain Perraud|Héctor Bellerín|Youssouf Sabaly","Giovani Lo Celso|Johnny Cardoso|Isco|Pablo Fornals|Marc Roca","Vitor Roque|Abde Ezzalzouli|Chimy Ávila|Aitor Ruibal|Assane Diao|Cédric Bakambu|Antony","Real Betis"],["SEVILLA FC","Ørjan Nyland|Álvaro Fernández","Loïc Badé|Tanguy Nianzou|José Ángel Carmona|Adrià Pedrosa|Kike Salas|Juanlu Sánchez|Gonzalo Montiel","Saúl Ñíguez|Albert Sambi Lokonga|Lucien Agoumé|Nemanja Gudelj|Djibril Sow","Dodi Lukébakio|Isaac Romero|Chidera Ejuke|Kelechi Iheanacho|Suso","Sevilla FC"],["GIRONA FC","Paulo Gazzaniga|Pau López","Daley Blind|David López|Arnau Martínez|Ladislav Krejčí|Alejandro Francés","Yangel Herrera|Oriol Romeu|Iván Martín|Donny van de Beek|Jhon Solís","Viktor Tsygankov|Bryan Gil|Abel Ruiz|Bojan Miovski|Cristhian Stuani|Arnaut Danjuma|Yáser Asprilla","Girona FC"],["CELTA VIGO","Vicente Guaita|Iván Villar","Carl Starfelt|Marcos Alonso|Javi Rodríguez|Sergio Carreira","Fran Beltrán|Ilaix Moriba|Hugo Sotelo|Damián Rodríguez|Luca de la Torre","Iago Aspas|Borja Iglesias|Anastasios Douvikas|Williot Swedberg|Jonathan Bamba|Alfon González","Celta Vigo"],["VALENCIA CF","Stole Dimitrievski|Jaume Doménech","César Tárrega|José Gayà|Thierry Correia|Dimitri Foulquier|Yarek Gasiorowski","Pepelu|Javi Guerra|André Almeida|Enzo Barrenechea|Hugo Guillamón","Hugo Duro|Diego López|Luis Rioja|Dani Gómez|Rafa Mir|Fran Pérez","Valencia CF"],["CA OSASUNA","Sergio Herrera|Aitor Fernández","Enzo Boyomo|Alejandro Catena|Jesús Areso|Abel Bretones|Juan Cruz","Jon Moncayola|Lucas Torró|Aimar Oroz|Moi Gómez|Pablo Ibáñez","Ante Budimir|Bryan Zaragoza|Rubén García|Raúl García de Haro","CA Osasuna"],["GETAFE CF","David Soria|Jiří Letáček","Djené Dakonam|Omar Alderete|Juan Iglesias|Diego Rico|Domingos Duarte","Luis Milla|Mauro Arambarri|Chrisantus Uche|Yellu Santiago","Borja Mayoral|Carles Pérez|Bertuğ Yıldırım|Álvaro Rodríguez|Peter Federico","Getafe CF"],["RAYO VALLECANO","Augusto Batalla|Dani Cárdenas","Florian Lejeune|Abdul Mumin|Andrei Rațiu|Pep Chavarría|Iván Balliu","Isi Palazón|Óscar Valentín|Unai López|Pathé Ciss|Pedro Díaz","Álvaro García|Jorge de Frutos|Sergio Camello|Randy Nteka|Adrián Embarba","Rayo Vallecano"],["RCD MALLORCA","Dominik Greif|Leo Román","Antonio Raíllo|Martin Valjent|Johan Mojica|Pablo Maffeo|José Copete","Sergi Darder|Samú Costa|Dani Rodríguez|Manu Morlanes|Omar Mascarell","Vedat Muriqi|Takuma Asano|Cyle Larin|Robert Navarro|Abdón Prats","RCD Mallorca"],["DEPORTIVO ALAVES","Antonio Sivera|Jesús Owono","Abdel Abqar|Nahuel Tenaglia|Manu Sánchez|Santiago Mouriño|Aleksandar Sedlar","Antonio Blanco|Jon Guridi|Ander Guevara|Carlos Benavídez|Joan Jordán","Carlos Vicente|Kike García|Toni Martínez|Stoichkov|Luka Romero|Tomás Conechny","Deportivo Alavés"],["RCD ESPANYOL","Fernando Pacheco|Ángel Fortuño","Leandro Cabrera|Marash Kumbulla|Omar El Hilali|Brian Oliván|Carlos Romero","Pol Lozano|Alex Král|Álvaro Aguado|José Gragera","Javi Puado|Alejo Véliz|Walid Cheddira|Jofre Carreras|Irvin Cardona","RCD Espanyol"],["ELCHE CF","Matías Dituro|Miguel San Román","Pedro Bigas|David Affengruber|José Salinas|Álvaro Núñez|John Donald","Nico Fernández Mercau|Aleix Febas|Marc Aguado|Gerard Hernández|Yago Santiago","Mourad El Ghezouani|Sory Kaba|Agustín Álvarez|Óscar Plano|Josan","Elche CF"],["LEVANTE UD","Andrés Fernández|Alfonso Pastor","Unai Elgezabal|Adrián de la Fuente|Diego Pampín|Andrés García|Jorge Cabello","Oriol Rey|Giorgi Kochorashvili|Pablo Martínez|Sergio Lozano|Carlos Álvarez","José Luis Morales|Roger Brugué|Iván Romero|Fabrício Santos","Levante UD"],["REAL OVIEDO","Aarón Escandell|Quentin Braat","David Costas|Dani Calvo|Oier Luengo|Rahim Alhassane|Lucas Ahijado","Santiago Colombatto|Kwasi Sibo|Jaime Seoane|Alberto del Moral","Alemão|Ilyas Chaira|Haissem Hassan|Sebas Moyano|Paulino de la Fuente","Real Oviedo"]],"seriea":[["INTER MILAN","Ivan Provedel|Josep Martínez|Raffaele Di Gennaro","Alessandro Bastoni|Benjamin Pavard|John Stones|Francesco Acerbi|Stefan de Vrij|Federico Dimarco|Djed Spence|Yann Aurel Bisseck|Carlos Augusto|Matteo Darmian","Nicolò Barella|Hakan Çalhanoğlu|Curtis Jones|Aleksandar Stanković|Henrikh Mkhitaryan|Davide Frattesi|Piotr Zieliński|Kristjan Asllani","Lautaro Martínez|Marcus Thuram|Mehdi Taremi","Inter Milan"],["NAPOLI","Alex Meret|Elia Caprile","Alessandro Buongiorno|Amir Rrahmani|Giovanni Di Lorenzo|Mathías Olivera|Leonardo Spinazzola|Rafa Marín|Juan Jesus","Scott McTominay|André-Frank Zambo Anguissa|Stanislav Lobotka|Billy Gilmour|Michael Folorunsho","Rasmus Højlund|Romelu Lukaku|Alisson Santos|Matteo Politano|David Neres|Giacomo Raspadori|Giovanni Simeone","SSC Napoli"],["AC MILAN","Mike Maignan|Marco Sportiello|Lorenzo Torriani","Theo Hernández|Mario Gila|Fikayo Tomori|Malick Thiaw|Matteo Gabbia|Strahinja Pavlović|Emerson Royal|Davide Calabria","Youssouf Fofana|Ruben Loftus-Cheek|Yunus Musah|Ismaël Bennacer","Gonçalo Ramos|Christian Pulisic|Diego Moreira|Álvaro Morata|Tammy Abraham|Samuel Chukwueze|Noah Okafor","AC Milan"],["JUVENTUS","Michele Di Gregorio|Mattia Perin|Carlo Pinsoglio","Bremer|Jhon Lucumí|Federico Gatti|Pierre Kalulu|Andrea Cambiaso|Juan Cabal|Nicolò Savona","Teun Koopmeiners|Khéphren Thuram|Manuel Locatelli|Douglas Luiz|Weston McKennie|Nicolò Fagioli","Dušan Vlahović|Randal Kolo Muani|Kenan Yıldız|Kerim Alajbegović|Francisco Conceição|Nico González|Timothy Weah|Samuel Mbangula|Jeff Ekhator","Juventus FC"],["ATALANTA","Marco Carnesecchi","Isak Hien|Berat Djimsiti|Sead Kolašinac|Odilon Kossounou|Raoul Bellanova|Davide Zappacosta","Éderson|Marten de Roon|Mario Pašalić|Lazar Samardžić|Marco Brescianini","Ademola Lookman|Mateo Retegui|Charles De Ketelaere|Nicolò Zaniolo|Gianluca Scamacca","Atalanta BC"],["AS ROMA","Mile Svilar|Mathew Ryan","Evan Ndicka|Gianluca Mancini|Konstantinos Koulierakis|Mats Hummels|Angeliño|Zeki Çelik|Mario Hermoso|Saud Abdulhamid","Manu Koné|Leandro Paredes|Lorenzo Pellegrini|Bryan Cristante|Niccolò Pisilli|Enzo Le Fée|Alexis Saelemaekers","Paulo Dybala|Santiago Castro|Donyell Malen|Rodrigo Mora|Artem Dovbyk|Matías Soulé|Stephan El Shaarawy|Tommaso Baldanzi|Eldor Shomurodov","AS Roma"],["LAZIO","Christos Mandas|Alessio Furlanetto","Alessio Romagnoli|Diogo Leite|Nuno Tavares|Manuel Lazzari|Adam Marušić|Patric|Luca Pellegrini","Mattéo Guendouzi|Nicolò Rovella|Fisayo Dele-Bashiru|Matías Vecino|Gaetano Castrovilli","Mattia Zaccagni|Valentín Castellanos|Boulaye Dia|Gustav Isaksen|Pedro|Tijjani Noslin|Loum Tchaouna","SS Lazio"],["FIORENTINA","David de Gea|Pietro Terracciano","Pietro Comuzzo|Luca Ranieri|Marin Pongračić|Robin Gosens|Dodô|Fabiano Parisi|Lucas Martínez Quarta","Edoardo Bove|Yacine Adli|Arthur Atta|Danilo Cataldi|Andrea Colpani|Rolando Mandragora|Amir Richardson","Moise Kean|Beto|Mateo Pellegrino|Albert Guðmundsson|Lucas Beltrán|Riccardo Sottil|Jonathan Ikoné|Christian Kouamé","ACF Fiorentina"],["BOLOGNA","Łukasz Skorupski|Federico Ravaglia","Sam Beukema|Stefan Posch|Juan Miranda|Charalampos Lykogiannis|Emil Holm|Nicolò Casale","Remo Freuler|Lewis Ferguson|Giovanni Fabbian|Michel Aebischer|Tommaso Pobega|Nikola Moro","Riccardo Orsolini|Dan Ndoye|Jens Odgaard|Thijs Dallinga|Samuel Iling-Junior","Bologna FC 1909"],["COMO 1907","Emil Audero","Trevoh Chalobah|Alberto Dossena|Marc-Oliver Kempf|Alberto Moreno|Ignace Van Der Brempt|Edoardo Goldaniga","Nico Paz|Máximo Perrone|Sergi Roberto|Lucas Da Cunha|Yannik Engelhardt","Patrick Cutrone|Gabriel Strefezza|Alieu Fadera|Andrea Belotti|Simone Verdi","Como 1907"],["TORINO","Vanja Milinković-Savić|Alberto Paleari","Saúl Coco|Guillermo Maripán|Adam Masina|Valentino Lazaro|Borna Sosa|Marcus Pedersen|Perr Schuurs","Samuele Ricci|Ivan Ilić|Nikola Vlašić|Karol Linetty|Gvidas Gineitis|Adrien Tameze","Duván Zapata|Che Adams|Antonio Sanabria|Yann Karamoh|Alieu Njie","Torino FC"],["GENOA","Pierluigi Gollini|Nicola Leali","Johan Vásquez|Koni De Winter|Mattia Bani|Aarón Martín|Alessandro Vogliacco|Brooke Norton-Cuffy","Morten Frendrup|Milan Badelj|Ruslan Malinovskyi|Fabio Miretti|Morten Thorsby","Andrea Pinamonti|Vitinha|Junior Messias|Caleb Ekuban","Genoa CFC"],["UDINESE","Maduka Okoye|Razvan Sava","Jaka Bijol|Lautaro Giannetti|Isaak Touré|Hassane Kamara|Kingsley Ehizibue|Thomas Kristensen","Sandi Lovrić|Jesper Karlström|Martín Payero|Oier Zarraga|Jurgen Ekkelenkamp","Lorenzo Lucca|Florian Thauvin|Keinan Davis|Brenner|Iker Bravo","Udinese Calcio"],["CAGLIARI","Simone Scuffet|Alen Sherri","Yerry Mina|Sebastiano Luperto|Gabriele Zappa|Tommaso Augello|Nadir Zortea|José Luis Palomino","Michel Adopo|Antoine Makoumbou|Razvan Marin|Gianluca Gaetano|Matteo Prati|Alessandro Deiola","Roberto Piccoli|Zito Luvumbo|Nicolas Viola|Gianluca Lapadula|Leonardo Pavoletti","Cagliari Calcio"],["PARMA","Leandro Chichizola|Edoardo Corvi","Enrico Delprato|Botond Balogh|Emanuele Valeri|Woyo Coulibaly","Adrián Bernabé|Simon Sohm|Hernani|Mandela Keita|Nahuel Estévez","Dennis Man|Ange-Yoan Bonny|Valentin Mihăilă|Matteo Cancellieri|Pontus Almqvist|Gabriel Charpentier","Parma Calcio 1913"],["US SASSUOLO CALCIO","Horatiu Moldovan|Giacomo Satalino","Josh Doig|Filippo Romagna|Cas Odenthal|Jeremy Toljan|Yeferson Paz","Kristian Thorstvedt|Daniel Boloca|Pedro Obiang|Edoardo Iannoni|Fabrizio Caligara","Domenico Berardi|Armand Laurienté|Samuele Mulattieri|Nicholas Pierini|Cristian Volpato","US Sassuolo Calcio"],["US LECCE","Wladimiro Falcone|Christian Früchtl","Federico Baschirotto|Kialonda Gaspar|Antonino Gallo|Frédéric Guilbert|Andy Pelmard","Ylber Ramadani|Lassana Coulibaly|Hamza Rafia|Balthazar Pierret|Rémi Oudin","Nikola Krstović|Lameck Banda|Tete Morente|Ante Rebić|Nicola Sansone","US Lecce"],["HELLAS VERONA","Lorenzo Montipò|Simone Perilli","Diego Coppola|Giangiacomo Magnani|Jackson Tchatchoua|Domagoj Bradarić|Paweł Dawidowicz|Martin Frese","Ondrej Duda|Reda Belahyane|Suat Serdar|Abdou Harroui|Tomáš Suslov|Darko Lazović","Casper Tengstedt|Amin Sarr|Daniel Mosquera|Dailon Livramento|Grigoris Kastanos","Hellas Verona"],["US CREMONESE","Andrea Fulignati|Gianluca Saro","Matteo Bianchetti|Luca Ravanelli|Valentin Antov|Leonardo Sernicola|Giacomo Quagliata","Michele Castagnetti|Jari Vandeputte|Franco Vázquez|Charles Pickel|Zan Majer","Manuel De Luca|Federico Bonazzoli|Dennis Johnsen|Marco Nasti","US Cremonese"],["PISA SC","Adrian Šemper|Nicolás","Simone Canestrelli|Antonio Caracciolo|Giovanni Bonfanti|Pietro Beruatto|Idrissa Touré","Marius Marin|Gabriele Piccinini|Oliver Abildgaard|Malthe Højholt","Matteo Tramoni|Stefano Moreo|Alexander Lind|Nicholas Bonfanti|Emanuel Vignato","Pisa SC"]],"bundes":[["BAYERN MUNCHEN","Manuel Neuer|Daniel Peretz|Sven Ulreich","Dayot Upamecano|Kim Min-jae|Jonathan Tah|Alphonso Davies|Nathaniel Brown|Raphaël Guerreiro|Hiroki Ito|Sacha Boey|Josip Stanišić","Jamal Musiala|Joshua Kimmich|Ismael Saibari|Aleksandar Pavlović|Konrad Laimer","Harry Kane|Michael Olise|Luis Díaz|Serge Gnabry","FC Bayern München"],["BORUSSIA DORTMUND","Gregor Kobel|Alexander Meyer","Nico Schlotterbeck|Waldemar Anton|Niklas Süle|Julian Ryerson|Ramy Bensebaini|Yan Couto","Julian Brandt|Konstantinos Karetsas|Giannis Konstantelias|Ethan Nwaneri|Marcel Sabitzer|Felix Nmecha|Pascal Groß|Emre Can|Giovanni Reyna","Serhou Guirassy|Maximilian Beier","Borussia Dortmund"],["BAYER LEVERKUSEN","Lukáš Hrádecký|Matěj Kovář","Edmond Tapsoba|Facundo Medina|Miguel Gutiérrez|Nordi Mukiele|Jeanuël Belocian","Granit Xhaka|Robert Andrich|Exequiel Palacios|Aleix García|Jonas Hofmann","Victor Boniface|Patrik Schick|Martin Terrier|Amine Adli|Nathan Tella","Bayer 04 Leverkusen"],["RB LEIPZIG","Péter Gulácsi|Maarten Vandevoordt","Willi Orbán|Castello Lukeba|Maxime Estève|David Raum|Benjamin Henrichs|Lutsharel Geertruida|Lukas Klostermann","Amadou Haidara|Neil El Aynaoui|Arthur Vermeeren|Christoph Baumgartner|Nicolas Seiwald|Kevin Kampl","Antonio Nusa|Yussuf Poulsen|André Silva","RB Leipzig"],["VFB STUTTGART","Alexander Nübel|Fabian Bredlow","Jeff Chabot|Anthony Rouault|Maximilian Mittelstädt|Josha Vagnoman|Ramon Hendriks|Ameen Al-Dakhil|Dan-Axel Zagadou","Angelo Stiller|Atakan Karazor|Enzo Millot|Chris Führich|Fabian Rieder|Yannik Keitel","Deniz Undav|Ermedin Demirović|Jamie Leweling|El Bilal Touré|Nick Woltemade","VfB Stuttgart"],["EINTRACHT FRANKFURT","Kevin Trapp|Kauã Santos","Robin Koch|Arthur Theate|Tuta|Rasmus Kristensen|Niels Nkounkou","Hugo Larsson|Raphael Onyedika|Ellyes Skhiri|Noel Aseko|Mario Götze|Farès Chaïbi|Can Uzun|Junior Dina Ebimbe","Ansgar Knauff|Igor Matanović|Jean-Mattéo Bahoya","Eintracht Frankfurt"],["SC FREIBURG","Noah Atubolu|Florian Müller","Matthias Ginter|Philipp Lienhart|Christian Günter|Lukas Kübler|Max Rosenfelder|Jordy Makengo","Maximilian Eggestein|Patrick Osterhage|Vincenzo Grifo|Ritsu Dōan|Nicolas Höfler","Junior Adamu|Lucas Höler|Michael Gregoritsch|Eren Dinkçi","SC Freiburg"],["TSG HOFFENHEIM","Oliver Baumann|Luca Philipp","Kevin Akpoguma|Arthur Chaves|Valentin Gendrey|Alexander Prass|Stanley Nsoki|Pavel Kadeřábek","Anton Stach|Tom Bischof|Andrej Kramarić|Dennis Geiger|Florian Grillitsch","Adam Hložek|Marius Bülter|Max Moerstedt|Haris Tabaković|Ihlas Bebou","TSG Hoffenheim"],["WERDER BREMEN","Michael Zetterer|Mio Backhaus","Marco Friedl|Niklas Stark|Anthony Jung|Mitchell Weiser|Derrick Köhn|Julian Malatini","Romano Schmid|Jens Stage|Senne Lynen|Leonardo Bittencourt|Skelly Alvero","Marvin Ducksch|Justin Njinmah|Marco Grüll|Keke Topp|Oliver Burke","Werder Bremen"],["VFL WOLFSBURG","Kamil Grabara|Marius Müller","Denis Vavro|Joakim Mæhle|Ridle Baku|Sebastiaan Bornauw|Kilian Fischer","Maximilian Arnold|Mattias Svanberg|Bence Dárdai|Yannick Gerhardt|Lovro Majer|Patrick Wimmer","Mohamed Amoura|Jonas Wind|Tiago Tomás|Lukas Nmecha|Kevin Behrens","VfL Wolfsburg"],["BORUSSIA MONCHENGLADBACH","Moritz Nicolas|Jonas Omlin","Ko Itakura|Nico Elvedi|Joe Scally|Lukas Ullrich|Luca Netz|Marvin Friedrich","Julian Weigl|Rocco Reitz|Kevin Stöger|Philipp Sander|Florian Neuhaus","Tim Kleindienst|Alassane Pléa|Franck Honorat|Robin Hack|Tomáš Čvančara","Borussia Mönchengladbach"],["FSV MAINZ 05","Robin Zentner|Lasse Rieß","Moritz Jenz|Dominik Kohr|Stefan Bell|Phillipp Mwene|Anthony Caci|Andreas Hanche-Olsen","Nadiem Amiri|Kaishu Sano|Jae-sung Lee|Paul Nebel|Hyun-seok Hong","Jonathan Burkardt|Armindo Sieb|Nelson Weiper|Karim Onisiwo","1. FSV Mainz 05"],["FC AUGSBURG","Nediljko Labrović|Finn Dahmen","Jeffrey Gouweleeuw|Keven Schlotterbeck|Chrislain Matsima|Dimitrios Giannoulis|Marius Wolf|Mads Pedersen","Elvis Rexhbeçaj|Frank Onyeka|Kristijan Jakić|Arne Maier|Alexis Claude-Maurice","Phillip Tietz|Samuel Essende|Steve Mounié|Yusuf Kabadayı|Ruben Vargas","FC Augsburg"],["UNION BERLIN","Frederik Rønnow|Alexander Schwolow","Danilho Doekhi|Kevin Vogt|Tom Rothe|Christopher Trimmel|Josip Juranović","Rani Khedira|Lucas Tousart|András Schäfer|László Bénes|Jeong Woo-yeong","Benedict Hollerbach|Jordan Siebatcheu|Yorbe Vertessen|Kevin Volland|Andrej Ilić","Union Berlin"],["1. FC KOLN","Marvin Schwäbe|Jonas Urbig","Timo Hübers|Julian Pauli|Leart Paqarada|Jan Thielmann|Dominique Heintz","Eric Martel|Dejan Ljubičić|Denis Huseinbašić|Linton Maina|Mathias Olesen","Tim Lemperle|Damion Downs|Luca Waldschmidt|Mark Uth|Steffen Tigges","1. FC Köln"],["FC ST. PAULI","Nikola Vasilj|Ben Voll","Hauke Wahl|Eric Smith|Karol Mets|Manolis Saliakas|Philipp Treu|Lars Ritzka","Jackson Irvine|Carlo Boukhalfa|Robert Wagner|Connor Metcalfe","Johannes Eggestein|Morgan Guilavogui|Oladapo Afolayan|Elias Saad|Andreas Albers","FC St. Pauli"],["1. FC HEIDENHEIM","Kevin Müller|Frank Feller","Patrick Mainka|Benedikt Gimber|Jonas Föhrenbach|Omar Traoré|Tim Siersleben","Lennard Maloney|Jan Schöppner|Paul Wanner|Niklas Dorsch|Adrian Beck","Marvin Pieringer|Léo Scienza|Mikkel Kaufmann|Sirlord Conteh|Mathias Honsak","1. FC Heidenheim"],["VFL BOCHUM","Patrick Drewes|Timo Horn","Ivan Ordets|Jakov Medić|Bernardo|Felix Passlack|Maximilian Wittek|Erhan Mašović","Ibrahima Sissoko|Anthony Losilla|Matúš Bero|Dani de Wit|Lukas Daschner","Philipp Hofmann|Myron Boadu|Moritz Broschinski|Gerrit Holtmann|Koji Miyoshi","VfL Bochum"]],"ligue1":[["PARIS SAINT-GERMAIN","Matvey Safonov|Arnau Tenas","Marquinhos|Willian Pacho|Achraf Hakimi|Nuno Mendes|Lucas Digne|Lucas Beraldo|Lucas Hernández|Presnel Kimpembe","Vitinha|João Neves|Warren Zaïre-Emery|Fabián Ruiz|Maghnes Akliouche|Senny Mayulu","Ousmane Dembélé|Khvicha Kvaratskhelia|Désiré Doué|Ferran Torres|Mika Godts|Marco Asensio","Paris Saint-Germain"],["AS MONACO","Radosław Majecki|Philipp Köhn","Wilfried Singo|Thilo Kehrer|Sadibou Sané|Vanderson|Caio Henrique|Mohammed Salisu|Christian Mawissa|Kassoum Ouattara","Denis Zakaria|Lamine Camara|Aleksandr Golovin|Takumi Minamino|Soungoutou Magassa","Breel Embolo|Matthis Abline|Ansu Fati|Folarin Balogun|Eliesse Ben Seghir|George Ilenikhena|Krépin Diatta","AS Monaco"],["OLYMPIQUE MARSEILLE","Jeffrey de Lange|Rubén Blanco","Leonardo Balerdi|Lilian Brassier|Amir Murillo|Quentin Merlin|Derek Cornelius|Pol Lirola|Ulisses Garcia","Pierre-Emile Højbjerg|Adrien Rabiot|Geoffrey Kondogbia|Valentin Rongier|Amine Harit|Ismaël Koné","Mason Greenwood|Luis Henrique|Elye Wahi|Neal Maupay|Jonathan Rowe","Olympique de Marseille"],["OLYMPIQUE LYON","Lucas Perri|Rémy Descamps","Moussa Niakhaté|Duje Ćaleta-Car|Nicolás Tagliafico|Ainsley Maitland-Niles|Abner Vinícius|Clinton Mata","Corentin Tolisso|Nemanja Matić|Maxence Caqueret|Mads Bidstrup|Tanner Tessmann|Jordan Veretout","Alexandre Lacazette|Loïs Openda|Georges Mikautadze|Julien Duranville|Ernest Nuamah|Saïd Benrahma|Wilfried Zaha","Olympique Lyonnais"],["LILLE OSC","Lucas Chevalier|Vito Mannone","Bafodé Diakité|Alexsandro|Gabriel Gudmundsson|Tiago Santos|Ismaily|Aïssa Mandi","Benjamin André|Angel Gomes|Rémy Cabella|Ngal'ayel Mukau|André Gomes","Jonathan David|Edon Zhegrova|Osame Sahraoui|Matias Fernandez-Pardo|Mohamed Bayo","LOSC Lille"],["RC LENS","Brice Samba|Hervé Koffi","Abdukodir Khusanov|Przemysław Frankowski|Deiver Machado|Jonathan Gradit|Jhoanner Chávez","Andy Diouf|Adrien Thomasson|Angelo Fulgini|Nampalys Mendy","Florian Sotoca|M'Bala Nzola|Wesley Saïd|Rémy Labeau Lascary|Anass Zaroury","RC Lens"],["OGC NICE","Marcin Bułka|Maxime Dupé","Dante|Moïse Bombito|Youssouf Ndayishimiye|Jonathan Clauss|Melvin Bard|Ali Abdi","Hicham Boudaoui|Pablo Rosario|Tanguy Ndombele|Sofiane Diop|Morgan Sanson","Evann Guessand|Jérémie Boga|Mohamed-Ali Cho|Gaëtan Laborde|Youssoufa Moukoko|Terem Moffi","OGC Nice"],["STADE RENNAIS","Steve Mandanda|Gauthier Gallon","Christopher Wooh|Alidu Seidu|Leo Østigård|Adrien Truffert|Hans Hateboer|Lorenz Assignon|Mikayil Faye","Ludovic Blas|Azor Matusiwa|Glen Kamara|Baptiste Santamaria|Jordan James","Arnaud Kalimuendo|Amine Gouiri|Albert Grønbæk|Jota|Carlos Andrés Gómez","Stade Rennais FC"],["RC STRASBOURG","Đorđe Petrović|Karl-Johan Johnsson","Mamadou Sarr|Abakar Sylla|Guéla Doué|Marvin Senaya|Saïdou Sow","Habib Diarra|Ismaël Doukouré|Félix Lemaréchal|Pape Diong","Emanuel Emegha|Dilane Bakwa|Sebastian Nanasi|Sékou Mara","RC Strasbourg Alsace"],["STADE BRESTOIS","Marco Bizot|Grégoire Coudert","Brendan Chardonnet|Soumaïla Coulibaly|Kenny Lala|Massadio Haïdara|Julien Le Cardinal|Jordan Amavi","Pierre Lees-Melou|Mahdi Camara|Hugo Magnetti|Romain Faivre|Kamory Doumbia","Ludovic Ajorque|Romain Del Castillo|Mama Baldé|Abdallah Sima|Ibrahim Salah","Stade Brestois 29"],["TOULOUSE FC","Guillaume Restes|Kjetil Haug","Charlie Cresswell|Rasmus Nicolaisen|Mark McKenzie|Gabriel Suazo|Aron Dønnum|Warren Kamanzi","Cristian Cásseres Jr.|Vincent Sierro|Yann Gboho|Niklas Schmidt|Miha Zajc","Zakaria Aboukhlal|Joshua King|Frank Magri|Shavy Babicka","Toulouse FC"],["FC NANTES","Alban Lafont|Patrik Carlgren","Nathan Zézé|Jean-Charles Castelletto|Nicolas Pallois|Nicolas Cozza|Kelvin Amian","Pedro Chirivella|Douglas Augusto|Johann Lepenant|Sorba Thomas|Florent Mollet","Moses Simon|Mostafa Mohamed|Tino Kadewere|Ignatius Ganago","FC Nantes"],["PARIS FC","Obed Nkambadio|Rémy Riou","Moustapha Mbow|Timothée Kolodziejczak|Tuomas Ollila|Sofiane Alakouch|Samir Chergui","Maxime Lopez|Vincent Marchetti|Adama Camara|Ilan Kebbal|Lohann Doucet","Jean-Philippe Krasso|Nouha Dicko|Alimami Gory|Julien Lopez|Pierre-Yves Hamel","Paris FC"],["FC LORIENT","Yvon Mvogo|Benjamin Leroy","Montassar Talbi|Formose Mendy|Darlin Yongwa|Gédéon Kalulu|Nathaniel Adjei","Laurent Abergel|Julien Ponceau|Arthur Avom|Jean-Victor Makengo","Eli Junior Kroupi|Mohamed Bamba|Sambou Soumano|Panos Katseris|Pablo Pagis","FC Lorient"],["LE HAVRE AC","Arthur Desmas|Mathieu Gorgelin","Arouna Sangante|Gautier Lloris|Étienne Youte Kinkoue|Christopher Operi|Loïc Nego","Abdoulaye Touré|Yassine Kechta|Daler Kuzyaev|Rassoul Ndiaye","Emmanuel Sabbi|Josué Casimir|André Ayew|Antoine Joujou|Ilyes Housni","Le Havre AC"],["FC METZ","Alexandre Oukidja|Pape Sy","Ismaël Traoré|Matthieu Udol|Koffi Kouao|Maxime Colin","Gauthier Hein|Jessy Deminguet|Benjamin Stambouli|Alpha Touré","Cheikh Sabaly|Pape Amadou Diallo|Idrissa Gueye|Simon Elisor|Joel Asoro","FC Metz"],["AJ AUXERRE","Donovan Léon|Théo De Percin","Jubal|Sinaly Diomandé|Clément Akpa|Gideon Mensah|Ki-Jana Hoever|Paul Joly","Elisha Owusu|Kévin Danois|Rayan Raveloson|Hamed Junior Traorè","Gaëtan Perrin|Lassine Sinayoko|Theo Bair|Ado Onaiwu|Florian Ayé","AJ Auxerre"],["ANGERS SCO","Yahia Fofana|Melvin Zinga","Emmanuel Biumla|Jordan Lefort|Florent Hanin|Carlens Arcus|Lilian Raolisoa","Himad Abdelli|Jean-Eudes Aholou|Haris Belkebla|Pierrick Capelle","Esteban Lepaul|Jim Allevinah|Farid El Melali|Ibrahima Niane|Bamba Dieng","Angers SCO"]],"ered":[["PSV EINDHOVEN","Walter Benítez|Joël Drommel","Olivier Boscagli|Ryan Flamingo|Sergiño Dest|Matteo Dams|Mauro Júnior|Richard Ledezma|Adamo Nagalo|Rick Karsdorp","Joey Veerman|Jerdy Schouten|Malik Tillman|Guus Til|Isaac Babadi|Tygo Land","Luuk de Jong|Johan Bakayoko|Noa Lang|Ricardo Pepi|Hirving Lozano|Ivan Perišić|Couhaib Driouech","PSV Eindhoven"],["AJAX AMSTERDAM","Marc-André ter Stegen|Remko Pasveer|Diant Ramaj|Jay Gorter","Jorrel Hato|Josip Šutalo|Devyne Rensch|Ahmetcan Kaplan|Daniele Rugani|Anton Gaaei|Youri Baas|Owen Wijndal","Jordan Henderson|Kenneth Taylor|Kian Fitz-Jim|Branco van den Boomen|Davy Klaassen|Kristian Hlynsson|Steven Berghuis","Brian Brobbey|Wout Weghorst|Bertrand Traoré|Chuba Akpom|Christian Rasmussen","AFC Ajax"],["FEYENOORD","Timon Wellenreuther|Justin Bijlow","Dávid Hancko|Gernot Trauner|Quilindschy Hartman|Hugo Bueno|Jordan Lotomba|Thomas Beelen|Givairo Read","Quinten Timber|Hwang In-beom|Antoni Milambo|Ramiz Zerrouki|Calvin Stengs|Gjivai Zechiël|Chris-Kévin Nadje","Marcos Leonardo|Santiago Giménez|Igor Paixão|Ayase Ueda|Anis Hadj Moussa|Ibrahim Osman|Julián Carranza","Feyenoord Rotterdam"],["AZ ALKMAAR","Rome-Jayden Owusu-Oduro|Jeroen Zoet","Wouter Goes|Alexandre Penetra|David Møller Wolfe|Seiya Maikuma|Bruno Martins Indi|Maxim Dekker|Mees de Wit","Jordy Clasie|Sven Mijnans|Peer Koopmeiners|Kristijan Belić|Zico Buurmeester|Kees Smit","Troy Parrott|Ruben van Bommel|Ibrahim Sadiq|Ernest Poku|Jayden Addai|Mexx Meerdink","AZ Alkmaar"],["FC TWENTE","Lars Unnerstall|Przemysław Tytoń","Mees Hilgers|Max Bruns|Anass Salah-Eddine|Bart van Rooij|Gustaf Lagerbielke|Alec Van Hoorenbeeck|Bas Kuipers","Sem Steijn|Michal Sadílek|Youri Regeer|Mathias Kjølø|Michel Vlap|Carel Eiting","Sam Lammers|Ricky van Wolfswinkel|Mitchell van Bergen|Daan Rots|Sayfallah Ltaief","FC Twente"],["FC UTRECHT","Vasilis Barkas|Michael Brouwer","Mike van der Hoorn|Nick Viergever|Souffian El Karouani|Siebe Horemans|Matisse Didden|Niklas Vesterlund","Paxten Aaronson|Alonzo Engwanda|Can Bozdoğan|Jens Toornstra|Oscar Fraulo|Zidane Iqbal","Noah Ohio|Yoann Cathline|Miguel Rodríguez|Taylor Booth|David Min|Ole Romeny","FC Utrecht"],["GO AHEAD EAGLES","Luca Plogmann|Jari De Busser","Gerrit Nauber|Joris Kramer|Dean James|Mats Deijl|Aske Adelgaard|Jamal Amofa","Jakob Breum|Evert Linthorst|Enric Llansana|Calvin Twigt|Søren Tengstedt","Oliver Edvardsen|Victor Edvardsen|Bobby Adekanye|Mathis Suray|Finn Stokkers","Go Ahead Eagles"],["NEC NIJMEGEN","Robin Roefs|Stijn van Gassel","Iván Márquez|Bram Nuytinck|Calvin Verdonk|Brayann Pereira|Philippe Sandler|Thomas Ouwejan","Dirk Proper|Kodai Sano|Mees Hoedemakers|Lasse Schöne|Rober González","Koki Ogawa|Sontje Hansen|Vito van Crooij|Kento Shiogai|Sami Ouaissa","NEC Nijmegen"],["SPARTA ROTTERDAM","Nick Olij|Youri Schoonderwaldt","Mike Eerdhuijzen|Teo Quintero|Djevencio van der Kust|Saïd Bakari|Rick Meissen|Boyd Reith","Joshua Kitolano|Arno Verschueren|Julian Baas|Pelle Clement|Metinho","Tobias Lauritsen|Camiel Neghli|Shunsuke Mito|Kayky|Mohamed Nassoh","Sparta Rotterdam"],["SC HEERENVEEN","Andries Noppert|Mickey van der Hart","Pawel Bochniewicz|Sam Kersten|Mats Köhlert|Oliver Braude|Nikolai Hopland|Hussein Ali","Luuk Brouwers|Simon Olsson|Levi Smans|Espen van Ee|Amara Condé","Ion Nicolaescu|Jacob Trenskow|Ilias Sebaoui|Ché Nunnely|Danilo Al-Saed","SC Heerenveen"],["FC GRONINGEN","Etienne Vaessen|Hidde Jurjus","Thijmen Blokzijl|Marco Rente|Marvin Peersman|Leandro Bacuna|Wouter Prins|Finn Stam","Johan Hove|Stije Resink|Tika de Jonge|Luciano Valente|Thijs Oosting","Romano Postema|Thom van Bergen|Brynjólfur Willumsson|Rui Mendes|Jorg Schreuders","FC Groningen"],["PEC ZWOLLE","Jasper Schendelaar|Mike Hauptmeijer","Anselmo García MacNulty|Simon Graves|Thierry Lutonda|Sherel Floranus|Damian van der Haar|Olivier Aertssen","Davy van den Berg|Anouar El Azzouzi|Jamiro Monteiro|Younes Namli|Odysseus Velanas","Dylan Vente|Filip Krastev|Dylan Mbayo|Kaj de Rooij|Thomas Buitink","PEC Zwolle"],["FORTUNA SITTARD","Mattijs Branderhorst|Luuk Koopmans","Rodrigo Guth|Shawn Adewoye|Mitchell Dijks|Ivo Pinto|Syb van Ottele|Jasper Dahlhaus","Alen Halilović|Loreintz Rosier|Ryan Fosso|Samuel Bastien|Ezequiel Bullaude","Kristoffer Peterson|Kaj Sierhuis|Makan Aïko|Josip Mitrović|Alessio Da Cruz","Fortuna Sittard"],["HERACLES ALMELO","Fabian de Keijzer|Timo Jansink","Damon Mirani|Ivan Mesík|Ruben Roosken|Jannes Wieckhoff|Mimeirhel Benita|Justin Hoogma","Brian De Keersmaecker|Jan Žambůrek|Sem Scheperman|Thomas Bruns|Shiloh 't Zand","Luka Kulenović|Mario Engels|Bryan Limbombe|Juho Talvitie|Jizz Hornkamp","Heracles Almelo"],["NAC BREDA","Daniel Bielica|Tein Troost","Jan Van den Bergh|Leo Greiml|Boy Kemper|Boyd Lucassen|Terence Kongolo|Cherrion Valerius","Clint Leemans|Maximilien Balard|Dominik Janošek|Raul Paula|Matthew Garbett","Elías Már Ómarsson|Kacper Kostorz|Sana Fernandes|Roy Kuijpers|Adam Kaied","NAC Breda"],["RKC WAALWIJK","Jeroen Houwen|Yanick van Osch","Roshon van Eijma|Liam van Gelderen|Juan Familia-Castillo|Julian Lelieveld|Luuk Wouters","Godfried Roemeratoe|Yassin Oukili|Daouda Weidmann|Tim van de Loo|Richard van der Venne","Oskar Zawada|Richonell Margaret|Denilho Cleonise|Michiel Kramer|Silvester van der Water","RKC Waalwijk"],["WILLEM II TILBURG","Thomas Didillon-Hödl|Joshua Smits","Raffael Behounek|Erik Schouten|Rúnar Þór Sigurgeirsson|Tommy St. Jago|Mickaël Tirpan|Rob Nizet","Jesse Bosch|Amine Lachkar|Cisse Sandra|Ringo Meerveld|Boris Lambert","Kyan Vaesen|Jeremy Bokila|Nick Doodeman|Emilio Kehrer|Amar Fatah","Willem II Tilburg"],["ALMERE CITY FC","Nordin Bakker|Jonas Wendlinger","Joey Jacobs|Théo Barbet|Vasilios Zagaritis|Hamdi Akujobi|James Lawrence|Ricardo Visus","Anas Tahiri|J. de Kamp|Alex Carbonell|Peer Koopmeiners|Alex Balboa","Thomas Robinet|Kornelius Hansen|Junior Kadile|Baptiste Guillaume|Logan Delaurier-Chaubet","Almere City FC"]],"liga_pt":[["SPORTING CP","Franco Israel|Vladan Kovačević","Gonçalo Inácio|Zeno Debast|Jeremiah St. Juste|Eduardo Quaresma|Matheus Reis|Nuno Santos|Iván Fresneda","Sergi Altimira|Hidemasa Morita|Pedro Gonçalves|Daniel Bragança|João Simões","Geovany Quenda|Marcus Edwards|Conrad Harder|Maximiliano Araújo","Sporting CP"],["SL BENFICA","Anatoliy Trubin|Samuel Soares","António Silva|Alessandro Circati|Nicolás Otamendi|Tomás Araújo|Alexander Bah|Jan-Niklas Beste|Issa Kaboré","João Palhinha|Orkun Kökçü|Fredrik Aursnes|Florentino Luís|Renato Sanches|Leandro Barreiro|Benjamín Rollheiser","Jhon Durán|Kerem Aktürkoğlu|Vangelis Pavlidis|Zeki Amdouni|Arthur Cabral|Andreas Schjelderup|Gianluca Prestianni","SL Benfica"],["FC PORTO","Diogo Costa|Cláudio Ramos","Nehuén Pérez|Otávio|Tiago Djaló|Francisco Moura|João Mário|Martim Fernandes|Zé Pedro|Wendell","Alan Varela|Nico González|Stephen Eustáquio|Fábio Vieira|Vasco Sousa|Marko Grujić|André Franco","Samu Omorodion|Galeno|Pepê|Danny Namaso|Iván Jaime|Gonçalo Borges|Deniz Gül","FC Porto"],["SC BRAGA","Matheus|Tiago Sá","Sikou Niakaté|Bright Arrey-Mbi|Adrián Marín|Víctor Gómez|Paulo Oliveira|Robson Bambu|Yuri Ribeiro","Rodrigo Zalazar|João Moutinho|Vitor Carvalho|Jean-Baptiste Gorby|André Horta|Ismaël Gharbi","Ricardo Horta|Bruma|Amine El Ouazzani|Roberto Fernández|Gabri Martínez|Roger Fernandes","SC Braga"],["VITORIA GUIMARAES","Bruno Varela|Charles","Toni Borevković|Jorge Fernandes|João Mendes|Alberto Baio|Tomás Ribeiro|Bruno Gaspar","Tiago Silva|Tomás Händel|Manu Silva|João Mendes|Samu|Nuno Santos","Nélson Oliveira|Kaio César|Jesús Ramírez|Chucho Ramírez|Telmo Arcanjo","Vitória SC (Vitória de Guimarães)"],["FC FAMALICAO","Ivan Zlobin|Lazar Carević","Enea Mihaj|Justin de Haas|Francisco Moura|Rodrigo Pinheiro|Riccieli|Lucas Calegari","Zaydou Youssouf|Mirko Topić|Gustavo Sá|Mathias de Amorim|Tom van de Looi","Óscar Aranda|Sorriso|Mario González|Rochinha|Gil Dias","FC Famalicão"],["GIL VICENTE FC","Andrew|Brian Araújo","Rúben Fernandes|Jonathan Buatu|Sandro Cruz|Zé Carlos|Josué Sá|Marvin Elimbi","Mory Gbane|Kanya Fujimoto|Santi García|Facundo Cáseres|Jesús Castillo","Félix Correia|Jorge Aguirre|Tidjany Touré|Pablo|Jordi Mboula","Gil Vicente FC"],["MOREIRENSE FC","Kewin|Caio Secco","Maracás|Marcelo|Godfried Frimpong|Dinis Pinto|Carlos Ponck|Fabiano","Lawrence Ofori|Alan|Gonçalo Franco|Rúben Ismael|Sidnei Tavares","Luís Asué|Madson|Gabrielzinho|Jeremy Antonisse|Guilherme Schettine","Moreirense FC"],["GD ESTORIL PRAIA","Joel Robles|Kevin Chamorro","Pedro Álvaro|Kevin Boma|Pedro Amaral|Wagner Pina|Mangala|Volnei Feltes","Jordan Holsgrove|Xeka|Vinícius Zanocelo|Jandro Orellana","Alejandro Marqués|Begraoui|Hélder Costa|Fabrício Garcia|André Lacximicant","GD Estoril Praia"],["CASA PIA AC","Patrick Sequeira|Ricardo Batista","João Goulart|José Fonte|Duplexe Tchamba|Leonardo Lelo|Gaizka Larrazabal|Nermin Zolotić","Andrian Kraev|Rafael Brito|Telasco Segovia|Beni Mukendi|Miguel Sousa","Cassiano|Nuno Moreira|Max Svensson|Jérémy Livolant|Henrique Pereira","Casa Pia AC"],["RIO AVE FC","Jhonatan|Cezary Miszta","Aderllan Santos|Patrick William|Omar Richards|Marious Vrousai|Jonathan Panzo|Renato Pantalon","Amine Oudrhiri|Demir Ege Tıknaz|João Novais|Brandon Aguilera|Martim Neto","Clayton|Kiko Bondoso|Fábio Ronaldo|Tiago Morais|Hassan","Rio Ave FC"],["BOAVISTA FC","João Gonçalves|César","Rodrigo Abascal|Vincent Sasso|Bruno Onyemaechi|Pedro Gomes|Filipe Ferreira","Seba Pérez|Ilija Vukotić|Miguel Reisinho|Joel Silva|Ibrahima Camará","Róbert Boženík|Salvador Agra|Bruno Lourenço|Tiago Machado|Martim Tavares","Boavista FC"],["FC AROUCA","Nico Mantl|João Valido","Chico Lamba|José Fontán|Weverson|Tiago Esgaio|Nino Galović|Matías Rocha","David Simão|Morlaye Sylla|Pedro Moreira|Fukui Taichi|Ivo Rodrigues","Jason|Cristo González|Henrique Araújo|Alfonso Trezza|Güven Yalçın","FC Arouca"],["CD SANTA CLARA","Gabriel Batista|Neneca","Luís Rocha|Frederico Venâncio|Matheus Pereira|Lucas Soares|Sidney Lima","Adriano Firmino|Pedro Ferreira|Serginho|Klismahn|Daniel Borges","Vinícius Lopes|Gabriel Silva|Alisson Safira|Ricardinho|João Costa","CD Santa Clara"],["CD NACIONAL","Lucas França|Rui Encarnação","Ulisses|Zé Vitor|José Gomes|Gustavo Garcia|João Aurélio","Matheus Dias|Luís Esteves|Bruno Costa|Daniel Penha|Djibril Soumaré","Adrián Butzke|Nigel Thomas|Rúben Macedo|Dudu|Isaac","CD Nacional"],["AVS FUTEBOL SAD","Guillermo Ochoa|Simão Bertelli","Baptiste Roux|Cristian Devenish|Kiki Afonso|Fernando Fonseca|Jorge Teixeira|Ignacio Rodríguez","Jaume Grau|Gustavo Assunção|Lucas Piazon|Giorgi Aburjania|Luís Silva","Nenê|John Mercado|Tunde Akinsola|Rodrigo Ribeiro|Zé Luís","AVS Futebol SAD"],["CF ESTRELA DA AMADORA","Bruno Brígido|Marko Gudžulić","Miguel Lopes|Ferro|Rúben Lima|Danilo Veiga|Tiago Gabriel|Issiar Dramé","Leonel Bucca|Igor Jesus|Paulo Moreira|Manuel Keliano|Alan Ruiz","Kikas|Rodrigo Pinho|Jovane Cabral|André Luiz|Nani","CF Estrela da Amadora"],["SC FARENSE","Ricardo Velho|Kaique","Lucas Áfrico|Marco Moreno|Talys|Pastor|Artur Jorge|Raúl Silva","Cláudio Falcão|Angelo Neto|Filipe Soares|Rafael Barbosa|Miguel Menino","Tomané|Álex Bermejo|Elves Baldé|Marco Matias|Darío Poveda","SC Farense"]],"spl":[["AL-HILAL","Yassine Bounou|Mohammed Al-Owais","Kalidou Koulibaly|Ali Al-Bulayhi|Renan Lodi|Hassan Tambakti|Yasser Al-Shahrani|Moteb Al-Harbi","Rúben Neves|Sergej Milinković-Savić|Mohamed Kanno|Nasser Al-Dawsari|Musab Al-Juwayr","Aleksandar Mitrović|Ollie Watkins|Darwin Núñez|Crysencio Summerville|Malcom|Salem Al-Dawsari|Abdullah Al-Hamdan","Al-Hilal SFC"],["AL-NASSR","Bento|Nawaf Al-Aqidi","Aymeric Laporte|Mohamed Simakan|Sultan Al-Ghannam|Alex Telles|Ali Lajami|Salem Al-Najdi","Marcelo Brozović|Otávio|Abdullah Al-Khaibari|Sami Al-Najei|Ali Al-Hassan","Cristiano Ronaldo|Sadio Mané|Anderson Talisca|Ângelo Gabriel|Wesley|Abdulrahman Ghareeb","Al-Nassr FC"],["AL-ITTIHAD","Predrag Rajković|Hamed Al-Shanqiti","Danilo Pereira|Luiz Felipe|Hassan Kadesh|Muhannad Al-Shanqeeti|Mario Mitaj|Saad Al-Mousa|Fawaz Al-Sqoor","N'Golo Kanté|Fabinho|Houssem Aouar|Awad Al-Nashri|Hamed Al-Ghamdi","Karim Benzema|Moussa Diaby|Steven Bergwijn|Saleh Al-Shehri|Abdulrahman Al-Aboud","Al-Ittihad Club"],["AL-AHLI","Édouard Mendy|Abdulrahman Al-Sanbi","Roger Ibañez|Merih Demiral|Ali Majrashi|Saad Balobaid|Rayan Hamed|Bassam Al-Hurayji","Franck Kessié|Gabri Veiga|Ziyad Al-Johani|Ali Al-Asmari|Sumayhan Al-Nabit","Ivan Toney|Riyad Mahrez|Francisco Trincão|Roberto Firmino|Firas Al-Buraikan|Alexsander","Al-Ahli Saudi FC"],["AL-QADSIAH","Koen Casteels|Ahmed Al-Kassar","Nacho Fernández|Gastón Álvarez|Qassem Lajami|Mohammed Abu Al-Shamat|Jehad Thakri","Tijjani Reijnders|Equi Fernández|Nahitan Nández|Cameron Puertas|Turki Al-Ammar|Hazzaa Al-Ghamdi","Pierre-Emerick Aubameyang|Julián Quiñones|Abdulaziz Al-Othman","Al-Qadsiah FC"],["AL-SHABAB","Kim Seung-gyu|Abdullah Al-Mayouf","Wesley Hoedt|Robert Renan|Nader Al-Sharari|Mohammed Al-Shwirekh|Hussain Al-Sibyani","Giacomo Bonaventura|Yannick Carrasco|Nabil Fekir|Gustavo Cuéllar|Cristian Guanca|Musab Al-Juwayr","Abderrazak Hamdallah|Daniel Podence|Haroune Camara|Majed Kanabah","Al-Shabab FC"],["AL-ETTIFAQ","Marek Rodák|Marwan Al-Haidari","Jack Hendry|Abdullah Madu|Madallah Al-Olayan|Radhi Al-Otaibi|Meshal Al-Alaeli","Georginio Wijnaldum|Seko Fofana|Álvaro Medrán|Abdulelah Al-Malki|Vitinho","Moussa Dembélé|Karl Toko Ekambi|Demarai Gray|João Costa|Abdullah Radif","Al-Ettifaq FC"],["AL-TAAWOUN","Mailson|Abdulquddus Atiah","Andrei Girotto|Waleed Al-Ahmed|Fahad Al-Abdulrazzaq|Saad Al-Nasser|Awn Al-Saluli","Aschraf El Mahdioui|Flávio|Fayçal Fajr|Sultan Mandash|Ahmed Bahusayn","João Pedro|Musa Barrow|Mateus Castro|Abdulfattah Adam","Al-Taawoun FC"],["AL-FATEH","Péter Szappanos|Waleed Al-Enezi","Jason Denayer|Marwane Saâdane|Saeed Baattia|Hussain Qasim|Ammar Al-Daheem","Sofiane Bendebka|Lucas Zelarayán|Suhayb Al-Zaid|Nooh Al-Mousa","Djaniny|Mourad Batna|Matías Vargas|Saad Al-Shurafa","Al-Fateh SC"],["DAMAC FC","Florin Niță|Amin Al-Bukhari","Abdelkader Bedrane|Farouk Chafaï|Sanousi Al-Hawsawi|Dhari Al-Anazi","Nicolae Stanciu|Tarek Hamed|Domagoj Antolić|Bader Munshi","Georges-Kévin N'Koudou|Habib Diallo|François Kamano|Meshari Al-Nemer","Damac FC"],["AL-FAYHA FC","Orlando Mosquera|Abdulraouf Al-Duqayl","Chris Smalling|Sami Al-Khaibari|Mohammed Al-Baqawi|Faris Abdi|Mokher Al-Rashidi","Gojko Cimirot|Otabek Shukurov|Alejandro Pozuelo|Rakan Kaabi","Fashion Sakala|Henry Onyekuru|Renzo López|Mansor Al-Beshe","Al-Fayha FC"],["AL-KHALEEJ FC","Ibrahim Šehić|Raed Ozaybi","Lisandro López|Mohammed Al-Khabrani|Pedro Rebocho|Saeed Al-Hamsal|Abdullah Al-Fahad","Kostas Fortounis|Dimitrios Kourbelis|Mansour Hamzi|Murad Hawsawi","Mohamed Sherif|Fábio Martins|Khaled Narey|Abdullah Al-Salem","Al-Khaleej FC"],["AL-KHOLOOD CLUB","Marcelo Grohe|Mohammed Mazyad","Norbert Gyömbér|William Troost-Ekong|Sultan Al-Shehri|Hamdan Al-Shamrani","Aliou Dieng|Álex Collado|Kevin N'Doram|Hammam Al-Hammami","Myziane Maolida|Jackson Muleka|Bassem Al-Arini","Al-Kholood Club"],["AL-OKHDOOD CLUB","Paulo Vítor|Rakan Al-Najjar","Damion Lowe|Saeed Al-Rubaie|Hussain Al-Zabdani|Awadh Khamis","Sebastián Pedroza|Petros|Knowledge Musona|Eid Al-Muwallad","Christian Bassogog|Ibrahima Koné|Saviour Godwin|Saleh Al-Abbas","Al-Okhdood Club"],["AL-OROBAH FC","Gaëtan Coucke|Rafi Al-Ruwaili","Kurt Zouma|Ismaël Kandouss|Hamed Al-Maqati|Ibrahim Al-Zubaidi","Jean Michaël Seri|Karlo Muhar|Jóhann Berg Guðmundsson|Fahad Al-Rashidi","Cristian Tello|Emmanuel Boateng|Brad Young","Al-Orobah FC"],["AL-RAED SFC","André Moreira|Meshari Sunyur","Oumar Gonzalez|Mubarak Al-Rajeh|Hamad Al-Jayzani|Zakaria Hawsawi","Mathias Normann|Mehdi Abeid|Amir Sayoud|Mohammed Al-Dossari","Karim El Berkaoui|Júlio Tavares|Saleh Al-Amri|Yahia Sunbul","Al-Raed SFC"],["AL-RIYADH SC","Milan Borjan|Zaid Al-Bawardi","Yoann Barbet|Lucas Kal|Abdulelah Al-Khaibari|Hussain Al-Nowaiqi","Bernard Mensah|Ibrahim Bayesh|Tozé|Nawaf Al-Abed","Mohamed Konaté|Faïz Selemani|Enes Sali","Al-Riyadh SC"],["AL-WEHDA FC","Ignacio de Arruabarrena|Abdullah Al-Owaishir","Jawad El Yamiq|Abdullah Al-Hafith|Ali Makki|Islam Hawsawi","Juninho Bacuna|Alexandru Crețu|Waleed Bakshween|Ala'a Al-Hajji","Odion Ighalo|Craig Goodwin|Youssef Amyn|Murad Khadhari","Al-Wehda FC"]],"j1":[["VISSEL KOBE","Daiya Maekawa|Shota Arai","Matheus Thuler|Tetsushi Yamakawa|Gotoku Sakai|Ryo Hatsuse|Yuki Honda","Hotaru Yamaguchi|Takahiro Ogihara|Yosuke Ideguchi|Haruya Ide|Daiju Sasaki","Yuya Osako|Yoshinori Muto|Jean Patric|Taisei Miyashiro","Vissel Kobe"],["KASHIMA ANTLERS","Tomoki Hayakawa|Yuji Kajikawa","Naomichi Ueda|Ikuma Sekigawa|Koki Anzai|Kimito Nono|Shuhei Mizoguchi","Gaku Shibasaki|Yuta Higuchi|Kei Chinen|Shintaro Nago|Guilherme Parede","Yuma Suzuki|Aleksandar Čavrić|Kyosuke Tagawa|Shu Morooka","Kashima Antlers"],["SANFRECCE HIROSHIMA","Keisuke Osako|Goro Kawanami","Sho Sasaki|Hayato Araki|Tsukasa Shiotani|Shuto Nakano|Takaaki Shichi","Hayao Kawabe|Tolgay Arslan|Takumu Kawamura|Shunki Higashi|Makoto Mitsuta","Pieros Sotiriou|Gonçalo Paciência|Mutsuki Kato|Douglas Vieira","Sanfrecce Hiroshima"],["FC MACHIDA ZELVIA","Kosei Tani|Koki Fukui","Gen Shoji|Ibrahim Drešević|Kotaro Hayashi|Junya Suzuki|Jang Min-gyu","Hokuto Shimoda|Kei Koizumi|Yu Hirakawa|Shunta Araki|Takuya Yasui","Oh Se-hun|Erik|Mitchell Duke|Na Sang-ho|Shota Fujio","FC Machida Zelvia"],["KAWASAKI FRONTALE","Jung Sung-ryong|Louis Yamaguchi","Jesiel|Kota Takai|Asahi Sasaki|Sota Miura|Sai van Wermeskerken","Yasuto Wakizaka|Ryota Oshima|Kento Tachibanada|Hinata Yamauchi|Patrick Verhon","Erison|Marcinho|Akihiro Ienaga|Yu Kobayashi|Shin Yamada","Kawasaki Frontale"],["URAWA RED DIAMONDS","Shusaku Nishikawa|Ayumi Niekawa","Marius Høibråten|Rikito Inoue|Hirokazu Ishihara|Ayumu Ohata|Takuya Ogiwara","Atsuki Ito|Samuel Gustafson|Ryoma Watanabe|Kaito Yasui|Genki Haraguchi|Shoya Nakajima","Thiago Santana|Bryan Linssen|Yusuke Matsuo|Toshiki Takahashi","Urawa Red Diamonds"],["YOKOHAMA F. MARINOS","William Popp|Hiroki Iikura","Eduardo|Shinnosuke Hatanaka|Ken Matsubara|Katsuya Nagato|Ren Kato","Takuya Kida|Kota Watanabe|Jun Amano|Jean Claude|Kaina Yoshio","Anderson Lopes|Yan Matheus|Élber|Ryo Miyaichi|Asahi Uenaka","Yokohama F. Marinos"],["GAMBA OSAKA","Jun Ichimori|Masaaki Higashiguchi","Shinnosuke Nakatani|Genta Miura|Keisuke Kurokawa|Riku Handa|Shota Fukuoka","Takashi Usami|Dawhan|Neta Lavi|Tokuma Suzuki|Kota Yamada","Welton|Issam Jebali|Ryoya Yamashita|Shu Kurata","Gamba Osaka"],["CEREZO OSAKA","Kim Jin-hyeon|Yang Han-been","Koji Toriumi|Ryosuke Shindo|Kakeru Funaki|Seiya Maikuma|Ryuya Nishio","Shinji Kagawa|Shunta Tanaka|Hiroaki Okuno|Lucas Fernandes|Capixaba","Léo Ceará|Vitor Bueno|Sota Kitano|Hiroto Yamada","Cerezo Osaka"],["FC TOKYO","Taishi Brandon Nozawa|Go Hatano","Masato Morishige|Henrique Trevisan|Yuto Nagatomo|Kashif Bangnagande|Hotaka Nakamura","Kei Koizumi|Takahiro Ko|Ryotaro Araki|Kota Tawaratsumida|Kento Hashimoto","Diego Oliveira|Teruhito Nakagawa|Keita Endo|Soma Anzai","FC Tokyo"],["KASHIWA REYSOL","Kenta Matsumoto|Haruhiko Takimoto","Taiyo Koga|Tomoya Inukai|Diego|Hiroki Sekine|Eiichi Katayama","Matheus Sávio|Sachiro Toshima|Eiji Shirai|Takuya Shimamura|Tomoki Takamine","Mao Hosoya|Kosuke Kinoshita|Yuki Kakita|Yuto Ozeki","Kashiwa Reysol"],["NAGOYA GRAMPUS","Mitchell Langerak|Yohei Takeda","Kennedy Egbus Mikuni|Akinari Kawazura|Ryosuke Yamanaka|Katsuhiro Nakayama|Ha Chang-rae","Sho Inagaki|Tsukasa Morishima|Keiya Shiihashi|Ryuji Izumi|Takuya Uchida","Kasper Junker|Patric|Kensuke Nagai|Yuya Yamagishi","Nagoya Grampus"],["AVISPA FUKUOKA","Masaaki Murakami|Takumi Nagaishi","Douglas Grolli|Tatsuki Nara|Masashi Kamekawa|Yota Maejima|Daiki Miya","Hiroyuki Mae|Yosuke Ideguchi|Kazuya Konno|Takeshi Kanamori|Masato Shigemi","Shahab Zahedi|Wellington|Ryoga Sato|Nassim Ben Khalifa","Avispa Fukuoka"],["KYOTO SANGA FC","Gu Sung-yun|Gakuji Ota","Shogo Asada|Yuta Miyamoto|Kyo Sato|Hisashi Appiah Tawiah|Yoshinori Suzuki","Sota Kawasaki|Shimpei Fukuoka|Taiki Hirato|Temma Matsuda|Marco Túlio","Rafael Elias|Yuta Toyokawa|Taichi Hara|Sora Hiraga","Kyoto Sanga FC"],["TOKYO VERDY","Matheus Vidotto|Yuya Nagasawa","Hiroto Taniguchi|Kaito Chida|Daiki Fukazawa|Kazuya Miyahara|Naoki Hayashi","Koki Morita|Kosuke Saito|Yuan Matsuhashi|Tomoya Miki|Yuto Tsunashima","Yudai Kimura|Itsuki Someno|Goki Yamada|Hiroto Yamami","Tokyo Verdy"],["SHONAN BELLMARE","Song Bum-keun|Naoto Kamifukumoto","Kim Min-tae|Kazunari Ono|Taiga Hata|Yuto Suzuki|Koki Tachi","Akimi Barada|Kosuke Onose|Taiyo Hiraoka|Masaki Ikeda|Satoshi Tanaka","Lukian|Akito Suzuki|Hiroyuki Abe|Sho Fukuda","Shonan Bellmare"],["JUBILO IWATA","Eiji Kawashima|Ryuki Miura","Ricardo Graça|Makito Ito|Ko Matsubara|Hiroto Uemura|Kaito Suzuki","Rikiya Uehara|Leo Gomes|Rei Hirakawa|Masaya Matsumoto|Hiroki Yamada","Ryo Germain|Matheus Peixoto|Jordy Croux|Kenyu Sugimoto","Júbilo Iwata"],["HOKKAIDO CONSADOLE SAPPORO","Takanori Sugeno|Shun Takagi","Daihachi Okamura|Toya Nakamura|Seiya Baba|Ryu Takao|Park Min-gyu","Yoshiaki Komai|Takuma Arano|Tomoki Kondo|Ryota Aoki|Supachok Sarachat","Musashi Suzuki|Amadou Bakayoko|Jordi Sánchez|Yuya Asano","Hokkaido Consadole Sapporo"],["ALBIREX NIIGATA","Ryosuke Kojima|Koto Abe","Thomas Deng|Michael James Fitzgerald|Yuto Horigome|Soya Fujiwara|Kazuhiko Chiba","Eiji Miyamoto|Hiroki Akiyama|Yuzuru Shimada|Yoshiaki Takagi|Jin Okumura","Kaito Taniguchi|Koji Suzuki|Motoki Nagakura|Yuji Ono","Albirex Niigata"],["SAGAN TOSU","Park Il-gyu|Arnau Riera","Seiji Kimura|Kosuke Yamazaki|Wataru Harada|Taisei Inoue|Kenta Kikuchi","So Kawahara|Akito Fukuta|Kento Nishiya|Ayumu Yokoyama|Yoshiki Narahara","Marcelo Ryan|Vinicius Araújo|Cayman Togashi|Yusuke Maruhashi","Sagan Tosu"]],"kleague":[["JEONBUK HYUNDAI MOTORS","Kim Jeong-hoon|Gong Si-hyeon","Hong Jeong-ho|Park Jin-seop|Kim Tae-hwan|Kim Jin-su|Ahn Hyeon-beom","Lee Yeong-jae|Nana Boateng|Han Kook-young|Andrigo|Lee Soo-bin","Tiago Orobó|Song Min-kyu|Hernandes|Jeon Jin-woo|Lee Seung-woo","Jeonbuk Hyundai Motors"],["ULSAN HD","Jo Hyeon-woo|Moon Jung-in","Kim Young-gwon|Kim Kee-hee|Seol Young-woo|Lee Myung-jae|Lim Jong-eun","Darijan Bojanić|Ko Seung-beom|Matheus Sales|Ataru Esaka|Kim Min-hyeok","Joo Min-kyu|Yago Cariello|Gustav Ludwigson|Um Won-sang|Rubicsson","Ulsan HD FC"],["FC SEOUL","Kang Hyeon-mu|Baek Jong-bum","Yazan Al-Arab|Kim Ju-sung|Choi Jun|Kang Sang-woo|Park Seong-hoon","Jesse Lingard|Ki Sung-yueng|Lee Seung-mo|Ryu Jae-moon|Palocevic","Stanislav Iljutcenko|Cho Young-wook|Lucas Silva|Kang Seong-jin|Willian","FC Seoul"],["POHANG STEELERS","Hwang In-jae|Yoon Pyeong-gook","Wanderson|Jeon Min-gwang|Aspropotamitis|Shin Kwang-hoon|Eo Jeong-won","Oberdan|Kim Jong-woo|Han Chan-hee|Kim In-sung|Yoon Min-ho","Jorge Teixeira|Lee Ho-jae|Jeong Jae-hee|Hong Yun-sang|Baek Sung-dong","Pohang Steelers"],["GANGWON FC","Lee Gwang-yeon|Park Cheong-hyo","Kim Young-bin|Lee Ki-hyuk|Hwang Mun-ki|Yun Suk-young|Marko Tući","Kim Dong-hyun|Lee You-hyeon|Kim Dae-woo|Kim Kang-gook|Henry Hore","Yang Min-hyeok|Yago Cariello|Lee Sang-heon|Vitor Gabriel|Franko Kovačević","Gangwon FC"],["DAEJEON HANA CITIZEN","Lee Chang-geun|Lee Jun-seo","Anton Krivotsyuk|Kim Hyun-woo|Park Jin-seong|Kang Yoon-sung|Aaron Calver","Ju Se-jong|Bobur Abdikholikov|Masatoshi Ishida|Lee Soon-min|Kim Han-seo","Vladislavs Gutkovskis|Cheon Seong-hoon|Kim Seung-dae|Yun Do-young|Kelvin","Daejeon Hana Citizen"],["GIMCHEON SANGMU","Kim Dong-heon|Jeong Myeong-jae","Park Seung-wook|Kim Bong-soo|Park Chan-yong|Cho Hyun-taek|Kim Tae-hwan","Lee Dong-gyeong|Won Du-jae|Kim Jin-gyu|Seo Min-woo|Maeng Seong-ung","Lee Dong-jun|Yu Kang-hyun|Mo Jae-hyeon|Kim Dae-won|Lee Young-joon","Gimcheon Sangmu FC"],["GWANGJU FC","Kim Kyeong-min|Noh Hee-dong","Ahn Young-kyu|Heo Yool|Lee Min-ki|Kim Jin-ho|Bruno Oliveira","Jung Ho-yeon|Lee Hui-gyun|Park Tae-jun|Moon Min-seo|João Magno","Jasir Asani|Beka Mikeltadze|Lee Kun-hee|Gabriel Tigrao|Eom Ji-sung","Gwangju FC"],["JEJU UNITED","Kim Dong-jun|An Chan-gi","Lim Chai-min|Song Ju-hun|Jeong Woon|An Tae-hyun|Rim Chang-woo","Italo|Choi Young-jun|Kim Geon-ung|Nam Tae-hee|Han Jong-mu","Yuri Jonathan|Reis|Seo Jin-su|Jin Seong-uk|Kim Ju-gong","Jeju United FC"],["INCHEON UNITED FC","Lee Bum-soo|Min Seong-jun","Matej Jonjić|Harrison Delbridge|Kim Yeon-soo|Jung Dong-yoon|Min Kyung-hyun","Paul-José M'Poku|Lee Myung-joo|Shin Jin-ho|Kim Do-hyuk|Mun Ji-hwan","Stefan Mugoša|Gerso Fernandes|Kim Bo-sub|Park Seung-ho|Ji Eon-hak","Incheon United FC"],["SUWON FC","Ahn Joon-soo|Park Bae-jong","Kwon Kyung-won|Lachlan Jackson|Lee Yong|Park Cheol-woo|Jang Young-woo","Yoon Bit-garam|Son Jun-ho|Kang Sang-yoon|Jeong Seung-won|Trindade","Anderson Oliveira|Ji Dong-won|Kim Joo-yeop|Ahn Byong-jun|Ha Jung-woo","Suwon FC"],["DAEGU FC","Oh Seung-hoon|Choi Young-eun","Kim Jin-hyuk|Go Myeong-seok|Hong Chul|Hwang Jae-won|Jang Sung-won","Cesinha|Park Se-jin|Lee Jin-yong|An Chang-min","Edgar|Barcelos|Go Jae-hyeon|Jung Chi-in|Park Yong-hui","Daegu FC"]]};
/* PDF_MOVES dihapus: skuad 100% mengikuti notepad master database */
const nrmName = s => String(s).normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().replace(/[^a-z0-9]/g, '');
const GROUP_OF = { GK: 'GK', CB: 'DF', LB: 'DF', RB: 'DF', DM: 'MF', CM: 'MF', AM: 'MF', LW: 'FW', RW: 'FW', ST: 'FW' };
const POS_CYC = { GK: ['GK'], DF: ['CB', 'CB', 'RB', 'LB', 'CB', 'CB', 'LB', 'RB'], MF: ['DM', 'AM', 'CM', 'CM', 'DM', 'AM', 'CM'], FW: ['RW', 'ST', 'LW', 'ST', 'RW', 'LW', 'ST'] };
const RANK_BONUS = {};
const LEGACY_OF = {};
const LEAGUE_NAMES = {};
(function () {
  /* data lama (posisi/OVR/usia bintang) dipakai hanya untuk melengkapi pemain yang namanya sama dengan PDF */
  const old = {};
  Object.values(REAL_ROSTERS).forEach(a => a.forEach(x => { old[nrmName(x[0])] = { pos: x[1], ovr: x[2], age: x[3] }; }));
  Object.keys(REAL_OVR).forEach(k => { const o = old[nrmName(k)] = old[nrmName(k)] || {}; o.ovr = REAL_OVR[k][0]; o.age = REAL_OVR[k][1]; });
  Object.keys(REAL_ROSTERS).forEach(k => delete REAL_ROSTERS[k]);
  LEAGUES.forEach(lg => {
    const rows = TXT_DB[lg.id]; if (!rows) return;
    lg.clubs = rows.map(r => r[0]);
    const n = rows.length, fn = {}, ln = {};
    rows.forEach((r, i) => {
      LEGACY_OF[r[0]] = r[5];
      RANK_BONUS[r[0]] = Math.round(8 - 16 * i / (n - 1));
      const list = [];
      ['GK', 'DF', 'MF', 'FW'].forEach((g, gi) => {
        (r[gi + 1] ? r[gi + 1].split('|') : []).forEach((nm, k) => {
          const o = old[nrmName(nm)] || {};
          let pos = POS_CYC[g][k % POS_CYC[g].length];
          if (o.pos && GROUP_OF[o.pos] === g) pos = o.pos;
          list.push([nm, pos, o.ovr, o.age, g]);
          const t = nm.split(' '); if (t.length > 1) { fn[t[0]] = 1; ln[t[t.length - 1]] = 1; }
        });
      });
      REAL_ROSTERS[r[0]] = list;
    });
    LEAGUE_NAMES[lg.id] = { first: Object.keys(fn), last: Object.keys(ln) };
  });
})();
const LKEY = n => LEGACY_OF[n] || n;
const PIN_BONUS = { 'Persija Jakarta': 7, 'Persib Bandung': 4 };
const COACH_ALIAS = { 'Tottenham Hotspur': 'Tottenham', 'AFC Bournemouth': 'Bournemouth', 'Newcastle United': 'Newcastle', 'Brighton & Hove Albion': 'Brighton', 'FC Barcelona': 'Barcelona', 'FC Bayern München': 'Bayern Munchen', 'SSC Napoli': 'Napoli', 'Juventus FC': 'Juventus' };
const coachKey = nm => { if (COACH_REAL[nm]) return nm; if (COACH_ALIAS[nm]) return COACH_ALIAS[nm]; const k = Object.keys(COACH_REAL).find(x => nrmName(x) === nrmName(nm)); return k || nm; };

const FIRST_NAMES = ['Rizky','Pratama','Dimas','Bagas','Fajar','Arif','Hendra','Ilham','Bayu','Aditya','Lucas','Mateo','Liam','Noah','Leo','Hugo','Enzo','Marco','Julian','Felix'];
const LAST_NAMES = ['Saputra','Wijaya','Santoso','Nugroho','Pratama','Hidayat','Ramadhan','Kusuma','Setiawan','Kurniawan','Silva','Garcia','Muller','Rossi','Dupont','Bakker','Santos','Costa','Park','Tanaka'];

let W = null;
const LG = id => LEAGUES.find(l => l.id === id) || LEAGUES[0];
const clubBase = c => Math.min(96, LG(c.league).strength + (c.bonus != null ? c.bonus : (PIN_BONUS[LKEY(c.name)] != null ? PIN_BONUS[LKEY(c.name)] : (RANK_BONUS[c.name] || 0))));
const clubStars = c => clamp(Math.round((clubBase(c) - 45) / 10 * 2) / 2, 1, 5);
/* Anggaran transfer perkiraan berbasis skala pendapatan klub; UEFA melaporkan pendapatan, bukan saldo transfer yang pasti. */
const REAL_TRANSFER_BUDGETS = {
  realmadrid: 180000000, manchestercity: 150000000, arsenal: 140000000,
  manchesterunited: 140000000, chelsea: 150000000, liverpool: 120000000,
  barcelona: 90000000, atleticomadrid: 85000000, bayernmunchen: 100000000,
  bayerleverkusen: 65000000, borussiadortmund: 70000000, parissaintgermain: 110000000,
  juventus: 65000000, intermilan: 65000000, napoli: 55000000, acmilan: 60000000,
  tottenham: 85000000, newcastle: 90000000, brighton: 45000000, astonvilla: 55000000,
  realbetis: 30000000, persibbandung: 3500000, persijajakarta: 3000000
};
function initialTransferBudget(c) {
  const key = nrmName(LKEY(c.name));
  if (REAL_TRANSFER_BUDGETS[key] != null) return REAL_TRANSFER_BUDGETS[key];
  const lg = LG(c.league), strength = Math.max(8, lg.strength - 40);
  const rank = Math.max(0, 1 - (RANK_BONUS[c.name] || 0) / 20);
  const regionScale = lg.conf === 'AS' ? 0.42 : 1;
  const divisionScale = lg.level ? 0.32 : 1;
  const million = Math.max(lg.conf === 'AS' ? 0.35 : 0.8, Math.pow(strength, 1.62) * 0.035 * rank * regionScale * divisionScale);
  return Math.round(million * 1000000 / 100000) * 100000;
}

function genPlayer(r, pos, base, nat) {
  const ovr = clamp(Math.round(base + (r() - 0.45) * 12), 45, 93);
  const age = 18 + Math.floor(r() * 15);
  const pot = clamp(ovr + (age <= 22 ? 6 + Math.floor(r() * 12) : age <= 26 ? 2 + Math.floor(r() * 5) : 0), ovr, 95);
  const val = Math.max(5e4, Math.round(Math.pow(ovr / 100, 7.2) * 150e6 * (age <= 21 ? 1.35 : age <= 27 ? 1.1 : 0.75) / 1e4) * 1e4);
  const st = d => clamp(ovr + Math.round((r() - .5) * 10) + d, 35, 98);
  return {
    id: 'p' + (W.nextId++),
    name: pick(r, FIRST_NAMES) + ' ' + pick(r, LAST_NAMES),
    pos, age, ovr, pot, nat,
    pace: st(pos === 'LW' || pos === 'RW' ? 5 : 0),
    shoot: st(pos === 'ST' || pos === 'AM' ? 6 : -4),
    pass: st(pos === 'CM' || pos === 'AM' ? 6 : 0),
    def: st(pos === 'CB' || pos === 'DM' ? 7 : -8),
    phys: st(pos === 'CB' || pos === 'ST' ? 4 : 0),
    skin: pick(r, SKINS), hair: pick(r, HAIRS),
    energy: 100, inj: 0, goals: 0, assists: 0, apps: 0, rS: 0, rN: 0,
    val, wage: Math.max(500, Math.round(val * 0.0012 / 10) * 10),
    club: null, num: 1 + Math.floor(r() * 98)
  };
}

function buildClubs() {
  const pal = ['#e63946','#1d4ed8','#15803d','#d97706','#7e22ce','#0f172a','#0284c7','#be123c'];
  LEAGUES.forEach(lg => {
    lg.ids = [];
    lg.clubs.forEach((nm, idx) => {
      const id = lg.id + '_' + idx;
      lg.ids.push(id);
      const r = RNG(hashStr(id));
      const c1 = LKEY(nm) === 'Persija Jakarta' ? '#e11d48' : LKEY(nm) === 'Persib Bandung' ? '#1d4ed8' : pick(r, pal);
      const c2 = '#ffffff';
      const coId = 'c_' + id;
      W.coaches[coId] = {
        id: coId, name: 'Coach ' + pick(r, LAST_NAMES),
        style: pick(r, Object.keys(STYLES)),
        pref: pick(r, Object.keys(FORMATIONS)),
        ovr: clamp(lg.strength - 4 + Math.floor(r() * 12), 55, 94),
        wage: 5000 + lg.strength * 200,
        price: 150000 + lg.strength * 15000,
        club: id
      };
      { const rc = COACH_REAL[coachKey(LKEY(nm))]; if (rc) Object.assign(W.coaches[coId], { name: rc[0], style: rc[1], pref: rc[2], ovr: rc[3], wage: rc[3] * 140 }); }
      W.clubs[id] = {
        id, name: nm, short: nm.replace(/[^A-Z]/g, '').slice(0, 3) || nm.slice(0, 3).toUpperCase(),
        league: lg.id, tier: lg.level ? 3 : 4, cohesion: 68, coach: coId, bonus: PIN_BONUS[LKEY(nm)] != null ? PIN_BONUS[LKEY(nm)] : (RANK_BONUS[nm] || 0),
        kit: { c1, c2, shorts: '#ffffff', cc1: c1, cc2: '#f5c542', pattern: pick(r, PATTERNS)[0], crest: pick(r, CRESTS)[0], icon: 'none', logo: null }
      };
    });
  });
}

function ensureRoster(cid) {
  if (W.rosters[cid] && W.rosters[cid].length) return W.rosters[cid];
  const c = W.clubs[cid], lg = LG(c.league), r = RNG(hashStr(cid + '_ros'));
  const base = clubBase(c), real = REAL_ROSTERS[c.name], ids = [], used = new Set(), cnt = {}, gi = {};
  const nb = clamp(base - 8, 46, 82);
  const add = (nm, pos, ov, ag, g, weak) => {
    const k = gi[g] = (gi[g] || 0) + 1;
    const p = genPlayer(r, pos, weak ? nb - 6 : nb - Math.min(k - 1, 9) * 0.9, lg.country);
    p.name = nm; p.club = cid; p.num = ids.length + 1; if (ov) applyRealOvr(p, ov, ag);
    W.players[p.id] = p; ids.push(p.id); used.add(nm); cnt[pos] = (cnt[pos] || 0) + 1;
  };
  if (real) real.forEach(([nm, pos, ov, ag, g]) => add(nm, pos, ov, ag, g || GROUP_OF[pos]));
  /* lengkapi kebutuhan formasi dengan pemain cadangan fiktif (nama dari kolam nama liga yang sama) */
  const pool = LEAGUE_NAMES[lg.id] || LEAGUE_NAMES[c.league] || { first: FIRST_NAMES, last: LAST_NAMES };
  const fname = () => { for (let t = 0; t < 30; t++) { const n = pick(r, pool.first) + ' ' + pick(r, pool.last); if (!used.has(n)) return n; } return pick(r, FIRST_NAMES) + ' ' + pick(r, LAST_NAMES); };
  const NEED = { GK: 2, CB: 3, LB: 1, RB: 1, DM: 1, CM: 2, AM: 1, LW: 1, RW: 1, ST: 2 };
  if (!real) Object.keys(NEED).forEach(pos => { while ((cnt[pos] || 0) < NEED[pos]) add(fname(), pos, 0, 0, GROUP_OF[pos], true); });
  while (!real && ids.length < 20) { const pos = SQUAD[ids.length % SQUAD.length]; add(fname(), pos, 0, 0, GROUP_OF[pos], true); }
  W.rosters[cid] = ids;
  return ids;
}

function parseForm(key) {
  return (FORMATIONS[key] || FORMATIONS['433']).s.map(([pos, x, y]) => ({ pos, x, y, pid: null }));
}

function posFit(pPos, sPos) {
  if (pPos === sPos) return 1.0;
  if (POS_GROUP(pPos) === POS_GROUP(sPos)) return 0.9;
  if ((pPos === 'GK') !== (sPos === 'GK')) return 0.35;
  return 0.72;
}

const effOvr = p => Math.round(p.ovr * (0.75 + 0.25 * (p.energy / 100)));

function autoLineup(cid, form = '433', curSlots = null) {
  const slots = curSlots ? curSlots.map(s => ({ pos: s.pos, x: s.x, y: s.y, pid: null })) : parseForm(form);
  const avail = ensureRoster(cid).map(id => W.players[id]).filter(p => !p.inj);
  const used = new Set();
  slots.forEach(s => {
    avail.sort((a, b) => (effOvr(b) * posFit(b.pos, s.pos)) - (effOvr(a) * posFit(a.pos, s.pos)));
    const pickP = avail.find(p => !used.has(p.id));
    if (pickP) { s.pid = pickP.id; used.add(pickP.id); }
  });
  return { form, slots };
}

function fixLineup() {
  const ros = ensureRoster(W.userClub), used = new Set();
  W.lineup.slots.forEach(s => {
    if (s.pid && ros.includes(s.pid) && !W.players[s.pid].inj && !used.has(s.pid)) used.add(s.pid);
    else s.pid = null;
  });
  W.lineup.slots.forEach(s => {
    if (!s.pid) {
      const cand = ros.find(id => !used.has(id) && !W.players[id].inj) || ros.find(id => !used.has(id));
      if (cand) { s.pid = cand; used.add(cand); }
    }
  });
}

function lineupOf(cid) {
  if (cid === W.userClub) { fixLineup(); return W.lineup; }
  return autoLineup(cid, W.coaches[W.clubs[cid].coach].pref);
}

function benchOf() {
  const xi = new Set(W.lineup.slots.map(s => s.pid));
  return W.rosters[W.userClub].filter(id => !xi.has(id) && !W.players[id].inj).map(id => W.players[id]).sort((a, b) => b.ovr - a.ovr);
}

function linkList(lu) {
  const out = [];
  for (let i = 0; i < lu.slots.length; i++) {
    for (let j = i + 1; j < lu.slots.length; j++) {
      const a = lu.slots[i], b = lu.slots[j];
      if (!a.pid || !b.pid) continue;
      if (Math.hypot(a.x - b.x, a.y - b.y) < 30) {
        const pa = W.players[a.pid], pb = W.players[b.pid];
        const s = pa.nat === pb.nat ? 2 : POS_GROUP(pa.pos) === POS_GROUP(pb.pos) ? 1 : 0;
        out.push({ a: i, b: j, s });
      }
    }
  }
  return out;
}

function evalSide(cid, lu, ment = 0) {
  const c = W.clubs[cid], co = W.coaches[c.coach];
  let sum = 0, nats = {};
  lu.slots.forEach(s => {
    const p = W.players[s.pid]; if (!p) return;
    sum += effOvr(p) * posFit(p.pos, s.pos);
    nats[p.nat] = (nats[p.nat] || 0) + 1;
  });
  const base = sum / 11;
  const maxNat = Math.max(...Object.values(nats), 1);
  const natB = clamp((maxNat - 2) * 0.5, 0, 3.5);
  const lks = linkList(lu);
  const linkB = lks.length ? clamp((lks.reduce((a, b) => a + b.s, 0) / lks.length) * 1.5, 0, 3) : 0;
  const coachB = (co.pref === lu.form ? 2 : 0.5) + (co.ovr - 70) * 0.2;
  const cohB = (c.cohesion - 50) * 0.06;
  const boost = (cid === W.userClub && W.booster && W.booster.left > 0) ? 6 : 0;
  const power = clamp(Math.round(base + natB + linkB + coachB + cohB + boost), 35, 99);
  return { power, ment, ch: { nat: natB, link: linkB, coach: coachB, coh: cohB } };
}

/* ===== Jadwal, Klasemen & Piala Kontinental ===== */
function makeFixtures(ids) {
  const t = ids.slice(); if (t.length % 2) t.push(null);
  const n = t.length, half = [];
  for (let r = 0; r < n - 1; r++) {
    const round = [];
    for (let i = 0; i < n / 2; i++) {
      const a = t[i], b = t[n - 1 - i];
      if (a && b) round.push(r % 2 ? [b, a] : [a, b]);
    }
    half.push(round);
    t.splice(1, 0, t.pop());
  }
  return half.concat(half.map(rnd => rnd.map(([h, a]) => [a, h])));
}

function simLeaguesOf(ul) {
  const lg = LG(ul), s = new Set([ul]);
  if (lg.child) s.add(lg.child);
  if (lg.parent) s.add(lg.parent);
  LEAGUES.filter(l => !l.level).slice(0, 4).forEach(l => s.add(l.id));
  return [...s];
}

function setupSeason() {
  W.week = 0; W.over = false; W.fix = {}; W.table = {}; W.results = [];
  LEAGUES.forEach(lg => {
    W.fix[lg.id] = makeFixtures(lg.ids);
    W.table[lg.id] = {};
    lg.ids.forEach(cid => { W.table[lg.id][cid] = { id: cid, p: 0, w: 0, d: 0, l: 0, gf: 0, ga: 0, pts: 0 }; });
  });
}

function table(lid, mode) {
  const Z = { p: 0, w: 0, d: 0, l: 0, gf: 0, ga: 0, pts: 0 };
  return Object.values(W.table[lid] || {}).map(r => { const x = mode === 'H' ? (r.H || Z) : mode === 'A' ? (r.A || Z) : r; return { ...r, ...x, id: r.id, gd: x.gf - x.ga }; })
    .sort((a, b) => b.pts - a.pts || b.gd - a.gd || b.gf - a.gf);
}

function initContinentalCups(euQ, asQ) {
  const pickTop3 = (conf, preset) => {
    if (preset && preset.length >= 8) return preset.slice(0, 16);
    const out = [];
    LEAGUES.filter(l => !l.level && l.conf === conf).forEach(l => l.ids.slice(0, 3).forEach(id => out.push(id)));
    return out.slice(0, 16);
  };
  const makeBracket = teams => {
    const p = [];
    for (let i = 0; i < teams.length; i += 2) p.push([teams[i], teams[i + 1] || null, null, null]);
    return [p];
  };
  W.cups = {
    EU: { name: 'Piala Champions Eropa (Top 3)', conf: 'EU', rounds: makeBracket(pickTop3('EU', euQ)), champ: null },
    AS: { name: 'Piala Champions Asia (Top 3)', conf: 'AS', rounds: makeBracket(pickTop3('AS', asQ)), champ: null }
  };
}

function simContinentalRound() {
  if (!W.cups) return;
  ['EU', 'AS'].forEach(k => {
    const cup = W.cups[k]; if (cup.champ) return;
    const cur = cup.rounds[cup.rounds.length - 1];
    const winners = [];
    cur.forEach(m => {
      if (!m[1]) { m[2] = 1; m[3] = 0; winners.push(m[0]); return; }
      const p0 = clubBase(W.clubs[m[0]]), p1 = clubBase(W.clubs[m[1]]);
      const r = RNG(hashStr(m[0] + m[1] + W.season + cup.rounds.length));
      let g0 = Math.max(0, Math.round((p0 - p1) / 14 + r() * 3));
      let g1 = Math.max(0, Math.round((p1 - p0) / 14 + r() * 3));
      if (g0 === g1) r() < 0.5 ? g0++ : g1++;
      m[2] = g0; m[3] = g1;
      winners.push(g0 > g1 ? m[0] : m[1]);
    });
    if (winners.length === 1) {
      cup.champ = winners[0];
      addFabrizio(`JUARA KONTINENTAL: ${W.clubs[cup.champ].name} menjuarai ${cup.name}! Here we go! 🏆`);
    } else {
      const next = [];
      for (let i = 0; i < winners.length; i += 2) next.push([winners[i], winners[i + 1] || null, null, null]);
      cup.rounds.push(next);
    }
  });
}

function addNews(t) { W.news = W.news || []; W.news.unshift({ t, fab: false }); }
function addFabrizio(t) { W.news = W.news || []; W.news.unshift({ t, fab: true }); }

function refreshMarkets() {
  const r = RNG(hashStr('mkt' + W.season) ^ W.seed);
  W.faPool = [];
  for (let i = 0; i < 24; i++) {
    const p = genPlayer(r, pick(r, ALL_POS), 62 + Math.floor(r() * 16), 'IDN');
    p.club = 'FA'; W.players[p.id] = p; W.faPool.push(p.id);
  }
  W.coachPool = [];
  REAL_COACHES.slice().sort(() => r() - .5).slice(0, 14).forEach(([nm, st, pf, ovr], i) => {
    const id = 'cp_' + W.season + '_' + i;
    W.coaches[id] = { id, name: nm, style: st, pref: pf, ovr, wage: ovr * 140, price: ovr * ovr * 100, club: null };
    W.coachPool.push(id);
  });
}

function newGame(mgr, clubId) {
  W = {
    clubs: {}, players: {}, coaches: {}, rosters: {}, academy: [],
    acadRec: { w: 0, d: 0, l: 0 }, nextId: 1,
    seed: Date.now() & 0xffff, manager: mgr, userClub: clubId,
    season: 2026, week: 0, ment: 0, news: [], hist: [], awards: [], neg: {}
  };

  buildClubs();
  if (!W.clubs[clubId]) {
    throw new Error('Klub yang dipilih tidak ditemukan.');
  }

  W.userLeague = W.clubs[clubId].league;
  W.sim = simLeaguesOf(W.userLeague);
  W.sim.forEach(lid => LG(lid).ids.forEach(ensureRoster));

  const c = W.clubs[clubId];
  W.managerContract = managerContractFor(c);
  W.staff = [c.coach];
  W.budget = initialTransferBudget(c);
  W.flow = { inc: 0, wages: 0 };
  W.lineup = autoLineup(clubId, W.coaches[c.coach].pref);
  W.captain = W.lineup.slots[0] ? W.lineup.slots[0].pid : null;
  setupSeason();
  initContinentalCups(null, null); initWorldCup(null);
  refreshMarkets();
  addFabrizio(`Selamat datang, ${mgr}! Anda resmi menjadi manajer ${c.name}. Here we go! 🚨`);
  saveAutoCareer();
}

/* ===== Simulasi Pertandingan ===== */
function userMatch() {
  const rnd = (W.fix[W.userLeague] || [])[W.week];
  if (!rnd) return null;
  const pair = rnd.find(([h, a]) => h === W.userClub || a === W.userClub);
  return pair ? { home: pair[0], away: pair[1] } : null;
}

function makeUserSim() {
  const m=userMatch(); if(!m)return null;
  const ids=[m.home,m.away], lu=[lineupOf(ids[0]),lineupOf(ids[1])];
  let evl=[evalSide(ids[0],lu[0],ids[0]===W.userClub?W.ment:0),evalSide(ids[1],lu[1],ids[1]===W.userClub?W.ment:0)];
  const r=RNG(hashStr(ids[0]+ids[1]+W.season+W.week)^W.seed);
  const sim={ids,lu,min:0,sc:[0,0],ev:[],lastPoss:0,htDone:false,subbedOut:new Set(),sentOff:new Set(),injured:new Set(),yellowCount:{},injuries:[],tactic:[0,0],captain:(W.lineup.slots.some(s=>s.pid===W.captain)?W.captain:(W.lineup.slots[0]&&W.lineup.slots[0].pid)),
    st:{pos:[0,0],sh:[0,0],sot:[0,0],yc:[0,0],rc:[0,0],fouls:[0,0],corners:[0,0]},
    emit(e,out){this.ev.push(e);out.push(e);return e},
    score(side,pid,type,out,assistPid=null,ownGoal=false){const p=W.players[pid];this.sc[side]++;if(p){if(ownGoal)p.ownGoals=(p.ownGoals||0)+1;else p.goals++}const txt=ownGoal?'GOL BUNUH DIRI! '+(p?p.name:'Pemain')+' memasukkan bola ke gawang sendiri.':(type==='penalty'?'GOL PENALTI! ':type==='freekick'?'GOL FREE KICK! ':'GOL! ')+(p?p.name:'Pemain')+' mencetak gol!';return this.emit({min:this.min,side,pid,type:'goal',setPiece:type||null,assistPid:ownGoal?null:assistPid,ownGoal,text:txt},out)},
    step(){
      this.min++;[0,1].forEach(si=>lu[si].slots.forEach(s=>{const p=W.players[s.pid];if(!p||this.sentOff.has(p.id)||this.injured.has(p.id))return;const drain=(s.pos==='GK'?.08:.24)*(1.15-(p.phys||70)/300);p.energy=clamp(Number((p.energy-drain).toFixed(2)),15,100)}));
      const adv0=evl[0].power+3+evl[0].ment*2+this.tactic[0]*5,adv1=evl[1].power+3+evl[1].ment*2+this.tactic[1]*5;
      const side=r()<adv0/(adv0+adv1)?0:1;this.lastPoss=side;this.st.pos[side]++;const out=[];
      const active=si=>lu[si].slots.filter(s=>s.pos!=='GK'&&W.players[s.pid]&&!this.sentOff.has(s.pid)&&!this.injured.has(s.pid));
      const attackers=active(side), shooterSlot=pick(r,attackers);if(!shooterSlot)return out;const shooter=W.players[shooterSlot.pid];
      if(r()<.075){
        const def=1-side,defenders=lu[def].slots.filter(s=>s.pos!=='GK'&&W.players[s.pid]&&!this.sentOff.has(s.pid)),fouler=pick(r,defenders),fp=fouler&&W.players[fouler.pid];
        this.st.fouls[def]++;this.emit({min:this.min,side:def,pid:fp&&fp.id,type:'foul',text:(fp?fp.name:'Pemain bertahan')+' melakukan pelanggaran terhadap '+shooter.name+'.'},out);
        const inBox=r()<.19,second=fp&&((this.yellowCount[fp.id]||0)>=1),red=fp&&(second||r()<.035),yellow=fp&&!red&&r()<.28;
        if(red||yellow){if(red){this.st.rc[def]++;this.sentOff.add(fp.id)}else{this.st.yc[def]++;this.yellowCount[fp.id]=(this.yellowCount[fp.id]||0)+1}this.emit({min:this.min,side:def,pid:fp.id,type:red?'red':'yellow',text:(red?'Kartu merah':'Kartu kuning')+' untuk '+fp.name+(second?' (kartu kuning kedua).':'.')},out)}
        if(fp&&r()<.075){const severity=r(),kind=severity<.55?'ringan':severity<.88?'sedang':'parah',weeks=severity<.55?1+Math.floor(r()*2):severity<.88?3+Math.floor(r()*3):6+Math.floor(r()*7);this.injured.add(shooter.id);this.injuries.push({pid:shooter.id,weeks,severity:kind});this.emit({min:this.min,side,pid:shooter.id,type:'injury',weeks,text:shooter.name+' mengalami cedera '+kind+' dan absen '+weeks+' pekan.'},out)}
        if(inBox){
          this.emit({min:this.min,side,pid:shooter.id,type:'penalty',text:'Tendangan penalti untuk '+W.clubs[ids[side]].name+'!'},out);
          if(r()<.76){this.score(side,shooter.id,'penalty',out);if(r()<.22)this.emit({min:this.min,side,pid:shooter.id,type:'varcheck',decision:'sah',text:'VAR memeriksa gol penalti: gol dinyatakan SAH.'},out)}
          else {const saved=r()<.55;this.emit({min:this.min,side,pid:shooter.id,type:saved?'save':'miss',setPiece:'penalty',text:saved?'Penalti ditepis kiper!':'Tendangan penalti melenceng.'},out)}
        }else{
          this.emit({min:this.min,side,pid:shooter.id,type:'freekick',text:'Tendangan bebas untuk '+W.clubs[ids[side]].name+'.'},out);
          if(r()<.13){if(r()<.42)this.score(side,shooter.id,'freekick',out);else this.emit({min:this.min,side,pid:shooter.id,type:'save',setPiece:'freekick',text:'Tendangan bebas berhasil diamankan kiper.'},out)}
        }
        this.refresh();return out;
      }
      if(r()<.14+(evl[side].ment===1?.03:0)){
        this.st.sh[side]++;const diff=(evl[side].power-evl[1-side].power)*.004,roll=r();
        if(roll<.22+diff){
          this.st.sot[side]++;
          if(r()<.095){this.emit({min:this.min,side,pid:shooter.id,type:'var',text:'VAR memeriksa gol '+shooter.name+' karena dugaan offside.'},out);if(r()<.58){const goal=this.score(side,shooter.id,null,out);goal.review=true;goal.text='Keputusan VAR: GOL SAH untuk '+shooter.name+'!'}else this.emit({min:this.min,side,pid:shooter.id,type:'varcancel',text:'Keputusan VAR: gol '+shooter.name+' dianulir karena offside.'},out)}
          else {const ownGoal=r()<.045,defenders=lu[1-side].slots.filter(s=>W.players[s.pid]&&!this.sentOff.has(s.pid)),own=ownGoal?pick(r,defenders):null;if(own&&W.players[own.pid])this.score(side,own.pid,null,out,null,true);else{const ass=pick(r,attackers.filter(s=>s.pid!==shooter.id));if(ass&&W.players[ass.pid])W.players[ass.pid].assists++;this.score(side,shooter.id,null,out,ass?ass.pid:null)}if(r()<.18)this.emit({min:this.min,side,pid:shooter.id,type:'varcheck',decision:'sah',text:'VAR memeriksa gol: keputusan GOL SAH!'},out)}
        }else if(roll<.52){this.st.sot[side]++;this.emit({min:this.min,side,pid:shooter.id,type:'save',text:'Peluang emas '+shooter.name+' ditepis kiper!'},out);if(r()<.28){this.st.corners[side]++;this.emit({min:this.min,side,pid:shooter.id,type:'corner',text:'Bola keluar lapangan. Tendangan sudut untuk '+W.clubs[ids[side]].name+'.'},out)}}
        else{this.emit({min:this.min,side,pid:shooter.id,type:'miss',text:'Tembakan '+shooter.name+' melambung tipis.'},out);if(r()<.22){this.st.corners[side]++;this.emit({min:this.min,side,pid:shooter.id,type:'corner',text:'Defleksi pemain bertahan! Sepak pojok untuk '+W.clubs[ids[side]].name+'.'},out)}}
      }
      return out;
    },
    refresh(){evl=[evalSide(ids[0],lu[0],ids[0]===W.userClub?W.ment:0),evalSide(ids[1],lu[1],ids[1]===W.userClub?W.ment:0)]},
    setTactic(si,v){this.tactic[si]=clamp(Number(v)||0,-1,1);this.refresh()},
    run(){while(this.min<90)this.step()},
    ratings(){const map={};[0,1].forEach(si=>lu[si].slots.forEach(s=>{const p=W.players[s.pid];if(!p)return;const g=this.ev.filter(e=>e.pid===p.id&&e.type==='goal'&&!e.ownGoal).length;map[p.id]=clamp(6.4+g*1.3+(this.sc[si]>this.sc[1-si] ? .5 : 0)+(r()-.4)*1.2,5,9.9)}));return map}
  };return sim;
}
function recordMatch(lid, h, a, hg, ag) {
  const th = W.table[lid][h], ta = W.table[lid][a];
  if (!th || !ta) return;
  th.p++; ta.p++; th.gf += hg; th.ga += ag; ta.gf += ag; ta.ga += hg;
  if (hg > ag) { th.w++; th.pts += 3; ta.l++; }
  else if (ag > hg) { ta.w++; ta.pts += 3; th.l++; }
  else { th.d++; ta.d++; th.pts++; ta.pts++; }
  const Z = () => ({ p: 0, w: 0, d: 0, l: 0, gf: 0, ga: 0, pts: 0 }), H = th.H = th.H || Z(), A = ta.A = ta.A || Z();
  H.p++; A.p++; H.gf += hg; H.ga += ag; A.gf += ag; A.ga += hg;
  if (hg > ag) { H.w++; H.pts += 3; A.l++; } else if (ag > hg) { A.w++; A.pts += 3; H.l++; } else { H.d++; A.d++; H.pts++; A.pts++; }
}

function commitUserMatch(sim) {
  const [h, a] = sim.ids, [hg, ag] = sim.sc;
  W.prevPos = table(W.userLeague).findIndex(r => r.id === W.userClub) + 1;
  recordMatch(W.userLeague, h, a, hg, ag);
  (W.results = W.results || []).push({ wk: W.week, home: h, away: a, sc: [hg, ag] });
  const rts = sim.ratings();
  [0, 1].forEach(si => sim.lu[si].slots.forEach(s => {
    const p = W.players[s.pid]; if (!p) return;
    p.apps++; p.energy = clamp(p.energy - (8 + Math.floor(Math.random() * 7)), 25, 100);
    if (rts[p.id]) { p.rS = (p.rS || 0) + rts[p.id]; p.rN = (p.rN || 0) + 1; }
  }));
  W.rosters[W.userClub].forEach(id => {
    const p = W.players[id];
    if (!inXI(id)) p.energy = clamp(p.energy + 12, 0, 100);
  });
  const isH = h === W.userClub, us = isH ? hg : ag, th = isH ? ag : hg;
  W.last = { rts, mvp: mvpOf(sim, rts), home: h, away: a, sc: [hg, ag], ev: sim.ev, res: us > th ? 'W' : us === th ? 'D' : 'L' };
  const c = userClub();
  c.cohesion = clamp(c.cohesion + (us >= th ? 2 : 1), 10, 100);
  if (W.booster && W.booster.left > 0) W.booster.left--;

  LEAGUES.forEach(lg => simLeagueRound(lg, W.week, true));

  const wages = W.rosters[W.userClub].reduce((s, id) => s + W.players[id].wage, 0) + myCoach().wage;
  const inc = isH ? 180000 + clubBase(c) * 3500 : 75000;
  const gain = us > th ? inc + 150000 + clubBase(c) * 1500 : us === th ? Math.round(inc * .35) : 0;
  W.budget += gain;
  W.flow = { inc: gain, wages: 0 };

  W.week++;
  W.rosters[W.userClub].forEach(id=>{const p=W.players[id];if(p&&p.inj)p.inj=Math.max(0,p.inj-1)});
  (sim.injuries||[]).forEach(x=>{const p=W.players[x.pid];if(p)p.inj=Math.max(p.inj||0,x.weeks)});
  if(sim.injuries&&sim.injuries.length)addFabrizio(sim.injuries.map(x=>W.players[x.pid].name+' absen '+x.weeks+' pekan karena cedera.').join(' '));
  if ([7, 14, 21, 28].includes(W.week)) simContinentalRound();
  simWorldCup();
  weeklyExtras();
  if (W.week >= W.fix[W.userLeague].length) finishSeason();
  saveAutoCareer();
}

function finishSeason() {
  completeWorld();
  const lg = LG(W.userLeague), tb = table(lg.id);
  const pos = tb.findIndex(r => r.id === W.userClub) + 1;
  const prize = Math.max(500000, Math.round((tb.length - pos + 1) * lg.strength * 28000));
  W.budget += prize;
  W.hist.push({ season: W.season, league: lg.name, pos, pts: tb[pos - 1].pts });

  W.nextQual = { EU: [], AS: [], WC: [] };
  LEAGUES.filter(l => !l.level).forEach(l => {
    const t = table(l.id).slice(0, 3).map(x => x.id); W.nextQual.WC.push(...table(l.id).slice(0, 4).map(x => x.id));
    if (l.conf === 'EU' || l.conf === 'AS') W.nextQual[l.conf].push(...t);
  });

  let moved = '';
  LEAGUES.filter(l => l.child).forEach(up => {
    const lo = LG(up.child), tU = table(up.id), tL = table(lo.id);
    const down = tU.slice(-3).map(x => x.id), prom = tL.slice(0, 3).map(x => x.id);
    down.forEach(id => { W.clubs[id].league = lo.id; W.clubs[id].tier = 3; });
    prom.forEach(id => { W.clubs[id].league = up.id; W.clubs[id].tier = 4; });
    up.ids = up.ids.filter(i => !down.includes(i)).concat(prom);
    lo.ids = lo.ids.filter(i => !prom.includes(i)).concat(down);
    if (up.id === lg.id || lo.id === lg.id) {
      moved = ` Promosi ke ${up.name}: ${prom.map(i => W.clubs[i].name).join(', ')}. Degradasi ke ${lo.name}: ${down.map(i => W.clubs[i].name).join(', ')}.`;
    }
    prom.concat(down).forEach(ensureRoster);
  });
  W.userLeague = W.clubs[W.userClub].league;

  let champBonus = 0;
  if (pos === 1) {
    champBonus = Math.round(prize * .6 + lg.strength * lg.strength * 40);
    W.budget += champBonus;
    W.booster = { left: 5 };
    addNews(`Juara ${lg.name}! Bonus ${money(champBonus)} dan booster kekuatan +6% selama 5 laga.`);
  }
  const worldAw = computeWorldAwards();
  W.awards = W.awards || [];
  W.awards.push({ season: W.season, world: worldAw });
  addFabrizio(`GALA PENGHARGAAN DUNIA ${W.season}: ${worldAw.bestClub.name} dinobatkan Klub Terbaik Dunia & ${worldAw.bestCoach.name} Pelatih Terbaik Dunia! Here we go! 🚨`);
  saveAutoCareer();
  addNews(`Musim ${W.season} selesai. ${W.clubs[W.userClub].name} finis peringkat ${pos}. Juara: ${W.clubs[tb[0].id].name}. Hadiah ${money(prize)}.${moved}`);
  W.over = true;
  W.summary = { leagueId: lg.id, pos, champ: W.clubs[tb[0].id].name, prize, moved, league: lg.name, champBonus, isChamp: pos === 1, trophy: LEAGUES.findIndex(l => l.id === lg.id), world: worldAw };
  W.summary.won = trophiesWon();
}

function newSeason() {
  W.season++;
  Object.keys(W.rosters).forEach(cid => {
    const c = W.clubs[cid], r = RNG(hashStr(cid + W.season) ^ W.seed);
    let ids = W.rosters[cid];
    ids.forEach(id => {
      const p = W.players[id];
      p.age++; p.apps = p.goals = p.assists = 0; p.rS = 0; p.rN = 0; p.energy = 100; p.inj = 0;
      const growthLimit = Math.max(p.ovr, p.pot || p.ovr), growthGap = growthLimit - p.ovr;
      let d = 0;
      if (p.age <= 24 && growthGap > 0) d = 1 + (growthGap >= 4 && r() < .3 ? 1 : 0);
      else if (p.age <= 29 && growthGap > 0 && r() < .5) d = 1;
      else if (p.age >= 30) d = -Math.floor(r() * 3);
      p.ovr = clamp(Math.min(growthLimit, p.ovr + d), 30, 95);
      recomputeVal(p);
    });
    ids = ids.filter(id => W.players[id].age <= 37 || cid === W.userClub);
    while (ids.length < 22) {
      const pos = SQUAD[Math.floor(r() * SQUAD.length)], p = genPlayer(r, pos, clubBase(c) - 3, LG(c.league).country);
      p.age = 17 + Math.floor(r() * 4); p.club = cid; p.num = 30 + ids.length; W.players[p.id] = p; ids.push(p.id);
    }
    W.rosters[cid] = ids;
  });
  academySeason(); W.neg = {};
  W.sim = simLeaguesOf(W.userLeague); W.sim.forEach(l => LG(l).ids.forEach(ensureRoster));
  setupSeason();
  initContinentalCups(W.nextQual && W.nextQual.EU, W.nextQual && W.nextQual.AS); initWorldCup(W.nextQual && W.nextQual.WC);
  refreshMarkets();
  W.lineup = autoLineup(W.userClub, W.lineup.form, W.lineup.slots);
  W.summary = null;
  addFabrizio(`Musim baru ${W.season}/${W.season + 1} resmi dimulai! Kualifikasi Top 3 Eropa & Asia telah diundi, here we go! 🚨`);
  saveAutoCareer();
}

/* ===== Pindahan resmi Januari 2027 (dari PDF) ===== */
function applyScheduledMoves() {
  return; /* tidak ada perpindahan di luar notepad */
  if (W.season !== 2026 || W.week !== WINDOWS[1][0] || W.movesDone) return;
  W.movesDone = true;
  [].forEach(([nm, from, to]) => {
    const fc = Object.values(W.clubs).find(c => c.name === from), tc = Object.values(W.clubs).find(c => c.name === to);
    if (!fc || !tc || fc.id === W.userClub || tc.id === W.userClub) return;
    const fr = ensureRoster(fc.id), tr = ensureRoster(tc.id), pid = fr.find(id => W.players[id].name === nm);
    if (!pid) return;
    W.rosters[fc.id] = fr.filter(id => id !== pid); tr.push(pid); W.players[pid].club = tc.id;
    addFabrizio(`DONE DEAL: ${nm} resmi pindah dari ${from} ke ${to} di bursa Januari 2027! Here we go! 🚨`);
  });
}

/* ===== Simulasi ronde liga (klub lain) ===== */
function simLeagueRound(lg, wk, skipUser) {
  const rnd = (W.fix[lg.id] || [])[wk] || [];
  const r = RNG(hashStr(lg.id + W.season + wk) ^ W.seed);
  rnd.forEach(([mh, ma]) => {
    if (skipUser && lg.id === W.userLeague && (mh === W.userClub || ma === W.userClub)) return;
    const d = (clubBase(W.clubs[mh]) + 3 - clubBase(W.clubs[ma])) / 13;
    const g0 = clamp(Math.round(1.3 + d + (r() - .5) * 2.2), 0, 6);
    const g1 = clamp(Math.round(1.1 - d + (r() - .5) * 2.2), 0, 6);
    recordMatch(lg.id, mh, ma, g0, g1);
  });
}

/* ===== Piala Dunia Klub CMF =====
   Peserta: 4 besar tiap liga utama (11 liga, Liga 2 tidak ikut) = 44 klub.
   Fase liga 6 laga -> peringkat 1-10 lolos langsung ke 16 Besar, peringkat 40-44 tersingkir,
   peringkat 11-39 (29 klub) play-off sampai tersisa 6 klub -> 16 Besar, Perempat Final, Semifinal, Final. */
const WC_STAGES = ['Fase Liga', 'Play-off 1', 'Play-off 2', 'Play-off 3', '16 Besar', 'Perempat Final', 'Semifinal', 'Final'];
function initWorldCup(q) {
  if (!W.cups) W.cups = {};
  let ids = q && q.length >= 40 ? q.slice(0, 44) : [];
  if (!ids.length) LEAGUES.filter(l => !l.level).forEach(l => l.ids.slice(0, 4).forEach(id => ids.push(id)));
  W.cups.WC = { name: 'Piala Dunia Klub CMF', conf: 'WC', q: ids, stage: 0, lp: null, po: [], ko: [], pool: [], direct: [], out: [], rank: {}, main: [], alive: [], champ: null };
}
function wcMatch(a, b, r, ko) {
  const d = (clubBase(W.clubs[a]) - clubBase(W.clubs[b])) / 13;
  const g0 = clamp(Math.round(1.3 + d + (r() - .5) * 2.4), 0, 6), g1 = clamp(Math.round(1.1 - d + (r() - .5) * 2.4), 0, 6);
  return [a, b, g0, g1, ko && g0 === g1 ? (r() < .5 + d * .08 ? 1 : 2) : 0];
}
const wcWin = m => m[2] > m[3] ? m[0] : m[3] > m[2] ? m[1] : (m[4] === 1 ? m[0] : m[1]);
function wcStage(cup) {
  const k = cup.stage, r = RNG(hashStr('wc' + W.season + k) ^ W.seed), seedOf = id => cup.rank[id] || 99;
  const mine = W.userClub; let next = k + 1;
  if (k === 0) {
    const t = {}; cup.q.forEach(id => { t[id] = { id, p: 0, w: 0, d: 0, l: 0, gf: 0, ga: 0, pts: 0 }; });
    const played = new Set(); cup.lp = { rows: [], games: [] };
    for (let md = 0; md < 6; md++) {
      const left = cup.q.slice().sort(() => r() - .5), games = [];
      while (left.length > 1) {
        const a = left.shift(); let j = left.findIndex(b => !played.has(a + b) && W.clubs[b].league !== W.clubs[a].league);
        if (j < 0) j = left.findIndex(b => !played.has(a + b)); if (j < 0) j = 0;
        const b = left.splice(j, 1)[0]; played.add(a + b); played.add(b + a);
        const m = wcMatch(a, b, r, false); games.push(m);
        const x = t[a], y = t[b]; x.p++; y.p++; x.gf += m[2]; x.ga += m[3]; y.gf += m[3]; y.ga += m[2];
        if (m[2] > m[3]) { x.w++; x.pts += 3; y.l++; } else if (m[3] > m[2]) { y.w++; y.pts += 3; x.l++; } else { x.d++; y.d++; x.pts++; y.pts++; }
      }
      cup.lp.games.push(games);
    }
    cup.lp.rows = Object.values(t).sort((a, b) => b.pts - a.pts || (b.gf - b.ga) - (a.gf - a.ga) || b.gf - a.gf || clubBase(W.clubs[b.id]) - clubBase(W.clubs[a.id]));
    const ord = cup.lp.rows.map(x => x.id); ord.forEach((id, i) => { cup.rank[id] = i + 1; });
    cup.direct = ord.slice(0, 10); cup.out = ord.slice(-5); cup.pool = ord.slice(10, ord.length - 5); cup.alive = cup.pool.slice();
    const me = cup.q.includes(mine) ? cup.rank[mine] : 0;
    if (me) addNews(`${W.clubs[mine].name} finis peringkat ${me} di fase liga ${cup.name}: ${me <= 10 ? 'lolos langsung ke 16 Besar!' : me > ord.length - 5 ? 'tersingkir.' : 'melaju ke play-off.'}`);
    addFabrizio(`${cup.name}: fase liga selesai. 10 klub lolos langsung, 29 klub ke play-off, 5 klub terbawah tersingkir. Here we go! 🚨`);
  } else if (k <= 3) {
    const ids = cup.alive.slice().sort((a, b) => seedOf(a) - seedOf(b)), n = ids.length, need = n - 6, m = Math.min(need, Math.floor(n / 2));
    const byes = ids.slice(0, n - 2 * m), pl = ids.slice(n - 2 * m), pairs = [], win = [];
    for (let i = 0; i < m; i++) { const g = wcMatch(pl[i], pl[pl.length - 1 - i], r, true); pairs.push(g); win.push(wcWin(g)); }
    cup.po.push({ name: WC_STAGES[k], pairs, byes }); cup.alive = byes.concat(win).sort((a, b) => seedOf(a) - seedOf(b));
    if (k === 3 || cup.alive.length <= 6) { next = 4; cup.main = cup.direct.concat(cup.alive).sort((a, b) => seedOf(a) - seedOf(b)); }
  } else {
    const ids = (k === 4 ? cup.main : cup.alive).slice().sort((a, b) => seedOf(a) - seedOf(b)), pairs = [], win = [];
    for (let i = 0; i < ids.length / 2; i++) { const g = wcMatch(ids[i], ids[ids.length - 1 - i], r, true); pairs.push(g); win.push(wcWin(g)); }
    cup.ko.push({ name: WC_STAGES[k], pairs }); cup.alive = win;
    if (k === 7) {
      cup.champ = win[0];
      addFabrizio(`JUARA DUNIA: ${W.clubs[cup.champ].name} menjuarai ${cup.name}! 🏆 Here we go!`);
      if (cup.champ === mine) { const bonus = 20000000; W.budget += bonus; addNews(`Juara ${cup.name}! Bonus ${money(bonus)} masuk kas klub.`); }
    }
  }
  cup.stage = next;
}
function simWorldCup() {
  const cup = W.cups && W.cups.WC; if (!cup || cup.champ || !W.fix[W.userLeague]) return;
  const L = W.fix[W.userLeague].length;
  while (cup.stage < 8 && !cup.champ && W.week >= Math.round(L * (cup.stage + 1) / 10)) wcStage(cup);
}
function completeWorld() {
  LEAGUES.forEach(lg => { const n = (W.fix[lg.id] || []).length; for (let wk = W.week; wk < n; wk++) simLeagueRound(lg, wk, true); });
  for (let i = 0; i < 6; i++) simContinentalRound();
  const cup = W.cups && W.cups.WC; if (cup) while (cup.stage < 8 && !cup.champ) wcStage(cup);
}
function renderWC() {
  if (!W.cups.WC) initWorldCup(null);
  const cup = W.cups.WC, nm = id => esc(W.clubs[id] ? W.clubs[id].name : id), me = id => id === W.userClub ? 'me' : '';
  const fx = g => `<div class="fx ${g[0] === W.userClub || g[1] === W.userClub ? 'me' : ''}"><span>${nm(g[0])}</span><b>${g[2]} - ${g[3]}${g[4] ? ' <small>(pen)</small>' : ''}</b><span>${nm(g[1])}</span></div>`;
  const upcoming = cup.stage < 8 ? `<p class="hint">Tahap berikutnya: <b>${WC_STAGES[cup.stage]}</b>.</p>` : '';
  let h = `<section class="card"><div class="eyebrow">🌍 ${esc(cup.name)}</div>
    <p class="hint">Diikuti <b>4 besar tiap liga utama</b> (Liga 1 Indonesia ikut, Liga 2 tidak) — ${cup.q.length} klub. Fase liga 6 laga: <b>peringkat 1–10 lolos langsung</b>, <b>5 terbawah tersingkir</b>, sisanya <b>play-off</b> menuju 16 Besar.</p>
    ${cup.champ ? `<div class="motm"><span>🏆 Juara</span><b>${nm(cup.champ)}</b></div>` : ''}${upcoming}</section>`;
  if (!cup.lp) {
    h += `<section class="card"><div class="eyebrow">Peserta</div>${LEAGUES.filter(l => !l.level).map(l => { const ids = cup.q.filter(id => W.clubs[id] && W.clubs[id].league === l.id); return ids.length ? `<p class="hint"><b>${esc(l.name)}:</b> ${ids.map(nm).join(', ')}</p>` : ''; }).join('')}</section>`;
    return h;
  }
  const rows = cup.lp.rows, n = rows.length;
  h += `<div class="tblwrap"><table class="tbl"><thead><tr><th>#</th><th class="l">Fase Liga</th><th>M</th><th>M</th><th>S</th><th>K</th><th>SG</th><th>Poin</th></tr></thead><tbody>${rows.map((r, i) => {
    const z = i < 10 ? 'pro' : i >= n - 5 ? 'rel' : 'cont', b = i < 10 ? '<span class="qbadge pr">Lolos</span>' : i >= n - 5 ? '<span class="qbadge rl">Gugur</span>' : '<span class="qbadge">Play-off</span>', gd = r.gf - r.ga;
    return `<tr class="${me(r.id)} ${z}"><td>${i + 1}</td><td class="l">${crestTag(r.id, 20)}<span>${nm(r.id)}${b}</span></td><td>${r.p}</td><td>${r.w}</td><td>${r.d}</td><td>${r.l}</td><td>${gd > 0 ? '+' + gd : gd}</td><td><b>${r.pts}</b></td></tr>`;
  }).join('')}</tbody></table></div>`;
  cup.po.forEach(rd => { h += `<section class="card"><div class="eyebrow">${rd.name}</div>${rd.pairs.map(fx).join('')}${rd.byes.length ? `<p class="hint">Langsung lanjut: ${rd.byes.map(nm).join(', ')}</p>` : ''}</section>`; });
  cup.ko.forEach(rd => { h += `<section class="card"><div class="eyebrow">${rd.name}</div>${rd.pairs.map(fx).join('')}</section>`; });
  return h;
}

/* ===== Animasi angkat piala (bentuk piala beda tiap kompetisi) ===== */
const TROPHY = {
  id1: ['crown', '#ffe27a', '#d19a1c', 'BRI Super League 1'], id2: ['cup', '#e5e7eb', '#8a94a6', 'Pegadaian Liga 2'],
  epl: ['lidcup', '#d8b4fe', '#7e22ce', 'Premier League'], laliga: ['vase', '#fca5a5', '#dc2626', 'LaLiga'],
  seriea: ['shield', '#93c5fd', '#1d4ed8', 'Serie A'], bundes: ['plate', '#fecaca', '#b91c1c', 'Bundesliga'],
  ligue1: ['torch', '#86efac', '#15803d', 'Ligue 1'], ered: ['ball', '#fdba74', '#ea580c', 'Eredivisie'],
  liga_pt: ['pillar', '#bbf7d0', '#ca8a04', 'Liga Portugal'], spl: ['star', '#6ee7b7', '#047857', 'Saudi Pro League'],
  j1: ['laurel', '#fda4af', '#be123c', 'J1 League'], kleague: ['hexcup', '#7dd3fc', '#0369a1', 'K League 1'],
  EU: ['bigear', '#f1f5f9', '#64748b', 'Piala Champions Eropa'], AS: ['lidcup', '#67e8f9', '#0e7490', 'Piala Champions Asia'],
  WC: ['globe', '#ffe27a', '#b45309', 'Piala Dunia Klub CMF'], MVP: ['star', '#ffe27a', '#d97706', 'MVP Pertandingan']
};
function trophySVG(key, uid) {
  const [shape, c1, c2] = TROPHY[key] || TROPHY.id1, g = `url(#tg${uid})`;
  const base = `<rect x="44" y="96" width="12" height="20" fill="${g}"/><rect x="28" y="114" width="44" height="12" rx="3" fill="${c2}"/><rect x="34" y="108" width="32" height="8" rx="3" fill="${g}"/>`;
  const handles = `<path d="M26 28 Q4 30 10 52 Q16 66 32 64" fill="none" stroke="${c2}" stroke-width="6"/><path d="M74 28 Q96 30 90 52 Q84 66 68 64" fill="none" stroke="${c2}" stroke-width="6"/>`;
  const bowl = `<path d="M26 14 H74 V44 Q74 80 50 90 Q26 80 26 44Z" fill="${g}" stroke="${c2}" stroke-width="2"/><path d="M34 20 V46 Q34 68 44 78" stroke="#fff" stroke-opacity=".5" stroke-width="4" fill="none"/>`;
  const S = {
    cup: handles + bowl + base,
    bigear: `<path d="M30 20 Q-6 18 8 56 Q16 78 40 70" fill="none" stroke="${c2}" stroke-width="9"/><path d="M70 20 Q106 18 92 56 Q84 78 60 70" fill="none" stroke="${c2}" stroke-width="9"/><path d="M34 12 H66 V40 Q66 84 50 96 Q34 84 34 40Z" fill="${g}" stroke="${c2}" stroke-width="2"/>` + base,
    lidcup: handles + bowl + `<path d="M30 14 Q50 -6 70 14Z" fill="${c2}"/><circle cx="50" cy="-2" r="5" fill="${g}"/>` + base,
    crown: handles + bowl + `<path d="M26 14 L32 -8 L42 8 L50 -12 L58 8 L68 -8 L74 14Z" fill="${g}" stroke="${c2}" stroke-width="2"/>` + base,
    vase: `<path d="M38 6 H62 L60 22 Q86 40 76 72 Q68 92 50 94 Q32 92 24 72 Q14 40 40 22Z" fill="${g}" stroke="${c2}" stroke-width="2"/><path d="M30 44 H70 M28 60 H72" stroke="${c2}" stroke-width="3"/>` + base,
    shield: `<path d="M18 12 H82 V52 Q82 84 50 98 Q18 84 18 52Z" fill="${g}" stroke="${c2}" stroke-width="3"/><path d="M50 22 L56 40 L74 40 L60 50 L66 68 L50 57 L34 68 L40 50 L26 40 L44 40Z" fill="${c2}" opacity=".85"/>` + base.replace('y="96" width="12" height="20"', 'y="98" width="12" height="12"'),
    plate: `<ellipse cx="50" cy="40" rx="48" ry="16" fill="${g}" stroke="${c2}" stroke-width="3"/><ellipse cx="50" cy="38" rx="34" ry="9" fill="${c2}" opacity=".45"/><circle cx="50" cy="38" r="8" fill="#fff" opacity=".7"/><path d="M40 54 H60 L54 96 H46Z" fill="${g}"/>` + base,
    torch: `<path d="M50 -14 Q70 12 56 24 Q64 10 50 4 Q36 14 44 24 Q30 12 50 -14Z" fill="#fbbf24"/><path d="M24 24 H76 L66 60 H34Z" fill="${g}" stroke="${c2}" stroke-width="2"/><path d="M42 60 H58 L56 96 H44Z" fill="${g}"/>` + base,
    ball: `<circle cx="50" cy="44" r="38" fill="#fff" stroke="${c2}" stroke-width="4"/><path d="M50 26 L66 38 L60 58 H40 L34 38Z" fill="${c2}"/><path d="M50 26 V8 M66 38 L84 32 M60 58 L72 74 M40 58 L28 74 M34 38 L16 32" stroke="${c2}" stroke-width="3"/>` + base,
    pillar: `<path d="M50 -10 L74 20 V96 H26 V20Z" fill="${g}" stroke="${c2}" stroke-width="3"/><path d="M38 30 V90 M50 30 V90 M62 30 V90" stroke="${c2}" stroke-width="3" opacity=".6"/>` + `<rect x="22" y="94" width="56" height="12" rx="3" fill="${c2}"/><rect x="28" y="106" width="44" height="14" rx="3" fill="${g}"/>`,
    star: `<path d="M50 -10 L62 26 L100 28 L70 50 L80 88 L50 66 L20 88 L30 50 L0 28 L38 26Z" fill="${g}" stroke="${c2}" stroke-width="3"/>` + base.replace('y="96" width="12" height="20"', 'y="88" width="12" height="28"'),
    laurel: `<path d="M50 90 Q8 80 12 30 M50 90 Q92 80 88 30" fill="none" stroke="${g}" stroke-width="10" stroke-linecap="round"/><path d="M20 50 l-12 -4 M18 66 l-12 2 M80 50 l12 -4 M82 66 l12 2 M26 34 l-8 -10 M74 34 l8 -10" stroke="${c2}" stroke-width="6" stroke-linecap="round"/><circle cx="50" cy="44" r="18" fill="${g}" stroke="${c2}" stroke-width="3"/>` + base,
    hexcup: `<path d="M24 14 H76 L88 36 L76 58 H24 L12 36Z" fill="${g}" stroke="${c2}" stroke-width="3"/><path d="M36 26 H64 L72 36 L64 46 H36 L28 36Z" fill="${c2}" opacity=".5"/><path d="M38 58 H62 L56 98 H44Z" fill="${g}"/>` + base,
    globe: `<circle cx="50" cy="42" r="38" fill="${g}" stroke="${c2}" stroke-width="3"/><ellipse cx="50" cy="42" rx="16" ry="38" fill="none" stroke="${c2}" stroke-width="2.5"/><path d="M12 42 H88 M18 22 H82 M18 62 H82" stroke="${c2}" stroke-width="2.5"/><path d="M30 78 Q50 100 70 78" fill="none" stroke="${c2}" stroke-width="7"/>` + base
  };
  return `<svg viewBox="-12 -24 124 160" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="tg${uid}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="${c1}"/><stop offset=".55" stop-color="${c2}"/><stop offset="1" stop-color="${c1}"/></linearGradient></defs>${S[shape] || S.cup}</svg>`;
}
function trophiesWon() {
  const out = [], me = W.userClub, s = W.summary || {};
  if (s.isChamp) { const lid = W.clubs[me].league; out.push(s.leagueId || lid); }
  if (W.cups) ['EU', 'AS', 'WC'].forEach(k => { if (W.cups[k] && W.cups[k].champ === me) out.push(k); });
  return out;
}
function playCer(key) {
  const T = TROPHY[key] || TROPHY.id1, c = userClub(), k = c.kit, id = 'cer' + Date.now() % 100000;
  let old = document.getElementById('cer'); if (old) old.remove();
  const el = document.createElement('div'); el.id = 'cer'; el.className = 'cer';
  const conf = Array.from({ length: 46 }, (_, i) => `<i style="left:${Math.random() * 100}%;--d:${(Math.random() * 3).toFixed(2)}s;--t:${(2.6 + Math.random() * 2).toFixed(2)}s;background:${['#ffe27a', '#fff', k.c1, '#38e58c', '#4cc9f0', '#ff4d6d'][i % 6]}"></i>`).join('');
  const team = Array.from({ length: 9 }, (_, i) => `<div class="cp" style="--i:${i};--jc:${i % 2 ? k.c1 : k.c1};--sk:${SKINS[i % 5]};--sh:${k.shorts}"><b class="h"></b><b class="bd"></b><b class="a l"></b><b class="a r"></b><b class="g l"></b><b class="g r"></b></div>`).join('');
  el.innerHTML = `<div class="cer-sky"></div><div class="cer-rays"></div>${conf}
    <div class="cer-title"><small>JUARA</small><h2>${T[3]}</h2><p>${esc(c.name)} · Musim ${W.season}/${W.season + 1}</p></div>
    <div class="cer-trophy" style="--glow:${T[1]}">${trophySVG(key, id)}</div>
    <div class="cer-team">${team}</div><div class="cer-grass"></div>
    <button class="btn cer-x" data-act="cerclose">Lanjut</button>`;
  document.body.appendChild(el);
  try { SFX.init(); SFX.resume(); SFX.goal(); SFX.whistle && SFX.whistle(2); } catch (e) {}
}

/* ===== Transfer & Fabrizio Romano ===== */
function marketPlayers(lid) {
  const out = []; if (lid === 'FA') return W.faPool.map(id => W.players[id]);
  LG(lid).ids.forEach(cid => { if (cid === W.userClub) return; ensureRoster(cid).forEach(id => out.push(W.players[id])); });
  return out;
}
const priceOf = p => p.club === 'FA' ? Math.round(p.val * .15) : Math.round(p.val * (1 + (p.club && W.clubs[p.club] && W.clubs[p.club].tier === 1 ? .15 : 0)));
function buyPlayer(pid,fee,contractYears,promiseStarter){
  const p=W.players[pid],price=fee==null?priceOf(p):fee,ros=W.rosters[W.userClub];
  if(!p)return 'Pemain tidak ditemukan.';
  if(p.club!=='FA'&&!windowOpen())return 'Bursa transfer sedang tutup.';
  if(ros.length>=40)return 'Skuad penuh (maks 40 pemain).';
  if(price>W.budget)return 'Dana tidak cukup.';
  const from=p.club==='FA'?'Agen Bebas':W.clubs[p.club].name;
  if(p.club==='FA')W.faPool=W.faPool.filter(i=>i!==pid);else W.rosters[p.club]=W.rosters[p.club].filter(i=>i!==pid);
  const years=clamp(Number(contractYears)||playerContractYears(p),1,5);
  p.num=availableShirtNumber(W.userClub,p.num,pid);p.contract={years,startSeason:W.season,endSeason:W.season+years};
  p.rolePromise=promiseStarter?'starter':'rotation';p.club=W.userClub;ros.push(pid);W.budget-=price;
  W.clubs[W.userClub].cohesion=clamp(W.clubs[W.userClub].cohesion-2,5,100);
  const empty=W.lineup.slots.find(x=>!x.pid);
  if(promiseStarter){
    const role={GK:['GK'],CB:['CB','LB','RB'],LB:['LB','CB'],RB:['RB','CB'],DM:['DM','CM'],CM:['CM','DM','AM'],AM:['AM','CM','RW','LW'],LW:['LW','RW','ST'],RW:['RW','LW','ST'],ST:['ST','CF'],CF:['CF','ST']};
    const positions=role[p.pos]||[p.pos],choices=W.lineup.slots.filter(x=>positions.includes(x.pos));
    const slot=choices.sort((a,b)=>(W.players[a.pid]?.ovr||0)-(W.players[b.pid]?.ovr||0))[0]||empty;
    if(slot){W.lineup.slots.forEach(x=>{if(x.pid===pid)x.pid=null});slot.pid=pid}
  }else if(empty)empty.pid=pid;
  addFabrizio('BREAKING: '+p.name+' resmi bergabung ke '+userClub().name+' dari '+from+' dengan mahar '+money(price)+' dan kontrak '+years+' musim!'+(promiseStarter?' Dijanjikan menjadi starter.':'')+' Here we go! 🚨');
  saveAutoCareer();
  return null;
}

function sellPlayer(pid,targetClubId,offerPrice){
  if(!windowOpen())return 'Bursa transfer sedang tutup.';
  const ros=W.rosters[W.userClub];if(ros.length<=18)return 'Skuad minimal 18 pemain.';
  const p=W.players[pid],target=W.clubs[targetClubId];if(!p||!target||targetClubId===W.userClub)return 'Pilih tawaran klub yang valid.';
  const destination=ensureRoster(targetClubId);if(destination.length>=40)return 'Skuad klub tujuan sudah penuh.';
  const sourceName=userClub().name,price=Number(offerPrice)||Math.round(p.val*.9);
  W.rosters[W.userClub]=ros.filter(i=>i!==pid);W.budget+=price;W.lineup.slots.forEach(s=>{if(s.pid===pid)s.pid=null});
  p.num=availableShirtNumber(targetClubId,p.num,pid);p.club=targetClubId;p.acad=false;destination.push(pid);fixLineup();
  addFabrizio('RESMI: '+p.name+' pindah dari '+sourceName+' ke '+target.name+' dengan nilai '+money(price)+'! Here we go! 🚨');
  saveAutoCareer();
  return null;
}

function hireCoach(cid) {
  const co = W.coaches[cid], c = W.clubs[W.userClub]; if (co.price > W.budget) return 'Dana tidak cukup.'; ensureStaff();
  W.budget -= co.price; W.coachPool = W.coachPool.filter(i => i !== cid); W.staff.push(cid); co.club = c.id;
  c.coach = cid; c.cohesion = clamp(c.cohesion - 5, 5, 100);
  addFabrizio(`PELATIH BARU: ${co.name} (${STYLES[co.style].n}) resmi menandatangani kontrak bersama ${c.name}! Here we go! 🚨`);
  saveAutoCareer();
  return null;
}
function setFormation(key) {
  const slots = parseForm(key), used = new Set(), prev = W.lineup.slots.slice();
  slots.forEach(s => { const i = prev.findIndex(q => q.pos === s.pos && q.pid && !used.has(q.pid)); if (i >= 0) { s.pid = prev[i].pid; used.add(s.pid); prev[i] = { ...prev[i], pid: null }; } });
  const rest = autoLineup(W.userClub, key).slots;
  slots.forEach((s, i) => { if (!s.pid) { const cand = rest[i].pid; if (!used.has(cand)) { s.pid = cand; used.add(cand); } } });
  W.lineup = { form: key, slots }; fixLineup();
}

const SLOTS = [1, 2, 3];
const slotKey = n => SAVE_KEY + '_s' + n;
const AUTO_SAVE_KEY = SAVE_KEY + '_autosave';
function slotInfo(n) { try { const s=JSON.parse(localStorage.getItem(slotKey(n)));if(!s)return null;return {club:s.W.clubs[s.W.userClub].name,season:s.W.season,week:s.W.week,mgr:s.W.manager};}catch(e){return null;} }
function save(n) { try { localStorage.setItem(slotKey(n),JSON.stringify({W,leagueIds:LEAGUES.map(l=>[l.id,l.ids])}));saveAutoCareer();return true;}catch(e){return false;} }
function saveAutoCareer(){if(!W||!W.userClub)return false;try{localStorage.setItem(AUTO_SAVE_KEY,JSON.stringify({W,leagueIds:LEAGUES.map(l=>[l.id,l.ids]),savedAt:Date.now()}));return true;}catch(e){return false;}}
function restoreCareerSave(s){if(!s||!s.W)return false;W=s.W;W.academy=W.academy||[];W.awards=W.awards||[];W.managerContract=W.managerContract||managerContractFor(W.clubs[W.userClub]);if(!W.staff)W.staff=[W.clubs[W.userClub].coach];W.acadRec=W.acadRec||{w:0,d:0,l:0};W.neg=W.neg||{};(s.leagueIds||[]).forEach(([id,ids])=>{LG(id).ids=ids});W.sim=simLeaguesOf(W.userLeague);return true;}
function load(n){try{const ok=restoreCareerSave(JSON.parse(localStorage.getItem(slotKey(n))));if(ok)saveAutoCareer();return ok}catch(e){return false;}}
function loadAutoCareer(){try{return restoreCareerSave(JSON.parse(localStorage.getItem(AUTO_SAVE_KEY)))}catch(e){return false;}}
const hasSave = () => SLOTS.some(n => slotInfo(n)) || (()=>{try{return !!localStorage.getItem(AUTO_SAVE_KEY)}catch(e){return false}})();
function createPlayer(o) {
  W.customMade = W.customMade || {}; const n = W.customMade[W.userClub] || 0;
  if (n >= 2) return 'Maksimal 2 karakter buatan sendiri per tim.';
  if (W.rosters[W.userClub].length >= 40) return 'Skuad penuh.';
  const name = (o.name || '').trim().slice(0, 24); if (name.length < 2) return 'Isi nama pemain.';
  const age = clamp(+o.age || 19, 16, 35), ovr = age <= 20 ? 64 : age <= 25 ? 68 : 70, pot = clamp(ovr + Math.max(8, (26 - age) * 3), ovr, 94);
  const p = { id: 'p' + (W.nextId++), name, pos: o.pos, age, ovr, pot, nat: 'IDN', pace: ovr, shoot: ovr, pass: ovr, def: ovr, phys: ovr, skin: o.skin, hair: o.hair, energy: 100, inj: 0, goals: 0, apps: 0, assists: 0, club: W.userClub, num: 70 + n, custom: true };
  recomputeVal(p); W.players[p.id] = p; W.rosters[W.userClub].push(p.id); W.customMade[W.userClub] = n + 1;
  const s = W.lineup.slots.find(x => !x.pid); if (s) s.pid = p.id;
  addFabrizio(`WONDERKID BARU: ${name} promosi ke tim utama ${userClub().name}! Here we go! 🚨`);
  saveAutoCareer();
  return null;
}
function renamePlayer(pid, name) { name = name.trim().slice(0, 26); if (name.length < 2) return false; W.players[pid].name = name; return true; }

/* ===== Jendela Transfer & Negosiasi ===== */
const WINDOWS = [[0, 5, 'Musim Panas'], [18, 22, 'Musim Dingin']];
const windowOpen = () => !!W.over || WINDOWS.some(([a, b]) => W.week >= a && W.week <= b);
function windowInfo() {
  if (W.over) return { open: true, label: 'Bursa transfer terbuka (masa libur)', left: 0 };
  const w = WINDOWS.find(([a, b]) => W.week >= a && W.week <= b);
  if (w) return { open: true, label: `Bursa ${w[2]} terbuka`, left: w[1] - W.week + 1 };
  const nx = WINDOWS.find(([a]) => a > W.week);
  return { open: false, label: 'Bursa transfer tutup', next: nx ? nx[0] - W.week : (W.fix[W.userLeague].length - W.week), nextName: nx ? nx[2] : 'Musim Panas berikutnya' };
}
function minAccept(p) {
  const ask = priceOf(p); if (p.club === 'FA') return Math.round(ask * .8);
  let m = .8 + (hashStr(p.id + W.season) % 15) / 100;
  const ros = (W.rosters[p.club] || []).map(id => W.players[id]).sort((a, b) => b.ovr - a.ovr);
  if (ros.slice(0, 3).some(x => x.id === p.id)) m *= 1.15;
  if (p.age >= 31) m *= .85;
  return Math.round(ask * m);
}
function recruitmentConfidence(p,years,starter){
  const roster=(W.rosters[W.userClub]||[]).map(id=>W.players[id]).filter(q=>q&&q.pos===p.pos);
  const best=roster.length?Math.max(...roster.map(q=>q.ovr)):clubBase(userClub());
  const fit=clamp(Math.round((p.ovr-best)*.65),-12,10);
  return clamp(Math.round(39+clubStars(userClub())*5+(Number(years)-1)*2+(starter?21:0)+fit-(p.age>=31?5:0)),20,96);
}
function saleOffers(pid){
  const p=W.players[pid],base=Math.max(10000,Math.round(p.val*.9));
  return Object.values(W.clubs).filter(c=>c&&c.id!==W.userClub&&ensureRoster(c.id).length<40)
    .map(c=>{const roster=ensureRoster(c.id),need=roster.length<22?.12:roster.length>32?-.12:0;
      const fit=clamp((p.ovr-clubBase(c))/100,-.08,.1),offer=Math.round(base*(.76+clubStars(c)*.035+need+fit+(Math.random()*.22-.08))/10000)*10000;
      return {club:c.id,price:Math.max(10000,offer)};})
    .sort((a,b)=>b.price-a.price).slice(0,5);
}
function negotiate(pid, offer) {
  const p = W.players[pid]; W.neg = W.neg || {}; const st = W.neg[pid] || (W.neg[pid] = { r: 0, lock: -1 });
  if (st.lock === W.week && p.club !== 'FA') return { status: 'locked', msg: 'Klub menolak berunding lagi pekan ini.' };
  const min = minAccept(p); st.r++;
  if (offer >= min) return { status: 'accept', msg: 'Klub setuju. Kesepakatan tercapai!', price: offer };
  if (offer >= min * .85 && st.r <= 3) { const c = Math.round(Math.max(min, offer + (min - offer) * .65) / 1e4) * 1e4; return { status: 'counter', msg: `Klub menawar balik ${money(Math.max(c, min))}.`, counter: Math.max(c, min) }; }
  if (st.r >= 3) { st.lock = W.week; st.r = 0; return { status: 'locked', msg: 'Tawaran terlalu rendah. Klub mengakhiri negosiasi pekan ini.' }; }
  return { status: 'reject', msg: 'Tawaran ditolak. Terlalu jauh dari harga klub.' };
}

/* ===== Akademi U-23 ===== */
const ACAD_MAX = 12;
const inXI = id => W.lineup.slots.some(s => s.pid === id);
function toAcademy(pid) {
  const p = W.players[pid]; if (p.age >= 23) return 'Akademi hanya untuk pemain di bawah 23 tahun.';
  if (inXI(pid)) return 'Pemain masih dipakai sebagai starter.';
  if (W.academy.length >= ACAD_MAX) return 'Akademi penuh (maks ' + ACAD_MAX + ').';
  if (W.rosters[W.userClub].length <= 18) return 'Skuad utama minimal 18 pemain.';
  W.rosters[W.userClub] = W.rosters[W.userClub].filter(i => i !== pid); W.academy.push(pid); p.acad = true; addNews(`${p.name} dipindah ke akademi.`); return null;
}
function fromAcademy(pid) {
  if (W.rosters[W.userClub].length >= 40) return 'Skuad utama penuh.';
  W.academy = W.academy.filter(i => i !== pid); W.players[pid].acad = false; W.rosters[W.userClub].push(pid); addNews(`${W.players[pid].name} dipromosikan dari akademi.`); return null;
}
function releaseAcademy(pid) { W.academy = W.academy.filter(i => i !== pid); const p = W.players[pid]; p.club = 'FA'; p.acad = false; W.faPool.push(pid); W.budget += Math.round(p.val * .5); addNews(`${p.name} dilepas dari akademi (${money(Math.round(p.val * .5))}).`); }
function recomputeVal(p) { p.val = Math.max(5e4, Math.round(Math.pow(p.ovr / 100, 7.2) * 150e6 * (p.age <= 21 ? 1.35 : p.age <= 27 ? 1.1 : p.age <= 30 ? .8 : p.age <= 33 ? .45 : .2) / 1e4) * 1e4); p.wage = Math.round(p.val * .0012 / 10) * 10; }
function academyWeek() {
  const r = RNG(hashStr('ac' + W.season + W.week) ^ W.seed);
  W.academy.forEach(id => { const p = W.players[id]; if (p.ovr < p.pot && r() < .12) { p.ovr++; recomputeVal(p); } });
  if (W.academy.length >= 5) { const avg = W.academy.map(id => W.players[id].ovr).reduce((a, b) => a + b, 0) / W.academy.length, opp = 44 + r() * 20, d = (avg - opp) / 12 + (r() - .5) * 1.6; if (d > .35) W.acadRec.w++; else if (d > -.35) W.acadRec.d++; else W.acadRec.l++; }
}
function academySeason() {
  const r = RNG(hashStr('acs' + W.season) ^ W.seed), out = [];
  W.academy.forEach(id => { const p = W.players[id]; p.age++; if (p.ovr < p.pot) p.ovr = Math.min(p.pot, p.ovr + 1 + Math.floor(r() * (p.age <= 19 ? 5 : 3))); recomputeVal(p); if (p.age >= 23) out.push(id); });
  out.forEach(id => { W.academy = W.academy.filter(i => i !== id); const p = W.players[id]; p.acad = false; if (W.rosters[W.userClub].length < 40) { W.rosters[W.userClub].push(id); addNews(`${p.name} lulus akademi ke tim utama.`); } else { p.club = 'FA'; W.faPool.push(id); } });
  W.acadRec = { w: 0, d: 0, l: 0 };
  for (let i = 0; i < 2 && W.academy.length < ACAD_MAX; i++) {
    const pos = pick(r, SQUAD), base = Math.max(38, clubBase(W.clubs[W.userClub]) - 14), p = genPlayer(r, pos, base, LG(W.clubs[W.userClub].league).country);
    p.age = 16 + Math.floor(r() * 3); p.pot = clamp(p.ovr + 10 + Math.floor(r() * 14), p.ovr, 92); p.club = W.userClub; p.acad = true; recomputeVal(p); W.players[p.id] = p; W.academy.push(p.id);
  }
}

/* ===== Transfer AI & Kabar Fabrizio Romano ===== */
function aiTransfers() {
  if (W.season === 2026) return; /* skuad musim 2026/27 dikunci sesuai notepad */
  const r = RNG(hashStr('ai' + W.season + W.week) ^ W.seed);
  if (!windowOpen()) {
    if (r() < .45) {
      const lg = LG(pick(r, W.sim)), cid = pick(r, lg.ids.filter(i => i !== W.userClub));
      const p = cid && (W.rosters[cid] || []).map(id => W.players[id]).sort((a, b) => b.ovr - a.ovr)[0];
      if (p) addFabrizio(`Rumor Bursa: ${W.clubs[cid].name} sedang menyiapkan perpanjangan kontrak baru untuk ${p.name} (${p.pos}) menjelang bursa berikutnya.`);
    }
    return;
  }
  const n = 2 + Math.floor(r() * 3);
  for (let i = 0; i < n; i++) {
    const lg = LG(pick(r, W.sim)), pool = lg.ids.filter(id => id !== W.userClub); if (pool.length < 3) continue;
    const buyer = pick(r, pool), seller = pick(r, pool.filter(x => x !== buyer)); if (!seller) continue;
    const sr = ensureRoster(seller), br = ensureRoster(buyer); if (sr.length <= 20 || br.length >= 30) continue;
    const cand = sr.map(id => W.players[id]).sort((a, b) => b.ovr - a.ovr)[Math.floor(r() * 5)]; if (!cand) continue;
    W.rosters[seller] = sr.filter(id => id !== cand.id); br.push(cand.id); cand.club = buyer;
    const rp = genPlayer(r, cand.pos, clubBase(W.clubs[seller]) - 3, lg.country); rp.club = seller; rp.age = 18 + Math.floor(r() * 4); W.players[rp.id] = rp; W.rosters[seller].push(rp.id);
    if (cand.ovr >= clubBase(W.clubs[seller]) + 2) {
      addFabrizio(`DONE DEAL: ${cand.name} (${cand.pos}, ${cand.ovr}) resmi pindah dari ${W.clubs[seller].name} ke ${W.clubs[buyer].name} senilai ${money(priceOf(cand))}! Tes medis tuntas, here we go! 🚨`);
    }
  }
}
function weeklyExtras() {
  aiTransfers(); academyWeek(); applyScheduledMoves();
  if (W.week > 0 && WINDOWS.some(([a]) => a === W.week)) addFabrizio(`🚨 BURSA TRANSFER ${WINDOWS.find(([a]) => a === W.week)[2].toUpperCase()} RESMI DIBUKA! Semua klub mulai berburu tanda tangan pemain baru!`);
  if (WINDOWS.some(([, b]) => b + 1 === W.week)) addFabrizio('🔒 Bursa transfer resmi ditutup! Daftar skuad seluruh liga telah dikunci.');
}

/* ===== Penghargaan Dunia Akhir Musim ===== */
function computeWorldAwards() {
  const r = RNG(hashStr('worldaw' + W.season) ^ W.seed);
  LEAGUES.filter(l => !l.level).forEach(l => l.ids.slice(0, 4).forEach(ensureRoster));
  const allPlayers = Object.values(W.players).filter(p => p.club && p.club !== 'FA' && W.clubs[p.club]);
  const scoreP = (p, extra = 0) => {
    const avgR = p.rN >= 8 ? (p.rS / p.rN) : 6.5 + (p.ovr - 70) / 25;
    return avgR * 12 + p.ovr * .45 + (p.goals || 0) * .55 + (p.assists || 0) * .35 + extra + (r() - .5) * 1.5;
  };
  const bestByPos = filterFn => {
    const cand = allPlayers.filter(filterFn).sort((a, b) => scoreP(b) - scoreP(a));
    const p = cand[0] || allPlayers[0];
    return { pid: p.id, name: p.name, pos: p.pos, ovr: p.ovr, age: p.age, club: W.clubs[p.club].name, cid: p.club, goals: p.goals || 0, assists: p.assists || 0, rating: Math.round(clamp(p.rN >= 5 ? p.rS / p.rN : 7.4 + (p.ovr - 75) / 18, 6.5, 9.9) * 10) / 10, mine: p.club === W.userClub };
  };
  let bestClub = W.clubs[W.userClub], bestClubScore = -1;
  Object.values(W.clubs).forEach(c => {
    const lg = LG(c.league); if (!lg || lg.level) return;
    const tb = W.table[lg.id] && W.table[lg.id][c.id];
    const pts = tb ? tb.pts : 0;
    const cupBonus = (W.cups && W.cups.EU && W.cups.EU.champ === c.id ? 35 : 0) + (W.cups && W.cups.AS && W.cups.AS.champ === c.id ? 28 : 0) + (W.cups && W.cups.WC && W.cups.WC.champ === c.id ? 40 : 0);
    const sc = lg.strength * .75 + pts * 1.1 + cupBonus + (r() * 6);
    if (sc > bestClubScore) { bestClubScore = sc; bestClub = c; }
  });
  const bestCoachObj = W.coaches[bestClub.coach] || Object.values(W.coaches).sort((a, b) => b.ovr - a.ovr)[0];
  const bestYoung = bestByPos(p => p.age <= 21);
  const positions = [
    { label: 'Kiper Terbaik Dunia (GK)', code: 'GK', fn: p => p.pos === 'GK' },
    { label: 'Bek Tengah Terbaik Dunia (CB)', code: 'CB', fn: p => p.pos === 'CB' },
    { label: 'Bek Sayap Terbaik Dunia (LB/RB)', code: 'FB', fn: p => p.pos === 'LB' || p.pos === 'RB' },
    { label: 'Gelandang Bertahan/Tengah (DM/CM)', code: 'CM', fn: p => p.pos === 'DM' || p.pos === 'CM' },
    { label: 'Gelandang Serang Terbaik (AM)', code: 'AM', fn: p => p.pos === 'AM' },
    { label: 'Winger Terbaik Dunia (LW/RW)', code: 'WG', fn: p => p.pos === 'LW' || p.pos === 'RW' },
    { label: 'Striker Terbaik Dunia (ST)', code: 'ST', fn: p => p.pos === 'ST' }
  ].map(x => ({ ...x, player: bestByPos(x.fn) }));
  const ballonDor = bestByPos(() => true);
  return {
    bestClub: { id: bestClub.id, name: bestClub.name, league: LG(bestClub.league).name, mine: bestClub.id === W.userClub },
    bestCoach: { id: bestCoachObj.id, name: bestCoachObj.name, club: bestClub.name, style: STYLES[bestCoachObj.style].n, ovr: bestCoachObj.ovr, mine: bestClub.id === W.userClub },
    bestYoung, ballonDor, positions
  };
}

function ensureStaff() { W.staff = W.staff || []; const cur = W.clubs[W.userClub].coach; if (!W.staff.includes(cur)) W.staff.push(cur); }
function switchCoach(cid) { ensureStaff(); if (!W.staff.includes(cid)) return 'Pelatih belum direkrut.'; const c = W.clubs[W.userClub]; if (c.coach === cid) return null; c.coach = cid; c.cohesion = clamp(c.cohesion - 2, 5, 100); addNews(`${W.coaches[cid].name} kembali memimpin tim (${STYLES[W.coaches[cid].style].n}).`); return null; }

/* ===== Sound Effects WebAudio ===== */
const SFX = {
  ctx: null, on: true,
  init() { if (!this.ctx) { const AC = window.AudioContext || window.webkitAudioContext; if (AC) this.ctx = new AC(); } },
  resume() { if (this.ctx && this.ctx.state === 'suspended') this.ctx.resume(); },
  toggle() { this.on = !this.on; return this.on; },
  tone(freq, dur, type = 'sine', vol = 0.08) {
    if (!this.on || !this.ctx) return;
    const o = this.ctx.createOscillator(), g = this.ctx.createGain();
    o.type = type; o.frequency.value = freq; g.gain.value = vol;
    o.connect(g); g.connect(this.ctx.destination);
    o.start(); o.stop(this.ctx.currentTime + dur);
  },
  whistle(n = 1) { for (let i = 0; i < n; i++) setTimeout(() => this.tone(2850, 0.22, 'triangle', 0.06), i * 280); },
  goal() { [523, 659, 784, 1046].forEach((f, i) => setTimeout(() => this.tone(f, 0.25, 'sawtooth', 0.07), i * 110)); },
  varBeep() { [800, 1200].forEach((f, i) => setTimeout(() => this.tone(f, 0.14, 'sine', 0.07), i * 160)); }
};

/* ===== Gambar Baju, Logo & Avatar Kartu ===== */
const LOGOS = {};
function getLogo(src, cb) { if (!src) return null; if (LOGOS[src]) return LOGOS[src].complete ? LOGOS[src] : null; const i = new Image(); LOGOS[src] = i; i.onload = () => cb && cb(); i.src = src; return null; }
function drawPattern(ctx, w, h, k) {
  const lum = c => { const n = parseInt(c.slice(1), 16); return ((n >> 16) * .3 + ((n >> 8) & 255) * .59 + (n & 255) * .11); };
ctx.fillStyle = k.c1; ctx.fillRect(0, 0, w, h); ctx.fillStyle = k.c2;
  if (String(k.pattern).includes('+')) {
    const [base, ...extras] = String(k.pattern).split('+'); drawPattern(ctx, w, h, { ...k, pattern: base });
    extras.forEach(part => { ctx.fillStyle = k.c2; if (part === 'pinstripes') { for (let i = 1; i < 14; i += 2) ctx.fillRect(i * w / 14, 0, Math.max(1,w/48), h); } else if (part === 'collar') { ctx.beginPath(); ctx.moveTo(w*.39,0); ctx.lineTo(w*.5,h*.12); ctx.lineTo(w*.61,0); ctx.strokeStyle=k.c2; ctx.lineWidth=Math.max(2,w*.035); ctx.stroke(); } else if (part === 'sleeves') { ctx.fillRect(0,0,w*.18,h*.24); ctx.fillRect(w*.82,0,w*.18,h*.24); } });
    return;
  }  if (k.pattern === 'stripes') { for (let i = 1; i < 7; i += 2) ctx.fillRect(i * w / 7, 0, w / 7, h); }
  else if (k.pattern === 'sleeves') { ctx.fillRect(0, 0, w * .18, h * .24); ctx.fillRect(w * .82, 0, w * .18, h * .24); }
  else if (k.pattern === 'pinstripes') { for (let i = 1; i < 14; i += 2) ctx.fillRect(i * w / 14, 0, Math.max(1, w / 48), h); }
  else if (k.pattern === 'chestband') { ctx.fillRect(0, h * .34, w, h * .22); }
  else if (k.pattern === 'centerband') { ctx.fillRect(w * .40, 0, w * .20, h); }
  else if (k.pattern === 'collar') { ctx.beginPath(); ctx.moveTo(w * .39, 0); ctx.lineTo(w * .5, h * .12); ctx.lineTo(w * .61, 0); ctx.strokeStyle = k.c2; ctx.lineWidth = Math.max(2, w * .035); ctx.stroke(); }
  else if (k.pattern === 'batik' || k.pattern === 'geometric') { ctx.save(); ctx.globalAlpha = .38; ctx.strokeStyle = k.c2; ctx.lineWidth = Math.max(1, w / 48); for (let y = -w; y < h + w; y += Math.max(7, h / 11)) { for (let x = -h; x < w + h; x += Math.max(9, w / 10)) { ctx.beginPath(); ctx.moveTo(x, y); ctx.lineTo(x + 4, y + 4); ctx.lineTo(x, y + 8); ctx.lineTo(x - 4, y + 4); ctx.stroke(); } } ctx.restore(); }
  else if (k.pattern === 'hoops') { for (let i = 1; i < 7; i += 2) ctx.fillRect(0, i * h / 7, w, h / 7); }
  else if (k.pattern === 'halves') { ctx.fillRect(w / 2, 0, w / 2, h); }
  else if (k.pattern === 'sash') { ctx.beginPath(); ctx.moveTo(0, h * .1); ctx.lineTo(w * .28, 0); ctx.lineTo(w, h * .9); ctx.lineTo(w * .72, h); ctx.closePath(); ctx.fill(); }
  else if (k.pattern === 'checks') { const n = 6; for (let y = 0; y < n; y++) for (let x = 0; x < n; x++) if ((x + y) % 2) ctx.fillRect(x * w / n, y * h / n, w / n, h / n); }
  const seam = ctx.createLinearGradient(0, 0, w, 0); seam.addColorStop(0, 'rgba(0,0,0,.16)'); seam.addColorStop(.12, 'rgba(255,255,255,.045)'); seam.addColorStop(.5, 'rgba(255,255,255,.09)'); seam.addColorStop(.88, 'rgba(255,255,255,.045)'); seam.addColorStop(1, 'rgba(0,0,0,.16)');
  ctx.fillStyle = seam; ctx.fillRect(0, 0, w, h);
  ctx.save(); ctx.globalAlpha = .12; ctx.strokeStyle = lum(k.c1) < 125 ? '#ffffff' : '#142033'; ctx.lineWidth = Math.max(1, w / 128);
  for (let i = -h; i < w + h; i += Math.max(8, w / 12)) { ctx.beginPath(); ctx.moveTo(i, 0); ctx.lineTo(i + h, h); ctx.stroke(); }
  ctx.restore();
  ctx.strokeStyle = 'rgba(255,255,255,.22)'; ctx.lineWidth = Math.max(1, w / 96); ctx.beginPath(); ctx.moveTo(w * .08, 0); ctx.lineTo(w * .08, h); ctx.moveTo(w * .92, 0); ctx.lineTo(w * .92, h); ctx.stroke();
}
function crestPath(ctx, cx, cy, s, shape) {
  ctx.beginPath();
  if (shape === 'circle') ctx.arc(cx, cy, s * .5, 0, 7);
  else if (shape === 'oval') { ctx.ellipse(cx, cy, s * .42, s * .53, 0, 0, 7); }
  else if (shape === 'diamond') { ctx.moveTo(cx, cy - s * .55); ctx.lineTo(cx + s * .45, cy); ctx.lineTo(cx, cy + s * .55); ctx.lineTo(cx - s * .45, cy); }
  else if (shape === 'hex') { for (let i = 0; i < 6; i++) { const a = Math.PI / 3 * i + Math.PI / 6; ctx.lineTo(cx + Math.cos(a) * s * .52, cy + Math.sin(a) * s * .52); } }
  else { ctx.moveTo(cx - s * .46, cy - s * .5); ctx.lineTo(cx + s * .46, cy - s * .5); ctx.lineTo(cx + s * .46, cy + s * .08); ctx.quadraticCurveTo(cx + s * .4, cy + s * .42, cx, cy + s * .58); ctx.quadraticCurveTo(cx - s * .4, cy + s * .42, cx - s * .46, cy + s * .08); }
  ctx.closePath();
}
function iconPath(ctx, cx, cy, r, ic) {
  ctx.beginPath();
  if (ic === 'star') { for (let i = 0; i < 10; i++) { const a = -Math.PI / 2 + i * Math.PI / 5, rr = i % 2 ? r * .42 : r; ctx.lineTo(cx + Math.cos(a) * rr, cy + Math.sin(a) * rr); } }
  else if (ic === 'bolt') { [[.15, -1], [-.55, .12], [-.05, .12], [-.2, 1], [.6, -.2], [.08, -.2]].forEach(([x, y]) => ctx.lineTo(cx + x * r, cy + y * r)); }
  else if (ic === 'crown') { [[-1, .7], [-1, -.5], [-.45, .1], [0, -.8], [.45, .1], [1, -.5], [1, .7]].forEach(([x, y]) => ctx.lineTo(cx + x * r * .9, cy + y * r)); }
  else if (ic === 'ball') { ctx.arc(cx, cy, r * .85, 0, 7); }
  else if (ic === 'heart') { ctx.moveTo(cx, cy + r * .85); ctx.bezierCurveTo(cx - r * 1.4, cy - r * .1, cx - r * .6, cy - r * 1, cx, cy - r * .3); ctx.bezierCurveTo(cx + r * .6, cy - r * 1, cx + r * 1.4, cy - r * .1, cx, cy + r * .85); }
  else if (ic === 'moon') { ctx.arc(cx, cy, r * .85, Math.PI * .25, Math.PI * 1.75); ctx.arc(cx + r * .4, cy, r * .68, Math.PI * 1.6, Math.PI * .4, true); }
  ctx.closePath();
}

/* ===== Logo Klub Kartun Orisinal (bentuk & motif unik per klub, warna mengikuti identitas klub) ===== */
const CREST_PAL = {r:'#d62828',b:'#1f5fd1',n:'#0b2a6b',w:'#ffffff',y:'#f2c200',k:'#14172b',g:'#1f9d55',o:'#f08a24',p:'#7b3fa0',s:'#5bb8f0',m:'#7a1b3a',l:'#c9a227',x:'#ff7eb6'};
const CREST_DB = {"Persib Bandung":"bw","Persija Jakarta":"ow","Borneo FC Samarinda":"on","Persebaya Surabaya":"gw","Dewa United Banten FC":"ok","Bali United FC":"rn","PSM Makassar":"rw","Arema FC":"by","Madura United FC":"ry","PSIM Yogyakarta":"gk","Persijap Jepara":"gy","Bhayangkara Presisi Lampung FC":"yn","Persik Kediri":"pw","Persita Tangerang":"rk","PSS Sleman":"gr","Garudayaksa FC":"kr","Java United FC":"yk","Isenmulang Kalteng FC":"gy","PSIS Semarang":"bn","Semen Padang FC":"rl","Persis Solo":"rk","Persipura Jayapura":"rk","PS Barito Putera":"yk","PSMS Medan":"gk","Persela Lamongan":"bo","Persiraja Banda Aceh":"ok","Adhyaksa FC Bekasi":"yg","RANS Nusantara FC":"yk","PSBS Biak":"go","Deltras FC":"sw","Persiba Balikpapan":"yr","PSPS Pekanbaru":"bw","Persikad Depok":"pw","Sumsel United":"ro","PSGC Ciamis":"gk","Persiku Kudus":"ow","Kendal Tornado FC":"kw","De Red FC":"rk","Arsenal":"rw","Manchester City":"sw","Liverpool":"rg","Chelsea":"bw","Manchester United":"rk","Tottenham Hotspur":"wn","Newcastle United":"kw","Aston Villa":"ms","Crystal Palace":"br","Brighton & Hove Albion":"bw","AFC Bournemouth":"rk","Brentford":"rw","Fulham":"wk","Everton":"bw","Nottingham Forest":"rw","Leeds United":"wy","West Ham United":"ms","Wolverhampton Wanderers":"ok","Burnley":"ms","Sheffield United":"rw","Real Madrid":"wl","FC Barcelona":"nm","Atlético Madrid":"rw","Athletic Bilbao":"rw","Villarreal CF":"yn","Real Sociedad":"bw","Real Betis":"gw","Sevilla FC":"wr","Girona FC":"rw","Celta Vigo":"sw","Valencia CF":"wk","CA Osasuna":"rn","Getafe CF":"bn","Rayo Vallecano":"wr","RCD Mallorca":"rk","Deportivo Alavés":"bw","RCD Espanyol":"bw","Elche CF":"gw","Levante UD":"rn","Real Oviedo":"bw","Inter Milan":"nk","SSC Napoli":"sw","AC Milan":"rk","Juventus FC":"wk","Atalanta BC":"kb","AS Roma":"my","SS Lazio":"sw","ACF Fiorentina":"pw","Bologna FC 1909":"rn","Como 1907":"bw","Torino FC":"mw","Genoa CFC":"rn","Udinese Calcio":"wk","Cagliari Calcio":"rn","Parma Calcio 1913":"yn","US Sassuolo Calcio":"gk","US Lecce":"yr","Hellas Verona":"yn","US Cremonese":"rg","Pisa SC":"nk","FC Bayern München":"rn","Borussia Dortmund":"yk","Bayer 04 Leverkusen":"rk","RB Leipzig":"rw","VfB Stuttgart":"wr","Eintracht Frankfurt":"kr","SC Freiburg":"rk","TSG Hoffenheim":"bw","Werder Bremen":"gw","VfL Wolfsburg":"gw","Borussia Mönchengladbach":"gk","1. FSV Mainz 05":"rw","FC Augsburg":"rg","Union Berlin":"rw","1. FC Köln":"rw","FC St. Pauli":"mw","1. FC Heidenheim":"rb","VfL Bochum":"bw","Paris Saint-Germain":"nr","AS Monaco":"rw","Olympique de Marseille":"sw","Olympique Lyonnais":"wb","LOSC Lille":"rn","RC Lens":"ry","OGC Nice":"rk","Stade Rennais FC":"rk","RC Strasbourg Alsace":"bw","Stade Brestois 29":"rw","Toulouse FC":"pw","FC Nantes":"yg","Paris FC":"bw","FC Lorient":"ok","Le Havre AC":"sn","FC Metz":"mw","AJ Auxerre":"bw","Angers SCO":"kw","PSV Eindhoven":"rw","AFC Ajax":"rw","Feyenoord Rotterdam":"rw","AZ Alkmaar":"rw","FC Twente":"rw","FC Utrecht":"rw","Go Ahead Eagles":"yr","NEC Nijmegen":"rg","Sparta Rotterdam":"rw","SC Heerenveen":"bw","FC Groningen":"gw","PEC Zwolle":"bw","Fortuna Sittard":"yg","Heracles Almelo":"wk","NAC Breda":"yk","RKC Waalwijk":"yb","Willem II Tilburg":"rb","Almere City FC":"rk","Sporting CP":"gw","SL Benfica":"rw","FC Porto":"bw","SC Braga":"rw","Vitória SC (Vitória de Guimarães)":"wk","FC Famalicão":"bw","Gil Vicente FC":"rb","Moreirense FC":"gw","GD Estoril Praia":"yb","Casa Pia AC":"kw","Rio Ave FC":"gw","Boavista FC":"kw","FC Arouca":"yb","CD Santa Clara":"rw","CD Nacional":"kw","AVS Futebol SAD":"rw","CF Estrela da Amadora":"rg","SC Farense":"kw","Al-Hilal SFC":"bw","Al-Nassr FC":"yn","Al-Ittihad Club":"yk","Al-Ahli Saudi FC":"gw","Al-Qadsiah FC":"yw","Al-Shabab FC":"wb","Al-Ettifaq FC":"gw","Al-Taawoun FC":"yo","Al-Fateh SC":"gw","Damac FC":"rw","Al-Fayha FC":"yg","Al-Khaleej FC":"gw","Al-Kholood Club":"wk","Al-Okhdood Club":"wr","Al-Orobah FC":"gw","Al-Raed SFC":"rw","Al-Riyadh SC":"bw","Al-Wehda FC":"rw","Vissel Kobe":"mk","Kashima Antlers":"rn","Sanfrecce Hiroshima":"pw","FC Machida Zelvia":"bw","Kawasaki Frontale":"sk","Urawa Red Diamonds":"rw","Yokohama F. Marinos":"bw","Gamba Osaka":"bk","Cerezo Osaka":"xk","FC Tokyo":"bw","Kashiwa Reysol":"yk","Nagoya Grampus":"rw","Avispa Fukuoka":"rk","Kyoto Sanga FC":"pw","Tokyo Verdy":"gw","Shonan Bellmare":"gw","Júbilo Iwata":"sw","Hokkaido Consadole Sapporo":"rk","Albirex Niigata":"ow","Sagan Tosu":"bw","Jeonbuk Hyundai Motors":"gw","Ulsan HD FC":"bw","FC Seoul":"rk","Pohang Steelers":"rk","Gangwon FC":"ow","Daejeon Hana Citizen":"pw","Gimcheon Sangmu FC":"rw","Gwangju FC":"yw","Jeju United FC":"ow","Incheon United FC":"bk","Suwon FC":"bw","Daegu FC":"sw"};
const CREST_MOTIFS = ['star','stripes','chevron','ball','crown','bolt'];
/* Preset yang menjaga siluet dan motif khas tanpa menyalin artwork resmi. */
const CREST_SHAPE = {
  'Manchester City':'circle','Chelsea':'circle','Inter Milan':'circle','SSC Napoli':'circle','FC Bayern München':'circle','Borussia Dortmund':'circle','Olympique de Marseille':'circle','OGC Nice':'circle','AFC Ajax':'circle','Feyenoord Rotterdam':'circle','Al-Hilal SFC':'circle','Al-Ittihad Club':'circle',
  'Dewa United Banten FC':'hex','AS Monaco':'diamond','Borussia Mönchengladbach':'diamond','Urawa Red Diamonds':'diamond',
  'Persib Bandung':'shield','Borneo FC Samarinda':'shield','Persebaya Surabaya':'shield','Bali United FC':'shield','PSM Makassar':'shield','Arema FC':'shield','Madura United FC':'shield','PSIM Yogyakarta':'shield','Persijap Jepara':'shield','Persik Kediri':'shield','Persita Tangerang':'shield','PSS Sleman':'shield','PSIS Semarang':'shield','Semen Padang FC':'shield',
  'Arsenal':'shield','Liverpool':'shield','Manchester United':'shield','Tottenham Hotspur':'shield','Newcastle United':'shield','Aston Villa':'shield','Crystal Palace':'shield','Brighton & Hove Albion':'shield','Real Madrid':'shield','FC Barcelona':'shield','Atlético Madrid':'shield','Athletic Bilbao':'shield','Real Betis':'shield','Sevilla FC':'shield','Valencia CF':'shield','Juventus FC':'shield','AC Milan':'shield','AS Roma':'shield','SS Lazio':'shield','Paris Saint-Germain':'shield','Sporting CP':'shield','SL Benfica':'shield','FC Porto':'shield','Vissel Kobe':'shield','Kashima Antlers':'shield','Jeonbuk Hyundai Motors':'shield','Ulsan HD FC':'shield'
};
const CREST_MOTIF = {
  'Arsenal':'crown','Manchester City':'star','Liverpool':'star','Manchester United':'stripes','Newcastle United':'chevron','Aston Villa':'crown','Brighton & Hove Albion':'stripes','West Ham United':'chevron',
  'Real Madrid':'crown','FC Barcelona':'stripes','Atlético Madrid':'stripes','Athletic Bilbao':'lion','Real Sociedad':'ball','Real Betis':'stripes','Sevilla FC':'star','Valencia CF':'bolt',
  'Inter Milan':'star','SSC Napoli':'ball','AC Milan':'stripes','Juventus FC':'chevron','Atalanta BC':'stripes','AS Roma':'wolf','SS Lazio':'eagle','ACF Fiorentina':'star','Torino FC':'bull',
  'FC Bayern München':'crown','Borussia Dortmund':'star','Bayer 04 Leverkusen':'stripes','RB Leipzig':'bull','Eintracht Frankfurt':'eagle','VfL Wolfsburg':'wolf','Borussia Mönchengladbach':'star',
  'Paris Saint-Germain':'star','AS Monaco':'diamond','Olympique de Marseille':'star','Olympique Lyonnais':'lion','LOSC Lille':'wolf','RC Lens':'stripes','OGC Nice':'eagle','FC Nantes':'star',
  'AFC Ajax':'star','PSV Eindhoven':'stripes','Feyenoord Rotterdam':'stripes','Sporting CP':'lion','SL Benfica':'eagle','FC Porto':'ball','SC Braga':'crown',
  'Al-Hilal SFC':'star','Al-Nassr FC':'star','Al-Ittihad Club':'tiger','Al-Ahli Saudi FC':'lion','Urawa Red Diamonds':'diamond','Kashima Antlers':'star','Jeonbuk Hyundai Motors':'star','Ulsan HD FC':'tiger',
  'Persib Bandung':'tiger','Borneo FC Samarinda':'star','Persebaya Surabaya':'croc','PSM Makassar':'rooster','Arema FC':'lion','Madura United FC':'bull','PSS Sleman':'eagle','PSMS Medan':'rooster','Persipura Jayapura':'star'
};
const CREST_ALIAS = { 'Man City':'Manchester City','Tottenham':'Tottenham Hotspur','Newcastle':'Newcastle United','Brighton':'Brighton & Hove Albion','Bournemouth':'AFC Bournemouth','Wolves':'Wolverhampton Wanderers','Barcelona':'FC Barcelona','Bayern Munchen':'FC Bayern München','Bayern Munich':'FC Bayern München','Bayer Leverkusen':'Bayer 04 Leverkusen','Dortmund':'Borussia Dortmund','Gladbach':'Borussia Mönchengladbach','Atletico Madrid':'Atlético Madrid','Villarreal':'Villarreal CF','Sevilla':'Sevilla FC','Girona':'Girona FC','Valencia':'Valencia CF','Roma':'AS Roma','Lazio':'SS Lazio','Atalanta':'Atalanta BC','Fiorentina':'ACF Fiorentina','Bologna':'Bologna FC 1909','Monaco':'AS Monaco','Marseille':'Olympique de Marseille','Lyon':'Olympique Lyonnais','Lille':'LOSC Lille','PSG':'Paris Saint-Germain','Ajax':'AFC Ajax','Feyenoord':'Feyenoord Rotterdam','Sporting':'Sporting CP','Benfica':'SL Benfica','Porto':'FC Porto','Al Hilal':'Al-Hilal SFC','Al Nassr':'Al-Nassr FC','Al Ittihad':'Al-Ittihad Club','FC Bayern Munchen':'FC Bayern München','Al Ahli Saudi':'Al-Ahli Saudi FC','Al Shabab':'Al-Shabab FC','Vitoria SC':'Vitória SC (Vitória de Guimarães)'};

/* Identitas klub kartun orisinal dari catatan pengguna. */
const CLUB_IDENTITY = {"Persija Jakarta":{"c1":"#f07818","c2":"#ffffff","shape":"shield","animal":"tiger","j1":"#f07818","j2":"#ffffff","pattern":"collar","logoHint":"Perisai dengan macan kemayoran"},"Persib Bandung":{"c1":"#0b2a6b","c2":"#ffffff","shape":"circle","animal":"tiger","j1":"#0b2a6b","j2":"#ffffff","pattern":"pinstripes+collar","logoHint":"Lingkaran dengan maung (harimau)"},"Persebaya Surabaya":{"c1":"#168a51","c2":"#ffffff","shape":"shield","animal":"croc","j1":"#168a51","j2":"#ffffff","pattern":"hoops","logoHint":"Perisai dengan bajul (buaya)"},"Arema FC":{"c1":"#174a9b","c2":"#f07818","shape":"shield","animal":"lion","j1":"#174a9b","j2":"#f07818","pattern":"solid","logoHint":"Perisai dengan singa"},"PSM Makassar":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":null,"j1":"#d92735","j2":"#ffffff","pattern":"chestband","logoHint":"Perisai dengan kapal pinisi"},"Bali United FC":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":"eagle","j1":"#d92735","j2":"#ffffff","pattern":"batik","logoHint":"Perisai dengan burung"},"Borneo FC Samarinda":{"c1":"#f07818","c2":"#174a9b","shape":"shield","animal":null,"j1":"#f07818","j2":"#174a9b","pattern":"batik","logoHint":"Perisai dengan motif dayak"},"Dewa United Banten FC":{"c1":"#f07818","c2":"#14172b","shape":"hex","animal":null,"j1":"#f07818","j2":"#14172b","pattern":"solid","logoHint":"Perisai modern"},"Madura United FC":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":"bull","j1":"#d92735","j2":"#ffffff","pattern":"stripes","logoHint":"Perisai dengan sapi"},"PSIS Semarang":{"c1":"#174a9b","c2":"#ffffff","shape":"shield","animal":null,"j1":"#174a9b","j2":"#ffffff","pattern":"solid","logoHint":"Perisai dengan Lawang Sewu"},"Semen Padang FC":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":"bull","j1":"#d92735","j2":"#ffffff","pattern":"batik","logoHint":"Perisai dengan kerbau (Kabau Sirah)"},"Persis Solo":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":null,"j1":"#d92735","j2":"#ffffff","pattern":"batik","logoHint":"Perisai dengan Pasoepati"},"Persipura Jayapura":{"c1":"#d92735","c2":"#14172b","shape":"shield","animal":null,"j1":"#d92735","j2":"#14172b","pattern":"stripes","logoHint":"Perisai dengan mutiara hitam"},"PS Barito Putera":{"c1":"#f2c200","c2":"#14172b","shape":"shield","animal":null,"j1":"#f2c200","j2":"#14172b","pattern":"solid","logoHint":"Perisai dengan bola dan bintang"},"PSMS Medan":{"c1":"#168a51","c2":"#ffffff","shape":"shield","animal":null,"j1":"#168a51","j2":"#ffffff","pattern":"hoops","logoHint":"Perisai dengan bola"},"Arsenal":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":null,"j1":"#d92735","j2":"#ffffff","pattern":"pinstripes+sleeves+collar","logoHint":"Meriam"},"Manchester City":{"c1":"#5bb8f0","c2":"#ffffff","shape":"circle","animal":"eagle","j1":"#5bb8f0","j2":"#ffffff","pattern":"geometric","logoHint":"Elang dan kapal di dalam lingkaran"},"Liverpool":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":"eagle","j1":"#d92735","j2":"#ffffff","pattern":"solid","logoHint":"Burung Liver dalam perisai"},"Chelsea":{"c1":"#174a9b","c2":"#ffffff","shape":"shield","animal":"lion","j1":"#174a9b","j2":"#ffffff","pattern":"collar","logoHint":"Singa memegang tongkat"},"Manchester United":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":null,"j1":"#d92735","j2":"#ffffff","pattern":"collar+sleeves","logoHint":"Setan merah dan kapal"},"Tottenham Hotspur":{"c1":"#ffffff","c2":"#10284d","shape":"shield","animal":"rooster","j1":"#ffffff","j2":"#10284d","pattern":"collar","logoHint":"Ayam jantan di atas bola"},"Newcastle United":{"c1":"#14172b","c2":"#ffffff","shape":"shield","animal":null,"j1":"#14172b","j2":"#ffffff","pattern":"stripes","logoHint":"Dua kuda laut dan perisai"},"Aston Villa":{"c1":"#741c3c","c2":"#5bb8f0","shape":"shield","animal":"lion","j1":"#741c3c","j2":"#5bb8f0","pattern":"sleeves","logoHint":"Singa menyerang"},"Real Madrid":{"c1":"#ffffff","c2":"#174a9b","shape":"circle","animal":null,"j1":"#ffffff","j2":"#c9a227","pattern":"collar","logoHint":"Lingkaran dengan mahkota"},"FC Barcelona":{"c1":"#0b2a6b","c2":"#741c3c","shape":"shield","animal":null,"j1":"#174a9b","j2":"#d92735","pattern":"stripes","logoHint":"Perisai terbagi empat"},"Atletico Madrid":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":"bear","j1":"#d92735","j2":"#ffffff","pattern":"stripes","logoHint":"Beruang dan pohon arbutus"},"Athletic Bilbao":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":"lion","j1":"#d92735","j2":"#ffffff","pattern":"stripes","logoHint":"Perisai dengan singa dan pohon"},"Villarreal CF":{"c1":"#f2c200","c2":"#174a9b","shape":"shield","animal":null,"j1":"#f2c200","j2":"#174a9b","pattern":"solid","logoHint":"Perisai dengan kapal selam kuning"},"Real Betis":{"c1":"#168a51","c2":"#ffffff","shape":"shield","animal":null,"j1":"#168a51","j2":"#ffffff","pattern":"stripes","logoHint":"Mahkota dan huruf RBB"},"Sevilla FC":{"c1":"#ffffff","c2":"#d92735","shape":"shield","animal":null,"j1":"#ffffff","j2":"#d92735","pattern":"solid","logoHint":"Perisai dengan huruf SFC"},"Valencia CF":{"c1":"#ffffff","c2":"#14172b","shape":"shield","animal":null,"j1":"#ffffff","j2":"#14172b","pattern":"collar","logoHint":"Kelelawar"},"Inter Milan":{"c1":"#174a9b","c2":"#14172b","shape":"circle","animal":null,"j1":"#174a9b","j2":"#14172b","pattern":"stripes","logoHint":"Lingkaran dengan huruf FCIM"},"AC Milan":{"c1":"#d92735","c2":"#14172b","shape":"shield","animal":null,"j1":"#d92735","j2":"#14172b","pattern":"stripes","logoHint":"Perisai dengan garis merah-hitam"},"Juventus FC":{"c1":"#14172b","c2":"#ffffff","shape":"oval","animal":null,"j1":"#14172b","j2":"#ffffff","pattern":"stripes","logoHint":"Huruf J dalam oval"},"SSC Napoli":{"c1":"#5bb8f0","c2":"#ffffff","shape":"circle","animal":null,"j1":"#5bb8f0","j2":"#ffffff","pattern":"solid","logoHint":"Lingkaran dengan huruf N"},"AS Roma":{"c1":"#741c3c","c2":"#f2c200","shape":"shield","animal":"wolf","j1":"#741c3c","j2":"#f2c200","pattern":"solid","logoHint":"Serigala dan huruf ASR"},"SS Lazio":{"c1":"#5bb8f0","c2":"#ffffff","shape":"shield","animal":"eagle","j1":"#5bb8f0","j2":"#ffffff","pattern":"solid","logoHint":"Elang"},"ACF Fiorentina":{"c1":"#7b3fa0","c2":"#ffffff","shape":"shield","animal":null,"j1":"#7b3fa0","j2":"#ffffff","pattern":"solid","logoHint":"Bunga lili"},"Atalanta BC":{"c1":"#14172b","c2":"#174a9b","shape":"shield","animal":null,"j1":"#14172b","j2":"#174a9b","pattern":"stripes","logoHint":"Perisai dengan huruf AC"},"FC Bayern Munchen":{"c1":"#d92735","c2":"#ffffff","shape":"circle","animal":null,"j1":"#d92735","j2":"#ffffff","pattern":"chestband","logoHint":"Lingkaran biru-putih"},"Borussia Dortmund":{"c1":"#f2c200","c2":"#14172b","shape":"circle","animal":null,"j1":"#f2c200","j2":"#14172b","pattern":"solid","logoHint":"Lingkaran kuning dengan BVB"},"Bayer 04 Leverkusen":{"c1":"#d92735","c2":"#14172b","shape":"circle","animal":"lion","j1":"#d92735","j2":"#14172b","pattern":"solid","logoHint":"Singa dalam lingkaran"},"RB Leipzig":{"c1":"#ffffff","c2":"#d92735","shape":"shield","animal":"bull","j1":"#ffffff","j2":"#d92735","pattern":"solid","logoHint":"Dua banteng dan bola"},"VfB Stuttgart":{"c1":"#ffffff","c2":"#d92735","shape":"shield","animal":null,"j1":"#ffffff","j2":"#d92735","pattern":"chestband","logoHint":"Kuda jantan dalam perisai"},"Eintracht Frankfurt":{"c1":"#14172b","c2":"#d92735","shape":"shield","animal":"eagle","j1":"#14172b","j2":"#d92735","pattern":"solid","logoHint":"Elang"},"Borussia Monchengladbach":{"c1":"#168a51","c2":"#ffffff","shape":"circle","animal":null,"j1":"#ffffff","j2":"#168a51","pattern":"solid","logoHint":"Lingkaran dengan huruf VfL"},"Werder Bremen":{"c1":"#168a51","c2":"#ffffff","shape":"shield","animal":null,"j1":"#168a51","j2":"#ffffff","pattern":"solid","logoHint":"Huruf W bergaya"},"Paris Saint-Germain":{"c1":"#0b2a6b","c2":"#d92735","shape":"shield","animal":null,"j1":"#0b2a6b","j2":"#d92735","pattern":"centerband","logoHint":"Menara Eiffel dan bunga lili"},"Olympique de Marseille":{"c1":"#ffffff","c2":"#5bb8f0","shape":"shield","animal":null,"j1":"#ffffff","j2":"#5bb8f0","pattern":"solid","logoHint":"Huruf OM"},"Olympique Lyonnais":{"c1":"#ffffff","c2":"#d92735","shape":"shield","animal":"lion","j1":"#ffffff","j2":"#d92735","pattern":"hoops","logoHint":"Singa"},"AS Monaco":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":null,"j1":"#d92735","j2":"#ffffff","pattern":"sash","logoHint":"Perisai dengan diagonal merah-putih"},"LOSC Lille":{"c1":"#d92735","c2":"#0b2a6b","shape":"shield","animal":null,"j1":"#d92735","j2":"#0b2a6b","pattern":"solid","logoHint":"Anjing berdiri"},"RC Lens":{"c1":"#f2c200","c2":"#d92735","shape":"shield","animal":null,"j1":"#f2c200","j2":"#d92735","pattern":"hoops","logoHint":"Perisai dengan huruf RCL"},"OGC Nice":{"c1":"#d92735","c2":"#14172b","shape":"shield","animal":"eagle","j1":"#d92735","j2":"#14172b","pattern":"stripes","logoHint":"Elang"},"Stade Rennais FC":{"c1":"#d92735","c2":"#14172b","shape":"shield","animal":null,"j1":"#d92735","j2":"#14172b","pattern":"solid","logoHint":"Perisai dengan ermine"},"PSV Eindhoven":{"c1":"#d92735","c2":"#ffffff","shape":"circle","animal":null,"j1":"#d92735","j2":"#ffffff","pattern":"stripes","logoHint":"Lingkaran dengan huruf PSV"},"AFC Ajax":{"c1":"#ffffff","c2":"#d92735","shape":"shield","animal":null,"j1":"#ffffff","j2":"#d92735","pattern":"centerband","logoHint":"Kepala Ajax (tokoh Yunani)"},"Feyenoord Rotterdam":{"c1":"#d92735","c2":"#ffffff","shape":"circle","animal":null,"j1":"#d92735","j2":"#ffffff","pattern":"halves","logoHint":"Lingkaran merah-putih"},"AZ Alkmaar":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":null,"j1":"#d92735","j2":"#ffffff","pattern":"solid","logoHint":"Huruf AZ"},"FC Twente":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":null,"j1":"#d92735","j2":"#ffffff","pattern":"solid","logoHint":"Perisai dengan huruf FC"},"FC Utrecht":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":null,"j1":"#d92735","j2":"#ffffff","pattern":"pinstripes","logoHint":"Perisai dengan huruf U"},"Sporting CP":{"c1":"#168a51","c2":"#ffffff","shape":"shield","animal":"lion","j1":"#168a51","j2":"#ffffff","pattern":"hoops","logoHint":"Singa"},"SL Benfica":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":"eagle","j1":"#d92735","j2":"#ffffff","pattern":"solid","logoHint":"Elang"},"FC Porto":{"c1":"#174a9b","c2":"#ffffff","shape":"shield","animal":null,"j1":"#174a9b","j2":"#ffffff","pattern":"stripes","logoHint":"Naga"},"SC Braga":{"c1":"#d92735","c2":"#ffffff","shape":"shield","animal":null,"j1":"#d92735","j2":"#ffffff","pattern":"solid","logoHint":"Perisai dengan huruf SCB"},"Vitoria SC":{"c1":"#ffffff","c2":"#14172b","shape":"shield","animal":null,"j1":"#ffffff","j2":"#14172b","pattern":"solid","logoHint":"Perisai dengan huruf V"},"Al-Hilal":{"c1":"#174a9b","c2":"#ffffff","shape":"shield","animal":null,"j1":"#174a9b","j2":"#ffffff","pattern":"solid","logoHint":"Bulan sabit dan bintang"},"Al-Nassr":{"c1":"#f2c200","c2":"#0b2a6b","shape":"shield","animal":null,"j1":"#f2c200","j2":"#0b2a6b","pattern":"solid","logoHint":"Perisai dengan bintang"},"Al-Ittihad":{"c1":"#f2c200","c2":"#14172b","shape":"shield","animal":"tiger","j1":"#f2c200","j2":"#14172b","pattern":"stripes","logoHint":"Harimau"},"Al-Ahli Saudi":{"c1":"#168a51","c2":"#ffffff","shape":"shield","animal":"eagle","j1":"#168a51","j2":"#ffffff","pattern":"solid","logoHint":"Elang"},"Al-Shabab":{"c1":"#ffffff","c2":"#14172b","shape":"shield","animal":null,"j1":"#ffffff","j2":"#14172b","pattern":"solid","logoHint":"Perisai dengan bintang"},"Kashima Antlers":{"c1":"#d92735","c2":"#0b2a6b","shape":"shield","animal":null,"j1":"#d92735","j2":"#0b2a6b","pattern":"solid","logoHint":"Tanduk rusa"},"Urawa Red Diamonds":{"c1":"#d92735","c2":"#ffffff","shape":"diamond","animal":null,"j1":"#d92735","j2":"#ffffff","pattern":"solid","logoHint":"Berlian merah"},"Gamba Osaka":{"c1":"#174a9b","c2":"#14172b","shape":"shield","animal":null,"j1":"#174a9b","j2":"#14172b","pattern":"stripes","logoHint":"Perisai dengan huruf G"},"Cerezo Osaka":{"c1":"#d84a9b","c2":"#0b2a6b","shape":"shield","animal":null,"j1":"#d84a9b","j2":"#0b2a6b","pattern":"solid","logoHint":"Bunga sakura"},"Vissel Kobe":{"c1":"#741c3c","c2":"#ffffff","shape":"shield","animal":null,"j1":"#741c3c","j2":"#ffffff","pattern":"solid","logoHint":"Huruf V"},"Sanfrecce Hiroshima":{"c1":"#7b3fa0","c2":"#ffffff","shape":"shield","animal":null,"j1":"#7b3fa0","j2":"#ffffff","pattern":"solid","logoHint":"Tiga anak panah"},"Kawasaki Frontale":{"c1":"#5bb8f0","c2":"#14172b","shape":"circle","animal":null,"j1":"#5bb8f0","j2":"#14172b","pattern":"hoops","logoHint":"Huruf K dalam lingkaran"},"Jeonbuk Hyundai Motors":{"c1":"#168a51","c2":"#ffffff","shape":"shield","animal":null,"j1":"#168a51","j2":"#ffffff","pattern":"solid","logoHint":"Perisai dengan bola"},"Ulsan HD FC":{"c1":"#174a9b","c2":"#f2c200","shape":"shield","animal":"tiger","j1":"#174a9b","j2":"#f2c200","pattern":"solid","logoHint":"Harimau (Horang-i)"},"FC Seoul":{"c1":"#d92735","c2":"#14172b","shape":"shield","animal":null,"j1":"#d92735","j2":"#14172b","pattern":"stripes","logoHint":"Perisai dengan huruf S"},"Pohang Steelers":{"c1":"#d92735","c2":"#14172b","shape":"shield","animal":null,"j1":"#d92735","j2":"#14172b","pattern":"hoops","logoHint":"Perisai dengan baja"},"Gangwon FC":{"c1":"#f07818","c2":"#168a51","shape":"shield","animal":null,"j1":"#f07818","j2":"#168a51","pattern":"solid","logoHint":"Perisai dengan gunung"}};
function clubIdentityFor(name){const raw=String(name||'');const norm=nrmName(LKEY(raw));let key=Object.keys(CLUB_IDENTITY).find(k=>nrmName(LKEY(k))===norm);if(key)return key;const alias=Object.keys(CREST_ALIAS).find(k=>nrmName(LKEY(k))===norm);const target=alias?CREST_ALIAS[alias]:raw;const targetNorm=nrmName(LKEY(target));key=Object.keys(CLUB_IDENTITY).find(k=>nrmName(LKEY(k))===targetNorm);if(key)return key;const reverse=Object.keys(CREST_ALIAS).find(k=>nrmName(LKEY(CREST_ALIAS[k]))===norm);const reverseNorm=reverse?nrmName(LKEY(reverse)):'';return Object.keys(CLUB_IDENTITY).find(k=>nrmName(LKEY(k))===reverseNorm)||null;}
function applyClubIdentities(){if(!W||!W.clubs)return;Object.values(W.clubs).forEach(club=>{const id=clubIdentityFor(club.name),kit=club.kit;if(!id||!kit||kit.identityApplied)return;const d=CLUB_IDENTITY[id];Object.assign(kit,{c1:d.j1,c2:d.j2,shorts:d.j2,pattern:d.pattern,identityApplied:true});});}
const CREST_ANIMAL = {"Persib Bandung":"tiger","Persija Jakarta":"tiger","Persik Kediri":"tiger","Persiku Kudus":"tiger","Al-Ittihad Club":"tiger","Ulsan HD FC":"tiger","Arema FC":"lion","Aston Villa":"lion","Athletic Bilbao":"lion","Olympique Lyonnais":"lion","Sporting CP":"lion","Chelsea":"lion","Persebaya Surabaya":"croc","PSM Makassar":"rooster","PSMS Medan":"rooster","Tottenham Hotspur":"rooster","Gil Vicente FC":"rooster","Madura United FC":"bull","PSIS Semarang":"bull","Semen Padang FC":"bull","Torino FC":"bull","RB Leipzig":"bull","PSS Sleman":"eagle","Crystal Palace":"eagle","SS Lazio":"eagle","Eintracht Frankfurt":"eagle","OGC Nice":"eagle","Go Ahead Eagles":"eagle","SL Benfica":"eagle","Wolverhampton Wanderers":"wolf","AS Roma":"wolf","US Lecce":"wolf","VfL Wolfsburg":"wolf","Persiba Balikpapan":"bear"};
function drawAnimal(ctx, kind, cx, cy, r, col) {
  const D = '#14172b', CR = '#fff1cc';
  ctx.lineJoin = 'round'; ctx.lineWidth = Math.max(1.2, r * .15); ctx.strokeStyle = D;
  const P = (pts, f) => { ctx.beginPath(); pts.forEach(([x, y]) => ctx.lineTo(cx + x * r, cy + y * r)); ctx.closePath(); ctx.fillStyle = f; ctx.fill(); ctx.stroke(); };
  const C = (x, y, rr, f) => { ctx.beginPath(); ctx.arc(cx + x * r, cy + y * r, rr * r, 0, 7); ctx.fillStyle = f; ctx.fill(); ctx.stroke(); };
  const E = (x, y) => { ctx.fillStyle = D; ctx.beginPath(); ctx.arc(cx + x * r, cy + y * r, r * .11, 0, 7); ctx.fill(); };
  const L = (x1, y1, x2, y2) => { ctx.beginPath(); ctx.moveTo(cx + x1 * r, cy + y1 * r); ctx.lineTo(cx + x2 * r, cy + y2 * r); ctx.stroke(); };
  if (kind === 'lion') { C(0, 0, 1.08, col); C(-.62, -.7, .24, CR); C(.62, -.7, .24, CR); C(0, .05, .68, CR); E(-.26, -.1); E(.26, -.1); P([[-.14, .12], [.14, .12], [0, .3]], D); L(0, .3, 0, .46); }
  else if (kind === 'tiger') { C(-.68, -.72, .27, col); C(.68, -.72, .27, col); C(0, .02, .88, col); C(0, .34, .42, CR); E(-.3, -.12); E(.3, -.12); P([[-.12, .2], [.12, .2], [0, .34]], D); L(0, -.8, 0, -.45); L(-.3, -.76, -.22, -.5); L(.3, -.76, .22, -.5); L(-.88, 0, -.58, .06); L(.88, 0, .58, .06); }
  else if (kind === 'eagle') { P([[-.7, 1], [-.9, .1], [0, -.55], [.9, .1], [.7, 1]], col); C(0, -.15, .62, '#ffffff'); P([[.05, -.02], [.95, .18], [.55, .5], [.05, .3]], '#ffcf33'); E(-.18, -.28); L(-.5, -.5, .02, -.36); }
  else if (kind === 'wolf') { P([[-.95, -1], [-.45, -.45], [.45, -.45], [.95, -1], [.98, .1], [.4, .95], [-.4, .95], [-.98, .1]], col); P([[-.4, .15], [.4, .15], [.28, .85], [-.28, .85]], CR); P([[-.14, .12], [.14, .12], [0, .3]], D); E(-.45, -.1); E(.45, -.1); }
  else if (kind === 'bull') { P([[-1.1, -.95], [-.7, -.35], [-.45, -.5], [-.7, -.9]], CR); P([[1.1, -.95], [.7, -.35], [.45, -.5], [.7, -.9]], CR); P([[-.7, -.5], [.7, -.5], [.8, .3], [.4, .95], [-.4, .95], [-.8, .3]], col); C(0, .55, .42, '#ffb3c1'); C(-.17, .55, .06, D); C(.17, .55, .06, D); E(-.38, -.1); E(.38, -.1); }
  else if (kind === 'rooster') { C(-.32, -.78, .24, '#e63946'); C(0, -.92, .26, '#e63946'); C(.32, -.78, .24, '#e63946'); C(0, .1, .78, col); P([[.6, 0], [1.2, .15], [.6, .38]], '#ffcf33'); C(.42, .62, .2, '#e63946'); E(.18, -.1); }
  else if (kind === 'croc') { P([[-1.05, -.15], [-.1, -.5], [1.1, -.25], [1.1, .02], [-.1, .05], [-1.05, .25]], col); P([[-1.05, .25], [-.1, .05], [1.1, .02], [1, .4], [-.1, .55], [-.9, .5]], col); P([[.2, .03], [.35, .22], [.5, .03]], '#fff'); P([[.6, .02], [.75, .2], [.9, .02]], '#fff'); C(-.5, -.45, .22, '#fff'); E(-.5, -.45); }
  else if (kind === 'bear') { C(-.7, -.72, .3, col); C(.7, -.72, .3, col); C(0, 0, .92, col); C(0, .32, .42, CR); P([[-.14, .18], [.14, .18], [0, .32]], D); E(-.34, -.18); E(.34, -.18); }
}
function drawIdentityMark(ctx,hint,cx,cy,r,col) {
 const h=String(hint).toLowerCase(),p=pts=>{ctx.beginPath();pts.forEach(([x,y])=>ctx.lineTo(cx+x*r,cy+y*r));ctx.closePath();ctx.fillStyle=col;ctx.strokeStyle='#14172b';ctx.lineWidth=Math.max(1,r*.12);ctx.fill();ctx.stroke();};
 if(h.includes('kapal')||h.includes('pinisi')){p([[-1,.35],[1,.35],[.65,.72],[-.7,.72]]);p([[-.05,.25],[-.05,-.95],[-.78,.12]]);p([[.08,.2],[.08,-.55],[.67,.15]]);return true;}
 if(h.includes('meriam')){ctx.fillStyle=col;ctx.strokeStyle='#14172b';ctx.lineWidth=Math.max(1,r*.12);ctx.fillRect(cx-r*.18,cy-r*.28,r*.92,r*.3);ctx.strokeRect(cx-r*.18,cy-r*.28,r*.92,r*.3);[-.05,.55].forEach(x=>{ctx.beginPath();ctx.arc(cx+x*r,cy+r*.28,r*.23,0,7);ctx.fill();ctx.stroke()});return true;}
 if(h.includes('bunga')||h.includes('lili')||h.includes('sakura')){for(let i=0;i<5;i++){const a=i*Math.PI*2/5;ctx.beginPath();ctx.arc(cx+Math.cos(a)*r*.43,cy+Math.sin(a)*r*.43,r*.28,0,7);ctx.fillStyle=col;ctx.fill();ctx.strokeStyle='#14172b';ctx.lineWidth=Math.max(1,r*.1);ctx.stroke()}ctx.beginPath();ctx.arc(cx,cy,r*.19,0,7);ctx.fillStyle='#ffd34d';ctx.fill();return true;}
 if(h.includes('kelelaw')||h.includes('bat')){p([[-1,-.25],[-.72,-.52],[-.3,-.16],[0,-.8],[.3,-.16],[.72,-.52],[1,-.25],[.62,.45],[0,.7],[-.62,.45]]);return true;}
 if(h.includes('tanduk rusa')){ctx.strokeStyle=col;ctx.lineWidth=Math.max(2,r*.18);ctx.lineCap='round';[-1,1].forEach(d=>{ctx.beginPath();ctx.moveTo(cx+d*r*.25,cy+r*.5);ctx.lineTo(cx+d*r*.25,cy-r*.15);ctx.lineTo(cx+d*r*.7,cy-r*.6);ctx.moveTo(cx+d*r*.45,cy-r*.38);ctx.lineTo(cx+d*r*.78,cy-r*.9);ctx.moveTo(cx+d*r*.55,cy-r*.48);ctx.lineTo(cx+d*r*.95,cy-r*.45);ctx.stroke()});return true;}
 if(h.includes('panah')){for(let i=-1;i<=1;i++){ctx.strokeStyle=col;ctx.lineWidth=Math.max(1.5,r*.14);ctx.beginPath();ctx.moveTo(cx+i*r*.55,cy+r*.62);ctx.lineTo(cx+i*r*.45,cy-r*.52);ctx.lineTo(cx+i*r*.7,cy-r*.25);ctx.moveTo(cx+i*r*.45,cy-r*.52);ctx.lineTo(cx+i*r*.2,cy-r*.25);ctx.stroke()}return true;}
 if(h.includes('menara')||h.includes('lawang sewu')||h.includes('eiffel')||h.includes('pohon')||h.includes('monas')){p([[-.8,.8],[0,-.9],[.8,.8]]);ctx.strokeStyle='#14172b';ctx.lineWidth=Math.max(1,r*.12);ctx.beginPath();ctx.moveTo(cx-r*.48,cy+r*.22);ctx.lineTo(cx+r*.48,cy+r*.22);ctx.moveTo(cx-r*.3,cy-r*.13);ctx.lineTo(cx+r*.3,cy-r*.13);ctx.moveTo(cx,cy-r*.68);ctx.lineTo(cx,cy+r*.68);ctx.stroke();return true;}
 if(h.includes('bulan sabit')){ctx.beginPath();ctx.arc(cx,cy,r*.7,.25*Math.PI,1.75*Math.PI);ctx.arc(cx+r*.32,cy,r*.57,1.6*Math.PI,.4*Math.PI,true);ctx.closePath();ctx.fillStyle=col;ctx.fill();ctx.strokeStyle='#14172b';ctx.stroke();return true;}
 if(h.includes('bintang')){ctx.beginPath();for(let i=0;i<10;i++){const a=-Math.PI/2+i*Math.PI/5,q=i%2?r*.42:r*.85;ctx.lineTo(cx+Math.cos(a)*q,cy+Math.sin(a)*q)}ctx.closePath();ctx.fillStyle=col;ctx.fill();ctx.strokeStyle='#14172b';ctx.stroke();return true;}
 if(h.includes('bola')){ctx.beginPath();ctx.arc(cx,cy,r*.72,0,7);ctx.fillStyle=col;ctx.fill();ctx.strokeStyle='#14172b';ctx.lineWidth=Math.max(1,r*.12);ctx.stroke();ctx.beginPath();ctx.arc(cx,cy,r*.28,0,7);ctx.stroke();return true;}
 if(h.includes('kuda')){p([[-.45,.8],[-.28,.05],[-.55,-.52],[-.22,-.92],[.18,-.78],[.52,-.92],[.38,-.38],[.78,-.12],[.6,.22],[.28,.28],[.18,.82]]);return true;}
 if(h.includes('mahkota')||h.includes('crown')){p([[-.9,.65],[-.9,-.42],[-.42,.05],[0,-.9],[.42,.05],[.9,-.42],[.9,.65]]);return true;}
 const lm=h.match(/huruf\s+([a-z]+)/i);if(lm){ctx.font='900 '+(r*1.55)+'px Arial Black,sans-serif';ctx.textAlign='center';ctx.textBaseline='middle';ctx.lineWidth=Math.max(1,r*.1);ctx.strokeStyle='#14172b';ctx.strokeText(lm[1].slice(0,3).toUpperCase(),cx,cy);ctx.fillStyle=col;ctx.fillText(lm[1].slice(0,3).toUpperCase(),cx,cy);return true;}return false;
}
function crestStyleFor(name) {
  const identity = clubIdentityFor(name), raw = (typeof LKEY === 'function' ? LKEY(name) : name), key = CREST_DB[raw] ? raw : (CREST_ALIAS[raw] || Object.keys(CREST_DB).find(k => nrmName(k) === nrmName(raw)) || raw), code = CREST_DB[key]; if (!identity && !code) return null;
  const h = hashStr(identity || key), d = identity ? CLUB_IDENTITY[identity] : null;
  const signature = CREST_MOTIF[key], animals = ['tiger','lion','croc','rooster','bull','eagle','wolf','bear'];
  return { hint: d ? d.logoHint : '', c1: d ? d.c1 : CREST_PAL[code[0]], c2: d ? d.c2 : CREST_PAL[code[1]], shape: d ? d.shape : (CREST_SHAPE[key] || ['shield','circle','hex','shield','diamond'][h % 5]), motif: CREST_MOTIFS.includes(signature) ? signature : CREST_MOTIFS[(h >> 3) % CREST_MOTIFS.length], band: (h >> 7) % 2, animal: (d && d.animal) || CREST_ANIMAL[key] || (animals.includes(signature) ? signature : null) };
}
function drawCartoonCrest(ctx, cx, cy, s, st, short) {
  const lum = c => { const n = parseInt(c.slice(1), 16); return ((n >> 16) * .3 + ((n >> 8) & 255) * .59 + (n & 255) * .11); };
  const mc = lum(st.c1) > 150 ? st.c2 : (lum(st.c2) > 200 && lum(st.c1) < 100 ? '#ffffff' : '#ffd93b');
  ctx.save();
  crestPath(ctx, cx, cy, s, st.shape); ctx.fillStyle = st.c1; ctx.fill();
  ctx.save(); ctx.clip();
  ctx.fillStyle = st.c2; ctx.globalAlpha = .92;
  if (st.band) ctx.fillRect(cx - s, cy + s * .12, s * 2, s); else ctx.fillRect(cx, cy - s, s, s * 2);
  ctx.globalAlpha = .28; ctx.fillStyle = '#fff'; ctx.beginPath(); ctx.ellipse(cx - s * .16, cy - s * .36, s * .3, s * .1, -.35, 0, 7); ctx.fill();
  ctx.restore();
  ctx.lineJoin = 'round'; ctx.strokeStyle = '#14172b'; ctx.fillStyle = mc; ctx.lineWidth = Math.max(1.5, s * .045);
  const r = s * .22, y0 = cy - s * .06;
  if (st.animal) { ctx.beginPath(); ctx.arc(cx, y0, r * 1.25, 0, 7); ctx.fillStyle = '#fff6dc'; ctx.fill(); ctx.stroke(); drawAnimal(ctx, st.animal, cx, y0, r * .98, lum(st.c1) < 190 ? st.c1 : st.c2); ctx.fillStyle = '#ffffff'; ctx.strokeStyle = '#14172b'; ctx.lineWidth = Math.max(2, s * .08); ctx.font = `900 ${s * .24}px Lilita One,Arial Black,sans-serif`; ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.strokeText(short || 'FC', cx, cy + s * .36); ctx.fillText(short || 'FC', cx, cy + s * .36); crestPath(ctx, cx, cy, s, st.shape); ctx.lineWidth = Math.max(2.2, s * .075); ctx.strokeStyle = '#14172b'; ctx.stroke(); ctx.restore(); return; }
  ctx.beginPath();
  if (st.hint && drawIdentityMark(ctx, st.hint, cx, y0, r, mc)) { ctx.fillStyle='#fff'; ctx.strokeStyle='#14172b'; ctx.lineWidth=Math.max(2,s*.08); ctx.font='900 '+(s*.24)+'px Lilita One,Arial Black,sans-serif'; ctx.textAlign='center'; ctx.textBaseline='middle'; ctx.strokeText(short||'FC',cx,cy+s*.36); ctx.fillText(short||'FC',cx,cy+s*.36); crestPath(ctx,cx,cy,s,st.shape); ctx.lineWidth=Math.max(2.2,s*.075); ctx.strokeStyle='#14172b'; ctx.stroke(); ctx.restore(); return; }
  if (st.motif === 'star') { for (let i = 0; i < 10; i++) { const a = -Math.PI / 2 + i * Math.PI / 5, rr = i % 2 ? r * .45 : r; ctx.lineTo(cx + Math.cos(a) * rr, y0 + Math.sin(a) * rr); } }
  else if (st.motif === 'stripes') { ctx.rect(cx - r * .95, y0 - r, r * .6, r * 2); ctx.rect(cx + r * .35, y0 - r, r * .6, r * 2); }
  else if (st.motif === 'chevron') { [[-1,-.7],[0,.1],[1,-.7],[1,.2],[0,1],[-1,.2]].forEach(([x,y]) => ctx.lineTo(cx + x * r, y0 + y * r)); }
  else if (st.motif === 'ball') { ctx.arc(cx, y0, r * .9, 0, 7); }
  else if (st.motif === 'crown') { [[-1,.8],[-1.05,-.6],[-.45,.05],[0,-.9],[.45,.05],[1.05,-.6],[1,.8]].forEach(([x,y]) => ctx.lineTo(cx + x * r, y0 + y * r)); }
  else { [[.2,-1],[-.6,.15],[-.05,.15],[-.25,1],[.65,-.25],[.1,-.25]].forEach(([x,y]) => ctx.lineTo(cx + x * r, y0 + y * r)); }
  ctx.closePath(); ctx.fill(); ctx.stroke();
  if (st.motif === 'ball') { ctx.fillStyle = '#14172b'; ctx.beginPath(); for (let i = 0; i < 5; i++) { const a = -Math.PI / 2 + i * Math.PI * 2 / 5; ctx.lineTo(cx + Math.cos(a) * r * .42, y0 + Math.sin(a) * r * .42); } ctx.closePath(); ctx.fill(); }
  ctx.fillStyle = '#ffffff'; ctx.strokeStyle = '#14172b'; ctx.lineWidth = Math.max(2, s * .08);
  ctx.font = `900 ${s * .24}px Lilita One,Arial Black,sans-serif`; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
  ctx.strokeText(short || 'FC', cx, cy + s * .36); ctx.fillText(short || 'FC', cx, cy + s * .36);
  crestPath(ctx, cx, cy, s, st.shape); ctx.lineWidth = Math.max(2.2, s * .075); ctx.strokeStyle = '#14172b'; ctx.stroke();
  ctx.restore();
}
function drawPersijaStyleCrest(ctx, cx, cy, s) {
  const dark = '#17233d', red = '#ed2638', white = '#fff7e7', gold = '#ffd45b';
  ctx.save();
  ctx.beginPath(); ctx.arc(cx, cy, s * .5, 0, Math.PI * 2); ctx.fillStyle = dark; ctx.fill();
  ctx.beginPath(); ctx.arc(cx, cy, s * .455, 0, Math.PI * 2); ctx.fillStyle = white; ctx.fill();
  ctx.beginPath(); ctx.arc(cx, cy, s * .405, 0, Math.PI * 2); ctx.fillStyle = red; ctx.fill(); ctx.save(); ctx.clip();
  ctx.fillStyle = white;
  [-.04,.13,.30].forEach(y => { ctx.beginPath(); ctx.roundRect(cx - s * .42, cy + s * y, s * .84, s * .045, s * .02); ctx.fill(); });
  const star = (x, y, r) => { ctx.beginPath(); for (let i = 0; i < 10; i++) { const a = -Math.PI / 2 + i * Math.PI / 5, q = i % 2 ? r * .43 : r; ctx.lineTo(x + Math.cos(a) * q, y + Math.sin(a) * q); } ctx.closePath(); ctx.fillStyle = gold; ctx.fill(); ctx.lineWidth = Math.max(1, s * .018); ctx.strokeStyle = dark; ctx.stroke(); };
  star(cx, cy - s * .335, s * .075);
  ctx.beginPath();
  ctx.moveTo(cx, cy - s * .25); ctx.lineTo(cx - s * .035, cy - s * .17); ctx.lineTo(cx - s * .075, cy + s * .19);
  ctx.lineTo(cx - s * .145, cy + s * .255); ctx.lineTo(cx + s * .145, cy + s * .255); ctx.lineTo(cx + s * .075, cy + s * .19);
  ctx.lineTo(cx + s * .035, cy - s * .17); ctx.closePath(); ctx.fillStyle = white; ctx.fill(); ctx.lineWidth = Math.max(1.5, s * .025); ctx.strokeStyle = dark; ctx.stroke();
  ctx.beginPath(); ctx.moveTo(cx, cy - s * .23); ctx.lineTo(cx, cy + s * .20); ctx.strokeStyle = '#d8a932'; ctx.lineWidth = Math.max(1, s * .018); ctx.stroke();
  ctx.fillStyle = gold; ctx.fillRect(cx - s * .13, cy + s * .23, s * .26, s * .035);
  ctx.beginPath(); ctx.ellipse(cx, cy - s * .25, s * .025, s * .045, 0, 0, Math.PI * 2); ctx.fillStyle = gold; ctx.fill();
  ctx.restore();
  ctx.beginPath(); ctx.arc(cx, cy, s * .455, 0, Math.PI * 2); ctx.lineWidth = Math.max(1.5, s * .035); ctx.strokeStyle = dark; ctx.stroke();
  ctx.restore();
}
function drawCrest(ctx, cx, cy, s, k, short, redraw, cname) {
  if (cname && !k.logo && !k.cx) { const st = crestStyleFor(cname); if (st) { drawCartoonCrest(ctx, cx, cy, s, st, short); return; } }
  ctx.save(); crestPath(ctx, cx, cy, s, k.crest); ctx.fillStyle = k.cc1; ctx.fill();
  const img = k.logo ? getLogo(k.logo, redraw) : null;
  if (img) { ctx.save(); ctx.clip(); ctx.drawImage(img, cx - s * .5, cy - s * .5, s, s); ctx.restore(); }
  else if (k.icon && k.icon !== 'none') { iconPath(ctx, cx, cy, s * .27, k.icon); ctx.fillStyle = k.cc2; ctx.fill('evenodd'); }
  else { ctx.fillStyle = k.cc2; ctx.font = `900 ${s * .34}px Lilita One,Arial Black,sans-serif`; ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillText(short || 'FC', cx, cy + s * .03); }
  crestPath(ctx, cx, cy, s, k.crest); ctx.lineWidth = Math.max(2, s * .07); ctx.strokeStyle = k.cc2; ctx.stroke(); ctx.restore();
}
function drawJersey(cv, club, redraw) {
  const k = club.kit, ctx = cv.getContext('2d'), W_ = cv.width, H = cv.height; ctx.clearRect(0, 0, W_, H); ctx.save(); ctx.scale(W_ / 200, H / 230);
  const body = () => { ctx.beginPath(); ctx.moveTo(60, 18); ctx.lineTo(88, 26); ctx.quadraticCurveTo(100, 42, 112, 26); ctx.lineTo(140, 18); ctx.lineTo(192, 50); ctx.lineTo(170, 90); ctx.lineTo(148, 78); ctx.lineTo(148, 160); ctx.lineTo(52, 160); ctx.lineTo(52, 78); ctx.lineTo(30, 90); ctx.lineTo(8, 50); ctx.closePath(); };
  ctx.save(); body(); ctx.clip(); drawPattern(ctx, 200, 170, k); ctx.restore();
  body(); ctx.lineWidth = 5; ctx.strokeStyle = '#14172b'; ctx.lineJoin = 'round'; ctx.stroke();
  ctx.fillStyle = k.shorts; ctx.strokeStyle = '#14172b'; ctx.lineWidth = 5; ctx.beginPath(); ctx.rect(56, 164, 88, 46); ctx.fill(); ctx.stroke();
  drawCrest(ctx, 122, 58, 34, k, club.short, redraw, club.name); ctx.restore();
}
function drawAvatar(cv, p) {
  const ctx = cv.getContext('2d'), w = cv.width, h = cv.height;
  ctx.clearRect(0, 0, w, h);
  const club = W.clubs[p.club] || userClub();
  const kit = p.pos === 'GK' ? { c1: '#31d0aa', c2: '#14172b', pattern: 'hoops' } : club.kit;
  ctx.save(); ctx.scale(w / 100, h / 100);
  // Jersey shoulders
  ctx.beginPath(); ctx.moveTo(16, 100); ctx.quadraticCurveTo(20, 66, 50, 66); ctx.quadraticCurveTo(80, 66, 84, 100); ctx.closePath();
  ctx.save(); ctx.clip(); drawPattern(ctx, 100, 100, kit); ctx.restore();
  ctx.lineWidth = 3; ctx.strokeStyle = '#0f172a'; ctx.stroke();
  // Neck & Head
  ctx.fillStyle = p.skin; ctx.fillRect(43, 54, 14, 15);
  ctx.beginPath(); ctx.arc(50, 38, 22, 0, Math.PI * 2); ctx.fill(); ctx.stroke();
  // Hair
  ctx.fillStyle = p.hair;
  ctx.beginPath(); ctx.arc(50, 33, 22, Math.PI * 1.05, Math.PI * 1.95); ctx.quadraticCurveTo(66, 22, 50, 21); ctx.quadraticCurveTo(34, 22, 28, 33); ctx.fill();
  // Cartoon Eyes & Smile
  ctx.fillStyle = '#0f172a';
  ctx.beginPath(); ctx.arc(42, 39, 2.5, 0, 7); ctx.arc(58, 39, 2.5, 0, 7); ctx.fill();
  ctx.beginPath(); ctx.arc(50, 45, 5, 0.15 * Math.PI, 0.85 * Math.PI); ctx.lineWidth = 2.2; ctx.stroke();
  ctx.restore();
}
function kitTextureCanvas(k) { const c = document.createElement('canvas'); c.width = c.height = 128; drawPattern(c.getContext('2d'), 128, 128, k); return c; }

/* ===== Pertandingan 3D Kartun ===== */
const FIELD = { L: 110, Wd: 70 };
class Match3D {
  constructor(el, sim) {
    this.el = el; this.sim = sim; this.swapEnds = false; this.restartAnim = null; this.k = 1; this.q = []; this.cur = null; this.celeb = null; this.shake = 0; this.time = 0; this.dead = false;
    const w = el.clientWidth || 400, h = el.clientHeight || 360;
    this.r = new THREE.WebGLRenderer({ antialias: true }); this.r.setPixelRatio(Math.min(devicePixelRatio || 1, 2)); this.r.setSize(w, h); el.appendChild(this.r.domElement);
    this.sc = new THREE.Scene(); this.sc.background = new THREE.Color('#8fd3ff'); this.sc.fog = new THREE.Fog('#8fd3ff', 230, 560);
    this.cam = new THREE.PerspectiveCamera(45, w / h, .5, 900); this.cam.position.set(0, 46, 66);
    const gm = new THREE.DataTexture(new Uint8Array([90, 175, 255]), 3, 1, THREE.LuminanceFormat); gm.minFilter = gm.magFilter = THREE.NearestFilter; gm.needsUpdate = true; this.gm = gm;
    this.olm = new THREE.MeshBasicMaterial({ color: 0x14172b, side: THREE.BackSide });
    this.sc.add(new THREE.HemisphereLight(0xffffff, 0x6aa84f, .95)); const dl = new THREE.DirectionalLight(0xffffff, .65); dl.position.set(-30, 60, 40); this.sc.add(dl);
    this.hook = () => {}; this.buildStadium(); this.buildBall(); this.teams = [0, 1].map(i => this.buildTeam(i)); this.buildRef();
    this.tag = new THREE.Sprite(new THREE.SpriteMaterial({ transparent: true, depthTest: false })); this.tag.scale.set(11, 2.9, 1); this.tag.renderOrder = 9; this.tag.visible = false; this.sc.add(this.tag);
    this.ro = new ResizeObserver(() => { const w = el.clientWidth, h = el.clientHeight; if (!w || !h) return; this.r.setSize(w, h); this.cam.aspect = w / h; this.cam.updateProjectionMatrix(); }); this.ro.observe(el);
    this.last = performance.now(); this.loop = this.loop.bind(this); requestAnimationFrame(this.loop); this.resetKick(0);
  }
  mat(c, map) { return new THREE.MeshToonMaterial({ color: c, map: map || null, gradientMap: this.gm }); }
  ol(m, s = 1.08) { const o = new THREE.Mesh(m.geometry, this.olm); o.scale.setScalar(s); m.add(o); return m; }
  buildStadium() {
    const L = FIELD.L, Wd = FIELD.Wd, c = document.createElement('canvas'); c.width = 1100; c.height = 700; const x = c.getContext('2d');
    for (let i = 0; i < 11; i++) { x.fillStyle = i % 2 ? '#58c552' : '#4eb84a'; x.fillRect(i * 100, 0, 100, 700); }
    x.strokeStyle = '#fff'; x.lineWidth = 7; x.strokeRect(5, 5, 1090, 690); x.beginPath(); x.moveTo(550, 5); x.lineTo(550, 695); x.stroke();
    x.beginPath(); x.arc(550, 350, 91, 0, 7); x.stroke();
    x.strokeRect(5,205,165,290);x.strokeRect(930,205,165,290);x.strokeRect(5,270,58,160);x.strokeRect(1037,270,58,160);
    x.fillStyle='#fff';x.beginPath();x.arc(112,350,5,0,Math.PI*2);x.fill();x.beginPath();x.arc(988,350,5,0,Math.PI*2);x.fill();
    x.beginPath();x.arc(112,350,91,-.92,.92);x.stroke();x.beginPath();x.arc(988,350,91,Math.PI-.92,Math.PI+.92);x.stroke();
    [[5,12],[1095,12],[5,688],[1095,688]].forEach(([cx,cy])=>{x.beginPath();x.arc(cx,cy,22,0,Math.PI/2);x.stroke()});
    const t = new THREE.CanvasTexture(c);
    const pitch = new THREE.Mesh(new THREE.PlaneGeometry(L, Wd), new THREE.MeshBasicMaterial({ map: t })); pitch.rotation.x = -Math.PI / 2; this.sc.add(pitch);
    const ground = new THREE.Mesh(new THREE.PlaneGeometry(800, 640), this.mat('#3f9d45')); ground.rotation.x = -Math.PI / 2; ground.position.y = -.05; this.sc.add(ground);
    [-1, 1].forEach(s => {
      const g = new THREE.Group(); const pm = this.mat('#ffffff');
      [[-4.2], [4.2]].forEach(([z]) => { const p = new THREE.Mesh(new THREE.CylinderGeometry(.22, .22, 3, 8), pm); p.position.set(0, 1.5, z); g.add(this.ol(p, 1.25)); });
      const bar = new THREE.Mesh(new THREE.CylinderGeometry(.22, .22, 8.6, 8), pm); bar.rotation.x = Math.PI / 2; bar.position.y = 3; g.add(this.ol(bar, 1.25));
      g.position.x = s * (L / 2); this.sc.add(g);
      const lines=[];for(let yy=0;yy<=3;yy+=.5){lines.push(new THREE.Vector3(0,yy,-4.2),new THREE.Vector3(s*4,yy,-4.2),new THREE.Vector3(s*4,yy,-4.2),new THREE.Vector3(s*4,yy,4.2));}for(let zz=-4.2;zz<=4.21;zz+=.7){lines.push(new THREE.Vector3(0,0,zz),new THREE.Vector3(s*4,0,zz),new THREE.Vector3(s*4,0,zz),new THREE.Vector3(s*4,3,zz),new THREE.Vector3(s*4,3,zz),new THREE.Vector3(0,3,zz));}const ng=new THREE.BufferGeometry().setFromPoints(lines),net=new THREE.LineSegments(ng,new THREE.LineBasicMaterial({color:0xffffff,transparent:true,opacity:.72}));net.position.x=s*(L/2);this.sc.add(net);
    });
    this.buildStands();
  }
  buildStands() {
    const L = FIELD.L, Wd = FIELD.Wd, sp = [], hk = W.clubs[this.sim.ids[0]].kit, ak = W.clubs[this.sim.ids[1]].kit, steps = [this.mat('#a9b2d6'), this.mat('#97a1c9')];
    const R = this.R = { ROWS: 11, RH: 2.0, SD: 2.6 }, ROWS = R.ROWS, SPC = 2.6;
    this.sb = { x: L / 2 + 11 + ROWS * R.SD, z: Wd / 2 + 8 + ROWS * R.SD, H: 1.6 + (ROWS - 1) * R.RH };
    const sides = [{ n: [0, 1], t: [1, 0], d0: Wd / 2 + 8, len: L + 22 }, { n: [0, -1], t: [1, 0], d0: Wd / 2 + 8, len: L + 22 }, { n: [1, 0], t: [0, 1], d0: L / 2 + 11, len: Wd + 16 }, { n: [-1, 0], t: [0, 1], d0: L / 2 + 11, len: Wd + 16 }];
    sides.forEach(sd => {
      for (let row = 0; row < ROWS; row++) {
        const top = 1.6 + row * R.RH, d = sd.d0 + row * R.SD, len = sd.len + 2 * row * R.SD, horiz = sd.n[1] !== 0;
        const st = new THREE.Mesh(new THREE.BoxGeometry(horiz ? len : R.SD, top, horiz ? R.SD : len), steps[row % 2]);
        st.position.set(sd.n[0] * d, top / 2, sd.n[1] * d); this.sc.add(st);
        const cnt = Math.floor(len / SPC);
        for (let k = 0; k < cnt; k++) {
          const u = k * SPC - len / 2 + SPC / 2, x = sd.n[0] * d + sd.t[0] * u, z = sd.n[1] * d + sd.t[1] * u, home = (sd.t[0] ? x : z) < 0;
          sp.push({ x, z, y: top, ph: Math.random() * 6.28, sp: 2 + Math.random() * 3, home, sk: SKINS[Math.floor(Math.random() * 5)], ry: Math.atan2(-sd.n[0], -sd.n[1]), row, hu: Math.min(1, Math.max(0, (u + len / 2) / len * 2)) });
        }
      }
    });
    const N = sp.length, bg = new THREE.BoxGeometry(1, 1.3, .8), hg = new THREE.SphereGeometry(.42, 8, 6), lm = new THREE.MeshLambertMaterial({ color: 0xffffff });
    this.cb = new THREE.InstancedMesh(bg, lm, N); this.ch = new THREE.InstancedMesh(hg, lm, N); this.crowd = sp;
    const c = new THREE.Color(), pal = ['#ff6b81', '#ffd23f', '#4d96ff', '#ffffff', '#42d37a', '#c77dff'];
    sp.forEach((s, i) => { const hc = new THREE.Color(hk.c1), ac = new THREE.Color(ak.c1); c.copy(Math.random() < .84 ? (s.home ? hc : ac) : new THREE.Color(pal[i % pal.length])); this.cb.setColorAt(i, c); s.bc = c.clone(); this.ch.setColorAt(i, new THREE.Color(s.sk)); });
    this.sc.add(this.cb); this.sc.add(this.ch); this.excite = 0; this.dm = new THREE.Object3D();
    this.kc = [new THREE.Color(hk.c1), new THREE.Color(hk.c2 || '#ffffff')]; this.goalK = 0; this.hg = 0; this.tifoK = 14; this.buildBanner(); this.mosaic = this.makeMosaic(); this.buildBoards(); this.buildAdBoards();
  }
  koreo() { this.tifoK = 12; }
  makeMosaic() {
    const hc = W.clubs[this.sim.ids[0]], kit = hc.kit, MC = 30, ROWS = this.R.ROWS, S = 12, big = document.createElement('canvas'); big.width = MC * S; big.height = ROWS * S; const x = big.getContext('2d');
    x.fillStyle = kit.c1; x.fillRect(0, 0, big.width, big.height); x.fillStyle = kit.c2 || '#fff'; for (let i = 0; i < MC; i += 4) x.fillRect(i * S, 0, 2 * S, big.height);
    drawCrest(x, big.width / 2, big.height / 2, big.height * .96, kit, hc.short, null, hc.name);
    const sm = document.createElement('canvas'); sm.width = MC; sm.height = ROWS; const y = sm.getContext('2d'); y.imageSmoothingEnabled = true; y.drawImage(big, 0, 0, MC, ROWS);
    const d = y.getImageData(0, 0, MC, ROWS).data, cols = [];
    for (let i = 0; i < MC * ROWS; i++) cols.push(new THREE.Color(`rgb(${d[i * 4]},${d[i * 4 + 1]},${d[i * 4 + 2]})`));
    return { MC, ROWS, cols };
  }
  buildBoards() {
    const cv = document.createElement('canvas'); cv.width = 1024; cv.height = 360; this.bd = { cv, ctx: cv.getContext('2d'), tex: new THREE.CanvasTexture(cv), key: '' };
    const mk = (w, h) => new THREE.Mesh(new THREE.PlaneGeometry(w, h), new THREE.MeshBasicMaterial({ map: this.bd.tex, side: THREE.DoubleSide })), sb = this.sb;
    const a = mk(62, 21.8); a.position.set(0, sb.H + 13, -(sb.z + 1.5)); this.sc.add(a);
    const b = mk(46, 16.2); b.position.set(sb.x + 1.5, sb.H + 11, 0); b.rotation.y = -Math.PI / 2; this.sc.add(b);
    this.boardStep();
  }
  buildAdBoards() {
    const c = document.createElement('canvas'); c.width = 1200; c.height = 120; const x = c.getContext('2d'), w = c.width, h = c.height;
    const bg = x.createLinearGradient(0, 0, 0, h); bg.addColorStop(0, '#132344'); bg.addColorStop(1, '#081226'); x.fillStyle = bg; x.fillRect(0, 0, w, h);
    const panels = [
      { x: 0, w: 400, accent: '#38e58c', title: 'KARTUN FOOTBALL', sub: 'JALANI PERTANDINGANMU' },
      { x: 400, w: 400, accent: '#f5c542', title: 'MAIN BERSAMA', sub: 'SATU LAPANGAN • SATU SEMANGAT' },
      { x: 800, w: 400, accent: '#4cc9f0', title: 'MIMPIKAN KEMENANGAN', sub: 'KICK OFF • PLAY FAIR' }
    ];
    panels.forEach(p => {
      x.fillStyle = p.accent; x.fillRect(p.x, 0, 8, h); x.fillRect(p.x + 18, 16, 4, h - 32);
      x.textAlign = 'left'; x.textBaseline = 'middle'; x.fillStyle = p.accent; x.font = '900 32px Arial Black,Arial,sans-serif'; x.fillText(p.title, p.x + 42, 46, p.w - 55);
      x.fillStyle = '#e8efff'; x.font = '700 17px Arial,sans-serif'; x.fillText(p.sub, p.x + 42, 82, p.w - 55);
      x.strokeStyle = 'rgba(255,255,255,.22)'; x.lineWidth = 2; x.strokeRect(p.x + 12, 8, p.w - 16, h - 16);
    });
    const tex = new THREE.CanvasTexture(c); tex.encoding = THREE.sRGBEncoding;
    const material = new THREE.MeshBasicMaterial({ map: tex, side: THREE.DoubleSide });
    const L = FIELD.L, Wd = FIELD.Wd, bh = 2.4, z = Wd / 2 + 1.15, xx = L / 2 + 1.15;
    const sides = new THREE.Mesh(new THREE.PlaneGeometry(L, bh), material); sides.position.set(0, bh / 2, z); this.sc.add(sides);
    const farSide = new THREE.Mesh(new THREE.PlaneGeometry(L, bh), material); farSide.position.set(0, bh / 2, -z); this.sc.add(farSide);
    const ends = new THREE.Mesh(new THREE.PlaneGeometry(Wd, bh), material); ends.position.set(xx, bh / 2, 0); ends.rotation.y = Math.PI / 2; this.sc.add(ends);
    const farEnd = new THREE.Mesh(new THREE.PlaneGeometry(Wd, bh), material); farEnd.position.set(-xx, bh / 2, 0); farEnd.rotation.y = Math.PI / 2; this.sc.add(farEnd);
  }
  boardStep() {
    const sim = this.sim, ht = typeof MT !== 'undefined' && MT && MT.ht, gl = sim.ev.filter(e => e.type === 'goal'), last = gl[gl.length - 1];
    const st = sim.min >= 90 ? 'FT' : ht ? 'HT' : sim.min + "'", key = sim.sc[0] + '-' + sim.sc[1] + '|' + st + '|' + gl.length;
    if (key === this.bd.key) return; this.bd.key = key;
    const x = this.bd.ctx, w = 1024, h = 360, hc = W.clubs[sim.ids[0]], ac = W.clubs[sim.ids[1]], F = 'Lilita One,Arial Black,sans-serif';
    const g = x.createLinearGradient(0, 0, 0, h); g.addColorStop(0, '#0b1330'); g.addColorStop(1, '#16224a'); x.fillStyle = g; x.fillRect(0, 0, w, h);
    x.strokeStyle = '#f5c542'; x.lineWidth = 10; x.strokeRect(5, 5, w - 10, h - 10);
    x.textAlign = 'center'; x.textBaseline = 'middle'; x.fillStyle = '#9fb0e8'; x.font = '800 30px Arial,sans-serif'; x.fillText(String(LG(hc.league).name).toUpperCase(), w / 2, 38);
    drawCrest(x, 130, 160, 170, hc.kit, hc.short, null, hc.name); drawCrest(x, w - 130, 160, 170, ac.kit, ac.short, null, ac.name);
    x.fillStyle = '#fff'; x.font = `900 60px ${F}`; x.fillText(String(hc.short), 130, 275); x.fillText(String(ac.short), w - 130, 275);
    x.font = `900 130px ${F}`; x.fillText(sim.sc[0] + ' - ' + sim.sc[1], w / 2, 150);
    x.fillStyle = sim.min >= 90 ? '#8a94a6' : ht ? '#f5c542' : '#e63946'; x.beginPath(); x.roundRect ? x.roundRect(w / 2 - 80, 222, 160, 58, 16) : x.rect(w / 2 - 80, 222, 160, 58); x.fill();
    x.fillStyle = ht ? '#141105' : '#fff'; x.font = `900 40px ${F}`; x.fillText(st, w / 2, 252);
    x.fillStyle = '#cfe0ff'; x.font = '700 28px Arial,sans-serif'; x.fillText(last ? `${last.min}' ${String(last.text).slice(0, 44)}` : 'Belum ada gol', w / 2, 322);
    this.bd.tex.needsUpdate = true;
  }
  buildBanner() {
    const hc = W.clubs[this.sim.ids[0]], c = document.createElement('canvas'); c.width = 512; c.height = 128; const x = c.getContext('2d');
    x.fillStyle = hc.kit.c1; x.fillRect(0, 0, 512, 128); x.fillStyle = hc.kit.c2 || '#fff'; for (let i = 1; i < 8; i += 2) x.fillRect(i * 64, 0, 64, 128);
    x.fillStyle = 'rgba(20,23,43,.6)'; x.fillRect(0, 30, 512, 68); x.fillStyle = '#fff'; x.font = '900 40px Lilita One,Arial Black,sans-serif'; x.textAlign = 'center'; x.textBaseline = 'middle'; x.fillText(String(hc.name).toUpperCase().slice(0, 22), 256, 66);
    drawCrest(x, 52, 64, 92, hc.kit, hc.short, null, hc.name); drawCrest(x, 460, 64, 92, hc.kit, hc.short, null, hc.name);
    const p = new THREE.Mesh(new THREE.PlaneGeometry(52, 13), new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(c), side: THREE.DoubleSide }));
    p.position.set(-(this.sb.x + 1.5), this.sb.H + 9, 0); p.rotation.y = Math.PI / 2; this.sc.add(p); this.banner = p;
  }
  updateCrowd(dt) {
    if (!this.cb) return; this.excite = Math.max(0, this.excite - dt * .35); const a = .06 + this.excite * .95, t = this.time, d = this.dm, kc = this.kc, M = this.mosaic; let cd = false;
    if (this.sim.sc[0] > this.hg) this.goalK = 5; this.hg = this.sim.sc[0]; this.goalK = Math.max(0, this.goalK - dt); this.tifoK = Math.max(0, this.tifoK - dt);
    const mode = this.goalK > 0 ? 'goal' : this.tifoK > 0 ? 'tifo' : ((t % 36) < 10 && t > 14 ? 'wave' : null);
    if (this.banner) this.banner.position.y = this.sb.H + 9 + Math.sin(t * 2) * .25;
    for (let i = 0; i < this.crowd.length; i++) {
      const s = this.crowd[i]; let lift = 0;
      if (s.home) {
        let col = s.bc;
        if (mode === 'tifo') col = M.cols[(M.ROWS - 1 - s.row) * M.MC + Math.min(M.MC - 1, Math.floor(s.hu * M.MC))];
        else if (mode === 'wave') { const w = Math.sin((s.x + s.z) * .07 - t * 3); if (w > .4) { col = kc[1]; lift = (w - .4) * 3.8; } }
        else if (mode === 'goal') { col = kc[Math.floor(t * 4 + (s.x + s.z) * .05) & 1]; lift = 1.8; }
        if (s.cur !== col) { this.cb.setColorAt(i, col); s.cur = col; cd = true; }
      }
      const j = Math.max(0, Math.sin(t * s.sp * (1 + this.excite) + s.ph)), y = s.y + .65 + j * a + lift;
      d.position.set(s.x, y, s.z); d.rotation.set(0, s.ry, 0); d.scale.set(1, 1, 1); d.updateMatrix(); this.cb.setMatrixAt(i, d.matrix);
      d.position.y = y + 1.12; d.updateMatrix(); this.ch.setMatrixAt(i, d.matrix);
    }
    this.cb.instanceMatrix.needsUpdate = true; this.ch.instanceMatrix.needsUpdate = true; if (cd && this.cb.instanceColor) this.cb.instanceColor.needsUpdate = true;
  }
  buildRef() {
    const tex = new THREE.CanvasTexture(kitTextureCanvas({ c1: '#ffe14d', c2: '#14172b', pattern: 'hoops' })), m = this.makePlayer({ skin: '#e3b48a', hair: '#1a1209' }, { c1: '#14172b', shorts: '#14172b' }, tex, false);
    this.sc.add(m); this.ref = { m, pos: new THREE.Vector3(6, 0, 8) }; m.position.set(6, 0, 8);
  }
  tagTex(o) {
    this.tags = this.tags || {}; if (this.tags[o.p.id]) return this.tags[o.p.id];
    const c = document.createElement('canvas'); c.width = 320; c.height = 84; const x = c.getContext('2d');
    x.fillStyle = 'rgba(14,21,48,.88)'; x.strokeStyle = '#f5c542'; x.lineWidth = 5; x.fillRect(4, 8, 312, 60); x.strokeRect(4, 8, 312, 60);
    x.fillStyle = '#f5c542'; x.font = '900 30px Arial Black,sans-serif'; x.fillText(o.p.num, 22, 48);
    x.fillStyle = '#fff'; x.font = '800 26px Arial,sans-serif'; x.fillText(o.p.name.slice(0, 14), 72, 48);
    return this.tags[o.p.id] = new THREE.CanvasTexture(c);
  }
  buildBall() {
    this.ball = new THREE.Mesh(new THREE.SphereGeometry(.75, 16, 12), this.mat('#fff')); this.ol(this.ball, 1.12); this.sc.add(this.ball);
    this.ball.position.set(0, .75, 0);
  }
  buildTeam(si) {
    const club = W.clubs[this.sim.ids[si]], kit = { ...((this.sim.kitOv && this.sim.kitOv[si]) || club.kit) };
    const tex = new THREE.CanvasTexture(kitTextureCanvas(kit)), gkKit = { ...kit, c1: si ? '#31d0aa' : '#ffd23f', c2: '#14172b', pattern: 'hoops' }, gtex = new THREE.CanvasTexture(kitTextureCanvas(gkKit));
    (this.kits = this.kits || [])[si] = { kit, tex, gkKit, gtex };
    return this.sim.lu[si].slots.map(s => {
      const p = W.players[s.pid], m = this.makePlayer(p, s.pos === 'GK' ? gkKit : kit, s.pos === 'GK' ? gtex : tex, s.pos === 'GK');
      const o = { m, slot: s, p, side: si, pos: new THREE.Vector3(), gk: s.pos === 'GK', ov: null };
      if (p.id === this.sim.captain) { const band = new THREE.Mesh(new THREE.TorusGeometry(.205,.055,6,12), this.mat('#f5c542')); band.position.set(-.73,1.98,0); band.rotation.x=Math.PI/2; m.add(band); m.userData.captainBand=band; }
      this.sc.add(m); return o;
    });
  }
  makePlayer(p, kit, tex, gk) {
    const g = new THREE.Group(), sk = this.mat(p.skin), sl = this.mat(kit.c1 || '#fff'), sock = this.mat(gk ? (kit.c1 || '#fc0') : (kit.cc1 || kit.c1 || '#fff')), shoe = this.mat('#f4f5f7');
    const body = new THREE.Mesh(new THREE.CylinderGeometry(.61, .47, 1.28, 14), this.mat('#fff', tex)); body.position.y = 1.78; body.scale.z = .8; g.add(this.ol(body, 1.06));
    const neck = new THREE.Mesh(new THREE.CylinderGeometry(.19,.2,.28,10),sk); neck.position.y=2.48; g.add(neck); const head = new THREE.Mesh(new THREE.SphereGeometry(.57, 16, 12), sk); head.position.y = 2.92; head.scale.set(.94,1.05,.88); g.add(this.ol(head, 1.045));
    const faceWhite = this.mat('#fff'), faceDark = this.mat(p.hair || '#24180f'), faceMid = this.mat('#8c4b38');
    [-1, 1].forEach(side => {
      const eye = new THREE.Mesh(new THREE.SphereGeometry(.09, 10, 8), faceWhite); eye.position.set(side * .17, 2.98, .482); g.add(eye);
      const pupil = new THREE.Mesh(new THREE.SphereGeometry(.044, 8, 8), faceDark); pupil.position.set(side * .17, 2.98, .55); g.add(pupil);
      const brow = new THREE.Mesh(new THREE.BoxGeometry(.17, .045, .045), faceDark); brow.position.set(side * .17, 3.14, .49); brow.rotation.z = side * -.08; g.add(brow);
      const ear = new THREE.Mesh(new THREE.SphereGeometry(.105, 8, 6), sk); ear.scale.set(.62, 1, .7); ear.position.set(side * .53, 2.91, 0); g.add(ear);
    });
    const nose = new THREE.Mesh(new THREE.SphereGeometry(.075, 8, 8), sk); nose.scale.set(.8, 1.1, .8); nose.position.set(0, 2.83, .55); g.add(nose);
    const smile = new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3([new THREE.Vector3(-.13,2.72,.49),new THREE.Vector3(0,2.68,.52),new THREE.Vector3(.13,2.72,.49)]),8,.018,5,false),faceMid); g.add(smile);
    const hairMat = this.mat(p.hair || '#222'); const hair = new THREE.Mesh(new THREE.SphereGeometry(.59, 16, 10, 0, Math.PI * 2, 0, Math.PI * .53), hairMat); hair.position.y = 3.08; hair.scale.set(1.02,.88,.96); g.add(this.ol(hair,1.035)); [[-.3,3.25,.13,-.25],[0,3.38,.18,-.12],[.26,3.29,.12,.28],[-.42,3.12,.08,-.5]].forEach(([x,y,z,rz])=>{const t=new THREE.Mesh(new THREE.ConeGeometry(.19,.43,7),hairMat);t.position.set(x,y,z);t.rotation.z=rz;t.rotation.x=-.18;g.add(this.ol(t,1.04));});
    const sh = new THREE.Mesh(new THREE.CylinderGeometry(.58, .6, .5, 14), this.mat(kit.shorts || '#fff')); sh.position.y = .98; g.add(this.ol(sh));
    const limb = (x, y, len, r, m1, endGeo, endMat, ez) => { const pv = new THREE.Group(); pv.position.set(x, y, 0); const mm = new THREE.Mesh(new THREE.CylinderGeometry(r, r * .9, len, 8), m1); mm.position.y = -len / 2; pv.add(this.ol(mm, 1.2)); const e = new THREE.Mesh(endGeo, endMat); e.position.set(0, -len, ez); pv.add(e); g.add(pv); return pv; };
    g.userData = {
      legL: limb(-.28, .78, .78, .2, sock, new THREE.BoxGeometry(.42, .22, .75), shoe, .14), legR: limb(.28, .78, .78, .2, sock, new THREE.BoxGeometry(.42, .22, .75), shoe, .14),
      armL: limb(-.74, 2.25, .85, .15, sl, new THREE.SphereGeometry(.2, 8, 6), sk, 0), armR: limb(.74, 2.25, .85, .15, sl, new THREE.SphereGeometry(.2, 8, 6), sk, 0)
    };
    [g.userData.armL,g.userData.armR].forEach(a=>{const f=new THREE.Mesh(new THREE.CylinderGeometry(.13,.105,.42,8),sk);f.position.set(0,-.63,.015);a.add(this.ol(f,1.08));const cuff=new THREE.Mesh(new THREE.TorusGeometry(.15,.025,5,10),this.mat(kit.c2||'#fff'));cuff.position.y=-.39;a.add(cuff);}); g.scale.setScalar(1.35); return g;
  }
  swap(si, slot, p) {
    const o = this.teams[si].find(x => x.slot === slot); if (!o) return; const k = this.kits[si];
    this.sc.remove(o.m); const m = this.makePlayer(p, o.gk ? k.gkKit : k.kit, o.gk ? k.gtex : k.tex, o.gk); if(p.id===this.sim.captain){const band=new THREE.Mesh(new THREE.TorusGeometry(.205,.055,6,12),this.mat('#f5c542'));band.position.set(-.73,1.98,0);band.rotation.x=Math.PI/2;m.add(band)} m.position.set(o.pos.x,0,o.pos.z); this.sc.add(m); o.m = m; o.p = p;
  }
  animLimbs(o, mv, dt) {
    const u = o.m.userData; if (!u.legL) return; const amp = dt > 0 ? Math.min(1, mv / dt / 7) : 0; o.ph = (o.ph || 0) + mv * 1.5; const s = Math.sin(o.ph) * .95 * amp;
    u.legL.rotation.x = s; u.legR.rotation.x = -s; u.armL.rotation.x = -s * .8; u.armR.rotation.x = s * .8; u.armL.rotation.z = u.armR.rotation.z = 0;
    const c = this.celeb; if (c && c.si === o.side) { u.armL.rotation.x = u.armR.rotation.x = -2.7; u.armL.rotation.z = .45; u.armR.rotation.z = -.45; o.m.position.y = Math.abs(Math.sin(this.time * 7 + o.pos.x)) * (c.sh === o ? 1.7 : .7); }
  }
  attackDir(si){return (si?-1:1)*(this.swapEnds?-1:1)}
  home(o) {
    const s = o.slot, d = this.attackDir(o.side), X0 = (48 - s.y * .96) * d, Z0 = ((s.x / 100) - .5) * 58 * d, b = this.ball.position;
    if (o.gk) return new THREE.Vector3(-d * 47.5, 0, clamp(b.z * .18, -4, 4));
    return new THREE.Vector3(clamp(X0 * .8 + b.x * .32, -52, 52), 0, clamp(Z0 * .92 + b.z * .2, -33, 33));
  }
  resetKick(side,force=false){this.ball.position.set(0,.75,0);this.q=[];this.cur=null;this.restartAnim=null;this.poss=side;this.teams.forEach(t=>t.forEach(o=>{const h=this.home(o);if(force||!o.pos.lengthSq())o.pos.copy(h);o.m.position.set(o.pos.x,0,o.pos.z);o.ov=null}))}
  teamsNear(point, side) { let best = null, bd = 1e9; this.teams[side].forEach(o => { if (o.gk) return; const d = o.pos.distanceTo(point); if (d < bd) { bd = d; best = o; } }); return best; }
  kick(to, dur, arc, fn) { this.q.push({ to: to.clone(), dur: Math.max(.08, dur * this.k), arc: arc || 0, fn }); }
  busy() { return !!(this.cur || this.q.length || this.celeb || this.restartAnim); }
  onMinute(evs, poss) {
    this.poss = poss;
    const set=evs.find(e=>['penalty','freekick','corner'].includes(e.type));
    evs.filter(e=>['foul','yellow','red','injury','var','varcheck','varcancel'].includes(e.type)).forEach(e=>{this.excite=Math.max(this.excite,.35);if(e.type==='var'||e.type==='varcancel'||e.type==='varcheck')this.hook(e.type,e);else this.hook('incident',e)});
    const shot=evs.find(e=>e.type==='goal')||evs.find(e=>e.type==='varcancel')||evs.find(e=>['save','miss','var'].includes(e.type));
    if(set){this.setPieceSeq(set,shot);return}
    if(shot)return this.shotSeq(shot);
    const d = poss ? -1 : 1, b = this.ball.position, tx = clamp(b.x + d * (6 + Math.random() * 12), -38, 38), pt = new THREE.Vector3(tx, 0, (Math.random() - .5) * 44);
    const rc = this.teamsNear(pt, poss); if (!rc) return; this.carrier = rc; this.kick(new THREE.Vector3(rc.pos.x, .75, rc.pos.z), .55, 1.6);
  }
  setPieceSeq(e,shot){
    const si=e.side,d=this.attackDir(si),gx=d*FIELD.L/2,kicker=this.teams[si].find(o=>o.p.id===e.pid)||this.teams[si][8];
    const z=e.type==='corner'?(Math.random()<.5?-1:1)*(FIELD.Wd/2-1):(Math.random()-.5)*5;
    const x=e.type==='corner'?gx-d*2:e.type==='penalty'?gx-d*11:gx-d*21;
    const spot=new THREE.Vector3(x,0,z),target=e.type==='corner'?new THREE.Vector3(gx-d*12,2.4,(Math.random()-.5)*16):new THREE.Vector3(gx+d*.8,1.5,(Math.random()-.5)*5);
    this.excite=Math.max(this.excite,.85);this.carrier=kicker;kicker.ov={t:2,pos:spot.clone()};kicker.m.rotation.y=d>0?Math.PI/2:-Math.PI/2;
    this.ball.position.set(spot.x,.75,spot.z);this.restartAnim={e,shot:e.type==='corner'?null:shot,kicker,spot,target,d,t:0,phase:'run'};
  }  startTeamPhoto(){
    this.photoTimer=3;this.photoDone=false;this.photoProps=[];this.photoCaptains=[];
    const photoTeams=this.teams;
    photoTeams.forEach((team,si)=>{
      const capId=(this.sim.captains&&this.sim.captains[si])||(si===(this.sim.ids.indexOf(W.userClub))?this.sim.captain:team[0]?.p.id);
      const captain=team.find(o=>o.p.id===capId)||team[0];if(!captain)return;
      this.photoCaptains.push(captain);
      const rest=team.filter(o=>o!==captain),center=si===0?-5.7:5.7;
      // Two recognizable photo rows: five in front and six standing behind.
      const front=[captain,...rest.slice(0,4)],back=rest.slice(4,10),frontX=[-4.2,-2.1,0,2.1,4.2],backX=[-5.25,-3.15,-1.05,1.05,3.15,5.25];
      front.forEach((o,i)=>{o.pos.set(center+frontX[i],0,6.2);o.m.position.set(o.pos.x,0,o.pos.z);o.m.rotation.y=0});
      back.forEach((o,i)=>{o.pos.set(center+backX[i],0,11.8);o.m.position.set(o.pos.x,0,o.pos.z);o.m.rotation.y=0});
      captain.m.userData.photoCaptain=true;
      const club=W.clubs[this.sim.ids[si]],cv=document.createElement('canvas');cv.width=1000;cv.height=250;const cx=cv.getContext('2d');
      const bg=cx.createLinearGradient(0,0,1000,250);bg.addColorStop(0,club.kit.c1||'#172554');bg.addColorStop(.5,'#101a35');bg.addColorStop(1,club.kit.c2||'#fff');cx.fillStyle=bg;cx.fillRect(0,0,1000,250);cx.strokeStyle='#f5c542';cx.lineWidth=12;cx.strokeRect(8,8,984,234);drawCrest(cx,130,125,190,club.kit,club.short,null,club.name);cx.textAlign='left';cx.textBaseline='middle';cx.fillStyle='#fff';cx.font='900 58px Arial Black,Arial,sans-serif';cx.fillText(String(club.name).toUpperCase().slice(0,22),255,112,700);cx.fillStyle='#ffe27a';cx.font='800 30px Arial,sans-serif';cx.fillText('TIM RESMI · MUSIM '+W.season+'/'+(W.season+1),255,174,700);
      const tex=new THREE.CanvasTexture(cv);tex.encoding=THREE.sRGBEncoding;const banner=new THREE.Mesh(new THREE.PlaneGeometry(3.8,.92),new THREE.MeshBasicMaterial({map:tex,side:THREE.DoubleSide}));banner.position.set(0,2.35,1.22);captain.m.add(banner);this.photoProps.push({parent:captain.m,obj:banner,tex,geo:banner.geometry,mat:banner.material});
      const poleMat=new THREE.MeshBasicMaterial({color:0xf5c542});[-1.9,1.9].forEach(px=>{const pole=new THREE.Mesh(new THREE.CylinderGeometry(.035,.035,1.05,8),poleMat);pole.position.set(px,2.35,1.2);captain.m.add(pole);this.photoProps.push({parent:captain.m,obj:pole,mat:poleMat,geo:pole.geometry})});
    });
    const league=this.sim.ids.map(id=>LG(W.clubs[id].league).name).filter((v,i,a)=>a.indexOf(v)===i).join(' · ');
    const cv=document.createElement('canvas');cv.width=1600;cv.height=300;const x=cv.getContext('2d');const grad=x.createLinearGradient(0,0,1600,0);grad.addColorStop(0,'#0b1630');grad.addColorStop(.5,'#17284a');grad.addColorStop(1,'#0b1630');x.fillStyle=grad;x.fillRect(0,0,1600,300);x.strokeStyle='#f5c542';x.lineWidth=10;x.strokeRect(7,7,1586,286);x.textAlign='center';x.textBaseline='middle';x.fillStyle='#ffe27a';x.font='900 38px Arial,sans-serif';x.fillText(String(league).toUpperCase(),800,78,1450);x.fillStyle='#fff';x.font='900 58px Arial Black,Arial,sans-serif';x.fillText('FOOTBALL MANAGER CARTOON EDITION',800,174,1480);x.fillStyle='#9fb0d7';x.font='700 26px Arial,sans-serif';x.fillText(String(W.clubs[this.sim.ids[0]].name).toUpperCase()+'  VS  '+String(W.clubs[this.sim.ids[1]].name).toUpperCase(),800,245,1450);
    const posterTex=new THREE.CanvasTexture(cv);posterTex.encoding=THREE.sRGBEncoding;const poster=new THREE.Mesh(new THREE.PlaneGeometry(22,1.35),new THREE.MeshBasicMaterial({map:posterTex,side:THREE.DoubleSide}));poster.position.set(0,.72,17.5);this.sc.add(poster);this.photoProps.push({parent:this.sc,obj:poster,tex:posterTex,geo:poster.geometry,mat:poster.material});
    this.teams.forEach(t=>t.forEach(o=>o.m.visible=true));this.cam.position.set(0,10,49);this.cam.lookAt(0,3.2,9);
  }
  endTeamPhoto(){
    if(this.photoDone)return;this.photoDone=true;this.photoTimer=0;
    (this.photoProps||[]).forEach(p=>{p.parent.remove(p.obj);if(p.tex)p.tex.dispose();if(p.geo)p.geo.dispose();if(p.mat)p.mat.dispose()});this.photoProps=[];
    this.photoCaptains.forEach(o=>{if(o.m.userData.photoCaptain){o.m.userData.photoCaptain=false;o.m.userData.armL.rotation.set(0,0,0);o.m.userData.armR.rotation.set(0,0,0)}});
    this.teams.forEach(t=>t.forEach(o=>o.m.visible=true));this.cam.position.set(0,46,66);this.cam.lookAt(0,0,0);this.resetKick(0,true);
  }
  shotSeq(e) {
    const si = e.side, d = this.attackDir(si), goalX = d * FIELD.L / 2, sh = this.teams[si].find(o => o.p.id === e.pid) || this.teams[si][9];
    sh.ov = { t: 2.2, pos: new THREE.Vector3(goalX * .78, 0, (Math.random() - .5) * 14) }; this.carrier = sh;
    this.kick(new THREE.Vector3(sh.ov.pos.x, .75, sh.ov.pos.z), .55, 1.2);
    const gz = (Math.random() - .5) * 5.5;
    if (e.type === 'goal') { this.kick(new THREE.Vector3(goalX + d * 1.2, 1.4, gz), .4, 1.2, () => { this.celeb = { si, sh, t: 2.4 }; this.excite = 1; this.hook('goal', e); this.onGoal && this.onGoal(e); }); }
    else if (e.type === 'var' || e.type==='varcancel') { this.kick(new THREE.Vector3(goalX + d * 1.2, 1.4, gz), .4, 1.2, () => { this.freeze = { t: 3.4, si }; this.hook('var', e); }); }
    else { this.kick(new THREE.Vector3(goalX + d * 2, 2.2, gz), .4, 1); }
  }
  update(dt) {
    this.time += dt;
    if(this.restartAnim){
      const a=this.restartAnim;a.t+=dt;
      if(a.phase==='run'){const u=Math.min(1,a.t/.38);a.kicker.pos.set(a.spot.x-a.d*(1.8*(1-u)),0,a.spot.z);a.kicker.m.position.set(a.kicker.pos.x,0,a.kicker.pos.z);this.animLimbs(a.kicker,Math.max(.1,1-u),dt);if(u>=1){a.phase='strike';a.t=0}}
      else if(a.phase==='strike'){const u=Math.min(1,a.t/.22),leg=a.kicker.m.userData.legR;leg.rotation.x=-Math.sin(u*Math.PI)*1.35;if(u>=1){leg.rotation.x=0;a.phase='flight';a.t=0;const arc=a.e.type==='corner'?3.8:a.e.type==='freekick'?1.8:1.15;this.kick(a.target,a.e.type==='corner'?.72:.48,arc,()=>{const done=this.restartAnim;this.restartAnim=null;this.carrier=null;if(done&&done.shot)this.shotSeq(done.shot);else this.resetKick(1-done.e.side)})}}
    }
    if(this.photoTimer>0){this.photoTimer-=dt;if(this.photoTimer<=0)this.endTeamPhoto();else{this.teams.forEach(t=>t.forEach(o=>{this.animLimbs(o,0,dt);if(o.m.userData.photoCaptain){o.m.userData.armL.rotation.x=-.18;o.m.userData.armL.rotation.z=-.72;o.m.userData.armR.rotation.x=-.18;o.m.userData.armR.rotation.z=.72}}));this.ball.position.set(0,.75,0);this.updateCrowd(dt);this.boardStep();this.cam.position.lerp(new THREE.Vector3(0,10,49),Math.min(1,dt*2));this.cam.lookAt(0,3.2,9);this.r.render(this.sc,this.cam);return}}
    if (!this.cur && this.q.length) { const n = this.q.shift(); this.cur = { ...n, t: 0, from: this.ball.position.clone() }; }
    if (this.cur) {
      const c = this.cur; c.t += dt; const u = Math.min(1, c.t / c.dur);
      this.ball.position.lerpVectors(c.from, c.to, u); this.ball.position.y = Math.max(.75, this.ball.position.y + Math.sin(u * Math.PI) * c.arc * 2.5);
      if (u >= 1) { const f = c.fn; this.cur = null; f && f(); }
    } else if (!this.celeb && this.carrier) {
      const t = this.carrier.pos; this.ball.position.x += (t.x - this.ball.position.x) * Math.min(1, dt * 8); this.ball.position.z += (t.z - this.ball.position.z) * Math.min(1, dt * 8); this.ball.position.y = .75;
    }
    if (this.freeze) { this.freeze.t -= dt; if (this.freeze.t <= 0) { const s = this.freeze.si; this.freeze = null; this.carrier = null; this.hook('varend'); this.resetKick(1 - s); } }
    if (this.celeb) { this.celeb.t -= dt; if (this.celeb.t <= 0) { const s = this.celeb.si; this.celeb = null; this.carrier = null; this.resetKick(1 - s); } }
    const ball = this.ball.position;
    this.teams.forEach(team => team.forEach(o => {
      const dismissed=this.sim.sentOff&&this.sim.sentOff.has(o.p.id),injured=this.sim.injured&&this.sim.injured.has(o.p.id);o.m.visible=!dismissed&&!injured;
      const tg = o.ov && (o.ov.t -= dt) > 0 ? o.ov.pos : this.home(o);
      const v = tg.clone().sub(o.pos); v.y = 0; const dist = v.length();
      let mv = 0; if (dist > .05) { mv = Math.min(dist, 11 * dt); o.pos.addScaledVector(v.normalize(), mv); o.m.rotation.y = Math.atan2(v.x, v.z); }
      o.m.position.set(o.pos.x, 0, o.pos.z); this.animLimbs(o, mv, dt);
    }));
    this.updateCrowd(dt); this.boardStep();
    if (this.carrier && !this.celeb && !this.freeze) { this.tag.visible = true; this.tag.material.map = this.tagTex(this.carrier); this.tag.position.set(this.carrier.pos.x, 6.4, this.carrier.pos.z); if (this._car !== this.carrier) { this._car = this.carrier; this.onCarrier && this.onCarrier(this.carrier); } }
    else this.tag.visible = false;
    this.camStep(dt, ball);
  }
  camStep(dt, ball) {
    const m = this.camMode | 0, L = FIELD.L, k = Math.min(1, dt * 2.4); let tp, la;
    if (m === 1) { tp = new THREE.Vector3(ball.x * .6, 74, 14); la = new THREE.Vector3(ball.x * .6, 0, 0); }
    else if (m === 2) { tp = new THREE.Vector3(ball.x * .92, 13, ball.z * .4 + 27); la = new THREE.Vector3(ball.x, 1.5, ball.z); }
    else if (m === 3) { if (this.cs === undefined || Math.abs(ball.x) > 14) this.cs = ball.x > 0 ? -1 : 1; tp = new THREE.Vector3(this.cs * (this.sb.x + 6), 34, ball.z * .3); la = new THREE.Vector3(ball.x * .65, 1, ball.z * .6); }
    else { tp = new THREE.Vector3(ball.x * .55, 46, 66); la = new THREE.Vector3(tp.x * .9 + ball.x * .1, 0, 2); }
    this.cam.position.lerp(tp, k); this._la = this._la || la.clone(); this._la.lerp(la, k); this.cam.lookAt(this._la);
  }
  loop(t) { if (this.dead) return; const dt = Math.min(.05, (t - this.last) / 1000); this.last = t; this.update(dt); this.r.render(this.sc, this.cam); requestAnimationFrame(this.loop); }
  dispose() { this.dead = true; this.ro.disconnect(); this.r.dispose(); if (this.r.domElement.parentNode) this.r.domElement.parentNode.removeChild(this.r.domElement); }
}

/* ===== UI & Render ===== */
const $ = (s, r = document) => r.querySelector(s);
const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const UI = { tab: 'home', sqv: 'fm', posF: 'ALL', mkLeague: null, mkPos: 'ALL', mkQ: '', mkSort: 'ovr', sel: null, lgView: null, lgSub: 'tbl', startLeague: 'id1' };
function getTheme(){try{return localStorage.getItem('kfm-theme')==='dark'?'dark':'light'}catch(_){return 'light'}}
function setTheme(theme,animate=false){const root=document.documentElement;if(animate)root.classList.add('theme-changing');root.dataset.theme=theme;try{localStorage.setItem('kfm-theme',theme)}catch(_){}const b=document.querySelector('.theme-toggle');if(b){b.textContent=theme==='light'?'☀️':'🌙';b.setAttribute('aria-label',theme==='light'?'Ganti ke tema gelap':'Ganti ke tema terang')}if(animate)setTimeout(()=>root.classList.remove('theme-changing'),1500)}
setTheme(getTheme());
const GRP_COL = { GK: '#f5c542', DEF: '#4cc9f0', MID: '#38e58c', FWD: '#ff4d6d' };
const posBadge = p => `<span class="pos" style="--c:${GRP_COL[POS_GROUP(p)]}">${p}</span>`;
const crestTag = (cid, s = 34) => `<canvas class="crest" width="${s * 2}" height="${s * 2}" style="width:${s}px;height:${s}px" data-crest="${cid}"></canvas>`;
const avatarTag = (pid, s = 54) => `<canvas width="${s * 2}" height="${s * 2}" style="width:${s}px;height:${s}px" data-avatar="${pid}"></canvas>`;
const bar = (v, max = 100, col) => `<div class="bar"><i style="width:${clamp(v / max * 100, 0, 100)}%;${col ? 'background:' + col : ''}"></i></div>`;
const ovrCol = o => o >= 80 ? '#38e58c' : o >= 70 ? '#a6e05a' : o >= 60 ? '#f5c542' : o >= 50 ? '#ff9f43' : '#ff4d6d';
const ovrChip = o => `<span class="ovr" style="background:${ovrCol(o)}">${o}</span>`;
const cardTier = ovr => ovr >= 85 ? 'tier-icon' : ovr >= 75 ? 'tier-gold' : ovr >= 65 ? 'tier-silver' : 'tier-bronze';

function paintCanvases(root = document) {
  root.querySelectorAll('canvas[data-crest]').forEach(c => { const cl = W.clubs[c.dataset.crest]; if (!cl) return; const x = c.getContext('2d'); x.clearRect(0, 0, c.width, c.height); drawCrest(x, c.width / 2, c.height / 2, c.width * .88, cl.kit, cl.short, () => paintCanvases(), cl.name); });
  root.querySelectorAll('canvas[data-jersey]').forEach(c => { const cl = W.clubs[c.dataset.jersey]; if (cl) drawJersey(c, cl, () => paintCanvases()); });
  root.querySelectorAll('canvas[data-avatar]').forEach(c => { const p = W.players[c.dataset.avatar]; if (p) drawAvatar(c, p); });
}
function toast(t) { const e = $('#toast'); e.textContent = t; e.classList.add('on'); clearTimeout(toast.h); toast.h = setTimeout(() => e.classList.remove('on'), 2400); }
function modal(html) { const m = $('#modal'); m.innerHTML = `<div class="sheet">${html}</div>`; m.classList.add('on'); paintCanvases(m); }
function closeModal() { $('#modal').classList.remove('on'); $('#modal').innerHTML = ''; }
const userClub = () => W.clubs[W.userClub];
const myCoach = () => W.coaches[userClub().coach];

function renderLobby() {
  $('#app').className = 'lobby';
  let k = 0; const word = w => `<span class="w">${[...w].map(ch => `<i style="--d:${(k++) * 0.055}s">${ch}</i>`).join('')}</span>`;
  const pre = hasSave();
  $('#app').innerHTML = `<button class="theme-toggle" data-act="themeToggle" aria-label="Ganti tema">${getTheme() === 'light' ? '☀️' : '🌙'}</button><div class="scene"><div class="beam b1"></div><div class="beam b2"></div><div class="sun"></div><div class="moon">🌙</div><div class="crowd"></div><div class="field"></div>
    ${[['#e11d48','#f0c097','#fff',0],['#1d4ed8','#a66a44','#fff',-2.3],['#15803d','#ffdfc4','#0f172a',-4.6]].map(([j, s, sh, d]) => `<div class="runner" style="--jc:${j};--sk:${s};--sh:${sh};animation-delay:${d}s;bottom:${3 + Math.abs(d) * 1.1}%"><i class="hd"></i><i class="bd"></i><i class="ar l"></i><i class="ar r"></i><i class="lg l"></i><i class="lg r"></i></div>`).join('')}<div class="rball"></div></div>
  <div class="lobby-ui">
    <div class="lux-pill">✨ LIQUID GLASS LUXURY EDITION</div>
    <h1 class="ltitle">${['CARTOON', 'MANAGER', 'FOOTBALL'].map(word).join('')}</h1>
    <div class="lobby-chips"><span>🌍 ${LEAGUES.length} Liga Dunia</span><span>🔁 Transfer 2026/27</span><span>👔 Pelatih Nyata</span><span>🏟️ Match 3D</span></div>
    <div class="menu"><button class="btn big" data-act="lobbynew">▶ Mulai Karier Baru</button>
    ${pre ? '<button class="btn ghost big" data-act="lobbyload">Lanjutkan Karier</button>' : ''}
    <button class="btn ghost" data-act="howto">Cara Bermain</button></div>
    <small class="ver">Liga Dunia 26/27 · Card Pemain Interaktif · Fabrizio Romano Feed</small></div>`;
}

function renderStart() {
  const lg = LG(UI.startLeague), pre = hasSave();
  $('#app').className = 'start';
  $('#app').innerHTML = `
  <button class="btn ghost sm" data-act="lobby">← Lobi</button><div class="hero"><h1>Pilih Klub</h1><p>Pilih liga dan klub untuk memulai karier manajermu.</p></div>
  <div class="panel">
    <label>Nama manajer<input id="mgr" value="${esc(UI.mgr || 'Coach Budi')}" maxlength="22"></label>
    <div class="eyebrow">Pilih liga · geser untuk melihat pilihan lain</div><div class="lgpick">${LEAGUES.map(l => `<button class="lgcard ${l.id === lg.id ? 'on' : ''}" data-act="pickleague" data-id="${l.id}"><span class="cc">${l.country}${l.level === 2 ? ' · DIV 2' : ''}</span><b>${l.name}</b><small>${l.licensed ? 'Skuad 26/27' : 'Divisi 2'} · OVR ${l.strength}</small></button>`).join('')}</div>
    <div class="clubgrid">${newGameShell(lg)}</div>
  </div>
  ${pre ? '<section class="card"><div class="eyebrow">Data tersimpan</div>' + slotsHTML(false) + '</section>' : ''}`;
  paintCanvases();
}
function newGameShell(lg) {
  if (!W || !W.clubs[lg.id + '_0']) { W = { clubs: {}, players: {}, coaches: {}, rosters: {}, nextId: 1, seed: 7, userClub: null, week: 0, season: 2026, news: [] }; buildClubs(); }
  applyClubIdentities();
  return lg.ids.map(id => { const c = W.clubs[id]; return `<button class="clubpick" data-act="pickclub" data-id="${id}">${crestTag(id, 40)}<b>${esc(c.name)}</b><span class="stars">${starsHTML(clubStars(c))}</span>${LKEY(c.name) === 'Persija Jakarta' ? '<em class="bonus">+1.5★ · €50M</em>' : c.name === 'Persib Bandung' ? '<em class="bonus">Dana €5M</em>' : ''}</button>`; }).join('');
}
function slotsHTML(canSave) { return SLOTS.map(n => { const i = slotInfo(n); return `<div class="slotrow"><div><b>Slot ${n}</b><small>${i ? esc(i.club) + ' · Musim ' + i.season + ' · Pekan ' + (i.week + 1) : 'Kosong'}</small></div>${canSave ? `<button class="btn sm" data-act="saveslot" data-n="${n}">Simpan</button>` : ''}${i ? `<button class="btn sm ghost" data-act="loadslot" data-n="${n}">Muat</button>` : ''}</div>`; }).join(''); }

function managerContractFor(club) {
  const stars=clubStars(club),years=stars>=4.5?2:stars>=3.5?3:4;
  return {club:club.id,startSeason:W.season,years,endSeason:W.season+years};
}
function managerContractCard() {
  const c=W.managerContract||managerContractFor(userClub()),left=Math.max(0,c.endSeason-W.season);
  return '<section class="card"><div class="eyebrow">Kontrak Pelatih</div><b>'+esc(W.manager||'Pelatih')+' · '+left+' musim tersisa</b><p class="hint">Bersama '+esc(userClub().name)+' · berlaku sampai akhir musim '+c.endSeason+'/'+(c.endSeason+1)+'</p></section>';
}
function availableShirtNumber(cid,preferred,exceptId) {
  const used=new Set((W.rosters[cid]||[]).filter(id=>id!==exceptId).map(id=>Number(W.players[id]&&W.players[id].num)));
  const wish=Number(preferred);if(wish>=1&&wish<=99&&!used.has(wish))return wish;
  for(let n=1;n<=99;n++)if(!used.has(n))return n;return 99;
}
function playerContractYears(p){return p.age>=32?1:p.age>=28?2:p.age>=24?3:4}
function drawContractJerseyTexture(kit,name,number,clubName){
  const c=document.createElement('canvas');c.width=280;c.height=330;const x=c.getContext('2d');
  const shape=()=>{x.beginPath();x.moveTo(58,30);x.lineTo(112,18);x.lineTo(140,38);x.lineTo(168,18);x.lineTo(222,30);x.lineTo(270,76);x.lineTo(238,124);x.lineTo(222,108);x.lineTo(222,306);x.lineTo(58,306);x.lineTo(58,108);x.lineTo(42,124);x.lineTo(10,76);x.closePath()};
  x.save();shape();x.clip();drawPattern(x,c.width,c.height,kit);x.restore();
  shape();x.lineWidth=7;x.strokeStyle='#101522';x.lineJoin='round';x.stroke();
  x.textAlign='center';x.textBaseline='middle';x.fillStyle='#fff';x.strokeStyle='#101522';x.lineJoin='round';x.shadowColor='#101522';x.shadowBlur=5;
  const badge=String(clubName||'FC').toUpperCase();x.font='900 16px Arial';x.strokeText(badge,140,70,148);x.fillText(badge,140,70,148);
  const full=String(name||'').trim().toUpperCase(),words=full.split(/\s+/).filter(Boolean),lines=[''];let size=22;x.font='900 '+size+'px Arial';
  words.forEach(word=>{let i=lines.length-1,candidate=lines[i]?lines[i]+' '+word:word;if(x.measureText(candidate).width>156&&lines[i]){if(lines.length<3){lines.push(word)}else{lines[i]+=' '+word}}else lines[i]=candidate});
  while(size>13&&lines.some(line=>x.measureText(line).width>156)){size--;x.font='900 '+size+'px Arial'}
  x.font='900 '+size+'px Arial';x.lineWidth=3;
  lines.slice(0,3).forEach((line,i)=>{const y=112+i*23;x.strokeText(line,140,y,156);x.fillText(line,140,y,156)});
  const shirtNum=String(number||'');
  if(shirtNum==='COACH'){x.font='1000 48px Arial Black,Arial';x.lineWidth=4;x.strokeText(shirtNum,140,236,148);x.fillText(shirtNum,140,236,148)}
  else{x.font='1000 100px Arial Black,Arial';x.lineWidth=4;x.strokeText(shirtNum,140,236,142);x.fillText(shirtNum,140,236,142)}
  x.shadowBlur=0;return c;
}

function renderContractPlayers(canvas,player,club,managerName,number){
  if(!canvas||!window.THREE)return;
  const w=canvas.clientWidth||360,h=canvas.clientHeight||420;let renderer,gradient,frame=0,scene,factory;
  const cleanup=()=>{cancelAnimationFrame(frame);if(renderer)renderer.dispose();if(scene)scene.traverse(o=>{if(o.geometry)o.geometry.dispose();if(o.material){const list=Array.isArray(o.material)?o.material:[o.material];list.forEach(m=>{if(m.map)m.map.dispose();if(m!==factory?.olm)m.dispose()})}});if(gradient)gradient.dispose()};
  try{
    renderer=new THREE.WebGLRenderer({canvas,alpha:true,antialias:true});
    renderer.setPixelRatio(Math.min(window.devicePixelRatio||1,2));renderer.setSize(w,h,false);renderer.outputEncoding=THREE.sRGBEncoding;
    scene=new THREE.Scene();const camera=new THREE.PerspectiveCamera(34,w/h,.1,100);camera.position.set(0,3.05,10.7);camera.lookAt(0,1.9,0);
    scene.add(new THREE.HemisphereLight(0xffffff,0x28304a,1.05));
    const key=new THREE.DirectionalLight(0xffffff,.75);key.position.set(-3,7,6);scene.add(key);
    const rim=new THREE.DirectionalLight(club.kit.c1||0x4488ff,.45);rim.position.set(4,4,-5);scene.add(rim);
    gradient=new THREE.DataTexture(new Uint8Array([65,155,255]),3,1,THREE.LuminanceFormat);gradient.minFilter=gradient.magFilter=THREE.NearestFilter;gradient.needsUpdate=true;
    factory=Object.create(Match3D.prototype);factory.gm=gradient;factory.olm=new THREE.MeshBasicMaterial({color:0x101522,side:THREE.BackSide});
    const kit=club.kit,formal={...kit,c1:'#16243c',c2:'#e7edf6',pattern:'collar',shorts:'#172239'};
    const featured=player||{name:managerName,skin:'#c98c62',hair:'#24180f',pos:'AM'};
    const candidates=[{name:'Pelatih',skin:'#bd8159',hair:'#33251d',pos:'AM'},featured,{name:'CEO',skin:'#e0a979',hair:'#2a201d',pos:'AM'}];
    const models=candidates.map((person,i)=>{
      const k=i===1&&player?kit:formal,tex=new THREE.CanvasTexture(kitTextureCanvas(k));tex.encoding=THREE.sRGBEncoding;
      const model=factory.makePlayer(person,k,tex,false);model.scale.multiplyScalar(.87);model.position.set((i-1)*1.55,0,0);
      if(i===1){model.userData.armL.scale.setScalar(.6);model.userData.armR.scale.setScalar(.6);model.userData.armL.rotation.z=-.7;model.userData.armR.rotation.z=.7;model.userData.armL.rotation.x=-.45;model.userData.armR.rotation.x=-.45}
      scene.add(model);return model;
    });
    const shirtTexture=new THREE.CanvasTexture(drawContractJerseyTexture(kit,player?player.name:managerName,number,club.short||club.name));shirtTexture.encoding=THREE.sRGBEncoding;
    const heldShirt=new THREE.Mesh(new THREE.PlaneGeometry(1.8,1.45),new THREE.MeshBasicMaterial({map:shirtTexture,transparent:true,side:THREE.DoubleSide,depthWrite:false}));
    heldShirt.position.set(0,1.72,.5);heldShirt.renderOrder=5;models[1].add(heldShirt);const handsMat=factory.mat(player?player.skin:'#c98c62');[-1,1].forEach(side=>{const hand=new THREE.Mesh(new THREE.SphereGeometry(.13,10,8),handsMat);hand.scale.set(.82,1,.62);hand.position.set(side*1.02,1.84,.72);hand.renderOrder=6;models[1].add(hand)});
    const resize=()=>{if(!canvas.isConnected)return;const nw=canvas.clientWidth||w,nh=canvas.clientHeight||h;if(renderer.domElement.width!==Math.round(nw*renderer.getPixelRatio())||renderer.domElement.height!==Math.round(nh*renderer.getPixelRatio())){renderer.setSize(nw,nh,false);camera.aspect=nw/nh;camera.updateProjectionMatrix()}};
    const draw=()=>{if(!canvas.isConnected){cleanup();return}resize();const t=performance.now()*.0007;models.forEach((m,i)=>{m.rotation.y=Math.sin(t+i*.18)*.045;m.position.y=Math.sin(t*1.4+i)*.018});renderer.render(scene,camera);frame=requestAnimationFrame(draw)};
    frame=requestAnimationFrame(draw);window.__kfmContractStop=cleanup;
  }catch(err){cleanup();console.warn('Contract 3D scene could not start',err)}
}

function showContractSigning(info,onDone) {
  const club=W.clubs[info.clubId]||userClub(),p=info.kind==='player'?W.players[info.playerId]:null;
  const personName=p?p.name:(info.manager||W.manager||'Pelatih'),number=p?p.num:'COACH';
  const years=info.years||(p?playerContractYears(p):(W.managerContract&&W.managerContract.years)||3);
  const conf=Array.from({length:42},(_,i)=>'<i style="left:'+Math.random()*100+'%;--delay:'+(Math.random()*2.5).toFixed(2)+'s;--d:'+(2.3+Math.random()*2).toFixed(2)+'s;background:'+['#ffe27a','#fff',club.kit.c1,'#38e58c','#4cc9f0'][i%5]+'"></i>').join('');
  const person=p?'<div class="contract-person">'+avatarTag(p.id,150)+'</div>':'<div class="contract-person"><div class="contract-coach-avatar"><i class="head"></i><i class="body"></i><i class="arm"></i><i class="legs"></i></div></div>';
  const title=p?'Pemain baru resmi bergabung':'Kontrak pelatih resmi';
  const detail=p?esc(p.pos)+' · OVR '+p.ovr+' · No. Punggung '+number:'Pelatih '+esc(club.name)+' · '+years+' musim';
  const layer=document.createElement('div');layer.id='contractScene';layer.className='contract-scene';
const wall=Array.from({length:15},(_,i)=>'<span>'+crestTag(club.id,24)+'<b>'+esc(i%3===0?club.name:club.short)+'</b></span>').join('');
  layer.style.setProperty('--team',club.kit.c1||'#1746a2');layer.style.setProperty('--accent',club.kit.c2||'#f5d76e');
  layer.innerHTML='<div class="contract-lights"></div><div class="contract-confetti">'+conf+'</div><div class="contract-sponsor-wall">'+wall+'</div><div class="contract-title"><small>HERE WE GO · TANDA TANGAN KONTRAK</small><h2>'+esc(personName)+'</h2><p>'+title+' · '+esc(club.name)+'</p><p>'+detail+'</p></div><div class="contract-stage"><div class="contract-back-crest">'+crestTag(club.id,170)+'</div><canvas id="contract3d" aria-label="Karakter pemain 3D menandatangani kontrak"></canvas></div><div class="contract-table"><div class="contract-paper"><b>'+(p?'KONTRAK PEMAIN · '+years+' MUSIM':'KONTRAK KEPALA PELATIH · '+years+' MUSIM')+'</b><span>'+esc(personName)+'</span><small>DITANDATANGANI · '+W.season+'/'+(W.season+1)+'</small></div><div class="contract-shirt" style="--shirt:'+mvpJersey(club.kit)+'"><span class="shirt-club">'+esc(club.name)+'</span><strong>'+(p?esc(number):'COACH')+'</strong><small>'+esc(personName)+'</small></div><div class="contract-table-front">'+crestTag(club.id,30)+'<span>'+esc(club.name)+' · KONFERENSI PERS</span></div></div><button class="btn contract-next" data-act="contractdone">Lanjut ke karier →</button>';
  document.body.appendChild(layer);paintCanvases(layer);renderContractPlayers(document.getElementById('contract3d'),p,club,personName,number);window.__kfmContractDone=onDone;
  try{SFX.init();SFX.resume();SFX.goal()}catch(e){}
}
function showSellPlayer(pid) {
  const p=W.players[pid];if(!p)return;
  if(!UI.saleOffers||UI.salePid!==pid){UI.salePid=pid;UI.saleOffers=saleOffers(pid)}
  const offers=UI.saleOffers;
  if(!offers.length){toast('Belum ada klub yang tertarik atau mampu menerima pemain ini.');return}
  const cards=offers.map((o,i)=>'<div class="offer-card"><div>'+crestTag(o.club,36)+'<b>'+esc(W.clubs[o.club].name)+'</b><small>Minat klub '+(92-i*7)+'%</small></div><strong>'+money(o.price)+'</strong><button class="btn sm" data-act="sellconfirm" data-id="'+esc(pid)+'" data-club="'+esc(o.club)+'" data-fee="'+o.price+'">Terima tawaran</button></div>').join('');
  modal('<h3>Tawaran transfer masuk</h3><p><b>'+esc(p.name)+'</b> · OVR '+p.ovr+' · Nilai pasar '+money(p.val)+'</p><p class="hint">'+offers.length+' klub tertarik. Pilih tawaran yang ingin diterima.</p><div class="offer-list">'+cards+'</div><button class="btn ghost wide" data-act="close">Batal</button>');
  paintCanvases($('#modal'));
}

function renderGame() {
  applyClubIdentities();
  const c = userClub(); $('#app').className = 'game';
  $('#app').innerHTML = `
  <header id="top">${crestTag(c.id, 34)}<div class="tt"><b>${esc(c.name)}</b><span>${LG(W.userLeague).name} · Musim ${W.season}/${W.season + 1} · Pekan ${Math.min(W.week + 1, W.fix[W.userLeague].length)}</span></div>
    <div class="money"><span>Dana</span><b>${money(W.budget)}</b></div><button class="icon" data-act="menu">☰</button></header>
  <main id="main"></main>
  <nav id="nav">${[['home', 'Beranda', '⌂'], ['squad', 'Line-Up', '☻'], ['market', 'Transfer', '⇄'], ['club', 'Klub', '★'], ['league', 'Liga', '▤']].map(([k, n, i]) => `<button data-act="tab" data-t="${k}" class="${UI.tab === k ? 'on' : ''}"><i>${i}</i>${n}</button>`).join('')}</nav>`;
  renderTab(); paintCanvases($('#top'));
}
function renderTab() {
  const f = { home: tHome, squad: tSquad, market: tMarket, club: tClub, league: tLeague }[UI.tab];
  $('#main').innerHTML = f(); paintCanvases($('#main'));
  if (UI.tab === 'squad' && UI.sqv === 'fm') { bindPitch(); const eb = $('.pos-editor-bar'), pw = $('.pitchwrap'); if (eb && pw) pw.parentNode.insertBefore(eb, pw); }
  document.querySelectorAll('#nav button').forEach(b => b.classList.toggle('on', b.dataset.t === UI.tab));
  const tt = $('#top .tt span'); if (tt) tt.textContent = `${LG(W.userLeague).name} · Musim ${W.season}/${W.season + 1} · Pekan ${Math.min(W.week + 1, W.fix[W.userLeague].length)}`;
  const mo = $('#top .money b'); if (mo) mo.textContent = money(W.budget);
}

function windowBanner() { const w = windowInfo(); return `<div class="wbanner ${w.open ? 'open' : 'shut'}"><i>${w.open ? '🔓' : '🔒'}</i><div><b>${w.label}</b><small>${w.open ? (w.left ? `Tutup dalam ${w.left} pekan` : 'Beli dan jual bebas') : `${w.nextName} dibuka ${w.next} pekan lagi.`}</small></div></div>`; }
function renderNewsItem(n) {
  if (n.fab) {
    const txt = esc(n.t).replace(/(Here we go! 🚨|here we go! 🚨)/g, '<span class="fab-here">$1</span>');
    return `<li><div class="fab-badge">✅ Fabrizio Romano (@FabrizioRomano)</div><div>${txt}</div></li>`;
  }
  return `<li>${esc(n.t)}</li>`;
}
const powerOf = cid => evalSide(cid, lineupOf(cid), cid === W.userClub ? W.ment : 0);

function posOf(m) { const i = table(W.userLeague, m).findIndex(r => r.id === W.userClub); return i < 0 ? '-' : i + 1; }
function heroCard() {
  const c = userClub(), tb = table(W.userLeague), pos = tb.findIndex(r => r.id === W.userClub) + 1, row = tb[pos - 1] || { pts: 0, p: 0 };
  return `<section class="hero"><div class="hero-crest">${crestTag(c.id, 64)}</div><div class="hero-info"><b>${esc(c.name)}</b><span>${esc(LG(W.userLeague).name)} · ${esc(myCoach().name)}</span>
  <div class="hero-stats"><em><strong>#${pos}</strong>Peringkat</em><em><strong>${row.pts}</strong>Poin</em><em><strong>${row.p}</strong>Main</em><em><strong>${myCoach().ovr}</strong>Pelatih</em></div><div class="hint" style="margin-top:6px">🏟 Kandang #${posOf('H')} · ✈ Tandang #${posOf('A')}</div></div></section>`;
}
function userSchedule(n) {
  const out = [], rounds = W.fix[W.userLeague] || [];
  for (let wk = W.week; wk < rounds.length && out.length < n; wk++) {
    const pr = rounds[wk].find(([h, a]) => h === W.userClub || a === W.userClub);
    if (pr) out.push({ wk, home: pr[0], away: pr[1] });
  }
  return out;
}
function scheduleCard() {
  const nx = W.over ? [] : userSchedule(5), done = (W.results || []).slice(-3).reverse();
  if (!nx.length && !done.length) return '';
  const me = W.userClub, nm = id => esc(W.clubs[id].name);
  const rowDone = r => {
    const isH = r.home === me, us = isH ? r.sc[0] : r.sc[1], th = isH ? r.sc[1] : r.sc[0], res = us > th ? 'W' : us === th ? 'D' : 'L';
    return `<div class="fx"><span>Pkn ${r.wk + 1} · ${isH ? 'vs' : '@'} ${nm(isH ? r.away : r.home)}</span><b class="rs ${res}">${r.sc[0]} - ${r.sc[1]}</b></div>`;
  };
  const rowNext = (m, i) => {
    const isH = m.home === me;
    return `<div class="fx ${i === 0 ? 'me' : ''}"><span>Pkn ${m.wk + 1} · ${isH ? 'vs' : '@'} ${nm(isH ? m.away : m.home)}</span><b class="rs">${i === 0 ? 'Berikutnya' : isH ? 'Kandang' : 'Tandang'}</b></div>`;
  };
  return `<section class="card"><div class="eyebrow">Jadwal & Hasil</div>${done.map(rowDone).join('')}${nx.map(rowNext).join('')}</section>`;
}
function tHome() {
  const c = userClub(), m = userMatch(), me = powerOf(W.userClub), ch = me.ch;
  let h = heroCard() + managerContractCard() + windowBanner() + (W.booster && W.booster.left > 0 ? `<div class="wbanner open"><i>🔥</i><div><b>Booster juara aktif</b><small>+6% kekuatan tim, ${W.booster.left} laga lagi</small></div></div>` : '');
  if (W.over) {
    const s = W.summary;
    h += `<section class="card gold"><h2>Musim ${W.season}/${W.season + 1} Selesai!</h2><p>Kamu finis di peringkat <b>${s.pos}</b> ${s.league}. Juara: <b>${esc(s.champ)}</b>. Hadiah ${money(s.prize)}.</p>${s.moved ? `<p class="hint">${esc(s.moved)}</p>` : ''}<div class="row2"><button class="btn ghost" data-act="awards">🏅 Penghargaan Dunia</button><button class="btn" data-act="newseason">Mulai Musim Baru</button></div>${(s.won || []).map(k => `<button class="btn wide" data-act="cer" data-v="${k}">🏆 Angkat Piala ${TROPHY[k][3]}</button>`).join('')}</section>`;
    if (s.won && s.won.length && !s.played) { s.played = true; setTimeout(() => playCer(s.won[0]), 500); }
  } else if (m) {
    const oid = m.home === W.userClub ? m.away : m.home, op = powerOf(oid), home = m.home === W.userClub;
    h += `<section class="card"><div class="eyebrow">${home ? 'Kandang' : 'Tandang'} · Pekan ${W.week + 1}</div>
    <div class="vs"><div>${crestTag(W.userClub, 48)}<b>${esc(c.name)}</b><em>${me.power}</em></div><span>VS</span><div>${crestTag(oid, 48)}<b>${esc(W.clubs[oid].name)}</b><em>${op.power}</em></div></div>
    <div class="hint center">Gaya lawan: ${STYLES[W.coaches[W.clubs[oid].coach].style].n}</div>
    <div class="seg">${[[-1, 'Bertahan'], [0, 'Seimbang'], [1, 'Menyerang']].map(([v, n]) => `<button data-act="ment" data-v="${v}" class="${W.ment === v ? 'on' : ''}">${n}</button>`).join('')}</div>
    <div class="row2"><button class="btn" data-act="play3d">▶ Mainkan 3D</button><button class="btn ghost" data-act="playsim">⚡ Simulasi</button></div></section>`;
  }
  if (W.last) {
    const l = W.last;
    h += `<section class="card"><div class="eyebrow">Laga terakhir</div><div class="score"><span>${esc(W.clubs[l.home].name)}</span><b class="${l.res}">${l.sc[0]} - ${l.sc[1]}</b><span>${esc(W.clubs[l.away].name)}</span></div>
    <div class="evs">${l.ev.filter(e => e.type === 'goal').map(e => `<span>⚽ ${e.min}' ${esc(W.players[e.pid].name)}</span>`).join('') || '<span class="hint">Tanpa gol</span>'}</div></section>`;
  }
  h += scheduleCard();
  h += `<section class="card"><div class="eyebrow">Kekuatan Kolektif</div><div class="big">${me.power}<small> / 100</small></div>
  ${bar(me.power, 100, 'linear-gradient(90deg,#38e58c,#f5c542)')}
  <div class="chem">${[['Bonus kebangsaan', ch.nat, 'Pemain sebangsa lebih kompak'], ['Link-up', ch.link, 'Garis hijau antar pemain di formasi'], ['Bonus pelatih', ch.coach, 'Gaya pelatih cocok dengan formasi'], ['Kekompakan tim', ch.coh, 'Naik tiap laga dengan susunan stabil']].map(([n, v, d]) => `<div><span>${n}<small>${d}</small></span><b class="${v < 0 ? 'neg' : 'pos2'}">${v >= 0 ? '+' : ''}${v.toFixed(1)}%</b></div>`).join('')}</div></section>`;
  h += `<section class="card"><div class="eyebrow">Berita & Fabrizio Romano Feed</div><ul class="news">${W.news.slice(0, 8).map(renderNewsItem).join('')}</ul></section>`;
  return h;
}

function tSquad() {
  const v = UI.sqv || 'fm';
  const tabs = `<div class="seg"><button data-act="sqv" data-v="fm" class="${v === 'fm' ? 'on' : ''}">Line-Up</button><button data-act="sqv" data-v="list" class="${v === 'list' ? 'on' : ''}">Card Skuad (${W.rosters[W.userClub].length})</button><button data-act="sqv" data-v="ac" class="${v === 'ac' ? 'on' : ''}">Akademi ${W.academy.length}/${ACAD_MAX}</button></div>`;
  return tabs + (v === 'ac' ? tAcademy() : v === 'list' ? tSquadMain() : tTactics());
}
function tAcademy() {
  const rec = W.acadRec, list = W.academy.map(id => W.players[id]).sort((a, b) => b.pot - a.pot);
  return `<section class="card"><div class="eyebrow">Akademi U-23 ${esc(userClub().name)}</div><p class="hint">Pemain di bawah 23 tahun berkembang tiap pekan dan lulus otomatis saat usia 23.</p>
  <div class="row3"><span>Menang: <b>${rec.w}</b></span><span>Seri: <b>${rec.d}</b></span><span>Kalah: <b>${rec.l}</b></span></div></section>
  <div class="card-grid">${list.map(p => miniPlayerCard(p, `Pot ${p.pot} · ${p.age}th`, 'acplayer')).join('') || '<p class="hint">Akademi kosong.</p>'}</div>`;
}
function miniPlayerCard(p, subText, actName) {
  return `<button class="mini-fut ${cardTier(p.ovr)}" data-act="${actName}" data-id="${p.id}">
    <div class="mini-fut-head">
      <div><div class="mini-fut-ovr">${p.ovr}</div>${posBadge(p.pos)}</div>
      ${avatarTag(p.id, 44)}
    </div>
    <div class="mini-fut-name">${esc(p.name)}</div>
    <div class="mini-fut-meta"><span>${subText}</span><span>#${p.num}</span></div>
  </button>`;
}
function tSquadMain() {
  const F = { ALL: null, GK: ['GK'], DEF: ['CB', 'LB', 'RB'], MID: ['DM', 'CM', 'AM'], FWD: ['LW', 'RW', 'ST'] }, xi = new Set(W.lineup.slots.map(s => s.pid));
  const list = W.rosters[W.userClub].map(id => W.players[id]).filter(p => !F[UI.posF] || F[UI.posF].includes(p.pos)).sort((a, b) => b.ovr - a.ovr);
  return `<div class="chips squad-position-filter">${['ALL', 'GK', 'DEF', 'MID', 'FWD'].map(k => `<button data-act="posf" data-v="${k}" class="${UI.posF === k ? 'on' : ''}">${k === 'ALL' ? 'Semua' : k}</button>`).join('')}</div>
  <button class="btn wide squad-create-player" data-act="newchar">+ Buat karakter sendiri (${(W.customMade || {})[W.userClub] || 0}/2)</button>
  <div class="card-grid">${list.map(p => miniPlayerCard(p, `${xi.has(p.id) ? '★ Starter' : p.age + ' th'} · ⚡${p.energy}%`, 'player')).join('')}</div>`;
}
function playerCard(p, mine) {
  const captainButton=mine&&p.club===W.userClub?'<button class="btn ghost" data-act="captain" data-id="'+p.id+'">'+(W.captain===p.id?'Kapten Tim':'Jadikan Kapten')+'</button>':''; const cid = p.club && p.club !== 'FA' ? p.club : W.userClub;
  return `
  <div class="fut-card ${cardTier(p.ovr)}">
    <div class="fut-shimmer"></div>
    <div class="fut-top">
      <div class="fut-left">
        <div class="fut-ovr">${p.ovr}</div>
        <div class="fut-pos">${p.pos}</div>
        <div class="fut-nat">${p.nat}</div>
        <div style="margin-top:6px">${crestTag(cid, 26)}</div>
      </div>
      <div class="fut-avatar">${avatarTag(p.id, 78)}</div>
    </div>
    <div class="fut-name">${esc(p.name)}</div>
    <div class="fut-stats">
      <div><b>${p.pace}</b><span>PAC</span></div>
      <div><b>${p.def}</b><span>DEF</span></div>
      <div><b>${p.shoot}</b><span>SHO</span></div>
      <div><b>${p.phys}</b><span>PHY</span></div>
      <div><b>${p.pass}</b><span>PAS</span></div>
      <div><b>${p.pot}</b><span>POT</span></div>
    </div>
  </div>
  <p class="hint center">Usia ${p.age} th · No. ${p.num} · Nilai <b>${money(p.val)}</b> · Gaji ${money(p.wage)}/pekan · ${p.apps} laga, ${p.goals} gol</p>
  <label>Ganti nama pemain<input id="rn" value="${esc(p.name)}" data-pid="${p.id}" maxlength="26"></label>
  <div class="row2">${captainButton}${p.acad ? `<button class="btn" data-act="promote" data-id="${p.id}">Naik ke Tim Utama</button><button class="btn danger" data-act="relacad" data-id="${p.id}">Lepas</button>` : mine ? `<button class="btn danger" data-act="sell" data-id="${p.id}">Jual ${money(Math.round(p.val * .9))}</button>${p.age < 23 && !inXI(p.id) ? `<button class="btn ghost" data-act="toac" data-id="${p.id}">Ke Akademi</button>` : ''}` : `<button class="btn" data-act="nego" data-id="${p.id}">Negosiasi · ${money(priceOf(p))}</button>`}<button class="btn ghost" data-act="close">Tutup</button></div>`;
}

function tTactics() {
  fixLineup(); const lu = W.lineup, co = myCoach(), st = STYLES[co.style], bench = benchOf(), lks = linkList(lu), avgL = lks.length ? lks.reduce((s, l) => s + l.s, 0) / lks.length : 0;
  const selSlot = UI.sel != null ? lu.slots[UI.sel] : null;
  const selPlayer = selSlot ? W.players[selSlot.pid] : null;
  return `
  <div class="row3"><label>Formasi<select data-act="form">${Object.entries(FORMATIONS).map(([k, v]) => `<option value="${k}" ${lu.form === k ? 'selected' : ''}>${v.n}</option>`).join('')}</select></label>
    <div class="col"><button class="btn sm ghost" data-act="autolineup">⚡ Susun otomatis</button><button class="btn sm ghost" data-act="coaches">👔 Ganti pelatih</button></div></div>
  <div class="card"><span class="tag">${st.n}</span> <b>${esc(co.name)}</b> <small>(OVR ${co.ovr}, suka ${FORMATIONS[co.pref].n})</small><p class="hint">${st.d}</p></div>
  <div class="pitchwrap"><div id="pitch" class="pitch"><div class="pl c"></div><div class="pl b1"></div><div class="pl b2"></div>
    <svg class="links" viewBox="0 0 100 100" preserveAspectRatio="none">${lks.map(l => { const a = lu.slots[l.a], b = lu.slots[l.b]; return `<line x1="${a.x}" y1="${a.y}" x2="${b.x}" y2="${b.y}" class="lk${l.s}"/>`; }).join('')}</svg>
    ${lu.slots.map((s, i) => { const p = W.players[s.pid], fit = posFit(p.pos, s.pos), col = fit >= .95 ? '#38e58c' : fit >= .8 ? '#f5c542' : '#ff4d6d';
      return `<div class="slot ${UI.sel === i ? 'sel' : ''}" data-idx="${i}" style="left:${s.x}%;top:${s.y}%"><i style="border-color:${col}">${Math.round(effOvr(p) * fit)}<em>${s.pos}</em></i><b>${esc(p.name.split(' ').pop())}</b></div>`; }).join('')}
  </div></div>
  ${selSlot && selPlayer ? `
    <div class="pos-editor-bar">
      <div class="top-edit"><span>✏️ Edit Posisi: <b>${esc(selPlayer.name)}</b> (Asli: ${selPlayer.pos})</span><div style="display:flex;gap:4px"><button class="btn sm" data-act="player" data-id="${selPlayer.id}">🪪 Card</button><button class="btn sm ghost" data-act="clearsel">✕</button></div></div>
      <div class="pos-grid-pick">${ALL_POS.map(pos => `<button data-act="setslotpos" data-pos="${pos}" class="${selSlot.pos === pos ? 'on' : ''}">${pos}</button>`).join('')}</div>
    </div>
  ` : `<p class="hint center">💡 <b>Geser pemain</b> di lapangan untuk memindah & ubah peran otomatis, atau <b>ketuk pemain</b> untuk edit posisi / lihat card.</p>`}
  <div class="legend"><span>Link-up <b>+${clamp(avgL * 1.5, 0, 3).toFixed(1)}%</b></span></div>
  <div class="eyebrow">Pemain Cadangan (${UI.sel !== null ? 'Ketuk untuk ganti ke posisi ' + selSlot.pos : 'Ketuk pemain lapangan dulu'})</div>
  <div class="list">${bench.map(p => `<button class="prow ${UI.sel !== null ? 'sel' : ''}" data-act="sub" data-id="${p.id}"><span class="num">${p.num}</span>${posBadge(p.pos)}<span class="nm"><b>${esc(p.name)}</b><small>Energi ${p.energy}%</small></span>${ovrChip(p.ovr)}</button>`).join('')}</div>`;
}

function bindPitch() {
  const pitch = $('#pitch'); if (!pitch) return; let drag = null, moved = false;
  pitch.querySelectorAll('.slot').forEach(el => {
    el.addEventListener('pointerdown', e => { e.preventDefault(); el.setPointerCapture(e.pointerId); drag = { idx: +el.dataset.idx, el }; moved = false; });
    el.addEventListener('pointermove', e => {
      if (!drag || drag.el !== el) return; moved = true;
      const r = pitch.getBoundingClientRect(), s = W.lineup.slots[drag.idx];
      s.x = clamp(Math.round((e.clientX - r.left) / r.width * 100), 8, 92);
      s.y = clamp(Math.round((e.clientY - r.top) / r.height * 100), 10, 94);
      s.pos = roleFromCoords(s.x, s.y);
      el.style.left = s.x + '%'; el.style.top = s.y + '%';
      const p = W.players[s.pid], fit = posFit(p.pos, s.pos), badge = el.querySelector('i');
      if (badge) { badge.style.borderColor = fit >= .95 ? '#38e58c' : fit >= .8 ? '#f5c542' : '#ff4d6d'; badge.innerHTML = `${Math.round(effOvr(p) * fit)}<em>${s.pos}</em>`; }
    });
    el.addEventListener('pointerup', () => {
      if (!drag || drag.el !== el) return; const idx = drag.idx; drag = null;
      if (moved) { UI.sel = idx; renderTab(); toast(`Posisi diubah ke ${W.lineup.slots[idx].pos}`); return; }
      if (UI.sel === null) { UI.sel = idx; renderTab(); }
      else if (UI.sel === idx) { UI.sel = null; renderTab(); }
      else { const a = W.lineup.slots[UI.sel], b = W.lineup.slots[idx]; [a.pid, b.pid] = [b.pid, a.pid]; UI.sel = null; renderTab(); toast('Posisi pemain ditukar.'); }
    });
  });
}

function showCoaches() {
  ensureStaff(); const cur = userClub().coach, mine = W.staff.map(id => W.coaches[id]).filter(Boolean);
  modal(`<h3>Pelatih</h3><div class="eyebrow">Pelatih yang pernah direkrut</div>
  ${mine.map(c => `<div class="coach"><div><b>${esc(c.name)}</b><span class="tag">${STYLES[c.style].n}</span><small>OVR ${c.ovr} · Suka ${FORMATIONS[c.pref].n}</small></div>${c.id === cur ? '<span class="tag">Aktif</span>' : `<button class="btn sm" data-act="usecoach" data-id="${c.id}">Gunakan</button>`}</div>`).join('')}
  <div class="eyebrow">Bursa pelatih</div>
  ${W.coachPool.map(id => { const c = W.coaches[id]; return `<div class="coach"><div><b>${esc(c.name)}</b><span class="tag">${STYLES[c.style].n}</span><small>OVR ${c.ovr} · Suka ${FORMATIONS[c.pref].n}</small></div><button class="btn sm" data-act="hire" data-id="${id}">Kontrak ${money(c.price)}</button></div>`; }).join('')}
  <button class="btn ghost wide" data-act="close">Tutup</button>`);
}

function coachRow(c, btn) { return `<div class="coach"><div><b>${esc(c.name)}</b> <span class="tag">${STYLES[c.style].n}</span><small>OVR ${c.ovr} · Suka ${FORMATIONS[c.pref].n} · Gaji ${money(c.wage)}/pekan</small></div>${btn}</div>`; }
function coachMarketHTML() {
  ensureStaff(); const cur = userClub().coach;
  return `<div class="eyebrow">Pelatih aktif</div>${coachRow(W.coaches[cur], '<span class="tag">Aktif</span>')}
  ${W.staff.filter(id => id !== cur && W.coaches[id]).map(id => coachRow(W.coaches[id], `<button class="btn sm ghost" data-act="usecoach" data-id="${id}">Gunakan</button>`)).join('')}
  <div class="eyebrow">Bursa pelatih (Dana ${money(W.budget)})</div>
  ${W.coachPool.map(id => coachRow(W.coaches[id], `<button class="btn sm" data-act="hire" data-id="${id}">Kontrak ${money(W.coaches[id].price)}</button>`)).join('')}
  <p class="hint">Pelatih baru mengubah gaya main & bonus formasi, tapi kekompakan tim turun sedikit.</p>`;
}
function tMarket() {
  const m = UI.mkMode || 'player';
  const seg = `<div class="seg" style="grid-template-columns:1fr 1fr"><button data-act="mkmode" data-v="player" class="${m === 'player' ? 'on' : ''}">⚽ Pemain</button><button data-act="mkmode" data-v="coach" class="${m === 'coach' ? 'on' : ''}">👔 Pelatih</button></div>`;
  return m === 'coach' ? windowBanner() + seg + coachMarketHTML() : seg + tMarketPlayers();
}
function marketFilteredPlayers(lid) {
  const F = { ALL: null, GK: ['GK'], DEF: ['CB', 'LB', 'RB'], MID: ['DM', 'CM', 'AM'], FWD: ['LW', 'RW', 'ST'] }, q = (UI.mkQ || '').trim().toLowerCase();
  const list = marketPlayers(lid).filter(p => (!F[UI.mkPos] || F[UI.mkPos].includes(p.pos)) && (!q || p.name.toLowerCase().includes(q) || (p.club !== 'FA' && W.clubs[p.club].name.toLowerCase().includes(q))));
  list.sort((a, b) => UI.mkSort === 'price' ? priceOf(a) - priceOf(b) : b[UI.mkSort] - a[UI.mkSort]);
  return list;
}
function marketResultsMarkup(list) {
  return list.slice(0, 40).map(p => miniPlayerCard(p, `<span style="color:var(--emerald);font-weight:800">${money(priceOf(p))}</span>`, 'mplayer')).join('') || '<p class="hint">Tidak ada pemain yang cocok.</p>';
}
function refreshMarketResults() {
  const list = marketFilteredPlayers(UI.mkLeague || W.userLeague), results = $('#marketPlayerResults'), count = $('#marketResultCount');
  if (!results) return;
  results.innerHTML = marketResultsMarkup(list);
  if (count) count.textContent = `${list.length} pemain sesuai filter`;
  paintCanvases();
}
function tMarketPlayers() {
  const lid = UI.mkLeague || W.userLeague, list = marketFilteredPlayers(lid);
  return windowBanner() + `<div class="row3"><label>Pasar<select data-act="mkleague"><option value="FA" ${lid === 'FA' ? 'selected' : ''}>Agen Bebas (murah)</option>${LEAGUES.map(l => `<option value="${l.id}" ${lid === l.id ? 'selected' : ''}>${l.name}</option>`).join('')}</select></label>
    <label>Urutkan<select data-act="mksort"><option value="ovr" ${UI.mkSort === 'ovr' ? 'selected' : ''}>Kemampuan</option><option value="pot" ${UI.mkSort === 'pot' ? 'selected' : ''}>Potensi</option><option value="price" ${UI.mkSort === 'price' ? 'selected' : ''}>Harga termurah</option></select></label></div>
  <input id="mkq" placeholder="Cari pemain atau klub..." value="${esc(UI.mkQ)}">
  <div class="chips market-position">${[['ALL', 'Semua posisi', 'Semua pemain'], ['GK', 'Kiper', 'GK'], ['DEF', 'Bek', 'CB · LB · RB'], ['MID', 'Gelandang', 'DM · CM · AM'], ['FWD', 'Penyerang', 'LW · RW · ST']].map(([k, title, detail]) => `<button data-act="mkpos" data-v="${k}" class="${UI.mkPos === k ? 'on' : ''}"><b>${title}</b><small>${detail}</small></button>`).join('')}</div>
  <div class="market-result" id="marketResultCount">${list.length} pemain sesuai filter</div>
  <div class="card-grid" id="marketPlayerResults">${marketResultsMarkup(list)}</div>`;
}

function tClub() {
  const c = userClub(), k = c.kit, co = myCoach(), fl = W.flow || { inc: 0, wages: 0 };
  return `
  <section class="card kitprev"><canvas data-jersey="${c.id}" width="180" height="210"></canvas><div>${crestTag(c.id, 90)}</div></section>
  <section class="card"><div class="eyebrow">Identitas Klub & Seragam</div>
    <label>Nama klub<input id="cname" value="${esc(c.name)}" maxlength="26"></label>
    <div class="colors">${[['c1', 'Baju', k.c1], ['c2', 'Corak', k.c2], ['shorts', 'Celana', k.shorts], ['cc1', 'Logo 1', k.cc1], ['cc2', 'Logo 2', k.cc2]].map(([key, n, v]) => `<label class="colr">${n}<input type="color" data-k="${key}" value="${v}"></label>`).join('')}</div>
    <div class="row2"><label>Corak baju<select data-k="pattern">${PATTERNS.map(([v, n]) => `<option value="${v}" ${k.pattern === v ? 'selected' : ''}>${n}</option>`).join('')}</select></label>
      <label>Bentuk logo<select data-k="crest">${CRESTS.map(([v, n]) => `<option value="${v}" ${k.crest === v ? 'selected' : ''}>${n}</option>`).join('')}</select></label></div>
    <label>Simbol logo<select data-k="icon">${ICONS.map(([v, n]) => `<option value="${v}" ${k.icon === v ? 'selected' : ''}>${n}</option>`).join('')}</select></label>
  </section>
  <section class="card"><div class="eyebrow">Pelatih & Keuangan</div><p><b>${esc(co.name)}</b> · ${STYLES[co.style].n}</p>
    <p class="hint">Dana dari laga terakhir +${money(fl.inc)} · Kalah tidak mengurangi dana</p>
    <div class="row2"><button class="btn sm ghost" data-act="coaches">Ganti Pelatih</button><button class="btn sm ghost" data-act="awards">🏅 Penghargaan Dunia</button></div></section>`;
}

function tLeague() {
  const lid = UI.lgView || W.userLeague, lg = LG(lid), sub = UI.lgSub, tm = UI.tblMode || '', tb = table(lid, tm || undefined);
  let body = '';
  if (sub === 'cups') {
    if (!W.cups) initContinentalCups();
    const renderCup = cup => {
      const rNames = ['16 Besar', 'Perempat Final', 'Semifinal', 'Final'];
      return `<section class="card"><div class="eyebrow">${esc(cup.name)}</div>
        <p class="hint">Diikuti peringkat <b>1, 2, dan 3</b> tiap liga utama ${cup.conf === 'EU' ? 'Eropa' : 'Asia'}.</p>
        ${cup.champ ? `<div class="motm"><span>🏆 Juara</span><b>${esc(W.clubs[cup.champ].name)}</b></div>` : ''}
        ${cup.rounds.map((pairs, ri) => `<div class="eyebrow">${rNames[ri] || 'Babak ' + (ri + 1)}</div>
          ${pairs.map(([h, a, hg, ag]) => `<div class="fx ${h === W.userClub || a === W.userClub ? 'me' : ''}"><span>${esc(h ? W.clubs[h].name : 'TBD')}</span><b>${hg != null ? `${hg} - ${ag}` : 'vs'}</b><span>${esc(a ? W.clubs[a].name : 'TBD')}</span></div>`).join('')}`).join('')}
      </section>`;
    };
    body = renderCup(W.cups.EU) + renderCup(W.cups.AS);
  } else if (sub === 'wc') {
    if (!W.cups) initContinentalCups();
    body = renderWC();
  } else if (sub === 'tbl') {
    body = `<div class="seg">${[['', 'Semua'], ['H', 'Kandang'], ['A', 'Tandang']].map(([k, n]) => `<button data-act="tblm" data-v="${k}" class="${tm === k ? 'on' : ''}">${n}</button>`).join('')}</div><div class="table-scroll-note">Geser tabel ke samping untuk melihat semua statistik →</div><div class="tblwrap"><table class="tbl"><thead><tr><th>#</th><th class="l">Klub</th><th title="Main">Main</th><th title="Menang">Menang</th><th title="Seri">Seri</th><th title="Kalah">Kalah</th><th title="Selisih gol">SG</th><th>Poin</th></tr></thead><tbody>
    ${tb.map((r, i) => {
      const isTop3 = !tm && !lg.level && (lg.conf === 'EU' || lg.conf === 'AS') && i < 3;
      const isPro = !tm && !!lg.parent && i < 3, isRel = !tm && !!lg.child && i >= tb.length - 3;
      const cls = [r.id === W.userClub ? 'me' : '', isTop3 ? 'cont' : '', isPro ? 'pro' : '', isRel ? 'rel' : ''].filter(Boolean).join(' ');
      const badge = tm ? '' : isTop3 ? `<span class="qbadge">Top 3 · Dunia</span>` : (!lg.level && i === 3) ? `<span class="qbadge">Piala Dunia</span>` : isPro ? `<span class="qbadge pr">Promosi</span>` : isRel ? `<span class="qbadge rl">Degradasi</span>` : '';
      return `<tr class="${cls}"><td>${i + 1}</td><td class="l">${crestTag(r.id, 20)}<span>${esc(W.clubs[r.id].name)}${badge}</span></td><td>${r.p}</td><td>${r.w}</td><td>${r.d}</td><td>${r.l}</td><td>${r.gd > 0 ? '+' + r.gd : r.gd}</td><td><b>${r.pts}</b></td></tr>`;
    }).join('')}</tbody></table></div>`;
  } else if (sub === 'fix') {
    const w = Math.min(W.week, W.fix[lid].length - 1);
    body = `<div class="eyebrow">Pekan ${w + 1}</div>${W.fix[lid][w].map(([h, a]) => `<div class="fx ${h === W.userClub || a === W.userClub ? 'me' : ''}"><span>${esc(W.clubs[h].name)}</span><b>vs</b><span>${esc(W.clubs[a].name)}</span></div>`).join('')}`;
  } else if (sub === 'scor') {
    const WT = { ST: 5, LW: 3, RW: 3, AM: 2.5, CM: 1, DM: .4, LB: .3, RB: .3, CB: .4, GK: 0 }, sc = [];
    lg.ids.forEach(cid => {
      const ros = ensureRoster(cid).map(id => W.players[id]), gf = (W.table[lid][cid] || {}).gf || 0, r = RNG(hashStr(cid + W.season + 'g')), cum = [], cnt = {}; let t = 0;
      ros.forEach(p => { t += WT[p.pos] * Math.pow(p.ovr / 70, 3); cum.push(t); });
      for (let k = 0; k < gf && t > 0; k++) { const x = r() * t, j = cum.findIndex(c => c >= x), p = ros[j < 0 ? 0 : j]; cnt[p.id] = (cnt[p.id] || 0) + 1; }
      ros.forEach(p => { const g = cid === W.userClub ? p.goals : (cnt[p.id] || 0); if (g > 0) sc.push({ p, g }); });
    });
    sc.sort((a, b) => b.g - a.g || b.p.ovr - a.p.ovr);
    body = `<div class="list">${sc.slice(0, 20).map(({ p, g }, i) => `<button class="prow" data-act="mplayer" data-id="${p.id}"><span class="num">${i + 1}</span>${posBadge(p.pos)}<span class="nm"><b>${esc(p.name)}</b><small>${esc(W.clubs[p.club].name)}</small></span><span class="price">${g} gol</span></button>`).join('') || '<p class="hint">Belum ada gol. Mainkan pekan pertama dulu.</p>'}</div>`;
  }
  return `<div class="eyebrow">Pilih liga · geser ke samping</div><div class="chips league-chips">${LEAGUES.map(l => `<button data-act="lgv" data-id="${l.id}" class="${lid === l.id ? 'on' : ''}">${l.name}</button>`).join('')}</div>
  <div class="seg" style="grid-template-columns:repeat(5,1fr)">${[['tbl', 'Klasemen'], ['fix', 'Jadwal'], ['scor', 'Top Skor'], ['cups', 'Top 3'], ['wc', 'Piala Dunia']].map(([k, n]) => `<button data-act="lgsub" data-v="${k}" class="${sub === k ? 'on' : ''}">${n}</button>`).join('')}</div>${body}`;
}

/* ===== Match, Modals & Events ===== */
let MT = null;
const hexRGB = h => { const n = parseInt(String(h).replace('#', '').padEnd(6, '0').slice(0, 6), 16) || 0; return [n >> 16, (n >> 8) & 255, n & 255]; };
const colDist = (a, b) => { const A = hexRGB(a), B = hexRGB(b); return Math.hypot(A[0] - B[0], A[1] - B[1], A[2] - B[2]); };
function awayKitOf(c) {
  const k = c.kit; if (k.away) return { ...k, ...k.away };
  const pick = ['#ffffff', '#14172b', '#ffd23f', '#31d0aa', '#ff6b81'].find(x => colDist(x, k.c1) >= 170) || '#14172b';
  const acc = colDist(k.c1, pick) >= 120 ? k.c1 : (pick === '#14172b' ? '#ffffff' : '#14172b');
  const PM = { solid: 'sash', stripes: 'hoops', hoops: 'sash', halves: 'stripes', sash: 'halves', checks: 'hoops' };
  return { ...k, c1: pick, c2: acc, shorts: acc, pattern: PM[k.pattern] || 'sash' };
}
const kitClash = (a, b) => colDist(a.c1, b.c1) < 130;
function showKitPick() {
  const uc = userClub(), pref = W.kitPref === 'away' ? 'away' : 'home';
  const card = (v, n) => `<button class="btn ${pref === v ? '' : 'ghost'}" data-act="kitpick" data-v="${v}" style="flex-direction:column;gap:6px;padding:10px"><canvas data-jk="${v}" width="150" height="172" style="width:100px;height:115px"></canvas><b>${n}</b></button>`;
  modal(`<h3>Pilih Jersey Pertandingan</h3><div class="row2">${card('home', 'Home')}${card('away', 'Away')}</div>
  <p class="hint center">Kalau warna jersey bentrok dengan lawan, lawan otomatis pakai jersey away-nya.</p>
  <button class="btn wide" data-act="kitgo">▶ Mulai Pertandingan</button>`);
  document.querySelectorAll('#modal canvas[data-jk]').forEach(cv => drawJersey(cv, { kit: cv.dataset.jk === 'away' ? awayKitOf(uc) : uc.kit, short: uc.short, name: uc.name }, () => {}));
}
function startMatch(mode) {
  const sim = makeUserSim(); if (!sim) return;
  { const uc = userClub(), ui = sim.ids[0] === W.userClub ? 0 : 1, oc = W.clubs[sim.ids[1 - ui]], uk = W.kitPref === 'away' ? awayKitOf(uc) : uc.kit; let ok = oc.kit; if (kitClash(uk, ok)) ok = awayKitOf(oc); sim.kitOv = []; sim.kitOv[ui] = uk; sim.kitOv[1 - ui] = ok; sim.captain = W.captain; sim.captains=[]; sim.captains[ui]=sim.captain; sim.captains[1-ui]=sim.lu[1-ui].slots[0]?.pid; }
  if (mode === 'sim') { sim.run(); commitUserMatch(sim); showResult(sim); renderTab(); return; }
  const ov = $('#match'); ov.classList.add('on');
  ov.innerHTML = `<div class="mh"><div class="tm">${crestTag(sim.ids[0], 30)}<b>${esc(W.clubs[sim.ids[0]].name)}</b></div><div class="sb"><b id="sc">0 - 0</b><small id="clk">0'</small></div><div class="tm r"><b>${esc(W.clubs[sim.ids[1]].name)}</b>${crestTag(sim.ids[1], 30)}</div></div>
  <div id="v3d"></div><div id="teamphoto" class="teamphoto"><b>FOTO TIM SEBELUM KICK-OFF</b><span>Kapten memimpin barisan · Bersiap untuk bertanding</span><button data-act="photoskip">Mulai sekarang</button></div><div id="carrier" class="carrier">⚽ Kick-off</div><div id="varbox" class="varbox"></div><div id="goalfx" class="goalfx">GOL!</div>
  <div class="mc"><button data-act="mpause" id="bp">Jeda</button><button data-act="mspeed" data-v="1" class="on">1x</button><button data-act="mspeed" data-v="2">2x</button><button data-act="mspeed" data-v="4">4x</button><button data-act="mtactic">⚙ Taktik</button><button data-act="msub" id="msubbtn">🔁 Ganti (0/5)</button><button data-act="msound" id="snd">${SFX.on ? '🔊' : '🔇'}</button><button data-act="mcam" id="mcam">📷 Siaran</button><button data-act="mskip">Lewati</button></div>
  <ul id="comm" class="comm"></ul>`; paintCanvases(ov);
  let m3; try { m3 = new Match3D($('#v3d'), sim); } catch (e) { m3 = null; }
  MT = { sim, m3, speed: 1, paused: true, t: null, subs: 0, photo: true };
  SFX.init(); SFX.resume(); SFX.whistle(1);
  if (m3) {
    m3.onCarrier = o => { const e = $('#carrier'); if (e) e.textContent = '⚽ ' + o.p.num + ' ' + o.p.name; };
    m3.hook = (k,e) => { if(k==='goal')SFX.goal(); else if(k==='var'||k==='varcancel'){SFX.varBeep();const v=$('#varbox');if(v){v.innerHTML='<b>VAR</b><span>'+esc(e&&e.text||'Memeriksa keputusan gol...')+'</span>';v.classList.add('on')}} else if(k==='varcheck'){SFX.varBeep();const v=$('#varbox');if(v){v.innerHTML='<b>VAR</b><span>'+esc(e.text)+'</span>';v.classList.add('on');setTimeout(()=>v.classList.remove('on'),2600)}} else if(k==='incident'){if(e&&e.type==='injury'&&m3)m3.excite=.55} else if(k==='varend'){const v=$('#varbox');if(v)v.classList.remove('on')} }; m3.startTeamPhoto();
    m3.onGoal = e => { const f=$('#goalfx'),p=W.players[e.pid],a=e.assistPid&&W.players[e.assistPid]; if(f){f.innerHTML='<span class="goal-label">'+(e.ownGoal?'GOL BUNUH DIRI':'GOL!')+'</span><span class="goal-scorer">'+esc(p?p.name:'Pemain')+'</span>'+(e.ownGoal?'<span class="goal-assist">Gol bunuh diri</span>':a?'<span class="goal-assist">Assist: '+esc(a.name)+'</span>':e.setPiece==='penalty'?'<span class="goal-assist">Tendangan penalti</span>':e.setPiece==='freekick'?'<span class="goal-assist">Tendangan bebas langsung</span>':'<span class="goal-assist">Tanpa assist</span>');f.classList.add('on');setTimeout(()=>f.classList.remove('on'),2600)} };
  }
  const tick = () => {
    if (!MT || MT.paused || MT.ht) return;
    if (MT.m3 && MT.m3.busy() && MT.speed < 4) { MT.t = setTimeout(tick, 110); return; }
    const evs = sim.step(); $('#sc').textContent = `${sim.sc[0]} - ${sim.sc[1]}`; $('#clk').textContent = `${sim.min}'`;
    if (MT.m3) MT.m3.onMinute(evs, sim.lastPoss || 0);
    evs.forEach(e => { const li = document.createElement('li'); li.className = e.type; li.textContent = `${e.min}' ${e.text}`; $('#comm').prepend(li); });
    if (sim.min >= 45 && sim.min < 90 && !MT.htDone) { MT.htDone = true; MT.ht = true; SFX.whistle(2); halfTime(sim); return; }
    if (sim.min >= 90) { SFX.whistle(3); setTimeout(endMatch, 800); return; }
    MT.t = setTimeout(tick, Math.round(650 / MT.speed));
  };
  MT.tick = tick; MT.t = setTimeout(()=>{const ph=$("#teamphoto");if(ph)ph.classList.add('on');MT.photoTimeout=setTimeout(()=>{if(!MT)return;MT.photo=false;MT.paused=false;if(MT.m3)MT.m3.endTeamPhoto();if(ph)ph.classList.remove('on');SFX.whistle(1);MT.tick()},2600)},250);
}
function halfTime(sim) {
  const ov = $('#match'), old = $('#htbox'); if (old) old.remove();
  const gl = sim.ev.filter(e => e.type === 'goal').map(e => `<span>${e.min}' ${esc(e.text)}</span>`).join('') || '<span>Belum ada gol</span>';
  const el = document.createElement('div'); el.id = 'htbox';
  el.style.cssText = 'position:absolute;left:50%;top:30%;transform:translateX(-50%);z-index:20;width:min(92%,340px);background:rgba(12,18,40,.95);border:2px solid #f5c542;border-radius:16px;padding:14px;text-align:center;color:#fff';
  el.innerHTML = `<div style="font-size:12px;letter-spacing:2px;color:#f5c542;font-weight:800">⏸ TURUN MINUM · 45'</div>
    <div style="font-size:26px;font-weight:900;margin:6px 0">${esc(W.clubs[sim.ids[0]].short)} ${sim.sc[0]} - ${sim.sc[1]} ${esc(W.clubs[sim.ids[1]].short)}</div>
    <div style="display:flex;flex-direction:column;gap:2px;font-size:12px;opacity:.85;margin-bottom:10px">${gl}</div>
    <div style="display:flex;gap:8px;justify-content:center"><button class="btn ghost" data-act="msub">🔁 Atur Pergantian</button><button class="btn" data-act="mhtgo">▶ Babak 2</button></div>`;
  ov.appendChild(el);
  const c = $('#clk'); if (c) c.textContent = 'HT';
  const li = document.createElement('li'); li.className = 'info'; li.textContent = `45' Peluit panjang — turun minum.`; $('#comm').prepend(li);
}
function endMatch() { if (!MT) return; const sim = MT.sim; clearTimeout(MT.t); if (MT.m3) MT.m3.dispose(); MT = null; $('#match').classList.remove('on'); $('#match').innerHTML = ''; commitUserMatch(sim); showResult(sim); renderTab(); }
function skipMatch() { if (!MT) return; while (MT.sim.min < 90) MT.sim.step(); endMatch(); }
function mvpOf(sim, rts) {
  let best = null;
  Object.keys(rts).forEach(id => { const p = W.players[id]; if (!p) return; const g = sim.ev.filter(e => e.pid === id && e.type === 'goal' && !e.ownGoal).length; const sc = rts[id] + g * .01; if (!best || sc > best.sc) best = { pid: id, r: rts[id], sc }; });
  return best && { pid: best.pid, r: best.r };
}
function mvpJersey(kit) {
  const a = kit.c1 || '#1d4ed8', b = kit.c2 || '#ffffff';
  if (kit.pattern === 'stripes') return `repeating-linear-gradient(90deg,${a} 0 14.28%,${b} 14.28% 28.56%)`;
  if (kit.pattern === 'hoops') return `repeating-linear-gradient(0deg,${a} 0 14.28%,${b} 14.28% 28.56%)`;
  if (kit.pattern === 'halves') return `linear-gradient(90deg,${a} 0 50%,${b} 50% 100%)`;
  if (kit.pattern === 'sash') return `linear-gradient(135deg,${a} 0 35%,${b} 35% 63%,${a} 63% 100%)`;
  if (kit.pattern === 'checks') return `repeating-conic-gradient(${b} 0 25%,${a} 0 50%) 50% / 10px 10px`;
  return a;
}
function playMvp(pid, rt) {
  const p = W.players[pid]; if (!p) return;
  const c = W.clubs[p.club] || userClub(), k = c.kit, id = 'mv' + Date.now() % 100000;
  const old = document.getElementById('cer'); if (old) old.remove();
  const el = document.createElement('div'); el.id = 'cer'; el.className = 'cer mvp';
  const conf = Array.from({ length: 40 }, (_, i) => `<i style="left:${Math.random() * 100}%;--d:${(Math.random() * 3).toFixed(2)}s;--t:${(2.6 + Math.random() * 2).toFixed(2)}s;background:${['#ffe27a', '#fff', k.c1, '#38e58c', '#4cc9f0'][i % 5]}"></i>`).join('');
  const reporters = ['#d9485f','#2676bf','#e6a52e','#45a879'].map((color, i) => `<div class="press-person" style="--px:${[7,26,72,90][i]}%;--pd:${(i*.37).toFixed(2)}s;--ps:${i%2?.72:.84};--press:${color};--skin:${SKINS[(i+2)%SKINS.length]}"><div class="press-head"></div><div class="press-body"></div><div class="press-leg l"></div><div class="press-leg r"></div><div class="press-camera"></div><div class="press-flash"></div><small class="press-tag">MEDIA</small></div>`).join('');
  const jersey = mvpJersey(k);
  el.innerHTML = `<div class="cer-sky"></div><div class="cer-rays"></div>${conf}
    <div class="cer-title"><small>MVP PERTANDINGAN</small><h2>${esc(p.name)}</h2><p>${esc(c.name)} · ${p.pos} · Rating <b style="color:#ffe27a">${rt.toFixed(1)}</b></p></div>
    <div class="cer-team solo"><div class="cp big" style="--i:0;--jc:${k.c1};--jersey:${jersey};--sk:${p.skin || SKINS[1]};--sh:${k.shorts}"><b class="h"><i class="brow l"></i><i class="brow r"></i><i class="eye l"></i><i class="eye r"></i><i class="nose"></i><i class="smile"></i></b><b class="bd"></b><b class="a l"></b><b class="a r"></b><b class="g l"></b><b class="g r"></b></div></div>
    <div class="cer-trophy mv" style="--glow:#ffe27a">${trophySVG('MVP', id)}</div><div class="cer-press">${reporters}</div><div class="cer-grass"></div>
    <button class="btn cer-x" data-act="cerclose">Lanjut</button>`;
  document.body.appendChild(el);
  try { SFX.init(); SFX.resume(); SFX.goal(); } catch (e) {}
}
function showResult(sim) {
  const [h, a] = sim.ids, [hg, ag] = sim.sc, isH = h === W.userClub, us = isH ? hg : ag, th = isH ? ag : hg, res = us > th ? 'W' : us === th ? 'D' : 'L';
  const L = W.last || {}, rts = L.rts || {}, mvp = L.mvp, lid = W.userLeague, tb = table(lid);
  const pos = tb.findIndex(r => r.id === W.userClub) + 1, prev = W.prevPos || pos, d = prev - pos;
  const lo = clamp(pos - 3, 0, Math.max(0, tb.length - 5)), rows = tb.slice(lo, lo + 5);
  const gain = (W.flow && W.flow.inc) || 0;
  const mine = sim.lu[isH ? 0 : 1].slots.map(s => W.players[s.pid]).filter(Boolean).sort((x, y) => (rts[y.id] || 0) - (rts[x.id] || 0));
  const rc = v => v >= 8 ? '#38e58c' : v >= 7 ? '#a6e05a' : v >= 6.3 ? '#f5c542' : '#ff9f43';
  const mp = mvp && W.players[mvp.pid];
  modal(`<h3>${res === 'W' ? 'Kemenangan!' : res === 'D' ? 'Hasil Seri' : 'Kekalahan'}</h3>
  <div class="score"><span>${esc(W.clubs[h].name)}</span><b class="${res}">${hg} - ${ag}</b><span>${esc(W.clubs[a].name)}</span></div>
  <div class="bubble">💰 ${gain > 0 ? 'Dana masuk <b>+' + money(gain) + '</b>' : 'Kalah: dana <b>tidak berkurang</b>'} · Saldo ${money(W.budget)}</div>
  <div class="eyebrow">Klasemen Terbaru · ${esc(LG(lid).name)}</div>
  <div class="tblwrap"><table class="tbl"><thead><tr><th>#</th><th class="l">Klub</th><th>M</th><th>SG</th><th>Poin</th></tr></thead><tbody>${rows.map((r, i) => { const gd = r.gf - r.ga; return `<tr class="${r.id === W.userClub ? 'me' : ''}"><td>${lo + i + 1}</td><td class="l">${crestTag(r.id, 18)}<span>${esc(W.clubs[r.id].name)}</span></td><td>${r.p}</td><td>${gd > 0 ? '+' + gd : gd}</td><td><b>${r.pts}</b></td></tr>`; }).join('')}</tbody></table></div>
  <p class="hint center">Posisi kamu: <b>${pos}</b> ${d > 0 ? '<span style="color:#38e58c">▲ naik ' + d + '</span>' : d < 0 ? '<span style="color:#ff4d6d">▼ turun ' + (-d) + '</span>' : '— tetap'}</p>
  ${mp ? `<div class="motm"><span>🏅 MVP Pertandingan</span><b>${esc(mp.name)} · ${mvp.r.toFixed(1)}</b></div><button class="btn wide ghost" data-act="mvpcer">🏆 Angkat Penghargaan MVP</button>` : ''}
  <div class="eyebrow">Rating Pemain</div>
  <div class="list">${mine.map(p => `<div class="prow"><span class="num">${p.num}</span>${posBadge(p.pos)}<span class="nm"><b>${esc(p.name)}${mvp && mvp.pid === p.id ? ' 🏅' : ''}</b></span><span class="ovr" style="background:${rc(rts[p.id] || 6)}">${(rts[p.id] || 6).toFixed(1)}</span></div>`).join('')}</div>
  <div class="evs">${sim.ev.map(e => `<span>${e.min}' ${esc(e.text)}</span>`).join('') || '<span class="hint">Tanpa kejadian penting</span>'}</div>
  <button class="btn wide" data-act="afterresult">Lanjut</button>`);
  if (mp && mp.club === W.userClub) setTimeout(() => { if ($('#modal').classList.contains('on')) playMvp(mvp.pid, mvp.r); }, 700);
}

function showSubs() {
  if (!MT) return;
  MT.paused = true; clearTimeout(MT.t);
  const bp = $('#bp'); if (bp) bp.textContent = 'Lanjut';
  const si = MT.sim.ids[0] === W.userClub ? 0 : 1;
  const slots = MT.sim.lu[si].slots;
  const onPitch = new Set(slots.map(s => s.pid));
  const subbedOut = MT.sim.subbedOut || new Set();

  // Hanya tampilkan pemain cadangan yang belum pernah bermain/diganti keluar
  const bench = W.rosters[W.userClub]
    .filter(id => !onPitch.has(id) && !subbedOut.has(id) && !W.players[id].inj)
    .map(id => W.players[id])
    .sort((a, b) => b.ovr - a.ovr);

  const out = UI.subOut;
  modal(`<h3>🔁 Pergantian Pemain</h3>
    <p class="hint">Menit ${MT.sim.min}' · Sisa <b>${5 - MT.subs}</b> pergantian. Pemain yang sudah keluar tidak dapat masuk kembali.</p>
    <div class="eyebrow">Di Lapangan</div>
    <div class="list">${slots.map((s, i) => {
      const p = W.players[s.pid];
      return `<button class="prow ${out === i ? 'sel' : ''}" data-act="subout" data-i="${i}">
        <span class="num">${p.num}</span>${posBadge(s.pos)}
        <span class="nm"><b>${esc(p.name)}</b><small>Stamina ${Math.round(p.energy)}%</small></span>${ovrChip(p.ovr)}
      </button>`;
    }).join('')}</div>
    <div class="eyebrow">Bangku Cadangan ${out != null ? '— ketuk untuk masuk' : ''}</div>
    <div class="list">${bench.map(p => `<button class="prow" data-act="subin" data-id="${p.id}">
      <span class="num">${p.num}</span>${posBadge(p.pos)}
      <span class="nm"><b>${esc(p.name)}</b><small>Stamina ${Math.round(p.energy)}%</small></span>${ovrChip(p.ovr)}
    </button>`).join('') || '<p class="hint">Tidak ada pemain cadangan tersedia.</p>'}</div>
    ${subbedOut.size ? `<p class="hint">Sudah diganti keluar: ${[...subbedOut].map(id => esc(W.players[id].name)).join(', ')}</p>` : ''}
    <button class="btn wide" data-act="subclose">Lanjutkan Laga</button>`);
}

function doSub(pid) {
  if (!MT) return;
  if (MT.subs >= 5) { toast('Maksimal 5 pergantian.'); return; }
  if (MT.sim.subbedOut.has(pid)) { toast('Pemain yang sudah diganti tidak bisa masuk kembali.'); return; }
  const si = MT.sim.ids[0] === W.userClub ? 0 : 1;
  const slot = MT.sim.lu[si].slots[UI.subOut];
  const old = W.players[slot.pid], nw = W.players[pid];

  MT.sim.subbedOut.add(old.id); // Kunci pemain yang ditarik keluar
  slot.pid = pid;
  MT.subs++;
  UI.subOut = null;
  MT.sim.refresh();
  if (MT.m3) MT.m3.swap(si, slot, nw);

  const li = document.createElement('li');
  li.className = 'goal';
  li.textContent = `${MT.sim.min}' 🔁 ${old.name} keluar, ${nw.name} masuk.`;
  $('#comm').prepend(li);
  const b = $('#msubbtn'); if (b) b.textContent = `🔁 Ganti (${MT.subs}/5)`;
  showSubs();
}
function showMenu() { modal(`<h3>Menu</h3>${slotsHTML(true)}<div class="col"><button class="btn ghost wide" data-act="awards">🏅 Penghargaan Dunia</button><button class="btn ghost wide" data-act="howto">Cara Bermain</button><button class="btn danger wide" data-act="toLobby">Keluar ke Lobi</button><button class="btn ghost wide" data-act="close">Tutup</button></div>`); }
function showHowTo() { modal(`<h3>Cara Bermain</h3><p class="hint">1. Ketuk card pemain di Skuad atau Transfer untuk melihat detail FUT Card mewah.<br>2. Geser pemain di tab Line-Up untuk ubah posisi otomatis.<br>3. Top 3 Liga 1 lolos ke Piala Champions Eropa/Asia.<br>4. 3 tim terbawah Liga 1 degradasi ke Liga 2 & 3 teratas Liga 2 promosi.</p><button class="btn wide" data-act="close">Mengerti</button>`); }
function showAwards() {
  const latest = (W.awards || []).slice().reverse()[0]?.world;
  modal(`<h3>🏅 Penghargaan Dunia</h3>
  ${latest ? `
    <div class="aw"><div><b>🏆 ${esc(latest.bestClub.name)}</b><small>Klub Terbaik Dunia (${esc(latest.bestClub.league)})</small></div></div>
    <div class="aw"><div><b>👔 ${esc(latest.bestCoach.name)}</b><small>Pelatih Terbaik Dunia · ${esc(latest.bestCoach.club)}</small></div></div>
    <div class="aw"><div><b>🌟 ${esc(latest.ballonDor.name)}</b><small>Pemain Terbaik Dunia · ${esc(latest.ballonDor.club)}</small></div></div>
    <div class="aw"><div><b>🚀 ${esc(latest.bestYoung.name)}</b><small>Pemain Muda Terbaik U-21 · ${esc(latest.bestYoung.club)}</small></div></div>
    ${latest.positions.map(x => `<div class="aw"><div><b>${esc(x.player.name)}</b><small>${esc(x.label)} · ${esc(x.player.club)}</small></div></div>`).join('')}
  ` : '<p class="hint">Penghargaan dunia diumumkan setiap akhir musim.</p>'}
  <button class="btn ghost wide" data-act="close">Tutup</button>`);
}
function showNewChar() {
  UI.nc = { name: '', pos: 'ST', age: 19, skin: SKINS[1], hair: HAIRS[0] };
  modal(`<h3>Buat Karakter Sendiri</h3><label>Nama<input id="ncname" maxlength="24"></label>
  <div class="row2"><label>Posisi<select id="ncpos">${ALL_POS.map(p => `<option>${p}</option>`).join('')}</select></label>
  <label>Usia<input id="ncage" type="number" min="16" max="35" value="19"></label></div>
  <div class="row2"><button class="btn" data-act="mkchar">Buat</button><button class="btn ghost" data-act="close">Batal</button></div>`);
}
function showNego(pid) {
  const p=W.players[pid],ask=priceOf(p),min=Math.max(1e4,Math.round(ask*.5/1e4)*1e4),max=Math.max(ask,Math.round(ask*1.5/1e4)*1e4);
  UI.offer=clamp(UI.offer||ask,min,max);UI.deal=UI.deal||{years:playerContractYears(p),starter:false};
  const res=UI.negoRes,years=Number(UI.deal.years)||playerContractYears(p),starter=!!UI.deal.starter,trust=recruitmentConfidence(p,years,starter);
  const msg=res?'<div class="bubble">'+esc(res.msg)+'</div>':'';
  const yearOptions=Array.from({length:5},(_,i)=>i+1).map(n=>'<option value="'+n+'" '+(years===n?'selected':'')+'>'+n+' musim</option>').join('');
  const sign=res&&res.status==='accept'?'<button class="btn" data-act="sign" data-id="'+esc(p.id)+'">'+(res.playerRejected?'Tawarkan ulang kontrak':'Tawarkan kontrak')+'</button>':'<button class="btn" data-act="sendoff" data-id="'+esc(p.id)+'">Ajukan biaya transfer</button>';
  modal('<h3>Negosiasi Transfer</h3><p><b>'+esc(p.name)+'</b> ('+esc(p.pos)+', OVR '+p.ovr+') · Harga '+money(ask)+'</p>'+msg+
    '<label>Biaya transfer: <b id="offv">'+money(UI.offer)+'</b><input type="range" id="offr" min="'+min+'" max="'+max+'" step="10000" value="'+UI.offer+'"></label>'+
    '<div class="row2"><label>Durasi kontrak<select id="dealYears">'+yearOptions+'</select></label><label class="deal-promise"><input id="dealStarter" type="checkbox" '+(starter?'checked':'')+'> Janjikan posisi starter</label></div>'+
    '<div class="trust-meter"><div><span>Keyakinan pemain</span><b>'+trust+'%</b></div><i><span style="width:'+trust+'%"></span></i><small>'+(starter?'Janji starter aktif · peluang persetujuan meningkat':'Tambahkan janji starter untuk meyakinkan pemain')+'</small></div>'+
    '<div class="row2">'+sign+'<button class="btn ghost" data-act="close">Batal</button></div>');
}

document.addEventListener('click', e => {
  const el = e.target.closest('[data-act]'); if (!el) return; const a = el.dataset.act;
  if (a === 'themeToggle') setTheme(getTheme()==='light'?'dark':'light',true);
  else if (a === 'lobbynew') renderStart();
  else if (a === 'lobbyload') { const n=SLOTS.find(i=>slotInfo(i));if(loadAutoCareer()||(n&&load(n))){renderGame();toast('Karier dimuat dari autosave.');} }
  else if (a === 'lobby') renderLobby();
  else if (a === 'toLobby') { closeModal(); W = null; renderLobby(); }
  else if (a === 'pickleague') { UI.mgr = $('#mgr').value; UI.startLeague = el.dataset.id; renderStart(); }
  else if (a === 'pickclub') { const managerName=$('#mgr').value.trim() || 'Manajer'; newGame(managerName,el.dataset.id); showContractSigning({kind:'manager',manager:managerName,clubId:el.dataset.id,years:W.managerContract.years},()=>renderGame()); }
  else if (a === 'loadslot') { if (load(+el.dataset.n)) { closeModal(); renderGame(); toast('Data dimuat.'); } }
  else if (a === 'saveslot') { if (save(+el.dataset.n)) { toast('Tersimpan di Slot ' + el.dataset.n); showMenu(); } }
  else if (a === 'tab') { UI.tab = el.dataset.t; UI.sel = null; renderTab(); }
  else if (a === 'ment') { W.ment = +el.dataset.v; renderTab(); }
  else if (a === 'play3d') showKitPick();
  else if (a === 'kitpick') { W.kitPref = el.dataset.v; showKitPick(); }
  else if (a === 'kitgo') { closeModal(); startMatch('3d'); }
  else if (a === 'playsim') startMatch('sim');
  else if (a === 'mpause') { MT.paused = !MT.paused; $('#bp').textContent = MT.paused ? 'Lanjut' : 'Jeda'; if (!MT.paused) { clearTimeout(MT.t); MT.tick(); } }
  else if (a === 'mspeed') { MT.speed = +el.dataset.v; document.querySelectorAll('.mc button[data-act=mspeed]').forEach(b => b.classList.toggle('on', b === el)); }
  else if (a === 'mcam') { if (MT && MT.m3) { const N = ['Siaran', 'Atas', 'Dekat', 'Gawang']; MT.m3.camMode = ((MT.m3.camMode | 0) + 1) % 4; $('#mcam').textContent = '📷 ' + N[MT.m3.camMode]; } }
  else if (a === 'mhtgo') { const h = $('#htbox'); if (h) h.remove(); if (MT) { MT.ht = false; MT.paused = false; const bp = $('#bp'); if (bp) bp.textContent = 'Jeda'; $('#clk').textContent = `${MT.sim.min}'`; if (MT.m3) { MT.m3.swapEnds = !MT.m3.swapEnds; MT.m3.resetKick(1,true); MT.m3.koreo(); } SFX.whistle(1); clearTimeout(MT.t); MT.tick(); } }
  else if (a === 'mtactic') {if(MT){MT.paused=true;clearTimeout(MT.t);const bp=$('#bp');if(bp)bp.textContent='Lanjut';const si=MT.sim.ids[0]===W.userClub?0:1,cur=MT.sim.tactic[si];modal('<h3>⚙ Taktik Pertandingan</h3><p class=hint>Atur pendekatan tim. Perubahan langsung memengaruhi kekuatan serangan.</p><div class=col>'+[-1,0,1].map((v,i)=>'<button class=btn '+(cur===v?'':'ghost')+' data-act=tacticset data-v='+v+'>'+['Bertahan','Seimbang','Menyerang'][i]+'</button>').join('')+'</div>');}}
  else if (a === 'photoskip') { const ph=$("#teamphoto");if(ph)ph.classList.remove('on');if(MT){MT.photo=false;MT.paused=false;clearTimeout(MT.t);clearTimeout(MT.photoTimeout);if(MT.m3)MT.m3.endTeamPhoto();SFX.whistle(1);MT.tick();} }
  else if (a === 'tacticset') {if(MT){const si=MT.sim.ids[0]===W.userClub?0:1;MT.sim.setTactic(si,Number(el.dataset.v));const names=['Bertahan','Seimbang','Menyerang'];const li=document.createElement('li');li.className='info';li.textContent=MT.sim.min+' menit · Taktik diubah: '+names[Number(el.dataset.v)+1]+'.';$("#comm").prepend(li);closeModal();MT.paused=false;clearTimeout(MT.t);MT.tick();}}
  else if (a === 'captain') {W.captain=el.dataset.id;closeModal();renderTab();toast(W.players[W.captain].name+' menjadi kapten tim.');}
  else if (a === 'mskip') skipMatch();
  else if (a === 'msound') { const on = SFX.toggle(); $('#snd').textContent = on ? '🔊' : '🔇'; }
  else if (a === 'afterresult') closeModal();
  else if (a === 'posf') { UI.posF = el.dataset.v; renderTab(); }
  else if (a === 'player' || a === 'mplayer' || a === 'acplayer') { modal(playerCard(W.players[el.dataset.id], a !== 'mplayer')); }
  else if (a === 'sqv') { UI.sqv = el.dataset.v; UI.sel = null; renderTab(); }
  else if (a === 'toac') { const er = toAcademy(el.dataset.id); if (er) toast(er); else { closeModal(); renderTab(); } }
  else if (a === 'promote') { const er = fromAcademy(el.dataset.id); if (er) toast(er); else { closeModal(); renderTab(); } }
  else if (a === 'relacad') { releaseAcademy(el.dataset.id); closeModal(); renderTab(); }
  else if (a === 'nego') { UI.negoRes = null; UI.offer = null; UI.deal = null; showNego(el.dataset.id); }
  else if (a === 'sendoff') { UI.negoRes = negotiate(el.dataset.id, UI.offer); if (UI.negoRes.counter) UI.offer = UI.negoRes.counter; showNego(el.dataset.id); }
  else if (a === 'sign') { const pid=el.dataset.id,p=W.players[pid],deal=UI.deal||{years:playerContractYears(p),starter:false},trust=recruitmentConfidence(p,deal.years,deal.starter);if(Math.random()*100>trust){UI.negoRes.playerRejected=true;UI.negoRes.msg='Pemain masih ragu ('+trust+'% keyakinan). Perpanjang kontrak atau janjikan posisi starter untuk meyakinkannya.';showNego(pid);return}const er=buyPlayer(pid,UI.negoRes.price,deal.years,deal.starter);if(er)toast(er);else{closeModal();showContractSigning({kind:'player',playerId:pid,clubId:W.userClub,years:p.contract.years},()=>{renderTab();toast('Pemain resmi bergabung dengan '+userClub().name+'!')});} }
  else if (a === 'newchar') showNewChar();
  else if (a === 'mkchar') { const o = UI.nc; o.name = $('#ncname').value; o.pos = $('#ncpos').value; o.age = $('#ncage').value; const er = createPlayer(o); if (er) toast(er); else { closeModal(); renderTab(); } }
  else if (a === 'sell') showSellPlayer(el.dataset.id);
  else if (a === 'sellconfirm') { const pid=el.dataset.id,dest=el.dataset.club,fee=Number(el.dataset.fee),p=W.players[pid],playerName=p.name,club=W.clubs[dest],er=sellPlayer(pid,dest,fee);if(er)toast(er);else{UI.saleOffers=null;UI.salePid=null;closeModal();renderTab();modal('<h3>Tawaran diterima</h3><div class=bubble>'+esc(playerName)+' dijual ke <b>'+esc(club.name)+'</b> seharga <b>'+money(fee)+'</b>. Pemain sudah masuk ke skuad '+esc(club.name)+'.</div><button class="btn wide" data-act="close">Lanjut</button>');} }
  else if (a === 'autolineup') { W.lineup = autoLineup(W.userClub, W.lineup.form, W.lineup.slots); UI.sel = null; renderTab(); }
  else if (a === 'clearsel') { UI.sel = null; renderTab(); }
  else if (a === 'setslotpos') { if (UI.sel !== null) { W.lineup.slots[UI.sel].pos = el.dataset.pos; renderTab(); } }
  else if (a === 'sub') { if (UI.sel === null) { toast('Ketuk pemain di lapangan dulu.'); return; } W.lineup.slots[UI.sel].pid = el.dataset.id; UI.sel = null; renderTab(); }
  else if (a === 'coaches') showCoaches();
  else if (a === 'hire') { const er = hireCoach(el.dataset.id); if (er) toast(er); else { closeModal(); renderTab(); } }
  else if (a === 'usecoach') { switchCoach(el.dataset.id); closeModal(); renderTab(); }
  else if (a === 'mkpos') { UI.mkPos = el.dataset.v; renderTab(); }
  else if (a === 'lgv') { UI.lgView = el.dataset.id; renderTab(); }
  else if (a === 'tblm') { UI.tblMode = el.dataset.v; renderTab(); }
  else if (a === 'lgsub') { UI.lgSub = el.dataset.v; renderTab(); }
  else if (a === 'mkmode') { UI.mkMode = el.dataset.v; renderTab(); }
  else if (a === 'msub') showSubs();
  else if (a === 'subout') { UI.subOut = +el.dataset.i; showSubs(); }
  else if (a === 'subin') { if (UI.subOut == null) { toast('Pilih pemain yang keluar dulu.'); return; } doSub(el.dataset.id); }
  else if (a === 'subclose') { UI.subOut = null; closeModal(); if (MT) { MT.paused = false; const bp = $('#bp'); if (bp) bp.textContent = 'Jeda'; clearTimeout(MT.t); MT.tick(); } }
  else if (a === 'cer') playCer(el.dataset.v);
  else if (a === 'mvpcer') { const m = W.last && W.last.mvp; if (m) playMvp(m.pid, m.r); }
  else if (a === 'cerclose') { const e = document.getElementById('cer'); if (e) e.remove(); }
  else if (a === 'contractdone') { if(window.__kfmContractStop){window.__kfmContractStop();delete window.__kfmContractStop} const c=document.getElementById('contractScene');if(c)c.remove();const done=window.__kfmContractDone;delete window.__kfmContractDone;if(typeof done==='function')done(); }
  else if (a === 'menu') showMenu();
  else if (a === 'howto') showHowTo();
  else if (a === 'awards') showAwards();
  else if (a === 'newseason') { newSeason(); renderTab(); }
  else if (a === 'close') closeModal();
});
document.addEventListener('change', e => {
  const t = e.target, a = t.dataset.act;
  if(t.id==='dealYears'||t.id==='dealStarter'){UI.deal=UI.deal||{years:3,starter:false};if(t.id==='dealYears')UI.deal.years=Number(t.value);else UI.deal.starter=t.checked;const id=$('#modal [data-act=sign]')?.dataset.id||$('#modal [data-act=sendoff]')?.dataset.id;if(id)showNego(id);}
  else if (a === 'form') { setFormation(t.value); UI.sel = null; renderTab(); }
  else if (a === 'mkleague') { UI.mkLeague = t.value; renderTab(); }
  else if (a === 'mksort') { UI.mkSort = t.value; renderTab(); }
  else if (t.dataset.k) { userClub().kit[t.dataset.k] = t.value; if (['cc1','cc2','crest','icon'].includes(t.dataset.k)) userClub().kit.cx = 1; paintCanvases(); }
});
document.addEventListener('input', e => {
  const t = e.target;
  if (t.id === 'mkq') { UI.mkQ = t.value; refreshMarketResults(); }
  else if (t.id === 'cname') { const v = t.value.trim().slice(0, 26); if (v) { userClub().name = v; $('#top .tt b').textContent = v; } }
  else if (t.id === 'rn') renamePlayer(t.dataset.pid, t.value);
  else if (t.id === 'offr') { UI.offer = +t.value; $('#offv').textContent = money(UI.offer); }
  else if (t.dataset.k) { userClub().kit[t.dataset.k] = t.value; if (['cc1','cc2','crest','icon'].includes(t.dataset.k)) userClub().kit.cx = 1; paintCanvases(); }
});

(function initIntro() {
  const introEl = $('#intro'), goalEl = $('#introGoal'), btn = $('#enterLobbyBtn');
  setTimeout(() => { if (goalEl) goalEl.classList.add('net-hit'); SFX.init(); SFX.goal(); }, 2050);
  const goLobby = () => { if (!introEl || introEl.classList.contains('hide')) return; introEl.classList.add('hide'); setTimeout(() => introEl.remove(), 600); };
  if (btn) btn.addEventListener('click', goLobby);
  setTimeout(goLobby, 4200);
})();

if (loadAutoCareer()) { renderGame(); toast("Karier dipulihkan dari autosave."); }
else if (KFM_CAREER_BOOT && KFM_CAREER_BOOT.clubName) {
  const normalizeClub = value => LKEY(value).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z0-9]/g, '');
  const targetName = normalizeClub(KFM_CAREER_BOOT.clubName);
  const bootLeague = LEAGUES.find(l => l.clubs.some(n => normalizeClub(n) === targetName));
  if (bootLeague) {
    const bootIndex = bootLeague.clubs.findIndex(n => normalizeClub(n) === targetName);
    const bootClubId = bootLeague.id + '_' + bootIndex;
    newGame(KFM_CAREER_BOOT.managerName || 'Coach', bootClubId);
    (KFM_CAREER_BOOT.promotedPlayers || []).forEach(youth => {
      const p = genPlayer(RNG(hashStr('promoted-' + youth.id)), youth.position, Number(youth.overall), 'IDN');
      p.name = youth.name; p.age = Number(youth.age); p.ovr = Number(youth.overall); p.pot = Number(youth.potential); p.club = bootClubId;
      W.players[p.id] = p; W.rosters[bootClubId].push(p.id);
    });
    W.lineup = autoLineup(bootClubId, W.coaches[W.clubs[bootClubId].coach].pref);
    UI.startLeague = bootLeague.id;
    const intro = $('#intro'); if (intro) { intro.classList.add('hide'); setTimeout(() => intro.remove(), 450); }
    renderGame();
  } else { renderLobby(); toast('Klub karier tidak ditemukan di data pertandingan.'); }
} else { renderLobby(); }
</script>
</body>
</html>
