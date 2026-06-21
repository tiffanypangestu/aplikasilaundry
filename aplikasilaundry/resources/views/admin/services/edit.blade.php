@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.services.index') }}" class="mr-4 text-slate-400 hover:text-slate-600 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-slate-800">Edit Service</h1>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
        <form action="{{ route('admin.services.update', $service) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <div>
                    <label for="service_name" class="block text-sm font-bold text-slate-700 mb-2">Service Name</label>
                    <input type="text" name="service_name" id="service_name" value="{{ old('service_name', $service->service_name) }}" 
                        class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 transition shadow-sm"
                        placeholder="e.g. Cuci Setrika Reguler">
                </div>

                <div>
                    <label for="description" class="block text-sm font-bold text-slate-700 mb-2">Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 transition shadow-sm"
                        placeholder="Describe the service details...">{{ old('description', $service->description) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label for="price" class="block text-sm font-bold text-slate-700 mb-2">Price per Kg (IDR)</label>
                        <input type="number" name="price" id="price" value="{{ old('price', $service->price) }}"
                            class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 transition shadow-sm"
                            placeholder="7000">
                    </div>
                    <div>
                        <label for="estimated_days" class="block text-sm font-bold text-slate-700 mb-2">Estimated Days</label>
                        <input type="number" name="estimated_days" id="estimated_days" value="{{ old('estimated_days', $service->estimated_days) }}"
                            class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 transition shadow-sm"
                            placeholder="3">
                    </div>
                </div>

                <div class="flex items-center">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}
                        class="rounded border-slate-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    <label for="is_active" class="ml-2 text-sm font-semibold text-slate-700 text-gray-700 cursor-pointer">Service is active and available for customers</label>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-50 flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-md">
                    Update Service
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
