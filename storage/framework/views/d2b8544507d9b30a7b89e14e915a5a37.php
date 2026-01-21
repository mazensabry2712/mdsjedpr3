<?php $__env->startSection('title'); ?>
    Update User | MDSJEDPR
<?php $__env->stopSection(); ?>
<?php $__env->startSection('css'); ?>
    <!-- Internal Nice-select css  -->
    <link href="<?php echo e(URL::asset('assets/plugins/jquery-nice-select/css/nice-select.css'), false); ?>" rel="stylesheet" />
    <link href="<?php echo e(URL::asset('assets/plugins/select2/css/select2.min.css'), false); ?>" rel="stylesheet">

    <style>
        .card {
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .form-control {
            border-radius: 5px;
            transition: border-color 0.3s;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }
        .btn {
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-header'); ?>
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Users</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Update User</span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">
            <a href="<?php echo e(route('users.index'), false); ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
    <!-- breadcrumb -->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><i class="fas fa-exclamation-triangle"></i> Error!</strong> Please fix the following issues:
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error, false); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- row -->
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i class="fas fa-user-edit"></i> Update User: <strong class="text-primary"><?php echo e($user->name, false); ?></strong></h5>
                    </div>
                </div>
                <div class="card-body">
                    <?php echo Form::model($user, ['method' => 'PATCH','route' => ['users.update', $user->id]]); ?>

                        <?php echo csrf_field(); ?>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">User Name <span class="text-danger">*</span></label>
                                    <?php echo Form::text('name', null, array('class' => 'form-control','required', 'placeholder' => 'Enter user name')); ?>

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Email <span class="text-danger">*</span></label>
                                    <?php echo Form::text('email', null, array('class' => 'form-control','required', 'placeholder' => 'Enter email address')); ?>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fas fa-lock"></i> New Password <small class="text-muted">(leave blank to keep current)</small>
                                    </label>
                                    <?php echo Form::password('password', array('class' => 'form-control', 'placeholder' => 'Enter new password', 'autocomplete' => 'new-password')); ?>

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fas fa-lock"></i> Confirm Password
                                    </label>
                                    <?php echo Form::password('confirm-password', array('class' => 'form-control', 'placeholder' => 'Confirm new password', 'autocomplete' => 'new-password')); ?>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">User Status</label>
                                    <select name="Status" class="form-control nice-select custom-select">
                                        <option value="<?php echo e($user->Status, false); ?>">Current: <?php echo e(ucfirst($user->Status), false); ?></option>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">User Permissions</label>
                                    <?php echo Form::select('roles[]', $roles,$userRole, array('class' => 'form-control select2','multiple')); ?>

                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12 text-center">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-save"></i> Update User
                                </button>
                                <a href="<?php echo e(route('users.index'), false); ?>" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            </div>
                        </div>
                    <?php echo Form::close(); ?>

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
    <!-- Internal Nice-select js-->
    <script src="<?php echo e(URL::asset('assets/plugins/jquery-nice-select/js/jquery.nice-select.js'), false); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/plugins/jquery-nice-select/js/nice-select.js'), false); ?>"></script>
    <!-- Internal Select2 js-->
    <script src="<?php echo e(URL::asset('assets/plugins/select2/js/select2.min.js'), false); ?>"></script>
    <!--Internal  Parsley.min js -->
    <script src="<?php echo e(URL::asset('assets/plugins/parsleyjs/parsley.min.js'), false); ?>"></script>
    <!-- Internal Form-validation js -->
    <script src="<?php echo e(URL::asset('assets/js/form-validation.js'), false); ?>"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: 'Select permissions',
                allowClear: true
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u529171191/domains/mdsjedpr.com/public_html/resources/views/users/edit.blade.php ENDPATH**/ ?>