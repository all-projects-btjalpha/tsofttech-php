<?php
 include('../../config.php');

if (isset($_POST['add_car']) && $_POST['add_car'] == "car_add") {

    $category =  mysqli_real_escape_string($con, $_POST['category']);
    $title =  mysqli_real_escape_string($con, $_POST['title']);

    $price =  mysqli_real_escape_string($con, $_POST['price']);
    $car_cc =  mysqli_real_escape_string($con, $_POST['car_cc']);
    $car_type =  mysqli_real_escape_string($con, $_POST['car_type']);
    $fuel_type =  mysqli_real_escape_string($con, $_POST['fuel_type']);
    $passenger =  mysqli_real_escape_string($con, $_POST['passenger']);

    $carimg = $_FILES['car_img'];
    $FileExt = explode('.', $carimg['name'])[1];
    $FileExtName = 'car_' . round(microtime(true)) . '.' . $FileExt;

    $desciption =  mysqli_real_escape_string($con, $_POST['description']);
    $Ins_d = date('Y/m/d');
    $Ins_t = date("h:i:s");

    $addcarQ = mysqli_query($con, "INSERT INTO `cars`(`category`, `title`, `price`,  `car_cc`, `car_type`, `fuel_type`,`passenger`,`image`,`description`,`date`,`time`) VALUES ('$category', '$title', '$price', '$car_cc','$car_type', '$fuel_type', '$passenger','$FileExtName','$desciption', '$Ins_d', '$Ins_t' )");
    if ($addcarQ) {

        $data['url'] = "car_list.php";
        $data['message'] = 'Car Submitted Successfully';
        $data['status'] = true;
        move_uploaded_file($carimg['tmp_name'], "../../media/images/cars/" . $FileExtName);
    }
}


if (isset($_POST['type']) && $_POST['type'] == "blg_dlt") {
    $blogid = $_POST['blogid'];
    $dltBlogPublQ = mysqli_query($con, "UPDATE `blogs` SET `trash`='1' WHERE `id`='$blogid' ");
    $data['message'] = 'Blog deleted Successfully';
    $data['status'] = true;
}

if (isset($_POST['type']) && $_POST['type'] == "blg_sts") {
    $id = $_POST['id'];
    $sts = $_POST['sts'];
    $dltBlogPublQ = mysqli_query($con, "UPDATE `blogs` SET `status`='$sts' WHERE `id`='$id' ");
    $data['message'] = 'Blog Status Changed Successfully';
    $data['status'] = true;
}

if (isset($_POST['blogtype']) && $_POST['blogtype'] == "editblogtype") {

    $blogtoken = $_POST['blogtoken'];
    $bloGname =  mysqli_real_escape_string($con, $_POST['bloGname']);
    $blogContent =  mysqli_real_escape_string($con, $_POST['blogContent']);
    $dir = "../../media/blog_media/";
    $updateBlogQuery = '';
    $updateBlogQuery .= "UPDATE `blogs` SET `blog_title`='$bloGname',`blog_desc`='$blogContent' ";

    if (!empty($_FILES['blogImg']['name'])) {
        $blogImg  = $_FILES['blogImg'];
        $FileExt = explode('.', $blogImg['name'])[1];
        $FileExtName = 'blog_' . $urltokenshort . '.' . $FileExt;
        $FileExtName2 = 'blog_' . $urltokenshort . 'co.' . $FileExt;
        move_uploaded_file($blogImg['tmp_name'], "../../media/blog_media/" . $FileExtName2);
        $updateBlogQuery .=  ",`blog_img`= '$FileExtName'";
    }

    $updateBlogQuery .=  "WHERE `blog_token` = '$blogtoken'";

    $updateBlogQueryR = mysqli_query($con, $updateBlogQuery);
    if ($updateBlogQueryR) {
        if (!empty($_FILES['blogImg']['name'])) {
            unlink($dir . $FileExtName2);
        }
        $data['status'] = true;
        $data['message'] = 'Blog Edited Successfully..';
    }
}
echo json_encode($data);
