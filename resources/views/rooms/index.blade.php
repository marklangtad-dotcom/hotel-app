@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Rooms</h3>
    <a href="{{ route('rooms.create') }}" class="btn btn-primary">+ Add Room</a>
</div>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Room Number</th>
            <th>Type</th>
            <th>Status</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($rooms as $room)
        <tr>
            <td>{{ $room->id }}</td>
            <td>{{ $room->room_number }}</td>
            <td>{{ $room->type }}</td>
            <td>
                <span class="badge bg-{{ $room->status == 'available' ? 'success' : 'danger' }}">
                    {{ $room->status }}
                </span>
            </td>
            <td>{{ $room->price_per_night }}</td>

            <td>
                <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-sm btn-danger"
                        onclick="return confirm('Delete this room?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection