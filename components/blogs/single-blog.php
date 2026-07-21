<?php
$singleBlog = mysqli_query($con, "SELECT blogs.*, blogsubject.subject, blogsubject.metaKeywords, blogsubject.metaDescription, blogsubject.metaTitle FROM `blogsubject` INNER JOIN blogs ON blogs.blogSubjectId = blogsubject.id where blogs.id = '" . $_GET['id'] . "' ");
if (mysqli_num_rows($singleBlog) > 0) {
    $sbr = mysqli_fetch_assoc($singleBlog);
    ?>
    <section class=" px-5 md:px-[5%]">
        <div class="w-full h-full flex flex-col gap-5 shadow-lg ">
            <section class="w-full h-full">
                <img src="<?php fileExist($sbr['realFile']) ?>" class="w-full h-auto" alt="<?php echo $sbr['title']; ?>" title="<?php echo $sbr['title']; ?>">
            </section>
            <section class="flex flex-col gap-5 p-5 ">
                <div>
                    <span class="blogSubjectWrapper">
                        <?php echo $sbr['subject']; ?>
                    </span>
                </div>

                <h1 class="text-[calc(20px+1vw)] first-letter:uppercase">
                    <?php echo $sbr['title']; ?>
                </h1>

                <div class="first-letter:uppercase whitespace-pre">
                    <?php echo $sbr['details']; ?>
                </div>

            </section>
        </div>
    </section>


    <?php
}

?>