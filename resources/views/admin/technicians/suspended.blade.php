@extends('admin.layouts.master')
@section('title','Suspended Technicians')
@section('page-title','Suspended Technicians')
@section('content')
@include('admin.technicians._table', ['technicians' => $technicians, 'title' => 'Suspended Technicians'])
@endsection
