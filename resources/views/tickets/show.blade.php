@extends('layouts.app')

@section('title', 'View Ticket - ' . $ticket->title)

@section('content')
<h2>{{ $ticket->title }}</h2>

<div style="background-color: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
        <div>
            <p><strong>ID:</strong> {{ $ticket->id }}</p>
            <p><strong>User:</strong> {{ $ticket->user->name ?? 'N/A' }}</p>
            <p><strong>Created:</strong> {{ $ticket->created_at->format('Y-m-d H:i:s') }}</p>
        </div>
        <div>
            <p><strong>Status:</strong> <span class="status-{{ $ticket->status }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></p>
            <p><strong>Priority:</strong> <span class="priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span></p>
            <p><strong>Updated:</strong> {{ $ticket->updated_at->format('Y-m-d H:i:s') }}</p>
        </div>
    </div>
</div>

<div style="background-color: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
    <h3 style="margin-bottom: 1rem;">Deskripsi</h3>
    <p style="white-space: pre-wrap;">{{ $ticket->Deskripsi }}</p>
</div>

<div class="btn-group">
    <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-primary">Edit Ticket</a>
    <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Kembali</a>
    <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" style="display: inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this ticket?');">Hapus Ticket</button>
    </form>
</div>
@endsection
