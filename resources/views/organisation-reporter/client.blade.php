            @extends('layouts.organisation-reporter')

            @section('title', 'Viewing client')

            @section('organisation-reporter-content')

                <x-shared.header
                    :headline="'Viewing client: ' . $client->user->full_name"
                    :sub-headline="'You are viewing active client: ' . $client->user->full_name . '.'"
                
                ></x-shared.header>

                <x-shared.list-goals
                    headline="Active and Draft Goals"
                    :goals="$client->goals"
                    :has-headline="true"
                    :org-id="$organisation->id"
                    :home-id="$client->home->id"
                    :client-id="$client->id"
                    role="organisation-reporter"
                    :has-footer-button="false"

                ></x-shared.list-goals>

            @endsection