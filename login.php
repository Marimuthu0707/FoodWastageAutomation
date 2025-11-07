<?php
include './header1.php';
if(!isset($_POST['submit1'])) {
?>
<form name="f" action="login.php" method="post">
    <table class="form_tab">
        <thead>
            <tr>
                <th colspan="2">LOGIN</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>UserId</th>
                <td><input type="text" name="userid" required autofocus></td>
            </tr>
            <tr>
                <th>Password</th>
                <td><input type="password" name="pwd" required></td>
            </tr>
            <tr>
                <th>Type</th>
                <td>
                    <select name="utype">
                        <option value="donator">Donator</option>
                        <option value="agent">Agent</option>
                        <option value="admin">Admin</option>
                    </select>
                </td>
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
    if(strcasecmp($utype, "admin")==0) {
        $result = mysqli_query($link, "select * from admin where userid='$userid' and pwd='$pwd'") or die(mysqli_error($link));
        if(mysqli_num_rows($result)>0) {            
            $_SESSION['adminuserid']=$userid;
            header("Location:adminhome.php");
        } else {
            echo "<div class='center'>Invalid Userid/Password...!<br></div>";
        }
        mysqli_free_result($result);
    } else if(strcasecmp($utype, "donator")==0) {
        $result = mysqli_query($link, "select * from donator where userid='$userid' and pwd='$pwd'") or die(mysqli_error($link));
        if(mysqli_num_rows($result)>0) {
            $row = mysqli_fetch_row($result);
            $_SESSION['dname']=$row[0];
            $_SESSION['donatorid']=$userid;
            header("Location:donatorhome.php");
        } else {
            echo "<div class='center'>Invalid Userid/Password...!<br></div>";
        }
        mysqli_free_result($result);
    } else if(strcasecmp($utype, "agent")==0) {
        $result = mysqli_query($link, "select * from agents where userid='$userid' and pwd='$pwd'") or die(mysqli_error($link));
        if(mysqli_num_rows($result)>0) {
            $row = mysqli_fetch_row($result);
            $_SESSION['aname']=$row[0];
            $_SESSION['agentid']=$userid;
            header("Location:agenthome.php");
        } else {
            echo "<div class='center'>Invalid Userid/Password...!<br></div>";
        }
        mysqli_free_result($result);
    }
    echo "<div class='center'><a href='login.php'>Back</a></div>";
}
include './footer.php';
?>