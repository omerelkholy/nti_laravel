<x-layout title="WELCOME">
    <a href="{{ route('ideas.create') }}" class="text-white underline m-5 block text-3xl">+ Create An idea</a>
    @if ($ideas->count())
    <div class="text-white">
        <h2 class="text-bold text-3xl mb-6">Your ideas</h2>
        <ul>
            @foreach ($ideas as $idea)
            <!-- <a href="/ideas/{{ $idea->id }}"> -->
            <a href="{{ route('ideas.show', $idea->id) }}">
            <li>{{ $idea->description }}</li>
            </a>
            @endforeach
        </ul>
    </div>
    @endif
</x-layout>