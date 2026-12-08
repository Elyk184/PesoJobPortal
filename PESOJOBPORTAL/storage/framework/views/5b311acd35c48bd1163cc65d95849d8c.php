<?php $__env->startSection('title', 'Association Profile | Association Portal'); ?>

<?php $__env->startSection('content'); ?>
    <section aria-label="Association profile">
        <div class="dashboard-topbar">
            <div>
                <div class="dashboard-topbar-title">Association Profile</div>
                <div class="dashboard-topbar-subtitle">Account information</div>
            </div>
        </div>
        <div class="dashboard-section-card p-3 p-lg-4">
            <h1 class="h5 fw-bold mb-3">Profile Details</h1>
            <dl class="row mb-3">
                <dt class="col-sm-3 text-muted">Name</dt>
                <dd class="col-sm-9"><?php echo e(auth()->user()->name); ?></dd>
                <dt class="col-sm-3 text-muted">Email</dt>
                <dd class="col-sm-9"><?php echo e(auth()->user()->email); ?></dd>
                <dt class="col-sm-3 text-muted">Account type</dt>
                <dd class="col-sm-9">Association</dd>
            </dl>
            <p class="small text-muted mb-3">Profile editing is not available yet. Contact PESO if these account details need to be updated.</p>
            <a href="<?php echo e(route('contact')); ?>" class="btn btn-outline-primary btn-sm">Contact PESO</a>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\PesoJobPortal\PESOJOBPORTAL\resources\views/dashboard/association/profile.blade.php ENDPATH**/ ?>