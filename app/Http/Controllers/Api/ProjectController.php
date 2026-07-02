<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view dashboard');
        
        $user = Auth::user();
        
        if ($user->hasRole('admin')) {
            $projects = Project::with('manager')->get();
        } elseif ($user->hasRole('project_manager')) {
            $projects = Project::where('manager_id', Auth::id())->with('manager')->get();
        } else {
            $projects = Project::whereHas('tasks', function($query) {
                $query->where('assigned_to', Auth::id());
            })->with('manager')->get();
        }

        return response()->json($projects);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create project');
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:planning,in_progress,completed,on_hold'
        ]);

        $project = Project::create([
            'manager_id' => Auth::id(),
            ...$validated
        ]);

        return response()->json($project, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $this->authorize('view dashboard');
        
        $user = Auth::user();
        
        if (!$user->hasRole('admin') && 
            !$user->hasRole('project_manager') && 
            !$project->tasks()->where('assigned_to', Auth::id())->exists()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($project->load(['tasks.assignee', 'tasks.comments.user']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $this->authorize('update project');
        
        $user = Auth::user();
        
        if (!$user->hasRole('admin') && $project->manager_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after:start_date',
            'status' => 'sometimes|in:planning,in_progress,completed,on_hold'
        ]);

        $project->update($validated);

        return response()->json($project);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $this->authorize('delete project');

        $project->delete();

        return response()->json(null, 204);
    }

    public function statistics()
    {
        $this->authorize('view dashboard');
        
        $user = Auth::user();
        $stats = [
            'total_projects' => 0,
            'projects_in_progress' => 0,
            'completed_projects' => 0,
            'tasks_todo' => 0,
            'tasks_in_progress' => 0,
            'tasks_completed' => 0
        ];

        if ($user->hasRole('admin')) {
            $projects = Project::withCount('tasks')->get();
        } elseif ($user->hasRole('project_manager')) {
            $projects = Project::where('manager_id', Auth::id())->withCount('tasks')->get();
        } else {
            $projects = Project::whereHas('tasks', function($query) {
                $query->where('assigned_to', Auth::id());
            })->withCount('tasks')->get();
        }

        $stats['total_projects'] = $projects->count();
        $stats['projects_in_progress'] = $projects->where('status', 'in_progress')->count();
        $stats['completed_projects'] = $projects->where('status', 'completed')->count();

        // Task statistics
        if ($user->hasRole('team_member')) {
            $tasks = Task::where('assigned_to', Auth::id())->get();
        } else {
            $tasks = Task::whereIn('project_id', $projects->pluck('id'))->get();
        }

        $stats['tasks_todo'] = $tasks->where('status', 'todo')->count();
        $stats['tasks_in_progress'] = $tasks->where('status', 'in_progress')->count();
        $stats['tasks_completed'] = $tasks->where('status', 'done')->count();

        return response()->json($stats);
    }
}
