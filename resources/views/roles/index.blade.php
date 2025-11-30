<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Roles Management') }}
            </h2>
            <a href="{{ route('admin.roles.create') }}" class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out bg-gray-800 border border-transparent rounded-md hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                {{ __('Add New Role') }}
            </a>
        </div>
    </x-slot>

    <x-session-success-status class="mb-4" :success="session('success')" />
    <x-session-err-status class="mb-4" :err="session('error')" />
    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 border">
                                        {{ __('Name') }}
                                    </th>
                                    <th class="px-4 py-2 border">
                                        {{ __('Permissions') }}
                                    </th>
                                    <th class="px-4 py-2 border">
                                        {{ __('Edit') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($roles as $role)
                                    <tr>
                                        <td class="px-4 py-2 text-center border">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ ucwords(str_replace('-', ' ', $role->name)) }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-2 text-center border">
                                            <div class="flex flex-wrap justify-center gap-1">
                                                @foreach($role->permissions->take(3) as $permission)
                                                    <span class="inline-flex px-2 text-xs font-semibold leading-5 text-blue-800 bg-blue-100 rounded-full">
                                                        {{ $permission->name }}
                                                    </span>
                                                @endforeach
                                                @if($role->permissions->count() > 3)
                                                    <span class="inline-flex px-2 text-xs font-semibold leading-5 text-gray-800 bg-gray-100 rounded-full">
                                                        +{{ $role->permissions->count() - 3 }} more
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 py-2 text-center border">
                                            <x-primary-button-link type="link" role="a" :href="route('admin.roles.edit', $role->id)">
                                                {{ __('Edit') }}
                                            </x-primary-button-link>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                                            {{ __('No roles found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $roles->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
