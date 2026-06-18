<x-layout>
    <div class="text-white mt-6">
        <h2>Your idea</h2>

        <p>{{ $idea->description }}</p>

        
        <div class="mt-6 flex items-center justify-start gap-x-6">
            <a href="{{ route('ideas.edit', $idea->id) }}"
            class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Edit</a>
        </div>
    </div>
</x-layout>