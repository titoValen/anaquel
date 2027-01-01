<x-layout>
    <section class="auth auth--login" aria-labelledby="login-title">
        <h1 id="login-title">Iniciar sesión</h1>

        @if (session('feedback.message'))
            <p class="auth__feedback" role="alert">
                {{ session('feedback.message') }}
            </p>
        @endif

        <form class="auth__form" action="{{ route('auth.login.submit') }}" method="POST">
            @csrf

            <div class="auth__field">
                <label for="email">Correo electrónico</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                >
            </div>

            <div class="auth__field">
                <label for="password">Contraseña</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                >
            </div>

            <button type="submit">Ingresar</button>
        </form>

        <p>
            No tenés una cuenta?
            <a href="<?= route('auth.register') ?>">Registrate acá</a>
        </p>
    </section>
</x-layout>
