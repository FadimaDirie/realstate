<?php
session_start();

// Haddii isticmaalaha uusan login samayn, u dir login.php
if (isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Haddii isticmaaluhu hore u galay, u gudbi bogga dashboard (ama bogga home.php)
header("Location: dashboard.php");
exit();
?>
<h1>Kusoo dhawoow <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>



<!-- <?php

include "sidebar.php";
include "header.php";

?>




			
<?php

include "footer.php";

?>
				 -->