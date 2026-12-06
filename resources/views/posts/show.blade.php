@extends('partials.layout')

@section('title', $post->title)

@section('content')
    <a class="link mb-5 inline-block" href="{{ route('home') }}">Back to posts</a>
    <x-post-card :post="$post" full />
@endsection
