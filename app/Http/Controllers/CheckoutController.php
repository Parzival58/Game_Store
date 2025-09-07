<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Purchase;
use Illuminate\Support\Facades\Auth;
use App\Notifications\PurchaseCompleted;



class CheckoutController extends Controller
{   
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $games = Game::whereIn('id', $cart)->get();
        $total = $games->sum('price');

        return view('checkout.index', compact('games', 'total'));
    }
    public function success()
{
    $user = auth()->user();
    $gameTitle = session('last_purchased_game_title'); // or get it from your order

    $user->notify(new PurchaseCompleted($gameTitle));

    return view('payment.success');}
    public function process(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $games = Game::whereIn('id', $cart)->get();

        foreach ($games as $game) {
            // Avoid duplicate purchases
            $alreadyPurchased = Purchase::where('user_id', Auth::id())
                ->where('game_id', $game->id)
                ->exists();

            if (!$alreadyPurchased) {
                // Create purchase record
                Purchase::create([
                    'user_id' => Auth::id(),
                    'game_id' => $game->id,
                    'amount'  => $game->price,
                    'status'  => 'paid',
                ]);

                // Remove from wishlist if present
                if (Auth::user() && method_exists(Auth::user(), 'wishlistGames')) {
                    Auth::user()->wishlistGames()->detach($game->id);
                }

                // Send notification
                Auth::user()->notify(new PurchaseCompleted($game));
            }
        }

        // Clear cart
        $request->session()->forget('cart');

        return redirect()
            ->route('user.games.index')
            ->with('success', 'Purchase completed successfully!');
    }
}
