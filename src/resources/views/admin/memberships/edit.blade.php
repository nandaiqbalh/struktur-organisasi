<x-admin-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <x-page-header title="Edit Membership" />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">

                    <form method="POST" action="{{ route('admin.memberships.update', $membership) }}">
                        @csrf
                        @method('PUT')

                        {{-- Organization (full width) --}}
                        <div class="mb-8">
                            <label class="block text-sm font-medium mb-2">Organization</label>
                            <div class="p-3 bg-gray-50 border rounded">
                                {{ $membership->organizationUnit->organization->name }}
                            </div>
                        </div>

                        {{-- GRID --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            {{-- STUDENT --}}
                            <div>
                                <label class="block text-sm font-medium mb-2">Student *</label>
                                <select name="student_id" class="w-full border rounded" required>
                                    <option value="">-- Select Student --</option>
                                    @foreach ($students as $student)
                                        <option value="{{ $student->id }}"
                                            {{ old('student_id', $membership->student_id) == $student->id ? 'selected' : '' }}>
                                            {{ $student->nim }} - {{ $student->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('student_id')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- ORGANIZATION UNIT --}}
                            <div>
                                <label class="block text-sm font-medium mb-2">Organization Unit *</label>
                                <select name="organization_unit_id" class="w-full border rounded" required>
                                    @foreach ($organizationUnits as $unit)
                                        <option value="{{ $unit->id }}"
                                            {{ old('organization_unit_id', $membership->organization_unit_id) == $unit->id ? 'selected' : '' }}>
                                            {{ $unit->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- POSITION --}}
                            <div>
                                <label class="block text-sm font-medium mb-2">Position *</label>
                                <select name="position_id" class="w-full border rounded" required>
                                    @foreach ($positions as $position)
                                        <option value="{{ $position->id }}"
                                            {{ old('position_id', $membership->position_id) == $position->id ? 'selected' : '' }}>
                                            {{ $position->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- STATUS --}}
                            <div>
                                <label class="block text-sm font-medium mb-2">Status *</label>
                                <select name="is_active" class="w-full border rounded" required>
                                    <option value="1"
                                        {{ old('is_active', (int) $membership->is_active) === 1 ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="0"
                                        {{ old('is_active', (int) $membership->is_active) === 0 ? 'selected' : '' }}>
                                        Non Active
                                    </option>
                                </select>
                            </div>

                        </div>

                        {{-- ACTION --}}
                        <div class="flex justify-between mt-10">
                            <button class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-2 rounded">
                                Update
                            </button>
                            <a href="{{ route('admin.memberships.index') }}" class="text-gray-600">
                                Cancel
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-admin-layout>
