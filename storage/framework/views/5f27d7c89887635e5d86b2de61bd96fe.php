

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
<?php $__env->stopSection(); ?>
<?php $__env->startSection('title'); ?>
    Add Milestone
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-header'); ?>
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">update milestone </h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/
                milestone</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <!-- <?php if(session()->has('Add')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong><?php echo e(session()->get('Add'), false); ?></strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?> -->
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
                    <form id="yourFormId" action="<?php echo e(route('milestones.update',$milestones->id), false); ?>" method="post"
                        enctype="multipart/form-data" autocomplete="off">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        


                        <div class="row mt-3">
                            <div class="col">
                                <label for="pr_number" class="control-label">PR Number <span class="text-danger">*</span></label>
                                <select name="pr_number" id="pr_number" class="form-control SlectBox" required>
                                    <option value="" disabled>Select PR Number</option>
                                    <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($project->id, false); ?>"
                                            data-project-name="<?php echo e($project->name, false); ?>"
                                            <?php if($milestones->pr_number == $project->id): echo 'selected'; endif; ?>>
                                            <?php echo e($project->pr_number, false); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col">
                                <label for="project_name" class="control-label">Project Name</label>
                                <input type="text" class="form-control" id="project_name" readonly
                                    value="<?php echo e($milestones->project->name ?? '', false); ?>">
                            </div>

                            <div class="col">
                                <label for="milestone" class="control-label">Milestone <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="milestone" name="milestone"
                                    value="<?php echo e($milestones->milestone, false); ?>" required>
                            </div>
                        </div>













                        <div class="row mt-3">
                            <div class="col">
                                <label for="planned_com" class="control-label">Planned Completion Date</label>
                                <input type="date" class="form-control" id="planned_com" name="planned_com"
                                    value="<?php echo e($milestones->planned_com, false); ?>">
                            </div>

                            <div class="col">
                                <label for="actual_com" class="control-label">Actual Completion Date</label>
                                <input type="date" class="form-control" id="actual_com" name="actual_com"
                                    value="<?php echo e($milestones->actual_com, false); ?>">
                            </div>

                            <div class="col">
                                <label for="status" class="control-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="not started" <?php if($milestones->status == 'not started'): echo 'selected'; endif; ?>>Not Started</option>
                                    <option value="on track" <?php if($milestones->status == 'on track'): echo 'selected'; endif; ?>>On Track</option>
                                    <option value="delayed" <?php if($milestones->status == 'delayed'): echo 'selected'; endif; ?>>Delayed</option>
                                    <option value="completed" <?php if($milestones->status == 'completed'): echo 'selected'; endif; ?>>Completed</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="comments" class="control-label">Comments</label>
                                <textarea class="form-control" id="comments" name="comments" rows="3"
                                    style="min-height: 80px;"><?php echo e($milestones->comments, false); ?></textarea>
                            </div>
                        </div>

                        <br>



                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary"> update milestone </button>
                        </div>


                    </form>
                </div>
            </div>
        </div>
    </div>

    </div>

    <!-- row closed -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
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
    <!--Internal  Datepicker js -->
    <script src="<?php echo e(URL::asset('assets/plugins/jquery-ui/ui/widgets/datepicker.js'), false); ?>"></script>
    <!--Internal  jquery.maskedinput js -->
    <script src="<?php echo e(URL::asset('assets/plugins/jquery.maskedinput/jquery.maskedinput.js'), false); ?>"></script>
    <!--Internal  spectrum-colorpicker js -->
    <script src="<?php echo e(URL::asset('assets/plugins/spectrum-colorpicker/spectrum.js'), false); ?>"></script>
    <!-- Internal form-elements js -->
    <script src="<?php echo e(URL::asset('assets/js/form-elements.js'), false); ?>"></script>

    <script>
        $(document).ready(function() {
            // Auto-fill Project Name when PR Number is selected
            $('#pr_number').on('change', function() {
                var selectedOption = $(this).find('option:selected');
                var projectName = selectedOption.data('project-name');
                $('#project_name').val(projectName);
            });

            // Trigger auto-fill on page load if PR Number is already selected
            if ($('#pr_number').val()) {
                $('#pr_number').trigger('change');
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u529171191/domains/mdsjedpr.com/public_html/resources/views/dashboard/Milestones/edit.blade.php ENDPATH**/ ?>