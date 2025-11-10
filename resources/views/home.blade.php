<x-guest-layout>
    <div class="container mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2">
                <h2 class="text-2xl font-semibold mb-4">Upcoming Activities</h2>
                <!-- Placeholder for upcoming activities -->
            </div>
            <div>
                <h2 class="text-2xl font-semibold mb-4">Today's Prayer Times</h2>
                @if (!empty($prayerTimes))
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-green-500 text-white p-4 rounded-lg">
                            <p class="font-semibold">Subuh</p>
                            <p>{{ $prayerTimes['subuh'] }}</p>
                        </div>
                        <div class="bg-green-500 text-white p-4 rounded-lg">
                            <p class="font-semibold">Dzuhur</p>
                            <p>{{ $prayerTimes['dzuhur'] }}</p>
                        </div>
                        <div class="bg-green-500 text-white p-4 rounded-lg">
                            <p class="font-semibold">Ashar</p>
                            <p>{{ $prayerTimes['ashar'] }}</p>
                        </div>
                        <div class="bg-green-500 text-white p-4 rounded-lg">
                            <p class="font-semibold">Maghrib</p>
                            <p>{{ $prayerTimes['maghrib'] }}</p>
                        </div>
                        <div class="bg-green-500 text-white p-4 rounded-lg">
                            <p class="font-semibold">Isya</p>
                            <p>{{ $prayerTimes['isya'] }}</p>
                        </div>
                    </div>
                @else
                    <p>Could not retrieve prayer times.</p>
                @endif
                <h2 class="text-2xl font-semibold mt-8 mb-4">Financial Summary</h2>
                <!-- Placeholder for financial summary -->
            </div>
        </div>
    </div>
</x-guest-layout>
