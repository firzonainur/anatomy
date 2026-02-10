<?php

namespace App\Http\Controllers;

use App\Models\AnatomySystem;
use App\Models\Organ;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    // Systems
    public function listSystems()
    {
        $systems = AnatomySystem::all();
        return view('admin.systems.index', compact('systems'));
    }

    public function createSystem()
    {
        return view('admin.systems.create');
    }

    public function storeSystem(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:anatomy_systems,slug',
            'icon' => 'nullable|image|max:2048', // 2MB max
            'description' => 'nullable|string',
        ]);

        $system = new AnatomySystem($validated);

        if ($request->hasFile('icon')) {
            $path = $request->file('icon')->store('systems/icons', 'public');
            $system->icon = $path;
        }

        $system->save();

        return redirect()->route('admin.systems.index')->with('success', 'System created successfully.');
    }

    public function editSystem(AnatomySystem $system)
    {
        return view('admin.systems.edit', compact('system'));
    }

    public function updateSystem(Request $request, AnatomySystem $system)
    {
        $validated = $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:anatomy_systems,slug,' . $system->id,
            'icon' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
        ]);

        $system->fill($validated);

        if ($request->hasFile('icon')) {
            $path = $request->file('icon')->store('systems/icons', 'public');
            $system->icon = $path;
        }

        $system->save();

        return redirect()->route('admin.systems.index')->with('success', 'System updated successfully.');
    }

    public function destroySystem(AnatomySystem $system)
    {
        $system->delete();
        return redirect()->route('admin.systems.index')->with('success', 'System deleted successfully.');
    }

    // Organs
    public function listOrgans()
    {
        $organs = Organ::with('system')->get();
        return view('admin.organs.index', compact('organs'));
    }

    public function createOrgan()
    {
        $systems = AnatomySystem::all();
        return view('admin.organs.create', compact('systems'));
    }

    public function storeOrgan(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:organs,slug',
            'system_id' => 'required|exists:anatomy_systems,id',
            'model_path' => 'nullable|file|mimes:glb,gltf,obj,fbx|max:51200', // 50MB max
            'thumbnail_path' => 'nullable|image|max:2048', // 2MB max
            'description' => 'nullable|string',
        ]);

        $organ = new Organ($validated);

        if ($request->hasFile('model_path')) {
            $path = $request->file('model_path')->store('organs/models', 'public');
            $organ->model_path = $path;
        }

        if ($request->hasFile('thumbnail_path')) {
            $path = $request->file('thumbnail_path')->store('organs/thumbnails', 'public');
            $organ->thumbnail_path = $path;
        }

        $organ->save();

        return redirect()->route('admin.organs.index')->with('success', 'Organ created successfully.');
    }

    public function editOrgan(Organ $organ)
    {
        $systems = AnatomySystem::all();
        return view('admin.organs.edit', compact('organ', 'systems'));
    }

    public function updateOrgan(Request $request, Organ $organ)
    {
        $validated = $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:organs,slug,' . $organ->id,
            'system_id' => 'required|exists:anatomy_systems,id',
            'model_path' => 'nullable|file|mimes:glb,gltf,obj,fbx|max:51200', // 50MB max
            'thumbnail_path' => 'nullable|image|max:2048', // 2MB max
            'description' => 'nullable|string',
        ]);

        $organ->fill($validated);

        if ($request->hasFile('model_path')) {
            $path = $request->file('model_path')->store('organs/models', 'public');
            $organ->model_path = $path;
        }

        if ($request->hasFile('thumbnail_path')) {
            $path = $request->file('thumbnail_path')->store('organs/thumbnails', 'public');
            $organ->thumbnail_path = $path;
        }

        $organ->save();

        return redirect()->route('admin.organs.index')->with('success', 'Organ updated successfully.');
    }

    public function destroyOrgan(Organ $organ)
    {
        $organ->delete();
        return redirect()->route('admin.organs.index')->with('success', 'Organ deleted successfully.');
    }
}
