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
                        <span class="leading-1.3 md:leading-1.3 lg:leading-1.3 xl:leading-1.3">Property</span>
                    </h1>
                    <ul class="breadcrumb flex gap-30px items-center text-sm lg:text-base font-bold pt-4">
                        <li class="home relative leading-1.8 lg:leading-1.8">
                            <a href="index.php"><i class="fas fa-home text-secondary-color"></i> Home</a>
                        </li>
                        <li class="leading-1.8 lg:leading-1.8 text-heading-color">
                            Property
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- poperty section -->
        <section>
            <div class="container modal-container tab property-tab py-10">
                <!-- property cards -->
                <div class="-mx-15px">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
                        <!-- card 1 -->
                        <div class="apart-card mb-50px px-15px">
                            <div class="group border border-border-color-13 shadow-box-shadow-4">
                                <!-- card thumbs -->
                                <div class="relative leading-1">
                                    <a href="cmr-chandra-apartment.php" class="overflow-hidden">
                                        <img src="./assets/img/projects/cmr_chandra/elevation.jpg"
                                            class="w-full group-hover:scale-110 transition-all duration-700" alt="">
                                    </a>


                                </div>
                                <!-- card body -->
                                <div class="px-5 pt-30px lg:px-30px">
                                    <p class="text-secondary-color font-semibold mb-15px uppercase">
                                        <span class="leading-25px">Ready to Move</span>
                                    </p>
                                    <h4
                                        class="text-lg md:text-xl lg:text-22px font-semibold text-heading-color mb-15px">
                                        <a href="product-details.php" class="hover:text-secondary-color leading-1.3">CMR
                                            Chandra Apartment</a>
                                    </h4>

                                    <div class="text-sm">
                                        <a href="locations.php" class="hover:text-secondary-color"><i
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

            </div>
            </div>

            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

</body>

</html>