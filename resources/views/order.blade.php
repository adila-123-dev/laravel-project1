<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order — Nosh Kitchens</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">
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
            cursor: auto;
        }

        /* NOISE OVERLAY — same as homepage */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 9990;
            opacity: 0.35;
        }

        /* CUSTOM CURSOR */
        .cursor {
            width: 12px; height: 12px;
            background: var(--gold);
            border-radius: 50%;
            position: fixed; top: 0; left: 0;
            pointer-events: none; z-index: 9999;
            transform: translate(-50%, -50%);
            transition: width 0.2s, height 0.2s, background 0.2s;
            mix-blend-mode: difference;
        }
        .cursor-ring {
            width: 40px; height: 40px;
            border: 1.5px solid var(--gold);
            border-radius: 50%;
            position: fixed; top: 0; left: 0;
            pointer-events: none; z-index: 9998;
            transform: translate(-50%, -50%);
            transition: all 0.12s ease;
            opacity: 0.5;
        }

        /* NAV */
        nav {
            position: fixed; top: 0; left: 0; right: 0;
            z-index: 1000;
            display: flex; justify-content: space-between; align-items: center;
            padding: 1.2rem 4rem;
            background: linear-gradient(to bottom, rgba(13,10,5,0.97), rgba(13,10,5,0.85));
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(201,147,58,0.1);
        }
        .nav-logo {
            font-family: 'Cinzel Decorative', serif;
            font-size: 1.1rem; color: var(--gold);
            letter-spacing: 0.08em; text-decoration: none;
        }
        .nav-logo span { color: var(--ember); }
        .nav-right { display: flex; align-items: center; gap: 2rem; }
        .nav-welcome {
            font-size: 0.8rem; letter-spacing: 0.15em;
            text-transform: uppercase; color: rgba(245,233,208,0.4);
        }
        .nav-welcome span { color: var(--gold); }
        .nav-home {
            color: rgba(245,233,208,0.6); text-decoration: none;
            font-size: 0.8rem; letter-spacing: 0.2em; text-transform: uppercase;
            position: relative; transition: color 0.3s;
        }
        .nav-home::after {
            content: ''; position: absolute; bottom: -4px; left: 0; right: 0;
            height: 1px; background: var(--gold);
            transform: scaleX(0); transition: transform 0.3s;
        }
        .nav-home:hover { color: var(--gold-light); }
        .nav-home:hover::after { transform: scaleX(1); }
        .btn-logout {
            background: transparent; border: 1px solid rgba(245,233,208,0.15);
            color: rgba(245,233,208,0.4); padding: 0.45rem 1.2rem;
            font-family: 'Rajdhani', sans-serif; font-size: 0.75rem;
            letter-spacing: 0.2em; text-transform: uppercase; cursor: pointer;
            transition: all 0.3s;
        }
        .btn-logout:hover { border-color: var(--ember); color: var(--ember); }

        /* PAGE HERO */
        .order-hero {
            padding: 10rem 8vw 5rem;
            position: relative; overflow: hidden;
            background: radial-gradient(ellipse 80% 60% at 50% 0%, rgba(201,147,58,0.07), transparent 60%);
        }
        .order-hero::after {
            content: '';
            position: absolute; bottom: 0; left: 8vw; right: 8vw;
            height: 1px;
            background: linear-gradient(to right, transparent, rgba(201,147,58,0.2), transparent);
        }
        .order-hero-inner { max-width: 600px; }
        .order-eyebrow {
            font-size: 0.7rem; letter-spacing: 0.5em;
            text-transform: uppercase; color: var(--gold);
            margin-bottom: 1.2rem;
            display: flex; align-items: center; gap: 1rem;
            opacity: 0; animation: fadeUp 0.8s ease 0.2s forwards;
        }
        .order-eyebrow::before {
            content: ''; display: inline-block;
            width: 40px; height: 1px; background: var(--gold);
        }
        .order-title {
            font-family: 'Cinzel Decorative', serif;
            font-size: clamp(2.2rem, 5vw, 4rem);
            line-height: 1.05; color: var(--cream);
            opacity: 0; animation: fadeUp 0.9s ease 0.35s forwards;
        }
        .order-title em { color: var(--gold); font-style: normal; display: block; }
        .order-sub {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic; font-size: 1.15rem;
            color: rgba(245,233,208,0.45);
            margin-top: 1.2rem;
            opacity: 0; animation: fadeUp 0.9s ease 0.5s forwards;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* LAYOUT */
        .order-layout {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 0;
            min-height: calc(100vh - 80px);
            padding-top: 0;
        }

        /* MENU PANEL */
        .menu-panel { padding: 4rem 8vw 6rem 8vw; }

        .category-label {
            font-size: 0.65rem; letter-spacing: 0.5em;
            text-transform: uppercase; color: var(--gold);
            margin-bottom: 1.5rem; margin-top: 3rem;
            display: flex; align-items: center; gap: 1.2rem;
        }
        .category-label:first-child { margin-top: 0; }
        .category-label::after {
            content: ''; flex: 1; height: 1px;
            background: rgba(201,147,58,0.12);
        }

        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 2px;
        }

        .item-card {
            background: var(--ash);
            padding: 2rem 1.8rem;
            display: flex; justify-content: space-between;
            align-items: flex-start; gap: 1rem;
            transition: background 0.35s; position: relative;
            overflow: hidden;
        }
        .item-card::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(201,147,58,0.05), transparent);
            opacity: 0; transition: opacity 0.35s;
        }
        .item-card:hover { background: #1f160a; }
        .item-card:hover::before { opacity: 1; }
        .item-glow {
            position: absolute; bottom: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--gold), transparent);
            transform: scaleX(0); transform-origin: left;
            transition: transform 0.5s ease;
        }
        .item-card:hover .item-glow { transform: scaleX(1); }

        .item-left { flex: 1; }
        .item-icon { font-size: 1.6rem; margin-bottom: 0.6rem; display: block; }
        .item-name {
            font-family: 'Cinzel Decorative', serif;
            font-size: 0.82rem; color: var(--gold-light);
            margin-bottom: 0.4rem; line-height: 1.3;
        }
        .item-desc {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic; font-size: 0.9rem;
            color: rgba(245,233,208,0.4); line-height: 1.5;
            margin-bottom: 0.8rem;
        }
        .item-meta { display: flex; align-items: center; gap: 0.7rem; flex-wrap: wrap; }
        .item-price {
            font-weight: 700; font-size: 1.05rem;
            color: var(--ember); letter-spacing: 0.03em;
        }
        .item-badge {
            font-size: 0.6rem; letter-spacing: 0.12em;
            color: var(--ember); border: 1px solid rgba(255,75,31,0.3);
            padding: 0.15rem 0.45rem; text-transform: uppercase;
        }
        .item-badge.gold { color: var(--gold); border-color: rgba(201,147,58,0.3); }

        /* QTY CONTROLS */
        .item-controls {
            display: flex; flex-direction: column;
            align-items: center; gap: 0.4rem;
            flex-shrink: 0; padding-top: 0.2rem;
        }
        .qty-btn {
            width: 30px; height: 30px;
            background: rgba(201,147,58,0.08);
            border: 1px solid rgba(201,147,58,0.2);
            color: var(--gold); font-size: 1.1rem; cursor: pointer;
            transition: all 0.2s;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Rajdhani', sans-serif; font-weight: 700;
        }
        .qty-btn:hover { background: var(--gold); color: var(--char); border-color: var(--gold); }
        .qty-display {
            font-family: 'Rajdhani', sans-serif; font-weight: 700;
            font-size: 1rem; color: var(--cream);
            min-width: 20px; text-align: center;
        }
        .qty-display.active { color: var(--gold); }

        /* CART SIDEBAR */
        .cart-sidebar {
            position: sticky; top: 80px;
            height: calc(100vh - 80px);
            background: var(--smoke);
            border-left: 1px solid rgba(201,147,58,0.12);
            display: flex; flex-direction: column;
            overflow: hidden;
        }
        .cart-header {
            padding: 2rem 1.8rem 1.5rem;
            border-bottom: 1px solid rgba(201,147,58,0.1);
        }
        .cart-eyebrow {
            font-size: 0.6rem; letter-spacing: 0.4em;
            text-transform: uppercase; color: var(--gold);
            margin-bottom: 0.4rem; opacity: 0.7;
        }
        .cart-title {
            font-family: 'Cinzel Decorative', serif;
            font-size: 1.1rem; color: var(--cream);
        }
        .cart-count-label {
            font-size: 0.75rem; color: rgba(245,233,208,0.35);
            margin-top: 0.3rem; letter-spacing: 0.1em;
        }
        .cart-count-label span { color: var(--gold); }

        .cart-items {
            flex: 1; overflow-y: auto; padding: 1.2rem 1.8rem;
        }
        .cart-items::-webkit-scrollbar { width: 3px; }
        .cart-items::-webkit-scrollbar-track { background: transparent; }
        .cart-items::-webkit-scrollbar-thumb { background: rgba(201,147,58,0.2); }

        .cart-empty {
            padding: 3rem 0; text-align: center;
        }
        .cart-empty-icon { font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.3; }
        .cart-empty-text {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic; font-size: 1rem;
            color: rgba(245,233,208,0.25); line-height: 1.6;
        }

        .cart-item {
            display: flex; justify-content: space-between;
            align-items: flex-start; gap: 0.5rem;
            padding: 0.9rem 0;
            border-bottom: 1px solid rgba(201,147,58,0.07);
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(10px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .cart-item-name {
            font-size: 0.8rem; color: var(--cream);
            line-height: 1.3; margin-bottom: 0.2rem;
        }
        .cart-item-sub {
            font-size: 0.7rem; color: rgba(245,233,208,0.3);
            letter-spacing: 0.08em;
        }
        .cart-item-price {
            font-weight: 700; font-size: 0.9rem;
            color: var(--gold); flex-shrink: 0;
        }

        .cart-footer {
            padding: 1.5rem 1.8rem 2rem;
            border-top: 1px solid rgba(201,147,58,0.1);
            background: linear-gradient(to top, rgba(13,10,5,0.5), transparent);
        }
        .cart-line {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 0.6rem;
        }
        .cart-line-label {
            font-size: 0.72rem; letter-spacing: 0.15em;
            text-transform: uppercase; color: rgba(245,233,208,0.35);
        }
        .cart-line-val { font-size: 0.85rem; color: rgba(245,233,208,0.6); }
        .cart-total-row {
            display: flex; justify-content: space-between;
            align-items: baseline; margin: 1.2rem 0 1.5rem;
            padding-top: 1rem; border-top: 1px solid rgba(201,147,58,0.12);
        }
        .cart-total-label {
            font-size: 0.7rem; letter-spacing: 0.3em;
            text-transform: uppercase; color: rgba(245,233,208,0.5);
        }
        .cart-total-price {
            font-family: 'Cinzel Decorative', serif;
            font-size: 1.5rem; color: var(--gold);
        }

        .btn-order {
            width: 100%;
            background: linear-gradient(135deg, var(--gold), var(--saffron));
            color: var(--char); border: none;
            padding: 1rem 1.5rem;
            font-family: 'Rajdhani', sans-serif; font-weight: 700;
            font-size: 0.9rem; letter-spacing: 0.2em; text-transform: uppercase;
            cursor: pointer; transition: all 0.3s;
            clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 10px, 100% 100%, 10px 100%, 0 calc(100% - 10px));
        }
        .btn-order:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(201,147,58,0.35);
        }
        .btn-order:disabled {
            opacity: 0.3; cursor: not-allowed; transform: none; box-shadow: none;
        }
        .btn-clear {
            width: 100%; background: transparent;
            border: 1px solid rgba(245,233,208,0.1);
            color: rgba(245,233,208,0.3); padding: 0.6rem;
            font-family: 'Rajdhani', sans-serif; font-size: 0.75rem;
            letter-spacing: 0.2em; text-transform: uppercase; cursor: pointer;
            margin-top: 0.6rem; transition: all 0.3s;
        }
        .btn-clear:hover { border-color: var(--ember); color: var(--ember); }

        /* DELIVERY DETAILS */
        .delivery-section {
            padding: 0 1.8rem 1.5rem;
            border-bottom: 1px solid rgba(201,147,58,0.1);
        }
        .delivery-toggle {
            font-size: 0.65rem; letter-spacing: 0.3em;
            text-transform: uppercase; color: rgba(245,233,208,0.35);
            cursor: pointer; display: flex; justify-content: space-between;
            align-items: center; padding: 1rem 0;
            transition: color 0.3s;
        }
        .delivery-toggle:hover { color: var(--gold); }
        .delivery-toggle span { transition: transform 0.3s; }
        .delivery-toggle.open span { transform: rotate(180deg); }
        .delivery-fields { display: none; gap: 0.8rem; flex-direction: column; }
        .delivery-fields.open { display: flex; }
        .delivery-input {
            width: 100%; background: rgba(13,10,5,0.5);
            border: 1px solid rgba(201,147,58,0.15);
            color: var(--cream); padding: 0.65rem 0.9rem;
            font-family: 'Rajdhani', sans-serif; font-size: 0.85rem;
            outline: none; transition: border-color 0.3s;
        }
        .delivery-input:focus { border-color: rgba(201,147,58,0.5); }
        .delivery-input::placeholder { color: rgba(245,233,208,0.2); letter-spacing: 0.05em; }

        /* SUCCESS OVERLAY */
        .success-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(13,10,5,0.97);
            z-index: 5000; align-items: center; justify-content: center;
            text-align: center;
        }
        .success-overlay.show { display: flex; }
        .success-box { max-width: 480px; padding: 3rem 2rem; }
        .success-fire { font-size: 4rem; margin-bottom: 1.5rem; animation: pulse 2s ease infinite; }
        @keyframes pulse { 0%,100% { transform: scale(1); } 50% { transform: scale(1.1); } }
        .success-label {
            font-size: 0.65rem; letter-spacing: 0.5em;
            text-transform: uppercase; color: var(--gold); margin-bottom: 1rem;
        }
        .success-title {
            font-family: 'Cinzel Decorative', serif;
            font-size: clamp(1.8rem, 4vw, 3rem); color: var(--cream);
            margin-bottom: 1rem; line-height: 1.2;
        }
        .success-title em { color: var(--gold); font-style: normal; }
        .success-msg {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic; color: rgba(245,233,208,0.5);
            font-size: 1.1rem; line-height: 1.7; margin-bottom: 0.5rem;
        }
        .success-order-id {
            font-size: 0.7rem; letter-spacing: 0.3em;
            color: var(--gold); margin-bottom: 2.5rem;
        }
        .success-summary {
            background: var(--ash); padding: 1.5rem;
            margin-bottom: 2rem; text-align: left;
            border-top: 1px solid rgba(201,147,58,0.2);
        }
        .success-summary-title {
            font-size: 0.65rem; letter-spacing: 0.3em;
            text-transform: uppercase; color: rgba(245,233,208,0.4);
            margin-bottom: 1rem;
        }
        .success-item {
            display: flex; justify-content: space-between;
            font-size: 0.85rem; color: rgba(245,233,208,0.6);
            padding: 0.3rem 0;
        }
        .success-total {
            display: flex; justify-content: space-between;
            padding-top: 0.8rem; margin-top: 0.5rem;
            border-top: 1px solid rgba(201,147,58,0.15);
        }
        .success-total span:first-child {
            font-size: 0.7rem; letter-spacing: 0.2em;
            text-transform: uppercase; color: rgba(245,233,208,0.4);
        }
        .success-total span:last-child {
            font-family: 'Cinzel Decorative', serif;
            color: var(--gold); font-size: 1.1rem;
        }
        .success-actions { display: flex; gap: 1rem; justify-content: center; }
        .btn-back-home {
            background: transparent; border: 1px solid rgba(201,147,58,0.3);
            color: var(--gold); padding: 0.8rem 2rem;
            font-family: 'Rajdhani', sans-serif; font-weight: 600;
            font-size: 0.85rem; letter-spacing: 0.2em; text-transform: uppercase;
            cursor: pointer; text-decoration: none; display: inline-block;
            transition: all 0.3s;
        }
        .btn-back-home:hover { background: var(--gold); color: var(--char); }
        .btn-order-again {
            background: linear-gradient(135deg, var(--gold), var(--saffron));
            color: var(--char); border: none; padding: 0.8rem 2rem;
            font-family: 'Rajdhani', sans-serif; font-weight: 700;
            font-size: 0.85rem; letter-spacing: 0.2em; text-transform: uppercase;
            cursor: pointer; transition: opacity 0.3s;
        }
        .btn-order-again:hover { opacity: 0.85; }

        /* REVEAL */
        .reveal {
            opacity: 1; transform: translateY(0);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* MOBILE CART TOGGLE */
        .cart-fab {
            display: none; position: fixed;
            bottom: 2rem; right: 2rem; z-index: 500;
            background: linear-gradient(135deg, var(--gold), var(--saffron));
            color: var(--char); border: none;
            padding: 0.9rem 1.4rem;
            font-family: 'Rajdhani', sans-serif; font-weight: 700;
            font-size: 0.85rem; letter-spacing: 0.15em; text-transform: uppercase;
            cursor: pointer; box-shadow: 0 8px 30px rgba(201,147,58,0.4);
            transition: transform 0.3s; align-items: center; gap: 0.7rem;
        }
        .cart-fab:hover { transform: translateY(-2px); }
        .fab-count {
            background: var(--ember); color: white;
            border-radius: 50%; width: 20px; height: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.7rem;
        }
        .mobile-cart {
            display: none; position: fixed; inset: 0;
            background: var(--smoke); z-index: 600;
            flex-direction: column; overflow: hidden;
        }
        .mobile-cart.open { display: flex; }
        .mobile-cart-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid rgba(201,147,58,0.1);
            display: flex; justify-content: space-between; align-items: center;
        }
        .mobile-cart-close {
            background: none; border: none;
            color: rgba(245,233,208,0.4); font-size: 1.5rem; cursor: pointer;
        }

        @media (max-width: 900px) {
            nav { padding: 1rem 2rem; }
            .order-layout { grid-template-columns: 1fr; }
            .cart-sidebar { display: none; }
            .cart-fab { display: flex; }
            .menu-panel { padding: 3rem 4vw 8rem; }
            .order-hero { padding: 8rem 6vw 4rem; }
        }
        .qty-btn {
    position: relative;
    z-index: 100;
    pointer-events: all;
}

