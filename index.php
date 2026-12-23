<?php
// index.php - Plenitude Louvor v2 (Menu Lateral + Histórico + Favoritas + Tema Dinâmico da Igreja)
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Plenitude Louvor — Detector de Tom & Cifras</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #060606;
            --bg-surface: #111111;
            --bg-elevated: #181818;
            --border: rgba(212, 175, 122, 0.16);
            --border-strong: rgba(212, 175, 122, 0.34);
            --accent-light: #f3dfb9;
            --accent: #d4af7a;
            --accent-dark: #9c7946;
            --accent-gradient: linear-gradient(135deg, var(--accent-light) 0%, var(--accent) 52%, var(--accent-dark) 100%);
            --accent-soft: rgba(212, 175, 122, 0.12);
            --accent-glow: rgba(212, 175, 122, 0.28);
            --danger: #dc2626;
            --text-main: #ffffff;
            --text-muted: #a1a1aa;
            --text-dim: #71717a;
            --radius-lg: 22px;
            --radius-md: 14px;
            --radius-sm: 10px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-base);
            background-image:
                radial-gradient(circle at 50% -10%, var(--accent-soft) 0%, transparent 50%),
                radial-gradient(circle at 50% 110%, var(--accent-soft) 0%, transparent 45%);
            background-attachment: fixed;
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
        }

        .app-shell {
            width: 100%;
            max-width: 500px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            border-left: 1px solid rgba(255, 255, 255, 0.04);
            border-right: 1px solid rgba(255, 255, 255, 0.04);
            background: rgba(6, 6, 6, 0.72);
            overflow-x: hidden;
        }

        /* =========================================================
           TELA 1: BOAS-VINDAS
        ========================================================= */
        #screen-welcome {
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 50% 28%, var(--accent-soft) 0%, rgba(10, 10, 10, 0.96) 58%),
                var(--bg-base);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 32px 24px;
            z-index: 300;
            transition: opacity 0.4s cubic-bezier(0.16, 1, 0.3, 1), transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        #screen-welcome.hidden {
            opacity: 0;
            pointer-events: none;
            transform: scale(1.03);
        }

        .welcome-emblem {
            width: 112px;
            height: 112px;
            border-radius: 50%;
            background: radial-gradient(circle, #141414 0%, #070707 100%);
            border: 1.5px solid var(--border-strong);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 26px;
            overflow: hidden;
            box-shadow: 0 0 45px var(--accent-glow), inset 0 0 20px var(--accent-soft);
        }

        .welcome-emblem svg { width: 74px; height: 74px; }
        .welcome-emblem img { width: 100%; height: 100%; object-fit: cover; }

        #screen-welcome h1 {
            font-size: 2.1rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #ffffff;
        }

        .welcome-tag {
            color: var(--accent);
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            margin: 8px 0 20px;
        }

        #screen-welcome p {
            color: var(--text-muted);
            font-size: 0.94rem;
            line-height: 1.6;
            max-width: 310px;
            margin-bottom: 42px;
        }

        .btn-enter {
            width: 100%;
            max-width: 310px;
            background: var(--accent-gradient);
            color: #090909;
            border: none;
            padding: 16px 24px;
            border-radius: 14px;
            font-size: 0.98rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 12px 32px -6px var(--accent-glow);
            transition: transform 0.15s ease;
            font-family: inherit;
        }

        .btn-enter:active { transform: scale(0.97); }

        .welcome-footer {
            position: absolute;
            bottom: 26px;
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-dim);
        }

        /* =========================================================
           MENU LATERAL (SIDEBAR DRAWER)
        ========================================================= */
        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.72);
            backdrop-filter: blur(4px);
            z-index: 150;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s ease;
        }

        .sidebar-overlay.open {
            opacity: 1;
            pointer-events: auto;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 290px;
            max-width: 82vw;
            background: linear-gradient(180deg, #121212 0%, #070707 100%);
            border-right: 1px solid var(--border-strong);
            z-index: 160;
            transform: translateX(-100%);
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            padding: 28px 18px 20px;
        }

        .sidebar.open { transform: translateX(0); }

        .sidebar-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding-bottom: 22px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 18px;
        }

        .sidebar-logo {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: #0b0b0b;
            border: 1.5px solid var(--border-strong);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            overflow: hidden;
            box-shadow: 0 0 24px var(--accent-soft);
        }

        .sidebar-logo svg { width: 44px; height: 44px; }
        .sidebar-logo img { width: 100%; height: 100%; object-fit: cover; }

        .sidebar-brand h3 {
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .sidebar-brand span {
            font-size: 0.66rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--accent);
            margin-top: 3px;
            font-weight: 600;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 14px;
            border-radius: 12px;
            border: 1px solid transparent;
            background: transparent;
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            font-family: inherit;
            transition: all 0.15s ease;
            text-align: left;
            width: 100%;
        }

        .nav-item-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-item svg { width: 19px; height: 19px; color: var(--accent); opacity: 0.85; }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.04);
            color: var(--text-main);
        }

        .nav-item.active {
            background: var(--accent-soft);
            border-color: var(--border-strong);
            color: var(--accent-light);
            font-weight: 600;
        }

        .nav-badge {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            color: var(--text-muted);
        }

        .nav-badge.new {
            background: var(--accent-soft);
            color: var(--accent-light);
            border: 1px solid var(--border-strong);
        }

        .sidebar-footer {
            padding-top: 16px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-muted);
            font-size: 0.78rem;
        }

        .sidebar-footer-dot {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--accent-soft);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            font-weight: 700;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        /* =========================================================
           TELAS INTERNAS & TOPBAR
        ========================================================= */
        .view { display: none; flex-direction: column; flex: 1; }
        .view.active { display: flex; animation: fadeIn 0.22s ease; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .topbar {
            padding: 15px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            background: rgba(8, 8, 8, 0.9);
            backdrop-filter: blur(14px);
            position: sticky;
            top: 0;
            z-index: 20;
            gap: 10px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .btn-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            color: var(--accent-light);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
        }

        .btn-icon svg { width: 19px; height: 19px; }

        .topbar-title {
            font-size: 1.02rem;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-sub {
            font-size: 0.72rem;
            color: var(--text-muted);
            display: block;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            background: var(--accent-soft);
            color: var(--accent-light);
            border: 1px solid var(--border-strong);
            flex-shrink: 0;
        }

        .status-pill.live {
            background: rgba(220, 38, 38, 0.16);
            color: #fca5a5;
            border-color: rgba(220, 38, 38, 0.42);
        }

        .status-dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

        .content { padding: 20px; flex: 1; display: flex; flex-direction: column; gap: 16px; }

        /* =========================================================
           DETECTOR DE TOM
        ========================================================= */
        .studio-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 20px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.45);
        }

        .tuner-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }

        .label-xs {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--text-dim);
        }

        .freq-tag {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.74rem;
            color: var(--accent);
            background: var(--accent-soft);
            padding: 3px 9px;
            border-radius: 6px;
            border: 1px solid var(--border);
        }

        .tuner-center { display: flex; flex-direction: column; align-items: center; padding: 6px 0 18px; }

        .key-ring {
            width: 136px;
            height: 136px;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle, var(--accent-soft) 0%, #090909 72%);
            border: 1.5px solid var(--border-strong);
            box-shadow: 0 0 40px var(--accent-soft);
            margin-bottom: 10px;
        }

        .key-value {
            font-size: 3.8rem;
            font-weight: 800;
            line-height: 1;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .key-scale { font-size: 0.74rem; color: var(--text-muted); margin-top: 5px; font-weight: 500; }

        .waveform-wrap {
            background: #080808;
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: var(--radius-md);
            padding: 10px 12px;
        }

        .lyrics-line {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-bottom: 8px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .lyrics-line strong { color: var(--accent-light); font-weight: 600; }
        #waveform { width: 100%; height: 40px; display: block; }

        .mic-section { display: flex; flex-direction: column; align-items: center; padding: 4px 0; }

        .mic-btn {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: var(--accent-gradient);
            color: #080808;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 12px 30px -4px var(--accent-glow);
            transition: transform 0.15s ease;
        }

        .mic-btn svg { width: 30px; height: 30px; }
        .mic-btn:active { transform: scale(0.94); }

        .mic-btn.listening {
            background: linear-gradient(145deg, #ef4444 0%, #b91c1c 100%);
            color: #ffffff;
            animation: pulseMic 1.6s infinite;
        }

        @keyframes pulseMic {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.55); }
            70% { box-shadow: 0 0 0 22px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .mic-hint { margin-top: 10px; font-size: 0.78rem; color: var(--text-muted); }

        .search-box {
            display: flex;
            align-items: center;
            background: var(--bg-surface);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-md);
            padding: 6px 6px 6px 14px;
        }

        .search-box:focus-within {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .search-box svg { width: 18px; height: 18px; color: var(--accent); flex-shrink: 0; }

        .search-box input {
            flex: 1;
            background: transparent;
            border: none;
            color: var(--text-main);
            font-size: 0.9rem;
            padding: 8px 10px;
            outline: none;
            font-family: inherit;
        }

        .search-box input::placeholder { color: var(--text-dim); }

        .btn-search {
            background: var(--accent-gradient);
            color: #090909;
            border: none;
            padding: 10px 16px;
            border-radius: var(--radius-sm);
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
        }

        /* =========================================================
           CARDS DE MÚSICAS (BUSCA, FAVORITAS E HISTÓRICO)
        ========================================================= */
        .list-stack { display: flex; flex-direction: column; gap: 12px; padding-bottom: 24px; }

        .song-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 15px 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: border-color 0.15s;
            cursor: pointer;
        }

        .song-card:hover { border-color: var(--border-strong); }

        .song-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
        }

        .song-title { font-size: 0.96rem; font-weight: 700; color: var(--text-main); }
        .song-artist { font-size: 0.78rem; color: var(--text-muted); margin-top: 2px; }

        .song-card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .tom-chip {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            background: var(--accent-soft);
            color: var(--accent-light);
            border: 1px solid var(--border-strong);
        }

        .time-label { font-size: 0.72rem; color: var(--text-dim); }

        .star-btn {
            background: none;
            border: none;
            color: var(--accent);
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .star-btn svg { width: 20px; height: 20px; }

        .result-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .btn-open-cifra {
            background: var(--accent-soft);
            color: var(--accent-light);
            border: 1px solid var(--border-strong);
            padding: 9px 14px;
            border-radius: var(--radius-sm);
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-open-cifra:hover { background: var(--accent); color: #090909; }

        .empty-state {
            text-align: center;
            padding: 28px 20px;
            color: var(--text-muted);
            font-size: 0.85rem;
            background: var(--bg-surface);
            border: 1px dashed var(--border-strong);
            border-radius: var(--radius-md);
            line-height: 1.5;
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-head p { font-size: 0.78rem; color: var(--text-muted); margin-top: 2px; }

        .btn-ghost-sm {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text-muted);
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 0.74rem;
            cursor: pointer;
        }

        /* =========================================================
           TELA: TEMA DA IGREJA (PERSONALIZAÇÃO POR LINK DE IMAGEM)
        ========================================================= */
        .field-group { display: flex; flex-direction: column; gap: 7px; }
        .field-label { font-size: 0.78rem; font-weight: 600; color: var(--text-muted); }

        .text-input {
            width: 100%;
            background: #090909;
            border: 1px solid var(--border-strong);
            color: var(--text-main);
            padding: 13px 14px;
            border-radius: var(--radius-md);
            font-size: 0.88rem;
            outline: none;
            font-family: inherit;
        }

        .text-input:focus { border-color: var(--accent); }

        .theme-preview-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 16px;
            background: #090909;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
        }

        .preview-circle {
            width: 86px;
            height: 86px;
            border-radius: 50%;
            border: 1.5px solid var(--border-strong);
            background: #121212;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .preview-circle img { width: 100%; height: 100%; object-fit: cover; }
        .preview-circle svg { width: 52px; height: 52px; }

        .palette-row {
            display: flex;
            justify-content: center;
            gap: 24px;
            padding: 8px 0;
        }

        .swatch-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .swatch-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.18);
        }

        .swatch-item span { font-size: 0.7rem; color: var(--text-muted); }

        .btn-gold-full {
            width: 100%;
            background: var(--accent-gradient);
            color: #090909;
            border: none;
            padding: 14px;
            border-radius: var(--radius-md);
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-restore {
            width: 100%;
            background: transparent;
            color: var(--accent);
            border: 1px solid var(--border);
            padding: 12px;
            border-radius: var(--radius-md);
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        /* =========================================================
           VISUALIZADOR DE CIFRA
        ========================================================= */
        .transpose-panel {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--bg-surface);
            border: 1px solid var(--border);
            padding: 8px 10px;
            border-radius: var(--radius-md);
        }

        .btn-step {
            background: var(--bg-elevated);
            color: var(--text-main);
            border: 1px solid var(--border);
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }

        .key-badge-lg {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--accent-soft);
            color: var(--accent-light);
            border: 1px solid var(--border-strong);
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 0.86rem;
            font-weight: 700;
        }

        .cifra-sheet {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 20px 16px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.88rem;
            line-height: 1.82;
            white-space: pre-wrap;
            overflow-x: auto;
            color: #e4e4e7;
            margin-bottom: 84px;
        }

        .chord-hl { color: var(--accent); font-weight: 700; }

        .bottom-dock {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 500px;
            background: rgba(8, 8, 8, 0.94);
            backdrop-filter: blur(16px);
            border-top: 1px solid var(--border);
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            padding: 10px 8px 14px;
            z-index: 30;
        }

        .dock-btn {
            background: none;
            border: none;
            color: var(--text-muted);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            font-size: 0.68rem;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        .dock-btn svg { width: 19px; height: 19px; }
        .dock-btn.active { color: var(--accent); }
    </style>
</head>
<body>

<div class="app-shell">

    <!-- TELA DE BOAS-VINDAS -->
    <section id="screen-welcome">
        <div class="welcome-emblem" id="welcome-logo-slot"></div>
        <h1 id="welcome-church-title">PLENITUDE</h1>
        <div class="welcome-tag">Ministério de Louvor</div>
        <p>Descubra o tom ao vivo de quem está cantando ou tocando, identifique a música e abra a cifra exata dentro do sistema.</p>
        <button class="btn-enter" onclick="entrarNoApp()">Entrar no Sistema →</button>
        <div class="welcome-footer" id="welcome-church-footer">Igreja Renovada Plenitude • @iplenitude</div>
    </section>

    <!-- OVERLAY E MENU LATERAL -->
    <div class="sidebar-overlay" id="sidebar-overlay" onclick="fecharMenu()"></div>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-logo" id="sidebar-logo-slot"></div>
            <h3 id="sidebar-church-title">PLENITUDE</h3>
            <span>Ministério de Louvor</span>
        </div>

        <nav class="sidebar-nav">
            <button class="nav-item active" data-view="view-detector" onclick="navegarPara('view-detector')">
                <span class="nav-item-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"></path>
                        <path d="M19 10v2a7 7 0 0 1-14 0v-2"></path>
                        <line x1="12" y1="19" x2="12" y2="23"></line>
                    </svg>
                    <span>Tirar Tom ao Vivo</span>
                </span>
            </button>

            <button class="nav-item" data-view="view-historico" onclick="navegarPara('view-historico')">
                <span class="nav-item-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span>Histórico de Músicas</span>
                </span>
                <span class="nav-badge" id="badge-historico">0</span>
            </button>

            <button class="nav-item" data-view="view-favoritas" onclick="navegarPara('view-favoritas')">
                <span class="nav-item-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                    <span>Favoritas</span>
                </span>
                <span class="nav-badge" id="badge-favoritas">0</span>
            </button>

            <button class="nav-item" data-view="view-tema" onclick="navegarPara('view-tema')">
                <span class="nav-item-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                    </svg>
                    <span>Tema da Igreja</span>
                </span>
                <span class="nav-badge new">Novo</span>
            </button>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-footer-dot">♪</div>
            <div>
                <strong style="color:#fff;display:block;font-size:0.8rem;">Ministério de Louvor</strong>
                <span id="sidebar-footer-church">Igreja Renovada Plenitude</span>
            </div>
        </div>
    </aside>

    <!-- =====================================================
         VIEW 1: TIRAR TOM AO VIVO
    ===================================================== -->
    <section id="view-detector" class="view active">
        <header class="topbar">
            <div class="topbar-left">
                <button class="btn-icon" onclick="abrirMenu()" aria-label="Abrir menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
                <div>
                    <div class="topbar-title" id="topbar-church-name">Plenitude Louvor</div>
                    <span class="topbar-sub">Tirar Tom ao Vivo</span>
                </div>
            </div>
            <span class="status-pill" id="badge-status">
                <span class="status-dot"></span>
                <span id="badge-text">PRONTO</span>
            </span>
        </header>

        <div class="content">
            <div class="studio-card">
                <div class="tuner-header">
                    <span class="label-xs">Detector de Tom</span>
                    <span class="freq-tag" id="freq-display">0 Hz</span>
                </div>

                <div class="tuner-center">
                    <div class="key-ring">
                        <div class="key-value" id="tom-detectado">--</div>
                        <div class="key-scale" id="nota-ao-vivo">Aguardando</div>
                    </div>
                </div>

                <div class="waveform-wrap">
                    <div class="lyrics-line" id="letra-ouvida">Toque no microfone para ouvir voz ou instrumento</div>
                    <canvas id="waveform" width="420" height="40"></canvas>
                </div>
            </div>

            <div class="mic-section">
                <button class="mic-btn" id="btn-mic" onclick="alternarMicrofone()" aria-label="Ativar microfone">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"></path>
                        <path d="M19 10v2a7 7 0 0 1-14 0v-2"></path>
                        <line x1="12" y1="19" x2="12" y2="23"></line>
                        <line x1="8" y1="23" x2="16" y2="23"></line>
                    </svg>
                </button>
                <span class="mic-hint" id="status-mic">Toque para captar o tom e a música</span>
            </div>

            <div class="search-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="campo-busca" placeholder="Buscar louvor (ex: Bondade de Deus)..." onkeydown="if(event.key==='Enter') buscarMusicas()">
                <button class="btn-search" onclick="buscarMusicas()">Buscar</button>
            </div>

            <div id="lista-resultados" class="list-stack"></div>
        </div>
    </section>

    <!-- =====================================================
         VIEW 2: HISTÓRICO DE MÚSICAS
    ===================================================== -->
    <section id="view-historico" class="view">
        <header class="topbar">
            <div class="topbar-left">
                <button class="btn-icon" onclick="abrirMenu()" aria-label="Abrir menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
                <div class="topbar-title">Histórico de Músicas</div>
            </div>
            <button class="btn-ghost-sm" onclick="limparHistorico()">Limpar</button>
        </header>

        <div class="content">
            <div class="section-head">
                <div>
                    <span class="label-xs">Tocadas Recentemente</span>
                    <p id="historico-sub">0 músicas no histórico</p>
                </div>
            </div>
            <div id="lista-historico" class="list-stack"></div>
        </div>
    </section>

    <!-- =====================================================
         VIEW 3: FAVORITAS
    ===================================================== -->
    <section id="view-favoritas" class="view">
        <header class="topbar">
            <div class="topbar-left">
                <button class="btn-icon" onclick="abrirMenu()" aria-label="Abrir menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
                <div class="topbar-title">Músicas Favoritas</div>
            </div>
        </header>

        <div class="content">
            <div class="section-head">
                <div>
                    <span class="label-xs">Repertório do Culto</span>
                    <p id="favoritas-sub">0 músicas salvas • Tons personalizados</p>
                </div>
            </div>
            <div id="lista-favoritas" class="list-stack"></div>
        </div>
    </section>

    <!-- =====================================================
         VIEW 4: TEMA DA IGREJA (LINK DA IMAGEM)
    ===================================================== -->
    <section id="view-tema" class="view">
        <header class="topbar">
            <div class="topbar-left">
                <button class="btn-icon" onclick="abrirMenu()" aria-label="Abrir menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
                <div class="topbar-title">Tema da Igreja</div>
            </div>
        </header>

        <div class="content">
            <div class="studio-card" style="display:flex; flex-direction:column; gap:16px;">
                <div>
                    <h3 style="font-size:1rem; margin-bottom:4px;">Personalizar Identidade</h3>
                    <p style="font-size:0.82rem; color:var(--text-muted); line-height:1.5;">
                        Cole o link da logo da sua igreja. O sistema extrai automaticamente as cores da imagem e transforma o design do app.
                    </p>
                </div>

                <div class="field-group">
                    <label class="field-label" for="input-logo-url">Link da Imagem da Igreja (URL)</label>
                    <input type="text" id="input-logo-url" class="text-input" placeholder="https://suaigreja.com/logo.png">
                </div>

                <div class="field-group">
                    <label class="field-label" for="input-church-name">Nome da Igreja</label>
                    <input type="text" id="input-church-name" class="text-input" placeholder="Ex: Igreja Renovada Plenitude">
                </div>

                <div class="theme-preview-box">
                    <div class="preview-circle" id="tema-preview-logo"></div>
                    <span style="font-size:0.76rem; color:var(--text-muted);" id="tema-status-msg">Prévia da logo e paleta extraída</span>

                    <div class="palette-row">
                        <div class="swatch-item">
                            <div class="swatch-circle" id="swatch-bg" style="background:#060606;"></div>
                            <span>Principal</span>
                        </div>
                        <div class="swatch-item">
                            <div class="swatch-circle" id="swatch-accent" style="background:#d4af7a;"></div>
                            <span>Destaque</span>
                        </div>
                        <div class="swatch-item">
                            <div class="swatch-circle" id="swatch-light" style="background:#f3dfb9;"></div>
                            <span>Claro</span>
                        </div>
                    </div>
                </div>

                <button class="btn-gold-full" onclick="aplicarTemaPorLink()">Aplicar Tema da Igreja</button>
                <button class="btn-restore" onclick="restaurarPadraoPlenitude()">Restaurar Padrão Plenitude</button>
            </div>
        </div>
    </section>

    <!-- =====================================================
         VIEW 5: VISUALIZADOR DE CIFRA
    ===================================================== -->
    <section id="view-cifra" class="view">
        <header class="topbar">
            <div class="topbar-left">
                <button class="btn-icon" onclick="voltarTelaAnterior()" aria-label="Voltar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                </button>
                <div style="min-width:0;">
                    <div class="topbar-title" id="cifra-titulo">Carregando...</div>
                    <span class="topbar-sub" id="cifra-subtitulo"></span>
                </div>
            </div>
            <button class="btn-icon" id="btn-favoritar-cifra" onclick="alternarFavoritoAtual()" aria-label="Favoritar música">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                </svg>
            </button>
        </header>

        <div class="content">
            <div class="transpose-panel">
                <button class="btn-step" onclick="mudarTom(-1)">− ½ Tom</button>
                <span class="key-badge-lg">Tom: <span id="cifra-tom-atual">--</span></span>
                <button class="btn-step" onclick="mudarTom(1)">+ ½ Tom</button>
            </div>

            <div class="cifra-sheet" id="cifra-conteudo">Carregando cifra...</div>
        </div>

        <nav class="bottom-dock">
            <button class="dock-btn" id="btn-autoscroll" onclick="alternarAutoRolagem()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="5 3 19 12 5 21 5 3"></polygon>
                </svg>
                <span>Rolar</span>
            </button>
            <button class="dock-btn" onclick="ajustarFonte(-1)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    <line x1="8" y1="11" x2="14" y2="11"></line>
                </svg>
                <span>Fonte −</span>
            </button>
            <button class="dock-btn" onclick="ajustarFonte(1)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    <line x1="11" y1="8" x2="11" y2="14"></line>
                    <line x1="8" y1="11" x2="14" y2="11"></line>
                </svg>
                <span>Fonte +</span>
            </button>
            <button class="dock-btn" onclick="navegarPara('view-detector')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"></path>
                    <path d="M19 10v2a7 7 0 0 1-14 0v-2"></path>
                </svg>
                <span>Ouvir Tom</span>
            </button>
        </nav>
    </section>

</div>

<canvas id="color-canvas" style="display:none;"></canvas>

<script>
const NOTAS = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];
const NOMES_ESCALA = {
    'C': 'Dó', 'C#': 'Dó#', 'D': 'Ré', 'D#': 'Ré#', 'E': 'Mi', 'F': 'Fá',
    'F#': 'Fá#', 'G': 'Sol', 'G#': 'Sol#', 'A': 'Lá', 'A#': 'Lá#', 'B': 'Si'
};

const SVG_LOGO_PLENITUDE = `
<svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M77 24 A38 38 0 1 0 77 76" stroke="var(--accent)" stroke-width="4" stroke-linecap="round"/>
    <path d="M47 26 V76" stroke="var(--accent-light)" stroke-width="4.8" stroke-linecap="round"/>
    <path d="M32 46 H61 C70 46 73 41 73 36 C73 30 68 27 60 27 H47" stroke="var(--accent)" stroke-width="4.4" stroke-linecap="round" stroke-linejoin="round"/>
</svg>`;

let audioCtx, analyser, micStream, ouvindo = false, rafId;
let recognition = null;
let contagemNotas = {};
let tomGlobal = '';
let urlCifraAtual = '';
let tituloAtual = '';
let artistaAtual = '';
let telaAnterior = 'view-detector';
let scrollInterval = null;
let tamanhoFonte = 0.88;

// =========================================================================
// INICIALIZAÇÃO
// =========================================================================
window.addEventListener('DOMContentLoaded', () => {
    carregarTemaSalvo();
    atualizarContadoresMenu();
});

function entrarNoApp() {
    document.getElementById('screen-welcome').classList.add('hidden');
}

function abrirMenu() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sidebar-overlay').classList.add('open');
}

function fecharMenu() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebar-overlay').classList.remove('open');
}

