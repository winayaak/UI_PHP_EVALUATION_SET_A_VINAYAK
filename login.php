<?php
include"db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $email=$_POST['email'];
    $pass=$_POST['pass'];
    $sql=$conn->prepare("select password from users where email =?");
    $sql->bind_param('s',$email);
    $sql->execute();
    $sql->bind_result($password);
    $sql->fetch();
    if(password_verify($pass,$password)){
        $_SESSION['email']=$email;
        header('Location:dashboard.html');
    }
     else {

        echo "PASSWORD NOT MATCHED";

    }
    
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <style>
        body {
            margin: 0;
            padding: 20px;
            background: linear-gradient(120deg,
                rgb(239, 239, 139),
                rgb(236, 200, 133),
                rgb(132, 216, 236),
                rgb(235, 194, 235));
            background-size: 400% 400%;
            animation: gd 5s ease infinite;
        }

        @keyframes gd {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .container {
            max-width: 500px;
            margin: auto;
            margin-top: 100px;
            padding: 20px;
            box-shadow: 0px 8px 32px black;
            border-radius: 10px;
        }

        h2 { text-align: center; }

        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        input { padding: 10px; transition: transform 0.5s ease; }
        button { padding: 10px; background-color: blue; color: white; transition: transform 0.5s ease; }

        input:hover { background-color: lightblue; transform: scale(1.2); }
        button:hover { background-color: green; transform: scale(1.2); }
    </style>
</head>

<body>
    <div class="container">
        <h2>Login with us</h2>

        <form action="" method="post">
            <label for="name">Email</label>
            <input type="text" name="email" id="name">

            <label for="pass">Password</label>
            <input type="password" name="pass" id="pass">

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
