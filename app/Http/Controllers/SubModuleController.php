<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\SubModule;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class SubModuleController extends Controller
{
    public function index()
    {
        $submodules = SubModule::latest()->get();
        $modules = Module::all();
        return view('system.pages.submodules.index', compact('submodules', 'modules'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request, SubModule $submodule): ?JsonResponse
    {
        $data = $request->validate([
            'module_id' => 'required|integer|exists:modules,id',
            'name' => 'required|string|unique:sub_modules,name',
            'slug' => 'required|string|unique:sub_modules,slug',
            'sort_order' => 'nullable|integer'
        ]);

        try {
            $submodule->create($data);
            return response()->json([
                'status' => 'success',
                'message' => 'Submodule created successfully!'
            ], Response::HTTP_CREATED);
        }
        catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Operation failed: '.$e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(SubModule $submodule)
    {

    }

    public function edit(SubModule $submodule)
    {
        $modules = Module::all();
        return view('system.pages.submodules.edit', compact('submodule', 'modules'));
    }

    public function update(Request $request, SubModule $submodule): ?JsonResponse
    {
        $data = $request->validate([
            'module_id' => 'required|integer|exists:modules,id',
            'name' => ['required','string',Rule::unique('sub_modules', 'name')->ignore($submodule->id)],
            'slug' => ['required','string', Rule::unique('sub_modules', 'slug')->ignore($submodule->id)],
        ]);

        try {
            $submodule->update($data);
            return response()->json([
                'status' => 'success',
                'message' => 'Submodule updated successfully!'
            ], Response::HTTP_OK);
        }
        catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Operation failed: '.$e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(SubModule $submodule): ?JsonResponse
    {
        try {
            $submodule->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Submodule deleted successfully!'
            ], Response::HTTP_OK);
        }
        catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Operation failed: '.$e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
