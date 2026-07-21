<div class="flex flex-col gap-5 px-5 md:px-[5%] ">

    <!-- product card -->

    <?php
    $selCourse = mysqli_query($con, "SELECT * FROM course LIMIT 6");
    if (mysqli_num_rows($selCourse) > 0) { ?>


        <span class="heading-xl"> Courses </span>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

            <?php
            while ($rowCourse = mysqli_fetch_assoc($selCourse)) { ?>


                <div class="flex flex-col gap-2 shadow-lg rounded-lg pb-5 bg-white">
                    <!--index-course-card-->
                    <section class="md:h-[calc(200px+5vw)] overflow-hidden">
                        <img src="<?php fileExist( $rowCourse['file']); ?>" class="md:max-h-[calc(200px+5vw)] w-full duration-[3s] hover:scale-110 rounded-t-md"
                            alt="product name">
                    </section>
                    <section class="flex flex-col gap-3 my-2 px-5 pb-3">
                        <span class="text-primary capitalize courseName">
                            <?php echo $rowCourse['courseName'] ?>
                        </span>

                        <div class="line-clamps-2">
                            <?php echo $rowCourse['courseSummary'] ?>
                        </div>

                        <section class="flex flex-col gap-4 mt-4">
                            <div class="flex items-center gap-3 border-b-[1px] border-gray-100 px-1 pb-3" title="Duration in days">
                                <span>
                                    <i class="fa-regular fa-calendar-days text-[20px] text-tertiary"></i>
                                </span>
                                <span> <?php echo $rowCourse['duration'] ?> </span>
                            </div>


                            <div class="flex items-center gap-3 border-b-[1px] border-gray-100 px-1 pb-3" title="Hours">
                                <span>
                                    <i class="fa-regular fa-clock text-[20px] text-tertiary"></i>
                                </span>
                                <?php echo $rowCourse['timing'] ?>
                            </div>


                            <div class="flex items-center gap-3 border-b-[1px] border-gray-100 px-1 pb-3" title="language">
                                <span>
                                    <i class="fa-solid fa-language text-[20px] text-tertiary"></i>
                                </span>
                                <span> Hindi/English </span>
                            </div>

                            <div class="flex items-center gap-3 border-b-[1px] border-gray-100 px-1 pb-3" title="This course available in both mode.">
                                <span>
                                    <i class="fa-solid fa-signal text-[20px] text-tertiary"></i>
                                </span>
                                <span> Online/Offline </span>
                            </div>


                            <div class="flex items-center gap-3 border-b-[1px] border-gray-100 px-1 pb-3" title="certification given by sresphere on completion of course.">
                                <span>
                                    <i class="fa-solid fa-certificate text-[20px] text-tertiary"></i>
                                </span>
                                <span> Certificate </span>
                            </div>


                            <div class="flex items-center gap-3 border-b-[1px] border-gray-100 px-1 pb-3" title="price in USD">
                                <span>
                                    <i class="fa-solid fa-tag text-[20px] text-tertiary"></i>
                                </span>
                                <span class="text-green-600 font-semibold text-2xl"> 
                                    <?php echo $rowCourse['price']; ?>₹
                                </span>
                            </div>

                            <div class="flex flex-col gap-5 py-2">
                                <a hreflang="en" href="./courses.php?id=<?php echo $rowCourse['id']; ?>"
                                    class="course-button bg-primary shadow-lg shadow-primary text-white">
                                    Know More
                                </a>

                            </div>
                            
                        </section>
                    </section>
                </div>

            <?php }

            ?>


        </div>



    <?php }

    ?>


</div>