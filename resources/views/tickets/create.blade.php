@extends('layouts.app')

@section('title', 'Tambah Ticket')
@section('subtitle', 'Buat ticket perbaikan baru')

@section('content')
    <form method="POST" action="{{ route('tickets.store') }}">
        @csrf
        @include('tickets._form', ['ticket' => $ticket])
    </form>
@endsection
