{{-- resources/views/client/announcement.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Bulan Water District — Announcements</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"/>
  <style>
    :root { --brand:#2B6AC9; --ink:#0B2B5B; }
    body { font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,sans-serif; }
    @media (prefers-reduced-motion: reduce) { *{animation:none!important;transition:none!important} }

    /* Modal (no JS) using :target */
    .modal { display:none; }
    .modal:target { display:flex; }

    /* Prevent background scroll when modal open on iOS-like browsers (best-effort w/ :target) */
    .has-modal:target ~ .page { overflow:hidden; height:100vh; }
  </style>
</head>
<body class="bg-white text-[16px] sm:text-[17px] md:text-[18px] text-slate-800">

  <!-- Header -->
  <header class="sticky top-0 z-40 border-b bg-white/90 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-3 sm:py-4 flex items-center gap-3 sm:gap-4">
      <img src="https://i.imgur.com/B0bM5z4.png" alt="BWD" class="h-9 w-9 sm:h-10 sm:w-10 object-contain" onerror="this.style.display='none'"/>
      <div class="flex-1 min-w-0">
        <h1 class="truncate text-xl sm:text-2xl lg:text-3xl font-extrabold text-[var(--ink)]">Bulan Water District</h1>
        <p class="text-xs sm:text-sm text-slate-500">Public Service Announcements</p>
      </div>
    </div>
  </header>

  <!-- Main Page Wrapper (used by has-modal trick) -->
  <div id="page" class="page">

    <!-- Content -->
    <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10 lg:py-12">
      <div class="flex items-end justify-between gap-4 flex-wrap">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[var(--ink)]">Latest Announcements</h2>
        <span class="text-xs sm:text-sm text-slate-500">Updated regularly</span>
      </div>

      <!-- Announcement Grid -->
      <section class="mt-6 sm:mt-8 grid grid-cols-1 gap-6 sm:gap-8 lg:gap-10 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($announcements as $a)
          @php
            $modalId = 'a-' . $a->id;
          @endphp

          <article class="flex flex-col overflow-hidden rounded-2xl border border-[color:rgb(43_106_201_/_0.5)] bg-white shadow-sm h-full">
            <div class="bg-[var(--brand)] text-white text-center font-extrabold text-base sm:text-lg md:text-xl py-2 tracking-wide">
              IMPORTANT
            </div>
            <div class="p-4 sm:p-5 flex flex-col grow">
              <p class="text-[11px] sm:text-xs text-slate-500">
                {{ optional($a->date)->format('F d, Y') ?? '—' }}
              </p>

              <h3 class="mt-1 text-[var(--brand)] font-extrabold text-lg sm:text-xl">
                <a href="{{ route('announcements.show', $a) }}" class="hover:underline">
                  {{ $a->title }}
                </a>
              </h3>

              @if ($a->image_url)
                <div class="mt-3 rounded overflow-hidden aspect-[16/9]">
                  <img src="{{ $a->image_url }}" alt="Poster for {{ $a->title }}" class="h-full w-full object-cover">
                </div>
              @endif

              <p class="mt-2 text-slate-700 leading-relaxed">
                {{ \Illuminate\Support\Str::limit(strip_tags($a->description), 220) }}
              </p>

              <div class="mt-4 flex flex-wrap gap-2">
                <a href="#{{ $modalId }}"
                   class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm hover:bg-slate-50"
                   aria-controls="{{ $modalId }}" aria-expanded="false">
                  Read more <span aria-hidden="true">→</span>
                </a>
            
              </div>
            </div>
          </article>

          <!-- Modal (no JS) -->
          <div id="{{ $modalId }}" class="modal fixed inset-0 z-50 items-center justify-center p-4 has-modal">
            <!-- backdrop -->
            <a href="#page" class="absolute inset-0 bg-black/50 backdrop-blur" aria-hidden="true"></a>

            <!-- dialog -->
            <article role="dialog" aria-modal="true" aria-labelledby="{{ $modalId }}-title"
                     class="relative max-h-[90vh] w-full max-w-2xl overflow-auto rounded-2xl bg-white shadow-xl">
              <header class="sticky top-0 bg-white/90 backdrop-blur border-b p-4">
                <h2 id="{{ $modalId }}-title" class="text-2xl font-extrabold text-[var(--ink)]">
                  {{ $a->title }}
                </h2>
                <p class="text-sm text-slate-500 mt-0.5">
                  {{ optional($a->date)->format('F d, Y') ?? '—' }}
                </p>
              </header>

              <div class="p-4">
                @if ($a->image_url)
                  <img src="{{ $a->image_url }}" alt="" class="mb-4 rounded-lg max-h-[360px] w-full object-contain">
                @endif
                <div class="text-slate-700 leading-relaxed whitespace-pre-line">
                  {!! nl2br(e($a->description)) !!}
                </div>
              </div>

              <footer class="p-4 border-t flex flex-wrap gap-2 justify-end">
          
                <a href="#page" class="rounded-full border px-4 py-2 text-sm hover:bg-slate-50">
                  Close
                </a>
              </footer>
            </article>
          </div>
        @empty
          <p class="col-span-full text-center text-slate-500 py-16">
            No announcements yet.
          </p>
        @endforelse
      </section>

      <!-- Pagination -->
      <nav class="mt-10 flex flex-wrap items-center justify-center gap-2 sm:gap-3" aria-label="Pagination">
        {{ $announcements->onEachSide(1)->links() }}
      </nav>
    </main>

    <!-- Footer -->
    <footer class="border-t bg-slate-50 mt-12">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6 text-center text-xs sm:text-sm text-slate-500">
        © {{ now()->year }} Bulan Water District. All rights reserved.
      </div>
    </footer>
  </div>
</body>
</html>
