@extends('layouts.master')

@section('content')
    <h1>Home</h1>

    <div class="row">
        @foreach ($movies as $movie)
            <x-movie-card>
                <x-slot:title>{{ $movie['title'] }}</x-slot:title>
                <x-slot:originaltitle>{{ $movie['original_title'] }}</x-slot:originaltitle>
                <x-slot:nationality>{{ $movie['nationality'] }}</x-slot:nationality>
                <x-slot:date>{{ $movie['date'] }}</x-slot:date>
                <x-slot:vote>{{ $movie['vote'] }}</x-slot:vote>
            </x-movie-card>
        @endforeach
    </div>
@endsection
