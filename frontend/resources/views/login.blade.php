
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/css/global.css')
    @vite('resources/css/app.css')

    <title>Sign in</title>
</head>
<body>
    <main>
        <section>
            <div class="hero">
                <img src="{{ asset('assets/images/FinexPrimary.png') }}" alt="Logo">
            </div>

            <div class="form d-flex align-items-center flex-column">
                <form class="form-input" method="POST" action="{{ route('login.submit') }}">
                    @csrf

                    <h1>Sign in</h1>
                    <p>Enter your email and password here</p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <input
                        type="email"
                        name="email"
                        placeholder="Email"
                        value="{{ old('email') }}"
                        required
                    >

                    <div class="password-wrapper position-relative w-100">
                        <input
                            type="password"
                            name="password"
                            id="loginPassword"
                            placeholder="Password"
                            class="w-100"
                            style="padding: 0 40px;"
                            required
                        >
                        <button
                            type="button"
                            id="togglePassword"
                            class="btn-toggle-password position-absolute top-50 end-0 translate-middle-y me-3 border-0 bg-transparent p-0"
                            aria-label="Toggle password visibility"
                        >
                            <i class="bi bi-eye-fill" id="togglePasswordIcon"></i>
                        </button>
                    </div>

                    <p class="pt-3 d-flex w-100 justify-content-end">
                        <a href="">Forgot Password?</a>
                    </p>

                    <button type="submit" class="signin">Sign in</button>

                    <button type="button" class="google">
                        <i class="bi bi-google"></i> Sign in with google
                    </button>
                </form>

                <p><a href="{{ route('register') }}">Dont have an Account? Sign up</a></p>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    const loginPassword = document.getElementById('loginPassword');
    const togglePassword = document.getElementById('togglePassword');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');

    if (loginPassword && togglePassword && togglePasswordIcon) {
        togglePassword.addEventListener('click', () => {
            const isPassword = loginPassword.type === 'password';
            loginPassword.type = isPassword ? 'text' : 'password';

            if (isPassword) {
                togglePasswordIcon.classList.replace('bi-eye-fill', 'bi-eye-slash-fill');
            } else {
                togglePasswordIcon.classList.replace('bi-eye-slash-fill', 'bi-eye-fill');
            }
        });
    }
    </script>
</body>
</html>
