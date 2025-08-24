<!-- Alisa Steensen Module 3 -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Alisa table 2</title>
    <style>
        /* CSS styling for the table */
        table {
            border-collapse: collapse;
            width: 50%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <?php require_once 'steensenfunction.php'; // Require statement to pull in the php function file?>
    <table border="1">
        <tr> <!-- Table headers for the columns -->
            <th>Column 1</th>
            <th>Column 2</th>
        </tr>
        
        <?php // outer loop for rows 
            for ($i = 0; $i < 1; $i++) { ?>
            <tr>
                <?php // inner loop for columns
                    for ($j = 0; $j < 2; $j++) { ?>
                        <td><?php echo addtwonumbers(rand(0,100), rand(0,100)); // use function to get sum of two random numbers with random numbers as the parameters ?></td>
                <?php } ?>
            </tr>
        <?php } ?>
    </table>
</body>
</html>