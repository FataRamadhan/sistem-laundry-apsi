<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Nota Digital & Cek Status - Raisya Laundry</title>
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link rel="apple-touch-icon" href="assets/img/logo-raisya.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f766e',
                        primaryDark: '#115e59',
                        secondary: '#0d9488'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="assets/js/html5-qrcode.min.js"></script>
    <style>
        body {
            font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-tap-highlight-color: transparent;
            margin: 0;
            padding: 0;
        }

        /* Desktop View: Realistic Smartphone Mockup Frame */
        @media (min-width: 640px) {
            body {
                background: radial-gradient(circle at 50% 20%, #292524 0%, #18181b 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px 0;
            }
            .phone-bezel {
                width: 420px;
                height: 870px;
                max-height: 94vh;
                background: #ffffff;
                border-radius: 46px;
                border: 11px solid #18181b;
                outline: 2px solid rgba(255, 255, 255, 0.1);
                box-shadow: 0 30px 70px -15px rgba(0, 0, 0, 0.75), 0 0 0 1px rgba(255, 255, 255, 0.08);
                overflow: hidden;
                display: flex;
                flex-direction: column;
                position: relative;
            }
            .phone-status-bar {
                display: flex;
            }
            .phone-home-indicator {
                display: block;
            }
        }

        /* Mobile & APK View: 100% Fullscreen Responsive */
        @media (max-width: 639px) {
            body {
                background-color: #ffffff;
                height: 100vh;
                height: 100dvh;
                overflow: hidden;
            }
            .phone-bezel {
                width: 100%;
                height: 100vh;
                height: 100dvh;
                border: none;
                border-radius: 0;
                box-shadow: none;
                overflow: hidden;
                display: flex;
                flex-direction: column;
                position: relative;
            }
            .phone-status-bar {
                display: none !important;
            }
            .phone-home-indicator {
                display: none !important;
            }
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="antialiased text-stone-800">

<!-- FLOATING TOAST CONTAINER -->
<div id="toastContainer" class="fixed top-5 left-1/2 -translate-x-1/2 z-[9999] w-[90%] max-w-[380px] pointer-events-none flex flex-col space-y-2"></div>

<!-- SMARTPHONE FRAME MOCKUP (DESKTOP) / FULLSCREEN CONTAINER (MOBILE/APK) -->
<div class="phone-bezel">

    <!-- SIMULATED PHONE STATUS BAR (DESKTOP PREVIEW) -->
    <div class="phone-status-bar bg-teal-700 text-white text-[11px] font-semibold px-6 py-2 items-center justify-between select-none tracking-tight flex-shrink-0 z-40">
        <span id="statusBarClock">09:41</span>
        <div class="w-20 h-4 bg-slate-900/60 rounded-full flex items-center justify-center space-x-1">
            <div class="w-1.5 h-1.5 rounded-full bg-slate-800"></div>
            <div class="w-2.5 h-1 rounded-full bg-teal-500/40"></div>
        </div>
        <div class="flex items-center space-x-1.5 text-[10px]">
            <i class="fa-solid fa-signal"></i>
            <i class="fa-solid fa-wifi"></i>
            <i class="fa-solid fa-battery-full text-xs text-emerald-300"></i>
        </div>
    </div>

    <!-- TOP APP BAR -->
    <header class="bg-teal-700 text-white p-4 sticky top-0 z-30 shadow-md flex-shrink-0">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <img src="assets/img/logo-raisya.png" alt="Raisya Laundry" class="w-9 h-9 rounded-xl shadow-inner object-cover border border-white/25">
                <div>
                    <h1 class="text-base font-bold leading-tight">Raisya Laundry</h1>
                    <p class="text-[11px] text-teal-100 font-medium">Lacak Status & Riwayat Cucian</p>
                </div>
            </div>
            <a href="index.php" class="text-xs bg-white/15 hover:bg-white/25 px-3 py-1.5 rounded-full transition font-semibold flex items-center space-x-1 active:scale-95">
                <i class="fa-solid fa-user-lock text-[10px]"></i>
                <span>Staf Login</span>
            </a>
        </div>
    </header>

    <!-- CONTENT SCROLLABLE AREA -->
    <main class="flex-1 overflow-y-auto p-4 hide-scrollbar relative bg-stone-50 pb-8">
        <!-- Form Pencarian Publik (Cukup Nomor HP) -->
        <div class="bg-white rounded-3xl p-5 border border-stone-200/80 shadow-xs mb-4">
            <h2 class="text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5 flex items-center">
                <i class="fa-solid fa-phone-volume text-teal-700 mr-2"></i> Lacak Status Laundry Anda
            </h2>
            <p class="text-xs text-stone-500 mb-3.5 leading-relaxed">
                Cukup masukkan <strong>Nomor HP</strong> Anda untuk melihat seluruh riwayat pesanan (terbaru di paling atas).
            </p>

            <form id="trackForm" onsubmit="event.preventDefault(); verifiedOrderNo = ''; fetchOrderStatus();" class="space-y-3">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Nomor HP Terdaftar</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-stone-400">
                            <i class="fa-solid fa-phone text-sm"></i>
                        </span>
                        <input type="tel" id="no_hp" required placeholder="Contoh: 081234567890" 
                               class="w-full pl-9 pr-3 py-2.5 text-xs rounded-xl border border-stone-300 focus:ring-2 focus:ring-teal-500 focus:border-teal-600 outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-12 gap-2">
                    <button type="submit" id="btnSubmit" 
                            class="col-span-7 bg-teal-700 hover:bg-teal-800 text-white font-semibold py-2.5 px-3 rounded-xl shadow-md shadow-teal-700/20 active:scale-[0.98] transition flex items-center justify-center space-x-1.5 text-xs">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Cek Status</span>
                    </button>
                    <button type="button" onclick="openQrScanner()" 
                            class="col-span-5 bg-slate-800 hover:bg-slate-900 text-white font-semibold py-2.5 px-3 rounded-xl shadow-md active:scale-[0.98] transition flex items-center justify-center space-x-1.5 text-xs">
                        <i class="fa-solid fa-qrcode"></i>
                        <span>Scan QR</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Banner Info Barang Tertinggal (Otomatis muncul jika ada data D4 berstatus 'Ditemukan') -->
        <div id="lostFoundBanner" class="hidden mb-4 bg-amber-50 border border-amber-200 rounded-2xl p-3.5 flex items-center justify-between gap-3">
            <div class="flex items-start space-x-2.5">
                <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i class="fa-solid fa-basket-shopping text-xs"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-amber-900">Barang Tertinggal Ditemukan (<span id="lostFoundCount">0</span>)</p>
                    <p class="text-[11px] text-amber-700 leading-snug">Merasa ada pakaian tertinggal? Cek & ajukan klaim kepemilikan.</p>
                </div>
            </div>
            <button type="button" onclick="openLostFoundModal()" class="bg-amber-600 hover:bg-amber-700 text-white px-3 py-1.5 rounded-xl text-[11px] font-bold whitespace-nowrap transition active:scale-95">
                Cek Daftar
            </button>
        </div>

        <!-- Alert Pesan Error / Tidak Tersedia Sesuai DFD Revisi -->
        <div id="alertContainer" class="hidden mb-4">
            <div class="bg-rose-50 border border-rose-200 rounded-3xl p-4 text-center">
                <div class="w-12 h-12 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center mx-auto mb-2 text-lg">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="text-sm font-bold text-rose-800" id="alertTitle">Data tidak tersedia</h3>
                <p class="text-xs text-rose-600 mt-1 leading-relaxed" id="alertDesc">
                    Nomor HP tidak terdaftar atau belum memiliki riwayat pesanan di sistem.
                </p>
            </div>
        </div>

        <!-- Live Refresh Countdown Bar (Auto-refresh ± 30 detik) -->
        <div id="liveTrackerBar" class="hidden mb-4 bg-teal-50 border border-teal-200 rounded-2xl p-3 flex items-center justify-between text-xs text-teal-900">
            <div class="flex items-center space-x-2">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-500 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-teal-700"></span>
                </span>
                <span class="font-medium">Auto Refresh: <span id="countdownText" class="font-bold">30s</span></span>
            </div>
            <button onclick="fetchOrderStatus(true);" class="text-teal-700 hover:text-teal-900 font-semibold flex items-center space-x-1 active:scale-95 transition">
                <i class="fa-solid fa-rotate text-xs"></i>
                <span>Refresh</span>
            </button>
        </div>

        <!-- Container Daftar Riwayat Pesanan (Terbaru di Paling Atas) -->
        <div id="ordersListContainer" class="hidden space-y-4">
            <div class="flex items-center justify-between px-1">
                <h3 class="text-xs font-bold text-stone-600 uppercase tracking-wider">
                    Riwayat Pesanan (<span id="totalOrdersCount">0</span>)
                </h3>
                <span class="text-[10px] text-stone-400 font-medium">Urutan: Terbaru di atas</span>
            </div>

            <div id="ordersList" class="space-y-4">
                <!-- Order cards injected dynamically -->
            </div>
        </div>
    </main>

    <!-- SIMULATED PHONE BOTTOM HOME INDICATOR (DESKTOP PREVIEW) -->
    <div class="phone-home-indicator py-1.5 bg-white select-none flex-shrink-0 z-40">
        <div class="w-28 h-1 bg-slate-300 rounded-full mx-auto"></div>
    </div>

</div>

<script>
    const STATUS_FLOW = [
        { key: 'Diterima', label: 'Diterima', icon: 'fa-box-archive' },
        { key: 'Dicuci', label: 'Dicuci', icon: 'fa-soap' },
        { key: 'Disetrika', label: 'Disetrika', icon: 'fa-wind' },
        { key: 'Siap Diambil/Diantar', label: 'Siap Diambil/Diantar', icon: 'fa-circle-check' },
        { key: 'Selesai', label: 'Selesai', icon: 'fa-handshake' }
    ];

    let timerInterval = null;
    let countdownSec = 30;
    let verifiedOrderNo = ''; // Menyimpan nomor pesanan yang sudah dibuka detailnya
    let expandedOrderId = null; // Menyimpan ID pesanan yang sedang dibuka di UI

    function showToast(message, type = 'info', title = '') {
        const container = document.getElementById('toastContainer');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = 'pointer-events-auto transform transition-all duration-300 ease-out translate-y-[-20px] opacity-0 flex items-start space-x-3 p-3.5 rounded-2xl shadow-xl backdrop-blur-md text-xs border';

        let bgStyle = 'bg-slate-900/95 text-white border-slate-700/80 shadow-slate-950/40';
        let icon = '<i class="fa-solid fa-circle-info text-teal-400 text-sm mt-0.5"></i>';

        if (type === 'success') {
            bgStyle = 'bg-emerald-950/95 text-emerald-100 border-emerald-700/80 shadow-emerald-950/40';
            icon = '<i class="fa-solid fa-circle-check text-emerald-400 text-sm mt-0.5"></i>';
        } else if (type === 'error') {
            bgStyle = 'bg-rose-950/95 text-rose-100 border-rose-700/80 shadow-rose-950/40';
            icon = '<i class="fa-solid fa-circle-xmark text-rose-400 text-sm mt-0.5"></i>';
        } else if (type === 'warning') {
            bgStyle = 'bg-amber-950/95 text-amber-100 border-amber-700/80 shadow-amber-950/40';
            icon = '<i class="fa-solid fa-triangle-exclamation text-amber-400 text-sm mt-0.5"></i>';
        }

        toast.className += ` ${bgStyle}`;
        toast.innerHTML = `
            <div class="flex-shrink-0">${icon}</div>
            <div class="flex-1 pr-1">
                ${title ? `<p class="font-bold text-[11px] uppercase tracking-wider mb-0.5">${title}</p>` : ''}
                <p class="leading-relaxed font-medium">${escapeHtml(message)}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-white/40 hover:text-white flex-shrink-0 text-xs transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        `;

        container.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-[-20px]', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');
        });

        setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-[-20px]', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    }

    function updatePhoneClock() {
        const el = document.getElementById('statusBarClock');
        if (!el) return;
        const now = new Date();
        el.innerText = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
    }
    setInterval(updatePhoneClock, 1000);
    updatePhoneClock();

    // Auto-fill jika datang dari QR Code Nota (?no_hp=...&no_pesanan=...)
    window.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const paramNoHp = urlParams.get('no_hp');
        const paramNoPesanan = urlParams.get('no_pesanan');

        if (paramNoHp) {
            document.getElementById('no_hp').value = paramNoHp;
            if (paramNoPesanan) {
                verifiedOrderNo = paramNoPesanan;
            }
            fetchOrderStatus();
        }
    });

    async function fetchOrderStatus(isManualRefresh = false, customOrderNo = null) {
        const noHp = document.getElementById('no_hp').value.trim();
        const orderNoToSend = customOrderNo !== null ? customOrderNo.trim() : verifiedOrderNo;

        const alertContainer = document.getElementById('alertContainer');
        const listContainer = document.getElementById('ordersListContainer');
        const liveTrackerBar = document.getElementById('liveTrackerBar');
        const btnSubmit = document.getElementById('btnSubmit');

        if (!noHp) {
            showToast('Silakan masukkan Nomor HP Anda.', 'warning', 'Data Belum Lengkap');
            return;
        }

        if (!isManualRefresh && customOrderNo === null) {
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Mencari Riwayat...</span>';
        }

        try {
            let url = `api/cek_status.php?no_hp=${encodeURIComponent(noHp)}`;
            if (orderNoToSend) {
                url += `&no_pesanan=${encodeURIComponent(orderNoToSend)}`;
            }

            const response = await fetch(url);
            const result = await response.json();

            if (result.success && Array.isArray(result.data) && result.data.length > 0) {
                alertContainer.classList.add('hidden');
                if (customOrderNo !== null && orderNoToSend) {
                    verifiedOrderNo = orderNoToSend;
                    showToast('Nomor pesanan cocok! Detail lengkap dibuka.', 'success', 'Terverifikasi');
                } else if (isManualRefresh) {
                    showToast('Status berhasil disegarkan secara real-time.', 'success');
                }

                renderOrdersList(result.data);
                listContainer.classList.remove('hidden');
                liveTrackerBar.classList.remove('hidden');
                startAutoRefresh();
            } else {
                if (customOrderNo !== null) {
                    // Pelanggan salah memasukkan Nomor Pesanan saat mencoba membuka detail
                    showToast(result.message || 'Nomor Pesanan tidak cocok.', 'error', 'Verifikasi Gagal');
                } else {
                    listContainer.classList.add('hidden');
                    liveTrackerBar.classList.add('hidden');
                    stopAutoRefresh();
                    showAlert(result.message || 'Data tidak tersedia', 'Nomor HP tidak terdaftar atau belum memiliki pesanan.');
                    showToast(result.message || 'Data tidak tersedia', 'error');
                }
            }
        } catch (error) {
            showAlert('Gagal Menghubungi Server', 'Terjadi kesalahan jaringan. Pastikan koneksi server aktif.');
            showToast('Koneksi ke server terputus.', 'error');
        } finally {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = '<i class="fa-solid fa-magnifying-glass"></i> <span>Cek Status & Riwayat</span>';
        }
    }

    function verifyOrderDetail(orderId) {
        const inputEl = document.getElementById(`verifyInput_${orderId}`);
        if (!inputEl) return;
        const val = inputEl.value.trim().toUpperCase();
        if (!val) {
            showToast('Masukkan Nomor Pesanan terlebih dahulu.', 'warning');
            return;
        }
        expandedOrderId = orderId;
        fetchOrderStatus(false, val);
    }

    function toggleOrderExpand(orderId) {
        expandedOrderId = (expandedOrderId === orderId) ? null : orderId;
        // Re-render toggle visibility without re-fetching
        document.querySelectorAll('.order-detail-body').forEach(el => {
            const id = parseInt(el.dataset.orderId);
            if (id === expandedOrderId) {
                el.classList.remove('hidden');
            } else {
                el.classList.add('hidden');
            }
        });
    }

    function showAlert(title, desc) {
        const alertContainer = document.getElementById('alertContainer');
        document.getElementById('alertTitle').innerText = title;
        document.getElementById('alertDesc').innerText = desc;
        alertContainer.classList.remove('hidden');
    }

    function renderOrdersList(orders) {
        document.getElementById('totalOrdersCount').innerText = orders.length;
        const listEl = document.getElementById('ordersList');

        // Otomatis buka pesanan terverifikasi, atau pesanan paling atas (terbaru)
        const verifiedObj = orders.find(o => o.is_verified);
        if (verifiedObj) {
            expandedOrderId = verifiedObj.id;
        } else if (expandedOrderId === null || !orders.some(o => o.id === expandedOrderId)) {
            expandedOrderId = orders[0].id;
        }

        listEl.innerHTML = orders.map((order, index) => {
            const isExpanded = (order.id === expandedOrderId);
            const isNewest = (index === 0);
            const currentIdx = STATUS_FLOW.findIndex(s => s.key === order.status_pengerjaan);

            const statusColors = {
                'Diterima': 'bg-teal-100 text-teal-800',
                'Dicuci': 'bg-cyan-100 text-cyan-700',
                'Disetrika': 'bg-purple-100 text-purple-700',
                'Siap Diambil/Diantar': 'bg-amber-100 text-amber-700',
                'Selesai': 'bg-emerald-100 text-emerald-700'
            };
            const badgeColor = statusColors[order.status_pengerjaan] || 'bg-slate-100 text-stone-700';

            const timelineHtml = STATUS_FLOW.map((step, idx) => {
                const isCompleted = idx <= currentIdx;
                const isCurrent = idx === currentIdx;
                const dotClass = isCurrent
                    ? 'bg-teal-700 text-white ring-4 ring-teal-100 shadow'
                    : (isCompleted ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-stone-400');
                const textClass = isCurrent
                    ? 'text-teal-800 font-bold'
                    : (isCompleted ? 'text-stone-800 font-medium' : 'text-stone-400');

                return `
                    <div class="relative flex items-start space-x-3">
                        <div class="absolute -left-6 top-0.5 w-5 h-5 rounded-full flex items-center justify-center text-[10px] ${dotClass}">
                            <i class="fa-solid ${step.icon}"></i>
                        </div>
                        <div>
                            <p class="text-xs ${textClass}">${step.label}</p>
                            ${isCurrent ? `<span class="inline-block text-[10px] font-semibold text-teal-700 bg-teal-50 px-2 py-0.5 rounded-full mt-0.5 animate-pulse">Sedang dalam tahap ini</span>` : ''}
                        </div>
                    </div>
                `;
            }).join('');

            const rincianRows = (order.rincian_item || []).map(item => `
                <tr class="hover:bg-stone-50">
                    <td class="py-2 font-medium">${escapeHtml(item.jenis)}</td>
                    <td class="py-2 text-center">${item.jumlah}</td>
                    <td class="py-2 text-stone-500">${escapeHtml(item.ciri_barang || '-')}</td>
                </tr>
            `).join('');

            return `
                <div class="bg-white border ${order.is_verified ? 'border-teal-300 ring-2 ring-teal-50' : 'border-stone-200/80'} rounded-3xl p-4 shadow-xs space-y-3">
                    <!-- Header Kartu (Bisa Diklik untuk Expand/Collapse) -->
                    <div onclick="toggleOrderExpand(${order.id})" class="cursor-pointer select-none space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center space-x-1.5 flex-wrap">
                                ${isNewest ? `<span class="text-[9px] font-bold uppercase tracking-wider bg-teal-700 text-white px-2 py-0.5 rounded-full">Terbaru</span>` : ''}
                                <span class="text-[11px] font-mono font-bold text-teal-800 bg-teal-50 px-2 py-0.5 rounded-lg border border-teal-200">
                                    ${escapeHtml(order.no_pesanan_tampil)}
                                </span>
                            </div>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full ${badgeColor}">
                                ${escapeHtml(order.status_pengerjaan)}
                            </span>
                        </div>

                        <div class="flex items-center justify-between text-xs">
                            <div>
                                <p class="font-bold text-stone-800">${escapeHtml(order.nama_pelanggan)}</p>
                                <p class="text-[11px] text-stone-500">${escapeHtml(order.tanggal_titip)} • ${escapeHtml(order.jenis_layanan)} (${order.berat} kg)</p>
                            </div>
                            <div class="text-stone-400 text-xs pl-2">
                                <i class="fa-solid ${isExpanded ? 'fa-chevron-up' : 'fa-chevron-down'}"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Body (Expandable) -->
                    <div class="order-detail-body space-y-3 pt-2 border-t border-stone-100 ${isExpanded ? '' : 'hidden'}" data-order-id="${order.id}">

                        <!-- Ringkasan Info -->
                        <div class="bg-stone-50 rounded-2xl p-3 border border-stone-200/80 text-xs space-y-1.5">
                            ${order.is_verified ? `
                                <div class="text-center border-b border-dashed border-stone-200 pb-2 mb-2">
                                    <p class="text-[11px] font-extrabold text-stone-800">NOTA DIGITAL RAISYA LAUNDRY</p>
                                    <p class="text-[10px] text-stone-500">Jl. Regalia RT. 06/04 No. 14 Kel. Susukan Kec. Ciracas</p>
                                </div>
                            ` : ''}
                            <div class="flex justify-between">
                                <span class="text-stone-500">Nomor Pesanan</span>
                                <span class="font-mono font-bold text-stone-800">${escapeHtml(order.no_pesanan_tampil)}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-stone-500">Nama Pelanggan</span>
                                <span class="font-bold text-stone-800">${escapeHtml(order.nama_pelanggan)}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-stone-500">Alamat</span>
                                <span class="font-medium text-stone-700 text-right max-w-[60%]">${escapeHtml(order.alamat_pelanggan)}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-stone-500">Estimasi Selesai</span>
                                <span class="font-semibold text-teal-800">${escapeHtml(order.estimasi_selesai)}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-stone-500">Pembaruan Terakhir</span>
                                <span class="font-medium text-stone-600">${escapeHtml(order.waktu_pembaruan)}</span>
                            </div>
                            ${order.is_verified ? `
                                <div class="pt-2 border-t border-stone-200 flex justify-between items-center text-sm font-bold">
                                    <span class="text-stone-700">Total Pembayaran</span>
                                    <span class="text-teal-800 font-extrabold">Rp ${Number(order.total_harga || 0).toLocaleString('id-ID')}</span>
                                </div>
                            ` : ''}
                        </div>

                        <!-- Form Verifikasi Nomor Pesanan Jika Masih Disamarkan -->
                        ${!order.is_verified ? `
                            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-3 space-y-2">
                                <p class="text-[11px] text-amber-900 font-medium leading-relaxed">
                                    <i class="fa-solid fa-lock text-amber-600 mr-1"></i>
                                    Sebagian data disamarkan demi privasi. Masukkan <strong>Nomor Pesanan</strong> untuk melihat Nota Digital, Rincian Item, & Foto.
                                </p>
                                <div class="flex space-x-2">
                                    <input type="text" id="verifyInput_${order.id}" placeholder="Contoh: LND-20261120-001"
                                           class="flex-1 px-3 py-2 text-xs rounded-xl border border-amber-300 bg-white focus:ring-2 focus:ring-amber-500 outline-none uppercase font-mono">
                                    <button type="button" onclick="verifyOrderDetail(${order.id})"
                                            class="bg-amber-600 hover:bg-amber-700 text-white px-3 py-2 rounded-xl text-xs font-bold transition active:scale-95">
                                        Buka Detail
                                    </button>
                                </div>
                            </div>
                        ` : ''}

                        <!-- Timeline Tahapan Pengerjaan -->
                        <div class="bg-white border border-stone-200/80 rounded-2xl p-3.5">
                            <h4 class="text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-3 flex items-center">
                                <i class="fa-solid fa-timeline text-teal-700 mr-1.5"></i> Tahapan Pengerjaan
                            </h4>
                            <div class="relative pl-6 space-y-4 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                                ${timelineHtml}
                            </div>
                        </div>

                        <!-- Antar-Jemput (D5) -->
                        ${order.antar_jemput ? `
                            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-3.5 text-xs text-emerald-900 space-y-1">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider flex items-center">
                                        <i class="fa-solid fa-truck-fast mr-1.5"></i> Antar-Jemput
                                    </h4>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-600 text-white">${escapeHtml(order.antar_jemput.status)}</span>
                                </div>
                                <p><strong>Layanan:</strong> ${escapeHtml(order.antar_jemput.jenis_layanan)}</p>
                                <p><strong>Alamat:</strong> ${escapeHtml(order.antar_jemput.alamat)}</p>
                            </div>
                        ` : ''}

                        <!-- Foto & Rincian Item (Hanya jika terverifikasi) -->
                        ${order.is_verified && order.foto ? `
                            <div class="bg-white border border-stone-200/80 rounded-2xl p-3.5 space-y-2">
                                <h4 class="text-[11px] font-bold text-stone-600 uppercase tracking-wider flex items-center">
                                    <i class="fa-solid fa-camera text-teal-700 mr-1.5"></i> Foto Bukti Cucian
                                </h4>
                                <img src="uploads/${encodeURIComponent(order.foto)}" alt="Foto Bukti Cucian" class="w-full max-h-52 object-cover rounded-xl border border-stone-200">
                            </div>
                        ` : ''}

                        ${order.is_verified && order.rincian_item && order.rincian_item.length > 0 ? `
                            <div class="bg-white border border-stone-200/80 rounded-2xl p-3.5">
                                <h4 class="text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-2 flex items-center">
                                    <i class="fa-solid fa-list-check text-teal-700 mr-1.5"></i> Rincian Item Cucian
                                </h4>
                                <table class="w-full text-left text-xs">
                                    <thead>
                                        <tr class="border-b border-stone-200 text-stone-400">
                                            <th class="pb-1.5 font-medium">Jenis</th>
                                            <th class="pb-1.5 font-medium text-center">Jml</th>
                                            <th class="pb-1.5 font-medium">Ciri Barang</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-stone-700">${rincianRows}</tbody>
                                </table>
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;
        }).join('');
    }

    function startAutoRefresh() {
        stopAutoRefresh();
        countdownSec = 30;
        document.getElementById('countdownText').innerText = `${countdownSec}s`;

        timerInterval = setInterval(() => {
            countdownSec--;
            if (countdownSec <= 0) {
                countdownSec = 30;
                document.getElementById('countdownText').innerText = `Memperbarui...`;
                fetchOrderStatus(true);
            } else {
                document.getElementById('countdownText').innerText = `${countdownSec}s`;
            }
        }, 1000);
    }

    function stopAutoRefresh() {
        if (timerInterval) {
            clearInterval(timerInterval);
            timerInterval = null;
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        return text.toString()
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // ----------------------------------------------------------------
    // QR CODE CAMERA & IMAGE SCANNER
    // ----------------------------------------------------------------
    let html5QrScanner = null;

    async function openQrScanner() {
        const modal = document.getElementById('modalScanQR');
        const statusMsg = document.getElementById('qrScannerStatus');
        modal.classList.remove('hidden');
        statusMsg.innerText = 'Menyalakan kamera...';

        try {
            if (!html5QrScanner) {
                html5QrScanner = new Html5Qrcode('qrReader');
            }
            await html5QrScanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                (decodedText) => {
                    handleQrScanned(decodedText);
                },
                () => {}
            );
            statusMsg.innerText = 'Arahkan kamera ke QR Code pada Nota Laundry.';
        } catch (err) {
            statusMsg.innerText = 'Kamera tidak tersedia atau izin ditolak. Anda tetap bisa memilih foto QR dari galeri.';
        }
    }

    async function closeQrScanner() {
        const modal = document.getElementById('modalScanQR');
        modal.classList.add('hidden');
        if (html5QrScanner) {
            try {
                if (html5QrScanner.isScanning) {
                    await html5QrScanner.stop();
                }
            } catch (e) {}
        }
    }

    async function scanQrFromFile(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        try {
            if (!html5QrScanner) {
                html5QrScanner = new Html5Qrcode('qrReader');
            }
            if (html5QrScanner.isScanning) {
                await html5QrScanner.stop();
            }
            const decodedText = await html5QrScanner.scanFile(file, true);
            handleQrScanned(decodedText);
        } catch (err) {
            showToast('QR Code tidak terbaca pada gambar tersebut.', 'error', 'Gagal Membaca QR');
        } finally {
            input.value = '';
        }
    }

    async function handleQrScanned(decodedText) {
        await closeQrScanner();

        try {
            const parsedUrl = new URL(decodedText);
            const qrHp = parsedUrl.searchParams.get('no_hp');
            const qrNoPesanan = parsedUrl.searchParams.get('no_pesanan');

            if (qrHp) {
                document.getElementById('no_hp').value = qrHp;
                verifiedOrderNo = qrNoPesanan || '';
                showToast('QR Nota terbaca! Membuka detail pesanan...', 'success', 'Scan Berhasil');
                fetchOrderStatus();
                return;
            }
        } catch (e) {
            // Jika QR bukan URL, cek apakah berisi nomor pesanan (LND-...)
            const trimmed = (decodedText || '').trim();
            if (trimmed.toUpperCase().startsWith('LND-') && document.getElementById('no_hp').value.trim()) {
                verifiedOrderNo = trimmed.toUpperCase();
                showToast('Nomor Pesanan terbaca dari QR!', 'success');
                fetchOrderStatus();
                return;
            }
        }

        showToast('QR Code tidak dikenali sebagai QR Nota Raisya Laundry.', 'warning');
    }

    // ----------------------------------------------------------------
    // BARANG TERTINGGAL (D4 PUBLIK TERSAMAR & KLAIM 2-LAPIS)
    // ----------------------------------------------------------------
    let publicLostItemsCache = [];

    async function checkLostFoundBanner() {
        try {
            const res = await fetch('api/cucian_hilang.php?public=1');
            const json = await res.json();
            if (json.success && json.total > 0) {
                publicLostItemsCache = json.data;
                document.getElementById('lostFoundCount').innerText = json.total;
                document.getElementById('lostFoundBanner').classList.remove('hidden');
            } else {
                publicLostItemsCache = [];
                document.getElementById('lostFoundBanner').classList.add('hidden');
            }
        } catch (e) {}
    }

    window.addEventListener('DOMContentLoaded', checkLostFoundBanner);

    function openLostFoundModal() {
        const listEl = document.getElementById('lostFoundPublicList');
        if (publicLostItemsCache.length === 0) {
            listEl.innerHTML = '<p class="text-xs text-stone-400 text-center py-4">Tidak ada barang tertinggal saat ini.</p>';
        } else {
            listEl.innerHTML = publicLostItemsCache.map(item => `
                <div class="bg-stone-50 border border-stone-200 rounded-2xl p-3.5 space-y-2">
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="text-stone-500 font-medium"><i class="fa-regular fa-calendar mr-1"></i> Ditemukan: ${escapeHtml(item.waktu_ditemukan)}</span>
                        ${item.sedang_diklaim
                            ? '<span class="bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full font-bold text-[10px]">Menunggu Verifikasi</span>'
                            : '<span class="bg-teal-100 text-teal-800 px-2 py-0.5 rounded-full font-bold text-[10px]">Tersedia</span>'}
                    </div>
                    <p class="text-xs font-bold text-stone-800">${escapeHtml(item.petunjuk_umum)}</p>
                    <p class="text-[10px] text-stone-500 italic">Foto & ciri lengkap disembunyikan untuk mencegah klaim palsu.</p>
                    <button type="button" onclick="openClaimFormModal(${item.id}, '${escapeHtml(item.petunjuk_umum).replace(/'/g, "\\'")}')"
                            class="w-full py-2 px-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-semibold text-xs transition active:scale-95">
                        Ajukan Klaim Barang Ini
                    </button>
                </div>
            `).join('');
        }
        document.getElementById('modalBarangTertinggal').classList.remove('hidden');
    }

    function closeLostFoundModal() {
        document.getElementById('modalBarangTertinggal').classList.add('hidden');
    }

    function openClaimFormModal(id, hint) {
        document.getElementById('claimItemId').value = id;
        document.getElementById('claimItemHint').innerText = hint;
        const hpVal = document.getElementById('no_hp').value.trim();
        if (hpVal) {
            document.getElementById('claimNoHp').value = hpVal;
        }
        document.getElementById('claimNoPesanan').value = verifiedOrderNo || '';
        document.getElementById('claimCiriBarang').value = '';
        document.getElementById('claimWaSuccessBox').classList.add('hidden');
        document.getElementById('formKlaimBarang').classList.remove('hidden');

        closeLostFoundModal();
        document.getElementById('modalKlaimBarang').classList.remove('hidden');
    }

    function closeClaimFormModal() {
        document.getElementById('modalKlaimBarang').classList.add('hidden');
    }

    async function submitClaimBarang() {
        const id = document.getElementById('claimItemId').value;
        const noHp = document.getElementById('claimNoHp').value.trim();
        const noPesanan = document.getElementById('claimNoPesanan').value.trim();
        const ciri = document.getElementById('claimCiriBarang').value.trim();
        const btn = document.getElementById('btnSubmitClaim');

        if (!noHp || ciri.length < 5) {
            showToast('Isi Nomor HP dan ciri khusus barang (minimal 5 karakter).', 'warning');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Memvalidasi...</span>';

        try {
            const res = await fetch('api/cucian_hilang.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'klaim',
                    id: id,
                    no_hp: noHp,
                    no_pesanan: noPesanan,
                    ciri_klaim: ciri
                })
            });
            const json = await res.json();

            if (json.success) {
                showToast('Klaim tercatat! Pemilik akan memverifikasi dengan foto asli.', 'success', 'Klaim Terkirim');
                document.getElementById('formKlaimBarang').classList.add('hidden');
                document.getElementById('claimWaLink').href = json.data.wa_url;
                document.getElementById('claimWaSuccessBox').classList.remove('hidden');
                checkLostFoundBanner();
            } else {
                showToast(json.message || 'Validasi klaim gagal.', 'error', 'Ditolak');
            }
        } catch (e) {
            showToast('Gagal menghubungi server.', 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-shield-check"></i> <span>Validasi & Ajukan Klaim</span>';
        }
    }
</script>

<!-- MODAL DAFTAR BARANG TERTINGGAL (PUBLIK TERSAMAR) -->
<div id="modalBarangTertinggal" class="fixed inset-0 z-50 bg-black/65 flex items-center justify-center p-4 hidden backdrop-blur-xs">
    <div class="bg-white w-full max-w-sm rounded-3xl p-5 shadow-2xl max-h-[85vh] flex flex-col space-y-3 border border-stone-100">
        <div class="flex items-center justify-between pb-2 border-b border-stone-200">
            <div>
                <h3 class="text-sm font-bold text-stone-800">Barang Tertinggal Ditemukan</h3>
                <p class="text-[11px] text-stone-500">Data disamarkan untuk mencegah klaim palsu</p>
            </div>
            <button type="button" onclick="closeLostFoundModal()" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-500 flex items-center justify-center transition">
                <i class="fa-solid fa-times text-xs"></i>
            </button>
        </div>

        <div id="lostFoundPublicList" class="overflow-y-auto space-y-3 hide-scrollbar flex-1"></div>

        <button type="button" onclick="closeLostFoundModal()" class="w-full py-2.5 rounded-xl border border-stone-200 text-stone-600 font-semibold text-xs hover:bg-stone-50 transition">
            Tutup
        </button>
    </div>
</div>

<!-- MODAL FORM KLAIM 2-LAPIS (BLIND CHALLENGE) -->
<div id="modalKlaimBarang" class="fixed inset-0 z-50 bg-black/65 flex items-center justify-center p-4 hidden backdrop-blur-xs">
    <div class="bg-white w-full max-w-sm rounded-3xl p-5 shadow-2xl space-y-3.5 border border-stone-100">
        <div class="flex items-center justify-between pb-2 border-b border-stone-200">
            <div>
                <h3 class="text-sm font-bold text-stone-800">Validasi Kepemilikan Barang</h3>
                <p class="text-[11px] text-stone-500">Petunjuk: <strong id="claimItemHint" class="text-stone-700">-</strong></p>
            </div>
            <button type="button" onclick="closeClaimFormModal()" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-500 flex items-center justify-center transition">
                <i class="fa-solid fa-times text-xs"></i>
            </button>
        </div>

        <form id="formKlaimBarang" onsubmit="event.preventDefault(); submitClaimBarang();" class="space-y-3">
            <input type="hidden" id="claimItemId">

            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">1. Nomor HP Pelanggan <span class="text-rose-500">*</span></label>
                <input type="tel" id="claimNoHp" required placeholder="Nomor HP yang pernah dipakai mencuci"
                       class="w-full px-3 py-2 text-sm rounded-xl border border-stone-300 focus:ring-2 focus:ring-teal-600 outline-none">
                <p class="text-[10px] text-stone-400 mt-0.5">Sistem memverifikasi bahwa Anda benar pelanggan Raisya Laundry.</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">2. Nomor Pesanan Terakhir (Opsional)</label>
                <input type="text" id="claimNoPesanan" placeholder="Contoh: LND-20261120-001"
                       class="w-full px-3 py-2 text-xs rounded-xl border border-stone-300 focus:ring-2 focus:ring-teal-600 outline-none uppercase font-mono">
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">3. Sebutkan Ciri Asli Barang <span class="text-rose-500">*</span></label>
                <textarea id="claimCiriBarang" required rows="3" placeholder="Sebutkan warna, merek, ukuran, motif, atau ciri khusus agar Pemilik dapat mencocokkan dengan foto..."
                          class="w-full px-3 py-2 text-xs rounded-xl border border-stone-300 focus:ring-2 focus:ring-teal-600 outline-none resize-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-2 pt-1">
                <button type="button" onclick="closeClaimFormModal()" class="py-2.5 rounded-xl border border-stone-200 text-stone-600 font-semibold text-xs hover:bg-stone-50">
                    Batal
                </button>
                <button type="submit" id="btnSubmitClaim" class="py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-xs flex items-center justify-center space-x-1.5">
                    <i class="fa-solid fa-shield-check"></i>
                    <span>Validasi & Ajukan Klaim</span>
                </button>
            </div>
        </form>

        <div id="claimWaSuccessBox" class="hidden space-y-3 text-center py-2">
            <div class="w-12 h-12 bg-emerald-100 text-emerald-700 rounded-2xl flex items-center justify-center mx-auto text-xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <p class="text-xs text-stone-700 leading-relaxed">
                Pengajuan klaim Anda sudah masuk ke sistem Pemilik Raisya Laundry. Pemilik akan mencocokkan ciri barang dengan foto asli sebelum diserahkan.
            </p>
            <a id="claimWaLink" href="#" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center justify-center space-x-1.5">
                <i class="fa-brands fa-whatsapp text-sm"></i>
                <span>Konfirmasi via WhatsApp Laundry</span>
            </a>
            <button type="button" onclick="closeClaimFormModal()" class="w-full py-2 rounded-xl border border-stone-200 text-stone-600 font-semibold text-xs">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- MODAL SCAN QR CODE -->
<div id="modalScanQR" class="fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4 hidden backdrop-blur-xs">
    <div class="bg-white w-full max-w-sm rounded-3xl p-5 shadow-2xl space-y-3.5 border border-stone-100">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2.5">
                <div class="w-9 h-9 bg-teal-50 text-teal-700 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-stone-800">Scan QR Nota Laundry</h3>
                    <p class="text-[11px] text-stone-500" id="qrScannerStatus">Menyiapkan kamera...</p>
                </div>
            </div>
            <button type="button" onclick="closeQrScanner()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-stone-500 flex items-center justify-center transition">
                <i class="fa-solid fa-times text-xs"></i>
            </button>
        </div>

        <div id="qrReader" class="w-full rounded-2xl overflow-hidden bg-slate-900 min-h-[240px]"></div>

        <div class="pt-1 space-y-2">
            <label class="w-full py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-stone-700 font-semibold text-xs flex items-center justify-center space-x-2 cursor-pointer transition">
                <i class="fa-solid fa-image"></i>
                <span>Atau Pilih Gambar QR dari Galeri</span>
                <input type="file" accept="image/*" class="hidden" onchange="scanQrFromFile(this)">
            </label>
            <button type="button" onclick="closeQrScanner()" class="w-full py-2 px-3 rounded-xl border border-stone-200 text-stone-600 font-semibold text-xs hover:bg-stone-50 transition">
                Tutup
            </button>
        </div>
    </div>
</div>

</body>
</html>
