@extends('admin.layout')

@php
    $cfg = $entityConfig ?? [
        'label' => 'Service',
        'plural' => 'Services',
        'routePrefix' => 'admin.services.pages',
        'urlPrefix' => '/services',
        'defaultHeroSubtitle' => 'PREMIER ADVISORY DISCIPLINE',
        'mainCmsRoute' => 'admin.services.index',
    ];
    $eLabel = $cfg['label'];
    $ePlural = $cfg['plural'];
    $eRoute = $cfg['routePrefix'];
    $eUrl = $cfg['urlPrefix'];
@endphp

@section('title', 'Dynamic ' . $eLabel . ' Pages')
@section('header_title', $ePlural . ' / Dynamic Detail Pages')

@section('content')
<div class="space-y-6">

    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)] sticky top-20 z-20">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-xs uppercase tracking-wider font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#E8DCC9]">{{ $ePlural }} Sub-Pages</span>
                <span class="text-xs text-[#8C877F] font-mono">{{ $eUrl }}/{slug}</span>
            </div>
            <h2 class="font-playfair text-xl font-normal text-[#1C1B1A] mt-1">Dynamic {{ $eLabel }} Detail Pages</h2>
        </div>

        <div class="flex items-center gap-3">
            @if(!empty($cfg['mainCmsRoute']))
                <a href="{{ route($cfg['mainCmsRoute'], $cfg['mainCmsRouteParams'] ?? []) }}" class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-[#8C877F]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Main {{ $eUrl }} CMS</span>
                </a>
            @endif

            <a href="{{ route($eRoute . '.create') }}" class="px-5 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition flex items-center gap-2 cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Create {{ $eLabel }} Page</span>
            </a>
        </div>
    </div>

    <!-- KPI / Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-[#8C877F] uppercase tracking-wider">Total {{ $eLabel }} Pages</p>
                <h3 class="text-2xl font-bold font-cinzel text-[#1C1B1A] mt-1">{{ $servicePages->count() }}</h3>
            </div>
            <div class="w-10 h-10 rounded-lg bg-[#FAF5EC] border border-[#EADBCA] flex items-center justify-center text-[#9E7B3B]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
        </div>

        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-[#8C877F] uppercase tracking-wider">Published &amp; Live</p>
                <h3 class="text-2xl font-bold font-cinzel text-emerald-700 mt-1">
                    {{ $servicePages->filter(fn($p) => strtolower($p->status) === 'published')->count() }}
                </h3>
            </div>
            <div class="w-10 h-10 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-[#8C877F] uppercase tracking-wider">Drafts</p>
                <h3 class="text-2xl font-bold font-cinzel text-amber-700 mt-1">
                    {{ $servicePages->filter(fn($p) => strtolower($p->status) !== 'published')->count() }}
                </h3>
            </div>
            <div class="w-10 h-10 rounded-lg bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="bg-white border border-[#E8E4DC] rounded-[10px] shadow-[0_2px_8px_rgba(0,0,0,0.02)] overflow-hidden">
        
        <div class="p-5 border-b border-[#E8E4DC] bg-[#FAF8F5] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-playfair text-lg font-normal text-[#1C1B1A]">{{ $eLabel }} Detail Pages List</h3>
                <p class="text-xs text-[#8C877F] mt-0.5">All standalone {{ strtolower($eLabel) }} landing pages with dedicated hero showcase &amp; rich content editor.</p>
            </div>
            <div class="flex items-center gap-2">
                <input
                    type="text"
                    id="serviceSearchInput"
                    onkeyup="filterServiceTable()"
                    placeholder="Search {{ strtolower($ePlural) }}..."
                    class="px-3.5 py-1.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] placeholder-gray-400 focus:outline-none focus:border-[#BFA16A] w-52"
                />
            </div>
        </div>

        @if($servicePages->isEmpty())
            <div class="p-12 text-center space-y-4">
                <div class="w-16 h-16 rounded-full bg-[#FAF5EC] border border-[#EADBCA] flex items-center justify-center mx-auto text-[#9E7B3B]">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div>
                    <h4 class="font-playfair text-lg text-[#1C1B1A]">No Dynamic {{ $eLabel }} Pages Yet</h4>
                    <p class="text-xs text-[#8C877F] max-w-md mx-auto mt-1">Create your first dynamic {{ strtolower($eLabel) }} detail page complete with custom Hero section, local machine image upload, and rich content editor.</p>
                </div>
                <div class="pt-2">
                    <a href="{{ route($eRoute . '.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Create First {{ $eLabel }} Page</span>
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="servicePagesTable">
                    <thead>
                        <tr class="border-b border-[#E8E4DC] bg-[#FAF8F5] text-[11px] font-semibold text-[#8C877F] uppercase tracking-wider">
                            <th class="py-3.5 px-5">Hero Showcase</th>
                            <th class="py-3.5 px-5">{{ $eLabel }} Title &amp; Details</th>
                            <th class="py-3.5 px-5">Live URL Route</th>
                            <th class="py-3.5 px-5">Status</th>
                            <th class="py-3.5 px-5">Last Edited</th>
                            <th class="py-3.5 px-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAE6DF] text-xs">
                        @foreach($servicePages as $svc)
                            @php
                                $heroBlock = $svc->blocks->firstWhere('type', 'ServiceHeroSection') 
                                    ?? $svc->blocks->firstWhere('section_key', 'serv-hero')
                                    ?? $svc->blocks->first();
                                $heroContent = $heroBlock ? ($heroBlock->content ?? []) : [];
                                $heroImg = $heroContent['image'] ?? ($heroContent['images'][0]['url'] ?? '/servicehero.png');
                                $cleanImg = ltrim($heroImg, '/');
                                $imgSrc = str_starts_with($heroImg, 'http') ? $heroImg : asset($cleanImg);
                                $isPublished = strtolower($svc->status) === 'published';
                            @endphp
                            <tr class="hover:bg-[#FAF8F5] transition group service-row">
                                <td class="py-4 px-5 w-24">
                                    <div class="w-20 h-13 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#F0EDE8] shadow-xs relative">
                                        <img src="{{ $imgSrc }}" alt="{{ $svc->title }}" class="w-full h-full object-cover object-center" onerror="this.src='{{ asset('servicehero.png') }}'">
                                    </div>
                                </td>

                                <td class="py-4 px-5">
                                    <div class="font-medium text-[#1C1B1A] text-sm group-hover:text-[#9E7B3B] transition">
                                        {{ $svc->page_name ?: $svc->title }}
                                    </div>
                                    <div class="text-[11px] text-[#8C877F] mt-0.5 truncate max-w-sm">
                                        {{ $heroContent['subtitle'] ?? ($cfg['defaultHeroSubtitle'] ?? 'PREMIER ADVISORY DISCIPLINE') }}
                                    </div>
                                </td>

                                <td class="py-4 px-5 font-mono text-[11.5px]">
                                    <a href="{{ url($eUrl . '/' . $svc->slug) }}" target="_blank" class="text-[#9E7B3B] hover:underline inline-flex items-center gap-1.5">
                                        <span>{{ $eUrl }}/{{ $svc->slug }}</span>
                                        <svg class="w-3 h-3 text-[#BFA16A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                </td>

                                <td class="py-4 px-5">
                                    @if($isPublished)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Published
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-5 text-[#8C877F] text-[11px] font-mono">
                                    {{ $svc->last_edited ?: ($svc->updated_at ? $svc->updated_at->format('Y-m-d H:i') : 'Recently') }}
                                </td>

                                <td class="py-4 px-5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ url($eUrl . '/' . $svc->slug) }}" target="_blank" title="View Live Page" class="p-1.5 rounded-[5px] text-[#8C877F] hover:text-[#1C1B1A] hover:bg-[#F0EDE8] transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>

                                        <a href="{{ route($eRoute . '.edit', $svc->id) }}" class="px-3 py-1.5 rounded-[5px] border border-[#DCD6CC] bg-white text-[#4B4845] hover:bg-[#FAF8F5] hover:border-[#BFA16A] hover:text-[#9E7B3B] font-medium text-xs transition inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            <span>Edit</span>
                                        </a>

                                        <form action="{{ route($eRoute . '.destroy', $svc->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this {{ strtolower($eLabel) }} page? This action cannot be undone.');" class="inline">
                                            @csrf
                                            <button type="submit" title="Delete {{ $eLabel }} Page" class="p-1.5 rounded-[5px] text-red-500 hover:text-red-700 hover:bg-red-50 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>

</div>

<script>
    function filterServiceTable() {
        const input = document.getElementById("serviceSearchInput");
        const filter = input.value.toLowerCase();
        const rows = document.querySelectorAll(".service-row");

        rows.forEach(function(row) {
            const text = row.innerText.toLowerCase();
            row.style.display = text.indexOf(filter) > -1 ? "" : "none";
        });
    }
</script>
@endsection
