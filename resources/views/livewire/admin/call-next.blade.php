<div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-2 lg:gap-3 w-full md:w-auto">
    <div class="flex items-center gap-3">
        <label class="text-sm text-gray-600">Mode</label>
        <select wire:model.live="mode" class="rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            <option value="auto">Auto (free counter)</option>
            <option value="manual">Manual</option>
        </select>
    </div>
    <div class="flex items-center gap-2" x-data>
        <label class="text-sm text-gray-600 whitespace-nowrap">Counter</label>
        <select wire:model.live="counterId" class="w-full sm:w-48 rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500" @if($mode==='auto') disabled @endif>
            <option value="">Select counter</option>
            @foreach($counters as $c)
                <option value="{{ $c->id }}" @selected(in_array($c->id, $busyIds)) @disabled(in_array($c->id, $busyIds))>
                    {{ $c->name }}
                    @if(in_array($c->id, $busyIds)) (busy) @endif
                </option>
            @endforeach
        </select>
        @error('counterId')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror
    </div>
    <button wire:click="callNext" class="w-full sm:w-auto px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Call Next</button>
</div>


