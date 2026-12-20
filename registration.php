<?php
include"db.php";

if($_SERVER["REQUEST_METHOD"]==="POST"){


    $name=$_POST['name'];
    $email=$_POST['email'];
    $mobile=$_POST['mobile'];
    $username=$_POST['username'];
    $pass=password_hash($_POST['pass'],PASSWORD_DEFAULT);

    $sql=$conn->prepare("insert into users(name,email,mobile,usrname,password)values(?,?,?,?,?)");
    $sql->bind_param('ssiss',$name,$email,$mobile,$username,$pass);
    if($sql->execute()){
        header('Location:login.php'); 

    }
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Registration </title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <hr>
         <h1 class="text-center">Register</h1>
         <hr>
            <div
                class="container shadow col-5 rounded border mt-4 "
            >
                <form action="" method="POST">


                


                <div class="mb-3">
                    <label for="" class="form-label">Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        id=""
                        aria-describedby="helpId"
                        placeholder="enter Name"
                    />

                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Email</label>
                    <input
                        type="text"
                        class="form-control"
                        name="email"
                        id=""
                        aria-describedby="helpId"
                        placeholder="Enter Email"
                    />

                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Phone</label>
                    <input
                        type="text"
                        class="form-control"
                        name="mobile"
                        id=""
                        aria-describedby="helpId"
                        placeholder="enter mobile"
                    />

                </div>


                <div class="mb-3">
                    <label for="" class="form-label">Username</label>
                    <input
                        type="text"
                        class="form-control"
                        name="username"
                        id=""
                        aria-describedby="helpId"
                        placeholder="enter username"
                    />

                </div>
                
                   
                    
                        <div class="mb-3">
                            <label for="" class="form-label">Password</label>
                            <input
                                type="password"
                                class="form-control"
                                name="pass"
                                id=""
                                placeholder="enter password"
                            />
                        </div>
                        
                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Submit
                        </button>
                        
                </form>
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
