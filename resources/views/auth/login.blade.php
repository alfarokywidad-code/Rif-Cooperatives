<x-guest-layout>
    <h1>Welcome back</h1>
    <p class="sub">Sign in to follow your orders.</p>

    <x-auth-session-status class="field" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ show: false }">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" placeholder="you@example.com" required autofocus>
            <x-input-error :messages="$errors->get('email')" class="err" />
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input class="input" id="password" name="password" type="password" :type="show ? 'text' : 'password'" autocomplete="current-password" placeholder="Your password" required>
            <x-input-error :messages="$errors->get('password')" class="err" />
        </div>

        <label class="check"><input type="checkbox" x-model="show"> Show password</label>
        <label class="check"><input type="checkbox" name="remember"> Remember me</label>

        <button type="submit" class="btn">Sign in</button>
    </form>

    @if (Route::has('password.request'))
        <p class="alt"><a href="{{ route('password.request') }}">Forgot your password?</a></p>
    @endif
    <p class="alt">New here? <a href="{{ route('register') }}">Create an account</a></p>
</x-guest-layout>