<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Project $project)
    {
        $this->authorize('view dashboard');
        
        $user = Auth::user();
        
        $query = $project->tasks();
        
        if ($user->hasRole('team_member')) {
            $query->where('assigned_to', Auth::id());
        }
        
        $tasks = $query->with(['assignee', 'comments.user'])->get();
        
        return response()->json($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Project $project)
    {
        $this->authorize('assign tasks');
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'assigned_to' => 'required|exists:users,id',
            'status' => 'required|in:todo,in_progress,done',
            'priority' => 'required|integer|between:1,3',
            'due_date' => 'required|date'
        ]);

        $task = $project->tasks()->create($validated);

        return response()->json($task->load('assignee'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project, Task $task)
    {
        $this->authorize('view dashboard');
        
        $user = Auth::user();
        
        if ($user->hasRole('team_member') && $task->assigned_to !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($task->load(['assignee', 'comments.user']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project, Task $task)
    {
        $user = Auth::user();
        
        if ($user->hasRole('team_member') && $task->assigned_to !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $this->authorize('update tasks');

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'assigned_to' => 'sometimes|exists:users,id',
            'status' => 'sometimes|in:todo,in_progress,done',
            'priority' => 'sometimes|integer|between:1,3',
            'due_date' => 'sometimes|date'
        ]);

        $task->update($validated);

        return response()->json($task->load('assignee'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project, Task $task)
    {
        $this->authorize('assign tasks');

        $task->delete();

        return response()->json(null, 204);
    }

    public function updateStatus(Request $request, Project $project, Task $task)
    {
        $user = Auth::user();
        
        if ($user->hasRole('team_member') && $task->assigned_to !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $this->authorize('update tasks');

        $validated = $request->validate([
            'status' => 'required|in:todo,in_progress,done'
        ]);

        $task->update($validated);

        return response()->json($task->load('assignee'));
    }
}
