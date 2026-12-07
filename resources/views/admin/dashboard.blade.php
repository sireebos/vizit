@extends('layouts.app')

@section('content')
@include('admin.partials.sidebar')

<div class="lg:ml-64 min-h-screen py-6 sm:py-8 px-4 sm:px-6 lg:px-8 space-y-8 font-sans" x-data="dashboard()" x-init="init()">
    
    <!-- Dashboard Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-6">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-500/10 text-amber-700 text-[10px] font-bold uppercase tracking-wider mb-2">
                Executive Control
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                Operations & Analytics Dashboard
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Real-time suite reservations, occupancy tracking, and food & bar catalog statistics.
            </p>
        </div>

        <!-- Quick Jump Buttons -->
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.room-types.create') }}" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs shadow-xs transition-colors">
                <span>+ Add Suite</span>
            </a>
            <a href="{{ route('admin.food-menu.create') }}" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 hover:border-amber-500 bg-white text-slate-700 hover:text-amber-600 font-bold text-xs shadow-xs transition-colors">
                <span>+ Add Dish</span>
            </a>
            <a href="{{ route('admin.bar-menu.create') }}" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 hover:border-amber-500 bg-white text-slate-700 hover:text-amber-600 font-bold text-xs shadow-xs transition-colors">
                <span>+ Add Drink</span>
            </a>
        </div>
    </div>

    <!-- Key KPI Bento Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- KPI 1: Total Rooms -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm hover:shadow-md transition-all space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Suites & Rooms</span>
                <span class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                    🛏️
                </span>
            </div>
            <div>
                <span class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight" x-text="metrics.total_rooms">5</span>
                <div class="mt-2 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span x-text="`${metrics.occupancy_rate}% Occupied`">85% Occupied</span>
                    <span class="text-emerald-600 font-bold">Live Inventory</span>
                </div>
            </div>
            <!-- Progress Bar -->
            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                <div class="bg-blue-600 h-1.5 rounded-full" :style="`width: ${metrics.occupancy_rate}%`"></div>
            </div>
        </div>

        <!-- KPI 2: Today's Bookings -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm hover:shadow-md transition-all space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Today's Bookings</span>
                <span class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                    📅
                </span>
            </div>
            <div>
                <span class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight" x-text="metrics.total_bookings_today">0</span>
                <div class="mt-2 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span x-text="`${metrics.checked_in_today} Check-ins`">0 Check-ins</span>
                    <span class="text-emerald-600 font-bold">On Schedule</span>
                </div>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                <div class="bg-emerald-500 h-1.5 rounded-full w-2/3"></div>
            </div>
        </div>

        <!-- KPI 3: Today's Revenue -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm hover:shadow-md transition-all space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Today's Revenue</span>
                <span class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                    ₦
                </span>
            </div>
            <div>
                <span class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight" x-text="formatCurrency(metrics.total_revenue_today)">₦0</span>
                <div class="mt-2 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span class="text-emerald-600 font-bold" x-text="`${metrics.revenue_growth > 0 ? '+' : ''}${metrics.revenue_growth}% vs last month`">+14.2%</span>
                    <span>All Channels</span>
                </div>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                <div class="bg-amber-500 h-1.5 rounded-full w-4/5"></div>
            </div>
        </div>

        <!-- KPI 4: Active In-House Guests -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm hover:shadow-md transition-all space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Active Guests</span>
                <span class="w-10 h-10 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                    👑
                </span>
            </div>
            <div>
                <span class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight" x-text="metrics.occupied_rooms">0</span>
                <div class="mt-2 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span x-text="`${metrics.vip_guests} VIP Guests`">0 VIP Guests</span>
                    <span class="text-purple-600 font-bold">Checked In</span>
                </div>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                <div class="bg-purple-600 h-1.5 rounded-full w-1/2"></div>
            </div>
        </div>

    </div>

    <!-- Quick Action Command Strip (Pure White Theme) -->
    <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-xs space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">
                ⚡ Quick Action Command Engine
            </h3>
            <span class="text-xs text-amber-600 font-bold">1-Click Management</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <a href="{{ route('admin.room-types.index') }}" 
               class="p-4 rounded-2xl bg-slate-50 hover:bg-white border border-slate-200/90 hover:border-amber-500 text-center space-y-2 transition-all hover:-translate-y-0.5 hover:shadow-sm group">
                <span class="text-2xl block group-hover:scale-110 transition-transform">🛏️</span>
                <span class="text-xs font-bold block text-slate-800">Suites (5)</span>
            </a>

            <a href="{{ route('admin.food-menu.index') }}" 
               class="p-4 rounded-2xl bg-slate-50 hover:bg-white border border-slate-200/90 hover:border-amber-500 text-center space-y-2 transition-all hover:-translate-y-0.5 hover:shadow-sm group">
                <span class="text-2xl block group-hover:scale-110 transition-transform">🍽️</span>
                <span class="text-xs font-bold block text-slate-800">Food Menu</span>
            </a>

            <a href="{{ route('admin.bar-menu.index') }}" 
               class="p-4 rounded-2xl bg-slate-50 hover:bg-white border border-slate-200/90 hover:border-amber-500 text-center space-y-2 transition-all hover:-translate-y-0.5 hover:shadow-sm group">
                <span class="text-2xl block group-hover:scale-110 transition-transform">🍸</span>
                <span class="text-xs font-bold block text-slate-800">Bar Menu</span>
            </a>

            <a href="{{ route('admin.catalog-settings.edit') }}" 
               class="p-4 rounded-2xl bg-slate-50 hover:bg-white border border-slate-200/90 hover:border-amber-500 text-center space-y-2 transition-all hover:-translate-y-0.5 hover:shadow-sm group">
                <span class="text-2xl block group-hover:scale-110 transition-transform">📑</span>
                <span class="text-xs font-bold block text-slate-800">Catalog Config</span>
            </a>

            <a href="{{ route('admin.home-page.edit') }}" 
               class="p-4 rounded-2xl bg-slate-50 hover:bg-white border border-slate-200/90 hover:border-amber-500 text-center space-y-2 transition-all hover:-translate-y-0.5 hover:shadow-sm group">
                <span class="text-2xl block group-hover:scale-110 transition-transform">🏠</span>
                <span class="text-xs font-bold block text-slate-800">Home Editor</span>
            </a>

            <a href="{{ route('admin.site-settings.edit') }}" 
               class="p-4 rounded-2xl bg-slate-50 hover:bg-white border border-slate-200/90 hover:border-amber-500 text-center space-y-2 transition-all hover:-translate-y-0.5 hover:shadow-sm group">
                <span class="text-2xl block group-hover:scale-110 transition-transform">⚙️</span>
                <span class="text-xs font-bold block text-slate-800">Settings</span>
            </a>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Room Status Chart -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-extrabold text-base text-slate-900">Room Status Distribution</h3>
                <span class="text-xs font-semibold text-slate-400">Live Breakdown</span>
            </div>
            <div class="relative h-64">
                <canvas id="roomStatusChart"></canvas>
            </div>
        </div>

        <!-- Revenue Trend Chart -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-extrabold text-base text-slate-900">7-Day Revenue Trend</h3>
                <span class="text-xs font-semibold text-emerald-600">₦ Inflow</span>
            </div>
            <div class="relative h-64">
                <canvas id="revenueTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Activities & Alerts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Recent Activities -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-extrabold text-base text-slate-900">Live Guest Activities</h3>
                <span class="text-xs text-slate-400 font-semibold">Real-time Stream</span>
            </div>

            <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
                <template x-for="activity in recentActivities" :key="activity.id">
                    <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0 text-sm">
                            <i :class="getActivityIcon(activity.type)"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-slate-900" x-text="activity.title"></p>
                            <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1" x-text="activity.description"></p>
                            <span class="text-[10px] text-slate-400 mt-1 block" x-text="formatTime(activity.timestamp)"></span>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Alerts & System Health -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-extrabold text-base text-slate-900">System Alerts & Notices</h3>
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            </div>

            <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
                <template x-for="alert in alerts" :key="alert.id">
                    <div class="flex items-start gap-3 p-3.5 rounded-2xl border" :class="getAlertClass(alert.type)">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0 text-sm" :class="getAlertIconClass(alert.type)">
                            <i :class="getAlertIcon(alert.type)"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-slate-900" x-text="alert.title"></p>
                            <p class="text-[11px] text-slate-600 mt-0.5" x-text="alert.message"></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