function navegarPara(viewId) {
    pararAutoRolagem();
    fecharMenu();
    if (viewId !== 'view-cifra') telaAnterior = viewId;

    document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
    document.getElementById(viewId).classList.add('active');

    document.querySelectorAll('.nav-item').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.view === viewId);
    });

    if (viewId === 'view-historico') renderizarHistorico();
    if (viewId === 'view-favoritas') renderizarFavoritas();
    window.scrollTo(0, 0);
}

function voltarTelaAnterior() {
    navegarPara(telaAnterior || 'view-detector');
}

function ajustarFonte(delta) {
    tamanhoFonte = Math.min(1.35, Math.max(0.68, tamanhoFonte + (delta * 0.08)));
    document.getElementById('cifra-conteudo').style.fontSize = tamanhoFonte + 'rem';
}

// =========================================================================
// HISTÓRICO E FAVORITAS (localStorage)
// =========================================================================
function getLista(chave) {
    try { return JSON.parse(localStorage.getItem(chave) || '[]'); }
    catch (e) { return []; }
}

function salvarLista(chave, lista) {
    localStorage.setItem(chave, JSON.stringify(lista));
    atualizarContadoresMenu();
}

function atualizarContadoresMenu() {
    document.getElementById('badge-historico').innerText = getLista('plenitude_historico').length;
    document.getElementById('badge-favoritas').innerText = getLista('plenitude_favoritas').length;
}

