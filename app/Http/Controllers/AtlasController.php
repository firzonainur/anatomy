<?php

namespace App\Http\Controllers;

use App\Models\AnatomySystem;
use App\Models\Organ;
use Illuminate\Http\Request;

class AtlasController extends Controller
{
    public function index()
    {
        $systems = AnatomySystem::with('organs')->get();
        return view('atlas.index', compact('systems'));
    }

    public function show($systemSlug, $organSlug = null)
    {
        $system = AnatomySystem::where('slug', $systemSlug)->firstOrFail();
        
        if ($organSlug) {
            $organ = Organ::where('slug', $organSlug)
                          ->where('system_id', $system->id)
                          ->with('assets')
                          ->firstOrFail();
            return view('atlas.show', compact('system', 'organ'));
        }

        // If no organ specified, maybe show the first one or a system overview?
        // For now, let's redirect to the first organ if available, else show system detail
        if ($system->organs->count() > 0) {
            return redirect()->route('atlas.show', ['system' => $system->slug, 'organ' => $system->organs->first()->slug]);
        }
        
        return view('atlas.system', compact('system'));
    }
}
