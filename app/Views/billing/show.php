<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 mb-md-4 animate-fade-in">
    <div>
        <a href="<?= site_url('billing') ?>" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i> Back to History
        </a>
        <div class="d-flex align-items-center gap-2 mt-1">
            <h4 class="fw-bold text-dark mb-0"><?= esc($cycle['cycle_name']) ?></h4>
            <?php if ($cycle['meter_type'] === 'electricity'): ?>
                <span class="badge badge-elec small"><i class="bi bi-lightning-charge-fill me-1"></i>Electricity</span>
            <?php else: ?>
                <span class="badge badge-water small"><i class="bi bi-droplet-fill me-1"></i>Water</span>
            <?php endif; ?>
            <?php if (($cycle['status'] ?? 'completed') === 'pending_readings'): ?>
                <span class="badge bg-warning text-dark small"><i class="bi bi-clock-history me-1"></i>Readings Pending</span>
            <?php endif; ?>
        </div>
        <p class="text-muted small mb-0">
            Statement: <strong><?= date('M d, Y', strtotime($cycle['billing_date'])) ?></strong>
            <?php if (!empty($cycle['due_date'])): ?>
                &bull; Due: <strong><?= date('M d, Y', strtotime($cycle['due_date'])) ?></strong>
            <?php endif; ?>
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2 w-100 w-sm-auto justify-content-start justify-content-sm-end">
        <button class="btn btn-warning text-dark btn-sm rounded-pill px-3 flex-fill flex-sm-grow-0 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#enterReadingsModal">
            <i class="bi bi-pencil-square me-1"></i> <?= ($cycle['status'] ?? 'completed') === 'pending_readings' ? 'Enter Readings' : 'Edit Readings' ?>
        </button>
        <a href="<?= site_url('billing/summary/' . $cycle['id']) ?>" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3 flex-fill flex-sm-grow-0">
            <i class="bi bi-printer me-1"></i> Master Slip
        </a>
        <button class="btn btn-outline-danger btn-sm rounded-pill px-3 flex-fill flex-sm-grow-0" data-bs-toggle="modal" data-bs-target="#deleteCycleModal">
            <i class="bi bi-trash me-1"></i> Delete
        </button>
    </div>
</div>

<?php if (($cycle['status'] ?? 'completed') === 'pending_readings'): ?>
    <div class="alert alert-warning border-0 rounded-4 shadow-sm p-3 p-md-4 mb-4 animate-fade-in">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning text-dark rounded-circle flex-shrink-0 shadow-sm d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.5rem;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-1">Submeter Readings Pending</h5>
                    <p class="text-muted small mb-0">The main utility bill (<strong>₱<?= number_format($cycle['total_amount'], 2) ?></strong>) is saved. Enter the tenant submeter readings to calculate consumption, equal discrepancy, and individual tenant dues.</p>
                </div>
            </div>
            <button type="button" class="btn btn-warning text-dark fw-bold rounded-pill px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#enterReadingsModal">
                <i class="bi bi-pencil-square me-1"></i> Enter Submeter Readings Now
            </button>
        </div>
    </div>
<?php endif; ?>

