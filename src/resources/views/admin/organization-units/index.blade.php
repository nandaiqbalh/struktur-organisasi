<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <x-page-header
                title="{{ __('Organization Units Management') }}"
                action-url="{{ route('admin.organization-units.create') }}"
                action-text="Add Organization Unit"
            />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <x-alert type="success" :message="session('success')" />

                    <div
                        x-data="{ unitToDelete: null }"
                        @confirmed.window="
                            if ($event.detail.id === 'delete-unit') {
                                $refs.deleteForm.action = '{{ url('admin/organization-units') }}/' + unitToDelete;
                                $refs.deleteForm.submit();
                            }
                        "
                    >

                        @foreach ($organizations as $organization)
                            <div class="mb-10">

                                <h2 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
                                    {{ $organization->name }}
                                </h2>

                                <table class="min-w-full table-auto border">
                                    <thead>
                                        <tr class="bg-gray-50 dark:bg-gray-700">
                                            <th class="px-4 py-2 text-left">Unit Name</th>
                                            <th class="px-4 py-2 text-left">Parent Unit</th>
                                            <th class="px-4 py-2 text-left">Level</th>
                                            <th class="px-4 py-2 text-left">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($organization->organizationUnits as $unit)
                                            @include('admin.organization-units.partials.unit-row', [
                                                'unit' => $unit,
                                                'levelIndent' => 0
                                            ])
                                        @empty
                                            <tr>
                                                <td colspan="4"
                                                    class="px-4 py-3 text-center text-gray-500">
                                                    No units available
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                            </div>
                        @endforeach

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
        id="delete-unit"
        title="Delete Organization Unit"
        message="Are you sure you want to delete this organization unit?"
        confirm-text="Delete"
        cancel-text="Cancel"
    />
</x-admin-layout>
