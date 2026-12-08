<?php $__env->startSection('title', 'Accepted Requests | Association Portal'); ?>

<?php $__env->startSection('content'); ?>
    <section aria-label="Accepted association requests">
        <div class="dashboard-topbar">
            <div>
                <div class="dashboard-topbar-title">Accepted Requests</div>
                <div class="dashboard-topbar-subtitle">Requests accepted for processing by PESO</div>
            </div>
        </div>
        <div class="dashboard-section-card p-4">
            <div class="d-flex align-items-start gap-3">
                <i class="bi bi-inbox text-primary fs-3" aria-hidden="true"></i>
                <div>
                    <h1 class="h5 fw-bold">No accepted requests to show</h1>
                    <p class="text-muted mb-3">Accepted Association requests will appear here when request tracking is available.</p>
                    <a href="<?php echo e(route('association.dashboard')); ?>" class="btn btn-outline-primary btn-sm">Back to dashboard</a>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\PesoJobPortal\PESOJOBPORTAL\resources\views/dashboard/association/accepted-requests.blade.php ENDPATH**/ ?>