function registrarHistorico(url, titulo, artista, tom) {
    let hist = getLista('plenitude_historico').filter(item => item.url !== url);
    hist.unshift({ url, titulo, artista, tom: tom || '--', data: Date.now() });
    if (hist.length > 30) hist = hist.slice(0, 30);
    salvarLista('plenitude_historico', hist);
}

function limparHistorico() {
    salvarLista('plenitude_historico', []);
    renderizarHistorico();
}

function tempoRelativo(ts) {
    const diffMin = Math.floor((Date.now() - ts) / 60000);
    if (diffMin < 1) return 'Agora mesmo';
    if (diffMin < 60) return `Há ${diffMin} min`;
    const diffH = Math.floor(diffMin / 60);
    if (diffH < 24) return `Há ${diffH}h`;
    const diffD = Math.floor(diffH / 24);
    return diffD === 1 ? 'Há 1 dia' : `Há ${diffD} dias`;
}

function renderizarHistorico() {
    const hist = getLista('plenitude_historico');
    const container = document.getElementById('lista-historico');
    document.getElementById('historico-sub').innerText = `${hist.length} música(s) no histórico`;
    container.innerHTML = '';

    if (hist.length === 0) {
        container.innerHTML = '<div class="empty-state">Nenhuma música aberta ainda.<br>Use o detector ou a busca para abrir sua primeira cifra.</div>';
        return;
    }

    hist.forEach(item => {
        const card = document.createElement('div');
        card.className = 'song-card';
        card.onclick = () => abrirCifra(item.url, item.titulo, item.artista, item.tom === '--' ? '' : item.tom);
        card.innerHTML = `
            <div class="song-card-top">
                <div>
                    <div class="song-title"></div>
                    <div class="song-artist"></div>
                </div>
            </div>
            <div class="song-card-bottom">
                <span class="tom-chip">Tom: ${item.tom}</span>
                <span class="time-label">${tempoRelativo(item.data)}</span>
            </div>
        `;
        card.querySelector('.song-title').textContent = item.titulo;
        card.querySelector('.song-artist').textContent = item.artista;
        container.appendChild(card);
    });
}

