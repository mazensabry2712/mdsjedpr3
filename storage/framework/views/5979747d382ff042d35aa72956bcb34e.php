<?php $__env->startSection('title'); ?>
    View Permission | MDSJEDPR
<?php $__env->stopSection(); ?>
<?php $__env->startSection('css'); ?>
    <!--Internal  Font Awesome -->
    <link href="<?php echo e(URL::asset('assets/plugins/fontawesome-free/css/all.min.css'), false); ?>" rel="stylesheet">
    <!--Internal  treeview -->
    <link href="<?php echo e(URL::asset('assets/plugins/treeview/treeview-rtl.css'), false); ?>" rel="stylesheet" type="text/css" />

    <style>
        .card {
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        #treeview1 {
            padding: 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            border: 1px solid #dee2e6;
        }
        #treeview1 > li > a {
            font-weight: bold;
            font-size: 16px;
            color: #007bff;
            padding: 10px;
            display: inline-block;
        }
        #treeview1 li li {
            padding: 10px 15px;
            margin: 8px 0;
            background: white;
            border-radius: 6px;
            border-left: 4px solid #28a745;
            transition: all 0.3s;
        }
        #treeview1 li li:hover {
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .permission-badge {
            display: inline-block;
            padding: 8px 15px;
            margin: 5px;
            background: linear-gradient(135deg, #e7f3ff 0%, #d4e9ff 100%);
            border-radius: 20px;
            font-size: 14px;
            border-left: 4px solid #007bff;
            transition: all 0.3s;
            cursor: default;
        }
        .permission-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,123,255,0.3);
        }
        .permissions-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
        .alert {
            border-radius: 8px;
            border-left: 4px solid #17a2b8;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-header'); ?>
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Permissions</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ View Permission</span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">
            <a href="<?php echo e(route('roles.index'), false); ?>" class="btn btn-secondary btn-sm mr-2">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
            <a href="<?php echo e(route('roles.edit', $role->id), false); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-edit"></i> Edit Permission
            </a>
        </div>
    </div>
    <!-- breadcrumb -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <!-- row opened -->
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Permission Details: <strong class="text-primary"><?php echo e($role->name, false); ?></strong></h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="font-weight-bold mb-3">Associated Permissions:</h6>
                            <?php if(!empty($rolePermissions) && $rolePermissions->count() > 0): ?>
                                <div class="permissions-grid">
                                    <?php $__currentLoopData = $rolePermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="permission-badge">
                                            <i class="fas fa-check-circle text-success"></i> <?php echo e($permission->name, false); ?>

                                        </span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> No permissions assigned to this role yet.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="font-weight-bold mb-3">Permissions Tree View:</h6>
                            <ul id="treeview1">
                                <li><a href="#"><i class="fas fa-key"></i> <?php echo e($role->name, false); ?></a>
                                    <ul>
                                        <?php if(!empty($rolePermissions) && $rolePermissions->count() > 0): ?>
                                            <?php $__currentLoopData = $rolePermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li><?php echo e($permission->name, false); ?></li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <li class="text-muted">No permissions assigned</li>
                                        <?php endif; ?>
                                    </ul>
                                </li>
                            </ul>
                        </div>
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
    <!-- Internal Treeview js -->
    <script src="<?php echo e(URL::asset('assets/plugins/treeview/treeview.js'), false); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u529171191/domains/mdsjedpr.com/public_html/resources/views/roles/show.blade.php ENDPATH**/ ?>