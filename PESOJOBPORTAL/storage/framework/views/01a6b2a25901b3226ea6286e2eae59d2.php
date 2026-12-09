<?php $__env->startSection('title', 'Submitted Requests'); ?>

<?php $__env->startSection('dashboard-mobile-brand'); ?>
    <div class="dashboard-mobile-brand">
        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="PESO Logo">
        <span>OFW Portal</span>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('dashboard-sidebar'); ?>
    <?php echo $__env->make('dashboard.partials.ofw-nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<section class="dashboard-section-card p-4">
    <h1 class="h4 fw-bold mb-2">Submitted Requests</h1>
    <p class="text-muted mb-4">Track the status of your OWWA RFA submissions.</p>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if($submittedRequests->count() > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Ticket Number</th>
                        <th>Request</th>
                        <th>Status</th>
                        <th>Submitted At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $submittedRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($submission->e_cares_ticket_number ?: 'Not provided'); ?></td>
                            <td>OWWA Request for Assistance</td>
                            <td>
                                <span class="badge <?php echo e($submission->status === 'accepted' ? 'text-bg-success' : 'text-bg-warning text-dark'); ?>">
                                    <?php echo e(ucfirst($submission->status ?? 'submitted')); ?>

                                </span>
                            </td>
                            <td><?php echo e(optional($submission->created_at)->format('M d, Y h:i A')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <?php echo e($submittedRequests->links('pagination::bootstrap-5')); ?>

        </div>
    <?php else: ?>
        <div class="alert alert-info mb-0">You have no submitted OWWA RFA requests yet.</div>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\PesoJobPortal\PESOJOBPORTAL\resources\views/ofw/submitted-request.blade.php ENDPATH**/ ?>