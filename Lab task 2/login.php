<?php
include "../LabTaskFinal/Loginvalidation.php";
?>
<?php
$name = "";
$email = "";
$website = "";
$comment = "";
$gender = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $website = trim($_POST["website"] ?? "");
        $comment = trim($_POST["comment"] ?? "");
        $gender = trim($_POST["gender"] ?? "");
        
        
        if(!empty($name))
            {
                echo "Name: ".$name;
                echo "<br>";
            }
            else{
                echo "Name is required";
                echo "<br>";
            }
        if(!empty($email))
            {
                echo "E-mail: ".$email;
                echo "<br>";
            }
            else{
                echo "E-mail is required";
                echo "<br>";
            }
        if(!empty($website))
            {
                echo "Website: ".$website;
                echo "<br>";
            }
        if(!empty($comment))
            {
                echo "Comment: ".$comment;
                echo "<br>";
            }
        if(!empty($gender))
            {
                echo "Gender: ".$gender;
                echo "<br>";
            }
            else{
                echo "Gender is required";
                echo "<br>";
            }
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP Form Validation Example</title>
    <script>
        function collect_data() {
            let name = document.getElementById("name").value.trim();
            let email = document.getElementById("email").value.trim();
            let genderSelected = false;
            let genders = document.getElementsByName("gender");
            let valid = true;
            let message = "";

            if (name === "") {
                message += "Name is required\n";
                valid = false;
            }
            if (email === "") {
                message += "E-mail is required\n";
                valid = false;
            }
            for (let i = 0; i < genders.length; i++) {
                if (genders[i].checked) {
                    genderSelected = true;
                    break;
                }
            }
            if (!genderSelected) {
                message += "Gender is required\n";
                valid = false;
            }
            if (!valid) {
                alert(message);
            }

            return valid;
        }
    </script>
</head>
<body>

    <h2>PHP Form Validation Example</h2>
    <font color="red">* required field</font>
    <br><br>

    <form method="post" action="" onsubmit="return collect_data()">

       
        <label for="name">Name:</label>
        <input type="text" id="name" name="name">
        <font color="red">*</font>
        <br><br>

       
        <label for="email">E-mail:</label>
        <input type="text" id="email" name="email">
        <font color="red">*</font>
        <br><br>

        
        <label for="website">Website:</label>
        <input type="text" id="website" name="website">
        <br><br>

        <label for="comment">Comment:</label>
        <textarea id="comment" name="comment" rows="5" cols="40"></textarea>
        <br><br>

      
        <label>Gender:</label>
        <input type="radio" name="gender" value="female"> Female
        <input type="radio" name="gender" value="male"> Male
        <input type="radio" name="gender" value="other"> Other
        <font color="red">*</font>
        <br><br>

        
        
        <table>
            

            <tr>
                <td colspan="2">
                    <input type="checkbox" id="remember" name="remember" value="1" <?php echo $remember ? 'checked' : ''; ?>>
                    <label for="remember"> Remember Me</label>
                </td>
            </tr>

            <tr>
                <td colspan="2">
                    <input type="submit" id="submit" value="LogIn">
                    <input type="reset" id="reset">
                </td>

    </form>

</body>
</html>