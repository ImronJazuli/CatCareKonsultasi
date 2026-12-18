<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#f5f5ff" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Konsultasi AI — Cat Care Konsultasi</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='16' fill='%236e56cf'/%3E%3Ctext x='16' y='22' text-anchor='middle' font-size='18' fill='white'%3E🐾%3C/text%3E%3C/svg%3E" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-[#2a2a4a] antialiased h-[100dvh] overflow-hidden flex flex-col items-center">
    <div class="gt-bg" id="gtBg" aria-hidden="true">
        <canvas class="gt-bg__canvas"></canvas>
        <div class="gt-bg__veil"></div>
    </div>

    <div id="chat-app" class="flex flex-col w-full max-w-[880px] h-[100dvh] relative overflow-hidden">
        <!-- Header Chat -->
        <header class="shrink-0 flex items-center justify-between gap-2 px-4 py-2.5 glass-strong border-b border-white/75 rounded-b-2xl sm:mt-2 sm:mx-3 sm:rounded-full">
            <div class="flex items-center gap-2 min-w-0">
                <a href="{{ Auth::user()->isDokter() ? route('dokter.index') : (Auth::user()->canAccessAdminWorkspace() ? route('admin.dashboard') : route('dashboard')) }}"
                   aria-label="Kembali ke dashboard"
                   title="Kembali ke dashboard"
                   class="inline-flex items-center justify-center gap-1.5 min-w-[40px] min-h-[40px] px-3 rounded-full border border-[#d5d2ec] bg-white/75 text-[#2a2a4a] hover:bg-[#e4dfff] hover:border-[#6e56cf] transition text-xs font-semibold shrink-0">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="19" y1="12" x2="5" y2="12"/>
                        <polyline points="12 19 5 12 12 5"/>
                    </svg>
                    <span class="hidden sm:inline">Beranda</span>
                </a>

                <div class="flex items-center gap-2 min-w-0">
                    <x-application-logo class="w-7 h-7 shrink-0" />
                    <div class="min-w-0">
                        <h1 class="text-sm sm:text-base font-bold text-[#2a2a4a] truncate leading-tight">Asisten Cat Care</h1>
                        <p class="text-[11px] text-[#59597a] truncate hidden sm:block">Skrining awal kesehatan kucing &amp; anjing</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @if (!empty($isMockMode))
                    <span id="chat-mode-badge"
                          data-mode="mock"
                          title="Chatbot berjalan dalam mode simulasi offline"
                          class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 min-h-[34px] rounded-full text-[11px] font-semibold bg-amber-100 text-amber-900 border border-amber-300">
                        <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0" aria-hidden="true"></span>
                        <span>Simulasi</span>
                    </span>
                @else
                    <span id="chat-mode-badge"
                          data-mode="live"
                          title="Chatbot terhubung ke Gemini API"
                          class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 min-h-[34px] rounded-full text-[11px] font-semibold {{ !empty($isLiveConfigured) ? 'bg-emerald-100 text-emerald-900 border border-emerald-300' : 'bg-rose-100 text-rose-900 border border-rose-300' }}">
                        <span class="w-2 h-2 rounded-full {{ !empty($isLiveConfigured) ? 'bg-emerald-500' : 'bg-rose-500' }} shrink-0" aria-hidden="true"></span>
                        <span>Live</span>
                    </span>
                @endif

                @if (Auth::user()->canAccessDokter())
                    <a href="{{ route('dokter.index') }}"
                       class="hidden sm:inline-flex items-center px-3 min-h-[38px] rounded-full text-xs font-semibold bg-[#e4dfff] text-[#4c35b0] hover:bg-[#d7cffd] transition">
                        Panel Dokter
                    </a>
                @endif

                @if (Auth::user()->canAccessAdminWorkspace())
                    <a href="{{ route('admin.dashboard') }}"
                       class="hidden sm:inline-flex items-center px-3 min-h-[38px] rounded-full text-xs font-semibold bg-[#e4dfff] text-[#4c35b0] hover:bg-[#d7cffd] transition">
                        Panel Admin
                    </a>
                @endif

                @if (Auth::user()->canAccessKasir())
                    <a href="{{ route('admin.pos.index') }}"
                       class="hidden sm:inline-flex items-center px-3 min-h-[38px] rounded-full text-xs font-semibold bg-[#e4dfff] text-[#4c35b0] hover:bg-[#d7cffd] transition">
                        Kasir POS
                    </a>
                @endif

                <button type="button" id="btn-reset"
                        title="Mulai percakapan baru"
                        aria-label="Reset percakapan"
                        class="inline-flex items-center justify-center gap-1.5 min-h-[40px] px-3.5 rounded-full border border-[#d5d2ec] bg-white/80 text-[#2a2a4a] hover:bg-[#e4dfff] hover:border-[#6e56cf] transition text-xs font-semibold">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span>Chat Baru</span>
                </button>
            </div>
        </header>

        <!-- Empty State -->
        <div id="chat-empty" class="{{ $messages->isNotEmpty() ? 'hidden' : 'flex' }} flex-1 flex-col items-center justify-center text-center gap-4 px-5 py-8 overflow-y-auto" aria-hidden="{{ $messages->isNotEmpty() ? 'true' : 'false' }}">
            <div class="w-16 h-16 rounded-full bg-[#e4dfff] flex items-center justify-center shadow-sm" aria-hidden="true">
                <x-application-logo class="w-11 h-11" />
            </div>
            <h2 class="text-xl sm:text-2xl font-bold text-[#2a2a4a] tracking-tight">
                Halo {{ Str::words(Auth::user()->name, 1, '') }}, ada keluhan apa<br>pada hewanmu?
            </h2>
            <p class="text-sm text-[#59597a] max-w-md">
                Ceritakan kondisi kucing atau anjingmu. Riwayat konsultasi ini otomatis tersimpan ke akunmu.
            </p>
            <div id="empty-chips" class="flex flex-wrap gap-2 justify-center max-w-lg" role="group" aria-label="Contoh keluhan">
                <button type="button" class="chip-example px-4 py-2 rounded-full bg-white/85 border border-[#d5d2ec] text-xs sm:text-sm font-medium text-[#2a2a4a] hover:bg-[#e4dfff] hover:border-[#6e56cf] transition"
                        data-teks="Kucing saya muntah dan tidak mau makan sejak kemarin">
                    Kucing muntah, tidak mau makan
                </button>
                <button type="button" class="chip-example px-4 py-2 rounded-full bg-white/85 border border-[#d5d2ec] text-xs sm:text-sm font-medium text-[#2a2a4a] hover:bg-[#e4dfff] hover:border-[#6e56cf] transition"
                        data-teks="Anjing saya garuk-garuk terus dan bulunya rontok">
                    Anjing garuk-garuk, bulu rontok
                </button>
                <button type="button" class="chip-example px-4 py-2 rounded-full bg-white/85 border border-[#d5d2ec] text-xs sm:text-sm font-medium text-[#2a2a4a] hover:bg-[#e4dfff] hover:border-[#6e56cf] transition"
                        data-teks="Kucing saya bersin-bersin dan matanya berair">
                    Kucing bersin, mata berair
                </button>
            </div>
        </div>

        <!-- Area Percakapan -->
        <main id="chat-container" role="log" aria-live="polite" aria-label="Riwayat percakapan"
              class="{{ $messages->isEmpty() ? 'hidden' : 'flex' }} flex-1 overflow-y-auto px-4 py-5 flex-col gap-4 overscroll-contain">
            @foreach ($messages as $msg)
                @php
                    $isUser = $msg->role === \App\Models\ChatMessage::ROLE_USER;
                    $urgensi = $msg->urgencyLevel();
                @endphp
                <div class="flex flex-col max-w-[85%] sm:max-w-[78%] {{ $isUser ? 'self-end items-end' : 'self-start items-start' }}">
                    <div class="{{ $isUser ? 'chat-bubble-user' : 'chat-bubble-model' }} px-4 py-3 text-sm sm:text-[15px] leading-relaxed whitespace-pre-wrap break-words">
                        <div>{{ $msg->content }}</div>

                        @if ($urgensi)
                            @php
                                $badgeLabel = match($urgensi) {
                                    'DARURAT' => 'DARURAT — Segera ke dokter hewan!',
                                    'SEGERA' => 'SEGERA — Periksa dalam 24 jam',
                                    'PANTAU' => 'PANTAU — Observasi 1–2 hari',
                                    default => $urgensi,
                                };
                            @endphp
                            <div class="mt-2">
                                <span class="badge-urgensi badge-{{ $urgensi }}">{{ $badgeLabel }}</span>
                            </div>
                        @endif

                        <div class="mt-1.5 flex justify-end">
                            <span class="text-[10px] {{ $isUser ? 'text-white/85' : 'text-[#59597a]/80' }} tabular-nums">
                                {{ $msg->created_at?->format('H:i') }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </main>

        <!-- Indikator Berpikir -->
        <div id="typing-indicator" class="hidden shrink-0 flex items-center gap-1.5 px-5 py-1.5 text-xs sm:text-sm text-[#59597a]" aria-live="polite" aria-atomic="true">
            <span class="typing-dot"></span>
            <span class="typing-dot"></span>
            <span class="typing-dot"></span>
            <span class="ml-1 font-medium">Asisten Cat Care sedang menganalisis...</span>
        </div>

        <!-- Input Area -->
        <footer class="shrink-0 px-3 sm:px-4 pb-3 pt-1.5">
            <form id="chat-form" class="glass-strong rounded-3xl p-2.5 sm:p-3 flex flex-col gap-2">
                <label for="input-message" class="sr-only">Pesan keluhan hewan peliharaan</label>
                <div class="flex items-end gap-2">
                    <textarea
                        id="input-message"
                        name="message"
                        rows="1"
                        maxlength="2000"
                        placeholder="Ketik keluhan kucing atau anjingmu..."
                        autocomplete="off"
                        class="flex-1 resize-none border-0 bg-transparent focus:ring-0 text-base sm:text-[15px] text-[#2a2a4a] placeholder:text-[#59597a] px-2 py-1.5 max-h-36 leading-relaxed"
                    ></textarea>

                    <button type="submit" id="btn-send" aria-label="Kirim pesan"
                            class="w-11 h-11 rounded-full bg-[#6e56cf] text-white flex items-center justify-center shrink-0 hover:bg-[#5b44b8] disabled:opacity-50 disabled:cursor-not-allowed transition shadow-md">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="12" y1="19" x2="12" y2="5"/>
                            <polyline points="5 12 12 5 19 12"/>
                        </svg>
                    </button>
                </div>
            </form>

            <p role="note" class="mt-1.5 text-center text-[11px] text-[#59597a]">
                Bukan diagnosis medis. Konsultasikan ke dokter hewan untuk pemeriksaan langsung.
            </p>
        </footer>
    </div>

    <!-- Toast Region (popover="manual" + live fallback) -->
    <div id="toast-region" class="toast-region" role="region" aria-label="Notifikasi"></div>
    <div id="sr-live-alert" class="sr-only" aria-live="assertive"></div>

    <!-- Modal Konfirmasi Reset (<dialog> native, tanpa role/aria-modal manual) -->
    <dialog id="dialog-reset" class="catcare-dialog" aria-labelledby="dialog-reset-title">
        <div class="glass-strong rounded-3xl p-6 flex flex-col gap-4 bg-white/95">
            <h1 id="dialog-reset-title" class="text-lg font-bold text-[#2a2a4a]">Mulai percakapan baru?</h1>
            <p class="text-sm text-[#59597a] leading-relaxed">
                Seluruh riwayat chat konsultasi Anda pada sesi ini akan dihapus permanen dari database.
            </p>
            <form method="dialog" class="flex flex-wrap gap-3 pt-1">
                <button type="submit" value="cancel" autofocus
                        class="flex-1 min-w-[110px] min-h-[44px] px-4 py-2 rounded-full border border-[#d5d2ec] bg-white text-sm font-semibold text-[#2a2a4a] hover:bg-[#f0f0fa] transition">
                    Batal
                </button>
                <button type="submit" value="confirm"
                        class="flex-1 min-w-[110px] min-h-[44px] px-4 py-2 rounded-full bg-[#6e56cf] text-sm font-semibold text-white hover:bg-[#5b44b8] transition shadow-sm">
                    Mulai Baru
                </button>
            </form>
        </div>
    </dialog>

    <script src="{{ asset('js/bg-tiles.js') }}" defer></script>
    <script>
        (function () {
            const SEND_URL = @json(route('chat.send'));
            const RESET_URL = @json(route('chat.reset'));
            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const FIRST_MSG_KEY = 'catcare_first_message';

            const chatEmpty = document.getElementById('chat-empty');
            const chatContainer = document.getElementById('chat-container');
            const chatForm = document.getElementById('chat-form');
            const inputMessage = document.getElementById('input-message');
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

            function appendBubble(role, text, timeStr) {
                showMessagesPane();

                const wrapper = document.createElement('div');
                const isUser = role === 'user';
                wrapper.className = 'flex flex-col max-w-[85%] sm:max-w-[78%] ' +
                    (isUser ? 'self-end items-end' : 'self-start items-start');

                const bubble = document.createElement('div');
                let bubbleClass = 'chat-bubble-model';
                if (role === 'user') bubbleClass = 'chat-bubble-user';
                if (role === 'error') bubbleClass = 'chat-bubble-error';

                bubble.className = bubbleClass + ' px-4 py-3 text-sm sm:text-[15px] leading-relaxed whitespace-pre-wrap break-words';

                const bodyEl = document.createElement('div');
                bodyEl.textContent = text;
                bubble.appendChild(bodyEl);

                if (role === 'model') {
                    const urg = extractUrgency(text);
                    if (urg) {
                        const badgeWrap = document.createElement('div');
                        badgeWrap.className = 'mt-2';
                        const badge = document.createElement('span');
                        badge.className = 'badge-urgensi badge-' + urg;
                        badge.textContent = {
                            DARURAT: 'DARURAT — Segera ke dokter hewan!',
                            SEGERA: 'SEGERA — Periksa dalam 24 jam',
                            PANTAU: 'PANTAU — Observasi 1–2 hari'
                        }[urg] || urg;
                        badgeWrap.appendChild(badge);
                        bubble.appendChild(badgeWrap);
                    }
                }

                const timeRow = document.createElement('div');
                timeRow.className = 'mt-1.5 flex justify-end';
                const timeEl = document.createElement('span');
                timeEl.className = 'text-[10px] tabular-nums ' + (isUser ? 'text-white/85' : 'text-[#59597a]/80');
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
                    const response = await fetch(SEND_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                        },
                        body: JSON.stringify({ message }),
                    });

                    const data = await response.json().catch(() => ({}));

                    if (response.status === 429) {
                        appendBubble('error', 'Terlalu banyak pesan dalam 1 menit. Tunggu sebentar lalu coba lagi.', formatNow());
                        return;
                    }

                    if (!response.ok) {
                        const errMsg = data.error || data.message || 'Gagal menghubungi Asisten Cat Care. Silakan coba lagi.';
                        appendBubble('error', errMsg, formatNow());
                        return;
                    }

                    if (data.reply) {
                        const modeBadge = document.getElementById('chat-mode-badge');
                        if (modeBadge && data.mode) {
                            const isMock = data.mode === 'mock';
                            modeBadge.dataset.mode = data.mode;
                            modeBadge.className = 'inline-flex items-center gap-1.5 px-2.5 sm:px-3 min-h-[34px] rounded-full text-[11px] font-semibold ' +
                                (isMock
                                    ? 'bg-amber-100 text-amber-900 border border-amber-300'
                                    : 'bg-emerald-100 text-emerald-900 border border-emerald-300');
                            modeBadge.innerHTML = '<span class="w-2 h-2 rounded-full ' + (isMock ? 'bg-amber-500' : 'bg-emerald-500') + ' shrink-0" aria-hidden="true"></span><span>' + (isMock ? 'Simulasi' : 'Live') + '</span>';
                        }
                        appendBubble('model', data.reply, data.reply_time || formatNow());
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

            document.querySelectorAll('#empty-chips .chip-example').forEach((chip) => {
                chip.addEventListener('click', () => {
                    sendMessage(chip.getAttribute('data-teks'));
                });
            });

            // Light dismiss fallback for dialog without native closedby support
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
        })();
    </script>
</body>
</html>
