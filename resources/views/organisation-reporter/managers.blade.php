        @extends('layouts.organisation-reporter')

        @section('title', 'Viewing all managers for the organisation')

        @section('organisation-reporter-content')

            <x-shared.header
                :headline="'Viewing managers at: ' . $organisation->organisation_name"
                :sub-headline="'You are viewing all active managers for ' . $organisation->organisation_name . '.'"
            ></x-shared.header>

            <x-shared.list-managers
                :managers="$managers"
                headline="Active Managers"
                :has-headline="true"
                :org-id="$org_id"
                :is-card="false"
                role="organisation-reporter"
            ></x-shared.list-managers>

            {{-- 
            
                

                
            
            --}}

        @endsection