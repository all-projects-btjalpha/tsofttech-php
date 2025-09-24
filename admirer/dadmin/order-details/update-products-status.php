<?php
include "../web-structure/common_helper/core_query.php";
?>
<!-- Card Start -->
<div id="snackbar"></div>
<div class="card">
    <div class="card-header">
        <h5 class="h5">
            <button class="btn btn-link collapse-icon" data-toggle="collapse" data-target="#collapse05" style="color: #725d93;">Update Products Status</button>
        </h5>
    </div>

    <div id="collapse05" class="collapse show" data-parent="#accordion01">
        <div class="card-body">
            <?php
            //include('../web-structure/web-structure-home/HomePage.php');
            // echo '<a href="product-detail.php?'.$homePage->generateToken(40).'='.$homePage->generateToken(40).'&'.$homePage->generateToken(40).'='.$homePage->generateToken(40).'" > '.$product_name.'</a>';

            $sel = mysqli_query($conn, "SELECT * FROM `order_details` WHERE order_id='$order_id'");

            $sr = 1;
            while ($order_data = mysqli_fetch_array($sel)) {
                $product_id = $order_data['productid'];
                $tracking_id = $order_data['tracking_id'];
                $product_query = mysqli_query($conn, "SELECT * FROM `products` WHERE id=$product_id");
                $product_data = mysqli_fetch_array($product_query);
                $status_query3 = mysqli_query($conn, "SELECT * FROM `order_status` WHERE `tracking_id`='$tracking_id' ORDER BY id DESC");

                $colorName = "";

                if (!empty($product_data['class0'])) {
                    $colorName .= "(" . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $product_data['class0']))['symbol'] . ')';
                }
                if (!empty($product_data['class1'])) {
                    $colorName .= " (" . $product_data['class1'] . ')';
                }
                if ($product_data['class2'] != '')
                    $colorName .= ' (' . $product_data['class2'] . ')';



            ?>
                <div class="card">
                    <div class="card-header">
                        <h5 class="h5">
                            <button class="btn btn-link collapse-icon" data-toggle="collapse" data-target="#demo<?php echo $sr; ?>" style="color: ; font-size: 13px;">(<?php echo $sr; ?>)&nbsp;<?php echo $product_data['product_name'] . ' ' . $colorName . "&emsp;";
                                                                                                                                                                                                if (mysqli_num_rows($status_query3) > 0) {
                                                                                                                                                                                                    $status_data3 = mysqli_fetch_array($status_query3);
                                                                                                                                                                                                    if ($status_data3['tracking_status'] == "Cancelled") {
                                                                                                                                                                                                        echo "<span style='color: red;'>" . $status_data3['tracking_status'] . "</span>";
                                                                                                                                                                                                    } else {

                                                                                                                                                                                                        echo "<span style='color: green;'>" . $status_data3['tracking_status'] . "</span>";
                                                                                                                                                                                                    }
                                                                                                                                                                                                } else {
                                                                                                                                                                                                    echo "<span style='color: #007bff;'>Pending</span>";
                                                                                                                                                                                                }
                                                                                                                                                                                                ?>

                            </button>
                        </h5>
                    </div>
                    <div id="demo<?php echo $sr; ?>" class="collapse">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-2">Status History : </div>
                                <div class="col-md-10">
                                    <?php
                                    $status_query = mysqli_query($conn, "SELECT * FROM `order_status` WHERE tracking_id='$tracking_id'");
                                    if (mysqli_num_rows($status_query) > 0) {
                                        while ($status_data = mysqli_fetch_array($status_query)) {
                                    ?>
                                            <ul>
                                                <li <?php if ($status_data['tracking_status'] == "Cancelled") { ?> style="color: #ff4040;" <?php } else { ?> style="color: #20c997;" <?php } ?>><?php echo $status_data['tracking_status']; ?> <p style="color: green; display: inline;">(<?php echo $status_data['date']; ?>&nbsp;<?php echo $status_data['time']; ?>)</p>
                                                    <?php
                                                    if ($status_data['tracking_status'] == "Cancelled") {
                                                        echo "<br>By : " . $status_data['by'];
                                                        echo "<br>Reason : " . $status_data['reason'];
                                                    } ?>
                                                </li>
                                            </ul>

                                        <?php


                                        }
                                    } else {
                                        ?>
                                        <p style="color: #007bff;">Pending</p>
                                    <?php
                                    }

                                    ?>
                                </div>
                            </div>
                            <br>
                            <?php
                            $status_query = mysqli_query($conn, "SELECT * FROM `order_status` WHERE tracking_id='$tracking_id' ORDER BY id DESC");
                            $status_data = mysqli_fetch_array($status_query);
                            if ($status_data['tracking_status'] == 'Cancelled' || $status_data['tracking_status'] == 'Delivered') {
                            } else {
                            ?>
                                <div class="row">
                                    <div class="col-md-2">Products Status</div>
                                    <div class="col-md-10">

                                        <!-- Updating Product Status-->
                                        <form method="post" action="">
                                            <div class="form-group row">
                                                <div class="col-md-10">
                                                    <select class="form-control" name="status" onchange="updateshow<?php echo $sr; ?>()" id="updatebox<?php echo $sr; ?>" required>
                                                        <?php

                                                        if ($status_data == '') { ?>
                                                            <option value="">---select status---</option>

                                                            <option value="Ordered and Approved" <?php if ($status_data['tracking_status'] == 'Ordered and Approved') { ?> selected <?php } ?>>Ordered and Approved</option>


                                                            <option value="Cancelled">Cancelled</option>

                                                        <?php } else {

                                                        ?>
                                                            <option value="">---select status---</option>
                                                            <?php

                                                            if ($status_data['tracking_status'] == 'Ordered and Approved') { ?>
                                                                <option value="Your Order has been placed" <?php if ($status_data['tracking_status'] == 'Your Order has been placed') { ?> selected <?php } ?>>Your Order has been placed</option>
                                                                <option value="Seller has processed your Order" <?php if ($status_data['tracking_status'] == 'Seller has processed your Order') { ?> selected <?php } ?>>Seller has processed your Order</option>
                                                                <option value="Packed" <?php if ($status_data['tracking_status'] == 'Packed') { ?> selected <?php } ?>>Packed</option>
                                                                <option value="Your item has been picked up by courier partner" <?php if ($status_data['tracking_status'] == 'Your item has been picked up by courier partner') { ?> selected <?php } ?>>Your item has been picked up by courier partner</option>

                                                                <option value="Your item has been received in the hub nearest to you" <?php if ($status_data['tracking_status'] == 'Your item has been received in the hub nearest to you') { ?> selected <?php } ?>>Your item has been received in the hub nearest to you</option>
                                                                <option value="your item out for delivery" <?php if ($status_data['tracking_status'] == 'your item out for delivery') { ?> selected <?php } ?>>your item out for delivery</option>

                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>

                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'Your Order has been placed') { ?>
                                                                <option value="Seller has processed your Order" <?php if ($status_data['tracking_status'] == 'Seller has processed your Order') { ?> selected <?php } ?>>Seller has processed your Order</option>
                                                                <option value="Packed" <?php if ($status_data['tracking_status'] == 'Packed') { ?> selected <?php } ?>>Packed</option>
                                                                <option value="Your item has been picked up by courier partner" <?php if ($status_data['tracking_status'] == 'Your item has been picked up by courier partner') { ?> selected <?php } ?>>Your item has been picked up by courier partner</option>

                                                                <option value="Your item has been received in the hub nearest to you" <?php if ($status_data['tracking_status'] == 'Your item has been received in the hub nearest to you') { ?> selected <?php } ?>>Your item has been received in the hub nearest to you</option>
                                                                <option value="your item out for delivery" <?php if ($status_data['tracking_status'] == 'your item out for delivery') { ?> selected <?php } ?>>your item out for delivery</option>

                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>
                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'Seller has processed your Order') { ?>
                                                                <option value="Packed" <?php if ($status_data['tracking_status'] == 'Packed') { ?> selected <?php } ?>>Packed</option>
                                                                <option value="Your item has been picked up by courier partner" <?php if ($status_data['tracking_status'] == 'Your item has been picked up by courier partner') { ?> selected <?php } ?>>Your item has been picked up by courier partner</option>

                                                                <option value="Your item has been received in the hub nearest to you" <?php if ($status_data['tracking_status'] == 'Your item has been received in the hub nearest to you') { ?> selected <?php } ?>>Your item has been received in the hub nearest to you</option>
                                                                <option value="your item out for delivery" <?php if ($status_data['tracking_status'] == 'your item out for delivery') { ?> selected <?php } ?>>your item out for delivery</option>

                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>
                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'Packed') { ?>
                                                                <option value="Your item has been picked up by courier partner" <?php if ($status_data['tracking_status'] == 'Your item has been picked up by courier partner') { ?> selected <?php } ?>>Your item has been picked up by courier partner</option>

                                                                <option value="Your item has been received in the hub nearest to you" <?php if ($status_data['tracking_status'] == 'Your item has been received in the hub nearest to you') { ?> selected <?php } ?>>Your item has been received in the hub nearest to you</option>
                                                                <option value="your item out for delivery" <?php if ($status_data['tracking_status'] == 'your item out for delivery') { ?> selected <?php } ?>>your item out for delivery</option>

                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>

                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'Your item has been picked up by courier partner') { ?>
                                                                <option value="Your item has been received in the hub nearest to you" <?php if ($status_data['tracking_status'] == 'Your item has been received in the hub nearest to you') { ?> selected <?php } ?>>Your item has been received in the hub nearest to you</option>
                                                                <option value="your item out for delivery" <?php if ($status_data['tracking_status'] == 'your item out for delivery') { ?> selected <?php } ?>>your item out for delivery</option>

                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>
                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'Your item has been received in the hub nearest to you') { ?>
                                                                <option value="your item out for delivery" <?php if ($status_data['tracking_status'] == 'your item out for delivery') { ?> selected <?php } ?>>your item out for delivery</option>

                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>
                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'your item out for delivery') { ?>
                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>
                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'Delivered') { ?>

                                                        <?php }
                                                        } ?>
                                                    </select>
                                                    <input type="hidden" name="tracking_id" value="<?php echo $tracking_id; ?>">
                                                    <br>
                                                    <div class="form-group" id="update<?php echo $sr; ?>" style="display:none;">

                                                        <textarea class="form-control" name="reason" rows="5" placeholder="Reason For Cancellation"></textarea>

                                                    </div>


                                                    <div class="form-group" id="deliveryDateTime<?php echo $sr; ?>" style="display:none;">

                                                        <input type="date" id="deliveryDate<?php echo $sr; ?>" name="deliveryDate" class="form-control" value="<?= date("Y-m-d"); ?>" required>&nbsp;&nbsp;
                                                        <input type="time" id="deliveryTime<?php echo $sr; ?>" name="deliveryTime" placeholder="Time" class="form-control" value="<?= date("H:i:s"); ?>" autocomplete="off" required><br>

                                                    </div>


                                                    <script>
                                                        function updateshow<?php echo $sr; ?>() {
                                                            var x = document.getElementById("updatebox<?php echo $sr; ?>").value;
                                                            var y = document.getElementById("update<?php echo $sr; ?>");
                                                            var z = document.getElementById("deliveryDateTime<?php echo $sr; ?>");
                                                            var dateImput = document.getElementById("deliveryDate<?php echo $sr; ?>");
                                                            var timeInput = document.getElementById("deliveryTime<?php echo $sr; ?>");

                                                            if (x == "Cancelled") {
                                                                y.style.display = "flex";
                                                            } else {
                                                                y.style.display = "none";
                                                            }
                                                            if (x == "Delivered") {
                                                                z.style.display = "flex";
                                                                dateImput.required = true;
                                                                timeInput.required = true;
                                                            } else {
                                                                z.style.display = "none";
                                                                dateImput.required = false;
                                                                timeInput.required = false;
                                                            }
                                                        }
                                                    </script>
                                                </div>
                                                <div class="col-md-2">
                                                    <button class="btn btn-success" name="order-submit" onclick="return confirm(' Are you sure you want to status update this order ?...');">update</button>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div><?php } ?> <!----else products deliverd-->
                        </div>
                    </div>

                </div>
            <?php $sr++;
            }
            $sel1 = mysqli_query($conn, "SELECT * FROM `combo_order_details` WHERE order_id='$order_id'");


            while ($order_data = mysqli_fetch_array($sel1)) {
                $tracking_id = $order_data['tracking_id'];
                $combo_id = $order_data['combo_id'];
                $status_query3 = mysqli_query($conn, "SELECT * FROM `order_status` WHERE `tracking_id`='$tracking_id' ORDER BY id DESC");
                $combo_qqq = mysqli_query($conn, "SELECT * FROM `combo_products` WHERE `id`='$combo_id'");
                $combo_name = mysqli_fetch_array($combo_qqq);

                $pids = $order_data['combo_productids'];
                $pname = explode(',', $order_data['combo_productname']);

                $image = explode(',', $order_data['combo_productimage']);
                $class0 = explode(',', $order_data['class0']);
                $class1 = explode(',', $order_data['class1']);
                $class2 = explode(',', $order_data['class2']);
                $class3 = explode(',', $order_data['class3']);


                //show Product Image



            ?>


                <div class="card">
                    <div class="card-header">
                        <h5 class="h5">
                            <button class="btn btn-link collapse-icon" data-toggle="collapse" data-target="#demo<?php echo $sr; ?>" style="color: ; font-size: 13px;">(<?php echo $sr; ?>)&nbsp;
                                [<?php echo $combo_name['combo_name']; ?>]&nbsp;<?php
                                                                                foreach ($pname as $val => $v1) {
                                                                                    $colorName = '';
                                                                                    $p_name = "";
                                                                                    if (!empty($class1[$val])) {
                                                                                        $colorName = ", " . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class1[$val]))['symbol'];
                                                                                    }
                                                                                    if (!empty($class0[$val])) {
                                                                                        $colorName = ", " . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class0[$val]))['symbol'];
                                                                                    }
                                                                                    if ($class2[$val] != '')
                                                                                        $colorName .= ', ' . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class2[$val]))['symbol'] . ', ' . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class0[$val]))['symbol'];


                                                                                    echo $p_name = ($v1 . $colorName) . ' ,';
                                                                                }
                                                                                echo "&emsp;";
                                                                                if (mysqli_num_rows($status_query3) > 0) {
                                                                                    $status_data3 = mysqli_fetch_array($status_query3);
                                                                                    if ($status_data3['tracking_status'] == "Cancelled") {
                                                                                        echo "<span style='color: red;'>" . $status_data3['tracking_status'] . "</span>";
                                                                                    } else {

                                                                                        echo "<span style='color: green;'>" . $status_data3['tracking_status'] . "</span>";
                                                                                    }
                                                                                } else {
                                                                                    echo "<span style='color: #007bff;'>Pending</span>";
                                                                                }
                                                                                ?>

                            </button>
                        </h5>
                    </div>
                    <div id="demo<?php echo $sr; ?>" class="collapse">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-2">Status History : </div>
                                <div class="col-md-10">
                                    <?php
                                    $status_query = mysqli_query($conn, "SELECT * FROM `order_status` WHERE tracking_id='$tracking_id' group by tracking_status order by id asc");
                                    if (mysqli_num_rows($status_query) > 0) {
                                        while ($status_data = mysqli_fetch_array($status_query)) { ?>
                                            <ul>
                                                <li <?php if ($status_data['tracking_status'] == "Cancelled") { ?> style="color: #ff4040;" <?php } else { ?> style="color: #20c997;" <?php } ?>>
                                                    <?php echo $status_data['tracking_status']; ?> <p style="color: green; display: inline;">
                                                        (<?php echo $status_data['date']; ?>&nbsp;<?php echo $status_data['time']; ?>)
                                                    </p>
                                                    <?php
                                                    if ($status_data['tracking_status'] == "Cancelled") {
                                                        echo "<br>By : " . $status_data['by'];
                                                        echo "<br>Reason : " . $status_data['reason'];
                                                    } ?>
                                                </li>
                                            </ul>

                                        <?php


                                        }
                                    } else {
                                        ?>
                                        <p style="color: #007bff;">Pending</p>
                                    <?php
                                    }

                                    ?>
                                </div>
                            </div>
                            <br>
                            <?php
                            $status_query = mysqli_query($conn, "SELECT * FROM `order_status` WHERE tracking_id='$tracking_id' ORDER BY id DESC");
                            $status_data = mysqli_fetch_array($status_query);
                            if ($status_data['tracking_status'] == 'Cancelled' || $status_data['tracking_status'] == 'Delivered') {
                            } else {
                            ?>
                                <div class="row">
                                    <div class="col-md-2">Products Status</div>
                                    <div class="col-md-10">
                                        <form method="post" action="">
                                            <div class="form-group row">
                                                <div class="col-md-10">
                                                    <select class="form-control" name="status" onchange="updateshow<?php echo $sr; ?>()" id="updatebox<?php echo $sr; ?>" required>
                                                        <?php

                                                        if ($status_data == '') { ?>
                                                            <option value="">---select status---</option>

                                                            <option value="Ordered and Approved" <?php if ($status_data['tracking_status'] == 'Ordered and Approved') { ?> selected <?php } ?>>Ordered and Approved</option>


                                                            <option value="Cancelled">Cancelled</option>

                                                        <?php } else {

                                                        ?>
                                                            <option value="">---select status---</option>
                                                            <?php

                                                            if ($status_data['tracking_status'] == 'Ordered and Approved') { ?>
                                                                <option value="Your Order has been placed" <?php if ($status_data['tracking_status'] == 'Your Order has been placed') { ?> selected <?php } ?>>Your Order has been placed</option>
                                                                <option value="Seller has processed your Order" <?php if ($status_data['tracking_status'] == 'Seller has processed your Order') { ?> selected <?php } ?>>Seller has processed your Order</option>
                                                                <option value="Packed" <?php if ($status_data['tracking_status'] == 'Packed') { ?> selected <?php } ?>>Packed</option>
                                                                <option value="Your item has been picked up by courier partner" <?php if ($status_data['tracking_status'] == 'Your item has been picked up by courier partner') { ?> selected <?php } ?>>Your item has been picked up by courier partner
                                                                </option>

                                                                <option value="Your item has been received in the hub nearest to you" <?php if ($status_data['tracking_status'] == 'Your item has been received in the hub nearest to you') { ?> selected <?php } ?>>Your item has been received in the hub nearest to
                                                                    you</option>
                                                                <option value="your item out for delivery" <?php if ($status_data['tracking_status'] == 'your item out for delivery') { ?> selected <?php } ?>>your item out for delivery</option>

                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>

                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'Your Order has been placed') { ?>
                                                                <option value="Seller has processed your Order" <?php if ($status_data['tracking_status'] == 'Seller has processed your Order') { ?> selected <?php } ?>>Seller has processed your Order</option>
                                                                <option value="Packed" <?php if ($status_data['tracking_status'] == 'Packed') { ?> selected <?php } ?>>Packed</option>
                                                                <option value="Your item has been picked up by courier partner" <?php if ($status_data['tracking_status'] == 'Your item has been picked up by courier partner') { ?> selected <?php } ?>>Your item has been picked up by courier partner
                                                                </option>

                                                                <option value="Your item has been received in the hub nearest to you" <?php if ($status_data['tracking_status'] == 'Your item has been received in the hub nearest to you') { ?> selected <?php } ?>>Your item has been received in the hub nearest to
                                                                    you</option>
                                                                <option value="your item out for delivery" <?php if ($status_data['tracking_status'] == 'your item out for delivery') { ?> selected <?php } ?>>your item out for delivery</option>

                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>
                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'Seller has processed your Order') { ?>
                                                                <option value="Packed" <?php if ($status_data['tracking_status'] == 'Packed') { ?> selected <?php } ?>>Packed</option>
                                                                <option value="Your item has been picked up by courier partner" <?php if ($status_data['tracking_status'] == 'Your item has been picked up by courier partner') { ?> selected <?php } ?>>Your item has been picked up by courier partner
                                                                </option>

                                                                <option value="Your item has been received in the hub nearest to you" <?php if ($status_data['tracking_status'] == 'Your item has been received in the hub nearest to you') { ?> selected <?php } ?>>Your item has been received in the hub nearest to
                                                                    you</option>
                                                                <option value="your item out for delivery" <?php if ($status_data['tracking_status'] == 'your item out for delivery') { ?> selected <?php } ?>>your item out for delivery</option>

                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>
                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'Packed') { ?>
                                                                <option value="Your item has been picked up by courier partner" <?php if ($status_data['tracking_status'] == 'Your item has been picked up by courier partner') { ?> selected <?php } ?>>Your item has been picked up by courier partner
                                                                </option>

                                                                <option value="Your item has been received in the hub nearest to you" <?php if ($status_data['tracking_status'] == 'Your item has been received in the hub nearest to you') { ?> selected <?php } ?>>Your item has been received in the hub nearest to
                                                                    you</option>
                                                                <option value="your item out for delivery" <?php if ($status_data['tracking_status'] == 'your item out for delivery') { ?> selected <?php } ?>>your item out for delivery</option>

                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>

                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'Your item has been picked up by courier partner') { ?>
                                                                <option value="Your item has been received in the hub nearest to you" <?php if ($status_data['tracking_status'] == 'Your item has been received in the hub nearest to you') { ?> selected <?php } ?>>Your item has been received in the hub nearest to
                                                                    you</option>
                                                                <option value="your item out for delivery" <?php if ($status_data['tracking_status'] == 'your item out for delivery') { ?> selected <?php } ?>>your item out for delivery</option>

                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>
                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'Your item has been received in the hub nearest to you') { ?>
                                                                <option value="your item out for delivery" <?php if ($status_data['tracking_status'] == 'your item out for delivery') { ?> selected <?php } ?>>your item out for delivery</option>

                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>
                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'your item out for delivery') { ?>
                                                                <option value="Delivered" <?php if ($status_data['tracking_status'] == 'Delivered') { ?> selected <?php } ?>>Delivered</option>

                                                                <option value="Cancelled">Cancelled</option>
                                                            <?php }
                                                            if ($status_data['tracking_status'] == 'Delivered') { ?>

                                                        <?php }
                                                        } ?>
                                                    </select>
                                                    <input type="hidden" name="tracking_id" value="<?php echo $tracking_id; ?>">
                                                    <br>
                                                    <div class="form-group" id="update<?php echo $sr; ?>" style="display:none;">

                                                        <textarea class="form-control" name="reason" rows="5" placeholder="Reason For Cancellation"></textarea>

                                                    </div>


                                                    <div class="form-group" id="deliveryDateTime<?php echo $sr; ?>" style="display:none;">

                                                        <input type="date" id="deliveryDate<?php echo $sr; ?>" name="deliveryDate" class="form-control" value="<?= date("Y-m-d"); ?>" required>&nbsp;&nbsp;
                                                        <input type="time" id="deliveryTime<?php echo $sr; ?>" name="deliveryTime" placeholder="Time" class="form-control" value="<?= date("H:i:s"); ?>" autocomplete="off" required><br>

                                                    </div>


                                                    <script>
                                                        function updateshow<?php echo $sr; ?>() {
                                                            var x = document.getElementById("updatebox<?php echo $sr; ?>").value;
                                                            var y = document.getElementById("update<?php echo $sr; ?>");
                                                            var z = document.getElementById("deliveryDateTime<?php echo $sr; ?>");
                                                            var dateImput = document.getElementById(
                                                                "deliveryDate<?php echo $sr; ?>");
                                                            var timeInput = document.getElementById(
                                                                "deliveryTime<?php echo $sr; ?>");

                                                            if (x == "Cancelled") {
                                                                y.style.display = "flex";
                                                            } else {
                                                                y.style.display = "none";
                                                            }
                                                            if (x == "Delivered") {
                                                                z.style.display = "flex";
                                                                dateImput.required = true;
                                                                timeInput.required = true;
                                                            } else {
                                                                z.style.display = "none";
                                                                dateImput.required = false;
                                                                timeInput.required = false;
                                                            }
                                                        }
                                                    </script>
                                                </div>
                                                <div class="col-md-2">
                                                    <button class="btn btn-success" name="order-submit" onclick="return confirm(' Are you sure you want to status update this order ?...');">update</button>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div><?php } ?>
                            <!----else products deliverd-->
                        </div>
                    </div>

                </div>
            <?php $sr++;
            }
            //----while loop end--- 
            ?>



            <?php

            //////// Create Invoice ////////
            function gnerateInvoiceNo()
            {
                $sel_query = mysqli_query($conn, "SELECT * FROM `invoice_generate` order by id desc");
                if (mysqli_num_rows($sel_query) > 0) {
                    $vaar = mysqli_fetch_assoc($sel_query);
                    return $vaar['invoice_no'] + 1;
                } else {
                    return 10000;
                }
            }
            //////// Create Invoice ///////
            ///////// Generate Token /////////
            function generateToken($length)
            {
                $str = '1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZabcefghijklmnopqrstuvwxyz';
                $token = substr(str_shuffle($str), 0, $length);
                return $token;
            }

            ///////// Generate Token /////////

            if (isset($_POST['order-submit'])) {

                $status = $_POST['status'];
                $reason = $_POST['reason'];

                if (isset($_POST['deliveryDate'])) {
                    $deliveryDate = $_POST['deliveryDate'];
                } else {
                    $deliveryDate = "";
                }
                if (isset($_POST['deliveryTime'])) {
                    $deliveryTime = $_POST['deliveryTime'];
                } else {
                    $deliveryTime = "";
                }

                $tracking_id = $_POST['tracking_id'];
                if ($_POST['status'] == 'Cancelled') {
                    $by = "admin";
                } else {
                    $by = " ";
                }
                $allPr = mysqli_query($conn, "select * from order_details where order_id = '" . $order_id . "' ");
                while ($pr = mysqli_fetch_assoc($allPr)) {
                    $tr_id = $pr['tracking_id'];
                    if ($tracking_id == $tr_id) {

                        $query = "INSERT INTO `order_status` (`user_id`,`order_tbl_id`,`order_id`,`tracking_id`, `tracking_status`,`by`,`reason`,`date`,`time`,`delivery_date`,`delivery_time`) VALUES ('$userid','$order_tbl_id','$order_id','$tr_id','$status','$by','$reason','$date','$time','$deliveryDate','$deliveryTime')";

                        $checkIfExist = mysqli_num_rows(mysqli_query($conn, 'select * from order_satus where user_id = "' . $userid . '" and order_id = "' . $order_id . '" and tracking_id ="' . $tr_id . '" and tracking_status = "' . $status . '"'));
                        if (!$checkIfExist) {
                            $insert = mysqli_query($conn, $query);
                        }
                    }
                }
                
                $allPr1 = mysqli_query($conn, "select * from combo_order_details where order_id = '" . $order_id . "' ");
                while ($pr2 = mysqli_fetch_assoc($allPr1)) {
                    $tr_id2 = $pr2['tracking_id'];
                    if ($tracking_id == $tr_id2) {
                        $query = "INSERT INTO `order_status` (`user_id`,`order_tbl_id`,`order_id`,`tracking_id`, `tracking_status`,`by`,`reason`,`date`,`time`,`delivery_date`,`delivery_time`) VALUES ('$userid','$order_tbl_id','$order_id','$tr_id','$status','$by','$reason','$date','$time','$deliveryDate','$deliveryTime')";

                        $checkIfExist = mysqli_num_rows(mysqli_query($conn, 'select * from order_satus where user_id = "' . $userid . '" and order_id = "' . $order_id . '" and tracking_id ="' . $tr_id . '" and tracking_status = "' . $status . '"'));
                        if (!$checkIfExist) {
                            $insert = mysqli_query($conn, $query);
                        }
                    }
                }
                $order_query = "SELECT * FROM order_tbl WHERE order_id = '$order_id'";
                $oeder_run = mysqli_query($conn, $order_query);
                $order_get = mysqli_fetch_array($oeder_run);
                $shipping = $order_get['shipping'];
                $orderprice = $order_get['orderprice'];
                $order_date  = $order_get['date'];
                $payment_mode  = $order_get['payment_mode'];


                $userid = $order_get['userid'];
                if ($_POST['status'] == 'Cancelled') {
                    $query = mysqli_query($conn, "SELECT * FROM order_details WHERE order_id='" . $order_tbl_id . "'");

                    $st = $c = 0;
                    if (mysqli_num_rows($query) > 0) {
                        while ($q = mysqli_fetch_array($query)) {
                            $c++;
                            $q1 = mysqli_query($conn, "SELECT * FROM order_status WHERE tracking_id='" . $q['tracking_id'] . "' AND tracking_status='Cancelled' AND order_id='" . $order_tbl_id . "'");
                            if (mysqli_num_rows($q1) > 0) {
                                $st++;
                            }
                        }
                    }
                    $query23 = mysqli_query($conn, "SELECT * FROM combo_order_details WHERE order_id='" . $order_tbl_id . "'");


                    if (mysqli_num_rows($query23) > 0) {
                        while ($q = mysqli_fetch_array($query23)) {
                            $c++;
                            $q1 = mysqli_query($conn, "SELECT * FROM order_status WHERE tracking_id='" . $q['tracking_id'] . "' AND tracking_status='Cancelled' AND order_id='" . $order_tbl_id . "'");
                            if (mysqli_num_rows($q1) > 0) {
                                $st++;
                            }
                        }
                    }

                    if ($c == $st) {
                        mysqli_query($conn, "UPDATE order_tbl SET order_status='Cancelled' WHERE order_id='" . $order_tbl_id . "'");
                        // require('../ajax/cancelShipment.php');
                    }
                }
                $user_query = "SELECT * FROM user WHERE id ='$userid'";
                $run_query = mysqli_query($conn, $user_query);
                $user_gat = mysqli_fetch_array($run_query);
                $username = $user_gat['firstname'] . ' ' . $user_gat['lastname'];
                $usermobile = $user_gat['mobile'];
                $email = $user_gat['email'];

                $orderdet_query = "SELECT * FROM order_details WHERE order_id = '$order_id'";
                $oederset_run = mysqli_query($conn, $orderdet_query);
                $orderdet_query1 = "SELECT co.*,c.combo_name,c.image FROM combo_order_details co,combo_products c WHERE c.id=co.combo_id AND co.order_id='$order_id'";
                $oederset_run1 = mysqli_query($conn, $orderdet_query1);

                if (!empty($status)) {
                    if ($status == "Delivered") {
                        $product = "";
                        while ($orderdet_get = mysqli_fetch_array($oederset_run)) {

                            $shipPrice = mysqli_fetch_assoc(mysqli_query($conn, 'select * from `order_tbl` where `order_id` = "' . $orderdet_get['order_id'] . '"'))['shipping'];

                            $productid = $orderdet_get['productid'];
                            $quantity = $orderdet_get['quantity'];
                            $price_with_qty  = $orderdet_get['price'] + $orderdet_get['gst'];
                            $prod_qry = "SELECT * FROM `products` where id = '$productid' ";
                            $prod_run =  mysqli_query($conn, $prod_qry);
                            $get_datae = mysqli_fetch_array($prod_run);
                            $imid = $get_datae['product_code'];

                            $img_query = "select * from image where p_id='" . $imid . "' and status='Active' order by set_seq asc";
                            $run_img  = mysqli_query($conn, $img_query);
                            $get_img = mysqli_fetch_array($run_img);
                            $link = '/asset/image/product/' . $get_img['image'];

                            $colorName = "";

                            if ($get_datae['class0'] != '') {
                                $colorName .= "(" . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $get_datae['class0']))['symbol'] . ')';
                            }
                            if ($get_datae['class1'] != '') {
                                $colorName .= " (" . $get_datae['class1'] . ')';
                            }

                            if ($get_datae['class2'] != '') {
                                $colorName .= ' (' . $get_datae['class2'] . ')';
                            }


                            if ($get_datae['class3'] != '') {
                                $colorName .= ' (' . $get_datae['class3'] . ')';
                            }

                            $product .= '
                       
                        <tr align="center" class="order-mail" style="text-align:center;border-collapse:collapse;outline: 1px solid #bfbbbb;">
                            <td style=" padding:10px 5px;border-right: 1px solid #000"><img src="' . BASE_URL . $link . '" style="width:100px"></td>
                            <td style="padding-left: 10px">' . $get_datae['product_name'] . $colorName . '</td>
                            <td style=" padding:5px;text-align: center;border-right: 1px solid #000">' . $quantity . '</td>
                            <td style="padding:5px;"> ' . $price_with_qty . '</td>
                        </tr>';
                        }
                        while ($orderdet_get1 = mysqli_fetch_array($oederset_run1)) {
                            $quantity = $orderdet_get1['quantity'];
                            $price_with_qty  = $orderdet_get1['price'];
                            $pids = $orderdet_get1['combo_productids'];
                            $pname = explode(',', $orderdet_get1['combo_productname']);

                            $image = explode(',', $orderdet_get1['combo_productimage']);
                            $class0 = explode(',', $orderdet_get1['class0']);
                            $class1 = explode(',', $orderdet_get1['class1']);
                            $class2 = explode(',', $orderdet_get1['class2']);
                            $class3 = explode(',', $orderdet_get1['class3']);


                            //show Product Image

                            $p_name = "";
                            foreach ($pname as $val => $v1) {
                                $colorName = '';

                                if (!empty($class1[$val])) {
                                    $colorName = ", " . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class1[$val]))['symbol'];
                                }
                                if (!empty($class0[$val])) {
                                    $colorName = ", " . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class0[$val]))['symbol'];
                                }


                                if ($class2[$val] != '')
                                    $colorName .= ', ' . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class2[$val]))['symbol'] . ', ' . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class0[$val]))['symbol'];


                                $p_name = $p_name . ($v1 . $colorName) . " ,";
                            }
                            $link = 'https://micodetest.com/gogoshoppers/asset/image/combo/' . $orderdet_get1['image'];

                            $product .= '
                                                   <tr align="center" class="order-mail" style="text-align:center;border-collapse:collapse;outline: 1px solid #bfbbbb;">
                                                       <td style="padding: 10px 5px; border-right: 1px solid #000;"><img src="' . $link . '" style="width: 50px;"></td>
                                                       <td style="padding-left: 10px;">' . $orderdet_get1['combo_name'] . '(' . $p_name . ')' . '</td>
                                                       <td style=" padding:5px;text-align: center;border-right: 1px solid #000">' . $quantity . '</td>
                                                       <td style="padding:5px;"> ' . $price_with_qty . '</td>
                                                   </tr>';
                        }



                        // $deliverdstatus = $deliverdstatus.$product.$header;
                        // plmail($email,"Order Delivered",$deliverdstatus);



                        ////////////////////// feedback

                        $orderdet_query = "SELECT * FROM order_details WHERE order_id = '$order_id'";
                        $oederset_run = mysqli_query($conn, $orderdet_query);


                        $orderdet_get = mysqli_fetch_array($oederset_run);

                        $productid = $orderdet_get['productid'];
                        $quantity = $orderdet_get['quantity'];
                        $price_with_qty  = $orderdet_get['price'];
                        $prod_qry = "SELECT * FROM `products` where id = '$productid' ";
                        $prod_run =  mysqli_query($conn, $prod_qry);
                        $get_datae = mysqli_fetch_array($prod_run);
                        $imid = $get_datae['product_code'];
                        $product_name = $get_datae['product_name'];
                        // $productid = $get_datae['id'];
                        $img_query = "SELECT * FROM `image` WHERE `p_id` = '$imid' and status='Active' order by set_seq asc";
                        $run_img  = mysqli_query($conn, $img_query);
                        $get_img = mysqli_fetch_array($run_img);
                        $link = '../asset/image/product/' . $get_img['image'];

                        if (file_exists('../emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('../emailer_html/order-delivered.html');
                        } elseif (file_exists('../../emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('../../emailer_html/order-delivered.html');
                        } elseif (file_exists('../../../emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('../../../emailer_html/order-delivered.html');
                        } elseif (file_exists('emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('emailer_html/order-delivered.html');
                        } else {
                            $EmailOTP_HTML = ' __LOGO__';
                        }
                        $queryl = 'select * from `logo` where id="1"';
                        $queryll = mysqli_query($conn, $queryl);
                        $results = mysqli_fetch_array($queryll);
                        $logo = BASE_URL . 'asset/image/logo/' . $results['logo'];
                        $email;
                        $EmailOTP_HTML = str_replace('__LOGO__', $logo, $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__ORDERID__', $order_id, $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__STATUS__', 'DELIVERED', $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__OSTATUS__', 'delivered', $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__product_row__', $product, $EmailOTP_HTML);

                        sendEmail($email, "Your Order Delivered", $EmailOTP_HTML);
                    }

                    if ($status == "Cancelled") {
                        $cencel = '<!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <meta http-equiv="X-UA-Compatible" content="IE=edge">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Document</title>
                </head>
                <body style="margin: 0;padding:0;color: #424242;font-family:' . 'Raleway' . ';">
                
                    <div style="width: 650px; margin: auto; padding:0px;background-color:#f7f7f7">
                        <div style="text-align: center; padding-top: 30px; margin-bottom: 30px">
                            <img style="width: 100px;" src="../emailimages/logo-new.png">
                        </div>
                        <div style="width: 600px;height: auto;margin: auto;background: #fff;box-shadow: 1px 1px 9px #bbbbbb;">
                            <div style="background: #fab1a0ad;color: #000;width: 100%;height:200px;margin-bottom: 30px;text-align: center;margin-top: 20px">
                                <h1 style="padding: 10px;">Order Cancellation</h1>
                                <p style="padding:0px 10px 0px 10px;font-size: 16px;">Hello ' . $username . ', your order has been successfully canceled.</p>
                                <p style="padding:0px 10px 0px 10px;font-size: 16px;">We are sorry this order did not work out for you. But we hope we will see you again.</p>
                                <p style="padding:0px 10px 0px 10px;font-size: 16px;">Your can find all your order details below.</p>
                            </div>
                        <div style="text-align: center;margin-bottom: 40px;">
                            <h2 style="font-size: 35px;">Order Summary</h2>
                            <p style="line-height: 1px;font-size: 20px;"><strong>Order Id : </strong>' . $order_id . '</p>
                        </div>
                        <div style="width: 400px;margin: auto;margin-bottom: 24px;margin-top: 40px;">
                            <table style="width: 100%;border-collapse: collapse;border:1px solid #000">
                                <thead style="width: 100%; color:#fff; font-weight: bold; background: #5f5f5f">
                                    <tr style="border-collapse: collapse;">
                                        <th style=" padding:10px 5px">Image</th>
                                        <th style=" padding:10px 5px">Product</th>
                                        <th style=" padding:10px 5px">Quantity</th>
                                        <th style=" padding:10px 5px">Price</th>
                                    </tr>
                                </thead>
                                <tbody style="width: 100%; font-size: 14px;padding: 5px;">';
                        $cenproduct = "";
                        while ($orderdet_get = mysqli_fetch_array($oederset_run)) {

                            $productid = $orderdet_get['productid'];
                            $quantity = $orderdet_get['quantity'];
                            $price_with_qty  = $orderdet_get['price'];
                            $prod_qry = "SELECT * FROM `products` where id = '$productid' ";
                            $prod_run =  mysqli_query($conn, $prod_qry);
                            $get_datae = mysqli_fetch_array($prod_run);
                            $imid = $get_datae['product_code'];
                            $img_query = "SELECT * FROM `image` WHERE `p_id` = '$imid' ";
                            $run_img  = mysqli_query($conn, $img_query);
                            $get_img = mysqli_fetch_array($run_img);
                            $link = '../asset/image/product/' . $get_img['image'];

                            $cenproduct .= '
                                        <tr style="border-collapse: collapse;border-bottom: 1px solid #000">
                                            <td style=" padding:10px 5px;border-right: 1px solid #000"><img src="' . $link . '" style="width: 50px;"></td>
                                            <td style=" padding:5px;border-right: 1px solid #000">' . $get_datae['product_name'] . '</td>
                                            <td style=" padding:5px;text-align: center;border-right: 1px solid #000">' . $quantity . '</td>
                                            <td style=" padding:5px;">' . $price_with_qty . '</td>
                                        </tr>';
                        }
                        while ($orderdet_get1 = mysqli_fetch_array($oederset_run1)) {

                            $pids = $orderdet_get1['combo_productids'];
                            $pname = explode(',', $orderdet_get1['combo_productname']);

                            $image = explode(',', $orderdet_get1['combo_productimage']);
                            $class0 = explode(',', $orderdet_get1['class0']);
                            $class1 = explode(',', $orderdet_get1['class1']);
                            $class2 = explode(',', $orderdet_get1['class2']);
                            $class3 = explode(',', $orderdet_get1['class3']);


                            //show Product Image

                            $p_name = "";
                            foreach ($pname as $val => $v1) {
                                $colorName = '';

                                if (!empty($class1[$val])) {
                                    $colorName = ", " . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class1[$val]))['symbol'];
                                }
                                if (!empty($class0[$val])) {
                                    $colorName = ", " . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class0[$val]))['symbol'];
                                }


                                if ($class2[$val] != '')
                                    $colorName .= ', ' . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class2[$val]))['symbol'] . ', ' . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class0[$val]))['symbol'];


                                $p_name = $p_name . ($v1 . $colorName) . " ,";
                            }

                            $link = 'https://micodetest.com/gogoshoppers/asset/image/combo/' . $orderdet_get1['image'];
                            $quantity = $orderdet_get1['quantity'];
                            $price_with_qty  = $orderdet_get1['price'];
                            $cenproduct .= '
                                        <tr style="border-collapse: collapse;border-bottom: 1px solid #000">
                                            <td style=" padding:10px 5px;border-right: 1px solid #000"><img src="' . $link . '" style="width: 50px;"></td>
                                            <td style=" padding:5px;border-right: 1px solid #000">' . $orderdet_get1['combo_name'] . '(' . $p_name . ')</td>
                                            <td style=" padding:5px;text-align: center;border-right: 1px solid #000">' . $quantity . '</td>
                                            <td style=" padding:5px;">' . $price_with_qty . '</td>
                                        </tr>';
                        }


                        if (file_exists('../emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('../emailer_html/order-delivered.html');
                        } elseif (file_exists('../../emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('../../emailer_html/order-delivered.html');
                        } elseif (file_exists('../../../emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('../../../emailer_html/order-delivered.html');
                        } elseif (file_exists('emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('emailer_html/order-delivered.html');
                        } else {
                            $EmailOTP_HTML = ' __LOGO__';
                        }
                        $queryl = 'select * from `logo` where id="1"';
                        $queryll = mysqli_query($conn, $queryl);
                        $results = mysqli_fetch_array($queryll);
                        $logo = BASE_URL . 'asset/image/logo/' . $results['logo'];
                        $email;
                        $EmailOTP_HTML = str_replace('__LOGO__', $logo, $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__ORDERID__', $order_id, $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__STATUS__', 'CANCELLED', $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__OSTATUS__', 'cancelled', $EmailOTP_HTML);
                        sendEmail($email, "Your Order Cancelled", $EmailOTP_HTML);
                    } elseif ($status == "Ordered and Approved") {

                        $orderconform = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="margin: 0;padding:0;color: #424242;font-family: ' . 'Raleway' . ';">

    <div style="width: 650px; margin: auto; padding:0px;background-color:#f7f7f7">
        <div style="text-align: center; padding-top: 30px; margin-bottom: 30px">
            <img style="width: 100px;" src="../emailimages/logo-new.png">
        </div>
        <div style="width: 600px;height: auto;margin: auto;background: #fff;box-shadow: 1px 1px 9px #bbbbbb;">
            <div style="background: #FAD7A0;color: #000;width: 100%;height:200px;margin-bottom: 30px;text-align: center;">
                <h1 style="padding: 10px 10px 0px 10px;">Your order is confirmed.</h1>
                <p style="padding:  0px 15px 20px 15px;font-size: 17px;">Hello ' . $username . ', we have recieved <strong>order id ' . $order_id . '</strong> and we are working on it now. We will email you an update when we have shipped it.</p>
                <a href="#" style="background: #000; padding: 10px;color: #fff;text-decoration: none;border-radius: 20px;">View your order details</a>
            </div>
            <div style="width: 100%;text-align: center;">
                <h2 style="font-size: 35px;">Your order is on its way.</h2>
                <img src="../emailimages/gif.gif">
            </div>
            <div style="text-align: center;margin-top: 20px; margin-bottom: 40px;">
                <a href="#" style="background: #ffbb4f; padding: 10px;color: #fff;text-decoration: none;border-radius: 2px;">Track order</a>
            </div>
            <div style="width: 100%;margin-bottom: 30px;text-align: center;">
                <h2>' . $username . '</h2>
                <p>' . $usermobile . '</p>
                <p>' . $email . '</p>
            </div>
            <div style="background: #f3efea;color: #000;width: 100%;height:150px;margin-bottom: 30px;text-align: center;">
                <div style="width: 50%;float: left;">
                    <h2>Shipping Address</h2>
                    <p>Vandana Apts, Navghar Road, Bhayander(e)</p>
                    <p>Bangalore, Karnataka</p>           
                </div>
                <div style="width: 50%;float: right;">
                    <h2>Billing Address</h2>
                    <p>Vandana Apts, Navghar Road, Bhayander(e)</p>
                    <p>Bangalore, Karnataka</p>   
                </div>
            </div>
            <div style="width: 400px;margin: auto;margin-bottom: 20px;margin-top: 40px;">
            <table style="width: 100%;border-collapse: collapse;border:1px solid #000">
                <thead style="width: 100%; color:#fff; font-weight: bold; background: #5f5f5f">
                    <tr style="border-collapse: collapse;">
                        <th style=" padding:10px 5px">Image</th>
                        <th style=" padding:10px 5px">Product</th>
                        <th style=" padding:10px 5px">Quantity</th>
                        <th style=" padding:10px 5px">Price</th>
                    </tr>
                </thead>
                <tbody style="width: 100%; font-size: 14px;padding: 5px;">';
                        $confproduct = "";
                        while ($orderdet_get = mysqli_fetch_array($oederset_run)) {

                            $productid = $orderdet_get['productid'];
                            $quantity = $orderdet_get['quantity'];
                            $price_with_qty  = $orderdet_get['price'] + $orderdet_get['gst'];
                            $prod_qry = "SELECT * FROM `products` where id = '$productid' ";
                            $prod_run =  mysqli_query($conn, $prod_qry);
                            $get_datae = mysqli_fetch_array($prod_run);
                            $imid = $get_datae['product_code'];
                            $img_query = "SELECT * FROM `image` WHERE `p_id` = '$imid' and status='Active' order by set_seq asc";
                            $run_img  = mysqli_query($conn, $img_query);
                            $get_img = mysqli_fetch_array($run_img);
                            $link = BASE_URL . 'asset/image/product/' . $get_img['image'];

                            $confproduct .= '
                        <tr style="border-collapse: collapse;border-bottom: 1px solid #000">
                            <td style=" padding:10px 5px;border-right: 1px solid #000"><img src="' . $link . '" style="width: 50px;"></td>
                            <td style=" padding:5px;border-right: 1px solid #000">' . $get_datae['product_name'] . '</td>
                            <td style=" padding:5px;text-align: center;border-right: 1px solid #000">' . $quantity . '</td>
                            <td style=" padding:5px;">' . $price_with_qty . '</td>
                        </tr>';
                        }

                        while ($orderdet_get1 = mysqli_fetch_array($oederset_run1)) {

                            $pids = $orderdet_get1['combo_productids'];
                            $pname = explode(',', $orderdet_get1['combo_productname']);

                            $image = explode(',', $orderdet_get1['combo_productimage']);
                            $class0 = explode(',', $orderdet_get1['class0']);
                            $class1 = explode(',', $orderdet_get1['class1']);
                            $class2 = explode(',', $orderdet_get1['class2']);
                            $class3 = explode(',', $orderdet_get1['class3']);


                            //show Product Image

                            $p_name = "";
                            foreach ($pname as $val => $v1) {
                                $colorName = '';

                                if (!empty($class1[$val])) {
                                    $colorName = ", " . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class1[$val]))['symbol'];
                                }
                                if (!empty($class0[$val])) {
                                    $colorName = ", " . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class0[$val]))['symbol'];
                                }


                                if ($class2[$val] != '')
                                    $colorName .= ', ' . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class2[$val]))['symbol'] . ', ' . mysqli_fetch_assoc(mysqli_query($conn, "SELECT symbol FROM size_class WHERE id=" . $class0[$val]))['symbol'];


                                $p_name = $p_name . ($v1 . $colorName) . " ,";
                            }

                            $link = 'https://micodetest.com/gogoshoppers/asset/image/combo/' . $orderdet_get1['image'];
                            $quantity = $orderdet_get1['quantity'];
                            $price_with_qty  = $orderdet_get1['price'];
                            $confproduct .= '
                             <tr style="border-collapse: collapse;border-bottom: 1px solid #000">
                                 <td style=" padding:10px 5px;border-right: 1px solid #000"><img src="' . $link . '" style="width: 50px;"></td>
                                 <td style=" padding:5px;border-right: 1px solid #000">' . $orderdet_get1['combo_name'] . '(' . $p_name . ')</td>
                                 <td style=" padding:5px;text-align: center;border-right: 1px solid #000">' . $quantity . '</td>
                                 <td style=" padding:5px;">' . $price_with_qty . '</td>
                             </tr>';
                        }

                        if (file_exists('../emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('../emailer_html/order-delivered.html');
                        } elseif (file_exists('../../emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('../../emailer_html/order-delivered.html');
                        } elseif (file_exists('../../../emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('../../../emailer_html/order-delivered.html');
                        } elseif (file_exists('emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('emailer_html/order-delivered.html');
                        } else {
                            $EmailOTP_HTML = ' __LOGO__';
                        }
                        $queryl = 'select * from `logo` where id="1"';
                        $queryll = mysqli_query($conn, $queryl);
                        $results = mysqli_fetch_array($queryll);
                        $logo = BASE_URL . 'asset/image/logo/' . $results['logo'];
                        $email;
                        $EmailOTP_HTML = str_replace('__LOGO__', $logo, $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__ORDERID__', $order_id, $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__STATUS__', 'ORDERED AND APPROVED', $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__OSTATUS__', 'ordered and approved', $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__product_row__', $confproduct, $EmailOTP_HTML);
                        sendEmail($email, "Your Order ordered and approved", $EmailOTP_HTML);
                    } elseif ($status == 'your item out for delivery') {

                        $FDproduct = "";
                        while ($orderdet_get = mysqli_fetch_array($oederset_run)) {
                            $orderid = $orderdet_get['order_id'];
                            $queryship = 'select * from `order_tbl` where `order_id` = "' . $orderid . '"';
                            $shipresult = mysqli_query($conn, $queryship);
                            while ($shippa = mysqli_fetch_assoc($shipresult)) {
                                $shipprice = $shippa['shipping'];
                            }
                            $productid = $orderdet_get['productid'];
                            $quantity = $orderdet_get['quantity'];
                            $price_with_qty  = $orderdet_get['price'] +  $orderdet_get['gst']  + ' + shipping charge';
                            $prod_qry = "SELECT * FROM `products` where id = '$productid' ";
                            $prod_run =  mysqli_query($conn, $prod_qry);
                            $get_datae = mysqli_fetch_array($prod_run);
                            $imid = $get_datae['product_code'];
                            $img_query = "SELECT * FROM `image` WHERE `p_id` = '$imid' and status='Active' order by set_seq asc";
                            $run_img  = mysqli_query($conn, $img_query);
                            $get_img = mysqli_fetch_array($run_img);
                            $link = BASE_URL . 'asset/image/product/' . $get_img['image'];


                            $FDproduct .= '
                        <tr style="border-collapse: collapse;border-bottom: 1px solid #000">
                            <td style=" padding:10px 5px;border-right: 1px solid #000"><img src="' . $link . '" style="width: 50px;"></td>
                            <td style=" padding:5px;border-right: 1px solid #000">' . $get_datae['product_name'] . '</td>
                            <td style=" padding:5px;text-align: center;border-right: 1px solid #000">' . $quantity . '</td>
                            <td style=" padding:5px;">' . $price_with_qty . '</td>
                        </tr>';
                        }




                        if (file_exists('../emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('../emailer_html/order-delivered.html');
                        } elseif (file_exists('../../emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('../../emailer_html/order-delivered.html');
                        } elseif (file_exists('../../../emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('../../../emailer_html/order-delivered.html');
                        } elseif (file_exists('emailer_html/order-delivered.html')) {
                            $EmailOTP_HTML = file_get_contents('emailer_html/order-delivered.html');
                        } else {
                            $EmailOTP_HTML = ' __LOGO__';
                        }
                        $queryl = 'select * from `logo` where id="1"';
                        $queryll = mysqli_query($conn, $queryl);
                        $results = mysqli_fetch_array($queryll);
                        $logo = BASE_URL . 'asset/image/logo/' . $results['logo'];
                        $email;
                        $EmailOTP_HTML = str_replace('__LOGO__', $logo, $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__ORDERID__', $order_id, $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__STATUS__', 'OUT FOR DELIVERY', $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__OSTATUS__', 'out for delivery', $EmailOTP_HTML);
                        $EmailOTP_HTML = str_replace('__product_row__', $FDproduct, $EmailOTP_HTML);
                        sendEmail($email, "Your Order Out for delivery", $EmailOTP_HTML);


                        $deliverman = "SELECT * FROM delivery_schedule WHERE order_id ='$order_id' ";
                        $run_delman = mysqli_query($conn, $deliverman);
                        if (mysqli_num_rows($run_delman) > 0) {
                            $getdelive = mysqli_fetch_array($run_delman);
                            $deliverymen_id = $getdelive['deliverymen_id'];
                            $tracking_id = $getdelive['tracking_id'];
                            $detaild_man = "SELECT * FROM deliverymen WHERE id = '$deliverymen_id' ";

                            $run_detaild_man =  mysqli_query($conn, $detaild_man);
                            $get_detaild_man = mysqli_fetch_array($run_detaild_man);
                            $deliverd_name = $get_detaild_man['name'];

                            $deliver_mobile = $get_detaild_man['mobile'];

                            // $delivermain =' <!DOCTYPE html>
                            // <html>
                            // <head>
                            //     <meta charset="UTF-8">
                            //     <meta http-equiv="X-UA-Compatible" content="IE=edge">
                            //     <meta name="viewport" content="width=device-width, initial-scale=1.0">
                            //     <title>Document</title>
                            // </head>
                            // <body style="margin: 0;padding:0;color: #424242;font-family: '.'Raleway'.';">

                            //     <div style="width: 650px; margin: auto; padding:0px;background-color:#f7f7f7">
                            //         <div style="text-align: center; padding-top: 30px; margin-bottom: 30px;">
                            //             <img style="width: 100px;" src="../emailimages/logo-new.png">
                            //         </div>
                            //         <div style="width: 600px;height: auto;margin: auto;background: #fff;box-shadow: 1px 1px 9px #bbbbbb;">
                            //         <div style="height: 150px;">
                            //             <img src="../emailimages/banner6.png">
                            //         </div>
                            //         <div style="text-align: center; padding-top: 30px; margin-bottom: 10px">
                            //             <h1>Track your order</h1>
                            //             <img style="width: 400px;" src="../emailimages/shipped.png">
                            //         </div>
                            //         <div style="text-align: center;margin: 20px 0px 40px 0px;">

                            //         </div>
                            //         <div style=" padding: 0px 20px 0px 20px;width: 100%">
                            //             <p style="font-size: 16px;font-weight: bold;margin-bottom:30px; padding: 0px 30px;">Hello '.$username.',</p>
                            //             <p style="font-size: 16px; padding: 0px 30px;">We thought you did like to know that ocean resource dispatched your items. Your order is on the way.</p>
                            //             <p style="font-size: 16px; padding: 0px 30px;">Your items are sent by ATS. Your <strong>tracking number is '.$tracking_id.'</strong>. Please note that a signature may be required for delivery of the package.</p>
                            //         </div>
                            //         <div style="width: 100%">
                            //             <p style="font-size: 16px; padding: 0px 30px 0px 50px;">Below are the details of the delivery boy.</p>
                            //         </div>
                            //         <div style="color: #000;width: 100%;height:100px;text-align: left;">
                            //             <div style="width: 50%;float: left;padding:0px 10px 0px 50px;">
                            //                 <p><strong>Name : </strong>'.$deliverd_name.'</p>
                            //                 <p><strong>Phone Number : </strong>'.$deliver_mobile.'</p>
                            //                 <p><strong>Delivery Status : </strong>'.$status.'</p>        
                            //             </div>
                            //         </div>
                            //         <div style="width: 400px;margin: auto;margin-bottom: 20px;margin-top: 30px;">
                            //             <table style="width: 100%;border-collapse: collapse;border:1px solid #000">
                            //                 <thead style="width: 100%; color:#fff; font-weight: bold; background: #5f5f5f">
                            //                     <tr style="border-collapse: collapse;">
                            //                         <th style=" padding:10px 5px">Image</th>
                            //                         <th style=" padding:10px 5px">Product</th>
                            //                         <th style=" padding:10px 5px">Quantity</th>
                            //                         <th style=" padding:10px 5px">Price</th>
                            //                     </tr>
                            //                 </thead>
                            //                 <tbody style="width: 100%; font-size: 14px;padding: 5px;">';
                            //                          $delpro ="";
                            //                 while( $orderdet_get = mysqli_fetch_array($oederset_run)){

                            //                     $productid = $orderdet_get['productid'];
                            //                     $quantity = $orderdet_get['quantity'];
                            //                     $price_with_qty  = $orderdet_get['price'];
                            //                     $prod_qry = "SELECT * FROM `products` where id = '$productid' ";
                            //                     $prod_run =  mysqli_query($conn,$prod_qry);
                            //                     $get_datae = mysqli_fetch_array($prod_run);
                            //                     $imid = $get_datae['product_code'];
                            //                      $img_query = "SELECT * FROM `image` WHERE `p_id` = '$imid' ";
                            //                     $run_img  = mysqli_query($conn,$img_query);
                            //                     $get_img = mysqli_fetch_array($run_img);
                            //                      $link ='../asset/image/product/'.$get_img['image'];

                            //                     $delpro.='
                            //                         <tr style="border-collapse: collapse;border-bottom: 1px solid #000">
                            //                             <td style=" padding:10px 5px;border-right: 1px solid #000"><img src="'.$link.'" style="width: 50px;"></td>
                            //                             <td style=" padding:5px;border-right: 1px solid #000">'.$get_datae['product_name'].'</td>
                            //                             <td style=" padding:5px;text-align: center;border-right: 1px solid #000">'. $quantity.'</td>
                            //                             <td style=" padding:5px;">'.$price_with_qty.'</td>
                            //                         </tr>';
                            //                     }



                            //                 $delivermainfooter ='</tbody>
                            //             </table>
                            //         </div>
                            //         <div style="background: #f3efea;color: #000;width: 100%;height:200px;text-align: left;">
                            //             <h3 style="padding: 10px 30px 0px 40px;">Order Summary</h3>
                            //             <div style="width: 50%;float: left;padding:0px 10px 0px 40px;">
                            //                 <p><strong>Order Id : </strong>'.$order_id.'</p>
                            //                 <p><strong>Order date : </strong>'.$order_date.'</p>
                            //                 <p><strong>Order total : </strong>'.$orderprice.'</p> 
                            //                 <p><strong>Payment mode : </strong>'.$payment_mode.'</p>           
                            //             </div>
                            //             <div style="width: 40%;float: right;padding-top: 10px;">
                            //                 <p style="margin-left:20px;"><strong>Shipping : </strong>'.$shipping.'</p> 
                            //                 <p style="margin-left:20px;"><strong>Total : </strong>'.$orderprice.'</p> 
                            //             </div>
                            //         </div>
                            //         <div style="padding: 20px;width: 100%;margin-top: 20px;">
                            //             <p style="font-size: 16px; font-weight: bold; padding: 0px 30px;">Thanks,</p>
                            //             <p style="font-size: 16px; line-height: 1px; font-weight: bold; padding: 0px 30px;">The Hayaa account team</p>
                            //         </div>
                            //         <div style="background: #32A375;color: #E5E5E5;width: 100%;height: 10px;">
                            //         </div>
                            //         </div>
                            //         <div style="text-align: center;padding-top: 10px;height: 300px; text-align: center;width: 100%;">
                            //             <h1 style="font-weight: bold;color: #53599c">Stay in Touch</h1>
                            //             <img src="../emailimages/facebook.png" style="float: left;padding-left: 200px;width: 35px;">
                            //             <img src="../emailimages/insta.png" style="float: left;padding-left: 20px;width: 35px;">
                            //             <img src="../emailimages/twit.png" style="float: left;padding-left: 20px;width: 35px;">
                            //             <img src="../emailimages/youtube.png" style="float: left;padding-left: 20px;width: 35px;">
                            //             <img src="../emailimages/whats-app.png" style="float: left;padding-left: 20px;width: 35px;">
                            //             <br><br>
                            //             <p style="font-size: 13px;margin-top: 35px;">Email sent by Hayaa</p>
                            //             <p style="font-size: 13px;line-height: 1px;">© 2021 Hayaa. All Right Reserved.</p>
                            //             <p style="font-size: 13px;float: left;padding-left:180px"><a href="#" style=";color: #808B96">About</a></p>
                            //             <P style="font-size: 13px;float: left;padding-left: 20px;"><a href="#" style=";color: #808B96">Terms & condition</a></P>
                            //             <p style="font-size: 13px;float: left;padding-left: 20px;"><a href="#" style=";color: #808B96">Privacy Policy</a></p>
                            //             <p style="font-size: 13px;float: left;padding-left: 20px;"><a href="#" style=";color: #808B96">Contact</a></p>
                            //         </div>
                            //     </div>
                            // </body>
                            // </html>';
                            // include('../mail-send.php');
                            $deliverdstatus = $delivermain . $delpro . $delivermainfooter;
                            // plmail($email,"Order Deliverd",$deliverdstatus);
                        }
                    }
                }

                if ($_POST['status'] != 'Cancelled') {
                    $ins = mysqli_query($conn, $query);
                }
                if ($_POST['status'] == 'Ordered and Approved') {
                    $select_query = mysqli_query($conn, "SELECT * FROM `order_details` WHERE `tracking_id`='$tracking_id'");
                    if (mysqli_num_rows($select_query) > 0) {
                        $select_data = mysqli_fetch_array($select_query);
                        $product_id = $select_data['productid'];
                        $quantity = $select_data['quantity'];
                        $stock_query = mysqli_query($conn, "SELECT in_stock FROM `products` WHERE id = $product_id");
                        $stock_data = mysqli_fetch_array($stock_query);
                        $stock_no = $stock_data['in_stock'];
                        $newstock = $stock_no - $quantity;
                        if ($newstock == 0) {
                            $stockStatus = "No";
                        } else {
                            $stockStatus = "Yes";
                        }
                        $query = "INSERT INTO `stock`(`p_id`,`stock`,`type`,`created_date`, `created_time`) 
                                VALUES ('$product_id','$quantity','Debit','$date','$time')";
                        $ins = mysqli_query($conn, $query);

                        $stock_update_query = mysqli_query($conn, "UPDATE `products` SET 
                                `stock` = '$stockStatus',
                                `in_stock` = '$newstock'
                                WHERE id='$product_id'");
                    }

                    $select_query1 = mysqli_query($conn, "SELECT * FROM `combo_order_details` WHERE `tracking_id`='$tracking_id'");
                    if (mysqli_num_rows($select_query) > 0) {
                        $select_data = mysqli_fetch_array($select_query);
                        $product_id = $select_data['combo_productids'];
                        $quantity = $select_data['quantity'];
                        $stock_query = mysqli_query($conn, "SELECT in_stock,id FROM `products` WHERE id IN( $product_id)");
                        while ($stock_data = mysqli_fetch_array($stock_query)) {
                            $stock_no = $stock_data['in_stock'];
                            $newstock = $stock_no - $quantity;
                            if ($newstock == 0) {
                                $stockStatus = "No";
                            } else {
                                $stockStatus = "Yes";
                            }
                            $query = "INSERT INTO `stock`(`p_id`,`stock`,`type`,`created_date`, `created_time`) 
                VALUES ('" . $stock_data['id'] . "','$quantity','Debit','$date','$time')";
                            $ins = mysqli_query($conn, $query);

                            $stock_update_query = mysqli_query($conn, "UPDATE `products` SET 
                `stock` = '$stockStatus',
                `in_stock` = '$newstock'
                 WHERE id='" . $stock_data['id'] . "'");
                        }
                    }
                }

                if (isset($_POST['status']) && $_POST['status'] == 'Seller has processed your Order') {


                    $curl1 = curl_init();
                    curl_setopt_array(
                        $curl1,
                        array(
                            CURLOPT_URL => 'https://apiv2.shiprocket.in/v1/external/auth/login',
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => '',
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 0,
                            CURLOPT_FOLLOWLOCATION => true,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => 'POST',
                            CURLOPT_POSTFIELDS => '{
                                         "email": "gogoshopper@gmail.com",
                                        "password": "Gogo@4321"
                                    }',
                            CURLOPT_HTTPHEADER => array(
                                'Content-Type: application/json'
                            ),
                        )
                    );

                    $response_data1 = curl_exec($curl1);
                    curl_close($curl1);
                    $response_data1 = json_decode($response_data1);
                    //print_r($response_data1);
                    $shiprocket_token = $response_data1->token;

                    $sel_sta = mysqli_query($conn, "SELECT DISTINCT od.productid, od.tracking_id, od.quantity, od.order_id, p.product_name, p.discount, p.tax, ot.orderprice,ot.date FROM order_details od INNER JOIN products p ON od.productid = p.id  INNER JOIN order_tbl ot ON od.order_id = ot.order_id WHERE od.order_id='$order_id'");
                    
                    
                    $comboqr = "SELECT co.*,c.combo_name,c.image FROM combo_order_details co,combo_products c WHERE c.id=co.combo_id AND co.order_id='$order_id'";
                    $comboqr23 = mysqli_query($conn, $comboqr);
                   
                    $allProducts = [];
                    
                    // Check if $sel_sta has data
                    if(mysqli_num_rows($sel_sta) > 0) {
                        while ($order_sell = mysqli_fetch_array($sel_sta)) {
                            $product_id = $order_sell['productid'];
                            $tracking_id = $order_sell['tracking_id'];
                            $total_qt = $order_sell['quantity'];
                     
                            $random_suffix = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 3);
                        
                            $orderid2 = $order_sell['order_id'] . '-' . $random_suffix;
                    
                            $allProducts[] = array(
                                "name" => $order_sell['product_name'],
                                "sku" => $orderid2,
                                "units" => $order_sell['quantity'],
                                "selling_price" => $order_sell['orderprice'],
                                "discount" => "",
                                "tax" => $order_sell['tax'],
                                "hsn" => "21069099"
                            );
                        }
                    }
                    
                    // Check if $comboqr23 has data
                    if(mysqli_num_rows($comboqr23) > 0) {
                        while ($combo_sell = mysqli_fetch_array($comboqr23)) {
                            
                            $tracking_id = $combo_sell['tracking_id'];
                            $total_qt = $combo_sell['quantity'];
                            
                            $random_suffix2 = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 3);
                        
                            $orderid23 = $combo_sell['order_id'] . '-' . $random_suffix2;
                            
                            $allProducts[] = array(
                                "name" => $combo_sell['combo_name'],
                                "sku" => $orderid23,
                                "units" => $combo_sell['quantity'],
                                "selling_price" => $combo_sell['price'],
                                "discount" => "",
                                "tax" => $combo_sell['gst'],
                                "hsn" => "21069099"
                            );
                        }
                    }
                    
                    
                    $status_query34 = mysqli_query($conn, "SELECT * FROM `order_status` WHERE `tracking_id`='$tracking_id' ORDER BY id DESC");
                    $sell_ordtalb = mysqli_query($conn, "SELECT * FROM `order_tbl` WHERE order_id='$order_id'");
                    $sell_tbl = mysqli_fetch_array($sell_ordtalb);
                    $ordertblp = $sell_tbl['orderprice'];
                    if ($sell_tbl['payment_mode'] == 'COD') {
                        $pay_mode = 'COD';
                    } else {
                        $pay_mode = 'Prepaid';
                    }
                    $userid = $sell_tbl['userid'];
                    $ship_query = mysqli_query($conn, "SELECT * FROM `shiping_address` WHERE `user_id`='$userid' ORDER BY id DESC");
                    $ship_data = mysqli_fetch_array($ship_query);

                    if ($ship_data['zip_code'] > 6) {
                        $zipcode = 123456;
                    } else {
                        $zipcode = $ship_data['zip_code'];
                    }

                    $orderData = [
                        "order_id" => $sell_tbl['order_id'],
                        "order_date" => $sell_tbl['date'],
                        "pickup_location" => "Primary",
                        "channel_id" => "",
                        "comment" => "",
                        "billing_customer_name" => $ship_data['first_name'],
                        "billing_last_name" => $ship_data['last_name'],
                        "billing_address" => $ship_data['flat'],
                        "billing_address_2" =>  $ship_data['street'] . ', ' . $ship_data['locality'],
                        "billing_city" => $ship_data['city'],
                        "billing_pincode" => $zipcode,
                        "billing_state" => $ship_data['state'],
                        "billing_country" => "India",
                        "billing_email" => $ship_data['email'],
                        "billing_phone" => $ship_data['phone'],
                        "shipping_is_billing" => true,
                        "shipping_customer_name" => "",
                        "shipping_last_name" => "",
                        "shipping_address" => "",
                        "shipping_address_2" => "",
                        "shipping_city" => "",
                        "shipping_pincode" => "",
                        "shipping_country" => "",
                        "shipping_state" => "",
                        "shipping_email" => "",
                        "shipping_phone" => "",
                        "order_items" => $allProducts,
                        "payment_method" => $pay_mode,
                        "shipping_charges" => 0,
                        "giftwrap_charges" => 0,
                        "transaction_charges" => 0,
                        "total_discount" => "",
                        "sub_total" => $ordertblp,
                        "length" => 1,
                        "breadth" => 1,
                        "height" => 1,
                        "weight" => 1
                    ];

                    $order_data_post = json_encode($orderData);
                    
                    // echo "<pre>";
                    // echo $order_data_post;
                    // echo "<pre>";
                    
                    $curl2 = curl_init();
                    curl_setopt_array(
                        $curl2,
                        array(
                            CURLOPT_URL => 'https://apiv2.shiprocket.in/v1/external/orders/create/adhoc',
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => '',
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 0,
                            CURLOPT_FOLLOWLOCATION => true,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => 'POST',
                            CURLOPT_POSTFIELDS => $order_data_post,
                            CURLOPT_HTTPHEADER => array(
                                'Content-Type: application/json',
                                "Authorization: Bearer $shiprocket_token"
                            ),
                        )
                    );

                    $response_order = curl_exec($curl2);
                    curl_close($curl2);

                    $response_order = json_decode($response_order);

                    // echo "<pre>"; 
                    // print_r($response_order); 
                    // echo "</pre>";
                   

                    if ($response_order->status_code == 1) {

                        $shippingId = $response_order->shipment_id;
                        
                        $xOrderId  = $response_order->order_id;
                    
                        $updateOrderDetail = mysqli_query($conn, "UPDATE `order_details` SET `shipment_id`= '$shippingId', `order_status`= 'Assigned Delivery' WHERE order_id = '$order_id'");
                        
                        $updatecomboOrderDetail = mysqli_query($conn, "UPDATE `combo_order_details` SET `shipment_id`= '$shippingId', `order_status`= 'Assigned Delivery' WHERE order_id = '$order_id'");


                        $fetchUnassignedDel = mysqli_query($conn, "SELECT * FROM order_details WHERE order_id = '$order_id' AND order_status != 'Assigned Delivery'");
                       
                        if (mysqli_num_rows($fetchUnassignedDel) == 0) {
                            
                            $loprunll = mysqli_query($conn, "SELECT * FROM order_details WHERE order_id = '$order_id'");
                            
                            while ($row = mysqli_fetch_assoc($loprunll)) {
                            $trackid=$row['tracking_id'];
                            $prevOrderStatus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM order_status WHERE order_id = '$order_id' AND tracking_id = '$trackid'"));
                            $userid = $prevOrderStatus['user_id'];
                            $order_tbl_id = $prevOrderStatus['order_tbl_id'];
                            $order_id = $prevOrderStatus['order_id'];
                            $tracking_id = $prevOrderStatus['tracking_id'];
                            $status = 'Seller has processed your Order';
                            $by = $prevOrderStatus['by'];
                            $reason = $prevOrderStatus['reason'];
                            $date = date('Y-m-d');
                            $time = date('H:i:s');
                            $query = mysqli_query($conn, "INSERT INTO `order_status`(`user_id`,`order_id`,`tracking_id`, `tracking_status`,`by`,`reason`,`date`,`time`) VALUES ('$userid','$order_id','$tracking_id','$status','$by','$reason','$date','$time')");
                            if ($query) {
                                echo "Shipment details inserted successfully.";
                            } else {
                                echo "Error inserting shipment details: " . mysqli_error($conn);
                            }
                            }
                        }
                        
                        $fetchUnassignedDel2 = mysqli_query($conn, "SELECT * FROM combo_order_details WHERE order_id = '$order_id' AND order_status != 'Assigned Delivery'");
                       
                        if (mysqli_num_rows($fetchUnassignedDel2) == 0) {
                            
                            $loprunll2 = mysqli_query($conn, "SELECT * FROM combo_order_details WHERE order_id = '$order_id'");
                            
                            while ($row = mysqli_fetch_assoc($loprunll2)) {
                            $trackid=$row['tracking_id'];
                            $prevOrderStatus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM order_status WHERE order_id = '$order_id' AND tracking_id = '$trackid'"));
                            $userid = $prevOrderStatus['user_id'];
                            $order_tbl_id = $prevOrderStatus['order_tbl_id'];
                            $order_id = $prevOrderStatus['order_id'];
                            $tracking_id = $prevOrderStatus['tracking_id'];
                            $status = 'Seller has processed your Order';
                            $by = $prevOrderStatus['by'];
                            $reason = $prevOrderStatus['reason'];
                            $date = date('Y-m-d');
                            $time = date('H:i:s');
                            $query = mysqli_query($conn, "INSERT INTO `order_status`(`user_id`,`order_id`,`tracking_id`, `tracking_status`,`by`,`reason`,`date`,`time`) VALUES ('$userid','$order_id','$tracking_id','$status','$by','$reason','$date','$time')");
                            if ($query) {
                                echo "Shipment details inserted successfully.";
                            } else {
                                echo "Error inserting shipment details: " . mysqli_error($conn);
                            }
                            }
                        }
                        
                    } else {
                        echo "Error decoding JSON response.";
                    }
                }



                if ($_POST['status'] == 'Delivered') {
                    //////// Update Payment Status ////////
                    $paymentModeQuery = mysqli_query($conn, "SELECT * FROM `order_tbl` WHERE order_id='$order_id'");
                    $paymentModeData = mysqli_fetch_array($paymentModeQuery);


                    if ($paymentModeData['payment_mode'] == 'COD') {
                        $update = mysqli_query($conn, "UPDATE `order_details` SET 
                        `payment_status` = 'Success'
                         WHERE 	order_id='$order_id'");
                        $update = mysqli_query($conn, "UPDATE `combo_order_details` SET 
                        `payment_status` = 'Success'
                         WHERE 	order_id='$order_id'");
                    }

                    $resultCount[] = "";

                    //////// Update Order Table Payment Status ////////
                    $orderPaymentStatus = true;
                    $orderPaymentDetailsQuery = mysqli_query($conn, "SELECT * FROM `order_details` WHERE order_id='$order_id'");

                    $update = mysqli_query($conn, "UPDATE `order_tbl` SET 
                        `payment_status` = 'Success'
                         WHERE order_id='$order_id'");
                    //////// Update Order Table Payment Status ////////

                    //////// Update Payment Status ////////



                    //////// Update Order Table Status ////////
                    $orderTableStatus = true;
                    $orderDetailsQuery = mysqli_query($conn, "SELECT * FROM `order_details` WHERE order_id='$order_id'");

                    $update = mysqli_query($conn, "UPDATE `order_tbl` SET 
                      `order_status` = 'Completed'
                       WHERE order_id='$order_id'");
                }


                if ($_POST['status'] == 'Cancelled') {
                    date_default_timezone_set('Asia/Kolkata');
                    $date = date("Y-m-d");
                    $time = date('H:s:i');
                    $status = $_POST['status'];
                    $by = "admin";
                    $reason = $_POST['reason'];
                    $query = "SELECT * FROM order_details WHERE tracking_id='" . $_POST['tracking_id'] . "'";

                    $queryData = mysqli_query($con, $query);
                    $orderIdData = mysqli_fetch_array($queryData);
                    $orderStatus = mysqli_query($conn, "INSERT INTO order_status (`user_id` ,`order_id`, `tracking_id`, `tracking_status`,  `by`, `reason`, `date` , `time`) VALUES('" . $orderIdData['user_id'] . "','" . $orderIdData['order_id'] . "','" . $_POST['tracking_id'] . "','Cancelled','$by','$reason','$date', '$time')");
                    $pquery = mysqli_query($conn, "SELECT * FROM `order_tbl` WHERE order_id='$order_id'");
                    $pdata = mysqli_fetch_array($pquery);
                    if ($pdata['promo_code_id'] != 0) {
                        $promo_id = $pdata['promo_code_id'];
                        $promo_sel = mysqli_query($conn, "SELECT * FROM `promo_code` WHERE id=$promo_id");
                        $promo_data = mysqli_fetch_array($promo_sel);
                        $promo_qty = $promo_data['use_quantity'] + 1;
                        $promo_up = mysqli_query($conn, "UPDATE `promo_code` SET `use_quantity`='$promo_qty' WHERE id=$promo_id");
                    }

                    //////// Update Order Table Status ////////
                    $query = mysqli_query($conn, "SELECT * FROM order_details WHERE order_id='" . $orderIdData['order_id'] . "'");
                    $trackid = array();
                    $st = $c = $s = 0;
                    if (mysqli_num_rows($query) > 0) {
                        while ($q = mysqli_fetch_array($query)) {
                            $c++;
                            $q1 = mysqli_query($conn, "SELECT * FROM order_status WHERE tracking_id='" . $q['tracking_id'] . "' AND tracking_status='Cancelled' AND order_id='" . $orderIdData['order_id'] . "'");
                            if (mysqli_num_rows($q1) > 0) {
                                $st++;
                            }
                        }
                    }

                    $query = mysqli_query($conn, "SELECT * FROM combo_order_details WHERE order_id='" . $orderIdData['order_id'] . "'");
                    $trackid = array();

                    if (mysqli_num_rows($query) > 0) {
                        while ($q = mysqli_fetch_array($query)) {
                            $c++;
                            $q1 = mysqli_query($conn, "SELECT * FROM order_status WHERE tracking_id='" . $q['tracking_id'] . "' AND tracking_status='Cancelled' AND order_id='" . $orderIdData['order_id'] . "'");
                            if (mysqli_num_rows($q1) > 0) {
                                $st++;
                            }
                        }
                    }
                    if (!is_null($orderIdData['shipment_id'])) {
                        $querys = mysqli_query($conn, "SELECT * FROM order_details WHERE shipment_id='" . $orderIdData['shipment_id'] . "' AND tracking_id!='" . $_POST['tracking_id'] . "' AND order_id='" . $orderIdData['order_id'] . "'");
                        if (mysqli_num_rows($querys) == 0) {
                            // require('cancelShipment.php');  
                        }
                    }

                    if ($c == $st) {
                        mysqli_query($conn, "UPDATE order_tbl SET order_status='Cancelled' WHERE order_id='" . $order_id . "'");
                        while ($q = mysqli_fetch_array($query)) {
                            if (!is_null($q['shipment_id'])) {
                                // require('cancelShipment.php');
                            }
                        }
                    }


                    //////// Update Order Table Status ////////


                    $status_query1 = mysqli_query($conn, "SELECT * FROM `order_status` WHERE `tracking_id`='$tracking_id' AND `tracking_status`='Cancelled' ORDER BY id DESC");
                    if (mysqli_num_rows($status_query1) > 0) {
                        $select_query = mysqli_query($conn, "SELECT * FROM `order_details` WHERE `tracking_id`='$tracking_id'");
                        if (mysqli_num_rows($select_query) > 0) {
                            $select_data = mysqli_fetch_array($select_query);


                            $product_id = $select_data['productid'];
                            $quantity = $select_data['quantity'];

                            $orderStatusQuery = mysqli_query($conn, "SELECT count(*) as in_count FROM `order_status` WHERE `tracking_id`='$tracking_id' AND `tracking_status`='Ordered and Approved'");
                            $orderStatusData = mysqli_fetch_array($orderStatusQuery);

                            if ($orderStatusData['in_count'] != 0) {
                                $stock_query = mysqli_query($conn, "SELECT in_stock FROM `products` WHERE id = $product_id");
                                $stock_data = mysqli_fetch_array($stock_query);
                                $stock_no = $stock_data['in_stock'];
                                $newstock = $stock_no + $quantity;
                                if ($newstock == 0) {
                                    $stockStatus = "No";
                                } else {
                                    $stockStatus = "Yes";
                                }
                                $query = "INSERT INTO `stock`(`p_id`,`stock`,`type`,`created_date`, `created_time`) 
                                        VALUES ('$product_id','$quantity','Credit','$date','$time')";
                                $ins = mysqli_query($conn, $query);

                                $query = "UPDATE products SET 
                                        stock = '$stockStatus',
                                        in_stock = $newstock
                                         WHERE id='$product_id'";
                                //  print_r($query);
                                //  exit();
                                $stock_update_query = mysqli_query($conn, $query);
                            }

                            $vendor_sel1 = mysqli_query($conn, "SELECT * FROM `vendor_order_tbl` WHERE `order_id`='$order_id' AND p_id='$product_id'");
                            $vendor_data = mysqli_fetch_array($vendor_sel1);
                            $vp_id = $vendor_data['vp_id'];
                            $vquantity = $vendor_data['quantity'];
                            $vendor_psel = mysqli_query($conn, "SELECT * FROM `vendor_stock` WHERE `vp_id`='$vp_id'");
                            $vendor_psel_data = mysqli_fetch_array($vendor_psel);
                            $newvpstock = $vendor_psel_data['stock_no'] + $vquantity;
                            if ($vendor_psel_data['stock_no'] == 0) {
                                $vendor_stock_up = mysqli_query($conn, "UPDATE `vendor_stock` SET `stock`='Instock',`stock_no`='$newvpstock' WHERE vp_id=$vp_id");
                            } else {
                                $vendor_stock_up = mysqli_query($conn, "UPDATE `vendor_stock` SET `stock_no`='$newvpstock' WHERE vp_id=$vp_id");
                            }
                            $vendor_up = mysqli_query($conn, "UPDATE `vendor_order_tbl` SET `order_status`='$status',`order_status_by`='$by',`reason`='$reason' WHERE order_id='$order_id' AND p_id='$product_id'");
                        }
                        $select_query = mysqli_query($conn, "SELECT * FROM `combo_order_details` WHERE `tracking_id`='$tracking_id'");
                        if (mysqli_num_rows($select_query) > 0) {
                            while ($select_data = mysqli_fetch_array($select_query)) {


                                $product_ids = $select_data['combo_productids'];
                                $quantity = $select_data['quantity'];

                                $orderStatusQuery = mysqli_query($conn, "SELECT count(*) as in_count FROM `order_status` WHERE `tracking_id`='$tracking_id' AND `tracking_status`='Ordered and Approved'");
                                $orderStatusData = mysqli_fetch_array($orderStatusQuery);

                                if ($orderStatusData['in_count'] != 0) {
                                    $stock_query = mysqli_query($conn, "SELECT in_stock,id FROM `products` WHERE id IN( $product_id)");
                                    while ($stock_data = mysqli_fetch_array($stock_query)) {
                                        $stock_no = $stock_data['in_stock'];
                                        $newstock = $stock_no + $quantity;
                                        if ($newstock == 0) {
                                            $stockStatus = "No";
                                        } else {
                                            $stockStatus = "Yes";
                                        }
                                        $query = "INSERT INTO `stock`(`p_id`,`stock`,`type`,`created_date`, `created_time`) 
                                        VALUES ('" . $stock_data['id'] . "','$quantity','Credit','$date','$time')";
                                        $ins = mysqli_query($conn, $query);

                                        $query = "UPDATE products SET 
                                        stock = '$stockStatus',
                                        in_stock = $newstock
                                         WHERE id='" . $stock_data['id'] . "'";
                                        //  print_r($query);
                                        //  exit();
                                        $stock_update_query = mysqli_query($conn, $query);
                                    }
                                }

                                $vendor_sel1 = mysqli_query($conn, "SELECT * FROM `vendor_order_tbl` WHERE `order_id`='$order_id' AND p_id IN($product_id)");
                                while ($vendor_data = mysqli_fetch_array($vendor_sel1)) {
                                    $vp_id = $vendor_data['vp_id'];
                                    $vquantity = $vendor_data['quantity'];
                                    $vendor_psel = mysqli_query($conn, "SELECT * FROM `vendor_stock` WHERE `vp_id`='$vp_id'");
                                    $vendor_psel_data = mysqli_fetch_array($vendor_psel);
                                    $newvpstock = $vendor_psel_data['stock_no'] + $vquantity;
                                    if ($vendor_psel_data['stock_no'] == 0) {
                                        $vendor_stock_up = mysqli_query($conn, "UPDATE `vendor_stock` SET `stock`='Instock',`stock_no`='$newvpstock' WHERE vp_id=$vp_id");
                                    } else {
                                        $vendor_stock_up = mysqli_query($conn, "UPDATE `vendor_stock` SET `stock_no`='$newvpstock' WHERE vp_id=$vp_id");
                                    }
                                    // $vendor_up=mysqli_query($conn,"UPDATE `vendor_order_tbl` SET `order_status`='$status',`order_status_by`='$by',`reason`='$reason' WHERE order_id='$order_id' AND p_id='$product_id'");
                                }
                            }
                        }
                    }
                }
                if ($_POST['status'] == 'Cancelled') {
                    $status = $_POST['status'];
                    $by = "admin";
                    $reason = $_POST['reason'];
                    $update = mysqli_query($conn, "UPDATE `delivery_schedule` SET `delivery_status`='$status',`delivery_status_by`='$by',`reason`='$reason',`dmen_date`='$date',`dmen_time`='$time' WHERE tracking_id='$tracking_id' And delivery_status=' ' ");
                    $updates = mysqli_query($conn, "UPDATE `warehouse_schedule` SET `order_status`='$status',`order_status_by`='$by',`reason`='$reason',`war_date`='$date',`war_time`='$time' WHERE `tracking_id`='$tracking_id'");
                }


                //////// Create Invoice //////// 
                $orderStatusQuery = mysqli_query($conn, "SELECT * FROM `order_tbl` WHERE order_id='$order_id'");
                $orderStatusData = mysqli_fetch_array($orderStatusQuery);

                if ($orderStatusData['order_status'] == 'Completed') {



                    // $invoiceNo = gnerateInvoiceNo();

                    // $token = generateToken(24);
                    // $userId = $orderStatusData['userid'];
                    // $sel_query=mysqli_query($conn,"SELECT * FROM `invoice_generate` WHERE invoice_no='$invoiceNo'");
                    // if(mysqli_num_rows($sel_query)==0)
                    // {
                    //     $invoice_query="INSERT INTO `invoice_generate`(`user_id`,`order_id`,`invoice_no`, `invoice_date`,`invoice_time`,`token`) VALUES ('$userId','$order_id','$invoiceNo','$date','$time','$token')";

                    //     // print_r($invoice_query);
                    //     // exit();
                    //     $invQ=mysqli_query($conn,$invoice_query);
                    // }else{
                    // $invoiceNo = rand(10000,99999);

                    //     $invoice_query="INSERT INTO `invoice_generate`(`user_id`,`order_id`,`invoice_no`, `invoice_date`,`invoice_time`,`token`) VALUES ('$userId','$order_id','$invoiceNo','$date','$time','$token')";
                    //     $invQ=mysqli_query($conn,$invoice_query);
                    // }
                }
                //////// Create Invoice ////////



            ?>
                <script type="text/javascript">
                    window.location.href = "order-details.php?order_id=<?php echo $order_id; ?>";
                </script>
            <?php
            }
            ?>

        </div>
    </div>
</div>
<!-- Card End -->
<br>
<!-- Card End -->