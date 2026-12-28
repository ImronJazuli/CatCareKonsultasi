<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#f5f5ff" />
    <meta name="color-scheme" content="light dark" />
    <script>
        try {
            var _ccScheme = localStorage.getItem('color-scheme');
            var _ccMeta = document.querySelector('meta[name="color-scheme"]');
            if (_ccMeta && (_ccScheme === 'dark' || _ccScheme === 'light')) _ccMeta.content = _ccScheme;
            var _ccIsDark = _ccScheme ? _ccScheme === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches;
            var _ccTheme = document.querySelector('meta[name="theme-color"]');
            if (_ccTheme) _ccTheme.content = _ccIsDark ? '#131215' : '#f5f5ff';
        } catch (e) {}
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Konsultasi AI — BCR Petcare</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%236e56cf'/%3E%3Cpath d='M18 46V31a14 14 0 0 1 28 0v15H18Z' fill='%23f5f5ff'/%3E%3Ccircle cx='32' cy='29' r='4.5' fill='%236e56cf'/%3E%3C/svg%3E" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;600;700&family=Instrument+Serif:ital@1&display=swap" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body.cc-chat-body {
            font-family: 'Google Sans', 'Inter', system-ui, -apple-system, sans-serif;
            background: #f5f5ff;
            color: #232142;
        }
        .cc-chat-serif {
            font-family: 'Instrument Serif', Georgia, serif;
            font-style: italic;
            font-weight: 400;
            color: #6e56cf;
        }
        .cc-bubble-user {
            background: #6e56cf;
            color: #ffffff;
            border-radius: 22px 22px 6px 22px;
            box-shadow: 0 8px 20px rgba(110, 86, 207, 0.22);
        }
        .cc-bubble-model {
            background: #ffffff;
            color: #232142;
            border: 1px solid #dcd8f5;
            border-radius: 22px 22px 22px 6px;
            box-shadow: 0 8px 22px rgba(35, 33, 66, 0.06);
        }
        .cc-bubble-error {
            background: #fff1f2;
            color: #881337;
            border: 1px solid #fecdd3;
            border-radius: 22px 22px 22px 6px;
        }
        .cc-composer {
            background: #ffffff;
            border: 1.5px solid #d8d3f2;
            box-shadow: 0 14px 36px rgba(35, 33, 66, 0.09);
        }
        .cc-composer:focus-within {
            border-color: #6e56cf;
            box-shadow: 0 14px 36px rgba(110, 86, 207, 0.16);
        }
        .cc-mascot-bob {
            animation: cc-chat-bob 3.2s ease-in-out infinite alternate;
        }
        @keyframes cc-chat-bob {
            from { transform: translateY(-2px) rotate(-1.5deg); }
            to { transform: translateY(3px) rotate(1.5deg); }
        }
        @media (prefers-reduced-motion: reduce) {
            .cc-mascot-bob { animation: none; }
        }
        @media (prefers-color-scheme: dark) {
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) body.cc-chat-body {
                background-color: #131215;
                background-image:
                    radial-gradient(ellipse 56% 42% at 14% 8%, rgba(143, 121, 245, 0.20), transparent 68%),
                    radial-gradient(ellipse 46% 38% at 88% 18%, rgba(242, 182, 223, 0.12), transparent 65%),
                    radial-gradient(ellipse 48% 42% at 50% 92%, rgba(143, 212, 193, 0.09), transparent 68%);
                color: #f4f2f7;
                scrollbar-color: #3f3b4a transparent;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-app > header,
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .cc-bubble-model,
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .cc-composer {
                background: rgba(37, 35, 42, 0.92) !important;
                border-color: rgba(255, 255, 255, 0.12) !important;
                color: #f4f2f7;
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.09), 0 14px 32px -18px rgba(0, 0, 0, 0.7);
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-app header a,
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-app header .bg-\[\#f5f5ff\] {
                background-color: #2c2934 !important;
                border-color: rgba(255, 255, 255, 0.14) !important;
                color: #f4f2f7 !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-app header a:hover {
                background-color: #383345 !important;
                border-color: #a391f7 !important;
                color: #ffffff !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-app header .bg-\[\#e9e5ff\] {
                background-color: #312c40 !important;
                border-color: rgba(163, 145, 247, 0.3) !important;
                color: #dcd2ff !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-mode-badge[data-mode="live"] {
                background-color: #21302c !important;
                border-color: rgba(143, 212, 193, 0.45) !important;
                color: #9be2cf !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-mode-badge[data-mode="mock"] {
                background-color: #382f1d !important;
                border-color: rgba(252, 211, 77, 0.45) !important;
                color: #fde68a !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-app * {
                scrollbar-color: #3f3b4a transparent;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-app .cc-bubble-user {
                background: #6e56cf;
                color: #ffffff;
                box-shadow: none;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #btn-reset,
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #btn-send,
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #dialog-reset button[value="confirm"] {
                background-color: #6e56cf !important;
                color: #ffffff !important;
                box-shadow: none !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #btn-reset:hover:not(:disabled),
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #btn-send:hover:not(:disabled),
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #dialog-reset button[value="confirm"]:hover {
                background-color: #8f79f5 !important;
                color: #131215 !important;
                box-shadow: 0 0 20px -2px rgba(143, 121, 245, 0.58) !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-empty [role="group"][aria-label*="contoh"] {
                background-color: #222029 !important;
                border-color: rgba(255, 255, 255, 0.12) !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .cc-sp-tab {
                color: #d7d2e4 !important;
                background-color: transparent !important;
                box-shadow: none !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .cc-sp-tab[aria-pressed="true"] {
                background-color: #6e56cf !important;
                color: #ffffff !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .cc-sp-tab:hover {
                background-color: #332e42 !important;
                color: #ffffff !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .cc-sp-tab[aria-pressed="true"]:hover {
                background-color: #8f79f5 !important;
                color: #131215 !important;
                box-shadow: 0 0 16px -3px rgba(143, 121, 245, 0.5) !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .chip-example {
                background-color: #25232a !important;
                border-color: rgba(255, 255, 255, 0.14) !important;
                color: #f4f2f7 !important;
                box-shadow: none !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .chip-example:hover {
                background-color: #332e42 !important;
                border-color: #a391f7 !important;
                color: #ffffff !important;
                box-shadow: 0 0 18px -4px rgba(163, 145, 247, 0.45) !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-empty .border-\[\#fecdd3\] {
                background-color: #362126 !important;
                border-color: rgba(253, 164, 175, 0.35) !important;
                color: #fda4af !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #typing-indicator > div {
                background-color: #25232a !important;
                border-color: rgba(255, 255, 255, 0.14) !important;
                color: #f4f2f7 !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #dialog-reset > div {
                background-color: #25232a !important;
                border-color: rgba(255, 255, 255, 0.14) !important;
                color: #f4f2f7 !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #dialog-reset button[value="cancel"] {
                background-color: #2e2b36 !important;
                border-color: rgba(255, 255, 255, 0.16) !important;
                color: #f4f2f7 !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #dialog-reset button[value="cancel"]:hover {
                background-color: #393544 !important;
                border-color: #a391f7 !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-mode-alert.bg-\[\#fef3c7\] {
                background-color: #382f1d !important;
                border-color: rgba(252, 211, 77, 0.4) !important;
                color: #fde68a !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-mode-alert.bg-rose-50 {
                background-color: #362126 !important;
                border-color: rgba(253, 164, 175, 0.35) !important;
                color: #fda4af !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-app #input-message {
                background-color: transparent !important;
                color: #f4f2f7 !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-app #input-message::placeholder {
                color: #9c95b2 !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-app #chat-pet-id {
                background-color: #1d1b21 !important;
                border-color: rgba(255, 255, 255, 0.14) !important;
                color: #f4f2f7 !important;
            }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #chat-app .border-\[\#e9e5ff\] {
                border-color: rgba(255, 255, 255, 0.10) !important;
            }
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) body.cc-chat-body {
            background-color: #131215;
            background-image:
                radial-gradient(ellipse 56% 42% at 14% 8%, rgba(143, 121, 245, 0.20), transparent 68%),
                radial-gradient(ellipse 46% 38% at 88% 18%, rgba(242, 182, 223, 0.12), transparent 65%),
                radial-gradient(ellipse 48% 42% at 50% 92%, rgba(143, 212, 193, 0.09), transparent 68%);
            color: #f4f2f7;
            scrollbar-color: #3f3b4a transparent;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-app > header,
        :root:has(> head > meta[name="color-scheme"][content="dark"]) .cc-bubble-model,
        :root:has(> head > meta[name="color-scheme"][content="dark"]) .cc-composer {
            background: rgba(37, 35, 42, 0.92) !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
            color: #f4f2f7;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.09), 0 14px 32px -18px rgba(0, 0, 0, 0.7);
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-app header a,
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-app header .bg-\[\#f5f5ff\] {
            background-color: #2c2934 !important;
            border-color: rgba(255, 255, 255, 0.14) !important;
            color: #f4f2f7 !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-app header a:hover {
            background-color: #383345 !important;
            border-color: #a391f7 !important;
            color: #ffffff !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-app header .bg-\[\#e9e5ff\] {
            background-color: #312c40 !important;
            border-color: rgba(163, 145, 247, 0.3) !important;
            color: #dcd2ff !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-mode-badge[data-mode="live"] {
            background-color: #21302c !important;
            border-color: rgba(143, 212, 193, 0.45) !important;
            color: #9be2cf !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-mode-badge[data-mode="mock"] {
            background-color: #382f1d !important;
            border-color: rgba(252, 211, 77, 0.45) !important;
            color: #fde68a !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-app * {
            scrollbar-color: #3f3b4a transparent;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-app .cc-bubble-user {
            background: #6e56cf;
            color: #ffffff;
            box-shadow: none;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #btn-reset,
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #btn-send,
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #dialog-reset button[value="confirm"] {
            background-color: #6e56cf !important;
            color: #ffffff !important;
            box-shadow: none !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #btn-reset:hover:not(:disabled),
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #btn-send:hover:not(:disabled),
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #dialog-reset button[value="confirm"]:hover {
            background-color: #8f79f5 !important;
            color: #131215 !important;
            box-shadow: 0 0 20px -2px rgba(143, 121, 245, 0.58) !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-empty [role="group"][aria-label*="contoh"] {
            background-color: #222029 !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) .cc-sp-tab {
            color: #d7d2e4 !important;
            background-color: transparent !important;
            box-shadow: none !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) .cc-sp-tab[aria-pressed="true"] {
            background-color: #6e56cf !important;
            color: #ffffff !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) .cc-sp-tab:hover {
            background-color: #332e42 !important;
            color: #ffffff !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) .cc-sp-tab[aria-pressed="true"]:hover {
            background-color: #8f79f5 !important;
            color: #131215 !important;
            box-shadow: 0 0 16px -3px rgba(143, 121, 245, 0.5) !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) .chip-example {
            background-color: #25232a !important;
            border-color: rgba(255, 255, 255, 0.14) !important;
            color: #f4f2f7 !important;
            box-shadow: none !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) .chip-example:hover {
            background-color: #332e42 !important;
            border-color: #a391f7 !important;
            color: #ffffff !important;
            box-shadow: 0 0 18px -4px rgba(163, 145, 247, 0.45) !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-empty .border-\[\#fecdd3\] {
            background-color: #362126 !important;
            border-color: rgba(253, 164, 175, 0.35) !important;
            color: #fda4af !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #typing-indicator > div {
            background-color: #25232a !important;
            border-color: rgba(255, 255, 255, 0.14) !important;
            color: #f4f2f7 !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #dialog-reset > div {
            background-color: #25232a !important;
            border-color: rgba(255, 255, 255, 0.14) !important;
            color: #f4f2f7 !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #dialog-reset button[value="cancel"] {
            background-color: #2e2b36 !important;
            border-color: rgba(255, 255, 255, 0.16) !important;
            color: #f4f2f7 !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #dialog-reset button[value="cancel"]:hover {
            background-color: #393544 !important;
            border-color: #a391f7 !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-mode-alert.bg-\[\#fef3c7\] {
            background-color: #382f1d !important;
            border-color: rgba(252, 211, 77, 0.4) !important;
            color: #fde68a !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-mode-alert.bg-rose-50 {
            background-color: #362126 !important;
            border-color: rgba(253, 164, 175, 0.35) !important;
            color: #fda4af !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-app #input-message {
            background-color: transparent !important;
            color: #f4f2f7 !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-app #input-message::placeholder {
            color: #9c95b2 !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-app #chat-pet-id {
            background-color: #1d1b21 !important;
            border-color: rgba(255, 255, 255, 0.14) !important;
            color: #f4f2f7 !important;
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) #chat-app .border-\[\#e9e5ff\] {
            border-color: rgba(255, 255, 255, 0.10) !important;
        }
    </style>
</head>
<body class="cc-chat-body antialiased h-[100dvh] overflow-hidden flex flex-col items-center">
    <div id="chat-app" class="flex flex-col w-full max-w-[940px] h-[100dvh] relative overflow-hidden">
        <!-- Header Chat -->
        <header class="shrink-0 flex items-center justify-between gap-2 px-3 sm:px-4 py-2.5 bg-white/90 backdrop-blur-md border border-[#dcd8f5] shadow-sm rounded-b-2xl sm:mt-3 sm:mx-4 sm:rounded-full">
            <div class="flex items-center gap-2 min-w-0">
                <a href="{{ Auth::user()->isDokter() ? route('dokter.index') : (Auth::user()->canAccessAdminWorkspace() ? route('admin.dashboard') : route('dashboard')) }}"
                   aria-label="Kembali ke dashboard"
                   title="Kembali ke dashboard"
                   class="inline-flex items-center justify-center gap-1.5 min-w-[40px] min-h-[40px] px-3 rounded-full border border-[#d8d3f2] bg-[#f5f5ff] text-[#232142] hover:bg-[#e9e5ff] hover:border-[#6e56cf] transition text-xs font-semibold shrink-0">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="19" y1="12" x2="5" y2="12"/>
                        <polyline points="12 19 5 12 12 5"/>
                    </svg>
                    <span class="hidden sm:inline">Beranda</span>
                </a>

                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-10 h-10 rounded-full bg-[#e9e5ff] border border-[#dcd8f5] grid place-items-center shrink-0 overflow-hidden p-0.5">
                        <img src="{{ asset('images/mascots/Mochi_Default.svg') }}" alt="Mochi Asisten BCR Petcare" title="Klik Mochi!" class="cc-mascot w-9 h-9 object-contain" />
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-sm sm:text-base font-bold text-[#232142] truncate leading-tight">Asisten BCR Petcare</h1>
                        <p class="text-[11px] text-[#55527a] truncate hidden sm:block">Skrining awal khusus kucing &amp; anjing</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <button type="button" class="theme-toggle" data-theme-toggle aria-label="Ganti tema terang atau gelap">
                    <span class="theme-toggle__opt theme-toggle__opt--dark">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                        <span class="sr-only">Aktifkan mode gelap</span>
                    </span>
                    <span class="theme-toggle__opt theme-toggle__opt--light">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                        <span class="sr-only">Aktifkan mode terang</span>
                    </span>
                </button>
                @if (!empty($isMockMode))
                    <span id="chat-mode-badge"
                          data-mode="mock"
                          title="Chatbot berjalan dalam mode simulasi offline"
                          class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 min-h-[34px] rounded-full text-[11px] font-bold bg-[#fef3c7] text-[#92400e] border border-[#fcd34d]">
                        <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0" aria-hidden="true"></span>
                        <span>Simulasi</span>
                    </span>
                @else
                    <span id="chat-mode-badge"
                          data-mode="live"
                          title="Chatbot terhubung ke Gemini API"
                          class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 min-h-[34px] rounded-full text-[11px] font-bold {{ !empty($isLiveConfigured) ? 'bg-[#E4F6F0] text-[#134e4a] border border-[#8fd4c1]' : 'bg-rose-100 text-rose-900 border border-rose-300' }}">
                        <span class="w-2 h-2 rounded-full {{ !empty($isLiveConfigured) ? 'bg-[#0d9488]' : 'bg-rose-500' }} shrink-0" aria-hidden="true"></span>
                        <span>Live</span>
                    </span>
                @endif

                <a href="{{ route('products.catalog') }}"
                   class="hidden md:inline-flex items-center px-3 min-h-[38px] rounded-full text-xs font-semibold bg-[#f5f5ff] text-[#232142] border border-[#d8d3f2] hover:border-[#6e56cf] hover:text-[#6e56cf] transition">
                    Katalog
                </a>

                @if (Auth::user()->canAccessDokter())
                    <a href="{{ route('dokter.index') }}"
                       class="hidden sm:inline-flex items-center px-3 min-h-[38px] rounded-full text-xs font-semibold bg-[#e9e5ff] text-[#4c35b0] hover:bg-[#d8cffc] transition">
                        Panel Dokter
                    </a>
                @endif

                @if (Auth::user()->canAccessAdminWorkspace())
                    <a href="{{ route('admin.dashboard') }}"
                       class="hidden sm:inline-flex items-center px-3 min-h-[38px] rounded-full text-xs font-semibold bg-[#e9e5ff] text-[#4c35b0] hover:bg-[#d8cffc] transition">
                        Panel Admin
                    </a>
                @endif

                @if (Auth::user()->canAccessKasir())
                    <a href="{{ route('admin.pos.index') }}"
                       class="hidden lg:inline-flex items-center px-3 min-h-[38px] rounded-full text-xs font-semibold bg-[#e9e5ff] text-[#4c35b0] hover:bg-[#d8cffc] transition">
                        Kasir POS
                    </a>
                @endif

                <button type="button" id="btn-reset"
                        title="Mulai percakapan baru"
                        aria-label="Reset percakapan"
                        class="inline-flex items-center justify-center gap-1.5 min-h-[38px] px-3.5 rounded-full bg-[#6e56cf] text-white hover:bg-[#5b44b8] transition text-xs font-semibold shadow-sm">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span>Chat Baru</span>
                </button>
            </div>
        </header>

        <!-- Persistent Alert Banner: Mock / Unconfigured API -->
        <div id="chat-mode-alert"
             class="{{ !empty($isMockMode) ? '' : (!empty($isLiveConfigured) ? 'hidden' : '') }} shrink-0 mx-3 sm:mx-4 mt-2 rounded-2xl px-4 py-2.5 text-xs font-semibold flex flex-wrap items-center justify-between gap-2 {{ !empty($isMockMode) ? 'bg-[#fef3c7] border border-[#fcd34d] text-[#92400e]' : 'bg-rose-50 border border-rose-300 text-rose-900' }}"
             role="status">
            <span id="chat-mode-alert-text">
                @if (!empty($isMockMode))
                    Mode Simulasi Offline aktif (CHAT_MOCK=true) — balasan ini simulasi demo, bukan jawaban live Gemini API.
                @elseif (empty($isLiveConfigured))
                    Layanan Gemini Live belum siap (GEMINI_API_KEY kosong). Hubungi Administrator untuk mengaktifkan API.
                @endif
            </span>
        </div>

        <!-- Empty State with Mochi & Boba Mascots + Species Quick Filter -->
        <div id="chat-empty" class="{{ $messages->isNotEmpty() ? 'hidden' : 'flex' }} flex-1 flex-col items-center justify-center text-center gap-5 px-5 py-8 overflow-y-auto" aria-hidden="{{ $messages->isNotEmpty() ? 'true' : 'false' }}">
            <div class="relative flex items-end justify-center gap-3 pt-2">
                <img src="{{ asset('images/stickers/Sparkle.svg') }}" alt="" width="24" height="24" class="cc-mascot w-6 h-6 object-contain absolute top-0 left-0 opacity-90" aria-hidden="true" />
                <img src="{{ asset('images/mascots/Mochi_HappyAnswer.svg') }}" alt="Mochi" title="Klik Mochi!" width="88" height="88" class="cc-mascot w-20 h-20 sm:w-24 sm:h-24 cc-mascot-bob" />
                <img src="{{ asset('images/mascots/Boba_HappyWag.svg') }}" alt="Boba" title="Klik Boba!" width="76" height="76" class="cc-mascot cc-mascot--alt w-16 h-16 sm:w-20 sm:h-20" />
            </div>

            <div class="space-y-2 max-w-xl">
                <h2 class="text-2xl sm:text-4xl font-bold text-[#232142] tracking-tight leading-tight">
                    Halo {{ Str::words(Auth::user()->name, 1, '') }}, ceritakan <span class="cc-chat-serif">keluhan</span><br class="hidden sm:block"> hewan peliharaanmu
                </h2>
                <p class="text-sm sm:text-[15px] text-[#55527a] max-w-md mx-auto leading-relaxed">
                    Mochi bantu skrining awal dan tanda urgensi (DARURAT, SEGERA, PANTAU) sebelum ke dokter hewan. Riwayat tersimpan otomatis.
                </p>
            </div>

            {{-- Species switcher for prompt chips --}}
            <div class="inline-flex items-center gap-1 p-1 rounded-full bg-[#e9e5ff] border border-[#dcd8f5]" role="group" aria-label="Pilih contoh keluhan berdasarkan hewan">
                <button type="button" class="cc-sp-tab px-4 py-1.5 rounded-full text-xs font-bold bg-white text-[#232142] shadow-sm transition" data-sp-tab="all" aria-pressed="true">Semua</button>
                <button type="button" class="cc-sp-tab px-4 py-1.5 rounded-full text-xs font-bold text-[#55527a] hover:text-[#232142] transition" data-sp-tab="kucing" aria-pressed="false">Kucing</button>
                <button type="button" class="cc-sp-tab px-4 py-1.5 rounded-full text-xs font-bold text-[#55527a] hover:text-[#232142] transition" data-sp-tab="anjing" aria-pressed="false">Anjing</button>
            </div>

            <div id="empty-chips" class="flex flex-wrap gap-2.5 justify-center max-w-xl" role="group" aria-label="Contoh keluhan">
                <button type="button" class="chip-example px-4 py-2.5 rounded-2xl bg-white border border-[#d8d3f2] text-xs sm:text-sm font-semibold text-[#232142] hover:bg-[#e9e5ff] hover:border-[#6e56cf] hover:-translate-y-0.5 transition shadow-sm"
                        data-sp="kucing"
                        data-teks="Kucing saya muntah dan tidak mau makan sejak kemarin">
                    Kucing muntah, tidak mau makan
                </button>
                <button type="button" class="chip-example px-4 py-2.5 rounded-2xl bg-white border border-[#d8d3f2] text-xs sm:text-sm font-semibold text-[#232142] hover:bg-[#e9e5ff] hover:border-[#6e56cf] hover:-translate-y-0.5 transition shadow-sm"
                        data-sp="anjing"
                        data-teks="Anjing saya garuk-garuk terus dan bulunya rontok">
                    Anjing garuk-garuk, bulu rontok
                </button>
                <button type="button" class="chip-example px-4 py-2.5 rounded-2xl bg-white border border-[#d8d3f2] text-xs sm:text-sm font-semibold text-[#232142] hover:bg-[#e9e5ff] hover:border-[#6e56cf] hover:-translate-y-0.5 transition shadow-sm"
                        data-sp="kucing"
                        data-teks="Kucing saya bersin-bersin dan matanya berair">
                    Kucing bersin, mata berair
                </button>
                <button type="button" class="chip-example hidden px-4 py-2.5 rounded-2xl bg-white border border-[#d8d3f2] text-xs sm:text-sm font-semibold text-[#232142] hover:bg-[#e9e5ff] hover:border-[#6e56cf] hover:-translate-y-0.5 transition shadow-sm"
                        data-sp="anjing"
                        data-teks="Anjing saya mencret dan terlihat lemas hari ini">
                    Anjing mencret dan lemas
                </button>
            </div>

            <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/85 border border-[#fecdd3] text-xs font-semibold text-[#881337]">
                <img src="{{ asset('images/mascots/NoHumanMeds.svg') }}" alt="" class="w-5 h-5" aria-hidden="true" />
                <span>Jangan memberi paracetamol atau ibuprofen pada kucing maupun anjing.</span>
            </div>
        </div>

        <!-- Area Percakapan -->
        <main id="chat-container" role="log" aria-live="polite" aria-label="Riwayat percakapan"
              class="{{ $messages->isEmpty() ? 'hidden' : 'flex' }} flex-1 overflow-y-auto px-4 sm:px-6 py-5 flex-col gap-4 overscroll-contain">
            @foreach ($messages as $msg)
                @php
                    $isUser = $msg->role === \App\Models\ChatMessage::ROLE_USER;
                    $urgensi = $msg->urgencyLevel();
                    $mascotFile = ($urgensi === 'DARURAT' || $urgensi === 'SEGERA') ? 'Mochi_AlertVet.svg' : 'Mochi_Default.svg';
                @endphp
                <div class="flex items-end gap-2.5 max-w-[90%] sm:max-w-[82%] {{ $isUser ? 'self-end flex-row-reverse' : 'self-start' }}">
                    @if (!$isUser)
                        <img src="{{ asset('images/mascots/' . $mascotFile) }}" alt="Mochi" width="36" height="36"
                             class="w-9 h-9 rounded-full bg-[#e9e5ff] border border-[#dcd8f5] p-0.5 shrink-0 mb-1" />
                    @endif
                    <div class="{{ $isUser ? 'cc-bubble-user' : 'cc-bubble-model' }} px-4 py-3 text-sm sm:text-[15px] leading-relaxed whitespace-pre-wrap break-words min-w-0">
                        @if (!$isUser && $msg->response_mode === 'mock')
                            <span class="inline-block mb-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#fef3c7] text-[#92400e] border border-[#fcd34d]">
                                Simulasi Mock
                            </span>
                        @endif
                        <div>{{ $msg->content }}</div>

                        @if (!$isUser && !empty($msg->reference_ids) && ($referencesMap ?? collect())->isNotEmpty())
                            @php
                                $usedRefs = collect($msg->reference_ids)->map(fn ($rid) => $referencesMap->get($rid))->filter();
                            @endphp
                            @if ($usedRefs->isNotEmpty())
                                <div class="mt-2.5 pt-2 border-t border-[#e9e5ff] flex flex-wrap gap-1.5">
                                    @foreach ($usedRefs as $uRef)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-semibold bg-[#e9e5ff] text-[#4c35b0]">
                                            Rujukan: {{ $uRef->title }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        @endif

                        @if ($urgensi)
                            @php
                                $badgeLabel = match($urgensi) {
                                    'DARURAT' => 'DARURAT — Segera ke dokter hewan!',
                                    'SEGERA' => 'SEGERA — Periksa dalam 24 jam',
                                    'PANTAU' => 'PANTAU — Observasi 1–2 hari',
                                    default => $urgensi,
                                };
                                $badgeColors = match($urgensi) {
                                    'DARURAT' => 'bg-[#ffe4e6] text-[#881337] border-[#fecdd3]',
                                    'SEGERA' => 'bg-[#fef3c7] text-[#92400e] border-[#fcd34d]',
                                    default => 'bg-[#E4F6F0] text-[#134e4a] border-[#8fd4c1]',
                                };
                            @endphp
                            <div class="mt-2.5 flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badgeColors }}">{{ $badgeLabel }}</span>
                                <a href="{{ Auth::user()->isCustomer() ? route('reservations.create') : route('dashboard') }}"
                                   class="text-[11.5px] font-bold text-[#6e56cf] hover:underline">
                                    {{ Auth::user()->isCustomer() ? 'Buat Reservasi Klinik →' : 'Lanjut ke Dashboard →' }}
                                </a>
                            </div>
                        @endif

                        <div class="mt-1.5 flex justify-end">
                            <span class="text-[10.5px] {{ $isUser ? 'text-white/85' : 'text-[#55527a]/80' }} tabular-nums">
                                {{ $msg->created_at?->format('H:i') }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </main>

        <!-- Indikator Berpikir -->
        <div id="typing-indicator" class="hidden shrink-0 items-center gap-2.5 px-5 py-2 text-xs sm:text-sm text-[#55527a]" aria-live="polite" aria-atomic="true">
            <img src="{{ asset('images/mascots/Mochi_CuriousTilt.svg') }}" alt="" class="w-8 h-8 cc-mascot-bob" aria-hidden="true" />
            <div class="flex items-center gap-1.5 bg-white border border-[#dcd8f5] rounded-full px-3.5 py-1.5 shadow-sm">
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
                <span class="ml-1 font-semibold text-[#232142]">Mochi sedang menganalisis...</span>
            </div>
        </div>

        <!-- Input Area -->
        <footer class="shrink-0 px-3 sm:px-4 pb-3 pt-1.5">
            <form id="chat-form" class="cc-composer rounded-[28px] p-2.5 sm:p-3 flex flex-col gap-2 transition">
                @if (($pets ?? collect())->isNotEmpty())
                    <div class="flex items-center gap-2 px-2 pb-1.5 border-b border-[#e9e5ff] text-xs">
                        <label for="chat-pet-id" class="font-semibold text-[#55527a] shrink-0">Hewan dikonsultasikan:</label>
                        <select id="chat-pet-id" name="pet_id" class="flex-1 max-w-xs rounded-full border-[#d8d3f2] bg-[#f5f5ff] py-1 pl-3 pr-7 text-xs font-semibold text-[#232142] focus:border-[#6e56cf] focus:ring-[#6e56cf]">
                            <option value="">Umum (tanpa profil hewan)</option>
                            @foreach ($pets as $pet)
                                <option value="{{ $pet->id }}">{{ $pet->name }} ({{ $pet->species }} · {{ $pet->displayAge() }})</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <label for="input-message" class="sr-only">Pesan keluhan hewan peliharaan</label>
                <div class="flex items-end gap-2">
                    <textarea
                        id="input-message"
                        name="message"
                        rows="1"
                        maxlength="2000"
                        placeholder="Ketik keluhan kucing atau anjingmu..."
                        autocomplete="off"
                        class="flex-1 resize-none border-0 bg-transparent focus:ring-0 text-base sm:text-[15px] text-[#232142] placeholder:text-[#787499] px-2.5 py-2 max-h-36 leading-relaxed"
                    ></textarea>

                    <button type="submit" id="btn-send" aria-label="Kirim pesan"
                            class="w-11 h-11 rounded-full bg-[#6e56cf] text-white flex items-center justify-center shrink-0 hover:bg-[#4c35b0] disabled:opacity-50 disabled:cursor-not-allowed transition shadow-md">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="12" y1="19" x2="12" y2="5"/>
                            <polyline points="5 12 12 5 19 12"/>
                        </svg>
                    </button>
                </div>
            </form>

            <p role="note" class="mt-1.5 text-center text-[11px] text-[#55527a]">
                Skrining awal non-diagnosis — konsultasikan langsung ke dokter hewan bila darurat atau tidak membaik.
            </p>
        </footer>
    </div>

    <!-- Toast Region -->
    <div id="toast-region" class="toast-region" role="region" aria-label="Notifikasi"></div>
    <div id="sr-live-alert" class="sr-only" aria-live="assertive"></div>

    <!-- Modal Konfirmasi Reset -->
    <dialog id="dialog-reset" class="catcare-dialog" aria-labelledby="dialog-reset-title">
        <div class="rounded-3xl p-6 flex flex-col gap-4 bg-white border border-[#dcd8f5] shadow-xl">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/mascots/Mochi_CuriousTilt.svg') }}" alt="" class="w-12 h-12" aria-hidden="true" />
                <h2 id="dialog-reset-title" class="text-lg font-bold text-[#232142]">Mulai percakapan baru?</h2>
            </div>
            <p class="text-sm text-[#55527a] leading-relaxed">
                Seluruh riwayat chat konsultasi Anda pada sesi ini akan dihapus permanen dari database.
            </p>
            <form method="dialog" class="flex flex-wrap gap-3 pt-1">
                <button type="submit" value="cancel" autofocus
                        class="flex-1 min-w-[110px] min-h-[44px] px-4 py-2 rounded-full border border-[#d8d3f2] bg-[#f5f5ff] text-sm font-semibold text-[#232142] hover:bg-[#e9e5ff] transition">
                    Batal
                </button>
                <button type="submit" value="confirm"
                        class="flex-1 min-w-[110px] min-h-[44px] px-4 py-2 rounded-full bg-[#6e56cf] text-sm font-semibold text-white hover:bg-[#4c35b0] transition shadow-sm">
                    Mulai Baru
                </button>
            </form>
        </div>
    </dialog>

    <script>
        (function () {
            const SEND_URL = @json(route('chat.send'));
            const RESET_URL = @json(route('chat.reset'));
            const CTA_URL = @json(Auth::user()->isCustomer() ? route('reservations.create') : route('dashboard'));
            const CTA_LABEL = @json(Auth::user()->isCustomer() ? 'Buat Reservasi Klinik →' : 'Lanjut ke Dashboard →');
            const MASCOT_DEFAULT = @json(asset('images/mascots/Mochi_Default.svg'));
            const MASCOT_ALERT = @json(asset('images/mascots/Mochi_AlertVet.svg'));
            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const FIRST_MSG_KEY = 'catcare_first_message';

            const chatEmpty = document.getElementById('chat-empty');
            const chatContainer = document.getElementById('chat-container');
            const chatForm = document.getElementById('chat-form');
            const inputMessage = document.getElementById('input-message');
            const petSelect = document.getElementById('chat-pet-id');
            const btnSend = document.getElementById('btn-send');
            const btnReset = document.getElementById('btn-reset');
            const typingIndicator = document.getElementById('typing-indicator');
            const dialogReset = document.getElementById('dialog-reset');
            const toastRegion = document.getElementById('toast-region');
            const srLiveAlert = document.getElementById('sr-live-alert');

            let isProcessing = false;

            function formatNow() {
                const d = new Date();
                return String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
            }

            function scrollBottom() {
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }

            function showMessagesPane() {
                if (chatEmpty && !chatEmpty.classList.contains('hidden')) {
                    chatEmpty.classList.add('hidden');
                    chatEmpty.classList.remove('flex');
                    chatEmpty.setAttribute('aria-hidden', 'true');
                }
                if (chatContainer.classList.contains('hidden')) {
                    chatContainer.classList.remove('hidden');
                    chatContainer.classList.add('flex');
                }
            }

            function showEmptyPane() {
                chatContainer.innerHTML = '';
                chatContainer.classList.add('hidden');
                chatContainer.classList.remove('flex');
                chatEmpty.classList.remove('hidden');
                chatEmpty.classList.add('flex');
                chatEmpty.setAttribute('aria-hidden', 'false');
            }

            function extractUrgency(text) {
                const m = text.match(/Tingkat urgensi:\s*(DARURAT|SEGERA|PANTAU)/i);
                return m ? m[1].toUpperCase() : null;
            }

            function showToast(message, isError = false) {
                srLiveAlert.textContent = message;
                const el = document.createElement('div');
                el.className = 'catcare-toast' + (isError ? ' is-error' : '');
                el.setAttribute('popover', 'manual');
                el.textContent = message;
                toastRegion.appendChild(el);
                if (typeof el.showPopover === 'function') {
                    try { el.showPopover(); } catch (_) {}
                }
                setTimeout(() => {
                    if (typeof el.hidePopover === 'function') {
                        try { el.hidePopover(); } catch (_) {}
                    }
                    el.remove();
                }, 4000);
            }

            function appendBubble(role, text, timeStr, meta = {}) {
                showMessagesPane();

                const isUser = role === 'user';
                const urg = role === 'model' ? extractUrgency(text) : null;

                const wrapper = document.createElement('div');
                wrapper.className = 'flex items-end gap-2.5 max-w-[90%] sm:max-w-[82%] ' +
                    (isUser ? 'self-end flex-row-reverse' : 'self-start');

                if (!isUser) {
                    const av = document.createElement('img');
                    av.src = (urg === 'DARURAT' || urg === 'SEGERA') ? MASCOT_ALERT : MASCOT_DEFAULT;
                    av.alt = 'Mochi';
                    av.width = 36;
                    av.height = 36;
                    av.className = 'w-9 h-9 rounded-full bg-[#e9e5ff] border border-[#dcd8f5] p-0.5 shrink-0 mb-1';
                    wrapper.appendChild(av);
                }

                const bubble = document.createElement('div');
                let bubbleClass = 'cc-bubble-model';
                if (role === 'user') bubbleClass = 'cc-bubble-user';
                if (role === 'error') bubbleClass = 'cc-bubble-error';

                bubble.className = bubbleClass + ' px-4 py-3 text-sm sm:text-[15px] leading-relaxed whitespace-pre-wrap break-words min-w-0';

                if (role === 'model' && meta.mode === 'mock') {
                    const mockTag = document.createElement('span');
                    mockTag.className = 'inline-block mb-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#fef3c7] text-[#92400e] border border-[#fcd34d]';
                    mockTag.textContent = 'Simulasi Mock';
                    bubble.appendChild(mockTag);
                }

                const bodyEl = document.createElement('div');
                bodyEl.textContent = text;
                bubble.appendChild(bodyEl);

                if (role === 'model' && Array.isArray(meta.references) && meta.references.length > 0) {
                    const refsWrap = document.createElement('div');
                    refsWrap.className = 'mt-2.5 pt-2 border-t border-[#e9e5ff] flex flex-wrap gap-1.5';
                    meta.references.forEach((ref) => {
                        const tag = document.createElement('span');
                        tag.className = 'px-2.5 py-0.5 rounded-full text-[10.5px] font-semibold bg-[#e9e5ff] text-[#4c35b0]';
                        tag.textContent = 'Rujukan: ' + ref.title;
                        refsWrap.appendChild(tag);
                    });
                    bubble.appendChild(refsWrap);
                }

                if (urg) {
                    const badgeWrap = document.createElement('div');
                    badgeWrap.className = 'mt-2.5 flex flex-wrap items-center gap-2';
                    const badge = document.createElement('span');
                    const colorCls = {
                        DARURAT: 'bg-[#ffe4e6] text-[#881337] border-[#fecdd3]',
                        SEGERA: 'bg-[#fef3c7] text-[#92400e] border-[#fcd34d]',
                        PANTAU: 'bg-[#E4F6F0] text-[#134e4a] border-[#8fd4c1]',
                    }[urg] || 'bg-[#e9e5ff] text-[#4c35b0] border-[#dcd8f5]';
                    badge.className = 'inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border ' + colorCls;
                    badge.textContent = {
                        DARURAT: 'DARURAT — Segera ke dokter hewan!',
                        SEGERA: 'SEGERA — Periksa dalam 24 jam',
                        PANTAU: 'PANTAU — Observasi 1–2 hari'
                    }[urg] || urg;
                    badgeWrap.appendChild(badge);
                    const cta = document.createElement('a');
                    cta.href = CTA_URL;
                    cta.className = 'text-[11.5px] font-bold text-[#6e56cf] hover:underline';
                    cta.textContent = CTA_LABEL;
                    badgeWrap.appendChild(cta);
                    bubble.appendChild(badgeWrap);
                }

                const timeRow = document.createElement('div');
                timeRow.className = 'mt-1.5 flex justify-end';
                const timeEl = document.createElement('span');
                timeEl.className = 'text-[10.5px] tabular-nums ' + (isUser ? 'text-white/85' : 'text-[#55527a]/80');
                timeEl.textContent = timeStr || formatNow();
                timeRow.appendChild(timeEl);
                bubble.appendChild(timeRow);

                wrapper.appendChild(bubble);
                chatContainer.appendChild(wrapper);
                scrollBottom();
            }

            function setLoading(active) {
                isProcessing = active;
                btnSend.disabled = active;
                inputMessage.disabled = active;
                typingIndicator.classList.toggle('hidden', !active);
                typingIndicator.classList.toggle('flex', active);
                if (active) scrollBottom();
            }

            async function sendMessage(rawText) {
                const message = (rawText || '').trim();
                if (!message || isProcessing) return;

                appendBubble('user', message, formatNow());
                inputMessage.value = '';
                inputMessage.style.height = 'auto';
                setLoading(true);

                try {
                    const payload = { message };
                    if (petSelect && petSelect.value) {
                        payload.pet_id = Number(petSelect.value);
                    }
                    const response = await fetch(SEND_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                        },
                        body: JSON.stringify(payload),
                    });

                    const data = await response.json().catch(() => ({}));

                    if (response.status === 429) {
                        appendBubble('error', 'Terlalu banyak pesan dalam 1 menit. Tunggu sebentar lalu coba lagi.', formatNow());
                        return;
                    }

                    if (!response.ok) {
                        const errMsg = data.error || data.message || 'Gagal menghubungi Asisten BCR Petcare. Silakan coba lagi.';
                        appendBubble('error', errMsg, formatNow());
                        return;
                    }

                    if (data.reply) {
                        const modeBadge = document.getElementById('chat-mode-badge');
                        const modeAlert = document.getElementById('chat-mode-alert');
                        const modeAlertText = document.getElementById('chat-mode-alert-text');
                        if (modeBadge && data.mode) {
                            const isMock = data.mode === 'mock';
                            modeBadge.dataset.mode = data.mode;
                            modeBadge.className = 'inline-flex items-center gap-1.5 px-2.5 sm:px-3 min-h-[34px] rounded-full text-[11px] font-bold ' +
                                (isMock
                                    ? 'bg-[#fef3c7] text-[#92400e] border border-[#fcd34d]'
                                    : 'bg-[#E4F6F0] text-[#134e4a] border border-[#8fd4c1]');
                            modeBadge.innerHTML = '<span class="w-2 h-2 rounded-full ' + (isMock ? 'bg-amber-500' : 'bg-[#0d9488]') + ' shrink-0" aria-hidden="true"></span><span>' + (isMock ? 'Simulasi' : 'Live') + '</span>';

                            if (modeAlert && modeAlertText) {
                                if (isMock) {
                                    modeAlert.className = 'shrink-0 mx-3 sm:mx-4 mt-2 rounded-2xl px-4 py-2.5 text-xs font-semibold flex flex-wrap items-center justify-between gap-2 bg-[#fef3c7] border border-[#fcd34d] text-[#92400e]';
                                    modeAlertText.textContent = 'Mode Simulasi Offline aktif (CHAT_MOCK=true) — balasan ini simulasi demo, bukan jawaban live Gemini API.';
                                } else {
                                    modeAlert.classList.add('hidden');
                                }
                            }
                        }
                        appendBubble('model', data.reply, data.reply_time || formatNow(), {
                            mode: data.mode || 'live',
                            references: data.references || [],
                        });
                    } else {
                        appendBubble('error', 'Respons AI kosong. Silakan coba kirim ulang.', formatNow());
                    }
                } catch (_) {
                    appendBubble('error', 'Koneksi terputus atau waktu habis. Periksa jaringan lalu coba lagi.', formatNow());
                } finally {
                    setLoading(false);
                    inputMessage.focus();
                }
            }

            chatForm.addEventListener('submit', (e) => {
                e.preventDefault();
                sendMessage(inputMessage.value);
            });

            inputMessage.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    if (e.isComposing || e.keyCode === 229) return;
                    chatForm.requestSubmit();
                }
            });

            inputMessage.addEventListener('input', () => {
                inputMessage.style.height = 'auto';
                inputMessage.style.height = Math.min(inputMessage.scrollHeight, 140) + 'px';
            });

            // Species quick-prompt filter on empty screen
            const spTabs = [...document.querySelectorAll('.cc-sp-tab')];
            const promptChips = [...document.querySelectorAll('#empty-chips .chip-example')];
            spTabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const sp = tab.dataset.spTab;
                    spTabs.forEach((t) => {
                        const active = t === tab;
                        t.setAttribute('aria-pressed', String(active));
                        t.className = 'cc-sp-tab px-4 py-1.5 rounded-full text-xs font-bold transition ' +
                            (active ? 'bg-white text-[#232142] shadow-sm' : 'text-[#55527a] hover:text-[#232142]');
                    });
                    let shown = 0;
                    promptChips.forEach((chip) => {
                        const match = sp === 'all' ? shown < 3 : chip.dataset.sp === sp;
                        chip.classList.toggle('hidden', !match);
                        if (match) shown++;
                    });
                });
            });

            promptChips.forEach((chip) => {
                chip.addEventListener('click', () => {
                    sendMessage(chip.getAttribute('data-teks'));
                });
            });

            if (dialogReset && !('closedBy' in HTMLDialogElement.prototype)) {
                const outside = (e) => {
                    const r = dialogReset.getBoundingClientRect();
                    return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
                };
                let pressedOutside = false;
                dialogReset.addEventListener('pointerdown', (e) => { pressedOutside = outside(e); });
                dialogReset.addEventListener('pointerup', (e) => {
                    if (pressedOutside && outside(e)) {
                        dialogReset.returnValue = '';
                        dialogReset.close();
                    }
                });
            }

            if (dialogReset) {
                dialogReset.addEventListener('close', async () => {
                    const choice = dialogReset.returnValue;
                    dialogReset.returnValue = '';
                    if (choice !== 'confirm') return;

                    try {
                        const res = await fetch(RESET_URL, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': CSRF_TOKEN,
                            },
                        });
                        if (res.ok) {
                            showEmptyPane();
                            showToast('Percakapan baru dimulai.');
                        } else {
                            showToast('Gagal mereset percakapan.', true);
                        }
                    } catch (_) {
                        showToast('Terjadi kesalahan jaringan saat mereset.', true);
                    }
                });
            }

            btnReset.addEventListener('click', () => {
                if (isProcessing) return;
                if (dialogReset && typeof dialogReset.showModal === 'function') {
                    dialogReset.returnValue = '';
                    dialogReset.showModal();
                } else if (window.confirm('Mulai percakapan baru? Riwayat chat akan dihapus.')) {
                    fetch(RESET_URL, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    }).then((r) => { if (r.ok) showEmptyPane(); });
                }
            });

            window.addEventListener('DOMContentLoaded', () => {
                scrollBottom();
                let firstMsg = null;
                try {
                    firstMsg = sessionStorage.getItem(FIRST_MSG_KEY);
                    if (firstMsg) sessionStorage.removeItem(FIRST_MSG_KEY);
                } catch (_) {}

                if (firstMsg) {
                    sendMessage(firstMsg);
                } else {
                    inputMessage.focus();
                }
            });

            const metaScheme = document.querySelector('meta[name="color-scheme"]');
            const metaTheme = document.querySelector('meta[name="theme-color"]');
            const mqDark = matchMedia('(prefers-color-scheme: dark)');
            const mqReduce = matchMedia('(prefers-reduced-motion: reduce)');
            const getRendered = () => (metaScheme?.content === 'dark' || metaScheme?.content === 'light') ? metaScheme.content : (mqDark.matches ? 'dark' : 'light');
            const applyChatTheme = (target) => {
                try {
                    if (target === (mqDark.matches ? 'dark' : 'light')) {
                        localStorage.removeItem('color-scheme');
                        if (metaScheme) metaScheme.content = 'light dark';
                    } else {
                        localStorage.setItem('color-scheme', target);
                        if (metaScheme) metaScheme.content = target;
                    }
                } catch (_) {
                    if (metaScheme) metaScheme.content = target;
                }
                if (metaTheme) metaTheme.content = getRendered() === 'dark' ? '#131215' : '#f5f5ff';
            };
            document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = getRendered() === 'dark' ? 'light' : 'dark';
                    if (!document.startViewTransition || mqReduce.matches) { applyChatTheme(target); return; }
                    const r = btn.getBoundingClientRect();
                    const x = r.left + r.width / 2, y = r.top + r.height / 2;
                    const end = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));
                    document.startViewTransition(() => applyChatTheme(target)).ready.then(() => {
                        document.documentElement.animate(
                            { clipPath: [`circle(0px at ${x}px ${y}px)`, `circle(${end}px at ${x}px ${y}px)`] },
                            { duration: 550, easing: 'cubic-bezier(.65,0,.35,1)', pseudoElement: '::view-transition-new(root)' }
                        );
                    }).catch(() => {});
                });
            });
            addEventListener('storage', (e) => {
                if (e.key === 'color-scheme' && metaScheme) {
                    metaScheme.content = (e.newValue === 'dark' || e.newValue === 'light') ? e.newValue : 'light dark';
                    if (metaTheme) metaTheme.content = getRendered() === 'dark' ? '#131215' : '#f5f5ff';
                }
            });

            // Interactive Mascot Bounce & Sparkle Burst (matching landing & customer pages)
            const BURST_COLORS = ['#8f79f5', '#f2b6df', '#8fd4c1', '#fcd34d', '#9ec2ff'];
            document.addEventListener('click', (e) => {
                const m = e.target.closest?.('.cc-mascot');
                if (!m || mqReduce.matches) return;
                m.animate([
                    { transform: 'scale(1) rotate(0deg)' },
                    { transform: 'scale(1.18, 0.84) rotate(-8deg)' },
                    { transform: 'scale(0.92, 1.12) rotate(7deg)' },
                    { transform: 'scale(1.05, 0.96) rotate(-3deg)' },
                    { transform: 'scale(1) rotate(0deg)' },
                ], { duration: 520, easing: 'cubic-bezier(.16,1,.3,1)' });
                const r = m.getBoundingClientRect();
                const cx = r.left + r.width / 2;
                const cy = r.top + r.height / 2;
                for (let i = 0; i < 8; i++) {
                    const dot = document.createElement('span');
                    dot.className = 'cc-burst-dot';
                    dot.style.left = `${cx}px`;
                    dot.style.top = `${cy}px`;
                    dot.style.background = BURST_COLORS[i % BURST_COLORS.length];
                    document.body.appendChild(dot);
                    const ang = (Math.PI * 2 * i) / 8 + (Math.random() - 0.5) * 0.35;
                    const dist = 34 + Math.random() * 26;
                    dot.animate([
                        { transform: 'translate(-50%,-50%) scale(1)', opacity: 1 },
                        { transform: `translate(calc(-50% + ${Math.cos(ang) * dist}px), calc(-50% + ${Math.sin(ang) * dist - 10}px)) scale(0.2)`, opacity: 0 },
                    ], { duration: 520, easing: 'cubic-bezier(.16,1,.3,1)' }).onfinish = () => dot.remove();
                }
            });
        })();
    </script>
</body>
</html>
