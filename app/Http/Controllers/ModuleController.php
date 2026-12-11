<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::orderBy('sort_order')->get();
        return view('system.pages.modules.index', compact('modules'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request, Module $module): ?JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:modules',
            'slug' => 'required|string|max:255|unique:modules',
            'sort_order' => 'nullable|numeric:|min:0',
        ]);
        try {
            $module->create($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Module created successfully',
            ], Response::HTTP_CREATED);
        }
        catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Operation failed: '.$e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(Module $module)
    {
        //
    }

    public function edit(Module $module)
    {
        return view('system.pages.modules.edit', compact('module'));
    }

    public function update(Request $request, Module $module): ?JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('modules')->ignore($module->id)],
            'slug' => ['required','string','max:255',Rule::unique('modules')->ignore($module->id)],
            'sort_order' => 'nullable|numeric:|min:0',
            'module_id' => 'required|integer|exists:modules,id',
        ]);

        try {
            $module->update($data);
            return response()->json([
                'status' => 'success',
                'message' => 'Module updated successfully',
            ], Response::HTTP_OK);
        }
        catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Operation failed: '.$e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(Module $module): ?JsonResponse
    {
        try {
            $module->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Module deleted successfully',
            ], Response::HTTP_OK);
        }
        catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Operation failed: '.$e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
