@extends('layouts.organizer')

@section('content')
    @php
        // Sombre par défaut ; cookie « theme » = « light » pour l'ancien rendu blanc.
        $dark = request()->cookie('theme') !== 'light';
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl {{ $dark ? 'text-white' : 'text-ink-950' }}">Tableau de bord</h1>
            <p class="mt-1 text-sm {{ $dark ? 'text-white/60' : 'text-ink-600' }}">
                Activité de vos points de vente — {{ $summary['points_of_sale'] }} point(s) de vente
            </p>
        </div>

        <a href="{{ route('organizer.pos.index') }}"
           class="{{ $dark ? 'btn-primary-dark' : 'btn-primary' }}">
            @icon('store', 'w-4 h-4')
            <span class="sm:hidden">La liste des points de vente</span>
            <span class="hidden sm:inline">Point de vente</span>
        </a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @include('partials.stat', [
            'label' => 'Points de vente',
            'value' => number_format($summary['points_of_sale'], 0, ',', ' '),
            'icon' => 'store',
            'tone' => 'brand',
            'dark' => $dark,
        ])
        @include('partials.stat', [
            'label' => 'Tickets vendus',
            'value' => number_format($summary['tickets'], 0, ',', ' '),
            'icon' => 'ticket',
            'tone' => 'violet',
            'dark' => $dark,
        ])
        @include('partials.stat', [
            'label' => 'Recette',
            'value' => money($summary['revenue']),
            'icon' => 'currency',
            'tone' => 'emerald',
            'dark' => $dark,
        ])
        @include('partials.stat', [
            'label' => 'Opérations',
            'value' => number_format($summary['operations'], 0, ',', ' '),
            'icon' => 'receipt',
            'tone' => 'orange',
            'dark' => $dark,
        ])
    </div>

    <div class="mt-6">
        <h2 class="mb-3 text-lg font-bold {{ $dark ? 'text-white' : 'text-ink-950' }}">Classement des points de vente</h2>

        @if ($pointsOfSale->isEmpty())
            @include('partials.empty', [
                'icon' => 'store',
                'title' => 'Aucun point de vente',
                'message' => 'Vos points de vente apparaîtront ici dès leur création.',
                'dark' => $dark,
            ])
        @else
            <div class="grid gap-4 lg:grid-cols-2">
                @foreach ($pointsOfSale as $pos)
                    {{-- min-w-0 : carte de grille, comme sur la liste des
                         points de vente — sans cela elle ne peut pas se
                         rétrécir et la page défilait à droite sur mobile. --}}
                    <a href="{{ route('organizer.pos.show', $pos) }}"
                       class="card group min-w-0 p-5 transition hover:border-brand-300 hover:shadow-md">
                        <div class="flex items-start gap-3">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-100 text-sm font-bold text-brand-700">
                                {{ $pos->initials }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-bold text-ink-950">{{ $pos->full_name }}</p>
                                <p class="truncate text-xs text-ink-500">
                                    {{ $pos->point_of_sale ?: 'Point de vente' }}
                                    @if ($pos->phone)
                                        · {{ $pos->phone }}
                                    @endif
                                </p>
                            </div>
                            @icon('arrow-up-right', 'w-4 h-4 text-ink-400 transition group-hover:text-brand-600')
                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
                            <div>
                                <p class="font-extrabold text-ink-950">{{ number_format((int) $pos->tickets_sold_sum, 0, ',', ' ') }}</p>
                                <p class="text-ink-500">tickets</p>
                            </div>
                            <div>
                                <p class="font-extrabold text-ink-950">{{ money((int) $pos->revenue_sum, false) }}</p>
                                <p class="text-ink-500">recette (F)</p>
                            </div>
                            <div>
                                <p class="font-extrabold text-ink-950">{{ number_format((int) $pos->operations_count, 0, ',', ' ') }}</p>
                                <p class="text-ink-500">opérations</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
