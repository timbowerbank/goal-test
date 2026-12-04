<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Client;
use App\Enums\ClientStatus;
use App\Enums\OrganisationStatus;
use App\Enums\OrganisationReporterStatus;
use App\Enums\RegionalOperatorStatus;
use App\Enums\HomeStatus;


class ClientPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    // *** view() ***
    public function view(User $user, Client $client): bool {
        // check role
        if($user->carer) {

            // only authorise:
            // if carer belongs to same home
            // if client status is active
            return $user->carer->homes()->where('id', $client->home_id)->exists()
                && $client->client_status === ClientStatus::Active;



        } else if ($user->manager) {

            // only authorise:
            // if manager belongs to same home
            return $user->manager->homes()->where('id', $client->home_id)->exists()
                    && $client->client_status === ClientStatus::Active;

        } else if ($user->client){
            
            return $client->id === $user->client->id
                && $client->client_status === ClientStatus::Active;

        } else if ($user->regionalOperator) {

            $regionalOperator = $user->regionalOperator;
            $clientHome = $client->home;
            return  $regionalOperator->is_verified &&
                    $regionalOperator->ro_status === RegionalOperatorStatus::Active &&
                    $regionalOperator->regions()->where('id', $clientHome->region_id)->exists() &&
                    $client->client_status === ClientStatus::Active;


        } else if ($user->organisationReporter) {

            $organisationReporter = $user->organisationReporter;

            return $organisationReporter->is_verified
                && $organisationReporter->org_reporter_status === OrganisationReporterStatus::Active
                && $client->client_status === ClientStatus::Active
                && $client->home?->home_status === HomeStatus::Active
                && $client->home->organisations()
                    ->where('organisations.id', $organisationReporter->organisation_id)
                    ->where('organisations.organisation_status', OrganisationStatus::Active)
                    ->exists();   
        
        } else {
            return false;
        }


    }
}
