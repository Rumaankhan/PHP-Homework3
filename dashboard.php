<?php
include 'db.php';
$result=$conn->query('select * from projects');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=$_POST['name'];
    $desc=$_POST['desc'];
    $status=$_POST['status'];
    $start=$_POST['start'];
    $end=$_POST['end'];
    $sql=$conn->prepare('insert into projects(name,description,status,start_date,end_date) values (?,?,?,?,?)');
    $sql->bind_param('sssss',$name,$desc,$status,$start,$end);
    if ($sql->execute()) {
        header('location:dashboard.php');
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
            class="navbar navbar-expand-sm navbar-light bg-light"
            >
            <div class="container">
                <a class="navbar-brand" href="#"><h1>Helloo <?php echo $_SESSION['username'] ?></h1></a>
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
                      
                        
                       
                    </ul>
                    <form class="d-flex my-2 my-lg-0">
                       
                        <a
                            name=""
                            id=""
                            class="btn btn-outline-danger"
                            href="logout.php"
                            role="button"
                            >Logout</a
                        >
                        
                    </form>
                </div>
            </div>
         </nav>
        

        
        </header>
        <main>
            <h2 class="text-center my-5" >Add Project</h2>
            <div
                class="container my-5 border col-4 p-5 shadow"
            >
                <form action="" method="post">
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
                        <label for="" class="form-label">Description</label>
                        <textarea class="form-control" name="desc" id="" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Status</label><br>
                        <select name="status" id="" class="rounded p-1">
                            <option value="pending">Pending</option>
                            <option value="in-progress">In-progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Start Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="start"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">End Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="end"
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
            

            <div
                class="container"
            >
                <div
                    class="table-responsive rounded"
                >
                    <table
                        class="table table-primary "
                    >
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Project Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Status</th>
                                <th scope="col">Start Date</th>
                                <th scope="col">End Date</th>
                                <th scope="col">Action</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row=$result->fetch_assoc()){ ?>
                            <tr>
                                <td><?= $row['id']?></td>
                                <td><?= $row['name']?></td>
                                <td><?= $row['description']?></td>
                                <td><?= $row['status']?></td>
                                <td><?= $row['start_date']?></td>
                                <td><?= $row['end_date']?></td>
                                <td><a
                                    name=""
                                    id=''
                                    class="btn btn-primary"
                                    href="edit.php?id=<?=$row['id']?>"
                                    role="button"
                                    >Edit</a
                                >
                                </td>
                                <td><a
                                    name=""
                                    id=''
                                    class="btn btn-danger"
                                    href="delete.php?id=<?=$row['id']?>"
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
