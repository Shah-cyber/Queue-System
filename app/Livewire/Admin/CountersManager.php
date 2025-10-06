<?php

namespace App\Livewire\Admin;

use App\Models\Counter;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CountersManager extends Component
{
    #[Validate('required|string|max:100')]
    public string $name = '';

    #[Validate('required|in:active,inactive')]
    public string $status = 'active';

    public ?int $editingId = null;

    public function edit(int $id): void
    {
        $counter = Counter::findOrFail($id);
        $this->editingId = $counter->id;
        $this->name = $counter->name;
        $this->status = $counter->status;
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->status = 'active';
    }

    public function save(): void
    {
        $this->validate();
        if ($this->editingId) {
            Counter::whereKey($this->editingId)->update([
                'name' => $this->name,
                'status' => $this->status,
            ]);
        } else {
            Counter::create([
                'name' => $this->name,
                'status' => $this->status,
            ]);
        }
        $this->resetForm();
    }

    public function delete(int $id): void
    {
        Counter::whereKey($id)->delete();
        if ($this->editingId === $id) {
            $this->resetForm();
        }
    }

    public function render()
    {
        return view('livewire.admin.counters-manager', [
            'counters' => Counter::orderBy('name')->get(),
        ]);
    }
}


