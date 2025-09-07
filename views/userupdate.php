<?php

include "sidebar.php";
include "header.php";

?>

<?php

// Update Data
$conn = new mysqli('localhost', 'root', '', 'homs');

if ($conn->connect_error) {
    $info = "<font color='red'>Connection Error has been occurred!</font>";
} else {
    $info = "<font color='green'>Connected successfully</font>";
}

if (isset($_POST['btnsubmit']) && isset($_GET['user_id'])){
    $allowed = array("png", "jpg", "jpeg", "gif");
    $uploads_dir = 'C:/xampp/htdocs/RealeState/assets/upload/';
    $uploads_dirpath = 'http://localhost/RealeState/assets/upload/';

    $name = $_FILES['userphoto']['name'];
    $ext = pathinfo($name, PATHINFO_EXTENSION);

    if (!in_array($ext, $allowed)) {
        echo "<script>alert('Invalid file type! Only images are allowed.');</script>";
        exit;
    }

    if (is_uploaded_file($_FILES['userphoto']['tmp_name'])) {
        $unique_name = uniqid() . '_' . $name;
        $file_path = $uploads_dir . $unique_name;

        if (move_uploaded_file($_FILES['userphoto']['tmp_name'], $file_path)) {
            echo "File uploaded successfully to: " . $file_path . "<br>";
            $full_name = $_POST['full_name'];
            $email = $_POST['email'];
            $pass = $_POST['password'];
            $typs = $_POST['type'];
            $userphoto = $uploads_dirpath . $unique_name;

    $sql = "UPDATE users SET full_name='$full_name', email='$email', user_role='$user_role', userphoto='$userphoto' WHERE user_id = $id";

    if($conn->query($sql)) {
        $info ="<div class='alert alert-success'> user has been updated successfully!</div>";

        
    }
    else {
        $info ="<div class='alert alert-danger'>Query Error! " . $conn->error . "</div>";

       
    }

    header("Location: user.php");

}
    }
}

?>

<!-- Modal -->
<div class="modal fade" id="CustomerModal" tabindex="-1" role="dialog" aria-hidden="true">
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <<div class="modal-header">
                <h5 class="modal-title">User Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form  action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="userphoto">User-Photo</label>
                    <input type="file" class="form-control form-control-sm " name="userphoto" id="userphoto"
                        aria-describedby="time" placeholder="Enter photo"  value="<?php if (isset($_GET["user_id"])) echo $row["userphoto"];?>">
                </div>
                <div class="form-group">
                    <label for="fullname">Fullname</label>
                    <input type="text" class="form-control" name="full_name" id="full_name"
                        aria-describedby="full_name" placeholder="Enter full_name" value="<?php if (isset($_GET["user_id"])) echo $row["full_name"];?>">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" name="email" id="email" aria-describedby="email"
                        placeholder="Enter Email" value="<?php if (isset($_GET["user_id"])) echo $row["email"];?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" name="password" id="password"
                        aria-describedby="password" placeholder="Enter Password">
                </div>
                <div class="form-group">
                    <label for="type">Type</label>
                    <input type="text" class="form-control" name="type" id="type" aria-describedby="type"
                        placeholder="Enter type" value="<?php if (isset($_GET["user_id"])) echo $row["type"];?>">
                </div>

                <div class="modal-footer d-flex justify-content-center">
                    <button type="button" class="btn btn-secondary py-2 px-3"
                        data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-primary py-2 px-4" id="submit" name="btnsubmit"
                        value="Save" />
                </div>

            </form>
        </div>
    </div>
</div>

<?php

include "footer.php";

?>