function isFavorita(url) {
    return getLista('plenitude_favoritas').some(item => item.url === url);
}

function atualizarBotaoEstrela() {
    const btn = document.getElementById('btn-favoritar-cifra');
    const fav = isFavorita(urlCifraAtual);
    btn.querySelector('svg').setAttribute('fill', fav ? 'currentColor' : 'none');
}

function alternarFavoritoAtual() {
    if (!urlCifraAtual) return;
    let favs = getLista('plenitude_favoritas');
    const idx = favs.findIndex(item => item.url === urlCifraAtual);
    if (idx >= 0) {
        favs.splice(idx, 1);
    } else {
        favs.unshift({
            url: urlCifraAtual,
            titulo: tituloAtual,
            artista: artistaAtual,
            tom: tomGlobal || '--',
            data: Date.now()
        });
    }
    salvarLista('plenitude_favoritas', favs);
    atualizarBotaoEstrela();
}

function removerFavorita(e, url) {
    e.stopPropagation();
    const favs = getLista('plenitude_favoritas').filter(item => item.url !== url);
    salvarLista('plenitude_favoritas', favs);
    renderizarFavoritas();
}

function renderizarFavoritas() {
    const favs = getLista('plenitude_favoritas');
    const container = document.getElementById('lista-favoritas');
    document.getElementById('favoritas-sub').innerText = `${favs.length} música(s) salva(s) • Tons personalizados`;
    container.innerHTML = '';

    if (favs.length === 0) {
        container.innerHTML = '<div class="empty-state">Nenhuma música favorita.<br>Abra uma cifra e toque na estrela (★) no topo para salvar aqui no tom escolhido.</div>';
        return;
    }

    favs.forEach(item => {
        const card = document.createElement('div');
        card.className = 'song-card';
        card.onclick = () => abrirCifra(item.url, item.titulo, item.artista, item.tom === '--' ? '' : item.tom);
        card.innerHTML = `
            <div class="song-card-top">
                <div>
                    <div class="song-title"></div>
                    <div class="song-artist"></div>
                </div>
                <button class="star-btn" title="Remover das favoritas">
                    <svg viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                </button>
            </div>
            <div class="song-card-bottom">
                <span class="tom-chip">Tom: ${item.tom}</span>
                <span class="time-label">Salvo ${tempoRelativo(item.data).toLowerCase()}</span>
            </div>
        `;
        card.querySelector('.song-title').textContent = item.titulo;
        card.querySelector('.song-artist').textContent = item.artista;
        card.querySelector('.star-btn').onclick = (e) => removerFavorita(e, item.url);
        container.appendChild(card);
    });
}