.item-card {
    position: relative;
    z-index: 10;
}
    </style>
</head>
<body>

<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

{{-- NAV --}}
<nav>
    <a href="/" class="nav-logo">NOSH <span>❋</span> KITCHENS</a>
    <div class="nav-right">
        <span class="nav-welcome">Ordering as <span>{{ auth()->user()->name }}</span></span>
        <a href="/" class="nav-home">← Home</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout">Log Out</button>
        </form>
    </div>
</nav>

{{-- HERO --}}
<div class="order-hero">
    <div class="order-hero-inner">
        <div class="order-eyebrow">Fresh · Hot · Delivered</div>
        <h1 class="order-title">
            What shall we
            <em>craft for you?</em>
        </h1>
        <p class="order-sub">Select your biriyani, add to cart — and we'll seal it in a dum handi just for you.</p>
    </div>
</div>

{{-- ORDER LAYOUT --}}
<div class="order-layout">

    {{-- MENU PANEL --}}
    <div class="menu-panel">

        <div class="category-label reveal">Signature Biriyani</div>
        <div class="items-grid">

            <div class="item-card reveal" data-name="Hyderabadi Dum Chicken" data-price="280">
                <div class="item-left">
                    <span class="item-icon">🍗</span>
                    <div class="item-name">Hyderabadi Dum Chicken</div>
                    <p class="item-desc">Slow-cooked in sealed handi, aged basmati & caramelised onions. The original throne.</p>
                    <div class="item-meta">
                        <span class="item-price">₹280</span>
                        <span class="item-badge">🌶 Signature</span>
                    </div>
                </div>
                <div class="item-controls">
                    <button class="qty-btn" onclick="changeQty(this,-1)">−</button>
                    <span class="qty-display">0</span>
                    <button class="qty-btn" onclick="changeQty(this,1)">+</button>
                </div>
                <div class="item-glow"></div>
                
            </div>

            <div class="item-card reveal" data-name="Royal Mutton Biriyani" data-price="350">
                <div class="item-left">
                    <span class="item-icon">🐑</span>
                    <div class="item-name">Royal Mutton Biriyani</div>
                    <p class="item-desc">Bone-in mutton marinated 6 hours, layered with kesar-soaked rice. A dish for kings.</p>
                    <div class="item-meta">
                        <span class="item-price">₹350</span>
                        <span class="item-badge">🌶🌶 Bold</span>
                    </div>
                </div>
                <div class="item-controls">
                    <button class="qty-btn" onclick="changeQty(this,-1)">−</button>
                    <span class="qty-display">0</span>
                    <button class="qty-btn" onclick="changeQty(this,1)">+</button>
                </div>
                <div class="item-glow"></div>
            </div>

            <div class="item-card reveal" data-name="Malabar Prawn Biriyani" data-price="390">
                <div class="item-left">
                    <span class="item-icon">🦐</span>
                    <div class="item-name">Malabar Prawn Biriyani</div>
                    <p class="item-desc">Coastal tiger prawns, coconut milk, curry leaves on fragrant Jeerakasala rice.</p>
                    <div class="item-meta">
                        <span class="item-price">₹390</span>
                        <span class="item-badge">🌶🌶🌶 Fire</span>
                    </div>
                </div>
                <div class="item-controls">
                    <button class="qty-btn" onclick="changeQty(this,-1)">−</button>
                    <span class="qty-display">0</span>
                    <button class="qty-btn" onclick="changeQty(this,1)">+</button>
                </div>
                <div class="item-glow"></div>
            </div>

            <div class="item-card reveal" data-name="Egg Biriyani Supreme" data-price="180">
                <div class="item-left">
                    <span class="item-icon">🥚</span>
                    <div class="item-name">Egg Biriyani Supreme</div>
                    <p class="item-desc">Golden fried eggs in spiced basmati with our secret masala. Deceptively simple.</p>
                    <div class="item-meta">
                        <span class="item-price">₹180</span>
                    </div>
                </div>
                <div class="item-controls">
                    <button class="qty-btn" onclick="changeQty(this,-1)">−</button>
                    <span class="qty-display">0</span>
                    <button class="qty-btn" onclick="changeQty(this,1)">+</button>
                </div>
                <div class="item-glow"></div>
            </div>

            <div class="item-card reveal" data-name="Awadhi Veg Biriyani" data-price="220">
                <div class="item-left">
                    <span class="item-icon">🍄</span>
                    <div class="item-name">Awadhi Veg Biriyani</div>
                    <p class="item-desc">Mushrooms, paneer & root vegetables in a rose-water and saffron dum pot.</p>
                    <div class="item-meta">
                        <span class="item-price">₹220</span>
                        <span class="item-badge gold">Chef's Pick</span>
                    </div>
                </div>
                <div class="item-controls">
                    <button class="qty-btn" onclick="changeQty(this,-1)">−</button>
                    <span class="qty-display">0</span>
                    <button class="qty-btn" onclick="changeQty(this,1)">+</button>
                </div>
                <div class="item-glow"></div>
            </div>

            <div class="item-card reveal" data-name="Charcoal Smoked Chicken" data-price="320">
                <div class="item-left">
                    <span class="item-icon">🔥</span>
                    <div class="item-name">Charcoal Smoked Chicken</div>
                    <p class="item-desc">Tikka-style marinated chicken with irreplicable fire char on saffron basmati.</p>
                    <div class="item-meta">
                        <span class="item-price">₹320</span>
                        <span class="item-badge">🌶🌶 Bold</span>
                    </div>
                </div>
                <div class="item-controls">
                    <button class="qty-btn" onclick="changeQty(this,-1)">−</button>
                    <span class="qty-display">0</span>
                    <button class="qty-btn" onclick="changeQty(this,1)">+</button>
                </div>
                <div class="item-glow"></div>
            </div>

        </div>

        <div class="category-label reveal" style="margin-top:3.5rem;">Family Feast</div>
        <div class="items-grid">
            <div class="item-card reveal" data-name="Nosh Family Feast (for 4)" data-price="999">
                <div class="item-left">
                    <span class="item-icon">🎉</span>
                    <div class="item-name">Nosh Family Feast</div>
                    <p class="item-desc">2 Biriyani varieties, raita, salad, dessert & soft drinks. Built for celebration, priced for love.</p>
                    <div class="item-meta">
                        <span class="item-price">₹999</span>
                        <span class="item-badge gold">For 4 People</span>
                    </div>
                </div>
                <div class="item-controls">
                    <button class="qty-btn" onclick="changeQty(this,-1)">−</button>
                    <span class="qty-display">0</span>
                    <button class="qty-btn" onclick="changeQty(this,1)">+</button>
                </div>
                <div class="item-glow"></div>
            </div>
        </div>

        <div class="category-label reveal" style="margin-top:3.5rem;">Add-Ons</div>
        <div class="items-grid">
            <div class="item-card reveal" data-name="Raita" data-price="60">
                <div class="item-left">
                    <span class="item-icon">🥛</span>
                    <div class="item-name">Raita</div>
                    <p class="item-desc">Cooling yogurt with cucumber, cumin and fresh mint.</p>
                    <div class="item-meta"><span class="item-price">₹60</span></div>
                </div>
                <div class="item-controls">
                    <button class="qty-btn" onclick="changeQty(this,-1)">−</button>
                    <span class="qty-display">0</span>
                    <button class="qty-btn" onclick="changeQty(this,1)">+</button>
                </div>
                <div class="item-glow"></div>
            </div>
            <div class="item-card reveal" data-name="Salan (Mirchi)" data-price="80">
                <div class="item-left">
                    <span class="item-icon">🫙</span>
                    <div class="item-name">Salan (Mirchi)</div>
                    <p class="item-desc">Classic Hyderabadi peanut-sesame gravy with whole green chillies.</p>
                    <div class="item-meta"><span class="item-price">₹80</span></div>
                </div>
                <div class="item-controls">
                    <button class="qty-btn" onclick="changeQty(this,-1)">−</button>
                    <span class="qty-display">0</span>
                    <button class="qty-btn" onclick="changeQty(this,1)">+</button>
                </div>
                <div class="item-glow"></div>
            </div>
            <div class="item-card reveal" data-name="Shahi Tukda (Dessert)" data-price="120">
                <div class="item-left">
                    <span class="item-icon">🍮</span>
                    <div class="item-name">Shahi Tukda</div>
                    <p class="item-desc">Royal bread pudding soaked in saffron-rose milk, topped with rabri & pistachios.</p>
                    <div class="item-meta"><span class="item-price">₹120</span></div>
                </div>
                <div class="item-controls">
                    <button class="qty-btn" onclick="changeQty(this,-1)">−</button>
                    <span class="qty-display">0</span>
                    <button class="qty-btn" onclick="changeQty(this,1)">+</button>
                </div>
                <div class="item-glow"></div>
            </div>
        </div>

    </div>

    {{-- CART SIDEBAR --}}
    <div class="cart-sidebar">
        <div class="cart-header">
            <div class="cart-eyebrow">Your Selection</div>
            <div class="cart-title">Order Cart</div>
            <div class="cart-count-label">
                <span id="cartItemCount">0</span> items selected
            </div>
        </div>

        <div class="delivery-section">
            <div class="delivery-toggle" id="deliveryToggle" onclick="toggleDelivery()">
                Delivery Details
                <span>▾</span>
            </div>
            <div class="delivery-fields" id="deliveryFields">
                <input type="text" class="delivery-input" placeholder="Your address" id="deliveryAddress">
                <input type="text" class="delivery-input" placeholder="Phone number" id="deliveryPhone">
                <input type="text" class="delivery-input" placeholder="Special instructions (optional)" id="deliveryNotes">
            </div>
        </div>

        <div class="cart-items" id="cartItems">
            <div class="cart-empty">
                <div class="cart-empty-icon">🍛</div>
                <p class="cart-empty-text">Your cart is empty.<br>Add a biriyani to begin.</p>
            </div>
        </div>

        <div class="cart-footer">
            <div class="cart-line">
                <span class="cart-line-label">Subtotal</span>
                <span class="cart-line-val" id="subtotal">₹0</span>
            </div>
            <div class="cart-line">
                <span class="cart-line-label">Delivery</span>
                <span class="cart-line-val" style="color: rgba(45,200,100,0.7);">Free</span>
            </div>
            <div class="cart-total-row">
                <span class="cart-total-label">Total</span>
                <span class="cart-total-price" id="cartTotal">₹0</span>
            </div>
            <button class="btn-order" id="orderBtn" onclick="placeOrder()" disabled>
                Place Order
            </button>
            <button class="btn-clear" id="clearBtn" onclick="clearCart()" style="display:none;">
                Clear Cart
            </button>
        </div>
    </div>

