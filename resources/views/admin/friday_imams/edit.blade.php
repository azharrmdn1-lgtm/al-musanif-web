<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Friday Imam') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('admin.friday_imams.update', $friday_imam) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="imam_name" class="block font-medium text-sm text-gray-700">Imam Name</label>
                            <input type="text" name="imam_name" id="imam_name" class="form-input rounded-md shadow-sm mt-1 block w-full" value="{{ $friday_imam->imam_name }}" />
                        </div>

                        <div class="mt-4">
                            <label for="date" class="block font-medium text-sm text-gray-700">Date</label>
                            <input type="date" name="date" id="date" class="form-input rounded-md shadow-sm mt-1 block w-full" value="{{ $friday_imam->date }}" />
                        </div>

                        <div class="mt-4">
                            <label for="topic" class="block font-medium text-sm text-gray-700">Topic</label>
                            <input type="text" name="topic" id="topic" class="form-input rounded-md shadow-sm mt-1 block w-full" value="{{ $friday_imam->topic }}" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
