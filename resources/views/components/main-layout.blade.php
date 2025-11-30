@props(['title' => config('app.name'), 'header' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>

    <!-- Vite CSS -->
    <?php /* @vite(['resources/css/app.css', 'resources/js/app.js']) */ ?>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('public/assets/css/style.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/style-new.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/frontend.css') }}">
     
    <link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css//revolution/settings.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/revolution/layers.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/revolution/navigation.css') }}"> 
     
     
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ancizar+Sans:ital,wght@0,100..1000;1,100..1000&family=Ancizar+Serif:ital,wght@0,300..900;1,300..900&family=Geologica:wght@100..900&family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"> 

    @stack('styles')

</head>
<style>
.contact-widget .contact h4 {
  color: #fff;
  font-size: 17px;
  font-weight: 400;
}
.contact li a {
  font-size: 17px;
 font-family: 'Montserrat', sans-serif;
  line-height: 1.6;
  word-wrap: break-word;
  font-weight: 400;
  color: #000;
}
.contact-widget .contact i {
  color: #fc6816;
}
    .footer-widgets {
  background-color: #f4f4f4;
}
.site-footer {
  background-color: #fc6816;
}
.site-info a {
  color: #fff !important;
  font-weight: 600;
}

.contact-widget .contact h4 {
  color: #000;
}
.contact-widget .contact p {
  color: #000;
}
.btn-warning:hover, .btn-outline-warning:hover{
    background-color: transparent !important;
    color: black !important;
    border: 1px solid #FC6816;
}
</style>
<body class="bg-gray-100 font-sans antialiased bg-gray-50 min-h-screen">

    <header class="shadow">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-dark p-0">
                <div class="container-fluid">
                    <!-- Logo/Brand on the left -->
                    <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
                        <img src="{{ asset('public/assets/images/logo.png') }}" alt="XpressDelivery Logo" width="200" height="auto" class="me-2">
                    </a>

                    <!-- Menu items on the right -->
                    <div class="d-flex align-items-center gap-2">
                        @auth
                           <div class="d-flex align-items-center gap-2 flex-wrap">
                                <!-- My Orders -->
                                <a href="{{ route('order.my.deliveries') }}" class="btn btn-outline-warning d-flex align-items-center gap-2 px-3">
                                    <i class="fas fa-box"></i>
                                    <span>My Orders</span>
                                </a>
                            
                                <!-- My Profile -->
                                <a href="{{ route('profile.edit') }}" class="btn btn-outline-warning d-flex align-items-center gap-2 px-3">
                                    <i class="fas fa-user-circle"></i>
                                    <span>My Profile</span>
                                </a>
                            
                                <!-- Logout -->
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-warning d-flex align-items-center gap-2 px-3 text-dark fw-semibold">
                                        <i class="fas fa-sign-out-alt"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        @else
                            <a class="btn btn-warning btn-sm me-2 rounded-pill" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                            <a class="btn btn-outline-warning btn-sm rounded-pill" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        @endauth
                    </div>
                </div>
            </nav>
        </div>
    </header>
    <div id="page">
            {{-- Main Content --}}
            <main>
                {{ $slot }}
            </main>
            <div class="footer-widgets widgets-area">
                <div class="contact-widget">
                    <div class="container">
                        <div class="row">
                            <div class="contact col-md-3 col-xs-12 col-sm-12">
                                <img src="{{ asset('public/assets/images/logo.png') }}" alt="XpressDelivery Logo" width="200" height="auto" class="me-2">
                            </div>
                           
                            <div class="contact col-md-3 col-xs-12 col-sm-12"><i class="flaticon-phone-call "></i>
                                <p>Toll Free Number :</p>
                                <h4><a href="tel:905-424-9777"> (+1) 905-424-9777</a> </h4>
                            </div>
                              <div class="contact col-md-3 col-xs-12 col-sm-12"><i class="flaticon-business "></i>
                                <p>Email to:</p>
                                <h4><a href="mailto:xpressdelivery.ca@gmail.com">xpressdelivery.ca@gmail.com
