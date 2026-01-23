<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-page-header title="Create Membership" />

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6">

                    {{-- STEP 1: SELECT ORGANIZATION --}}
                    <form method="GET" action="{{ route('admin.memberships.create') }}" class="mb-6">
                        <label class="block text-sm font-medium">Organization</label>
                        <select name="organization_id"
                                onchange="this.form.submit()"
                                class="w-full border rounded">
                            <option value="">-- Select Organization --</option>
                            @foreach ($organizations as $org)
                                <option value="{{ $org->id }}"
                                    {{ $selectedOrganizationId == $org->id ? 'selected' : '' }}>
                                    {{ $org->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    @if ($selectedOrganizationId)
                    {{-- STEP 2: CREATE MEMBERSHIP --}}
                    <form method="POST" action="{{ route('admin.memberships.store') }}">
                        @csrf

                        <!-- STUDENT -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium">Student</label>
                            <select name="student_id" class="w-full border rounded" required>
                                <option value="">-- Select Student --</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}">
                                        {{ $student->nim }} - {{ $student->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- ORGANIZATION UNIT -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium">Organization Unit</label>
                            <select name="organization_unit_id" class="w-full border rounded" required>
                                <option value="">-- Select Unit --</option>
                                @foreach ($organizationUnits as $unit)
                                    <option value="{{ $unit->id }}">
                                        {{ $unit->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- POSITION -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium">Position</label>
                            <select name="position_id" class="w-full border rounded" required>
                                <option value="">-- Select Position --</option>
                                @foreach ($positions as $position)
                                    <option value="{{ $position->id }}">
                                        {{ $position->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- ACTION -->
                        <div class="flex justify-between">
                            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                                Save
                            </button>
                            <a href="{{ route('admin.memberships.index') }}">Cancel</a>
                        </div>
                    </form>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
