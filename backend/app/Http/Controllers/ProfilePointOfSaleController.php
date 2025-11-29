<?php

namespace App\Http\Controllers;

use App\Models\PointOfSale;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfilePointOfSaleController extends Controller
{
    public function select(Request $request): RedirectResponse
    {
        $user = Filament::auth()->user();
        $team = Filament::getTenant();

        abort_unless($user && $team, 403);

        $posId = $request->integer('point_of_sale_id');

        $pos = PointOfSale::query()
            ->where('team_id', $team->id)
            ->whereHas('users', fn ($q) => $q->whereKey($user->id))
            ->findOrFail($posId);

        $user->update([
            'current_point_of_sale_id' => $pos->id,
        ]);

        Notification::make()
            ->success()
            ->title('Point of sale changed successfully')
            ->send();

        return back();
    }
}
