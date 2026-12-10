
@extends('layouts.app')

@section('title', 'Question 2: LGA Total Result')

@section('content')

<div class="mb-7">
    <h2 class="text-3xl font-bold tracking-tight text-slate-900">
        Question 2: Summed LGA Total Result
    </h2>
</div>

<div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

    <h3 class="text-lg font-bold text-slate-900">
        Question 2: LGA Total Result
    </h3>

    <p class="mt-1 text-sm text-slate-500">
        Summed from Polling Units.
    </p>

    <form method="GET" action="{{ route('lga.results') }}"
          class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-end">

        <div class="flex-1">
            <label for="lga"
                   class="mb-2 block text-sm font-semibold text-slate-700">
                Select LGA
            </label>

            <select name="lga" id="lga"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
                    required>

                <option value="">Choose an LGA</option>

                @foreach($lgas as $lga)
                    <option value="{{ $lga->lga_id }}"
                        @selected(request('lga') == $lga->lga_id)>
                        {{ $lga->lga_name }}
                    </option>
                @endforeach

            </select>
        </div>

        <button type="submit"
                class="rounded-xl bg-emerald-700 px-7 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800">
            View Total
        </button>

    </form>

</div>

@if(isset($selectedLga))

    @php
        $summed = [];

        foreach ($results as $row) {
            $summed[$row->party_abbreviation] = (int) $row->total_score;
        }

        $announced = [];

        foreach ($announcedResults as $row) {
            $announced[$row->party_abbreviation] = (int) $row->party_score;
        }

        $sumTotal = 0;
        $announcedTotal = 0;
    @endphp

    <div class="mt-6 grid gap-6 lg:grid-cols-2">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="mb-4">
                <h4 class="text-base font-bold text-slate-900">
                    Summed Total From Polling Units
                </h4>
            </div>

            <p class="mb-4 text-sm text-slate-500">
                {{ $selectedLga->lga_name }} LGA
            </p>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[320px] text-left text-sm">

                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <th class="px-4 py-3 font-semibold">Party</th>
                            <th class="px-4 py-3 text-right font-semibold">Total Score</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach($parties as $party)
                            @php
                                $value = $summed[$party] ?? 0;
                                $sumTotal += $value;
                            @endphp

                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-semibold text-slate-800">
                                    {{ $party === 'LABO' ? 'LABOUR' : $party }}
                                </td>
                                <td class="px-4 py-3 text-right tabular-nums text-slate-900">
                                    {{ number_format($value) }}
                                </td>
                            </tr>
                        @endforeach

                        <tr class="border-t-2 border-slate-300 bg-slate-50">
                            <td class="px-4 py-3 font-bold text-slate-900">TOTAL</td>
                            <td class="px-4 py-3 text-right font-bold tabular-nums text-slate-900">
                                {{ number_format($sumTotal) }}
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>

        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="mb-4">
                <h4 class="text-base font-bold text-slate-900">
                    Announced LGA Result
                </h4>
            </div>

            <p class="mb-4 text-sm text-slate-500">
                {{ $selectedLga->lga_name }} LGA
            </p>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[320px] text-left text-sm">

                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <th class="px-4 py-3 font-semibold">Party</th>
                            <th class="px-4 py-3 text-right font-semibold">Announced Score</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach($parties as $party)
                            @php
                                $value = $announced[$party] ?? 0;
                                $announcedTotal += $value;
                            @endphp

                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-semibold text-slate-800">
                                    {{ $party === 'LABO' ? 'LABOUR' : $party }}
                                </td>
                                <td class="px-4 py-3 text-right tabular-nums text-slate-900">
                                    {{ number_format($value) }}
                                </td>
                            </tr>
                        @endforeach

                        <tr class="border-t-2 border-slate-300 bg-slate-50">
                            <td class="px-4 py-3 font-bold text-slate-900">TOTAL</td>
                            <td class="px-4 py-3 text-right font-bold tabular-nums text-slate-900">
                                {{ number_format($announcedTotal) }}
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>

        </div>

    </div>

@endif

@endsection
