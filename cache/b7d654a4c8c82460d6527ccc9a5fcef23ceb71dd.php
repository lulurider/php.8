<?php $__env->startSection('title','Employee Database'); ?>

<?php $__env->startSection('content'); ?>
<div class="toolbar">
    <div>
        <strong>Employee Database</strong><div class="muted">CRUD with MVC + Blade</div>
    </div>
    <a class="btn btn-success" href="index.php?action=create">+ Add Employee</a>
</div>

<?php if(!empty($error)): ?>
    <div style="margin:12px 0;padding:10px;border:1px solid #f5c2c7;background:#f8d7da;color:#842029;">
        <strong>Database not ready:</strong>
        <div style="margin-top:6px;">
            It looks like the <code>employees</code> table is missing. Import/run <code>setup.sql</code> in your database
            (and confirm <code>db.php</code> is pointing to the correct DB).
        </div>
        <div style="margin-top:6px;font-size:12px;opacity:.9;">
            Details: <?php echo e($error); ?>

        </div>
    </div>
<?php endif; ?>

<ul>
<?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <li class="employee">
        <div class="employee-head">
            <div>
                <strong><?php echo e($e['name']); ?></strong>
                <span class="muted">— <?php echo e($e['title']); ?></span>
            </div>
            <div class="employee-actions">
                <a class="btn btn-primary" href="index.php?action=edit&id=<?php echo e($e['id']); ?>">Edit</a>
                <a class="btn btn-danger" href="index.php?action=delete&id=<?php echo e($e['id']); ?>" onclick="return confirm('Delete this employee?')">Delete</a>
            </div>
        </div>
        <div class="muted" style="margin-top:8px;">Skills:</div>
        <ul>
            <?php $__currentLoopData = explode(',', $e['skills']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e(trim($skill)); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </li>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/weeks/app/views/employee/index.blade.php ENDPATH**/ ?>