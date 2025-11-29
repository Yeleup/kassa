@php
    use Filament\Facades\Filament;
    use App\Models\PointOfSale;

    $user = Filament::auth()->user();
    $team = Filament::getTenant();

    $pointOfSales = collect();

    if ($user && $team) {
        $pointOfSales = PointOfSale::query()
            ->where('team_id', $team->id)
//            ->whereHas('users', fn ($q) => $q->whereKey($user->id))
            ->orderBy('name')
            ->get();
    }
@endphp

@if ($user && $team && $pointOfSales->isNotEmpty())
    <div class="fi-dropdown-list-item px-4 pb-3 pt-2 border-t border-gray-100 dark:border-gray-800">
        <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">
            Point of sale
        </div>

        <form method="POST" action="{{ route('profile.switch-pos.select', ['tenant' => Filament::getTenant()]) }}">
            @csrf

            <x-filament::input.wrapper>
                <x-filament::input.select
                    name="point_of_sale_id"
                    x-on:change="$event.target.form.submit()"
                >
                    @foreach ($pointOfSales as $pos)
                        <option
                            value="{{ $pos->id }}"
                            @selected($user->current_point_of_sale_id === $pos->id)
                        >
                            {{ $pos->name }}
                        </option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </form>
    </div>
@endif
