<?php
session_start();

// Haddii user_id aysan jirin, u dir login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
ob_start();
include "sidebar.php";
include "header.php";

$conn = new mysqli('localhost', 'root', '', 'homs');

// Check database connection
if ($conn->connect_error) {
    die("<div class='alert alert-danger'>Database connection failed: " . $conn->connect_error . "</div>");
}

// Remove booking
if (isset($_GET['remove_booking_id'])) {
    $remove_booking_id = $_GET['remove_booking_id'];
    $sql = "DELETE FROM bookings WHERE booking_id='$remove_booking_id'";
    if ($conn->query($sql)) {
        echo "<div class='alert alert-success'> Booking has been removed successfully </div>";
    } else {
        echo "<div class='alert alert-danger'> Failed to remove booking: " . $conn->error . "</div>";
    }
}
?>

<main class="content">
    <div class="container-fluid p-0">
        <h1 class="h3 mb-3">Booked Properties</h1>

        <!-- Booked Properties Listing -->
        <div class="row">
            <?php
            // Fetch booked properties
            $sql = "SELECT b.*, p.title, p.address, p.price, p.propertyimage, u.full_name 
                    FROM bookings b
                    LEFT JOIN properties p ON b.property_id = p.property_id
                    LEFT JOIN users u ON b.user_id = u.user_id
                    ORDER BY b.booking_id DESC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="<?php echo htmlspecialchars($row['propertyimage'] ?? 'default.jpg'); ?>" 
                         class="card-img-top" 
                         alt="Property Image"
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                        <p class="card-text text-muted"><?php echo htmlspecialchars($row['address']); ?></p>
                        <p class="card-text text-primary fw-bold">$<?php echo number_format($row['price'], 2); ?></p>
                        <p class="card-text">Booked by: <?php echo htmlspecialchars($row['full_name']); ?></p>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-info" onclick="printBooking(<?php echo htmlspecialchars(json_encode($row)); ?>);">
                                <i class="fas fa-print"></i> Print
                            </button>
                            <a href="?remove_booking_id=<?php echo $row['booking_id']; ?>" class="btn btn-danger" 
                               onclick="return confirm('Are you sure you want to remove this booking?');">
                                <i class="fas fa-trash"></i> Remove
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<div class='alert alert-warning'>No bookings found.</div>";
            }
            ?>
        </div>
    </div>
</main>

<script>
function printBooking(data) {
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Booking Details</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .details { margin-bottom: 20px; }
                img { max-width: 100%; height: auto; }
                .back-button { margin-top: 20px; text-align: center; }
                button { margin: 5px; padding: 10px; }
            </style>
        </head>
        <body>
            <h1>Booking Details</h1>
            <div class="details">
                <h2>${data.title}</h2>
                <p><strong>Address:</strong> ${data.address}</p>
                <p><strong>Price:</strong> $${parseFloat(data.price).toFixed(2)}</p>
                <p><strong>Booked by:</strong> ${data.full_name}</p>
            </div>
            <img src="${data.propertyimage}" alt="Property Image">
            <div class="back-button">
                <button onclick="window.close();">Back to Bookings</button>
                <button onclick="window.print();">Print</button>
            </div>
        </body>
        </html>
    `);
    printWindow.document.close();
}
</script>

<?php include "footer.php"; ?>
