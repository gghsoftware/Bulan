{{-- resources/views/client/profile/edit.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Edit Profile — Bulan Water District</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet"/>
  <style> body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800">

  <header class="sticky top-0 z-30 border-b bg-white/90 backdrop-blur">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-4 flex items-center gap-3">
      <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Edit Profile</h1>
      <a href="{{ route('client.dashboard') }}" class="ml-auto text-sm text-blue-700 hover:underline">Back to Dashboard</a>
    </div>
  </header>

  <main class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-8">
    {{-- Flash --}}
    @if (session('success'))
      <div class="mb-6 rounded-xl border border-green-300 bg-green-50 p-3 text-green-800">
        {{ session('success') }}
      </div>
    @endif

    {{-- Global errors --}}
    @if ($errors->any())
      <div class="mb-6 rounded-xl border border-red-300 bg-red-50 p-3 text-red-800">
        <p class="font-semibold mb-1">Please fix the following:</p>
        <ul class="list-disc list-inside text-sm">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('profile.update') }}" method="post" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      @csrf
      @method('PUT')

      <section class="lg:col-span-2 rounded-2xl border bg-white shadow-sm p-6">
        <h2 class="text-lg font-semibold text-slate-900">Personal Information</h2>

        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="first_name" class="sr-only">First Name</label>
            <input id="first_name" name="first_name" type="text"
                   value="{{ old('first_name', $user->first_name) }}" placeholder="First Name"
                   class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"/>
            @error('first_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>

          <div>
            <label for="last_name" class="sr-only">Last Name</label>
            <input id="last_name" name="last_name" type="text"
                   value="{{ old('last_name', $user->last_name) }}" placeholder="Last Name"
                   class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"/>
            @error('last_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>

          <div>
            <label for="middle_name" class="sr-only">Middle Name</label>
            <input id="middle_name" name="middle_name" type="text"
                   value="{{ old('middle_name', $user->middle_name) }}" placeholder="Middle Name (optional)"
                   class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"/>
            @error('middle_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>

          <div>
            <label for="suffix" class="sr-only">Suffix</label>
            <input id="suffix" name="suffix" type="text"
                   value="{{ old('suffix', $user->suffix) }}" placeholder="Suffix (e.g., Jr., III)"
                   class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"/>
            @error('suffix') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="email" class="sr-only">Email</label>
            <input id="email" name="email" type="email" required
                   value="{{ old('email', $user->email) }}" placeholder="Email"
                   class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"/>
            @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>

          <div>
            <label for="phone" class="sr-only">Phone</label>
            <input id="phone" name="phone" type="text"
                   value="{{ old('phone', $user->phone) }}" placeholder="Phone"
                   class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"/>
            @error('phone') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>

          <div class="sm:col-span-2">
            <label for="address" class="sr-only">Address</label>
            <input id="address" name="address" type="text"
                   value="{{ old('address', $user->address) }}" placeholder="Address"
                   class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"/>
            @error('address') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>
        </div>
      </section>

      <section class="rounded-2xl border bg-white shadow-sm p-6">
        <h2 class="text-lg font-semibold text-slate-900">Change Password</h2>
        <p class="mt-2 text-sm text-slate-500">Leave blank to keep your current password.</p>

        <div class="mt-4 space-y-4">
          <div>
            <label for="password" class="sr-only">New Password</label>
            <input id="password" name="password" type="password" minlength="6"
                   placeholder="New Password"
                   class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"/>
            @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="password_confirmation" class="sr-only">Confirm New Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" minlength="6"
                   placeholder="Confirm New Password"
                   class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"/>
          </div>
        </div>

        <button type="submit"
                class="mt-6 w-full sm:w-auto px-6 py-3 rounded-xl bg-[#1e2f7a] text-white text-base font-semibold hover:bg-[#1a286b] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600">
          Save Changes
        </button>
      </section>
    </form>
  </main>

  <footer class="border-t bg-white">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-6 text-center text-xs sm:text-sm text-slate-500">
      © {{ now()->year }} Bulan Water District. All rights reserved.
    </div>
  </footer>

  <script>
    // Optional: simple confirm if password fields mismatch
    document.querySelector('form')?.addEventListener('submit', (e) => {
      const p1 = document.getElementById('password')?.value || '';
      const p2 = document.getElementById('password_confirmation')?.value || '';
      if (p1 || p2) {
        if (p1.length && p1.length < 6) {
          e.preventDefault(); alert('Password must be at least 6 characters.'); return;
        }
        if (p1 !== p2) {
          e.preventDefault(); alert('Passwords do not match.'); return;
        }
      }
    });
  </script>
</body>
</html>
