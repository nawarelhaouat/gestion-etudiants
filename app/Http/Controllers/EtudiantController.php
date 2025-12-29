<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EtudiantController extends Controller
{
    // Afficher la liste des étudiants
    public function index()
    {
        $etudiants = Etudiant::all();
        return view('etudiants.index', compact('etudiants'));
    }

    // Afficher le formulaire pour créer un étudiant
    public function create()
    {
        return view('etudiants.create');
    }

    // Stocker un nouvel étudiant
    public function store(Request $request)
{
    $request->validate([
        'appoge' => 'required|unique:etudiants',
        'nom' => 'required',
        'prenom' => 'required',
        'email' => 'required|email|unique:etudiants',
        'tel' => 'required',
        'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
    ]);

    $data = $request->only([
        'appoge',
        'nom', 
        'prenom',
        'email',
        'tel'
    ]);

    // Gestion de l'upload de la photo
    if ($request->hasFile('profile_photo')) {
        $photoPath = $request->file('profile_photo')->store('profile-photos', 'public');
        $data['profile_photo'] = $photoPath;
    }

    Etudiant::create($data);

    return redirect()->route('etudiants.index')->with('success', 'Étudiant créé avec succès.');
}

    // Afficher un étudiant spécifique
    public function show(Etudiant $etudiant)
    {
        return view('etudiants.show', compact('etudiant'));
    }

    // Afficher le formulaire d'édition
    public function edit(Etudiant $etudiant)
    {
        return view('etudiants.edit', compact('etudiant'));
    }

    // Mettre à jour un étudiant
    public function update(Request $request, Etudiant $etudiant)
{
    $request->validate([
        'appoge' => 'required|unique:etudiants,appoge,' . $etudiant->id,
        'nom' => 'required',
        'prenom' => 'required',
        'email' => 'required|email',
        'tel' => 'required',
        'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
    ]);

    $data = $request->only([
        'appoge',
        'nom',
        'prenom',
        'email',
        'tel'
    ]);

    // Gestion de l'upload de la photo pour l'édition
    if ($request->hasFile('profile_photo')) {
        // Supprimer l'ancienne photo si elle existe
        if ($etudiant->profile_photo && Storage::exists('public/' . $etudiant->profile_photo)) {
            Storage::delete('public/' . $etudiant->profile_photo);
        }
        
        $photoPath = $request->file('profile_photo')->store('profile-photos', 'public');
        $data['profile_photo'] = $photoPath;
    }

    $etudiant->update($data);

    return redirect()->route('etudiants.index')->with('success', 'Étudiant mis à jour avec succès.');
}

    // Supprimer un étudiant
    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();
        return redirect()->route('etudiants.index')->with('success', 'Étudiant supprimé avec succès.');
    }
}