<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Notifications</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

  <h2 class="mb-3">My Notifications</h2>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form method="POST" action="{{ route('notifications.markAllRead') }}" class="mb-3">
    @csrf
    <button class="btn btn-sm btn-outline-primary">Mark All as Read</button>
  </form>

  @forelse($notifications as $n)
    <div class="card mb-2 {{ $n->read_at ? '' : 'border-primary' }}">
      <div class="card-body">
        <h5 class="card-title mb-1">{{ $n->notification->title }}</h5>
        <p class="card-text small text-muted mb-2">
          {{ $n->notification->date->format('M d, Y') }} ·
          {{ $n->created_at->diffForHumans() }}
          @if(!$n->read_at)
            <span class="badge bg-primary">New</span>
          @endif
        </p>
        <p class="card-text">{{ $n->notification->description }}</p>
        <a href="{{ route('notifications.show', $n->id) }}" class="btn btn-sm btn-outline-secondary">View</a>
      </div>
    </div>
  @empty
    <div class="alert alert-info">No notifications yet.</div>
  @endforelse

  <div class="mt-3">
    {{ $notifications->links() }}
  </div>
</div>
</body>
</html>
