<?php

namespace App\Livewire\Admin;

use App\Models\Queue;
use Livewire\Component;

class QueueDashboard extends Component
{
    public int $average;

    public function mount(): void
    {
        $this->average = (int) config('queue_system.average_service_time', 5);
    }

    #[\Livewire\Attributes\On('refresh-admin')]
    public function refreshLists(): void
    {
        // no-op; rerender will fetch latest
    }

    public function render()
    {
        $today = now()->toDateString();

        $waiting = Queue::with('serviceCounter')->whereDate('service_date', $today)
            ->where('status', 'waiting')
            ->orderBy('queue_number')
            ->get();

        $called = Queue::with('serviceCounter')->whereDate('service_date', $today)
            ->where('status', 'called')
            ->orderBy('queue_number')
            ->get();

        $done = Queue::with('serviceCounter')->whereDate('service_date', $today)
            ->where('status', 'done')
            ->orderByDesc('done_at')
            ->limit(5)
            ->get();

        return view('livewire.admin.queue-dashboard', [
            'waiting' => $waiting,
            'called' => $called,
            'done' => $done,
            'average' => $this->average,
        ]);
    }

    public function assignCounter(int $queueId, int $counter): void
    {
        $queue = Queue::find($queueId);
        if ($queue) {
            $counterModel = \App\Models\Counter::firstOrCreate(['name' => 'Counter '.$counter], [
                'status' => 'active',
            ]);
            $queue->update([
                'status' => 'called',
                'counter_id' => $counterModel->id,
                'called_at' => $queue->called_at ?: now(),
            ]);
        }
    }

    public function markDone(int $queueId): void
    {
        $queue = Queue::find($queueId);
        if ($queue) {
            $queue->update([
                'status' => 'done',
                'done_at' => now(),
            ]);
        }
    }
}


