<?php 
    include_once("./header.php"); 
    include_once("./admin-panel/backend/connection.php"); 
    include_once("./components/fileExist.php"); 
    
?>


<main>

    <!-- top banner -->
    <div class="w-full max-h-[600px]">
        <img src="./assets/images/globals/sreesphere 4.png" class="w-full max-h-[600px]" alt="first home" />
    </div>

    <section class="flex flex-col gap-20 mt-20 px-5 md:px-[5%]">


        <!-- welcome msg -->
        <div class="flex mx-auto max-w-[900px] flex-col items-center gap-4 text-center">
            <h1 class="text-xl font-semibold text-primary">
                Welcome, 
            </h1>
            <div class="text-2xl text-gray-600">
                <p>
                    
                    Whether you are 
                    seeking
                    <span class="text-primary">clarity,</span>
                    <span class="text-primary">healing,</span>
                     or 
                    <span class="text-primary">deeper connection</span>…
                    our practices are designed to awaken the divine energy within you.
                </p>
                <p>
                    <b>Guided by gentle spiritual wisdom,</b> 
                    <b>you are invited to step into a space of
                    <span class="text-primary">healing,</span>
                    <span class="text-primary">alignment,</span>
                      and 
                    <span class="text-primary">inner wholeness.</span>
                </p>
                <p>
                                          
                    We believe every soul is meant to experience
                    <span class="text-primary">balance,</span>
                    <span class="text-primary">harmony,</span>
                      and 
                    <span class="text-primary">expansion</span>
                    —and we are here to support you
                    at every step of your journey. Enter a space
                    <ul>
                        <li> where energy shifts…</li>
                        <li>where awareness deepens…</li>
                        <li>and where transformation begins...</li>
                    </ul> 
                    <ul>
                        <li>✨ A space of positive vibrations</li>
                        <li>✨ Conscious manifestation</li>
                        <li>✨ Expanded awareness</li>
                        <li>✨ Personal empowerment</li>
                    </ul>
                    
                    Let this be your moment…
                    Let’s walk this beautiful journey together 🤍
                </p>
            </div>
            <div class="flex items-center justify-center gap-2 text-textTertiary text-tertiary">
                <div class="text-2xl tracking-widest">.........</div>
                <div>
                    <i class="fa-solid fa-star text-4xl"></i>
                </div>
                <div class="text-2xl tracking-widest">.........</div>
            </div>
        </div>
    </section>

    <div class="parallax-container my-28 h-[500px] ">
        <div class="parallax md:h-full h-[300px] bg-no-repeat md:max-min-h-[33%] bg-contain md:bg-cover"
            style="--image: url(../assets/images/globals/discount.jpg)"></div>
    </div>

    <!-- courses -->
    <?php include_once("./components/index/courses.php"); ?>
    <!-- courses -->


    <section class="flex flex-col gap-20 mt-20 relative z-[1] w-full">
        <!-- who am i who am i who am i who am i who am i who am i who am i -->
         
        <section>
            <!--<p class="heading-xl text-primary"> Who am I? </p>-->
            <div
                class="grid grid-cols-1 md:grid-cols-2 gap-5 px-5 md:px-[5%] z-[2] py-10 relative about-rajneeta-bg">

                <div class="absolute top-0 left-0 bg-white bg-opacity-10 backdrop-blur-md w-full h-full z-[-1]"></div>

                <section class="my-auto">
                    <img src="./assets/images/rajneeta-ji.jpg" alt="sre-rajneeta" title="sre-rajneeta-dhaliwal" />
                </section>


                <div class="flex flex-col gap-4 text-white">
                    <p class="heading-xl ">
                        Meet Rajneeta Kaur:
                    </p>
                    <h3 class="text-xl text-quaternary">
                        A guide, a healer, and a channel for deep transformation . With over 15 years of dedicated practice,
Rajneeta Kaur has supported countless individuals
on their journey of healing, self-discovery, and awakening.

                    </h3>
                    <p class="my-2 text-lg font-semibold">
                        
She works with a blend of powerful healing modalities including
Akashic Records, Theta Healing, Reiki, Quantum Healing,
Meditation, Manifestation, and Shadow Work.

                    </p>
                    <p class="my-2 text-lg font-semibold">
                        Her approach is intuitive, deeply personalized,
