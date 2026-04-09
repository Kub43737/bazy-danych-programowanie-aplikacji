<?php
$db = mysqli_connect("localhost", "root", "", "terminarz");

$m = isset($_GET['m']) ? (int)$_GET['m'] : (int)date('m');
$y = isset($_GET['y']) ? (int)$_GET['y'] : (int)date('Y');

$pierwszy_dzien = mktime(0, 0, 0, $m, 1, $y);
$liczba_dni = date('t', $pierwszy_dzien);
$dzien_tyg_start = date('N', $pierwszy_dzien);

$miesiace = ["", "Styczeń", "Luty", "Marzec", "Kwiecień", "Maj", "Czerwiec", "Lipiec", "Sierpień", "Wrzesień", "Październik", "Listopad", "Grudzień"];

if (isset($_POST['zapisz'])) {
    $data = $_POST['data_zad'];
    $wpis = $_POST['wpis_zad'];
    mysqli_query($db, "INSERT INTO zadania (dataZadania, wpis) VALUES ('$data', '$wpis')");
    header("Location: index.php?m=$m&y=$y");
}

$zadania = [];
$wynik = mysqli_query($db, "SELECT * FROM zadania");
while($row = mysqli_fetch_assoc($wynik)) {
    $zadania[$row['dataZadania']] = $row['wpis'];
}

$prev_m = $m - 1; $prev_y = $y;
if($prev_m < 1) { 
    $prev_m = 12; $prev_y--; 
}

$next_m = $m + 1; $next_y = $y;
if($next_m > 12) {
    $next_m = 1; $next_y++;
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Kalendarz Szkolny</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>

<header>
    <a href="?m=<?php echo $prev_m; ?>&y=<?php echo $prev_y; ?>"> Poprzedni </a>
    <h1> <?php echo $miesiace[$m] . " " . $y; ?> </h1>
    <a href="?m=<?php echo $next_m; ?>&y=<?php echo $next_y; ?>"> Następny </a>

</header>

<div class="dni-tygodnia">
    <div>Pon</div><div>Wt</div><div>Śr</div><div>Czw</div><div>Pt</div><div>Sob</div><div>Ndz</div>
</div>

<main>
    <?php
    for ($i = 1; $i < $dzien_tyg_start; $i++) {
        echo "<div class='dzien pusty'></div>";
    }

    for ($d = 1; $d <= $liczba_dni; $d++) {
        $data_pelna = sprintf("%04d-%02d-%02d", $y, $m, $d);
        
        echo "<div class='dzien' onclick=\"otworzPopup('$data_pelna')\">";
        echo "<b>$d</b><br>";
        if(isset($zadania[$data_pelna])) {
            echo "<p>" . $zadania[$data_pelna] . "</p>";
        }
        echo "</div>";
    }
    ?>
</main>
<footer>
    <p>Stronę wykonał: 12345678910</p>
</footer>
<div id="tlo" onclick="zamknij()"></div>
<div id="popup">
    <form method="POST" action="action.php">
        <h3>Zadanie na: <span id="data-span"></span></h3>
        <input type="hidden" name="data_zad" id="data-input">
        <label>Tytuł</label><br>
        <input type="text" name="tytuł" id="" required><br>
        <label>Godzina</label><br>
        <input type="time" name="godzina" id="" required><br>
        <label>Opis</label><br>
        <textarea name="wpis_zad" required></textarea><br>
        
        <button type="submit" name="zapisz">Dodaj</button>
        <button type="button" onclick="zamknij()">Anuluj</button>
    </form>
</div>

<script>
    function otworzPopup(data) {
        document.getElementById('tlo').style.display = 'block';
        document.getElementById('popup').style.display = 'block';
        document.getElementById('data-span').innerHTML = data;
        document.getElementById('data-input').value = data;
    }
    function zamknij() {
        document.getElementById('tlo').style.display = 'none';
        document.getElementById('popup').style.display = 'none';
    }
</script>

</body>
</html>