<?php
namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        $query = Ticket::with('user')->latest();
        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }
        $tickets = $query->paginate(12);
        return view('tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        return view('tickets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:100'],
            'priority' => ['required', 'in:low,medium,high'],
            'description' => ['required', 'string'],
        ]);

        $ticket = Ticket::create($data + [
            'ticket_id' => 'TIC-' . strtoupper(Str::random(8)),
            'user_id' => auth()->id(),
            'status' => 'open',
        ]);

        TicketMessage::create([
            'ticket_id' => $ticket->ticket_id,
            'user_id' => auth()->id(),
            'sender' => auth()->user()->role,
            'message' => $ticket->description,
            'created_at' => now(),
        ]);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket submitted.');
    }

    public function show(Ticket $ticket): View
    {
        if (auth()->user()->role !== 'admin' && $ticket->user_id !== auth()->id()) {
            abort(403);
        }
        $ticket->load(['user', 'messages.user']);
        return view('tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validate(['message' => ['required', 'string']]);
        TicketMessage::create([
            'ticket_id' => $ticket->ticket_id,
            'user_id' => auth()->id(),
            'sender' => auth()->user()->role,
            'message' => $data['message'],
            'created_at' => now(),
        ]);
        return back()->with('success', 'Reply sent.');
    }

    public function status(Request $request, Ticket $ticket): RedirectResponse
    {
        abort_if(auth()->user()->role !== 'admin', 403);
        $data = $request->validate(['status' => ['required', 'in:open,in_progress,resolved,closed']]);
        $ticket->update($data);
        return back()->with('success', 'Ticket status updated.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        if (auth()->user()->role !== 'admin' && $ticket->user_id !== auth()->id()) {
            abort(403);
        }
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Ticket deleted.');
    }
}
