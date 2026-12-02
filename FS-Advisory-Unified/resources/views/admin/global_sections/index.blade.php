@extends('admin.layout')

@section('title', 'Global Sections Library')
@section('header_title', 'Sections / Global Website Sections Library')

@section('content')
<div class="space-y-6">

    <!-- Top Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)] sticky top-20 z-20">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-xs uppercase tracking-wider font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#E8DCC9]">Reusable Sections</span>
                <span class="text-xs text-[#8C877F] font-mono">Dynamic Page Builder</span>
            </div>
            <h2 class="font-playfair text-xl font-normal text-[#1C1B1A] mt-1">Global Website Sections &amp; Screenshots</h2>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.global-sections.create') }}" class="px-5 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition flex items-center gap-2 cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Add Global Section</span>
            </a>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="bg-white p-4 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <span class="text-xs font-semibold text-[#1C1B1A]">Sections Total:</span>
            <span class="text-xs font-bold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA] ml-1.5">{{ $sections->count() }} Registered</span>
        </div>

        <form action="{{ route('admin.global-sections.index') }}" method="GET" class="w-full sm:w-80">
            <div class="relative">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search sections by title..."
                    class="w-full pl-9 pr-4 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] placeholder-[#8C877F] focus:outline-none focus:border-[#BFA16A]"
                >
                <svg class="w-4 h-4 text-[#8C877F] absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </form>
    </div>

    <!-- Sections Visual Cards Grid -->
    @if($sections->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($sections as $sec)
                <div class="bg-white rounded-[10px] border border-[#E8E4DC] overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col group">
                    
                    <!-- Screenshot Thumbnail Preview Box -->
                    <div class="relative w-full bg-[#FAF8F5] border-b border-[#E8E4DC] overflow-hidden cursor-pointer" style="height: 190px; width: 100%; position: relative;" onclick="openScreenshotModal('{{ $sec->screenshot_url }}', '{{ addslashes($sec->name) }}')">
                        @if(!empty($sec->screenshot_url))
                            <img
                                src="{{ $sec->screenshot_url }}"
                                alt="{{ $sec->name }}"
                                class="transition-transform duration-500 group-hover:scale-[1.03]"
                                style="width: 100%; height: 100%; object-fit: cover; object-position: top; display: block;"
                            >
                            <!-- Hover Overlay with Zoom Icon -->
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2 text-white text-xs font-medium">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                                <span>Click to Zoom</span>
                            </div>
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-[#9E978C] bg-[#FAF8F5]">
                                <svg class="w-8 h-8 mb-1.5 text-[#C0B9AF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-xs font-medium">No Image Uploaded</span>
                            </div>
                        @endif
                    </div>

                    <!-- Card Body -->
                    <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            @if(!empty($sec->category))
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold tracking-wider uppercase bg-[#FAF5EC] text-[#9E7B3B] border border-[#EADBCA] mb-1.5">
                                    {{ $sec->category }}
                                </span>
                            @endif
                            <h3 class="font-playfair text-base font-semibold text-[#1C1B1A] group-hover:text-[#9E7B3B] transition-colors">
                                {{ $sec->name }}
                            </h3>
                            <span class="text-[11px] font-mono text-[#8C877F] block mt-0.5">Key: {{ $sec->section_key }}</span>
                        </div>

                        <!-- Card Action Buttons -->
                        <div class="pt-3 border-t border-[#E8E4DC] flex items-center justify-end gap-2">
                            <a href="{{ route('admin.global-sections.edit', $sec->id) }}" class="px-3 py-1.5 rounded-[5px] border border-[#DCD6CC] bg-white text-[#4B4845] hover:bg-[#FAF8F5] hover:border-[#BFA16A] hover:text-[#9E7B3B] font-medium text-xs transition inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                <span>Edit</span>
                            </a>

                            <form action="{{ route('admin.global-sections.destroy', $sec->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this global section?');" class="inline">
                                @csrf
                                <button type="submit" class="p-1.5 rounded-[5px] border border-[#DCD6CC] bg-white text-red-500 hover:bg-red-50 hover:border-red-300 transition cursor-pointer" title="Delete Section">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>

                    </div>

                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-[10px] border border-[#E8E4DC] p-12 text-center space-y-4">
            <div class="w-16 h-16 rounded-full bg-[#FAF5EC] border border-[#EADBCA] flex items-center justify-center text-[#9E7B3B] mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <h3 class="font-playfair text-xl text-[#1C1B1A]">No Global Sections Created Yet</h3>
                <p class="text-xs text-[#8C877F] max-w-md mx-auto mt-1 leading-relaxed">
                    Take screenshots of your website's fixed sections (e.g., Stats, Reviews, FAQs, Who We Are) and upload them here to use in the dynamic page builder!
                </p>
            </div>
            <a href="{{ route('admin.global-sections.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Add First Global Section</span>
            </a>
        </div>
    @endif

</div>

<!-- Screenshot Lightbox Zoom Modal -->
<div id="screenshotModal" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6" onclick="closeScreenshotModal()">
    <div class="relative max-w-4xl max-h-[90vh] bg-white rounded-[10px] overflow-hidden shadow-2xl flex flex-col" onclick="event.stopPropagation()">
        <div class="p-4 border-b border-[#E8E4DC] flex items-center justify-between bg-[#FAF8F5]">
            <h4 id="screenshotModalTitle" class="font-playfair text-base font-semibold text-[#1C1B1A]">Section Screenshot</h4>
            <button type="button" onclick="closeScreenshotModal()" class="p-1 rounded text-gray-500 hover:text-black hover:bg-gray-200 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-2 overflow-auto max-h-[80vh] flex items-center justify-center bg-[#F0EDE8]">
            <img id="screenshotModalImg" src="" alt="Full Preview" class="max-w-full max-h-[75vh] object-contain rounded shadow">
        </div>
    </div>
</div>

<script>
    function openScreenshotModal(imgSrc, title) {
        document.getElementById('screenshotModalImg').src = imgSrc;
        document.getElementById('screenshotModalTitle').textContent = title;
        document.getElementById('screenshotModal').classList.remove('hidden');
    }

    function closeScreenshotModal() {
        document.getElementById('screenshotModal').classList.add('hidden');
    }
</script>

@endsection
