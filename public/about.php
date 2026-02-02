<?php

include 'components/connect.php';

session_start();

// restore user id from cookie if session is empty but cookie exists
if(!isset($_SESSION['user_id']) && isset($_COOKIE['user_id'])){
   $_SESSION['user_id'] = $_COOKIE['user_id'];
}

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:login.php');
   exit();
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<!-- header section starts  -->
<?php include 'components/user_header.php'; ?>
<!-- header section ends -->

<div class="heading">
   <h3>about us</h3>
   <p><a href="home.php">home</a> <span> / about</span></p>
</div>

<!-- about section starts  -->

<section class="about">

   <div class="row">

      <div class="image">
         <img src="images/about-img.svg" alt="">
      </div>

      <div class="content">
         <h3>why choose us?</h3>
         <p> Because hunger doesn’t follow a 9-to-5 schedule. Whether you’re pulling an all-nighter, gaming with the squad, or just craving a midnight feast, CraveBite is here to keep the kitchen open when everyone else hits "snooze." We deliver your favorites hot and fresh, right when you need them most. </p>
         <a href="menu.php" class="btn">our menu</a>
      </div>

   </div>

</section>

<!-- about section ends -->

<!-- steps section starts  -->

<section class="steps">

   <h1 class="title">simple steps</h1>

   <div class="box-container">

      <div class="box">
         <img src="images/step-1.png" alt="">
         <h3>choose order</h3>
         <p>Pick your midnight craving from our curated list of late-night spots. Whether it’s a greasy burger, spicy noodles, or a sweet treat, our easy to navigate menu makes finding your fix a breeze even at 5 AM.</p>
      </div>

      <div class="box">
         <img src="images/step-2.png" alt="">
         <h3>fast delivery</h3>
         <p> While the city sleeps, we move. Our dedicated night-owl delivery team knows the shortcuts to get your food to your door while it’s still piping hot. No traffic, no delays, just your food delivered in record time. </p>
      </div>

      <div class="box">
         <img src="images/step-3.png" alt="">
         <h3>enjoy food</h3>
         <p>The best part of the night has arrived! Tuck into your fresh, delicious meal from the comfort of your couch or gaming chair. With CraveBite, satisfying your late-night hunger has never tasted this good. </p>
      </div>

   </div>

</section>

<!-- footer section starts  -->
<?php include 'components/footer.php'; ?>
<!-- footer section ends -->=






<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>


</script>

</body>
</html>