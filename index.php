<?php include 'header.php'; ?>
<?php include 'dbconn.php'; ?>
<?php 
session_start();
if (!isset($_SESSION['user'])) {
    header("location:login.php");
    exit();} 

    ?>
<style>
    body {
        background-color: #f8f9fa; /* لون خلفية مريح للعين */
    }
    .main-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1); /* ظل خفيف للحاوية */
        margin-top: 50px;
    }
    .table thead {
        background-color: #343a40;
        color: white;
    }
    .table-hover tbody tr:hover {
        background-color: #f1f4f9; /* تغيير اللون عند تمرير الفأرة */
        transition: 0.3s;
    }
    .btn-primary {
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
        box-shadow: 0 4px 6px rgba(13, 110, 253, 0.2);
    }
    .modal-content {
        border: none;
        border-radius: 15px;
    }
    .modal-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #eee;
        border-radius: 15px 15px 0 0;
    }
    .form-control:focus {
        box-shadow: none;
        border-color: #0d6efd; /* تحسين مظهر حقول الإدخال عند الضغط */
    }
</style>

<div class="container">
    <div class="main-card">
        <div class="row mb-4 align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold text-dark">
                    <i class="fas fa-users-graduate me-2"></i> All Students
                </h2>
            </div>
            <div class="col-md-6 text-md-end text-center mt-3 mt-md-0">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg">
                    <i class="fas fa-plus-circle"></i> Add New Student
                </button>
            </div>
        </div>

        <div class="modal fade bd-example-modal-lg" tabindex="-1" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow-lg">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="myLargeModalLabel">Add New Student</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <form action="add_student.php" method="POST" id="studentForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">First Name</label>
                                    <input name="first_name" type="text" class="form-control" placeholder="John">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Last Name</label>
                                    <input name="last_name" type="text" class="form-control" placeholder="Doe">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-semibold">Age</label>
                                    <input name="age" type="number" class="form-control" placeholder="20">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <input type="submit" form="studentForm" class="btn btn-success px-4" value="Add Student" name="add_students">
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="py-3">ID</th>
                        <th class="py-3">First Name</th>
                        <th class="py-3">Last Name</th>
                        <th class="py-3">Age</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM student";
                    $result = mysqli_query($conn, $query);
                    if(!$result){
                        die("Query Failed: " . mysqli_error($conn));
                    } else {
                        while($row = mysqli_fetch_assoc($result)){
                            echo "<tr>";
                            echo "<td class='fw-bold text-muted'>#" . $row['id'] . "</td>";
                            echo "<td>" . $row['first_name'] . "</td>";
                            echo "<td>" . $row['last_name'] . "</td>";
                            echo "<td><span class='badge bg-info text-dark'>" . $row['age'] . " Years</span></td>";
                            echo "<td><a href='update.php?id=" . $row['id'] . "' class='btn btn-sm btn-outline-primary'>Update</a></td>";
                            echo "<td><a href='delete.php?id=" . $row['id'] . "' class='btn btn-sm btn-outline-danger'>Delete</a></td>";
                            echo "</tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>