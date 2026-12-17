<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    
    <?php
    include("header.php");
    ?>
    <div class="container-fluid">
        <div class="col-md-12">
            <div class="row">
                <h1 class="text-warning font-monospace text-center">Home</h1>
                <?php
                include("Config.php");
                $Reocde = mysqli_query($conn, "select*from tblproduct");
                while ($row = mysqli_fetch_array($Reocde)) {
                    echo "
                    <div class='col-md-6 col-lg-4'>
            <div class='card m-auto' style='width: 18rem; aligin-item:center justified-content:center'>
  <img src='../admin/product/$row[PImage]' class='card-img-top'>
  <div class='card-body'>
    <h5 class='card-title'>$row[PName]</h5>
    <p class='card-text'>$row[PPrice]</p>
    <input type='number' value= 'min='1' max='10'' placeholder='Quantity'><br><br>
    <input type='submit' class='btn btn-warning w-100' value= 'Add to Cart'><br><br>
  </div>
</div>
</div>
        ";
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>