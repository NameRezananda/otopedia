@extends('layouts.admin')
@section('page_title','Create Brand')
@section('content')
  <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border rounded p-4">
    @include('admin.brands.form')
  </form>
@endsection
