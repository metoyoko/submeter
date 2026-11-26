<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Billing Summary - <?= esc($cycle['cycle_name']) ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- html2canvas -->
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <style>
        body {
            background-color: #f1f5f9;
            color: #0f172a;
            font-family: system-ui, -apple-system, sans-serif;
            padding: 2rem 0;
        }
        .summary-sheet {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            margin: 0 auto;
            padding: 2.5rem;
            border: 1px solid #e2e8f0;
        }
        @media print {
            body {
                background: none;
                padding: 0;
            }
            .summary-sheet {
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

    <div class="container text-center mb-4 no-print">
        <div class="d-inline-flex flex-wrap gap-2 justify-content-center">
            <button type="button" onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-printer me-2"></i> Print Master Summary
            </button>
            <button type="button" id="saveSummaryJpgBtn" class="btn btn-success rounded-pill px-4 shadow-sm">
                <i class="bi bi-file-earmark-image me-2"></i> Save as Image (JPG)
            </button>
            <button type="button" onclick="window.close()" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                Close
            </button>
        </div>
    </div>

    <div class="summary-sheet" id="summarySheet">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <span class="badge <?= $cycle['meter_type'] === 'electricity' ? 'bg-warning text-dark' : 'bg-info text-white' ?> text-uppercase mb-1">
                    Master <?= ucfirst($cycle['meter_type']) ?> Statement
                </span>
                <h3 class="fw-bold mb-0"><?= esc($cycle['cycle_name']) ?></h3>
                <div class="text-muted small mt-1">Source Meter: <?= esc($cycle['meter_name']) ?></div>
            </div>
            <div class="text-end">
                <div class="fw-bold text-dark fs-5"><?= esc($user['name']) ?></div>
                <div class="text-muted small">Billing Date: <?= date('F d, Y', strtotime($cycle['billing_date'])) ?></div>
                <?php if (!empty($cycle['due_date'])): ?>
                    <div class="text-danger small fw-semibold">Due Date: <?= date('F d, Y', strtotime($cycle['due_date'])) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Main Utility Figures -->
        <div class="row g-3 mb-4 text-center">
            <div class="col-3">
                <div class="p-3 bg-light rounded border">
                    <span class="text-muted small d-block">Main Bill Amount</span>
                    <strong class="fs-5 text-dark">₱<?= number_format($cycle['total_amount'], 2) ?></strong>
                </div>
            </div>
            <div class="col-3">
                <div class="p-3 bg-light rounded border">
                    <span class="text-muted small d-block">Main Consumption</span>
                    <strong class="fs-5 text-dark"><?= number_format($cycle['total_consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?></strong>
                </div>
            </div>
            <div class="col-3">
                <div class="p-3 bg-light rounded border">
                    <span class="text-muted small d-block">Effective Rate</span>
                    <strong class="fs-5 text-dark">₱<?= number_format($cycle['effective_rate'], 4) ?></strong>
                </div>
            </div>
            <div class="col-3">
                <div class="p-3 bg-light rounded border">
                    <span class="text-muted small d-block">Equal Discrepancy</span>
                    <strong class="fs-5 text-primary">₱<?= number_format($cycle['discrepancy_share_per_submeter'], 2) ?> / unit</strong>
                </div>
            </div>
        </div>

        <!-- Breakdown Table -->
        <table class="table table-bordered align-middle mb-4">
            <thead class="table-light small text-uppercase">
                <tr>
                    <th>Submeter</th>
                    <th class="text-end">Prev</th>
                    <th class="text-end">Curr</th>
                    <th class="text-end">Usage (<?= esc($cycle['meter_unit']) ?>)</th>
                    <th class="text-end">Base (₱)</th>
                    <th class="text-end">Discrepancy (₱)</th>
                    <th class="text-end">Total Due (₱)</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sumBase = 0;
                $sumDiscrepancy = 0;
                $sumTotal = 0;
                ?>
                <?php foreach ($items as $item): 
                    $sumBase += $item['base_amount'];
                    $sumDiscrepancy += $item['discrepancy_share'];
                    $sumTotal += $item['total_amount_due'];
                ?>
                    <tr>
                        <td>
                            <strong><?= esc($item['submeter_name']) ?></strong>
                            <?php if (!empty($item['submeter_desc'])): ?>
                                <div class="text-muted small"><?= esc($item['submeter_desc']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="text-end"><?= number_format($item['previous_reading'], 2) ?></td>
                        <td class="text-end"><?= number_format($item['current_reading'], 2) ?></td>
                        <td class="text-end fw-semibold"><?= number_format($item['consumption'], 2) ?></td>
                        <td class="text-end"><?= number_format($item['base_amount'], 2) ?></td>
                        <td class="text-end text-primary">+<?= number_format($item['discrepancy_share'], 2) ?></td>
                        <td class="text-end fw-bold"><?= number_format($item['total_amount_due'], 2) ?></td>
                        <td class="text-center">
                            <?php if ($item['payment_status'] === 'paid'): ?>
                                <span class="badge bg-success">PAID</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">UNPAID</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td>TOTALS</td>
                    <td colspan="2"></td>
                    <td class="text-end"><?= number_format($cycle['total_submeter_consumption'], 2) ?></td>
                    <td class="text-end">₱<?= number_format($sumBase, 2) ?></td>
                    <td class="text-end text-primary">₱<?= number_format($sumDiscrepancy, 2) ?></td>
                    <td class="text-end text-success fs-5">₱<?= number_format($sumTotal, 2) ?></td>
                    <td class="text-center small text-muted">Balanced</td>
                </tr>
            </tfoot>
        </table>

        <!-- Summary Note -->
        <div class="p-3 bg-light rounded border small mb-4">
            <strong>Calculation Summary:</strong>
            Main Bill Amount: ₱<?= number_format($cycle['total_amount'], 2) ?> &bull; 
            Main Consumption: <?= number_format($cycle['total_consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?> &bull; 
            Total Submeter Usage: <?= number_format($cycle['total_submeter_consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?> &bull; 
            Discrepancy: <?= number_format($cycle['discrepancy_consumption'], 2) ?> <?= esc($cycle['meter_unit']) ?> (₱<?= number_format($cycle['discrepancy_amount'], 2) ?>) divided equally among <?= $cycle['submeter_count'] ?> submeters = ₱<?= number_format($cycle['discrepancy_share_per_submeter'], 2) ?> each.
        </div>

        <div class="row pt-4 border-top mt-4">
            <div class="col-6">
                <span class="text-muted small d-block mb-4">Certified correct by:</span>
                <div class="border-bottom border-dark w-75 mb-1"></div>
                <span class="small fw-semibold"><?= esc($user['name']) ?> (Owner / Master Billing)</span>
            </div>
            <div class="col-6 text-end">
                <span class="text-muted small d-block">Generated on: <?= date('Y-m-d H:i:s') ?></span>
            </div>
        </div>
    </div>

    <!-- JavaScript to Export Summary as High-Resolution JPG -->
    <script>
        document.getElementById('saveSummaryJpgBtn').addEventListener('click', function () {
            const btn = this;
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Generating JPG...';

            const element = document.getElementById('summarySheet');
            const cycleName = "<?= esc(preg_replace('/[^a-zA-Z0-9_-]/', '_', $cycle['cycle_name'])) ?>";
            const fileName = 'Master-Summary-' + cycleName + '.jpg';

            html2canvas(element, {
                scale: 2,
                backgroundColor: '#ffffff',
                useCORS: true,
                logging: false,
                scrollX: 0,
                scrollY: 0
            }).then(canvas => {
                const imgData = canvas.toDataURL('image/jpeg', 0.95);
                const link = document.createElement('a');
                link.download = fileName;
                link.href = imgData;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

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
