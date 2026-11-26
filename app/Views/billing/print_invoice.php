<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utility Bill Slip - <?= esc($item['submeter_name']) ?> - <?= esc($cycle['cycle_name']) ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- html2canvas for Save as Image -->
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <style>
        body {
            background-color: #f1f5f9;
            color: #0f172a;
            font-family: system-ui, -apple-system, sans-serif;
            padding: 2rem 0;
        }
        .bill-slip {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.1);
            max-width: 650px;
            margin: 0 auto;
            padding: 2.5rem;
            border: 1px solid #e2e8f0;
        }
        .slip-header {
            border-bottom: 2px dashed #cbd5e1;
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .slip-footer {
            border-top: 2px dashed #cbd5e1;
            padding-top: 1.5rem;
            margin-top: 1.5rem;
        }
        .total-box {
            background: #f8fafc;
            border: 2px solid #0f172a;
            border-radius: 10px;
            padding: 1.25rem;
        }
        @media print {
            body {
                background: none;
                padding: 0;
            }
            .bill-slip {
                border: none;
                box-shadow: none;
                padding: 1rem;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Controls for printing and image export -->
    <div class="container text-center mb-4 no-print">
        <div class="d-inline-flex flex-wrap gap-2 justify-content-center">
            <button type="button" onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-printer me-2"></i> Print This Bill Slip
            </button>
            <button type="button" id="saveJpgBtn" class="btn btn-success rounded-pill px-4 shadow-sm">
                <i class="bi bi-file-earmark-image me-2"></i> Save as Image (JPG)
            </button>
            <button type="button" onclick="window.close()" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                Close
            </button>
        </div>
    </div>

    <div class="bill-slip" id="invoiceSlip">
        <!-- Header -->
        <div class="slip-header d-flex justify-content-between align-items-start">
            <div>
                <span class="badge <?= $cycle['meter_type'] === 'electricity' ? 'bg-warning text-dark' : 'bg-info text-white' ?> text-uppercase mb-1">
                    <?= ucfirst($cycle['meter_type']) ?> Submeter Statement
                </span>
                <h4 class="fw-bold mb-0">UTILITY BILL STATEMENT</h4>
                <div class="text-muted small mt-1">Cycle: <strong><?= esc($cycle['cycle_name']) ?></strong></div>
            </div>
            <div class="text-end">
                <div class="fw-bold fs-5 text-dark"><?= esc($user['name']) ?></div>
                <div class="text-muted small">Property Owner / Landlord</div>
                <div class="text-muted small">Date: <?= date('M d, Y', strtotime($cycle['billing_date'])) ?></div>
                <?php if (!empty($cycle['due_date'])): ?>
                    <div class="text-danger fw-semibold small">Due: <?= date('M d, Y', strtotime($cycle['due_date'])) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tenant / Submeter Details -->
        <div class="row g-3 mb-4">
            <div class="col-6">
                <span class="text-muted small d-block">Billed To (Submeter):</span>
                <strong class="fs-5 text-dark"><?= esc($item['submeter_name']) ?></strong>
                <?php if (!empty($item['submeter_desc'])): ?>
                    <div class="text-muted small"><?= esc($item['submeter_desc']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-6 text-end">
                <span class="text-muted small d-block">Main Meter Source:</span>
                <strong class="text-dark"><?= esc($cycle['meter_name']) ?></strong>
                <div class="text-muted small">
                    <?= !empty($cycle['account_number']) ? 'Account #: ' . esc($cycle['account_number']) : 'Main Provider Meter' ?>
                </div>
            </div>
        </div>

        <!-- Consumption Table -->
        <table class="table table-bordered mb-4">
            <thead class="table-light small text-uppercase">
                <tr>
                    <th>Previous Reading</th>
                    <th>Current Reading</th>
                    <th>Usage (<?= esc($cycle['meter_unit']) ?>)</th>
                    <th class="text-end">Effective Rate</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= number_format($item['previous_reading'], 2) ?></td>
                    <td class="fw-semibold"><?= number_format($item['current_reading'], 2) ?></td>
                    <td class="fw-bold text-primary"><?= number_format($item['consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?></td>
                    <td class="text-end">₱<?= number_format($cycle['effective_rate'], 4) ?> / <?= esc($cycle['meter_unit']) ?></td>
                </tr>
            </tbody>
        </table>

        <!-- Charges Breakdown -->
        <div class="mb-4">
            <h6 class="fw-bold text-uppercase small text-muted mb-2">Cost Breakdown</h6>
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span>Submeter Base Consumption (<?= number_format($item['consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?> &times; ₱<?= number_format($cycle['effective_rate'], 4) ?>):</span>
                <span class="fw-semibold">₱<?= number_format($item['base_amount'], 2) ?></span>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom">
                <div>
                    <span>Equal Discrepancy Allocation:</span>
                    <div class="text-muted small fst-italic">
                        Remaining discrepancy (₱<?= number_format($cycle['discrepancy_amount'], 2) ?>) divided equally by <?= $cycle['submeter_count'] ?> submeters
                    </div>
                </div>
                <span class="fw-semibold text-primary">+₱<?= number_format($item['discrepancy_share'], 2) ?></span>
            </div>
        </div>

        <!-- Total Payable Box -->
        <div class="total-box d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="text-muted small text-uppercase fw-bold d-block">TOTAL AMOUNT DUE</span>
                <span class="small text-muted">
                    Payment Status: 
                    <?php if ($item['payment_status'] === 'paid'): ?>
                        <strong class="text-success"><i class="bi bi-check-circle-fill"></i> PAID</strong>
                        <?php if ($item['paid_at']): ?> (<?= date('M d, Y', strtotime($item['paid_at'])) ?>)<?php endif; ?>
                    <?php else: ?>
                        <strong class="text-danger"><i class="bi bi-clock"></i> UNPAID</strong>
                    <?php endif; ?>
                </span>
            </div>
            <div class="text-end">
                <span class="fs-2 fw-bold text-dark">₱<?= number_format($item['total_amount_due'], 2) ?></span>
            </div>
        </div>

        <!-- Sign-off footer -->
        <div class="slip-footer">
            <div class="row pt-2">
                <div class="col-6">
                    <span class="text-muted small d-block mb-4">Prepared by (Landlord):</span>
                    <div class="border-bottom border-dark w-75 mb-1"></div>
                    <span class="small fw-semibold"><?= esc($user['name']) ?></span>
                </div>
                <div class="col-6 text-end">
                    <span class="text-muted small d-block mb-4">Received / Acknowledged by:</span>
                    <div class="border-bottom border-dark w-75 ms-auto mb-1"></div>
                    <span class="small fw-semibold"><?= esc($item['submeter_name']) ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript to Export Element as High-Resolution JPG -->
    <script>
        document.getElementById('saveJpgBtn').addEventListener('click', function () {
            const btn = this;
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Generating JPG...';

            const element = document.getElementById('invoiceSlip');
            
            // Clean filename
            const submeterName = "<?= esc(preg_replace('/[^a-zA-Z0-9_-]/', '_', $item['submeter_name'])) ?>";
            const cycleName = "<?= esc(preg_replace('/[^a-zA-Z0-9_-]/', '_', $cycle['cycle_name'])) ?>";
            const fileName = 'Bill-Slip-' + submeterName + '-' + cycleName + '.jpg';

            html2canvas(element, {
                scale: 2, // 2x scale for ultra crisp high-res image
                backgroundColor: '#ffffff',
                useCORS: true,
                logging: false,
                scrollX: 0,
                scrollY: 0
            }).then(canvas => {
                // Convert canvas to JPG with 95% quality
                const imgData = canvas.toDataURL('image/jpeg', 0.95);
                
                // Trigger download
                const link = document.createElement('a');
                link.download = fileName;
                link.href = imgData;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

                // Restore button state
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check-lg me-2"></i> Saved as JPG!';
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                }, 2500);
            }).catch(err => {
                console.error('Error generating image:', err);
                alert('Could not generate JPG image. Please try again.');
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        });
    </script>

</body>
</html>
