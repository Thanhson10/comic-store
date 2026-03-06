<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::withCount('comics')->latest()->paginate(20);
        return view('admin.authors.index', compact('authors'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:authors',
                'slug' => 'required|string|unique:authors',
                'bio' => 'nullable|string',
            ], [
                'name.unique' => 'Tên tác giả đã tồn tại',
                'slug.unique' => 'Slug đã tồn tại',
            ]);
            
            // Tạo author mới
            $author = Author::create($validated);

            // Redirect với thông báo thành công
            return redirect()->route('admin.authors.index')
                ->with('success', 'Thêm tác giả "' . $author->name . '" thành công!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Bắt lỗi validation và redirect với thông báo lỗi
            return redirect()->route('admin.authors.index')
                ->with('error', $e->validator->errors()->first())
                ->withInput();
                
        } catch (\Exception $e) {
            return redirect()->route('admin.authors.index')
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        // Tìm author
        $author = Author::findOrFail($id);
        try {
            // Validate dữ liệu (cho phép trùng với chính nó)
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:authors,name,' . $author->id,
                'slug' => 'required|string|unique:authors,slug,' . $author->id,
                'bio' => 'nullable|string',
            ], [
                'name.unique' => 'Tên tác giả đã tồn tại',
                'slug.unique' => 'Slug đã tồn tại',
            ]);

            // Cập nhật author
            $author->update($validated);

            // Redirect với thông báo
            return redirect()->route('admin.authors.index')
                ->with('success', 'Cập nhật tác giả "' . $author->name . '" thành công!');
        }  catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->route('admin.authors.index')
            ->with('error', $e->validator->errors()->first())
            ->withInput();
            
        } catch (\Exception $e) {
            return redirect()->route('admin.authors.index')
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage())
                ->withInput();
        }
    }
    public function destroy($id)
    {
        // Tìm author
        $author = Author::findOrFail($id);
        $authorName = $author->name;
        
        // Kiểm tra nếu có truyện liên quan
        if ($author->comics()->exists()) {
            return redirect()->route('admin.authors.index')
                ->with('error', 'Không thể xóa tác giả "' . $authorName . '" vì có ' . $author->comics_count . ' truyện liên quan.');
        }

        // Xóa author
        $author->delete();

        // Redirect với thông báo
        return redirect()->route('admin.authors.index')
            ->with('success', 'Đã xóa tác giả "' . $authorName . '" thành công!');
    }
}