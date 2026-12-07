@props(['post', 'full' => false])

<article class="card bg-base-300 shadow-sm">
    <div class="card-body">
        @if ($full)
            <h1 class="card-title text-3xl">{{ $post->title }}</h1>
        @else
            <h2 class="card-title">{{ $post->title }}</h2>
        @endif
        @if (filled($post->body))
            @if ($full)
                <p class="whitespace-pre-line">{{ $post->body }}</p>
            @else
                <p>{{ Str::limit($post->body, 150) }}</p>
            @endif
        @endif
        @unless ($full)
            <div class="card-actions justify-end">
                <a class="btn btn-primary btn-sm" href="{{ route('posts.show', $post) }}" aria-label="Read more about {{ $post->title }}">Read More</a>
            </div>
        @endunless
    </div>
</article>
