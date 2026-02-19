<a href="{{ route('admin.posts.create') }}">Создать пост</a>

@foreach($posts as $post)
    <div>
        <h3>{{ $post->title }}</h3>

        <a href="{{ route('admin.posts.edit', $post) }}">Редактировать</a>

        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}">
            @csrf
            @method('DELETE')
            <button>Удалить</button>
        </form>
    </div>
@endforeach
