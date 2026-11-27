            @extends('layouts.organisation-reporter')

            @section('title', 'Viewing all carers')

            @section('organisation-reporter-content')

                <x-shared.header
                    :headline="'Viewing carers at ' . $organisation->organisation_name"
                    :sub-headline="'You are viewing all active carers at ' . $organisation->organisation_name . '.'"
                ></x-shared.header>

                <x-shared.list-carers
                    :carers="$carers"
                    headline="Active Carers"
                    :has-headline="true"
                    :org-id="$organisation->id"
                    :is-card="false"
                    role="organisation-reporter"
                ></x-shared.list-carers>

            @endsection


