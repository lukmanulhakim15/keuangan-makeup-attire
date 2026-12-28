<?php
session_start();
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Amanda Makeup & Attire — Manajemen Keuangan</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Lucide Icons CDN -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <!-- jsPDF & jsPDF-AutoTable CDN -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            cream: '#FAF7F5',
            borderWarm: '#F0E6E2',
            rose: {
              DEFAULT: '#9E676C',
              hover: '#855358',
              soft: '#F3EAE9',
              light: '#F9F3F2'
            },
            sage: {
              DEFAULT: '#5B8C6E',
              soft: '#ECF4EF'
            },
            sand: {
              DEFAULT: '#C79E73',
              soft: '#F8F1E9'
            },
            ink: {
              DEFAULT: '#2B2324',
              muted: '#7E7173'
            }
          },
          fontFamily: {
            serif: ['"Playfair Display"', 'Georgia', 'serif'],
            sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif']
          },
          boxShadow: {
            card: '0 4px 20px -2px rgba(43, 35, 36, 0.03), 0 1px 3px 0 rgba(43, 35, 36, 0.02)',
            btn: '0 6px 16px -4px rgba(158, 103, 108, 0.4)'
          }
        }
      }
    };
  </script>

  <style>
    body {
      background-color: #FAF7F5;
      color: #2B2324;
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #FAF7F5;
    }
    ::-webkit-scrollbar-thumb {
      background: #DFD2CD;
      border-radius: 999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #C9B7B0;
    }

    /* Sidebar submenu transition */
    .submenu-content {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease-out;
    }
    .submenu-content.open {
      max-height: 300px;
    }

    /* Toast animation */
    @keyframes slideUp {
      from { transform: translateY(20px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    .toast-enter {
      animation: slideUp 0.25s ease-out forwards;
    }
  </style>
</head>
<body class="antialiased min-h-screen flex flex-col lg:flex-row overflow-x-hidden">

  <!-- Mobile Sidebar Backdrop -->
  <div id="sidebarBackdrop" class="fixed inset-0 bg-black/30 backdrop-blur-xs z-30 hidden lg:hidden" onclick="toggleMobileSidebar(false)"></div>

  <!-- SIDEBAR KIRI -->
  <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-72 bg-white border-r border-borderWarm flex flex-col transition-transform duration-300 -translate-x-full lg:translate-x-0 shrink-0">
    <!-- Brand Header -->
    <div class="p-6 pb-5 border-b border-borderWarm/70 flex items-center justify-between">
      <div class="flex items-center gap-3.5">
        <div class="w-11 h-11 rounded-2xl bg-rose-soft border border-borderWarm flex items-center justify-center overflow-hidden shrink-0">
          <img
            src="https://placehold.co/100x100/F3EAE9/9E676C?text=A"
            alt="Amanda Logo"
            class="w-full h-full object-cover"
            onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=\'font-serif font-bold text-xl text-rose\'>A</span>';"
          />
        </div>
        <div>
          <h1 id="sidebarBrandName" class="font-serif font-bold text-xl leading-none text-ink tracking-tight">Amanda</h1>
          <p id="sidebarBrandTagline" class="text-[10px] font-semibold tracking-[0.2em] text-ink-muted uppercase mt-1.5">Makeup & Attire</p>
        </div>
      </div>
      <button onclick="toggleMobileSidebar(false)" class="lg:hidden p-1.5 rounded-xl text-ink-muted hover:bg-rose-soft hover:text-rose">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1.5">
      <!-- Dashboard -->
      <button data-nav="dashboard" onclick="navigate('dashboard')" class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all">
        <i data-lucide="layout-grid" class="w-[18px] h-[18px]"></i>
        <span>Dashboard</span>
      </button>

      <!-- Keuangan (Expandable) -->
      <div>
        <button onclick="toggleKeuanganSubmenu()" class="w-full flex items-center justify-between px-4 py-3 rounded-2xl text-sm font-medium text-ink-muted hover:bg-cream hover:text-ink transition-all">
          <div class="flex items-center gap-3">
            <i data-lucide="wallet" class="w-[18px] h-[18px]"></i>
            <span>Keuangan</span>
          </div>
          <i id="keuanganChevron" data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200 rotate-180"></i>
        </button>
        <div id="keuanganSubmenu" class="submenu-content open pl-11 pr-2 space-y-1 mt-1">
          <button data-nav="keuangan-semua" onclick="navigate('keuangan-semua')" class="nav-item w-full text-left px-3 py-2 rounded-xl text-[13px] font-medium transition-all">Semua</button>
          <button data-nav="keuangan-in-makeup" onclick="navigate('keuangan-in-makeup')" class="nav-item w-full text-left px-3 py-2 rounded-xl text-[13px] font-medium transition-all">Pemasukan Makeup</button>
          <button data-nav="keuangan-out-makeup" onclick="navigate('keuangan-out-makeup')" class="nav-item w-full text-left px-3 py-2 rounded-xl text-[13px] font-medium transition-all">Pengeluaran Makeup</button>
          <button data-nav="keuangan-in-attire" onclick="navigate('keuangan-in-attire')" class="nav-item w-full text-left px-3 py-2 rounded-xl text-[13px] font-medium transition-all">Pemasukan Attire</button>
          <button data-nav="keuangan-out-attire" onclick="navigate('keuangan-out-attire')" class="nav-item w-full text-left px-3 py-2 rounded-xl text-[13px] font-medium transition-all">Pengeluaran Attire</button>
        </div>
      </div>

      <!-- Laporan -->
      <button data-nav="laporan" onclick="navigate('laporan')" class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all">
        <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
        <span>Laporan</span>
      </button>

      <!-- Pengaturan -->
      <button data-nav="pengaturan" onclick="navigate('pengaturan')" class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all">
        <i data-lucide="settings" class="w-[18px] h-[18px]"></i>
        <span>Pengaturan</span>
      </button>
    </nav>

    <!-- Bottom Info Card -->
    <div class="p-4 pt-2 space-y-3">
      <div class="bg-rose-light border border-borderWarm rounded-2xl p-4">
        <div class="w-8 h-8 rounded-xl bg-white border border-borderWarm flex items-center justify-center text-rose mb-2.5 shadow-xs">
          <i data-lucide="sparkles" class="w-4 h-4"></i>
        </div>
        <h3 class="text-xs font-bold text-ink">Amanda Pro</h3>
        <p class="text-[11px] text-ink-muted leading-relaxed mt-1">
          Semua data tersimpan otomatis secara lokal di browser Anda.
        </p>
      </div>
    </div>
  </aside>

  <!-- KONTEN UTAMA -->
  <div class="flex-1 flex flex-col min-w-0">

    <!-- Top Bar -->
    <header class="sticky top-0 z-20 bg-white/85 backdrop-blur-md border-b border-borderWarm px-4 sm:px-8 h-20 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <button onclick="toggleMobileSidebar(true)" class="lg:hidden p-2 rounded-xl border border-borderWarm text-ink hover:bg-rose-soft">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
        <div>
          <p class="text-[10px] font-semibold tracking-[0.18em] text-rose uppercase">Amanda Workspace</p>
          <h2 id="topBarTitle" class="text-lg sm:text-xl font-bold text-ink leading-tight">Dashboard</h2>
        </div>
      </div>

      <!-- Profile Right -->
      <div class="flex items-center gap-3 sm:gap-4">
        <a href="logout.php" class="text-xs sm:text-sm font-semibold text-rose hover:underline">Keluar</a>
        <div class="hidden sm:flex items-center gap-3 pl-4 border-l border-borderWarm">
          <div class="w-10 h-10 rounded-full bg-rose-soft border border-borderWarm flex items-center justify-center text-rose font-serif font-bold text-base overflow-hidden">
            <img
              src="https://placehold.co/100x100/F3EAE9/9E676C?text=AP"
              alt="Amanda Putri"
              class="w-full h-full object-cover"
              onerror="this.style.display='none'; this.parentElement.innerHTML='AP';"
            />
          </div>
          <div class="text-left leading-tight">
            <p id="topBarOwnerName" class="text-sm font-semibold text-ink">Amanda Putri</p>
            <p class="text-[11px] text-ink-muted">Administrator</p>
          </div>
        </div>
      </div>
    </header>

    <!-- Main View Container -->
    <main class="flex-1 p-4 sm:p-8 max-w-[1400px] w-full mx-auto space-y-6">

      <!-- ===================================== -->
      <!-- VIEW: DASHBOARD                       -->
      <!-- ===================================== -->
      <section id="view-dashboard" class="space-y-6">
        <!-- Greeting Row -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
          <div>
            <p id="todayDateLabel" class="text-[11px] font-semibold tracking-[0.16em] text-rose uppercase mb-1.5"></p>
            <h1 id="greetingTitle" class="font-serif text-3xl sm:text-4xl font-semibold text-ink tracking-tight">Selamat datang, Amanda</h1>
            <p class="text-sm text-ink-muted mt-1.5">Berikut ringkasan performa bisnis Anda.</p>
          </div>
          <button onclick="openModal()" class="inline-flex items-center justify-center gap-2 bg-rose hover:bg-rose-hover text-white text-sm font-semibold px-5 py-3 rounded-2xl shadow-btn transition-all active:scale-[0.98] shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Transaksi</span>
          </button>
        </div>

        <!-- 5 KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
          <!-- Booking Makeup -->
          <div class="bg-white border border-borderWarm rounded-[16px] p-5 shadow-card flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
              <div class="w-10 h-10 rounded-xl bg-rose-soft text-rose flex items-center justify-center">
                <i data-lucide="camera" class="w-5 h-5"></i>
              </div>
              <span id="kpiMakeupPct" class="text-xs font-semibold text-sage bg-sage-soft px-2 py-1 rounded-full">↗ 0%</span>
            </div>
            <div>
              <p class="text-xs font-medium text-ink-muted">Booking Makeup</p>
              <p id="kpiBookingMakeup" class="text-2xl font-bold text-ink mt-1">0</p>
            </div>
          </div>

          <!-- Booking Attire -->
          <div class="bg-white border border-borderWarm rounded-[16px] p-5 shadow-card flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
              <div class="w-10 h-10 rounded-xl bg-sand-soft text-sand flex items-center justify-center">
                <i data-lucide="shirt" class="w-5 h-5"></i>
              </div>
              <span id="kpiAttirePct" class="text-xs font-semibold text-sage bg-sage-soft px-2 py-1 rounded-full">↗ 0%</span>
            </div>
            <div>
              <p class="text-xs font-medium text-ink-muted">Booking Attire</p>
              <p id="kpiBookingAttire" class="text-2xl font-bold text-ink mt-1">0</p>
            </div>
          </div>

          <!-- Total Pemasukan -->
          <div class="bg-white border border-borderWarm rounded-[16px] p-5 shadow-card flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
              <div class="w-10 h-10 rounded-xl bg-sage-soft text-sage flex items-center justify-center">
                <i data-lucide="arrow-down-right" class="w-5 h-5"></i>
              </div>
              <span id="kpiInCount" class="text-xs font-semibold text-sage">↗ 0 trx</span>
            </div>
            <div>
              <p class="text-xs font-medium text-ink-muted">Total Pemasukan</p>
              <p id="kpiTotalIn" class="text-2xl font-bold text-ink mt-1">Rp0</p>
              <p id="kpiSisaPiutang" class="text-[11px] font-medium text-amber-600 mt-1">Sisa DP: Rp0</p>
            </div>
          </div>

          <!-- Total Pengeluaran -->
          <div class="bg-white border border-borderWarm rounded-[16px] p-5 shadow-card flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
              <div class="w-10 h-10 rounded-xl bg-sand-soft text-sand flex items-center justify-center">
                <i data-lucide="arrow-up-right" class="w-5 h-5"></i>
              </div>
              <span id="kpiOutCount" class="text-xs font-semibold text-rose">↘ 0 trx</span>
            </div>
            <div>
              <p class="text-xs font-medium text-ink-muted">Total Pengeluaran</p>
              <p id="kpiTotalOut" class="text-2xl font-bold text-ink mt-1">Rp0</p>
            </div>
          </div>

          <!-- Keuntungan Bersih -->
          <div class="bg-white border border-borderWarm rounded-[16px] p-5 shadow-card flex flex-col justify-between sm:col-span-2 xl:col-span-1">
            <div class="flex items-center justify-between mb-4">
              <div class="w-10 h-10 rounded-xl bg-rose-light text-ink flex items-center justify-center border border-borderWarm">
                <i data-lucide="trending-up" class="w-5 h-5"></i>
              </div>
              <span id="kpiMarginPct" class="text-xs font-semibold text-sage bg-sage-soft px-2 py-1 rounded-full">↗ 0%</span>
            </div>
            <div>
              <p class="text-xs font-medium text-ink-muted">Keuntungan Bersih</p>
              <p id="kpiNetProfit" class="text-2xl font-bold text-ink mt-1">Rp0</p>
            </div>
          </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <!-- Left Chart: Arus Keuangan (Line/Area) -->
          <div class="lg:col-span-2 bg-white border border-borderWarm rounded-[16px] p-6 shadow-card flex flex-col">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
              <div>
                <h3 class="text-base font-bold text-ink">Arus Keuangan</h3>
                <p id="chartCashflowSubtitle" class="text-xs text-ink-muted mt-0.5">Pemasukan dan pengeluaran tahun 2026</p>
                <div class="flex items-center gap-4 mt-3 text-xs font-medium text-ink-muted">
                  <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose"></span> Pemasukan</span>
                  <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sand"></span> Pengeluaran</span>
                </div>
              </div>
              <select id="dashboardYearFilter" onchange="renderDashboard()" class="text-xs font-semibold bg-cream border border-borderWarm text-ink rounded-xl px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-rose/30">
              </select>
            </div>
            <div class="relative w-full h-[260px]">
              <canvas id="cashflowChart"></canvas>
            </div>
          </div>

          <!-- Right Chart: Sumber Pendapatan (Donut) -->
          <div class="bg-white border border-borderWarm rounded-[16px] p-6 shadow-card flex flex-col">
            <div class="mb-4">
              <h3 class="text-base font-bold text-ink">Sumber Pendapatan</h3>
              <p id="chartSourceSubtitle" class="text-xs text-ink-muted mt-0.5">Kontribusi per layanan tahun 2026</p>
            </div>
            <div class="relative w-full h-[210px] flex items-center justify-center my-auto">
              <canvas id="sourceChart"></canvas>
              <!-- Center Label inside Donut -->
              <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                <span class="text-[11px] font-medium text-ink-muted">Total</span>
                <span id="donutTotalLabel" class="text-lg font-bold text-ink">Rp0</span>
              </div>
            </div>
            <div class="flex items-center justify-center gap-6 mt-4 pt-3 border-t border-borderWarm/60 text-xs font-medium">
              <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-rose"></span>
                <span class="text-ink-muted">Makeup</span>
                <span id="donutMakeupVal" class="font-bold text-ink">Rp0</span>
              </div>
              <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-sand"></span>
                <span class="text-ink-muted">Attire</span>
                <span id="donutAttireVal" class="font-bold text-ink">Rp0</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent 5 Transactions -->
        <div class="bg-white border border-borderWarm rounded-[16px] shadow-card overflow-hidden">
          <div class="p-5 sm:p-6 border-b border-borderWarm/70 flex flex-wrap items-center justify-between gap-3">
            <div>
              <h3 class="text-base font-bold text-ink">Transaksi Terbaru</h3>
              <p class="text-xs text-ink-muted mt-0.5">5 aktivitas pemasukan & pengeluaran terakhir</p>
            </div>
            <div class="flex items-center gap-2">
              <button onclick="exportPDF(transactions, 'Laporan Keuangan Terbaru')" class="inline-flex items-center gap-2 text-xs font-semibold text-rose bg-rose-soft hover:bg-rose hover:text-white px-4 py-2.5 rounded-xl transition-all">
                <i data-lucide="file-down" class="w-4 h-4"></i>
                <span>Export PDF</span>
              </button>
              <button onclick="navigate('keuangan-semua')" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink-muted hover:text-ink border border-borderWarm px-4 py-2.5 rounded-xl transition-all">
                <span>Lihat Semua</span>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
              </button>
            </div>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-cream/60 text-[11px] font-semibold uppercase tracking-wider text-ink-muted border-b border-borderWarm">
                  <th class="py-3.5 px-6">Tanggal</th>
                  <th class="py-3.5 px-4">Kategori</th>
                  <th class="py-3.5 px-4">Keterangan / Klien</th>
                  <th class="py-3.5 px-4">Alamat</th>
                  <th class="py-3.5 px-4">Jenis</th>
                  <th class="py-3.5 px-4">Status</th>
                  <th class="py-3.5 px-4 text-right">Total / DP / Sisa</th>
                  <th class="py-3.5 px-6 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="recentTableBody" class="divide-y divide-borderWarm/60 text-sm"></tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ===================================== -->
      <!-- VIEW: KEUANGAN (SEMUA & SUBMENU)      -->
      <!-- ===================================== -->
      <section id="view-keuangan" class="hidden space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div>
            <h2 id="keuanganPageHeading" class="font-serif text-2xl sm:text-3xl font-semibold text-ink">Semua Transaksi</h2>
            <p class="text-sm text-ink-muted mt-1">Kelola catatan pemasukan dan pengeluaran bisnis Anda.</p>
          </div>
          <div class="flex flex-wrap items-center gap-2.5">
            <button onclick="exportKeuanganPDF()" class="inline-flex items-center gap-2 bg-white border border-borderWarm hover:bg-rose-soft hover:text-rose text-ink text-sm font-semibold px-4 py-2.5 rounded-2xl transition-all">
              <i data-lucide="file-down" class="w-4 h-4"></i>
              <span>Export PDF</span>
            </button>
            <button onclick="openModal()" class="inline-flex items-center gap-2 bg-rose hover:bg-rose-hover text-white text-sm font-semibold px-5 py-2.5 rounded-2xl shadow-btn transition-all">
              <i data-lucide="plus" class="w-4 h-4"></i>
              <span>Tambah Transaksi</span>
            </button>
          </div>
        </div>

        <!-- Filters Bar -->
        <div class="bg-white border border-borderWarm rounded-[16px] p-4 shadow-card flex flex-col md:flex-row gap-3">
          <div class="relative flex-1">
            <i data-lucide="search" class="w-4 h-4 text-ink-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            <input
              id="keuanganSearch"
              type="text"
              oninput="renderKeuangan()"
              placeholder="Cari nama klien, alamat, atau keterangan..."
              class="w-full pl-10 pr-4 py-2.5 text-sm bg-cream border border-borderWarm rounded-xl focus:outline-none focus:ring-2 focus:ring-rose/30"
            />
          </div>
          <div class="flex flex-wrap gap-3">
            <select id="keuanganStatusFilter" onchange="renderKeuangan()" class="text-sm bg-cream border border-borderWarm rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30">
              <option value="all">Semua Status</option>
              <option value="Lunas">Lunas</option>
              <option value="DP">DP</option>
            </select>
            <select id="keuanganMonthFilter" onchange="renderKeuangan()" class="text-sm bg-cream border border-borderWarm rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30">
              <option value="all">Semua Bulan</option>
              <option value="0">Januari</option>
              <option value="1">Februari</option>
              <option value="2">Maret</option>
              <option value="3">April</option>
              <option value="4">Mei</option>
              <option value="5">Juni</option>
              <option value="6">Juli</option>
              <option value="7">Agustus</option>
              <option value="8">September</option>
              <option value="9">Oktober</option>
              <option value="10">November</option>
              <option value="11">Desember</option>
            </select>
            <select id="keuanganYearFilter" onchange="renderKeuangan()" class="text-sm bg-cream border border-borderWarm rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30"></select>
          </div>
        </div>

        <!-- Full Table -->
        <div class="bg-white border border-borderWarm rounded-[16px] shadow-card overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-cream/60 text-[11px] font-semibold uppercase tracking-wider text-ink-muted border-b border-borderWarm">
                  <th class="py-3.5 px-6">Tanggal</th>
                  <th class="py-3.5 px-4">Kategori</th>
                  <th class="py-3.5 px-4">Keterangan / Klien</th>
                  <th class="py-3.5 px-4">Alamat</th>
                  <th class="py-3.5 px-4">Jenis</th>
                  <th class="py-3.5 px-4">Status</th>
                  <th class="py-3.5 px-4 text-right">Total / DP / Sisa</th>
                  <th class="py-3.5 px-6 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="keuanganTableBody" class="divide-y divide-borderWarm/60 text-sm"></tbody>
            </table>
          </div>
          <div id="keuanganEmptyState" class="hidden py-14 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-rose-soft text-rose flex items-center justify-center mb-3">
              <i data-lucide="inbox" class="w-7 h-7"></i>
            </div>
            <p class="text-sm font-semibold text-ink">Belum ada transaksi</p>
            <p class="text-xs text-ink-muted mt-1">Klik "+ Tambah Transaksi" untuk mencatat pemasukan atau pengeluaran baru.</p>
          </div>
        </div>
      </section>

      <!-- ===================================== -->
      <!-- VIEW: LAPORAN & EXPORT PDF            -->
      <!-- ===================================== -->
      <section id="view-laporan" class="hidden space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div>
            <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-ink">Laporan Keuangan</h2>
            <p class="text-sm text-ink-muted mt-1">Filter periode laporan dan unduh dokumen PDF siap cetak.</p>
          </div>
          <button onclick="exportLaporanPDF()" class="inline-flex items-center justify-center gap-2 bg-rose hover:bg-rose-hover text-white text-sm font-semibold px-6 py-3 rounded-2xl shadow-btn transition-all">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Export PDF Siap Cetak</span>
          </button>
        </div>

        <!-- Filter Panel -->
        <div class="bg-white border border-borderWarm rounded-[16px] p-5 shadow-card grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
          <div>
            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Dari Tanggal</label>
            <input id="reportStartDate" type="date" onchange="renderLaporan()" class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Sampai Tanggal</label>
            <input id="reportEndDate" type="date" onchange="renderLaporan()" class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Kategori</label>
            <select id="reportCategoryFilter" onchange="renderLaporan()" class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30">
              <option value="all">Semua Kategori</option>
              <option value="Makeup">Makeup</option>
              <option value="Attire">Attire</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Jenis Transaksi</label>
            <select id="reportTypeFilter" onchange="renderLaporan()" class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30">
              <option value="all">Semua Jenis</option>
              <option value="Pemasukan">Pemasukan</option>
              <option value="Pengeluaran">Pengeluaran</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Status Pembayaran</label>
            <select id="reportStatusFilter" onchange="renderLaporan()" class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30">
              <option value="all">Semua Status</option>
              <option value="Lunas">Lunas</option>
              <option value="DP">DP</option>
            </select>
          </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="bg-white border border-borderWarm rounded-[16px] p-5 shadow-card">
            <p class="text-xs font-medium text-ink-muted">Total Pemasukan (Filter)</p>
            <p id="reportTotalIn" class="text-2xl font-bold text-sage mt-1.5">Rp0</p>
          </div>
          <div class="bg-white border border-borderWarm rounded-[16px] p-5 shadow-card">
            <p class="text-xs font-medium text-ink-muted">Total Pengeluaran (Filter)</p>
            <p id="reportTotalOut" class="text-2xl font-bold text-rose mt-1.5">Rp0</p>
          </div>
          <div class="bg-white border border-borderWarm rounded-[16px] p-5 shadow-card">
            <p class="text-xs font-medium text-ink-muted">Keuntungan Bersih (Filter)</p>
            <p id="reportNetProfit" class="text-2xl font-bold text-ink mt-1.5">Rp0</p>
          </div>
          <div class="bg-white border border-borderWarm rounded-[16px] p-5 shadow-card">
            <p class="text-xs font-medium text-ink-muted">Sisa Piutang (DP)</p>
            <p id="reportTotalSisa" class="text-2xl font-bold text-amber-600 mt-1.5">Rp0</p>
          </div>
        </div>

        <!-- Report Preview Table -->
        <div class="bg-white border border-borderWarm rounded-[16px] shadow-card overflow-hidden">
          <div class="p-5 border-b border-borderWarm/70 flex items-center justify-between">
            <h3 class="text-sm font-bold text-ink">Pratinjau Rincian Laporan</h3>
            <span id="reportRowCount" class="text-xs font-medium text-ink-muted">0 transaksi</span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-cream/60 text-[11px] font-semibold uppercase tracking-wider text-ink-muted border-b border-borderWarm">
                  <th class="py-3.5 px-6">No</th>
                  <th class="py-3.5 px-4">Tanggal</th>
                  <th class="py-3.5 px-4">Kategori</th>
                  <th class="py-3.5 px-4">Keterangan / Klien</th>
                  <th class="py-3.5 px-4">Alamat</th>
                  <th class="py-3.5 px-4">Jenis</th>
                  <th class="py-3.5 px-4">Status</th>
                  <th class="py-3.5 px-6 text-right">Total / DP / Sisa</th>
                </tr>
              </thead>
              <tbody id="reportTableBody" class="divide-y divide-borderWarm/60 text-sm"></tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ===================================== -->
      <!-- VIEW: PENGATURAN                      -->
      <!-- ===================================== -->
      <section id="view-pengaturan" class="hidden space-y-6 max-w-2xl">
        <div>
          <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-ink">Pengaturan</h2>
          <p class="text-sm text-ink-muted mt-1">Sesuaikan identitas bisnis dan kelola data lokal aplikasi.</p>
        </div>

        <!-- Brand Settings -->
        <div class="bg-white border border-borderWarm rounded-[16px] p-6 shadow-card space-y-4">
          <h3 class="text-base font-bold text-ink border-b border-borderWarm pb-3">Identitas Bisnis</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-ink-muted mb-1.5">Nama Brand (Pendek)</label>
              <input id="settingBrandName" type="text" class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-ink-muted mb-1.5">Tagline Bisnis</label>
              <input id="settingBrandTagline" type="text" class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30" />
            </div>
          </div>
          <div>
            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Nama Pemilik / Administrator</label>
            <input id="settingOwnerName" type="text" class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30" />
          </div>
          <div class="pt-2">
            <button onclick="saveSettings()" class="bg-rose hover:bg-rose-hover text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-btn transition-all">
              Simpan Perubahan
            </button>
          </div>
        </div>

        <!-- Data Management -->
        <div class="bg-white border border-borderWarm rounded-[16px] p-6 shadow-card space-y-4">
          <h3 class="text-base font-bold text-ink border-b border-borderWarm pb-3">Manajemen Data</h3>
          <div class="flex flex-col sm:flex-row gap-3">
            <button onclick="loadSampleData()" class="inline-flex items-center justify-center gap-2 bg-sage-soft text-sage hover:bg-sage hover:text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-all">
              <i data-lucide="database" class="w-4 h-4"></i>
              <span>Muat Data Contoh</span>
            </button>
            <button onclick="openConfirmReset()" class="inline-flex items-center justify-center gap-2 bg-rose-soft text-rose hover:bg-rose hover:text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-all">
              <i data-lucide="trash-2" class="w-4 h-4"></i>
              <span>Hapus Semua Data</span>
            </button>
          </div>
        </div>
      </section>

    </main>
  </div>

  <!-- ===================================== -->
  <!-- MODAL TAMBAH / EDIT TRANSAKSI         -->
  <!-- ===================================== -->
  <div id="txModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/40 backdrop-blur-xs">
    <div class="bg-white border border-borderWarm rounded-[20px] shadow-2xl w-full max-w-md overflow-hidden max-h-[92vh] flex flex-col">
      <div class="px-6 py-5 border-b border-borderWarm flex items-center justify-between bg-cream/50 shrink-0">
        <h3 id="modalTitle" class="font-serif text-xl font-semibold text-ink">Tambah Transaksi</h3>
        <button onclick="closeModal()" class="p-1.5 rounded-xl text-ink-muted hover:bg-rose-soft hover:text-rose">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <form id="txForm" onsubmit="saveTransaction(event)" class="p-6 space-y-4 overflow-y-auto">
        <input type="hidden" id="txId" />
        <div>
          <label class="block text-xs font-semibold text-ink-muted mb-1.5">Tanggal</label>
          <input id="txDate" type="date" required class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30" />
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Jenis</label>
            <select id="txType" required onchange="handleTypeChange()" class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30">
              <option value="Pemasukan">Pemasukan</option>
              <option value="Pengeluaran">Pengeluaran</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Kategori</label>
            <select id="txCategory" required class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30">
              <option value="Makeup">Makeup</option>
              <option value="Attire">Attire</option>
            </select>
          </div>
        </div>
        <div>
          <label class="block text-xs font-semibold text-ink-muted mb-1.5">Nama Klien / Keterangan</label>
          <input id="txDesc" type="text" required placeholder="Contoh: Booking Wedding Sari" class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-ink-muted mb-1.5">Alamat</label>
          <textarea id="txAlamat" rows="2" placeholder="Contoh: Jl. Raya Jatibarang Lor, Brebes" class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30 resize-none"></textarea>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Total Harga / Nominal (Rp)</label>
            <input id="txAmount" type="number" min="1" step="1" required placeholder="2000000" oninput="updatePaymentCalculation()" class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Status Pembayaran</label>
            <select id="txStatus" required onchange="toggleDPFields()" class="w-full text-sm bg-cream border border-borderWarm rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-rose/30">
              <option value="Lunas">Lunas</option>
              <option value="DP">DP</option>
            </select>
          </div>
        </div>

        <!-- Dynamic DP Section -->
        <div id="dpFieldsContainer" class="hidden bg-amber-50 border border-amber-200/80 rounded-xl p-3.5 space-y-3">
          <div>
            <label class="block text-xs font-semibold text-amber-800 mb-1.5">Nominal DP (Rp)</label>
            <input id="txDP" type="number" min="0" step="1" placeholder="500000" oninput="updatePaymentCalculation()" class="w-full text-sm bg-white border border-amber-200 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-300" />
          </div>
          <div class="flex items-center justify-between text-xs pt-1 border-t border-amber-200/70">
            <span class="font-medium text-amber-800">Sisa Pembayaran:</span>
            <span id="txSisaPreview" class="font-bold text-amber-900">Rp0</span>
          </div>
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-3">
          <button type="button" onclick="closeModal()" class="px-5 py-2.5 text-sm font-semibold text-ink-muted hover:bg-cream rounded-xl transition-all">
            Batal
          </button>
          <button type="submit" class="px-6 py-2.5 text-sm font-semibold bg-rose hover:bg-rose-hover text-white rounded-xl shadow-btn transition-all">
            Simpan Transaksi
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL KONFIRMASI HAPUS -->
  <div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/40 backdrop-blur-xs">
    <div class="bg-white border border-borderWarm rounded-[20px] shadow-2xl w-full max-w-sm p-6 text-center space-y-4">
      <div class="w-12 h-12 mx-auto rounded-2xl bg-rose-soft text-rose flex items-center justify-center">
        <i data-lucide="alert-triangle" class="w-6 h-6"></i>
      </div>
      <div>
        <h3 id="confirmTitle" class="text-lg font-bold text-ink">Konfirmasi Hapus</h3>
        <p id="confirmMessage" class="text-sm text-ink-muted mt-1">Apakah Anda yakin ingin menghapus data ini?</p>
      </div>
      <div class="flex items-center justify-center gap-3 pt-2">
        <button onclick="closeConfirmModal()" class="px-5 py-2.5 text-sm font-semibold text-ink-muted hover:bg-cream rounded-xl">Batal</button>
        <button id="confirmActionBtn" class="px-5 py-2.5 text-sm font-semibold bg-rose hover:bg-rose-hover text-white rounded-xl shadow-btn">Ya, Hapus</button>
      </div>
    </div>
  </div>

  <!-- TOAST NOTIFICATION CONTAINER -->
  <div id="toastContainer" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2"></div>

  <!-- ===================================== -->
  <!-- JAVASCRIPT LOGIC                      -->
  <!-- ===================================== -->
  <script>

    const STORAGE_KEY_TX = 'amanda_keuangan_transactions_v1';
    const STORAGE_KEY_SETTINGS = 'amanda_keuangan_settings_v1';

    let currentView = 'dashboard';
    let cashflowChartInstance = null;
    let sourceChartInstance = null;

    const DEFAULT_SETTINGS = {
      brandName: 'Amanda',
      brandTagline: 'Makeup & Attire',
      ownerName: 'Amanda Putri'
    };

    const SAMPLE_TRANSACTIONS = [
      { id: 'tx-1', date: '2026-12-22', type: 'Pemasukan', category: 'Makeup', desc: 'Booking Makeup Akad & Resepsi (Sari)', alamat: 'Jatibarang Lor, Brebes', amount: 2000000, statusPembayaran: 'Lunas', nominalDP: 2000000, sisaPembayaran: 0 },
      { id: 'tx-2', date: '2026-12-20', type: 'Pengeluaran', category: 'Makeup', desc: 'Restok Foundation & Setting Spray', alamat: 'Slawi, Tegal', amount: 200000, statusPembayaran: 'Lunas', nominalDP: 200000, sisaPembayaran: 0 },
      { id: 'tx-3', date: '2026-12-18', type: 'Pemasukan', category: 'Attire', desc: 'Sewa Kebaya & Beskap Akad (Rina)', alamat: 'Kota Brebes', amount: 1500000, statusPembayaran: 'DP', nominalDP: 500000, sisaPembayaran: 1000000 }
    ];

    let settings = { ...DEFAULT_SETTINGS };
    let transactions = [];

    // ---- NORMALIZE FOR BACKWARD COMPATIBILITY ----
    function normalizeTx(tx) {
      const amount = Number(tx.amount) || 0;
      const status = tx.statusPembayaran === 'DP' ? 'DP' : 'Lunas';
      let dp = Number(tx.nominalDP);
      if (isNaN(dp) || status === 'Lunas') {
        dp = amount;
      }
      dp = Math.max(0, Math.min(dp, amount));
      const sisa = status === 'Lunas' ? 0 : Math.max(0, amount - dp);
      return {
        ...tx,
        amount,
        statusPembayaran: status,
        nominalDP: dp,
        sisaPembayaran: sisa
      };
    }

    // ---- PHP + MYSQL API DATA LAYER ----
    async function apiRequest(action, payload = null, method = 'GET') {
      const url = `api.php?action=${encodeURIComponent(action)}`;
      const options = { method, headers: { 'Accept': 'application/json' } };
      if (payload !== null) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(payload);
      }
      const response = await fetch(url, options);
      const result = await response.json().catch(() => ({}));
      if (!response.ok || result.success === false) {
        throw new Error(result.message || `Permintaan gagal (${response.status})`);
      }
      return result;
    }

    async function loadInitialData() {
      const result = await apiRequest('bootstrap');
      transactions = (result.transactions || []).map(normalizeTx);
      settings = { ...DEFAULT_SETTINGS, ...(result.settings || {}) };
      populateYearFilters();
      applyBrandSettings();
      refreshCurrentView();
    }

    function normalizeTx(tx) {
      const amount = Number(tx.amount) || 0;
      const status = tx.statusPembayaran === 'DP' ? 'DP' : 'Lunas';
      let dp = Number(tx.nominalDP);
      if (!Number.isFinite(dp) || status === 'Lunas') dp = amount;
      dp = Math.max(0, Math.min(dp, amount));
      const sisa = status === 'Lunas' ? 0 : Math.max(0, amount - dp);
      return { ...tx, amount, statusPembayaran: status, nominalDP: dp, sisaPembayaran: sisa };
    }

    async function persistTransactions() {
      // Data disimpan per aksi melalui endpoint PHP, bukan localStorage.
      return true;
    }

    // ---- FORMATTING HELPERS ----
    function formatRupiah(num) {
      const n = Number(num) || 0;
      return 'Rp' + Math.round(n).toLocaleString('id-ID');
    }

    function formatRupiahCompact(num) {
      const abs = Math.abs(Number(num) || 0);
      const sign = num < 0 ? '-' : '';
      if (abs >= 1000000) {
        const val = (abs / 1000000).toFixed(abs % 1000000 === 0 ? 0 : 1).replace('.', ',');
        return `${sign}Rp${val} jt`;
      }
      if (abs >= 1000) {
        const val = Math.round(abs / 1000);
        return `${sign}Rp${val} rb`;
      }
      return `${sign}Rp${abs}`;
    }

    function formatDateIndo(dateStr) {
      if (!dateStr) return '-';
      const d = new Date(dateStr + 'T00:00:00');
      return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
    }

    function getTodayHeaderString() {
      const now = new Date();
      return now.toLocaleDateString('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      }).toUpperCase();
    }

    // ---- UI HELPERS ----
    function showToast(message, type = 'success') {
      const container = document.getElementById('toastContainer');
      const el = document.createElement('div');
      const bg = type === 'error' ? 'bg-rose text-white' : 'bg-ink text-white';
      el.className = `toast-enter ${bg} px-4 py-3 rounded-2xl shadow-lg text-sm font-medium flex items-center gap-2.5`;
      el.innerHTML = `<i data-lucide="${type === 'error' ? 'alert-circle' : 'check-circle-2'}" class="w-4 h-4 shrink-0"></i><span>${message}</span>`;
      container.appendChild(el);
      lucide.createIcons();
      setTimeout(() => el.remove(), 3000);
    }

    function toggleMobileSidebar(show) {
      const sidebar = document.getElementById('sidebar');
      const backdrop = document.getElementById('sidebarBackdrop');
      if (show) {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
      } else {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
      }
    }

    function toggleKeuanganSubmenu() {
      const sub = document.getElementById('keuanganSubmenu');
      const chev = document.getElementById('keuanganChevron');
      sub.classList.toggle('open');
      chev.classList.toggle('rotate-180');
    }

    function applyBrandSettings() {
      document.getElementById('sidebarBrandName').textContent = settings.brandName;
      document.getElementById('sidebarBrandTagline').textContent = settings.brandTagline;
      document.getElementById('topBarOwnerName').textContent = settings.ownerName;
      const firstName = settings.ownerName.split(' ')[0] || settings.brandName;
      document.getElementById('greetingTitle').textContent = `Selamat datang, ${firstName}`;
      document.getElementById('settingBrandName').value = settings.brandName;
      document.getElementById('settingBrandTagline').value = settings.brandTagline;
      document.getElementById('settingOwnerName').value = settings.ownerName;
    }

    function populateYearFilters() {
      const years = new Set([new Date().getFullYear(), 2026]);
      transactions.forEach(t => {
        if (t.date) years.add(parseInt(t.date.slice(0, 4), 10));
      });
      const sorted = Array.from(years).sort((a, b) => b - a);

      const dashSelect = document.getElementById('dashboardYearFilter');
      const prevDash = dashSelect.value;
      dashSelect.innerHTML = sorted.map(y => `<option value="${y}">Tahun ${y}</option>`).join('');
      if (sorted.includes(Number(prevDash))) dashSelect.value = prevDash;

      const keuSelect = document.getElementById('keuanganYearFilter');
      const prevKeu = keuSelect.value;
      keuSelect.innerHTML = `<option value="all">Semua Tahun</option>` + sorted.map(y => `<option value="${y}">${y}</option>`).join('');
      if (prevKeu && (prevKeu === 'all' || sorted.includes(Number(prevKeu)))) keuSelect.value = prevKeu;
    }

    // ---- PAYMENT AMOUNT CELL HELPER ----
    function renderNominalCell(t) {
      const isIncome = t.type === 'Pemasukan';
      const sign = isIncome ? '+' : '-';
      const color = isIncome ? 'text-sage' : 'text-rose';
      let html = `<div class="font-bold whitespace-nowrap ${color}">${sign}${formatRupiah(t.amount)}</div>`;
      if (t.statusPembayaran === 'DP') {
        html += `<div class="text-[11px] text-ink-muted whitespace-nowrap mt-0.5">DP: <span class="font-semibold text-ink">${formatRupiah(t.nominalDP)}</span></div>`;
        html += `<div class="text-[11px] text-amber-600 font-semibold whitespace-nowrap">Sisa: ${formatRupiah(t.sisaPembayaran)}</div>`;
      }
      return html;
    }

    // ---- NAVIGATION ----
    function navigate(view) {
      currentView = view;
      toggleMobileSidebar(false);

      document.querySelectorAll('.nav-item').forEach(btn => {
        if (btn.dataset.nav === view) {
          btn.classList.add('bg-rose-soft', 'text-rose', 'font-semibold');
          btn.classList.remove('text-ink-muted', 'hover:bg-cream');
        } else {
          btn.classList.remove('bg-rose-soft', 'text-rose', 'font-semibold');
          btn.classList.add('text-ink-muted', 'hover:bg-cream');
        }
      });

      document.getElementById('view-dashboard').classList.add('hidden');
      document.getElementById('view-keuangan').classList.add('hidden');
      document.getElementById('view-laporan').classList.add('hidden');
      document.getElementById('view-pengaturan').classList.add('hidden');

      const titleEl = document.getElementById('topBarTitle');
      if (view === 'dashboard') {
        titleEl.textContent = 'Dashboard';
        document.getElementById('view-dashboard').classList.remove('hidden');
        renderDashboard();
      } else if (view.startsWith('keuangan-')) {
        const titles = {
          'keuangan-semua': 'Semua Transaksi',
          'keuangan-in-makeup': 'Pemasukan Makeup',
          'keuangan-out-makeup': 'Pengeluaran Makeup',
          'keuangan-in-attire': 'Pemasukan Attire',
          'keuangan-out-attire': 'Pengeluaran Attire'
        };
        titleEl.textContent = titles[view] || 'Keuangan';
        document.getElementById('keuanganPageHeading').textContent = titles[view] || 'Keuangan';
        document.getElementById('view-keuangan').classList.remove('hidden');
        renderKeuangan();
      } else if (view === 'laporan') {
        titleEl.textContent = 'Laporan';
        document.getElementById('view-laporan').classList.remove('hidden');
        renderLaporan();
      } else if (view === 'pengaturan') {
        titleEl.textContent = 'Pengaturan';
        document.getElementById('view-pengaturan').classList.remove('hidden');
      }

      lucide.createIcons();
    }

    // ---- DASHBOARD RENDER ----
    function renderDashboard() {
      const selectedYear = parseInt(document.getElementById('dashboardYearFilter').value, 10) || new Date().getFullYear();
      document.getElementById('chartCashflowSubtitle').textContent = `Pemasukan dan pengeluaran tahun ${selectedYear}`;
      document.getElementById('chartSourceSubtitle').textContent = `Kontribusi per layanan tahun ${selectedYear}`;

      const yearTx = transactions.filter(t => t.date && t.date.startsWith(String(selectedYear)));

      const bookingMakeup = yearTx.filter(t => t.type === 'Pemasukan' && t.category === 'Makeup');
      const bookingAttire = yearTx.filter(t => t.type === 'Pemasukan' && t.category === 'Attire');
      const totalBookings = bookingMakeup.length + bookingAttire.length;

      const inTx = yearTx.filter(t => t.type === 'Pemasukan');
      const outTx = yearTx.filter(t => t.type === 'Pengeluaran');

      const totalIn = inTx.reduce((s, t) => s + Number(t.amount), 0);
      const totalSisaPiutang = inTx.filter(t => t.statusPembayaran === 'DP').reduce((s, t) => s + Number(t.sisaPembayaran || 0), 0);
      const totalOut = outTx.reduce((s, t) => s + Number(t.amount), 0);
      const netProfit = totalIn - totalOut;
      const marginPct = totalIn > 0 ? Math.round((netProfit / totalIn) * 100) : 0;

      const makeupPct = totalBookings > 0 ? Math.round((bookingMakeup.length / totalBookings) * 100) : 0;
      const attirePct = totalBookings > 0 ? Math.round((bookingAttire.length / totalBookings) * 100) : 0;

      document.getElementById('kpiBookingMakeup').textContent = bookingMakeup.length;
      document.getElementById('kpiMakeupPct').textContent = `↗ ${makeupPct}%`;
      document.getElementById('kpiBookingAttire').textContent = bookingAttire.length;
      document.getElementById('kpiAttirePct').textContent = `↗ ${attirePct}%`;

      document.getElementById('kpiTotalIn').textContent = formatRupiahCompact(totalIn);
      document.getElementById('kpiInCount').textContent = `↗ ${inTx.length} trx`;
      document.getElementById('kpiSisaPiutang').textContent = `Sisa DP: ${formatRupiah(totalSisaPiutang)}`;
      document.getElementById('kpiTotalOut').textContent = formatRupiahCompact(totalOut);
      document.getElementById('kpiOutCount').textContent = `↘ ${outTx.length} trx`;

      document.getElementById('kpiNetProfit').textContent = formatRupiahCompact(netProfit);
      document.getElementById('kpiMarginPct').textContent = `${marginPct >= 0 ? '↗' : '↘'} ${marginPct}%`;

      renderCharts(yearTx, bookingMakeup, bookingAttire, totalIn);

      const sorted = [...transactions].sort((a, b) => b.date.localeCompare(a.date)).slice(0, 5);
      const tbody = document.getElementById('recentTableBody');
      if (sorted.length === 0) {
        tbody.innerHTML = `<tr><td colspan="8" class="py-10 text-center text-ink-muted text-sm">Belum ada transaksi.</td></tr>`;
      } else {
        tbody.innerHTML = sorted.map(t => `
          <tr class="hover:bg-cream/40 transition-colors">
            <td class="py-3.5 px-6 text-ink-muted whitespace-nowrap">${formatDateIndo(t.date)}</td>
            <td class="py-3.5 px-4 whitespace-nowrap">${renderCategoryBadge(t.category)}</td>
            <td class="py-3.5 px-4 font-medium text-ink">${escapeHtml(t.desc)}</td>
            <td class="py-3.5 px-4 text-ink-muted text-xs">${escapeHtml(t.alamat || '-')}</td>
            <td class="py-3.5 px-4 whitespace-nowrap">${renderTypeBadge(t.type)}</td>
            <td class="py-3.5 px-4 whitespace-nowrap">${renderStatusBadge(t.statusPembayaran)}</td>
            <td class="py-3.5 px-4 text-right">${renderNominalCell(t)}</td>
            <td class="py-3.5 px-6 text-center whitespace-nowrap">
              <div class="inline-flex items-center gap-1.5">
                <button onclick="openModal('${t.id}')" title="Edit" class="p-2 rounded-xl text-ink-muted hover:bg-rose-soft hover:text-rose transition-colors">
                  <i data-lucide="pencil" class="w-4 h-4"></i>
                </button>
                <button onclick="openConfirmDelete('${t.id}')" title="Hapus" class="p-2 rounded-xl text-ink-muted hover:bg-rose-soft hover:text-rose transition-colors">
                  <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
              </div>
            </td>
          </tr>
        `).join('');
        lucide.createIcons();
      }
    }

    function renderCharts(yearTx, bookingMakeup, bookingAttire, totalIn) {
      const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      const monthlyIn = new Array(12).fill(0);
      const monthlyOut = new Array(12).fill(0);

      yearTx.forEach(t => {
        const m = new Date(t.date + 'T00:00:00').getMonth();
        if (t.type === 'Pemasukan') monthlyIn[m] += Number(t.amount);
        else monthlyOut[m] += Number(t.amount);
      });

      const ctxFlow = document.getElementById('cashflowChart').getContext('2d');
      if (cashflowChartInstance) cashflowChartInstance.destroy();

      const gradIn = ctxFlow.createLinearGradient(0, 0, 0, 260);
      gradIn.addColorStop(0, 'rgba(158, 103, 108, 0.22)');
      gradIn.addColorStop(1, 'rgba(158, 103, 108, 0.0)');

      cashflowChartInstance = new Chart(ctxFlow, {
        type: 'line',
        data: {
          labels: months,
          datasets: [
            {
              label: 'Pemasukan',
              data: monthlyIn,
              borderColor: '#9E676C',
              backgroundColor: gradIn,
              borderWidth: 2.5,
              tension: 0.4,
              fill: true,
              pointRadius: 3,
              pointHoverRadius: 6,
              pointBackgroundColor: '#FFFFFF',
              pointBorderColor: '#9E676C',
              pointBorderWidth: 2
            },
            {
              label: 'Pengeluaran',
              data: monthlyOut,
              borderColor: '#C79E73',
              backgroundColor: 'transparent',
              borderWidth: 2,
              borderDash: [5, 5],
              tension: 0.4,
              pointRadius: 2.5,
              pointHoverRadius: 5,
              pointBackgroundColor: '#FFFFFF',
              pointBorderColor: '#C79E73',
              pointBorderWidth: 2
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: (ctx) => `${ctx.dataset.label}: ${formatRupiah(ctx.raw)}`
              }
            }
          },
          scales: {
            x: {
              grid: { display: false },
              ticks: { color: '#7E7173', font: { size: 11 } }
            },
            y: {
              beginAtZero: true,
              grid: { color: '#F0E6E2', borderDash: [4, 4] },
              ticks: {
                color: '#7E7173',
                font: { size: 11 },
                callback: (val) => formatRupiahCompact(val)
              }
            }
          }
        }
      });

      const sumMakeup = bookingMakeup.reduce((s, t) => s + Number(t.amount), 0);
      const sumAttire = bookingAttire.reduce((s, t) => s + Number(t.amount), 0);

      document.getElementById('donutTotalLabel').textContent = formatRupiahCompact(totalIn);
      document.getElementById('donutMakeupVal').textContent = formatRupiahCompact(sumMakeup);
      document.getElementById('donutAttireVal').textContent = formatRupiahCompact(sumAttire);

      const ctxSrc = document.getElementById('sourceChart').getContext('2d');
      if (sourceChartInstance) sourceChartInstance.destroy();

      const hasData = sumMakeup > 0 || sumAttire > 0;
      sourceChartInstance = new Chart(ctxSrc, {
        type: 'doughnut',
        data: {
          labels: hasData ? ['Makeup', 'Attire'] : ['Belum ada data'],
          datasets: [{
            data: hasData ? [sumMakeup, sumAttire] : [1],
            backgroundColor: hasData ? ['#9E676C', '#C79E73'] : ['#F0E6E2'],
            borderWidth: 0,
            hoverOffset: 4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '72%',
          plugins: {
            legend: { display: false },
            tooltip: {
              enabled: hasData,
              callbacks: {
                label: (ctx) => `${ctx.label}: ${formatRupiah(ctx.raw)}`
              }
            }
          }
        }
      });
    }

    // ---- KEUANGAN RENDER ----
    function getFilteredKeuanganTransactions() {
      const search = (document.getElementById('keuanganSearch').value || '').toLowerCase();
      const status = document.getElementById('keuanganStatusFilter').value;
      const month = document.getElementById('keuanganMonthFilter').value;
      const year = document.getElementById('keuanganYearFilter').value;

      return transactions.filter(t => {
        if (currentView === 'keuangan-in-makeup' && !(t.type === 'Pemasukan' && t.category === 'Makeup')) return false;
        if (currentView === 'keuangan-out-makeup' && !(t.type === 'Pengeluaran' && t.category === 'Makeup')) return false;
        if (currentView === 'keuangan-in-attire' && !(t.type === 'Pemasukan' && t.category === 'Attire')) return false;
        if (currentView === 'keuangan-out-attire' && !(t.type === 'Pengeluaran' && t.category === 'Attire')) return false;

        if (status !== 'all' && t.statusPembayaran !== status) return false;

        if (search && !t.desc.toLowerCase().includes(search) && !(t.alamat || '').toLowerCase().includes(search)) return false;

        if (t.date) {
          const d = new Date(t.date + 'T00:00:00');
          if (month !== 'all' && d.getMonth() !== Number(month)) return false;
          if (year !== 'all' && d.getFullYear() !== Number(year)) return false;
        }
        return true;
      }).sort((a, b) => b.date.localeCompare(a.date));
    }

    function renderKeuangan() {
      const list = getFilteredKeuanganTransactions();
      const tbody = document.getElementById('keuanganTableBody');
      const empty = document.getElementById('keuanganEmptyState');

      if (list.length === 0) {
        tbody.innerHTML = '';
        empty.classList.remove('hidden');
        return;
      }
      empty.classList.add('hidden');
      tbody.innerHTML = list.map(t => `
        <tr class="hover:bg-cream/40 transition-colors">
          <td class="py-3.5 px-6 text-ink-muted whitespace-nowrap">${formatDateIndo(t.date)}</td>
          <td class="py-3.5 px-4 whitespace-nowrap">${renderCategoryBadge(t.category)}</td>
          <td class="py-3.5 px-4 font-medium text-ink">${escapeHtml(t.desc)}</td>
          <td class="py-3.5 px-4 text-ink-muted text-xs">${escapeHtml(t.alamat || '-')}</td>
          <td class="py-3.5 px-4 whitespace-nowrap">${renderTypeBadge(t.type)}</td>
          <td class="py-3.5 px-4 whitespace-nowrap">${renderStatusBadge(t.statusPembayaran)}</td>
          <td class="py-3.5 px-4 text-right">${renderNominalCell(t)}</td>
          <td class="py-3.5 px-6 text-center whitespace-nowrap">
            <div class="inline-flex items-center gap-1.5">
              <button onclick="openModal('${t.id}')" title="Edit" class="p-2 rounded-xl text-ink-muted hover:bg-rose-soft hover:text-rose transition-colors">
                <i data-lucide="pencil" class="w-4 h-4"></i>
              </button>
              <button onclick="openConfirmDelete('${t.id}')" title="Hapus" class="p-2 rounded-xl text-ink-muted hover:bg-rose-soft hover:text-rose transition-colors">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
              </button>
            </div>
          </td>
        </tr>
      `).join('');
      lucide.createIcons();
    }

    // ---- LAPORAN RENDER ----
    function getFilteredReportTransactions() {
      const start = document.getElementById('reportStartDate').value;
      const end = document.getElementById('reportEndDate').value;
      const cat = document.getElementById('reportCategoryFilter').value;
      const type = document.getElementById('reportTypeFilter').value;
      const status = document.getElementById('reportStatusFilter').value;

      return transactions.filter(t => {
        if (start && t.date < start) return false;
        if (end && t.date > end) return false;
        if (cat !== 'all' && t.category !== cat) return false;
        if (type !== 'all' && t.type !== type) return false;
        if (status !== 'all' && t.statusPembayaran !== status) return false;
        return true;
      }).sort((a, b) => a.date.localeCompare(b.date));
    }

    function renderLaporan() {
      const list = getFilteredReportTransactions();
      const totalIn = list.filter(t => t.type === 'Pemasukan').reduce((s, t) => s + Number(t.amount), 0);
      const totalOut = list.filter(t => t.type === 'Pengeluaran').reduce((s, t) => s + Number(t.amount), 0);
      const totalSisa = list.filter(t => t.type === 'Pemasukan' && t.statusPembayaran === 'DP').reduce((s, t) => s + Number(t.sisaPembayaran || 0), 0);
      const net = totalIn - totalOut;

      document.getElementById('reportTotalIn').textContent = formatRupiah(totalIn);
      document.getElementById('reportTotalOut').textContent = formatRupiah(totalOut);
      document.getElementById('reportNetProfit').textContent = formatRupiah(net);
      document.getElementById('reportTotalSisa').textContent = formatRupiah(totalSisa);
      document.getElementById('reportRowCount').textContent = `${list.length} transaksi`;

      const tbody = document.getElementById('reportTableBody');
      if (list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="8" class="py-10 text-center text-ink-muted">Tidak ada data transaksi pada filter ini.</td></tr>`;
      } else {
        tbody.innerHTML = list.map((t, idx) => `
          <tr class="hover:bg-cream/40">
            <td class="py-3.5 px-6 text-ink-muted">${idx + 1}</td>
            <td class="py-3.5 px-4 text-ink-muted whitespace-nowrap">${formatDateIndo(t.date)}</td>
            <td class="py-3.5 px-4 whitespace-nowrap">${renderCategoryBadge(t.category)}</td>
            <td class="py-3.5 px-4 font-medium text-ink">${escapeHtml(t.desc)}</td>
            <td class="py-3.5 px-4 text-ink-muted text-xs">${escapeHtml(t.alamat || '-')}</td>
            <td class="py-3.5 px-4 whitespace-nowrap">${renderTypeBadge(t.type)}</td>
            <td class="py-3.5 px-4 whitespace-nowrap">${renderStatusBadge(t.statusPembayaran)}</td>
            <td class="py-3.5 px-6 text-right">${renderNominalCell(t)}</td>
          </tr>
        `).join('');
      }
    }

    // ---- BADGES & ESCAPE ----
    function renderCategoryBadge(cat) {
      if (cat === 'Makeup') {
        return `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-soft text-rose">Makeup</span>`;
      }
      return `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-sand-soft text-sand">Attire</span>`;
    }

    function renderTypeBadge(type) {
      if (type === 'Pemasukan') {
        return `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-sage-soft text-sage">Pemasukan</span>`;
      }
      return `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-light text-rose border border-borderWarm">Pengeluaran</span>`;
    }

    function renderStatusBadge(status) {
      if (status === 'DP') {
        return `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">DP</span>`;
      }
      return `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Lunas</span>`;
    }

    function escapeHtml(str) {
      const div = document.createElement('div');
      div.textContent = str;
      return div.innerHTML;
    }

    // ---- DP / LUNAS FORM LOGIC ----
    function handleTypeChange() {
      const type = document.getElementById('txType').value;
      if (type === 'Pengeluaran') {
        document.getElementById('txStatus').value = 'Lunas';
      }
      toggleDPFields();
    }

    function toggleDPFields() {
      const status = document.getElementById('txStatus').value;
      const container = document.getElementById('dpFieldsContainer');
      const dpInput = document.getElementById('txDP');
      if (status === 'DP') {
        container.classList.remove('hidden');
        dpInput.required = true;
      } else {
        container.classList.add('hidden');
        dpInput.required = false;
        dpInput.value = '';
      }
      updatePaymentCalculation();
    }

    function updatePaymentCalculation() {
      const total = Number(document.getElementById('txAmount').value) || 0;
      const status = document.getElementById('txStatus').value;
      const dp = status === 'DP' ? (Number(document.getElementById('txDP').value) || 0) : total;
      const sisa = Math.max(0, total - dp);
      document.getElementById('txSisaPreview').textContent = formatRupiah(sisa);
    }

    // ---- MODAL TAMBAH/EDIT ----
    function openModal(id = null) {
      const modal = document.getElementById('txModal');
      document.getElementById('txForm').reset();

      if (id) {
        const tx = transactions.find(t => t.id === id);
        if (!tx) return;
        document.getElementById('modalTitle').textContent = 'Edit Transaksi';
        document.getElementById('txId').value = tx.id;
        document.getElementById('txDate').value = tx.date;
        document.getElementById('txType').value = tx.type;
        document.getElementById('txCategory').value = tx.category;
        document.getElementById('txDesc').value = tx.desc;
        document.getElementById('txAlamat').value = tx.alamat || '';
        document.getElementById('txAmount').value = tx.amount;
        document.getElementById('txStatus').value = tx.statusPembayaran || 'Lunas';
        document.getElementById('txDP').value = tx.statusPembayaran === 'DP' ? tx.nominalDP : '';
      } else {
        document.getElementById('modalTitle').textContent = 'Tambah Transaksi';
        document.getElementById('txId').value = '';
        document.getElementById('txAlamat').value = '';
        document.getElementById('txDate').value = new Date().toISOString().split('T')[0];
        document.getElementById('txStatus').value = 'Lunas';
        document.getElementById('txDP').value = '';
        if (currentView === 'keuangan-in-makeup') {
          document.getElementById('txType').value = 'Pemasukan';
          document.getElementById('txCategory').value = 'Makeup';
        } else if (currentView === 'keuangan-out-makeup') {
          document.getElementById('txType').value = 'Pengeluaran';
          document.getElementById('txCategory').value = 'Makeup';
        } else if (currentView === 'keuangan-in-attire') {
          document.getElementById('txType').value = 'Pemasukan';
          document.getElementById('txCategory').value = 'Attire';
        } else if (currentView === 'keuangan-out-attire') {
          document.getElementById('txType').value = 'Pengeluaran';
          document.getElementById('txCategory').value = 'Attire';
        }
      }

      toggleDPFields();
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeModal() {
      const modal = document.getElementById('txModal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    async function saveTransaction(e) {
      e.preventDefault();
      const id = document.getElementById('txId').value;
      const amount = Number(document.getElementById('txAmount').value) || 0;
      const statusPembayaran = document.getElementById('txStatus').value;
      let nominalDP = statusPembayaran === 'DP' ? (Number(document.getElementById('txDP').value) || 0) : amount;
      if (nominalDP > amount) nominalDP = amount;
      if (amount <= 0) { showToast('Nominal harus lebih dari nol', 'error'); return; }
      if (statusPembayaran === 'DP' && nominalDP <= 0) { showToast('Nominal DP harus lebih dari nol', 'error'); return; }

      const payload = {
        id: id || null,
        date: document.getElementById('txDate').value,
        type: document.getElementById('txType').value,
        category: document.getElementById('txCategory').value,
        desc: document.getElementById('txDesc').value.trim(),
        alamat: document.getElementById('txAlamat').value.trim(),
        amount,
        statusPembayaran,
        nominalDP,
        sisaPembayaran: statusPembayaran === 'DP' ? Math.max(0, amount - nominalDP) : 0
      };
      try {
        const result = await apiRequest('save', payload, 'POST');
        const saved = normalizeTx(result.transaction);
        const idx = transactions.findIndex(t => String(t.id) === String(saved.id));
        if (idx >= 0) transactions[idx] = saved; else transactions.unshift(saved);
        populateYearFilters();
        closeModal();
        refreshCurrentView();
        showToast(id ? 'Transaksi berhasil diperbarui' : 'Transaksi berhasil ditambahkan');
      } catch (err) { showToast(err.message, 'error'); }
    }

    // ---- CONFIRM MODAL (HAPUS & RESET) ----
    function openConfirmDelete(id) {
      document.getElementById('confirmTitle').textContent = 'Hapus Transaksi?';
      document.getElementById('confirmMessage').textContent = 'Data transaksi yang dihapus tidak dapat dikembalikan.';
      const btn = document.getElementById('confirmActionBtn');
      btn.onclick = async () => {
        try {
          await apiRequest('delete', { id }, 'POST');
          transactions = transactions.filter(t => String(t.id) !== String(id));
          closeConfirmModal();
          refreshCurrentView();
          showToast('Transaksi telah dihapus');
        } catch (err) { showToast(err.message, 'error'); }
      };
      document.getElementById('confirmModal').classList.remove('hidden');
      document.getElementById('confirmModal').classList.add('flex');
    }

    function openConfirmReset() {
      document.getElementById('confirmTitle').textContent = 'Hapus Semua Data?';
      document.getElementById('confirmMessage').textContent = 'Seluruh riwayat pemasukan dan pengeluaran akan dihapus permanen dari browser ini.';
      const btn = document.getElementById('confirmActionBtn');
      btn.onclick = () => {
        transactions = [];
        persistTransactions();
        closeConfirmModal();
        populateYearFilters();
        refreshCurrentView();
        showToast('Semua data berhasil dihapus');
      };
      document.getElementById('confirmModal').classList.remove('hidden');
      document.getElementById('confirmModal').classList.add('flex');
    }

    function closeConfirmModal() {
      document.getElementById('confirmModal').classList.add('hidden');
      document.getElementById('confirmModal').classList.remove('flex');
    }

    // ---- SETTINGS ----
    async function saveSettings() {
      const nextSettings = {
        brandName: document.getElementById('settingBrandName').value.trim() || 'Amanda',
        brandTagline: document.getElementById('settingBrandTagline').value.trim() || 'Makeup & Attire',
        ownerName: document.getElementById('settingOwnerName').value.trim() || 'Amanda Putri'
      };
      try {
        await apiRequest('settings', nextSettings, 'POST');
        settings = nextSettings;
        applyBrandSettings();
        showToast('Pengaturan bisnis berhasil disimpan');
      } catch (err) { showToast(err.message, 'error'); }
    }

    function loadSampleData() {
      showToast('Data contoh dinonaktifkan pada database produksi', 'error');
    }

    function refreshCurrentView() {
      if (currentView === 'dashboard') renderDashboard();
      else if (currentView.startsWith('keuangan-')) renderKeuangan();
      else if (currentView === 'laporan') renderLaporan();
    }

    // ---- EXPORT PDF (jsPDF + autoTable) ----
    function exportKeuanganPDF() {
      const list = getFilteredKeuanganTransactions();
      const title = document.getElementById('keuanganPageHeading').textContent;
      exportPDF(list, `Laporan ${title}`);
    }

    function exportLaporanPDF() {
      const list = getFilteredReportTransactions();
      const start = document.getElementById('reportStartDate').value;
      const end = document.getElementById('reportEndDate').value;
      const period = start && end ? `Periode ${formatDateIndo(start)} s/d ${formatDateIndo(end)}` : 'Semua Periode';
      exportPDF(list, `Laporan Keuangan — ${period}`);
    }

    function exportPDF(list, reportTitle) {
      try {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('p', 'mm', 'a4');

        // Kop Surat
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(18);
        doc.setTextColor(158, 103, 108);
        doc.text(`${settings.brandName} ${settings.brandTagline}`, 14, 20);

        doc.setFont('helvetica', 'normal');
        doc.setFontSize(10);
        doc.setTextColor(126, 113, 115);
        doc.text(reportTitle, 14, 27);
        doc.text(`Dicetak pada: ${new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })}`, 14, 32);

        doc.setDrawColor(240, 230, 226);
        doc.setLineWidth(0.8);
        doc.line(14, 36, 196, 36);

        // Summary KPI Box
        const totalIn = list.filter(t => t.type === 'Pemasukan').reduce((s, t) => s + Number(t.amount), 0);
        const totalOut = list.filter(t => t.type === 'Pengeluaran').reduce((s, t) => s + Number(t.amount), 0);
        const totalSisa = list.filter(t => t.type === 'Pemasukan' && t.statusPembayaran === 'DP').reduce((s, t) => s + Number(t.sisaPembayaran || 0), 0);
        const totalDPDiterima = list.filter(t => t.type === 'Pemasukan' && t.statusPembayaran === 'DP').reduce((s, t) => s + Number(t.nominalDP || 0), 0);
        const net = totalIn - totalOut;

        doc.autoTable({
          startY: 42,
          head: [['Total Pemasukan', 'Total Pengeluaran', 'Keuntungan Bersih', 'DP Diterima', 'Sisa Belum Lunas']],
          body: [[formatRupiah(totalIn), formatRupiah(totalOut), formatRupiah(net), formatRupiah(totalDPDiterima), formatRupiah(totalSisa)]],
          theme: 'grid',
          headStyles: { fillColor: [243, 234, 233], textColor: [158, 103, 108], fontStyle: 'bold', halign: 'center', fontSize: 8 },
          bodyStyles: { fontSize: 9.5, fontStyle: 'bold', textColor: [43, 35, 36], halign: 'center' },
          margin: { left: 14, right: 14 }
        });

        // Detailed Transactions Table
        const rows = list.map((t, idx) => [
          idx + 1,
          formatDateIndo(t.date),
          t.category,
          t.desc,
          t.alamat || '-',
          t.statusPembayaran || 'Lunas',
          formatRupiah(t.amount),
          t.statusPembayaran === 'DP' ? formatRupiah(t.nominalDP) : '-',
          t.statusPembayaran === 'DP' ? formatRupiah(t.sisaPembayaran) : '-'
        ]);

        doc.autoTable({
          startY: doc.lastAutoTable.finalY + 8,
          head: [['No', 'Tanggal', 'Kategori', 'Keterangan / Klien', 'Alamat', 'Status', 'Total', 'DP', 'Sisa']],
          body: rows.length ? rows : [['-', '-', '-', 'Belum ada data transaksi', '-', '-', 'Rp0', '-', '-']],
          theme: 'striped',
          headStyles: { fillColor: [158, 103, 108], textColor: 255, fontSize: 7.5 },
          bodyStyles: { fontSize: 7.5, textColor: [43, 35, 36] },
          columnStyles: {
            0: { cellWidth: 7, halign: 'center' },
            1: { cellWidth: 20 },
            2: { cellWidth: 14 },
            5: { cellWidth: 12, halign: 'center' },
            6: { cellWidth: 22, halign: 'right' },
            7: { cellWidth: 20, halign: 'right' },
            8: { cellWidth: 20, halign: 'right' }
          },
          margin: { left: 14, right: 14 }
        });

        const fileName = `${settings.brandName.toLowerCase().replace(/\s+/g, '-')}-laporan-keuangan.pdf`;
        doc.save(fileName);
        showToast('File PDF berhasil diunduh!');
      } catch (err) {
        console.error(err);
        showToast('Gagal mengekspor PDF', 'error');
      }
    }

    // ---- INIT ----
    window.addEventListener('DOMContentLoaded', () => {
      document.getElementById('todayDateLabel').textContent = getTodayHeaderString();
      applyBrandSettings();
      populateYearFilters();
      navigate('dashboard');
    });
  
  </script>
</body>
</html>