// =========================================================================
// TEMA DINÂMICO DA IGREJA (EXTRAI CORES DA IMAGEM VIA CANVAS)
// =========================================================================
function aplicarVariaveisTema(tema) {
    const root = document.documentElement;
    root.style.setProperty('--accent', tema.accent);
    root.style.setProperty('--accent-light', tema.accentLight);
    root.style.setProperty('--accent-dark', tema.accentDark);
    root.style.setProperty('--accent-soft', hexParaRgba(tema.accent, 0.13));
    root.style.setProperty('--accent-glow', hexParaRgba(tema.accent, 0.30));
    root.style.setProperty('--border', hexParaRgba(tema.accent, 0.16));
    root.style.setProperty('--border-strong', hexParaRgba(tema.accent, 0.35));

    const nomeCurto = (tema.nome || 'PLENITUDE').toUpperCase();
    document.getElementById('welcome-church-title').innerText = nomeCurto;
    document.getElementById('sidebar-church-title').innerText = nomeCurto;
    document.getElementById('topbar-church-name').innerText = tema.nome || 'Plenitude Louvor';
    document.getElementById('welcome-church-footer').innerText = tema.nome || 'Igreja Renovada Plenitude • @iplenitude';
    document.getElementById('sidebar-footer-church').innerText = tema.nome || 'Igreja Renovada Plenitude';

    const logoHtml = tema.logoUrl
        ? `<img src="${tema.logoUrl}" alt="Logo da Igreja">`
        : SVG_LOGO_PLENITUDE;

    document.getElementById('welcome-logo-slot').innerHTML = logoHtml;
    document.getElementById('sidebar-logo-slot').innerHTML = logoHtml;
    document.getElementById('tema-preview-logo').innerHTML = logoHtml;

    document.getElementById('swatch-accent').style.background = tema.accent;
    document.getElementById('swatch-light').style.background = tema.accentLight;
}

