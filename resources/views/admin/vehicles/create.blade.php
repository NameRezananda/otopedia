@extends('layouts.admin')
@section('page_title','Create Vehicle')
@section('content')
  <form action="{{ route('admin.vehicles.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border rounded p-4">
    @include('admin.vehicles.form')
  </form>
@endsection
