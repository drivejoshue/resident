@extends('layouts.argon-dashboard')
@section('title','Nuevo Residente')
@section('page-title','Nuevo Residente')

@section('content')
  @include('admin.residents.form', ['route'=>route('residents.store'),'method'=>'post','resident'=>$resident])
@endsection
