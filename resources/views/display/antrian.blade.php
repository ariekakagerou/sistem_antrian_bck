@extends('layouts.blank')

@section('title', 'Display Antrian')

@push('styles')
    <link rel="stylesheet" href="/display-antrian.css">
@endpush

@section('content')
    @livewire('display.display-antrian')
@endsection

