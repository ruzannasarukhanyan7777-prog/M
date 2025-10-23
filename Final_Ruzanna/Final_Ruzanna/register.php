<?php include_once 'data.php'; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $register; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" type="text/css" href="style.css">
  </head>
  <body>
    <?php include_once 'navbar.php'; ?>
    <main class = "container my-5">
      <?php 
      if (isset($_GET['error'])) {
        ?>
       <div class="alert alert-danger" role="alert">
         <?php echo $_GET['error']; ?>
       </div>
     <?php } ?>

      <form action="action.php" method="POST" class="login-form">
  <div class="mb-3">
    <label for="exampleInputFirstname" class="form-label">Firstname</label>
    <input type="text" class="form-control" id="exampleInputEmail1" required name="Firstname">
    </div>
  <div class="mb-3">
    <label for="exampleInputLastname" class="form-label">Lastname</label>
    <input type="text" class="form-control" id="exampleInputPassword1" required name="Lastname">
  </div>

<div class="mb-3">
    <label for="exampleInputBday" class="form-label">Birthday date</label>
    <input type="date" class="form-control" id="exampleInputPassword1" required name="Bday">
  </div>
   <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" class="form-control" id="exampleInputEmail1" required name="email">
    </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Password</label>
    <input type="password" class="form-control" id="exampleInputPassword1" required name="password">
  </div>
 <button type="submit" class="btn btn-p" name="register">Register</button>
</form>

  <div class="mt-5 btn-linkk">
    <a href="login.php" class="btn btn-link text-center">Already have an account?</a>
 </div>

    </main>
    <?php include_once 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>