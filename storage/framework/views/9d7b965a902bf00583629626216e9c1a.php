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
        .customer-header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            margin-bottom: 20px;
        }

        .customer-logo {
            width: 120px;
            height: 120px;
            border-radius: 8px;
            border: 2px solid #dee2e6;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .no-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 120px;
            height: 120px;
            border-radius: 8px;
            border: 2px dashed #dee2e6;
            background-color: #f8f9fa;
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

        .type-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .type-gov {
            background-color: #007bff;
            color: white;
        }

        .type-private {
            background-color: #ffc107;
            color: #212529;
        }

        .type-default {
            background-color: #6c757d;
            color: white;
        }

        .customer-name {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
            color: #495057;
        }

        .customer-type {
            margin-top: 10px;
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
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
            .customer-header {
                text-align: center;
                padding: 15px;
            }

            .customer-name {
                font-size: 1.5rem;
            }

            .info-card {
                padding: 15px;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('title'); ?>
    Customer Details - <?php echo e($customer->name, false); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-header'); ?>
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Customers</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Details</span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">
            <!-- Export/Print Buttons -->
            <div class="btn-group mr-3 mb-3 mb-xl-0" role="group" aria-label="Export Options">
                <button type="button" class="btn btn-success btn-sm" onclick="exportToPDF()" title="Export to PDF">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
                <button type="button" class="btn btn-primary btn-sm" onclick="exportToExcel()" title="Export to Excel">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
                
                <button type="button" class="btn btn-warning btn-sm" onclick="printCustomer()" title="Print">
                    <i class="fas fa-print"></i> Print
                </button>
                <button type="button" class="btn btn-secondary btn-sm" onclick="shareCustomer()" title="Share">
                    <i class="fas fa-share-alt"></i> Share
                </button>
            </div>

            <div class="pr-1 mb-3 mb-xl-0">
                <a href="<?php echo e(route('customer.edit', $customer->id), false); ?>" class="btn btn-info btn-icon ml-2">
                    <i class="mdi mdi-pencil"></i>
                </a>
            </div>
            <div class="pr-1 mb-3 mb-xl-0">
                <a href="<?php echo e(route('customer.index'), false); ?>" class="btn btn-warning btn-icon ml-2">
                    <i class="mdi mdi-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session()->has('Add')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong><?php echo e(session()->get('Add'), false); ?></strong>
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
                    <!-- Customer Header -->
                    <div class="customer-header">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center mb-3 mb-md-0">
                                <?php if($customer->logo && file_exists(public_path($customer->logo))): ?>
                                    <a href="<?php echo e(asset($customer->logo), false); ?>" data-lightbox="customer-logo" data-title="<?php echo e($customer->name, false); ?> Logo">
                                        <img src="<?php echo e(asset($customer->logo), false); ?>" alt="<?php echo e($customer->name, false); ?> Logo" class="customer-logo">
                                    </a>
                                <?php else: ?>
                                    <div class="no-logo">
                                        <div>
                                            <i class="fas fa-image fa-2x mb-2"></i>
                                            <div>No Logo</div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-10">
                                <h1 class="customer-name"><?php echo e($customer->name, false); ?></h1>
                                <div class="customer-type">
                                    <?php if($customer->tybe): ?>
                                        <span class="type-badge <?php echo e($customer->tybe == 'GOV' ? 'type-gov' : 'type-private', false); ?>">
                                            <?php echo e($customer->tybe == 'GOV' ? 'Government' : 'Private', false); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="type-badge type-default">Not Specified</span>
                                    <?php endif; ?>
                                </div>
                                <?php if($customer->abb): ?>
                                    <div class="mt-2">
                                        <span class="badge badge-light" style="font-size: 1rem; padding: 8px 12px;"><?php echo e($customer->abb, false); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Customer Information -->
                        <div class="col-lg-8">
                            <!-- Basic Information -->
                            <div class="info-card">
                                <h3 class="section-title">
                                    <i class="fas fa-info-circle mr-2"></i>Basic Information
                                </h3>

                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-sort-numeric-up"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Order Number</div>
                                        <div class="info-value">#<?php echo e($loop_index ?? 1, false); ?></div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Customer Name</div>
                                        <div class="info-value"><?php echo e($customer->name, false); ?></div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Abbreviation</div>
                                        <div class="info-value <?php echo e(!$customer->abb ? 'empty-value' : '', false); ?>">
                                            <?php echo e($customer->abb ?? 'Not provided', false); ?>

                                        </div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-sitemap"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Organization Type</div>
                                        <div class="info-value <?php echo e(!$customer->tybe ? 'empty-value' : '', false); ?>">
                                            <?php if($customer->tybe == 'GOV'): ?>
                                                Government
                                            <?php elseif($customer->tybe == 'PRIVATE'): ?>
                                                Private
                                            <?php else: ?>
                                                Not specified
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <div class="info-card">
                                <h3 class="section-title">
                                    <i class="fas fa-address-book mr-2"></i>Contact Information
                                </h3>

                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Contact Person</div>
                                        <div class="info-value <?php echo e(!$customer->customercontactname ? 'empty-value' : '', false); ?>">
                                            <?php echo e($customer->customercontactname ?? 'Not provided', false); ?>

                                        </div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-briefcase"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Contact Position</div>
                                        <div class="info-value <?php echo e(!$customer->customercontactposition ? 'empty-value' : '', false); ?>">
                                            <?php echo e($customer->customercontactposition ?? 'Not provided', false); ?>

                                        </div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Email Address</div>
                                        <div class="info-value <?php echo e(!$customer->email ? 'empty-value' : '', false); ?>">
                                            <?php if($customer->email): ?>
                                                <a href="mailto:<?php echo e($customer->email, false); ?>" class="text-decoration-none"><?php echo e($customer->email, false); ?></a>
                                            <?php else: ?>
                                                Not provided
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Phone Number</div>
                                        <div class="info-value <?php echo e(!$customer->phone ? 'empty-value' : '', false); ?>">
                                            <?php if($customer->phone): ?>
                                                <a href="tel:<?php echo e($customer->phone, false); ?>" class="text-decoration-none"><?php echo e($customer->phone, false); ?></a>
                                            <?php else: ?>
                                                Not provided
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons & System Info -->
                        <div class="col-lg-4">
                            <!-- Action Buttons -->
                            <div class="info-card">
                                <h3 class="section-title">
                                    <i class="fas fa-cogs mr-2"></i>Actions
                                </h3>

                                <div class="d-flex flex-column">
                                    <a href="<?php echo e(route('customer.edit', $customer->id), false); ?>" class="btn btn-primary mb-2">
                                        <i class="fas fa-edit mr-2"></i>Edit Customer
                                    </a>

                                    <a href="<?php echo e(route('customer.index'), false); ?>" class="btn btn-secondary mb-2">
                                        <i class="fas fa-arrow-left mr-2"></i>Back to List
                                    </a>

                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteModal">
                                        <i class="fas fa-trash mr-2"></i>Delete Customer
                                    </button>
                                </div>
                            </div>

                            <!-- System Information -->
                            <div class="info-card">
                                <h3 class="section-title">
                                    <i class="fas fa-info mr-2"></i>System Info
                                </h3>

                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-calendar-plus"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Created Date</div>
                                        <div class="info-value"><?php echo e($customer->created_at ? $customer->created_at->format('M d, Y') : 'N/A', false); ?></div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-calendar-edit"></i>
                                    </div>
                                    <div class="info-content">
                                        <div class="info-label">Last Updated</div>
                                        <div class="info-value"><?php echo e($customer->updated_at ? $customer->updated_at->format('M d, Y') : 'N/A', false); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Confirm Deletion
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                        <h5>Are you sure you want to delete this customer?</h5>
                        <p class="text-muted">
                            This action cannot be undone. Customer "<strong><?php echo e($customer->name, false); ?></strong>" and all associated data will be permanently removed.
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                    <form action="<?php echo e(route('customer.destroy', $customer->id), false); ?>" method="POST" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i>Delete Customer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <!-- Internal Select2 js-->
    <script src="<?php echo e(URL::asset('assets/plugins/select2/js/select2.min.js'), false); ?>"></script>
    <!--Internal Fileuploads js-->
    <script src="<?php echo e(URL::asset('assets/plugins/fileuploads/js/fileupload.js'), false); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/plugins/fileuploads/js/file-upload.js'), false); ?>"></script>
    <!--Internal Fancy uploader js-->
    <script src="<?php echo e(URL::asset('assets/plugins/fancyuploder/jquery.ui.widget.js'), false); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/plugins/fancyuploder/jquery.fileupload.js'), false); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/plugins/fancyuploder/jquery.iframe-transport.js'), false); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/plugins/fancyuploder/jquery.fancy-fileupload.js'), false); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/plugins/fancyuploder/fancy-uploader.js'), false); ?>"></script>
    <!--Internal  Form-elements js-->
    <script src="<?php echo e(URL::asset('assets/js/advanced-form-elements.js'), false); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/js/select2.js'), false); ?>"></script>
    <!--Internal Sumoselect js-->
    <script src="<?php echo e(URL::asset('assets/plugins/sumoselect/jquery.sumoselect.js'), false); ?>"></script>

    <!-- Lightbox JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

    <!-- Export Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
        $(document).ready(function() {
            // Configure Lightbox
            lightbox.option({
                'resizeDuration': 200,
                'wrapAround': true,
                'albumLabel': "Image %1 of %2"
            });

            // Add loading state to buttons (excluding export buttons)
            $('.btn').on('click', function() {
                if (!$(this).hasClass('btn-danger') &&
                    !$(this).hasClass('close') &&
                    !$(this).hasClass('btn-success') &&
                    !$(this).hasClass('btn-primary') &&
                    !$(this).hasClass('btn-info') &&
                    !$(this).hasClass('btn-warning') &&
                    !$(this).hasClass('btn-secondary') &&
                    !$(this).attr('onclick')) {
                    $(this).prop('disabled', true);
                    const originalText = $(this).html();
                    $(this).html('<i class="fas fa-spinner fa-spin mr-2"></i>Loading...');

                    setTimeout(() => {
                        $(this).prop('disabled', false);
                        $(this).html(originalText);
                    }, 2000);
                }
            });
        });

        // Export to PDF Function
        function exportToPDF() {
            showLoadingButton('PDF');

            try {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();

                // Set font
                doc.setFontSize(20);
                doc.text('Customer Details Report', 20, 30);

                // Customer info
                const customerData = [
                    ['Customer Name', '<?php echo e($customer->name, false); ?>'],
                    ['Abbreviation', '<?php echo e($customer->abb ?? "N/A", false); ?>'],
                    ['Type', '<?php echo e($customer->tybe ?? "N/A", false); ?>'],
                    ['Contact Name', '<?php echo e($customer->customercontactname ?? "N/A", false); ?>'],
                    ['Contact Position', '<?php echo e($customer->customercontactposition ?? "N/A", false); ?>'],
                    ['Email', '<?php echo e($customer->email ?? "N/A", false); ?>'],
                    ['Phone', '<?php echo e($customer->phone ?? "N/A", false); ?>'],
                    ['Generated On', new Date().toLocaleDateString()]
                ];

                doc.setFontSize(12);
                let yPosition = 50;

                customerData.forEach(([label, value]) => {
                    doc.text(`${label}: ${value}`, 20, yPosition);
                    yPosition += 10;
                });

                doc.save(`customer_${slugify('<?php echo e($customer->name, false); ?>')}_${new Date().toISOString().slice(0, 10)}.pdf`);
                showSuccessMessage('PDF exported successfully!');
            } catch (error) {
                console.error('PDF export error:', error);
                printCustomer(); // Fallback to print
                showSuccessMessage('Print dialog opened as alternative!');
            }

            resetButton();
        }

        // Export to Excel Function
        function exportToExcel() {
            showLoadingButton('Excel');

            try {
                const customerData = [
                    ['Field', 'Value'],
                    ['Customer Name', '<?php echo e($customer->name, false); ?>'],
                    ['Abbreviation', '<?php echo e($customer->abb ?? "N/A", false); ?>'],
                    ['Type', '<?php echo e($customer->tybe ?? "N/A", false); ?>'],
                    ['Contact Name', '<?php echo e($customer->customercontactname ?? "N/A", false); ?>'],
                    ['Contact Position', '<?php echo e($customer->customercontactposition ?? "N/A", false); ?>'],
                    ['Email', '<?php echo e($customer->email ?? "N/A", false); ?>'],
                    ['Phone', '<?php echo e($customer->phone ?? "N/A", false); ?>'],
                    ['Generated On', new Date().toLocaleDateString()]
                ];

                const ws = XLSX.utils.aoa_to_sheet(customerData);
                const wb = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(wb, ws, 'Customer Details');

                XLSX.writeFile(wb, `customer_${slugify('<?php echo e($customer->name, false); ?>')}_${new Date().toISOString().slice(0, 10)}.xlsx`);
                showSuccessMessage('Excel file exported successfully!');
            } catch (error) {
                console.error('Excel export error:', error);
                exportToCSV(); // Fallback to CSV
                showSuccessMessage('CSV file exported as alternative!');
            }

            resetButton();
        }

        // Print Customer Function
        function printCustomer() {
            showLoadingButton('Print');

            try {
                const printWindow = window.open('', '_blank');
                const customerInfo = `
                    <html>
                    <head>
                        <title>Customer Details - <?php echo e($customer->name, false); ?></title>
                        <style>
                            body { font-family: Arial, sans-serif; margin: 40px; line-height: 1.6; }
                            .header { text-align: center; margin-bottom: 40px; border-bottom: 2px solid #333; padding-bottom: 20px; }
                            .header h1 { color: #333; margin: 0; }
                            .header p { color: #666; margin: 10px 0 0 0; }
                            .customer-details { margin: 30px 0; }
                            .detail-row { display: flex; margin: 15px 0; padding: 10px; border-bottom: 1px solid #eee; }
                            .detail-label { font-weight: bold; width: 200px; color: #333; }
                            .detail-value { flex: 1; color: #666; }
                            .logo-section { text-align: center; margin: 30px 0; }
                            .logo-section img { max-width: 200px; max-height: 200px; border: 1px solid #ddd; }
                            @media print {
                                body { margin: 20px; }
                                .header { page-break-after: avoid; }
                            }
                        </style>
                    </head>
                    <body>
                        <div class="header">
                            <h1>Customer Details Report</h1>
                            <p>Generated on: ${new Date().toLocaleDateString()}</p>
                        </div>

                        <div class="customer-details">
                            <div class="detail-row">
                                <div class="detail-label">Customer Name:</div>
                                <div class="detail-value"><?php echo e($customer->name, false); ?></div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Abbreviation:</div>
                                <div class="detail-value"><?php echo e($customer->abb ?? 'N/A', false); ?></div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Type:</div>
                                <div class="detail-value"><?php echo e($customer->tybe ?? 'N/A', false); ?></div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Contact Name:</div>
                                <div class="detail-value"><?php echo e($customer->customercontactname ?? 'N/A', false); ?></div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Contact Position:</div>
                                <div class="detail-value"><?php echo e($customer->customercontactposition ?? 'N/A', false); ?></div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Email:</div>
                                <div class="detail-value"><?php echo e($customer->email ?? 'N/A', false); ?></div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Phone:</div>
                                <div class="detail-value"><?php echo e($customer->phone ?? 'N/A', false); ?></div>
                            </div>
                        </div>

                        <?php if($customer->logo && file_exists(public_path($customer->logo))): ?>
                        <div class="logo-section">
                            <h3>Customer Logo:</h3>
                            <img src="<?php echo e(asset($customer->logo), false); ?>" alt="<?php echo e($customer->name, false); ?> Logo">
                        </div>
                        <?php endif; ?>
                    </body>
                    </html>
                `;

                printWindow.document.write(customerInfo);
                printWindow.document.close();
                printWindow.print();

                showSuccessMessage('Print dialog opened!');
            } catch (error) {
                console.error('Print error:', error);
                window.print(); // Fallback to browser print
                showSuccessMessage('Browser print opened as alternative!');
            }

            resetButton();
        }

        // Share Customer Function
        function shareCustomer() {
            showLoadingButton('Share');

            try {
                if (navigator.share) {
                    navigator.share({
                        title: 'Customer Details - <?php echo e($customer->name, false); ?>',
                        text: 'Customer: <?php echo e($customer->name, false); ?> - <?php echo e($customer->email ?? "No email", false); ?>',
                        url: window.location.href
                    });
                    showSuccessMessage('Share dialog opened!');
                } else {
                    // Fallback: Copy to clipboard
                    const shareText = `Customer Details - <?php echo e($customer->name, false); ?>\nEmail: <?php echo e($customer->email ?? "N/A", false); ?>\nPhone: <?php echo e($customer->phone ?? "N/A", false); ?>\nLink: ${window.location.href}`;
                    navigator.clipboard.writeText(shareText).then(() => {
                        showSuccessMessage('Customer details copied to clipboard!');
                    }).catch(() => {
                        showSuccessMessage('Share feature not available in this browser.');
                    });
                }
            } catch (error) {
                console.error('Share error:', error);
                showSuccessMessage('Share feature not available.');
            }

            resetButton();
        }

        // Helper Functions
        function showLoadingButton(type) {
            const buttons = document.querySelectorAll('.btn-group .btn');
            buttons.forEach(btn => {
                if (btn.textContent.includes(type)) {
                    btn.classList.add('btn-loading');
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.add('fa-spin');
                    }
                }
            });
        }

        function resetButton() {
            setTimeout(() => {
                const buttons = document.querySelectorAll('.btn-group .btn');
                buttons.forEach(btn => {
                    btn.classList.remove('btn-loading');
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.remove('fa-spin');
                    }
                });
            }, 2000);
        }

        function showSuccessMessage(message) {
            const toast = document.createElement('div');
            toast.className = 'alert alert-success position-fixed';
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
                <i class="fas fa-check-circle mr-2"></i>
                ${message}
                <button type="button" class="close ml-2" onclick="this.parentElement.remove()">
                    <span>&times;</span>
                </button>
            `;
            document.body.appendChild(toast);

            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, 4000);
        }

        function slugify(text) {
            return text.toString().toLowerCase()
                .replace(/\s+/g, '-')
                .replace(/[^\w\-]+/g, '')
                .replace(/\-\-+/g, '-')
                .replace(/^-+/, '')
                .replace(/-+$/, '');
        }
    </script>

    <!--Internal  Datepicker js -->
    <script src="<?php echo e(URL::asset('assets/plugins/jquery-ui/ui/widgets/datepicker.js'), false); ?>"></script>
    <!--Internal  jquery.maskedinput js -->
    <script src="<?php echo e(URL::asset('assets/plugins/jquery.maskedinput/jquery.maskedinput.js'), false); ?>"></script>
    <!--Internal  spectrum-colorpicker js -->
    <script src="<?php echo e(URL::asset('assets/plugins/spectrum-colorpicker/spectrum.js'), false); ?>"></script>
    <!-- Internal form-elements js -->
    <script src="<?php echo e(URL::asset('assets/js/form-elements.js'), false); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u529171191/domains/mdsjedpr.com/public_html/resources/views/dashboard/customer/show.blade.php ENDPATH**/ ?>