@foreach($posts as $post)
    <div>
        <h2>
            <a href="{{ route('posts.show', $post) }}">
                {{ $post->title }}
            </a>
        </h2>

        <p>{{ Str::limit($post->content, 150) }}</p>

        @foreach($post->tags as $tag)
            <span>#{{ $tag->name }}</span>
        @endforeach
    </div>
@endforeach

{{ $posts->links() }}
