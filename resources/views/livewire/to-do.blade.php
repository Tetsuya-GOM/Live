<div class="p-6 bg-gray-900 min-h-screen text-white">
    <input
        type="text"
        class="p-2 rounded-xl bg-black text-teal-100 w-full mb-4"
        placeholder="Add new todo..."
        wire:model="todo"
        wire:keydown.enter="added"
    />

    <button
        class="p-2 bg-teal-600 hover:bg-teal-700 rounded-md text-white mb-4"
        wire:click="added"
    >
        Add Todo
    </button>

    <ul class="mt-4 space-y-2">
        @foreach ($todos as $item)
            <li class="p-3 bg-teal-800 rounded shadow">
                {{ $item['text'] }}
            </li>
        @endforeach
    </ul>
</div>
