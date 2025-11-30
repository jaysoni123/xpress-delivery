<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<style>
.banner-img {
  position: relative;
}
.fh-service-box.style-1 {
  padding: 20px 10px !important;
  height: 100;
  border-radius: 4px;
}
.btn.btn-warning.btn-sm.me-2 {
  padding: 10px 35px;
  background: #fc6816;
  color: #fff;
}
.btn.btn-outline-warning.btn-sm {
  background: #000;
  color: #fff;
  border-color: #000;
  padding: 10px 35px;
}
.banner-txt {
  position: absolute;
 left: 0;
  right: 50px;
  bottom: 50px;
  background: #000;
    background-color: rgb(0, 0, 0);
  background-color: #0000003c;
  backdrop-filter: blur(1px);
  box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
 max-width: 735px !important;
  height: 400px;
  padding: 50px !important;
  margin-left: auto;
  background-image: url('/public/assets/images/slide-bg.png');
}
.site-banner {
  position: relative;
}
.banner-txt h1 {
  color: #fff;
  font-weight: 700;
  font-size: 40px;
}
.banner-txt p {
  color: #fff;
  font-size: 18px;
  font-weight: 400;
}
.form-rate {
  margin:unset;
}
.fh-service-box h4, .fh-service-box h4 a {
  font-size: 16px !important;
}
.lftredbrdr {
  border-left: 2px solid #fc6816 !important;
  padding-left: 25px;
}
.bluebg {
  background: #fafaf4 !important;
}
.fh-section-title.version-light h2 {
  color: #343434 !important;
}
.hdrgtpara {
  color: #7a7a7a !important;
}
.fh-service-box h4, .fh-service-box h4 a {
  color: #343434 !important;
}
.fh-service-box i {
  font-size: 50px;
  color: #fc6816 !important;
}
.banner-img img {
  height: 600px;
  object-fit: cover;
}
.form-container h2 {
  font-family: 'Montserrat', sans-serif;
  text-transform: capitalize;
  font-weight: 500;
}
.form-rate .form-container {
  font-family: 'Open Sans', sans-serif;
}
.text-primary {
  --bs-text-opacity: 1;
  color: #fc6816;
}
.form-rate .btn-primary {
  background-color: #000;
  border-color: #000;
}
.form-rate .btn-primary:hover {
  background-color: #fc6816;
  border: #fc6816;
}
.delivery-details{
    padding: 30px 60px !important;
    display: flex !important;
    align-items: normal !important;
    flex-direction: column !important;
    background-color: #fafafa;
}
.text-end{
    .btn-secondary{
        background-color: black !important;
        background: black;
        border-radius: 50px;
        padding: 10px 30px;
    }
    .btn-secondary:hover{
        background-color: transparent !important;
        border: 1px solid black;
        color: black;
    }
    .btn-success{
        background: #FF6816;
        border-radius: 50px;
        border: 0px;
        padding: 10px 60px;
    }
}
.form-rate .form-label{
    font-weight: 600 !important;
}
</style>
<x-main-layout title="Find A Rate">
    
<!--<div class="hero-space">-->
<!--    <div class="row">-->
<!--        <div class="col-md-4"></div>-->
<!--        <div class="col-md-8">-->
<!--            <h1>NEXT DAY DELIVERY ACROSS GTA</h1>-->
<!--            <p> Fast, reliable, and affordable pright at your doorstep. </p>-->
<!--            <div class="banner-btn">-->
<!--                <button><a href="#">About us</a></button>-->
<!--                 <button><a href="#">Request Quote</a></button>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<section class="site-banner">
    <div class="row">
        <div class="banner-img">
           <img src="public/assets/images/slide3.jpg" width="100%;">
        </div>
         <div class="banner-txt">
              <h1>NEXT DAY DELIVERY<br>ACROSS GTA</h1>
              <p>
                  Fast, reliable, and affordableright at your doorstep.
              </p>
              
         </div>
    </div>
