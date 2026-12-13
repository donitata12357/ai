<?php
header('Content-Type: text/html; charset=utf-8');
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html lang="id" class="">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#2563eb">
    <title>dompul.shop - PPOB</title>
    <script src="/block404_guard.js"></script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = { darkMode: 'class' };
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <style>
    body{font-family:'Inter','Segoe UI',ui-sans-serif,system-ui,-apple-system,sans-serif;-webkit-tap-highlight-color:transparent;background-color:#f8fafc}
    html.dark body{background-color:#111827}
    .app-container{max-width:480px;margin:0 auto;min-height:100vh;position:relative;box-shadow:0 0 25px rgba(0,0,0,0.06);overflow-x:clip;background-color:#ffffff}
    html.dark .app-container{background-color:#030712;box-shadow:0 0 25px rgba(0,0,0,0.5)}
    .bg-gradient-brand{background:linear-gradient(135deg,#2563eb 0%,#1e40af 100%)}
    html.dark .bg-gradient-brand{background:linear-gradient(135deg,#1d4ed8 0%,#172554 100%)}
    .no-scrollbar::-webkit-scrollbar{display:none}.no-scrollbar{-ms-overflow-style:none;scrollbar-width:none}
    .qris-btn{background:linear-gradient(135deg,#ef4444 0%,#dc2626 100%);box-shadow:0 2px 10px rgba(220,38,38,0.35);border:2px solid #fff}
    html.dark .qris-btn{border-color:#1f2937}
    .input-group{position:relative}
    .input-group .ig-icon{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:#94a3b8;transition:.3s;z-index:10;pointer-events:none}
    .input-group input{padding-left:44px}
    html.dark .input-group .ig-icon{color:#6b7280}
    @keyframes pop-in{from{opacity:0;transform:scale(.92) translateY(16px)}to{opacity:1;transform:scale(1) translateY(0)}}
    .animate-pop-in{animation:pop-in .35s cubic-bezier(.175,.885,.32,1.275) forwards}
    @keyframes fadeInDown{from{opacity:0;transform:translateY(-10px)}to{opacity:1;transform:translateY(0)}}
    .animate-fade-in-down{animation:fadeInDown .25s ease-out forwards}
    .marquee{display:inline-block;padding-left:100%;animation:mq 22s linear infinite;white-space:nowrap}
    @keyframes mq{to{transform:translateX(-100%)}}
    .mask-edges{-webkit-mask-image:linear-gradient(to right,transparent,black 5%,black 95%,transparent);mask-image:linear-gradient(to right,transparent,black 5%,black 95%,transparent)}
    .spin{animation:sp .8s linear infinite}@keyframes sp{to{transform:rotate(360deg)}}
    .card{position:relative;background:#fff;border-radius:1.5rem;box-shadow:0 1px 3px rgba(15,23,42,.08);border:1px solid #f1f5f9}
    html.dark .card{background:#111827;border-color:#1f2937;color:#f9fafb}
    .inp{width:100%;border:1.5px solid #e2e8f0;border-radius:1rem;padding:.75rem 1rem;font-size:.9rem;outline:none;background:#f8fafc;color:#1e293b;transition:all .2s ease}
    .inp:hover{border-color:#cbd5e1;background:#fff}
    .inp:focus{border-color:#2563eb;background:#fff;box-shadow:0 0 0 4px rgba(37,99,235,.15)}
    html.dark .inp{background:#1f2937;border-color:#374151;color:#f9fafb}
    html.dark .inp:focus{background:#1f2937;border-color:#3b82f6}
    .btn{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;font-weight:700;border-radius:.95rem;padding:.75rem 1.25rem;transition:all .2s ease;font-size:.875rem;border:1px solid transparent;cursor:pointer}
    .btn:active{transform:scale(.97)}
    .btn-p{background:linear-gradient(135deg,#2563eb,#1e40af);color:#fff;box-shadow:0 4px 14px rgba(37,99,235,.28)}
    .btn-p:hover{filter:brightness(1.06)}
    .btn-p:disabled{opacity:.55;pointer-events:none;box-shadow:none}
    .btn-o{border:1.5px solid #2563eb;color:#2563eb;background:#fff}.btn-o:hover{background:#eff6ff}
    html.dark .btn-o{background:#111827;color:#60a5fa;border-color:#3b82f6}
    .btn-g{background:#f1f5f9;color:#475569;border-color:#e2e8f0}.btn-g:hover{background:#e2e8f0;color:#0f172a}
    html.dark .btn-g{background:#1f2937;color:#cbd5e1;border-color:#374151}
    .btn-r{background:#fef2f2;color:#ef4444;border-color:#fecaca}.btn-r:hover{background:#fee2e2;color:#b91c1c}
    html.dark .btn-r{background:rgba(127,29,29,.25);color:#f87171;border-color:rgba(239,68,68,.3)}
    .chip{padding:.4rem .9rem;border-radius:999px;font-size:.75rem;font-weight:700;border:1.5px solid #e2e8f0;background:#fff;color:#475569;white-space:nowrap;transition:all .2s ease;cursor:pointer}
    html.dark .chip{background:#1f2937;border-color:#374151;color:#cbd5e1}
    .chip.on{background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;border-color:transparent;box-shadow:0 4px 10px rgba(37,99,235,.25)}
    .badge{font-size:.68rem;font-weight:700;padding:.15rem .55rem;border-radius:999px}
    .b-ok{background:#dcfce7;color:#15803d}.b-no{background:#fee2e2;color:#b91c1c}.b-wa{background:#fef3c7;color:#b45309}.b-in{background:#dbeafe;color:#1d4ed8}
    .snbox{background:#f0fdf4;border:2px dashed #22c55e;border-radius:1rem;padding:.9rem;word-break:break-all;color:#14532d}
    html.dark .snbox{background:rgba(20,83,45,.25);border-color:#16a34a;color:#bbf7d0}
    html.dark #modalRoot .bg-white{background-color:#111827!important;color:#f9fafb}
    html.dark #modalRoot .bg-slate-50{background-color:#1f2937!important;border-color:#374151!important}
    html.dark #modalRoot .text-slate-800,html.dark #modalRoot .text-slate-700{color:#f3f4f6!important}
    html.dark #modalRoot .text-slate-600,html.dark #modalRoot .text-slate-500{color:#9ca3af!important}
    html.dark #modalRoot .border-slate-200,html.dark #modalRoot .border-slate-100{border-color:#374151!important}
    html.dark #modalRoot .bg-emerald-50{background-color:rgba(6,78,59,.35)!important;border-color:#065f46!important}
    html.dark #modalRoot .bg-indigo-50{background-color:rgba(30,58,138,.35)!important;border-color:#1e40af!important}
    html.dark #modalRoot .bg-rose-50{background-color:rgba(127,29,29,.35)!important;border-color:#991b1b!important}
    html.dark #modalRoot input,html.dark #modalRoot select,html.dark #modalRoot textarea{background-color:#1f2937!important;color:#f9fafb!important;border-color:#374151!important}
    html.dark #modalRoot #myQrBox,html.dark #modalRoot #qrBox{background-color:#ffffff!important;padding:.75rem;border-radius:1rem}
    .qris-poster,html.dark .qris-poster,html.dark #modalRoot .qris-poster{position:relative;width:100%;max-width:340px;margin:0 auto;background:#ffffff!important;color:#111827!important;border-radius:1.15rem;border:1px solid #e5e7eb!important;box-shadow:0 12px 30px rgba(15,23,42,.13);overflow:hidden;font-family:'Inter','Segoe UI',system-ui,sans-serif;text-align:center;display:flex;flex-direction:column;justify-content:space-between;min-height:468px;user-select:none}
    .qris-poster .qp-bg{position:absolute;inset:0;width:100%;height:100%;pointer-events:none;z-index:0}
    .qris-poster .qp-layer{position:relative;z-index:2}
    .qris-poster .qp-qr-frame{display:inline-flex;align-items:center;justify-content:center;padding:8px;background:#ffffff!important;border-radius:8px;box-shadow:0 1px 4px rgba(15,23,42,.08);margin:4px auto}
    .qris-poster .qp-qr-frame canvas,.qris-poster .qp-qr-frame img{display:block!important;margin:0 auto}
    .qris-poster .qp-step-ico{width:23px;height:23px;border-radius:9999px;background:#ffffff!important;display:inline-flex;align-items:center;justify-content:center;box-shadow:0 1px 3px rgba(0,0,0,.18);margin-bottom:3px}
    .ak-ticket{position:relative;background:#fff;border:1.5px solid #dbeafe;border-radius:1.25rem;padding:24px 14px 12px;box-shadow:0 6px 18px rgba(0,45,187,.07);overflow:hidden;cursor:pointer;transition:transform .18s ease,border-color .18s ease}
    .ak-ticket:active{transform:scale(.99)}
    .ak-ticket.is-off{opacity:.82;border-color:#e2e8f0}
    html.dark .ak-ticket{background:#111827;border-color:#1e3a8a;box-shadow:0 8px 22px rgba(0,0,0,.45)}
    html.dark .ak-ticket.is-off{border-color:#374151}
    .ak-badge{position:absolute;top:0;left:0;background:linear-gradient(135deg,#001a70 0%,#002dbb 100%);color:#fff;font-size:10px;font-weight:800;padding:4px 13px 4px 11px;border-bottom-right-radius:13px;border-top-left-radius:18px;max-width:82%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;box-shadow:0 2px 6px rgba(0,45,187,.28)}
    .ak-ico{width:38px;height:38px;border-radius:12px;background:linear-gradient(135deg,#eff6ff 0%,#dbeafe 100%);border:1.5px solid #bfdbfe;color:#002dbb;display:grid;place-items:center;font-size:17px;flex-shrink:0}
    html.dark .ak-ico{background:rgba(30,58,138,.45);border-color:#2563eb;color:#60a5fa}
    .ak-stock-pill{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:900;letter-spacing:.02em;color:#fff;box-shadow:0 4px 12px rgba(0,0,0,.16)}
    .ak-stock-ok{background:linear-gradient(135deg,#059669 0%,#10b981 100%);box-shadow:0 4px 12px rgba(16,185,129,.42)}
    .ak-stock-low{background:linear-gradient(135deg,#d97706 0%,#f59e0b 100%);box-shadow:0 4px 12px rgba(245,158,11,.42)}
    .ak-stock-off{background:linear-gradient(135deg,#dc2626 0%,#ef4444 100%);box-shadow:0 4px 12px rgba(239,68,68,.38)}
    .ak-speedbar{background:linear-gradient(135deg,#f8fafc 0%,#eff6ff 100%);border:1px solid #dbeafe;border-radius:11px;padding:7px 10px;font-size:9.5px;font-weight:700;color:#1e3a8a}
    html.dark .ak-speedbar{background:rgba(30,41,59,.7);border-color:#334155;color:#bfdbfe}
    .ak-pfx{display:inline-block;padding:1px 6px;border-radius:5px;background:#fff;border:1px solid #bfdbfe;color:#002dbb;font-family:ui-monospace,monospace;font-size:9px;font-weight:800}
    html.dark .ak-pfx{background:#0f172a;border-color:#3b82f6;color:#93c5fd}
    .ak-btn-beli{background:linear-gradient(135deg,#10b981 0%,#059669 100%);color:#fff;border:1.5px solid #34d399;border-radius:11px;padding:6px 13px;font-size:11px;font-weight:800;display:inline-flex;align-items:center;gap:5px;box-shadow:0 4px 0 #064e3b,0 6px 14px rgba(16,185,129,.35);transition:transform .15s ease}
    .ak-btn-beli:active{transform:translateY(3px);box-shadow:0 1px 0 #064e3b}
    .ak-btn-beli:disabled{background:#e2e8f0;color:#94a3b8;border-color:#cbd5e1;box-shadow:none;cursor:not-allowed}
    .ak-btn-po{background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);color:#fff;border:1.5px solid #fcd34d;border-radius:11px;padding:6px 11px;font-size:11px;font-weight:800;display:inline-flex;align-items:center;gap:5px;box-shadow:0 4px 0 #78350f,0 6px 14px rgba(245,158,11,.32);transition:transform .15s ease}
    .ak-btn-po:active{transform:translateY(3px);box-shadow:0 1px 0 #78350f}
    .ak-chev{width:28px;height:28px;border-radius:999px;background:#f8fafc;border:1.5px solid #e2e8f0;color:#002dbb;display:inline-flex;align-items:center;justify-content:center;font-size:10px}
    html.dark .ak-chev{background:#1f2937;border-color:#374151;color:#60a5fa}
    
    
    </style>
  </head>

  <body class="transition-colors duration-300 text-gray-800 dark:text-gray-100">

    <div id="boot" class="fixed inset-0 z-[100] grid place-items-center bg-white dark:bg-gray-950">
      <div class="text-center">
        <div class="w-12 h-12 border-4 border-blue-200 border-t-blue-600 rounded-full spin mx-auto"></div>
        <p class="mt-3 text-xs font-bold text-gray-500 dark:text-gray-400">Memuat Aplikasi...</p>
      </div>
    </div>

    <div class="app-container transition-colors duration-300">
      <div id="viewAuth" class="hidden min-h-screen bg-white dark:bg-gray-950 relative z-40"></div>

      <div id="viewMain" class="hidden pb-28 min-h-screen bg-gray-50/70 dark:bg-gray-950 relative z-0">
        <header id="mainHeader"
          class="bg-gradient-brand text-white pt-5 pb-24 px-5 rounded-b-[32px] shadow-lg relative overflow-hidden">
          <div class="absolute -top-12 -right-12 w-44 h-44 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
          <div class="absolute bottom-2 -left-10 w-32 h-32 bg-blue-300/15 rounded-full blur-2xl pointer-events-none"></div>
          <div class="relative z-10 flex items-center justify-between gap-2 pb-3.5 mb-3.5 border-b border-white/15">
            <div class="flex items-center gap-2.5 min-w-0">
              <div id="brandLogo"
                class="w-8 h-8 rounded-xl bg-white/95 text-blue-700 border border-white/40 shadow-sm grid place-items-center font-black overflow-hidden text-xs shrink-0">
                D</div>
              <div class="min-w-0">
                <span id="brandName" class="block font-extrabold text-sm tracking-tight text-white truncate">dompul.shop</span>
                <span class="block text-[9px] text-blue-100/80 font-semibold uppercase tracking-widest leading-none mt-0.5">PPOB &amp; Akrab Store</span>
              </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <button onclick="go('history')" title="Riwayat Transaksi"
                class="w-9 h-9 rounded-xl bg-white/15 border border-white/20 backdrop-blur flex items-center justify-center hover:bg-white/25 transition active:scale-95 text-white">
                <i class="fas fa-clock-rotate-left text-xs"></i>
              </button>
              <button onclick="toggleDarkMode()" title="Mode Gelap/Terang"
                class="w-9 h-9 rounded-xl bg-white/15 border border-white/20 backdrop-blur flex items-center justify-center hover:bg-white/25 transition active:scale-95">
                <i id="themeIcon" class="fas fa-moon text-white text-sm"></i>
              </button>
            </div>
          </div>
          <div class="flex justify-between items-center gap-3 relative z-10">
            <div class="flex items-center gap-3 min-w-0">
              <button onclick="go('akun')"
                class="w-11 h-11 rounded-2xl border-2 border-white/40 p-0.5 overflow-hidden bg-white/15 shadow-md shrink-0 active:scale-95 transition">
                <div id="headerAvatar"
                  class="w-full h-full rounded-[14px] overflow-hidden bg-white dark:bg-gray-800 grid place-items-center text-blue-600 font-black text-base">
                  U</div>
              </button>
              <div class="min-w-0">
                <p class="text-[11px] text-blue-100/90 font-medium leading-tight">Selamat Datang,</p>
                <p class="font-extrabold text-base leading-tight truncate text-white mt-0.5" id="hello">Pengguna</p>
              </div>
            </div>
            <button onclick="go('akun')"
              class="shrink-0 inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 border border-white/20 backdrop-blur text-[10px] font-bold text-white transition active:scale-95">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
              <span id="headerRoleBadge">Akun</span>
              <i class="fas fa-chevron-right text-[8px] opacity-80"></i>
            </button>
          </div>
        </header>

        <div class="relative z-20 px-4">
          <div id="banner"></div>
          <section id="v-home"></section>
          <section id="v-history" class="hidden"></section>
          <section id="v-topup" class="hidden"></section>
          <section id="v-kasir" class="hidden"></section>
          <section id="v-akun" class="hidden"></section>
          <section id="v-isiuang" class="hidden"></section>

        </div>

        <nav id="bottomNav"
          class="fixed bottom-0 left-0 right-0 max-w-[480px] mx-auto bg-white/95 dark:bg-gray-900/95 backdrop-blur-lg border-t border-gray-200/80 dark:border-gray-800 flex justify-around items-end pb-3 pt-2 text-[10px] shadow-[0_-8px_30px_rgba(15,23,42,0.08)] dark:shadow-[0_-8px_30px_rgba(0,0,0,0.4)] z-30 rounded-t-[24px]">
          <button class="text-center cursor-pointer w-1/5 nav-item text-blue-600 dark:text-blue-400 group py-0.5" data-tab="home"
            onclick="go('home')">
            <div class="mb-1 transition group-hover:-translate-y-0.5"><i class="fa-solid fa-house text-[17px]"></i></div>
            <p class="font-bold tracking-tight">Beranda</p>
          </button>
          <button class="text-center cursor-pointer w-1/5 nav-item text-gray-400 dark:text-gray-500 group py-0.5" data-tab="beli"
            onclick="openAkrabMenu()">
            <div class="mb-1 transition group-hover:-translate-y-0.5"><i class="fa-solid fa-bag-shopping text-[17px]"></i></div>
            <p class="font-semibold tracking-tight">Beli</p>
          </button>
          <button class="text-center w-1/5 cursor-pointer -mt-5 group" data-tab="kasir" onclick="go('kasir')">
            <div
              class="bg-gradient-brand w-12 h-12 rounded-2xl flex items-center justify-center mx-auto text-white shadow-lg shadow-blue-600/35 ring-4 ring-white dark:ring-gray-900 transform transition group-hover:scale-105 active:scale-95 mb-1 relative">
              <i class="fa-solid fa-cash-register text-xl"></i>
            </div>
            <p class="font-bold text-blue-600 dark:text-blue-400 tracking-tight">Kasir</p>
          </button>

          <button class="text-center cursor-pointer w-1/5 nav-item text-gray-400 dark:text-gray-500 group py-0.5"
            data-tab="history" onclick="go('history')">
            <div class="mb-1 transition group-hover:-translate-y-0.5"><i class="fa-solid fa-receipt text-[17px]"></i></div>
            <p class="font-semibold tracking-tight">Riwayat</p>
          </button>
          <button class="text-center cursor-pointer w-1/5 nav-item text-gray-400 dark:text-gray-500 group py-0.5" data-tab="akun"
            onclick="go('akun')">
            <div class="mb-1 transition group-hover:-translate-y-0.5"><i class="fa-solid fa-user-gear text-[17px]"></i></div>
            <p class="font-semibold tracking-tight">Saya</p>
          </button>
          <div class="absolute -top-14 right-4 z-50">
            <button onclick="toggleLiveChat()" id="chatFloatBtn" title="Livechat Admin"
              class="w-11 h-11 bg-gradient-brand hover:brightness-110 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-blue-600/35 ring-2 ring-white dark:ring-gray-900 transition-transform active:scale-95 relative">
              <i class="fa-solid fa-comments text-base"></i>
              <span id="lcUnreadDot" class="absolute -top-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-400 border-2 border-white dark:border-gray-900"></span>
              <span id="lcUnreadBadge" class="hidden absolute -top-2 -right-2 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[9px] font-black grid place-items-center border-2 border-white dark:border-gray-900">0</span>
            </button>

          </div>
        </nav>
      </div>

      <div id="screenProd"
        class="hidden fixed inset-0 z-40 max-w-[480px] mx-auto bg-gray-50 dark:bg-gray-950 overflow-y-auto shadow-2xl"></div>
    </div>

    <div id="liveChatBox" class="hidden fixed bottom-20 left-0 right-0 max-w-[440px] mx-auto z-[140] px-3">
      <div
        class="bg-white dark:bg-gray-900 rounded-[1.75rem] shadow-2xl border border-blue-200 dark:border-gray-700 overflow-hidden flex flex-col h-[70vh] max-h-[540px] animate-pop-in">
        <div class="bg-gradient-brand text-white px-4 py-3 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-9 h-9 rounded-xl bg-white/20 grid place-items-center shrink-0"><i class="fas fa-headset text-sm"></i>
            </div>
            <div class="min-w-0">
              <div class="font-extrabold text-xs leading-tight truncate">Livechat Admin</div>
              <div class="text-[10px] text-blue-100 flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>Online · Balas Cepat
              </div>
            </div>
          </div>
          <div class="flex items-center gap-1.5 shrink-0">
            <button type="button" onclick="window.open('https://t.me/juragan_akrab', '_blank')" title="Buka Telegram CS"
              class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 grid place-items-center text-xs"><i class="fab fa-telegram-plane"></i></button>
            <button type="button" onclick="minimizeLiveChat()" title="Minimize"
              class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 grid place-items-center text-xs"><i class="fas fa-minus"></i></button>
          </div>
        </div>
        <div id="lcMsgList" class="flex-1 overflow-y-auto p-3.5 space-y-2.5 bg-slate-50 dark:bg-gray-950 text-xs"></div>
        <div class="p-2.5 bg-white dark:bg-gray-900 border-t border-gray-100 dark:border-gray-800 flex items-center gap-2">
          <input id="lcInput" class="inp !py-2.5 !px-3.5 !text-xs flex-1" placeholder="Ketik pesan ke Admin..."
            onkeydown="if(event.key==='Enter')sendLiveChatMsg()">
          <button id="lcSendBtn" type="button" onclick="sendLiveChatMsg()"
            class="btn btn-p !py-2.5 !px-3.5 !rounded-xl shrink-0"><i class="fas fa-paper-plane"></i></button>
        </div>
      </div>
    </div>

    <div id="modalRoot"></div>
    <div id="toast"
      class="fixed top-4 left-0 right-0 max-w-[480px] mx-auto z-[300] flex flex-col items-center gap-2 pointer-events-none px-4">
    </div>

    <script>
    'use strict';
    const ROOT_PREFIX = '../';
    const APP_NAME = 'dompul.shop';
    const CLIENT_VERSION = '20261118';
    const GOOGLE_CLIENT_ID = '103822845318-1pq7mvnfnas5csu4gca0ctt72p166ec1.apps.googleusercontent.com';
    const DT17_ENC_SECRET = 'dt17_sec_vault_2026_9948291048123';
    const _dt17KeyCache = new Map();
    function isDompulNativeApp() {
    return !!(window.DompulApp || /DompulPPOBApp/i.test(navigator.userAgent));
    }
    function syncNativeSession() {
    if (!isDompulNativeApp() || !window.DompulApp || !ME || !ME.session_token) return;
    try {
    if (typeof window.DompulApp.saveSession === 'function') {
    window.DompulApp.saveSession(JSON.stringify({
    session_token: ME.session_token,
    username: ME.username || '',
    api_key: ME.api_key || '',
    sound: isVoiceNotifEnabled(),
    is_dedicated: isDedicatedUser()
    }));
    }
    if (typeof window.DompulApp.syncVoicedRefs === 'function') {
    window.DompulApp.syncVoicedRefs(JSON.stringify(getVoicedRefs()));
    }
    ['dt17_pending_topup_', 'dt17_pending_isiuang_'].forEach(pref => {
    const raw = localStorage.getItem(pref + ME.username);
    if (raw && typeof window.DompulApp.savePendingTicket === 'function') window.DompulApp.savePendingTicket(raw);
    });
    } catch (e) {}
    }
    function syncNativePendingTicket(obj) {
    if (!isDompulNativeApp() || !window.DompulApp || !obj) return;
    try { if (typeof window.DompulApp.savePendingTicket === 'function') window.DompulApp.savePendingTicket(JSON.stringify(obj)); } catch (e) {}
    }
    function clearNativePendingTicket(refId) {
    if (!isDompulNativeApp() || !window.DompulApp) return;
    try { if (typeof window.DompulApp.removePendingTicket === 'function') window.DompulApp.removePendingTicket(String(refId || '')); } catch (e) {}
    }
    window.__dt17OnNativePaid = async function(refId, amount) {
    try {
    if (refId) markVoicedRef(refId);
    if (ME && ME.username && refId) {
    ['dt17_pending_topup_', 'dt17_pending_isiuang_'].forEach(pref => {
    try {
    const p = JSON.parse(localStorage.getItem(pref + ME.username) || 'null');
    if (p && (p.id === refId || p.ref_id === refId || p.refid_h2h === refId)) localStorage.removeItem(pref + ME.username);
    } catch (ex) {}
    });
    }
    if (typeof IU !== 'undefined' && IU.ticket && IU.ticket.id === refId) {
    const paidIu = Object.assign({}, IU.ticket, { credit_amount: amount || IU.ticket.credit_amount || IU.ticket.unique_amount });
    stopIsiUangTimers();
    IU.ticket = null;
    await Promise.all([loadMe(true), loadUserHistoryData()]);
    if (TAB === 'isiuang' || (TAB === 'kasir' && KS.tab === 'qris')) drawIsiUangPaidScreen(paidIu);
    
    else if (TAB === 'home') renderHome();
    else if (TAB === 'history') drawHistory();
    return;
    }
    if (typeof TU !== 'undefined' && TU.ticket && TU.ticket.id === refId) {
    clearInterval(TU.poll); clearInterval(TU.timer); TU.ticket = null;
    }
    await Promise.all([loadMe(true), loadUserHistoryData()]);
    if (TAB === 'topup') go('home');
    else if (TAB === 'home') renderHome();
    else if (TAB === 'history') drawHistory();
    } catch (e) {}
    };
    window.__dt17HandleBack = function() {
    const mr = document.getElementById('modalRoot');
    if (mr && mr.lastElementChild) { mr.lastElementChild.remove(); return 'handled'; }
    const sp = document.getElementById('screenProd');
    if (sp && !sp.classList.contains('hidden')) {
    if (typeof PS !== 'undefined' && PS) closeProd(false);
    else if (typeof closePromoFmxScreen === 'function') closePromoFmxScreen();
    else { sp.classList.add('hidden'); document.body.style.overflow = ''; }
    return 'handled';
    }
    if (typeof ME !== 'undefined' && ME && typeof TAB !== 'undefined' && TAB !== 'home') {
    go('home');
    return 'handled';
    }
    return 'minimize';
    };
    
    
    // ========================================================================
    // 1. E2EE CRYPTO INTERCEPTOR (IDENTIK DENGAN index.php)
    // ========================================================================
    function getStoredSessionToken() {
      return localStorage.getItem('dt17_user_session') || sessionStorage.getItem('dt17_user_session') || localStorage.getItem('dt17_session') || '';
    }
    function setStoredSessionToken(t, remember = true) {
      if (!t) return;
      if (remember) {
        localStorage.setItem('dt17_user_session', t);
        localStorage.setItem('dt17_session', t);
      } else {
        sessionStorage.setItem('dt17_user_session', t);
      }
    }
    function clearStoredSessionToken() {
      localStorage.removeItem('dt17_user_session');
      sessionStorage.removeItem('dt17_user_session');
      sessionStorage.removeItem('dt17_session');
    
      localStorage.removeItem('dt17_session');
    }
    function dt17GetActiveSessionToken() {
      if (typeof ME !== 'undefined' && ME && ME.session_token) return ME.session_token;
      return getStoredSessionToken();
    }
    async function dt17GetCryptoKey(sid = '') {
      const cacheId = sid ? String(sid) : '__master__';
      if (_dt17KeyCache.has(cacheId)) return _dt17KeyCache.get(cacheId);
      const enc = new TextEncoder();
      const secretMaterial = sid ? (DT17_ENC_SECRET + ':' + sid) : DT17_ENC_SECRET;
      const hashBuf = await crypto.subtle.digest('SHA-256', enc.encode(secretMaterial));
      const cryptoKey = await crypto.subtle.importKey('raw', hashBuf, { name: 'AES-CBC' }, false, ['encrypt', 'decrypt']);
      _dt17KeyCache.set(cacheId, cryptoKey);
      return cryptoKey;
    }
    async function dt17EncryptPayload(plainStr, sid = '') {
      const key = await dt17GetCryptoKey(sid);
      const iv = crypto.getRandomValues(new Uint8Array(16));
      const enc = new TextEncoder();
      const encryptedBuf = await crypto.subtle.encrypt({ name: 'AES-CBC', iv: iv }, key, enc.encode(plainStr));
      const b64Cipher = btoa(String.fromCharCode(...new Uint8Array(encryptedBuf)));
      const b64Iv = btoa(String.fromCharCode(...iv));
      const payload = { _sec: b64Cipher, _iv: b64Iv, _t: Date.now() };
      if (sid) payload._sid = sid;
      return payload;
    }
    async function dt17DecryptPayload(b64Cipher, b64Iv, sid = '') {
      const key = await dt17GetCryptoKey(sid);
      const cipherBytes = Uint8Array.from(atob(b64Cipher), c => c.charCodeAt(0));
      const ivBytes = Uint8Array.from(atob(b64Iv), c => c.charCodeAt(0));
      try {
        const decBuf = await crypto.subtle.decrypt({ name: 'AES-CBC', iv: ivBytes }, key, cipherBytes);
        return new TextDecoder().decode(decBuf);
      } catch (err) {
        if (sid) {
          const masterKey = await dt17GetCryptoKey('');
          const decBuf = await crypto.subtle.decrypt({ name: 'AES-CBC', iv: ivBytes }, masterKey, cipherBytes);
          return new TextDecoder().decode(decBuf);
        }
        throw err;
      }
    }
    
    const _origFetch = window.fetch;
    window.fetch = async function(input, init) {
      init = init || {};
      const url = typeof input === 'string' ? input : (input && input.url ? input.url : '');
      const isInternalApi = url.includes('api.php') || url.includes('auth.php') || url.includes('notifstok/cron.php') || url.includes('topup_api.php') || url.includes('resetpass.php') || url.includes('googlelogin.php') || url.includes('paymentsys.php') || url.includes('telebot_admin.php');
      const activeSid = dt17GetActiveSessionToken();
    
      if (isInternalApi) {
        init.headers = init.headers || {};
        if (init.headers instanceof Headers) {
          init.headers.set('X-Client-Secure', '1');
          if (activeSid) init.headers.set('X-Session-Token', activeSid);
        } else {
          init.headers['X-Client-Secure'] = '1';
          if (activeSid) init.headers['X-Session-Token'] = activeSid;
        }
        if (init.method === 'POST' && init.body && typeof init.body === 'string') {
          try {
            let reqSid = activeSid;
            if (init.body.includes('"action":"login"') || init.body.includes('"action":"register"') || init.body.includes('"action":"register_verification_request"') || init.body.includes('"action":"request_reset"')) {
              reqSid = '';
            }
            const encryptedData = await dt17EncryptPayload(init.body, reqSid);
            init.body = JSON.stringify(encryptedData);
          } catch (encErr) {}
        }
      }
    
      const response = await _origFetch.call(this, input, init);
      if (isInternalApi) {
        const clone = response.clone();
        try {
          const json = await clone.json();
          if (json && json._sec && json._iv) {
            const respSid = json._sid || activeSid;
            const decryptedStr = await dt17DecryptPayload(json._sec, json._iv, respSid);
            return new Response(decryptedStr, { status: response.status, statusText: response.statusText, headers: response.headers });
          }
        } catch (e) {}
      }
      return response;
    };
    
    // ========================================================================
    // 2. HELPERS & STATE GLOBAL
    // ========================================================================
    const $ = (s, r = document) => r.querySelector(s);
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const rp = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    const fdt = ms => {
      if (!ms) return '-';
      const d = typeof ms === 'number' ? new Date(ms) : new Date(String(ms).replace(' ', 'T'));
      if (isNaN(d.getTime())) return String(ms);
      return d.toLocaleDateString('id-ID', {day:'2-digit', month:'short', year:'numeric'}) + ' ' + d.toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'});
    };
    const copyText = async (t) => {
      try { await navigator.clipboard.writeText(t); } catch (e) {
        const a = document.createElement('textarea'); a.value = t; document.body.appendChild(a); a.select();
        try { document.execCommand('copy'); } catch (ex) {}
        a.remove();
      }
      toast('Tersalin: ' + (String(t).length > 28 ? String(t).slice(0, 28) + '…' : t), 'ok');
    };
    const cleanUserMsg = s => {
      let m = String(s ?? '').trim();
      if (/kodereseller|password|pin[:=]|req:topup/i.test(m)) {
        if (m.includes('#')) m = m.slice(m.lastIndexOf('#') + 1).trim();
        else if (/gagal/i.test(m)) m = m.slice(m.search(/gagal/i)).trim();
        else m = 'Provider Gangguan';
        m = m.replace(/(?:req|kodereseller|password|pin|time|msisdn|produk|reffid)[:=][^,\s#]+[,\s#]*/gi, '');
      }
      return m.replace(/#+/g, '').trim() || 'Transaksi diproses.';
    };
    
    let ME = null;
    let CAT = [];
    if (localStorage.getItem('dt17_ppob_cat_ver') !== '20261128_v2') { localStorage.removeItem('dt17_ppob_cat_cache'); localStorage.setItem('dt17_ppob_cat_ver', '20261128_v2'); }
    try { const _c = JSON.parse(localStorage.getItem('dt17_ppob_cat_cache') || '[]'); if (Array.isArray(_c)) CAT = _c; } catch (e) { CAT = []; }
    let HIST = [];
    let PO_LIST = [];
    let API_STATUS = { api1: true, api2: true, api4: true, maintenance: false };
    let API_MAINTENANCE = { api1: false, api2: false, api4: false };
    function isApiMaint(srv) {
      const k = String(srv || '').toLowerCase();
      if (k === 'api1' || k === 'api2' || k === 'api4') return !!API_MAINTENANCE[k];
      return false;
    }
    function applyMaintToCatalog() {
      if (!Array.isArray(CAT)) return;
      CAT.forEach(item => {
        if (item.raw_stock === undefined) item.raw_stock = item.stock;
        if (item.raw_status === undefined) item.raw_status = item.status;
        if (isApiMaint(item.server)) {
          item.stock = '0';
          item.status = 'gangguan';
        } else {
          item.stock = item.raw_stock;
          item.status = item.raw_status;
        }
      });
    }
    
    let RUNNING_TEXT = 'Selamat datang di dompul.shop - Layanan PPOB & XL Akrab 24 Jam';
    let PAYMENT_METHODS = null;
    let TOPUP_CFG = { min_topup: 20000, admin_fee_tiers: [], info_message: '' };
    let TAB = 'home';
    let PRE = '';
    let PS = null;
    let pollT = null;
    let verifyPollT = null;
    
    let googleTokenClient = null;
    let cachedCustomPrices = {};
    try { cachedCustomPrices = JSON.parse(localStorage.getItem('dt17_kasir_prices') || '{}'); } catch (e) {}
    let STOCK_NOTIF = { enabled: false, link: 'https://t.me/dt17store', text: 'Dapatkan notifikasi restock realtime via Telegram' };
    let printerSettings = { storeName: APP_NAME, address: 'PPOB & Akrab Center - dompul.shop', footer: 'Terima Kasih Atas Kepercayaan Anda', paperSize: '58', markup: 0 };
    try {
      const psRaw = localStorage.getItem('dt17_printer_settings') || localStorage.getItem('printerSettings_v1');
      if (psRaw) printerSettings = Object.assign(printerSettings, JSON.parse(psRaw));
    } catch (e) {}
    let histDatePreset = 'today';
    let histCustomDate = '';
    let histServerFilter = '';
    let histTypeFilter = 'all';
    let _isPendingChecking = false;
    let _lastDedicatedSync = 0;
    window._curQrisStr = '';
    function getTodayWIB() {
      const d = new Date();
      const w = new Date(d.getTime() + (7 * 3600 * 1000) + (d.getTimezoneOffset() * 60000));
      return w.getFullYear() + '-' + String(w.getMonth() + 1).padStart(2, '0') + '-' + String(w.getDate()).padStart(2, '0');
    }
    function getYesterdayWIB() {
      const d = new Date(Date.now() - 86400000);
      const w = new Date(d.getTime() + (7 * 3600 * 1000) + (d.getTimezoneOffset() * 60000));
      return w.getFullYear() + '-' + String(w.getMonth() + 1).padStart(2, '0') + '-' + String(w.getDate()).padStart(2, '0');
    }
    function isHistTopup(t) {
      if (!t) return false;
      const ref = String(t.refid_h2h || '').toUpperCase();
      const kd = String(t.kode_produk || '').toUpperCase();
      const srv = String(t.server_code || '').toUpperCase();
      return (srv === 'TOPUP SALDO' || srv === 'DEDICATED_TOPUP.PHP' || kd === 'SALDO' || kd === 'TOPUP_DEDICATED' || ref.startsWith('TP-') || ref.startsWith('TP1_'));
    }
    function isHistPayTicket(t) {
      if (!t) return false;
      const ref = String(t.refid_h2h || '').toUpperCase();
      const kd = String(t.kode_produk || '').toUpperCase();
      return isHistTopup(t) || kd === 'UPGRADE_BOT' || kd === 'AKTIVASI_SELLER' || kd === 'DIRECT_PAY' || ref.startsWith('BOT-') || ref.startsWith('ACT-') || ref.startsWith('TP-PAY-');
    }
    function getHistServerKey(t) {
      if (isHistTopup(t)) return 'TOPUP';
      const ref = String(t.refid_h2h || t.ref_id || '').toUpperCase();
      const raw = String(t.server_code || t.server || t.server_name || t.wallet_used || '').toLowerCase().replace('.php', '').trim();
      if (raw.includes('api4') || raw.includes('oke') || raw.includes('ppob') || ref.includes('_A4_') || ref.includes('_BBS_')) return 'api4';
      if (raw.includes('api2') || raw.includes('kaje') || raw.includes('v2') || raw.includes('fmx') || ref.includes('_A2_')) return 'api2';
      if (raw.includes('api1') || raw.includes('stable') || raw.includes('akrab') || raw.includes('dedicated') || ref.includes('_A1_')) return 'api1';
      const kp = String(t.kode_produk || t.kode || '').toUpperCase().trim();
      if (kp && !kp.startsWith('XL') && !kp.startsWith('XD') && !kp.startsWith('XV') && !kp.startsWith('XC') && !kp.startsWith('AX') && !kp.startsWith('AIGO')) return 'api4';
      return 'api1';
    
    }
    function downloadFile(name, content, type) {
    if (window.DompulApp && typeof window.DompulApp.saveTextFile === 'function') {
      window.DompulApp.saveTextFile(name, String(content || ''), type || 'text/plain');
      toast('File disimpan ke Download: ' + name, 'ok');
      return;
    }
    
      const blob = new Blob([content], { type: type || 'text/plain;charset=utf-8' });
      const a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = name;
      document.body.appendChild(a);
      a.click();
      setTimeout(() => { URL.revokeObjectURL(a.href); a.remove(); }, 500);
      toast('Unduhan dimulai: ' + name, 'ok');
    }
    function toCSV(rows, cols) {
      const q = v => '"' + String(v == null ? '' : v).replace(/"/g, '""') + '"';
      return [cols.map(c => q(c[1])).join(',')].concat(rows.map(r => cols.map(c => q(typeof c[0] === 'function' ? c[0](r) : r[c[0]])).join(','))).join('\r\n');
    }
    
    
    function initTheme() {
      const isDark = localStorage.getItem('pd_dark') === '1';
      document.documentElement.classList.toggle('dark', isDark);
      const ic = $('#themeIcon');
      if (ic) ic.className = isDark ? 'fas fa-sun text-yellow-300 text-sm' : 'fas fa-moon text-white text-sm';
    }
    function toggleDarkMode() {
      const isDark = !document.documentElement.classList.contains('dark');
      document.documentElement.classList.toggle('dark', isDark);
      localStorage.setItem('pd_dark', isDark ? '1' : '0');
      const ic = $('#themeIcon');
      if (ic) ic.className = isDark ? 'fas fa-sun text-yellow-300 text-sm' : 'fas fa-moon text-white text-sm';
    }
    function openAdminCs() {
      window.open('https://t.me/iTCyrax', '_blank');
    }
    function toast(msg, type = 'info') {
      const wrap = $('#toast');
      if (!wrap) return;
      while (wrap.children.length >= 3) wrap.firstElementChild.remove();
      const c = {ok:'bg-emerald-600/95 border-emerald-400/40', err:'bg-rose-600/95 border-rose-400/40', info:'bg-slate-900/95 border-slate-700/60'}[type] || 'bg-slate-900/95 border-slate-700/60';
      const ic = {ok:'fa-check', err:'fa-exclamation', info:'fa-info'}[type] || 'fa-info';
      const e = document.createElement('div');
      e.className = `${c} pointer-events-auto w-full max-w-[420px] flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl border backdrop-blur-md shadow-xl text-white text-xs font-bold animate-fade-in-down`;
      e.innerHTML = `<span class="w-6 h-6 rounded-full bg-white/20 grid place-items-center shrink-0 text-[10px]"><i class="fas ${ic}"></i></span><span class="flex-1 leading-snug break-words">${esc(msg)}</span>`;
      wrap.appendChild(e);
      setTimeout(() => e.remove(), 3400);
    }
    function modal(html, opt = {}) {
      const w = document.createElement('div');
      w.className = 'fixed inset-0 z-[150] flex items-end sm:items-center justify-center bg-black/70 backdrop-blur-sm p-2 sm:p-4';
      w.innerHTML = `<div class="bg-white dark:bg-gray-900 w-full max-w-[420px] rounded-[2rem] max-h-[90vh] overflow-y-auto p-6 shadow-2xl border border-white/20 dark:border-gray-800 animate-pop-in relative text-gray-800 dark:text-gray-100">${html}</div>`;
      if (opt.dismiss !== false) w.addEventListener('click', e => { if (e.target === w) w.remove(); });
      $('#modalRoot').appendChild(w);
      return w;
    }
    const closeTop = () => { const m = $('#modalRoot').lastElementChild; if (m) m.remove(); };
    function busy(btn, on, txt) {
      if (!btn) return;
      if (on) {
        btn.dataset.t = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="w-4 h-4 border-2 border-white/40 border-t-white rounded-full spin"></span> ' + (txt || 'Memproses...');
      } else {
        btn.disabled = false;
        btn.innerHTML = btn.dataset.t || btn.innerHTML;
      }
    }
    
    function isUserVerified() {
      if (!ME) return false;
      if (ME.role === 'admin') return true;
      return !!(ME.api_key && String(ME.api_key).trim() !== '' && (ME.verified === true || ME.verified === '1' || ME.verified === 1));
    }
    function getAllowedApis() {
      if (!ME) return ['api1', 'api2', 'api4'];
      if (ME.role === 'admin') return ['api1', 'api2', 'api4'];
      if (Array.isArray(ME.allowed_apis) && ME.allowed_apis.length) return ME.allowed_apis;
      const t = String(ME.account_type || 'all').toLowerCase();
      if (['all', 'super', 'shared', 'akrab_api2_ppob', 'full'].includes(t)) return ['api1', 'api2', 'api4'];
      if (t === 'api2' || t === 'kaje') return ['api2'];
      if (t === 'ppob' || t === 'api4') return ['api4'];
      if (t === 'akrab_api2' || t === 'api1_api2') return ['api1', 'api2'];
      if (t === 'akrab_ppob' || t === 'api1_api4') return ['api1', 'api4'];
      if (t === 'api2_ppob' || t === 'kaje_ppob') return ['api2', 'api4'];
      return ['api1'];
    }
    function isPpobEnabled() {
      return getAllowedApis().includes('api4') && API_STATUS.api4 !== false;
    }
    function getTotalSaldoAktif() {
      if (!ME) return 0;
      const al = getAllowedApis();
      const s1 = Number(ME.saldo_akrab !== undefined ? ME.saldo_akrab : (ME.saldo || 0));
      const s2 = Number(ME.saldo_api2 || 0);
      const s4 = Number(ME.saldo_ppob || 0);
      return (al.includes('api1') ? s1 : 0) + (al.includes('api2') ? s2 : 0) + (al.includes('api4') ? s4 : 0);
    }
    function getPendingPoReservedSaldo() {
      if (!Array.isArray(PO_LIST) || !PO_LIST.length) return 0;
      return PO_LIST.reduce((sum, p) => {
        const st = String((p && p.status) || '').toUpperCase();
        return (st === 'PENDING' || st === 'PROSES') ? (sum + Number(p.harga || 0)) : sum;
      }, 0);
    }
    function getAvailableWalletSaldo(server) {
      const raw = getWalletSaldo(server);
      if (server === 'api1') return Math.max(0, raw - getPendingPoReservedSaldo());
      return raw;
    }
    
    function getWalletSaldo(server) {
      if (!ME) return 0;
      if (server === 'api2') return Number(ME.saldo_api2 || 0);
      if (server === 'api4') return Number(ME.saldo_ppob || 0);
      return Number(ME.saldo_akrab !== undefined ? ME.saldo_akrab : (ME.saldo || 0));
    }
    function isDedicatedUser() {
      return !!(ME && (ME.api1_private_mode || ME.api1_mode === 'private' || (ME.api1_private && ME.api1_private.enabled)));
    }
    
    // ========================================================================
    // 3. AUTHENTICATION, GOOGLE SIGN-IN, VERIFIKASI & LUPA SANDI
    // ========================================================================
    let authMode = 'login';
    let pendingUnverifiedIdent = '';
    
    function showAuth() {
      $('#boot').classList.add('hidden');
      $('#viewMain').classList.add('hidden');
      $('#screenProd').classList.add('hidden');
      $('#viewAuth').classList.remove('hidden');
      renderAuth();
    }
    function toggleAuthPass(id, btn) {
      const inp = document.getElementById(id);
      if (!inp) return;
      const show = inp.type === 'password';
      inp.type = show ? 'text' : 'password';
      if (btn) btn.innerHTML = show ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
    }
    function renderAuth() {
      const v = $('#viewAuth');
      const head = `<div class="relative overflow-hidden bg-gradient-brand text-white text-center pt-14 pb-28 px-6 rounded-b-[50px] shadow-lg">
        <div class="relative z-10 max-w-sm mx-auto">
          <div class="w-24 h-24 bg-white rounded-[2.2rem] flex items-center justify-center mx-auto mb-5 shadow-[0_20px_50px_rgba(0,0,0,0.2)] border-4 border-white/30 overflow-hidden">
            <span class="text-4xl font-black text-blue-600">D</span>
          </div>
          <h1 class="text-3xl font-black tracking-tighter uppercase mb-1">${esc(APP_NAME)}</h1>
          <p class="text-blue-100 text-xs font-bold uppercase tracking-widest opacity-85">Premium Digital PPOB &amp; Akrab</p>
          <div class="mt-4 inline-flex items-center gap-2 bg-white/10 backdrop-blur-md px-3 py-1 rounded-full border border-white/15">
            <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
            <span class="text-[10px] font-mono text-blue-100 tracking-tighter">E2EE SECURED</span>
          </div>
        </div>
      </div>`;
    
      let body = '';
      if (authMode === 'register') {
        body = `<h2 class="text-xl font-bold text-gray-800 dark:text-white text-center mb-5">Daftar Akun Member</h2>
          <div class="space-y-3.5">
            <div class="input-group"><input id="rUsername" class="w-full h-12 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700 dark:text-gray-100 text-sm font-medium" placeholder="Username (mis: toko_jaya)" autocomplete="username"><i class="fas fa-user ig-icon"></i></div>
            <div class="input-group"><input id="rEmail" type="email" class="w-full h-12 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700 dark:text-gray-100 text-sm font-medium" placeholder="Alamat Email" autocomplete="email"><i class="fas fa-envelope ig-icon"></i></div>
            <div class="input-group"><input id="rWa" class="w-full h-12 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700 dark:text-gray-100 text-sm font-medium" inputmode="tel" placeholder="No. WhatsApp (08xxx)"><i class="fab fa-whatsapp ig-icon"></i></div>
            <div class="relative"><div class="input-group"><input id="rPass" type="password" class="w-full h-12 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700 dark:text-gray-100 text-sm font-medium pr-10" placeholder="Kata Sandi (min. 6 karakter)" autocomplete="new-password"><i class="fas fa-lock ig-icon"></i></div><button type="button" onclick="toggleAuthPass('rPass', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600 z-20"><i class="fas fa-eye"></i></button></div>
            <div class="relative"><div class="input-group"><input id="rPassConf" type="password" class="w-full h-12 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700 dark:text-gray-100 text-sm font-medium pr-10" placeholder="Ulangi Kata Sandi" autocomplete="new-password"><i class="fas fa-lock ig-icon"></i></div><button type="button" onclick="toggleAuthPass('rPassConf', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600 z-20"><i class="fas fa-eye"></i></button></div>
          </div>
          <button id="regBtn" class="w-full bg-blue-600 dark:bg-blue-500 text-white h-12 rounded-xl font-bold shadow-lg shadow-blue-500/30 active:scale-95 transition hover:bg-blue-700 mt-5" onclick="doRegister()">DAFTAR SEKARANG</button>
          <div class="flex items-center gap-3 my-4 text-[11px] text-gray-400 font-semibold"><div class="h-px bg-gray-200 dark:bg-gray-700 flex-1"></div><span>atau</span><div class="h-px bg-gray-200 dark:bg-gray-700 flex-1"></div></div>
          <button type="button" onclick="triggerGoogleLogin()" class="btn btn-o w-full !py-2.5 text-xs"><i class="fab fa-google text-red-500"></i> Daftar Cepat via Google</button>
          <div class="mt-6 text-center text-xs text-gray-500 dark:text-gray-400">Sudah punya akun? <a class="text-blue-600 dark:text-blue-400 font-bold hover:underline" href="#" onclick="authMode='login';renderAuth();return false">Kembali ke Login</a></div>`;
      } else {
        body = `<h2 class="text-xl font-bold text-gray-800 dark:text-white text-center mb-6">Masuk Akun</h2>
          <div class="space-y-4">
            <div class="input-group">
              <input id="lWa" type="tel" class="w-full h-12 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700 dark:text-gray-100 text-sm font-medium" placeholder="Nomor WhatsApp (08xxx)" autocomplete="tel">
              <i class="fab fa-whatsapp ig-icon"></i>
            </div>
            <div class="relative">
              <div class="input-group">
                <input id="lPass" type="password" class="w-full h-12 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700 dark:text-gray-100 text-sm font-medium pr-10" placeholder="Kata Sandi" autocomplete="current-password" onkeydown="if(event.key==='Enter')doLogin()">
                <i class="fas fa-lock ig-icon"></i>
              </div>
              <button type="button" onclick="toggleAuthPass('lPass', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 z-20"><i class="fas fa-eye"></i></button>
            </div>
          </div>
          <div class="flex items-center justify-between mt-3 text-xs">
            <label class="inline-flex items-center gap-1.5 text-gray-500 dark:text-gray-400 cursor-pointer"><input type="checkbox" id="saveLogin" checked class="accent-blue-600"> Simpan Sesi</label>
            <button type="button" onclick="openForgotModal()" class="text-blue-600 dark:text-blue-400 font-bold hover:underline">Lupa Sandi?</button>
          </div>
          <button id="loginBtn" class="w-full bg-blue-600 dark:bg-blue-500 text-white h-12 rounded-xl font-bold shadow-lg shadow-blue-500/30 active:scale-95 transition-transform hover:bg-blue-700 mt-5" onclick="doLogin()">MASUK</button>
          <div class="flex items-center gap-3 my-4 text-[11px] text-gray-400 font-semibold"><div class="h-px bg-gray-200 dark:bg-gray-700 flex-1"></div><span>atau</span><div class="h-px bg-gray-200 dark:bg-gray-700 flex-1"></div></div>
          <button type="button" id="btnGoogleLogin" onclick="triggerGoogleLogin()" class="btn btn-o w-full !py-2.5 text-xs"><i class="fab fa-google text-red-500"></i> Masuk dengan Google</button>
          <div class="text-center mt-6 text-xs text-gray-500 dark:text-gray-400">Belum punya akun? <button onclick="authMode='register';renderAuth()" class="text-blue-600 dark:text-blue-400 font-bold hover:underline">Daftar Sekarang</button></div>
          <p class="text-center text-[10px] text-gray-400 mt-4">Satu Akun Terhubung Langsung dengan dompul.shop</p>`;
      }
      v.innerHTML = head + `<div class="px-6 -mt-14 pb-12 relative z-10"><div class="bg-white dark:bg-gray-900 p-7 rounded-3xl shadow-xl shadow-blue-900/10 dark:shadow-black/30 border border-gray-100 dark:border-gray-800">${body}</div></div>`;
      initGoogleSignIn();
    }
    
    async function doLogin() {
      const waVal = ($('#lWa') ? $('#lWa').value : '').trim();
      const passVal = $('#lPass') ? $('#lPass').value : '';
      const saveLogin = $('#saveLogin') ? $('#saveLogin').checked : true;
      if (!waVal || !passVal) return toast('Masukkan Nomor WhatsApp dan Kata Sandi!', 'err');
      const b = $('#loginBtn');
      busy(b, true, 'Masuk...');
      try {
        try {
          const chkRes = await fetch(ROOT_PREFIX + 'resetpass.php?action=check_pending_login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ phone: waVal, username: waVal, email: waVal })
          });
          const chkData = await chkRes.json();
          if (chkData && (chkData.is_pending || chkData.is_unverified)) {
            pendingUnverifiedIdent = waVal;
            openUnverifiedEmailModal();
            return;
          }
        } catch (errChk) {}
    
        const res = await fetch(ROOT_PREFIX + 'api/sysdatabase/auth.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'login', nomorwa: waVal, password: passVal, save_login: saveLogin, login_type: 'member' })
        });
        const data = await res.json();
        if (data && data.status && data.data) {
          ME = data.data;
          if (ME.role !== 'admin' && ME.verified === false && ME.email_verified === false) {
            pendingUnverifiedIdent = waVal;
            openUnverifiedEmailModal();
            return;
          }
          setStoredSessionToken(ME.session_token, saveLogin);
          await enterApp();
        } else {
          if (isSuspendedMessage(data && data.message)) showSuspendedModal();
          else toast((data && data.message) || 'Nomor WA atau Kata Sandi salah', 'err');
    
        }
      } catch (e) {
        toast('Gagal menghubungi server login', 'err');
      } finally {
        busy(b, false);
      }
    }
    
    async function doRegister() {
      const username = ($('#rUsername') ? $('#rUsername').value : '').trim();
      const email = ($('#rEmail') ? $('#rEmail').value : '').trim();
      const waNo = ($('#rWa') ? $('#rWa').value : '').trim();
      const pass = $('#rPass') ? $('#rPass').value : '';
      const passConf = $('#rPassConf') ? $('#rPassConf').value : '';
      if (!username || !email || !waNo || !pass) return toast('Semua kolom wajib diisi!', 'err');
      if (pass.length < 6) return toast('Kata sandi minimal 6 karakter!', 'err');
      if (pass !== passConf) return toast('Konfirmasi kata sandi tidak cocok!', 'err');
      const b = $('#regBtn');
      busy(b, true, 'Mendaftarkan...');
      try {
        const res = await fetch(ROOT_PREFIX + 'resetpass.php?action=register_verification_request', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'register_verification_request', username, email, phone: waNo, password: pass })
        });
        const data = await res.json();
        if (data && data.status) {
          toast(data.message || 'Pendaftaran berhasil! Cek kotak masuk / spam email untuk aktivasi.', 'ok');
          authMode = 'login';
          renderAuth();
        } else {
          toast((data && data.message) || 'Pendaftaran gagal', 'err');
        }
      } catch (e) {
        toast('Gagal menghubungi server pendaftaran', 'err');
      } finally {
        busy(b, false);
      }
    }
    
    function openUnverifiedEmailModal() {
      const m = modal(`<div class="text-center">
        <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 grid place-items-center text-2xl mx-auto mb-3"><i class="fas fa-envelope-circle-check"></i></div>
        <h3 class="font-bold text-lg">Email Belum Diverifikasi</h3>
        <p class="text-xs text-gray-500 mt-1 leading-relaxed">Silakan klik tautan verifikasi yang telah dikirim ke email Anda (cek Kotak Masuk atau folder <b>Spam</b>).</p>
        <button id="btnResendAct" class="btn btn-p w-full mt-4 text-xs">Kirim Ulang Tautan Verifikasi</button>
        <button class="btn btn-g w-full mt-2 text-xs" onclick="closeTop()">Tutup</button>
      </div>`);
      $('#btnResendAct', m).onclick = async function() {
        busy(this, true, 'Mengirim...');
        try {
          const res = await fetch(ROOT_PREFIX + 'resetpass.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'resend_pending_verify', phone: pendingUnverifiedIdent, username: pendingUnverifiedIdent, email: pendingUnverifiedIdent })
          });
          const d = await res.json();
          toast(d.message || 'Tautan dikirim ulang', d.status ? 'ok' : 'err');
        } catch (e) { toast('Gagal mengirim ulang', 'err'); }
        finally { busy(this, false); }
      };
    }
    
    function openForgotModal() {
      const m = modal(`<h3 class="font-bold text-lg">Reset Kata Sandi</h3>
        <p class="text-xs text-gray-500 mt-1">Masukkan Email, Nomor WhatsApp, atau Username akun Anda untuk menerima tautan reset kata sandi.</p>
        <input id="fgIdent" class="inp mt-3" placeholder="nama@email.com atau 08xxx">
        <div class="flex gap-2 mt-4">
          <button class="btn btn-g flex-1" onclick="closeTop()">Batal</button>
          <button id="fgBtn" class="btn btn-p flex-1">Kirim Tautan</button>
        </div>`);
      $('#fgBtn', m).onclick = async function() {
        const ident = $('#fgIdent', m).value.trim();
        if (!ident) return toast('Masukkan identitas akun!', 'err');
        busy(this, true, 'Mengirim...');
        try {
          const res = await fetch(ROOT_PREFIX + 'resetpass.php?action=request_reset', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'request_reset', identifier: ident })
          });
          const d = await res.json();
          toast(d.message, d.status ? 'ok' : 'err');
          if (d.status) m.remove();
        } catch (e) { toast('Gagal mengirim tautan reset', 'err'); }
        finally { busy(this, false); }
      };
    }
    
    function initGoogleSignIn() {
      if (typeof google === 'undefined' || !google.accounts) return;
      if (google.accounts.id) {
        google.accounts.id.initialize({
          client_id: GOOGLE_CLIENT_ID,
          callback: r => { if (r && r.credential) processGoogleLogin({ id_token: r.credential }); },
          auto_select: false
        });
      }
      if (google.accounts.oauth2) {
        try {
          googleTokenClient = google.accounts.oauth2.initTokenClient({
            client_id: GOOGLE_CLIENT_ID,
            scope: 'email profile openid',
            callback: tr => { if (tr && tr.access_token) processGoogleLogin({ access_token: tr.access_token }); }
          });
        } catch (e) {}
      }
    }
    function isSuspendedMessage(msg) {
      return /ditangguhkan|diblokir|terblokir|suspended|blocked/i.test(String(msg || ''));
    }
    function showSuspendedModal() {
      modal(`<div class="text-center">
        <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 grid place-items-center text-2xl mx-auto mb-3"><i class="fas fa-user-slash"></i></div>
        <h3 class="font-black text-lg text-rose-600">Akun Ditangguhkan</h3>
        <div class="mt-3 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-left text-[11px] text-rose-900 space-y-1.5 leading-relaxed">
          <p class="font-bold">Akun Anda sedang ditangguhkan/diblokir oleh Admin. Kemungkinan penyebab:</p>
          <ul class="list-disc pl-4 space-y-1">
            <li>Belum aktivasi akun baru dalam waktu 3 hari</li>
            <li>Melanggar ketentuan penggunaan panel</li>
            <li>Akun tidak digunakan (saldo 0) lebih dari 1 bulan</li>
          </ul>
        </div>
        <div class="flex gap-2 mt-4">
          <button class="btn btn-g flex-1 text-xs" onclick="closeTop()">Tutup</button>
          <button class="btn btn-p flex-1 text-xs" onclick="openAdminCs()"><i class="fab fa-telegram-plane"></i> Hubungi CS</button>
        </div>
      </div>`);
    }
    function openSetNewPassModal(token) {
      const m = modal(`<h3 class="font-bold text-lg">Setel Kata Sandi Baru</h3>
        <p class="text-xs text-gray-500 mt-1">Tautan reset valid. Masukkan kata sandi baru akun Anda.</p>
        <div class="space-y-3 mt-3">
          <input id="rnPass" type="password" class="inp" placeholder="Kata sandi baru (min. 6 karakter)">
          <input id="rnConf" type="password" class="inp" placeholder="Ulangi kata sandi baru">
        </div>
        <div class="flex gap-2 mt-4"><button class="btn btn-g flex-1" onclick="closeTop()">Batal</button><button id="rnBtn" class="btn btn-p flex-1">Simpan Sandi</button></div>`, { dismiss: false });
      $('#rnBtn', m).onclick = async function() {
        const p1 = $('#rnPass', m).value;
        const p2 = $('#rnConf', m).value;
        if (!p1 || p1.length < 6) return toast('Kata sandi minimal 6 karakter!', 'err');
        if (p1 !== p2) return toast('Konfirmasi kata sandi tidak cocok!', 'err');
        busy(this, true, 'Menyimpan...');
        try {
          const res = await fetch(ROOT_PREFIX + 'resetpass.php?action=set_new_password', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'set_new_password', token, password: p1, confirmPassword: p2 })
          });
          const d = await res.json();
          toast((d && d.message) || 'Sandi diperbarui', d && d.status ? 'ok' : 'err');
          if (d && d.status) {
            m.remove();
            window.history.replaceState({}, document.title, window.location.pathname);
            authMode = 'login';
            renderAuth();
          }
        } catch (e) { toast('Gagal menyimpan kata sandi', 'err'); }
        finally { busy(this, false); }
      };
    }
    function triggerGoogleLogin() {
      const isApp = isDompulNativeApp() || typeof AndroidShare !== 'undefined' || /(wv|Android.*Version\/[\d.]+|WebView)/i.test(navigator.userAgent);
      const btn = $('#btnGoogleLogin');
      if (isApp) {
    busy(btn, true, 'Menghubungkan...');
    if (isDompulNativeApp() && window.DompulApp && typeof window.DompulApp.openGoogleLogin === 'function') {
      const gUrl = new URL(ROOT_PREFIX + 'googlelogin.php?action=redirect&client=ppob_app', window.location.href).href;
      window.DompulApp.openGoogleLogin(gUrl);
      setTimeout(() => busy(btn, false), 3000);
    } else {
      window.location.href = ROOT_PREFIX + 'googlelogin.php?action=redirect&client=ppob';
    }
    
        return;
      }
      if (typeof google === 'undefined' || !google.accounts) {
        return toast('Layanan Google Sign-In sedang dimuat, coba sebentar lagi.', 'info');
      }
      if (!googleTokenClient && google.accounts.oauth2) initGoogleSignIn();
      if (googleTokenClient) googleTokenClient.requestAccessToken({ prompt: 'select_account' });
      else if (google.accounts.id) google.accounts.id.prompt();
    }
    async function processGoogleLogin(payload) {
      payload.action = 'login';
      const btn = $('#btnGoogleLogin');
      busy(btn, true, 'Menghubungkan...');
      try {
        const res = await fetch(ROOT_PREFIX + 'googlelogin.php?action=login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data && data.status && data.data) {
          ME = data.data;
          setStoredSessionToken(ME.session_token, true);
          toast('Login Google berhasil!', 'ok');
          await enterApp();
        } else {
          const msg = (data && data.message) || 'Gagal login Google';
          if (isSuspendedMessage(msg)) showSuspendedModal();
          else toast(msg, 'err');
        }
      } catch (e) {
        toast('Gagal menghubungkan akun Google', 'err');
      } finally {
        busy(btn, false);
      }
    }
    
    function logout() {
      clearStoredSessionToken();
      try { localStorage.removeItem('dt17_last_portal'); } catch (e) {}
      document.cookie = 'dt17_last_portal=; path=/; max-age=0; SameSite=Lax';
      ME = null;
      clearInterval(verifyPollT);
    
      clearInterval(pollT);
      if (typeof TU !== 'undefined') { clearInterval(TU.timer); clearInterval(TU.poll); TU.ticket = null; }
      if (typeof stopIsiUangTimers === 'function') stopIsiUangTimers();
      if (typeof IU !== 'undefined') IU.ticket = null;
      if (typeof stopLiveChat === 'function') stopLiveChat();
    
      HIST = []; PO_LIST = [];
      if (isDompulNativeApp()) {
    try { if (window.DompulApp && typeof window.DompulApp.onLogout === 'function') window.DompulApp.onLogout(); } catch (e) {}
    authMode = 'login';
    showAuth();
    toast('Anda telah keluar dari akun', 'info');
    return;
      }
      window.location.replace('../');
    
    }
    
    // ========================================================================
    // 4. SINKRONISASI SESI, STATUS SERVER, RUNNING TEXT & KATALOG
    // ========================================================================
    function updateSaldoDisplayUI() {
      if (!ME) return;
      const st = $('#saldoTxt');
      if (st) st.textContent = rp(getTotalSaldoAktif());
      const p1 = $('#walletPill_api1');
      if (p1) p1.textContent = rp(ME.saldo_akrab !== undefined ? ME.saldo_akrab : ME.saldo);
      const p2 = $('#walletPill_api2');
      if (p2) p2.textContent = rp(ME.saldo_api2 || 0);
      const p4 = $('#walletPill_api4');
      if (p4) p4.textContent = rp(ME.saldo_ppob || 0);
    }
    async function syncDedicatedBalanceLive(force = false) {
      if (!isDedicatedUser() || !ME || !ME.session_token) return;
      const now = Date.now();
      if (!force && _lastDedicatedSync && (now - _lastDedicatedSync < 25000)) return;
      _lastDedicatedSync = now;
      try {
        const res = await fetch(ROOT_PREFIX + `api/dedicated_topup.php?action=balance&session_token=${encodeURIComponent(ME.session_token)}&api_key=${encodeURIComponent(ME.api_key || '')}&_t=${now}`);
        const data = await res.json();
        if (data && data.status && data.saldo_numeric !== undefined) {
          ME.saldo_akrab = Number(data.saldo_numeric);
          const accType = String(ME.account_type || '').toLowerCase();
          if (!['api2', 'kaje', 'ppob', 'api4'].includes(accType)) ME.saldo = Number(data.saldo_numeric);
          updateSaldoDisplayUI();
        }
      } catch (e) {}
    }
    async function loadMe(forceDedicated = false) {
      const t = dt17GetActiveSessionToken();
      if (!t) return null;
      const prevDed = (ME && isDedicatedUser()) ? ME.saldo_akrab : null;
      const res = await fetch(ROOT_PREFIX + 'api/sysdatabase/auth.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Session-Token': t },
        body: JSON.stringify({ action: 'check_session', session_token: t, _t: Date.now() }),
        cache: 'no-store'
      });
      const data = await res.json();
      if (data && data.status && data.data) {
        ME = data.data;
        if (!ME.session_token) ME.session_token = t;
        syncNativeSession();
    
        if (isDedicatedUser() && prevDed !== null) ME.saldo_akrab = prevDed;
        paintHeader();
        if (isDedicatedUser()) {
          if (forceDedicated) await syncDedicatedBalanceLive(true);
          else syncDedicatedBalanceLive(false);
        }
        if (TAB === 'home') updateSaldoDisplayUI();
        return ME;
      }
      return null;
    }
    async function loadSystemConfigs() {
      const t = dt17GetActiveSessionToken();
      try {
        const [rSt, rRt, rNotif, rMaint] = await Promise.all([
          fetch(ROOT_PREFIX + 'api/sysdatabase/auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'get_api_status', session_token: t, _t: Date.now() }),
            cache: 'no-store'
          }).then(r => r.json()).catch(() => null),
          fetch(ROOT_PREFIX + 'api/sysdatabase/auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'get_running_text', session_token: t, _t: Date.now() }),
            cache: 'no-store'
          }).then(r => r.json()).catch(() => null),
          fetch(ROOT_PREFIX + 'notifstok/cron.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'get_config', session_token: t, _t: Date.now() }),
            cache: 'no-store'
          }).then(r => r.json()).catch(() => null),
          fetch(ROOT_PREFIX + 'api/api_maintenance.php?action=get&_t=' + Date.now(), { cache: 'no-store' }).then(r => r.json()).catch(() => null)
        ]);
        if (rSt && rSt.status && rSt.data) {
          API_STATUS = rSt.data;
          paintBanner();
        }
        if (rRt && rRt.status && rRt.data) {
          RUNNING_TEXT = rRt.data.enabled !== false ? (rRt.data.line1 || RUNNING_TEXT) : '';
        }
        if (rNotif && rNotif.status && rNotif.data) {
          const d = rNotif.data;
          STOCK_NOTIF = {
            enabled: d.enabled !== false,
            link: d.telegram_button_link || 'https://t.me/dt17store',
            text: (d.last_push_text && !d.last_push_text.includes('Belum ada')) ? ('Restock: ' + d.last_push_text) : 'Dapatkan notifikasi restock realtime via Telegram'
          };
        }
        if (rMaint && rMaint.status && rMaint.data) {
          const m = rMaint.data;
          const prevSig = JSON.stringify(API_MAINTENANCE);
          const prevAny = API_MAINTENANCE.api1 || API_MAINTENANCE.api2 || API_MAINTENANCE.api4;
          API_MAINTENANCE = { api1: !!m.api1, api2: !!m.api2, api4: !!m.api4 };
          const nextSig = JSON.stringify(API_MAINTENANCE);
          applyMaintToCatalog();
          if (prevSig !== nextSig) {
            if (prevAny && (!API_MAINTENANCE.api1 || !API_MAINTENANCE.api2 || !API_MAINTENANCE.api4)) loadCatalog();
            if (TAB === 'home') { drawHomeLiveStock(); renderHome(); }
            if (PS) drawProdList();
          }
        }
      } catch (e) {}
    }
    function paintHeader() {
      if (!ME) return;
      const h = $('#hello');
      if (h) h.textContent = ME.username || 'Mitra';
      const av = $('#headerAvatar');
      if (av) {
        av.innerHTML = ME.photo ? `<img src="${esc(ME.photo)}" class="w-full h-full object-cover">` : esc((ME.username || 'U')[0].toUpperCase());
      }
      const rb = $('#headerRoleBadge');
      if (rb) {
        const role = String(ME.role || 'reseller').toUpperCase();
        rb.textContent = role === 'SELLER' ? 'SELLER VIP' : role;
      }
    }
    
    function paintBanner() {
      let h = '';
      if ((API_STATUS.maintenance || API_STATUS.is_maintenance) && (!ME || ME.role !== 'admin')) {
        h += `<div class="p-3 mb-3 rounded-2xl bg-amber-500 text-white text-xs font-bold shadow-lg">🛠️ Sistem sedang dalam pemeliharaan berkala.</div>`;
      }
      if (ME && (ME.is_blocked || ME.status === 'blocked' || ME.status === 'suspended')) {
        h += `<div class="p-3 mb-3 rounded-2xl bg-red-600 text-white text-xs font-bold shadow-lg">⛔ Akun Anda sedang ditangguhkan. Silakan hubungi Admin.</div>`;
      }
      const b = $('#banner');
      if (b) b.innerHTML = h;
    }
    
    function checkProfileCompletion() {
      if (!ME || ME.role === 'admin') return;
      const rawWA = String(ME.nomorwa || '').replace(/\D/g, '');
      const isDummyWA = rawWA.startsWith('0899') && rawWA.length <= 12;
      const isDummyUser = String(ME.username || '').startsWith('user_');
      const isGoogle = !!(ME.google_auth || (ME.email && ME.email.includes('@gmail.com')));
      if (isGoogle && (ME.profile_completed !== true || ME.needs_profile_completion === true || isDummyWA || isDummyUser || rawWA.length < 10)) {
        const m = modal(`<div class="text-center mb-3"><div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 grid place-items-center text-2xl mx-auto mb-1.5"><i class="fab fa-google"></i></div><h3 class="font-black text-lg">Lengkapi Akun Baru</h3><p class="text-xs text-gray-500 mt-1">Email: <b>${esc(ME.email || '-')}</b></p></div>
          <div class="space-y-3">
            <div><label class="text-[10px] font-bold text-gray-500 uppercase block mb-1">Username Mitra</label><input id="gcUser" class="inp" value="${esc((ME.username && !isDummyUser) ? ME.username : '')}" placeholder="reseller_jaya"></div>
            <div><label class="text-[10px] font-bold text-gray-500 uppercase block mb-1">Nomor WhatsApp Aktif</label><input id="gcWa" class="inp" inputmode="tel" value="${isDummyWA ? '' : esc(rawWA)}" placeholder="081234567890"></div>
            <div><label class="text-[10px] font-bold text-gray-500 uppercase block mb-1">Kata Sandi (Opsional)</label><input id="gcPass" type="password" class="inp" placeholder="Minimal 6 karakter"></div>
          </div>
          <button id="gcBtn" class="btn btn-p w-full mt-4 !py-3">Simpan &amp; Lanjutkan</button>`, {dismiss: false});
        $('#gcBtn', m).onclick = async function() {
          const uName = $('#gcUser', m).value.trim();
          const wa = $('#gcWa', m).value.replace(/\D/g, '');
          const pass = $('#gcPass', m).value;
          if (!uName || uName.length < 3) return toast('Username minimal 3 karakter', 'err');
          if (!wa || wa.length < 10) return toast('Nomor WhatsApp minimal 10 digit', 'err');
          busy(this, true, 'Menyimpan...');
          try {
            const res = await fetch(ROOT_PREFIX + 'api/sysdatabase/auth.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ action: 'update_profile', session_token: ME.session_token, username: uName, nomorwa: wa, password: pass || undefined })
            });
            const d = await res.json();
            if (d && d.status) {
              ME.username = uName;
              ME.nomorwa = wa;
              ME.profile_completed = true;
              m.remove();
              paintHeader();
              if (TAB === 'home') renderHome();
              toast('Profil berhasil dilengkapi!', 'ok');
            } else {
              toast((d && d.message) || 'Gagal menyimpan profil', 'err');
            }
          } catch (e) { toast('Kesalahan jaringan', 'err'); }
          finally { busy(this, false); }
        };
      }
    }
    
    function detectGameTitleSmart(fullTxt, kode, rawSub) {
      const text = (fullTxt + ' ' + kode + ' ' + (rawSub || '')).toLowerCase();
      if (text.includes('mobile legend') || kode.startsWith('DML') || kode.startsWith('ML') || text.includes('mlbb')) return 'Mobile Legends';
      if (text.includes('free fire') || kode.startsWith('DFF') || kode.startsWith('FF') || text.includes('ff max')) return 'Free Fire';
      if (text.includes('pubg') || kode.startsWith('DPUBG')) return 'PUBG Mobile';
      if (text.includes('honor of king') || kode.startsWith('HOK')) return 'Honor of Kings';
      if (text.includes('genshin') || text.includes('crystal genshin')) return 'Genshin Impact';
      if (text.includes('honkai') || text.includes('star rail') || kode.startsWith('HSR')) return 'Honkai Star Rail';
      if (text.includes('roblox') || kode.startsWith('RBLX')) return 'Roblox';
      if (text.includes('call of duty') || text.includes('codm') || kode.startsWith('COD')) return 'Call of Duty';
      if (text.includes('valorant') || kode.startsWith('VALO')) return 'Valorant';
      if (text.includes('point blank') || kode.startsWith('PB')) return 'Point Blank';
      if (text.includes('sausage')) return 'Sausage Man';
      if (text.includes('arena of valor') || text.includes('aov')) return 'Arena of Valor';
      if (text.includes('efootball') || text.includes('pes mobile')) return 'eFootball';
      if (text.includes('undawn')) return 'Undawn';
      if (text.includes('lifeafter')) return 'LifeAfter';
      if (text.includes('lords mobile')) return 'Lords Mobile';
      if (text.includes('ragnarok') || kode.startsWith('RO')) return 'Ragnarok';
      if (text.includes('brawl stars')) return 'Brawl Stars';
      if (text.includes('clash of clans') || text.includes('coc')) return 'Clash of Clans';
      if (text.includes('steam') || kode.startsWith('STM')) return 'Steam Wallet';
      if (text.includes('unipin') || kode.startsWith('UP')) return 'UniPin';
      if (text.includes('razer') || kode.startsWith('RZ')) return 'Razer Gold';
      if (text.includes('google play') || text.includes('gplay')) return 'Google Play';
      if (text.includes('playstation') || text.includes('psn')) return 'PlayStation';
      if (rawSub && rawSub.trim() && !/^(game|voucher|digital|umum|all)$/i.test(rawSub.trim())) {
        const s = rawSub.trim();
        return s.charAt(0).toUpperCase() + s.slice(1);
      }
      const clean = fullTxt.replace(/(?:voucher|topup|top up|game|diamond|diamonds|dm|promo|instant|fast|murah|membership|weekly|pass|starlight|resmi)\b/gi, '').replace(/[^a-z0-9\s]/gi, ' ').replace(/\s+/g, ' ').trim();
      const words = clean.split(' ').filter(w => w.length > 2 && !/^\d+$/.test(w));
      if (words.length >= 2) return (words[0] + ' ' + words[1]).replace(/\b\w/g, l => l.toUpperCase());
      if (words.length === 1) return words[0].replace(/\b\w/g, l => l.toUpperCase());
      return 'Game Lainnya';
    }
    function detectDataSubfilter(item) {
      const kode = String(item.kode || item.sku || '').toUpperCase();
      const nama = String(item.nama || '');
      const full = (nama + ' ' + kode).toLowerCase();
      if (full.includes('circle')) return 'circle';
      if (full.includes('bebas puas') || full.includes('bebaspuas') || kode.startsWith('XDP')) return 'bebas_puas';
      if (full.includes('flex') || kode.startsWith('XCF')) return 'flex';
      if (full.includes('akrab') || kode.startsWith('XLA') || kode.startsWith('XDA') || kode.startsWith('XVIP')) return 'akrab';
      if (full.includes('all jaringan') || full.includes('semua jaringan')) return 'all_jaringan';
      if (full.includes('hotrod')) return 'hotrod';
      if (full.includes('xtra combo') || full.includes('xcombo') || kode.startsWith('XCA')) return 'xtra_combo';
      if (full.includes('super seru') || full.includes('superseru')) return 'super_seru';
      if (full.includes('sakti')) return 'sakti';
      if (full.includes('omg') || full.includes('ketengan')) return 'omg';
      if (full.includes('gigamax') || full.includes('maxstream')) return 'gigamax';
      if (full.includes('freedom internet') || full.includes('freedom int')) return 'freedom_internet';
      if (full.includes('freedom')) return 'freedom_combo';
      if (full.includes('yellow')) return 'yellow';
      if (full.includes('bronet') || kode.startsWith('AAB')) return 'bronet';
      if (full.includes('aigo') || full.includes('voucher fisik')) return 'aigo';
      if (full.includes('warnet')) return 'warnet';
      if (full.includes('owsem')) return 'owsem';
      if (full.includes('happy')) return 'happy';
      if (full.includes('alwayson') || full.includes('always on') || full.includes('aon')) return 'aon';
      if (full.includes('nonstop')) return 'nonstop';
      if (full.includes('gokil')) return 'gokil';
      if (/(^|[^0-9a-z])(1|2|3|4|5) *(hr|hari|d|day)($|[^0-9a-z])/i.test(full) || /(harian|mini|kilat)/i.test(full)) return 'harian';
      if (/(^|[^0-9a-z])(6|7|10|14|15) *(hr|hari|d|day)($|[^0-9a-z])/i.test(full) || /(mingguan|weekly)/i.test(full)) return 'mingguan';
      if (full.includes('malam') || full.includes('youtube') || full.includes('tiktok') || full.includes('sosmed') || full.includes('booster')) return 'addon';
      if (/(28|30|60|90) *(hr|hari|d|day)/i.test(full) || full.includes('bulanan') || full.includes('reguler')) return 'bulanan';
      return 'lainnya';
    }
    const DATA_SUB_LABELS = { circle:'Circle', bebas_puas:'Bebas Puas', flex:'Combo Flex', akrab:'Akrab', all_jaringan:'All Jaringan', hotrod:'Hotrod', xtra_combo:'Xtra Combo', super_seru:'Super Seru', sakti:'Sakti', omg:'OMG!', gigamax:'GigaMax', freedom_internet:'Freedom Net', freedom_combo:'Freedom Combo', yellow:'Yellow', bronet:'Bronet', aigo:'AIGO', warnet:'Warnet', owsem:'Owsem', happy:'Happy', aon:'AlwaysOn', nonstop:'Nonstop', gokil:'Gokil Max', harian:'Harian', mingguan:'Mingguan', addon:'Add-on', bulanan:'Bulanan', lainnya:'Lainnya' };
    function detectGameSubfilter(item) {
      const full = (String(item.nama || '') + ' ' + String(item.kode || '')).toLowerCase();
      const price = parseInt(item.harga || 0, 10);
      if (/weekly|pass|membership|starlight|twilight|member|level up|subscription/i.test(full)) return 'pass';
      const m = full.match(/(\d+)\s*(?:dm|diamond|diamonds|uc|cp|zeny|genesis|crystal)/i);
      const cnt = m ? parseInt(m[1], 10) : 0;
      if ((cnt > 0 && cnt < 100) || (cnt === 0 && price > 0 && price < 20000)) return 'small';
      if ((cnt >= 100 && cnt <= 500) || (cnt === 0 && price >= 20000 && price <= 100000)) return 'medium';
      if (cnt > 500 || price > 100000) return 'large';
      return 'all';
    }
    function parsePlnSn(rawSn, meterNo) {
      let str = String(rawSn || '').trim();
      if (!str || (/akan diproses|sedang diproses|menunggu/i.test(str) && !str.includes('/'))) return null;
      const snIdx = str.search(/SN\s*[:.]\s*/i);
      let p = snIdx >= 0 ? str.slice(snIdx).replace(/^SN\s*[:.]\s*/i, '').trim() : str;
      if (p.includes('/')) {
        const parts = p.split('/').map(x => x.trim()).filter(Boolean);
        if (parts.length >= 4) return { id: parts[0].replace(/\D/g, '') || meterNo, nama: parts[1], daya: parts[2] + ' / ' + parts[3] };
        if (parts.length === 3) return parts[0].replace(/\D/g, '').length >= 8 ? { id: parts[0].replace(/\D/g, ''), nama: parts[1], daya: parts[2] } : { id: meterNo, nama: parts[0], daya: parts[1] + ' / ' + parts[2] };
        if (parts.length === 2) return parts[0].replace(/\D/g, '').length >= 8 ? { id: parts[0].replace(/\D/g, ''), nama: parts[1], daya: 'PLN Prabayar' } : { id: meterNo, nama: parts[0], daya: parts[1] };
    
    
      }
      const nm = p.match(/(?:AN|A\/N|NAMA)\s*[:.]?\s*([A-Za-z0-9\s.]+?)(?:\s+(?:TARIF|DAYA|R\d|\d+VA|\/|$))/i);
      const dy = p.match(/([RIBSPT]\d+[A-Z]*\s*\/\s*\d+\s*VA)/i);
      if (nm) return { id: meterNo, nama: nm[1].trim(), daya: dy ? dy[1].trim() : 'PLN Prabayar' };
      return null;
    }
    function parseEmoneySn(rawSn, targetNo) {
      let str = String(rawSn || '').trim();
      if (!str || /akan diproses|sedang diproses|menunggu|dalam proses|antre|antri/i.test(str)) return null;
      const snIdx = str.search(/SN\s*[:.]\s*/i);
      if (snIdx >= 0) str = str.slice(snIdx).replace(/^SN\s*[:.]\s*/i, '').trim();
      str = str.replace(/\.\s*Saldo\s*@.*$/i, '').replace(/\.$/, '').trim();
      const res = { nomor: targetNo, nama: '', limit: '' };
      const parts = str.split('/');
      parts.forEach(x => {
    const it = x.trim();
    if (/^NOMOR\s*[:=]/i.test(it)) res.nomor = it.replace(/^NOMOR\s*[:=]\s*/i, '').trim();
    else if (/^NAMA\s*[:=]/i.test(it)) res.nama = it.replace(/^NAMA\s*[:=]\s*/i, '').trim();
    else if (/^LIMIT(?: BULANAN)?\s*[:=]/i.test(it)) res.limit = it.replace(/^LIMIT(?: BULANAN)?\s*[:=]\s*/i, '').trim();
      });
      if (!res.nama) {
    const m = str.match(/(?:NAMA|A\/N|\bAN)\s*[:=]\s*([A-Za-z0-9\s.]+?)(?:\/|$)/i);
    if (m) res.nama = m[1].trim();
    else if (parts.length >= 2 && !parts[1].includes(':')) res.nama = parts[1].trim();
    else if (!/^\d+$/.test(str) && str.length >= 3 && !/gagal|salah|tidak ditemukan|cek nama/i.test(str)) res.nama = str;
      }
      return res.nama ? res : null;
    }
    function getApi4Clustering(item) {
      const rawF = String(item.filter || item.kategori || '').trim();
      const rawSub = String(item.subfilter || item.sub_filter || item.kode_provider || '').trim();
      const nama = String(item.nama || item.nama_produk || '').trim();
      const kode = String(item.kode || item.kode_produk || '').trim().toUpperCase();
      const fullTxt = (nama + ' ' + kode + ' ' + rawF + ' ' + rawSub).toLowerCase();
    
      let category = 'TAGIHAN';
      let provider = 'Umum';
      const isByu = fullTxt.includes('by.u') || fullTxt.includes('byu') || kode.startsWith('BYU') || kode.startsWith('VBYU');
      const isDataInd = fullTxt.includes('gb') || fullTxt.includes('mb') || fullTxt.includes('kuota') || fullTxt.includes('data') || fullTxt.includes('unlimited') || fullTxt.includes('topping') || fullTxt.includes('bikin');
    
      if (isByu) {
        category = (isDataInd && !fullTxt.includes('pulsa')) ? 'PAKET DATA' : 'PULSA';
        provider = 'By.U';
      } else if (kode.startsWith('BBS') || fullTxt.includes('bebas nominal') || rawF.toLowerCase().includes('nominal bebas')) {
        category = 'NOMINAL BEBAS';
      } else if (rawF.toLowerCase().includes('token pln') || (kode.startsWith('PLN') && !kode.startsWith('C') && !kode.startsWith('B') && !fullTxt.includes('pasca') && !fullTxt.includes('bulanan'))) {
        category = 'TOKEN PLN';
      } else if (kode.startsWith('CPLA') || kode.startsWith('BPLA') || (fullTxt.includes('pln') && (fullTxt.includes('pasca') || fullTxt.includes('bulanan') || fullTxt.includes('tagihan')))) {
        category = 'PLN BULANAN';
      } else if (rawF.toLowerCase().includes('tagihan pbb') || kode.startsWith('CPBB') || kode.startsWith('BPBB') || fullTxt.includes('pbb') || fullTxt.includes('pajak bumi')) {
        category = 'PBB';
      } else if (rawF.toLowerCase().includes('air pdam') || kode.startsWith('CPAM') || kode.startsWith('BPAM') || fullTxt.includes('pdam')) {
        category = 'PDAM';
      } else if (kode.startsWith('CBPJS') || kode.startsWith('BBPJS') || fullTxt.includes('bpjs')) {
        category = 'BPJS';
      } else if (fullTxt.includes('samsat') || fullTxt.includes('pkb') || fullTxt.includes('pajak kendaraan')) {
        category = 'PAJAK KENDARAAN';
      } else if (rawF.toLowerCase().includes('finance') || fullTxt.includes('cicilan') || fullTxt.includes('kredit') || fullTxt.includes('leasing') || fullTxt.includes('adira') || fullTxt.includes('fif') || fullTxt.includes('baf') || fullTxt.includes('wom')) {
        category = 'FINANCE';
      } else if (fullTxt.includes('indihome') || fullTxt.includes('biznet') || fullTxt.includes('first media') || fullTxt.includes('myrepublic') || fullTxt.includes('my republic') || fullTxt.includes('iconnet') || fullTxt.includes('cbn') || (rawF.toLowerCase().includes('internet') && !rawF.toLowerCase().includes('kuota') && !rawF.toLowerCase().includes('data'))) {
        category = 'INTERNET & TV';
      } else if (fullTxt.includes('halo') || fullTxt.includes('matrix') || fullTxt.includes('xplor') || (rawF.toLowerCase().includes('pascabayar') && (fullTxt.includes('telepon') || fullTxt.includes('hp')))) {
        category = 'HP PASCABAYAR';
      } else if (rawF.toLowerCase().includes('cetak voucher') || fullTxt.includes('perdana') || fullTxt.includes('voucher fisik')) {
        category = 'CETAK VOUCHER';
      } else if (rawF.toLowerCase().includes('sms') || rawF.toLowerCase().includes('telepon') || fullTxt.includes('nelpon')) {
        category = 'SMS TELEPON';
      } else if (rawF.toLowerCase().includes('dompet digital') || rawF.toLowerCase().includes('e-money') || rawF.toLowerCase().includes('e-wallet') || fullTxt.includes('dana') || fullTxt.includes('ovo') || fullTxt.includes('gopay') || fullTxt.includes('shopeepay') || fullTxt.includes('shopee') || fullTxt.includes('linkaja') || fullTxt.includes('isaku') || fullTxt.includes('grab') || fullTxt.includes('maxim') || fullTxt.includes('astrapay')) {
        category = 'E-WALLET';
      } else if (rawF.toLowerCase().includes('digital') || rawF.toLowerCase().includes('game') || fullTxt.includes('mobile legend') || fullTxt.includes('free fire') || fullTxt.includes('pubg') || fullTxt.includes('honor of king') || fullTxt.includes('roblox') || fullTxt.includes('genshin') || fullTxt.includes('steam') || fullTxt.includes('razer') || fullTxt.includes('unipin') || fullTxt.includes('google play') || fullTxt.includes('call of duty')) {
        category = 'DIGITAL GAME';
      } else if (rawF.toLowerCase().includes('kuota') || rawF.toLowerCase().includes('data') || rawF.toLowerCase().includes('bulk')) {
        category = 'PAKET DATA';
      } else if (rawF.toLowerCase().includes('pulsa') || fullTxt.includes('pulsa')) {
        category = 'PULSA';
      }
    
      if (['PULSA', 'PAKET DATA', 'CETAK VOUCHER', 'SMS TELEPON', 'HP PASCABAYAR'].includes(category)) {
        if (isByu) provider = 'By.U';
        else if (fullTxt.includes('telkomsel') || fullTxt.includes('tsel') || fullTxt.includes('halo')) provider = 'Telkomsel';
        else if (fullTxt.includes('indosat') || fullTxt.includes('isat') || fullTxt.includes('im3') || fullTxt.includes('matrix')) provider = 'Indosat';
        else if (fullTxt.includes('axis')) provider = 'Axis';
        else if (fullTxt.includes('xl') || fullTxt.includes('xplor')) provider = 'XL';
        else if (fullTxt.includes('tri') || fullTxt.includes('three')) provider = 'Tri';
        else if (fullTxt.includes('smartfren') || fullTxt.includes('smart')) provider = 'Smartfren';
        else provider = rawSub || 'All Operator';
      } else if (category === 'TOKEN PLN') {
        if (kode.startsWith('PLNP') || fullTxt.includes('promo')) provider = 'PLN Promo';
        else if (kode.startsWith('PLNB')) provider = 'PLN H2H';
        else if (kode.startsWith('PLNF')) provider = 'PLN Full Reply';
        else provider = 'PLN Reguler';
      } else if (category === 'E-WALLET' || category === 'NOMINAL BEBAS') {
        if (fullTxt.includes('dana')) provider = 'DANA';
        else if (fullTxt.includes('gopay') || fullTxt.includes('gojek')) provider = 'GoPay';
        else if (fullTxt.includes('shopee')) provider = 'ShopeePay';
        else if (fullTxt.includes('ovo')) provider = 'OVO';
        else if (fullTxt.includes('linkaja') || fullTxt.includes('link')) provider = 'LinkAja';
        else if (fullTxt.includes('isaku') || fullTxt.includes('saku')) provider = 'iSaku';
        else if (fullTxt.includes('grab')) provider = 'Grab';
        else if (fullTxt.includes('maxim')) provider = 'Maxim';
        else if (fullTxt.includes('astrapay')) provider = 'AstraPay';
        else if (fullTxt.includes('doku')) provider = 'Doku';
        else if (fullTxt.includes('kaspro')) provider = 'KasPro';
        else provider = rawSub || 'Lainnya';
      } else if (category === 'DIGITAL GAME') {
        provider = detectGameTitleSmart(fullTxt, kode, rawSub);
      } else if (category === 'PDAM' || category === 'PBB') {
        if (/surabaya|sidoarjo|malang|gresik|jember|kediri|banyuwangi|mojokerto|blitar|pasuruan|probolinggo|lamongan|madiun/i.test(fullTxt)) provider = 'Jawa Timur';
        else if (/semarang|solo|surakarta|magelang|banyumas|cilacap|tegal|pekalongan|yogyakarta|sleman|bantul/i.test(fullTxt)) provider = 'Jawa Tengah & DIY';
        else if (/bandung|bogor|bekasi|depok|tangerang|jakarta|dki|cirebon|karawang|serang|garut|tasikmalaya/i.test(fullTxt)) provider = 'Jabar, Banten & DKI';
        else if (/medan|padang|pekanbaru|palembang|lampung|batam|jambi|bengkulu|aceh/i.test(fullTxt)) provider = 'Sumatera';
        else if (/pontianak|banjarmasin|balikpapan|samarinda|palangkaraya|tarakan/i.test(fullTxt)) provider = 'Kalimantan';
        else if (/makassar|manado|palu|kendari|gorontalo/i.test(fullTxt)) provider = 'Sulawesi';
        else provider = rawSub || 'Wilayah Lainnya';
      } else if (category === 'FINANCE') {
        if (fullTxt.includes('adira')) provider = 'Adira Finance';
        else if (fullTxt.includes('fif')) provider = 'FIF Group';
        else if (fullTxt.includes('baf')) provider = 'BAF Finance';
        else if (fullTxt.includes('wom')) provider = 'WOM Finance';
        else if (fullTxt.includes('home credit')) provider = 'Home Credit';
        else if (fullTxt.includes('kredivo')) provider = 'Kredivo';
        else provider = rawSub || 'Multifinance';
      } else if (category === 'INTERNET & TV') {
        if (fullTxt.includes('indihome') || fullTxt.includes('speedy') || fullTxt.includes('telkom')) provider = 'IndiHome';
        else if (fullTxt.includes('biznet')) provider = 'Biznet';
        else if (fullTxt.includes('first media')) provider = 'First Media';
        else if (fullTxt.includes('myrepublic') || fullTxt.includes('my republic')) provider = 'MyRepublic';
        else if (fullTxt.includes('iconnet')) provider = 'Iconnet';
        else provider = rawSub || 'Provider Lainnya';
      } else {
        provider = rawSub || 'Umum';
      }
      return { category, provider };
    }
    
    function normalizeCatalogProduct(item, server) {
      const kode = String(item.kode_produk || item.kode || item.code || '').trim().toUpperCase();
      if (!kode || kode.startsWith('XLAP') || kode.startsWith('CEK')) return null;
    
      // Sembunyikan kode B... / BYR pascabayar 2-tahap (digantikan pasangan C... inquiry)
      const isByuOrDirect = kode.startsWith('BYU') || kode.startsWith('VBYU') || kode.startsWith('BBS') || kode.startsWith('BNI') || kode.startsWith('BSAF') || kode.startsWith('BEIN') || kode.startsWith('BELI');
      if (server === 'api4' && !isByuOrDirect && ((kode.startsWith('B') && kode.length > 3) || kode.includes('BYR'))) return null;
    
      let nama = String(item.nama_produk || item.nama || item.name || item.keterangan || kode).trim();
      const jProd = String(item.jenis_produk || '').toLowerCase();
      const isInquiry = (jProd === 'cek&bayar') || (server === 'api4' && !kode.startsWith('COMBO') && !kode.startsWith('CODM') && !kode.startsWith('CPSBB') && !/^C\d+BB$/.test(kode) && (kode.startsWith('C') && kode.length >= 4 || kode.startsWith('INQ')));
      if (isInquiry) {
        if (/^cek\s+tagihan\s+/i.test(nama)) nama = nama.replace(/^cek\s+tagihan\s+/i, 'Cek & Bayar ');
        else if (/^cek\s+/i.test(nama)) nama = nama.replace(/^cek\s+/i, 'Cek & Bayar ');
        else if (!/cek/i.test(nama)) nama = 'Cek & Bayar ' + nama;
      }
    
      const harga = parseInt(item.harga_final || item.harga_jual || item.price || item.harga || 0, 10);
      const isVirtual = !!(item.is_virtual || item.isVirtual);
      const stockVal = item.stock !== undefined ? String(item.stock) : (isVirtual ? '0' : '999');
      const stockNum = parseInt(stockVal, 10);
      const stUpper = String(item.status || '').toUpperCase();
      const isDown = (item.gangguan == 1) || (item.kosong == 1) || ['GANGGUAN', 'KOSONG', 'CLOSE', 'TUTUP', 'OFF', 'NONAKTIF', 'HABIS'].includes(stUpper) || (!isNaN(stockNum) && stockNum <= 0);
    
      let kategori = String(item.filter || item.kategori || item.category || '').trim();
      let produk = '';
      if (server === 'api1') {
        if (kategori && kategori.toUpperCase() !== 'UMUM' && !kode.startsWith('XL') && !kode.startsWith('AX') && !kode.startsWith('AIGO')) {
          produk = kategori;
        } else if (kode.startsWith('XLA')) { produk = 'Akrab Fresh (XLA)'; }
        else if (kode.startsWith('XDA')) { produk = 'Akrab (XDA)'; }
        else if (kode.startsWith('XVIP')) { produk = 'Akrab VIP (XVIP)'; }
        else if (kode.startsWith('XCA')) { produk = 'XL Combo (XCA)'; }
        else if (kode.startsWith('XCF')) { produk = 'XL Flex (XCF)'; }
        else if (kode.startsWith('XLB')) { produk = 'XL Booster (XLB)'; }
        else if (kode.startsWith('AX') || kode.startsWith('AIGO')) { produk = 'Axis AIGO'; }
        else { produk = (kategori && kategori.toUpperCase() !== 'UMUM') ? kategori : 'Akrab Lainnya'; }
        kategori = 'AKRAB XLA V1';
      } else if (server === 'api2') {
        const nLow = nama.toLowerCase();
        const cLow = kategori.toLowerCase();
        if (nLow.includes('uji coba') || cLow.includes('uji coba') || kode.includes('TRIAL')) return null;
        let catName = (kategori && kategori.toUpperCase() !== 'UMUM' && !cLow.includes('kaje')) ? kategori : '';
        const fullLow = (catName + ' ' + nama).toLowerCase();
        let pfx = '';
        if (kode.startsWith('XDA') || fullLow.includes('akrab anggota') || fullLow.includes('akrab nggota')) { pfx = 'XDA'; if (!catName) catName = 'Akrab Anggota'; }
        else if (kode.startsWith('XDP') || fullLow.includes('bebas puas')) { pfx = 'XDP'; if (!catName) catName = 'Bebas Puas'; }
        else if (kode.startsWith('AAB') || fullLow.includes('bronet')) { pfx = 'AAB'; if (!catName) catName = 'AIGO Bronet'; }
        else if (kode.startsWith('XDF') || fullLow.includes('flex max') || fullLow.includes('flexmax')) { pfx = 'XDF'; if (!catName) catName = 'Flex Max'; }
        else if (kode.startsWith('ADU') || fullLow.includes('ultra')) { pfx = 'ADU'; if (!catName) catName = 'Ultra'; }
        else if (kode.startsWith('XLA') || fullLow.includes('fresh')) { pfx = 'XLA'; if (!catName) catName = 'Akrab Fresh'; }
        else if (kode.startsWith('XVIP') || fullLow.includes('vip')) { pfx = 'XVIP'; if (!catName) catName = 'Akrab VIP'; }
        else if (kode.startsWith('XCA') || fullLow.includes('combo')) { pfx = 'XCA'; if (!catName) catName = 'XL Combo'; }
        else if (kode.startsWith('XCF') || fullLow.includes('flex')) { pfx = 'XCF'; if (!catName) catName = 'XL Flex'; }
        else { const mc = kode.match(/^[A-Z]{3,4}/); pfx = mc ? mc[0] : ''; if (!catName) catName = 'Paket Data'; }
        const cleanCat = pfx ? catName.replace(new RegExp('^' + pfx + '\\s*[-–:]?\\s*', 'i'), '').trim() : catName;
        kategori = 'AKRAB XDA V2';
        produk = pfx ? (pfx + ' - ' + (cleanCat || 'Paket Data')) : (cleanCat || 'Paket Data V2');
    
      } else {
        const c = getApi4Clustering(Object.assign({}, item, { nama, kode }));
        kategori = c.category;
        produk = c.provider;
      }
    
      const isOpen = !isInquiry && (jProd === 'bebasnominal' || kode.startsWith('BBS') || /bebas nominal/i.test(nama));
      return {
        uid: server + '__' + kode,
        server,
        sku: kode,
        kode,
        nama,
        harga,
        kategori,
        produk,
        tipe: isInquiry ? 'inquiry' : (isOpen ? 'open' : 'regular'),
        raw_status: isDown ? 'gangguan' : 'normal',
        raw_stock: stockVal,
        status: isApiMaint(server) ? 'gangguan' : (isDown ? 'gangguan' : 'normal'),
        stock: isApiMaint(server) ? '0' : stockVal,
    
        deskripsi: String(item.deskripsi || item.description || item.keterangan || ''),
        is_virtual: isVirtual,
        prefix: Array.isArray(item.prefix) ? item.prefix : []
      };
    }
    
    let _isCatalogLoading = false;
    async function fetchServerCatalogWithRetry(srv, apiKey, retries = 1) {
      for (let attempt = 0; attempt <= retries; attempt++) {
        try {
          const res = await fetch(ROOT_PREFIX + `api.php?action=list&api=${srv}&api_key=${encodeURIComponent(apiKey)}&_t=${Date.now()}`, { cache: 'no-store' });
          if (!res.ok) throw new Error('HTTP ' + res.status);
          const j = await res.json();
          const rawList = (j && Array.isArray(j.data)) ? j.data : ((j && Array.isArray(j.produk)) ? j.produk : (Array.isArray(j) ? j : null));
          const isValidOk = Array.isArray(rawList) && (!j || j.status !== false);
          if (isValidOk && !(srv === 'api2' && rawList.length === 0 && attempt < retries)) {
            return { srv, ok: true, list: rawList };
          }
        } catch (e) {}
        if (attempt < retries) await new Promise(r => setTimeout(r, 900));
      }
      return { srv, ok: false, list: [] };
    }
    async function loadCatalog() {
      if (_isCatalogLoading) return;
      _isCatalogLoading = true;
      try {
        if (!CAT.length) {
          try {
            const cached = JSON.parse(localStorage.getItem('dt17_ppob_cat_cache') || '[]');
            if (Array.isArray(cached) && cached.length) CAT = cached;
          } catch (e) {}
        }
        const allowed = getAllowedApis();
        const apiKey = (ME && isUserVerified()) ? ME.api_key : '';
        await Promise.all(allowed.map(async srv => {
          const { ok, list } = await fetchServerCatalogWithRetry(srv, apiKey, srv === 'api2' ? 2 : 1);
          if (ok && list.length > 0) {
            const normList = [];
            list.forEach(raw => {
              const norm = normalizeCatalogProduct(raw, srv);
              if (norm) normList.push(norm);
            });
            CAT = CAT.filter(x => x.server !== srv).concat(normList);
            try { localStorage.setItem('dt17_ppob_cat_cache', JSON.stringify(CAT)); } catch (e) {}
            if ((srv === 'api1' || srv === 'api2') && TAB === 'home') drawHomeLiveStock();
          }
        }));
      } finally {
        _isCatalogLoading = false;
      }
    }
    
    async function loadUserHistoryData() {
      if (!ME || !ME.session_token) return [];
      try {
        const [resH, resPo] = await Promise.all([
          fetch(ROOT_PREFIX + 'api/sysdatabase/auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'my_history', session_token: ME.session_token, _t: Date.now() }),
            cache: 'no-store'
          }).then(r => r.json()).catch(() => null),
          fetch(ROOT_PREFIX + `api/preorder.php?action=my_list&username=${encodeURIComponent(ME.username || '')}&session_token=${encodeURIComponent(ME.session_token)}&_t=${Date.now()}`, { cache: 'no-store' })
            .then(r => r.json()).catch(() => null)
        ]);
        if (resH && resH.status && Array.isArray(resH.data)) {
          HIST = resH.data.filter(x => !String(x.kode_produk || '').toUpperCase().startsWith('CEK'));
          if (typeof checkNewlyPaidTopupsForVoice === 'function') checkNewlyPaidTopupsForVoice(HIST);
    
        }
        if (resPo && resPo.status && Array.isArray(resPo.data)) {
          PO_LIST = resPo.data;
        }
        try {
          const pendingStr = localStorage.getItem('dt17_pending_topup_' + ME.username);
          if (pendingStr) {
            const pending = JSON.parse(pendingStr);
            const targetRefId = pending.id || pending.ref_id || pending.refid_h2h;
            const resolved = HIST.find(x => (x.refid_h2h === targetRefId || x.refid_pusat === targetRefId) && String(x.status || '').toUpperCase() !== 'PENDING');
            const timeoutMs = pending.is_dedicated ? (1800 * 1000) : (3600 * 1000);
            if (resolved || (Date.now() - (pending.time || 0) > timeoutMs)) {
              localStorage.removeItem('dt17_pending_topup_' + ME.username);
            } else if (targetRefId) {
              const exists = HIST.find(x => (x.refid_h2h === targetRefId || x.refid_pusat === targetRefId));
              if (!exists) {
                const d = new Date(pending.time || Date.now());
                const ds = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0') + ' ' + String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0') + ':' + String(d.getSeconds()).padStart(2, '0');
                HIST.unshift({
                  created_at: ds,
                  refid_h2h: targetRefId,
                  server_code: 'TOPUP SALDO',
                  server_name: pending.is_dedicated ? 'Server 1 Dedicated Route' : (pending.server_name || 'Topup Otomatis'),
                  is_dedicated: !!pending.is_dedicated,
                  is_personal_khfy: !!pending.is_dedicated,
                  wallet_used: pending.wallet || 'akrab',
                  kode_produk: pending.is_dedicated ? 'TOPUP_DEDICATED' : (pending.kode_produk || 'SALDO'),
                  produk_nama: pending.is_dedicated ? 'Topup Saldo Server 1 Dedicated' : (pending.produk_nama || 'Topup Saldo'),
                  target: pending.target || 'TRANSFER',
                  harga: (pending.unique_amount || pending.amount || 0),
                  total_transfer: (pending.unique_amount || pending.amount || 0),
                  status: 'PENDING',
                  sn: pending.sn || (pending.is_dedicated ? 'Menunggu Pembayaran (30 Menit)' : 'Menunggu Pembayaran / Konfirmasi'),
                  message: pending.message || 'Menunggu Pembayaran'
                });
              }
            }
          }
        } catch (lpErr) {}
        try {
          const pendingIuStr = localStorage.getItem('dt17_pending_isiuang_' + ME.username);
          if (pendingIuStr) {
            const pIu = JSON.parse(pendingIuStr);
            const targetIuRef = pIu.id || pIu.ref_id || pIu.refid_h2h;
            const resolvedIu = HIST.find(x => (x.refid_h2h === targetIuRef || x.refid_pusat === targetIuRef) && String(x.status || '').toUpperCase() !== 'PENDING');
            if (resolvedIu || (Date.now() - (pIu.time || 0) > 3600 * 1000)) {
              localStorage.removeItem('dt17_pending_isiuang_' + ME.username);
              clearNativePendingTicket(targetIuRef);
            } else if (targetIuRef) {
              const existsIu = HIST.find(x => (x.refid_h2h === targetIuRef || x.refid_pusat === targetIuRef));
              if (!existsIu) {
                const d = new Date(pIu.time || Date.now());
                const ds = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0') + ' ' + String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0') + ':' + String(d.getSeconds()).padStart(2, '0');
                HIST.unshift({
                  created_at: ds,
                  refid_h2h: targetIuRef,
                  server_code: 'TOPUP SALDO',
                  server_name: 'QRIS Toko (Isi Uang)',
                  wallet_used: 'ppob',
                  kode_produk: 'SALDO',
                  produk_nama: 'Isi Uang QRIS Toko' + (pIu.note ? ' (' + pIu.note + ')' : ''),
                  target: 'QRIS KASIR',
                  harga: (pIu.credit_amount || pIu.unique_amount || pIu.amount || 0),
                  total_transfer: (pIu.unique_amount || pIu.amount || 0),
                  status: 'PENDING',
                  sn: 'Menunggu Pembayaran QRIS',
                  message: 'Menunggu Pembayaran QRIS Pelanggan'
                });
              }
            }
          }
        } catch (iuLpErr) {}
    
      } catch (e) {}
      return HIST;
    
    }
    
    function checkBlockingOverlay() {
      const old = $('#sysBlockOverlay');
      if (old) old.remove();
      if (!ME || ME.role === 'admin') return false;
      const isMaint = !!(API_STATUS.maintenance || API_STATUS.is_maintenance || ME.is_maintenance || ME.maintenance);
      const isBlk = !!(ME.is_blocked || ME.status === 'blocked' || ME.status === 'suspended');
      if (!isMaint && !isBlk) return false;
      const ov = document.createElement('div');
      ov.id = 'sysBlockOverlay';
      ov.className = 'fixed inset-0 z-[220] bg-slate-950/95 backdrop-blur-md flex items-center justify-center p-5';
      ov.innerHTML = `<div class="bg-white dark:bg-gray-900 rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-rose-200 dark:border-rose-900">
        <div class="w-16 h-16 rounded-2xl ${isMaint ? 'bg-amber-50 text-amber-500' : 'bg-rose-50 text-rose-500'} grid place-items-center text-3xl mx-auto mb-3"><i class="fas ${isMaint ? 'fa-screwdriver-wrench' : 'fa-user-slash'}"></i></div>
        <h2 class="font-black text-lg text-gray-900 dark:text-white">${isMaint ? 'Sistem Sedang Maintenance' : 'Akses Akun Ditangguhkan'}</h2>
        <p class="text-xs text-gray-500 mt-2 leading-relaxed">${isMaint ? 'Sistem sedang dalam pemeliharaan berkala untuk peningkatan performa. Silakan coba beberapa saat lagi.' : 'Akun Anda sedang ditangguhkan oleh Admin. Silakan hubungi CS Telegram untuk bantuan pemulihan.'}</p>
        <div class="flex gap-2 mt-5">
          <button onclick="logout()" class="btn btn-r flex-1 text-xs"><i class="fas fa-sign-out-alt"></i> Keluar</button>
          <button onclick="openAdminCs()" class="btn btn-p flex-1 text-xs"><i class="fab fa-telegram-plane"></i> Hubungi CS</button>
        </div>
      </div>`;
      document.body.appendChild(ov);
      return true;
    }
    async function enterApp() {
      try { localStorage.setItem('dt17_last_portal', 'ppob'); } catch (e) {}
      document.cookie = 'dt17_last_portal=ppob; path=/; max-age=31536000; SameSite=Lax';
      $('#viewAuth').classList.add('hidden');
      $('#viewMain').classList.remove('hidden');
      $('#boot').classList.add('hidden');
      paintHeader();
      go('home');
      await Promise.all([loadSystemConfigs(), loadCatalog(), loadUserHistoryData()]);
      if (isDedicatedUser()) await syncDedicatedBalanceLive(true);
      paintBanner();
      if (checkBlockingOverlay()) return;
      checkProfileCompletion();
      if (TAB === 'home') renderHome();
      checkPendingTransactionsStatus();
      if (typeof startLiveChatPoll === 'function') startLiveChatPoll();
    
      clearInterval(verifyPollT);
      if (!isUserVerified()) {
        verifyPollT = setInterval(async () => {
          if (document.hidden || !ME) return;
          if (isUserVerified()) { clearInterval(verifyPollT); return; }
          try {
            await loadMe();
            if (isUserVerified()) {
              clearInterval(verifyPollT);
              await Promise.all([loadCatalog(), loadUserHistoryData()]);
              const mr = $('#modalRoot');
              if (mr) mr.innerHTML = '';
              if (TAB === 'home') renderHome();
              else if (TAB === 'akun') renderAkun();
              toast('Akun Anda telah aktif & terverifikasi!', 'ok');
            }
          } catch (e) {}
        }, 5000);
      }
    
      if (getAllowedApis().includes('api2') && !CAT.some(i => i.server === 'api2')) {
        setTimeout(async () => {
          if (!ME) return;
          await loadCatalog();
          if (TAB === 'home') drawHomeLiveStock();
        }, 2500);
      }
      clearInterval(pollT);
      let _pollTick = 0;
      pollT = setInterval(async () => {
        if (!ME) return;
        if (document.hidden) {
          await loadUserHistoryData();
          await checkPendingTransactionsStatus();
          return;
        }
        _pollTick++;
        await loadSystemConfigs();
        if (checkBlockingOverlay()) return;
        await loadMe();
        await loadUserHistoryData();
        await checkPendingTransactionsStatus();
        if (_pollTick % 5 === 0) {
          await loadCatalog();
          if (TAB === 'home') drawHomeLiveStock();
        }
        if (TAB === 'home') drawHomeMiniHistory();
        if (TAB === 'history') drawHistory();
      }, 5000);
    
    
    
    }
    
    function go(tab) {
      const prevTab = TAB;
      if (tab === 'isiuang') { tab = 'kasir'; if (typeof KS !== 'undefined') KS.tab = 'qris'; }
      TAB = tab;
      document.querySelectorAll('[id^=v-]').forEach(e => e.classList.add('hidden'));
      $('#v-' + tab).classList.remove('hidden');
      const mh = $('#mainHeader');
      if (mh) mh.classList.toggle('hidden', tab !== 'home');
      document.querySelectorAll('#bottomNav .nav-item').forEach(b => {
        const on = b.dataset.tab === tab;
        b.classList.toggle('text-blue-600', on);
        b.classList.toggle('dark:text-blue-400', on);
        b.classList.toggle('text-gray-400', !on);
        b.classList.toggle('dark:text-gray-500', !on);
      });
      if (tab === 'home') { paintHeader(); if (prevTab === 'topup' && isDedicatedUser()) syncDedicatedBalanceLive(true); }
      if ((prevTab === 'isiuang' || prevTab === 'kasir') && tab !== 'kasir' && typeof stopIsiUangTimers === 'function') stopIsiUangTimers();
      ({ home: renderHome, history: renderHistory, topup: renderTopup, kasir: renderKasir, akun: renderAkun, isiuang: renderKasir })[tab]();
      window.scrollTo({ top: 0 });
    
    }
    
    window._homeSvcMode = (localStorage.getItem('dt17_home_svc_mode') === 'ppob') ? 'ppob' : 'akrab';
    
    function syncHomeSvcSliderUI(animate = true) {
      const isPpob = isPpobEnabled() && window._homeSvcMode === 'ppob';
      const track = $('#homeSvcTrack');
      const vp = $('#homeSvcViewport');
      const pill = $('#homeSvcPill');
      const bAk = $('#btnSvcAkrab');
      const bPp = $('#btnSvcPpob');
      const title = $('#homeSvcTitle');
      const dotAk = $('#svcDotAkrab');
      const dotPp = $('#svcDotPpob');
      const footTxt = $('#homeSvcFootTxt');
      const footBtn = $('#homeSvcFootBtn');
      if (track) {
        track.style.transition = animate ? 'transform 0.36s cubic-bezier(0.22, 1, 0.36, 1)' : 'none';
        track.style.transform = isPpob ? 'translateX(-50%)' : 'translateX(0%)';
      }
      if (pill) {
        pill.style.transition = animate ? 'transform 0.32s cubic-bezier(0.22, 1, 0.36, 1)' : 'none';
        pill.style.transform = isPpob ? 'translateX(100%)' : 'translateX(0%)';
      }
      if (bAk) bAk.className = 'relative z-10 w-16 py-1 rounded-full text-[10px] font-extrabold transition-colors duration-200 ' + (!isPpob ? 'text-white' : 'text-gray-500 dark:text-gray-400');
      if (bPp) bPp.className = 'relative z-10 w-16 py-1 rounded-full text-[10px] font-extrabold transition-colors duration-200 ' + (isPpob ? 'text-white' : 'text-gray-500 dark:text-gray-400');
      if (title) title.textContent = isPpob ? 'Semua Layanan PPOB' : 'Menu Layanan Akrab';
      if (dotAk) dotAk.className = 'h-1.5 rounded-full transition-all duration-300 ' + (!isPpob ? 'w-5 bg-blue-600' : 'w-1.5 bg-gray-300 dark:bg-gray-700');
      if (dotPp) dotPp.className = 'h-1.5 rounded-full transition-all duration-300 ' + (isPpob ? 'w-5 bg-blue-600' : 'w-1.5 bg-gray-300 dark:bg-gray-700');
      if (footTxt) footTxt.textContent = isPpob ? 'Geser kanan untuk kembali ke XL Akrab' : 'Geser kiri untuk layanan PPOB lengkap';
      if (footBtn) {
        footBtn.textContent = isPpob ? '← Menu Akrab' : 'Buka PPOB →';
        footBtn.setAttribute('onclick', `setHomeSvcMode('${isPpob ? 'akrab' : 'ppob'}')`);
      }
      if (vp && track) {
        const activeSlide = track.children[isPpob ? 1 : 0];
        if (activeSlide) {
          const targetH = activeSlide.offsetHeight;
          if (targetH > 0) {
            if (animate) {
              vp.style.height = vp.offsetHeight + 'px';
              requestAnimationFrame(() => {
                vp.style.transition = 'height 0.32s cubic-bezier(0.22, 1, 0.36, 1)';
                vp.style.height = targetH + 'px';
              });
              clearTimeout(window._homeSvcHTo);
              window._homeSvcHTo = setTimeout(() => { if ($('#homeSvcViewport')) $('#homeSvcViewport').style.height = 'auto'; }, 340);
            } else {
              vp.style.height = 'auto';
            }
          }
        }
      }
    }
    function setHomeSvcMode(mode, animate = true) {
      window._homeSvcMode = (mode === 'ppob' && isPpobEnabled()) ? 'ppob' : 'akrab';
      try { localStorage.setItem('dt17_home_svc_mode', window._homeSvcMode); } catch (e) {}
      if ($('#homeSvcTrack')) {
        syncHomeSvcSliderUI(animate);
      } else {
        renderHome();
      }
    }
    function openPpobCenter() {
      if (!isPpobEnabled()) return openAkrabMenu();
      window._homeSvcMode = 'ppob';
      try { localStorage.setItem('dt17_home_svc_mode', 'ppob'); } catch (e) {}
      go('home');
      setTimeout(() => {
        const el = $('#homeServicesWrap');
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }, 60);
    }
    async function refreshHomeStock() {
      const btn = $('#btnRefreshHomeStock');
      if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin text-[10px]"></i><span>Memuat...</span>'; }
      try { await loadCatalog(); } catch (e) {}
      renderHome();
      toast('Stok & katalog diperbarui', 'ok');
    }
    
    const CAT_ICON_META = [
      [/NOMINAL BEBAS/i, { ic: 'fa-paper-plane', bg: 'from-cyan-500 to-blue-600 shadow-cyan-500/25' }],
      [/E-WALLET/i, { ic: 'fa-wallet', bg: 'from-emerald-500 to-green-600 shadow-emerald-500/25' }],
      [/AKRAB XLA/i, { ic: 'fa-bolt', bg: 'from-blue-600 to-indigo-600 shadow-blue-500/25' }],
      [/AKRAB XDA/i, { ic: 'fa-rocket', bg: 'from-purple-600 to-fuchsia-600 shadow-purple-500/25' }],
      [/PULSA/i, { ic: 'fa-mobile-screen-button', bg: 'from-orange-500 to-amber-500 shadow-orange-500/25' }],
      [/SMS|TELEPON/i, { ic: 'fa-phone-volume', bg: 'from-sky-500 to-indigo-500 shadow-sky-500/25' }],
      [/PAKET DATA|KUOTA/i, { ic: 'fa-wifi', bg: 'from-blue-600 to-sky-500 shadow-blue-500/25' }],
      [/TOKEN PLN/i, { ic: 'fa-bolt', bg: 'from-amber-400 to-orange-500 shadow-amber-500/25' }],
      [/PLN BULANAN/i, { ic: 'fa-file-invoice-dollar', bg: 'from-teal-500 to-emerald-600 shadow-teal-500/25' }],
      [/DIGITAL GAME|GAME/i, { ic: 'fa-gamepad', bg: 'from-violet-600 to-purple-600 shadow-purple-500/25' }],
      [/CETAK VOUCHER|VOUCHER/i, { ic: 'fa-ticket', bg: 'from-indigo-500 to-blue-600 shadow-indigo-500/25' }],
      [/PDAM/i, { ic: 'fa-faucet-drip', bg: 'from-cyan-500 to-blue-600 shadow-cyan-500/25' }],
      [/BPJS/i, { ic: 'fa-heart-pulse', bg: 'from-green-500 to-emerald-600 shadow-green-500/25' }],
      [/FINANCE|CICILAN/i, { ic: 'fa-landmark', bg: 'from-amber-600 to-yellow-600 shadow-amber-600/25' }],
      [/PAJAK KENDARAAN|SAMSAT/i, { ic: 'fa-car', bg: 'from-orange-600 to-red-600 shadow-red-500/25' }],
      [/HP PASCABAYAR/i, { ic: 'fa-sim-card', bg: 'from-indigo-600 to-violet-600 shadow-indigo-500/25' }],
      [/PBB/i, { ic: 'fa-building-columns', bg: 'from-slate-600 to-slate-800 shadow-slate-500/25' }],
      [/INTERNET/i, { ic: 'fa-tv', bg: 'from-rose-500 to-pink-600 shadow-rose-500/25' }],
      [/TAGIHAN/i, { ic: 'fa-receipt', bg: 'from-slate-500 to-gray-700 shadow-slate-500/25' }]
    ];
    function getCatIconMeta(cat) {
      const hit = CAT_ICON_META.find(x => x[0].test(String(cat || '')));
      return hit ? hit[1] : { ic: 'fa-layer-group', bg: 'from-blue-600 to-indigo-600 shadow-blue-500/25' };
    }
    function catIconHtml(cat) {
      const m = getCatIconMeta(cat);
      return `<i class="fa-solid ${m.ic}"></i>`;
    }
    function providerIconHtml(cat, provName, sizeCls = 'w-11 h-11 rounded-2xl text-[17px]') {
      const p = String(provName || '').toLowerCase();
      const c = String(cat || '').toUpperCase();
      let m = Object.assign({}, getCatIconMeta(c));
      let provFile = '';
      if (p.includes('telkomsel') || p.includes('tsel') || p.includes('halo')) { m = { ic: 'fa-signal', bg: 'from-red-600 to-rose-600 shadow-red-500/25' }; provFile = 'Telkomsel.png'; }
      else if (p.includes('indosat') || p.includes('im3') || p.includes('matrix')) { m = { ic: 'fa-tower-cell', bg: 'from-amber-500 to-red-500 shadow-amber-500/25' }; provFile = 'Indosat.png'; }
      else if (p === 'xl' || p.includes('xl ') || p.includes('akrab') || p.includes('xplor')) { m = { ic: 'fa-network-wired', bg: 'from-blue-700 to-sky-500 shadow-blue-500/25' }; provFile = 'XL.png'; }
      else if (p.includes('axis') || p.includes('aigo')) { m = { ic: 'fa-wifi', bg: 'from-purple-600 to-fuchsia-600 shadow-purple-500/25' }; provFile = 'Axis.png'; }
      else if (p === 'tri' || p.includes('three')) { m = { ic: 'fa-tower-broadcast', bg: 'from-slate-800 to-orange-600 shadow-orange-500/25' }; provFile = 'Tri.png'; }
      else if (p.includes('smartfren')) { m = { ic: 'fa-mobile-screen-button', bg: 'from-rose-600 to-pink-600 shadow-rose-500/25' }; provFile = 'Smartfren.png'; }
      else if (p.includes('by.u') || p.includes('byu')) { m = { ic: 'fa-circle-nodes', bg: 'from-sky-500 to-cyan-500 shadow-sky-500/25' }; provFile = 'By.U.png'; }
      else if (p.includes('dana')) { m = { ic: 'fa-wallet', bg: 'from-sky-500 to-blue-600 shadow-sky-500/25' }; provFile = 'dana.png'; }
      else if (p.includes('gopay') || p.includes('gojek')) { m = { ic: 'fa-wallet', bg: 'from-emerald-500 to-teal-600 shadow-emerald-500/25' }; provFile = 'gopay.png'; }
      else if (p.includes('ovo')) { m = { ic: 'fa-wallet', bg: 'from-purple-600 to-indigo-700 shadow-purple-500/25' }; provFile = 'ovo.png'; }
      else if (p.includes('shopee')) { m = { ic: 'fa-bag-shopping', bg: 'from-orange-500 to-red-500 shadow-orange-500/25' }; provFile = 'shopeepay.png'; }
      else if (p.includes('linkaja') || p.includes('link')) { m = { ic: 'fa-link', bg: 'from-red-600 to-rose-600 shadow-red-500/25' }; provFile = 'linkaja.png'; }
      else if (p.includes('grab')) { m = { ic: 'fa-car-side', bg: 'from-green-500 to-emerald-600 shadow-green-500/25' }; provFile = 'grab.png'; }
      else if (p.includes('isaku') || p.includes('saku')) { m = { ic: 'fa-coins', bg: 'from-blue-600 to-cyan-500 shadow-blue-500/25' }; provFile = 'isaku.png'; }
      else if (p.includes('maxim')) { m = { ic: 'fa-taxi', bg: 'from-amber-400 to-yellow-500 shadow-amber-500/25' }; provFile = 'maxim.png'; }
      else if (p.includes('astrapay')) { m = { ic: 'fa-credit-card', bg: 'from-blue-700 to-indigo-600 shadow-blue-500/25' }; provFile = 'astrapay.png'; }
      else if (p.includes('kaspro')) { m = { ic: 'fa-wallet', bg: 'from-indigo-600 to-blue-700 shadow-indigo-500/25' }; provFile = 'kaspro.png'; }
      else if (p.includes('mobile legend')) m = { ic: 'fa-shield-halved', bg: 'from-indigo-600 to-blue-600 shadow-indigo-500/25' };
      else if (p.includes('free fire')) m = { ic: 'fa-fire', bg: 'from-orange-500 to-red-600 shadow-orange-500/25' };
      else if (p.includes('pubg') || p.includes('call of duty')) m = { ic: 'fa-crosshairs', bg: 'from-amber-500 to-yellow-600 shadow-amber-500/25' };
      else if (p.includes('genshin') || p.includes('honkai')) m = { ic: 'fa-wand-magic-sparkles', bg: 'from-violet-600 to-indigo-600 shadow-violet-500/25' };
      else if (p.includes('roblox')) m = { ic: 'fa-cube', bg: 'from-slate-700 to-slate-900 shadow-slate-500/25' };
      else if (p.includes('honor of king')) m = { ic: 'fa-crown', bg: 'from-amber-500 to-orange-600 shadow-amber-500/25' };
      else if (p.includes('steam') || p.includes('playstation')) m = { ic: 'fa-headset', bg: 'from-blue-700 to-slate-800 shadow-blue-500/25' };
      if ((c === 'PULSA' || c === 'PAKET DATA' || c === 'E-WALLET' || c === 'NOMINAL BEBAS') && provFile) {
        const whCls = sizeCls.split(' ').filter(x => /^[wh]-/.test(x)).join(' ') || 'w-11 h-11';
        const fbCls = `${sizeCls} bg-gradient-to-br ${m.bg} text-white grid place-items-center shadow-md ring-1 ring-inset ring-white/25 relative overflow-hidden shrink-0`;
        return `<div class="${whCls} flex items-center justify-center shrink-0" data-fb-cls="${esc(fbCls)}" data-fb-ic="${esc(m.ic)}"><img src="${esc(ROOT_PREFIX + 'icons/' + provFile)}" alt="${esc(provName)}" class="w-full h-full object-contain" loading="lazy" onerror="const el=this.parentElement;el.className=el.dataset.fbCls;el.innerHTML='<i class=\\'fa-solid '+el.dataset.fbIc+' relative z-10\\'></i>'"></div>`;
      }
      return `<div class="${sizeCls} bg-gradient-to-br ${m.bg} text-white grid place-items-center shadow-md ring-1 ring-inset ring-white/25 relative overflow-hidden shrink-0"><span class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-white/15 pointer-events-none"></span><i class="fa-solid ${m.ic} relative z-10"></i></div>`;
    }
    
    function openAkrabMenu() {
      const al = getAllowedApis();
      if (al.includes('api1') && CAT.some(i => i.server === 'api1')) return openCategory('AKRAB XLA V1');
      if (al.includes('api2') && CAT.some(i => i.server === 'api2')) return openCategory('AKRAB XDA V2');
      const firstCat = CAT[0] ? CAT[0].kategori : 'PULSA';
      openCategory(firstCat);
    }
    
    function buildLiveStockGridHtml() {
      const calcSlot = n => { const v = Number(n) || 0; return v === 999 ? 1 : v; };
      const m1 = isApiMaint('api1');
      const m2 = isApiMaint('api2');
      const xlaItems = CAT.filter(i => i.server === 'api1' && i.kode.startsWith('XLA') && !i.kode.startsWith('XLAP'));
      const xdaItems = CAT.filter(i => i.server === 'api2' && (i.kode.startsWith('XDA') || /^XDA\b/i.test(String(i.produk || ''))));
      const xlaSlots = m1 ? 0 : xlaItems.filter(i => i.status === 'normal').reduce((s, i) => s + calcSlot(i.stock), 0);
      const xdaSlots = m2 ? 0 : xdaItems.filter(i => i.status === 'normal').reduce((s, i) => s + calcSlot(i.stock), 0);
      const sortStockDesc = (a, b) => (b.status === 'normal' ? (Number(b.stock) || 0) : -1) - (a.status === 'normal' ? (Number(a.stock) || 0) : -1);
      const xlaStockItems = xlaItems.filter(i => i.kode.startsWith('XLA')).sort(sortStockDesc).slice(0, 10);
      const xdaStockItems = xdaItems.slice().sort(sortStockDesc).slice(0, 10);
      const renderMiniStockRows = (arr, emptyTxt, isMaint) => arr.length ? arr.map(item => {
        const slot = isMaint ? 0 : (Number(item.stock) || 0);
        const isAvail = !isMaint && slot > 0 && item.status === 'normal';
        const isLow = isAvail && slot <= 5;
        const nm = item.nama.replace(/Akrab\s*Fresh\s*/i, '').trim() || item.kode;
        const badgeCls = !isAvail
          ? 'bg-rose-50 dark:bg-rose-900/30 text-rose-500 border-rose-100'
          : isLow ? 'bg-amber-50 dark:bg-amber-900/30 text-amber-600 border-amber-100' : 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 border-blue-100';
        return `<button onclick="openCategory('${esc(item.kategori).replace(/'/g, "\\'")}')" class="w-full flex justify-between items-center gap-1.5 px-2 py-1.5 bg-gray-50/85 dark:bg-gray-800/70 rounded-xl border border-gray-100 dark:border-gray-700/60 active:scale-[0.98] transition text-left ${isMaint ? 'opacity-70' : ''}">
          <div class="flex items-center gap-1.5 overflow-hidden min-w-0">
            <span class="w-1.5 h-1.5 shrink-0 rounded-full ${isAvail ? (isLow ? 'bg-amber-500' : 'bg-emerald-500') : 'bg-rose-500'}"></span>
            <p class="text-[9.5px] font-bold text-gray-700 dark:text-gray-200 truncate leading-tight">${esc(nm)}</p>
          </div>
          <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded-md border shrink-0 ${badgeCls}">${isAvail ? slot : '0'}</span>
        </button>`;
      }).join('') : `<div class="text-center text-[9.5px] text-gray-400 py-3 px-1">${emptyTxt}</div>`;
      const m1Banner = m1 ? '<div class="mb-1.5 px-2 py-1.5 rounded-xl bg-amber-50 dark:bg-amber-950/50 border border-amber-300 dark:border-amber-700 text-[9px] font-black text-amber-800 dark:text-amber-300 flex items-center gap-1.5"><i class="fas fa-screwdriver-wrench text-amber-500 shrink-0"></i><span>MAINTENANCE · STOK 0</span></div>' : '';
      const m2Banner = m2 ? '<div class="mb-1.5 px-2 py-1.5 rounded-xl bg-amber-50 dark:bg-amber-950/50 border border-amber-300 dark:border-amber-700 text-[9px] font-black text-amber-800 dark:text-amber-300 flex items-center gap-1.5"><i class="fas fa-screwdriver-wrench text-amber-500 shrink-0"></i><span>MAINTENANCE · STOK 0</span></div>' : '';
      return `<div class="bg-white dark:bg-gray-900 rounded-2xl border ${m1 ? 'border-amber-300 dark:border-amber-700' : 'border-gray-100 dark:border-gray-800'} p-2 shadow-xs flex flex-col">
        <div class="flex items-center justify-between px-1 pb-1.5 mb-1.5 border-b border-gray-100 dark:border-gray-800 gap-1">
          <span class="text-[9.5px] font-extrabold text-blue-600 dark:text-blue-400 uppercase tracking-wider flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full ${m1 ? 'bg-amber-500 animate-pulse' : 'bg-blue-600'}"></span>XLA V1</span>
          ${m1 ? '<span class="text-[8px] font-black px-1.5 py-0.5 rounded-md bg-rose-600 text-white">MAINTENANCE</span>' : `<span class="text-[9px] font-bold text-gray-400">${xlaSlots} slot</span>`}
        </div>
        ${m1Banner}<div class="space-y-1">${renderMiniStockRows(xlaStockItems, m1 ? 'API 1 Maintenance' : 'Stok XLA kosong', m1)}</div>
      </div>
      <div class="bg-white dark:bg-gray-900 rounded-2xl border ${m2 ? 'border-amber-300 dark:border-amber-700' : 'border-gray-100 dark:border-gray-800'} p-2 shadow-xs flex flex-col">
        <div class="flex items-center justify-between px-1 pb-1.5 mb-1.5 border-b border-gray-100 dark:border-gray-800 gap-1">
          <span class="text-[9.5px] font-extrabold text-purple-600 dark:text-purple-400 uppercase tracking-wider flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full ${m2 ? 'bg-amber-500 animate-pulse' : 'bg-purple-600'}"></span>XDA V2</span>
          ${m2 ? '<span class="text-[8px] font-black px-1.5 py-0.5 rounded-md bg-rose-600 text-white">MAINTENANCE</span>' : `<span class="text-[9px] font-bold text-gray-400">${xdaSlots} slot</span>`}
        </div>
        ${m2Banner}<div class="space-y-1">${renderMiniStockRows(xdaStockItems, m2 ? 'API 2 Maintenance' : 'Stok V2 kosong', m2)}</div>
      </div>`;
    }
    function drawHomeLiveStock() {
      const calcSlot = n => { const v = Number(n) || 0; return v === 999 ? 1 : v; };
      const m1 = isApiMaint('api1');
      const m2 = isApiMaint('api2');
      const grid = $('#homeLiveStockGrid');
      if (grid) grid.innerHTML = buildLiveStockGridHtml();
      const xlaSlots = m1 ? 0 : CAT.filter(i => i.server === 'api1' && i.kode.startsWith('XLA') && !i.kode.startsWith('XLAP') && i.status === 'normal').reduce((s, i) => s + calcSlot(i.stock), 0);
      const xdaSlots = m2 ? 0 : CAT.filter(i => i.server === 'api2' && (i.kode.startsWith('XDA') || /^XDA\b/i.test(String(i.produk || ''))) && i.status === 'normal').reduce((s, i) => s + calcSlot(i.stock), 0);
      const xlaEl = $('#homeXlaCardSlot');
      if (xlaEl) {
        xlaEl.className = `mt-0.5 text-[10px] font-semibold ${m1 ? 'text-rose-600 dark:text-rose-400 font-extrabold' : (xlaSlots > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-blue-600/80')}`;
        xlaEl.innerHTML = m1 ? '<i class="fas fa-screwdriver-wrench mr-1"></i>MAINTENANCE (0 slot)' : (xlaSlots + ' slot tersedia');
      }
      const xdaEl = $('#homeXdaCardSlot');
      if (xdaEl) {
        xdaEl.className = `mt-0.5 text-[10px] font-semibold ${m2 ? 'text-rose-600 dark:text-rose-400 font-extrabold' : (xdaSlots > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-purple-600/80')}`;
        xdaEl.innerHTML = m2 ? '<i class="fas fa-screwdriver-wrench mr-1"></i>MAINTENANCE (0 slot)' : (xdaSlots + ' slot tersedia');
      }
    }
    function renderHome() {
      if (!ME) return;
      const al = getAllowedApis();
      const ppobOn = isPpobEnabled();
      if (!ppobOn) window._homeSvcMode = 'akrab';
      const isPpob = ppobOn && window._homeSvcMode === 'ppob';
      const totalSaldo = getTotalSaldoAktif();
      const isVer = isUserVerified();
      const calcSlot = n => { const v = Number(n) || 0; return v === 999 ? 1 : v; };
      const xlaItems = CAT.filter(i => i.server === 'api1' && i.kode.startsWith('XLA') && !i.kode.startsWith('XLAP'));
      const xdaItems = CAT.filter(i => i.server === 'api2' && (i.kode.startsWith('XDA') || /^XDA\b/i.test(String(i.produk || ''))));
      const xlaSlots = xlaItems.filter(i => i.status === 'normal').reduce((s, i) => s + calcSlot(i.stock), 0);
      const xdaSlots = xdaItems.filter(i => i.status === 'normal').reduce((s, i) => s + calcSlot(i.stock), 0);
    
      let recentNums = [];
      try {
        const seen = new Set();
        HIST.forEach(h => {
          const tgt = String(h.target || '').replace(/\D/g, '');
          if (tgt.length >= 9 && tgt.length <= 14 && !seen.has(tgt)) {
            seen.add(tgt);
            recentNums.push(tgt);
          }
        });
        recentNums = recentNums.slice(0, 6);
      } catch (e) {}
    
      // Hitung kategori PPOB (api4)
      const api4Cats = {};
      CAT.filter(i => i.server === 'api4').forEach(i => { api4Cats[i.kategori] = (api4Cats[i.kategori] || 0) + 1; });
      const ppobMenus = [
        { key: 'PULSA', label: 'Pulsa', file: 'Pulsa.png', icon: 'fa-mobile-screen-button', bg: 'from-orange-500 to-amber-500 shadow-orange-500/25' },
        { key: 'PAKET DATA', label: 'Paket Data', file: 'Paket_Data.png', icon: 'fa-wifi', bg: 'from-blue-600 to-sky-500 shadow-blue-500/25' },
        { key: 'TOKEN PLN', label: 'Token PLN', file: 'Token_PLN.png', icon: 'fa-bolt', bg: 'from-amber-400 to-orange-500 shadow-amber-500/25' },
        { key: 'PLN BULANAN', label: 'PLN Bulanan', file: 'PLN_Bulanan.png', icon: 'fa-file-invoice-dollar', bg: 'from-teal-500 to-emerald-600 shadow-teal-500/25', action: 'showCekPlnBulanan()' },
        { key: 'E-WALLET', label: 'E-Wallet', file: 'E_Wallet.png', icon: 'fa-wallet', bg: 'from-emerald-500 to-green-600 shadow-emerald-500/25' },
    
        { key: 'DIGITAL GAME', label: 'Game', file: 'Game.png', icon: 'fa-gamepad', bg: 'from-violet-600 to-purple-600 shadow-purple-500/25' },
        { key: 'PDAM', label: 'Air PDAM', file: 'Air_PDAM.png', icon: 'fa-faucet-drip', bg: 'from-cyan-500 to-blue-600 shadow-cyan-500/25' },
        { key: 'BPJS', label: 'BPJS', file: 'BPJS.png', icon: 'fa-heart-pulse', bg: 'from-green-500 to-emerald-600 shadow-green-500/25' },
        { key: 'INTERNET & TV', label: 'Internet/TV', file: 'Internet_TV.png', icon: 'fa-tv', bg: 'from-rose-500 to-pink-600 shadow-rose-500/25' },
        { key: 'FINANCE', label: 'Cicilan', file: 'Cicilan.png', icon: 'fa-landmark', bg: 'from-amber-600 to-yellow-600 shadow-amber-600/25' },
        { key: 'CETAK VOUCHER', label: 'Voucher', file: 'Voucher.png', icon: 'fa-ticket', bg: 'from-indigo-500 to-blue-600 shadow-indigo-500/25' },
        { key: 'SMS TELEPON', label: 'SMS/Telpon', file: 'SMS_Telpon.png', icon: 'fa-phone-volume', bg: 'from-sky-500 to-indigo-500 shadow-sky-500/25' },
        { key: 'PBB', label: 'Pajak PBB', file: 'Pajak_PBB.png', icon: 'fa-building-columns', bg: 'from-slate-600 to-slate-800 shadow-slate-500/25' },
        { key: 'PAJAK KENDARAAN', label: 'SAMSAT', file: 'SAMSAT.png', icon: 'fa-car', bg: 'from-orange-600 to-red-600 shadow-red-500/25' },
        { key: 'HP PASCABAYAR', label: 'HP Pasca', file: 'HP_Pasca.png', icon: 'fa-sim-card', bg: 'from-indigo-600 to-violet-600 shadow-indigo-500/25' },
        { key: 'TAGIHAN', label: 'Lainnya', file: 'Lainnya.png', icon: 'fa-receipt', bg: 'from-slate-500 to-gray-700 shadow-slate-500/25' }
      ];
    
      // Kategori khusus API 1 (termasuk produk buatan)
      const api1CustomCats = [...new Set(CAT.filter(i => i.server === 'api1').map(i => i.kategori))];
    
      const akrabCards = `
        <div class="space-y-3 pt-0.5">
          <div class="grid grid-cols-2 gap-2.5">
            ${al.includes('api1') ? `<button class="p-3.5 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50/70 dark:from-blue-950/60 dark:to-indigo-950/40 border border-blue-200/70 dark:border-blue-800/60 text-left active:scale-[0.98] transition-all group shadow-xs" onclick="openCategory('AKRAB XLA V1')">
              <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-md shadow-blue-600/25"><i class="fa-solid fa-bolt text-base"></i></div>
                <span class="text-[9px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-blue-100/90 dark:bg-blue-900/60 text-blue-700 dark:text-blue-300">API 1</span>
              </div>
              <p class="font-extrabold text-xs text-gray-800 dark:text-white mt-2.5 leading-tight">Akrab XLA &amp; Fresh</p>
              <p id="homeXlaCardSlot" class="mt-0.5 text-[10px] font-semibold ${isApiMaint('api1') ? 'text-rose-600 dark:text-rose-400 font-extrabold' : (xlaSlots > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-blue-600/80')}">${isApiMaint('api1') ? '<i class="fas fa-screwdriver-wrench mr-1"></i>MAINTENANCE (0 slot)' : (xlaSlots + ' slot tersedia')}</p>
    
    
            </button>` : ''}
            ${al.includes('api2') ? `<button class="p-3.5 rounded-2xl bg-gradient-to-br from-purple-50 to-fuchsia-50/60 dark:from-purple-950/60 dark:to-fuchsia-950/35 border border-purple-200/70 dark:border-purple-800/60 text-left active:scale-[0.98] transition-all group shadow-xs" onclick="openCategory('AKRAB XDA V2')">
              <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center shadow-md shadow-purple-600/25"><i class="fa-solid fa-rocket text-base"></i></div>
                <span class="text-[9px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-purple-100/90 dark:bg-purple-900/60 text-purple-700 dark:text-purple-300">API 2 · XDA</span>
              </div>
              <p class="font-extrabold text-xs text-gray-800 dark:text-white mt-2.5 leading-tight">Akrab XDA V2</p>
              <p id="homeXdaCardSlot" class="mt-0.5 text-[10px] font-semibold ${isApiMaint('api2') ? 'text-rose-600 dark:text-rose-400 font-extrabold' : (xdaSlots > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-purple-600/80')}">${isApiMaint('api2') ? '<i class="fas fa-screwdriver-wrench mr-1"></i>MAINTENANCE (0 slot)' : (xdaSlots + ' slot tersedia')}</p>
    
    
            </button>` : ''}
          </div>
          ${al.includes('api2') ? `<button type="button" onclick="openPromoFmxScreen()" class="w-full p-3 rounded-2xl bg-gradient-to-r from-rose-600 via-red-500 to-amber-500 text-white flex items-center justify-between gap-2.5 text-left shadow-md active:scale-[0.98] transition">
            <div class="flex items-center gap-2.5 min-w-0">
              <div class="w-9 h-9 rounded-xl bg-white/15 border border-white/30 grid place-items-center text-yellow-200 shrink-0"><i class="fas fa-fire text-base"></i></div>
              <div class="min-w-0">
                <div class="flex items-center gap-1.5"><b class="text-xs truncate">Cek &amp; Bayar Promo API 2 (FMX)</b><span class="text-[8px] font-black px-1.5 py-0.5 rounded bg-yellow-300 text-amber-900 shrink-0">XAPROMO</span></div>
                <p class="text-[9.5px] text-rose-100 truncate mt-0.5">Cek paket promo FlexMax khusus nomor XL · Masa aktif 10 menit</p>
              </div>
            </div>
            <span class="w-7 h-7 rounded-full bg-white text-rose-600 grid place-items-center text-[10px] shrink-0"><i class="fas fa-arrow-right"></i></span>
          </button>` : ''}
          ${api1CustomCats.length > 1 ? `<div class="flex gap-1.5 overflow-x-auto no-scrollbar pb-0.5">${api1CustomCats.map(c => `<button onclick="openCategory('${esc(c).replace(/'/g, "\\'")}')" class="chip !text-[10px] !py-1 !px-2.5">${esc(c)}</button>`).join('')}</div>` : ''}
          <div class="grid grid-cols-4 gap-1.5 pt-0.5">
            <button class="text-center group cursor-pointer active:scale-95 transition py-1.5 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800/50" onclick="showCekKuota()">
              <div class="bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-100 dark:border-emerald-800/50 w-10 h-10 rounded-2xl mx-auto flex items-center justify-center mb-1.5 shadow-xs"><i class="fa-solid fa-signal text-base text-emerald-600 dark:text-emerald-400"></i></div>
              <span class="text-[9.5px] font-bold text-gray-700 dark:text-gray-300 block leading-tight">Cek Kuota</span>
            </button>
            ${al.includes('api2') ? `<button class="text-center group cursor-pointer active:scale-95 transition py-1.5 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800/50" onclick="openPromoFmxModal()">
              <div class="bg-rose-50 dark:bg-rose-900/30 border border-rose-100 dark:border-rose-800/50 w-10 h-10 rounded-2xl mx-auto flex items-center justify-center mb-1.5 shadow-xs"><i class="fa-solid fa-fire text-base text-rose-600 dark:text-rose-400"></i></div>
              <span class="text-[9.5px] font-bold text-gray-700 dark:text-gray-300 block leading-tight">Promo FMX</span>
            </button>` : ''}
            <button class="text-center group cursor-pointer active:scale-95 transition py-1.5 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800/50" onclick="go('kasir')">
              <div class="bg-amber-50 dark:bg-amber-900/30 border border-amber-100 dark:border-amber-800/50 w-10 h-10 rounded-2xl mx-auto flex items-center justify-center mb-1.5 shadow-xs"><i class="fa-solid fa-cash-register text-base text-amber-600 dark:text-amber-400"></i></div>
              <span class="text-[9.5px] font-bold text-gray-700 dark:text-gray-300 block leading-tight">Kasir</span>
            </button>
            <button class="text-center group cursor-pointer active:scale-95 transition py-1.5 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800/50" onclick="go('history')">
              <div class="bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-100 dark:border-indigo-800/50 w-10 h-10 rounded-2xl mx-auto flex items-center justify-center mb-1.5 shadow-xs"><i class="fa-solid fa-list-check text-base text-indigo-600 dark:text-indigo-400"></i></div>
              <span class="text-[9.5px] font-bold text-gray-700 dark:text-gray-300 block leading-tight">Riwayat</span>
            </button>
          </div>
        </div>`;
    
      const allPpobCards = `${isApiMaint('api4') ? '<div class="mb-3 p-2.5 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-300 dark:border-amber-700 text-[11px] font-extrabold text-amber-800 dark:text-amber-300 flex items-center gap-2"><i class="fas fa-screwdriver-wrench text-amber-500"></i><span>LAYANAN PPOB (API 4) SEDANG MAINTENANCE · STOK 0</span></div>' : ''}<button type="button" onclick="openBebasNominalModal()" class="w-full mb-4 p-3 rounded-2xl bg-gradient-to-r from-blue-900 via-blue-700 to-emerald-600 text-white flex items-center justify-between gap-2.5 text-left shadow-md active:scale-[0.98] transition">
    
        <div class="flex items-center gap-2.5 min-w-0">
          <div class="w-9 h-9 rounded-xl bg-white/15 border border-white/30 grid place-items-center text-cyan-300 shrink-0"><i class="fas fa-paper-plane text-sm"></i></div>
          <div class="min-w-0">
            <div class="flex items-center gap-1.5"><b class="text-xs truncate">Transfer Bebas Nominal E-Wallet</b><span class="text-[8px] font-black px-1.5 py-0.5 rounded bg-yellow-300 text-amber-900 shrink-0">INSTAN</span></div>
            <p class="text-[9.5px] text-blue-100 truncate mt-0.5">DANA, GoPay, Grab, ShopeePay, OVO · Cek Nama Otomatis</p>
          </div>
        </div>
        <span class="w-7 h-7 rounded-full bg-white text-blue-700 grid place-items-center text-[10px] shrink-0"><i class="fas fa-arrow-right"></i></span>
      </button>
      <div class="grid grid-cols-4 gap-y-4 gap-x-2 text-center pt-0.5">${ppobMenus.map(m => {
        const act = m.action ? m.action : `openCategory('${esc(m.key)}')`;
        const iconSrc = ROOT_PREFIX + 'icons/' + m.file;
        return `<button class="flex flex-col items-center gap-1.5 active:scale-90 transition group" onclick="${act}">
          <div class="w-12 h-12 flex items-center justify-center transition-transform duration-200 group-hover:-translate-y-0.5 group-hover:scale-105">
            <img src="${esc(iconSrc)}" alt="${esc(m.label)}" class="w-12 h-12 object-contain" loading="lazy" onerror="this.outerHTML='<div class=\'w-12 h-12 rounded-[16px] bg-gradient-to-br ${m.bg} text-white grid place-items-center shadow-md\'><i class=\'fa-solid ${m.icon} text-[18px]\'></i></div>'">
          </div>
          <div class="text-[10px] font-bold leading-tight text-gray-700 dark:text-gray-200 px-0.5 line-clamp-2 tracking-tight">${esc(m.label)}</div>
        </button>`;
      }).join('')}</div>`;
    
    
      const sortStockDesc = (a, b) => (b.status === 'normal' ? (Number(b.stock) || 0) : -1) - (a.status === 'normal' ? (Number(a.stock) || 0) : -1);
      const xlaStockItems = xlaItems.filter(i => i.kode.startsWith('XLA')).sort(sortStockDesc).slice(0, 10);
      const xdaStockItems = xdaItems.slice().sort(sortStockDesc).slice(0, 10);
      const renderMiniStockRows = (arr, emptyTxt) => arr.length ? arr.map(item => {
        const slot = Number(item.stock) || 0;
        const isAvail = slot > 0 && item.status === 'normal';
        const isLow = isAvail && slot <= 5;
        const nm = item.nama.replace(/Akrab\s*Fresh\s*/i, '').trim() || item.kode;
        const badgeCls = !isAvail
          ? 'bg-rose-50 dark:bg-rose-900/30 text-rose-500 border-rose-100'
          : isLow ? 'bg-amber-50 dark:bg-amber-900/30 text-amber-600 border-amber-100' : 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 border-blue-100';
        return `<button onclick="openCategory('${esc(item.kategori).replace(/'/g, "\\'")}')" class="w-full flex justify-between items-center gap-1.5 px-2 py-1.5 bg-gray-50/85 dark:bg-gray-800/70 rounded-xl border border-gray-100 dark:border-gray-700/60 active:scale-[0.98] transition text-left">
          <div class="flex items-center gap-1.5 overflow-hidden min-w-0">
            <span class="w-1.5 h-1.5 shrink-0 rounded-full ${isAvail ? (isLow ? 'bg-amber-500' : 'bg-emerald-500') : 'bg-rose-500'}"></span>
            <p class="text-[9.5px] font-bold text-gray-700 dark:text-gray-200 truncate leading-tight">${esc(nm)}</p>
          </div>
          <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded-md border shrink-0 ${badgeCls}">${isAvail ? slot : '0'}</span>
        </button>`;
      }).join('') : `<div class="text-center text-[9.5px] text-gray-400 py-3 px-1">${emptyTxt}</div>`;
    
      const walletPills = [
        al.includes('api1') ? `<div class="flex-1 min-w-[90px] bg-blue-50/70 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-800/50 rounded-xl px-2.5 py-1.5"><span class="text-[8.5px] font-bold text-blue-600 dark:text-blue-300 uppercase block">API 1 Akrab</span><b id="walletPill_api1" class="text-[11px] font-extrabold text-gray-800 dark:text-white">${rp(ME.saldo_akrab !== undefined ? ME.saldo_akrab : ME.saldo)}</b></div>` : '',
        al.includes('api2') ? `<div class="flex-1 min-w-[90px] bg-purple-50/70 dark:bg-purple-950/40 border border-purple-100 dark:border-purple-800/50 rounded-xl px-2.5 py-1.5"><span class="text-[8.5px] font-bold text-purple-600 dark:text-purple-300 uppercase block">API 2 V2</span><b id="walletPill_api2" class="text-[11px] font-extrabold text-gray-800 dark:text-white">${rp(ME.saldo_api2 || 0)}</b></div>` : '',
        al.includes('api4') ? `<div class="flex-1 min-w-[90px] bg-emerald-50/70 dark:bg-emerald-950/40 border border-emerald-100 dark:border-emerald-800/50 rounded-xl px-2.5 py-1.5"><span class="text-[8.5px] font-bold text-emerald-600 dark:text-emerald-300 uppercase block">API 4 PPOB</span><b id="walletPill_api4" class="text-[11px] font-extrabold text-gray-800 dark:text-white">${rp(ME.saldo_ppob || 0)}</b></div>` : ''
      ].filter(Boolean).join('');
    
    
      $('#v-home').innerHTML = `
        <div class="${($('#banner') && $('#banner').innerHTML.trim()) ? 'mt-2' : '-mt-20'} relative z-20">
          <div class="bg-white/95 dark:bg-gray-900/95 backdrop-blur-xl rounded-[28px] p-5 shadow-[0_18px_40px_-15px_rgba(30,64,175,0.22)] dark:shadow-[0_18px_35px_-15px_rgba(0,0,0,0.6)] border border-gray-100 dark:border-gray-800 relative overflow-hidden">
            <div class="absolute -top-12 -right-12 w-32 h-32 bg-blue-500/5 dark:bg-blue-400/10 rounded-full pointer-events-none"></div>
            <div class="flex justify-between items-start gap-2 relative z-10">
              <div class="min-w-0">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest flex items-center gap-1.5">
                  <i class="fa-solid fa-wallet text-blue-600 dark:text-blue-400 text-[10px]"></i>
                  <span>Total Saldo Aktif</span>
                </p>
                <h2 class="text-[1.85rem] font-black text-gray-900 dark:text-white leading-tight tracking-tight mt-0.5" id="saldoTxt">${rp(totalSaldo)}</h2>
              </div>
              <button onclick="loadMe(true).then(()=>toast('Saldo diperbarui','ok')).catch(()=>{})" class="h-9 px-3 rounded-xl bg-blue-50 dark:bg-gray-800 border border-blue-100 dark:border-gray-700 text-blue-600 dark:text-blue-400 inline-flex items-center gap-1.5 text-[10px] font-bold active:scale-95 transition shrink-0"><i class="fas fa-sync-alt text-[10px]"></i><span>Segarkan</span></button>
    
            </div>
            ${!isVer ? `<div class="mt-3 p-3 rounded-2xl bg-amber-50 dark:bg-amber-900/25 border border-amber-200 dark:border-amber-800 flex items-center justify-between gap-2"><div class="text-[10.5px] font-bold text-amber-800 dark:text-amber-300"><i class="fas fa-lock mr-1"></i>Akun belum diaktivasi</div><button onclick="openAktivasiAkunModal()" class="px-3 py-1.5 rounded-xl bg-amber-500 text-white text-[10px] font-extrabold shadow-xs active:scale-95">Aktivasi Sekarang</button></div>` : ''}
            ${walletPills ? `<div class="flex gap-2 mt-3 relative z-10">${walletPills}</div>` : ''}
            <div class="my-4 border-t border-gray-100 dark:border-gray-800"></div>
            <div class="grid grid-cols-4 gap-2 relative z-10">
              <button class="text-center group cursor-pointer" onclick="go('topup')">
                <div class="w-11 h-11 mx-auto bg-gradient-brand text-white rounded-2xl flex items-center justify-center shadow-md shadow-blue-600/25 mb-1.5 transform group-hover:scale-105 active:scale-95 transition"><i class="fa-solid fa-plus text-lg"></i></div>
                <span class="text-[10.5px] font-bold text-gray-700 dark:text-gray-200">Top Up</span>
              </button>
              <button class="text-center group cursor-pointer" onclick="showCekKuota()">
                <div class="w-11 h-11 mx-auto bg-gray-50 dark:bg-gray-800 text-blue-600 dark:text-blue-400 border border-gray-100 dark:border-gray-700 rounded-2xl flex items-center justify-center shadow-xs mb-1.5 transform group-hover:scale-105 active:scale-95 transition"><i class="fa-solid fa-wifi text-base"></i></div>
                <span class="text-[10.5px] font-bold text-gray-700 dark:text-gray-200">Cek Kuota</span>
              </button>
              <button class="text-center group cursor-pointer" onclick="openPromoFmxModal()">
                <div class="w-11 h-11 mx-auto bg-gray-50 dark:bg-gray-800 text-rose-500 border border-gray-100 dark:border-gray-700 rounded-2xl flex items-center justify-center shadow-xs mb-1.5 transform group-hover:scale-105 active:scale-95 transition"><i class="fa-solid fa-fire text-base"></i></div>
                <span class="text-[10.5px] font-bold text-gray-700 dark:text-gray-200">Promo FMX</span>
              </button>
              <button class="text-center group cursor-pointer" onclick="openBebasNominalModal()">
                <div class="w-11 h-11 mx-auto bg-gray-50 dark:bg-gray-800 text-emerald-600 dark:text-emerald-400 border border-gray-100 dark:border-gray-700 rounded-2xl flex items-center justify-center shadow-xs mb-1.5 transform group-hover:scale-105 active:scale-95 transition"><i class="fa-solid fa-paper-plane text-base"></i></div>
                <span class="text-[10.5px] font-bold text-gray-700 dark:text-gray-200">E-Wallet</span>
              </button>
            </div>
          </div>
        </div>
        ${RUNNING_TEXT ? `<div class="bg-blue-950 dark:bg-gray-900 border border-blue-900/60 dark:border-blue-900/70 text-white text-xs py-2 px-3 rounded-2xl mt-4 flex items-center gap-2.5 shadow-sm overflow-hidden"><span class="w-6 h-6 rounded-lg bg-amber-400/15 text-amber-400 flex items-center justify-center shrink-0"><i class="fas fa-bullhorn text-[11px] animate-pulse"></i></span><div class="flex-1 overflow-hidden whitespace-nowrap mask-edges"><div class="marquee font-medium tracking-wide">${esc(RUNNING_TEXT)}</div></div></div>` : ''}
        ${recentNums.length ? `<div class="mt-4"><div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5 px-1">Nomor Terakhir</div><div class="flex gap-2 overflow-x-auto no-scrollbar pb-1">${recentNums.map(n => `<button class="chip !py-1 !px-3 !text-[10px] shadow-xs" data-num="${esc(n)}" onclick="prefill(this.dataset.num)"><i class="fas fa-phone-alt text-[8px] text-blue-500 mr-1"></i>${esc(n)}</button>`).join('')}</div></div>` : ''}
        <div class="mt-5" id="homeServicesWrap">
          <div class="flex items-center justify-between mb-2.5 px-1 gap-2">
            <div class="flex items-center gap-2">
              <span class="w-1 h-4 rounded-full bg-blue-600"></span>
              <h3 id="homeSvcTitle" class="font-extrabold text-gray-800 dark:text-white text-sm tracking-tight">${isPpob ? 'Semua Layanan PPOB' : 'Menu Layanan Akrab'}</h3>
            </div>
            ${ppobOn ? `<div class="relative inline-flex items-center bg-gray-200/80 dark:bg-gray-800 p-1 rounded-full border border-gray-200 dark:border-gray-700 select-none">
              <span id="homeSvcPill" class="absolute top-1 bottom-1 left-1 w-16 rounded-full bg-blue-600 shadow-sm pointer-events-none" style="transform:${isPpob ? 'translateX(100%)' : 'translateX(0%)'}"></span>
              <button id="btnSvcAkrab" type="button" onclick="setHomeSvcMode('akrab')" class="relative z-10 w-16 py-1 rounded-full text-[10px] font-extrabold transition-colors duration-200 ${!isPpob ? 'text-white' : 'text-gray-500 dark:text-gray-400'}">Akrab</button>
              <button id="btnSvcPpob" type="button" onclick="setHomeSvcMode('ppob')" class="relative z-10 w-16 py-1 rounded-full text-[10px] font-extrabold transition-colors duration-200 ${isPpob ? 'text-white' : 'text-gray-500 dark:text-gray-400'}">PPOB</button>
            </div>` : ''}
          </div>
          <div class="bg-white dark:bg-gray-900 rounded-[24px] p-4 shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
            ${ppobOn ? `<div id="homeSvcViewport" class="overflow-hidden w-full">
              <div id="homeSvcTrack" class="flex items-start will-change-transform" style="width:200%;transform:${isPpob ? 'translateX(-50%)' : 'translateX(0%)'}">
                <div class="w-1/2 shrink-0 pr-1">${akrabCards}</div>
                <div class="w-1/2 shrink-0 pl-1">${allPpobCards}</div>
              </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-dashed border-gray-100 dark:border-gray-800 flex justify-between items-center gap-2">
              <div class="flex items-center gap-1.5">
                <button type="button" onclick="setHomeSvcMode('akrab')" aria-label="Slide Akrab" id="svcDotAkrab" class="h-1.5 rounded-full transition-all duration-300 ${!isPpob ? 'w-5 bg-blue-600' : 'w-1.5 bg-gray-300 dark:bg-gray-700'}"></button>
                <button type="button" onclick="setHomeSvcMode('ppob')" aria-label="Slide PPOB" id="svcDotPpob" class="h-1.5 rounded-full transition-all duration-300 ${isPpob ? 'w-5 bg-blue-600' : 'w-1.5 bg-gray-300 dark:bg-gray-700'}"></button>
                <span id="homeSvcFootTxt" class="text-[10px] text-gray-400 ml-1">${isPpob ? 'Geser kanan untuk kembali ke XL Akrab' : 'Geser kiri untuk layanan PPOB lengkap'}</span>
              </div>
              <button id="homeSvcFootBtn" type="button" onclick="setHomeSvcMode('${isPpob ? 'akrab' : 'ppob'}')" class="text-[10px] font-bold text-blue-600 dark:text-blue-400 hover:underline shrink-0">${isPpob ? '← Menu Akrab' : 'Buka PPOB →'}</button>
            </div>` : akrabCards}
    
          </div>
        </div>
        <div class="mt-5">
          <div class="flex justify-between items-center mb-2.5 px-1">
            <div class="flex items-center gap-2">
              <span class="w-1 h-4 rounded-full bg-emerald-500"></span>
              <h3 class="font-extrabold text-gray-800 dark:text-white text-sm tracking-tight">Live Stok Akrab</h3>
            </div>
            <button id="btnRefreshHomeStock" onclick="refreshHomeStock()" class="flex items-center gap-1.5 bg-blue-50 dark:bg-blue-900/30 border border-blue-100 dark:border-blue-800/60 px-3 py-1.5 rounded-xl active:scale-95 transition text-[10px] text-blue-700 dark:text-blue-400 font-bold"><i class="fas fa-sync-alt text-[10px]"></i><span>Refresh Stok</span></button>
          </div>
          <div id="homeLiveStockGrid" class="grid grid-cols-2 gap-2.5">${buildLiveStockGridHtml()}</div>
        </div>
    
        <div class="mt-5 bg-white dark:bg-gray-900 rounded-[24px] shadow-sm border border-gray-100 dark:border-gray-800 p-5">
          <div class="flex justify-between items-center mb-3.5">
            <div class="flex items-center gap-2">
              <span class="w-1 h-4 rounded-full bg-indigo-500"></span>
              <h3 class="font-extrabold text-gray-800 dark:text-white text-sm tracking-tight">Transaksi Terakhir</h3>
            </div>
            <button onclick="go('history')" class="text-[11px] text-blue-600 dark:text-blue-400 font-bold cursor-pointer hover:underline inline-flex items-center gap-1">Lihat Semua <i class="fas fa-chevron-right text-[9px]"></i></button>
          </div>
          <div id="homeMiniHistory" class="space-y-3"></div>
        </div>`;
    
      const sw = $('#homeServicesWrap');
      const track = $('#homeSvcTrack');
      if (sw && track && ppobOn) {
        let sx = 0, sy = 0, dx = 0, dragging = false, lockedScroll = false;
        sw.addEventListener('touchstart', e => {
          if (!e.touches || !e.touches[0]) return;
          sx = e.touches[0].clientX;
          sy = e.touches[0].clientY;
          dx = 0;
          dragging = false;
          lockedScroll = false;
        }, { passive: true });
        sw.addEventListener('touchmove', e => {
          if (lockedScroll || !e.touches || !e.touches[0]) return;
          const curX = e.touches[0].clientX;
          const curY = e.touches[0].clientY;
          dx = curX - sx;
          const dy = curY - sy;
          if (!dragging) {
            if (Math.abs(dy) > Math.abs(dx) && Math.abs(dy) > 8) { lockedScroll = true; return; }
            if (Math.abs(dx) > 10 && Math.abs(dx) > Math.abs(dy)) {
              dragging = true;
              track.style.transition = 'none';
              const pill = $('#homeSvcPill');
              if (pill) pill.style.transition = 'none';
            }
          }
          if (dragging) {
            const vpW = ($('#homeSvcViewport') && $('#homeSvcViewport').offsetWidth) || 340;
            const isPp = window._homeSvcMode === 'ppob';
            let effectiveDx = dx;
            if ((!isPp && dx > 0) || (isPp && dx < 0)) effectiveDx = dx * 0.25;
            const basePct = isPp ? -50 : 0;
            const deltaPct = (effectiveDx / vpW) * 50;
            track.style.transform = `translateX(${basePct + deltaPct}%)`;
          }
        }, { passive: true });
        const finishSwipe = () => {
          if (!dragging) return;
          dragging = false;
          const isPp = window._homeSvcMode === 'ppob';
          if (!isPp && dx < -45) setHomeSvcMode('ppob', true);
          else if (isPp && dx > 45) setHomeSvcMode('akrab', true);
          else syncHomeSvcSliderUI(true);
        };
        sw.addEventListener('touchend', finishSwipe, { passive: true });
        sw.addEventListener('touchcancel', finishSwipe, { passive: true });
      }
      drawHomeMiniHistory();
    }
    
    function drawHomeMiniHistory() {
      const el = $('#homeMiniHistory');
      if (!el) return;
      const items = HIST.slice(0, 5);
      if (!items.length) {
        el.innerHTML = '<div class="text-center text-gray-400 text-xs py-6 bg-gray-50 dark:bg-gray-800/50 rounded-2xl border border-dashed border-gray-200 dark:border-gray-700">Belum ada riwayat transaksi</div>';
        return;
      }
      el.innerHTML = items.map((t, idx) => {
        const isTop = isHistTopup(t);
    
        const st = String(t.status || 'PENDING').toUpperCase();
        const sc = st === 'BERHASIL'
          ? 'text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/30 border-emerald-100'
          : (st === 'GAGAL' ? 'text-rose-600 bg-rose-50 dark:bg-rose-900/30 border-rose-100' : 'text-amber-600 bg-amber-50 dark:bg-amber-900/30 border-amber-100');
        return `<div onclick="openTrxDetail('${esc(t.refid_h2h)}')" class="cursor-pointer active:scale-[0.98] transition-all flex justify-between items-center gap-2 border-b border-gray-100 dark:border-gray-800 pb-3 last:border-0 last:pb-0">
          <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 border ${isTop ? 'bg-emerald-50 dark:bg-emerald-900/30 border-emerald-100 text-emerald-600' : 'bg-blue-50 dark:bg-blue-900/30 border-blue-100 text-blue-600'}"><i class="fas ${isTop ? 'fa-arrow-down' : 'fa-arrow-up'} text-xs"></i></div>
            <div class="min-w-0">
              <p class="font-bold text-xs text-gray-800 dark:text-white truncate">${esc(t.produk_nama || t.kode_produk || 'Transaksi')}</p>
              <div class="flex items-center gap-1.5 mt-1">
                <p class="text-[10px] text-gray-400 font-medium">${esc(String(t.created_at || '').slice(11, 16) || '-')}</p>
                <span class="text-[8.5px] font-bold px-1.5 py-0.5 rounded-md border ${sc}">${esc(st)}</span>
              </div>
            </div>
          </div>
          <p class="text-xs font-extrabold shrink-0 ml-2 ${isTop ? 'text-emerald-600' : 'text-gray-800 dark:text-white'}">${isTop ? '+' : '-'}${rp(t.harga || 0)}</p>
        </div>`;
      }).join('');
    }
    function prefill(n) { PRE = n; toast('Nomor ' + n + ' dipilih. Silakan pilih layanan.', 'info'); }
    
    // ========================================================================
    // 6. SCREEN PRODUK (#screenProd) + AUTO DETECT OP + AUTO CEK PLN/EWALLET
    // ========================================================================
    const OPS = {telkomsel:['0811','0812','0813','0821','0822','0823','0851','0852','0853'], indosat:['0814','0815','0816','0855','0856','0857','0858'], xl:['0817','0818','0819','0859','0877','0878','0879'], axis:['0831','0832','0833','0838'], three:['0895','0896','0897','0898','0899'], smartfren:['0881','0882','0883','0884','0885','0886','0887','0888','0889']};
    const OPN = {telkomsel:'Telkomsel', indosat:'Indosat', xl:'XL', axis:'Axis', three:'Tri', smartfren:'Smartfren'};
    const OPC = {telkomsel:'bg-red-600', indosat:'bg-yellow-500', xl:'bg-blue-600', axis:'bg-purple-600', three:'bg-fuchsia-600', smartfren:'bg-rose-500'};
    const normPhone = v => { let d = String(v).replace(/\D/g, ''); if (d.startsWith('62')) d = '0' + d.slice(2); else if (d[0] === '8') d = '0' + d; return d; };
    function detectOp(v) {
      const d = normPhone(v);
      if (d.length < 4) return null;
      if (/^0851(54|55|56|57)/.test(d)) return 'By.U';
      const p = d.slice(0, 4);
      for (const k in OPS) if (OPS[k].includes(p)) return OPN[k];
      return null;
    }
    
    function openCategory(cat) {
      let items = (cat === 'AKRAB XLA V1')
        ? CAT.filter(i => i.server === 'api1')
        : (cat === 'AKRAB XDA V2' ? CAT.filter(i => i.server === 'api2') : CAT.filter(i => i.kategori === cat));
    
      const groups = [...new Set(items.map(i => i.produk).filter(Boolean))].sort();
      let defGroup = groups.length <= 5 ? (groups[0] || '') : '';
      if (cat === 'AKRAB XLA V1') {
        defGroup = groups.find(g => g === 'Akrab Fresh (XLA)') || groups.find(g => /\bXLA\b/i.test(g)) || groups[0] || '';
      } else if (cat === 'AKRAB XDA V2') {
        defGroup = groups.find(g => g === 'XDA - Akrab Anggota') || groups.find(g => /^XDA\b/i.test(g)) || groups[0] || '';
      }
      if (cat === 'E-WALLET' && groups.includes('DANA')) defGroup = 'DANA';
      PS = {
        cat,
        items,
        phone: /PULSA|SMS|KUOTA|DATA|AKRAB|E-WALLET|HP PASCABAYAR/i.test(cat),
        group: defGroup,
        subFilter: 'all',
        gopayType: 'customer',
        grabType: 'penumpang',
        dest: PRE || (ME && ME.nomorwa && /AKRAB/i.test(cat) ? ME.nomorwa : ''),
        checkName: '',
        checkDaya: '',
        checkLimit: '',
        checkValid: false
      };
      PRE = '';
      $('#screenProd').classList.remove('hidden');
      document.body.style.overflow = 'hidden';
      renderProd();
    }
    function closeProd(force = false) {
      if (!force && PS && PS.group && PS.cat !== 'AKRAB XLA V1' && PS.cat !== 'AKRAB XDA V2' && [...new Set(PS.items.map(i => i.produk).filter(Boolean))].length > 5) {
        PS.group = '';
        PS.subFilter = 'all';
        renderProd();
        return;
      }
      if (window._fmxTimer) { clearInterval(window._fmxTimer); window._fmxTimer = null; }
      $('#screenProd').classList.add('hidden');
      document.body.style.overflow = '';
      PS = null;
    }
    function setProdSubFilter(val) {
      if (!PS) return;
      PS.subFilter = val || 'all';
      renderProd();
    }
    function setEmoneySubType(kind, val) {
      if (!PS) return;
      if (kind === 'gopay') PS.gopayType = val;
      if (kind === 'grab') PS.grabType = val;
      renderProd();
      if (PS.dest && PS.dest.length >= 9) {
        const c = getEmoneyCekCodeFromGroup(PS.group);
        if (c) runAutoCheckName(c, PS.dest);
      }
    }
    let _prodCheckTimer = null;
    function getEmoneyCekCodeFromGroup(grp) {
      const g = String(grp || '').toUpperCase();
      if (g.includes('DANA')) return 'CEKD';
      if (g.includes('GOPAY') || g.includes('GOJEK')) return (PS && PS.gopayType === 'driver') ? 'CEKGJD' : 'CEKGJK';
      if (g.includes('GRAB')) return (PS && PS.grabType === 'driver') ? 'CEKGRD' : 'CEKGRB';
      if (g.includes('LINKAJA') || g.includes('LINK')) return 'CEKLINK';
      if (g.includes('OVO')) return 'CEKOVO';
      if (g.includes('SHOPEE')) return 'CEKSHP';
      if (g.includes('ISAKU') || g.includes('SAKU')) return 'CEKISAKU';
      return null;
    }
    function buildProdSubfilterHtml() {
      if (!PS || !PS.group) return '';
      const scoped = PS.items.filter(i => i.produk === PS.group);
      if (PS.cat === 'PAKET DATA' && scoped.length > 4) {
        const counts = { all: scoped.length };
        scoped.forEach(it => { const k = detectDataSubfilter(it); counts[k] = (counts[k] || 0) + 1; });
        const keys = Object.keys(counts).filter(k => k !== 'all' && counts[k] > 0).sort((a, b) => counts[b] - counts[a]);
        if (keys.length <= 1) return '';
        return `<div class="mt-3"><div class="text-[9.5px] font-bold text-gray-400 uppercase mb-1.5">Varian Paket (${esc(PS.group)})</div><div class="flex gap-1.5 overflow-x-auto no-scrollbar pb-1"><button onclick="setProdSubFilter('all')" class="chip !py-1 !px-2.5 !text-[10px] ${PS.subFilter === 'all' ? 'on' : ''}">Semua (${counts.all})</button>${keys.map(k => `<button onclick="setProdSubFilter('${k}')" class="chip !py-1 !px-2.5 !text-[10px] ${PS.subFilter === k ? 'on' : ''}">${esc(DATA_SUB_LABELS[k] || k)} (${counts[k]})</button>`).join('')}</div></div>`;
      }
      if (PS.cat === 'DIGITAL GAME' && scoped.length > 4) {
        const defs = [['all','Semua'],['pass','Pass/Member'],['small','<100 DM'],['medium','Sedang'],['large','Sultan']];
        const counts = { all: scoped.length, pass: 0, small: 0, medium: 0, large: 0 };
        scoped.forEach(it => { const k = detectGameSubfilter(it); counts[k] = (counts[k] || 0) + 1; });
        return `<div class="mt-3"><div class="text-[9.5px] font-bold text-gray-400 uppercase mb-1.5">Filter Denom Game</div><div class="flex gap-1.5 overflow-x-auto no-scrollbar pb-1">${defs.filter(([k]) => k === 'all' || counts[k] > 0).map(([k, lb]) => `<button onclick="setProdSubFilter('${k}')" class="chip !py-1 !px-2.5 !text-[10px] ${PS.subFilter === k ? 'on' : ''}">${lb} (${counts[k]})</button>`).join('')}</div></div>`;
      }
      return '';
    }
    function renderProd() {
      if (!PS) return;
      const groups = [...new Set(PS.items.map(i => i.produk).filter(Boolean))].sort();
      if (groups.length > 5 && !PS.group) {
        $('#screenProd').innerHTML = `
        <div class="bg-gradient-brand text-white pt-8 pb-24 px-5 rounded-b-[40px] shadow-lg relative overflow-hidden">
          <div class="relative z-10 flex items-center gap-3">
            <button onclick="closeProd(true)" class="w-10 h-10 rounded-full bg-white/20 backdrop-blur flex items-center justify-center text-white"><i class="fa-solid fa-arrow-left"></i></button>
            <div><h2 class="font-bold text-lg text-white leading-tight">${esc(PS.cat)}</h2><p class="text-xs text-blue-100 opacity-90">Pilih Provider / Wilayah</p></div>
          </div>
        </div>
        <div class="px-5 -mt-16 pb-20 relative z-20">
          <div class="bg-white dark:bg-gray-900 rounded-[2rem] p-4 shadow-xl border border-gray-100 dark:border-gray-800 mb-3">
            <input id="grpSearch" class="inp !py-2.5 !px-3.5 text-sm" placeholder="🔍 Cari provider / wilayah..." oninput="document.querySelectorAll('#grpList .grp-btn').forEach(b=>{b.style.display=b.dataset.g.includes(this.value.toLowerCase())?'flex':'none';})">
          </div>
          <div class="grid grid-cols-2 gap-3" id="grpList">
            ${groups.map(g => {
              const cnt = PS.items.filter(i => i.produk === g).length;
              return `<button data-g="${esc(g.toLowerCase())}" data-gn="${esc(g)}" onclick="PS.group=this.dataset.gn;PS.subFilter='all';renderProd();" class="grp-btn bg-white dark:bg-gray-900 rounded-3xl p-4 flex flex-col items-center justify-center text-center shadow-sm border border-gray-100 dark:border-gray-800 active:scale-95 transition">
                <div class="mb-2">${providerIconHtml(PS.cat, g, 'w-11 h-11 rounded-2xl text-[18px]')}</div>
    
                <div class="font-bold text-xs text-gray-800 dark:text-gray-100 truncate w-full">${esc(g)}</div>
                <div class="text-[10px] text-gray-400 mt-0.5">${cnt} produk</div>
              </button>`;
            }).join('')}
          </div>
        </div>`;
        return;
      }
      const tabColors = [
        {bg:'bg-blue-50 dark:bg-blue-900/20',bd:'border-blue-200 dark:border-blue-800',tx:'text-blue-600 dark:text-blue-400'},
        {bg:'bg-purple-50 dark:bg-purple-900/20',bd:'border-purple-200 dark:border-purple-800',tx:'text-purple-600 dark:text-purple-400'},
        {bg:'bg-emerald-50 dark:bg-emerald-900/20',bd:'border-emerald-200 dark:border-emerald-800',tx:'text-emerald-600 dark:text-emerald-400'},
        {bg:'bg-orange-50 dark:bg-orange-900/20',bd:'border-orange-200 dark:border-orange-800',tx:'text-orange-600 dark:text-orange-400'}
      ];
      const currentTitle = PS.group || PS.cat;
      const isPln = (PS.cat === 'TOKEN PLN');
      const isEmoney = (PS.cat === 'E-WALLET');
      const gUp = String(PS.group || '').toUpperCase();
      const emToggleHtml = isEmoney && (gUp.includes('GOPAY') || gUp.includes('GOJEK'))
        ? `<div class="flex gap-1.5 mt-2 items-center"><span class="text-[10px] font-bold text-gray-500">Tipe GoPay:</span><button type="button" onclick="setEmoneySubType('gopay','customer')" class="chip !py-0.5 !px-2.5 !text-[10px] ${PS.gopayType === 'customer' ? 'on' : ''}">Customer</button><button type="button" onclick="setEmoneySubType('gopay','driver')" class="chip !py-0.5 !px-2.5 !text-[10px] ${PS.gopayType === 'driver' ? 'on' : ''}">Driver</button></div>`
        : (isEmoney && gUp.includes('GRAB')
          ? `<div class="flex gap-1.5 mt-2 items-center"><span class="text-[10px] font-bold text-gray-500">Tipe Grab:</span><button type="button" onclick="setEmoneySubType('grab','penumpang')" class="chip !py-0.5 !px-2.5 !text-[10px] ${PS.grabType === 'penumpang' ? 'on' : ''}">Penumpang</button><button type="button" onclick="setEmoneySubType('grab','driver')" class="chip !py-0.5 !px-2.5 !text-[10px] ${PS.grabType === 'driver' ? 'on' : ''}">Driver</button></div>`
          : '');
      const fmxBanner = '';
    
    
      $('#screenProd').innerHTML = `
      <div class="bg-gradient-brand text-white pt-8 pb-24 px-5 rounded-b-[40px] shadow-lg relative overflow-hidden">
        <div class="relative z-10 flex items-center gap-3">
          <button onclick="closeProd(true)" class="w-10 h-10 rounded-full bg-white/20 backdrop-blur flex items-center justify-center text-white"><i class="fa-solid fa-arrow-left"></i></button>
          <div class="min-w-0">
            <h2 class="font-bold text-lg text-white leading-tight truncate">${esc(currentTitle)}</h2>
            <p class="text-xs text-blue-100 opacity-90">Transaksi Cepat &amp; Aman</p>
          </div>
        </div>
      </div>
      <div class="px-5 -mt-16 pb-24 relative z-20">
        <div class="bg-white dark:bg-gray-900 p-5 rounded-[2rem] shadow-xl border border-gray-100 dark:border-gray-800">
          ${fmxBanner}
          ${groups.length > 1 ? `<div class="mb-4"><div class="flex items-center justify-between mb-2"><label class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Pilih Provider</label>${(groups.length > 5 && PS.cat !== 'AKRAB XLA V1' && PS.cat !== 'AKRAB XDA V2' && PS.cat !== 'E-WALLET') ? `<button onclick="PS.group='';PS.subFilter='all';renderProd()" class="text-[10px] font-bold text-blue-600">Semua (${groups.length})</button>` : ''}</div>${PS.cat === 'E-WALLET' ? `<div class="grid grid-cols-5 gap-2 pt-0.5">${groups.map(g => { const on = PS.group === g; return `<button type="button" data-gn="${esc(g)}" onclick="PS.group=this.dataset.gn;PS.subFilter='all';PS.checkName='';PS.checkValid=false;renderProd();" class="p-1.5 rounded-2xl flex flex-col items-center justify-center gap-1 text-center transition active:scale-95 ${on ? 'bg-blue-50/90 dark:bg-blue-900/30 ring-2 ring-blue-600' : 'hover:bg-gray-50 dark:hover:bg-gray-800/60'}">${providerIconHtml(PS.cat, g, 'w-11 h-11 rounded-2xl text-[17px]')}<span class="text-[10px] font-bold leading-tight truncate w-full ${on ? 'text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-200'}">${esc(g)}</span></button>`; }).join('')}</div>` : `<div class="${(PS.cat === 'AKRAB XLA V1' || PS.cat === 'AKRAB XDA V2') ? 'flex flex-wrap gap-1.5 items-center' : 'flex gap-2 overflow-x-auto no-scrollbar pb-1 items-center'}">${groups.map((g, idx) => { const on = PS.group === g; const tc = tabColors[idx % tabColors.length]; const isWrap = (PS.cat === 'AKRAB XLA V1' || PS.cat === 'AKRAB XDA V2'); const showTabIco = (PS.cat === 'PULSA' || PS.cat === 'PAKET DATA'); return `<button data-gn="${esc(g)}" onclick="PS.group=this.dataset.gn;PS.subFilter='all';PS.checkName='';PS.checkValid=false;renderProd();" class="${isWrap ? 'px-2.5 py-1.5' : 'flex-shrink-0 px-3 py-1.5 whitespace-nowrap'} inline-flex items-center gap-1.5 rounded-xl text-[10px] font-bold border transition ${on ? 'bg-gradient-brand text-white border-transparent shadow-md' : tc.bg + ' ' + tc.bd + ' ' + tc.tx}">${showTabIco ? providerIconHtml(PS.cat, g, 'w-5 h-5 rounded-md text-[10px]') : ''}<span>${esc(g)}</span></button>`; }).join('')}</div>`}</div>` : ''}
    
    
          <div>
            <label class="text-[10px] font-bold text-gray-500 uppercase tracking-wider block mb-1.5">${isPln ? 'ID Pelanggan / No. Meter PLN (Cek Nama Otomatis)' : (PS.phone ? 'Nomor HP Tujuan' : 'Nomor / ID Pelanggan')}</label>
            <div class="flex items-center gap-2">
              <div class="input-group flex-1">
                <input id="destIn" class="w-full h-12 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800 dark:text-white text-base font-bold pr-4" inputmode="numeric" placeholder="${isPln ? '11-12 digit No. Meter' : (PS.phone ? '08xxxxxxxxxx' : 'Masukkan ID / nomor')}" value="${esc(PS.dest)}" oninput="onDestInput(this.value)">
                <i class="fas ${isPln ? 'fa-bolt' : (PS.phone ? 'fa-mobile-alt' : 'fa-hashtag')} ig-icon"></i>
              </div>
              <span id="opB" class="shrink-0"></span>
            </div>
            ${emToggleHtml}
            <div id="prodCheckStatus" class="mt-2"></div>
            ${buildProdSubfilterHtml()}
            <div class="mt-2.5"><input id="prodSearchIn" class="inp !py-2 !text-xs" placeholder="🔍 Cari nama / kode produk..." oninput="drawProdList()"></div>
          </div>
          <div class="mt-4">
            <label class="text-[10px] font-bold text-gray-500 uppercase tracking-wider block mb-2.5">Pilih Paket / Produk</label>
            <div id="prodList" class="grid grid-cols-2 gap-3"></div>
          </div>
        </div>
      </div>`;
      if (PS.dest) onDestInput(PS.dest, true);
      else drawProdList();
    }
    async function getHostingNameCache(cekCode, targetNo) {
      try {
        const res = await fetch(ROOT_PREFIX + 'api/name_cache.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'get', cek_code: cekCode, target: targetNo })
        });
        const j = await res.json();
        if (j && j.status && j.data && j.data.nama) return j.data;
      } catch (e) {}
      return null;
    }
    async function saveHostingNameCache(cekCode, targetNo, parsed) {
      if (!parsed || !parsed.nama) return;
      try {
        await fetch(ROOT_PREFIX + 'api/name_cache.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            action: 'save',
            cek_code: cekCode,
            target: targetNo,
            nama: parsed.nama,
            daya: parsed.daya || '',
            limit: parsed.limit || ''
          })
        });
      } catch (e) {}
    }
    function renderProdCheckBanner() {
      const box = $('#prodCheckStatus');
      if (!box || !PS) return;
      if (PS.checkValid && PS.checkName) {
        const subInfo = PS.checkDaya ? (`Tarif/Daya: <b>${esc(PS.checkDaya)}</b>`) : (PS.checkLimit ? (`Limit: <b>Rp ${parseInt(PS.checkLimit, 10).toLocaleString('id-ID')}</b>`) : '');
        const isPln = (PS.cat === 'TOKEN PLN');
        const recheckCode = isPln ? 'CEKPLN' : getEmoneyCekCodeFromGroup(PS.group);
        const recheckBtn = recheckCode ? `<button type="button" onclick="runAutoCheckName('${esc(recheckCode)}','${esc(PS.dest)}',true)" class="px-2 py-0.5 rounded-lg bg-white/80 dark:bg-gray-800 border border-emerald-300 dark:border-emerald-700 text-[9.5px] font-bold text-emerald-700 dark:text-emerald-300 active:scale-95"><i class="fas fa-rotate mr-0.5"></i>Cek Ulang</button>` : '';
        box.innerHTML = `<div class="p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 flex items-center justify-between gap-2"><div class="min-w-0"><div class="text-xs font-extrabold text-emerald-800 dark:text-emerald-200 truncate"><i class="fas fa-circle-check text-emerald-600 mr-1"></i>${esc(PS.checkName)}</div>${subInfo ? `<div class="text-[10px] text-emerald-700 dark:text-emerald-300 mt-0.5">${subInfo}</div>` : ''}${PS.checkFromCache ? `<div class="text-[9px] text-emerald-600/80 mt-0.5"><i class="fas fa-database mr-1"></i>Tersimpan di server</div>` : ''}</div><div class="flex flex-col items-end gap-1 shrink-0"><span class="badge b-ok">VALID</span>${recheckBtn}</div></div>`;
      } else if (PS.checkName) {
        box.innerHTML = `<div class="p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-800 font-semibold"><i class="fas fa-info-circle mr-1"></i>${esc(PS.checkName)}</div>`;
      } else {
        box.innerHTML = '';
      }
    }
    function onDestInput(val, isInit = false) {
      if (!PS) return;
      PS.dest = String(val || '').replace(/\D/g, '');
      const inp = $('#destIn');
      if (inp && inp.value !== PS.dest) inp.value = PS.dest;
    
      const op = (PS.phone && PS.cat !== 'E-WALLET') ? detectOp(PS.dest) : null;
      const opB = $('#opB');
      if (opB) {
        if (op) {
          const k = op.toLowerCase().replace('.', '');
          const cls = OPC[k] || 'bg-blue-600';
          opB.innerHTML = `<span class="${cls} text-white text-xs font-bold px-2.5 py-1.5 rounded-xl">${esc(op)}</span>`;
        } else opB.innerHTML = '';
      }
    
      if (!isInit && op && ['PULSA', 'PAKET DATA', 'SMS TELEPON', 'CETAK VOUCHER'].includes(PS.cat)) {
        const groups = [...new Set(PS.items.map(i => i.produk))];
        const hit = groups.find(g => g.toLowerCase() === op.toLowerCase());
        if (hit && PS.group !== hit) {
          PS.group = hit;
          PS.subFilter = 'all';
          renderProd();
          return;
        }
      }
    
      if (_prodCheckTimer) clearTimeout(_prodCheckTimer);
      const isPln = (PS.cat === 'TOKEN PLN');
      const eCode = (PS.cat === 'E-WALLET') ? getEmoneyCekCodeFromGroup(PS.group) : null;
      const box = $('#prodCheckStatus');
      if ((isPln && PS.dest.length >= 10) || (eCode && PS.dest.length >= 9)) {
        if (!isInit) {
          PS.checkName = '';
          PS.checkDaya = '';
          PS.checkLimit = '';
          PS.checkValid = false;
          if (box) box.innerHTML = '<div class="text-[11px] font-bold text-blue-600"><i class="fas fa-spinner fa-spin mr-1"></i>Mengecek nama pemilik otomatis...</div>';
          _prodCheckTimer = setTimeout(() => runAutoCheckName(isPln ? 'CEKPLN' : eCode, PS.dest), 1100);
        } else {
          renderProdCheckBanner();
        }
      } else {
        PS.checkName = '';
        PS.checkValid = false;
        if (box) box.innerHTML = '';
      }
      drawProdList();
    }
    async function runAutoCheckName(cekCode, targetNo, forceRefresh = false) {
      if (!ME || !isUserVerified() || !PS) return;
      const box = $('#prodCheckStatus');
      const isPln = (cekCode === 'CEKPLN');
      if (!forceRefresh) {
        const cached = await getHostingNameCache(cekCode, targetNo);
        if (!PS || PS.dest !== targetNo) return;
        if (cached && cached.nama) {
          PS.checkName = cached.nama;
          PS.checkDaya = cached.daya || '';
          PS.checkLimit = cached.limit || '';
          PS.checkValid = true;
          PS.checkFromCache = true;
          renderProdCheckBanner();
          return;
        }
      }
      PS.checkFromCache = false;
      if (box) box.innerHTML = '<div class="text-[11px] font-bold text-blue-600"><i class="fas fa-spinner fa-spin mr-1"></i>Mengecek nama pemilik ke pusat...</div>';
      const refId = 'CEK_' + cekCode + '_' + Date.now();
      const applyParsed = rawSn => {
        const p = isPln ? parsePlnSn(rawSn, targetNo) : parseEmoneySn(rawSn, targetNo);
        if (p && p.nama) {
          PS.checkName = p.nama;
          PS.checkDaya = p.daya || '';
          PS.checkLimit = p.limit || '';
          PS.checkValid = true;
          PS.checkFromCache = false;
          renderProdCheckBanner();
          saveHostingNameCache(cekCode, targetNo, p);
          return true;
        }
        return false;
      };
      try {
        const res = await fetch(ROOT_PREFIX + 'api/paymentsys.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-API-KEY': ME.api_key },
          body: JSON.stringify({ action: 'order', api: 'api4', kode_produk: cekCode, target: targetNo, refid: refId, api_key: ME.api_key })
        });
        const j = await res.json();
        let rawSn = (j && j.data && j.data.sn) || (j && j.sn) || (j && j.message) || '';
        if (applyParsed(rawSn)) return;
        for (let i = 0; i < 6; i++) {
          await new Promise(r => setTimeout(r, 1200));
          if (!PS || PS.dest !== targetNo) return;
          const sRes = await fetch(ROOT_PREFIX + 'api/paymentsys.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-API-KEY': ME.api_key },
            body: JSON.stringify({ action: 'status', api: 'api4', refid: refId, api_key: ME.api_key })
          });
          const sj = await sRes.json();
          const cand = (sj && sj.data && sj.data.sn) || (sj && sj.sn) || (sj && sj.message) || '';
          if (applyParsed(cand)) return;
        }
        if (rawSn && rawSn !== '-' && !/akan diproses|sedang diproses|menunggu/i.test(rawSn)) {
          PS.checkName = rawSn;
          PS.checkValid = !/gagal|salah|tidak ditemukan/i.test(rawSn);
          renderProdCheckBanner();
        } else if (box) {
          box.innerHTML = '<div class="text-[10.5px] text-amber-600 font-semibold"><i class="fas fa-hourglass-half mr-1"></i>Pengecekan sedang antre di pusat. Anda tetap bisa klik Beli.</div>';
        }
      } catch (e) { if (box) box.innerHTML = ''; }
    }
    function showProductDetailModal(uid) {
      const it = CAT.find(i => i.uid === uid);
      if (!it) return;
      const off = it.status !== 'normal' || (Number(it.stock) || 0) <= 0;
      const isXlaPo = (it.server === 'api1' && it.kode.startsWith('XLA') && !it.kode.startsWith('XLAP'));
      const prefHtml = (it.prefix && it.prefix.length) ? `<div class="mt-2 text-[10px] text-gray-500"><b>Prefix:</b> ${it.prefix.map(p => `<span class="inline-block px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 font-mono mr-1">${esc(p)}</span>`).join('')}</div>` : '';
      modal(`<h3 class="font-black text-base text-gray-900 dark:text-white">${esc(it.nama)}</h3>
        <div class="flex flex-wrap gap-1.5 mt-2">
          <span class="badge b-in font-mono">${esc(it.kode)}</span>
          <span class="badge ${off ? 'b-no' : 'b-ok'}">${off ? 'KOSONG / GANGGUAN' : 'READY (' + esc(it.stock) + ')'}</span>
          <span class="badge b-wa">${esc(it.server.toUpperCase())}</span>
        </div>
        <div class="text-2xl font-black text-blue-600 mt-3">${rp(it.harga)}</div>
        ${prefHtml}
        <div class="mt-3 p-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-700 whitespace-pre-wrap max-h-44 overflow-y-auto leading-relaxed">${esc(it.deskripsi || it.nama)}</div>
        <div class="flex gap-2 mt-4">
          <button class="btn btn-g flex-1 text-xs" onclick="closeTop()">Tutup</button>
          ${isXlaPo ? `<button class="btn btn-o flex-1 text-xs" onclick="closeTop();buyProduct('${esc(it.uid)}',true)">Pre-Order</button>` : ''}
          ${!off ? `<button class="btn btn-p flex-1 text-xs" onclick="closeTop();buyProduct('${esc(it.uid)}',false)">Beli Sekarang</button>` : ''}
        </div>`);
    }
    function drawProdList() {
      const pl = $('#prodList');
      const isAkrabTicket = !!(PS && (PS.cat === 'AKRAB XLA V1' || PS.cat === 'AKRAB XDA V2'));
      if (pl) pl.className = isAkrabTicket ? 'flex flex-col gap-3' : 'grid grid-cols-2 gap-3';
    
      if (!pl || !PS) return;
      const q = ($('#prodSearchIn') ? $('#prodSearchIn').value : '').toLowerCase().trim();
      let list = PS.items.filter(i => (!PS.group || i.produk === PS.group));
      if (PS.subFilter && PS.subFilter !== 'all') {
        if (PS.cat === 'PAKET DATA') list = list.filter(i => detectDataSubfilter(i) === PS.subFilter);
        else if (PS.cat === 'DIGITAL GAME') list = list.filter(i => detectGameSubfilter(i) === PS.subFilter);
      }
      if (q) list = list.filter(i => i.nama.toLowerCase().includes(q) || i.kode.toLowerCase().includes(q));
      list.sort((a, b) => {
        if ((a.status === 'normal') !== (b.status === 'normal')) return a.status === 'normal' ? -1 : 1;
        if (a.server === 'api4' && b.server === 'api4') return a.harga - b.harga;
        return (Number(b.stock) || 0) - (Number(a.stock) || 0) || a.harga - b.harga;
      });
      if (!list.length) {
        pl.innerHTML = '<p class="col-span-2 text-center text-xs text-gray-400 py-8">Tidak ada produk yang cocok.</p>';
        return;
      }
      pl.innerHTML = list.map(i => {
        const srvMaint = isApiMaint(i.server);
        const stNum = srvMaint ? 0 : (Number(i.stock) || 0);
        const off = srvMaint || i.status !== 'normal' || stNum <= 0;
        const isXlaPo = (i.server === 'api1' && i.kode.startsWith('XLA') && !i.kode.startsWith('XLAP'));
        const stockLabel = srvMaint ? 'MAINTENANCE (0)' : (off ? 'Habis / Gangguan' : (i.server === 'api4' ? 'Tersedia' : ('Sisa ' + stNum + ' Slot')));
    
        const stockColor = off ? 'text-red-500 font-bold' : (stNum <= 5 ? 'text-orange-500 font-bold' : 'text-green-600 font-bold');
        const priceHtml = i.tipe === 'inquiry'
          ? '<p class="text-[11px] font-black text-blue-600">Cek Tagihan</p>'
          : i.tipe === 'open'
          ? '<p class="text-[11px] font-black text-blue-600">Bebas Nominal</p>'
          : `<p class="text-xs font-black text-gray-800 dark:text-white">${rp(i.harga)}</p>`;
        const infoBtn = `<span onclick="event.stopPropagation();showProductDetailModal('${esc(i.uid)}')" title="Detail Produk" class="w-5 h-5 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-500 hover:text-blue-600 grid place-items-center text-[9px] shrink-0"><i class="fas fa-info"></i></span>`;
    
        if (isAkrabTicket) {
          const isApi2 = (i.server === 'api2');
          const qMatch = String(i.nama || '').match(/(\d+(?:\.\d+)?\s*(?:GB|MB|TB))/i);
          const mainTitle = qMatch ? qMatch[1].toUpperCase() : i.kode;
          const subTitle = qMatch ? i.kode : (isApi2 ? 'API 2 (Akrab V2)' : 'API 1 (AkrabStable)');
          const dMatch = String(i.nama || '').match(/(\d+)\s*(?:hr|hari|days?|d)\b/i);
          const daysTxt = dMatch ? (dMatch[1] + ' Days') : '28 Days';
          const stPillCls = off ? 'ak-stock-off' : (stNum <= 5 ? 'ak-stock-low' : 'ak-stock-ok');
          const stPillTxt = off ? '<i class="fas fa-ban"></i> HABIS' : (stNum <= 5 ? '<i class="fas fa-fire"></i> SISA ' + stNum : '<i class="fas fa-cubes"></i> STOK ' + stNum);
          const pfxHtml = isApi2 ? (`<div class="flex flex-wrap items-center gap-1 mt-1.5 pt-1.5 border-t border-blue-100/80 dark:border-slate-700"><span class="text-[9px] text-slate-500 dark:text-slate-400 mr-0.5"><i class="fas fa-mobile-screen-button text-blue-600 mr-1"></i>Prefix:</span>${(i.prefix && i.prefix.length) ? i.prefix.map(p => `<span class="ak-pfx">${esc(p)}</span>`).join('') : '<span class="text-[9px] text-slate-500">Semua Nomor</span>'}</div>`) : '';
          return `<div class="ak-ticket ${off ? 'is-off' : ''}" onclick="showProductDetailModal('${esc(i.uid)}')">
            <div class="ak-badge" title="${esc(i.nama)}">${esc(i.nama)}</div>
            <div class="flex items-center justify-between gap-2 mt-1">
              <div class="flex items-center gap-2.5 min-w-0">
                <div class="ak-ico"><i class="fas ${isApi2 ? 'fa-cubes' : 'fa-globe'}"></i></div>
                <div class="min-w-0">
                  <div class="text-[16px] font-black text-slate-900 dark:text-white leading-tight truncate">${esc(mainTitle)}</div>
                  <div class="text-[10px] font-bold text-slate-500 dark:text-slate-400 font-mono truncate">${esc(subTitle)}</div>
                </div>
              </div>
              <div class="text-right shrink-0 flex flex-col items-end gap-1">
                <span class="text-[10px] font-extrabold text-slate-500 dark:text-slate-400">${esc(daysTxt)}</span>
                <span class="ak-stock-pill ${stPillCls}">${stPillTxt}</span>
              </div>
            </div>
            <div class="ak-speedbar mt-2.5">
              <div class="flex items-center justify-between gap-2">
                <span><i class="fas fa-bolt text-blue-600 mr-1"></i>Ultra 5G+ Speed up to 500Mbps</span>
                <span class="text-[9px] font-extrabold text-blue-700 dark:text-blue-300 shrink-0">${isApi2 ? 'FlexMax / V2' : (isXlaPo ? 'Akrab Fresh' : 'XL Akrab')}</span>
              </div>
              ${pfxHtml}
            </div>
            <div class="flex items-center justify-between gap-2 mt-3 pt-2.5 border-t border-slate-100 dark:border-slate-800">
              <div class="text-[16px] font-black text-blue-800 dark:text-blue-400 tracking-tight">IDR ${Number(i.harga || 0).toLocaleString('id-ID')}</div>
              <div class="flex items-center gap-1.5">
                <button type="button" ${off ? 'disabled' : ''} onclick="event.stopPropagation();buyProduct('${esc(i.uid)}',false)" class="ak-btn-beli"><i class="fas fa-bolt"></i> ${off ? 'Habis' : 'Beli'}</button>
                ${isXlaPo ? `<button type="button" onclick="event.stopPropagation();buyProduct('${esc(i.uid)}',true)" class="ak-btn-po"><i class="fas fa-clock"></i> PO</button>` : ''}
                <span class="ak-chev" title="Detail Produk"><i class="fas fa-chevron-right"></i></span>
              </div>
            </div>
          </div>`;
        }
    
        if (isXlaPo) {
          return `<div class="p-3 rounded-3xl border bg-white dark:bg-gray-900 border-gray-100 dark:border-gray-800 shadow-sm flex flex-col justify-between min-h-[132px]">
            <div class="flex items-start justify-between gap-1">
              <div class="min-w-0"><h4 class="text-[11px] font-bold text-gray-800 dark:text-gray-100 leading-snug line-clamp-2">${esc(i.nama)}</h4><p class="text-[9px] text-gray-400 font-mono mt-0.5">${esc(i.kode)}</p></div>
              ${infoBtn}
            </div>
            <div class="mt-2">
              <div class="flex items-center justify-between gap-1 mb-1.5">
                <span class="text-[9px] ${stockColor}">${esc(stockLabel)}</span>
                ${priceHtml}
              </div>
              <div class="grid grid-cols-2 gap-1.5 border-t border-dashed border-gray-100 dark:border-gray-800 pt-2">
                <button ${off ? 'disabled' : ''} onclick="buyProduct('${esc(i.uid)}', false)" class="py-1.5 rounded-xl text-[9.5px] font-extrabold ${off ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-blue-600 text-white'}">${off ? 'HABIS' : 'BELI'}</button>
                <button onclick="buyProduct('${esc(i.uid)}', true)" class="py-1.5 rounded-xl text-[9.5px] font-extrabold bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 border border-amber-200">Pre-Order</button>
              </div>
            </div>
          </div>`;
        }
    
        return `<div onclick="${off ? '' : `buyProduct('${esc(i.uid)}', false)`}" class="p-3 rounded-3xl border text-left transition flex flex-col justify-between min-h-[118px] ${off ? 'bg-gray-100 dark:bg-gray-800 border-gray-200 opacity-55 cursor-not-allowed' : 'bg-white dark:bg-gray-900 border-gray-100 dark:border-gray-800 shadow-sm hover:border-blue-300 active:scale-[0.98] cursor-pointer'}">
          <div class="flex items-start justify-between gap-1.5 w-full">
            <div class="flex items-start gap-2 min-w-0">
              ${providerIconHtml(i.kategori, i.produk, 'w-7 h-7 rounded-xl text-[11px]')}
              <div class="min-w-0"><h4 class="text-[10.5px] font-bold text-gray-800 dark:text-gray-100 leading-snug line-clamp-2">${esc(i.nama)}</h4><p class="text-[8.5px] text-gray-400 font-mono mt-0.5 truncate">${esc(i.kode)}</p></div>
            </div>
            ${infoBtn}
          </div>
          <div class="w-full mt-2">
            <div class="flex items-center gap-1 mb-1.5"><span class="text-[9px] ${stockColor}">${esc(stockLabel)}</span></div>
            <div class="flex justify-between items-end border-t border-dashed border-gray-100 dark:border-gray-800 pt-2 gap-1">
              <div class="min-w-0"><p class="text-[8px] text-gray-400">Harga</p>${priceHtml}</div>
              <span class="text-[8px] font-bold px-2 py-1 rounded-lg border ${off ? 'bg-gray-100 text-gray-400' : 'bg-blue-50 text-blue-600 border-blue-100'}">${off ? 'OFF' : (i.tipe === 'inquiry' ? 'CEK' : 'BELI')}</span>
            </div>
          </div>
        </div>`;
      }).join('');
    }
    
    function buyProduct(uid, isPreorder = false) {
      if (!ME) return;
      if (!isUserVerified()) {
        toast('Akun belum diverifikasi Admin. Silakan aktivasi akun terlebih dahulu.', 'err');
        return openAktivasiAkunModal();
      }
      const it = CAT.find(i => i.uid === uid);
      if (!it) return;
      let dest = (PS && PS.dest ? PS.dest : '').trim();
      if (!dest) return toast('Masukkan nomor / ID tujuan di kolom atas terlebih dahulu!', 'err');
      if (PS && PS.cat === 'TOKEN PLN' && dest.length < 9) return toast('Nomor Meter / ID Pelanggan PLN minimal 9 digit!', 'err');
      if (PS && PS.phone && dest.length < 8) return toast('Nomor HP / E-Wallet tujuan minimal 8 digit!', 'err');
    
    
      if (isApiMaint(it.server)) return toast('Layanan ' + it.server.toUpperCase() + ' sedang dalam pemeliharaan (Maintenance).', 'err');
    
      if (it.tipe === 'inquiry') return startInquiryFlow(it, dest);
      if (it.tipe === 'open') return openBebasNominalModal(it.kode, it.produk || it.nama, dest);
      showPayConfirmModal({ it, dest, price: it.harga, isPreorder });
    }
    
    async function startInquiryFlow(it, dest) {
      const m = modal(`<div class="text-center py-6"><div class="w-12 h-12 border-4 border-blue-200 border-t-blue-600 rounded-full spin mx-auto"></div><p class="mt-3 text-sm text-gray-600 font-semibold">Mengecek tagihan ${esc(it.kode)}...</p></div>`, {dismiss: false});
      try {
        const res = await fetch(ROOT_PREFIX + 'api/paymentsys.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-API-KEY': ME.api_key },
          body: JSON.stringify({ action: 'inquiry', api: it.server, kode_produk: it.kode, target: dest, refid: 'INQ_' + Date.now(), api_key: ME.api_key })
        });
        const j = await res.json();
        m.remove();
        if (j && j.status) {
          const d = j.data || j;
          showPayConfirmModal({
            it,
            dest,
            price: parseInt(d.total_tagihan || 0, 10),
            inquiryData: {
              payment_token: d.payment_token,
              nama: d.nama_pelanggan || '-',
              periode: d.periode || '-',
              lembar: d.lembar || '1 Lembar',
              tagihan_murni: parseInt(d.tagihan_murni || 0, 10),
              admin_fee: parseInt(d.admin_fee || 0, 10),
              kode_bayar: d.kode_bayar || it.kode
            }
          });
        } else {
          toast((j && j.message) || 'Tagihan tidak ditemukan atau sudah lunas', 'err');
        }
      } catch (e) {
        m.remove();
        toast('Gagal mengecek tagihan', 'err');
      }
    }
    
    function showCekPlnBulanan() {
    if (isApiMaint('api4')) return toast('Layanan PPOB (API 4) sedang dalam pemeliharaan (Maintenance).', 'err');
    
      if (!isUserVerified()) return openAktivasiAkunModal();
      const m = modal(`<h3 class="font-bold text-lg">Cek &amp; Bayar PLN Bulanan</h3>
        <p class="text-xs text-gray-500 mt-1">Masukkan ID Pelanggan PLN Pascabayar (CPLA).</p>
        <input id="plnBlnId" class="inp mt-3 font-bold" inputmode="numeric" placeholder="Contoh: 53xxxxxxxxxx">
        <button id="plnBlnBtn" class="btn btn-p w-full mt-4">Cek Tagihan</button>`);
      $('#plnBlnBtn', m).onclick = () => {
        const dest = $('#plnBlnId', m).value.replace(/\D/g, '');
        if (dest.length < 8) return toast('Masukkan ID Pelanggan PLN minimal 8 digit', 'err');
        m.remove();
        startInquiryFlow({ server: 'api4', kode: 'CPLA', nama: 'PLN Pascabayar (CPLA)' }, dest);
      };
    }
    
    async function ensurePaymentConfigsLoaded() {
      if (PAYMENT_METHODS && TOPUP_CFG && TOPUP_CFG.direct_pay) return;
      try {
        const res = await fetch(ROOT_PREFIX + 'api/sysdatabase/topup_api.php?action=get_payment_methods&_t=' + Date.now());
        const j = await res.json();
        if (j && j.status) {
          if (j.data) PAYMENT_METHODS = j.data;
          if (j.config) TOPUP_CFG = j.config;
        }
      } catch (e) {}
    }
    async function showPayConfirmModal({ it, dest, price, qty = 0, inquiryData = null, isPreorder = false }) {
      await ensurePaymentConfigsLoaded();
      const walletSaldo = getWalletSaldo(it.server);
      const reservedPo = (it.server === 'api1') ? getPendingPoReservedSaldo() : 0;
      const availSaldo = getAvailableWalletSaldo(it.server);
      const walletLabel = it.server === 'api2' ? 'Saldo API 2' : (it.server === 'api4' ? 'Saldo PPOB' : 'Saldo Akrab');
      const dpCfg = (TOPUP_CFG && TOPUP_CFG.direct_pay) ? TOPUP_CFG.direct_pay : { enabled: true, default_qris_id: 'qris', qris_fee: '0', bank_fee: '0' };
      const allM = Object.entries(PAYMENT_METHODS || {}).map(([k, v]) => Object.assign({ id: v.id || k, type: v.type || (k.startsWith('qris') ? 'qris' : 'bank') }, v));
      const activeQris = allM.filter(m => m.enabled && m.type === 'qris');
      const activeBanks = allM.filter(m => m.enabled && m.type !== 'qris');
      const defQrisObj = activeQris.find(q => q.id === dpCfg.default_qris_id) || activeQris[0] || null;
      const isDedicatedApi1 = (it.server === 'api1' && isDedicatedUser());
      const canDirect = !isPreorder && !isDedicatedApi1 && dpCfg.enabled !== false && (!!defQrisObj || activeBanks.length > 0);
      let payMode = (availSaldo >= price || !canDirect) ? 'saldo' : (defQrisObj ? 'qris' : 'bank');
      let chosenBankId = activeBanks[0] ? activeBanks[0].id : '';
    
      const billHtml = inquiryData ? `
        <div class="bg-slate-50 dark:bg-gray-800/80 border border-slate-200 dark:border-gray-700 rounded-2xl p-3 text-[11px] mt-3 space-y-1">
          <div class="flex justify-between"><span class="text-gray-500">Pelanggan</span><b class="text-gray-800 dark:text-white">${esc(inquiryData.nama)}</b></div>
          <div class="flex justify-between"><span class="text-gray-500">Periode</span><span>${esc(inquiryData.periode)} · ${esc(inquiryData.lembar)}</span></div>
          <div class="flex justify-between"><span class="text-gray-500">Tagihan + Admin</span><span>${rp(inquiryData.tagihan_murni)} + ${rp(inquiryData.admin_fee)}</span></div>
        </div>` : '';
      const poNotice = isPreorder ? `<div class="mt-3 p-3 rounded-2xl bg-amber-50 border border-amber-200 text-[11px] text-amber-800 font-semibold"><i class="fas fa-clock mr-1"></i>Pre-Order: Saldo hanya dipotong otomatis saat pesanan sukses dieksekusi Admin.</div>` : '';
      const checkInfo = (PS && PS.checkName) ? `<div class="mt-3 p-2.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 flex items-center justify-between gap-2"><div><div class="font-extrabold"><i class="fas fa-user-check mr-1"></i>${esc(PS.checkName)}</div>${PS.checkDaya ? `<div class="text-[10px]">${esc(PS.checkDaya)}</div>` : ''}</div><span class="badge b-ok">VALID</span></div>` : '';
    
      const m = modal(`<div class="bg-gradient-brand p-5 -mx-6 -mt-6 mb-4 text-white rounded-t-[2rem] relative overflow-hidden">
          <div class="absolute -top-8 -right-8 w-28 h-28 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
          <div class="flex items-center justify-between text-[10px] font-bold uppercase tracking-wider text-blue-100">
            <span><i class="fas fa-shield-halved mr-1"></i>${isPreorder ? 'Pre-Order Akrab' : 'Konfirmasi Pembayaran'}</span>
            <span class="px-2 py-0.5 rounded-full bg-white/15">${esc(it.server.toUpperCase())}</span>
          </div>
          <div id="pyHeadTotal" class="text-3xl font-black tracking-tight mt-1.5">${rp(price)}</div>
          <div class="text-[11px] text-blue-100/90 mt-1 truncate">${esc(it.nama)}</div>
        </div>
        <div class="bg-slate-50 dark:bg-gray-800/80 border border-slate-100 dark:border-gray-700 rounded-2xl p-3.5 text-xs space-y-2">
          <div class="flex justify-between items-center gap-2"><span class="text-gray-500">Kode Produk</span><span class="font-mono font-bold text-blue-600 dark:text-blue-400">${esc(it.kode)}</span></div>
          <div class="flex justify-between items-center gap-2"><span class="text-gray-500">Nomor Tujuan</span><span class="font-mono font-extrabold bg-white dark:bg-gray-900 px-2.5 py-0.5 rounded-lg border border-slate-200 dark:border-gray-700">${esc(dest)}</span></div>
          <div class="flex justify-between items-center gap-2"><span class="text-gray-500">Harga Produk</span><b>${rp(price)}</b></div>
          <div id="pyFeeRow" class="hidden flex justify-between items-center gap-2"><span class="text-gray-500">Biaya Admin</span><b id="pyFeeVal" class="text-amber-600">Gratis</b></div>
        </div>
        ${checkInfo}${billHtml}${poNotice}
        <div class="mt-4">
          <div class="text-[10px] font-extrabold text-gray-500 uppercase tracking-wider mb-2">Pilih Metode Pembayaran</div>
          <div class="space-y-2" id="pyMethodWrap">
            <button type="button" data-pm="saldo" class="py-pm-btn w-full p-3 rounded-2xl border-2 text-left flex items-center justify-between gap-2 transition">
              <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-blue-600 text-white grid place-items-center shrink-0"><i class="fas fa-wallet"></i></div>
                <div class="min-w-0"><div class="font-extrabold text-xs">Saldo Dompet Dompul</div><div class="text-[10px] ${availSaldo >= price ? 'text-emerald-600' : 'text-rose-600'} font-bold">${esc(walletLabel)}: ${rp(availSaldo)}${reservedPo > 0 ? ` <span class="text-amber-600">(Tertahan PO: ${rp(reservedPo)})</span>` : ''}</div></div>
              </div>
              <span class="badge b-ok shrink-0">${rp(price)}</span>
    
            </button>
            ${canDirect && defQrisObj ? `<button type="button" data-pm="qris" class="py-pm-btn w-full p-3 rounded-2xl border-2 text-left flex items-center justify-between gap-2 transition">
              <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-rose-500 to-red-600 text-white grid place-items-center shrink-0"><i class="fas fa-qrcode"></i></div>
                <div class="min-w-0"><div class="font-extrabold text-xs">Bayar Langsung QRIS</div><div class="text-[10px] text-gray-500 truncate">${esc(defQrisObj.title)} · Otomatis</div></div>
              </div>
              <span class="badge b-in shrink-0">${rp(price + calcFlexFeeClient(price, dpCfg.qris_fee))}</span>
    
            </button>` : ''}
            ${canDirect && activeBanks.length ? `<button type="button" data-pm="bank" class="py-pm-btn w-full p-3 rounded-2xl border-2 text-left flex items-center justify-between gap-2 transition">
              <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white grid place-items-center shrink-0"><i class="fas fa-building-columns"></i></div>
                <div class="min-w-0"><div class="font-extrabold text-xs">Bayar Langsung Transfer Bank</div><div class="text-[10px] text-gray-500">${activeBanks.length} pilihan rekening tersedia</div></div>
              </div>
              <span class="badge b-in shrink-0">${rp(price + calcFlexFeeClient(price, dpCfg.bank_fee))}</span>
    
            </button>
            <div id="pyBankPicker" class="hidden pl-2 pt-1 flex gap-1.5 flex-wrap">${activeBanks.map(b => `<button type="button" data-bid="${esc(b.id)}" class="py-bank-chip chip !py-1 !px-2.5 !text-[10px]">${esc(b.title)}</button>`).join('')}</div>` : ''}
          </div>
          ${isDedicatedApi1 ? `<div class="mt-2.5 p-2.5 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-[10px] text-amber-800 dark:text-amber-300 font-semibold"><i class="fas fa-lock mr-1"></i>Akun Server 1 Dedicated wajib menggunakan <b>Saldo Dompet Akrab</b> untuk transaksi produk API 1.</div>` : ''}
    
          <div id="pyDirectNote" class="hidden mt-2.5 p-2.5 rounded-xl bg-blue-50 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800 text-[10px] text-blue-800 dark:text-blue-200 leading-relaxed"><i class="fas fa-circle-info mr-1"></i>Pesanan otomatis diproses setelah pembayaran diterima. Jika transaksi gagal di provider, <b>harga produk + kode unik</b> otomatis di-refund ke <b>${esc(walletLabel)}</b>.</div>
        </div>
        <div class="flex gap-2.5 mt-5">
          <button class="btn btn-g flex-1 !py-3" onclick="closeTop()">Batal</button>
          <button id="pyConfirmBtn" class="btn btn-p flex-1 !py-3 shadow-lg shadow-blue-600/30">${isPreorder ? 'Simpan Pre-Order' : 'Bayar Sekarang'}</button>
        </div>`, {dismiss: false});
    
      const paintPayMode = () => {
        m.querySelectorAll('.py-pm-btn').forEach(b => {
          const on = b.dataset.pm === payMode;
          b.className = 'py-pm-btn w-full p-3 rounded-2xl border-2 text-left flex items-center justify-between gap-2 transition ' + (on ? 'border-blue-600 bg-blue-50/70 dark:bg-blue-900/25 shadow-sm' : 'border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900');
        });
        const bp = $('#pyBankPicker', m);
        if (bp) {
          bp.classList.toggle('hidden', payMode !== 'bank');
          bp.querySelectorAll('.py-bank-chip').forEach(c => c.classList.toggle('on', c.dataset.bid === chosenBankId));
        }
        const fee = payMode === 'qris' ? calcFlexFeeClient(price, dpCfg.qris_fee) : (payMode === 'bank' ? calcFlexFeeClient(price, dpCfg.bank_fee) : 0);
        const fRow = $('#pyFeeRow', m);
        const fVal = $('#pyFeeVal', m);
        const hTot = $('#pyHeadTotal', m);
        const dNote = $('#pyDirectNote', m);
        const cBtn = $('#pyConfirmBtn', m);
        if (fRow) fRow.classList.toggle('hidden', payMode === 'saldo');
        if (fVal) fVal.textContent = fee > 0 ? ('+' + rp(fee) + ' (+ kode unik)') : 'Gratis (+ kode unik)';
        if (hTot) hTot.textContent = rp(price + fee);
        if (dNote) dNote.classList.toggle('hidden', payMode === 'saldo');
        if (cBtn && !isPreorder) cBtn.innerHTML = payMode === 'saldo' ? '<i class="fas fa-bolt"></i> Bayar via Saldo' : (payMode === 'qris' ? '<i class="fas fa-qrcode"></i> Buat QRIS Bayar' : '<i class="fas fa-building-columns"></i> Buat Tiket Bank');
      };
      m.querySelectorAll('.py-pm-btn').forEach(b => { b.onclick = () => { payMode = b.dataset.pm; paintPayMode(); }; });
      m.querySelectorAll('.py-bank-chip').forEach(c => { c.onclick = () => { chosenBankId = c.dataset.bid; paintPayMode(); }; });
      paintPayMode();
    
      $('#pyConfirmBtn', m).onclick = async function() {
        if (payMode !== 'saldo' && !isPreorder) {
          const methodId = payMode === 'qris' ? (defQrisObj ? defQrisObj.id : 'qris') : chosenBankId;
          if (!methodId) return toast('Pilih metode pembayaran terlebih dahulu', 'err');
          busy(this, true, 'Membuat Tiket...');
          try {
            const res = await fetch(ROOT_PREFIX + 'api/sysdatabase/topup_api.php', {
              method: 'POST', headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({
                action: 'request', type: 'DIRECT_PAY', amount: price, method: methodId,
                session_token: ME.session_token, username: ME.username, nomorwa: ME.nomorwa,
                order_data: {
                  action: inquiryData ? 'bayar' : 'order',
                  api: it.server, kode_produk: it.kode, nama_produk: it.nama, target: dest,
                  price: price, qty: qty || 0, payment_token: inquiryData ? inquiryData.payment_token : ''
                }
              })
            });
            const j = await res.json();
            if (j && j.status && j.data) {
              m.remove();
              closeProd(true);
              const obj = Object.assign({ time: Date.now(), username: ME.username, type: 'DIRECT_PAY' }, j.data);
              localStorage.setItem('dt17_pending_topup_' + ME.username, JSON.stringify(obj));
              syncNativePendingTicket(obj);
              TU.wallet = obj.wallet || 'akrab';
              TU.ticket = obj;
              loadUserHistoryData();
              go('topup');
              drawRegularTicket();
            } else {
              toast((j && j.message) || 'Gagal membuat tiket pembayaran langsung', 'err');
              busy(this, false);
            }
          } catch (e) { toast('Kesalahan koneksi', 'err'); busy(this, false); }
          return;
        }
        if (isPreorder && availSaldo < price) {
          toast('PO saldo dipotong ketika berhasil, tetapi saldo Anda tidak cukup untuk dimasukkan ke antrian PO.', 'err');
          return;
        }
        if (!isPreorder && availSaldo < price) {
          toast(reservedPo > 0 ? `${walletLabel} tersedia (${rp(availSaldo)}) tidak cukup karena ${rp(reservedPo)} tertahan antrian PO!` : `${walletLabel} tidak mencukupi! Pilih Bayar Langsung atau Top Up saldo.`, 'err');
          return;
        }
        busy(this, true, 'Memproses...');
        const srvTag = it.server === 'api2' ? 'A2_' : (it.server === 'api4' ? 'A4_' : 'A1_');
        const refId = (isPreorder ? 'PO_' : ('TRX_' + srvTag)) + Date.now() + '_' + Math.floor(Math.random() * 899 + 100);
        try {
          let res;
          if (isPreorder) {
            res = await fetch(ROOT_PREFIX + 'api/preorder.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'X-API-KEY': ME.api_key },
              body: JSON.stringify({ action: 'order', kode_produk: it.kode, target: dest, ref_id: refId, harga: price, nama: it.nama, api_key: ME.api_key })
            });
          } else if (inquiryData) {
            res = await fetch(ROOT_PREFIX + 'api/paymentsys.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'X-API-KEY': ME.api_key },
              body: JSON.stringify({ action: 'bayar', api: it.server, payment_token: inquiryData.payment_token, refid: refId, api_key: ME.api_key })
            });
          } else {
            const pl = { action: 'order', api: it.server, kode_produk: it.kode, target: dest, refid: refId, api_key: ME.api_key };
            if (qty > 0) pl.qty = qty;
            res = await fetch(ROOT_PREFIX + 'api/paymentsys.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'X-API-KEY': ME.api_key },
              body: JSON.stringify(pl)
            });
          }
          const data = await res.json();
          if (data && (data.status === true || ['BERHASIL', 'PENDING'].includes(String(data.trx_status || '').toUpperCase()))) {
            m.remove();
            closeProd(true);
            const d = data.data || {};
            if (!isPreorder) {
              if (d.sisa_saldo !== undefined) {
                if (it.server === 'api2') ME.saldo_api2 = d.sisa_saldo;
                else if (it.server === 'api4') ME.saldo_ppob = d.sisa_saldo;
                else ME.saldo_akrab = d.sisa_saldo;
              } else { await loadMe(true); }
              if (isDedicatedUser() && it.server === 'api1') await syncDedicatedBalanceLive(true);
              updateSaldoDisplayUI();
            }
            await loadUserHistoryData();
            if (TAB === 'home') renderHome();
            showTrxResultModal({
              refid_h2h: d.ref_id || refId,
              status: isPreorder ? 'PENDING' : String(data.trx_status || d.status_trx || 'PENDING').toUpperCase(),
              produk_nama: it.nama, kode_produk: it.kode, target: dest, harga: price,
              sn: d.sn || data.sn || '-', message: data.message || 'Transaksi diterima'
            });
          } else {
            toast((data && data.message) || 'Transaksi gagal diproses', 'err');
            busy(this, false);
          }
        } catch (err) {
          toast('Gagal menghubungi gateway transaksi', 'err');
          busy(this, false);
        }
      };
    }
    
    function showTrxResultModal(r) {
      const ok = r.status === 'BERHASIL';
      const pe = r.status === 'PENDING';
      const icoBg = ok ? 'bg-green-500' : (pe ? 'bg-orange-500' : 'bg-red-500');
      const icoFa = ok ? 'fa-check-circle' : (pe ? 'fa-clock' : 'fa-exclamation-triangle');
      const m = modal(`<div class="text-center">
        <div class="w-16 h-16 rounded-3xl ${icoBg} text-white flex items-center justify-center mx-auto mb-3 shadow-lg"><i class="fas ${icoFa} text-3xl"></i></div>
        <span data-trx-result-ref="${esc(r.refid_h2h)}" class="hidden"></span>
    
        <h3 class="font-black text-lg uppercase">${ok ? 'Transaksi Berhasil' : (pe ? 'Sedang Diproses' : 'Transaksi Gagal')}</h3>
        <p class="text-xs text-gray-500 mt-1">${esc(cleanUserMsg(r.message))}</p></div>
        <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-3.5 text-xs mt-4 space-y-1.5 border border-gray-100 dark:border-gray-700">
          <div class="flex justify-between"><span class="text-gray-500">RefID</span><b class="font-mono">${esc(r.refid_h2h)}</b></div>
          <div class="flex justify-between gap-3"><span class="text-gray-500">Produk</span><span class="text-right font-semibold">${esc(r.produk_nama || r.kode_produk)}</span></div>
          <div class="flex justify-between"><span class="text-gray-500">Tujuan</span><b class="font-mono">${esc(r.target)}</b></div>
          <div class="flex justify-between"><span class="text-gray-500">Total</span><b class="text-blue-600">${rp(r.harga)}</b></div>
        </div>
        ${(() => { const s = String(r.sn || '').trim(); if (!s || s === '-') return ''; if ((String(r.kode_produk || '').toUpperCase().startsWith('PLN') || s.includes('/')) && s.split('/').length >= 4) { const si = s.search(/SN\s*[:.]\s*/i); const cp = si >= 0 ? s.slice(si).replace(/^SN\s*[:.]\s*/i, '').trim() : s; const pt = cp.split('/'); const tm = pt[0].match(/(\d{4}(?:-\d{4}){4}|\d{20})/); const tk = tm ? tm[1] : pt[0].replace(/[^0-9-]/g, '').trim(); const kw = (pt[4] || '-').replace(/\.\s*Saldo\s*@.*$/i, '').replace(/\.$/, '').trim() || '-'; return `<div class="mt-3 p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-left"><div class="text-[10px] font-extrabold text-amber-700 uppercase mb-1.5"><i class="fas fa-bolt mr-1"></i>Token Listrik PLN</div><div class="p-2.5 rounded-xl bg-amber-100/80 border border-amber-300 flex items-center justify-between gap-2 mb-2"><span class="font-mono text-base font-black text-amber-900 tracking-wider">${esc(tk)}</span><button class="btn btn-p !py-1.5 !px-2.5 text-[10px]" onclick="copyText('${esc(tk.replace(/-/g, ''))}')">Salin</button></div><div class="grid grid-cols-2 gap-1 text-[10.5px] text-amber-900"><div>Nama: <b>${esc(pt[1] || '-')}</b></div><div>Tarif: <b>${esc(pt[2] || '-')}</b></div><div>Daya: <b>${esc(pt[3] || '-')}</b></div><div>kWh: <b>${esc(kw)}</b></div></div></div>`; } return `<div class="snbox mt-3"><div class="text-[10px] font-bold uppercase text-emerald-700">SN / Token</div><div class="text-sm font-black mt-1">${esc(s)}</div><button class="btn btn-p w-full mt-2 !py-2 text-xs" data-sn="${esc(s)}" onclick="copyText(this.dataset.sn)">Salin SN</button></div>`; })()}
    
    
        <div class="flex gap-2 mt-5">${ok ? `<button id="resRcBtn" class="btn btn-o flex-1">🧾 Struk</button>` : ''}<button class="btn btn-p flex-1" onclick="closeTop()">Tutup</button></div>`);
      if (ok && $('#resRcBtn', m)) $('#resRcBtn', m).onclick = () => { m.remove(); openReceipt(r); };
    }
    
    function openBebasNominalModal(prefCode = 'BBSDN', prefName = 'DANA', prefDest = '') {
    if (isApiMaint('api4')) return toast('Layanan PPOB (API 4) sedang dalam pemeliharaan (Maintenance).', 'err');
    
      if (!isUserVerified()) return openAktivasiAkunModal();
      const providers = [
        { code: 'BBSDN', name: 'DANA', cek: 'CEKD', file: 'dana.png' },
        { code: 'BBSGOP', name: 'GoPay', cek: 'CEKGJK', file: 'gopay.png' },
        { code: 'BBSGRB', name: 'Grab', cek: 'CEKGRB', file: 'grab.png' },
        { code: 'BBSSH', name: 'ShopeePay', cek: 'CEKSHP', file: 'shopeepay.png' },
        { code: 'BBSOVO', name: 'OVO', cek: 'CEKOVO', file: 'ovo.png' },
        { code: 'BBSTC', name: 'LinkAja', cek: 'CEKLINK', file: 'linkaja.png' },
        { code: 'BBSAKU', name: 'iSaku', cek: 'CEKISAKU', file: 'isaku.png' },
        { code: 'BBSASTR', name: 'AstraPay', cek: '', file: 'astrapay.png' }
      ];
      let curProv = providers.find(p => p.code === prefCode);
      if (!curProv) {
        if (prefCode && prefCode !== 'BBSDN') {
          const hitByName = providers.find(p => p.name.toLowerCase() === String(prefName || '').toLowerCase());
          curProv = { code: prefCode, name: prefName || prefCode, cek: '', file: hitByName ? hitByName.file : '' };
          providers.unshift(curProv);
        } else {
          curProv = providers[0];
        }
      }
    
      let bbsTimer = null;
      const m = modal(`<h3 class="font-black text-lg mb-1">💸 Transfer Bebas Nominal</h3>
        <p class="text-xs text-gray-500 mb-3">Saldo PPOB (API 4): <b class="text-blue-600">${rp(getWalletSaldo('api4'))}</b></p>
        <div class="grid grid-cols-4 gap-1.5 mb-3">${providers.map(p => `<button type="button" data-code="${p.code}" class="bbs-btn py-2 px-1 rounded-2xl text-[10px] font-bold border flex flex-col items-center justify-center gap-1 transition ${p.code === curProv.code ? 'border-blue-600 bg-blue-50/90 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 ring-1 ring-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 border-gray-200 dark:border-gray-700'}">${p.file ? `<img src="${esc(ROOT_PREFIX + 'icons/' + p.file)}" alt="${esc(p.name)}" class="w-8 h-8 object-contain" loading="lazy" onerror="this.outerHTML='<span class=\\'w-8 h-8 rounded-xl bg-blue-600 text-white grid place-items-center text-xs\\'><i class=\\'fas fa-wallet\\'></i></span>'">` : `<span class="w-8 h-8 rounded-xl bg-blue-600 text-white grid place-items-center text-xs"><i class="fas fa-wallet"></i></span>`}<span class="truncate w-full text-center leading-tight">${esc(p.name)}</span></button>`).join('')}</div>
        <label id="bbsDestLbl" class="text-[10px] font-bold text-gray-500 uppercase block mb-1">Nomor Akun ${esc(curProv.name)} (${esc(curProv.code)})</label>
        <input id="bbsDest" class="inp font-bold" inputmode="numeric" value="${esc(prefDest)}" placeholder="08xxxxxxxxxx">
        <div id="bbsCekBox" class="mt-2 text-xs text-gray-400"><i class="fas fa-info-circle mr-1"></i>Cek nama akun otomatis aktif setelah mengetik nomor.</div>
        <label class="text-[10px] font-bold text-gray-500 uppercase block mt-3 mb-1">Nominal Transfer (Rp)</label>
        <input id="bbsQty" class="inp font-black text-lg text-blue-600" inputmode="numeric" placeholder="Minimal Rp 1.000">
        <div class="flex gap-1.5 mt-2 overflow-x-auto pb-1">${[10000, 20000, 50000, 100000, 200000, 500000].map(x => `<button type="button" class="chip !py-1 !text-[10px]" onclick="$('#bbsQty').value='${x}';$('#bbsQty').dispatchEvent(new Event('input'))">${x/1000}rb</button>`).join('')}</div>
        <div id="bbsTotBox" class="mt-3"></div>
        <div class="flex gap-2 mt-4"><button class="btn btn-g flex-1" onclick="closeTop()">Batal</button><button id="bbsSubmit" class="btn btn-p flex-1">Kirim Sekarang</button></div>`);
    
      const getFee = c => {
        const hit = CAT.find(x => x.server === 'api4' && x.kode === c);
        return hit ? Number(hit.harga || 0) : 0;
      };
      const updateTot = () => {
        const q = parseInt($('#bbsQty', m).value || '0', 10);
        const f = getFee(curProv.code);
        $('#bbsTotBox', m).innerHTML = q > 0 ? `<div class="p-3 rounded-2xl bg-indigo-50 border border-indigo-200 text-xs space-y-1"><div class="flex justify-between"><span>Nominal Transfer</span><b>${rp(q)}</b></div><div class="flex justify-between"><span>Biaya Produk</span><b class="text-amber-600">${f > 0 ? '+' + rp(f) : 'Gratis'}</b></div><div class="flex justify-between border-t border-indigo-200 pt-1 text-blue-700 font-black"><span>Total Potong Saldo</span><span>${rp(q + f)}</span></div></div>` : '';
      };
      const runBbsCheck = async (targetNo, forceRefresh = false) => {
        const box = $('#bbsCekBox', m);
        if (!box || !targetNo || targetNo.length < 8) return;
        if (!curProv.cek) {
          box.innerHTML = `<div class="p-2 rounded-xl bg-blue-50 text-blue-700 font-semibold">Nomor siap ditransaksikan untuk ${esc(curProv.name)}.</div>`;
          return;
        }
        const renderBbsValid = (p, fromCache = false) => {
          const limTxt = p.limit ? ` · Limit: Rp ${parseInt(p.limit, 10).toLocaleString('id-ID')}` : '';
          box.innerHTML = `<div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between gap-2"><div class="min-w-0"><div class="font-extrabold truncate"><i class="fas fa-circle-check text-emerald-600 mr-1"></i>${esc(p.nama)}</div><div class="text-[10px]">${esc(curProv.name)} · ${esc(targetNo)}${limTxt}</div>${fromCache ? `<div class="text-[9px] text-emerald-600/80 mt-0.5"><i class="fas fa-database mr-1"></i>Tersimpan di server</div>` : ''}</div><div class="flex flex-col items-end gap-1 shrink-0"><span class="badge b-ok">VALID</span><button type="button" id="bbsRecheckBtn" class="px-2 py-0.5 rounded-lg bg-white border border-emerald-300 text-[9.5px] font-bold text-emerald-700 active:scale-95"><i class="fas fa-rotate mr-0.5"></i>Cek Ulang</button></div></div>`;
          const rb = $('#bbsRecheckBtn', box);
          if (rb) rb.onclick = () => runBbsCheck(targetNo, true);
        };
        if (!forceRefresh) {
          const cached = await getHostingNameCache(curProv.cek, targetNo);
          if (!document.body.contains(m) || $('#bbsDest', m).value.replace(/\D/g, '') !== targetNo) return;
          if (cached && cached.nama) {
            renderBbsValid(cached, true);
            return;
          }
        }
        box.innerHTML = `<div class="text-blue-600 font-bold"><i class="fas fa-spinner fa-spin mr-1"></i>Mengecek nama akun ${esc(curProv.name)}...</div>`;
        const refId = 'CEK_' + curProv.cek + '_' + Date.now();
        const showOk = rawSn => {
          const p = parseEmoneySn(rawSn, targetNo);
          if (p && p.nama) {
            renderBbsValid(p, false);
            saveHostingNameCache(curProv.cek, targetNo, p);
            return true;
          }
          return false;
        };
        try {
          const res = await fetch(ROOT_PREFIX + 'api/paymentsys.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-API-KEY': ME.api_key },
            body: JSON.stringify({ action: 'order', api: 'api4', kode_produk: curProv.cek, target: targetNo, refid: refId, api_key: ME.api_key })
          });
          const j = await res.json();
          const sn0 = (j && j.data && (j.data.nama_pelanggan || j.data.sn)) || (j && j.sn) || (j && j.message) || '';
          if (showOk(sn0)) return;
          for (let i = 0; i < 6; i++) {
            await new Promise(r => setTimeout(r, 1200));
            if (!document.body.contains(m) || $('#bbsDest', m).value.replace(/\D/g, '') !== targetNo) return;
            const sr = await fetch(ROOT_PREFIX + 'api/paymentsys.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'X-API-KEY': ME.api_key },
              body: JSON.stringify({ action: 'status', api: 'api4', refid: refId, api_key: ME.api_key })
            });
            const sj = await sr.json();
            const snN = (sj && sj.data && (sj.data.nama_pelanggan || sj.data.sn)) || (sj && sj.sn) || (sj && sj.message) || '';
            if (showOk(snN)) return;
          }
          box.innerHTML = `<div class="p-2 rounded-xl bg-blue-50 text-blue-700 font-semibold">Nomor siap ditransaksikan untuk ${esc(curProv.name)}.</div>`;
        } catch (e) { box.innerHTML = ''; }
      };
      m.querySelectorAll('.bbs-btn').forEach(btn => {
        btn.onclick = () => {
          curProv = providers.find(p => p.code === btn.dataset.code) || providers[0];
          m.querySelectorAll('.bbs-btn').forEach(b => {
            const on = b.dataset.code === curProv.code;
            b.className = `bbs-btn py-2 px-1 rounded-2xl text-[10px] font-bold border flex flex-col items-center justify-center gap-1 transition ${on ? 'border-blue-600 bg-blue-50/90 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 ring-1 ring-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 border-gray-200 dark:border-gray-700'}`;
          });
          $('#bbsDestLbl', m).textContent = `Nomor Akun ${curProv.name} (${curProv.code})`;
          updateTot();
          const v = $('#bbsDest', m).value.replace(/\D/g, '');
          if (v.length >= 8) runBbsCheck(v);
        };
      });
      $('#bbsDest', m).oninput = function() {
        this.value = this.value.replace(/\D/g, '');
        clearTimeout(bbsTimer);
        if (this.value.length >= 8) {
          $('#bbsCekBox', m).innerHTML = '<div class="text-blue-600 text-[11px]"><i class="fas fa-clock mr-1"></i>Mengecek nama akun...</div>';
          bbsTimer = setTimeout(() => runBbsCheck(this.value), 1200);
        } else {
          $('#bbsCekBox', m).innerHTML = '<i class="fas fa-info-circle mr-1"></i>Cek nama akun otomatis aktif setelah mengetik nomor.';
        }
      };
      if (prefDest && prefDest.length >= 8) runBbsCheck(prefDest);
      $('#bbsQty', m).oninput = function() { this.value = this.value.replace(/\D/g, ''); updateTot(); };
      $('#bbsSubmit', m).onclick = function() {
        const dest = $('#bbsDest', m).value.replace(/\D/g, '');
        const qty = parseInt($('#bbsQty', m).value || '0', 10);
        const total = qty + getFee(curProv.code);
        if (dest.length < 8) return toast('Masukkan nomor e-wallet yang valid', 'err');
        if (qty < 100) return toast('Nominal minimal Rp 100', 'err');
        m.remove();
        showPayConfirmModal({ it: { server: 'api4', kode: curProv.code, sku: curProv.code, nama: 'Topup ' + curProv.name + ' (' + rp(qty) + ')', harga: total }, dest, price: total, qty });
      };
    }
    window._lastFmxList = [];
    window._lastFmxDest = '';
    window._fmxTimer = null;
    function closePromoFmxScreen() {
      if (window._fmxTimer) { clearInterval(window._fmxTimer); window._fmxTimer = null; }
      $('#screenProd').classList.add('hidden');
      document.body.style.overflow = '';
      PS = null;
    }
    function openPromoFmxModal(prefDest = '') {
      return openPromoFmxScreen(prefDest);
    }
    function openPromoFmxScreen(prefDest = '') {
    if (isApiMaint('api2')) return toast('Layanan API 2 sedang dalam pemeliharaan (Maintenance).', 'err');
    
      if (!ME) return;
      if (!isUserVerified()) return openAktivasiAkunModal();
      if (window._fmxTimer) { clearInterval(window._fmxTimer); window._fmxTimer = null; }
      PS = null;
      const initDest = String(prefDest || PRE || ME.nomorwa || '').replace(/\D/g, '');
      PRE = '';
      const sApi2 = getWalletSaldo('api2');
      $('#screenProd').classList.remove('hidden');
      document.body.style.overflow = 'hidden';
      $('#screenProd').innerHTML = `
        <div class="bg-gradient-to-br from-rose-600 via-red-600 to-amber-500 text-white pt-8 pb-24 px-5 rounded-b-[40px] shadow-lg relative overflow-hidden">
          <div class="relative z-10 flex items-center justify-between gap-2">
            <div class="flex items-center gap-3 min-w-0">
              <button onclick="closePromoFmxScreen()" class="w-10 h-10 rounded-full bg-white/20 backdrop-blur flex items-center justify-center text-white shrink-0"><i class="fa-solid fa-arrow-left"></i></button>
              <div class="min-w-0">
                <h2 class="font-black text-lg text-white leading-tight truncate">Cek Promo API 2 (FMX)</h2>
                <p class="text-xs text-rose-100 opacity-90">FlexMax XL Khusus · Kode: XAPROMO</p>
              </div>
            </div>
            <span id="fmxCdBadge" class="hidden px-2.5 py-1 rounded-full bg-white/20 border border-white/30 text-[10px] font-mono font-extrabold shrink-0">10:00</span>
          </div>
        </div>
        <div class="px-5 -mt-16 pb-24 relative z-20 space-y-3">
          <div class="bg-white dark:bg-gray-900 p-5 rounded-[2rem] shadow-xl border border-gray-100 dark:border-gray-800">
            <div class="flex items-center justify-between p-3 rounded-2xl bg-purple-50 dark:bg-purple-950/30 border border-purple-100 dark:border-purple-800/50 mb-4">
              <div>
                <span class="text-[9.5px] font-bold text-purple-600 dark:text-purple-300 uppercase block">Saldo Dompet API 2</span>
                <b class="text-base font-black text-gray-900 dark:text-white">${rp(sApi2)}</b>
              </div>
              <button onclick="closePromoFmxScreen();TU.wallet='api2';go('topup')" class="px-3 py-1.5 rounded-xl bg-purple-600 text-white text-[10px] font-bold active:scale-95">+ Isi Saldo API 2</button>
            </div>
            <label class="text-[10px] font-bold text-gray-500 uppercase tracking-wider block mb-1.5">Nomor XL Tujuan</label>
            <div class="flex items-center gap-2">
              <div class="input-group flex-1">
                <input id="fmxDest" class="w-full h-12 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-rose-500 text-gray-800 dark:text-white text-base font-bold pr-4" inputmode="numeric" placeholder="0878xxxxxxxx / 0817xxxxxxxx" value="${esc(initDest)}" oninput="this.value=this.value.replace(/\D/g,'');updateFmxOpBadge(this.value)" onkeydown="if(event.key==='Enter')executeCekPromoFmxScreen()">
                <i class="fas fa-fire text-rose-500 ig-icon"></i>
              </div>
              <span id="fmxOpB" class="shrink-0"></span>
            </div>
            <button id="fmxBtn" onclick="executeCekPromoFmxScreen()" class="w-full mt-3 py-3 rounded-2xl bg-gradient-to-r from-rose-600 to-amber-500 text-white text-xs font-extrabold shadow-lg shadow-rose-500/30 active:scale-95 transition flex items-center justify-center gap-2"><i class="fas fa-magnifying-glass"></i><span>Cek Promo FMX Sekarang</span></button>
            <div class="mt-3 p-2.5 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-[10.5px] text-amber-800 dark:text-amber-300 font-semibold"><i class="fas fa-clock mr-1"></i>Kode promo yang muncul hanya berlaku <b>10 menit</b> sejak pengecekan. Transaksi dipotong dari Saldo API 2.</div>
          </div>
          <div id="fmxList" class="space-y-2.5"></div>
        </div>`;
      if (initDest) updateFmxOpBadge(initDest);
    }
    function updateFmxOpBadge(val) {
      const el = $('#fmxOpB');
      if (!el) return;
      const op = detectOp(val);
      if (op) {
        const k = op.toLowerCase().replace('.', '');
        el.innerHTML = `<span class="${OPC[k] || 'bg-blue-600'} text-white text-xs font-bold px-2.5 py-1.5 rounded-xl">${esc(op)}</span>`;
      } else el.innerHTML = '';
    }
    async function executeCekPromoFmxScreen() {
      const inp = $('#fmxDest');
      const btn = $('#fmxBtn');
      const box = $('#fmxList');
      const raw = (inp ? inp.value : '').replace(/\D/g, '');
      if (raw.length < 9) return toast('Masukkan nomor XL tujuan minimal 10 digit!', 'err');
      const dest = raw.startsWith('62') ? ('0' + raw.slice(2)) : raw;
      window._lastFmxDest = dest;
      busy(btn, true, 'Mengecek Promo...');
      if (box) box.innerHTML = '<div class="bg-white dark:bg-gray-900 rounded-3xl p-8 text-center border border-gray-100 dark:border-gray-800"><div class="w-9 h-9 border-4 border-rose-200 border-t-rose-600 rounded-full spin mx-auto"></div><p class="text-xs font-bold text-gray-500 mt-3">Menghubungi server promo API 2...</p></div>';
      try {
        const res = await fetch(ROOT_PREFIX + `api.php?action=promo&api=api2&destination=${encodeURIComponent(dest)}&code_promo=XAPROMO&use_detail=1&api_key=${encodeURIComponent(ME.api_key)}&session_token=${encodeURIComponent(ME.session_token || '')}&_t=${Date.now()}`);
        const j = await res.json();
        if (j && (j.status || j.success) && Array.isArray(j.data) && j.data.length) {
          window._lastFmxList = j.data;
          toast(`Ditemukan ${j.data.length} paket promo untuk ${dest}`, 'ok');
          let secLeft = 600;
          const cdEl = $('#fmxCdBadge');
          if (window._fmxTimer) clearInterval(window._fmxTimer);
          if (cdEl) cdEl.classList.remove('hidden');
          window._fmxTimer = setInterval(() => {
            const el = $('#fmxCdBadge');
            if (!el) return clearInterval(window._fmxTimer);
            if (secLeft <= 0) { clearInterval(window._fmxTimer); el.textContent = 'EXPIRED'; return; }
            el.textContent = `⏱ ${String(Math.floor(secLeft / 60)).padStart(2, '0')}:${String(secLeft % 60).padStart(2, '0')}`;
            secLeft--;
          }, 1000);
          box.innerHTML = `<div class="flex items-center justify-between px-1"><span class="text-[11px] font-extrabold text-gray-700 dark:text-gray-200">Hasil Promo (${j.data.length} Paket)</span><span class="text-[10px] font-mono text-rose-600 font-bold">${esc(dest)}</span></div>` + j.data.map((p, idx) => {
            const code = String(p.code || p.kode || '').trim().toUpperCase();
            const name = String(p.name || p.nama || code).trim();
            const price = parseInt(p.price || p.harga || 0, 10);
            const descArr = Array.isArray(p.description) ? p.description : (p.deskripsi ? String(p.deskripsi).split('\n') : []);
            const descHtml = descArr.filter(Boolean).map(d => `<div class="flex items-start gap-1.5 text-[10.5px] text-gray-600 dark:text-gray-300"><i class="fas fa-circle-check text-emerald-500 text-[9px] mt-1 shrink-0"></i><span>${esc(d)}</span></div>`).join('');
            return `<div class="bg-white dark:bg-gray-900 p-4 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-sm">
              <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                  <div class="font-extrabold text-xs text-gray-900 dark:text-white leading-snug">${esc(name)}</div>
                  <div class="flex items-center gap-1.5 mt-1"><span class="badge b-in font-mono">${esc(code)}</span><span class="badge b-wa">FlexMax</span></div>
                </div>
                <div class="text-right shrink-0">
                  <span class="text-[9px] text-gray-400 font-bold uppercase block">Harga</span>
                  <b class="text-sm font-black text-emerald-600">${rp(price)}</b>
                </div>
              </div>
              ${descHtml ? `<div class="mt-2.5 p-2.5 rounded-2xl bg-gray-50 dark:bg-gray-800/70 space-y-1">${descHtml}</div>` : ''}
              <button type="button" onclick="buyFmxByIdx(${idx})" class="btn btn-p w-full mt-3 !py-2.5 text-xs"><i class="fas fa-bolt"></i> Beli Paket Promo Ini</button>
            </div>`;
          }).join('');
        } else {
          window._lastFmxList = [];
          box.innerHTML = `<div class="bg-white dark:bg-gray-900 p-5 rounded-3xl border border-rose-200 text-center text-xs text-rose-600 font-semibold"><i class="fas fa-circle-xmark text-xl block mb-1.5"></i>${esc((j && j.message) || 'Nomor ini tidak memiliki paket promo FlexMax aktif saat ini.')}</div>`;
        }
      } catch (e) {
        box.innerHTML = '<div class="bg-white dark:bg-gray-900 p-4 rounded-3xl text-xs text-rose-600 text-center font-semibold">Gagal menghubungi server promo API 2.</div>';
      } finally {
        busy(btn, false);
      }
    }
    window.buyFmxByIdx = function(idx) {
      const p = (window._lastFmxList || [])[idx];
      if (!p) return toast('Data promo tidak ditemukan, cek ulang.', 'err');
      const code = String(p.code || p.kode || '').trim().toUpperCase();
      const name = String(p.name || p.nama || code).trim();
      const price = parseInt(p.price || p.harga || 0, 10);
      showPayConfirmModal({ it: { server: 'api2', kode: code, sku: code, nama: name, harga: price }, dest: window._lastFmxDest, price });
    };
    window.buyFmxItem = function(code, name, price, dest) {
      showPayConfirmModal({ it: { server: 'api2', kode: code, sku: code, nama: name, harga: price }, dest, price });
    };
    
    async function showCekKuota() {
      const m = modal(`<div class="text-center mb-3"><div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 grid place-items-center text-2xl mx-auto mb-2">📡</div><h3 class="font-black text-lg">Cek Kuota &amp; Masa Aktif XL</h3></div>
        <input id="ckIn" class="inp font-bold" inputmode="tel" value="${esc(ME && ME.nomorwa ? ME.nomorwa : '')}" placeholder="0878xxxxxxxx">
        <div id="ckRes" class="mt-3 hidden max-h-[45vh] overflow-y-auto space-y-2"></div>
        <div class="flex gap-2 mt-4"><button class="btn btn-g flex-1" onclick="closeTop()">Tutup</button><button id="ckGo" class="btn btn-p flex-1">🔍 Cek Kuota</button></div>`);
      $('#ckGo', m).onclick = async function() {
        const num = $('#ckIn', m).value.replace(/\D/g, '');
        if (num.length < 9) return toast('Nomor XL minimal 10 digit', 'err');
        const box = $('#ckRes', m);
        busy(this, true, 'Mengecek...');
        try {
          const res = await fetch(ROOT_PREFIX + 'api/cekquota.php?msisdn=' + encodeURIComponent(num) + '&_t=' + Date.now());
          const j = await res.json();
          const root = (j && j.data) ? j.data : j;
          const sp = root && root.data_sp;
          if (sp) {
            const quotas = (sp.quotas && sp.quotas.value) || [];
            let html = `<div class="p-3 rounded-2xl bg-blue-50 text-xs space-y-1"><div class="flex justify-between"><span>Nomor</span><b>${esc(root.msisdn || num)}</b></div><div class="flex justify-between"><span>Aktif s/d</span><b>${esc(sp.active_period?.value || '-')}</b></div><div class="flex justify-between"><span>Umur Kartu</span><b>${esc(sp.active_card?.value || '-')}</b></div><div class="flex justify-between"><span>Dukcapil</span><b>${esc(sp.dukcapil?.value || '-')}</b></div></div>`;
            quotas.forEach(qGroup => {
              const arr = Array.isArray(qGroup) ? qGroup : [qGroup];
              arr.forEach(item => {
                const pName = item.packages?.name || 'Paket XL';
                const exp = (item.packages?.expDate || '-').replace('T', ' ');
                const bens = (item.benefits || []).map(b => `<div class="flex justify-between text-[11px] mt-1"><span>${esc(b.bname)}</span><b>${esc(b.remaining)} / ${esc(b.quota)}</b></div>`).join('');
                html += `<div class="p-3 rounded-2xl border border-gray-200 bg-white text-xs"><div class="flex justify-between items-center gap-1"><span class="font-bold text-blue-700">${esc(pName)}</span><span class="text-[9px] text-gray-400">${esc(exp)}</span></div>${bens}</div>`;
              });
            });
            box.innerHTML = html;
            box.classList.remove('hidden');
          } else {
            const rawStr = (typeof root === 'string' ? root : (root && (root.hasil || root.result || root.message))) || '';
            if (rawStr && (rawStr.includes('MSISDN') || rawStr.includes('Quota'))) {
              box.innerHTML = `<pre class="p-3 rounded-2xl bg-slate-50 border text-[10.5px] whitespace-pre-wrap font-mono">${esc(rawStr.replace(/<br\s*\/?>/gi, '\n'))}</pre>`;
            } else {
              box.innerHTML = `<div class="p-3 rounded-xl bg-rose-50 text-rose-700 text-xs">${esc((j && j.message) || 'Tidak ada paket aktif atau nomor tidak valid')}</div>`;
            }
            box.classList.remove('hidden');
          }
        } catch (e) { toast('Gagal memeriksa kuota', 'err'); }
        finally { busy(this, false); }
      };
    }
    
    // ========================================================================
    // 8. RIWAYAT, PRE-ORDER & STRUK THERMAL RAWBT / WA
    // ========================================================================
    let histFilter = 'all';
    async function checkPendingTransactionsStatus() {
      if (_isPendingChecking || !ME) return;
      const pendingList = (HIST || []).filter(t => {
        const st = String(t.status || '').toUpperCase();
        const ref = String(t.refid_h2h || '');
        return (st === 'PENDING' || st === 'PROSES') && ref && !ref.startsWith('PO_') && !ref.startsWith('PO-') && !t.is_preorder;
      });
      if (!pendingList.length) return;
      _isPendingChecking = true;
      let changed = false;
      for (const trx of pendingList) {
        const ref = String(trx.refid_h2h || '');
        try {
          if (isHistPayTicket(trx)) {
            const isDed = !!(trx.is_dedicated || ref.startsWith('TP1_') || trx.kode_produk === 'TOPUP_DEDICATED');
            if (isDed) {
              const r = await fetch(ROOT_PREFIX + `api/dedicated_topup.php?action=check_topup&session_token=${encodeURIComponent(ME.session_token)}&api_key=${encodeURIComponent(ME.api_key || '')}&_t=${Date.now()}`);
              const d = await r.json();
              if (d && d.status && (d.matched || d.expired)) {
                trx.status = d.matched ? 'BERHASIL' : 'GAGAL';
                trx.sn = d.message || (d.matched ? 'Topup Terverifikasi' : 'Kedaluwarsa');
                localStorage.removeItem('dt17_pending_topup_' + ME.username);
                if (TAB === 'topup' && TU.wallet === 'akrab') {
                  clearInterval(TU.poll); clearInterval(TU.timer);
                }
                if (d.matched) { if (typeof announceDepositSound === 'function') announceDepositSound(trx.total_transfer || trx.harga, ref); await syncDedicatedBalanceLive(true); toast('Topup Dedicated Berhasil!', 'ok'); if (TAB === 'topup' && TU.wallet === 'akrab') go('home'); }
                else if (TAB === 'topup' && TU.wallet === 'akrab') { renderDedicatedTopupScreen(); }
    
                changed = true;
              }
            } else {
              const r = await fetch(ROOT_PREFIX + 'api/sysdatabase/topup_api.php', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'check_indopay_status', topup_id: ref })
              });
              const d = await r.json();
              const isIuRef = (ref.startsWith('TP-QR-') || (typeof IU !== 'undefined' && IU.ticket && IU.ticket.id === ref));
              if (d && d.paid) {
                const isDirectRef = (d.type === 'DIRECT_PAY' || ref.startsWith('TP-PAY-'));
                trx.status = isDirectRef ? String(d.trx_status || (d.order_result && d.order_result.order_status) || 'PENDING').toUpperCase() : 'BERHASIL';
                if (d.sn) trx.sn = d.sn;
                else if (d.order_result && d.order_result.order_sn) trx.sn = d.order_result.order_sn;
                if (isDirectRef && trx.status === 'PENDING') { changed = true; continue; }
                clearNativePendingTicket(ref);
                if (isIuRef) {
                  localStorage.removeItem('dt17_pending_isiuang_' + ME.username);
                  if (typeof stopIsiUangTimers === 'function') stopIsiUangTimers();
                  const paidIu = (typeof IU !== 'undefined' && IU.ticket && IU.ticket.id === ref) ? IU.ticket : { id: ref, credit_amount: d.credit_amount || trx.harga || 0, unique_amount: d.unique_amount || trx.total_transfer || trx.harga || 0 };
                  if (typeof IU !== 'undefined') IU.ticket = null;
                  if (typeof playIsiUangSuccessTone === 'function') playIsiUangSuccessTone();
                  toast('Pembayaran QRIS masuk ke Saldo PPOB (API 4)!', 'ok');
                  if (typeof announceDepositSound === 'function') announceDepositSound(d.unique_amount || paidIu.unique_amount || paidIu.credit_amount || trx.total_transfer || trx.harga, ref, true);
                  await loadMe();
                  if ((TAB === 'isiuang' || (TAB === 'kasir' && KS.tab === 'qris')) && typeof drawIsiUangPaidScreen === 'function') {
                    drawIsiUangPaidScreen(Object.assign({}, paidIu, { credit_amount: d.credit_amount || paidIu.credit_amount || paidIu.unique_amount }));
                  }
                } else {
                  localStorage.removeItem('dt17_pending_topup_' + ME.username);
                  if (TU.ticket && TU.ticket.id === ref) {
                    clearInterval(TU.poll); clearInterval(TU.timer);
                    TU.ticket = null;
                  }
                  const isActUpd = (d.type === 'AKTIVASI_AKUN' || ref.startsWith('ACT-'));
                  const isBotUpd = (d.type === 'UPGRADE_BOT' || ref.startsWith('BOT-'));
                  if (isActUpd) {
                    ME.verified = true; ME.status = 'active';
                    if (d.new_api_key) ME.api_key = d.new_api_key;
                    toast('Aktivasi Akun Seller VIP berhasil!', 'ok');
                  } else if (isBotUpd) {
                    ME.telebot_unlocked = true;
                    toast('Sistem Bot Telegram VIP berhasil diaktifkan!', 'ok');
                  } else {
                    toast('Topup saldo berhasil diverifikasi!', 'ok');
                    if (typeof announceDepositSound === 'function') announceDepositSound(d.unique_amount || d.credit_amount || trx.total_transfer || trx.harga, ref);
                  }
                  await loadMe();
                  if (isActUpd) await loadCatalog();
                  if (TAB === 'topup') go('home');
                }
                changed = true;
              } else if (d && d.is_failed) {
                trx.status = 'GAGAL';
                if (d.message) trx.sn = d.message;
                clearNativePendingTicket(ref);
                if (isIuRef) {
                  localStorage.removeItem('dt17_pending_isiuang_' + ME.username);
                  if (typeof stopIsiUangTimers === 'function') stopIsiUangTimers();
                  if (typeof IU !== 'undefined' && IU.ticket && IU.ticket.id === ref) IU.ticket = null;
                  toast('Transaksi QRIS dibatalkan atau kedaluwarsa', 'err');
                  if (TAB === 'isiuang' || (TAB === 'kasir' && KS.tab === 'qris')) renderIsiUang();
                } else {
                  if (TU.ticket && TU.ticket.id === ref) {
                    clearInterval(TU.poll); clearInterval(TU.timer);
                    TU.ticket = null;
                    if (TAB === 'topup') renderTopup();
                  }
                  localStorage.removeItem('dt17_pending_topup_' + ME.username);
                  toast('Transaksi topup dibatalkan atau kedaluwarsa', 'err');
                }
                changed = true;
              }
            }
          } else if (ME.api_key) {
            const targetApi = getHistServerKey(trx);
            const r = await fetch(ROOT_PREFIX + 'api.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'X-API-KEY': ME.api_key },
              body: JSON.stringify({ action: 'status', api: targetApi === 'TOPUP' ? 'api1' : targetApi, refid: ref, api_key: ME.api_key })
            });
            const j = await r.json();
            const finalSt = String((j && j.data && j.data.status_trx) || (j && j.trx_status) || '').toUpperCase();
            if (finalSt && finalSt !== 'PENDING' && finalSt !== 'PROSES') {
              trx.status = finalSt;
              if (j.data && j.data.sn) trx.sn = j.data.sn;
              else if (j.sn) trx.sn = j.sn;
              if (j.message) trx.message = j.message;
              toast(`Status ${ref}: ${finalSt}`, finalSt === 'BERHASIL' ? 'ok' : 'err');
              if (typeof playTrxNotifSound === 'function') playTrxNotifSound(false);
    
              await loadMe(true);
    
              document.querySelectorAll('[data-trx-result-ref]').forEach(el => {
                if (el.getAttribute('data-trx-result-ref') === ref) {
                  const wrap = el.closest('.fixed');
                  if (wrap) wrap.remove();
                  showTrxResultModal(trx);
                }
              });
    
              changed = true;
            }
          }
        } catch (e) {}
      }
      _isPendingChecking = false;
      if (changed) {
        if (TAB === 'home') { renderHome(); }
        if (TAB === 'history') { drawHistory(); }
      }
    }
    function setHistDatePreset(p) {
      histDatePreset = p;
      histCustomDate = (p === 'today') ? getTodayWIB() : ((p === 'yesterday') ? getYesterdayWIB() : '');
      const dEl = $('#hDate');
      if (dEl) dEl.value = histCustomDate;
      renderHistory();
    }
    function getFilteredHistList(ignoreStatus = false) {
      const q = ($('#hSearch') ? $('#hSearch').value : '').toLowerCase().trim();
      let list = histFilter === 'PO' ? PO_LIST.map(p => ({
        refid_h2h: p.ref_id, produk_nama: p.nama, kode_produk: p.kode, target: p.target,
        harga: p.harga, status: p.status, sn: p.sn, message: p.message, created_at: p.created_at, is_preorder: true
      })) : HIST.slice();
      const nowMs = Date.now();
      list = list.filter(t => {
        if (histFilter !== 'PO') {
          if (histCustomDate && t.created_at && !String(t.created_at).startsWith(histCustomDate)) return false;
          if (!histCustomDate && (histDatePreset === '7d' || histDatePreset === '30d')) {
            const days = histDatePreset === '7d' ? 7 : 30;
            const ts = Date.parse(String(t.created_at || '').replace(' ', 'T'));
            if (!isNaN(ts) && (nowMs - ts) > days * 86400000) return false;
          }
          if (histServerFilter && getHistServerKey(t) !== histServerFilter) return false;
          if (histTypeFilter === 'topup' && !isHistTopup(t)) return false;
          if (histTypeFilter === 'produk' && isHistTopup(t)) return false;
        }
        if (!ignoreStatus && histFilter !== 'all' && histFilter !== 'PO') {
          const st = String(t.status || '').toUpperCase();
          if (histFilter === 'PENDING') { if (st !== 'PENDING' && st !== 'PROSES') return false; }
          else if (st !== histFilter) return false;
        }
        if (q) {
          const hit = [t.refid_h2h, t.target, t.kode_produk, t.produk_nama, t.sn, t.message].some(x => String(x || '').toLowerCase().includes(q));
          if (!hit) return false;
        }
        return true;
      });
      list.sort((a, b) => String(b.created_at || '').localeCompare(String(a.created_at || '')));
      return list;
    }
    function exportHistCSV() {
      const rows = getFilteredHistList();
      if (!rows.length) return toast('Tidak ada data riwayat untuk diekspor', 'err');
      downloadFile('mutasi-ppob-' + Date.now() + '.csv', toCSV(rows, [
        ['created_at', 'waktu'], ['refid_h2h', 'refid'], [r => getHistServerKey(r).toUpperCase(), 'jalur'],
        ['kode_produk', 'kode_produk'], ['produk_nama', 'produk'], ['target', 'tujuan'],
        ['harga', 'harga'], ['status', 'status'], ['sn', 'sn'], ['message', 'keterangan']
      ]), 'text/csv');
    }
    function getHistDayLabel(dateStr) {
      if (!dateStr) return 'Lainnya';
      const d = new Date(String(dateStr).replace(' ', 'T'));
      if (isNaN(d.getTime())) return 'Lainnya';
      const today = getTodayWIB();
      const yest = getYesterdayWIB();
      const ymd = String(dateStr).slice(0, 10);
      if (ymd === today) return 'Hari Ini';
      if (ymd === yest) return 'Kemarin';
      return d.toLocaleDateString('id-ID', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
    }
    function renderHistory() {
      if (histDatePreset === 'today' && !histCustomDate) histCustomDate = getTodayWIB();
      $('#v-history').innerHTML = `<div class="-mx-4 px-4 pt-4 pb-3 bg-white dark:bg-gray-900 sticky top-0 z-10 shadow-sm border-b border-gray-100 dark:border-gray-800">
        <div class="flex items-center justify-between gap-2 mb-2.5">
          <div class="flex items-center gap-2.5"><button onclick="go('home')" class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-300"><i class="fa-solid fa-arrow-left text-xs"></i></button><h2 class="font-bold text-base text-gray-800 dark:text-white">Mutasi &amp; Riwayat</h2></div>
          <div class="flex gap-1.5">
            <button onclick="exportHistCSV()" class="text-[10px] bg-purple-50 dark:bg-purple-900/30 text-purple-600 px-2.5 py-1.5 rounded-xl font-bold"><i class="fas fa-file-export mr-1"></i>CSV</button>
            <button onclick="loadUserHistoryData().then(()=>checkPendingTransactionsStatus()).then(()=>{drawHistory();toast('Riwayat diperbarui','ok')})" class="text-[10px] bg-blue-50 dark:bg-blue-900/30 text-blue-600 px-2.5 py-1.5 rounded-xl font-bold"><i class="fas fa-rotate mr-1"></i>Muat</button>
          </div>
        </div>
        <div id="histStatsWrap" class="grid grid-cols-4 gap-1.5 mb-2"></div>
        <div id="histCashBar" class="rounded-xl bg-slate-900 text-white px-3 py-1.5 text-[10px] flex justify-between items-center mb-2.5"></div>
        <div class="flex gap-1.5 overflow-x-auto no-scrollbar pb-1">
          <button class="chip !py-1 !text-[10px] ${histFilter === 'all' && histTypeFilter === 'all' ? 'on' : ''}" onclick="histFilter='all';histTypeFilter='all';renderHistory()">Semua</button>
          <button class="chip !py-1 !text-[10px] ${histTypeFilter === 'produk' && histFilter !== 'PO' ? 'on' : ''}" onclick="histFilter='all';histTypeFilter='produk';renderHistory()">Produk</button>
          <button class="chip !py-1 !text-[10px] ${histTypeFilter === 'topup' && histFilter !== 'PO' ? 'on' : ''}" onclick="histFilter='all';histTypeFilter='topup';renderHistory()">Topup</button>
          <button class="chip !py-1 !text-[10px] ${histFilter === 'BERHASIL' ? 'on' : ''}" onclick="histFilter='BERHASIL';histTypeFilter='all';renderHistory()">Berhasil</button>
          <button class="chip !py-1 !text-[10px] ${histFilter === 'PENDING' ? 'on' : ''}" onclick="histFilter='PENDING';histTypeFilter='all';renderHistory()">Diproses</button>
          <button class="chip !py-1 !text-[10px] ${histFilter === 'GAGAL' ? 'on' : ''}" onclick="histFilter='GAGAL';histTypeFilter='all';renderHistory()">Gagal</button>
          <button class="chip !py-1 !text-[10px] ${histFilter === 'PO' ? 'on' : ''}" onclick="histFilter='PO';histTypeFilter='all';renderHistory()">Pre-Order</button>
        </div>
        <div class="flex gap-1.5 overflow-x-auto no-scrollbar py-1">
          <button class="chip !py-0.5 !px-2.5 !text-[9.5px] ${histDatePreset === 'today' ? 'on' : ''}" onclick="setHistDatePreset('today')">Hari Ini</button>
          <button class="chip !py-0.5 !px-2.5 !text-[9.5px] ${histDatePreset === 'yesterday' ? 'on' : ''}" onclick="setHistDatePreset('yesterday')">Kemarin</button>
          <button class="chip !py-0.5 !px-2.5 !text-[9.5px] ${histDatePreset === '7d' ? 'on' : ''}" onclick="setHistDatePreset('7d')">7 Hari</button>
          <button class="chip !py-0.5 !px-2.5 !text-[9.5px] ${histDatePreset === '30d' ? 'on' : ''}" onclick="setHistDatePreset('30d')">30 Hari</button>
          <button class="chip !py-0.5 !px-2.5 !text-[9.5px] ${histDatePreset === 'all' ? 'on' : ''}" onclick="setHistDatePreset('all')">Semua Tgl</button>
        </div>
        <div class="grid grid-cols-12 gap-1.5 mt-1.5">
          <input id="hSearch" class="inp col-span-6 !py-1.5 !px-2.5 !text-[11px]" placeholder="🔍 Tujuan / RefID / SN..." oninput="drawHistory()">
          <input id="hDate" type="date" value="${esc(histCustomDate)}" class="inp col-span-3 !py-1.5 !px-1.5 !text-[10px]" onchange="histCustomDate=this.value;histDatePreset=this.value?'custom':'all';drawHistory()">
          <select id="hSrv" class="inp col-span-3 !py-1.5 !px-1.5 !text-[10px]" onchange="histServerFilter=this.value;drawHistory()">
            <option value="" ${histServerFilter===''?'selected':''}>All Jalur</option>
            <option value="api1" ${histServerFilter==='api1'?'selected':''}>API 1</option>
            <option value="api2" ${histServerFilter==='api2'?'selected':''}>API 2</option>
            <option value="api4" ${histServerFilter==='api4'?'selected':''}>API 4</option>
            <option value="TOPUP" ${histServerFilter==='TOPUP'?'selected':''}>Topup</option>
          </select>
        </div>
      </div>
      <div id="hList" class="mt-3 space-y-3"></div>`;
      loadUserHistoryData().then(drawHistory);
    }
    async function quickSyncHistRow(ref, btn) {
      if (!ME || !ME.api_key) return toast('API Key belum aktif', 'err');
      const t = HIST.find(x => String(x.refid_h2h) === String(ref));
      if (!t) return;
      busy(btn, true, '');
      try {
        const apiTarget = getHistServerKey(t);
        const r = await fetch(ROOT_PREFIX + 'api.php', {
          method: 'POST', headers: { 'Content-Type': 'application/json', 'X-API-KEY': ME.api_key },
          body: JSON.stringify({ action: 'status', api: apiTarget === 'TOPUP' ? 'api1' : apiTarget, refid: ref, api_key: ME.api_key })
        });
        const j = await r.json();
        await loadUserHistoryData(); await loadMe(true); drawHistory();
    
        toast((j && j.message) || 'Status dicek', 'ok');
      } catch (e) { toast('Gagal cek status', 'err'); }
      finally { busy(btn, false); }
    }
    function drawHistory() {
      const L = $('#hList');
      if (!L) return;
      const base = getFilteredHistList(true);
      const list = getFilteredHistList(false);
      let cOk = 0, cPend = 0, cFail = 0, sumBelanja = 0, sumTopup = 0;
      base.forEach(t => {
        const st = String(t.status || '').toUpperCase();
        const h = Number(t.harga || 0);
        if (st === 'BERHASIL') { cOk++; if (isHistTopup(t)) sumTopup += h; else sumBelanja += h; }
        else if (st === 'GAGAL') cFail++;
        else cPend++;
      });
      const sw = $('#histStatsWrap');
      if (sw) sw.innerHTML = `
        <button onclick="histFilter='all';drawHistory()" class="p-1.5 rounded-xl bg-blue-50 dark:bg-blue-950/40 border border-blue-100 text-center"><b class="block text-xs text-blue-700">${base.length}</b><span class="text-[8.5px] font-bold text-gray-500 uppercase">Total</span></button>
        <button onclick="histFilter='BERHASIL';drawHistory()" class="p-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-100 text-center"><b class="block text-xs text-emerald-700">${cOk}</b><span class="text-[8.5px] font-bold text-gray-500 uppercase">Sukses</span></button>
        <button onclick="histFilter='PENDING';drawHistory()" class="p-1.5 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-100 text-center"><b class="block text-xs text-amber-700">${cPend}</b><span class="text-[8.5px] font-bold text-gray-500 uppercase">Proses</span></button>
        <button onclick="histFilter='GAGAL';drawHistory()" class="p-1.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-100 text-center"><b class="block text-xs text-rose-700">${cFail}</b><span class="text-[8.5px] font-bold text-gray-500 uppercase">Gagal</span></button>`;
      const cb = $('#histCashBar');
      if (cb) cb.innerHTML = `<span>Belanja: <b class="text-emerald-400">${rp(sumBelanja)}</b></span><span>Topup: <b class="text-amber-300">${rp(sumTopup)}</b></span>`;
    
      if (!list.length) {
        L.innerHTML = `<div class="text-center py-8 bg-white dark:bg-gray-900 rounded-2xl border border-dashed border-gray-200 dark:border-gray-700"><p class="text-xs text-gray-400">Tidak ada transaksi pada filter ini.</p>${histDatePreset !== 'all' ? `<button onclick="setHistDatePreset('all')" class="btn btn-o !py-1.5 !px-3 text-[11px] mt-3">Tampilkan Semua Tanggal</button>` : ''}</div>`;
        return;
      }
      const groups = {};
      list.forEach(t => { const lbl = getHistDayLabel(t.created_at); (groups[lbl] = groups[lbl] || []).push(t); });
      L.innerHTML = Object.entries(groups).map(([dayLbl, items]) => {
        const dayOk = items.filter(x => String(x.status || '').toUpperCase() === 'BERHASIL').reduce((s, x) => s + Number(x.harga || 0), 0);
        return `<div><div class="flex justify-between items-center px-1 mb-1.5 text-[10px] font-extrabold text-blue-700 dark:text-blue-400"><span>${esc(dayLbl)} (${items.length})</span><span class="font-mono text-gray-400">Sukses: ${rp(dayOk)}</span></div><div class="space-y-2">${items.map(t => {
          const isTop = isHistTopup(t);
          const isPay = isHistPayTicket(t);
          const st = String(t.status || 'PENDING').toUpperCase();
          const isOk = st === 'BERHASIL';
          const isFail = st === 'GAGAL';
          const isPend = !isOk && !isFail;
          const bc = isOk ? 'text-green-600 bg-green-50 border-green-100' : (isFail ? 'text-red-500 bg-red-50 border-red-100' : 'text-orange-500 bg-orange-50 border-orange-100');
          const snTxt = (t.sn && t.sn !== '-' && t.sn !== 'Transaksi Diproses') ? String(t.sn) : '';
          return `<div onclick="openTrxDetail('${esc(t.refid_h2h)}')" class="cursor-pointer w-full bg-white dark:bg-gray-900 p-3 rounded-2xl border-l-4 ${isOk ? 'border-l-emerald-500' : (isFail ? 'border-l-rose-500' : 'border-l-amber-500')} border border-gray-100 dark:border-gray-800 shadow-xs active:scale-[.99] transition">
            <div class="flex items-center justify-between gap-2">
              <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 ${isTop ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600'}"><i class="fas ${isTop ? 'fa-wallet' : 'fa-bolt'} text-xs"></i></div>
                <div class="min-w-0">
                  <div class="font-bold text-xs text-gray-800 dark:text-white truncate">${esc(t.produk_nama || t.kode_produk)}</div>
                  <div class="text-[10px] text-gray-400 truncate">${esc(t.target || '-')} · ${esc(String(t.created_at || '').slice(11, 16) || '-')} · <span class="font-mono">${esc(getHistServerKey(t).toUpperCase())}</span></div>
                </div>
              </div>
              <div class="text-right shrink-0">
                <div class="font-extrabold text-xs ${isFail ? 'text-gray-400 line-through' : (isTop ? 'text-green-600' : 'text-gray-800 dark:text-white')}">${isTop ? '+' : '-'}${rp(t.harga || 0)}</div>
                <div class="flex items-center justify-end gap-1 mt-1">
                  <span class="px-1.5 py-0.5 rounded-md text-[8.5px] font-bold border ${bc}">${esc(st)}</span>
                  ${isPend && isPay ? `<button onclick="event.stopPropagation();reopenPendingPaymentTicket('${esc(t.refid_h2h)}')" class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-200 grid place-items-center text-[10px]" title="Buka Pembayaran"><i class="fas fa-qrcode"></i></button>` : ''}
                  ${isPend && !isPay && !t.is_preorder ? `<button onclick="event.stopPropagation();quickSyncHistRow('${esc(t.refid_h2h)}',this)" class="w-6 h-6 rounded-lg bg-amber-50 text-amber-600 border border-amber-200 grid place-items-center text-[10px]" title="Cek Status"><i class="fas fa-rotate"></i></button>` : ''}
                  ${isOk ? `<button onclick="event.stopPropagation();openReceiptByRef('${esc(t.refid_h2h)}')" class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 border border-blue-200 grid place-items-center text-[10px]" title="Cetak Struk"><i class="fas fa-print"></i></button>` : ''}
                </div>
              </div>
            </div>
            ${snTxt ? `<div class="mt-2 pt-1.5 border-t border-dashed border-gray-100 dark:border-gray-800 flex items-center justify-between gap-2 text-[10px]"><span class="font-mono text-emerald-700 dark:text-emerald-400 truncate">SN: ${esc(snTxt)}</span><button onclick="event.stopPropagation();copyText(this.dataset.sn)" data-sn="${esc(snTxt)}" class="px-2 py-0.5 rounded bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 font-bold shrink-0"><i class="fas fa-copy"></i></button></div>` : ''}
          </div>`;
        }).join('')}</div></div>`;
      }).join('');
    }
    function openReceiptByRef(refid) {
      const t = HIST.find(x => String(x.refid_h2h) === String(refid));
      if (t) openReceipt(t);
    }
    function reopenPendingPaymentTicket(refid) {
      closeTop();
      if (!ME) return;
      const t = HIST.find(x => String(x.refid_h2h) === String(refid));
      if (String(refid).startsWith('TP-QR-')) {
        try {
          const savedIu = JSON.parse(localStorage.getItem('dt17_pending_isiuang_' + ME.username) || 'null');
          if (savedIu && savedIu.id === refid) IU.ticket = savedIu;
        } catch (e) {}
        if ((!IU.ticket || IU.ticket.id !== refid) && t) {
          const finalAmt = parseInt(t.total_transfer || t.harga || 0, 10);
          IU.ticket = { id: refid, type: 'ISI_UANG', amount: finalAmt, unique_amount: finalAmt, credit_amount: finalAmt, admin_fee: 0, method: 'qris', wallet: 'ppob', time: t.created_at ? Date.parse(String(t.created_at).replace(' ', 'T')) : Date.now(), username: ME.username };
        }
        go('isiuang');
        return;
      }
    
      if (String(refid).startsWith('TP1_') || (t && t.kode_produk === 'TOPUP_DEDICATED')) {
        TU.wallet = 'akrab';
        go('topup');
        return;
      }
      let ticket = null;
      try {
        const saved = JSON.parse(localStorage.getItem('dt17_pending_topup_' + ME.username) || 'null');
        if (saved && (saved.id === refid || saved.refid_h2h === refid)) ticket = saved;
      } catch (e) {}
      if (!ticket && t) {
        const isBot = (t.kode_produk === 'UPGRADE_BOT' || String(refid).startsWith('BOT-'));
        const isAct = (t.kode_produk === 'AKTIVASI_SELLER' || String(refid).startsWith('ACT-'));
        const finalAmt = parseInt(t.total_transfer || t.harga || 0, 10);
        const baseAmt = isBot ? 180000 : (isAct ? 280000 : finalAmt);
        ticket = { id: refid, type: isBot ? 'UPGRADE_BOT' : (isAct ? 'AKTIVASI_AKUN' : 'TOPUP'), amount: baseAmt, unique_amount: finalAmt, credit_amount: (isBot || isAct) ? 0 : baseAmt, admin_fee: Math.max(0, finalAmt - baseAmt), method: 'qris', wallet: t.wallet_used || 'akrab', time: t.created_at ? Date.parse(String(t.created_at).replace(' ', 'T')) : Date.now(), username: ME.username };
      }
      if (ticket) {
        localStorage.setItem('dt17_pending_topup_' + ME.username, JSON.stringify(ticket));
        TU.wallet = ticket.wallet || 'akrab';
        TU.ticket = ticket;
        go('topup');
        drawRegularTicket();
      } else {
        toast('Tiket pembayaran tidak ditemukan atau sudah selesai', 'err');
      }
    }
    function repeatTrxOrder(kode, target, srv = '') {
      closeTop();
      const kUp = String(kode || '').toUpperCase();
      const sLow = String(srv || '').toLowerCase();
      const hit = (sLow ? CAT.find(i => i.kode === kUp && i.server === sLow) : null) || CAT.find(i => i.kode === kUp);
      if (!hit) {
        if (kUp.startsWith('XLPR') || kUp.includes('FMX')) return openPromoFmxScreen(target || '');
        return toast('Produk tidak ditemukan di katalog saat ini', 'err');
      }
      PRE = target || '';
      openCategory(hit.kategori);
      if (PS) { PS.group = hit.produk; renderProd(); }
    }
    function downloadReceiptTxt(refid) {
      const t = HIST.find(x => String(x.refid_h2h) === String(refid));
      if (!t) return;
      const txt = receiptLines(t, cachedCustomPrices[refid] || Number(t.harga || 0)).map(l => l.t).join('\r\n');
      downloadFile('Struk-' + refid + '.txt', txt, 'text/plain');
    }
    function openTrxDetail(refid) {
      const t = HIST.find(x => String(x.refid_h2h) === String(refid)) || PO_LIST.find(x => String(x.ref_id) === String(refid));
      if (!t) return;
      const ref = t.refid_h2h || t.ref_id;
      const st = String(t.status || 'PENDING').toUpperCase();
      const isPending = (st === 'PENDING' || st === 'PROSES');
      const isPo = !!t.is_preorder || String(ref).startsWith('PO_') || String(ref).startsWith('PO-');
      const isPay = isHistPayTicket(t);
      const isTop = isHistTopup(t);
      let snHtml = '';
      const rawSn = String(t.sn || t.message || '').trim();
      if (rawSn && rawSn !== '-' && (String(t.kode_produk || '').toUpperCase().startsWith('PLN') || rawSn.includes('/')) && rawSn.split('/').length >= 4) {
        const snIdx = rawSn.search(/SN\s*[:.]\s*/i);
        const cleanPln = snIdx >= 0 ? rawSn.slice(snIdx).replace(/^SN\s*[:.]\s*/i, '').trim() : rawSn;
        const parts = cleanPln.split('/');
        const tokMatch = parts[0].match(/(\d{4}(?:-\d{4}){4}|\d{20})/);
        const tok = tokMatch ? tokMatch[1] : parts[0].replace(/[^0-9-]/g, '').trim();
        const kwhTxt = (parts[4] || '-').replace(/\.\s*Saldo\s*@.*$/i, '').replace(/\.$/, '').trim() || '-';
        snHtml = `<div class="mt-3 p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-xs"><div class="text-[10px] font-extrabold text-amber-700 uppercase mb-1.5"><i class="fas fa-bolt mr-1"></i>Token Listrik PLN</div><div class="p-2.5 rounded-xl bg-amber-100/80 border border-amber-300 flex items-center justify-between gap-2 mb-2"><span class="font-mono text-base font-black text-amber-900 tracking-wider">${esc(tok)}</span><button class="btn btn-p !py-1.5 !px-2.5 text-[10px]" onclick="copyText('${esc(tok.replace(/-/g, ''))}')">Salin</button></div><div class="grid grid-cols-2 gap-1 text-[10.5px] text-amber-900"><div>Nama: <b>${esc(parts[1] || '-')}</b></div><div>Tarif: <b>${esc(parts[2] || '-')}</b></div><div>Daya: <b>${esc(parts[3] || '-')}</b></div><div>kWh: <b>${esc(kwhTxt)}</b></div></div></div>`;
      } else if (rawSn && rawSn !== '-') {
    
        snHtml = `<div class="snbox mt-3 text-xs"><div class="font-bold uppercase text-[10px]">SN / Keterangan</div><div class="font-bold mt-1">${esc(rawSn)}</div><button class="btn btn-p w-full mt-2 !py-2 text-xs" data-sn="${esc(rawSn)}" onclick="copyText(this.dataset.sn)">Salin SN</button></div>`;
      }
      const m = modal(`<div class="text-center mb-4">
          <h3 class="font-black text-xl">Detail Transaksi</h3>
          <span class="badge mt-1.5 ${st === 'BERHASIL' ? 'b-ok' : (st === 'GAGAL' ? 'b-no' : 'b-wa')}">${esc(st)}</span>
        </div>
        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 text-xs space-y-2">
          <div class="flex justify-between"><span class="text-slate-500">RefID</span><b class="font-mono">${esc(ref)}</b></div>
          <div class="flex justify-between gap-2"><span class="text-slate-500">Produk</span><b class="text-right">${esc(t.produk_nama || t.nama || t.kode_produk || t.kode)}</b></div>
          <div class="flex justify-between"><span class="text-slate-500">Tujuan</span><b class="font-mono">${esc(t.target || '-')}</b></div>
          <div class="flex justify-between"><span class="text-slate-500">Jalur</span><span class="font-bold uppercase">${esc(getHistServerKey(t))}</span></div>
          <div class="flex justify-between"><span class="text-slate-500">Waktu</span><span>${esc(t.created_at || '-')}</span></div>
          <div class="flex justify-between border-t pt-2"><span class="text-slate-500">Total</span><b class="text-base text-blue-600">${rp(t.harga || 0)}</b></div>
        </div>
        ${snHtml}
        <div class="space-y-2 mt-4">
          ${isPending && isPay ? `<button class="btn btn-p w-full !py-2.5 text-xs" onclick="reopenPendingPaymentTicket('${esc(ref)}')"><i class="fas fa-qrcode"></i> Buka Layar Pembayaran (QRIS/Transfer)</button>` : ''}
          <div class="flex gap-2 flex-wrap">
            ${isPending && isPo ? `<button id="dtCancelPo" class="btn btn-r flex-1 !py-2.5 text-xs">Batalkan PO</button>` : ''}
            ${isPending && !isPo ? `<button id="dtSyncBtn" class="btn btn-o flex-1 !py-2.5 text-xs">🔄 Cek Status</button>` : ''}
            ${st === 'BERHASIL' ? `<button id="dtRcBtn" class="btn btn-p flex-1 !py-2.5 text-xs">🧾 Cetak / Gambar</button><button class="btn btn-g flex-1 !py-2.5 text-xs" onclick="downloadReceiptTxt('${esc(ref)}')">⬇️ .TXT</button>` : ''}
          </div>
          ${(!isTop && !isPay && t.kode_produk) ? `<button class="btn btn-o w-full !py-2 text-xs" onclick="repeatTrxOrder('${esc(t.kode_produk)}','${esc(t.target || '')}','${esc(getHistServerKey(t))}')"><i class="fas fa-rotate"></i> Ulangi Transaksi Ini</button>` : ''}
          <div class="flex gap-2">
            <button class="btn btn-g flex-1 !py-2 text-xs" onclick="openAdminCs()"><i class="fab fa-telegram-plane text-sky-500"></i> Lapor CS</button>
            <button class="btn btn-g flex-1 !py-2 text-xs" onclick="closeTop()">Tutup</button>
          </div>
        </div>`);
    
      if ($('#dtRcBtn', m)) $('#dtRcBtn', m).onclick = () => { m.remove(); openReceipt(Object.assign({}, t, { refid_h2h: ref })); };
      if ($('#dtSyncBtn', m)) {
        $('#dtSyncBtn', m).onclick = async function() {
          busy(this, true, 'Cek...');
          await checkPendingTransactionsStatus();
          await loadUserHistoryData();
          await loadMe(true);
    
          m.remove();
          drawHistory();
          toast('Status transaksi telah diperiksa', 'ok');
        };
      }
      if ($('#dtCancelPo', m)) {
        $('#dtCancelPo', m).onclick = async function() {
          if (!confirm('Batalkan Pre-Order ini?')) return;
          busy(this, true, 'Batal...');
          try {
            const res = await fetch(ROOT_PREFIX + 'api/preorder.php', {
              method: 'POST', headers: { 'Content-Type': 'application/json', 'X-API-KEY': ME.api_key || '' },
              body: JSON.stringify({ action: 'cancel', ref_id: ref, username: ME.username, session_token: ME.session_token, api_key: ME.api_key || '' })
            });
            const j = await res.json();
            toast(j.message || 'Pre-Order dibatalkan', j.status ? 'ok' : 'err');
            await Promise.all([loadUserHistoryData(), loadMe()]); m.remove(); drawHistory();
    
          } catch (e) { toast('Gagal membatalkan PO', 'err'); busy(this, false); }
        };
      }
    }
    function _thCenter(txt, w) {
      if (!txt) return '';
      return String(txt).split('\n').map(l => {
        const chunks = []; let rem = l;
        if (!rem) return '';
        while (rem.length > 0) { const c = rem.slice(0, w); rem = rem.slice(w); chunks.push(' '.repeat(Math.max(0, Math.floor((w - c.length) / 2))) + c); }
        return chunks.join('\n');
      }).join('\n');
    }
    function _thLR(l, r, w) {
      l = String(l); r = String(r);
      const maxL = w - r.length - 1;
      if (l.length <= maxL) return l + ' '.repeat(Math.max(1, w - l.length - r.length)) + r;
      return l.slice(0, Math.max(1, maxL)) + ' ' + r;
    }
    function wrapReceipt(t, n = 32) { const o = []; String(t).split('\n').forEach(l => { while (l.length > n) { o.push(l.slice(0, n)); l = l.slice(n); } o.push(l); }); return o; }
    function escpos(lines) {
      const enc = new TextEncoder(), parts = [new Uint8Array([0x1B, 0x40])];
      lines.forEach(l => { parts.push(new Uint8Array([0x1B, 0x61, l.c ? 1 : 0, 0x1B, 0x45, l.b ? 1 : 0])); parts.push(enc.encode(l.t + '\n')); });
      parts.push(new Uint8Array([0x0A, 0x0A, 0x0A, 0x1D, 0x56, 0x42, 0x00]));
      const len = parts.reduce((a, p) => a + p.length, 0), out = new Uint8Array(len); let o = 0; parts.forEach(p => { out.set(p, o); o += p.length; });
      let s = ''; for (let i = 0; i < out.length; i += 0x8000) s += String.fromCharCode.apply(null, out.subarray(i, i + 0x8000));
      return btoa(s);
    }
    function receiptLines(t, harga) {
      const w = printerSettings.paperSize === '80' ? 48 : 32;
      const bar = '-'.repeat(w);
      const L = [{ t: (printerSettings.storeName || APP_NAME).toUpperCase(), c: 1, b: 1 }];
      if (printerSettings.address) wrapReceipt(printerSettings.address, w).forEach(x => L.push({ t: x, c: 1 }));
      L.push({ t: bar });
      const kv = (k, v) => wrapReceipt(k + ': ' + v, w).forEach(x => L.push({ t: x }));
      kv('Waktu', t.created_at || '-'); kv('No.Ref', t.refid_h2h || '-'); kv('Produk', t.produk_nama || t.kode_produk || '-'); kv('Tujuan', t.target || '-');
      if (t.sn && t.sn !== '-') kv('SN/Ref', t.sn);
      L.push({ t: bar }, { t: _thLR('TOTAL', rp(harga), w), b: 1 }, { t: 'Status: ' + (t.status || 'BERHASIL') }, { t: bar });
      if (printerSettings.footer) wrapReceipt(printerSettings.footer, w).forEach(x => L.push({ t: x, c: 1 }));
      L.push({ t: '' });
      return L;
    }
    function openPrinterSettingsModal() {
      const m = modal(`<h3 class="font-black text-lg mb-1"><i class="fas fa-print text-blue-600 mr-1.5"></i>Pengaturan Printer Thermal</h3>
        <p class="text-xs text-gray-500 mb-3">Konfigurasi ini tersinkronisasi dengan konsol utama.</p>
        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 mb-3 overflow-x-auto"><pre id="psPrev" class="font-mono text-[10px] font-bold text-slate-900 whitespace-pre leading-tight"></pre></div>
        <div class="space-y-2.5 text-xs">
          <div><label class="font-bold text-gray-500 block mb-1">Nama Toko (Header)</label><input id="psName" class="inp !py-2" value="${esc(printerSettings.storeName)}"></div>
          <div><label class="font-bold text-gray-500 block mb-1">Alamat / Info</label><input id="psAddr" class="inp !py-2" value="${esc(printerSettings.address)}"></div>
          <div><label class="font-bold text-gray-500 block mb-1">Pesan Footer</label><input id="psFoot" class="inp !py-2" value="${esc(printerSettings.footer)}"></div>
          <div class="grid grid-cols-2 gap-2">
            <div><label class="font-bold text-gray-500 block mb-1">Ukuran Kertas</label><select id="psPaper" class="inp !py-2"><option value="58" ${printerSettings.paperSize==='58'?'selected':''}>58mm (Standar)</option><option value="80" ${printerSettings.paperSize==='80'?'selected':''}>80mm (Lebar)</option></select></div>
            <div><label class="font-bold text-gray-500 block mb-1">Markup Default (Rp)</label><input id="psMark" type="number" class="inp !py-2 font-bold" value="${parseInt(printerSettings.markup || 0, 10)}"></div>
          </div>
        </div>
        <div class="flex gap-2 mt-4"><button class="btn btn-g flex-1 text-xs" onclick="closeTop()">Batal</button><button id="psSave" class="btn btn-p flex-1 text-xs">Simpan Pengaturan</button></div>`);
      const drawPrev = () => {
        const w = $('#psPaper', m).value === '80' ? 48 : 32;
        const bar = '-'.repeat(w);
        const mk = parseInt($('#psMark', m).value || '0', 10);
        const pr = Math.ceil((25000 + mk) / 500) * 500;
        const lines = [_thCenter(($('#psName', m).value || APP_NAME).toUpperCase(), w), _thCenter($('#psAddr', m).value || '', w), bar, _thLR('No.Ref', 'TRX-PREVIEW', w), _thLR('Produk', rp(pr), w), 'Tujuan: 087812345678', 'SN    : 9876543210', bar, _thLR('TOTAL', rp(pr), w), bar, _thCenter($('#psFoot', m).value || '', w)].filter(Boolean);
        $('#psPrev', m).textContent = lines.join('\n');
      };
      ['psName','psAddr','psFoot','psPaper','psMark'].forEach(id => { $('#' + id, m).oninput = drawPrev; $('#' + id, m).onchange = drawPrev; });
      drawPrev();
      $('#psSave', m).onclick = () => {
        printerSettings = { storeName: $('#psName', m).value.trim() || APP_NAME, address: $('#psAddr', m).value.trim(), footer: $('#psFoot', m).value.trim(), paperSize: $('#psPaper', m).value, markup: parseInt($('#psMark', m).value || '0', 10) };
        localStorage.setItem('dt17_printer_settings', JSON.stringify(printerSettings));
        localStorage.setItem('printerSettings_v1', JSON.stringify(printerSettings));
        toast('Pengaturan printer thermal disimpan!', 'ok');
        m.remove();
      };
    }
    function openReceipt(t) {
      const ref = t.refid_h2h || t.ref_id || 'TRX';
      const defPrice = cachedCustomPrices[ref] || (Math.ceil((Number(t.harga || 0) + Number(printerSettings.markup || 0)) / 500) * 500);
      const m = modal(`<h3 class="font-bold text-lg">🧾 Struk Thermal &amp; Kasir</h3><p class="text-xs text-gray-500">Sesuaikan harga jual sebelum cetak atau bagikan gambar.</p>
        <div id="rcCardWrap" class="bg-white border border-slate-200 rounded-2xl p-4 mt-3 overflow-x-auto"><pre class="text-[11px] font-bold text-black whitespace-pre font-mono leading-snug" id="rcPre"></pre></div>
        <label class="text-xs font-semibold text-gray-500 mt-3 block">Harga Jual ke Pembeli (Rp)</label>
        <input id="rcHarga" class="inp mt-1 font-bold" inputmode="numeric" value="${defPrice}">
        <div class="grid grid-cols-2 gap-2 mt-3">
          <button id="rcPrint" class="btn btn-p text-xs">🖨️ Print RawBT</button>
          <button id="rcImg" class="btn btn-o text-xs">🖼️ Bagikan Gambar</button>
        </div>
        <div class="grid grid-cols-2 gap-2 mt-2">
          <button id="rcWa" class="btn btn-g text-xs">💬 Teks WA</button>
          <button id="rcSave" class="btn btn-g text-xs">💾 Simpan Kasir</button>
        </div>
        <button class="btn btn-g w-full mt-2 text-xs" onclick="closeTop()">Tutup</button>`);
      const val = () => parseInt(($('#rcHarga', m).value || '').replace(/\D/g, ''), 10) || 0;
      const draw = () => { $('#rcPre', m).textContent = receiptLines(t, val()).map(l => l.t).join('\n'); };
      $('#rcHarga', m).oninput = draw;
      draw();
      $('#rcPrint', m).onclick = () => { location.href = 'rawbt:base64,' + escpos(receiptLines(t, val())); };
      $('#rcWa', m).onclick = () => window.open('https://wa.me/?text=' + encodeURIComponent($('#rcPre', m).textContent), '_blank');
      $('#rcSave', m).onclick = () => {
        cachedCustomPrices[ref] = val();
        localStorage.setItem('dt17_kasir_prices', JSON.stringify(cachedCustomPrices));
        toast('Harga jual tersimpan di rekap kasir!', 'ok');
      };
      $('#rcImg', m).onclick = async function() {
        if (typeof html2canvas === 'undefined') return toast('Library gambar belum termuat', 'err');
        busy(this, true, 'Proses...');
        try {
          const canvas = await html2canvas($('#rcCardWrap', m), { scale: 2, backgroundColor: '#ffffff', useCORS: true });
          if (window.AndroidShare && typeof window.AndroidShare.shareBase64 === 'function') {
            window.AndroidShare.shareBase64(canvas.toDataURL('image/jpeg', 0.95));
            return;
          }
          const fname = 'Struk_' + ref + '.jpg';
          const blob = await new Promise(r => canvas.toBlob(r, 'image/jpeg', 0.95));
          const file = new File([blob], fname, { type: 'image/jpeg' });
          if (navigator.canShare && navigator.canShare({ files: [file] })) {
            await navigator.share({ files: [file], title: 'Struk ' + ref });
          } else {
            const a = document.createElement('a'); a.download = fname; a.href = canvas.toDataURL('image/jpeg', 0.95); document.body.appendChild(a); a.click(); a.remove();
            toast('Gambar struk tersimpan ke perangkat!', 'ok');
          }
        } catch (e) { if (e && e.name !== 'AbortError') toast('Gagal membuat gambar struk', 'err'); }
        finally { busy(this, false); }
      };
    }
    
    let TU = { wallet: 'akrab', method: 'qris', ticket: null, timer: null, poll: null };
    function calcFlexFeeClient(amount, feeSpec) {
      const amt = Math.max(0, parseInt(amount || 0, 10));
      const raw = String(feeSpec || '0').trim().replace(',', '.');
      if (!raw || raw === '0' || raw === '0%' || amt <= 0) return 0;
      if (raw.endsWith('%')) {
        const pct = parseFloat(raw.slice(0, -1));
        return (!isNaN(pct) && pct > 0) ? Math.ceil(amt * (pct / 100)) : 0;
      }
      const n = parseInt(raw.replace(/\D/g, ''), 10) || 0;
      return Math.max(0, n);
    }
    function formatFeeBadge(feeSpec) {
      const raw = String(feeSpec || '0').trim().replace(',', '.');
      if (!raw || raw === '0' || raw === '0%') return 'Gratis';
      if (raw.endsWith('%')) return 'Fee ' + raw.replace('.', ',');
      const n = parseInt(raw.replace(/\D/g, ''), 10) || 0;
      return n > 0 ? ('Fee +' + rp(n)) : 'Gratis';
    }
    function getSelectedTopupMethodObj() {
      if (!PAYMENT_METHODS) return null;
      return PAYMENT_METHODS[TU.method] || null;
    }
    function calculateAdminFeeClient(amount) {
      const mObj = getSelectedTopupMethodObj();
      return calcFlexFeeClient(amount, mObj ? (mObj.fee || '0') : '0');
    }
    function updateTopupBreakdownUI() {
      const inp = $('#tuNom');
      const box = $('#tuFeeBox');
      if (!inp || !box) return;
      const v = parseInt((inp.value || '').replace(/\D/g, ''), 10) || 0;
      if (v <= 0) { box.classList.add('hidden'); return; }
      const mObj = getSelectedTopupMethodObj();
      const fee = calcFlexFeeClient(v, mObj ? (mObj.fee || '0') : '0');
      box.classList.remove('hidden');
      box.innerHTML = `<div class="flex justify-between"><span>Nominal Saldo</span><b>${rp(v)}</b></div><div class="flex justify-between"><span>Biaya Admin (${esc(formatFeeBadge(mObj ? mObj.fee : '0'))})</span><b class="text-amber-600">${fee > 0 ? '+' + rp(fee) : 'Gratis'}</b></div><div class="flex justify-between border-t border-blue-200 pt-1 text-blue-700 font-black"><span>Estimasi Bayar</span><span>${rp(v + fee)} (+ kode unik)</span></div><div class="flex justify-between text-[10px] text-emerald-700"><span>Saldo Masuk</span><b>${rp(v)} (+ kode unik)</b></div>`;
    }
    function getLocalQrisDataUrl() {
      const cnv = $('#qrBox canvas');
      if (cnv && typeof cnv.toDataURL === 'function') {
        try { return cnv.toDataURL('image/png'); } catch (e) {}
      }
      const im = $('#qrBox img');
      if (im && im.src) return im.src;
      return '';
    }
    function parseEmvcoTlv(str) {
      const map = {};
      const s = String(str || '').trim();
      let i = 0;
      while (i + 4 <= s.length) {
        const tag = s.slice(i, i + 2);
        const len = parseInt(s.slice(i + 2, i + 4), 10);
        if (isNaN(len) || len < 0 || i + 4 + len > s.length) break;
        map[tag] = s.slice(i + 4, i + 4 + len);
        i += 4 + len;
      }
      return map;
    }
    function parseEmvcoQrisMeta(qrisStr, fallbackName = '') {
      const top = parseEmvcoTlv(qrisStr);
      let nmid = '';
      let acquirer = '';
      let terminal = 'A01';
      if (top['51']) {
        const t51 = parseEmvcoTlv(top['51']);
        if (t51['02']) nmid = t51['02'].trim();
        if (t51['01']) acquirer = String(t51['01']).replace(/[^0-9]/g, '').slice(0, 8);
      }
      for (let t = 26; t <= 45; t++) {
        const k = String(t);
        if (top[k]) {
          const sub = parseEmvcoTlv(top[k]);
          if (!nmid && sub['02'] && String(sub['02']).toUpperCase().startsWith('ID')) nmid = sub['02'].trim();
          if (sub['01']) {
            const nns = String(sub['01']).replace(/[^0-9]/g, '').slice(0, 8);
            if (nns.length === 8) acquirer = nns;
          }
        }
      }
      if (top['62']) {
        const t62 = parseEmvcoTlv(top['62']);
        if (t62['07']) terminal = t62['07'].trim();
      }
      const rawMerch = (top['59'] || '').trim();
      const customShop = (printerSettings && printerSettings.storeName && printerSettings.storeName.trim() && printerSettings.storeName.trim().toLowerCase() !== APP_NAME.toLowerCase()) ? printerSettings.storeName.trim() : '';
      const merchantName = fallbackName || customShop || rawMerch || APP_NAME;
      const d = new Date();
      const ver = '1.0.' + String(d.getDate()).padStart(2, '0') + '.' + String(d.getMonth() + 1).padStart(2, '0') + '.' + String(d.getFullYear()).slice(-2);
      return {
        merchantName,
        nmid: nmid || 'ID1026587428537',
        acquirer: acquirer || '93600915',
        terminal: terminal || 'A01',
        version: ver
      };
    }
    function renderQrisCodeInto(elOrSel, payload, imgUrl, size = 186) {
      const el = typeof elOrSel === 'string' ? $(elOrSel) : elOrSel;
      if (!el) return;
      el.innerHTML = '';
      if (payload && window.QRCode) {
        new QRCode(el, { text: payload, width: size, height: size, colorDark: '#000000', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });
      } else if (imgUrl) {
        el.innerHTML = `<img src="${esc(imgUrl)}" style="width:${size}px;height:${size}px;display:block" alt="QRIS">`;
      }
    }
    function buildOfficialQrisPosterHtml(opts = {}) {
      const posterId = opts.posterId || 'qrisPosterBox';
      const qrBoxId = opts.qrBoxId || 'qrBox';
      const meta = parseEmvcoQrisMeta(opts.qrisStr || '', opts.merchantName || '');
      const amt = parseInt(opts.amount || 0, 10);
      const note = String(opts.note || '').trim();
      const clickAttr = opts.onClick ? ` onclick="${opts.onClick}"` : '';
      const cursorCls = opts.onClick ? ' cursor-pointer' : '';
      const patCell = (x, y) => `<rect x="${x}" y="${y}" width="22" height="22" fill="none" stroke="#ebebeb" stroke-width="1.6"/><rect x="${x + 6}" y="${y + 6}" width="10" height="10" fill="none" stroke="#eeeeee" stroke-width="1.4"/><rect x="${x + 9.5}" y="${y + 9.5}" width="3" height="3" fill="#ececec"/>`;
      let patTr = '';
      for (let r = 0; r < 8; r++) {
        const startC = r < 2 ? 1 : 0;
        for (let c = startC; c < 3; c++) patTr += patCell(266 + c * 26, 46 + r * 26);
      }
      let patBl = '';
      for (let r = 0; r < 8; r++) {
        const cols = r < 4 ? 3 : 5;
        for (let c = 0; c < cols; c++) patBl += patCell(4 + c * 26, 266 + r * 26);
      }
      const phoneSvg = (inner) => `<svg viewBox="0 0 24 24" width="15" height="15" fill="none"><rect x="6.5" y="2.5" width="11" height="19" rx="2" stroke="#111827" stroke-width="1.7"/>${inner}<circle cx="12" cy="18.8" r="0.9" fill="#111827"/></svg>`;
      return `<div id="${esc(posterId)}" class="qris-poster${cursorCls}"${clickAttr}>
        <svg class="qp-bg" viewBox="0 0 340 480" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
          <rect width="340" height="480" fill="#ffffff"/>
          <g>${patTr}${patBl}</g>
          <polygon points="0,112 62,162 0,254" fill="#e31e24"/>
          <polygon points="124,480 340,310 340,480" fill="#e31e24"/>
        </svg>
        <div class="qp-layer" style="padding:14px 14px 2px 14px">
          <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:6px">
            <div style="display:flex;align-items:center;gap:6px;text-align:left">
              <svg viewBox="0 0 98 30" width="76" height="24" xmlns="http://www.w3.org/2000/svg" style="flex-shrink:0">
                <path d="M2 10V2h8" fill="none" stroke="#111827" stroke-width="1.8"/>
                <path d="M87 28h8v-8" fill="none" stroke="#111827" stroke-width="1.8"/>
                <rect x="6" y="6" width="18" height="16" rx="1.5" fill="none" stroke="#111827" stroke-width="3.2"/>
                <rect x="12" y="11" width="5" height="5" fill="#111827"/>
                <rect x="20" y="19" width="4.2" height="8.5" fill="#111827"/>
                <path d="M30 22V6h12.5c3.5 0 5.5 2 5.5 5s-2 4.8-5.5 4.8H34V22h-4zm4-9.8h7.8c1.4 0 2.2-.6 2.2-1.7s-.8-1.7-2.2-1.7H34v3.4zm7.5 3.3L48 22h-4.6l-5.8-6.5h3.9z" fill="#111827"/>
                <rect x="52.5" y="6" width="4.2" height="16" fill="#111827"/>
                <path d="M61.5 18.2h12.8c1.2 0 1.8-.5 1.8-1.4s-.6-1.3-1.8-1.3h-7.8c-3.2 0-5.2-1.7-5.2-4.6 0-3 2.1-4.9 5.6-4.9H79v3.6H67.2c-1.1 0-1.7.5-1.7 1.3 0 .8.6 1.2 1.7 1.2h7.6c3.4 0 5.4 1.8 5.4 4.8 0 3.2-2.2 5.1-5.8 5.1H61.5v-3.8z" fill="#111827"/>
              </svg>
              <div style="font-size:8.5px;line-height:1.18;font-weight:800;color:#111827;letter-spacing:-0.01em">QR Code Standar<br>Pembayaran Nasional</div>
            </div>
            <div style="display:flex;flex-direction:column;align-items:center;flex-shrink:0;margin-top:-2px">
              <svg viewBox="0 0 54 32" width="42" height="25" xmlns="http://www.w3.org/2000/svg">
                <path d="M7 3c9 5 17 12 22 20-9-2-17-6-22-12 6 1 11 1 15 0-6-3-11-5-15-8z" fill="#dc2626"/>
                <path d="M19 7c6 3 11 8 15 15-4-1-8-3-11-6 4 0 7-1 9-2-4-2-9-4-13-7z" fill="#ef4444"/>
                <path d="M33 24c4-6 8-12 10-18-1 6 1 11 4 16-4-1-8 0-14 2z" fill="#dc2626"/>
                <path d="M29 22c3-5 6-10 8-14 0 5 1 9 3 13-3-1-7 0-11 1z" fill="#b91c1c"/>
                <path d="M16 26c8-3 19-3 28 0-8-1-19-1-28 0z" fill="#1e3a8a"/>
              </svg>
              <div style="font-size:13px;font-weight:900;color:#1e3a8a;line-height:1;letter-spacing:0.03em;margin-top:-1px">GPN</div>
            </div>
          </div>
          <div style="margin-top:10px;padding:0 10px">
            <div style="font-size:17px;font-weight:800;color:#111827;line-height:1.2;letter-spacing:-0.015em;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${esc(meta.merchantName)}</div>
            <div style="font-size:11.5px;font-weight:600;color:#374151;margin-top:3px;letter-spacing:0.01em">NMID : ${esc(meta.nmid)}</div>
            <div style="font-size:11.5px;font-weight:600;color:#374151;margin-top:1px">${esc(meta.terminal)}</div>
            ${amt > 0 ? `<div style="display:inline-flex;align-items:center;gap:5px;margin-top:5px;padding:3px 11px;border-radius:999px;background:#fef2f2;border:1px solid #fecaca;color:#dc2626;font-size:12px;font-weight:900">${rp(amt)}${note ? `<span style="color:#6b7280;font-weight:700;font-size:10px">· ${esc(note)}</span>` : ''}</div>` : ''}
          </div>
        </div>
        <div class="qp-layer" style="padding:4px 14px 2px 14px">
          <div class="qp-qr-frame"><div id="${esc(qrBoxId)}"></div></div>
          <div style="font-size:11.5px;font-weight:700;color:#1f2937;letter-spacing:0.03em;margin-top:4px">SATU QRIS UNTUK SEMUA</div>
          <div style="font-size:9.5px;color:#374151;line-height:1.3;margin-top:3px">Cek aplikasi penyelenggara di:<br><span style="font-weight:700;color:#1f2937">www.aspi-qris.id</span></div>
        </div>
        <div class="qp-layer" style="display:flex;align-items:flex-end;justify-content:space-between;padding:10px 10px 10px 14px;gap:6px">
          <div style="text-align:left;font-size:8.5px;line-height:1.35;color:#111827;font-weight:700;max-width:44%">
            <div>Dicetak oleh: ${esc(meta.acquirer)}</div>
            <div>Versi cetak: ${esc(meta.version)}</div>
          </div>
          <div style="width:54%;color:#ffffff;text-align:center">
            <div style="font-size:7.5px;font-weight:800;margin-bottom:4px;text-align:right;padding-right:4px">Cara bayar dengan QRIS:</div>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:2px;align-items:start">
              <div><div class="qp-step-ico">${phoneSvg('<rect x="9" y="6" width="6" height="5" rx="0.6" stroke="#111827" stroke-width="1.2"/><path d="M9 13.5h6M9 15.5h4" stroke="#111827" stroke-width="1.2"/>')}</div><div style="font-size:6.2px;font-weight:700;line-height:1.15">Buka Aplikasi<br>Berlogo QRIS</div></div>
              <div><div class="qp-step-ico">${phoneSvg('<rect x="8.8" y="6.5" width="6.4" height="6.4" stroke="#111827" stroke-width="1.3"/><rect x="10.8" y="8.5" width="2.4" height="2.4" fill="#111827"/>')}</div><div style="font-size:6.2px;font-weight:700;line-height:1.15">Scan dan Cek</div></div>
              <div><div class="qp-step-ico">${phoneSvg('<path d="M9 11l2 2 4-4" stroke="#111827" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>')}</div><div style="font-size:6.2px;font-weight:700;line-height:1.15">Bayar</div></div>
            </div>
          </div>
        </div>
      </div>`;
    }
    async function downloadOfficialQrisPoster(posterSelector, filePrefix, fallbackQrFn, fallbackPayload, fallbackImgUrl) {
      const el = $(posterSelector);
      if (el && typeof html2canvas !== 'undefined') {
        try {
          const canvas = await html2canvas(el, { scale: 3, backgroundColor: '#ffffff', useCORS: true, logging: false });
          const dataUrl = canvas.toDataURL('image/png');
          if (window.DompulApp && typeof window.DompulApp.saveBase64Image === 'function') {
            window.DompulApp.saveBase64Image(dataUrl, filePrefix + '_' + Date.now() + '.png');
            toast('Poster QRIS berhasil disimpan ke perangkat!', 'ok');
            return;
          }
    
          const a = document.createElement('a');
          a.href = dataUrl;
          a.download = filePrefix + '_' + Date.now() + '.png';
          document.body.appendChild(a); a.click(); a.remove();
          toast('Poster QRIS berhasil disimpan ke perangkat!', 'ok');
          return;
        } catch (e) {}
      }
      const localUrl = typeof fallbackQrFn === 'function' ? fallbackQrFn() : '';
      if (localUrl && localUrl.startsWith('data:')) {
        const a = document.createElement('a'); a.href = localUrl; a.download = filePrefix + '_' + Date.now() + '.png'; document.body.appendChild(a); a.click(); a.remove();
        toast('Gambar QRIS disimpan! Gunakan Scan dari Galeri di m-Banking.', 'ok');
        return;
      }
      const url = fallbackImgUrl || (fallbackPayload ? ('https://api.qrserver.com/v1/create-qr-code/?size=600x600&margin=20&ecc=M&data=' + encodeURIComponent(fallbackPayload)) : '');
      if (!url) return toast('QRIS belum tersedia', 'err');
      fetch(url).then(r => r.blob()).then(b => {
        const a = document.createElement('a'); a.href = URL.createObjectURL(b); a.download = filePrefix + '_' + Date.now() + '.png'; document.body.appendChild(a); a.click(); a.remove();
        toast('Gambar QRIS disimpan!', 'ok');
      }).catch(() => window.open(url, '_blank'));
    }
    function openQrisZoomModal() {
      const k = TU.ticket || {};
      const payload = window._curQrisStr || '';
      const imgUrl = window._curQrisImgUrl || '';
      if (!payload && !imgUrl) return toast('QRIS belum tersedia', 'err');
      const isDirect = (k.type === 'DIRECT_PAY' || String(k.id || '').startsWith('TP-PAY-'));
      const ord = k.order_data || {};
      const m = modal(`<div class="flex items-center justify-between gap-2 pb-3 mb-3 border-b border-gray-100 dark:border-gray-800">
          <div class="text-left min-w-0">
            <h3 class="font-black text-sm text-gray-900 dark:text-white truncate">${isDirect ? 'Scan QRIS Bayar Langsung' : 'Scan QRIS Pembayaran'}</h3>
            <p class="text-[10px] text-gray-500 truncate">Total: <b class="text-blue-600">${rp(k.unique_amount || 0)}</b></p>
          </div>
          <button type="button" onclick="closeTop()" class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-500 grid place-items-center text-xs shrink-0"><i class="fas fa-xmark"></i></button>
        </div>
        ${isDirect ? `<div class="mb-3 p-2.5 rounded-2xl bg-blue-50 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800 text-left text-[11px] flex items-center justify-between gap-2"><div class="min-w-0"><div class="font-extrabold text-blue-700 dark:text-blue-300 truncate">${esc(ord.nama_produk || ord.kode_produk || 'Produk')}</div><div class="text-[10px] text-gray-500 font-mono truncate">Tujuan: ${esc(ord.target || '-')}</div></div><span class="badge b-in shrink-0">OTOMATIS</span></div>` : ''}
        <div class="flex justify-center">${buildOfficialQrisPosterHtml({ posterId: 'tuZoomPoster', qrBoxId: 'tuZoomQrBox', qrisStr: payload, amount: k.unique_amount || 0 })}</div>
        <div class="grid grid-cols-2 gap-2 mt-4">
          <button type="button" class="btn btn-p !py-2.5 text-xs" onclick="downloadOfficialQrisPoster('#tuZoomPoster','QRIS_Bayar',getLocalQrisDataUrl,window._curQrisStr,window._curQrisImgUrl)"><i class="fas fa-download"></i> Simpan Poster</button>
          <button type="button" class="btn btn-o !py-2.5 text-xs" onclick="copyText('${k.unique_amount || 0}')"><i class="fas fa-copy"></i> Salin Nominal</button>
        </div>
        ${payload ? `<button type="button" class="btn btn-g w-full mt-2 !py-2 text-xs" onclick="copyText(window._curQrisStr)"><i class="fas fa-qrcode"></i> Salin String QRIS</button>` : ''}
        <button type="button" class="btn btn-g w-full mt-2 !py-2 text-xs" onclick="closeTop()">Tutup</button>`);
      renderQrisCodeInto($('#tuZoomQrBox', m), payload, imgUrl, 200);
    }
    function downloadQrisPng() {
      downloadOfficialQrisPoster('#tuQrisPoster', 'QRIS_Topup', getLocalQrisDataUrl, window._curQrisStr, window._curQrisImgUrl);
    }
    async function renderTopup() {
      clearInterval(TU.timer);
      clearInterval(TU.poll);
      const v = $('#v-topup');
      v.innerHTML = '<div class="mt-4 card p-8 text-center"><div class="w-8 h-8 border-4 border-blue-200 border-t-blue-600 rounded-full spin mx-auto"></div></div>';
    
      const al = getAllowedApis();
      if (!al.includes(TU.wallet === 'api2' ? 'api2' : (TU.wallet === 'ppob' ? 'api4' : 'api1'))) {
        TU.wallet = al.includes('api4') ? 'ppob' : (al.includes('api2') ? 'api2' : 'akrab');
      }
      if (TU.wallet === 'akrab' && isDedicatedUser()) {
        const pendingRawDed = localStorage.getItem('dt17_pending_topup_' + ME.username);
        let isDirectPending = false;
        try { const p = JSON.parse(pendingRawDed || 'null'); if (p && p.type === 'DIRECT_PAY') isDirectPending = true; } catch (e) {}
        if (!isDirectPending) return renderDedicatedTopupScreen();
      }
      try {
        const res = await fetch(ROOT_PREFIX + 'api/sysdatabase/topup_api.php?action=get_payment_methods&_t=' + Date.now());
        const j = await res.json();
        if (j && j.status) {
          if (j.data) PAYMENT_METHODS = j.data;
          if (j.config) TOPUP_CFG = j.config;
        }
      } catch (e) {}
    
      const pendingRaw = localStorage.getItem('dt17_pending_topup_' + ME.username);
      if (pendingRaw) {
        try {
          const p = JSON.parse(pendingRaw);
          if (p && (Date.now() - (p.time || 0) < 3600 * 1000) && (p.type === 'DIRECT_PAY' || (p.wallet || 'akrab') === TU.wallet) && !p.is_dedicated) {
            TU.ticket = p;
            return drawRegularTicket();
          }
        } catch (e) {}
      }
      const allMethods = Object.entries(PAYMENT_METHODS || {});
      const enabledMethods = allMethods.filter(([, m]) => m && m.enabled);
      if (!enabledMethods.some(([k]) => k === TU.method) && enabledMethods.length) TU.method = enabledMethods[0][0];
      const infoMsg = (TOPUP_CFG && TOPUP_CFG.info_message) ? String(TOPUP_CFG.info_message).trim() : '';
    
      v.innerHTML = `<div class="-mx-4 px-4 py-3.5 bg-white dark:bg-gray-900 sticky top-0 z-10 shadow-sm border-b border-gray-100 dark:border-gray-800 flex items-center gap-3 mb-4">
          <button onclick="go('home')" class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-300"><i class="fa-solid fa-arrow-left text-xs"></i></button>
          <h2 class="font-bold text-lg text-gray-800 dark:text-white">Top Up Saldo</h2>
        </div>
        <div class="card p-5 rounded-3xl">
          <label class="text-[10px] font-bold text-gray-500 uppercase tracking-wider block mb-2">1. Pilih Dompet Tujuan</label>
          <div class="grid grid-cols-3 gap-2 mb-4">
            ${al.includes('api1') ? `<button onclick="TU.wallet='akrab';renderTopup()" class="py-2 rounded-xl text-[10px] font-bold border ${TU.wallet === 'akrab' ? 'bg-blue-600 text-white border-blue-600' : 'bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-200 border-gray-200'}">${isDedicatedUser() ? 'API 1 Dedicated' : 'API 1 Akrab'}</button>` : ''}
            ${al.includes('api2') ? `<button onclick="TU.wallet='api2';renderTopup()" class="py-2 rounded-xl text-[10px] font-bold border ${TU.wallet === 'api2' ? 'bg-blue-600 text-white border-blue-600' : 'bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-200 border-gray-200'}">API 2 V2</button>` : ''}
            ${al.includes('api4') ? `<button onclick="TU.wallet='ppob';renderTopup()" class="py-2 rounded-xl text-[10px] font-bold border ${TU.wallet === 'ppob' ? 'bg-blue-600 text-white border-blue-600' : 'bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-200 border-gray-200'}">API 4 PPOB</button>` : ''}
          </div>
          <label class="text-[10px] font-bold text-gray-500 uppercase tracking-wider block mb-2">2. Metode Pembayaran</label>
          <div class="space-y-2 mb-4">${allMethods.map(([k, m]) => {
            const on = !!m.enabled;
            const sel = TU.method === k && on;
            const isQris = (m.type === 'qris' || k === 'qris' || k.startsWith('qris'));
            const feeLbl = formatFeeBadge(m.fee || '0');
            const feeCls = feeLbl === 'Gratis' ? 'b-ok' : 'b-in';
            return `<button ${on ? '' : 'disabled'} class="w-full p-3 rounded-2xl border-2 flex items-center justify-between gap-2 text-left ${sel ? 'border-blue-600 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-100 dark:border-gray-800'} ${on ? '' : 'opacity-45 cursor-not-allowed'}" onclick="TU.method='${esc(k)}';renderTopup()"><div class="flex items-center gap-2.5 min-w-0"><span class="w-9 h-9 rounded-xl bg-gradient-to-br ${isQris ? 'from-blue-600 to-indigo-600 shadow-blue-500/25' : 'from-emerald-500 to-teal-600 shadow-emerald-500/25'} text-white grid place-items-center text-sm shadow-sm shrink-0"><i class="fa-solid ${isQris ? 'fa-qrcode' : 'fa-building-columns'}"></i></span><div class="min-w-0"><div class="font-bold text-xs truncate">${esc(m.title || k.toUpperCase())}</div>${m.desc ? `<div class="text-[9.5px] text-gray-400 truncate">${esc(m.desc)}</div>` : ''}</div></div><div class="flex flex-col items-end gap-1 shrink-0"><span class="badge ${on ? feeCls : 'b-no'}">${on ? esc(feeLbl) : 'OFF'}</span></div></button>`;
          }).join('')}</div>
          <label class="text-[10px] font-bold text-gray-500 uppercase tracking-wider block">3. Nominal Topup (Min ${rp(TOPUP_CFG.min_topup || 20000)})</label>
          <input id="tuNom" class="inp mt-1.5 text-lg font-bold" inputmode="numeric" placeholder="Contoh: 50000" oninput="this.value=this.value.replace(/\D/g,'');updateTopupBreakdownUI()">
          <div class="flex gap-2 mt-2.5 overflow-x-auto no-scrollbar">${[20000, 50000, 100000, 200000, 500000, 1000000].map(x => `<button class="chip" onclick="$('#tuNom').value=${x};updateTopupBreakdownUI()">${x >= 1000000 ? '1jt' : (x/1000 + 'rb')}</button>`).join('')}</div>
          <div id="tuFeeBox" class="hidden mt-3 p-3 rounded-2xl bg-blue-50 dark:bg-blue-950/30 border border-dashed border-blue-200 text-xs space-y-1"></div>
          ${infoMsg ? `<div class="mt-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800 border-l-4 border-blue-600 text-[11px] text-gray-600 dark:text-gray-300 whitespace-pre-line">${esc(infoMsg)}</div>` : ''}
          <button id="tuBtn" class="btn btn-p w-full mt-4 !py-3.5" onclick="createRegularTopup()">LANJUTKAN PEMBAYARAN</button>
        </div>`;
    }
    async function createRegularTopup() {
      const amt = parseInt(($('#tuNom').value || '').replace(/\D/g, ''), 10);
      const minA = parseInt(TOPUP_CFG.min_topup || 20000, 10);
      if (!amt || amt < minA) return toast('Minimal topup ' + rp(minA), 'err');
      const b = $('#tuBtn');
      busy(b, true, 'Membuat tiket...');
      try {
        const res = await fetch(ROOT_PREFIX + 'api/sysdatabase/topup_api.php', {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'request', amount: amt, session_token: ME.session_token, username: ME.username, nomorwa: ME.nomorwa, wallet: TU.wallet, method: TU.method })
        });
        const j = await res.json();
        if (j && j.status && j.data) {
          const obj = Object.assign({ time: Date.now(), username: ME.username }, j.data);
          localStorage.setItem('dt17_pending_topup_' + ME.username, JSON.stringify(obj));
          syncNativePendingTicket(obj);
          TU.ticket = obj;
          loadUserHistoryData();
          drawRegularTicket();
        } else {
          toast((j && j.message) || 'Gagal membuat tiket topup', 'err');
          busy(b, false);
        }
      } catch (e) { toast('Kesalahan koneksi', 'err'); busy(b, false); }
    }
    function drawRegularTicket() {
      const k = TU.ticket;
      if (!k) return renderTopup();
      const isAct = (k.type === 'AKTIVASI_AKUN' || String(k.id || '').includes('ACT-'));
      const isBot = (k.type === 'UPGRADE_BOT' || String(k.id || '').includes('BOT-'));
      const isDirect = (k.type === 'DIRECT_PAY' || String(k.id || '').startsWith('TP-PAY-'));
      const isQrisPay = (k.method_type === 'qris' || k.method === 'qris' || String(k.method || '').startsWith('qris') || !!k.qris_string);
      window._curQrisStr = String(k.qris_string || '').trim();
      window._curQrisImgUrl = String(k.qris_image_url || '').trim();
      const creditVal = parseInt(k.credit_amount || k.amount || 0, 10);
      const feeVal = parseInt(k.admin_fee || 0, 10);
      const baseRefAmt = isAct ? 280000 : (isBot ? 180000 : parseInt(k.amount || creditVal, 10));
      const uniqueCodeVal = Math.max(0, parseInt(k.unique_code || (parseInt(k.unique_amount || 0, 10) - baseRefAmt - feeVal), 10));
      const hasQrisVisual = !!(window._curQrisStr || window._curQrisImgUrl);
      const ord = k.order_data || {};
      const v = $('#v-topup');
      v.innerHTML = `<div class="-mx-4 px-4 py-3.5 bg-white dark:bg-gray-900 sticky top-0 z-10 shadow-sm border-b border-gray-100 dark:border-gray-800 flex items-center justify-between mb-4">
          <div class="flex items-center gap-3"><button onclick="go('home')" class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center"><i class="fa-solid fa-arrow-left text-xs"></i></button><h2 class="font-bold text-base">${isDirect ? 'Bayar Langsung Produk' : (isAct ? 'Aktivasi Seller VIP' : (isBot ? 'Lisensi Bot Tele VIP' : 'Menunggu Pembayaran'))}</h2></div>
          <span class="badge b-wa font-mono" id="tuCd">--:--</span>
        </div>
        <div class="card p-5 rounded-3xl text-center">
          ${isDirect ? `<div class="mb-3 p-3 rounded-2xl bg-blue-50 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800 text-left text-xs space-y-1"><div class="font-extrabold text-blue-700 dark:text-blue-300"><i class="fas fa-bolt mr-1"></i>${esc(ord.nama_produk || ord.kode_produk || 'Produk')}</div><div class="text-[11px] text-gray-600 dark:text-gray-300">Tujuan: <b class="font-mono">${esc(ord.target || '-')}</b></div></div>` : ''}
          ${isAct ? `<div class="mb-3 p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-800 font-bold">⭐ Pembayaran Aktivasi Akun Seller VIP &amp; API Key Otomatis</div>` : ''}
          <p class="text-xs text-gray-500">Transfer Tepat Hingga 3 Digit Terakhir:</p>
          <div class="text-3xl font-black text-blue-600 mt-1">${rp(k.unique_amount)}</div>
          <button class="btn btn-o !py-1.5 !px-3 text-xs mt-2" onclick="copyText('${k.unique_amount}')"><i class="fas fa-copy"></i> Salin Nominal</button>
          <div class="text-[11px] text-gray-500 mt-2">${isDirect ? ('Harga Produk: <b>' + rp(baseRefAmt) + '</b>') : (isAct ? 'Paket Aktivasi: <b>Rp 280.000</b>' : (isBot ? 'Lisensi Bot VIP: <b>Rp 180.000</b>' : ('Saldo masuk: <b>' + rp(creditVal) + '</b>')))} · Admin: <b>${feeVal > 0 ? rp(feeVal) : 'Gratis'}</b> · Kode Unik: <b>+${uniqueCodeVal}</b></div>
          ${isQrisPay ? (hasQrisVisual ? `<div class="mt-4">${buildOfficialQrisPosterHtml({ posterId: 'tuQrisPoster', qrBoxId: 'qrBox', qrisStr: window._curQrisStr, amount: k.unique_amount, onClick: 'openQrisZoomModal()' })}<div class="flex gap-1.5 justify-center mt-3 flex-wrap"><button class="chip !py-1.5 !text-[10.5px] on" onclick="openQrisZoomModal()"><i class="fas fa-magnifying-glass-plus mr-1"></i>Perbesar</button><button class="chip !py-1.5 !text-[10.5px]" onclick="downloadQrisPng()"><i class="fas fa-download mr-1"></i>Simpan Poster</button>${window._curQrisStr ? `<button class="chip !py-1.5 !text-[10.5px]" onclick="copyText(window._curQrisStr)"><i class="fas fa-copy mr-1"></i>Salin Kode</button>` : ''}</div></div>` : `<div class="mt-4 p-3.5 rounded-2xl bg-blue-50 dark:bg-blue-950/30 border border-blue-200 text-xs text-blue-800 dark:text-blue-200 font-semibold"><i class="fas fa-qrcode mr-1"></i>Barcode QRIS hanya tersimpan di perangkat pembuat tiket.</div>`) : `<div class="mt-4 bg-gray-50 dark:bg-gray-800 rounded-2xl p-4 text-xs space-y-2 text-left"><div class="flex justify-between"><span>Metode</span><b>${esc(k.method_title || k.method)}</b></div><div class="flex justify-between"><span>Rekening</span><b>${esc(k.rekening || '-')} <button class="text-blue-600 ml-1" onclick="copyText('${esc(k.rekening)}')">Salin</button></b></div><div class="flex justify-between"><span>Atas Nama</span><b>${esc(k.atas_nama || '-')}</b></div></div>`}
          <div class="mt-3 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-[11px] text-emerald-700 font-bold" id="tuPollSt">🔄 Mengecek mutasi otomatis setiap 4 detik...</div>
          <button type="button" onclick="openAdminCs()" class="w-full mt-3 p-2.5 rounded-xl bg-amber-50 border border-dashed border-amber-400 text-[11px] text-amber-800 font-bold"><i class="fab fa-telegram-plane text-sky-600 mr-1"></i>Pembayaran belum masuk >5 menit? Klik hubungi Admin</button>
          <button class="btn btn-r w-full mt-3" onclick="cancelRegularTopup()">Batalkan Pembayaran</button>
        </div>`;
      const qb = $('#qrBox');
      if (qb && isQrisPay) renderQrisCodeInto(qb, window._curQrisStr, window._curQrisImgUrl, 186);
      const expAt = (k.time || Date.now()) + 3600 * 1000;
      const tick = () => {
        const s = Math.max(0, Math.floor((expAt - Date.now()) / 1000));
        const e = $('#tuCd');
        if (!e) return clearInterval(TU.timer);
        e.textContent = `⏱ ${String(Math.floor(s / 60)).padStart(2, '0')}:${String(s % 60).padStart(2, '0')}`;
        if (s <= 0) { clearInterval(TU.timer); clearInterval(TU.poll); localStorage.removeItem('dt17_pending_topup_' + ME.username); TU.ticket = null; renderTopup(); }
      };
      tick();
      TU.timer = setInterval(tick, 1000);
      TU._checking = false;
      TU.poll = setInterval(async () => {
        if (TAB !== 'topup' || !TU.ticket) return clearInterval(TU.poll);
        if (TU._checking) return;
        TU._checking = true;
        try {
          const res = await fetch(ROOT_PREFIX + 'api/sysdatabase/topup_api.php', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'check_indopay_status', topup_id: k.id })
          });
          const d = await res.json();
          if (d && d.paid) {
            clearInterval(TU.poll); clearInterval(TU.timer);
            localStorage.removeItem('dt17_pending_topup_' + ME.username);
            clearNativePendingTicket(k.id);
            TU.ticket = null;
            if (d.type === 'DIRECT_PAY' || isDirect) {
              const or = d.order_result || {};
              toast('Pembayaran lunas! Pesanan: ' + (or.order_status || 'DIPROSES'), or.order_status === 'GAGAL' ? 'err' : 'ok');
              await Promise.all([loadMe(true), loadUserHistoryData()]);
              go('home');
              showTrxResultModal({
                refid_h2h: or.order_refid || k.id,
                status: or.order_status || 'PENDING',
                produk_nama: ord.nama_produk || ord.kode_produk || 'Produk',
                kode_produk: ord.kode_produk || 'DIRECT_PAY',
                target: ord.target || '-',
                harga: baseRefAmt,
                sn: or.order_sn || '-',
                message: or.order_message || d.message || 'Pesanan diproses'
              });
            } else if (d.type === 'AKTIVASI_AKUN' || isAct) {
              ME.verified = true; ME.status = 'active';
              if (d.new_api_key) ME.api_key = d.new_api_key;
              toast('Akun Seller VIP & API Key aktif!', 'ok');
              await loadMe(); await Promise.all([loadUserHistoryData(), loadCatalog()]); go('home');
            } else if (d.type === 'UPGRADE_BOT' || isBot) {
              ME.telebot_unlocked = true;
              toast('Sistem Bot Telegram VIP aktif!', 'ok');
              await loadMe(); await loadUserHistoryData(); go('home');
            } else {
              toast('Topup berhasil diverifikasi!', 'ok');
              if (typeof announceDepositSound === 'function') announceDepositSound(d.unique_amount || k.unique_amount || k.credit_amount || k.amount, k.id);
              await loadMe(); await loadUserHistoryData(); go('home');
            }
          } else if (d && d.is_failed) {
            clearInterval(TU.poll); clearInterval(TU.timer);
            localStorage.removeItem('dt17_pending_topup_' + ME.username);
            clearNativePendingTicket(k.id);
            TU.ticket = null;
            toast('Transaksi dibatalkan atau kedaluwarsa', 'err');
            await loadUserHistoryData();
            renderTopup();
          } else if (d && d.auto_claim === false && $('#tuPollSt')) {
            $('#tuPollSt').textContent = 'ℹ️ Menunggu verifikasi manual Admin...';
          }
        } catch (e) {} finally { TU._checking = false; }
      }, 4000);
    }
    async function cancelRegularTopup() {
      if (!TU.ticket || !confirm('Batalkan permohonan topup ini?')) return;
      clearNativePendingTicket(TU.ticket.id || '');
    
      clearInterval(TU.poll); clearInterval(TU.timer);
      try {
        await fetch(ROOT_PREFIX + 'api/sysdatabase/topup_api.php', {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'cancel', topup_id: TU.ticket.id, id: TU.ticket.id, session_token: ME.session_token, username: ME.username })
        });
      } catch (e) {}
      localStorage.removeItem('dt17_pending_topup_' + ME.username);
      TU.ticket = null;
      renderTopup();
    }
    async function renderDedicatedTopupScreen() {
      clearInterval(TU.timer); clearInterval(TU.poll);
      const v = $('#v-topup');
      const al = getAllowedApis();
      const walletSwitch = `<div class="grid grid-cols-3 gap-2 mb-4">
        ${al.includes('api1') ? `<button onclick="TU.wallet='akrab';renderTopup()" class="py-2 rounded-xl text-[10px] font-bold border bg-blue-600 text-white border-blue-600">API 1 Dedicated</button>` : ''}
        ${al.includes('api2') ? `<button onclick="TU.wallet='api2';renderTopup()" class="py-2 rounded-xl text-[10px] font-bold border bg-gray-50 text-gray-700 border-gray-200">API 2 V2</button>` : ''}
        ${al.includes('api4') ? `<button onclick="TU.wallet='ppob';renderTopup()" class="py-2 rounded-xl text-[10px] font-bold border bg-gray-50 text-gray-700 border-gray-200">API 4 PPOB</button>` : ''}
      </div>`;
      try {
        const res = await fetch(ROOT_PREFIX + `api/dedicated_topup.php?action=get_active_ticket&session_token=${encodeURIComponent(ME.session_token)}&api_key=${encodeURIComponent(ME.api_key || '')}&_t=${Date.now()}`);
        const j = await res.json();
        if (j && j.status && j.has_active && j.data) {
          const d = j.data;
          const tCreated = d.created_at ? (Number(d.created_at) * 1000) : Date.now();
          const savedDed = Object.assign({
            id: d.ref_id, ref_id: d.ref_id, refid_h2h: d.ref_id, ticket_id: d.ticket_id,
            time: tCreated, username: ME.username,
            amount: d.nominal_dasar || 0, unique_amount: d.nominal_transfer_raw || 0,
            method: 'bri', method_title: 'Transfer Bank BRI', is_dedicated: true, wallet: 'akrab',
            kode_produk: 'TOPUP_DEDICATED', produk_nama: 'Topup Saldo Server 1 Dedicated',
            target: (d.bank || 'BRI') + ' ' + (d.rekening || '600701000029563'),
            status: 'PENDING', sn: 'Menunggu Pembayaran (30 Menit)',
            message: 'Transfer tepat ' + (d.nominal_transfer || '') + ' ke ' + (d.bank || 'BRI') + ' ' + (d.rekening || '')
          }, d);
          localStorage.setItem('dt17_pending_topup_' + ME.username, JSON.stringify(savedDed));
          syncNativePendingTicket(savedDed);
    
          loadUserHistoryData();
          let rem = parseInt(j.remaining_seconds || 1800, 10);
    
          v.innerHTML = `<div class="-mx-4 px-4 py-3.5 bg-white dark:bg-gray-900 sticky top-0 z-10 shadow-sm border-b flex items-center justify-between mb-4"><div class="flex items-center gap-3"><button onclick="go('home')" class="w-8 h-8 rounded-full bg-gray-100 grid place-items-center"><i class="fa-solid fa-arrow-left text-xs"></i></button><h2 class="font-bold text-base">Topup Dedicated BRI</h2></div><span id="dedCd" class="badge b-wa font-mono">30:00</span></div>
          <div class="card p-5 rounded-3xl text-center">
            ${walletSwitch}
            <p class="text-xs text-gray-500">Transfer Persis ke Bank BRI:</p>
            <div class="text-3xl font-black text-blue-600 mt-1">${esc(d.nominal_transfer)}</div>
            <button class="btn btn-o !py-1.5 !px-3 text-xs mt-2" onclick="copyText('${d.nominal_transfer_raw}')"><i class="fas fa-copy"></i> Salin Nominal</button>
            <div class="mt-4 bg-gray-50 dark:bg-gray-800 rounded-2xl p-4 text-xs space-y-2 text-left"><div class="flex justify-between"><span>Rekening BRI</span><b>${esc(d.rekening)} <button class="text-blue-600 ml-1" onclick="copyText('${esc(d.rekening)}')">Salin</button></b></div><div class="flex justify-between"><span>Atas Nama</span><b>${esc(d.atas_nama)}</b></div></div>
            <div class="mt-3 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-[11px] text-emerald-700 font-bold">🔄 Memantau mutasi BRI setiap 7 detik...</div>
            <button class="btn btn-r w-full mt-4" onclick="cancelDedicatedTopup()">Batalkan Topup</button>
          </div>`;
          const updCd = () => {
            const el = $('#dedCd');
            if (!el) return clearInterval(TU.timer);
            if (rem <= 0) { clearInterval(TU.timer); clearInterval(TU.poll); toast('Tiket transfer kedaluwarsa', 'err'); renderDedicatedTopupScreen(); return; }
            el.textContent = `⏱ ${String(Math.floor(rem / 60)).padStart(2, '0')}:${String(rem % 60).padStart(2, '0')}`;
            rem--;
          };
          updCd();
          TU.timer = setInterval(updCd, 1000);
          TU.poll = setInterval(async () => {
            if (TAB !== 'topup') return clearInterval(TU.poll);
            try {
              const cr = await fetch(ROOT_PREFIX + `api/dedicated_topup.php?action=check_topup&session_token=${encodeURIComponent(ME.session_token)}&api_key=${encodeURIComponent(ME.api_key || '')}&_t=${Date.now()}`);
              const cd = await cr.json();
              if (cd && cd.status && cd.matched) {
                clearInterval(TU.poll); clearInterval(TU.timer);
                localStorage.removeItem('dt17_pending_topup_' + ME.username);
                toast(cd.message || 'Topup Dedicated Berhasil!', 'ok');
                if (typeof announceDepositSound === 'function') announceDepositSound(d.nominal_transfer_raw || d.nominal_dasar || 0, d.ref_id);
    
                await syncDedicatedBalanceLive(true); await loadUserHistoryData(); go('home');
              } else if (cd && cd.expired) {
                clearInterval(TU.poll); clearInterval(TU.timer);
                localStorage.removeItem('dt17_pending_topup_' + ME.username);
                renderDedicatedTopupScreen();
              }
            } catch (e) {}
    
          }, 7000);
          return;
        }
      } catch (e) {}
      if (ME && ME.username) {
        try {
          const pRaw = localStorage.getItem('dt17_pending_topup_' + ME.username);
          if (pRaw && (pRaw.includes('TOPUP_DEDICATED') || pRaw.includes('TP1_'))) {
            localStorage.removeItem('dt17_pending_topup_' + ME.username);
            loadUserHistoryData();
          }
        } catch (e) {}
      }
    
      v.innerHTML = `<div class="-mx-4 px-4 py-3.5 bg-white dark:bg-gray-900 sticky top-0 z-10 shadow-sm border-b flex items-center gap-3 mb-4"><button onclick="go('home')" class="w-8 h-8 rounded-full bg-gray-100 grid place-items-center"><i class="fa-solid fa-arrow-left text-xs"></i></button><h2 class="font-bold text-lg">Topup Dedicated BRI</h2></div>
      <div class="card p-5 rounded-3xl">
        ${walletSwitch}
        <p class="text-xs text-gray-500 mb-3">Nominal minimal Rp 10.000 (Jalur Server 1 Dedicated BRI).</p>
        <input id="dedNom" class="inp text-lg font-bold" inputmode="numeric" placeholder="Minimal 10000">
        <div class="flex gap-2 mt-2.5 overflow-x-auto no-scrollbar">${[50000, 100000, 200000, 500000, 1000000, 2000000].map(x => `<button class="chip" onclick="$('#dedNom').value=${x}">${x >= 1000000 ? (x/1000000 + 'jt') : (x/1000 + 'rb')}</button>`).join('')}</div>
        <button id="dedBtn" class="btn btn-p w-full mt-4" onclick="reqDedicatedTopup()">Dapatkan Tiket Transfer</button>
      </div>`;
    }
    async function reqDedicatedTopup() {
      const amt = parseInt(($('#dedNom').value || '').replace(/\D/g, ''), 10);
      if (!amt || amt < 10000) return toast('Minimal Rp 10.000', 'err');
      busy($('#dedBtn'), true, 'Memproses...');
      const res = await fetch(ROOT_PREFIX + 'api/dedicated_topup.php', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'request_ticket', amount: amt, session_token: ME.session_token, api_key: ME.api_key || '' })
      });
      const j = await res.json();
      if (j && j.status) renderDedicatedTopupScreen();
      else { toast((j && j.message) || 'Gagal membuat tiket', 'err'); busy($('#dedBtn'), false); }
    }
    async function cancelDedicatedTopup() {
      if (!confirm('Yakin ingin membatalkan permohonan topup Dedicated ini?')) return;
      clearInterval(TU.poll); clearInterval(TU.timer);
      try {
        await fetch(ROOT_PREFIX + 'api/dedicated_topup.php', {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'cancel_ticket', session_token: ME.session_token, api_key: ME.api_key || '' })
        });
      } catch (e) {}
      if (ME && ME.username) localStorage.removeItem('dt17_pending_topup_' + ME.username);
      clearNativePendingTicket('');
    
      toast('Tiket topup Dedicated dibatalkan', 'info');
      renderDedicatedTopupScreen();
    
    }
    
    let IU = { ticket: null, timer: null, poll: null, sound: localStorage.getItem('dt17_iu_sound') !== '0' };
    window._curIuQrisStr = '';
    window._curIuQrisImgUrl = '';
    function stopIsiUangTimers() {
      if (IU.timer) { clearInterval(IU.timer); IU.timer = null; }
      if (IU.poll) { clearInterval(IU.poll); IU.poll = null; }
    }
    function toggleIsiUangSound() {
      IU.sound = !IU.sound;
      localStorage.setItem('dt17_iu_sound', IU.sound ? '1' : '0');
      try { if (window.DompulApp && typeof window.DompulApp.setSoundEnabled === 'function') window.DompulApp.setSoundEnabled(!!IU.sound); } catch (e) {}
    
      const btn = $('#iuSoundBtn');
      if (btn) btn.innerHTML = IU.sound ? '<i class="fas fa-volume-high text-emerald-600"></i>' : '<i class="fas fa-volume-xmark text-gray-400"></i>';
      toast(IU.sound ? 'Suara notifikasi lunas aktif' : 'Suara notifikasi lunas dimatikan', 'info');
    }
    function playIsiUangSuccessTone() {
      if (!IU.sound) return;
      try {
        const AC = window.AudioContext || window.webkitAudioContext;
        if (!AC) return;
        const ctx = new AC();
        [523.25, 659.25, 783.99].forEach((freq, idx) => {
          const osc = ctx.createOscillator();
          const gain = ctx.createGain();
          osc.type = 'sine';
          osc.frequency.value = freq;
          const t0 = ctx.currentTime + (idx * 0.12);
          gain.gain.setValueAtTime(0.001, t0);
          gain.gain.exponentialRampToValueAtTime(0.22, t0 + 0.02);
          gain.gain.exponentialRampToValueAtTime(0.001, t0 + 0.24);
          osc.connect(gain);
          gain.connect(ctx.destination);
          osc.start(t0);
          osc.stop(t0 + 0.25);
        });
      } catch (e) {}
    }
    function onIsiUangNomInput(el) {
      if (!el) return;
      const digits = String(el.value || '').replace(/\D/g, '');
      el.value = digits;
      const num = parseInt(digits || '0', 10);
      const pv = $('#iuNomPreview');
      if (pv) pv.textContent = num > 0 ? rp(num) : 'Rp 0';
    }
    function setIsiUangNominal(val) {
      const el = $('#iuNom');
      if (!el) return;
      el.value = val > 0 ? String(val) : '';
      onIsiUangNomInput(el);
    }
    function addIsiUangNominal(delta) {
      const el = $('#iuNom');
      if (!el) return;
      const cur = parseInt((el.value || '').replace(/\D/g, ''), 10) || 0;
      el.value = String(cur + delta);
      onIsiUangNomInput(el);
    }
    function getTodayIsiUangSummary() {
      const today = getTodayWIB();
      const items = (HIST || []).filter(t => String(t.refid_h2h || '').startsWith('TP-QR-') && String(t.created_at || '').startsWith(today));
      const okItems = items.filter(t => String(t.status || '').toUpperCase() === 'BERHASIL');
      const total = okItems.reduce((s, t) => s + Number(t.harga || 0), 0);
      return { count: okItems.length, total, items: items.slice(0, 5) };
    }
    function getIsiUangQrDataUrl() {
      const cnv = $('#iuQrBox canvas');
      if (cnv && typeof cnv.toDataURL === 'function') {
        try { return cnv.toDataURL('image/png'); } catch (e) {}
      }
      const im = $('#iuQrBox img');
      if (im && im.src) return im.src;
      return '';
    }
    function openIsiUangZoomModal() {
      const k = IU.ticket || {};
      const payload = window._curIuQrisStr || '';
      const imgUrl = window._curIuQrisImgUrl || '';
      if (!payload && !imgUrl) return toast('QRIS belum tersedia', 'err');
      const m = modal(`<div class="text-center">
        ${buildOfficialQrisPosterHtml({ posterId: 'iuZoomPoster', qrBoxId: 'iuZoomQrBox', qrisStr: payload, amount: k.unique_amount || 0, note: k.note || '' })}
        <div class="flex gap-2 mt-4">
          <button class="btn btn-o flex-1 text-xs" onclick="downloadOfficialQrisPoster('#iuZoomPoster','QRIS_Toko',getIsiUangQrDataUrl,window._curIuQrisStr,window._curIuQrisImgUrl)"><i class="fas fa-download"></i> Simpan Poster</button>
          <button class="btn btn-p flex-1 text-xs" onclick="closeTop()">Tutup</button>
        </div>
      </div>`);
      renderQrisCodeInto($('#iuZoomQrBox', m), payload, imgUrl, 200);
    }
    function downloadIsiUangQrisPng() {
      downloadOfficialQrisPoster('#iuQrisPoster', 'QRIS_Toko', getIsiUangQrDataUrl, window._curIuQrisStr, window._curIuQrisImgUrl);
    }
    function renderIsiUang() {
      stopIsiUangTimers();
      if (!ME) return;
      const savedRaw = localStorage.getItem('dt17_pending_isiuang_' + ME.username);
      if (savedRaw) {
        try {
          const p = JSON.parse(savedRaw);
          const resolved = (HIST || []).find(x => String(x.refid_h2h) === String(p.id) && String(x.status || '').toUpperCase() !== 'PENDING');
          if (resolved || !p || (Date.now() - (p.time || 0) >= 3600 * 1000)) {
            localStorage.removeItem('dt17_pending_isiuang_' + ME.username);
            if (IU.ticket && p && IU.ticket.id === p.id) IU.ticket = null;
          } else {
            IU.ticket = p;
          }
        } catch (e) { localStorage.removeItem('dt17_pending_isiuang_' + ME.username); }
      }
      if (IU.ticket) return drawIsiUangTicket();
      const v = $('#v-isiuang');
      const saldoPpob = getWalletSaldo('api4');
      const shopName = (printerSettings && printerSettings.storeName) ? printerSettings.storeName : APP_NAME;
      const sum = getTodayIsiUangSummary();
      const canApi4 = getAllowedApis().includes('api4');
      v.innerHTML = `<div class="-mx-4 px-4 py-3.5 bg-white dark:bg-gray-900 sticky top-0 z-10 shadow-sm border-b border-gray-100 dark:border-gray-800 flex items-center justify-between gap-2 mb-4">
          <div class="flex items-center gap-3 min-w-0">
            <button onclick="go('home')" class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-300 shrink-0"><i class="fa-solid fa-arrow-left text-xs"></i></button>
            <div class="min-w-0">
              <h2 class="font-extrabold text-base text-gray-800 dark:text-white leading-tight truncate">Isi Uang (QRIS Toko)</h2>
              <p class="text-[10px] text-gray-400 truncate">QRIS → Saldo API 4 • Bisa Cair ke E-Wallet</p>
            </div>
          </div>
          <button id="iuSoundBtn" onclick="toggleIsiUangSound()" title="Suara Notifikasi Lunas" class="w-9 h-9 rounded-xl bg-gray-100 dark:bg-gray-800 grid place-items-center text-sm shrink-0">${IU.sound ? '<i class="fas fa-volume-high text-emerald-600"></i>' : '<i class="fas fa-volume-xmark text-gray-400"></i>'}</button>
        </div>
        <div class="bg-gradient-brand text-white rounded-3xl p-4 shadow-lg mb-4 relative overflow-hidden">
          <div class="absolute -top-8 -right-8 w-28 h-28 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
          <div class="flex items-center justify-between gap-2 relative z-10">
            <div class="min-w-0">
              <div class="flex items-center gap-1.5 text-[10px] font-bold text-blue-100 uppercase tracking-wider"><i class="fas fa-store"></i><span class="truncate">${esc(shopName)}</span><button onclick="openPrinterSettingsModal()" title="Ubah Nama Toko" class="text-blue-200 hover:text-white ml-0.5"><i class="fas fa-pen text-[9px]"></i></button></div>
              <p class="text-[10px] text-blue-100/85 mt-2">Saldo API 4 PPOB Saat Ini</p>
              <div class="text-2xl font-black tracking-tight">${rp(saldoPpob)}</div>
            </div>
            <div class="text-right bg-white/15 border border-white/20 rounded-2xl px-3 py-2 shrink-0">
              <span class="text-[9px] text-blue-100 font-bold uppercase block">Masuk Hari Ini</span>
              <b class="text-xs font-extrabold">${rp(sum.total)}</b>
              <span class="text-[9px] text-emerald-300 font-bold block">${sum.count} transaksi</span>
            </div>
          </div>
        </div>
        ${!canApi4 ? `<div class="mb-3 p-3 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800 font-semibold"><i class="fas fa-circle-info mr-1"></i>Akses dompet API 4 PPOB akun Anda belum aktif, namun dana tetap tercatat pada saldo PPOB akun Anda.</div>` : ''}
        <div class="card p-5 rounded-3xl">
          <div class="flex items-center justify-between mb-1.5">
            <label class="text-[10.5px] font-extrabold text-gray-500 uppercase tracking-wider">Nominal Pembayaran Pelanggan</label>
            <span id="iuNomPreview" class="text-xs font-black text-blue-600">Rp 0</span>
          </div>
          <div class="flex items-center gap-2">
            <div class="relative flex-1">
              <span class="absolute left-4 top-1/2 -translate-y-1/2 font-black text-gray-400 text-base">Rp</span>
              <input id="iuNom" class="inp !pl-11 !py-3.5 text-xl font-black text-gray-900 dark:text-white" inputmode="numeric" placeholder="Min. 1.000" oninput="onIsiUangNomInput(this)" onkeydown="if(event.key==='Enter')createIsiUangQris()">
            </div>
            <button type="button" onclick="setIsiUangNominal(0)" class="h-12 px-3.5 rounded-2xl bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 font-extrabold text-xs active:scale-95">C</button>
          </div>
          <div class="mt-3">
            <span class="text-[9.5px] font-bold text-gray-400 uppercase block mb-1.5">Nominal Cepat</span>
            <div class="flex gap-1.5 overflow-x-auto no-scrollbar pb-1">${[1000, 2000, 5000, 10000, 15000, 20000, 50000, 100000].map(x => `<button type="button" class="chip !py-1.5 !px-3 !text-[11px]" onclick="setIsiUangNominal(${x})">${x >= 1000 ? (x / 1000) + 'rb' : x}</button>`).join('')}</div>
          </div>
          <div class="mt-2">
            <span class="text-[9.5px] font-bold text-gray-400 uppercase block mb-1.5">Tambah Belanjaan</span>
            <div class="grid grid-cols-4 gap-1.5">${[1000, 2000, 5000, 10000].map(x => `<button type="button" class="py-1.5 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-100 dark:border-blue-800 text-[11px] font-extrabold active:scale-95" onclick="addIsiUangNominal(${x})">+${x / 1000}rb</button>`).join('')}</div>
          </div>
          <div class="mt-3.5">
            <label class="text-[10px] font-bold text-gray-500 uppercase tracking-wider block mb-1">Catatan Belanja (Opsional)</label>
            <input id="iuNote" maxlength="60" class="inp !py-2.5 text-xs" placeholder="Misal: Belanja sembako / Ibu Siti">
          </div>
          <div class="mt-3.5 p-3 rounded-2xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 text-[11px] text-emerald-800 dark:text-emerald-200 space-y-2.5">
            <div class="grid grid-cols-3 gap-1.5 text-center">
              <div class="p-2 rounded-xl bg-white/80 dark:bg-gray-900/60 border border-emerald-100 dark:border-emerald-800/60">
                <i class="fas fa-qrcode text-emerald-600 text-sm mb-1 block"></i>
                <b class="text-[10px] block leading-tight">1. Scan QRIS</b>
                <span class="text-[8.5px] text-gray-500 dark:text-gray-400">Min 1rb · Free</span>
              </div>
              <div class="p-2 rounded-xl bg-white/80 dark:bg-gray-900/60 border border-emerald-100 dark:border-emerald-800/60">
                <i class="fas fa-wallet text-blue-600 text-sm mb-1 block"></i>
                <b class="text-[10px] block leading-tight">2. Saldo API 4</b>
                <span class="text-[8.5px] text-gray-500 dark:text-gray-400">Masuk Otomatis</span>
              </div>
              <div class="p-2 rounded-xl bg-white/80 dark:bg-gray-900/60 border border-emerald-100 dark:border-emerald-800/60">
                <i class="fas fa-paper-plane text-indigo-600 text-sm mb-1 block"></i>
                <b class="text-[10px] block leading-tight">3. Cair E-Wallet</b>
                <span class="text-[8.5px] text-gray-500 dark:text-gray-400">DANA/GoPay/OVO</span>
              </div>
            </div>
            <button type="button" onclick="openBebasNominalModal()" class="w-full py-2 px-3 rounded-xl bg-white dark:bg-gray-900 border border-emerald-300 dark:border-emerald-700 text-emerald-700 dark:text-emerald-300 text-[10.5px] font-extrabold flex items-center justify-between active:scale-[0.98] transition">
              <span><i class="fas fa-money-bill-transfer mr-1.5"></i>Cairkan Saldo API 4 ke E-Wallet</span>
              <i class="fas fa-arrow-right text-[10px]"></i>
            </button>
          </div>
          <button id="iuCreateBtn" type="button" onclick="createIsiUangQris()" class="btn btn-p w-full mt-4 !py-3.5 text-sm shadow-lg shadow-blue-600/30"><i class="fas fa-qrcode"></i> Buat Barcode QRIS Pelanggan</button>
        </div>
        <div class="card p-4 rounded-3xl mt-4">
          <div class="flex items-center justify-between mb-2.5">
            <div class="font-extrabold text-xs text-gray-800 dark:text-white"><i class="fas fa-receipt text-blue-600 mr-1.5"></i>Riwayat QRIS Toko Hari Ini</div>
            <button onclick="switchKasirTab('rekap_qris')" class="text-[10.5px] font-bold text-blue-600">Rekap QRIS →</button>
    
          </div>
          ${sum.items.length ? `<div class="space-y-2">${sum.items.map(t => { const st = String(t.status || 'PENDING').toUpperCase(); const bc = st === 'BERHASIL' ? 'b-ok' : (st === 'GAGAL' ? 'b-no' : 'b-wa'); return `<div onclick="openTrxDetail('${esc(t.refid_h2h)}')" class="cursor-pointer flex items-center justify-between gap-2 p-2.5 rounded-2xl bg-gray-50 dark:bg-gray-800/70 border border-gray-100 dark:border-gray-700/60 active:scale-[0.99] transition"><div class="min-w-0"><div class="font-bold text-xs truncate">${esc(t.produk_nama || 'Isi Uang QRIS Toko')}</div><div class="text-[10px] text-gray-400">${esc(String(t.created_at || '').slice(11, 16))} · <span class="font-mono">${esc(t.refid_h2h)}</span></div></div><div class="text-right shrink-0"><div class="font-extrabold text-xs text-emerald-600">+${rp(t.harga || 0)}</div><span class="badge ${bc}">${esc(st)}</span></div></div>`; }).join('')}</div>` : '<p class="text-center text-xs text-gray-400 py-4">Belum ada pembayaran QRIS toko hari ini.</p>'}
        </div>`;
    }
    async function createIsiUangQris() {
      const amt = parseInt(($('#iuNom') ? $('#iuNom').value : '').replace(/\D/g, ''), 10);
      const note = ($('#iuNote') ? $('#iuNote').value : '').trim();
      if (!amt || amt < 1000) return toast('Minimal nominal pembayaran Rp 1.000', 'err');
      const b = $('#iuCreateBtn');
      busy(b, true, 'Membuat Barcode...');
      try {
        const res = await fetch(ROOT_PREFIX + 'api/sysdatabase/topup_api.php', {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'request', type: 'ISI_UANG', amount: amt, note, session_token: ME.session_token, username: ME.username, nomorwa: ME.nomorwa, wallet: 'ppob', method: 'qris' })
        });
        const j = await res.json();
        if (j && j.status && j.data) {
          const obj = Object.assign({ time: Date.now(), username: ME.username, type: 'ISI_UANG', wallet: 'ppob', note }, j.data);
          localStorage.setItem('dt17_pending_isiuang_' + ME.username, JSON.stringify(obj));
          syncNativePendingTicket(obj);
    
          IU.ticket = obj;
          loadUserHistoryData();
          drawIsiUangTicket();
        } else {
          toast((j && j.message) || 'Gagal membuat barcode QRIS', 'err');
          busy(b, false);
        }
      } catch (e) {
        toast('Gagal menghubungi server pembayaran', 'err');
        busy(b, false);
      }
    }
    function drawIsiUangTicket() {
      stopIsiUangTimers();
      const k = IU.ticket;
      if (!k) return renderIsiUang();
      window._curIuQrisStr = String(k.qris_string || '').trim();
      window._curIuQrisImgUrl = String(k.qris_image_url || '').trim();
      const baseAmt = parseInt(k.amount || 0, 10);
      const finalAmt = parseInt(k.unique_amount || baseAmt, 10);
      const uniqCode = Math.max(0, parseInt(k.unique_code || (finalAmt - baseAmt), 10));
      const hasQr = !!(window._curIuQrisStr || window._curIuQrisImgUrl);
      const v = $('#v-isiuang');
      v.innerHTML = `<div class="-mx-4 px-4 py-3.5 bg-white dark:bg-gray-900 sticky top-0 z-10 shadow-sm border-b border-gray-100 dark:border-gray-800 flex items-center justify-between gap-2 mb-4">
          <div class="flex items-center gap-3">
            <button onclick="go('home')" class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center"><i class="fa-solid fa-arrow-left text-xs"></i></button>
            <div><h2 class="font-extrabold text-sm leading-tight">Tunjukkan ke Pelanggan</h2><p class="text-[10px] text-gray-400">Masuk Saldo API 4 PPOB</p></div>
          </div>
          <span class="badge b-wa font-mono" id="iuCd">--:--</span>
        </div>
        <div class="card p-4 rounded-3xl text-center">
          ${hasQr ? `${buildOfficialQrisPosterHtml({ posterId: 'iuQrisPoster', qrBoxId: 'iuQrBox', qrisStr: window._curIuQrisStr, amount: finalAmt, note: k.note || '', onClick: 'openIsiUangZoomModal()' })}<p class="text-[10px] text-gray-400 mt-2.5">Ketuk poster QRIS untuk mode layar penuh pelanggan</p><div class="flex gap-1.5 justify-center mt-2 flex-wrap"><button type="button" class="chip !py-1.5 !text-[10.5px] on" onclick="openIsiUangZoomModal()"><i class="fas fa-expand mr-1"></i>Layar Pelanggan</button><button type="button" class="chip !py-1.5 !text-[10.5px]" onclick="downloadIsiUangQrisPng()"><i class="fas fa-download mr-1"></i>Simpan Poster</button><button type="button" class="chip !py-1.5 !text-[10.5px]" onclick="copyText('${finalAmt}')"><i class="fas fa-copy mr-1"></i>Nominal</button></div>` : `<div class="p-3.5 rounded-2xl bg-blue-50 border border-blue-200 text-xs text-blue-800 font-semibold">Barcode QRIS hanya tersimpan di perangkat pembuat tiket. Silakan batalkan dan buat barcode baru.</div>`}
          <div class="mt-3 p-2.5 rounded-2xl bg-gray-50 dark:bg-gray-800/80 border border-gray-100 dark:border-gray-700 text-[10.5px] text-gray-600 dark:text-gray-300 flex items-center justify-between gap-2">
            <span>Belanja: <b>${rp(baseAmt)}</b> · Unik: <b class="text-blue-600">+${uniqCode}</b></span>
            <span class="text-emerald-700 dark:text-emerald-400 font-extrabold">Masuk: ${rp(k.credit_amount || finalAmt)}</span>
          </div>
          <div id="iuPollSt" class="mt-3 p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 text-[11px] text-emerald-700 dark:text-emerald-300 font-bold">🔄 Menunggu pelanggan membayar... (cek otomatis setiap 4 detik)</div>
          <div class="grid grid-cols-2 gap-2 mt-3">
            <button id="iuCheckNowBtn" type="button" class="btn btn-o !py-2.5 text-xs" onclick="checkIsiUangStatusOnce(this)"><i class="fas fa-rotate"></i> Cek Status</button>
            <button id="iuCancelBtn" type="button" class="btn btn-r !py-2.5 text-xs" onclick="cancelIsiUangTicket()"><i class="fas fa-xmark"></i> Batalkan</button>
          </div>
        </div>`;
      const qb = $('#iuQrBox');
      if (qb) renderQrisCodeInto(qb, window._curIuQrisStr, window._curIuQrisImgUrl, 186);
      const expAt = (k.time || Date.now()) + 3600 * 1000;
      const tick = () => {
        const s = Math.max(0, Math.floor((expAt - Date.now()) / 1000));
        const e = $('#iuCd');
        if (!e) return stopIsiUangTimers();
        e.textContent = `⏱ ${String(Math.floor(s / 60)).padStart(2, '0')}:${String(s % 60).padStart(2, '0')}`;
        if (s <= 0) { stopIsiUangTimers(); localStorage.removeItem('dt17_pending_isiuang_' + ME.username); IU.ticket = null; toast('Barcode QRIS kedaluwarsa', 'info'); renderIsiUang(); }
      };
      tick();
      IU.timer = setInterval(tick, 1000);
      IU.poll = setInterval(() => {
        if ((TAB !== 'isiuang' && TAB !== 'kasir') || !IU.ticket) return stopIsiUangTimers();
    
        checkIsiUangStatusOnce(null);
      }, 4000);
    }
    async function checkIsiUangStatusOnce(btn) {
      if (!IU.ticket || !IU.ticket.id || IU._checking) return;
      const curTicket = IU.ticket;
      IU._checking = true;
      if (btn) busy(btn, true, 'Cek...');
      try {
        const res = await fetch(ROOT_PREFIX + 'api/sysdatabase/topup_api.php', {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'check_indopay_status', topup_id: curTicket.id })
        });
        const d = await res.json();
        if (d && d.paid) {
          stopIsiUangTimers();
          localStorage.removeItem('dt17_pending_isiuang_' + ME.username);
          clearNativePendingTicket(curTicket.id);
          IU.ticket = null;
          playIsiUangSuccessTone();
          toast('Pembayaran QRIS masuk ke Saldo PPOB (API 4)!', 'ok');
          if (typeof announceDepositSound === 'function') announceDepositSound(d.unique_amount || curTicket.unique_amount || d.credit_amount || curTicket.amount, curTicket.id, true);
          await Promise.all([loadMe(), loadUserHistoryData()]);
          if (TAB === 'isiuang' || (TAB === 'kasir' && KS.tab === 'qris')) drawIsiUangPaidScreen(Object.assign({}, curTicket, { credit_amount: d.credit_amount || curTicket.credit_amount || curTicket.unique_amount }));
          return;
        }
        if (d && d.is_failed) {
          stopIsiUangTimers();
          localStorage.removeItem('dt17_pending_isiuang_' + ME.username);
          clearNativePendingTicket(curTicket.id);
          IU.ticket = null;
          toast('Transaksi QRIS dibatalkan atau ditolak', 'err');
          await loadUserHistoryData();
          if (TAB === 'isiuang' || (TAB === 'kasir' && KS.tab === 'qris')) renderIsiUang();
          return;
        }
        if (d && d.auto_claim === false && $('#iuPollSt')) {
          $('#iuPollSt').textContent = 'ℹ️ Menunggu konfirmasi verifikasi Admin...';
        } else if (btn) {
          toast('Pembayaran pelanggan belum terdeteksi, mohon tunggu sebentar', 'info');
        }
      } catch (e) {
        if (btn) toast('Gagal memeriksa status', 'err');
      } finally {
        IU._checking = false;
        if (btn) busy(btn, false);
      }
    }
    function drawIsiUangPaidScreen(k) {
      stopIsiUangTimers();
      const masuk = parseInt(k.credit_amount || k.unique_amount || k.amount || 0, 10);
      const saldoPpob = getWalletSaldo('api4');
      const nowStr = new Date().toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
      const v = $('#v-isiuang');
      v.innerHTML = `<div class="-mx-4 px-4 py-3.5 bg-white dark:bg-gray-900 sticky top-0 z-10 shadow-sm border-b border-gray-100 dark:border-gray-800 flex items-center gap-3 mb-4">
          <button onclick="go('home')" class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center"><i class="fa-solid fa-arrow-left text-xs"></i></button>
          <h2 class="font-extrabold text-base">Pembayaran Lunas</h2>
        </div>
        <div class="card p-6 rounded-3xl text-center">
          <div class="w-20 h-20 rounded-full bg-emerald-500 text-white grid place-items-center text-4xl mx-auto shadow-lg shadow-emerald-500/30 mb-3"><i class="fas fa-check"></i></div>
          <h3 class="font-black text-xl text-emerald-600">PEMBAYARAN BERHASIL</h3>
          <p class="text-xs text-gray-500 mt-1">Dana pelanggan otomatis masuk ke <b>Saldo API 4 PPOB</b></p>
          <div class="text-3xl font-black text-gray-900 dark:text-white mt-3">+${rp(masuk)}</div>
          <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-4 text-xs mt-4 space-y-2 text-left border border-gray-100 dark:border-gray-700">
            <div class="flex justify-between"><span class="text-gray-500">ID Transaksi</span><b class="font-mono">${esc(k.id || '-')}</b></div>
            <div class="flex justify-between"><span class="text-gray-500">Waktu</span><b>${esc(nowStr)}</b></div>
            ${k.note ? `<div class="flex justify-between gap-2"><span class="text-gray-500">Catatan</span><b class="text-right">${esc(k.note)}</b></div>` : ''}
            <div class="flex justify-between border-t border-gray-200 dark:border-gray-700 pt-2"><span class="text-gray-500">Saldo API 4 PPOB</span><b class="text-blue-600">${rp(saldoPpob)}</b></div>
          </div>
          <div class="space-y-2.5 mt-5">
            <button type="button" class="btn btn-p w-full !py-3.5" onclick="IU.ticket=null;renderIsiUang()"><i class="fas fa-qrcode"></i> Buat QRIS Pelanggan Berikutnya</button>
            <div class="grid grid-cols-2 gap-2">
              <button type="button" id="iuPaidRcBtn" class="btn btn-o !py-2.5 text-xs"><i class="fas fa-print"></i> Cetak Struk</button>
              <button type="button" class="btn btn-g !py-2.5 text-xs" onclick="go('home')"><i class="fas fa-house"></i> Beranda</button>
            </div>
          </div>
        </div>`;
      const rcBtn = $('#iuPaidRcBtn');
      if (rcBtn) {
        rcBtn.onclick = () => openReceipt({ refid_h2h: k.id || 'QRIS', created_at: nowStr, produk_nama: 'Pembayaran QRIS Toko' + (k.note ? ' (' + k.note + ')' : ''), target: 'QRIS KASIR', harga: masuk, status: 'BERHASIL', sn: 'LUNAS QRIS' });
      }
    }
    async function cancelIsiUangTicket() {
      if (!IU.ticket || !confirm('Batalkan barcode QRIS pelanggan ini?')) return;
      const idToCancel = IU.ticket.id;
      clearNativePendingTicket(idToCancel);
    
      stopIsiUangTimers();
      try {
        await fetch(ROOT_PREFIX + 'api/sysdatabase/topup_api.php', {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'cancel', topup_id: idToCancel, id: idToCancel, session_token: ME.session_token, username: ME.username })
        });
      } catch (e) {}
      localStorage.removeItem('dt17_pending_isiuang_' + ME.username);
      IU.ticket = null;
      await loadUserHistoryData();
      toast('Barcode QRIS dibatalkan', 'info');
      renderIsiUang();
    }
    
    let _dt17ResolvedSoundDir = '';
    const DT17_SOUND_CANDIDATES = ['/sound/', ROOT_PREFIX + 'sound/', 'sound/', '/sound/sound/', ROOT_PREFIX + 'sound/sound/'];
    const DT17_VOICE_DIGITS = ['nol_2.ogg','satu_2.ogg','dua_2.ogg','tiga_2.ogg','empat_2.ogg','lima_2.ogg','enam_2.ogg','tujuh_2.ogg','delapan_2.ogg','sembilan_2.ogg'];
    let _dt17VoiceQueue = [];
    let _dt17VoicePlaying = false;
    let _dt17VoiceCtx = null;
    const _dt17VoiceBufCache = new Map();
    let _dt17HistVoiceInit = false;
    function isTrxNotifSoundEnabled() {
      return localStorage.getItem('dt17_trx_notif_sound') !== '0';
    }
    function setTrxNotifSoundEnabled(on) {
      const val = !!on;
      localStorage.setItem('dt17_trx_notif_sound', val ? '1' : '0');
      try { if (window.DompulApp && typeof window.DompulApp.setTrxNotifSoundEnabled === 'function') window.DompulApp.setTrxNotifSoundEnabled(val); } catch (e) {}
    }
    async function playTrxNotifSound(forcePlay = false, forVoicePrefix = false) {
      if (!forcePlay && !isTrxNotifSoundEnabled()) return false;
      if (isDompulNativeApp() && window.DompulApp && typeof window.DompulApp.playNotifSound === 'function') {
        try {
          const res = window.DompulApp.playNotifSound();
          if (res !== false && res !== 'false' && res !== 0) {
            if (forVoicePrefix) await new Promise(r => setTimeout(r, 900));
            return true;
          }
        } catch (e) {}
      }
      const baseDir = await resolveVoiceSoundDir(false);
      if (!baseDir) return false;
      try {
        return await playOneAudioFile(baseDir + 'notif.ogg');
      } catch (e) {
        return false;
      }
    }
    
    function isVoiceNotifEnabled() {
      return localStorage.getItem('dt17_iu_sound') !== '0';
    }
    function setVoiceNotifEnabled(on) {
      const val = !!on;
      localStorage.setItem('dt17_iu_sound', val ? '1' : '0');
      try { if (window.DompulApp && typeof window.DompulApp.setSoundEnabled === 'function') window.DompulApp.setSoundEnabled(val); } catch (e) {}
    
      if (typeof IU !== 'undefined') IU.sound = val;
      const iuBtn = $('#iuSoundBtn');
      if (iuBtn) iuBtn.innerHTML = val ? '<i class="fas fa-volume-high text-emerald-600"></i>' : '<i class="fas fa-volume-xmark text-gray-400"></i>';
      const akBadge = $('#akunSoundBadge');
      if (akBadge) {
        akBadge.className = 'badge ' + (val ? 'b-ok' : 'b-no');
        akBadge.textContent = val ? 'ON' : 'OFF';
      }
    }
    function getVoiceAudioCtx() {
      try {
        const AC = window.AudioContext || window.webkitAudioContext;
        if (!AC) return null;
        if (!_dt17VoiceCtx) _dt17VoiceCtx = new AC();
        if (_dt17VoiceCtx.state === 'suspended') _dt17VoiceCtx.resume().catch(() => {});
        return _dt17VoiceCtx;
      } catch (e) { return null; }
    }
    function unlockVoiceAudio() {
      try {
        const ctx = getVoiceAudioCtx();
        if (ctx) {
          const buf = ctx.createBuffer(1, 1, 22050);
          const src = ctx.createBufferSource();
          src.buffer = buf;
          src.connect(ctx.destination);
          src.start(0);
        }
      } catch (e) {}
    }
    ['pointerdown','touchstart','click'].forEach(ev => window.addEventListener(ev, unlockVoiceAudio, { passive: true }));
    function getVoicedRefs() {
      try { const a = JSON.parse(localStorage.getItem('dt17_voiced_refs_v1') || '[]'); return Array.isArray(a) ? a : []; } catch (e) { return []; }
    }
    function hasVoicedRef(refId) {
      if (!refId) return false;
      return getVoicedRefs().includes(String(refId));
    }
    function markVoicedRef(refId) {
      if (!refId) return;
      const arr = getVoicedRefs();
      const s = String(refId);
      if (!arr.includes(s)) {
        arr.push(s);
        try { localStorage.setItem('dt17_voiced_refs_v1', JSON.stringify(arr.slice(-100))); } catch (e) {}
        try { if (window.DompulApp && typeof window.DompulApp.markVoicedRef === 'function') window.DompulApp.markVoicedRef(s); } catch (e) {}
    
      }
    }
    async function resolveVoiceSoundDir(force = false) {
      if (_dt17ResolvedSoundDir && !force) return _dt17ResolvedSoundDir;
      for (const dir of DT17_SOUND_CANDIDATES) {
        try {
          const r = await _origFetch(dir + 'rupiah_2.ogg', { method: 'GET', cache: 'no-cache' });
          if (r && r.ok) {
            const ct = String(r.headers.get('content-type') || '').toLowerCase();
            if (!ct.includes('text/html')) {
              _dt17ResolvedSoundDir = dir;
              return dir;
            }
          }
        } catch (e) {}
      }
      return '';
    }
    function terbilangAudioFiles(amount) {
      let n = Math.round(Number(amount) || 0);
      const out = [];
      if (n < 0) { out.push('minus.mp3'); n = Math.abs(n); }
      if (n === 0) return ['nol_2.ogg', 'rupiah_2.ogg'];
      const pushUnder1000 = x => {
        x = Math.floor(x);
        if (x >= 100) {
          const r = Math.floor(x / 100);
          if (r === 1) out.push('seratus_2.ogg');
          else out.push(DT17_VOICE_DIGITS[r], 'ratus_2.ogg');
          x %= 100;
        }
        if (x >= 20) {
          const p = Math.floor(x / 10);
          out.push(DT17_VOICE_DIGITS[p], 'puluh_2.ogg');
          x %= 10;
        } else if (x >= 12) {
          out.push(DT17_VOICE_DIGITS[x - 10], 'belas_2.ogg');
          return;
        } else if (x === 11) {
          out.push('sebelas_2.ogg');
          return;
        } else if (x === 10) {
          out.push('sepuluh_2.ogg');
          return;
        }
        if (x > 0) out.push(DT17_VOICE_DIGITS[x]);
      };
      const scales = [[1000000000000, 'triliun.mp3'], [1000000000, 'miliar.mp3'], [1000000, 'juta_2.ogg']];
      for (const [div, file] of scales) {
        if (n >= div) {
          const q = Math.floor(n / div);
          pushUnder1000(q);
          out.push(file);
          n %= div;
        }
      }
      if (n >= 1000) {
        const rb = Math.floor(n / 1000);
        if (rb === 1) out.push('seribu_2.ogg');
        else { pushUnder1000(rb); out.push('ribu_2.ogg'); }
        n %= 1000;
      }
      if (n > 0) pushUnder1000(n);
      out.push('rupiah_2.ogg');
      return out;
    }
    async function playViaWebAudio(url) {
      const ctx = getVoiceAudioCtx();
      if (!ctx) return false;
      if (ctx.state === 'suspended') {
        try { await ctx.resume(); } catch (e) {}
      }
      let audioBuf = _dt17VoiceBufCache.get(url);
      if (!audioBuf) {
        const res = await _origFetch(url, { cache: 'force-cache' });
        if (!res || !res.ok) return false;
        const ct = String(res.headers.get('content-type') || '').toLowerCase();
        if (ct.includes('text/html')) return false;
        const arrBuf = await res.arrayBuffer();
        if (!arrBuf || arrBuf.byteLength < 100) return false;
        audioBuf = await new Promise((resolve, reject) => {
          const p = ctx.decodeAudioData(arrBuf.slice(0), resolve, reject);
          if (p && typeof p.then === 'function') p.then(resolve, reject);
        });
        _dt17VoiceBufCache.set(url, audioBuf);
      }
      return await new Promise(resolve => {
        let done = false;
        const finish = ok => { if (done) return; done = true; clearTimeout(tmo); resolve(ok); };
        const ms = Math.max(1500, Math.ceil((audioBuf.duration || 1) * 1000) + 1200);
        const tmo = setTimeout(() => finish(true), ms);
        try {
          const src = ctx.createBufferSource();
          src.buffer = audioBuf;
          src.connect(ctx.destination);
          src.onended = () => finish(true);
          src.start(0);
        } catch (e) { finish(false); }
      });
    }
    function playViaHtmlAudio(url) {
      return new Promise(resolve => {
        let done = false;
        const finish = ok => { if (done) return; done = true; clearTimeout(tmo); resolve(ok); };
        const tmo = setTimeout(() => finish(false), 4500);
        try {
          const a = new Audio();
          a.preload = 'auto';
          a.onended = () => finish(true);
          a.onerror = () => finish(false);
          a.src = url;
          const p = a.play();
          if (p && typeof p.catch === 'function') p.catch(() => finish(false));
        } catch (e) { finish(false); }
      });
    }
    async function playOneAudioFile(url) {
      try {
        const okWeb = await playViaWebAudio(url);
        if (okWeb) return true;
      } catch (e) {}
      return await playViaHtmlAudio(url);
    }
    async function drainVoiceQueue() {
      if (_dt17VoicePlaying) return;
      _dt17VoicePlaying = true;
      try {
        while (_dt17VoiceQueue.length) {
          const job = _dt17VoiceQueue.shift();
          if (!job || !job.amount) continue;
          const baseDir = await resolveVoiceSoundDir(!!job.forceTest);
          const diagEl = $('#sndDiagTxt');
          if (!baseDir) {
            if (diagEl) diagEl.innerHTML = '<span class="text-rose-600 font-bold">❌ File rupiah_2.ogg tidak ditemukan di /sound/ atau ../sound/. Pastikan isi sound.zip diekstrak ke public_html/sound/</span>';
            if (job.forceTest) toast('File audio tidak ditemukan di public_html/sound/', 'err');
            continue;
          }
          if (diagEl) diagEl.innerHTML = '<span class="text-emerald-600 font-bold">✅ Folder audio aktif: ' + esc(baseDir) + '</span>';
          const playedNotif = await playTrxNotifSound(true, true);
          if (!playedNotif && !job.skipChime && typeof playIsiUangSuccessTone === 'function') {
            playIsiUangSuccessTone();
            await new Promise(r => setTimeout(r, 380));
          } else {
            await new Promise(r => setTimeout(r, 120));
          }
          const files = terbilangAudioFiles(job.amount);
          let okCnt = 0;
          for (const f of files) {
            const ok = await playOneAudioFile(baseDir + f);
            if (ok) okCnt++;
          }
          if (okCnt === 0 && job.forceTest) {
            toast('Gagal memutar file audio di ' + baseDir + ' (cek format/izin suara browser)', 'err');
          }
          await new Promise(r => setTimeout(r, 200));
        }
      } finally {
        _dt17VoicePlaying = false;
      }
    }
    function announceDepositSound(amount, refId = '', skipChime = false, forceTest = false) {
      const val = Math.round(Number(amount) || 0);
      if (val <= 0) return;
      if (!forceTest && !isVoiceNotifEnabled()) return;
      if (!forceTest && refId) {
    if (hasVoicedRef(refId)) return;
    markVoicedRef(refId);
      }
      if (isDompulNativeApp() && window.DompulApp && typeof window.DompulApp.speakAmount === 'function') {
        (async () => {
          try { await playTrxNotifSound(true, true); } catch (e) {}
          try { window.DompulApp.speakAmount(val, String(refId || ''), true, !!forceTest); } catch (e) {}
        })();
        return;
      }
      _dt17VoiceQueue.push({ amount: val, skipChime: !!skipChime, forceTest: !!forceTest });
    
      drainVoiceQueue();
    }
    function checkNewlyPaidTopupsForVoice(list) {
      if (!Array.isArray(list)) return;
      if (!_dt17HistVoiceInit) {
        _dt17HistVoiceInit = true;
        list.forEach(t => {
          if (t && t.refid_h2h && String(t.status || '').toUpperCase() === 'BERHASIL' && isHistTopup(t)) markVoicedRef(t.refid_h2h);
        });
        return;
      }
      list.forEach(t => {
        if (!t || !t.refid_h2h) return;
        if (String(t.status || '').toUpperCase() !== 'BERHASIL') return;
        if (!isHistTopup(t)) return;
        if (hasVoicedRef(t.refid_h2h)) return;
        const nom = Number(t.total_transfer || t.harga || 0);
        if (nom > 0) announceDepositSound(nom, t.refid_h2h, false, false);
      });
    }
    function openSoundSettingsModal() {
      const isOn = isVoiceNotifEnabled();
      const m = modal(`<h3 class="font-black text-lg mb-1"><i class="fas fa-volume-high text-emerald-600 mr-1.5"></i>Pengaturan Suara Notifikasi</h3>
        <p class="text-xs text-gray-500 mb-4">Otomatis menyebutkan nominal pembayaran (termasuk kode unik) saat saldo Topup atau QRIS Isi Uang masuk.</p>
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3 mb-4">
          <div>
            <div class="font-extrabold text-sm text-slate-800">Suara Nominal Masuk</div>
            <div id="sndStatTxt" class="text-[11px] font-bold ${isOn ? 'text-emerald-600' : 'text-rose-500'}">${isOn ? 'Aktif (Default ON)' : 'Nonaktif (OFF)'}</div>
          </div>
          <label class="relative inline-flex items-center cursor-pointer">
            <input id="sndToggleInp" type="checkbox" class="sr-only peer" ${isOn ? 'checked' : ''}>
            <div class="w-12 h-7 bg-gray-300 rounded-full peer peer-checked:bg-emerald-500 after:content-[''] after:absolute after:top-[3px] after:left-[3px] after:bg-white after:rounded-full after:h-[22px] after:w-[22px] after:transition-all peer-checked:after:translate-x-5"></div>
          </label>
        </div>
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3 mb-4">
          <div class="min-w-0">
            <div class="font-extrabold text-sm text-slate-800">Nada Dering Perubahan Status Transaksi</div>
            <div id="trxSndStatTxt" class="text-[11px] font-bold ${isTrxNotifSoundEnabled() ? 'text-emerald-600' : 'text-rose-500'}">${isTrxNotifSoundEnabled() ? 'Aktif (Default ON)' : 'Nonaktif (OFF)'}</div>
            <button id="trxSndTestBtn" type="button" class="mt-1.5 inline-flex items-center gap-1 text-[10.5px] font-bold text-blue-600 hover:underline"><i class="fas fa-play text-[9px]"></i> Tes Nada Dering</button>
          </div>
          <label class="relative inline-flex items-center cursor-pointer shrink-0">
            <input id="trxSndToggleInp" type="checkbox" class="sr-only peer" ${isTrxNotifSoundEnabled() ? 'checked' : ''}>
            <div class="w-12 h-7 bg-gray-300 rounded-full peer peer-checked:bg-emerald-500 after:content-[''] after:absolute after:top-[3px] after:left-[3px] after:bg-white after:rounded-full after:h-[22px] after:w-[22px] after:transition-all peer-checked:after:translate-x-5"></div>
          </label>
        </div>
    
        <div class="p-3.5 rounded-2xl bg-blue-50 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800 text-xs space-y-2">
          <label class="font-bold text-blue-700 dark:text-blue-300 block">Uji Coba Suara Nominal (Rp)</label>
          <div class="flex gap-2">
            <input id="sndTestNom" class="inp !py-2 font-black text-sm" inputmode="numeric" value="25317" placeholder="Contoh: 25317">
            <button id="sndTestBtn" type="button" class="btn btn-p !py-2 !px-3.5 text-xs shrink-0"><i class="fas fa-play"></i> Tes</button>
          </div>
          <div id="sndDiagTxt" class="text-[10.5px] text-gray-500">🔍 Mengecek folder audio public_html/sound/...</div>
        </div>
        <button class="btn btn-g w-full mt-4 text-xs" onclick="closeTop()">Tutup</button>`);
        if (isDompulNativeApp() && window.DompulApp && typeof window.DompulApp.speakAmount === 'function') {
    const el = $('#sndDiagTxt', m);
    if (el) el.innerHTML = '<span class="text-emerald-600 font-bold">✅ Mode Aplikasi Aktif: Audio offline lokal APK (assets/sound/)</span>';
      } else resolveVoiceSoundDir(true).then(dir => {
    const el = $('#sndDiagTxt', m);
    if (!el) return;
    el.innerHTML = dir
      ? '<span class="text-emerald-600 font-bold">✅ Folder audio aktif: ' + esc(dir) + '</span>'
      : '<span class="text-rose-600 font-bold">❌ File rupiah_2.ogg belum ditemukan di /sound/ maupun ../sound/.</span>';
    
      });
      $('#sndToggleInp', m).onchange = function() {
        setVoiceNotifEnabled(this.checked);
        const st = $('#sndStatTxt', m);
        if (st) {
          st.className = 'text-[11px] font-bold ' + (this.checked ? 'text-emerald-600' : 'text-rose-500');
          st.textContent = this.checked ? 'Aktif (Default ON)' : 'Nonaktif (OFF)';
        }
        toast(this.checked ? 'Suara notifikasi diaktifkan' : 'Suara notifikasi dimatikan', 'ok');
      };
      $('#trxSndToggleInp', m).onchange = function() {
        setTrxNotifSoundEnabled(this.checked);
        const st = $('#trxSndStatTxt', m);
        if (st) {
          st.className = 'text-[11px] font-bold ' + (this.checked ? 'text-emerald-600' : 'text-rose-500');
          st.textContent = this.checked ? 'Aktif (Default ON)' : 'Nonaktif (OFF)';
        }
        toast(this.checked ? 'Nada dering perubahan status transaksi aktif' : 'Nada dering perubahan status transaksi dimatikan', 'ok');
      };
      $('#trxSndTestBtn', m).onclick = async () => {
        unlockVoiceAudio();
        const ok = await playTrxNotifSound(true, false);
        toast(ok ? 'Memutar nada dering notifikasi (notif.ogg)' : 'File notif.ogg tidak ditemukan di aplikasi maupun hosting', ok ? 'info' : 'err');
      };
    
      $('#sndTestNom', m).oninput = function() { this.value = this.value.replace(/\D/g, ''); };
      $('#sndTestBtn', m).onclick = () => {
        const nom = parseInt(($('#sndTestNom', m).value || '').replace(/\D/g, ''), 10) || 0;
        if (nom <= 0) return toast('Masukkan nominal untuk tes suara', 'err');
        unlockVoiceAudio();
        announceDepositSound(nom, '', false, true);
        toast('Memutar suara: ' + rp(nom), 'info');
      };
    }
    // ========================================================================
    // KASIR GABUNGAN (QRIS TOKO + PEMBUKUAN MANUAL + REKAP QRIS)
    // ========================================================================
    let KS = { tab: 'qris', month: getTodayWIB().slice(0, 7), qrisMonth: getTodayWIB().slice(0, 7), typeFilter: 'all', search: '', selectMode: false, selected: new Set(), records: [], summary: { total_in: 0, total_out: 0, net: 0, count: 0 }, loading: false };
    const ID_MONTHS = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    function fmtMonthLabel(ym) {
      const p = String(ym || '').split('-');
      if (p.length !== 2) return ym || '-';
      const m = parseInt(p[1], 10) - 1;
      return (ID_MONTHS[m] || p[1]) + ' ' + p[0];
    }
    function shiftYearMonth(ym, delta) {
      const p = String(ym || getTodayWIB().slice(0, 7)).split('-');
      const d = new Date(parseInt(p[0], 10), parseInt(p[1], 10) - 1 + delta, 1);
      return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0');
    }
    function switchKasirTab(t) {
      KS.tab = t;
      if (t !== 'qris' && typeof stopIsiUangTimers === 'function') stopIsiUangTimers();
      renderKasir();
    }
    async function kasirApi(action, payload = {}) {
      const res = await fetch(ROOT_PREFIX + 'datakasir/kasir.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Session-Token': ME ? ME.session_token : '' },
        body: JSON.stringify(Object.assign({ action, session_token: ME ? ME.session_token : '' }, payload))
      });
      return await res.json();
    }
    async function loadKasirMonthData() {
      if (!ME) return;
      KS.loading = true;
      drawKasirBukuBody();
      try {
        const j = await kasirApi('list', { month: KS.month });
        if (j && j.status) {
          KS.records = Array.isArray(j.data) ? j.data : [];
          KS.summary = j.summary || { total_in: 0, total_out: 0, net: 0, count: 0 };
        } else {
          toast((j && j.message) || 'Gagal memuat data kasir', 'err');
        }
      } catch (e) { toast('Gagal menghubungi API kasir', 'err'); }
      finally { KS.loading = false; drawKasirBukuBody(); }
    }
    function renderKasir() {
      if (!ME) return;
      const v = $('#v-kasir');
      const vi = $('#v-isiuang');
      v.innerHTML = `<div class="-mx-4 px-4 pt-3.5 pb-3 bg-white dark:bg-gray-900 sticky top-0 z-20 shadow-sm border-b border-gray-100 dark:border-gray-800 mb-3">
        <div class="flex items-center justify-between gap-2 mb-3">
          <div class="flex items-center gap-2.5">
            <button onclick="go('home')" class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-300"><i class="fa-solid fa-arrow-left text-xs"></i></button>
            <div><h2 class="font-extrabold text-base text-gray-800 dark:text-white leading-tight">Kasir</h2><p class="text-[10px] text-gray-400">QRIS Toko, Pembukuan &amp; Rekap Bulanan</p></div>
          </div>
          <button id="iuSoundBtn" onclick="toggleIsiUangSound()" title="Suara Notifikasi Lunas" class="w-9 h-9 rounded-xl bg-gray-100 dark:bg-gray-800 grid place-items-center text-sm shrink-0">${IU.sound ? '<i class="fas fa-volume-high text-emerald-600"></i>' : '<i class="fas fa-volume-xmark text-gray-400"></i>'}</button>
        </div>
        <div class="grid grid-cols-3 gap-1.5 bg-gray-100 dark:bg-gray-800 p-1 rounded-2xl">
          <button type="button" onclick="switchKasirTab('qris')" class="py-2 rounded-xl text-[11px] font-extrabold transition ${KS.tab === 'qris' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-500 dark:text-gray-400'}"><i class="fas fa-qrcode mr-1"></i>Isi Uang</button>
          <button type="button" onclick="switchKasirTab('buku')" class="py-2 rounded-xl text-[11px] font-extrabold transition ${KS.tab === 'buku' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-500 dark:text-gray-400'}"><i class="fas fa-book mr-1"></i>Kasir</button>
          <button type="button" onclick="switchKasirTab('rekap_qris')" class="py-2 rounded-xl text-[11px] font-extrabold transition ${KS.tab === 'rekap_qris' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-500 dark:text-gray-400'}"><i class="fas fa-chart-pie mr-1"></i>Rekap QRIS</button>
        </div>
      </div>
      <div id="kasirSubBody"></div>`;
      if (KS.tab === 'qris') {
        $('#kasirSubBody').innerHTML = '';
        if (vi) { vi.classList.remove('hidden'); renderIsiUang(); const topBar = vi.querySelector('.-mx-4'); if (topBar) topBar.classList.add('hidden'); }
      } else {
        if (vi) vi.classList.add('hidden');
        if (KS.tab === 'buku') { loadKasirMonthData(); }
        else { drawKasirRekapQris(); }
      }
    }
    function drawKasirBukuBody() {
      const box = $('#kasirSubBody');
      if (!box || KS.tab !== 'buku') return;
      const s = KS.summary || { total_in: 0, total_out: 0, net: 0, count: 0 };
      const q = (KS.search || '').toLowerCase().trim();
      const list = (KS.records || []).filter(r => {
        if (KS.typeFilter !== 'all' && r.type !== KS.typeFilter) return false;
        if (q && !((r.title || '') + ' ' + (r.note || '') + ' ' + (r.date || '')).toLowerCase().includes(q)) return false;
        return true;
      });
      const groups = {};
      list.forEach(r => { const k = r.date || '-'; (groups[k] = groups[k] || []).push(r); });
      const listHtml = KS.loading
        ? '<div class="card p-8 text-center"><div class="w-8 h-8 border-4 border-blue-200 border-t-blue-600 rounded-full spin mx-auto"></div><p class="text-xs text-gray-400 mt-2">Memuat pembukuan...</p></div>'
        : (!list.length
          ? '<div class="card p-8 text-center text-xs text-gray-400">Belum ada catatan kasir pada bulan ' + esc(fmtMonthLabel(KS.month)) + '.</div>'
          : Object.entries(groups).map(([dt, rows]) => `<div class="mb-3"><div class="text-[10px] font-extrabold text-blue-700 dark:text-blue-400 px-1 mb-1.5">${esc(getHistDayLabel(dt + ' 00:00:00'))} · ${esc(dt)} (${rows.length})</div><div class="space-y-2">${rows.map(r => {
              const isIn = r.type !== 'out';
              const chk = KS.selected.has(r.id);
              return `<div class="card p-3 rounded-2xl border-l-4 ${isIn ? 'border-l-emerald-500' : 'border-l-rose-500'} flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                  ${KS.selectMode ? `<input type="checkbox" ${chk ? 'checked' : ''} onchange="toggleKasirSelect('${esc(r.id)}',this.checked)" class="w-4 h-4 accent-blue-600 shrink-0">` : `<div class="w-9 h-9 rounded-xl grid place-items-center shrink-0 ${isIn ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600'}"><i class="fas ${isIn ? 'fa-arrow-down' : 'fa-arrow-up'} text-xs"></i></div>`}
                  <div class="min-w-0">
                    <div class="font-bold text-xs text-gray-800 dark:text-white truncate">${esc(r.title)}</div>
                    ${r.note ? `<div class="text-[10px] text-gray-500 truncate">${esc(r.note)}</div>` : ''}
                    <div class="text-[9.5px] text-gray-400">${esc(r.time || '')} · ${isIn ? 'Pemasukan' : 'Pengeluaran'}</div>
                  </div>
                </div>
                <div class="text-right shrink-0">
                  <div class="font-extrabold text-xs ${isIn ? 'text-emerald-600' : 'text-rose-600'}">${isIn ? '+' : '-'}${rp(r.amount)}</div>
                  <div class="flex items-center justify-end gap-1 mt-1">
                    <button type="button" onclick="openKasirFormModal('${isIn ? 'in' : 'out'}','${esc(r.id)}')" class="w-6 h-6 rounded-lg bg-amber-50 text-amber-600 border border-amber-200 grid place-items-center text-[10px]" title="Edit"><i class="fas fa-pen"></i></button>
                    <button type="button" onclick="deleteKasirSingle('${esc(r.id)}')" class="w-6 h-6 rounded-lg bg-rose-50 text-rose-600 border border-rose-200 grid place-items-center text-[10px]" title="Hapus"><i class="fas fa-trash"></i></button>
                  </div>
                </div>
              </div>`;
            }).join('')}</div></div>`).join(''));
      box.innerHTML = `
        <div class="card p-3 rounded-2xl mb-3 flex items-center justify-between gap-2">
          <button type="button" onclick="KS.month=shiftYearMonth(KS.month,-1);KS.selected.clear();loadKasirMonthData()" class="w-9 h-9 rounded-xl bg-gray-100 dark:bg-gray-800 grid place-items-center text-xs"><i class="fas fa-chevron-left"></i></button>
          <div class="text-center"><div class="text-[9.5px] font-bold text-gray-400 uppercase">Periode Pembukuan</div><div class="font-extrabold text-sm text-blue-700 dark:text-blue-400">${esc(fmtMonthLabel(KS.month))}</div></div>
          <button type="button" onclick="KS.month=shiftYearMonth(KS.month,1);KS.selected.clear();loadKasirMonthData()" class="w-9 h-9 rounded-xl bg-gray-100 dark:bg-gray-800 grid place-items-center text-xs"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="grid grid-cols-3 gap-2 mb-3">
          <div class="card p-3 rounded-2xl text-center"><span class="text-[9px] font-bold text-gray-400 uppercase block">Pemasukan</span><b class="text-xs font-black text-emerald-600">${rp(s.total_in)}</b></div>
          <div class="card p-3 rounded-2xl text-center"><span class="text-[9px] font-bold text-gray-400 uppercase block">Pengeluaran</span><b class="text-xs font-black text-rose-600">${rp(s.total_out)}</b></div>
          <div class="card p-3 rounded-2xl text-center"><span class="text-[9px] font-bold text-gray-400 uppercase block">Saldo Bersih</span><b class="text-xs font-black ${s.net >= 0 ? 'text-blue-600' : 'text-rose-600'}">${rp(s.net)}</b></div>
        </div>
        <div class="grid grid-cols-2 gap-2 mb-3">
          <button type="button" onclick="openKasirFormModal('in')" class="btn !py-3 text-xs bg-emerald-600 text-white shadow-md shadow-emerald-600/25"><i class="fas fa-plus-circle"></i> Pemasukan</button>
          <button type="button" onclick="openKasirFormModal('out')" class="btn !py-3 text-xs bg-rose-600 text-white shadow-md shadow-rose-600/25"><i class="fas fa-minus-circle"></i> Pengeluaran</button>
        </div>
        <div class="flex gap-1.5 mb-3 flex-wrap">
          <button type="button" onclick="openKasirMonthlyRecapModal()" class="btn btn-o !py-2 !px-3 text-[11px] flex-1"><i class="fas fa-file-invoice"></i> Rekap 1 Bulan (Gambar/Print/WA)</button>
          <button type="button" onclick="KS.selectMode=!KS.selectMode;KS.selected.clear();drawKasirBukuBody()" class="btn ${KS.selectMode ? 'btn-r' : 'btn-g'} !py-2 !px-3 text-[11px]"><i class="fas fa-check-square"></i> ${KS.selectMode ? 'Batal' : 'Pilih'}</button>
        </div>
        ${KS.selectMode && KS.selected.size ? `<div class="mb-3 p-2.5 rounded-2xl bg-rose-50 border border-rose-200 flex items-center justify-between gap-2"><span class="text-xs font-bold text-rose-700">${KS.selected.size} catatan dipilih</span><button type="button" onclick="deleteKasirSelected()" class="btn btn-r !py-1.5 !px-3 text-xs"><i class="fas fa-trash"></i> Hapus Terpilih</button></div>` : ''}
        <div class="flex gap-1.5 mb-3 items-center">
          <input class="inp !py-2 !text-xs flex-1" value="${esc(KS.search)}" placeholder="🔍 Cari judul / catatan..." oninput="KS.search=this.value;drawKasirBukuBody()">
          <button type="button" onclick="KS.typeFilter='all';drawKasirBukuBody()" class="chip !py-1.5 !px-2.5 !text-[10px] ${KS.typeFilter === 'all' ? 'on' : ''}">Semua</button>
          <button type="button" onclick="KS.typeFilter='in';drawKasirBukuBody()" class="chip !py-1.5 !px-2.5 !text-[10px] ${KS.typeFilter === 'in' ? 'on' : ''}">Masuk</button>
          <button type="button" onclick="KS.typeFilter='out';drawKasirBukuBody()" class="chip !py-1.5 !px-2.5 !text-[10px] ${KS.typeFilter === 'out' ? 'on' : ''}">Keluar</button>
        </div>
        ${listHtml}`;
    }
    function toggleKasirSelect(id, on) { if (on) KS.selected.add(id); else KS.selected.delete(id); drawKasirBukuBody(); }
    function openKasirFormModal(type = 'in', editId = '') {
      const rec = editId ? (KS.records || []).find(x => x.id === editId) : null;
      const isIn = (rec ? rec.type : type) !== 'out';
      const nowD = getTodayWIB();
      const nowT = new Date().toTimeString().slice(0, 5);
      const m = modal(`<h3 class="font-black text-lg mb-1">${rec ? 'Edit Catatan Kasir' : (isIn ? 'Tambah Pemasukan' : 'Tambah Pengeluaran')}</h3>
        <div class="grid grid-cols-2 gap-2 my-3">
          <button type="button" id="kfTypeIn" class="py-2 rounded-xl text-xs font-extrabold border ${isIn ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-gray-50 text-gray-600 border-gray-200'}">+ Pemasukan</button>
          <button type="button" id="kfTypeOut" class="py-2 rounded-xl text-xs font-extrabold border ${!isIn ? 'bg-rose-600 text-white border-rose-600' : 'bg-gray-50 text-gray-600 border-gray-200'}">- Pengeluaran</button>
        </div>
        <div class="space-y-2.5 text-xs">
          <div><label class="font-bold text-gray-500 block mb-1">Judul</label><input id="kfTitle" class="inp" value="${esc(rec ? rec.title : '')}" placeholder="Contoh: Penjualan Pulsa / Beli Kertas Struk"></div>
          <div><label class="font-bold text-gray-500 block mb-1">Nominal (Rp)</label><input id="kfAmount" class="inp font-black text-base" inputmode="numeric" value="${rec ? rec.amount : ''}" placeholder="Contoh: 50000" oninput="this.value=this.value.replace(/\D/g,'')"></div>
          <div><label class="font-bold text-gray-500 block mb-1">Catatan (Opsional)</label><textarea id="kfNote" rows="2" class="inp" placeholder="Keterangan tambahan...">${esc(rec ? (rec.note || '') : '')}</textarea></div>
          <div class="grid grid-cols-2 gap-2">
            <div><label class="font-bold text-gray-500 block mb-1">Tanggal</label><input id="kfDate" type="date" class="inp !py-2" value="${esc(rec ? rec.date : nowD)}"></div>
            <div><label class="font-bold text-gray-500 block mb-1">Jam</label><input id="kfTime" type="time" class="inp !py-2" value="${esc(rec ? (rec.time || nowT) : nowT)}"></div>
          </div>
        </div>
        <div class="flex gap-2 mt-4"><button type="button" class="btn btn-g flex-1" onclick="closeTop()">Batal</button><button id="kfSaveBtn" type="button" class="btn btn-p flex-1">Simpan</button></div>`);
      let curType = isIn ? 'in' : 'out';
      const paintT = () => {
        $('#kfTypeIn', m).className = `py-2 rounded-xl text-xs font-extrabold border ${curType === 'in' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-gray-50 text-gray-600 border-gray-200'}`;
        $('#kfTypeOut', m).className = `py-2 rounded-xl text-xs font-extrabold border ${curType === 'out' ? 'bg-rose-600 text-white border-rose-600' : 'bg-gray-50 text-gray-600 border-gray-200'}`;
      };
      $('#kfTypeIn', m).onclick = () => { curType = 'in'; paintT(); };
      $('#kfTypeOut', m).onclick = () => { curType = 'out'; paintT(); };
      $('#kfSaveBtn', m).onclick = async function() {
        const title = $('#kfTitle', m).value.trim();
        const amount = parseInt($('#kfAmount', m).value || '0', 10);
        const note = $('#kfNote', m).value.trim();
        const date = $('#kfDate', m).value;
        const time = $('#kfTime', m).value;
        if (!title) return toast('Judul wajib diisi', 'err');
        if (!amount || amount <= 0) return toast('Nominal wajib lebih dari 0', 'err');
        busy(this, true, 'Menyimpan...');
        try {
          const j = await kasirApi(rec ? 'edit' : 'add', { id: rec ? rec.id : '', type: curType, title, amount, note, date, time });
          toast((j && j.message) || 'Tersimpan', j && j.status ? 'ok' : 'err');
          if (j && j.status) { m.remove(); KS.month = (date || KS.month).slice(0, 7); loadKasirMonthData(); }
        } catch (e) { toast('Gagal menyimpan data', 'err'); }
        finally { busy(this, false); }
      };
    }
    async function deleteKasirSingle(id) {
      if (!confirm('Hapus catatan kasir ini?')) return;
      try {
        const j = await kasirApi('delete', { id });
        toast((j && j.message) || 'Dihapus', j && j.status ? 'ok' : 'err');
        if (j && j.status) loadKasirMonthData();
      } catch (e) { toast('Gagal menghapus', 'err'); }
    }
    async function deleteKasirSelected() {
      const ids = Array.from(KS.selected);
      if (!ids.length || !confirm('Hapus ' + ids.length + ' catatan kasir terpilih?')) return;
      try {
        const j = await kasirApi('delete', { ids });
        toast((j && j.message) || 'Dihapus', j && j.status ? 'ok' : 'err');
        if (j && j.status) { KS.selected.clear(); KS.selectMode = false; loadKasirMonthData(); }
      } catch (e) { toast('Gagal menghapus', 'err'); }
    }
    function buildKasirRecapTextLines() {
      const s = KS.summary || { total_in: 0, total_out: 0, net: 0, count: 0 };
      const w = printerSettings.paperSize === '80' ? 48 : 32;
      const bar = '-'.repeat(w);
      const L = [
        { t: (printerSettings.storeName || APP_NAME).toUpperCase(), c: 1, b: 1 },
        { t: 'REKAP KASIR BULAN ' + fmtMonthLabel(KS.month).toUpperCase(), c: 1, b: 1 },
        { t: bar },
        { t: _thLR('Pemasukan', rp(s.total_in), w), b: 1 },
        { t: _thLR('Pengeluaran', rp(s.total_out), w), b: 1 },
        { t: _thLR('Saldo Bersih', rp(s.net), w), b: 1 },
        { t: _thLR('Total Catatan', String(s.count) + ' item', w) },
        { t: bar }
      ];
      (KS.records || []).slice().reverse().forEach(r => {
        const sign = r.type === 'out' ? '-' : '+';
        L.push({ t: (r.date || '') + ' ' + (r.time || '') });
        L.push({ t: _thLR((r.title || '').slice(0, w - 12), sign + Number(r.amount || 0).toLocaleString('id-ID'), w) });
        if (r.note) wrapReceipt('  ' + r.note, w).forEach(x => L.push({ t: x }));
      });
      L.push({ t: bar }, { t: 'Dicetak: ' + fdt(Date.now()), c: 1 }, { t: '' });
      return L;
    }
    function openKasirMonthlyRecapModal() {
      const s = KS.summary || { total_in: 0, total_out: 0, net: 0, count: 0 };
      const rows = (KS.records || []).slice().reverse();
      const shop = (printerSettings && printerSettings.storeName) ? printerSettings.storeName : APP_NAME;
      const m = modal(`<h3 class="font-black text-base mb-1"><i class="fas fa-file-invoice text-blue-600 mr-1.5"></i>Rekap Kasir 1 Bulan</h3>
        <p class="text-[11px] text-gray-500 mb-3">Periode: <b>${esc(fmtMonthLabel(KS.month))}</b> (${rows.length} catatan)</p>
        <div class="max-h-[50vh] overflow-y-auto rounded-2xl border border-slate-200 mb-3">
          <div id="ksRecapPoster" class="bg-white text-slate-900 p-4">
            <div class="text-center border-b border-dashed border-slate-300 pb-2.5 mb-2.5">
              <div class="font-black text-sm uppercase">${esc(shop)}</div>
              <div class="text-[11px] font-bold text-blue-700">LAPORAN KASIR · ${esc(fmtMonthLabel(KS.month).toUpperCase())}</div>
            </div>
            <div class="grid grid-cols-3 gap-1.5 text-center mb-3 text-[10px]">
              <div class="p-2 rounded-xl bg-emerald-50 border border-emerald-200"><span class="block text-emerald-700">Masuk</span><b class="text-emerald-800">${rp(s.total_in)}</b></div>
              <div class="p-2 rounded-xl bg-rose-50 border border-rose-200"><span class="block text-rose-700">Keluar</span><b class="text-rose-800">${rp(s.total_out)}</b></div>
              <div class="p-2 rounded-xl bg-blue-50 border border-blue-200"><span class="block text-blue-700">Bersih</span><b class="text-blue-800">${rp(s.net)}</b></div>
            </div>
            ${rows.length ? `<table class="w-full text-[10px] border-collapse"><thead><tr class="border-b border-slate-300 text-left"><th class="py-1">Tgl</th><th class="py-1">Keterangan</th><th class="py-1 text-right">Nominal</th></tr></thead><tbody class="divide-y divide-slate-100">${rows.map(r => `<tr><td class="py-1 pr-1 whitespace-nowrap text-slate-500">${esc(String(r.date || '').slice(5))}</td><td class="py-1 pr-1"><b>${esc(r.title)}</b>${r.note ? `<div class="text-[9px] text-slate-500">${esc(r.note)}</div>` : ''}</td><td class="py-1 text-right font-mono font-bold whitespace-nowrap ${r.type === 'out' ? 'text-rose-600' : 'text-emerald-600'}">${r.type === 'out' ? '-' : '+'}${Number(r.amount || 0).toLocaleString('id-ID')}</td></tr>`).join('')}</tbody></table>` : '<p class="text-center text-xs text-slate-400 py-4">Tidak ada catatan pada bulan ini.</p>'}
          </div>
        </div>
        <div class="grid grid-cols-3 gap-1.5">
          <button id="ksBtnImg" type="button" class="btn btn-p !py-2.5 text-[11px]"><i class="fas fa-image"></i> Gambar</button>
          <button id="ksBtnPrint" type="button" class="btn btn-o !py-2.5 text-[11px]"><i class="fas fa-print"></i> Print</button>
          <button id="ksBtnWa" type="button" class="btn btn-g !py-2.5 text-[11px]"><i class="fab fa-whatsapp text-emerald-600"></i> WA</button>
        </div>
        <button type="button" class="btn btn-g w-full mt-2 text-xs" onclick="closeTop()">Tutup</button>`);
      $('#ksBtnPrint', m).onclick = () => { location.href = 'rawbt:base64,' + escpos(buildKasirRecapTextLines()); };
      $('#ksBtnWa', m).onclick = () => { window.open('https://wa.me/?text=' + encodeURIComponent(buildKasirRecapTextLines().map(l => l.t).join('\n')), '_blank'); };
      $('#ksBtnImg', m).onclick = async function() {
        if (typeof html2canvas === 'undefined') return toast('Library gambar belum termuat', 'err');
        busy(this, true, 'Proses...');
        try {
          const canvas = await html2canvas($('#ksRecapPoster', m), { scale: 2, backgroundColor: '#ffffff', useCORS: true });
          const dataUrl = canvas.toDataURL('image/png');
          if (window.DompulApp && typeof window.DompulApp.saveBase64Image === 'function') {
            window.DompulApp.saveBase64Image(dataUrl, 'Rekap_Kasir_' + KS.month + '.png');
            toast('Gambar rekap disimpan ke perangkat!', 'ok');
            return;
          }
          const a = document.createElement('a'); a.download = 'Rekap_Kasir_' + KS.month + '.png'; a.href = dataUrl; document.body.appendChild(a); a.click(); a.remove();
          toast('Gambar rekap kasir diunduh!', 'ok');
        } catch (e) { toast('Gagal membuat gambar rekap', 'err'); }
        finally { busy(this, false); }
      };
    }
    function drawKasirRekapQris() {
      const box = $('#kasirSubBody');
      if (!box || KS.tab !== 'rekap_qris') return;
      const items = (HIST || []).filter(t => String(t.refid_h2h || '').startsWith('TP-QR-') && String(t.created_at || '').startsWith(KS.qrisMonth));
      let totalOk = 0, cOk = 0, cPend = 0, cFail = 0;
      items.forEach(t => {
        const st = String(t.status || '').toUpperCase();
        if (st === 'BERHASIL') { cOk++; totalOk += Number(t.harga || 0); }
        else if (st === 'GAGAL') cFail++;
        else cPend++;
      });
      box.innerHTML = `
        <div class="card p-3 rounded-2xl mb-3 flex items-center justify-between gap-2">
          <button type="button" onclick="KS.qrisMonth=shiftYearMonth(KS.qrisMonth,-1);drawKasirRekapQris()" class="w-9 h-9 rounded-xl bg-gray-100 dark:bg-gray-800 grid place-items-center text-xs"><i class="fas fa-chevron-left"></i></button>
          <div class="text-center"><div class="text-[9.5px] font-bold text-gray-400 uppercase">Rekap Isi Uang QRIS</div><div class="font-extrabold text-sm text-blue-700 dark:text-blue-400">${esc(fmtMonthLabel(KS.qrisMonth))}</div></div>
          <button type="button" onclick="KS.qrisMonth=shiftYearMonth(KS.qrisMonth,1);drawKasirRekapQris()" class="w-9 h-9 rounded-xl bg-gray-100 dark:bg-gray-800 grid place-items-center text-xs"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="bg-gradient-brand text-white rounded-3xl p-4 shadow-lg mb-3">
          <div class="text-[10px] font-bold uppercase text-blue-100">Total QRIS Masuk (${esc(fmtMonthLabel(KS.qrisMonth))})</div>
          <div class="text-2xl font-black mt-0.5">${rp(totalOk)}</div>
          <div class="grid grid-cols-3 gap-2 mt-3 text-center text-[10px]">
            <div class="bg-white/15 rounded-xl py-1.5"><b class="block text-xs">${cOk}</b>Lunas</div>
            <div class="bg-white/15 rounded-xl py-1.5"><b class="block text-xs">${cPend}</b>Pending</div>
            <div class="bg-white/15 rounded-xl py-1.5"><b class="block text-xs">${cFail}</b>Gagal</div>
          </div>
        </div>
        <div class="space-y-2">${items.length ? items.map(t => {
          const st = String(t.status || 'PENDING').toUpperCase();
          const bc = st === 'BERHASIL' ? 'b-ok' : (st === 'GAGAL' ? 'b-no' : 'b-wa');
          return `<div onclick="openTrxDetail('${esc(t.refid_h2h)}')" class="cursor-pointer card p-3 rounded-2xl flex items-center justify-between gap-2 active:scale-[.99] transition"><div class="min-w-0"><div class="font-bold text-xs truncate">${esc(t.produk_nama || 'QRIS Toko')}</div><div class="text-[10px] text-gray-400">${esc(t.created_at || '-')} · <span class="font-mono">${esc(t.refid_h2h)}</span></div></div><div class="text-right shrink-0"><div class="font-extrabold text-xs text-emerald-600">+${rp(t.harga || 0)}</div><span class="badge ${bc}">${esc(st)}</span></div></div>`;
        }).join('') : '<div class="card p-8 text-center text-xs text-gray-400">Belum ada transaksi QRIS pada bulan ' + esc(fmtMonthLabel(KS.qrisMonth)) + '.</div>'}</div>`;
    }
    // ========================================================================
    // LIVECHAT USER ENGINE (livechat/livechat.php)
    // ========================================================================
    let LC = { open: false, poll: null, messages: [], lastAdminId: '', initialized: false };
    function toggleLiveChat() {
      if (LC.open) minimizeLiveChat();
      else openLiveChat(true);
    }
    function openLiveChat(markRead = true) {
      LC.open = true;
      const box = $('#liveChatBox');
      if (box) box.classList.remove('hidden');
      fetchLiveChat(markRead);
      setTimeout(() => { const inp = $('#lcInput'); if (inp) inp.focus(); }, 150);
    }
    function minimizeLiveChat() {
      LC.open = false;
      const box = $('#liveChatBox');
      if (box) box.classList.add('hidden');
    }
    function stopLiveChat() {
      if (LC.poll) { clearInterval(LC.poll); LC.poll = null; }
      LC.open = false; LC.messages = []; LC.lastAdminId = ''; LC.initialized = false;
      const box = $('#liveChatBox'); if (box) box.classList.add('hidden');
    }
    function startLiveChatPoll() {
      if (LC.poll) clearInterval(LC.poll);
      fetchLiveChat(false);
      LC.poll = setInterval(() => { if (!document.hidden && ME) fetchLiveChat(LC.open); }, 5000);
    }
    async function fetchLiveChat(markRead = false) {
      if (!ME || !ME.session_token) return;
      try {
        const res = await fetch(ROOT_PREFIX + 'livechat/livechat.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-Session-Token': ME.session_token },
          body: JSON.stringify({ action: 'user_get', session_token: ME.session_token, mark_read: markRead ? 1 : 0 })
        });
        const j = await res.json();
        if (j && j.status && j.data) {
          const d = j.data;
          const msgs = Array.isArray(d.messages) ? d.messages : [];
          LC.messages = msgs;
          const unread = parseInt(d.unread_user || 0, 10);
          const badge = $('#lcUnreadBadge');
          if (badge) { badge.textContent = unread; badge.classList.toggle('hidden', unread <= 0); }
          const lastAdmin = msgs.slice().reverse().find(m => m.sender === 'admin');
          const newAdminId = lastAdmin ? String(lastAdmin.id || '') : '';
          if (!LC.initialized) {
            LC.initialized = true;
            LC.lastAdminId = newAdminId;
            if (unread > 0 && !LC.open) {
              openLiveChat(true);
              if (typeof playTrxNotifSound === 'function') playTrxNotifSound(false);
            }
          } else if (newAdminId && newAdminId !== LC.lastAdminId) {
            LC.lastAdminId = newAdminId;
            if (typeof playTrxNotifSound === 'function') playTrxNotifSound(false);
            if (!LC.open) {
              openLiveChat(true);
              toast('Admin membalas Livechat Anda!', 'ok');
            }
          }
          renderLiveChatMsgs();
        }
      } catch (e) {}
    }
    function renderLiveChatMsgs() {
      const el = $('#lcMsgList');
      if (!el) return;
      if (!LC.messages.length) {
        el.innerHTML = '<div class="text-center text-gray-400 py-10"><i class="fas fa-comments text-2xl mb-2 block opacity-40"></i>Mulai percakapan dengan Admin sekarang.</div>';
        return;
      }
      el.innerHTML = LC.messages.map(m => {
        const isMe = m.sender === 'user';
        return `<div class="flex ${isMe ? 'justify-end' : 'justify-start'}"><div class="max-w-[82%] rounded-2xl px-3 py-2 ${isMe ? 'bg-blue-600 text-white rounded-br-sm' : 'bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border border-gray-200 dark:border-gray-700 rounded-bl-sm'}"><div class="text-[9.5px] font-extrabold opacity-75 mb-0.5">${isMe ? 'Anda' : esc(m.sender_name || 'Admin')}</div><div class="whitespace-pre-wrap break-words leading-relaxed">${esc(m.text)}</div><div class="text-[9px] opacity-65 text-right mt-1">${esc(String(m.time || '').slice(11, 16))}</div></div></div>`;
      }).join('');
      el.scrollTop = el.scrollHeight;
    }
    async function sendLiveChatMsg() {
      const inp = $('#lcInput');
      const btn = $('#lcSendBtn');
      const txt = (inp ? inp.value : '').trim();
      if (!txt || !ME) return;
      inp.value = '';
      busy(btn, true, '');
      try {
        const res = await fetch(ROOT_PREFIX + 'livechat/livechat.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-Session-Token': ME.session_token },
          body: JSON.stringify({ action: 'user_send', session_token: ME.session_token, text: txt })
        });
        const j = await res.json();
        if (j && j.status && j.data) {
          LC.messages = j.data.messages || [];
          renderLiveChatMsgs();
        } else toast((j && j.message) || 'Gagal mengirim pesan', 'err');
      } catch (e) { toast('Gagal mengirim pesan', 'err'); }
      finally { busy(btn, false); }
    }
    function renderAkun() {
      if (!ME) return;
      const isVer = isUserVerified();
      const role = String(ME.role || 'reseller').toUpperCase();
      $('#v-akun').innerHTML = `<div class="-mx-4 bg-gradient-brand text-white p-6 pb-14 rounded-b-[40px] text-center shadow-lg relative">
          <button onclick="toggleDarkMode()" class="absolute top-5 right-5 w-9 h-9 rounded-full bg-white/20 backdrop-blur flex items-center justify-center"><i class="fas ${document.documentElement.classList.contains('dark') ? 'fa-sun text-yellow-300' : 'fa-moon text-white'}"></i></button>
          <div class="w-24 h-24 bg-white dark:bg-gray-900 p-1 rounded-full mx-auto mb-3 shadow-xl overflow-hidden grid place-items-center text-3xl font-black text-blue-600">${ME.photo ? `<img src="${esc(ME.photo)}" class="w-full h-full object-cover rounded-full">` : esc((ME.username || 'U')[0].toUpperCase())}</div>
          <h2 class="text-xl font-bold">${esc(ME.username)}</h2>
          <p class="text-blue-200 text-xs mt-0.5">${esc(ME.email || '-')} · ${esc(ME.nomorwa || '-')}</p>
          <div class="mt-3 inline-flex items-center gap-2">
            <span class="bg-blue-800/60 backdrop-blur px-4 py-1.5 rounded-full text-xs font-semibold border border-blue-400/30">${role === 'SELLER' ? 'SELLER VIP' : role}</span>
            <span class="px-3 py-1.5 rounded-full text-xs font-semibold ${isVer ? 'bg-emerald-500/80' : 'bg-amber-500/80'}">${isVer ? 'TERVERIFIKASI' : 'BELUM AKTIF'}</span>
          </div>
        </div>
        <div class="-mt-6 space-y-3 relative z-10 pb-6">
          ${!isVer ? `<div class="card p-4 rounded-2xl border-amber-200 bg-amber-50/70"><div class="font-bold text-sm text-amber-800">🔐 Aktivasi Akun Diperlukan</div><p class="text-xs text-amber-700 mt-1">Aktifkan akun Anda (Reseller Gratis / Seller VIP) agar dapat bertransaksi PPOB &amp; Akrab.</p><button class="btn btn-p w-full mt-3 !py-2.5 text-xs" onclick="openAktivasiAkunModal()">Pilih Paket Aktivasi</button></div>` : ''}
          <div class="card rounded-2xl overflow-hidden">
            <button onclick="go('history')" class="w-full p-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between text-left"><span class="text-sm font-bold"><i class="fas fa-list-check text-blue-600 mr-2.5"></i>Riwayat Transaksi</span><i class="fas fa-chevron-right text-xs text-gray-400"></i></button>
            <button onclick="go('kasir')" class="w-full p-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between text-left"><span class="text-sm font-bold"><i class="fas fa-cash-register text-purple-600 mr-2.5"></i>Kasir &amp; QRIS Toko</span><i class="fas fa-chevron-right text-xs text-gray-400"></i></button>
    
            <button onclick="showCekKuota()" class="w-full p-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between text-left"><span class="text-sm font-bold"><i class="fas fa-wifi text-emerald-600 mr-2.5"></i>Cek Kuota XL</span><i class="fas fa-chevron-right text-xs text-gray-400"></i></button>
            <button onclick="openPrinterSettingsModal()" class="w-full p-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between text-left"><span class="text-sm font-bold"><i class="fas fa-print text-amber-600 mr-2.5"></i>Pengaturan Printer Thermal</span><i class="fas fa-chevron-right text-xs text-gray-400"></i></button>
            <button onclick="openSoundSettingsModal()" class="w-full p-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between text-left"><span class="text-sm font-bold"><i class="fas fa-volume-high text-emerald-600 mr-2.5"></i>Pengaturan Suara Notifikasi</span><span class="flex items-center gap-2"><span id="akunSoundBadge" class="badge ${typeof isVoiceNotifEnabled === 'function' && isVoiceNotifEnabled() ? 'b-ok' : 'b-no'}">${typeof isVoiceNotifEnabled === 'function' && isVoiceNotifEnabled() ? 'ON' : 'OFF'}</span><i class="fas fa-chevron-right text-xs text-gray-400"></i></span></button>
            <button onclick="window.open('https://t.me/juragan_akrab', '_blank')" class="w-full p-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between text-left"><span class="text-sm font-bold"><i class="fab fa-telegram-plane text-sky-500 mr-2.5"></i>CS SERVICE</span><i class="fas fa-external-link-alt text-xs text-gray-400"></i></button>
    
    
    
            <a href="../h2h/" class="w-full p-4 flex items-center justify-between text-left"><span class="text-sm font-bold"><i class="fas fa-terminal text-indigo-600 mr-2.5"></i>Buka Console H2H (Tampilan Developer)</span><i class="fas fa-external-link-alt text-xs text-gray-400"></i></a>
          </div>
          <button class="btn btn-r w-full !py-3.5" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Keluar dari Aplikasi</button>
        </div>`;
    }
    
    function openAktivasiAkunModal() {
      if (!ME) return;
      try {
        const saved = JSON.parse(localStorage.getItem('dt17_pending_topup_' + ME.username) || 'null');
        if (saved && (saved.type === 'AKTIVASI_AKUN' || String(saved.id || '').includes('ACT-')) && (Date.now() - (saved.time || 0) < 3600 * 1000)) {
          TU.wallet = 'akrab'; TU.ticket = saved; go('topup'); drawRegularTicket(); return;
        }
      } catch (e) {}
      const maxSaldo = Math.max(Number(ME.saldo_akrab || 0), Number(ME.saldo_api2 || 0), Number(ME.saldo_ppob || 0), Number(ME.saldo || 0));
      const m = modal(`<h3 class="font-black text-lg text-center">Aktivasi Akun Kemitraan</h3>
        <p class="text-xs text-gray-500 text-center mt-1 mb-3">Pelajari perbandingan fitur &amp; harga modal sebelum memilih paket aktivasi.</p>
        <div class="rounded-2xl border border-slate-200 dark:border-gray-700 overflow-hidden text-[10.5px] mb-3">
          <div class="grid grid-cols-3 bg-slate-50 dark:bg-gray-800 font-bold p-2 border-b border-slate-200 dark:border-gray-700"><span>Fitur</span><span class="text-center text-blue-600">Reseller</span><span class="text-center text-amber-600">Seller VIP</span></div>
          <div class="grid grid-cols-3 p-2 border-b border-slate-100 dark:border-gray-800"><span>Biaya</span><span class="text-center font-bold text-emerald-600">Gratis (Rp 0)</span><span class="text-center font-bold text-amber-600">Rp 280.000</span></div>
          <div class="grid grid-cols-3 p-2 border-b border-slate-100 dark:border-gray-800"><span>Harga Modal</span><span class="text-center">Reguler (+2rb)</span><span class="text-center font-bold text-emerald-600">Termurah VIP</span></div>
          <div class="grid grid-cols-3 p-2 border-b border-slate-100 dark:border-gray-800"><span>Bot Tele Downline</span><span class="text-center text-gray-400">Terkunci (180k)</span><span class="text-center font-bold text-emerald-600">Include (Aktif)</span></div>
          <div class="grid grid-cols-3 p-2 border-b border-slate-100 dark:border-gray-800"><span>API Key Resmi</span><span class="text-center font-bold text-emerald-600">Aktif</span><span class="text-center font-bold text-emerald-600">Aktif</span></div>
          <div class="grid grid-cols-3 p-2"><span>Support CS 24 Jam</span><span class="text-center">Reguler</span><span class="text-center font-bold text-emerald-600">Prioritas VIP</span></div>
        </div>
        <div class="text-[11px] font-extrabold text-blue-700 dark:text-blue-400 mb-1.5 flex items-center gap-1.5"><i class="fas fa-tags text-emerald-600"></i><span>Perbandingan Harga XL Akrab Fresh (Seller vs Reseller)</span></div>
        <div class="rounded-2xl border border-slate-200 dark:border-gray-700 overflow-hidden mb-3">
          <div class="max-h-44 overflow-y-auto">
            <table class="w-full text-[10px] border-collapse">
              <thead class="sticky top-0 z-10">
                <tr class="bg-slate-50 dark:bg-gray-800 border-b border-slate-200 dark:border-gray-700">
                  <th class="text-left p-2 font-extrabold text-slate-700 dark:text-gray-200">Paket Akrab</th>
                  <th class="text-right p-2 font-extrabold text-amber-600">Seller VIP</th>
                  <th class="text-right p-2 font-extrabold text-blue-600">Reseller (+2rb)</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-gray-800">
                <tr><td class="p-1.5 px-2"><b>XLA14</b> - SuperMini</td><td class="p-1.5 px-2 text-right font-mono font-bold text-amber-600">Rp 45.000</td><td class="p-1.5 px-2 text-right font-mono font-bold text-blue-600">Rp 47.000</td></tr>
                <tr><td class="p-1.5 px-2"><b>XLA20</b> - SuperMini V2</td><td class="p-1.5 px-2 text-right font-mono font-bold text-amber-600">Rp 48.000</td><td class="p-1.5 px-2 text-right font-mono font-bold text-blue-600">Rp 50.000</td></tr>
                <tr><td class="p-1.5 px-2"><b>XLA26</b> - ExtraMini</td><td class="p-1.5 px-2 text-right font-mono font-bold text-amber-600">Rp 51.000</td><td class="p-1.5 px-2 text-right font-mono font-bold text-blue-600">Rp 53.000</td></tr>
                <tr><td class="p-1.5 px-2"><b>XLA32</b> - Mini</td><td class="p-1.5 px-2 text-right font-mono font-bold text-amber-600">Rp 55.000</td><td class="p-1.5 px-2 text-right font-mono font-bold text-blue-600">Rp 57.000</td></tr>
                <tr><td class="p-1.5 px-2"><b>XLA39</b> - Big</td><td class="p-1.5 px-2 text-right font-mono font-bold text-amber-600">Rp 60.000</td><td class="p-1.5 px-2 text-right font-mono font-bold text-blue-600">Rp 62.000</td></tr>
                <tr><td class="p-1.5 px-2"><b>XLA48</b> - Big V2</td><td class="p-1.5 px-2 text-right font-mono font-bold text-amber-600">Rp 65.000</td><td class="p-1.5 px-2 text-right font-mono font-bold text-blue-600">Rp 67.000</td></tr>
                <tr><td class="p-1.5 px-2"><b>XLA55</b> - Jumbo V2</td><td class="p-1.5 px-2 text-right font-mono font-bold text-amber-600">Rp 70.000</td><td class="p-1.5 px-2 text-right font-mono font-bold text-blue-600">Rp 72.000</td></tr>
                <tr><td class="p-1.5 px-2"><b>XLA64</b> - Jumbo V3</td><td class="p-1.5 px-2 text-right font-mono font-bold text-amber-600">Rp 77.000</td><td class="p-1.5 px-2 text-right font-mono font-bold text-blue-600">Rp 79.000</td></tr>
                <tr><td class="p-1.5 px-2"><b>XLA77</b> - Megabig V2</td><td class="p-1.5 px-2 text-right font-mono font-bold text-amber-600">Rp 84.000</td><td class="p-1.5 px-2 text-right font-mono font-bold text-blue-600">Rp 86.000</td></tr>
                <tr><td class="p-1.5 px-2"><b>XLA65</b> - JUMBO</td><td class="p-1.5 px-2 text-right font-mono font-bold text-amber-600">Rp 84.900</td><td class="p-1.5 px-2 text-right font-mono font-bold text-blue-600">Rp 86.900</td></tr>
                <tr><td class="p-1.5 px-2"><b>XLA89</b> - MegaBig</td><td class="p-1.5 px-2 text-right font-mono font-bold text-amber-600">Rp 90.000</td><td class="p-1.5 px-2 text-right font-mono font-bold text-blue-600">Rp 92.000</td></tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="p-3 rounded-2xl bg-indigo-50 border border-indigo-200 dark:border-indigo-800 text-[10.5px] text-slate-700 dark:text-gray-200 leading-relaxed mb-3">
          <div class="font-extrabold text-blue-700 dark:text-blue-300 flex items-center gap-1.5 mb-1"><i class="fab fa-telegram-plane text-sky-500"></i><span>Bonus Akses Downline Bot Telegram VIP</span></div>
          <p>Aktivasi <b>Seller VIP</b> sudah termasuk akses penuh sistem <b>Downline Bot Telegram</b> (jualan otomatis 24 jam, atur markup laba sendiri &amp; kelola saldo downline). Untuk menyeting dan mengontrol Bot Telegram, silakan masuk melalui panel H2H di <a href="../h2h/index.php" class="font-extrabold text-blue-600 dark:text-blue-400 underline">dompul.shop/h2h</a> menggunakan akun yang sama.</p>
        </div>
        <div class="space-y-2">
          <button id="actSellerWall" class="btn btn-p w-full !py-2.5 text-xs">💰 Bayar Seller VIP via Saldo (${rp(maxSaldo)})</button>
          <button id="actSellerBtn" class="btn btn-o w-full !py-2.5 text-xs">📲 Bayar Seller VIP via QRIS (Rp 280.000)</button>
          <button id="actResellerBtn" class="btn btn-g w-full !py-2.5 text-xs">🏷️ Aktivasi RESELLER (Gratis Rp 0)</button>
        </div>
        <button class="btn btn-g w-full mt-2 text-xs" onclick="closeTop()">Nanti Saja</button>`);
      $('#actResellerBtn', m).onclick = async function() {
        busy(this, true, 'Mengaktifkan...');
        try {
          const res = await fetch(ROOT_PREFIX + 'api/sysdatabase/topup_api.php', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'create_ticket', type: 'activation_reseller', session_token: ME.session_token })
          });
          const j = await res.json();
          toast((j && j.message) || 'Akun Reseller berhasil diaktifkan!', j && j.status ? 'ok' : 'err');
          if (j && j.status) {
            clearInterval(verifyPollT);
            await loadMe();
            await Promise.all([loadCatalog(), loadUserHistoryData()]);
            m.remove();
            if (TAB === 'home') renderHome();
            else if (TAB === 'akun') renderAkun();
          }
        } catch (e) { toast('Gagal memproses aktivasi', 'err'); }
        finally { busy(this, false); }
      };
      $('#actSellerWall', m).onclick = async function() {
        if (maxSaldo < 280000) return toast('Saldo tertinggi Anda (' + rp(maxSaldo) + ') belum cukup Rp 280.000', 'err');
        if (!confirm('Potong Rp 280.000 dari saldo dompet untuk aktivasi Seller VIP?')) return;
        busy(this, true, 'Memproses...');
        try {
          const res = await fetch(ROOT_PREFIX + 'api/sysdatabase/auth.php', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'activate_seller_wallet', session_token: ME.session_token })
          });
          const j = await res.json();
          if (j && j.status) {
            await loadMe(); await Promise.all([loadUserHistoryData(), loadCatalog()]); m.remove();
    
            toast(j.message || 'Akun Seller VIP aktif!', 'ok');
            if (TAB === 'home') renderHome(); else if (TAB === 'akun') renderAkun();
          } else {
            toast((j && j.message) || 'Gagal memproses aktivasi', 'err'); busy(this, false);
          }
        } catch (e) { toast('Kesalahan koneksi', 'err'); busy(this, false); }
      };
      $('#actSellerBtn', m).onclick = async function() {
        if (!confirm('Ajukan tiket pembayaran Aktivasi Seller VIP (Rp 280.000 via QRIS)?')) return;
        busy(this, true, 'Menyiapkan...');
        try {
          const res = await fetch(ROOT_PREFIX + 'api/sysdatabase/topup_api.php', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'request', type: 'AKTIVASI_AKUN', amount: 280000, session_token: ME.session_token, username: ME.username, nomorwa: ME.nomorwa, wallet: 'akrab', method: 'qris' })
          });
          const j = await res.json();
          if (j && j.status && j.data) {
            m.remove();
            const obj = Object.assign({ time: Date.now(), username: ME.username, type: 'AKTIVASI_AKUN' }, j.data);
            localStorage.setItem('dt17_pending_topup_' + ME.username, JSON.stringify(obj));
            syncNativePendingTicket(obj);
    
            TU.wallet = 'akrab'; TU.ticket = obj; go('topup'); drawRegularTicket();
          } else { toast((j && j.message) || 'Gagal membuat tiket', 'err'); busy(this, false); }
        } catch (e) { toast('Kesalahan koneksi', 'err'); busy(this, false); }
      };
    }
    
    (async function init() {
      initTheme();
      const params = new URLSearchParams(window.location.search);
      const gErr = params.get('error') || params.get('auth_error');
      if (gErr) {
        toast('Autentikasi Google: ' + decodeURIComponent(gErr), 'err');
        window.history.replaceState({}, document.title, window.location.pathname);
      }
      const vTok = params.get('verify_token');
      if (vTok) {
        try {
          const vr = await fetch(ROOT_PREFIX + 'resetpass.php?action=register_verification_confirm&token=' + encodeURIComponent(vTok));
          const vd = await vr.json();
          toast((vd && vd.message) || (vd && vd.status ? 'Akun berhasil diverifikasi! Silakan login.' : 'Tautan verifikasi tidak valid'), vd && vd.status ? 'ok' : 'err');
          window.history.replaceState({}, document.title, window.location.pathname);
        } catch (e) {}
      }
      const rTok = params.get('reset_token');
      const urlTok = params.get('session_token') || params.get('token') || params.get('auth_token');
      if (urlTok) {
        setStoredSessionToken(urlTok, true);
        window.history.replaceState({}, document.title, window.location.pathname);
      }
      const savedToken = getStoredSessionToken();
      if (!savedToken) {
        showAuth();
        if (rTok) openSetNewPassModal(rTok);
        return;
      }
      try {
        const u = await loadMe();
        if (u) await enterApp();
        else { clearStoredSessionToken(); showAuth(); if (rTok) openSetNewPassModal(rTok); }
      } catch (e) {
        clearStoredSessionToken();
        showAuth();
        if (rTok) openSetNewPassModal(rTok);
      }
    })();
    
    </script>
  </body>

</html>
