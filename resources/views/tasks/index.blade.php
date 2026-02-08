@extends('layouts.app')


@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4">Task Manager</h1>
        <div class="d-flex align-items-center">
            <form method="GET" action="{{ route('tasks.index') }}" class="me-3">
                <select name="project_id" onchange="this.form.submit()" class="form-select">
                    <option value="">All Projects</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </form>

            <a href="{{ route('tasks.create') }}" class="btn btn-primary d-flex align-items-center">
                <span class="me-2">+</span> Create Task
            </a>
        </div>
    </div>

    <div id="task-list" class="row g-3" data-sortable>
        @forelse($tasks as $task)
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card h-100 task-item" data-id="{{ $task->id }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex w-100">
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-1">{{ $task->name }}</h5>
                                @if($task->project)
                                    <h6 class="card-subtitle text-muted mb-2">{{ $task->project->name }}</h6>
                                @endif
                                <p class="card-text text-muted small mb-0">Created {{ $task->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="text-end ms-2">
                                @if($task->priority <= 2)
                                    <span class="badge bg-danger">P{{ $task->priority }}</span>
                                @elseif($task->priority <= 4)
                                    <span class="badge bg-warning text-dark">P{{ $task->priority }}</span>
                                @else
                                    <span class="badge bg-success">P{{ $task->priority }}</span>
                                @endif
                                <div class="mt-2">
                                    <svg class="drag-handle text-muted" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="cursor: move;">
                                        <path d="M4 9h16M4 15h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="mt-auto d-flex justify-content-between align-items-center pt-3">
                            <div>
                                <a href="{{ route('tasks.edit', $task) }}" class="card-link">Edit</a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-0 ms-2">Delete</button>
                                </form>
                            </div>
                            <small class="text-muted">ID: {{ $task->id }}</small>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-4">No tasks found.</div>
        @endforelse
    </div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    const el = document.getElementById('task-list');
    if (el) {
        const sortable = Sortable.create(el, {
            animation: 150,
            handle: '.drag-handle',
            ghostClass: 'opacity-50',
            onEnd: function (evt) {
                let tasks = [];

                document.querySelectorAll('.task-item').forEach((item, index) => {
                    const id = item.getAttribute('data-id');
                    const newPriority = index + 1;
                    tasks.push({ id: id });

                    const badge = item.querySelector('.badge');
                    if (badge) {
                        badge.textContent = 'P' + newPriority;
                        badge.classList.remove('bg-danger', 'bg-warning', 'text-dark', 'bg-success');
                        if (newPriority <= 2) {
                            badge.classList.add('bg-danger');
                        } else if (newPriority <= 4) {
                            badge.classList.add('bg-warning', 'text-dark');
                        } else {
                            badge.classList.add('bg-success');
                        }
                    }
                });

                fetch('{{ route('tasks.reorder') }}', {
                    method: 'PATCH',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ tasks: tasks })
                }).then(async response => {
                    if (!response.ok) {
                        console.error('Reorder failed');
                        const data = await response.json().catch(() => ({}));
                        const message = data.message || 'Unable to save new order.';
                        alert(message);
                        window.location.reload();
                    } else {
                        const toastEl = document.getElementById('reorderToast');
                        if (toastEl) {
                            try {
                                const bsToast = new bootstrap.Toast(toastEl);
                                bsToast.show();
                            } catch (e) {
                                console.log('Toast show error', e);
                            }
                        }
                    }
                }).catch(error => {
                    console.error('Error:', error);
                    alert('Network error while saving order. Reloading.');
                    window.location.reload();
                });
            }
        });
    }
</script>

<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
    <div id="reorderToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">Order saved</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
@endsection
