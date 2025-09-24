<?php
 include('includes/header.php'); ?>

                        <!-- Main Container Start -->
                        <main class="main--container">
                            <!-- Main Content Start -->
                            <section class="main--content">                
                                <div class="panel">

                                    <!-- Edit Product Start -->
                                    <div class="records--body">
                                        <div class="title">
                                            <h6 class="h6">Combo Product ADD</h6>
                                        </div>

                                        <!-- Tab Content Start -->
                                        <div class="tab-content" style="padding:9px 11px 20px;">
                                            <!-- Tab Pane Start -->
                                            <div class="tab-pane fade show active" id="tab01">
                                                <div class="panel-content" style="padding:1px 5px 1px;">
                                                <form action="" method="post" enctype="multipart/form-data" name="form">        
                                                    <div class="form-group row">
                                                        <span class="label-text col-md-2 col-form-label"> Name: *</span>
                                                        <div class="col-md-10">
                                                            <input type="text" name="combo_name" class="form-control" required placeholder="Enter Combo Name..">
                                                          
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <span class="label-text col-md-2 col-form-label"> Image: *</span>
                                                        <div class="col-md-10">
                                                           <input type="file" name="image" class="form-control dropify" id="image" onchange="check()" value="" required>
                                                          
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <span class="label-text col-md-2 col-form-label">Products: *</span>
                                                        <div class="col-md-10">
                                                            <select class="js-example-basic-multiple" name="products[]" id="products" multiple required onchange="calculateTotal()">
                                                               
                                                                <?php
                                                                
                                                                function limitWords($text, $limit) {
                                                                    $words = explode(" ", $text);
                                                                    if (count($words) > $limit) {
                                                                        return implode(" ", array_slice($words, 0, $limit)) . "...";
                                                                    }
                                                                    return $text;
                                                                }
                                                                
                                                                $sel_query = mysqli_query($conn, "SELECT * FROM products WHERE trash = 'No' and status='Active' ORDER BY id DESC");
                                                                while ($data = mysqli_fetch_assoc($sel_query)) {
                                                                    $limited_product_name = limitWords($data['product_name'], 8);
                                                                    $query = "SELECT id,name,symbol,classtype_id FROM size_class where id=".$data['class0'];
                                                                     $sym=mysqli_fetch_assoc(mysqli_query($conn,$query))['symbol'];
                                                                      if($data['discount']!='0')
                                                                      $price=$data['discount'];
                                                                      else
                                                                      $price=$data['price'];
                                                                     
                                                                    ?>
                                                                    <option value="<?php echo $data['id']; ?>" data-price="<?php echo $data['discount']; ?>">
                                                                        <?php echo $limited_product_name . " " . $sym . '&#8377;' . $price; ?>
                                                                    </option>

                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                    <div class="form-group row">
                                                        <span class="label-text col-md-2 col-form-label"> Total Price:</span>
                                                        <div class="col-md-10">
                                                            <input type="text" name="prods_price" id="prods_price" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <span class="label-text col-md-2 col-form-label">Offer Type: *</span>
                                                        <div class="col-md-10">
                                                            <select class="form-select form-control" name="offer_type" id="offer_type" required>
                                                                <option value="">--select--</option>
                                                                <option value="flat">Flat</option>
                                                                <option value="percentage">Percentage</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="form-group row">
                                                        <span class="label-text col-md-2 col-form-label">Offer Value: *</span>
                                                        <div class="col-md-10">
                                                            <input type="text" name="offer_value" id="offer_value" class="form-control" required placeholder="Enter Offer Value..">
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="form-group row">
                                                        <span class="label-text col-md-2 col-form-label">Combo Price : </span>
                                                        <div class="col-md-10">
                                                            <input type="text" name="combo_price" id="combo_price"  class="form-control"  readonly>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-3">
                                                        <div class="col-md-9 offset-md-3">
                                                            <button class="btn btn-success" name="submit">Submit</button>
                                                        </div>
                                                    </div>
                                                </form>

                                                <?php
                                                    if(isset($_POST['submit']) && !empty($_POST['combo_price'])) {
                                                        
                                                        $combo_name = $_POST['combo_name'];
                                                        $combo_price = $_POST['combo_price'];
                                                        $products = $_POST['products'];
                                                        
                                                        $prods_price = $_POST['prods_price'];
                                                        $offer_type = $_POST['offer_type'];
                                                        $offer_value = $_POST['offer_value'];
                                                        
                                                        $file_name = $_FILES['image']['name'];
                                                        $file_size = $_FILES['image']['size'];
                                                        $file_tmp = $_FILES['image']['tmp_name'];
                                                        $file_type = $_FILES['image']['type'];
                                                        
                                                        $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                                        $unique_name = uniqid() . '_' . substr(str_shuffle('abcdefghijklmnopqrstuvwxyz0123456789'), 0, 6) . '.' . $file_extension;
                                                        
                                                        move_uploaded_file($file_tmp, "../asset/image/combo/" . $unique_name);
                                                        
                                                        if(is_array($products)) {
                                                            $products_string = implode(',', $products);
                                                        } else {
                                                            $products_string = $products;
                                                        }
                                                    
                                                        date_default_timezone_set("Asia/Kolkata");
                                                        $date = date("Y-m-d");
                                                        $time = date("H:i:s");
                                                        $datetime = $date . ' ' . $time;
                                                        
                                                        // Check if combo already exists
                                                        $sel = mysqli_query($conn,"SELECT * FROM `combo_products` WHERE `combo_name`='$combo_name'");
                                                        if(mysqli_num_rows($sel) > 0){
                                                            echo '<div id="snackbar">This Combo already exists..</div>';
                                                            echo "<script type='text/javascript'>var x = document.getElementById('snackbar');x.className = 'show';setTimeout(function(){ x.className = x.className.replace('show', ''); }, 3000);";
                                                            echo "var delay = 1000;setTimeout(function(){ window.location = 'add-combo-products.php'; }, delay);";
                                                            echo "</script>";
                                                        } else {
                                                            // Insert new combo
                                                            $ins = mysqli_query($conn,"INSERT INTO `combo_products`(`combo_name`, `combo_price`, `products`,`prods_price`, `offer_type`, `offer_value`,`image`, `date_time`) VALUES ('$combo_name','$combo_price','$products_string','$prods_price','$offer_type','$offer_value','$unique_name','$datetime')");
                                                            
                                                            if($ins) {
                                                                echo '<div id="snackbar">Combo added successfully..</div>';
                                                                echo "<script type='text/javascript'>var x = document.getElementById('snackbar');x.className = 'show';setTimeout(function(){ x.className = x.className.replace('show', ''); }, 3000);";
                                                                echo "var delay = 1000;setTimeout(function(){ window.location = 'view-combo-products.php'; }, delay);";
                                                                echo "</script>";
                                                            }
                                                        }
                                                    }
                                                    ?>


                                                </div>
                                            </div>
                                                   
                                        </div>
                                    </div>
                                            <!-- Tab Pane End -->
                                </div>
                                        <!-- Tab Content End -->
                                    
                            </section>
                

<?php include('includes/footer.php');?>

<!-- Add SweetAlert library -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
  <script>
    $(document).ready(function() {
      $('.js-example-basic-multiple').select2();
    });
  </script>
<script>

        function check() {
            var fileUpload = $("#image")[0];
            var regex = new RegExp("([a-zA-Z0-9\s_\\.\-:])+(.jpg|.png|.jpeg)$");
            if (regex.test(fileUpload.value.toLowerCase())) {
              if (typeof(fileUpload.files) !== "undefined") {
                //Initiate the FileReader object.
                var reader = new FileReader();
                //Read the contents of Image File.
                reader.readAsDataURL(fileUpload.files[0]);
                reader.onload = function(e) {
                  //Initiate the JavaScript Image object.
                  var image = new Image();
                  //Set the Base64 string return from FileReader as source.
                  image.src = e.target.result;
                  image.onload = function() {
                    //Determine the Height and Width.
                    var height = this.height;
                    var width = this.width;
                    if (height > 100 || width > 100) {
                      document.getElementById('er').innerHTML = '<font color="red">Height and Width must not exceed 100px.</font>';
                      document.getElementById('sub').disabled = true;
                    } else {
                      document.getElementById('er').innerHTML = 'Image Dimensions 100*100';
                      document.getElementById('sub').disabled = false;
                    }
                  };
                }
              }
            } else {
              document.getElementById('er').innerHTML = '<font color="red">Please select a valid Image file.</font>';
              document.getElementById('sub').disabled = true;
            }
          }
           
</script>  

<script>
    function calculateTotal() {
        var total = 0;
        var select = document.getElementById("products");
        for (var i = 0; i < select.options.length; i++) {
            if (select.options[i].selected) {
                total += parseFloat(select.options[i].getAttribute('data-price'));
            }
        }
        document.getElementById("prods_price").value = total.toFixed(2); // Displaying total with 2 decimal places
        updateComboPrice();
    }

    function updateComboPrice() {
        var prodsPrice = parseFloat(document.getElementById("prods_price").value);
        var offerType = document.getElementById("offer_type").value;
        var offerValue = parseFloat(document.getElementById("offer_value").value);

        if (isNaN(offerValue)) {
            offerValue = 0; // Set offer value to 0 if NaN
        }

        if (offerType === 'flat') {
            document.getElementById("combo_price").value = (prodsPrice - offerValue).toFixed(2);
        } else if (offerType === 'percentage') {
            var discountAmount = (prodsPrice * offerValue) / 100;
            document.getElementById("combo_price").value = (prodsPrice - discountAmount).toFixed(2);
        }
    }

    document.getElementById('offer_type').addEventListener('change', function() {
        var offerType = this.value;
        var offerValueInput = document.getElementById('offer_value');

        // Reset offer value and combo price when offer type changes
        offerValueInput.value = '';
        document.getElementById("combo_price").value = '';

        if (offerType === 'percentage') {
            offerValueInput.setAttribute('max', '100');
        } else {
            offerValueInput.removeAttribute('max');
        }

        updateComboPrice();
    });

    document.getElementById('offer_value').addEventListener('input', function() {
        var offerType = document.getElementById('offer_type').value;

        // If offer type is percentage, ensure input is numeric and within range
        if (offerType === 'percentage') {
            var value = parseFloat(this.value);
            if (isNaN(value) || value < 0 || value > 100) {
                this.value = '';
            }
        }

        updateComboPrice();
    });
</script>
<script>
    function calculateTotal() {
        var total = 0;
        var select = document.getElementById("products");
        for (var i = 0; i < select.options.length; i++) {
            if (select.options[i].selected) {
                total += parseFloat(select.options[i].getAttribute('data-price'));
            }
        }
        document.getElementById("prods_price").value = total.toFixed(2); // Displaying total with 2 decimal places
    }
</script>

