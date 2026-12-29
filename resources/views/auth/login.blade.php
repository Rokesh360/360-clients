<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login - 360 Clients</title>
    <link rel="icon" type="image/webp" href="{{ asset('assets/images/360degreeinfo.webp') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>

<body>
    <div class="shell">
        <section class="welcome">
            <img class="welcome-logo" src="{{ asset('assets/images/360degreeinfo.webp') }}" alt="360 Degree Info">
            <div class="welcome-copy">
                <div class="eyebrow"><span></span> CLIENT INTELLIGENCE</div>
                <h1>One view Every connection</h1>
                <p>Organize industries, categories and client<br>relationships in your 360 workspace.</p>
            </div>
            <div class="welcome-footer">360 Degree Info</div>
        </section>
        <main class="panel">
            <div class="box">
                <div class="access-label">ADMIN ACCESS</div>
                <h2>Welcome back</h2>
                <p class="subtitle">Sign in to continue to your workspace.</p>
                @if($errors->any())<div id="login-error" data-message="{{ $errors->first() }}"></div>@endif
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="field">
                        <label for="username">Username</label>
                        <input id="username" name="username" value="{{ old('username') }}" placeholder="Enter your username" required>
                    </div>
                    <div class="field">
                        <label for="password">Password</label>
                        <div class="password-wrap">
                            <input id="password" type="password" name="password" placeholder="Enter your password" required>
                            <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-5 9.5-5 9.5 5 9.5 5-3.5 5-9.5 5-9.5-5-9.5-5Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                            </button>
                        </div>
                    </div>
                    <button class="submit-button" type="submit"><span>Sign in to dashboard</span><b>→</b></button>
                </form>
                <p class="restricted">Access is limited to authorized administrators.</p>
            </div>
            <footer class="panel-footer"><span>© 2026 360 Degree Info</span><span>Private workspace</span></footer>
        </main>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="{{ asset('js/login.js') }}"></script>
</body>

</html>