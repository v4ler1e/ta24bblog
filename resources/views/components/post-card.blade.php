@props(['post', 'full' => false])

<article class="card bg-base-300 shadow-sm">
    <div class="card-body">
        @if ($full)
            <h1 class="card-title text-3xl">{{ $post->title }}</h1>
        @else
            <h2 class="card-title"><a class="link-hover" href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
        @endif
        @if (filled($post->body))
            <p>{{ $full ? $post->body : Str::limit($post->body, 150) }}</p>
        @endif
    </div>
</article>
