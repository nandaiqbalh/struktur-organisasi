<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <x-page-header title="{{ __('Edit Organization Unit') }}" />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form method="POST" action="{{ route('admin.organization-units.update', $organizationUnit) }}">
                        @csrf
                        @method('PUT')

                        {{-- Organization (readonly karena tidak bisa pindah organisasi) --}}
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Organization
                            </label>
                            <div class="p-3 bg-gray-50 border border-gray-300 rounded-md">
                                <p class="text-gray-700">{{ $organizationUnit->organization->name }}</p>
                            </div>
                            <input type="hidden" name="organization_id" value="{{ $organizationUnit->organization_id }}">
                        </div>

                        {{-- Unit Name --}}
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Unit Name *
                            </label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $organizationUnit->name) }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm"
                                   placeholder="Enter unit name"
                                   required>
                            @error('name')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Parent Unit --}}
                        <div class="mb-8">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Parent Unit (Optional)
                            </label>
                            <select name="parent_id"
                                    class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">-- No Parent (Make it a Root Unit) --</option>
                                @foreach ($availableParents as $unit)
                                    @if($unit->id != $organizationUnit->id)
                                        <option value="{{ $unit->id }}"
                                            {{ old('parent_id', $organizationUnit->parent_id) == $unit->id ? 'selected' : '' }}>
                                            {{ str_repeat('-- ', $unit->level - 1) }}{{ $unit->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            <p class="text-sm text-gray-500 mt-2">
                                Note: Units that are already used as parents in other organizations are not shown.
                            </p>
                            @error('parent_id')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Current Level Info --}}
                        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-md">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-blue-700">Current Level</p>
                                    <p class="text-lg font-bold text-blue-800">{{ $organizationUnit->level }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-blue-700">Organization</p>
                                    <p class="text-lg font-bold text-blue-800">{{ $organizationUnit->organization->name }}</p>
                                </div>
                            </div>
                            <p class="text-sm text-blue-600 mt-3">
                                <strong>Note:</strong> Level will be automatically recalculated when you change the parent unit.
                            </p>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center justify-between pt-4 border-t">
                            <div>
                                <button type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded">
                                    Update Unit
                                </button>
                                <a href="{{ route('admin.organization-units.index') }}"
                                   class="ml-4 text-gray-600 hover:text-gray-900 font-medium">
                                    Cancel
                                </a>
                            </div>
                            <div>
                                <button type="button"
                                        onclick="if(confirm('Are you sure you want to delete this unit?')) { document.getElementById('delete-form').submit(); }"
                                        class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded">
                                    Delete
                                </button>
                            </div>
                        </div>

                    </form>

                    {{-- Delete Form --}}
                    <form id="delete-form"
                          method="POST"
                          action="{{ route('admin.organization-units.destroy', $organizationUnit) }}"
                          class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-admin-layout>
