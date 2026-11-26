<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
@media (max-width: 767.98px) {
    /* Responsive Mobile Card Style for Submeter Readings */
    .table-responsive {
        overflow-x: visible !important;
    }
    #submetersTable, 
    #submetersTable tbody {
        display: block !important;
        width: 100% !important;
    }
    #submetersTable thead {
        display: none !important;
    }
    .submeter-row-item {
        display: grid !important;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px;
        margin: 0 12px 14px 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        box-sizing: border-box;
    }
    .submeter-row-item:hover, .submeter-row-item:focus-within {
        border-color: #3b82f6;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.1);
    }
    .sub-col-header {
        grid-column: 1 / -1;
        padding-bottom: 8px !important;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 2px;
    }
    .sub-col-prev {
        grid-column: 1 / 2;
    }
    .sub-col-curr {
        grid-column: 2 / 3;
    }
    .sub-col-curr .submeter-curr {
        font-size: 1rem !important;
        font-weight: 600;
        min-height: 42px;
    }
    .sub-col-prev .submeter-prev {
        min-height: 42px;
    }
    .sub-col-usage {
        grid-column: 1 / 2;
    }
    .sub-col-usage .submeter-usage {
        min-height: 42px;
    }
    .sub-col-due {
        grid-column: 2 / 3;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: flex-end;
        text-align: right;
    }
    .sub-col-due .submeter-total-due {
        font-size: 1.25rem !important;
        font-weight: 800 !important;
        color: #2563eb !important;
        line-height: 1.2;
    }
    .sub-col-base, .sub-col-disc {
        display: none !important;
    }
}
</style>
<div class="row justify-content-center">
    <div class="col-lg-11">
        <!-- Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <a href="<?= site_url('billing') ?>" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left me-1"></i> Back to Billing History
                </a>
                <h4 class="fw-bold text-dark mt-1 mb-0">
                    <i class="bi <?= $type === 'electricity' ? 'bi-lightning-charge-fill text-warning' : 'bi-droplet-fill text-info' ?> me-2"></i>
                    New <?= ucfirst($type) ?> Billing Cycle
                </h4>
                <p class="text-muted small mb-0 d-none d-sm-block">
                    Input your main utility statement details and submeter readings. The system will compute each submeter's share and divide any remaining discrepancy equally.
                </p>
            </div>
            <div>
                <span class="badge <?= $type === 'electricity' ? 'badge-elec' : 'badge-water' ?> small py-1 px-3">
                    Unit: <?= esc($mainMeter['unit']) ?>
                </span>
            </div>
        </div>

        <?php if (empty($submeters)): ?>
            <div class="card card-custom p-4 p-md-5 text-center shadow-sm">
                <i class="bi bi-exclamation-triangle-fill text-warning fs-1 mb-3"></i>
                <h5 class="fw-bold text-dark">No Active <?= ucfirst($type) ?> Submeters Found</h5>
                <p class="text-muted small mb-4">
                    You need at least one active submeter configured before you can compute and divide a billing cycle.
                </p>
                <div>
                    <a href="<?= site_url('submeters/' . $type) ?>" class="btn btn-primary-custom rounded-pill px-4">
                        <i class="bi bi-plus-lg me-1"></i> Add <?= ucfirst($type) ?> Submeters
                    </a>
                </div>
            </div>
        <?php else: ?>
            <form action="<?= site_url('billing/store') ?>" method="POST" id="billingForm">
                <?= csrf_field() ?>
                <input type="hidden" name="main_meter_id" value="<?= esc($mainMeter['id']) ?>">

                <!-- SECTION 1: MANDATORY MAIN BILL INPUTS -->
                <div class="card card-custom shadow-sm border-0 mb-3 mb-md-4">
                    <div class="card-header bg-white border-bottom py-2 py-md-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h6 class="fw-bold mb-0 text-dark">
                            <span class="badge bg-primary rounded-pill me-2">Step 1</span>
                            Main Utility Bill Details
                        </h6>
                        <?php if (!empty($prediction['has_previous'])): ?>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-1 small" style="font-size: 0.72rem;">
                                <i class="bi bi-magic me-1"></i> Auto-Populated (Day: <?= $prediction['fixed_day'] ?>th)
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-3 p-md-4">
                        <?php if (!empty($prediction['has_previous'])): ?>
                            <div class="alert alert-primary bg-primary-subtle border-0 rounded-3 py-2 px-3 mb-3 small d-flex align-items-center gap-2" style="font-size: 0.8rem;">
                                <i class="bi bi-lightbulb-fill text-primary"></i>
                                <div>
                                    Dates and cycle name were intelligently advanced based on your previous bill (<strong><?= esc($prediction['latest_cycle']['cycle_name'] ?? '') ?></strong>).
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="row g-2 g-md-3">
                            <!-- Cycle Name -->
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded-3 border h-100">
                                    <label for="cycle_name" class="form-label fw-bold text-dark d-flex align-items-center justify-content-between mb-2">
                                        <span>Billing Cycle / Period Name <span class="text-danger">*</span></span>
                                        <i class="bi bi-tag-fill text-primary fs-5"></i>
                                    </label>
                                    <input type="text" class="form-control bg-white" id="cycle_name" name="cycle_name" 
                                           value="<?= old('cycle_name', $prediction['cycle_name'] ?? (date('F Y') . ' ' . ucfirst($type) . ' Bill')) ?>" 
                                           placeholder="e.g. October 2026 or Oct 15 - Nov 15" required>
                                    <div class="form-text small text-muted mt-2">A clear name for this billing cycle statement.</div>
                                </div>
                            </div>

                            <?php
                            $initBillingDate = old('billing_date', $prediction['billing_date'] ?? date('Y-m-d'));
                            $initDueDate = old('due_date', $prediction['due_date'] ?? date('Y-m-d', strtotime('+7 days')));
                            $friendlyBillingDate = !empty($initBillingDate) ? date('M j, Y (l)', strtotime($initBillingDate)) : '';
                            $friendlyDueDate = !empty($initDueDate) ? date('M j, Y (l)', strtotime($initDueDate)) : '';
                            ?>

                            <!-- Billing Date (Light Avocado Green Background) -->
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 border h-100 shadow-sm" style="background-color: #ecf6ed; border-color: #c5e3cb !important;">
                                    <label for="billing_date" class="form-label fw-bold text-dark d-flex align-items-center justify-content-between mb-2">
                                        <span>Statement / Billing Date <span class="text-danger">*</span></span>
                                        <i class="bi bi-calendar-event text-success fs-5"></i>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white text-success border-end-0 date-picker-trigger" title="Tap to open calendar">
                                            <i class="bi bi-calendar-event"></i>
                                        </span>
                                        <input type="date" class="form-control border-start-0 ps-0 bg-white" id="billing_date" name="billing_date" 
                                               value="<?= esc($initBillingDate) ?>" required>
                                        <button type="button" class="btn btn-outline-light border border-start-0 text-muted bg-white px-2 date-picker-trigger" title="Open Calendar">
                                            <i class="bi bi-calendar3 text-success"></i>
                                        </button>
                                    </div>
                                    <div class="mt-2 d-flex flex-wrap align-items-center justify-content-between gap-1">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small fw-semibold" id="billing_date_friendly">
                                            <i class="bi bi-calendar3 me-1"></i> <?= esc($friendlyBillingDate) ?>
                                        </span>
                                        <span class="text-muted small">Fixed day: <?= $prediction['fixed_day'] ?? date('j') ?>th</span>
                                    </div>
                                    <!-- Interactive Mobile Quick Chips -->
                                    <div class="date-quick-chips mt-2">
                                        <button type="button" class="date-quick-chip" data-target="billing_date" data-action="today">
                                            <i class="bi bi-calendar2-check"></i> Today
                                        </button>
                                        <button type="button" class="date-quick-chip" data-target="billing_date" data-action="yesterday">
                                            Yesterday
                                        </button>
                                        <button type="button" class="date-quick-chip" data-target="billing_date" data-action="first-of-month">
                                            1st of Month
                                        </button>
                                        <button type="button" class="date-quick-chip" data-target="billing_date" data-action="15th">
                                            15th of Month
                                        </button>
                                        <button type="button" class="date-quick-chip text-success fw-semibold" data-target="billing_date" data-action="pick">
                                            <i class="bi bi-calendar-range"></i> Pick Date
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Due Date (Light Old Rose Pink Background) -->
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 border h-100 shadow-sm" style="background-color: #fdf0f3; border-color: #f3cbd3 !important;">
                                    <label for="due_date" class="form-label fw-bold text-dark d-flex align-items-center justify-content-between mb-2">
                                        <span>Payment Due Date <span class="small text-muted fw-normal">(Optional)</span></span>
                                        <i class="bi bi-calendar-check fs-5" style="color: #c25975;"></i>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0 date-picker-trigger" style="color: #c25975;" title="Tap to open calendar">
                                            <i class="bi bi-calendar-check"></i>
                                        </span>
                                        <input type="date" class="form-control border-start-0 ps-0 bg-white" id="due_date" name="due_date" 
                                               value="<?= esc($initDueDate) ?>">
                                        <button type="button" class="btn btn-outline-light border border-start-0 text-muted bg-white px-2 date-picker-trigger" title="Open Calendar">
                                            <i class="bi bi-calendar3" style="color: #c25975;"></i>
                                        </button>
                                    </div>
                                    <div class="mt-2 d-flex flex-wrap align-items-center justify-content-between gap-1">
                                        <span class="badge border px-2 py-1 small fw-semibold" id="due_date_friendly" style="background-color: #fae8eb; color: #9c3b52; border-color: #f3cbd3 !important;">
                                            <i class="bi bi-calendar-check me-1"></i> <?= esc($friendlyDueDate) ?>
                                        </span>
                                        <span class="text-muted small" id="due_window_text"><?= $prediction['due_offset'] ?? 7 ?> days payment window</span>
                                    </div>
                                    <!-- Interactive Mobile Quick Chips -->
                                    <div class="date-quick-chips mt-2">
                                        <button type="button" class="date-quick-chip chip-success" data-target="due_date" data-action="days" data-offset="7">
                                            +7 Days
                                        </button>
                                        <button type="button" class="date-quick-chip chip-success" data-target="due_date" data-action="days" data-offset="10">
                                            +10 Days
                                        </button>
                                        <button type="button" class="date-quick-chip chip-success" data-target="due_date" data-action="days" data-offset="15">
                                            +15 Days
                                        </button>
                                        <button type="button" class="date-quick-chip chip-success" data-target="due_date" data-action="end-of-month">
                                            End of Month
                                        </button>
                                        <button type="button" class="date-quick-chip text-danger" data-target="due_date" data-action="clear">
                                            <i class="bi bi-x-circle"></i> Clear
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- MANDATORY: Total Amount -->
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded-3 border">
                                    <label for="total_amount" class="form-label fw-bold text-dark d-flex align-items-center justify-content-between">
                                        <span>Total Main Bill Amount (₱) <span class="text-danger">* Mandatory</span></span>
                                        <i class="bi bi-cash-stack text-success fs-5"></i>
                                    </label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-white fw-bold">₱</span>
                                        <input type="number" step="0.01" min="0.01" class="form-control fw-bold fs-4 text-dark" 
                                               id="total_amount" name="total_amount" 
                                               value="<?= old('total_amount') ?>" placeholder="0.00" required>
                                    </div>
                                    <div class="form-text small text-muted mt-2 d-none d-sm-block">
                                        The exact total bill amount charged by your utility provider.
                                    </div>
                                </div>
                            </div>

                            <!-- MANDATORY: Total Consumption (kWh or cubic meters) -->
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded-3 border">
                                    <label for="total_consumption" class="form-label fw-bold text-dark d-flex align-items-center justify-content-between">
                                        <span>
                                            Total Consumption (<?= esc($mainMeter['unit']) ?>) 
                                            <span class="text-danger">* Mandatory</span>
                                        </span>
                                        <i class="bi <?= $type === 'electricity' ? 'bi-lightning-charge-fill text-warning' : 'bi-droplet-fill text-info' ?> fs-5"></i>
                                    </label>
                                    <div class="input-group input-group-lg">
                                        <input type="number" step="0.01" min="0.01" class="form-control fw-bold fs-4 text-dark" 
                                               id="total_consumption" name="total_consumption" 
                                               value="<?= old('total_consumption') ?>" placeholder="0.00" required>
                                        <span class="input-group-text bg-white fw-bold"><?= esc($mainMeter['unit']) ?></span>
                                    </div>
                                    <div class="form-text small text-muted mt-2 d-none d-sm-block">
                                        Total <?= $type === 'electricity' ? 'kilowatt-hours (kWh)' : 'cubic meters (m³)' ?> on the main utility meter.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: SUBMETER READINGS -->
                <div class="card card-custom shadow-sm border-0 mb-3 mb-md-4">
                    <div class="card-header bg-white border-bottom py-2 py-md-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">
                                <span class="badge bg-primary rounded-pill me-2">Step 2</span>
                                Submeter Readings
                            </h6>
                            <p class="text-muted small mb-0 d-none d-sm-block">Previous readings are auto-populated. Enter current readings now, or toggle below to fill out later.</p>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <div class="form-check form-switch bg-light border px-3 py-1 rounded-pill d-inline-flex align-items-center gap-2 mb-0 shadow-sm" style="min-height: 34px;">
                                <input class="form-check-input ms-0 me-1" type="checkbox" role="switch" id="fillReadingsLater" name="fill_readings_later" value="1" <?= old('fill_readings_later') ? 'checked' : '' ?>>
                                <label class="form-check-label fw-bold text-primary small user-select-none" for="fillReadingsLater">
                                    <i class="bi bi-clock-history me-1"></i> Fill out later
                                </label>
                            </div>
                            <span class="badge bg-secondary-subtle text-dark border">
                                <?= count($submeters) ?> Submeter(s)
                            </span>
                        </div>
                    </div>

                    <div id="fillLaterBanner" class="alert alert-warning border-0 rounded-3 m-3 mb-0 p-3 small" style="display: <?= old('fill_readings_later') ? 'block' : 'none' ?>;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-info-circle-fill text-warning fs-5"></i>
                            <div>
                                <strong>Step 2 Submeter Readings will be filled out later:</strong>
                                You can save this bill now with your main statement amount and consumption. You can enter submeter readings anytime later from the bill details page to compute individual dues.
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="submetersTable">
                                <thead class="table-light small text-uppercase text-muted">
                                    <tr>
                                        <th class="ps-4" style="min-width: 180px;">Submeter Name</th>
                                        <th style="min-width: 180px;">
                                            Previous Reading
                                            <i class="bi bi-info-circle text-muted ms-1" title="Intelligently auto-populated from latest completed cycle"></i>
                                        </th>
                                        <th style="min-width: 160px;">Current Reading</th>
                                        <th style="min-width: 140px;">Usage (<?= esc($mainMeter['unit']) ?>)</th>
                                        <th style="min-width: 130px;" class="text-end">Base Share</th>
                                        <th style="min-width: 140px;" class="text-end">Discrepancy Share</th>
                                        <th style="min-width: 140px;" class="text-end pe-4">Estimated Due</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($submeters as $index => $sub): ?>
                                        <tr data-submeter-id="<?= $sub['id'] ?>" class="submeter-row-item">
                                            <!-- Submeter Name / Header -->
                                            <td class="ps-3 ps-md-4 sub-col-header">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div class="d-md-none bg-primary bg-opacity-10 text-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                                                            <i class="bi bi-speedometer2 fs-6"></i>
                                                        </div>
                                                        <div>
                                                            <strong class="text-dark d-block fs-6"><?= esc($sub['name']) ?></strong>
                                                            <span class="text-muted small"><?= !empty($sub['description']) ? esc($sub['description']) : 'Active submeter' ?></span>
                                                        </div>
                                                    </div>
                                                    <span class="d-md-none badge bg-light text-dark border">#<?= $index + 1 ?></span>
                                                </div>
                                            </td>

                                            <!-- Previous Reading -->
                                            <td class="sub-col-prev">
                                                <label class="d-md-none form-label small fw-semibold text-secondary mb-1">
                                                    <i class="bi bi-clock-history me-1"></i>Previous Reading
                                                </label>
                                                <div class="input-group input-group-sm">
                                                    <input type="number" step="0.01" min="0" 
                                                           class="form-control form-control-sm submeter-prev bg-light" 
                                                           name="submeters[<?= $sub['id'] ?>][previous]" 
                                                           value="<?= old("submeters.{$sub['id']}.previous", number_format((float)($sub['latest_reading'] ?? 0), 2, '.', '')) ?>" 
                                                           data-submeter-id="<?= $sub['id'] ?>"
                                                           placeholder="0.00">
                                                    <?php if (!empty($sub['reading_analysis']['has_previous'])): ?>
                                                        <span class="input-group-text bg-success-subtle text-success border-0 px-2 auto-badge" title="Intelligently auto-populated from <?= esc($sub['reading_analysis']['cycle_name']) ?>">
                                                            <i class="bi bi-magic"></i>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="submeter-reading-info mt-1" style="font-size: 0.72rem;">
                                                    <?php if (!empty($sub['reading_analysis']['has_previous'])): ?>
                                                        <span class="text-success d-flex align-items-center gap-1">
                                                            <i class="bi bi-check-circle-fill"></i> Auto: from <strong><?= esc($sub['reading_analysis']['cycle_name']) ?></strong>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="text-muted d-flex align-items-center gap-1">
                                                            <i class="bi bi-info-circle"></i> Initial cycle (starts at 0.00)
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>

                                            <!-- Current Reading -->
                                            <td class="sub-col-curr">
                                                <label class="d-md-none form-label small fw-bold text-dark mb-1">
                                                    <i class="bi bi-pencil-fill me-1 text-primary"></i>Current Reading <span class="text-danger">*</span>
                                                </label>
                                                <input type="number" step="0.01" min="0" 
                                                       class="form-control form-control-sm submeter-curr" 
                                                       name="submeters[<?= $sub['id'] ?>][current]" 
                                                       value="<?= old("submeters.{$sub['id']}.current") ?>" 
                                                       placeholder="Enter current" required>
                                                <div class="text-danger small reading-error mt-1" style="display:none; font-size: 0.72rem;">
                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Current cannot be less than previous.
                                                </div>
                                            </td>

                                            <!-- Usage -->
                                            <td class="sub-col-usage">
                                                <label class="d-md-none form-label small fw-semibold text-muted mb-1">
                                                    Usage (<?= esc($mainMeter['unit']) ?>)
                                                </label>
                                                <input type="number" step="0.01" min="0" 
                                                       class="form-control form-control-sm bg-light submeter-usage" 
                                                       name="submeters[<?= $sub['id'] ?>][consumption]" 
                                                       value="<?= old("submeters.{$sub['id']}.consumption", 0) ?>" 
                                                       title="Calculated usage (Current - Previous)">
                                            </td>

                                            <!-- Base Share (Desktop Table) -->
                                            <td class="text-end fw-semibold text-secondary submeter-base-cost sub-col-base">
                                                ₱0.00
                                            </td>

                                            <!-- Discrepancy Share (Desktop Table) -->
                                            <td class="text-end text-primary submeter-discrepancy-share sub-col-disc">
                                                ₱0.00
                                            </td>

                                            <!-- Estimated Due -->
                                            <td class="text-end pe-md-4 sub-col-due">
                                                <label class="d-md-none form-label small fw-semibold text-muted mb-1">
                                                    Estimated Due
                                                </label>
                                                <div class="submeter-total-due fw-bold text-primary fs-6">
                                                    ₱0.00
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: LIVE CALCULATION & EQUAL DISCREPANCY SUMMARY BOX -->
                <div class="card card-custom shadow-sm border-0 mb-4 bg-light">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-calculator-fill text-primary fs-5"></i>
                            <h6 class="fw-bold mb-0 text-dark">Live Calculation & Equal Discrepancy Breakdown</h6>
                            <span id="calcIndicator" class="spinner-border spinner-border-sm text-primary ms-2" style="display:none;" role="status"></span>
                        </div>

                        <div class="row g-3">
                            <!-- Effective Rate -->
                            <div class="col-6 col-md-3">
                                <div class="bg-white p-3 rounded-3 border">
                                    <span class="text-muted small d-block">Effective Rate</span>
                                    <strong class="fs-5 text-dark" id="displayRate">₱0.0000</strong>
                                    <span class="text-muted small d-block">per <?= esc($mainMeter['unit']) ?></span>
                                </div>
                            </div>

                            <!-- Total Submeter Consumption -->
                            <div class="col-6 col-md-3">
                                <div class="bg-white p-3 rounded-3 border">
                                    <span class="text-muted small d-block">Submeters Total Usage</span>
                                    <strong class="fs-5 text-dark" id="displaySubmeterUsage">0.00</strong>
                                    <span class="text-muted small d-block"><?= esc($mainMeter['unit']) ?> recorded</span>
                                </div>
                            </div>

                            <!-- Discrepancy Amount & Consumption -->
                            <div class="col-6 col-md-3">
                                <div class="bg-white p-3 rounded-3 border">
                                    <span class="text-muted small d-block">Remaining Discrepancy</span>
                                    <strong class="fs-5 text-primary" id="displayDiscrepancyAmount">₱0.00</strong>
                                    <span class="text-muted small d-block" id="displayDiscrepancyUnits">(0.00 <?= esc($mainMeter['unit']) ?>)</span>
                                </div>
                            </div>

                            <!-- Discrepancy Per Submeter -->
                            <div class="col-6 col-md-3">
                                <div class="bg-white p-3 rounded-3 border">
                                    <span class="text-muted small d-block">Divided per Submeter</span>
                                    <strong class="fs-5 text-success" id="displayEqualShare">₱0.00</strong>
                                    <span class="text-muted small d-block">Divided equally (<?= count($submeters) ?> units)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notes / Remarks -->
                <div class="card card-custom shadow-sm border-0 mb-4">
                    <div class="card-body p-3">
                        <label for="notes" class="form-label fw-semibold">Notes / Remarks (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" 
                                  placeholder="e.g. Meralco meter read on the 15th; includes hallway common lights and water pump."><?= old('notes') ?></textarea>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-5">
                    <a href="<?= site_url('billing') ?>" class="btn btn-outline-secondary rounded-pill px-4 flex-fill flex-sm-grow-0">Cancel</a>
                    <div class="d-flex flex-wrap gap-2 flex-fill flex-sm-grow-0 justify-content-end">
                        <button type="submit" name="submit_action" value="save_later" id="btnSubmitLater" class="btn btn-outline-primary btn-lg rounded-pill px-4 shadow-sm flex-fill flex-sm-grow-0" formnovalidate data-loading-text="Saving Bill...">
                            <i class="bi bi-clock-history me-2"></i> Save & Fill Out Readings Later
                        </button>
                        <button type="submit" name="submit_action" value="compute" id="btnSubmitCompute" class="btn btn-primary-custom btn-lg rounded-pill px-5 shadow flex-fill flex-sm-grow-0" data-loading-text="Computing & Saving...">
                            <i class="bi bi-check-circle-fill me-2"></i> Compute & Save Billing Cycle
                        </button>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const totalAmountInput = document.getElementById('total_amount');
    const totalConsumptionInput = document.getElementById('total_consumption');
    const displayRate = document.getElementById('displayRate');
    const displaySubmeterUsage = document.getElementById('displaySubmeterUsage');
    const displayDiscrepancyAmount = document.getElementById('displayDiscrepancyAmount');
    const displayDiscrepancyUnits = document.getElementById('displayDiscrepancyUnits');
    const displayEqualShare = document.getElementById('displayEqualShare');
    const displaySumAll = document.getElementById('displaySumAll');
    const displayTargetMain = document.getElementById('displayTargetMain');

    const fillReadingsLaterSwitch = document.getElementById('fillReadingsLater');
    const fillLaterBanner = document.getElementById('fillLaterBanner');
    const btnSubmitCompute = document.getElementById('btnSubmitCompute');
    const btnSubmitLater = document.getElementById('btnSubmitLater');

    function syncFillLaterState() {
        if (!fillReadingsLaterSwitch) return;
        const isLater = fillReadingsLaterSwitch.checked;
        if (fillLaterBanner) fillLaterBanner.style.display = isLater ? 'block' : 'none';

        document.querySelectorAll('.submeter-curr').forEach(input => {
            if (isLater) {
                input.removeAttribute('required');
                input.placeholder = 'Fill out later (optional)';
            } else {
                input.setAttribute('required', 'required');
                input.placeholder = 'Enter current';
            }
        });

        if (isLater) {
            if (btnSubmitCompute) btnSubmitCompute.style.display = 'none';
            if (btnSubmitLater) {
                btnSubmitLater.classList.remove('btn-outline-primary');
                btnSubmitLater.classList.add('btn-warning', 'text-dark', 'fw-bold');
            }
        } else {
            if (btnSubmitCompute) btnSubmitCompute.style.display = 'inline-flex';
            if (btnSubmitLater) {
                btnSubmitLater.classList.add('btn-outline-primary');
                btnSubmitLater.classList.remove('btn-warning', 'text-dark', 'fw-bold');
            }
        }
    }

    if (fillReadingsLaterSwitch) {
        fillReadingsLaterSwitch.addEventListener('change', syncFillLaterState);
        syncFillLaterState();
    }

    const submeterRows = document.querySelectorAll('#submetersTable tbody tr');
    const submeterCount = submeterRows.length;
    const unitLabel = "<?= esc($mainMeter['unit']) ?>";

    const calcIndicator = document.getElementById('calcIndicator');
    let calcTimer = null;

    function recalculate() {
        if (calcIndicator) {
            calcIndicator.style.display = 'inline-block';
            clearTimeout(calcTimer);
            calcTimer = setTimeout(() => {
                calcIndicator.style.display = 'none';
            }, 300);
        }
        const totalAmount = parseFloat(totalAmountInput.value) || 0;
        const totalConsumption = parseFloat(totalConsumptionInput.value) || 0;

        const effectiveRate = totalConsumption > 0 ? (totalAmount / totalConsumption) : 0;
        displayRate.innerText = '₱' + effectiveRate.toFixed(4);
        if (displayTargetMain) {
            displayTargetMain.innerText = '₱' + totalAmount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        let totalSubmeterUsage = 0;

        // 1. Calculate each submeter's usage
        submeterRows.forEach(row => {
            const prevInput = row.querySelector('.submeter-prev');
            const currInput = row.querySelector('.submeter-curr');
            const usageInput = row.querySelector('.submeter-usage');

            const prevVal = parseFloat(prevInput.value) || 0;
            const currVal = parseFloat(currInput.value);

            let usage = 0;
            if (!isNaN(currVal)) {
                usage = Math.max(0, currVal - prevVal);
                usageInput.value = usage.toFixed(2);
            } else {
                usage = parseFloat(usageInput.value) || 0;
            }

            totalSubmeterUsage += usage;
        });

        displaySubmeterUsage.innerText = totalSubmeterUsage.toFixed(2);

        // 2. Discrepancy calculations
        const discrepancyUnits = totalConsumption - totalSubmeterUsage;
        const discrepancyAmount = discrepancyUnits * effectiveRate;
        const discrepancySharePerSubmeter = submeterCount > 0 ? (discrepancyAmount / submeterCount) : 0;

        displayDiscrepancyUnits.innerText = '(' + discrepancyUnits.toFixed(2) + ' ' + unitLabel + ')';
        displayDiscrepancyAmount.innerText = (discrepancyAmount >= 0 ? '₱' : '-₱') + Math.abs(discrepancyAmount).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        displayEqualShare.innerText = '₱' + discrepancySharePerSubmeter.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        // 3. Update table columns
        let sumAllTotalDue = 0;

        submeterRows.forEach((row, idx) => {
            const usageInput = row.querySelector('.submeter-usage');
            const usage = parseFloat(usageInput.value) || 0;

            const baseCost = usage * effectiveRate;
            let share = discrepancySharePerSubmeter;

            // Rounding remainder adjust for last item if discrepancy exists
            const baseAmountCell = row.querySelector('.submeter-base-cost');
            const shareCell = row.querySelector('.submeter-discrepancy-share');
            const totalDueCell = row.querySelector('.submeter-total-due');

            const totalDue = baseCost + share;
            sumAllTotalDue += totalDue;

            baseAmountCell.innerText = '₱' + baseCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            shareCell.innerText = '₱' + share.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            totalDueCell.innerText = '₱' + totalDue.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        });

        if (displaySumAll) {
            displaySumAll.innerText = '₱' + sumAllTotalDue.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    }

    // Friendly Date formatting helper
    const billingDateFriendly = document.getElementById('billing_date_friendly');
    const dueDateFriendly = document.getElementById('due_date_friendly');
    const dueWindowText = document.getElementById('due_window_text');

    function formatUserFriendlyDate(dateString) {
        if (!dateString) return '';
        const parts = dateString.split('-');
        if (parts.length !== 3) return dateString;
        const year = parseInt(parts[0], 10);
        const month = parseInt(parts[1], 10) - 1;
        const day = parseInt(parts[2], 10);
        const d = new Date(year, month, day);
        if (isNaN(d.getTime())) return dateString;

        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        return `${months[d.getMonth()]} ${d.getDate()}, ${d.getFullYear()} (${days[d.getDay()]})`;
    }

    function updateFriendlyDateDisplays() {
        if (billingDateInput && billingDateFriendly) {
            const bVal = billingDateInput.value;
            if (bVal) {
                billingDateFriendly.innerHTML = `<i class="bi bi-calendar3 me-1"></i> ${formatUserFriendlyDate(bVal)}`;
            } else {
                billingDateFriendly.innerHTML = `<i class="bi bi-calendar-x me-1"></i> No date selected`;
            }
        }

        if (dueDateInput && dueDateFriendly) {
            const dVal = dueDateInput.value;
            const bVal = billingDateInput ? billingDateInput.value : '';
            if (dVal) {
                dueDateFriendly.innerHTML = `<i class="bi bi-calendar-check me-1"></i> ${formatUserFriendlyDate(dVal)}`;
                if (bVal && dueWindowText) {
                    const bDate = new Date(bVal);
                    const dDate = new Date(dVal);
                    const diffDays = Math.round((dDate - bDate) / (1000 * 60 * 60 * 24));
                    if (diffDays > 0) {
                        dueWindowText.innerText = `${diffDays} days payment window`;
                    } else if (diffDays === 0) {
                        dueWindowText.innerText = `Due on same day`;
                    } else {
                        dueWindowText.innerText = `Due before billing date`;
                    }
                }
            } else {
                dueDateFriendly.innerHTML = `<i class="bi bi-calendar-x me-1"></i> No due date set`;
                if (dueWindowText) dueWindowText.innerText = 'Optional';
            }
        }
    }

    // Auto-sync due date and intelligently refresh previous readings if user alters billing date
    const billingDateInput = document.getElementById('billing_date');
    const dueDateInput = document.getElementById('due_date');
    const dueOffset = <?= (int)($prediction['due_offset'] ?? 7) ?>;
    const mainMeterId = <?= (int)$mainMeter['id'] ?>;

    if (billingDateInput) {
        billingDateInput.addEventListener('input', updateFriendlyDateDisplays);
        billingDateInput.addEventListener('change', function() {
            updateFriendlyDateDisplays();
            const dateVal = this.value;
            if (dateVal) {
                // 1. Sync Due Date
                if (dueDateInput) {
                    const bDate = new Date(dateVal);
                    if (!isNaN(bDate.getTime())) {
                        bDate.setDate(bDate.getDate() + dueOffset);
                        const yyyy = bDate.getFullYear();
                        const mm = String(bDate.getMonth() + 1).padStart(2, '0');
                        const dd = String(bDate.getDate()).padStart(2, '0');
                        dueDateInput.value = `${yyyy}-${mm}-${dd}`;
                        updateFriendlyDateDisplays();
                    }
                }

                // 2. Intelligently fetch previous readings for this specific billing date
                fetch(`<?= site_url('billing/previous-readings') ?>?main_meter_id=${mainMeterId}&billing_date=${encodeURIComponent(dateVal)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success' && data.readings) {
                            Object.keys(data.readings).forEach(subId => {
                                const info = data.readings[subId];
                                const row = document.querySelector(`tr[data-submeter-id="${subId}"]`);
                                if (row) {
                                    const prevInput = row.querySelector('.submeter-prev');
                                    const infoDiv = row.querySelector('.submeter-reading-info');
                                    if (prevInput) {
                                        prevInput.value = parseFloat(info.reading || 0).toFixed(2);
                                    }
                                    if (infoDiv) {
                                        if (info.has_previous) {
                                            infoDiv.innerHTML = `<span class="text-success d-flex align-items-center gap-1"><i class="bi bi-check-circle-fill"></i> Auto: from <strong>${escapeHtml(info.cycle_name)}</strong> (${escapeHtml(info.billing_date)})</span>`;
                                        } else {
                                            infoDiv.innerHTML = `<span class="text-muted d-flex align-items-center gap-1"><i class="bi bi-info-circle"></i> Initial cycle (starts at 0.00)</span>`;
                                        }
                                    }
                                }
                            });
                            recalculate();
                        }
                    })
                    .catch(err => console.error('Error fetching auto previous readings:', err));
            }
        });
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    if (dueDateInput) {
        dueDateInput.addEventListener('input', updateFriendlyDateDisplays);
        dueDateInput.addEventListener('change', updateFriendlyDateDisplays);
    }

    // Interactive Quick Date Chips Handler
    function formatDateToYMD(d) {
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd}`;
    }

    document.querySelectorAll('.date-quick-chip').forEach(chip => {
        chip.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.dataset.target;
            const action = this.dataset.action;
            const input = document.getElementById(targetId);
            if (!input) return;

            const now = new Date();
            let chosenDate = null;

            if (action === 'today') {
                chosenDate = now;
            } else if (action === 'yesterday') {
                now.setDate(now.getDate() - 1);
                chosenDate = now;
            } else if (action === 'first-of-month') {
                chosenDate = new Date(now.getFullYear(), now.getMonth(), 1);
            } else if (action === '15th') {
                chosenDate = new Date(now.getFullYear(), now.getMonth(), 15);
            } else if (action === 'days') {
                const offset = parseInt(this.dataset.offset || 7, 10);
                const baseVal = billingDateInput && billingDateInput.value ? new Date(billingDateInput.value) : new Date();
                baseVal.setDate(baseVal.getDate() + offset);
                chosenDate = baseVal;
            } else if (action === 'end-of-month') {
                const baseVal = billingDateInput && billingDateInput.value ? new Date(billingDateInput.value) : new Date();
                chosenDate = new Date(baseVal.getFullYear(), baseVal.getMonth() + 1, 0);
            } else if (action === 'clear') {
                input.value = '';
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
                return;
            } else if (action === 'pick') {
                if (typeof input.showPicker === 'function') {
                    try { input.showPicker(); } catch (err) { input.focus(); }
                } else {
                    input.focus();
                }
                return;
            }

            if (chosenDate && !isNaN(chosenDate.getTime())) {
                input.value = formatDateToYMD(chosenDate);
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });

    // Attach event listeners
    totalAmountInput.addEventListener('input', recalculate);
    totalConsumptionInput.addEventListener('input', recalculate);

    submeterRows.forEach(row => {
        const prevInput = row.querySelector('.submeter-prev');
        const currInput = row.querySelector('.submeter-curr');
        const usageInput = row.querySelector('.submeter-usage');
        const errorDiv = row.querySelector('.reading-error');

        function validateReadings() {
            const prevVal = parseFloat(prevInput.value) || 0;
            const currVal = parseFloat(currInput.value);

            if (!isNaN(currVal) && currVal < prevVal && currVal > 0) {
                currInput.classList.add('is-invalid');
                if (errorDiv) {
                    errorDiv.innerHTML = `<i class="bi bi-exclamation-triangle-fill me-1"></i> Cannot be less than previous (${prevVal.toFixed(2)})`;
                    errorDiv.style.display = 'block';
                }
            } else {
                currInput.classList.remove('is-invalid');
                if (errorDiv) {
                    errorDiv.style.display = 'none';
                }
            }
        }

        prevInput.addEventListener('input', () => {
            validateReadings();
            recalculate();
        });
        currInput.addEventListener('input', () => {
            validateReadings();
            recalculate();
        });
        usageInput.addEventListener('input', recalculate);
    });

    // Form submit validation safeguard
    const form = document.getElementById('billingForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            let hasError = false;
            submeterRows.forEach(row => {
                const prevInput = row.querySelector('.submeter-prev');
                const currInput = row.querySelector('.submeter-curr');
                const prevVal = parseFloat(prevInput.value) || 0;
                const currVal = parseFloat(currInput.value);

                if (!isNaN(currVal) && currVal < prevVal && currVal > 0) {
                    hasError = true;
                    currInput.classList.add('is-invalid');
                }
            });

            if (hasError) {
                e.preventDefault();
                alert('Please correct invalid submeter readings: Current reading cannot be less than previous reading.');
            }
        });
    }

    // Run initial calculations & friendly date displays
    updateFriendlyDateDisplays();
    recalculate();
});
</script>
<?= $this->endSection() ?>
