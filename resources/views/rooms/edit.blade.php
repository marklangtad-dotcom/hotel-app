@extends('layouts.app')

@section('content')

<h3>Edit Room</h3>

<form method="POST" action="{{ route('rooms.update', $room->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Room Number</label>
        <input type="text" name="room_number" value="{{ $room->room_number }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Type</label>
        <select name="type" class="form-control">
            <option value="king" {{ $room->type == 'king' ? 'selected' : '' }}>King</option>
            <option value="single" {{ $room->type == 'single' ? 'selected' : '' }}>Single</option>
            <option value="double" {{ $room->type == 'double' ? 'selected' : '' }}>Double</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="available" {{ $room->status == 'available' ? 'selected' : '' }}>Available</option>
            <option value="occupied" {{ $room->status == 'occupied' ? 'selected' : '' }}>Occupied</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="number" name="price_per_night" value="{{ $room->price_per_night }}" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
</form>

@endsection