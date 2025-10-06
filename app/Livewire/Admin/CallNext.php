<?php

namespace App\Livewire\Admin;

use App\Models\Queue;
use App\Models\Counter;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CallNext extends Component
{
    // Mode: auto assigns first free counter; manual lets admin pick
    public string $mode = 'auto';

    public ?int $counterId = null;

    protected function findFreeCounterId(): ?int
    {
        $activeCounters = Counter::where('status', 'active')->orderBy('name')->get();
        if ($activeCounters->isEmpty()) {
            return null;
        }
        $busyIds = Queue::today()->where('status', 'called')->pluck('counter_id')->filter()->all();
        foreach ($activeCounters as $counter) {
            if (!in_array($counter->id, $busyIds, true)) {
                return $counter->id;
            }
        }
        return null;
    }

    public function callNext(): void
    {
        $queue = Queue::today()->where('status', 'waiting')->orderBy('queue_number')->first();
        if (! $queue) {
            return;
        }

        $chosenCounterId = null;
        if ($this->mode === 'manual') {
            if (! $this->counterId) {
                $this->addError('counterId', 'Please select a counter.');
                return;
            }
            $chosenCounterId = $this->counterId;
        } else {
            $chosenCounterId = $this->findFreeCounterId();
        }

        // If still null (no free counters), do not call
        if (! $chosenCounterId) {
            $this->addError('counterId', 'No free counters right now. Switch to Manual to override.');
            return;
        }

        $queue->update([
            'status' => 'called',
            'counter_id' => $chosenCounterId,
            'called_at' => now(),
        ]);

        $this->dispatch('refresh-ticket');
        $this->dispatch('refresh-admin');
    }

    public function render()
    {
        $counters = Counter::orderBy('name')->get();
        $busyIds = Queue::today()->where('status', 'called')->pluck('counter_id')->filter()->all();
        return view('livewire.admin.call-next', compact('counters', 'busyIds'));
    }
}


