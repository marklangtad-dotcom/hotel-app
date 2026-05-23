@extends('layouts.app')

@section('content')

<h3>Add Room</h3>

<form method="POST" action="{{ route('rooms.store') }}" class="mt-3">
    @csrf

    <div class="mb-3">
        <label>Room Number</label>
        <input type="text" name="room_number" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Type</label>
        <select name="type" class="form-control">
            <option value="king">King</option>
            <option value="single">Single</option>
            <option value="double">Double</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="available">Available</option>
            <option value="occupied">Occupied</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="number" name="price_per_night" class="form-control">
    </div>

    <button class="btn btn-success">Save</button>
</form>

@endsection