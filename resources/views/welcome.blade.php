<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AISAT Payroll — Personnel, Attendance & Payroll System</title>
    <meta name="description" content="Attendance tracking, leave management, and statutory payroll processing for AISAT College Dasmariñas.">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-900 antialiased selection:bg-indigo-600/10 selection:text-indigo-900">

    {{-- Top Navigation --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-sm border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="AISAT College Logo" class="w-8 h-8 object-contain">
                <span class="text-sm font-semibold tracking-tight text-slate-900">AISAT Payroll</span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="#workflows" class="hover:text-slate-900 transition-colors">Workflows</a>
                <a href="#cycle" class="hover:text-slate-900 transition-colors">Pay cycle</a>
                <a href="#compliance" class="hover:text-slate-900 transition-colors">Compliance</a>
            </nav>

            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" id="nav-cta-dashboard" class="btn-action-indigo">
                            Open dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" id="nav-cta-login" class="btn-action-indigo">
                            Sign in
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <main>
        {{-- Hero Section --}}
        <section class="border-b border-slate-200 bg-slate-50/60">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
                <div class="max-w-3xl">
                    <p class="text-xs font-semibold text-indigo-600 mb-3">AISAT College Dasmariñas</p>
                    <h1 class="text-4xl sm:text-5xl font-semibold tracking-tight text-slate-900 leading-[1.1] text-balance">
                        Attendance and payroll for campus faculty and staff.
                    </h1>
                    <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        Record daily time-in and time-out at the terminal, review leave and attendance discrepancies, and process semimonthly payroll with statutory deductions in one system.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" id="hero-cta-primary" class="btn-action-indigo px-5 py-2.5">
                                    Open dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" id="hero-cta-primary" class="btn-action-indigo px-5 py-2.5">
                                    Sign in to portal
                                </a>
                            @endauth
                        @endif
                        <a href="#workflows" class="btn-action-secondary px-5 py-2.5">
                            Explore modules
                        </a>
                    </div>
                </div>

                {{-- Real Product UI Preview Frame --}}
                <div class="mt-14 bg-white border border-slate-200 rounded-xl shadow-elevated overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-semibold text-slate-900">Payroll Run · Semimonthly Cutoff</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Ready for review
                            </span>
                        </div>
                        <div class="text-xs text-slate-500 tabular-nums">
                            Period: 1st – 15th · Campus Terminal Synced
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 border-b border-slate-200">
                        <div class="p-5">
                            <div class="text-xs font-medium text-slate-500">Gross payroll</div>
                            <div class="mt-1 text-2xl font-semibold text-slate-900 tabular-nums">₱1,248,600.00</div>
                            <div class="mt-1 text-xs text-slate-500">76 active personnel</div>
                        </div>
                        <div class="p-5">
                            <div class="text-xs font-medium text-slate-500">Statutory deductions</div>
                            <div class="mt-1 text-2xl font-semibold text-slate-900 tabular-nums">₱142,380.50</div>
                            <div class="mt-1 text-xs text-slate-500">SSS, PhilHealth, Pag-IBIG, Tax</div>
                        </div>
                        <div class="p-5">
                            <div class="text-xs font-medium text-slate-500">Net disbursement</div>
                            <div class="mt-1 text-2xl font-semibold text-indigo-600 tabular-nums">₱1,106,219.50</div>
                            <div class="mt-1 text-xs text-slate-500">Verified against attendance logs</div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/70 border-b border-slate-200">
                                    <th class="px-5 py-3 text-xs font-semibold text-slate-500">Personnel</th>
                                    <th class="px-5 py-3 text-xs font-semibold text-slate-500">Department</th>
                                    <th class="px-5 py-3 text-xs font-semibold text-slate-500">Attendance</th>
                                    <th class="px-5 py-3 text-xs font-semibold text-slate-500 text-right">Gross pay</th>
                                    <th class="px-5 py-3 text-xs font-semibold text-slate-500 text-right">Net pay</th>
                                    <th class="px-5 py-3 text-xs font-semibold text-slate-500 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                <tr>
                                    <td class="px-5 py-3 font-medium text-slate-900">M. Santos</td>
                                    <td class="px-5 py-3 text-slate-600">College Faculty</td>
                                    <td class="px-5 py-3 text-slate-600 tabular-nums">11 / 11 days</td>
                                    <td class="px-5 py-3 text-slate-700 text-right tabular-nums">₱18,500.00</td>
                                    <td class="px-5 py-3 font-medium text-slate-900 text-right tabular-nums">₱16,420.00</td>
                                    <td class="px-5 py-3 text-right">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700">Verified</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-5 py-3 font-medium text-slate-900">R. Dela Cruz</td>
                                    <td class="px-5 py-3 text-slate-600">Administration</td>
                                    <td class="px-5 py-3 text-slate-600 tabular-nums">10 / 11 days</td>
                                    <td class="px-5 py-3 text-slate-700 text-right tabular-nums">₱16,000.00</td>
                                    <td class="px-5 py-3 font-medium text-slate-900 text-right tabular-nums">₱14,185.00</td>
                                    <td class="px-5 py-3 text-right">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-50 text-amber-700">1 leave approved</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-5 py-3 font-medium text-slate-900">J. Villanueva</td>
                                    <td class="px-5 py-3 text-slate-600">IT &amp; Operations</td>
                                    <td class="px-5 py-3 text-slate-600 tabular-nums">11 / 11 days</td>
                                    <td class="px-5 py-3 text-slate-700 text-right tabular-nums">₱21,000.00</td>
                                    <td class="px-5 py-3 font-medium text-slate-900 text-right tabular-nums">₱18,540.00</td>
                                    <td class="px-5 py-3 text-right">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700">Verified</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        {{-- Core Workflows --}}
        <section id="workflows" class="py-16 lg:py-24 border-b border-slate-200">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl mb-12">
                    <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">
                        Built for daily operations and payroll cutoffs
                    </h2>
                    <p class="mt-3 text-base text-slate-600">
                        Every module shares one employee record, eliminating manual spreadsheet reconciliation between attendance logs and payslips.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-slate-200 border border-slate-200 rounded-xl bg-white">
                    <div class="p-6 lg:p-8">
                        <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center mb-5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        </div>
                        <h3 class="text-base font-semibold text-slate-900">Terminal attendance</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                            Employees check in and out using QR identity badges. Late arrivals, undertime, and missed logs are flagged against each person's assigned shift schedule.
                        </p>
                    </div>

                    <div class="p-6 lg:p-8">
                        <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center mb-5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="text-base font-semibold text-slate-900">Payroll calculation</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                            Compute regular hours, overtime, holiday rates, and statutory contributions (SSS, PhilHealth, Pag-IBIG, withholding tax) in draft before finalizing disbursement.
                        </p>
                    </div>

                    <div class="p-6 lg:p-8">
                        <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center mb-5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <h3 class="text-base font-semibold text-slate-900">Disputes &amp; audit trail</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                            Faculty and staff can submit leave requests or attendance correction disputes from their portal. Every approval and payroll edit is recorded in security audit logs.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Pay Cycle Sequence --}}
        <section id="cycle" class="py-16 lg:py-24 bg-slate-50/60 border-b border-slate-200">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl mb-12">
                    <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">
                        From daily check-in to finalized payslip
                    </h2>
                    <p class="mt-3 text-base text-slate-600">
                        A four-step cutoff workflow designed to catch anomalies before payroll is locked.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white border border-slate-200 rounded-xl p-6">
                        <div class="text-xs font-semibold text-indigo-600 tabular-nums mb-3">01</div>
                        <h3 class="text-sm font-semibold text-slate-900">Capture attendance</h3>
                        <p class="mt-2 text-sm text-slate-600">Terminal scans log exact arrival and departure timestamps against assigned campus schedules.</p>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-xl p-6">
                        <div class="text-xs font-semibold text-indigo-600 tabular-nums mb-3">02</div>
                        <h3 class="text-sm font-semibold text-slate-900">Resolve exceptions</h3>
                        <p class="mt-2 text-sm text-slate-600">Review pending leave filings, academic holidays, and employee time-correction requests.</p>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-xl p-6">
                        <div class="text-xs font-semibold text-indigo-600 tabular-nums mb-3">03</div>
                        <h3 class="text-sm font-semibold text-slate-900">Verify draft payroll</h3>
                        <p class="mt-2 text-sm text-slate-600">Inspect gross pay, tardiness deductions, and government contributions for each employee.</p>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-xl p-6">
                        <div class="text-xs font-semibold text-indigo-600 tabular-nums mb-3">04</div>
                        <h3 class="text-sm font-semibold text-slate-900">Finalize &amp; publish</h3>
                        <p class="mt-2 text-sm text-slate-600">Lock the payroll period and make itemized PDF payslips and YTD summaries available.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Compliance & Access CTA --}}
        <section id="compliance" class="py-16 lg:py-20">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-indigo-600 rounded-2xl px-6 py-10 sm:px-12 sm:py-14 flex flex-col md:flex-row md:items-center justify-between gap-8">
                    <div class="max-w-xl">
                        <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-white">
                            Access the AISAT Payroll portal
                        </h2>
                        <p class="mt-3 text-sm sm:text-base text-indigo-100 leading-relaxed">
                            Administrators, HR staff, and faculty members sign in with their institutional account or Google Workspace credentials.
                        </p>
                    </div>
                    <div class="shrink-0">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" id="cta-final-dashboard" class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-white text-indigo-700 font-semibold text-sm hover:bg-indigo-50 transition-colors">
                                    Open dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" id="cta-final-login" class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-white text-indigo-700 font-semibold text-sm hover:bg-indigo-50 transition-colors">
                                    Sign in to account
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo.png') }}" alt="AISAT Logo" class="w-5 h-5 object-contain">
                <span>AISAT College Dasmariñas · Payroll &amp; Personnel System</span>
            </div>
            <div class="flex items-center gap-6">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="hover:text-slate-900 transition-colors">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-slate-900 transition-colors">Sign in</a>
                    @endauth
                @endif
            </div>
        </div>
    </footer>

</body>
</html>
