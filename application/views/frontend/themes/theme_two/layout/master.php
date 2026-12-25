<!doctype html>
<html lang="bn">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>IRONPULSE Fitness</title>
        <link rel="stylesheet" href="<?= base_url(); ?>static/themes/theme_two/assets/vendor/bootstrap.min.css" />
        <link rel="stylesheet" href="<?= base_url(); ?>static/themes/theme_two/assets/vendor/bootstrap-icons.min.css" />
        <link rel="stylesheet" href="<?= base_url(); ?>static/themes/theme_two/assets/css/style.css" />
        <link rel="stylesheet" href="<?= base_url(); ?>static/themes/theme_two/assets/css/app.css" />
    </head>
    <body>
        <span id="top"></span>
        <div class="topbar">
            <div class="container">
                <div class="top-in">
                    <div class="infos">
                        <a class="info i-call" href="tel:+8801700000000"
                            ><i class="bi bi-telephone-fill"></i
                            ><span><small>কল করুন</small><b>01700-000000</b></span></a
                        >
                        <a class="info i-mail" href="mailto:info@ironpulse.example"
                            ><i class="bi bi-envelope-fill"></i
                            ><span><small>ইমেইল করুন</small><b>info@ironpulse.example</b></span></a
                        >
                        <div class="info i-time">
                            <i class="bi bi-clock-fill"></i
                            ><span><small>শনি–বৃহঃ ৬টা–২৩টা · শুক্র ১৫টা–২২টা</small><b>সপ্তাহে ৭ দিন খোলা</b></span>
                        </div>
                    </div>
                    <div class="top-right">
                        <div class="social">
                            <a
                                href="https://facebook.com"
                                target="_blank"
                                rel="noopener"
                                aria-label="facebook"
                                class="s-facebook"
                                ><i class="bi bi-facebook"></i></a
                            ><a
                                href="https://instagram.com"
                                target="_blank"
                                rel="noopener"
                                aria-label="instagram"
                                class="s-instagram"
                                ><i class="bi bi-instagram"></i></a
                            ><a
                                href="https://youtube.com"
                                target="_blank"
                                rel="noopener"
                                aria-label="youtube"
                                class="s-youtube"
                                ><i class="bi bi-youtube"></i></a
                            ><a
                                href="https://tiktok.com"
                                target="_blank"
                                rel="noopener"
                                aria-label="tiktok"
                                class="s-tiktok"
                                ><i class="bi bi-tiktok"></i></a
                            ><a
                                href="https://wa.me/8801700000000"
                                target="_blank"
                                rel="noopener"
                                aria-label="whatsapp"
                                class="s-whatsapp"
                                ><i class="bi bi-whatsapp"></i
                            ></a>
                        </div>
                        <a class="btn-login" href="<?= base_url(); ?>login"><i class="bi bi-person-circle"></i> লগ ইন</a>
                    </div>
                </div>
            </div>
        </div>

       <?php include(APPPATH . 'views/frontend/themes/theme_two/layout/header.php'); ?>
  <?php include(APPPATH . 'views/frontend/themes/theme_two/layout/mobile_menu.php'); ?>
        
          <?php
        if(isset($content)){
          echo $content;
        }
        
        ?>
      
 <?php include(APPPATH . 'views/frontend/themes/theme_two/layout/footer.php'); ?>
        <nav class="mobilebar d-md-none" aria-label="দ্রুত মেনু">
            <a class="mb-item" href="tel:+8801700000000"><i class="bi bi-telephone-fill"></i><span>কল</span></a
            ><a class="mb-home" href="<?= base_url(); ?>" aria-label="হোম"><i class="bi bi-house-door-fill"></i></a
            ><a class="mb-item" href="<?= base_url(); ?>join"><i class="bi bi-person-plus-fill"></i><span>ভর্তি</span></a>
        </nav>
        <a class="totop" href="#top" aria-label="উপরে যান"><i class="bi bi-arrow-up"></i></a>
     
        <div class="lb" id="video" role="dialog" aria-label="ভিডিও">
            <div class="lb-top">
                <span>IRONPULSE ইন্ট্রো</span
                ><a class="lb-btn" href="#!" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
            </div>
            <div class="lb-stage">
                <video
                    controls
                    muted
                    loop
                    playsinline
                    preload="none"
                    poster="img/tour-poster.jpg"
                    src="img/tour.mp4"
                ></video>
            </div>
        </div>
    </body>
</html>