</div>

{{-- MOBILE CART FAB --}}
<button class="cart-fab" id="cartFab" onclick="openMobileCart()">
    🛒 Cart
    <span class="fab-count" id="fabCount">0</span>
</button>

{{-- MOBILE CART --}}
<div class="mobile-cart" id="mobileCart">
    <div class="mobile-cart-header">
        <div class="cart-title" style="font-family:'Cinzel Decorative',serif; color:var(--gold);">Your Order</div>
        <button class="mobile-cart-close" onclick="closeMobileCart()">✕</button>
    </div>
    <div class="cart-items" id="mobileCartItems" style="flex:1; overflow-y:auto; padding:1.5rem 2rem;">
        <div class="cart-empty">
            <div class="cart-empty-icon">🍛</div>
            <p class="cart-empty-text">Your cart is empty.</p>
        </div>
    </div>
    <div style="padding:1.5rem 2rem 2rem; border-top:1px solid rgba(201,147,58,0.1);">
        <div class="cart-total-row">
            <span class="cart-total-label">Total</span>
            <span class="cart-total-price" id="mobileCartTotal">₹0</span>
        </div>
        <button class="btn-order" id="mobileOrderBtn" onclick="placeOrder()" disabled>Place Order</button>
    </div>
</div>

{{-- SUCCESS OVERLAY --}}
<div class="success-overlay" id="successOverlay">
    <div class="success-box">
        <div class="success-fire">🔥</div>
        <div class="success-label">Order Confirmed</div>
        <h2 class="success-title">Your biriyani is<br><em>being crafted</em></h2>
        <p class="success-msg">Sealed in a dum handi, slow-fired to perfection. Your order is on its way.</p>
        <p class="success-order-id" id="successOrderId">ORDER #——</p>
        <div class="success-summary">
            <div class="success-summary-title">Order Summary</div>
            <div id="successItems"></div>
            <div class="success-total">
                <span>Total Paid</span>
                <span id="successTotal">₹0</span>
            </div>
        </div>
        <div style="color:rgba(245,233,208,0.35); font-size:0.8rem; letter-spacing:0.1em; margin-bottom:2rem;">
            ⏱ Estimated delivery: 30–45 minutes
        </div>
        <div class="success-actions">
            <a href="/" class="btn-back-home">← Back to Home</a>
            <button class="btn-order-again" onclick="orderAgain()">Order Again</button>
        </div>
    </div>
