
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

            <a href="{{ route('users.capitals', $user->username) }}"
               class="list-group-item list-group-item-action">

                {{ $user->name }}

                ({{ $user->username }})

                @if($user->is_admin)
                    <span>
                        Администратор
                    </span>
                @endif

            </a>

        @endforeach
    </div>
</div>
</body>
</html>
