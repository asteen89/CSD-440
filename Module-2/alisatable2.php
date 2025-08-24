
<!-- Alisa Steensen Module 2 -->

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
    <!-- Begin the table in html and continue with the rows and columns with the for loop -->
    <table border="1">
        <tr>
            <th>Column 1</th>
            <th>Column 2</th>
        </tr>
        
        <?php // outer loop for rows 
            for ($i = 0; $i < 1; $i++) { ?>
            <tr>
                <?php // inner loop for columns
                    for ($j = 0; $j < 2; $j++) { ?>
                        <td><?php echo rand(0,100); // generate random number in each cell ?></td>
                <?php } ?>
            </tr>
        <?php } ?>

    </table>
</body>
</html>
