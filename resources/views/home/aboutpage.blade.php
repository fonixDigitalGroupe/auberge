<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>hotel bbc</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- bootstrap css -->
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <!-- style css -->
      <link rel="stylesheet" href="css/style.css">
      <!-- Responsive-->
      <link rel="stylesheet" href="css/responsive.css">
      <!-- fevicon -->
      <link rel="icon" href="images/fevicon.png" type="image/gif" />
      <!-- Scrollbar Custom CSS -->
      <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
      <!-- Tweaks for older IEs-->
      <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
   </head>
   <!-- body -->
   <body class="main-layout">
      <!-- loader  -->
      <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#"/></div>
      </div>
      <!-- end loader -->
      <!-- header -->

        @include('home.header')
         <!-- header inner -->
        
                      
      <!-- end header inner -->
      <!-- end header -->
      <div class="back_re">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="title">
                     <h2>A propos de nous</h2>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- about -->
      <div class="about">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-5">
        <div class="titlepage">
          <h2 class="d-none d-md-block">A propos de nous</h2>
          <div class="d-md-none d-block">
            
            <div class="about_img">
             <figure><img src="images/WhaRestauranr.jpg" alt="#" style="margin-bottom: 20px;"/></figure>

            </div>
          </div>
          <p class="margin_0">Situé à Bignona, au Sénégal, le Complexe Moderne BBC offre une expérience unique de détente et de divertissement. Profitez d'une connexion Wi-Fi gratuite pour rester connecté et partager vos moments inoubliables avec vos proches. Les chambres confortables sont équipées de climatiseurs pour un sommeil paisible, de tables de travail pour les professionnels, de salles de bains modernes pour une hygiène parfaite et de balcons privés offrant une vue imprenable sur les environs. Le restaurant propose une cuisine variée et savoureuse, préparée avec des ingrédients frais et locaux, tandis que le bar vous permet de déguster une large sélection de boissons, des cocktails aux boissons fraîches. Pour les amateurs de danse, des cours peuvent être organisés sur place avec des instructeurs expérimentés. La discothèque est également à votre disposition pour des nuits inoubliables, avec une sélection de musique variée et des animations régulières.
 </p>
          <a class="read_more" href="{{ url('/') }}">Retour</a>
        </div>
      </div>
      <div class="col-md-7 d-none d-md-block">
        <div class="about_img">
          <figure><img src="images/WhaRestauranr.jpg" alt="#"/></figure>
        </div>
      </div>
    </div>
  </div>
</div>

      <!-- end about -->
      @include('home.gallery')>
      
      <!--  footer -->
      @include('home.footer')>
      <!-- end footer -->
      <!-- Javascript files-->
      <script src="js/jquery.min.js"></script>
      <script src="js/bootstrap.bundle.min.js"></script>
      <script src="js/jquery-3.0.0.min.js"></script>
      <!-- sidebar -->
      <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
      <script src="js/custom.js"></script>
   </body>
</html>