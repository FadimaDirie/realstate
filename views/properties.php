<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


$userRole = $_SESSION['user_role'] ?? '';
$isAdmin = $userRole === 'admin';
?>





<?php
ob_start();
    

include "sidebar.php";
include "header.php";

$conn = new mysqli('localhost', 'root', '', 'homs');

// Check database connection
if ($conn->connect_error) {
die("<script>
alert('Database connection failed: " . $conn->connect_error . "');
</script>");
}

// Insert or Update Property Data with validation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
$errors = [];
$property_id = $_POST['property_id'] ?? null;
$user_id = $_POST["user_id"];
$title = trim($_POST["title"]);
$description = trim($_POST["desc"]);
$properties = $_POST["property_type"];
$status = $_POST["status"];
$price = $_POST["price"];
$address = trim($_POST["addr"]);
$bedrooms = $_POST["bedrooms"];
$bathrooms = $_POST["bathrooms"];
$uploads_dir = 'C:/xampp/htdocs/RealeState/assets/upload/';
$uploads_dirpath = 'http://localhost/RealeState/assets/upload/';
$image_url = $_POST['existing_image'] ?? null;

// Server-side validations
if (empty($user_id)) $errors[] = "User is required.";
if (empty($title)) $errors[] = "Title is required.";
if (empty($description)) $errors[] = "Description is required.";
if (empty($properties)) $errors[] = "Property Type is required.";
if (empty($status)) $errors[] = "Status is required.";
if ($price <= 0) $errors[]="Price must be a positive number." ; if (empty($address)) $errors[]="Address is required." ;
    if ($bedrooms < 1) $errors[]="Bedrooms must be at least 1." ; if ($bathrooms < 1)
    $errors[]="Bathrooms must be at least 1." ; if (!empty($_FILES['propertyimage']['name'])) { $image_name=uniqid()
    . "_" . $_FILES['propertyimage']['name']; $image_path=$uploads_dir . $image_name; if
    (move_uploaded_file($_FILES['propertyimage']['tmp_name'], $image_path)) { $image_url=$uploads_dirpath . $image_name;
    } else { $errors[]="Failed to upload image." ; } } if (empty($errors)) { if ($property_id) { // Update Property
    $sql="UPDATE properties SET 
                    user_id='$user_id', 
                    title='$title', 
                    description='$description', 
                    property_type='$properties', 
                    status='$status', 
                    price='$price', 
                    address='$address', 
                    bedrooms='$bedrooms', 
                    bathrooms='$bathrooms', 
                    propertyimage='$image_url' 
                    WHERE property_id='$property_id'" ; $msg="updated" ; } else { // Insert New Property
    $sql="INSERT INTO properties 
                    (`user_id`, `title`, `description`, `property_type`, `status`, `price`, `address`, `bedrooms`, `bathrooms`, `propertyimage`) 
                    VALUES ('$user_id', '$title', '$description', '$properties', '$status', '$price', '$address', '$bedrooms', '$bathrooms', '$image_url')" ; $msg="added" ; } if ($conn->query($sql)) {
    echo "<script>
    alert('Property has been $msg successfully.');
    window.location = 'properties.php';
    </script>";
    } else {
    echo "<script>
    alert('Property has not been $msg: " . $conn->error . "');
    </script>";
    }
    } else {
    echo "<script>
    alert('" . implode("\\n", $errors) . "');
    </script>";
    }
    }

    // Handle Booking Confirmation

    if (isset($_GET['book_id'])) {
    $booking_id = $_GET['book_id'];
    $user_id = $_SESSION['user_id']; // Ensure the user is logged in

    if (!empty($booking_id) && !empty($user_id)) {
    $sql = "INSERT INTO bookings (property_id, user_id) VALUES ('$booking_id', '$user_id')";
    if ($conn->query($sql)) {
    header("Location: booking_receipt.php?booking_id=$booking_id&success=1");
    exit();
    } else {
    echo "<script>
    alert('Failed to confirm booking: " . $conn->error . "');
    </script>";
    }
    } else {
    echo "<script>
    alert('Invalid booking or user information.');
    </script>";
    }
    }






    // Delete Property
    if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM properties WHERE property_id='$delete_id'";
    if ($conn->query($sql)) {
    echo "<script>
    alert('Property has been deleted successfully.');
    window.location = 'properties.php';
    </script>";
    } else {
    echo "<script>
    alert('Property has not been deleted: " . $conn->error . "');
    </script>";
    }
    }
    ?>

