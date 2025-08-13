<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    // Dashboard: list projects
    public function index()
    {
        
        $projects = Project::orderBy('created_at','desc')->get();
        return view('dashboard.projects.index', compact('projects'));
    }

    // Dashboard: show create form
    public function create()
    {
        return view('dashboard.projects.create');
    }

    // Store uploaded project (image handling + tags json)
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:50',
            'description' => 'nullable|string',
            'badge' => 'nullable|string|max:50',
            'link' => 'nullable|url',
            'tags' => 'nullable|string', // comma separated input
            'image' => 'nullable|image|max:5120' // max 5MB
        ]);

        // handle image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            // store in storage/app/public/projects
            $path = $file->storeAs('projects', $filename, 'public');
            $data['image'] = $path;
        }

        // convert tags string "html, css, js" -> json array
        if (!empty($data['tags'])) {
            $tags = array_values(array_filter(array_map('trim', explode(',', $data['tags']))));
            $data['tags'] = $tags;
        } else {
            $data['tags'] = [];
        }

        Project::create($data);

        return redirect()->route('projects.index')->with('success','Project added successfully.');
    }

    // Public portfolio page
    public function publicIndex()
    {
        $projects = Project::orderBy('created_at','desc')->get();
        // also send distinct categories for filter buttons
        $categories = Project::select('category')->distinct()->pluck('category')->toArray();
        return view('portfolio', compact('projects','categories'));
    }
    public function edit(Project $project)
{
    return view('dashboard.projects.edit', compact('project'));
}
}
