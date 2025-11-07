<?php
include './adminheader.php';
if(!isset($_GET['fid'])) {
$result = mysqli_query($link, "select id,dt,donatorid,foodtype,descr,addr,foodstatus,pcount,pickup from foods where fstatus='pending'") or die(mysqli_error($link));    
    echo "<table class='report_tab'><thead><tr><th colspan='9'>FOOD DISTRIBUTION";
    echo "<tr><th>Date<th>Donator<th>Type<th>Descr<th>Address<th>Status<th>Persons<br>Count<th>Pickup<br> Time<th>Task<tbody>";
        while($row = mysqli_fetch_row($result)) {            
            echo "<tr>";
            foreach($row as $k=>$r) {
                if($k!=0 && $k!=1)
                    echo "<td>$r";
                else if($k==1)
                    echo "<td>".date('Y-m-d',$r);
            }
            echo "<td><a href='foodallot.php?fid=$row[0]' onclick=\"javascript:return confirm('Are You Sure to Allot ?')\">Allot</a>";            
        }
    echo "</tbody></table>";
mysqli_free_result($result);
} else {
    extract($_GET);
    $result = mysqli_query($link, "select userid,aname from agents");
    $result1 = mysqli_query($link, "select id,oname from buyers");
?>
<form name="f" action="foodallot1.php" method="post">
    <table class="form_tab">
        <thead>
            <tr>
                <th colspan="2">FOOD ALLOTMENT</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Select Agent</th>
                <td>
                    <select name="agentid">
                        <?php
                        while($row= mysqli_fetch_row($result)) {
                            echo "<option value='$row[0]'>$row[1]</option>";
                        }
                        mysqli_free_result($result);
                        ?>
                    </select>
                    <input type="hidden" name="foodid" value="<?php echo $fid;?>">
                </td>
            </tr>
            <tr>
                <th>Select Receiver</th>
                <td>
                    <select name="buyerid">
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
                    <input type="submit" name="submit1" value="Allot">
                </td>
            </tr>
        </tfoot>
    </table>
</form>
<?php
}
include './footer.php';
?>