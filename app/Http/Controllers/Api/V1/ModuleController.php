<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreModuleRequest;
use App\Http\Requests\UpdateModuleRequest;
use App\Http\Resources\ModuleCollection;
use App\Http\Resources\ModuleResource;
use App\Models\Catalog\Module;
use App\Models\Catalog\Track;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request, $trackId)
    {
        $track = Track::findOrFail($trackId);
        $this->authorize('view', $track);

        $query = Module::where('track_id', $trackId)
            ->with('lessons')
            ->orderBy('sort_order');

        $modules = $query->paginate($request->get('per_page', 15));

        return new ModuleCollection($modules);
    }

    public function store(StoreModuleRequest $request, $trackId)
    {
        $track = Track::findOrFail($trackId);
        $this->authorize('update', $track);

        $module = Module::create(array_merge($request->validated(), ['track_id' => $trackId]));

        return new ModuleResource($module->load('lessons'));
    }

    public function show(Module $module)
    {
        $this->authorize('view', $module);

        return new ModuleResource($module->load('lessons'));
    }

    public function update(UpdateModuleRequest $request, Module $module)
    {
        $this->authorize('update', $module);

        $module->update($request->validated());

        return new ModuleResource($module->load('lessons'));
    }

    public function destroy(Module $module)
    {
        $this->authorize('delete', $module);

        $module->delete();

        return response()->noContent();
    }

    public function reorder(Request $request, $trackId)
    {
        $track = Track::findOrFail($trackId);
        $this->authorize('update', $track);

        $request->validate([
            'modules' => 'required|array',
            'modules.*.id' => 'required|exists:modules,id',
            'modules.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->modules as $moduleData) {
            Module::where('id', $moduleData['id'])->update(['sort_order' => $moduleData['sort_order']]);
        }

        return response()->json(['message' => 'Modules reordered successfully']);
    }
}
