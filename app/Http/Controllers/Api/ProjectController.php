<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Project::query()->with('tags');

        if ($request->filled('tag')) {
            $tagSlug = $request->string('tag')->toString();
            $query->whereHas('tags', function ($tagQuery) use ($tagSlug): void {
                $tagQuery->where('slug', $tagSlug);
            });
        }

        if ($request->boolean('highlight') || $request->boolean('is_highlight')) {
            $query->highlighted();
        } elseif ($request->boolean('featured') || $request->boolean('is_featured')) {
            $query->featured();
        } else {
            $query->latest();
        }

        $projects = $query->get();

        return response()->json([
            'data' => $projects,
        ]);
    }

    public function highlights(): JsonResponse
    {
        $highlights = Project::highlighted()
            ->with('tags')
            ->limit(6)
            ->get();

        return response()->json([
            'data' => $highlights,
        ]);
    }

    public function featured(): JsonResponse
    {
        $featured = Project::featured()
            ->with('tags')
            ->first();

        return response()->json([
            'data' => $featured,
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $project = Project::with('tags')
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json([
            'data' => $project,
        ]);
    }
}
