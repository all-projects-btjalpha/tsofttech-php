<?php
require('../config.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
$data = array();

// session_start();
// print_r($_POST);
// print_r($_SESSION);exit();

$comboId = (isset($_POST['id'])) ? $_POST['id'] : NULL;

if($comboId != NULL)
{

$quantity = (isset($_POST['quantity'])) ? $_POST['quantity'] : 1;



if ($_POST['action'] == 'add') {
    
        if (isset($_SESSION['loginid'])) {

            $tableName = "add_combo_cart";
            $cart->count($tableName, "combo_id='" . $comboId . "'");

            $recordArr = array(
                "user_id" => $_SESSION['loginid'],
                "quantity" => ($quantity == "") ? 1 : $quantity,
                "combo_id" => $comboId,
            );

            $data['result'] = ($cart->save($tableName, $recordArr)) ? true : false;
        } else {
            if (isset($_SESSION['combo_products'])) {
                if (in_array($comboId, $_SESSION["combo_products"]['id'])) {
                    $key = array_search($comboId, $_SESSION['combo_products']['id']);
                    // $_SESSION["products"]['id'][] = $productId;  
                    $_SESSION["combo_products"]['qty'][$key] = $quantity;   ///// If Product ID already Present In array
                } else {
                    $_SESSION["combo_products"]['id'][] = $comboId;
                    $_SESSION["combo_products"]['qty'][] = $quantity;
                }
            } else {
                $_SESSION["combo_products"]['id'][] = $comboId;
                $_SESSION["combo_products"]['qty'][] = $quantity;
            }

           }
        }



//////// Remove Item From Cart ////////
if ($_POST['action'] == 'remove') {
  
  
    $data['result'] = ($cart->removeComboItemFromCart($comboId)) ? "Removed" : "Error Occur";
    $data['productButtonId'] = '#addCart' . $comboId;
}
//////// Remove Item From Cart ////////


}
$data['comboId'] = $comboId;

echo json_encode($data);
