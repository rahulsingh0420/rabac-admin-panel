<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            <div class="flex justify-between">
                {{ __('Update '.Str::limit($project->name, 20)) }}
                <form action="{{ route('admin.projects.destroy', $project->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <x-primary-button class="bg-pink-700">
                        {{ __('Delete') }}
                    </x-primary-button>
                </form>
            </div>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <x-session-success-status class="mb-4"  :success="session('success')" />
                    <x-session-err-status class="mb-4" :err="session('error')" />
                    <form method="POST" action="{{ route('admin.projects.update', $project->id) }}">
                        @csrf
                        @method('PUT')
                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" class="block w-full mt-1" type="text" name="name"
                                :value="old('name', $project->name)" required autofocus autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div class="mt-4">
                            <x-input-label for="description" :value="__('Description')" />
                            <x-input-textarea name="description" id="description" cols="20" class="w-full" rows="4">{{ $project->description }}</x-input-textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Status -->
                        <div class="mt-4">
                            <x-input-label for="status" :value="__('Status')" />
                            <select name="status" id="status" class="rounded">
                                <option {{ $project->status == 'pending' ? 'selected' : '' }} value="pending">Pending</option>
                                <option {{ $project->status == 'in_progress' ? 'selected' : '' }} value="in_progress">In Progress</option>
                                <option {{ $project->status == 'completed' ? 'selected' : '' }} value="completed">Completed</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('admin.projects.index') }}" class="text-gray-600 underline ms-3 hover:text-gray-900">
                                {{ __('Back to projects') }}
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
