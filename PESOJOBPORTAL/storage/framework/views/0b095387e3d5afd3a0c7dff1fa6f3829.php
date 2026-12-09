<?php $__env->startSection('title', 'OFW Form Submissions | PESO Admin'); ?>

<?php
    $pageTitle = 'OFW Requests';
    $pageSubtitle = 'Review OWWA RFA submissions and attached documents';
    $pageIcon = 'bi-file-earmark-text';

    $filters = [
        'all' => 'All Requests',
        'submitted' => 'Submitted Requests',
        'accepted' => 'Accepted Requests',
        'rejected' => 'Rejected Requests',
    ];
?>

<?php $__env->startSection('content'); ?>
<style>
    .ofw-requests { --line:#dce4ef; --muted:#718096; --ink:#18263a; }
    .ofw-flash { margin-bottom:.8rem; padding:.65rem .8rem; border:1px solid #b8dfc9; border-radius:5px; color:#246044; background:#eaf7ef; font-size:.82rem; }
    .ofw-request-card { padding:1rem; border:1px solid var(--line); border-radius:7px; background:#fff; }
    .ofw-summary { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.65rem; margin-bottom:1rem; }
    .ofw-summary-item { display:flex; align-items:center; gap:.65rem; min-width:0; padding:.7rem .8rem; border:1px solid var(--line); border-radius:6px; background:#fff; }
    .ofw-summary-icon { display:grid; flex:0 0 34px; place-items:center; width:34px; height:34px; border-radius:5px; color:#1b65c9; background:#edf4ff; font-size:1rem; }
    .ofw-summary-item.pending .ofw-summary-icon { color:#936600; background:#fff5d8; }
    .ofw-summary-item.accepted .ofw-summary-icon { color:#167347; background:#e6f6ed; }
    .ofw-summary-item.rejected .ofw-summary-icon { color:#a33131; background:#fdecec; }
    .ofw-summary-value { color:var(--ink); font-size:1.05rem; font-weight:750; line-height:1.15; font-variant-numeric:tabular-nums; }
    .ofw-summary-label { margin-top:.15rem; color:var(--muted); font-size:.7rem; }
    .ofw-list-toolbar { display:flex; align-items:center; justify-content:space-between; gap:1rem; margin-bottom:.7rem; }
    .ofw-filters { display:flex; flex-wrap:wrap; gap:.35rem; }
    .ofw-filter { display:inline-flex; align-items:center; gap:.4rem; min-height:33px; padding:.32rem .55rem; border:1px solid #cddbf1; border-radius:5px; color:#35639d; background:#f7faff; font-size:.75rem; font-weight:650; text-decoration:none; white-space:nowrap; }
    .ofw-filter:hover,.ofw-filter.active { border-color:#2369d8; color:#fff; background:#1769e8; }
    .ofw-filter-count { display:inline-grid; place-items:center; min-width:19px; height:19px; padding:0 .25rem; border-radius:4px; color:#fff; background:#1769e8; font-size:.67rem; }
    .ofw-filter.active .ofw-filter-count,.ofw-filter:hover .ofw-filter-count { color:#1769e8; background:#fff; }
    .ofw-search { display:flex; flex:0 1 270px; min-width:190px; }
    .ofw-search .form-control,.ofw-search .btn { min-height:34px; font-size:.78rem; }
    .ofw-table-wrap { overflow-x:auto; border:1px solid var(--line); border-radius:5px; }
    .ofw-table { min-width:820px; margin:0; color:var(--ink); }
    .ofw-table thead th { padding:.62rem .68rem; border-bottom:1px solid #dfe6ef; color:#35445a; background:#f7f9fc; font-size:.7rem; font-weight:750; white-space:nowrap; }
    .ofw-table tbody td { padding:.58rem .68rem; border-color:#edf0f4; vertical-align:middle; font-size:.78rem; }
    .ofw-table tbody tr:hover { background:#f8fbff; }
    .ofw-name { color:var(--ink); font-weight:650; white-space:nowrap; }
    .ofw-type,.ofw-status { display:inline-flex; align-items:center; gap:.3rem; padding:.24rem .42rem; border-radius:4px; font-size:.68rem; font-weight:700; white-space:nowrap; }
    .ofw-type { color:#275591; background:#edf4ff; }
    .ofw-status.submitted { color:#795300; background:#ffecad; }
    .ofw-status.accepted { color:#12663b; background:#d7f3e2; }
    .ofw-status.rejected { color:#a42e35; background:#fde0e2; }
    .ofw-files,.ofw-date { color:#506078; white-space:nowrap; }
    .ofw-actions { display:flex; align-items:center; justify-content:flex-end; gap:.28rem; white-space:nowrap; }
    .ofw-actions form { display:inline-flex; margin:0; }
    .ofw-action-btn { display:inline-grid; place-items:center; width:31px; height:30px; padding:0; border-radius:5px; font-size:.8rem; }
    .ofw-action-btn i { line-height:1; }
    .ofw-empty { padding:2.5rem 1rem !important; color:var(--muted); text-align:center; font-size:.84rem; }
    .ofw-empty i { display:block; margin-bottom:.5rem; font-size:1.35rem; }
    .ofw-pagination { display:flex; justify-content:flex-end; margin-top:.75rem; }
    .ofw-pagination .pagination { margin-bottom:0; }
    @media(max-width:767.98px) { .ofw-summary { grid-template-columns:repeat(2,minmax(0,1fr)); } .ofw-list-toolbar { align-items:stretch; flex-direction:column; } .ofw-search { flex:1 1 auto; min-width:0; } }
    @media(max-width:575.98px) { .ofw-request-card { padding:.7rem; } .ofw-summary-item { padding:.55rem; } .ofw-summary-icon { flex-basis:30px; width:30px; height:30px; } .ofw-summary-value { font-size:.95rem; } .ofw-filters { flex-wrap:nowrap; overflow-x:auto; padding-bottom:.2rem; } .ofw-filter { flex:0 0 auto; } }
</style>
<div class="admin-dashboard ofw-requests">
    <div class="dashboard-card ofw-request-card">
        <?php if(session('success')): ?>
            <div class="ofw-flash" role="status"><i class="bi bi-check-circle me-1"></i><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('status')): ?>
            <div class="ofw-flash" role="status"><i class="bi bi-check-circle me-1"></i><?php echo e(session('status')); ?></div>
        <?php endif; ?>

        <section class="ofw-summary" aria-label="Request totals">
            <div class="ofw-summary-item"><span class="ofw-summary-icon"><i class="bi bi-inbox"></i></span><div><div class="ofw-summary-value"><?php echo e($ofwStats['all'] ?? 0); ?></div><div class="ofw-summary-label">All requests</div></div></div>
            <div class="ofw-summary-item pending"><span class="ofw-summary-icon"><i class="bi bi-hourglass-split"></i></span><div><div class="ofw-summary-value"><?php echo e($ofwStats['submitted'] ?? 0); ?></div><div class="ofw-summary-label">Awaiting review</div></div></div>
            <div class="ofw-summary-item accepted"><span class="ofw-summary-icon"><i class="bi bi-check-circle"></i></span><div><div class="ofw-summary-value"><?php echo e($ofwStats['accepted'] ?? 0); ?></div><div class="ofw-summary-label">Accepted</div></div></div>
            <div class="ofw-summary-item rejected"><span class="ofw-summary-icon"><i class="bi bi-x-circle"></i></span><div><div class="ofw-summary-value"><?php echo e($ofwStats['rejected'] ?? 0); ?></div><div class="ofw-summary-label">Rejected</div></div></div>
        </section>

        <div class="ofw-list-toolbar">
        <nav class="ofw-filters" aria-label="Filter OFW requests">
            <?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filterKey => $filterLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('admin.ofw-rfa-submissions', ['filter' => $filterKey, 'search' => $search ?: null])); ?>"
                   class="ofw-filter <?php echo e($filter === $filterKey ? 'active' : ''); ?>" <?php if($filter === $filterKey): ?> aria-current="page" <?php endif; ?>>
                    <?php echo e($filterLabel); ?> <span class="ofw-filter-count"><?php echo e($ofwStats[$filterKey] ?? 0); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>
        <form class="ofw-search" method="GET" action="<?php echo e(route('admin.ofw-rfa-submissions')); ?>" role="search">
            <input type="hidden" name="filter" value="<?php echo e($filter); ?>">
            <input class="form-control" type="search" name="search" value="<?php echo e($search); ?>" placeholder="Search name or ticket" aria-label="Search by submitter or ticket number">
            <button class="btn btn-outline-secondary" type="submit" title="Search"><i class="bi bi-search"></i></button>
            <?php if($search !== ''): ?>
                <a class="btn btn-outline-secondary" href="<?php echo e(route('admin.ofw-rfa-submissions', ['filter' => $filter])); ?>" title="Clear search" aria-label="Clear search"><i class="bi bi-x-lg"></i></a>
            <?php endif; ?>
        </form>
        </div>

        <div class="ofw-table-wrap">
            <table class="table table-hover ofw-table align-middle">
                    <thead>
                        <tr>
                            <th>Submitted By</th>
                            <th>Ticket</th>
                            <th>Form Type</th>
                            <th>Status</th>
                            <th>Files</th>
                            <th>Submitted At</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $submissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php ($status = strtolower($submission->status ?? 'submitted')); ?>
                            <tr>
                                <td><span class="ofw-name"><?php echo e($submission->user?->name ?? 'Unknown User'); ?></span></td>
                                <td><?php echo e($submission->e_cares_ticket_number ?: 'Not provided'); ?></td>
                                <td><span class="ofw-type">OWWA RFA</span></td>
                                <td><span class="ofw-status <?php echo e(in_array($status, ['submitted', 'accepted', 'rejected'], true) ? $status : 'submitted'); ?>"><?php echo e(ucfirst($status)); ?></span></td>
                                <td><span class="ofw-files"><i class="bi bi-paperclip me-1"></i><?php echo e(count($submission->documents ?? [])); ?> attached</span></td>
                                <td><span class="ofw-date"><?php echo e(optional($submission->created_at)->format('M d, Y h:i A')); ?></span></td>
                                <td>
                                    <div class="ofw-actions">
                                        <a class="btn btn-sm btn-outline-primary ofw-action-btn" href="<?php echo e(route('admin.ofw-rfa-submissions.download', $submission)); ?>" title="Download request PDF" aria-label="Download request PDF"><i class="bi bi-download"></i></a>
                                        <?php if($status === 'submitted'): ?>
                                            <form method="POST" action="<?php echo e(route('admin.ofw-rfa-submissions.status', $submission)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="status" value="accepted">
                                                <input type="hidden" name="filter" value="<?php echo e($filter); ?>">
                                                <input type="hidden" name="search" value="<?php echo e($search); ?>">
                                                <button class="btn btn-sm btn-success ofw-action-btn" type="submit" title="Accept request" aria-label="Accept request"><i class="bi bi-check-lg"></i></button>
                                            </form>
                                            <form method="POST" action="<?php echo e(route('admin.ofw-rfa-submissions.status', $submission)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="status" value="rejected">
                                                <input type="hidden" name="filter" value="<?php echo e($filter); ?>">
                                                <input type="hidden" name="search" value="<?php echo e($search); ?>">
                                                <button class="btn btn-sm btn-outline-danger ofw-action-btn" type="submit" title="Reject request" aria-label="Reject request"><i class="bi bi-x-lg"></i></button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="POST" action="<?php echo e(route('admin.ofw-rfa-submissions.delete', $submission)); ?>" onsubmit="return confirm('Delete this submission and its attached documents? This cannot be undone.');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <input type="hidden" name="filter" value="<?php echo e($filter); ?>">
                                            <input type="hidden" name="search" value="<?php echo e($search); ?>">
                                            <button class="btn btn-sm btn-outline-danger ofw-action-btn" type="submit" title="Delete request" aria-label="Delete request"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="7" class="ofw-empty"><i class="bi bi-inbox me-1"></i>No OFW requests match these filters.</td></tr>
                        <?php endif; ?>
                    </tbody>
            </table>
        </div>
        <div class="ofw-pagination"><?php echo e($submissions->links('pagination::bootstrap-5')); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin-dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\PesoJobPortal\PESOJOBPORTAL\resources\views\admin\ofw-submissions.blade.php ENDPATH**/ ?>