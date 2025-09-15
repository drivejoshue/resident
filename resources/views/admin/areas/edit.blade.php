@extends('layouts.argon-dashboard')
@section('title','Editar Área')
@section('page-title','Editar Área')

@section('content')
  @include('partials.alerts')
  @include('admin.areas.form', ['route'=>route('areas.update',$area),'method'=>'put','area'=>$area])
@endsection
