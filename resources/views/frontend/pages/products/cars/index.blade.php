@extends('frontend.layout.app')
@section('content')
<!-- Your content here -->



<div class="container">

    <!-- Key Specifications and details area -->
    <div class="row">


        <div class="col-12 col-lg-4 col-xl-4 col-md-3 mb-20 ">
            <div class="details-side-card mb-4">
                <div class="car-info">
                    <h5>2016 Toyota Fielder wxb hybrid 2016</h5>
                    <p>Dhaka, Dhaka</p>



                    <div class="car-price mb-3">
                        <span>Currency and price</span>

                    </div>
                    <div class="d-flex justify-content-between">
                        <span><i class="fa-regular fa-eye"></i>Views: 120</span>
                        <span><i class="fa-regular fa-clock"></i>Last Updated: 16 May 2026</span>
                    </div>
                </div>
            </div>
            <!-- car card filter section start -->
        </div>


        <div class="col-12 col-lg-8 col-xl-8 col-md-9 mb-20">
            <div class="container-headers">
           <h3>Body Type</h3>
           <a href="#">View All →</a>
       </div>
            <div class="row g-3">
                <!-- Vehicle Listing Card -->
                <div class="col-12">
                    <div class="card border-light rounded-2 overflow-hidden h-100" style="--bs-border-color: #e9ecef;">
                        <div class="row g-0 h-100">
                            <!-- Left: Image Section (40% on desktop, full width on mobile) -->
                            <div class="col-12 col-md-5 position-relative overflow-hidden" style="height: 235px;">
                                <!-- Carousel for Images -->
                                <div id="carouselVehicle1" class="carousel slide h-100" data-bs-ride="carousel">
                                    <div class="carousel-inner h-100">
                                        <div class="carousel-item active h-100">
                                            <img src="https://www.motortrend.com/uploads/sites/5/2020/05/2020-ford-transit-connect-01.jpg" 
                                                 alt="2021 Haval H9 panoramic - slide 1" 
                                                 class="w-100 h-100" 
                                                 style="object-fit: cover;">
                                        </div>
                                        <div class="carousel-item h-100">
                                            <img src="https://www.motortrend.com/uploads/sites/5/2020/05/2020-ford-transit-connect-02.jpg" 
                                                 alt="2021 Haval H9 panoramic - slide 2" 
                                                 class="w-100 h-100" 
                                                 style="object-fit: cover;">
                                        </div>
                                        <div class="carousel-item h-100">
                                            <img src="https://www.motortrend.com/uploads/sites/5/2020/05/2020-ford-transit-connect-03.jpg" 
                                                 alt="2021 Haval H9 panoramic - slide 3" 
                                                 class="w-100 h-100" 
                                                 style="object-fit: cover;">
                                        </div>
                                    </div>
                                    
                                    <!-- Carousel Controls (Previous/Next) -->
                                    <button class="carousel-control-prev position-absolute start-0 top-50 translate-middle-y" 
                                            type="button" data-bs-target="#carouselVehicle1" data-bs-slide="prev"
                                            style="z-index: 10; background: none; border: none; width: 40px; height: 40px; left: 5px;">
                                        <span class="carousel-control-prev-icon d-flex align-items-center justify-content-center rounded-circle" 
                                              style="width: 40px; height: 40px; background-color: rgba(255, 255, 255, 0.8); transition: all 0.3s; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);" 
                                              onmouseover="this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.25)'" 
                                              onmouseout="this.style.boxShadow='0 2px 4px rgba(0, 0, 0, 0.1)'">
                                            <i class="bi bi-chevron-left" style="color: #198754; font-size: 20px;"></i>
                                        </span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    
                                    <a class="arrows next slick-arrow slick-disabled" style="" aria-disabled="true"><i class="fa fa-angle-right"></i></a>
                                    
                                    <!-- Carousel Indicators (Bottom-Center) -->
                                    <div class="carousel-indicators position-absolute bottom-0 start-50 translate-middle-x mb-2" style="z-index: 5;">
                                        <button type="button" data-bs-target="#carouselVehicle1" data-bs-slide-to="0" class="active rounded-circle" 
                                                style="width: 6px; height: 6px; background-color: #198754; border: none; cursor: pointer; transition: background-color 0.3s;"></button>
                                        <button type="button" data-bs-target="#carouselVehicle1" data-bs-slide-to="1" class="rounded-circle" 
                                                style="width: 6px; height: 6px; background-color: #d3d3d3; border: none; cursor: pointer; transition: background-color 0.3s;"></button>
                                        <button type="button" data-bs-target="#carouselVehicle1" data-bs-slide-to="2" class="rounded-circle" 
                                                style="width: 6px; height: 6px; background-color: #d3d3d3; border: none; cursor: pointer; transition: background-color 0.3s;"></button>
                                    </div>
                                </div>
                                
                                <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const carousel1 = document.getElementById('carouselVehicle1');
                                    if (carousel1) {
                                        carousel1.addEventListener('slide.bs.carousel', function(e) {
                                            const buttons = carousel1.querySelectorAll('.carousel-indicators button');
                                            buttons.forEach(btn => {
                                                btn.style.backgroundColor = '#d3d3d3';
                                            });
                                            buttons[e.to].style.backgroundColor = '#198754';
                                        });
                                    }
                                });
                                </script>
                                
                                <!-- Heart Favorite Icon (Top-Left) -->
                                <button class="btn btn-sm position-absolute top-0 start-0 m-2 bg-white rounded-circle d-flex align-items-center justify-content-center" 
                                        style="width: 36px; height: 36px; border: none; z-index: 10;">
                                    <i class="bi bi-heart text-success" style="font-size: 18px;"></i>
                                </button>
                                
                                <!-- Image Count Badge (Bottom-Left) -->
                                <div class="position-absolute bottom-0 start-0 m-2 bg-success text-white px-2 py-1 rounded-1 d-flex align-items-center gap-1" 
                                     style="font-size: 12px; z-index: 10;">
                                    <i class="bi bi-images" style="font-size: 14px;"></i>
                                    <span>3</span>
                                </div>
                            </div>

                            <!-- Right: Content Section (60% on desktop, full width on mobile) -->
                            <div class="col-12 col-md-7 d-flex flex-column p-3 p-md-4">
                                <!-- Title Area -->
                                <div class="mb-2">
                                    <h5 class="fw-bold text-dark mb-2" style="font-size: 18px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">
                                        2021 Haval H9 panoramic su...
                                    </h5>
                                    <small class="text-muted d-flex align-items-center gap-1">
                                        <i class="bi bi-geo-alt-fill text-danger" style="font-size: 12px;"></i>
                                        <span>Dhaka</span>
                                    </small>
                                </div>

                                <!-- Divider -->
                                <hr class="my-2">

                                <!-- Vehicle Stats Row -->
                                <div class="row g-2 mb-3">
                                    <!-- Price -->
                                    <div class="col-4">
                                        <small class="text-muted d-block fw-semibold" style="font-size: 11px;">PRICE</small>
                                        <span class="text-danger fw-bold" style="font-size: 14px;">NEGOTIABLE</span>
                                    </div>
                                    <!-- Mileage -->
                                    <div class="col-4">
                                        <small class="text-muted d-block fw-semibold" style="font-size: 11px;">MILEAGE</small>
                                        <span class="text-secondary fw-bold" style="font-size: 14px;">69,000 KM</span>
                                    </div>
                                    <!-- Fuel & Transmission -->
                                    <div class="col-4">
                                        <small class="text-muted d-block fw-semibold" style="font-size: 11px;">DETAILS</small>
                                        <small class="d-flex align-items-center gap-1 text-dark" style="font-size: 12px;">
                                            <i class="bi bi-fuel-pump" style="font-size: 12px;"></i>
                                            <span>2L (Petrol)</span>
                                        </small>
                                        <small class="d-flex align-items-center gap-1 text-dark" style="font-size: 12px;">
                                            <i class="bi bi-gear" style="font-size: 12px;"></i>
                                            <span>Automatic</span>
                                        </small>
                                    </div>
                                </div>

                                <!-- Description -->
                                <p class="text-muted mb-3" style="font-size: 14px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    চাকার কন্ডিশন ভালো আছে। গাড়ির সামগ্রিক অবস্থা অত্যন্ত ভালো এবং রক্ষণাবেক্ষণ সুন্দরভাবে করা হয়েছে।
                                </p>

                                <!-- Divider -->
                                <hr class="my-2">

                                <!-- Footer: Posted Time -->
                                <small class="text-muted d-flex align-items-center gap-1" style="font-size: 12px;">
                                    <i class="bi bi-clock-history" style="font-size: 12px;"></i>
                                    <span>Posted 15 minutes ago</span>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Cards (Example) -->
                <div class="col-12">
                    <div class="card border-light rounded-2 overflow-hidden h-100" style="--bs-border-color: #e9ecef;">
                        <div class="row g-0 h-100">
                            <!-- Left: Image Section -->
                            <div class="col-12 col-md-5 position-relative overflow-hidden" style="height: 235px;">
                                <!-- Carousel for Images -->
                                <div id="carouselVehicle2" class="carousel slide h-100" data-bs-ride="carousel">
                                    <div class="carousel-inner h-100">
                                        <div class="carousel-item active h-100">
                                            <img src="https://www.motortrend.com/uploads/sites/5/2020/05/2020-ford-transit-connect-02.jpg" 
                                                 alt="2020 Honda CR-V - slide 1" 
                                                 class="w-100 h-100" 
                                                 style="object-fit: cover;">
                                        </div>
                                        <div class="carousel-item h-100">
                                            <img src="https://www.motortrend.com/uploads/sites/5/2020/05/2020-ford-transit-connect-03.jpg" 
                                                 alt="2020 Honda CR-V - slide 2" 
                                                 class="w-100 h-100" 
                                                 style="object-fit: cover;">
                                        </div>
                                        <div class="carousel-item h-100">
                                            <img src="https://www.motortrend.com/uploads/sites/5/2020/05/2020-ford-transit-connect-01.jpg" 
                                                 alt="2020 Honda CR-V - slide 3" 
                                                 class="w-100 h-100" 
                                                 style="object-fit: cover;">
                                        </div>
                                        <div class="carousel-item h-100">
                                            <img src="https://www.motortrend.com/uploads/sites/5/2020/05/2020-ford-transit-connect-04.jpg" 
                                                 alt="2020 Honda CR-V - slide 4" 
                                                 class="w-100 h-100" 
                                                 style="object-fit: cover;">
                                        </div>
                                        <div class="carousel-item h-100">
                                            <img src="https://www.motortrend.com/uploads/sites/5/2020/05/2020-ford-transit-connect-05.jpg" 
                                                 alt="2020 Honda CR-V - slide 5" 
                                                 class="w-100 h-100" 
                                                 style="object-fit: cover;">
                                        </div>
                                    </div>
                                    
                                    <!-- Carousel Controls (Previous/Next) -->
                                    <button class="carousel-control-prev position-absolute start-0 top-50 translate-middle-y" 
                                            type="button" data-bs-target="#carouselVehicle2" data-bs-slide="prev"
                                            style="z-index: 10; background: none; border: none; width: 40px; height: 40px; left: 5px;">
                                        <span class="carousel-control-prev-icon d-flex align-items-center justify-content-center rounded-circle" 
                                              style="width: 40px; height: 40px; background-color: rgba(255, 255, 255, 0.8); transition: all 0.3s; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);" 
                                              onmouseover="this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.25)'" 
                                              onmouseout="this.style.boxShadow='0 2px 4px rgba(0, 0, 0, 0.1)'">
                                            <i class="bi bi-chevron-left" style="color: #198754; font-size: 20px;"></i>
                                        </span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    
                                    <button class="carousel-control-next position-absolute end-0 top-50 translate-middle-y" 
                                            type="button" data-bs-target="#carouselVehicle2" data-bs-slide="next"
                                            style="z-index: 10; background: none; border: none; width: 40px; height: 40px; right: 5px;">
                                        <span class="carousel-control-next-icon d-flex align-items-center justify-content-center rounded-circle" 
                                              style="width: 40px; height: 40px; background-color: rgba(255, 255, 255, 0.8); transition: all 0.3s; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);" 
                                              onmouseover="this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.25)'" 
                                              onmouseout="this.style.boxShadow='0 2px 4px rgba(0, 0, 0, 0.1)'">
                                            <i class="bi bi-chevron-right" style="color: #198754; font-size: 20px;"></i>
                                        </span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                    
                                    <!-- Carousel Indicators (Bottom-Center) -->
                                    <div class="carousel-indicators position-absolute bottom-0 start-50 translate-middle-x mb-2" style="z-index: 5;">
                                        <button type="button" data-bs-target="#carouselVehicle2" data-bs-slide-to="0" class="active rounded-circle" 
                                                style="width: 6px; height: 6px; background-color: #198754; border: none; cursor: pointer; transition: background-color 0.3s;"></button>
                                        <button type="button" data-bs-target="#carouselVehicle2" data-bs-slide-to="1" class="rounded-circle" 
                                                style="width: 6px; height: 6px; background-color: #d3d3d3; border: none; cursor: pointer; transition: background-color 0.3s;"></button>
                                        <button type="button" data-bs-target="#carouselVehicle2" data-bs-slide-to="2" class="rounded-circle" 
                                                style="width: 6px; height: 6px; background-color: #d3d3d3; border: none; cursor: pointer; transition: background-color 0.3s;"></button>
                                        <button type="button" data-bs-target="#carouselVehicle2" data-bs-slide-to="3" class="rounded-circle" 
                                                style="width: 6px; height: 6px; background-color: #d3d3d3; border: none; cursor: pointer; transition: background-color 0.3s;"></button>
                                        <button type="button" data-bs-target="#carouselVehicle2" data-bs-slide-to="4" class="rounded-circle" 
                                                style="width: 6px; height: 6px; background-color: #d3d3d3; border: none; cursor: pointer; transition: background-color 0.3s;"></button>
                                    </div>
                                </div>
                                
                                <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const carousel2 = document.getElementById('carouselVehicle2');
                                    if (carousel2) {
                                        carousel2.addEventListener('slide.bs.carousel', function(e) {
                                            const buttons = carousel2.querySelectorAll('.carousel-indicators button');
                                            buttons.forEach(btn => {
                                                btn.style.backgroundColor = '#d3d3d3';
                                            });
                                            buttons[e.to].style.backgroundColor = '#198754';
                                        });
                                    }
                                });
                                </script>
                                
                                <!-- Heart Favorite Icon (Top-Left) -->
                                <button class="btn btn-sm position-absolute top-0 start-0 m-2 bg-white rounded-circle d-flex align-items-center justify-content-center" 
                                        style="width: 36px; height: 36px; border: none; z-index: 10;">
                                    <i class="bi bi-heart text-success" style="font-size: 18px;"></i>
                                </button>
                                
                                <!-- Image Count Badge (Bottom-Left) -->
                                <div class="position-absolute bottom-0 start-0 m-2 bg-success text-white px-2 py-1 rounded-1 d-flex align-items-center gap-1" 
                                     style="font-size: 12px; z-index: 10;">
                                    <i class="bi bi-images" style="font-size: 14px;"></i>
                                    <span>5</span>
                                </div>
                            </div>

                            <!-- Right: Content Section -->
                            <div class="col-12 col-md-7 d-flex flex-column p-3 p-md-4">
                                <div class="mb-2">
                                    <h5 class="fw-bold text-dark mb-2" style="font-size: 18px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">
                                        2020 Honda CR-V EX 2020
                                    </h5>
                                    <small class="text-muted d-flex align-items-center gap-1">
                                        <i class="bi bi-geo-alt-fill text-danger" style="font-size: 12px;"></i>
                                        <span>Dhaka</span>
                                    </small>
                                </div>

                                <hr class="my-2">

                                <div class="row g-2 mb-3">
                                    <div class="col-4">
                                        <small class="text-muted d-block fw-semibold" style="font-size: 11px;">PRICE</small>
                                        <span class="text-danger fw-bold" style="font-size: 14px;">23 Lac</span>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted d-block fw-semibold" style="font-size: 11px;">MILEAGE</small>
                                        <span class="text-secondary fw-bold" style="font-size: 14px;">45,000 KM</span>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted d-block fw-semibold" style="font-size: 11px;">DETAILS</small>
                                        <small class="d-flex align-items-center gap-1 text-dark" style="font-size: 12px;">
                                            <i class="bi bi-fuel-pump" style="font-size: 12px;"></i>
                                            <span>2L (Petrol)</span>
                                        </small>
                                        <small class="d-flex align-items-center gap-1 text-dark" style="font-size: 12px;">
                                            <i class="bi bi-gear" style="font-size: 12px;"></i>
                                            <span>Automatic</span>
                                        </small>
                                    </div>
                                </div>

                                <p class="text-muted mb-3" style="font-size: 14px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    নতুনের মতো অবস্থায় আছে। সম্পূর্ণ সার্ভিস রেকর্ড সহ।
                                </p>

                                <hr class="my-2">

                                <small class="text-muted d-flex align-items-center gap-1" style="font-size: 12px;">
                                    <i class="bi bi-clock-history" style="font-size: 12px;"></i>
                                    <span>Posted 2 hours ago</span>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- cars card start -->
        </div>


    </div>
</div>


@endsection