<?php
// Institution header
echo '<h1>Institution Name</h1>';

echo '<h2>Title of the Report</h2>';

echo '<p>Details of the Institution</p>';

// Hall number
$hallNumber = 'Hall 1';
$departmentInfo = 'Department XYZ';

// Example department and section data
$sections = [
    ['section' => 'A', 'students' => [['reg_no' => '123', 'seat_no' => '1'], ['reg_no' => '124', 'seat_no' => '2']]],
    ['section' => 'B', 'students' => [['reg_no' => '125', 'seat_no' => '1'], ['reg_no' => '126', 'seat_no' => '2']]]
];

// Displaying the hall number and department information
echo '<h3>' . $hallNumber . ' - ' . $departmentInfo . '</h3>';

foreach ($sections as $section) {
    echo '<h4>Section: ' . $section['section'] . '</h4>';
    echo '<table style="width:100%; border-collapse:collapse;">
        <tr>
            <th style="border:1px solid black;">Seat Number</th>
            <th style="border:1px solid black;">Registration Number</th>
        </tr>';

    foreach ($section['students'] as $student) {
        echo '<tr>
            <td style="border:1px solid black;">' . $student['seat_no'] . '</td>
            <td style="border:1px solid black;">' . $student['reg_no'] . '</td>
        </tr>';
    }
    echo '</table><br>';
}

// Signature lines
echo '<p style="margin-top:50px;">Signatures:</p>';

// Styling
echo '<style>
    body { font-family: Arial, sans-serif; }
    table { width: 100%; margin-top: 20px; }
    th, td { padding: 8px; text-align: left; }
</style>';
?>