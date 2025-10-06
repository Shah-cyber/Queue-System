<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QueueController extends Controller
{
    public function form(): View
    {
        return view('queue.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
        ]);

        $today = now()->toDateString();

        $nextNumber = (int) (Queue::whereDate('service_date', $today)->max('queue_number') ?? 0) + 1;

        $queue = Queue::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'queue_number' => $nextNumber,
            'service_date' => $today,
            'status' => 'waiting',
        ]);

        return redirect()->route('queue.ticket', $queue);
    }

    public function ticket(Queue $queue): View
    {
        return view('queue.ticket', compact('queue'));
    }
}



