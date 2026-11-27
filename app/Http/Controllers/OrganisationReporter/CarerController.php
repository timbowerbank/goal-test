<?php

namespace App\Http\Controllers\OrganisationReporter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Carer;
use App\Models\Organisation;

use App\Enums\CarerStatus;
use App\Enums\HomeStatus;
use App\Enums\OrganisationStatus;


class CarerController extends Controller
{
    // *** index() ***
    // view all carers for the organisation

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
        $organisation = Organisation::where('organisation_status', OrganisationStatus::Active)->findOrFail($org_id);

        // authorise the user against the organisation
        $this->authorize('view', $organisation);

        // get the carers
        $carers = Carer::where('carers.carer_status', CarerStatus::Active)
                        ->whereHas('homes', function($query) use ($org_id){
                            return $query   ->where('homes.home_status', HomeStatus::Active)
                                            ->whereHas('organisations', function($q2) use($org_id){
                                                return $q2  ->where('organisations.id', $org_id);           
                                            });
                        })
                        ->join('users', 'carers.user_id', 'users.id')
                        ->select('carers.*')
                        ->orderBy('users.surname')
                        ->with(
                            [
                                'user'
                            ]
                        )
                        ->get();




        return view('organisation-reporter.carers')
                ->with('organisation', $organisation)
                ->with('carers', $carers);

    }
}
