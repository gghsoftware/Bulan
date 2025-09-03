<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Service Requests</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Mobile-friendly "stacked table" labels */
    @media (max-width: 576px) {
      table.table thead { display: none; }
      table.table tr { display: block; margin-bottom: .75rem; border: 1px solid #e9ecef; border-radius: .5rem; }
      table.table td { display: flex; justify-content: space-between; gap: .75rem; padding: .5rem .75rem; border-top: 1px dashed #eee; }
      table.table td:first-child { border-top: 0; }
      table.table td::before { content: attr(data-label); font-weight: 600; color: #6c757d; margin-right: 1rem; }
      .table-responsive { overflow: visible; }
    }
    /* Prevent badge and buttons from squashing */
    .badge { white-space: nowrap; }
    /* Ensure action area wraps nicely on wider screens too */
    .actions-wrap { gap: .5rem; flex-wrap: wrap; }
    .actions-wrap form { margin: 0; }
    /* Make controls comfortable on very narrow screens */
    @media (max-width: 360px) {
      .filters-row { row-gap: .5rem; }
    }
  </style>
</head>
<body>
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="mb-0">My Service Requests</h2>
    <a href="{{ route('client_requests.create') }}" class="btn btn-primary">
      <span class="me-1">＋</span> New Request
    </a>
  </div>

  {{-- Summary KPIs (clickable to filter) --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <a class="text-decoration-none" href="{{ route('client_requests.index', ['status'=>'all','range'=>$range,'q'=>request('q')]) }}">
        <div class="card p-3 h-100">
          <div class="small text-muted">Total</div>
          <div class="h4 mb-0">{{ $total }}</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-md-3">
      <a class="text-decoration-none" href="{{ route('client_requests.index', ['status'=>'pending','range'=>$range,'q'=>request('q')]) }}">
        <div class="card p-3 h-100">
          <div class="small text-muted">Pending</div>
          <div class="h4 mb-0">{{ $pending }}</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-md-3">
      <a class="text-decoration-none" href="{{ route('client_requests.index', ['status'=>'in_progress','range'=>$range,'q'=>request('q')]) }}">
        <div class="card p-3 h-100">
          <div class="small text-muted">In Progress</div>
          <div class="h4 mb-0">{{ $inProgress }}</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-md-3">
      <a class="text-decoration-none" href="{{ route('client_requests.index', ['status'=>'completed','range'=>$range,'q'=>request('q')]) }}">
        <div class="card p-3 h-100">
          <div class="small text-muted">Completed</div>
          <div class="h4 mb-0">{{ $completed }}</div>
        </div>
      </a>
    </div>
  </div>

  {{-- Tabs + Filters --}}
  @php
    $tabs = ['all'=>'All','pending'=>'Pending','in_progress'=>'In Progress','completed'=>'Completed','rejected'=>'Rejected'];
    $current = $status ?? 'all';
  @endphp

  <div class="filters-row d-flex flex-column flex-md-row align-items-md-center gap-2 mb-3">
    <ul class="nav nav-pills flex-wrap me-md-auto">
      @foreach($tabs as $key => $label)
        <li class="nav-item">
          <a class="nav-link {{ $current === $key ? 'active' : '' }}"
             href="{{ route('client_requests.index', ['status' => $key, 'range' => $range, 'q'=>request('q')]) }}">{{ $label }}</a>
        </li>
      @endforeach
    </ul>

    <form class="d-flex flex-wrap gap-2" method="GET" action="{{ route('client_requests.index') }}">
      <input type="hidden" name="status" value="{{ $current }}">
      <select name="range" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="7d"  {{ $range==='7d'  ? 'selected' : '' }}>Last 7 days</option>
        <option value="30d" {{ $range==='30d' ? 'selected' : '' }}>Last 30 days</option>
        <option value="all" {{ $range==='all' ? 'selected' : '' }}>All time</option>
      </select>
      <div class="d-flex gap-2 flex-grow-1">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search name / problem / address">
        <button class="btn btn-sm btn-outline-secondary">Search</button>
        @if(request()->filled('q'))
          <a class="btn btn-sm btn-outline-dark" href="{{ route('client_requests.index', ['status'=>$current,'range'=>$range]) }}">Reset</a>
        @endif
      </div>
    </form>
  </div>

  {{-- Flash Messages --}}
  @if(session('success')) <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div> @endif
  @if(session('error')) <div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }} <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div> @endif

  {{-- Table --}}
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th style="width:72px">#</th>
          <th>Customer</th>
          <th>Problem</th>
          <th>Status</th>
          <th>Address</th>
          <th>Created</th>
          <th class="text-end" style="width:280px">Actions</th>
        </tr>
      </thead>
      <tbody>
      @forelse($requests as $r)
        @php
          $map = [
            'open'        => ['ui'=>'Pending','cls'=>'text-bg-secondary'],
            'assigned'    => ['ui'=>'In Progress','cls'=>'text-bg-info'],
            'in_progress' => ['ui'=>'In Progress','cls'=>'text-bg-info'],
            'resolved'    => ['ui'=>'Completed','cls'=>'text-bg-success'],
            'cancelled'   => ['ui'=>'Rejected','cls'=>'text-bg-danger'],
          ];
          $ui  = $map[$r->status]['ui'] ?? ucfirst($r->status);
          $cls = $map[$r->status]['cls'] ?? 'text-bg-dark';
        @endphp
        <tr>
          <td data-label="#">#{{ $r->id }}</td>
          <td data-label="Customer">{{ $r->customer_name }}</td>
          <td data-label="Problem">{{ $r->problem_type }}</td>
          <td data-label="Status"><span class="badge {{ $cls }}">{{ $ui }}</span></td>
          <td data-label="Address">{{ $r->address ?: '—' }}</td>
          <td data-label="Created">
            {{ optional($r->created_at)->format('Y-m-d H:i') }}
            <small class="text-muted d-block">{{ optional($r->created_at)->diffForHumans() }}</small>
          </td>

          {{-- ACTIONS: full buttons on ≥sm, dropdown on xs --}}
          <td class="text-end" data-label="Actions">
            {{-- Desktop / tablet (≥sm): show buttons inline but wrapping nicely --}}
            <div class="d-none d-sm-flex justify-content-end actions-wrap">
              @if($r->status === 'open')
                <form action="{{ route('client_requests.cancel',$r->id) }}" method="POST" onsubmit="return confirm('Cancel this request?');">
                  @csrf
                  <button class="btn btn-sm btn-outline-danger">Cancel</button>
                </form>
              @elseif(in_array($r->status, ['assigned','in_progress']))
                <a href="{{ route('client_requests.show',$r->id) }}" class="btn btn-sm btn-primary">Track</a>
                <a href="{{ route('client_requests.show',$r->id) }}" class="btn btn-sm btn-outline-secondary">Details</a>
              @elseif($r->status === 'resolved')
                <form action="{{ route('client_requests.rate',$r->id) }}" method="POST" class="d-flex align-items-center gap-2 flex-wrap">
                  @csrf
                  <label class="visually-hidden" for="rating-{{ $r->id }}">Rating</label>
                  <select id="rating-{{ $r->id }}" name="rating" class="form-select form-select-sm w-auto" required>
                    <option value="">★</option>
                    @for($i=5;$i>=1;$i--) <option value="{{ $i }}">{{ $i }}</option> @endfor
                  </select>
                  <label class="visually-hidden" for="feedback-{{ $r->id }}">Feedback</label>
                  <input id="feedback-{{ $r->id }}" type="text" name="feedback" placeholder="Feedback" class="form-control form-control-sm w-auto">
                  <button class="btn btn-sm btn-success">Rate</button>
                </form>
                <a href="{{ route('client_requests.show',$r->id) }}" class="btn btn-sm btn-outline-secondary">Details</a>
              @endif

              {{-- ALWAYS show View on desktop/tablet --}}
              <a href="{{ route('client_requests.show',$r->id) }}" class="btn btn-sm btn-outline-secondary">View</a>
            </div>

            {{-- Mobile (xs): condensed dropdown to avoid overlap --}}
            <div class="d-sm-none dropdown">
              <button class="btn btn-sm btn-outline-secondary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                Actions
              </button>
              <ul class="dropdown-menu dropdown-menu-end w-100">
                @if($r->status === 'open')
                  <li>
                    <form action="{{ route('client_requests.cancel',$r->id) }}" method="POST" onsubmit="return confirm('Cancel this request?');">
                      @csrf
                      <button class="dropdown-item text-danger" type="submit">Cancel</button>
                    </form>
                  </li>
                @elseif(in_array($r->status, ['assigned','in_progress']))
                  <li><a class="dropdown-item" href="{{ route('client_requests.show',$r->id) }}">Track</a></li>
                  <li><a class="dropdown-item" href="{{ route('client_requests.show',$r->id) }}">Details</a></li>
                @elseif($r->status === 'resolved')
                  <li>
                    <form action="{{ route('client_requests.rate',$r->id) }}" method="POST" class="px-3 py-2">
                      @csrf
                      <div class="mb-2">
                        <label class="form-label form-label-sm mb-1" for="rating-m-{{ $r->id }}">Rating</label>
                        <select id="rating-m-{{ $r->id }}" name="rating" class="form-select form-select-sm" required>
                          <option value="">★</option>
                          @for($i=5;$i>=1;$i--) <option value="{{ $i }}">{{ $i }}</option> @endfor
                        </select>
                      </div>
                      <div class="mb-2">
                        <label class="form-label form-label-sm mb-1" for="feedback-m-{{ $r->id }}">Feedback</label>
                        <input id="feedback-m-{{ $r->id }}" type="text" name="feedback" class="form-control form-control-sm" placeholder="Feedback">
                      </div>
                      <button class="btn btn-sm btn-success w-100" type="submit">Submit Rating</button>
                    </form>
                  </li>
                @endif

                {{-- ALWAYS show View on mobile --}}
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('client_requests.show',$r->id) }}">View</a></li>
              </ul>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center text-muted py-5">
            <div class="mb-2">No requests found.</div>
            <a href="{{ route('client_requests.create') }}" class="btn btn-sm btn-primary">Create your first request</a>
          </td>
        </tr>
      @endforelse
      </tbody>
    </table>
  </div>

  {{-- Pagination (preserving filters) --}}
  <div class="mt-3">
    {{ $requests->appends(request()->only('status','range','q'))->links() }}
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
