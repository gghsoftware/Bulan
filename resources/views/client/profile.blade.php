{{-- resources/views/client/profile/show.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>My Profile — Bulan Water District</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet"/>
  <style> body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800">

  <header class="sticky top-0 z-30 border-b bg-white/90 backdrop-blur">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-4 flex items-center gap-3">
      <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">My Profile</h1>
      <a href="{{ route('client.dashboard') }}" class="ml-auto text-sm text-blue-700 hover:underline">
        Back to Dashboard
      </a>
    </div>
  </header>

  <main class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-8">
    @if (session('success'))
      <div class="mb-6 rounded-xl border border-green-300 bg-green-50 p-3 text-green-800">
        {{ session('success') }}
      </div>
    @endif

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Profile card -->
      <article class="lg:col-span-2 rounded-2xl border bg-white shadow-sm p-6">
        <div class="flex items-start gap-4">
          <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-extrabold text-slate-900">
              {{ $user->full_name ?? trim(($user->first_name ?? '').' '.($user->last_name ?? '')) ?: 'Unnamed User' }}
            </h2>
            <p class="mt-1 text-sm text-slate-500">Public ID: <span class="font-medium">{{ $user->public_id }}</span></p>
          </div>
          <a href="{{ route('profile.edit') }}"
             class="inline-flex items-center gap-2 rounded-xl bg-[#1e2f7a] text-white px-4 py-2 text-sm font-semibold hover:bg-[#1a286b]">
            Edit Profile
          </a>
        </div>

        <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
          <div>
            <dt class="text-slate-500">First Name</dt>
            <dd class="font-medium">{{ $user->first_name ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-slate-500">Last Name</dt>
            <dd class="font-medium">{{ $user->last_name ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-slate-500">Middle Name</dt>
            <dd class="font-medium">{{ $user->middle_name ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-slate-500">Suffix</dt>
            <dd class="font-medium">{{ $user->suffix ?? '—' }}</dd>
          </div>
          <div class="sm:col-span-2">
            <dt class="text-slate-500">Email</dt>
            <dd class="font-medium break-all">{{ $user->email }}</dd>
          </div>
          <div>
            <dt class="text-slate-500">Phone</dt>
            <dd class="font-medium">{{ $user->phone ?? '—' }}</dd>
          </div>
          <div class="sm:col-span-2">
            <dt class="text-slate-500">Address</dt>
            <dd class="font-medium">{{ $user->address ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-slate-500">Account Number</dt>
            <dd class="font-medium capitalize">{{ $user->public_id?? '_' }}</dd>
          </div>
          <div>
            <dt class="text-slate-500">Status</dt>
            <dd class="font-medium capitalize">{{ $user->status ?? 'active' }}</dd>
          </div>
          <div class="sm:col-span-2">
            <dt class="text-slate-500">Member Since</dt>
            <dd class="font-medium">
              {{ optional($user->created_at)->format('F d, Y g:i A') ?? '—' }}
            </dd>
          </div>
        </dl>
      </article>

      <!-- Quick actions -->
      <aside class="rounded-2xl border bg-white shadow-sm p-6">
        <h3 class="text-lg font-bold text-slate-900">Quick Actions</h3>
        <div class="mt-4 space-y-3">
          <a href="{{ route('requests.index') }}"
             class="block rounded-xl border px-4 py-2 text-sm hover:bg-slate-50">
            My Service Requests
          </a>
          <a href="{{ route('announcements.client') }}"
             class="block rounded-xl border px-4 py-2 text-sm hover:bg-slate-50">
            View Announcements
          </a>
          <form action="{{ route('logout') }}" method="post">
            @csrf
            <button class="w-full rounded-xl border px-4 py-2 text-sm hover:bg-slate-50">
              Log out
            </button>
          </form>
        </div>
      </aside>
    </section>
  </main>

  <footer class="border-t bg-white">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-6 text-center text-xs sm:text-sm text-slate-500">
      © {{ now()->year }} Bulan Water District. All rights reserved.
    </div>
  </footer>
</body>
</html>
