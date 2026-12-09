<?php $__env->startSection('title', 'OFW RFA Submissions | PESO Admin'); ?>

<?php
    $pageTitle = 'OFW RFA Submissions';
    $pageSubtitle = 'Review requests submitted by overseas Filipino workers';
    $pageIcon = 'bi-file-earmark-text';
?>

<?php $__env->startSection('content'); ?>
<style>
    .ofw-rfa-page { --ofw-rfa-line: #e3e9f0; --ofw-rfa-muted: #68778b; --ofw-rfa-ink: #172235; }
    .ofw-rfa-card { padding: 1.25rem; border: 1px solid var(--ofw-rfa-line); border-radius: 8px; background: #fff; }
    .ofw-rfa-summary { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; }
    .ofw-rfa-summary p { margin: .25rem 0 0; color: var(--ofw-rfa-muted); font-size: .86rem; }
    .ofw-rfa-count { display: inline-flex; align-items: center; gap: .45rem; padding: .45rem .7rem; border: 1px solid var(--ofw-rfa-line); border-radius: 6px; color: #43536a; background: #f8fafc; font-size: .8rem; font-weight: 700; white-space: nowrap; }
    .ofw-rfa-table-wrap { overflow-x: auto; border: 1px solid var(--ofw-rfa-line); border-radius: 6px; }
    .ofw-rfa-table { min-width: 680px; margin: 0; color: var(--ofw-rfa-ink); }
    .ofw-rfa-table thead th { padding: .8rem .85rem; border-bottom: 1px solid var(--ofw-rfa-line); background: #f7f9fc; color: var(--ofw-rfa-muted); font-size: .72rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
    .ofw-rfa-table tbody td { padding: .85rem; border-color: #edf0f4; vertical-align: middle; font-size: .86rem; }
    .ofw-rfa-table tbody tr:last-child td { border-bottom: 0; }
    .ofw-rfa-ticket { color: #275591; font-weight: 700; }
    .ofw-rfa-user { display: flex; align-items: center; gap: .65rem; min-width: 180px; }
    .ofw-rfa-avatar { display: grid; flex: 0 0 34px; place-items: center; width: 34px; height: 34px; border-radius: 6px; color: #275591; background: #edf4ff; font-weight: 700; }
    .ofw-rfa-user-name { color: var(--ofw-rfa-ink); font-weight: 700; }
    .ofw-rfa-date { color: #43536a; white-space: nowrap; }
    .ofw-rfa-status { display: inline-flex; align-items: center; gap: .35rem; padding: .32rem .55rem; border-radius: 5px; color: #8a5a00; background: #fff5d9; font-size: .74rem; font-weight: 700; white-space: nowrap; }
    .ofw-rfa-review { min-width: 80px; font-weight: 600; }
    .ofw-rfa-empty { padding: 3rem 1rem !important; color: var(--ofw-rfa-muted); text-align: center; }
    .ofw-rfa-empty i { display: block; margin-bottom: .65rem; color: #9aa8b9; font-size: 1.65rem; }
    .ofw-rfa-pagination { display: flex; justify-content: flex-end; margin-top: 1rem; }
    @media (max-width: 575.98px) {
        .ofw-rfa-card { padding: .85rem; }
        .ofw-rfa-summary { align-items: flex-start; flex-direction: column; }
        .ofw-rfa-count { align-self: stretch; justify-content: center; }
    }
</style>
<div class="admin-dashboard">
    <div class="dashboard-card ofw-rfa-card ofw-rfa-page">
        <div class="ofw-rfa-summary">
            <div>
                <h2 class="h5 fw-bold mb-0">Submitted Requests</h2>
                <p>Review OFW assistance requests and attached documents.</p>
            </div>
            <span class="ofw-rfa-count"><i class="bi bi-inbox"></i><?php echo e($submissions->total()); ?> total</span>
        </div>
        <div class="ofw-rfa-table-wrap">
            <table class="table table-hover ofw-rfa-table align-middle">
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Submitted By</th>
                        <th>Request Date</th>
                        <th>Status</th>
                        <th class="text-end">Review</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $submissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="ofw-rfa-ticket"><?php echo e($submission->e_cares_ticket_number ?: 'Not provided'); ?></span></td>
                            <td>
                                <div class="ofw-rfa-user">
                                    <span class="ofw-rfa-avatar"><?php echo e(strtoupper(substr($submission->user?->name ?? '?', 0, 1))); ?></span>
                                    <span class="ofw-rfa-user-name"><?php echo e($submission->user?->name ?? 'Account deleted'); ?></span>
                                </div>
                            </td>
                            <td><span class="ofw-rfa-date"><?php echo e($submission->created_at->format('M d, Y h:i A')); ?></span></td>
                            <td><span class="ofw-rfa-status"><i class="bi bi-hourglass-split"></i><?php echo e(ucfirst($submission->status)); ?></span></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary ofw-rfa-review" href="<?php echo e(route('admin.ofw-rfa-submissions.show', $submission)); ?>">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="ofw-rfa-empty"><i class="bi bi-inbox"></i>No OFW RFA submissions yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="ofw-rfa-pagination"><?php echo e($submissions->links('pagination::bootstrap-5')); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin-dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\PesoJobPortal\PESOJOBPORTAL\resources\views\admin\ofw-rfa-submissions\index.blade.php ENDPATH**/ ?>