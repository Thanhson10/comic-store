<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Hiển thị danh sách thể loại
     */
    public function index()
    {
        $categories = Category::withCount('comics')->latest()->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Lưu thể loại mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories',
            'slug' => 'required|string|unique:categories',
            'description' => 'nullable|string|max:500',
        ]);

        $category = Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Thêm thể loại "' . $category->name . '" thành công!');
    }

    /**
     * Cập nhật thể loại
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'slug' => 'required|string|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string|max:500',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Cập nhật thể loại "' . $category->name . '" thành công!');
    }

    /**
     * Xóa thể loại
     */
    public function destroy($id)
    {
        $category = Category::withCount('comics')->findOrFail($id);
        $categoryName = $category->name;
        // Kiểm tra nếu có truyện liên quan
        if ($category->comics()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Không thể xóa thể loại "' . $categoryName . '" vì có ' . $category->comics_count . ' truyện liên quan.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Đã xóa thể loại "' . $categoryName . '" thành công!');
    }
}