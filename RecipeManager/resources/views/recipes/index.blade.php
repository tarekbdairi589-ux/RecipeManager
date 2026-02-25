@extends('layouts.app')

@section('content')

<a href="{{ route('recipes.create') }}" class="btn btn-primary mb-3">Add Recipe</a>

<table class="table table-bordered">
    <tr>
        <th>Name</th>
        <th>Actions</th>
    </tr>

    @foreach($recipes as $recipe)
    <tr>
        <td>{{ $recipe->name }}</td>
        <td>
            <a href="{{ route('recipes.show', $recipe->id) }}" class="btn btn-info btn-sm">View</a>
            <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection