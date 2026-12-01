@extends('layouts.app')

@section('title', 'Entrar')

@section('content')
    <section class="panel login" aria-labelledby="login-title">
        <header>
            <h1 id="login-title">Entrar</h1>
            <p class="muted">Acesse sua conta para gerenciar enquetes.</p>
        </header>
        <form class="form-stack" method="POST" action="{{ route('login') }}">
            @csrf
            <label class="field" for="email">
                E-mail
                <input id="email" class="control" name="email" type="email" value="{{ old('email') }}" autocomplete="username" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror required>
            </label>
            @error('email')<p id="email-error" class="error-text" role="alert">{{ $message }}</p>@enderror
            <label class="field" for="password">
                Senha
                <input id="password" class="control" name="password" type="password" autocomplete="current-password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror required>
            </label>
            @error('password')<p id="password-error" class="error-text" role="alert">{{ $message }}</p>@enderror
            <div class="actions">
                <button type="submit" class="button button-primary">Entrar</button>
                @if (Route::has('password.request'))
                    <a class="text-link small" href="{{ route('password.request') }}">Esqueci minha senha</a>
                @endif
            </div>
        </form>
    </section>
@endsection
