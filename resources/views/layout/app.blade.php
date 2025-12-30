<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Task Manager')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #7aa9d8;
            /* subtle gradient feel */
            color: #212529;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border: none;
            border-radius: 10px;
            background: #dfdddd
        }

        .modal {
            border-radius: 10px;
        }

        .modal-header {
            background: #dfdddd;
            border: 1px solid #bdb9b9;
        }

        .modal-body {
            background: #dfdddd
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 1.4rem;
        }

        .navbar {
            border-bottom: 1px solid #6394c5;
            background: #7aa9d8;
        }

        .btn-dark {
            background: linear-gradient(45deg, #343a40, #495057);
            border: none;
        }

        .btn-dark:hover {
            background: linear-gradient(45deg, #495057, #343a40);
        }

        .task-card {
            border-radius: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .task-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
        }

        .badge-To-do {
            background-color: #ffc107;
            /* Bootstrap warning color */
            color: #212529;
        }

        .badge-Later {
            background-color: #0d6efd;
            /* Bootstrap primary */
            color: #fff;
        }

        .badge-Inprogress {
            background-color: #0dcaf0;
            /* Bootstrap info */
            color: #212529;
        }

        .badge-Complete {
            background-color: #198754;
            /* Bootstrap success */
            color: #fff;
        }

        footer {
            background: #7aa9d8;
            border-top: 1px solid #6394c5;
        }
    </style>
</head>

<body>
    @include('layout.navbar')
    <main class="container my-5">
        @yield('content')
    </main>
    @include('layout.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.task-item').forEach(card => {
                card.addEventListener('click', function(e) {
                    if (e.target.closest('.no-modal')) {
                        return;
                    }
                    document.getElementById('modalTitle').innerText = this.dataset.title;
                    document.getElementById('modalDescription').innerText = this.dataset.description;
                    document.getElementById('modalStatus').innerText = this.dataset.status;
                    document.getElementById('modalDueDate').innerText = this.dataset.due;

                    let modal = new bootstrap.Modal(document.getElementById('taskModal'));
                    modal.show();
                });
            });
            const token = '{{ csrf_token() }}';

            document.querySelectorAll('.change-status').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const taskId = this.dataset.taskId;
                    const status = this.dataset.status;

                    const url = '{{ route('tasks.updateStatus', ':id') }}'.replace(':id', taskId);
                    fetch(url, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                task_status: status
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                // Update the badge text and class
                                const btn = document.getElementById(`statusDropdown${taskId}`);
                                btn.textContent = status;

                                // remove previous classes
                                btn.classList.remove('badge-To-do', 'badge-Later', 'badge-Inprogress', 'badge-Complete');

                                // add new class
                                let newClass = '';
                                switch (status) {
                                    case 'To-do':
                                        newClass = 'badge-To-do';
                                        break;
                                    case 'Later':
                                        newClass = 'badge-Later';
                                        break;
                                    case 'Inprogress':
                                        newClass = 'badge-Inprogress';
                                        break;
                                    case 'Complete':
                                        newClass = 'badge-Complete';
                                        break;
                                }
                                btn.classList.add(newClass);
                            }
                        })
                        .catch(err => console.error(err));
                });
            });
        });
    </script>

</body>

</html>
