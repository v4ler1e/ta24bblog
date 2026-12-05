@extends('partials.layout')

@section('title', $post->title)

@section('content')
    <a class="link mb-5 inline-block" href="{{ route('home') }}">Back to posts</a>
    <article class="card bg-base-300 shadow-sm">
        <div class="card-body">
            <h1 class="card-title text-3xl">{{ $post->title }}</h1>
            @if (filled($post->body))
                <p>{{ $post->body }}</p>
            @endif
        </div>
    </article>
@endsection
