<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-page-header title="Create Membership" />

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-6">

                    {{-- STEP 1: SELECT ORGANIZATION --}}
                    <form method="GET" action="{{ route('admin.memberships.create') }}">
                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Organization *
                            </label>
                            <select
                                name="organization_id"
                                onchange="this.form.submit()"
                                class="w-full border rounded px-3 py-2"
                                required
                            >
                                <option value="">-- Select Organization --</option>
                                @foreach ($organizations as $org)
                                    <option
                                        value="{{ $org->id }}"
                                        {{ $selectedOrganizationId == $org->id ? 'selected' : '' }}
                                    >
                                        {{ $org->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </form>

                    @if ($selectedOrganizationId)
                    {{-- STEP 2: CREATE MEMBERSHIP --}}
                    <form method="POST" action="{{ route('admin.memberships.store') }}" class="space-y-5">
                        @csrf

                        {{-- DEFAULT STATUS --}}
                        <input type="hidden" name="is_active" value="1">

                        {{-- STUDENT --}}
                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Student *
                            </label>
                            <select name="student_id" class="w-full border rounded px-3 py-2" required>
                                <option value="">-- Select Student --</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}">
                                        {{ $student->nim }} - {{ $student->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- ORGANIZATION UNIT --}}
                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Organization Unit *
                            </label>
                            <select name="organization_unit_id" class="w-full border rounded px-3 py-2" required>
                                <option value="">-- Select Unit --</option>
                                @foreach ($organizationUnits as $unit)
                                    <option value="{{ $unit->id }}">
                                        {{ $unit->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('organization_unit_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- POSITION --}}
                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Position *
                            </label>
                            <select name="position_id" class="w-full border rounded px-3 py-2" required>
                                <option value="">-- Select Position --</option>
                                @foreach ($positions as $position)
                                    <option value="{{ $position->id }}">
                                        {{ $position->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('position_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- ACTION --}}
                        <div class="flex justify-between pt-4">
                            <button
                                type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded"
                            >
                                Save
                            </button>

                            <a
                                href="{{ route('admin.memberships.index') }}"
                                class="text-gray-600 hover:underline"
                            >
                                Cancel
                            </a>
                        </div>
                    </form>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
