        @extends('layouts.organisation-reporter')

        @section('title', 'Viewing all active clients')

        @section('organisation-reporter-content')

            <x-shared.header
                :headline="'Viewing clients for ' . $organisation->organisation_name"
                :sub-headline="'You are viewing all active clients for ' . $organisation->organisation_name . '.'"
            ></x-shared.header>

            <x-shared.list-clients
                :clients="$clients"
                headline="Active Clients"
                :has-headline="true"
                :org-id="$organisation->id"
                :is-card="false"
                role="organisation-reporter"
            ></x-shared.list-clients>

            <form method="post" action="{{ route('logout') }}" class="mb-4">
                @csrf
                <button class="btn btn-primary mt-3" type="submit">Logout</button>
            </form>


        @endsection