<form id="careersForm" class="needs-validation" novalidate>
                      <!-- Step 1 -->
                      <h6 class="fw-semibold border-bottom pb-2">Step 1: Personal Information</h6>
                      <div class="row g-3 mt-2">
                        <div class="col-md-6">
                          <label for="careerFullName" class="form-label">Full Name <span class="text-danger">*</span></label>
                          <input id="careerFullName" name="fullName" type="text" class="form-control" placeholder="e.g., John Doe" required>
                          <div class="invalid-feedback">Please enter your full name.</div>
                        </div>

                        <div class="col-md-6">
                          <label for="careerEmail" class="form-label">Email Address <span class="text-danger">*</span></label>
                          <input id="careerEmail" name="email" type="email" class="form-control" placeholder="name@company.com" required>
                          <div class="invalid-feedback">Please enter a valid email.</div>
                        </div>

                        <div class="col-md-6">
                          <label for="careerPhone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                          <input id="careerPhone" name="phone" type="tel" class="form-control" placeholder="+234 800 000 0000" required>
                          <div class="invalid-feedback">Please enter a phone number.</div>
                        </div>

                        <div class="col-md-6">
                          <label for="careerCountry" class="form-label">Country of Residence <span class="text-danger">*</span></label>
                          <input id="careerCountry" name="country" type="text" class="form-control" placeholder="e.g., Nigeria" required>
                          <div class="invalid-feedback">Please enter your country.</div>
                        </div>
                      </div>

                      <!-- Step 2 -->
                      <h6 class="fw-semibold border-bottom pb-2 mt-4">Step 2: Professional Profile</h6>
                      <div class="row g-3 mt-2">
                        <div class="col-md-6">
                          <label for="careerExpertise" class="form-label">Area of Expertise <span class="text-danger">*</span></label>
                          <input id="careerExpertise" name="expertise" type="text" class="form-control" placeholder="Process Safety Engineering" required>
                          <div class="invalid-feedback">Please enter your expertise.</div>
                        </div>

                        <div class="col-md-6">
                          <label for="careerExperience" class="form-label">Total Years of Experience <span class="text-danger">*</span></label>
                          <input id="careerExperience" name="experience" type="number" class="form-control" placeholder="e.g., 8" required>
                          <div class="invalid-feedback">Please enter experience in years.</div>
                        </div>

                        <div class="col-12">
                          <label for="careerLinkedIn" class="form-label">LinkedIn Profile URL</label>
                          <input id="careerLinkedIn" name="linkedin" type="url" class="form-control" placeholder="https://linkedin.com/in/yourprofile">
                        </div>
                      </div>

                      <!-- Step 3 -->
                      <h6 class="fw-semibold border-bottom pb-2 mt-4">Step 3: Your Vision</h6>
                      <div class="mt-2">
                        <label for="careerVision" class="form-label">How would your expertise contribute to Horizon Segment's growth? <span class="text-danger">*</span></label>
                        <textarea id="careerVision" name="vision" rows="4" class="form-control" placeholder="Describe how your skills and passion align with our mission..." required></textarea>
                        <div class="invalid-feedback">Please share your vision.</div>
                      </div>

                      <!-- Step 4 -->
                      <h6 class="fw-semibold border-bottom pb-2 mt-4">Step 4: Supporting Documents</h6>
                      <div class="mt-2">
                        <label for="careerCV" class="form-label">Upload Your CV/Resume (PDF, DOCX) <span class="text-danger">*</span></label>
                        <input id="careerCV" name="cv" type="file" class="form-control" accept=".pdf,.doc,.docx" required>
                        <div class="invalid-feedback">Please upload your CV.</div>
                      </div>

                      <div class="text-center mt-4">
                        <button type="submit" class="btn btn-cta px-4">Submit Application</button>
                      </div>
                    </form>