@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-50 py-8">
    <div class="max-w-2xl mx-auto px-4">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Edit Pemesanan</h1>
            <p class="text-gray-600">Perbarui informasi pemesanan</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <form id="editBookingForm" method="POST" action="{{ route('admin.booking.update', \->id) }}">
                @csrf
                @method('PUT')
                
                <!-- Guest Name Field -->
                <div class="mb-6">
                    <label for="guest_name" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Tamu
                    </label>
                    <input 
                        type="text" 
                        id="guest_name" 
                        name="guest_name" 
                        value="{{ old('guest_name', \->guest_name) }}"
                        placeholder="Masukkan nama tamu"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                        required
                    >
                    @error('guest_name')
                        <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                    @enderror
                </div>

                <!-- Email Field -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        Email
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email', \->email) }}"
                        placeholder="Masukkan email"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                        required
                    >
                    @error('email')
                        <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                    @enderror
                </div>

                <!-- Phone Field -->
                <div class="mb-6">
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nomor Telepon
                    </label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        value="{{ old('phone', \->phone) }}"
                        placeholder="Masukkan nomor telepon"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                        required
                    >
                    @error('phone')
                        <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                    @enderror
                </div>

                <!-- Villa Field -->
                <div class="mb-6">
                    <label for="villa_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Villa
                    </label>
                    <select 
                        id="villa_id" 
                        name="villa_id" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                        required
                    >
                        <option value="">Pilih Villa</option>
                        @foreach(\ as \)
                            <option value="{{ \->id }}" {{ old('villa_id', \->villa_id) == \->id ? 'selected' : '' }}>
                                {{ \->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('villa_id')
                        <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                    @enderror
                </div>

                <!-- Check-in Date -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="check_in_date" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Check-in
                        </label>
                        <input 
                            type="date" 
                            id="check_in_date" 
                            name="check_in_date" 
                            value="{{ old('check_in_date', \->check_in_date->format('Y-m-d')) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                            required
                        >
                        @error('check_in_date')
                            <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                        @enderror
                    </div>

                    <!-- Check-out Date -->
                    <div>
                        <label for="check_out_date" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Check-out
                        </label>
                        <input 
                            type="date" 
                            id="check_out_date" 
                            name="check_out_date" 
                            value="{{ old('check_out_date', \->check_out_date->format('Y-m-d')) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                            required
                        >
                        @error('check_out_date')
                            <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Number of Guests -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="number_of_guests" class="block text-sm font-semibold text-gray-700 mb-2">
                            Jumlah Tamu
                        </label>
                        <input 
                            type="number" 
                            id="number_of_guests" 
                            name="number_of_guests" 
                            value="{{ old('number_of_guests', \->number_of_guests) }}"
                            min="1"
                            placeholder="Jumlah tamu"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                            required
                        >
                        @error('number_of_guests')
                            <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                        @enderror
                    </div>

                    <!-- Number of Rooms -->
                    <div>
                        <label for="number_of_rooms" class="block text-sm font-semibold text-gray-700 mb-2">
                            Jumlah Kamar
                        </label>
                        <input 
                            type="number" 
                            id="number_of_rooms" 
                            name="number_of_rooms" 
                            value="{{ old('number_of_rooms', \->number_of_rooms) }}"
                            min="1"
                            placeholder="Jumlah kamar"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                            required
                        >
                        @error('number_of_rooms')
                            <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Special Requests -->
                <div class="mb-8">
                    <label for="special_requests" class="block text-sm font-semibold text-gray-700 mb-2">
                        Permintaan Khusus
                    </label>
                    <textarea 
                        id="special_requests" 
                        name="special_requests" 
                        rows="4"
                        placeholder="Masukkan permintaan khusus (opsional)"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                    >{{ old('special_requests', \->special_requests) }}</textarea>
                    @error('special_requests')
                        <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4">
                    <button 
                        type="submit" 
                        class="flex items-center justify-center gap-2 flex-1 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold py-3 rounded-lg hover:shadow-lg transition duration-200"
                    >
                        <span id="submitIcon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                        <span id="submitText">Simpan Perubahan</span>
                    </button>
                    <a 
                        href="{{ route('admin.bookings') }}" 
                        class="flex-1 bg-gray-200 text-gray-800 font-semibold py-3 rounded-lg hover:bg-gray-300 transition text-center"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const form = document.getElementById('editBookingForm');
    let isSubmitting = false;

    form.addEventListener('submit', function(e) {
        if (isSubmitting) {
            e.preventDefault();
            return;
        }

        isSubmitting = true;
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const submitIcon = document.getElementById('submitIcon');
        const submitText = document.getElementById('submitText');
        
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.7';
        
        submitIcon.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
        submitText.textContent = 'Memproses...';
    });
</script>
@endsection
