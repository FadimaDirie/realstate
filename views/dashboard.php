<?php
session_start();

// Haddii user_id aysan jirin, u dir login.php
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
?>
<main class="content">
    <div class="container-fluid p-0">

        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h3>Dashboard</h3>
            </div>
        </div>
        
        <div class="row">
            <!-- Fetch Counts from Database -->
            <?php
            $conn = new mysqli('localhost', 'root', '', 'homs');

            // Fetch All Bookings Count
            $booking_query = "SELECT COUNT(*) AS total_bookings FROM bookings";
            $booking_result = $conn->query($booking_query);
            $total_bookings = ($booking_result && $booking_result->num_rows > 0) ? $booking_result->fetch_assoc()['total_bookings'] : 0;

            // Fetch All Properties Count
            $properties_query = "SELECT COUNT(*) AS total_properties FROM properties";
            $properties_result = $conn->query($properties_query);
            $total_properties = ($properties_result && $properties_result->num_rows > 0) ? $properties_result->fetch_assoc()['total_properties'] : 0;

            // Fetch All Users Count
            $users_query = "SELECT COUNT(*) AS total_users FROM users";
            $users_result = $conn->query($users_query);
            $total_users = ($users_result && $users_result->num_rows > 0) ? $users_result->fetch_assoc()['total_users'] : 0;

            // Fetch Rent and Sale Properties Count
            $rent_query = "SELECT COUNT(*) AS rent_properties FROM properties WHERE status='Rent'";
            $rent_result = $conn->query($rent_query);
            $total_rent = ($rent_result && $rent_result->num_rows > 0) ? $rent_result->fetch_assoc()['rent_properties'] : 0;

            $sale_query = "SELECT COUNT(*) AS sale_properties FROM properties WHERE status='Sale'";
            $sale_result = $conn->query($sale_query);
            $total_sale = ($sale_result && $sale_result->num_rows > 0) ? $sale_result->fetch_assoc()['sale_properties'] : 0;
            ?>
            
            <!-- All Bookings Card -->
            <div class="col-12 col-sm-6 col-xxl-3 d-flex">
                <div class="card flex-fill">
                    <div class="card-body py-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-grow-1">
                                <h3 class="mb-2"><?php echo $total_bookings; ?></h3>
                                <p class="mb-2">All Bookings</p>
                            </div>
                            <div class="d-inline-block ms-3">
                                <div class="stat">
                                    <i class="align-middle text-primary" data-feather="clipboard"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- All Properties Card -->
            <?php if ($isAdmin): ?>
                <div class="col-12 col-sm-6 col-xxl-3 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body py-4">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <h3 class="mb-2"><?php echo $total_properties; ?></h3>
                                    <p class="mb-2">All Properties</p>
                                </div>
                                <div class="d-inline-block ms-3">
                                    <div class="stat">
                                        <i class="align-middle text-info" data-feather="home"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- All Users Card -->
                <div class="col-12 col-sm-6 col-xxl-3 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body py-4">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <h3 class="mb-2"><?php echo $total_users; ?></h3>
                                    <p class="mb-2">All Users</p>
                                </div>
                                <div class="d-inline-block ms-3">
                                    <div class="stat">
                                        <i class="align-middle text-success" data-feather="users"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rent Properties Card -->
                <div class="col-12 col-sm-6 col-xxl-3 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body py-4">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <h3 class="mb-2"><?php echo $total_rent; ?></h3>
                                    <p class="mb-2">Rent Properties</p>
                                </div>
                                <div class="d-inline-block ms-3">
                                    <div class="stat">
                                        <i class="align-middle text-warning" data-feather="key"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sale Properties Card -->
                <div class="col-12 col-sm-6 col-xxl-3 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body py-4">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <h3 class="mb-2"><?php echo $total_sale; ?></h3>
                                    <p class="mb-2">Sale Properties</p>
                                </div>
                                <div class="d-inline-block ms-3">
                                    <div class="stat">
                                        <i class="align-middle text-danger" data-feather="tag"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="col-12 col-sm-6 col-xxl-3 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body py-4">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <h3 class="mb-2"><?php echo $total_properties; ?></h3>
                                    <p class="mb-2">Available Properties</p>
                                </div>
                                <div class="d-inline-block ms-3">
                                    <div class="stat">
                                        <i class="align-middle text-info" data-feather="home"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- My Bookings Card -->
                <div class="col-12 col-sm-6 col-xxl-3 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body py-4">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <?php
                                    $user_id = $_SESSION['user_id'];
                                    $my_bookings_query = "SELECT COUNT(*) AS my_bookings FROM bookings WHERE user_id = $user_id";
                                    $my_bookings_result = $conn->query($my_bookings_query);
                                    $my_bookings = ($my_bookings_result && $my_bookings_result->num_rows > 0) ? $my_bookings_result->fetch_assoc()['my_bookings'] : 0;
                                    ?>
                                    <h3 class="mb-2"><?php echo $my_bookings; ?></h3>
                                    <p class="mb-2">My Bookings</p>
                                </div>
                                <div class="d-inline-block ms-3">
                                    <div class="stat">
                                        <i class="align-middle text-primary" data-feather="bookmark"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php include "footer.php"; ?>