@php
    /*
     * La 404 s'affiche sur n'importe quelle URL : routes « claires » (fond
     * ink-50, header clair) comme routes « sombres » (fond ink-950, header
     * transparent). Sans forçage, le titre text-ink-950 devient noir sur
     * noir et les accents sortent en bleu (brand). On impose partout le
     * thème sombre du site + les classes statiques ci-dessous : le rendu
     * est identique et lisible quelle que soit l'URL ratée.
     * ($forceDark est lu par layouts/app + partials/nav : @extends est
     * compilé en pied de vue, le layout rend donc après cet @php.)
     */
    $forceDark = true;
@endphp

@extends('layouts.app', ['title' => '404 — Page introuvable', 'description' => 'La page que vous cherchez n\'existe pas ou a été supprimé.'])

@section('content')
    <div class="mx-auto flex min-h-[60vh] w-full max-w-xl flex-col items-center justify-center px-4 py-16 text-center">
        <p class="text-7xl font-black leading-none tracking-tighter text-orange-400">404</p>

        <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
            Page introuvable
        </h1>

        <p class="mt-3 max-w-md text-sm leading-relaxed text-white/60">
            La page ou l'événement que vous cherchez n'existe pas ou a été supprimé.
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            {{-- Orange statique (btn-primary-dark) : indépendant de la classe
                 « dark » de <html>, le fond sombre est déjà garanti ici. --}}
            <a href="{{ route('home') }}" class="btn-primary-dark">
                @icon('home', 'w-4 h-4') Retour à l'accueil
            </a>
            <button type="button" class="btn-invert"
                    onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.assign('{{ route('home') }}'); }">
                @icon('arrow-left', 'w-4 h-4') Page précédente
            </button>
        </div>
    </div>
@endsection
