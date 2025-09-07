<?php
session_start();

// Haddii user_id aysan jirin, u dir login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
include "sidebar.php";
include "header.php";
?>


<?php   
$conn = new mysqli('localhost', 'root', '', 'homs');

// Hubi haddii uu jiro xiriir khalad
if ($conn->connect_error) {
    die("<div class='alert alert-danger'>Database connection failed: " . $conn->connect_error . "</div>");
}



$conn = new mysqli('localhost', 'root', '', 'homs');

// Hubi haddii uu jiro xiriir khalad
if ($conn->connect_error) {
    die("<div class='alert alert-danger'>Database connection failed: " . $conn->connect_error . "</div>");
}

// DELETE User
if (isset($_GET['deleted_id'])) {
    $user_id = intval($_GET['deleted_id']);
    $sql = "DELETE FROM users WHERE user_id = $user_id";

    if ($conn->query($sql)) {
        echo "<script>alert('User deleted successfully!'); window.location='user.php';</script>";
    } else {
        echo "<script>alert('Error deleting user: " . $conn->error . "');</script>";
    }
}

// INSERT User
if (isset($_POST['submit_insert'])) {
    $allowed = array("png", "jpg", "jpeg", "gif");
    $uploads_dir = 'C:/xampp/htdocs/RealeState/assets/upload/';
    $uploads_dirpath = 'http://localhost/RealeState/assets/upload/';

    $name = $_FILES['userphoto']['name'];
    $ext = pathinfo($name, PATHINFO_EXTENSION);

    if (!in_array($ext, $allowed)) {
        echo "<script>alert('Invalid file type! Only images are allowed.');</script>";
    } else {
        $unique_name = uniqid() . '_' . $name;
        $file_path = $uploads_dir . $unique_name;

        if (move_uploaded_file($_FILES['userphoto']['tmp_name'], $file_path)) {
            $userphoto = $uploads_dirpath . $unique_name;
            $full_name = $_POST['full_name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $type = $_POST['type'];

            $sql = "INSERT INTO users (`full_name`, `email`, `password_hash`, `user_role`, `userphoto`) 
                    VALUES ('$full_name', '$email', '$password', '$type', '$userphoto')";

            if ($conn->query($sql)) {
                echo "<script>alert('User added successfully!'); window.location='user.php';</script>";
            } else {
                echo "<script>alert('Error: " . $conn->error . "');</script>";
            }
        } else {
            echo "<script>alert('File upload failed.');</script>";
        }
    }
}

// UPDATE User
if (isset($_POST['submit_update'])) {
    $user_id = intval($_POST['user_id']);
    $allowed = array("png", "jpg", "jpeg", "gif");
    $uploads_dir = 'C:/xampp/htdocs/RealeState/assets/upload/';
    $uploads_dirpath = 'http://localhost/RealeState/assets/upload/';

    $name = $_FILES['userphoto']['name'];
    $ext = pathinfo($name, PATHINFO_EXTENSION);

    if (!empty($name) && !in_array($ext, $allowed)) {
        echo "<script>alert('Invalid file type! Only images are allowed.');</script>";
    } else {
        $userphoto = $_POST['existing_photo'];
        if (!empty($name)) {
            $unique_name = uniqid() . '_' . $name;
            $file_path = $uploads_dir . $unique_name;

            if (move_uploaded_file($_FILES['userphoto']['tmp_name'], $file_path)) {
                $userphoto = $uploads_dirpath . $unique_name;
            } else {
                echo "<script>alert('File upload failed.');</script>";
            }
        }

        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $type = $_POST['type'];

        $sql = "UPDATE users SET 
                full_name='$full_name', 
                email='$email', 
                password='$password', 
                user_role='$type', 
                userphoto='$userphoto' 
                WHERE user_id='$user_id'";

        if ($conn->query($sql)) {
            echo "<script>alert('User updated successfully!'); window.location='user.php';</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    }
}
?>

<main class="content">
    <div class="container-fluid p-0">
        <h1 class="h3 mb-3">User Management</h1>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header border-bottom d-flex justify-content-between">
                        <h5 class="card-title mt-2">User Management</h5>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#CustomerModal" onclick="clearForm();">
                            <i class="fas fa-plus-circle"></i> New User
                        </button>
                    </div>
                    <div class="card-body">
                        <table id="CustomerTable" class="table table-striped DataTableResponsive">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>UserPhoto</th>
                                    <th>Fullname</th>
                                    <th>Email</th>
                                    <th>Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM users";
                                $result = $conn->query($sql);

                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . $row['user_id'] . "</td>";
                                        echo "<td><img src='" . $row['userphoto'] . "' width='80' height='70'></td>";
                                        echo "<td>" . $row['full_name'] . "</td>";
                                        echo "<td>" . $row['email'] . "</td>";
                                        echo "<td>" . $row['user_role'] . "</td>";
                                        echo "<td>
                                                <button class='btn btn-info' data-bs-toggle='modal' data-bs-target='#CustomerModal' 
                                                    onclick=\"populateForm(" . $row['user_id'] . ", '" . $row['full_name'] . "', '" . $row['email'] . "', '" . $row['user_role'] . "', '" . $row['userphoto'] . "');\">
                                                    <i class='fa fa-pencil'></i>
                                                </button>
                                                <a href='user.php?deleted_id=" . $row['user_id'] . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this user?');\">
                                                    <i class='fa fa-trash'></i>
                                                </a>
                                              </td>";
                                        echo "</tr>";
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="CustomerModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="formTitle">New User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm();">
                        <div class="modal-body">
                            <input type="hidden" name="user_id" id="user_id">
                            <input type="hidden" name="existing_photo" id="existing_photo">
                            <div class="form-group">
                                <label for="userphoto">User Photo</label>
                                <input type="file" class="form-control" name="userphoto" id="userphoto">
                            </div>
                            <div class="form-group">
                                <label for="full_name">Fullname</label>
                                <input type="text" class="form-control" name="full_name" id="full_name" placeholder="Enter Fullname">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" name="email" id="email" placeholder="Enter Email">
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" name="password" id="password" placeholder="Enter Password">
                            </div>
                            <div class="form-group">
                                <label for="type">Type</label>
                                <input type="text" class="form-control" name="type" id="type" placeholder="Enter Type">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="formSubmitButton" name="submit_insert">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function clearForm() {
    document.getElementById('formTitle').innerText = "New User";
    document.getElementById('user_id').value = "";
    document.getElementById('existing_photo').value = "";
    document.getElementById('userphoto').value = "";
    document.getElementById('full_name').value = "";
    document.getElementById('email').value = "";
    document.getElementById('password').value = "";
    document.getElementById('type').value = "";
    document.getElementById('formSubmitButton').name = "submit_insert";
}

function populateForm(user_id, full_name, email, user_role, userphoto) {
    document.getElementById('formTitle').innerText = "Update User";
    document.getElementById('user_id').value = user_id;
    document.getElementById('existing_photo').value = userphoto;
    document.getElementById('userphoto').value = "";
    document.getElementById('full_name').value = full_name;
    document.getElementById('email').value = email;
    document.getElementById('password').value = "";
    document.getElementById('type').value = user_role;
    document.getElementById('formSubmitButton').name = "submit_update";
}

function validateForm() {
    const fullName = document.getElementById('full_name').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value.trim();
    const type = document.getElementById('type').value.trim();

    if (!fullName || !email || !password || !type) {
        alert('All fields are required.');
        return false;
    }
    return true;
}
</script>

<?php include "footer.php"; ?>

