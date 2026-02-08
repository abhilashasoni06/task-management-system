<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TestTaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::query()->orderBy('priority', 'asc');

        if ($request->has('project_id') && $request->project_id != '') {
            $query->where('project_id', $request->project_id);
        }

        $tasks = $query->get();
        $projects = Project::all();

        return view('tasks.index', compact('tasks', 'projects'));
    }

    public function create()
    {
        $projects = Project::all();
        return view('tasks.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        $maxPriority = Task::max('priority') ?? 0;

        Task::create([
            'name' => $request->name,
            'project_id' => $request->project_id,
            'priority' => $maxPriority + 1,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully');
    }

    public function edit(Task $task)
    {
        $projects = Project::all();
        return view('tasks.edit', compact('task', 'projects'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        $task->update([
            'name' => $request->name,
            'project_id' => $request->project_id,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'tasks' => 'required|array',
            'tasks.*.id' => 'required|exists:tasks,id',
        ]);

        try {
            DB::beginTransaction();

            $orderedIds = array_map(function ($t) { return $t['id']; }, $request->tasks);

            $priority = 1;
            foreach ($orderedIds as $id) {
                Task::where('id', $id)->update(['priority' => $priority]);
                $priority++;
            }

           $remaining = Task::whereNotIn('id', $orderedIds)->orderBy('priority', 'asc')->get();
            foreach ($remaining as $task) {
                Task::where('id', $task->id)->update(['priority' => $priority]);
                $priority++;
            }

            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Task reorder failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Unable to reorder tasks: ' . $e->getMessage()], 500);
        }
    }
}
