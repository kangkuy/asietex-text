@extends('layouts.app')
@section('content')
    <div class="page-body d-flex justify-content-center align-items-center">
        <div>
            <h1>403</h1>
        <h3>{{__('Access Denied')}}</h3>

        <p>
            {{__('It looks like you don\'t have permission to access this page. Please return to the previous page or contact your administrator if you think this is an error.')}}
        </p>

        <a href="{{ url('/') }}" class="btn btn-primary">
            {{__('Back to Dashboard')}}
        </a>
        </div>
    </div>
@endsection
