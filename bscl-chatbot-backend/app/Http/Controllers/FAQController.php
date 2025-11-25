<?php

namespace App\Http\Controllers;

use App\Models\FAQ;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FAQController extends Controller
{
    public function index(): JsonResponse
    {
        $faqs = FAQ::active()->get();
        
        return response()->json([
            'success' => true,
            'faqs' => $faqs
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'question' => 'required|string|max:1000',
            'answer' => 'required|string',
            'category' => 'required|string|max:100',
            'keywords' => 'nullable|array',
            'keywords.*' => 'string|max:100'
        ]);

        $faq = FAQ::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'FAQ created successfully',
            'faq' => $faq
        ], 201);
    }

    public function show(FAQ $faq): JsonResponse
    {
        return response()->json([
            'success' => true,
            'faq' => $faq
        ]);
    }

    public function update(Request $request, FAQ $faq): JsonResponse
    {
        $request->validate([
            'question' => 'sometimes|required|string|max:1000',
            'answer' => 'sometimes|required|string',
            'category' => 'sometimes|required|string|max:100',
            'keywords' => 'nullable|array',
            'keywords.*' => 'string|max:100',
            'is_active' => 'sometimes|boolean'
        ]);

        $faq->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'FAQ updated successfully',
            'faq' => $faq
        ]);
    }

    public function destroy(FAQ $faq): JsonResponse
    {
        $faq->delete();

        return response()->json([
            'success' => true,
            'message' => 'FAQ deleted successfully'
        ]);
    }

    public function getByCategory(string $category): JsonResponse
    {
        $faqs = FAQ::active()->byCategory($category)->get();

        return response()->json([
            'success' => true,
            'category' => $category,
            'faqs' => $faqs
        ]);
    }

    public function getCategories(): JsonResponse
    {
        $categories = FAQ::active()
            ->select('category')
            ->distinct()
            ->pluck('category');

        return response()->json([
            'success' => true,
            'categories' => $categories
        ]);
    }
}
