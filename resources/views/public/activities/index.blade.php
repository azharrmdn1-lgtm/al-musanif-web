<x-guest-layout>
    <div class="container mx-auto">
        <h2 class="text-2xl font-semibold mb-4">Activities</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($activities as $activity)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-semibold mb-2">{{ $activity->title }}</h3>
                    <p class="text-gray-600 mb-2">{{ $activity->date }}</p>
                    <p class="text-gray-600 mb-2">{{ $activity->location }}</p>
                    <p class="text-gray-800">{{ $activity->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</x-guest-layout>