</section>
     <!--<section class="rev_slider_wrapper">-->
     <!--       <div id="slider1" class="rev_slider" data-version="5.0">-->
     <!--           <ul>-->
                    <!-- SLIDE  -->
     <!--               <li data-index="rs-1" data-transition="fade" data-slotamount="default" data-hideafterloop="0"-->
     <!--                   data-hideslideonmobile="off" data-easein="default" data-easeout="default" data-masterspeed="300"-->
     <!--                   data-rotate="0" data-saveperformance="off" data-title="Slide" data-param1="" data-param2=""-->
     <!--                   data-param3="" data-param4="" data-param5="" data-param6="" data-param7="" data-param8=""-->
     <!--                   data-param9="" data-param10="" data-description="" class="banner-site">-->
                        <!-- MAIN IMAGE -->
     <!--                   <img src="{{ asset('public/assets/images/slide3.jpg') }}" alt="" title="Home Page 1"-->
     <!--                       data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat"-->
     <!--                       data-bgparallax="0" class="rev-slidebg" data-no-retina>-->
                        <!-- LAYERS -->

                        <!-- LAYER NR. 1 -->
     <!--                   <div class="tp-caption   tp-resizeme" id="slide-1-layer-9">-->
     <!--                       <h1>NEXT DAY DELIVERY<br>ACROSS GTA</h1>-->
     <!--                   </div>-->
                         

                        <!-- LAYER NR. 2 -->
     <!--                   <div class="tp-caption ch_title   tp-resizeme" id="slide-1-layer-1"-->
     <!--                       data-x="['left','left','left','left']" data-hoffset="['540','40','40','40']"-->
     <!--                       data-y="['top','top','top','top']" data-voffset="['350','250','350','200']"-->
     <!--                       data-fontsize="['55','50','45','25']" data-lineheight="['55','50','45','25']"-->
     <!--                       data-width="none" data-height="none" data-whitespace="nowrap" data-type="text"-->
     <!--                       data-responsive_offset="on"-->
     <!--                       data-frames='[{"delay":200,"speed":500,"text_c":"transparent","bg_c":"transparent","use_text_c":false,"use_bg_c":false,"frame":"0","from":"opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":500,"use_text_c":false,"use_bg_c":false,"text_c":"transparent","bg_c":"transparent","frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]'-->
     <!--                       data-textAlign="['inherit','inherit','inherit','inherit']" data-paddingtop="[0,0,0,0]"-->
     <!--                       data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]"-->
     <!--                       style="z-index: 6; white-space: nowrap; letter-spacing: 0px;">NEXT DAY DELIVERY-->
     <!--                   </div>-->

                        <!-- LAYER NR. 3 -->
     <!--                   <div class="tp-caption ch_title   tp-resizeme" id="slide-1-layer-2"-->
     <!--                       data-x="['left','left','left','left']" data-hoffset="['550','40','40','40']"-->
     <!--                       data-y="['top','top','top','top']" data-voffset="['420','330','410','245']"-->
     <!--                       data-fontsize="['55','50','45','25']" data-lineheight="['55','50','45','25']"-->
     <!--                       data-width="none" data-height="none" data-whitespace="nowrap" data-type="text"-->
     <!--                       data-responsive_offset="on"-->
     <!--                       data-frames='[{"delay":200,"speed":500,"text_c":"transparent","bg_c":"transparent","use_text_c":false,"use_bg_c":false,"frame":"0","from":"opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":500,"use_text_c":false,"use_bg_c":false,"text_c":"transparent","bg_c":"transparent","frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]'-->
     <!--                       data-textAlign="['inherit','inherit','inherit','inherit']" data-paddingtop="[0,0,0,0]"-->
     <!--                       data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]"-->
     <!--                       style="z-index: 7; white-space: nowrap; letter-spacing: 0px;">ACROSS GTA</div>-->

                        <!-- LAYER NR. 4 -->
     <!--                   <div class="tp-caption ch_content   tp-resizeme" id="slide-1-layer-3"-->
     <!--                       data-x="['left','left','left','left']" data-hoffset="['540','40','40','40']"-->
     <!--                       data-y="['top','top','top','top']" data-voffset="['505','415','515','340']"-->
     <!--                       data-fontsize="['24','24','18','18']" data-lineheight="['24','24','18','18']"-->
     <!--                       data-width="none" data-height="none" data-whitespace="nowrap" data-type="text"-->
     <!--                       data-responsive_offset="on"-->
     <!--                       data-frames='[{"delay":600,"speed":700,"text_c":"transparent","bg_c":"transparent","use_text_c":false,"use_bg_c":false,"frame":"0","from":"opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":700,"use_text_c":false,"use_bg_c":false,"text_c":"transparent","bg_c":"transparent","frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]'-->
     <!--                       data-textAlign="['inherit','inherit','inherit','inherit']" data-paddingtop="[0,0,0,0]"-->
     <!--                       data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]"-->
     <!--                       style="z-index: 8; white-space: nowrap; letter-spacing: 0px;">Fast, reliable, and affordableright at your doorstep.</div>-->

                        <!-- LAYER NR. 6 -->
     <!--                   <a class="tp-caption ch_button rev-btn " href="#" target="_blank" id="slide-1-layer-5"-->
     <!--                       data-x="['left','left','left','left']" data-hoffset="['540','40','40','40']"-->
     <!--                       data-y="['top','top','top','top']" data-voffset="['600','520','620','430']"-->
     <!--                       data-width="none" data-height="none" data-whitespace="nowrap" data-type="button"-->
     <!--                       data-actions='' data-responsive_offset="on" data-responsive="off"-->
     <!--                       data-frames='[{"delay":800,"speed":1000,"text_c":"transparent","bg_c":"transparent","use_text_c":false,"use_bg_c":false,"frame":"0","from":"opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"use_text_c":false,"use_bg_c":false,"text_c":"transparent","bg_c":"transparent","frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"},{"frame":"hover","speed":"0","ease":"Linear.easeNone","to":"o:1;rX:0;rY:0;rZ:0;z:0;","style":"c:rgb(255,255,255);bg:rgb(255,0,0);bc:rgb(255,0,0);bw:1 1 1 1;"}]'-->
     <!--                       data-textAlign="['inherit','inherit','inherit','inherit']" data-paddingtop="[12,12,12,12]"-->
     <!--                       data-paddingright="[35,35,35,35]" data-paddingbottom="[12,12,12,12]"-->
     <!--                       data-paddingleft="[35,35,35,35]"-->
     <!--                       style="z-index: 10; white-space: nowrap; letter-spacing: px;background-color:rgba(0, 0, 0, 0);border-color:rgb(255,255,255);outline:none;box-shadow:none;box-sizing:border-box;-moz-box-sizing:border-box;-webkit-box-sizing:border-box;cursor:pointer;text-decoration: none;">About-->
     <!--                       us </a>-->

                        <!-- LAYER NR. 7 -->
     <!--                   <a class="tp-caption ch_button rev-btn " href="#" target="_blank" id="slide-1-layer-7"-->
     <!--                       data-x="['left','left','left','left']" data-hoffset="['750','250','270','40']"-->
     <!--                       data-y="['top','top','top','top']" data-voffset="['600','520','620','500']"-->
     <!--                       data-width="none" data-height="none" data-whitespace="nowrap" data-type="button"-->
     <!--                       data-actions='' data-responsive_offset="on" data-responsive="off"-->
     <!--                       data-frames='[{"delay":800,"speed":1000,"text_c":"transparent","bg_c":"transparent","use_text_c":false,"use_bg_c":false,"frame":"0","from":"opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"use_text_c":false,"use_bg_c":false,"text_c":"transparent","bg_c":"transparent","frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"},{"frame":"hover","speed":"0","ease":"Linear.easeNone","to":"o:1;rX:0;rY:0;rZ:0;z:0;","style":"c:rgb(255,255,255);bg:rgb(255,0,0);bc:rgb(255,0,0);bw:1 1 1 1;"}]'-->
     <!--                       data-textAlign="['inherit','inherit','inherit','inherit']" data-paddingtop="[12,12,12,12]"-->
     <!--                       data-paddingright="[35,35,35,35]" data-paddingbottom="[12,12,12,12]"-->
     <!--                       data-paddingleft="[35,35,35,35]"-->
     <!--                       style="z-index: 11; white-space: nowrap; letter-spacing: px;background-color:rgba(0, 0, 0, 0);border-color:rgb(255,255,255);outline:none;box-shadow:none;box-sizing:border-box;-moz-box-sizing:border-box;-webkit-box-sizing:border-box;cursor:pointer;text-decoration: none;">Request-->
     <!--                       Quote </a>-->
     <!--               </li>-->
                    <!-- SLIDE  -->
     <!--           </ul>-->
     <!--       </div>-->
     <!--   </section>-->

    <section class="special_services bluebg secpadd">
            <div class="container">
                <div class="row paddbtm40">
                    <div class="col-md-4 col-sm-12">
                        <div class="fh-section-title clearfix  text-left version-light">
                            <h2>Our Special SERVICES</h2>
                        </div>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <div class="hdrgtpara lftredbrdr">
                            <!--<p>Our warehousing services are known nationwide to be one of the most reliable, safe and-->
                            <!--    affordable, because we take pride in delivering the best of warehousing services, at the-->
                            <!--    most reasonable prices.</p>-->
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 col-sm-12">
                        <div class="fh-service-box icon-type-theme_icon style-1">
                            <span class="fh-icon"><i class="flaticon-transport-2"></i></span>
                            <h4 class="service-title"><a href="#" class="link" target="_blank">Door-to-Door Pickup & Drop-off</a>
                            </h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <div class="fh-service-box icon-type-theme_icon style-1">
                            <span class="fh-icon"><i class="flaticon-international-delivery"></i></span>
                            <h4 class="service-title"><a href="#" class="link" target="_blank">Next-Day Guaranteed Delivery</a></h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <div class="fh-service-box icon-type-theme_icon style-1">
                            <span class="fh-icon"><i class="flaticon-open-cardboard-box"></i></span>
                            <h4 class="service-title"><a href="#" class="link" target="_blank">For Businesses & Individuals</a></h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <div class="fh-service-box icon-type-theme_icon style-1">
                            <span class="fh-icon"><i class="flaticon-buildings"></i></span>
                            <h4 class="service-title"><a href="#" class="link" target="_blank">Serving the Entire GTA</a>
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <div class="container-fluid form-rate  px-md-5">
        <div class="row g-0">
            <div class="form-container col-md-12">
                <h2>Find a rate</h2>
                <p class="form-text">
                    Calculate and compare shipping and mailing rates for Canada and around the world.
                    <a href="#">View standard postage rates</a>
                </p>

                <form id="rateForm">
                    <div class="row">
                        <!-- Sending From Section -->
                        <div class="col-md-6">
                            <h5 class="mb-3 text-primary">Sending From</h5>
                            
                            <!-- Postal Code -->
                            <div class="mb-4">
                                <label for="sendingFromPostalCode" class="form-label">
                                    Postal Code
                                </label>
                                <input type="text" class="form-control" id="sendingFromPostalCode" 
                                       placeholder="Enter postal code (e.g., A1A 1A1)" maxlength="7">
                                <div class="form-text">Enter Canadian postal code format: A1A 1A1</div>
                            </div>
                            
                            
                            <div class="mb-3">
                                
                            </div>
                            
                             <div class="mb-3">
                                
                            </div>

                            <!-- Street Address -->
                            <div class="mb-3">
                                <label for="sendingFromStreet" class="form-label">
                                    Street Address
                                </label>
                                <input type="text" class="form-control" id="sendingFromStreet" 
                                       placeholder="Enter street address">
                            </div>
                            
                            <!-- City -->
                            <div class="mb-3">
                                <label for="sendingFromCity" class="form-label">
                                    City
                                </label>
                                <input type="text" class="form-control" id="sendingFromCity" 
                                       placeholder="Enter city">
                            </div>
                            
                            <!-- Province/State -->
                            <div class="mb-3">
                                <label for="sendingFromProvince" class="form-label">
                                    Province/State
                                </label>
                                <select class="form-select" id="sendingFromProvince">
                                    <option value="">Select Province/State</option>
                                    <option value="AB">Alberta</option>
                                    <option value="BC">British Columbia</option>
                                    <option value="MB">Manitoba</option>
                                    <option value="NB">New Brunswick</option>
                                    <option value="NL">Newfoundland and Labrador</option>
                                    <option value="NS">Nova Scotia</option>
                                    <option value="ON">Ontario</option>
                                    <option value="PE">Prince Edward Island</option>
                                    <option value="QC">Quebec</option>
                                    <option value="SK">Saskatchewan</option>
                                    <option value="NT">Northwest Territories</option>
                                    <option value="NU">Nunavut</option>
                                    <option value="YT">Yukon</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="receiver_fullname" class="form-label">Receiver Full Name</label>
                                <input type="text" class="form-control" name="receiver_fullname" id="receiver_fullname" placeholder="Enter Receiver Full Name">
                            </div>
                        </div>

                        <!-- Destination Section -->
                        <div class="col-md-6">
                            <h5 class="mb-3 text-primary">Destination</h5>
                            
                            <!-- Postal Code -->
                            <div class="mb-4">
                                <label for="destinationPostalCode" class="form-label">
                                    Postal Code
                                </label>
                                <input type="text" class="form-control" id="destinationPostalCode" 
                                       placeholder="Enter postal code (e.g., A1A 1A1)" maxlength="7">
                                <div class="form-text">Enter Canadian postal code format: A1A 1A1</div>
                            </div>
                            
                            
                            <!-- Street Address -->
                            <div class="mb-3">
                                <label for="destinationStreet" class="form-label">
                                    Street Address
                                </label>
                                <input type="text" class="form-control" id="destinationStreet" 
                                       placeholder="Enter street address">
                            </div>
                            
                            <!-- City -->
                            <div class="mb-3">
                                <label for="destinationCity" class="form-label">
                                    City
                                </label>
                                <input type="text" class="form-control" id="destinationCity" 
                                       placeholder="Enter city">
                            </div>
                            
                            <!-- Province/State -->
                            <div class="mb-3">
                                <label for="destinationProvince" class="form-label">
                                    Province/State
                                </label>
                                <select class="form-select" id="destinationProvince">
                                    <option value="">Select Province/State</option>
                                    <option value="AB">Alberta</option>
                                    <option value="BC">British Columbia</option>
                                    <option value="MB">Manitoba</option>
                                    <option value="NB">New Brunswick</option>
                                    <option value="NL">Newfoundland and Labrador</option>
                                    <option value="NS">Nova Scotia</option>
                                    <option value="ON">Ontario</option>
                                    <option value="PE">Prince Edward Island</option>
                                    <option value="QC">Quebec</option>
                                    <option value="SK">Saskatchewan</option>
                                    <option value="NT">Northwest Territories</option>
                                    <option value="NU">Nunavut</option>
                                    <option value="YT">Yukon</option>
                                </select>
                            </div>
                            
                            
                            
                            <div class="mb-3">
                                <label for="receiver_phone_number" class="form-label">Receiver Phone Number</label>
                                <input type="text" class="form-control" name="receiver_phone_number" id="receiver_phone_number" placeholder="Enter Receiver Phone Number">
                            </div>

                        </div>
                    </div>

                    <!-- Country Selection -->
                    <div class="mb-4">
                        <label for="sendingTo" class="form-label">Sending to</label>
                        <select class="form-select" id="sendingTo">
                            <option value="Canada" selected>Canada</option>
                        </select>
                    </div>

                    <!-- Additional Fields (Hidden Initially) -->
                    <div id="showall" style="display: none;">
                        <!-- What are you sending -->
                        <div class="mb-4">
                            <label for="itemType" class="form-label">What are you sending</label>
                            <select class="form-select" id="itemType">
                                <option value="package" selected>📦 Package</option>
                                <!--<option value="document">📘 Document</option>-->
                            </select>
                        </div>

                        <!-- PACKAGE SECTION -->
                        <div id="packageFields">
                            <div class="mb-3">
                                <label class="form-label">Select Package Weight</label>
                                <div class="d-flex gap-3">

                                    @foreach($weightCategories as $index => $category)
                                         @php
                                            // Value is in pounds (from DB)
                                            $weightLb = $category['value'];
                                            $weightKg = $weightLb / 2.20462; // Convert lb → kg accurately
                                            $isChecked = $index === 0 ? 'checked' : '';
                                        @endphp
                                        
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="packageWeight" 
                                                   id="weight{{ $weightKg }}lb" 
                                                   value="{{ $weightLb }}" 
                                                   {{ $isChecked }}>
                                            <label class="form-check-label" for="weight{{ $weightKg }}lb">
                                                Less Than {{ $weightLb }}lb (Less Than {{ number_format($weightKg, 1) }}kg)
                                            </label>
                                        </div>
                                    @endforeach 

                                    <!--<div class="form-check">-->
                                    <!--    <input class="form-check-input" type="radio" name="packageWeight" id="weight10lb" value="5">-->
                                    <!--    <label class="form-check-label" for="weight10lb">-->
                                    <!--        Less Than 2.5KG -->
                                    <!--    </label>-->
                                    <!--</div>-->
                                </div>
                            </div>
                        </div>

                        <!-- DOCUMENT SECTION -->
                        <div id="documentFields" style="display: none;">
                            <label class="form-label">Choose envelope type</label>
                            <div class="group">
                                <div class="form-check envelope-option">
                                    <input class="form-check-input" type="radio" name="envelopeType"
                                        id="standardEnvelope" checked>
                                    <label class="form-check-label" for="standardEnvelope">
                                        <strong>Standard envelope</strong><br>
                                        <small>
                                            Max length: 245 mm / 9.65 in<br>
                                            Max width: 156 mm / 6.14 in<br>
                                            Max thickness: 5 mm / 0.2 in<br>
                                            Up to 50 g / 0.11 lb
                                        </small>
                                    </label>
                                </div>

                                <div class="form-check envelope-option">
                                    <input class="form-check-input" type="radio" name="envelopeType" id="largeEnvelope">
                                    <label class="form-check-label" for="largeEnvelope">
                                        <strong>Large envelope</strong><br>
                                        <small>
                                            Max length: 380 mm / 14.96 in<br>
                                            Max width: 270 mm / 10.62 in<br>
                                            Max thickness: 20 mm / 0.8 in<br>
                                            Up to 500 g / 1.1 lb
                                        </small>
                                    </label>
                                </div>
                            </div>
                            <div class="mt-3">
                                <div class="row">
                                    <div class="col-md-9">
                                        <label for="docWeight" class="form-label">
                                            Enter weight
                                        </label>
                                        <input type="number" class="form-control me-2" id="docWeight" placeholder="Weight">
                                    </div>
                                    <div class="col-md-3">
                                        <div class="unit-select">
                                            <label class="form-label small text-muted d-block">Unit</label>
                                            <select class="form-select">
                                                <option selected>g</option>
                                                <option>lb</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="infos-text mt-3">
                                Get help estimating <a href="#">weight</a>
                            </p>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-2" id="forshow">View Rates</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Login/Register Modal -->
    <div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="authModalLabel">Sign In or Create Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="auth-container">
                        <!-- Login Form -->
                        <div id="loginForm">
                            <h6 class="mb-3">Sign In to Your Account</h6>
                            <form id="loginFormElement">
                                <div class="mb-3">
                                    <label for="loginEmail" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="loginEmail" required>
                                    <div class="invalid-feedback" id="loginEmailError"></div>
                                </div>
                                <div class="mb-3">
                                    <label for="loginPassword" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="loginPassword" required>
                                    <div class="invalid-feedback" id="loginPasswordError"></div>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="rememberMe">
                                    <label class="form-check-label" for="rememberMe">Remember me</label>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 mb-3" id="loginSubmitBtn">
                                    <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                    Sign In
                                </button>
                                <div class="text-center">
                                    <a href="#" id="showRegisterForm">Don't have an account? Register</a>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Register Form -->
                        <div id="registerForm" style="display: none;">
                            <h6 class="mb-3">Create New Account</h6>
                            <form id="registerFormElement">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="firstName" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="firstName" required>
                                        <div class="invalid-feedback" id="firstNameError"></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="lastName" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="lastName" required>
                                        <div class="invalid-feedback" id="lastNameError"></div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="registerEmail" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="registerEmail" required>
                                    <div class="invalid-feedback" id="registerEmailError"></div>
                                </div>
                                <div class="mb-3">
                                    <label for="registerPassword" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="registerPassword" required>
                                    <div class="invalid-feedback" id="registerPasswordError"></div>
                                    <div class="form-text">
                                        Password must be at least 8 characters with uppercase, lowercase, number and special character.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confirmPassword" required>
                                    <div class="invalid-feedback" id="confirmPasswordError"></div>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone">
                                    <div class="invalid-feedback" id="phoneError"></div>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                                    <label class="form-check-label" for="agreeTerms">
                                        I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                                    </label>
                                    <div class="invalid-feedback" id="agreeTermsError"></div>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 mb-3" id="registerSubmitBtn">
                                    <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                    Create Account
                                </button>
                                <div class="text-center">
                                    <a href="#" id="showLoginForm">Already have an account? Sign In</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Message Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h5 id="successMessage">Thank you for registering!</h5>
                    <p class="mb-0">You will be redirected to payment in <span id="countdown">5</span> seconds.</p>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .color {
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            height: 100%;
            min-height: 300px;
        }
        
        .image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-top: -50px;
            position: relative;
            z-index: 1;
        }
        
        .form-text {
            color: #6c757d;
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            font-weight:600;
            margin-bottom: 0.5rem;
        }
        
        .size-box {
            display: flex;
            align-items: center;
        }
        
        .size-input {
            flex: 1;
        }
        
        .envelope-option {
            padding: 10px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .envelope-option:hover {
            background-color: #f8f9fa;
        }
        
        .form-check-input:checked + .form-check-label {
            color: #0d6efd;
        }
        
        .info-text {
            font-size: 0.875rem;
            color: #6c757d;
        }
        
        /* Price Cards Styling */
        .price-cards {
            margin-top: 2rem;
        }
        
        .price-card {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
            height: 100%;
        }
        
        .price-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .price-card .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
            padding: 1rem;
        }
        
        .card-price {
            font-size: 2rem;
            font-weight: 700;
            color: #0d6efd;
            text-align: center;
            margin: 1rem 0;
            .
        }
        
        .total-charges {
            text-align: center;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .btn-con {
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 0.5rem 1rem;
            width: 100%;
            transition: background-color 0.3s;
        }
        
        .btn-con:hover {
            background-color: #0b5ed7;
        }
        
        .card-subtitle {
            padding: 0 1rem;
            text-align: center;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .includedService {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .includedService i {
            color: #198754;
            margin-right: 0.5rem;
        }
        
        .links {
            margin: 0.7rem 0rem;
        }
        
        .links a {
            display: block;
            margin-bottom: 0.5rem;
            color: #0d6efd;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .links a:hover {
            text-decoration: underline;
        }
        
        .rate-summary {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: 5px;
            margin-top: 1rem;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 0.25rem 0;
        }
        
        .small-link a {
            font-size: 0.8rem;
        }
        
        .liability-info-text {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        /* Loading state */
        .loading {
            position: relative;
        }
        
        .loading::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        /* Validation styles */
        .is-valid {
            border-color: #198754;
        }
        
        .is-invalid {
            border-color: #dc3545;
        }
        
        .valid-feedback, .invalid-feedback {
            display: block;
        }
        
        /* Auth Modal Styles */
        .auth-container {
            padding: 1rem;
        }
        
        #successModal .modal-content {
            border: none;
            border-radius: 10px;
        }

        .form-rate {
            font-family: 'Poppins', sans-serif;
            z-index: 1;
            background: #FFFFFF;
            border-radius: 4px;
            top: 0;
            left: 0;
            right: 0;
            box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.10);
        }

        /* Typography */
        .form-rate h1,
        .form-rate h2 {
            font-weight: 600;
            line-height: 36px;
            color: #333333;
        }

        .form-rate p {
            font-weight: 400;
            font-size: 18px;
            line-height: 24px;
            color: #333333;
        }

        .form-rate a {
            text-decoration: none;
            color: #003087;
            font-weight: 400;
            font-size: 16px;
            margin-left: 15px;
        }

        .form-rate a:hover {
            text-decoration: underline;
        }

        /* Price Cards Container */
        .price-cards {
            margin-top: 40px;
            height: auto;
        }

        /* Individual Card Styling */
        .price-card {
            border-top: 5px solid #b6875e;
            border-radius: 0px;
            box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.10);
        }

        .card-header {
            background-color: #FFFFFF;
            font-weight: 500;
            font-size: 24px;
            line-height: 32px;
            color: #000;
            padding: 20px 0px;
        }

        .card-header sup {
            font-size: 12px;
        }

        /* Card Body */
        .card-body {
            padding: 30px 0px;
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: #fafafa;
            .btn-secondary{
                    background-color: #153667;
                    border-color: #0345a9;
                    border-radius: 25px;
                    font-weight: 400;
                    width: 80%;
                    height: 44px;
                    padding: 10px 40px;
                    border: none;
                    color: #FFFFFF;
            }
        }

        .total-charges {
            font-weight: 400;
            font-size: 14px;
            line-height: 24px;
            color: #666666;
        }

        .card-price {
            font-weight: 300;
            font-size: 42px;
            line-height: 48px;
            color: #333333;
        }

        .btn-con {
            background-color: #153667;
            border-color: #0345a9;
            border-radius: 25px;
            font-weight: 400;
            width: 80%;
            height: 44px;
            padding: 10px 40px;
            border: none;
            color: #FFFFFF;
        }

        .btn-con:hover {
            background-color: #001b76;
            color: white !important;
        }

        /* Card Subtitle */
        .card-subtitle p {
            margin: 20px 30px;
            font-weight: 400;
            font-size: 16px;
            line-height: 24px;
            color: #333333;
        }

        .card-subtitle i {
            color: #001b76;
            font-size: 20px;
        }

        /* Card Footer */
        .card-footer {
            display: flex;
            flex-direction: column;
            gap: 20px;
            background-color: #FFFFFF;
            padding: 20px 0px;
            text-align: center;
        }

        .includedService {
            font-weight: 400;
            font-size: 16px;
            line-height: 24px;
            color: #333333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-price span {
            font-size: 20px !important;
        }
        .includedService i {
            color: #001b76;
            font-size: 25px;
        }

        /* Links Section */
        .links {
            /*margin-top: 15px;*/
            /*margin-left: 10px;*/
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .links a {
            text-decoration: none;
            color: #003087;
            font-weight: 400;
            font-size: 16px;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .links i {
            margin-left: 5px;
            font-size: 14px;
        }

        .liability-info-text {
            color: #474646;
            font-weight: 400;
            font-size: 14px;
            line-height: 20px;
        }

        .list-unstyled {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            font-weight: 400;
            font-size: 16px;
            line-height: 24px;
            color: #333333;
            text-align: Start;
        }

        /* Form Elements */
        .form-check-input[type=checkbox] {
            border-radius: 0px;
        }

        .form-check-input[type=checkbox]:checked {
            background-color: #0345a9;
        }

        .small-link a {
            font-size: 15px;
        }
        
        .active button.btn.btn-con.mt-md-3.select-rate {
            background: #ff6816;
        }
                
        /* Mobile Responsive */
        @media (max-width: 575.98px) {
            .form-rate h1,
            .form-rate h2 {
                font-size: 20px !important;
                line-height: 30px !important;
            }
            
            .form-rate p {
                font-size: 13px !important;
                line-height: 20px !important;
                margin-bottom: 5px;
            }
            
            .form-rate p a {
                font-size: 13px !important;
                line-height: 20px !important;
            }
            
            .price-cards {
                gap: 15px;
                margin-top: 20px !important;
            }
            
            .card-header {
                font-size: 18px !important;
                line-height: 24px !important;
                padding: 10px 0px !important;
            }
            
            .card-body {
                padding: 20px 0px !important;
                gap: 13px;
            }
            
            .total-charges {
                line-height: 20px !important;
            }
            
            .card-price {
                font-size: 30px !important;
                line-height: 32px !important;
            }
            
            .btn-con {
                font-size: 13px !important;
                width: 60% !important;
                padding: 8px 0px !important;
                height: 100% !important;
            }
            
            .card-subtitle p {
                margin: 20px 20px !important;
                font-size: 13px !important;
                line-height: 20px !important;
            }
            
            .card-subtitle i {
                font-size: 13px !important;
            }
            
            .card-footer {
                gap: 5px !important;
                /*padding: 10px 10px 50px 10px !important;*/
            }
            
            .includedService {
                font-size: 13px !important;
                gap: 0px !important;
            }
            
            .includedService i {
                font-size: 20px !important;
            }
            
            .links {
                margin-top: 5px !important;
                margin-left: 4px !important;
                gap: 5px !important;
            }
            
            .links a {
                font-size: 14px !important;
            }
            
            .links i {
                font-size: 12px !important;
            }
            
            .summary-item {
                font-size: 13px !important;
                line-height: 15px !important;
            }
            
            .small-link a {
                font-size: 13px !important;
            }
            
            .form-check-label {
                font-size: 13px;
            }
            
            .liability-info-text {
                font-size: 11px;
            }
        }
        
        @media (max-width: 768px) {
            .form-container {
                margin-top: 0;
                padding: 1rem;
            }
            
            .color, .image {
                display: none;
            }
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        $(document).ready(function() {
            // Element references for new address fields
            const sendingFromStreet = $("#sendingFromStreet");
            const sendingFromCity = $("#sendingFromCity");
            const sendingFromProvince = $("#sendingFromProvince");
            const sendingFromPostalCode = $("#sendingFromPostalCode");
            
            const destinationStreet = $("#destinationStreet");
            const destinationCity = $("#destinationCity");
            const destinationProvince = $("#destinationProvince");
            const destinationPostalCode = $("#destinationPostalCode");
            
            // Existing element references
            const itemType = $("#itemType");
            const packageFields = $("#packageFields");
            const documentFields = $("#documentFields");
            const showbtn = $("#forshow");
            const showall = $("#showall");
            const sendingTo = $("#sendingTo");
            const form = $("#rateForm");

            const authModal = new bootstrap.Modal(document.getElementById('authModal'));
            const successModal = new bootstrap.Modal(document.getElementById('successModal'));
            const loginForm = $("#loginForm");
            const registerForm = $("#registerForm");
            const showRegisterForm = $("#showRegisterForm");
            const showLoginForm = $("#showLoginForm");
            const loginFormElement = $("#loginFormElement");
            const registerFormElement = $("#registerFormElement");
            
            const loginSubmitBtn = $("#loginSubmitBtn");
            const registerSubmitBtn = $("#registerSubmitBtn");
            
            @auth
                var loginSubmitBtnstatus = true; 
            @else 
                var loginSubmitBtnstatus = false; 
            @endauth
            
           // Toggle between login and register forms
            showRegisterForm.on('click', function(e) {
                e.preventDefault();
                loginForm.hide();
                registerForm.show();
                clearFormValidation(loginFormElement);
            });

            showLoginForm.on('click', function(e) {
                e.preventDefault();
                registerForm.hide();
                loginForm.show();
                clearFormValidation(registerFormElement);
            });
            
            
            $('input[name="packageWeight"]').on('click', function () {
                $('#forshow').trigger('click');
            });
            
            $(document).on('click', '.select-rate', function () {
                $('#continueWithSelected').trigger('click');
            });
            
            
            function validateEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }

    function validatePassword(password) {
        // At least 8 characters, 1 uppercase, 1 lowercase, 1 number, 1 special character
        const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
        return passwordRegex.test(password);
    }

    function validateName(name) {
        return name.length >= 2 && name.length <= 50;
    }

    function validatePhone(phone) {
        if (!phone) return true; // Phone is optional
        const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
        return phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''));
    }

    function getPasswordStrength(password) {
        let strength = 0;
        
        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[@$!%*?&]/.test(password)) strength++;
        
        return strength;
    }

    function updatePasswordStrength(password) {
        const strength = getPasswordStrength(password);
        let strengthText = '';
        let strengthClass = '';
        
        if (password.length === 0) {
            strengthText = '';
            strengthClass = '';
        } else if (strength <= 2) {
            strengthText = 'Weak';
            strengthClass = 'password-strength-weak';
        } else if (strength <= 4) {
            strengthText = 'Medium';
            strengthClass = 'password-strength-medium';
        } else {
            strengthText = 'Strong';
            strengthClass = 'password-strength-strong';
        }
        
        // Check if element exists, if not create it
        let $strengthIndicator = $('#passwordStrength');
        
        if ($strengthIndicator.length === 0 && password.length > 0) {
            // Create it once
            $('#registerPassword').after(`
                <div class="password-strength" id="passwordStrength"></div>
                <small class="form-text text-muted" id="passwordStrengthText">Password strength: ${strengthText}</small>
            `);
            $strengthIndicator = $('#passwordStrength');
        }
        
        // Update existing elements
        if (password.length > 0) {
            $strengthIndicator.attr('class', `password-strength ${strengthClass}`);
            $('#passwordStrengthText').text(`Password strength: ${strengthText}`);
        } else {
            // Remove when password is empty
            $('#passwordStrength, #passwordStrengthText').remove();
        }
    }

    // Real-time validation for registration form
    $('#firstName').on('blur', function() {
        validateFirstName($(this).val());
    });

    $('#lastName').on('blur', function() {
        validateLastName($(this).val());
    });

    $('#registerEmail').on('blur', function() {
        validateRegisterEmail($(this).val());
    });

    $('#registerPassword').on('input', function() {
        const password = $(this).val();
        updatePasswordStrength(password);
        validateRegisterPassword(password);
    });

    $('#confirmPassword').on('blur', function() {
        validateConfirmPassword($(this).val(), $('#registerPassword').val());
    });

    $('#phone').on('blur', function() {
        validatePhoneNumber($(this).val());
    });

    // Individual validation functions
    function validateFirstName(firstName) {
        const field = $('#firstName');
        const errorElement = $('#firstNameError');
        
        if (!firstName.trim()) {
            showError(field, errorElement, 'First name is required');
            return false;
        } else if (!validateName(firstName)) {
            showError(field, errorElement, 'First name must be between 2 and 50 characters');
            return false;
        } else {
            showSuccess(field, errorElement);
            return true;
        }
    }

    function validateLastName(lastName) {
        const field = $('#lastName');
        const errorElement = $('#lastNameError');
        
        if (!lastName.trim()) {
            showError(field, errorElement, 'Last name is required');
            return false;
        } else if (!validateName(lastName)) {
            showError(field, errorElement, 'Last name must be between 2 and 50 characters');
            return false;
        } else {
            showSuccess(field, errorElement);
            return true;
        }
    }

    function validateRegisterEmail(email) {
        const field = $('#registerEmail');
        const errorElement = $('#registerEmailError');
        
        if (!email.trim()) {
            showError(field, errorElement, 'Email is required');
            return false;
        } else if (!validateEmail(email)) {
            showError(field, errorElement, 'Please enter a valid email address');
            return false;
        } else {
            // Check if email already exists (simulate API call)
            checkEmailAvailability(email, field, errorElement);
            return true;
        }
    }

    function validateRegisterPassword(password) {
        const field = $('#registerPassword');
        const errorElement = $('#registerPasswordError');
        
        if (!password) {
            showError(field, errorElement, 'Password is required');
            return false;
        } else if (!validatePassword(password)) {
            showError(field, errorElement, 'Password must be at least 8 characters with uppercase, lowercase, number and special character');
            return false;
        } else {
            showSuccess(field, errorElement);
            return true;
        }
    }

    function validateConfirmPassword(confirmPassword, password) {
        const field = $('#confirmPassword');
        const errorElement = $('#confirmPasswordError');
        
        if (!confirmPassword) {
            showError(field, errorElement, 'Please confirm your password');
            return false;
        } else if (confirmPassword !== password) {
            showError(field, errorElement, 'Passwords do not match');
            return false;
        } else {
            showSuccess(field, errorElement);
            return true;
        }
    }

    function validatePhoneNumber(phone) {
        const field = $('#phone');
        const errorElement = $('#phoneError');
        
        if (phone && !validatePhone(phone)) {
            showError(field, errorElement, 'Please enter a valid phone number');
            return false;
        } else {
            showSuccess(field, errorElement);
            return true;
        }
    }

    function validateTermsAgreement() {
        const field = $('#agreeTerms');
        const errorElement = $('#agreeTermsError');
        
        if (!field.is(':checked')) {
            showError(field, errorElement, 'You must agree to the terms and conditions');
            return false;
        } else {
            showSuccess(field, errorElement);
            return true;
        }
    }

    // Login form validation
    function validateLoginEmail(email) {
        const field = $('#loginEmail');
        const errorElement = $('#loginEmailError');
        
        if (!email.trim()) {
            showError(field, errorElement, 'Email is required');
            return false;
        } else if (!validateEmail(email)) {
            showError(field, errorElement, 'Please enter a valid email address');
            return false;
        } else {
            showSuccess(field, errorElement);
            return true;
        }
    }

    function validateLoginPassword(password) {
        const field = $('#loginPassword');
        const errorElement = $('#loginPasswordError');
        
        if (!password) {
            showError(field, errorElement, 'Password is required');
            return false;
        } else {
            showSuccess(field, errorElement);
            return true;
        }
    }

    // Helper functions for showing validation states
    function showError(field, errorElement, message) {
        field.removeClass('is-valid').addClass('is-invalid');
        errorElement.text(message);
    }

    function showSuccess(field, errorElement) {
        field.removeClass('is-invalid').addClass('is-valid');
        errorElement.text('');
    }

    function clearFormValidation(form) {
        form.find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
        form.find('.invalid-feedback').text('');
        $('#passwordStrength').remove();
    }

    // Email availability check (simulated)
    function checkEmailAvailability(email, field, errorElement) {
        // Simulate API call delay
        setTimeout(() => {
            // In real application, this would be an AJAX call to your backend
            const takenEmails = ['test@example.com', 'user@domain.com']; // Simulated taken emails
            
            if (takenEmails.includes(email)) {
                showError(field, errorElement, 'This email is already registered');
            } else {
                showSuccess(field, errorElement);
            }
        }, 500);
    }

    // Handle login form submission - FIXED VERSION
    loginFormElement.on('submit', function(e) {
        e.preventDefault();
        
        const email = $('#loginEmail').val();
        const password = $('#loginPassword').val();
        
        // Validate form
        const isEmailValid = validateLoginEmail(email);
        const isPasswordValid = validateLoginPassword(password);
        
        if (!isEmailValid || !isPasswordValid) {
            return;
        }
        
        // Show loading state - FIXED: Proper jQuery usage
        const spinner = loginSubmitBtn.find('.spinner-border');
        const btnText = loginSubmitBtn.contents().filter(function() {
            return this.nodeType === 3;
        })[0];
        
        spinner.removeClass('d-none');
        loginSubmitBtn.prop('disabled', true);
        
        // Update button text safely
        const originalText = loginSubmitBtn.html();
        loginSubmitBtn.html('<span class="spinner-border spinner-border-sm" role="status"></span> Signing In...');
        
        // Simulate API call to backend
        simulateLoginAPI(email, password)
            .then(response => {
                if (response.success) {
                    simulateSuccessfulAuth('login');
                } else {
                    showLoginError(response.message);
                }
            })
            .catch(error => {
                showLoginError('An error occurred. Please try again.');
            })
            .finally(() => {
                // Reset button state
                spinner.addClass('d-none');
                loginSubmitBtn.html(originalText);
                loginSubmitBtn.prop('disabled', false);
            });
    });
    
    // Handle register form submission - FIXED VERSION
    registerFormElement.on('submit', function(e) {
        e.preventDefault();
        
        const firstName = $('#firstName').val();
        const lastName = $('#lastName').val();
        const email = $('#registerEmail').val();
        const password = $('#registerPassword').val();
        const confirmPassword = $('#confirmPassword').val();
        const phone = $('#phone').val();
        
        // Validate all fields
        const isFirstNameValid = validateFirstName(firstName);
        const isLastNameValid = validateLastName(lastName);
        const isEmailValid = validateRegisterEmail(email);
        const isPasswordValid = validateRegisterPassword(password);
        const isConfirmPasswordValid = validateConfirmPassword(confirmPassword, password);
        const isPhoneValid = validatePhoneNumber(phone);
        const isTermsValid = validateTermsAgreement();
        
        if (!isFirstNameValid || !isLastNameValid || !isEmailValid || 
            !isPasswordValid || !isConfirmPasswordValid || !isPhoneValid || !isTermsValid) {
            return;
        }
        
        // Show loading state - FIXED: Proper jQuery usage
        const spinner = registerSubmitBtn.find('.spinner-border');
        registerSubmitBtn.prop('disabled', true);
        
        // Update button text safely
        const originalText = registerSubmitBtn.html();
        registerSubmitBtn.html('<span class="spinner-border spinner-border-sm" role="status"></span> Creating Account...');
        
        // Simulate API call to backend
        simulateRegisterAPI({ firstName, lastName, email, password, phone })
            .then(response => {
                if (response.success) {
                    simulateSuccessfulAuth('register');
                } else {
                    showRegisterError(response.message);
                }
            })
            .catch(error => {
                showRegisterError('An error occurred. Please try again.');
            })
            .finally(() => {
                // Reset button state
                spinner.addClass('d-none');
                registerSubmitBtn.html(originalText);
                registerSubmitBtn.prop('disabled', false);
            });
    });

    // Simulated API functions
    function simulateLoginAPI(email, password) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: ' {{ route("auth.login") }} ',
                type: 'POST',
                data: {
                    email: email,
                    password: password,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                success: function(response) {
                    resolve(response);
                },
                error: function(xhr, status, error) {
                    if (xhr.responseJSON) {
                        resolve(xhr.responseJSON);
                    } else {
                        resolve({
                            success: false,
                            message: 'Network error. Please try again.'
                        });
                    }
                }
            });
        });
    }

    function simulateRegisterAPI(userData) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: '{{ route("auth.register") }}',
                type: 'POST',
                data: {
                    first_name: userData.firstName,
                    last_name: userData.lastName,
                    email: userData.email,
                    password: userData.password,
                    password_confirmation: userData.confirmPassword,
                    phone: userData.phone,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                success: function(response) {
                    resolve(response);
                },
                error: function(xhr, status, error) {
                    if (xhr.responseJSON) {
                        resolve(xhr.responseJSON);
                    } else {
                        resolve({
                            success: false,
                            message: 'Network error. Please try again.'
                        });
                    }
                }
            });
        });
    }

    function showLoginError(message) {
        $('#loginPasswordError').text(message).prev().addClass('is-invalid');
    }

    function showRegisterError(message) {
        $('#registerEmailError').text(message).prev().addClass('is-invalid');
    }

    // Simulate successful authentication
    function simulateSuccessfulAuth(type) {
        // Close auth modal
        authModal.hide();
        
        // Store authentication state (in real app, this would be in localStorage/session)
        window.userAuthenticated = true;
        
        // Show success message
        const message = type === 'login' ? 'Thank you for logging in!' : 'Thank you for registering!';
        $('#successMessage').text(message);
        
        // Show success modal
        successModal.show();
        
        loginSubmitBtnstatus = true;
        
        // Start countdown
        let countdown = 5;
        $('#countdown').text(countdown);
        
        const countdownInterval = setInterval(function() {
            countdown--;
            $('#countdown').text(countdown);
            
            if (countdown <= 0) {
                clearInterval(countdownInterval);
                successModal.hide();
                
                // Proceed to payment with the selected rate
                if (selectedRate) {
                    proceedToPayment(selectedRate);
                }
            }
        }, 1000);
    }

    // Check if user is authenticated
    function checkUserAuthentication(rateData) {
        // Check if user is logged in (in real app, check token/session)
        const isLoggedIn = window.userAuthenticated || false;
        
        if (!isLoggedIn) {
            // Show authentication modal
            authModal.show();
            selectedRate = rateData; // Store for later use
            
            // Clear forms when modal is shown
            authModal._element.addEventListener('show.bs.modal', function() {
                clearFormValidation(loginFormElement);
                clearFormValidation(registerFormElement);
                loginForm.show();
                registerForm.hide();
                loginFormElement[0].reset();
                registerFormElement[0].reset();
            });
        } else {
            // User is logged in, proceed directly to payment
            proceedToPayment(rateData);
        }
    }

    // Real-time validation for login form
    $('#loginEmail').on('blur', function() {
        validateLoginEmail($(this).val());
    });

    $('#loginPassword').on('blur', function() {
        validateLoginPassword($(this).val());
    });

    // Real-time validation for terms agreement
    $('#agreeTerms').on('change', function() {
        validateTermsAgreement();
    })

            // Item type toggle (Package/Document)
            itemType.on("change", function() {
                if ($(this).val() === "document") {
                    packageFields.hide();
                    documentFields.show();
                } else {
                    packageFields.show();
                    documentFields.hide();
                }
            });

            // Canadian Postal Code Validation
            function isValidCanadianPostalCode(postalCode) {
                const postalCodeRegex = /^[A-Za-z]\d[A-Za-z][ -]?\d[A-Za-z]\d$/;
                return postalCodeRegex.test(postalCode);
            }

            // Updated validation function that checks database
            async function validatePostalCodeWithDatabase(postalCode, fieldType) {
                // First validate format
                /*if (!isValidCanadianPostalCode(postalCode)) {
                    return {
                        valid: false,
                        message: `Please enter a valid Canadian postal code for ${fieldType} (format: A1A 1A1)`
                    };
                }*/
                
                try {
                    // Show loading state
                    const fieldId = fieldType === 'sending from' ? 'sendingFromPostalCode' : 'destinationPostalCode';
                    $(`#${fieldId}`).addClass('loading');
                    
                    // Check with database via AJAX
                    const response = await $.ajax({
                        url: '{{ route("validate.postal.code") }}',
                        type: 'POST',
                        data: {
                            postal_code: postalCode.replace(/\s/g, ''),
                            field_type: fieldType,
                            _token: '{{ csrf_token() }}'
                        },
                        dataType: 'json'
                    });
                    
                    // Remove loading state
                    $(`#${fieldId}`).removeClass('loading');
                    
                    if (response.success) {
                        return {
                            valid: true,
                            message: response.message || 'Postal code validated successfully',
                            service_available: response.service_available,
                            location_data: response.location_data || null
                        };
                    } else {
                        return {
                            valid: false,
                            message: response.message || `Service not available for this ${fieldType} postal code`,
                            service_available: false
                        };
                    }
                    
                } catch (error) {
                    console.error('Error validating postal code:', error);
                    
                    // Remove loading state
                    const fieldId = fieldType === 'sending from' ? 'sendingFromPostalCode' : 'destinationPostalCode';
                    $(`#${fieldId}`).removeClass('loading');
                    
                    return {
                        valid: false,
                        message: 'Error connecting to server. Please try again or contact support.',
                        service_available: false
                    };
                }
            }

            // Function to auto-fill address fields based on postal code lookup
            function autoFillAddressFields(postalCode, locationData, isSendingFrom = true) {
                if (!locationData) return;
                
                const prefix = isSendingFrom ? 'sendingFrom' : 'destination';
                
                // Auto-fill city if available
                if (locationData.city) {
                    $(`#${prefix}City`).val(locationData.city);
                }
                
                // Auto-fill province if available
                if (locationData.province) {
                    const provinceCode = getProvinceCode(locationData.province);
                    if (provinceCode) {
                        $(`#${prefix}Province`).val(provinceCode);
                    }
                }
                
                // Auto-fill street if we have a full address
                if (locationData.address) {
                    $(`#${prefix}Street`).val(locationData.address);
                }
            }

            // Helper function to convert province name to code
            function getProvinceCode(provinceName) {
                const provinceMap = {
                    'Alberta': 'AB',
                    'British Columbia': 'BC',
                    'Manitoba': 'MB',
                    'New Brunswick': 'NB',
                    'Newfoundland and Labrador': 'NL',
                    'Nova Scotia': 'NS',
                    'Ontario': 'ON',
                    'Prince Edward Island': 'PE',
                    'Quebec': 'QC',
                    'Saskatchewan': 'SK',
                    'Northwest Territories': 'NT',
                    'Nunavut': 'NU',
                    'Yukon': 'YT'
                };
                
                return provinceMap[provinceName] || '';
            }

            // Auto-format postal codes (Canadian format)
            function formatPostalCodeField(input) {
                let value = input.val().toUpperCase().replace(/[^A-Z0-9]/g, '');
                
                if (value.length > 3) {
                    value = value.substring(0, 3) + ' ' + value.substring(3, 6);
                }
                
                input.val(value);
            }

            // Event handlers for postal code formatting
            sendingFromPostalCode.on('input', function(e) {
                formatPostalCodeField($(this));
            });
            
            destinationPostalCode.on('input', function(e) {
                formatPostalCodeField($(this));
            });

            // Add real-time validation on blur for postal codes
            sendingFromPostalCode.on('blur', async function() {
                const postalCode = $(this).val().trim();
                if (postalCode) {
                    const validation = await validatePostalCodeWithDatabase(postalCode, 'sending from');
                    
                    // Show validation feedback
                    showValidationFeedback($(this), validation);
                    
                    if (validation.valid && validation.location_data) {
                        // Auto-fill address fields if location data is available
                        autoFillAddressFields(postalCode, validation.location_data, true);
                    }
                }
            });
            
            destinationPostalCode.on('blur', async function() {
                const postalCode = $(this).val().trim();
                if (postalCode) {
                    const validation = await validatePostalCodeWithDatabase(postalCode, 'destination');
                    
                    // Show validation feedback
                    showValidationFeedback($(this), validation);
                    
                    if (validation.valid && validation.location_data) {
                        // Auto-fill address fields if location data is available
                        autoFillAddressFields(postalCode, validation.location_data, false);
                    }
                }
            });

            // Function to show validation feedback
            function showValidationFeedback(inputElement, validation) {
                // Remove existing feedback
                inputElement.removeClass('is-valid is-invalid');
                inputElement.next('.valid-feedback, .invalid-feedback').remove();
                
                if (validation.valid) {
                    inputElement.addClass('is-valid');
                    inputElement.after(`<div class="valid-feedback">${validation.message}</div>`);
                } else {
                    inputElement.addClass('is-invalid');
                    inputElement.after(`<div class="invalid-feedback">${validation.message}</div>`);
                }
            }

            // Function to validate all address fields
           function validateAddressFields(isSendingFrom = true) {
                const prefix = isSendingFrom ? 'sendingFrom' : 'destination';
                const street = $(`#${prefix}Street`).val().trim();
                const city = $(`#${prefix}City`).val().trim();
                const province = $(`#${prefix}Province`).val();
                const postalCode = $(`#${prefix}PostalCode`).val().trim();
            
                // New receiver fields
                const receiverPhone = $('#receiver_phone_number').val()?.trim() || '';
                const receiverName = $('#receiver_fullname').val()?.trim() || '';
            
                let isValid = true;
                let errorMessage = '';
            
                // Validate required address fields
                if (!street) {
                    isValid = false;
                    errorMessage = 'Street address is required';
                } else if (!city) {
                    isValid = false;
                    errorMessage = 'City is required';
                } else if (!province) {
                    isValid = false;
                    errorMessage = 'Province/State is required';
                } else if (!postalCode) {
                    isValid = false;
                    errorMessage = 'Postal code is required';
                }
            
                // Validate receiver fields only if no previous errors
                else if (!receiverName) {
                    isValid = false;
                    errorMessage = 'Receiver full name is required';
                } else if (!receiverPhone) {
                    isValid = false;
                    errorMessage = 'Receiver phone number is required';
                } else if (!/^\d{7,15}$/.test(receiverPhone)) {
                    // Basic numeric phone validation 7–15 digits
                    isValid = false;
                    errorMessage = 'Receiver phone number must be valid (numbers only, 7–15 digits)';
                }
            
                return {
                    isValid,
                    errorMessage,
                    address: {
                        street,
                        city,
                        province,
                        postalCode,
                        receiver_fullname: receiverName,
                        receiver_phone_number: receiverPhone
                    }
                };
            }


            // Update the showbtn click handler to validate all address fields
            showbtn.on("click", async function(e) {
                e.preventDefault();
                
                // Validate sending from address
                const sendingValidation = validateAddressFields(true);
                if (!sendingValidation.isValid) {
                    alert(sendingValidation.errorMessage);
                   if (sendingValidation.errorMessage.includes('Receiver full name')) {
                        $('#receiver_fullname').focus();
                    } else if (sendingValidation.errorMessage.includes('Receiver phone number')) {
                        $('#receiver_phone_number').focus();
                    } else {
                        $(`#sendingFrom${
                            sendingValidation.errorMessage.includes('Street') ? 'Street' :
                            sendingValidation.errorMessage.includes('City') ? 'City' :
                            sendingValidation.errorMessage.includes('Province') ? 'Province' :
                            'PostalCode'
                        }`).focus();
                    }
                    return;
                }
                
                // Validate destination address
                const destinationValidation = validateAddressFields(false);
                if (!destinationValidation.isValid) {
                    alert(destinationValidation.errorMessage);
                    if (destinationValidation.errorMessage.includes('Receiver full name')) {
                        $('#receiver_fullname').focus();
                    } else if (destinationValidation.errorMessage.includes('Receiver phone number')) {
                        $('#receiver_phone_number').focus();
                    } else {
                        $(`#destination${
                            destinationValidation.errorMessage.includes('Street') ? 'Street' :
                            destinationValidation.errorMessage.includes('City') ? 'City' :
                            destinationValidation.errorMessage.includes('Province') ? 'Province' :
                            'PostalCode'
                        }`).focus();
                    }
                    return;
                }
                
                // Validate postal codes with database
                const sendingPostalValidation = await validatePostalCodeWithDatabase(sendingValidation.address.postalCode, 'sending from');
                if (!sendingPostalValidation.valid) {
                    alert(sendingPostalValidation.message);
                    if (!sendingPostalValidation.service_available) {
                        showSupportContact();
                    }
                    sendingFromPostalCode.focus();
                    return;
                }
                
                const destinationPostalValidation = await validatePostalCodeWithDatabase(destinationValidation.address.postalCode, 'destination');
                if (!destinationPostalValidation.valid) {
                    alert(destinationPostalValidation.message);
                    if (!destinationPostalValidation.service_available) {
                        showSupportContact();
                    }
                    destinationPostalCode.focus();
                    return;
                }
                
                // Show additional fields
                showall.slideDown();
                showbtn.html("Rates");
                
                // Scroll to the newly shown content
                $('html, body').animate({
                    scrollTop: showall.offset().top - 100
                }, 500);
                
                if (showall.is(":visible")) {
                    calculateRates();
                }
            });

            // Function to show support contact information
            function showSupportContact() {
                const supportModal = $(`
                    <div class="modal fade" id="supportModal" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Service Not Available</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        <strong>We're sorry!</strong> Our service is not currently available for this location.
                                    </div>
                                    <div class="support-contact-info">
                                        <h6>Contact Support</h6>
                                        <p><i class="fas fa-phone me-2"></i> <strong>Phone:</strong> 1-800-XXX-XXXX</p>
                                        <p><i class="fas fa-envelope me-2"></i> <strong>Email:</strong> support@xpressdelivery.com</p>
                                        <p><i class="fas fa-clock me-2"></i> <strong>Hours:</strong> Mon-Fri 9AM-5PM EST</p>
                                    </div>
                                    <div class="mt-3">
                                        <p class="small text-muted">
                                            We're constantly expanding our service areas. Please contact us to check 
                                            if we have plans to service your location soon.
                                        </p>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <a href="tel:1-800-XXX-XXXX" class="btn btn-primary">
                                        <i class="fas fa-phone me-2"></i>Call Support
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                `);
                
                // Remove existing modal and append new one
                $('#supportModal').remove();
                $('body').append(supportModal);
                
                const modal = new bootstrap.Modal(document.getElementById('supportModal'));
                modal.show();
            }

            // Update calculateRates function to use new address fields
            function calculateRates() {
                // Show loading state
                showbtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Calculating Rates...');
                $('.form-rate').addClass('loading');
                
                // Collect form data with new address fields
                const formData = {
                    // Sending from address
                    sending_from_street: sendingFromStreet.val().trim(),
                    sending_from_city: sendingFromCity.val().trim(),
                    sending_from_province: sendingFromProvince.val(),
                    sending_from_postal_code: sendingFromPostalCode.val().trim(),
                    
                    // Destination address
                    destination_street: destinationStreet.val().trim(),
                    destination_city: destinationCity.val().trim(),
                    destination_province: destinationProvince.val(),
                    destination_postal_code: destinationPostalCode.val().trim(),
                    
                    // Other form data
                    sending_to: sendingTo.val(),
                    item_type: itemType.val(),
                    _token: '{{ csrf_token() }}'
                };
                
                // Add package-specific data
                if (itemType.val() === 'package') {
                    formData.weight = $('input[name="packageWeight"]:checked').val();
                    formData.weight_unit = 'LB';
                    formData.dimensions = [];
                    $('.size-input').each(function() {
                        formData.dimensions.push($(this).val());
                    });
                    formData.dimension_unit = $('#packageFields select').first().val();
                } else {
                    // Document-specific data
                    formData.envelope_type = $('input[name="envelopeType"]:checked').attr('id');
                    formData.weight = $('input[name="packageWeight"]:checked').val();;
                    formData.weight_unit = 'LB';
                }
                
                // Ajax call to backend
                $.ajax({
                    url: '{{ route("calculate.rates") }}',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            displayRates(response.data);
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        alert('Sorry, there was an error calculating rates. Please try again.');
                    },
                    complete: function() {
                        // Reset loading state
                        showbtn.prop('disabled', false).html('Rates');
                        $('.form-rate').removeClass('loading');
                    }
                });
            }

            // Update displayRates function to show full addresses
            function createHeaderSection() {
                return `
                    <div class="card">
                        <div class="card-header bg-primary text-white px-md-5">
                            <h4 class="mb-0">Available Delivery Options</h4>
                        </div>
                        <div class="card-body delivery-details ">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="text-decoration-underline">Sending From:</h4>
                                    <p><strong>Address:</strong> ${sendingFromStreet.val()}<br>
                                    <strong>City:</strong> ${sendingFromCity.val()}<br>
                                    <strong>Province:</strong> ${sendingFromProvince.find('option:selected').text()}<br>
                                    <strong>Postal Code:</strong> ${sendingFromPostalCode.val()}</p>
                                </div>
                                <div class="col-md-6">
                                    <h4 class="text-decoration-underline">Destination:</h4>
                                    <p><strong>Address:</strong> ${destinationStreet.val()}<br>
                                    <strong>City:</strong> ${destinationCity.val()}<br>
                                    <strong>Province:</strong> ${destinationProvince.find('option:selected').text()}<br>
                                    <strong>Postal Code:</strong> ${destinationPostalCode.val()}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }

            function displayRates(ratesData) {
                // Remove existing rates display
                $('#ratesDisplay').remove();
                
                // Create rates display container
                const ratesDisplay = $(`
                    <div id="ratesDisplay" class="mt-4">
                        ${createHeaderSection()}
                        ${createRatesCards(ratesData)}
                        ${createActionButtons()}
                    </div>
                `);
                
                // Insert after form and scroll to it
                form.after(ratesDisplay);
                scrollToElement(ratesDisplay);
                
                // Add event handlers
                setupEventHandlers();
            }

            // Create rates cards section
            function createRatesCards(ratesData) {
                if (!ratesData || ratesData.length === 0) {
                    return `
                        <div class="row price-cards mt-4">
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    No rates available for your criteria
                                </div>
                            </div>
                        </div>
                    `;
                }
                
                const ratesCards = ratesData.map((rate, index) => createRateCard(rate, index + 1)).join('');
                
                return `<div class="row price-cards mt-4">${ratesCards}</div>`;
            }

            // Create individual rate card
            function createRateCard(rate, cardId) {
                const now = new Date();
                const currentHour = now.getHours();
                
                console.log(currentHour);
                
                // Disable same-day delivery if after 8 AM
                const isSameDayDelivery =
                    rate.service_type?.toLowerCase().includes('same day') ||
                    rate.delivery_type?.toLowerCase().includes('same day') ||
                    rate.service_type?.toLowerCase().includes('today');
                const isDisabled = isSameDayDelivery && currentHour >= 10;

                // Get prices - database price is base price (without tax)
                const basePrice = parseFloat(rate.price); // base price from database
                const taxRate = 0.13; // 13% tax
                const taxAmount = parseFloat((basePrice * taxRate).toFixed(2));
                const totalPrice = parseFloat((basePrice + taxAmount).toFixed(2)); // price with tax included

                // Create rate object with both prices for Stripe
                const updatedRate = { 
                    ...rate, 
                    base_price: basePrice, // store base price
                    tax_amount: taxAmount, // store tax amount
                    final_price: totalPrice // store total price for Stripe
                };

                // Disabled button style/text
                const buttonHTML = isDisabled
                    ? `<button class="btn btn-secondary mt-md-3" disabled>Not Available After 10 AM</button>`
                    : `<button class="btn btn-con mt-md-3 select-rate" data-rate='${JSON.stringify(updatedRate)}'>
                            Continue
                        </button>`;

                return `
                    <div class="col-md-6 col-lg-4">
                        <div class="card price-card ${isDisabled ? 'disabled-card' : ''}">
                            <div class="card-header text-center">
                                ${rate.service_type}
                            </div>
                            <div class="card-body">
                                <div class="total-charges">Total</div>
                                <div class="card-price">$${basePrice.toFixed(2)} <span>+ 13% TAX</span></div>
                                <div class="tax-breakdown">
                                    <small class="text-muted">
                                        Base: $${basePrice.toFixed(2)} + Tax: $${taxAmount.toFixed(2)} = $${totalPrice.toFixed(2)}
                                    </small>
                                </div>
                                ${buttonHTML}
                            </div>
                            ${rate.delivery_guarantee ? `
                            <div class="card-subtitle">
                                <p><i class="bi bi-clock-history"></i>${rate.delivery_guarantee}</p>
                            </div>
                            ` : ''}
                            <div class="card-footer">
                                ${createIncludedServices(rate)}
                                ${createCardLinks(rate, cardId, totalPrice, taxAmount)}
                            </div>
                        </div>
                    </div>
                `;
            }



            // Create included services section
            function createIncludedServices(rate) {
                const services = [];
                
                if (rate.signature_option) {
                    services.push(`<div class="includedService mt-3"><i class="bi bi-check2"></i>Signature option</div>`);
                }
                if (rate.tracking) {
                    services.push(`<div class="includedService"><i class="bi bi-check2"></i>Tracking and delivery confirmation</div>`);
                }
                if (rate.liability_coverage) {
                    services.push(`<div class="includedService"><i class="bi bi-check2"></i>Liability coverage up to $${rate.liability_coverage}</div>`);
                }
                
                return services.join('');
            }

            // Create card links (addons and rate summary)
            function createCardLinks(rate, cardId, increasedPrice, taxAmount) {
                return `
                    <div class="links">
                        <a href="#rateSummary${cardId}" data-bs-toggle="collapse" class="micro m-0">
                            <i class="bi bi-arrow-right-circle"></i> View rate summary
                        </a>
                        ${createRateSummary(rate, cardId, increasedPrice, taxAmount)}
                    </div>
                `;
            }

            // Create addon options section
            // function createAddonOptions(cardId) {
            //     return `
            //         <div class="collapse" id="addonOptions${cardId}">
            //             <div class="form-check">
            //                 <input class="form-check-input" type="checkbox" name="addonGroup${cardId}" id="addonReg${cardId}" value="REG">
            //                 <label class="form-check-label" for="addonReg${cardId}">Registered (+$13.15)</label>
            //             </div>
            //             <div class="form-check mt-2">
            //                 <input class="form-check-input" type="checkbox" name="addonGroup${cardId}" id="addonCov${cardId}" value="COV">
            //                 <label class="form-check-label d-flex flex-column" for="addonCov${cardId}">
            //                     Liability coverage
            //                     <span class="liability-info-text">+$2.75 per $100 up to $5000</span>
            //                 </label>
            //             </div>
            //         </div>
            //     `;
            // }

            // Create rate summary section
            function createRateSummary(rate, cardId, increasedPrice, taxAmount) {
                const basePrice = rate.base_price || rate.price;
            
                return `
                    <div class="collapse rate-summary mt-0" id="rateSummary${cardId}">
                        <ul class="list-unstyled mb-0">
                            <li class="summary-item"><span>${rate.service_type}</span><span>$${basePrice}</span></li>
                            ${rate.special_condition ? `<li class="summary-item"><span>${rate.special_condition}</span><span>$0.00</span></li>` : ''}
                            <li class="summary-item"><span>Pickup: ${rate.pickup_day}</span><span>$0.00</span></li>
                            <li class="summary-item"><span>Delivery: ${rate.delivery_day}</span><span>$0.00</span></li>
                            <li class="summary-item"><span>13% Increase</span><span>$${(increasedPrice - basePrice)}</span></li>
                            <hr class="my-0">
                            <li class="summary-item fw-bold"><span>Total</span><span>$${increasedPrice}</span></li>
                        </ul>
                        <div class="small-link mt-2 text-muted">
                            <a href="#">View standard postage rate</a>
                        </div>
                    </div>
                `;
            }

            // Create action buttons section
            function createActionButtons() {
                return `
                    <div class="mt-5 text-end">
                        <button class="btn btn-secondary me-2" id="backToForm">Back to Form</button>
                        <button class="btn btn-success" id="continueWithSelected" disabled>Continue</button>
                    </div>
                `;
            }

            // Scroll to element function
            function scrollToElement(element) {
                $('html, body').animate({
                    scrollTop: element.offset().top - 100
                }, 500);
            }

            // Setup event handlers
            function setupEventHandlers() {
                let selectedRate = null;
                
                // Rate selection handler
                $('.select-rate').on('click', function() {
                    selectedRate = $(this).data('rate');
                    $('#continueWithSelected').prop('disabled', false).data('selected-rate', selectedRate);
                    
                    // Visual feedback - you might want to add active state to cards
                    $('.price-card').removeClass('active');
                    $(this).closest('.price-card').addClass('active');
                    $(this).text('Selected');
                });
                
                // Back to form handler
                $('#backToForm').on('click', function() {
                    $('#ratesDisplay').remove();
                });
                
                // Continue with selected rate handler
                $('#continueWithSelected').on('click', function() {
                    const rate = $(this).data('selected-rate');
                    if (rate) {
                        checkUserAuthentication(rate);
                    }
                });
            }

            function checkUserAuthentication(rateData) {
                @auth
                    proceedToPayment(rateData); 
                @else
                    if(loginSubmitBtnstatus){
                        proceedToPayment(rateData);
                    } else {
                        authModal.show();
                        selectedRate = rateData;
                    }
                @endauth
            }
            
           function proceedToPayment(rateData) {
                $('#continueWithSelected').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...');

                fetch('{{ route("refresh.csrf.new") }}')
                    .then(response => response.json())
                    .then(data => {
                        $('meta[name="csrf-token"]').attr('content', data.token);
                        createOrder(rateData, data.token);
                    })
                    .catch(error => {
                        console.error('Error fetching CSRF token:', error);
                        alert('Session error. Please refresh the page.');
                        $('#continueWithSelected').prop('disabled', false).html('Continue with Selected Option');
                    });
           }



            // Update createOrder function to include full address data
            function createOrder(rateData, csrfToken) {
                // Helper function to format address
                function formatAddress(street, city, province, postalCode) {
                    return `${street}, ${city}, ${province} ${postalCode}`.trim();
                }

                // Collect all form data with full addresses
                const orderData = {
                    // Rate data
                    service_type: rateData.service_type,
                    price: rateData.final_price,
                    pickup_day: rateData.pickup_day,
                    delivery_day: rateData.delivery_day,
                    special_conditions: rateData.special_condition || '',
                    
                    // Sender information - combined address
                    sending_from: formatAddress(
                        sendingFromStreet.val().trim(),
                        sendingFromCity.val().trim(),
                        sendingFromProvince.val(),
                        sendingFromPostalCode.val().trim()
                    ),
                    sending_from_street: sendingFromStreet.val().trim(),
                    sending_from_city: sendingFromCity.val().trim(),
                    sending_from_province: sendingFromProvince.val(),
                    sending_from_postal_code: sendingFromPostalCode.val().trim(),
                    
                    // Destination information - combined address
                    destination: formatAddress(
                        destinationStreet.val().trim(),
                        destinationCity.val().trim(),
                        destinationProvince.val(),
                        destinationPostalCode.val().trim()
                    ),
                    destination_street: destinationStreet.val().trim(),
                    destination_city: destinationCity.val().trim(),
                    destination_province: destinationProvince.val(),
                    destination_postal_code: destinationPostalCode.val().trim(),
                    
                    // Other form data
                    sending_to: sendingTo.val(),
                    item_type: $('#itemType').val(),
                    _token: csrfToken
                };

                // Add package/document specific data
                if ($('#itemType').val() === 'package') {
                    orderData.weight = $('input[name="packageWeight"]:checked').val();
                    orderData.weight_unit = 'lb';
                    orderData.dimensions = [];
                    $('.size-input').each(function() {
                        const value = $(this).val();
                        if (value) orderData.dimensions.push(value);
                    });
                    orderData.dimension_unit = $('#packageFields select').first().val();
                    
                    orderData.receiver_fullname = $('input[name="receiver_fullname"]').val();
                    orderData.receiver_phone_number = $('input[name="receiver_phone_number"]').val();
                    
                } else {
                    orderData.envelope_type = $('input[name="envelopeType"]:checked').attr('id');
                    orderData.weight = $('#docWeight').val();
                    orderData.weight_unit = $('#documentFields select').val();
                }

                // Validate required fields
                if (!orderData.sending_from_street || !orderData.destination_street) {
                    alert('Please fill in all required address fields.');
                    $('#continueWithSelected').prop('disabled', false).html('Continue with Selected Option');
                    return;
                }

                // Create order first, then redirect to payment
                $.ajax({
                    url: '{{ route("create.order") }}',
                    type: 'POST',
                    data: orderData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Initialize Stripe payment
                            initializeStripePayment(response.order, rateData);
                        } else {
                            alert('Error creating order: ' + response.message);
                            $('#continueWithSelected').prop('disabled', false).html('Continue with Selected Option');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        
                        // Handle CSRF token mismatch specifically
                        if (xhr.status === 419) {
                            alert('Your session has expired. Please refresh the page and try again.');
                        } else if (xhr.status === 422) {
                            // Handle validation errors
                            const errors = xhr.responseJSON.errors;
                            const errorMessage = Object.values(errors).flat().join('\n');
                            alert('Please fix the following errors:\n' + errorMessage);
                        } else {
                            alert('Sorry, there was an error creating your order. Please try again.');
                        }
                        
                        $('#continueWithSelected').prop('disabled', false).html('Continue with Selected Option');
                    }
                });
            }

            function initializeStripePayment(order, rateData) {
                // Create payment modal
                const paymentModal = $(`
                    <div class="modal fade" id="paymentModal" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Complete Your Payment</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6>Order Summary</h6>
                                            <div class="card">
                                                <div class="card-body">
                                                    <p><strong>Address:</strong> ${sendingFromStreet.val()}</p>
                                                    <p><strong>City:</strong> ${sendingFromCity.val()}</p>
                                                    <p><strong>Province:</strong> ${sendingFromProvince.find('option:selected').text()}</p>
                                                    <p><strong>Postal Code:</strong> ${sendingFromPostalCode.val()}</p>
                                                    <p><strong>Address:</strong> ${destinationStreet.val()}</p>
                                                    <p><strong>City:</strong> ${destinationCity.val()}</p>
                                                    <p><strong>Province:</strong> ${destinationProvince.find('option:selected').text()}</p>
                                                    <p><strong>Postal Code:</strong> ${destinationPostalCode.val()}</p>

                                                    <hr>
                                                    <p class="h5 text-primary">Total: $${rateData.final_price}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>Payment Details</h6>
                                            <div id="payment-element">
                                                <!-- Stripe Payment Element will be inserted here -->
                                            </div>
                                            <div id="payment-errors" class="text-danger mt-2"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-primary" id="submit-payment" disabled>
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                        Processing Payment...
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `);
                
                // Remove existing modal and append new one
                $('#paymentModal').remove();
                $('body').append(paymentModal);
                
                const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
                modal.show();
                
                // Initialize Stripe
                const stripe = Stripe('{{ env("STRIPE_KEY") }}');
                let elements;
                let currentOrder = order;
                
                // Initialize Stripe payment
                initializePayment();
                
                async function initializePayment() {
                    try {
                        // Create payment intent on server
                        const response = await fetch("{{ route('create.payment.intent') }}", {
                            method: "POST",
                            headers: { 
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                            },
                            body: JSON.stringify({ 
                                amount: Math.round(parseFloat(rateData.final_price) * 100),
                                order_id: order.id,
                                currency: 'cad'
                            }),
                        });
                        
                        if (!response.ok) {
                            throw new Error('Failed to create payment intent');
                        }
                        
                        const { clientSecret } = await response.json();
                        
                        elements = stripe.elements({ 
                            clientSecret,
                            appearance: {
                                theme: 'stripe',
                            }
                        });
                        
                        const paymentElement = elements.create("payment");
                        paymentElement.mount("#payment-element");
                        
                        // Enable submit button
                        $('#submit-payment').prop('disabled', false).html('Pay Now');
                        
                        // Handle form submission
                        $('#submit-payment').off('click').on('click', handleSubmit);
                        
                    } catch (error) {
                        console.error('Error initializing payment:', error);
                        alert('Error initializing payment. Please try again.');
                        $('#submit-payment').prop('disabled', false).html('Pay Now');
                    }
                }
                
                async function handleSubmit() {
                    $('#submit-payment').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...');
                    
                    const { error, paymentIntent } = await stripe.confirmPayment({
                        elements,
                        confirmParams: {
                            return_url: `${window.location.origin}/payment-success`,
                        },
                        redirect: 'if_required'
                    });
                    
                    if (error) {
                        $('#payment-errors').text(error.message);
                        $('#submit-payment').prop('disabled', false).html('Pay Now');
                    } else {
                        // Payment succeeded
                        $('#payment-errors').text('');
                        
                        // Update order status via AJAX
                        await updateOrderStatus(currentOrder.id, paymentIntent.id);
                        
                        // Show success message
                        showSuccessMessage(currentOrder);
                        
                        // Close modal after delay
                        setTimeout(() => {
                            modal.hide();
                            redirectToThankYouPage(currentOrder.id);
                        }, 2000);
                    }
                }
                
                // Reset button when modal is closed
                $('#paymentModal').on('hidden.bs.modal', function() {
                    $('#continueWithSelected').prop('disabled', false).html('Continue with Selected Option');
                });
            }
            
            function showSuccessMessage(order) {
                const successMessage = $(`
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <h4 class="alert-heading">Payment Successful!</h4>
                        <p>Your order <strong>${order.order_number}</strong> has been confirmed.</p>
                        <p>Redirecting to order confirmation page...</p>
                    </div>
                `);
                
                $('#paymentModal .modal-body').prepend(successMessage);
            }
            
            function redirectToThankYouPage(orderId) {
                window.location.href = '/order-confirmation/' + orderId;
            }
            
            async function updateOrderStatus(orderId, paymentIntentId) {
                try {
                    const response = await fetch('{{ route("update.order.status") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            order_id: orderId,
                            payment_intent_id: paymentIntentId,
                            status: 'paid'
                        })
                    });
                    
                    return await response.json();
                } catch (error) {
                    console.error('Error updating order status:', error);
                    return { success: false, error: error.message };
                }
            }
            
            // Country selection effects
            sendingTo.on('change', function() {
                console.log('Destination country changed to:', $(this).val());
            });

        });
    </script>
    @endpush
</x-main-layout>