


<?php $__env->startSection('content'); ?>
      <div class="row">
        <!-- Left side columns -->
        <div class="col-lg-12">
          <div class="row">
            <!-- Sales Card -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card sales-card">
                <div class="card-body">
                  <h5 class="card-title">Pesanan</h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-cart"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo e($totalOrder); ?></h6>
                    </div>
                  </div>

                </div>
              </div>
            </div><!-- End Sales Card -->

            <!-- Revenue Card -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card revenue-card">
                <div class="card-body">
                  <h5 class="card-title">Penghasilan</h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div class="ps-3">
                    <h6>Rp. <?php echo e(number_format($totalPrice, 0, ',', '.')); ?></h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Revenue Card -->
            
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card revenue-card">
                <div class="card-body">
                  <h5 class="card-title">Wisata</h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-tree"></i>
                    </div>
                    <div class="ps-3">
                    <h6><?php echo e($totalWisata); ?></h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Revenue Card -->

            <div class="col-12">
               <div class="card recent-sales overflow-auto">
                 <div class="card-body">
                   <h5 class="card-title">Kunjungan Hari ini <span>| <?php echo e($visitDate); ?></span></h5>
                 <!-- Form untuk memilih tanggal -->
                 <form method="GET" action="<?php echo e(route('vendor.index')); ?>" id="dateForm">
                     <label for="visit_date">Tanggal Kunjungan:</label>
                     <input type="date" id="visit_date" name="visit_date" onchange="submitForm()">
                 </form>
                 <!-- Tabel pesanan berdasarkan tanggal -->
                 <table class="table table-striped datatable">
                     <thead>
                         <tr>
                             <th>No</th>
                             <th>Nomor Pesanan</th>
                             <th>Nama Wisata</th>
                             <th>Total Harga</th>
                             <th>Status</th>
                             <th>Tanggal Kunjungan</th>
                         </tr>
                     </thead>
                     <tbody>
                         <?php $__currentLoopData = $filteredOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                         <tr>
                             <th scope="row"><?php echo e(++$i); ?></th>
                             <th scope="row">220102<?php echo e($order->id); ?>LKTKT</th>
                             <td><?php echo e($order->wisata->name); ?></td>
                             <td><?php echo e(number_format($order->total_price, 0, ',', '.')); ?></td>
                             <td><?php echo e($order->status); ?></td>
                             <td><?php echo e($order->visit_date); ?></td>
                         </tr>
                         <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     </tbody>
                 </table>
                 </div>
               </div>
             </div>
           <!-- Recent Sales -->
           <div class="col-12">
              <div class="card recent-sales overflow-auto">
                <div class="card-body">
                  <h5 class="card-title">Transaksi Tekini</h5>

                  <table class="table table-striped datatable">
                    <thead>
                      <tr>
                        <th scope="col">No</th>
                        <th scope="col">Wisata</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">Price</th>
                        <th scope="col">Status</th>
                        <th scope="col">Tanggal Kunjungan</th>
                        <th scope="col">Tanggal Pesanan</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                        <th scope="row"><?php echo e(++$i); ?></th>
                        <td><?php echo e($order->wisata->name); ?></td>
                        <td><?php echo e($order->quantity); ?></td>
                        <td><?php echo e(number_format($order->total_price, 0, ',', '.')); ?></td>
                        <td> <span class="badge <?php echo e($order->status === 'unpaid' ? 'bg-danger' : 'bg-success'); ?>">
                                                    <?php echo e($order->status); ?>

                                                </span></td>
                        <td><?php echo e($order->visit_date); ?></td>
                        <td><?php echo e($order->created_at); ?></td>
                      </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div><!-- End Recent Sales -->
            <!-- End Recent Sales -->
            </div>
        </div><!-- End Left side columns -->
      </div>
    
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script>
    function submitForm() {
        document.getElementById('dateForm').submit();
    }
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('vendor.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\www\Amatrip\resources\views/vendor/home.blade.php ENDPATH**/ ?>