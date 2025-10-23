<?php include_once 'data.php'; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $single; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
 <link rel="stylesheet" type="text/css" href="style.css">

  </head>
  <body>
    <?php include_once 'navbar.php'; ?>
    <main class = "container my-5">
     <?php 
     $product_id = $_GET['id'];

     foreach ($hagustner as $key => $apranq) {
       if ($product_id == $apranq['id']) {
        $hagust_data = $apranq;
       }
     }

      ?>
      <div class="row">
        <div class="col-md-6">
          <img src="<?php echo $hagust_data['nkari_hasce'] ?>" width="100%">
        </div>
        <div class = "col-md-6">
          <h1><?php echo $hagust_data['anun'] ?></h1>
           <h4><?php echo $hagust_data['gin'] ?>$</h4>
            <p><?php echo $hagust_data['info'] ?></p>
            <a href="#" class="btn btn-2 ">Buy</a>
        </div>
      </div>
    </main>
    <?php include_once 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>