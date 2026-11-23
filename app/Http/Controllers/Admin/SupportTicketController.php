<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    /**
     * Display a listing of support tickets.
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $search = $request->get('search');

        $query = SupportTicket::with('user')->latest();

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $tickets = $query->paginate(15)->withQueryString();

        $stats = [
            'total'       => SupportTicket::count(),
            'open'        => SupportTicket::where('status', 'open')->count(),
            'in_progress' => SupportTicket::where('status', 'in_progress')->count(),
            'resolved'    => SupportTicket::where('status', 'resolved')->count(),
        ];

        return view('admin.support_tickets.index', compact('tickets', 'stats', 'status', 'search'));
    }

    /**
     * Display the specified ticket.
     */
    public function show(SupportTicket $support_ticket)
    {
        $ticket = $support_ticket->load('user');

        return view('admin.support_tickets.show', compact('ticket'));
    }

    /**
     * Submit an admin reply to the ticket and update status.
     */
    public function reply(Request $request, SupportTicket $support_ticket)
    {
        $validated = $request->validate([
            'admin_reply' => 'nullable|string|max:5000',
            'status'      => 'required|in:open,in_progress,resolved,closed',
        ]);

        $updateData = ['status' => $validated['status']];

        if (!empty($validated['admin_reply'])) {
            $updateData['admin_reply'] = $validated['admin_reply'];
            $updateData['replied_at'] = now();
        }

        $support_ticket->update($updateData);

        return redirect()->route('admin.support-tickets.show', $support_ticket->id)
            ->with('success', 'Ticket response and status updated successfully.');
    }

    /**
     * Quick update ticket status.
     */
    public function updateStatus(Request $request, SupportTicket $support_ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,resolved,closed',
        ]);

        $support_ticket->update(['status' => $validated['status']]);

        return redirect()->back()
            ->with('success', 'Ticket status updated to ' . ucfirst($validated['status']) . '.');
    }

    /**
     * Delete the specified ticket.
     */
    public function destroy(SupportTicket $support_ticket)
    {
        $support_ticket->delete();

        return redirect()->route('admin.support-tickets.index')
            ->with('success', 'Support ticket deleted successfully.');
    }
}

