<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Projects') }}
            </h2>
            @can('crud-projects')
                <x-primary-button-link type="link" role="a" :href="route('admin.projects.create')">
                    {{ __('Add New Project') }}
                </x-primary-button-link>
            @endcan
        </div>
    </x-slot>
    <x-session-success-status class="mb-4 text-center"  :success="session('success')" />
    <x-session-err-status class="mb-4 text-center" :err="session('error')" />
    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 overflow-scroll text-gray-900">
                    <h1 class="mb-6 text-2xl font-bold">Project List</h1>
                    <table class="w-full table-auto">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 border">ID</th>
                                <th class="px-4 py-2 border">Name</th>
                                <th class="px-4 py-2 border">Description</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">Created At</th>
                                <th class="px-4 py-2 border">View</th>
                                @can('crud-projects')
                                    <th class="px-4 py-2 border">Edit</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($projects as $project)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-2 border">{{ $project->name }}</td>
                                    <td class="px-4 py-2 border">{{ Str::limit($project->description, 80, '...') }}</td>
                                    <td class="px-4 py-2 border">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</td>
                                    <td class="px-4 py-2 border">{{ $project->created_at->format('Y-m-d') }}</td>
                                    <td class="px-4 py-2 border">
                                        <x-primary-button-link type="link" role="a" :href="route('admin.projects.show', $project->id)">
                                            {{ __('View') }}
                                        </x-primary-button-link>
                                    </td>
                                    @can('crud-projects')
                                        <td class="px-4 py-2 border">
                                            <x-primary-button-link type="link" role="a" :href="route('admin.projects.edit', $project->id)">
                                                {{ __('Edit') }}
                                            </x-primary-button-link>
                                        </td>
                                    @endcan
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-2 text-center border">No projects found add any!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
