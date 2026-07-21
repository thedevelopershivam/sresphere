<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");

?>

`

<main class="pb-10">
  <section class="bodyWrapper ">

    <?php include_once("./successError.php"); ?>

    <form action="./backend/blogs.php" class="flex flex-col gap-5" method="post" enctype="multipart/form-data">
      <label class="flex flex-col gap-1">
        <span> File </span>
        <input type="file" name="file" required accept="image/*">
      </label>

      <label class="flex flex-col gap-1">
        <span> Subject </span>
        <select class="capitalize" name="blogSubjectId" required>
          <option value=""> Select One </option>
         <?php 
         $sel = mysqli_query($con, "SELECT id, subject FROM blogsubject");
         if(mysqli_num_rows($sel) > 0)
         {
          while($row = mysqli_fetch_assoc($sel))
          { ?>
            <option value="<?php echo $row['id'] ?>"> <?php echo $row['subject'] ?> </option>
          <?php }
         }
         ?>
        </select>
      </label>

      <label class="flex flex-col gap-1">
        <span> Title </span>
        <input type="text" name="title" required>
      </label>

      <label class="flex flex-col gap-1">
        <span> Summary </span>
        <textarea class="border-[1px] border-gray-200 rounded p-2" name="summary" rows="3" cols="30" required></textarea>
      </label>

      <tinymce-editor api-key="b0k2nai46gqx42p50m6ka7zt7dm4qff4g39ui390efyctkht" menu height="300px" 
      
      name="details"
      plugins="advlist autolink lists link image charmap preview anchor
        searchreplace visualblocks code fullscreen
        insertdatetime media table code help wordcount" toolbar="undo redo | blocks | bold italic backcolor |
        alignleft aligncenter alignright alignjustify |
        bullist numlist outdent indent | removeformat | help" content_style="body
      {
        font-family:Helvetica,Arial,sans-serif;
        font-size:14px
      }">
         write your long blog here
      </tinymce-editor>

        <label class="flex flex-col gap-1">
            <span> Meta Title </span>
            <input type="text" name="metaTitle" required>
        </label>
        
        <label class="flex flex-col gap-1">
            <span> Meta Description </span>
            <input type="text" name="metaDescription" required>
        </label>
        
        <label class="flex flex-col gap-1">
            <span> Meta Keywords </span>
            <input type="text" name="metaKeywords" required>
        </label>


      <input type="submit" class="mt-5" value="submit">
    </form>
  </section>
</main>





<?php include_once("./footer.php"); ?>