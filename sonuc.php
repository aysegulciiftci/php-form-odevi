<?php
echo "<h2>Formdan Gelen Bilgiler</h2>";
echo "<hr>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<b>Gönderim Türü:</b> POST<br><br>";
} else {
    echo "<b>Gönderim Türü:</b> GET<br><br>";
}

foreach ($_REQUEST as $key => $value) {
    // Boş gönderilen buton değerlerini gizlemek için
    if($key != "submit"){
        echo "<b>" . ucfirst($key) . ":</b> " . htmlspecialchars($value) . "<br>";
    }
}

echo "<br><a href='form-post.php'>Geri Dön</a>";
?>