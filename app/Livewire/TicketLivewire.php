<?php

namespace App\Livewire;

use App\Models\Queue;
use Livewire\Attributes\On;
use Livewire\Component;

class TicketLivewire extends Component
{
    public Queue $queue;
    public int $avgServiceMinutes = 5;

    public function mount(Queue $queue): void
    {
        $this->queue = $queue;
        $this->avgServiceMinutes = (int) (config('queue_system.average_service_time', 5));
    }

    #[On('refresh-ticket')]
    public function refreshTicket(): void
    {
        $this->queue->refresh();
    }

    public function getPeopleBeforeProperty(): int
    {
        return Queue::today()
            ->where('status', 'waiting')
            ->where('queue_number', '<', $this->queue->queue_number)
            ->count();
    }

    public function getEtaMinutesProperty(): int
    {
        return $this->peopleBefore * $this->avgServiceMinutes;
    }

    public function render()
    {
        return view('livewire.ticket-livewire');
    }
}



