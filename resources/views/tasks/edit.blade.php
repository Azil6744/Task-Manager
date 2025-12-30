@extends('layout.app')

@section('title', 'Edit Task')

@section('content')
<h3 class="mb-4">Edit Task</h3>

<div class="card shadow-sm p-4">
    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $task->title) }}" required>
            @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description', $task->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" class="form-control" value="{{ old('due_date', $task->due_date) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Task Status</label>
             <select name="task_status" class="form-select">
                <option value="To-do" {{ old('task_status')=='To-do' ? 'selected' : '' }}>To-do</option>
                <option value="Later" {{ old('task_status')=='Later' ? 'selected' : '' }}>Later</option>
                <option value="Inprogress" {{ old('task_status')=='Inprogress' ? 'selected' : '' }}>Inprogress</option>
                <option value="Complete" {{ old('task_status')=='Complete' ? 'selected' : '' }}>Complete</option>
            </select>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-dark">Update Task</button>
        </div>
    </form>
</div>
@endsection
