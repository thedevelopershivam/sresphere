<!-- blogs -->
<div class="flex flex-col gap-5">

    <?php
    $blog = mysqli_query($con, "SELECT blogs.*, blogsubject.subject FROM `blogs` LEFT JOIN blogsubject ON  blogsubject.id = blogs.blogSubjectId ORDER BY dateTime DESC LIMIT 6");
    if (mysqli_num_rows($blog) > 0) { ?>
        <span class="heading-xl">
            Blogs
        </span>
        <div class="blog-wrapper ">
            <?php
            while ($blogRow = mysqli_fetch_assoc($blog)) { ?>
                <a hreflang="en" href="./blogs.php?id=<?php echo $blogRow['id']; ?>" class="blogCard">
                    <section
                        class="blogImgWrapper">
                        <img src="<?php fileExist($blogRow['realFile']); ?>"
                            class="max-h-auto min-h-full min-w-full rounded-t-lg duration-[3s] group-hover/blog:scale-125 sm:max-h-[258px]"
                            width={300} height={300} alt="blog title" title="<?php echo $blogRow['subject'] ?>" style="object-fit: cover" />
                    </section>

                    <section class="blogTextWrapper">
                        <div class="flex">
                            <span class="blogSubjectWrapper line-clamp-2">
                                <?php echo $blogRow['subject']; ?>
                            </span>
                        </div>
                        <h1 class="line-clamp-2 h-[50px] text-[calc(15px+.6vw)] font-semibold leading-[25px] text-gray-600">

                            <p class="first-letter:uppercase line-clamp-2">
                                <?php echo $blogRow['title']; ?>
                            </p>
                        </h1>
                        
                            <div class="blogSummaryWrapper">
                                <?php echo $blogRow['blogSummary'] ?>
                                <span
                                    class="blogReadMore">
                                    ...Read More
                                </span>
                            </div>
                        
                    </section>
                </a>
            <?php }
            ?>
        </div>
    <?php }
    ?>
</div>
<!-- blogs -->