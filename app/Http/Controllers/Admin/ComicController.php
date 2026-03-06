<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ComicController extends Controller
{
    /**
     * Hiển thị danh sách truyện
     */
    public function index(Request $request)
    {
        $query = Comic::with(['author', 'publisher', 'categories', 'discounts'])
            ->withCount('categories');
        
        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhereHas('author', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            });
        }
        
        // Filter by category 
        if ($request->has('category_id') && !empty($request->category_id)) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('categories.id', $request->category_id); 
            });
        }
        
        // Filter by status 
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        
        // Filter by author 
        if ($request->has('author_id') && !empty($request->author_id)) {
            $query->where('author_id', $request->author_id);
        }
        
        // Filter by publisher 
        if ($request->has('publisher_id') && !empty($request->publisher_id)) {
            $query->where('publisher_id', $request->publisher_id);
        }
        
        $comics = $query->latest()->paginate(20);
        $categories = Category::all();
        $authors = Author::all();
        $publishers = Publisher::all();
        $discounts = Discount::where('is_active', true)->get();
        return view('admin.comics.index', compact('comics', 'categories', 'authors', 'publishers','discounts'));
    }

    /**
     * Hiển thị form thêm truyện mới
     */
    public function create()
    {
        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();
        
        return view('admin.comics.create', compact('authors', 'publishers', 'categories'));
    }

    /**
     * Lưu truyện mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:comics',
            'slug' => 'required|string|unique:comics',
            'author_id' => 'required|exists:authors,id',
            'publisher_id' => 'required|exists:publishers,id',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'status' => 'required|in:in_stock,out_of_stock,pre_order',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'pages' => 'nullable|integer|min:1',
            'isbn' => 'nullable|string|max:20',
            'publish_date' => 'nullable|date',
            'is_active' => 'boolean',
        ], [
            'price.min' => 'Vui lòng chọn giá bán',
        ]);

        // Nếu có ảnh bìa
        if ($request->hasFile('cover_image')) {

            // 1. Lưu vào storage/app/public/comics
            $file = $request->file('cover_image');
            $path = $file->store('comics', 'public');
            $fileName = $file->hashName();

            // 2. Copy sang public/uploads/comics
            $publicPath = public_path('uploads/comics');

            // --- Trên hosting dùng ---
            // $publicPath = $_SERVER['DOCUMENT_ROOT'] . '/uploads/comics';

            if (!file_exists($publicPath)) {
                mkdir($publicPath, 0777, true);
            }

            copy(
                storage_path('app/public/comics/' . $fileName),
                $publicPath . '/' . $fileName
            );

            // 3. Lưu đường dẫn hiển thị vào DB
            $validated['cover_image'] = 'uploads/comics/' . $fileName;
        }

        // Tạo comic
        $comic = Comic::create($validated);

        // Sync categories
        $comic->categories()->sync($request->categories);

        return redirect()->route('admin.comics.index')
            ->with('success', 'Thêm truyện "' . $comic->title . '" thành công!');
    }


    /**
     * Hiển thị form chỉnh sửa truyện
     */
    public function edit(Comic $comic)
    {
        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();
        
        return view('admin.comics.edit', compact('comic', 'authors', 'publishers', 'categories'));
    }

    /**
     * Cập nhật truyện
     */
    public function update(Request $request, Comic $comic)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:comics,slug,' . $comic->id,
            'author_id' => 'required|exists:authors,id',
            'publisher_id' => 'required|exists:publishers,id',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'status' => 'required|in:in_stock,out_of_stock,pre_order',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'pages' => 'nullable|integer|min:1',
            'isbn' => 'nullable|string|max:20',
            'publish_date' => 'nullable|date',
            'is_active' => 'boolean',
        ], [
            'price.min' => 'Vui lòng chọn giá bán',
        ]);

        // Tách ảnh ra khỏi validated để tránh save lỗi
        $data = $request->except(['cover_image', 'remove_cover_image']);

        // 1. Nếu user chọn xóa ảnh cũ
        if ($request->has('remove_cover_image')) {

            if ($comic->cover_image) {

                $oldPath = public_path($comic->cover_image);
                // TRÊN HOSTING
                // $oldPath = $_SERVER['DOCUMENT_ROOT'] . '/' . $comic->cover_image;
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $data['cover_image'] = null;
        }
        // 2. Nếu upload ảnh mới
        if ($request->hasFile('cover_image')) {

            // Xóa ảnh cũ nếu có
            if ($comic->cover_image) {

                $oldPath = public_path($comic->cover_image);

                // TRÊN HOSTING
                // $oldPath = $_SERVER['DOCUMENT_ROOT'] . '/' . $comic->cover_image;

                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // 1. Lưu storage
            $file = $request->file('cover_image');
            $path = $file->store('comics', 'public');
            $fileName = $file->hashName();

            // 2. Copy sang public_html hoặc public/uploads
            $publicPath = public_path('uploads/comics');

            // TRÊN HOSTING
            // $publicPath = $_SERVER['DOCUMENT_ROOT'] . '/uploads/comics';

            if (!file_exists($publicPath)) {
                mkdir($publicPath, 0777, true);
            }

            copy(storage_path('app/public/comics/' . $fileName), $publicPath . '/' . $fileName);

            // 3. Lưu đường dẫn hiển thị
            $data['cover_image'] = 'uploads/comics/' . $fileName;
        }

        // 3. Cập nhật dữ liệu
        $comic->update($data);

        // Sync categories
        $comic->categories()->sync($request->categories);

        return redirect()->route('admin.comics.index')
            ->with('success', 'Cập nhật truyện "' . $comic->title . '" thành công!');
    }


    /**
     * Xóa truyện
     */
    public function destroy(Comic $comic)
    {
        $title = $comic->title;
        
        // Delete cover image if exists
        if ($comic->cover_image) {
            Storage::disk('public')->delete($comic->cover_image);
        }
        
        // Detach categories
        $comic->categories()->detach();
        
        // Detach discounts
        $comic->discounts()->detach();
        
        // Delete comic
        $comic->delete();

        return redirect()->route('admin.comics.index')
            ->with('success', 'Đã xóa truyện "' . $title . '" thành công!');
    }

    /**
     * Gán discount cho truyện
     */
    public function assignDiscount(Request $request, Comic $comic)
    {
        $request->validate([
            'discount_id' => 'required|exists:discounts,id',
        ]);

        // Xóa bỏ tất cả các discounts hiện tại
        $comic->discounts()->detach();
        
        $comic->discounts()->attach($request->discount_id);

        return redirect()->route('admin.comics.index')
            ->with('success', 'Đã gán discount cho truyện "' . $comic->title . '" thành công!');
    }
      
    public function removeDiscount(Request $request, Comic $comic)
    {
        // Detach all discounts
        $comic->discounts()->detach();
        
        return redirect()->route('admin.comics.index')
            ->with('success', 'Đã hủy discount cho truyện "' . $comic->title . '"');
    }
}