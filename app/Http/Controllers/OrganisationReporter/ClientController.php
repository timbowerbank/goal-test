<?php

namespace App\Http\Controllers\OrganisationReporter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Client;
use App\Models\Organisation;

use App\Enums\ClientStatus;
use App\Enums\GoalStatus;
use App\Enums\HomeStatus;
use App\Enums\OrganisationStatus;

class ClientController extends Controller
{
    
    // *** index() ***
    // view all clients for the organisation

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

        // authorise the user against the organisation
        $this->authorize('view', $organisation);

        // clients
        $clients = Client::where('clients.client_status', ClientStatus::Active)
                        ->whereHas('home', function($query) use ($org_id){
                            return $query   ->where('homes.home_status', HomeStatus::Active)
                                            ->whereHas('organisations', function($q) use($org_id){
                                                return $q->where('organisations.id', $org_id);
                                            });
                        })
                        ->join('users', 'clients.user_id', 'users.id')
                        ->select('clients.*')
                        ->orderBy('users.surname')
                        ->with(
                            [
                                'user',
                            ]
                        )
                        ->get();


        return view('organisation-reporter.clients')
                ->with('organisation', $organisation)
                ->with('clients', $clients);

    }


    // *** show() ***
    // view a client for the organisation

    // middleware guarantees that
    // user is authenticated
    // user is verified and active
    // user belongs to the organisation

    // org policy checks
    // user belongs to org
    // org is active
    // user is verified
    // user is active

    // client policy ensures that
    // client belongs to same organisation as user
    // org is active
    // home is active
    // client is active
    // user is verified
    // user is active
    public function show($org_id, $client_id) {

        // get the organisation
        $organisation = Organisation::where('organisation_status', OrganisatonStatus::Active)->findOrFail($org_id);

        // authorize the user against the org
        $this->authorize('view', $organisation);

        // get the client - eager load active and draft goals, load user
        $client = Client::  where('client_status', ClientStatus::Active)
                            ->whereHas('home', function($q) use($org_id) {
                                return $q   ->where('homes.home_status', HomeStatus::Active)
                                            ->whereHas('organisations', function($q2) use($org_id) {
                                                return $q2->where('organisations.id', $org_id);
                                            });
                            })
                            ->with(
                                [
                                    
                                    'home',
                                    'goals' => function($q) {
                                                    return $q   ->whereIn('goals.goal_status', [GoalStatus::Draft, GoalStatus::Active])
                                                                ->orderBy('title');
                                            },
                                    'user',
                                ]
                            )
                            ->findOrFail($client_id);

        // authorize the user to view the client
        $this->authorize('view', $client);


        return view('organisation-reporter.client')
                ->with('organisation', $organisation)
                ->with('client', $client);
    }




}
