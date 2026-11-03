<?php

namespace App\Http\Controllers\OrganisationReporter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Home;
use App\Models\Organisation;
use App\Models\Manager;
use App\Models\Carer;
use App\Models\Client;
use App\Models\Goal;


use App\Enums\HomeStatus;
use App\Enums\OrganisationStatus;
use App\Enums\ClientStatus;
use App\Enums\ManagerStatus;
use App\Enums\CarerStatus;
use App\Enums\GoalStatus;

class HomeController extends Controller
{
    
    // *** index() ***
    // lists all homes for the organisation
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

        // authorize the user to view the organisation
        $this->authorize('view', $organisation);


        // get all the homes for this organisation
        $homes = Home::where('home_status', HomeStatus::Active)
                        ->currentlyBelongsToOrganisation($org_id)
                        ->orderBy('home_name')
                        ->get();        



        return view('organisation-reporter.homes')
            ->with('organisation', $organisation)
            ->with('homes', $homes);
    }

    // *** show() ***
    // lists a home for the organisation
    // middleware guarantees that
    // user is authenticated
    // user is verified and active
    // user belongs to the organisation

    // organisation policy ensures that
    // user belongs to organisation
    // organisation is active
    // organisationReporter is active and verified
    public function show($org_id, $home_id) {

        // validate the organisation
        $organisation = Organisation::where('organisation_status', OrganisationStatus::Active)
                                ->findOrFail($org_id);

        $this->authorize('view', $organisation);

        // get the home
        $home = Home::currentlyBelongsToOrganisation($org_id)
                        ->findOrFail($home_id);

        // authorize the user view the home
        $this->authorize('view', $home);

        // get the goals associated with this home
        $goals = Goal::where('goal_status', GoalStatus::Active)
                    ->whereHas('client', function($query) use ($home_id){
                        return $query   ->where('clients.client_status', ClientStatus::Active)
                                        ->whereHas('home', function($q2) use ($home_id){
                                            return $q2  ->where('homes.id', $home_id)
                                                        ->where('homes.home_status', HomeStatus::Active);
                                        });
                    })
                    ->get();


        // get managers and order by user name
        $managers = Manager::join('users', 'managers.user_id', 'users.id')
                            ->where('managers.manager_status', ManagerStatus::Active)
                            ->whereHas('homes', function($query) use ($home_id){
                                return $query   ->where('homes.home_status', HomeStatus::Active)
                                                ->where('homes.id', $home_id);
                            })
                            ->orderBy('users.surname')
                            ->select('managers.*')
                            ->with([
                                'user'
                            ])
                            ->get();


        // get the carers
        $carers = Carer::join('users', 'carers.user_id', 'users.id')
                        ->where('carers.carer_status', CarerStatus::Active)
                        ->whereHas('homes', function($query) use($home_id){
                            return $query   ->where('homes.home_status', HomeStatus::Active)
                                            ->where('homes.id', $home_id);
                        })
                        ->orderBy('users.surname')
                        ->select('carers.*')
                        ->with([
                            'user'
                        ])
                        ->get();


        // get the clients
        $clients = Client::join('users', 'clients.user_id', 'users.id')
                    ->where('client_status', ClientStatus::Active)
                    ->whereHas('home', function($query) use ($home_id){
                        return $query   ->where('homes.home_status', HomeStatus::Active)
                                        ->where('homes.id', $home_id);
                    })
                    ->orderBy('users.surname')
                    ->select('clients.*')
                    ->with([
                        'user'
                    ])
                    ->get();


        return view('organisation-reporter.home')
            ->with('organisation', $organisation)
            ->with('home', $home)
            ->with('goals', $goals)
            ->with('managers', $managers)
            ->with('carers', $carers)
            ->with('clients', $clients);
    }


}
