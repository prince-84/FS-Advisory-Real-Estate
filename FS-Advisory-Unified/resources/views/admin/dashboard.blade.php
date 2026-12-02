@extends('admin.layout')

@section('title', 'Dashboard Overview')
@section('header_title', 'Executive Overview & CMS Control')

@section('content')
<div class="space-y-8 max-w-7xl">
    
    <!-- Welcome Header Banner (Luxury Light) -->
    <div class="bg-gradient-to-r from-[#FFFFFF] via-[#FAF8F5] to-[#F5EFE4] border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_12px_rgba(0,0,0,0.03)] flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-[#FAF5EC] border border-[#E8DCC9] text-[#9E7B3B] text-[11px] font-semibold tracking-wider uppercase mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-[#BFA16A]"></span>
                Unified SSR Architecture
            </div>
            <h1 class="font-playfair text-2xl sm:text-3xl font-normal text-[#1C1B1A]">Welcome to FS Advisory Portal</h1>
            <p class="text-xs sm:text-sm text-[#6F6B64] mt-1 max-w-2xl font-light">
                Directly manage your website pages, service blocks, market insights, and client strategy session inquiries in pure server-side rendered Blade.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.services.index') }}" class="px-4 py-2.5 rounded-[6px] text-white font-inter text-xs tracking-wider uppercase font-medium transition shadow-sm hover:opacity-95" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                Edit Services
            </a>
            <a href="{{ route('admin.insights.index') }}" class="px-4 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-[#1C1B1A] font-inter text-xs tracking-wider uppercase font-medium hover:bg-[#FAF8F5] transition shadow-2xs">
                Manage Insights
            </a>
        </div>
    </div>

    <!-- 4 KPI Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Active Pages -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex items-center justify-between transition hover:border-[#BFA16A]">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#8C877F] block">Active Pages</span>
                <span class="text-3xl font-bold font-inter text-[#1C1B1A] mt-1 block">{{ $totalPages }}</span>
                <span class="text-[11px] text-[#9E7B3B] mt-1 block font-medium">Configured in CMS</span>
            </div>
            <div class="w-12 h-12 rounded-[8px] bg-[#FAF5EC] text-[#9E7B3B] flex items-center justify-center border border-[#EADBCA]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
        </div>

        <!-- Card 2: Total Blocks -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex items-center justify-between transition hover:border-[#BFA16A]">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#8C877F] block">Content Blocks</span>
                <span class="text-3xl font-bold font-inter text-[#1C1B1A] mt-1 block">{{ $totalBlocks }}</span>
                <span class="text-[11px] text-[#8C877F] mt-1 block">Heroes, grids & cards</span>
            </div>
            <div class="w-12 h-12 rounded-[8px] bg-[#F5F7FA] text-blue-700 flex items-center justify-center border border-blue-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
            </div>
        </div>

        <!-- Card 3: Consultation Leads -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex items-center justify-between transition hover:border-[#BFA16A]">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#8C877F] block">Client Leads</span>
                <span class="text-3xl font-bold font-inter text-[#1C1B1A] mt-1 block">{{ $totalLeads }}</span>
                <span class="text-[11px] text-emerald-600 mt-1 block font-medium">Strategy sessions</span>
            </div>
            <div class="w-12 h-12 rounded-[8px] bg-emerald-50 text-emerald-700 flex items-center justify-center border border-emerald-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>

        <!-- Card 4: Architecture -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex items-center justify-between transition hover:border-[#BFA16A]">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#8C877F] block">Server Mode</span>
                <span class="text-xl font-bold font-inter text-[#1C1B1A] mt-2 block">Unified Blade</span>
                <span class="text-[11px] text-gray-500 mt-1 block">Zero Node / PM2</span>
            </div>
            <div class="w-12 h-12 rounded-[8px] bg-[#FAF8F5] text-[#9E7B3B] flex items-center justify-center border border-[#E8E4DC]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
        </div>
    </div>

    <!-- Quick Shortcuts Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <a href="{{ route('admin.services.index') }}" class="p-4 bg-white border border-[#E8E4DC] hover:border-[#BFA16A] rounded-[10px] transition group shadow-2xs">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-[#FAF5EC] text-[#9E7B3B] group-hover:bg-[#BFA16A] group-hover:text-white transition flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-[#1C1B1A]">Manage Services</h3>
                    <p class="text-[10px] text-[#8C877F]">6 disciplines & hero</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.insights.index') }}" class="p-4 bg-white border border-[#E8E4DC] hover:border-[#BFA16A] rounded-[10px] transition group shadow-2xs">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-[#FAF5EC] text-[#9E7B3B] group-hover:bg-[#BFA16A] group-hover:text-white transition flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-[#1C1B1A]">Market Insights</h3>
                    <p class="text-[10px] text-[#8C877F]">Articles & research</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.consultations.index') }}" class="p-4 bg-white border border-[#E8E4DC] hover:border-[#BFA16A] rounded-[10px] transition group shadow-2xs">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-[#FAF5EC] text-[#9E7B3B] group-hover:bg-[#BFA16A] group-hover:text-white transition flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-[#1C1B1A]">Client Leads</h3>
                    <p class="text-[10px] text-[#8C877F]">Review inquiries</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.settings.index') }}" class="p-4 bg-white border border-[#E8E4DC] hover:border-[#BFA16A] rounded-[10px] transition group shadow-2xs">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-[#FAF5EC] text-[#9E7B3B] group-hover:bg-[#BFA16A] group-hover:text-white transition flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-[#1C1B1A]">Site Settings</h3>
                    <p class="text-[10px] text-[#8C877F]">Phone, email & office</p>
                </div>
            </div>
        </a>
    </div>

    <!-- 2 Column Section: Recent Leads & Active Pages -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left 2 Cols: Recent Leads -->
        <div class="lg:col-span-2 bg-white border border-[#E8E4DC] rounded-[10px] shadow-[0_2px_8px_rgba(0,0,0,0.02)] overflow-hidden">
            <div class="p-5 border-b border-[#E8E4DC] flex items-center justify-between bg-[#FAF8F5]">
                <div>
                    <h2 class="text-sm font-semibold text-[#1C1B1A]">Recent Strategy Session Inquiries</h2>
                    <p class="text-[11px] text-[#8C877F] mt-0.5">Direct client submissions from Contact Us & Strategy forms</p>
                </div>
                <a href="{{ route('admin.consultations.index') }}" class="text-xs font-semibold text-[#9E7B3B] hover:underline">
                    View All &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-[#E8E4DC] bg-[#FAF8F5]/60 text-[11px] uppercase tracking-wider text-[#8C877F]">
                            <th class="p-4 font-medium">Client</th>
                            <th class="p-4 font-medium">Service / Subject</th>
                            <th class="p-4 font-medium">Status</th>
                            <th class="p-4 font-medium text-right">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8E4DC]">
                        @forelse ($recentLeads as $lead)
                            <tr class="hover:bg-[#FAF8F5] transition">
                                <td class="p-4">
                                    <div class="font-semibold text-[#1C1B1A]">{{ $lead->name }}</div>
                                    <div class="text-[11px] text-gray-500 font-mono">{{ $lead->email }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $lead->phone ?? '' }}</div>
                                </td>
                                <td class="p-4 text-[#4B4845]">
                                    <span class="inline-block px-2 py-0.5 rounded bg-gray-100 text-gray-700 font-medium text-[10px]">
                                        {{ $lead->service_type ?? 'Strategy Advisory' }}
                                    </span>
                                    @if($lead->notes)
                                        <div class="text-[11px] text-gray-500 mt-1 line-clamp-1 italic">{{ $lead->notes }}</div>
                                    @endif
                                </td>
                                <td class="p-4">
                                    @php
                                        $badgeStyles = [
                                            'Pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            'Contacted' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'Qualified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'Closed' => 'bg-gray-100 text-gray-700 border-gray-200',
                                        ];
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-semibold border {{ $badgeStyles[$lead->status] ?? 'bg-gray-100 text-gray-700 border-gray-200' }}">
                                        {{ $lead->status }}
                                    </span>
                                </td>
                                <td class="p-4 text-right text-gray-500 whitespace-nowrap">
                                    {{ $lead->created_at ? $lead->created_at->diffForHumans() : 'Recently' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-gray-500">
                                    <p class="text-xs">No client consultation inquiries recorded yet.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right 1 Col: Quick Pages List -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] shadow-[0_2px_8px_rgba(0,0,0,0.02)] overflow-hidden">
            <div class="p-5 border-b border-[#E8E4DC] flex items-center justify-between bg-[#FAF8F5]">
                <div>
                    <h2 class="text-sm font-semibold text-[#1C1B1A]">Active Core Pages</h2>
                    <p class="text-[11px] text-[#8C877F] mt-0.5">Instant block editing</p>
                </div>
                <a href="{{ route('admin.pages.index') }}" class="text-xs font-semibold text-[#9E7B3B] hover:underline">
                    All Pages &rarr;
                </a>
            </div>

            <div class="divide-y divide-[#E8E4DC] max-h-[480px] overflow-y-auto">
                @foreach ($pages->take(7) as $page)
                    <div class="p-4 flex items-center justify-between hover:bg-[#FAF8F5] transition">
                        <div class="min-w-0 pr-3">
                            <a href="{{ route('admin.pages.edit', $page->id) }}" class="font-semibold text-xs text-[#1C1B1A] hover:text-[#9E7B3B] truncate block">
                                {{ $page->title }}
                            </a>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-[10px] text-gray-500 font-mono">/{{ $page->slug ?: 'home' }}</span>
                                <span class="text-gray-300">&bull;</span>
                                <span class="text-[10px] text-[#9E7B3B] font-medium">{{ $page->blocks_count }} blocks</span>
                            </div>
                        </div>

                        <a href="{{ route('admin.pages.edit', $page->id) }}" class="px-2.5 py-1 text-[11px] font-medium text-[#1C1B1A] bg-white border border-[#DCD6CC] hover:border-[#BFA16A] rounded-[6px] transition flex-shrink-0">
                            Edit
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</div>
@endsection
