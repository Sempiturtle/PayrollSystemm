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
