<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Division;
use App\Models\Priority;
use App\Models\Status;
use App\Models\Ticket;

class DashboardController extends Controller
{
    public function index()
    {
        $latestTickets = Ticket::with([
            'user',
            'category',
            'priority',
            'status'
        ])
        ->latest()
        ->take(5)
        ->get();

        return view('dashboard', [
            'categories'    => Category::count(),
            'divisions'     => Division::count(),
            'priorities'    => Priority::count(),
            'statuses'      => Status::count(),
            'tickets'       => Ticket::count(),
            'latestTickets' => $latestTickets,
        ]);
    }
}