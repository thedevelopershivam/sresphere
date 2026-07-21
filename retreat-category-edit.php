<?php
    include_once("./sessionCheck.php");
    include_once("./header.php");
    include_once("./backend/connection.php");
?>

<main class="pb-10">
    <section class="bodyWrapper ">
        <?php include_once("./successError.php"); ?>
        <?php
        $sel = mysqli_query($con, "SELECT * FROM retreatsubject WHERE id = '" . $_GET['id'] . "' ");
        if (mysqli_num_rows($sel) > 0) {
            $row = mysqli_fetch_assoc($sel);
            $selected = $row['status'] == 1 ? "selected" : "selected";
        ?>

            <form action="./backend/retreat-subject.php" class="flex flex-col gap-5" method="post"
                enctype="multipart/form-data">

                <img src="<?php echo "../assets/images/" . $row['file']; ?>" class="max-w-[200px] max-h-[200px]"
                    alt="old file" />
                <div class="flex gap-1 text-red-500 text-sm">
                    <span class="font-semibold"> Note: </span>
                    <span>
                        This is old file if you don't select any file it will be not change.
                    </span>
                </div>


                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="old_file" value="<?php echo $row['file']; ?>">


                <label class="flex flex-col gap-1">
                    <span> File </span>
                    <input type="file" name="file" accept="image/*">
                </label>

                <label class="flex flex-col gap-1">
                    <span>
                        Subject
                        <span class="text-red-500">
                            (This field must be unique!)
                        </span>
                    </span>
                    <input type="text" name="subject" id="checkTitle" value="<?php echo $row['subject']; ?>" required>
                    <span class="text-red-500 text-sm error" id="titleError"></span>
                </label>

                <label class="flex flex-col gap-1">
                    <span> Price </span>
                    <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>" required>
                </label>

                <label class="flex flex-col gap-1">
                    <span>
                        Meta Keywords
                        <span class="text-sm text-red-500">
                            All Keywords separate with comma
                        </span>
                    </span>
                    <input type="text" name="metaKeywords" value="<?php echo $row['metaKeywords']; ?>" required>
                </label>

                <label class="flex flex-col gap-1">
                    <span>
                        Meta Title
                        <span class="text-sm text-red-500">
                            All title not more than 60 characters
                        </span>
                    </span>
                    <input type="text" name="metaTitle" value="<?php echo $row['metaTitle']; ?>" required>
                </label>

                <label class="flex flex-col gap-1">
                    <span>
                        Meta Description
                        <span class="text-sm text-red-500">
                            All title not more than 160 characters
                        </span>
                    </span>
                    <input type="text" name="metaDescription" value="<?php echo $row['metaDescription']; ?>" required>
                </label>


                <label class="flex flex-col gap-1">
                    <span> Status </span>
                    <select class="capitalize" name="status" required>
                        <option value=""> Choose On/Off </option>
                        <option value="1" <?php echo $selected; ?>> On </option>
                        <option value="0" <?php echo $selected; ?>> Off </option>
                    </select>
                </label>

                <input type="submit" class="mt-5" value="submit">
            </form>
            <?php
        }
        ?>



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