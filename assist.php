<?php include('header.php') ?>

<div class="container-fluid my-5">

    <div class="row">
        <div class="col-md-12 col-12 p-4">
            <div class="container-fluid pt-5">
                <div class="text-center mb-4">
                    <h2 class="section-title px-5"><span class="px-2">Contact For Any Queries</span></h2>
                </div>
                <div class="row px-xl-5">
                    <div class="col-lg-7 mb-5">
                        <div class="contact-form">
                            <div id="success"></div>
                            <form name="sentMessage" id="contactForm" novalidate="novalidate">

                                <div class="control-group">
                                    <h6> Type of Assistance </h6>
                                    <input type="radio" name="type"> Support &nbsp;&nbsp;
                                    <input type="radio" name="type"> Claim  &nbsp;&nbsp;
                                    <input type="radio" name="type"> Information  &nbsp;&nbsp;
                                    <input type="radio" name="type"> Corporate  &nbsp;&nbsp;
                                    <br><br>
                                </div>
                                <div class="control-group">
                                    <input type="text" class="form-control" id="name" placeholder="Your Name"
                                        required="required" data-validation-required-message="Please enter your name" />
                                    <p class="help-block text-danger"></p>
                                </div>
                                <div class="control-group">
                                    <input type="email" class="form-control" id="email" placeholder="Your Email"
                                        required="required" data-validation-required-message="Please enter your email" />
                                    <p class="help-block text-danger"></p>
                                </div>
                                <div class="control-group">
                                    <input type="text" class="form-control" id="subject" placeholder="Subject"
                                        required="required" data-validation-required-message="Please enter a subject" />
                                    <p class="help-block text-danger"></p>
                                </div>
                                <div class="control-group">
                                    <textarea class="form-control" rows="6" id="message" placeholder="Message"
                                        required="required"
                                        data-validation-required-message="Please enter your message"></textarea>
                                    <p class="help-block text-danger"></p>
                                </div>
                                <div>
                                    <button class="btn py-2 px-4" style="background-color:#003322; color:white" type="submit" id="sendMessageButton">Send
                                        Message</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-5 mb-5">
                        <h5 class="font-weight-semi-bold mb-3">Get In Touch</h5>
                        <p>PolicyMet Limited is a pioneering digital insurance platform based in Bangladesh.</p>
                        <div class="d-flex flex-column mb-3">
                            <h5 class="font-weight-semi-bold mb-3">Office</h5>
                            <p class="mb-2"><i class="fa fa-map-marker-alt text-primary mr-3"></i>House no-440 ( 2nd Floor Left Side), Road no-6, Avenue-6, Mirpur-DOHS,Dhaka-1216</p>
                            <p class="mb-2"><i class="fa fa-envelope text-primary mr-3"></i>info@policymet.com</p>
                            <p class="mb-2"><i class="fa fa-phone-alt text-primary mr-3"></i>+880 17110 35845</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include('footer.php') ?>