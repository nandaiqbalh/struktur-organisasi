<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <x-page-header title="{{ __('Create New Organization') }}" />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.organizations.store') }}">
                        @csrf

                        {{-- Organization Name --}}
                        <div class="mb-4">
                            <label for="name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Name
                            </label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name') }}"
                                   placeholder="Please enter name, example 'Himaskom'"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                   required>

                            @error('name')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Organization Code --}}
                        <div class="mb-4">
                            <label for="code"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Code
                            </label>

                            <input type="text"
                                   name="code"
                                   id="code"
                                   value="{{ old('code') }}"
                                   placeholder="Please enter code, example '123'"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                   required>

                            @error('code')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Actions --}}
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Create Organization
                        </button>

                        <a href="{{ route('admin.organizations.index') }}"
                           class="ml-4 text-gray-600 hover:text-gray-900">
                            Cancel
                        </a>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-admin-layout>
