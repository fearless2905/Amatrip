

<?php $__env->startSection('style'); ?>
<style>
    .thumbnail {
        width: 100px;
        height: auto;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="<?php echo e(asset('sona-master/css/font-awesome.min.css')); ?>" type="text/css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Laporan Penjualan Tiket</h4>
                        
                        <!-- Form Filter -->
                        <div class="container">
                            <form method="GET" action="<?php echo e(route('superadmin.report')); ?>" class="form-inline mt-3">
                                <div class="form-group mb-2">
                                    <label for="month" class="mr-2">Pilih Bulan:</label>
                                    <select name="month" id="month" class="form-control">
                                        <?php $__currentLoopData = range(1, 12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($month); ?>" <?php echo e(request('month') == $month ? 'selected' : ''); ?>>
                                                <?php echo e(\Carbon\Carbon::create()->month($month)->format('F')); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="form-group mb-2 ml-3">
                                    <label for="year" class="mr-2">Pilih Tahun:</label>
                                    <select name="year" id="year" class="form-control">
                                        <?php $__currentLoopData = range(now()->year, now()->year - 10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($year); ?>" <?php echo e(request('year') == $year ? 'selected' : ''); ?>>
                                                <?php echo e($year); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="form-group mb-2 ml-3">
                                    <label for="vendor_id" class="mr-2">Pilih Vendor:</label>
                                    <select name="vendor_id" id="vendor_id" class="form-control">
                                        <option value="">Semua Vendor</option>
                                        <?php $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($vendor->id); ?>" <?php echo e(request('vendor_id') == $vendor->id ? 'selected' : ''); ?>>
                                                <?php echo e($vendor->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary ml-3 mb-2 mr-2">Filter</button>
                                <!-- Pastikan untuk menyesuaikan URL dan parameter sesuai dengan kebutuhan -->
                                <a href="<?php echo e(route('superadmin.export', request()->all())); ?>" class="btn btn-success ml-2 mb-2">Export CSV</a>
                            </form>
                            <div class="container-fluid text-end mt-3 text-success">
                            <h5>Total Pemasukan: Rp. <?php echo e(number_format($totalPrice, 0, ',', '.')); ?></h5>
                        </div>
                        </div>
                        
                        
                        <!-- Data Table -->
                        <div class="table-responsive mt-4">
                            <table class="table table-striped datatable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Vendor</th>
                                        <th>Wisata</th>
                                        <th>Jumlah</th>
                                        <th>Harga</th>
                                        <th>Status</th>
                                     
                                        <th>Tanggal Pesanan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <th scope="row"><?php echo e($loop->iteration); ?></th>
                                            <td><?php echo e($item->wisata->user->name); ?></td>
                                            <td><?php echo e($item->wisata->name); ?></td>
                                            <td><?php echo e($item->quantity); ?></td>
                                            <td><?php echo e(number_format($item->total_price, 0, ',', '.')); ?></td>
                                            <td>
                                                <span class="badge <?php echo e($item->status === 'unpaid' ? 'bg-danger' : 'bg-success'); ?>">
                                                    <?php echo e($item->status); ?>

                                                </span>
                                            </td>
                                 
                                            <td><?php echo e($item->created_at); ?></td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div><!-- End Recent Sales -->
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\www\Amatrip\resources\views/superadmin/report/report.blade.php ENDPATH**/ ?>