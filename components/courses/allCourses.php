<section class="mt-[120px] px-5 md:px-[5%] grid gap-10 grid-cols-1 sm:grid-cols-2 md:grid-cols-3">
    <?php
    $allCourses = mysqli_query($con, "SELECT * FROM course");
    if (mysqli_num_rows($allCourses) > 0) {
        while ($cr = mysqli_fetch_assoc($allCourses)) { ?>
            <div class="flex flex-col gap-2 shadow-lg rounded-lg pb-5 bg-white">
                <section class="w-full h-[calc(200px+5vw)] overflow-hidden rounded-t-md">
                    <img src="<?php fileExist($cr['file']); ?>"
                        class="h-full w-full duration-[3s] hover:scale-110" alt="<?php echo $cr['courseName'] ?>"/>
                </section>
                
                <section class="flex flex-col gap-3 mt-2 px-5 pb-0">
                    <a hreflang="en" href="<?php echo "./courses.php?id=" . $cr['id']; ?>"
                        class="text-primary capitalize text-[calc(20px+1vw)] line-clamps-2 md:leading-[calc(24px+1vw)]  md:h-[calc(50px+2vw)] font-semibold courseName">
                        <?php echo $cr['courseName'] ?> 
                    </a>

                    <div class="line-clamps-2">
                        <?php echo $cr['courseSummary'] ?>
                    </div>

                    <section class="flex flex-col gap-4 mt-4 font-semibold">
                        <div class="flex items-center gap-3 border-b-[1px] border-gray-100 px-1 pb-3" title="Duration in days">
                            <span>
                                <i class="fa-regular fa-calendar-days text-[20px] text-tertiary"></i>
                            </span>
                            <span> <?php echo $cr['duration'] ?> Days </span>
                        </div>


                        <div class="flex items-center gap-3 border-b-[1px] border-gray-100 px-1 pb-3" title="Hours">
                            <span>
                                <i class="fa-regular fa-clock text-[20px] text-tertiary"></i>
                            </span>
                            <?php echo $cr['timing'] ?> <?php echo ($cr['timing'] < 1.00) ? "Minutes" : (($cr['timing'] == 1.00) ? "Hour" : "Hours"); ?> 
                        </div>


                        <div class="flex items-center gap-3 border-b-[1px] border-gray-100 px-1 pb-3" title="language">
                            <span>
                                <i class="fa-solid fa-language text-[20px] text-tertiary"></i>
                            </span>
                            <span> Hindi/English </span>
                        </div>

                        <div class="flex items-center gap-3 border-b-[1px] border-gray-100 px-1 pb-3"
                            title="This course available in both mode.">
                            <span>
                                <i class="fa-solid fa-signal text-[20px] text-tertiary"></i>
                            </span>
                            <span> Online/Offline </span>
                        </div>


                        <div class="flex items-center gap-3 border-b-[1px] border-gray-100 px-1 pb-3"
                            title="certification given by sresphere on completion of course.">
                            <span>
                                <i class="fa-solid fa-certificate text-[20px] text-tertiary"></i>
                            </span>
                            <span> Certificate </span>
                        </div>


                        <div class="flex items-center gap-3 border-b-[1px] border-gray-100 px-1 pb-3" title="price in rupee">
                            <span>
                                <i class="fa-solid fa-tag text-[20px] text-tertiary"></i>
                            </span>
                            <span class="text-green-600 font-semibold text-2xl">
                                <?php echo $cr['price']; ?>₹
                            </span>
                        </div>

                        <div class="flex flex-col gap-5 py-2">

                            <div class="flex justify-between items-center gap-2 flex-wrap w-full mt-4 md:mt-auto">
                                <p class="text-green-500 text-[calc(20px+1vw)]">
                                    ₹<?php echo $cr['price']; ?>
                                </p>
                                <div>
                                    <button class="courseCardButton" onclick="bookNowModal(this)">
                                        Book Now
                                    </button>

                                    <div
                                        class="hidden fixed top-0 left-0 bg-white bg-opacity-10 backdrop-blur-sm w-screen h-screen md:justify-center md:items-center z-[99999] text-gray-500 text-start cursor-auto modal">
                                        <div class="absolute top-1 right-5 bg-primary w-[35px] h-[35px] rounded-full text-center flex justify-center items-center text-white text-xl cursor-pointer"
                                            onclick="closeModal(this)">
                                            <i class="fa-solid fa-xmark"></i>
                                        </div>


                                        <div class="overflow-y-auto py-10 px-5 m-auto w-full h-full">
                                            <section
                                                class="grid md:grid-cols-2 grid-cols-1 md:flex-row flex-col max-w-[700px] w-full shadow-xl mb-10 mx-auto">

                                                <div
                                                    class="bg-tertiary md:h-full p-5 text-white flex flex-col relative h-[250px]">
                                                    <span class="text-[calc(20px+1vw)] capitalize">
                                                        <?php echo $cr['courseName']; ?>
                                                    </span>
                                                    <span class="text-[calc(20px+1vw)] capitalize">
                                                        ₹<?php echo $cr['price']; ?>
                                                    </span>
                                                    <section class="absolute bottom-1 left-0 flex flex-col px-5">
                                                        <span class="text-primary font-semibold text-xl">Note:</span>
                                                        <span class="text-white text-sm">
                                                            Please send a screenshot of the payment slip to
                                                            <a hreflang="en" href="tel:+919646078888"
                                                                class="text-xl font-semibold text-primary">
                                                                +919646078888
                                                            </a> for confirmation.
                                                        </span>
                                                    </section>
                                                </div>

                                                <div class="bg-white h-full p-5">
                                                    <span class="text-sm text-primary">All fields are mandatory!</span>
                                                    <form id="form<?php echo $cr['id']; ?>" class="flex flex-col">
                                                        <input type="hidden" name="courseName"
                                                            value="<?php echo $cr['courseName']; ?>">
                                                        <input type="hidden" name="courseId" value="<?php echo $cr['id']; ?>">
                                                        <input type="hidden" name="price" value="<?php echo $cr['price']; ?>">
                                                        <input type="hidden" name="courseCategory" value="course">
                                                        <label class="flex flex-col mt-3">
                                                            <span>Username</span>
                                                            <input type="text" name="username"
                                                                class="border-[1px] rounded w-full p-1.5" required
                                                                placeholder="Username">
                                                        </label>
                                                        <label class="flex flex-col mt-3">
                                                            <span>Email</span>
                                                            <input type="email" name="email"
                                                                class="border-[1px] rounded w-full p-1.5" required
                                                                placeholder="axy@gmail.com">
                                                        </label>
                                                        <label class="flex flex-col mt-3">
                                                            <span>Country</span>
                                                            <input type="text" name="country"
                                                                class="border-[1px] rounded w-full p-1.5" required
                                                                placeholder="Your Country">
                                                        </label>
                                                        <label class="flex flex-col mt-3">
                                                            <span>Mobile</span>
                                                            <input type="number" name="number"
                                                                class="border-[1px] rounded w-full p-1.5" minlength="10"
                                                                required placeholder="Your mobile number">
                                                        </label>
                                                        <label class="flex flex-col mt-3">
                                                            <span>Message</span>
                                                            <textarea name="message" class="border-[1px] rounded w-full p-1.5"
                                                                required rows="4" placeholder="Your message"></textarea>
                                                        </label>
                                                        <div class="mt-3 flex justify-center mx-auto w-full">
                                                            <input type="submit"
                                                                class="cursor-pointer bg-primary text-white px-4 py-2 rounded-md"
                                                                value="Submit" />
                                                        </div>
                                                    </form>
                                                </div>
                                            </section>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>

                    </section>
                </section>
            </div>

        <?php }
    } else { ?>
        <div class="my-8 max-h-[400px] flex justify-center items-center">
            <img src="./assets/images/globals/no-record-found.jpg" alt="shesphere no-record-found" class="max-h-[400px]" />
        </div>
    <?php }
    ?>
</section>