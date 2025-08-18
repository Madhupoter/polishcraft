<div class="header " id="header">
    <!-- Navbar 1 - Bootstrap Brain Component -->
    <nav class="navbar navbar-expand-md bsb-navbar bsb-navbar-hover bsb-navbar-caret">
        <div class="container">
            <div class="navbar-brand">
                <div class="brand-logos">
                    <a href="index.php" class="wesite-logo">
                        <img src="Assets/images/Home/logo-white.webp" alt="" class="logo img-fluid ">
                    </a>
                </div>
            </div>
            <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-list"
                    viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                        d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z" />
                </svg>
            </button>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel">
                        <img src="Assets/images/Home/logo.webp" alt="" class="logo">
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="nav-top">
                    <div class="mobile-num">
                        <a href="tel:" class="nav-link-2"><i class="fa-solid fa-phone nav-link-2 me-2"></i>+91 96202
                            09020</a>
                        <a href="mailto:info@polishcrafts.in" class="nav-link-2 me-2"><i
                                class="fa-regular fa-envelope nav-link-2 me-2"></i>info@polishcrafts.in</a>
                        <a href="">
                            <img src="Assets/images/Home/instagram-logo.webp" class="me-2 social-icon" alt="">
                        </a>
                        <a href="">
                            <img src="Assets/images/Home/linkdin-logo.webp" class="social-icon" alt="">
                        </a>

                    </div>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav justify-content-end flex-grow-1">
                        <!-- <li class="nav-item">
                            <a class="nav-link <?php if($page=='home'){echo 'active';}?>" aria-current="page"
                                href="index.php"> Home</a>
                        </li> -->
                        <li class="nav-item">
                            <a class="nav-link <?php if($page=='WhoWeAre'){echo 'active';}?>" aria-current="page"
                                href="Who_We_Are.php"> Who We Are</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if($page=='why'){echo 'active';}?>" aria-current="page"
                                href="Why_Polishcraft.php">Why Polish Crafts</a>
                        </li>

                        <div class="mobile">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle <?php if($page=='WhatWeDo'){echo 'active';}?>" href="#!" id="accountDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">What  We Do</a>
                                <ul class="dropdown-menu border-0 shadow bsb-zoomIn pt-3 pb-3 " aria-labelledby="accountDropdown">
                                    <li><a class="dropdown-item text-uppercase" href="Pigmented_PU_Coatings.php">Pigmented PU Coatings</a></li>
                                    <li><a class="dropdown-item text-uppercase" href="PU_Clear_Coatings.php">PU Clear Coatings</a></li>
                                    <li><a class="dropdown-item text-uppercase" href="Door_Polishing.php">Door Polishing</a></li>
                                    <li><a class="dropdown-item text-uppercase" href="Back-Painted_Glass_Coatings.php">Back-Painted Glass Coatings</a></li>
                                    <li><a class="dropdown-item text-uppercase" href="Monocoat_oil.php">MONOCOAT OIL</a></li>
                                </ul>
                            </li>
                        </div>

                        <div class="desktop">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle <?php if($page=='WhatWeDo'){echo 'active';}?>" href="#!"
                                    id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">What  We Do</a>
                                <ul class="dropdown-menu dropdown-menu-md-end bsb-dropdown-animation bsb-zoomIn"
                                    aria-labelledby="accountDropdown">
    
                                    <div class="main-dropdown-items">
    
                                        <div class="main-dropdown-items-content">
                                            <div class="bg-image hover-zoom">
                                                <a href="Pigmented_PU_Coatings.php">
                                                    <img src="Assets/images/Header-Images/Pigment_Coating.webp" alt=""
                                                        class="img-fluid mb-2 dp-image ">
                                                </a>
                                            </div>
                                            <h6>Pigmented PU Coatings</h6>
                                            <p class="mb-2">Pigmented PU Coating is a finishing process where a layer of
                                                pigmented paint is applied to a surface to enhance its appearance and
                                                durability.</p>
                                            <p> <strong>Pigmented PU Coating</strong> available for <strong>Veneer, Wood,
                                                    Furnitures, Wardrobes, Modular Kitchens </strong></p>
                                            <a class="icon-link text-decoration-none p-2 ps-0 rounded mt-2 ms-1 text-center icon-link-hover text-dark"
                                                href="Pigmented_PU_Coatings.php">
                                                Know More
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="svg-inline--fa fa-arrow-right bi" aria-hidden="true"
                                                    focusable="false" data-prefix="fas" data-icon="paper-plane" role="img"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                                    data-fa-i2svg="">
                                                    <path
                                                        d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z" />
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="main-dropdown-items-content">
                                            <div class="bg-image hover-zoom">
                                                <a href="PU_Clear_Coatings.php">
                                                    <img src="Assets/images/Header-Images/PU-Coating.webp" alt=""
                                                        class="img-fluid mb-2 dp-image">
                                                </a>
                                            </div>
    
                                            <h6>PU Clear Coatings</h6>
                                            <p class="mb-2">PU Clear Coatings are protective finishes made of polyurethane,
                                                known for their excellent durability, scratch resistance, and glossy or
                                                matte appearance. </p>
                                            <p> <strong>PU Clear Coating</strong> available for <strong>Veneer, Wood,
                                                    Furnitures, Wardrobes, Modular Kitchens </strong></p>
                                            <a class="icon-link text-decoration-none p-2 ps-0 rounded mt-2 ms-1 text-center icon-link-hover text-dark"
                                                href="PU_Clear_Coatings.php">
                                                Know More
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="svg-inline--fa fa-arrow-right bi" aria-hidden="true"
                                                    focusable="false" data-prefix="fas" data-icon="paper-plane" role="img"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                                    data-fa-i2svg="">
                                                    <path
                                                        d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z" />
                                                </svg>
                                            </a>
                                        </div>
    
                                        <div class="main-dropdown-items-content">
                                            <div class="bg-image hover-zoom">
                                                <a href="Door_Polishing.php">
                                                    <img src="Assets/images/Header-Images/Door_Polishing.webp" alt=""
                                                        class="img-fluid mb-2 dp-image">
                                                </a>
                                            </div>
                                            <h6>Door Polishing</h6>
                                            <p class="">Door polishing involves the application of polish or varnish to
                                                wooden doors to enhance their natural grain and improve longevity. </p>
                                            <a class="icon-link text-decoration-none p-2  pt-0  ps-0 rounded mt-2 ms-1 text-center icon-link-hover text-dark"
                                                href="Door_Polishing.php">
                                                Know More
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="svg-inline--fa fa-arrow-right bi" aria-hidden="true"
                                                    focusable="false" data-prefix="fas" data-icon="paper-plane" role="img"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                                    data-fa-i2svg="">
                                                    <path
                                                        d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z" />
                                                </svg>
                                            </a>
                                        </div>
    
                                        <div class="main-dropdown-items-content">
                                            <div class="bg-image hover-zoom">
                                                <a href="Back-Painted_Glass_Coatings.php">
                                                    <img src="Assets/images/Header-Images/Back_Painted-Glass.webp" alt=""
                                                        class="img-fluid mb-2 dp-image ">
                                                </a>
                                            </div>
    
                                            <h6>Back-Painted Glass Coatings</h6>
                                            <p class="">Back-glass painted coatings refer
                                                to the application of high-quality paint
                                                on the reverse side of a
                                                glass panel. </p>
                                            <a class="icon-link text-decoration-none p-2 ps-0 pt-0 rounded mt-2 ms-1 text-center icon-link-hover text-dark"
                                                href="Back-Painted_Glass_Coatings.php">
                                                Know More
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="svg-inline--fa fa-arrow-right bi" aria-hidden="true"
                                                    focusable="false" data-prefix="fas" data-icon="paper-plane" role="img"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                                    data-fa-i2svg="">
                                                    <path
                                                        d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z" />
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="main-dropdown-items-content">
                                            <div class="bg-image hover-zoom">
                                                <a href="Monocoat_oil.php">
                                                    <img src="Assets/images/Header-Images/MONOCOAT_OIL.webp" alt=""
                                                        class="img-fluid mb-2 dp-image ">
                                                </a>
                                            </div>
    
                                            <h6>MONOCOAT OIL</h6>
                                            <p class="">Monocoat Oil is a high-quality, eco-friendly wood finishing product
                                                designed to provide superior protection and enhancement to surfaces.</p>
                                            <a class="icon-link text-decoration-none p-2 ps-0 pt-0 rounded mt-2 ms-1 text-center icon-link-hover text-dark"
                                                href="Monocoat_oil.php">
                                                Know More
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="svg-inline--fa fa-arrow-right bi" aria-hidden="true"
                                                    focusable="false" data-prefix="fas" data-icon="paper-plane" role="img"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                                    data-fa-i2svg="">
                                                    <path
                                                        d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
    
                                </ul>
                            </li>
    
                        </div>

                        <li class="nav-item">
                            <a class="nav-link <?php if($page=='FactoryTour'){echo 'active';}?>" aria-current="page"
                                href="#">Factory Tour</a>
                        </li>



                        <li class="nav-item">
                            <a class="nav-link <?php if($page=='PORTFOLIO'){echo 'active';}?>" aria-current="page"
                                href="Portfolio_Of_Polishcrafts.php">Portfolio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if($page=='Blogs'){echo 'active';}?>" aria-current="page"
                                href="Blogs_Of_Polishcrafts.php">Blogs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if($page=='CONTACT'){echo 'active';}?>" aria-current="page"
                                href="Contact_Of_Polishcrafts.php">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</div>