<?php

namespace App\Livewire;

use App\Models\Queue;
use Livewire\Component;

class DisplayBoard extends Component
{
    public function render()
    {
        $currentQueues = Queue::with('serviceCounter')
            ->today()
            ->where('status', 'called')
            ->orderByDesc('called_at')
            ->take(5)
            ->get();

        $latestCalled = $currentQueues->first();

        $waitingCount = Queue::today()->where('status', 'waiting')->count();
        $avgMinutes = (int) config('queue_system.average_service_time', 5);
        $estimatedMinutes = $waitingCount * $avgMinutes;

        $currentQueueNumber = (int) Queue::today()->max('queue_number');

        return view('livewire.display-board', compact('currentQueues', 'latestCalled', 'waitingCount', 'estimatedMinutes', 'currentQueueNumber'));
    }
}


