<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");
?>


<main class="pb-10">
    <section class="bodyWrapper ">

        <?php include_once("./successError.php"); ?>

        <form action="./backend/courses.php" class="flex flex-col gap-5" method="post" enctype="multipart/form-data">
            <label class="flex flex-col gap-1">
                <span> File </span>
                <input type="file" name="file" required accept="image/*">
            </label>

            <label class="flex flex-col gap-1">
                <span> Course Name </span>
                <input type="text" name="courseName" id="courseName" required>
                <span class="text-red-500" id="course-error"></span>
            </label>

            <label class="flex flex-col gap-1">
                <span> Course Summary </span>
                <textarea name="courseSummary" rows="3" cols="30" required></textarea>
            </label>

            <label class="flex flex-col gap-1">
                <span> Meeting Link </span>
                <input type="url" name="meetingLink" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> Price </span>
                <input type="number" step="0.01" name="price" required>
            </label>

            <label class="flex flex-col gap-1">
                <span>
                    Duration
                    <span class="text-red-500"> (number of days course run) </span>
                </span>
                <input type="number" name="duration" required>
            </label>


            <label class="flex flex-col gap-1">
                <span>
                    Timing
                    <span class="text-red-500"> (Timing of the course) </span>
                </span>
                <input type="number" step="0.01" name="timing" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> Meta Keywords </span>
                <input type="text" name="metaKeywords" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> Meta Title </span>
                <input type="text" name="metaTitle" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> Meta Description </span>
                <input type="text" name="metaDescription" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> Status </span>
                <select name="status" required>
                    <option value=""> Select Current Status </option>
                    <option value="1"> On </option>
                    <option value="0"> Off </option>
                </select>
            </label>

            <label class="flex flex-col">
                <span> Details </span>
                <tinymce-editor api-key="b0k2nai46gqx42p50m6ka7zt7dm4qff4g39ui390efyctkht" menu height="300px"
                    name="details"
                    plugins="advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table code help wordcount"
                    toolbar="undo redo | blocks | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help"
                    placeholder="Retreat Details">
                </tinymce-editor>
            </label>

            <input type="submit" class="mt-5" value="submit">
        </form>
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