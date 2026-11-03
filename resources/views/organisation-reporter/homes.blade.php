        @extends('layouts.organisation-reporter')

        @section('title', 'Show all organisation homes')

        @section('organisation-reporter-content')

            <x-shared.header
                :headline="'Viewing all homes for ' . $organisation->organisation_name"
                :sub-headline="'You are viewing all homes for ' . $organisation->organisation_name"
            ></x-shared.header>

            <x-shared.list-homes
                :homes="$homes"
                headline="Active Homes"
                :org-id="$organisation->id"
                role="organisation-reporter"
                :has-footer-button="false"
            ></x-shared.list-homes>

            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-primary mt-3" type="submit">Logout</button>
            </form>


        @endsection