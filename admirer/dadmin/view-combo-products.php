<?php
 include ('includes/header.php');
 ?>
<style>
    .makebtn{
        padding: 5px 15px;
        margin: 15px 0 0 20px;
        font-size: 13px;
    }
</style>
                            <!-- Main Container Start -->
                            <main class="main--container">
                                <!-- Main Content Start -->
                                <section class="main--content">
                                    <div class="panel">
                                        <!-- Records List Start -->
                                        <a class="btn btn-primary makebtn" href="add-combo-products.php">Add Combo Products</a>
                                        <div class="records--list" data-title="COMBO PRODUCTS VIEWS">
                                            <table id="recordsListView">
                                                <thead>
                                                    <tr>
                                                        <th>Sr. No</th>
                                                        <th>Name</th>                        
                                                        <th>Price</th>
                                                        <th>products ID</th>
                                                        <th>Status</th>
                                                        <th>Edit</th>
                                                        <th>Trash</th>
                                                        <th>Date</th>
                                                      
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                        $query=mysqli_query($conn,"SELECT * FROM `combo_products` WHERE trash = 'No' ORDER BY `date_time` DESC");
                                                    
                                                    $sr=1;
                                                    while($data=mysqli_fetch_array($query))
                                                    {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $sr ?></td>                            
                                                        <td><?php echo $data['combo_name'];?></td>
                                                        
                                                        <td><?php echo $data['combo_price'];?></td>
                                                        
                                                        <td><?php echo $data['products'];?></td>
                                                       
                                                        <td><?php

                                                            if( $data['status']=='Active' ){
                                                            ?>
                                                            <a class="btn btn-success btn-md" href="combo_status_change.php?pid=<?php echo $data['id'].'&Active=Inactive'; ?>" onClick="return confirm('Are you sure you want to Inactive this products')">Active</a> 
                                                            <?php
                                                                }
                                                                else
                                                                { 
                                                                    ?>
                                                            <a class="btn btn-danger" href="combo_status_change.php?pid=<?php echo $data['id'].'&Active=Active'; ?>" onClick="return confirm('Are you sure you want to Active this products')">Inactive</a>
                                                            <?php
                                                                } ?></td>

                                                        
                                                        <td>
                                                        <a href="edit-combo-product.php?pid=<?php echo $data['id']; ?>"><i class="fa fa-edit" style=" font-size: 30px;"></i></a>
                                                        </td>
                                                        <td>
                                                        <a href="combo_product_trash.php?pid=<?php echo $data['id'].'&Active=Inactive&trash=Yes'; ?>" onClick="return confirm('Are you sure you want to Delete this Promo code')"><i class="fa fa-trash" style=" font-size: 30px;"></i></a>
                                                        </td>
                                                        <td><?php echo $data['date_time']; ?></td>
                                                        
                                                    </tr>

                                                 <?php  $sr++; } ?>
                                                    
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- Records List End -->
                                    </div>
                                </section>
                                <!-- Main Content End -->

                                <!-- Main Footer Start -->
                                <?php include('includes/footer.php'); 
?>