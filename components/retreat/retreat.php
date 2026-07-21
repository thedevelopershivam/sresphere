<?php
$rd = mysqli_query($con, "SELECT retreatsubject.id as rsi, retreatsubject.price, retreatsubject.status, retreatdatas.* FROM retreatsubject INNER JOIN retreatdatas ON retreatsubject.id = retreatdatas.retreatSubjectId WHERE retreatsubject.status = 1 && retreatsubject.id = '" . $_GET['id'] . "' ");

if (mysqli_num_rows($rd) > 0) {
    $rdRow = mysqli_fetch_assoc($rd);
    ?>
    
    
    
    

    <main class="mt-18 flex flex-col w-full h-full">

        <!-- top banner -->
        <div class="w-full px-0 relative flex justify-center items-center max-h-[500px] overflow-hidden">
            <img src="<?php fileExist($rdRow['file']); ?>" class="w-full h-full max-h-[500px] object-cover object-center"
                alt="<?php echo $rdRow['title']; ?>" title="<?php echo $rdRow['title']; ?>">
            <div class="retreat-course-title px-8">
                <?php echo $rdRow['title']; ?>
            </div>


        </div>
        <!-- top banner -->

        <!-- paragraphs -->
        <div class="flex flex-col gap-0 w-full">
            <section class="bg-primary text-white drop-shadow-md py-10 md:px-[5%] px-5">
                <p
                    class="first-letter:text-[calc(40px+2vw)] first-letter:leading-[calc(30px+2vw)] sm:max-w-[80%] md:max-w-[60%] mx-auto text-xl leading-[50px] text-center">
                    <?php echo $rdRow['firstPara']; ?>
                </p>
            </section>
            <section class="bg-tertiary text-white drop-shadow-md py-10 md:px-[5%] px-5 shadow-md">
                <p
                    class="first-letter:text-[calc(40px+2vw)] text-white first-letter:leading-[calc(30px+2vw)] sm:max-w-[80%] md:max-w-[60%] mx-auto text-xl leading-[50px] text-center">
                    <?php echo $rdRow['secondPara']; ?>
                </p>
            </section>
        </div>
        <!-- paragraphs -->

        <section class="px-5 md:px-[5%] flex flex-col gap-20 mt-20">
            <!-- text -->
            <section>
                <?php echo $rdRow['paymentMessage']; ?>
            </section>
            <!-- text -->

            <div class="flex justify-center mx-auto md:gap-6 lg:gap-10 w-full md:w-auto">
                <!-- left menu -->
                <div class="retreat-left-menu max-w-auto md:max-w-[300px] vs hs">
                    <?php
                        $retreatCount = mysqli_query($con, "SELECT COUNT(*) as count FROM retreat where retreatSubjectId = '". $_GET['id']."'");
                        if (mysqli_num_rows($retreatCount) > 0) {
                            $cr = mysqli_fetch_assoc($retreatCount);
                            for ($a = 1; $a <= $cr['count']; $a++) { ?>
                                <a hreflang="en" href="#day<?php echo $a; ?>" class="leftMenuButton w-full" title="day <?php echo $a; ?>">
                                    day <?php echo $a; ?>
                                </a>
                            <?php }
    
                        }
                    ?>
                </div>
                <!-- left menu -->


                <div class="flex flex-col gap-7 md:retreat-card-width ">

                    <?php
                    $selRetreat = mysqli_query($con, "SELECT * FROM retreat where retreatSubjectId = '" . $_GET['id'] . "' ");
                    if (mysqli_num_rows($selRetreat) > 0) {
                        $sn = 1;
                        while ($rr = mysqli_fetch_assoc($selRetreat)) { ?>

                            <!-- first card -->
                            <div class="retreat-card-wrapper"
                                id="<?php echo "day$sn" ?>">

                                <div class="retreat-days"> 
                                    Day <?php echo $sn++; ?> 
                                </div>
                                <div class="retreat-img-border">
                                    <img src="<?php fileExist($rr['file']); ?>" alt="<?php echo $rr['title']; ?>"
                                    title="<?php echo $rr['title']; ?>" />
                                </div>

                                <section class="retreat-text-wrapper">
                                    <h1 class="text-primary text-[calc(20px+.8vw)] font-semibold first-letter:uppercase my-2" title="<?php echo $rr['title']; ?>">
                                        <?php echo $rr['title']; ?>
                                    </h1>
                                    
                                    <div>
                                        <?php echo $rr['details']; ?>
                                    </div>
    
                                    <div class="flex flex-col gap-2 mt-5">
                                        <span class="text-[calc(20px+1vw)] font-semibold text-secondary">
                                            Energy Work
                                        </span>
                                        <div>
                                            <?php echo $rr['course']; ?>
                                        </div>
    
                                    </div>
                                </section>
                            </div>
                            <!-- first card -->
                        <?php }
                    }
                    ?>
                </div>
            </div>


        


            <div class="flex flex-col gap-4">

                <h1 class="heading-xl"> Meet Your Hosts </h1>
                <section class="flex flex-col gap-6 justify-center items-center">
                    <div class="w-[calc(250px+13vw)] radius-none">
                        <img src="./assets/images/rajneeta.jpg" class="round-image" alt="Rajneeta">
                    </div>
                </section>

                <div class="flex flex-col gap-7 text-[calc(20px+1vw)]" id="day1">
                    <p>
                        With more than 15 years of dedicated practice, Rajneeta Kaur has established herself as a prominent
                        figure in the field of holistic spiritual healing. Located in the tranquil town of Rishikesh, India,
                        she has been guiding individuals on their journeys towards self discovery and healing. Rajneeta
                        serves as a Reiki Master Teacher, Theta Healing Instructor, Akashic Records Healer and Instructor,
                        Multi Dimensional Quantum Healer, Meditation Teacher and Trainer, Ascension Mentor, Manifestation
                        Coach, and Shadow Work Facilitator, providing a comprehensive approach to holistic well-being.
                    </p>
                    <p>
                        Her compassionate demeanor, intuitive gifts, and profound understanding of 5D energies enable her to
                        customize healing sessions to suit each client's unique needs. With a global presence and a
                        dedication to empowering others, Rajneeta continues to motivate and support individuals on their
                        holistic wellness journey.
                    </p>
                    <p>
                        Additionally, she organizes spiritual retreats in high-energy locations such as Kasar Devi, Egypt,
                        and Goa as part of her mission to help the awakened masters in their ascension process.
                    </p>
                </div>


            </div>

        </section>
        
            <section class="retreat-hover-button">
                <div class="flex flex-col text-center">
                    <span> Price </span>
                    <span> $<?php echo $rdRow['price'];  ?> </span>
                </div>
            </section>
    </main>



<?php }
else
{ ?>
    <div class="my-8 max-h-[400px] flex justify-center items-center">
        <img src="./assets/images/globals/no-record-found.jpg" alt="shesphere no-record-found" class="max-h-[400px]" />
    </div>
<?php }



?>