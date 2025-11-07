<?php
include './adminheader.php';
extract($_POST);
mysqli_query($link, "update foods set fstatus='allotted',agentid='$agentid',buyerid='$buyerid' where id='$foodid'");
echo "<div class='center'>Food Allotted Successfully...!<br><a href='foodallot.php'>Back</a></div>";
include './footer.php';
?>