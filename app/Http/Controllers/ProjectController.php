<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    // 1. AFFICHER tous les projets
    public function index()
    {
        $projects = Project::all();
        return view('welcome', compact('projects'));
    }

    // 2. AFFICHER le formulaire d'ajout
    public function create()
    {
        return view('projects.create');
    }

    // 3. ENREGISTRER le nouveau projet
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable',
            'link' => 'nullable',
        ]);

        Project::create($request->all());

        return redirect('/')->with('success', 'Projet ajouté avec succès !');
    }

    // 4. AFFICHER le formulaire de modification
    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('projects.edit', compact('project'));
    }

    // 5. METTRE À JOUR le projet
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $project = Project::findOrFail($id);
        $project->update($request->all());

        return redirect('/')->with('success', 'Projet mis à jour !');
    }

    // 6. SUPPRIMER le projet
    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect('/')->with('success', 'Projet supprimé !');
    }
}