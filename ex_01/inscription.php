<?php
require("connection.php")
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap');
        * {
            font-family: 'Roboto', sans-serif;
        }
        body{
            margin: 0;
            padding: 0;
            color: #16a385;
            font-weight: bold;
        }
        form {
            height: 550px;
            width: 500px;
            padding:20px;
            margin: 15px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            border: black;
            box-shadow:0 6px 20px 0 rgba(0, 0, 0, 0.19);
            border-radius: 20px;
            
        }
         input[type=text], input[type=password], input[type=email] {
            width: 100%;
            padding: 15px 5px  ;
            margin: 15px 0 22px 0;
            display: flex;
            justify-content: center;
            border: none;
            background: #f1f1f1;
            text-align: left;
            border-radius: 15px;
     
        }

        .buttom{
            border: none;
            background:lightgreen;
            width: 50%;
            height: 40px;
            border-radius: 7px;
            transition-duration: 0.4s
        }

        .buttom:hover , .buttom:focus{
            background-color: #4b9e73; /* Green */
            color: white;
            cursor: pointer;
            width: 60%;
        }

        H2{
            color: #16a385 ;
        }

    </style>

</head>
<body>
    <?php
        if ( empty( $_POST ) ){
    ?>
    <form class="form_inscription" method="post">
        <h2>FORM REGISTER</h2>
        <label>Name</label>
        <input type="text" id="name" name="name" value="name">
        <label>Email</label>
        <input type="email" id="email" name="email" value="email@gmail.com">
        <label>Password</label>
        <input type="password" id="password" name="password" value="password" require>
        <label>Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" value="password" require>
        <button class="buttom" type="submit">Register</button>
    </form>
    <?php
        }else{
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $password_confirmation = $_POST['password_confirmation'];
        }
    ?>
    
</body>
</html>
