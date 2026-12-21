@extends('layouts.admin.app')

@section('title', 'Branch Dashboard')
@section('page-heading', 'Dashboard Overview')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600;700;800&display=swap');

    /* Original colour theme (unchanged) */
    .sb {
        --sb-cream: #EADFD3;
        --sb-cream-2: #DDCEBF;
        --sb-paper: #F4EDE5;
        --sb-mauve: #6B3A24;
        --sb-mauve-deep: #4A2616;
        --sb-choc: #301c0d;
        --sb-blush: #E5D5C6;
        --sb-beige: #D6C5B3;
        --sb-lilac: #BFA990;
        --sb-peach: #CDB8A4;
        --sb-line: #D9C8B7;
        --sb-text: #301c0d;
        --sb-muted: #85705F;
        --sb-card: linear-gradient(160deg, #FFFCF8 0%, #F4EDE5 100%);
        --sb-shadow: 0 10px 28px rgba(48,28,13,.08);
        --sb-shadow-lg: 0 20px 40px rgba(48,28,13,.16);

        box-sizing: border-box;
        padding: 24px;
        border-radius: 26px;
        background:
            radial-gradient(circle at 0% 0%, rgba(255,255,255,.35), transparent 40%),
            radial-gradient(circle at 100% 100%, rgba(107,58,36,.08), transparent 45%),
            var(--sb-cream);
        color: var(--sb-text);
        font-family: 'DM Sans', system-ui, sans-serif;
    }

    .sb *, .sb *::before, .sb *::after { box-sizing: border-box; }

    .sb h2, .sb h3, .sb h4 {
        font-family: 'DM Serif Display', Georgia, serif;
        font-weight: 400;
        letter-spacing: 0;
        color: var(--sb-mauve);
    }

    body.sb-body .sb-sidebar .sidebar-wrapper { scrollbar-width: none; }
    body.sb-body .sb-sidebar .sidebar-wrapper::-webkit-scrollbar { display: none; }

    /* Soft reveal on scroll */
    .sb-reveal { opacity: 0; transform: translateY(18px); transition: opacity .7s ease, transform .7s ease; }
    .sb-reveal.in { opacity: 1; transform: none; }

    /* ================= HERO ================= */
    .sb-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
        min-height: 220px;
        padding: 54px 48px;
        margin-bottom: 28px;
        color: #fff;
        background:
            radial-gradient(rgba(255,255,255,.07) 1px, transparent 1.5px) 0 0 / 7px 7px,
            radial-gradient(circle at 88% 30%, rgba(214,197,179,.30), transparent 45%),
            radial-gradient(circle at 0% 100%, rgba(255,255,255,.08), transparent 40%),
            linear-gradient(135deg, #4A2616, var(--sb-mauve) 55%, var(--sb-mauve-deep));
        clip-path: polygon(
            0 5%, 4% 1%, 9% 6%, 15% 1%, 22% 5%, 30% 0, 38% 5%,
            46% 1%, 54% 6%, 62% 1%, 70% 5%, 78% 0, 86% 5%, 93% 1%, 100% 5%,
            100% 95%, 94% 99%, 87% 94%, 79% 100%, 71% 95%, 63% 99%,
            55% 94%, 47% 100%, 39% 95%, 31% 99%, 23% 94%, 15% 100%,
            8% 95%, 0 99%
        );
        animation: sbFade .8s ease both;
    }

    .sb-hero::after {
        content: "\F4D0";
        font-family: 'bootstrap-icons';
        position: absolute;
        z-index: -1;
        right: 60px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 185px;
        line-height: 1;
        color: rgba(255,255,255,.12);
        pointer-events: none;
    }

    .sb-hero-content { position: relative; z-index: 1; }

    .sb-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.22);
        color: var(--sb-beige);
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: .15em;
        text-transform: uppercase;
    }

    .sb-hero h2 {
        margin: 0 0 12px;
        color: #fff;
        font-size: clamp(2rem, 3vw, 2.8rem);
        line-height: 1.12;
    }

    .sb-hero h2 span { display: block; color: var(--sb-beige); font-style: italic; }

    .sb-hero p {
        max-width: 550px;
        margin: 0;
        color: rgba(255,255,255,.86);
        font-size: .92rem;
        line-height: 1.75;
    }

    .sb-hero-date {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 13px 22px;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 999px;
        background: rgba(255,255,255,.16);
        color: #fff;
        font-size: .84rem;
        font-weight: 600;
        white-space: nowrap;
        backdrop-filter: blur(8px);
    }

    .sb-hero-date i { color: var(--sb-beige); }

    @keyframes sbFade {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: none; }
    }

    /* ================= STAT CARDS ================= */
    .sb-stat-card {
        position: relative;
        height: 100%;
        overflow: hidden;
        padding: 24px;
        border: 1px solid var(--sb-line);
        border-radius: 22px;
        background: var(--sb-card);
        box-shadow: var(--sb-shadow);
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
    }

    .sb-stat-card::before {
        content: '';
        position: absolute;
        inset: 0 0 auto 0;
        height: 4px;
        background: linear-gradient(90deg, var(--stat-color), var(--stat-tint));
        transform: scaleX(.25);
        transform-origin: left;
        transition: transform .45s ease;
    }

    .sb-stat-card:hover {
        transform: translateY(-6px);
        border-color: var(--stat-color);
        box-shadow: var(--sb-shadow-lg);
    }

    .sb-stat-card:hover::before { transform: scaleX(1); }

    .sb-stat-card::after {
        content: '';
        position: absolute;
        right: -34px;
        bottom: -50px;
        width: 128px;
        height: 128px;
        border-radius: 50%;
        background: var(--stat-tint);
        opacity: .55;
        transition: transform .45s ease;
    }

    .sb-stat-card:hover::after { transform: scale(1.35); }

    .sb-stat-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 20px;
    }

    .sb-stat-icon {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 56px;
        height: 56px;
        border-radius: 18px;
        background: var(--stat-tint);
        color: var(--stat-color);
        font-size: 1.4rem;
        transition: all .3s ease;
    }

    .sb-stat-card:hover .sb-stat-icon {
        background: var(--stat-color);
        color: #fff;
        transform: rotate(-8deg) scale(1.06);
    }

    .sb-stat-caption {
        color: var(--sb-muted);
        font-size: .75rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .sb-stat-value {
        position: relative;
        z-index: 1;
        margin: 0 0 18px;
        color: var(--sb-mauve);
        font-family: 'DM Serif Display', Georgia, serif;
        font-size: clamp(1.9rem, 2.5vw, 2.7rem);
        line-height: 1.1;
        overflow-wrap: anywhere;
    }

    .sb-stat-footer {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-top: 14px;
        border-top: 1px dashed var(--sb-line);
    }

    .sb-stat-footer a { color: var(--sb-mauve); font-size: .85rem; font-weight: 700; text-decoration: none; }
    .sb-stat-footer a:hover { color: var(--sb-choc); }

    .sb-stat-arrow {
        display: grid;
        place-items: center;
        width: 36px;
        height: 36px;
        border: 1px solid var(--sb-line);
        border-radius: 50%;
        color: var(--sb-mauve);
        background: var(--sb-cream);
        transition: .25s ease;
    }

    .sb-stat-card:hover .sb-stat-arrow {
        transform: translateX(3px);
        border-color: var(--sb-mauve);
        color: #fff;
        background: var(--sb-mauve);
    }

    /* ================= PANELS ================= */
    .sb-panel {
        height: 100%;
        overflow: hidden;
        border: 1px solid var(--sb-line);
        border-radius: 24px;
        background: var(--sb-card);
        box-shadow: var(--sb-shadow);
    }

    .sb-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 24px 28px 16px;
    }

    .sb-panel-heading { display: flex; align-items: center; gap: 14px; }

    .sb-panel-heading-icon {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        border-radius: 15px;
        color: #fff;
        background: linear-gradient(135deg, var(--sb-mauve), var(--sb-mauve-deep));
        box-shadow: 0 8px 16px rgba(74,38,22,.26);
        font-size: 1.15rem;
    }

    .sb-panel-head h3 {
        position: relative;
        margin: 0;
        padding-bottom: 10px;
        color: var(--sb-mauve);
        font-size: 1.55rem;
    }

    .sb-panel-head h3::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 44px;
        height: 7px;
        background: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='44' height='8' viewBox='0 0 44 8'><path d='M1 4 Q6 0 11 4 T22 4 T33 4 T43 4' fill='none' stroke='%23AD8D77' stroke-width='1.6' stroke-linecap='round'/></svg>") no-repeat;
    }

    .sb-panel-subtitle { display: block; margin-top: 5px; color: var(--sb-muted); font-size: .76rem; }
    .sb-panel-body { padding: 8px 28px 28px; }

    /* ================= TABS ================= */
    .sb-tabs {
        display: inline-flex;
        gap: 4px;
        padding: 4px;
        border: 1px solid var(--sb-line);
        border-radius: 999px;
        background: var(--sb-cream);
    }

    .sb-tabs button {
        padding: 7px 17px;
        border: 0;
        border-radius: 999px;
        background: transparent;
        color: var(--sb-muted);
        font: 700 .8rem 'DM Sans', sans-serif;
        cursor: pointer;
        transition: .2s ease;
    }

    .sb-tabs button:hover { color: var(--sb-choc); }

    .sb-tabs button.active {
        background: linear-gradient(135deg, var(--sb-mauve), var(--sb-mauve-deep));
        color: #fff;
        box-shadow: 0 6px 12px rgba(74,38,22,.26);
    }

    .sb-tabs button:focus-visible { outline: 2px solid var(--sb-choc); outline-offset: 2px; }

    /* ================= SALES CHART ================= */
    .sb-chart-wrap { position: relative; width: 100%; min-height: 280px; }
    .sb-chart-wrap canvas { display: block; width: 100%; height: 280px; }

    .sb-sales-tip {
        position: absolute;
        pointer-events: none;
        z-index: 5;
        padding: 8px 13px;
        border-radius: 12px;
        background: var(--sb-choc);
        color: #fff;
        font-size: .78rem;
        font-weight: 700;
        white-space: nowrap;
        opacity: 0;
        transform: translate(-50%, -130%);
        transition: opacity .15s ease;
        box-shadow: 0 10px 22px rgba(48,28,13,.3);
    }

    .sb-sales-tip small { display: block; color: var(--sb-beige); font-weight: 500; }

    /* ================= QUICK ACTIONS ================= */
    .sb-action-list { display: flex; flex-direction: column; gap: 12px; }

    .sb-action {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        padding: 15px 17px;
        border-radius: 19px;
        color: var(--sb-choc);
        background: var(--tile);
        text-decoration: none;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .sb-action::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(110deg, transparent 30%, rgba(255,255,255,.4) 50%, transparent 70%);
        transform: translateX(-120%);
        transition: transform .6s ease;
    }

    .sb-action:hover::before { transform: translateX(120%); }

    .sb-action:hover {
        transform: translateX(6px);
        box-shadow: 0 14px 26px rgba(48,28,13,.16);
        color: var(--sb-choc);
    }

    .sb-action-icon {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: rgba(255,255,255,.62);
        color: var(--sb-mauve);
        font-size: 1.15rem;
        transition: .25s ease;
    }

    .sb-action:hover .sb-action-icon { background: var(--sb-mauve); color: #fff; transform: rotate(-10deg); }

    .sb-action-text { flex: 1; min-width: 0; line-height: 1.25; }

    .sb-action-text strong {
        display: block;
        color: var(--sb-choc);
        font-family: 'DM Serif Display', Georgia, serif;
        font-size: 1.12rem;
        font-weight: 400;
    }

    .sb-action-text small { display: block; margin-top: 4px; color: rgba(48,28,13,.74); font-size: .72rem; }

    .sb-action-arrow { color: var(--sb-mauve); font-size: .9rem; transition: transform .25s ease; }
    .sb-action:hover .sb-action-arrow { transform: translateX(4px); }

    .sb-action.pink { --tile: var(--sb-blush); }
    .sb-action.beige { --tile: var(--sb-beige); }
    .sb-action.lilac { --tile: var(--sb-lilac); }
    .sb-action.peach { --tile: var(--sb-peach); }

    .sb-action:focus-visible { outline: 2px solid var(--sb-choc); outline-offset: 2px; }

    /* ================= FINANCIAL DONUT ================= */
    .sb-pie-panel {
        position: relative;
        overflow: hidden;
        margin-bottom: 28px;
        border: 1px solid rgba(74,38,22,.1);
        border-radius: 26px;
        background:
            radial-gradient(circle at 90% 0%, rgba(214,197,179,.45), transparent 40%),
            linear-gradient(145deg, #FFFDF9, #F9EFE3);
        box-shadow: 0 16px 40px rgba(74,38,22,.1);
    }

    .sb-pie-content {
        display: grid;
        grid-template-columns: minmax(280px, 1fr) minmax(300px, 1fr);
        align-items: center;
        gap: 36px;
        padding: 8px 34px 34px;
    }

    .sb-pie-stage {
        position: relative;
        width: 100%;
        max-width: 400px;
        aspect-ratio: 1;
        margin: 0 auto;
    }

    .sb-pie-stage::before {
        content: '';
        position: absolute;
        inset: 6%;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(107,58,36,.16), transparent 68%);
        filter: blur(14px);
        animation: sbGlow 4.5s ease-in-out infinite;
    }

    @keyframes sbGlow {
        0%, 100% { opacity: .55; transform: scale(.96); }
        50% { opacity: 1; transform: scale(1.04); }
    }

    #activityPieChart { position: relative; display: block; width: 100%; height: 100%; cursor: pointer; }

    .sb-pie-tip {
        position: absolute;
        z-index: 10;
        pointer-events: none;
        min-width: 160px;
        padding: 12px 15px;
        border-radius: 16px;
        background: var(--sb-choc);
        color: #fff;
        box-shadow: 0 18px 36px rgba(48,28,13,.35);
        opacity: 0;
        transform: translate(-50%, -120%) scale(.92);
        transition: opacity .18s ease, transform .18s ease;
    }

    .sb-pie-tip.show { opacity: 1; transform: translate(-50%, -120%) scale(1); }

    .sb-pie-tip::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: -6px;
        width: 12px;
        height: 12px;
        background: var(--sb-choc);
        transform: translateX(-50%) rotate(45deg);
    }

    .sb-pie-tip b { display: flex; align-items: center; gap: 8px; font-size: .8rem; font-weight: 700; color: var(--sb-beige); }
    .sb-pie-tip b i { width: 10px; height: 10px; border-radius: 50%; }

    .sb-pie-tip strong {
        display: block;
        margin-top: 4px;
        font-family: 'DM Serif Display', Georgia, serif;
        font-size: 1.55rem;
        font-weight: 400;
        line-height: 1.1;
    }

    .sb-pie-tip small { color: rgba(255,255,255,.7); font-size: .72rem; font-weight: 600; }

    .sb-pie-legend { display: flex; flex-direction: column; gap: 14px; }

    .sb-pie-item {
        position: relative;
        overflow: hidden;
        display: grid;
        grid-template-columns: 52px 1fr auto;
        align-items: center;
        gap: 14px;
        padding: 16px 18px 16px 22px;
        border-radius: 20px;
        border: 1px solid var(--sb-line);
        background: rgba(255,255,255,.78);
        cursor: pointer;
        outline: none;
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease, opacity .3s ease;
    }

    .sb-pie-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 5px;
        background: var(--c1);
        transition: width .3s ease;
    }

    .sb-pie-item.active, .sb-pie-item:hover, .sb-pie-item:focus-visible {
        transform: translateX(8px);
        border-color: var(--c1);
        box-shadow: 0 16px 30px rgba(48,28,13,.14);
    }

    .sb-pie-item.active::before, .sb-pie-item:hover::before { width: 9px; }
    .sb-pie-item.dim { opacity: .5; }

    .sb-pie-icon {
        display: grid;
        place-items: center;
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--c1), var(--c2));
        color: #fff;
        font-size: 1.3rem;
        box-shadow: 0 8px 16px rgba(48,28,13,.2);
        transition: transform .3s ease;
    }

    .sb-pie-item.active .sb-pie-icon, .sb-pie-item:hover .sb-pie-icon { transform: rotate(-8deg) scale(1.08); }

    .sb-pie-meta strong {
        display: block;
        margin-bottom: 8px;
        font-family: 'DM Serif Display', Georgia, serif;
        font-size: 1.2rem;
        font-weight: 400;
        color: var(--sb-mauve);
    }

    .sb-pie-bar { display: block; height: 7px; border-radius: 99px; background: var(--sb-cream); overflow: hidden; }

    .sb-pie-bar i {
        display: block;
        height: 100%;
        width: 0;
        border-radius: 99px;
        background: linear-gradient(90deg, var(--c1), var(--c2));
        transition: width 1.1s cubic-bezier(.2,.8,.2,1);
    }

    .sb-pie-num { text-align: right; line-height: 1.15; }
    .sb-pie-num strong { display: block; font-family: 'DM Serif Display', Georgia, serif; font-size: 1.45rem; font-weight: 400; color: var(--sb-choc); white-space: nowrap; }
    .sb-pie-num span { font-size: .78rem; font-weight: 800; color: var(--sb-muted); }

    .sb-pie-empty { padding: 20px; text-align: center; color: var(--sb-muted); font-size: .85rem; }

    /* ================= TABLES ================= */
    .sb-table-panel { display: flex; flex-direction: column; height: 430px; min-height: 430px; }
    .sb-table-panel > .sb-panel-head { flex: 0 0 auto; }

    .sb-table-scroll {
        flex: 1 1 auto;
        min-height: 0;
        overflow: auto;
        scrollbar-width: thin;
        scrollbar-color: #b99a83 #f7f0e9;
    }

    .sb-table-scroll::-webkit-scrollbar { width: 7px; height: 7px; }
    .sb-table-scroll::-webkit-scrollbar-track { background: #f7f0e9; }
    .sb-table-scroll::-webkit-scrollbar-thumb { border-radius: 10px; background: #b99a83; }

    .sb-table { width: 100%; min-width: 850px; margin: 0; border-collapse: separate; border-spacing: 0; }

    .sb-table thead th {
        position: sticky;
        top: 0;
        z-index: 5;
        padding: 14px 18px;
        border-bottom: 1px solid var(--sb-line);
        background: var(--sb-cream-2);
        color: var(--sb-mauve);
        font-size: .76rem;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .sb-table tbody td {
        padding: 15px 18px;
        border-bottom: 1px solid var(--sb-line);
        background: transparent;
        color: var(--sb-text);
        font-size: .82rem;
        vertical-align: middle;
        transition: background .2s ease;
    }

    .sb-table tbody tr:last-child td { border-bottom: 0; }
    .sb-table tbody tr:hover td { background: rgba(234,223,211,.7); }
    .sb-table tbody tr:hover td:first-child { box-shadow: inset 4px 0 0 var(--sb-mauve); }

    .sb-order-number { color: var(--sb-mauve); font-size: .81rem; font-weight: 800; white-space: nowrap; }
    .sb-customer-name { color: var(--sb-text); font-size: .83rem; font-weight: 800; }

    .sb-customer-phone, .sb-order-time, .sb-payment-method {
        display: block;
        margin-top: 4px;
        color: var(--sb-muted);
        font-size: .71rem;
        white-space: nowrap;
    }

    .sb-order-date { font-size: .8rem; font-weight: 700; white-space: nowrap; }
    .sb-amount { color: var(--sb-mauve); font-size: .84rem; font-weight: 800; white-space: nowrap; }

    .sb-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: .68rem;
        font-weight: 800;
        line-height: 1.1;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .sb-badge.paid, .sb-badge.completed, .sb-badge.delivered { color: #347044; background: #e4efdf; }
    .sb-badge.pending, .sb-badge.unpaid, .sb-badge.partially-paid, .sb-badge.processing { color: #946018; background: #f8e6c7; }
    .sb-badge.failed, .sb-badge.cancelled, .sb-badge.rejected { color: #9a3a33; background: #f6d6d3; }
    .sb-badge.refunded { color: #704a91; background: #eee6f7; }
    .sb-badge.confirmed, .sb-badge.ready, .sb-badge.baking { color: #38608d; background: #dfe8f3; }
    .sb-badge.default { color: var(--sb-mauve); background: var(--sb-blush); }

    .sb-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 15px;
        border: 1px solid var(--sb-mauve);
        border-radius: 999px;
        color: #fff;
        background: var(--sb-mauve);
        font-size: .72rem;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .sb-view-btn:hover { transform: translateY(-1px); border-color: var(--sb-choc); color: #fff; background: var(--sb-choc); }

    .sb-link-all {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
        border-radius: 999px;
        color: #fff;
        background: linear-gradient(135deg, var(--sb-mauve), var(--sb-mauve-deep));
        font-size: .76rem;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
        white-space: nowrap;
    }

    .sb-link-all:hover { transform: translateY(-2px); color: #fff; box-shadow: 0 10px 18px rgba(74,38,22,.28); }

    .sb-rank {
        display: inline-grid;
        place-items: center;
        width: 28px;
        height: 28px;
        margin-right: 10px;
        border-radius: 50%;
        background: var(--sb-blush);
        color: var(--sb-mauve);
        font-size: .72rem;
        font-weight: 800;
    }

    tr:nth-child(1) .sb-rank { background: var(--sb-mauve); color: #fff; }
    tr:nth-child(2) .sb-rank { background: var(--sb-lilac); color: var(--sb-choc); }
    tr:nth-child(3) .sb-rank { background: var(--sb-beige); color: var(--sb-choc); }

    /* ================= EMPTY STATES ================= */
    .sb-empty { padding: 36px 16px; text-align: center; }

    .sb-empty-icon {
        display: grid;
        place-items: center;
        width: 88px;
        height: 88px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: var(--sb-blush);
        color: var(--sb-mauve);
        box-shadow: 0 0 0 9px rgba(214,197,179,.45);
        font-size: 2.1rem;
    }

    .sb-empty h4 { margin: 0 0 7px; color: var(--sb-mauve); font-size: 1.45rem; }
    .sb-empty p { max-width: 44ch; margin: 0 auto; color: var(--sb-muted); font-size: .8rem; line-height: 1.6; }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 1199.98px) { .sb-stat-card { padding: 20px; } }

    @media (max-width: 991.98px) {
        .sb { padding: 16px; }
        .sb-hero { padding: 36px 30px; }
        .sb-table-panel { height: 400px; min-height: 400px; }
        .sb-pie-content { grid-template-columns: 1fr; padding: 6px 22px 28px; }
    }

    @media (max-width: 767.98px) {
        .sb { padding: 10px; border-radius: 16px; }
        .sb-hero { align-items: flex-start; flex-direction: column; min-height: auto; padding: 42px 24px; }
        .sb-hero h2 { font-size: 2rem; }
        .sb-hero::after { display: none; }
        .sb-panel-head { padding: 18px 18px 12px; }
        .sb-panel-body { padding: 8px 18px 20px; }
        .sb-panel-head h3 { font-size: 1.3rem; }
        .sb-table-panel { height: 390px; min-height: 390px; }
        .sb-stat-card { padding: 17px; }
        .sb-stat-value { font-size: 2.3rem; }
        .sb-pie-item { grid-template-columns: 44px 1fr auto; padding: 13px 14px 13px 18px; }
        .sb-pie-icon { width: 44px; height: 44px; }
        .sb-pie-num strong { font-size: 1.2rem; }
    }

    @media (max-width: 575.98px) {
        .sb-panel-head { align-items: flex-start; flex-direction: column; }
        .sb-link-all { align-self: flex-start; }
        .sb-tabs { width: 100%; }
        .sb-tabs button { flex: 1; padding: 7px 9px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .sb *, .sb *::before, .sb *::after { transition: none !important; animation: none !important; }
        .sb-reveal { opacity: 1; transform: none; }
    }
</style>

<div class="sb">

    {{-- Welcome Banner --}}
    <section class="sb-hero">
        <div class="sb-hero-content">
            <div class="sb-eyebrow">
                <i class="bi bi-stars"></i>
                ZAPCODEX BAKERY MANAGEMENT
            </div>

            <h2>
                Welcome back,
                <span>{{ $branchAdminName ?? (auth()->user()->name ?? 'Baker') }}!</span>
            </h2>

            <p>
                Deliciously handcrafted cakes and treats.
                Here's how {{ $dashboardScope }} is performing today.
            </p>
        </div>

        <div class="sb-hero-date">
            <i class="bi bi-calendar3"></i>
            {{ now()->format('l, d F Y') }}
        </div>
    </section>

    {{-- Dashboard Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3 sb-reveal">
            <div class="sb-stat-card" style="--stat-tint:#f3e6d8;--stat-color:#87502f;">
                <div class="sb-stat-top">
                    <span class="sb-stat-icon"><i class="bi bi-currency-rupee"></i></span>
                    <span class="sb-stat-caption">Today's Sales</span>
                </div>
                <p class="sb-stat-value" data-count="{{ (float) $todaySales }}" data-decimals="2" data-prefix="₹">&#8377;{{ number_format($todaySales, 2) }}</p>
                <div class="sb-stat-footer">
                    <a href="{{ route('admin.pos.sales') }}">View sales</a>
                    <a href="{{ route('admin.pos.sales') }}" aria-label="View sales">
                        <span class="sb-stat-arrow"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 sb-reveal">
            <div class="sb-stat-card" style="--stat-tint:#e8edf8;--stat-color:#45618f;">
                <div class="sb-stat-top">
                    <span class="sb-stat-icon"><i class="bi bi-bag-check"></i></span>
                    <span class="sb-stat-caption">Today's Orders</span>
                </div>
                <p class="sb-stat-value" data-count="{{ (float) $todayOrders }}" data-decimals="0">{{ number_format($todayOrders) }}</p>
                <div class="sb-stat-footer">
                    <a href="{{ route('admin.orders.index') }}">View orders</a>
                    <a href="{{ route('admin.orders.index') }}" aria-label="View orders">
                        <span class="sb-stat-arrow"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 sb-reveal">
            <div class="sb-stat-card" style="--stat-tint:#e6f0e7;--stat-color:#39734c;">
                <div class="sb-stat-top">
                    <span class="sb-stat-icon"><i class="bi bi-people"></i></span>
                    <span class="sb-stat-caption">Total Customers</span>
                </div>
                <p class="sb-stat-value" data-count="{{ (float) $totalCustomers }}" data-decimals="0">{{ number_format($totalCustomers) }}</p>
                <div class="sb-stat-footer">
                    <a href="{{ route('admin.customers.index') }}">View customers</a>
                    <a href="{{ route('admin.customers.index') }}" aria-label="View customers">
                        <span class="sb-stat-arrow"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 sb-reveal">
            <div class="sb-stat-card" style="--stat-tint:#f8ebdb;--stat-color:#a16a28;">
                <div class="sb-stat-top">
                    <span class="sb-stat-icon"><i class="bi bi-exclamation-triangle"></i></span>
                    <span class="sb-stat-caption">Low Stock Products</span>
                </div>
                <p class="sb-stat-value" data-count="{{ (float) $lowStockProducts }}" data-decimals="0">{{ number_format($lowStockProducts) }}</p>
                <div class="sb-stat-footer">
                    <a href="{{ route('admin.stock.index') }}">Check inventory</a>
                    <a href="{{ route('admin.stock.index') }}" aria-label="Check inventory">
                        <span class="sb-stat-arrow"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Sales Overview and Quick Actions --}}
    <div class="row g-3 mb-4">

        <div class="col-lg-8 sb-reveal">
            <section class="sb-panel">
                <div class="sb-panel-head">
                    <div class="sb-panel-heading">
                        <span class="sb-panel-heading-icon"><i class="bi bi-graph-up-arrow"></i></span>
                        <div>
                            <h3>Sales Overview</h3>
                            <span class="sb-panel-subtitle">Monitor your bakery sales performance</span>
                        </div>
                    </div>

                    <div class="sb-tabs" role="tablist" aria-label="Sales period">
                        <button type="button" class="active" data-period="daily">Daily</button>
                        <button type="button" data-period="weekly">Weekly</button>
                        <button type="button" data-period="monthly">Monthly</button>
                    </div>
                </div>

                <div class="sb-panel-body">
                    <div class="sb-chart-wrap">
                        <canvas id="salesChart" aria-label="Sales overview chart"></canvas>
                        <div class="sb-sales-tip" id="salesTip"></div>

                        <p id="salesChartEmpty" class="text-center mt-3 mb-0" style="color:var(--sb-muted);display:none;">
                            No recorded sales for this period yet.
                        </p>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-lg-4 sb-reveal">
            <section class="sb-panel">
                <div class="sb-panel-head">
                    <div class="sb-panel-heading">
                        <span class="sb-panel-heading-icon"><i class="bi bi-lightning-charge"></i></span>
                        <div>
                            <h3>Quick Actions</h3>
                            <span class="sb-panel-subtitle">Your everyday shortcuts</span>
                        </div>
                    </div>
                </div>

                <div class="sb-panel-body">
                    <div class="sb-action-list">

                        <a href="{{ route('admin.products.create') }}" class="sb-action pink">
                            <span class="sb-action-icon"><i class="bi bi-plus-circle"></i></span>
                            <span class="sb-action-text">
                                <strong>Add New Product</strong>
                                <small>Create and manage bakery products</small>
                            </span>
                            <i class="bi bi-arrow-right sb-action-arrow"></i>
                        </a>

                        <a href="{{ route('admin.pos.index') }}" class="sb-action beige">
                            <span class="sb-action-icon"><i class="bi bi-receipt"></i></span>
                            <span class="sb-action-text">
                                <strong>Open POS Billing</strong>
                                <small>Counter sales and invoices</small>
                            </span>
                            <i class="bi bi-arrow-right sb-action-arrow"></i>
                        </a>

                        <a href="{{ route('admin.orders.create') }}" class="sb-action lilac">
                            <span class="sb-action-icon"><i class="bi bi-box-seam"></i></span>
                            <span class="sb-action-text">
                                <strong>Create New Order</strong>
                                <small>Record a customer order</small>
                            </span>
                            <i class="bi bi-arrow-right sb-action-arrow"></i>
                        </a>

                        <a href="{{ route('admin.supplier-purchases.create') }}" class="sb-action peach">
                            <span class="sb-action-icon"><i class="bi bi-cart-plus"></i></span>
                            <span class="sb-action-text">
                                <strong>Add Purchase</strong>
                                <small>Manage supplier purchases</small>
                            </span>
                            <i class="bi bi-arrow-right sb-action-arrow"></i>
                        </a>

                    </div>
                </div>
            </section>
        </div>

    </div>

    {{-- Financial Overview --}}
    <section class="sb-pie-panel sb-reveal">
        <div class="sb-panel-head">
            <div class="sb-panel-heading">
                <span class="sb-panel-heading-icon"><i class="bi bi-pie-chart-fill"></i></span>
                <div>
                    <h3>Financial Overview</h3>
                    <span class="sb-panel-subtitle">Paid orders, product sales and paid expenses</span>
                </div>
            </div>
        </div>

        <div class="sb-pie-content">
            <div class="sb-pie-stage" id="pieStage">
                <canvas id="activityPieChart" aria-label="Financial overview donut chart" role="img"></canvas>
                <div class="sb-pie-tip" id="pieTip"></div>
            </div>

            <div id="activityPieLegend" class="sb-pie-legend"></div>
        </div>
    </section>

    {{-- Recent Orders --}}
    <section class="sb-panel sb-table-panel mb-4 sb-reveal">
        <div class="sb-panel-head">
            <div class="sb-panel-heading">
                <span class="sb-panel-heading-icon"><i class="bi bi-receipt-cutoff"></i></span>
                <div>
                    <h3>Recent Orders</h3>
                    <span class="sb-panel-subtitle">Your latest five orders across accessible branches</span>
                </div>
            </div>

            <a href="{{ route('admin.orders.index') }}" class="sb-link-all">
                View all orders <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="sb-table-scroll">
            <table class="table sb-table align-middle">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Order Date</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Order Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentOrders as $order)

                        @php
                            $paymentStatus = strtolower(str_replace('_', '-', $order->payment_status ?? 'pending'));
                            $orderStatus   = strtolower(str_replace('_', '-', $order->order_status ?? 'pending'));

                            $customerName = $order->customer_name
                                ?: ($order->customer?->name ?? 'Walk-in Customer');

                            $customerPhone = $order->customer_phone
                                ?: ($order->customer?->phone ?? null);

                            $paymentMethod = $order->payment_method
                                ? str_replace('_', ' ', $order->payment_method)
                                : 'Not specified';

                            $knownStatuses = [
                                'paid', 'pending', 'unpaid', 'partially-paid',
                                'failed', 'completed', 'delivered', 'processing',
                                'cancelled', 'rejected', 'confirmed', 'ready',
                                'baking', 'refunded'
                            ];

                            $orderBadgeClass   = in_array($orderStatus, $knownStatuses, true) ? $orderStatus : 'default';
                            $paymentBadgeClass = in_array($paymentStatus, $knownStatuses, true) ? $paymentStatus : 'default';
                        @endphp

                        <tr>
                            <td><span class="sb-order-number">{{ $order->order_number ?: '#'.$order->id }}</span></td>

                            <td>
                                <span class="sb-customer-name">{{ $customerName }}</span>
                                @if($customerPhone)
                                    <span class="sb-customer-phone">
                                        <i class="bi bi-telephone me-1"></i>{{ $customerPhone }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="sb-order-date">{{ $order->created_at?->format('d M Y') ?? '-' }}</span>
                                <span class="sb-order-time">{{ $order->created_at?->format('h:i A') ?? '' }}</span>
                            </td>

                            <td>
                                <span class="sb-amount">&#8377;{{ number_format((float) $order->grand_total, 2) }}</span>
                            </td>

                            <td>
                                <span class="sb-badge {{ $paymentBadgeClass }}">{{ str_replace('-', ' ', $paymentStatus) }}</span>
                                <span class="sb-payment-method">{{ ucfirst($paymentMethod) }}</span>
                            </td>

                            <td>
                                <span class="sb-badge {{ $orderBadgeClass }}">{{ str_replace('-', ' ', $orderStatus) }}</span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.orders.show', $order) }}" class="sb-view-btn" title="View order details">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="sb-empty">
                                    <div class="sb-empty-icon"><i class="bi bi-inbox"></i></div>
                                    <h4>No orders yet</h4>
                                    <p>New cake and bakery orders will appear here as soon as they are placed.</p>
                                    <a href="{{ route('admin.orders.create') }}" class="sb-view-btn mt-3">
                                        <i class="bi bi-plus-circle"></i> Create First Order
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Top Selling Products --}}
    <section class="sb-panel sb-table-panel sb-reveal">
        <div class="sb-panel-head">
            <div class="sb-panel-heading">
                <span class="sb-panel-heading-icon"><i class="bi bi-trophy"></i></span>
                <div>
                    <h3>Top Selling Products</h3>
                    <span class="sb-panel-subtitle">Your best-performing bakery products</span>
                </div>
            </div>

            <a href="{{ route('admin.products.index') }}" class="sb-link-all">
                View all products <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="sb-table-scroll">
            <table class="table sb-table align-middle">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Units Sold</th>
                        <th>Total Revenue</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($topSellingProducts as $product)

                        <tr>
                            <td class="fw-bold">
                                <span class="sb-rank">{{ $loop->iteration }}</span>{{ $product->product_name }}
                            </td>
                            <td>{{ $product->category_name }}</td>
                            <td>{{ number_format((float) $product->units_sold, 3) }}</td>
                            <td class="sb-amount">&#8377;{{ number_format((float) $product->total_revenue, 2) }}</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">
                                <div class="sb-empty">
                                    <div class="sb-empty-icon"><i class="bi bi-cake2"></i></div>
                                    <h4>No product sales yet</h4>
                                    <p>Your best-selling cakes, pastries and breads will be ranked here.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const money = v => new Intl.NumberFormat('en-IN', {
        style: 'currency', currency: 'INR', maximumFractionDigits: 0
    }).format(v);

    const moneyCompact = v => {
        if (v >= 10000000) return '\u20B9' + (v / 10000000).toFixed(2) + ' Cr';
        if (v >= 100000)   return '\u20B9' + (v / 100000).toFixed(2) + ' L';
        return money(v);
    };

    /* =========================================================
       0) SCROLL REVEAL + STAT COUNT-UP
       ========================================================= */
    const reveals = document.querySelectorAll('.sb-reveal');

    function countUp(el) {
        const target = parseFloat(el.dataset.count);
        if (!Number.isFinite(target) || reduce) return;

        const decimals = parseInt(el.dataset.decimals || '0', 10);
        const prefix   = el.dataset.prefix || '';
        const duration = 1100;
        const t0 = performance.now();

        (function tick(now) {
            const p = Math.min(1, (now - t0) / duration);
            const eased = 1 - Math.pow(1 - p, 3);

            el.textContent = prefix + (target * eased).toLocaleString('en-IN', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            });

            if (p < 1) requestAnimationFrame(tick);
        })(t0);
    }

    if ('IntersectionObserver' in window && !reduce) {
        const io = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('in');
                entry.target.querySelectorAll('[data-count]').forEach(countUp);
                io.unobserve(entry.target);
            });
        }, { threshold: 0.12 });

        reveals.forEach((el, i) => {
            el.style.transitionDelay = (i % 4) * 80 + 'ms';
            io.observe(el);
        });
    } else {
        reveals.forEach(el => el.classList.add('in'));
    }

    let redrawSales = null;
    let redrawPie = null;

    /* =========================================================
       1) SALES LINE CHART
       ========================================================= */
    const canvas = document.getElementById('salesChart');

    if (canvas && canvas.getContext('2d')) {
        const context      = canvas.getContext('2d');
        const chartData    = @json($salesChart);
        const buttons      = document.querySelectorAll('.sb-tabs button[data-period]');
        const emptyMessage = document.getElementById('salesChartEmpty');
        const tip          = document.getElementById('salesTip');

        let currentPeriod = 'daily';
        let livePoints = [];
        let liveLabels = [];
        let liveValues = [];

        function drawSalesChart(period, hoverIndex = -1) {
            const data = chartData && chartData[period];

            if (!data) {
                emptyMessage.style.display = 'block';
                return;
            }

            const labels = Array.isArray(data.labels) ? data.labels : [];
            const values = Array.isArray(data.values)
                ? data.values.map(v => {
                    const n = Number(v);
                    return Number.isFinite(n) ? Math.max(0, n) : 0;
                })
                : [];

            liveLabels = labels;
            liveValues = values;

            emptyMessage.style.display = values.some(v => v > 0) ? 'none' : 'block';

            const width  = Math.max(canvas.clientWidth || 600, 280);
            const height = 280;
            const ratio  = Math.max(window.devicePixelRatio || 1, 1);

            canvas.width  = Math.round(width * ratio);
            canvas.height = Math.round(height * ratio);

            context.setTransform(ratio, 0, 0, ratio, 0, 0);
            context.clearRect(0, 0, width, height);

            const left = 65, right = 18, top = 18, bottom = 42;
            const chartWidth  = Math.max(width - left - right, 1);
            const chartHeight = height - top - bottom;

            const maxValue = Math.max(...values, 100);
            const step = maxValue / 4;

            context.font = '12px DM Sans, sans-serif';
            context.textAlign = 'right';
            context.textBaseline = 'middle';

            for (let i = 0; i <= 4; i++) {
                const y = top + chartHeight - (i / 4) * chartHeight;
                const value = step * i;

                context.beginPath();
                context.strokeStyle = '#D9C8B7';
                context.setLineDash([4, 5]);
                context.lineWidth = 1;
                context.moveTo(left, y);
                context.lineTo(width - right, y);
                context.stroke();
                context.setLineDash([]);

                context.fillStyle = '#85705F';
                context.fillText(value >= 1000 ? (value / 1000).toFixed(1) + 'k' : value.toFixed(0), left - 10, y);
            }

            if (!values.length) return;

            const points = values.map((value, index) => ({
                x: left + (values.length === 1 ? chartWidth / 2 : index * chartWidth / (values.length - 1)),
                y: top + chartHeight - (value / (maxValue * 1.15)) * chartHeight
            }));

            livePoints = points;

            const area = context.createLinearGradient(0, top, 0, top + chartHeight);
            area.addColorStop(0, 'rgba(107,58,36,.30)');
            area.addColorStop(1, 'rgba(107,58,36,0)');

            context.beginPath();
            context.moveTo(points[0].x, top + chartHeight);
            points.forEach(p => context.lineTo(p.x, p.y));
            context.lineTo(points[points.length - 1].x, top + chartHeight);
            context.closePath();
            context.fillStyle = area;
            context.fill();

            const stroke = context.createLinearGradient(left, 0, width - right, 0);
            stroke.addColorStop(0, '#9A6243');
            stroke.addColorStop(1, '#4A2616');

            context.beginPath();
            context.strokeStyle = stroke;
            context.lineWidth = 3.5;
            context.lineJoin = 'round';
            context.lineCap = 'round';
            points.forEach((p, i) => i === 0 ? context.moveTo(p.x, p.y) : context.lineTo(p.x, p.y));
            context.stroke();

            if (hoverIndex >= 0 && points[hoverIndex]) {
                context.beginPath();
                context.strokeStyle = 'rgba(74,38,22,.35)';
                context.setLineDash([5, 5]);
                context.moveTo(points[hoverIndex].x, top);
                context.lineTo(points[hoverIndex].x, top + chartHeight);
                context.stroke();
                context.setLineDash([]);
            }

            points.forEach((p, i) => {
                const hot = i === hoverIndex;

                context.beginPath();
                context.fillStyle = hot ? 'rgba(107,58,36,.25)' : '#F4EDE5';
                context.arc(p.x, p.y, hot ? 11 : 6, 0, Math.PI * 2);
                context.fill();

                context.beginPath();
                context.fillStyle = hot ? '#6B3A24' : '#4A2616';
                context.arc(p.x, p.y, hot ? 6 : 3.5, 0, Math.PI * 2);
                context.fill();
            });

            context.fillStyle = '#85705F';
            context.textAlign = 'center';
            context.textBaseline = 'top';

            const labelEvery = Math.max(1, Math.ceil(labels.length / 7));

            labels.forEach((label, index) => {
                if ((index % labelEvery === 0 || index === labels.length - 1) && points[index]) {
                    context.fillText(String(label), points[index].x, height - 29);
                }
            });
        }

        canvas.addEventListener('mousemove', function (e) {
            if (!livePoints.length) return;

            const mx = e.clientX - canvas.getBoundingClientRect().left;

            let best = -1, bestDist = 28;
            livePoints.forEach((p, i) => {
                const d = Math.abs(p.x - mx);
                if (d < bestDist) { bestDist = d; best = i; }
            });

            drawSalesChart(currentPeriod, best);

            if (best >= 0) {
                tip.innerHTML = '&#8377;' + liveValues[best].toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                              + '<small>' + liveLabels[best] + '</small>';
                tip.style.left = livePoints[best].x + 'px';
                tip.style.top  = livePoints[best].y + 'px';
                tip.style.opacity = 1;
            } else {
                tip.style.opacity = 0;
            }
        });

        canvas.addEventListener('mouseleave', function () {
            tip.style.opacity = 0;
            drawSalesChart(currentPeriod);
        });

        buttons.forEach(button => {
            button.addEventListener('click', function () {
                currentPeriod = this.dataset.period;
                buttons.forEach(item => item.classList.remove('active'));
                this.classList.add('active');
                drawSalesChart(currentPeriod);
            });
        });

        drawSalesChart(currentPeriod);
        redrawSales = () => drawSalesChart(currentPeriod);
    }

    /* =========================================================
       2) FINANCIAL DONUT CHART
          Data: $financialChart['labels'], $financialChart['values']
       ========================================================= */
    const pieCanvas = document.getElementById('activityPieChart');
    const pieLegend = document.getElementById('activityPieLegend');
    const pieStage  = document.getElementById('pieStage');
    const pieTip    = document.getElementById('pieTip');

    if (pieCanvas && pieLegend && pieStage) {

        const rawLabels = @json($financialChart['labels'] ?? []);
        const rawValues = @json($financialChart['values'] ?? []);

        // Theme-matched palette: chocolate, caramel, sage, taupe
        const palette = [
            { c1: '#4A2616', c2: '#8A5A3E', icon: 'bi-bag-check' },
            { c1: '#C18A5B', c2: '#E3BC93', icon: 'bi-cake2' },
            { c1: '#829477', c2: '#AAB9A0', icon: 'bi-wallet2' },
            { c1: '#AD8D77', c2: '#D6C5B3', icon: 'bi-graph-up' }
        ];

        const slices = rawLabels.map((label, i) => ({
            label: String(label),
            value: Math.max(0, Number(rawValues[i]) || 0),
            ...palette[i % palette.length]
        }));

        const pctx  = pieCanvas.getContext('2d');
        const total = slices.reduce((s, x) => s + x.value, 0);

        let size  = 400;
        let hover = -1;
        let intro = reduce ? 1 : 0;
        const pop = slices.map(() => 0);
        let raf = null;

        // ---------- Legend ----------
        pieLegend.innerHTML = '';

        const legendEls = slices.map((s, i) => {
            const pct = total ? (s.value / total) * 100 : 0;
            const el = document.createElement('div');

            el.className = 'sb-pie-item';
            el.tabIndex = 0;
            el.style.setProperty('--c1', s.c1);
            el.style.setProperty('--c2', s.c2);

            el.innerHTML =
                '<span class="sb-pie-icon"><i class="bi ' + s.icon + '"></i></span>' +
                '<span class="sb-pie-meta"><strong></strong>' +
                '<span class="sb-pie-bar"><i data-w="' + pct.toFixed(1) + '"></i></span></span>' +
                '<span class="sb-pie-num"><strong>' + money(s.value) + '</strong><span>' + pct.toFixed(1) + '%</span></span>';

            el.querySelector('.sb-pie-meta strong').textContent = s.label;

            el.addEventListener('mouseenter', () => setHover(i));
            el.addEventListener('mouseleave', () => setHover(-1));
            el.addEventListener('focus', () => setHover(i));
            el.addEventListener('blur', () => setHover(-1));

            pieLegend.appendChild(el);
            return el;
        });

        if (!total) {
            pieLegend.innerHTML = '<div class="sb-pie-empty">Paid orders, product sales and paid expenses will appear here.</div>';
        }

        setTimeout(() => {
            pieLegend.querySelectorAll('.sb-pie-bar i').forEach(b => b.style.width = b.dataset.w + '%');
        }, 300);

        function setHover(i) {
            hover = i;
            legendEls.forEach((el, k) => {
                el.classList.toggle('active', k === i);
                el.classList.toggle('dim', i !== -1 && k !== i);
            });
            if (i === -1) pieTip.classList.remove('show');
            kick();
        }

        // ---------- Drawing ----------
        const easeOut = t => 1 - Math.pow(1 - t, 3);

        function draw() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            size = pieStage.clientWidth || 400;

            pieCanvas.width  = Math.round(size * ratio);
            pieCanvas.height = Math.round(size * ratio);
            pctx.setTransform(ratio, 0, 0, ratio, 0, 0);
            pctx.clearRect(0, 0, size, size);

            const cx = size / 2, cy = size / 2;
            const outer = size * 0.40;
            const inner = size * 0.25;
            const e = easeOut(intro);

            // track ring behind slices
            pctx.beginPath();
            pctx.arc(cx, cy, (outer + inner) / 2, 0, Math.PI * 2);
            pctx.strokeStyle = 'rgba(214,197,179,.45)';
            pctx.lineWidth = outer - inner + size * 0.04;
            pctx.stroke();

            if (!total) {
                pctx.fillStyle = '#85705F';
                pctx.textAlign = 'center';
                pctx.textBaseline = 'middle';
                pctx.font = '600 ' + size * 0.04 + 'px DM Sans, sans-serif';
                pctx.fillText('No financial data', cx, cy);
                return;
            }

            let start = -Math.PI / 2;
            const gap = 0.035;
            const sweepEnd = -Math.PI / 2 + Math.PI * 2 * e;

            slices.forEach((s, i) => {
                if (s.value <= 0) return;

                const a0 = start;
                const a1 = start + (s.value / total) * Math.PI * 2;
                start = a1;

                const visibleEnd = Math.min(a1, sweepEnd);
                if (visibleEnd <= a0) return;

                const mid  = (a0 + a1) / 2;
                const lift = pop[i] * size * 0.035;
                const ox = Math.cos(mid) * lift;
                const oy = Math.sin(mid) * lift;
                const r1 = outer + pop[i] * size * 0.025;
                const r0 = inner - pop[i] * size * 0.01;
                const endA = Math.max(visibleEnd - gap, a0 + gap + 0.001);

                const g = pctx.createLinearGradient(cx - outer, cy - outer, cx + outer, cy + outer);
                g.addColorStop(0, s.c2);
                g.addColorStop(1, s.c1);

                pctx.save();
                pctx.shadowColor = hover === i ? 'rgba(74,38,22,.5)' : 'rgba(74,38,22,.22)';
                pctx.shadowBlur = hover === i ? 24 : 10;
                pctx.shadowOffsetY = hover === i ? 6 : 4;
                pctx.globalAlpha = (hover === -1 || hover === i) ? 1 : 0.42;

                pctx.beginPath();
                pctx.arc(cx + ox, cy + oy, r1, a0 + gap, endA);
                pctx.arc(cx + ox, cy + oy, r0, endA, a0 + gap, true);
                pctx.closePath();
                pctx.fillStyle = g;
                pctx.fill();
                pctx.restore();

                const pct = (s.value / total) * 100;
                if (pct >= 6 && e > 0.95) {
                    const lr = (r1 + r0) / 2;
                    pctx.save();
                    pctx.globalAlpha = (hover === -1 || hover === i) ? 1 : 0.5;
                    pctx.fillStyle = '#fff';
                    pctx.textAlign = 'center';
                    pctx.textBaseline = 'middle';
                    pctx.font = '800 ' + size * 0.035 + 'px DM Sans, sans-serif';
                    pctx.shadowColor = 'rgba(48,28,13,.45)';
                    pctx.shadowBlur = 4;
                    pctx.fillText(Math.round(pct) + '%', cx + ox + Math.cos(mid) * lr, cy + oy + Math.sin(mid) * lr);
                    pctx.restore();
                }
            });

            // centre disc
            pctx.save();
            pctx.shadowColor = 'rgba(74,38,22,.18)';
            pctx.shadowBlur = 18;
            pctx.beginPath();
            pctx.arc(cx, cy, inner - size * 0.02, 0, Math.PI * 2);
            pctx.fillStyle = '#FFFCF8';
            pctx.fill();
            pctx.restore();

            pctx.beginPath();
            pctx.arc(cx, cy, inner - size * 0.02, 0, Math.PI * 2);
            pctx.strokeStyle = 'rgba(217,200,183,.9)';
            pctx.lineWidth = 1.5;
            pctx.stroke();

            // centre text
            const active = hover >= 0 ? slices[hover] : null;
            const shown  = (active ? active.value : total) * e;

            pctx.textAlign = 'center';
            pctx.textBaseline = 'middle';

            pctx.fillStyle = '#85705F';
            pctx.font = '700 ' + size * 0.03 + 'px DM Sans, sans-serif';
            pctx.fillText(active ? active.label.toUpperCase() : 'TOTAL VALUE', cx, cy - size * 0.06);

            pctx.fillStyle = '#4A2616';
            pctx.font = '400 ' + size * (moneyCompact(shown).length > 9 ? 0.07 : 0.085) + 'px DM Serif Display, Georgia, serif';
            pctx.fillText(moneyCompact(shown), cx, cy + size * 0.012);

            if (active) {
                pctx.fillStyle = '#6B3A24';
                pctx.font = '800 ' + size * 0.032 + 'px DM Sans, sans-serif';
                pctx.fillText(((active.value / total) * 100).toFixed(1) + '% of total', cx, cy + size * 0.075);
            }
        }

        // ---------- Animation loop ----------
        function frame() {
            let moving = false;

            if (intro < 1) {
                intro = Math.min(1, intro + 0.025);
                moving = true;
            }

            slices.forEach((s, i) => {
                const target = hover === i ? 1 : 0;
                const diff = target - pop[i];
                if (Math.abs(diff) > 0.01) {
                    pop[i] += diff * 0.22;
                    moving = true;
                } else {
                    pop[i] = target;
                }
            });

            draw();
            raf = moving ? requestAnimationFrame(frame) : null;
        }

        function kick() {
            if (!raf) raf = requestAnimationFrame(frame);
        }

        // ---------- Hit test ----------
        function sliceAt(mx, my) {
            if (!total) return -1;

            const dx = mx - size / 2, dy = my - size / 2;
            const dist = Math.hypot(dx, dy);

            if (dist < size * 0.22 || dist > size * 0.45) return -1;

            let ang = Math.atan2(dy, dx) + Math.PI / 2;
            if (ang < 0) ang += Math.PI * 2;

            let acc = 0;
            for (let i = 0; i < slices.length; i++) {
                const span = (slices[i].value / total) * Math.PI * 2;
                if (slices[i].value > 0 && ang >= acc && ang < acc + span) return i;
                acc += span;
            }
            return -1;
        }

        pieCanvas.addEventListener('mousemove', function (e) {
            const rect = pieCanvas.getBoundingClientRect();
            const mx = e.clientX - rect.left;
            const my = e.clientY - rect.top;
            const i = sliceAt(mx, my);

            if (i !== hover) setHover(i);

            if (i >= 0) {
                const s = slices[i];
                pieTip.innerHTML =
                    '<b><i style="background:' + s.c2 + '"></i><span></span></b>' +
                    '<strong>' + money(s.value) + '</strong>' +
                    '<small>' + ((s.value / total) * 100).toFixed(1) + '% of total value</small>';
                pieTip.querySelector('span').textContent = s.label;
                pieTip.style.left = mx + 'px';
                pieTip.style.top  = my + 'px';
                pieTip.classList.add('show');
            } else {
                pieTip.classList.remove('show');
            }
        });

        pieCanvas.addEventListener('mouseleave', () => setHover(-1));

        pieCanvas.addEventListener('touchstart', function (e) {
            const t = e.touches[0];
            const rect = pieCanvas.getBoundingClientRect();
            setHover(sliceAt(t.clientX - rect.left, t.clientY - rect.top));
        }, { passive: true });

        // play the draw-in when the chart scrolls into view
        if ('IntersectionObserver' in window && !reduce) {
            draw();
            const io2 = new IntersectionObserver(entries => {
                if (entries[0].isIntersecting) { kick(); io2.disconnect(); }
            }, { threshold: 0.25 });
            io2.observe(pieStage);
        } else {
            intro = 1;
            draw();
        }

        redrawPie = draw;
    }

    /* =========================================================
       3) RESIZE
       ========================================================= */
    let resizeFrame = null;

    window.addEventListener('resize', function () {
        if (resizeFrame) cancelAnimationFrame(resizeFrame);

        resizeFrame = requestAnimationFrame(function () {
            if (redrawSales) redrawSales();
            if (redrawPie) redrawPie();
            resizeFrame = null;
        });
    });
});
</script>

@endsection