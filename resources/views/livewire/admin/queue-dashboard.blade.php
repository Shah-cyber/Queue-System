 <div wire:poll.2s class="contents">
     <div class="p-4 rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
            <h2 class="font-semibold mb-2 text-gray-900">Waiting</h2>
             <div class="space-y-2 max-h-[420px] overflow-auto pr-1">
                @foreach($waiting as $q)
                     <div class="p-3 rounded-md bg-gray-50 flex items-center justify-between">
                        <div>
                            <div class="font-medium text-gray-900">{{ $q->formatted_number }} - {{ $q->name }}</div>
                            <div class="text-sm text-gray-500">{{ $q->phone }}</div>
                        </div>
                         {{-- <div class="flex items-center gap-2">
                            <input type="number" min="1" value="1" x-data="{c:1}" x-model.number="c" class="w-16 sm:w-20 rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                            <button x-on:click="$wire.assignCounter({{ $q->id }}, c)" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md whitespace-nowrap">Assign</button>
                         </div> --}}
                    </div>
                @endforeach
            </div>
        </div>
     <div class="p-4 rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
              <h2 class="font-semibold mb-2 text-gray-900">Called</h2>
             <div class="space-y-2 max-h-[420px] overflow-auto pr-1">
                @foreach($called as $q)
                    <div class="p-3 rounded-md bg-gray-50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                        <div class="flex-1">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-3 mb-1">
                                <div class="font-medium text-gray-900">{{ $q->formatted_number }}</div>
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-2 py-1 text-sm font-medium text-blue-800 whitespace-nowrap">
                                    {{ optional($q->serviceCounter)->name ?? 'Counter' }}
                                </span>
                            </div>
                            <div class="text-sm text-gray-500">{{ $q->name }} ({{ $q->phone }})</div>
                        </div>
                        <button wire:click="markDone({{ $q->id }})" class="w-full sm:w-auto px-3 py-1.5 bg-gray-700 hover:bg-gray-800 text-white rounded-md whitespace-nowrap">Mark Done</button>
                    </div>
                @endforeach
            </div>
        </div>
     <div class="p-4 rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
            <h2 class="font-semibold mb-2 text-gray-900">Done</h2>
             <div class="space-y-2">
                @foreach($done as $q)
                    <div class="p-3 rounded-md bg-gray-50">
                          <div class="font-medium text-gray-900">{{ $q->formatted_number }}</div>
                          @if(optional($q->serviceCounter)->name)
                              <div class="text-xs text-gray-500">{{ $q->serviceCounter->name }}</div>
                          @endif
                        <div class="text-sm text-gray-500">{{ $q->name }}</div>
                    </div>
                @endforeach
  </div>
    </div>
</div>


