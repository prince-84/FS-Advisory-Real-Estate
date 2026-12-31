@extends('admin.layout')

@section('title', 'Footer')
@section('page_title', 'Global Footer')
@section('page_subtitle', 'Changes saved here apply across every page on the website')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="p-4 rounded-[8px] bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <form action="{{ route('admin.footer.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Top Action Bar -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-2xs">
            <div>
                <h2 class="font-playfair text-xl text-[#1C1B1A]">Global Website Footer</h2>
                <p class="text-xs text-[#8C877F] mt-0.5">Edit columns, links, tagline, social URLs, and copyright text globally.</p>
            </div>
            <button type="submit" class="px-6 py-2.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white text-xs font-semibold uppercase tracking-wider shadow-sm cursor-pointer">
                Save Footer Changes
            </button>
        </div>

        <!-- Branding & Right Info -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 space-y-4 shadow-2xs">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#9E7B3B] border-b border-[#EAE6DF] pb-2">Branding, Tagline &amp; CTA</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Top-Right Contact Label</label>
                    <input type="text" name="contact_heading" value="{{ $footer['contact_heading'] ?? 'CONTACT' }}" class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Location Heading</label>
                    <input type="text" name="location_heading" value="{{ $footer['location_heading'] ?? 'Dubai, UAE' }}" class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Consultation Button Text</label>
                    <input type="text" name="cta_text" value="{{ $footer['cta_text'] ?? 'Schedule Consultation' }}" class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Tagline Line 1</label>
                    <input type="text" name="tagline_line1" value="{{ $footer['tagline_line1'] ?? '' }}" class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Tagline Line 2</label>
                    <input type="text" name="tagline_line2" value="{{ $footer['tagline_line2'] ?? '' }}" class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">DED License Text</label>
                    <input type="text" name="license_text" value="{{ $footer['license_text'] ?? '' }}" class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Copyright Text</label>
                    <input type="text" name="copyright_text" value="{{ $footer['copyright_text'] ?? '' }}" class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                </div>
            </div>
        </div>

        <!-- Social Links -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 space-y-4 shadow-2xs">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#9E7B3B] border-b border-[#EAE6DF] pb-2">Social Media Links</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">LinkedIn URL</label>
                    <input type="text" name="social_linkedin" value="{{ $footer['social_linkedin'] ?? '' }}" class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Instagram URL</label>
                    <input type="text" name="social_instagram" value="{{ $footer['social_instagram'] ?? '' }}" class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Facebook URL</label>
                    <input type="text" name="social_facebook" value="{{ $footer['social_facebook'] ?? '' }}" class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">TikTok URL</label>
                    <input type="text" name="social_tiktok" value="{{ $footer['social_tiktok'] ?? '' }}" class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A]">
                </div>
            </div>
        </div>

        <!-- Dynamic Navigation Columns -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 space-y-4 shadow-2xs">
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#9E7B3B]">Footer Navigation Columns</h3>
                <button type="button" onclick="addFooterColumn()" class="px-3 py-1.5 rounded-[5px] bg-[#BFA16A] text-white text-[11px] font-semibold cursor-pointer">+ Add Column</button>
            </div>
            <div id="footer-columns-grid" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach(($footer['columns'] ?? []) as $cIdx => $col)
                    <div class="footer-col-card bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <input type="text" name="columns[{{ $cIdx }}][heading]" value="{{ $col['heading'] ?? '' }}" placeholder="Column Heading" class="w-full px-3 py-1.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">
                            <button type="button" onclick="addFooterColLink('{{ $cIdx }}')" class="shrink-0 px-2.5 py-1.5 rounded-[5px] bg-[#BFA16A] text-white text-[11px] font-semibold cursor-pointer">+ Add Link</button>
                            <button type="button" onclick="removeFooterColumn(this)" class="shrink-0 px-2 py-1.5 rounded-[5px] text-[11px] font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">Delete</button>
                        </div>
                        <div id="footer-col-links-{{ $cIdx }}" class="space-y-2">
                            @foreach(($col['links'] ?? []) as $lIdx => $lnk)
                                <div class="footer-link-row grid grid-cols-12 gap-2 items-center">
                                    <input type="text" name="columns[{{ $cIdx }}][links][{{ $lIdx }}][label]" value="{{ $lnk['label'] ?? '' }}" placeholder="Label" class="col-span-5 px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                    <input type="text" name="columns[{{ $cIdx }}][links][{{ $lIdx }}][url]" value="{{ $lnk['url'] ?? '' }}" placeholder="/path" class="col-span-5 px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A]">
                                    <button type="button" onclick="removeFooterRow(this)" class="col-span-2 text-[11px] font-semibold text-rose-600 hover:bg-rose-50 py-1 rounded cursor-pointer">Delete</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="pt-2 flex justify-center">
                <button type="button" onclick="addFooterColumn()" class="px-4 py-2 rounded-[6px] border border-[#BFA16A] text-[#9E7B3B] hover:bg-[#FAF5EC] text-xs font-semibold cursor-pointer">+ Add Column</button>
            </div>
        </div>

        <!-- Bottom Legal Links -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 space-y-4 shadow-2xs">
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#9E7B3B]">Bottom Legal Links</h3>
                <button type="button" onclick="addFooterLegalLink()" class="px-3 py-1 rounded-[5px] bg-[#BFA16A] text-white text-[11px] font-semibold cursor-pointer">+ Add Legal Link</button>
            </div>
            <div id="footer-legal-links" class="space-y-2">
                @foreach(($footer['legal_links'] ?? []) as $lgIdx => $lg)
                    <div class="footer-legal-row grid grid-cols-12 gap-2 items-center">
                        <input type="text" name="legal_links[{{ $lgIdx }}][label]" value="{{ $lg['label'] ?? '' }}" placeholder="Label" class="col-span-5 px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                        <input type="text" name="legal_links[{{ $lgIdx }}][url]" value="{{ $lg['url'] ?? '' }}" placeholder="/privacy-policy" class="col-span-5 px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A]">
                        <button type="button" onclick="removeFooterRow(this)" class="col-span-2 text-[11px] font-semibold text-rose-600 hover:bg-rose-50 py-1 rounded cursor-pointer">Delete</button>
                    </div>
                @endforeach
            </div>
        </div>
    </form>
