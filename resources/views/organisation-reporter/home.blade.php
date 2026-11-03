        @extends('layouts.organisation-reporter')

        @section('title', 'You are viewing a home')

        @section('organisation-reporter-content')

            <x-shared.header
                :headline="'Viewing home: ' . $home->home_name"
                :sub-headline="'You are viewing the home: ' . $home->home_name . '.'"
            ></x-shared.header>

            <x-goal.card-metric-count-goals
                headline="Active Goals"
                :goals="$goals"
                button-url="#"
            ></x-goal.card-metric-count-goals>

            <x-shared.list-managers
                :managers="$managers"
                :home="$home"
                :headline="'Managers at ' . $home->home_name"
                :has-headline="true"
                :org-id="$organisation->id"
                :is-card="false"
                role="organisation-reporter"
            ></x-shared.list-managers>

            <x-shared.list-carers
                :carers="$carers"
                :home="$home"
                :headline="'Carers at ' . $home->home_name"
                :has-headline="true"
                :org-id="$organisation->id"
                :is-card="false"
                role="organisation-reporter"            
            ></x-shared.list-carers>

            <x-shared.list-clients
                :clients="$clients"
                :home="$home"
                :headline="'Clients at ' . $home->home_name"
                :has-headline="true"
                :org-id="$organisation->id"
                :is-card="false"
                role="organisation-reporter"
            ></x-shared.list-clients>

        @endsection