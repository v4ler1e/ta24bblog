@extends('partials.layout')

@section('title', 'Posts')

@section('content')
    <h1 class="mb-6 text-3xl font-semibold tracking-tight">Posts</h1>

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($posts as $post)
            <article class="card bg-base-300 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title"><a class="link-hover" href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
                    @if (filled($post->body))
                        <p>{{ Str::limit($post->body, 150) }}</p>
                    @endif
                </div>
            </article>
        @empty
            <p class="col-span-full">No posts yet.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $posts->links() }}
    </div>
@endsection
