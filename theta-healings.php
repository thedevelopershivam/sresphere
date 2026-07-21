<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");
include_once("./fileExist.php");

?>

<main class="pb-10">
    <section class="bodyWrapper px-5">
        <div class="flex justify-end">
            <a href="./theta-healing-create.php" class="button_create">
                Create Theta
            </a>
        </div>

        <div class="w-full  shadow-lg bg-white table-wrapper">
            <?php include_once("./successError.php"); ?>
            <table id="myTable">
                <thead>
                    <tr>
                        <th class="max-w-[50px]"> SNO. </th>
                        <th> File </th>
                        <th> Text </th>
                        <th> Link 30 </th>
                        <th> Link 60 </th>
                        <th> Price 30 </th>
                        <th> Price 60 </th>
                        <th> Status </th>
                        <th> Meta Keywords </th>
                        <th> Meta Title </th>
                        <th> Meta Description </th>

                    </tr>
                </thead>
                <tbody>

                    <?php
                    $sel = mysqli_query($con, "SELECT * FROM theta LIMIT 1");
                    if (mysqli_num_rows($sel) > 0) {
                        $sn = 1;

                        while ($row = mysqli_fetch_assoc($sel)) { ?>

                            <tr>
                                <td> <?php echo $sn++; ?> </td>
                                <td>
                                    <?php fileExist($row['file'], $row['metaTitle']); ?>
                                </td>
                                <td>
                                    <?php echo $row['text'] ?>
                                </td>
                                <td>
                                    <?php echo $row['link30'] ?>
                                </td>
                                <td>
                                    <?php echo $row['link60'] ?>
                                </td>
                                <td>
                                    <?php echo $row['price30']; ?>
                                </td>
                                <td>
                                    <?php echo $row['price60']; ?>
                                </td>
                                <td>
                                    <?php echo $row['status'] == 0 ? "<span class='text-red-500'>off</span>" : "<span class='text-green-500'>on</span>"; ?>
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