@extends('admin.layout')

@section('title', 'Dynamic Insights & Articles')
@section('header_title', 'Insights / Market Reports & Articles')

@section('content')
<div class="space-y-6">

    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)] sticky top-20 z-20">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-xs uppercase tracking-wider font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#E8DCC9]">Insights CMS</span>
                <span class="text-xs text-[#8C877F] font-mono">/insights/{slug}</span>
            </div>
            <h2 class="font-playfair text-xl font-normal text-[#1C1B1A] mt-1">Dynamic Market Articles &amp; Reports</h2>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.insights.index') }}" class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition flex items-center gap-1.5" title="Edit Main /insights Landing Page">
                <svg class="w-3.5 h-3.5 text-[#8C877F]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Main /insights Hub</span>
            </a>

            <a href="{{ route('admin.insights.pages.create') }}" class="px-5 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition flex items-center gap-2 cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Create New Article</span>
            </a>
        </div>
    </div>

    <!-- KPI / Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-[#8C877F] uppercase tracking-wider">Total Articles &amp; Reports</p>
                <h3 class="text-2xl font-bold font-cinzel text-[#1C1B1A] mt-1">{{ $insightPages->count() }}</h3>
            </div>
            <div class="w-10 h-10 rounded-lg bg-[#FAF5EC] border border-[#EADBCA] flex items-center justify-center text-[#9E7B3B]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </div>
        </div>

        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-[#8C877F] uppercase tracking-wider">Published &amp; Live</p>
                <h3 class="text-2xl font-bold font-cinzel text-emerald-700 mt-1">
                    {{ $insightPages->filter(fn($p) => strtolower($p->status) === 'published')->count() }}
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
                    {{ $insightPages->filter(fn($p) => strtolower($p->status) !== 'published')->count() }}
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
                <h3 class="font-playfair text-lg font-normal text-[#1C1B1A]">Articles &amp; Market Reports Directory</h3>
                <p class="text-xs text-[#8C877F] mt-0.5">Standalone dynamic insight pages with rich WYSIWYG body, hero image upload, and search engine metadata.</p>
            </div>
            <div class="flex items-center gap-2">
                <input
                    type="text"
                    id="insightSearchInput"
                    onkeyup="filterInsightTable()"
                    placeholder="Search articles..."
                    class="px-3.5 py-1.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] placeholder-gray-400 focus:outline-none focus:border-[#BFA16A] w-56"
                />
            </div>
        </div>

        @if($insightPages->isEmpty())
            <div class="p-12 text-center space-y-4">
                <div class="w-16 h-16 rounded-full bg-[#FAF5EC] border border-[#EADBCA] flex items-center justify-center mx-auto text-[#9E7B3B]">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
                <div>
                    <h4 class="font-playfair text-lg text-[#1C1B1A]">No Dynamic Articles Yet</h4>
                    <p class="text-xs text-[#8C877F] max-w-md mx-auto mt-1">Publish comprehensive real estate analysis, investment guides, and community spotlights with custom Hero section, local image upload, and rich WYSIWYG editor.</p>
                </div>
                <div class="pt-2">
                    <a href="{{ route('admin.insights.pages.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Create First Article</span>
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="insightPagesTable">
                    <thead>
                        <tr class="border-b border-[#E8E4DC] bg-[#FAF8F5] text-[11px] font-semibold text-[#8C877F] uppercase tracking-wider">
                            <th class="py-3.5 px-5">Hero Image</th>
                            <th class="py-3.5 px-5">Article Title &amp; Category</th>
                            <th class="py-3.5 px-5">Live URL Route</th>
                            <th class="py-3.5 px-5">Author &amp; Read Time</th>
                            <th class="py-3.5 px-5">Status</th>
                            <th class="py-3.5 px-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAE6DF] text-xs">
                        @foreach($insightPages as $art)
                            @php
                                $heroBlock = $art->blocks->firstWhere('type', 'InsightHeroSection') 
                                    ?? $art->blocks->firstWhere('section_key', 'ins-hero')
                                    ?? $art->blocks->first();
                                $heroContent = $heroBlock ? ($heroBlock->content ?? []) : [];
                                $heroImg = $heroContent['image'] ?? ($heroContent['images'][0]['url'] ?? '/insight_hero.png');
                                $cleanImg = ltrim($heroImg, '/');
                                $imgSrc = str_starts_with($heroImg, 'http') ? $heroImg : asset($cleanImg);
                                $category = $heroContent['category'] ?? ($heroContent['subtitle'] ?? 'MARKET INSIGHT');
                                $isPublished = strtolower($art->status) === 'published';
                            @endphp
                            <tr class="hover:bg-[#FAF8F5] transition group insight-row">
                                <td class="py-4 px-5 w-24">
                                    <div class="w-20 h-13 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#F0EDE8] shadow-xs relative">
                                        <img src="{{ $imgSrc }}" alt="{{ $art->title }}" class="w-full h-full object-cover object-center" onerror="this.src='{{ asset('insight_hero.png') }}'">
                                    </div>
                                </td>

                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-[10px] font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA] uppercase tracking-wider">
                                            {{ $category }}
                                        </span>
                                    </div>
                                    <div class="font-medium text-[#1C1B1A] text-sm group-hover:text-[#9E7B3B] transition">
                                        {{ $art->page_name ?: $art->title }}
                                    </div>
                                    <div class="text-[11px] text-[#8C877F] mt-0.5 line-clamp-1 max-w-sm">
                                        {{ $heroContent['body'] ?? 'In-depth real estate advisory research report.' }}
                                    </div>
                                </td>

                                <td class="py-4 px-5 font-mono text-[11.5px]">
                                    <a href="{{ url('/insights/' . $art->slug) }}" target="_blank" class="text-[#9E7B3B] hover:underline inline-flex items-center gap-1.5">
                                        <span>/insights/{{ $art->slug }}</span>
                                        <svg class="w-3 h-3 text-[#BFA16A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                </td>

                                <td class="py-4 px-5">
                                    <div class="text-[#1C1B1A] font-medium">{{ $art->author ?: 'FS Advisory Core' }}</div>
                                    <div class="text-[10.5px] text-[#8C877F] mt-0.5">{{ $heroContent['read_time'] ?? '5 MIN READ' }} &bull; {{ $heroContent['published_date'] ?? $art->created_at->format('M Y') }}</div>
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

                                <td class="py-4 px-5 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ url('/insights/' . $art->slug) }}" target="_blank" class="p-1.5 rounded-[6px] border border-[#DCD6CC] bg-white text-[#4B4845] hover:text-[#9E7B3B] hover:border-[#BFA16A] transition" title="View Live Article">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>

                                        <a href="{{ route('admin.insights.pages.edit', $art->id) }}" class="px-3 py-1.5 rounded-[6px] text-white text-xs font-medium transition shadow-xs flex items-center gap-1" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            <span>Edit</span>
                                        </a>

                                        <button type="button" onclick="confirmDeleteInsight('{{ $art->id }}', '{{ addslashes($art->title) }}')" class="p-1.5 rounded-[6px] border border-red-200 bg-red-50 text-red-600 hover:bg-red-100 transition cursor-pointer" title="Delete Article">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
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

<!-- Delete Confirmation Modal Form -->
<form id="deleteInsightForm" method="POST" action="" class="hidden">
    @csrf
</form>

<script>
    function confirmDeleteInsight(id, title) {
        if (confirm(`Are you sure you want to permanently delete the article "${title}"?`)) {
            const form = document.getElementById('deleteInsightForm');
            form.action = `/admin/insights/pages/${id}/delete`;
            form.submit();
        }
    }

    function filterInsightTable() {
        const input = document.getElementById('insightSearchInput');
        const filter = input.value.toLowerCase();
        const rows = document.querySelectorAll('.insight-row');

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    }
</script>
@endsection
