<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Priority;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with([
            'user',
            'technician',
            'category',
            'priority',
            'status'
        ])->get();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $users = User::all();
        $categories = Category::all();
        $priorities = Priority::all();
        $statuses = Status::all();

        return view('tickets.create', compact(
            'users',
            'categories',
            'priorities',
            'statuses'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ticket_code' => 'required|unique:tickets',
            'title' => 'required',
            'description' => 'required',
            'user_id' => 'required',
            'technician_id' => 'nullable',
            'category_id' => 'required',
            'priority_id' => 'required',
            'status_id' => 'required',
        ]);

        Ticket::create($request->all());

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket berhasil ditambahkan.');
    }

    public function show(Ticket $ticket)
    {
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $users = User::all();
        $categories = Category::all();
        $priorities = Priority::all();
        $statuses = Status::all();

        return view('tickets.edit', compact(
            'ticket',
            'users',
            'categories',
            'priorities',
            'statuses'
        ));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'ticket_code' => 'required|unique:tickets,ticket_code,' . $ticket->id,
            'title' => 'required',
            'description' => 'required',
            'user_id' => 'required',
            'technician_id' => 'nullable',
            'category_id' => 'required',
            'priority_id' => 'required',
            'status_id' => 'required',
        ]);

        $ticket->update($request->all());

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket berhasil diupdate.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket berhasil dihapus.');
    }
}