</div>

<script>
    function removeFooterRow(btn) {
        const row = btn.closest('.footer-link-row, .footer-legal-row');
        if (row) row.remove();
    }

    function removeFooterColumn(btn) {
        const card = btn.closest('.footer-col-card');
        if (card) card.remove();
    }

    function addFooterColumn() {
        const grid = document.getElementById('footer-columns-grid');
        if (!grid) return;
        const cIdx = 'col_' + grid.querySelectorAll('.footer-col-card').length + '_' + Date.now();
        const card = document.createElement('div');
        card.className = 'footer-col-card bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-4 space-y-3';
        card.innerHTML = `
            <div class="flex items-center justify-between gap-2">
                <input type="text" name="columns[${cIdx}][heading]" value="" placeholder="Column Heading (e.g. TOOLS)" class="w-full px-3 py-1.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">
                <button type="button" onclick="addFooterColLink('${cIdx}')" class="shrink-0 px-2.5 py-1.5 rounded-[5px] bg-[#BFA16A] text-white text-[11px] font-semibold cursor-pointer">+ Add Link</button>
                <button type="button" onclick="removeFooterColumn(this)" class="shrink-0 px-2 py-1.5 rounded-[5px] text-[11px] font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">Delete</button>
            </div>
            <div id="footer-col-links-${cIdx}" class="space-y-2">
                <div class="footer-link-row grid grid-cols-12 gap-2 items-center">
                    <input type="text" name="columns[${cIdx}][links][0][label]" value="" placeholder="Label" class="col-span-5 px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                    <input type="text" name="columns[${cIdx}][links][0][url]" value="" placeholder="/path" class="col-span-5 px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A]">
                    <button type="button" onclick="removeFooterRow(this)" class="col-span-2 text-[11px] font-semibold text-rose-600 hover:bg-rose-50 py-1 rounded cursor-pointer">Delete</button>
                </div>
            </div>
        `;
        grid.appendChild(card);
    }

    function addFooterColLink(colIdx) {
        const container = document.getElementById('footer-col-links-' + colIdx);
        if (!container) return;
        const idx = container.querySelectorAll('.footer-link-row').length + '_' + Date.now();
        const row = document.createElement('div');
        row.className = 'footer-link-row grid grid-cols-12 gap-2 items-center';
        row.innerHTML = `
            <input type="text" name="columns[${colIdx}][links][${idx}][label]" value="" placeholder="Label" class="col-span-5 px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A]">
            <input type="text" name="columns[${colIdx}][links][${idx}][url]" value="" placeholder="/path" class="col-span-5 px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A]">
            <button type="button" onclick="removeFooterRow(this)" class="col-span-2 text-[11px] font-semibold text-rose-600 hover:bg-rose-50 py-1 rounded cursor-pointer">Delete</button>
        `;
        container.appendChild(row);
    }

    function addFooterLegalLink() {
        const container = document.getElementById('footer-legal-links');
        if (!container) return;
        const idx = container.querySelectorAll('.footer-legal-row').length + '_' + Date.now();
        const row = document.createElement('div');
        row.className = 'footer-legal-row grid grid-cols-12 gap-2 items-center';
        row.innerHTML = `
            <input type="text" name="legal_links[${idx}][label]" value="" placeholder="Label" class="col-span-5 px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
            <input type="text" name="legal_links[${idx}][url]" value="" placeholder="/path" class="col-span-5 px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A]">
            <button type="button" onclick="removeFooterRow(this)" class="col-span-2 text-[11px] font-semibold text-rose-600 hover:bg-rose-50 py-1 rounded cursor-pointer">Delete</button>
        `;
        container.appendChild(row);
    }
</script>
@endsection
