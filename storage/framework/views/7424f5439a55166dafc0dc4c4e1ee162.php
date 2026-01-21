<?php $__env->startSection('css'); ?>
    <!--- Internal Select2 css-->
    <link href="<?php echo e(URL::asset('assets/plugins/select2/css/select2.min.css'), false); ?>" rel="stylesheet">
    <!---Internal Fileupload css-->
    <link href="<?php echo e(URL::asset('assets/plugins/fileuploads/css/fileupload.css'), false); ?>" rel="stylesheet" type="text/css" />
    <!---Internal Fancy uploader css-->
    <link href="<?php echo e(URL::asset('assets/plugins/fancyuploder/fancy_fileupload.css'), false); ?>" rel="stylesheet" />
    <!--Internal Sumoselect css-->
    <link rel="stylesheet" href="<?php echo e(URL::asset('assets/plugins/sumoselect/sumoselect-rtl.css'), false); ?>">
    <!--Internal  TelephoneInput css-->
    <link rel="stylesheet" href="<?php echo e(URL::asset('assets/plugins/telephoneinput/telephoneinput-rtl.css'), false); ?>">

    <!-- Lightbox CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">

    <style>
        .img-thumbnail {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 5px;
            transition: 0.3s;
        }

        .img-thumbnail:hover {
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
        }

        .invoice-header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            margin-bottom: 20px;
        }

        .invoice-attachment {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #dee2e6;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .no-attachment {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 120px;
            height: 120px;
            border: 1px dashed #ccc;
            border-radius: 4px;
            color: #6c757d;
            font-size: 14px;
            text-align: center;
        }

        .info-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 1px solid #e9ecef;
        }

        .info-item {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f5f5f5;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 16px;
            color: white;
            background-color: #007bff;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .info-value {
            font-size: 16px;
            color: #495057;
            font-weight: 500;
        }

        .empty-value {
            color: #ccc;
            font-style: italic;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #495057;
            margin-bottom: 15px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-active {
            background-color: #28a745;
            color: white;
        }

        .status-pending {
            background-color: #ffc107;
            color: #212529;
        }

        .status-completed {
            background-color: #007bff;
            color: white;
        }

        .status-default {
            background-color: #6c757d;
            color: white;
        }

        .invoice-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .value-badge {
            background-color: #28a745;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .export-buttons {
            margin-bottom: 20px;
        }

        .export-buttons .btn {
            margin: 0 2px;
            transition: all 0.3s ease;
        }

        .export-buttons .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        /* Export Button Styles */
        .btn-group .btn {
            border-radius: 0;
            border-right: 1px solid rgba(255,255,255,0.2);
        }

        .btn-group .btn:first-child {
            border-top-left-radius: 4px;
            border-bottom-left-radius: 4px;
        }

        .btn-group .btn:last-child {
            border-top-right-radius: 4px;
            border-bottom-right-radius: 4px;
            border-right: none;
        }

        .btn-loading {
            position: relative;
            pointer-events: none;
        }

        @media (max-width: 768px) {
            .btn-group {
                flex-direction: column;
                width: 100%;
            }

            .btn-group .btn {
                border-radius: 4px !important;
                margin-bottom: 5px;
                border-right: none;
            }

            .d-flex.my-xl-auto {
                flex-direction: column;
                align-items: stretch;
            }
        }

        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .card-body {
            padding: 2rem;
        }

        .control-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }

        @media (max-width: 768px) {
            .invoice-header {
                text-align: center;
                padding: 15px;
            }

            .invoice-name {
                font-size: 1.5rem;
            }

            .info-card {
                padding: 15px;
            }

            .export-buttons .btn {
                margin-bottom: 5px;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('title'); ?>
    Invoice Details - <?php echo e($invoice->invoice_number, false); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-header'); ?>
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Invoices</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Invoice Details</span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">
            <div class="pr-1 mb-3 mb-xl-0">
                <button type="button" class="btn btn-warning btn-icon ml-2 no-print" onclick="window.print();">
                    <i class="mdi mdi-printer"></i>
                </button>
            </div>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit invoice')): ?>
                <div class="pr-1 mb-3 mb-xl-0">
                    <a href="<?php echo e(route('invoices.edit', $invoice->id), false); ?>" class="btn btn-primary btn-icon ml-2 no-print">
                        <i class="mdi mdi-pencil"></i>
                    </a>
                </div>
            <?php endif; ?>
            <div class="pr-1 mb-3 mb-xl-0">
                <a href="<?php echo e(route('invoices.index'), false); ?>" class="btn btn-secondary btn-icon ml-2 no-print">
                    <i class="mdi mdi-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Export Buttons -->
    <div class="export-buttons text-right mb-3 no-print">
        <div class="btn-group">
            <button type="button" class="btn btn-success btn-sm" onclick="exportToPDF()">
                <i class="fas fa-file-pdf mr-1"></i> PDF
            </button>
            <button type="button" class="btn btn-primary btn-sm" onclick="exportToExcel()">
                <i class="fas fa-file-excel mr-1"></i> Excel
            </button>
            
            <button type="button" class="btn btn-warning btn-sm" onclick="printInvoice()">
                <i class="fas fa-print mr-1"></i> Print
            </button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="shareInvoice()">
                <i class="fas fa-share mr-1"></i> Share
            </button>
        </div>
    </div>

    <?php if(session()->has('delete')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><?php echo e(session()->get('delete'), false); ?></strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- row -->
    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-body">
                    <!-- Invoice Header -->
                    <div class="invoice-header">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center mb-3 mb-md-0">
                                <!-- Invoice Copy Attachment -->
                                <?php if($invoice->invoice_copy_path): ?>
                                    <?php
                                        $filePath = '../storge/' . $invoice->invoice_copy_path;
                                        $fileExtension = pathinfo($invoice->invoice_copy_path, PATHINFO_EXTENSION);
                                        $isImage = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    ?>

                                    <?php if($isImage): ?>
                                        <a href="<?php echo e(asset($filePath), false); ?>" data-lightbox="gallery-<?php echo e($invoice->id, false); ?>"
                                           data-title="Invoice Copy - <?php echo e($invoice->invoice_number, false); ?>" title="Click to view full size">
                                            <img src="<?php echo e(asset($filePath), false); ?>"
                                                 class="img-thumbnail invoice-attachment"
                                                 alt="Invoice Copy"
                                                 title="Invoice Copy - Click to enlarge">
                                        </a>
                                        <small class="d-block text-primary mt-1">Invoice File</small>
                                    <?php else: ?>
                                        <div class="no-attachment">
                                            <a href="<?php echo e(asset($filePath), false); ?>" target="_blank" title="Download Invoice File">
                                                <i class="fas fa-file-alt text-primary" style="font-size: 40px;"></i>
                                                <small class="text-primary d-block mt-2">Invoice File</small>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="no-attachment">
                                        <i class="fas fa-file-alt text-muted" style="font-size: 40px;"></i>
                                        <small class="text-muted d-block mt-2">No File</small>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-10">
                                <h1 class="invoice-name">Invoice #<?php echo e($invoice->invoice_number, false); ?></h1>
                                <div class="invoice-number">
                                    <?php if($invoice->project && $invoice->project->pr_number): ?>
                                        <span class="badge badge-light" style="font-size: 1rem; padding: 8px 12px;">PR: <?php echo e($invoice->project->pr_number, false); ?></span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary" style="font-size: 1rem; padding: 8px 12px;">No Project Number</span>
                                    <?php endif; ?>
                                </div>
                                <?php if($invoice->status): ?>
                                    <div class="mt-2">
                                        <span class="badge badge-info" style="font-size: 0.9rem; padding: 6px 10px;"><?php echo e($invoice->status, false); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Invoice Information -->
                        <div class="col-lg-8">
                            <!-- Basic Information -->
                            <div class="info-card">
                                <h3 class="section-title">
                                    <i class="fas fa-info-circle mr-2"></i>Invoice Information
                                </h3>

                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-hashtag"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Invoice Number</div>
                                        <div class="info-value"><?php echo e($invoice->invoice_number, false); ?></div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-icon" style="background-color: #17a2b8;">
                                        <i class="fas fa-project-diagram"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Project Number (PR)</div>
                                        <div class="info-value"><?php echo e($invoice->project->pr_number ?? 'Not assigned', false); ?></div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-icon" style="background-color: #6f42c1;">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Project Name</div>
                                        <div class="info-value"><?php echo e($invoice->project->name ?? 'No name available', false); ?></div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-icon" style="background-color: #28a745;">
                                        <i class="fas fa-dollar-sign"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Invoice Value</div>
                                        <div class="info-value"><?php echo e(number_format($invoice->value, 2), false); ?> SAR</div>
                                    </div>
                                </div>

                                <?php if($invoice->project && $invoice->project->value): ?>
                                    <div class="info-item">
                                        <div class="info-icon" style="background-color: #fd7e14;">
                                            <i class="fas fa-chart-line"></i>
                                        </div>
                                        <div class="info-content">
                                            <div class="info-label">Project Total Value</div>
                                            <div class="info-value"><?php echo e(number_format($invoice->project->value, 2), false); ?> SAR</div>
                                        </div>
                                    </div>

                                    <div class="info-item">
                                        <div class="info-icon" style="background-color: #e83e8c;">
                                            <i class="fas fa-percentage"></i>
                                        </div>
                                        <div class="info-content">
                                            <div class="info-label">Invoice Percentage</div>
                                            <div class="info-value">
                                                <?php echo e(number_format(($invoice->value / $invoice->project->value) * 100, 2), false); ?>%
                                                <small class="text-muted">(<?php echo e(number_format($invoice->value, 2), false); ?> of <?php echo e(number_format($invoice->project->value, 2), false); ?> SAR)</small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="info-item">
                                    <div class="info-icon" style="background-color: #20c997;">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Status</div>
                                        <div class="info-value"><?php echo e($invoice->status ?: 'No status provided', false); ?></div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-icon" style="background-color: #6f42c1;">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Created At</div>
                                        <div class="info-value"><?php echo e($invoice->created_at->format('Y-m-d H:i:s'), false); ?></div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-icon" style="background-color: #ffc107;">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Last Updated</div>
                                        <div class="info-value"><?php echo e($invoice->updated_at->format('Y-m-d H:i:s'), false); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Invoice File Preview -->
                        <div class="col-lg-4">
                            <div class="info-card">
                                <h3 class="section-title">
                                    <i class="fas fa-file-invoice mr-2"></i>Invoice Copy
                                </h3>

                                <?php if($invoice->invoice_copy_path): ?>
                                    <?php
                                        $filePath = '../storge/' . $invoice->invoice_copy_path;
                                        $fileExtension = pathinfo($invoice->invoice_copy_path, PATHINFO_EXTENSION);
                                        $isImage = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    ?>

                                    <?php if($isImage): ?>
                                        <div class="text-center mb-3">
                                            <a href="<?php echo e(asset($filePath), false); ?>" data-lightbox="invoice-preview" data-title="Invoice Copy - <?php echo e($invoice->invoice_number, false); ?>">
                                                <img src="<?php echo e(asset($filePath), false); ?>" alt="Invoice Copy" class="img-fluid" style="max-height: 300px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                            </a>
                                        </div>
                                        <div class="text-center">
                                            <a href="<?php echo e(asset($filePath), false); ?>" target="_blank" class="btn btn-primary btn-block">
                                                <i class="fas fa-eye"></i> View Full Image
                                            </a>
                                            <a href="<?php echo e(asset($filePath), false); ?>" download class="btn btn-success btn-block mt-2">
                                                <i class="fas fa-download"></i> Download Image
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center mb-3">
                                            <div style="padding: 40px; background-color: #f8f9fa; border-radius: 8px;">
                                                <i class="fas fa-file-pdf fa-5x text-danger mb-3"></i>
                                                <h5>PDF Document</h5>
                                                <p class="text-muted"><?php echo e($invoice->invoice_copy_path, false); ?></p>
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <a href="<?php echo e(asset($filePath), false); ?>" target="_blank" class="btn btn-danger btn-block">
                                                <i class="fas fa-eye"></i> View PDF
                                            </a>
                                            <a href="<?php echo e(asset($filePath), false); ?>" download class="btn btn-success btn-block mt-2">
                                                <i class="fas fa-download"></i> Download PDF
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <div class="mt-3">
                                        <div class="info-item">
                                            <div class="info-icon" style="background-color: #6c757d;">
                                                <i class="fas fa-file"></i>
                                            </div>
                                            <div class="info-content">
                                                <div class="info-label">File Name</div>
                                                <div class="info-value" style="font-size: 12px; word-break: break-all;"><?php echo e($invoice->invoice_copy_path, false); ?></div>
                                            </div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-icon" style="background-color: #17a2b8;">
                                                <i class="fas fa-code"></i>
                                            </div>
                                            <div class="info-content">
                                                <div class="info-label">File Type</div>
                                                <div class="info-value"><?php echo e(strtoupper($fileExtension), false); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-file-times fa-5x text-muted mb-3"></i>
                                        <h5 class="text-muted">No Invoice Copy Available</h5>
                                        <p class="text-muted">No file has been uploaded for this invoice.</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Quick Actions -->
                            <div class="info-card">
                                <h3 class="section-title">
                                    <i class="fas fa-bolt mr-2"></i>Quick Actions
                                </h3>

                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit invoice')): ?>
                                    <a href="<?php echo e(route('invoices.edit', $invoice->id), false); ?>" class="btn btn-info btn-block mb-2">
                                        <i class="fas fa-edit"></i> Edit Invoice
                                    </a>
                                <?php endif; ?>

                                <a href="<?php echo e(route('invoices.index'), false); ?>" class="btn btn-secondary btn-block mb-2">
                                    <i class="fas fa-list"></i> Back to List
                                </a>

                                <?php if($invoice->project): ?>
                                    <a href="<?php echo e(route('projects.show', $invoice->project->id), false); ?>" class="btn btn-primary btn-block mb-2">
                                        <i class="fas fa-project-diagram"></i> View Project
                                    </a>
                                <?php endif; ?>

                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete invoice')): ?>
                                    <button type="button" class="btn btn-danger btn-block" onclick="confirmDelete()">
                                        <i class="fas fa-trash"></i> Delete Invoice
                                    </button>

                                    <form id="delete-form" action="<?php echo e(route('invoices.destroy', $invoice->id), false); ?>" method="POST" style="display: none;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <!-- Lightbox JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

    <!-- Export Functions -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
        // Export to PDF
        function exportToPDF() {
            const { jsPDF } = window.jspdf;
            const element = document.querySelector('.card-body');

            html2canvas(element, {
                scale: 2,
                logging: false,
                useCORS: true
            }).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF('p', 'mm', 'a4');
                const imgWidth = 210;
                const imgHeight = canvas.height * imgWidth / canvas.width;

                pdf.addImage(imgData, 'PNG', 0, 0, imgWidth, imgHeight);
                pdf.save('invoice-<?php echo e($invoice->invoice_number, false); ?>.pdf');
            });
        }

        // Export to Excel
        function exportToExcel() {
            const data = [
                ['Invoice Number', '<?php echo e($invoice->invoice_number, false); ?>'],
                ['Project Number', '<?php echo e($invoice->project->pr_number ?? "N/A", false); ?>'],
                ['Project Name', '<?php echo e($invoice->project->name ?? "N/A", false); ?>'],
                ['Invoice Value', '<?php echo e(number_format($invoice->value, 2), false); ?> SAR'],
                <?php if($invoice->project && $invoice->project->value): ?>
                ['Project Total Value', '<?php echo e(number_format($invoice->project->value, 2), false); ?> SAR'],
                ['Invoice Percentage', '<?php echo e(number_format(($invoice->value / $invoice->project->value) * 100, 2), false); ?>%'],
                <?php endif; ?>
                ['Status', '<?php echo e($invoice->status, false); ?>'],
                ['Created At', '<?php echo e($invoice->created_at->format("Y-m-d H:i:s"), false); ?>'],
                ['Updated At', '<?php echo e($invoice->updated_at->format("Y-m-d H:i:s"), false); ?>']
            ];

            const ws = XLSX.utils.aoa_to_sheet(data);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Invoice Details');
            XLSX.writeFile(wb, 'invoice-<?php echo e($invoice->invoice_number, false); ?>.xlsx');
        }

        // Export to CSV
        // function exportToCSV() {
        //     const data = [
        //         ['Field', 'Value'],
        //         ['Invoice Number', '<?php echo e($invoice->invoice_number, false); ?>'],
        //         ['Project Number', '<?php echo e($invoice->project->pr_number ?? "N/A", false); ?>'],
        //         ['Project Name', '<?php echo e($invoice->project->name ?? "N/A", false); ?>'],
        //         ['Invoice Value', '<?php echo e(number_format($invoice->value, 2), false); ?> SAR'],
        //         <?php if($invoice->project && $invoice->project->value): ?>
        //         ['Project Total Value', '<?php echo e(number_format($invoice->project->value, 2), false); ?> SAR'],
        //         ['Invoice Percentage', '<?php echo e(number_format(($invoice->value / $invoice->project->value) * 100, 2), false); ?>%'],
        //         <?php endif; ?>
        //         ['Status', '<?php echo e($invoice->status, false); ?>'],
        //         ['Created At', '<?php echo e($invoice->created_at->format("Y-m-d H:i:s"), false); ?>'],
        //         ['Updated At', '<?php echo e($invoice->updated_at->format("Y-m-d H:i:s"), false); ?>']
        //     ];

        //     const csv = data.map(row => row.join(',')).join('\n');
        //     const blob = new Blob([csv], { type: 'text/csv' });
        //     const url = window.URL.createObjectURL(blob);
        //     const a = document.createElement('a');
        //     a.href = url;
        //     a.download = 'invoice-<?php echo e($invoice->invoice_number, false); ?>.csv';
        //     a.click();
        // }

        // Print Invoice
        function printInvoice() {
            window.print();
        }

        // Share Invoice
        function shareInvoice() {
            if (navigator.share) {
                navigator.share({
                    title: 'Invoice #<?php echo e($invoice->invoice_number, false); ?>',
                    text: 'Check out this invoice details',
                    url: window.location.href
                }).catch(err => console.log('Error sharing:', err));
            } else {
                // Fallback: Copy to clipboard
                navigator.clipboard.writeText(window.location.href).then(() => {
                    alert('Link copied to clipboard!');
                });
            }
        }

        // Confirm Delete
        function confirmDelete() {
            if (confirm('Are you sure you want to delete this invoice? This action cannot be undone.')) {
                document.getElementById('delete-form').submit();
            }
        }

        // Lightbox Configuration
        lightbox.option({
            'resizeDuration': 200,
            'wrapAround': true,
            'albumLabel': 'Image %1 of %2'
        });
    </script>

    <style>
        @media print {
            /* Hide navigation elements */
            .breadcrumb-header,
            .btn-group,
            .export-buttons,
            .no-print {
                display: none !important;
            }

            /* Hide buttons inside cards */
            .btn,
            button {
                display: none !important;
            }

            /* Hide Quick Actions card completely when printing */
            .info-card:has(.fa-bolt) {
                display: none !important;
            }

            /* Clean card appearance */
            .card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                page-break-inside: avoid;
            }

            /* Optimize page layout */
            body {
                margin: 0;
                padding: 10px;
            }

            /* Ensure invoice header prints nicely */
            .invoice-header {
                border: 2px solid #677eea;
                page-break-inside: avoid;
            }

            /* Make info cards printer-friendly */
            .info-card {
                page-break-inside: avoid;
                margin-bottom: 15px;
            }

            .info-item {
                page-break-inside: avoid;
            }

            /* Adjust colors for print */
            .info-icon {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Ensure badges print with colors */
            .badge,
            .type-badge,
            .value-badge {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u529171191/domains/mdsjedpr.com/public_html/resources/views/dashboard/invoice/show.blade.php ENDPATH**/ ?>