<?php

namespace App\Http\Controllers;

use App\Models\Central\KbArticle;
use App\Models\KnowledgeBaseArticleFeedback;
use Illuminate\Http\Request;

class KnowledgeBaseArticleController extends Controller
{
    /**
     * List published articles from the central knowledge base.
     */
    public function index(Request $request)
    {
        $query = KbArticle::where('is_published', true)->with('category:id,name,slug');

        $q = trim((string) $request->get('q', ''));
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%");
            });
        }

        $categoryId = $request->get('group_id');
        if ($categoryId !== null && $categoryId !== '') {
            $query->where('kb_category_id', $categoryId);
        }

        $items = $query->orderBy('sort_order')->orderBy('title')->paginate(
            min((int) $request->get('per_page', 15), 50)
        );

        // Map category to "group" key for Vue compatibility
        $items->getCollection()->transform(function ($item) {
            $item->group = $item->category;
            unset($item->category);
            return $item;
        });

        return response()->json($items);
    }

    /**
     * Show a single published article from the central knowledge base.
     */
    public function show(Request $request, $id)
    {
        $article = KbArticle::where('is_published', true)->with('category:id,name,slug')->findOrFail($id);

        // Add feedback counts from the tenant's local feedback table
        $article->feedback_helpful_count = KnowledgeBaseArticleFeedback::where('knowledge_base_article_id', $article->id)
            ->where('helpful', true)->count();
        $article->feedback_not_helpful_count = KnowledgeBaseArticleFeedback::where('knowledge_base_article_id', $article->id)
            ->where('helpful', false)->count();

        $article->group = $article->category;
        unset($article->category);

        return response()->json($article);
    }

    /**
     * Submit feedback on an article (stored in tenant's local DB).
     */
    public function submitFeedback(Request $request, $id)
    {
        // Verify article exists and is published in central DB
        KbArticle::where('is_published', true)->findOrFail($id);

        $data = $request->validate([
            'helpful' => ['required', 'boolean'],
        ]);

        $user = $request->user('api');
        $existing = KnowledgeBaseArticleFeedback::where('knowledge_base_article_id', $id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            $existing->update(['helpful' => (bool) $data['helpful']]);
            return response()->json(['ok' => true, 'updated' => true]);
        }

        KnowledgeBaseArticleFeedback::create([
            'knowledge_base_article_id' => $id,
            'user_id' => $user->id,
            'helpful' => (bool) $data['helpful'],
        ]);

        return response()->json(['ok' => true]);
    }
}
