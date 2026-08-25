@extends('layouts.app')

@section('title', 'Beri Review - Bali Villa')

@section('content')

<section class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Button -->
        <a href="{{ route('booking.show', $booking->id) }}" class="inline-flex items-center text-amber-500 hover:text-amber-600 mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Booking
        </a>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Beri Review</h1>
            <p class="text-gray-600">Bagikan pengalaman Anda menginap di {{ $villa->name }}</p>
        </div>

        <!-- Villa Info -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <div class="flex items-center space-x-4">
                <img src="{{ $villa->image_url }}" alt="{{ $villa->name }}" class="w-20 h-20 rounded-lg object-cover">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">{{ $villa->name }}</h3>
                    <p class="text-gray-600">{{ $villa->location }}</p>
                    <p class="text-amber-600 font-semibold mt-1">Rp {{ number_format($villa->price_per_night, 0, ',', '.') }}/malam</p>
                </div>
            </div>
        </div>

        <!-- Review Form -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <form method="POST" action="{{ route('review.store', $booking->id) }}" class="space-y-6">
                @csrf

                <!-- Rating -->
                <div>
                    <label class="block text-sm font-semibold mb-4">Rating</label>
                    <div class="flex items-center space-x-3">
                        @for($i = 1; $i <= 5; $i++)
                            <label class="cursor-pointer">
                                <input 
                                    type="radio" 
                                    name="rating" 
                                    value="{{ $i }}"
                                    class="hidden rating-input"
                                    @if(old('rating') == $i) checked @endif
                                >
                                <img src="{{ asset('image/star.png') }}" alt="Star" class="w-10 h-10 transition opacity-40 hover:opacity-100" id="star{{ $i }}">
                            </label>
                        @endfor
                    </div>
                    @error('rating')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Comment -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Komentar (Optional)</label>
                    <textarea 
                        name="comment"
                        rows="5"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('comment') border-red-500 @enderror"
                        placeholder="Ceritakan pengalaman Anda menginap di villa ini..."
                    >{{ old('comment') }}</textarea>
                    @error('comment')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit -->
                <div class="flex gap-3">
                    <button 
                        type="submit" 
                        class="flex-1 bg-amber-500 text-white font-bold py-3 rounded-lg hover:bg-amber-600 transition"
                    >
                        Kirim Review
                    </button>
                    <a href="{{ route('booking.show', $booking->id) }}" class="flex-1 bg-gray-300 text-gray-900 font-bold py-3 rounded-lg hover:bg-gray-400 transition text-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>

    </div>
</section>

  <script>
    // Interactive star rating
    document.querySelectorAll('.rating-input').forEach((input, index) => {
        input.addEventListener('change', function() {
            const rating = this.value;
            for(let i = 1; i <= 5; i++) {
                const star = document.getElementById('star' + i);
                if (star) {
                    if (i <= rating) {
                        star.classList.remove('opacity-40');
                        star.classList.add('opacity-100');
                    } else {
                        star.classList.add('opacity-40');
                        star.classList.remove('opacity-100');
                    }
                }
            }
        });

        // Hover effect
        input.addEventListener('mouseenter', function() {
            const rating = this.value;
            for(let i = 1; i <= 5; i++) {
                const star = document.getElementById('star' + i);
                if (star) {
                    if (i <= rating) {
                        star.classList.remove('opacity-40');
                        star.classList.add('opacity-100');
                    } else {
                        star.classList.add('opacity-40');
                        star.classList.remove('opacity-100');
                    }
                }
            }
        });
    });

    // Set initial state
    const checkedInput = document.querySelector('.rating-input:checked');
    if (checkedInput) {
        checkedInput.dispatchEvent(new Event('change'));
    }
</script>
    @endsection