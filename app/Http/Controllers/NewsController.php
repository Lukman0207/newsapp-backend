<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = News::orderBy('created_at', 'desc')->get();
        return response()->json($news)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Store a newly created resource in storage.
     * Only accessible by reporter and admin
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|file|image|max:2048',
            'category' => 'required|string|max:100',
            'date' => 'required|date',
            'status' => 'required|in:draft,published',
        ]);

        $newsData = [
            'title' => $request->title,
            'content' => $request->content,
            'category' => $request->category,
            'date' => $request->date,
            'status' => $request->status,
            'user_id' => auth()->id(),
        ];

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $newsData['image'] = 'images/' . $imageName;
        }

        $news = News::create($newsData);
        return response()->json($news, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news)
    {
        return response()->json($news);
    }

    /**
     * Update the specified resource in storage.
     * Only accessible by reporter (for their own news) and admin
     */
    public function update(Request $request, News $news)
    {
        // Check if user can edit this news
        if (auth()->user()->role === 'reporter' && $news->user_id !== auth()->id()) {
            return response()->json(['message' => 'You can only edit your own news'], 403);
        }

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'image' => 'sometimes|nullable|file|image|max:2048',
            'category' => 'sometimes|string|max:100',
            'date' => 'sometimes|date',
            'status' => 'sometimes|in:draft,published',
        ]);

        $updateData = $request->only(['title', 'content', 'category', 'date', 'status']);
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $updateData['image'] = 'images/' . $imageName;
        }

        $news->update($updateData);
        $news->refresh();
        
        return response()->json($news)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Remove the specified resource from storage.
     * Only accessible by reporter (for their own news) and admin
     */
    public function destroy(News $news)
    {
        // Check if user can delete this news
        if (auth()->user()->role === 'reporter' && $news->user_id !== auth()->id()) {
            return response()->json(['message' => 'You can only delete your own news'], 403);
        }

        $news->delete();
        return response()->json(['message' => 'News deleted successfully']);
    }
}
