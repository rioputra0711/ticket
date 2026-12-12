@extends('layouts.app')

@section('title', 'Edit Ticket')
@section('subtitle', 'Ticket #'.$ticket->nomor)

@section('content')
    <form method="POST" action="{{ route('tickets.update', $ticket) }}">
        @csrf
        @method('PUT')
        @include('tickets._form', ['ticket' => $ticket])
    </form>
@endsection
