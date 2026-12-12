<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carya Admin — Pelanggan &amp; Loyalti</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'primary-30': '#18503E',
        'primary-40': '#336855',
        'primary-60': '#669B86',
        'primary-90': '#B6EFD6',
        'primary-95': '#C4FDE4',
        'primary-99': '#F4FFF8',
        'secondary-60': '#CA7F4C',
        'secondary-90': '#FFDBC8',
        'secondary-95': '#FFEDE5',
        'tertiary-50': '#346EF6',
        'tertiary-90': '#DBE1FF',
        'light-primary': '#002E21',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#0B4635',
        'light-on-primary-container': '#7DB39D',
        'light-secondary': '#8E4E20',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#FFAB75',
        'light-on-secondary-container': '#783D10',
        'light-tertiary': '#002264',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#003593',
        'light-on-tertiary-container': '#87A5FF',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#F8F9FF',
        'light-on-background': '#0B1C30',
        'light-surface': '#F8F9FF',
        'light-surface-dim': '#CBDBF5',
        'light-surface-bright': '#F8F9FF',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#EFF4FF',
        'light-surface-container': '#E5EEFF',
        'light-surface-container-high': '#DCE9FF',
        'light-surface-container-highest': '#D3E4FE',
        'light-on-surface': '#0B1C30',
        'light-surface-variant': '#DCE5DE',
        'light-on-surface-variant': '#404944',
        'light-outline': '#707974',
        'light-outline-variant': '#C0C9C3',
        'light-inverse-surface': '#213145',
        'light-inverse-on-surface': '#EAF1FF',
        'light-inverse-primary': '#9BD2BB',
        'light-shadow': '#000000',
        'light-scrim': '#000000',
        'light-success': '#006D30',
        'light-on-success': '#FFFFFF',
        'light-success-container': '#95F8A7',
        'light-on-success-container': '#00210A',
        'light-warning': '#9B4500',
        'light-on-warning': '#FFFFFF',
        'light-warning-container': '#FFDBCA',
        'light-on-warning-container': '#331200',
      },
      borderRadius: {
        'sm': '6px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '40px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Jost"', 'sans-serif'],
        'headline': ['"Jost"', 'sans-serif'],
        'title': ['"Instrument Sans"', 'sans-serif'],
        'body': ['"Instrument Sans"', 'sans-serif'],
        'label': ['"Instrument Sans"', 'sans-serif'],
        'mono': ['"Spline Sans Mono"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['40px', { lineHeight: '48px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['30px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'headline-md': ['22px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
        'headline-sm': ['18px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'title-lg': ['16px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
        'title-sm': ['13px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '600' }],
        'body-lg': ['15px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '500' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
        'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.2px', fontWeight: '500' }],
        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '100ms',
        'surface-enter': '200ms',
        'surface-exit': '150ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&amp;family=Jost:wght@600;700&amp;family=Spline+Sans+Mono:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    [hidden] { display: none !important; }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <header class="sticky top-0 z-30 bg-light-primary text-light-on-primary border-b border-primary-30">
      <div class="flex items-center justify-between px-gutter-lg h-16 gap-gutter-md">
        <div class="flex items-center gap-gutter-lg">
          <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded bg-primary-30 text-light-on-primary">
            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">menu</span>
          </button>
          <a href="{{ route("dashboard") }}" class="flex items-center gap-gutter-sm rounded">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded bg-primary-90 text-light-primary">
              <span class="material-symbols-outlined text-title-lg" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">local_cafe</span>
            </span>
            <span data-design-text-token="headline-sm" class="font-headline text-headline-sm text-light-on-primary tracking-tight">Carya</span>
          </a>
          <nav aria-label="Navigasi utama atas" class="hidden md:flex items-center gap-gutter-xs ml-gutter-md">
            <a href="{{ route("dashboard") }}" class="px-gutter-md py-gutter-sm rounded text-primary-90 hover:bg-primary-30/60 hover:text-light-on-primary font-label"><span class="text-label-lg">Ringkasan</span></a>
            <a href="{{ route("orders.index") }}" class="px-gutter-md py-gutter-sm rounded text-primary-90 hover:bg-primary-30/60 hover:text-light-on-primary font-label"><span class="text-label-lg">Pesanan</span></a>
            <a href="{{ route("inventory.index") }}" class="px-gutter-md py-gutter-sm rounded text-primary-90 hover:bg-primary-30/60 hover:text-light-on-primary font-label"><span class="text-label-lg">Menu &amp; Stok</span></a>
          </nav>
        </div>
        <div class="relative flex items-center gap-gutter-sm">
          <button id="global-search-btn" type="button" aria-label="Cari member" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-30/70 text-primary-90 hover:bg-primary-30 hover:text-light-on-primary">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">search</span>
          </button>
          <button id="notif-btn" type="button" aria-label="Notifikasi" class="relative inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-30/70 text-primary-90 hover:bg-primary-30 hover:text-light-on-primary">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications</span>
            <span id="notif-dot" class="w-2 h-2 rounded-full bg-secondary-60 absolute top-2 right-2"></span>
          </button>
          <div id="notif-panel" hidden class="absolute right-0 top-12 w-80 bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant rounded-lg shadow-lg z-50 overflow-hidden">
            <div class="flex items-center justify-between px-gutter-md py-gutter-sm border-b border-light-outline-variant/60 bg-light-surface-container-low/50">
              <span class="font-title text-title-sm text-light-on-surface">Notifikasi Operasional</span>
              <button id="notif-mark-read" type="button" class="font-label text-label-md text-light-primary hover:underline">Tandai dibaca</button>
            </div>
            <ul class="divide-y divide-light-outline-variant/40">
              <li class="px-gutter-md py-gutter-sm"><span class="font-title text-title-sm text-light-on-surface">18 member baru bergabung minggu ini</span></li>
            </ul>
          </div>
          <div class="flex items-center gap-gutter-sm pl-gutter-sm border-l border-primary-30">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrANwTGRcT0LiaAY094loMlNdHqoRp99xe2xg6K8hwTvxDl_eVIM7mhg6pllhhBFEG6_N7SvLKG1BpK9atk8D8hTRGmzIajdHUSmAurHFPhzxTbcMaXIi3rN-XZrYWnC22r3g6K8w84h_71c6cN2zV-Fz65U0d1xe7he8tR5eljJw8e6qhLtbBqH_LbRxS-ox9Z-cSs88j07FHVJ4XyFpqaVZWBUjAICQZNdd646e2gbUs_Rjd9kGqcOTA" alt="Raka Pratama" class="w-8 h-8 rounded-full object-cover border border-primary-60">
            <div class="hidden sm:flex flex-col">
              <span class="font-label text-label-md text-light-on-primary">Raka Pratama</span>
              <span class="font-label text-label-sm text-primary-90">Manajer Gerai</span>
            </div>
          </div>
        </div>
      </div>
    </header>

    <div class="flex-1 flex">
      <aside id="sidebar-nav" class="hidden lg:flex flex-col justify-between w-60 shrink-0 min-h-[1024px] bg-light-surface-container-lowest border-r border-light-outline-variant/60 p-gutter-md" data-stitch-vh="min-h-[1024px]===min-h-screen">
        <div class="flex flex-col gap-gutter-lg">
          <div class="flex flex-col gap-gutter-xs">
            <span class="px-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Operasional</span>
            <nav aria-label="Menu operasional" class="flex flex-col gap-gutter-xs mt-gutter-xs">
              <a href="{{ route("dashboard") }}" class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded text-light-on-surface-variant hover:bg-light-surface-container-low font-label"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">analytics</span><span class="text-label-lg">Ringkasan &amp; Analitik</span></a>
              <a href="{{ route("orders.index") }}" class="flex items-center justify-between gap-gutter-sm px-gutter-sm py-gutter-sm rounded text-light-on-surface-variant hover:bg-light-surface-container-low font-label"><span class="flex items-center gap-gutter-sm"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">receipt_long</span><span class="text-label-lg">Daftar Pesanan</span></span><span class="px-gutter-sm py-gutter-xs rounded-full bg-secondary-95 text-light-on-secondary-container text-label-sm tabular-nums">12</span></a>
              <a href="{{ route("inventory.index") }}" class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded text-light-on-surface-variant hover:bg-light-surface-container-low font-label"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">inventory_2</span><span class="text-label-lg">Menu &amp; Stok</span></a>
            </nav>
          </div>
          <div class="flex flex-col gap-gutter-xs">
            <span class="px-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Bisnis &amp; Gerai</span>
            <nav aria-label="Menu bisnis" class="flex flex-col gap-gutter-xs mt-gutter-xs">
              <a href="{{ route("customers.index") }}" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded bg-primary-99 text-light-primary border border-primary-90/60 font-label"><span class="material-symbols-outlined text-title-lg" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">group</span><span class="text-label-lg">Pelanggan &amp; Loyalti</span></a>
              <a href="{{ route("outlets.index") }}" class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded text-light-on-surface-variant hover:bg-light-surface-container-low font-label"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">point_of_sale</span><span class="text-label-lg">Outlet &amp; Kasir</span></a>
              <a href="{{ route("settings.index") }}" class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded text-light-on-surface-variant hover:bg-light-surface-container-low font-label"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">settings</span><span class="text-label-lg">Pengaturan</span></a>
            </nav>
          </div>
        </div>
        <div class="bg-light-surface-container-low border border-light-outline-variant/50 rounded-md p-gutter-md flex flex-col gap-gutter-xs">
          <div class="flex items-center justify-between"><span class="font-label text-label-md text-light-on-surface">Gerai Kemang</span><span class="px-gutter-sm py-gutter-xs rounded-full bg-light-success-container text-light-on-success-container font-label text-label-sm">Buka</span></div>
          <p class="font-body text-body-sm text-light-on-surface-variant">Shift Pagi aktif • 2 kasir daring</p>
        </div>
      </aside>

      <main class="flex-1 p-gutter-lg flex flex-col gap-gutter-lg max-w-7xl mx-auto w-full">
        <section class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface">Pelanggan &amp; Program Loyalti</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">Pantau keanggotaan, poin Carya Club, dan frekuensi kunjungan pelanggan setia.</p>
          </div>
          <button type="button" class="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-light-primary text-light-on-primary font-label hover:bg-light-primary-container self-start">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">redeem</span>
            <span class="text-label-lg">Buat Promo Poin</span>
          </button>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
          <article class="bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface-variant">Total Member Aktif</span>
            <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">1.240</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">+18,5% pertumbuhan bulan ini</span>
          </article>
          <article class="bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface-variant">Poin Ditukarkan</span>
            <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">48.500</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">Setara 485 minuman gratis</span>
          </article>
          <article class="bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface-variant">Tingkat Kunjungan Ulang</span>
            <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">74%</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">Rata-rata 3,2 kali per bulan</span>
          </article>
        </section>

        <section class="bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg overflow-hidden">
          <div data-component-id="table-standard" data-component-type="table" data-component-variant="standard" class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-light-outline-variant/60 bg-light-surface-container-low/60">
                  <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Pelanggan</th>
                  <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Tier</th>
                  <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Poin Aktif</th>
                  <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Total Kunjungan</th>
                  <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Total Belanja</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-light-outline-variant/40">
                <tr class="hover:bg-light-surface-container-low/40">
                  <td class="px-gutter-md py-gutter-md font-title text-title-md text-light-on-surface">Nadia Kusuma</td>
                  <td class="px-gutter-md py-gutter-md"><span class="px-gutter-sm py-gutter-xs rounded-full bg-secondary-95 text-light-on-secondary-container font-label text-label-md">Gold</span></td>
                  <td class="px-gutter-md py-gutter-md font-mono text-mono-sm text-light-on-surface tabular-nums">640 pts</td>
                  <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface tabular-nums">24 kali</td>
                  <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface tabular-nums">Rp 2.180.000</td>
                </tr>
                <tr class="hover:bg-light-surface-container-low/40">
                  <td class="px-gutter-md py-gutter-md font-title text-title-md text-light-on-surface">Dimas Wijaya</td>
                  <td class="px-gutter-md py-gutter-md"><span class="px-gutter-sm py-gutter-xs rounded-full bg-primary-95 text-light-primary font-label text-label-md">Platinum</span></td>
                  <td class="px-gutter-md py-gutter-md font-mono text-mono-sm text-light-on-surface tabular-nums">1.120 pts</td>
                  <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface tabular-nums">41 kali</td>
                  <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface tabular-nums">Rp 4.640.000</td>
                </tr>
                <tr class="hover:bg-light-surface-container-low/40">
                  <td class="px-gutter-md py-gutter-md font-title text-title-md text-light-on-surface">Sinta Permata</td>
                  <td class="px-gutter-md py-gutter-md"><span class="px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-md">Silver</span></td>
                  <td class="px-gutter-md py-gutter-md font-mono text-mono-sm text-light-on-surface tabular-nums">280 pts</td>
                  <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface tabular-nums">11 kali</td>
                  <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface tabular-nums">Rp 890.000</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </div>
  </div>
  <script>
    (function () {
      const mobileBtn = document.getElementById('mobile-menu-btn');
      const sidebar = document.getElementById('sidebar-nav');
      if (mobileBtn && sidebar) mobileBtn.addEventListener('click', function () { sidebar.classList.toggle('hidden'); sidebar.classList.toggle('flex'); });
      const notifBtn = document.getElementById('notif-btn');
      const notifPanel = document.getElementById('notif-panel');
      if (notifBtn && notifPanel) notifBtn.addEventListener('click', function () { notifPanel.hidden = !notifPanel.hidden; });
    })();
  </script>
  <!-- Floating Carya Chatbot -->
  <button id="chatbot-toggle-btn" type="button" aria-label="Buka Asisten Carya" class="fixed bottom-6 right-6 z-40 inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full bg-light-primary text-light-on-primary shadow-lg hover:bg-light-primary-container transition-colors duration-state-change">
    <span class="material-symbols-outlined text-title-lg" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">smart_toy</span>
    <span data-design-text-token="label-lg" class="font-label text-label-lg">Asisten Carya</span>
  </button>
  <section id="chatbot-panel" hidden aria-label="Asisten Carya Chatbot" class="fixed bottom-20 right-6 z-40 w-80 sm:w-96 bg-light-surface-container-lowest border border-light-outline-variant rounded-xl shadow-xl overflow-hidden flex flex-col">
    <header class="bg-light-primary text-light-on-primary px-gutter-md py-gutter-sm flex items-center justify-between gap-gutter-sm">
      <div class="flex items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-title-lg text-primary-90" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">smart_toy</span>
        <div class="flex flex-col"><span class="font-title text-title-md text-light-on-primary">Asisten Carya</span><span class="font-label text-label-sm text-primary-90">Siap bantu operasional &amp; loyalti</span></div>
      </div>
      <button id="chatbot-close-btn" type="button" aria-label="Tutup chat" class="p-gutter-xs rounded text-primary-90 hover:bg-primary-30"><span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span></button>
    </header>
    <div id="chatbot-messages" class="p-gutter-md flex flex-col gap-gutter-sm bg-light-surface max-h-72 overflow-y-auto">
      <div class="self-start max-w-[85%] bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-surface">Halo! Tanyakan ringkasan member atau ide promo poin Carya Club.</div>
    </div>
    <form id="chatbot-form" class="p-gutter-sm border-t border-light-outline-variant/60 bg-light-surface-container-lowest flex items-center gap-gutter-xs">
      <input id="chatbot-input" type="text" placeholder="Tulis pertanyaan..." class="flex-1 rounded border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs text-body-sm text-light-on-surface focus:ring-light-primary focus:border-light-primary">
      <button type="submit" aria-label="Kirim pesan" class="inline-flex items-center justify-center w-9 h-9 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container"><span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span></button>
    </form>
  </section>
  <script>
    (function () {
      const t = document.getElementById('chatbot-toggle-btn'), p = document.getElementById('chatbot-panel'), c = document.getElementById('chatbot-close-btn'), f = document.getElementById('chatbot-form'), i = document.getElementById('chatbot-input'), m = document.getElementById('chatbot-messages');
      if (t && p) t.addEventListener('click', function () { p.hidden = !p.hidden; });
      if (c && p) c.addEventListener('click', function () { p.hidden = true; });
      if (f && i && m) f.addEventListener('submit', function (e) { e.preventDefault(); const v = i.value.trim(); if (!v) return; const u = document.createElement('div'); u.className = 'self-end max-w-[85%] bg-light-primary text-light-on-primary rounded-lg px-gutter-md py-gutter-sm font-body text-body-sm'; u.textContent = v; m.appendChild(u); i.value = ''; const r = document.createElement('div'); r.className = 'self-start max-w-[85%] bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-surface'; r.textContent = 'Member Gold & Platinum menyumbang 62% kunjungan ulang minggu ini.'; m.appendChild(r); });
    })();
  </script>


</body></html>