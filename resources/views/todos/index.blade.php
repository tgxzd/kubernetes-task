<x-app-layout>
    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">My Todos</h1>
            <a href="{{ route('todos.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Create Todo
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(auth()->user()->todos->count() === 0)
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg">No todos yet. Create your first one!</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($todos as $todo)
                    <div class="bg-white shadow rounded-lg p-6 {{ $todo->is_completed ? 'opacity-60' : '' }}">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center gap-3">
                                    <h2 class="text-xl font-semibold {{ $todo->is_completed ? 'line-through text-gray-500' : 'text-gray-900' }}">
                                        {{ $todo->title }}
                                    </h2>
                                    @if($todo->is_completed)
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Completed</span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">Pending</span>
                                    @endif
                                </div>
                                @if($todo->description)
                                    <p class="mt-2 text-gray-600">{{ $todo->description }}</p>
                                @endif
                                @if($todo->due_date)
                                    <p class="mt-2 text-sm text-gray-500">Due: {{ $todo->due_date->format('M d, Y') }}</p>
                                @endif
                            </div>
                            <div class="flex gap-2">
                                <form action="{{ route('todos.toggle', $todo) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">
                                        {{ $todo->is_completed ? 'Undo' : 'Complete' }}
                                    </button>
                                </form>
                                <a href="{{ route('todos.edit', $todo) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm">Edit</a>
                                <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
