<x-app-layout>
    <x-slot name="header">
        <span class="font-semibold text-slate-900">Dashboard</span>
    </x-slot>

    <div class="space-y-6">
        <!-- Dashboard Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900 tracking-tight">Dashboard</h1>
                <p class="text-sm text-slate-500 mt-1">Welcome back, {{ Auth::user()->name }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Campus Time Clock -->
                <div class="flex items-center gap-3 px-3.5 py-2 bg-white rounded-lg border border-slate-200 shadow-soft">
                    <div>
                        <div class="text-xs text-slate-500 leading-tight">Campus time (Manila)</div>
                        <div class="text-sm font-semibold text-slate-900 tabular-nums leading-tight mt-0.5">
                            <span x-data="{ time: '' }" x-init="setInterval(() => {
                                time = new Date().toLocaleTimeString('en-US', { timeZone: 'Asia/Manila', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false })
                            }, 1000)" x-text="time || '--:--:--'"></span>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                @if(Auth::user()->isStaffOrAdmin())
                    <a href="{{ route('attendance.scanner') }}" class="btn-action-indigo">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        Terminal scanner
                    </a>
                @endif
            </div>
        </div>

        @if($todayHoliday)
            <div class="bg-indigo-50/70 p-4 rounded-xl flex items-center justify-between border border-indigo-200">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-indigo-600 flex items-center justify-center text-white shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-indigo-700">Academic holiday</div>
                        <div class="text-sm font-semibold text-slate-900">{{ $todayHoliday->name }} <span class="text-slate-500 font-normal">({{ $todayHoliday->type }})</span></div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Summary KPI Cards --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            {{-- Card 1: Payroll Cost & Cycles --}}
            <div class="card-modern p-5 flex flex-col justify-between min-h-[200px]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Estimated payroll</span>
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"></path></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="text-2xl font-semibold text-slate-900 tracking-tight tabular-nums">₱{{ number_format(($totalEmployees * 16400.50), 2) }}</div>
                    <div class="text-xs text-slate-500 mt-1 tabular-nums">
                        {{ $statStats->finalized_count }} finalized · {{ $statStats->draft_count }} draft cycles
                    </div>
                </div>
                <div class="mt-4 flex-1 flex items-end">
                    <div id="costBarChart" class="w-full h-14"></div>
                </div>
            </div>

            {{-- Card 2: Daily Presence & Leaves --}}
            <div class="card-modern p-5 flex flex-col justify-between min-h-[200px]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Daily presence</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="text-2xl font-semibold text-slate-900 tracking-tight tabular-nums">{{ $totalEmployees > 0 ? round(($presentToday / $totalEmployees) * 100) : 0 }}%</div>
                    <div class="text-xs text-slate-500 mt-1 tabular-nums">
                        {{ $pendingLeaves }} pending leave request(s)
                    </div>
                </div>
                <div class="mt-4 flex-1 flex items-end">
                    <div id="presenceBarChart" class="w-full h-14"></div>
                </div>
            </div>

            {{-- Card 3: Active Personnel --}}
            <div class="card-modern p-5 flex flex-col justify-between min-h-[200px]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Active personnel</span>
                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="text-2xl font-semibold text-slate-900 tracking-tight tabular-nums">{{ $totalEmployees }} active</div>
                    <div class="text-xs text-slate-500 mt-1 tabular-nums">
                        {{ $presentToday }} checked in today
                    </div>
                </div>
                <div class="mt-4 flex-1 flex items-end">
                    <div id="attendanceTrendChart" class="w-full h-14"></div>
                </div>
            </div>
        </div>

        {{-- Mid-section Dashboard Details --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            {{-- Left 2 Columns: Recent Logs & Hourly Pulse --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="card-modern overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                        <h2 class="text-sm font-semibold text-slate-900">Recent terminal activity</h2>
                        <a href="{{ route('attendance.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">View all</a>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse($recentLogs->take(5) as $log)
                            <div class="px-5 py-3.5 flex items-center justify-between hover:bg-slate-50/70 transition-colors">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-700 flex items-center justify-center font-semibold text-xs shrink-0">
                                        {{ strtoupper(substr($log->user->name, 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-slate-900 truncate">{{ $log->user->name }}</div>
                                        <div class="text-xs text-slate-500 capitalize">Terminal check-in · {{ $log->user->role }}</div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-4 shrink-0">
                                    <span class="badge-modern {{ $log->status == 'On-time' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $log->status }}
                                    </span>
                                    <span class="text-xs font-medium text-slate-500 tabular-nums">
                                        {{ \Carbon\Carbon::parse($log->time_in)->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center text-sm text-slate-500">
                                No terminal logs recorded today.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Hourly Activity Chart -->
                <div class="card-modern p-5">
                    <div class="mb-4">
                        <h2 class="text-sm font-semibold text-slate-900">Hourly check-in volume</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Terminal authentications across the 24-hour cycle</p>
                    </div>
                    <div id="pulseChart" class="w-full"></div>
                </div>
            </div>

            {{-- Right Column: Attendance Breakdown & Campus Overview --}}
            <div class="space-y-6">
                <!-- Attendance Distribution -->
                <div class="card-modern p-5 flex flex-col justify-between">
                    <h2 class="text-sm font-semibold text-slate-900 mb-2">Attendance breakdown</h2>
                    <div id="attendanceDonut" class="flex justify-center my-2"></div>
                    <div class="grid grid-cols-3 gap-2 border-t border-slate-100 pt-4 text-center">
                        <div>
                            <div class="text-base font-semibold text-slate-900 tabular-nums">{{ $presentToday }}</div>
                            <div class="text-xs text-slate-500">Present</div>
                        </div>
                        <div>
                            <div class="text-base font-semibold text-slate-900 tabular-nums">{{ $lateToday }}</div>
                            <div class="text-xs text-slate-500">Late</div>
                        </div>
                        <div>
                            <div class="text-base font-semibold text-slate-900 tabular-nums">{{ $absentToday }}</div>
                            <div class="text-xs text-slate-500">Absent</div>
                        </div>
                    </div>
                </div>

                <!-- Streaks & Capacity -->
                <div class="card-modern p-5 space-y-5">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900 mb-3">On-time streaks</h3>
                        <div class="space-y-2">
                            @forelse($performerStats->take(3) as $performer)
                                <div class="flex items-center justify-between py-1.5 text-sm">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-7 h-7 rounded-md bg-slate-100 text-slate-700 flex items-center justify-center font-semibold text-xs shrink-0">
                                            {{ strtoupper(substr($performer->user->name, 0, 1)) }}
                                        </div>
                                        <span class="font-medium text-slate-800 truncate">{{ $performer->user->name }}</span>
                                    </div>
                                    <span class="text-xs font-medium text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md tabular-nums shrink-0">{{ $performer->count }} days</span>
                                </div>
                            @empty
                                <div class="py-2 text-xs text-slate-500">No streak data available.</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-4">
                        <h3 class="text-sm font-semibold text-slate-900 mb-3">Campus headcount</h3>
                        <div class="grid grid-cols-2 gap-2.5">
                            @foreach($deptStats as $role => $count)
                                <div class="p-3 rounded-lg bg-slate-50 border border-slate-200/70 flex items-center justify-between">
                                    <span class="text-xs text-slate-600 capitalize">{{ $role }}</span>
                                    <span class="text-sm font-semibold text-slate-900 tabular-nums">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sparklineCommon = {
                chart: {
                    sparkline: { enabled: true },
                    animations: { enabled: true, easing: 'easeinout', speed: 500 }
                },
                plotOptions: {
                    bar: { borderRadius: 2, columnWidth: '55%' }
                },
                dataLabels: { enabled: false },
                tooltip: { enabled: false }
            };

            new ApexCharts(document.querySelector("#costBarChart"), {
                ...sparklineCommon,
                chart: { ...sparklineCommon.chart, type: 'bar', height: 56 },
                series: [{ name: 'Disbursements', data: [35, 45, 30, 60, 50, 75, 40, 95, 80, 55, 65, 85] }],
                colors: ['#1f2ba5']
            }).render();

            new ApexCharts(document.querySelector("#presenceBarChart"), {
                ...sparklineCommon,
                chart: { ...sparklineCommon.chart, type: 'bar', height: 56 },
                series: [{ name: 'Presence Rate', data: [50, 48, 55, 42, 60, 85, 45, 52, 49, 58, 62, 50] }],
                colors: ['#10b981']
            }).render();

            new ApexCharts(document.querySelector("#attendanceTrendChart"), {
                ...sparklineCommon,
                chart: { ...sparklineCommon.chart, type: 'area', height: 56 },
                series: [{ name: 'Attendance', data: [15, 25, 20, 35, 28, 42, 38, 55, 45, 65, 75, 90] }],
                stroke: { curve: 'smooth', width: 2, colors: ['#1f2ba5'] },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.16,
                        opacityTo: 0,
                        stops: [0, 100]
                    }
                },
                colors: ['#1f2ba5']
            }).render();

            new ApexCharts(document.querySelector("#attendanceDonut"), {
                chart: { type: 'donut', height: 180, fontFamily: 'Inter, sans-serif' },
                dataLabels: { enabled: false },
                stroke: { width: 0 },
                legend: { show: false },
                series: [{{ $presentToday }}, {{ $lateToday }}, {{ $absentToday }}],
                labels: ['On-time', 'Late', 'Absent'],
                colors: ['#10b981', '#f59e0b', '#f43f5e'],
                plotOptions: {
                    pie: {
                        donut: {
                            size: '78%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Presence',
                                    formatter: () => '{{ $totalEmployees > 0 ? round(($presentToday/$totalEmployees)*100) : 0 }}%',
                                    style: { fontSize: '12px', fontWeight: 600, color: '#0f172a' }
                                }
                            }
                        }
                    }
                }
            }).render();

            new ApexCharts(document.querySelector("#pulseChart"), {
                chart: {
                    type: 'area',
                    height: 210,
                    toolbar: { show: false },
                    fontFamily: 'Inter, sans-serif'
                },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 2, colors: ['#1f2ba5'] },
                series: [{ name: 'Check-ins', data: @json($hourlyActivities) }],
                fill: {
                    type: 'gradient',
                    gradient: { shadeIntensity: 1, opacityFrom: 0.16, opacityTo: 0, stops: [0, 95] }
                },
                colors: ['#1f2ba5'],
                grid: {
                    borderColor: '#f1f5f9',
                    strokeDashArray: 4,
                    padding: { left: 8, right: 8, top: 0, bottom: 0 }
                },
                xaxis: {
                    categories: Array.from({length: 24}, (_, i) => i + ':00'),
                    labels: { style: { colors: '#64748b', fontSize: '11px' } },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: { style: { colors: '#64748b', fontSize: '11px' } }
                }
            }).render();
        });
    </script>
</x-app-layout>
