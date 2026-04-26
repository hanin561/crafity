<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crafity — Sell Smarter</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --orange: #f97316;
            --pink: #ec4899;
            --purple: #8b5cf6;
            --blue: #3b82f6;
            --green: #10b981;
            --bg: #07070f;
            --surface: #0d0d1e;
            --border: rgba(255,255,255,0.07);
            --text: rgba(255,255,255,0.90);
            --sub: rgba(255,255,255,0.45);
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; background: #f9fafb; color: #111827; overflow-x: hidden; }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 3px; }

        /* ── NAV ── */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 300;
            padding: 0 80px; height: 68px;
            display: flex; justify-content: space-between; align-items: center;
            background: rgba(255,255,255,0.10);
            backdrop-filter: blur(20px) saturate(160%);
            -webkit-backdrop-filter: blur(20px) saturate(160%);
            border-bottom: 1px solid rgba(255,255,255,0.15);
            transition: background 0.4s ease, border-bottom-color 0.4s ease, box-shadow 0.4s ease;
        }
        .logo {
            font-size: 22px; font-weight: 900; letter-spacing: -0.5px;
            background: linear-gradient(135deg, var(--orange), var(--pink));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
        .nav-links { display: flex; align-items: center; gap: 2px; }
        .nav-links a {
            color: rgba(255,255,255,0.55); text-decoration: none;
            padding: 8px 16px; font-size: 14px; font-weight: 500;
            border-radius: 8px; transition: color 0.4s ease, background 0.18s;
        }
        .nav-links a:hover { background: rgba(128,128,128,0.10); }
        .nav-cta {
            background: linear-gradient(135deg, var(--orange), var(--pink)) !important;
            color: white !important; -webkit-text-fill-color: white !important;
            border-radius: 8px !important; font-weight: 700 !important;
            box-shadow: 0 4px 16px rgba(249,115,22,0.30);
        }
        .nav-cta:hover { box-shadow: 0 6px 24px rgba(249,115,22,0.50) !important; transform: translateY(-1px); }

        /* ── HERO ── */
        .hero {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            text-align: center; padding: 140px 20px 120px;
            position: relative; overflow: hidden;
            background: linear-gradient(135deg, #f97316 0%, #ec4899 45%, #8b5cf6 100%);
        }

        /* Animated light-wash mesh on top of the colorful gradient */
        .hero-mesh {
            position: absolute; inset: -60%;
            background:
                radial-gradient(ellipse at 20% 40%, rgba(255,255,255,0.22) 0%, transparent 48%),
                radial-gradient(ellipse at 80% 25%, rgba(255,180,220,0.20) 0%, transparent 45%),
                radial-gradient(ellipse at 55% 85%, rgba(180,120,255,0.18) 0%, transparent 50%),
                radial-gradient(ellipse at 10% 75%, rgba(255,220,180,0.15) 0%, transparent 42%);
            animation: meshDrift 16s ease-in-out infinite;
        }
        @keyframes meshDrift {
            0%, 100% { transform: translate(0, 0) rotate(0deg) scale(1); }
            25%  { transform: translate(-4%, 3%) rotate(0.8deg) scale(1.03); }
            50%  { transform: translate(2%, -3%) rotate(-0.5deg) scale(0.97); }
            75%  { transform: translate(3%, 2%) rotate(0.3deg) scale(1.01); }
        }

        /* Dot grid — white dots over colorful bg */
        .hero-grid {
            position: absolute; inset: 0; pointer-events: none;
            background-image: radial-gradient(circle, rgba(255,255,255,0.18) 1px, transparent 1px);
            background-size: 40px 40px;
            mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 40%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 40%, transparent 100%);
        }

        /* Light glowing orbs over the gradient */
        .orb {
            position: absolute; border-radius: 50%;
            filter: blur(80px); pointer-events: none;
            animation: orbDrift 12s ease-in-out infinite;
        }
        .o1 { width: 560px; height: 560px; background: rgba(255,255,255,0.18); top: -180px; left: -120px; animation-delay: 0s; }
        .o2 { width: 480px; height: 480px; background: rgba(255,180,220,0.25); bottom: -80px; right: -120px; animation-delay: -4s; }
        .o3 { width: 320px; height: 320px; background: rgba(255,220,180,0.20); top: 38%; left: 58%; animation-delay: -8s; }
        .o4 { width: 240px; height: 240px; background: rgba(200,180,255,0.22); top: 12%; right: 22%; animation-delay: -2s; }
        @keyframes orbDrift {
            0%, 100% { transform: translate(0,0) scale(1); }
            33%  { transform: translate(40px,-40px) scale(1.06); }
            66%  { transform: translate(-25px,30px) scale(0.94); }
        }

        /* ── HERO CONTENT ── */
        .hero-inner { position: relative; z-index: 10; max-width: 900px; }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 10px;
            background: rgba(255,255,255,0.16);
            border: 1px solid rgba(255,255,255,0.30);
            padding: 8px 20px; border-radius: 50px;
            font-size: 13px; color: white; font-weight: 600;
            margin-bottom: 40px;
            backdrop-filter: blur(12px);
            animation: fadeSlideUp 0.7s ease 0.1s both;
        }
        .badge-pulse {
            width: 7px; height: 7px; background: white;
            border-radius: 50%; flex-shrink: 0;
            box-shadow: 0 0 0 0 rgba(255,255,255,0.7);
            animation: pulseRing 2s ease-in-out infinite;
        }
        @keyframes pulseRing {
            0%   { box-shadow: 0 0 0 0 rgba(255,255,255,0.7); }
            70%  { box-shadow: 0 0 0 8px rgba(255,255,255,0); }
            100% { box-shadow: 0 0 0 0 rgba(255,255,255,0); }
        }

        /* Animated headline — words clip-reveal upward */
        .hero-title {
            font-size: 88px; font-weight: 900; line-height: 1.0;
            letter-spacing: -4.5px; margin-bottom: 32px;
            color: white;
        }
        .w {
            display: inline-block; overflow: hidden;
            vertical-align: bottom; line-height: 1.05;
        }
        .w > span {
            display: inline-block;
            animation: wordUp 0.9s cubic-bezier(0.16, 1, 0.3, 1) both;
            transform: translateY(110%); opacity: 0;
        }
        .w1 > span { animation-delay: 0.15s; }
        .w2 > span { animation-delay: 0.28s; }
        .w3 {
            color: white; -webkit-text-fill-color: white;
            text-shadow: 0 0 60px rgba(255,255,255,0.55), 0 2px 32px rgba(255,120,200,0.45);
        }
        .w3 > span { animation-delay: 0.42s; }
        .w4 {
            color: white; -webkit-text-fill-color: white;
            text-shadow: 0 0 60px rgba(255,255,255,0.55), 0 2px 32px rgba(255,120,200,0.45);
        }
        .w4 > span { animation-delay: 0.56s; }
        @keyframes wordUp { to { transform: translateY(0); opacity: 1; } }

        .hero-sub {
            font-size: 20px; color: rgba(255,255,255,0.82); max-width: 520px;
            margin: 0 auto 52px; line-height: 1.8;
            animation: fadeSlideUp 0.8s ease 0.9s both;
        }
        .hero-btns {
            display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;
            animation: fadeSlideUp 0.8s ease 1.1s both;
        }
        @keyframes fadeSlideUp { from { opacity:0; transform:translateY(22px); } to { opacity:1; transform:translateY(0); } }

        .btn-primary {
            display: inline-flex; align-items: center; gap: 10px;
            background: linear-gradient(135deg, var(--orange), var(--pink));
            color: white; padding: 15px 36px; border-radius: 10px;
            text-decoration: none; font-size: 15px; font-weight: 700;
            box-shadow: 0 6px 28px rgba(249,115,22,0.38);
            transition: all 0.25s cubic-bezier(0.16,1,0.3,1);
        }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 14px 40px rgba(249,115,22,0.50), 0 0 80px rgba(249,115,22,0.12); }
        .btn-primary .arr { transition: transform 0.2s; }
        .btn-primary:hover .arr { transform: translateX(5px); }

        .btn-ghost {
            display: inline-flex; align-items: center; gap: 10px;
            background: rgba(255,255,255,0.05);
            color: rgba(255,255,255,0.80); padding: 15px 36px; border-radius: 10px;
            text-decoration: none; font-size: 15px; font-weight: 600;
            border: 1px solid rgba(255,255,255,0.11);
            transition: all 0.2s;
            backdrop-filter: blur(10px);
        }
        .btn-ghost:hover { background: rgba(255,255,255,0.09); border-color: rgba(255,255,255,0.22); color: white; }

        /* ── FLOATING STAT CARDS ── */
        .hero-floats { position: absolute; inset: 0; pointer-events: none; z-index: 8; }
        .fcard {
            position: absolute;
            background: rgba(13,13,30,0.75);
            backdrop-filter: blur(24px) saturate(160%);
            -webkit-backdrop-filter: blur(24px) saturate(160%);
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 18px; padding: 20px 24px;
            animation: cardBob var(--dur, 7s) ease-in-out var(--del, 0s) infinite;
            transition: transform 0.1s ease-out;
        }
        .fc1 { top: 18%; left: 4%;  width: 192px; --dur:7.5s; --del:0s; }
        .fc2 { top: 22%; right: 4%; width: 202px; --dur:6.8s; --del:-2.5s; }
        .fc3 { bottom: 22%; left: 5%; width: 180px; --dur:8.2s; --del:-5.0s; }
        .fc4 { bottom: 20%; right: 4%; width: 188px; --dur:7.0s; --del:-3.5s; }
        @keyframes cardBob {
            0%,100% { transform: translateY(0px) rotate(0deg); }
            35%     { transform: translateY(-16px) rotate(0.6deg); }
            70%     { transform: translateY(9px) rotate(-0.4deg); }
        }
        .fc-emoji { font-size: 22px; margin-bottom: 10px; }
        .fc-lbl { font-size: 10px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: rgba(255,255,255,0.30); margin-bottom: 5px; }
        .fc-val { font-size: 22px; font-weight: 800; color: white; display: flex; align-items: baseline; gap: 6px; }
        .fc-up { font-size: 12px; font-weight: 600; color: #10b981; }
        .fc-dn { font-size: 12px; color: rgba(255,255,255,0.30); margin-top: 3px; }
        .fc-bar { height: 3px; background: rgba(255,255,255,0.07); border-radius: 2px; margin-top: 14px; overflow: hidden; }
        .fc-fill { height: 100%; border-radius: 2px; background: linear-gradient(90deg, var(--orange), var(--pink)); animation: barGrow var(--bd, 3s) ease-in-out infinite; }
        @keyframes barGrow { 0%,100% { width: var(--bmin,35%); } 50% { width: var(--bmax,75%); } }
        .fc-dots { display: flex; gap: 4px; margin-top: 12px; }
        .fc-dot { width: 28px; height: 4px; border-radius: 2px; background: rgba(255,255,255,0.08); }
        .fc-dot.on { background: linear-gradient(90deg, var(--orange), var(--pink)); }

        /* Wave inside hero, sits at the very bottom */
        .hero-wave-bottom {
            position: absolute; bottom: -1px; left: 0; right: 0;
            line-height: 0; z-index: 15; pointer-events: none;
        }
        .hero-wave-bottom svg { display: block; width: 100%; }

        /* ── TICKER ── */
        .ticker-wrap {
            overflow: hidden; padding: 20px 0 0;
            background: white;
            border: none;
            position: relative;
        }
        /* Wave at the bottom of the ticker strip */
        .ticker-wave-bottom {
            display: block; width: 100%; line-height: 0;
            margin-top: 20px;
        }
        .ticker-wave-bottom svg { display: block; width: 100%; }

        .ticker { display: flex; gap: 0; animation: ticker 28s linear infinite; width: max-content; }
        .ticker-item {
            display: inline-flex; align-items: center; gap: 14px;
            padding: 0 40px; font-size: 13px; font-weight: 500;
            color: #9ca3af; white-space: nowrap;
            border-right: 1px solid #f3f4f6;
        }
        .ticker-item strong { color: #374151; font-weight: 700; }
        .ticker-icon { font-size: 14px; }
        @keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        /* ── FEATURES ── */
        .features { padding: 130px 80px; position: relative; background: #f9fafb; }
        .section-divider {
            position: absolute; top: 0; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent 0%, rgba(0,0,0,0.07) 30%, rgba(0,0,0,0.07) 70%, transparent 100%);
        }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 10px;
            font-size: 11px; font-weight: 700; letter-spacing: 2.5px;
            text-transform: uppercase; color: var(--orange); margin-bottom: 18px;
        }
        .eyebrow-line { width: 20px; height: 1.5px; background: var(--orange); border-radius: 1px; }
        .s-title { font-size: 50px; font-weight: 900; letter-spacing: -2.5px; line-height: 1.08; color: #111827; }
        .s-sub { color: #6b7280; font-size: 17px; margin-top: 18px; max-width: 460px; line-height: 1.75; }

        .bento { display: grid; grid-template-columns: 1fr 1fr 1fr; grid-template-rows: auto auto; gap: 16px; margin-top: 72px; }
        .bcard {
            background: white;
            border: 1.5px solid #f3f4f6;
            border-radius: 22px; padding: 36px;
            position: relative; overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
            transition: all 0.35s cubic-bezier(0.16,1,0.3,1);
        }
        .bcard:hover { transform: translateY(-5px); }

        /* Per-card pastel tints — echoing the hero orange→pink→purple */
        .bc-tint-orange { background: linear-gradient(145deg, #fff7ed 0%, #fef0de 100%); border-color: #fed7aa; }
        .bc-tint-orange:hover { border-color: #f97316; box-shadow: 0 20px 56px rgba(249,115,22,0.18), 0 4px 16px rgba(0,0,0,0.05); }

        .bc-tint-pink { background: linear-gradient(145deg, #fdf2f8 0%, #fce7f3 100%); border-color: #f9c5df; }
        .bc-tint-pink:hover { border-color: #ec4899; box-shadow: 0 20px 56px rgba(236,72,153,0.18), 0 4px 16px rgba(0,0,0,0.05); }

        .bc-tint-purple { background: linear-gradient(145deg, #faf5ff 0%, #f3e8ff 100%); border-color: #e9d5ff; }
        .bc-tint-purple:hover { border-color: #8b5cf6; box-shadow: 0 20px 56px rgba(139,92,246,0.18), 0 4px 16px rgba(0,0,0,0.05); }

        .bc-tint-blue { background: linear-gradient(145deg, #eff6ff 0%, #dbeafe 100%); border-color: #bfdbfe; }
        .bc-tint-blue:hover { border-color: #3b82f6; box-shadow: 0 20px 56px rgba(59,130,246,0.18), 0 4px 16px rgba(0,0,0,0.05); }

        .bc-tint-green { background: linear-gradient(145deg, #f0fdf4 0%, #dcfce7 100%); border-color: #a7f3d0; }
        .bc-tint-green:hover { border-color: #10b981; box-shadow: 0 20px 56px rgba(16,185,129,0.18), 0 4px 16px rgba(0,0,0,0.05); }

        .bc-tint-yellow { background: linear-gradient(145deg, #fefce8 0%, #fef9c3 100%); border-color: #fde68a; }
        .bc-tint-yellow:hover { border-color: #f59e0b; box-shadow: 0 20px 56px rgba(245,158,11,0.18), 0 4px 16px rgba(0,0,0,0.05); }
        .bcard-span2 { grid-column: span 2; }
        .bcard-row2  { grid-row: span 2; }

        .bcard-glow {
            position: absolute; width: 200px; height: 200px; border-radius: 50%;
            filter: blur(60px); top: -60px; right: -40px; pointer-events: none; opacity: 0.5;
        }
        .bc-icon { width: 48px; height: 48px; border-radius: 13px; display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 22px; position: relative; z-index: 1; }
        .gi-orange { background: #fff7ed; }
        .gi-pink   { background: #fdf2f8; }
        .gi-purple { background: #faf5ff; }
        .gi-blue   { background: #eff6ff; }
        .gi-green  { background: #f0fdf4; }
        .gi-yellow { background: #fefce8; }

        .bcard h3 { font-size: 19px; font-weight: 700; color: #111827; margin-bottom: 10px; position: relative; z-index: 1; }
        .bcard p { color: #6b7280; font-size: 15px; line-height: 1.72; position: relative; z-index: 1; }
        .bcard-span2 h3 { font-size: 24px; }
        .bcard-span2 p { font-size: 16px; max-width: 420px; }
        .bc-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: #fff7ed; border: 1px solid #fed7aa;
            color: #f97316; font-size: 12px; font-weight: 600;
            padding: 5px 14px; border-radius: 20px; margin-top: 20px;
            position: relative; z-index: 1;
        }

        /* Mini stats inside featured card */
        .bc-mini-stats { display: flex; gap: 16px; margin-top: 28px; position: relative; z-index: 1; }
        .bc-mini { background: rgba(255,255,255,0.70); border: 1px solid rgba(255,255,255,0.90); border-radius: 12px; padding: 14px 18px; flex: 1; backdrop-filter: blur(4px); }
        .bc-mini-val { font-size: 22px; font-weight: 800; color: #111827; }
        .bc-mini-lbl { font-size: 11px; color: #9ca3af; margin-top: 2px; }

        /* ── HOW IT WORKS ── */
        .how { padding: 130px 80px; position: relative; background: white; }
        .how-divider { position: absolute; top: 0; left: 0; right: 0; height: 1px; background: linear-gradient(90deg, transparent, rgba(0,0,0,0.07), transparent); }
        .how-head { text-align: center; margin-bottom: 80px; }
        .how-eyebrow { justify-content: center; }
        .how-title { margin: 0 auto; }
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .step {
            padding: 44px 36px; border-radius: 24px;
            border: 1.5px solid #f3f4f6;
            background: white;
            position: relative; overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
            transition: all 0.35s cubic-bezier(0.16,1,0.3,1);
        }
        .step:nth-child(1) { background: linear-gradient(145deg, #fff7ed 0%, #fef0de 100%); border-color: #fed7aa; }
        .step:nth-child(2) { background: linear-gradient(145deg, #fdf2f8 0%, #fce7f3 100%); border-color: #f9c5df; }
        .step:nth-child(3) { background: linear-gradient(145deg, #faf5ff 0%, #f3e8ff 100%); border-color: #e9d5ff; }
        .step::before {
            content: ''; position: absolute;
            top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, var(--orange), var(--pink));
            transform: scaleX(0); transform-origin: left;
            transition: transform 0.45s ease;
        }
        .step:hover { transform: translateY(-5px); box-shadow: 0 20px 48px rgba(0,0,0,0.08), 0 4px 16px rgba(0,0,0,0.04); }
        .step:nth-child(1):hover { border-color: #f97316; box-shadow: 0 20px 48px rgba(249,115,22,0.16); }
        .step:nth-child(2):hover { border-color: #ec4899; box-shadow: 0 20px 48px rgba(236,72,153,0.16); }
        .step:nth-child(3):hover { border-color: #8b5cf6; box-shadow: 0 20px 48px rgba(139,92,246,0.16); }
        .step:hover::before { transform: scaleX(1); }
        .step-n {
            font-size: 64px; font-weight: 900; line-height: 1;
            background: linear-gradient(135deg, var(--orange), var(--pink));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            margin-bottom: 28px; opacity: 0.75;
        }
        .step h3 { font-size: 22px; font-weight: 700; color: #111827; margin-bottom: 14px; }
        .step p { color: #6b7280; font-size: 15px; line-height: 1.75; }
        .step-arrow {
            position: absolute; top: 44px; right: 36px;
            font-size: 20px; color: rgba(0,0,0,0.10);
            transition: all 0.2s;
        }
        .step:hover .step-arrow { color: var(--orange); transform: translateX(4px); }

        /* ── CTA ── */
        .cta {
            padding: 180px 20px; text-align: center;
            position: relative; overflow: hidden;
            background: #07070f;
        }
        .cta-glow {
            position: absolute; inset: 0; pointer-events: none;
            background:
                radial-gradient(ellipse 55% 60% at 30% 50%, rgba(249,115,22,0.12), transparent),
                radial-gradient(ellipse 55% 60% at 70% 50%, rgba(139,92,246,0.12), transparent);
            animation: ctaBreath 8s ease-in-out infinite;
        }
        @keyframes ctaBreath { 0%,100% { opacity:1; transform: scale(1); } 50% { opacity:0.7; transform: scale(1.04); } }
        .cta-divider { display: none; }
        .cta-inner { position: relative; z-index: 1; }
        .cta-inner h2 {
            font-size: 80px; font-weight: 900; letter-spacing: -4px;
            line-height: 1.02; margin-bottom: 28px;
        }
        .cta-grad { background: linear-gradient(135deg, var(--orange), var(--pink)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .cta-inner p { font-size: 20px; color: var(--sub); max-width: 460px; margin: 0 auto 52px; line-height: 1.8; }

        /* Social proof chips */
        .proof-chips { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-top: 40px; }
        .chip {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.09);
            border-radius: 50px; padding: 8px 18px;
            font-size: 13px; color: rgba(255,255,255,0.50); font-weight: 500;
            backdrop-filter: blur(10px);
        }
        .chip-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }

        /* ── FOOTER ── */
        footer {
            background: #07070f;
            border-top: 1px solid rgba(255,255,255,0.06);
            padding: 52px 80px;
            display: flex; justify-content: space-between; align-items: center;
        }
        footer p { color: rgba(255,255,255,0.25); font-size: 14px; }
        .footer-links { display: flex; gap: 28px; }
        .footer-links a { color: rgba(255,255,255,0.30); text-decoration: none; font-size: 14px; transition: color 0.2s; }
        .footer-links a:hover { color: rgba(255,255,255,0.70); }

        /* ── SCROLL REVEAL ── */
        .reveal       { opacity: 0; transform: translateY(44px);  transition: opacity 0.85s ease, transform 0.85s cubic-bezier(0.16,1,0.3,1); }
        .reveal-l     { opacity: 0; transform: translateX(-44px); transition: opacity 0.85s ease, transform 0.85s cubic-bezier(0.16,1,0.3,1); }
        .reveal-r     { opacity: 0; transform: translateX(44px);  transition: opacity 0.85s ease, transform 0.85s cubic-bezier(0.16,1,0.3,1); }
        .reveal.in, .reveal-l.in, .reveal-r.in { opacity: 1; transform: translate(0,0); }
        .d1 { transition-delay: 0.08s; }
        .d2 { transition-delay: 0.16s; }
        .d3 { transition-delay: 0.24s; }
        .d4 { transition-delay: 0.32s; }
        .d5 { transition-delay: 0.40s; }
        .d6 { transition-delay: 0.48s; }

        /* ── RESPONSIVE ── */
        @media (max-width: 1100px) {
            .bento { grid-template-columns: 1fr 1fr; }
            .bcard-span2 { grid-column: span 2; }
            .bcard-row2 { grid-row: auto; }
        }
        @media (max-width: 900px) {
            nav { padding: 0 24px; }
            .hero-title { font-size: 52px; letter-spacing: -2.5px; }
            .hero-floats { display: none; }
            .features { padding: 80px 24px; }
            .bento { grid-template-columns: 1fr; }
            .bcard-span2 { grid-column: span 1; }
            .how { padding: 80px 24px; }
            .steps { grid-template-columns: 1fr; }
            .cta-inner h2 { font-size: 48px; letter-spacing: -2px; }
            footer { padding: 36px 24px; flex-direction: column; gap: 24px; text-align: center; }
            .footer-links { justify-content: center; }
        }
    </style>
</head>
<body>

<!-- ════ NAV ════ -->
<nav id="nav">
    <div class="logo">Crafity</div>
    <div class="nav-links">
        <a href="/discover">Discover</a>
        <a href="#">For Business</a>
        <a href="#">Pricing</a>
        <a href="/register" class="nav-cta">Get Started</a>
    </div>
</nav>

<!-- ════ HERO ════ -->
<section class="hero">
    <!-- Animated BG layers -->
    <div class="hero-mesh"></div>
    <div class="hero-grid"></div>
    <div class="orb o1"></div>
    <div class="orb o2"></div>
    <div class="orb o3"></div>
    <div class="orb o4"></div>
    <canvas id="particles" style="position:absolute;inset:0;z-index:1;pointer-events:none;"></canvas>

    <!-- Floating stat cards -->
    <div class="hero-floats" id="floats">
        <div class="fcard fc1" data-depth="14">
            <div class="fc-emoji">💸</div>
            <div class="fc-lbl">Today's Revenue</div>
            <div class="fc-val">$2,847 <span class="fc-up">↑ 12%</span></div>
            <div class="fc-bar"><div class="fc-fill" style="--bmin:45%;--bmax:78%;--bd:3.2s"></div></div>
        </div>
        <div class="fcard fc2" data-depth="10">
            <div class="fc-emoji">🛒</div>
            <div class="fc-lbl">New Orders</div>
            <div class="fc-val">24</div>
            <div class="fc-dn">Last 24 hours</div>
            <div class="fc-dots">
                <div class="fc-dot on"></div><div class="fc-dot on"></div>
                <div class="fc-dot on"></div><div class="fc-dot"></div>
            </div>
        </div>
        <div class="fcard fc3" data-depth="12">
            <div class="fc-emoji">⭐</div>
            <div class="fc-lbl">Seller Rating</div>
            <div class="fc-val">4.9</div>
            <div class="fc-dn">312 reviews</div>
            <div class="fc-bar"><div class="fc-fill" style="--bmin:80%;--bmax:96%;--bd:4s"></div></div>
        </div>
        <div class="fcard fc4" data-depth="8">
            <div class="fc-emoji">👥</div>
            <div class="fc-lbl">Shop Visitors</div>
            <div class="fc-val">1,204 <span class="fc-up">↑ 8%</span></div>
            <div class="fc-bar"><div class="fc-fill" style="--bmin:55%;--bmax:82%;--bd:2.8s"></div></div>
        </div>
    </div>

    <!-- Main content -->
    <div class="hero-inner">
        <div class="hero-badge"><span class="badge-pulse"></span> Built for real businesses</div>
        <h1 class="hero-title">
            <span class="w w1"><span>Sell</span></span>&nbsp;<span class="w w2"><span>Smarter.</span></span><br>
            <span class="w w3"><span>Grow</span></span>&nbsp;<span class="w w4"><span>Faster.</span></span>
        </h1>
        <p class="hero-sub">The all-in-one platform with a shop, discovery page, loyalty rewards, and giveaways — built for businesses like yours.</p>
        <div class="hero-btns">
            <a href="/register" class="btn-primary">Start for Free <span class="arr">→</span></a>
            <a href="/discover" class="btn-ghost">Browse Products</a>
        </div>
    </div>

    <!-- Wave lives inside the hero so it inherits the gradient bg — no black gap -->
    <div class="hero-wave-bottom">
        <svg viewBox="0 0 1440 80" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" height="80">
            <path d="M0,80 C240,20 480,0 720,8 C960,16 1200,48 1440,80 L1440,80 L0,80 Z" fill="white"/>
        </svg>
    </div>
</section>

<!-- ════ TICKER ════ -->
<div class="ticker-wrap">
    <div class="ticker" id="ticker">
        <div class="ticker-item"><span class="ticker-icon">🏪</span> <strong>10,000+</strong> active sellers</div>
        <div class="ticker-item"><span class="ticker-icon">💰</span> <strong>$2M+</strong> revenue generated</div>
        <div class="ticker-item"><span class="ticker-icon">🚀</span> <strong>Free</strong> to get started</div>
        <div class="ticker-item"><span class="ticker-icon">⭐</span> <strong>4.9 ★</strong> seller satisfaction</div>
        <div class="ticker-item"><span class="ticker-icon">📦</span> <strong>50k+</strong> products listed</div>
        <div class="ticker-item"><span class="ticker-icon">⚡</span> <strong>Instant</strong> shop setup</div>
        <div class="ticker-item"><span class="ticker-icon">🔒</span> <strong>Secure</strong> payments built-in</div>
        <div class="ticker-item"><span class="ticker-icon">🎁</span> <strong>Giveaway</strong> campaigns</div>
        <!-- Duplicate for infinite loop -->
        <div class="ticker-item"><span class="ticker-icon">🏪</span> <strong>10,000+</strong> active sellers</div>
        <div class="ticker-item"><span class="ticker-icon">💰</span> <strong>$2M+</strong> revenue generated</div>
        <div class="ticker-item"><span class="ticker-icon">🚀</span> <strong>Free</strong> to get started</div>
        <div class="ticker-item"><span class="ticker-icon">⭐</span> <strong>4.9 ★</strong> seller satisfaction</div>
        <div class="ticker-item"><span class="ticker-icon">📦</span> <strong>50k+</strong> products listed</div>
        <div class="ticker-item"><span class="ticker-icon">⚡</span> <strong>Instant</strong> shop setup</div>
        <div class="ticker-item"><span class="ticker-icon">🔒</span> <strong>Secure</strong> payments built-in</div>
        <div class="ticker-item"><span class="ticker-icon">🎁</span> <strong>Giveaway</strong> campaigns</div>
    </div>
    <!-- Wave at bottom of ticker flowing into features (#f9fafb) -->
    <div class="ticker-wave-bottom">
        <svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" height="60">
            <path d="M0,0 C240,50 480,60 720,52 C960,44 1200,10 1440,0 L1440,60 L0,60 Z" fill="#f9fafb"/>
        </svg>
    </div>
</div>

<!-- ════ FEATURES ════ -->
<section class="features">
    <div class="reveal-l">
        <div class="eyebrow"><span class="eyebrow-line"></span> Features</div>
        <div class="s-title">Everything your<br>business needs</div>
        <div class="s-sub">One platform, unlimited potential. Build your shop, find customers, and grow without limits.</div>
    </div>

    <div class="bento">
        <!-- Big feature card -->
        <div class="bcard bcard-span2 bc-tint-orange reveal d1">
            <div class="bcard-glow" style="background:rgba(249,115,22,0.18)"></div>
            <div class="bc-icon gi-orange">🛍️</div>
            <h3>Your Own Beautiful Shop</h3>
            <p>Launch a fully-featured storefront in minutes. No DMs, no middlemen — customers browse your products and buy directly from your page.</p>
            <div class="bc-mini-stats">
                <div class="bc-mini"><div class="bc-mini-val">2 min</div><div class="bc-mini-lbl">Setup time</div></div>
                <div class="bc-mini"><div class="bc-mini-val">∞</div><div class="bc-mini-lbl">Products</div></div>
                <div class="bc-mini"><div class="bc-mini-val">Free</div><div class="bc-mini-lbl">To start</div></div>
            </div>
            <div class="bc-badge">✦ Most popular feature</div>
        </div>
        <!-- Third card in row 1 -->
        <div class="bcard bcard-row2 bc-tint-purple reveal d2">
            <div class="bcard-glow" style="background:rgba(139,92,246,0.18)"></div>
            <div class="bc-icon gi-purple">📊</div>
            <h3>Business Dashboard</h3>
            <p>Track your sales, orders, revenue, and growth. Everything in one clean, real-time dashboard.</p>
        </div>

        <!-- Row 2 continuation -->
        <div class="bcard bc-tint-blue reveal d3">
            <div class="bc-icon gi-blue">🔍</div>
            <h3>Discovery Page</h3>
            <p>Get discovered by thousands of shoppers browsing Crafity every day.</p>
        </div>
        <div class="bcard bc-tint-pink reveal d4">
            <div class="bc-icon gi-pink">🎁</div>
            <h3>Giveaways & Offers</h3>
            <p>Run campaigns, flash sales, and monthly winner giveaways to grow your audience.</p>
        </div>

        <!-- Row 3 -->
        <div class="bcard bc-tint-yellow reveal d5">
            <div class="bc-icon gi-yellow">💰</div>
            <h3>Loyalty Rewards</h3>
            <p>Reward top customers with automatic discounts based on their purchase history.</p>
        </div>
        <div class="bcard bc-tint-green reveal d6">
            <div class="bc-icon gi-green">🔒</div>
            <h3>Secure Payments</h3>
            <p>Built-in payment processing so your customers buy with confidence every time.</p>
        </div>
    </div>
</section>

<!-- ════ HOW IT WORKS ════ -->
<section class="how">
    <div class="how-divider"></div>
    <div class="how-head reveal">
        <div class="eyebrow how-eyebrow"><span class="eyebrow-line"></span> How it works <span class="eyebrow-line"></span></div>
        <div class="s-title how-title">Up and running in 3 steps</div>
    </div>
    <div class="steps">
        <div class="step reveal d1">
            <div class="step-n">01</div>
            <div class="step-arrow">→</div>
            <h3>Create your account</h3>
            <p>Sign up in seconds and set up your business profile on Crafity. No credit card required to start.</p>
        </div>
        <div class="step reveal d2">
            <div class="step-n">02</div>
            <div class="step-arrow">→</div>
            <h3>Build your shop</h3>
            <p>Add your products, set prices, upload photos, and go live. Your storefront is ready in minutes.</p>
        </div>
        <div class="step reveal d3">
            <div class="step-n">03</div>
            <div class="step-arrow">→</div>
            <h3>Start selling</h3>
            <p>Go live and get discovered by thousands of customers browsing Crafity every single day.</p>
        </div>
    </div>
</section>

<!-- Light → Dark transition wave -->
<div style="background:white;line-height:0;overflow:hidden;">
    <svg viewBox="0 0 1440 56" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="display:block;width:100%;height:56px;">
        <path d="M0,0 C360,56 1080,56 1440,0 L1440,56 L0,56 Z" fill="#07070f"/>
    </svg>
</div>

<!-- ════ CTA ════ -->
<section class="cta">
    <div class="cta-divider"></div>
    <div class="cta-glow"></div>
    <div class="cta-inner reveal">
        <h2>Ready to grow your<br><span class="cta-grad">business?</span></h2>
        <p>Join thousands of businesses already selling smarter on Crafity. Free to start, always.</p>
        <a href="/register" class="btn-primary" style="font-size:16px;padding:18px 52px">Start for Free <span class="arr">→</span></a>
        <div class="proof-chips">
            <div class="chip"><span class="chip-dot" style="background:#10b981"></span> No credit card required</div>
            <div class="chip"><span class="chip-dot" style="background:#f97316"></span> Free forever plan</div>
            <div class="chip"><span class="chip-dot" style="background:#8b5cf6"></span> Live in 2 minutes</div>
        </div>
    </div>
</section>

<!-- ════ FOOTER ════ -->
<footer>
    <div class="logo">Crafity</div>
    <p>© 2026 Crafity. All rights reserved.</p>
    <div class="footer-links">
        <a href="#">Privacy</a>
        <a href="#">Terms</a>
        <a href="#">Contact</a>
    </div>
</footer>

<script>
(function () {
    /* ── Particle canvas ── */
    const canvas = document.getElementById('particles');
    const ctx = canvas.getContext('2d');
    let W, H, particles = [];

    function resize() {
        W = canvas.width  = canvas.offsetWidth;
        H = canvas.height = canvas.offsetHeight;
    }
    resize();
    window.addEventListener('resize', resize);

    function Particle() {
        this.reset = function () {
            this.x   = Math.random() * W;
            this.y   = H + 10;
            this.vx  = (Math.random() - 0.5) * 0.6;
            this.vy  = -(0.4 + Math.random() * 0.9);
            this.r   = Math.random() > 0.7 ? 1.5 : 1;
            this.a   = 0;
            this.maxA = 0.25 + Math.random() * 0.35;
            this.life = 0;
            this.maxLife = 180 + Math.random() * 220;
        };
        this.reset();
        this.life = Math.random() * this.maxLife;
    }

    for (let i = 0; i < 60; i++) { const p = new Particle(); particles.push(p); }

    function tick() {
        ctx.clearRect(0, 0, W, H);
        particles.forEach(p => {
            p.life += 1;
            if (p.life > p.maxLife) { p.reset(); return; }
            const prog = p.life / p.maxLife;
            p.a = prog < 0.2 ? prog / 0.2 * p.maxA
                 : prog > 0.7 ? (1 - (prog - 0.7) / 0.3) * p.maxA
                 : p.maxA;
            p.x += p.vx; p.y += p.vy;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(255,255,255,${p.a})`;
            ctx.fill();
        });
        requestAnimationFrame(tick);
    }
    tick();

    /* ── Mouse parallax on floating cards ── */
    const floatCards = document.querySelectorAll('.fcard');
    let mx = 0, my = 0, tx = 0, ty = 0;

    document.addEventListener('mousemove', e => {
        mx = (e.clientX / window.innerWidth  - 0.5) * 2;
        my = (e.clientY / window.innerHeight - 0.5) * 2;
    });

    function lerp(a, b, t) { return a + (b - a) * t; }
    function parallaxLoop() {
        tx = lerp(tx, mx, 0.06);
        ty = lerp(ty, my, 0.06);
        floatCards.forEach(c => {
            const d = parseFloat(c.dataset.depth || 10);
            c.style.setProperty('--px', (tx * d) + 'px');
            c.style.setProperty('--py', (ty * d) + 'px');
        });
        requestAnimationFrame(parallaxLoop);
    }
    parallaxLoop();

    /* Apply parallax offset without breaking CSS float animation —
       use margin-left / margin-top so transform (from keyframes) is untouched */
    const styleEl = document.createElement('style');
    styleEl.textContent = `.fcard { margin-left: var(--px,0px); margin-top: var(--py,0px); }`;
    document.head.appendChild(styleEl);

    /* ── Scroll reveal ── */
    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('in'); });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.reveal, .reveal-l, .reveal-r').forEach(el => obs.observe(el));

    /* ── Navbar: dark in hero, white in light sections, dark again in CTA/footer ── */
    const nav    = document.getElementById('nav');
    const heroEl = document.querySelector('.hero');
    const ctaEl  = document.querySelector('.cta');
    const navLinks = nav.querySelectorAll('.nav-links a:not(.nav-cta)');

    function updateNav() {
        const sy      = window.scrollY;
        const heroBot = heroEl.offsetTop + heroEl.offsetHeight;
        const ctaTop  = ctaEl.offsetTop;

        if (sy >= ctaTop - 80) {
            // Dark CTA / footer zone
            nav.style.background    = 'rgba(7,7,15,0.92)';
            nav.style.borderBottom  = '1px solid rgba(255,255,255,0.05)';
            nav.style.boxShadow     = 'none';
            navLinks.forEach(a => { a.style.color = 'rgba(255,255,255,0.55)'; });
        } else if (sy >= heroBot - 80) {
            // Light sections (features + how)
            nav.style.background    = 'rgba(255,255,255,0.92)';
            nav.style.borderBottom  = '1px solid rgba(0,0,0,0.07)';
            nav.style.boxShadow     = '0 1px 12px rgba(0,0,0,0.06)';
            navLinks.forEach(a => { a.style.color = '#6b7280'; });
        } else {
            // Hero zone — white-tinted glass over colorful gradient
            nav.style.background    = sy > 40 ? 'rgba(255,255,255,0.18)' : 'rgba(255,255,255,0.08)';
            nav.style.borderBottom  = '1px solid rgba(255,255,255,0.18)';
            nav.style.boxShadow     = 'none';
            navLinks.forEach(a => { a.style.color = 'rgba(255,255,255,0.90)'; });
        }
    }
    window.addEventListener('scroll', updateNav, { passive: true });
    updateNav();
})();
</script>

</body>
</html>
