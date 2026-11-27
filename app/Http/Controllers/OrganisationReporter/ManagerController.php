<?php

namespace App\Http\Controllers\OrganisationReporter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Organisation;
use App\Models\Manager;


use App\Enums\OrganisationStatus;
use App\Enums\ManagerStatus;
use App\Enums\HomeStatus;

class ManagerController extends Controller
{
    
    // *** index() ***
    // view all managers for the organisation

    // middleware guarantees that
    // user is authenticated
    // user is verified and active
    // user belongs to the organisation

    // organisation policy ensures that
    // user belongs to organisation
    // organisation is active
    // organisationReporter is active and verified
    public function index($org_id) {

        // get the organisation
        $organisation = Organisation::where('organisation_status', OrganisationStatus::Active)
                            ->findOrFail($org_id);

        // authorize user to view the organisation
        $this->authorize('view', $organisation);

        // get the managers
        $managers = Manager::where('managers.manager_status', ManagerStatus::Active)
                        ->whereHas('homes', function($query) use ($org_id){
                            return $query   ->where('homes.home_status', HomeStatus::Active)
                                            ->whereHas('organisations', function($q2) use($org_id){
                                                return $q2->where('organisations.id', $org_id);
                                            });
                        })
                        ->join('users', 'managers.user_id', 'users.id')
                        ->orderBy('users.surname')
                        ->select('managers.*')
                        ->with(
                            [
                                'user'
                            ]
                        )
                        ->get();

        

        return view('organisation-reporter.managers')
            ->with('org_id', $org_id) 
            ->with('organisation', $organisation)   
            ->with('managers', $managers);
    }


    // *** show() ***
    // view manager for the organisation

    // middleware guarantees that
    // user is authenticated
    // user is verified and active
    // user belongs to the organisation

    // organisation policy ensures that
    // user belongs to organisation
    // organisation is active
    // organisationReporter is active and verified

    // manager policy ensures that user belongs to the same organisation as the manager
    // manager is active
    // user is verified
    // user is active
    public function show($org_id, $manager_id) {

        // get the organisation
        $organisation = Organisation::where('organisation_status', OrganisationStatus::Active)->findOrFail($org_id);

        // authorize the user to view the organisation
        $this->authorize('view', $organisation);

        // get the manager
        $manager = Manager::where('manager_status', ManagerStatus::Active)
                            ->currentlyBelongsToOrganisation($org_id)
                            ->with(
                                [
                                    'user',
                                    'homes' => function($q) use ($org_id){
                                        return $q   ->where('homes.home_status', HomeStatus::Active)
                                                    ->currentlyBelongsToOrganisation($org_id)
                                                    ->orderBy('homes.home_name');
                                    },
                                ]
                            )
                            ->findOrFail($manager_id);

        // authorise the user to view this manager
        $this->authorize('view', $manager);


        return view('organisation-reporter.manager')
                ->with('organisation', $organisation)
                ->with('manager', $manager);
    }



}
