@extends('layouts.app')

@section('styles')
<style>
    :root {
      --gold: #c9933a;
      --gold-light: #f0b866;
      --gold-pale: #e8c97a;
      --ember: #ff4b1f;
      --ember-deep: #b22a00;
      --cream: #f5e9d0;
      --smoke: #1a1208;
      --char: #0d0a05;
      --ash: #2a1f10;
      --spice: #7a3a00;
      --saffron: #ff9f00;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }

    body {
      background: var(--char);
      color: var(--cream);
      font-family: 'Rajdhani', sans-serif;
      overflow-x: hidden;
      cursor: none;
    }

    /* Custom Cursor */
    .cursor {
      width: 12px; height: 12px;
      background: var(--gold);
      border-radius: 50%;
      position: fixed; top: 0; left: 0;
      pointer-events: none;
      z-index: 9999;
      transform: translate(-50%, -50%);
      transition: width 0.2s, height 0.2s, background 0.2s;
      mix-blend-mode: difference;
    }
    .cursor-ring {
      width: 40px; height: 40px;
      border: 1.5px solid var(--gold);
      border-radius: 50%;
      position: fixed; top: 0; left: 0;
      pointer-events: none;
      z-index: 9998;
      transform: translate(-50%, -50%);
      transition: all 0.12s ease;
      opacity: 0.5;
    }

    /* NOISE OVERLAY */
    body::before {
      content: '';
      position: fixed; inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
      pointer-events: none;
      z-index: 9990;
      opacity: 0.35;
    }

    /* ── NAV ── */
    nav {
      position: fixed; top: 0; left: 0; right: 0;
      z-index: 1000;
      display: flex; justify-content: space-between; align-items: center;
      padding: 1.2rem 4rem;
      background: linear-gradient(to bottom, rgba(13,10,5,0.95), transparent);
      backdrop-filter: blur(10px);
    }
    .nav-logo {
      font-family: 'Cinzel Decorative', serif;
      font-size: 1.1rem;
      color: var(--gold);
      letter-spacing: 0.08em;
      text-decoration: none;
      position: relative; z-index: 10001;
    }
    .nav-logo span { color: var(--ember); }

    /* Hamburger — HIDDEN on desktop */
    .hamburger {
      display: none;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
      z-index: 10001;
      position: relative;
      padding: 4px;
      background: none;
      border: none;
    }
    .hamburger span {
      display: block;
      width: 22px; height: 2px;
      background: var(--gold);
      border-radius: 2px;
      transition: all 0.3s ease;
      transform-origin: center;
    }
    .hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
    .hamburger.open span:nth-child(2) { opacity: 0; transform: scaleX(0); }
    .hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

    /* Nav links — visible on desktop */
    .nav-links { display: flex; gap: 2.5rem; list-style: none; align-items: center; }
    .nav-links a {
      color: var(--cream);
      text-decoration: none;
      font-size: 0.85rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      font-weight: 600;
      position: relative;
      opacity: 0.75;
      transition: opacity 0.3s, color 0.3s;
    }
    .nav-links a::after {
      content: '';
      position: absolute; bottom: -4px; left: 0; right: 0; height: 1px;
      background: var(--gold);
      transform: scaleX(0); transform-origin: left;
      transition: transform 0.3s ease;
    }
    .nav-links a:hover { opacity: 1; color: var(--gold-light); }
    .nav-links a:hover::after { transform: scaleX(1); }
    .nav-cta {
      background: var(--gold) !important;
      color: var(--char) !important;
      padding: 0.5rem 1.5rem !important;
      border-radius: 2px;
      opacity: 1 !important;
      transition: background 0.3s !important;
    }
    .nav-cta:hover { background: var(--gold-light) !important; }
    .nav-cta::after { display: none !important; }

    /* ── HERO ── */
    .hero {
      min-height: 100vh;
      display: flex; flex-direction: column;
      justify-content: center; align-items: flex-start;
      padding: 0 8vw;
      position: relative;
      overflow: hidden;
    }
    .hero-bg {
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 60% 70% at 75% 50%, rgba(180,80,10,0.18) 0%, transparent 60%),
        radial-gradient(ellipse 30% 40% at 80% 60%, rgba(201,147,58,0.12) 0%, transparent 50%),
        radial-gradient(ellipse 80% 100% at 50% 50%, rgba(13,10,5,0.4) 0%, var(--char) 70%);
    }
    .hero-plate {
      position: absolute;
      right: -2vw; top: 50%;
      transform: translateY(-50%);
      width: 55vw; max-width: 750px;
      opacity: 0;
      animation: plateReveal 1.4s ease 0.5s forwards;
      pointer-events: none;
    }
    @keyframes plateReveal {
      from { opacity: 0; transform: translateY(-48%) scale(0.95) rotate(3deg); }
      to   { opacity: 1; transform: translateY(-50%) scale(1) rotate(0deg); }
    }
    .hero-eyebrow {
      font-size: 0.75rem;
      letter-spacing: 0.4em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 1.5rem;
      opacity: 0;
      animation: fadeUp 0.8s ease 0.3s forwards;
      position: relative; z-index: 2;
      display: flex; align-items: center; gap: 1rem;
    }
    .hero-eyebrow::before {
      content: '';
      display: inline-block;
      width: 40px; height: 1px;
      background: var(--gold);
    }
    .hero-title {
      font-family: 'Cinzel Decorative', serif;
      font-size: clamp(3.5rem, 8vw, 7.5rem);
      line-height: 0.9;
      color: var(--cream);
      position: relative; z-index: 2;
      opacity: 0;
      animation: fadeUp 0.9s ease 0.5s forwards;
    }
    .hero-title .accent { color: var(--gold); display: block; }
    .hero-title .ember  { color: var(--ember); }
    .hero-tagline {
      font-family: 'Cormorant Garamond', serif;
      font-size: clamp(1.1rem, 2.5vw, 1.6rem);
      font-style: italic;
      color: var(--cream);
      margin: 1.5rem 0 2.5rem;
      position: relative; z-index: 2;
      opacity: 0;
      animation: fadeUp 0.9s ease 0.7s forwards;
      max-width: 480px;
    }
    .hero-buttons {
      display: flex; gap: 1rem;
      position: relative; z-index: 2;
      opacity: 0;
      animation: fadeUp 0.9s ease 0.9s forwards;
      flex-wrap: wrap;
    }
    .btn-primary {
      background: linear-gradient(135deg, var(--gold), var(--saffron));
      color: var(--char);
      padding: 0.9rem 2.5rem;
      font-family: 'Rajdhani', sans-serif;
      font-weight: 700; font-size: 0.9rem;
      letter-spacing: 0.15em; text-transform: uppercase;
      border: none; cursor: pointer;
      transition: transform 0.3s, box-shadow 0.3s;
      clip-path: polygon(0 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 12px 100%, 0 calc(100% - 12px));
      display: inline-block; text-decoration: none;
    }
    .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 15px 40px rgba(201,147,58,0.4); }
    .btn-outline {
      background: transparent;
      color: var(--cream);
      padding: 0.9rem 2.5rem;
      font-family: 'Rajdhani', sans-serif;
      font-weight: 600; font-size: 0.9rem;
      letter-spacing: 0.15em; text-transform: uppercase;
      border: 1px solid rgba(245,233,208,0.3);
      cursor: pointer; transition: border-color 0.3s, color 0.3s;
      display: inline-block; text-decoration: none;
    }
    .btn-outline:hover { border-color: var(--gold); color: var(--gold); }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* FIRE DIVIDER */
    .fire-divider { width: 100%; height: 120px; position: relative; overflow: hidden; background: linear-gradient(to bottom, var(--char), var(--smoke)); }
    .fire-line { position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 80%; height: 2px; background: linear-gradient(to right, transparent, var(--ember), var(--gold), var(--ember), transparent); box-shadow: 0 0 20px var(--ember), 0 0 40px rgba(255,75,31,0.3); }

    /* MARQUEE */
    .marquee-section { background: var(--spice); padding: 0.8rem 0; overflow: hidden; }
    .marquee-track { display: flex; animation: marquee 22s linear infinite; width: max-content; }
    .marquee-item { font-family: 'Cinzel Decorative', serif; font-size: 0.7rem; color: var(--gold-pale); letter-spacing: 0.2em; text-transform: uppercase; white-space: nowrap; padding: 0 3rem; }
    .marquee-dot { color: var(--ember); margin: 0 0.5rem; }
    @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }

    /* ABOUT */
    .about { background: var(--smoke); padding: 8rem 8vw; display: grid; grid-template-columns: 1fr 1fr; gap: 6rem; align-items: center; }
    .about-label { font-size: 0.7rem; letter-spacing: 0.4em; text-transform: uppercase; color: var(--gold); margin-bottom: 1.5rem; }
    .about-title { font-family: 'Cinzel Decorative', serif; font-size: clamp(2rem, 4vw, 3rem); line-height: 1.2; color: var(--cream); margin-bottom: 2rem; }
    .about-title em { color: var(--gold); font-style: normal; }
    .about-body { font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; line-height: 1.8; color: rgba(245,233,208,0.7); margin-bottom: 2rem; }
    .about-stats { display: flex; gap: 3rem; margin-top: 2rem; }
    .stat-num { font-family: 'Cinzel Decorative', serif; font-size: 2.5rem; color: var(--gold); line-height: 1; }
    .stat-label { font-size: 0.75rem; letter-spacing: 0.2em; text-transform: uppercase; color: rgba(245,233,208,0.5); margin-top: 0.4rem; }
    .about-visual { position: relative; }
    .about-img-box { width: 100%; aspect-ratio: 4/5; background: linear-gradient(145deg, var(--ash), var(--char)); border: 1px solid rgba(201,147,58,0.2); position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center; }
    .about-img-box::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse at center, rgba(201,147,58,0.08), transparent 70%); }
    .about-img-box svg { width: 70%; opacity: 0.85; }
    .about-corner { position: absolute; width: 50px; height: 50px; border-color: var(--gold); border-style: solid; border-width: 0; }
    .about-corner.tl { top: -8px; left: -8px; border-top-width: 2px; border-left-width: 2px; }
    .about-corner.br { bottom: -8px; right: -8px; border-bottom-width: 2px; border-right-width: 2px; }

    /* MENU */
    .menu { background: var(--char); padding: 8rem 8vw; }
    .section-header { text-align: center; margin-bottom: 5rem; }
    .section-label { font-size: 0.7rem; letter-spacing: 0.5em; text-transform: uppercase; color: var(--gold); display: block; margin-bottom: 1rem; }
    .section-title { font-family: 'Cinzel Decorative', serif; font-size: clamp(2rem, 5vw, 3.5rem); color: var(--cream); line-height: 1.2; }
    .section-title em { color: var(--ember); font-style: normal; }
    .section-line { width: 80px; height: 2px; background: linear-gradient(to right, var(--ember), var(--gold)); margin: 1.5rem auto 0; }
    .menu-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2px; }
    .menu-card { background: var(--ash); position: relative; overflow: hidden; padding: 3rem 2.5rem; transition: transform 0.4s ease, background 0.4s; cursor: pointer; }
    .menu-card::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(201,147,58,0.06), transparent); opacity: 0; transition: opacity 0.4s; }
    .menu-card:hover { background: #1f160a; transform: translateY(-4px); }
    .menu-card:hover::before { opacity: 1; }
    .menu-card-num { font-family: 'Cinzel Decorative', serif; font-size: 3rem; color: rgba(201,147,58,0.12); line-height: 1; margin-bottom: 1.5rem; }
    .menu-card-icon { font-size: 2.5rem; margin-bottom: 1rem; }
    .menu-card-name { font-family: 'Cinzel Decorative', serif; font-size: 1.1rem; color: var(--gold-light); margin-bottom: 0.5rem; }
    .menu-card-desc { font-family: 'Cormorant Garamond', serif; font-size: 1rem; color: rgba(245,233,208,0.55); line-height: 1.7; font-style: italic; margin-bottom: 1.5rem; }
    .menu-card-price { font-family: 'Rajdhani', sans-serif; font-weight: 700; font-size: 1.2rem; color: var(--ember); letter-spacing: 0.05em; }
    .menu-card-spice { position: absolute; top: 1.5rem; right: 1.5rem; font-size: 0.7rem; letter-spacing: 0.15em; color: var(--ember); border: 1px solid var(--ember); padding: 0.2rem 0.6rem; opacity: 0.7; }
    .menu-card-glow { position: absolute; bottom: 0; left: 0; right: 0; height: 2px; background: linear-gradient(to right, transparent, var(--gold), transparent); transform: scaleX(0); transform-origin: left; transition: transform 0.5s ease; }
    .menu-card:hover .menu-card-glow { transform: scaleX(1); }

    /* SPECIALS */
    .specials { background: linear-gradient(135deg, var(--spice), var(--ember-deep)); padding: 5rem 8vw; position: relative; overflow: hidden; }
    .specials::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse at 30% 50%, rgba(255,159,0,0.2), transparent 60%); }
    .specials-inner { display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 1; }
    .specials-text .eyebrow { font-size: 0.7rem; letter-spacing: 0.4em; text-transform: uppercase; color: var(--gold-pale); margin-bottom: 1rem; }
    .specials-text h2 { font-family: 'Cinzel Decorative', serif; font-size: clamp(1.8rem, 4vw, 3rem); color: var(--cream); margin-bottom: 1rem; }
    .specials-text p { font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; font-style: italic; color: rgba(245,233,208,0.7); max-width: 400px; }
    .specials-badge { flex-shrink: 0; width: 160px; height: 160px; border: 2px solid rgba(245,233,208,0.3); border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; animation: spin 20s linear infinite; }
    .specials-badge-inner { position: absolute; width: 140px; height: 140px; border: 1px dashed rgba(245,233,208,0.2); border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; }
    .specials-badge-inner .big { font-family: 'Cinzel Decorative', serif; font-size: 1.5rem; color: var(--cream); }
    .specials-badge-inner .small { font-size: 0.65rem; letter-spacing: 0.2em; color: var(--gold-pale); text-transform: uppercase; }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* EXPERIENCE */
    .experience { background: var(--smoke); padding: 8rem 8vw; display: grid; grid-template-columns: 1fr 1.4fr; gap: 6rem; align-items: center; }
    .exp-title { font-family: 'Cinzel Decorative', serif; font-size: clamp(1.8rem, 3.5vw, 2.8rem); color: var(--cream); margin-bottom: 2rem; }
    .exp-title em { color: var(--gold); font-style: normal; }
    .exp-features { list-style: none; }
    .exp-feature { padding: 1.5rem 0; border-bottom: 1px solid rgba(201,147,58,0.1); display: flex; gap: 1.5rem; align-items: flex-start; }
    .exp-icon { font-size: 1.8rem; flex-shrink: 0; margin-top: 0.1rem; }
    .exp-feature-title { font-family: 'Rajdhani', sans-serif; font-weight: 700; font-size: 1rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--gold-light); margin-bottom: 0.3rem; }
    .exp-feature-desc { font-family: 'Cormorant Garamond', serif; font-size: 1rem; color: rgba(245,233,208,0.55); line-height: 1.6; }
    .exp-visual { display: grid; grid-template-columns: 1fr 1fr; grid-template-rows: 1fr 1fr; gap: 3px; height: 500px; }
    .exp-cell { background: var(--ash); position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center; }
    .exp-cell:first-child { grid-row: 1 / 3; }
    .exp-cell-label { position: absolute; bottom: 1rem; left: 1rem; font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--gold); opacity: 0.6; }
    .exp-cell-icon { font-size: 3.5rem; opacity: 0.4; }

    /* TESTIMONIALS */
    .testimonials { background: var(--char); padding: 8rem 8vw; text-align: center; }
    .testi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 4rem; }
    .testi-card { background: var(--ash); padding: 2.5rem; position: relative; text-align: left; border-top: 1px solid rgba(201,147,58,0.2); }
    .testi-quote { font-family: 'Cinzel Decorative', serif; font-size: 3rem; color: var(--gold); opacity: 0.3; line-height: 1; margin-bottom: 1rem; }
    .testi-text { font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; font-style: italic; color: rgba(245,233,208,0.75); line-height: 1.7; margin-bottom: 1.5rem; }
    .testi-author { font-size: 0.75rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--gold); }
    .testi-stars { color: var(--saffron); font-size: 0.9rem; margin-bottom: 1rem; }

    /* CTA */
    .cta { background: var(--char); padding: 8rem 8vw; text-align: center; position: relative; overflow: hidden; }
    .cta::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse 60% 70% at 50% 50%, rgba(201,147,58,0.07), transparent 65%); }
    .cta-title { font-family: 'Cinzel Decorative', serif; font-size: clamp(2rem, 6vw, 5rem); color: var(--cream); margin-bottom: 1.5rem; position: relative; }
    .cta-title em { color: var(--gold); font-style: normal; }
    .cta-sub { font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; font-style: italic; color: rgba(245,233,208,0.55); max-width: 500px; margin: 0 auto 3rem; }
    .cta-buttons { display: flex; justify-content: center; gap: 1.5rem; flex-wrap: wrap; }
    .cta-phone { font-size: 2rem; font-family: 'Cinzel Decorative', serif; color: var(--gold); margin-top: 3rem; display: block; }

    /* FOOTER */
    footer { background: var(--smoke); border-top: 1px solid rgba(201,147,58,0.1); padding: 4rem 8vw 2rem; }
    .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 4rem; margin-bottom: 3rem; }
    .footer-logo { font-family: 'Cinzel Decorative', serif; font-size: 1.3rem; color: var(--gold); margin-bottom: 1rem; display: block; }
    .footer-desc { font-family: 'Cormorant Garamond', serif; font-size: 1rem; color: rgba(245,233,208,0.4); line-height: 1.7; font-style: italic; }
    .footer-col-title { font-size: 0.7rem; letter-spacing: 0.3em; text-transform: uppercase; color: var(--gold); margin-bottom: 1.5rem; }
    .footer-col ul { list-style: none; }
    .footer-col ul li { margin-bottom: 0.7rem; font-size: 0.9rem; color: rgba(245,233,208,0.45); cursor: pointer; transition: color 0.3s; }
    .footer-col ul li:hover { color: var(--cream); }
    .footer-bottom { border-top: 1px solid rgba(201,147,58,0.1); padding-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; }
    .footer-bottom p { font-size: 0.75rem; color: rgba(245,233,208,0.25); letter-spacing: 0.1em; }
    .footer-bottom .gold-text { color: var(--gold); }

    /* SCROLL ANIMATIONS */
    .reveal { opacity: 0; transform: translateY(40px); transition: opacity 0.8s ease, transform 0.8s ease; }
    .reveal.visible { opacity: 1; transform: translateY(0); }

    /* Floating particles */
    .particles { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
    .particle { position: absolute; width: 3px; height: 3px; background: var(--gold); border-radius: 50%; opacity: 0; animation: float-up var(--dur) ease var(--delay) infinite; left: var(--x); bottom: 0; }
    @keyframes float-up {
      0%   { opacity: 0; transform: translateY(0) scale(1); }
      10%  { opacity: 0.6; }
      80%  { opacity: 0.2; }
      100% { opacity: 0; transform: translateY(-100px) scale(0.3); }
    }

    /* ══════════════════════════════════════════
       TABLET  (iPad, 701px–1100px)
       Only applies between these two widths.
    ══════════════════════════════════════════ */
    @media (min-width: 769px) and (max-width: 1100px) {
      nav { padding: 1.2rem 2.5rem; }

      /* hero */
      .hero { padding: 0 6vw; }
      .hero-plate { width: 46vw; }
      .hero-title { font-size: clamp(3.5rem, 7vw, 6rem); }
      .hero-tagline { font-size: clamp(1.2rem, 2.2vw, 1.5rem); max-width: 44vw; }

      /* about */
      .about { padding: 6rem 6vw; gap: 4rem; }
      .about-title { font-size: clamp(2rem, 3.5vw, 2.8rem); }
      .about-body { font-size: clamp(1.1rem, 1.8vw, 1.3rem); }
      .stat-num { font-size: 2.8rem; }
      .stat-label { font-size: 0.85rem; }

      /* menu — 2 columns, large readable text */
      .menu { padding: 6rem 6vw; }
      .menu-grid { grid-template-columns: repeat(2, 1fr); }
      .menu-card { padding: 2.5rem 2rem; }
      .menu-card-num { font-size: 2.5rem; }
      .menu-card-icon { font-size: 2.5rem; }
      .menu-card-name { font-size: 1.2rem; }
      .menu-card-desc { font-size: 1.05rem; line-height: 1.7; }
      .menu-card-price { font-size: 1.3rem; }
      .menu-card-spice { font-size: 0.75rem; }

      /* section titles */
      .section-title { font-size: clamp(2rem, 4vw, 3.2rem); }
      .section-label { font-size: 0.85rem; letter-spacing: 0.4em; }

      /* specials */
      .specials { padding: 4rem 6vw; }
      .specials-text h2 { font-size: clamp(2rem, 3.5vw, 2.8rem); }
      .specials-text p { font-size: 1.2rem; }

      /* experience */
      .experience { grid-template-columns: 1fr; padding: 6rem 6vw; gap: 3rem; }
      .exp-title { font-size: clamp(2rem, 3.5vw, 2.8rem); }
      .exp-feature-title { font-size: 1.1rem; }
      .exp-feature-desc { font-size: 1.05rem; }
      .exp-visual { height: 280px; }

      /* testimonials */
      .testi-grid { grid-template-columns: repeat(2, 1fr); }
      .testi-text { font-size: 1.1rem; }
      .testi-author { font-size: 0.85rem; }

      /* footer */
      .footer-grid { grid-template-columns: 1fr 1fr; gap: 3rem; }
      .footer-col ul li { font-size: 1rem; }

      /* cta */
      .cta { padding: 6rem 6vw; }
      .cta-title { font-size: clamp(2.5rem, 5vw, 4rem); }
      .cta-sub { font-size: 1.2rem; }
    }

    /* ══════════════════════════════════════════
       MOBILE  (phones, ≤700px)
    ══════════════════════════════════════════ */
    @media (max-width: 768px) {
      body { cursor: auto; } /* normal cursor on touch */

      /* ── NAV ── */
      nav {
        padding: 0.9rem 1.2rem;
        background: rgba(13,10,5,0.98); /* solid so overlay is readable */
      }
      .nav-logo { font-size: 0.9rem; }

      /* Show hamburger, hide links by default */
      .hamburger { display: flex; }

      .nav-links {
        /* collapsed state */
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(13,10,5,0.97);
        backdrop-filter: blur(20px);
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 2rem;
        z-index: 10000;
        list-style: none;
        padding: 0;
      }
      .nav-links.open { display: flex; } /* toggled by JS */

      .nav-links a {
        font-size: 1rem;
        letter-spacing: 0.25em;
        opacity: 1;
      }
      .nav-links .nav-cta {
        margin-top: 0.5rem;
        padding: 0.7rem 2.5rem !important;
        font-size: 0.9rem !important;
      }

      /* ── HERO ── */
      .hero {
        min-height: 100vh;
        padding: 0 5vw;
        align-items: center;
        text-align: center;
        /* push content to bottom third so plate is behind top */
        justify-content: flex-end;
        padding-bottom: 6rem;
      }

      /* Plate fades to very low opacity — decoration only, never overlaps */
      .hero-plate {
        width: 88vw;
        right: 50%;
        top: 28%;
        transform: translateX(50%) translateY(-50%);
        opacity: 0;
        animation: plateMobile 1.4s ease 0.5s forwards;
        z-index: 0;
      }
      @keyframes plateMobile {
        from { opacity: 0; }
        to   { opacity: 0.13; } /* very faint — text always wins */
      }

      .hero-bg {
        background:
          radial-gradient(ellipse 120% 60% at 50% 28%, rgba(180,80,10,0.25) 0%, transparent 55%),
          linear-gradient(to bottom, rgba(13,10,5,0.3) 0%, var(--char) 65%);
      }

      .hero-eyebrow {
        justify-content: center;
        font-size: 0.6rem;
        letter-spacing: 0.28em;
        margin-bottom: 0.8rem;
        position: relative; z-index: 2;
      }
      .hero-eyebrow::before { width: 20px; }

      .hero-title {
        font-size: clamp(2.8rem, 12.5vw, 4.5rem);
        line-height: 0.93;
        position: relative; z-index: 2;
      }

      .hero-tagline {
        font-size: clamp(0.9rem, 3.8vw, 1.1rem);
        max-width: 88%;
        margin: 1rem auto 1.8rem;
        position: relative; z-index: 2;
      }

      .hero-buttons {
        justify-content: center;
        gap: 0.7rem;
        position: relative; z-index: 2;
      }

      .btn-primary {
        padding: 0.75rem 1.6rem;
        font-size: 0.78rem;
        clip-path: polygon(0 0, calc(100% - 8px) 0, 100% 8px, 100% 100%, 8px 100%, 0 calc(100% - 8px));
      }
      .btn-outline { padding: 0.75rem 1.6rem; font-size: 0.78rem; }

      /* ── MARQUEE ── */
      .marquee-item { font-size: 0.58rem; padding: 0 1.5rem; }

      /* ── ABOUT ── */
      .about { grid-template-columns: 1fr; padding: 4rem 5vw; gap: 2rem; }
      .about-title { font-size: clamp(1.6rem, 7vw, 2.2rem); }
      .about-body  { font-size: 1rem; line-height: 1.75; }
      .about-stats { gap: 1.5rem; flex-wrap: wrap; }
      .stat-num    { font-size: 2rem; }
      .stat-label  { font-size: 0.68rem; }
      .about-visual { display: none; } /* hide illustration */

      /* ── MENU ── */
      .menu { padding: 3rem 4vw; }
      .section-header { margin-bottom: 2rem; }
      .section-title  { font-size: clamp(1.6rem, 7vw, 2.2rem); }

      /* Single column, vertical — NO flex row */
      .menu-grid { grid-template-columns: 1fr; gap: 3px; }
      .menu-card {
        padding: 1.8rem 1.4rem;
        display: block;
      }
      .menu-card-num   { font-size: 2rem; margin-bottom: 0.6rem; display: block; }
      .menu-card-icon  { font-size: 2.2rem; margin-bottom: 0.6rem; display: block; }
      .menu-card-name  { font-size: 1.1rem; margin-bottom: 0.4rem; display: block; }
      .menu-card-desc  { font-size: 0.95rem; line-height: 1.6; margin-bottom: 0.8rem; display: block; }
      .menu-card-price { font-size: 1.1rem; display: block; }
      .menu-card-spice { font-size: 0.6rem; padding: 0.15rem 0.45rem; top: 1rem; right: 1rem; }

      /* ── SPECIALS ── */
      .specials { padding: 3.5rem 5vw; }
      .specials-inner { flex-direction: column; gap: 2rem; text-align: center; }
      .specials-text h2 { font-size: clamp(1.5rem, 6vw, 2rem); }
      .specials-text p  { font-size: 0.95rem; max-width: 100%; }
      .specials-badge { width: 120px; height: 120px; }
      .specials-badge-inner { width: 102px; height: 102px; }
      .specials-badge-inner .big { font-size: 1.1rem; }

      /* ── EXPERIENCE ── */
      .experience { grid-template-columns: 1fr; padding: 4rem 5vw; gap: 2rem; }
      .exp-title { font-size: clamp(1.4rem, 6.5vw, 1.9rem); margin-bottom: 1.2rem; }
      .exp-feature { padding: 1rem 0; gap: 1rem; }
      .exp-icon { font-size: 1.4rem; }
      .exp-feature-title { font-size: 0.88rem; }
      .exp-feature-desc  { font-size: 0.88rem; }
      .exp-visual { height: 180px; }

      /* ── TESTIMONIALS ── */
      .testimonials { padding: 4rem 5vw; }
      .testi-grid  { grid-template-columns: 1fr; gap: 3px; }
      .testi-card  { padding: 1.8rem 1.3rem; }
      .testi-text  { font-size: 0.95rem; }
      .testi-quote { font-size: 2rem; }

      /* ── CTA ── */
      .cta { padding: 4rem 5vw; }
      .cta-title { font-size: clamp(1.7rem, 8vw, 2.8rem); }
      .cta-sub   { font-size: 0.98rem; }
      .cta-phone { font-size: 1.15rem; margin-top: 1.8rem; }
      .cta-buttons { flex-direction: column; align-items: center; gap: 0.75rem; }

      /* ── FOOTER ── */
      footer { padding: 3rem 5vw 2rem; }
      .footer-grid   { grid-template-columns: 1fr; gap: 2rem; }
      .footer-bottom { flex-direction: column; gap: 0.5rem; text-align: center; }
      .footer-logo   { font-size: 1rem; }
    }
</style>
@endsection


@section('content')

<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

{{-- NAV --}}
<nav>
  <a href="#" class="nav-logo">NOSH <span>❋</span> KITCHENS</a>

  {{-- Hamburger: only shows on mobile via CSS --}}
  <div class="hamburger" id="hamburger" onclick="toggleNav()">
    <span></span>
    <span></span>
    <span></span>
  </div>

  <ul class="nav-links" id="navLinks">
    <li><a href="#about">Our Story</a></li>
    <li><a href="#menu">Menu</a></li>
    <li><a href="#experience">Experience</a></li>
    <li><a href="#contact">Contact</a></li>
    <li>
      @auth
        <a href="{{ route('order.index') }}" class="nav-cta">Order Now</a>
      @else
        <a href="{{ route('login') }}" class="nav-cta">Order Now</a>
      @endauth
    </li>
  </ul>
</nav>


{{-- HERO --}}
<section class="hero" id="home">
  <div class="hero-bg"></div>
  <div class="particles" id="particles"></div>

  <div class="hero-eyebrow">Crafted in Fire &amp; Tradition</div>

  <h1 class="hero-title">
    Nosh<br>
    <span class="accent">Kitchens</span>
    <span style="font-size:0.35em; color:var(--ember); letter-spacing:0.1em; font-family:'Rajdhani',sans-serif; display:block; margin-top:0.5rem;">BIRIYANI ROYALE</span>
  </h1>

  <p class="hero-tagline">
    Where ancient spices meet a dark, burning obsession with perfection.
  </p>

  <div class="hero-buttons">
    <button class="btn-primary" onclick="document.getElementById('menu').scrollIntoView({behavior:'smooth'})">Explore Menu</button>
    @auth
      <a href="{{ route('order.index') }}" class="btn-outline">Order Now</a>
    @else
      <a href="{{ route('login') }}" class="btn-outline">Order Now</a>
    @endauth
  </div>

  {{-- SVG Plate --}}
  <div class="hero-plate">
    <svg viewBox="0 0 600 500" fill="none" xmlns="http://www.w3.org/2000/svg">
      <ellipse cx="300" cy="440" rx="220" ry="40" fill="rgba(0,0,0,0.5)"/>
      <ellipse cx="300" cy="300" rx="220" ry="180" fill="url(#plateGrad)"/>
      <ellipse cx="300" cy="300" rx="215" ry="175" fill="none" stroke="url(#plateRim)" stroke-width="3" opacity="0.6"/>
      <ellipse cx="300" cy="285" rx="180" ry="130" fill="url(#riceGrad)"/>
      <ellipse cx="250" cy="270" rx="15" ry="5" fill="rgba(245,220,150,0.6)" transform="rotate(-20 250 270)"/>
      <ellipse cx="290" cy="255" rx="18" ry="6" fill="rgba(245,220,150,0.5)" transform="rotate(10 290 255)"/>
      <ellipse cx="340" cy="260" rx="14" ry="5" fill="rgba(245,220,150,0.6)" transform="rotate(-15 340 260)"/>
      <ellipse cx="320" cy="290" rx="16" ry="5" fill="rgba(245,220,150,0.4)" transform="rotate(25 320 290)"/>
      <ellipse cx="270" cy="300" rx="13" ry="4" fill="rgba(245,220,150,0.5)" transform="rotate(-10 270 300)"/>
      <ellipse cx="350" cy="295" rx="17" ry="5" fill="rgba(245,220,150,0.6)" transform="rotate(5 350 295)"/>
      <ellipse cx="230" cy="295" rx="12" ry="4" fill="rgba(245,220,150,0.4)" transform="rotate(30 230 295)"/>
      <ellipse cx="300" cy="280" rx="80" ry="55" fill="url(#saffronGrad)" opacity="0.7"/>
      <ellipse cx="260" cy="310" rx="35" ry="22" fill="url(#meatGrad)" transform="rotate(-15 260 310)"/>
      <ellipse cx="345" cy="305" rx="30" ry="20" fill="url(#meatGrad2)" transform="rotate(10 345 305)"/>
      <ellipse cx="300" cy="330" rx="28" ry="18" fill="url(#meatGrad)" transform="rotate(5 300 330)"/>
      <ellipse cx="230" cy="270" rx="25" ry="8" fill="#8B4513" opacity="0.7" transform="rotate(-30 230 270)"/>
      <ellipse cx="370" cy="278" rx="22" ry="7" fill="#A0522D" opacity="0.7" transform="rotate(20 370 278)"/>
      <circle cx="280" cy="258" r="4" fill="#2d5a27" opacity="0.8"/>
      <circle cx="318" cy="252" r="3" fill="#2d5a27" opacity="0.8"/>
      <circle cx="355" cy="268" r="4" fill="#2d5a27" opacity="0.8"/>
      <circle cx="248" cy="265" r="3" fill="#2d5a27" opacity="0.8"/>
      <path d="M280 220 Q275 200 285 180 Q295 160 290 140" stroke="rgba(255,255,255,0.15)" stroke-width="3" fill="none" stroke-linecap="round"><animate attributeName="opacity" values="0.15;0.05;0.15" dur="3s" repeatCount="indefinite"/></path>
      <path d="M300 215 Q295 192 305 172 Q315 152 310 130" stroke="rgba(255,255,255,0.12)" stroke-width="2.5" fill="none" stroke-linecap="round"><animate attributeName="opacity" values="0.12;0.04;0.12" dur="2.5s" begin="0.5s" repeatCount="indefinite"/></path>
      <ellipse cx="300" cy="262" rx="8" ry="4" fill="#c0392b" opacity="0.6" transform="rotate(-20 300 262)"/>
      <path d="M360 320 L385 295 A25 25 0 0 1 385 330 Z" fill="#4caf50" opacity="0.7"/>
      <ellipse cx="300" cy="300" rx="220" ry="180" fill="none" stroke="url(#goldRimGlow)" stroke-width="8" opacity="0.3"/>
      <defs>
        <radialGradient id="plateGrad" cx="40%" cy="35%"><stop offset="0%" stop-color="#2a1a0a"/><stop offset="100%" stop-color="#0d0a05"/></radialGradient>
        <linearGradient id="plateRim" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#c9933a" stop-opacity="0.8"/><stop offset="50%" stop-color="#f0b866" stop-opacity="0.4"/><stop offset="100%" stop-color="#c9933a" stop-opacity="0.8"/></linearGradient>
        <radialGradient id="riceGrad" cx="45%" cy="40%"><stop offset="0%" stop-color="#e8c97a"/><stop offset="40%" stop-color="#c9933a"/><stop offset="100%" stop-color="#7a3a00"/></radialGradient>
        <radialGradient id="saffronGrad" cx="50%" cy="40%"><stop offset="0%" stop-color="#ff9f00"/><stop offset="100%" stop-color="#c9933a" stop-opacity="0"/></radialGradient>
        <radialGradient id="meatGrad" cx="40%" cy="35%"><stop offset="0%" stop-color="#8B4513"/><stop offset="100%" stop-color="#4a1a00"/></radialGradient>
        <radialGradient id="meatGrad2" cx="40%" cy="35%"><stop offset="0%" stop-color="#a0522d"/><stop offset="100%" stop-color="#5a2000"/></radialGradient>
        <radialGradient id="goldRimGlow" cx="50%" cy="50%"><stop offset="0%" stop-color="#c9933a" stop-opacity="0"/><stop offset="100%" stop-color="#f0b866"/></radialGradient>
      </defs>
    </svg>
  </div>
</section>


{{-- MARQUEE --}}
<div class="marquee-section">
  <div class="marquee-track">
    <span class="marquee-item">Hyderabadi Dum Biriyani<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Lucknowi Awadhi<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Malabar Biriyani<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Royal Mutton Biriyani<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Prawn Masala Special<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Veg Handi Biriyani<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Chicken Tikka Biriyani<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Egg Biriyani Supreme<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Hyderabadi Dum Biriyani<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Lucknowi Awadhi<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Malabar Biriyani<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Royal Mutton Biriyani<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Prawn Masala Special<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Veg Handi Biriyani<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Chicken Tikka Biriyani<span class="marquee-dot">◆</span></span>
    <span class="marquee-item">Egg Biriyani Supreme<span class="marquee-dot">◆</span></span>
  </div>
</div>


{{-- ABOUT --}}
<section class="about" id="about">
  <div class="about-content reveal">
    <div class="about-label">Our Heritage</div>
    <h2 class="about-title">Born from <em>Smoke</em>,<br>Perfected by <em>Fire</em></h2>
    <p class="about-body">Nosh Kitchens was forged from a singular obsession — to serve the most soul-stirring biriyani imaginable. Every grain of Basmati is soaked in tradition. Every spice is hand-ground. Every pot is sealed and slow-cooked over pure dum pressure, locking in flavours that science cannot explain and words cannot capture.</p>
    <p class="about-body" style="margin-bottom:0;">We don't just cook biriyani. We invoke it.</p>
    <div class="about-stats">
      <div><div class="stat-num">12+</div><div class="stat-label">Biriyani Varieties</div></div>
      <div><div class="stat-num">30K+</div><div class="stat-label">Plates Served</div></div>
      <div><div class="stat-num">8</div><div class="stat-label">Years of Craft</div></div>
    </div>
  </div>
  <div class="about-visual reveal">
    <div class="about-img-box">
      <div class="about-corner tl"></div>
      <div class="about-corner br"></div>
      <svg viewBox="0 0 300 350" fill="none" xmlns="http://www.w3.org/2000/svg">
        <ellipse cx="150" cy="280" rx="110" ry="40" fill="rgba(0,0,0,0.4)"/>
        <path d="M70 200 Q60 250 60 270 Q60 310 150 310 Q240 310 240 270 Q240 250 230 200 Z" fill="url(#handiGrad)"/>
        <path d="M60 200 Q60 190 80 182 Q120 168 150 168 Q180 168 220 182 Q240 190 240 200 Z" fill="url(#handiTop)"/>
        <ellipse cx="150" cy="200" rx="90" ry="32" fill="url(#lidGrad)"/>
        <ellipse cx="150" cy="200" rx="88" ry="30" fill="none" stroke="rgba(201,147,58,0.5)" stroke-width="2"/>
        <path d="M130 200 L130 175 Q150 168 170 175 L170 200" fill="url(#handleGrad)"/>
        <ellipse cx="150" cy="175" rx="22" ry="8" fill="#c9933a"/>
        <path d="M140 165 Q135 148 142 130 Q149 112 145 95" stroke="rgba(255,200,100,0.3)" stroke-width="4" fill="none" stroke-linecap="round"><animate attributeName="opacity" values="0.3;0.08;0.3" dur="2.5s" repeatCount="indefinite"/></path>
        <path d="M155 162 Q160 142 155 122 Q150 102 155 82" stroke="rgba(255,200,100,0.25)" stroke-width="3" fill="none" stroke-linecap="round"><animate attributeName="opacity" values="0.25;0.05;0.25" dur="3s" begin="0.7s" repeatCount="indefinite"/></path>
        <path d="M60 230 Q45 230 42 220 Q40 210 55 210 L60 215 Z" fill="#7a3a00" stroke="rgba(201,147,58,0.3)" stroke-width="1"/>
        <path d="M240 230 Q255 230 258 220 Q260 210 245 210 L240 215 Z" fill="#7a3a00" stroke="rgba(201,147,58,0.3)" stroke-width="1"/>
        <ellipse cx="150" cy="295" rx="95" ry="20" fill="rgba(255,80,0,0.15)"/>
        <defs>
          <linearGradient id="handiGrad" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#5a2a00"/><stop offset="40%" stop-color="#3d1800"/><stop offset="100%" stop-color="#1a0800"/></linearGradient>
          <linearGradient id="handiTop" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0%" stop-color="#4a2000"/><stop offset="50%" stop-color="#7a4010"/><stop offset="100%" stop-color="#4a2000"/></linearGradient>
          <radialGradient id="lidGrad" cx="40%" cy="35%"><stop offset="0%" stop-color="#8B5a10"/><stop offset="100%" stop-color="#3d1800"/></radialGradient>
          <linearGradient id="handleGrad" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0%" stop-color="#8B5a10"/><stop offset="50%" stop-color="#c9933a"/><stop offset="100%" stop-color="#8B5a10"/></linearGradient>
        </defs>
      </svg>
    </div>
  </div>
</section>


{{-- FIRE DIVIDER --}}
<div class="fire-divider"><div class="fire-line"></div></div>


{{-- MENU --}}
<section class="menu" id="menu">
  <div class="section-header reveal">
    <span class="section-label">The Biriyani Chronicles</span>
    <h2 class="section-title">Our Signature <em>Creations</em></h2>
    <div class="section-line"></div>
  </div>
  <div class="menu-grid">
    <div class="menu-card reveal">
      <div class="menu-card-spice">🌶 SIGNATURE</div>
      <div class="menu-card-num">01</div>
      <div class="menu-card-icon">🍗</div>
      <div class="menu-card-name">Hyderabadi Dum Chicken</div>
      <p class="menu-card-desc">Slow-cooked over dum in a sealed handi with whole spices, aged basmati, and caramelised onions. The original throne.</p>
      <div class="menu-card-price">₹280</div>
      <div class="menu-card-glow"></div>
    </div>
    <div class="menu-card reveal">
      <div class="menu-card-spice">🌶🌶 BOLD</div>
      <div class="menu-card-num">02</div>
      <div class="menu-card-icon">🐑</div>
      <div class="menu-card-name">Royal Mutton Biriyani</div>
      <p class="menu-card-desc">Bone-in mutton, marinated 6 hours, layered with kesar-soaked rice and slow-fired. A dish for kings.</p>
      <div class="menu-card-price">₹350</div>
      <div class="menu-card-glow"></div>
    </div>
    <div class="menu-card reveal">
      <div class="menu-card-spice">🌶🌶🌶 FIRE</div>
      <div class="menu-card-num">03</div>
      <div class="menu-card-icon">🦐</div>
      <div class="menu-card-name">Malabar Prawn Biriyani</div>
      <p class="menu-card-desc">Coastal-style tiger prawns with coconut milk, curry leaves, and freshly ground masala on fragrant Jeerakasala rice.</p>
      <div class="menu-card-price">₹390</div>
      <div class="menu-card-glow"></div>
    </div>
    <div class="menu-card reveal">
      <div class="menu-card-num">04</div>
      <div class="menu-card-icon">🥚</div>
      <div class="menu-card-name">Egg Biriyani Supreme</div>
      <p class="menu-card-desc">Golden fried eggs nestled in spiced basmati with our secret masala blend. Deceptively simple, endlessly satisfying.</p>
      <div class="menu-card-price">₹180</div>
      <div class="menu-card-glow"></div>
    </div>
    <div class="menu-card reveal">
      <div class="menu-card-spice">CHEF'S PICK</div>
      <div class="menu-card-num">05</div>
      <div class="menu-card-icon">🍄</div>
      <div class="menu-card-name">Awadhi Veg Biriyani</div>
      <p class="menu-card-desc">Lucknow's regal tradition — wild mushrooms, paneer, root vegetables in a rose-water and saffron dum pot.</p>
      <div class="menu-card-price">₹220</div>
      <div class="menu-card-glow"></div>
    </div>
    <div class="menu-card reveal">
      <div class="menu-card-spice">🌶🌶 BOLD</div>
      <div class="menu-card-num">06</div>
      <div class="menu-card-icon">🔥</div>
      <div class="menu-card-name">Charcoal Smoked Chicken</div>
      <p class="menu-card-desc">Tikka-style marinated chicken, charcoal smoked for that irreplicable fire char, layered into saffron-laced basmati.</p>
      <div class="menu-card-price">₹320</div>
      <div class="menu-card-glow"></div>
    </div>
  </div>
</section>


{{-- SPECIALS --}}
<div class="specials" id="order">
  <div class="specials-inner">
    <div class="specials-text">
      <div class="eyebrow">Limited Offer</div>
      <h2>The Nosh<br>Family Feast</h2>
      <p>A grand spread for 4 — 2 Biriyani varieties, raita, salad, dessert &amp; soft drinks. Built for celebration, priced for love.</p>
      <div style="margin-top:2rem; display:flex; gap:1rem; flex-wrap:wrap;">
        <button class="btn-primary" style="clip-path:none; border-radius:2px;">Order Feast — ₹999</button>
        <button class="btn-outline">View Full Menu</button>
      </div>
    </div>
    <div style="position:relative; width:160px; height:160px; flex-shrink:0;">
      <div class="specials-badge"></div>
      <div class="specials-badge-inner" style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);">
        <div class="big">FEAST</div>
        <div class="small">for 4 people</div>
        <div class="small" style="color:var(--cream); font-size:1rem; margin-top:0.3rem;">₹999</div>
      </div>
    </div>
  </div>
