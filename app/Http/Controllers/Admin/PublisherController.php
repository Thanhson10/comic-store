<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    public function index()
    {
        $publishers = Publisher::withCount('comics')->latest()->paginate(20);
        return view('admin.publishers.index', compact('publishers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:publishers',
            'slug' => 'required|string|unique:publishers',
        ]);

        Publisher::create($validated);

        return redirect()->route('admin.publishers.index')
            ->with('success', 'Thêm nhà xuất bản thành công');
    }

    public function update(Request $request, $id)
    {
        $publisher = Publisher::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:publishers,name,' . $publisher->id,
            'slug' => 'required|string|unique:publishers,slug,' . $publisher->id,
        ]);

        $publisher->update($validated);

        return redirect()->route('admin.publishers.index')
            ->with('success', 'Cập nhật nhà xuất bản thành công');
    }

    public function destroy($id)
    {
        $publisher = Publisher::findOrFail($id);
        
        if ($publisher->comics()->exists()) {
            return redirect()->route('admin.publishers.index')
                ->with('error', 'Không thể xóa NXB "' . $publisher->name . '" vì có ' . $publisher->comics_count . ' truyện liên quan.');
        }

        $publisher->delete();

        return redirect()->route('admin.publishers.index')
            ->with('success', 'Xóa nhà xuất bản "' . $publisher->name . '" thành công');
    }
}