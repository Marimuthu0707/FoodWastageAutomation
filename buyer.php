<?php
include './adminheader.php';
if(!isset($_POST['submit1'])) {
?>
<div class="right">
    <a href="viewbuyers.php">View Buyers</a>
</div>
<form name="f" action="buyer.php" method="post" onsubmit="return check()">
    <table class="form_tab">
        <thead>
            <tr>
                <th colspan="2">BUYERS</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Orphanage Name</th>
                <td><input type="text" name="oname" required autofocus></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><textarea name="addr" required></textarea></td>
            </tr>
            <tr>
                <th>City</th>
                <td><input type="text" name="city" required></td>
            </tr>
            <tr>
                <th>Incharge</th>
                <td><input type="text" name="incharge" required></td>
            </tr>
            <tr>
                <th>Mobile</th>
                <td><input type="text" name="mobile" required maxlength="10"></td>
            </tr>
            <tr>
                <th>Land Line(If Any)</th>
                <td><input type="text" name="phone"></td>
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
    mysqli_query($link, "insert into buyers(oname,addr,city,incharge,mobile,phone) values('$oname','$addr','$city','$incharge','$mobile','$phone')");
    echo "<div class='center'>Buyer Record Stored...!<br><a href='buyer.php'>Back</a></div>";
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