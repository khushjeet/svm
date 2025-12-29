<!-- Contact Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h1 class="mb-3">हमसे संपर्क करें<br>INDIAN PUBLIC SCHOOL NAUGAWA</h1>
            <p>प्रिय अभिभावकों और छात्रों, INDIAN PUBLIC SCHOOL NAUGAWA में आपका हार्दिक स्वागत है। यदि आप हमारे
                विद्यालय के बारे में अधिक जानकारी प्राप्त करना चाहते हैं, प्रवेश प्रक्रिया के बारे में जानना चाहते हैं,
                या किसी अन्य विषय पर चर्चा करना चाहते हैं, तो आप नीचे दिए गए माध्यमों से हमसे संपर्क कर सकते हैं।</p>
        </div>
        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-4 text-center wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                    style="width: 75px; height: 75px;">
                    <i class="fa fa-map-marker-alt fa-2x text-primary"></i>
                </div>
                <h6>, पश्चिम चंपारण, बिहार - 845438</h6>
            </div>
            <div class="col-md-6 col-lg-4 text-center wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                    style="width: 75px; height: 75px;">
                    <i class="fa fa-envelope-open fa-2x text-primary"></i>
                </div>
                <h6>svmbthbtth@gmail.com</h6>
            </div>
            <div class="col-md-6 col-lg-4 text-center wow fadeInUp" data-wow-delay="0.5s">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                    style="width: 75px; height: 75px;">
                    <i class="fa fa-phone-alt fa-2x text-primary"></i>
                </div>
                <h6>+91-9006521328</h6>
            </div>
        </div>
        <div class="bg-light rounded">
            <div class="row g-0">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="h-100 d-flex flex-column justify-content-center p-5">
                        <p class="mb-4">The contact form is currently active.</p>
                        {{-- FORM --}}
                        <form action="{{ route('appointment.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" name="guardian_name"
                                            placeholder="Guardian Name" required>
                                        <label for="guardian_name">Guardian Name</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control border-0" name="guardian_email"
                                            placeholder="Guardian Email" required>
                                        <label for="guardian_email">Guardian Email</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" name="child_name"
                                            placeholder="Child Name" required>
                                        <label for="child_name">Child Name</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="number" class="form-control border-0" name="child_age"
                                            placeholder="Child Age" required>
                                        <label for="child_age">Child Age</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" name="mobile_number"
                                            placeholder="Mobile Number" required>
                                        <label for="mobile_number">Mobile Number</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" name="whatsapp_number"
                                            placeholder="WhatsApp Number">
                                        <label for="whatsapp_number">WhatsApp Number</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control border-0" name="message" placeholder="Message" style="height: 100px"></textarea>
                                        <label for="message">Message</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3" type="submit">Submit</button>
                                </div>
                            </div>
                        </form>
                        {{-- END FORM --}}
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s" style="min-height: 400px;">//




                    <iframe class="position-relative rounded w-100 h-100"
                        src="https://www.google.com/maps?q=26.890448,84.367956&hl=en&z=15&output=embed" frameborder="0"
                        style="min-height: 400px; border:0;" allowfullscreen="" aria-hidden="false" tabindex="0">
                    </iframe>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->
