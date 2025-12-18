<?php include("sesion.php"); ?>

<?php
include("config.php");

$sql = "SELECT id, firstname, lastname, telephone, usercode FROM MyGuests ORDER BY lastname";
$result = mysqli_query($conn, $sql);

if ($result === false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
} elseif (mysqli_num_rows($result) > 0) {

    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

    // MEJORA: Usar border-collapse para que se vea mejor (CSS inline simple)
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    
    // MEJORA: Estructura semántica con thead
    echo "<thead>";
    echo "<tr>
            <th>ID</th>
            <th>Nombre Completo</th>
            <th>Teléfono</th>
            <th>Código Usuario</th>
          </tr>";
    echo "</thead>";

    echo "<tbody>";
    foreach ($rows as $row) {
        echo "<tr>";
        // Es buena práctica usar htmlspecialchars para evitar ataques XSS si los datos vienen de usuarios
        echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["firstname"]) . " " . htmlspecialchars($row["lastname"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["telephone"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["usercode"]) . "</td>";
        echo "</tr>";
    }
    echo "</tbody>";

    echo "</table>";

} else {
    echo "0 results";
}

mysqli_close($conn);
?>

<?php include("footer.html"); ?>