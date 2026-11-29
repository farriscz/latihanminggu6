@extends('layouts.master')

@section('content')
    <h3>Daftar Mahasiswa</h3>
    <hr>
    <ul>
        @foreach($mahasiswa as $mhs)
            <li>{{ $mhs }}</li>
        @endforeach
    </ul>
@endsection