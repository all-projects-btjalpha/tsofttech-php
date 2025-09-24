<?php
include('../../config.php');

// Handle Add Car Category Request
if (isset($_POST['add_car_category']) && $_POST['add_car_category'] == "category_add") {

    $category_name = mysqli_real_escape_string($con, $_POST['category_name']);
    $car_type = mysqli_real_escape_string($con, $_POST['car_type']);
    
    // Handle file upload
    $category_image = $_FILES['category_image'];
    $fileExt = explode('.', $category_image['name'])[1];
    $fileName = 'category_' . round(microtime(true)) . '.' . $fileExt;

    // Insert query to add car category (without description and status)
    $query = "INSERT INTO `car_category` (`category_name`, `car_type`, `image`) 
              VALUES ('$category_name', '$car_type', '$fileName')";

    $result = mysqli_query($con, $query);
    if ($result) {
        // Save the uploaded file
        move_uploaded_file($category_image['tmp_name'], "../../media/images/car_categories/" . $fileName);
        
        // Return success message and redirect URL
        $data['url'] = "car_category_list.php";
        $data['message'] = 'Car Category Added Successfully';
        $data['status'] = true;
    }
}

// Handle Delete Car Category Request (Soft delete removed, assuming actual deletion)
if (isset($_POST['type']) && $_POST['type'] == "category_delete") {
    $categoryId = mysqli_real_escape_string($con, $_POST['category_id']);
    
    $deleteQuery = "DELETE FROM `car_category` WHERE `id`='$categoryId'";
    $result = mysqli_query($con, $deleteQuery);
    
    if ($result) {
        $data['message'] = 'Car Category Deleted Successfully';
        $data['status'] = true;
    } else {
        $data['message'] = 'Error deleting car category';
        $data['status'] = false;
    }
}

// Handle Edit Car Category Request
if (isset($_POST['category_type']) && $_POST['category_type'] == "edit_category") {

    $categoryId = mysqli_real_escape_string($con, $_POST['category_id']);
    $category_name = mysqli_real_escape_string($con, $_POST['category_name']);
    $car_type = mysqli_real_escape_string($con, $_POST['car_type']);

    $updateQuery = "UPDATE `car_category` SET `category_name`='$category_name', `car_type`='$car_type'";

    // Check if a new image was uploaded
    if (!empty($_FILES['category_image']['name'])) {
        $category_image = $_FILES['category_image'];
        $fileExt = explode('.', $category_image['name'])[1];
        $fileName = 'car_categories' . round(microtime(true)) . '.' . $fileExt;
        
        move_uploaded_file($category_image['tmp_name'], "../../tadmin/media/images/car_categories/" . $fileName);

        $updateQuery .= ", `image`='$fileName'";
    }

    $updateQuery .= " WHERE `id`='$categoryId'";
    
    $result = mysqli_query($con, $updateQuery);
    if ($result) {
        $data['status'] = true;
        $data['message'] = 'Car Category Edited Successfully';
    } else {
        $data['status'] = false;
        $data['message'] = 'Error editing car category';
    }
}

// Return the response as JSON
echo json_encode($data);
?>
