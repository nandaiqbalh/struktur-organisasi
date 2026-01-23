<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-page-header title="{{ __('Create New Position') }}" />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.positions.store') }}">
                        @csrf

                        {{-- Name --}}
                        <div class="mb-4">
                            <label for="name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Name
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                placeholder="Please enter position name, example “Ketua”"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm placeholder-gray-400"
                                required>
                            @error('name')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Type --}}
                        <div class="mb-4">
                            <label for="type"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Type
                            </label>
                            <input
                                type="text"
                                name="type"
                                id="type"
                                value="{{ old('type') }}"
                                placeholder="Please enter type, example “leader”"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm placeholder-gray-400"
                                required>
                            @error('type')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Create Position
                        </button>

                        <a href="{{ route('admin.positions.index') }}"
                           class="ml-4 text-gray-600 hover:text-gray-900">
                            Cancel
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>