and rooted in higher consciousness, 
helping you release what no longer serves you and reconnect with your true essence.

                    </p>
                    <p class="my-2 text-lg font-semibold">
Through her understanding of energy, frequency, and 5D awareness,
she creates transformative experiences
that guide you toward clarity, alignment, and purpose.

                    </p>
                    <p class="my-2 text-lg font-semibold">
                        As a retreat facilitator, Rajneeta curates
soulful journeys in high-energy spaces like Goa, Egypt, and Kasar Devi, creating powerful containers for healing, expansion, and inner awakening.

                    </p>
                    <p class="my-2 text-lg font-semibold">
                        More than a healer, she is a guide for those ready to shift,
grow, and step into their highest potential.
                        </p>

                    <section class="flex flex-col gap-3">
                        <div class="w-full flex items-center text-[calc(20px+.8vw)] font-bold">
                            <span class="min-w-[calc(120px+5vw)] text-quaternary">
                                Experience :
                            </span>
                            <span class="leading-[28px]"> 15+ Years </span>
                        </div>

                        <div class="w-full flex items-center text-[calc(20px+.8vw)] font-bold">
                            <span class="min-w-[calc(120px+5vw)] text-quaternary">
                                Expertise :
                            </span>
                            <span class="leading-[28px]">
                                Theta healing instructor, Reiki master teacher, MTT, Akashic records facilitator and instructor, belief work and manifestation coach.
                            </span>
                        </div>

                        <div class="w-full flex items-center text-[calc(20px+.8vw)] font-bold">
                            <span class="min-w-[calc(120px+5vw)] text-quaternary">
                                Language :
                            </span>
                            <span class="leading-[28px]"> Hindi/English </span>
                        </div>
                    </section>
                </div>
            </div>
        </section>
        <!-- who am i who am i who am i who am i who am i who am i who am i -->


        <!-- about chakras -->
        <section class="flex flex-col gap-5 px-5 md:px-[5%]">
            <span class="heading-xl text-primary"> Energetic Activities </span>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- first card -->
                <div class="sm:w-full flex flex-col  gap-2 rounded shadow-lg bg-white">
                    <div class="w-full sm:min-w-[200px] overflow-hidden">
                        <img class="w-full h-full rounded-t-md  object-cover object-center"
                            src="./assets/images/bhagwad-gita/1.jpg" alt="product 1">
                    </div>
                    <!--<div class="flex flex-col gap-3 px-5 pt-3 pb-5">-->
                    <!--    <div class="flex flex-col text-lg text-center">-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            कर्मण्येवाधिकारस्ते मा फलेषु कदाचन।-->
                    <!--        </span>-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            मा कर्मफलहेतुर्भूर्मा ते संगोऽस्त्वकर्मणि।।-->
                    <!--        </span>-->
                    <!--    </div>-->
                    <!--    <div class="flex flex-col text-lg text-center">-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            Karmanye Vadhikaraste Ma Phaleshu Kadachana।-->
                    <!--        </span>-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            Ma Karma Phala Hetur Bhur Ma Te Sango 'stvakarmani।।-->
                    <!--        </span>-->
                    <!--    </div>-->


                    <!--    <p class="line-clamp-4 text-black text-lg">-->
                    <!--        You have the right to perform your prescribed duties, but you are not entitled to the fruits of your actions. Do not let the results of your actions be your motive, and do not be attached to inaction.-->
                    <!--    </p>-->
                    <!--</div>-->
                </div>

                <!-- second card -->
                <div class="sm:w-full flex flex-col  gap-2 rounded shadow-lg bg-white">
                    <div class="w-full sm:min-w-[200px] overflow-hidden">
                        <img class="w-full h-full rounded-t-md  object-cover object-center"
                            src="./assets/images/bhagwad-gita/2.jpg" alt="product 1">
                    </div>
                    <!--<div class="flex flex-col gap-3 px-5 pt-3 pb-5">-->
                    <!--    <div class="flex flex-col text-lg text-center">-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            योगस्थः कुरु कर्माणि संगं त्यक्त्वा धनंजय।-->
                    <!--        </span>-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            सिद्ध्यसिद्ध्योः समो भूत्वा समत्वं योग उच्यते।।-->
                    <!--        </span>-->
                    <!--    </div>-->

                    <!--    <div class="flex flex-col text-lg text-center">-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            ogasthaḥ Kuru Karmāṇi Saṅgaṁ Tyaktvā Dhanañjaya।-->

                    <!--        </span>-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            Siddhyasiddhyoḥ Samo Bhūtvā Samatvaṁ Yoga Uchyate।।-->
                    <!--        </span>-->
                    <!--    </div>-->
                    <!--    <p class="line-clamp-4 text-black text-lg">-->
                    <!--        Perform your duties, remaining steadfast in yoga, and relinquish attachment to success and failure. This equanimity is called yoga.-->
                    <!--    </p>-->
                    <!--</div>-->
                </div>

                <!-- third card -->
                <div class="sm:w-full flex flex-col  gap-2 rounded shadow-lg bg-white">
                    <div class="w-full sm:min-w-[200px] overflow-hidden">
                        <img class="w-full h-full rounded-t-md  object-cover object-center"
                            src="./assets/images/bhagwad-gita/3.jpg" alt="product 1">
                    </div>
                    <!--<div class="flex flex-col gap-3 px-5 pt-3 pb-5">-->
                    <!--    <div class="flex flex-col text-lg text-center">-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            वितरागभयक्रोधा मन्मया मामुपाश्रिता:।-->
                    <!--        </span>-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            बहवो ज्ञानतपसा पूता मद्भावमागताः।।-->
                    <!--        </span>-->
                    <!--    </div>-->
                    <!--                            <div class="flex flex-col text-lg text-center">-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            Vita-raga-bhaya-krodha Man-maya Mam Upashritaḥ।-->
                    <!--        </span>-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            Bahavo Jnana-tapasa Puta Mad-bhavam Agataḥ।।-->
                    <!--        </span>-->
                    <!--    </div>-->
                    <!--    <p class="line-clamp-4 text-black text-lg">-->
                    <!--        Being freed from attachment, fear, and anger, fully absorbed in me and taking refuge in me, many people in the past have become purified by knowledge of me and have thus attained my divine love.-->
                    <!--    </p>-->
                    <!--</div>-->
                </div>
                <!-- fourth card -->
                <div class="sm:w-full flex flex-col  gap-2 rounded shadow-lg bg-white">
                    <div class="w-full sm:min-w-[200px] overflow-hidden">
                        <img class="w-full h-full rounded-t-md  object-cover object-center"
                            src="./assets/images/bhagwad-gita/4.jpg" alt="product 1">
                    </div>
                    <!--<div class="flex flex-col gap-3 px-5 pt-3 pb-5">-->
                    <!--    <div class="flex flex-col text-lg text-center">-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            उद्धरेदात्मनाऽऽत्मानं नात्मानमवसादयेत्।-->
                    <!--        </span>-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            आत्मैव ह्यात्मनो बन्धुरात्मैव रिपुरात्मनः।।-->
                    <!--        </span>-->
                    <!--    </div>-->
                    <!--                            <div class="flex flex-col text-lg text-center">-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            Uddhared Atmanātmānaṁ Nātmanam Avasādayet।-->
                    <!--        </span>-->
                    <!--        <span class="text-primary font-semibold drop-shadow-md capitalize">-->
                    <!--            Atmaiva Hyatmano Bandhur Atmaiva Ripurātmanah।।-->
                    <!--        </span>-->
                    <!--    </div>-->
                    <!--    <p class="line-clamp-4 text-black text-lg">-->
                    <!--        One should uplift oneself by one's own mind and not degrade oneself. The mind is the friend of the conditioned soul, and his enemy as well.-->
                    <!--    </p>-->
                    <!--</div>-->
                </div>

            </div>
        </section>
        <!-- about chakras -->

        <!-- testimonials testimonials testimonials testimonials  -->
        <?php include_once("./components/index/testimonials.php"); ?>
        <!-- testimonials testimonials testimonials testimonials  -->

        <!-- blogs blogs blogs blogs  -->
         <div class="flex flex-col">
             <?php include_once("./components/index/blogs.php"); ?>
            <div class="flex justify-end px-5 text-blue-500 hover:text-blue-950">
                <a hreflang="en" href="./blogs.php"> View All Blogs </a>
            </div>
         </div>

        <!-- blogs blogs blogs blogs  -->





        <?php include_once("./components/index/questionsAnswer.php"); ?>

        <!-- questions answers  -->





    </section>
</main>




<?php include_once("./footer.php"); ?>