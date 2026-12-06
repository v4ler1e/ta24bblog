@extends('partials.layout')

@section('title', 'Posts')

@section('content')
    <h1 class="mb-6 text-3xl font-semibold tracking-tight">Posts</h1>

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($posts as $post)
            <x-post-card :post="$post" />
        @empty
            <p class="col-span-full">No posts yet.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $posts->links() }}
    </div>
@endsection
