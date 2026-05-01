<?php
include 'db.php';
if (isset($_GET['id'])) {
    $id=$_GET['id'];
    $sql=$conn->prepare('select * from projects where id=?');
    $sql->bind_param('i',$id);
    $sql->execute();
    $user=$sql->get_result()->fetch_assoc();
}
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=$_POST['name'];
    $desc=$_POST['desc'];
    $status=$_POST['status'];
    $start=$_POST['start'];
    $end=$_POST['end'];
    $sql=$conn->prepare('update projects set name=?,description=?,status=?,start_date=?,end_date=? where id=?');
    $sql->bind_param('sssssi',$name,$desc,$status,$start,$end,$id);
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
            <!-- place navbar here -->
        </header>
        <main>
            <h2 class="text-center my-5">You want to Edit???</h2>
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
                            value="<?=$user['name']?>"
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Description</label>
                         <input
                            type="text"
                            class="form-control"
                            name="desc"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$user['description']?>"
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Status</label><br>
                        <select name="status" id="" value="<?=$user['status']?>" class="rounded p-1">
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
                            value="<?=$user['start_date']?>"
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
                            value="<?=$user['end_date']?>"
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
            
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
