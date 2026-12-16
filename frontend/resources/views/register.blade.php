
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite('resources/css/global.css')
    @vite('resources/css/app.css')

    <title>Sign Up | Finex</title>
</head>
<body>
    <main>
        <section>
            <div class="hero">
                <img src="{{ asset('assets/images/FinexPrimary.png') }}" alt="Finex Logo">
            </div>

            <div class="form d-flex align-items-center flex-column">
                <form class="form-input" method="POST" action="{{ route('register.submit') }}">
                    @csrf

                    <h1>Sign up</h1>
                    <p>Create your account here</p>

                    @if ($errors->any())
                        <div class="form-errors" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <input
                        type="text"
                        name="name"
                        placeholder="Full Name"
                        value="{{ old('name') }}"
                        maxlength="255"
                        autocomplete="name"
                        required
                    >

                    <input
                        type="email"
                        name="email"
                        placeholder="Email Address"
                        value="{{ old('email') }}"
                        maxlength="255"
                        autocomplete="email"
                        required
                    >

                    <input
                        type="password"
                        name="password"
                        placeholder="Password (Min. 8 Characters)"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Confirm Password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                    <button type="button" class="google">
                        <i class="bi bi-google"></i> Sign up with Google
                    </button>

                    <button type="submit" class="signin">
                        Create Account
                    </button>
                </form>

                <p>
                    <a href="{{ route('login') }}">
                        Already have an Account? Sign in
                    </a>
                </p>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
