<?php include 'header.php' ?>


<div class="register-area pt-120 pb-120">
    <div class="container container-small">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div id="forgot-password-section" class="forgot-password-wrapper">
                    <h1>FORGOT PASSWORD</h1><br>
                    <div class="forgot-password-container">
                    <div class="signup-wrapper">
                        <input type="text" placeholder="Enter your registered email">
                     </div>
                    </div>
                    <div class="forgot-verify">
                        <button class="verify-btn" id="verify-otp">Verify</button>
                     </div>
                    <div class="back-to-login wrapper">
                    <div class="already-register">
                        <span>Remembered your password?</span>
                        <span><a href="./account.php" id="login">Login</a></span>
                    </div>
                    </div>
                </div>

                <!-- otp section  -->
                  <div id="otp-section2" class="signup-form-wrapper" style="display: none;">
                     <h2 class="text-center">Validate OTP</h2>
                     <p class="text-center">OTP has been sent to your email</p>
                     <label class="otp-level">Verify Your Email *</label>
                     <div class="otp-input-wrapper">
                        <input type="text" maxlength="1">
                        <input type="text" maxlength="1">
                        <input type="text" maxlength="1">
                        <input type="text" maxlength="1">
                     </div>
                     <div class="otp-verify">
                        <button class="verify-btn">Verify</button>
                     </div>
                     <div class="otp">
                           <span><a href="#" id="show-login">RESEND OTP</a></span>
                     </div>
                  </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php' ?>