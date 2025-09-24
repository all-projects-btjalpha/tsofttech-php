<?php include ('header.php'); 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['url'])) {
  $url = urldecode($_GET['url']);
}

if (USER::isLoggedIn()) {
?>
  <script type="text/javascript">
    window.location.href = "index.php";
  </script>
<?php
}

?>
<link rel="stylesheet" href="assets/css/account.css">

<style>
    .toggle-password {
        /*position: absolute;*/
    }
</style>


   <!-- Add your site or application content here -->
   <main>

      <!-- account area start  -->
      <div class="register-area pt-120 pb-120">
         <div class="container container-small">
            <div class="row justify-content-center">
               <div class="col-lg-8">
                  <!-- Login Section -->
                  
                  <form action="3" method="post" class="login formSubmit" id="login_form">
                  <div class="signup-form-wrapper">
                      <?php
                    if (isset($_GET['url'])) {
                      // echo $_GET['url'];
                      // exit();
                      echo '<input type="hidden" name="url" value="' . $url . '">';
                    }
                    ?>
                    <input type="hidden" name="logIn" value="logIn">
                     <h1>LOGIN</h1><br>
                     <div class="signup-wrapper">
                        <input type="text" name="logInMobileNumber" id="logInMobileNumber" placeholder="Mobile number" value="" maxlength="10" autocomplete="off" class="form-control checking input_check" readonly onfocus="this.removeAttribute('readonly');">
                        <div class="err_msg " id="logInMobileNumberErrMsg" style="color: red;"></div>
                     </div>
                     <div class="signup-wrapper">
                        <input type="password" name="logInPassword" id="logInPassword" value="" class="form-control checking input_check" placeholder="Password">
                        <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                        <div class="err_msg" id="logInPasswordErrMsg" style="color: red;"></div>
                     </div>
                     <div class="signup-action">
                        <div class="text-center" id="login_formMsg"></div>
                     </div>
                     <div class="sing-buttom mb-20">
                        <button class="sing-btn">Login</button>
                     </div>
                     <div class="registered wrapper">
                        <div class="not-register">
                           <span>Don't Have An Account? </span>
                           <span><a href="javascript:void(0);" class="registerfrm">Register</a></span>
                        </div>
                        <div class="forget-password">
                           <a href="forget-password.php" id="forget">Forgot password?</a>
                        </div>
                     </div>
                  </div>
                  </form>

                  <!-- Register Section -->
                  <div class="account1">
                  <form action="#" class="signup formSubmit" id="registrationForm" method="post" onkeydown="return event.key != 'Enter';">
                    
                          <div class="signup-form-wrapper">
                            <p id="reg_msg" class="alert alert-info" style="display:none;"></p>
                            <?php
                            if (isset($_GET['url'])) {
                              echo '<input type="hidden" name="url" value="' . $url . '">';
                            }
                            ?>
                            <input type="hidden" name="register" value="register">
                            
                     <h1>REGISTER</h1><br>
                     <div class="signup-container">
                        <div class="signup-wrapper">
                           <input type="text" name="firstName" id="firstName" value="" placeholder="First Name" class="form-control checking input_check" autocomplete="off" required>
                           <div class="err_msg" id="firstNameErrMsg" style="color: red;"></div>
                        </div>
                        <div class="signup-wrapper">
                            <input type="text" name="lastName" id="lastName" value="" placeholder="Last Name" class="form-control checking input_check" autocomplete="off" required>
                            <div class="err_msg" id="lastNameErrMsg" style="color: red;"></div>
                        </div>
                     </div>
                     <div class="signup-wrapper">
                         <input type="text" name="mobileNumber" id="mobileNumber" placeholder="Mobile" class="form-control phone" maxlength="10" required>
                         <div class="err_msg" id="mobileNumberErrMsg" style="color: red;"></div>
                     </div>
                     <div class="signup-wrapper">
                        <input type="email" name="emailId" value="" class="form-control" placeholder="Email" id="emailId" autocomplete="off" required>
                        <div class="err_msg" id="emailIdErrMsg" style="color: red;"></div>
                     </div>
                     <div class="signup-wrapper">
                          <input type="password" name="userPassword" value="" placeholder="Enter Password" class="form-control password" id="userPassword" required>
                          <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-passwordtwo"></span>
                          <div class="err_msg" id="userPasswordErrMsg" style="color: red;"></div>
                     </div>
                     <div class="sing-buttom mb-20">
                        <button type="submit" class="sing-btn userRegBtn" name="submit" id="submit">Register</button>
                     </div>
                     <div class="registered wrapper">
                        <div class="already-register">
                           <span>Already registered?</span>
                           <span><a href="javascript:void(0);" class="loginfrm">Login</a></span>
                        </div>
                     </div>
                  </div>
                  </form>
                  </div>
                  
                  <div id="loader"></div>

                  <!-- otp section  -->
                  <div class="otpVerify" style="display:none;">
                      <form method="POST" id="verifyOtpForm" class="otp-form " >
                          <div class="signup-form-wrapper">
                             <h2 class="text-center">Validate OTP</h2>
                             <p class="text-center">OTP has been sent to your email</p>
                             <label class="otp-level">Verify Your Email *</label>
                             
                             <div class="otp-input-wrapper">
                                 <?php
                              if (isset($_GET['url'])) {
                                echo '<input type="hidden" name="url" value="' . $url . '">';
                              }
                              ?>
                                <input type="hidden" name="userInfo" id="userInfo" value="">
                                
                                <input id="codeBox1" class="codeBox" type="text" name="otp[]" maxlength="1" onkeyup="onKeyUpEvent(1, event)" onfocus="onFocusEvent(1)" oninput="this.value=this.value.replace(/[^0-9]/g,'')" />
                                <input id="codeBox2" class="codeBox" type="text" name="otp[]" maxlength="1" onkeyup="onKeyUpEvent(2, event)" onfocus="onFocusEvent(2)" oninput="this.value=this.value.replace(/[^0-9]/g,'')" />
                                <input id="codeBox3" class="codeBox" type="text" name="otp[]" maxlength="1" onkeyup="onKeyUpEvent(3, event)" onfocus="onFocusEvent(3)" oninput="this.value=this.value.replace(/[^0-9]/g,'')" />
                                <input id="codeBox4" class="codeBox" type="text" name="otp[]" maxlength="1" onkeyup="onKeyUpEvent(4, event)" onfocus="onFocusEvent(4)" oninput="this.value=this.value.replace(/[^0-9]/g,'')" />

                              
                             </div>
                             <div class="otp-verify">
                                <button type="submit" class="verify-btn" id="otpsubmit" name="submit">Verify</button>
                         
                             </div>
                             
                             <div class="text-center" id="verifyOtpFormMsg"><span></span></div>
                             <div><span id="timer"></span></div>
                             
                          </div>
                      </form>
                  </div>

         </div>
      </div>
   </div>
