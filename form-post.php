<!DOCTYPE html>
<html>
<head><title>POST Formu</title></head>
<body>
    <form action="sonuc.php" method="POST">
        <h3>POST Metodu ile Bilgi Girişi</h3>
        Ad Soyad: <input type="text" name="ad"><br><br>
        İl / İlçe: <input type="text" name="konum"><br><br>
        Adres: <textarea name="adres"></textarea><br><br>
        Telefon: <input type="text" name="tel"><br><br>
        CV Bilgisi: <input type="text" name="cv"><br><br>
        <button type="submit">POST ile Gönder</button>
    </form>
</body>
</html>