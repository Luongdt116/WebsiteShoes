@extends('layouts.admin')
@section('title','Sửa bảng size - Admin')
@section('page-title','Sửa Bảng Size')
@section('content')@include('admin.size-charts.partials._editor',['group'=>$group])@endsection
