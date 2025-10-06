<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\Admin\QueueAdminController;

// Route::view('/', 'welcome');

// Customer routes
Route::get('/queue', [QueueController::class, 'form'])->name('queue.form');
Route::post('/queue', [QueueController::class, 'store'])->name('queue.store');
Route::get('/ticket/{queue}', [QueueController::class, 'ticket'])->name('queue.ticket');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

// Admin routes
Route::middleware(['auth'])->group(function (): void {
    Route::get('/admin/queues', [QueueAdminController::class, 'index'])->name('admin.queue.index');
    Route::post('/admin/queues/call-next', [QueueAdminController::class, 'callNext'])->name('admin.queue.call-next');
    Route::post('/admin/queues/{queue}/assign', [QueueAdminController::class, 'assignCounter'])->name('admin.queue.assign');
    Route::post('/admin/queues/{queue}/done', [QueueAdminController::class, 'markDone'])->name('admin.queue.done');
    Route::post('/admin/settings', function (\Illuminate\Http\Request $request): \Illuminate\Http\RedirectResponse {
        $validated = $request->validate([
            'average' => ['required', 'integer', 'min:1'],
        ]);
        // Persist to .env quick and simple for demo; in production, use settings table.
        $path = base_path('.env');
        if (file_exists($path)) {
            $contents = file_get_contents($path);
            $contents = preg_replace('/^QUEUE_AVG_MINUTES=.*/m', 'QUEUE_AVG_MINUTES='.$validated['average'], $contents, -1, $count);
            if ($count === 0) {
                $contents .= "\nQUEUE_AVG_MINUTES={$validated['average']}\n";
            }
            file_put_contents($path, $contents);
        }
        return back();
    })->name('admin.queue.settings');

    // Admin-only logout route alias (uses same controller as default logout)
    Route::post('/admin/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])
        ->name('admin.logout');
});

// Public display screen
Route::get('/display', function (): \Illuminate\View\View {
    return view('display');
})->name('display');

Route::get('/display/data', function (): \Illuminate\Http\JsonResponse {
    $current = \App\Models\Queue::with('serviceCounter')
        ->today()
        ->where('status', 'called')
        ->orderByDesc('called_at')
        ->first();

    $next = \App\Models\Queue::with('serviceCounter')
        ->today()
        ->where('status', 'waiting')
        ->orderBy('queue_number')
        ->limit(3)
        ->get();

    return response()->json([
        'current' => $current,
        'next' => $next,
    ]);
})->name('display.data');
