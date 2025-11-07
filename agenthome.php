<?php
include './agentheader.php';
$result = mysqli_query($link, "select f.id,dt,dname,foodtype,f.addr,foodstatus,pcount,pickup,oname,b.addr,b.mobile from foods f,donator d,buyers b where fstatus!='pending' and agentid='$_SESSION[agentid]' and d.userid=f.donatorid and f.buyerid=b.id") or die(mysqli_error($link));    
    echo "<table class='report_tab' style='min-width:75%;'><thead><tr><th colspan='10'>FOOD DISTRIBUTION";
    echo "<tr><th>Date<th>Donator<th>Type<th>Address<th>Status<th>Persons<br>Count<th>Pickup<br> Time<th>Home Name<th>Address<th>Home<br>Mobile<tbody>";
        while($row = mysqli_fetch_row($result)) {            
            echo "<tr>";
            foreach($row as $k=>$r) {
                if($k!=0 && $k!=1)
                    echo "<td>".nl2br($r);
                else if($k==1)
                    echo "<td>".date('Y-m-d',$r);
            }
            //echo "<td><a href='foodallot.php?fid=$row[0]' onclick=\"javascript:return confirm('Are You Sure to Allot ?')\">Allot</a>";            
        }
    echo "</tbody></table>";
mysqli_free_result($result);
include './footer.php';
?>