<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMONAT - Monitoring Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body x-data="{ sidebarOpen: window.innerWidth >= 768 }"
    class="bg-slate-100 h-screen flex font-sans antialiased overflow-x-hidden">

    @include('layouts.partials.sidebar')

    <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 overflow-y-auto">

        @include('layouts.partials.navbar')

        <!-- Title Section -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-800">
                    Monitoring Kualitas Air (Admin)
                </h2>
                <p class="text-slate-500 text-sm sm:text-base mt-1">
                    Pantau kondisi grafik parametrik air seluruh perangkat mitra budidaya.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Dropdown Pilih Semua Perangkat -->
                @if($devices->count() > 0)
                    <form method="GET" action="{{ route('monitoring') }}">
                        <input type="hidden" name="range" value="{{ $range }}">
                        <select name="device_id" onchange="this.form.submit()"
                            class="border border-slate-200 bg-white rounded-lg text-xs font-semibold px-3 py-2 text-slate-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                            @foreach($devices as $dev)
                                <option value="{{ $dev->id }}" {{ $selectedDevice?->id == $dev->id ? 'selected' : '' }}>
                                    {{ $dev->device_code }} ({{ $dev->device_label }}) — Pemilik: {{ $dev->user->name ?? 'Belum di-assign' }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif

                @if($selectedDevice && $selectedDevice->status)
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg text-xs font-semibold w-fit">
                        <span class="relative flex h-2.5 w-2.5 shrink-0">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                        </span>
                        Sensor Terhubung ({{ $selectedDevice->device_code }})
                    </div>
                @else
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-200 text-slate-600 rounded-lg text-xs font-semibold w-fit">
                        <span class="h-2.5 w-2.5 rounded-full bg-slate-500"></span>
                        Perangkat Nonaktif
                    </div>
                @endif
            </div>
        </div>

        @if(!$selectedDevice)
            <div class="bg-amber-50 border border-amber-200 text-amber-800 p-4 rounded-2xl text-sm">
                Belum ada perangkat terdaftar di sistem.
            </div>
        @else
            <!-- Card Parameter Air -->
            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-slate-100 mb-4 sm:mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-3 mb-4">
                    <div>
                        <h3 class="font-bold text-slate-800 text-base sm:text-lg">
                            Kondisi Air Kolam — {{ $selectedDevice->device_label }} ({{ $selectedDevice->lokasi ?? 'Tanpa Lokasi' }})
                        </h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Pemilik: <span class="font-semibold text-slate-700">{{ $selectedDevice->user->name ?? 'Belum di-assign' }}</span>
                        </p>
                    </div>

                    <span class="text-xs text-slate-400 shrink-0">
                        Update terakhir: {{ $currentStatus ? $currentStatus->waktu_baca->format('d M Y, H:i') . ' WIB' : 'Belum ada data' }}
                    </span>
                </div>

                @php
                    $badgeStyles = [
                        'Normal'  => ['bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200/60', 'dot' => 'bg-emerald-500'],
                        'Waspada' => ['bg' => 'bg-amber-50 text-amber-700 border-amber-200/60', 'dot' => 'bg-amber-500'],
                        'Darurat' => ['bg' => 'bg-rose-50 text-rose-700 border-rose-200/60', 'dot' => 'bg-rose-500'],
                    ];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Card 1: Suhu -->
                    <div class="bg-slate-50/80 border border-slate-200/60 rounded-xl p-4 flex flex-col justify-between hover:border-blue-200 hover:shadow-sm transition">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Suhu Air</span>
                            <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-900 flex items-center justify-center">
                                <i class="fa-solid fa-temperature-three-quarters text-sm"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-3xl font-extrabold text-slate-800 tracking-tight mb-2">
                                {{ $currentStatus ? $currentStatus->suhu_air : '--' }}
                                <span class="text-lg font-semibold text-slate-500">°C</span>
                            </p>
                            @if($currentStatus)
                                @php $st = $currentStatus->status_suhu; @endphp
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-medium {{ $badgeStyles[$st]['bg'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $badgeStyles[$st]['dot'] }}"></span>
                                    {{ $st }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Card 2: pH -->
                    <div class="bg-slate-50/80 border border-slate-200/60 rounded-xl p-4 flex flex-col justify-between hover:border-blue-200 hover:shadow-sm transition">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tingkat pH</span>
                            <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-900 flex items-center justify-center">
                                <i class="fa-solid fa-droplet text-sm"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-3xl font-extrabold text-slate-800 tracking-tight mb-2">
                                {{ $currentStatus ? $currentStatus->ph_air : '--' }}
                            </p>
                            @if($currentStatus)
                                @php $st = $currentStatus->status_ph; @endphp
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-medium {{ $badgeStyles[$st]['bg'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $badgeStyles[$st]['dot'] }}"></span>
                                    {{ $st }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Card 3: TDS Air -->
                    <div class="bg-slate-50/80 border border-slate-200/60 rounded-xl p-4 flex flex-col justify-between hover:border-blue-200 hover:shadow-sm transition">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">TDS Air</span>
                            <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-900 flex items-center justify-center">
                                <i class="fa-solid fa-water text-sm"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-3xl font-extrabold text-slate-800 tracking-tight mb-2">
                                {{ $currentStatus ? $currentStatus->tds_air : '--' }}
                                <span class="text-lg font-semibold text-slate-500">ppm</span>
                            </p>
                            @if($currentStatus)
                                @php $st = $currentStatus->status_tds; @endphp
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-medium {{ $badgeStyles[$st]['bg'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $badgeStyles[$st]['dot'] }}"></span>
                                    {{ $st }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Grafik Utama -->
            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-slate-100 mb-4 sm:mb-6">
                <div class="flex flex-col xl:flex-row xl:justify-between xl:items-center mb-6 gap-4">
                    <div>
                        <h3 class="font-bold text-slate-800 text-base sm:text-lg">Grafik Tren Parameter Air</h3>
                        <p class="text-xs text-slate-500 mt-1">Perubahan nilai parameter air berdasarkan waktu.</p>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center gap-3 w-full xl:w-auto">
                        <select id="parameterFilter" class="w-full sm:w-auto border border-slate-200 rounded-lg text-sm px-3 py-1.5 text-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                            <option value="all">Semua Parameter</option>
                            <option value="0">Suhu (°C)</option>
                            <option value="1">pH Air</option>
                            <option value="2">TDS Air (ppm)</option>
                        </select>

                        <div class="flex w-full sm:w-auto bg-slate-100 p-1 rounded-lg text-xs font-semibold text-slate-600">
                            <a href="{{ route('monitoring', ['device_id' => $selectedDevice->id, 'range' => '1hari']) }}"
                               class="flex-1 sm:flex-none text-center px-3 py-1 rounded-md whitespace-nowrap {{ $range === '1hari' ? 'bg-white shadow-sm text-blue-900' : 'hover:text-slate-900' }}">
                                1 Hari
                            </a>
                            <a href="{{ route('monitoring', ['device_id' => $selectedDevice->id, 'range' => '1minggu']) }}"
                               class="flex-1 sm:flex-none text-center px-3 py-1 rounded-md whitespace-nowrap {{ $range === '1minggu' ? 'bg-white shadow-sm text-blue-900' : 'hover:text-slate-900' }}">
                                1 Minggu
                            </a>
                            <a href="{{ route('monitoring', ['device_id' => $selectedDevice->id, 'range' => '1bulan']) }}"
                               class="flex-1 sm:flex-none text-center px-3 py-1 rounded-md whitespace-nowrap {{ $range === '1bulan' ? 'bg-white shadow-sm text-blue-900' : 'hover:text-slate-900' }}">
                                1 Bulan
                            </a>
                        </div>
                    </div>
                </div>

                <div class="h-64 sm:h-80 w-full relative">
                    <canvas id="monitoringChart"></canvas>
                </div>
            </div>

            <!-- Tabel Riwayat Data Log Sensor -->
            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-slate-100">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-4">
                    <div>
                        <h3 class="font-bold text-slate-800 text-base sm:text-lg">Riwayat Pembacaan Sensor</h3>
                        <p class="text-xs text-slate-500 mt-1">Data hasil pembacaan sensor yang tersimpan.</p>
                    </div>

                    <a href="{{ route('monitoring.export', ['device_id' => $selectedDevice->id]) }}"
                       class="text-xs font-semibold text-blue-900 hover:underline flex items-center gap-1 w-fit">
                        <i class="fa-solid fa-download"></i>
                        Unduh Data Log
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600 min-w-[600px]">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold border-b border-slate-100">
                            <tr>
                                <th class="py-3 px-4">Waktu</th>
                                <th class="py-3 px-4">Suhu (°C)</th>
                                <th class="py-3 px-4">Tingkat pH</th>
                                <th class="py-3 px-4">TDS (ppm)</th>
                                <th class="py-3 px-4">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($historyLogs as $log)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-3 px-4 font-medium text-slate-800 whitespace-nowrap">
                                        {{ $log->waktu_baca->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">{{ $log->suhu_air }} °C</td>
                                    <td class="py-3 px-4">{{ $log->ph_air }}</td>
                                    <td class="py-3 px-4 whitespace-nowrap">{{ $log->tds_air }} ppm</td>
                                    <td class="py-3 px-4">
                                        @if($log->status == 'Normal')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200">Normal</span>
                                        @elseif($log->status == 'Waspada')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-600 border border-amber-200">Waspada</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-600 border border-rose-200">Darurat</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 px-4 text-center text-slate-400">
                                        Belum ada data riwayat sensor pada rentang waktu ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const chartData = @json($chartData);
            const canvas = document.getElementById('monitoringChart');
            if (!canvas) return;

            const ctx = canvas.getContext('2d');
            const monitoringChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [
                        {
                            label: 'Suhu (°C)',
                            data: chartData.suhu,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.05)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'pH Air',
                            data: chartData.ph,
                            borderColor: '#f59e0b',
                            backgroundColor: 'transparent',
                            tension: 0.4
                        },
                        {
                            label: 'TDS Air (ppm)',
                            data: chartData.tds,
                            borderColor: '#f43f5e',
                            backgroundColor: 'transparent',
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { usePointStyle: true, boxWidth: 8 }
                        }
                    },
                    scales: {
                        y: { grid: { color: '#f1f5f9' } },
                        x: { grid: { display: false } }
                    }
                }
            });

            document.getElementById('parameterFilter').addEventListener('change', function() {
                const val = this.value;
                monitoringChart.data.datasets.forEach((dataset, index) => {
                    dataset.hidden = (val !== 'all' && parseInt(val) !== index);
                });
                monitoringChart.update();
            });
        });
    </script>
</body>
</html>