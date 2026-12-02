<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Category;
use App\Models\Content;
use App\Models\Habit;
use App\Models\User;
use App\Models\UserAchievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class FrontofficeController extends Controller
{
    public function catalog()
    {
        return response()->json([
            'categories' => Category::where('status', 'Aktif')->orderBy('name')->get(),
            'achievements' => Achievement::where('status', 'Aktif')->orderBy('id')->get(),
            'contents' => Content::where('status', 'Diterbitkan')->orderByDesc('date')->get(),
            'wellnessActivities' => DB::table('wellness_activities')->where('is_active', true)->orderBy('id')->get(),
            'subscriptionPlans' => DB::table('subscription_plans')->where('is_active', true)->orderBy('price')->get(),
        ]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'username' => ['sometimes', 'nullable', 'string', 'max:40', 'unique:users,username'],
        ]);
        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'username' => $data['username'] ?? null,
                'password' => Hash::make($data['password']),
                'status' => 'Aktif',
                'account_status' => 'active',
                'joined' => now()->toDateString(),
            ]);

            DB::table('user_settings')->insert([
                'user_id' => $user->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $user;
        });

        return $this->authenticated($user, 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $user = User::where('email', strtolower($data['email']))->first();

        if (
            ! $user
            || ! Hash::check($data['password'], $user->password)
            || $user->status !== 'Aktif'
            || $user->account_status !== 'active'
        ) {
            return response()->json(['message' => 'Email atau kata sandi salah'], 401);
        }

        $user->last_login_at = now();
        $user->save();

        return $this->authenticated($user);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Berhasil keluar']);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function habits(Request $request)
    {
        return response()->json(Habit::where('user_id', $request->user()->id)->orderByDesc('id')->get());
    }

    public function storeHabit(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'cat' => ['required', 'string', 'exists:categories,name'],
            'target' => ['required', 'integer', 'min:1'],
            'icon' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'unit' => ['nullable', 'string', 'max:30'],
            'frequency_type' => ['nullable', 'in:daily,selected_days,multiple_times'],
            'times_per_period' => ['nullable', 'integer', 'min:1'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
        $user = $request->user();
        $habit = Habit::create([
            ...$data,
            'user_id' => $user->id,
            'user' => $user->name,
            'email' => $user->email,
            'done' => 0,
            'total' => $data['target'],
            'status' => 'Belum Mulai',
            'start_date' => $data['start_date'] ?? now()->toDateString(),
        ]);

        return response()->json($habit, 201);
    }

    public function updateHabit(Request $request, int $id)
    {
        $habit = Habit::where('user_id', $request->user()->id)->findOrFail($id);
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'cat' => ['sometimes', 'string', 'exists:categories,name'],
            'target' => ['sometimes', 'integer', 'min:1'],
            'done' => ['sometimes', 'integer', 'min:0'],
            'total' => ['sometimes', 'integer', 'min:1'],
            'status' => ['sometimes', 'in:Berjalan,Selesai,Belum Mulai'],
            'icon' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);
        $habit->update($data);

        return response()->json($habit->fresh());
    }

    public function deleteHabit(Request $request, int $id)
    {
        Habit::where('user_id', $request->user()->id)->findOrFail($id)->delete();

        return response()->json(['deleted' => true]);
    }

    public function claimAchievement(Request $request, int $id)
    {
        $achievement = Achievement::where('status', 'Aktif')->findOrFail($id);
        $claim = UserAchievement::firstOrCreate([
            'email' => $request->user()->email,
            'achievement_id' => $achievement->id,
        ]);

        return response()->json($claim, $claim->wasRecentlyCreated ? 201 : 200);
    }

    private function authenticated(User $user, int $status = 200)
    {
        return response()->json([
            'token' => $user->createToken('habitwell-frontoffice')->plainTextToken,
            'user' => $user,
        ], $status);
    }
}