</a> </h4>
                            </div>
                            <div class="contact col-md-3 col-xs-12 col-sm-12">
                               <ul style="color:#FC6816">
                                   <li><a href="#">Privacy Policy</a> </li>
                                   <li><a href="#">Tearms & conditions</a> </li>
                               </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!--<div class="footer-sidebars">-->
                <!--    <div class="container">-->
                <!--        <div class="row">-->
                <!--            <div class="footer-sidebar footer-1 col-xs-12 col-sm-6 col-md-3">-->
                <!--                <div class="widget widget_text">-->
                <!--                    <h4 class="widget-title">About Cargo</h4>-->
                <!--                    <div class="textwidget">-->
                <!--                        <p>Cargo HUB Logistics Services is a global supplier of transport and logistics-->
                <!--                            solutions. We have offices in more than 20 countries and an international-->
                <!--                            network of partners and agents.</p>-->
                <!--                    </div>-->
                <!--                </div>-->
                <!--                <div class="widget cargohub-social-links-widget">-->
                <!--                    <div class="list-social style-1">-->
                <!--                        <a href="#" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>-->
                <!--                        <a href="#" target="_blank"><i class="fa-brands fa-twitter"></i></a>-->
                <!--                        <a href="#" target="_blank"><i class="fa-brands fa-instagram"></i></a>-->
                <!--                        <a href="#" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>-->
                <!--                    </div>-->
                <!--                </div>-->
                <!--            </div>-->
                <!--            <div class="footer-sidebar footer-2 col-xs-12 col-sm-6 col-md-3">-->
                <!--                <div class="widget widget_nav_menu">-->
                <!--                    <h4 class="widget-title">Useful Links</h4>-->
                <!--                    <div class="menu-service-menu-container">-->
                <!--                        <ul class="menu">-->
                <!--                            <li><a href="#">All Services</a></li>-->
                <!--                            <li><a href="#">Ground Transport</a></li>-->
                <!--                            <li><a href="#">Cargo Service</a></li>-->
                <!--                            <li><a href="#">Warehousing</a></li>-->
                <!--                            <li><a href="#">Road Freight Forwarding</a></li>-->
                <!--                            <li><a href="#">Ocean Freight Forwarding</a></li>-->
                <!--                        </ul>-->
                <!--                    </div>-->
                <!--                </div>-->
                <!--            </div>-->
                <!--            <div class="footer-sidebar footer-3 col-xs-12 col-sm-6 col-md-3">-->
                <!--                <div class="widget latest-project-widget">-->
                <!--                    <h4 class="widget-title">Photo gallery</h4>-->
                <!--                    <div class="latest-project-list clearfix">-->
                <!--                        <div class="latest-project clearfix">-->
                <!--                            <div class="fp-widget-thumb">-->
                <!--                                <a class="widget-thumb" href="#">-->
                <!--                                    <i class="fa fa-link" aria-hidden="true"></i>-->
                <!--                                    <img src="images/projects/fg1.jpg" alt="">-->
                <!--                                </a>-->
                <!--                            </div>-->
                <!--                        </div>-->
                <!--                        <div class="latest-project clearfix">-->
                <!--                            <div class="fp-widget-thumb">-->
                <!--                                <a class="widget-thumb" href="#">-->
                <!--                                    <i class="fa fa-link" aria-hidden="true"></i>-->
                <!--                                    <img src="images/projects/fg2.jpg" alt="">-->
                <!--                                </a>-->
                <!--                            </div>-->
                <!--                        </div>-->
                <!--                        <div class="latest-project clearfix">-->
                <!--                            <div class="fp-widget-thumb">-->
                <!--                                <a class="widget-thumb" href="#">-->
                <!--                                    <i class="fa fa-link" aria-hidden="true"></i>-->
                <!--                                    <img src="images/projects/fg3.jpg" alt="">-->
                <!--                                </a>-->
                <!--                            </div>-->
                <!--                        </div>-->
                <!--                        <div class="latest-project clearfix">-->
                <!--                            <div class="fp-widget-thumb">-->
                <!--                                <a class="widget-thumb" href="#">-->
                <!--                                    <i class="fa fa-link" aria-hidden="true"></i>-->
                <!--                                    <img src="images/projects/fg4.jpg" alt="">-->
                <!--                                </a>-->
                <!--                            </div>-->
                <!--                        </div>-->
                <!--                        <div class="latest-project clearfix">-->
                <!--                            <div class="fp-widget-thumb">-->
                <!--                                <a class="widget-thumb" href="#">-->
                <!--                                    <i class="fa fa-link" aria-hidden="true"></i>-->
                <!--                                    <img src="images/projects/fg5.jpg" alt="">-->
                <!--                                </a>-->
                <!--                            </div>-->
                <!--                        </div>-->
                <!--                        <div class="latest-project clearfix">-->
                <!--                            <div class="fp-widget-thumb">-->
                <!--                                <a class="widget-thumb" href="#">-->
                <!--                                    <i class="fa fa-link" aria-hidden="true"></i>-->
                <!--                                    <img src="images/projects/fg6.jpg" alt="">-->
                <!--                                </a>-->
                <!--                            </div>-->
                <!--                        </div>-->
                <!--                    </div>-->
                <!--                </div>-->
                <!--            </div>-->
                <!--            <div class="footer-sidebar footer-4 col-xs-12 col-sm-6 col-md-3">-->
                <!--                <div class="widget widget_mc4wp_form_widget">-->
                <!--                    <h4 class="widget-title">Our Newsletter</h4>-->
                <!--                    <form>-->
                <!--                        <div class="footform">-->
                <!--                            <div class="fh-form-field">-->
                <!--                                <p>-->
                <!--                                    Sign up today for tips and latest news and exclusive special offers.-->
                <!--                                </p>-->
                <!--                                <div class="subscribe">-->
                <!--                                    <input name="EMAIL" placeholder="Enter Your Email" required=""-->
                <!--                                        type="email">-->
                <!--                                    <input value="Sign Up" type="submit">-->
                <!--                                </div>-->
                <!--                            </div>-->
                <!--                        </div>-->
                <!--                    </form>-->
                                    <!-- / MailChimp for WordPress Plugin -->
                <!--                </div>-->
                <!--                <div class="widget widget_text">-->
                <!--                    <div class="textwidget">-->
                <!--                        <p>We don’t do spam and Your mail id very confidential.</p>-->
                <!--                    </div>-->
                <!--                </div>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
            </div>
            <footer class="site-footer">
                <div class="container">
                    <div class="row">
                        <div class="footer-copyright col-md-12 col-sm-12 col-sx-12">
                            <div class="site-info text-center">Copyright @ {{ date('Y') }} <a href="#">XpressDelivery</a>. All Right Reserved </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    <!-- <footer class="bg-white border-t mt-10">
        <div class="max-w-7xl mx-auto px-4 py-6 text-center text-sm text-gray-500">
            © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </footer> -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="{{ asset('public/assets/js/revolution/jquery.themepunch.tools.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('public/assets/js/revolution/jquery.themepunch.revolution.min.js') }}"></script>
    
    <script>
        jQuery(document).ready(function(){
            if (jQuery("#slider1").length) {
            jQuery("#slider1").revolution({
                sliderType: "standard",
                sliderLayout: "fullwidth",
                delay: 5000,
                navigation: {
                    keyboardNavigation: "on",
                    keyboard_direction: "horizontal",
                    mouseScrollNavigation: "off",
                    onHoverStop: "on",
                    arrows: {
                        style: 'zeus',
                        tmp: '<div class="tp-title-wrap"><div class="tp-arr-imgholder"></div></div>',
                        enable: true,
                        rtl: false,
                        hide_onmobile: false,
                        hide_onleave: false,
                        hide_delay: 200,
                        hide_delay_mobile: 1200,
                        hide_under: 0,
                        hide_over: 9999,
                        tmp: ''
                    }
                },
                parallax: {
                    type: "scroll",
                    origo: "slidercenter",
                    speed: 1000,
                    levels: [5, 10, 15, 20, 25, 30, 35, 40, 45, 46, 47, 48, 49, 50, 100, 55],
                    type: "scroll",
                },
                responsiveLevels: [1240, 1024, 778, 480],
                visibilityLevels: [1240, 1024, 778, 480],
                gridwidth: [1170, 1024, 778, 480],
                gridheight: [850, 768, 960, 720]
    
            });
        };
        });
    </script>
    <!-- Stripe.js -->
    <script src="https://js.stripe.com/v3/"></script>
    @stack('scripts')
    
</body>
</html>