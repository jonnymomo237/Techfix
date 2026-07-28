@extends('admin.layouts.master')
@section('title','Approved Technicians')
@section('page-title','Approved Technicians')
@section('content')
@include('admin.technicians._table', ['technicians' => $technicians, 'title' => 'Verified & Active Technicians'])
@endsection
