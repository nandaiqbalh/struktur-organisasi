<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-page-header title="{{ __('Create Organization Unit') }}" />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Organization Selection Form -->
                    <form method="GET" action="{{ route('admin.organization-units.create') }}">
                        <div class="mb-6 p-4 bg-gray-50 rounded-md">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Select Organization First
                            </label>
                            <div class="flex gap-2">
                                <select name="organization_id"
                                        class="flex-1 border-gray-300 rounded-md shadow-sm"
                                        onchange="this.form.submit()" required>
                                    <option value="">-- Select Organization --</option>
                                    @foreach ($organizations as $organization)
                                        <option value="{{ $organization->id }}"
                                            {{ $selectedOrganizationId == $organization->id ? 'selected' : '' }}>
                                            {{ $organization->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <!-- <button type="button" onclick="this.form.submit()"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                                    Select
                                </button> -->
                            </div>
                            @if(!$selectedOrganizationId)
                                <p class="mt-2 text-sm text-gray-600">
                                    Please select an organization to continue.
                                </p>
                            @endif
                        </div>
                    </form>

                    @if($selectedOrganizationId)
                        <!-- Create Organization Unit Form -->
                        <form method="POST" action="{{ route('admin.organization-units.store') }}">
                            @csrf

                            <!-- Hidden field for organization_id -->
                            <input type="hidden" name="organization_id" value="{{ $selectedOrganizationId }}">

                            <!-- Unit Name -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Unit Name
                                </label>
                                <input type="text"
                                       name="name"
                                       value="{{ old('name') }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                       placeholder="Please enter unit name, example 'Humas'"
                                       required>
                                @error('name')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Parent Unit -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Parent Unit (optional)
                                </label>
                                <select name="parent_id"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">-- No Parent (This will be a Root Unit) --</option>
                                    
                                    <!-- Root Units -->
                                    @if($rootUnits->count() > 0)
                                        <optgroup label="Root Units (Level 1)">
                                            @foreach ($rootUnits as $unit)
                                                <option value="{{ $unit->id }}"
                                                    {{ old('parent_id') == $unit->id ? 'selected' : '' }}>
                                                    {{ $unit->name }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif

                                    <!-- Child Units -->
                                    @if($units->count() > 0)
                                        <optgroup label="Child Units">
                                            @foreach ($units as $unit)
                                                <option value="{{ $unit->id }}"
                                                    {{ old('parent_id') == $unit->id ? 'selected' : '' }}>
                                                    {{ $unit->name }} (Level: {{ $unit->level }})
                                                    @if($unit->parent)
                                                        ← Child of: {{ $unit->parent->name }}
                                                    @endif
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                    
                                    @if($availableParents->count() == 0)
                                        <option value="" disabled>
                                            No units available in this organization yet
                                        </option>
                                    @endif
                                </select>
                                <p class="mt-2 text-sm text-gray-600">
                                    <strong>Note:</strong> Units that are already used as parents in <strong>other organizations</strong>
                                    will not appear here. This prevents a unit from being a parent in multiple organizations.
                                </p>
                                @error('parent_id')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Current Organization Info -->
                            @php
                                $selectedOrg = $organizations->firstWhere('id', $selectedOrganizationId);
                            @endphp
                            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-md">
                                <p class="text-sm text-blue-700">
                                    <strong>Selected Organization:</strong> {{ $selectedOrg->name }}
                                </p>
                                <p class="text-sm text-blue-600 mt-1">
                                    You are creating a unit for <strong>{{ $selectedOrg->name }}</strong>. 
                                    The parent unit dropdown only shows units from this organization that are not 
                                    already used as parents in other organizations.
                                </p>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center justify-between">
                                <button type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Create Unit
                                </button>

                                <div class="space-x-4">
                                    <a href="{{ route('admin.organization-units.index') }}"
                                       class="text-gray-600 hover:text-gray-900">
                                        Cancel
                                    </a>

                                    <a href="{{ route('admin.organization-units.create') }}"
                                       class="text-blue-600 hover:text-blue-900">
                                        Change Organization
                                    </a>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