function carregarTemaSalvo() {
    const salvo = localStorage.getItem('plenitude_tema');
    if (salvo) {
        try {
            const tema = JSON.parse(salvo);
            document.getElementById('input-logo-url').value = tema.logoUrl || '';
            document.getElementById('input-church-name').value = tema.nome || '';
            aplicarVariaveisTema(tema);
            return;
        } catch (e) {}
    }
    aplicarVariaveisTema({
        nome: 'Igreja Renovada Plenitude',
        logoUrl: '',
        accent: '#d4af7a',
        accentLight: '#f3dfb9',
        accentDark: '#9c7946'
    });
}

function restaurarPadraoPlenitude() {
    localStorage.removeItem('plenitude_tema');
    document.getElementById('input-logo-url').value = '';
    document.getElementById('input-church-name').value = '';
    document.getElementById('tema-status-msg').innerText = 'Padrão Plenitude restaurado!';
    carregarTemaSalvo();
}

function aplicarTemaPorLink() {
    const url = document.getElementById('input-logo-url').value.trim();
    const nome = document.getElementById('input-church-name').value.trim() || 'Minha Igreja';
    const status = document.getElementById('tema-status-msg');

    if (!url) {
        status.innerText = 'Cole o link (URL) de uma imagem válida.';
        return;
    }

    status.innerText = 'Analisando cores da imagem...';
    const img = new Image();
    img.crossOrigin = 'Anonymous';
    img.onload = () => {
        const cores = extrairCoresDaImagem(img);
        const tema = {
            nome: nome,
            logoUrl: url,
            accent: cores.accent,
            accentLight: cores.light,
            accentDark: cores.dark
        };
        localStorage.setItem('plenitude_tema', JSON.stringify(tema));
        aplicarVariaveisTema(tema);
        status.innerText = 'Tema aplicado com sucesso!';
    };
    img.onerror = () => {
        status.innerText = 'Não foi possível carregar essa imagem. Verifique se o link é direto (.png/.jpg).';
    };
    img.src = `api.php?acao=proxy_imagem&url=${encodeURIComponent(url)}`;
}

