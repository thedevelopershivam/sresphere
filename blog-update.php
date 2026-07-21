<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");

?>


<main class="pb-10">
    <section class="bodyWrapper ">

        <?php include_once("./successError.php"); ?>

        <?php
        $update = mysqli_query($con, "SELECT * FROM blogs WHERE id = '" . (int) $_GET['id'] . "' ");
        if (mysqli_num_rows($update) > 0) {
            $row = mysqli_fetch_assoc($update);
            ?>
            <form action="./backend/blogs.php" class="flex flex-col gap-5" method="post" enctype="multipart/form-data">

                <!-- old file -->

                <input type="hidden" name="id" value="<?php echo $row['id']; ?>" />
                <input type="hidden" name="old_file" value="<?php echo $row['realFile']; ?>" />

                <img src="<?php echo "../assets/images/" . $row['realFile']; ?>" class="max-w-[200px] max-h-[200px]"
                    alt="old file" />
                <div class="flex gap-1 text-red-500 text-sm">
                    <span class="font-semibold"> Note: </span>
                    <span>
                        This is old file if you don't select any file it will be not change.
                    </span>
                </div>

                <label class="flex flex-col gap-1">
                    <span> File </span>
                    <input type="file" name="file" accept="image/*">
                </label>

                <label class="flex flex-col gap-1">
                    <span> Subject </span>
                    <select class="capitalize" name="blogSubjectId" required>
                        <option value=""> Select One </option>
                        <?php
                        $sel = mysqli_query($con, "SELECT id, subject FROM blogsubject");
                        if (mysqli_num_rows($sel) > 0) {
                            while ($bsr = mysqli_fetch_assoc($sel)) {
                                $selected = $bsr['id'] == $row['blogSubjectId'] ? "Selected" : "";

                                ?>
                                <option value="<?php echo $bsr['id'] ?>" <?php echo $selected; ?>>
                                    <?php echo $bsr['subject'] ?>
                                </option>
                            <?php }
                        }
                        ?>
                    </select>
                </label>

                <label class="flex flex-col gap-1">
                    <span> Title </span>
                    <input type="text" name="title" value="<?php echo $row['title']; ?>" required>
                </label>

                <label class="flex flex-col gap-1">
                    <span> Summary </span>
                    <textarea class="border-[1px] border-gray-200 rounded p-2" name="summary" rows="3" cols="30"
                        required><?php echo $row['blogSummary']; ?></textarea>
                </label>


        
            <div class="max-h-[300px] overflow-auto shadow-md relative" style="max-height: 300px; overflow-y: auto">
                <code id="code">
                    <?php echo htmlspecialchars_decode($row['details']); ?>
                </code>
            </div>

            <button type="button" class="bg-primary w-full text-white py-2 rounded-md" id="copy_code">
                Copy Code
            </button>



            <tinymce-editor api-key="b0k2nai46gqx42p50m6ka7zt7dm4qff4g39ui390efyctkht" menu height="300px"
                name="details" plugins="advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table code help wordcount" toolbar="undo redo | blocks | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help" content_style="body{ font-family:Helvetica,Arial,sans-serif; font-size:14px }">
                <?php echo $row['details']; ?>
            </tinymce-editor>

            <label class="flex flex-col gap-1">
                <span> Meta Title </span>
                <input type="text" name="metaTitle" value="<?php echo $row['metaTitle']; ?>" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> Meta Description </span>
                <input type="text" name="metaDescription" value="<?php echo $row['metaDescription']; ?>" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> Meta Keywords </span>
                <input type="text" name="metaKeywords" value="<?php echo $row['metaKeywords']; ?>" required>
            </label>
            <input type="submit" class="mt-5" value="submit">
            </form>

        <?php }
        ?>


    </section>
</main>





<?php include_once("./footer.php"); ?>