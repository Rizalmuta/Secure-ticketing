@extends('layouts.app')

@section('title', 'Edit Ticket - ' . $ticket->title)

@section('content')
<h2>Edit Ticket</h2>

<form action="{{ route('tickets.update', $ticket) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="title">Nama Ticket</label>
        <input type="text" id="title" name="title" value="{{ old('title', $ticket->title) }}" required>
        @error('title')
            <span style="color: #dc3545; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" required>{{ old('description', $ticket->description) }}</textarea>
        @error('description')
            <span style="color: #dc3545; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="priority">Priority</label>
        <select id="priority" name="priority" required>
            <option value="">-- Select Priority --</option>
            <option value="low" {{ old('priority', $ticket->priority) == 'low' ? 'selected' : '' }}>low</option>
            <option value="medium" {{ old('priority', $ticket->priority) == 'medium' ? 'selected' : '' }}>medium</option>
            <option value="high" {{ old('priority', $ticket->priority) == 'high' ? "selected" : '' }}>high</option>
        </select>
        @error('priority')
            <span style="color: #dc3545; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="status">Status Ticket</label>
        <select id="status" name="status" required>
            <option value="open" {{ old('status', $ticket->status) == 'open' ? 'selected' : '' }}>Tersedia</option>
            <option value="in_progress" {{ old('status', $ticket->status) == 'in_progress' ? 'selected' : '' }}>Stok Terbatas</option>
            <option value="closed" {{ old('status', $ticket->status) == 'closed' ? 'selected' : '' }}>Habis</option>
        </select>
        @error('status')
            <span style="color: #dc3545; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="btn-group">
        <button type="submit" class="btn btn-primary">Update Ticket</button>
        <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection
