<?php
include './adminheader.php';
if(isset($_GET['bid'])) {
    mysqli_query($link, "delete from buyers where id='$_GET[bid]'");
}
$result = mysqli_query($link, "select * from buyers") or die(mysqli_error($link));    
    echo "<table class='report_tab'><thead><tr><th colspan='7'>BUYERS LIST";
    echo "<tr><th>Home Name<th>Address<th>City<th>Incharge<th>Mobile<th>Phone<th>Task<tbody>";
        while($row = mysqli_fetch_row($result)) {
            echo "<tr>";
            foreach($row as $k=>$r) {
                if($k!=0)
                echo "<td>$r";
            }
            echo "<td><a href='viewbuyers.php?bid=$row[0]' onclick=\"javascript:return confirm('Are You Sure to Delete ?')\">Delete</a>";
        }
    echo "</tbody></table>";
mysqli_free_result($result);
include './footer.php';
?>