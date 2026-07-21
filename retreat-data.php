<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");
include_once("./fileExist.php");

?>

<main class="pb-10">
    <section class="bodyWrapper px-5">
        <div class="flex justify-end">
            <a href="./retreat-data-create.php" class="button_create">
                Retreat Data
            </a>
        </div>

        <div class="w-full  shadow-lg bg-white table-wrapper">
            <?php include_once("./successError.php"); ?>

            <table id="myTable">
                <thead>
                    <tr>
                        <th class="max-w-[50px]"> SNO. </th>
                        <th> File </th>
                        <th> Subject </th>
                        <th> Title </th>
                        <th> First Para </th>
                        <th> Second Para </th>
                        <th> Payment Message </th>
                        <th> Action </th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $sel = mysqli_query($con, "SELECT retreatsubject.subject, retreatsubject.id as rsi, retreatdatas.* FROM retreatsubject INNER JOIN retreatdatas ON retreatsubject.id = retreatdatas.retreatSubjectId;");
                    if (mysqli_num_rows($sel) > 0) {
                        $sn = 1;

                        while ($row = mysqli_fetch_assoc($sel)) { ?>

                            <tr>
                                <td> <?php echo $sn++; ?> </td>
                                <td>
                                    <?php
                                    fileExist($row['file'], $row['title']);
                                    ?>
                                </td>
                                <td> <?php echo $row['subject']; ?> </td>
                                <td> <?php echo $row['title']; ?> </td>
                                <td> <?php echo $row['firstPara']; ?> </td>
                                <td> <?php echo $row['secondPara']; ?> </td>
                                <td>
                                    <p class="line-clamp-4">
                                        <?php echo $row['paymentMessage']; ?>
                                    </p>
                                </td>

                                <td>
                                    <div class="flex gap-3">
                                        <a href="./backend/retreat-data.php?id=<?php echo (int) $row['id']; ?>&amp;_csrf=<?php echo urlencode(csrf_token()); ?>"
                                            class="editButton trashButtonColor">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>

                                        <a href="./retreat-data-edit.php?id=<?php echo $row['id']; ?>" class="editButton editButtonColor">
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
