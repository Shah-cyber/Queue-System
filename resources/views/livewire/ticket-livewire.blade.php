<div wire:poll.5s="refreshTicket" class="space-y-4">
    <div class="p-5 rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
        <h2 class="text-xl font-semibold text-gray-900">Your Ticket</h2>
        <p class="text-4xl font-extrabold mt-2 text-gray-900">{{ $queue->formatted_number }}</p>
        @if($queue->status === 'called' && $queue->counter)
            <p class="mt-2 text-green-600">Please proceed to {{ $queue->counter->name }}.</p>
        @elseif($queue->status === 'done')
            <p class="mt-2 text-gray-600">Your queue is completed.</p>
        @else
            <div class="mt-3 grid grid-cols-2 gap-4">
                <div class="rounded-md bg-gray-50 p-3 text-center">
                    <div class="text-sm text-gray-600">People before you</div>
                    <div class="text-2xl font-semibold text-gray-900">{{ $this->peopleBefore }}</div>
                </div>
                <div class="rounded-md bg-gray-50 p-3 text-center">
                    <div class="text-sm text-gray-600">Estimated wait</div>
                    <div class="text-2xl font-semibold text-gray-900">{{ $this->etaMinutes }} min</div>
                </div>
            </div>
        @endif
    </div>
</div>



