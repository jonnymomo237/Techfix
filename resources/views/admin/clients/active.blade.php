@extends('admin.layouts.master')
@section('title','Active Clients')
@section('page-title','Active Clients')
@section('content')
@include('admin.clients._table', ['clients' => $clients, 'title' => 'Active Clients'])
@endsection
