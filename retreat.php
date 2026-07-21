<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");
include_once("./fileExist.php");

?>

<main class="pb-10">
    <section class="bodyWrapper px-5">
        <div class="flex justify-end">
            <a href="./retreat-create.php" class="button_create">
                Create Retreat
            </a>
        </div>

        <div class="w-full  shadow-lg bg-white table-wrapper">
            <?php include_once("./successError.php"); ?>
            <table id="myTable">
                <thead>
                    <tr>
                        <th class="max-w-[50px]"> SNO. </th>
                        <th> Retreat Category </th>
                        <th> Subject File </th>
                        <th> Retreat File </th>
                        <th> Price </th>
                        <th> Status </th>
                        <th> Subject </th>
                        <th> Title </th>
                        <th> Days </th>
                        <th> Details </th>
                        <th> Course Summary </th>
                        <th> Action </th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $sel = mysqli_query($con, "SELECT retreatsubject.id as rsi, retreatsubject.file as sf, retreatsubject.file, retreatsubject.price, retreatsubject.status, retreatsubject.subject, retreat.* FROM retreatsubject INNER JOIN retreat ON retreatsubject.id = retreat.retreatSubjectId");
                    if (mysqli_num_rows($sel) > 0) {
                        $sn = 1;

                        while ($row = mysqli_fetch_assoc($sel)) { ?>

                            <tr>
                                <td> <?php echo $sn++; ?> </td>
                                <td> <?php echo $row['subject']; ?> </td>
                                <td>
                                    <?php
                                    fileExist($row['sf'], $row['subject'])
                                        ?>
                                </td>
                                <td>
                                    <?php
                                    fileExist($row['file'], $row['title'])
                                        ?>
                                </td>
                                <td>
                                    <?php echo $row['price']; ?>
                                </td>
                                <td>
                                    <?php echo $row['status'] == 0 ? "<span class='text-red-500'>off</span>" : "<span class='text-green-500'>on</span>"; ?>
                                </td>
                                <td>
                                    <?php echo $row['subject']; ?>
                                </td>
                                <td>
                                    <?php echo $row['title']; ?>
                                </td>
                                <td>
                                    <?php echo $row['days']; ?>
                                </td>

                                <td>
                                    <p class="line-clamp-3">
                                        <?php echo $row['details']; ?>
                                    </p>
                                </td>

                                <td>
                                    <p class="line-clamp-3">
                                        <?php echo $row['course']; ?>
                                    </p>
                                </td>

                                <td>
                                    <div class="flex gap-3">
                                        <a href="./backend/retreat.php?id=<?php echo (int) $row['id']; ?>&amp;_csrf=<?php echo urlencode(csrf_token()); ?>"
                                            class="editButton trashButtonColor">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>

                                        <a href="./retreat-edit.php?id=<?php echo $row['id']; ?>" class="editButton editButtonColor">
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
