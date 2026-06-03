    <!-- <section id="hero" class="hero section dark-background">

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="zoom-out">
            <h1>Better Solutions For Your Business</h1>
            <p>We are team of talented designers making websites with Bootstrap</p>
            <div class="d-flex">
              <a href="#about" class="btn-get-started">Get Started</a>
              <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="glightbox btn-watch-video d-flex align-items-center"><i class="bi bi-play-circle"></i><span>Watch Video</span></a>
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="200">
            <img src="assets/img/hero-img.png" class="img-fluid animated" alt="">
          </div>
        </div>
      </div>

    </section> -->


    <section id="billboard hero" class="position-relative overflow-hidden dark-background hero-section">
        <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner h-100">
                <div class="carousel-item active">
                    <img src="{{ asset('frontend/assets/img/tmp/caruasol/background-clean-03.png') }}" class="d-block w-100" alt="hero" />
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('frontend/assets/img/tmp/caruasol/background-clean-04.png') }}" class="d-block w-100" alt="hero-02" />
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('frontend/assets/img/tmp/caruasol/background-clean.png') }}" class="d-block w-100" alt="hero-03" />
                </div>
            </div>

            <!-- slide content -->

            <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                <p>Find cars for sale and for rent near you.</p>
                <h1>Find Your Perfect Car</h1>
                <div class="mt-4">
                    <div class="d-flex justify-content-center gap-3 mb-4">
                        <a href="#" class="text-white text-decoration-none">All</a>
                        <a href="#" class="text-white text-decoration-none">New</a>
                        <a href="#" class="text-white text-decoration-none">Used</a>
                    </div>


                    <div class="search-box shadow-lg d-flex justify-content-center gap-5 bg-white p-3 rounded-pill w-100">
                        <select class="form-select border-0 rounded-pill bg-light">
                            <option>Any Makes</option>
                        </select>
                        <select class="form-select border-0 rounded-pill bg-light">
                            <option>Any Models</option>
                        </select>
                        <select class="form-select border-0 rounded-pill bg-light">
                            <option>Prices</option>
                        </select>
                        <select class="form-select border-0 rounded-pill bg-light">
                            <option>All Places</option>
                        </select>
                        <button class="btn btn-primary rounded-pill px-4">Search Cars</button>
                    </div>


                    <br><br>
                    <p class="fw-light">Or Browse Featured Model</p>
                    <div class="d-flex justify-content-center flex-wrap gap-2">
                        <button class="btn category-btn">SUV</button>
                        <button class="btn category-btn">Sedan</button>
                        <button class="btn category-btn">Hatchback</button>
                        <button class="btn category-btn">Coupe</button>
                        <button class="btn category-btn">Hybrid</button>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>
    