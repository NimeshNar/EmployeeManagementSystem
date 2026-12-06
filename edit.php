<?php

include 'db.php';


if(isset($_GET["id"])){

    $id=$_GET['id'];

    $sql=$conn->prepare("select * from emp where eid=?");
    $sql->bind_param('i',$id);
    $sql->execute();
    $users=$sql->get_result()->fetch_assoc();
}

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $id = $_POST["id"];
    $ename = $_POST["ename"];
    $eemail = $_POST["eemail"];
    $emobile = $_POST["emobile"];
    $edesign = $_POST["edesign"];
    $edepart = $_POST["edepart"];
    $esal = $_POST["esal"];
    $edate = $_POST["edate"];

    $sql = $conn->prepare("update emp set ename=?,eemail=?,emobile=?,edesignation=?,edepartment=?,esalary=?,joining_date=? where eid=?");
    $sql->bind_param('ssissdsi',$ename,$eemail,$emobile,$edesign,$edepart,$esal,$edate,$id);

    if($sql->execute()){
        header("Location:dashboard.php");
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
            <div class="container col-6 my-4 py-4 rounded shadow">
                <form method="POST">
                    <input type="hidden" name="id" value="<?=$users['eid']?>">
                    <div class="mb-3">
                        <label for="" class="form-label">Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="ename"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$users['ename']?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="eemail"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$users['eemail']?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Mobile</label>
                        <input
                            type="number"
                            class="form-control"
                            name="emobile"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$users['emobile']?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Designation</label>
                        <input
                            type="text"
                            class="form-control"
                            name="edesign"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$users['edesignation']?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Department</label>
                        <input
                            type="text"
                            class="form-control"
                            name="edepart"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$users['edepartment']?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Salary</label>
                        <input
                            type="number"
                            class="form-control"
                            name="esal"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$users['esalary']?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Joining Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="edate"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$users['joining_date']?>"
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
