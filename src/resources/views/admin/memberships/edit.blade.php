<x-admin-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <x-page-header title="Edit Membership" />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form method="POST" action="{{ route('admin.memberships.update', $membership) }}">
                        @csrf
                        @method('PUT')

                        {{-- Organization (readonly) --}}
                        <div class="mb-6">
                            <label class="block text-sm font-medium mb-2">Organization</label>
                            <div class="p-3 bg-gray-50 border rounded">
                                {{ $membership->organizationUnit->organization->name }}
                            </div>
                        </div>

                        {{-- STUDENT --}}
                        <div class="mb-6">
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

                        {{-- Organization Unit --}}
                        <div class="mb-6">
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

                        {{-- Position --}}
                        <div class="mb-6">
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
                        <div class="mb-8">
                            <label class="block text-sm font-medium mb-2">Status *</label>
                            <select name="is_active" class="w-full border rounded">
                                <option value="1" {{ $membership->is_active ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ !$membership->is_active ? 'selected' : '' }}>Non Active</option>
                            </select>
                        </div>

                        {{-- ACTION --}}
                        <div class="flex justify-between">
                            <button class="bg-blue-600 text-white px-6 py-2 rounded">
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
