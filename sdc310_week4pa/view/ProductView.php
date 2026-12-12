
<?php
require_once '../controller/ProductController.php';
?>

<style>
    table {
        border-spacing: 5px;
    }
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
    th, td {
        padding: 15px;
        text-align: center;
    }
    th {
        background-color: lightskyblue;
    }
    tr:nth-child(even) {
        background-color: whitesmoke;
    }
    tr:nth-child(odd) {
        background-color: lightgray;
    }
</style>

<html>
    <head>
        <title>Week 4 PA - ALEDUK5688</title>
    </head>

    <body>
        <h2>Current Products:</h2>

        <table>
            <tr style="font-size:large;">
                <th>Product Number</th>
                <th>Product Name</th>
                <th>Product Type</th>
            </tr>

            <?php while ($row = mysqli_fetch_array($result)):;?>
            <tr>
                <td><?php echo $row["ProductNo"];?></td>
                <td><?php echo $row["Name"];?></td>
                <td><?php echo $row["Type"];?></td>
            </tr>
            <?php endwhile;?>
        </table>

    </body>
</html>