<!-- 4 Key Stat Cards for Calculation Breakdown -->
<div class="row g-2 g-md-3 mb-3 mb-md-4 animate-fade-in">
    <!-- Total Main Bill Amount -->
    <div class="col-6 col-lg-3">
        <div class="stat-card shadow-sm border-start border-4 border-success">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Total Main Bill</span>
            <h3 class="fw-bold text-dark mb-0">₱<?= number_format($cycle['total_amount'], 2) ?></h3>
            <span class="text-muted small">Utility Provider Total</span>
        </div>
    </div>

    <!-- Main Consumption & Effective Rate -->
    <div class="col-6 col-lg-3">
        <div class="stat-card shadow-sm border-start border-4 border-warning">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Consumption & Rate</span>
            <h4 class="fw-bold text-dark mb-0"><?= number_format($cycle['total_consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?></h4>
            <span class="text-muted small">₱<?= number_format($cycle['effective_rate'], 4) ?> / <?= esc($cycle['meter_unit']) ?></span>
        </div>
    </div>

    <!-- Total Submeters Usage -->
    <div class="col-6 col-lg-3">
        <div class="stat-card shadow-sm border-start border-4 border-info">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Submeters Usage</span>
            <h4 class="fw-bold text-dark mb-0"><?= number_format($cycle['total_submeter_consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?></h4>
            <span class="text-muted small">Across <?= $cycle['submeter_count'] ?> submeter(s)</span>
        </div>
    </div>

    <!-- Equal Discrepancy Allocation -->
    <div class="col-6 col-lg-3">
        <div class="stat-card shadow-sm border-start border-4 border-primary">
            <span class="text-primary small fw-semibold text-uppercase d-block mb-1">Divided Discrepancy</span>
            <h4 class="fw-bold text-primary mb-0">₱<?= number_format($cycle['discrepancy_amount'], 2) ?></h4>
            <span class="text-muted small">
                ₱<?= number_format($cycle['discrepancy_share_per_submeter'], 2) ?> added per submeter
            </span>
        </div>
    </div>
</div>

<!-- Explanatory Box on Discrepancy Calculation -->
<div class="alert alert-primary bg-primary-subtle border-0 rounded-3 shadow-sm p-3 mb-4 animate-fade-in">
    <div class="d-flex align-items-start gap-2">
        <i class="bi bi-info-circle-fill text-primary fs-5 mt-1"></i>
        <div>
            <h6 class="fw-bold text-dark mb-1">Discrepancy Division Explained:</h6>
            <p class="small text-dark mb-0">
                The main meter measured <strong><?= number_format($cycle['total_consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?></strong>, 
                while the submeters recorded a total of <strong><?= number_format($cycle['total_submeter_consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?></strong>.
                The remaining discrepancy of <strong><?= number_format($cycle['discrepancy_consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?></strong> 
                (worth <strong>₱<?= number_format($cycle['discrepancy_amount'], 2) ?></strong>) was 
                <span class="text-decoration-underline fw-bold">divided equally</span> among all <strong><?= $cycle['submeter_count'] ?></strong> submeter(s) 
                (&plus;<strong>₱<?= number_format($cycle['discrepancy_share_per_submeter'], 2) ?></strong> each).
            </p>
        </div>
    </div>
</div>

<!-- Submeter Breakdown Table -->
<div class="card card-custom shadow-sm border-0 mb-4 animate-fade-in">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-table me-2 text-primary"></i>Computed Submeter Allocation Breakdown
            </h6>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 shadow-sm" id="btnOpenBulkPaid">
                <i class="bi bi-check-all me-1"></i> Bulk Payment Update
            </button>
            <span class="badge bg-light text-dark border">
                Total Submeters: <?= count($items) ?>
            </span>
        </div>
    </div>

    <div class="card-body p-0">
        <!-- Desktop Table View (Hidden on mobile) -->
        <div class="d-none d-md-block table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th class="ps-4">Submeter Name</th>
                        <th class="text-end">Prev Reading</th>
                        <th class="text-end">Curr Reading</th>
                        <th class="text-end">Usage (<?= esc($cycle['meter_unit']) ?>)</th>
                        <th class="text-end">Base Share</th>
                        <th class="text-end">Discrepancy Share</th>
                        <th class="text-end">Total Due</th>
                        <th class="text-center">Status</th>
                        <th class="text-center pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sumBase = 0;
                    $sumDiscrepancy = 0;
                    $sumTotalDue = 0;
                    ?>
                    <?php foreach ($items as $item): 
                        $sumBase += $item['base_amount'];
                        $sumDiscrepancy += $item['discrepancy_share'];
                        $sumTotalDue += $item['total_amount_due'];
                    ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="p-2 rounded bg-light text-primary">
                                        <i class="bi bi-speedometer2"></i>
                                    </div>
                                    <div>
                                        <strong class="text-dark d-block"><?= esc($item['submeter_name']) ?></strong>
                                        <span class="text-muted small"><?= !empty($item['submeter_desc']) ? esc($item['submeter_desc']) : '' ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="text-end text-muted small"><?= number_format($item['previous_reading'], 2) ?></td>
                            <td class="text-end fw-medium"><?= number_format($item['current_reading'], 2) ?></td>
                            <td class="text-end fw-bold text-dark">
                                <?= number_format($item['consumption'], 2) ?>
                            </td>
                            <td class="text-end text-secondary">
                                ₱<?= number_format($item['base_amount'], 2) ?>
                            </td>
                            <td class="text-end text-primary fw-medium">
                                +₱<?= number_format($item['discrepancy_share'], 2) ?>
                            </td>
                            <td class="text-end fw-bold text-dark fs-6">
                                ₱<?= number_format($item['total_amount_due'], 2) ?>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm border-0 p-0 pay-toggle-btn text-center" 
                                        data-item-id="<?= $item['id'] ?>"
                                        data-submeter-name="<?= esc($item['submeter_name']) ?>"
                                        data-amount="₱<?= number_format($item['total_amount_due'], 2) ?>"
                                        data-status="<?= $item['payment_status'] ?>"
                                        data-paid-at="<?= $item['paid_at'] ? date('Y-m-d', strtotime($item['paid_at'])) : date('Y-m-d') ?>"
                                        data-paid-at-display="<?= $item['paid_at'] ? date('M d, Y', strtotime($item['paid_at'])) : '' ?>"
                                        title="Click to toggle paid / unpaid status">
                                    <?php if ($item['payment_status'] === 'paid'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 status-badge">
                                            <i class="bi bi-check-circle-fill me-1"></i> Paid
                                        </span>
                                        <div class="text-success small mt-1 paid-date-info" style="font-size: 0.72rem;">
                                            <i class="bi bi-calendar-check me-1"></i><?= $item['paid_at'] ? date('M d, Y', strtotime($item['paid_at'])) : 'Paid' ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1 status-badge">
                                            <i class="bi bi-hourglass-split me-1"></i> Unpaid
                                        </span>
                                        <div class="text-muted small mt-1 paid-date-info" style="font-size: 0.72rem;">
                                            <i class="bi bi-clock me-1"></i>Pending
                                        </div>
                                    <?php endif; ?>
                                </button>
                            </td>
                            <td class="text-center pe-4">
                                <a href="<?= site_url('billing/invoice/' . $item['id']) ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm">
                                    <i class="bi bi-receipt me-1"></i> Tenant Slip
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td class="ps-4">TOTALS</td>
                        <td colspan="2"></td>
                        <td class="text-end"><?= number_format($cycle['total_submeter_consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?></td>
                        <td class="text-end text-secondary">₱<?= number_format($sumBase, 2) ?></td>
                        <td class="text-end text-primary">+₱<?= number_format($sumDiscrepancy, 2) ?></td>
                        <td class="text-end text-success fs-5">₱<?= number_format($sumTotalDue, 2) ?></td>
                        <td colspan="2" class="text-center text-muted small">
                            Matches Main Bill (₱<?= number_format($cycle['total_amount'], 2) ?>)
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Mobile Card View (Optimized for small screens) -->
        <div class="d-md-none p-3">
            <div class="row g-3">
                <?php foreach ($items as $item): ?>
                    <div class="col-12">
                        <div class="card border rounded-3 p-3 shadow-none bg-white">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="p-2 rounded bg-light text-primary">
                                        <i class="bi bi-speedometer2"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark"><?= esc($item['submeter_name']) ?></h6>
                                        <?php if (!empty($item['submeter_desc'])): ?>
                                            <small class="text-muted d-block"><?= esc($item['submeter_desc']) ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm border-0 p-0 pay-toggle-btn text-end" 
                                        data-item-id="<?= $item['id'] ?>"
                                        data-submeter-name="<?= esc($item['submeter_name']) ?>"
                                        data-amount="₱<?= number_format($item['total_amount_due'], 2) ?>"
                                        data-status="<?= $item['payment_status'] ?>"
                                        data-paid-at="<?= $item['paid_at'] ? date('Y-m-d', strtotime($item['paid_at'])) : date('Y-m-d') ?>"
                                        data-paid-at-display="<?= $item['paid_at'] ? date('M d, Y', strtotime($item['paid_at'])) : '' ?>"
                                        title="Click to toggle paid / unpaid status">
                                    <?php if ($item['payment_status'] === 'paid'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1 status-badge">
                                            <i class="bi bi-check-circle-fill me-1"></i> Paid
                                        </span>
                                        <div class="text-success small mt-1 paid-date-info" style="font-size: 0.72rem;">
                                            <i class="bi bi-calendar-check me-1"></i><?= $item['paid_at'] ? date('M d, Y', strtotime($item['paid_at'])) : 'Paid' ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-1 status-badge">
                                            <i class="bi bi-hourglass-split me-1"></i> Unpaid
                                        </span>
                                        <div class="text-muted small mt-1 paid-date-info" style="font-size: 0.72rem;">
                                            <i class="bi bi-clock me-1"></i>Pending
                                        </div>
                                    <?php endif; ?>
                                </button>
                            </div>

                            <div class="bg-light p-2 rounded small mb-2">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Readings (Prev &rarr; Curr):</span>
                                    <span><?= number_format($item['previous_reading'], 2) ?> &rarr; <strong><?= number_format($item['current_reading'], 2) ?></strong></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Usage:</span>
                                    <strong class="text-dark"><?= number_format($item['consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?></strong>
                                </div>
                                <div class="d-flex justify-content-between border-top pt-1 mt-1">
                                    <span class="text-muted">Base Cost:</span>
                                    <span>₱<?= number_format($item['base_amount'], 2) ?></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-primary">Equal Discrepancy Share:</span>
                                    <span class="text-primary fw-bold">+₱<?= number_format($item['discrepancy_share'], 2) ?></span>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <div>
                                    <span class="text-muted small d-block">Total to Pay:</span>
                                    <strong class="fs-5 text-dark">₱<?= number_format($item['total_amount_due'], 2) ?></strong>
                                </div>
                                <a href="<?= site_url('billing/invoice/' . $item['id']) ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm">
                                    <i class="bi bi-receipt me-1"></i> Bill Slip
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($cycle['notes'])): ?>
    <div class="card card-custom shadow-sm border-0 mb-4 animate-fade-in">
        <div class="card-body p-3">
            <h6 class="fw-bold text-dark mb-1"><i class="bi bi-chat-left-text me-1"></i> Bill Notes / Remarks:</h6>
            <p class="text-muted small mb-0"><?= nl2br(esc($cycle['notes'])) ?></p>
        </div>
    </div>
<?php endif; ?>

<!-- Modal: Enter / Edit Submeter Readings -->
<div class="modal fade" id="enterReadingsModal" tabindex="-1" aria-labelledby="enterReadingsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4 bg-light align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-warning bg-opacity-25 text-dark rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="enterReadingsModalLabel">
                            <?= ($cycle['status'] ?? 'completed') === 'pending_readings' ? 'Enter Submeter Readings' : 'Edit Submeter Readings' ?>
                        </h5>
                        <small class="text-muted"><?= esc($cycle['cycle_name']) ?> &bull; Effective Rate: ₱<?= number_format($cycle['effective_rate'], 4) ?> / <?= esc($cycle['meter_unit']) ?></small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= site_url('billing/save-readings/' . $cycle['id']) ?>" method="POST" id="enterReadingsForm">
                <?= csrf_field() ?>
                <div class="modal-body p-3 p-md-4">
                    <div class="alert alert-info border-0 rounded-3 p-3 small mb-3">
                        <i class="bi bi-info-circle-fill me-1"></i> Enter the current meter reading for each tenant submeter. Usage, equal discrepancy shares, and final dues will be calculated automatically.
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="modalReadingsTable">
                            <thead class="table-light small text-uppercase text-muted">
                                <tr>
                                    <th class="ps-3" style="min-width: 160px;">Submeter</th>
                                    <th style="min-width: 140px;">Prev Reading</th>
                                    <th style="min-width: 150px;">Current Reading <span class="text-danger">*</span></th>
                                    <th style="min-width: 120px;" class="text-end pe-3">Usage (<?= esc($cycle['meter_unit']) ?>)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $it): ?>
                                    <tr class="modal-reading-row" data-submeter-id="<?= $it['submeter_id'] ?>">
                                        <td class="ps-3">
                                            <strong class="text-dark d-block"><?= esc($it['submeter_name']) ?></strong>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" min="0" 
                                                   class="form-control form-control-sm bg-light modal-prev-reading" 
                                                   name="submeters[<?= $it['submeter_id'] ?>][previous]" 
                                                   value="<?= number_format((float)$it['previous_reading'], 2, '.', '') ?>" readonly>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" min="0" 
                                                   class="form-control form-control-sm modal-curr-reading" 
                                                   name="submeters[<?= $it['submeter_id'] ?>][current]" 
                                                   value="<?= (float)$it['current_reading'] > 0 ? number_format((float)$it['current_reading'], 2, '.', '') : '' ?>" 
                                                   placeholder="Enter current" required>
                                        </td>
                                        <td class="text-end pe-3">
                                            <span class="badge bg-secondary-subtle text-dark border modal-usage-badge">
                                                <?= number_format((float)$it['consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2 px-4 d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm" data-loading-text="Computing & Saving...">
                        <i class="bi bi-check-circle-fill me-1"></i> Compute & Save Bill
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Confirm Paid with Single Date Paid -->
<div class="modal fade" id="confirmPaidModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom bg-success-subtle py-3">
                <h5 class="modal-title fw-bold text-success d-flex align-items-center gap-2 mb-0">
                    <i class="bi bi-check-circle-fill fs-5"></i> Confirm Submeter Payment
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small mb-3">Mark this tenant's submeter bill as paid and record the single date payment was received.</p>
                
                <div class="p-3 bg-light rounded-3 border mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small">Submeter:</span>
                        <strong class="text-dark fs-6" id="paidModalSubmeterName">-</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Total Due:</span>
                        <span class="fs-5 fw-bold text-success" id="paidModalAmount">₱0.00</span>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="paidDateInput" class="form-label fw-semibold text-dark">
                        Date Paid <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-success border-end-0 date-picker-trigger" title="Tap to open calendar">
                            <i class="bi bi-calendar-check"></i>
                        </span>
                        <input type="date" class="form-control border-start-0 ps-0" id="paidDateInput" value="<?= date('Y-m-d') ?>" required>
                        <button type="button" class="btn btn-outline-light border border-start-0 text-muted bg-white px-2 date-picker-trigger" title="Open Calendar">
                            <i class="bi bi-calendar3 text-success"></i>
                        </button>
                    </div>
                    <div class="mt-2 d-flex flex-wrap align-items-center justify-content-between gap-1">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small fw-semibold" id="paidDateFriendly">
                            <i class="bi bi-calendar-check me-1"></i> <?= date('M j, Y (l)') ?>
                        </span>
                        <span class="text-muted small">Single date payment received</span>
                    </div>
                    <!-- Quick Mobile Chips -->
                    <div class="date-quick-chips mt-2">
                        <button type="button" class="date-quick-chip chip-success" data-target="paidDateInput" data-action="today">
                            <i class="bi bi-calendar2-check"></i> Today
                        </button>
                        <button type="button" class="date-quick-chip chip-success" data-target="paidDateInput" data-action="yesterday">
                            Yesterday
                        </button>
                        <button type="button" class="date-quick-chip chip-success" data-target="paidDateInput" data-action="days-ago" data-offset="2">
                            2 Days Ago
                        </button>
                        <button type="button" class="date-quick-chip text-success fw-semibold" data-target="paidDateInput" data-action="pick">
                            <i class="bi bi-calendar-range"></i> Pick Date
                        </button>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success btn-sm rounded-pill px-4" id="btnSubmitConfirmPaid">
                    <i class="bi bi-check2 me-1"></i> Confirm as Paid
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Confirm Unpaid -->
<div class="modal fade" id="confirmUnpaidModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom bg-warning-subtle py-3">
                <h5 class="modal-title fw-bold text-warning-emphasis d-flex align-items-center gap-2 mb-0">
                    <i class="bi bi-exclamation-triangle-fill text-warning fs-5"></i> Revert to Unpaid
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-3">Are you sure you want to mark this submeter bill as <strong>Unpaid</strong>?</p>
                
                <div class="p-3 bg-light rounded-3 border mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small">Submeter:</span>
                        <strong class="text-dark fs-6" id="unpaidModalSubmeterName">-</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small">Total Due:</span>
                        <span class="fs-6 fw-bold text-dark" id="unpaidModalAmount">₱0.00</span>
                    </div>
                    <div class="small text-muted border-top pt-1 mt-1" id="unpaidModalPrevDate">
                        Previously marked as paid
                    </div>
                </div>

                <div class="alert alert-warning border-0 rounded-3 py-2 px-3 small mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-info-circle-fill text-warning"></i>
                    <div>This will reset the payment status to <strong>Unpaid</strong> and clear the recorded payment date.</div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning btn-sm rounded-pill px-4" id="btnSubmitConfirmUnpaid">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Confirm as Unpaid
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Bulk Update Payments -->
<div class="modal fade" id="bulkPaidModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2 mb-0">
                    <i class="bi bi-check-all text-primary fs-5"></i> Bulk Payment Update
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small mb-3">Update payment status for all <strong><?= count($items) ?> submeters</strong> in this billing cycle at once.</p>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold text-dark">Action</label>
                    <div class="d-flex gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="bulk_target_status" id="bulkStatusPaid" value="paid" checked>
                            <label class="form-check-label fw-medium text-success" for="bulkStatusPaid">
                                <i class="bi bi-check-circle-fill me-1"></i> Mark All as Paid
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="bulk_target_status" id="bulkStatusUnpaid" value="unpaid">
                            <label class="form-check-label fw-medium text-warning-emphasis" for="bulkStatusUnpaid">
                                <i class="bi bi-hourglass-split me-1"></i> Revert All to Unpaid
                            </label>
                        </div>
                    </div>
                </div>

                <div id="bulkDateSection" class="mb-3">
                    <label for="bulkPaidDateInput" class="form-label fw-semibold text-dark">
                        Single Date Paid <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-success border-end-0 date-picker-trigger" title="Tap to open calendar">
                            <i class="bi bi-calendar-check"></i>
                        </span>
                        <input type="date" class="form-control border-start-0 ps-0" id="bulkPaidDateInput" value="<?= date('Y-m-d') ?>">
                        <button type="button" class="btn btn-outline-light border border-start-0 text-muted bg-white px-2 date-picker-trigger" title="Open Calendar">
                            <i class="bi bi-calendar3 text-success"></i>
                        </button>
                    </div>
                    <div class="mt-2 d-flex flex-wrap align-items-center justify-content-between gap-1">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small fw-semibold" id="bulkPaidDateFriendly">
                            <i class="bi bi-calendar-check me-1"></i> <?= date('M j, Y (l)') ?>
                        </span>
                        <span class="text-muted small">Applies to all submeters</span>
                    </div>
                    <!-- Quick Mobile Chips -->
                    <div class="date-quick-chips mt-2">
                        <button type="button" class="date-quick-chip chip-success" data-target="bulkPaidDateInput" data-action="today">
                            <i class="bi bi-calendar2-check"></i> Today
                        </button>
                        <button type="button" class="date-quick-chip chip-success" data-target="bulkPaidDateInput" data-action="yesterday">
                            Yesterday
                        </button>
                        <button type="button" class="date-quick-chip chip-success" data-target="bulkPaidDateInput" data-action="days-ago" data-offset="2">
                            2 Days Ago
                        </button>
                        <button type="button" class="date-quick-chip text-success fw-semibold" data-target="bulkPaidDateInput" data-action="pick">
                            <i class="bi bi-calendar-range"></i> Pick Date
                        </button>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-4" id="btnSubmitBulkPaid">
                    <i class="bi bi-save me-1"></i> Apply Bulk Update
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteCycleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="<?= site_url('billing/delete/' . $cycle['id']) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-danger">Delete Billing Cycle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-0">Are you sure you want to permanently delete this billing cycle (<strong><?= esc($cycle['cycle_name']) ?></strong>)? This cannot be undone.</p>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Confirm Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Bootstrap modal instances
    const confirmPaidModal = new bootstrap.Modal(document.getElementById('confirmPaidModal'));
    const confirmUnpaidModal = new bootstrap.Modal(document.getElementById('confirmUnpaidModal'));
    const bulkPaidModal = new bootstrap.Modal(document.getElementById('bulkPaidModal'));

    // Single Date Paid helper
    function formatUserFriendlyDate(dateString) {
        if (!dateString) return '';
        const parts = dateString.split('-');
        if (parts.length !== 3) return dateString;
        const d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
        if (isNaN(d.getTime())) return dateString;

        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        return `${months[d.getMonth()]} ${d.getDate()}, ${d.getFullYear()} (${days[d.getDay()]})`;
    }

    const paidDateInput = document.getElementById('paidDateInput');
    const paidDateFriendly = document.getElementById('paidDateFriendly');
    if (paidDateInput && paidDateFriendly) {
        const updateSingleDateBadge = () => {
            if (paidDateInput.value) {
                paidDateFriendly.innerHTML = `<i class="bi bi-calendar-check me-1"></i> ${formatUserFriendlyDate(paidDateInput.value)}`;
            } else {
                paidDateFriendly.innerHTML = `<i class="bi bi-calendar-x me-1"></i> No date selected`;
            }
        };
        paidDateInput.addEventListener('input', updateSingleDateBadge);
        paidDateInput.addEventListener('change', updateSingleDateBadge);
    }

    const bulkPaidDateInput = document.getElementById('bulkPaidDateInput');
    const bulkPaidDateFriendly = document.getElementById('bulkPaidDateFriendly');
    if (bulkPaidDateInput && bulkPaidDateFriendly) {
        const updateBulkDateBadge = () => {
            if (bulkPaidDateInput.value) {
                bulkPaidDateFriendly.innerHTML = `<i class="bi bi-calendar-check me-1"></i> ${formatUserFriendlyDate(bulkPaidDateInput.value)}`;
            } else {
                bulkPaidDateFriendly.innerHTML = `<i class="bi bi-calendar-x me-1"></i> No date selected`;
            }
        };
        bulkPaidDateInput.addEventListener('input', updateBulkDateBadge);
        bulkPaidDateInput.addEventListener('change', updateBulkDateBadge);
    }

    // Toggle bulk date section based on radio selection
    document.querySelectorAll('input[name="bulk_target_status"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const dateSection = document.getElementById('bulkDateSection');
            if (dateSection) {
                dateSection.style.display = this.value === 'paid' ? 'block' : 'none';
            }
        });
    });

    const btnOpenBulkPaid = document.getElementById('btnOpenBulkPaid');
    if (btnOpenBulkPaid) {
        btnOpenBulkPaid.addEventListener('click', () => {
            bulkPaidModal.show();
        });
    }

    // Active item tracking for modal submissions
    let currentTargetItemId = null;

    // Attach click listener to all pay-toggle-btn elements (desktop & mobile)
    document.querySelectorAll('.pay-toggle-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            currentTargetItemId = this.dataset.itemId;
            const submeterName = this.dataset.submeterName || 'Submeter';
            const amount = this.dataset.amount || '₱0.00';
            const status = this.dataset.status;
            const paidAt = this.dataset.paidAt || '<?= date('Y-m-d') ?>';
            const paidAtDisplay = this.dataset.paidAtDisplay || '';

            if (status === 'paid') {
                // Open Revert to Unpaid Modal
                document.getElementById('unpaidModalSubmeterName').innerText = submeterName;
                document.getElementById('unpaidModalAmount').innerText = amount;
                const prevDateEl = document.getElementById('unpaidModalPrevDate');
                if (prevDateEl) {
                    prevDateEl.innerText = paidAtDisplay ? `Paid date recorded: ${paidAtDisplay}` : 'Paid status recorded';
                }
                confirmUnpaidModal.show();
            } else {
                // Open Confirm Paid Modal with single date paid input
                document.getElementById('paidModalSubmeterName').innerText = submeterName;
                document.getElementById('paidModalAmount').innerText = amount;
                if (paidDateInput) {
                    paidDateInput.value = paidAt;
                    if (paidDateFriendly) {
                        paidDateFriendly.innerHTML = `<i class="bi bi-calendar-check me-1"></i> ${formatUserFriendlyDate(paidAt)}`;
                    }
                }
                confirmPaidModal.show();
            }
        });
    });

    // Helper to update button DOM across desktop and mobile
    function updateButtonUI(itemId, newStatus, paidAtDisplay, paidAtRaw) {
        document.querySelectorAll(`.pay-toggle-btn[data-item-id="${itemId}"]`).forEach(b => {
            b.dataset.status = newStatus;
            b.dataset.paidAt = paidAtRaw;
            b.dataset.paidAtDisplay = paidAtDisplay;

            if (newStatus === 'paid') {
                b.innerHTML = `
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 status-badge">
                        <i class="bi bi-check-circle-fill me-1"></i> Paid
                    </span>
                    <div class="text-success small mt-1 paid-date-info" style="font-size: 0.72rem;">
                        <i class="bi bi-calendar-check me-1"></i>Paid: ${paidAtDisplay || 'Recorded'}
                    </div>
                `;
            } else {
                b.innerHTML = `
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1 status-badge">
                        <i class="bi bi-hourglass-split me-1"></i> Unpaid
                    </span>
                    <div class="text-muted small mt-1 paid-date-info" style="font-size: 0.72rem;">
                        <i class="bi bi-clock me-1"></i>Pending
                    </div>
                `;
            }
        });
    }

    // Submit Mark as Paid with single date paid
    const btnSubmitConfirmPaid = document.getElementById('btnSubmitConfirmPaid');
    if (btnSubmitConfirmPaid) {
        btnSubmitConfirmPaid.addEventListener('click', function() {
            if (!currentTargetItemId) return;
            const singleDate = paidDateInput ? paidDateInput.value : '';
            if (!singleDate) {
                alert('Please select the single date payment was received.');
                return;
            }

            const origHtml = this.innerHTML;
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Updating...';

            const formData = new URLSearchParams();
            formData.append('target_status', 'paid');
            formData.append('paid_at', singleDate);

            fetch('<?= site_url('billing/toggle-paid/') ?>' + currentTargetItemId, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: formData.toString()
            })
            .then(res => res.json())
            .then(data => {
                this.disabled = false;
                this.innerHTML = origHtml;
                if (data.status === 'success') {
                    confirmPaidModal.hide();
                    updateButtonUI(currentTargetItemId, 'paid', data.paid_at_formatted, data.paid_at_raw);
                } else {
                    alert(data.message || 'Error updating payment.');
                }
            })
            .catch(err => {
                this.disabled = false;
                this.innerHTML = origHtml;
                alert('Connection error occurred.');
            });
        });
    }

    // Submit Mark as Unpaid
    const btnSubmitConfirmUnpaid = document.getElementById('btnSubmitConfirmUnpaid');
    if (btnSubmitConfirmUnpaid) {
        btnSubmitConfirmUnpaid.addEventListener('click', function() {
            if (!currentTargetItemId) return;

            const origHtml = this.innerHTML;
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Updating...';

            const formData = new URLSearchParams();
            formData.append('target_status', 'unpaid');

            fetch('<?= site_url('billing/toggle-paid/') ?>' + currentTargetItemId, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: formData.toString()
            })
            .then(res => res.json())
            .then(data => {
                this.disabled = false;
                this.innerHTML = origHtml;
                if (data.status === 'success') {
                    confirmUnpaidModal.hide();
                    updateButtonUI(currentTargetItemId, 'unpaid', '', '');
                } else {
                    alert(data.message || 'Error updating payment.');
                }
            })
            .catch(err => {
                this.disabled = false;
                this.innerHTML = origHtml;
                alert('Connection error occurred.');
            });
        });
    }

    // Submit Bulk Update
    const btnSubmitBulkPaid = document.getElementById('btnSubmitBulkPaid');
    if (btnSubmitBulkPaid) {
        btnSubmitBulkPaid.addEventListener('click', function() {
            const bulkStatus = document.querySelector('input[name="bulk_target_status"]:checked').value;
            const singleDate = bulkPaidDateInput ? bulkPaidDateInput.value : '';

            const origHtml = this.innerHTML;
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Updating...';

            const formData = new URLSearchParams();
            formData.append('target_status', bulkStatus);
            if (bulkStatus === 'paid') {
                formData.append('paid_at', singleDate);
            }

            fetch('<?= site_url('billing/toggle-all-paid/' . $cycle['id']) ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: formData.toString()
            })
            .then(res => res.json())
            .then(data => {
                this.disabled = false;
                this.innerHTML = origHtml;
                if (data.status === 'success') {
                    bulkPaidModal.hide();
                    // Update all buttons in table & cards
                    document.querySelectorAll('.pay-toggle-btn').forEach(btn => {
                        const id = btn.dataset.itemId;
                        updateButtonUI(id, bulkStatus, data.paid_at_formatted, data.paid_at_raw);
                    });
                } else {
                    alert(data.message || 'Bulk update failed.');
                }
            })
            .catch(err => {
                this.disabled = false;
                this.innerHTML = origHtml;
                alert('Connection error occurred.');
            });
        });
    }

    // Interactive Quick Date Chips & Live Friendly Date Formatting in Modals
    function formatModalFriendlyDate(dateStr) {
        if (!dateStr) return 'No date selected';
        const parts = dateStr.split('-');
        if (parts.length !== 3) return dateStr;
        const d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
        if (isNaN(d.getTime())) return dateStr;
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        return `${months[d.getMonth()]} ${d.getDate()}, ${d.getFullYear()} (${days[d.getDay()]})`;
    }

    function formatYMD(d) {
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd}`;
    }

    const paidDateFriendly = document.getElementById('paidDateFriendly');
    if (paidDateInput && paidDateFriendly) {
        const syncPaidFriendly = () => {
            paidDateFriendly.innerHTML = `<i class="bi bi-calendar-check me-1"></i> ${formatModalFriendlyDate(paidDateInput.value)}`;
        };
        paidDateInput.addEventListener('input', syncPaidFriendly);
        paidDateInput.addEventListener('change', syncPaidFriendly);
    }

    const bulkPaidDateFriendly = document.getElementById('bulkPaidDateFriendly');
    if (bulkPaidDateInput && bulkPaidDateFriendly) {
        const syncBulkFriendly = () => {
            bulkPaidDateFriendly.innerHTML = `<i class="bi bi-calendar-check me-1"></i> ${formatModalFriendlyDate(bulkPaidDateInput.value)}`;
        };
        bulkPaidDateInput.addEventListener('input', syncBulkFriendly);
        bulkPaidDateInput.addEventListener('change', syncBulkFriendly);
    }

    document.querySelectorAll('.date-quick-chip').forEach(chip => {
        chip.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.dataset.target;
            const action = this.dataset.action;
            const input = document.getElementById(targetId);
            if (!input) return;

            const now = new Date();
            let chosen = null;

            if (action === 'today') {
                chosen = now;
            } else if (action === 'yesterday') {
                now.setDate(now.getDate() - 1);
                chosen = now;
            } else if (action === 'days-ago') {
                const offset = parseInt(this.dataset.offset || 2, 10);
                now.setDate(now.getDate() - offset);
                chosen = now;
            } else if (action === 'pick') {
                if (typeof input.showPicker === 'function') {
                    try { input.showPicker(); } catch (err) { input.focus(); }
                } else {
                    input.focus();
                }
                return;
            }

            if (chosen && !isNaN(chosen.getTime())) {
                input.value = formatYMD(chosen);
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });

    // Enter / Edit Readings Modal live usage calculation
    const modalReadingRows = document.querySelectorAll('.modal-reading-row');
    const unitText = "<?= esc($cycle['meter_unit']) ?>";
    modalReadingRows.forEach(row => {
        const prevInput = row.querySelector('.modal-prev-reading');
        const currInput = row.querySelector('.modal-curr-reading');
        const usageBadge = row.querySelector('.modal-usage-badge');

        function updateModalRowUsage() {
            if (!prevInput || !currInput || !usageBadge) return;
            const prev = parseFloat(prevInput.value) || 0;
            const curr = parseFloat(currInput.value) || 0;
            const usage = Math.max(0, curr - prev);
            usageBadge.innerText = usage.toFixed(2) + ' ' + unitText;
            if (curr > 0 && curr < prev) {
                currInput.classList.add('is-invalid');
            } else {
                currInput.classList.remove('is-invalid');
            }
        }

        if (currInput) {
            currInput.addEventListener('input', updateModalRowUsage);
        }
    });
});
</script>
<?= $this->endSection() ?>
