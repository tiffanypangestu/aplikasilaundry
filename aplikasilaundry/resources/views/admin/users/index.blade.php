@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-black text-slate-800">User Management</h1>
    <a href="{{ route('admin.users.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-100">
        + Add New User
    </a>
</div>

<!-- Filter & Search -->
<div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 mb-8">
    <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-center gap-4">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" 
                placeholder="Search name, email, or phone..." 
                class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 transition">
        </div>
        <div class="w-48">
            <select name="role" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 transition">
                <option value="">All Roles</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="employee" {{ request('role') == 'employee' ? 'selected' : '' }}>Employee</option>
                <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Customer</option>
            </select>
        </div>
        <button type="submit" class="bg-slate-800 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-slate-900 transition">
            Filter Results
        </button>
        @if(request()->anyFilled(['search', 'role']))
            <a href="{{ route('admin.users.index') }}" class="text-slate-400 hover:text-slate-600 font-bold text-sm">Clear Filters</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-8 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">User</th>
                    <th class="px-8 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Role</th>
                    <th class="px-8 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Phone</th>
                    <th class="px-8 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-8 py-5">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-black mr-4 shadow-sm border border-blue-100">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-black text-slate-800">{{ $user->name }}</p>
                                <p class="text-xs text-slate-400">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest
                            @if($user->role == 'admin') bg-purple-100 text-purple-600
                            @elseif($user->role == 'employee') bg-blue-100 text-blue-600
                            @else bg-green-100 text-green-600 @endif">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-slate-600 font-medium">
                        {{ $user->phone ?? '-' }}
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex justify-center space-x-3">
                            <a href="{{ route('admin.users.edit', $user) }}" class="p-2 bg-amber-50 text-amber-500 rounded-lg hover:bg-amber-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-8 py-16 text-center text-slate-400 italic">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="p-6 bg-slate-50 border-t border-slate-100">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
