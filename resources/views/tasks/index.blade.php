<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Task Tracker</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 650px;">
<div class="card">
<div class="card-header text-dark text-center" style="background-color: #BFE3F7;">
<h4>Student Task Tracker</h4>
</div>
<div class="card-body">
<form action="/tasks" method="POST" class="d-flex gap-2 mb-4">
@csrf
<input type="text" name="title" class="form-control" placeholder="Enter task title..." required>
<button type="submit" class="btn text-dark fw-semibold" style="background-color: #BFE3F7;">Add</button>
</form>

@if(count($tasks) > 0)
<table class="table table-bordered align-middle">
<thead>
<tr>
<th>Task</th>
<th style="width: 160px;">Actions</th>
</tr>
</thead>
<tbody>
@foreach($tasks as $task)
<tr>
<td class="{{ $task->is_completed ? 'text-decoration-line-through text-muted' : '' }}">
{{ $task->title }}
</td>
<td class="d-flex gap-2">
<form action="/tasks/{{ $task->id }}" method="POST">
@csrf
@method('PUT')
<button type="submit" class="btn btn-sm {{ $task->is_completed ? 'btn-secondary' : 'btn-success' }}">
{{ $task->is_completed ? 'Undo' : 'Done' }}
</button>
</form>

<form action="/tasks/{{ $task->id }}" method="POST">
@csrf
@method('DELETE')
<button type="submit" class="btn btn-sm btn-danger">Delete</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>
@else
<p class="text-center text-muted">No tasks found.</p>
@endif
</div>
</div>
</div>
</body>
</html>