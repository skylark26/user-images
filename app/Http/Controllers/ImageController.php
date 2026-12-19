<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreImageRequest;
use App\Http\Resources\ImageResource;
use App\Models\Image;
use App\Services\ImageService;

class ImageController extends Controller
{
    public function __construct(protected ImageService $imageService)
    {
        $this->authorizeResource(Image::class);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        return ImageResource::collection($user->images);
    }

    public function show(Image $image)
    {
        return new ImageResource($image);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreImageRequest $request)
    {
        $image = $this->imageService->upload($request->file('image'));
        if ($image) {
            return response()->json([], 201);
        } else {
            return response()->json(['message' => 'Failed to upload an image'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Image $image)
    {
        if ($this->imageService->delete($image)) {
            return response()->json([], 204);
        } else {
            return response()->json(['message' => 'Failed to delete an image'], 500);
        }
    }
}
