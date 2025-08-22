@extends('layouts.admin')
@section('page_title','Edit News')
@section('content')
  <form action="{{ route('admin.news.update',$post) }}" method="POST" enctype="multipart/form-data" class="bg-white border rounded p-4">
    @method('PUT')
    @include('admin.news.form', ['post'=>$post])
  </form>
@endsection
