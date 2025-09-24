<?php include 'header.php' ?>
   <!-- Add your site or application content here -->
   <main>

      <!-- cart area start  -->
      <section class="cart-area pt-60 pb-100">
         <div class="container ">
            <div class="row">
   <div class="col-12 col-md-12 col-lg-8">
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
                  <td class="product-price"><span class="amount">$24.00</span></td>
                  <td class="product-quantity text-center">
                     <div class="product-quantity mt-10 mb-10">
                        <div class="product-quantity-form">
                           <form action="#">
                              <button class="cart-minus"><i class="far fa-minus"></i></button>
                              <input class="cart-input" type="text" value="1">
                              <button class="cart-plus"><i class="far fa-plus"></i></button>
                           </form>
                        </div>
                     </div>
                  </td>
                  <td class="product-subtotal"><span class="amount">$24.00</span></td>
                  <td class="product-remove"><a href="#"><i class="fa fa-times"></i></a></td>
               </tr>
               <tr>
                  <td class="product-thumbnail"><a href="shop-details.html"><img
                           src="assets/img/pant/1/4.jpg" alt="img"></a></td>
                  <td class="product-name"><a href="shop-details.html">Denim Jeans Pant</a>
                  </td>
                  <td class="product-price"><span class="amount">$12.00</span></td>
                  <td class="product-quantity text-center">
                     <div class="product-quantity mt-10 mb-10">
                        <div class="product-quantity-form">
                           <form action="#">
                              <button class="cart-minus"><i class="far fa-minus"></i></button>
                              <input class="cart-input" type="text" value="1">
                              <button class="cart-plus"><i class="far fa-plus"></i></button>
                           </form>
                        </div>
                     </div>
                  </td>
                  <td class="product-subtotal"><span class="amount">$12.00</span></td>
                  <td class="product-remove"><a href="#"><i class="fa fa-times"></i></a></td>
               </tr>
               <tr>
                  <td class="product-thumbnail"><a href="shop-details.html"><img
                           src="assets/img/jacket/2/2.jpg" alt="img"></a></td>
                  <td class="product-name"><a href="shop-details.html">Denim Official Jacket</a></td>
                  <td class="product-price"><span class="amount">$42.00</span></td>
                  <td class="product-quantity text-center">
                     <div class="product-quantity mt-10 mb-10">
                        <div class="product-quantity-form">
                           <form action="#">
                              <button class="cart-minus"><i class="far fa-minus"></i></button>
                              <input class="cart-input" type="text" value="1">
                              <button class="cart-plus"><i class="far fa-plus"></i></button>
                           </form>
                        </div>
                     </div>
                  </td>
                  <td class="product-subtotal"><span class="amount">$42.00</span></td>
                  <td class="product-remove"><a href="#"><i class="fa fa-times"></i></a></td>
               </tr>
            </tbody>
         </table>
      </div>
   </div> 
   
   <div class="col-12 col-md-12 col-lg-4 ml-auto">  
      <div class="cart-page-total">
         <h2>Cart totals</h2>
         <ul class="mb-20">
            <li>Subtotal <span>$78.00</span></li>
            <li>Total <span>$78.00</span></li>
         </ul>
         <a class="border-btn" href="checkout.php">Proceed to checkout</a>
      </div>
   </div>
</div>

               
            <div class="row">
               <div class="col-9">
                  <div class="coupon-all">
                     <div class="coupon d-flex align-items-center">
                        <input id="coupon_code" class="input-text" name="coupon_code" value=""
                           placeholder="Coupon code" type="text">
                        <button class="fill-btn" name="apply_coupon" type="submit">Apply
                           coupon</button>
                     </div>
                     <!-- <div class="coupon2">
                        <button onclick="window.location.reload()" class="fill-btn" name="update_cart"
                           type="submit">Update cart</button>
                     </div> -->
                  </div>
               </div>
            </div>
            
         </div>
      </section>
      <!-- cart area end  -->







   </main>

   <?php include 'includes/footer.php' ?>