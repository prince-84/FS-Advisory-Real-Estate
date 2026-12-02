@extends('admin.layout')

@section('title', 'Global Site Settings')
@section('header_title', 'Global Platform Settings')

@section('content')
<div class="space-y-6 max-w-5xl">

    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
        <div>
            <h2 class="font-playfair text-xl font-normal text-[#1C1B1A]">Site Metadata &amp; Corporate Contacts</h2>
            <p class="text-xs text-[#6F6B64] mt-1 font-light">Configure corporate contact lines, office location, operating hours, and search engine crawling controls.</p>
        </div>
        <button type="submit" form="settings-form" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            Save All Settings
        </button>
    </div>

    <form id="settings-form" action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- 1. General & Branding -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-5">
            <div class="border-b border-[#E8E4DC] pb-3 flex items-center justify-between">
                <div>
                    <h3 class="font-playfair text-base font-semibold text-[#1C1B1A] flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span> Company &amp; Brand Profile
                    </h3>
                    <p class="text-[11px] text-[#6F6B64] mt-0.5">Primary brand metadata visible across client touchpoints.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Company Name</label>
                    <input type="text" name="company_name" 
                        value="{{ old('company_name', is_string($settings['company_name'] ?? null) ? $settings['company_name'] : ($settings['company_name']['val'] ?? 'FS Real Estate Advisory')) }}" 
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Tagline</label>
                    <input type="text" name="tagline" 
                        value="{{ old('tagline', is_string($settings['tagline'] ?? null) ? $settings['tagline'] : ($settings['tagline']['val'] ?? 'Bespoke Wealth Preservation & Institutional Real Estate')) }}" 
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Primary Website URL</label>
                    <input type="text" name="site_url" 
                        value="{{ old('site_url', is_string($settings['site_url'] ?? null) ? $settings['site_url'] : ($settings['site_url']['val'] ?? 'https://fsadvisory.ae')) }}" 
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                </div>
            </div>
        </div>

        <!-- 2. Contact & Operations -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-5">
            <div class="border-b border-[#E8E4DC] pb-3 flex items-center justify-between">
                <div>
                    <h3 class="font-playfair text-base font-semibold text-[#1C1B1A] flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Corporate Contact Lines &amp; Office
                    </h3>
                    <p class="text-[11px] text-[#6F6B64] mt-0.5">Direct lines and Dubai office address displayed on Contact Us and Footer.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Primary Landline Phone</label>
                    <input type="text" name="contact_phone" 
                        value="{{ old('contact_phone', is_string($settings['contact_phone'] ?? null) ? $settings['contact_phone'] : ($settings['contact_phone']['val'] ?? '+971 4 584 7666')) }}" 
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Direct WhatsApp Hotline</label>
                    <input type="text" name="contact_whatsapp" 
                        value="{{ old('contact_whatsapp', is_string($settings['contact_whatsapp'] ?? null) ? $settings['contact_whatsapp'] : ($settings['contact_whatsapp']['val'] ?? '+971 50 123 4567')) }}" 
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Advisory Email Address</label>
                    <input type="email" name="contact_email" 
                        value="{{ old('contact_email', is_string($settings['contact_email'] ?? null) ? $settings['contact_email'] : ($settings['contact_email']['val'] ?? 'contact@fsadvisory.ae')) }}" 
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Operating Hours</label>
                    <input type="text" name="working_hours" 
                        value="{{ old('working_hours', is_string($settings['working_hours'] ?? null) ? $settings['working_hours'] : ($settings['working_hours']['val'] ?? 'Monday – Friday: 9:00 AM – 6:00 PM GST')) }}" 
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Office Physical Address</label>
                    <textarea name="office_address" rows="2"
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">{{ old('office_address', is_string($settings['office_address'] ?? null) ? $settings['office_address'] : ($settings['office_address']['val'] ?? 'Office 1204, Boulevard Plaza Tower 1, Downtown Dubai, United Arab Emirates')) }}</textarea>
                </div>
            </div>
        </div>

        <!-- 3. Social Media Channels -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-5">
            <div class="border-b border-[#E8E4DC] pb-3 flex items-center justify-between">
                <div>
                    <h3 class="font-playfair text-base font-semibold text-[#1C1B1A] flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span> Social Media Channels
                    </h3>
                    <p class="text-[11px] text-[#6F6B64] mt-0.5">Corporate profile URLs connected across header and footer elements.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">LinkedIn Profile</label>
                    <input type="text" name="social_linkedin" 
                        value="{{ old('social_linkedin', is_string($settings['social_linkedin'] ?? null) ? $settings['social_linkedin'] : ($settings['social_linkedin']['val'] ?? 'https://www.linkedin.com/company/fsrealestateadvisory/')) }}" 
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Instagram Profile</label>
                    <input type="text" name="social_instagram" 
                        value="{{ old('social_instagram', is_string($settings['social_instagram'] ?? null) ? $settings['social_instagram'] : ($settings['social_instagram']['val'] ?? 'https://www.instagram.com/fsrealestateadvisoryuae/')) }}" 
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Facebook Page</label>
                    <input type="text" name="social_facebook" 
                        value="{{ old('social_facebook', is_string($settings['social_facebook'] ?? null) ? $settings['social_facebook'] : ($settings['social_facebook']['val'] ?? 'https://www.facebook.com/fsrealestateadvisory')) }}" 
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">TikTok Profile</label>
                    <input type="text" name="social_tiktok" 
                        value="{{ old('social_tiktok', is_string($settings['social_tiktok'] ?? null) ? $settings['social_tiktok'] : ($settings['social_tiktok']['val'] ?? 'https://www.tiktok.com/@fsrealestateadvisory')) }}" 
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Twitter / X Profile</label>
                    <input type="text" name="social_twitter" 
                        value="{{ old('social_twitter', is_string($settings['social_twitter'] ?? null) ? $settings['social_twitter'] : ($settings['social_twitter']['val'] ?? 'https://x.com/fsadvisory')) }}" 
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">YouTube Channel</label>
                    <input type="text" name="social_youtube" 
                        value="{{ old('social_youtube', is_string($settings['social_youtube'] ?? null) ? $settings['social_youtube'] : ($settings['social_youtube']['val'] ?? 'https://youtube.com/@fsadvisory')) }}" 
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                </div>
            </div>
        </div>

        <!-- 4. SEO & Indexing -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-5">
            <div class="border-b border-[#E8E4DC] pb-3 flex items-center justify-between">
                <div>
                    <h3 class="font-playfair text-base font-semibold text-[#1C1B1A] flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span> Search Engine Indexing (robots.txt &amp; sitemap)
                    </h3>
                    <p class="text-[11px] text-[#6F6B64] mt-0.5">Control dynamic crawler access across search engines.</p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Search Engine Indexing Mode</label>
                <select name="search_engine_indexing" class="w-full md:w-80 px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    @php
                        $indexingVal = $settings['search_engine_indexing'] ?? '0';
                        if (is_array($indexingVal)) $indexingVal = $indexingVal['val'] ?? '0';
                    @endphp
                    <option value="1" {{ (string)$indexingVal === '1' ? 'selected' : '' }}>Permitted (Index &amp; Follow - Live Mode)</option>
                    <option value="0" {{ (string)$indexingVal === '0' ? 'selected' : '' }}>Disallowed (noindex, nofollow - Staging Mode)</option>
                </select>
                <p class="text-[11px] text-gray-500 mt-1">Directly controls <code>robots.txt</code> and meta robots headers.</p>
            </div>
        </div>

        <div class="flex justify-end pt-4 pb-12">
            <button type="submit" class="px-8 py-3 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:shadow-lg transition cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                Save All Settings
            </button>
        </div>

    </form>
</div>
@endsection
