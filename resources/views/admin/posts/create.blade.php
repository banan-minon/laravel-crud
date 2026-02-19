<h1>Создать пост</h1>

<form method="POST" action="{{ route('admin.posts.store') }}">
    @csrf

    <div>
        <label>Заголовок</label>
        <input type="text" name="title">
    </div>

    <div>
        <label>Контент</label>
        <textarea name="content"></textarea>
    </div>

    <div>
        <label>Теги</label><br>

        @foreach($tags as $tag)
            <label>
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}">
                {{ $tag->name }}
            </label><br>
        @endforeach
    </div>

    <button type="submit">Сохранить</button>
</form>
