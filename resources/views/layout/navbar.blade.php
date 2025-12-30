   <nav class="navbar navbar-expand-lg navbar-light shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand" href="{{ route('tasks.index') }}">
                Task Manager
            </a>

            <div class="ms-auto">
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-dark btn-sm me-2">
                    All Tasks
                </a>
                <a href="{{ route('tasks.create') }}" class="btn btn-dark btn-sm">
                    + Add Task
                </a>
            </div>
        </div>
    </nav>