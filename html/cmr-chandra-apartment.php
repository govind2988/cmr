<?php $page = 'home';
include 'includes/head.php'; ?>


<body>

    <?php include 'includes/headnav.php'; ?>

    <!-- main body start -->
    <main>
        <!-- banner section -->
        <section>
            <!-- banner section -->
            <div
                class="w-full bg-[url('../img/bg/14.jpg')] bg-no-repeat bg-cover bg-center relative z-0 after:w-full after:h-full after:absolute after:top-0 after:left-0 after:bg-white after:bg-opacity-30 after:-z-1">
                <div class="container py-50px">
                    <h1
                        class="text-2xl sm:text-3xl md:text-26px lg:text-3xl xl:text-4xl font-bold text-heading-color mb-15px">
                        <span class="leading-1.3 md:leading-1.3 lg:leading-1.3 xl:leading-1.3">CMR Chandra
                            Apartment</span>
                    </h1>
                    <ul class="breadcrumb flex gap-30px items-center text-sm lg:text-base font-bold pt-4">
                        <li class="home relative leading-1.8 lg:leading-1.8">
                            <a href="index.php"><i class="fas fa-home text-secondary-color"></i> Home</a>
                        </li>
                        <li class="home relative leading-1.8 lg:leading-1.8">
                            <a href="Property.php"> Property</a>
                        </li>
                        <li class="leading-1.8 lg:leading-1.8 text-heading-color">
                            CMR Chandra Apartment
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- details slider -->
        <div>
            <div class="news-slider-container swiper-container relative">
                <!-- product details -->
                <div class="swiper product-details-slider static">
                    <div class="swiper-wrapper mb-10">
                        <!-- card 1 -->
                        <div class="swiper-slide cursor-default">
                            <a href="assets/img/img-slide/31.jpg" class="glightbox overflow-hidden"
                                data-width="118vh"><img class="hover:scale-110 transition-all duration-700"
                                    src="./assets/img/img-slide/31.jpg" alt=""></a>
                        </div>

                        <!-- card 2 -->
                        <div class="swiper-slide cursor-default">
                            <a href="assets/img/img-slide/32.jpg" class="glightbox overflow-hidden"
                                data-width="118vh"><img class="hover:scale-110 transition-all duration-700"
                                    src="./assets/img/img-slide/32.jpg" alt=""></a>
                        </div>

                        <!-- card 3 -->
                        <div class="swiper-slide cursor-default">
                            <a href="assets/img/img-slide/33.jpg" class="glightbox overflow-hidden"
                                data-width="118vh"><img class="hover:scale-110 transition-all duration-700"
                                    src="./assets/img/img-slide/33.jpg" alt=""></a>
                        </div>

                        <!-- card 4 -->
                        <div class="swiper-slide cursor-default">
                            <a href="assets/img/img-slide/34.jpg" class="glightbox overflow-hidden"
                                data-width="118vh"><img class="hover:scale-110 transition-all duration-700"
                                    src="./assets/img/img-slide/34.jpg" alt=""></a>
                        </div>

                        <!-- card 5 -->
                        <div class="swiper-slide cursor-default">
                            <a href="assets/img/img-slide/35.jpg" class="glightbox overflow-hidden"
                                data-width="118vh"><img class="hover:scale-110 transition-all duration-700"
                                    src="./assets/img/img-slide/35.jpg" alt=""></a>
                        </div>
                    </div>
                    <!-- pagination -->
                    <div
                        class="swiper-pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal !-bottom-[6px] block lg:hidden">
                        <span class="swiper-pagination-bullet" tabindex="0" role="button"
                            aria-label="Go to slide 1"></span><span
                            class="swiper-pagination-bullet swiper-pagination-bullet-active" tabindex="0" role="button"
                            aria-label="Go to slide 2" aria-current="true"></span><span class="swiper-pagination-bullet"
                            tabindex="0" role="button" aria-label="Go to slide 3"></span>
                    </div>
                    <!--  navigation -->
                    <div class="hidden lg:block">
                        <div class="swiper-button-next bg-white z-1">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                        <div class="swiper-button-prev bg-white z-1">
                            <i class="fas fa-arrow-left"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- product details section -->
        <section>
            <div class="container modal-container property-tab pt-70px pb-20">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-30px">
                    <!-- details body -->
                    <div class="lg:col-start-1 lg:col-span-8">
                        <!--  top -->
                        <ul class="flex flex-wrap gap-x-15px md:gap-x-35px gap-y-15px items-center mb-30px">
                            <li>
                                <ul class="flex gap-x-15px md:gap-x-30px items-center">
                                    <li>
                                        <a
                                            class="downloadBtn text-xs md:text-sm uppercase text-white px-15px py-10px bg-secondary-color hover:bg-primary-color hover:text-white font-semibold"><span
                                                class="leading-1.8 md:leading-1.8">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                Download Catelog</span></a>
                                    </li>

                                </ul>
                            </li>

                        </ul>
                        </li>
                        </ul>

                        <!-- main -->
                        <div>
                            <h4
                                class="text-2xl md:text-26px lg:text-3xl xl:text-4xl font-bold text-heading-color mb-15px">
                                <span class="leading-1.3 lg:leading-1.3 xl:leading-1.3">CMR Chandra Apartment</span>
                            </h4>
                            <p class="text-sm">
                                <span class="leading-1.8"><i class="flaticon-pin text-secondary-color"></i> Vallalpari
                                    Nagar, Pallikaranai, Chennai.</span>
                            </p>
                            <!-- Description -->
                            <h4
                                class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px">
                                Description
                            </h4>
                            <p class="text-sm lg:text-base my-5">
                                <span class="leading-1.8 lg:leading-1.8">Lorem Ipsum is simply dummy text of the
                                    printing and typesetting industry. Lorem Ipsum has been the industry's standard
                                    dummy text ever since the 1500s, when an unknown printer took a galley of type and
                                    scrambled it to make a type specimen book. It has survived not only five centuries,
                                    but also the leap into electronic typesetting, remaining essentially unchanged. It
                                    was popularised in the 1960s with the release of Letraset sheets containing Lorem
                                    Ipsum passages, and more recently with desktop publishing software like Aldus
                                    PageMaker including versions of Lorem Ipsum.

                                </span>
                            </p>


                            <!-- Property Detail -->
                            <h4
                                class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px">
                                Property Detail
                            </h4>
                            <div class="flex flex-col md:flex-row bg-section-bg-1 mb-60px">
                                <ul
                                    class="px-30px md:px-50px py-5 md:pt-30px md:pb-10 md:border-r md:border-border-color-7">
                                    <li class="text-sm mt-4 font-semibold">
                                        <span class="leading-1.8 min-w-[110px] inline-block flex-shrink-0">Property
                                            ID:</span>
                                        <p class="text-sm lg:text-base inline-block text-heading-color">
                                            <span class="leading-1.8 lg:leading-1.8"> HZ29</span>
                                        </p>
                                    </li>
                                    <li class="text-sm mt-4 font-semibold">
                                        <span class="leading-1.8 min-w-[110px] inline-block flex-shrink-0">Home Area:
                                        </span>
                                        <p class="text-sm lg:text-base inline-block text-heading-color">
                                            <span class="leading-1.8 lg:leading-1.8">
                                                120 sqft</span>
                                        </p>
                                    </li>
                                    <li class="text-sm mt-4 font-semibold">
                                        <span class="leading-1.8 min-w-[110px] inline-block flex-shrink-0">Rooms:</span>
                                        <p class="text-sm lg:text-base inline-block text-heading-color">
                                            <span class="leading-1.8 lg:leading-1.8"> 7</span>
                                        </p>
                                    </li>
                                    <li class="text-sm mt-4 font-semibold">
                                        <span class="leading-1.8 min-w-[110px] inline-block flex-shrink-0">Baths</span>
                                        <p class="text-sm lg:text-base inline-block text-heading-color">
                                            <span class="leading-1.8 lg:leading-1.8"> 2</span>
                                        </p>
                                    </li>
                                    <li class="text-sm mt-4 font-semibold">
                                        <span class="leading-1.8 min-w-[110px] inline-block flex-shrink-0">Year
                                            built:</span>
                                        <p class="text-sm lg:text-base inline-block text-heading-color">
                                            <span class="leading-1.8 lg:leading-1.8"> 1992</span>
                                        </p>
                                    </li>
                                </ul>
                                <ul class="px-30px md:px-50px py-5 md:pt-30px md:pb-10">
                                    <li class="text-sm mt-4 font-semibold">
                                        <span class="leading-1.8 min-w-[110px] inline-block flex-shrink-0">Lot
                                            Area:</span>
                                        <p class="text-sm lg:text-base inline-block text-heading-color">
                                            <span class="leading-1.8 lg:leading-1.8"> HZ29</span>
                                        </p>
                                    </li>
                                    <li class="text-sm mt-4 font-semibold">
                                        <span class="leading-1.8 min-w-[110px] inline-block flex-shrink-0">Lot
                                            dimensions:
                                        </span>
                                        <p class="text-sm lg:text-base inline-block text-heading-color">
                                            <span class="leading-1.8 lg:leading-1.8">
                                                120 sqft</span>
                                        </p>
                                    </li>
                                    <li class="text-sm mt-4 font-semibold">
                                        <span class="leading-1.8 min-w-[110px] inline-block flex-shrink-0">Beds:</span>
                                        <p class="text-sm lg:text-base inline-block text-heading-color">
                                            <span class="leading-1.8 lg:leading-1.8"> 7</span>
                                        </p>
                                    </li>
                                    <li class="text-sm mt-4 font-semibold">
                                        <span class="leading-1.8 min-w-[110px] inline-block flex-shrink-0">Price:</span>
                                        <p class="text-sm lg:text-base inline-block text-heading-color">
                                            <span class="leading-1.8 lg:leading-1.8"> 2</span>
                                        </p>
                                    </li>
                                    <li class="text-sm mt-4 font-semibold">
                                        <span class="leading-1.8 min-w-[110px] inline-block flex-shrink-0">Property
                                            Status:</span>
                                        <p class="text-sm lg:text-base inline-block text-heading-color">
                                            <span class="leading-1.8 lg:leading-1.8">
                                                For Sale</span>
                                        </p>
                                    </li>
                                </ul>
                            </div>
                            <!-- Facts and Features-->
                            <h4
                                class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px">
                                Facts and Features
                            </h4>

                            <ul class="flex flex-wrap mb-45px">
                                <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                                    <div
                                        class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5">
                                        <i class="flaticon-double-bed text-22px text-secondary-color"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm text-heading-color font-normal mb-0.5">
                                            <span class="leading-1.3"> Living Room</span>
                                        </h6>

                                    </div>
                                </li>
                                <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                                    <div
                                        class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5">
                                        <i class="flaticon-double-bed text-22px text-secondary-color"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm text-heading-color font-normal mb-0.5">
                                            <span class="leading-1.3"> Garage</span>
                                        </h6>

                                    </div>
                                </li>
                                <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                                    <div
                                        class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5">
                                        <i class="flaticon-double-bed text-22px text-secondary-color"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm text-heading-color font-normal mb-0.5">
                                            <span class="leading-1.3"> Dining Area</span>
                                        </h6>

                                    </div>
                                </li>
                                <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                                    <div
                                        class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5">
                                        <i class="flaticon-double-bed text-22px text-secondary-color"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm text-heading-color font-normal mb-0.5">
                                            <span class="leading-1.3"> Bedroom</span>
                                        </h6>

                                    </div>
                                </li>
                                <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                                    <div
                                        class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5">
                                        <i class="flaticon-double-bed text-22px text-secondary-color"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm text-heading-color font-normal mb-0.5">
                                            <span class="leading-1.3"> Bathroom</span>
                                        </h6>

                                    </div>
                                </li>
                                <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                                    <div
                                        class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5">
                                        <i class="flaticon-double-bed text-22px text-secondary-color"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm text-heading-color font-normal mb-0.5">
                                            <span class="leading-1.3"> Gym Area</span>
                                        </h6>

                                    </div>
                                </li>
                                <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                                    <div
                                        class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5">
                                        <i class="flaticon-double-bed text-22px text-secondary-color"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm text-heading-color font-normal mb-0.5">
                                            <span class="leading-1.3"> Garden</span>
                                        </h6>

                                    </div>
                                </li>
                                <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                                    <div
                                        class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5">
                                        <i class="flaticon-double-bed text-22px text-secondary-color"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-sm text-heading-color font-normal mb-0.5">
                                            <span class="leading-1.3"> Parking</span>
                                        </h6>

                                    </div>
                                </li>
                            </ul>
                            <!-- Gallery -->
                            <h4
                                class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px">
                                From Our Gallery
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-30px mb-60px">
                                <div class="md:cols-start-1 md:col-span-1 leading-1">
                                    <a href="assets/img/others/14.jpg" class="glightbox w-full leading-1 md:h-full">
                                        <img src="./assets/img/others/14.jpg" alt="" class="w-full md:h-full">
                                    </a>
                                </div>

                                <div class="md:cols-start-1 md:col-span-1 md:row-start-2 md:row-sapn-1 leading-1">
                                    <a href="assets/img/others/15.jpg" class="glightbox w-full leading-1">
                                        <img src="./assets/img/others/15.jpg" alt="" class="w-full">
                                    </a>
                                </div>
                                <div class="md:cols-start-2 md:col-span-1 md:row-start-1 md:row-span-2 leading-1">
                                    <a href="assets/img/others/16.jpg" class="glightbox w-full leading-1 md:h-full"
                                        data-width="56vh">
                                        <img src="./assets/img/others/16.jpg" alt="" class="w-full md:h-full">
                                    </a>
                                </div>
                            </div>

                            <!-- Amenities -->
                            <h4
                                class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px">
                                Amenities
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 mb-60px gap-y-15px">
                                <ul class="flex flex-col gap-y-15px">
                                    <li class="text-sm font-bold">
                                        <label for="dishwasher-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="dishwasher-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            Air Conditioning
                                        </label>
                                    </li>
                                    <li class="text-sm font-bold">
                                        <label for="floor-coverings-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="floor-coverings-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            Gym
                                        </label>
                                    </li>
                                    <li class="text-sm font-bold">
                                        <label for="internet-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="internet-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            Microwave
                                        </label>
                                    </li>
                                    <li class="text-sm font-bold">
                                        <label for="build-wardrobes-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="build-wardrobes-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            Swimming Pool
                                        </label>
                                    </li>
                                    <li class="text-sm font-bold">
                                        <label for="supermarket-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="supermarket-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            Swimming Pool
                                        </label>
                                    </li>
                                </ul>
                                <ul class="flex flex-col gap-y-15px">
                                    <li class="text-sm font-bold">
                                        <label for="kids-zone-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="kids-zone-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            gap-y-15px
                                        </label>
                                    </li>
                                    <li class="text-sm font-bold">
                                        <label for="recreation-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="recreation-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            Recreation
                                        </label>
                                    </li>
                                    <li class="text-sm font-bold">
                                        <label for="microwave-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="microwave-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            Microwave
                                        </label>
                                    </li>
                                    <li class="text-sm font-bold">
                                        <label for="basketball-cout-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="basketball-cout-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            Basketball Cout
                                        </label>
                                    </li>
                                    <li class="text-sm font-bold">
                                        <label for="fireplace-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="fireplace-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            Fireplace
                                        </label>
                                    </li>
                                </ul>
                                <ul class="flex flex-col gap-y-15px">
                                    <li class="text-sm font-bold">
                                        <label for="refrigerator-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="refrigerator-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            Refrigerator
                                        </label>
                                    </li>
                                    <li class="text-sm font-bold">
                                        <label for="window-coverings-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="window-coverings-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            Window Coverings
                                        </label>
                                    </li>

                                    <li class="text-sm font-bold">
                                        <label for="washer-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="washer-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            Washer
                                        </label>
                                    </li>
                                    <li class="text-sm font-bold">
                                        <label for="24x7-security-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="24x7-security-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            24x7 Security
                                        </label>
                                    </li>
                                    <li class="text-sm font-bold">
                                        <label for="indoor-game-type"
                                            class="checkbox-item leading-1.8 group flex items-center cursor-pointer"><input
                                                type="checkbox" id="indoor-game-type" class="hidden" checked>
                                            <span
                                                class="checkmark w-4 h-4 bg-white group-hover:bg-secondary-color border border-border-color-16 transition-all duration-300 relative z-0 after:absolute after:left-1 after:top-0 after:w-[5px] after:h-10px after:rotate-[45deg] after:border after:border-t-0 after:opacity-0 after:border-l-0 after:border-white mr-15px inline-block leading-1"></span>
                                            Indoor Game
                                        </label>
                                    </li>
                                </ul>
                            </div>
                            <!-- Location -->
                            <h4
                                class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px">
                                Location
                            </h4>
                            <div class="h-360px mb-60px">


                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3888.548976007194!2d80.20635257572273!3d12.93668421564153!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a525c3611c9b65b%3A0x47abc60e773853d7!2sCMR%20CONSTCUCTIONS!5e0!3m2!1sen!2sin!4v1729496379149!5m2!1sen!2sin"
                                    style="height:100%;width:100%;border:0px;" allowfullscreen="" aria-hidden="false"
                                    tabindex="0"></iframe>


                            </div>

                            <!-- Floor Plans -->
                            <h4
                                class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px">
                                Floor Plans
                            </h4>
                            <div class="tab plan-tab mb-60px">
                                <div
                                    class="tab-links flex flex-wrap items-center gap-x-5 lg:gap-x-30px xl:gap-x-50px gap-y-10px text-sm lg:text-lg xl:text-xl text-heading-color mb-50px">
                                    <button
                                        class="p-1px border-b-2 border-transparent font-semibold relative leading-1.2 after:w-10px after:h-10px after:border-3px after:border-white after:bg-transparent after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:translate-y-1/2 after:z-10 after:rounded-100%">
                                        First Floor
                                    </button>

                                    <button
                                        class="active p-1px border-b-2 border-transparent font-semibold relative leading-1.2 after:w-10px after:h-10px after:border-3px after:border-white after:bg-transparent after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:translate-y-1/2 after:z-10 after:rounded-100%">
                                        Second Floor
                                    </button>

                                    <button
                                        class="p-1px border-b-2 border-transparent font-semibold relative leading-1.2 after:w-10px after:h-10px after:border-3px after:border-white after:bg-transparent after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:translate-y-1/2 after:z-10 after:rounded-100%">
                                        Third Floor
                                    </button>

                                    <button
                                        class="p-1px border-b-2 border-transparent font-semibold relative leading-1.2 after:w-10px after:h-10px after:border-3px after:border-white after:bg-transparent after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:translate-y-1/2 after:z-10 after:rounded-100%">
                                        Top Garden
                                    </button>
                                </div>

                                <div class="tab-contents">
                                    <!-- content 1 -->
                                    <div class="hidden opacity-0">
                                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-30px gap-y-50px">
                                            <div class="lg:col-start-1 lg:col-span-7">
                                                <img src="./assets/img/others/10.png" class="w-full" alt="#">
                                            </div>
                                            <div class="lg:col-start-8 lg:col-span-5">
                                                <div
                                                    class="px-10 py-5 bg-section-bg-1 grid grid-cols-1 gap-x-30px gap-y-10px mt-50px">
                                                    <div>
                                                        <ul class="flex flex-col gap-y-10px items-stretch">
                                                            <li
                                                                class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                                <ul class="flex justify-between items-center">
                                                                    <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                        Total Area
                                                                    </li>

                                                                    <li
                                                                        class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                        2800 Sq. Ft
                                                                    </li>
                                                                </ul>
                                                            </li>

                                                            <li
                                                                class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                                <ul class="flex justify-between items-center">
                                                                    <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                        Bedroom
                                                                    </li>

                                                                    <li
                                                                        class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                        150 Sq. Ft
                                                                    </li>
                                                                </ul>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div>
                                                        <ul class="flex flex-col gap-y-10px items-stretch">
                                                            <li
                                                                class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                                <ul class="flex justify-between items-center">
                                                                    <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                        Belcony/Pets
                                                                    </li>

                                                                    <li
                                                                        class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                        Allowed
                                                                    </li>
                                                                </ul>
                                                            </li>

                                                            <li
                                                                class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                                <ul class="flex justify-between items-center">
                                                                    <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                        Lounge
                                                                    </li>

                                                                    <li
                                                                        class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                        650 Sq. Ft
                                                                    </li>
                                                                </ul>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <!-- content 2 -->
                                    <div>
                                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-30px gap-y-50px">
                                            <div class="lg:col-start-1 lg:col-span-7">
                                                <img src="./assets/img/others/10.png" class="w-full" alt="#">
                                            </div>
                                            <div class="lg:col-start-8 lg:col-span-5">
                                                <h6
                                                    class="text-xl md:text-22px lg:text-26px xl:text-3xl font-bold text-heading-color mb-15px leading-1.3">
                                                    <span class="leading-1.3"> Second Floor </span>
                                                </h6>
                                                <p class="text-sm lg:text-base">
                                                    <span class="leading-1.8">Enimad minim veniam quis nostrud
                                                        exercitation
                                                        ullamco laboris. Lorem ipsum dolor sit amet cons
                                                        aetetur adipisicing elit sedo eiusmod
                                                        tempor.Incididunt labore et dolore magna aliqua.
                                                        sed ayd minim veniam.</span>
                                                </p>
                                            </div>
                                        </div>
                                        <div
                                            class="px-10 py-5 bg-section-bg-1 grid grid-cols-1 lg:grid-cols-2 gap-x-30px gap-y-10px mt-50px">
                                            <div>
                                                <ul class="flex flex-col gap-y-10px items-stretch">
                                                    <li
                                                        class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                        <ul class="flex justify-between items-center">
                                                            <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                Total Area
                                                            </li>

                                                            <li
                                                                class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                2800 Sq. Ft
                                                            </li>
                                                        </ul>
                                                    </li>

                                                    <li
                                                        class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                        <ul class="flex justify-between items-center">
                                                            <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                Bedroom
                                                            </li>

                                                            <li
                                                                class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                150 Sq. Ft
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div>
                                                <ul class="flex flex-col gap-y-10px items-stretch">
                                                    <li
                                                        class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                        <ul class="flex justify-between items-center">
                                                            <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                Belcony/Pets
                                                            </li>

                                                            <li
                                                                class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                Allowed
                                                            </li>
                                                        </ul>
                                                    </li>

                                                    <li
                                                        class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                        <ul class="flex justify-between items-center">
                                                            <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                Lounge
                                                            </li>

                                                            <li
                                                                class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                650 Sq. Ft
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- content 3 -->
                                    <div class="hidden opacity-0">
                                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-30px gap-y-50px">
                                            <div class="lg:col-start-1 lg:col-span-7">
                                                <img src="./assets/img/others/10.png" class="w-full" alt="#">
                                            </div>
                                            <div class="lg:col-start-8 lg:col-span-5">
                                                <h6
                                                    class="text-xl md:text-22px lg:text-26px xl:text-3xl font-bold text-heading-color mb-15px leading-1.3">
                                                    <span class="leading-1.3"> Thired Floor </span>
                                                </h6>
                                                <p class="text-sm lg:text-base">
                                                    <span class="leading-1.8">Enimad minim veniam quis nostrud
                                                        exercitation
                                                        ullamco laboris. Lorem ipsum dolor sit amet cons
                                                        aetetur adipisicing elit sedo eiusmod
                                                        tempor.Incididunt labore et dolore magna aliqua.
                                                        sed ayd minim veniam.</span>
                                                </p>
                                            </div>
                                        </div>
                                        <div
                                            class="px-10 py-5 bg-section-bg-1 grid grid-cols-1 lg:grid-cols-2 gap-x-30px gap-y-10px mt-50px">
                                            <div>
                                                <ul class="flex flex-col gap-y-10px items-stretch">
                                                    <li
                                                        class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                        <ul class="flex justify-between items-center">
                                                            <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                Total Area
                                                            </li>

                                                            <li
                                                                class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                2800 Sq. Ft
                                                            </li>
                                                        </ul>
                                                    </li>

                                                    <li
                                                        class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                        <ul class="flex justify-between items-center">
                                                            <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                Bedroom
                                                            </li>

                                                            <li
                                                                class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                150 Sq. Ft
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div>
                                                <ul class="flex flex-col gap-y-10px items-stretch">
                                                    <li
                                                        class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                        <ul class="flex justify-between items-center">
                                                            <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                Belcony/Pets
                                                            </li>

                                                            <li
                                                                class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                Allowed
                                                            </li>
                                                        </ul>
                                                    </li>

                                                    <li
                                                        class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                        <ul class="flex justify-between items-center">
                                                            <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                Lounge
                                                            </li>

                                                            <li
                                                                class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                650 Sq. Ft
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- content 4 -->
                                    <div class="hidden opacity-0">
                                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-30px gap-y-50px">
                                            <div class="lg:col-start-1 lg:col-span-7">
                                                <img src="./assets/img/others/10.png" class="w-full" alt="#">
                                            </div>
                                            <div class="lg:col-start-8 lg:col-span-5">
                                                <h6
                                                    class="text-xl md:text-22px lg:text-26px xl:text-3xl font-bold text-heading-color mb-15px leading-1.3">
                                                    <span class="leading-1.3"> Top Garden </span>
                                                </h6>
                                                <p class="text-sm lg:text-base">
                                                    <span class="leading-1.8">Enimad minim veniam quis nostrud
                                                        exercitation
                                                        ullamco laboris. Lorem ipsum dolor sit amet cons
                                                        aetetur adipisicing elit sedo eiusmod
                                                        tempor.Incididunt labore et dolore magna aliqua.
                                                        sed ayd minim veniam.</span>
                                                </p>
                                            </div>
                                        </div>
                                        <div
                                            class="px-10 py-5 bg-section-bg-1 grid grid-cols-1 lg:grid-cols-2 gap-x-30px gap-y-10px mt-50px">
                                            <div>
                                                <ul class="flex flex-col gap-y-10px items-stretch">
                                                    <li
                                                        class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                        <ul class="flex justify-between items-center">
                                                            <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                Total Area
                                                            </li>

                                                            <li
                                                                class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                2800 Sq. Ft
                                                            </li>
                                                        </ul>
                                                    </li>

                                                    <li
                                                        class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                        <ul class="flex justify-between items-center">
                                                            <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                Bedroom
                                                            </li>

                                                            <li
                                                                class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                150 Sq. Ft
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div>
                                                <ul class="flex flex-col gap-y-10px items-stretch">
                                                    <li
                                                        class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                        <ul class="flex justify-between items-center">
                                                            <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                Belcony/Pets
                                                            </li>

                                                            <li
                                                                class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                Allowed
                                                            </li>
                                                        </ul>
                                                    </li>

                                                    <li
                                                        class="text-sm font-semibold relative z-0 before:w-full before:h-1 before:border-b before:border-dashed before:border-color-1 before:absolute before:top-1/2 before:-translate-y-1/2 before:left-0 before:-z-1">
                                                        <ul class="flex justify-between items-center">
                                                            <li class="leading-1.8 pr-10px bg-section-bg-1">
                                                                Lounge
                                                            </li>

                                                            <li
                                                                class="text-sm lg:text-base leading-1.8 pl-10px bg-section-bg-1">
                                                                650 Sq. Ft
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Property Video -->
                            <h4
                                class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px">
                                Property Video
                            </h4>
                            <div class="mb-60px">
                                <div
                                    class="relative z-0 after:w-full after:h-full after:absolute after:left-0 after:top-0 after:bg-primary-color after:opacity-40 after:z-1 w-full h-auto lg:h-[450px] xl:h-[500px] min-h-80 md:min-h-[350px] bg-[url('../img/others/5.jpg')] bg-center bg-no-repeat bg-cover">
                                    <div
                                        class="absolute left-0 top-0 flex justify-center items-center h-full w-full z-10">
                                        <a class="glightbox3 w-50px h-50px lg:w-20 lg:h-20 text-center text-sm lg:text-base text-secondary-color shadow-box-shadow-2 rounded-100% bg-white flex items-center justify-center"
                                            href="https://www.youtube.com/embed/eWUxqVFBq74?autoplay=1&showinfo=0"
                                            data-glightbox="type: video;">
                                            <i class="icon-play"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>




                        </div>
                    </div>
                    <!-- sidebar -->
                    <div class="lg:col-start-9 lg:col-span-4 pt-60px lg:pt-0">
                        <!-- author details -->


                        <!-- Drop Messege For Book -->

                        <div class="p-5 mb-10 border-2 border-border-color-11">
                            <h4 class="text-lg font-semibold text-heading-color mb-25px">
                                <span class="leading-1.3 pl-10px border-l-2 border-secondary-color">Property
                                    Enquiry</span>
                            </h4>

                            <form>
                                <div class="grid gap-10px mb-4">
                                    <!-- name -->
                                    <div class="relative">
                                        <input type="text" placeholder="Your Name*"
                                            class="text-paragraph-color px-5 py-10px outline-none border-2 border-border-color-9 focus:border focus:border-secondary-color h-40px block w-full rounded-none placeholder:text-sm placeholder:text-paragraph-color">
                                    </div>

                                    <div class="relative">
                                        <input type="text" placeholder="Phone Number*"
                                            class="text-paragraph-color px-5 py-10px outline-none border-2 border-border-color-9 focus:border focus:border-secondary-color h-40px block w-full rounded-none placeholder:text-sm placeholder:text-paragraph-color">
                                    </div>
                                    <!-- email -->
                                    <div class="relative">
                                        <input type="text" placeholder="Your e-Mail*"
                                            class="text-paragraph-color px-5 py-10px outline-none border-2 border-border-color-9 focus:border focus:border-secondary-color h-40px block w-full rounded-none placeholder:text-sm placeholder:text-paragraph-color">
                                    </div>
                                    <!-- message -->
                                    <div class="relative">
                                        <textarea placeholder="Write Message..."
                                            class="min-h-[150px] text-paragraph-color px-5 py-10px outline-none border-2 border-border-color-9 focus:border focus:border-secondary-color h-40px block w-full rounded-none placeholder:text-sm placeholder:text-paragraph-color"></textarea>
                                    </div>
                                </div>

                                <!-- submit button -->

                                <div>
                                    <h5
                                        class="uppercase text-sm md:text-base text-white bg-secondary-color hover:bg-primary-color relative group whitespace-nowrap font-normal mb-0 transition-all duration-300 border border-secondary-color hover:border-heading-color inline-block z-0">
                                        <button type="submit"
                                            class="relative z-1 px-5 md:px-25px lg:px-10 py-10px md:py-15px lg:py-17px group-hover:text-white leading-23px uppercase">
                                            Send Messege
                                        </button>
                                    </h5>
                                </div>
                            </form>
                        </div>


                        <!-- Popular Properties-->
                        <div class="p-5 mb-10 border-2 border-border-color-11">
                            <h4 class="text-lg font-semibold text-heading-color mb-25px">
                                <span class="leading-1.3 pl-10px border-l-2 border-secondary-color">Popular
                                    Properties</span>
                            </h4>

                            <div class="news-slider-container swiper-container relative -mx-15px">
                                <!-- apartment cards  -->
                                <div class="swiper popular-properties-slider static">
                                    <div class="swiper-wrapper">
                                        <!-- card 1 -->
                                        <div class="swiper-slide mb-50px cursor-default">
                                            <div class="apart-card mb-50px px-15px">
                                                <div class="group border border-border-color-13 shadow-box-shadow-4">
                                                    <!-- card thumbs -->
                                                    <div class="relative leading-1">
                                                        <a href="cmr-chandra-apartment.php" class="overflow-hidden">
                                                            <img src="./assets/img/projects/cmr_chandra/elevation.jpg"
                                                                class="w-full group-hover:scale-110 transition-all duration-700"
                                                                alt="">
                                                        </a>


                                                    </div>
                                                    <!-- card body -->
                                                    <div class="px-2 pt-30px lg:px-30px">
                                                        <p class="text-secondary-color font-semibold mb-15px uppercase">
                                                            <span class="leading-25px">Ready to Move</span>
                                                        </p>
                                                        <h4
                                                            class="text-lg md:text-xl font-semibold text-heading-color mb-15px">
                                                            <a href="product-details.php"
                                                                class="hover:text-secondary-color leading-1.3">CMR
                                                                Chandra Apartment</a>
                                                        </h4>

                                                        <div class="text-sm">
                                                            <a href="locations.php"
                                                                class="hover:text-secondary-color"><i
                                                                    class="flaticon-pin text-secondary-color mr-0.5"></i>
                                                                Vallalpari Nagar, Pallikaranai, Chennai.
                                                            </a>
                                                        </div>

                                                        <ul class="flex flex-wrap gap-15px pt-4 pb-5">
                                                            <li>
                                                                <p class="leading-1.8 font-bold text-sm">
                                                                    2 & 3 <span class="font-normal">BHK</span>
                                                                </p>
                                                            </li>
                                                            <li>
                                                                <p class="leading-1.8 font-bold text-sm">
                                                                    6 <span class="font-normal">Units</span>
                                                                </p>
                                                            </li>

                                                            <li>
                                                                <p class="leading-1.8 font-bold text-sm">
                                                                    750 to 1200
                                                                    <span class="font-normal">SFt</span>
                                                                </p>
                                                            </li>
                                                        </ul>

                                                    </div>
                                                    <!-- cart footer -->
                                                    <div class="p-5 lg:px-30px border-t border-border-color-1">
                                                        <h5 class="text-lg text-secondary-color font-semibold mb-5px">
                                                            <span class="leading-1.8">₹34L to ₹65L</span>
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="swiper-slide mb-50px cursor-default">
                                            <div class="apart-card mb-50px px-15px">
                                                <div class="group border border-border-color-13 shadow-box-shadow-4">
                                                    <!-- card thumbs -->
                                                    <div class="relative leading-1">
                                                        <a href="cmr-chandra-apartment.php" class="overflow-hidden">
                                                            <img src="./assets/img/projects/cmr_chandra/elevation.jpg"
                                                                class="w-full group-hover:scale-110 transition-all duration-700"
                                                                alt="">
                                                        </a>


                                                    </div>
                                                    <!-- card body -->
                                                    <div class="px-2 pt-30px lg:px-30px">
                                                        <p class="text-secondary-color font-semibold mb-15px uppercase">
                                                            <span class="leading-25px">Ready to Move</span>
                                                        </p>
                                                        <h4
                                                            class="text-lg md:text-xl font-semibold text-heading-color mb-15px">
                                                            <a href="product-details.php"
                                                                class="hover:text-secondary-color leading-1.3">CMR
                                                                Chandra Apartment</a>
                                                        </h4>

                                                        <div class="text-sm">
                                                            <a href="locations.php"
                                                                class="hover:text-secondary-color"><i
                                                                    class="flaticon-pin text-secondary-color mr-0.5"></i>
                                                                Vallalpari Nagar, Pallikaranai, Chennai.
                                                            </a>
                                                        </div>

                                                        <ul class="flex flex-wrap gap-15px pt-4 pb-5">
                                                            <li>
                                                                <p class="leading-1.8 font-bold text-sm">
                                                                    2 & 3 <span class="font-normal">BHK</span>
                                                                </p>
                                                            </li>
                                                            <li>
                                                                <p class="leading-1.8 font-bold text-sm">
                                                                    6 <span class="font-normal">Units</span>
                                                                </p>
                                                            </li>

                                                            <li>
                                                                <p class="leading-1.8 font-bold text-sm">
                                                                    750 to 1200
                                                                    <span class="font-normal">SFt</span>
                                                                </p>
                                                            </li>
                                                        </ul>

                                                    </div>
                                                    <!-- cart footer -->
                                                    <div class="p-5 lg:px-30px border-t border-border-color-1">
                                                        <h5 class="text-lg text-secondary-color font-semibold mb-5px">
                                                            <span class="leading-1.8">₹34L to ₹65L</span>
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <!-- pagination -->
                                    <div
                                        class="swiper-pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal !-bottom-[6px] block">
                                        <span class="swiper-pagination-bullet" tabindex="0" role="button"
                                            aria-label="Go to slide 1"></span><span
                                            class="swiper-pagination-bullet swiper-pagination-bullet-active"
                                            tabindex="0" role="button" aria-label="Go to slide 2"
                                            aria-current="true"></span><span class="swiper-pagination-bullet"
                                            tabindex="0" role="button" aria-label="Go to slide 3"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Leatest Blogs -->

                        <!-- Follow Us -->
                        <div class="p-5 mb-10 border-2 border-border-color-11">
                            <h4 class="text-lg font-semibold text-heading-color mb-25px">
                                <span class="leading-1.3 pl-10px border-l-2 border-secondary-color">Follow Us</span>
                            </h4>
                            <ul class="flex gap-x-15px pt-4">
                                <li>
                                    <a href="https://www.facebook.com"
                                        class="text-sm lg:text-base w-10 h-10 bg-section-bg-1 hover:bg-secondary-color hover:text-white flex items-center justify-center"><i
                                            class="fab fa-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="https://x.com"
                                        class="text-sm lg:text-base w-10 h-10 bg-section-bg-1 hover:bg-secondary-color hover:text-white flex items-center justify-center"><i
                                            class="fab fa-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="https://www.linkedin.com"
                                        class="text-sm lg:text-base w-10 h-10 bg-section-bg-1 hover:bg-secondary-color hover:text-white flex items-center justify-center"><i
                                            class="fab fa-linkedin"></i></a>
                                </li>
                                <li>
                                    <a href="https://www.instagram.com"
                                        class="text-sm lg:text-base w-10 h-10 bg-section-bg-1 hover:bg-secondary-color hover:text-white flex items-center justify-center"><i
                                            class="fab fa-instagram"></i></a>
                                </li>
                            </ul>
                        </div>
                        <!-- Popular Tags -->
                        <div class="p-5 border-2 border-border-color-11">
                            <h4 class="text-lg font-semibold text-heading-color mb-30px">
                                <span class="leading-1.3 pl-10px border-l-2 border-secondary-color">Popular Tags</span>
                            </h4>
                            <ul class="flex gap-10px flex-wrap items-center font-poppins">
                                <li>
                                    <a href="#"
                                        class="text-13px px-6 py-2 leading-1.8 bg-section-bg-1 hover:bg-secondary-color hover:text-white flex items-center justify-center font-bold">popular
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-13px px-6 py-2 leading-1.8 bg-section-bg-1 hover:bg-secondary-color hover:text-white flex items-center justify-center font-bold">
                                        homes
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-13px px-6 py-2 leading-1.8 bg-section-bg-1 hover:bg-secondary-color hover:text-white flex items-center justify-center font-bold">houses
                                        for sale

                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-13px px-6 py-2 leading-1.8 bg-section-bg-1 hover:bg-secondary-color hover:text-white flex items-center justify-center font-bold">
                                        property
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-13px px-6 py-2 leading-1.8 bg-section-bg-1 hover:bg-secondary-color hover:text-white flex items-center justify-center font-bold">
                                        pallikaranai
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-13px px-6 py-2 leading-1.8 bg-section-bg-1 hover:bg-secondary-color hover:text-white flex items-center justify-center font-bold">
                                        sale
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-13px px-6 py-2 leading-1.8 bg-section-bg-1 hover:bg-secondary-color hover:text-white flex items-center justify-center font-bold">house
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-13px px-6 py-2 leading-1.8 bg-section-bg-1 hover:bg-secondary-color hover:text-white flex items-center justify-center font-bold">
                                        appartments
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-13px px-6 py-2 leading-1.8 bg-section-bg-1 hover:bg-secondary-color hover:text-white flex items-center justify-center font-bold">
                                        real estate
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

</body>

</html>