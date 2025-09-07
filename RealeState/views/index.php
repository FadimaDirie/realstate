<?php
session_start();

// Haddii isticmaalaha uusan login samayn, u dir login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Haddii isticmaaluhu hore u galay, u gudbi bogga dashboard (ama bogga home.php)
header("Location: index.php");

?>

<?php

include "sidebar.php";
include "header.php";

?>
<?php include "dashboard.php";?>	



			
<?php

include "footer.php";

?>
				