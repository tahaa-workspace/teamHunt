<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'skills_required' => 'required|string|max:500',
            'max_members'     => 'required|integer|min:1|max:50',
        ]);

        // Project::create($validated);

        $project = new Project();
        $project->title = $validated['title'];
        $project->description = $validated['description'];
        $project->skills_required = $validated['skills_required'];
        $project->max_members = $validated['max_members'];
        $project->save();

        return redirect()->route('projects.index')
                         ->with('success', 'Project created successfully!');
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'skills_required' => 'required|string|max:500',
            'max_members'     => 'required|integer|min:1|max:50',
        ]);

        // $project->update($validated);

        $project->title           = $validated['title'];
        $project->description     = $validated['description'];
        $project->skills_required = $validated['skills_required'] ?? null;
        $project->max_members     = $validated['max_members'];
        $project->save();

        return redirect()->route('projects.index')
                         ->with('success', 'Project updated successfully!');
    }

    public function destroy($id)
    {
        Project::findOrFail($id)->delete();

        return redirect()->route('projects.index')
                         ->with('success', 'Project deleted successfully!');
    }
}