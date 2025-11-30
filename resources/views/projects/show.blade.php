<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            <div class="flex justify-between">
                {{ __(Str::limit($project->name, 20)) }}
            </div>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                        <div class="flex justify-end">
                            @switch($project->status)
                                @case('in_progress')
                                    <span class="px-3 py-1 text-white bg-green-400 rounded">{{ $project->status }}</span>
                                    @break
                                @case('completed')
                                    <span class="px-3 py-1 text-white bg-red-400 rounded">{{ $project->status }}</span>
                                    @break
                                @default
                                    <span class="px-3 py-1 text-white bg-yellow-500 rounded">{{ $project->status }}</span>
                            @endswitch
                        </div>

                        <div class="mt-4">
                            {{ $project->description }}
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('admin.projects.index') }}" class="text-gray-600 underline ms-3 hover:text-gray-900">
                                {{ __('Back to projects') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
