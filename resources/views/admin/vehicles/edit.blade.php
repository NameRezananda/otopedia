@extends('layouts.admin')
@section('page_title','Edit Vehicle')
@section('content')
  <form action="{{ route('admin.vehicles.update',$vehicle) }}" method="POST" enctype="multipart/form-data" class="bg-white border rounded p-4">
    @method('PUT')
    @include('admin.vehicles.form', ['vehicle'=>$vehicle])
  </form>
@endsection
