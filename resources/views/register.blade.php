<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Create User</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <style> body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif; } </style>
</head>
<body class="min-h-screen grid place-items-center bg-[#b3c9ff] overflow-hidden">

  <div aria-hidden="true" class="absolute inset-0 -z-10 bg-center bg-cover opacity-50"
       style="background-image:url('https://storage.googleapis.com/a1aa/image/93b9ae4b-e8ee-4239-c2b5-dfa51ae737b9.jpg')"></div>
  <div class="absolute inset-0 -z-10 bg-white/10"></div>

  <main class="w-full max-w-md px-6">
    <section aria-labelledby="register-title" class="relative z-10 flex flex-col items-center">
      <img src="https://storage.googleapis.com/a1aa/image/39001ea1-193a-4c2c-a1b7052e8f02.jpg"
           alt="Logo" class="mb-6 h-24 w-24" />

      <h1 id="register-title" class="mb-2 text-2xl font-semibold text-slate-900">Create an Account</h1>

      {{-- Flash success --}}
      @if (session('success'))
        <div class="w-full mb-4 rounded-xl border border-green-300 bg-green-50 p-3 text-green-800">
          {{ session('success') }}
        </div>
      @endif

      {{-- Global validation summary (optional) --}}
      @if ($errors->any())
        <div class="w-full mb-4 rounded-xl border border-red-300 bg-red-50 p-3 text-red-800">
          <p class="font-semibold mb-1">Please fix the following:</p>
          <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      {{-- IMPORTANT: posts to users.store (resource controller) --}}
      <form action="{{ route('users.store') }}" method="post" class="w-full space-y-5" novalidate>
        @csrf



        {{-- Names (controller computes full_name from first/last) --}}
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label for="first_name" class="sr-only">First Name</label>
            <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}"
                   placeholder="First Name"
                   class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800
                          placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600" />
            @error('first_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="last_name" class="sr-only">Last Name</label>
            <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}"
                   placeholder="Last Name"
                   class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800
                          placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600" />
            @error('last_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>
        </div>

        {{-- Optional middle/suffix (supported by your model) --}}
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label for="middle_name" class="sr-only">Middle Name</label>
            <input id="middle_name" name="middle_name" type="text" value="{{ old('middle_name') }}"
                   placeholder="Middle Name (optional)"
                   class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800
                          placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600" />
          </div>
          <div>
            <label for="suffix" class="sr-only">Suffix</label>
            <input id="suffix" name="suffix" type="text" value="{{ old('suffix') }}"
                   placeholder="Suffix (e.g., Jr., III)"
                   class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800
                          placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600" />
          </div>
        </div>

        {{-- Email --}}
        <div>
          <label for="email" class="sr-only">Email</label>
          <input id="email" name="email" type="email" required value="{{ old('email') }}"
                 placeholder="Email"
                 class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800
                        placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600" />
          @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Address --}}
        <div>
          <label for="address" class="sr-only">Address</label>
          <input id="address" name="address" type="text" value="{{ old('address') }}"
                 placeholder="Address"
                 class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800
                        placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600" />
          @error('address') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Phone --}}
        <div>
          <label for="phone" class="sr-only">Phone Number</label>
          <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                 placeholder="Phone Number"
                 class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800
                        placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600" />
          @error('phone') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Password (controller expects "password", stores to password_hash) --}}
        <div>
          <label for="password" class="sr-only">Password</label>
          <input id="password" name="password" type="password" required minlength="6"
                 placeholder="Password"
                 class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800
                        placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600" />
          @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Confirm Password (client-side only; optional to validate server-side) --}}
        <div>
          <label for="password_confirmation" class="sr-only">Confirm Password</label>
          <input id="password_confirmation" name="password_confirmation" type="password" minlength="6"
                 placeholder="Confirm Password"
                 class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800
                        placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600" />
        </div>

        <button type="submit"
                class="block w-48 mx-auto py-3 rounded-xl bg-[#1e2f7a] text-white text-lg font-semibold
                       hover:bg-[#1a286b] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600">
          Create User
        </button>

        <p class="mt-4 text-center text-sm text-slate-700">
          Already have an account?
          <a href="{{ route('login') }}" class="text-blue-700 font-semibold hover:underline">Log in</a>
        </p>
      </form>
    </section>
  </main>

  {{-- Optional: client-side check for password match --}}
  <script>
    const form = document.querySelector('form');
    form?.addEventListener('submit', (e) => {
      const p1 = document.getElementById('password')?.value || '';
      const p2 = document.getElementById('password_confirmation')?.value || '';
      if (p2 && p1 !== p2) {
        e.preventDefault();
        alert('Passwords do not match.');
      }
    });
  </script>
</body>
</html>
