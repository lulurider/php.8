<?php $__env->startSection('title','Create Employee'); ?>

<?php $__env->startSection('content'); ?>
<div class="toolbar">
    <div>
        <strong>Create Employee</strong><div class="muted">Add a new record</div>
    </div>
    <a class="btn" href="index.php">Back</a>
</div>

<form class="grid" action="index.php?action=store" method="post">
    <div class="row">
        <label>Name</label>
        <input name="name" placeholder="Name" required/>
    </div>
    <div class="row">
        <label>Job Title</label>
        <input name="title" placeholder="Job Title" required/>
    </div>
    <div class="row">
        <label>Skills (comma separated)</label>
        <input name="skills" placeholder="e.g. PHP, MySQL, Laravel" required/>
    </div>
    <div>
        <button class="btn btn-success" type="submit">Save</button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/weeks/app/views/employee/create.blade.php ENDPATH**/ ?>