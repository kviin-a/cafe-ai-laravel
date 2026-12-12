<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carya Admin — Ringkasan &amp; Analitik</title>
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
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [hidden] { display: none !important; }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Top App Header -->
    <header class="sticky top-0 z-30 bg-light-primary text-light-on-primary border-b border-primary-30">
      <div class="flex items-center justify-between px-gutter-lg h-16 gap-gutter-md">
        <div class="flex items-center gap-gutter-lg">
          <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded bg-primary-30 text-light-on-primary hover:bg-primary-40 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">menu</span>
          </button>

          <a href="{{ route("dashboard") }}" class="flex items-center gap-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-90 rounded">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded bg-primary-90 text-light-primary">
              <span class="material-symbols-outlined text-title-lg" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">local_cafe</span>
            </span>
            <span data-design-text-token="headline-sm" class="font-headline text-headline-sm text-light-on-primary tracking-tight">Carya</span>
          </a>

          <nav aria-label="Navigasi utama atas" class="hidden md:flex items-center gap-gutter-xs ml-gutter-md">
            <a href="{{ route("dashboard") }}" aria-current="page" class="px-gutter-md py-gutter-sm rounded bg-primary-30 text-light-on-primary font-label">
              <span data-design-text-token="label-lg" class="text-label-lg">Ringkasan</span>
            </a>
            <a href="{{ route("orders.index") }}" class="px-gutter-md py-gutter-sm rounded text-primary-90 hover:bg-primary-30/60 hover:text-light-on-primary transition-colors duration-state-change font-label">
              <span data-design-text-token="label-lg" class="text-label-lg">Pesanan</span>
            </a>
            <a href="{{ route("inventory.index") }}" class="px-gutter-md py-gutter-sm rounded text-primary-90 hover:bg-primary-30/60 hover:text-light-on-primary transition-colors duration-state-change font-label">
              <span data-design-text-token="label-lg" class="text-label-lg">Menu &amp; Stok</span>
            </a>
          </nav>
        </div>

        <div class="relative flex items-center gap-gutter-sm">
          <button id="global-search-btn" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Cari transaksi atau menu" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-30/70 text-primary-90 hover:bg-primary-30 hover:text-light-on-primary transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">search</span>
          </button>

          <button id="notif-btn" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Notifikasi" class="relative inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-30/70 text-primary-90 hover:bg-primary-30 hover:text-light-on-primary transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications</span>
            <span id="notif-dot" class="w-2 h-2 rounded-full bg-secondary-60 absolute top-2 right-2"></span>
          </button>

          <!-- Notification Popover -->
          <div id="notif-panel" hidden class="absolute right-0 top-12 w-80 bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant rounded-lg shadow-lg z-50 overflow-hidden">
            <div class="flex items-center justify-between px-gutter-md py-gutter-sm border-b border-light-outline-variant/60 bg-light-surface-container-low/50">
              <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-surface">Notifikasi Operasional</span>
              <button id="notif-mark-read" type="button" class="font-label text-label-md text-light-primary hover:underline">Tandai dibaca</button>
            </div>
            <ul class="divide-y divide-light-outline-variant/40">
              <li class="px-gutter-md py-gutter-sm hover:bg-light-surface-container-low/40 flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-title-md text-light-primary mt-0.5" aria-hidden="true">receipt_long</span>
                <div class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-surface">Pesanan baru #CRY-1049</span>
                  <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">2x Es Kopi Susu Gula Aren • Baru saja</span>
                </div>
              </li>
              <li class="px-gutter-md py-gutter-sm hover:bg-light-surface-container-low/40 flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-title-md text-light-warning mt-0.5" aria-hidden="true">inventory_2</span>
                <div class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-surface">Stok Susu Oat menipis</span>
                  <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Tersisa 6 liter di Gerai Kemang • 14 mnt lalu</span>
                </div>
              </li>
              <li class="px-gutter-md py-gutter-sm hover:bg-light-surface-container-low/40 flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-title-md text-light-success mt-0.5" aria-hidden="true">point_of_sale</span>
                <div class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-surface">Shift Kasir Senopati dibuka</span>
                  <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Oleh Barista Tania • 07:00 WIB</span>
                </div>
              </li>
            </ul>
          </div>

          <div class="flex items-center gap-gutter-sm pl-gutter-sm border-l border-primary-30">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrANwTGRcT0LiaAY094loMlNdHqoRp99xe2xg6K8hwTvxDl_eVIM7mhg6pllhhBFEG6_N7SvLKG1BpK9atk8D8hTRGmzIajdHUSmAurHFPhzxTbcMaXIi3rN-XZrYWnC22r3g6K8w84h_71c6cN2zV-Fz65U0d1xe7he8tR5eljJw8e6qhLtbBqH_LbRxS-ox9Z-cSs88j07FHVJ4XyFpqaVZWBUjAICQZNdd646e2gbUs_Rjd9kGqcOTA" alt="Raka Pratama" class="w-8 h-8 rounded-full object-cover border border-primary-60">
            <div class="hidden sm:flex flex-col">
              <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-primary">Raka Pratama</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-primary-90">Manajer Gerai</span>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Global Search Modal -->
    <div id="global-search-panel" hidden class="fixed inset-0 z-50 bg-light-scrim/40 flex items-start justify-center pt-20 px-gutter-md">
      <div class="w-full max-w-xl bg-light-surface-container-lowest border border-light-outline-variant rounded-lg shadow-xl overflow-hidden">
        <div class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm border-b border-light-outline-variant/60">
          <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant" aria-hidden="true">search</span>
          <input id="global-search-input" type="text" placeholder="Cari pesanan (#CRY), menu, atau pelanggan..." class="w-full border-0 bg-transparent text-body-md text-light-on-surface focus:ring-0 p-gutter-xs">
          <button id="global-search-close" type="button" aria-label="Tutup pencarian" class="p-gutter-xs rounded text-light-on-surface-variant hover:bg-light-surface-container-low">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
          </button>
        </div>
        <ul id="global-search-results" class="divide-y divide-light-outline-variant/40 max-h-72 overflow-y-auto">
          <li>
            <a href="{{ route("orders.index") }}" class="search-entry flex items-center justify-between px-gutter-md py-gutter-sm hover:bg-light-surface-container-low">
              <span class="font-body text-body-md text-light-on-surface">#CRY-1048 — Nadia Kusuma (QRIS)</span>
              <span class="font-label text-label-md text-light-primary">Pesanan</span>
            </a>
          </li>
          <li>
            <a href="{{ route("inventory.index") }}" class="search-entry flex items-center justify-between px-gutter-md py-gutter-sm hover:bg-light-surface-container-low">
              <span class="font-body text-body-md text-light-on-surface">Es Kopi Susu Gula Aren (418 terjual)</span>
              <span class="font-label text-label-md text-light-primary">Menu &amp; Stok</span>
            </a>
          </li>
          <li>
            <a href="{{ route("customers.index") }}" class="search-entry flex items-center justify-between px-gutter-md py-gutter-sm hover:bg-light-surface-container-low">
              <span class="font-body text-body-md text-light-on-surface">Dimas Wijaya — Member Gold (420 poin)</span>
              <span class="font-label text-label-md text-light-primary">Pelanggan</span>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <!-- App Body: Sidebar + Main Workspace -->
    <div class="flex-1 flex">

      <!-- Left Sidebar Navigation -->
      <aside id="sidebar-nav" class="hidden lg:flex flex-col justify-between w-60 shrink-0 min-h-[1024px] bg-light-surface-container-lowest border-r border-light-outline-variant/60 p-gutter-md" data-stitch-vh="min-h-[1024px]===min-h-screen">
        <div class="flex flex-col gap-gutter-lg">
          <div class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-sm" class="px-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Operasional</span>
            <nav aria-label="Menu operasional" class="flex flex-col gap-gutter-xs mt-gutter-xs">
              <a href="{{ route("dashboard") }}" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded bg-primary-99 text-light-primary border border-primary-90/60 font-label">
                <span class="material-symbols-outlined text-title-lg" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">analytics</span>
                <span data-design-text-token="label-lg" class="text-label-lg">Ringkasan &amp; Analitik</span>
              </a>
              <a href="{{ route("orders.index") }}" class="flex items-center justify-between gap-gutter-sm px-gutter-sm py-gutter-sm rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change font-label">
                <span class="flex items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">receipt_long</span>
                  <span data-design-text-token="label-lg" class="text-label-lg">Daftar Pesanan</span>
                </span>
                <span data-design-text-token="label-sm" class="px-gutter-sm py-gutter-xs rounded-full bg-secondary-95 text-light-on-secondary-container text-label-sm tabular-nums">12</span>
              </a>
              <a href="{{ route("inventory.index") }}" class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change font-label">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">inventory_2</span>
                <span data-design-text-token="label-lg" class="text-label-lg">Menu &amp; Stok</span>
              </a>
            </nav>
          </div>

          <div class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-sm" class="px-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Bisnis &amp; Gerai</span>
            <nav aria-label="Menu bisnis" class="flex flex-col gap-gutter-xs mt-gutter-xs">
              <a href="{{ route("customers.index") }}" class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change font-label">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">group</span>
                <span data-design-text-token="label-lg" class="text-label-lg">Pelanggan &amp; Loyalti</span>
              </a>
              <a href="{{ route("outlets.index") }}" class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change font-label">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">point_of_sale</span>
                <span data-design-text-token="label-lg" class="text-label-lg">Outlet &amp; Kasir</span>
              </a>
              <a href="{{ route("settings.index") }}" class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change font-label">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">settings</span>
                <span data-design-text-token="label-lg" class="text-label-lg">Pengaturan</span>
              </a>
            </nav>
          </div>
        </div>

        <!-- Shift Status Card in Sidebar -->
        <div class="bg-light-surface-container-low border border-light-outline-variant/50 rounded-md p-gutter-md flex flex-col gap-gutter-xs">
          <div class="flex items-center justify-between gap-gutter-sm">
            <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface">Gerai Kemang</span>
            <span data-design-text-token="label-sm" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-success-container text-light-on-success-container font-label text-label-sm">Buka</span>
          </div>
          <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Shift Pagi aktif • 2 kasir daring</p>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 p-gutter-lg flex flex-col gap-gutter-lg max-w-7xl mx-auto w-full">

        <!-- Page Header & Filter Controls -->
        <section class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface">Ringkasan Penjualan &amp; Analitik</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">Pantau performa gerai, tren pesanan harian, dan menu terlaris Carya secara waktu nyata.</p>
          </div>

          <div class="flex flex-wrap xl:flex-nowrap items-center gap-gutter-sm shrink-0">
            <button data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" type="button" class="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-label hover:bg-light-surface-container-low transition-colors duration-state-change whitespace-nowrap">
              <span class="material-symbols-outlined text-title-md text-light-on-surface-variant" aria-hidden="true">calendar_today</span>
              <span data-design-text-token="label-lg" class="text-label-lg">6 – 12 Des 2026</span>
            </button>

            <button data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" type="button" class="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-label hover:bg-light-surface-container-low transition-colors duration-state-change whitespace-nowrap">
              <span class="material-symbols-outlined text-title-md text-light-on-surface-variant" aria-hidden="true">filter_list</span>
              <span data-design-text-token="label-lg" class="text-label-lg">Semua Gerai</span>
            </button>

            <button data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" type="button" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-light-primary text-light-on-primary font-label hover:bg-light-primary-container transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 whitespace-nowrap">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">download</span>
              <span data-design-text-token="label-lg" class="text-label-lg">Ekspor Laporan</span>
            </button>
          </div>
        </section>

        <!-- Row 1: 4 KPI Metric Cards -->
        <section aria-label="Metrik utama" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-md items-stretch">
          <!-- KPI 1 -->
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
              <h2 data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Total Pendapatan</h2>
              <span class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-light-success-container text-light-on-success-container font-label text-label-md">
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">trending_up</span>
                <span data-design-text-token="label-md" class="tabular-nums">+14,2%</span>
              </span>
            </header>
            <p data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface tabular-nums whitespace-nowrap">Rp 48.640.000</p>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Naik Rp 6.050.000 dari pekan lalu</p>
          </article>

          <!-- KPI 2 -->
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
              <h2 data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Total Pesanan</h2>
              <span class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-light-success-container text-light-on-success-container font-label text-label-md">
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">trending_up</span>
                <span data-design-text-token="label-md" class="tabular-nums">+9,8%</span>
              </span>
            </header>
            <p data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface tabular-nums">1.428</p>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">62% Dine-In • 38% Delivery</p>
          </article>

          <!-- KPI 3 -->
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
              <h2 data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Rata-rata Transaksi</h2>
              <span class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-light-success-container text-light-on-success-container font-label text-label-md">
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">trending_up</span>
                <span data-design-text-token="label-md" class="tabular-nums">+4,1%</span>
              </span>
            </header>
            <p data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface tabular-nums">Rp 34.060</p>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Rata-rata 2,4 item per struk</p>
          </article>

          <!-- KPI 4 -->
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
              <h2 data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Pelanggan Baru</h2>
              <span class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-secondary-95 text-light-on-secondary-container font-label text-label-md">
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">person_add</span>
                <span data-design-text-token="label-md" class="tabular-nums">+18,5%</span>
              </span>
            </header>
            <p data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface tabular-nums">312</p>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Member loyalitas aktif minggu ini</p>
          </article>
        </section>

        <!-- Row 2: Main Analytics Charts (8 cols + 4 cols) -->
        <section aria-label="Grafik performa" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-stretch">

          <!-- Daily Revenue Bar Chart -->
          <article class="lg:col-span-8 h-full bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-lg">
            <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Tren Pendapatan Harian</h2>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Perbandingan omzet harian berdasarkan kanal pemesanan</p>
              </div>

              <div role="tablist" aria-label="Filter kanal grafik" class="inline-flex items-center p-gutter-xs rounded-md bg-light-surface-container-low border border-light-outline-variant/50 gap-gutter-xs">
                <button type="button" data-channel="all" class="channel-tab px-gutter-sm py-gutter-xs rounded-sm bg-light-primary text-light-on-primary font-label text-label-md transition-colors duration-state-change">Semua</button>
                <button type="button" data-channel="dinein" class="channel-tab px-gutter-sm py-gutter-xs rounded-sm text-light-on-surface-variant hover:text-light-on-surface font-label text-label-md transition-colors duration-state-change">Dine-In</button>
                <button type="button" data-channel="delivery" class="channel-tab px-gutter-sm py-gutter-xs rounded-sm text-light-on-surface-variant hover:text-light-on-surface font-label text-label-md transition-colors duration-state-change">Delivery</button>
              </div>
            </header>

            <!-- Bar Chart Visualization -->
            <div class="flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between bg-light-surface-container-low/60 rounded-md px-gutter-md py-gutter-sm">
                <span id="chart-selected-day" data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Puncak Mingguan: Sabtu, 12 Des</span>
                <span id="chart-selected-value" data-design-text-token="title-md" class="font-title text-title-md text-light-primary tabular-nums">Rp 9.420.000 • 274 pesanan</span>
              </div>

              <div id="revenue-bars" class="grid grid-cols-7 gap-gutter-sm items-end h-52 pt-gutter-md border-b border-light-outline-variant/60 pb-gutter-sm">
                <!-- Bars populated cleanly in markup + interactive JS -->
                <button type="button" data-day="Senin, 6 Des" data-val="Rp 5.420.000 • 164 pesanan" class="bar-item group flex flex-col items-center justify-end gap-gutter-xs h-full focus-visible:outline-none">
                  <span class="w-full max-w-10 rounded-t bg-primary-60 group-hover:bg-light-primary transition-colors duration-state-change" style="height: 58%;"></span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Sen</span>
                </button>
                <button type="button" data-day="Selasa, 7 Des" data-val="Rp 6.180.000 • 182 pesanan" class="bar-item group flex flex-col items-center justify-end gap-gutter-xs h-full focus-visible:outline-none">
                  <span class="w-full max-w-10 rounded-t bg-primary-60 group-hover:bg-light-primary transition-colors duration-state-change" style="height: 66%;"></span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Sel</span>
                </button>
                <button type="button" data-day="Rabu, 8 Des" data-val="Rp 5.890.000 • 175 pesanan" class="bar-item group flex flex-col items-center justify-end gap-gutter-xs h-full focus-visible:outline-none">
                  <span class="w-full max-w-10 rounded-t bg-primary-60 group-hover:bg-light-primary transition-colors duration-state-change" style="height: 62%;"></span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Rab</span>
                </button>
                <button type="button" data-day="Kamis, 9 Des" data-val="Rp 6.940.000 • 204 pesanan" class="bar-item group flex flex-col items-center justify-end gap-gutter-xs h-full focus-visible:outline-none">
                  <span class="w-full max-w-10 rounded-t bg-primary-60 group-hover:bg-light-primary transition-colors duration-state-change" style="height: 74%;"></span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Kam</span>
                </button>
                <button type="button" data-day="Jumat, 10 Des" data-val="Rp 7.810.000 • 229 pesanan" class="bar-item group flex flex-col items-center justify-end gap-gutter-xs h-full focus-visible:outline-none">
                  <span class="w-full max-w-10 rounded-t bg-primary-40 group-hover:bg-light-primary transition-colors duration-state-change" style="height: 83%;"></span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Jum</span>
                </button>
                <button type="button" data-day="Sabtu, 12 Des" data-val="Rp 9.420.000 • 274 pesanan" class="bar-item group flex flex-col items-center justify-end gap-gutter-xs h-full focus-visible:outline-none">
                  <span class="w-full max-w-10 rounded-t bg-light-primary transition-colors duration-state-change" style="height: 98%;"></span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-primary font-semibold">Sab</span>
                </button>
                <button type="button" data-day="Minggu, 11 Des" data-val="Rp 6.980.000 • 200 pesanan" class="bar-item group flex flex-col items-center justify-end gap-gutter-xs h-full focus-visible:outline-none">
                  <span class="w-full max-w-10 rounded-t bg-primary-40 group-hover:bg-light-primary transition-colors duration-state-change" style="height: 76%;"></span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Min</span>
                </button>
              </div>
            </div>
          </article>

          <!-- Category Donut Chart -->
          <article class="lg:col-span-4 h-full bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-lg">
            <header class="flex flex-col gap-gutter-xs">
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Komposisi Kategori</h2>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Kontribusi penjualan berdasarkan kategori menu</p>
            </header>

            <div class="flex items-center justify-center py-gutter-sm">
              <div class="relative w-40 h-40 flex items-center justify-center">
                <svg viewBox="0 0 120 120" class="w-full h-full -rotate-90" role="img" aria-label="Grafik donat komposisi kategori">
                  <circle cx="60" cy="60" r="44" fill="none" stroke="#E5EEFF" stroke-width="18"></circle>
                  <!-- Kopi 54% (circumference ~276.46 -> 149.29) -->
                  <circle cx="60" cy="60" r="44" fill="none" stroke="#002E21" stroke-width="18" stroke-dasharray="149.29 276.46" stroke-dashoffset="0"></circle>
                  <!-- Non-Kopi 26% (71.88) -->
                  <circle cx="60" cy="60" r="44" fill="none" stroke="#CA7F4C" stroke-width="18" stroke-dasharray="71.88 276.46" stroke-dashoffset="-149.29"></circle>
                  <!-- Pastry 20% (55.29) -->
                  <circle cx="60" cy="60" r="44" fill="none" stroke="#346EF6" stroke-width="18" stroke-dasharray="55.29 276.46" stroke-dashoffset="-221.17"></circle>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                  <span data-design-text-token="headline-sm" class="font-headline text-headline-sm text-light-on-surface tabular-nums">1.428</span>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant">Porsi</span>
                </div>
              </div>
            </div>

            <ul class="flex flex-col gap-gutter-sm">
              <li class="flex items-center justify-between gap-gutter-sm">
                <span class="flex items-center gap-gutter-sm">
                  <span class="w-3 h-3 rounded-full bg-light-primary shrink-0"></span>
                  <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface">Kopi &amp; Espresso</span>
                </span>
                <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-surface tabular-nums">54%</span>
              </li>
              <li class="flex items-center justify-between gap-gutter-sm">
                <span class="flex items-center gap-gutter-sm">
                  <span class="w-3 h-3 rounded-full bg-secondary-60 shrink-0"></span>
                  <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface">Non-Kopi &amp; Matcha</span>
                </span>
                <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-surface tabular-nums">26%</span>
              </li>
              <li class="flex items-center justify-between gap-gutter-sm">
                <span class="flex items-center gap-gutter-sm">
                  <span class="w-3 h-3 rounded-full bg-tertiary-50 shrink-0"></span>
                  <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface">Pastry &amp; Bakery</span>
                </span>
                <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-surface tabular-nums">20%</span>
              </li>
            </ul>
          </article>
        </section>

        <!-- Row 3: Recent Transactions Table + Best Selling Menu -->
        <section aria-label="Transaksi dan menu terlaris" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-stretch">

          <!-- Recent Transactions Table (7 cols) -->
          <article class="lg:col-span-7 h-full bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
            <header class="flex items-center justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Transaksi Terbaru</h2>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Pesanan masuk dari kasir gerai dan aplikasi pemesanan</p>
              </div>
              <a href="#pesanan" class="inline-flex items-center gap-gutter-xs text-light-primary hover:text-light-primary-container font-label">
                <span data-design-text-token="label-lg" class="text-label-lg">Lihat Semua</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </header>

            <div class="w-full overflow-x-auto border border-light-outline-variant/50 rounded-md">
              <!-- COMPONENT: table-standard -->
              <div data-component-id="table-standard" data-component-type="table" data-component-variant="standard">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="border-b border-light-outline-variant/60 bg-light-surface-container-low/60">
                      <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant font-label">
                        <span data-design-text-token="label-md" class="text-label-md">ID Pesanan</span>
                      </th>
                      <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant font-label">
                        <span data-design-text-token="label-md" class="text-label-md">Pelanggan</span>
                      </th>
                      <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant font-label">
                        <span data-design-text-token="label-md" class="text-label-md">Pembayaran</span>
                      </th>
                      <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant font-label">
                        <span data-design-text-token="label-md" class="text-label-md">Total</span>
                      </th>
                      <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant font-label">
                        <span data-design-text-token="label-md" class="text-label-md">Status</span>
                      </th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-light-outline-variant/40">
                    <tr class="hover:bg-light-surface-container-low/40 transition-colors duration-state-change">
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-light-on-surface">#CRY-1048</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface">Nadia Kusuma</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">QRIS</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface tabular-nums">Rp 92.000</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="label-md" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-success-container text-light-on-success-container font-label text-label-md">Selesai</span>
                      </td>
                    </tr>
                    <tr class="hover:bg-light-surface-container-low/40 transition-colors duration-state-change">
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-light-on-surface">#CRY-1047</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface">Dimas Wijaya</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Debit</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface tabular-nums">Rp 148.000</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="label-md" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-warning-container text-light-on-warning-container font-label text-label-md">Disiapkan</span>
                      </td>
                    </tr>
                    <tr class="hover:bg-light-surface-container-low/40 transition-colors duration-state-change">
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-light-on-surface">#CRY-1046</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface">Sinta Permata</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">QRIS</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface tabular-nums">Rp 64.000</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="label-md" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-success-container text-light-on-success-container font-label text-label-md">Selesai</span>
                      </td>
                    </tr>
                    <tr class="hover:bg-light-surface-container-low/40 transition-colors duration-state-change">
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-light-on-surface">#CRY-1045</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface">Bima Putra</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Tunai</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface tabular-nums">Rp 38.000</span>
                      </td>
                      <td class="px-gutter-md py-gutter-sm">
                        <span data-design-text-token="label-md" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-success-container text-light-on-success-container font-label text-label-md">Selesai</span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </article>

          <!-- Top Selling Menu (5 cols) -->
          <article class="lg:col-span-5 h-full bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
            <header class="flex items-center justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Menu Terlaris</h2>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Item dengan volume penjualan tertinggi</p>
              </div>
              <a href="#menu-stok" class="inline-flex items-center gap-gutter-xs text-light-primary hover:text-light-primary-container font-label">
                <span data-design-text-token="label-lg" class="text-label-lg">Kelola</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </header>

            <div class="flex flex-col gap-gutter-sm">
              <!-- Item 1 -->
              <a href="#menu-kopi-aren" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="bg-light-surface-container-lowest border border-light-outline-variant/50 rounded-md p-gutter-sm flex items-center justify-between gap-gutter-md hover:bg-light-surface-container-low transition-colors duration-state-change">
                <div class="flex items-center gap-gutter-md min-w-0">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrC3J_ctvXAT2xLK4xigNZRaVnXNnb7LePzh4Zm_vYMiT1dyqEmldM46nDdBdtiTrCsogIES-ZNOz19aY1OeYk3MhjxGXeBMgzNKH-6F-jLBrbC9a3tYVCrQ9xR3LQkdu14Ym20XWrDkHUZQ3RhdnuAVtbcqupuUAyix1qJWh5jc1ov7ce-Huto8G3QoFQmYT4Sa2eZw1EVGcDKzVyTAcVJGTVKgdGplKoFZL7tizQcbt_287kRof-fOUg" alt="Es Kopi Susu Gula Aren" class="w-14 h-14 rounded object-cover shrink-0">
                  <div class="flex flex-col gap-gutter-xs min-w-0">
                    <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Es Kopi Susu Gula Aren</h3>
                    <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant tabular-nums">418 porsi • Rp 28.000</p>
                  </div>
                </div>
                <span data-design-text-token="label-md" class="font-label text-label-md text-light-primary tabular-nums shrink-0">Rp 11,7 jt</span>
              </a>

              <!-- Item 2 -->
              <a href="#menu-matcha-oat" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="bg-light-surface-container-lowest border border-light-outline-variant/50 rounded-md p-gutter-sm flex items-center justify-between gap-gutter-md hover:bg-light-surface-container-low transition-colors duration-state-change">
                <div class="flex items-center gap-gutter-md min-w-0">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrDweVy4A9jN5SyVwHQna068UI29MzQCk4Eq0_-NdgtqqQfJ8Mw_gJyAnZ3Pqpko-pubbfwJQuPFQBXoBvCPI2rtx2v9llpN7TVIYgZ4fl4poH8XbzAigScwcwVTRkcoa-AtI12RfwYbEgxf0HwTIa2Uy8R6GOykNQueqoVpS3cHXSmVmpFIFFoa_IG_S6oAo6LCkFHt_DMo4q9Las3eLNUMVA0C7WtfbmI37bhQ4v4PKayGkokZ8Qr9Jw" alt="Matcha Oat Latte" class="w-14 h-14 rounded object-cover shrink-0">
                  <div class="flex flex-col gap-gutter-xs min-w-0">
                    <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Matcha Oat Latte</h3>
                    <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant tabular-nums">284 porsi • Rp 36.000</p>
                  </div>
                </div>
                <span data-design-text-token="label-md" class="font-label text-label-md text-light-primary tabular-nums shrink-0">Rp 10,2 jt</span>
              </a>

              <!-- Item 3 -->
              <a href="#menu-croissant" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="bg-light-surface-container-lowest border border-light-outline-variant/50 rounded-md p-gutter-sm flex items-center justify-between gap-gutter-md hover:bg-light-surface-container-low transition-colors duration-state-change">
                <div class="flex items-center gap-gutter-md min-w-0">
                  <img src="https://lh3.googleusercontent.com/aida/ALJJyrBzLJl3EUJIrsACbQ08-ejEAISj_OF_KYovLgKgQ_PNuKP3e6FLaHvXuzRKSMmCw5UoeevdXSaJKJFAiXLkiMYW-j_-m_AsUeG7bmxhdLDlKUusCz4f01Yjj09nJ0E2IzERilen9wEEJkIEvsL3a2SO_SqylUtAwJJrVPj-Fj1mesDyUrwA_lBd7IGEzfAIXQSc1f2PTxt4KzGM3vA6NuDL1wvUtKGbNBrkv4p-H8PoDTinmzaWUjEoYw" alt="Butter Croissant" class="w-14 h-14 rounded object-cover shrink-0">
                  <div class="flex flex-col gap-gutter-xs min-w-0">
                    <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Butter Croissant</h3>
                    <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant tabular-nums">236 porsi • Rp 26.000</p>
                  </div>
                </div>
                <span data-design-text-token="label-md" class="font-label text-label-md text-light-primary tabular-nums shrink-0">Rp 6,1 jt</span>
              </a>
            </div>
          </article>

        </section>

      </main>
    </div>
  </div>

  <script>
    (function () {
      const mobileBtn = document.getElementById('mobile-menu-btn');
      const sidebar = document.getElementById('sidebar-nav');
      if (mobileBtn && sidebar) {
        mobileBtn.addEventListener('click', function () {
          sidebar.classList.toggle('hidden');
          sidebar.classList.toggle('flex');
        });
      }

      const dayLabel = document.getElementById('chart-selected-day');
      const valLabel = document.getElementById('chart-selected-value');
      const bars = document.querySelectorAll('.bar-item');
      bars.forEach(function (btn) {
        btn.addEventListener('click', function () {
          if (dayLabel && valLabel) {
            dayLabel.textContent = btn.getAttribute('data-day');
            valLabel.textContent = btn.getAttribute('data-val');
          }
        });
      });

      const channelTabs = document.querySelectorAll('.channel-tab');
      channelTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          channelTabs.forEach(function (t) {
            t.classList.remove('bg-light-primary', 'text-light-on-primary');
            t.classList.add('text-light-on-surface-variant');
          });
          tab.classList.add('bg-light-primary', 'text-light-on-primary');
          tab.classList.remove('text-light-on-surface-variant');
        });
      });

      const notifBtn = document.getElementById('notif-btn');
      const notifPanel = document.getElementById('notif-panel');
      const notifMarkRead = document.getElementById('notif-mark-read');
      const notifDot = document.getElementById('notif-dot');
      if (notifBtn && notifPanel) {
        notifBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          notifPanel.hidden = !notifPanel.hidden;
        });
        document.addEventListener('click', function (e) {
          if (!notifPanel.hidden && !notifPanel.contains(e.target)) {
            notifPanel.hidden = true;
          }
        });
      }
      if (notifMarkRead && notifDot) {
        notifMarkRead.addEventListener('click', function () {
          notifDot.hidden = true;
          notifMarkRead.textContent = 'Semua dibaca';
        });
      }

      const searchBtn = document.getElementById('global-search-btn');
      const searchPanel = document.getElementById('global-search-panel');
      const searchClose = document.getElementById('global-search-close');
      const searchInput = document.getElementById('global-search-input');
      const searchEntries = document.querySelectorAll('.search-entry');
      if (searchBtn && searchPanel) {
        searchBtn.addEventListener('click', function () {
          searchPanel.hidden = false;
          if (searchInput) searchInput.focus();
        });
        if (searchClose) {
          searchClose.addEventListener('click', function () {
            searchPanel.hidden = true;
          });
        }
        searchPanel.addEventListener('click', function (e) {
          if (e.target === searchPanel) searchPanel.hidden = true;
        });
        if (searchInput) {
          searchInput.addEventListener('input', function () {
            const q = searchInput.value.toLowerCase();
            searchEntries.forEach(function (item) {
              const match = item.textContent.toLowerCase().indexOf(q) !== -1;
              item.parentElement.hidden = !match;
            });
          });
        }
      }
    })();
  </script>
  <!-- Floating Carya Chatbot -->
  <button id="chatbot-toggle-btn" type="button" aria-label="Buka Asisten Carya" class="fixed bottom-6 right-6 z-40 inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full bg-light-primary text-light-on-primary shadow-lg hover:bg-light-primary-container transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
    <span class="material-symbols-outlined text-title-lg" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">smart_toy</span>
    <span data-design-text-token="label-lg" class="font-label text-label-lg">Asisten Carya</span>
  </button>

  <section id="chatbot-panel" hidden aria-label="Asisten Carya Chatbot" class="fixed bottom-20 right-6 z-40 w-80 sm:w-96 bg-light-surface-container-lowest border border-light-outline-variant rounded-xl shadow-xl overflow-hidden flex flex-col">
    <header class="bg-light-primary text-light-on-primary px-gutter-md py-gutter-sm flex items-center justify-between gap-gutter-sm">
      <div class="flex items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-title-lg text-primary-90" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">smart_toy</span>
        <div class="flex flex-col">
          <span class="font-title text-title-md text-light-on-primary">Asisten Carya</span>
          <span class="font-label text-label-sm text-primary-90">Siap bantu operasional &amp; menu</span>
        </div>
      </div>
      <button id="chatbot-close-btn" type="button" aria-label="Tutup chat" class="p-gutter-xs rounded text-primary-90 hover:bg-primary-30 hover:text-light-on-primary">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </header>

    <div id="chatbot-messages" class="p-gutter-md flex flex-col gap-gutter-sm bg-light-surface max-h-72 overflow-y-auto">
      <div class="self-start max-w-[85%] bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg px-gutter-md py-gutter-sm">
        <p class="font-body text-body-sm text-light-on-surface">Halo! Ada yang bisa saya bantu? Anda bisa tanyakan ringkasan omzet, stok bahan menipis, atau menu terlaris.</p>
      </div>
      <div class="flex flex-wrap gap-gutter-xs">
        <button type="button" data-q="Cek stok menipis" class="chat-quick-btn px-gutter-sm py-gutter-xs rounded-full bg-primary-99 text-light-primary border border-primary-90/60 font-label text-label-sm hover:bg-primary-95">Cek stok menipis</button>
        <button type="button" data-q="Omzet hari ini" class="chat-quick-btn px-gutter-sm py-gutter-xs rounded-full bg-primary-99 text-light-primary border border-primary-90/60 font-label text-label-sm hover:bg-primary-95">Omzet hari ini</button>
      </div>
    </div>

    <form id="chatbot-form" class="p-gutter-sm border-t border-light-outline-variant/60 bg-light-surface-container-lowest flex items-center gap-gutter-xs">
      <input id="chatbot-input" type="text" placeholder="Tulis pertanyaan..." class="flex-1 rounded border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs text-body-sm text-light-on-surface focus:ring-light-primary focus:border-light-primary">
      <button type="submit" aria-label="Kirim pesan" class="inline-flex items-center justify-center w-9 h-9 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
      </button>
    </form>
  </section>

  <script>
    (function () {
      const chatToggle = document.getElementById('chatbot-toggle-btn');
      const chatPanel = document.getElementById('chatbot-panel');
      const chatClose = document.getElementById('chatbot-close-btn');
      const chatForm = document.getElementById('chatbot-form');
      const chatInput = document.getElementById('chatbot-input');
      const chatMessages = document.getElementById('chatbot-messages');
      if (chatToggle && chatPanel) {
        chatToggle.addEventListener('click', function () { chatPanel.hidden = !chatPanel.hidden; });
      }
      if (chatClose && chatPanel) {
        chatClose.addEventListener('click', function () { chatPanel.hidden = true; });
      }
      function appendMsg(text, isUser) {
        if (!chatMessages) return;
        const bubble = document.createElement('div');
        bubble.className = isUser
          ? 'self-end max-w-[85%] bg-light-primary text-light-on-primary rounded-lg px-gutter-md py-gutter-sm font-body text-body-sm'
          : 'self-start max-w-[85%] bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-surface';
        bubble.textContent = text;
        chatMessages.appendChild(bubble);
        chatMessages.scrollTop = chatMessages.scrollHeight;
      }
      document.querySelectorAll('.chat-quick-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const q = btn.getAttribute('data-q');
          appendMsg(q, true);
          const reply = q.indexOf('stok') !== -1
            ? 'Susu Oat tersisa 6 liter dan Biji Arabika Gayo tersisa 3,5 kg di Gerai Kemang.'
            : 'Total omzet hari ini Rp 12.480.000 dari 364 pesanan (naik 14,2%).';
          appendMsg(reply, false);
        });
      });
      if (chatForm && chatInput) {
        chatForm.addEventListener('submit', function (e) {
          e.preventDefault();
          const val = chatInput.value.trim();
          if (!val) return;
          appendMsg(val, true);
          chatInput.value = '';
          appendMsg('Terima kasih! Saya sudah mencatat pertanyaan "' + val + '" untuk tim operasional Carya.', false);
        });
      }
    })();
  </script>


</body></html>