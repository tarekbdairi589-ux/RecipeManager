@extends('layouts.app')

@section('content')

<form action="{{ route('recipes.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control">
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Ingredients</label>
        <textarea name="ingredients" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Instructions</label>
        <textarea name="instructions" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-success">Save</button>
</form>

@endsection