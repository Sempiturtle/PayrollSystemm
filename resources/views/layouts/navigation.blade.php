@php
    $navContent = function () {
        ob_start();
@endphp
        {{-- Overview --}}
        <div class="space-y-1">
            <div class="px-3 py-1.5 text-xs font-medium text-slate-400">Overview</div>
            <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="home">
                Dashboard
            </x-sidebar-link>
        </div>

        {{-- Management / Personal --}}
        <div class="space-y-1">
            @if(Auth::user()->isStaffOrAdmin())
                <div class="px-3 py-1.5 text-xs font-medium text-slate-400">Management</div>

                <x-sidebar-link :href="route('employees.index')" :active="request()->routeIs('employees.*')" icon="users">
                    Personnel Directory
                </x-sidebar-link>

                <x-sidebar-link :href="route('attendance.index')" :active="request()->routeIs('attendance.*')" icon="attendance">
                    Attendance Log
                </x-sidebar-link>

                <x-sidebar-link :href="route('schedules.index')" :active="request()->routeIs('schedules.*')" icon="calendar">
                    Schedules
                </x-sidebar-link>

                <x-sidebar-link :href="route('payrolls.index')" :active="request()->routeIs('payrolls.*')" icon="currency">
                    Payroll Runs
                </x-sidebar-link>

                <div class="pt-4"></div>
                <div class="px-3 py-1.5 text-xs font-medium text-slate-400">Requests &amp; Calendar</div>

                <x-sidebar-link :href="route('leaves.index')" :active="request()->routeIs('leaves.*')" icon="calendar">
                    Leave Requests
                </x-sidebar-link>

                <x-sidebar-link :href="route('holidays.index')" :active="request()->routeIs('holidays.*')" icon="calendar">
                    Academic Calendar
                </x-sidebar-link>

                <x-sidebar-link :href="route('admin.discrepancies.index')" :active="request()->routeIs('admin.discrepancies.*')" icon="alert">
                    Correction Requests
                </x-sidebar-link>
            @else
                <div class="px-3 py-1.5 text-xs font-medium text-slate-400">Workspace</div>
                <x-sidebar-link :href="route('attendance.history')" :active="request()->routeIs('attendance.history')" icon="calendar">
                    Attendance History
                </x-sidebar-link>
                <x-sidebar-link :href="route('performance.index')" :active="request()->routeIs('performance.index')" icon="chart">
                    Performance
                </x-sidebar-link>
                <x-sidebar-link :href="route('payrolls.index')" :active="request()->routeIs('payrolls.index')" icon="currency">
                    My Payslips
                </x-sidebar-link>
                <x-sidebar-link :href="route('fiscal.index')" :active="request()->routeIs('fiscal.index')" icon="document">
                    Fiscal Summary (YTD)
                </x-sidebar-link>
                <x-sidebar-link :href="route('leaves.index')" :active="request()->routeIs('leaves.*')" icon="calendar">
                    Leave Management
                </x-sidebar-link>
                <x-sidebar-link :href="route('discrepancies.mine')" :active="request()->routeIs('discrepancies.mine')" icon="alert">
                    My Disputes
                </x-sidebar-link>
                <x-sidebar-link :href="route('profile.records')" :active="request()->routeIs('profile.records')" icon="user">
                    My Profile
                </x-sidebar-link>
            @endif
        </div>

        @if(Auth::user()->isStaffOrAdmin())
            <div class="space-y-1">
                <div class="px-3 py-1.5 text-xs font-medium text-slate-400">Administration</div>
                <x-sidebar-link :href="route('attendance.scanner')" :active="request()->routeIs('attendance.scanner')" icon="scanner">
                    Terminal Scanner
                </x-sidebar-link>
                @if(Auth::user()->isAdmin())
                    <x-sidebar-link :href="route('admins.index')" :active="request()->routeIs('admins.*')" icon="users">
                        Manage Admins
                    </x-sidebar-link>
                    <x-sidebar-link :href="route('audit-logs.index')" :active="request()->routeIs('audit-logs.*')" icon="document">
                        Audit Logs
                    </x-sidebar-link>
                    <x-sidebar-link :href="route('settings.index')" :active="request()->routeIs('settings.*')" icon="settings">
                        System Settings
                    </x-sidebar-link>
                @endif
            </div>
        @endif
@php
        return ob_get_clean();
    };
    $renderedLinks = $navContent();
@endphp

<!-- Desktop Sidebar -->
<nav x-show="sidebarOpen" x-cloak
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="-translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="-translate-x-full"
     class="sidebar-refined w-64 h-screen hidden lg:flex lg:flex-col fixed left-0 top-0 z-40">

    <!-- Sidebar Header -->
    <div class="h-16 px-5 border-b border-slate-200 flex items-center gap-3 shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('images/logo.png') }}" alt="AISAT Logo" class="w-7 h-7 object-contain">
            <span class="text-sm font-semibold text-slate-900 tracking-tight">AISAT Payroll</span>
        </a>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 p-3 space-y-5 overflow-y-auto sidebar-scrollbar">
        {!! $renderedLinks !!}
    </div>

    <!-- Sidebar Footer -->
    <div class="p-3 border-t border-slate-200 mt-auto">
        <div class="flex items-center gap-3 p-2.5 rounded-lg bg-slate-50 border border-slate-200/80">
            <div class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-semibold flex-shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-xs font-semibold text-slate-900 truncate">{{ Auth::user()->name }}</div>
                <div class="text-xs text-slate-500 capitalize truncate">{{ Auth::user()->role }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="flex-shrink-0">
                @csrf
                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-md transition-colors" title="Sign out">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </button>
            </form>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar Overlay -->
<nav x-show="mobileSidebar" x-cloak class="fixed inset-0 z-50 lg:hidden">
    <div x-show="mobileSidebar" @click="mobileSidebar = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm"></div>

    <div x-show="mobileSidebar"
         x-transition:enter="transition ease-out duration-200 transform"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-150 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full"
         class="fixed left-0 top-0 w-72 max-w-[calc(100%-3rem)] h-[100dvh] bg-white flex flex-col shadow-elevated z-50 border-r border-slate-200">

        <div class="h-16 px-5 border-b border-slate-200 flex justify-between items-center shrink-0">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo.png') }}" alt="AISAT Logo" class="w-7 h-7 object-contain">
                <span class="text-sm font-semibold text-slate-900 tracking-tight">AISAT Payroll</span>
            </div>
            <button @click="mobileSidebar = false" type="button" aria-label="Close navigation" class="p-2 text-slate-400 hover:text-slate-600 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="flex-1 p-3 space-y-5 overflow-y-auto">
            {!! $renderedLinks !!}
        </div>

        <div class="p-4 border-t border-slate-200 mt-auto space-y-3">
            <div class="flex items-center gap-3 p-2.5 rounded-lg bg-slate-50 border border-slate-200/80">
                <div class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-semibold flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-semibold text-slate-900 truncate">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-slate-500 capitalize truncate">{{ Auth::user()->role }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-rose-600 hover:bg-rose-50 rounded-lg border border-rose-200 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Sign out
                </button>
            </form>
        </div>
    </div>
</nav>
