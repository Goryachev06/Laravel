
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Пользователи</title>
    <link href="{{ mix('css/styles.css') }}"
          rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1>Все пользователи</h1>

    <a href="{{ route('capitals.index') }}"
       class="btn btn-secondary mb-4">
        На главную
    </a>

    
    <div class="list-group">

        @foreach($users as $user)

            <div class="list-group-item d-flex
                        justify-content-between align-items-center">

                <div>
                    <a href="{{ route('users.capitals', $user->username) }}">
                        <strong>{{ $user->name }}</strong>
                    </a>

                    <span class="text-muted">
                        ({{ $user->username }})
                    </span>

                    @if($user->is_admin)
                        <span class="badge" style="color: red">
                            Администратор
                        </span>
                    @endif
                </div>

                @auth
                    @if(auth()->id() !== $user->id)

                        @if(in_array($user->id, $friendIds))

                            <form method="POST"
                                action="{{ route('friends.destroy', $user->username) }}">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-outline-danger"
                                        type="submit">
                                    Удалить из друзей
                                </button>
                            </form>

                        @else

                            <form method="POST"
                                action="{{ route('friends.store', $user->username) }}">
                                @csrf

                                <button class="btn btn-success"
                                        type="submit">
                                    Добавить в друзья
                                </button>
                            </form>

                        @endif

                    @endif
                @endauth

            </div>

        @endforeach

    </div>

</div>
</body>
</html>
