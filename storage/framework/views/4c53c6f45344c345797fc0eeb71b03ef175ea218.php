<?php $__env->startSection('content'); ?>
    <div
      class="hero-wrap js-fullheight"
      style="background-image: url('images/bg_1.jpg')"
    >
      <div class="overlay"></div>
      <div class="container">
        <div
          class="row no-gutters slider-text js-fullheight align-items-center justify-content-start"
          data-scrollax-parent="true"
        >
          <div
            class="col-md-9 ftco-animate"
            data-scrollax=" properties: { translateY: '70%' }"
          >
            <h1
              class="mb-4"
              data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"
            >
              <strong>Explore <br /></strong> EcoTourism Destinations
            </h1>
            <p data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">
              Find eco-friendly places to stay, dine, and explore while
              preserving our planet
            </p>
            <div class="block-17 my-4">
              <form action="<?php echo e(route('search')); ?>" method="get" class="d-block d-flex">
                <?php echo csrf_field(); ?>
                <div class="fields d-block d-flex">
                  <div class="textfield-search one-third">
                    <input
                      type="text"
                      id="search-input"
                      name="query"
                      class="form-control"
                      placeholder="Find your Article ......"
                    />
                  </div>
                </div>
              </form>
            </div>

            <div class=" my-4">
            <p>Or browse the highlights</p>
            <p class="browse d-md-flex">
              <span
                class="d-flex justify-content-md-center align-items-md-center"
                ><a href="<?php echo e(route('kategori','Biotik')); ?>">Biotic</a></span
              >
              <span
                class="d-flex justify-content-md-center align-items-md-center"
                ><a href="<?php echo e(route('kategori','Abiotik')); ?>">
                 Abiotic</a
                ></span
              >
              <span
                class="d-flex justify-content-md-center align-items-md- center"
                ><a href="<?php echo e(route('kategori','Cultural')); ?>"
                  >Cultural</a
                ></span
              >
            </p>
            </div>
            <div class="tag-widget post-tag-container mb-5 mt-5">
                        <div class="tagcloud">
                        <p</p>
                        <?php $__currentLoopData = $topTags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('tags',$tag)); ?>" class="tag-cloud-link" style="color: white;"><?php echo e($tag); ?></a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section services-section bg-light">
      <div class="container">
        <div class="row d-flex">
          <div class="col-md-3 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block text-center">
              <div class="d-flex justify-content-center">
                <div class="icon">
                  <img
                    src="images/eco.png"
                    alt="Eco-Friendly Icon"
                    style="width: 50px; height: auto"
                  />
                </div>
              </div>
              <div class="media-body p-2 mt-2">
                <h3 class="heading mb-3">Eco-Friendly Guarantee</h3>
                <p>
                  Explore our sustainable tourism practices that support local
                  ecosystems.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block text-center">
              <div class="d-flex justify-content-center">
                <div class="icon">
                  <img
                    src="images/community.png"
                    alt="Eco-Friendly Icon"
                    style="width: 50px; height: auto"
                  />
                </div>
              </div>
              <div class="media-body p-2 mt-2">
                <h3 class="heading mb-3">Nature Lovers Unite</h3>
                <p>
                  Join our community of eco-conscious travelers making a
                  positive impact.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block text-center">
              <div class="d-flex justify-content-center">
                <div class="icon">
                  <img
                    src="images/18438921.png"
                    alt="Eco-Friendly Icon"
                    style="width: 50px; height: auto"
                  />
                </div>
              </div>
              <div class="media-body p-2 mt-2">
                <h3 class="heading mb-3">Sustainable Tourism Practices</h3>
                <p>
                  Learn about our eco-friendly initiatives and how you can
                  contribute.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block text-center">
              <div class="d-flex justify-content-center">
                <div class="icon">
                  <img
                    src="images/18439060.png"
                    alt="Eco-Friendly Icon"
                    style="width: 50px; height: auto"
                  />
                </div>
              </div>
              <div class="media-body p-2 mt-2">
                <h3 class="heading mb-3">Conservation Efforts</h3>
                <p>
                  Discover how our app supports conservation projects around the
                  world.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="ftco-section">
      <div class="container">
        <div class="row justify-content-start mb-5 pb-3">
          <div class="col-md-7 heading-section ftco-animate">
            <span class="subheading">FAQS</span>
            <h2 class="mb-4"><strong>Frequently</strong> Ask Question</h2>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 ftco-animate">
            <div id="accordion">
              <div class="row">
                <div class="col-md-6">
                  <div class="card">
                    <div class="card-header">
                      <a
                        class="card-link"
                        data-toggle="collapse"
                        href="#menuone"
                        aria-expanded="true"
                        aria-controls="menuone"
                        >What is Ecotourism?
                        <span class="collapsed"
                          ><i class="icon-plus-circle"></i></span
                        ><span class="expanded"
                          ><i class="icon-minus-circle"></i></span
                      ></a>
                    </div>
                    <div id="menuone" class="collapse show">
                      <div class="card-body">
                        <p>
                          Ecotourism is responsible travel to natural areas that
                          conserves the environment, sustains the well-being of
                          local people, and involves interpretation and
                          education. It promotes sustainability by minimizing
                          negative impacts on the environment and local culture
                          while maximizing benefits for local communities.
                        </p>
                      </div>
                    </div>
                  </div>

                  <div class="card">
                    <div class="card-header">
                      <a
                        class="card-link"
                        data-toggle="collapse"
                        href="#menutwo"
                        aria-expanded="false"
                        aria-controls="menutwo"
                        >Why should I choose eco-friendly travel?
                        <span class="collapsed"
                          ><i class="icon-plus-circle"></i></span
                        ><span class="expanded"
                          ><i class="icon-minus-circle"></i></span
                      ></a>
                    </div>
                    <div id="menutwo" class="collapse">
                      <div class="card-body">
                        <p>
                          Choosing eco-friendly travel helps reduce your carbon
                          footprint, conserves natural resources, and supports
                          local communities. By traveling sustainably, you are
                          contributing to the preservation of the planet and
                          ensuring that future generations can experience the
                          same natural wonders you enjoy.
                        </p>
                      </div>
                    </div>
                  </div>

                  <div class="card">
                    <div class="card-header">
                      <a
                        class="card-link"
                        data-toggle="collapse"
                        href="#menu3"
                        aria-expanded="false"
                        aria-controls="menu3"
                      >
                        How do I know if some places is eco-friendly?
                        <span class="collapsed"
                          ><i class="icon-plus-circle"></i></span
                        ><span class="expanded"
                          ><i class="icon-minus-circle"></i></span
                      ></a>
                    </div>
                    <div id="menu3" class="collapse">
                      <div class="card-body">
                        <p>
                          Eco-friendly places are certified by reputable
                          sustainability organizations and follow practices such
                          as using renewable energy, reducing water and waste
                          consumption, sourcing local and organic food, and
                          supporting conservation efforts. Look for green
                          certifications like Green Key or EarthCheck.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="card">
                    <div class="card-header">
                      <a
                        class="card-link"
                        data-toggle="collapse"
                        href="#menu4"
                        aria-expanded="false"
                        aria-controls="menu4"
                        >Are the destinations listed on AmaTrip truly
                        sustainable?
                        <span class="collapsed"
                          ><i class="icon-plus-circle"></i></span
                        ><span class="expanded"
                          ><i class="icon-minus-circle"></i></span
                      ></a>
                    </div>
                    <div id="menu4" class="collapse">
                      <div class="card-body">
                        <p>
                          Yes, all destinations on AmaTrip are carefully
                          selected based on their commitment to sustainable
                          tourism practices. We work with local partners who
                          prioritize environmental conservation, cultural
                          preservation, and community empowerment to ensure that
                          tourism benefits both travelers and the planet.
                        </p>
                      </div>
                    </div>
                  </div>

                  <div class="card">
                    <div class="card-header">
                      <a
                        class="card-link"
                        data-toggle="collapse"
                        href="#menu5"
                        aria-expanded="false"
                        aria-controls="menu5"
                        >How can I minimize my environmental impact while
                        traveling?
                        <span class="collapsed"
                          ><i class="icon-plus-circle"></i></span
                        ><span class="expanded"
                          ><i class="icon-minus-circle"></i></span
                      ></a>
                    </div>
                    <div id="menu5" class="collapse">
                      <div class="card-body">
                        <p>
                          To minimize your environmental impact, you can choose
                          eco-friendly accommodations, reduce waste by avoiding
                          single-use plastics, opt for public transport or
                          eco-friendly modes of travel like biking, and support
                          local businesses that promote sustainable practices.
                          Additionally, always respect local cultures and
                          wildlife.
                        </p>
                      </div>
                    </div>
                  </div>

                  <div class="card">
                    <div class="card-header">
                      <a
                        class="card-link"
                        data-toggle="collapse"
                        href="#menu6"
                        aria-expanded="false"
                        aria-controls="menu6"
                        >Can I participate in conservation efforts during my
                        trip?
                        <span class="collapsed"
                          ><i class="icon-plus-circle"></i></span
                        ><span class="expanded"
                          ><i class="icon-minus-circle"></i></span
                      ></a>
                    </div>
                    <div id="menu6" class="collapse">
                      <div class="card-body">
                        <p>
                          Yes! Many of our featured destinations offer
                          opportunities to get involved in conservation efforts,
                          such as volunteering with local environmental
                          projects, participating in wildlife monitoring, or
                          supporting conservation organizations through
                          donations or eco-friendly activities. Check with our
                          travel partners for specific programs available at
                          your destination.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="ftco-section bg-light">
      <div class="container">
        <div class="row justify-content-start mb-5 pb-3">
          <div class="col-md-7 heading-section ftco-animate">
            <span class="subheading">Recent Blog</span>
            <h2><strong>Tips</strong> &amp; Articles</h2>
          </div>
        </div>
        <div class="row d-flex">
        <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4 d-flex ftco-animate">
          <div class="blog-entry align-self-stretch">
          <a href="<?php echo e(route('showblog',$blog)); ?>">
                <?php if($blog->image): ?>
                <img src="<?php echo e(asset('storage/'.$blog->image)); ?>" alt="post" class="card-img-top">
                <?php else: ?>
                <img src="<?php echo e(asset('images/default-placeholder.png')); ?>" alt="default image" class="card-img-top">
                <?php endif; ?>
                </a>
            </a>
            <div class="text p-4 d-block">
              <span class="tag"><?php echo e($blog->published_date); ?></span>
              <h3 class="heading mt-3">
                <a href="<?php echo e(route('showblog',$blog)); ?>"><?php echo e($blog->title); ?></a>
              </h3>
              <?php echo e(Str::limit(strip_tags($blog->content), 100)); ?>

            </div>
          </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </section>

    <section class="ftco-section" id="top-tour-packages">
      <div class="container">
        <div class="row justify-content-start mb-5 pb-3">
          <div class="col-md-7 heading-section ftco-animate">
            <span class="subheading">Special Offers</span>
            <h2 class="mb-4"><strong>Top</strong> Tour Packages</h2>
          </div>
        </div>
      </div>
      <div class="container-fluid">
        <div class="row">
        <?php $__currentLoopData = $wisatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wisata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="col-sm col-md-6 col-lg ftco-animate">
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
      </div>
    </section>



    <section class="ftco-section testimony-section bg-light">
      <div class="container">
        <div class="row justify-content-start">
          <div class="col-md-12 heading-section ftco-animate">
            <span class="subheading">Best EcoTourism Website</span>
            <h2 class="mb-4 pb-3"><strong>Why</strong> Choose Us?</h2>
            <p>
              We are committed to sustainability and offer eco-friendly travel
              experiences that connect you with nature and local cultures. By
              choosing us, you support responsible tourism that benefits the
              environment and empowers local communities. Our carefully curated
              destinations and partners ensure that every trip minimizes
              environmental impact, while providing authentic and meaningful
              adventures. Travel with us and make a positive difference for the
              planet, while enjoying unique, eco-conscious journeys.
            </p>

            <p>
              <a
                href="<?php echo e(route('about')); ?>"
                class="btn btn-primary btn-outline-primary mt-4 px-4 py-3"
                >Read more</a
              >
            </p>
          </div>
        </div>
      </div>
    </section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  let typingTimer;
let doneTypingInterval = 500; // waktu tunggu setelah berhenti mengetik (dalam milidetik)

$('#search-input').on('input', function() {
  clearTimeout(typingTimer);
  let query = $(this).val();

  if (query.length > 2) {
    typingTimer = setTimeout(function() {
      $.ajax({
        url: '<?php echo e(route('search.ajax')); ?>',
        type: 'GET',
        data: { query: query },
        success: function(data) {
          $('#search-results').html(data.html);
        }
      });
    }, doneTypingInterval);
  } else {
    $('#search-results').html('');
  }
});

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('Landing_page.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\www\Amatrip\resources\views/Landing_page/index.blade.php ENDPATH**/ ?>