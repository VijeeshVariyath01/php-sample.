<html>
<head>
    <title>Indian Cricket Players</title>
</head>
<body>

<h2>Indian Cricket Players</h2>

<?php
$players = array(
    "Sachin Tendulkar",
    "Virat Kohli",
    "MS Dhoni",
    "Rohit Sharma",
    "Kapil Dev",
    "Rahul Dravid",
    "Sunil Gavaskar",
    "Anil Kumble",
    "Sourav Ganguly",
    "Yuvraj Singh"
);

echo "<table border='1'>";
echo "<tr><th>No.</th><th>Player Name</th></tr>";

$i = 1;
foreach ($players as $player) {
    echo "<tr><td>$i</td><td>$player</td></tr>";
    $i++;
}
echo "</table>";
?>

</body>
</html>