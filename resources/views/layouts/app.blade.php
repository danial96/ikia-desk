<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IKIA Desk') — IKIA Desk</title>
    <link rel="icon" type="image/png" href="{{ asset('logo-dark.png') }}">
    <link rel="shortcut icon" href="{{ asset('logo-dark.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('icon-192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>try { var m = localStorage.getItem('lite_ui'); if (m === 'on' || m === 'auto-on') document.documentElement.classList.add('lite'); } catch (e) {}</script>
    @auth<style id="theme-live">{!! \App\Support\Themes::styleRules(\App\Support\Themes::css(auth()->user())) !!}</style>@endauth
    <style>
        * { box-sizing: border-box; }
        [x-cloak] { display: none !important; }

        /* ─── Full-screen background ─── */
        body {
            margin: 0;
            /* Match Bitrix24's system font stack */
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Ubuntu, 'Helvetica Neue', Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';
            background: #0b0f35;
            min-height: 100vh;
            overflow-x: hidden;
        }

        #bg-canvas {
            position: fixed;
            inset: 0;
            z-index: 0;
            background: #0b0f35;
            overflow: hidden;
        }

        /* Layer 1 — rich blue/purple base sweep */
        #bg-canvas .bg-base {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 90% 70% at 10% 50%,  rgba(0,120,255,.75)   0%, transparent 55%),
                radial-gradient(ellipse 70% 80% at 90% 40%,  rgba(130,0,240,.70)   0%, transparent 55%),
                radial-gradient(ellipse 60% 50% at 50% 100%, rgba(0,60,180,.55)    0%, transparent 55%);
        }

        /* Layer 2 — bright highlights */
        #bg-canvas::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 50% 40% at 20% 20%,  rgba(0,200,255,.55)   0%, transparent 55%),
                radial-gradient(ellipse 40% 35% at 75% 70%,  rgba(180,40,255,.45)  0%, transparent 50%),
                radial-gradient(ellipse 35% 30% at 55% 45%,  rgba(0,140,255,.30)   0%, transparent 50%);
        }

        /* Layer 3 — wave / sweep shapes */
        #bg-canvas::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 120% 25% at 50% 60%, rgba(60,0,180,.35)    0%, transparent 60%),
                radial-gradient(ellipse 30% 50% at 5%  80%,  rgba(0,220,200,.30)   0%, transparent 55%);
        }

        /* Animated floating accent */
        .bg-orb3 {
            position: absolute;
            top: 15%;
            left: 30%;
            width: 500px;
            height: 300px;
            background: radial-gradient(ellipse, rgba(0,180,255,.22) 0%, transparent 65%);
            border-radius: 50%;
            animation: float3 18s ease-in-out infinite;
        }
        .bg-orb4 {
            position: absolute;
            bottom: 5%;
            right: 20%;
            width: 400px;
            height: 250px;
            background: radial-gradient(ellipse, rgba(160,0,255,.18) 0%, transparent 65%);
            border-radius: 50%;
            animation: float1 22s ease-in-out infinite reverse;
        }

        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes float1 { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(30px,-40px) scale(1.06)} }
        @keyframes float2 { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(-35px,30px) scale(1.08)} }
        @keyframes float3 { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(20px,35px) scale(0.96)} }
        @keyframes ikiaFadeUp   { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
        @keyframes ikiaFadeIn   { from{opacity:0} to{opacity:1} }
        @keyframes ikiaSlideIn  { from{opacity:0;transform:translateX(-12px)} to{opacity:1;transform:translateX(0)} }
        @keyframes ikirPulseRing{ 0%{box-shadow:0 0 0 0 rgba(0,212,232,.45)} 70%{box-shadow:0 0 0 8px rgba(0,212,232,0)} 100%{box-shadow:0 0 0 0 rgba(0,212,232,0)} }
        @keyframes shimmer      { 0%{background-position:-400px 0} 100%{background-position:400px 0} }
        @keyframes vnPulse      { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(.8)} }

        /* ── Global smooth interactions ── */
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        /* Page fade-in on load */
        #app-shell { animation: ikiaFadeIn .35s ease both; }

        /* GPU layer for backdrop-filter elements */
        #sidebar, #topbar { transform: translateZ(0); will-change: transform; }

        /* Card hover lift */
        .ikia-card-hover {
            transition: transform .22s cubic-bezier(.34,1.56,.64,1), box-shadow .22s ease !important;
        }
        .ikia-card-hover:hover {
            transform: translateY(-3px) !important;
            box-shadow: 0 8px 28px rgba(0,0,0,.28) !important;
        }

        /* Button active press */
        .ikia-btn { transition: opacity .18s, box-shadow .18s, transform .12s !important; }
        .ikia-btn:active { transform: scale(.96) !important; }

        /* Nav link smooth */
        .nav-link { transition: background .18s cubic-bezier(.4,0,.2,1), color .18s, padding-left .18s !important; }
        .nav-link:hover { padding-left: 22px !important; }

        /* Smooth avatar ring pulse on online */
        .avatar-online { animation: ikirPulseRing 2.4s cubic-bezier(.455,.03,.515,.955) infinite; }

        /* Content section staggered fade-in */
        .ikia-fade-1 { animation: ikiaFadeUp .38s .05s ease both; }
        .ikia-fade-2 { animation: ikiaFadeUp .38s .12s ease both; }
        .ikia-fade-3 { animation: ikiaFadeUp .38s .19s ease both; }
        .ikia-fade-4 { animation: ikiaFadeUp .38s .26s ease both; }

        /* Smooth scrollbar */
        ::-webkit-scrollbar { width:5px; height:5px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:rgba(255,255,255,.15); border-radius:99px; }
        ::-webkit-scrollbar-thumb:hover { background:rgba(255,255,255,.28); }

        /* Ripple button */
        .ikia-btn { position:relative; overflow:hidden; }
        .ikia-btn .ripple {
            position:absolute; border-radius:50%; transform:scale(0);
            background:rgba(255,255,255,.3); animation:rippleAnim .5s linear;
            pointer-events:none;
        }
        @keyframes rippleAnim { to { transform:scale(4); opacity:0; } }

        input:focus, textarea:focus, select:focus {
            outline: none;
            box-shadow: none;
        }


        /* message actions (Bitrix look): grey "…" circle + "like" circle, picker, and the menu */
        .cp-msg-actions, .chat-msg-actions { flex-direction: column !important; gap: 4px !important; display: flex !important; }
        .cp-action-btn, .chat-action-btn { width: 22px !important; height: 22px !important; background: rgba(0,0,0,.32) !important; color: #fff !important; font-size: 10px !important; }
        .cp-action-btn:hover, .chat-action-btn:hover { background: rgba(0,0,0,.5) !important; }
        .cp-action-btn.like, .chat-action-btn.like { background: #fff !important; color: #1f9df0 !important; box-shadow: 0 1px 4px rgba(0,0,0,.25); }
        #cp-ctx-menu, #chat-msg-ctx { border: none !important; border-radius: 16px !important; padding: 8px !important; min-width: 250px !important; box-shadow: 0 10px 36px rgba(0,0,0,.28) !important; }
        .cp-ctx-item, .chat-ctx-item { justify-content: space-between !important; padding: 11px 14px !important; font-size: 15px !important; border-radius: 8px !important; }
        .cp-ctx-item i, .chat-ctx-item i { opacity: .42 !important; width: auto !important; font-size: 15px !important; }
        .cp-ctx-del, .chat-ctx-del { color: #ef4444 !important; }
        .ctx-divider { height: 1px; background: #eef1f3; margin: 6px 8px; }
        /* long lines / code in a message wrap inside the bubble instead of running out of it */
        #cp-msg-area, #chat-msg-area, #tp-messages { overflow-x: hidden; }
        .cp-bubble-bg, .chat-bubble-bg, [data-msg-text] { overflow-wrap: anywhere; min-width: 0; }
        /* Chat scrollbars: wider + clearly visible on the teal wallpaper */
        #cp-msg-area, #chat-msg-area, #tp-messages { scrollbar-width: auto; scrollbar-color: rgba(255,255,255,.55) rgba(0,0,0,.12); }
        #cp-msg-area::-webkit-scrollbar, #chat-msg-area::-webkit-scrollbar, #tp-messages::-webkit-scrollbar { width: 12px !important; }
        #cp-msg-area::-webkit-scrollbar-track, #chat-msg-area::-webkit-scrollbar-track, #tp-messages::-webkit-scrollbar-track { background: rgba(0,0,0,.12) !important; }
        #cp-msg-area::-webkit-scrollbar-thumb, #chat-msg-area::-webkit-scrollbar-thumb, #tp-messages::-webkit-scrollbar-thumb { background: rgba(255,255,255,.55) !important; border-radius: 8px !important; border: 2px solid transparent; background-clip: padding-box; }
        #cp-msg-area::-webkit-scrollbar-thumb:hover, #chat-msg-area::-webkit-scrollbar-thumb:hover, #tp-messages::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,.8) !important; background-clip: padding-box; }
        /* message boxes sit inside a white card — no extra focus ring */
        #chat-textarea:focus, #cp-textarea:focus, #tp-comment-text:focus, #nt-title-input:focus { box-shadow: none !important; outline: none !important; }

        /* ─── Layout skeleton ─── */
        #app-shell {
            position: relative;
            z-index: 1;
            display: flex;
            min-height: 100vh;
        }

        /* ─── LEFT SIDEBAR ─── */
        #sidebar {
            width: 220px;
            flex-shrink: 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            display: flex;
            flex-direction: column;
            background: rgba(10, 15, 60, 0.10);
            backdrop-filter: blur(28px) saturate(1.8) brightness(0.95);
            -webkit-backdrop-filter: blur(28px) saturate(1.8) brightness(0.95);
            border-right: 1px solid rgba(255,255,255,0.10);
            transition: transform .28s cubic-bezier(.4,0,.2,1);
            z-index: 50;
        }
        #sidebar.hidden-sidebar { transform: translateX(-220px); }

        .sidebar-logo {
            padding: 14px 16px 12px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        /* Bitrix-style menu: no section headings, roomy rows, soft translucent active pill */
        .nav-section { display: none; }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 10px 14px;
            margin: 2px 10px;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            font-weight: 400;
            text-decoration: none;
            transition: background .15s;
            cursor: pointer;
        }
        .nav-link:hover { background: rgba(255,255,255,.12); color: #fff; }
        .nav-link.active {
            background: rgba(255,255,255,.26);
            color: #fff;
            border-left: none;
            margin-left: 10px;
            padding-left: 14px;
        }
        .nav-link svg { width: 22px; height: 22px; flex-shrink: 0; stroke-width: 1.5; opacity: .92; }

        /* ─── RIGHT USER PANEL ─── */
        #right-panel {
            width: 64px;
            flex-shrink: 0;
            position: fixed;
            top: 0; right: 0; bottom: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 14px 0;
            gap: 8px;
            /* Was nearly transparent (0.08) — a busy/bright custom theme behind it (photo themes,
               sunset gradients, …) bled straight through and washed the avatars out. Opaque enough
               now to stay a clearly legible dark rail no matter what theme is set. */
            background: rgba(8, 12, 35, 0.78);
            backdrop-filter: blur(28px) saturate(1.4) brightness(0.6);
            -webkit-backdrop-filter: blur(28px) saturate(1.4) brightness(0.6);
            border-left: 1px solid rgba(255,255,255,0.09);
            z-index: 50;
            overflow: hidden;
        }
        .user-avatar-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid transparent;
            transition: border-color .2s, opacity .2s;
            cursor: pointer;
            flex-shrink: 0;
            opacity: .55;
        }
        .user-avatar-btn:hover {
            border-color: #00D4E8;
            opacity: 1;
        }
        .user-avatar-btn img { width: 100%; height: 100%; object-fit: cover; }
        .online-dot {
            position: absolute;
            bottom: 1px; right: 1px;
            width: 9px; height: 9px;
            background: #22c55e;
            border-radius: 50%;
            border: 1.5px solid #080c1f;
            pointer-events: none; /* sits over the button's corner now that it's a sibling, not a child — never steal its click */
        }

        /* ─── MAIN CONTENT ─── */
        #main-content {
            flex: 1;
            min-width: 0;
            overflow-x: hidden;
            margin-left: 220px;
            margin-right: 64px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left .28s cubic-bezier(.4,0,.2,1);
        }
        #main-content.sidebar-collapsed { margin-left: 0; }


        /* ─── Desktop: collapsed sidebar becomes an icon rail (mobile keeps the slide-over) ─── */
        @media (min-width: 1025px) {
            #sidebar { transition: width .28s cubic-bezier(.4,0,.2,1), transform .28s cubic-bezier(.4,0,.2,1); overflow: hidden; }
            #sidebar.hidden-sidebar { transform: none; width: 64px; }
            #main-content.sidebar-collapsed { margin-left: 64px; }
            #sidebar.hidden-sidebar .sidebar-logo { padding: 14px 0 12px; display:flex; justify-content:center; }
            #sidebar.hidden-sidebar .sidebar-logo img { width: 34px; height: 34px; object-fit: cover; object-position: left center; }
                        #sidebar.hidden-sidebar .nav-link { font-size: 0; gap: 0; justify-content: center; padding: 10px 0; margin: 2px 8px; }
            #sidebar.hidden-sidebar .nav-link.active { padding-left: 0; }
            #sidebar.hidden-sidebar .nav-link svg { width: 20px; height: 20px; }
            #sidebar.hidden-sidebar .sb-user { padding: 12px 0 !important; }
            #sidebar.hidden-sidebar .sb-user > div { justify-content: center; }
            #sidebar.hidden-sidebar .sb-user a > div, #sidebar.hidden-sidebar .sb-user form { display: none; }
            #sidebar.hidden-sidebar .sb-user a { flex: 0 0 auto !important; }
        }

        /* ─── Laptop screens (1025–1535px): keep the full desktop layout and just draw it smaller ───
           The page is laid out as if the window were ~1500px wide and scaled to fit, like browser zoom, so nothing is hidden
           or rearranged. Only the three layout columns are scaled: pop-ups, menus and toasts hang off <body> and stay full
           size, which keeps their positions exact. --uz is the scale, --vh100 a full window height in the scaled units. */
        :root { --uz: 1; --vh100: 100vh; }
        @media (min-width: 1025px) and (max-width: 1099px) { :root { --uz: .70; } }
        @media (min-width: 1100px) and (max-width: 1199px) { :root { --uz: .75; } }
        @media (min-width: 1200px) and (max-width: 1279px) { :root { --uz: .80; } }
        @media (min-width: 1280px) and (max-width: 1365px) { :root { --uz: .85; } }
        @media (min-width: 1366px) and (max-width: 1439px) { :root { --uz: .90; } }
        @media (min-width: 1440px) and (max-width: 1535px) { :root { --uz: .93; } }
        @media (min-width: 1025px) and (max-width: 1535px) {
            :root { --vh100: calc(100vh / var(--uz)); }
            #sidebar, #main-content, #right-panel { zoom: var(--uz); }
            /* the big slide-over panels (task, new task, messenger) are scaled the same way; their gap to the user rail scales too */
            #tp-panel, #tp-side-actions, #nt-panel, #chat-panel { zoom: var(--uz); }
            #nt-overlay { margin-right: calc(50px * var(--uz)) !important; }
        }

        /* ─── Responsive: tablets & phones ─── */
        @media (max-width: 1024px) {
            /* Sidebar becomes a slide-over; content uses the full width */
            #main-content { margin-left: 0 !important; margin-right: 0 !important; }
            #sidebar { z-index: 260; box-shadow: 6px 0 30px rgba(0,0,0,.35); }
            /* Online-users rail hidden — chat is reachable from the topbar button */
            #right-panel { display: none !important; }
            /* Dim backdrop when the sidebar is open on mobile */
            #sidebar:not(.hidden-sidebar)::after {
                content:''; position:fixed; top:0; left:220px; right:0; bottom:0;
                background:rgba(0,0,0,.4); z-index:-1;
            }
        }

        /* ─── TOPBAR ─── */
        #topbar {
            position: sticky;
            top: 0;
            z-index: 40;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 16px;
            height: 50px;
            background: rgba(10, 15, 60, 0.12);
            backdrop-filter: blur(28px) saturate(1.8) brightness(0.95);
            -webkit-backdrop-filter: blur(28px) saturate(1.8) brightness(0.95);
            border-bottom: 1px solid rgba(255,255,255,0.10);
            flex-shrink: 0;
        }

        .topbar-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            color: rgba(255,255,255,.5);
            transition: background .15s, color .15s;
            cursor: pointer;
            text-decoration: none;
        }
        .topbar-btn:hover {
            background: rgba(255,255,255,.1);
            color: rgba(255,255,255,.9);
        }

        .page-title {
            font-size: 14px;
            font-weight: 600;
            color: rgba(255,255,255,.85);
        }

        /* ─── IKIA Button ─── */
        .ikia-btn {
            background: linear-gradient(135deg, #00C4D8 0%, #1B72E8 100%);
            color: #fff;
            border: none;
            border-radius: 9px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity .2s, box-shadow .2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        .ikia-btn:hover { opacity: .9; box-shadow: 0 4px 16px rgba(27,114,232,.4); }

        /* ─── Cards ─── */
        .glass-card {
            background: rgba(255,255,255,.06);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 12px;
        }
        .white-card {
            background: rgba(255,255,255,.94);
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,.2);
            box-shadow: 0 2px 12px rgba(0,0,0,.25);
        }

        /* ─── Flash ─── */
        .flash-ok  { background:rgba(34,197,94,.15);  border:1px solid rgba(34,197,94,.3);  color:#86efac; border-radius:9px; padding:10px 14px; font-size:13px; }
        .flash-err { background:rgba(239,68,68,.15);  border:1px solid rgba(239,68,68,.3);  color:#fca5a5; border-radius:9px; padding:10px 14px; font-size:13px; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 4px; }

        /* ─── Notification panel ─── */
        #notif-panel {
            position: fixed;
            top: 54px;
            right: 60px;
            width: 380px;
            max-height: 540px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 40px rgba(0,0,0,.28);
            z-index: 2000;
            overflow: hidden;
            display: none;
            flex-direction: column;
            animation: notifSlide .18s ease;
        }
        @keyframes notifSlide { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }
        #notif-list { overflow-y: auto; flex: 1; }
        #notif-list::-webkit-scrollbar { width: 3px; }
        #notif-list::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 4px; }
        .notif-item { display:flex;align-items:flex-start;gap:12px;padding:14px 18px;cursor:pointer;border-bottom:1px solid #f8fafc;transition:background .12s; }
        .notif-item:hover { background: #f8fafc; }
        .notif-item.unread { background: #f0f9ff; }
        .notif-item.unread:hover { background: #e0f2fe; }

        /* Override Tailwind text colors for dark bg pages */
        .page-content { color: rgba(255,255,255,.85); }

        /* Stat cards on dark bg */
        .stat-card {
            background: rgba(255,255,255,.07);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 14px;
            padding: 20px;
        }
        /* ── Rendering cost ───────────────────────────────────────────────────────────────────────────────────
           The two floating "orbs" looped forever, repainting the whole background 60 times a second UNDER three
           28px backdrop-blurred panels (sidebar, top bar, right rail). Computers with weak graphics could not keep
           up, and the page stuttered everywhere. They are static now. */
        .bg-orb3, .bg-orb4 { animation: none !important; }

        /* Light mode (Profile > Performance mode, or switched on automatically when frames are being dropped):
           no blur, no animated backdrop, no shadows/transitions on cards. Panels get solid backgrounds instead. */
        html.lite *, html.lite *::before, html.lite *::after { backdrop-filter: none !important; -webkit-backdrop-filter: none !important; }
        html.lite #sidebar, html.lite #topbar { background: rgba(10, 15, 60, .95) !important; will-change: auto; }
        html.lite #right-panel { background: rgba(8, 12, 35, .98) !important; }
        html.lite #bg-canvas .bg-orb3, html.lite #bg-canvas .bg-orb4 { display: none !important; }
        html.lite #app-shell { animation: none !important; }
        html.lite [id^="kb-task-"] { box-shadow: none !important; }
        html.lite * { transition: none !important; }
    </style>
</head>
<body x-data="appShell()" x-init="init()">

{{-- Background --}}
<div id="bg-canvas">
    <div class="bg-base"></div>
    <div class="bg-orb3"></div>
    <div class="bg-orb4"></div>
</div>

<div id="app-shell">

    {{-- ═══ LEFT SIDEBAR ═══ --}}
    <aside id="sidebar" :class="{ 'hidden-sidebar': !sidebarOpen }">

        <div class="sidebar-logo">
            <img src="{{ asset('logo-white.png') }}" alt="IKIA Desk" style="height:36px;object-fit:contain;">
        </div>

        <nav style="flex:1;overflow-y:auto;padding:8px 0;">

            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            <div class="nav-section">Work</div>

            <a href="{{ route('projects.index') }}"
               class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                </svg>
                Projects
            </a>

            <a href="{{ auth()->user()->task_view === 'kanban' ? route('tasks.kanban') : route('tasks.index') }}"
               class="nav-link {{ request()->routeIs('tasks.index') || request()->routeIs('tasks.show') || request()->routeIs('tasks.kanban') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                Tasks
            </a>

            @if(auth()->user()->isAdmin() || \App\Models\Task::where('created_by', auth()->id())->exists())
            <a href="{{ route('tasks.trash') }}"
               class="nav-link {{ request()->routeIs('tasks.trash') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                </svg>
                Trash
            </a>
            @endif

            <div class="nav-section">Communication</div>

            <a href="{{ route('chat.index') }}"
               class="nav-link {{ request()->routeIs('chat.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                Messenger
            </a>

            @if(auth()->user()->canAccessPaymentTerminal())
            <div class="nav-section">Finance</div>

            <a href="{{ route('payment.terminal') }}" target="_blank" rel="noopener noreferrer"
               class="nav-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 10h18M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2zm3 8h3"/>
                </svg>
                Payment Terminal
            </a>
            @endif

            @if(auth()->user()->isAdmin())
            <div class="nav-section">People</div>

            <a href="{{ route('employees.index') }}"
               class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Employees
            </a>

            <a href="{{ route('permissions.index') }}"
               class="nav-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                Permissions
            </a>
            @endif
        </nav>

        @if(\App\Support\MobileApp::available())
        {{-- Phone app: sits right above the profile --}}
        <div style="padding:0 0 6px;">
            <a href="{{ route('app.download') }}" class="nav-link {{ request()->routeIs('app.download') ? 'active' : '' }}" title="Download the phone app">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Download app
            </a>
        </div>
        @endif

        {{-- User info --}}
        <div class="sb-user" style="padding:12px;border-top:1px solid rgba(255,255,255,.07);">
            <div style="display:flex;align-items:center;gap:10px;">
                <a href="{{ route('profile.show') }}" style="display:flex;align-items:center;gap:10px;flex:1;min-width:0;text-decoration:none;" title="My Profile">
                    <img src="{{ auth()->user()->avatar_url }}" style="width:34px;height:34px;border-radius:50%;object-fit:cover;flex-shrink:0;border:2px solid rgba(255,255,255,.15);transition:border-color .15s;" alt="">
                    <div style="flex:1;min-width:0;">
                        <p style="color:rgba(255,255,255,.85);font-size:12.5px;font-weight:600;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</p>
                        <p style="color:rgba(255,255,255,.35);font-size:11px;margin:0;text-transform:capitalize;">{{ str_replace('_',' ',auth()->user()->role) }}</p>
                    </div>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="background:none;border:none;color:rgba(255,255,255,.3);cursor:pointer;padding:4px;" title="Logout">
                        <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ═══ MAIN CONTENT ═══ --}}
    <div id="main-content" :class="{ 'sidebar-collapsed': !sidebarOpen }">

        {{-- Topbar --}}
        <div id="topbar">
            <button @click="sidebarOpen = !sidebarOpen" class="topbar-btn">
                <svg style="width:18px;height:18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <span class="page-title">@yield('page-title', 'Dashboard')</span>

            <div style="flex:1;"></div>

            {{-- Bell notifications --}}
            <button id="notif-btn" onclick="notifToggle()" class="topbar-btn" style="position:relative;" title="Notifications">
                <i class="fas fa-bell" style="font-size:15px;"></i>
                <span id="notif-badge" style="display:none;position:absolute;top:0;right:0;box-sizing:border-box;min-width:18px;height:18px;align-items:center;justify-content:center;background:#ef4444;border-radius:9px;font-size:10px;font-weight:700;color:#fff;line-height:1;padding:0 4px;border:1.5px solid rgba(10,15,60,.5);transition:transform .3s cubic-bezier(.34,1.56,.64,1);"></span>
            </button>

            <div style="width:1px;height:20px;background:rgba(255,255,255,.1);"></div>

            <div style="position:relative;" id="user-menu-wrap">
                <button type="button" onclick="toggleUserMenu(event)" style="display:flex;align-items:center;gap:8px;background:none;border:none;cursor:pointer;padding:4px 8px;border-radius:8px;transition:background .2s;" onmouseover="this.style.background='rgba(255,255,255,.08)'" onmouseout="this.style.background='none'">
                    <img src="{{ auth()->user()->avatar_url }}" style="width:30px;height:30px;border-radius:50%;object-fit:cover;border:2px solid rgba(0,212,232,.4);" alt="">
                    <span style="color:rgba(255,255,255,.7);font-size:13px;font-weight:500;">{{ explode(' ', auth()->user()->name)[0] }}</span>
                </button>
                <div id="user-menu" style="display:none;position:absolute;right:0;top:calc(100% + 10px);width:330px;z-index:400;background:linear-gradient(180deg,#f6f8f9,#e6ebee);border-radius:18px;box-shadow:0 14px 50px rgba(0,0,0,.4);padding:10px;color:#333;">
                    <div style="background:#fff;border-radius:14px;padding:16px 16px 14px;">
                        <a href="{{ route('profile.show') }}" style="display:flex;align-items:center;gap:14px;text-decoration:none;color:inherit;">
                            <img src="{{ auth()->user()->avatar_url }}" style="width:50px;height:50px;border-radius:50%;object-fit:cover;" alt="">
                            <div style="min-width:0;flex:1;">
                                <div style="font-size:17px;font-weight:600;color:#333;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }} <i class="fas fa-chevron-right" style="font-size:10px;color:#9aa5ad;margin-left:4px;"></i></div>
                                <div style="font-size:13px;color:#7d8790;">{{ auth()->user()->position ?: ucfirst(str_replace('_',' ',auth()->user()->role)) }}</div>
                            </div>
                        </a>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:16px;">
                            <a href="{{ route('profile.show') }}#security" style="text-decoration:none;color:#333;border:1px solid #cfe6f3;border-radius:12px;padding:18px 8px 12px;text-align:center;"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#525c69" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" style="display:block;margin:0 auto;"><path d="M12 3l7.5 3v5.5c0 4.6-3.1 8.3-7.5 9.5-4.4-1.2-7.5-4.9-7.5-9.5V6L12 3z"/><path d="M8.8 12.2l2.3 2.3 4.2-4.6"/></svg><div style="font-size:13px;color:#525c69;margin-top:12px;">Security</div></a>
                            <a href="{{ route('profile.show') }}" style="text-decoration:none;color:#333;border:1px solid #cfe6f3;border-radius:12px;padding:18px 8px 12px;text-align:center;"><i class="far fa-id-card" style="font-size:22px;color:#525c69;"></i><div style="font-size:13px;color:#525c69;margin-top:12px;">My profile</div></a>
                        </div>
                    </div>
                    <div style="background:#fff;border-radius:14px;margin-top:10px;padding:6px 0;">
                        <div onclick="toggleUserMenu();openThemes();" style="display:flex;align-items:center;gap:16px;padding:14px 18px;cursor:pointer;" onmouseover="this.style.background='#f4f7f8'" onmouseout="this.style.background=''"><i class="fas fa-palette" style="font-size:16px;color:#525c69;width:20px;text-align:center;"></i><span style="flex:1;font-size:15px;">Visual theme</span><i class="fas fa-chevron-right" style="font-size:11px;color:#b3bcc2;"></i></div>
                    </div>
                    <div style="text-align:center;padding:14px 0 6px;">
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">@csrf<button type="submit" style="background:none;border:none;color:#7d8790;font-size:14px;cursor:pointer;">Log out</button></form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
        <div class="flash-ok" style="margin:12px 16px 0;" x-data x-init="setTimeout(()=>$el.remove(),4000)">
            ✓ {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="flash-err" style="margin:12px 16px 0;" x-data x-init="setTimeout(()=>$el.remove(),4000)">
            {{ session('error') }}
        </div>
        @endif

        {{-- Page content —
             animation:...both keeps applying its final transform (translateY(0)) forever after it
             finishes, and ANY transform value (even a no-op one) turns this element into the
             containing block for every position:fixed descendant instead of the real viewport —
             that's what was throwing every fixed popup nested in <main> (e.g. the chat
             conversation's right-click menu) off by however far <main> sits from the true
             viewport corner. onanimationend drops the animation once it's done playing so
             transform reverts to none and fixed descendants position correctly again. --}}
        <main style="padding:20px;flex:1;animation:ikiaFadeUp .32s ease both;" onanimationend="this.style.animation='none'">
            @yield('content')
        </main>
    </div>

    {{-- ═══ RIGHT USER PANEL ═══ --}}
    <aside id="right-panel">
        {{-- Chat icon — pinned, does not scroll with the avatar list below --}}
        <button onclick="chatToggle()" title="Messenger" style="position:relative;flex-shrink:0;width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;background:rgba(0,212,232,.15);color:#00D4E8;margin-bottom:4px;border:none;cursor:pointer;">
            <i class="fas fa-comment-dots" style="font-size:19px;"></i>
            <span id="chat-unread-badge" style="display:none;position:absolute;top:-4px;right:-4px;min-width:16px;height:16px;background:#ef4444;color:#fff;border-radius:8px;font-size:9px;font-weight:700;align-items:center;justify-content:center;padding:0 3px;border:2px solid #0a0f3c;line-height:1;"></span>
        </button>

        <div style="width:28px;height:1px;background:rgba(255,255,255,.08);margin:4px 0;flex-shrink:0;"></div>

        {{-- Team members — only this list scrolls, independent of the chat icon above.
             padding-top/right gives the unread-count badge (it pokes 4px past each avatar's own
             top-right corner) room so overflow-x:hidden doesn't clip it flat. --}}
        <div style="flex:1;min-height:0;width:100%;overflow-y:auto;overflow-x:hidden;display:flex;flex-direction:column;align-items:center;gap:8px;padding:6px;box-sizing:border-box;scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.15) transparent;">
        @isset($onlineUsers)
        @foreach($onlineUsers as $u)
        <div class="user-avatar-wrap" style="position:relative;flex-shrink:0;">
            <button type="button" class="user-avatar-btn" title="{{ $u->name }}" data-uid="{{ $u->id }}"
                    onclick="chatOpenDirect({{ $u->id }})">
                <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}">
            </button>
            {{-- Sibling of the button, not a child — the button is circle-clipped (overflow:hidden
                 for the round avatar), which was cutting this dot off near the corner. --}}
            <div class="online-dot" style="background:{{ $u->is_online ? '#22c55e' : '#6b7280' }};"></div>
            <span class="user-msg-badge" data-uid="{{ $u->id }}"
                  style="display:none;position:absolute;top:-4px;right:-4px;min-width:17px;height:17px;background:#ef4444;color:#fff;border-radius:9px;font-size:9px;font-weight:700;align-items:center;justify-content:center;padding:0 3px;z-index:10;line-height:1;pointer-events:none;border:2px solid #0a0f3c;box-sizing:border-box;"></span>
        </div>
        @endforeach
        @endisset
        </div>
    </aside>

</div>{{-- /app-shell --}}

{{-- ═══ NOTIFICATION PANEL ═══ --}}
<div id="notif-panel">
    <div style="padding:14px 18px 12px;border-bottom:1px solid #f1f3f5;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
        <span style="font-size:14px;font-weight:700;color:#111827;">Notifications</span>
        <button onclick="notifMarkAllRead()" style="background:none;border:none;color:#0ea5e9;font-size:12px;font-weight:600;cursor:pointer;padding:0;">Mark all read</button>
    </div>
    <div id="notif-list">
        <div style="padding:40px;text-align:center;color:#9ca3af;font-size:13px;">Loading...</div>
    </div>
</div>

{{-- ═══ CHAT PANEL ═══ --}}
{{-- Chat backdrop overlay (same as task panel) --}}
<div id="chat-overlay"
     style="display:none;opacity:0;position:fixed;inset:0;z-index:3200;background:rgba(15,23,42,.55);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px);transition:opacity .22s ease;"
     onclick="chatClose()"></div>

{{-- Chat panel floating close button (same style as task panel) --}}
<button id="chat-close-btn" onclick="chatClose()"
    style="display:none;position:fixed;z-index:3202;top:70px;width:42px;height:42px;border-radius:50%;background:#00C4D8;border:none;color:#fff;cursor:pointer;align-items:center;justify-content:center;box-shadow:0 4px 18px rgba(0,196,216,.45);transition:background .15s,transform .15s;"
    onmouseover="this.style.background='#0099aa';this.style.transform='scale(1.08)'"
    onmouseout="this.style.background='#00C4D8';this.style.transform='scale(1)'">
    <i class="fas fa-times" style="font-size:14px;"></i>
</button>

<div id="chat-panel" style="display:none;position:fixed;top:0;right:64px;bottom:0;width:calc(90% - 64px);z-index:3201;display:none;flex-direction:row;box-shadow:-8px 0 40px rgba(0,0,0,.45);animation:chatSlideIn .25s cubic-bezier(.22,1,.36,1);">

    {{-- LEFT: Conversation list --}}
    <div id="chat-left" style="width:400px;flex-shrink:0;display:flex;flex-direction:column;background:#fff;border-right:1px solid #e2e8f0;">

        {{-- Search bar: new group · search · new message (Bitrix style) --}}
        <div style="padding:14px 14px 12px;display:flex;align-items:center;gap:10px;flex-shrink:0;background:#fff;">
            <button onclick="chatNewGroup()" title="New group chat" style="width:40px;height:40px;border-radius:50%;background:#e8f6fd;border:none;color:#0a9bd8;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-users" style="font-size:15px;"></i></button>
            <div style="flex:1;min-width:0;display:flex;align-items:center;background:#eef2f4;border-radius:20px;padding:0 14px;gap:8px;height:38px;">
                <i class="fas fa-search" style="font-size:13px;color:#8b98a3;"></i>
                <input type="text" id="chat-search-input" placeholder="Find employee or chat"
                       oninput="chatFilterConvs(this.value)"
                       style="background:none;border:none;outline:none;color:#1e293b;font-size:14px;width:100%;font-family:inherit;">
            </div>
            <button onclick="chatNewDirect()" title="New message" style="width:40px;height:40px;border-radius:50%;background:#e8f6fd;border:none;color:#0a9bd8;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="far fa-pen-to-square" style="font-size:16px;"></i></button>
        </div>

        {{-- Conversation list --}}
        <div id="chat-conv-list" style="flex:1;overflow-y:auto;">
            <div style="padding:30px 16px;text-align:center;color:rgba(255,255,255,.6);font-size:12px;">
                <i class="fas fa-spinner fa-spin" style="display:block;font-size:20px;margin-bottom:8px;"></i>Loading...
            </div>
        </div>
    </div>

    {{-- RIGHT: Active conversation --}}
    <div id="chat-right" style="flex:1;display:flex;flex-direction:column;background:#f8fafc;">

        {{-- Placeholder when no conv selected --}}
        <div id="chat-right-empty" style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#cbd5e1;">
            <i class="fas fa-comments" style="font-size:48px;margin-bottom:14px;"></i>
            <p style="font-size:13px;margin:0;">Select a conversation to start chatting</p>
        </div>

        {{-- Header (hidden until conv selected) --}}
        <div id="chat-right-head" style="display:none;padding:12px 22px;border-bottom:1px solid #e9edf0;display:none;align-items:center;gap:14px;background:#fff;flex-shrink:0;">
            <div id="chat-rh-avatar" style="width:44px;height:44px;border-radius:50%;overflow:hidden;flex-shrink:0;background:#e0f7fa;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-user" style="font-size:14px;color:#0891b2;"></i>
            </div>
            <div style="flex:1;min-width:0;">
                <p style="margin:0;display:flex;align-items:baseline;gap:8px;min-width:0;"><span id="chat-rh-name" style="color:#000;font-size:16px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"></span><span id="chat-rh-online" style="color:#a0a8ae;font-size:14px;font-style:italic;flex-shrink:0;"></span></p>
                <p id="chat-rh-sub" style="margin:0;color:#6b7680;font-size:13.5px;"></p>
            </div>
                <button type="button" id="chat-call-btn" onclick="Call.fromButton(this)" title="Voice call" style="display:none;background:none;border:none;color:#20a0e0;font-size:18px;cursor:pointer;padding:8px 10px;border-radius:8px;flex-shrink:0;" onmouseover="this.style.background='#eef6fb'" onmouseout="this.style.background='none'"><i class="fas fa-phone"></i></button>
                <button type="button" onclick="window._popupAbout&&_popupAbout.close();window._popupSearch&&_popupSearch.toggle()" title="Search in this chat" style="background:none;border:none;color:#20a0e0;font-size:18px;cursor:pointer;padding:8px 10px;border-radius:8px;flex-shrink:0;" onmouseover="this.style.background='#eef6fb'" onmouseout="this.style.background='none'"><i class="fas fa-search"></i></button>
                <button type="button" onclick="window._popupSearch&&_popupSearch.close();window._popupAbout&&_popupAbout.toggle()" title="About chat" style="background:none;border:none;color:#20a0e0;font-size:18px;cursor:pointer;padding:8px 10px;border-radius:8px;flex-shrink:0;" onmouseover="this.style.background='#eef6fb'" onmouseout="this.style.background='none'"><i class="fas fa-table-columns"></i></button>
        </div>

        {{-- Messages --}}
        <div id="chat-msg-area" style="flex:1;overflow-y:auto;padding:16px 24px 28px;display:none;flex-direction:column;gap:2px;background:#5a9e96 url('{{ asset('pattern-chat-teal.svg') }}') center/cover no-repeat;"></div>

        {{-- Input --}}
        <div id="chat-input-area" style="display:none;padding:0 24px 22px;background:#5a9e96 url('{{ asset('pattern-chat-teal.svg') }}') center bottom/cover no-repeat;flex-shrink:0;">
            <div style="max-width:860px;margin:0 auto;">
            {{-- Reply preview bar --}}
            <div id="chat-reply-bar" style="display:none;align-items:center;gap:8px;padding:6px 10px 5px;margin-bottom:5px;background:#f0f9ff;border-radius:7px;border-left:3px solid #0891b2;">
                <i class="fas fa-reply" style="font-size:11px;color:#0891b2;flex-shrink:0;"></i>
                <div style="flex:1;min-width:0;">
                    <p id="chat-reply-name" style="margin:0 0 1px;font-size:10.5px;font-weight:700;color:#0891b2;"></p>
                    <p id="chat-reply-text" style="margin:0;font-size:11.5px;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"></p>
                </div>
                <button onclick="chatCancelReply()" style="background:none;border:none;color:#94a3b8;cursor:pointer;font-size:13px;padding:2px 5px;line-height:1;flex-shrink:0;" onmouseover="this.style.color='#1e293b'" onmouseout="this.style.color='#94a3b8'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            {{-- Normal input --}}
            <div id="chat-normal-input" style="display:flex;align-items:stretch;">
                <div style="flex:1;position:relative;background:#fff;border-radius:10px;box-shadow:0 1px 3px rgba(0,0,0,.12);height:190px;display:flex;flex-direction:column;">
                    <button type="button" onclick="document.getElementById('chat-file-input').click()" title="Attach file"
                            style="position:absolute;left:14px;top:16px;background:none;border:none;color:#9aa5ad;cursor:pointer;padding:0;font-size:16px;line-height:1;"><i class="fas fa-paperclip"></i></button>
                    <textarea id="chat-textarea" rows="5" placeholder="Type @ or + to mention a person, a chat or AI"
                              style="display:block;width:100%;background:none;border:none;color:#1e293b;font-size:15px;padding:16px 16px 6px 46px;outline:none;resize:none;font-family:inherit;line-height:1.5;flex:1;min-height:0;overflow-y:auto;box-sizing:border-box;"
                              onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();chatSend();}"
                              oninput="var b=document.getElementById('chat-send-btn');if(b)b.style.background=this.value.trim()?'#12b0f0':'#c5cad0';if(window.chatDraftSave)chatDraftSave();"></textarea>
                    <div style="display:flex;align-items:center;justify-content:flex-end;gap:14px;padding:6px 14px 10px;flex-shrink:0;">
                        <button type="button" onclick="emojiToggle('chat-textarea',this)" title="Emoji" style="background:none;border:none;color:#9aa5ad;cursor:pointer;padding:0;font-size:18px;line-height:1;"><i class="far fa-face-smile"></i></button>
                        <button type="button" onclick="vnStart('chat')" title="Voice note" style="background:none;border:none;color:#9aa5ad;cursor:pointer;padding:0;font-size:17px;line-height:1;"><i class="fas fa-microphone"></i></button>
                        <button type="button" id="chat-send-btn" onclick="chatSend()" title="Send" style="width:38px;height:38px;border-radius:50%;background:#c5cad0;border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .15s;"><i class="fas fa-paper-plane" style="font-size:15px;margin-left:-1px;"></i></button>
                    </div>
                    <input type="file" id="chat-file-input" multiple style="display:none"
                           onchange="uploadAndInsert('chat-textarea','chat-file-input','chat-attach-preview')">
                    <div id="chat-attach-preview" style="display:none;padding:6px 14px 8px;gap:8px;flex-wrap:wrap;border-top:1px solid #eef1f3;"></div>
                </div>
            </div>
            {{-- Recording UI --}}
            <div id="chat-vn-rec" style="display:none;align-items:center;gap:8px;">
                <button onclick="vnCancel('chat')" title="Cancel"
                        style="width:38px;height:38px;border-radius:10px;background:#fee2e2;border:1px solid #fca5a5;color:#ef4444;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all .15s;"
                        onmouseover="this.style.background='#fca5a5'" onmouseout="this.style.background='#fee2e2'">
                    <i class="fas fa-trash" style="font-size:13px;"></i>
                </button>
                <div style="flex:1;display:flex;align-items:center;gap:8px;background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:9px 14px;">
                    <div style="width:8px;height:8px;border-radius:50%;background:#ef4444;animation:vnPulse 1.2s ease-in-out infinite;flex-shrink:0;"></div>
                    <span style="color:#64748b;font-size:12px;">Recording</span>
                    <span id="chat-vn-timer" style="color:#1e293b;font-weight:700;font-size:13px;min-width:30px;margin-left:auto;">0:00</span>
                </div>
                <button onclick="vnSend('chat')" title="Send"
                        style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#00C4D8,#1B72E8);border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:opacity .15s;"
                        onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
                    <i class="fas fa-check" style="font-size:14px;"></i>
                </button>
            </div>
            </div>
        </div>
    </div>
</div>

{{-- New Direct Chat overlay (inside panel) --}}
<div id="chat-new-direct-modal" style="display:none;position:fixed;top:0;right:64px;bottom:0;width:calc(90% - 64px);z-index:3202;background:rgba(8,12,45,.97);backdrop-filter:blur(28px);flex-direction:column;">
    <div style="padding:16px 18px;border-bottom:1px solid rgba(255,255,255,.1);display:flex;align-items:center;gap:10px;">
        <button onclick="chatCloseNewDirect()" style="background:none;border:none;color:rgba(255,255,255,.5);cursor:pointer;font-size:14px;"><i class="fas fa-arrow-left"></i></button>
        <span style="color:#fff;font-size:14px;font-weight:700;">New Direct Message</span>
    </div>
    <div style="padding:12px 18px;border-bottom:1px solid rgba(255,255,255,.08);">
        <div style="display:flex;align-items:center;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:8px;padding:0 10px;gap:6px;">
            <i class="fas fa-search" style="font-size:11px;color:rgba(255,255,255,.3);"></i>
            <input type="text" id="chat-emp-search" placeholder="Search employees..."
                   oninput="chatFilterEmps(this.value)"
                   style="background:none;border:none;outline:none;color:#fff;font-size:13px;padding:8px 0;width:100%;font-family:inherit;">
        </div>
    </div>
    <div id="chat-emp-list" style="flex:1;overflow-y:auto;padding:8px 0;">
        <div style="padding:30px;text-align:center;color:rgba(255,255,255,.25);font-size:12px;"><i class="fas fa-spinner fa-spin"></i></div>
    </div>
</div>

{{-- New Group Chat overlay --}}
<div id="chat-new-group-modal" style="display:none;position:fixed;top:0;right:64px;bottom:0;width:calc(90% - 64px);z-index:3202;background:rgba(8,12,45,.97);backdrop-filter:blur(28px);flex-direction:column;">
    <div style="padding:16px 18px;border-bottom:1px solid rgba(255,255,255,.1);display:flex;align-items:center;gap:10px;">
        <button onclick="chatCloseNewGroup()" style="background:none;border:none;color:rgba(255,255,255,.5);cursor:pointer;font-size:14px;"><i class="fas fa-arrow-left"></i></button>
        <span style="color:#fff;font-size:14px;font-weight:700;">New Group Chat</span>
    </div>
    <div style="padding:14px 18px;flex:1;overflow-y:auto;">
        <div style="margin-bottom:14px;">
            <label style="display:block;color:rgba(255,255,255,.45);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">Group Name</label>
            <input type="text" id="chat-group-name" placeholder="e.g. Marketing Team"
                   style="width:100%;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:8px;color:#fff;font-size:13px;padding:9px 12px;outline:none;font-family:inherit;box-sizing:border-box;">
        </div>
        <div>
            <label style="display:block;color:rgba(255,255,255,.45);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">Members</label>
            <input type="text" placeholder="Search people…" oninput="grpFilter(this,'chat-group-members')" style="width:100%;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:8px;color:#fff;font-size:13px;padding:8px 12px;outline:none;font-family:inherit;box-sizing:border-box;margin-bottom:8px;">
            <div id="chat-group-members" style="display:flex;flex-direction:column;gap:4px;"></div>
        </div>
    </div>
    <div style="padding:12px 18px;border-top:1px solid rgba(255,255,255,.08);">
        <button onclick="chatCreateGroup()" style="width:100%;background:linear-gradient(135deg,#00C4D8,#1B72E8);border:none;color:#fff;border-radius:9px;padding:10px;font-size:13px;font-weight:700;cursor:pointer;">
            <i class="fas fa-users" style="margin-right:6px;"></i>Create Group
        </button>
    </div>
</div>

{{-- Context menu lives OUTSIDE #chat-panel so panel's transform doesn't break position:fixed --}}
<div id="chat-msg-ctx"></div>

<style>
#chat-panel { display:none; }
#chat-panel.chat-open { display:flex !important; }
/* Phones: chat popup goes full-screen so it isn't a cramped sliver */
@media (max-width: 640px) {
    #chat-panel { right:0 !important; width:100% !important; }
}
#chat-new-direct-modal.chat-open { display:flex !important; }
#chat-new-group-modal.chat-open  { display:flex !important; }
@keyframes chatSlideIn { from{transform:translateX(100%);opacity:0} to{transform:translateX(0);opacity:1} }
@keyframes chatPopupIn  { from{transform:translateX(24px);opacity:0} to{transform:translateX(0);opacity:1} }
@keyframes chatPopupOut { from{opacity:1;transform:translateX(0)} to{opacity:0;transform:translateX(24px)} }
@keyframes vnPulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.4;transform:scale(.7)} }
.chat-conv-item { display:flex;align-items:center;gap:14px;padding:10px 16px;min-height:70px;cursor:pointer;transition:background .12s;margin:0 6px;border-radius:8px;position:relative; }
.chat-conv-item:not(.active)::after { content:'';position:absolute;left:78px;right:10px;bottom:0;height:1px;background:#eef0f2; }
.chat-conv-item:hover { background:#f4f6f8; }
.chat-conv-item.active { background:#00a6ec; }
.chat-conv-item.active .cc-n, .chat-conv-item.active .cc-l, .chat-conv-item.active .cc-t { color:#fff !important; }
.chat-conv-unread { background:#f0fdf4;border-left:2px solid #22c55e !important; }
.chat-conv-unread:hover { background:#dcfce7 !important; }
@keyframes chatFlash { 0%{background:rgba(34,197,94,.2)} 100%{background:#f0fdf4} }
.chat-msg-outer { position:relative; }
.chat-msg-actions { visibility:hidden;align-items:center;gap:3px;flex-shrink:0; }
.chat-msg-outer:hover .chat-msg-actions { visibility:visible; }
.chat-action-btn { width:24px;height:24px;border-radius:50%;background:rgba(0,0,0,.13);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:11px;color:#374151;line-height:1;transition:background .12s;padding:0; }
.chat-action-btn:hover { background:rgba(0,0,0,.22); }
#chat-msg-ctx { display:none;position:fixed;z-index:9999;background:#fff;border:1px solid #e2e8f0;border-radius:9px;padding:4px 0;min-width:130px;box-shadow:0 8px 28px rgba(0,0,0,.12); }
.chat-ctx-item { display:flex;align-items:center;gap:8px;padding:8px 14px;color:#374151;font-size:13px;cursor:pointer;transition:background .1s; }
.chat-ctx-item:hover { background:#f1f5f9; }
.chat-ctx-del { color:#ef4444; }
#chat-conv-list::-webkit-scrollbar { width:3px; }
#chat-conv-list::-webkit-scrollbar-thumb { background:#cbd5e1;border-radius:3px; }
#chat-msg-area::-webkit-scrollbar { width:3px; }
#chat-msg-area::-webkit-scrollbar-thumb { background:rgba(255,255,255,.12);border-radius:3px; }
#chat-textarea::placeholder { color:rgba(255,255,255,.28); }
#chat-emp-search::placeholder { color:rgba(255,255,255,.28); }
#chat-search-input { }
</style>

<script>
/* ── In-app toast — replaces the native alert() dialog so errors show as a styled notice on the
   site itself instead of a jarring "desk.ikiatech.com says…" browser dialog. ── */
window.showToast = function(message, type) {
    type = type || 'error';
    const palette = {
        error:   { bg: '#fef2f2', border: '#fecaca', text: '#991b1b', icon: 'fa-circle-exclamation', iconColor: '#ef4444' },
        success: { bg: '#f0fdf4', border: '#bbf7d0', text: '#166534', icon: 'fa-circle-check',       iconColor: '#22c55e' },
        info:    { bg: '#eff6ff', border: '#bfdbfe', text: '#1e3a8a', icon: 'fa-circle-info',         iconColor: '#3b82f6' },
    };
    const c = palette[type] || palette.error;
    let stack = document.getElementById('app-toast-stack');
    if (!stack) {
        stack = document.createElement('div');
        stack.id = 'app-toast-stack';
        stack.style.cssText = 'position:fixed;top:16px;left:50%;transform:translateX(-50%);z-index:99999;display:flex;flex-direction:column;gap:8px;align-items:center;pointer-events:none;';
        document.body.appendChild(stack);
    }
    const toast = document.createElement('div');
    // Start hidden via inline style + a transition (not @keyframes) — if animations are
    // ever disabled (prefers-reduced-motion, a throttled background tab, etc.) the toast
    // still ends up at its fully-visible target style instead of getting stuck invisible.
    toast.style.cssText = `pointer-events:auto;display:flex;align-items:center;gap:10px;max-width:420px;background:${c.bg};border:1px solid ${c.border};color:${c.text};border-radius:10px;padding:11px 14px;font-size:13px;font-weight:500;box-shadow:0 8px 28px rgba(0,0,0,.14);opacity:0;transform:translateY(-10px);transition:opacity .22s ease,transform .22s ease;`;
    toast.innerHTML = `<i class="fas ${c.icon}" style="color:${c.iconColor};font-size:15px;flex-shrink:0;"></i>`
        + `<span style="flex:1;line-height:1.4;">${String(message).replace(/&/g,'&amp;').replace(/</g,'&lt;')}</span>`
        + `<button type="button" style="background:none;border:none;color:${c.text};opacity:.5;cursor:pointer;font-size:15px;padding:0 0 0 4px;line-height:1;flex-shrink:0;">&times;</button>`;
    const remove = () => {
        if (!toast.parentNode) return;
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-8px)';
        setTimeout(() => toast.remove(), 180);
    };
    toast.querySelector('button').addEventListener('click', remove);
    stack.appendChild(toast);
    // Force a reflow so the transition actually runs from the hidden state above,
    // then flip to the visible target — this also guarantees the toast is visible
    // even in a browser/tab where transitions never fire (it just skips straight there).
    void toast.offsetWidth;
    toast.style.opacity = '1';
    toast.style.transform = 'translateY(0)';
    setTimeout(remove, 4000);
};
</script>
<script>
(function(){
let _chatOpen  = false;
let _activeConvId = null;
let _allConvs  = [];
// Guards the very first chatLoadConvs() call after a page (re)load from treating
// already-existing unread counts as brand-new messages and re-alerting for them.
let _chatBaselineSet = false;
let _allEmps   = [];
let _pollTimer = null;
let _lastMsgId = 0;
let _chatConvType = '', _chatLastAuthor = 0;
let _chatSearchQuery = '';
let _chatHasMore = false, _chatFirstTs = 0, _chatFirstId = 0, _chatLoadingOlder = false;   // sender names are only shown in group chats
if (typeof window.ME_ID === 'undefined') { window.ME_ID = {{ auth()->id() }}; }
// Every timestamp rendered client-side (chat, activity, etc.) uses this — the VIEWER's own
// chosen timezone (profile → Time zone), so the same instant shows as the right clock time
// for everyone, not always Asia/Karachi's.
if (typeof window.APP_TZ === 'undefined') { window.APP_TZ = @json(auth()->user()?->viewTz() ?? config('app.timezone')); }
// docx/xlsx can't render natively in a browser tab — route those through the in-app previewer
// (mammoth.js / SheetJS) instead of letting them just download. Everything else (pdf, images,
// legacy doc/ppt, etc.) keeps linking straight at the file as before.
if (typeof window.fileViewHref === 'undefined') {
    /* Remembers what you last saw (recent messages of a chat, the chat list, an opened task) in this browser, so opening
   them again — even after a full page load — shows it at once while a fresh copy is fetched and swapped in if anything
   changed. Per signed-in user, a handful of entries (oldest dropped), wiped at logout. It is only a head start:
   the server's answer always replaces it. */
window.LocalCache = (function () {
    const LIMITS = { msgs: 12, task: 12, convs: 1 };
    const MAX_ITEM = 400 * 1024;                       // characters per entry; bigger ones are simply not kept
    const P = () => 'ikia.c.' + (window.ME_ID || 0) + '.';
    const idx = () => { try { return JSON.parse(localStorage.getItem(P() + '_idx') || '[]'); } catch (e) { return []; } };
    const setIdx = (a) => { try { localStorage.setItem(P() + '_idx', JSON.stringify(a)); } catch (e) {} };
    const api = {
        get(ns, k) { try { const s = localStorage.getItem(P() + ns + '.' + k); return s ? JSON.parse(s) : null; } catch (e) { return null; } },
        set(ns, k, v) {
            try {
                const s = JSON.stringify(v);
                if (s.length > MAX_ITEM) return false;
                const id = ns + '.' + k;
                const list = idx().filter((x) => x !== id);
                list.push(id);
                const mine = list.filter((x) => x.indexOf(ns + '.') === 0);
                while (mine.length > (LIMITS[ns] || 8)) { const old = mine.shift(); list.splice(list.indexOf(old), 1); localStorage.removeItem(P() + old); }
                try { localStorage.setItem(P() + id, s); }
                catch (e) { api.clear(); localStorage.setItem(P() + id, s); }       // storage full: start over rather than fail
                setIdx(list);
                return true;
            } catch (e) { return false; }
        },
        clear() { try { Object.keys(localStorage).filter((k) => k.indexOf('ikia.c.') === 0).forEach((k) => localStorage.removeItem(k)); } catch (e) {} },
    };
    return api;
})();

window.fileViewHref = function(url) {
        if (!url) return url;
        try {
            const u = new URL(url, location.origin);
            const name = u.searchParams.get('name') || u.pathname.split('/').pop() || '';
            const ext = name.split('.').pop().toLowerCase();
            if (ext === 'docx' || ext === 'xlsx' || ext === 'xls') {
                return '/doc-viewer?src=' + encodeURIComponent(u.href);
            }
        } catch (e) {}
        return url;
    };
}

// Attributes for a link to an attached file: things a browser can show (images, PDF, audio/video, docx/xlsx through the
// viewer) open in a new tab; everything else (.sql, .zip, .txt ...) is a plain download, so the click saves the file
// instead of opening a tab full of text. Same-origin only; any other address keeps the old behaviour.
window.fileLinkAttrs = function(url, name) {
    const open = ' target="_blank" rel="noopener"';
    try {
        const u = new URL(url, location.origin);
        if (u.origin !== location.origin) return open;
        let n = name || u.searchParams.get('name') || '';
        if (!n) { try { n = decodeURIComponent(u.pathname.split('/').pop() || ''); } catch (e) { n = u.pathname.split('/').pop() || ''; } }
        const ext = n.indexOf('.') > -1 ? n.split('.').pop().toLowerCase() : '';
        const viewable = ['jpg','jpeg','png','gif','webp','bmp','svg','avif','ico','pdf','mp3','wav','ogg','m4a','aac','weba','webm','mp4','mov','m4v','docx','xlsx','xls'];
        if (viewable.indexOf(ext) > -1) return open;
        return ' download="' + String(n).replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;') + '"';
    } catch (e) { return open; }
};
/* Pasting formatted text (Word, Google Docs, a web page, another task) keeps its bold, italic, links, lists and headings as the markup
   comments and task descriptions already understand ([b] [i] [url=..]..[/url], "• " and "1. " lines); anything else pastes as plain text. */
window.PASTE_HAS_FORMAT = /<(b|strong|i|em|a|ul|ol|li|h[1-6]|table)[\s>]|font-weight\s*:\s*(bold|[6-9]00)|font-style\s*:\s*italic/i;
window.htmlToMarkup = function (html) {
    var doc = new DOMParser().parseFromString(html, 'text/html');
    function wrapLines(s, open, close) {
        return s.split('\n').map(function (l) {
            return l.trim() ? l.replace(/^(\s*)([\s\S]*?)(\s*)$/, function (m, a, b, c) { return a + open + b + close + c; }) : l;
        }).join('\n');
    }
    function conv(node, ctx) {
        if (node.nodeType === 3) return ctx.pre ? node.nodeValue : node.nodeValue.replace(/[\s ]+/g, ' ');
        if (node.nodeType !== 1) return '';
        var tag = node.tagName.toLowerCase();
        if (/^(script|style|head|meta|link|title|noscript|svg|img|iframe|button|input|select|textarea)$/.test(tag)) return '';
        if (tag === 'br') return '\n';
        if (tag === 'hr') return '\n';
        var st = node.style || {};
        var child = ctx;
        if (tag === 'ul' || tag === 'ol') child = { pre: ctx.pre, depth: (ctx.depth || 0) + 1, list: { ordered: tag === 'ol', n: 0 } };
        else if (tag === 'pre') child = { pre: true, depth: ctx.depth, list: ctx.list };
        var inner = '';
        for (var c = node.firstChild; c; c = c.nextSibling) inner += conv(c, child);

        if (tag === 'a') {
            var href = node.getAttribute('href') || '';
            var label = node.textContent.replace(/[\s ]+/g, ' ').trim();
            if (/^https?:\/\//i.test(href) && !/[\[\]]/.test(href) && label && label !== href) inner = '[url=' + href + ']' + label + '[/url]';
            else inner = label || href;
            return inner;
        }
        var fw = String(st.fontWeight || '');
        // Google Docs wraps everything in <b style="font-weight:normal">: that wrapper is not bold
        var bold = (/^(b|strong)$/.test(tag) && fw !== 'normal' && fw !== '400') || /^h[1-6]$/.test(tag) || /^(bold|[6-9]00)$/.test(fw);
        var ital = /^(i|em)$/.test(tag) || st.fontStyle === 'italic';
        if (bold && inner.trim()) inner = wrapLines(inner, '[b]', '[/b]');
        if (ital && inner.trim()) inner = wrapLines(inner, '[i]', '[/i]');

        if (tag === 'li') {
            var l = ctx.list, ind = new Array(Math.max(0, (ctx.depth || 1) - 1) + 1).join('  ');
            var mark = l && l.ordered ? (++l.n) + '. ' : '• ';
            return '\n' + ind + mark + inner.replace(/^\s+/, '').replace(/\n{2,}/g, '\n') + '\n';
        }
        if (tag === 'td' || tag === 'th') return inner.trim() + '\t';
        if (tag === 'tr') return '\n' + inner.replace(/\t$/, '').replace(/\t/g, ' | ') + '\n';
        if (/^(p|div|section|article|header|footer|blockquote|pre|h[1-6]|table|ul|ol|thead|tbody|tfoot)$/.test(tag)) return '\n' + inner + '\n';
        return inner;
    }
    var s = conv(doc.body, { pre: false, depth: 0 });
    s = s.split('\n').map(function (l) { return /^\s*(•|\d+\.) /.test(l) ? l.replace(/\s+$/, '') : l.trim(); }).join('\n');
    // no blank lines between the items of a list / the rows of a table
    var isItem = function (l) { return /^\s*(\u2022|\d+\.) /.test(l) || / \| /.test(l); };
    var ls = s.split('\n'), kept = [];
    for (var i = 0; i < ls.length; i++) {
        if (ls[i] === '' && kept.length && isItem(kept[kept.length - 1])) {
            var j = i; while (j < ls.length && ls[j] === '') j++;
            if (j < ls.length && isItem(ls[j])) { i = j - 1; continue; }
        }
        kept.push(ls[i]);
    }
    return kept.join('\n').replace(/\n{3,}/g, '\n\n').trim();
};

// the task comment box and the quick description edit are plain text boxes: put the converted markup in at the caret
document.addEventListener('paste', function (e) {
    var t = e.target;
    if (!t || !/^(tp-comment-text|tpe-desc)$/.test(t.id || '')) return;
    var cd = e.clipboardData;
    if (!cd || (cd.files && cd.files.length)) return;          // pasted pictures keep their own handling
    var html = cd.getData('text/html');
    if (!html || !window.PASTE_HAS_FORMAT.test(html)) return;  // nothing to keep: normal paste
    var md = window.htmlToMarkup(html);
    if (!md) return;
    e.preventDefault();
    if (!document.execCommand('insertText', false, md)) {
        var a = t.selectionStart, b = t.selectionEnd;
        t.setRangeText(md, a, b, 'end');
        t.dispatchEvent(new Event('input', { bubbles: true }));
    }
}, true);
/* Keeps a chat list pinned to its newest message while images finish loading, but only until the reader scrolls
   themselves: after that, nothing may pull them back down. Returns the "go to the bottom" function for one redraw. */
window.chatPin = function (el) {
    if (!el._pinWired) {
        el._pinWired = true;
        const moved = function () { el._userMoved = true; };
        el.addEventListener('wheel', moved, { passive: true });
        el.addEventListener('touchmove', moved, { passive: true });
        el.addEventListener('keydown', moved);
        el.addEventListener('mousedown', function (e) { if (e.target === el) el._userMoved = true; });     // the scrollbar itself
    }
    el._userMoved = false;
    return function () { if (!el._userMoved) el.scrollTop = el.scrollHeight + 9999; };
};
// Clicking a reply's quoted preview jumps to (and briefly highlights) the original message —
// shared by chat, the chat popup, and task comments, all of which render a quote preview above
// a reply. Only works if the original message is already in the DOM (no older-message lazy-load).
if (typeof window.jumpToMsg === 'undefined') {
    window.jumpToMsg = function(id) {
        const b = document.querySelector('[data-msg-id="' + id + '"]');
        if (!b) { if (window.showToast) showToast("Can't find that message — try scrolling up first."); return; }
        b.scrollIntoView({ block: 'center', behavior: 'smooth' });
        const bb = b.querySelector('[class$="-bubble-bg"]') || b;
        const orig = bb.style.boxShadow;
        bb.style.transition = 'box-shadow .3s';
        bb.style.boxShadow = '0 0 0 4px #ffe45c';
        setTimeout(() => { bb.style.boxShadow = orig; }, 1800);
    };
}
// Longest message / comment the server accepts (single source: Message::MAX_CHARS). The send
// functions check this BEFORE clearing the box, and report any other failure instead of leaving a
// "sent" bubble that never reached anyone — an over-long paste used to just vanish silently,
// because the rejected request came back as an opaque redirect the UI never looked at.
if (typeof window.MSG_MAX === 'undefined') { window.MSG_MAX = {{ \App\Models\Message::MAX_CHARS }}; }
if (typeof window.msgTooLong === 'undefined') {
    window.msgTooLong = function(len) {
        if (len <= window.MSG_MAX) return false;
        if (window.showToast) showToast('Message too long — ' + len.toLocaleString() + ' characters, the limit is ' + window.MSG_MAX.toLocaleString() + '. Please split it into parts.');
        return true;
    };
    // A send that the server rejected / that never arrived: take the fake "sent" bubble back out and
    // put the text back in the box so nothing is lost, and say why.
    window.msgSendFailed = function(echo, ta, text, info) {
        if (echo && echo.dataset && echo.dataset.local === '1') echo.remove();
        if (ta && !ta.value && text) { ta.value = text; ta.dispatchEvent(new Event('input', { bubbles: true })); }
        const m = (info && ((info.errors && info.errors.content && info.errors.content[0]) || info.message)) || '';
        if (window.showToast) showToast(/greater than|too long/i.test(m)
            ? 'Message too long — the limit is ' + window.MSG_MAX.toLocaleString() + ' characters.'
            : 'Could not send the message. Please try again.');
    };
}
// Per-user notification preferences (profile → Notifications). Declared idempotently, same
// reasoning as APP_TZ/ME_ID above — this script can run more than once in the same page scope.
@php
    $__notifyPrefs = [
        'messages'       => auth()->user()?->notify_messages ?? true,
        'messages_sound' => auth()->user()?->notify_messages_sound ?? true,
        'tasks'          => auth()->user()?->notify_tasks ?? true,
        'tasks_sound'    => auth()->user()?->notify_tasks_sound ?? true,
    ];
@endphp
if (typeof window.NOTIFY_PREFS === 'undefined') { window.NOTIFY_PREFS = @json($__notifyPrefs); }

// Realtime push (Pusher). When it's configured the server pings this browser the moment a chat
// message / notification lands, and the pollers below shrink into a slow safety net. Not configured,
// unreachable, or signed out → Realtime.connected stays false and every poller runs at full speed
// exactly as before, so this can never make things worse than plain polling.
@php
$__rtConfig = \App\Support\Realtime::clientConfig();
if ($__rtConfig) $__rtConfig['channel'] = \App\Support\Realtime::userChannel((int) auth()->id());
@endphp
if (typeof window.Realtime === 'undefined') {
    window.RT_CONFIG = @json($__rtConfig);
    window.Realtime = (function () {
        const api = { connected: false, _ticks: {} };
        // True for all but every nth call while the socket is up — turns a poll into a slow backstop.
        api.skip = function (key, n) {
            if (!api.connected) return false;
            api._ticks[key] = (api._ticks[key] || 0) + 1;
            return api._ticks[key] % n !== 0;
        };
        const cfg = window.RT_CONFIG;
        if (!cfg || window.ME_ID == null) return api;

        let sockOk = false, channelOk = false;
        const refresh = () => {
            const was = api.connected;
            api.connected = sockOk && channelOk;
            // (Re)connected: anything sent while we were offline was never pushed to us, so catch up once.
            if (api.connected && !was) window.dispatchEvent(new CustomEvent('rt:resync'));
        };
        const s = document.createElement('script');
        s.src = 'https://js.pusher.com/8.4.0/pusher.min.js';
        s.async = true;
        s.onload = function () {
            try {
                const csrf = () => (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
                const pusher = new Pusher(cfg.key, {
                    cluster: cfg.cluster, forceTLS: true,
                    channelAuthorization: { endpoint: '/realtime/auth', transport: 'ajax',
                        headersProvider: () => ({ 'X-CSRF-TOKEN': csrf(), 'Accept': 'application/json' }) },
                });
                const ch = pusher.subscribe(cfg.channel || ('private-user.' + window.ME_ID));
                ch.bind('pusher:subscription_succeeded', () => { channelOk = true; refresh(); });
                ch.bind('pusher:subscription_error',     () => { channelOk = false; refresh(); });
                ch.bind('chat.changed', d => window.dispatchEvent(new CustomEvent('rt:chat',  { detail: d || {} })));
                ch.bind('notif',        d => window.dispatchEvent(new CustomEvent('rt:notif', { detail: d || {} })));
                ch.bind('task.changed', d => window.dispatchEvent(new CustomEvent('rt:task',  { detail: d || {} })));
                ch.bind('call.state',   d => window.dispatchEvent(new CustomEvent('rt:call',  { detail: d || {} })));
                ch.bind('call.signal',  d => window.dispatchEvent(new CustomEvent('rt:callsignal', { detail: d || {} })));
                pusher.connection.bind('state_change', st => {
                    sockOk = st.current === 'connected';
                    if (!sockOk) channelOk = false;     // pusher-js re-subscribes on reconnect, which flips this back
                    refresh();
                });
                api.pusher = pusher;
            } catch (e) { /* stay on polling */ }
        };
        document.head.appendChild(s);
        return api;
    })();
}

let _chatOtherLastReadTs = 0, _chatOtherLastSeenTs = 0;
/* WhatsApp-style tick: single grey = sent, double grey = delivered (their client has polled
   since this was sent, via last_seen_at — the closest signal available without websockets),
   double blue = they've actually opened this conversation since (last_read_at). Groups/general/
   notes have no single "other" party to track, so they just get the delivered-style double tick. */
function chatTickHtml(createdTs) {
    let icon = 'fa-check', color = 'rgba(0,0,0,.35)';
    if (_chatConvType !== 'direct') {
        icon = 'fa-check-double'; color = 'rgba(0,120,80,.5)';
    } else if (_chatOtherLastReadTs && createdTs && createdTs <= _chatOtherLastReadTs) {
        icon = 'fa-check-double'; color = '#0ea5e9';
    } else if (_chatOtherLastSeenTs && createdTs && createdTs <= _chatOtherLastSeenTs) {
        icon = 'fa-check-double'; color = 'rgba(0,120,80,.5)';
    }
    return `<i class="fas ${icon} chat-tick" data-created-ts="${createdTs||0}" style="font-size:13px;color:${color};"></i>`;
}
function chatUpdateSeen() {
    if (_chatConvType !== 'direct') return;
    const inner = document.getElementById('chat-msg-inner');
    if (!inner) return;
    inner.querySelectorAll('.chat-tick').forEach(el => {
        const ts = parseInt(el.dataset.createdTs || '0');
        el.outerHTML = chatTickHtml(ts);
    });
}

/* ── Open / Close ── */
window.chatToggle = function() {
    // On full-page Messenger, don't open popup — navigate there if needed
    if (document.getElementById('cp-wrap')) return;
    _chatOpen ? chatClose() : chatOpen();
};

window.chatOpenDirect = async function(userId) {
    // On the full-page Messenger, use it directly instead of popup
    if (document.getElementById('cp-wrap') && window.cpStartDirect) {
        window.cpStartDirect(userId);
        return;
    }
    if (!_chatOpen) chatOpen();
    for (let i = 0; i < 30 && !_allConvs.length; i++) {
        await new Promise(r => setTimeout(r, 100));
    }
    chatStartDirect(userId);
};

window.chatOpen = function() {
    if (_chatOpen) return;
    // Ask for desktop-notification permission on this user gesture (like Bitrix)
    try { if ('Notification' in window && Notification.permission === 'default') Promise.resolve(Notification.requestPermission()).then(function () { if (window.Push) Push.sync(); }); } catch(e) {}
    _chatOpen = true;
    const p       = document.getElementById('chat-panel');
    const btn     = document.getElementById('chat-close-btn');
    const overlay = document.getElementById('chat-overlay');
    p.classList.add('chat-open');
    p.style.animation = 'chatSlideIn .25s cubic-bezier(.22,1,.36,1)';
    // Backdrop fade-in
    if (overlay) { overlay.style.display = 'block'; void overlay.offsetWidth; overlay.style.opacity = '1'; }
    // Position close button just outside the left edge of the chat panel
    if (btn) {
        const panelLeft = window.innerWidth - (window.innerWidth * 0.9);
        btn.style.left  = (panelLeft - 58) + 'px';
        btn.style.display = 'flex';
    }
    chatLoadConvs();
    _pollTimer = setInterval(chatPoll, 3000);
};

window.chatClose = function() {
    if (!_chatOpen) return;
    _chatOpen = false;
    document.getElementById('chat-panel').classList.remove('chat-open');
    document.getElementById('chat-new-direct-modal').classList.remove('chat-open');
    document.getElementById('chat-new-group-modal').classList.remove('chat-open');
    const btn     = document.getElementById('chat-close-btn');
    const overlay = document.getElementById('chat-overlay');
    if (btn) btn.style.display = 'none';
    if (overlay) { overlay.style.opacity = '0'; setTimeout(() => { overlay.style.display = 'none'; }, 220); }
    if (_pollTimer) { clearInterval(_pollTimer); _pollTimer = null; }
};

/* ── Conversations ── */
// Two independent timers call this (the 3s foreground poll and the 15s background one), so calls
// can overlap and resolve out of order. A monotonic sequence number makes only the LAST call started
// ever apply its result — an older one resolving late is discarded instead of overwriting fresher
// state with stale data, which used to occasionally suppress a real notification.
let _chatLoadSeq = 0;
let _chatConvSig = '';
async function chatLoadConvs() {
    const mySeq = ++_chatLoadSeq;
    try {
        const r = await fetch(API_BASE + '/api/chat/convs');
        const d = await r.json();
        if (mySeq !== _chatLoadSeq) return; // superseded by a newer call — its result already applied
        const isFirstLoad = !_chatBaselineSet;
        const prevUnread = Object.fromEntries(_allConvs.map(c => [c.id, c.unread || 0]));
        _allConvs = d.convs || [];
        _chatBaselineSet = true;
        const totalUnread = _allConvs.reduce((s,c) => s+(c.unread||0), 0);
        chatUpdateBadge(totalUnread);
        chatUpdateUserBadges();
        // Redrawing the whole list every few seconds (even when nothing changed) is what made the
        // panel flicker and jerk mid-scroll — only touch the DOM when the data actually differs
        // (or the list hasn't been drawn yet, e.g. data arrived while the panel was closed).
        const sig = JSON.stringify(_allConvs);
        const listEl = document.getElementById('chat-conv-list');
        if (_chatOpen && (sig !== _chatConvSig || !(listEl && listEl.querySelector('.chat-conv-item')))) chatRenderFilteredConvs();
        _chatConvSig = sig;
        // Only alert for increases after the baseline is established — otherwise every
        // page load/reload would re-announce whatever was already unread beforehand.
        if (!isFirstLoad) {
            _allConvs.forEach(c => {
                if ((c.unread || 0) > (prevUnread[c.id] || 0)) {
                    chatPlaySound();
                    chatShowMsgPopup(c);
                    chatDesktopNotify(c);
                    if (_chatOpen) {
                        const row = document.querySelector(`.chat-conv-item[data-id="${c.id}"]`);
                        if (row) { row.style.animation='none'; void row.offsetWidth; row.style.animation='chatFlash .6s ease-out forwards'; }
                    }
                }
            });
        }
    } catch(e) {
        const el = document.getElementById('chat-conv-list');
        if (el) el.innerHTML =
            '<div style="padding:20px;text-align:center;color:rgba(255,82,82,.7);font-size:12px;">Failed to load</div>';
    }
}

/* ── Per-user message badges on right panel ── */
function chatUpdateUserBadges() {
    document.querySelectorAll('.user-msg-badge').forEach(b => {
        b.style.display = 'none';
        b.textContent = '';
    });
    _allConvs.forEach(c => {
        if (c.type === 'direct' && (c.unread || 0) > 0 && c.other_user_id) {
            const badge = document.querySelector('.user-msg-badge[data-uid="' + c.other_user_id + '"]');
            if (badge) {
                badge.textContent = c.unread > 99 ? '99+' : c.unread;
                badge.style.display = 'flex';
            }
        }
    });
    chatReorderUserRail();
}

/* The "team members" rail on the right is rendered once at page load, sorted by who last
   messaged you — but that order goes stale the moment a new message arrives during the session
   (only the unread badge used to update). Re-rank it after every poll so whoever just messaged
   you jumps to the top live, same as the conversation list itself already does. */
function chatReorderUserRail() {
    const wraps = document.querySelectorAll('.user-avatar-wrap');
    if (!wraps.length) return;
    const container = wraps[0].parentElement;
    const rank = new Map();
    let i = 0;
    _allConvs.forEach(c => { if (c.type === 'direct' && c.other_user_id && !rank.has(c.other_user_id)) rank.set(c.other_user_id, i++); });
    const arr = [...wraps];
    const ranked = arr.map((el, idx) => {
        const uid = parseInt(el.querySelector('.user-avatar-btn')?.dataset.uid || '0', 10);
        return { el, r: rank.has(uid) ? rank.get(uid) : (1e6 + idx) };
    });
    ranked.sort((a, b) => a.r - b.r);
    const changed = ranked.some((x, idx) => x.el !== arr[idx]);
    if (!changed) return;
    ranked.forEach(x => container.appendChild(x.el));
}

/* ── Desktop (browser) notification for new chat messages — like Bitrix ── */
function chatDesktopNotify(conv) {
    try {
        if (window.NOTIFY_PREFS && !window.NOTIFY_PREFS.messages) return;
        if (!('Notification' in window) || Notification.permission !== 'granted') return;
        // Skip only when actively looking at this exact conversation
        if (!document.hidden && _chatOpen && _activeConvId === conv.id) return;
        const body = conv.lastMsg ? previewText(conv.lastMsg.text || '') : 'New message';
        const n = new Notification(conv.name || 'New message', {
            body: (body || 'New message').substring(0, 120),
            icon: conv.avatar || '{{ asset('logo-dark.png') }}',
            tag: 'ikia-chat-' + conv.id,
            renotify: true,
        });
        n.onclick = function() {
            window.focus();
            if (conv.type === 'direct' && conv.other_user_id) chatOpenDirect(conv.other_user_id);
            else if (!_chatOpen) chatOpen();
            n.close();
        };
        // Auto-dismiss after 5s (some OSes/browsers otherwise leave it up indefinitely)
        setTimeout(() => { try { n.close(); } catch(e2) {} }, 5000);
    } catch(e) {}
}

/* Slide remaining stacked popups up to fill the gap left by one that just closed */
function _repositionMsgPopups() {
    document.querySelectorAll('.cmsg-popup').forEach((el, i) => {
        el.style.top = (58 + i * 78) + 'px';
    });
}

/* ── Floating popup notification for new messages ── */
function chatShowMsgPopup(conv) {
    if (window.NOTIFY_PREFS && !window.NOTIFY_PREFS.messages) return;
    if (_chatOpen && _activeConvId === conv.id) return; // already viewing this conv
    const pid = 'cmsgpop-' + conv.id;
    const old = document.getElementById(pid);
    if (old) old.remove();
    const stackCount = document.querySelectorAll('.cmsg-popup').length;
    const popup = document.createElement('div');
    popup.id = pid;
    popup.className = 'cmsg-popup';
    const initials = (conv.name || '?').split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase();
    const eName = (conv.name || '').replace(/&/g,'&amp;').replace(/</g,'&lt;');
    const rawText = conv.lastMsg ? conv.lastMsg.text || '' : 'New message';
    const ePreview = previewText(rawText).substring(0, 48).replace(/&/g,'&amp;').replace(/</g,'&lt;');
    popup.style.cssText = 'position:fixed;top:' + (58 + stackCount * 78) + 'px;right:62px;'
        + 'background:#fff;backdrop-filter:blur(20px);'
        + 'border:1px solid #e2e8f0;border-radius:14px;'
        + 'padding:11px 13px;z-index:9997;width:250px;cursor:pointer;'
        + 'box-shadow:0 8px 30px rgba(0,0,0,.16);'
        + 'transition:top .25s ease;'
        + 'animation:chatPopupIn .28s cubic-bezier(.22,1,.36,1) forwards;';
    popup.innerHTML = '<div style="display:flex;align-items:center;gap:10px;">'
        + '<div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#e0f7fa,#e3f2fd);'
        +   'flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#0891b2;">' + initials + '</div>'
        + '<div style="flex:1;min-width:0;">'
        +   '<div style="color:#111827;font-size:12.5px;font-weight:600;margin-bottom:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + eName + '</div>'
        +   '<div style="color:#6b7280;font-size:11.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + ePreview + '</div>'
        + '</div>'
        + '<button class="cmsgpop-x" style="background:none;border:none;color:#9ca3af;cursor:pointer;font-size:18px;padding:0 0 0 6px;line-height:1;flex-shrink:0;">×</button>'
        + '</div>';
    popup.querySelector('.cmsgpop-x').addEventListener('click', function(e) {
        e.stopPropagation();
        popup.remove();
        _repositionMsgPopups();
    });
    popup.addEventListener('click', function() {
        popup.remove();
        _repositionMsgPopups();
        if (conv.type === 'direct' && conv.other_user_id) {
            chatOpenDirect(conv.other_user_id);
        } else {
            if (!_chatOpen) chatOpen();
        }
    });
    document.body.appendChild(popup);
    setTimeout(function() {
        if (popup.parentNode) {
            popup.style.animation = 'chatPopupOut .22s ease-in forwards';
            setTimeout(() => { popup.remove(); _repositionMsgPopups(); }, 220);
        }
    }, 5000);
}

/* ── Floating popup notification for a newly created task ── */
window.showTaskCreatedPopup = function(task) {
    const pid = 'tcreatepop-' + (task.id || Date.now());
    const old = document.getElementById(pid);
    if (old) old.remove();
    const stackCount = document.querySelectorAll('.cmsg-popup').length;
    const popup = document.createElement('div');
    popup.id = pid;
    popup.className = 'cmsg-popup';
    const eTitle = (task.title || '').replace(/&/g,'&amp;').replace(/</g,'&lt;');
    const url = task.url || (task.id ? ('/tasks/kanban?task=' + task.id) : '#');
    popup.style.cssText = 'position:fixed;top:' + (58 + stackCount * 90) + 'px;right:62px;'
        + 'background:#fff;'
        + 'border:1px solid #e2e8f0;border-radius:14px;'
        + 'padding:12px 13px;z-index:9997;width:260px;'
        + 'box-shadow:0 8px 30px rgba(0,0,0,.16);'
        + 'transition:top .25s ease;'
        + 'animation:chatPopupIn .28s cubic-bezier(.22,1,.36,1) forwards;';
    popup.innerHTML = '<div style="display:flex;align-items:flex-start;gap:10px;">'
        + '<div style="width:34px;height:34px;border-radius:50%;background:#dcfce7;'
        +   'flex-shrink:0;display:flex;align-items:center;justify-content:center;"><i class="fas fa-check" style="color:#16a34a;font-size:14px;"></i></div>'
        + '<div style="flex:1;min-width:0;">'
        +   '<div style="color:#111827;font-size:12.5px;font-weight:600;margin-bottom:2px;">Task created successfully</div>'
        +   '<div style="color:#6b7280;font-size:11.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:8px;">' + eTitle + '</div>'
        +   '<a href="' + url + '" style="display:inline-block;color:#0ea5e9;font-size:12px;font-weight:600;text-decoration:none;">View task →</a>'
        + '</div>'
        + '<button class="tcreatepop-x" style="background:none;border:none;color:#9ca3af;cursor:pointer;font-size:18px;padding:0 0 0 6px;line-height:1;flex-shrink:0;">×</button>'
        + '</div>';
    const remove = () => { popup.style.animation = 'chatPopupOut .22s ease-in forwards'; setTimeout(() => { popup.remove(); _repositionMsgPopups(); }, 220); };
    popup.querySelector('.tcreatepop-x').addEventListener('click', function(e) { e.stopPropagation(); remove(); });
    document.body.appendChild(popup);
    setTimeout(() => { if (popup.parentNode) remove(); }, 5000);
};

/* ── Send sound (short soft swoosh) ── */
function chatSendSound() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain); gain.connect(ctx.destination);
        osc.type = 'sine';
        osc.frequency.setValueAtTime(900, ctx.currentTime);
        osc.frequency.exponentialRampToValueAtTime(600, ctx.currentTime + 0.12);
        gain.gain.setValueAtTime(0, ctx.currentTime);
        gain.gain.linearRampToValueAtTime(0.07, ctx.currentTime + 0.01);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.18);
        osc.start(ctx.currentTime);
        osc.stop(ctx.currentTime + 0.2);
    } catch(e) {}
}

function previewText(t) {
    return (t||'')
        .replace(/\[img\].*?\[\/img\]/gs,    '📷 Photo')
        .replace(/\[file name="[^"]*"\].*?\[\/file\]/gs, '📎 File')
        .replace(/\[voice(?:\s+dur="[^"]*")?\].*?\[\/voice\]/gs, '🎤 Voice')
        .replace(/\[URL=([^\]]*)\]([\s\S]*?)\[\/URL\]/gi, '$2')
        .replace(/\[URL\]([\s\S]*?)\[\/URL\]/gi, '$1')
        .replace(/\[\/?(B|I|S|U|CODE)\]/gi, '');
}

function chatRenderConvs(list) {
    const el = document.getElementById('chat-conv-list');
    if (!list.length) {
        el.innerHTML = '<div style="padding:30px 16px;text-align:center;color:#94a3b8;font-size:12px;">No conversations yet</div>';
        return;
    }
    el.innerHTML = list.map(c => {
        const avatar  = convAvatar(c, 48, true);
        const unread  = (c.unread && _activeConvId !== c.id) ? c.unread : 0;
        const lastLine = c.lastMsg
            ? `<span class="cc-l" style="color:${unread?'#333':'#7d8790'};font-size:14px;font-weight:${unread?'500':'400'};white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                 ${c.lastMsg.byMe ? '<i class="fas fa-reply" style="font-size:11px;margin-right:7px;color:#9aa5ad;"></i>' : (c.type!=='direct'?escH(c.lastMsg.senderName||'')+': ':'')}${escH(previewText(c.lastMsg.text).substring(0,38))}
               </span>`
            : `<span class="cc-l" style="color:#a3adba;font-size:14px;">No messages yet</span>`;
        const timeStr = c.lastMsg ? `<span class="cc-t" style="color:${unread?'#2f70d6':'#9aa5ad'};font-size:12px;flex-shrink:0;">${c.lastMsg.time}</span>` : '';
        const badge   = unread ? `<div style="min-width:18px;height:18px;border-radius:9px;background:#2f70d6;color:#fff;font-size:10.5px;font-weight:700;display:flex;align-items:center;justify-content:center;padding:0 5px;flex-shrink:0;">${unread>99?'99+':unread}</div>` : '';
        const isActive = _activeConvId === c.id;
        return `<div class="chat-conv-item${isActive?' active':''}${unread?' chat-conv-unread':''}" onclick="chatSelectConv(${c.id})" data-id="${c.id}">
            ${avatar}
            <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:2px;">
                    <span class="cc-n" style="color:#333;font-size:15.5px;font-weight:${unread?'600':'500'};white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:190px;">${escH(c.name)}</span>
                    ${timeStr}
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:4px;">
                    <div style="flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${lastLine}</div>
                    ${badge}
                </div>
            </div>
        </div>`;
    }).join('');
}

function convAvatar(c, size, noDot) {
    const s = size + 'px';
    if (c.type==='notes') return `<div style="width:${s};height:${s};border-radius:50%;background:#2fc7f7;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-bookmark" style="font-size:${Math.round(size*.4)}px;color:#fff;"></i></div>`;
        if (c.type === 'general') {
        return `<div style="width:${s};height:${s};border-radius:50%;background:rgba(0,212,232,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-globe" style="font-size:${size*0.45}px;color:#00D4E8;"></i></div>`;
    }
    if (c.type === 'group') {
        return `<div style="width:${s};height:${s};border-radius:50%;background:rgba(139,92,246,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-users" style="font-size:${size*0.4}px;color:#a78bfa;"></i></div>`;
    }
    if (c.avatar) {
        return `<img src="${c.avatar}" style="width:${s};height:${s};border-radius:50%;object-fit:cover;flex-shrink:0;">`;
    }
    const initials = c.name.split(' ').map(w=>w[0]).slice(0,2).join('').toUpperCase();
    return `<div style="width:${s};height:${s};border-radius:50%;background:rgba(27,114,232,.25);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#60a5fa;font-size:${size*0.38}px;font-weight:700;">${initials}</div>`;
}

window.chatFilterConvs = function(q) {
    _chatSearchQuery = q || '';
    chatRenderFilteredConvs();
};
// Re-render against whatever search text is currently typed — used both by the search box itself
// and by every background poll of _allConvs, so a poll landing mid-search doesn't silently wipe
// the filter back to the full list a few seconds after typing.
function chatRenderFilteredConvs() {
    const q = _chatSearchQuery;
    chatRenderConvs(q ? _allConvs.filter(c => c.name.toLowerCase().includes(q.toLowerCase())) : _allConvs);
}

/* ── Select conversation ── */
window.chatSelectConv = async function(id) {
    if (window._popupSearch) _popupSearch.reset();
    if (window._popupAbout) _popupAbout.reset();
    // Per-chat draft: save the draft of the conversation we're leaving before switching
    const _prevTa = document.getElementById('chat-textarea');
    if (_activeConvId && _prevTa) {
        try { const v = _prevTa.value; if (v.trim()) localStorage.setItem('chat_draft_' + _activeConvId, v); else localStorage.removeItem('chat_draft_' + _activeConvId); } catch(e) {}
    }
    _activeConvId = id;
    _lastMsgId = 0;
    // Mark active in list
    document.querySelectorAll('.chat-conv-item').forEach(el => {
        const match = +el.dataset.id === id;
        el.classList.toggle('active', match);
        if (match) el.classList.remove('chat-conv-unread');
    });
    // Show loader in messages area
    const msgArea = document.getElementById('chat-msg-area');
    const _storedMsgs = (LocalCache.get('msgs', id) || {}).messages;
    let _shownFromCache = '';
    if (_storedMsgs && _storedMsgs.length) {
        try { chatRenderMsgs(_storedMsgs); _shownFromCache = JSON.stringify(_storedMsgs); } catch (e) { _shownFromCache = ''; }
    }
    if (!_shownFromCache) msgArea.innerHTML = '<div style="padding:30px;text-align:center;color:rgba(255,255,255,.25);font-size:12px;"><i class="fas fa-spinner fa-spin"></i></div>';
    msgArea.style.display = 'flex';
    document.getElementById('chat-right-empty').style.display = 'none';
    document.getElementById('chat-right-head').style.display  = 'flex';
    try { const _c0 = _allConvs.find(c => c.id === id); if (_c0) chatUpdateHeader(_c0); } catch(e) {}
    document.getElementById('chat-input-area').style.display  = 'block';

    try {
        const r = await fetch(API_BASE + '/api/chat/convs/' + id + '/msgs');
        const d = await r.json();
        // Update header
        const conv = d.conv;
        chatUpdateHeader(conv);
        _chatOtherLastReadTs = d.otherLastReadTs || 0;
        _chatOtherLastSeenTs = d.otherLastSeenTs || 0;
        const msgs = d.messages || [];
        _chatHasMore = !!d.hasMore; _chatLoadingOlder = false;
        if (msgs.length) {
            _chatFirstTs = Math.min(...msgs.map(m => m.createdTs));
            _chatFirstId = Math.min(...msgs.filter(m => m.createdTs === _chatFirstTs).map(m => m.id));
        }
        if (!(_shownFromCache && _shownFromCache === JSON.stringify(msgs))) chatRenderMsgs(msgs);       // unchanged since last time: leave it be
        LocalCache.set('msgs', id, { messages: msgs.slice(-40), hasMore: _chatHasMore || msgs.length > 40, convType: conv.type || '' });
        setTimeout(function () { const a = document.getElementById('chat-msg-area'); if (a && a.scrollHeight <= a.clientHeight + 40) chatLoadOlder(); }, 300);
        if (msgs.length) _lastMsgId = Math.max(...msgs.map(m => m.id));
        // Restore this conversation's saved draft and focus the box so typing works on click
        const _ta = document.getElementById('chat-textarea');
        if (_ta) {
            try { _ta.value = localStorage.getItem('chat_draft_' + id) || ''; } catch(e) { _ta.value = ''; }
            _ta.focus();
        }
    } catch(e) {
        msgArea.innerHTML = '<div style="padding:20px;text-align:center;color:rgba(255,82,82,.7);font-size:12px;">Failed to load messages</div>';
    }
};

function chatUpdateHeader(conv) {
    _chatConvType = conv.type || '';
    if (window.Call) Call.updateButton('chat-call-btn', (_allConvs || []).find(x => x.id === conv.id) || conv);
    const avatarEl = document.getElementById('chat-rh-avatar');
    const nameEl   = document.getElementById('chat-rh-name');
    const subEl    = document.getElementById('chat-rh-sub');

    nameEl.textContent = conv.name || 'Chat';
    const onlEl = document.getElementById('chat-rh-online'); if (onlEl) onlEl.textContent = '';

    if (conv.type === 'general') {
        avatarEl.innerHTML = '<i class="fas fa-globe" style="font-size:16px;color:#00D4E8;"></i>';
        avatarEl.style.background = 'rgba(0,212,232,.15)';
        subEl.textContent = 'General channel';
    } else if (conv.type === 'notes') {
        avatarEl.innerHTML = '<i class="fas fa-bookmark" style="font-size:18px;color:#fff;"></i>';
        avatarEl.style.background = '#2fc7f7';
        subEl.textContent = 'Only you can see this chat';
    } else if (conv.type === 'group') {
        avatarEl.innerHTML = '<i class="fas fa-users" style="font-size:14px;color:#a78bfa;"></i>';
        avatarEl.style.background = 'rgba(139,92,246,.15)';
        subEl.textContent = conv.members + ' members';
    } else {
        // Direct — find conv in list for avatar
        const c = _allConvs.find(x => x.id === conv.id);
        const _av = conv.avatar || (c && c.avatar);
        if (_av) {
            avatarEl.innerHTML = `<img src="${_av}" style="width:100%;height:100%;object-fit:cover;">`;
            avatarEl.style.background = 'transparent';
        } else {
            const initials = (conv.name||'?').split(' ').map(w=>w[0]).slice(0,2).join('').toUpperCase();
            avatarEl.innerHTML = `<span style="font-size:13px;font-weight:700;color:#60a5fa;">${initials}</span>`;
            avatarEl.style.background = 'rgba(27,114,232,.2)';
        }
        subEl.textContent = conv.position || (c && c.position) || 'Direct message';
        if (onlEl) onlEl.textContent = conv.online ? 'Online' : (conv.last_seen ? 'Last seen ' + conv.last_seen : 'Offline');
    }
}

/* ── Messages ── */
function chatRenderMsgs(msgs) {
    const el = document.getElementById('chat-msg-area');
    if (!msgs.length) {
        el.innerHTML = '<div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;color:rgba(255,255,255,.7);font-size:12px;font-weight:500;"><i class="fas fa-comment-dots" style="font-size:28px;color:rgba(255,255,255,.4);"></i>No messages yet — say hello!</div>';
        return;
    }

    let html = '';
    let prevDate  = null;
    let prevAuthorId = null;

    msgs.forEach((m, i) => {
        // Date divider
        if (m.date !== prevDate) {
            const label = chatDayLabel(m.date);
            html += `<div style="display:flex;align-items:center;justify-content:center;margin:12px 0 8px;">
                <span style="background:#538b7f;color:#fff;font-size:13px;font-weight:600;padding:3px 16px;border-radius:14px;white-space:nowrap;">${label.toLowerCase()}</span>
            </div>`;
            prevDate = m.date;
            prevAuthorId = null;
        }

        const showName = _chatConvType !== 'direct' && !m.isMine && prevAuthorId !== m.author.id;
        html += chatBubble({isMine: m.isMine, name: m.author.name, avatar: m.author.avatar, text: m.text, time: m.time, showName, msgId: m.id, createdTs: m.createdTs||0, reactions: m.reactions, myReactions: m.myReactions, parentId: m.parentId, parentPreview: m.parentPreview});
        prevAuthorId = m.author.id;
        _chatLastAuthor = m.author.id;
    });

    el.innerHTML = `<div id="chat-msg-inner" style="margin:auto auto 0;width:100%;max-width:900px;display:flex;flex-direction:column;gap:3px;">${html}</div>`;
    const goBottomChat = window.chatPin(el);          // pins to the newest message while images load; stops once the reader scrolls
    goBottomChat();
    el.querySelectorAll('img').forEach(function(img) {
        if (!img.complete) img.addEventListener('load', goBottomChat, { once: true });
    });
    // Unify all images in this conversation into one gallery
    const _cImgs = [...el.querySelectorAll('img[style*="cursor:zoom-in"]')];
    if (_cImgs.length > 1 && window.registerGallery) {
        const _cGk = window.registerGallery(_cImgs.map(i => i.src));
        _cImgs.forEach((img, idx) => img.setAttribute('onclick', `imgLightbox(${_cGk},${idx})`));
    }
}

function chatDayLabel(dateStr) {
    const _pad = n => String(n).padStart(2,'0');
    const _n = new Date(); const today = _n.getFullYear()+'-'+_pad(_n.getMonth()+1)+'-'+_pad(_n.getDate());
    const _y = new Date(Date.now()-86400000); const yest = _y.getFullYear()+'-'+_pad(_y.getMonth()+1)+'-'+_pad(_y.getDate());
    if (dateStr === today)  return 'Today';
    if (dateStr === yest)   return 'Yesterday';
    return new Date(dateStr).toLocaleDateString('en-GB',{day:'numeric',month:'short',year:'numeric'});
}

function renderMsgContent(text, isMine) {
    const parts = text.split(/(\[img\].*?\[\/img\]|\[file name="[^"]*"\].*?\[\/file\]|\[voice(?:\s+dur="[^"]*")?\].*?\[\/voice\]|\[URL=[^\]]*\].*?\[\/URL\]|\[URL\].*?\[\/URL\])/gi);
    const allImgs = [];
    parts.forEach(p => { const m = p.match(/^\[img\](.*?)\[\/img\]$/i); if (m) allImgs.push(m[1]); });
    const galKey = allImgs.length > 1 && window.registerGallery ? window.registerGallery(allImgs) : null;
    let out = '', imgIdx = 0;
    parts.forEach(part => {
        const imgM   = part.match(/^\[img\](.*?)\[\/img\]$/i);
        const fileM  = part.match(/^\[file name="([^"]*)"\](.*?)\[\/file\]$/i);
        const voiceM = part.match(/^\[voice(?:\s+dur="([^"]*)")?\](.*?)\[\/voice\]$/i);
        const urlAtM = part.match(/^\[URL=([^\]]*)\](.*?)\[\/URL\]$/i);
        const urlM   = part.match(/^\[URL\](.*?)\[\/URL\]$/i);
        if (imgM) {
            const ci = imgIdx++;
            if (allImgs.length > 1 && window.msgImgMosaic) { if (ci === 0) out += window.msgImgMosaic(allImgs, galKey); return; }
            // JSON.stringify keeps quotes inside a JS string; escH keeps it inside the onclick attribute
            const fn = galKey !== null ? `imgLightbox(${galKey},${ci})` : `imgLightbox(${escH(JSON.stringify(imgM[1]))},0)`;
            out += `<img src="${escH(imgM[1])}" style="max-width:280px;max-height:220px;object-fit:cover;border-radius:8px;display:block;margin:4px 0;cursor:zoom-in;transition:opacity .15s;" loading="lazy" onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'" onclick="${fn}">`;
        } else if (fileM) {
            const _fu = /^(https?:\/\/|\/)/i.test(fileM[2]) ? fileM[2] : '#';
            out += `<a href="${escH(fileViewHref(_fu))}"${window.fileLinkAttrs?fileLinkAttrs(_fu,fileM[1]):' target="_blank" rel="noopener"'}
                style="display:inline-flex;align-items:center;gap:6px;background:rgba(0,0,0,.12);border-radius:7px;padding:5px 10px;color:inherit;text-decoration:none;font-size:11.5px;margin:3px 0;">
                <i class="fas fa-file" style="opacity:.7;"></i>${escH(fileM[1])}
            </a>`;
        } else if (voiceM) {
            out += window.voiceBubbleHtml ? window.voiceBubbleHtml(voiceM[2]||'', voiceM[1]||'0:00', !!isMine) : '';
        } else if (urlAtM) {
            const _su1 = /^https?:\/\//i.test(urlAtM[1]) ? urlAtM[1] : '#';
            out += `<a href="${escH(_su1)}" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline;">${escH(urlAtM[2]||urlAtM[1])}</a>`;
        } else if (urlM) {
            const _su2 = /^https?:\/\//i.test(urlM[1]) ? urlM[1] : '#';
            out += `<a href="${escH(_su2)}" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline;">${escH(urlM[1])}</a>`;
        } else if (part && !(allImgs.length > 1 && !part.trim())) {
            out += `<span style="white-space:pre-wrap;word-break:break-word;">${window.MsgUX ? MsgUX.highlightMentions(linkify(part)) : linkify(part)}</span>`;
        }
    });
    return out;
}

function chatRxnBadge(reactions, myReactions, msgId) {
    const pills = MsgUX.pills(reactions, {{ auth()->id() }}, 'chatLikeClick', msgId);
    return `<div id="chat-rxn-${msgId}" style="${pills ? 'display:flex;flex-wrap:wrap;gap:4px;margin-top:4px;' : 'min-height:0;'}">${pills}</div>`;
}

function chatQuoteHtml(parentPreview, isMine, parentId) {
    if (!parentPreview) return '';
    const barColor = isMine ? '#5fa83c' : '#20a0e0';
    const click = parentId ? ` onclick="jumpToMsg(${parentId})"` : '';
    const cursor = parentId ? 'cursor:pointer;' : '';
    return `<div${click} style="${cursor}border-left:3px solid ${barColor};padding:3px 8px;margin-bottom:5px;background:rgba(0,0,0,.04);border-radius:4px;overflow:hidden;">
        <div style="font-size:12.5px;font-weight:600;color:${barColor};">${escH(parentPreview.author||'')}</div>
        <div style="font-size:13px;color:rgba(0,0,0,.55);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${escH(parentPreview.text||'')}</div>
    </div>`;
}
function chatBubble({isMine, name, avatar, text, time, showName=true, msgId=null, createdTs=0, reactions=null, myReactions=null, parentId=null, parentPreview=null}) {
    const content = renderMsgContent(text, isMine);
    const quote = chatQuoteHtml(parentPreview, isMine, parentId);
    if (isMine) {
        const rawEsc = text.replace(/&/g,'&amp;').replace(/"/g,'&quot;');
        const actions = msgId ? `<div class="chat-msg-actions">
            <button class="chat-action-btn like" onclick="MsgUX.pick(event,this,'chat',${msgId})" title="React"><i class="far fa-thumbs-up"></i></button>
            <button class="chat-action-btn" onclick="chatDotsClick(event,this,${msgId},true,${createdTs})" title="More"><i class="fas fa-ellipsis"></i></button>
        </div>` : '';
        const rxn = msgId ? chatRxnBadge(reactions, myReactions, msgId) : '';
        return `<div data-msg-id="${msgId||''}" data-mine="1" data-created-ts="${createdTs}" data-sender="You" class="chat-msg-outer" style="display:flex;justify-content:flex-end;align-items:center;gap:4px;margin-bottom:2px;">
            ${actions}
            <div style="max-width:85%;min-width:0;">
                <div class="chat-bubble-bg" style="background:#e3f9c9;border-radius:14px 4px 14px 14px;padding:10px 14px 7px;">
                    ${quote}
                    <div data-raw="${rawEsc}" style="font-size:15.5px;color:#173a20;line-height:1.5;">${content}</div>
                    <div style="display:flex;align-items:center;justify-content:flex-end;gap:4px;margin-top:3px;">
                        <span style="font-size:11.5px;color:rgba(0,0,0,.4);">${time}</span>
                        ${chatTickHtml(createdTs)}
                    </div>
                </div>
                ${MsgUX.dlAllHtml(text)}
                ${rxn}
            </div>
        </div>`;
    } else {
        const avatarHtml = avatar
            ? `<img src="${avatar}" style="width:44px;height:44px;border-radius:50%;object-fit:cover;flex-shrink:0;margin-top:2px;">`
            : `<div style="width:44px;height:44px;border-radius:50%;background:rgba(100,116,139,.3);display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;font-size:15px;color:#94a3b8;">${name[0]||'?'}</div>`;
        const nameHtml = showName
            ? `<span style="font-size:13px;color:#4f7f76;font-weight:600;display:block;margin-bottom:2px;">${escH(name)}</span>`
            : '';
        const actionsOther = msgId ? `<div class="chat-msg-actions">
            <button class="chat-action-btn like" onclick="MsgUX.pick(event,this,'chat',${msgId})" title="React"><i class="far fa-thumbs-up"></i></button>
            <button class="chat-action-btn" onclick="chatDotsClick(event,this,${msgId},false,${createdTs})" title="More"><i class="fas fa-ellipsis"></i></button>
        </div>` : '';
        const rxnOther = msgId ? chatRxnBadge(reactions, myReactions, msgId) : '';
        return `<div data-msg-id="${msgId||''}" data-mine="0" data-created-ts="${createdTs}" data-sender="${escH(name)}" class="chat-msg-outer" style="display:flex;align-items:center;gap:4px;margin-bottom:2px;${showName?'margin-top:6px':''}">
            ${avatarHtml}
            <div style="max-width:85%;min-width:0;">
                ${nameHtml}
                <div class="chat-bubble-bg" style="background:#fff;border-radius:4px 14px 14px 14px;padding:10px 14px 7px;">
                    ${quote}
                    <div style="font-size:15.5px;color:#1e293b;line-height:1.5;">${content}</div>
                    <span style="font-size:11.5px;color:rgba(0,0,0,.4);display:block;margin-top:3px;text-align:right;">${time}</span>
                </div>
                ${MsgUX.dlAllHtml(text)}
                ${rxnOther}
            </div>
            ${actionsOther}
        </div>`;
    }
}

let _chatCtxMsgId = null, _chatCtxIsMine = false;
window.chatDotsClick = function(e, btn, msgId, isMine, createdTs) {
    e.stopPropagation();
    _chatCtxMsgId = msgId;
    _chatCtxIsMine = isMine;
    let canEdit = isMine && (Date.now()/1000 - createdTs) < 86400;
    { const _r = document.querySelector(`[data-msg-id="${msgId}"] [data-raw]`); const raw = _r ? (_r.dataset.raw || '') : ''; if (/\[(img|file|voice)/i.test(raw)) canEdit = false; }
    const menu = document.getElementById('chat-msg-ctx');
    menu.innerHTML =
        `<div class="chat-ctx-item" onclick="chatCtxReply()"><span>Reply</span><i class="fas fa-quote-right"></i></div>` +
        `<div class="chat-ctx-item" onclick="chatCtxCopy()"><span>Copy</span><i class="far fa-copy"></i></div>` +
        (canEdit ? `<div class="chat-ctx-item" onclick="chatCtxEdit()"><span>Edit</span><i class="fas fa-pen"></i></div>` : '') +
        `<div class="chat-ctx-item" onclick="chatCtxForward()"><span>Forward</span><i class="fas fa-share"></i></div>` +
        `<div class="chat-ctx-item" onclick="chatCtxTask()"><span>Create task</span><i class="far fa-square-check"></i></div>` +
        (isMine ? `<div class="ctx-divider"></div><div class="chat-ctx-item chat-ctx-del" onclick="chatCtxDelete()"><span>Delete</span><i class="far fa-trash-can"></i></div>` : '');

    /* position:fixed — menu stays in original DOM, never moved into message area */
    menu.style.display = 'block';

    const btnRect = btn.getBoundingClientRect();
    const mW = menu.offsetWidth || 130;
    const mH = menu.offsetHeight || 100;
    let x = btnRect.left + btnRect.width / 2 - mW / 2;
    let y = btnRect.bottom + 6;
    if (y + mH > window.innerHeight - 8) y = btnRect.top - mH - 6;
    x = Math.max(8, Math.min(x, window.innerWidth - mW - 8));
    y = Math.max(8, y);
    menu.style.left = x + 'px';
    menu.style.top  = y + 'px';
};
window.chatLikeClick = async function(e, btn, msgId, emoji) {
    if (e) e.stopPropagation();
    const em = emoji || '👍';
    if (btn) btn.style.opacity = '0.5';
    try {
        const r = await fetch(`${API_BASE}/api/chat/msgs/${msgId}/react`, {
            method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
            body: JSON.stringify({emoji: em})
        });
        const d = await r.json();
        const rxnEl = document.getElementById(`chat-rxn-${msgId}`);
        if (rxnEl) {
            const rxns = d.reactions || {};
            const myId = {{ auth()->id() }};
            const myR  = Object.keys(rxns).filter(k => (rxns[k]||[]).includes(myId));
            const badges = MsgUX.pills(rxns, myId, 'chatLikeClick', msgId);
            rxnEl.style.display = badges ? 'flex' : 'none';
            rxnEl.innerHTML = badges;
            rxnEl.style.flexWrap = 'wrap';
            rxnEl.style.gap = '3px';
            rxnEl.style.marginTop = '3px';
        }
    } catch(err) {}
    if (btn) btn.style.opacity = '';
};
let _chatReplyToId = null, _chatReplyPreview = null;
window.chatCancelReply = function() {
    _chatReplyToId = null;
    _chatReplyPreview = null;
    document.getElementById('chat-reply-bar').style.display = 'none';
};
window.chatCtxReply = function() {
    document.getElementById('chat-msg-ctx').style.display = 'none';
    if (!_chatCtxMsgId) return;
    const row = document.querySelector(`[data-msg-id="${_chatCtxMsgId}"]`);
    const raw = row ? (row.querySelector('[data-raw]')?.dataset.raw || '') : '';
    const senderName = row?.dataset.mine === '1' ? 'You' : (row?.dataset.sender || 'Someone');
    const preview = raw.replace(/\[img\].*?\[\/img\]/g,'[image]').replace(/\[file name="[^"]*"\].*?\[\/file\]/g,'[file]').replace(/\[voice[^\]]*\].*?\[\/voice\]/g,'[voice]').substring(0,100);
    _chatReplyToId = _chatCtxMsgId;
    _chatReplyPreview = {author: senderName, text: preview};
    document.getElementById('chat-reply-name').textContent = senderName;
    document.getElementById('chat-reply-text').textContent = preview;
    document.getElementById('chat-reply-bar').style.display = 'flex';
    const ta = document.getElementById('chat-textarea');
    ta.focus();
};
window.chatCtxCopy = function() {
    document.getElementById('chat-msg-ctx').style.display = 'none';
    if (!_chatCtxMsgId) return;
    const row = document.querySelector(`[data-msg-id="${_chatCtxMsgId}"]`);
    const raw = row ? (row.querySelector('[data-raw]')?.dataset.raw || '') : '';
    if (navigator.clipboard) navigator.clipboard.writeText(raw).catch(()=>{});
};
window.chatCtxForward = function() {
    document.getElementById('chat-msg-ctx').style.display = 'none';
    if (!_chatCtxMsgId) return;
    const row = document.querySelector(`[data-msg-id="${_chatCtxMsgId}"]`);
    const raw = row ? (row.querySelector('[data-raw]')?.dataset.raw || row.querySelector('[data-msg-text]')?.dataset.raw || '') : '';
    if (raw) MsgUX.forward(raw, _allConvs, _activeConvId);
};
window.chatCtxTask = function() {
    document.getElementById('chat-msg-ctx').style.display = 'none';
    if (!_chatCtxMsgId) return;
    const row = document.querySelector(`[data-msg-id="${_chatCtxMsgId}"]`);
    const raw = row ? (row.querySelector('[data-raw]')?.dataset.raw || '') : '';
    MsgUX.task(raw);
};
let _chatEditingId = null;
window.chatCtxEdit = function() {
    document.getElementById('chat-msg-ctx').style.display = 'none';
    if (!_chatCtxMsgId || !_chatCtxIsMine) return;
    const row = document.querySelector(`[data-msg-id="${_chatCtxMsgId}"]`);
    const raw = row ? (row.querySelector('[data-raw]')?.dataset.raw || '') : '';
    if (!raw || /\[(img|file|voice)/i.test(raw)) return;
    _chatEditingId = _chatCtxMsgId;
    const ta = document.getElementById('chat-textarea');
    ta.value = raw;
    let bar = document.getElementById('chat-edit-bar');
    if (!bar) {
        bar = document.createElement('div');
        bar.id = 'chat-edit-bar';
        bar.style.cssText = 'display:none;align-items:center;gap:10px;padding:9px 14px;margin-bottom:8px;background:#fff;border-radius:10px;border-left:4px solid #20a0e0;box-shadow:0 1px 3px rgba(0,0,0,.12);';
        bar.innerHTML = '<i class="fas fa-pen" style="font-size:13px;color:#20a0e0;"></i><span style="flex:1;min-width:0;"><span style="display:block;font-size:12.5px;font-weight:600;color:#20a0e0;">Editing message</span><span id="chat-edit-snip" style="display:block;font-size:13px;color:#6b7680;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"></span></span><button type="button" onclick="chatCancelEdit()" title="Cancel" style="background:none;border:none;color:#9aa5ad;font-size:20px;cursor:pointer;line-height:1;">&times;</button>';
        const area = document.getElementById('chat-input-area');
        const wrap = area.firstElementChild || area;
        wrap.insertBefore(bar, wrap.firstChild);
    }
    bar.style.display = 'flex';
    document.getElementById('chat-edit-snip').textContent = raw.replace(/\s+/g, ' ').slice(0, 120);
    ta.focus(); ta.selectionStart = ta.selectionEnd = ta.value.length;
};
window.chatCancelEdit = function() {
    _chatEditingId = null;
    const ta = document.getElementById('chat-textarea'); if (ta) ta.value = '';
    const bar = document.getElementById('chat-edit-bar'); if (bar) bar.style.display = 'none';
};
document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && _chatEditingId) chatCancelEdit(); });
window.chatCtxDelete = async function() {
    document.getElementById('chat-msg-ctx').style.display = 'none';
    if (!_chatCtxMsgId) return;
    const id = _chatCtxMsgId;
    const row = document.querySelector(`[data-msg-id="${id}"]`);
    if (row) row.style.opacity = '.35';
    let ok = false;
    try { const r = await fetch(API_BASE + '/api/chat/msgs/' + id, { method:'DELETE', headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'} }); ok = r.ok; } catch (e) {}
    if (!ok) { if (row) row.style.opacity = ''; if (window.showToast) showToast('Could not delete the message.'); return; }
    if (row) row.remove();
    chatLoadConvs();
};
document.addEventListener('click', function(e) {
    if (!e.target.closest('#chat-msg-ctx') && !e.target.closest('.chat-action-btn')) document.getElementById('chat-msg-ctx').style.display = 'none';
});

/* ── Send message ── */
window.chatDraftSave = function() {
    if (!_activeConvId) return;
    const ta = document.getElementById('chat-textarea');
    if (!ta) return;
    try { const v = ta.value; if (v.trim()) localStorage.setItem('chat_draft_' + _activeConvId, v); else localStorage.removeItem('chat_draft_' + _activeConvId); } catch(e) {}
};

window.chatSend = async function() {
    if (!_activeConvId) return;
    const ta = document.getElementById('chat-textarea');
    const text = ta.value.trim();
    const mentions = window._mentionCollect ? window._mentionCollect('chat-textarea') : [];
    const attachTags = window.getAttachmentTags ? window.getAttachmentTags('chat-textarea') : '';

    if (_chatEditingId) {
        if (!text) return;
        if (msgTooLong(text.length)) return;
        const id = _chatEditingId;
        chatCancelEdit();
        const r = await fetch(API_BASE + '/api/chat/msgs/' + id, { method:'PATCH', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'}, body: JSON.stringify({content: text}) });
        if (!r.ok) { if (window.showToast) showToast('Could not edit the message.'); return; }
        const row = document.querySelector(`[data-msg-id="${id}"]`);
        const t = row && row.querySelector('[data-raw]');
        if (t) {
            t.dataset.raw = text;
            t.innerHTML = renderMsgContent(text, true);
            const meta = t.nextElementSibling;
            if (meta && !meta.querySelector('.chat-edited')) meta.insertAdjacentHTML('afterbegin', '<span class="chat-edited" style="font-size:11px;color:rgba(0,0,0,.4);margin-right:4px;font-style:italic;">edited</span>');
        }
        return;
    }

    if (window.uploadGuard && uploadGuard('chat-textarea')) return;     // a file is still going up: it would be left out
    if (!text && !attachTags) return;
    if (msgTooLong((attachTags ? attachTags.length + 1 : 0) + text.length)) return;   // nothing cleared yet, so nothing is lost

    ta.value = '';
    try { localStorage.removeItem('chat_draft_' + _activeConvId); } catch(e) {}
    ta.style.height = 'auto';
    if (window.clearAttachments) window.clearAttachments('chat-textarea', 'chat-attach-preview');
    chatSendSound();

    const replyToId = _chatReplyToId, replyPreview = _chatReplyPreview;
    chatCancelReply();
    // Attachment(s) first, caption below — matches how every other chat app shows a captioned photo.
    const fullText = attachTags ? attachTags + (text ? '\n' + text : '') : text;

    // Optimistic render
    const now = new Date();
    const timeStr = now.toLocaleTimeString('en-US',{hour:'numeric',minute:'2-digit',hour12:true,timeZone:APP_TZ}).toLowerCase();
    const el = document.getElementById('chat-msg-area');
    const _cInner = document.getElementById('chat-msg-inner') || el;
    _cInner.insertAdjacentHTML('beforeend', chatBubble({isMine:true, name:'Me', avatar:'', text: fullText, time:timeStr, showName:false, parentPreview: replyPreview, parentId: replyToId}));
    const _cEcho = _cInner.lastElementChild;
    if (_cEcho) { _cEcho.dataset.local = '1'; _cEcho.dataset.echoText = fullText; markSending(_cEcho); }   // lets the poll recognise it instead of adding it twice
    el.scrollTop = el.scrollHeight;

    try {
        const r = await fetch(API_BASE + '/api/chat/convs/' + _activeConvId + '/send', {
            method: 'POST',
            headers: {'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
            body: JSON.stringify({content: fullText, mentions, parent_id: replyToId}),
        });
        const d = await r.json();
        if (!r.ok || !d.message?.id) { msgSendFailed(_cEcho, ta, text, d); return; }
        // Advance _lastMsgId so the next poll skips this just-sent message
        if (d.message?.id) {
            _lastMsgId = Math.max(_lastMsgId, d.message.id);
            if (_cEcho && _cEcho.dataset.local === '1') {
                // Rebuild from scratch now that the real id/createdTs exist — the optimistic
                // version was built with no msgId, so chatBubble() left out the react/more
                // (and therefore delete) button entirely; patching data-* attributes in place
                // never added it back. This also fixes the tick for free.
                const rebuilt = document.createElement('div');
                rebuilt.innerHTML = chatBubble({isMine:true, name:'Me', avatar:'', text:fullText, time:timeStr, showName:false, parentPreview:replyPreview, parentId:replyToId, msgId:d.message.id, createdTs:d.message.createdTs});
                if (rebuilt.firstElementChild) _cEcho.replaceWith(rebuilt.firstElementChild);
            }
        }
        chatLoadConvs(); // refresh conv list for last message
    } catch(e) { msgSendFailed(_cEcho, ta, text, null); }
};

/* Drag-drop + paste file upload for the popup chat input */
(function() {
    function wire() {
        const zone = document.getElementById('chat-input-area');
        const ta   = document.getElementById('chat-textarea');
        if (!zone || zone._dropWired) return;
        zone._dropWired = true;
        zone.addEventListener('dragover', function(e) {
            if (e.dataTransfer && Array.from(e.dataTransfer.types).includes('Files')) {
                e.preventDefault(); e.dataTransfer.dropEffect = 'copy';
                zone.style.background = '#eef7ff';
            }
        });
        zone.addEventListener('dragleave', function(e) {
            if (!e.relatedTarget || !zone.contains(e.relatedTarget)) zone.style.background = '';
        });
        zone.addEventListener('drop', async function(e) {
            if (!e.dataTransfer || !e.dataTransfer.files.length) return;
            e.preventDefault(); zone.style.background = '';
            if (!_activeConvId) { showToast('Open a chat first to attach files.'); return; }
            for (const f of Array.from(e.dataTransfer.files)) {
                await window.uploadFileDirect(f, 'chat-textarea', 'chat-attach-preview');
            }
        });
        if (ta) ta.addEventListener('paste', function(e) {
            const items = Array.from((e.clipboardData || {}).items || []);
            const files = items.filter(i => i.kind === 'file').map(i => i.getAsFile()).filter(Boolean);
            if (files.length) {
                e.preventDefault();
                files.forEach(f => window.uploadFileDirect(f, 'chat-textarea', 'chat-attach-preview'));
            }
        });
    }
    document.addEventListener('DOMContentLoaded', wire);
    window._chatWireDrop = wire;
})();



/* Photo mosaic like Bitrix: rows of 2, then 3, then 2, then 3 … (used in messages, the paste popup and the "uploading" bubble) */
/* an optimistic bubble shows a clock + "Sending…" in place of the tick until the server has the message */
window.markSending = function (echo) {
    if (!echo) return;
    const tk = echo.querySelector('.chat-tick, .cp-tick');
    if (tk) tk.outerHTML = '<span class="msg-sending" style="font-size:11px;color:rgba(0,0,0,.45);white-space:nowrap;"><i class="far fa-clock" style="margin-right:3px;"></i>Sending…</span>';
};
window.imgMosaic = function (items, o) {
    o = o || {};
    const rows = []; let i = 0, t = 0;
    while (i < items.length) { let take = (t % 2 === 0) ? 2 : 3; if (take > items.length - i) take = items.length - i; rows.push(items.slice(i, i + take)); i += take; t++; }
    return '<div style="width:' + (o.w || 460) + 'px;max-width:100%;display:flex;flex-direction:column;gap:2px;border-radius:8px;overflow:hidden;">' +
        rows.map(function (r) {
            const h = r.length === 3 ? (o.h3 || 116) : (r.length === 2 ? (o.h2 || 172) : (o.h1 || 230));
            return '<div style="display:flex;gap:2px;">' + r.map(function (it) {
                return '<div style="position:relative;flex:1 1 0;min-width:0;height:' + h + 'px;overflow:hidden;background:#1c2a2a;">' + it + '</div>';
            }).join('') + '</div>';
        }).join('') + '</div>';
};
window.msgImgMosaic = function (urls, galKey) {
    const e = s => String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    return imgMosaic(urls.map(function (u, idx) {
        const fn = galKey !== null && galKey !== undefined ? 'imgLightbox(' + galKey + ',' + idx + ')' : 'imgLightbox(' + e(JSON.stringify(u)) + ',0)';
        return '<img src="' + e(u) + '" loading="lazy" onclick="' + fn + '" style="width:100%;height:100%;object-fit:cover;display:block;cursor:zoom-in;">';
    }));
};

/* ── Paste / attach popup (Bitrix style): preview, "Add more", compress option, caption, send ───────────── */
(function() {
    const TARGETS = {
        'chat-textarea':   { echo: true, preview: 'chat-attach-preview', area: () => { const a = document.getElementById('chat-msg-area'); return a && (a.firstElementChild || a); }, send: () => window.chatSend && chatSend() },
        'cp-textarea':     { echo: true, preview: 'cp-attach-preview',   area: () => document.getElementById('cp-msg-inner') || document.getElementById('cp-msg-area'), send: () => window.cpSend && cpSend() },
        'tp-comment-text': { preview: 'tp-attach-preview',   area: () => document.getElementById('tp-messages'), send: () => window.tpSubmitCurrentComment && tpSubmitCurrentComment() },
    };
    const esc = s => String(s == null ? '' : s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    const isImg = f => (f.type || '').startsWith('image/');
    const MIME_EXT = {'image/png':'png','image/jpeg':'jpg','image/jpg':'jpg','image/gif':'gif','image/webp':'webp','image/bmp':'bmp'};


    // Bitrix-style queue: the photos upload ONE BY ONE, each becoming its own message as soon as
    // it's done (not all bundled into one). Used by the caption modal's own Send button.
    async function sendFilesQueue(files2, textareaId, caption) {
        const tgt = TARGETS[textareaId]; if (!tgt) return;
        const ta = document.getElementById(textareaId); if (!ta) return;
        let pending = null;
        try {
            const area = tgt.area && tgt.area();
            const q = files2.map(f => ({ f, st: 'wait', pct: 0, url: isImg(f) ? URL.createObjectURL(f) : null }));
            // while a file is being uploaded (and, where the chat draws no bubble of its own, while it is being sent) it shows here, whatever its type
            const shownQ = () => q.filter(it => it.st === 'wait' || it.st === 'up' || (it.st === 'sending' && !tgt.echo));
            const fmt = n => n >= 1048576 ? (n / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(n / 1024)) + ' KB';
            const veil = it => {
                const label = it.st === 'sending' ? '<span><i class="fas fa-spinner fa-spin" style="margin-right:4px;"></i>Sending…</span>'
                    : it.st === 'up' ? '<span data-lbl="' + q.indexOf(it) + '"><i class="fas fa-spinner fa-spin" style="margin-right:4px;"></i>Uploading… ' + it.pct + '%</span>'
                    : '<span>Waiting…</span>';
                const bar = it.st === 'up' || it.st === 'sending'
                    ? '<div style="width:70%;max-width:160px;height:5px;border-radius:3px;background:rgba(255,255,255,.35);overflow:hidden;"><div data-bar="' + q.indexOf(it) + '" style="height:100%;width:' + (it.st === 'sending' ? 100 : it.pct) + '%;background:#38bdf8;transition:width .15s linear;"></div></div>' : '';
                const x = it.st === 'sending' ? '' :
                    '<span data-cancel="' + q.indexOf(it) + '" title="Don\'t send this one" style="width:38px;height:38px;border-radius:50%;background:rgba(0,0,0,.5);display:flex;align-items:center;justify-content:center;font-size:20px;cursor:pointer;pointer-events:auto;">&times;</span>';
                return '<div style="position:absolute;inset:0;background:rgba(0,0,0,.34);display:flex;flex-direction:column;align-items:center;justify-content:center;color:#fff;font-size:12px;gap:5px;">' + x + label + bar + '</div>';
            };
            const tileBody = (it, h) => it.url
                ? '<img src="' + it.url + '" style="width:100%;' + (h ? 'height:100%;object-fit:cover;' : '') + 'display:block;">'
                : '<div style="width:100%;height:' + (h ? '100%' : '130px') + ';min-height:90px;background:#475569;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;color:#fff;padding:8px;box-sizing:border-box;">'
                    + '<i class="fas ' + (/^video\//.test(it.f.type || '') ? 'fa-video' : 'fa-file') + '" style="font-size:26px;opacity:.9;"></i>'
                    + '<span style="font-size:11px;max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;opacity:.9;">' + esc(it.f.name || '') + ' · ' + fmt(it.f.size || 0) + '</span></div>';
            const paint = () => {
                if (!pending) return;
                const list = shownQ();
                if (!list.length) { pending.style.display = 'none'; return; }
                pending.style.display = 'flex';
                pending.firstElementChild.innerHTML = list.length === 1
                    ? '<div style="position:relative;width:280px;max-width:100%;border-radius:8px;overflow:hidden;">' + tileBody(list[0], false) + veil(list[0]) + '</div>'
                    : imgMosaic(list.map(it => tileBody(it, true) + veil(it)));
                pending.querySelectorAll('[data-cancel]').forEach(x => x.onclick = () => { const it = q[+x.dataset.cancel]; if (it && it.st === 'wait') { it.st = 'cancel'; paint(); } else if (it && it.st === 'up' && it.abort) it.abort(); });
            };
            const prog = it => (l, t) => {
                it.pct = t ? Math.min(100, Math.round(l / t * 100)) : 0;
                if (!pending) return;
                const i = q.indexOf(it), b = pending.querySelector('[data-bar="' + i + '"]'), lb = pending.querySelector('[data-lbl="' + i + '"]');
                if (b) b.style.width = it.pct + '%';
                if (lb) lb.lastChild.textContent = 'Uploading… ' + it.pct + '%';
            };
            if (area && shownQ().length) {
                pending = document.createElement('div');
                pending.setAttribute('data-pending-upload', '1');
                pending.style.cssText = 'display:flex;justify-content:flex-end;margin:4px 0;';
                pending.innerHTML = '<div style="background:#e3f9c9;border-radius:14px 4px 14px 14px;padding:6px;"></div>';
                area.appendChild(pending); paint();
                if (area.parentElement) area.parentElement.scrollTop = area.parentElement.scrollHeight + 9999;
                if (area.scrollHeight > area.clientHeight) area.scrollTop = area.scrollHeight + 9999;
            }
            // one message per file, in order: upload → send → next (the first one carries the caption)
            let sent = 0;
            const keep = ta.value;
            for (const it of q) {
                if (it.st === 'cancel') continue;
                it.st = 'up'; paint();
                // no chip in the attach row for this one: the bubble above carries the progress
                const ok = await window.uploadFileDirect(it.f, textareaId, null, prog(it), x => { it.abort = () => x.abort(); });
                if (!ok) { it.st = 'cancel'; paint(); continue; }       // failed or cancelled: nothing to send for it
                it.st = 'sending'; paint();      // chats draw their own bubble now (so this one goes); a task comment keeps it until the server has it
                ta.value = sent === 0 ? (caption || keep) : '';
                const r = tgt.send();
                if (r && typeof r.then === 'function') await r; else await new Promise(res => setTimeout(res, 350));
                it.st = 'sent'; sent++;
                if (pending) { area.appendChild(pending); paint(); }   // the still-waiting files stay below what was already sent
                if (area && area.parentElement) area.parentElement.scrollTop = area.parentElement.scrollHeight + 9999;
            }
            if (pending) { pending.remove(); pending = null; }
            if (!sent && caption) { ta.value = caption; tgt.send(); }   // everything was cancelled but there is a caption
        } catch (e) { if (pending) pending.remove(); if (window.showToast) showToast('Upload failed.'); }
    }

    window.openPasteModal = function(files, textareaId) {
        const tgt = TARGETS[textareaId]; if (!tgt || !files.length) return;
        const ta = document.getElementById(textareaId); if (!ta) return;
        const old = document.getElementById('paste-modal'); if (old) old.remove();
        let list = files.map(f => (!(f.name || '').includes('.') && MIME_EXT[f.type])
            ? new File([f], 'pasted-' + Date.now() + '.' + MIME_EXT[f.type], { type: f.type }) : f);

        const ov = document.createElement('div');
        ov.id = 'paste-modal';
        ov.style.cssText = 'position:fixed;inset:0;z-index:100000;background:rgba(15,23,42,.35);display:flex;align-items:center;justify-content:center;';
        ov.innerHTML = `<div style="width:400px;max-width:92vw;background:#fff;border-radius:14px;box-shadow:0 12px 40px rgba(0,0,0,.28);padding:22px 24px 20px;max-height:92vh;overflow-y:auto;font-family:inherit;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;"><span id="pm-title" style="font-size:18px;font-weight:600;color:#333;"></span>
                <button type="button" id="pm-x" style="background:none;border:none;color:#9aa5ad;font-size:20px;cursor:pointer;line-height:1;">&times;</button></div>
            <div id="pm-list" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;"></div>
            <button type="button" id="pm-more" style="display:inline-flex;align-items:center;gap:6px;border:1px solid #dfe3e6;background:#fff;border-radius:16px;padding:6px 14px;color:#6b7680;font-size:13px;cursor:pointer;"><i class="fas fa-paperclip" style="font-size:11px;"></i>Add more</button>
            <input type="file" id="pm-file" multiple style="display:none">
            <div style="position:relative;margin-top:16px;"><textarea id="pm-text" rows="3" placeholder="Add text" style="width:100%;box-sizing:border-box;border:1.5px solid #cfd6da;border-radius:10px;padding:12px 14px 40px;font-size:14.5px;outline:none;resize:none;font-family:inherit;"></textarea>
                <button type="button" id="pm-send" title="Send" style="position:absolute;right:10px;bottom:10px;width:36px;height:36px;border-radius:50%;background:#0075fd;border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;"><i class="fas fa-paper-plane" style="font-size:14px;margin-left:-1px;"></i></button></div>
        </div>`;
        document.body.appendChild(ov);
        const $ = id => ov.querySelector('#' + id);
        const close = () => { ov.remove(); window._pasteModalAdd = null; document.removeEventListener('keydown', onKey, true); };
        const onKey = e => { if (e.key === 'Escape') { e.stopPropagation(); close(); } };
        document.addEventListener('keydown', onKey, true);

        function render() {
            $('pm-title').textContent = 'Selected: ' + list.length;
            const rm = i => `<button type="button" data-rm="${i}" title="Remove" style="position:absolute;top:6px;right:6px;width:22px;height:22px;border-radius:50%;background:rgba(0,0,0,.55);border:none;color:#fff;cursor:pointer;font-size:13px;line-height:1;z-index:2;">&times;</button>`;
            const imgIdx = [], fileIdx = [];
            list.forEach((f, i) => (isImg(f) ? imgIdx : fileIdx).push(i));
            let html = '';
            if (imgIdx.length === 1) {
                html += `<div style="position:relative;width:100%;">${rm(imgIdx[0])}<img src="${URL.createObjectURL(list[imgIdx[0]])}" style="width:100%;max-height:270px;object-fit:cover;border-radius:6px;display:block;"></div>`;
            } else if (imgIdx.length > 1) {
                html += imgMosaic(imgIdx.map(i => `<img src="${URL.createObjectURL(list[i])}" style="width:100%;height:100%;object-fit:cover;display:block;">${rm(i)}`), { w: 352, h1: 200, h2: 132, h3: 88 });
            }
            fileIdx.forEach(i => {
                html += `<div style="position:relative;width:100%;display:flex;align-items:center;gap:10px;border:1px solid #e3e6e9;border-radius:8px;padding:10px 40px 10px 12px;margin-top:6px;"><i class="fas fa-file" style="color:#6b7680;font-size:20px;"></i><span style="font-size:14px;color:#333;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${esc(list[i].name)}</span>${rm(i)}</div>`;
            });
            const box = $('pm-list');
            box.style.cssText = 'max-height:505px;overflow-y:auto;margin-bottom:14px;';
            box.innerHTML = html;
            box.querySelectorAll('[data-rm]').forEach(b => b.onclick = () => { list.splice(+b.dataset.rm, 1); list.length ? render() : close(); });
        }
        render();
        window._pasteModalAdd = more => { list = list.concat(more.map(f => (!(f.name || '').includes('.') && MIME_EXT[f.type]) ? new File([f], 'pasted-' + Date.now() + '-' + Math.random().toString(36).slice(2,5) + '.' + MIME_EXT[f.type], { type: f.type }) : f)); render(); };
        $('pm-x').onclick = close;
        ov.addEventListener('mousedown', e => { if (e.target === ov) close(); });
        $('pm-more').onclick = () => $('pm-file').click();
        $('pm-file').onchange = e => { list = list.concat(Array.from(e.target.files || [])); render(); };
        $('pm-text').addEventListener('keydown', e => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); $('pm-send').click(); } });
        setTimeout(() => $('pm-text').focus(), 30);

        $('pm-send').onclick = async function() {
            const btn = this; btn.disabled = true; btn.style.opacity = '.55';
            const caption = $('pm-text').value.trim();
            const files2 = list.slice();
            close();
            await sendFilesQueue(files2, textareaId, caption);
        };
    };

    // Drag & drop: dropping files anywhere on a chat / task-chat opens the same popup (Bitrix style)
    const shown = id => { const el = document.getElementById(id); return !!el && getComputedStyle(el).display !== 'none' && el.getBoundingClientRect().height > 0; };
    const DROP_ZONES = [
        { sel: '#cp-right',   ta: 'cp-textarea',     what: 'message', ok: () => shown('cp-input-area') },
        { sel: '#chat-right', ta: 'chat-textarea',   what: 'message', ok: () => shown('chat-input-area') },
        { sel: '#tp-right',   ta: 'tp-comment-text', what: 'comment', ok: () => !!document.getElementById('tp-comment-text') },
    ];
    const zoneOf = t => { for (const z of DROP_ZONES) { const el = t && t.closest && t.closest(z.sel); if (el && z.ok() && document.getElementById(z.ta)) return { z, el }; } return null; };
    const hasFiles = e => e.dataTransfer && Array.from(e.dataTransfer.types || []).includes('Files');

    // one overlay, same look as the task-comments one, laid over whichever chat is being dropped on
    let ov = null, lit = null;
    function overlay() {
        if (ov) return ov;
        ov = document.createElement('div');
        ov.style.cssText = 'display:none;position:fixed;z-index:3500;background:rgba(248,250,252,.82);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border:3px dashed #0ea5e9;pointer-events:none;flex-direction:column;align-items:center;justify-content:center;gap:20px;';
        ov.innerHTML = '<div style="width:90px;height:90px;border-radius:50%;background:rgba(14,165,233,.15);border:2px solid rgba(14,165,233,.4);display:flex;align-items:center;justify-content:center;"><i class="fas fa-cloud-upload-alt" style="font-size:36px;color:#0ea5e9;"></i></div>'
                    + '<div style="text-align:center;"><p style="font-size:20px;font-weight:800;color:#0f172a;margin:0 0 8px;letter-spacing:.3px;">Drop files to attach</p><p id="drop-ov-sub" style="font-size:13px;color:#475569;margin:0;"></p></div>';
        document.body.appendChild(ov);
        return ov;
    }
    function light(hit) {
        if (lit === hit.el) return;
        lit = hit.el;
        const r = hit.el.getBoundingClientRect(), o = overlay();
        o.style.left = r.left + 'px'; o.style.top = r.top + 'px'; o.style.width = r.width + 'px'; o.style.height = r.height + 'px';
        o.querySelector('#drop-ov-sub').textContent = 'Files will be added to your ' + hit.z.what;
        o.style.display = 'flex';
    }
    const unlight = () => { lit = null; if (ov) ov.style.display = 'none'; };
    function hideOwnOverlays() { ['cp-drop-overlay', 'tp-drop-overlay'].forEach(id => { const o = document.getElementById(id); if (o) o.style.display = 'none'; }); }

    document.addEventListener('dragenter', function (e) {
        if (!hasFiles(e)) return;
        const hit = zoneOf(e.target);
        if (!hit) return;
        e.stopPropagation();          // keep each page's own (older, different-looking) overlay from showing
        hideOwnOverlays(); light(hit);
    }, true);
    document.addEventListener('dragover', function (e) {
        if (!hasFiles(e)) return;
        const hit = zoneOf(e.target);
        if (!hit) { unlight(); return; }
        e.preventDefault(); e.dataTransfer.dropEffect = 'copy';
        hideOwnOverlays(); light(hit);
    }, true);
    document.addEventListener('dragleave', function (e) { if (!e.relatedTarget || !zoneOf(e.relatedTarget)) unlight(); }, true);
    document.addEventListener('dragend', unlight, true);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') unlight(); }, true);
    document.addEventListener('drop', function (e) {
        unlight(); hideOwnOverlays();
        if (!e.dataTransfer || !e.dataTransfer.files || !e.dataTransfer.files.length) return;
        if (window._pasteModalAdd && e.target.closest && e.target.closest('#paste-modal')) { e.preventDefault(); e.stopPropagation(); window._pasteModalAdd(Array.from(e.dataTransfer.files)); return; }
        const hit = zoneOf(e.target);
        if (!hit) return;
        e.preventDefault(); e.stopPropagation();
        const files = Array.from(e.dataTransfer.files);
        if (window._pasteModalAdd) window._pasteModalAdd(files); else openPasteModal(files, hit.z.ta);
    }, true);

    // any pasted file (screenshot, image, document) in a chat / comment box opens the popup;
    // pasting again while it is open adds to the selection
    function pastedFiles(e) {
        const cd = e.clipboardData || {}, out = [], seen = new Set();
        const add = f => { if (!f) return; const k = f.name + '|' + f.size + '|' + f.type; if (!seen.has(k)) { seen.add(k); out.push(f); } };
        Array.from(cd.files || []).forEach(add);                                   // every file of a multi-file copy
        Array.from(cd.items || []).filter(i => i.kind === 'file').forEach(i => add(i.getAsFile()));
        return out;
    }
    document.addEventListener('paste', function(e) {
        const files = pastedFiles(e);
        if (!files.length) return;
        if (window._pasteModalAdd) { e.preventDefault(); e.stopPropagation(); window._pasteModalAdd(files); return; }
        const t = e.target;
        if (!t || !TARGETS[t.id]) return;
        e.preventDefault(); e.stopPropagation();
        openPasteModal(files, t.id);
    }, true);
})();

/* ── @mention autocomplete (chat + comments) ───────────────────────────────── */
(function() {
    let _users = null, _box = null, _items = [], _active = -1, _ta = null, _tok = null;
    window._mentionIds = {}; // textareaId -> { name: id } picked in this box

    function loadUsers() {
        if (_users) return Promise.resolve(_users);
        return fetch(API_BASE + '/api/employees-list', { headers: { 'Accept': 'application/json' } })
            .then(r => r.json()).then(u => (_users = Array.isArray(u) ? u : [])).catch(() => (_users = []));
    }
    function box() {
        if (_box) return _box;
        _box = document.createElement('div');
        _box.id = 'mention-dropdown';
        _box.style.cssText = 'position:fixed;z-index:100000;min-width:190px;max-width:280px;max-height:210px;overflow-y:auto;background:#fff;border:1px solid #e2e8f0;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,.2);display:none;padding:4px;';
        document.body.appendChild(_box);
        return _box;
    }
    function hide() { if (_box) _box.style.display = 'none'; _items = []; _active = -1; _tok = null; }
    function tokenAt(ta) {
        const pos = ta.selectionStart;
        const m = ta.value.slice(0, pos).match(/(^|\s)@([\p{L}0-9_]*)$/u);
        if (!m) return null;
        return { query: m[2], start: pos - m[2].length - 1, end: pos };
    }
    function render(ta, list) {
        const b = box();
        b.innerHTML = list.map((u, i) =>
            `<div class="mention-opt" data-i="${i}" style="display:flex;align-items:center;gap:8px;padding:7px 9px;border-radius:7px;cursor:pointer;${i === _active ? 'background:#e0f7fa;' : ''}">
                <img src="${escH(u.avatar || '')}" style="width:24px;height:24px;border-radius:50%;object-fit:cover;flex-shrink:0;background:#e2e8f0;">
                <span style="font-size:13px;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${escH(u.name)}</span>
            </div>`).join('');
        _items = list;
        b.querySelectorAll('.mention-opt').forEach(el => {
            el.addEventListener('mousedown', e => { e.preventDefault(); pick(+el.dataset.i); });
            el.addEventListener('mouseenter', () => { _active = +el.dataset.i; highlight(); });
        });
        const r = ta.getBoundingClientRect();
        b.style.left = Math.min(r.left, window.innerWidth - 290) + 'px';
        b.style.bottom = (window.innerHeight - r.top + 6) + 'px';
        b.style.top = 'auto';
        b.style.display = 'block';
    }
    function highlight() {
        if (!_box) return;
        _box.querySelectorAll('.mention-opt').forEach((el, i) => el.style.background = i === _active ? '#e0f7fa' : '');
    }
    function pick(i) {
        const u = _items[i]; if (!u || !_ta || !_tok) return;
        const before = _ta.value.slice(0, _tok.start);
        const after  = _ta.value.slice(_tok.end);
        _ta.value = before + '@' + u.name + ' ' + after;
        const caret = (before + '@' + u.name + ' ').length;
        _ta.setSelectionRange(caret, caret);
        (_mentionIds[_ta.id] = _mentionIds[_ta.id] || {})[u.name] = u.id;
        hide(); _ta.focus();
        _ta.dispatchEvent(new Event('input', { bubbles: true }));
    }
    async function onInput(e) {
        const ta = e.target; _ta = ta;
        const tok = tokenAt(ta);
        if (!tok) { hide(); return; }
        _tok = tok;
        const users = await loadUsers();
        const q = tok.query.toLowerCase();
        const list = users.filter(u => (u.name || '').toLowerCase().includes(q)).slice(0, 8);
        if (!list.length) { hide(); return; }
        _active = 0; render(ta, list);
    }
    function onKey(e) {
        if (!_box || _box.style.display === 'none') return;
        if (e.key === 'ArrowDown') { e.preventDefault(); _active = (_active + 1) % _items.length; highlight(); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); _active = (_active - 1 + _items.length) % _items.length; highlight(); }
        else if (e.key === 'Enter') { if (_active >= 0) { e.preventDefault(); e.stopPropagation(); pick(_active); } }
        else if (e.key === 'Escape') { hide(); }
    }
    // Collect picked mention IDs still present in the text, then clear (called on send)
    window._mentionCollect = function(taId) {
        const map = _mentionIds[taId] || {};
        const ta = document.getElementById(taId);
        const text = ta ? ta.value : '';
        const ids = Object.entries(map).filter(([name]) => text.includes('@' + name)).map(([, id]) => id);
        _mentionIds[taId] = {};
        return [...new Set(ids)];
    };
    window.mentionAttach = function(taId) {
        const ta = document.getElementById(taId);
        if (!ta || ta._mentionWired) return;
        ta._mentionWired = true;
        ta.addEventListener('input', onInput);
        ta.addEventListener('keydown', onKey, true);
        ta.addEventListener('blur', () => setTimeout(hide, 150));
    };
    document.addEventListener('DOMContentLoaded', function() {
        window.mentionAttach('chat-textarea');
        window.mentionAttach('tp-comment-text');
    });
})();

/* ── New Direct ── */
window.chatNewDirect = async function() {
    document.getElementById('chat-new-direct-modal').classList.add('chat-open');
    document.getElementById('chat-emp-search').value = '';
    if (!_allEmps.length) {
        const r = await fetch(API_BASE + '/api/employees-list');
        _allEmps = await r.json();
    }
    chatFilterEmps('');
};
window.chatCloseNewDirect = function() {
    document.getElementById('chat-new-direct-modal').classList.remove('chat-open');
};
window.chatFilterEmps = function(q) {
    const list = q ? _allEmps.filter(e => e.name.toLowerCase().includes(q.toLowerCase())) : _allEmps;
    const el = document.getElementById('chat-emp-list');
    el.innerHTML = list.map(e => `
        <div onclick="chatStartDirect(${e.id})"
             style="display:flex;align-items:center;gap:10px;padding:10px 18px;cursor:pointer;transition:background .12s;"
             onmouseover="this.style.background='rgba(255,255,255,.06)'" onmouseout="this.style.background='none'">
            <img src="${e.avatar}" style="width:34px;height:34px;border-radius:50%;object-fit:cover;flex-shrink:0;">
            <span style="color:#fff;font-size:13px;font-weight:500;">${escH(e.name)}</span>
        </div>`).join('');
};
window.chatStartDirect = async function(userId) {
    const r = await fetch(API_BASE + '/api/chat/direct', {method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},body:JSON.stringify({user_id:userId})});
    const d = await r.json();
    chatCloseNewDirect();
    await chatLoadConvs();
    if (d.conv_id) chatSelectConv(d.conv_id);
};

/* search box above a people list: hides the rows whose name does not contain what was typed */
window.grpFilter = function (input, boxId) {
    const q = (input.value || '').trim().toLowerCase();
    document.querySelectorAll('#' + boxId + ' > label').forEach(l => { l.style.display = !q || l.textContent.toLowerCase().includes(q) ? 'flex' : 'none'; });
};
/* ── New Group ── */
window.chatNewGroup = async function() {
    document.getElementById('chat-new-group-modal').classList.add('chat-open');
    document.getElementById('chat-group-name').value = '';
    if (!_allEmps.length) {
        const r = await fetch(API_BASE + '/api/employees-list');
        _allEmps = await r.json();
    }
    const el = document.getElementById('chat-group-members');
    el.innerHTML = _allEmps.map(e => `
        <label style="display:flex;align-items:center;gap:10px;padding:8px 4px;cursor:pointer;">
            <input type="checkbox" value="${e.id}" style="width:16px;height:16px;accent-color:#00D4E8;flex-shrink:0;">
            <img src="${e.avatar}" style="width:30px;height:30px;border-radius:50%;object-fit:cover;">
            <span style="color:rgba(255,255,255,.85);font-size:13px;">${escH(e.name)}</span>
        </label>`).join('');
};
window.chatCloseNewGroup = function() {
    document.getElementById('chat-new-group-modal').classList.remove('chat-open');
};
window.chatCreateGroup = async function() {
    const name = document.getElementById('chat-group-name').value.trim();
    if (!name) { showToast('Enter a group name'); return; }
    const members = [...document.querySelectorAll('#chat-group-members input:checked')].map(i => +i.value);
    if (!members.length) { showToast('Select at least one member'); return; }
    const r = await fetch(API_BASE + '/api/chat/group',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},body:JSON.stringify({name,members})});
    const d = await r.json();
    chatCloseNewGroup();
    await chatLoadConvs();
    if (d.conv_id) chatSelectConv(d.conv_id);
};


/* ── Older messages: load 50 more when the user scrolls to the top ── */
async function chatLoadOlder() {
    if (_chatLoadingOlder || !_chatHasMore || !_chatFirstTs || !_activeConvId) return;
    _chatLoadingOlder = true;
    const el = document.getElementById('chat-msg-area');
    const inner = document.getElementById('chat-msg-inner');
    if (!el || !inner) { _chatLoadingOlder = false; return; }
    const loader = document.createElement('div');
    loader.style.cssText = 'text-align:center;padding:10px;color:rgba(255,255,255,.7);font-size:12.5px;';
    loader.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:6px;"></i>Loading older messages…';
    inner.prepend(loader);
    const convId = _activeConvId;
    try {
        const r = await fetch(API_BASE + '/api/chat/convs/' + convId + '/msgs?before_ts=' + _chatFirstTs + '&before_id=' + _chatFirstId);
        const d = await r.json();
        if (convId !== _activeConvId) { loader.remove(); _chatLoadingOlder = false; return; }
        const msgs = d.messages || [];
        _chatHasMore = !!d.hasMore;
        loader.remove();
        if (msgs.length) {
            _chatFirstTs = Math.min(...msgs.map(m => m.createdTs));
            _chatFirstId = Math.min(...msgs.filter(m => m.createdTs === _chatFirstTs).map(m => m.id));
            const prevHeight = el.scrollHeight, prevTop = el.scrollTop;
            let html = '', prevDate = null, prevAuthorId = null;
            msgs.forEach(m => {
                if (m.date !== prevDate) {
                    html += `<div style="display:flex;align-items:center;justify-content:center;margin:12px 0 8px;"><span style="background:#538b7f;color:#fff;font-size:13px;font-weight:600;padding:3px 16px;border-radius:14px;white-space:nowrap;">${chatDayLabel(m.date).toLowerCase()}</span></div>`;
                    prevDate = m.date; prevAuthorId = null;
                }
                const showName = _chatConvType !== 'direct' && !m.isMine && prevAuthorId !== m.author.id;
                html += chatBubble({isMine: m.isMine, name: m.author.name, avatar: m.author.avatar, text: m.text, time: m.time, showName, msgId: m.id, createdTs: m.createdTs||0, reactions: m.reactions, myReactions: m.myReactions, parentId: m.parentId, parentPreview: m.parentPreview});
                prevAuthorId = m.author.id;
            });
            const tmp = document.createElement('div'); tmp.innerHTML = html;
            const first = inner.firstChild;
            while (tmp.firstChild) inner.insertBefore(tmp.firstChild, first);
            el.scrollTop = prevTop + (el.scrollHeight - prevHeight);   // keep the reader where they were
        }
    } catch (e) { loader.remove(); }
    _chatLoadingOlder = false;
}
document.addEventListener('DOMContentLoaded', function () {
    const a = document.getElementById('chat-msg-area');
    if (a) a.addEventListener('scroll', function () { if (this.scrollTop < 80) chatLoadOlder(); });
    if (window.ChatAbout) window._popupAbout = ChatAbout.init({ rightId: 'chat-right', convId: () => _activeConvId });
    if (window.ChatSearch) window._popupSearch = ChatSearch.init({ rightId: 'chat-right', areaId: 'chat-msg-area', convId: () => _activeConvId, hasMore: () => _chatHasMore, loadOlder: () => chatLoadOlder() });
});

/* ── Polling ── */
async function chatPoll() {
    // Skip entirely while the tab is backgrounded — this was firing every 3s forever with no
    // pause, so a chat left open in an inactive tab (easy to do by accident) polled nonstop for
    // as long as the tab stayed open, which turned out to be the single biggest driver of the
    // account's monthly bandwidth. The interval keeps ticking; we just skip the network calls.
    if (document.hidden) return;
    // With the realtime socket up the server pushes changes, so this only runs as a slow backstop.
    if (window.Realtime && Realtime.skip('chatPoll', 20)) return;
    // Always update conversation list + unread counts (even when panel closed)
    chatLoadConvs();
    chatFetchNew();
}
// Pull whatever is new in the open conversation (also refreshes the read/seen ticks).
async function chatFetchNew() {
    // Message polling only when panel is open with an active conversation
    if (!_chatOpen || !_activeConvId) return;
    try {
        const url = API_BASE + '/api/chat/convs/' + _activeConvId + '/msgs'
                  + (_lastMsgId ? '?after=' + _lastMsgId : '');
        const r = await fetch(url);
        const d = await r.json();
        if ((d.otherLastReadTs && d.otherLastReadTs !== _chatOtherLastReadTs) || (d.otherLastSeenTs && d.otherLastSeenTs !== _chatOtherLastSeenTs)) {
            _chatOtherLastReadTs = d.otherLastReadTs || _chatOtherLastReadTs;
            _chatOtherLastSeenTs = d.otherLastSeenTs || _chatOtherLastSeenTs;
            chatUpdateSeen();
        }
        const msgs = d.messages || [];
        if (!msgs.length) return;
        if (_lastMsgId === 0) {
            chatRenderMsgs(msgs);
        } else {
            const fromOthers = msgs.filter(m => !m.isMine);
            if (fromOthers.length) chatPlaySound();
            chatAppendMsgs(msgs);
        }
        _lastMsgId = Math.max(...msgs.map(m => m.id));
    } catch(e) {}
}
// ── Realtime: react to server pushes (see the Realtime module near the top of this script) ──
let _rtConvTimer = null, _chatFullSig = {};
window.addEventListener('rt:chat', function (e) {
    const d = e.detail || {};
    // The list/unread refresh is also what drives the sound, popup and desktop alerts for a new
    // message in a conversation that isn't open, so route every push through it (debounced).
    clearTimeout(_rtConvTimer);
    _rtConvTimer = setTimeout(chatLoadConvs, 80);
    if (!_chatOpen || !_activeConvId || d.c !== _activeConvId) return;
    if (d.k === 'new' || d.k === 'read') chatFetchNew();
    else chatSilentRefresh();                       // edit / delete / reaction by someone else
});
window.addEventListener('rt:resync', function () {
    chatLoadConvs();
    if (_chatOpen && _activeConvId) chatFetchNew();
});
window.addEventListener('rt:notif', function () { if (typeof notifPoll === 'function') notifPoll(); });
// Re-fetch the latest page of the open conversation and redraw only if it really changed — and only
// when you're at the bottom, so it never yanks you out of older history you scrolled up to read.
async function chatSilentRefresh() {
    const id = _activeConvId;
    const el = document.getElementById('chat-msg-area');
    if (!id || !el || (el.scrollHeight - el.scrollTop) > (el.clientHeight + 140)) return;
    try {
        const r = await fetch(API_BASE + '/api/chat/convs/' + id + '/msgs');
        const d = await r.json();
        if (id !== _activeConvId) return;
        const msgs = d.messages || [];
        const sig = JSON.stringify(msgs);
        if (_chatFullSig[id] === sig) return;
        _chatFullSig[id] = sig;
        chatRenderMsgs(msgs);
        if (msgs.length) _lastMsgId = Math.max(_lastMsgId, ...msgs.map(m => m.id));
    } catch(e) {}
}
function chatAppendMsgs(msgs) {
    const el = document.getElementById('chat-msg-area');
    const inner = document.getElementById('chat-msg-inner');
    if (!inner) { chatRenderMsgs(msgs); return; }
    msgs.forEach(m => {
        // already on screen (sent from this tab)? then don't add it a second time
        if (inner.querySelector('[data-msg-id="' + m.id + '"]')) return;
        if (m.isMine) {
            const echo = [...inner.querySelectorAll('[data-local="1"]')].find(x => x.dataset.echoText === (m.text || ''));
            if (echo) {
                // Rebuild rather than patch a few data-* attrs in place — the optimistic echo was
                // built with no msgId, so chatBubble() left the react/more (delete) button out
                // entirely, and that never gets added back by editing attributes after the fact.
                const rebuilt = document.createElement('div');
                rebuilt.innerHTML = chatBubble({
                    isMine: true, name: m.author.name, avatar: m.author.avatar, text: m.text, time: m.time,
                    showName: false, msgId: m.id, createdTs: m.createdTs||0,
                    reactions: m.reactions, myReactions: m.myReactions, parentId: m.parentId, parentPreview: m.parentPreview,
                });
                if (rebuilt.firstElementChild) echo.replaceWith(rebuilt.firstElementChild);
                return;
            }
        }
        inner.insertAdjacentHTML('beforeend', chatBubble({
            isMine: m.isMine, name: m.author.name, avatar: m.author.avatar,
            text: m.text, time: m.time, showName: _chatConvType !== 'direct' && !m.isMine && _chatLastAuthor !== m.author.id, msgId: m.id, createdTs: m.createdTs||0,
            reactions: m.reactions, myReactions: m.myReactions, parentId: m.parentId, parentPreview: m.parentPreview,
        }));
        _chatLastAuthor = m.author.id;
    });
    el.scrollTop = el.scrollHeight + 9999;
}
function chatUpdateBadge(count) {
    const b = document.getElementById('chat-unread-badge');
    if (!b) return;
    if (count > 0) { b.textContent = count > 99 ? '99+' : count; b.style.display = 'flex'; }
    else b.style.display = 'none';
}

/* ── Right-panel online status polling ── */
(function() {
    async function pollOnlineStatus() {
        if (document.hidden) return; // same reasoning as the other pollers — skip while backgrounded
        try {
            const r = await fetch(API_BASE + '/api/online-status');
            if (!r.ok) return;
            const list = await r.json();
            const map = {};
            list.forEach(u => { map[u.id] = u.online; });
            document.querySelectorAll('.user-avatar-btn[data-uid]').forEach(function(btn) {
                const dot = btn.parentElement?.querySelector('.online-dot'); // sibling of the button, inside .user-avatar-wrap
                if (!dot) return;
                const uid = +btn.dataset.uid;
                if (uid in map) dot.style.background = map[uid] ? '#22c55e' : '#6b7280';
            });
        } catch(e) {}
    }
    setInterval(pollOnlineStatus, 30000);
    // Expose for background polling outside this IIFE
    window.chatPoll = chatPoll;
    window.chatLoadConvs = chatLoadConvs;
    window.chatSelectConv = chatSelectConv;
    window.chatBubble = chatBubble;
    // The voice-note recorder lives in another script and needs these two (they are private to this function):
    window.chatActiveConvId = () => _activeConvId;
    window.chatNoteSentId = (id) => { _lastMsgId = Math.max(_lastMsgId, id); };
})();

window.tpChatBubble = chatBubble;

/* ── Utility ── */
function escH(s) {
    return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function linkify(text) {
    const urlRe = /(https?:\/\/[^\s<>"'[\]]+)/g;
    return String(text||'').split(urlRe).map(function(chunk, i) {
        if (i % 2 === 1) {
            const safe = chunk.replace(/&/g,'&amp;').replace(/"/g,'&quot;');
            return '<a href="'+safe+'" target="_blank" rel="noopener noreferrer" style="color:#0ea5e9;text-decoration:underline;word-break:break-all;">'+safe+'</a>';
        }
        return chunk.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }).join('');
}

// Close on outside click
document.addEventListener('click', function(e) {
    if (!_chatOpen) return;
    const panel = document.getElementById('chat-panel');
    const dmModal = document.getElementById('chat-new-direct-modal');
    const grpModal = document.getElementById('chat-new-group-modal');
    const btn1 = document.getElementById('chat-topbar-btn');
    const btn2 = document.querySelector('button[onclick="chatToggle()"]');
    if (panel.contains(e.target) || dmModal.contains(e.target) || grpModal.contains(e.target)) return;
    if (btn1 && btn1.contains(e.target)) return;
    // chatClose();  // Uncomment if you want outside click to close
});
})();
</script>

{{-- ═══ EMOJI PICKER (shared) ═══ --}}
<div id="emoji-picker" style="display:none;position:fixed;z-index:99998;background:#1e2340;border:1px solid rgba(255,255,255,.12);border-radius:14px;padding:10px;box-shadow:0 12px 40px rgba(0,0,0,.55);width:288px;">
    <div style="display:flex;gap:4px;margin-bottom:8px;flex-wrap:wrap;">
        <button class="ep-cat active" data-cat="smileys" onclick="epShowCat('smileys',this)" style="background:rgba(255,255,255,.1);border:none;border-radius:7px;padding:4px 9px;color:#fff;font-size:11px;cursor:pointer;">😀 Smileys</button>
        <button class="ep-cat" data-cat="hands" onclick="epShowCat('hands',this)" style="background:none;border:none;border-radius:7px;padding:4px 9px;color:rgba(255,255,255,.5);font-size:11px;cursor:pointer;">👍 Hands</button>
        <button class="ep-cat" data-cat="symbols" onclick="epShowCat('symbols',this)" style="background:none;border:none;border-radius:7px;padding:4px 9px;color:rgba(255,255,255,.5);font-size:11px;cursor:pointer;">❤️ Symbols</button>
        <button class="ep-cat" data-cat="work" onclick="epShowCat('work',this)" style="background:none;border:none;border-radius:7px;padding:4px 9px;color:rgba(255,255,255,.5);font-size:11px;cursor:pointer;">💼 Work</button>
        <button class="ep-cat" data-cat="party" onclick="epShowCat('party',this)" style="background:none;border:none;border-radius:7px;padding:4px 9px;color:rgba(255,255,255,.5);font-size:11px;cursor:pointer;">🎉 Fun</button>
    </div>
    <div id="ep-grid" style="display:grid;grid-template-columns:repeat(8,1fr);gap:2px;"></div>
</div>

<style>
.ep-btn { background:none;border:none;cursor:pointer;font-size:19px;padding:4px;border-radius:6px;transition:background .1s;line-height:1; }
.ep-btn:hover { background:rgba(255,255,255,.12); }
.ep-cat.active { background:rgba(0,212,232,.2) !important; color:#00D4E8 !important; }
</style>

<script>
(function(){
const EP_CATS = {
    smileys: ['😀','😁','😂','🤣','😃','😄','😅','😆','😇','😉','😊','🙂','🙃','😋','😌','😍','🥰','😎','🤓','😏','😒','🙄','😔','🤔','😐','😶','😬','😢','😭','😱','😤','😠','🤬','🥺','😇','🤗','😴','🤧','😷','🤒'],
    hands:   ['👍','👎','👏','🙌','👐','🤝','✊','👊','🤜','🤛','🤞','🤟','🤘','🤙','💪','👈','👉','👆','👇','☝️','👋','✋','🖐️','🖖','🫶','💅','🤳'],
    symbols: ['❤️','🧡','💛','💚','💙','💜','🖤','🤍','💔','✅','❌','⚠️','❗','❓','⭐','🌟','✨','💯','🔥','💡','🎯','📌','🔔','🚀','💬','📢','🔴','🟡','🟢'],
    work:    ['📝','📋','📊','📈','📉','🗂️','📁','📂','💼','🖥️','⌨️','🖱️','📱','📧','📞','🔍','🔑','🔒','⏰','📅','🏷️','🗒️','📤','📥','🔗','📎','🖇️','✂️'],
    party:   ['🎉','🎊','🎁','🥳','🏆','🥇','🎖️','🌈','🎈','🎂','🥂','🍾','🎵','🎶','🎸','🎮','⚽','🏀','🎯','🎲','🃏','🌸','🌺','🌻'],
};

let _epTarget = null;
let _epOpen   = false;

window.emojiToggle = function(targetId, btn) {
    const picker = document.getElementById('emoji-picker');
    if (_epOpen && _epTarget === targetId) { epClose(); return; }
    _epTarget = targetId;
    _epOpen   = true;

    // Populate current category
    const activeCat = picker.querySelector('.ep-cat.active')?.dataset.cat || 'smileys';
    epRenderCat(activeCat);

    // Position near button
    picker.style.display = 'block';
    const btnRect = btn.getBoundingClientRect();
    const pw = 288, ph = 220;
    let top  = btnRect.top - ph - 8;
    let left = btnRect.left;
    if (top < 8) top = btnRect.bottom + 8;
    if (left + pw > window.innerWidth - 8) left = window.innerWidth - pw - 8;
    picker.style.top  = top + 'px';
    picker.style.left = left + 'px';
};

function epClose() {
    _epOpen = false;
    document.getElementById('emoji-picker').style.display = 'none';
}

window.epShowCat = function(cat, btn) {
    document.querySelectorAll('.ep-cat').forEach(b => { b.classList.remove('active'); b.style.background='none'; b.style.color='rgba(255,255,255,.5)'; });
    btn.classList.add('active');
    epRenderCat(cat);
};

function epRenderCat(cat) {
    const grid = document.getElementById('ep-grid');
    grid.innerHTML = (EP_CATS[cat] || []).map(e =>
        `<button class="ep-btn" onclick="epInsert('${e}')" title="${e}">${e}</button>`
    ).join('');
}

window.epInsert = function(emoji) {
    const ta = document.getElementById(_epTarget);
    if (!ta) return;
    const start = ta.selectionStart ?? ta.value.length;
    const end   = ta.selectionEnd   ?? ta.value.length;
    ta.value = ta.value.slice(0, start) + emoji + ta.value.slice(end);
    ta.selectionStart = ta.selectionEnd = start + emoji.length;
    ta.focus();
    ta.dispatchEvent(new Event('input'));
    // Don't close so user can add multiple
};

// Close on outside click
document.addEventListener('click', function(e) {
    if (!_epOpen) return;
    const picker = document.getElementById('emoji-picker');
    if (picker.contains(e.target)) return;
    if (e.target.closest('[onclick*="emojiToggle"]')) return;
    epClose();
}, true);

/* ── File Upload (shared) ── */
const _pendingAtts = {};

/* Many attachments in the composer: show the first ATT_VISIBLE as thumbnails, then one "+N" tile; a click on it shows them all. */
const ATT_VISIBLE = 10;
function attRefreshOverflow(pEl) {
    if (!pEl) return;
    const chips = Array.from(pEl.children).filter(c => c.dataset && c.dataset.att === '1');
    const more = pEl.querySelector(':scope > .att-more');
    const expanded = pEl.dataset.expanded === '1';
    if (chips.length <= ATT_VISIBLE) {
        if (more) more.remove();
        pEl.dataset.expanded = '';
        chips.forEach(c => { c.style.display = ''; });
        return;
    }
    chips.forEach((c, i) => { c.style.display = (expanded || i < ATT_VISIBLE) ? '' : 'none'; });
    const hidden = chips.length - ATT_VISIBLE;
    let tile = more;
    if (!tile) {
        tile = document.createElement('button');
        tile.type = 'button';
        tile.className = 'att-more';
        tile.style.cssText = 'flex-shrink:0;width:64px;height:64px;border-radius:10px;border:2px solid rgba(14,165,233,.35);background:#eef6fb;color:#0b7bb5;font-size:18px;font-weight:700;cursor:pointer;font-family:inherit;display:flex;align-items:center;justify-content:center;padding:0;';
        tile.addEventListener('click', function () { pEl.dataset.expanded = pEl.dataset.expanded === '1' ? '' : '1'; attRefreshOverflow(pEl); });
    }
    tile.textContent = expanded ? 'Less' : '+' + hidden;
    tile.style.fontSize = expanded ? '13px' : '18px';
    tile.title = expanded ? 'Show fewer' : 'Show all ' + chips.length + ' attachments';
    pEl.appendChild(tile);      // always the last item
}


window.uploadAndInsert = async function(textareaId, fileInputId, previewId) {
    const input = document.getElementById(fileInputId);
    const files = Array.from(input.files || []);
    if (!files.length) return;
    // Multiple files picked at once: upload and attach each one in turn, same as dropping
    // several files does via uploadFileDirect — one attachment chip per file, all still on the
    // SAME message (unlike a drop, which sends each as its own separate message).
    for (const file of files) {
        await uploadOneAndInsert(file, textareaId, previewId);
    }
    input.value = '';
};
/* ── uploads with a visible progress bar ──
   Every file picked / dropped / pasted gets a chip in the attach row at once, with a bar and a % that fill while it
   uploads (a big video can take minutes), and a x to cancel. Sending is held back until the uploads are done. */
const _upBusy = {};
window.uploadsBusy = function (textareaId) {
    if ((_upBusy[textareaId] || 0) > 0) return true;
    const here = ctxNow(textareaId);
    for (const r of _resumed.values()) if (r.textareaId === textareaId && r.ctx === here) return true;
    return false;
};
window.uploadGuard = function (textareaId) {
    if (!window.uploadsBusy(textareaId)) return false;
    if (window.showToast) showToast('Still uploading. Send it when the bar is full.');
    return true;
};
/* ── resumable (chunked) upload ──
   A file goes up in 1 MB pieces under an id. While it uploads, a copy of the file and where it was going (which chat /
   task) is kept in IndexedDB, so after a reload the upload carries on from the pieces the server already has and the
   finished file lands in the same attach row. The x stops it for good and throws away what was sent. */
const CHUNK = 1024 * 1024;
const PREVIEW_OF = { 'chat-textarea': 'chat-attach-preview', 'cp-textarea': 'cp-attach-preview', 'tp-comment-text': 'tp-attach-preview' };
const _resumed = new Map();     // uploads picked up again after a reload: id -> record
const sleep = ms => new Promise(r => setTimeout(r, ms));
function ctxNow(textareaId) {            // which chat / task this attach row belongs to right now
    try {
        let v = null;
        if (textareaId === 'tp-comment-text') v = window.tpCurrentTaskId ? tpCurrentTaskId() : null;
        else if (textareaId === 'chat-textarea') v = typeof _activeConvId !== 'undefined' ? _activeConvId : null;
        else if (textareaId === 'cp-textarea') v = typeof _cpActiveConvId !== 'undefined' ? _cpActiveConvId : null;
        return v ? textareaId + ':' + v : '';
    } catch (e) { return ''; }
}
const UPDB = (function () {
    let p = null;
    const open = () => p || (p = new Promise(function (res, rej) {
        try {
            const r = indexedDB.open('ikia-uploads', 1);
            r.onupgradeneeded = () => r.result.createObjectStore('u', { keyPath: 'id' });
            r.onsuccess = () => res(r.result);
            r.onerror = () => rej(r.error);
        } catch (e) { rej(e); }
    }));
    const tx = (mode, fn) => open().then(db => new Promise(function (res, rej) {
        const t = db.transaction('u', mode), out = fn(t.objectStore('u'));
        t.oncomplete = () => res(out && out.result);
        t.onerror = () => rej(t.error);
        t.onabort = () => rej(t.error);
    }));
    return {
        put: r => tx('readwrite', s => s.put(r)).catch(() => {}),
        del: id => tx('readwrite', s => s.delete(id)).catch(() => {}),
        all: () => tx('readonly', s => s.getAll()).then(v => v || []).catch(() => []),
    };
})();
function sendChunk(rec, index, total, part, ctl, onLoaded) {
    return new Promise(function (resolve, reject) {
        const fd = new FormData();
        fd.append('_token', CSRF); fd.append('id', rec.id); fd.append('index', index); fd.append('total', total);
        fd.append('name', rec.name); fd.append('size', rec.size); fd.append('type', rec.type || ''); fd.append('chunk', part, 'part');
        const x = new XMLHttpRequest();
        x.open('POST', API_BASE + '/api/upload/chunk');
        x.setRequestHeader('Accept', 'application/json');
        x.upload.onprogress = function (e) { if (e.lengthComputable) onLoaded(e.loaded); };
        x.onload = function () {
            let d = null; try { d = JSON.parse(x.responseText); } catch (e) {}
            if (x.status >= 200 && x.status < 300 && d) return resolve(d);
            const msg = d && (d.error || (d.errors && Object.values(d.errors)[0] && Object.values(d.errors)[0][0]));
            const er = new Error(msg || ('http ' + x.status));
            er.fatal = x.status >= 400 && x.status < 500;      // refused (type, size, session): trying again will not help
            reject(er);
        };
        x.onerror = function () { reject(new Error('network')); };
        x.onabort = function () { const er = new Error('aborted'); er.aborted = true; reject(er); };
        ctl.xhr = x;
        x.send(fd);
    });
}
/* uploads every piece the server does not have yet; resolves with the finished-file JSON */
async function runChunks(rec, blob, ctl, onProgress, resuming) {
    const total = Math.max(1, Math.ceil(blob.size / CHUNK));
    const have = new Set();
    if (resuming) {
        try {
            const st = await fetch(API_BASE + '/api/upload/chunk/' + rec.id, { headers: { 'Accept': 'application/json' } }).then(r => r.json());
            (st.received || []).forEach(i => have.add(i));
        } catch (e) {}
        if (have.size >= total) have.delete(total - 1);      // all there but never joined: send the last one again so the server finishes it
    }
    let sent = 0;
    have.forEach(i => { sent += Math.min(CHUNK, blob.size - i * CHUNK); });
    onProgress(sent, blob.size);
    let d = null;
    for (let i = 0; i < total; i++) {
        if (have.has(i)) continue;
        const part = blob.slice(i * CHUNK, Math.min(blob.size, (i + 1) * CHUNK));
        for (let attempt = 1; ; attempt++) {
            if (ctl.cancelled) { const er = new Error('aborted'); er.aborted = true; throw er; }
            try { d = await sendChunk(rec, i, total, part, ctl, l => onProgress(sent + l, blob.size)); break; }
            catch (e) { if (e.aborted || e.fatal || attempt >= 4) throw e; await sleep(700 * attempt); }
        }
        sent += part.size;
        onProgress(sent, blob.size);
    }
    if (!d || !d.done) throw new Error('not finished');
    return d;
}
function cancelRec(rec, ctl) {
    ctl.cancelled = true;
    if (ctl.xhr) { try { ctl.xhr.abort(); } catch (e) {} }
    fetch(API_BASE + '/api/upload/chunk/' + rec.id, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } }).catch(() => {});
    UPDB.del(rec.id);
    _resumed.delete(rec.id);
}
const fmtBytes = n => n >= 1048576 ? (n / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(n / 1024)) + ' KB';
function upChip(file, isImage) {
    const chip = document.createElement('div');
    chip.style.cssText = 'position:relative;flex-shrink:0;width:64px;';
    const isVideo = /^video\//.test(file.type || '') || /\.(mp4|mov|webm|mkv|avi)$/i.test(file.name || '');
    const thumb = isImage
        ? `<img src="${URL.createObjectURL(file)}" style="width:64px;height:64px;object-fit:cover;border-radius:10px;border:2px solid rgba(14,165,233,.35);display:block;opacity:.5;">`
        : `<div style="width:64px;height:64px;border-radius:10px;background:#64748b;display:flex;align-items:center;justify-content:center;opacity:.85;"><i class="fas ${isVideo ? 'fa-video' : 'fa-file'}" style="color:#fff;font-size:24px;"></i></div>`;
    const nm = String(file.name || '').replace(/</g, '&lt;');
    chip.innerHTML = thumb
        + '<div data-pct style="position:absolute;left:0;top:0;width:64px;height:64px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;text-shadow:0 1px 3px rgba(0,0,0,.7);">0%</div>'
        + '<div style="height:5px;border-radius:3px;background:rgba(148,163,184,.45);margin-top:4px;overflow:hidden;"><div data-bar style="height:100%;width:0;background:#0ea5e9;transition:width .15s linear;"></div></div>'
        + `<p style="font-size:9.5px;color:rgba(255,255,255,.7);text-align:center;margin:3px 0 0;width:64px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="${nm}">${fmtBytes(file.size || 0)}</p>`
        + '<button type="button" data-cancel title="Cancel upload" style="position:absolute;top:-6px;right:-6px;width:18px;height:18px;border-radius:50%;background:#ef4444;border:none;color:#fff;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;line-height:1;">&times;</button>';
    return chip;
}
function upChipProgress(chip, loaded, total) {
    if (!chip) return;
    const pct = total ? Math.min(100, Math.round(loaded / total * 100)) : 0;
    const bar = chip.querySelector('[data-bar]'), lb = chip.querySelector('[data-pct]');
    if (bar) bar.style.width = pct + '%';
    if (lb) lb.textContent = pct >= 100 ? '…' : pct + '%';
}
function doneChip(d, attId, textareaId, previewId, isImg) {
    const chip = document.createElement('div');
    chip.id = attId;
    chip.style.cssText = 'position:relative;flex-shrink:0;';
    const _rm = `<button type="button" onclick="removeAttachment('${textareaId}','${attId}','${previewId}')" style="position:absolute;top:-6px;right:-6px;width:18px;height:18px;border-radius:50%;background:#ef4444;border:none;color:#fff;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;line-height:1;">&times;</button>`;
    if (isImg) {
        chip.innerHTML = `<img src="${d.url}" style="width:64px;height:64px;object-fit:cover;border-radius:10px;border:2px solid rgba(14,165,233,.35);display:block;">${_rm}`;
    } else {
        const _ext = (d.name || '').split('.').pop().toLowerCase();
        const _im = {pdf:['fa-file-pdf','#ef4444'],doc:['fa-file-word','#2563eb'],docx:['fa-file-word','#2563eb'],xls:['fa-file-excel','#16a34a'],xlsx:['fa-file-excel','#16a34a'],ppt:['fa-file-powerpoint','#ea580c'],pptx:['fa-file-powerpoint','#ea580c'],zip:['fa-file-archive','#ca8a04'],rar:['fa-file-archive','#ca8a04'],txt:['fa-file-alt','#64748b'],mp4:['fa-file-video','#7c3aed'],mov:['fa-file-video','#7c3aed'],webm:['fa-file-video','#7c3aed']};
        const [_ico, _bg] = _im[_ext] || ['fa-file', '#0ea5e9'];
        const _sn = (d.name || '').length > 11 ? (d.name || '').slice(0, 9) + '…' : (d.name || '');
        const _safe = String(d.name || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        chip.innerHTML = `<div style="width:64px;height:64px;border-radius:10px;background:${_bg};display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,.2);"><i class="fas ${_ico}" style="color:#fff;font-size:24px;"></i></div>
            <p style="font-size:9.5px;color:rgba(255,255,255,.7);text-align:center;margin:3px 0 0;width:64px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="${_safe}">${_sn}</p>${_rm}`;
    }
    chip.dataset.att = '1';
    return chip;
}
/* the finished file becomes a chip in the attach row and joins what the next Send carries */
function attachUploaded(d, mime, textareaId, previewId, pending) {
    const pEl = previewId ? document.getElementById(previewId) : null;
    const imgExts = ['jpg','jpeg','png','gif','webp','bmp','svg'];
    const isImg = (mime || '').startsWith('image/') || imgExts.includes((d.ext || '').toLowerCase());
    const tag = isImg ? `[img]${d.url}[/img]` : `[file name="${d.name}"]${d.url}[/file]`;
    const attId = 'att-' + Date.now() + '-' + Math.random().toString(36).slice(2, 7);
    if (!_pendingAtts[textareaId]) _pendingAtts[textareaId] = [];
    _pendingAtts[textareaId].push({ id: attId, tag });
    if (pEl) {
        const real = doneChip(d, attId, textareaId, previewId, isImg);
        if (pending && pending.parentNode === pEl) pEl.replaceChild(real, pending); else pEl.appendChild(real);
        pEl.style.display = 'flex';
        attRefreshOverflow(pEl);
    }
}
/* returns true when the file is uploaded and attached, false when it failed or was cancelled */
async function uploadCore(file, textareaId, previewId, onProgress, onXhr) {
    const ta = document.getElementById(textareaId);
    if (!ta || !file) return false;
    // Pasted/blob files often have no filename+extension; give them one from the MIME type
    // so the server accepts the upload and we can render pasted images inline (not as a link).
    const mime = file.type || '';
    const mimeExt = {'image/png':'png','image/jpeg':'jpg','image/jpg':'jpg','image/gif':'gif','image/webp':'webp','image/bmp':'bmp','image/svg+xml':'svg'};
    let uploadFile = file;
    if (!(file.name || '').includes('.') && mimeExt[mime]) uploadFile = new File([file], 'pasted-' + Date.now() + '.' + mimeExt[mime], { type: mime });
    const pEl = previewId ? document.getElementById(previewId) : null;
    let chip = null;
    if (pEl) {
        pEl.style.display = 'flex';
        chip = upChip(uploadFile, mime.startsWith('image/'));
        pEl.appendChild(chip);
        attRefreshOverflow(pEl);
    }
    const rec = {
        id: 'u' + Date.now().toString(36) + Math.random().toString(36).slice(2, 10), uid: window.ME_ID || 0,
        textareaId, ctx: ctxNow(textareaId), name: uploadFile.name, type: uploadFile.type || '', size: uploadFile.size,
        blob: uploadFile, created: Date.now(),
    };
    const ctl = { cancelled: false, xhr: null };
    const stop = function () { cancelRec(rec, ctl); };
    const cbtn = chip && chip.querySelector('[data-cancel]');
    if (cbtn) cbtn.onclick = stop;
    if (onXhr) onXhr({ abort: stop });
    _upBusy[textareaId] = (_upBusy[textareaId] || 0) + 1;
    let ok = false;
    try {
        await UPDB.put(rec);                       // kept until it is finished, so a reload can pick it up
        const d = await runChunks(rec, uploadFile, ctl, function (l, t) { upChipProgress(chip, l, t); if (onProgress) onProgress(l, t); }, false);
        attachUploaded(d, mime, textareaId, previewId, chip);
        chip = null;
        ok = true;
    } catch (e) {
        if (!e || !e.aborted) {
            fetch(API_BASE + '/api/upload/chunk/' + rec.id, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } }).catch(() => {});
            if (window.showToast) showToast(e && e.fatal && e.message && e.message !== 'network' ? e.message : 'Upload failed. Please try again.');
            console.error('Upload failed', e);
        }
    } finally {
        UPDB.del(rec.id);
        _upBusy[textareaId] = Math.max(0, (_upBusy[textareaId] || 1) - 1);
        if (chip && chip.parentNode) chip.parentNode.removeChild(chip);
        if (pEl) { attRefreshOverflow(pEl); if (!pEl.children.length) pEl.style.display = 'none'; }
    }
    return ok;
}
/* After a reload: pick up every upload that was still going, finish it, and put it in the attach row it was meant for. */
const _waiting = [];
function deliverWaiting() {
    for (let i = _waiting.length - 1; i >= 0; i--) {
        const r = _waiting[i], pid = PREVIEW_OF[r.textareaId];
        if (document.getElementById(r.textareaId) && document.getElementById(pid) && r.ctx === ctxNow(r.textareaId)) {
            attachUploaded(r.result, r.type, r.textareaId, pid, null);
            UPDB.del(r.id);
            _waiting.splice(i, 1);
        }
    }
    if (!_waiting.length && window._upWaitTimer) { clearInterval(window._upWaitTimer); window._upWaitTimer = null; }
}
async function resumeOne(r) {
    const ctl = { cancelled: false, xhr: null }, pid = PREVIEW_OF[r.textareaId];
    let chip = null;
    _resumed.set(r.id, r);
    const show = () => {         // progress tile, only while this chat / task is the one on screen
        const pEl = document.getElementById(pid);
        if (chip && !chip.isConnected) chip = null;
        if (!chip && pEl && r.ctx === ctxNow(r.textareaId)) {
            chip = upChip(r.blob, /^image\//.test(r.type || ''));
            chip.querySelector('[data-cancel]').onclick = () => cancelRec(r, ctl);
            pEl.style.display = 'flex'; pEl.appendChild(chip); attRefreshOverflow(pEl);
        }
    };
    try {
        const d = await runChunks(r, r.blob, ctl, function (l, t) { show(); upChipProgress(chip, l, t); }, true);
        r.result = d; r.blob = null;
        if (chip && chip.parentNode) chip.parentNode.removeChild(chip);
        _resumed.delete(r.id);
        _waiting.push(r);
        UPDB.put(r);
        deliverWaiting();
        if (_waiting.length && !window._upWaitTimer) window._upWaitTimer = setInterval(deliverWaiting, 2000);
    } catch (e) {
        _resumed.delete(r.id);
        if (chip && chip.parentNode) chip.parentNode.removeChild(chip);
        if (!e || !e.aborted) { UPDB.del(r.id); fetch(API_BASE + '/api/upload/chunk/' + r.id, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } }).catch(() => {}); if (window.showToast) showToast('An upload could not be finished: ' + (r.name || 'file')); }
    }
}
async function resumeUploads() {
    const recs = (await UPDB.all()).filter(r => r.uid === (window.ME_ID || 0));
    for (const r of recs) {
        if (Date.now() - r.created > 24 * 3600 * 1000 || !PREVIEW_OF[r.textareaId]) { UPDB.del(r.id); continue; }
        if (_resumed.has(r.id) || _waiting.some(w => w.id === r.id)) continue;
        if (r.result) { _waiting.push(r); continue; }            // finished before the reload, just not placed yet
        if (r.blob) resumeOne(r); else UPDB.del(r.id);
    }
    if (_waiting.length) { deliverWaiting(); if (_waiting.length && !window._upWaitTimer) window._upWaitTimer = setInterval(deliverWaiting, 2000); }
}
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => setTimeout(resumeUploads, 1200));
else setTimeout(resumeUploads, 1200);
async function uploadOneAndInsert(file, textareaId, previewId) {
    await uploadCore(file, textareaId, previewId);
    const ta = document.getElementById(textareaId);
    if (ta) ta.focus();
}

window.removeAttachment = function(textareaId, attId, previewId) {
    if (_pendingAtts[textareaId]) {
        _pendingAtts[textareaId] = _pendingAtts[textareaId].filter(a => a.id !== attId);
    }
    const el = document.getElementById(attId);
    if (el) el.remove();
    const pEl = previewId ? document.getElementById(previewId) : null;
    if (pEl) attRefreshOverflow(pEl);
    if (pEl && !pEl.children.length) pEl.style.display = 'none';
};

window.uploadFileDirect = async function(file, textareaId, previewId, onProgress, onXhr) {
    const ok = await uploadCore(file, textareaId, previewId, onProgress, onXhr);
    if (!onProgress) { const ta = document.getElementById(textareaId); if (ta) ta.focus(); }
    return ok;
};

window.getAttachmentTags = function(textareaId) {
    return (_pendingAtts[textareaId] || []).map(a => a.tag).join('\n');
};

window.clearAttachments = function(textareaId, previewId) {
    _pendingAtts[textareaId] = [];
    const pEl = previewId ? document.getElementById(previewId) : null;
    if (pEl) { pEl.innerHTML = ''; pEl.dataset.expanded = ''; pEl.style.display = 'none'; }
};
})();
</script>

{{-- ═══ IMAGE LIGHTBOX / GALLERY ═══ --}}
<div id="img-lightbox"
     onclick="if(event.target===this)lbClose()"
     style="display:none;position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.92);align-items:center;justify-content:center;">

    {{-- Prev --}}
    <button id="lb-prev" onclick="lbNav(-1)"
            style="display:none;position:absolute;left:20px;top:50%;transform:translateY(-50%);width:46px;height:46px;border-radius:50%;background:rgba(255,255,255,.14);border:none;color:#fff;font-size:18px;cursor:pointer;align-items:center;justify-content:center;transition:background .15s;z-index:2;"
            onmouseover="this.style.background='rgba(255,255,255,.28)'" onmouseout="this.style.background='rgba(255,255,255,.14)'">
        <i class="fas fa-chevron-left"></i>
    </button>

    <img id="img-lightbox-img" src="" alt=""
         style="max-width:88vw;max-height:86vh;object-fit:contain;border-radius:10px;box-shadow:0 24px 64px rgba(0,0,0,.7);pointer-events:auto;z-index:1;transition:opacity .12s ease;">

    {{-- Next --}}
    <button id="lb-next" onclick="lbNav(1)"
            style="display:none;position:absolute;right:20px;top:50%;transform:translateY(-50%);width:46px;height:46px;border-radius:50%;background:rgba(255,255,255,.14);border:none;color:#fff;font-size:18px;cursor:pointer;align-items:center;justify-content:center;transition:background .15s;z-index:2;"
            onmouseover="this.style.background='rgba(255,255,255,.28)'" onmouseout="this.style.background='rgba(255,255,255,.14)'">
        <i class="fas fa-chevron-right"></i>
    </button>

    {{-- Counter --}}
    <div id="lb-counter" style="display:none;position:absolute;bottom:22px;left:50%;transform:translateX(-50%);background:rgba(0,0,0,.55);color:rgba(255,255,255,.8);font-size:12px;font-weight:600;padding:5px 16px;border-radius:20px;letter-spacing:.5px;white-space:nowrap;"></div>

    {{-- Copy image --}}
    <button onclick="lbCopy()" title="Copy image"
            style="position:absolute;top:18px;right:118px;background:rgba(255,255,255,.12);border:none;color:#fff;width:38px;height:38px;border-radius:50%;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;"
            onmouseover="this.style.background='rgba(255,255,255,.24)'" onmouseout="this.style.background='rgba(255,255,255,.12)'"><i class="far fa-copy"></i></button>

    {{-- Download --}}
    <button onclick="lbDownload()"
            style="position:absolute;top:18px;right:70px;background:rgba(255,255,255,.12);border:none;color:#fff;width:38px;height:38px;border-radius:50%;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;backdrop-filter:blur(8px);z-index:3;"
            onmouseover="this.style.background='rgba(255,255,255,.24)'" onmouseout="this.style.background='rgba(255,255,255,.12)'"
            title="Download"><i class="fas fa-download"></i></button>

    {{-- Close --}}
    <button onclick="lbClose()"
            style="position:absolute;top:18px;right:22px;background:rgba(255,255,255,.12);border:none;color:#fff;width:38px;height:38px;border-radius:50%;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;backdrop-filter:blur(8px);z-index:3;"
            onmouseover="this.style.background='rgba(255,255,255,.24)'" onmouseout="this.style.background='rgba(255,255,255,.12)'"
            title="Close"><i class="fas fa-times"></i></button>
</div>
<style>
@keyframes lbFade { from{opacity:0} to{opacity:1} }
</style>
<script>
// This script tag is its own separate scope (not the popup-chat IIFE above), so the voice-note
// sender further down needs its own copy of the viewer's timezone too.
if (typeof window.APP_TZ === 'undefined') { window.APP_TZ = @json(auth()->user()?->viewTz() ?? config('app.timezone')); }
const _igReg = {};
let _igSeq = 0, _igCurKey = null, _igCurIdx = 0;

window.registerGallery = function(urls) {
    const k = ++_igSeq;
    _igReg[k] = urls;
    return k;
};

function _lbUrls() {
    if (typeof _igCurKey === 'string') return [_igCurKey];
    return _igReg[_igCurKey] || [];
}

function _lbRefresh(animate) {
    const urls  = _lbUrls();
    const multi = urls.length > 1;
    const img   = document.getElementById('img-lightbox-img');
    if (animate) {
        img.style.opacity = '0';
        setTimeout(() => { img.src = urls[_igCurIdx]||''; img.style.opacity = '1'; }, 110);
    } else {
        img.src = urls[_igCurIdx] || '';
    }
    const prev = document.getElementById('lb-prev');
    const next = document.getElementById('lb-next');
    const ctr  = document.getElementById('lb-counter');
    prev.style.display = multi && _igCurIdx > 0 ? 'flex' : 'none';
    next.style.display = multi && _igCurIdx < urls.length - 1 ? 'flex' : 'none';
    ctr.style.display  = multi ? 'block' : 'none';
    ctr.textContent    = (_igCurIdx + 1) + ' / ' + urls.length;
}

window.lbCopy = async function () {
    const img = document.getElementById('img-lightbox-img');
    if (!img || !img.src) return;
    try {
        // Clipboard only takes PNG: draw the picture on a canvas first
        const blob = await new Promise(function (resolve, reject) {
            const c = document.createElement('canvas');
            const i2 = new Image(); i2.crossOrigin = 'anonymous';
            i2.onload = function () { c.width = i2.naturalWidth; c.height = i2.naturalHeight; c.getContext('2d').drawImage(i2, 0, 0); c.toBlob(function (b) { b ? resolve(b) : reject(); }, 'image/png'); };
            i2.onerror = reject; i2.src = img.src;
        });
        await navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })]);
        if (window.showToast) showToast('Image copied.', 'success');
    } catch (e) { if (window.showToast) showToast('Could not copy the image — right-click it and choose "Copy image".'); }
};
window.imgLightbox = function(key, idx) {
    _igCurKey = key;
    _igCurIdx = idx || 0;
    _lbRefresh(false);
    const lb = document.getElementById('img-lightbox');
    lb.style.display = 'flex';
    lb.style.animation = 'none';
    void lb.offsetWidth;
    lb.style.animation = 'lbFade .18s ease';
};

window.lbNav = function(dir) {
    const urls = _lbUrls();
    _igCurIdx = Math.max(0, Math.min(urls.length - 1, _igCurIdx + dir));
    _lbRefresh(true);
};

window.lbClose = function() {
    document.getElementById('img-lightbox').style.display = 'none';
};

window.lbDownload = async function() {
    const url = _lbUrls()[_igCurIdx];
    if (!url) return;
    const name = ((url.split('/').pop() || 'image').split('?')[0]) || 'image';
    try {
        // Fetch as a blob so it downloads (with the file name) instead of just opening
        const res = await fetch(url, { credentials: 'same-origin' });
        if (!res.ok) throw new Error('fetch failed');
        const blob = await res.blob();
        const obj = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = obj; a.download = name;
        document.body.appendChild(a); a.click(); a.remove();
        setTimeout(() => URL.revokeObjectURL(obj), 4000);
    } catch (e) {
        // Fallback: open in a new tab if the blob download isn't possible
        window.open(url, '_blank', 'noopener');
    }
};

document.addEventListener('keydown', function(e) {
    const lb = document.getElementById('img-lightbox');
    if (!lb || lb.style.display === 'none') return;
    if (e.key === 'Escape')     lbClose();
    if (e.key === 'ArrowLeft')  lbNav(-1);
    if (e.key === 'ArrowRight') lbNav(1);
});

/* ═══════════════════════════════════════════
   VOICE NOTE PLAYER
═══════════════════════════════════════════ */
const _vpAudios = {};
const VN_SPEEDS = [1, 1.5, 2];
const vnSpeed = () => { try { return parseFloat(localStorage.getItem('vn_speed')) || 1; } catch (e) { return 1; } };
const vnFmt = (s) => Math.floor(s / 60) + ':' + String(Math.floor(s % 60)).padStart(2, '0');
const vnParseDur = (d) => { const m = String(d).match(/^(\d+):(\d{2})$/); return m ? (+m[1]) * 60 + (+m[2]) : 0; };
const vnSpeedLabel = (v) => (v === 1 ? '1' : String(v)) + '×';

window.voiceBubbleHtml = function(url, dur, isMine) {
    // Seeded waveform bars (consistent per URL)
    let seed = 0;
    for (let i = 0; i < url.length; i++) seed = (seed * 31 + url.charCodeAt(i)) | 0;
    let bars = '';
    for (let i = 0; i < 32; i++) {
        seed = (seed * 1664525 + 1013904223) | 0;
        const h = 4 + ((seed >>> 1) % 22);
        bars += `<div class="vn-bar" style="width:2px;height:${h}px;background:currentColor;opacity:.4;border-radius:1px;flex-shrink:0;pointer-events:none;"></div>`;
    }
    const eid = 'vp_' + Math.random().toString(36).slice(2, 9);
    const playColor = isMine ? '#15803d' : '#0ea5e9';
    const barColor  = isMine ? '#1a3025' : '#374151';
    const timerColor= isMine ? 'rgba(0,0,0,.45)' : '#94a3b8';
    const pillBg    = isMine ? 'rgba(0,0,0,.1)' : 'rgba(15,23,42,.08)';
    const safeUrl = url.replace(/&/g,'&amp;').replace(/"/g,'&quot;');
    const safeDur = String(dur).replace(/&/g,'&amp;').replace(/"/g,'&quot;');
    return `<div class="vn-wrap" style="display:flex;align-items:center;gap:8px;min-width:210px;max-width:280px;padding:2px 0;">
        <button id="${eid}" data-url="${safeUrl}" data-dur="${safeDur}" onclick="voiceToggle(this.id,this.dataset.url,this.dataset.dur)"
                style="width:36px;height:36px;border-radius:50%;background:${playColor};border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:opacity .15s;"
                onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
            <i class="fas fa-play" style="font-size:11px;margin-left:2px;"></i>
        </button>
        <div class="vn-track" data-btn="${eid}" onclick="voiceSeek(event,this)" title="Click to jump"
             style="flex:1;display:flex;align-items:center;gap:2px;height:32px;overflow:hidden;color:${barColor};cursor:pointer;">${bars}</div>
        <div style="display:flex;flex-direction:column;align-items:flex-end;gap:3px;flex-shrink:0;">
            <span class="vn-timer" style="font-size:11px;color:${timerColor};white-space:nowrap;line-height:1;">${safeDur}</span>
            <button type="button" class="vn-speed" onclick="voiceSpeed()" title="Playback speed"
                    style="border:none;background:${pillBg};color:${timerColor};font-size:10px;font-weight:700;line-height:1;padding:3px 6px;border-radius:9px;cursor:pointer;">${vnSpeedLabel(vnSpeed())}</button>
        </div>
    </div>`;
};

// Paint how far a voice note has played: the bars up to the playhead light up.
function vnPaint(wrap, frac) {
    const bars = wrap.querySelectorAll('.vn-bar');
    const n = Math.round(Math.max(0, Math.min(1, frac)) * bars.length);
    bars.forEach((b, i) => { b.style.opacity = i < n ? '1' : '.4'; });
}
// MediaRecorder files often report an unknown (Infinity) length, so fall back on the length we stored with the message.
function vnTotal(audio, dur) {
    return (isFinite(audio.duration) && audio.duration > 0) ? audio.duration : (vnParseDur(dur) || 1);
}

window.voiceSpeed = function() {
    const next = VN_SPEEDS[(VN_SPEEDS.indexOf(vnSpeed()) + 1) % VN_SPEEDS.length];
    try { localStorage.setItem('vn_speed', String(next)); } catch (e) {}
    document.querySelectorAll('.vn-speed').forEach(b => { b.textContent = vnSpeedLabel(next); });
    Object.values(_vpAudios).forEach(a => { if (a) a.playbackRate = next; });
};

window.voiceSeek = function(ev, track) {
    const btn = document.getElementById(track.dataset.btn);
    if (!btn) return;
    const url = btn.dataset.url, wrap = btn.closest('.vn-wrap');
    const rect = track.getBoundingClientRect();
    const frac = Math.max(0, Math.min(1, (ev.clientX - rect.left) / rect.width));
    if (!_vpAudios[url] || _vpAudios[url].paused) voiceToggle(btn.id, url, btn.dataset.dur);   // jumping starts playing, like WhatsApp
    const audio = _vpAudios[url];
    const total = vnTotal(audio, btn.dataset.dur);
    try { audio.currentTime = frac * total; } catch (e) {}
    vnPaint(wrap, frac);
    const timer = wrap.querySelector('.vn-timer');
    if (timer) timer.textContent = vnFmt(frac * total);
};

window.voiceToggle = function(btnId, url, dur) {
    // Pause all other players
    Object.values(_vpAudios).forEach(a => { if (a && !a.paused) a.pause(); });
    document.querySelectorAll('.vn-wrap .fa-pause').forEach(i => {
        i.className = 'fas fa-play';
        i.style.marginLeft = '2px';
    });
    if (!_vpAudios[url]) _vpAudios[url] = new Audio(url);
    const audio = _vpAudios[url];
    const btn   = document.getElementById(btnId);
    if (!btn) return;
    const icon  = btn.querySelector('i');
    const wrap  = btn.closest('.vn-wrap');
    const timer = wrap.querySelector('.vn-timer');
    if (audio.paused) {
        audio.playbackRate = vnSpeed();
        audio.play().catch(() => {});
        icon.className = 'fas fa-pause';
        icon.style.marginLeft = '0';
        audio.ontimeupdate = function() {
            if (audio.paused && audio.currentTime === 0) return;      // the rewind after the end must not overwrite the length label
            if (timer) timer.textContent = vnFmt(audio.currentTime);
            vnPaint(wrap, audio.currentTime / vnTotal(audio, dur));
        };
        audio.onended = function() {
            icon.className = 'fas fa-play';
            icon.style.marginLeft = '2px';
            if (timer) timer.textContent = dur;
            vnPaint(wrap, 0);
            audio.currentTime = 0;
        };
    } else {
        audio.pause();
        icon.className = 'fas fa-play';
        icon.style.marginLeft = '2px';
    }
};

/* ═══════════════════════════════════════════
   VOICE NOTE RECORDER
═══════════════════════════════════════════ */
let _vnRec = null, _vnChunks = [], _vnSecs = 0, _vnTick = null, _vnStream = null;
let _vnCtx = null, _vnRaf = null;

// A live level meter in the recording bar, so you can see the microphone is actually picking you up.
function vnMeterStart(panel) {
    try {
        const timerEl = document.getElementById(panel + '-vn-timer');
        if (!timerEl) return;
        let meter = document.getElementById(panel + '-vn-meter');
        if (!meter) {
            meter = document.createElement('div');
            meter.id = panel + '-vn-meter';
            meter.style.cssText = 'flex:1;display:flex;align-items:center;justify-content:flex-end;gap:2px;height:22px;overflow:hidden;margin:0 6px;';
            for (let i = 0; i < 28; i++) {
                const b = document.createElement('div');
                b.style.cssText = 'width:3px;height:3px;border-radius:2px;background:#ef4444;opacity:.75;flex-shrink:0;transition:height .08s;';
                meter.appendChild(b);
            }
            timerEl.insertAdjacentElement('beforebegin', meter);
            timerEl.style.marginLeft = '0';
        }
        _vnCtx = new (window.AudioContext || window.webkitAudioContext)();
        const an = _vnCtx.createAnalyser();
        an.fftSize = 512;
        _vnCtx.createMediaStreamSource(_vnStream).connect(an);
        const buf = new Uint8Array(an.fftSize), bars = meter.children, hist = new Array(bars.length).fill(0);
        let last = 0;
        const tick = (now) => {
            _vnRaf = requestAnimationFrame(tick);
            if (now - last < 70) return;
            last = now;
            an.getByteTimeDomainData(buf);
            let peak = 0;
            for (let i = 0; i < buf.length; i++) peak = Math.max(peak, Math.abs(buf[i] - 128));
            hist.push(Math.min(1, peak / 70)); hist.shift();
            for (let i = 0; i < bars.length; i++) bars[i].style.height = (3 + hist[i] * 19) + 'px';
        };
        _vnRaf = requestAnimationFrame(tick);
    } catch (e) { /* no meter, recording still works */ }
}
function vnMeterStop() {
    if (_vnRaf) cancelAnimationFrame(_vnRaf);
    _vnRaf = null;
    try { if (_vnCtx) _vnCtx.close(); } catch (e) {}
    _vnCtx = null;
}

window.vnStart = async function(panel) {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        showToast('Microphone is not supported in this browser.');
        return;
    }
    try {
        _vnStream = await navigator.mediaDevices.getUserMedia({ audio: true, video: false });
    } catch(e) {
        showToast('Microphone access denied. Please allow microphone access and try again.');
        return;
    }
    _vnChunks = [];
    _vnSecs   = 0;
    const mime = MediaRecorder.isTypeSupported('audio/webm') ? 'audio/webm'
               : MediaRecorder.isTypeSupported('audio/ogg')  ? 'audio/ogg'
               : '';
    _vnRec = mime ? new MediaRecorder(_vnStream, { mimeType: mime }) : new MediaRecorder(_vnStream);
    _vnRec.ondataavailable = e => { if (e.data.size > 0) _vnChunks.push(e.data); };
    _vnRec.start(100);
    vnMeterStart(panel);
    document.getElementById(panel + '-normal-input').style.display = 'none';
    const rec = document.getElementById(panel + '-vn-rec');
    rec.style.display = 'flex';
    const timerEl = document.getElementById(panel + '-vn-timer');
    if (timerEl) timerEl.textContent = '0:00';
    _vnTick = setInterval(() => {
        _vnSecs++;
        const m = Math.floor(_vnSecs / 60), s = _vnSecs % 60;
        if (timerEl) timerEl.textContent = m + ':' + String(s).padStart(2, '0');
        // Auto-stop at 5 minutes
        if (_vnSecs >= 300) vnSend(panel);
    }, 1000);
};

window.vnCancel = function(panel) {
    clearInterval(_vnTick);
    vnMeterStop();
    if (_vnRec && _vnRec.state !== 'inactive') { _vnRec.ondataavailable = null; _vnRec.stop(); }
    if (_vnStream) _vnStream.getTracks().forEach(t => t.stop());
    _vnRec = null; _vnChunks = []; _vnStream = null;
    document.getElementById(panel + '-vn-rec').style.display = 'none';
    document.getElementById(panel + '-normal-input').style.display = 'flex';
};

window.vnSend = function(panel) {
    if (!_vnRec || _vnRec.state === 'inactive') return;
    clearInterval(_vnTick);
    vnMeterStop();
    const dur = Math.floor(_vnSecs/60) + ':' + String(_vnSecs%60).padStart(2,'0');
    _vnRec.onstop = async () => {
        if (_vnStream) _vnStream.getTracks().forEach(t => t.stop());
        document.getElementById(panel + '-vn-rec').style.display = 'none';
        document.getElementById(panel + '-normal-input').style.display = 'flex';
        const mime = (_vnChunks[0] && _vnChunks[0].type) || 'audio/webm';
        const ext  = mime.includes('ogg') ? 'ogg' : 'webm';
        const blob = new Blob(_vnChunks, { type: mime });
        _vnRec = null; _vnChunks = []; _vnStream = null;
        try {
            const fd = new FormData();
            fd.append('file', blob, 'voice_' + Date.now() + '.' + ext);
            fd.append('_token', CSRF);
            const r = await fetch(API_BASE + '/api/upload', { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } });
            const d = await r.json();
            if (!d.url) throw new Error('No URL');
            const tag = `[voice dur="${dur}"]${d.url}[/voice]`;
            if (panel === 'chat') {
                const convId = window.chatActiveConvId && window.chatActiveConvId();
                if (!convId) return;
                const el  = document.getElementById('chat-msg-area');
                const now = new Date();
                const ts  = now.toLocaleTimeString('en-US',{hour:'numeric',minute:'2-digit',hour12:true,timeZone:APP_TZ}).toLowerCase();
                const _inner3 = document.getElementById('chat-msg-inner') || el;
                _inner3.insertAdjacentHTML('beforeend', chatBubble({isMine:true, name:'Me', avatar:'', text:tag, time:ts, showName:false}));
                const _echo3 = _inner3.lastElementChild;
                if (_echo3) { _echo3.dataset.local = '1'; _echo3.dataset.echoText = tag; }
                el.scrollTop = el.scrollHeight;
                const r3 = await fetch(API_BASE + '/api/chat/convs/' + convId + '/send', {
                    method: 'POST',
                    headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
                    body: JSON.stringify({content: tag}),
                });
                const d3 = await r3.json();
                if (d3.message?.id) {
                    if (window.chatNoteSentId) chatNoteSentId(d3.message.id);
                    if (_echo3 && _echo3.dataset.local === '1') {
                        // See chatSend()'s rebuild — the optimistic echo has no msgId so
                        // chatBubble() left out the react/more (delete) button.
                        const rebuilt3 = document.createElement('div');
                        rebuilt3.innerHTML = chatBubble({isMine:true, name:'Me', avatar:'', text:tag, time:ts, showName:false, msgId:d3.message.id, createdTs:d3.message.createdTs});
                        if (rebuilt3.firstElementChild) _echo3.replaceWith(rebuilt3.firstElementChild);
                    }
                }
                chatLoadConvs();
            } else if (panel === 'cp' && window.cpSendRaw) {
                await window.cpSendRaw(tag);
            }
        } catch(e) {
            console.error('Voice upload failed', e);
            if (window.showToast) showToast('The voice note could not be sent. Please try again.');
        }
    };
    _vnRec.stop();
};
</script>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js" defer></script>
<script>
// Per-user notification preferences (profile → Notifications) — this script tag is its own
// separate scope from the one that already declares this, so it needs its own copy too.
@php
    $__notifyPrefs2 = [
        'messages'       => auth()->user()?->notify_messages ?? true,
        'messages_sound' => auth()->user()?->notify_messages_sound ?? true,
        'tasks'          => auth()->user()?->notify_tasks ?? true,
        'tasks_sound'    => auth()->user()?->notify_tasks_sound ?? true,
    ];
@endphp
if (typeof window.NOTIFY_PREFS === 'undefined') { window.NOTIFY_PREFS = @json($__notifyPrefs2); }
function appShell() {
    return {
        // On phones/tablets the sidebar starts closed (slide-over); desktop remembers the choice
        sidebarOpen: window.innerWidth > 1024 ? (localStorage.getItem('sb') !== 'false') : false,
        init() {
            this.$watch('sidebarOpen', v => localStorage.setItem('sb', v));
            document.querySelectorAll('#sidebar .nav-link').forEach(a => { a.title = a.textContent.trim(); });
        }
    }
}
function openTaskModal(projectId) {
    _modalCloseToken++; // cancel any pending closeTaskModal reset
    const ov = document.getElementById('nt-overlay');
    if (!ov) return;
    // position:fixed must not sit inside the transformed #main-content (it would shrink to the content area)
    if (ov.parentElement !== document.body) document.body.appendChild(ov);
    ov.style.display = 'flex';
    requestAnimationFrame(() => { ov.style.opacity = '1'; });
    localStorage.setItem('nt_open', '1');
    if (projectId) {
        const sel = ov.querySelector('select[name="project_id"]');
        if (sel) { sel.value = projectId; localStorage.setItem('nt_project', projectId); }
    }
    setTimeout(() => {
        if (window.ntRestoreDraft) ntRestoreDraft();
        if (window.ntSyncRows) ntSyncRows();
        const t = document.getElementById('nt-title-input'); if(t) t.focus();
    }, 60);
}
let _modalCloseToken = 0;
function closeTaskModal() {
    if (window.ntExitEditMode) ntExitEditMode();
    const ov = document.getElementById('nt-overlay');
    if (!ov) return;
    ov.style.opacity = '0';
    // Clear persisted draft
    ['nt_open','nt_title','nt_desc','nt_status','nt_priority','nt_deadline','nt_project',
     'nt_assigned_id','nt_assigned_name','nt_assigned_avatar','nt_assigned_bg','nt_assigned_initial',
     'nt_members','nt_observers','nt_attachments','nt_ss_open','nt_ss_ta_show','nt_ss_val'
    ].forEach(k => localStorage.removeItem(k));
    const token = ++_modalCloseToken;
    setTimeout(() => {
        if (token !== _modalCloseToken) return; // modal was reopened, skip reset
        ov.style.display = 'none';
        const form = document.getElementById('nt-form');
        if (form) form.reset();
        document.querySelectorAll('.nt-pill').forEach(p => { p.classList.remove('active'); p.style.borderColor = 'transparent'; });
        const newPill = document.querySelector('.nt-pill[data-val="new"]');
        const medPill = document.querySelector('.nt-pill[data-val="medium"]');
        if (newPill) { newPill.classList.add('active'); newPill.style.borderColor = getComputedStyle(newPill).color; }
        if (medPill) { medPill.classList.add('active'); medPill.style.borderColor = getComputedStyle(medPill).color; }
        const sv = document.getElementById('nt-status-val');   if(sv) sv.value = 'new';
        const pv = document.getElementById('nt-priority-val'); if(pv) pv.value = 'medium';
        if (window.ntPickAssignee) ntPickAssignee(0,'','');
        if (window.ntResetAttachments) ntResetAttachments();
        // Reset participants trigger
        if (window.ntUpdateParticipantsTrigger) ntUpdateParticipantsTrigger();
        // Reset observers trigger
        if (window.ntUpdateObserversTrigger) ntUpdateObserversTrigger();
        // Reset status summary section
        const ssSec = document.getElementById('nt-ss-section');
        const ssTa  = document.getElementById('nt-ss-ta');
        const ssBdg = document.getElementById('nt-ss-badge');
        if (ssSec) ssSec.style.display = 'none';
        if (ssTa)  { ssTa.style.display = 'none'; ssTa.value = ''; }
        if (ssBdg) ssBdg.style.display  = 'flex';
    }, 220);
}
document.addEventListener('DOMContentLoaded', function() {
    if (localStorage.getItem('nt_open') === '1') {
        setTimeout(() => openTaskModal(), 150);
    }

    // ── Ripple effect on all .ikia-btn buttons ──
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.ikia-btn');
        if (!btn) return;
        const r = document.createElement('span');
        r.className = 'ripple';
        const rect = btn.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        r.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX-rect.left-size/2}px;top:${e.clientY-rect.top-size/2}px;`;
        btn.appendChild(r);
        setTimeout(() => r.remove(), 520);
    });

    // ── Staggered fade-in for page cards ──
    document.querySelectorAll('.stat-card, .ikia-card').forEach((el, i) => {
        el.style.animation = `ikiaFadeUp .35s ${i * 0.06}s ease both`;
    });

    // ── Smooth hover on right-panel avatars ──
    document.querySelectorAll('#right-panel .user-avatar-wrap').forEach(el => {
        el.style.transition = 'transform .18s cubic-bezier(.34,1.56,.64,1)';
        el.addEventListener('mouseenter', () => el.style.transform = 'scale(1.12)');
        el.addEventListener('mouseleave', () => el.style.transform = 'scale(1)');
    });
});
document.addEventListener('keydown', function(e){ if(e.key==='Escape') { closeTaskModal(); notifClose(); } });

// ─── Notification system ───
let notifIsOpen    = false;
let notifPollTimer = null;
let _notifPrevCount = -1; // -1 = first load, no sound yet
/* Keep chats / task comments pinned to the newest message when an image finishes loading (it grows the list) */
document.addEventListener('load', function (e) {
    const img = e.target;
    if (!img || img.tagName !== 'IMG') return;
    const box = img.closest && img.closest('#cp-msg-area, #chat-msg-area, #tp-messages');
    if (!box) return;
    const distance = box.scrollHeight - box.scrollTop - box.clientHeight;   // after growth
    if (distance <= img.offsetHeight + 220) box.scrollTop = box.scrollHeight + 9999;
}, true);

/* "Scroll to newest" arrow for every chat / comment list */
(function () {
    const IDS = ['cp-msg-area', 'chat-msg-area', 'tp-messages'];
    const btns = {};
    function mk(id) {
        const b = document.createElement('button');
        b.type = 'button'; b.title = 'Scroll to the newest message';
        b.style.cssText = 'position:fixed;z-index:3600;width:42px;height:42px;border-radius:50%;background:#fff;border:none;color:#525c69;cursor:pointer;display:none;align-items:center;justify-content:center;box-shadow:0 3px 12px rgba(0,0,0,.3);transition:opacity .15s;';
        b.innerHTML = '<i class="fas fa-chevron-down" style="font-size:15px;"></i>';
        b.onclick = function () { const el = document.getElementById(id); if (el) el.scrollTo({ top: el.scrollHeight + 9999, behavior: 'smooth' }); };
        document.body.appendChild(b);
        return (btns[id] = b);
    }
    function update() {
        let shown = false;          // only ever one arrow: the list that is really on top
        IDS.forEach(function (id) {
            const el = document.getElementById(id), b = btns[id] || mk(id);
            const r = el && el.getBoundingClientRect();
            const visible = el && r.width > 0 && r.height > 80 && getComputedStyle(el).visibility !== 'hidden';
            // a list hidden under another panel (the popup chat over the Messenger page, a task over a chat…) gets no arrow
            let covered = false;
            if (visible) { const t = document.elementFromPoint(r.left + r.width / 2, r.top + r.height / 2); covered = !!t && !el.contains(t); }
            const far = visible && !covered && !shown && (el.scrollHeight - el.scrollTop - el.clientHeight) > 300;
            if (!far) { b.style.display = 'none'; return; }
            shown = true;
            b.style.display = 'flex';
            b.style.left = Math.round(r.right - 12 - 42 - 14) + 'px';
            b.style.top = Math.round(r.bottom - 42 - 16) + 'px';
        });
    }
    document.addEventListener('scroll', update, true);
    window.addEventListener('resize', update);
    // Scroll/resize events already cover movement; this only catches panels opening/closing, so a slow
    // tick is plenty (and it forces a layout each time, which is not free on a big page).
    setInterval(function () { if (!document.hidden) update(); }, 2500);
})();

/* The chat column makes room for a side panel (docked, like Bitrix) instead of hiding under it */
window.dockSidePanel = function (right, panel, on) {
    if (on) { right.style.transition = 'padding-right .18s ease'; right.style.paddingRight = '380px'; return; }
    const other = Array.from(right.querySelectorAll('[data-side-panel]')).some(p => p !== panel && p.style.display !== 'none');
    if (!other) right.style.paddingRight = '';
};

/* ── In-chat search (Bitrix style): magnifier in the chat header → side panel with the matches ── */
window.ChatSearch = (function () {
    const esc = s => String(s == null ? '' : s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    const mark = (text, q) => {
        const t = esc(text); if (!q) return t;
        const re = new RegExp('(' + esc(q).replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'ig');
        return t.replace(re, '<mark style="background:#ffe45c;color:inherit;border-radius:3px;padding:0 1px;">$1</mark>');
    };

    // cfg: { rightId, areaId, convId:()=>id, hasMore:()=>bool, loadOlder:()=>Promise, bubbleSel }
    function init(cfg) {
        const right = document.getElementById(cfg.rightId);
        if (!right || right._csWired) return;
        right._csWired = true;
        if (getComputedStyle(right).position === 'static') right.style.position = 'relative';

        const panel = document.createElement('div');
        panel.setAttribute('data-side-panel', '1');
        panel.style.cssText = 'display:none;position:absolute;top:0;right:0;bottom:0;width:380px;max-width:100%;background:#fff;z-index:30;border-left:1px solid #e3e8ea;flex-direction:column;';
        panel.innerHTML =
            '<div style="display:flex;align-items:center;gap:8px;padding:12px 14px;border-bottom:1px solid #eef1f3;">' +
              '<button type="button" data-back title="Close search" style="background:none;border:none;color:#7d8790;font-size:18px;cursor:pointer;padding:4px 8px;"><i class="fas fa-chevron-left"></i></button>' +
              '<div style="flex:1;display:flex;align-items:center;gap:8px;border:1.5px solid #20b0e8;border-radius:20px;padding:0 12px;height:38px;">' +
                '<i class="fas fa-search" style="color:#9aa5ad;font-size:13px;"></i>' +
                '<input data-q type="text" placeholder="Search in this chat" style="border:none;outline:none;box-shadow:none;flex:1;font-size:14.5px;background:none;min-width:0;">' +
                '<button type="button" data-clear title="Clear" style="display:none;background:#20b0e8;border:none;color:#fff;width:18px;height:18px;border-radius:50%;font-size:10px;cursor:pointer;line-height:1;">&times;</button>' +
              '</div>' +
            '</div>' +
            '<div data-body style="flex:1;overflow-y:auto;"></div>';
        right.appendChild(panel);
        const $ = sel => panel.querySelector(sel), input = $('[data-q]'), body = $('[data-body]'), clear = $('[data-clear]');

        const empty = (icon, msg) => { body.innerHTML = '<div style="text-align:center;padding:60px 24px;color:#a0aab1;font-size:14px;"><div style="width:46px;height:46px;border-radius:50%;background:#f3f6f7;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;"><i class="fas ' + icon + '" style="color:#b3bcc2;"></i></div>' + msg + '</div>'; };
        empty('fa-search', 'This view will show found messages.');

        let timer = null, seq = 0;
        async function run() {
            const q = input.value.trim(); clear.style.display = input.value ? 'block' : 'none';
            if (q.length < 2) { empty('fa-search', 'This view will show found messages.'); return; }
            const my = ++seq, id = cfg.convId();
            if (!id) return;
            body.innerHTML = '<div style="text-align:center;padding:40px;color:#9aa5ad;"><i class="fas fa-spinner fa-spin"></i></div>';
            try {
                const r = await fetch(API_BASE + '/api/chat/convs/' + id + '/search?q=' + encodeURIComponent(q));
                const d = await r.json();
                if (my !== seq) return;
                if (!d.results || !d.results.length) { empty('fa-face-frown', 'Nothing found.'); return; }
                body.innerHTML = '<div style="padding:8px 14px;font-size:12px;color:#9aa5ad;">' + d.results.length + (d.results.length >= 80 ? '+' : '') + ' found</div>' + d.results.map(m =>
                    '<div data-id="' + m.id + '" style="display:flex;gap:10px;padding:11px 14px;cursor:pointer;border-top:1px solid #f1f3f5;" onmouseover="this.style.background=\'#f4f8fa\'" onmouseout="this.style.background=\'\'">' +
                      '<img src="' + esc(m.avatar) + '" style="width:34px;height:34px;border-radius:50%;object-fit:cover;flex-shrink:0;" alt="">' +
                      '<div style="min-width:0;flex:1;"><div style="display:flex;justify-content:space-between;gap:8px;"><span style="font-size:13.5px;font-weight:600;color:#333;">' + esc(m.isMine ? 'You' : m.author) + '</span><span style="font-size:11.5px;color:#a3acb3;flex-shrink:0;">' + esc(m.date) + ', ' + esc(m.time) + '</span></div>' +
                      '<div style="font-size:13.5px;color:#525c69;margin-top:2px;line-height:1.4;overflow-wrap:anywhere;">' + mark(m.text, q) + '</div></div></div>').join('');
                body.querySelectorAll('[data-id]').forEach(el => el.onclick = () => jump(+el.dataset.id));
            } catch (e) { empty('fa-triangle-exclamation', 'Search failed. Try again.'); }
        }

        // scroll to a message; if it's older than what is loaded, load older pages until it shows up
        async function jump(id) {
            const area = document.getElementById(cfg.areaId);
            for (let i = 0; i < 60; i++) {
                const el = area.querySelector('[data-msg-id="' + id + '"]');
                if (el) {
                    el.scrollIntoView({ block: 'center', behavior: 'smooth' });
                    const b = el.querySelector('[class$="-bubble-bg"]') || el;
                    const old = b.style.boxShadow; b.style.transition = 'box-shadow .3s'; b.style.boxShadow = '0 0 0 4px #ffe45c';
                    setTimeout(() => { b.style.boxShadow = old; }, 1800);
                    return;
                }
                if (!cfg.hasMore()) break;
                await cfg.loadOlder();
                await new Promise(r => setTimeout(r, 80));
            }
            if (window.showToast) showToast('Could not find that message in the loaded history.', 'info');
        }

        input.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(run, 300); });
        input.addEventListener('keydown', e => { if (e.key === 'Enter') { clearTimeout(timer); run(); } if (e.key === 'Escape') close(); });
        clear.onclick = () => { input.value = ''; run(); input.focus(); };
        function open() { panel.style.display = 'flex'; dockSidePanel(right, panel, true); input.focus(); }
        function close() { panel.style.display = 'none'; dockSidePanel(right, panel, false); }
        $('[data-back]').onclick = close;

        return { toggle: () => (panel.style.display === 'none' ? open() : close()), close, reset: () => { input.value = ''; empty('fa-search', 'This view will show found messages.'); close(); } };
    }
    return { init };
})();

/* ── "About chat" side panel (Bitrix style): who, all links, files & media, shared tasks ── */
window.ChatAbout = (function () {
    const esc = s => String(s == null ? '' : s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    const card = 'background:#fff;border-radius:12px;padding:14px 16px;margin:0 10px 10px;';
    const rowBtn = 'display:flex;align-items:center;gap:12px;padding:9px 0;cursor:pointer;';
    const jumpTo = id => { const b = document.querySelector('[data-msg-id="' + id + '"]'); if (b) { b.scrollIntoView({ block: 'center', behavior: 'smooth' }); const bb = b.querySelector('[class$="-bubble-bg"]') || b; const o = bb.style.boxShadow; bb.style.transition = 'box-shadow .3s'; bb.style.boxShadow = '0 0 0 4px #ffe45c'; setTimeout(() => { bb.style.boxShadow = o; }, 1800); } };

    function init(cfg) {
        const right = document.getElementById(cfg.rightId);
        if (!right || right._caWired) return;
        right._caWired = true;
        if (getComputedStyle(right).position === 'static') right.style.position = 'relative';

        const panel = document.createElement('div');
        panel.setAttribute('data-side-panel', '1');
        panel.style.cssText = 'display:none;position:absolute;top:0;right:0;bottom:0;width:380px;max-width:100%;background:#f2f5f6;z-index:30;border-left:1px solid #e3e8ea;flex-direction:column;';
        right.appendChild(panel);
        let data = null, view = 'main', mem = null;

        const head = (title, back) => '<div style="display:flex;align-items:center;gap:10px;padding:14px 16px;background:#fff;border-bottom:1px solid #eef1f3;flex-shrink:0;">' +
            '<button type="button" data-x title="' + (back ? 'Back' : 'Close') + '" style="background:none;border:none;color:#7d8790;font-size:18px;cursor:pointer;padding:2px 6px;"><i class="fas fa-' + (back ? 'chevron-left' : 'xmark') + '"></i></button>' +
            '<span style="font-size:17px;font-weight:600;color:#333;">' + esc(title) + '</span></div>';
        const wrap = (title, inner, back) => { panel.innerHTML = head(title, back) + '<div style="flex:1;overflow-y:auto;padding:10px 0;">' + inner + '</div>'; panel.querySelector('[data-x]').onclick = back ? () => show('main') : close; };

        function main() {
            const d = data, media = d.media || [], links = d.links || [];
            const thumbs = media.slice(0, 6).map(m => m.type === 'img'
                ? '<img data-open="' + esc(m.url) + '" src="' + esc(m.url) + '" loading="lazy" style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:8px;cursor:zoom-in;display:block;" alt="">'
                : '<a href="' + esc(m.url) + '" target="_blank" style="display:flex;align-items:center;justify-content:center;aspect-ratio:1;border:1px solid #e3e6e9;border-radius:8px;color:#6b7680;font-size:22px;text-decoration:none;"><i class="fas fa-file"></i></a>').join('');
            const isGroup = d.type !== 'direct' && d.type !== 'notes';
            let h = '<div style="' + card + 'text-align:center;padding:20px 16px;">' +
                (d.avatar ? '<img src="' + esc(d.avatar) + '" style="width:90px;height:90px;border-radius:50%;object-fit:cover;margin-bottom:10px;" alt="">' : '<div style="width:90px;height:90px;border-radius:50%;background:#dfe9ec;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;font-size:34px;color:#8aa;"><i class="fas fa-' + (d.type === 'notes' ? 'bookmark' : 'users') + '"></i></div>') +
                '<div style="font-size:18px;font-weight:600;color:#333;">' + esc(d.name) + (d.type === 'group' && mem && mem.canManage ? ' <button type="button" data-rename title="Change the group name" style="border:none;background:none;color:#1a8fbf;cursor:pointer;font-size:14px;padding:2px 6px;"><i class="fas fa-pen"></i></button>' : '') + '</div>' +
                '<div style="font-size:13.5px;color:#7d8790;margin-top:2px;">' + esc(isGroup ? d.members + ' members' : (d.type === 'notes' ? 'Only you can see this chat' : (d.subtitle || 'Direct message'))) + '</div></div>';
            if (isGroup && mem) {
                const av = u => u.avatar ? '<img src="' + esc(u.avatar) + '" style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0;" alt="">'
                    : '<div style="width:36px;height:36px;border-radius:50%;background:#6366f1;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;flex-shrink:0;">' + esc((u.name || '?').charAt(0).toUpperCase()) + '</div>';
                h += '<div style="' + card + '"><div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">' +
                    '<span style="font-size:15.5px;font-weight:600;color:#333;">Members <span style="color:#a0aab1;font-weight:500;">' + mem.members.length + '</span></span>' +
                    (mem.canManage ? '<button type="button" data-add style="border:none;background:#e8f5fb;color:#1a8fbf;font-weight:600;font-size:13.5px;border-radius:16px;padding:6px 14px;cursor:pointer;"><i class="fas fa-user-plus" style="margin-right:6px;"></i>Add</button>' : '') + '</div>' +
                    mem.members.map(u => '<div style="display:flex;align-items:center;gap:10px;padding:7px 0;border-top:1px solid #f1f3f5;">' + av(u) +
                        '<div style="flex:1;min-width:0;"><div style="font-size:14.5px;color:#333;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + esc(u.name) + (u.id === mem.me ? ' <span style="color:#a0aab1;">(you)</span>' : '') + '</div>' +
                        ((u.position || u.admin) ? '<div style="font-size:12px;color:#a0aab1;">' + (u.admin ? '<span style="color:#1a8fbf;font-weight:600;">' + (u.creator ? 'Group creator' : 'Group admin') + '</span>' + (u.position ? ' · ' : '') : '') + esc(u.position || '') + '</div>' : '') + '</div>' +
                        (mem.canManage && !u.creator && u.id !== mem.me ? '<button type="button" data-adm="' + u.id + '" data-on="' + (u.admin ? 0 : 1) + '" title="' + (u.admin ? 'Take away admin' : 'Make admin of this group') + '" style="border:none;background:none;color:' + (u.admin ? '#1a8fbf' : '#c0c7cc') + ';font-size:15px;cursor:pointer;padding:4px 6px;"><i class="fas fa-user-shield"></i></button>' : '') +
                        (mem.canManage && u.id !== mem.me ? '<button type="button" data-rm="' + u.id + '" title="Remove from group" style="border:none;background:none;color:#c0c7cc;font-size:16px;cursor:pointer;padding:4px 6px;"><i class="fas fa-xmark"></i></button>' : '') + '</div>').join('') +
                    '<div data-leave style="border-top:1px solid #f1f3f5;margin-top:4px;padding:10px 0 2px;color:#e0483e;font-size:14.5px;font-weight:500;cursor:pointer;"><i class="fas fa-right-from-bracket" style="margin-right:8px;"></i>Leave group</div>' +
                    (mem.canManage ? '<div data-delgroup style="padding:8px 0 2px;color:#e0483e;font-size:14.5px;font-weight:500;cursor:pointer;"><i class="fas fa-trash" style="margin-right:8px;"></i>Delete group</div>' : '') + '</div>';
            }
            h += '<div style="' + card + '">' +
                '<div data-go="links" style="' + rowBtn + '"><i class="fas fa-link" style="color:#1a8fbf;width:20px;text-align:center;"></i><span style="flex:1;color:#1a8fbf;font-size:15px;font-weight:500;">All links</span><span style="background:#e4e9ec;color:#7d8790;border-radius:10px;font-size:12px;font-weight:600;padding:2px 9px;">' + (links.length >= 300 ? '300+' : links.length) + '</span></div></div>';
            h += '<div style="' + card + '"><div data-go="media" style="display:flex;align-items:center;justify-content:space-between;cursor:pointer;margin-bottom:10px;"><span style="font-size:15.5px;font-weight:600;color:#333;">Files and media <i class="fas fa-chevron-right" style="font-size:11px;color:#9aa5ad;margin-left:4px;"></i></span></div>' +
                (media.length ? '<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;">' + thumbs + '</div>' : '<div style="color:#a0aab1;font-size:14px;text-align:center;padding:14px 0;">No files or media yet.</div>') + '</div>';
            if (d.type === 'direct') {
                h += '<div style="' + card + '"><div style="font-size:15.5px;font-weight:600;color:#333;margin-bottom:8px;">Tasks</div>' +
                    ((d.tasks || []).length ? d.tasks.map(t => '<a href="/tasks/kanban?task=' + t.id + '" style="display:flex;align-items:center;gap:10px;padding:8px 0;text-decoration:none;color:#333;border-top:1px solid #f1f3f5;"><i class="far fa-square-check" style="color:#1a8fbf;"></i><span style="flex:1;min-width:0;font-size:14px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + esc(t.title) + '</span></a>').join('')
                        : '<div style="color:#a0aab1;font-size:14px;text-align:center;padding:10px 0;">There are no tasks.</div>') + '</div>';
            }
            wrap('About chat', h, false);
            panel.querySelectorAll('[data-add]').forEach(el => el.onclick = () => show('add'));
            panel.querySelectorAll('[data-rm]').forEach(el => el.onclick = () => removeMember(+el.dataset.rm));
            panel.querySelectorAll('[data-adm]').forEach(el => el.onclick = () => setAdmin(+el.dataset.adm, el.dataset.on === '1'));
            panel.querySelectorAll('[data-leave]').forEach(el => el.onclick = () => removeMember(mem.me));
            panel.querySelectorAll('[data-rename]').forEach(el => el.onclick = renameGroup);
            panel.querySelectorAll('[data-delgroup]').forEach(el => el.onclick = deleteGroup);
            panel.querySelectorAll('[data-go]').forEach(el => el.onclick = () => show(el.dataset.go));
            panel.querySelectorAll('[data-open]').forEach(el => el.onclick = () => openImg(el.dataset.open));
        }
        function openImg(url) {
            const imgs = (data.media || []).filter(m => m.type === 'img').map(m => m.url);
            if (window.registerGallery && imgs.length > 1) window.imgLightbox(window.registerGallery(imgs), Math.max(0, imgs.indexOf(url)));
            else window.imgLightbox(url, 0);
        }
        function linksView() {
            const L = data.links || [];
            wrap('All links', L.length ? L.map(l => '<div style="' + card + 'padding:10px 14px;"><a href="' + esc(l.url) + '" target="_blank" rel="noopener" style="color:#1a6fa8;font-size:14px;overflow-wrap:anywhere;text-decoration:none;">' + esc(l.url) + '</a>' +
                '<div data-m="' + l.messageId + '" style="font-size:12px;color:#a0aab1;margin-top:3px;cursor:pointer;">' + esc(l.author) + ' · ' + esc(l.date) + ' · show in chat</div></div>').join('') : '<div style="text-align:center;padding:60px;color:#a0aab1;">No links yet.</div>', true);
            panel.querySelectorAll('[data-m]').forEach(el => el.onclick = () => jumpTo(+el.dataset.m));
        }
        let mediaTab = null;
        function mediaView() {
            const M = data.media || [], imgs = M.filter(m => m.type === 'img'), files = M.filter(m => m.type === 'file');
            if (!mediaTab || (mediaTab === 'media' && !imgs.length && files.length)) mediaTab = imgs.length || !files.length ? 'media' : 'files';
            const tab = (k, label, n) => '<button type="button" data-tab="' + k + '" style="flex:1;border:none;cursor:pointer;padding:9px 0;font-size:14px;font-weight:600;border-radius:8px;' +
                (mediaTab === k ? 'background:#fff;color:#1a8fbf;box-shadow:0 1px 3px rgba(0,0,0,.12);' : 'background:transparent;color:#7d8790;') + '">' + label + ' <span style="font-weight:500;opacity:.7;">' + n + '</span></button>';
            let h = '<div style="display:flex;gap:4px;background:#e4e9ec;border-radius:10px;padding:4px;margin:0 10px 12px;">' + tab('media', 'Media', imgs.length) + tab('files', 'Files', files.length) + '</div>';
            if (mediaTab === 'media') {
                h += imgs.length ? '<div style="padding:0 10px 10px;display:grid;grid-template-columns:repeat(3,1fr);gap:6px;">' + imgs.map(m => '<img data-open="' + esc(m.url) + '" src="' + esc(m.url) + '" loading="lazy" title="' + esc(m.author + ' · ' + m.date) + '" style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:8px;cursor:zoom-in;display:block;" alt="">').join('') + '</div>'
                                 : '<div style="text-align:center;padding:60px;color:#a0aab1;">No photos yet.</div>';
            } else {
                h += files.length ? files.map(f => '<a href="' + esc(f.url) + '"' + (window.fileLinkAttrs ? fileLinkAttrs(f.url, f.name) : ' target="_blank"') + ' style="' + card + 'padding:10px 14px;display:flex;align-items:center;gap:12px;text-decoration:none;color:#333;"><i class="fas fa-file" style="color:#6b7680;font-size:20px;"></i><span style="min-width:0;flex:1;"><span style="display:block;font-size:14px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + esc(f.name) + '</span><span style="font-size:12px;color:#a0aab1;">' + esc(f.author) + ' · ' + esc(f.date) + '</span></span></a>').join('')
                                   : '<div style="text-align:center;padding:60px;color:#a0aab1;">No files yet.</div>';
            }
            wrap('Files and media', h, true);
            panel.querySelectorAll('[data-open]').forEach(el => el.onclick = () => openImg(el.dataset.open));
            panel.querySelectorAll('[data-tab]').forEach(el => el.onclick = () => { mediaTab = el.dataset.tab; mediaView(); });
        }
        const jsonHdr = { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF };
        async function loadMembers() {
            try { const r = await fetch(API_BASE + '/api/chat/convs/' + cfg.convId() + '/members', { headers: { 'Accept': 'application/json' } }); mem = r.ok ? await r.json() : null; } catch (e) { mem = null; }
            if (mem && data) { data.members = mem.members.length; const sub = document.getElementById('cp-rh-sub'); if (sub && /members$/.test(sub.textContent)) sub.textContent = mem.members.length + ' members'; }
        }
        async function setAdmin(uid, on) {
            const u = mem.members.find(m => m.id === uid);
            if (!confirm(on ? 'Make ' + (u ? u.name : 'this person') + ' an admin of this group? They will be able to add and remove people, rename and delete the group.' : 'Take away admin from ' + (u ? u.name : 'this person') + '?')) return;
            const r = await fetch(API_BASE + '/api/chat/convs/' + cfg.convId() + '/members/' + uid + '/admin', { method: 'PATCH', headers: jsonHdr, body: JSON.stringify({ admin: on }) });
            if (!r.ok) { if (window.showToast) showToast('Could not change that.'); return; }
            if (window.showToast) showToast(on ? 'Made admin.' : 'Admin removed.');
            await loadMembers(); show('main');
        }
        function renameGroup() {
            const box = panel.querySelector('[data-rename]').parentNode;
            box.innerHTML = '<input data-nm type="text" maxlength="255" value="' + esc(data.name) + '" style="width:80%;box-sizing:border-box;border:1px solid #1a8fbf;border-radius:8px;padding:7px 10px;font-size:16px;text-align:center;outline:none;">' +
                ' <button type="button" data-nmsave style="border:none;background:#1a8fbf;color:#fff;border-radius:8px;padding:7px 12px;font-weight:600;cursor:pointer;">Save</button>';
            const inp = box.querySelector('[data-nm]'); inp.focus(); inp.select();
            const save = async () => {
                const name = inp.value.trim();
                if (!name || name === data.name) { show('main'); return; }
                const r = await fetch(API_BASE + '/api/chat/convs/' + cfg.convId() + '/name', { method: 'PATCH', headers: jsonHdr, body: JSON.stringify({ name }) });
                if (!r.ok) { if (window.showToast) showToast('Could not change the name.'); return; }
                data.name = name;
                ['cp-rh-name'].forEach(i => { const el = document.getElementById(i); if (el) el.textContent = name; });
                if (window.cpLoad) cpLoad(); if (window.chatLoadConvs) chatLoadConvs();
                if (window.showToast) showToast('Name changed.');
                show('main');
            };
            box.querySelector('[data-nmsave]').onclick = save;
            inp.onkeydown = e => { if (e.key === 'Enter') save(); else if (e.key === 'Escape') show('main'); };
        }
        async function deleteGroup() {
            if (!confirm('Delete the group "' + data.name + '" and all its messages for everyone? This cannot be undone.')) return;
            const r = await fetch(API_BASE + '/api/chat/convs/' + cfg.convId(), { method: 'DELETE', headers: jsonHdr });
            if (!r.ok) { if (window.showToast) showToast('Could not delete the group.'); return; }
            location.reload();
        }
        async function removeMember(uid) {
            const self = uid === mem.me, u = mem.members.find(m => m.id === uid);
            if (!confirm(self ? 'Leave this group?' : 'Remove ' + (u ? u.name : 'this person') + ' from the group?')) return;
            const r = await fetch(API_BASE + '/api/chat/convs/' + cfg.convId() + '/members/' + uid, { method: 'DELETE', headers: jsonHdr });
            if (!r.ok) { if (window.showToast) showToast('Could not do that.'); return; }
            if (self) { location.reload(); return; }
            if (window.showToast) showToast('Removed.');
            await loadMembers(); show('main');
        }
        function addView() {
            const C = (mem && mem.candidates) || [];
            const av = u => u.avatar ? '<img src="' + esc(u.avatar) + '" style="width:34px;height:34px;border-radius:50%;object-fit:cover;flex-shrink:0;" alt="">' : '<div style="width:34px;height:34px;border-radius:50%;background:#6366f1;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;flex-shrink:0;">' + esc((u.name || '?').charAt(0).toUpperCase()) + '</div>';
            const h = '<div style="padding:0 10px 8px;"><input data-q type="text" placeholder="Search people…" style="width:100%;box-sizing:border-box;border:1px solid #dfe3e6;border-radius:10px;padding:9px 12px;font-size:14px;outline:none;background:#fff;"></div>' +
                (C.length ? '<div data-list>' + C.map(u => '<label data-n="' + esc(u.name.toLowerCase()) + '" style="' + card + 'padding:9px 14px;display:flex;align-items:center;gap:12px;cursor:pointer;"><input type="checkbox" value="' + u.id + '" style="width:17px;height:17px;flex-shrink:0;">' + av(u) +
                    '<span style="flex:1;min-width:0;"><span style="display:block;font-size:14.5px;color:#333;">' + esc(u.name) + '</span>' + (u.position ? '<span style="display:block;font-size:12px;color:#a0aab1;">' + esc(u.position) + '</span>' : '') + '</span></label>').join('') + '</div>'
                    : '<div style="text-align:center;padding:50px 20px;color:#a0aab1;">Everyone is already in this group.</div>') +
                (C.length ? '<div style="padding:6px 10px 14px;"><button type="button" data-do style="width:100%;border:none;background:#1a8fbf;color:#fff;font-weight:600;font-size:15px;border-radius:10px;padding:11px;cursor:pointer;">Add to group</button></div>' : '');
            wrap('Add people', h, true);
            const q = panel.querySelector('[data-q]');
            if (q) q.oninput = () => panel.querySelectorAll('[data-n]').forEach(l => { l.style.display = !q.value.trim() || l.dataset.n.includes(q.value.trim().toLowerCase()) ? 'flex' : 'none'; });
            const go = panel.querySelector('[data-do]');
            if (go) go.onclick = async () => {
                const ids = [...panel.querySelectorAll('[data-list] input:checked')].map(i => +i.value);
                if (!ids.length) { if (window.showToast) showToast('Pick at least one person.'); return; }
                go.disabled = true; go.style.opacity = '.6';
                const r = await fetch(API_BASE + '/api/chat/convs/' + cfg.convId() + '/members', { method: 'POST', headers: jsonHdr, body: JSON.stringify({ user_ids: ids }) });
                if (!r.ok) { go.disabled = false; go.style.opacity = '1'; if (window.showToast) showToast('Could not add them.'); return; }
                if (window.showToast) showToast('Added.');
                await loadMembers(); show('main');
            };
        }
        function show(v) { if (v === 'main') mediaTab = null; view = v; ({ main, links: linksView, media: mediaView, add: addView })[v](); }

        async function open() {
            panel.style.display = 'flex'; dockSidePanel(right, panel, true);
            panel.innerHTML = '<div style="padding:60px;text-align:center;color:#9aa5ad;"><i class="fas fa-spinner fa-spin"></i></div>';
            const id = cfg.convId(); if (!id) return;
            try { const r = await fetch(API_BASE + '/api/chat/convs/' + id + '/about'); data = await r.json(); mem = null; if (data.type === 'group') await loadMembers(); show('main'); }
            catch (e) { wrap('About chat', '<div style="text-align:center;padding:60px;color:#a0aab1;">Could not load. Try again.</div>', false); }
        }
        function close() { panel.style.display = 'none'; dockSidePanel(right, panel, false); }
        return { toggle: () => (panel.style.display === 'none' ? open() : close()), close, reset: close };
    }
    return { init };
})();

/* ── Message actions, Bitrix style: reaction picker, reaction pills, "…" menu (forward / create task) ── */
window.MsgUX = (function () {
    const esc = s => String(s == null ? '' : s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    const QUICK = ['👍', '😂', '❤️', '😐', '🔥', '😢'];
    const MORE  = ['😀', '😍', '😮', '😡', '🎉', '🙏', '👏', '💯', '🤝', '👀', '✅', '❌'];

    // employee avatars for the reaction pills (loaded once, best effort)
    let avatars = null;
    function loadAvatars() {
        if (avatars) return;
        avatars = {};
        fetch(API_BASE + '/api/employees-list', { headers: { 'Accept': 'application/json' } }).then(r => r.json())
            .then(list => { (Array.isArray(list) ? list : []).forEach(u => { avatars[u.id] = u.avatar || u.avatar_url || ''; }); }).catch(() => {});
    }

    const likeGlyph = '<i class="fas fa-thumbs-up" style="font-size:13px;"></i>';
    const glyph = e => e === '👍'
        ? '<span style="width:22px;height:22px;border-radius:50%;background:#1f9df0;color:#fff;display:inline-flex;align-items:center;justify-content:center;">' + likeGlyph + '</span>'
        : '<span style="font-size:17px;line-height:1;">' + esc(e) + '</span>';

    // pills under a message: [emoji + avatars], click toggles that reaction
    function pills(reactions, myId, fnName, msgId) {
        if (!reactions) return '';
        loadAvatars();
        return Object.entries(reactions).filter(([, ids]) => (ids || []).length).map(([emoji, ids]) => {
            const mine = (ids || []).includes(myId);
            const av = ids.slice(0, 2).map(id => avatars && avatars[id]
                ? '<img src="' + esc(avatars[id]) + '" style="flex:0 0 20px;width:20px;height:20px;min-width:20px;max-width:none;box-sizing:border-box;border-radius:50%;object-fit:cover;border:1.5px solid #fff;margin-left:-6px;" alt="">' : '').join('');
            const more = ids.length > 2 ? '<span style="font-size:11px;font-weight:700;margin-left:4px;">' + ids.length + '</span>' : (!av ? '<span style="font-size:11px;font-weight:700;margin-left:2px;">' + ids.length + '</span>' : '');
            return '<span onclick="' + fnName + '(event,null,' + msgId + ',\'' + emoji + '\')" title="' + (mine ? 'Remove your reaction' : 'React too') + '" style="display:inline-flex;align-items:center;gap:6px;padding:3px 9px 3px 5px;border-radius:16px;cursor:pointer;user-select:none;background:' + (mine ? '#35b8f5' : '#5cc4f7') + ';color:#fff;">' +
                glyph(emoji).replace('#1f9df0', '#fff').replace('color:#fff', 'color:#1f9df0') + '<span style="display:inline-flex;align-items:center;padding-left:6px;">' + av + more + '</span></span>';
        }).join('');
    }

    // ── picker popover ──
    let pop = null;
    function closePicker() { if (pop) { pop.remove(); pop = null; } document.removeEventListener('mousedown', outside, true); }
    function outside(e) { if (pop && !pop.contains(e.target)) closePicker(); }
    function openPicker(anchor, onPick) {
        closePicker();
        pop = document.createElement('div');
        pop.style.cssText = 'position:fixed;z-index:100002;background:#fff;border-radius:26px;box-shadow:0 8px 30px rgba(0,0,0,.28);padding:8px 10px;display:flex;flex-direction:column;gap:6px;';
        const row = QUICK.map(e => '<button type="button" data-e="' + e + '" style="width:44px;height:44px;border-radius:50%;border:none;background:' + (e === '👍' ? '#1f9df0' : 'transparent') + ';cursor:pointer;font-size:26px;line-height:1;display:flex;align-items:center;justify-content:center;color:#fff;transition:transform .1s;" onmouseover="this.style.transform=\'scale(1.18)\'" onmouseout="this.style.transform=\'\'">' + (e === '👍' ? '<i class="fas fa-thumbs-up" style="font-size:20px;"></i>' : e) + '</button>').join('') +
            '<button type="button" data-more style="width:44px;height:44px;border-radius:50%;border:none;background:#eef2f4;color:#7d8790;cursor:pointer;font-size:14px;"><i class="fas fa-chevron-down"></i></button>';
        pop.innerHTML = '<div style="display:flex;gap:4px;align-items:center;">' + row + '</div><div data-grid style="display:none;flex-wrap:wrap;gap:2px;max-width:340px;">' +
            MORE.map(e => '<button type="button" data-e="' + e + '" style="width:44px;height:44px;border:none;background:transparent;font-size:24px;cursor:pointer;border-radius:10px;">' + e + '</button>').join('') + '</div>';
        document.body.appendChild(pop);
        const r = anchor.getBoundingClientRect(), w = pop.offsetWidth, h = pop.offsetHeight;
        let x = Math.min(Math.max(8, r.left + r.width / 2 - w / 2), window.innerWidth - w - 8);
        let y = r.top - h - 8; if (y < 8) y = r.bottom + 8;
        pop.style.left = x + 'px'; pop.style.top = y + 'px';
        pop.querySelectorAll('[data-e]').forEach(b => b.onclick = () => { const e = b.dataset.e; closePicker(); onPick(e); });
        pop.querySelector('[data-more]').onclick = function () { const g = pop.querySelector('[data-grid]'); g.style.display = g.style.display === 'none' ? 'flex' : 'none'; };
        setTimeout(() => document.addEventListener('mousedown', outside, true), 0);
    }
    // like button on a message → picker → the page's own react function
    function pick(e, btn, prefix, msgId) {
        if (e) e.stopPropagation();
        openPicker(btn, emoji => window[prefix + 'LikeClick'](null, null, msgId, emoji));
    }

    // ── forward ──
    function forward(rawText, convs, currentId) {
        const old = document.getElementById('fwd-modal'); if (old) old.remove();
        const ov = document.createElement('div');
        ov.id = 'fwd-modal';
        ov.style.cssText = 'position:fixed;inset:0;z-index:100003;background:rgba(15,23,42,.4);display:flex;align-items:center;justify-content:center;';
        ov.innerHTML = '<div style="width:420px;max-width:92vw;max-height:80vh;background:#fff;border-radius:14px;box-shadow:0 12px 40px rgba(0,0,0,.3);display:flex;flex-direction:column;overflow:hidden;">' +
            '<div style="display:flex;align-items:center;justify-content:space-between;padding:18px 20px 10px;"><span style="font-size:18px;font-weight:600;color:#333;">Forward to…</span><button type="button" data-x style="background:none;border:none;font-size:22px;color:#9aa5ad;cursor:pointer;">&times;</button></div>' +
            '<div style="padding:0 16px 8px;"><input data-q type="text" placeholder="Find employee or chat" style="width:100%;border:1.5px solid #dfe5e8;border-radius:20px;padding:9px 14px;font-size:14px;outline:none;box-sizing:border-box;"></div>' +
            '<div data-list style="overflow-y:auto;padding:4px 8px 12px;"></div></div>';
        document.body.appendChild(ov);
        const list = ov.querySelector('[data-list]');
        const draw = q => { list.innerHTML = convs.filter(c => (c.name || '').toLowerCase().includes((q || '').toLowerCase())).map(c =>
            '<div data-id="' + c.id + '" style="display:flex;align-items:center;gap:12px;padding:8px 12px;border-radius:10px;cursor:pointer;" onmouseover="this.style.background=\'#f1f6f8\'" onmouseout="this.style.background=\'\'">' +
            (window.convAvatar ? window.convAvatar(c, 38, true) : '') + '<span style="font-size:14.5px;color:#333;">' + esc(c.name) + (c.id === currentId ? ' <span style="color:#a0aab1;font-size:12px;">(this chat)</span>' : '') + '</span></div>').join('') || '<div style="padding:24px;text-align:center;color:#a0aab1;">No chats found.</div>';
            list.querySelectorAll('[data-id]').forEach(el => el.onclick = async () => {
                const id = +el.dataset.id;
                el.style.opacity = '.5';
                try {
                    // The CSRF header is required: without it Laravel answers 419 and the forward silently "failed".
                    const csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
                    const r = await fetch(API_BASE + '/api/chat/convs/' + id + '/send', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }, body: JSON.stringify({ content: rawText }) });
                    const d = await r.json().catch(() => ({}));
                    ov.remove();
                    const why = d.errors && d.errors.content ? d.errors.content[0] : (d.error || '');
                    if (r.ok && d.ok) { if (window.showToast) showToast('Message forwarded.', 'success'); }
                    else if (window.showToast) showToast('Could not forward the message' + (why ? ': ' + why : '.'));
                } catch (e) { ov.remove(); if (window.showToast) showToast('Could not forward the message.'); }
            }); };
        draw('');
        ov.querySelector('[data-q]').oninput = e => draw(e.target.value);
        ov.querySelector('[data-x]').onclick = () => ov.remove();
        ov.addEventListener('mousedown', e => { if (e.target === ov) ov.remove(); });
        setTimeout(() => ov.querySelector('[data-q]').focus(), 30);
    }

    // ── create task from a message ──
    function task(rawText) {
        const plain = String(rawText || '').replace(/\[img\].*?\[\/img\]/gs, '').replace(/\[file name="([^"]*)"\].*?\[\/file\]/gs, '$1').replace(/\[voice[^\]]*\].*?\[\/voice\]/gs, '').trim();
        const title = (plain.split('\n')[0] || 'New task').slice(0, 120);
        if (window.openTaskModal && document.getElementById('nt-overlay')) { fillTask(title, plain); return; }
        location.href = '/tasks/kanban?newtask=1&title=' + encodeURIComponent(title) + '&desc=' + encodeURIComponent(plain.slice(0, 4000));
    }
    function fillTask(title, desc) {
        openTaskModal();
        setTimeout(() => { const t = document.getElementById('nt-title-input'), d = document.getElementById('nt-desc-ta'); if (t) t.value = title; if (d) d.value = desc; if (window.ntSaveDraft) ntSaveDraft(); }, 120);
    }

    // ── "Download all" for several attachments of one comment / message ──
    const upl = raw => { const out = []; String(raw || '').replace(/\[img\](.*?)\[\/img\]/gs, (m, u) => out.push(u)); String(raw || '').replace(/\[file name="[^"]*"\](.*?)\[\/file\]/gs, (m, u) => out.push(u)); return out.filter(u => /\/uploads\//.test(u)); };
    function postZip(urls, name) {
        const f = document.createElement('form');
        f.method = 'POST'; f.action = '/api/download-zip'; f.style.display = 'none';
        const add = (k, v) => { const i = document.createElement('input'); i.type = 'hidden'; i.name = k; i.value = v; f.appendChild(i); };
        add('_token', (document.querySelector('meta[name="csrf-token"]') || {}).content || '');
        add('name', name || 'attachments');
        urls.forEach(u => add('urls[]', u));
        document.body.appendChild(f); f.submit(); setTimeout(() => f.remove(), 3000);
    }
    const linkStyle = 'display:inline-flex;align-items:center;gap:6px;margin-top:6px;font-size:12.5px;color:#1a6fa8;text-decoration:none;cursor:pointer;font-weight:500;';
    // from message text (tags) — returns '' when there are fewer than two attachments
    function dlAllHtml(raw) {
        const urls = upl(raw); if (urls.length < 2) return '';
        return '<a href="#" onclick="MsgUX.downloadAll(this);return false;" data-urls="' + esc(JSON.stringify(urls)) + '" style="' + linkStyle + '"><i class="fas fa-file-zipper"></i>Download all (' + urls.length + ')</a>';
    }
    // from a list of file objects ({downloadUrl}) — used by task comments
    function dlAllFiles(files) {
        const urls = (files || []).map(f => f.downloadUrl || f.url).filter(u => u && /\/uploads\//.test(u)); if (urls.length < 2) return '';
        return '<a href="#" onclick="MsgUX.downloadAll(this);return false;" data-urls="' + esc(JSON.stringify(urls)) + '" style="' + linkStyle + '"><i class="fas fa-file-zipper"></i>Download all (' + urls.length + ')</a>';
    }
    function downloadAll(el) { try { postZip(JSON.parse(el.dataset.urls), 'attachments'); } catch (e) {} }

    // ── Highlight @mentions typed via our own autocomplete: plain "@Full Name" text (not Bitrix's
    // [USER=id]Name[/USER] bbcode, which the older render paths already colour on their own). ──
    let mentionNames = null, mentionRe = null;
    function loadMentionNames() {
        if (mentionNames) return;
        mentionNames = [];
        fetch(API_BASE + '/api/employees-list', { headers: { 'Accept': 'application/json' } }).then(r => r.json())
            .then(list => {
                mentionNames = (Array.isArray(list) ? list : []).map(u => u.name).filter(Boolean).sort((a, b) => b.length - a.length);
                mentionRe = mentionNames.length
                    ? new RegExp('@(' + mentionNames.map(n => n.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')).join('|') + ')(?=\\s|$|[.,!?:;])', 'g')
                    : null;
            }).catch(() => {});
    }
    function highlightMentions(text) {
        loadMentionNames();   // deferred (not called at module-load time): API_BASE isn't declared yet that early in this script
        if (!mentionRe) return text;
        return String(text || '').replace(mentionRe, '<span style="color:#1a73e8;font-weight:600;">@$1</span>');
    }

    return { pills, pick, openPicker, forward, task, fillTask, dlAllHtml, dlAllFiles, downloadAll, highlightMentions };
})();

/* ── CSRF self-healing: a stale token (login in another tab, long-idle tab) no longer breaks actions ── */
(function () {
    const orig = window.fetch.bind(window);
    const meta = document.querySelector('meta[name="csrf-token"]');
    let tok = (meta && meta.content) || '', expiredShown = false;

    function expired() {
        if (expiredShown) return; expiredShown = true;
        if (window.showToast) showToast('Your session has expired — please log in again.');
        setTimeout(function () { location.href = '/login'; }, 1800);
    }
    async function refresh() {
        try {
            const r = await orig('/csrf-token', { credentials: 'same-origin', headers: { 'Accept': 'application/json' }, cache: 'no-store' });
            if (!r.ok) return null;
            const d = await r.json();
            if (!d.auth) { expired(); return null; }
            tok = d.token;
            if (meta) meta.content = tok;
            document.querySelectorAll('input[name="_token"]').forEach(function (i) { i.value = tok; });
            return d;
        } catch (e) { return null; }
    }
    window.fetch = function (input, init) {
        init = init || {};
        const method = String(init.method || (input && input.method) || 'GET').toUpperCase();
        const url = typeof input === 'string' ? input : ((input && input.url) || '');
        const same = url.charAt(0) === '/' || url.indexOf(location.origin) === 0;
        if (!same || method === 'GET' || method === 'HEAD' || (input && typeof input !== 'string')) return orig(input, init);
        const send = function () {
            const i2 = Object.assign({}, init), h = new Headers(init.headers || {});
            if (tok) h.set('X-CSRF-TOKEN', tok);
            i2.headers = h;
            if (i2.body instanceof FormData && i2.body.has('_token')) i2.body.set('_token', tok);
            return orig(input, i2);
        };
        return send().then(async function (res) {
            if (res.status !== 419) return res;
            const d = await refresh();
            return d ? send() : res;
        });
    };
    setInterval(refresh, 10 * 60 * 1000);
    document.addEventListener('visibilitychange', function () { if (!document.hidden) refresh(); });
})();

const CSRF     = document.querySelector('meta[name="csrf-token"]')?.content || '';
const API_BASE = '{{ url("") }}';

function notifToggle() {
    notifIsOpen ? notifClose() : notifOpen();
}
function notifOpen() {
    notifIsOpen = true;
    const p = document.getElementById('notif-panel');
    p.style.display = 'flex';
    // re-trigger animation
    p.style.animation = 'none';
    void p.offsetWidth;
    p.style.animation = 'notifSlide .18s ease';
    notifLoad();
}
function notifClose() {
    notifIsOpen = false;
    document.getElementById('notif-panel').style.display = 'none';
}

async function notifLoad() {
    try {
        const res  = await fetch(API_BASE + '/api/notifications');
        const data = await res.json();
        notifRender(data.notifications || []);
        notifUpdateBadge(data.unread_count || 0);
    } catch(e) {
        document.getElementById('notif-list').innerHTML =
            '<div style="padding:30px;text-align:center;color:#ef4444;font-size:12px;">Failed to load</div>';
    }
}

function notifRender(list) {
    const el = document.getElementById('notif-list');
    if (!list.length) {
        el.innerHTML = '<div style="padding:48px 20px;text-align:center;"><i class="fas fa-bell-slash" style="font-size:28px;color:#e2e8f0;display:block;margin-bottom:10px;"></i><span style="font-size:13px;color:#9ca3af;">No notifications yet</span></div>';
        return;
    }
    el.innerHTML = list.map(n => {
        const unread = !n.read_at;
        const avatar = n.actor
            ? `<img src="${n.actor.avatar}" style="width:38px;height:38px;border-radius:50%;object-fit:cover;flex-shrink:0;">`
            : `<div style="width:38px;height:38px;border-radius:50%;background:#e5e7eb;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-bell" style="font-size:14px;color:#9ca3af;"></i></div>`;
        const typeIcon = notifTypeIcon(n.type);
        const timeStr  = notifTimeAgo(n.created_at);
        return `
        <div class="notif-item${unread ? ' unread' : ''}" onclick="notifClick(${n.id}, ${n.task_id || 'null'})">
            <div style="position:relative;flex-shrink:0;">
                ${avatar}
                <div style="position:absolute;bottom:-1px;right:-3px;">${typeIcon}</div>
            </div>
            <div style="flex:1;min-width:0;">
                <p style="margin:0 0 3px;font-size:13px;color:#111827;line-height:1.45;${unread ? 'font-weight:600;' : 'font-weight:400;'}">${escHtml(n.message)}</p>
                <p style="margin:0;font-size:11px;color:#9ca3af;">${timeStr}</p>
            </div>
            ${unread ? '<div style="width:8px;height:8px;border-radius:50%;background:#0ea5e9;flex-shrink:0;margin-top:4px;"></div>' : ''}
        </div>`;
    }).join('');
}

function notifTypeIcon(type) {
    const map = {
        task_assigned:    {icon:'fa-user-check',    bg:'#dbeafe',col:'#2563eb'},
        task_comment:     {icon:'fa-comment-dots',  bg:'#dcfce7',col:'#16a34a'},
        task_status:      {icon:'fa-arrows-rotate', bg:'#fef9c3',col:'#ca8a04'},
        task_participant: {icon:'fa-users',          bg:'#ede9fe',col:'#7c3aed'},
        task_observer:    {icon:'fa-eye',            bg:'#f0fdf4',col:'#15803d'},
        task_owner:       {icon:'fa-user-shield',    bg:'#fef3c7',col:'#b45309'},
        task_deadline:    {icon:'fa-calendar-days', bg:'#fff1f2',col:'#be123c'},
    };
    const t = map[type] || {icon:'fa-bell',bg:'#f1f5f9',col:'#475569'};
    return `<div style="width:18px;height:18px;border-radius:50%;background:${t.bg};display:flex;align-items:center;justify-content:center;border:2px solid #fff;"><i class="fas ${t.icon}" style="font-size:7px;color:${t.col};"></i></div>`;
}

async function notifClick(id, taskId) {
    // Mark as read
    await fetch(`/api/notifications/${id}/read`, { method:'POST', headers:{'X-CSRF-TOKEN':CSRF} });
    // Navigate to task
    if (taskId) {
        const currentUrl = new URL(location.href);
        currentUrl.searchParams.set('task', taskId);
        // If tpOpen exists on this page, use it; otherwise navigate
        if (typeof tpOpen === 'function') {
            notifClose();
            tpOpen('local', taskId);
        } else {
            location.href = '/tasks?' + currentUrl.searchParams.toString();
        }
    }
    notifLoad();
}

async function notifMarkAllRead() {
    await fetch(API_BASE + '/api/notifications/read-all', { method:'POST', headers:{'X-CSRF-TOKEN':CSRF} });
    notifLoad();
}

function notifUpdateBadge(count) {
    const badge = document.getElementById('notif-badge');
    if (count > 0) {
        badge.style.display = 'flex';
        badge.textContent = count > 9 ? '9+' : count;
    } else {
        badge.style.display = 'none';
    }
}

function notifTimeAgo(isoStr) {
    const diff = Math.floor((Date.now() - new Date(isoStr)) / 1000);
    if (diff < 60)   return 'just now';
    if (diff < 3600) return Math.floor(diff/60) + 'm ago';
    if (diff < 86400)return Math.floor(diff/3600) + 'h ago';
    return Math.floor(diff/86400) + 'd ago';
}

function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function notifPlaySound() {
    if (window.NOTIFY_PREFS && !window.NOTIFY_PREFS.tasks_sound) return;
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const t = ctx.currentTime;
        [[659,0,0.2],[784,0.13,0.18],[1047,0.26,0.16]].forEach(([freq,delay,vol]) => {
            const osc = ctx.createOscillator(), gain = ctx.createGain();
            osc.connect(gain); gain.connect(ctx.destination);
            osc.type = 'sine'; osc.frequency.value = freq;
            gain.gain.setValueAtTime(0, t+delay);
            gain.gain.linearRampToValueAtTime(vol, t+delay+0.012);
            gain.gain.exponentialRampToValueAtTime(0.001, t+delay+0.55);
            osc.start(t+delay); osc.stop(t+delay+0.6);
        });
    } catch(e) {}
}
function chatPlaySound() {
    if (window.NOTIFY_PREFS && !window.NOTIFY_PREFS.messages_sound) return;
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const t = ctx.currentTime;
        [[440,0,0.15],[587,0.12,0.12]].forEach(([freq,delay,vol]) => {
            const osc = ctx.createOscillator(), gain = ctx.createGain();
            osc.connect(gain); gain.connect(ctx.destination);
            osc.type = 'sine'; osc.frequency.value = freq;
            gain.gain.setValueAtTime(0, t+delay);
            gain.gain.linearRampToValueAtTime(vol, t+delay+0.01);
            gain.gain.exponentialRampToValueAtTime(0.001, t+delay+0.5);
            osc.start(t+delay); osc.stop(t+delay+0.55);
        });
    } catch(e) {}
}

// Poll every 30s for badge count
async function notifPoll() {
    try {
        const res   = await fetch(API_BASE + '/api/notifications');
        const data  = await res.json();
        const count = data.unread_count || 0;
        // Play sound + animate badge when new notifications arrive (unless task notifications
        // are turned off — the badge count itself still updates below either way, this is just
        // the proactive "hey, something happened" alert).
        if (_notifPrevCount !== -1 && count > _notifPrevCount && (!window.NOTIFY_PREFS || window.NOTIFY_PREFS.tasks)) {
            notifPlaySound();
            const badge = document.getElementById('notif-badge');
            if (badge) {
                badge.style.transform = 'scale(1.5)';
                setTimeout(() => { badge.style.transform = 'scale(1)'; }, 300);
            }
            // Refresh kanban cards so new unseen badges appear without page reload
            if (typeof kbAjaxFilter === 'function') setTimeout(kbAjaxFilter, 500);
        }
        _notifPrevCount = count;
        notifUpdateBadge(count);
        if (notifIsOpen) notifRender(data.notifications || []);
    } catch(e) {}
}
function notifSchedulePoll() {
    clearTimeout(notifPollTimer);
    notifPollTimer = setTimeout(() => {
        notifSchedulePoll(); // schedule next immediately (don't wait for response)
        if (window.Realtime && Realtime.skip('notif', 12)) return;   // pushed instantly while the socket is up
        notifPoll();
    }, document.hidden ? 60000 : 5000);
}
document.addEventListener('DOMContentLoaded', () => {
    notifPoll();
    notifSchedulePoll();
    // Background conv-list refresh — keeps unread counts fresh when panel is closed.
    // Uses a separate lightweight call instead of full chatPoll to avoid racing the
    // 5-second message-poll timer that chatOpen() starts.
    setInterval(() => { if (window.Realtime && Realtime.skip('convsBg', 4)) return; chatLoadConvs(); }, 15000);
});
document.addEventListener('visibilitychange', () => {
    clearTimeout(notifPollTimer);
    if (!document.hidden) notifPoll(); // immediate poll when tab becomes active
    notifSchedulePoll();
});

// Close panel when clicking outside
document.addEventListener('click', function(e) {
    if (!notifIsOpen) return;
    const btn   = document.getElementById('notif-btn');
    const panel = document.getElementById('notif-panel');
    if (!btn.contains(e.target) && !panel.contains(e.target)) notifClose();
});
</script>

{{-- ─── Global Delete Confirmation Popup ─── --}}
<div id="app-del-overlay"
     onclick="if(event.target===this)appDelCancel()"
     style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,23,42,.52);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);align-items:center;justify-content:center;">
    <div id="app-del-card"
         style="background:#fff;border-radius:20px;width:360px;max-width:calc(100vw - 40px);box-shadow:0 28px 70px rgba(0,0,0,.22),0 0 0 1px rgba(0,0,0,.04);transform:scale(.93) translateY(12px);opacity:0;transition:transform .22s cubic-bezier(.34,1.38,.64,1),opacity .18s ease;overflow:hidden;">

        {{-- Body --}}
        <div style="padding:32px 28px 24px;text-align:center;">
            <div style="width:60px;height:60px;border-radius:16px;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;box-shadow:0 4px 14px rgba(239,68,68,.18);">
                <i class="fas fa-trash-alt" style="font-size:22px;color:#ef4444;"></i>
            </div>
            <div id="app-del-title" style="font-size:16px;font-weight:700;color:#111827;margin-bottom:8px;letter-spacing:-.01em;">Delete Task</div>
            <div style="font-size:13.5px;color:#6b7280;line-height:1.65;">
                <span id="app-del-text">Are you sure you want to delete this task?</span>
                <span id="app-del-note" style="display:block;margin-top:3px;font-weight:600;color:#374151;">It moves to Trash — the task owner or an admin can restore it.</span>
            </div>
        </div>

        {{-- Divider --}}
        <div style="height:1px;background:#f1f5f9;margin:0 28px;"></div>

        {{-- Buttons --}}
        <div style="display:flex;gap:10px;padding:20px 28px 24px;">
            <button onclick="appDelCancel()"
                    style="flex:1;padding:10px 0;border:1.5px solid #e2e8f0;background:#f8fafc;color:#374151;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;transition:all .15s;font-family:inherit;"
                    onmouseover="this.style.borderColor='#94a3b8';this.style.background='#f1f5f9'"
                    onmouseout="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                Cancel
            </button>
            <button id="app-del-btn" onclick="appDelExecute(this)"
                    style="flex:1;padding:10px 0;background:linear-gradient(135deg,#ef4444,#dc2626);border:none;color:#fff;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;transition:opacity .15s;font-family:inherit;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(239,68,68,.3);"
                    onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
                <i class="fas fa-trash-alt" style="font-size:10px;"></i>Delete
            </button>
        </div>
    </div>
</div>

<script>
var _appDelUrl = null, _appDelCb = null;

// opts (optional) re-words the dialog for something other than a task: {title, text, note}
window.appDeleteConfirm = function(url, cb, opts) {
    _appDelUrl = url; _appDelCb = cb || null;
    opts = opts || {};
    document.getElementById('app-del-title').textContent = opts.title || 'Delete Task';
    document.getElementById('app-del-text').textContent  = opts.text  || 'Are you sure you want to delete this task?';
    document.getElementById('app-del-note').textContent  = opts.note  || 'It moves to Trash — the task owner or an admin can restore it.';
    var ov   = document.getElementById('app-del-overlay');
    var card = document.getElementById('app-del-card');
    var btn  = document.getElementById('app-del-btn');
    btn.innerHTML = '<i class="fas fa-trash-alt" style="font-size:10px;"></i>Delete';
    btn.disabled  = false; btn.style.opacity = '1';
    ov.style.display = 'flex';
    requestAnimationFrame(function(){ requestAnimationFrame(function(){
        card.style.transform = 'scale(1) translateY(0)';
        card.style.opacity   = '1';
    }); });
};

window.appDelCancel = function() {
    var card = document.getElementById('app-del-card');
    card.style.transform = 'scale(.93) translateY(12px)';
    card.style.opacity   = '0';
    setTimeout(function(){ document.getElementById('app-del-overlay').style.display = 'none'; }, 200);
};

window.appDelExecute = function(btn) {
    if (!_appDelUrl) return;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin" style="font-size:11px;"></i>&nbsp;Deleting…';
    btn.disabled  = true;
    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    fetch(_appDelUrl, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/x-www-form-urlencoded'},
        body: '_method=DELETE'
    }).then(function(res) {
        appDelCancel();
        if (res && res.status === 403) {
            if (window.showToast) showToast(_appDelUrl && _appDelUrl.indexOf('/comments/') > -1 ? 'Only the author or an admin can delete this comment.' : 'Only the task owner or an admin can delete this.');
            btn.innerHTML = '<i class="fas fa-trash-alt" style="font-size:10px;"></i>Delete'; btn.disabled = false;
            return;
        }
        if (_appDelCb) { _appDelCb(); }
        else { setTimeout(function(){ location.reload(); }, 200); }
    }).catch(function() {
        btn.innerHTML = '<i class="fas fa-trash-alt" style="font-size:10px;"></i>Delete';
        btn.disabled  = false;
    });
};

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        var ov = document.getElementById('app-del-overlay');
        if (ov && ov.style.display !== 'none') appDelCancel();
    }
});
</script>

{{-- Themes dialog (Bitrix style) --}}
<div id="theme-modal" style="display:none;position:fixed;inset:0;z-index:100001;background:rgba(15,23,42,.45);align-items:center;justify-content:center;">
    <div style="width:860px;max-width:94vw;max-height:92vh;background:#fff;border-radius:16px;box-shadow:0 14px 50px rgba(0,0,0,.35);display:flex;flex-direction:column;overflow:hidden;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:20px 24px 12px;">
            <span style="font-size:20px;color:#525c69;">Themes</span>
            <button type="button" onclick="closeThemes(true)" style="background:none;border:none;font-size:26px;color:#c0c6cb;cursor:pointer;line-height:1;">&times;</button>
        </div>
        <div id="theme-grid" style="flex:1;overflow-y:auto;background:#eef2f3;margin:0 12px;padding:10px;border-radius:6px;display:grid;grid-template-columns:repeat(4,1fr);gap:10px;"></div>
        <div style="display:flex;align-items:center;justify-content:center;gap:22px;padding:18px 24px 20px;position:relative;">
            <button type="button" id="theme-save" onclick="saveTheme()" style="background:#bbed21;border:none;border-radius:8px;padding:12px 26px;font-size:13px;font-weight:600;letter-spacing:.4px;color:#535c69;cursor:pointer;">SAVE</button>
            <button type="button" onclick="closeThemes(true)" style="background:none;border:none;font-size:13px;font-weight:500;letter-spacing:.4px;color:#525c69;cursor:pointer;">CANCEL</button>
            <button type="button" onclick="document.getElementById('theme-file').click()" style="position:absolute;right:24px;background:none;border:2px solid #2fa3e6;border-radius:4px;padding:6px 12px;font-size:12px;font-weight:500;color:#2067b0;cursor:pointer;">CUSTOM THEME</button>
            <input type="file" id="theme-file" accept="image/*" style="display:none">
        </div>
    </div>
</div>
<script>
(function () {
    const PRESETS = @json(\App\Support\Themes::PRESETS);
    const NAMES = { sunset:'Sunset', ocean:'Ocean', aurora:'Aurora', forest:'Forest', midnight:'Midnight', rose:'Rose', ember:'Ember', graphite:'Graphite', violet:'Violet', teal:'Teal', sky:'Sky' };
    const ME = @json(auth()->check() ? ['theme' => auth()->user()->theme, 'css' => \App\Support\Themes::css(auth()->user())] : ['theme' => null, 'css' => null]);
    let saved = { theme: ME.theme || 'default', css: ME.css || null }, pick = { theme: saved.theme, css: saved.css }, customFile = null;

    function apply(css) {
        const st = document.getElementById('theme-live'); if (!st) return;
        st.textContent = css ? '#bg-canvas{background:' + css + ' !important}#bg-canvas .bg-base,#bg-canvas .bg-orb3,#bg-canvas .bg-orb4,#bg-canvas::before,#bg-canvas::after{display:none !important}' : '';
    }
    function tile(key, label, css, badge) {
        const on = pick.theme === key;
        return '<div data-theme="' + key + '" title="' + label + '" style="position:relative;height:130px;border-radius:12px;cursor:pointer;overflow:hidden;background:' + (css || 'linear-gradient(135deg,#1d2b6e,#7b2fd6)') + ';' + (on ? 'outline:3px solid #22b3e8;outline-offset:0;' : '') + '">' +
            (badge ? '<span style="position:absolute;top:8px;right:8px;background:rgba(40,110,180,.85);color:#fff;font-size:12px;padding:3px 12px;border-radius:12px;">Default</span>' : '') + '</div>';
    }
    function render() {
        const g = document.getElementById('theme-grid');
        let html = tile('default', 'Default', null, true);
        Object.keys(PRESETS).forEach(k => { html += tile(k, NAMES[k] || k, PRESETS[k], false); });
        if (saved.theme === 'custom' || customFile) html += tile('custom', 'My picture', pick.theme === 'custom' ? pick.css : saved.css, false);
        g.innerHTML = html;
        g.querySelectorAll('[data-theme]').forEach(el => el.onclick = function () {
            const k = el.dataset.theme;
            if (k === 'custom') pick = { theme: 'custom', css: customFile ? customFile.css : saved.css };
            else pick = { theme: k, css: k === 'default' ? null : PRESETS[k] };
            apply(pick.css); render();
        });
    }
    window.toggleUserMenu = function (e) {
        if (e) e.stopPropagation();
        const m = document.getElementById('user-menu'); if (m) m.style.display = m.style.display === 'none' ? 'block' : 'none';
    };
    document.addEventListener('click', function (e) { const m = document.getElementById('user-menu'); if (m && m.style.display !== 'none' && !e.target.closest('#user-menu-wrap')) m.style.display = 'none'; });
    window.openThemes = function () { pick = { theme: saved.theme, css: saved.css }; customFile = null; render(); document.getElementById('theme-modal').style.display = 'flex'; };
    window.closeThemes = function (revert) {
        document.getElementById('theme-modal').style.display = 'none';
        if (revert) { apply(saved.css); pick = { theme: saved.theme, css: saved.css }; customFile = null; }
    };
    window.saveTheme = async function () {
        const btn = document.getElementById('theme-save'); btn.disabled = true; btn.style.opacity = '.6';
        try {
            let r;
            if (pick.theme === 'custom' && customFile) {
                const fd = new FormData(); fd.append('image', customFile.file);
                r = await fetch('{{ route('theme.custom') }}', { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } });
            } else {
                r = await fetch('{{ route('theme.set') }}', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify({ theme: pick.theme }) });
            }
            const d = await r.json();
            if (d.ok) { saved = { theme: pick.theme, css: d.css || null }; apply(saved.css); customFile = null; closeThemes(false); if (window.showToast) showToast('Theme saved.', 'success'); }
            else if (window.showToast) showToast(d.message || 'Could not save the theme.');
        } catch (e) { if (window.showToast) showToast('Could not save the theme.'); }
        btn.disabled = false; btn.style.opacity = '1';
    };
    document.getElementById('theme-file').addEventListener('change', function () {
        const f = this.files[0]; if (!f) return;
        const url = URL.createObjectURL(f);
        const css = "linear-gradient(rgba(6,10,40,.35),rgba(6,10,40,.35)),url('" + url + "') center/cover no-repeat fixed";
        customFile = { file: f, css: css }; pick = { theme: 'custom', css: css };
        apply(css); render(); this.value = '';
    });
})();
</script>

@auth
@if(\App\Support\Realtime::enabled())
    @include('partials.call')
@endif
<script>
// Browser push: lets the server alert this device even when Desk is closed. Everything here is
// best-effort — unsupported / blocked / not configured simply leaves things as they were.
if (typeof window.Push === 'undefined') {
    window.PUSH_KEY = @json(\App\Support\WebPush::publicKey());
    window.Push = (function () {
        const api = {};
        const csrf = () => (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
        const post = (url, body) => fetch(url, {
            method: 'POST', credentials: 'same-origin', keepalive: true,
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() },
            body: JSON.stringify(body),
        });
        const keyBytes = (b64) => {
            const raw = atob(b64.replace(/-/g, '+').replace(/_/g, '/') + '='.repeat((4 - b64.length % 4) % 4));
            return Uint8Array.from(raw, (c) => c.charCodeAt(0));
        };
        const sameKey = (sub) => {
            try {
                const have = new Uint8Array(sub.options.applicationServerKey), want = keyBytes(window.PUSH_KEY);
                return have.length === want.length && have.every((v, i) => v === want[i]);
            } catch (e) { return true; }
        };

        api.supported = !!(window.PUSH_KEY && 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window);
        api.permission = () => ('Notification' in window ? Notification.permission : 'unsupported');

        async function registration() {
            await navigator.serviceWorker.register('/sw.js');
            return navigator.serviceWorker.ready;
        }
        api.current = async function () {
            if (!api.supported) return null;
            try { return await (await registration()).pushManager.getSubscription(); } catch (e) { return null; }
        };

        // Make sure this browser is subscribed AND the server knows about it (needs permission already granted).
        api.sync = async function () {
            if (!api.supported || Notification.permission !== 'granted') return false;
            try {
                const reg = await registration();
                let sub = await reg.pushManager.getSubscription();
                if (sub && !sameKey(sub)) { await sub.unsubscribe(); sub = null; }   // server keys were replaced
                if (!sub) sub = await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: keyBytes(window.PUSH_KEY) });
                const j = sub.toJSON();
                const res = await post('/push/subscribe', { endpoint: j.endpoint, keys: j.keys });
                return res.ok;
            } catch (e) { return false; }
        };

        // Must be called from a click (browsers ignore permission prompts otherwise).
        api.enable = async function () {
            if (!api.supported) return 'unsupported';
            let perm = Notification.permission;
            if (perm === 'default') perm = await Notification.requestPermission();
            if (perm !== 'granted') return perm;
            return (await api.sync()) ? 'granted' : 'error';
        };

        api.disable = async function () {
            const sub = await api.current();
            if (!sub) return;
            try { await post('/push/unsubscribe', { endpoint: sub.endpoint }); } catch (e) {}
            try { await sub.unsubscribe(); } catch (e) {}
        };

        api.test = async function () {
            const res = await post('/push/test', {});
            return res.ok ? (await res.json()).devices : -1;
        };

        // Keep this browser's subscription fresh once per page load.
        if (api.supported && Notification.permission === 'granted') {
            window.addEventListener('load', () => setTimeout(api.sync, 1500));
        }

        // Signing out: this device must stop receiving the previous person's alerts.
        document.addEventListener('submit', function (e) {
            const f = e.target;
            if (!f || !/\/logout\/?$/.test(f.getAttribute('action') || '') || f._pushDone) return;
            e.preventDefault();
            f._pushDone = true;
            if (window.LocalCache) LocalCache.clear();          // don't leave a signed-out person's chats in this browser
            Promise.race([api.disable(), new Promise((r) => setTimeout(r, 1500))]).finally(() => f.submit());
        }, true);

        return api;
    })();
}
</script>
@endauth

@auth
<script>
// A small performance report (page, load timings, how often the page froze, how many frames were slow, the machine's
// cores/memory/screen and the network quality). It exists so that "Desk lags on some computers" can be answered with
// data from those computers instead of guesses. No content is sent.
// Sent every minute while the tab is in use, and when it is hidden or closed, each covering the time since the last one,
// so a long session in one tab is measured too (not just the first seconds).
(function () {
    if (window.__perfReport || !('PerformanceObserver' in window)) return;
    window.__perfReport = true;
    const t0 = performance.now();
    let winStart = t0;                                    // start of the period the next report covers
    let longs = [], cls = 0;                               // freezes and layout shifts in that period
    let frames = 0, j50 = 0, j100 = 0, maxGap = 0, lastTs = 0, looping = false, susp = 0;
    let steadyFrames = 0, steadyJank = 0, decided = false;   // for the one-off Light mode decision (first 10s of the page)
    let lastSend = 0;

    const liteMode = () => { try { return localStorage.getItem('lite_ui') || 'auto'; } catch (e) { return 'auto'; } };
    // If this computer can't keep up (more than 3% of frames take longer than 50ms once the page has settled; healthy
    // computers measure under 1.5%, struggling ones 4-40%), switch to Light mode for this browser. Judged on the 3s-10s
    // window so the heavy first paint doesn't count.
    function maybeEnableLite() {
        decided = true;
        if (steadyFrames < 40 || steadyJank < 8 || steadyJank / steadyFrames <= 0.03) return;
        if (liteMode() !== 'auto' || document.documentElement.classList.contains('lite')) return;
        try { localStorage.setItem('lite_ui', 'auto-on'); } catch (e) {}
        document.documentElement.classList.add('lite');
        if (window.showToast) showToast('Desk switched to Light mode because this computer was struggling. You can change this in Profile → Notifications → Performance mode.');
    }

    // Frame pacing while the tab is visible: how many frames took longer than 50ms / 100ms to appear ("jerk") and the
    // worst gap. Long tasks alone miss painting/GPU stalls. The loop idles while the tab is hidden.
    function frame(ts) {
        if (document.hidden) { looping = false; lastTs = 0; return; }
        const g = lastTs ? ts - lastTs : 0;
        // A gap of several seconds is not a slow frame: the window was minimised/covered or the computer slept, and the
        // browser simply stopped drawing. Counting those made harmless pauses look like multi-minute hangs.
        if (g > 3000) susp++;
        else if (g) {
            frames++; if (g > 50) j50++; if (g > 100) j100++; if (g > maxGap) maxGap = g;
            if (!decided && performance.now() - t0 > 3000) { steadyFrames++; if (g > 50) steadyJank++; }
        }
        lastTs = ts;
        if (!decided && performance.now() - t0 > 10000) maybeEnableLite();
        requestAnimationFrame(frame);
    }
    function startLoop() { if (!looping && !document.hidden) { looping = true; lastTs = 0; requestAnimationFrame(frame); } }
    startLoop();

    try { new PerformanceObserver((l) => l.getEntries().forEach((e) => longs.push(Math.round(e.duration)))).observe({ type: 'longtask', buffered: true }); } catch (e) {}
    try { new PerformanceObserver((l) => l.getEntries().forEach((e) => { if (!e.hadRecentInput) cls += e.value; })).observe({ type: 'layout-shift', buffered: true }); } catch (e) {}

    function send() {
        const now = performance.now();
        if (now - winStart < 5000 || now - lastSend < 2000) return;      // ignore bounces and double events (hide + pagehide)
        lastSend = now;
        try {
            const n = performance.getEntriesByType('navigation')[0] || {};
            const c = navigator.connection || {};
            const res = performance.getEntriesByType('resource');
            const body = {
                page: location.pathname.replace(/\d+/g, 'N').slice(0, 60),
                ttfb: Math.round(n.responseStart || 0), dcl: Math.round(n.domContentLoadedEventEnd || 0), load: Math.round(n.loadEventEnd || 0),
                kb: Math.round(res.reduce((a, r) => a + (r.transferSize || 0), 0) / 1024), reqs: res.length,
                long: longs.length, longMs: longs.reduce((a, b) => a + b, 0), longest: Math.max(0, ...longs), cls: +cls.toFixed(3),
                dom: document.getElementsByTagName('*').length,
                heap: performance.memory ? Math.round(performance.memory.usedJSHeapSize / 1048576) : null,
                cores: navigator.hardwareConcurrency || null, mem: navigator.deviceMemory || null,
                net: c.effectiveType || null, rtt: c.rtt != null ? c.rtt : null, down: c.downlink != null ? c.downlink : null,
                rt: !!(window.Realtime && Realtime.connected), stay: Math.round((now - winStart) / 1000),
                frames: frames, j50: j50, j100: j100, maxGap: Math.round(maxGap), susp: susp, lite: document.documentElement.classList.contains('lite') ? 1 : 0,
                dpr: window.devicePixelRatio || null, scr: screen.width + 'x' + screen.height, win: innerWidth + 'x' + innerHeight,
                _token: (document.querySelector('meta[name="csrf-token"]') || {}).content || '',
            };
            const fd = new FormData();
            Object.keys(body).forEach((k) => { if (body[k] !== null) fd.append(k, body[k]); });
            navigator.sendBeacon('/api/perf', fd);
        } catch (e) {}
        // the next report covers what happens from here on
        winStart = now; longs = []; cls = 0; frames = 0; j50 = 0; j100 = 0; maxGap = 0; susp = 0;
    }

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden') send();
        else { winStart = performance.now(); longs = []; cls = 0; frames = 0; j50 = 0; j100 = 0; maxGap = 0; susp = 0; startLoop(); }   // coming back: measure afresh
    });
    window.addEventListener('pagehide', send);
    setInterval(() => { if (!document.hidden) send(); }, 60000);
})();
</script>
@endauth

@auth
<script>
// "A new version of Desk is available": every server response carries the id of the deployed code (X-App-Build).
// When it differs from the build this page was loaded with, offer a reload. Nothing reloads by itself, so a
// half-written comment or message is never lost. Hooking fetch means the polls that already run are enough:
// no extra requests.
(function () {
    const mine = @json(\App\Support\Build::id());
    const seenNotes = @json(\App\Support\WhatsNew::latestId());
    if (!mine || window.__buildWatch) return;
    window.__buildWatch = true;
    let shown = false;

    function showBar(latest) {
        try { if (sessionStorage.getItem('build_dismissed') === latest) return; } catch (e) {}
        shown = true;
        const bar = document.createElement('div');
        bar.id = 'update-bar';
        bar.setAttribute('role', 'status');
        bar.style.cssText = 'position:fixed;left:50%;bottom:22px;transform:translateX(-50%);z-index:100001;'
            + 'background:#0f172a;color:#fff;border-radius:14px;padding:12px 14px 12px 16px;box-shadow:0 10px 34px rgba(0,0,0,.4);font-size:14px;width:min(440px,92vw);';
        const row = document.createElement('div');
        row.style.cssText = 'display:flex;align-items:center;gap:12px;';
        const msg = document.createElement('span');
        msg.textContent = 'A new version of Desk is available.';
        const reload = document.createElement('button');
        reload.type = 'button'; reload.textContent = 'Reload';
        reload.style.cssText = 'background:#0ea5e9;color:#fff;border:none;border-radius:8px;padding:7px 14px;font-weight:600;cursor:pointer;';
        reload.onclick = () => location.reload();
        const close = document.createElement('button');
        close.type = 'button'; close.textContent = '×'; close.title = 'Later';
        close.style.cssText = 'background:none;border:none;color:#94a3b8;font-size:20px;line-height:1;cursor:pointer;padding:0 4px;';
        close.onclick = () => { bar.remove(); try { sessionStorage.setItem('build_dismissed', latest); } catch (e) {} };
        msg.style.flex = '1';
        row.append(msg, reload, close);
        bar.appendChild(row);
        document.body.appendChild(bar);

        // what changed, in a few plain lines (fetched now, so this page needs no copy of the notes)
        original.call(window, '/api/whats-new?since=' + seenNotes, { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
            .then((r) => r.json()).then((d) => {
                const items = [];
                (d.releases || []).forEach((rel) => (rel.items || []).forEach((t) => items.push(t)));
                if (!items.length) return;
                const head = document.createElement('div');
                head.textContent = 'What changed';
                head.style.cssText = 'margin-top:10px;font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#94a3b8;';
                bar.appendChild(head);
                const ul = document.createElement('ul');
                ul.style.cssText = 'margin:4px 0 2px;padding-left:18px;font-size:13px;line-height:1.45;color:#cbd5e1;max-height:40vh;overflow:auto;';
                items.forEach((t) => { const li = document.createElement('li'); li.style.margin = '3px 0'; li.textContent = t; ul.appendChild(li); });
                bar.appendChild(ul);
            }).catch(() => {});
    }

    const original = window.fetch;
    window.fetch = function () {
        return original.apply(this, arguments).then((res) => {
            try {
                const latest = res.headers.get('X-App-Build');
                if (latest && latest !== mine && !shown) showBar(latest);
            } catch (e) {}
            return res;
        });
    };
})();
</script>
@endauth

</body>
</html>
