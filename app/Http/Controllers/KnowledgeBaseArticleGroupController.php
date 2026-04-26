<?php

namespace App\Http\Controllers;

use App\Models\Central\KbCategory;
use Illuminate\Http\Request;

class KnowledgeBaseArticleGroupController extends Controller
{
    /**
     * Categories for filter dropdown — only those with published articles.
     */
    public function forFilter(Request $request)
    {
        $categories = KbCategory::whereHas('articles', function ($q) {
                $q->where('is_published', true);
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return response()->json($categories);
    }
}