</div>

<script>
    // Cursor
    const cursor = document.getElementById('cursor');
    const ring = document.getElementById('cursorRing');
    let mx = 0, my = 0, rx = 0, ry = 0;
    document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; });
    function animCursor() {
        cursor.style.left = mx + 'px'; cursor.style.top = my + 'px';
        rx += (mx - rx) * 0.12; ry += (my - ry) * 0.12;
        ring.style.left = rx + 'px'; ring.style.top = ry + 'px';
        requestAnimationFrame(animCursor);
    }
    animCursor();
    document.querySelectorAll('a, button, .item-card').forEach(el => {
        el.addEventListener('mouseenter', () => { cursor.style.width='20px'; cursor.style.height='20px'; ring.style.width='60px'; ring.style.height='60px'; });
        el.addEventListener('mouseleave', () => { cursor.style.width='12px'; cursor.style.height='12px'; ring.style.width='40px'; ring.style.height='40px'; });
    });

    // Scroll reveal

    // Scroll reveal - trigger immediately so items are always visible
window.addEventListener('load', () => {
    document.querySelectorAll('.reveal').forEach((el, i) => {
        setTimeout(() => el.classList.add('visible'), i * 60);
    });
});
    // const reveals = document.querySelectorAll('.reveal');
    // const observer = new IntersectionObserver(entries => {
    //     entries.forEach((e, i) => {
    //         if (e.isIntersecting) {
    //             const delay = Array.from(e.target.parentElement?.children || []).indexOf(e.target) * 60;
    //             setTimeout(() => e.target.classList.add('visible'), delay);
    //             observer.unobserve(e.target);
    //         }
    //     });
    // }, { threshold: 0.1 });
    // reveals.forEach(el => observer.observe(el));

    // Cart state
    let cart = {};

    function changeQty(btn, delta) {
        const card = btn.closest('.item-card');
        const display = card.querySelector('.qty-display');
        const name = card.dataset.name;
        const price = parseInt(card.dataset.price);
        let qty = parseInt(display.textContent) + delta;
        if (qty < 0) qty = 0;
        display.textContent = qty;
        display.className = qty > 0 ? 'qty-display active' : 'qty-display';
        if (qty > 0) cart[name] = { qty, price };
        else delete cart[name];
        updateCart();
    }

    function updateCart() {
        const items = Object.entries(cart);
        const total = items.reduce((s, [, v]) => s + v.price * v.qty, 0);
        const count = items.reduce((s, [, v]) => s + v.qty, 0);

        // Update counts
        document.getElementById('cartItemCount').textContent = count;
        document.getElementById('fabCount').textContent = count;
        document.getElementById('subtotal').textContent = '₹' + total;
        document.getElementById('cartTotal').textContent = '₹' + total;
        document.getElementById('mobileCartTotal').textContent = '₹' + total;

        const isEmpty = items.length === 0;
        document.getElementById('orderBtn').disabled = isEmpty;
        document.getElementById('mobileOrderBtn').disabled = isEmpty;
        document.getElementById('clearBtn').style.display = isEmpty ? 'none' : 'block';

        const emptyHtml = `<div class="cart-empty"><div class="cart-empty-icon">🍛</div><p class="cart-empty-text">Your cart is empty.<br>Add a biriyani to begin.</p></div>`;
        const itemsHtml = items.map(([name, {qty, price}]) => `
            <div class="cart-item">
                <div>
                    <div class="cart-item-name">${name}</div>
                    <div class="cart-item-sub">× ${qty} &nbsp;·&nbsp; ₹${price} each</div>
                </div>
                <div class="cart-item-price">₹${price * qty}</div>
            </div>
        `).join('');

        document.getElementById('cartItems').innerHTML = isEmpty ? emptyHtml : itemsHtml;
        document.getElementById('mobileCartItems').innerHTML = isEmpty ? emptyHtml : itemsHtml;
    }

    function clearCart() {
        cart = {};
        document.querySelectorAll('.qty-display').forEach(d => { d.textContent = '0'; d.className = 'qty-display'; });
        updateCart();
    }

    function toggleDelivery() {
        const toggle = document.getElementById('deliveryToggle');
        const fields = document.getElementById('deliveryFields');
        toggle.classList.toggle('open');
        fields.classList.toggle('open');
    }
    async function placeOrder()
     {
    if (Object.keys(cart).length === 0) return;

    const items = Object.entries(cart).map(([name, {qty, price}]) => ({
        name, qty, price, subtotal: price * qty
    }));
    const total = items.reduce((s, i) => s + i.subtotal, 0);

    // Show loading state
    document.getElementById('orderBtn').textContent = 'Placing Order...';
    document.getElementById('orderBtn').disabled = true;

    try {
        const response = await fetch('{{ route("orders.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                items: items,
                total: total,
                address: document.getElementById('deliveryAddress').value,
                phone: document.getElementById('deliveryPhone').value,
                notes: document.getElementById('deliveryNotes').value,
            })
        });

        const data = await response.json();

        if (data.success) {
            // Show success screen
            document.getElementById('successOrderId').textContent = 'ORDER #' + data.order_number;
            document.getElementById('successTotal').textContent = '₹' + total;
            document.getElementById('successItems').innerHTML = items.map(i => `
                <div class="success-item">
                    <span>${i.name} × ${i.qty}</span>
                    <span>₹${i.subtotal}</span>
                </div>
            `).join('');
            document.getElementById('successOverlay').classList.add('show');
            document.getElementById('mobileCart').classList.remove('open');
        }
    } catch (error) {
        alert('Something went wrong. Please try again.');
    } finally {
        document.getElementById('orderBtn').textContent = 'Place Order';
        document.getElementById('orderBtn').disabled = false;
    }
}
  

    function orderAgain() {
        document.getElementById('successOverlay').classList.remove('show');
        clearCart();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function openMobileCart() { document.getElementById('mobileCart').classList.add('open'); }
    function closeMobileCart() { document.getElementById('mobileCart').classList.remove('open'); }
</script>
</body>
</html>
