@extends('layouts.app')

@section('content')
@include('admin.partials.sidebar')

<div class="lg:ml-64 min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- Top Command Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200/80">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 ring-4 ring-amber-500/20"></span>
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Guest Engagement & CRM</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Newsletter Subscribers</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Manage subscribed guest email lists, opt-in source attribution, and export mailing lists</p>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.subscribers.export') }}" 
                   class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition-all shadow-xs flex items-center gap-2">
                    <i class="fas fa-file-csv text-amber-400"></i>
                    <span>Export CSV</span>
                </a>
            </div>
        </div>

        @if(session('status'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-2xs">
                <i class="fas fa-check-circle text-emerald-500"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-2xs">
                <i class="fas fa-exclamation-circle text-rose-500"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Stats Overview Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center text-lg flex-shrink-0">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Total Subscribers</span>
                    <div class="text-2xl font-black text-slate-900">{{ number_format($stats['total']) }}</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center text-lg flex-shrink-0">
                    <i class="fas fa-user-check"></i>
                </div>
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Active Audience</span>
                    <div class="text-2xl font-black text-emerald-600">{{ number_format($stats['active']) }}</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center text-lg flex-shrink-0">
                    <i class="fas fa-user-times"></i>
                </div>
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Unsubscribed</span>
                    <div class="text-2xl font-black text-slate-500">{{ number_format($stats['unsubscribed']) }}</div>
                </div>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5">
            <form method="GET" action="{{ route('admin.subscribers.index') }}" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[220px]">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Search Email</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search subscriber email..." class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white">
                </div>
                <div class="w-40">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status</label>
                    <select name="status" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900 bg-white font-medium">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="unsubscribed" {{ request('status') == 'unsubscribed' ? 'selected' : '' }}>Unsubscribed</option>
                    </select>
                </div>
                <div class="w-40">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Capture Source</label>
                    <select name="source" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900 bg-white font-medium">
                        <option value="">All Sources</option>
                        @foreach($sources as $source)
                            <option value="{{ $source }}" {{ request('source') == $source ? 'selected' : '' }}>{{ ucfirst($source) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-all shadow-xs flex items-center gap-1.5">
                    <i class="fas fa-filter"></i>
                    <span>Apply Filter</span>
                </button>
                <a href="{{ route('admin.subscribers.index') }}" class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 text-xs font-bold transition-colors">
                    Reset
                </a>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <form id="bulk-form" method="POST" action="{{ route('admin.subscribers.bulk-delete') }}">
                @csrf
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                        <thead class="bg-slate-50/70 font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-3.5 w-10">
                                    <input type="checkbox" id="select-all" class="rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                                </th>
                                <th class="px-6 py-3.5">Subscriber Email</th>
                                <th class="px-6 py-3.5">Source</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5">Subscribed Date</th>
                                <th class="px-6 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($subscribers as $subscriber)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-3.5">
                                    <input type="checkbox" name="ids[]" value="{{ $subscriber->id }}" class="subscriber-checkbox rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                                </td>
                                <td class="px-6 py-3.5">
                                    <div class="font-bold text-slate-900 text-sm">{{ $subscriber->email }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">IP: {{ $subscriber->ip_address ?? 'Direct' }}</div>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg bg-slate-100 text-slate-700">
                                        {{ ucfirst($subscriber->source ?: 'Website') }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5">
                                    @if($subscriber->status === 'active')
                                        <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">Active</span>
                                    @else
                                        <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg bg-slate-100 text-slate-500 border border-slate-200">Unsubscribed</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-slate-500">
                                    {{ $subscriber->subscribed_at?->format('M d, Y • H:i') }}
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <button type="button" 
                                            onclick="if(confirm('Delete {{ $subscriber->email }}?')) { document.getElementById('delete-sub-{{ $subscriber->id }}').submit(); }"
                                            class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-rose-100 text-slate-600 hover:text-rose-700 inline-flex items-center justify-center transition-colors">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    No subscribers found matching your filter criteria.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>

            @foreach($subscribers as $subscriber)
                <form id="delete-sub-{{ $subscriber->id }}" action="{{ route('admin.subscribers.destroy', $subscriber) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach

            <!-- Bulk Actions & Pagination Footer -->
            <div class="bg-slate-50/80 px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-slate-100">
                <button type="button" onclick="bulkDelete()" class="px-4 py-2 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-xs font-bold transition shadow-2xs flex items-center gap-1.5">
                    <i class="fas fa-trash"></i>
                    <span>Delete Selected</span>
                </button>
                <div>
                    {{ $subscribers->appends(request()->query())->links() }}
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    document.getElementById('select-all')?.addEventListener('change', function() {
        document.querySelectorAll('.subscriber-checkbox').forEach(cb => cb.checked = this.checked);
    });

    function bulkDelete() {
        const checked = document.querySelectorAll('.subscriber-checkbox:checked');
        if (checked.length === 0) {
            alert('Please select at least one subscriber to delete.');
            return;
        }
        if (confirm(`Delete ${checked.length} selected subscriber(s)?`)) {
            document.getElementById('bulk-form').submit();
        }
    }
</script>
@endsection
