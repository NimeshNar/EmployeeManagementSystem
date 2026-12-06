<?php

include 'db.php';
if($_SERVER["REQUEST_METHOD"] === "POST"){

    $name = $_POST["name"];
    $email = $_POST["email"];
    $pass = password_hash($_POST["pass"],PASSWORD_BCRYPT);
    $mobile = $_POST["mobile"];
    $gender = $_POST["gender"];
    $city = $_POST["city"];
    $dept = $_POST["dept"];

    $sql = $conn->prepare("insert into users(name,email,password,mobile,gender,city,department) values(?,?,?,?,?,?,?)");
    $sql->bind_param('sssisss',$name,$email,$pass,$mobile,$gender,$city,$dept);

    if($sql->execute()){
        header("Location:login.php");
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
            <h1 class="text-center">Register With Us!</h1>
            <div class="container col-6 my-4 py-4 rounded shadow">
                <form method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            name="pass"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Mobile</label>
                        <input
                            type="number"
                            class="form-control"
                            name="mobile"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="form-check">
                        <label class="form-check-label">
                            <input
                                class="form-check-input"
                                name="gender"
                                id="Male"
                                type="radio"
                                value="Male"
                                aria-label="Text for screen reader"
                            />Male
                        </label>
                    </div>
                    <div class="form-check">
                        <label class="form-check-label">
                            <input
                                class="form-check-input"
                                name="gender"
                                id="Female"
                                type="radio"
                                value="Female"
                                aria-label="Text for screen reader"
                            />Female
                        </label>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <select
                            class="form-select form-select-lg"
                            name="city"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="Mumbai">Mumbai</option>
                            <option value="Pune">Pune</option>
                            <option value="Nashik">Nashik</option>
                            <option value="Nagpur">Nagpur</option>
                            <option value="Kolhapur">Kolhapur</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Department</label>
                        <select
                            class="form-select form-select-lg"
                            name="dept"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="IT">IT</option>
                            <option value="HR">HR</option>
                            <option value="Accounts">Accounts</option>
                            <option value="Sales">Sales</option>
                        </select>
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
