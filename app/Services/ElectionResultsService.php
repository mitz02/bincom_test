<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ElectionResultsService
{
    private const PARTIES = [
        'PDP',
        'DPP',
        'ACN',
        'PPA',
        'CDC',
        'JP',
        'ANPP',
        'LABO',
        'CPP',
    ];

    public function getDashboardStatistics(): array
    {
        return [
            'pollingUnitCount' => DB::table('polling_unit')->count(),

            'lgaCount' => DB::table('lga')->count(),

            'partyCount' => DB::table('party')->count(),
        ];
    }

    public function getPollingUnits(): Collection
    {
        return DB::table('polling_unit')
            ->select(
                'uniqueid',
                'polling_unit_id',
                'ward_id',
                'lga_id',
                'polling_unit_number',
                'polling_unit_name'
            )
            ->whereNotNull('polling_unit_name')
            ->where('polling_unit_name', '<>', '')
            ->where('polling_unit_id', '<>', 0)
            ->orderBy('polling_unit_name')
            ->get();
    }

    public function getPollingUnit(int $uniqueId): ?object
    {
        return DB::table('polling_unit')
            ->where('uniqueid', $uniqueId)
            ->first();
    }

    public function getPollingUnitResults(int $uniqueId): Collection
    {
        return DB::table('announced_pu_results')
            ->where('polling_unit_uniqueid', (string) $uniqueId)
            ->orderBy('party_abbreviation')
            ->get([
                'result_id',
                'polling_unit_uniqueid',
                'party_abbreviation',
                'party_score',
            ]);
    }

    public function getLgas(): Collection
    {
        return DB::table('lga')
            ->select('lga_id', 'lga_name')
            ->orderBy('lga_name')
            ->get();
    }

    public function getLga(int $lgaId): ?object
    {
        return DB::table('lga')
            ->where('lga_id', $lgaId)
            ->first();
    }

    public function getLgaResults(int $lgaId): Collection
    {
        $pollingUnitIds = DB::table('polling_unit')
            ->select('uniqueid')
            ->where('lga_id', $lgaId);

        return DB::table('announced_pu_results')
            ->whereIn('polling_unit_uniqueid', $pollingUnitIds)
            ->select(
                'party_abbreviation',
                DB::raw('SUM(party_score) as total_score')
            )
            ->groupBy('party_abbreviation')
            ->orderBy('party_abbreviation')
            ->get();
    }

    public function getPollingUnitDetails(int $uniqueId): ?object
    {
        $pollingUnit = $this->getPollingUnit($uniqueId);

        if (! $pollingUnit) {
            return null;
        }

        $ward = DB::table('ward')
            ->where('ward_id', $pollingUnit->ward_id)
            ->where('lga_id', $pollingUnit->lga_id)
            ->orderBy('uniqueid')
            ->first();

        $lga = $this->getLga($pollingUnit->lga_id);

        $state = $lga
            ? DB::table('states')->where('state_id', $lga->state_id)->first()
            : null;

        $pollingUnit->ward_name = $ward->ward_name ?? null;
        $pollingUnit->lga_name = $lga->lga_name ?? null;
        $pollingUnit->state_name = $state->state_name ?? null;

        return $pollingUnit;
    }

    public function getAnnouncedLgaResults(int $lgaId): Collection
    {
        return DB::table('announced_lga_results')
            ->where('lga_name', (string) $lgaId)
            ->orderBy('party_abbreviation')
            ->get(['party_abbreviation', 'party_score']);
    }

    public function updatePollingUnitResults(
        int $uniqueId,
        array $data,
        string $ipAddress,
        string $enteredBy
    ): void {
        DB::transaction(function () use ($uniqueId, $data, $ipAddress, $enteredBy) {
            $dateEntered = now()->format('Y-m-d H:i:s');

            DB::table('announced_pu_results')
                ->where('polling_unit_uniqueid', (string) $uniqueId)
                ->delete();

            $resultRows = [];

            foreach (self::PARTIES as $party) {
                $resultRows[] = [
                    'polling_unit_uniqueid' => (string) $uniqueId,
                    'party_abbreviation' => $party,
                    'party_score' => $data['results'][$party],
                    'entered_by_user' => $enteredBy,
                    'date_entered' => $dateEntered,
                    'user_ip_address' => $ipAddress,
                ];
            }

            DB::table('announced_pu_results')->insert($resultRows);
        });
    }

    public function getWards(): Collection
    {
        return DB::table('ward')
            ->select(
                'uniqueid',
                'ward_id',
                'ward_name',
                'lga_id'
            )
            ->orderBy('ward_name')
            ->get();
    }

    public function getParties(): array
    {
        return self::PARTIES;
    }

    public function createPollingUnit(
        array $data,
        string $ipAddress,
        string $enteredBy
    ): int {
        return DB::transaction(function () use (
            $data,
            $ipAddress,
            $enteredBy
        ) {

            $dateEntered = now()->format('Y-m-d H:i:s');

            $pollingUnitId = DB::table('polling_unit')->insertGetId([

                'polling_unit_id' => $data['polling_unit_id'],

                'ward_id' => $data['ward_id'],

                'lga_id' => $data['lga_id'],

                'polling_unit_number' => $data['polling_unit_number'] ?? null,

                'polling_unit_name' => $data['polling_unit_name'],

                'polling_unit_description' => $data['polling_unit_description'] ?? null,

                'entered_by_user' => $enteredBy,

                'date_entered' => $dateEntered,

                'user_ip_address' => $ipAddress,

            ], 'uniqueid');

            $resultRows = [];

            foreach (self::PARTIES as $party) {

                $resultRows[] = [

                    'polling_unit_uniqueid' => (string) $pollingUnitId,

                    'party_abbreviation' => $party,

                    'party_score' => $data['results'][$party],

                    'entered_by_user' => $enteredBy,

                    'date_entered' => $dateEntered,

                    'user_ip_address' => $ipAddress,

                ];
            }

            DB::table('announced_pu_results')->insert($resultRows);

            return $pollingUnitId;
        });
    }
}
