<?php

include 'db.php';

$result = $conn->query("select * from emp");

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $ename = $_POST["ename"];
    $eemail = $_POST["eemail"];
    $emobile = $_POST["emobile"];
    $edesign = $_POST["edesign"];
    $edepart = $_POST["edepart"];
    $esal = $_POST["esal"];
    $edate = $_POST["edate"];

    $sql = $conn->prepare("insert into emp(ename,eemail,emobile,edesignation,edepartment,esalary,joining_date) values(?,?,?,?,?,?,?)");
    $sql->bind_param('ssissds',$ename,$eemail,$emobile,$edesign,$edepart,$esal,$edate);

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
            <nav
                class="navbar navbar-expand-sm navbar-dark bg-dark"
            >
                <div class="container">
                    <a class="navbar-brand" href="#">Employee_Management</a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" aria-current="page"
                                    >Hello, <?= $_SESSION["name"]?>
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                        </ul>
                        <form class="d-flex my-2 my-lg-0" action="logout.php" method="POST">
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
            <h1 class="text-center">Insert Employee Data!</h1>
            <div class="container col-6 my-4 py-4 rounded shadow">
                <form method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="ename"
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
                            name="eemail"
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
                            name="emobile"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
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
            

            <div class="container my-4 py-4 rounded shadow">
                <div
                    class="table-responsive"
                >
                    <table
                        class="table table-primary"
                    >
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">NAME</th>
                                <th scope="col">EMAIL</th>
                                <th scope="col">MOBILE</th>
                                <th scope="col">DESIGNATION</th>
                                <th scope="col">DEPARTMENT</th>
                                <th scope="col">SALARY</th>
                                <th scope="col">JOINING DATE</th>
                                <th scope="col">ACTION</th>
                                <th scope="col">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row=$result->fetch_assoc()) { ?>
                            <tr class="">
                                <td><?= $row["eid"]?></td>
                                <td><?= $row["ename"]?></td>
                                <td><?= $row["eemail"]?></td>
                                <td><?= $row["emobile"]?></td>
                                <td><?= $row["edesignation"]?></td>
                                <td><?= $row["edepartment"]?></td>
                                <td><?= $row["esalary"]?></td>
                                <td><?= $row["joining_date"]?></td>
                                <td><a
                                    name=""
                                    id=""
                                    class="btn btn-success"
                                    href="edit.php?id=<?=$row['eid']?>"
                                    role="button"
                                    >Edit</a
                                >
                                </td>
                                <td><a
                                    name=""
                                    id=""
                                    class="btn btn-danger"
                                    href="delete.php?id=<?=$row['eid']?>"
                                    role="button"
                                    >Delete</a
                                >
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                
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