</div>


{{-- EXPERIENCE --}}
<section class="experience" id="experience">
  <div class="reveal">
    <div class="about-label">Why Nosh</div>
    <h2 class="exp-title">The <em>Craft</em> Behind<br>Every Plate</h2>
    <ul class="exp-features">
      <li class="exp-feature"><div class="exp-icon">⚗️</div><div><div class="exp-feature-title">24-Hour Marination</div><p class="exp-feature-desc">Our meats bathe overnight in a secret blend of spices, yogurt, and herbs — ensuring flavour penetrates to the bone.</p></div></li>
      <li class="exp-feature"><div class="exp-icon">🔥</div><div><div class="exp-feature-title">Dum Cooking Method</div><p class="exp-feature-desc">Sealed clay pots, slow wood fire, trapped steam — the centuries-old Mughal technique that makes biriyani transcendent.</p></div></li>
      <li class="exp-feature"><div class="exp-icon">🌾</div><div><div class="exp-feature-title">Aged Basmati Rice</div><p class="exp-feature-desc">Only 2-year aged Basmati grains make it into our pots. Longer grains, stronger aroma, better texture.</p></div></li>
      <li class="exp-feature"><div class="exp-icon">🌿</div><div><div class="exp-feature-title">Fresh Ground Spices</div><p class="exp-feature-desc">No pre-mixed powders. Every batch is hand-ground in our kitchen from whole spices sourced from Kerala and Kashmir.</p></div></li>
    </ul>
  </div>
  <div class="exp-visual reveal">
    <div class="exp-cell"><div class="exp-cell-icon">🏺</div><div class="exp-cell-label">Dum Handi</div></div>
    <div class="exp-cell"><div class="exp-cell-icon">🌶</div><div class="exp-cell-label">Spice Blend</div></div>
    <div class="exp-cell"><div class="exp-cell-icon">🌾</div><div class="exp-cell-label">Basmati Grain</div></div>
  </div>
