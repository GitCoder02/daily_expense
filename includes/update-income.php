<?php
session_start();
include('database.php');

if (isset($_POST['submit'])) {
  $userid = $_SESSION['detsuid'];
  $dateincome = $_POST['dateincome']; // Form field for income date
  $category = $_POST['category'];     // Form field for CategoryId
  $description = $_POST['description']; // Form field for description
  $amountitem = $_POST['amount'];   // Form field for income amount
  $incomeid = $_POST['incomeid'];     // Form field for the income row's ID

  // Update query for the tblincome table
  $query = mysqli_query($db, "UPDATE tblincome SET 
                              IncomeDate='$dateincome', 
                              category=(SELECT CategoryName FROM tblcategory WHERE CategoryId='$category'), 
                              CategoryId='$category', 
                              IncomeAmount='$amountitem', 
                              Description='$description' 
                            WHERE ID='$incomeid' AND UserId='$userid'");
  
  if ($query) {
    $message = "Income updated successfully";
    echo "<script type='text/javascript'>alert('$message');</script>";
    echo " <script type='text/javascript'>window.location.href = 'manage-transaction.php';</script>";
  } else {
    $message = "Income could not be updated";
    echo "<script type='text/javascript'>alert('$message');</script>";
  }
}
?>  