@extends('admin.layouts.master')
@section('title','Pending Reviews')
@section('page-title','Pending Reviews')
@section('content')
@include('admin.reviews._list', ['reviews' => $reviews])
@endsection
