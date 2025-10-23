<?php include_once 'data.php'; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $aboutus; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" type="text/css" href="style.css">
  </head>
  <body>
    <?php include_once 'navbar.php'; ?>
    <main class = "container my-5">
     
      <div class="about">
  <h1>About Us</h1>
  <p>Welcome to our CLOTHES SHOP, where fashion meets meaning.Here we believe that clothing is more than just something you wear—it's a canvas for self-expression, a reflection of your story, and a way to connect with the world around you.</p>
</div>
<div class="text">
  <h1>Our Story</h1>
  <p>Clothes shop was founded in 2017 by Emma Rivera, a young, passionate designer with a deep love for fashion and storytelling. After years of working in various fashion houses and honing her skills, Emma decided to pursue her dream of creating a clothing brand that wasn’t just about selling clothes but about creating meaningful, sustainable pieces that people could connect with.</p>
</div>
<img src="https://media.istockphoto.com/id/1424987910/photo/coworkers-with-stacked-hands-at-the-office.jpg?s=612x612&w=0&k=20&c=VRcFD0Im7myc70YBar1YLBSPL-CtYzenVyd4XRhloQ8=" width="1300px">
  
  <h1 class="mn">Our Team</h1>
  <div  class = "d-flex justify-content-around flex-wrap">
  <div class="card" style="width: 18rem;">
  <img src="https://t4.ftcdn.net/jpg/01/67/07/95/360_F_167079543_Rk1lsNYGxsfbJHXqM4y7voo3cmm1DcpV.jpg" class="card-img-top" alt="..." height="400px">
  <div class="card-body">
    <h5 class="card-title">Emma Rivera</h5>
    <p class="card-text">Founder</p>
    <a href="#" class="btn btn-primary">Connect</a>
  </div>
</div>
 
  <div class="card" style="width: 18rem;">
  <img src="https://thumbs.dreamstime.com/b/passport-photo-laughing-caucasian-man-isolated-white-background-cut-out-passport-photo-laughing-caucasian-man-275801697.jpg" class="card-img-top" alt="..." height="400px">
  <div class="card-body">
    <h5 class="card-title">John Smith</h5>
    <p class="card-text">Manager</p>
    <a href="#" class="btn btn-primary">Connect</a>
  </div>
</div>

  <div class="card" style="width: 18rem;">
  <img src="https://thumbs.dreamstime.com/b/biometric-passport-photo-young-blond-woman-neutral-facial-expression-biometric-passport-photo-young-woman-138523258.jpg" alt="..." height="400px">
  <div class="card-body">
    <h5 class="card-title">Ann Jonson</h5>
    <p class="card-text">Manager 2</p>
    <a href="#" class="btn btn-primary">Connect</a>
  </div>
</div>

</div>
    </main>
    <?php include_once 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>