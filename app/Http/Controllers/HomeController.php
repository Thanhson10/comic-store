<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comic;
use App\Models\Category;
use App\Models\Author;
use App\Models\Publisher;

class HomeController extends Controller
{
   public function index()
    {
        return $this->search(request());
    }

        public function search(Request $request)
    {
        $query = Comic::select('comics.*')
            ->with(['author', 'publisher', 'categories'])
            ->where('comics.is_active', true);

        $query->leftJoin('comic_discount', 'comics.id', '=', 'comic_discount.comic_id');

        $query->leftJoin('discounts', function($join) {
            $join->on('comic_discount.discount_id', '=', 'discounts.id')
                ->where('discounts.is_active', 1)
                ->where('discounts.start_date', '<=', now())
                ->where('discounts.end_date', '>=', now());
        });

        $calculatedPriceSQL = "
            MIN(
                COALESCE(
                    CASE 
                        WHEN discounts.type = 'percentage' THEN comics.price * (1 - discounts.value / 100)
                        ELSE GREATEST(0, comics.price - discounts.value)
                    END, 
                    comics.price
                )
            )
        ";

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('comics.title', 'like', "%{$search}%")
                ->orWhere('comics.description', 'like', "%{$search}%")
                ->orWhereHas('author', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('publisher', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            });
        }

        if ($request->has('categories') && !empty($request->categories)) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->whereIn('categories.id', $request->categories); 
            });
        }

        if ($request->has('author_id') && $request->author_id != '') {
            $query->where('comics.author_id', $request->author_id); 
        }

        if ($request->has('publisher_id') && $request->publisher_id != '') {
            $query->where('comics.publisher_id', $request->publisher_id); 
        }

        if ($request->has('price_range') && $request->price_range != '') {
            switch ($request->price_range) {
                case 'under_50k':
                    $query->havingRaw("$calculatedPriceSQL < 50000");
                    break;
                case '50k_100k':
                    $query->havingRaw("$calculatedPriceSQL BETWEEN 50000 AND 100000");
                    break;
                case 'over_100k':
                    $query->havingRaw("$calculatedPriceSQL > 100000");
                    break;
            }
        }

        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderByRaw("$calculatedPriceSQL ASC");
                break;
            case 'price_desc':
                $query->orderByRaw("$calculatedPriceSQL DESC");
                break;
            default: // newest
                $query->orderBy('comics.created_at', 'desc');
        }

        $query->groupBy('comics.id');

        $comics = $query->paginate(9)->withQueryString();

        $categories = Category::all();
        $authors = Author::all();
        $publishers = Publisher::all();

        return view('home', compact('comics', 'categories', 'authors', 'publishers'));
    }
}