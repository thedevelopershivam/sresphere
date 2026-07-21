<?php

if (isset($_GET['id'])) {

    $sel = mysqli_query($con, "SELECT * FROM course where id = '" . $_GET['id'] . "' ");
    if (mysqli_num_rows($sel) > 0) { 
        $selRow = mysqli_fetch_assoc($sel);
        ?>

        <section class="md:px-[5%] px-5 mt-[80px] flex flex-col gap-8">
            <div class="w-auto h-auto flex justify-center items-center course-banner">
                <img src="<?php fileExist($selRow['file']); ?>" class="w-auto max-w-auto h-auto max-h-[450px]" alt="first images">
            </div>
            <div class="flex flex-wrap justify-between items-center gap-4">
                <span class="badge">
                    <?php echo $selRow['courseName']  ?>
                </span>

                <div>
                    <button type="button"
                        class="courseCardButton" onclick="bookNowModal(this)">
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
                                        <div class="bg-tertiary md:h-full p-5 text-white flex flex-col relative h-[250px]">
                                            <span class="text-[calc(20px+1vw)] capitalize">
                                             <?php echo $selRow['courseName']; ?>
                                    </span>
                                    <span class="text-[calc(20px+1vw)] capitalize">
                                        $<?php echo $selRow['price']; ?>
                                    </span>
                                    <section class="absolute bottom-1 left-0 flex flex-col px-5">
                                        <span class="text-primary font-semibold text-xl">Note:</span>
                                        <span class="text-white text-sm">
                                            Please send a screenshot of the payment slip to <a hreflang="en" href="tel:+919646078888"
                                                class="text-xl font-semibold text-primary">+919646078888</a> for
                                            confirmation.
                                        </span>
                                    </section>
                                </div>
                                <div class="bg-white h-full p-5">
                                    <span class="text-sm text-primary">All fields are mandatory!</span>
                                    <form id="form<?php echo $selRow['id']; ?>" class="flex flex-col">
                                        <input type="hidden" name="courseName" value="<?php echo $selRow['courseName']; ?>">
                                        <input type="hidden" name="courseId" value="<?php echo $selRow['id']; ?>">
                                        <input type="hidden" name="price" value="<?php echo $selRow['price']; ?>">
                                        <input type="hidden" name="courseCategory" value="course">
                                        <label class="flex flex-col mt-3">
                                            <span>Username</span>
                                            <input type="text" name="username" class="border-[1px] rounded w-full p-1.5" required
                                                placeholder="Username">
                                        </label>
                                        <label class="flex flex-col mt-3">
                                            <span>Email</span>
                                            <input type="email" name="email" class="border-[1px] rounded w-full p-1.5" required
                                                placeholder="axy@gmail.com">
                                        </label>
                                        <label class="flex flex-col mt-3">
                                            <span>Country</span>
                                            <input type="text" name="country" class="border-[1px] rounded w-full p-1.5" required
                                                placeholder="Your Country">
                                        </label>
                                        <label class="flex flex-col mt-3">
                                            <span>Mobile</span>
                                            <input type="number" name="number" class="border-[1px] rounded w-full p-1.5" minlength="10"
                                                required placeholder="Your mobile number">
                                        </label>
                                        <label class="flex flex-col mt-3">
                                            <span>Message</span>
                                            <textarea name="message" class="border-[1px] rounded w-full p-1.5" required rows="4"
                                                placeholder="Your message"></textarea>
                                        </label>
                                        <div class="mt-3 flex justify-center mx-auto w-full">
                                            <input type="submit" class="cursor-pointer bg-primary text-white px-4 py-2 rounded-md"
                                                value="Submit" />
                                        </div>
                                    </form>
                                </div>
                            </section>
                        </div>
                    </div>

                </div>
            </div>

            <h1 class="text-[calc(20px+1vw)] text-gray-500">
                <?php echo $selRow['courseName']; ?>
            </h1>

            <div class="pb-5 flex flex-col gap-4">
            <?php echo $selRow['details'] ?>
            </div>
        </section>

    <?php } else { ?>

        <div class="my-8 max-h-[400px] flex justify-center items-center">
            <img src="./assets/images/globals/no-record-found.jpg" alt="shesphere no-record-found" class="max-h-[400px]"/>
        </div>


    <?php }

}

?>