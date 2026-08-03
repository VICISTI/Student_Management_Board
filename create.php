<?php
require "db.php";

if(isset($_POST['save_student'])){

$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];
$age = $_POST['age'];

if(empty($name) || empty($email) || empty($course) || empty($age)){
    die("All fields are required.");
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    die("invalid email address.");
}

if($age < 18 || $age > 100 ){
    die("Age must be between 18 and 100.");
}

$query = "INSERT INTO students(name, email, course, age) VALUES ('$name', '$email', '$course', '$age')";

mysqli_query($conn, $query);

header("Location: index.php?message=added");
exit();

}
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
                    Add New Student

                </h3>
            </div>

            <div class="card-body">

                <form action="" method="POST">

                    <div class="mb-3">

                        <label class="form-label text-primary-emphasis">
                            Student Name
                        </label>
                        <input type="text" name="name" class="form-control" placeholder="Enter student name here" required >
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-primary-emphasis">
                            Student Email
                        </label>
                        <input type="email" name="email" placeholder="Enter student email here" class="form-control" required >
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-primary-emphasis">
                            Student Course
                        </label>
                        <input type="text" name="course" placeholder="Enter student course here" class="form-control" required > 
                    </div>


                    <div class="mb-3">
                        <label class="form-label text-primary-emphasis " >
                            Student Age
                        </label>
                        <input type="number" name="age" class="form-control" placeholder="Enter Student Age here" required>
                    </div>


               <div class="mb-3">
                
                   <button class="btn btn-success" name="save_student" type="submit" >
                       Save Student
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