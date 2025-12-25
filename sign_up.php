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

    <div class="row">
        <div class="col-md-12 col-12 p-4">
            <div class="container-fluid">
                <div class="text-center mb-4">
                    <h2 class="section-title px-5"><span class="px-2">Sign up</span></h2>
                </div>
                <div class="row px-xl-5">
                    <div style="width: 50%; margin:auto; border: 1px solid #ccc; border-radius:5px; padding:40px; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                        <div class="contact-form">
                            <div id="success"></div>
                            <form name="sentMessage" id="contactForm" novalidate="novalidate">

                                <div class="control-group">
                                    <input type="email" class="form-control" id="email" placeholder="Your Email"
                                        required="required" data-validation-required-message="Please enter your email" />
                                    <p class="help-block text-danger"></p>
                                </div>
                                <div class="control-group">
                                    <input type="password" class="form-control" id="password" placeholder="Your password"
                                        required="required" data-validation-required-message="Please enter your password" />
                                    <p class="help-block text-danger"></p>
                                </div>
                                
                                <div class="control-group">
                                    <input type="test" class="form-control" id="phone" placeholder="Your phone number"
                                        required="required" data-validation-required-message="Please enter your phone number" />
                                    <p class="help-block text-danger"></p>
                                </div>
                                <div>
                                    <button class="btn py-2 px-4" style="background-color:#003322; color:white" type="submit" id="sendMessageButton">
                                        Sign up</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include('footer.php') ?>