@extends('layouts.app')

@section('title', 'Create Ticket')

@section('content')
<h2>Create New Ticket</h2>

<form action="{{ route('tickets.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="title">Judul Ticket</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}" required>
        @error('title')
            <span style="color: #dc3545; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" required>{{ old('description') }}</textarea>
        @error('description')
            <span style="color: #dc3545; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="priority">Priority</label>
        <select id="priority" name="priority" required>
            <option value="">-- Select Priority --</option>
            <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
            <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
        </select>
        @error('priority')
            <span style="color: #dc3545; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="open" {{ old('status', 'open') == 'open' ? 'selected' : '' }}>Tersedia</option>
            <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>Stok Terbatas</option>
            <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Habis</option>
        </select>
        @error('status')
            <span style="color: #dc3545; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="btn-group">
        <button type="submit" class="btn btn-primary">Create Ticket</button>
        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection
