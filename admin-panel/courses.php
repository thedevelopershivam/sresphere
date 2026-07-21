<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");
include_once("./fileExist.php");
?>

<main class="pb-10">
    <section class="bodyWrapper px-5">
        <div class="flex justify-end">
            <a href="./courses-create.php" class="button_create">
                Create Courses
            </a>
        </div>

        <div class="w-full  shadow-lg bg-white table-wrapper">
            <?php include_once("./successError.php"); ?>
            <table id="myTable">
                <thead>
                    <tr class="capitalize">
                        <th class="max-w-[50px]"> SNO. </th>
                        <th> File </th>
                        <th> course name </th>
                        <th> Course summary </th>
                        <th> details </th>
                        <th> Meeting Link </th>
                        <th> Price </th>
                        <th> Duration </th>
                        <th> timing </th>
                        <th> meta keywords </th>
                        <th> meta title </th>
                        <th> meta description </th>
                        <th> status </th>
                        <th> Action </th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $sel = mysqli_query($con, "SELECT * FROM course");
                    if (mysqli_num_rows($sel) > 0) {
                        $sn = 1;

                        while ($row = mysqli_fetch_assoc($sel)) { ?>

                            <tr>
                                <td> <?php echo $sn++; ?> </td>
                                <td>
                                    <?php
                                    fileExist($row['file'], $row['courseName']);
                                    ?>
                                </td>
                                <td> <?php echo $row['courseName']; ?> </td>
                                <td> 
                                    <div class="line-clamp-3">
                                        <?php echo $row['courseSummary']; ?> 
                                    </div>
                                </td>
                                
                                <td>
                                    <div class="line-clamp-3">
                                        <?php echo $row['details']; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php echo $row['meetingLink']; ?>
                                </td>
                                <td>
                                    <?php echo $row['price']; ?>
                                </td>
                                <td>
                                    <?php echo $row['duration']; ?>
                                </td>
                                <td>
                                    <?php echo $row['timing']; ?>
                                </td>
                                <td>
                                    <?php echo $row['metaKeywords']; ?>
                                </td>
                                <td>
                                    <?php echo $row['metaTitle']; ?>
                                </td>
                                <td>
                                    <?php echo $row['metaDescription']; ?>
                                </td>
                                <td>
                                    <?php echo $row['status'] == 0 ? "<span class='text-red-500'>off</span>" : "<span class='text-green-500'>on</span>"; ?>
                                </td>
                                
                                <td>
                                    <div class="flex gap-3">
                                        <a href="./backend/courses.php?id=<?php echo $row['id']; ?>"
                                            class="editButton trashButtonColor">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>

                                        <a href="./course-edit.php?id=<?php echo $row['id']; ?>" class="editButton editButtonColor">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                        <?php }
                    }


                    ?>



                </tbody>
            </table>
        </div>
    </section>
</main>
<?php
include_once("./footer.php");
?>