@extends('layouts.argon-dashboard')
@section('title','Editar Residente')
@section('page-title','Editar Residente')

@section('content')
  @include('admin.residents.form', ['route'=>route('residents.update',$resident),'method'=>'put','resident'=>$resident])
@endsection
