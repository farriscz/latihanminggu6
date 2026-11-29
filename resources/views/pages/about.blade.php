@extends('layouts.master')

@section('content')
<div class="alert alert-success" role="alert">
    Selamat datang di halaman Tentang Kami
</div>

<ul>
    <li>Nama: {{ $nama }}</li>
    <li>Kelas: {{ $kelas }}</li>
    <li>NIM: {{ $nim }}</li>
</ul>
@endsection