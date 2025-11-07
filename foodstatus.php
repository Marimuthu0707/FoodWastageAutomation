<?php
include './dheader.php';
$result = mysqli_query($link, "select dt,foodtype,descr,foodstatus,pickup,fstatus,oname from foods f left outer join buyers b on (f.buyerid=b.id) where donatorid='$_SESSION[donatorid]'") or die(mysqli_error($link));    
    echo "<table class='report_tab'><thead><tr><th colspan='7'>FOOD DISTRIBUTION STATUS";
    echo "<tr><th>Date<th>Food Type<th>Description<th>Status<th>Pick Up<th>Allot Status<th>Allot To<tbody>";
        while($row = mysqli_fetch_row($result)) {            
            echo "<tr>";
            echo "<td>".date('Y-m-d',$row[0])."<td>$row[1]<td>$row[2]<td>$row[3]<td>$row[4]<td>$row[5]<td>$row[6]";
            //echo "<td><a href='viewagent.php?userid=$row[4]' onclick=\"javascript:return confirm('Are You Sure to Delete ?')\">Delete</a>";            
        }
    echo "</tbody></table>";
mysqli_free_result($result);
include './footer.php';
?>