<?php include ('header.php'); 

unset($_SESSION["checkf_data"]);
//check is logged in
if (!USER::isLoggedIn()) { ?>
<script type="text/javascript">
window.location.href = "index.php";
</script>
<?php }
$dashboard = new Dashboard($con);
$userInfo = $dashboard->getUserDetail();

// $userInfo = $dashboard->getData('countries','country_code,country_name');
// echo '<pre>';
// print_r($userInfo);:
// exit();
$loginid = $_SESSION['loginid'];

?>


<main>
        <div class="d-block d-md-flex align-items-start">
            <div class="col-12 col-md-12 col-lg-2 pt-30 pb-30" style="padding:10px; padding-top:30px;">
                <div class="nav flex-column nav-pills " id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link active navlink-hover" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true">Dashboard</button>
                    <button class="nav-link navlink-hover" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false">Change Password</button>
                    <button class="nav-link navlink-hover" id="v-pills-messages-tab" data-bs-toggle="pill" data-bs-target="#v-pills-messages" type="button" role="tab" aria-controls="v-pills-messages" aria-selected="false">My Orders</button>
                    <a class="nav-link navlink-hover" style="text-align:center" id="v-pills-settings-tab" href="logout.php" type="button" role="tab" aria-controls="v-pills-settings" aria-selected="false">Logout</a>
                </div>
            </div>
            <div class="col-12 col-md-12 col-lg-10 pt-30 pb-30" style="background-color:#f2f2f2">
                <div class="tab-content" id="v-pills-tabContent">
                    <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                        <div style="width:80%; margin:auto;">
                            <div class="dash-box">
                                <div class="box">
                                    <div class="dashcontent"><p>All Orders</p> <button id="v-pills-messages-tab2" data-bs-toggle="pill" data-bs-target="#v-pills-messages" type="button" role="tab" aria-controls="v-pills-messages" aria-selected="false">Click</button></div>
                                    <div class="dashpic"><img src="assets/img/orders.png"></div>
                                </div>
                                <div class="box">
                                    <div class="cp"><p>Change Password</p> <button id="v-pills-profile-tab2" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false">Click</button></div>
                                    <div class="dashpic"><img src="assets/img/change_password.png"></div>
                                </div>
                            </div>
                            <div class="row cart-area pb-30" style="margin-top:50px;">
                                
                                <div class="table-content table-responsive">
                                    <table class="table">
                                            <thead>
                                            <tr>
                                                <th class="product-thumbnail">Images</th>
                                                <th class="cart-product-name">Product</th>
                                                <th class="product-price">Unit Price</th>
                                                <th class="product-quantity">Quantity</th>
                                                <th class="product-subtotal">Total</th>
                                                <th class="product-remove">Remove</th>
                                            </tr>
                                            </thead> 
                                            <tbody>
                                            <tr>
                                                <td class="product-thumbnail"><a href="shop-details.html"><img
                                                        src="assets/img/shirt/3/1.jpg" alt="img"></a></td>
                                                <td class="product-name"><a href="shop-details.html">Felted Shirt for Man</a></td>
                                                <td class="product-price"><span class="amount">₹24.00</span></td>
                                                <td class="product-quantity text-center">
                                                    <div class="product-quantity mt-10 mb-10">
                                                        <div class="product-quantity-form">
                                                        <form action="#">
                                                            <input class="cart-input" type="text" value="1">
                                                        </form>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="product-subtotal"><span class="amount">₹24.00</span></td>
                                                <td class="dash-view"><a href="#">View</a></td>
                                            </tr>
                                            <tr>
                                                <td class="product-thumbnail"><a href="shop-details.html"><img
                                                        src="assets/img/pant/1/4.jpg" alt="img"></a></td>
                                                <td class="product-name"><a href="shop-details.html">Denim Jeans Pant</a>
                                                </td>
                                                <td class="product-price"><span class="amount">₹12.00</span></td>
                                                <td class="product-quantity text-center">
                                                    <div class="product-quantity mt-10 mb-10">
                                                        <div class="product-quantity-form">
                                                        <form action="#">
                                                            <input class="cart-input" type="text" value="1">
                                                        </form>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="product-subtotal"><span class="amount">₹12.00</span></td>
                                                <td class="dash-view"><a href="#">View</a></td>
                                            </tr>
                                            <tr>
                                                <td class="product-thumbnail"><a href="shop-details.html"><img
                                                        src="assets/img/jacket/2/2.jpg" alt="img"></a></td>
                                                <td class="product-name"><a href="shop-details.html">Denim Official Jacket</a></td>
                                                <td class="product-price"><span class="amount">₹42.00</span></td>
                                                <td class="product-quantity text-center">
                                                    <div class="product-quantity mt-10 mb-10">
                                                        <div class="product-quantity-form">
                                                        <form action="#">
                                                            <input class="cart-input" type="text" value="1">
                                                        </form>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="product-subtotal"><span class="amount">₹42.00</span></td>
                                                <td class="dash-view"><a href="#">View</a></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                        <div class="col-xl-5 dash-changepass">
                            <div class="signup-form-wrapper">
                                <h1>Change Password</h1><br>
                                <div class="signup-wrapper">
                                    <input type="password" id="old-password" placeholder="Old Password">
                                </div>
                                <div class="signup-wrapper">
                                    <input type="password" id="new-password" placeholder="New Password">
                                </div>
                                <div class="signup-wrapper">
                                    <input type="password" id="confirm-password" placeholder="Confirm New Password">
                                </div>
                                <div class="sing-buttom ">
                                    <button class="sing-btn" onclick="validateForm()">Submit</button>
                                </div>
                                <p id="error-message" style="color: red;"></p>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">
                        <div class="dash-myorders">
                            <h1>My Orders</h1>
                            <div class="row cart-area" style="margin-top:50px;">
                                <div class="table-content table-responsive">
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th class="product-thumbnail">Images</th>
                                            <th class="cart-product-name">Product</th>
                                            <th class="product-price">Unit Price</th>
                                            <th class="product-quantity">Quantity</th>
                                            <th class="product-subtotal">Total</th>
                                            <th class="product-remove">Remove</th>
                                        </tr>
                                        </thead> 
                                        <tbody>
                                        <tr>
                                            <td class="product-thumbnail"><a href="shop-details.html"><img
                                                    src="assets/img/shirt/3/1.jpg" alt="img"></a></td>
                                            <td class="product-name"><a href="shop-details.html">Felted Shirt for Man</a></td>
                                            <td class="product-price"><span class="amount">₹24.00</span></td>
                                            <td class="product-quantity text-center">
                                                <div class="product-quantity mt-10 mb-10">
                                                    <div class="product-quantity-form">
                                                    <form action="#">
                                                        <input class="cart-input" type="text" value="1">
                                                    </form>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="product-subtotal"><span class="amount">₹24.00</span></td>
                                            <td class="dash-view"><a href="#">View</a></td>
                                        </tr>
                                        <tr>
                                            <td class="product-thumbnail"><a href="shop-details.html"><img
                                                    src="assets/img/pant/1/4.jpg" alt="img"></a></td>
                                            <td class="product-name"><a href="shop-details.html">Denim Jeans Pant</a>
                                            </td>
                                            <td class="product-price"><span class="amount">₹12.00</span></td>
                                            <td class="product-quantity text-center">
                                                <div class="product-quantity mt-10 mb-10">
                                                    <div class="product-quantity-form">
                                                    <form action="#">
                                                        <input class="cart-input" type="text" value="1">
                                                    </form>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="product-subtotal"><span class="amount">₹12.00</span></td>
                                            <td class="dash-view"><a href="#">View</a></td>
                                        </tr>
                                        <tr>
                                            <td class="product-thumbnail"><a href="shop-details.html"><img
                                                    src="assets/img/jacket/2/2.jpg" alt="img"></a></td>
                                            <td class="product-name"><a href="shop-details.html">Denim Official Jacket</a></td>
                                            <td class="product-price"><span class="amount">₹42.00</span></td>
                                            <td class="product-quantity text-center">
                                                <div class="product-quantity mt-10 mb-10">
                                                    <div class="product-quantity-form">
                                                    <form action="#">
                                                        <input class="cart-input" type="text" value="1">
                                                    </form>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="product-subtotal"><span class="amount">₹42.00</span></td>
                                            <td class="dash-view"><a href="#">View</a></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</main>

