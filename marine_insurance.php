<?php include('header.php') ?>


<style>
    

      .whatsapp-float {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        background-color: #25D366;
        border-radius: 50%;
        padding: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s;
      }
    
      .whatsapp-float:hover {
        transform: scale(1.1);
      }
    
      .whatsapp-float img {
        width: 40px;
        height: 40px;
      }
        .topbar-container {
            border-bottom: 1px solid #EDF1FF;
            padding: 15px 0;
        }
        .topbar-logo img {
            height: 70px;
        }
        .topbar-actions a {
            display: inline-block;
            margin-left: 15px;
            padding: 8px 16px;
            border: 1px solid #EDF1FF;
            border-radius: 8px;
            color: #000;
            text-decoration: none;
            font-weight: 500;
        }
        .topbar-actions img {
            height: 24px;
            margin-right: 8px;
            vertical-align: middle;
        }
</style>

<div class="container-fluid my-5">
    <div class="row justify-content-md-center">
        <div class="col-md-6 col-12">
            <div class="text-center mb-2 pb-2">
                <h2 class="section-title px-5 mb-3"><span class="px-2">Marine Insurance</span></h2>
            </div>

        </div>
    </div>

    <div class="row">
        <div class="col-sm-12 col-xs-12 col-md-6 col-lg-6 p-4">
            <img src="img/marine_insurance_banner.png" style="width: 50%; margin:auto; display:block">
        </div>
        <div class="col-sm-12 col-xs-12 col-md-6 col-lg-6 p-4 p-4">
            <div style="width: 100%; margin:auto; border: 1px solid #ccc; border-radius:5px; padding:40px; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                <div class="contact-form">
                    <div id="success"></div>
                    <form name="sentMessage" id="contactForm" novalidate="novalidate">

                        <div class="control-group">
                            <input type="text" class="form-control" id="name" placeholder="Your name"
                                required="required" data-validation-required-message="Please enter your name" style="width: 48%; float:left; margin-right:4%" />
                            <p class="help-block text-danger"></p>
                        </div>

                        <div class="control-group">
                            <input type="text" class="form-control" id="phone" placeholder="Your phone"
                                required="required" data-validation-required-message="Please enter your phone" style="width: 48%;" />
                            <p class="help-block text-danger"></p>
                        </div>

                        <div class="control-group">
                            <input type="text" class="form-control" id="phone" placeholder="Your Organization" style="width: 48%; float:left; margin-right:4%">

                        </div>


                        <div class="control-group">
                            <input type="text" class="form-control" id="phone" placeholder="Your designation"
                                required="required" data-validation-required-message="Please enter your designation" style="width: 48%;" />
                            <p class="help-block text-danger"></p>
                        </div>

                        <div class="control-group" style="margin-top:10px">
                            <input type="checkbox" />
                            I agree with the <a href="terms_of_services.php">Terms of Service</a>
                            <p class="help-block text-danger"></p>
                        </div>

                        <br>
                        <div>
                            <button class="btn py-2 px-4" style="background-color:#003322; color:white" type="submit" id="sendMessageButton">
                                See all plan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include('footer.php') ?>