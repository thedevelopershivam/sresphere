<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");

?>

`

<main class="pb-10">
    <section class="bodyWrapper ">

        <?php include_once("./successError.php"); ?>

        <?php

        $sel = mysqli_query($con, "SELECT * FROM retreatdatas WHERE id = '" . $_GET['id'] . "'");
        if (mysqli_num_rows($sel) > 0) { 
            
            $row = mysqli_fetch_assoc($sel);
            ?>
            <form action="./backend/retreat-data.php" class="flex flex-col gap-5" method="post"
                enctype="multipart/form-data">

                <img src="<?php echo "../assets/images/" . $row['file']; ?>" class="max-w-[200px] max-h-[200px]" alt="old file" />
                <div class="flex gap-1 text-red-500 text-sm">
                    <span class="font-semibold"> Note: </span>
                    <span>
                        This is old file if you don't select any file it will be not change.
                    </span>
                </div>

                <!-- <input type="hidden" name="id"> -->
                 <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <label class="flex flex-col gap-1">
                    <span> File </span>
                    <input type="file" name="file" accept="image/*">
                </label>

                <label class="flex flex-col gap-1">
                    <span> Title </span>
                    <input type="text" name="title" value="<?php echo $row['title']; ?>" required>
                </label>

                <label class="flex flex-col gap-1">
                    <span> Subject </span>
                    <?php
                    $retSub = mysqli_query($con, "SELECT id, subject FROM retreatsubject");
                    if (mysqli_num_rows($retSub) > 0) { ?>
                        <select name="retreatSubjectId" required>
                            <option> Select Subject </option>
                            <?php
                            while ($subRow = mysqli_fetch_assoc($retSub)) { 
                               $selected = ($row['retreatSubjectId'] == $subRow['id']) ? "selected": "";
                                ?>
                                <option value="<?php echo $subRow['id']; ?>" <?php echo $selected; ?>>
                                    <?php echo $subRow['subject']; ?>
                                </option>
                            <?php }
                            ?>
                        </select>
                    <?php } else { ?>
                        <span class="text-red-500 text-sm">
                            Please create some retreat subject.
                        </span>
                    <?php }
                    ?>
                </label>

                <label class="flex flex-col gap-1">
                    <span> First Paragraph </span>
                    <textarea name="fp" rows="3" cols="30" required placeholder="data first paragraph"><?php echo $row['firstPara']; ?></textarea>
                </label>

                <label class="flex flex-col gap-1">
                    <span> Second Paragraph </span>
                    <textarea name="sp" rows="3" cols="30" required placeholder="data first paragraph"><?php echo $row['secondPara']; ?></textarea>
                </label>
                
        
            <?php 
            if($row['paymentMessage']) 
            { ?>
                <div class="max-h-[300px] overflow-auto shadow-md relative" style="max-height: 300px; overflow-y: auto">
                    <code id="code">
                        <?php echo htmlspecialchars_decode($row['paymentMessage']); ?>
                    </code>
                </div>
    
                <button type="button" class="bg-primary w-full text-white py-2 rounded-md" id="copy_code">
                    Copy Code
                </button>
            <?php }
            
            ?>
                
            <label class="flex flex-col">
                <span> Payment Message </span>
                <tinymce-editor api-key="b0k2nai46gqx42p50m6ka7zt7dm4qff4g39ui390efyctkht" menu height="300px"
                    name="message"
                    plugins="advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table code help wordcount"
                    toolbar="undo redo | blocks | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help"
                    placeholder="A message before a payment price"><?php echo $row['paymentMessage']; ?>
                </tinymce-editor>
            </label>
            <input type="submit" class="mt-5" value="submit">
            </form>
        <?php }
        else{ ?>

            <h1 class="text-primary"> No Record found! </h1>

        <?php }
        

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