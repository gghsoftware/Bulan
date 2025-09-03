<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Request #{{ $requestItem->id }}</title>

  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root { --card-radius: 18px; }
    body { background-color: #f8f9fb; }
    .card { border-radius: var(--card-radius); }
    .page-title { font-weight: 700; }
    .kv-label { color: #6b7280; font-size: .9rem; }
    .kv-value { font-weight: 600; color: #111827; word-break: break-word; }
    .dl-grid { row-gap: .75rem; }
    .divider { height: 1px; background: rgba(0,0,0,.06); margin: 1rem 0; }
    /* Sticky bottom bar for mobile actions */
    .action-bar {
      position: fixed; bottom: 0; left: 0; right: 0; background: #fff;
      border-top: 1px solid rgba(0,0,0,.08);
      padding: .75rem .75rem calc(.75rem + env(safe-area-inset-bottom));
      z-index: 1030;
    }
    @media (min-width: 768px) { .action-bar { display: none; } }
    @media (max-width: 575.98px) { .page-title { font-size: 1.25rem; } }
  </style>
</head>
<body>

@php
  // Normalize once
  $statusRaw  = $requestItem->status ?? '';
  $urgencyRaw = $requestItem->urgency ?? '';
  $status     = strtolower($statusRaw);
  $urgency    = strtolower($urgencyRaw);

  // Status badge style map
  $statusClass = [
      'pending'     => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
      'in_progress' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
      'resolved'    => 'bg-success-subtle text-success-emphasis border border-success-subtle',
      'completed'   => 'bg-success-subtle text-success-emphasis border border-success-subtle',
      'closed'      => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
      'rejected'    => 'bg-dark-subtle text-dark-emphasis border border-dark-subtle',
      'cancelled'   => 'bg-dark-subtle text-dark-emphasis border border-dark-subtle',
  ][$status] ?? 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle';

  // Urgency badge style map
  $urgencyClass = [
      'low'    => 'bg-success-subtle text-success-emphasis border border-success-subtle',
      'medium' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
      'high'   => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
      'urgent' => 'bg-danger text-white',
  ][$urgency] ?? 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle';

  // Friendly label helpers
  $statusLabel  = ucfirst(str_replace('_', ' ', $statusRaw));
  $urgencyLabel = ucfirst($urgencyRaw);
@endphp

<div class="container py-3 py-md-4">
  <!-- Header -->
  <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
    <div class="d-flex align-items-center gap-2">
      <a href="{{ route('client_requests.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center">
        <i class="bi bi-arrow-left"></i>
        <span class="ms-1 d-none d-sm-inline">Back</span>
      </a>
      <h1 class="page-title mb-0">Request #{{ $requestItem->id }}</h1>
    </div>

    <!-- Desktop actions (status-aware) -->
    <div class="d-none d-md-flex align-items-center gap-2">
      @php $s = strtolower($requestItem->status ?? ''); @endphp

      @if($s === 'pending')
        <a href="{{ route('client_requests.edit', $requestItem->id) }}" class="btn btn-primary">
          <i class="bi bi-pencil-square me-1"></i>Edit
        </a>
        <form action="{{ route('client_requests.cancel', $requestItem->id) }}" method="POST" onsubmit="return confirmCancel()" class="d-inline">
          @csrf
          @method('POST')
          <button type="submit" class="btn btn-outline-danger">
            <i class="bi bi-x-circle me-1"></i>Cancel
          </button>
        </form>
      @elseif($s === 'in_progress')
        {{-- no desktop actions while in progress --}}
      @elseif(in_array($s, ['completed','resolved']))
        <a href="{{ route('client_requests.rate', $requestItem->id) }}" class="btn btn-success">
          <i class="bi bi-star-half me-1"></i>Rate
        </a>
      @elseif(in_array($s, ['rejected','closed','cancelled']))
        <!-- View-only: no state-changing actions -->
      @endif

      <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
        <i class="bi bi-printer me-1"></i>Print
      </button>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success d-flex align-items-center" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>
      <div>{{ session('success') }}</div>
    </div>
  @endif

  <!-- Summary badges -->
  <div class="mb-3">
    <span class="badge rounded-pill {{ $statusClass }} me-2">
      <i class="bi bi-flag-fill me-1"></i>{{ $statusLabel }}
    </span>
    <span class="badge rounded-pill {{ $urgencyClass }}">
      <i class="bi bi-lightning-charge-fill me-1"></i>{{ $urgencyLabel }}
    </span>
  </div>

  <!-- Main card -->
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="row g-4">
        <!-- Left -->
        <div class="col-12 col-lg-8">
          <div class="d-flex align-items-start justify-content-between">
            <div>
              <div class="kv-label">Customer</div>
              <div class="kv-value">{{ $requestItem->customer_name }}</div>
            </div>
            <button class="btn btn-sm btn-outline-secondary" type="button"
                    onclick="copyText('{{ addslashes($requestItem->customer_name) }}')"
                    title="Copy customer name">
              <i class="bi bi-clipboard"></i>
            </button>
          </div>

          <div class="divider"></div>

          <!-- DETAILS GRID (now with Start & Finished Time) -->
          <div class="row row-cols-1 row-cols-md-2 dl-grid">
            <div>
              <div class="kv-label">Problem</div>
              <div class="kv-value">{{ $requestItem->problem_type }}</div>
            </div>

            <div>
              <div class="kv-label">Created</div>
              <div class="kv-value">
                @if($requestItem->created_at instanceof \Illuminate\Support\Carbon)
                  {{ $requestItem->created_at->timezone(config('app.timezone', 'UTC'))->format('M d, Y · g:i A') }}
                @else
                  {{ $requestItem->created_at }}
                @endif
              </div>
            </div>

            <div>
              <div class="kv-label">Start Time</div>
              <div class="kv-value">
                @if($requestItem->started_at instanceof \Illuminate\Support\Carbon)
                  {{ $requestItem->started_at->timezone(config('app.timezone', 'UTC'))->format('M d, Y · g:i A') }}
                @else
                  {{ $requestItem->started_at ?? '—' }}
                @endif
              </div>
            </div>

            <div>
              <div class="kv-label">Finished Time</div>
              <div class="kv-value">
                @if($requestItem->finished_at instanceof \Illuminate\Support\Carbon)
                  {{ $requestItem->finished_at->timezone(config('app.timezone', 'UTC'))->format('M d, Y · g:i A') }}
                @else
                  {{ $requestItem->finished_at ?? '—' }}
                @endif
              </div>
            </div>
          </div>

          <div class="mt-3">
            <div class="kv-label">Description</div>
            <div class="kv-value">{{ $requestItem->description ?? '—' }}</div>
          </div>

          <div class="mt-3 d-flex align-items-start justify-content-between">
            <div class="flex-grow-1 pe-2">
              <div class="kv-label">Address</div>
              <div class="kv-value">{{ $requestItem->address ?? '—' }}</div>
            </div>
            @if(!empty($requestItem->address))
              <button class="btn btn-sm btn-outline-secondary mt-1" type="button"
                      onclick="copyText('{{ addslashes($requestItem->address) }}')"
                      title="Copy address">
                <i class="bi bi-clipboard"></i>
              </button>
            @endif
          </div>
        </div>

        <!-- Right -->
        <div class="col-12 col-lg-4">
          <div class="bg-body-tertiary rounded-4 p-3 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <div class="kv-label">Request ID</div>
              <button class="btn btn-sm btn-outline-secondary" type="button"
                      onclick="copyText('{{ $requestItem->id }}')"
                      title="Copy request ID">
                <i class="bi bi-clipboard"></i>
              </button>
            </div>
            <div class="kv-value mb-3">#{{ $requestItem->id }}</div>

            <div class="kv-label mb-1">Status</div>
            <div class="mb-3">
              <span class="badge rounded-pill {{ $statusClass }}">{{ $statusLabel }}</span>
            </div>

            <div class="kv-label mb-1">Urgency</div>
            <div>
              <span class="badge rounded-pill {{ $urgencyClass }}">{{ $urgencyLabel }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Optional duplicate action row removed for simplicity -->
    </div>
  </div>
</div>

<!-- Mobile sticky action bar (status-aware) -->
<div class="action-bar">
  <div class="container px-2">
    <div class="d-flex gap-2">
      <a href="{{ route('client_requests.index') }}" class="btn btn-outline-secondary flex-fill">
        <i class="bi bi-list-ul me-1"></i>List
      </a>

      @php $s = strtolower($requestItem->status ?? ''); @endphp

      @if($s === 'pending')
        <a href="{{ route('client_requests.edit', $requestItem->id) }}" class="btn btn-primary flex-fill">
          <i class="bi bi-pencil-square me-1"></i>Edit
        </a>
        <form action="{{ route('client_requests.cancel', $requestItem->id) }}" method="POST" onsubmit="return confirmCancel()" class="flex-fill">
          @csrf
          @method('POST')
          <button type="submit" class="btn btn-outline-danger w-100">
            <i class="bi bi-x-circle me-1"></i>Cancel
          </button>
        </form>
      @elseif($s === 'in_progress')
        <a href="{{ route('client_requests.track', $requestItem->id) }}" class="btn btn-info text-white flex-fill">
          <i class="bi bi-compass me-1"></i>Track
        </a>
      @elseif(in_array($s, ['completed','resolved']))
        <a href="{{ route('client_requests.rate', $requestItem->id) }}" class="btn btn-success flex-fill">
          <i class="bi bi-star-half me-1"></i>Rate
        </a>
      @elseif(in_array($s, ['rejected','closed','cancelled']))
        <!-- view-only: just List/Print -->
      @endif

      <button type="button" class="btn btn-outline-secondary flex-fill" onclick="window.print()">
        <i class="bi bi-printer me-1"></i>Print
      </button>
    </div>
  </div>
</div>

<!-- Scripts -->
<script>
  function copyText(text) {
    if (!text) return;
    (navigator.clipboard?.writeText(text) || Promise.reject()).then(() => {
      const toast = document.createElement('div');
      toast.className = 'position-fixed top-0 start-50 translate-middle-x mt-3 alert alert-success py-2 px-3 shadow';
      toast.textContent = 'Copied to clipboard';
      document.body.appendChild(toast);
      setTimeout(() => toast.remove(), 1200);
    }).catch(() => alert('Copy failed'));
  }

  function confirmCancel() {
    return confirm('Cancel this request? This action cannot be undone.');
  }
</script>
</body>
</html>
