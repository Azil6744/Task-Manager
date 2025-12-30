@extends('layout.app')

@section('title', 'My Tasks')

@section('content')
    <h3 class="mb-4">My Tasks</h3>

    <div class="row g-3">

        @forelse($tasks as $task)

            {{-- I use AI to update status badge dynamically --}}
            @php
                $statusClass = match ($task->task_status) {
                    'To-do' => 'badge-To-do',
                    'Later' => 'badge-Later',
                    'Inprogress' => 'badge-Inprogress',
                    'Complete' => 'badge-Complete',
                    default => 'badge-secondary',
                };
            @endphp
            <div class="col-md-4">
                <div class="card task-card shadow-sm p-3 task-item" data-title="{{ $task->title }}" data-description="{{ $task->description }}" data-status="{{ $task->task_status }}" data-due="{{ $task->due_date }}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title mb-0">{{ $task->title }}</h5>
                        <div class="dropdown">
                            <button class="btn btn-sm {{ $statusClass }} dropdown-toggle no-modal" type="button" id="statusDropdown{{ $task->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ ucfirst($task->task_status) }}
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="statusDropdown{{ $task->id }}">
                                @foreach (['To-do', 'Later', 'Inprogress', 'Complete'] as $status)
                                    <li>
                                        <a href="#" class="dropdown-item change-status no-modal" data-task-id="{{ $task->id }}" data-status="{{ $status }}">
                                            {{ $status }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <p class="card-text text-muted">{{ $task->description }}</p>
                    <p class="text-end text-secondary small mb-2">Due: {{ $task->due_date }}</p>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary no-modal">Edit</a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline ">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger no-modal" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>

        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    No tasks found. <a href="{{ route('tasks.create') }}">Create your first task</a>.
                </div>
            </div>
        @endforelse
            <div class="modal fade" id="taskModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalTitle"></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Description:</strong> <span id="modalDescription"></span></p>
                            <p><strong>Status:</strong> <span id="modalStatus"></span></p>
                            <p><strong>Due Date:</strong> <span id="modalDueDate"></span></p>
                        </div>
                    </div>
                </div>
            </div>
    </div>
@endsection
