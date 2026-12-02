@extends('admin.layout')

@section('title', 'Client Leads & Inquiries')
@section('header_title', 'Client Leads & Inquiries')

@section('admin_content')

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-[8px] border border-[#E7E7E7] shadow-sm">
        <div>
            <h2 class="font-playfair text-xl font-medium text-[#1C1B1A]">Consultation Inquiries</h2>
            <p class="text-xs text-gray-500 mt-1">Review strategy session bookings and direct inquiries received from the website.</p>
        </div>
        <div class="text-xs text-gray-500">
            Total Submissions: <span class="font-bold text-[#1C1B1A]">{{ $leads->total() }}</span>
        </div>
    </div>

    <!-- Leads Table -->
    <div class="bg-white border border-[#E7E7E7] rounded-[8px] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF8F5] text-xs font-semibold text-gray-600 uppercase border-b border-[#E7E7E7]">
                    <tr>
                        <th class="px-6 py-4">Client Name</th>
                        <th class="px-6 py-4">Contact Info</th>
                        <th class="px-6 py-4">Objective / Role</th>
                        <th class="px-6 py-4">Requirements / Note</th>
                        <th class="px-6 py-4">Received Date</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0EFEB]">
                    @forelse($leads as $lead)
                        <tr class="hover:bg-[#FCFBF8] transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-medium text-[#1C1B1A] block">{{ $lead->name }}</span>
                                <span class="text-xs text-gray-400">ID: #{{ $lead->id }}</span>
                            </td>
                            <td class="px-6 py-4 text-xs space-y-1">
                                <div><a href="mailto:{{ $lead->email }}" class="text-[#BFA16A] hover:underline">{{ $lead->email }}</a></div>
                                <div class="text-gray-600 font-mono"><a href="tel:{{ $lead->phone }}" class="hover:underline">{{ $lead->phone }}</a></div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                    {{ $lead->interest ?: 'Strategy Session' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 max-w-xs text-xs text-gray-700 leading-relaxed">
                                {{ $lead->message ?: '—' }}
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                <div>{{ $lead->created_at->format('M d, Y') }}</div>
                                <div class="text-[11px] text-gray-400">{{ $lead->created_at->format('h:i A') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <form method="POST" action="{{ route('admin.consultations.update', $lead->id) }}">
                                    @csrf
                                    <select
                                        name="status"
                                        onchange="this.form.submit()"
                                        class="text-xs rounded border border-[#E7E7E7] px-2.5 py-1 text-gray-700 bg-white focus:outline-none focus:border-[#BFA16A] cursor-pointer"
                                    >
                                        <option value="New" {{ ($lead->status ?? '') === 'New' ? 'selected' : '' }}>New</option>
                                        <option value="Contacted" {{ ($lead->status ?? '') === 'Contacted' ? 'selected' : '' }}>Contacted</option>
                                        <option value="Completed" {{ ($lead->status ?? '') === 'Completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">
                                No consultation requests received yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leads->hasPages())
            <div class="p-4 border-t border-[#E7E7E7]">
                {{ $leads->links() }}
            </div>
        @endif
    </div>

</div>

@endsection
