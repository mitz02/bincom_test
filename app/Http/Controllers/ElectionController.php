<?php

namespace App\Http\Controllers;

use App\Http\Requests\LgaResultsRequest;
use App\Http\Requests\PollingUnitResultsRequest;
use App\Http\Requests\StorePollingUnitRequest;
use App\Services\ElectionResultsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ElectionController extends Controller
{
    public function __construct(
        protected ElectionResultsService $electionService
    ) {}

    public function index(): View
    {
        $statistics = $this->electionService->getDashboardStatistics();

        return view('dashboard', $statistics);
    }

    public function pollingUnitResults(
        PollingUnitResultsRequest $request
    ): View {

        $pollingUnits = $this->electionService->getPollingUnits();

        $selectedPollingUnit = null;

        $results = collect();

        if ($request->filled('polling_unit')) {

            $uniqueId = (int) $request->validated('polling_unit');

            $selectedPollingUnit =
                $this->electionService->getPollingUnitDetails($uniqueId);

            $results =
                $this->electionService->getPollingUnitResults($uniqueId);
        }

        return view('polling-unit-results', compact(
            'pollingUnits',
            'selectedPollingUnit',
            'results'
        ) + ['parties' => $this->electionService->getParties()]);
    }

    public function lgaResults(
        LgaResultsRequest $request
    ): View {

        $lgas = $this->electionService->getLgas();

        $selectedLga = null;

        $results = collect();

        $announcedResults = collect();

        if ($request->filled('lga')) {

            $lgaId = (int) $request->validated('lga');

            $selectedLga = $this->electionService->getLga($lgaId);

            $results = $this->electionService->getLgaResults($lgaId);

            $announcedResults =
                $this->electionService->getAnnouncedLgaResults($lgaId);
        }

        return view('lga-results', compact(
            'lgas',
            'selectedLga',
            'results',
            'announcedResults'
        ) + ['parties' => $this->electionService->getParties()]);
    }

    public function create(): View
    {
        $lgas = $this->electionService->getLgas();

        $wards = $this->electionService->getWards();

        $parties = $this->electionService->getParties();

        $pollingUnits = $this->electionService->getPollingUnits();

        return view('polling-unit-create', compact(
            'lgas',
            'wards',
            'parties',
            'pollingUnits'
        ));
    }

    public function store(
        StorePollingUnitRequest $request
    ): RedirectResponse {

        $validated = $request->validated();

        $enteredBy = $validated['entered_by']
            ?? auth()->user()?->name
            ?? 'Admin';

        $enteredBy = substr($enteredBy, 0, 50);

        $existingId = (string) ($validated['existing_polling_unit'] ?? '');

        if ($existingId !== '' && $existingId !== 'new') {

            $pollingUnitId = (int) $existingId;

            $this->electionService->updatePollingUnitResults(
                $pollingUnitId,
                $validated,
                $request->ip(),
                $enteredBy
            );

            return redirect()
                ->route('polling.results', [
                    'polling_unit' => $pollingUnitId,
                ])
                ->with(
                    'success',
                    'The party results were saved successfully.'
                );
        }

        $pollingUnitId = $this->electionService->createPollingUnit(
            $validated,
            $request->ip(),
            $enteredBy
        );

        return redirect()
            ->route('polling.results', [
                'polling_unit' => $pollingUnitId,
            ])
            ->with(
                'success',
                'Polling unit and all party results were saved successfully.'
            );
    }
}
