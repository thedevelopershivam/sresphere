<?php
include_once("./backend/connection.php");
    $metaTag = mysqli_query($con, "SELECT file, metaKeywords, metaTitle, metaDescription FROM theta limit 1");
    if (mysqli_num_rows($metaTag) > 0) {
        $mr = mysqli_fetch_assoc($metaTag);
        $meta_image = "./assets/images/" . $mr['file'] ?? $meta_title; // Use default if null
        $meta_title = $mr['metaTitle'] ?? $meta_title; // Use default if null
        $meta_description = $mr['metaDescription'] ?? $meta_description;
        $meta_keywords = $mr['metaKeywords'] ?? $meta_keywords;
    }

else
{
    $meta_url = $_SERVER['REQUEST_URI'] != "www.sreesphere.com" ? $_SERVER['REQUEST_URI'] : "";
}


include_once("./header.php");
?>

<main>
    <section class="mt-70px bg-tertiary py-10">

        <div class="relative bg-bgTertiary">

            <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-20 py-16 text-center lg:text-left">
                <div class="grid grid-cols-1 lg:grid-cols-2 justify-center  items-center m-auto gap-12">

                    <div data-aos="fade-right" class="space-y-6">
                        <h1 class="text-5xl lg:text-6xl font-extrabold text-white leading-tight">
                            Discover the Power of
                            <span class="text-gray-300"> Theta Healing</span>
                        </h1>
                        <p class="text-lg lg:text-xl text-pink-100">
                            Heal your physical, emotional, and spiritual well-being by
                            tapping into the Theta brainwave state. Transform your beliefs
                            and unlock your true potential.
                        </p>
                        <ul class="space-y-3 text-lg lg:text-xl">
    <li class="flex items-center gap-3 justify-center lg:justify-start">
        <div class="w-12 h-12 bg-pink-500 rounded-full flex items-center justify-center">
            <span class="text-2xl text-white">🌿</span> <!-- Fixed Icon -->
        </div>
        <span class="text-white">Physical Level</span>
    </li>
    <li class="flex items-center gap-3 justify-center lg:justify-start">
        <div class="w-12 h-12 bg-pink-500 rounded-full flex items-center justify-center">
            <span class="text-2xl text-white">💖</span> <!-- Fixed Icon -->
        </div>
        <span class="text-white">Emotional Level</span>
    </li>
    <li class="flex items-center gap-3 justify-center lg:justify-start">
        <div class="w-12 h-12 bg-pink-500 rounded-full flex items-center justify-center">
            <span class="text-2xl text-white">✨</span> <!-- Fixed Icon -->
        </div>
        <span class="text-white">Spiritual Level</span>
    </li>
    <li class="flex items-center gap-3 justify-center lg:justify-start">
        <div class="w-12 h-12 bg-pink-500 rounded-full flex items-center justify-center">
            <span class="text-2xl text-white">💸</span> <!-- Fixed Icon -->
        </div>
        <span class="text-white">Financial Level</span>
    </li>
