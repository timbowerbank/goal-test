        @extends('layouts.organisation-reporter')


        @section('title', 'Viewing manager')

        @section('organisation-reporter-content')

            <x-shared.header
                :headline="'Viewing: ' . $manager->user->full_name"
                :sub-headline="'You are viewing active manager ' . $manager->user->full_name . ' at ' . $organisation->organisation_name . '.'"
            ></x-shared.header>

            <x-shared.list-homes
                :homes="$manager->homes"
                :headline="'Homes that ' . $manager->user->first_name . ' manages'"
                :org-id="$organisation->id"
                role="organisation-reporter"
                :has-footer-button="false"
            
            ></x-shared.list-homes>

        @endsection