</section>


{{-- TESTIMONIALS --}}
<section class="testimonials">
  <div class="section-header reveal">
    <span class="section-label">What they say</span>
    <h2 class="section-title">Voices of the <em>Faithful</em></h2>
    <div class="section-line"></div>
  </div>
  <div class="testi-grid">
    <div class="testi-card reveal"><div class="testi-quote">"</div><div class="testi-stars">★★★★★</div><p class="testi-text">I've had biriyani from every corner of the city. Nosh Kitchens is in a completely different league. That smoke flavour stays with you for hours.</p><div class="testi-author">— Arjun M., Bengaluru</div></div>
    <div class="testi-card reveal"><div class="testi-quote">"</div><div class="testi-stars">★★★★★</div><p class="testi-text">The Royal Mutton Biriyani hit different. My grandmother made biriyani — Nosh reminds me of those flavours. That's the highest praise I can give.</p><div class="testi-author">— Priya R., Chennai</div></div>
    <div class="testi-card reveal"><div class="testi-quote">"</div><div class="testi-stars">★★★★★</div><p class="testi-text">We ordered the Family Feast for our anniversary dinner. My husband said it was the best decision of 2024. Nosh Kitchens, you've made a family for life.</p><div class="testi-author">— Sunita K., Hyderabad</div></div>
  </div>
