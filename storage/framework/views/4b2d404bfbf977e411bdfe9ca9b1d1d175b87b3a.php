<?php $__env->startSection('content'); ?>

    <div class="hero-wrap js-fullheight" style="background-image: url('images/Borobudur.jpg');">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="index.html">Home</a></span> <span>Tour</span></p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Destination</h1>
          </div>
        </div>
      </div>
    </div>


    <section class="ftco-section ftco-degree-bg">
      <div class="container">
        <div class="row">
        	<!-- <div class="col-lg-3 sidebar ftco-animate">
        		<div class="sidebar-wrap bg-light ftco-animate">
        			<h3 class="heading mb-4">Find City</h3>
        			<form action="#">
        				<div class="fields">
		              <div class="form-group">
		                <input type="text" class="form-control" placeholder="Destination, City">
		              </div>
		              <div class="form-group">
		                <div class="select-wrap one-third">
	                    <div class="icon"><span class="ion-ios-arrow-down"></span></div>
	                    <select name="" id="" class="form-control" placeholder="Keyword search">
							<option value="">Where</option>
							<option value="">Sumatera</option>
							<option value="">Jawa</option>
							<option value="">Kalimantan</option>
							<option value="">Sulawesi</option>
							<option value="">Bali</option>
							<option value="">Nusa Tenggara</option>
							<option value="">Maluku</option>
							<option value="">Papua</option>
	                    </select>
	                  </div>
		              </div>
		              <div class="form-group">
		                <input type="text" id="checkin_date" class="form-control" placeholder="Date from">
		              </div>
		              <div class="form-group">
		                <input type="text" id="checkin_date" class="form-control" placeholder="Date to">
		              </div>
		              <div class="form-group">
		              	<div class="range-slider">
		              		<span>
										    <input type="number" value="25000" min="0" max="120000"/>	-
										    <input type="number" value="50000" min="0" max="120000"/>
										  </span>
										  <input value="1000" min="0" max="120000" step="500" type="range"/>
										  <input value="50000" min="0" max="120000" step="500" type="range"/>
										  </svg>
										</div>
		              </div>
		              <div class="form-group">
		                <input type="submit" value="Search" class="btn btn-primary py-3 px-5">
		              </div>
		            </div>
	            </form>
        		</div>
          </div> -->
          <div class="col-lg-12">
          	<div class="row">
          		<?php $__currentLoopData = $wisatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wisata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<div class="col-md-4 ftco-animate">
					<div class="destination">
					<?php
						$images = json_decode($wisata->images, true);
					?>

					<a href="<?php echo e(route('customer.show', $wisata)); ?>" class="img img-2 d-flex justify-content-center align-items-center"
						style="background-image: url(<?php echo e(isset($images[0]) ? asset('storage/images/' . $images[0]) : ''); ?>)">
						<div class="icon d-flex justify-content-center align-items-center">
							<span class="icon-search2"></span>
						</div>
					</a>
					<div class="text p-3">
						<div class="d-flex">
						<div class="one">
							<h3><a href="#"><?php echo e($wisata->name); ?></a></h3>
							<p class="rate">

							<span>⭐ <?php echo e($wisata->rating_text); ?></span>
							</p>
						</div>
						<div class="two">
							<span class="price">$30</span>
						</div>
						</div>
						<p>
						<?php echo e(Str::limit(strip_tags($wisata->description), 100)); ?>

						</p>
						<hr />
						<p class="bottom-area d-flex">
						<span><i class="icon-map-o"></i> Indonesia</span>
						<span class="ml-auto"><a href="#">Discover</a></span>
						</p>
					</div>
					</div>
				</div>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          	</div>
          	<div class="row mt-5">
		          <div class="col text-center">
		            <div class="block-27">
		              <ul>
		                <li><a href="#">&lt;</a></li>
		                <li class="active"><span>1</span></li>
		                <li><a href="#">2</a></li>
		                <li><a href="#">3</a></li>
		                <li><a href="#">4</a></li>
		                <li><a href="#">5</a></li>
		                <li><a href="#">&gt;</a></li>
		              </ul>
		            </div>
		          </div>
		        </div>
          </div> <!-- .col-md-8 -->
        </div>
      </div>
    </section> <!-- .section -->
	<?php $__env->stopSection(); ?>

<?php echo $__env->make('Landing_page.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\www\Amatrip\resources\views/Landing_page/tour.blade.php ENDPATH**/ ?>