</div>

      <!-- register area end  -->

   </main>

  <?php include ('includes/footer.php'); ?>
  <!-- OTP area start-->
 

<script>
  function getCodeBoxElement(index) {
    return document.getElementById('codeBox' + index);
  }

  function onKeyUpEvent(index, event) {
    const eventCode = event.which || event.keyCode;
    if (getCodeBoxElement(index).value.length === 1) {
      if (index !== 4) {
        getCodeBoxElement(index + 1).focus();
      } else {
        getCodeBoxElement(index).blur();
        // Submit code
        console.log('submit code ');
      }
    }
    if (eventCode === 8 && index !== 1) {
      getCodeBoxElement(index - 1).focus();
    }
  }

  function onFocusEvent(index) {
    for (item = 1; item < index; item++) {
      const currentElement = getCodeBoxElement(item);
      if (!currentElement.value) {
        currentElement.focus();
        break;
      }
    }
  }
</script>

<script type="text/javascript">
  $(".toggle-password").click(function() {

    $(this).toggleClass("fa-eye fa-eye-slash");
    var input = $($(this).attr("toggle"));
    var x = document.getElementById("logInPassword");
    if (x.type === "password") {
      x.type = "text";
    } else {
      x.type = "password";
    }
  });

  $(".toggle-passwordtwo").click(function() {

    $(this).toggleClass("fa-eye fa-eye-slash");
    var input = $($(this).attr("toggle"));
    var x = document.getElementById("userPassword");
    if (x.type === "password") {
      x.type = "text";
    } else {
      x.type = "password";
    }
  });
</script>
<script>
  $(document).ready(function() {
    $("#registrationForm").hide();
    $(document).on("click", ".registerfrm", function() {
      $("#registrationForm").show();
      $("#login_form").hide();
    });
    $(document).on("click", ".loginfrm", function() {
      $("#login_form").show();
      $("#registrationForm").hide();
    });
  });
</script>