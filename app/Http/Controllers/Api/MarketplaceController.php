<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EcoProduct;
use App\Models\EcoOrder;
use App\Models\ProductReview;
use App\Models\ProductFavorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $query = EcoProduct::with(['user', 'reviews']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('sort')) {
            if ($request->sort === 'price_low') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort === 'price_high') {
                $query->orderBy('price', 'desc');
            } elseif ($request->sort === 'newest') {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->get()->map(function($product) {
            $avgRating = $product->reviews->avg('rating');
            $product->average_rating = $avgRating ? round($avgRating, 1) : 5.0;
            return $product;
        });

        return response()->json($products);
    }

    public function show($id)
    {
        $product = EcoProduct::with(['user', 'reviews.user'])->findOrFail($id);
        $avgRating = $product->reviews->avg('rating');
        $product->average_rating = $avgRating ? round($avgRating, 1) : 5.0;
        return response()->json($product);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'price_points' => 'required|integer|min:0',
            'category' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'stock' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = EcoProduct::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'price_points' => $request->price_points,
            'category' => $request->category,
            'image' => $imagePath,
            'stock' => $request->stock,
        ]);

        return response()->json([
            'message' => 'Produk berhasil dijual!',
            'product' => $product
        ], 201);
    }

    public function buy(Request $request, $id)
    {
        $product = EcoProduct::findOrFail($id);
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1|max:' . $product->stock,
            'payment_method' => 'required|in:cash,points'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $quantity = $request->quantity;
        $totalPrice = $product->price * $quantity;
        $totalPoints = $product->price_points * $quantity;

        if ($request->payment_method === 'points') {
            if ($user->eco_points < $totalPoints) {
                return response()->json(['message' => 'Eco-Points Anda tidak cukup untuk pembelian ini.'], 400);
            }
            // Deduct points
            $user->eco_points -= $totalPoints;
            $user->save();
        }

        // Deduct Stock
        $product->stock -= $quantity;
        $product->save();

        $order = EcoOrder::create([
            'buyer_id' => $user->id,
            'seller_id' => $product->user_id,
            'eco_product_id' => $product->id,
            'quantity' => $quantity,
            'total_price' => $totalPrice,
            'payment_method' => $request->payment_method,
            'status' => 'completed'
        ]);

        // Reward some small points for circular economy purchase if paid with cash
        if ($request->payment_method === 'cash') {
            $user->eco_points += 20; // 20 bonus points for buying recycled products
            $user->save();
        }

        return response()->json([
            'message' => 'Transaksi berhasil diselesaikan!',
            'order' => $order,
            'eco_points' => $user->eco_points
        ]);
    }

    public function review(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $review = ProductReview::create([
            'user_id' => auth()->id(),
            'eco_product_id' => $id,
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return response()->json([
            'message' => 'Ulasan berhasil ditambahkan!',
            'review' => $review
        ]);
    }

    public function toggleFavorite(Request $request, $id)
    {
        $userId = auth()->id();
        $fav = ProductFavorite::where('user_id', $userId)->where('eco_product_id', $id)->first();

        if ($fav) {
            $fav->delete();
            return response()->json(['message' => 'Dihapus dari produk favorit', 'favorited' => false]);
        } else {
            ProductFavorite::create([
                'user_id' => $userId,
                'eco_product_id' => $id
            ]);
            return response()->json(['message' => 'Ditambahkan ke produk favorit', 'favorited' => true]);
        }
    }

    public function favorites()
    {
        $userId = auth()->id();
        $favorites = ProductFavorite::where('user_id', $userId)
            ->with(['product.reviews'])
            ->get()
            ->pluck('product')
            ->map(function($product) {
                $avgRating = $product->reviews->avg('rating');
                $product->average_rating = $avgRating ? round($avgRating, 1) : 5.0;
                return $product;
            });

        return response()->json($favorites);
    }

    public function transactions()
    {
        $orders = EcoOrder::where('buyer_id', auth()->id())->with('product')->latest()->get();
        return response()->json($orders);
    }
}
