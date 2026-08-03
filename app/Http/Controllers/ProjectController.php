<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // USER VIEW
    public function index()
    {
        $projects = Project::all();
        return view('project', compact('projects'));
    }

    // ADMIN VIEW
    public function admin()
    {
        $projects = Project::all();
        return view('admin.project.index', compact('projects'));
    }

    // CREATE
    public function create()
    {
        return view('admin.project.create');
    }

    // STORE
     public function store(Request $request)
{
    $request->validate([
        'title' => 'required|max:255',
        'category' => 'required|max:100',
        'description' => 'nullable',
        'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('projects', 'public');
    }

    Project::create([
        'title' => $request->title,
        'category' => $request->category,
        'description' => $request->description,
        'image' => $imagePath
    ]);

    return redirect('/admin/project')->with('success', 'Berhasil ditambah');
}

    // EDIT
    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('admin.project.edit', compact('project'));
    }

    // UPDATE
    public function update(Request $request, $id)
{
    $project = Project::findOrFail($id);

    $request->validate([
        'title' => 'required|max:255',
        'category' => 'required|max:100',
        'description' => 'nullable',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $data = $request->all();

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('projects', 'public');
    }

    $project->update($data);

    return redirect('/admin/project')->with('success', 'Project berhasil diupdate');
}
    // DELETE
    public function delete($id)
    {
        Project::destroy($id);
        return redirect('/admin/project')->with('success', 'Berhasil dihapus');
    }

 
}
