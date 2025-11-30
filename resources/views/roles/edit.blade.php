<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Edit Role') }}: {{ ucwords(str_replace('-', ' ', $role->name)) }}
            </h2>
            <form action="{{ route('admin.roles.destroy', $role->id) }}" method="post">
                @csrf
                @method('DELETE')
                <x-primary-button class="bg-pink-700">
                    {{ __('Delete') }}
                </x-primary-button>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <x-session-success-status class="mb-4" :success="session('success')" />
                    <x-session-err-status class="mb-4" :err="session('error')" />

                    <form method="POST" action="{{ route('admin.roles.update', $role) }}">
                        @csrf
                        @method('PUT')

                        <!-- Role Name -->
                        <div>
                            <x-input-label for="name" :value="__('Role Name')" />
                            <x-text-input id="name" class="block w-full mt-1" type="text" name="name"
                                :value="old('name', $role->name)" required autofocus autocomplete="name"
                                placeholder="e.g., content-manager" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Permissions -->
                        <div class="mt-6">
                            <x-input-label :value="__('Permissions')" />
                            <p class="mt-1 mb-3 text-sm text-gray-600">Select permissions for this role</p>

                            <div class="grid grid-cols-1 gap-4 mt-2 md:grid-cols-2 lg:grid-cols-3">
                                @foreach($permissions as $group => $groupPermissions)
                                    <div class="p-4 border border-gray-200 rounded-lg">
                                        <h3 class="mb-2 text-sm font-semibold text-gray-700">
                                            {{ ucfirst($group) }}
                                        </h3>
                                        <div class="space-y-2">
                                            @foreach($groupPermissions as $permission)
                                                <div class="flex items-center">
                                                    <input type="checkbox" name="permissions[]"
                                                        value="{{ $permission->name }}"
                                                        id="permission-{{ $permission->id }}"
                                                        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                                                        {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                                    <label for="permission-{{ $permission->id }}"
                                                        class="ml-2 text-sm text-gray-600">
                                                        {{ ucwords(str_replace('-', ' ', explode('-', $permission->name, 2)[1] ?? $permission->name)) }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('permissions')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('admin.roles.index') }}"
                                class="text-sm text-gray-600 underline rounded-md hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                {{ __('Back to roles') }}
                            </a>

                            <x-primary-button class="ms-3">
                                {{ __('Update') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
