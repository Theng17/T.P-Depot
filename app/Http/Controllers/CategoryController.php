<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $category = Category::create($data);

        return response()->json([
            'success' => true,
            'message' => 'ប្រភេទថ្មីត្រូវបានបន្ថែម។',
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
            ],
        ]);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $category->update($data);

        return response()->json([
            'success' => true,
            'message' => 'ប្រភេទត្រូវបានកែប្រែ។',
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
            ],
        ]);
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'មិនអាចលុបបានទេ ព្រោះប្រភេទនេះមានផលិតផលប្រើប្រាស់នៅឡើយ។',
            ], 422);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'ប្រភេទត្រូវបានលុប។',
        ]);
    }
}
