
@extends('layouts.app')

@section('title', 'Question 1: Polling Unit Result')

@section('content')

<div class="mb-7">
    <h2 class="text-3xl font-bold tracking-tight text-slate-900">
        Question 1: Individual Polling Unit Result
    </h2>

    <p class="mt-2 text-sm text-slate-500">
        State: Delta (State ID: 25)
    </p>
</div>

<div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

    <h3 class="mb-5 text-lg font-bold text-slate-900">
        Question 1: Polling Unit Result
    </h3>

    <form method="GET" action="{{ route('polling.results') }}"
          class="flex flex-col gap-4 sm:flex-row sm:items-end">

        <div class="flex-1">
            <label for="polling_unit"
                   class="mb-2 block text-sm font-semibold text-slate-700">
                Select Polling Unit
            </label>

            <select name="polling_unit" id="polling_unit"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
                    required>

                <option value="">Choose a polling unit</option>

                @foreach($pollingUnits as $unit)
                    <option value="{{ $unit->uniqueid }}"
                        @selected(request('polling_unit') == $unit->uniqueid)>

                        {{ $unit->polling_unit_name ?: 'Polling Unit #' . $unit->uniqueid }}
                        - {{ $unit->polling_unit_number }}

                    </option>
                @endforeach

            </select>
        </div>

        <button type="submit"
                class="rounded-xl bg-emerald-700 px-7 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800">
            View Result
        </button>

    </form>

</div>

@if(isset($selectedPollingUnit))

    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <h4 class="mb-4 text-lg font-bold text-slate-900">
            Polling Unit Details
        </h4>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                    Polling Unit Name
                </p>
                <p class="mt-2 font-semibold text-slate-900">
                    {{ $selectedPollingUnit->polling_unit_name ?: 'Not provided' }}
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                    Polling Unit Number
                </p>
                <p class="mt-2 font-semibold text-slate-900">
                    {{ $selectedPollingUnit->polling_unit_number ?: 'Not provided' }}
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                    Ward
                </p>
                <p class="mt-2 font-semibold text-slate-900">
                    {{ $selectedPollingUnit->ward_name ?: 'Not available' }}
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                    LGA
                </p>
                <p class="mt-2 font-semibold text-slate-900">
                    {{ $selectedPollingUnit->lga_name ?: 'Not available' }}
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                    State
                </p>
                <p class="mt-2 font-semibold text-slate-900">
                    {{ $selectedPollingUnit->state_name ?: 'Not available' }}
                </p>
            </div>

        </div>

        @php
            $scores = [];

            foreach ($results as $row) {
                $party = $row->party_abbreviation;

                $scores[$party] = ($scores[$party] ?? 0) + (int) $row->party_score;
            }

            $total = 0;
        @endphp

        <div class="mt-7 mb-4">
            <h4 class="text-lg font-bold text-slate-900">
                Announced Party Results
            </h4>

            <p class="mt-1 text-sm text-slate-500">
                Scores recorded for this polling unit.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[400px] text-left text-sm">

                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-5 py-4 font-semibold">Party</th>
                        <th class="px-5 py-4 text-right font-semibold">Score</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @foreach($parties as $party)
                        @php
                            $score = $scores[$party] ?? 0;
                            $total += $score;
                        @endphp

                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ $party === 'LABO' ? 'LABOUR' : $party }}
                            </td>

                            <td class="px-5 py-4 text-right tabular-nums text-slate-900">
                                {{ number_format($score) }}
                            </td>
                        </tr>
                    @endforeach

                    <tr class="border-t-2 border-slate-300 bg-slate-50">
                        <td class="px-5 py-4 text-base font-bold text-slate-900">
                            TOTAL
                        </td>

                        <td class="px-5 py-4 text-right text-base font-bold tabular-nums text-slate-900">
                            {{ number_format($total) }}
                        </td>
                    </tr>

                </tbody>

            </table>
        </div>

    </div>

@endif

@endsection
