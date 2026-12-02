
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/habits/{userId}', function ($userId) {
    $habits = DB::table('habits')
        ->where('user_id', $userId)
        ->where('is_active', 1)
        ->whereNull('archived_at')
        ->get([
            'id',
            'name',
            'description',
            'category',
            'target_value',
            'unit',
            'frequency_type',
            'times_per_period',
            'start_date',
            'end_date',
        ]);

    return response()->json([
        'success' => true,
        'data' => $habits,
    ]);
});