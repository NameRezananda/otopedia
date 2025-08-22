@extends('layouts.admin')
@section('page_title','Edit Brand')
@section('content')
  <form action="{{ route('admin.brands.update',$brand) }}" method="POST" enctype="multipart/form-data" class="bg-white border rounded p-4">
    @method('PUT')
    @include('admin.brands.form', ['brand'=>$brand])
  </form>
@endsection
