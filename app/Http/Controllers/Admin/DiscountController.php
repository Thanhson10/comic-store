<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiscountController extends Controller
{
    
    public function index()
    {
        $discounts = Discount::latest()->paginate(10);
        
        return view('admin.discounts.index', compact('discounts'));
    }

    public function create()
    {
        return view('admin.discounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:discounts,code',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_order_value' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        // Đảm bảo value hợp lệ cho percentage
        if ($validated['type'] === 'percentage' && $validated['value'] > 100) {
            return back()->withErrors(['value' => 'Giá trị phần trăm không được vượt quá 100%'])->withInput();
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['used_count'] = 0;

        Discount::create($validated);

        return redirect()->route('admin.discounts.index')
            ->with('success', 'Tạo discount mới thành công!');
    }
   
    public function show(Discount $discount)
    {
        $discount->load('comics');
        
        return view('admin.discounts.show', compact('discount'));
    }

    public function edit(Discount $discount)
    {
        return view('admin.discounts.edit', compact('discount'));
    }

    public function update(Request $request, Discount $discount)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:discounts,code,' . $discount->id,
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_order_value' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ],[
        'name.required' => 'Vui lòng nhập tên discount',
        'code.unique' => 'Mã discount đã tồn tại',
        'type.required' => 'Vui lòng chọn loại giảm giá',
        'type.in' => 'Loại giảm giá không hợp lệ',
        'value.required' => 'Vui lòng nhập giá trị giảm',
        'value.numeric' => 'Giá trị giảm phải là số',
        'value.min' => 'Giá trị giảm không được âm',
        'start_date.required' => 'Vui lòng chọn ngày bắt đầu',
        'end_date.required' => 'Vui lòng chọn ngày kết thúc',
        'end_date.after' => 'Ngày kết thúc phải sau ngày bắt đầu',
    ]);

        // Đảm bảo value hợp lệ cho percentage
        if ($validated['type'] === 'percentage' && $validated['value'] > 100) {
            return back()->withErrors(['value' => 'Giá trị phần trăm không được vượt quá 100%'])->withInput();
        }

        // Không cho phép cập nhật used_count từ form
        unset($validated['used_count']);
        
        $validated['is_active'] = $request->has('is_active');

        $discount->update($validated);

        return redirect()->route('admin.discounts.index')
            ->with('success', 'Cập nhật discount thành công!');
    }

    public function destroy(Discount $discount)
    {
        // Kiểm tra nếu discount đang được sử dụng
        if ($discount->comics()->exists()) {
            return redirect()->route('admin.discounts.index')
                ->with('error', 'Không thể xóa discount vì đang được áp dụng cho một số truyện!');
        }

        $discount->delete();

        return redirect()->route('admin.discounts.index')
            ->with('success', 'Xóa discount thành công!');
    }

    public function showAssign(Discount $discount, Request $request)
    {
        $query = \App\Models\Comic::whereDoesntHave('discounts', function ($query) use ($discount) {
            $query->where('discount_id', $discount->id);
        })
        ->with(['author', 'categories', 'publisher', 'discounts']);
        
        // Apply filters
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        
        if ($request->filled('category_id')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }
        
        if ($request->filled('author_id')) {
            $query->where('author_id', $request->author_id);
        }
        
        if ($request->filled('publisher_id')) {
            $query->where('publisher_id', $request->publisher_id);
        }
        
        $comics = $query->latest()->paginate(20)->withQueryString();
        
        // Get filter data
        $categories = \App\Models\Category::all();
        $authors = \App\Models\Author::all();
        $publishers = \App\Models\Publisher::all();
        
        return view('admin.discounts.assign', compact('discount', 'comics', 'categories', 'authors', 'publishers'));
    }

    public function assignToComics(Request $request, Discount $discount)
    {
        // Kiểm tra discount có còn hiệu lực không
        if (!$discount->is_active) {
            return redirect()->back()
                ->with('error', 'Không thể gán discount vì discount đã bị vô hiệu hóa!');
        }

        // Kiểm tra discount có còn trong thời gian hiệu lực không
        $now = now();
        if ($now < $discount->start_date || $now > $discount->end_date) {
            return redirect()->back()
                ->with('error', 'Không thể gán discount vì discount không trong thời gian hiệu lực!');
        }

        // Kiểm tra usage limit (nếu có)
        if ($discount->usage_limit && $discount->used_count >= $discount->usage_limit) {
            return redirect()->back()
                ->with('error', 'Không thể gán discount vì đã hết lượt sử dụng!');
        }

        $request->validate([
            'comic_ids' => 'required|array',
            'comic_ids.*' => 'exists:comics,id',
        ]);

        DB::transaction(function () use ($request, $discount) {
            foreach ($request->comic_ids as $comicId) {
                // Sync sẽ xóa tất cả và thêm discount mới
                \App\Models\Comic::find($comicId)
                    ->discounts()
                    ->sync([$discount->id]); // Mảng IDs discounts mới
            }
        });

        return redirect()->route('admin.discounts.index')
            ->with('success', 'Đã áp dụng discount cho ' . count($request->comic_ids) . ' truyện!');
    }

    public function toggleStatus(Discount $discount)
    {
        $discount->update(['is_active' => !$discount->is_active]);
        
        $status = $discount->is_active ? 'kích hoạt' : 'vô hiệu hóa';
        
        return redirect()->route('admin.discounts.index')
            ->with('success', "Đã $status discount '$discount->name'!");
    }

    public function getActiveDiscounts()
    {
        $discounts = Discount::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->where(function ($query) {
                $query->whereNull('usage_limit')
                      ->orWhereRaw('used_count < usage_limit');
            })
            ->get();
            
        return response()->json($discounts);
    }

    public function validateDiscountCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'order_value' => 'nullable|numeric|min:0',
        ]);

        $discount = Discount::where('code', $request->code)->first();

        if (!$discount) {
            return response()->json([
                'valid' => false,
                'message' => 'Mã giảm giá không tồn tại'
            ]);
        }

        // Kiểm tra điều kiện
        if (!$discount->is_active) {
            return response()->json([
                'valid' => false,
                'message' => 'Mã giảm giá không hoạt động'
            ]);
        }

        if (now() < $discount->start_date || now() > $discount->end_date) {
            return response()->json([
                'valid' => false,
                'message' => 'Mã giảm giá không trong thời gian hiệu lực'
            ]);
        }

        if ($discount->usage_limit && $discount->used_count >= $discount->usage_limit) {
            return response()->json([
                'valid' => false,
                'message' => 'Mã giảm giá đã hết lượt sử dụng'
            ]);
        }

        if ($request->order_value && $discount->min_order_value > $request->order_value) {
            return response()->json([
                'valid' => false,
                'message' => 'Đơn hàng không đạt giá trị tối thiểu'
            ]);
        }

        return response()->json([
            'valid' => true,
            'discount' => $discount,
            'message' => 'Mã giảm giá hợp lệ'
        ]);
    }

    public function applyDiscount(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'order_value' => 'required|numeric|min:0',
        ]);

        $discount = Discount::where('code', $request->code)->first();

        if (!$discount || !$discount->is_valid) {
            return back()->with('error', 'Mã giảm giá không hợp lệ!');
        }

        if ($request->order_value < $discount->min_order_value) {
            return back()->with('error', 'Đơn hàng không đạt giá trị tối thiểu để áp dụng discount!');
        }

        // Tính toán giá trị giảm
        $discountValue = 0;
        if ($discount->type === 'percentage') {
            $discountValue = $request->order_value * ($discount->value / 100);
        } else {
            $discountValue = min($discount->value, $request->order_value);
        }

        // Tăng số lượt sử dụng
        $discount->increment('used_count');

        return back()->with([
            'success' => 'Áp dụng discount thành công!',
            'discount_applied' => [
                'id' => $discount->id,
                'name' => $discount->name,
                'value' => $discountValue,
                'original_value' => $discount->value,
                'type' => $discount->type,
            ]
        ]);
    }
}