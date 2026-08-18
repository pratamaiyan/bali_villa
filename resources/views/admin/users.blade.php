@extends('layouts.app')

@section('title', 'Manage Users - Admin')

@section('content')

<section class="min-h-screen bg-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Kelola Users</h1>
                <p class="text-gray-600">Total: {{ $users->total() }} users</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                Kembali ke Dashboard
            </a>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">ID</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Nama</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Email</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Telepon</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Total Booking</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Total Pengeluaran</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Terdaftar</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm font-bold text-gray-900">#{{ $user->id }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $user->phone }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $user->bookings()->count() }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-amber-500">
                                Rp {{ number_format($user->bookings()->sum('total_price'), 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('admin.user.show', $user->id) }}" class="text-amber-500 hover:text-amber-600 font-semibold">
                                    Lihat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-gray-600">
                                Belum ada users
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $users->links() }}
        </div>

    </div>
</section>

@endsection