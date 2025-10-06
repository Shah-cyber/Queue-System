<x-guest-layout>
    <div class="max-w-md mx-auto mt-8 p-6 bg-white rounded-lg shadow-sm ring-1 ring-gray-200">
        <h1 class="text-2xl font-semibold mb-4 text-gray-900">Join the Queue</h1>
        <form method="POST" action="{{ route('queue.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700">Name</label>
                <input name="name" required class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500" value="{{ old('name') }}" />
                @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700">Phone</label>
                <input name="phone" required class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500" value="{{ old('phone') }}" />
                @error('phone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md">Get Queue Number</button>
        </form>
    </div>
</x-guest-layout>



