<?php $__env->startSection('content'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <!-- @TODO: replace SET_YOUR_CLIENT_KEY_HERE with your client key -->
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="<?php echo e(config('midtrans.client_key')); ?>">
    </script>
    <!-- Note: replace with src="https://app.midtrans.com/snap/snap.js" for Production environment -->
    <title>Amatrip</title>
    <link rel="stylesheet" href="../../../assets/css/summary.css">
</head>
<div class="container cart" style="padding-top: 5rem;">
        <div class="row no-gutters">
            <div class="col-md-8">
                <div class="product-details mr-2">
                    <div class="d-flex justify-content-between align-items-center mt-3 p-2 items">
                    <div class="d-flex flex-row">
                        <div class="ml-2">

                            <img src="<?php echo e(asset('storage/images/' . json_decode($order->wisata->images)[0])); ?>" alt="Product Image" class="img-fluid" style="max-height: 100px; object-fit: cover;">

                        </div>
                    </div>
                    <div class="d-flex flex-row align-items-center">
                        <span class="d-block ml-5 font-weight-bold" style="color: black;"><?php echo e($order->wisata->name); ?> <?php echo e($order->quantity); ?>x</span>
                        <span class="d-block ml-5 font-weight-bold" style="color: black;"><?php echo e(number_format($order->total_price, 0, ',', '.')); ?></span>
                        <!-- <i class="fa fa-trash-o ml-3 text-white-50"></i> -->
                    </div>
                </div>

                </div>
            </div>
         <div class="col-md-4">
        <div class="card mb-4">
          <div class="card-header py-3">
            <h5 class="mb-0">Customer Detail</h5>
          </div>
          <div class="card-body">
            <ul class="list-group list-group-flush">
              <li
                class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
                Name
                <span><?php echo e(Auth::user()->name); ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                Email
                <span><?php echo e(Auth::user()->email); ?></span>
              </li>
            </ul>
          </div>
          <div class="card-header py-3">
            <h5 class="mb-0">Produk Detail</h5>
          </div>
          <div class="card-body">
            <ul class="list-group list-group-flush">
              <li
                class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
                Products
                <span><?php echo e(number_format($order->total_price, 0, ',', '.')); ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                Quantity
                <span><?php echo e($order->quantity); ?></span>
              </li>
              <li
                class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-3">
                <div>
                  <strong>Total amount</strong>
                </div>
                <span><strong><?php echo e(number_format($order->total_price, 0, ',', '.')); ?></strong></span>
              </li>
            </ul>
            <button type="btn btn-primary mt3" class="btn btn-primary" id="pay-button">Bayar Sekarang</button>
          </div>
        </div>
      </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script type="text/javascript">
    // For example trigger on button clicked, or any time you need
    var payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function () {
      // Trigger snap popup. @TODO: Replace TRANSACTION_TOKEN_HERE with your transaction token.
      // Also, use the embedId that you defined in the div above, here.
      window.snap.pay('<?php echo e($snapToken); ?>', {

        onSuccess: function (result) {
          /* You may add your own implementation here */
          // alert("payment success!");
          window.location.href = '/customer/invoice/<?php echo e($order->id); ?>'
          console.log(result);
        },
        onPending: function (result) {
          /* You may add your own implementation here */
          alert("wating your payment!"); console.log(result);
        },
        onError: function (result) {
          /* You may add your own implementation here */
          alert("payment failed!"); console.log(result);
        },
        onClose: function () {
          /* You may add your own implementation here */
          alert('you closed the popup without finishing the payment');
        }
      });
    });
  </script>
<?php $__env->stopSection(); ?>
</html>

<?php echo $__env->make('customer.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\www\Amatrip\resources\views/customer/order_summary.blade.php ENDPATH**/ ?>