<?php $__env->startSection('title', 'OFW Form Submissions | PESO Admin'); ?>

<?php
    $pageTitle = 'OFW Requests';
    $pageSubtitle = 'Review OWWA RFA and DMW RFA PDFs submitted by OFW users';
    $pageIcon = 'bi-file-earmark-pdf';

    $filters = [
        'all'       => 'All Requests',
        'rfa'       => 'OWWA RFA',
        'dmw'       => 'DMW RFA',
        'submitted' => 'Submitted Requests',
        'accepted'  => 'Accepted Requests',
        'rejected'  => 'Rejected Requests',
    ];
?>

<?php $__env->startSection('content'); ?>
<style>
    .ofw-submissions-page { --ofw-ink: #172235; --ofw-muted: #68778b; --ofw-line: #e4e9f0; }
    .ofw-submissions-card { padding: 1.25rem; border: 1px solid var(--ofw-line); border-radius: 8px; background: #fff; }
    .ofw-filter-bar { display: flex; flex-wrap: wrap; gap: .5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--ofw-line); }
    .ofw-filter-link { display: inline-flex; align-items: center; gap: .45rem; min-height: 36px; padding: .35rem .7rem; border: 1px solid var(--ofw-line); border-radius: 6px; color: #43536a; background: #fff; font-size: .82rem; font-weight: 600; text-decoration: none; white-space: nowrap; }
    .ofw-filter-link:hover { border-color: #9ab8e7; color: #174ea6; background: #f7faff; }
    .ofw-filter-link.is-active { color: #174ea6; border-color: #b7cff4; background: #edf4ff; }
    .ofw-filter-count { display: inline-grid; place-items: center; min-width: 21px; height: 21px; padding: 0 .3rem; border-radius: 4px; background: #e5eaf1; color: #43536a; font-size: .72rem; }
    .ofw-filter-link.is-active .ofw-filter-count { background: #d7e6ff; color: #174ea6; }
    .ofw-table-wrap { overflow-x: auto; }
    .ofw-table { min-width: 960px; margin: 0; color: var(--ofw-ink); }
    .ofw-table thead th { padding: .8rem .75rem; border-bottom: 1px solid var(--ofw-line); background: #f7f9fc; color: var(--ofw-muted); font-size: .72rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
    .ofw-table tbody td { padding: .85rem .75rem; border-color: #edf0f4; vertical-align: middle; font-size: .86rem; }
    .ofw-table tbody tr:last-child td { border-bottom: 0; }
    .ofw-person-name { font-weight: 700; color: var(--ofw-ink); }
    .ofw-form-badge, .ofw-status-badge { display: inline-flex; align-items: center; gap: .35rem; padding: .32rem .55rem; border-radius: 5px; font-size: .74rem; font-weight: 700; white-space: nowrap; }
    .ofw-form-badge { color: #275591; background: #edf4ff; }
    .ofw-status-badge.is-submitted { color: #8a5a00; background: #fff5d9; }
    .ofw-status-badge.is-accepted { color: #167347; background: #e6f6ed; }
    .ofw-status-badge.is-rejected { color: #a33131; background: #fdecec; }
    .ofw-filename { display: block; max-width: 190px; overflow: hidden; color: #43536a; text-overflow: ellipsis; white-space: nowrap; }
    .ofw-date { color: #43536a; white-space: nowrap; }
    .ofw-actions { display: flex; align-items: center; justify-content: flex-end; gap: .4rem; white-space: nowrap; }
    .ofw-action-btn { min-height: 32px; padding: .3rem .55rem; font-size: .75rem; font-weight: 600; }
    .ofw-action-btn i { font-size: .82rem; }
    .ofw-empty { padding: 3rem 1rem !important; color: var(--ofw-muted); text-align: center; }
    .ofw-empty i { display: block; margin-bottom: .65rem; color: #9aa8b9; font-size: 1.65rem; }
    @media (max-width: 767.98px) {
        .ofw-submissions-card { padding: .85rem; }
        .ofw-filter-bar { flex-wrap: nowrap; overflow-x: auto; margin: 0 -.15rem; padding: 0 .15rem 1rem; }
        .ofw-filter-link { flex: 0 0 auto; }
    }
</style>
<div class="admin-dashboard ofw-submissions-page">
    <div class="dashboard-card ofw-submissions-card">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <nav class="ofw-filter-bar mb-3" aria-label="Filter OFW submissions">
            <?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filterKey => $filterLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('admin.ofw-submissions', ['filter' => $filterKey])); ?>"
                   class="ofw-filter-link <?php echo e($filter === $filterKey ? 'is-active' : ''); ?>" <?php if($filter === $filterKey): ?> aria-current="page" <?php endif; ?>>
                    <?php echo e($filterLabel); ?>

                    <span class="ofw-filter-count"><?php echo e($ofwStats[$filterKey] ?? 0); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        <?php if($submissions->count() > 0): ?>
            <div class="ofw-table-wrap">
                <table class="table ofw-table align-middle">
                    <thead>
                        <tr>
                            <th>Submitted By</th>
                            <th>Form Type</th>
                            <th>Status</th>
                            <th>File Name</th>
                            <th>Submitted At</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $submissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><span class="ofw-person-name"><?php echo e($submission->user?->name ?? 'Unknown User'); ?></span></td>
                                <td>
                                    <span class="ofw-form-badge">
                                        <i class="bi bi-file-earmark-text"></i>
                                        <?php echo e($submission->form_type === 'rfa' ? 'OWWA RFA' : 'DMW RFA'); ?>

                                    </span>
                                </td>
                                <td>
                                    <span class="ofw-status-badge <?php echo e($submission->status === 'accepted' ? 'is-accepted' : ($submission->status === 'rejected' ? 'is-rejected' : 'is-submitted')); ?>">
                                        <?php echo e(ucfirst($submission->status ?? 'submitted')); ?>

                                    </span>
                                </td>
                                <td><span class="ofw-filename" title="<?php echo e($submission->pdf_filename); ?>"><?php echo e($submission->pdf_filename); ?></span></td>
                                <td><span class="ofw-date"><?php echo e(optional($submission->created_at)->format('M d, Y h:i A')); ?></span></td>
                                <td class="text-end">
                                    <div class="ofw-actions">
                                        <a href="<?php echo e(route('admin.ofw-submissions.download', $submission)); ?>" title="Download submission"
                                           class="btn btn-sm btn-outline-primary ofw-action-btn">
                                            <i class="bi bi-download me-1"></i>Download
                                        </a>

                                        <?php if($submission->status !== 'accepted' && $submission->status !== 'rejected'): ?>
                                            <form method="POST" action="<?php echo e(route('admin.ofw-submissions.accept', $submission)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" title="Accept submission" class="btn btn-sm btn-success ofw-action-btn">
                                                    <i class="bi bi-check2-circle me-1"></i>Accept
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if($submission->status !== 'rejected' && $submission->status !== 'accepted'): ?>
                                            <form method="POST" action="<?php echo e(route('admin.ofw-submissions.reject', $submission)); ?>"
                                                  onsubmit="return confirm('Reject this OFW request?');">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" title="Reject submission" class="btn btn-sm btn-outline-danger ofw-action-btn">
                                                    <i class="bi bi-x-circle me-1"></i>Reject
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if($submission->status === 'accepted' || $submission->status === 'rejected'): ?>
                                            <form method="POST" action="<?php echo e(route('admin.ofw-submissions.undo', $submission)); ?>"
                                                  onsubmit="return confirm('Undo this action and revert to submitted?');">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" title="Undo decision" class="btn btn-sm btn-outline-secondary ofw-action-btn">
                                                    <i class="bi bi-arrow-counterclockwise me-1"></i>Undo
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <form method="POST" action="<?php echo e(route('admin.ofw-submissions.delete', $submission)); ?>"
                                              onsubmit="return confirm('Delete this submission? This cannot be undone.');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" title="Delete submission" class="btn btn-sm btn-outline-danger ofw-action-btn">
                                                <i class="bi bi-trash me-1"></i>Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <?php echo e($submissions->links('pagination::bootstrap-5')); ?>

            </div>
        <?php else: ?>
            <div class="ofw-empty"><i class="bi bi-inbox"></i>No OFW DMW/RFA submissions yet.</div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin-dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\PesoJobPortal\PESOJOBPORTAL\resources\views\admin\ofw-submissions.blade.php ENDPATH**/ ?>