@extends('layouts.admin')
@section('page_title','Edit Feature')
@section('content')
  <form action="{{ route('admin.features.update',$feature) }}" method="POST" class="bg-white border rounded p-4">
    @method('PUT')
    @include('admin.features.form', ['feature'=>$feature])
  </form>
@endsection
