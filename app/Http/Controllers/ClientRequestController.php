<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ClientRequestController extends Controller
{
    public function index(Request $request)
    {
        $statusMap = [
            'pending'     => 'open',
            'in_progress' => 'in_progress',
            'completed'   => 'resolved',
            'rejected'    => ['cancelled'],   
        ];
    
        $status = $request->query('status', 'all');
        $range  = $request->query('range', '7d');
    
        $now  = Carbon::now();
        $from = match ($range) {
            '7d'  => $now->copy()->subDays(7),
            '30d' => $now->copy()->subDays(30),
            default => null,
        };
    
        // ✅ Only this user's requests
        $query = ServiceRequest::query()
            ->where('user_id', auth()->id())
            ->latest();
    
        if ($status !== 'all' && isset($statusMap[$status])) {
            $query->where('status', $statusMap[$status]);
        }
    
        $requests = $query->paginate(10)->withQueryString();
    
        // ✅ Stats also only for this user
        $base = ServiceRequest::query()
            ->where('user_id', auth()->id());
    
        if ($from) {
            $base->where('created_at', '>=', $from);
        }
    
        $statusCounts = (clone $base)
            ->selectRaw('status, COUNT(*) as c')
            ->groupBy('status')
            ->pluck('c', 'status');
    
        $total      = (clone $base)->count();
        $pending    = $statusCounts['open'] ?? 0;
        $inProgress = ($statusCounts['in_progress'] ?? 0) + ($statusCounts['assigned'] ?? 0);
        $completed  = $statusCounts['resolved'] ?? 0;
        $rejected   = $statusCounts['rejected'] ?? 0;
    
        $todayCount = (clone $base)->whereDate('created_at', Carbon::today())->count();
        $weekCount  = (clone $base)->where('created_at', '>=', Carbon::now()->startOfWeek())->count();
    
        $avgResolveHours = (clone $base)
            ->where('status', 'resolved')
            ->avg(DB::raw('TIMESTAMPDIFF(HOUR, created_at, updated_at)'));
    
        $topProblems = (clone $base)
            ->selectRaw('problem_type, COUNT(*) as c')
            ->groupBy('problem_type')
            ->orderByDesc('c')
            ->limit(5)
            ->get();
    
        return view('client.request', compact(
            'requests', 'status', 'range',
            'total','pending','inProgress','completed','rejected',
            'todayCount','weekCount','avgResolveHours','topProblems'
        ));
    }

    
    public function cancel(Request $request, int $id)
    {
        // Only fetch if it belongs to the logged-in user
        $item = ServiceRequest::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail(); // -> 404 if not owner (prevents 403 leak)
    
        // Disallow cancelling final states
        if (in_array($item->status, ['resolved','cancelled'])) {
            return back()->with('error', 'This request can no longer be cancelled.');
        }
    
        // Write the DB value your schema accepts
        $item->forceFill(['status' => 'cancelled'])->save();
    
        return redirect()->route('client_requests.index', request()->only('status','range','q'))
            ->with('success', 'Request cancelled successfully.');
    }
    

public function rate(Request $request, $id)
{
    $data = $request->validate([
        'rating'   => 'required|integer|min:1|max:5',
        'feedback' => 'nullable|string|max:255',
    ]);

    $req = ServiceRequest::findOrFail($id);

    // Only rate if completed (DB: resolved)
    if ($req->status !== 'resolved') {
        return back()->with('error', 'You can only rate completed requests.');
    }

    // Save rating + feedback (you can add a `rating` column; if none, store in feedback/remarks)
    $req->feedback = trim(($req->feedback ? $req->feedback.' ' : '')."[Rating: {$data['rating']}] ".($data['feedback'] ?? ''));
    $req->save();

    return back()->with('success', 'Thanks for your rating!');
}


    /** Show create form (public) */
    public function create()
    {
        return view('client.create_request');
    }

    /** Store new request (public) */
    public function store(Request $request)
{
    $data = $request->validate([
        'customer_name' => 'required|string|max:160',
        'problem_type'  => 'required|string|max:120',
        'description'   => 'nullable|string',
        'address'       => 'nullable|string|max:255',
    ]);

    // Set user_id automatically (nullable for guests)
    $data['user_id']   = auth()->id(); // returns null if not logged in
    $data['public_id'] = strtoupper(substr(uniqid(), -6)); // e.g., "1D562E"

    // If your DB has defaults for these, omit them. Otherwise, keep the next two lines.
    // $data['urgency'] = 'low';
    // $data['status']  = 'open';

    ServiceRequest::create($data);

    return redirect()->route('client_requests.create')
                     ->with('success', 'Service request created successfully!');
}



    /** Show single request (authenticated) */
    public function show($id)
    {
        $requestItem = ServiceRequest::findOrFail($id);
        return view('client.show_request', ['requestItem' => $requestItem]);
    }

    /** (Optional) Edit form */
    public function edit($id)
    {
        $requestItem = ServiceRequest::findOrFail($id);
        return view('client_requests.edit', ['requestItem' => $requestItem]);
    }

    /** (Optional) Update */
    public function update(Request $request, $id)
    {
        $requestItem = ServiceRequest::findOrFail($id);

        $validated = $request->validate([
            'customer_name'     => 'required|string|max:160',
            'problem_type'      => 'required|string|max:120',
            'urgency'           => 'required|in:low,medium,high',
            'status'            => 'required|in:open,assigned,in_progress,resolved',
            'description'       => 'nullable|string',
            'address'           => 'nullable|string|max:255',
            'assigned_date'     => 'nullable|date',
            'started_time'      => 'nullable|date_format:H:i',
            'finished_time'     => 'nullable|date_format:H:i',
            'proofs'            => 'nullable|json',
            'feedback'          => 'nullable|string|max:255',
            'remarks'           => 'nullable|string',
        ]);

        $requestItem->update($validated);

        return redirect()
            ->route('client.requests.show', $requestItem->id)
            ->with('success', 'Request updated.');
    }

    /** (Optional) Delete */
    public function destroy($id)
    {
        $requestItem = ServiceRequest::findOrFail($id);
        $requestItem->delete();

        return redirect()
            ->route('client_requests.index')
            ->with('success', 'Request deleted.');
    }
}
