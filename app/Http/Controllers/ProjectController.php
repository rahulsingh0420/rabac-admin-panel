<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(){
        $data['projects'] = Project::all();
        return view('projects.index', $data);
    }

    public function create(Request $request){
        return view('projects.create');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:projects,name,',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
        ]);
        $validated['user_id'] = auth()->id();
        Project::create($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully.');
    }

    public function edit(Project $project){
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project){
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:projects,name,'.$project->id,
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
        ]);
        $project->update($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project){
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully.');
    }

    public function show(Project $project){
        return view('projects.show', compact('project'));
    }

}
