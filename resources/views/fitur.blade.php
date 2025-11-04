@extends('layouts.masterlayout')

## mengisi bagian @yield('title') di layout utama.
@section('title', 'halaman fitur')

## @section('content') ... @endsection → mengisi bagian @yield('content') di layout utama.
@section('content')
<h1>{{ $nama }}</h1>
<a href="/product">Produk Kami</a>
@endsection
