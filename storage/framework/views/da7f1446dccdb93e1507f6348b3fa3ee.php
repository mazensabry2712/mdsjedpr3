<?php $__env->startSection('css'); ?>
    <style>
        .info-card {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        .info-card h2 {
            font-size: 2rem;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .info-card p {
            font-size: 1.1rem;
            margin: 0;
            opacity: 0.95;
        }
        .detail-box {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #007bff;
        }
        .detail-box h5 {
            color: #007bff;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1.2rem;
        }
        .detail-item {
            margin-bottom: 15px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .detail-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        .detail-label {
            font-weight: 600;
            color: #495057;
            display: inline-block;
            min-width: 150px;
        }
        .detail-value {
            color: #212529;
        }
        .status-badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
        }
        .status-open {
            background: #6ea8fe;
            color: #fff;
        }
        .status-closed {
            background: #0d6efd;
            color: #fff;
        }
        .impact-badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
        }
        .impact-low {
            background: #0d6efd;
            color: #fff;
        }
        .impact-med {
            background: #0dcaf0;
            color: #fff;
        }
        .impact-high {
            background: #6ea8fe;
            color: #fff;
        }
        .action-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .action-card h5 {
            color: #495057;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .btn-action {
            width: 100%;
            margin-bottom: 10px;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .risk-content {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
            white-space: pre-wrap;
            word-wrap: break-word;
            line-height: 1.8;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .info-card {
                background: #667eea !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('title'); ?>
    Risk Details
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-header'); ?>
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Risks</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Risk Details</span>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <!-- Main Content -->
        <div class="col-xl-9 col-lg-8">
            <!-- Header Card -->
            <div class="info-card">
                <h2><i class="fas fa-exclamation-triangle"></i> <?php echo e($risks->project->name, false); ?></h2>
                <p><strong>PR#:</strong> <?php echo e($risks->project->pr_number, false); ?></p>
            </div>

            <!-- Risk Details -->
            <div class="detail-box">
                <h5><i class="fas fa-info-circle"></i> Risk Information</h5>

                <div class="detail-item">
                    <span class="detail-label"><i class="fas fa-hashtag"></i> PR Number:</span>
                    <span class="detail-value"><?php echo e($risks->project->pr_number, false); ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label"><i class="fas fa-project-diagram"></i> Project Name:</span>
                    <span class="detail-value"><?php echo e($risks->project->name, false); ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label"><i class="fas fa-chart-line"></i> Impact:</span>
                    <span class="detail-value">
                        <?php if($risks->impact == 'low'): ?>
                            <span class="impact-badge impact-low"><i class="fas fa-arrow-down"></i> Low</span>
                        <?php elseif($risks->impact == 'med'): ?>
                            <span class="impact-badge impact-med"><i class="fas fa-minus"></i> Medium</span>
                        <?php else: ?>
                            <span class="impact-badge impact-high"><i class="fas fa-arrow-up"></i> High</span>
                        <?php endif; ?>
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label"><i class="fas fa-user"></i> Owner:</span>
                    <span class="detail-value"><?php echo e($risks->owner ?? 'N/A', false); ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label"><i class="fas fa-flag"></i> Status:</span>
                    <span class="detail-value">
                        <?php if($risks->status == 'open'): ?>
                            <span class="status-badge status-open"><i class="fas fa-folder-open"></i> Open</span>
                        <?php else: ?>
                            <span class="status-badge status-closed"><i class="fas fa-check-circle"></i> Closed</span>
                        <?php endif; ?>
                    </span>
                </div>
            </div>

            <!-- Risk Description -->
            <div class="detail-box">
                <h5><i class="fas fa-exclamation-circle"></i> Risk/Issue Description</h5>
                <div class="risk-content"><?php echo e($risks->risk, false); ?></div>
            </div>

            <!-- Mitigation Plan -->
            <?php if($risks->mitigation): ?>
            <div class="detail-box">
                <h5><i class="fas fa-shield-alt"></i> Mitigation/Action Plan</h5>
                <div class="risk-content"><?php echo e($risks->mitigation, false); ?></div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="col-xl-3 col-lg-4">
            <!-- Quick Actions -->
            <div class="action-card no-print">
                <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit risks')): ?>
                <a href="<?php echo e(route('risks.edit', $risks->id), false); ?>" class="btn btn-primary btn-action">
                    <i class="fas fa-edit"></i> Edit Risk
                </a>
                <?php endif; ?>
                <a href="<?php echo e(route('risks.index'), false); ?>" class="btn btn-outline-primary btn-action">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete risks')): ?>
                <button type="button" class="btn btn-danger btn-action" data-toggle="modal" data-target="#deleteModal">
                    <i class="fas fa-trash"></i> Delete Risk
                </button>
                <?php endif; ?>
            </div>

            <!-- Export Options -->
            <div class="action-card no-print">
                <h5><i class="fas fa-download"></i> Export</h5>
                <button onclick="exportToPDF()" class="btn btn-primary btn-action">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </button>
                <button onclick="exportToExcel()" class="btn btn-info btn-action">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
                <button onclick="window.print()" class="btn btn-outline-primary btn-action">
                    <i class="fas fa-print"></i> Print
                </button>
            </div>

            <!-- Additional Info -->
            <div class="action-card">
                <h5><i class="fas fa-clock"></i> Risk Info</h5>
                <div class="detail-item">
                    <small class="text-muted">Created:</small><br>
                    <strong><?php echo e($risks->created_at->format('d/m/Y H:i'), false); ?></strong>
                </div>
                <div class="detail-item">
                    <small class="text-muted">Last Updated:</small><br>
                    <strong><?php echo e($risks->updated_at->format('d/m/Y H:i'), false); ?></strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-exclamation-triangle"></i> Confirm Delete</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(url('risks/destroy'), false); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <input type="hidden" name="id" value="<?php echo e($risks->id, false); ?>">
                    <div class="modal-body">
                        <p class="mb-3">Are you sure you want to delete this risk?</p>
                        <div class="alert alert-warning">
                            <strong>Risk:</strong> <?php echo e(Str::limit($risks->risk, 100), false); ?>

                        </div>
                        <p class="text-danger"><strong>This action cannot be undone!</strong></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
        function exportToPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            // Header
            doc.setFillColor(102, 126, 234);
            doc.rect(0, 0, 210, 40, 'F');
            doc.setTextColor(255, 255, 255);
            doc.setFontSize(24);
            doc.text('Risk Details', 105, 20, { align: 'center' });
            doc.setFontSize(12);
            doc.text('<?php echo e($risks->project->name, false); ?>', 105, 30, { align: 'center' });

            // Reset text color
            doc.setTextColor(0, 0, 0);

            let yPos = 50;

            // Risk Information
            doc.setFontSize(16);
            doc.setTextColor(102, 126, 234);
            doc.text('Risk Information', 14, yPos);
            yPos += 10;

            doc.setFontSize(11);
            doc.setTextColor(0, 0, 0);

            const infoData = [
                ['PR Number', '<?php echo e($risks->project->pr_number, false); ?>'],
                ['Project Name', '<?php echo e($risks->project->name, false); ?>'],
                ['Impact', '<?php echo e(ucfirst($risks->impact), false); ?>'],
                ['Owner', '<?php echo e($risks->owner ?? "N/A", false); ?>'],
                ['Status', '<?php echo e(ucfirst($risks->status), false); ?>']
            ];

            doc.autoTable({
                body: infoData,
                startY: yPos,
                theme: 'striped',
                headStyles: { fillColor: [102, 126, 234] },
                margin: { left: 14, right: 14 }
            });

            yPos = doc.lastAutoTable.finalY + 15;

            // Risk Description
            doc.setFontSize(16);
            doc.setTextColor(102, 126, 234);
            doc.text('Risk/Issue Description', 14, yPos);
            yPos += 10;

            doc.setFontSize(11);
            doc.setTextColor(0, 0, 0);
            const riskText = `<?php echo e($risks->risk, false); ?>`;
            const splitRisk = doc.splitTextToSize(riskText, 180);
            doc.text(splitRisk, 14, yPos);
            yPos += (splitRisk.length * 7) + 15;

            <?php if($risks->mitigation): ?>
            // Check if we need a new page
            if (yPos > 250) {
                doc.addPage();
                yPos = 20;
            }

            // Mitigation Plan
            doc.setFontSize(16);
            doc.setTextColor(102, 126, 234);
            doc.text('Mitigation/Action Plan', 14, yPos);
            yPos += 10;

            doc.setFontSize(11);
            doc.setTextColor(0, 0, 0);
            const mitigationText = `<?php echo e($risks->mitigation, false); ?>`;
            const splitMitigation = doc.splitTextToSize(mitigationText, 180);
            doc.text(splitMitigation, 14, yPos);
            <?php endif; ?>

            // Footer
            const pageCount = doc.internal.getNumberOfPages();
            for (let i = 1; i <= pageCount; i++) {
                doc.setPage(i);
                doc.setFontSize(10);
                doc.setTextColor(128, 128, 128);
                doc.text(`Page ${i} of ${pageCount}`, 105, 290, { align: 'center' });
                doc.text('Generated on <?php echo e(date("d/m/Y H:i"), false); ?>', 14, 290);
            }

            doc.save('risk_<?php echo e($risks->id, false); ?>_details.pdf');
        }

        function exportToExcel() {
            const data = [
                ['Risk Details Report'],
                [''],
                ['PR Number', '<?php echo e($risks->project->pr_number, false); ?>'],
                ['Project Name', '<?php echo e($risks->project->name, false); ?>'],
                ['Impact', '<?php echo e(ucfirst($risks->impact), false); ?>'],
                ['Owner', '<?php echo e($risks->owner ?? "N/A", false); ?>'],
                ['Status', '<?php echo e(ucfirst($risks->status), false); ?>'],
                [''],
                ['Risk/Issue Description'],
                ['<?php echo e($risks->risk, false); ?>'],
                [''],
                <?php if($risks->mitigation): ?>
                ['Mitigation/Action Plan'],
                ['<?php echo e($risks->mitigation, false); ?>'],
                [''],
                <?php endif; ?>
                ['Created', '<?php echo e($risks->created_at->format("d/m/Y H:i"), false); ?>'],
                ['Updated', '<?php echo e($risks->updated_at->format("d/m/Y H:i"), false); ?>']
            ];

            const ws = XLSX.utils.aoa_to_sheet(data);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Risk Details');
            XLSX.writeFile(wb, 'risk_<?php echo e($risks->id, false); ?>_details.xlsx');
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u529171191/domains/mdsjedpr.com/public_html/resources/views/dashboard/Risks/show.blade.php ENDPATH**/ ?>