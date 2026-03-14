<?php
session_start();
if (!isset($_SESSION["cos"])) {
    $_SESSION["cos"] = [];
    $_SESSION["total"] = 0;
    $_SESSION["nrprod"] = 0;
}

if (isset($_POST["produse"]) && is_array($_POST["produse"])) {
    $conn = mysqli_connect("localhost", "root", "", "parfumuri") or
    die("Conexiune esuată: " . mysqli_connect_error());
    
    $coduri_produse = array_keys($_POST["produse"]);
    if (!empty($coduri_produse)) {
        $lista_coduri = implode(",", array_map('intval', $coduri_produse));
        $cerere = "SELECT p.*, g.gramaj, g.pret as pret_gramaj, g.id_gramaj 
                   FROM produse p 
                   LEFT JOIN gramaje g ON g.codp = p.codp
                   WHERE p.codp IN ($lista_coduri)";
        $rezultat = mysqli_query($conn, $cerere);
        $produse_db = [];
        while ($produs = mysqli_fetch_assoc($rezultat)) {
            $produse_db[$produs['codp']][] = $produs;
        }
        
        foreach ($_POST["produse"] as $codp => $valoare) {
            if ($valoare == '1' && isset($produse_db[intval($codp)])) {
                $codp_int = intval($codp);
                $id_gramaj = $_POST["gramaj"][$codp] ?? null;
                
                // Găsim produsul cu gramajul selectat
                $produs_selectat = null;
                foreach($produse_db[$codp_int] as $prod) {
                    if($prod['id_gramaj'] == $id_gramaj) {
                        $produs_selectat = $prod;
                        break;
                    }
                }
                
                if($produs_selectat && isset($_POST["cantitate"][$codp])) {
                    $cantitate = intval($_POST["cantitate"][$codp]);
                    if ($cantitate > 0) {
                        $_SESSION["cos"][] = [
                            "codp" => $codp_int,
                            "id_gramaj" => $id_gramaj,
                            "nume" => $produs_selectat["nume"],
                            "pret" => $produs_selectat["pret_gramaj"],
                            "gramaj" => $produs_selectat["gramaj"],
                            "cantitate" => $cantitate,
                            "imagine" => $produs_selectat["imagine"],
                            "brand" => $produs_selectat["brand"],
                            "subtotal" => $produs_selectat["pret_gramaj"] * $cantitate,
                        ];
                        $_SESSION["total"] += $produs_selectat["pret_gramaj"] * $cantitate;
                        $_SESSION["nrprod"] += $cantitate;
                    }
                }
            }
        }
        mysqli_close($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Coș actualizat - Parfumerie Noire</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0a0a0a 0%, #2d1b3d 100%);
            color: #e0d6eb;
            min-height: 100vh;
            padding: 40px;
        }
        
        .success-container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(26, 15, 35, 0.95);
            padding: 40px;
            border-radius: 20px;
            border: 2px solid #9c4dcc;
            box-shadow: 0 15px 40px rgba(156, 77, 204, 0.3);
        }
        
        .success-title {
            color: #bb86fc;
            font-size: 2.2rem;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .links {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin: 30px 0;
        }
        
        .link-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #6a1b9a 0%, #4a148c 100%);
            color: white;
            padding: 15px 30px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            border: 2px solid #9c4dcc;
        }
        
        .link-btn:hover {
            background: linear-gradient(135deg, #9c4dcc 0%, #6a1b9a 100%);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(156, 77, 204, 0.4);
        }
        
        .cart-summary {
            background: rgba(45, 27, 61, 0.7);
            padding: 25px;
            border-radius: 15px;
            margin: 30px 0;
            border: 1px solid #3a234f;
        }
        
        .summary-title {
            color: #ffffff;
            font-size: 1.5rem;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .summary-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .summary-item {
            text-align: center;
            padding: 15px;
            background: rgba(26, 15, 35, 0.9);
            border-radius: 10px;
        }
        
        .summary-label {
            color: #9c9c9c;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .summary-value {
            color: #bb86fc;
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .cart-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            background: rgba(45, 27, 61, 0.5);
            border-radius: 10px;
            margin-bottom: 15px;
            border: 1px solid #3a234f;
        }
        
        .cart-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #3a234f;
        }
        
        .cart-item-info {
            flex: 1;
        }
        
        .cart-item-name {
            color: #ffffff;
            font-weight: bold;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }
        
        .cart-item-details {
            color: #9c9c9c;
            font-size: 0.9rem;
        }
        
        .cart-item-price {
            color: #bb86fc;
            font-weight: bold;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <h1 class="success-title">✅ Parfumurile au fost adăugate în coș!</h1>
        
        <div class="links">
            <a href="cos.php" class="link-btn">
                📋 Vezi coșul complet
            </a>
            <?php if (isset($_POST["tipprod"])): ?>
                <a href="cumpara.php?tipprod=<?php echo htmlspecialchars($_POST["tipprod"]); ?>" class="link-btn">
                    ← Continuă cumpărăturile
                </a>
            <?php else: ?>
                <a href="index.php" class="link-btn">
                    ← Înapoi la categorii
                </a>
            <?php endif; ?>
        </div>
        
        <div class="cart-summary">
            <h2 class="summary-title">Rezumat coș</h2>
            
            <div class="summary-info">
                <div class="summary-item">
                    <div class="summary-label">Produse în coș</div>
                    <div class="summary-value"><?php echo $_SESSION["nrprod"]; ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Valoare totală</div>
                    <div class="summary-value"><?php echo number_format($_SESSION["total"], 2); ?> lei</div>
                </div>
            </div>
            
            <h3 style="color: #ffffff; margin-bottom: 15px; text-align: center;">Ultimele produse adăugate:</h3>
            
            <?php 
            $last_items = array_slice($_SESSION["cos"], -3);
            foreach($last_items as $item): 
            ?>
            <div class="cart-item">
                <img src="imagini/<?php echo $item['imagine']; ?>" alt="<?php echo $item['nume']; ?>">
                <div class="cart-item-info">
                    <div class="cart-item-name"><?php echo $item['nume']; ?></div>
                    <div class="cart-item-details">
                        <?php echo $item['brand']; ?> • <?php echo $item['gramaj']; ?> • <?php echo $item['cantitate']; ?> buc
                    </div>
                </div>
                <div class="cart-item-price"><?php echo $item['subtotal']; ?> lei</div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>