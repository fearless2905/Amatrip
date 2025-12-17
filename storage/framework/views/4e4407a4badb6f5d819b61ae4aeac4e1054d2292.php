<?php $__env->startSection('content'); ?>

<div class="container cart" style="padding-top: 5rem;">
        <div class="row no-gutters">
         <div class="col-md-4">
        <div class="card mb-4">
          <div class="card-body">
            <img src="../../assets/images/logolk.png" alt="">
          <h6 class="card-subtitle py-4 text-muted" style="font-size :14px; font-weigth:bold;">Hai <?php echo e(Auth::user()->name); ?>,</h6>
          <h5  style="font-size :18px;"><b>Selamat, Pembelian tiket wisata kamu berhasil !</b></h5>
          <p class="text-muted">Terimakasih telah mempercayakan Amatrip untuk memenuhi kebutuhanmu. Berikut detail transaksimu:</p>
          <h5  style="font-size :18px;"><b>Detail transaksimu</b></h5>
          <ul class="list-group list-group-flush">
              <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                Nomor Pesanan
                <span>220102<?php echo e($order->id); ?>LKTKT</span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                Waktu
                <span><?php echo e($order->created_at); ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                Jumlah Tiket
                <span><?php echo e($order->quantity); ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                Harga
                <span>Rp. <?php echo e(number_format($order->total_price, 0, ',', '.')); ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                Status
                <span><?php echo e($order->status); ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                <h5  style="font-size :18px;"><b>Tiket Anda</b></h5>
              </li>
            </ul>

            <img src="../../assets/images/barcode.png" alt="" >
          </div>
        </div>
      </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('customer.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\www\Amatrip\resources\views/customer/order_detail.blade.php ENDPATH**/ ?>