<?php
include './adminheader.php';
if(isset($_GET['rid'])) {
    mysqli_query($link, "update drequest set reqstatus='issued' where id='$_GET[rid]'");
}
$result = mysqli_query($link, "select d.id,donatorid,dname,r.mobile,oname from drequest d,donator r,buyers b where d.donatorid=r.userid and d.oid=b.id and reqstatus='pending'") or die(mysqli_error($link));
echo "<hr><table class='report_tab' style='min-width:70%;'><thead><tr><th colspan='5'>DONATORS REQUEST";
    echo "<tr><th>Donator id<th>Name<th>Mobile<th>Orphanage<th>Task<tbody>";
        while($row = mysqli_fetch_row($result)) {            
            echo "<tr>";
            echo "<td>$row[1]<td>$row[2]<td>$row[3]<td>$row[4]";
            echo "<td><a href='viewreq.php?rid=$row[0]' onclick=\"javascript:return confirm('Are You Sure to Grant Request ?')\">Grant</a>";
        }        
    echo "</tbody></table>";
mysqli_free_result($result);
include './footer.php';
?>