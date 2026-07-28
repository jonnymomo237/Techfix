@extends('admin.layouts.master')
@section('title','Completed Refunds')
@section('page-title','Completed Refunds')
@section('content')
@include('admin.refunds.index', ['refunds' => $refunds])
@endsection
