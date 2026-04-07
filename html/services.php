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
                        <span class="leading-1.3 md:leading-1.3 lg:leading-1.3 xl:leading-1.3">Services</span>
                    </h1>
                    <ul class="breadcrumb flex gap-30px items-center text-sm lg:text-base font-bold pt-4">
                        <li class="home relative leading-1.8 lg:leading-1.8">
                            <a href="index.php"><i class="fas fa-home text-secondary-color"></i> Home</a>
                        </li>
                        <li class="leading-1.8 lg:leading-1.8 text-heading-color">
                            Services
                        </li>
                    </ul>
                </div>
            </div>
        </section>





        <section>
            <div class="container pt-115px pb-90px">


                <div class="service-cards flex flex-wrap justify-center items-center text-center -mx-15px">
                    <!-- card 1 -->
                    <div class="service-card basis-full sm:basis-1/2 lg:basis-1/3 px-15px mb-30px">
                        <div
                            class="border border-border-color-1 shadow-box-shadow-1 bg-white relative py-10 pb-35px px-30px transition-all duration-300">
                            <div class="text-center mb-5">
                                <img src="./assets/img/icons/icon-img/21.png" alt="" class="inline-block">
                            </div>
                            <h6 class="text-lg md:text-xl lg:text-22px xl:text-2xl text-heading-color font-bold">
                                <a class="hover:text-secondary-color leading-1.3 mb-1" href="services.php">Building
                                    Construction </a>
                            </h6>
                            <p class="text-sm mb-25px">
                                <span class="leading-1.8">over 1 million+ homes for sale available on the website, we
                                    can match you with a house you will want to call home.</span>
                            </p>

                            <span
                                class="hover-line absolute bottom-0 left-0 w-0 h-1 bg-secondary-color transition-all duration-300 block"></span>
                        </div>
                    </div>
                    <!-- card 2 -->
                    <div class="service-card active basis-full sm:basis-1/2 lg:basis-1/3 px-15px mb-30px">
                        <div
                            class="border border-border-color-1 shadow-box-shadow-1 bg-white relative py-10 pb-35px px-30px transition-all duration-300">
                            <div class="text-center mb-5">
                                <img src="./assets/img/icons/icon-img/22.png" alt="" class="inline-block">
                            </div>
                            <h6 class="text-lg md:text-xl lg:text-22px xl:text-2xl text-heading-color font-bold">
                                <a class="hover:text-secondary-color leading-1.3 mb-1" href="services.php">Joint
                                    Venture</a>
                            </h6>
                            <p class="text-sm mb-25px">
                                <span class="leading-1.8">over 1 million+ homes for sale available on the website, we
                                    can match you with a house you will want to call home.</span>
                            </p>

                            <span
                                class="hover-line absolute bottom-0 left-0 w-0 h-1 bg-secondary-color transition-all duration-300 block"></span>
                        </div>
                    </div>
                    <!-- card 3 -->
                    <div class="service-card basis-full sm:basis-1/2 lg:basis-1/3 px-15px mb-30px">
                        <div
                            class="border border-border-color-1 shadow-box-shadow-1 bg-white relative py-10 pb-35px px-30px transition-all duration-300">
                            <div class="text-center mb-5">
                                <img src="./assets/img/icons/icon-img/23.png" alt="" class="inline-block">
                            </div>
                            <h6 class="text-lg md:text-xl lg:text-22px xl:text-2xl text-heading-color font-bold">
                                <a class="hover:text-secondary-color leading-1.3 mb-1" href="services.php">Manpower
                                    Supply</a>
                            </h6>
                            <p class="text-sm mb-25px">
                                <span class="leading-1.8">over 1 million+ homes for sale available on the website, we
                                    can match you with a house you will want to call home.</span>
                            </p>

                            <span
                                class="hover-line absolute bottom-0 left-0 w-0 h-1 bg-secondary-color transition-all duration-300 block"></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>


    </main>



    <?php include 'includes/footer.php'; ?>

</body>

</html>