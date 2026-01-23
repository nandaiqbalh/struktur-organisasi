<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-page-header
                title="{{ __('Students Management') }}"
                action-url="{{ route('admin.students.create') }}"
                action-text="Add New Student"
            />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <x-alert type="success" :message="session('success')" />

                    <div
                        x-data="{ studentToDelete: null }"
                        @confirmed.window="
                            if ($event.detail.id === 'delete-student') {
                                $refs.deleteForm.action = '{{ url('admin/students') }}/' + studentToDelete;
                                $refs.deleteForm.submit();
                            }
                        "
                        class="relative"
                    >
                        <table class="min-w-full table-auto">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <th class="px-4 py-2 text-left">NIM</th>
                                    <th class="px-4 py-2 text-left">Name</th>
                                    <th class="px-4 py-2 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($students as $student)
                                    <tr class="border-t dark:border-gray-700">
                                        <td class="px-4 py-2">{{ $student->nim }}</td>
                                        <td class="px-4 py-2">{{ $student->name }}</td>
                                        <td class="px-4 py-2 flex items-center gap-3">
                                            <!-- Edit -->
                                            <a
                                                href="{{ route('admin.students.edit', $student) }}"
                                                class="text-blue-600 hover:text-blue-900"
                                            >
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5
                                                        m-1.414-9.414a2 2 0 112.828 2.828
                                                        L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>

                                            <!-- Delete -->
                                            <button
                                                type="button"
                                                x-on:click="studentToDelete = {{ $student->id }}; $dispatch('delete-student')"
                                                class="text-red-600 hover:text-red-900"
                                            >
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21
                                                        H7.862a2 2 0 01-1.995-1.858L5 7
                                                        m5 4v6m4-6v6
                                                        m1-10V4a1 1 0 00-1-1h-4
                                                        a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                                            No students found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Hidden delete form -->
                        <form x-ref="deleteForm" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $students->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-confirm-dialog
        id="delete-student"
        title="Delete Student"
        message="Are you sure you want to delete this student?"
        confirm-text="Delete"
        cancel-text="Cancel"
    />
</x-admin-layout>
