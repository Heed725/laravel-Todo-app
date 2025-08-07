<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laravel To-Do List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white w-full max-w-md p-8 rounded-xl shadow-lg">
        <h1 class="text-3xl font-bold mb-6 text-center text-blue-600">📝 To-Do List</h1>

        <!-- Add Task Form -->
        <form method="POST" action="{{ route('todos.store') }}" class="flex gap-2 mb-6">
            @csrf
            <input
                type="text"
                name="title"
                class="flex-1 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                placeholder="Add a new task..."
                required
            >
            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
            >
                Add
            </button>
        </form>

        <!-- Tasks List -->
        @if ($todos->count())
            <ul class="space-y-4">
                @foreach ($todos as $todo)
                    <li class="flex justify-between items-center bg-gray-50 border rounded p-3">
                        <!-- Mark Complete -->
                        <form method="POST" action="{{ route('todos.update', $todo->id) }}" class="flex items-center gap-2 w-full">
                            @csrf
                            @method('PUT')
                            <input
                                type="checkbox"
                                name="is_completed"
                                onchange="this.form.submit()"
                                {{ $todo->is_completed ? 'checked' : '' }}
                                class="h-5 w-5 text-green-600 rounded"
                            >
                            <span class="{{ $todo->is_completed ? 'line-through text-gray-400' : 'text-gray-800' }}">
                                {{ $todo->title }}
                            </span>
                        </form>

                        <!-- Delete -->
                        <form method="POST" action="{{ route('todos.destroy', $todo->id) }}">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="text-red-500 hover:text-red-700"
                                title="Delete"
                            >
                                🗑️
                            </button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-center text-gray-500">No tasks yet. Add one above!</p>
        @endif
    </div>

</body>
</html>
