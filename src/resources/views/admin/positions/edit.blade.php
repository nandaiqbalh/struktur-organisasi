<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-page-header title="{{ __('Edit Position') }}" />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST"
                          action="{{ route('admin.positions.update', $position) }}">
                        @csrf
                        @method('PUT')

                        {{-- Name --}}
                        <div class="mb-4">
                            <label for="name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Name
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name', $position->name) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                   required>
                            @error('name')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Type (Dropdown) --}}
                        <div class="mb-4">
                            <label for="type"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Type
                            </label>

                            <select name="type"
                                    id="type"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                    required>
                                <option value="">-- Select Type --</option>
                                <option value="Leader"
                                    {{ old('type', $position->type) == 'Leader' ? 'selected' : '' }}>
                                    Leader
                                </option>
                                <option value="Member"
                                    {{ old('type', $position->type) == 'Member' ? 'selected' : '' }}>
                                    Member
                                </option>
                                <option value="Internship"
                                    {{ old('type', $position->type) == 'Internship' ? 'selected' : '' }}>
                                    Internship
                                </option>
                            </select>

                            @error('type')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Update Position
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
