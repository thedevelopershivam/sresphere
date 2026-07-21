<section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 px-5 md:px-[5%] h-full mb-20">
<?php 

$selBlogs = mysqli_query($con, "SELECT blogs.*, blogsubject.id as bsi, blogsubject.subject FROM blogs LEFT JOIN blogsubject ON blogsubject.id = blogs.blogSubjectId");
if(mysqli_num_rows($selBlogs) > 0)
{
    while($blogRow = mysqli_fetch_assoc($selBlogs))
    { ?>


    <a hreflang="en" href="./blogs.php?id=<?php echo $blogRow['id']; ?>" class="blogCard">

        <section
            class="blogImgWrapper">
            <img src="<?php fileExist($blogRow['realFile']); ?>"
                alt="<?php echo $blogRow['title'];  ?>" title="<?php echo $blogRow['title'];  ?>" />
        </section>

        <section class="blogTextWrapper w-full">
            <div>
                <span class="badge">
                    <?php echo $blogRow['subject']; ?>
                </span>
            </div>


            <p
                class="blogTitleWrapper">
                <?php echo $blogRow['title']; ?>
            </p>

            <div>
                <p class="lines3 first-letter:uppercase">
                    <?php echo $blogRow['blogSummary']; ?>
                    <span
                        class="blogReadMore">
                        ...Read More
                    </span>
                </p>
            </div>
        </section>

    </a>


    <?php }
}
else
{ ?>
    <div class="my-8 max-h-[400px] flex justify-center items-center">
        <img src="./assets/images/globals/no-record-found.jpg" alt="shesphere no-record-found" class="max-h-[400px]" />
    </div>
<?php }
?>





</section>