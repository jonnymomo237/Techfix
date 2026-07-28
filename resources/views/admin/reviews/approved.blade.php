@extends('admin.layouts.master')
@section('title','Approved Reviews')
@section('page-title','Approved Reviews')
@section('content')
@include('admin.reviews._list', ['reviews' => $reviews])
@endsection