</ul>

                    </div>


                    <div data-aos="fade-left" class="relative rounded-3xl overflow-hidden shadow-2xl border-[1px] ">
                        <img src="./assets/images/thetha/thetha.png" alt="Theta Healing Session"
                            class="rounded-3xl object-cover opacity-65" />

                        <div class="absolute bottom-8 left-0 px-5 text-white">
                            <h3 class="text-[calc(20px+.5vw)] font-bold">
                                What is Theta Healing?
                            </h3>
                            <p class="mt-2 text-xl text-white">
                                Theta Healing is a meditative technique that helps release
                                limiting beliefs and fosters relaxation and creativity by
                                accessing the Theta brainwave state.
                            </p>
                        </div>
                    </div>
                </div>
            </div>



        </div>



    </section>
    <div class="flex flex-col gap-[70px] mt-[70px]">


        <!-- first four cards -->
        <section class="flex flex-col gap-8 px-5 md:px-[5%]">
            <h1 class="text-center font-semibold text-[calc(20px+2vw)] drop-shadow-lg">
                How Does Theta Healing Work?
            </h1>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">

                <div
                    class="w-full  shadow-xl border-[1px] bg-white border-gray-200 text-center rounded-md max-w-auto md:max-w-[350px] mx-auto">
                    <div class="flex flex-col gap-3 p-5">
                        <h2 class="text-xl font-semibold  drop-shadow">
                            Accessing the Theta State
                        </h2>
                        <div class="px-5 md:px-auto">
                            Practitioners enter a Theta brainwave state through meditation, which is a state of deep
                            relaxation typically achieved during light sleep or intense focus.
                        </div>
                    </div>
                </div>


                <div
                    class="w-full  shadow-xl border-[1px] bg-white border-gray-200 text-center rounded-md max-w-auto md:max-w-[350px] mx-auto">
                    <div class="flex flex-col gap-3 p-5">
                        <h2 class="text-xl font-semibold  drop-shadow">
                            Connecting to Universal Energy
                        </h2>
                        <div class="px-5 md:px-auto">
                            Theta Healing is based on the belief that everyone is connected to a universal energy source
                            (often referred to as the Creator, Universe, or Divine).
                        </div>
                    </div>
                </div>

                <div
                    class="w-full  shadow-xl border-[1px] bg-white border-gray-200 text-center rounded-md max-w-auto md:max-w-[350px] mx-auto">
                    <div class="flex flex-col gap-3 p-5">
                        <h2 class="text-xl font-semibold  drop-shadow">
                            Identifying and Releasing Blockages
                        </h2>
                        <div class="px-5 md:px-auto">
                            Through this connection, practitioners identify limiting beliefs or traumas stored in the
                            subconscious mind and replace them with positive, empowering beliefs.
                        </div>
                    </div>
                </div>


                <div
                    class="w-full  shadow-xl border-[1px] bg-white border-gray-200 text-center rounded-md max-w-auto md:max-w-[350px] mx-auto">
                    <div class="flex flex-col gap-3 p-5">
                        <h2 class="text-xl font-semibold  drop-shadow">
                            Manifesting Desired Outcomes
                        </h2>
                        <div class="px-5 md:px-auto">
                            By removing blockages, Theta Healing helps individuals align with their goals, whether in
                            health, relationships, or personal growth.
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- second four cards -->
        <section class="flex flex-col gap-8  px-5 md:px-[5%]">
            <h1 class="text-center font-semibold text-[calc(20px+2vw)] drop-shadow-lg">
                Benefits of Theta Healing
            </h1>

            <div class="grid grid-cols-1 md:grid-cols-2 justify-center items-center gap-10">


                <div
                    class="w-full shadow-xl shadow-primary border-[1px] border-white text-center rounded-md max-w-auto md:max-w-[350px] mx-auto bg-primary text-white">
                    <div class="flex flex-col gap-3 p-5">

                        <span
                            class="px-2 mx-auto flex justify-center items-center drop-shadow-md mb-3 md:h-[150px] text-[calc(40px+3vw)] ">
                            <i class="fa-solid fa-bandage"></i>
                        </span>
                        <hr>
                        <h2 class="text-xl font-semibold  drop-shadow">
                            Physical Limit
                        </h2>
                        <div class="px-5 md:px-auto">
                            <ul class="list-disc text-start mx-auto lg:max-w-[70%] ml-auto">
                                <li>Relief from chronic pain and illness</li>
                                <li>Strengthened immune system</li>
                                <li>Improved sleep patterns and overall energy</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div
                    class="w-full shadow-xl shadow-secondary border-[1px] border-white text-center rounded-md max-w-auto md:max-w-[350px] mx-auto bg-secondary text-white">
                    <div class="flex flex-col gap-3 p-5">

                        <span
                            class="px-2 mx-auto flex justify-center items-center drop-shadow-md mb-3 md:h-[150px] text-[calc(40px+3vw)] ">
                            <i class="fa-solid fa-face-sad-tear"></i>
                        </span>
                        <hr>
                        <h2 class="text-xl font-semibold  drop-shadow">
                            Emotional Limit
                        </h2>
                        <div class="px-5 md:px-auto">
                            <ul class="list-disc text-start mx-auto lg:max-w-[70%] ml-auto">
                                <li>Release of deep-seated fears and anxieties</li>
                                <li>Freedom from trauma and grief</li>
                                <li>Improved self-esteem and self-confidence</li>
                            </ul>
                        </div>
                    </div>
                </div>


                <div
                    class="w-full shadow-xl shadow-tertiary border-[1px] border-white text-center rounded-md max-w-auto md:max-w-[350px] mx-auto bg-tertiary text-white">
                    <div class="flex flex-col gap-3 p-5">

                        <span
                            class="px-2 mx-auto flex justify-center items-center drop-shadow-md mb-3 md:h-[150px] text-[calc(40px+3vw)] ">
                            <i class="fa-solid fa-hands-praying"></i>
                        </span>
                        <hr>
                        <h2 class="text-xl font-semibold  drop-shadow">
                            Spiritual Limit
                        </h2>
                        <div class="px-5 md:px-auto">
                            <ul class="list-disc text-start mx-auto lg:max-w-[70%] ml-auto">
                                <li>Clear limiting beliefs to attract financial abundance.</li>

                                <li>
                                    Align with positive energy to draw wealth and opportunities.
                                </li>
                                <li>Gain confidence and make empowered money decisions.</li>
                            </ul>
                        </div>
                    </div>
                </div>



                <div
                    class="w-full shadow-xl shadow-quaternary border-[1px] border-navy-700 text-center rounded-md max-w-auto md:max-w-[350px] mx-auto bg-quaternary text-white">
                    <div class="flex flex-col gap-3 p-5">

                        <span
                            class="px-2 mx-auto flex justify-center items-center drop-shadow-md mb-3 md:h-[150px] text-[calc(40px+3vw)] ">
                            <i class="fa-solid fa-coins"></i>
                        </span>
                        <hr>
                        <h2 class="text-xl font-semibold  drop-shadow">
                            Finacial Limit
                        </h2>
                        <div class="px-5 md:px-auto">
                            <ul class="list-disc text-start mx-auto lg:max-w-[70%] ml-auto">
                                <li>Clear limiting beliefs to attract financial abundance.</li>
                                <li>Align with positive energy to draw wealth and opportunities.</li>
                                <li>Gain confidence and make empowered money decisions.</li>
                            </ul>
                        </div>
                    </div>
                </div>






            </div>
        </section>



        <!-- about your instructure -->



    </div>


    <section class="flex flex-col gap-8  px-5 md:px-[5%] bg-white  backdrop-blur-md mt-[70px]">
        <span class="heading-xl"> Know your instructor! </span>
        <div class="grid md:grid-cols-2 items-center gap-10 grid-cols-1 py-10 px-5">
            <section>
                <img src="./assets/images/thetha/rajneeta-kaur.jpg" class="w-full h-full" alt="rajneeta">
            </section>
            <section class="flex flex-col gap-6">
                <p>Theta Healing is a transformative energy-healing technique that facilitates deep emotional, physical,
                    and spiritual healing by accessing the subconscious mind. Developed by Vianna Stibal in 1995, it
                    utilizes the theta brainwave state, a deep meditative condition, to identify and shift limiting
                    beliefs and patterns. This approach is based on the idea that our beliefs shape our reality, and by
                    addressing those held in the subconscious, we can create profound changes in our lives.
                </p>
                <p>

                    During a session, the practitioner guides the client into a relaxed theta state, enabling a
                    connection with divine energy or universal consciousness. This state allows for intuitive scanning,
                    where hidden blockages, traumas, or negative thought patterns are identified. The practitioner then
                    works with the client to replace these limiting beliefs with empowering ones, fostering healing on
                    multiple levels. People often report experiencing reduced stress, improved health, and a greater
                    sense of purpose and alignment after sessions.
                </p>
                <p>
                    Theta Healing is not tied to any specific religion but embraces spirituality and the belief in a
                    higher power. It offers a unique path for those seeking clarity, self-discovery, and transformation,
                    making it a popular choice for holistic healing enthusiasts around the world.
                </p>
            </section>

        </div>
    </section>



    <?php

    $theta = mysqli_query($con, "SELECT * FROM theta");
    if (mysqli_num_rows($theta) > 0) {
        $row = mysqli_fetch_assoc($theta)
            ?>
        <section class="my-[70px] bg-white flex flex-col gap-[70px] px-5 md:px-[5%]">
            <div class="p-7 shadow-lg border-[1px] border-gray-100">
                <?php echo $row['text']; ?>
            </div>


            <div class="flex justify-center items-center gap-10 flex-wrap">
                <div>
                    <button type="button"
                        class="flex flex-col h-full pr-5 bg-primary rounded p-5 shadow-primary shadow-xl text-white hover:shadow-none duration-500 cursor-pointer "
                        onclick="bookNowModal(this)">
                        <div class="flex flex-col justify-center gap-3">
                            <span class="text-xl">
                                <?php echo $row['firstThetaName']; ?>
                            </span>
                            <h2 class="text-3xl font-semibold">
                                ₹<?php echo $row['price30']; ?>
                            </h2>
                            <span class="text-[calc(20px+2vw)] leading-1">
                                Book Now
                            </span>
                        </div>
                    </button>

                    <div
                        class="hidden fixed top-0 left-0 bg-white bg-opacity-10 backdrop-blur-sm w-screen h-screen md:justify-center md:items-center z-[99999] text-gray-500 text-start cursor-auto min-h-[400px]">
                        <div class="absolute top-1 right-5 bg-primary w-[35px] h-[35px] rounded-full text-center flex justify-center items-center text-white text-xl cursor-pointer"
                            onclick="closeModal(this)">
                            <i class="fa-solid fa-xmark"></i>
                        </div>

                        <div class="overflow-y-auto py-10 px-5 m-auto w-full h-full">
                            <section
                                class="grid md:grid-cols-2 grid-cols-1 md:flex-row flex-col max-w-[700px] w-full shadow-xl mb-10 mx-auto">
                                <div class="bg-tertiary md:h-full p-5 text-white flex flex-col relative bookASeatForm">
                                    <span class="text-[calc(20px+1vw)] capitalize">
                                        <?php echo $row['firstThetaName']; ?>
                                    </span>
                                    <span class="text-[calc(20px+1vw)] capitalize">
                                        ₹<?php echo $row['price30']; ?>
                                    </span>

                                    <section class="absolute bottom-1 left-0 flex flex-col px-5">

                                        <span class="text-primary font-semibold text-xl">
                                            Note:
                                        </span>
                                        <span class="text-white text-sm">
                                            Pls after applying for this course you have to send me screenshot of
                                            payment
                                            slip on this number <a href="tel:+919646078888"
                                                class="text-xl font-semibold  text-primary"> +919646078888</a> for
                                            confirmation of the payment
                                        </span>
                                    </section>

                                </div>
                                <!-- for 30 minutes in this sessions -->
                                <div class="bg-white h-full p-5">
                                    <span class="text-sm text-primary">
                                        All fields are mandatory!
                                    </span>
                                    <form action="./backend/bookCourse.php" method="POST" class="flex flex-col gap-3">
                                        <input type="hidden" name="courseName" value="<?php echo $row['firstThetaName']; ?>">
                                        <input type="hidden" name="courseId" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="courseCategory" value="theta">
                                        <input type="hidden" name="price" value="<?php echo $row['price30']; ?>">
                                        <label class="flex flex-col">
                                            <span>Username</span>
                                            <input type="text"
                                                class="border-[1px] invalid:border-pink-700 valid:border-green-700 rounded w-full p-1.5"
                                                name="username"
                                            placeholder="username" required>
                                        </label>
                                        <label class="flex flex-col">
                                            <span>Email</span>
                                            <input type="email"
                                                class="border-[1px] invalid:border-pink-700 valid:border-green-700 rounded w-full p-1.5"
                                                name="email"
                                                required placeholder="axy@gmail.com">
                                        </label>
                                        <label class="flex flex-col">
                                            <span>Country</span>
                                            <input type="text"
                                                class="border-[1px] invalid:border-pink-700 valid:border-green-700 rounded w-full p-1.5"
                                                name="country"
                                                required placeholder="your country name">
                                        </label>
                                        <label class="flex flex-col">
                                            <span class="flex gap-1">
                                                Mobile
                                                <span class="text-primary"> (pls add country code) </span>
                                            </span>
                                            <input type="number"
                                                class="border-[1px] invalid:border-pink-700 valid:border-green-700 rounded w-full p-1.5"
                                                minlength="10"
                                                name="number"
                                                required placeholder="axy@gmail.com">
                                        </label>

                                        <label class="flex flex-col">
                                            <span class="flex gap-1">
                                                Message
                                            </span>
                                            <textarea rows="4" columns="30"
                                                class="border-[1px] invalid:border-pink-700 valid:border-green-700 rounded w-full p-1.5"
                                                name="message"
                                                required placeholder="if you have any question and answer"></textarea>
                                                <div class="mt-3 flex justify-center mx-auto w-full">
                                                    <input type="submit" class="leftMenuButton cursor-pointer" value="submit"/>
                                                </div>
                                        </label>
                                    </form>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>


                <div>
                    <button type="button"
                        class="flex flex-col h-full pr-5 bg-tertiary rounded p-5 shadow-tertiary shadow-xl text-white hover:shadow-none duration-500 cursor-pointer" onclick="bookNowModal(this)">
                        <div class="flex flex-col justify-center gap-3">
                            <span class="text-xl"> 
                                <?php echo $row['secondThetaName']; ?>
                            </span>
                            <h2 class="text-3xl font-semibold"> ₹<?php echo $row['price60']; ?> </h2>
                            <span class="text-[calc(20px+2vw)] leading-1"> Book Now </span>
                        </div>
                    </button>

                    <div
                        class="hidden fixed top-0 left-0 bg-white bg-opacity-10 backdrop-blur-sm w-screen h-screen md:justify-center md:items-center z-[99999] text-gray-500 text-start cursor-auto">

                        <div class="absolute top-1 right-5 bg-primary w-[35px] h-[35px] rounded-full text-center flex justify-center items-center text-white text-xl cursor-pointer"
                            onclick="closeModal(this)">
                            <i class="fa-solid fa-xmark"></i>
                        </div>

                        
                        <div class="overflow-y-auto py-10 px-5 m-auto w-full h-full">
                            <section
                                class="grid md:grid-cols-2 grid-cols-1 md:flex-row flex-col max-w-[700px] w-full shadow-xl mb-10 mx-auto">

                                <div class="bg-tertiary md:h-full p-5 text-white flex flex-col relative h-[250px]">
                                    <span class="text-[calc(20px+1vw)] capitalize">
                                        <?php echo $row['secondThetaName']; ?>
                                    </span>
                                    <span class="text-[calc(20px+1vw)] capitalize">
                                        ₹<?php echo $row['price60']; ?>
                                    </span>

                                    <section class="absolute bottom-1 left-0 flex flex-col px-5">

                                        <span class="text-primary font-semibold text-xl">
                                            Note:
                                        </span>
                                        <span class="text-white text-sm">

                                            Pls after applying for this course you have to send me screenshot of
                                            payment
                                            slip on this number <a hreflang="en" href="tel:+919646078888"
                                                class="text-xl font-semibold  text-primary">
                                                +919646078888</a> for
                                            confirmation of the payment
                                        </span>
                                    </section>

                                </div>
                                <div class="bg-white h-full p-5">
                                    <span class="text-sm text-primary">
                                        All fields are mandatory!
                                    </span>
                                    <form action="./backend/bookCourse.php" method="POST" class="flex flex-col gap-3">
                                        <input type="hidden" name="courseName" value="<?php echo $row['secondThetaName']; ?>">
                                        <input type="hidden" name="courseId" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="courseCategory" value="theta">
                                        <input type="hidden" name="price" value="<?php echo $row['price60']; ?>">
                                        <label class="flex flex-col">
                                            <span>Username</span>
                                            <input type="text" class="border-[1px] invalid:border-pink-700 valid:border-green-700 rounded w-full p-1.5"
                                                name="username" placeholder="username" required>
                                        </label>
                                        <label class="flex flex-col">
                                            <span>Email</span>
                                            <input type="email" class="border-[1px] invalid:border-pink-700 valid:border-green-700 rounded w-full p-1.5"
                                                name="email" required placeholder="axy@gmail.com">
                                        </label>
                                        <label class="flex flex-col">
                                            <span>Country</span>
                                            <input type="text" class="border-[1px] invalid:border-pink-700 valid:border-green-700 rounded w-full p-1.5"
                                                name="country" required placeholder="your country name">
                                        </label>
                                        <label class="flex flex-col">
                                            <span class="flex gap-1">
                                                Mobile
                                                <span class="text-primary"> (pls add country code) </span>
                                            </span>
                                            <input type="number"
                                                class="border-[1px] invalid:border-pink-700 valid:border-green-700 rounded w-full p-1.5" minlength="10"
                                                name="number" required placeholder="axy@gmail.com">
                                        </label>
                                
                                        <label class="flex flex-col">
                                            <span class="flex gap-1">
                                                Message
                                            </span>
                                            <textarea rows="4" columns="30"
                                                class="border-[1px] invalid:border-pink-700 valid:border-green-700 rounded w-full p-1.5" name="message"
                                                required placeholder="if you have any question and answer"></textarea>
                                            <div class="mt-3 flex justify-center mx-auto w-full">
                                                <input type="submit" class="leftMenuButton cursor-pointer" value="submit" />
                                            </div>
                                        </label>
                                    </form>
                                </div>
                            </section>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <?php
    }

    ?>



</main>


<?php include_once("./footer.php"); ?>
