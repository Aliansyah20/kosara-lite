@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-3">
            @include('partials.admin-nav')
        </div>
        <div class="col-lg-9">
            @yield('admin-content')
        </div>
    </div>
@endsection
