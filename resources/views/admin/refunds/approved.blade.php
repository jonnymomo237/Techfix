@extends('admin.layouts.master')
@section('title','Approved Refunds')
@section('page-title','Approved Refunds')
@section('content')
@include('admin.refunds.index', ['refunds' => $refunds])
@endsection
