<?php

namespace App\Http\Controllers;

use App\Models\Terms;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TermsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $terms = Terms::all();
        return view('system.pages.terms.index',compact('terms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): ?JsonResponse
    {
        $request->validate([
            'type' => 'required',
            'file' => 'required|mimes:pdf|max:2048',
        ],[
            'type.required' => 'Document type is required.',
            'file.required' => 'File is required.',
            'file.mimes' => 'File type must be pdf.',
            'file.max' => 'File size must be less than 2MB.',
        ]);

        $path = null;
        $storage = Storage::disk('public');
        try {
            $term = Terms::where('type',$request->type)->first();

            if ($term?->path && $storage->exists($term?->path)) {
                $storage->delete($term?->path);
            }

            $file = $request->file('file');
            $path = $storage->putFile('terms', $file);
            $term = Terms::updateOrCreate(['type' => $request->type],['path' => $path]);

            return response()->json([
                'status' => 'success',
                'message' => 'File successfully uploaded.'
            ]);
        }
        catch (Exception $e) {
            if ($path && $storage->exists($path)) { $storage->delete($path); }
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to upload: '.$e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Terms $term) : ?JsonResponse
    {
        if(! $request->user() || ! hasPermissionTo('terms.delete')){
            return response()->json(['status'=>'error','message'=>'Unauthorized access.'], Response::HTTP_FORBIDDEN);
        }

        $storage = Storage::disk('public');
        try {
            $path = $term->path;
            $term->delete();
            if($path && $storage->exists($path)) $storage->delete($path);
            return response()->json([
                'status' => 'success',
                'message' => 'File successfully deleted.'
            ]);
        }
        catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete: '.$e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function preview($id)
    {
        $term = Terms::findOrFail($id);

        if (! $term->path) {
            abort(404, 'No attachment found');
        }

        // storage path
        $disk = Storage::disk('public');
        $file = $term->path;

        if (! $disk->exists($file)) {
            abort(404, 'File not found');
        }

        $fullPath = $disk->path($file);
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $mime = mime_content_type($fullPath) ?: $disk->mimeType($file);

        if ($ext === 'pdf' || str_contains($mime, 'pdf')) {
            $streamUrl = route('documents.stream', ['path' => $file]);
            return view('system.pages.terms.preview-pdf', compact('streamUrl', 'term'));
        }

        if (in_array($ext, ['docx', 'doc'])) {
            try {
                $phpWord = IOFactory::load($fullPath);
                $writer = IOFactory::createWriter($phpWord, 'HTML');
                ob_start();
                $writer->save('php://output');
                $html = ob_get_clean();

                return view('system.pages.terms.preview-docx', compact('html', 'term'));
            } catch (Throwable $e) {
                // fallback: provide download link
                return view('system.pages.terms.preview-fallback', [
                    'message' => 'Could not render DOCX inline. You can download it instead.',
                    'url' => route('documents.stream', ['path' => $file]),
                    'term' => $term,
                ]);
            }
        }

        // unknown -> fallback
        return view('system.pages.terms.preview-fallback', [
            'message' => 'Preview not supported for this file type.',
            'url' => route('documents.stream', ['path' => $file]),
            'topic' => $term,
        ]);
    }

    /**
     * Stream file from storage (public disk).
     */
    public function stream($path): BinaryFileResponse
    {
        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            abort(404);
        }

        $fullPath = $disk->path($path);
        $mime = mime_content_type($fullPath) ?: $disk->mimeType($path);

        return response()->file($fullPath, [
            'Content-Type' => $mime,
        ]);
    }
}
