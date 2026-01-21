<?php $__env->startSection('title'); ?>
    Add Task
<?php $__env->stopSection(); ?>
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
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-header'); ?>
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Project Tasks</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Create New Task</span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">
            <div class="pr-1 mb-3 mb-xl-0">
                <a class="btn ripple btn-outline-primary" href="<?php echo e(route('ptasks.index'), false); ?>">
                    <i class="fas fa-arrow-left"></i> Back to Tasks
                </a>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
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

    <!-- row -->
    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="<?php echo e(route('ptasks.store'), false); ?>" method="post" enctype="multipart/form-data">
                        <?php echo e(csrf_field(), false); ?>


                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pr_number">PR#: <span class="text-danger">*</span></label>
                                    <select name="pr_number" id="pr_number" class="form-control select2" required>
                                        <option value="">Choose Project</option>
                                        <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($project->id, false); ?>" data-project-name="<?php echo e($project->name, false); ?>"
                                                <?php echo e(old('pr_number') == $project->id ? 'selected' : '', false); ?>>
                                                <?php echo e($project->pr_number, false); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Project Name:</label>
                                    <input type="text" id="project_name_display" class="form-control" readonly
                                           style="background-color: #f8f9fa; cursor: not-allowed;">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="task_date">Task Date: <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="task_date" name="task_date"
                                           value="<?php echo e(old('task_date', date('Y-m-d')), false); ?>" required>
                                    <small class="text-muted">Auto filled with current date</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="expected_com_date">Expected Completion Date:</label>
                                    <input type="date" class="form-control" id="expected_com_date" name="expected_com_date"
                                           value="<?php echo e(old('expected_com_date'), false); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="assigned">Assigned To:</label>
                                    <input type="text" class="form-control" id="assigned" name="assigned"
                                           value="<?php echo e(old('assigned'), false); ?>" placeholder="Enter person name">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status: <span class="text-danger">*</span></label>
                                    <select name="status" class="form-control" required>
                                        <option value="">Choose Status</option>
                                        <option value="completed" <?php echo e(old('status') == 'completed' ? 'selected' : '', false); ?>>Completed</option>
                                        <option value="pending" <?php echo e(old('status') == 'pending' ? 'selected' : '', false); ?>>Pending</option>
                                        <option value="progress" <?php echo e(old('status') == 'progress' ? 'selected' : '', false); ?>>Under Progress</option>
                                        <option value="hold" <?php echo e(old('status') == 'hold' ? 'selected' : '', false); ?>>On Hold</option>
                                    </select>
                                    <small class="text-muted">Selection: completed, pending, under progress, or on hold</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="details">Task Details:</label>
                                    <textarea class="form-control" id="details" name="details" rows="4"
                                              placeholder="Enter task details..."><?php echo e(old('details'), false); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="mg-t-30">
                            <button class="btn btn-outline-primary pd-x-20" type="submit">Add Task</button>
                            <a href="<?php echo e(route('ptasks.index'), false); ?>" class="btn btn-outline-secondary pd-x-20">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <script src="<?php echo e(URL::asset('assets/plugins/select2/js/select2.min.js'), false); ?>"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Choose Project",
                allowClear: true
            });

            // Auto-fill project name when PR Number changes
            $('#pr_number').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const projectName = selectedOption.data('project-name');

                if (projectName) {
                    $('#project_name_display').val(projectName).css('color', '#495057');
                } else {
                    $('#project_name_display').val('No project name available').css('color', '#6c757d');
                }
            });

            // Initialize on page load if old value exists
            if ($('#pr_number').val()) {
                $('#pr_number').trigger('change');
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u529171191/domains/mdsjedpr.com/public_html/resources/views/dashboard/PTasks/create.blade.php ENDPATH**/ ?>