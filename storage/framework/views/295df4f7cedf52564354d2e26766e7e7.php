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
<?php echo csrf_field(); ?>
<input type="text" name="title" class="form-control" placeholder="Enter task title..." required>
<button type="submit" class="btn text-dark fw-semibold" style="background-color: #BFE3F7;">Add</button>
</form>

<?php if(count($tasks) > 0): ?>
<table class="table table-bordered align-middle">
<thead>
<tr>
<th>Task</th>
<th style="width: 160px;">Actions</th>
</tr>
</thead>
<tbody>
<?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
<td class="<?php echo e($task->is_completed ? 'text-decoration-line-through text-muted' : ''); ?>">
<?php echo e($task->title); ?>

</td>
<td class="d-flex gap-2">
<form action="/tasks/<?php echo e($task->id); ?>" method="POST">
<?php echo csrf_field(); ?>
<?php echo method_field('PUT'); ?>
<button type="submit" class="btn btn-sm <?php echo e($task->is_completed ? 'btn-secondary' : 'btn-success'); ?>">
<?php echo e($task->is_completed ? 'Undo' : 'Done'); ?>

</button>
</form>

<form action="/tasks/<?php echo e($task->id); ?>" method="POST">
<?php echo csrf_field(); ?>
<?php echo method_field('DELETE'); ?>
<button type="submit" class="btn btn-sm btn-danger">Delete</button>
</form>
</td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody>
</table>
<?php else: ?>
<p class="text-center text-muted">No tasks found.</p>
<?php endif; ?>
</div>
</div>
</div>
</body>
</html><?php /**PATH C:\xampp\htdocs\task-tracker\resources\views/tasks/index.blade.php ENDPATH**/ ?>