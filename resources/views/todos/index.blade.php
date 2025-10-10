<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Todos') }}
            </h2>
            <a href="{{ route('todos.create') }}"
               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Add New Todo
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($todos->count() > 0)
                        <div class="space-y-4">
                            @foreach($todos as $todo)
                                <div class="border rounded-lg p-4 {{ $todo->completed ? 'bg-green-50 border-green-200' : 'bg-white border-gray-200' }}">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            <form method="POST" action="{{ route('todos.toggle', $todo) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="w-5 h-5 rounded border-2 {{ $todo->completed ? 'bg-green-500 border-green-500' : 'border-gray-300' }} flex items-center justify-center">
                                                    @if($todo->completed)
                                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                    @endif
                                                </button>
                                            </form>
                                            <span class="{{ $todo->completed ? 'line-through text-gray-500' : 'text-gray-900' }} text-lg">
                                                {{ $todo->title }}
                                            </span>
                                        </div>

                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('todos.show', $todo) }}"
                                               class="text-blue-600 hover:text-blue-800">
                                                View
                                            </a>
                                            <a href="{{ route('todos.edit', $todo) }}"
                                               class="text-yellow-600 hover:text-yellow-800">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('todos.destroy', $todo) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-red-600 hover:text-red-800"
                                                        onclick="return confirm('Are you sure you want to delete this todo?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="mt-2 text-sm text-gray-500">
                                        Created: {{ $todo->created_at->format('M j, Y \a\t g:i A') }}
                                        @if($todo->updated_at != $todo->created_at)
                                            | Updated: {{ $todo->updated_at->format('M j, Y \a\t g:i A') }}
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No todos</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating a new todo.</p>
                            <div class="mt-6">
                                <a href="{{ route('todos.create') }}"
                                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                    <svg class="-ml-1 mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                    </svg>
                                    New Todo
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
