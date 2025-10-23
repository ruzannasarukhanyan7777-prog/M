<?php include_once 'data.php'; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $shop_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" type="text/css" href="style.css">
  </head>
  <body>
    <?php include_once 'navbar.php'; ?>
    <main class = "container my-5">
     <div class = "d-flex justify-content-around flex-wrap">
      <?php  
      foreach ($hagustner as $key => $apranq) {
        
      ?>
       <div class="card mt-5" style="width: 18rem;">
  <img src="<?php echo $apranq['nkari_hasce'] ?>" class="card-img-top" alt="..." height="400px">
  <div class="card-body">
    <h5 class="card-title"><?php echo $apranq['anun'] ?></h5>
    <p class="card-text"><?php echo $apranq['gin']?>$</p>
    <a href="single.php?id=<?php echo $apranq['id']?>" class="btn btn-card">Read More</a>
  </div>
</div>
<?php } ?>
     </div>

    </main>
    <?php include_once 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>