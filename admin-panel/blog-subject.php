<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");

?>

<main class="pb-10">
    <section class="bodyWrapper px-5">
        <div class="flex justify-end">
            <a href="./blog-subject-create.php"
                class="button_create">
                Blog Subject
            </a>
        </div>

        <div class="w-full  shadow-lg bg-white table-wrapper">
            <?php include_once("./successError.php");?>

            <table id="myTable">
                <thead>
                    <tr>
                        <th class="max-w-[50px]"> SNO. </th>
                        <th> Blog Category </th>
                        <th> Action </th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $sel = mysqli_query($con, "SELECT id, subject FROM blogsubject");
                    if (mysqli_num_rows($sel) > 0) {
                        $sn = 1;

                        while ($row = mysqli_fetch_assoc($sel)) { ?>

                            <tr>
                                <td> <?php echo $sn++; ?> </td>
                                <td> <?php echo $row['subject']; ?> </td>

                                <td>
                                    <div class="flex gap-3">
                                        <a href="./backend/blogSubject.php?id=<?php echo $row['id']; ?>" class="editButton trashButtonColor">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>

                                        <a href="./blog-subject-edit.php?id=<?php echo $row['id']; ?>" class="editButton editButtonColor">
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