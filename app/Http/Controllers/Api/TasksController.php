<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Exception;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class TasksController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return Inertia::render(
            'tasks/Home',
            [
                'tasks' => $tasks,
            ]
        );
    }

    public function destroy(Task $task): JsonResponse
    {
        $this->authorize('delete', $task);
        return response()->json(null, 404);
        try {
            $task->delete();
            return response()->json(null, 204);
        } catch (Exception $e) {
            Log::error("Faild to delete task", [
                'task_id' => $task->id,
                'error' => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Faild to delete task'], 500);
        }
    }
}
