<!DOCTYPE html>
<html>
<head><title>GET Formu</title></head>
<body>
    <form action="sonuc.php" method="GET">
        <h3>GET Metodu ile Bilgi Girişi</h3>
        Ad Soyad: <input type="text" name="ad"><br><br>
        İl / İlçe: <input type="text" name="konum"><br><br>
        Adres: <textarea name="adres"></textarea><br><br>
        Telefon: <input type="text" name="tel"><br><br>
        CV Bilgisi: <input type="text" name="cv"><br><br>
        <button type="submit">GET ile Gönder</button>
    </form>
</body>
</html>