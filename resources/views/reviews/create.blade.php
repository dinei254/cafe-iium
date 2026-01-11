<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-yellow-50 via-orange-50 to-amber-50 py-12">
        <div class="max-w-xl mx-auto">
            
            {{-- Card --}}
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                
                {{-- Header Section --}}
                <div class="bg-gradient-to-r from-yellow-400 to-amber-500 px-8 py-6">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 backdrop-blur-sm rounded-full p-3">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-white">Rate Your Experience</h1>
                            <p class="text-white/90 text-sm mt-1">{{ $menuItem->name }}</p>
                        </div>
                    </div>
                </div>

                {{-- Form Section --}}
                <form action="{{ route('reviews.store') }}" method="POST" class="p-8">
                    @csrf
                    <input type="hidden" name="menu_item_id" value="{{ $menuItem->id }}">

                    {{-- Star Rating --}}
                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-gray-700 mb-4">
                            How would you rate this dish?
                        </label>
                        <div class="flex justify-center">
                            <div class="star-rating gap-2">
                                @for ($i = 5; $i >= 1; $i--)
                                    <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" required>
                                    <label for="star{{ $i }}">★</label>
                                @endfor
                            </div>
                        </div>
                        <p class="text-center text-sm text-gray-500 mt-3" id="rating-label">Click to rate</p>
                        @error('rating')
                            <p class="text-center mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Comment --}}
                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Share your thoughts <span class="text-gray-400 font-normal">(optional)</span>
                        </label>
                        <textarea
                            name="comment"
                            rows="4"
                            class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-100 transition"
                            placeholder="What did you love about this dish? Any suggestions?"></textarea>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-3">
                        <a
                            href="{{ route('orders') }}"
                            class="flex-1 text-center px-6 py-3 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition">
                            Cancel
                        </a>
                        <button
                            type="submit"
                            class="flex-1 px-6 py-3 bg-gradient-to-r from-yellow-400 to-amber-500 text-white font-semibold rounded-lg hover:from-yellow-500 hover:to-amber-600 transition shadow-md hover:shadow-lg">
                            Submit Review
                        </button>
                    </div>
                </form>
            </div>

            {{-- Helper Text --}}
            <p class="text-center text-sm text-gray-500 mt-6">
                Your feedback helps us improve our service
            </p>
        </div>
    </div>

    <style>
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center;
    }
    .star-rating input[type="radio"] {
        display: none;
    }
    .star-rating label {
        cursor: pointer;
        font-size: 3.5rem;
        color: #e5e7eb;
        transition: all 0.2s ease;
        margin: 0 4px;
    }
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #fbbf24;
        transform: scale(1.1);
    }
    .star-rating input[type="radio"]:checked ~ label {
        color: #f59e0b;
    }
    
    /* Add text feedback on star selection */
    .star-rating input[value="5"]:checked ~ label {
        animation: pulse 0.3s ease;
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.15); }
    }
    </style>

    <script>
    // Update label text based on rating
    const ratingInputs = document.querySelectorAll('.star-rating input[type="radio"]');
    const ratingLabel = document.getElementById('rating-label');
    const labels = {
        '1': '😞 Poor',
        '2': '😐 Fair',
        '3': '🙂 Good',
        '4': '😊 Very Good',
        '5': '🤩 Excellent'
    };

    ratingInputs.forEach(input => {
        input.addEventListener('change', function() {
            ratingLabel.textContent = labels[this.value];
            ratingLabel.classList.add('font-semibold', 'text-gray-700');
        });
    });
    </script>
</x-app-layout>