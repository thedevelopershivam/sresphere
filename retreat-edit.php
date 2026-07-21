<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");
?>

<main class="pb-10">
    <section class="bodyWrapper">
        <?php include_once("./successError.php"); ?>

        <?php 
        $sel = mysqli_query($con, "SELECT * FROM retreat WHERE id = '".$_GET['id']."'");
        if(mysqli_num_rows($sel) > 0) {
            $row = mysqli_fetch_assoc($sel);
        ?>

        <form action="./backend/retreat.php" class="flex flex-col gap-5" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>" />
            <input type="hidden" name="old_file" value="<?php echo $row['file']; ?>" />

            <!-- Image Preview -->
            <img src="<?php echo "../assets/images/" . $row['file']; ?>" class="max-w-[200px] max-h-[200px]" alt="Old File" />
            <div class="flex gap-1 text-red-500 text-sm">
                <span class="font-semibold"> Note: </span>
                <span>If you don't select a new file, the current file will remain unchanged.</span>
            </div>
        
            <label class="flex flex-col gap-1">
                <span> File </span>
                <input type="file" name="file" accept="image/*">
            </label>

            <label class="flex flex-col gap-1">
                <span> Title </span>
                <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
            </label>

            <label class="flex flex-col gap-1">
                <span> Subject </span>
                <?php
                    $retSub = mysqli_query($con, "SELECT id, subject FROM retreatsubject");
                    if (mysqli_num_rows($retSub) > 0) { 
                ?>
                    <select name="retreatSubjectId" required>
                        <option> Select Subject </option>
                        <?php
                        while ($subRow = mysqli_fetch_assoc($retSub)) {
                            $selected = ($subRow['id'] == $row['retreatSubjectId']) ? "selected" : "";
                        ?>
                            <option value="<?php echo $subRow['id']; ?>" <?php echo $selected; ?>>
                                <?php echo htmlspecialchars($subRow['subject']); ?>
                            </option>
                        <?php } ?>
                    </select>
                <?php } else { ?>
                    <span class="text-red-500 text-sm">Please create some retreat subjects.</span>
                <?php } ?>
            </label>
        
            <label class="flex flex-col gap-1">
                <span> Days </span>
                <input type="text" name="days" value="<?php echo htmlspecialchars($row['days']); ?>" required>
            </label>
        
            <!-- Retreat Details -->
            <label class="flex flex-col">
                <span> Details </span>
                <textarea id="detailsEditor" name="details"><?php echo htmlspecialchars_decode($row['details']); ?></textarea>
            </label>

            <!-- Course Details -->
            <label class="flex flex-col">
                <span> Course Details </span>
                <textarea id="courseDetailsEditor" name="courseDetails"><?php echo htmlspecialchars_decode($row['course']); ?></textarea>
            </label>

            <input type="submit" class="mt-5 bg-primary text-white py-2 rounded-md cursor-pointer" value="Submit">
        </form>

        <?php 
        } else { 
            echo "<p class='text-red-500 text-center'>No retreat found!</p>";
        } 
        ?>
    </section>
</main>

<?php include_once("./footer.php"); ?>

<!-- Include TinyMCE Editor -->
<script src="https://cdn.tiny.cloud/1/b0k2nai46gqx42p50m6ka7zt7dm4qff4g39ui390efyctkht/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: '#detailsEditor, #courseDetailsEditor',
        height: 300,
        plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table code help wordcount',
        toolbar: 'undo redo | blocks | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
    });

    $(document).ready(function () {
        $("#checkTitle").keyup((e) => {
            const checkVal = e.target.value;
            $.ajax({
                url: './backend/retreat-subject.php',  
                type: 'GET',
                data: { checkVal },
                success: function (response) {
                    if (Number(response) === 0) {
                        $('#titleError').text("This title is unique!");
                    } else {
                        $('#titleError').text("This title already exists! Please change it.");
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error: " + status + error);
                }
            });
        });
    });
</script>