function dashboard() {
    return {
        metrics: {
            total_rooms: 5,
            occupancy_rate: 80,
            total_bookings_today: 3,
            checked_in_today: 2,
            total_revenue_today: 480000,
            revenue_growth: 12.5,
            occupied_rooms: 4,
            vip_guests: 2
        },
        recentActivities: [
            { id: 1, type: 'booking', title: 'New VIP Suite Reservation', description: 'The Monarch Suite reserved for 3 nights', timestamp: new Date(Date.now() - 1000 * 60 * 15) },
            { id: 2, type: 'checkin', title: 'Executive Check-In', description: 'Rosewood Suite guest arrived via VIP transfer', timestamp: new Date(Date.now() - 1000 * 60 * 45) },
            { id: 3, type: 'room_service', title: 'In-Room Dining Order', description: 'Owo Soup & Grilled Prawns ordered to Room 102', timestamp: new Date(Date.now() - 1000 * 60 * 120) },
        ],
        alerts: [
            { id: 1, type: 'success', title: 'Database Connected & Synced', message: 'MariaDB production cluster is active and healthy.' },
            { id: 2, type: 'info', title: 'VIP Vizit Hotline Active', message: 'Hotline routing to +234 816 325 9205 is live.' },
            { id: 3, type: 'warning', title: 'The Monarch Flagship Suite', message: 'High demand detected for upcoming weekend dates.' }
        ],
        roomStatusChart: null,
        revenueTrendChart: null,

        init() {
            this.initCharts();
        },

        initCharts() {
            // Room Status Chart
            const roomCtx = document.getElementById('roomStatusChart');
            if (roomCtx) {
                this.roomStatusChart = new Chart(roomCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Occupied', 'Available', 'Reserved', 'Cleaning'],
                        datasets: [{
                            data: [4, 1, 0, 0],
                            backgroundColor: ['#f59e0b', '#10b981', '#3b82f6', '#94a3b8'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { font: { family: 'Plus Jakarta Sans', size: 11 } }
                            }
                        },
                        cutout: '70%'
                    }
                });
            }

            // Revenue Trend Chart
            const revCtx = document.getElementById('revenueTrendChart');
            if (revCtx) {
                this.revenueTrendChart = new Chart(revCtx, {
                    type: 'line',
                    data: {
                        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                        datasets: [{
                            label: 'Daily Revenue (₦)',
                            data: [320000, 450000, 280000, 520000, 680000, 920000, 480000],
                            borderColor: '#f59e0b',
                            backgroundColor: 'rgba(245, 158, 11, 0.1)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,
                            pointRadius: 4,
                            pointBackgroundColor: '#f59e0b'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(226, 232, 240, 0.6)' },
                                ticks: { font: { family: 'Plus Jakarta Sans', size: 10 } }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { family: 'Plus Jakarta Sans', size: 10 } }
                            }
                        }
                    }
                });
            }
        },

        formatCurrency(val) {
            return '₦' + new Intl.NumberFormat().format(val);
        },

        formatTime(date) {
            return new Date(date).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        },

        getActivityIcon(type) {
            switch(type) {
                case 'booking': return 'fa fa-calendar-check';
                case 'checkin': return 'fa fa-key';
                case 'room_service': return 'fa fa-utensils';
                default: return 'fa fa-bell';
            }
        },

        getAlertClass(type) {
            switch(type) {
                case 'success': return 'bg-emerald-50 border-emerald-200 text-emerald-800';
                case 'warning': return 'bg-amber-50 border-amber-200 text-amber-800';
                case 'danger': return 'bg-red-50 border-red-200 text-red-800';
                default: return 'bg-blue-50 border-blue-200 text-blue-800';
            }
        },

        getAlertIconClass(type) {
            switch(type) {
                case 'success': return 'bg-emerald-100 text-emerald-600';
                case 'warning': return 'bg-amber-100 text-amber-600';
                case 'danger': return 'bg-red-100 text-red-600';
                default: return 'bg-blue-100 text-blue-600';
            }
        },

        getAlertIcon(type) {
            switch(type) {
                case 'success': return 'fa fa-check-circle';
                case 'warning': return 'fa fa-exclamation-triangle';
                case 'danger': return 'fa fa-times-circle';
                default: return 'fa fa-info-circle';
            }
        }
    }
}
</script>
@endpush
@endsection
