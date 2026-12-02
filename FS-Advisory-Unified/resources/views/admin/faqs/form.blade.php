@extends('admin.layout')

@section('title', $faq->exists ? 'Edit FAQ' : 'Create FAQ')
@section('header_title', $faq->exists ? 'FAQs / Edit #' . $faq->id : 'FAQs / New Question')

@section('content')
<div class="max-w-4xl space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.faqs.index') }}" class="text-xs text-[#8C877F] hover:text-[#BFA16A] transition font-medium">&larr; Back to FAQs</a>
            </div>
            <h2 class="font-playfair text-xl font-normal text-[#1C1B1A] mt-1">{{ $faq->exists ? 'Edit FAQ: ' . Str::limit($faq->question, 45) : 'Add New Question & Answer' }}</h2>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.faqs.index') }}" class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition">
                Cancel
            </a>
            <button type="submit" form="faq-form" class="px-6 py-2 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                Save FAQ
            </button>
        </div>
    </div>

    <!-- Form Card -->
    <form id="faq-form" action="{{ $faq->exists ? route('admin.faqs.update', $faq->id) : route('admin.faqs.store') }}" method="POST" class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
        @csrf

        <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
            <div>
                <h3 class="font-playfair font-normal text-lg text-[#1C1B1A]">Question &amp; Answer Information</h3>
                <p class="text-xs text-[#6F6B64] mt-0.5">Define client question, category, and comprehensive answer.</p>
            </div>
            <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">FAQ Form</span>
        </div>

        <!-- Row 1: Question -->
        <div class="admin-form-row">
            <div class="admin-form-col-12">
                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Question *</label>
                <input
                    type="text"
                    name="question"
                    value="{{ old('question', $faq->question) }}"
                    required
                    placeholder="e.g. Can Foreigners Buy Off-Plan Property in Dubai?"
                    class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                >
            </div>
        </div>

        <!-- Row 2: Category, Order & Active Toggle -->
        <div class="admin-form-row">
            <div class="admin-form-col-4">
                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Category</label>
                <input
                    type="text"
                    name="category"
                    value="{{ old('category', $faq->category ?? 'Buyer Guide') }}"
                    placeholder="e.g. Buyer Guide, Payment Plans"
                    class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                >
            </div>

            <div class="admin-form-col-4">
                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Display Order</label>
                <input
                    type="number"
                    name="order"
                    value="{{ old('order', $faq->order ?? 1) }}"
                    class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                >
            </div>

            <div class="admin-form-col-4 flex items-center pt-6">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $faq->is_active ?? true) ? 'checked' : '' }}
                        class="w-4 h-4 rounded text-[#BFA16A] focus:ring-[#BFA16A] border-gray-300"
                    >
                    <span class="text-xs font-semibold text-[#1C1B1A]">Active on Live Platform</span>
                </label>
            </div>
        </div>

        <!-- Row 3: Answer (Summernote WYSIWYG) -->
        <div class="admin-form-row">
            <div class="admin-form-col-12">
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider">Answer Details *</label>
                    <span class="text-[11px] text-[#9E7B3B] font-medium bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">Rich-Text Supported</span>
                </div>
                <textarea
                    name="answer"
                    rows="6"
                    required
                    placeholder="Enter the detailed answer for this question..."
                    class="summernote-editor w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                >{{ old('answer', $faq->answer) }}</textarea>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-[#E8E4DC]">
            <a href="{{ route('admin.faqs.index') }}" class="px-5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition">
                Cancel
            </a>
            <button type="submit" class="px-8 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                {{ $faq->exists ? 'Update FAQ' : 'Save FAQ' }}
            </button>
        </div>
    </form>
</div>

<script>
    $(document).ready(function() {
        if ($('.summernote-editor').length) {
            $('.summernote-editor').summernote({
                placeholder: 'Enter clear, authoritative answer...',
                tabsize: 2,
                height: 200,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['codeview']]
                ]
            });
        }
    });
</script>
@endsection
