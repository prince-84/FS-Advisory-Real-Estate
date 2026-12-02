@extends('admin.layout')

@section('title', 'Pages')
@section('header_title', 'Pages')

@section('content')
<div class="space-y-6">

    <!-- Top Summary Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
        <div>
            <h2 class="font-playfair text-xl font-normal text-[#1C1B1A]">Platform Pages</h2>
            <p class="text-xs text-[#6F6B64] mt-1 font-light">Manage page content, sections, SEO meta tags, and structured schemas across all live routes.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-[#6F6B64] bg-[#FAF8F5] px-3.5 py-1.5 rounded-[6px] border border-[#E8E4DC]">
                Total Pages: <strong class="text-[#1C1B1A] font-semibold">{{ $pages->count() }}</strong>
            </span>
            <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-[6px] text-white font-medium text-xs shadow-xs transition hover:opacity-95 cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Add New Page</span>
            </a>
        </div>
    </div>

    <!-- Pages Table Card -->
    <div class="bg-white border border-[#E8E4DC] rounded-[10px] overflow-hidden shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
        <div class="p-4 border-b border-[#E8E4DC] bg-[#FAF8F5] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#8C877F]">Core &amp; Custom Pages</span>
            </div>
            <div class="text-xs text-gray-500 font-mono">
                Pure Blade SSR • Zero-PM2
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse min-w-[780px]">
                <thead class="bg-[#FAF8F5]/80 text-[11px] font-semibold text-[#8C877F] uppercase tracking-wider border-b border-[#E8E4DC]">
                    <tr>
                        <th class="px-6 py-4">Page Name</th>
                        <th class="px-6 py-4">URL Route</th>
                        <th class="px-6 py-4">Sections / Blocks</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8E4DC]">
                    @foreach($pages as $page)
                        <tr class="hover:bg-[#FAF8F5] transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-sm text-[#1C1B1A]">{{ $page->page_name ?? $page->title }}</span>
                                    @if($page->is_fixed)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-[#FAF5EC] text-[#9E7B3B] border border-[#EADBCA]">Fixed</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">Dynamic</span>
                                    @endif
                                </div>
                                <span class="text-[11px] text-[#8C877F] font-mono mt-0.5 block">ID: {{ $page->id }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ url($page->slug === 'home' ? '/' : '/' . $page->slug) }}" target="_blank" class="text-xs font-mono text-[#9E7B3B] hover:underline inline-flex items-center gap-1.5 group">
                                    <span>/{{ $page->slug === 'home' ? '' : $page->slug }}</span>
                                    <svg class="w-3 h-3 text-[#BFA16A] opacity-70 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] font-semibold text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                                    {{ $page->blocks_count }} Content Blocks
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ url($page->slug === 'home' ? '/' : '/' . $page->slug) }}" target="_blank" class="px-3 py-1.5 rounded-[6px] border border-[#DCD6CC] bg-white text-[#4B4845] hover:text-[#1C1B1A] hover:bg-[#FAF8F5] transition text-xs font-medium inline-flex items-center gap-1">
                                    <span>Preview</span>
                                </a>
                                <a href="{{ route('admin.pages.edit', $page->id) }}" class="px-3.5 py-1.5 rounded-[6px] text-white font-medium text-xs shadow-xs transition hover:opacity-95 inline-flex items-center gap-1" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                                    <span>Edit Blocks</span>
                                </a>
                                @if(!$page->is_fixed)
                                    <form action="{{ route('admin.pages.destroy', $page->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to permanently delete \'{{ addslashes($page->page_name ?? $page->title) }}\'? This action cannot be undone.');">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-[6px] border border-red-200 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition text-xs font-medium cursor-pointer inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Delete</span>
                                        </button>
                                    </form>
                                @else
                                    <button type="button" disabled title="Core fixed pages cannot be deleted" class="px-3 py-1.5 rounded-[6px] border border-[#E8E4DC] bg-[#FAF8F5] text-gray-300 text-xs font-medium cursor-not-allowed inline-flex items-center gap-1 opacity-60">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>Delete</span>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
