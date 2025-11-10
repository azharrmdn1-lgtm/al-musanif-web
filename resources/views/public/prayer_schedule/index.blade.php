<x-guest-layout>
    <div class="container mx-auto">
        <h2 class="text-2xl font-semibold mb-4">Daily Prayer Schedule</h2>
        @if (!empty($prayerTimes))
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Prayer
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Time
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($prayerTimes as $prayer => $time)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ ucfirst($prayer) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $time }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Could not retrieve prayer times.</p>
        @endif
    </div>
</x-guest-layout>
