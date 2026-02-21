@extends('layouts.base')

@section('title', isset($title) ? $title : 'Welcome')

@section('content')
    <div class="container mx-auto py-8">
        @yield('guest-content')
    </div>
@endsection
