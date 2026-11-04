<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">
    <link rel="stylesheet" href="./css/style.css">
    <title>Fantasy Web App</title>
</head>

<body>
    <!-- Button trigger modal -->

    <div class="main_livetoast p-3" style="z-index:9999;display: none;">
        <div id="liveToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">

            <div class="toast-body bg-success bg-gradient text-white">
                Inquiry Submitted Successfully
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade contactmodal" id="contactmodal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Connect with Our Experts</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="inquiry-form" id="inquiryForm" data-id="modal">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control fullname" name="fullname"
                                    placeholder="Enter Full Name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control email" name="email" required
                                    placeholder="Enter E-Mail">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Mobile Number</label>
                                <input type="number" class="form-control mobile mobile_code"  oninput="this.value = this.value.slice(0, 15)" required name="mobile"
                                    placeholder="Phone Number">
                                <input type="hidden" name="full_mobile" class="full_mobile">

                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Message</label>
                                <textarea class="form-control message" name="message" rows="3"
                                    placeholder="Share your app vision..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer p-0 border-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="common_btn_line">submit
                                <div class="main_loader_new" style="display:none">
                                    <div class="main_loader"><span class="loader"></span></div>
                                </div>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <!-- header start -->
    <header>
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <img src="./images/Logo.png" alt="" srcset="">
                </div>
                <div class="d-flex">
                    <div class="d-none d-md-block">
                        <div class="links">
                            <a href="#" class="active">Home</a>
                            <a href="#fantasysports">Fantasy Sports</a>
                            <a href="#features">Features</a>
                        </div>
                    </div>
                    <div class="d-none d-md-block ms-5">
                        <a href="#contactus" class="btn_header">Conatct Us</a>
                    </div>

                    <div class="d-md-none">
                        <i class="fa-solid fa-bars menuopen"></i>
                        <i class="fa-solid fa-xmark closeicon"></i>
                    </div>
                </div>
            </div>
            <div class="d-md-none menulinks mt-4">
                <div class="links flex-column gap-2">
                    <a href="#" class="active">Home</a>
                    <a href="#">Fantasy Sports</a>
                    <a href="#">Features</a>
                </div>
                <div class="mt-4">
                    <a href="#contactus" class="btn_header">Conatct Us</a>

                </div>
            </div>

        </div>
    </header>
    <!-- header end -->

    <!-- banner design start -->
    <section>
        <div class="container">
            <div class="banner_sec">
                <div class="row justify-content-center">
                    <div class="col-md-10 col-lg-7">
                        <div class="banner_content text-center">
                            <h1 class="mb-3 mb-md-5 pb-0 pb-md-5">


                                Lead the Fantasy Sports Revolution with Cutting-Edge Product
                            </h1>
                            <div class="d-none d-md-block">
                                <div class="banner_img ">
                                    <div class="sports_list">
                                        <img src="./images/cricket.png" alt="" srcset="">
                                        Cricket
                                    </div>
                                    <div class="sports_list">
                                        <img src="./images/football.png" alt="" srcset="">
                                        Football
                                    </div>
                                    <div class="sports_list">
                                        <img src="./images/kabaddi.png" alt="" srcset="">
                                        kabaddi
                                    </div>
                                    <div class="sports_list">
                                        <img src="./images/basketball.png" alt="" srcset="">
                                        Basketball
                                    </div>
                                    <div class="sports_list">
                                        <img src="./images/baseball.png" alt="" srcset="">
                                        Baseball
                                    </div>
                                </div>
                            </div>
                            <!-- Swiper -->
                            <div class="banner_img d-md-none">
                                <div class="swiper bannersider">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <div class="sports_list">
                                                <img src="./images/cricket.png" alt="" srcset="">
                                                Cricket
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="sports_list">
                                                <img src="./images/football.png" alt="" srcset="">
                                                Football
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="sports_list">
                                                <img src="./images/kabaddi.png" alt="" srcset="">
                                                kabaddi
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="sports_list">
                                                <img src="./images/basketball.png" alt="" srcset="">
                                                Basketball
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="sports_list">
                                                <img src="./images/baseball.png" alt="" srcset="">
                                                Baseball
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-pagination"></div>
                                </div>
                            </div>


                            <p>
                                Boost your business with a top-tier Fantasy Sports App Development Company! We deliver
                                cutting-edge, feature-rich fantasy sports platforms tailored to your needs, ensuring
                                seamless user engagement, real-time data integration, and an immersive gaming
                                experience.
                                Stay ahead of the competition with our innovative solutions! 🚀
                            </p>
                            <a href="#" class="common_btn_line" data-bs-toggle="modal"
                                data-bs-target="#contactmodal">Quick Demo</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- service start -->
    <section class="service_sec" id="fantasysports">
        <div class="container">
            <div class="service_content">
                <div class="text-center">
                    <h3 class="common_title">Fantasy Sports we serve
                    </h3>
                </div>
                <div class="grid_service">
                    <div class="main_serv_box">
                        <img src="./images/icons/cricket.png" alt="">
                        Fantasy Cricket
                    </div>
                    <div class="main_serv_box">
                        <img src="./images/icons/football.png" alt="">
                        FantasyFootball
                    </div>
                    <div class="main_serv_box">
                        <img src="./images/icons/kabaddi.png" alt="">
                        Fantasy kabaddi
                    </div>
                    <div class="main_serv_box">
                        <img src="./images/icons/gamepad.png" alt="">
                        Fantasy Esports
                    </div>
                    <div class="main_serv_box">
                        <img src="./images/icons/basketball-ball.png" alt="">
                        Fantasy Basketball
                    </div>
                    <div class="main_serv_box">
                        <img src="./images/icons/baseball.png" alt="">
                        Fantasy Baseball
                    </div>
                    <div class="main_serv_box">
                        <img src="./images/icons/ice-hockey.png" alt="">
                        Fantasy Hockey
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- service End -->

    <!-- offer start -->
    <section class="Our_offerings_sec">
        <div class="container">
            <div class="text-start d-lg-none mb-3 mb-lg-0">
                <h3 class="common_title">Our Offerings
                </h3>
                <p class="common_description">
                    Optimize your Fantasy Sports App with our expert solutions for scalability and performance
                    issues during peak usage.
                </p>
            </div>
            <div class="row justify-content-between">
                <div class="col-md-12 col-lg-7 order-2 order-lg-1">
                    <div class="text-start d-none d-lg-block">
                        <h3 class="common_title">Our Offerings
                        </h3>
                        <p class="common_description">
                            Optimize your Fantasy Sports App with our expert solutions for scalability and performance
                            issues during peak usage.
                        </p>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-lg-12 col-xl-6 mb-3 mb-md-0 mb-lg-3 mb-xl-0">
                            <div class="content_offering">
                                <img src="./images/web_app.svg" alt="" srcset="">
                                <h6>Create Your Ultimate Fantasy Sports Platform
                                </h6>
                                <p>
                                    Rely on us—your trusted Fantasy Sports App Development Company. With skilled
                                    developers, competitive pricing, and swift delivery, we’re the perfect choice for
                                    your Fantasy Sports App.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-12 col-xl-6">
                            <div class="content_offering">
                                <img src="./images/Troubleshoot.svg" alt="" srcset="">
                                <h6>Diagnose and Fix Issues in Your Web/App Solutions
                                </h6>
                                <p>
                                    Need fast and reliable solutions to tackle scalability issues and performance
                                    glitches in your Fantasy Sports App during peak usage? Leverage our technical
                                    expertise to enhance and optimize your app.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-lg-5 order-1 order-lg-2 mb-3 mb-lg-0">
                    <img src="./images/Our_offerings.png" class="left_img" alt="">
                </div>
            </div>
        </div>
    </section>
    <!-- offer end -->

    <!-- platform feature start -->

    <section class="Platform_feature_sec">
        <div class="container">
            <h3 class="common_title">Fantasy Sports Platform Features</h3>
            <!-- Swiper -->
            <div class="d-md-none mt-3">
                <div class="swiper fantasyfeatureslider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="feature-card">
                                <h3><i class="fa-solid fa-chart-line"></i> Seamless Scalability</h3>
                                <p>Catapult and amass a large set of crowd without taking a backseat on performance
                                    perks and
                                    latency loops.</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="feature-card">
                                <h3><i class="fa-solid fa-shield-halved"></i> Extended Security</h3>
                                <p>With the robust AWS security mechanisms you can now freely integrate plethora of
                                    features and
                                    no longer face security tampering and data leak issues</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="feature-card">
                                <h3><i class="fa-solid fa-laptop"></i> Device Diversity</h3>
                                <p>You can invite PCs, Smartphones and even Tablets users. As our Fantasy Sports App
                                    Development
                                    Platform is compatible with multi-platform services.</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="feature-card">
                                <h3><i class="fa-solid fa-credit-card"></i> Multiple Payment Gateways</h3>
                                <p>We as a dynamic Fantasy Sports App Development Company offer popular payment gateways
                                    with
                                    swift, secured, quicker payment process & checkouts on our platform.</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="feature-card">
                                <h3><i class="fa-solid fa-futbol"></i> Multi-Sport Platform</h3>
                                <p>With passion fueled sports like Football & Cricket to globally emerging ones like
                                    Kabaddi,
                                    Baseball, Basketball & Esports. Our Fantasy Sports App development is a one stop
                                    spot.</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="feature-card">
                                <h3><i class="fa-solid fa-rocket"></i> Ready to Reach Platform</h3>
                                <p>Wait no longer! Our Application is packed with latest technologies and is ready for
                                    you to
                                    captivate audiences. Pitch your app now.</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
            <div class="d-none d-md-block">
                <div class="row g-3 g-md-4 mt-3 mt-md-5">
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <h3><i class="fa-solid fa-chart-line"></i> Seamless Scalability</h3>
                            <p>Catapult and amass a large set of crowd without taking a backseat on performance perks
                                and
                                latency loops.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <h3><i class="fa-solid fa-shield-halved"></i> Extended Security</h3>
                            <p>With the robust AWS security mechanisms you can now freely integrate plethora of features
                                and
                                no longer face security tampering and data leak issues</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <h3><i class="fa-solid fa-laptop"></i> Device Diversity</h3>
                            <p>You can invite PCs, Smartphones and even Tablets users. As our Fantasy Sports App
                                Development
                                Platform is compatible with multi-platform services.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <h3><i class="fa-solid fa-credit-card"></i> Multiple Payment Gateways</h3>
                            <p>We as a dynamic Fantasy Sports App Development Company offer popular payment gateways
                                with
                                swift, secured, quicker payment process & checkouts on our platform.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <h3><i class="fa-solid fa-futbol"></i> Multi-Sport Platform</h3>
                            <p>With passion fueled sports like Football & Cricket to globally emerging ones like
                                Kabaddi,
                                Baseball, Basketball & Esports. Our Fantasy Sports App development is a one stop spot.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <h3><i class="fa-solid fa-rocket"></i> Ready to Reach Platform</h3>
                            <p>Wait no longer! Our Application is packed with latest technologies and is ready for you
                                to
                                captivate audiences. Pitch your app now.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- platform feature end -->

    <!-- feature start -->
    <section class="features-section" id="features">
        <div class="container">
            <div class="text-center">
                <h3 class="common_title">Features</h3>
            </div>
            <!-- Swiper -->
            <div class="d-md-none mt-3">
                <div class="swiper featureslider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="feature-box">
                                <span class="icon"><i class="fa-solid fa-signal"></i></span>
                                <div class="content">
                                    <h4>Real-Time Data Feeds & Live Match Updates</h4>
                                    <p>Keep users engaged with instant match updates, live scoring, team statistics, and
                                        expert-backed insights for a competitive fantasy gaming experience.</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="feature-box">
                                <span class="icon"><i class="fa-solid fa-gamepad"></i></span>
                                <div class="content">
                                    <h4>Multi-Sport & Esports Integration</h4>
                                    <p>Expand audience reach by offering fantasy leagues for cricket, football,
                                        basketball,
                                        kabaddi, baseball, hockey, and esports, catering to a global fan base.</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="feature-box">
                                <span class="icon"><i class="fa-solid fa-credit-card"></i></span>
                                <div class="content">
                                    <h4>Crypto Payments</h4>
                                    <p>To augment secured & seamless transactions we provide a Crypto Payment feature on
                                        our Fantasy Sports Platform. It accelerates global participation ease & Payment
                                        Transparency. And facilitates cross-boundary transactions on app.</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="feature-box">
                                <span class="icon"><i class="fa-solid fa-cloud"></i></span>
                                <div class="content">
                                    <h4>Scalable & Secure Cloud Infrastructure</h4>
                                    <p>Ensure seamless performance during peak traffic with cloud-based scalability,
                                        backed by enterprise-grade security and regulatory compliance.</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="feature-box">
                                <span class="icon"><i class="fa-solid fa-chart-line"></i></span>
                                <div class="content">
                                    <h4>AI-Powered Player Insights & Predictions</h4>
                                    <p>Enhance user engagement with real-time AI-driven player performance analysis,
                                        helping users make informed fantasy team selections.</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="feature-box">
                                <span class="icon"><i class="fa-solid fa-coins"></i></span>
                                <div class="content">
                                    <h4>Dual Economy Model: Coins & Real Money Gaming (RMG)</h4>
                                    <p>Offer users the flexibility to play with virtual coins for fun or real money for
                                        high-stakes competition, maximizing engagement and revenue potential while
                                        catering to diverse audience preferences.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
            <div class="d-none d-md-block">
                <div class="row mt-3 mt-md-5">
                    <div class="col-md-6 mb-4">
                        <div class="feature-box">
                            <span class="icon"><i class="fa-solid fa-signal"></i></span>
                            <div class="content">
                                <h4>Real-Time Data Feeds & Live Match Updates</h4>
                                <p>Keep users engaged with instant match updates, live scoring, team statistics, and
                                    expert-backed insights for a competitive fantasy gaming experience.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6  mb-4">
                        <div class="feature-box">
                            <span class="icon"><i class="fa-solid fa-gamepad"></i></span>
                            <div class="content">
                                <h4>Multi-Sport & Esports Integration</h4>
                                <p>Expand audience reach by offering fantasy leagues for cricket, football, basketball,
                                    kabaddi, baseball, hockey, and esports, catering to a global fan base.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6  mb-4">
                        <div class="feature-box">
                            <span class="icon"><i class="fa-solid fa-credit-card"></i></span>
                            <div class="content">
                                <h4>Crypto Payments</h4>
                                <p>To augment secured & seamless transactions we provide a Crypto Payment feature on our
                                    Fantasy Sports Platform. It accelerates global participation ease & Payment
                                    Transparency. And facilitates cross-boundary transactions on app.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6  mb-4">
                        <div class="feature-box">
                            <span class="icon"><i class="fa-solid fa-cloud"></i></span>
                            <div class="content">
                                <h4>Scalable & Secure Cloud Infrastructure</h4>
                                <p>Ensure seamless performance during peak traffic with cloud-based scalability, backed
                                    by enterprise-grade security and regulatory compliance.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6  mb-4">
                        <div class="feature-box">
                            <span class="icon"><i class="fa-solid fa-chart-line"></i></span>
                            <div class="content">
                                <h4>AI-Powered Player Insights & Predictions</h4>
                                <p>Enhance user engagement with real-time AI-driven player performance analysis, helping
                                    users make informed fantasy team selections.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6  mb-4">
                        <div class="feature-box">
                            <span class="icon"><i class="fa-solid fa-coins"></i> </span>
                            <div class="content">
                                <h4>Dual Economy Model: Coins & Real Money Gaming (RMG)</h4>
                                <p>Offer users the flexibility to play with virtual coins for fun or real money for
                                    high-stakes competition, maximizing engagement and revenue potential while catering
                                    to diverse audience preferences.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- feature end -->

    <section class="tech-stack-section">
        <div class="container">
            <div class="mainsec">
                <div class="text-center mb-3 mb-md-5">
                    <h3 class="common_title">Fantasy Sports App Development Tech Stack</h3>
                </div>

                <div class="row justify-content-between align-items-center">
                    <div class="col-md-7 col-lg-5 mb-3 mb-md-0">
                        <img src="./images/Mobile development-cuate.svg" alt="" class="sidetechimg">
                    </div>
                    <div class="col-md-5 col-lg-6">
                        <div>
                            <!-- Frontend Technologies -->
                            <div class="tech-category">
                                <h2 class="category-title">Frontend Technologies</h2>
                                <div class="tech-grid">
                                    <div class="tech-item">
                                        <img src="./images/html5-frontend.svg" alt="HTML">
                                        <span class="tooltip">HTML5</span>
                                    </div>
                                    <div class="tech-item">
                                        <img src="./images/css-frontend.svg" alt="CSS">
                                        <span class="tooltip">CSS3</span>
                                    </div>
                                    <div class="tech-item">
                                        <img src="./images/ios.svg" alt="iOS">
                                        <span class="tooltip">iOS Development</span>
                                    </div>
                                    <div class="tech-item">
                                        <img src="./images/and.svg" alt="Android">
                                        <span class="tooltip">Android Development</span>
                                    </div>
                                    <div class="tech-item">
                                        <img src="./images/Flutter.svg" alt="Flutter">
                                        <span class="tooltip">Flutter</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Backend Technologies -->
                            <div class="tech-category mt-4 mt-md-5">
                                <h2 class="category-title">Backend Technologies</h2>
                                <div class="tech-grid">
                                    <div class="tech-item">
                                        <img src="./images/expression.svg" alt="Express.js">
                                        <span class="tooltip">Express.js</span>
                                    </div>
                                    <div class="tech-item">
                                        <img src="./images/mongoDB.svg" alt="MongoDB">
                                        <span class="tooltip">MongoDB</span>
                                    </div>
                                    <div class="tech-item">
                                        <img src="./images/mysql.svg" alt="MySQL">
                                        <span class="tooltip">MySQL</span>
                                    </div>
                                    <div class="tech-item">
                                        <img src="./images/js.svg" alt="JavaScript">
                                        <span class="tooltip">JavaScript</span>
                                    </div>
                                    <div class="tech-item">
                                        <img src="./images/github.svg" alt="GitHub">
                                        <span class="tooltip">GitHub</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mt-3 mt-md-5">
                                <p>A global payment gateway that supports over 20+ different providers across multiple
                                    countries.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>



    <!-- FAQS start -->
    <section class="faqs">
        <div class="container">
            <div class="text-center">
                <h3 class="common_title">FAQ's
                </h3>
            </div>
            <div class="row justify-content-center mt-3 mt-md-5">
                <div class="col-md-10">
                    <div class="accordion custom-accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="false">
                                    What types of fantasy sports can be integrated into this platform?

                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Our platform supports a diverse range of fantasy sports, including cricket,
                                    football, basketball, kabaddi, baseball, hockey, and esports. This allows businesses
                                    to cater to a global audience with varying sports preferences, enhancing user
                                    engagement and monetization opportunities.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo">
                                    Is the platform scalable and compatible across different devices?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, the platform is designed with scalability in mind, ensuring smooth performance
                                    on desktops, smartphones, and tablets. This cross-device compatibility guarantees a
                                    seamless user experience, helping businesses maximize audience reach and retention.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree">
                                    What payment solutions are available for a seamless transaction experience?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    The platform integrates multiple trusted payment gateways, ensuring secure and
                                    hassle-free transactions. With support for various regional and international
                                    payment methods, businesses can effectively monetize their user base without
                                    geographical limitations.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFour">
                                    How does the platform ensure data security and regulatory compliance?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Security is a top priority, with AWS-backed data protection measures that safeguard
                                    user information against breaches. Additionally, the platform is designed to comply
                                    with industry regulations, helping businesses operate legally and maintain trust
                                    among users.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFive">
                                    How can businesses maximize user engagement and retention on this platform?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Our platform is designed to keep users engaged through gamification, loyalty
                                    programs, and social interaction features. Businesses can leverage referral bonuses,
                                    season-long contests, in-app communities, and AI-driven personalized recommendations
                                    to enhance user retention. Additionally, push notifications and real-time updates
                                    ensure users stay actively involved, leading to higher participation rates and
                                    increased revenue potential.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- FAQS end -->

    <!-- Contact us start -->
    <section class="contactform" id="contactus">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8">
                    <div>
                        <div class="text-center">
                            <h3 class="common_title mb-3 mb-md-5">Connect with Our Experts</h3>
                        </div>
                        <form class="inquiry-form">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" class="form-control fullname" name="fullname"
                                        placeholder="Enter Full Name">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">E-Mail</label>
                                    <input type="email" class="form-control email" name="email" required
                                        placeholder="Enter E-Mail">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Mobile Number</label>
                                    <input type="number" class="form-control mobile mobile_code"  oninput="this.value = this.value.slice(0, 15)" required name="mobile"
                                        placeholder="Phone Number">
                                    <input type="hidden" name="full_mobile" class="full_mobile">

                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Message</label>
                                    <textarea class="form-control message" name="message" rows="3"
                                        placeholder="Share your app vision..."></textarea>
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="common_btn_line">Submit
                                    <div class="main_loader_new" style="display:none">
                                        <div class="main_loader"><span class="loader"></span></div>
                                    </div>
                                </button>
                            </div>
                        </form>

                    </div>






                </div>
            </div>
        </div>

    </section>
    <!-- Contact us end -->
    <!-- foote start -->
    <footer class="footer">
        <div class="container">
            <div class="row justify-content-between top-footer g-4">
                <div class="col-md-4 col-lg-4">
                    <img src="./images/logodark.png" alt="Fsports Games Logo" class="footer-logo">
                    <p class="mt-3">
                        Fsports Games is an interactive white-label fantasy sports app development company for sports
                        enthusiasts.
                    </p>
                </div>

                <div class="col-md-3 col-lg-3">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled d-flex flex-column">
                        <li><a href="#">Home</a></li>

                        <li><a href="#fantasysports">Fantasy Sports</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#contactus">Contact</a></li>
                    </ul>
                </div>

                <div class="col-md-4 col-lg-3">
                <h5>For quick inquiries</h5>
                <ul class="list-unstyled d-flex flex-column mt-3">
                        <li><a href="mailto:hello@fsportsgames.com" class="common_btn_line2 text-center d-block w-100">hello@fsportsgames.com</a></li>
                    </ul>
                    <div class="mt-2">
                        <a href="#" class="common_btn_line d-block w-100 text-center mt-0" data-bs-toggle="modal" data-bs-target="#contactmodal">Quick
                            Demo</a>
                    </div>
                </div>
            </div>

            <hr class="my-4 border-secondary">

            <div class="bottom-footer text-center">
                <p class="mb-2 mb-lg-0">© 2025 Fsports Games</p>
            </div>
        </div>
    </footer>
    <!-- foote end -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
        crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput-jquery.min.js"></script>

    <script src="./js/script.js"></script>


    <script>

        $(".inquiry-form").on("submit", function (e) {
            e.preventDefault(); // Prevent default form submission first

            $(".main_loader_new").show();

            let form = $(this); // Get the current form instance
            let country_code = form.find(".iti__selected-dial-code").html(); // Find inside the current form
            let number = form.find(".mobile_code").val(); // Find inside the current form

            if (country_code && number) {
                form.find(".full_mobile").val(`${country_code} ${number}`); // Set full_mobile inside current form
            }

            $.ajax({
                url: "inquiry.php",
                type: "POST",
                data: form.serialize(), // Serialize the current form
                success: function (response) {
                    if (response === "success") {
                        form[0].reset(); // Reset only the current form
                        $(".main_loader_new").hide();
                        $(".contactmodal").modal('hide');
                        $(".main_livetoast").show();
                        setTimeout(function () {
                            $(".main_livetoast").fadeOut();
                        }, 3000);
                    } else if (response === "email_error") {
                        alert("Email not sent");
                    } else {
                        alert("Something Went Wrong");
                    }
                },
                error: function () {
                    alert("Server Error, Please Try Again");
                }
            });
        });






    </script>

</body>

</html>