<x-layout>
    <section class="auth auth--login" aria-labelledby="login-title">
        <h1 id="login-title">Registrate</h1>

        @if (session('feedback.message'))
            <p class="auth__feedback" role="alert">
                {{ session('feedback.message') }}
            </p>
        @endif

        <form class="auth__form" action="{{ route('auth.register.submit') }}" method="POST">
            @csrf

            <div class="auth__field">
                <label for="name">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name">
            </div>

            <div class="auth__field">
                <label for="email">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email">
            </div>

            <div class="auth__field">
                <label for="password">Contraseña</label>
                <input id="password" name="password" type="password" autocomplete="current-password">
            </div>

            <div class="auth__field">
                <label for="password_confirmation">Repetir la contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password_confirmation" autocomplete="current-password_confirmation">
            </div>

            <button type="submit">Ingresar</button>
        </form>

        <p>
            Ya tenés una cuenta?
            <a href="<?= route('auth.login') ?>">Inicia sesión acá</a>
        </p>
    </section>
</x-layout>

