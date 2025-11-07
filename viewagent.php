<?php
include './adminheader.php';
if(isset($_GET['userid'])) {
    mysqli_query($link, "delete from agents where userid='$_GET[userid]'");
}
$result = mysqli_query($link, "select * from agents") or die(mysqli_error($link));    
    echo "<table class='report_tab'><thead><tr><th colspan='6'>AGENTS LIST";
    echo "<tr><th>Name<th>Address<th>City<th>Mobile<th>User Id<th>Task<tbody>";
        while($row = mysqli_fetch_row($result)) {            
            echo "<tr>";
            echo "<td>$row[0]<td>$row[1]<td>$row[2]<td>$row[3]<td>$row[4]";
            echo "<td><a href='viewagent.php?userid=$row[4]' onclick=\"javascript:return confirm('Are You Sure to Delete ?')\">Delete</a>";            
        }
    echo "</tbody></table>";
mysqli_free_result($result);
include './footer.php';
?>