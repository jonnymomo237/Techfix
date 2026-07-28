@extends('admin.layouts.master')
@section('title','Blocked Clients')
@section('page-title','Blocked Clients')
@section('content')
@include('admin.clients._table', ['clients' => $clients, 'title' => 'Blocked Clients'])
@endsection
