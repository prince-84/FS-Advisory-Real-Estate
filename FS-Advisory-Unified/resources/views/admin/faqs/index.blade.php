@extends('admin.layout')

@section('title', 'Buyer FAQs')
@section('header_title', 'Buyer Guide & FAQs')

@section('content')
<div class="space-y-6">

    <!-- Top Summary Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
        <div>
            <h2 class="font-playfair text-xl font-normal text-[#1C1B1A]">Buyer Guide &amp; Frequently Asked Questions</h2>
            <p class="text-xs text-[#6F6B64] mt-1 font-light">Manage answers to common questions about buying off-plan, payment plans, escrow safeguards, and UAE property ownership.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-[#6F6B64] bg-[#FAF8F5] px-3.5 py-1.5 rounded-[6px] border border-[#E8E4DC]">
                Total: <strong class="text-[#1C1B1A] font-semibold">{{ $faqs->total() }}</strong>
            </span>
            <a href="{{ route('admin.faqs.create') }}" class="px-4 py-2 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition flex items-center gap-1.5 cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Add FAQ</span>
            </a>
        </div>
    </div>

    <!-- FAQs Table Card -->
    <div class="bg-white border border-[#E8E4DC] rounded-[10px] overflow-hidden shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
        <div class="p-4 border-b border-[#E8E4DC] bg-[#FAF8F5] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#8C877F]">Frequently Asked Questions List</span>
            <span class="text-xs text-[#9E7B3B] font-mono">Sorted by Display Order</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse min-w-[780px]">
                <thead class="bg-[#FAF8F5]/80 text-[11px] font-semibold text-[#8C877F] uppercase tracking-wider border-b border-[#E8E4DC]">
                    <tr>
                        <th class="px-6 py-4">Question &amp; Answer</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4 text-center">Order</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8E4DC]">
                    @forelse($faqs as $faq)
                        <tr class="hover:bg-[#FAF8F5] transition">
                            <td class="px-6 py-4 max-w-lg">
                                <span class="font-semibold text-sm text-[#1C1B1A] block mb-1">
                                    {{ $faq->question }}
                                </span>
                                <p class="text-xs text-[#6F6B64] line-clamp-2 leading-relaxed">
                                    {{ strip_tags($faq->answer) }}
                                </p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded bg-[#FAF5EC] border border-[#EADBCA] text-xs font-medium text-[#9E7B3B]">
                                    {{ $faq->category ?: 'Buyer Guide' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2.5 py-1 rounded bg-[#FAF5EC] border border-[#EADBCA] text-xs font-mono font-bold text-[#9E7B3B]">
                                    #{{ $faq->order }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($faq->is_active)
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
                                <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="px-3 py-1.5 rounded-[6px] border border-[#DCD6CC] bg-white text-[#4B4845] hover:text-[#9E7B3B] hover:border-[#BFA16A] transition text-xs font-medium">
                                    Edit
                                </a>
                                <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this FAQ?');">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-[6px] border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 transition text-xs font-medium cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-[#8C877F]">
                                No FAQs found. Click "Add FAQ" to create your first question and answer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($faqs->hasPages())
            <div class="p-4 border-t border-[#E8E4DC]">
                {{ $faqs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
