
<section id="comments" class="mt-5 mb-5">

    <h3 class="mb-4">Комментарии</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @forelse($capital->comments as $comment)

        <div class="card mb-3
            {{ in_array($comment->user_id, $friendIds)
                ? 'border-success border-2'
                : '' }}">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <strong>
                        {{ $comment->user->name ?? 'Неизвестный пользователь' }}
                    </strong>

                    <small class="text-muted">
                        {{ $comment->created_at->format('d.m.Y H:i') }}
                    </small>

                </div>

                @if(in_array($comment->user_id, $friendIds))
                    <span class="badge bg-success mt-2">
                        Ваш друг
                    </span>
                @endif

                <p class="mt-3 mb-0">
                    {{ $comment->body }}
                </p>

            </div>
        </div>

    @empty
        <p class="text-muted">
            Комментариев пока нет.
        </p>
    @endforelse

    @auth

        <h4 class="mt-4">Оставить комментарий</h4>

        <form method="POST"
              action="{{ route('comments.store', $capital) }}">

            @csrf

            <div class="mb-3">
                <textarea
                    name="body"
                    class="form-control @error('body') is-invalid @enderror"
                    rows="4"
                    maxlength="2000"
                    required>{{ old('body') }}</textarea>

                @error('body')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Отправить комментарий
            </button>

        </form>

    @else

        <p>
            Чтобы оставить комментарий,
            <a href="{{ route('login') }}">
                войдите в аккаунт
            </a>.
        </p>

    @endauth

</section>
