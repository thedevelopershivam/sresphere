<?php
include_once("./sessionCheck.php");
include_once("./backend/connection.php");
include_once("./header.php");
include_once("./fileExist.php");

?>

<main class="pb-10">
    <section class="bodyWrapper">
        <div class="flex justify-end">
            <a href="./blogs-create.php" class="button_create">
                Create Blog
            </a>
        </div>


        <div class="w-full  shadow-lg bg-white table-wrapper">
            <?php include_once("./successError.php"); ?>
            <table id="myTable">
                <thead>
                    <tr class="capitalize">
                        <th> SNO. </th>
                        <th> File </th>
                        <th> Subject </th>
                        <th> Title </th>
                        <th> Summary </th>
                        <th> Details </th>
                        <th> Meta Titles </th>
                        <th> Meta Description </th>
                        <th> Meta Keywords </th>
                        <th> Action </th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $sel = mysqli_query($con, "SELECT blogs.id as blogId, blogs.*, blogsubject.id AS subjectId, blogsubject.subject FROM blogs LEFT JOIN blogsubject ON blogs.blogsubjectId = blogsubject.id");

                    if (mysqli_num_rows($sel) > 0) {
                        $sno = 1;
                        while ($row = mysqli_fetch_assoc($sel)) { ?>
                            <tr>
                                <td>
                                    <?php echo $sno++; ?>
                                </td>
                                <td>
                                    <?php
                                    
                                    fileExist($row['realFile'], $row['title']);
                                    ?>
                                </td>
                                <td class="capitalize">
                                    <?php echo $row['subject']; ?>
                                </td>
                                <td> <?php echo $row['title']; ?> </td>
                                <td> 
                                <p class="line-clamp-3">
                                <?php echo $row['blogSummary']; ?> 
                                </p>
                                </td>
                                <td>
                                    <p class="line-clamp-3">
                                    <?php echo $row["details"]; ?>
                                    </p>
                                </td>
                                <td>
                                    <?php echo $row["metaTitle"]; ?>
                                </td>
                                <td>
                                    <?php echo $row["metaDescription"]; ?>
                                </td>
                                <td>
                                    <?php echo $row["metaKeywords"]; ?>
                                </td>
                                <td>
                                    <div class="flex gap-3">
                                        <a href="./backend/blogs.php?id=<?php echo $row['blogId']; ?>" class="editButton trashButtonColor">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>

                                        <a href="./blog-update.php?id=<?php echo $row['blogId']; ?>" class="editButton editButtonColor">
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