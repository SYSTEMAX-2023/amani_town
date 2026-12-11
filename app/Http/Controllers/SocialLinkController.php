<?php

namespace App\Http\Controllers;

use App\Models\SocialLink;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SocialLinkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $socials = SocialLink::all();
        return view('system.pages.settings.socials', compact('socials'));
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
     * @param Request $request
     * @param SocialLink $socialLink
     * @return JsonResponse
     */
    public function store(Request $request, SocialLink $socialLink) : ?JsonResponse
    {
        $validated = $request->validate([
            'slug' => ['required','in:instagram,youtube,google,facebook,x,thread,tiktok,linkedin,whatsapp'],
            'link' => ['required','string','url'],
            'show_on_website' => ['required','boolean']
        ]);

        try {
            $attrs = array_merge($validated, ['created_by'=>auth()->id(),'updated_by'=>auth()->id()]);
            $socialLink->create($attrs);

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully saved',
            ], Response::HTTP_CREATED);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}",
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     * @param SocialLink $social
     * @return mixed
     */
    public function show(SocialLink $social)
    {
        return view('system.pages.settings.social_edit', compact('social'));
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
     * @param Request $request
     * @param SocialLink $social
     * @return JsonResponse|null
     */
    public function update(Request $request, SocialLink $social) : ?JsonResponse
    {
        $validated = $request->validate([
            'slug' => ['required','in:instagram,youtube,google,facebook,x,thread,tiktok,linkedin,whatsapp'],
            'link' => ['required','string','url'],
            'show_on_website' => ['required','boolean']
        ]);

        try {
            $attrs = array_merge($validated, ['updated_by'=>auth()->id()]);
            $social->update($attrs);

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully updated',
            ], Response::HTTP_OK);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}",
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param SocialLink $social
     * @return JsonResponse|null
     */
    public function destroy(SocialLink $social) : ?JsonResponse
    {
        try {
            $social->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully deleted',
            ], Response::HTTP_OK);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}",
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
