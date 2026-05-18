<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=$_POST['fullname'];
    $username=$_POST['username'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $password=password_hash($_POST['password'],PASSWORD_BCRYPT);

    $sql=$con->prepare('insert into user_deatils(fullname,username,email,phone,password)values(?,?,?,?,?)');
    $sql->bind_param('sssss',$name,$username,$email,$phone,$password);
    if($sql->execute()){
        header('location:login.php');
    } else{
        echo"error";
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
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

        <div
            class="container"
        >
            <form action="" method='post'>
            <div class="mb-3">
                <div class="mb-3">
                    <label for="" class="form-label">Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="Name"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    <div class="mb-3">
                        <label for="" class="form-label">Username</label>
                        <input
                            type="text"
                            class="form-control"
                            name="Username"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        <div class="mb-3">
                            <label for="" class="form-label">Email</label>
                            <input
                                type="text"
                                class="form-control"
                                name="Email"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            <div class="mb-3">
                                <label for="" class="form-label">Number</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    name="Number"
                                    id=""
                                    aria-describedby="helpId"
                                    placeholder=""
                                />
                                <div class="mb-3">
                                    <label for="" class="form-label">Password</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        name="Password"
                                        id=""
                                        aria-describedby="helpId"
                                        placeholder=""
                                    />
                                    <button
                                        type="submit"
                                        class="btn btn-primary"
                                    >
                                        Register
                                    </button>
                                    
                                </div>
                                
                            </div>
                            
                        </div>
                        
                    </div>
                    
                </div>
                

            </div>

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
