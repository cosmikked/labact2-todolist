<?php

namespace App\Http\Controllers;

use App\Models\TaskList;
use App\Models\User;
use Illuminate\Http\Request;

class TaskListController extends Controller
{
    /**
     * Loads all task lists with the tasks of the first list preloaded.
     * 
     * If request expects JSON (e.g. from a fetch api call), only returns the taskLists
     * If request is from traditional page loads, returns a Blade view loaded with all task lists and the tasks for the first list (used in first page load for tasks index page)
     */
    public function index(Request $request)
    {
        $user = User::find(session('user_id'));
        if(is_null($user)) {
            return redirect()->route('login.show');
        }

        $taskLists = $user->taskLists()->get();

        $firstList = $taskLists->first();
        $firstListTasks = $firstList ? $firstList->tasks()->get() : [];
        $currentListId = $firstList ? $firstList->id : null;

        if($request->expectsJson()) {
            return response()->json($taskLists);
        }

        return view('tasks.index', compact('taskLists', 'firstListTasks', 'currentListId'));
    }

    public function getTasks(int $listId) {
        $user = User::find(session('user_id'));
        if (is_null($user)) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $taskList = $user->taskLists()->find($listId);
        if(is_null($taskList)) {
            return response()->json(['error' => 'List not found'], 404);
        }

        return response()->json($taskList->tasks()->get());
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
     * 
     * Expects a name variable in the body. 
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $user = User::find(session('user_id'));
        $taskList = $user->taskLists()->create($validated);

        $taskList->load('tasks');

        return response()->json($taskList, 201);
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
    public function update(Request $request, int $id)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $list = TaskList::find($id);
        $list->name = $request->input('name');
        $list->save();

        return response()->json($list);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        TaskList::findOrFail($id)->delete();

        return response()->json(null, 204); // 204 - No Content Found 
    }
}
