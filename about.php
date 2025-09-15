<?php

//@include 'config.php';

include 'config.php'; 

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="heading">
    <h3>about us</h3>
    <p> <a href="index.php">home</a> / about </p>
</section>

<section class="about">

    <div class="flex">

        <div class="image">
            <img src="images/about-img-1.jpg" alt="">
        </div>

        <div class="content">
            <h3>why choose us?</h3>
            <p> At Spices, we bring the world’s finest spices straight to your kitchen. Sourced directly from trusted farms and regions known for their rich spice 
                heritage, our products are 100% pure, fresh, and free from additives. We believe in quality you can taste—carefully curated, hygienically packed, and 
                delivered right to your door. With secure online ordering, fast shipping, and exceptional customer support, we make it easy to add flavor and authenticity to every meal.

</p>
            <a href="shop.php" class="btn">shop now</a>
        </div>

    </div>

    <div class="flex">

<div class="content">
    <h3>what we provide?</h3>
    <p> We offer a wide range of premium-quality spices, herbs, and seasoning blends sourced from the best farms around the world. Whether you're looking for everyday
         essentials like turmeric and cumin or exotic finds like saffron and star anise, we've got you covered. Our products are freshly ground, preservative-free, and
          packed to lock in natural aroma and flavor. From whole spices to fine powders, we provide everything you need to bring authentic taste to your kitchen—delivered 
          quickly and safely to your doorstep.</p>
    <a href="contact.php" class="btn">contact us</a>
</div>

<div class="image">
    <img src="images/about-img-2.jpg" alt="">
</div>

</div>

<div class="flex">

<div class="image">
    <img src="images/about-img-3.jpg" alt="">
</div>

<div class="content">
    <h3>who we are?</h3>
    <p> We are passionate spice enthusiasts dedicated to bringing you the finest flavors from around the world. At Spices, we believe that great cooking 
        starts with great ingredients. That’s why we partner directly with trusted farmers and suppliers to source high-quality, ethically harvested spices. With a 
        deep respect for tradition and a commitment to quality, our mission is to make authentic, flavorful cooking accessible to every home. We're more than just a 
        spice store—we're your partner in culinary exploration.</p>
    <a href="#reviews" class="btn">clients reviews</a>
</div>

</div>

</section>

<section class="reviews" id="reviews">

<h1 class="title">client's reviews</h1>

<div class="box-container">

<div class="box">
    <img src="images/pic-1.jpg" alt="">
    <p>Excellent quality! The aroma and freshness of the spices are far better than anything I've found in local stores. </p>
    <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
    </div>
    <h3>kinuri amaya</h3>
</div>

<div class="box">
    <img src="images/pic-2.png" alt="">
    <p>Fast delivery and beautifully packaged. You can tell they care about their products and customers. </p>
    <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
    </div>
    <h3>david fernando</h3>
</div>

<div class="box">
    <img src="images/pic-3.png" alt="">
    <p>I ordered garam masala and turmeric — both were incredibly flavorful and made a huge difference in my cooking! </p>
    <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
    </div>
    <h3>ayesh rathnayake</h3>
</div>

<div class="box">
    <img src="images/pic-4.jpg" alt="">
    <p>Loved the variety! It's great to finally find rare spices like black cardamom and Kashmiri chili in one place. </p>
    <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
    </div>
    <h3>vinu perera</h3>
</div>

<div class="box">
    <img src="images/pic-5.jpg" alt="">
    <p>Customer service was very responsive when I had a question about my order. Highly recommend! </p>
    <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
    </div>
    <h3>upeka ranasinghe</h3>
</div>

<div class="box">
    <img src="images/pic-6.png" alt="">
    <p>Absolutely amazing spices—fresh, aromatic, well-packaged, and delivered fast. Highly recommend this online store!
 </p>
    <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
    </div>
    <h3>srimali fonseka</h3>
</div>

</div>

</section>











<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>