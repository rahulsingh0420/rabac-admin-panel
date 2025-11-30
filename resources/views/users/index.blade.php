<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Users') }}
            </h2>
            @can('crud-projects')
                <x-primary-button-link type="link" role="a" :href="route('admin.users.create')">
                    {{ __('Add New User') }}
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
                    <h1 class="mb-6 text-2xl font-bold">User List</h1>
                    <table class="w-full table-auto">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 border">Name</th>
                                <th class="px-4 py-2 border">Email</th>
                                <th class="px-4 py-2 border">Roles</th>
                                <th class="px-4 py-2 border">Edit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td class="px-4 py-2 text-center border">
                                        <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                    </td>
                                    <td class="px-4 py-2 text-center border">
                                        <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                    </td>
                                    <td class="px-4 py-2 text-center border">
                                        @foreach($user->roles as $role)
                                            <span class="inline-flex px-2 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded">
                                                {{ $role->name }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td class="px-4 py-2 text-center border">
                                        <x-primary-button-link type="link" role="a" :href="route('admin.users.edit', $user->id)">
                                            {{ __('Edit') }}
                                        </x-primary-button-link>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-2 text-center border">No users found add any!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
