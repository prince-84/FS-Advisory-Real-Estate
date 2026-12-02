@extends('admin.layout')

@section('title', 'Client Reviews')
@section('header_title', 'Client Reviews')

@section('content')
<div class="space-y-6">

    <!-- Top Summary Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
        <div>
            <h2 class="font-playfair text-xl font-normal text-[#1C1B1A]">Client Reviews &amp; Testimonials</h2>
            <p class="text-xs text-[#6F6B64] mt-1 font-light">Manage client testimonials, ratings, and feedback displayed in the verified reviews carousel across the platform.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-[#6F6B64] bg-[#FAF8F5] px-3.5 py-1.5 rounded-[6px] border border-[#E8E4DC]">
                Total: <strong class="text-[#1C1B1A] font-semibold">{{ $reviews->total() }}</strong>
            </span>
            <a href="{{ route('admin.reviews.create') }}" class="px-4 py-2 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition flex items-center gap-1.5 cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Add Review</span>
            </a>
        </div>
    </div>

    <!-- Reviews Table Card -->
    <div class="bg-white border border-[#E8E4DC] rounded-[10px] overflow-hidden shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
        <div class="p-4 border-b border-[#E8E4DC] bg-[#FAF8F5] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#8C877F]">Live Client Testimonials</span>
            <span class="text-xs text-[#9E7B3B] font-mono">Sorted by Display Order</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse min-w-[780px]">
                <thead class="bg-[#FAF8F5]/80 text-[11px] font-semibold text-[#8C877F] uppercase tracking-wider border-b border-[#E8E4DC]">
                    <tr>
                        <th class="px-6 py-4">Client</th>
                        <th class="px-6 py-4">Rating</th>
                        <th class="px-6 py-4">Review Feedback</th>
                        <th class="px-6 py-4 text-center">Order</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8E4DC]">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-[#FAF8F5] transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-100 border border-[#DCD6CC] shrink-0">
                                        @if(!empty($review->avatar))
                                            <img src="{{ asset(ltrim($review->avatar, '/')) }}" alt="{{ $review->client_name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center font-bold text-xs text-[#9E7B3B] bg-[#FAF5EC]">
                                                {{ strtoupper(substr($review->client_name, 0, 2)) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="font-semibold text-sm text-[#1C1B1A] block">{{ $review->client_name }}</span>
                                        <span class="text-[11px] text-[#8C877F] block">{{ $review->client_role ?: 'Verified Client' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-1 text-[#BFA16A]">
                                    @for($s = 1; $s <= 5; $s++)
                                        @if($s <= $review->rating)
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @else
                                            <svg class="w-3.5 h-3.5 fill-gray-200" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endif
                                    @endfor
                                    <span class="text-[11px] font-bold text-[#1C1B1A] ml-1">{{ $review->rating }}.0</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 max-w-md">
                                <p class="text-xs text-[#4B4845] line-clamp-2 leading-relaxed">
                                    {{ $review->review_text }}
                                </p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2.5 py-1 rounded bg-[#FAF5EC] border border-[#EADBCA] text-xs font-mono font-bold text-[#9E7B3B]">
                                    #{{ $review->order }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($review->is_active)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gray-100 text-gray-500 border border-gray-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.reviews.edit', $review->id) }}" class="px-3 py-1.5 rounded-[6px] border border-[#DCD6CC] bg-white text-[#4B4845] hover:text-[#9E7B3B] hover:border-[#BFA16A] transition text-xs font-medium">
                                    Edit
                                </a>
                                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this review?');">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-[6px] border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 transition text-xs font-medium cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#8C877F]">
                                No client reviews found. Click "Add Review" to create the first testimonial.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reviews->hasPages())
            <div class="p-4 border-t border-[#E8E4DC]">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
