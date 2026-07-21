<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");
?>


<main class="pb-10">
    <section class="bodyWrapper ">

        <?php include_once("./successError.php"); ?>


        <?php
        $sel = mysqli_query($con, "SELECT * FROM course WHERE id = '" . $_GET['id'] . "' ");
        if (mysqli_num_rows($sel) > 0) {
            $row = mysqli_fetch_assoc($sel);
            ?>
            <form action="./backend/courses.php" class="flex flex-col gap-5" method="post" enctype="multipart/form-data">


            <input type="hidden" name="id" value="<?php echo $row['id']; ?>" />
            <input type="hidden" name="old_file" value="<?php echo $row['file']; ?>" />
            
            <img src="<?php echo "../assets/images/" . $row['file']; ?>" class="max-w-[200px] max-h-[200px]" alt="old file" />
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
                    <span> Course Name </span>
                    <input type="text" name="courseName" id="courseName" value="<?php echo $row['courseName']; ?>" required>
                    <span class="text-red-500" id="course-error"></span>
                </label>

                <label class="flex flex-col gap-1">
                    <span> Course Summary </span>
                    <textarea name="courseSummary" rows="3" cols="30"  required> <?php echo $row['courseSummary']; ?></textarea>
                </label>

                <label class="flex flex-col gap-1">
                    <span> Meeting Link </span>
                    <input type="url" name="meetingLink"  value="<?php echo $row['meetingLink']; ?>" required>
                </label>

                <label class="flex flex-col gap-1">
                    <span> Price </span>
                    <input type="number" step="0.01" name="price"  value="<?php echo $row['price']; ?>" required>
                </label>

                <label class="flex flex-col gap-1">
                    <span>
                        Duration
                        <span class="text-red-500"> (number of days course run) </span>
                    </span>
                    <input type="number" name="duration"  value="<?php echo $row['duration']; ?>" required>
                </label>


                <label class="flex flex-col gap-1">
                    <span>
                        Timing
                        <span class="text-red-500"> (Timing of the course) </span>
                    </span>
                    <input type="number" step="0.01" name="timing"  value="<?php echo $row['timing']; ?>" required>
                </label>

                <label class="flex flex-col gap-1">
                    <span> Meta Keywords </span>
                    <input type="text" name="metaKeywords"  value="<?php echo $row['metaKeywords']; ?>" required>
                </label>

                <label class="flex flex-col gap-1">
                    <span> Meta Title </span>
                    <input type="text" name="metaTitle"  value="<?php echo $row['metaTitle']; ?>" required>
                </label>

                <label class="flex flex-col gap-1">
                    <span> Meta Description </span>
                    <input type="text" name="metaDescription"  value="<?php echo $row['metaDescription']; ?>" required>
                </label>

                <label class="flex flex-col gap-1">
                    <span> Status </span>
                    <select name="status" required>
                        <option value=""> Select Current Status </option>
                        <option value="1" <?php echo $row['status'] == 1 ? "selected":"" ?>> On </option>
                        <option value="0" <?php echo $row['status'] == 0 ? "selected" : "" ?>> Off </option>
                    </select>
                </label>

    
                <div class="max-h-[300px] overflow-auto shadow-md relative" style="max-height: 300px; overflow-y: auto">
                    <code id="code">
                        <?php echo htmlspecialchars_decode($row['details']); ?>
                    </code>
                </div>

                <button type="button" class="bg-primary w-full text-white py-2 rounded-md" id="copy_code">
                    Copy Code
                </button>


                <label class="flex flex-col">
                    <span> Details </span>
                    <tinymce-editor api-key="b0k2nai46gqx42p50m6ka7zt7dm4qff4g39ui390efyctkht" menu height="300px"
                        name="details"
                        plugins="advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table code help wordcount"
                        toolbar="undo redo | blocks | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help"
                        placeholder="Retreat Details">
                        <?php echo $row['details']; ?>
                    </tinymce-editor>
                </label>

                <input type="submit" class="mt-5" value="submit">
            </form>

            <?php
        } else { ?>

            <h1 class="text-primary"> Record Not Found! </h1>

            <?php
        }

        ?>


    </section>
</main>





<?php include_once("./footer.php"); ?>

<script>

    $(document).ready(function () {
        $("#courseName").keyup((e) => {
            const checkVal = e.target.value;
            $.ajax({
                url: './backend/courses.php',
                type: 'GET',
                data: {
                    checkVal: checkVal,
                },
                success: function (response) {
                    if (Number(response) === 0) {
                        $('#course-error').text("This is unique!");
                    }
                    else {
                        $('#course-error').text("This is already exist! pls change.");
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error: " + status + error);
                }
            })
        });

    })
</script>