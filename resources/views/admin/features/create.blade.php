@extends('layouts.admin')
@section('page_title','Create Feature')
@section('content')
  <form action="{{ route('admin.features.store') }}" method="POST" class="bg-white border rounded p-4">
    @include('admin.features.form')
  </form>
@endsection
