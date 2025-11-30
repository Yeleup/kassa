<?php

namespace App\Http\Controllers;

use App\Models\PointOfSale;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfilePointOfSaleController extends Controller
{
    public function select(Request $request, $tenant): RedirectResponse
    {
        $user = Filament::auth()->user();

        abort_unless($user && $tenant, 403);

        $posId = $request->integer('point_of_sale_id');

        $pos = PointOfSale::query()
            ->where('team_id', $tenant)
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