</section>


{{-- CTA --}}
<section class="cta" id="contact">
  <div class="reveal">
    <h2 class="cta-title">Ready to <em>Taste</em><br>Royalty?</h2>
    <p class="cta-sub">Your next unforgettable biriyani experience is just one call away. Order fresh, delivered hot.</p>
    <div class="cta-buttons">
      @auth
        <a href="{{ route('order.index') }}" class="btn-primary" style="clip-path:none; font-size:1rem; padding:1rem 3rem;">Order Online</a>
      @else
        <a href="{{ route('login') }}" class="btn-primary" style="clip-path:none; font-size:1rem; padding:1rem 3rem;">Order Online</a>
      @endauth
      <button class="btn-outline" style="font-size:1rem; padding:1rem 3rem;">Visit Us</button>
    </div>
    <span class="cta-phone">📞 +91 98765 43210</span>
    <p style="margin-top:1rem; color:rgba(245,233,208,0.35); font-size:0.8rem; letter-spacing:0.15em; text-transform:uppercase;">Open Daily · 11 AM – 11 PM</p>
  </div>
</section>


{{-- FOOTER --}}
<footer>
  <div class="footer-grid">
    <div>
      <span class="footer-logo">NOSH KITCHENS</span>
      <p class="footer-desc">"Where ancient spices meet a burning obsession with perfection." — est. 2016</p>
    </div>
    <div class="footer-col">
      <div class="footer-col-title">Menu</div>
      <ul><li>Chicken Biriyani</li><li>Mutton Biriyani</li><li>Prawn Biriyani</li><li>Veg Biriyani</li><li>Egg Biriyani</li></ul>
    </div>
    <div class="footer-col">
      <div class="footer-col-title">Visit Us</div>
      <ul><li>12 Spice Lane, Koramangala</li><li>Bengaluru — 560034</li><li style="margin-top:1rem;">+91 98765 43210</li><li>nosh@kitchens.in</li></ul>
    </div>
    <div class="footer-col">
      <div class="footer-col-title">Hours</div>
      <ul><li>Mon – Fri: 11AM – 11PM</li><li>Sat – Sun: 10AM – Midnight</li><li style="margin-top:1rem; color:var(--gold);">Delivery Available</li><li>Swiggy · Zomato · Direct</li></ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2024 <span class="gold-text">Nosh Kitchens</span>. All rights reserved.</p>
    <p>Crafted with 🔥 &amp; obsession</p>
  </div>
