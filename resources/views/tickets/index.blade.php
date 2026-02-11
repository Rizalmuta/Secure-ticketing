@extends('layouts.app')

@section('title', 'Tickets')

@section('content')
<h2>Tickets</h2>

<div style="margin-bottom: 1.5rem;">
    <a href="{{ route('tickets.create') }}" class="btn btn-primary">+ Create New Ticket</a>
</div>

@if($tickets->count())
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Priority</th>
                <th>User</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->id }}</td>
                    <td>{{ $ticket->title }}</td>
                    <td>{{ Str::limit($ticket->description, 50) }}</td>
                    <td><span class="status-{{ $ticket->status }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></td>
                    <td><span class="priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span></td>
                    <td>{{ $ticket->user->name ?? 'N/A' }}</td>
                    <td>{{ $ticket->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-secondary" style="font-size: 0.85rem; padding: 0.5rem 1rem;">View</a>
                            <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-secondary" style="font-size: 0.85rem; padding: 0.5rem 1rem;">Edit</a>
                            <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="font-size: 0.85rem; padding: 0.5rem 1rem;" onclick="return confirm('Are you sure?');">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 1.5rem;">
        {{ $tickets->links() }}
    </div>
@else
    <p>No tickets found. <a href="{{ route('tickets.create') }}">Create one</a></p>
@endif
@endsection
