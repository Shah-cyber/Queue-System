<x-admin-layout>
    <div class="space-y-6">
        <!-- Header with Call Next -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 md:gap-4">
            <h1 class="text-2xl font-semibold text-gray-900">Queue Dashboard</h1>
            @livewire('admin.call-next')
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <!-- QR Code -->
            <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-200 p-5 order-1">
                <h2 class="font-semibold mb-2 text-gray-900">Customer QR Code</h2>
                <p class="text-sm text-gray-500 mb-3">Scan to open the queue form.</p>
                <div class="bg-white p-2 inline-block">
                    {!! QrCode::size(160)->generate(url('/queue')) !!}
                </div>
            </div>
            
            <!-- Queue Dashboard -->
            @livewire('admin.queue-dashboard')
        </div>

        <!-- Settings -->
        <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-200 p-6">
            <h2 class="font-semibold mb-4 text-gray-900">Settings</h2>
            <form method="POST" action="{{ route('admin.queue.settings') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                @csrf
                <label class="text-sm text-gray-600 font-medium">Average service time (minutes):</label>
                <input type="number" name="average" min="1" value="{{ $average }}" class="w-full sm:w-24 rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Save</button>
            </form>
        </div>

        <!-- Counter Management -->
        <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-200 p-6">
            @livewire('admin.counters-manager')
        </div>
    </div>
</x-admin-layout>


