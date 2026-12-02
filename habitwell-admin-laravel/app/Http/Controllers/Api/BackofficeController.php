<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BackofficeController extends Controller
{
    private array $models = [
        'users' => \App\Models\User::class,
        'categories' => \App\Models\Category::class,
        'habits' => \App\Models\Habit::class,
        'achievements' => \App\Models\Achievement::class,
        'contents' => \App\Models\Content::class,
        'user_achievements' => \App\Models\UserAchievement::class,
    ];

    private function model(string $resource): string
    {
        abort_unless(isset($this->models[$resource]), 404, 'Resource tidak ditemukan');
        return $this->models[$resource];
    }

    public function index(string $resource)
    {
        $model = $this->model($resource);
        $items = $model::query()->latest('id')->get();
        return response()->json($items->map(fn ($item) => $this->forDashboard($resource, $item->toArray())));
    }

    public function store(Request $request, string $resource)
    {
        $model = $this->model($resource);
        $data = $request->except(['id', 'password_confirmation']);
        $data = $this->forDatabase($resource, $data);

        $item = $model::create($data);
        return response()->json($this->forDashboard($resource, $item->toArray()), 201);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $model = $this->model($resource);
        $item = $model::findOrFail($id);
        $data = $request->except(['id', 'password_confirmation']);
        $data = $this->forDatabase($resource, $data);

        $item->update($data);
        return response()->json($this->forDashboard($resource, $item->fresh()->toArray()));
    }

    public function destroy(string $resource, int $id)
    {
        $model = $this->model($resource);
        $item = $model::findOrFail($id);
        $item->delete();
        return response()->json(['deleted' => true]);
    }

    private function forDatabase(string $resource, array $data): array
    {
        if ($resource === 'users') {
            unset($data['habits']);

            if (array_key_exists('status', $data)) {
                $data['account_status'] = $data['status'] === 'Aktif' ? 'active' : 'suspended';
            }
        }

        if (in_array($resource, ['categories', 'achievements'], true) && array_key_exists('desc', $data)) {
            $data['description'] = $data['desc'];
            unset($data['desc']);
        }

        return $data;
    }

    private function forDashboard(string $resource, array $data): array
    {
        if (in_array($resource, ['categories', 'achievements'], true)) {
            $data['desc'] = $data['description'] ?? null;
            unset($data['description']);
        }

        if ($resource === 'user_achievements') {
            $data['achievementId'] = $data['achievement_id'];
            unset($data['achievement_id']);
        }

        return $data;
    }
}
