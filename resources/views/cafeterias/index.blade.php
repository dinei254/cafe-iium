<x-app-layout>
    <div class="max-w-5xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">IIUM Cafeteriasdsafadfs</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($cafeterias as $cafeteria)
                <div class="border rounded p-4">
                    <h2 class="text-lg font-semibold">{{ $cafeteria->name }}</h2>
                    <p class="text-sm text-gray-600">{{ $cafeteria->location }}</p>
<a href="{{ route('cafeterias.show', $cafeteria->id) }}" class="text-blue-600 mt-2 inline-block"> View Menu </a>          </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