function extrairCoresDaImagem(img) {
    const canvas = document.getElementById('color-canvas');
    const ctx = canvas.getContext('2d');
    canvas.width = 48;
    canvas.height = 48;
    ctx.drawImage(img, 0, 0, 48, 48);
    const data = ctx.getImageData(0, 0, 48, 48).data;

    let rSum = 0, gSum = 0, bSum = 0, count = 0;
    for (let i = 0; i < data.length; i += 4) {
        const r = data[i], g = data[i+1], b = data[i+2], a = data[i+3];
        if (a < 140) continue;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        const sat = max === 0 ? 0 : (max - min) / max;
        const lum = (r + g + b) / 3;
        // Prioriza pixels coloridos (evita fundo preto/branco puro)
        if (lum > 35 && lum < 235 && sat > 0.18) {
            rSum += r; gSum += g; bSum += b; count++;
        }
    }

    if (count === 0) {
        return { accent: '#d4af7a', light: '#f3dfb9', dark: '#9c7946' };
    }

    const r = Math.round(rSum / count);
    const g = Math.round(gSum / count);
    const b = Math.round(bSum / count);

    return {
        accent: rgbParaHex(r, g, b),
        light: rgbParaHex(Math.min(255, r + 45), Math.min(255, g + 45), Math.min(255, b + 45)),
        dark: rgbParaHex(Math.max(0, r - 45), Math.max(0, g - 45), Math.max(0, b - 45))
    };
}

function rgbParaHex(r, g, b) {
    return '#' + [r, g, b].map(x => x.toString(16).padStart(2, '0')).join('');
}

function hexParaRgba(hex, alpha) {
    const clean = hex.replace('#', '');
    const r = parseInt(clean.substring(0, 2), 16) || 212;
    const g = parseInt(clean.substring(2, 4), 16) || 175;
    const b = parseInt(clean.substring(4, 6), 16) || 122;
    return `rgba(${r}, ${g}, ${b}, ${alpha})`;
}

// =========================================================================
// MICROFONE: DETECTOR DE TOM + ONDAS + RECONHECIMENTO DE LETRA
// =========================================================================
async function alternarMicrofone() {
    if (ouvindo) { pararTudo(); return; }

    try {
        micStream = await navigator.mediaDevices.getUserMedia({ audio: true });
        audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const source = audioCtx.createMediaStreamSource(micStream);
        analyser = audioCtx.createAnalyser();
        analyser.fftSize = 2048;
        source.connect(analyser);

        ouvindo = true;
        contagemNotas = {};
        document.getElementById('btn-mic').classList.add('listening');
        document.getElementById('badge-status').classList.add('live');
        document.getElementById('badge-text').innerText = 'AO VIVO';
        document.getElementById('status-mic').innerText = 'Ouvindo voz e instrumentos...';
        document.getElementById('letra-ouvida').innerHTML = '<strong>Escutando...</strong> cante ou toque um trecho';

        iniciarReconhecimentoVoz();
        loopAudio();
    } catch (e) {
        alert('Permita o acesso ao microfone (funciona em localhost ou HTTPS).');
    }
}

function pararTudo() {
    ouvindo = false;
    cancelAnimationFrame(rafId);
    if (micStream) micStream.getTracks().forEach(t => t.stop());
    if (audioCtx) audioCtx.close();
    if (recognition) { try { recognition.stop(); } catch(e) {} }
    document.getElementById('btn-mic').classList.remove('listening');
    document.getElementById('badge-status').classList.remove('live');
    document.getElementById('badge-text').innerText = 'PRONTO';
    document.getElementById('status-mic').innerText = 'Toque para ouvir novamente';
}

function iniciarReconhecimentoVoz() {
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SpeechRecognition) return;

    recognition = new SpeechRecognition();
    recognition.lang = 'pt-BR';
    recognition.continuous = true;
    recognition.interimResults = true;

    recognition.onresult = (event) => {
        let texto = '';
        for (let i = event.resultIndex; i < event.results.length; i++) {
            texto += event.results[i][0].transcript;
        }
        if (texto.trim().length > 3) {
            document.getElementById('letra-ouvida').innerHTML = `<strong>Ouvido:</strong> "${texto.trim()}"`;
            document.getElementById('campo-busca').value = texto.trim();

            if (event.results[event.results.length - 1].isFinal) {
                buscarMusicas(texto.trim());
            }
        }
    };
    recognition.start();
}

function loopAudio() {
    if (!ouvindo) return;
    const buffer = new Float32Array(analyser.fftSize);
    analyser.getFloatTimeDomainData(buffer);

    desenharOnda(buffer);

    const freq = autoCorrelate(buffer, audioCtx.sampleRate);
    if (freq > 65 && freq < 1100) {
        const notaMidi = Math.round(12 * (Math.log(freq / 440) / Math.log(2))) + 69;
        const nomeNota = NOTAS[notaMidi % 12];

        document.getElementById('freq-display').innerText = `${Math.round(freq)} Hz`;
        document.getElementById('nota-ao-vivo').innerText = `Nota: ${nomeNota} (${NOMES_ESCALA[nomeNota]})`;

        contagemNotas[nomeNota] = (contagemNotas[nomeNota] || 0) + 1;
        const total = Object.values(contagemNotas).reduce((a, b) => a + b, 0);

        if (total >= 18) {
            const tomProvavel = Object.keys(contagemNotas).reduce((a, b) =>
                contagemNotas[a] > contagemNotas[b] ? a : b
            );
            tomGlobal = tomProvavel;
            document.getElementById('tom-detectado').innerText = tomProvavel;
        }
    }
    rafId = requestAnimationFrame(loopAudio);
}

