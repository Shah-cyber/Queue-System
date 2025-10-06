<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QueueAdminController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();
        $waiting = Queue::whereDate('service_date', $today)->where('status', 'waiting')->orderBy('queue_number')->get();
        $called = Queue::whereDate('service_date', $today)->where('status', 'called')->orderBy('queue_number')->get();
        $done = Queue::whereDate('service_date', $today)->where('status', 'done')->orderBy('queue_number')->get();
        $average = (int) config('queue_system.average_service_time', 5);
        return view('admin.dashboard', compact('waiting', 'called', 'done', 'average'));
    }

    public function callNext(Request $request): RedirectResponse
    {
        $counter = (int) $request->input('counter', 1);
        $queue = Queue::today()->where('status', 'waiting')->orderBy('queue_number')->first();
        if ($queue) {
            $queue->update([
                'status' => 'called',
                'counter' => $counter,
                'called_at' => now(),
            ]);
        }
        return back();
    }

    public function assignCounter(Request $request, Queue $queue): RedirectResponse
    {
        $counter = (int) $request->input('counter', 1);
        $queue->update([
            'status' => 'called',
            'counter' => $counter,
            'called_at' => $queue->called_at ?: now(),
        ]);
        return back();
    }

    public function markDone(Queue $queue): RedirectResponse
    {
        $queue->update([
            'status' => 'done',
            'done_at' => now(),
        ]);
        return back();
    }
}



