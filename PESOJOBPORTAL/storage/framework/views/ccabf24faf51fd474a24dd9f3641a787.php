<?php $__env->startSection('title', 'Review OFW RFA Submission | PESO Admin'); ?>

<?php
    $pageTitle = 'Review OFW RFA Submission';
    $pageSubtitle = 'Submitted by '.($submission->user?->name ?? 'Account deleted');
    $pageIcon = 'bi-file-earmark-text';
?>

<?php $__env->startSection('content'); ?>
<div class="admin-dashboard">
    <div class="dashboard-card p-4">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="text-muted">Ticket Number</div>
                <h2 class="h5 mb-0"><?php echo e($submission->e_cares_ticket_number ?: 'Not provided'); ?></h2>
            </div>
            <span class="badge text-bg-warning"><?php echo e(ucfirst($submission->status)); ?></span>
        </div>

        <dl class="row">
            <?php $__currentLoopData = $submission->form_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(in_array($key, ['contract', 'passport'], true)) continue; ?>
                <dt class="col-sm-4 text-capitalize"><?php echo e(str_replace('_', ' ', $key)); ?></dt>
                <dd class="col-sm-8"><?php echo e(is_array($value) ? implode(', ', $value) : ($value ?: 'Not provided')); ?></dd>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </dl>

        <h2 class="h6 fw-bold mt-4">Attachments</h2>
        <div class="d-flex flex-wrap gap-2">
            <?php $__empty_1 = true; $__currentLoopData = $submission->documents ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('admin.ofw-rfa-submissions.document', [$submission, $key])); ?>">
                    <i class="bi bi-download me-1"></i><?php echo e($key === 'contract' ? 'Employment Contract' : 'Passport'); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <span class="text-muted">No documents attached.</span>
            <?php endif; ?>
        </div>

        <a class="btn btn-outline-secondary mt-4" href="<?php echo e(route('admin.ofw-rfa-submissions')); ?>">
            <i class="bi bi-arrow-left me-1"></i>Back to submissions
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin-dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\PesoJobPortal\PESOJOBPORTAL\resources\views/admin/ofw-rfa-submissions/show.blade.php ENDPATH**/ ?>