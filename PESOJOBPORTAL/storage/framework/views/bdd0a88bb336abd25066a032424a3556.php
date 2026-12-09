<?php $__env->startSection('title', 'OFW | Dashboard'); ?>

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
    <section aria-label="OFW dashboard">
        <div class="dashboard-topbar">
            <div>
                <div class="dashboard-topbar-title">Dashboard</div>
                <div class="dashboard-topbar-subtitle">Overview for OWWA Request for Assistance submissions</div>
            </div>

            <div class="d-none d-md-block text-end">
                <div class="fw-semibold text-secondary"><?php echo e($ofwUser->name ?? 'OFW'); ?></div>
                <div class="dashboard-topbar-subtitle">OFW Portal</div>
            </div>
        </div>

        <div class="dashboard-section-card p-3 p-lg-4 mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <h2 class="h4 mb-1 fw-bold">Welcome back, <?php echo e($ofwUser->name ?? 'OFW'); ?>!</h2>
                    <p class="mb-0 text-muted">Review accepted request types, open the OWWA RFA form, and monitor your submitted requests from one dashboard.</p>
                </div>

                <div class="dashboard-highlight" style="min-width: 280px; background: #f7f9fc; color: #314458; border: 1px solid var(--dash-border); box-shadow: none;">
                    <div class="dashboard-highlight-label" style="color: var(--dash-muted);">OFW account info</div>
                    <div class="dashboard-highlight-value" style="color: #23374f;"><?php echo e($profileSummary['name'] ?? $ofwUser->name ?? 'OFW'); ?></div>
                    <div class="dashboard-highlight-note" style="color: var(--dash-muted);">
                        <?php echo e($profileSummary['email'] ?? $ofwUser->email); ?>

                        <?php if(! empty($profileSummary['phone'])): ?>
                            <br><?php echo e($profileSummary['phone']); ?>

                        <?php endif; ?>
                        <?php if(! empty($profileSummary['address'])): ?>
                            <br><?php echo e($profileSummary['address']); ?>

                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="<?php echo e(route('ofw.rfa.form')); ?>" class="btn btn-danger px-3 shadow-sm">
                        <i class="bi bi-file-earmark-plus me-2"></i>Start OWWA RFA
                    </a>
                    <?php if(optional(auth()->user())->role === 'ofw'): ?>
                        <a href="<?php echo e(route('ofw.dmw-builder')); ?>" class="btn btn-outline-primary px-3">
                            <i class="bi bi-journal-text me-2"></i>Open DMW Form
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="dashboard-stat-card p-3 d-flex align-items-center gap-3">
                    <div class="dashboard-stat-icon"><i class="bi bi-inbox"></i></div>
                    <div>
                        <div class="dashboard-stat-number"><?php echo e($requestStats['open'] ?? 0); ?></div>
                        <div class="dashboard-stat-label">Open Requests</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="dashboard-stat-card p-3 d-flex align-items-center gap-3">
                    <div class="dashboard-stat-icon" style="background: rgba(47, 157, 98, 0.12); color: var(--dash-success);"><i class="bi bi-clock-history"></i></div>
                    <div>
                        <div class="dashboard-stat-number"><?php echo e($requestStats['under_review'] ?? 0); ?></div>
                        <div class="dashboard-stat-label">Under Review</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="dashboard-stat-card p-3 d-flex align-items-center gap-3">
                    <div class="dashboard-stat-icon" style="background: rgba(220, 164, 42, 0.12); color: var(--dash-warning);"><i class="bi bi-check2-circle"></i></div>
                    <div>
                        <div class="dashboard-stat-number"><?php echo e($requestStats['resolved'] ?? 0); ?></div>
                        <div class="dashboard-stat-label">Resolved Cases</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-lg-4">
                <div class="dashboard-section-card h-100 p-3 p-lg-4">
                    <div class="d-flex align-items-center justify-content-between gap-3 mb-3 border-bottom pb-3">
                        <h3 class="h5 mb-0 fw-bold"><i class="bi bi-info-circle me-2"></i>Accepted Requests</h3>
                        <span class="badge rounded-pill text-bg-success">Available</span>
                    </div>
                    <p class="text-muted mb-3">
                        View the OFW concerns and details accepted for OWWA Request for Assistance processing.
                    </p>
                    <a href="<?php echo e(route('ofw.accepted-requests')); ?>" class="btn btn-outline-primary w-100">
                        <i class="bi bi-arrow-right me-2"></i>Open Page
                    </a>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="dashboard-section-card h-100 p-3 p-lg-4">
                    <div class="d-flex align-items-center justify-content-between gap-3 mb-3 border-bottom pb-3">
                        <h3 class="h5 mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>OWWA RFA</h3>
                        <span class="badge rounded-pill text-bg-danger">Form</span>
                    </div>
                    <p class="text-muted mb-3">
                        Start a new OWWA assistance request using the official RFA form.
                    </p>
                    <a href="<?php echo e(route('ofw.rfa.form')); ?>" class="btn btn-danger w-100">
                        <i class="bi bi-arrow-right me-2"></i>Open Page
                    </a>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="dashboard-section-card h-100 p-3 p-lg-4">
                    <div class="d-flex align-items-center justify-content-between gap-3 mb-3 border-bottom pb-3">
                        <h3 class="h5 mb-0 fw-bold"><i class="bi bi-journal-text me-2"></i>DMW Form</h3>
                        <span class="badge rounded-pill text-bg-primary">Builder</span>
                    </div>
                    <p class="text-muted mb-3">
                        Prepare a DMW request draft, upload supporting files, and download the completed form.
                    </p>
                    <a href="<?php echo e(route('ofw.dmw-builder')); ?>" class="btn btn-outline-primary w-100">
                        <i class="bi bi-arrow-right me-2"></i>Open Builder
                    </a>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="dashboard-section-card h-100 p-3 p-lg-4">
                    <div class="d-flex align-items-center justify-content-between gap-3 mb-3 border-bottom pb-3">
                        <h3 class="h5 mb-0 fw-bold"><i class="bi bi-list-check me-2"></i>Submitted Requests</h3>
                        <span class="badge rounded-pill text-bg-light text-secondary"><?php echo e(($submittedRequests ?? collect())->count()); ?> recent</span>
                    </div>
                    <p class="text-muted mb-3">
                        Review your latest submitted assistance requests and current processing status.
                    </p>
                    <a href="<?php echo e(route('ofw.submitted-requests')); ?>" class="btn btn-outline-primary w-100">
                        <i class="bi bi-arrow-right me-2"></i>Open Page
                    </a>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="dashboard-section-card h-100 p-3 p-lg-4">
                    <div class="d-flex align-items-center justify-content-between gap-3 mb-3 border-bottom pb-3">
                        <h3 class="h5 mb-0 fw-bold"><i class="bi bi-person-circle me-2"></i>My Profile</h3>
                        <span class="badge rounded-pill text-bg-secondary">Account</span>
                    </div>
                    <p class="text-muted mb-3">
                        Update your personal information, contact details, and employment info.
                    </p>
                    <a href="<?php echo e(route('ofw.profile')); ?>" class="btn btn-outline-primary w-100">
                        <i class="bi bi-arrow-right me-2"></i>Open Profile
                    </a>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\PesoJobPortal\PESOJOBPORTAL\resources\views/ofw/dashboard.blade.php ENDPATH**/ ?>