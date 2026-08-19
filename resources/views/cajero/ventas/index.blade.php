@extends('layouts.cajero')
@section('title', 'Ventas')
@section('page-title', 'Ventas')
@section('content')
@php
    // Redefinir rutas para contexto cajero
    $routeVentas       = 'cajero.ventas';
    $routeVentasStore  = 'cajero.ventas.store';
    $routeVentasShow   = 'cajero.ventas.show';
    $routeVentasDestroy= 'cajero.ventas.destroy';
    $routeInicio       = 'cajero.inicio';
@endphp
@include('admin.ventas._index_content')
@endsection
