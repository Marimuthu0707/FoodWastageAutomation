<?php
include './dheader.php';
if(!isset($_POST['submit1'])) {
    $result1 = mysqli_query($link, "select id,oname from buyers");
?>
<form name="f" action="vieworphanage.php" method="post">
    <table class="form_tab">
        <thead>
            <tr>
                <th colspan="2">VIEW ORPHANAGE</th>
            </tr>
        </thead>
        <tbody>            
            <tr>
                <th>Select Orphanage</th>
                <td>
                    <select name="oid">
                        <?php
                        while($row= mysqli_fetch_row($result1)) {
                            echo "<option value='$row[0]'>$row[0] - $row[1]</option>";
                        }
                        mysqli_free_result($result1);
                        ?>
                    </select>
                </td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">
                    <input type="submit" name="submit1" value="Send Request">
                </td>
            </tr>
        </tfoot>
    </table>
</form>
<?php
$result = mysqli_query($link, "select oname,addr,city,incharge,mobile,phone from buyers where id in (select oid from drequest where donatorid='$_SESSION[donatorid]' and reqstatus!='pending')");
echo "<hr><table class='report_tab' style='min-width:70%;'><thead><tr><th colspan='6'>ORPHANAGE INFO";
    echo "<tr><th>Name<th>Address<th>City<th>Incharge<th>Mobile<th>Phone<tbody>";
        while($row = mysqli_fetch_row($result)) {            
            echo "<tr>";
            echo "<td>$row[0]<td>$row[1]<td>$row[2]<td>$row[3]<td>$row[4]<td>$row[5]";
        }
    echo "</tbody></table>";
mysqli_free_result($result);
} else {
    extract($_POST);
    mysqli_query($link, "insert into drequest(donatorid,oid) values('$_SESSION[donatorid]','$oid')");
    echo "<div class='center'>Request Send Successfully...!<br><a href='vieworphanage.php'>Back</a></div>";
}
include './footer.php';
?>