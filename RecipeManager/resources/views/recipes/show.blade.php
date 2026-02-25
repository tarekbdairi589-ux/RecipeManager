@extends('layouts.app')

@section('content')

<h3>{{ $recipe->name }}</h3>

<p><strong>Description:</strong> {{ $recipe->description }}</p>
<p><strong>Ingredients:</strong> {{ $recipe->ingredients }}</p>
<p><strong>Instructions:</strong> {{ $recipe->instructions }}</p>

<a href="{{ route('recipes.index') }}" class="btn btn-secondary">Back</a>

@endsection