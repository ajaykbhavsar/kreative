<style>
.dispnon {
    display: none
}
</style>
<!-- <script
    src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=6LcbLsEqAAAAAOSnUYZF7rEq8JijQOcvEEdlBjsb">
</script> -->


<div class="innercontainer contactus">
    <div class="servicesbox sectionpadding  contactbox">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="addressbox">
                        <div class="address"><strong>Kreative Manufacturing Ltd. </strong><br />
                            <div class="addressTexts">
                                <i class="fa fa-map-marker"></i>
                                <p> 13 Edvac Dr Unit #10-13, Brampton, ON L6S 5W6, Canada </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="addressbox">
                        <p class="phonebox">
                            <i class="fa fa-phone"></i>
                            647-883-9856, 905-799-2333
                        </p>
                        <p class="emailbox">
                            <i class="fa fa-envelope"></i>
                            <a href="mailto:kreativemanufacturing@yahoo.ca">kreativemanufacturing@yahoo.ca</a>
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="addressbox socialbox">
                        <h3>Follow Us</h3>
                        <ul>
                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                            <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                            <li><a href="#"><i class="fa fa-pinterest"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="openingtimes">
                        <h3>Opening hours</h3>
                        <ul>
                            <li>Mon: 9:00am - 5:00pm</li>
                            <li>Tue: 9:00am - 5:00pm</li>
                            <li>Wed: 9:00am - 5:00pm</li>
                            <li>Thu: 9:00am - 5:00pm</li>
                            <li>Fri: 9:00am - 5:00pm</li>
                            <li>Sat: 10:00am - 3:00pm</li>
                            <li>Sun: By appointment only</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-8">
                    <h2 class="mtzero">Please fill out this form and we will contact you within 48 hours</h2>
                    <div class="formarea">


                        <?php if (isset($message)): ?>
                        <div class="alert alert-info">
                            <?php echo $message; ?>
                        </div>
                        <?php endif; ?>

                        <? echo form_open('Contactus/sendmail','name="contact_form" id="contact_form" enctype="multipart/form-data" onsubmit="return validatecaptcha();"');?>
                        <input type="hidden" id="csrftokan" value="" />
                        <input class="dispnon" name="field_name" type="text">

                        <ul class="row">
                            <li class="col-sm-6">
                                <div class="form-group">
                                    <input type="text" placeholder="First Name*" name="txtfname" maxlength="200"
                                        minlength="2" class="form-control required">
                                    <input type="hidden" name="txtfname_V" value="First Name">
                                </div>
                            </li>
                            <li class="col-sm-6">
                                <div class="form-group">
                                    <input type="text" placeholder="Last Name*" name="txtlname" maxlength="200"
                                        minlength="2" class="form-control required">
                                    <input type="hidden" name="txtlname_V" value="Last Name">
                                </div>
                            </li>

                            <li class="col-sm-6">
                                <div class="form-group">
                                    <input type="text" placeholder="Email*" name="txtemail" maxlength="200"
                                        minlength="2" class="form-control required email">
                                    <input type="hidden" name="txtemail_V" value="Email">
                                </div>
                            </li>
                            <li class="col-sm-6">
                                <div class="form-group">
                                    <input type="text" placeholder="Phone No.*" name="txtphone" maxlength="10"
                                        minlength="10" class="form-control required number">
                                    <input type="hidden" name="txtphone_V" value="Phone">
                                </div>
                            </li>
                            <li class="col-sm-12">
                                <div class="form-group">
                                    <!-- <input type="text" placeholder="Phone No.*" name="txtphone" maxlength="10" minlength="10" class="form-control required number">   -->
                                    <select class="form-control required" name="txthalltype" id="txthalltype">
                                        <option>Select Services</option>
                                        <option value="closets">Closets</option>
                                        <option value="Office Furniture">Office Furniture</option>
                                        <option value="Kitchen">Kitchen</option>
                                        <option value="Wall panels">Wall Panels</option>
                                        <option value="Designer">Designer</option>
                                        <option value="Contractor">Contractor</option>
                                        <option value="Custom Design">Custom Design</option>
                                    </select>
                                    <input type="hidden" name="txthalltype_V" value="Service">
                                </div>
                            </li>
                             
                            <li class="col-sm-12">
                                <div class="form-group">
                                    <textarea class="form-control" placeholder="Special Instruction" name="txtmessage"
                                        maxlength="500"></textarea>
                                    <input type="hidden" name="txtmessage_V" value="Special Instruction">
                                </div>
                                <input type="hidden" name="recaptchaResponse" id="recaptchaResponse">
                            </li>
                            <li class="col-sm-12">
                                <div class="btnarea">
                                    <input type="hidden" name="heading_V" value="Contact Details">
                                    <input type="hidden" name="footer_V" value="Delta Banquet All Rights Reserved.">
                                    <button type="submit"
                                        class="btn_1 outline btn btndefault btnsubmit btn-primary  hvr-shutter-out-horizontal">Submit</button>
                                </div>
                            </li>
                            <input type="hidden" name="recaptchaResponse" value="" id="recaptchaResponse">
                        </ul>
                        <?php echo form_close(); ?>

                    </div>
                </div>


            </div>
        </div>
        <div class="googlemaps">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d23051.826909231982!2d-79.70414!3d43.762928!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x882b3d18455b5ac5%3A0xb23f69c3b7e26f65!2sCustom%20Closets%20and%20Cabinet%20Maker%20in%20Brampton%20-%20Kreative%20Manufacturing!5e0!3m2!1sen!2sus!4v1737916104146!5m2!1sen!2sus" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

    </div>


    <script>
    jQuery.validator.addMethod("lettersonly", function(value, element) {
        return this.optional(element) || /^[a-z ]+$/i.test(value);
    }, "Letters only please");

    $().ready(function() {
        $("#contact_form").validate({
            rules: {
                txtname: {
                    lettersonly: true
                },
                //txtfname:{lettersonly: true},
                //txtlname_V:{lettersonly: true}
            }
        });
    });
    </script>