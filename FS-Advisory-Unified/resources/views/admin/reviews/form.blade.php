@extends('admin.layout')

@section('title', $review->exists ? 'Edit Review' : 'Create Review')
@section('header_title', $review->exists ? 'Reviews / Edit #' . $review->id : 'Reviews / New Testimonial')

@section('content')
<div class="max-w-4xl space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.reviews.index') }}" class="text-xs text-[#8C877F] hover:text-[#BFA16A] transition font-medium">&larr; Back to Reviews</a>
            </div>
            <h2 class="font-playfair text-xl font-normal text-[#1C1B1A] mt-1">{{ $review->exists ? 'Edit Review: ' . $review->client_name : 'Add New Client Review' }}</h2>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.reviews.index') }}" class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition">
                Cancel
            </a>
            <button type="submit" form="review-form" class="px-6 py-2 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                Save Review
            </button>
        </div>
    </div>

    <!-- Form Card -->
    <form id="review-form" action="{{ $review->exists ? route('admin.reviews.update', $review->id) : route('admin.reviews.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
        @csrf

        <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
            <div>
                <h3 class="font-playfair font-normal text-lg text-[#1C1B1A]">Client Information &amp; Rating</h3>
                <p class="text-xs text-[#6F6B64] mt-0.5">Details and verified feedback from the client.</p>
            </div>
            <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">Review Form</span>
        </div>

        <!-- Row 1: Client Name & Role -->
        <div class="admin-form-row">
            <div class="admin-form-col-6">
                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Client Full Name *</label>
                <input
                    type="text"
                    name="client_name"
                    value="{{ old('client_name', $review->client_name) }}"
                    required
                    placeholder="e.g. Omer Khan"
                    class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                >
            </div>

            <div class="admin-form-col-6">
                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Client Role / Title</label>
                <input
                    type="text"
                    name="client_role"
                    value="{{ old('client_role', $review->client_role ?? 'Verified Client') }}"
                    placeholder="e.g. Verified Client or Investor, Geneva"
                    class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                >
            </div>
        </div>

        <!-- Row 2: Rating, Order & Active Toggle -->
        <div class="admin-form-row">
            <div class="admin-form-col-4">
                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Rating (Stars) *</label>
                <select
                    name="rating"
                    class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                >
                    <option value="5" {{ old('rating', $review->rating ?? 5) == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ 5.0 (Exceptional)</option>
                    <option value="4" {{ old('rating', $review->rating) == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ 4.0 (Very Good)</option>
                    <option value="3" {{ old('rating', $review->rating) == 3 ? 'selected' : '' }}>⭐⭐⭐ 3.0 (Good)</option>
                </select>
            </div>

            <div class="admin-form-col-4">
                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Display Order</label>
                <input
                    type="number"
                    name="order"
                    value="{{ old('order', $review->order ?? 1) }}"
                    class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                >
            </div>

            <div class="admin-form-col-4 flex items-center pt-6">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $review->is_active ?? true) ? 'checked' : '' }}
                        class="w-4 h-4 rounded text-[#BFA16A] focus:ring-[#BFA16A] border-gray-300"
                    >
                    <span class="text-xs font-semibold text-[#1C1B1A]">Active on Live Platform</span>
                </label>
            </div>
        </div>

        <!-- Row 3: Client Photo / Avatar Upload -->
        <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-4">
            <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-2">Client Avatar / Photo</label>
            <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                <div class="w-16 h-16 rounded-full overflow-hidden border border-[#DCD6CC] bg-gray-100 shrink-0 relative shadow-xs">
                    <img
                        id="avatar-preview"
                        src="{{ !empty($review->avatar) ? asset(ltrim($review->avatar, '/')) : 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&h=150&q=80' }}"
                        alt="{{ $review->client_name }}"
                        class="w-full h-full object-cover"
                        onerror="this.src='https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&h=150&q=80'"
                    >
                </div>
                <div class="flex-1 w-full space-y-2">
                    <div>
                        <label class="block text-[11px] font-medium text-[#6F6B64] mb-1">Upload Photo from Computer:</label>
                        <input
                            type="file"
                            name="avatar_file"
                            accept="image/*"
                            onchange="previewAvatar(this)"
                            class="w-full text-xs text-[#4B4845] file:mr-3 file:py-1.5 file:px-3 file:rounded-[6px] file:border-0 file:text-xs file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1"
                        >
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase font-semibold text-[#8C877F] mb-1">Or Image URL / Path:</label>
                        <input
                            type="text"
                            name="avatar"
                            value="{{ old('avatar', $review->avatar) }}"
                            placeholder="https://... or /uploads/reviews/photo.jpg"
                            class="w-full px-3 py-1.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        >
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 4: Review Text (Feedback) -->
        <div class="admin-form-row">
            <div class="admin-form-col-12">
                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Review Feedback / Testimonial Text *</label>
                <textarea
                    name="review_text"
                    rows="5"
                    required
                    placeholder="Enter the client's detailed feedback..."
                    class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] leading-relaxed"
                >{{ old('review_text', $review->review_text) }}</textarea>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-[#E8E4DC]">
            <a href="{{ route('admin.reviews.index') }}" class="px-5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition">
                Cancel
            </a>
            <button type="submit" class="px-8 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                {{ $review->exists ? 'Update Review' : 'Save Review' }}
            </button>
        </div>
    </form>
</div>

<script>
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatar-preview').src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
