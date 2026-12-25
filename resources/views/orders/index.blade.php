@extends('layouts.dashboard')
@section('title', 'Pesanan Saya')
@section('content')
@include('partials.buyer-orders')
{{ $orders->links('partials.pagination') }}
@endsection
