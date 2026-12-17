<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Home Page</title>
    <!--Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Font Awesome Cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css"
        integrity="sha512-ApSLB1Pd3/bZN8fWB/RG9YhN/7bd9Hkf3AGaE2mPfebjrxagjuBtx2GcgdqIlJkUzwylBo61r9Xa9NmgBI0swA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<?php
session_start();
if(!$_SESSION["admin"]){
    header("location:form/login.php");
}
 ?>
<body>
    <header>
          <!-- NavBar Component -->
    <nav class="navbar navbar-light bg-dark">
        <div class="container-fluid text-white">
            <a class="navbar-brand text-white"><h1>MyStore</h1></a>
            <span>
                <i class="fas fa-user-shield"></i>
                Hello,<?php echo $_SESSION['admin'];?>
                <i class="fas fa-sign-out-alt"></i>
                <a href="form/logout.php" class="text-decoration-none text-white">Logout</a>
                <a href="" class="text-decoration-none text-white">UserPanel</a>
            </span>
</div>
    </nav>
    <div>
        <h2 class="text-center">Dashboard</h2>
    </div>
    <div class="col-md-6 bg-danger text-center m-auto">
        <a href="product/index.php" class="text-decoration-none text-white fs-4 fw-bold px-5">Add Post</a>
        <a href="" class="text-decoration-none text-white fs-4 fw-bold px-5">Users</a>
    </div>
    </header>

  

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>