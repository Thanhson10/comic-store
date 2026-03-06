<?php

namespace App\Http\Controllers;
use App\Models\Comic;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\CartService;
use Illuminate\Validation\ValidationException;

class ComicController extends Controller
{
    public function show(Comic $comic)
    {
        // Load các relations cần thiết
        $comic->load([
            'author', 
            'publisher', 
            'categories',
            'discounts' => function($query) {
                $query->where('start_date', '<=', now())
                    ->where('end_date', '>=', now())
                    ->where('is_active', true);
            }
        ]);
        
        // Truyện liên quan (cùng tác giả hoặc thể loại)
        $relatedComics = Comic::where('id', '!=', $comic->id)
            ->where(function($query) use ($comic) {
                $query->where('author_id', $comic->author_id);
            })
            ->where('is_active', true)
            ->with('author')
            ->limit(4)
            ->get();
        
        $reviews = $comic->reviews()->with('user')->latest()->paginate(5);
        
        return view('comics.show', compact('comic', 'relatedComics', 'reviews'));
    }
    public function addToCart(Request $request, CartService $cartService)
    {
        $request->validate([
            'comic_id' => 'required|exists:comics,id',
            'quantity' => 'required|integer|min:1'
        ]);

        try {
            $cartService->addToCart(
                $request->comic_id,
                $request->quantity
            );

            return response()->json([
                'success' => true,
                'message' => 'Đã thêm vào giỏ hàng'
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->first()[0]
            ], 400);
        }
    }
}