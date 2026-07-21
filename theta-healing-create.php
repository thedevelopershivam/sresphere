<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");

?>

`

<main class="pb-10">
    <section class="bodyWrapper ">

        <?php include_once("./successError.php"); ?>

        <form action="./backend/theta-healings.php" class="flex flex-col gap-5" method="post" enctype="multipart/form-data">
            <label class="flex flex-col gap-1">
                <span> File </span>
                <input type="file" name="file" required accept="image/*">
            </label>

            <label class="flex flex-col gap-1">
                <span> First Theta Name </span>
                <input type="text" name="firstThetaName" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> Second Theta Name </span>
                <input type="text" name="secondThetaName" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> File </span>
                <input type="file" name="file" required accept="image/*">
            </label>

            <label class="flex flex-col gap-1">
                <span> Link for 30 minutes </span>
                <input type="url" name="link30" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> Link for 60 minutes </span>
                <input type="url" name="link60" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> Price for 30 minutes session </span>
                <input type="text" name="price30" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> Price for 60 minutes session </span>
                <input type="text" name="price60" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> Status </span>
                <select name="status" required>
                    <option value=""> Select One </option>
                    <option value="1"> On </option>
                    <option value="0"> Off </option>
                </select>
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
            <?php 
                $check = mysqli_query($con, "SELECT id from theta limit 1");
                if(mysqli_num_rows($check) > 0)
                {
                    $row = mysqli_fetch_assoc($check); ?>
                    <input type="hidden" value="<?php echo $row['id']; ?>" name="id">
                <?php }
            
            ?>


            <label class="flex flex-col">
                <span> Text </span>
                <tinymce-editor api-key="b0k2nai46gqx42p50m6ka7zt7dm4qff4g39ui390efyctkht" menu height="300px"
                    name="text"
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


        $("#checkTitle").keyup((e) => {
            const checkVal = e.target.value;
            $.ajax({
                url: './backend/retreat-subject.php',  // PHP script to handle the data
                type: 'GET',        // Method type (POST or GET)
                data: {
                    checkVal,
                },
                success: function (response) {

                    console.log(response);

                    if (Number(response) === 0) {
                        $('#titleError').text("This is unique!");
                    }
                    else {
                        $('#titleError').text("This is already exist! pls change.");
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error: " + status + error);
                }
            })
        });

    })
</script>