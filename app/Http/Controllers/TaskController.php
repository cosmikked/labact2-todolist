<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, int $id)
    {
        $user = User::find(session('user_id'));
        if(is_null($user)) return;

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'status'    => 'required|in:todo,inprogress,completed',
            'deadline'  => 'nullable|date',
            'notes'     => 'nullable|string',
        ]);

        $taskList = $user->taskLists()->find($id);
        if(is_null($taskList)) {
            return response()->json(['error' => 'List not found'], 404);
        }

        $validated['user_id'] = $user->id;
        $validated['task_list_id'] = $taskList->id;

        $task = Task::create($validated);

        return response()->json($task, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $listId, int $taskId)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'status'    => 'required|in:todo,inprogress,completed',
            'deadline'  => 'nullable|date',
            'notes'     => 'nullable|string',
        ]);

        $user = User::find(session('user_id'));

        $taskList = $user->taskLists()->find($listId);
        if (is_null($taskList)) {
            return response()->json(['error' => 'List not found'], 404);
        }

        $task = $taskList->tasks()->find($taskId);
        if (is_null($task)) {
            return response()->json(['error' => 'Task not found'], 404);
        }

        $task->fill($validated);
        $task->save();

        return response()->json($task);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $listId, int $id)
    {
        $user = User::find(session('user_id'));
        if (is_null($user)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $taskList = $user->taskLists()->find($listId);
        if (is_null($taskList)) {
            return response()->json(['error' => 'List not found'], 404);
        }

        $task = $taskList->tasks()->find($id);
        if (is_null($task)) {
            return response()->json(['error' => 'Task not found'], 404);
        }

        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }
}
