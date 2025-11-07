<?php
include './header1.php';
if(!isset($_POST['submit1'])) {
?>
<form name="f" action="donatorregn.php" method="post" onsubmit="return check()">
    <table class="form_tab">
        <thead>
            <tr>
                <th colspan="2">DONATOR REGISTRATION</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Name</th>
                <td><input type="text" name="dname" required autofocus></td>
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
                <th>Mobile</th>
                <td><input type="text" name="mobile" required maxlength="10"></td>
            </tr>
            <tr>
                <th>User Id(EMail)</th>
                <td><input type="text" name="userid" required></td>
            </tr>
            <tr>
                <th>Password</th>
                <td><input type="password" name="pwd" required></td>
            </tr>
            <tr>
                <th>Confirm Pwd</th>
                <td><input type="password" name="cpwd" required></td>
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
    mysqli_query($link, "insert into donator(dname,addr,city,mobile,userid,pwd) values('$dname','$addr','$city','$mobile','$userid','$pwd')");
    echo "<div class='center'>Donator Registered...!<br><a href='donatorregn.php'>Back</a></div>";
}
?>
<script>
    function check() {
        var mobile = f.mobile.value
        var email = f.userid.value
        var pwd = f.pwd.value
        var cpwd = f.cpwd.value
        
        if(!check_mobile(mobile)) {
            alert("Invlid Mobile Number")
            f.mobile.focus()
            return false
        }
        if(!check_email(email)) {
            alert("Invalid Email Id")
            f.userid.focus()
            return false
        }
        if(pwd!=cpwd) {
            alert("Confirm Password not Match")
            f.cpwd.focus()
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