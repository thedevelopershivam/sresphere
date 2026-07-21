<?php
include_once("./sessionCheck.php");
include_once("./backend/connection.php");
include_once("./header.php");

?>

<main class="pb-10">
    <section class="bodyWrapper">
        <div class="w-full  shadow-lg bg-white table-wrapper">
            <?php include_once("./successError.php"); ?>
            <table id="myTable">
                <thead>
                    <tr class="capitalize">
                        <th> SNO. </th>
                        <th> Username </th>
                        <th> Email </th>
                        <th> Mobile </th>
                        <th> Country </th>
                        <th> Message </th>
                        <th> Course Name </th>
                        <th> Price </th>
                        <th> Course Category </th>
                        <th> Action </th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $sel = mysqli_query($con, "SELECT * FROM bookaseat ORDER BY dateTime DESC");

                    if (mysqli_num_rows($sel) > 0) {
                        $sno = 1;
                        while ($row = mysqli_fetch_assoc($sel)) { ?>
                            <tr>
                                <td>
                                    <?php echo $sno++; ?>
                                </td>
                                
                                <td class="capitalize">
                                    <?php echo $row['username']; ?>
                                </td>
                                <td> <?php echo $row['email']; ?> </td>
                                <td> <?php echo $row['mobile']; ?> </td>
                                <td>
                                    <?php echo $row["country"]; ?>
                                </td>
                                <td>
                                    <?php echo $row["message"]; ?>
                                </td>
                                <td>
                                    <?php echo $row["courseName"]; ?>
                                </td>
                                <td>
                                    <?php echo $row["price"]; ?>
                                </td>
                                <td>
                                    <?php echo $row["courseCategory"]; ?>
                                </td>
                                <td>
                                    <div class="flex gap-3">
                                        <a href="" class="editButton editButtonColor">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php include_once("footer.php") ?>