<main class="content">
    <div class="container-fluid p-0">
        <h1 class="h3 mb-3">Properties Management</h1>
        <?php if ($isAdmin): ?>
        <div class="d-flex justify-content-end mb-3">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#CustomerModal">
                <i class="fas fa-plus-circle"></i> Add Property
            </button>
        </div>
        <?php endif; ?>

        <!-- Properties Listing -->
        <div class="row">
            <?php
            $sql = "SELECT p.*, u.full_name FROM properties p 
                    LEFT JOIN users u ON p.user_id = u.user_id 
                    ORDER BY p.property_id DESC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="<?php echo htmlspecialchars($row['propertyimage'] ?? 'default.jpg'); ?>"
                        class="card-img-top" alt="Property Image" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                        <p class="card-text text-muted"><?php echo htmlspecialchars($row['address']); ?></p>
                        <p class="card-text text-primary fw-bold">$<?php echo number_format($row['price'], 2); ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-bed"></i> <?php echo $row['bedrooms']; ?> Beds</span>
                            <span><i class="fas fa-bath"></i> <?php echo $row['bathrooms']; ?> Baths</span>
                            <span><i class="fas fa-tag"></i> <?php echo ucfirst($row['status']); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mt-3">
                            <a href="javascript:void(0)"
                                onclick="confirmBooking('?book_id=<?php echo $row['property_id']; ?>')"
                                class="btn btn-primary">
                                <i class="fas fa-bookmark"></i> Book
                            </a>
                            <?php if ($isAdmin): ?>
                            <button class="btn btn-warning"
                                onclick="populateForm(<?php echo htmlspecialchars(json_encode($row)); ?>);">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="?delete_id=<?php echo $row['property_id']; ?>" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this property?');">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<div class='alert alert-warning'>No properties found.</div>";
            }
            ?>
        </div>
    </div>
</main>

<!-- Modal for Adding/Editing Property -->
<div class="modal fade" id="CustomerModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="propertiesForm" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Property Form</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="property_id" id="property_id">
                    <input type="hidden" name="existing_image" id="existing_image">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">User</label>
                        <select class="form-control" id="user_id" name="user_id" required>
                            <option value="">-- Select a User --</option>
                            <?php
                            $user_result = $conn->query("SELECT user_id, full_name FROM users ORDER BY full_name ASC");
                            if ($user_result && $user_result->num_rows > 0) {
                                while ($user_row = $user_result->fetch_assoc()) {
                                    echo "<option value='" . $user_row['user_id'] . "'>" . htmlspecialchars($user_row['full_name']) . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="desc" class="form-label">Description</label>
                        <textarea class="form-control" id="desc" name="desc" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="property_type" class="form-label">Property Type</label>
                        <select class="form-control" id="property_type" name="property_type" required>
                            <option value="">-- Select Type --</option>
                            <option value="House">House</option>
                            <option value="Apartment">Apartment</option>
                            <option value="Villa">Villa</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="">-- Select Status --</option>
                            <option value="Rent">Rent</option>
                            <option value="Sale">Sale</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" class="form-control" id="price" name="price" required>
                    </div>
                    <div class="mb-3">
                        <label for="addr" class="form-label">Address</label>
                        <input type="text" class="form-control" id="addr" name="addr" required>
                    </div>
                    <div class="mb-3">
                        <label for="bedrooms" class="form-label">Bedrooms</label>
                        <input type="number" class="form-control" id="bedrooms" name="bedrooms" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="bathrooms" class="form-label">Bathrooms</label>
                        <input type="number" class="form-control" id="bathrooms" name="bathrooms" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="propertyimage" class="form-label">Image</label>
                        <input type="file" class="form-control" id="propertyimage" name="propertyimage">
                        <img id="property_preview" src="" alt="Preview"
                            style="width: 100px; margin-top: 10px; display: none;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="submit">Save Property</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function clearForm() {
    document.getElementById('propertiesForm').reset();
    document.getElementById('property_id').value = "";
    document.getElementById('existing_image').value = "";
    document.getElementById('property_preview').style.display = 'none';
}

function populateForm(data) {
    document.getElementById('property_id').value = data.property_id;
    document.getElementById('user_id').value = data.user_id;
    document.getElementById('title').value = data.title;
    document.getElementById('desc').value = data.description;
    document.getElementById('property_type').value = data.property_type;
    document.getElementById('status').value = data.status;
    document.getElementById('price').value = data.price;
    document.getElementById('addr').value = data.address;
    document.getElementById('bedrooms').value = data.bedrooms;
    document.getElementById('bathrooms').value = data.bathrooms;
    document.getElementById('existing_image').value = data.propertyimage;
    document.getElementById('property_preview').src = data.propertyimage;
    document.getElementById('property_preview').style.display = 'block';
    const modal = new bootstrap.Modal(document.getElementById('CustomerModal'));
    modal.show();
}

function confirmBooking(url) {
    if (confirm('Are you sure you want to book this property?')) {
        window.location.href = url;
    }
}
</script>
<?php include "footer.php"; ?>