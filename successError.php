<?php 

if(isset($_SESSION['success']) && $_SESSION['success'] != "")
{ ?>

    <span class="text-green-500"> 
        <?php echo $_SESSION['success']; ?> 
    </span>

<?php }
else if(isset($_SESSION['error']) && $_SESSION['error'] != "")
{ ?>
    <span class="text-red-500"> 
        <?php echo $_SESSION['error']; ?>
    </span>
<?php }
else{

}

unset($_SESSION['success']);
unset($_SESSION['error']);


?>