<h1>{{ $post->title }}</h1>

<p>{{ $post->content }}</p>

@foreach($post->tags as $tag)
    <span>#{{ $tag->name }}</span>
@endforeach

<hr>

<h3>Комментарии</h3>

<form>
    <textarea name="comment" rows="5"></textarea>
    <button>Отправить</button>
</form>
