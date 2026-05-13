<?php
header("Content-type: text/html; charset=UTF-8;");
$sxml = simplexml_load_file("catalog.xml");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Каталог аниме</title>
</head>
<body>

<h1>Каталог аниме</h1>

<table border="1">
<tr>
  <th>Название</th>
  <th>Студия</th>
  <th>Год</th>
  <th>Жанр</th>
  <th>Эпизоды</th>
</tr>

<?php
foreach ($sxml->anime as $anime) {
    echo "<tr>";
    echo "<td>" . $anime->title    . "</td>";
    echo "<td>" . $anime->studio   . "</td>";
    echo "<td>" . $anime->year     . "</td>";
    echo "<td>" . $anime->genre    . "</td>";
    echo "<td>" . $anime->episodes . "</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>
