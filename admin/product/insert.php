<?php
if(isset($_POST['submit'])){
    include 'Config.php';
    $product_name=$_POST['Pname'];
    $product_price=$_POST['Pprice'];
    $product_image=$_FILES['Pimage'];
    // print_r($product_image); // to check image location and image name
    $image_loc=$_FILES['Pimage']['tmp_name'];
    $image_name=$_FILES['Pimage']['name'];
    $image_des="Uploadimage/".$image_name;
    move_uploaded_file($image_loc,$image_des);
    $product_category=$_POST['Pages'];

    // insert Product 
    $sql ="INSERT INTO `tblproduct`(`PName`, `PPrice`, `PImage`, `PCategory`) 
    VALUES ('$product_name','$product_price','$image_des','$product_category')";
    mysqli_query($conn,$sql);
}
?>
