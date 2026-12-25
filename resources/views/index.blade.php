<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html prefix="og: http://ogp.me/ns#" {{ lang_attributes() }}>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{content_meta_title}</title>
    <meta name="keywords" content="{content_meta_keywords}">
    <meta name="description" content="{content_meta_description}">
    <meta property="og:title" content="{content_meta_title}">
    <meta property="og:type" content="{og_type}">
    <meta property="og:url" content="{content_url}">
    <meta property="og:image" content="{content_image}">
    <meta property="og:description" content="{og_description}">
    <meta property="og:site_name" content="{og_site_name}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/services.css') }}" type="text/css">
</head>
<body class="Services">

    <header class="svc-header">
        <div class="container">
            <div class="svc-header-inner">
                <div class="svc-brand">
                    <module type="logo" />
                </div>
                <nav class="svc-nav-menu svc-nav">
                    <module type="menu" template="svc-top-menu" />
                </nav>
                <div class="svc-header-cta">
                    <a class="svc-btn svc-btn-outline" href="#contact">Contacts</a>
                </div>
                <button type="button" class="svc-nav-toggle" aria-label="Menu" aria-expanded="false">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <main>
        <div class="edit main-content" data-layout-container rel="content" field="content">

            <section class="svc-hero" id="top" style="background-image:url('{{ template_asset('img/hero.jpg') }}');">
                <div class="svc-hero-copy">
                    <h1>Business Consulting</h1>
                    <p>Business consultations and project management for innovative businesses and startups.</p>
                    <a class="svc-btn" href="#services">Our Services</a>
                </div>
            </section>

            <section class="svc-section is-muted" id="about">
                <div class="container">
                    <div class="svc-section-head">
                        <h2>About Us</h2>
                    </div>
                    <div class="svc-about">
                        <p>We are a team of professionals in the field of services related to the activities of commercial companies since their inception and their subsequent work. Our goal is to save time and energy in the mandatory administrative procedures at the beginning of any start-up business.</p>
                    </div>
                </div>
            </section>

            <section class="svc-section is-muted" id="why">
                <div class="container">
                    <div class="svc-section-head">
                        <h2>Why Choose Us?</h2>
                        <p>We will provide you with the best services based on our significant industry experience.</p>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="svc-feature">
                                <span class="svc-feature-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"></circle><circle cx="12" cy="12" r="4"></circle><circle cx="12" cy="12" r="1.4" fill="currentColor" stroke="none"></circle></svg>
                                </span>
                                <h3>10 years of work</h3>
                                <p>We have established ourselves as professionals in our field, working with both small and well-known brands.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="svc-feature">
                                <span class="svc-feature-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="6" r="3"></circle><path d="M12 9v4"></path><circle cx="6" cy="18" r="2.4"></circle><circle cx="18" cy="18" r="2.4"></circle><path d="M12 13 6.8 16M12 13l5.2 3"></path></svg>
                                </span>
                                <h3>Individual approach</h3>
                                <p>Every company has its conception and motto. We work to develop unique products.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="svc-feature">
                                <span class="svc-feature-icon">
                                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.4 3.9 1.1 4.6 5 5-3.9.4-4.6 1.1-5 5-.4-3.9-1.1-4.6-5-5 3.9-.4 4.6-1.1 5-5Zm6 9c.2 2 .6 2.4 2.6 2.6-2 .2-2.4.6-2.6 2.6-.2-2-.6-2.4-2.6-2.6 2-.2 2.4-.6 2.6-2.6Z"></path></svg>
                                </span>
                                <h3>We grow for the future</h3>
                                <p>Highly skilled professionals will help your business grow on par with the new technologies.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="svc-section" id="services">
                <div class="container">
                    <div class="svc-section-head">
                        <h2>Our Services</h2>
                        <p>We offer a wide range of services in creative spheres. Here is what we can offer to your company:</p>
                    </div>

                    <div class="row svc-service-row">
                        <div class="col-lg-6 svc-service-img">
                            <img src="{{ template_asset('img/service-1.jpg') }}" alt="Strategic enterprise management">
                        </div>
                        <div class="col-lg-6 svc-service-text">
                            <h3>Strategic Enterprise Management</h3>
                            <p>Our services and products are specially designed to serve the needs of your business. We offer innovative solutions that save time and resources. Everything you need is in our expertise.</p>
                        </div>
                    </div>

                    <div class="row svc-service-row flex-lg-row-reverse">
                        <div class="col-lg-6 svc-service-img">
                            <img src="{{ template_asset('img/service-2.jpg') }}" alt="Company personnel management">
                        </div>
                        <div class="col-lg-6 svc-service-text">
                            <h3>Company Personnel Management</h3>
                            <p>The management of each company is reduced to a minimum of two main occupations. One is related to the internal management of the company and the other is the business part and strategy.</p>
                        </div>
                    </div>

                    <div class="row svc-service-row">
                        <div class="col-lg-6 svc-service-img">
                            <img src="{{ template_asset('img/service-3.jpg') }}" alt="Product management">
                        </div>
                        <div class="col-lg-6 svc-service-text">
                            <h3>Product Management</h3>
                            <p>We create products suitable for every business. The quality of our products is the highest possible that exists on the market. We do not compromise on the quality we offer.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="svc-section is-muted" id="benefits">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="svc-benefit">
                                <span class="svc-benefit-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"></circle><path d="m8 12 2.5 2.5L16 9"></path></svg>
                                </span>
                                <div>
                                    <h4>Clear understanding of a business conception</h4>
                                    <p>The management of each company is reduced to a minimum of two main occupations. One is related to the internal management of the company and the other is the business part and strategy. We do not compromise on the quality we offer you.</p>
                                </div>
                            </div>
                            <div class="svc-benefit">
                                <span class="svc-benefit-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"></circle><path d="m8 12 2.5 2.5L16 9"></path></svg>
                                </span>
                                <div>
                                    <h4>Save time and money</h4>
                                    <p>The management of each company is reduced to a minimum of two main occupations. One is related to the internal management of the company and the other is the business part and strategy. We do not compromise on the quality we offer you.</p>
                                </div>
                            </div>
                            <div class="svc-benefit">
                                <span class="svc-benefit-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"></circle><path d="m8 12 2.5 2.5L16 9"></path></svg>
                                </span>
                                <div>
                                    <h4>Productivity elevation</h4>
                                    <p>The management of each company is reduced to a minimum of two main occupations. One is related to the internal management of the company and the other is the business part and strategy. We do not compromise on the quality we offer you.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="svc-section is-dark svc-contact" id="contact">
                <div class="container">
                    <h2>Feel Free To Contact Us</h2>
                    <div class="svc-contact-lines">
                        <p>001 234 567 890</p>
                        <p>info@company.com</p>
                    </div>
                    <small>Follow us on social media</small>
                    <div class="svc-socials">
                        <module type="social_links" />
                    </div>
                </div>
            </section>

        </div>
    </main>

    <footer class="svc-footer">
        <div class="container">
            <div class="svc-footer-inner">
                <p class="edit" rel="global" field="footer_copyright">All Rights Reserved &copy; &middot; Your Brand Ltd.</p>
                <nav class="svc-footer-nav">
                    <a href="#about">About</a>
                    <a href="#services">Services</a>
                    <a href="#contact">Contacts</a>
                </nav>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var header = document.querySelector('.svc-header');
            var toggle = header ? header.querySelector('.svc-nav-toggle') : null;
            if (!header || !toggle) {
                return;
            }
            toggle.addEventListener('click', function () {
                var open = header.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        })();
    </script>

</body>
</html>
