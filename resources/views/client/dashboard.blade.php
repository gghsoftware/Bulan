{{-- resources/views/client/dashboard.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Dashboard — Bulan Water District</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"/>
  <style>
    :root { --brand:#2B6AC9; --ink:#0B2B5B; }
    body { font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,sans-serif; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800">

  <!-- Header -->
  <header class="sticky top-0 z-30 border-b bg-white/90 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-3 flex items-center gap-3">
      <img src="https://i.imgur.com/B0bM5z4.png" alt="BWD" class="h-9 w-9 object-contain" onerror="this.style.display='none'"/>
      <h1 class="text-xl sm:text-2xl font-extrabold text-[var(--ink)]">Bulan Water District</h1>
      <span class="ml-auto text-xs sm:text-sm text-slate-500">Client Dashboard</span>
    </div>
  </header>

  <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">

    <!-- Welcome -->
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <article class="lg:col-span-2 rounded-2xl border bg-white shadow-sm p-6">
        <h2 class="text-2xl font-extrabold text-[var(--ink)]">
          Welcome{{ $user?->first_name ? ', '.$user->first_name : '' }}!
        </h2>
        <p class="mt-2 text-slate-700 leading-relaxed">
          The Bulan Water District is a government-run organization that provides water services to the people of Bulan, a town in the Philippines. Its main job is to ensure that residents have access to safe and clean drinking water. The district manages the water supply system, works on building and improving water facilities, and encourages the community to save water. By focusing on sustainability and the well-being of its residents, the Bulan Water District helps improve the quality of life in the area by making sure everyone has reliable access to clean water.
        </p>
        <div class="mt-4 flex flex-wrap gap-2">
          <a href="{{ route('requests.index') }}"
             class="inline-flex items-center gap-2 rounded-full bg-[var(--brand)] text-white px-4 py-2 text-sm font-semibold hover:brightness-95">
            + New Service Request
          </a>
          <a href="{{ route('announcements.client') }}"
             class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm hover:bg-slate-50">
            View All Announcements →
          </a>
        </div>
      </article>

      <!-- Quick Info -->
      <aside class="rounded-2xl border bg-white shadow-sm p-6">
        <h3 class="text-lg font-bold text-[var(--ink)]">Account</h3>
        <dl class="mt-3 space-y-2 text-sm">
          <div class="flex justify-between"><dt class="text-slate-500">Name</dt><dd class="font-medium">{{ $user->full_name ?? trim(($user->first_name ?? '').' '.($user->last_name ?? '')) ?: '—' }}</dd></div>
          <div class="flex justify-between"><dt class="text-slate-500">Email</dt><dd class="font-medium">{{ $user->email }}</dd></div>
          <div class="flex justify-between"><dt class="text-slate-500">Role</dt><dd class="font-medium capitalize">{{ $user->role ?? 'user' }}</dd></div>
          <div class="flex justify-between"><dt class="text-slate-500">Status</dt><dd class="font-medium capitalize">{{ $user->status ?? 'active' }}</dd></div>
        </dl>
        <form class="mt-4" action="{{ route('logout') }}" method="post">
          @csrf
          <button class="w-full rounded-xl border px-4 py-2 text-sm hover:bg-slate-50">Log out</button>
        </form>
      </aside>
    </section>

    <!-- Announcements -->
    <section class="mt-10">
      <div class="flex items-end justify-between gap-4 flex-wrap">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-[var(--ink)]">Latest Announcements</h2>
        <a href="{{ route('announcements.client') }}" class="text-sm text-[var(--brand)] font-semibold hover:underline">See all</a>
      </div>

      <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
        @forelse ($announcements as $a)
          <article class="flex flex-col overflow-hidden rounded-2xl border border-[color:rgb(43_106_201_/_0.35)] bg-white shadow-sm h-full">
            <div class="p-4 sm:p-5 flex flex-col grow">
              <p class="text-[11px] sm:text-xs text-slate-500">
                {{ optional($a->date)->format('F d, Y') ?? '—' }}
              </p>

              <h3 class="mt-1 text-[var(--brand)] font-extrabold text-lg sm:text-xl">
                <a href="{{ route('announcements.show', $a) }}" class="hover:underline">
                  {{ $a->title }}
                </a>
              </h3>

              @if (!empty($a->image_url))
                <div class="mt-3 rounded overflow-hidden aspect-[16/9] bg-slate-100">
                  <img src="{{ $a->image_url }}" alt="Poster for {{ $a->title }}" class="h-full w-full object-cover">
                </div>
              @endif

              <p class="mt-2 text-slate-700 leading-relaxed">
                {{ \Illuminate\Support\Str::limit(strip_tags($a->description), 160) }}
              </p>

              <div class="mt-4">
                <a href="{{ route('announcements.show', $a) }}"
                   class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm hover:bg-slate-50">
                  Read more →
                </a>
              </div>
            </div>
          </article>
        @empty
          <p class="text-slate-500 py-10">No announcements yet.</p>
        @endforelse
      </div>
    </section>
  </main>

  <footer class="border-t bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6 text-center text-xs sm:text-sm text-slate-500">
      © {{ now()->year }} Bulan Water District. All rights reserved.
    </div>
  </footer>
</body>
</html>
