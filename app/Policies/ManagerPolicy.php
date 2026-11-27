<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Manager;
use App\Enums\ManagerStatus;
use App\Enums\OrganisationReporterStatus;
use App\Enums\RegionalOperatorStatus;
use App\Enums\HomeStatus;

class ManagerPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    // *** view() ***
    public function view(User $user, Manager $manager, string $regionId=""):bool {
        if($user->organisationAdministrator) {
            // check if manager is active
            return $manager->manager_status === ManagerStatus::Active;

        } else if($user->regionalOperator) {
            // check if regional operator is active and verified
            $regionalOperator = $user->regionalOperator;
            
            return  $regionalOperator->is_verified
                    && $regionalOperator->ro_status === RegionalOperatorStatus::Active
                    && $regionalOperator->regions()->where('regions.id', $regionId)->exists()
                    && $manager->manager_status === ManagerStatus::Active
                    && $manager->homes()
                        ->where('homes.home_status', HomeStatus::Active)
                        ->where('homes.region_id', $regionId)
                        ->exists();

        } else if ($user->organisationReporter) {

            // get the organisation reporter
            $organisationReporter = $user->organisationReporter;

            return  $organisationReporter->is_verified 
                    && $organisationReporter->org_reporter_status === OrganisationReporterStatus::Active 
                    && $manager->manager_status === ManagerStatus::Active          
                    && $manager->homes()    ->where('homes.home_status', HomeStatus::Active)
                                            ->whereHas('organisations', function($q) use($organisationReporter){
                                                return $q->where('organisations.id', $organisationReporter->organisation_id);
                                            })
                                            ->exists();

        } else {
            return false;
        }
    }
}
