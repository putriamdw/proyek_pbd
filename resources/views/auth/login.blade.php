<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PBD Project</title>

    <!-- Font & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <h1><i class="fa-solid fa-database"></i> PBD Project</h1>
            <p class="subtitle">Silakan login untuk melanjutkan</p>

            {{-- Session Error --}}
            @if(session('error'))
                <div class="error-message">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="error-message">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li><i class="fa-solid fa-circle-exclamation"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Login --}}
            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <div class="input-group">
                    <i class="fa-solid fa-user"></i>
                    <input 
                        type="text" 
                        name="username" 
                        placeholder="Username" 
                        value="{{ old('username') }}" 
                        required 
                        autofocus
                    >
                </div>

                <div class="input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input 
                        type="password" 
                        name="password" 
                        placeholder="Password" 
                        required
                    >
                </div>

                <button type="submit" class="btn-login">Masuk</button>
            </form>

            <p class="info-text">
                Belum punya akun? <br> Hubungi admin untuk pendaftaran.
            </p>
        </div>
    </div>
</body>
</html>
