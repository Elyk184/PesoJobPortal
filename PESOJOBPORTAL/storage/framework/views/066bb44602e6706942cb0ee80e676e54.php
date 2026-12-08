<section aria-label="Association dashboard">
    <div class="dashboard-topbar">
        <div>
            <div class="dashboard-topbar-title">Association Dashboard</div>
            <div class="dashboard-topbar-subtitle">Your PESO Job Portal account overview</div>
        </div>
        <div class="d-none d-md-block text-end">
            <div class="fw-semibold text-secondary"><?php echo e(auth()->user()->name); ?></div>
            <div class="dashboard-topbar-subtitle">Association account</div>
        </div>
    </div>

    <div class="dashboard-section-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <span class="badge text-bg-success mb-2">Association Portal</span>
                <h1 class="h3 mb-2 fw-bold">Welcome, <?php echo e(auth()->user()->name); ?></h1>
                <p class="mb-0 text-muted">Explore local employment resources and connect with the PESO team through the portal.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo e(route('jobs.index')); ?>" class="btn btn-primary">
                    <i class="bi bi-search me-2" aria-hidden="true"></i>Browse Jobs
                </a>
                <a href="<?php echo e(route('contact')); ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-envelope me-2" aria-hidden="true"></i>Contact PESO
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="dashboard-section-card h-100 p-3 p-lg-4">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-person-vcard me-2 text-primary" aria-hidden="true"></i>Account Details</h2>
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Name</dt>
                    <dd class="col-sm-8"><?php echo e(auth()->user()->name); ?></dd>
                    <dt class="col-sm-4 text-muted">Email</dt>
                    <dd class="col-sm-8"><?php echo e(auth()->user()->email); ?></dd>
                    <dt class="col-sm-4 text-muted">Account type</dt>
                    <dd class="col-sm-8">Association</dd>
                </dl>
                <a href="<?php echo e(route('association.profile')); ?>" class="btn btn-outline-primary btn-sm mt-2">
                    <i class="bi bi-person-lines-fill me-1" aria-hidden="true"></i>View Profile
                </a>
            </div>
        </div>
        <div class="col-12 col-lg-5">
            <div class="dashboard-section-card h-100 p-3 p-lg-4">
                <h2 class="h5 fw-bold mb-2"><i class="bi bi-info-circle me-2 text-primary" aria-hidden="true"></i>Association Services</h2>
                <p class="text-muted mb-3">Review your registration information and track requests submitted to PESO.</p>
                <a href="<?php echo e(route('association.registration-form')); ?>" class="d-flex align-items-center justify-content-between text-decoration-none border-top py-3">
                    <span class="fw-semibold text-body">Registration information</span>
                    <i class="bi bi-arrow-up-right text-primary" aria-hidden="true"></i>
                </a>
                <a href="<?php echo e(route('association.submitted-requests')); ?>" class="d-flex align-items-center justify-content-between text-decoration-none border-top pt-3">
                    <span class="fw-semibold text-body">Submitted requests</span>
                    <i class="bi bi-arrow-up-right text-primary" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>
<?php /**PATH C:\xampp\htdocs\PesoJobPortal\PESOJOBPORTAL\resources\views/dashboard/association/dashboard.blade.php ENDPATH**/ ?>