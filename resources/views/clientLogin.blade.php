<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <style> body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif; } </style>
</head>
<body class="min-h-screen grid place-items-center bg-[#b3c9ff] overflow-hidden">

  <div aria-hidden="true" class="absolute inset-0 -z-10 bg-center bg-cover opacity-50"
       style="background-image:url('https://storage.googleapis.com/a1aa/image/93b9ae4b-e8ee-4239-c2b5-dfa51ae737b9.jpg')"></div>
  <div class="absolute inset-0 -z-10 bg-white/10"></div>

  <main class="w-full max-w-md px-6">
    <section aria-labelledby="login-title" class="relative z-10 flex flex-col items-center">
      <img src="https://storage.googleapis.com/a1aa/image/39001ea1-193a-4c2c-a1b7052e8f02.jpg"
           alt="Logo" class="mb-6 h-24 w-24" />

      <h1 id="login-title" class="mb-2 text-2xl font-semibold text-slate-900">Log In</h1>

      {{-- Flash success --}}
      @if (session('success'))
        <div class="w-full mb-4 rounded-xl border border-green-300 bg-green-50 p-3 text-green-800">
          {{ session('success') }}
        </div>
      @endif

      {{-- Errors --}}
      @if ($errors->any())
        <div class="w-full mb-4 rounded-xl border border-red-300 bg-red-50 p-3 text-red-800">
          <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('login.attempt') }}" method="post" class="w-full space-y-5">
        @csrf

        <div>
          <label for="email" class="sr-only">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" required
                 placeholder="Email"
                 class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800
                        placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600" />
        </div>

        <div>
          <label for="password" class="sr-only">Password</label>
          <input id="password" name="password" type="password" required
                 placeholder="Password"
                 class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800
                        placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600" />
        </div>

        <div class="flex items-center justify-between">
          <label class="flex items-center text-sm text-slate-700">
            <input type="checkbox" name="remember" class="mr-2 rounded border-slate-300">
            Remember me
          </label>
          <a href="#" class="text-sm text-blue-700 hover:underline">Forgot password?</a>
        </div>

        <button type="submit"
                class="block w-48 mx-auto py-3 rounded-xl bg-[#1e2f7a] text-white text-lg font-semibold
                       hover:bg-[#1a286b] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600">
          Log In
        </button>

        <p class="mt-4 text-center text-sm text-slate-700">
          Don’t have an account?
          <a href="{{ route('register') }}" class="text-blue-700 font-semibold hover:underline">Register</a>
        </p>
      </form>
    </section>
  </main>
</body>
</html>
