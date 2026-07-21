<?php
// Fallback values in case meta variables are not set
$meta_title = $meta_title ?? "sreesphere-Spiritual Healing, Meditation & Wellness Retreats";
$meta_description = $meta_description ?? "Transform your life with spiritual healing, meditation, and retreats at sreesphere. Discover theta healing courses and guidance for inner peace.";
$meta_keywords = $meta_keywords ?? "sreesphere, spiritual healing, meditation, theta healing, chakra healing, reiki, holistic wellness, spiritual retreats, mindfulness, spiritual enlightenment";
$meta_image = $meta_image ?? "./assets/images/logo/sreesphere.png";
$meta_url = $meta_url ?? "";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $meta_title; ?></title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./css/styles.css" rel="stylesheet">
    <link rel="icon" href="<?php echo $meta_image; ?>" type="image/x-icon">
    
    <link rel="canonical" href="https://sreesphere.com<?php echo $meta_url; ?>">
    <meta name="theme-color" content="#e71a5f">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Rajneeta">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Sreesphere">


    <!-- Hreflang Tags for Alternate Languages -->
    <link rel="alternate" hreflang="en" href="https://sreesphere.com<?php echo $meta_url; ?>">
    <!--<meta http-equiv="refresh" content="30">-->





    <!-- Title -->
    <title><?php echo $meta_title; ?></title>
    <!-- Basic Meta Tags -->
    <meta name="description" content="<?php echo $meta_description; ?>">
    <meta name="keywords" content="<?php echo $meta_keywords; ?>">
    <meta name="author" content="sreesphere - one of the best healing and meditation center ">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo $meta_title; ?>">
    <meta property="og:description" content="<?php echo $meta_description; ?>">
    <meta property="og:url" content="<?php echo $meta_url; ?>">
    <meta property="og:image" content="https://www.sreesphere.com/<?php echo $meta_image; ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">
    <!--<meta property="og:site_name" content="<?php echo $meta_url; ?>">-->

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $meta_title; ?>">
    <meta name="twitter:description" content="<?php echo $meta_description; ?>">
    <meta name="twitter:image" content="<?php echo $meta_image; ?>">
    <!--<meta name="twitter:site" content="@YourTwitterHandle">-->

    <!-- SEO Meta Tags -->
    


    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebPage",
      "name": "<?php echo $meta_title; ?>",
      "description": "<?php echo $meta_description; ?>",
      "url": "<?php echo $meta_url; ?>",
      "image": "<?php echo $meta_image; ?>"
    }
    </script>



    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>

<body>


    <!-- navbar -->
    <nav>

        <a href="https://wa.me/917626952666?text=Hello, Rajneeta! May i know more about your courses and services?" hreflang="en" target="__blank" class="whatsapp">
            <img src="./assets/images/products/whatsapp.svg"  alt="rajneeta"/>
        </a>

        <div class="fixed top-0 left-0 h-screen w-screen flex justify-center items-center mix-blend-multiply zIndexNegative  ">
            <img src="./assets/images/globals/sre-yantra.png" alt="sreesphere"
                alt="sreesphere-Spiritual Healing, Meditation & Wellness Retreats"
                title="sreesphere-Spiritual Healing, Meditation & Wellness Retreats"
                class="max-h-[80%] max-w-[80%] w-auto h-auto md:max-h-[400px] md:max-w-[400px] opacity-20" />
        </div>

        <div
            class="w-full h-[70px] shadow-lg fixed top-0 px-5 md:px-[5%] flex justify-between items-center py-1 bg-white z-[99]">

            <a href="./" hreflang="en">
                <img src="./assets/images/logo/sre sphere logo.jpg" class="max-h-[60px] rounded-full" alt="sre-sphere" />
            </a>

            <div class="hidden gap-7 font-semibold md:flex text-primary">
                <a hreflang="en" href="./" class="group duration-300 hover:text-gray-600">
                    <sup><i class="fa-solid fa-star-of-david duration-300 group-hover:rotate-45"></i></sup>
                    <span>Home </span>
                </a>
                <a hreflang="en" href="./retreats.php" class="group duration-300 hover:text-gray-600">
                    <sup><i class="fa-solid fa-star-of-david duration-300 group-hover:rotate-45"></i></sup>
                    <span>Retreats </span>
                </a>
                <a hreflang="en" href="./theta-healing.php" class="group duration-300 hover:text-gray-600">
                    <sup><i class="fa-solid fa-star-of-david duration-300 group-hover:rotate-45"></i></sup>
                    <span>Theta </span>
                </a>
                <a hreflang="en" href="./courses.php" class="group duration-300 hover:text-gray-600">
                    <sup><i class="fa-solid fa-star-of-david duration-300 group-hover:rotate-45"></i></sup>
                    <span>Courses </span>
                </a>
                <a hreflang="en" href="./about-us.php" class="group duration-300 hover:text-gray-600">
                    <sup><i class="fa-solid fa-star-of-david duration-300 group-hover:rotate-45"></i></sup>
                    <span>About Us </span>
                </a>
                <a hreflang="en" href="./contact-us.php" class="group duration-300 hover:text-gray-600">
                    <sup><i class="fa-solid fa-star-of-david duration-300 group-hover:rotate-45"></i></sup>
                    <span>Contact Us </span>
                </a>
            </div>


            <div class="hidden gap-5 text-2xl md:flex">
                <a hreflang="en" href="https://www.facebook.com/share/1Xbjwcegd5/" target="__black">
                    <i class="fa-brands fa-facebook text-blue-500 drop-shadow-md"></i>
                </a>
                <a hreflang="en" href="https://www.instagram.com/sree.soul.essence.energy?igsh=ZmkwdDNjNmV0Zjhk" target="__black">
                    <i class="fa-brands fa-instagram text-pink-500 drop-shadow-md"></i>
                </a>
            </div>

            <div class="text-3xl text-primary cursor-pointer md:hidden drop-shadow-sm" id="menu-toggle">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>



        <section
            class="w-screen h-screen bg-white bg-opacity-50 fixed top-0 left-[-120%] shadow-[10px_10px_10px_rgba(100,100,100,.6)] border-5px border-transparent backdrop-blur-sm md:hidden duration-500 z-[99]"
            id="sliding-menu">

            <div class="w-[35px] h-[35px] bg-primary shadow-md shadow-primary text-xl flex justify-center items-center absolute top-1 right-5 rounded-full text-white cursor-pointer"
                id="close_sliding_menu">
                <i class="fa-solid fa-xmark"></i>
            </div>

            <div
                class="w-[80%] h-full overflow-y-auto flex flex-col gap-7 text-[calc(30px+1vw)] bg-white p-8 shadow-[10px_10px_10px_rgba(100,100,100,.1)]">

                <a hreflang="en" class="duration-300 hover:pl-5 hover:text-primary" href="./"> Home </a>
                <a hreflang="en" class="duration-300 hover:pl-5 hover:text-primary" href="./retreats.php">Retreats </a>
                <a hreflang="en" class="duration-300 hover:pl-5 hover:text-primary" href="./theta-healing.php">
                    Theta
                </a>
                <a hreflang="en" class="duration-300 hover:pl-5 hover:text-primary" href="./courses.php"> Courses </a>
                <a hreflang="en" class="duration-300 hover:pl-5 hover:text-primary" href="./blogs.php"> Blogs </a>
                <a hreflang="en" class="duration-300 hover:pl-5 hover:text-primary" href="./about-us.php"> About Us </a>
                <a hreflang="en" class="duration-300 hover:pl-5 hover:text-primary" href="./contact-us.php"> Contact Us </a>
            </div>

        </section>




    </nav>