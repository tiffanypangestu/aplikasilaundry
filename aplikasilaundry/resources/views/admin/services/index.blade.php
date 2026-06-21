@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Manage Services</h1>
    <a href="{{ route('admin.services.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 transition shadow-md">
        + Add New Service
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">No</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Service Name</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Price/Kg</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Est. Days</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Status</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($services as $index => $service)
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-6 py-4 text-center text-slate-600">{{ $index + 1 }}</td>
                <td class="px-6 py-4">
                    <p class="font-bold text-slate-800">{{ $service->service_name }}</p>
                    <p class="text-xs text-slate-500 line-clamp-1">{{ $service->description }}</p>
                </td>
                <td class="px-6 py-4 font-bold text-emerald-600">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                <td class="px-6 py-4 text-center text-slate-600">{{ $service->estimated_days }} Days</td>
                <td class="px-6 py-4 text-center">
                    @if($service->is_active)
                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-bold">ACTIVE</span>
                    @else
                        <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs font-bold">INACTIVE</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex justify-center space-x-3">
                        <a href="{{ route('admin.services.edit', $service) }}" class="text-amber-500 hover:text-amber-700 transition">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Delete this service?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-slate-400 italic">No services available.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
