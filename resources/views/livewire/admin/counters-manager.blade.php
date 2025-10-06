<div class="grid md:grid-cols-2 gap-6">
    <div class="p-5 rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
        <h2 class="font-semibold mb-3 text-gray-900">Counters</h2>
        <div class="space-y-2 max-h-[420px] overflow-auto pr-1">
            @foreach($counters as $counter)
                <div class="p-3 rounded-md bg-gray-50 flex items-center justify-between">
                    <div>
                        <div class="font-medium text-gray-900">{{ $counter->name }}</div>
                        <div class="text-xs text-gray-500">Status: {{ ucfirst($counter->status) }}</div>
                    </div>
                    <div class="flex gap-2">
                        <button wire:click="edit({{ $counter->id }})" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md">Edit</button>
                        <button wire:click="delete({{ $counter->id }})" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-md" onclick="return confirm('Delete this counter?')">Delete</button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="p-5 rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
        <h2 class="font-semibold mb-3 text-gray-900">@if($editingId) Edit Counter @else Add Counter @endif</h2>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700">Name</label>
                <input type="text" wire:model.live="name" class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700">Status</label>
                <select wire:model.live="status" class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
                @error('status')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="flex gap-2">
                <button wire:click="save" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md">@if($editingId) Update @else Save @endif</button>
                <button wire:click="resetForm" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md">Clear</button>
            </div>
        </div>
    </div>
</div>


