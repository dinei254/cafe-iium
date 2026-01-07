<x-app-layout>
    <div class="max-w-xl mx-auto py-10">
        <h1 class="text-2xl font-bold mb-6">Create Your Cafeteria</h1>

        <form action="{{ route('vendor.cafeteria.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Cafeteria Name</label>
                <input
                    type="text"
                    name="name"
                    class="w-full border rounded p-2"
                    required
                >
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Location</label>
                <input
                    type="text"
                    name="location"
                    class="w-full border rounded p-2"
                    placeholder="e.g. IIUM Gombak"
                    required
                >
            </div>

            <button
                type="submit"
                class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Create Cafeteria
            </button>
        </form>
    </div>
</x-app-layout>
