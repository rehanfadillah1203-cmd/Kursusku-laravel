@extends('layouts.app')

@section('title', 'Analytics - KursusKu Pisang Pride')

@section('content')
@include('analytics.dashboard', ['filterAction' => route('analytics.index')])
@endsection