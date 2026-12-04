<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AISAT Payroll') }} — Sign in</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full bg-white text-slate-900 antialiased">
        <div class="min-h-screen flex">
            {{-- Institutional Brand Panel --}}
            <div class="hidden lg:flex lg:w-5/12 bg-indigo-900 text-white flex-col justify-between p-12 border-r border-indigo-800">
                <div>
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center p-1.5 shadow-sm">
                            <img src="{{ asset('images/logo.png') }}" alt="AISAT Logo" class="w-full h-full object-contain">
                        </div>
                        <span class="text-base font-semibold tracking-tight text-white">AISAT Payroll</span>
                    </a>
                </div>

                <div class="max-w-md space-y-6">
                    <h1 class="text-3xl font-semibold tracking-tight text-white leading-snug">
                        Campus attendance, leave tracking, and payroll in one workspace.
                    </h1>
                    <p class="text-sm text-indigo-200 leading-relaxed">
                        Sign in to manage faculty and staff records, review daily terminal logs, or view your payslips and attendance history.
                    </p>

                    <ul class="space-y-3 pt-4 border-t border-indigo-800 text-sm text-indigo-100">
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-indigo-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>QR terminal check-in and schedule tracking</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-indigo-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Semimonthly payroll with statutory deductions</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-indigo-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Leave requests and attendance dispute resolution</span>
                        </li>
                    </ul>
                </div>

                <div class="text-xs text-indigo-300">
                    AISAT College Dasmariñas · Personnel &amp; Payroll System
                </div>
            </div>

            {{-- Auth Form Area --}}
            <div class="w-full lg:w-7/12 flex flex-col justify-between p-6 sm:p-12 lg:p-16 bg-white">
                <div class="flex items-center justify-between">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Back to home
                    </a>

                    <div class="lg:hidden flex items-center gap-2">
                        <img src="{{ asset('images/logo.png') }}" alt="AISAT Logo" class="w-7 h-7 object-contain">
                        <span class="text-sm font-semibold text-slate-900">AISAT Payroll</span>
                    </div>
                </div>

                <div class="w-full max-w-sm mx-auto my-auto py-10">
                    {{ $slot }}
                </div>

                <div class="text-center lg:text-left text-xs text-slate-400">
                    Need access? Contact AISAT Human Resources or IT Administration.
                </div>
            </div>
        </div>
    </body>
</html>
