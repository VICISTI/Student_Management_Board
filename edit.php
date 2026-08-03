
<?php
require "db.php";

$id = $_GET['id'];

$query = "SELECT * FROM students WHERE id = '$id' ";

$result =  mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);


if (isset($_POST['update_student'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $age = $_POST['age'];

    $query = "UPDATE students SET
    
    name = '$name',
    email = '$email',
    course = '$course',
    age = '$age'
    WHERE id = '$id'";
  
  mysqli_query($conn, $query);
  
  header("Location: index.php?message=updated");
  exit();
};


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Add student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">
    <div class="container py-5">

        <div class="card shadow">

            <div class="card-header bg-success text-white ">

                <h3 class="mb-0 text-center">
                    Eidt Student

                </h3>
            </div>

            <div class="card-body">

                <form action="" method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            Student Name
                        </label>
                        <input type="text" name="name" class="form-control" placeholder="Enter student name" value="<?= $row['name']; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Student Email
                        </label>
                        <input type="email" name="email" placeholder="Enter student email" class="form-control" value="<?= $row['email'];?>" >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Student Course
                        </label>
                        <input type="text" name="course" placeholder="Enter student course" class="form-control" value="<?= $row['course']; ?>">
                    </div>


                    <div class="mb-3">
                        <label class="form-label">
                            Student Age
                        </label>
                        <input type="number" name="age" class="form-control" placeholder="Enter Student Age" value="<?= $row['age']; ?>">
                    </div>


               <div class="mb-3">
                
                   <button class="btn btn-success" name="update_student" type="submit" >
                       Update Student
                    </button>
                    
                    <a href="index.php" class="btn btn-secondary" >
                        Back
                    </a>
               </div>



                </form>
            </div>




        </div>



    </div>

</body>

</html>