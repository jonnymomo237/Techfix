@extends('admin.layouts.master')
@section('title','Pending Refunds')
@section('page-title','Pending Refunds')
@section('content')
@include('admin.refunds.index', ['refunds' => $refunds])
@endsection
