<h1>Редактировать пост</h1>

<form method="POST" action="{{ route('admin.posts.update', $post) }}">
    @csrf
    @method('PUT')

    <div>
        <label>Заголовок</label>
        <input type="text" name="title" value="{{ $post->title }}">
    </div>

    <div>
        <label>Контент</label>
        <textarea name="content">{{ $post->content }}</textarea>
    </div>

    <div>
        <label>Теги</label><br>

        @foreach($tags as $tag)
            <label>
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                    {{ $post->tags->contains($tag->id) ? 'checked' : '' }}>
                {{ $tag->name }}
            </label><br>
        @endforeach
    </div>

    <button type="submit">Обновить</button>
</form>
