<x-layout>
    <section class="account" aria-labelledby="account-title">
        <h1 id="account-title">Mi cuenta</h1>

        @if (session('feedback.message'))
            <p class="account__feedback" role="status">
                {{ session('feedback.message') }}
            </p>
        @endif

        @auth
            <p>Sesión iniciada como <strong>{{ auth()->user()->email }}</strong>.</p>
        @endauth

        <form action="{{ route('auth.logout') }}" method="POST">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </section>
</x-layout>
