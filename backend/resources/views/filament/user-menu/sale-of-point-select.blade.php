@php
    use Filament\Facades\Filament;
    use App\Models\PointOfSale;

    $user = Filament::auth()->user();
    $team = Filament::getTenant();

    $pointOfSales = collect();

    if ($user && $team) {
        $pointOfSales = PointOfSale::query()
            ->where('team_id', $team->id)
            ->whereHas('users', fn ($q) => $q->whereKey($user->id))
            ->orderBy('name')
            ->get();
    }
@endphp

@if ($user && $team && $pointOfSales->isNotEmpty())
    <div class="fi-dropdown-list-item px-4 pb-3 pt-2 border-t border-gray-100 dark:border-gray-800">
        <svg class="fi-icon inline w-5 h-5 mr-2 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m4 0h1M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>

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
