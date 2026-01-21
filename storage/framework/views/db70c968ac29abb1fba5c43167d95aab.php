<?php $__env->startSection('css'); ?>
    <!--- Internal Select2 css-->
    <link href="<?php echo e(URL::asset('assets/plugins/select2/css/select2.min.css'), false); ?>" rel="stylesheet">
    <style>
        textarea.form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('title'); ?>
    Add Invoice
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-header'); ?>
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Add risk </h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/
                    risk</span>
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
                    <form id="yourFormId" action="<?php echo e(route('risks.store'), false); ?>" method="post"
                        enctype="multipart/form-data" autocomplete="off">
                        <?php echo e(csrf_field(), false); ?>

                        



                        <div class="row mt-3">
                            <div class="col">
                                <label for="pr_number" class="control-label">PR# <span class="text-danger">*</span></label>
                                <select name="pr_number" id="pr_number" class="form-control select2" required>
                                    <option value="" selected disabled>Select PR Number</option>
                                    <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($project->id, false); ?>" data-project-name="<?php echo e($project->name, false); ?>" <?php echo e(old('pr_number') == $project->id ? 'selected' : '', false); ?>>
                                            <?php echo e($project->pr_number, false); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col">
                                <label for="project_name_display" class="control-label">Project Name</label>
                                <input type="text" class="form-control" id="project_name_display" readonly
                                       style="background-color: #f8f9fa; cursor: not-allowed;">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="risk" class="control-label">Risk/Issue <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="risk" name="risk" rows="3" required><?php echo e(old('risk'), false); ?></textarea>
                            </div>




                        </div>












                        <!-- <div class="row mt-4">
                            <div class="col">
                                <div style="text-align:justify;">
                                    <div style="display: inline-flex;">
                                        <h5 class="card-title mr-3">Invoice Copy (Attach) </h5>
                                        <p class="text-danger">* Attachment format pdf </p>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-12">
                                    <input type="file" name="pic" class="dropify"
                                        accept=".pdf" data-height="70" />
                                </div><br>
                            </div>
                        </div> -->
                        <div class="row mt-3">
                            <div class="col">
                                <label for="impact" class="control-label">Impact <span class="text-danger">*</span></label>
                                <select class="form-control" id="impact" name="impact" required>
                                    <option value="" disabled <?php echo e(old('impact') ? '' : 'selected', false); ?>>Select Impact</option>
                                    <option value="low" <?php echo e(old('impact') == 'low' ? 'selected' : '', false); ?>>Low</option>
                                    <option value="med" <?php echo e(old('impact') == 'med' ? 'selected' : '', false); ?>>Med</option>
                                    <option value="high" <?php echo e(old('impact') == 'high' ? 'selected' : '', false); ?>>High</option>
                                </select>
                            </div>

                            <div class="col">
                                <label for="mitigation" class="control-label">Mitigation/Action Plan</label>
                                <textarea class="form-control" id="mitigation" name="mitigation" rows="3"><?php echo e(old('mitigation'), false); ?></textarea>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="owner" class="control-label">Owner</label>
                                <input type="text" class="form-control" id="owner" name="owner" value="<?php echo e(old('owner'), false); ?>">
                            </div>

                            <div class="col">
                                <label for="status" class="control-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="open" <?php echo e(old('status') == 'open' ? 'selected' : '', false); ?>>Open</option>
                                    <option value="closed" <?php echo e(old('status') == 'closed' ? 'selected' : '', false); ?>>Closed</option>
                                </select>
                            </div>
                        </div>

                        <br>

                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-outline-primary">Save Risk</button>
                            <a href="<?php echo e(route('risks.index'), false); ?>" class="btn btn-outline-secondary ml-2">Cancel</a>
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
            // Initialize Select2
            $('.select2').select2();

            // Project Name Auto-fill
            $('#pr_number').on('change', function() {
                var selectedOption = $(this).find('option:selected');
                var projectName = selectedOption.data('project-name');
                $('#project_name_display').val(projectName || '');
            });

            // Trigger auto-fill on page load if there's an old value
            <?php if(old('pr_number')): ?>
                $('#pr_number').trigger('change');
            <?php endif; ?>
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u529171191/domains/mdsjedpr.com/public_html/resources/views/dashboard/Risks/create.blade.php ENDPATH**/ ?>