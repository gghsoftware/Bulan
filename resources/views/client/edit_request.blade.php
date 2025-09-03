<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Request</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h2>Edit Request #{{ $requestItem->id }}</h2>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <form action="{{ route('client_requests.update',$requestItem->id) }}" method="POST" class="row g-3">
    @csrf @method('PUT')
    <div class="col-md-6">
      <label class="form-label">Customer Name</label>
      <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name',$requestItem->customer_name) }}" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Problem Type</label>
      <input type="text" name="problem_type" class="form-control" value="{{ old('problem_type',$requestItem->problem_type) }}" required>
    </div>
    <div class="col-12">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control">{{ old('description',$requestItem->description) }}</textarea>
    </div>
    <div class="col-12">
      <label class="form-label">Address</label>
      <input type="text" name="address" class="form-control" value="{{ old('address',$requestItem->address) }}">
    </div>
    <div class="col-md-6">
      <label class="form-label">Urgency</label>
      <select name="urgency" class="form-select">
        @foreach(['low','medium','high'] as $u)
          <option value="{{ $u }}" {{ $requestItem->urgency===$u?'selected':'' }}>{{ ucfirst($u) }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        @foreach(['open'=>'Pending','in_progress'=>'In Progress','resolved'=>'Completed','rejected'=>'Rejected'] as $val=>$lbl)
          <option value="{{ $val }}" {{ $requestItem->status===$val?'selected':'' }}>{{ $lbl }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-12">
      <label class="form-label">Feedback</label>
      <input type="text" name="feedback" class="form-control" value="{{ old('feedback',$requestItem->feedback) }}">
    </div>
    <div class="col-12">
      <label class="form-label">Remarks</label>
      <textarea name="remarks" class="form-control">{{ old('remarks',$requestItem->remarks) }}</textarea>
    </div>
    <div class="col-12">
      <button class="btn btn-primary">Update</button>
      <a href="{{ route('client_requests.index') }}" class="btn btn-secondary">Back</a>
    </div>
  </form>
</div>
</body>
</html>
