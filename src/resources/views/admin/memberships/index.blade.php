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
                    >

                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto border border-gray-200 dark:border-gray-700">
                                <thead>
                                    <tr class="bg-gray-100 dark:bg-gray-800">
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Student
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Organization Unit
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Position
                                        </th>
                                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                            Status
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Notes
                                        </th>
                                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse ($memberships as $membership)
                                        <tr>
                                            <td class="px-4 py-3 text-gray-800 dark:text-gray-200">
                                                {{ $membership->student->name }}
                                            </td>

                                            <td class="px-4 py-3 text-gray-800 dark:text-gray-200">
                                                {{ $membership->organizationUnit->name }}
                                            </td>

                                            <td class="px-4 py-3 text-gray-800 dark:text-gray-200">
                                                {{ $membership->position->name }}
                                            </td>

                                            <td class="px-4 py-3 text-center">
                                                @if ($membership->is_active)
                                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">
                                                        Active
                                                    </span>
                                                @else
                                                    <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">
                                                        Inactive
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                                {{ $membership->notes ?? '-' }}
                                            </td>

                                            <td class="px-4 py-3 text-center space-x-2">
                                                <a href="{{ route('admin.memberships.edit', $membership->id) }}"
                                                   class="text-indigo-600 hover:underline text-sm">
                                                    Edit
                                                </a>

                                                <button
                                                    @click="membershipToDelete = {{ $membership->id }}"
                                                    class="text-red-600 hover:underline text-sm"
                                                >
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6"
                                                class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                                                No memberships found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Hidden delete form --}}
                        <form x-ref="deleteForm" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-confirm-dialog
        id="delete-membership"
        title="Delete Membership"
        message="Are you sure you want to delete this membership?"
        confirm-text="Delete"
        cancel-text="Cancel"
    />
</x-admin-layout>
