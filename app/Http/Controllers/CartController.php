<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Purchase;
use Illuminate\Support\Facades\Auth;
use App\Notifications\PurchaseCompleted;

class CartController extends Controller
{
    // Show cart items
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $games = Game::whereIn('id', $cart)->get();
        $total = $games->sum('price');

        return view('payment.cart', compact('games', 'total'));
    }

    // Add game to cart (toggle)
    public function add(Request $request, Game $game)
    {
        $isJson = $request->expectsJson() || $request->wantsJson();

        // Prevent adding already purchased games
        $alreadyPurchased = Purchase::where('user_id', Auth::id())
            ->where('game_id', $game->id)
            ->exists();

        if ($alreadyPurchased) {
            if ($isJson) {
                return response()->json(['status' => 'already_purchased']);
            }
            return redirect()->back()->with('info', $game->title . ' is already in your library.');
        }

        // Free game: create purchase immediately, remove from wishlist, notify
        if ($game->is_free) {
            Purchase::create([
                'user_id' => Auth::id(),
                'game_id' => $game->id,
                'amount'  => 0,
                'status'  => 'paid',
            ]);

            // Detach from wishlist if present
            if (Auth::user() && method_exists(Auth::user(), 'wishlistGames')) {
                Auth::user()->wishlistGames()->detach($game->id);
            }

            // Send purchase notification
            Auth::user()->notify(new PurchaseCompleted(collect([$game])));

            if ($isJson) {
                return response()->json([
                    'status' => 'added',
                    'free' => true,
                    'game_id' => $game->id,
                ]);
            }

            return redirect()
                ->route('user.games.index')
                ->with('success', $game->title . ' added and ready to play!');
        }

        // Paid games: toggle in session cart
        $cart = $request->session()->get('cart', []);

        if (in_array($game->id, $cart)) {
            // remove from cart
            $cart = array_filter($cart, fn($id) => $id != $game->id);
            $cart = array_values($cart);
            $request->session()->put('cart', $cart);
            $status = 'removed';
        } else {
            // add to cart
            $cart[] = $game->id;
            $request->session()->put('cart', $cart);
            $status = 'added';
        }

        if ($isJson) {
            return response()->json([
                'status' => $status,
                'free'   => false,
                'game_id'=> $game->id,
            ]);
        }

        return redirect()->back()->with('success', $game->title . ($status === 'added' ? ' added to cart!' : ' removed from cart.'));
    }

    // Remove game from cart (explicit)
    public function remove(Request $request, Game $game)
    {
        $isJson = $request->expectsJson() || $request->wantsJson();

        $cart = $request->session()->get('cart', []);
        $cart = array_filter($cart, fn($id) => $id != $game->id);
        $cart = array_values($cart); // reindex array
        $request->session()->put('cart', $cart);

        if ($isJson) {
            return response()->json([
                'status' => 'removed',
                'game_id'=> $game->id,
            ]);
        }

        return redirect()->back()->with('success', $game->title . ' removed from cart.');
    }

    // Checkout
    public function checkout(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            $isJson = $request->expectsJson() || $request->wantsJson();
            if ($isJson) {
                return response()->json(['status' => 'empty_cart']);
            }
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        $games = Game::whereIn('id', $cart)->get();
        $purchasedGames = collect(); // collect games to notify once

        foreach ($games as $game) {
            // Avoid duplicate purchases
            $alreadyPurchased = Purchase::where('user_id', Auth::id())
                ->where('game_id', $game->id)
                ->exists();

            if (!$alreadyPurchased) {
                Purchase::create([
                    'user_id' => Auth::id(),
                    'game_id' => $game->id,
                    'amount'  => $game->price,
                    'status'  => 'paid',
                ]);

                // detach from wishlist if present
                if (Auth::user() && method_exists(Auth::user(), 'wishlistGames')) {
                    Auth::user()->wishlistGames()->detach($game->id);
                }

                $purchasedGames->push($game);
            }
        }

        // Send single notification for all purchased games
        if ($purchasedGames->isNotEmpty()) {
            Auth::user()->notify(new PurchaseCompleted($purchasedGames));
        }

        // Clear cart after purchase
        $request->session()->forget('cart');

        $isJson = $request->expectsJson() || $request->wantsJson();
        if ($isJson) {
            return response()->json(['status' => 'checkout_complete']);
        }

        return redirect()
            ->route('user.games.index')
            ->with('success', 'Purchase completed successfully!');
    }
}
