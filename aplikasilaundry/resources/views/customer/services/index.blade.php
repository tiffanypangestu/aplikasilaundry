@extends('layouts.customer')

@section('content')
<div class="mb-10 text-center">
    <h1 class="text-3xl font-extrabold text-slate-900 mb-2">Our Laundry Services</h1>
    <p class="text-slate-500 max-w-xl mx-auto">Choose the best service that fits your needs. We provide high-quality laundry with competitive prices and fast processing.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @foreach($services as $service)
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden flex flex-col transition-all hover:shadow-xl hover:-translate-y-2">
        <div class="p-8 flex-1">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-blue-50 rounded-2xl text-blue-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
                <span class="bg-emerald-50 text-emerald-600 px-4 py-1 rounded-full text-xs font-bold uppercase tracking-widest">Available</span>
            </div>
            
            <h3 class="text-xl font-extrabold text-slate-800 mb-2">{{ $service->service_name }}</h3>
            <p class="text-slate-500 text-sm mb-6 leading-relaxed">{{ $service->description }}</p>
            
            <div class="flex items-center text-slate-400 text-sm mb-4">
                <svg class="w-5 h-5 mr-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Estimation: {{ $service->estimated_days }} Days
            </div>
        </div>
        
        <div class="p-8 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
            <div class="text-2xl font-black text-slate-900">
                <span class="text-sm font-bold text-slate-400 font-sans">Rp</span> {{ number_format($service->price, 0, ',', '.') }}<span class="text-xs font-bold text-slate-400">/Kg</span>
            </div>
            <a href="{{ route('customer.orders.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-blue-700 transition shadow-md text-sm">
                Order Now
            </a>
        </div>
    </div>
    @endforeach
</div>
@endsection
