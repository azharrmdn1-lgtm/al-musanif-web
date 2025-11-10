<x-guest-layout>
    <div class="container mx-auto">
        <h2 class="text-2xl font-semibold mb-4">Friday Imam Schedule</h2>

        @if ($upcomingImam)
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8" role="alert">
                <p class="font-bold">Upcoming Friday Imam</p>
                <p>{{ $upcomingImam->date }}: {{ $upcomingImam->imam_name }} - {{ $upcomingImam->topic }}</p>
            </div>
        @else
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-8" role="alert">
                <p class="font-bold">No Upcoming Friday Imam Scheduled</p>
            </div>
        @endif

        <h3 class="text-xl font-semibold mb-4">Past Friday Imams</h3>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Imam Name
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Date
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Topic
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($pastImams as $imam)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $imam->imam_name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $imam->date }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $imam->topic }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-guest-layout>
