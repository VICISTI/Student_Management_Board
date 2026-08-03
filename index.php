<?php
require "db.php";



$limit = 10;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$offset = ($page - 1) * $limit;



if(isset($_GET['search']) && $_GET['search'] != ""){

    $search = $_GET['search'];

    $query = "SELECT * FROM students
              WHERE name LIKE '%$search%'
              OR email LIKE '%$search%'
              OR course LIKE '%$search%'
              LIMIT $limit OFFSET $offset";

    $totalQuery = "SELECT * FROM students
                   WHERE name LIKE '%$search%'
                   OR email LIKE '%$search%'
                   OR course LIKE '%$search%'";

}
else{

    $query = "SELECT * FROM students
              LIMIT $limit OFFSET $offset";

    $totalQuery = "SELECT * FROM students";

}

$result = mysqli_query($conn, $query);

$count = mysqli_num_rows($result);

$totalResult = mysqli_query($conn, $totalQuery);

$totalRows = mysqli_num_rows($totalResult);

$totalPages = ceil($totalRows / $limit);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>



<body class="bg-light">

  <?php
if(isset($_GET['message'])){

    if($_GET['message'] == "added"){
?>
    <div class="alert alert-success alert-dismissible fade show">

        ✅ Student added successfully.

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

    </div>

<?php
    }
    elseif($_GET['message'] == "updated"){
?>

    <div class="alert alert-primary alert-dismissible fade show">

        ✅ Student updated successfully.

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

    </div>

<?php
    }

elseif($_GET['message'] == "deleted"){
?>

<div class="alert alert-danger alert-dismissible fade show">

    🗑️ Student deleted successfully.

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

</div>

<?php
}




}
?>



    <div class="container py-5">


        <div class="card shadow">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">

                <h3 class="mb-0">
                    Student Management System
                </h3>

                <a href="create.php" class="btn btn-light">
                    + Add Student
                </a>

            </div>

            <form method="GET" class="mb-3">

    <div class="input-group">

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Search by Name, Email or Course"
            value="<?= isset($_GET['search']) ? $_GET['search'] : ''; ?>">

        <button class="btn btn-primary" type="submit">
            Search
        </button>

    </div>

</form>

            <div class="card-body">



                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Age</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                 <tbody>

                 <nav>
    <ul class="pagination justify-content-center">

        <?php if($page > 1){ ?>

            <li class="page-item">
                <a class="page-link"
                   href="?page=<?= $page - 1; ?><?= isset($_GET['search']) ? '&search='.urlencode($_GET['search']) : '' ?>">
                    Previous
                </a>
            </li>

        <?php } ?>

        <?php for($i = 1; $i <= $totalPages; $i++){ ?>

            <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">

                <a class="page-link"
                   href="?page=<?= $i; ?><?= isset($_GET['search']) ? '&search='.urlencode($_GET['search']) : '' ?>">
                    <?= $i; ?>
                </a>

            </li>

        <?php } ?>

        <?php if($page < $totalPages){ ?>

            <li class="page-item">
                <a class="page-link"
                   href="?page=<?= $page + 1; ?><?= isset($_GET['search']) ? '&search='.urlencode($_GET['search']) : '' ?>">
                    Next
                </a>
            </li>

        <?php } ?>

    </ul>
</nav>

<?php
if($count > 0){

    while($row = mysqli_fetch_assoc($result)){
?>

<tr>

    <td><?= $row['id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['course']; ?></td>
    <td><?= $row['age']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
            Edit
        </a>

        <a href="delete.php?id=<?= $row['id']; ?>" class="btn delete-btn btn-danger btn-sm">
            Delete
        </a>
    </td>

</tr>

<?php
    }

}
else{
?>

<tr>
    <td colspan="6" class="text-center text-muted">
        No students found. Click <strong>Add Student</strong> at the top  right hand side to create student.
    </td>
</tr>

<?php
}
?>

</tbody>

                </table>


            </div>

       

        </div>
  <script>
    const deleteButtons = document.querySelectorAll(".delete-btn ");
    console.log(deleteButtons);
    
    deleteButtons.forEach(function(button){
        button.addEventListener("click", function(event){
            event.preventDefault();

            const answer = confirm("Are you sure you want to delete this student informations?");

            if(answer){
                window.location = button.href;
            }


        });
    });

  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>