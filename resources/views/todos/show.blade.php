<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Todo Details') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('todos.edit', $todo) }}"
                   class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                    Edit
                </a>
                <a href="{{ route('todos.index') }}"
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to Todos
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="border rounded-lg p-6 {{ $todo->completed ? 'bg-green-50 border-green-200' : 'bg-white border-gray-200' }}">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-6 h-6 rounded border-2 {{ $todo->completed ? 'bg-green-500 border-green-500' : 'border-gray-300' }} flex items-center justify-center">
                                    @if($todo->completed)
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    @endif
                                </div>
                                <h3 class="{{ $todo->completed ? 'line-through text-gray-500' : 'text-gray-900' }} text-2xl font-semibold">
                                    {{ $todo->title }}
                                </h3>
                            </div>

                            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $todo->completed ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $todo->completed ? 'Completed' : 'Pending' }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Created</h4>
                                <p class="mt-1 text-lg text-gray-900">{{ $todo->created_at->format('M j, Y \a\t g:i A') }}</p>
                                <p class="text-sm text-gray-500">{{ $todo->created_at->diffForHumans() }}</p>
                            </div>

                            @if($todo->updated_at != $todo->created_at)
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Last Updated</h4>
                                <p class="mt-1 text-lg text-gray-900">{{ $todo->updated_at->format('M j, Y \a\t g:i A') }}</p>
                                <p class="text-sm text-gray-500">{{ $todo->updated_at->diffForHumans() }}</p>
                            </div>
                            @endif
                        </div>

                        <div class="mt-8 flex items-center justify-between">
                            <div class="flex space-x-4">
                                <form method="POST" action="{{ route('todos.toggle', $todo) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white {{ $todo->completed ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-green-600 hover:bg-green-700' }} focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        {{ $todo->completed ? 'Mark as Pending' : 'Mark as Completed' }}
                                    </button>
                                </form>

                                <a href="{{ route('todos.edit', $todo) }}"
                                   class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Edit Todo
                                </a>
                            </div>

                            <form method="POST" action="{{ route('todos.destroy', $todo) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                                        onclick="return confirm('Are you sure you want to delete this todo?')">
                                    Delete Todo
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
