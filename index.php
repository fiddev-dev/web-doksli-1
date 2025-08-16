<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <h1>WEBSITE DOKSLI</h1>
        <form action="" method="post">
            <label for="search">doksli yang ingin di cari:</label>
            <input type="text" name="search" required>
            <button type="submit">cari</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $_POST['search'];

            $db = mysqli_connect("localhost", "root", "", "doksli");

            $kata_array = explode(" ", $input);

            $where_clauses = [];

            foreach ($kata_array as $kata) {
                $where_clauses[] = "judul LIKE ?";
            }

            $where_sql = implode(" OR ", $where_clauses);

            $sql = "SELECT * FROM data WHERE $where_sql";
            $stmt = $db->prepare($sql);

            $params = [];
            foreach ($kata_array as $kata) {
                $params[] = "%" . $kata . "%";
            }
            $stmt->bind_param(str_repeat("s", count($params)), ...$params);

            // Eksekusi query
            $stmt->execute();
            $result = $stmt->get_result();

            // Proses hasil
            if ($result->num_rows > 0) {
                echo "<h2>Hasil Pencarian:</h2>";
                while ($r1 = $result->fetch_array()) {
                    $judul = $r1['judul'];
                    $desk = $r1['desk'];
                    $gambar = $r1['foto'];
                    $stiker = $r1['stiker'];
                }
        ?>
                <div class="result">
                    <div class="img">
                        <img src="images/<?php echo $gambar; ?>" alt="Gambar">
                        <img src="images/<?php echo $stiker; ?>" alt="Stiker">
                    </div>
                    <div class="text">
                        <h1><?php echo $judul; ?></h1>
                        <p><?php echo $desk; ?></p>
                    </div>
                </div>

        <?php } else {
                echo "<p>Data tidak ditemukan.</p>";
            }

            $stmt->close();
            $db->close();
        }



        ?>
    </div>
</body>

</html>