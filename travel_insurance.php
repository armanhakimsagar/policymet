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
                <h2 class="section-title px-5 mb-3"><span class="px-2">Travel Insurance</span></h2>
            </div>

        </div>
    </div>


    <div class="row">
        <div class="col-sm-12 col-xs-12 col-md-6 col-lg-6 p-4">
            <img src="img/travel_insurance_banner.png" style="width: 50%; margin:auto; display:block">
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
                            <select class="form-control" style="width: 48%; float:left; margin-right:4% ; float:left; ">
                                <option>Age</option>
                                <?php for ($i = 18; $i < 60; $i++) {
                                    echo "<option value='" . $i . "'>" . $i . "</option>";
                                } ?>
                            </select>
                        </div>


                        <div class="control-group">
                            <select class="form-control" style="width: 48%; margin-bottom:20px">
                                <option>Travelling Country</option>
                                    <option value="afghanistan">Afghanistan</option>
                                    <option value="albania">Albania</option>
                                    <option value="algeria">Algeria</option>
                                    <option value="andorra">Andorra</option>
                                    <option value="angola">Angola</option>
                                    <option value="antigua-barbuda">Antigua and Barbuda</option>
                                    <option value="argentina">Argentina</option>
                                    <option value="armenia">Armenia</option>
                                    <option value="australia">Australia</option>
                                    <option value="austria">Austria</option>
                                    <option value="azerbaijan">Azerbaijan</option>
                                    <option value="bahamas">Bahamas</option>
                                    <option value="bahrain">Bahrain</option>
                                    <option value="bangladesh">Bangladesh</option>
                                    <option value="barbados">Barbados</option>
                                    <option value="belarus">Belarus</option>
                                    <option value="belgium">Belgium</option>
                                    <option value="belize">Belize</option>
                                    <option value="benin">Benin</option>
                                    <option value="bhutan">Bhutan</option>
                                    <option value="bolivia">Bolivia</option>
                                    <option value="bosnia-herzegovina">Bosnia and Herzegovina</option>
                                    <option value="botswana">Botswana</option>
                                    <option value="brazil">Brazil</option>
                                    <option value="brunei">Brunei</option>
                                    <option value="bulgaria">Bulgaria</option>
                                    <option value="burkina-faso">Burkina Faso</option>
                                    <option value="burundi">Burundi</option>
                                    <option value="cabo-verde">Cabo Verde</option>
                                    <option value="cambodia">Cambodia</option>
                                    <option value="cameroon">Cameroon</option>
                                    <option value="canada">Canada</option>
                                    <option value="central-african-republic">Central African Republic</option>
                                    <option value="chad">Chad</option>
                                    <option value="chile">Chile</option>
                                    <option value="china">China</option>
                                    <option value="colombia">Colombia</option>
                                    <option value="comoros">Comoros</option>
                                    <option value="congo">Congo</option>
                                    <option value="costa-rica">Costa Rica</option>
                                    <option value="croatia">Croatia</option>
                                    <option value="cuba">Cuba</option>
                                    <option value="cyprus">Cyprus</option>
                                    <option value="czechia">Czechia</option>
                                    <option value="denmark">Denmark</option>
                                    <option value="djibouti">Djibouti</option>
                                    <option value="dominica">Dominica</option>
                                    <option value="dominican-republic">Dominican Republic</option>
                                    <option value="ecuador">Ecuador</option>
                                    <option value="egypt">Egypt</option>
                                    <option value="el-salvador">El Salvador</option>
                                    <option value="equatorial-guinea">Equatorial Guinea</option>
                                    <option value="eritrea">Eritrea</option>
                                    <option value="estonia">Estonia</option>
                                    <option value="eswatini">Eswatini</option>
                                    <option value="ethiopia">Ethiopia</option>
                                    <option value="fiji">Fiji</option>
                                    <option value="finland">Finland</option>
                                    <option value="france">France</option>
                                    <option value="gabon">Gabon</option>
                                    <option value="gambia">Gambia</option>
                                    <option value="georgia">Georgia</option>
                                    <option value="germany">Germany</option>
                                    <option value="ghana">Ghana</option>
                                    <option value="greece">Greece</option>
                                    <option value="grenada">Grenada</option>
                                    <option value="guatemala">Guatemala</option>
                                    <option value="guinea">Guinea</option>
                                    <option value="guinea-bissau">Guinea-Bissau</option>
                                    <option value="guyana">Guyana</option>
                                    <option value="haiti">Haiti</option>
                                    <option value="holy-see">Holy See</option>
                                    <option value="honduras">Honduras</option>
                                    <option value="hungary">Hungary</option>
                                    <option value="iceland">Iceland</option>
                                    <option value="india">India</option>
                                    <option value="indonesia">Indonesia</option>
                                    <option value="iran">Iran</option>
                                    <option value="iraq">Iraq</option>
                                    <option value="ireland">Ireland</option>
                                    <option value="israel">Israel</option>
                                    <option value="italy">Italy</option>
                                    <option value="jamaica">Jamaica</option>
                                    <option value="japan">Japan</option>
                                    <option value="jordan">Jordan</option>
                                    <option value="kazakhstan">Kazakhstan</option>
                                    <option value="kenya">Kenya</option>
                                    <option value="kiribati">Kiribati</option>
                                    <option value="kuwait">Kuwait</option>
                                    <option value="kyrgyzstan">Kyrgyzstan</option>
                                    <option value="laos">Laos</option>
                                    <option value="latvia">Latvia</option>
                                    <option value="lebanon">Lebanon</option>
                                    <option value="lesotho">Lesotho</option>
                                    <option value="liberia">Liberia</option>
                                    <option value="libya">Libya</option>
                                    <option value="liechtenstein">Liechtenstein</option>
                                    <option value="lithuania">Lithuania</option>
                                    <option value="luxembourg">Luxembourg</option>
                                    <option value="madagascar">Madagascar</option>
                                    <option value="malawi">Malawi</option>
                                    <option value="malaysia">Malaysia</option>
                                    <option value="maldives">Maldives</option>
                                    <option value="mali">Mali</option>
                                    <option value="malta">Malta</option>
                                    <option value="marshall-islands">Marshall Islands</option>
                                    <option value="mauritania">Mauritania</option>
                                    <option value="mauritius">Mauritius</option>
                                    <option value="mexico">Mexico</option>
                                    <option value="micronesia">Micronesia</option>
                                    <option value="moldova">Moldova</option>
                                    <option value="monaco">Monaco</option>
                                    <option value="mongolia">Mongolia</option>
                                    <option value="montenegro">Montenegro</option>
                                    <option value="morocco">Morocco</option>
                                    <option value="mozambique">Mozambique</option>
                                    <option value="myanmar">Myanmar</option>
                                    <option value="namibia">Namibia</option>
                                    <option value="nauru">Nauru</option>
                                    <option value="nepal">Nepal</option>
                                    <option value="netherlands">Netherlands</option>
                                    <option value="new-zealand">New Zealand</option>
                                    <option value="nicaragua">Nicaragua</option>
                                    <option value="niger">Niger</option>
                                    <option value="nigeria">Nigeria</option>
                                    <option value="north-korea">North Korea</option>
                                    <option value="north-macedonia">North Macedonia</option>
                                    <option value="norway">Norway</option>
                                    <option value="oman">Oman</option>
                                    <option value="pakistan">Pakistan</option>
                                    <option value="palau">Palau</option>
                                    <option value="palestine">Palestine State</option>
                                    <option value="panama">Panama</option>
                                    <option value="papua-new-guinea">Papua New Guinea</option>
                                    <option value="paraguay">Paraguay</option>
                                    <option value="peru">Peru</option>
                                    <option value="philippines">Philippines</option>
                                    <option value="poland">Poland</option>
                                    <option value="portugal">Portugal</option>
                                    <option value="qatar">Qatar</option>
                                    <option value="romania">Romania</option>
                                    <option value="russia">Russia</option>
                                    <option value="rwanda">Rwanda</option>
                                    <option value="saint-kitts-nevis">Saint Kitts and Nevis</option>
                                    <option value="saint-lucia">Saint Lucia</option>
                                    <option value="saint-vincent-grenadines">Saint Vincent and the Grenadines</option>
                                    <option value="samoa">Samoa</option>
                                    <option value="san-marino">San Marino</option>
                                    <option value="sao-tome-principe">Sao Tome and Principe</option>
                                    <option value="saudi-arabia">Saudi Arabia</option>
                                    <option value="senegal">Senegal</option>
                                    <option value="serbia">Serbia</option>
                                    <option value="seychelles">Seychelles</option>
                                    <option value="sierra-leone">Sierra Leone</option>
                                    <option value="singapore">Singapore</option>
                                    <option value="slovakia">Slovakia</option>
                                    <option value="slovenia">Slovenia</option>
                                    <option value="solomon-islands">Solomon Islands</option>
                                    <option value="somalia">Somalia</option>
                                    <option value="south-africa">South Africa</option>
                                    <option value="south-korea">South Korea</option>
                                    <option value="south-sudan">South Sudan</option>
                                    <option value="spain">Spain</option>
                                    <option value="sri-lanka">Sri Lanka</option>
                                    <option value="sudan">Sudan</option>
                                    <option value="suriname">Suriname</option>
                                    <option value="sweden">Sweden</option>
                                    <option value="switzerland">Switzerland</option>
                                    <option value="syria">Syria</option>
                                    <option value="tajikistan">Tajikistan</option>
                                    <option value="tanzania">Tanzania</option>
                                    <option value="thailand">Thailand</option>
                                    <option value="timor-leste">Timor-Leste</option>
                                    <option value="togo">Togo</option>
                                    <option value="tonga">Tonga</option>
                                    <option value="trinidad-tobago">Trinidad and Tobago</option>
                                    <option value="tunisia">Tunisia</option>
                                    <option value="turkey">Turkey</option>
                                    <option value="turkmenistan">Turkmenistan</option>
                                    <option value="tuvalu">Tuvalu</option>
                                    <option value="uganda">Uganda</option>
                                    <option value="ukraine">Ukraine</option>
                                    <option value="uae">United Arab Emirates</option>
                                    <option value="uk">United Kingdom</option>
                                    <option value="usa">United States of America</option>
                                    <option value="uruguay">Uruguay</option>
                                    <option value="uzbekistan">Uzbekistan</option>
                                    <option value="vanuatu">Vanuatu</option>
                                    <option value="venezuela">Venezuela</option>
                                    <option value="vietnam">Vietnam</option>
                                    <option value="yemen">Yemen</option>
                                    <option value="zambia">Zambia</option>
                                    <option value="zimbabwe">Zimbabwe</option>
                               
                            </select>
                        </div>


                        <div class="control-group">
                            <select class="form-control" style="width: 48%; float:left; margin-right:4% ; float:left; ">
                                <option>How many are travelling</option>
                                <?php for ($i = 1; $i < 100; $i++) {
                                    echo "<option value='" . $i . "'>" . $i . "</option>";
                                } ?>
                            </select>
                        </div>



                        <div class="control-group">
                            <select class="form-control" style="width: 48%; margin-bottom:20px ">
                                <option>Reason of travelling</option>
                                <option>Tour</option>
                                <option>Business</option>
                                <option>Student</option>
                                <option>Employment</option>
                            </select>
                        </div>


                        <div class="control-group">
                            <select class="form-control" style="width: 48%; float:left; margin-right:4% ; float:left; ">
                                <option>Policy Duration</option>
                                <?php for ($i = 1; $i < 100; $i++) {
                                    echo "<option value='" . $i . "'>" . $i . "</option>";
                                } ?>
                            </select>
                        </div>



                        <div class="control-group">
                            <input type="email" placeholder="Your Email" class="form-control" style="width: 48%; margin-bottom:20px ">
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