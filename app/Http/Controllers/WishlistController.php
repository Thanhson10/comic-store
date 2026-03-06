<?php
namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\CartService;
use Illuminate\Validation\ValidationException;

class WishlistController extends Controller
{   
    public function index()
    {
        $wishlists = Wishlist::where('user_id', auth()->id())
                            ->with([
                                'comic.author', 
                                'comic.publisher', 
                                'comic.categories',
                                'comic.discounts'
                            ])
                            ->latest()
                            ->paginate(12);
        
        return view('wishlist.index', compact('wishlists'));
    }
    
    public function destroy($id)
    {
        try {
            $wishlist = Wishlist::where('user_id', auth()->id())
                                ->where('id', $id)
                                ->firstOrFail();
            
            $wishlist->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa khỏi danh sách yêu thích'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy mục yêu thích'
            ], 404);
        }
    }
    
    /**
     * Toggle wishlist (add/remove)
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'comic_id' => 'required|exists:comics,id'
        ]);

        $user = Auth::user();
        $comicId = $request->input('comic_id');

        $wishlistItem = Wishlist::where('user_id', $user->id)
                                ->where('comic_id', $comicId)
                                ->first();

        if ($wishlistItem) {
            $wishlistItem->delete();
            $inWishlist = false;
            $message = 'Đã xóa khỏi yêu thích';
        } else {
            Wishlist::create([
                'user_id' => $user->id,
                'comic_id' => $comicId
            ]);
            $inWishlist = true;
            $message = 'Đã thêm vào yêu thích';
        }

        return response()->json([
            'success' => true,
            'in_wishlist' => $inWishlist,
            'message' => $message,
            'wishlist_count' => Wishlist::where('user_id', $user->id)->count()
        ]);
    }

    public function moveToCart(Request $request, CartService $cartService)
    {
        $wishlist = Wishlist::where('id', $request->wishlist_id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        try {
            $cartService->addToCart($wishlist->comic_id, 1);

            $wishlist->delete();

            return response()->json([
                'success' => true,
                'message' => 'Đã chuyển sang giỏ hàng'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->first()[0]
            ], 400);
        }
    }
}