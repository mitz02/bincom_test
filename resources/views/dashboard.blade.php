
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="mb-8">
    <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-slate-400">
        Overview
    </p>

    <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
        Election Results Dashboard
    </h2>

    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
        View election results, calculate LGA totals and register new polling units.
    </p>
</div>

<div class="mb-10 grid gap-px overflow-hidden rounded-lg border border-slate-200 bg-slate-200 sm:grid-cols-3">

    <div class="bg-white p-5">
        <div class="flex items-center gap-2">
            <i class="bi bi-geo-alt text-base text-slate-400" aria-hidden="true"></i>
            <span class="text-xs font-medium uppercase tracking-wide text-slate-400">
                Polling Units
            </span>
        </div>

        <p class="mt-3 text-3xl font-semibold tabular-nums text-slate-900">
            {{ number_format($pollingUnitCount ?? 0) }}
        </p>

        <p class="mt-1 text-xs text-slate-400">Registered polling units</p>
    </div>

    <div class="bg-white p-5">
        <div class="flex items-center gap-2">
            <i class="bi bi-building text-base text-slate-400" aria-hidden="true"></i>
            <span class="text-xs font-medium uppercase tracking-wide text-slate-400">
                Local Government Areas
            </span>
        </div>

        <p class="mt-3 text-3xl font-semibold tabular-nums text-slate-900">
            {{ number_format($lgaCount ?? 0) }}
        </p>

        <p class="mt-1 text-xs text-slate-400">Available LGAs</p>
    </div>

    <div class="bg-white p-5">
        <div class="flex items-center gap-2">
            <i class="bi bi-people text-base text-slate-400" aria-hidden="true"></i>
            <span class="text-xs font-medium uppercase tracking-wide text-slate-400">
                Political Parties
            </span>
        </div>

        <p class="mt-3 text-3xl font-semibold tabular-nums text-slate-900">
            {{ number_format($partyCount ?? 0) }}
        </p>

        <p class="mt-1 text-xs text-slate-400">Parties in the database</p>
    </div>

</div>

<h3 class="mb-4 text-xs font-semibold uppercase tracking-widest text-slate-400">
    Election Management
</h3>

<div class="grid gap-4 md:grid-cols-3">

    <a href="{{ route('polling.results') }}"
       class="group rounded-lg border border-slate-200 bg-white p-5 transition hover:border-slate-300 hover:bg-slate-50">

        <i class="bi bi-clipboard-data text-xl text-slate-400" aria-hidden="true"></i>

        <h4 class="mt-4 text-sm font-semibold text-slate-900">
            Individual Polling Unit Results
        </h4>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Select any polling unit and view its announced results for all political parties.
        </p>

        <span class="mt-4 inline-flex items-center gap-1.5 text-sm text-slate-500 group-hover:text-slate-900">
            View results
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </span>
    </a>

    <a href="{{ route('lga.results') }}"
       class="group rounded-lg border border-slate-200 bg-white p-5 transition hover:border-slate-300 hover:bg-slate-50">

        <i class="bi bi-bar-chart-line text-xl text-slate-400" aria-hidden="true"></i>

        <h4 class="mt-4 text-sm font-semibold text-slate-900">
            LGA Results
        </h4>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Calculate the combined party scores from all polling units within a selected LGA.
        </p>

        <span class="mt-4 inline-flex items-center gap-1.5 text-sm text-slate-500 group-hover:text-slate-900">
            View LGA totals
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </span>
    </a>

    <a href="{{ route('polling.create') }}"
       class="group rounded-lg border border-slate-200 bg-white p-5 transition hover:border-slate-300 hover:bg-slate-50">

        <i class="bi bi-pencil-square text-xl text-slate-400" aria-hidden="true"></i>

        <h4 class="mt-4 text-sm font-semibold text-slate-900">
            Register Polling Unit
        </h4>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Add a new polling unit and record the announced scores for all political parties.
        </p>

        <span class="mt-4 inline-flex items-center gap-1.5 text-sm text-slate-500 group-hover:text-slate-900">
            Add a polling unit
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </span>
    </a>

</div>

@endsection
