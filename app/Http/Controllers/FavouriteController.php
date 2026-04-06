<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class FavouriteController extends Controller
{
    public function toggle(Product $product)
    {
        $user = auth()->user();
        if ($user->favourites()->where('product_id', $product->id)->exists()) {
            $user->favourites()->detach($product->id);
            $favourited = false;
        } else {
            $user->favourites()->attach($product->id);
            $favourited = true;
        }
        return response()->json(['favourited' => $favourited]);
    }
}