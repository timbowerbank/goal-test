<?php

namespace App\Http\Controllers\OrganisationReporter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Home;
use App\Models\Organisation;

use App\Enums\HomeStatus;
use App\Enums\OrganisationStatus;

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


}
