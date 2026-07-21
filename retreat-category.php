<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");
include_once("./fileExist.php");

?>

<main class="pb-10">
    <section class="bodyWrapper px-5">
        <div class="flex justify-end">
            <a href="./retreat-category-create.php" class="button_create">
                Retreat Category
            </a>
        </div>

        <div class="w-full  shadow-lg bg-white table-wrapper">
            <?php include_once("./successError.php"); ?>
            <table id="myTable">
                <thead>
                    <tr>
                        <th class="max-w-[50px]"> SNO. </th>
                        <th> Retreat Category </th>
                        <th> File </th>
                        <th> Price </th>
                        <th> Status </th>
                        <th> Meta Keywords </th>
                        <th> Meta Title </th>
                        <th> Meta Description </th>
                        <th> Action </th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $sel = mysqli_query($con, "SELECT id, file, price, status, subject, metaKeywords, metaTitle, metaDescription FROM retreatsubject");
                    if (mysqli_num_rows($sel) > 0) {
                        $sn = 1;

                        while ($row = mysqli_fetch_assoc($sel)) { ?>

                            <tr>
                                <td> <?php echo $sn++; ?> </td>
                                <td> <?php echo $row['subject']; ?> </td>
                                <td>


                                    <?php
                                    fileExist($row['file'], $row['subject'], )
                                    ?>
                                 </td>
                                <td> <?php echo $row['price']; ?> </td>
                                <td> <?php echo $row['status'] == 0 ? "off" : "on"; ?> </td>
                                <td> <?php echo $row['metaKeywords']; ?> </td>
                                <td> <?php echo $row['metaTitle']; ?> </td>
                                <td> <?php echo $row['metaDescription']; ?> </td>

                                <td>
                                    <div class="flex gap-3">
                                        <a href="./backend/retreat-subject.php?id=<?php echo (int) $row['id']; ?>&amp;_csrf=<?php echo urlencode(csrf_token()); ?>"
                                            class="editButton trashButtonColor">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>

                                        <a href="./retreat-category-edit.php?id=<?php echo $row['id']; ?>" class="editButton editButtonColor">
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
