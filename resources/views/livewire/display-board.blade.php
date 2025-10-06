<div wire:poll.3s class="space-y-8">
    <!-- Header -->
    <div class="text-center">
        <h1 class="text-7xl font-bold text-blue-900 mb-2 tracking-wider">NOW SERVING</h1>
        <div class="w-32 h-1 bg-blue-500 mx-auto rounded-full"></div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center transform hover:scale-105 transition-transform duration-300">
            <div class="text-blue-600 text-xl font-semibold mb-4">CURRENT NUMBER</div>
            <div class="text-6xl font-black text-gray-800 tabular-nums">{{ str_pad($currentQueueNumber, 4, '0', STR_PAD_LEFT) }}</div>
        </div>
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center transform hover:scale-105 transition-transform duration-300">
            <div class="text-blue-600 text-xl font-semibold mb-4">PEOPLE WAITING</div>
            <div class="text-6xl font-black text-gray-800">{{ $waitingCount }}</div>
        </div>
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center transform hover:scale-105 transition-transform duration-300">
            <div class="text-blue-600 text-xl font-semibold mb-4">ESTIMATED WAIT</div>
            <div class="text-6xl font-black text-gray-800">{{ $estimatedMinutes }}<span class="text-2xl font-semibold text-gray-500">min</span></div>
        </div>
    </div>

    <!-- Service Table -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-4">
            <h2 class="text-2xl font-bold text-white text-center">ACTIVE SERVICES</h2>
            <div class="flex justify-center space-x-4 text-white text-sm mt-2">
                <span class="flex items-center"><div class="w-3 h-3 bg-white rounded-full mr-2 animate-pulse"></div>Newest Call</span>
                <span class="flex items-center"><div class="w-3 h-3 bg-yellow-300 rounded-full mr-2"></div>Active</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-6 px-8 text-xl font-bold text-gray-700 uppercase tracking-wider">Queue Number</th>
                        <th class="py-6 px-8 text-xl font-bold text-gray-700 uppercase tracking-wider">Counter</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($currentQueues as $i => $queue)
                        <tr class="@if($i === 0) bg-gradient-to-r from-yellow-50 to-yellow-100 animate-pulse @else hover:bg-blue-50 @endif transition-colors duration-200">
                            <td class="py-8 px-8 text-center">
                                <div class="text-5xl font-black text-gray-800 tabular-nums @if($i === 0) text-blue-600 @endif">{{ $queue->formatted_number }}</div>
                            </td>
                            <td class="py-8 px-8 text-center">
                                <span class="inline-flex items-center px-6 py-3 rounded-full text-xl font-bold @if($i === 0) bg-blue-600 text-white @else bg-blue-100 text-blue-800 @endif">
                                    {{ optional($queue->serviceCounter)->name ?: 'Not Assigned' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


