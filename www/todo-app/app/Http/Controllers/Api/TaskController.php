<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Просмотр всех задач (GET /tasks)
    public function index()
    {
        return response()->json(Task::all());
    }

    // Создание (POST /tasks)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255', // Валидация по требованию №3
            'description' => 'nullable|string',
            'status' => 'nullable|string'
        ]);

        $task = Task::create($validated);
        return response()->json($task, 201);
    }

    // Просмотр одной задачи (GET /tasks/{id})
    public function show(Task $task)
    {
        return response()->json($task);
    }

    // Обновление (PUT /tasks/{id})
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string'
        ]);

        $task->update($validated);
        return response()->json($task);
    }

    // Удаление (DELETE /tasks/{id})
    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(null, 204);
    }
}
