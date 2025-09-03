<?php
// app/Http/Controllers/Client/DashboardController.php
namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Announcement;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Grab the latest announcements (customize the limit as you like)
        $announcements = Announcement::query()
            ->latest('date')
            ->take(6)
            ->get();

        return view('client.dashboard', compact('user', 'announcements'));
    }
}
