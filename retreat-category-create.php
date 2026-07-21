<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");

?>

`

<main class="pb-10">
    <section class="bodyWrapper ">

        <?php include_once("./successError.php"); ?>

        <form action="./backend/retreat-subject.php" class="flex flex-col gap-5" method="post" enctype="multipart/form-data">
            <label class="flex flex-col gap-1">
                <span> File </span>
                <input type="file" name="file" required accept="image/*">
            </label>

            <label class="flex flex-col gap-1">
                <span>
                    Subject
                    <span class="text-red-500">
                        (This field must be unique!)
                    </span>
                </span>
                <input type="text" name="subject" id="checkTitle" required>
                <span class="text-red-500 text-sm error" id="titleError"></span>
            </label>

            <label class="flex flex-col gap-1">
                <span> Price </span>
                <input type="number" step="0.01" name="price" required>
            </label>

            <label class="flex flex-col gap-1">
                <span>
                    Meta Keywords
                    <span class="text-sm text-red-500">
                        All Keywords separate with comma
                    </span>
                </span>
                <input type="text" name="metaKeywords" required>
            </label>

            <label class="flex flex-col gap-1">
                <span>
                    Meta Title
                    <span class="text-sm text-red-500">
                        All title not more than 60 characters
                    </span>
                </span>
                <input type="text" name="metaTitle" required>
            </label>

            <label class="flex flex-col gap-1">
                <span>
                    Meta Description
                    <span class="text-sm text-red-500">
                        All title not more than 160 characters
                    </span>
                </span>
                <input type="text" name="metaDescription" required>
            </label>


            <label class="flex flex-col gap-1">
                <span> Status </span>
                <select class="capitalize" name="status" required>
                    <option value=""> Choose On/Off </option>
                    <option value="1"> On </option>
                    <option value="0"> Off </option>
                </select>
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

                    if(Number(response) === 0)
                    {
                        $('#titleError').text("This is unique!");
                    }
                    else{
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