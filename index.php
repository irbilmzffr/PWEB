<?php
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM participants");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>DEVFEST 2026</title>

    <link href="https://fonts.googleapis.com/css2?family=Modak&family=Albert+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2 class="title">🎵 JAKFEST 2026 🎵</h2>
    <p class="subtitle">15–16 Maret 2026 | Plaza Parkir Timur GBK, Jakarta</p>

    <section class="form-section">
        <h3 class="section-heading">FORM PENDAFTARAN</h3>

        <form action="create.php" method="POST" class="registration-form">
            <input type="text" name="name" placeholder="Nama Peserta" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="No HP" required>
            <input type="text" name="event_name" placeholder="Nama Event" required>
            <button type="submit" class="submit-btn">Daftar</button>
        </form>
    </section>

    <section class="table-section">
        <h3 class="section-heading">DATA PESERTA</h3>
        <div class="search-container">
            <input 
                type="text" 
                id="searchInput" 
                class="search-input"
                placeholder="Cari peserta..." 
                onkeyup="searchTable()"
            >
        </div>

        <table id="participantTable" class="participant-table">
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Event</th>
                <th>Hadir</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['event_name']) ?></td>
                <td style="text-align:center;"> <?= $row['hadir'] ? '✅' : '❌' ?> </td>
                <td>
                    <a href="update.php?id=<?= $row['id'] ?>" class="edit-btn">Edit</a>
                    |
                    <a 
                        href="delete.php?id=<?= $row['id'] ?>" 
                        class="delete-btn"
                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                    >
                        Hapus
                    </a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </section>

</div>

<script>
function searchTable() {
    const input = document.getElementById("searchInput");
    const filter = input.value.toLowerCase();
    const table = document.getElementById("participantTable");
    const tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let rowText = tr[i].innerText.toLowerCase();
        tr[i].style.display = rowText.includes(filter) ? "" : "none";
    }
}
</script>

</body>
</html>
