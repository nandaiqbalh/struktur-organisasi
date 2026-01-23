<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-page-header title="{{ __('Create New Student') }}" />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.students.store') }}">
                        @csrf

                        <!-- Name -->
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Name
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                placeholder="Please enter name, example “Jokswo”"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm placeholder-gray-400"
                                required
                            >
                            @error('name')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- NIM -->
                        <div class="mb-4">
                            <label for="nim" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                NIM
                            </label>
                            <input
                                type="text"
                                name="nim"
                                id="nim"
                                value="{{ old('nim') }}"
                                placeholder="Please enter NIM, example “21120120130109”"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm placeholder-gray-400"
                                required
                            >
                            @error('nim')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Action Buttons -->
                        <button
                            type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                        >
                            Create Student
                        </button>

                        <a
                            href="{{ route('admin.students.index') }}"
                            class="ml-4 text-gray-600 hover:text-gray-900"
                        >
                            Cancel
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>

