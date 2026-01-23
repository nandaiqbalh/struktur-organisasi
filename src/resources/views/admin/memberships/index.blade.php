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

                                        {{-- ✅ ICON SAMA DENGAN STUDENT --}}
                                        <td class="px-4 py-2 flex items-center gap-3">
                                            <!-- Edit -->
                                            <a
                                                href="{{ route('admin.memberships.edit', $membership) }}"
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
                                                x-on:click="
                                                    membershipToDelete = {{ $membership->id }};
                                                    $dispatch('delete-membership')
                                                "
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
