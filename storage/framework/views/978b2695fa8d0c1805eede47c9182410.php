<?php $__env->startSection('css'); ?>
    <link href="<?php echo e(URL::asset('assets/plugins/select2/css/select2.min.css'), false); ?>" rel="stylesheet">
    <style>
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        textarea:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        /* CSS لإخفاء أيقونة اختيار التاريخ والوقت في متصفحات WebKit (Chrome, Safari, Edge) */
        input[type="datetime-local"][readonly]::-webkit-calendar-picker-indicator,
        input[type="datetime-local"][readonly]::-webkit-inner-spin-button {
            display: none;
            -webkit-appearance: none;
        }
        /* CSS لإخفاء أيقونة اختيار التاريخ والوقت في Firefox */
        input[type="datetime-local"][readonly],
        #pm_name_display { /* إضافة PM Name هنا لضمان تنسيقه كحقل للقراءة فقط */
            pointer-events: none; /* لمنع تفاعل النقر تماماً */
            background-color: #f8f9fa; /* لون خلفية مثل الحقول للقراءة فقط */
            cursor: not-allowed;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('title'); ?>
    Add Project Status
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-header'); ?>
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Add pstatus </h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/
                    pstatus</span>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error, false); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row">

        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-body">
                    <form id="yourFormId" action="<?php echo e(route('pstatus.store'), false); ?>" method="POST" enctype="multipart/form-data"
                        autocomplete="off">
                        <?php echo csrf_field(); ?>

                        

                        <div class="row mt-3">
                            <div class="col">
                                <label for="pr_number" class="control-label">PR Number: <span class="tx-danger">*</span></label>
                                <select name="pr_number" id="pr_number" class="form-control SlectBox" required>
                                    <option value="">Choose PR Number</option>
                                    <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($project->id, false); ?>"
                                            data-project-name="<?php echo e($project->name, false); ?>"
                                            data-pm-id="<?php echo e($project->ppms_id, false); ?>" 
                                            data-pm-name="<?php echo e($project->ppms->name ?? 'N/A', false); ?>" 
                                            <?php echo e(old('pr_number') == $project->id ? 'selected' : '', false); ?>>
                                            <?php echo e($project->pr_number, false); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col">
                                <label class="control-label">Project Name:</label>
                                <input type="text" id="project_name_display" class="form-control" readonly
                                    style="background-color: #f8f9fa; cursor: not-allowed;">
                            </div>
                        </div>

                        <div class="row mt-3">
                            
                            <div class="col">
                                <label for="date_time" class="control-label">Date & Time: <span class="tx-danger">*</span></label>
                                <input type="datetime-local" class="form-control" id="date_time" name="date_time" required
                                    value="<?php echo e(old('date_time'), false); ?>" readonly> 
                                <small class="text-muted">Auto filled upon loading</small>
                            </div>

                            
                            <div class="col">
                                <label for="pm_name_display" class="control-label">PM Name: <span class="tx-danger">*</span></label>
                                
                                <input type="text" id="pm_name_display" class="form-control" readonly
                                    placeholder="Auto filled from PR Number">

                                
                                <input type="hidden" id="pm_name_id" name="pm_name" value="<?php echo e(old('pm_name'), false); ?>">

                                <small class="text-muted">Automatically linked to the selected Project</small>
                            </div>
                        </div>



                        <div class="row mt-3">
                            <div class="col-md-12">
                                <label for="status" class="control-label">Status:</label>
                                <textarea class="form-control" id="status" name="status" rows="4"
                                            placeholder="Enter project status..."><?php echo e(old('status'), false); ?></textarea>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-4">
                                <label for="actual_completion" class="control-label">Actual Completion %:</label>
                                <input type="number" class="form-control" id="actual_completion"
                                            name="actual_completion" min="0" max="100" step="0.01"
                                            value="<?php echo e(old('actual_completion'), false); ?>"
                                            placeholder="Enter percentage (0-100)">
                            </div>

                            <div class="col-md-4">
                                <label for="expected_completion" class="control-label">Expected Completion Date:</label>
                                <input type="date" class="form-control" id="expected_completion"
                                            name="expected_completion" value="<?php echo e(old('expected_completion'), false); ?>">
                            </div>

                            <div class="col-md-4">
                                <label for="date_pending_cost_orders" class="control-label">Pending Cost/Orders:</label>
                                <input type="text" class="form-control" id="date_pending_cost_orders"
                                            name="date_pending_cost_orders"
                                            value="<?php echo e(old('date_pending_cost_orders'), false); ?>"
                                            placeholder="Enter pending costs or orders">
                            </div>
                        </div>








                        <div class="row mt-3">
                            <div class="col-md-12">
                                <label for="notes" class="control-label">Notes:</label>
                                <textarea class="form-control" id="notes" name="notes" rows="4"
                                            placeholder="Enter additional notes..."><?php echo e(old('notes'), false); ?></textarea>
                            </div>
                        </div>

                        <div class="mg-t-30">
                            <button class="btn btn-outline-primary pd-x-20" type="submit">Save Project Status</button>
                            <a href="<?php echo e(route('pstatus.index'), false); ?>" class="btn btn-outline-secondary pd-x-20">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    </div>

    </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('js'); ?>
    <script src="<?php echo e(URL::asset('assets/plugins/select2/js/select2.min.js'), false); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/js/select2.js'), false); ?>"></script>

    <script>
        // دالة مساعدة لتعيين التاريخ والوقت الحالي بالتنسيق المطلوب (YYYY-MM-DDThh:mm)
        function setDateTimeLocal() {
            const now = new Date();
            const timezoneOffset = now.getTimezoneOffset() * 60000;
            const localISOTime = new Date(now.getTime() - timezoneOffset).toISOString().slice(0, 16);

            // تعيين القيمة فقط إذا لم تكن هناك قيمة قديمة مخزنة
            if (!$('#date_time').val()) {
                $('#date_time').val(localISOTime);
            }
        }

        // دالة لتعبئة بيانات المشروع واسم مدير المشروع
        function autoFillProjectDetails() {
            const selectedOption = $('#pr_number').find('option:selected');
            const projectName = selectedOption.data('project-name');
            const pmId = selectedOption.data('pm-id'); // ⬅️ جلب ID مدير المشروع
            const pmName = selectedOption.data('pm-name'); // ⬅️ جلب اسم مدير المشروع

            // تعبئة Project Name
            if (projectName) {
                $('#project_name_display').val(projectName).css('color', '#495057');
            } else {
                $('#project_name_display').val('No project name available').css('color', '#6c757d');
            }

            // تعبئة PM Name
            if (pmName && pmId) {
                $('#pm_name_display').val(pmName).css('color', '#495057');
                // تحديث الحقل المخفي الذي سيتم إرساله في النموذج
                $('#pm_name_id').val(pmId);
            } else {
                $('#pm_name_display').val('No PM assigned to this project').css('color', '#dc3545');
                $('#pm_name_id').val('');
            }
        }

        $(document).ready(function() {
            // 1. تعيين التاريخ والوقت فوراً عند تحميل الصفحة
            setDateTimeLocal();

            // 2. تعبئة بيانات المشروع عند تغيير PR Number
            $('#pr_number').on('change', function() {
                autoFillProjectDetails();
            });

            // 3. التهيئة عند تحميل الصفحة (في حال وجود قيمة قديمة)
            if ($('#pr_number').val()) {
                autoFillProjectDetails();
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u529171191/domains/mdsjedpr.com/public_html/resources/views/dashboard/PStatus/create.blade.php ENDPATH**/ ?>