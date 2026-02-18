<?php

// 1. انقل التضمين إلى أعلى الصفحة لضمان توفر $conn في كل مكان
include 'dbconn.php'; 
include 'header.php';

// التأكد من وجود ID في الرابط عند تحميل الصفحة لأول مرة
if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    $query = "SELECT * FROM student WHERE id = '$id'";
    $result = mysqli_query($conn, $query);

    if(!$result){
        die("Query Failed: " . mysqli_error($conn));
    } else {
        $row = mysqli_fetch_assoc($result);
    }
} 

// 2. معالجة عملية التحديث (Update)
if(isset($_POST['update_student'])){
    // جلب الـ ID من حقل مخفي (Hidden Input) أو من الرابط
    // الأفضل استخدام الحقل المخفي لضمان وصوله مع الـ POST
    $id_to_update = $_POST['student_id']; 
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $age = $_POST['age'];

    $update_query = "UPDATE student SET first_name='$first_name', last_name='$last_name', age='$age' WHERE id='$id_to_update'";
    
    if(mysqli_query($conn, $update_query)){
        // إعادة التوجيه لصفحة العرض الرئيسية بعد النجاح لتجنب تكرار الإرسال
        header("location:index.php?update_msg=Success");
        exit(); 
    } else {
        die("Error updating student: " . mysqli_error($conn));
    }
}
?>

<div class="container mt-5">
    <form action="" method="POST">
        <div class="row card p-4 shadow-sm">
            <input type="hidden" name="student_id" value="<?php echo isset($id) ? $id : ''; ?>">

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">First Name</label>
                <input name="first_name" type="text" class="form-control" 
                       value="<?php echo isset($row['first_name']) ? $row['first_name'] : ''; ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Last Name</label>
                <input name="last_name" type="text" class="form-control" 
                       value="<?php echo isset($row['last_name']) ? $row['last_name'] : ''; ?>">
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label fw-semibold">Age</label>
                <input name="age" type="number" class="form-control" 
                       value="<?php echo isset($row['age']) ? $row['age'] : ''; ?>">
            </div>
            
            <div class="col-12 mt-2 text-center">
                <input type="submit" name="update_student" class="btn btn-success px-5" value="Update Student">
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>