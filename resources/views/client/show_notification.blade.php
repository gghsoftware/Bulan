<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Notification Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Notification</h2>
    <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
  </div>

  <div class="card">
    <div class="card-body">
      <h4 class="card-title">{{ $recipient->notification->title }}</h4>
      <p class="text-muted small mb-2">
        {{ $recipient->notification->date->format('M d, Y') }} ·
        {{ $recipient->created_at->diffForHumans() }}
      </p>

      <p class="card-text">{{ $recipient->notification->description }}</p>

      @if($recipient->notification->image_path)
        <img src="{{ asset($recipient->notification->image_path) }}" class="img-fluid rounded" alt="Notification image">
      @endif

      <div class="mt-3">
        <span class="badge {{ $recipient->read_at ? 'bg-secondary' : 'bg-primary' }}">
          {{ $recipient->read_at ? 'Read' : 'Unread' }}
        </span>
      </div>
    </div>
  </div>

</div>
</body>
</html>