<script>
    
    document.addEventListener("DOMContentLoaded", function () {
    let mainContentButton = document.getElementById("v-pills-messages-tab2");
    let sidebarTab = document.getElementById("v-pills-messages-tab");
    let mainContentButton2 = document.getElementById("v-pills-profile-tab2");
    let sidebarTab2 = document.getElementById("v-pills-profile-tab");

    if (mainContentButton && sidebarTab) {
        mainContentButton.addEventListener("click", function () {
            sidebarTab.click(); // Sidebar tab ko programmatically trigger karo
        });
    }
    if (mainContentButton2 && sidebarTab2) {
        mainContentButton2.addEventListener("click", function () {
            sidebarTab2.click(); // Sidebar tab ko programmatically trigger karo
        });
    }
});

    
    function validateForm() {
        const newPassword = document.getElementById("new-password").value;
        const confirmPassword = document.getElementById("confirm-password").value;
        const errorMessage = document.getElementById("error-message");

        errorMessage.textContent = "";

        const passwordPattern = /^(?=.*[a-zA-Z])(?=.*\d).{8,}$/;

        if (!passwordPattern.test(newPassword)) {
            errorMessage.textContent = "Password must be at least 8 characters long and alphanumeric.";
            return false;
        }

        if (newPassword !== confirmPassword) {
            errorMessage.textContent = "Passwords do not match.";
            return false;
        }

        alert("Password changed successfully!");
        return true;
    }
</script>

<?php include 'includes/footer.php' ?>
