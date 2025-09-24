<?php

include('config/connection.php');
$pid=$_REQUEST['pid'];
$Active=$_REQUEST['Active'];
$trash=$_REQUEST['trash'];

    $query=mysqli_query($conn,"UPDATE `combo_products` SET `status`='$Active', `trash`='$trash' WHERE id=$pid");
if($query)
{
           if($trash == 'Yes'){ ?>
           <script>
   //alert("Your request successfully add");
  window.location.href="view-combo-products.php";
    </script>
               
          <?php }else{ ?>
              <script>
   //alert("Your request successfully add");
  window.location.href="view-combo-products.php";
    </script>
      <?php    }
    
    
    
}
?>