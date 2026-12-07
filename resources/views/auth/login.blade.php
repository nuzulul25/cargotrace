
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f7f9fc;
        }

        .login-gradient {
            background: linear-gradient(110deg, #3478f6, #7650f5);
        }

        .login-shadow {
            box-shadow: 0 15px 40px rgba(83, 99, 245, .12);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-5">

    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <div class="w-16 h-16 login-gradient rounded-2xl flex items-center justify-center text-3xl text-white shadow-lg mx-auto mb-4">
                📦
            </div>

            <h1 class="text-3xl font-extrabold text-slate-900">
                Cargo<span class="text-blue-600">Trace</span>
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Global Logistics Management System
            </p>
        </div>

        <div class="bg-white rounded-3xl p-8 border border-slate-100 login-shadow">

            <div class="mb-7">
                <h2 class="text-2xl font-extrabold text-slate-800">
                    Welcome Back!
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    Silakan login untuk melanjutkan ke CargoTrace.
                </p>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-3 mb-5 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-3 mb-5 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                {{-- EMAIL --}}
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="Masukkan email"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                    >
                </div>

                {{-- PASSWORD --}}
                <div class="mb-3">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="Masukkan password"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                    >
                </div>

                {{-- REGISTER LINK --}}
                <div class="text-sm mb-6">
                    <span class="text-slate-500">
                        Don't have an account?
                    </span>

                    <a href="{{ url('/register') }}"
                       class="text-blue-600 font-bold hover:text-purple-600 transition">
                        Register here
                    </a>
                </div>

                {{-- REMEMBER ME --}}
                <label class="flex items-center gap-2 text-sm text-slate-500 mb-6">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                    >
                    Remember me
                </label>

                {{-- LOGIN BUTTON --}}
                <button
                    type="submit"
                    class="w-full login-gradient hover:opacity-90 text-white py-3.5 rounded-xl font-bold text-sm shadow-lg transition"
                >
                    Login to Dashboard
                </button>
            </form>

        </div>

        <p class="text-center text-xs text-slate-400 mt-6">
            © {{ date('Y') }} CargoTrace. All Rights Reserved.
        </p>

    </div>

</body>
</html>
