
@extends('layouts.app')

@section('title', 'Question 3: Store Results')

@section('content')

<div class="mb-7">
    <h2 class="text-3xl font-bold tracking-tight text-slate-900">
        Question 3: Store Results For New Polling Unit
    </h2>
</div>

<form method="POST" action="{{ route('polling.store') }}" class="space-y-6">

    @csrf

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-bold text-slate-900">
            Question 3: Add New Polling Unit Result
        </h3>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <label for="lga_id" class="mb-2 block text-sm font-semibold text-slate-700">
                    Select LGA
                </label>

                <select name="lga_id" id="lga_id" required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    <option value="">Select LGA</option>

                    @foreach($lgas as $lga)
                        <option value="{{ $lga->lga_id }}"
                            @selected(old('lga_id') == $lga->lga_id)>
                            {{ $lga->lga_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="ward_id" class="mb-2 block text-sm font-semibold text-slate-700">
                    Select Ward
                </label>

                <select name="ward_id" id="ward_id" required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    <option value="">Select Ward</option>

                    @foreach($wards as $ward)
                        <option value="{{ $ward->ward_id }}"
                            data-lga="{{ $ward->lga_id }}"
                            @selected(old('ward_id') == $ward->ward_id)>
                            {{ $ward->ward_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="existing_polling_unit" class="mb-2 block text-sm font-semibold text-slate-700">
                    Select Polling Unit
                </label>

                <select name="existing_polling_unit" id="existing_polling_unit" required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    <option value="">Select Polling Unit</option>

                    @foreach($pollingUnits as $unit)
                        <option value="{{ $unit->uniqueid }}"
                            data-ward="{{ $unit->ward_id }}"
                            data-lga="{{ $unit->lga_id }}"
                            @selected(old('existing_polling_unit') == $unit->uniqueid)>

                            {{ $unit->polling_unit_name ?: 'Polling Unit #' . $unit->uniqueid }}
                            - {{ $unit->polling_unit_number }}

                        </option>
                    @endforeach

                    <option value="new"
                        @selected(old('existing_polling_unit') === 'new')>
                        + Register a new polling unit
                    </option>
                </select>
            </div>

            <div class="sm:col-span-2 lg:col-span-3">
                <label for="entered_by" class="mb-2 block text-sm font-semibold text-slate-700">
                    Entered By
                </label>

                <input type="text" name="entered_by" id="entered_by"
                       value="{{ old('entered_by') }}" required maxlength="50"
                       placeholder="Your Name"
                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
            </div>

        </div>

        <div id="new-pu-fields" class="mt-5 hidden border-t border-slate-200 pt-5">
            <p class="mb-4 text-sm font-semibold text-slate-700">
                New polling unit details
            </p>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                <div>
                    <label for="polling_unit_id" class="mb-2 block text-sm font-semibold text-slate-700">
                        Polling Unit ID <span class="text-red-500">*</span>
                    </label>

                    <input type="number" name="polling_unit_id" id="polling_unit_id"
                           value="{{ old('polling_unit_id') }}" min="0"
                           placeholder="e.g. 24"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                </div>

                <div>
                    <label for="polling_unit_number" class="mb-2 block text-sm font-semibold text-slate-700">
                        Polling Unit Number
                    </label>

                    <input type="text" name="polling_unit_number" id="polling_unit_number"
                           value="{{ old('polling_unit_number') }}" maxlength="50"
                           placeholder="e.g. DT1708006"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                </div>

                <div>
                    <label for="polling_unit_name" class="mb-2 block text-sm font-semibold text-slate-700">
                        Polling Unit Name <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="polling_unit_name" id="polling_unit_name"
                           value="{{ old('polling_unit_name') }}" maxlength="50"
                           placeholder="e.g. Community Hall"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                </div>

                <div class="sm:col-span-2 lg:col-span-3">
                    <label for="polling_unit_description" class="mb-2 block text-sm font-semibold text-slate-700">
                        Description
                    </label>

                    <textarea name="polling_unit_description" id="polling_unit_description" rows="2"
                              placeholder="Landmark or extra details"
                              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">{{ old('polling_unit_description') }}</textarea>
                </div>

            </div>
        </div>

    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-bold text-slate-900">
            Enter Scores For ALL Parties
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[400px] text-left text-sm">

                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-5 py-4 font-semibold">Party</th>
                        <th class="px-5 py-4 font-semibold">Score</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @foreach($parties as $party)
                        <tr>
                            <td class="px-5 py-3 font-semibold text-slate-800">
                                {{ $party === 'LABO' ? 'LABOUR' : $party }}
                            </td>

                            <td class="px-5 py-3">
                                <input type="number" name="results[{{ $party }}]"
                                       id="score_{{ $party }}"
                                       value="{{ old("results.$party", 0) }}"
                                       min="0" step="1" required
                                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-right text-sm tabular-nums outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                            </td>
                        </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

    </div>

    <button type="submit"
            class="w-full rounded-xl bg-emerald-700 px-7 py-4 text-base font-semibold text-white transition hover:bg-emerald-800">
        Save Results
    </button>

</form>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lgaSelect = document.getElementById('lga_id');
        const wardSelect = document.getElementById('ward_id');
        const unitSelect = document.getElementById('existing_polling_unit');
        const newFields = document.getElementById('new-pu-fields');

        const wardOptions = Array.from(wardSelect.querySelectorAll('option[data-lga]'));
        const unitOptions = Array.from(unitSelect.querySelectorAll('option[data-ward]'));

        function filterWards() {
            const lga = lgaSelect.value;

            wardOptions.forEach(function (option) {
                const match = option.dataset.lga === lga;
                option.hidden = !match;
                option.disabled = !match;
            });

            if (!wardOptions.some(function (o) { return o.value === wardSelect.value && !o.hidden; })) {
                wardSelect.value = '';
            }

            filterUnits();
        }

        function filterUnits() {
            const lga = lgaSelect.value;
            const ward = wardSelect.value;
            let count = 0;

            unitOptions.forEach(function (option) {
                const match = option.dataset.lga === lga && option.dataset.ward === ward;
                option.hidden = !match;
                option.disabled = !match;
                if (match) count++;
            });

            const chosen = unitSelect.value;
            const stillVisible = unitOptions.some(function (o) {
                return o.value === chosen && !o.hidden;
            });

            if (!stillVisible) {
                unitSelect.value = '';
            }

            toggleNewFields();
        }

        function toggleNewFields() {
            const isNew = unitSelect.value === 'new';
            newFields.classList.toggle('hidden', !isNew);

            ['polling_unit_id', 'polling_unit_name'].forEach(function (id) {
                document.getElementById(id).required = isNew;
            });
        }

        lgaSelect.addEventListener('change', filterWards);
        wardSelect.addEventListener('change', filterUnits);
        unitSelect.addEventListener('change', toggleNewFields);

        filterWards();
    });
</script>
@endpush
