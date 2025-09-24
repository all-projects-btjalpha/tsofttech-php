<?php include('includes/header.php');
 include('config.php')  ?>
<link rel="stylesheet" href="assets/vendors/select2/select2.min.css">
<link rel="stylesheet" href="assets/vendors/dropify/dist/dropify.min.css">
<link rel="stylesheet" href="assets/vendors/datatables.net-bs5/dataTables.bootstrap5.css">


<div class="row">
    <div class="col-md-12 justify-content-between  mb-3 stretch-card align-items-center">
        
        <h5 class="card-title">BLOGS LIST</h5>
        <a href="index.php" class="btn btn-primary">Back To Home</a>
    </div>

    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table id="" class="SrbdataTable table table-striped  table-bordered nowrap" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>S.NO</th>
                                <th>Blog Token</th>
                                <th>Blog Name</th>
                                <th>Created at</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody class="">
                            <?php
                            $i = "1";
                            while ($blogQuerData = mysqli_fetch_array($blogQuer)) {
                            ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= $blogQuerData['blog_token']; ?></td>
                                    <td><?= $blogQuerData['blog_title']; ?></td>
                                    <td><?= $blogQuerData['ins_date'] . ' ' . $blogQuerData['ins_time']; ?></td>
                                    <td>
                                        <div class="form-group">
                                            <select name="blogSts" class="form-control" data-id="<?= $blogQuerData['id']; ?>" id="blogSts">
                                                <option value="active" <?= ($blogQuerData['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                                <option value="inactive" <?= ($blogQuerData['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                        if ($blogQuerData['publish'] == 'not_published') {
                                        ?>
                                            <a href="javascript:;" id="blogPublished" data-token="<?= $blogQuerData['blog_token']; ?>" class="btn btn-primary">Publish Blog</a>
                                        <?php
                                        } else {
                                        ?>
                                            <a href="edit-blog.php?<?=$urltoken.$urltoken?>&&token=<?= $blogQuerData['blog_token']; ?>&&<?=$urltoken.$urltoken?>" class="mx-1 btn btn-primary"><i class="fa fa-md fa-edit"></i> </a>
                                            <a href="javascript:;" class="mx-1 btn btn-danger blgDltBtn" data-id="<?= $blogQuerData['id']; ?>" ><i class="fa fa-md fa-trash"></i> </a>
                                        <?php
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php
                            };
                            ?>


                        </tbody>

                    </table>

                </div>

            </div>
        </div>
    </div>
</div>



<?php include('includes/footer.php'); ?> 
<script src="assets/vendors/select2/select2.min.js"></script>
<script src="assets/vendors/dropify/dist/dropify.min.js"></script>
<script src="js/action.js"></script>