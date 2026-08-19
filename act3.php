<?php
$reyes_rlw = 85;
$reyes_dsa = 92;
$reyes_sts = 78;
$reyes_pe = 80;
$reyes_mad = 90;


$reyes_total = $reyes_rlw + $reyes_dsa + $reyes_sts + $reyes_pe + $reyes_mad;
$reyes_average = $reyes_total / 5;


if ($reyes_average >= 90 && $reyes_average <= 100) {
    $reyes_letterGrade = "A";
} elseif ($reyes_average >= 80 && $reyes_average < 90) {
    $reyes_letterGrade = "B";
} elseif ($reyes_average >= 70 && $reyes_average < 80) {
    $reyes_letterGrade = "C";
} elseif ($reyes_average >= 60 && $reyes_average < 70) {
    $reyes_letterGrade = "D";
} else {
    $reyes_letterGrade = "F";
}


$reyes_remarks = ($reyes_average >= 74.5) ? "Passed" : "Failed";

echo "<h2> Grade Evaluation Result</h2>";
echo "<strong>Student:</strong> Yuan Florence B. Reyes<br>";
echo "<strong>Average Grade:</strong> " . number_format($reyes_average, 2) . "<br>";
echo "<strong>Letter Grade:</strong> " . $reyes_letterGrade . "<br>";
echo "<strong>Remarks:</strong> " . $reyes_remarks . "<br>";
?>