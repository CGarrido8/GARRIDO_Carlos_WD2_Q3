<?php
// function to compute average and grade equivalent
function calculateAverageGrade($grades) {

    // check if array is empty
    if (empty($grades)) {
        return "No grades provided";
    }

    // compute average
    $average = array_sum($grades) / count($grades);

    // round to 2 decimal places
    $averageRounded = round($average, 2);

    // grading system
    if ($average >= 97) {
        $rating = "1.00";
    } elseif ($average >= 94) {
        $rating = "1.25";
    } elseif ($average >= 91) {
        $rating = "1.50";
    } elseif ($average >= 88) {
        $rating = "1.75";
    } elseif ($average >= 85) {
        $rating = "2.00";
    } elseif ($average >= 82) {
        $rating = "2.25";
    } elseif ($average >= 79) {
        $rating = "2.50";
    } elseif ($average >= 76) {
        $rating = "2.75";
    } elseif ($average >= 75) {
        $rating = "3.00";
    } else {
        $rating = "5.00";
    }

    // return result
    return "Average: $averageRounded | Rating: $rating";
}

// sample input
$grades = [90, 95, 88, 92];

// display result
echo calculateAverageGrade($grades);
?>