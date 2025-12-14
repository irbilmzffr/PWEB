<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = mysqli_query($conn, "SELECT * FROM participants WHERE id=$id");
    $row = mysqli_fetch_assoc($data);
}

if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $event = $_POST['event_name'];
    $hadir = isset($_POST['hadir']) ? 1 : 0;

mysqli_query($conn, "UPDATE participants 
    SET name='$name',
        email='$email',
        phone='$phone',
        event_name='$event',
        hadir=$hadir
    WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Peserta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div style="text-align:center; margin-bottom:40px;">
        <h2 style="color:white;">Edit Data Peserta</h2>
        <p style="color:white;">Perbarui informasi peserta festival</p>
    </div>

    <div class="form-section">
        <form class="registration-form" method="POST">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">

            <input type="text" name="name" value="<?= $row['name'] ?>" placeholder="Nama Lengkap" required>
            <input type="email" name="email" value="<?= $row['email'] ?>" placeholder="Email" required>
            <input type="text" name="phone" value="<?= $row['phone'] ?>" placeholder="No HP" required>
            <input type="text" name="event_name" value="<?= $row['event_name'] ?>" placeholder="Nama Event" required>

            <label style="display:flex; align-items:center; gap:8px;">
                <input 
                    type="checkbox" 
                    name="hadir" 
                    value="1"
                    <?= $row['hadir'] ? 'checked' : '' ?>
                >
                Hadir
            </label>

            <div style="width:100%; display:flex; gap:15px; justify-content:center; margin-top:25px;">
                <button type="submit" name="update" class="submit-btn">
                    💾 Simpan Perubahan
                </button>
                <a href="index.php" class="edit-btn">
                    ← Kembali
                </a>
            </div>
        </form>
    </div>

</div>

</body>
</html>
