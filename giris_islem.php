<?php
session_start();

require_once 'db_baglanti.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['giris_yap'])) {
    
    $tanimlayici = trim($_POST['kullanici_tanimlayici']); 
    $parola = $_POST['parola'];
    
    if (empty($tanimlayici) || empty($parola)) {
        die("Lütfen tüm alanları doldurunuz.");
    }

    $sql = "SELECT id, kullanici_adi, parola, rol_id FROM kullanicilar 
            WHERE kullanici_adi = :tanimlayici OR email = :tanimlayici";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':tanimlayici', $tanimlayici);
        $stmt->execute();
        
        $kullanici = $stmt->fetch();
        
        if ($kullanici) {
            
            if (password_verify($parola, $kullanici['parola'])) {
                
            
                $_SESSION['loggedin'] = TRUE;
                $_SESSION['kullanici_id'] = $kullanici['id'];
                $_SESSION['kullanici_adi'] = $kullanici['kullanici_adi'];
                $_SESSION['rol_id'] = $kullanici['rol_id'];
                
                header("Location: anasayfa.php"); 
                exit;
                
            } else {
            
                echo "Hatalı kullanıcı adı/e-posta veya parola.";
            }
        } else {
            
            echo "Hatalı kullanıcı adı/e-posta veya parola.";
        }
        
    } catch (\PDOException $e) {
        
        echo "Giriş işlemi sırasında bir hata oluştu: " . $e->getMessage();
    }
} else {

    header("Location: giris.html");
    exit();
}
?>