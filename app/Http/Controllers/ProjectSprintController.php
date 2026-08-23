<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Sprint;
use App\Models\Task;
use App\Models\User;
use App\Services\AgileMetricsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectSprintController extends Controller
{
    public function index()
    {
        $projects = Project::with(['client', 'techLead', 'sprints', 'tasks'])->get();
        return view('projects.index', compact('projects'));
    }

    public function show(Project $project, AgileMetricsService $agileService)
    {
        $project->load(['client', 'techLead', 'sprints.tasks', 'tasks.assignee']);
        $activeSprint = $project->sprints()->where('status', 'active')->first() ?? $project->sprints()->first();
        
        $burndown = $agileService->getSprintBurndown($activeSprint);
        $bugSeverity = $agileService->getBugSeverityDistribution();

        $developers = User::where('status', 'active')->get();

        return view('projects.show', compact('project', 'activeSprint', 'burndown', 'bugSeverity', 'developers'));
    }

    public function kanban(Sprint $sprint)
    {
        $sprint->load(['project', 'tasks.assignee', 'tasks.reporter']);
        $developers = User::where('status', 'active')->get();
        return view('projects.kanban', compact('sprint', 'developers'));
    }

    public function storeTask(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:feature,bug',
            'priority' => 'required|in:low,medium,high,critical',
        ]);

        $task = Task::create([
            'project_id' => $request->project_id,
            'sprint_id' => $request->sprint_id,
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'priority' => $request->priority,
            'status' => $request->status ?? 'todo',
            'assignee_id' => $request->assignee_id,
            'reporter_id' => Auth::id(),
            'points' => $request->points ?? 2,
            'git_branch' => $request->git_branch,
        ]);

        return back()->with('success', 'Task created successfully.');
    }

    public function updateTaskStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:backlog,todo,in_progress,qa_testing,done',
        ]);

        $task->update(['status' => $request->status]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'task' => $task]);
        }

        return back()->with('success', 'Task status updated.');
    }
}
