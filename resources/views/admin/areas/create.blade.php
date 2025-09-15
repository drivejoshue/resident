@extends('layouts.argon-dashboard')
@section('title','Nueva Área')
@section('page-title','Nueva Área')

@section('content')
  @include('partials.alerts')
  @include('admin.areas.form', ['route'=>route('areas.store'),'method'=>'post','area'=>$area])
@endsection
