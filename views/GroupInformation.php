<?php
// Define variables
$group_name = "Group_14";

$member1_name = "FADUMA ADAN DIRIYE";
$member1_id = "C1211466";

$member2_name = "FOWSIYA HASSAN AHMED";
$member2_id = "C1211198";

// Display group information
echo "<div style='font-family: Arial, sans-serif; padding: 20px; border: 2px solid #4caf50; border-radius: 10px; max-width: 600px; margin: 30px auto; background-color: #f9f9f9;'>";

echo "<h1 style='color:#4caf50; text-align: center; text-shadow: 1px 1px 2px gray;'>GROUP INFORMATION</h1>";
echo "<h2 style='text-align: center; color: #555;'>Group Name: <span style='color: #4caf50;'>$group_name</span></h2>";

echo "<div style='margin-top: 20px;'>";

// Member 1
echo "<div style='margin-bottom: 15px;'>";
echo "<div style='background-color: #e8f5e9; padding: 10px; border-radius: 5px;'>";
echo "<strong>Name:</strong> $member1_name <br>";
echo "<strong>ID:</strong> $member1_id";
echo "</div>";
echo "<div style='background-color: #4caf50; height: 10px; margin-top: 5px; border-radius: 5px;'></div>";
echo "</div>";

// Member 2
echo "<div style='margin-bottom: 15px;'>";
echo "<div style='background-color: #e8f5e9; padding: 10px; border-radius: 5px;'>";
echo "<strong>Name:</strong> $member2_name <br>";
echo "<strong>ID:</strong> $member2_id";
echo "</div>";
echo "<div style='background-color: #4caf50; height: 10px; margin-top: 5px; border-radius: 5px;'></div>";
echo "</div>";

echo "</div>";
echo "</div>";
?>
