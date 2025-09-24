<?php include 'header.php' ?>

   <!-- Add your site or application content here -->
   <main>

      <!-- cart area start  -->
      <div class="cart-area pt-100 pb-100">
         <div class="container container-small">
            <div class="row">
               <div class="col-12">
                  <form action="#">
                     <div class="table-content table-responsive">
                        <table class="table">
                           <thead>
                              <tr>
                                 <th class="product-thumbnail">Images</th>
                                 <th class="cart-product-name">Product</th>
                                 <th class="product-price">Unit Price</th>
                                 <th class="product-quantity">Add to cart</th>
                                 <th class="product-subtotal">Total</th>
                                 <th class="product-remove">Remove</th>
                              </tr>
                           </thead>
                           <tbody>
                              <tr>
                                 <td class="product-thumbnail"><a href="shop-details.html"><img
                                          src="assets/img/shirt/1/1.jpg" alt="img"></a></td>
                                 <td class="product-name"><a href="shop-details.html">Women's Faux-Trim Shirt</a></td>
                                 <td class="product-price"><span class="amount">$20.00</span></td>
                                 <td class="product-quantity">
                                    <a href="cart.html" class="border-btn">Add to Cart</a>
                                 </td>
                                 <td class="product-subtotal"><span class="amount">$20.00</span></td>
                                 <td class="product-remove"><a href="#"><i class="fa fa-times"></i></a></td>
                              </tr>
                              <tr>
                                 <td class="product-thumbnail"><a href="shop-details.html"><img
                                          src="assets/img/pant/1/1.jpg" alt="img"></a></td>
                                 <td class="product-name"><a href="shop-details.html">Skinny Jeans Pant
                                    </a></td>
                                 <td class="product-price"><span class="amount">$24.00</span></td>
                                 <td class="product-quantity">
                                    <a href="cart.html" class="border-btn">Add to Cart</a>
                                 </td>
                                 <td class="product-subtotal"><span class="amount">$24.00</span></td>
                                 <td class="product-remove"><a href="#"><i class="fa fa-times"></i></a></td>
                              </tr>
                           </tbody>
                        </table>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <!-- cart area end  -->







   </main>

   <?php include 'includes/footer.php' ?>