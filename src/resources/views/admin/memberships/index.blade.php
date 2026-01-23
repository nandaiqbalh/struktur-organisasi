<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <x-page-header
                title="{{ __('Memberships Management') }}"
                action-url="{{ route('admin.memberships.create') }}"
                action-text="Add Membership"
            />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <x-alert type="success" :message="session('success')" />

                    <div
                        x-data="{ membershipToDelete: null }"
                        @confirmed.window="
                            if ($event.detail.id === 'delete-membership') {
                                $refs.deleteForm.action = '{{ url('admin/memberships') }}/' + membershipToDelete;
                                $refs.deleteForm.submit();
                            }
                        "
                        class="relative"
                    >

                        <table class="min-w-full table-auto">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <th class="px-4 py-2 text-left">Student</th>
                                    <th class="px-4 py-2 text-left">Organization Unit</th>
                                    <th class="px-4 py-2 text-left">Position</th>
                                    <th class="px-4 py-2 text-center">Status</th>
                                    <th class="px-4 py-2 text-left">Notes</th>
                                    <th class="px-4 py-2 text-left">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($memberships as $membership)
                                    <tr class="border-t dark:border-gray-700">
                                        <td class="px-4 py-2">
                                            {{ $membership->student->name }}
                                        </td>

                                        <td class="px-4 py-2">
                                            {{ $membership->organizationUnit->name }}
                                        </td>

                                        <td class="px-4 py-2">
                                            {{ $membership->position->name }}
                                        </td>

                                        <td class="px-4 py-2 text-center">
                                            @if ($membership->is_active)
                                                <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                                    Active
                                                </span>
                                            @else
                                                <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-2">
                                            {{ $membership->notes ?? '-' }}
                                        </td>

                                        <td class="px-4 py-2 flex items-center gap-3">
                                            <!-- Edit -->
                                            <a
                                                href="{{ route('admin.memberships.edit', $membership) }}"
                                                class="text-blue-600 hover:text-blue-900"
                                            >
                                                ✏️
                                            </a>

                                            <!-- Delete (SAMA DENGAN STUDENT) -->
                                            <button
                                                type="button"
                                                x-on:click="
                                                    membershipToDelete = {{ $membership->id }};
                                                    $dispatch('delete-membership')
                                                "
                                                class="text-red-600 hover:text-red-900"
                                            >
                                                🗑️
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                                            No memberships found.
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

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirm Dialog -->
    <x-confirm-dialog
        id="delete-membership"
        title="Delete Membership"
        message="Are you sure you want to delete this membership?"
        confirm-text="Delete"
        cancel-text="Cancel"
    />
</x-admin-layout>