function desenharOnda(buffer) {
    const canvas = document.getElementById('waveform');
    const ctx = canvas.getContext('2d');
    const w = canvas.width, h = canvas.height;
    ctx.clearRect(0, 0, w, h);

    const corLinha = getComputedStyle(document.documentElement).getPropertyValue('--accent').trim() || '#d4af7a';
    ctx.lineWidth = 2;
    ctx.strokeStyle = corLinha;
    ctx.beginPath();

    const step = Math.floor(buffer.length / w);
    for (let x = 0; x < w; x++) {
        const v = buffer[x * step] * 2.2;
        const y = (h / 2) + (v * (h / 2));
        if (x === 0) ctx.moveTo(x, y);
        else ctx.lineTo(x, y);
    }
    ctx.stroke();
}

function autoCorrelate(buf, sampleRate) {
    let rms = 0;
    for (let i = 0; i < buf.length; i++) rms += buf[i] * buf[i];
    rms = Math.sqrt(rms / buf.length);
    if (rms < 0.015) return -1;

    let r1 = 0, r2 = buf.length - 1, thres = 0.2;
    for (let i = 0; i < buf.length / 2; i++) if (Math.abs(buf[i]) < thres) { r1 = i; break; }
    for (let i = 1; i < buf.length / 2; i++) if (Math.abs(buf[buf.length - i]) < thres) { r2 = buf.length - i; break; }

    buf = buf.slice(r1, r2);
    const c = new Array(buf.length).fill(0);
    for (let i = 0; i < buf.length; i++)
        for (let j = 0; j < buf.length - i; j++)
            c[i] += buf[j] * buf[j + i];

    let d = 0;
    while (c[d] > c[d + 1]) d++;
    let maxval = -1, maxpos = -1;
    for (let i = d; i < buf.length; i++) {
        if (c[i] > maxval) { maxval = c[i]; maxpos = i; }
    }
    return sampleRate / maxpos;
}

// =========================================================================
// BUSCA E CARREGAMENTO INTERNO DA CIFRA
// =========================================================================
async function buscarMusicas(termoOpcional = '') {
    const q = termoOpcional || document.getElementById('campo-busca').value.trim();
    if (!q) return;

    const lista = document.getElementById('lista-resultados');
    lista.innerHTML = '<div class="empty-state">Buscando cifra...</div>';

    try {
        const res = await fetch(`api.php?acao=buscar_musicas&q=${encodeURIComponent(q)}`);
        const text = await res.text();
        const data = JSON.parse(text);
        lista.innerHTML = '';

        if (!data.resultados || data.resultados.length === 0) {
            lista.innerHTML = '<div class="empty-state">Nenhuma cifra encontrada. Tente digitar apenas o nome da música.</div>';
            return;
        }

        data.resultados.forEach(item => {
            const tomTexto = tomGlobal ? ` em ${tomGlobal}` : '';
            const card = document.createElement('div');
            card.className = 'result-card';

            const info = document.createElement('div');
            info.style.minWidth = '0';
            info.style.flex = '1';
            info.innerHTML = `<div class="song-title"></div><div class="song-artist"></div>`;
            info.querySelector('.song-title').textContent = item.titulo;
            info.querySelector('.song-artist').textContent = `${item.artista} • ${item.fonte}`;

            const btn = document.createElement('button');
            btn.className = 'btn-open-cifra';
            btn.textContent = `Cifra${tomTexto}`;
            btn.onclick = () => abrirCifra(item.url, item.titulo, item.artista, tomGlobal);

            card.appendChild(info);
            card.appendChild(btn);
            lista.appendChild(card);
        });
    } catch (err) {
        lista.innerHTML = '<div class="empty-state">Erro ao conectar com api.php. Verifique se está na mesma pasta.</div>';
    }
}

function colorirAcordes(texto) {
    const escapado = texto
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');

    return escapado.replace(
        /\b([A-G][#b]?(?:m|maj7|m7|7|sus4|dim|aug|9|add9|4|6|11|13|7M|7\+|°)?(?:\/[A-G][#b]?)?)\b/g,
        '<span class="chord-hl">$1</span>'
    );
}

async function abrirCifra(url, titulo, artista, tom) {
    pararTudo();
    urlCifraAtual = url;
    tituloAtual = titulo;
    artistaAtual = artista;

    navegarPara('view-cifra');
    document.getElementById('cifra-titulo').innerText = titulo;
    document.getElementById('cifra-subtitulo').innerText = artista;
    document.getElementById('cifra-conteudo').innerText = 'Carregando cifra...';
    atualizarBotaoEstrela();

    try {
        const res = await fetch(`api.php?acao=carregar_cifra&url=${encodeURIComponent(url)}&tom=${encodeURIComponent(tom)}`);
        const data = await res.json();

        if (!data.ok) {
            document.getElementById('cifra-tom-atual').innerText = tom || '--';
            document.getElementById('cifra-conteudo').innerText = data.erro;
            return;
        }

        tomGlobal = data.tom_atual;
        document.getElementById('cifra-subtitulo').innerText = `${artista} • Original: ${data.tom_original}`;
        document.getElementById('cifra-tom-atual').innerText = data.tom_atual;
        document.getElementById('cifra-conteudo').innerHTML = colorirAcordes(data.cifra);

        registrarHistorico(url, titulo, artista, data.tom_atual);
    } catch (err) {
        document.getElementById('cifra-conteudo').innerText = 'Erro ao carregar a cifra.';
    }
}

function mudarTom(direcao) {
    if (!urlCifraAtual) return;
    const base = (tomGlobal || 'C').replace('m', '');
    const idx = NOTAS.indexOf(base);
    const novoTom = NOTAS[(idx + direcao + 12) % 12];
    abrirCifra(urlCifraAtual, tituloAtual, artistaAtual, novoTom);
}

function alternarAutoRolagem() {
    const btn = document.getElementById('btn-autoscroll');
    if (scrollInterval) {
        pararAutoRolagem();
    } else {
        btn.classList.add('active');
        scrollInterval = setInterval(() => {
            window.scrollBy(0, 1);
        }, 45);
    }
}

function pararAutoRolagem() {
    if (scrollInterval) {
        clearInterval(scrollInterval);
        scrollInterval = null;
    }
    document.getElementById('btn-autoscroll').classList.remove('active');
}
</script>
</body>
</html>
