<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreSubtaskRequest;
use App\Models\Subtask;
use App\Models\Task;

class SubtaskController extends Controller
{
    public function index()
    {
        $subtasks = Subtask::with('task')
            ->latest()
            ->paginate(5);

        return response()->json($subtasks);
    }

    public function store(StoreSubtaskRequest $request)
    {
        $task = Task::findOrFail($request->task_id);

        $subtask = $task->subtasks()->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Subtask created successfully!',
            'data' => $subtask->load('task'),
        ], 201);
    }

    public function show(Subtask $subtask)
    {
        return response()->json($subtask->load('task'));
    }

    public function update(StoreSubtaskRequest $request, Subtask $subtask)
    {
        $subtask->update($request->validated());

        return response()->json([
            'message' => 'Subtask updated successfully!',
            'data' => $subtask->load('task'),
        ]);
    }

    public function destroy(Subtask $subtask)
    {
        $subtask->delete();

        return response()->json([
            'message' => 'Subtask deleted successfully!',
        ]);
    }
}