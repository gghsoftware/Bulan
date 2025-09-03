<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rate Request #{{ $requestItem->id }}</title>

  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { background-color: #f8f9fb; }
    .card { border-radius: 18px; }

    /* Star rating form */
    .star-rating {
      direction: rtl;
      font-size: 2rem;
      display: flex;
      justify-content: center;
      gap: .5rem;
    }
    .star-rating input { display: none; }
    .star-rating label {
      cursor: pointer;
      color: #ddd;
      transition: color .2s;
    }
    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
      color: #fbc02d;
    }

    /* Read-only stars */
    .star-readonly i {
      font-size: 1.75rem;
      color: #ddd;
    }
    .star-readonly i.active {
      color: #fbc02d;
    }
  </style>
</head>
<body>
<div class="container py-4">
  <div class="mb-3 d-flex align-items-center gap-2">
    <a href="{{ route('client_requests.show', $requestItem->id) }}" class="btn btn-outline-secondary btn-sm">
      <i class="bi bi-arrow-left"></i> Back
    </a>
    <h2 class="mb-0">Rate Request #{{ $requestItem->id }}</h2>
  </div>

  @if(session('success'))
    <div class="alert alert-success d-flex align-items-center" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>
      <div>{{ session('success') }}</div>
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger d-flex align-items-center" role="alert">
      <i class="bi bi-x-circle-fill me-2"></i>
      <div>{{ session('error') }}</div>
    </div>
  @endif

  @php
    // Auto-detect: if rating already exists, force read-only
    $isReadOnly = ($readOnly ?? false) || !is_null($requestItem->rating);
  @endphp

  <div class="card shadow-sm">
    <div class="card-body">
      @if($isReadOnly)
        <!-- READ-ONLY MODE -->
        <h5 class="card-title mb-3">Your Rating</h5>

        <div class="star-readonly mb-3 text-center">
          @for($i = 1; $i <= 5; $i++)
            <i class="bi bi-star-fill {{ $i <= (int)$requestItem->rating ? 'active' : '' }}"></i>
          @endfor
        </div>

        <div class="mb-3">
          <label class="form-label">Feedback</label>
          <div class="form-control bg-light">{{ $requestItem->feedback ?: '—' }}</div>
        </div>

        <a href="{{ route('client_requests.show', $requestItem->id) }}" class="btn btn-outline-secondary">Back</a>

      @else
        <!-- FORM MODE -->
        <h5 class="card-title mb-3">How was our service?</h5>

        <form method="POST" action="{{ route('client_requests.rate.store', $requestItem->id) }}">
          @csrf

          <!-- Stars -->
          <div class="star-rating mb-3">
            @for($i = 5; $i >= 1; $i--)
              <input
                type="radio"
                id="star{{ $i }}"
                name="rating"
                value="{{ $i }}"
                required
                @checked(old('rating') == $i)
              >
              <label for="star{{ $i }}"><i class="bi bi-star-fill"></i></label>
            @endfor
          </div>
          @error('rating')
            <div class="text-danger small mb-2">{{ $message }}</div>
          @enderror

          <!-- Feedback -->
          <div class="mb-3">
            <label for="feedback" class="form-label">Feedback (optional)</label>
            <textarea id="feedback" name="feedback" rows="3" class="form-control"
                      placeholder="Tell us more...">{{ old('feedback') }}</textarea>
            @error('feedback')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">
              <i class="bi bi-send-fill me-1"></i> Submit Rating
            </button>
            <a href="{{ route('client_requests.show', $requestItem->id) }}" class="btn btn-outline-secondary">Cancel</a>
          </div>
        </form>
      @endif
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
