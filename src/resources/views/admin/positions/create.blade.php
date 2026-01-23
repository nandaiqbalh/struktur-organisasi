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
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm
                                       placeholder-gray-400 dark:bg-gray-900 dark:text-gray-200"
                                required>

                            @error('name')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Type --}}
                        <div class="mb-6">
                            <label for="type"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Type
                            </label>

                            <select
                                name="type"
                                id="type"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm
                                       dark:bg-gray-900 dark:text-gray-200"
                                required
                            >
                                <option value="">-- Select Type --</option>

                                <option value="Leader"
                                    {{ old('type') == 'Leader' ? 'selected' : '' }}>
                                    Leader
                                </option>

                                <option value="Member"
                                    {{ old('type') == 'Member' ? 'selected' : '' }}>
                                    Member
                                </option>

                                <option value="Internship"
                                    {{ old('type') == 'Internship' ? 'selected' : '' }}>
                                    Internship
                                </option>
                            </select>

                            @error('type')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Action --}}
                        <div class="flex items-center gap-4">
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white
                                       font-semibold py-2 px-6 rounded-md">
                                Create Position
                            </button>

                            <a href="{{ route('admin.positions.index') }}"
                               class="text-gray-600 hover:text-gray-900 dark:text-gray-400">
                                Cancel
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