</footer>

@endsection


@section('scripts')
<script>
  // Custom cursor
  const cursor = document.getElementById('cursor');
  const ring   = document.getElementById('cursorRing');
  let mx = 0, my = 0, rx = 0, ry = 0;
  document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; });
  function animCursor() {
    cursor.style.left = mx + 'px'; cursor.style.top = my + 'px';
    rx += (mx - rx) * 0.12; ry += (my - ry) * 0.12;
    ring.style.left = rx + 'px'; ring.style.top = ry + 'px';
    requestAnimationFrame(animCursor);
  }
  animCursor();
  document.querySelectorAll('a, button, .menu-card').forEach(el => {
    el.addEventListener('mouseenter', () => { cursor.style.width='20px'; cursor.style.height='20px'; ring.style.width='60px'; ring.style.height='60px'; });
    el.addEventListener('mouseleave', () => { cursor.style.width='12px'; cursor.style.height='12px'; ring.style.width='40px'; ring.style.height='40px'; });
  });

  // Scroll reveal
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        const delay = Array.from(e.target.parentElement?.children || []).indexOf(e.target) * 80;
        setTimeout(() => e.target.classList.add('visible'), delay);
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  // Floating particles
  const pContainer = document.getElementById('particles');
  for (let i = 0; i < 18; i++) {
    const p = document.createElement('div');
    p.className = 'particle';
    p.style.setProperty('--x', Math.random() * 100 + '%');
    p.style.setProperty('--dur', (3 + Math.random() * 5) + 's');
    p.style.setProperty('--delay', (Math.random() * 6) + 's');
    pContainer.appendChild(p);
  }

  // Smooth scroll
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
    });
  });

  // Hamburger toggle
  function toggleNav() {
    document.getElementById('hamburger').classList.toggle('open');
    document.getElementById('navLinks').classList.toggle('open');
    document.body.style.overflow =
      document.getElementById('navLinks').classList.contains('open') ? 'hidden' : '';
  }

  // Close nav on link click
  document.querySelectorAll('#navLinks a').forEach(link => {
    link.addEventListener('click', () => {
      document.getElementById('hamburger').classList.remove('open');
      document.getElementById('navLinks').classList.remove('open');
      document.body.style.overflow = '';
    });
  });
</script>
@endsection