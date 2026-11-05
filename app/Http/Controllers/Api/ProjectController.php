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
        $query = Project::query();

        if ($request->boolean('highlight') || $request->boolean('is_highlight')) {
            $query->highlighted();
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
            ->limit(6)
            ->get();

        return response()->json([
            'data' => $highlights,
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $project = Project::where('slug', $slug)->firstOrFail();

        return response()->json([
            'data' => $project,
        ]);
    }
}
