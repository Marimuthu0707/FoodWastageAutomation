<?php
include './dheader.php';
if(!isset($_POST['submit1'])) {
?>
<div class="right">
    <a href="foodstatus.php">Request Status</a>
</div>
<form name="f" action="donatorhome.php" method="post">
    <table class="form_tab">
        <thead>
            <tr>
                <th colspan="2">FOOD AVAILABILITY</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Food Type</th>
                <td>
                    <select name="foodtype">
                        <option value="veg">Vegetarian</option>
                        <option value="nonveg">Non Veg</option>
                        <option value="veg/nonveg">Both</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th>Description</th>
                <td><textarea name="descr" required></textarea></td>
            </tr>
            <tr>
                <th>Available Address</th>
                <td><textarea name="addr" required></textarea></td>
            </tr>
            <tr>
                <th>Food Status</th>
                <td>
                    <select name="foodstatus">
                        <option value="good">Good</option>
                        <option value="average">Average</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th>Available for <br>person count</th>
                <td><input type="text" name="pcount" required size="5">  (Approx)</td>
            </tr>
            <tr>
                <th>Pick Up Time</th>
                <td><input type="text" name="pickup" required></td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">
                    <input type="submit" name="submit1" value="Submit">
                </td>
            </tr>
        </tfoot>
    </table>
</form>
<?php
} else {
    extract($_POST);
    $dt = time()+19800;
    mysqli_query($link, "insert into foods(dt,donatorid,foodtype,descr,addr,foodstatus,pcount,pickup) values('$dt','$_SESSION[donatorid]','$foodtype','$descr','$addr','$foodstatus','$pcount','$pickup')");
    echo "<div class='center'>Food Availability Send...!<br><a href='donatorhome.php'>Back</a></div>";
}
?>
<script>
    function check_regn() {
        var mobile = f.mobile.value
        
        if(!check_mobile(mobile)) {
            alert("Invlid Mobile Number")
            f.mobile.focus()
            return false
        }
        return true
    }
    function check_email(e) {
	var ep = /^\w+\.{0,1}\w+\@[a-z]+\.([a-z]{3}|[a-z]{2}\.[a-z]{2}){1}$/
	return e.match(ep)
    }
    function check_mobile(m) {
	var mp = /^[987]\d{9}$/
	return m.match(mp)
    }
</script>
<?php
include './footer.php';
?>