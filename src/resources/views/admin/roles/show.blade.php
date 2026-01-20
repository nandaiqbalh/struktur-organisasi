<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-page-header title="{{ __('Role Details') }}" />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                        <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $role->name }}</p>
                    </div>

                    <a href="{{ route('admin.roles.index') }}" class="text-gray-600 hover:text-gray-900">Back to Roles</a>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>