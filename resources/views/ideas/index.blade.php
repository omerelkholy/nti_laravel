<x-layout title="WELCOME">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <a
            href="{{ route('ideas.create') }}"
            class="btn btn-primary mb-8"
        >
            + Create an Idea
        </a>

        @if ($ideas->count())
            <div>
                <h2 class="text-3xl font-bold mb-6">
                    Your Ideas
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
                    @foreach ($ideas as $idea)
                        <a href="{{ route('ideas.show', $idea->id) }}">
                            <div class="card bg-neutral text-neutral-content shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 h-full">
                                <div class="card-body">
                                    <h2 class="card-title">
                                        {{ $idea->title }}
                                    </h2>

                                    <p class="line-clamp-3">
                                        {{ $idea->description }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            <div class="alert">
                <span>No ideas yet. Create your first idea!</span>
            </div>
        @endif
    </div>
</x-layout>