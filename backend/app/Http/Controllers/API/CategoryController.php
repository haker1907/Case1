<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Получаем общие категории (user_id = null) и категории пользователя
        $categories = Category::where(function ($query) use ($user) {
            $query->whereNull('user_id')
                  ->orWhere('user_id', $user->id);
        })
        ->orderBy('type')
        ->orderBy('name')
        ->get();

        return response()->json($categories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $user = $request->user();
        $category = Category::create([
            'name' => $request->name,
            'type' => $request->type,
            'user_id' => $user->id,
        ]);

        return response()->json($category, 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $user = $request->user();
        $category = Category::findOrFail($id);

        // Можно удалять только свои категории или системные категории
        // Если это пользовательская категория, проверяем что она принадлежит пользователю
        if ($category->user_id !== null && $category->user_id !== $user->id) {
            return response()->json([
                'message' => 'Unauthorized. You can only delete your own categories.'
            ], 403);
        }

        // Проверяем, что категория не используется в транзакциях
        if ($category->transactions()->exists()) {
            return response()->json([
                'message' => 'Cannot delete category that has transactions'
            ], 422);
        }

        $category->delete();

        return response()->json(['message' => 'Category deleted successfully']);
    }
}
