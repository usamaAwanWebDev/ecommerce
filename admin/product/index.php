<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecomerece</title>
    <!--Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 m-auto border border-primary mt-5">
                <form action="insert.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <p class="text-center fw-bold fs-3 text-warning">Product Detail:</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="Pname" class="form-control" placeholder="Enter Product Name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Price</label>
                        <input type="text" name="Pprice" class="form-control" placeholder="Enter Produc Price">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Add Product:</label>
                        <input type="file" name="Pimage" class="form-control" placeholder="Enter Produc Price">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select Page Category</label>
                        <select name="Pages" class="form-select" aria-label="Default select example">
                            <option value="Home">Home</option>
                            <option value="Laptop">Laptop</option>
                            <option value="Bag">Bag</option>
                            <option value="Mobile">Mobile</option>
                        </select>
                        <button name="submit"
                            class="bg-danger fs-4 fw-4 fw-bold my-3 form-control text-white">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--Fetch Data here -->
    <div class="container">
        <div class="row">
            <div class="col-md-6 m-auto">
                <!-- fetch Data  -->
                <table class="table border border-warning table-hover my-5">
                    <thead>
                        <th class="bg-dark text-white">Id</th>
                        <th class="bg-dark text-white">Name</th>
                        <th class="bg-dark text-white">Price</th>
                        <th class="bg-dark text-white">Image</th>
                        <th class="bg-dark text-white">Category</th>
                        <th class="bg-dark text-white">Delete</th>
                    </thead>

                    <tbody>
                        <?php
                        include 'Config.php';
                        $Reocde = mysqli_query($conn, "SELECT*FROM `tblproduct`");
                        while ($row = mysqli_fetch_array($Reocde))
                            echo "
                           <tr>
                <td>$row[id]</td>
                <td>$row[PName]</td>
                <td>$row[PPrice]</td>
                <td><img src='$row[PImage]' height='90px' width='200px'></td>
                <td>$row[PCategory]</td>
            </tr>
                    ";
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>