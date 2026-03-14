<?php
session_start();
if (!isset($_SESSION["intrat"])) {
    $_SESSION["intrat"] = 1;
    $_SESSION["nrprod"] = 0;
    $_SESSION["total"] = 0;
    $_SESSION["cos"] = [];
}

$conn = mysqli_connect("127.0.0.1", "root", "", "parfumuri") or 
die("Conexiune esuată: " . mysqli_connect_error());

// Obține doar cele 4 raioane specifice
$cerere = "SELECT DISTINCT tip FROM produse 
           WHERE tip IN ('FLORAL', 'CITRIC', 'SPORT', 'ORIENTAL') 
           ORDER BY 
           CASE tip
               WHEN 'FLORAL' THEN 1
               WHEN 'CITRIC' THEN 2
               WHEN 'SPORT' THEN 3
               WHEN 'ORIENTAL' THEN 4
               ELSE 5
           END";
$rezultat = mysqli_query($conn, $cerere);

// Obține numărul total de raioane (doar cele 4)
$count_query = "SELECT COUNT(DISTINCT tip) as numar_raioane FROM produse 
                WHERE tip IN ('FLORAL', 'CITRIC', 'SPORT', 'ORIENTAL')";
$count_result = mysqli_query($conn, $count_query);
$count_row = mysqli_fetch_assoc($count_result);
$numar_raioane = $count_row['numar_raioane'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>🖤💜 Parfumerie Noire - 4 Raioane Exclusive 💜🖤</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a0f23 100%);
            color: #e0d6eb;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1600px;
            margin: 0 auto;
        }
        
        header {
            background: linear-gradient(135deg, rgba(45, 27, 61, 0.95) 0%, rgba(74, 20, 140, 0.9) 100%);
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 40px;
            border: 3px solid #9c4dcc;
            box-shadow: 0 15px 40px rgba(156, 77, 204, 0.4);
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        
        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #9c4dcc, #6a1b9a, #4a148c, #9c4dcc);
        }
        
        h1 {
            color: #ffffff;
            font-size: 3.2rem;
            margin-bottom: 15px;
            text-shadow: 0 0 25px rgba(156, 77, 204, 0.8);
            font-weight: 900;
            letter-spacing: 2px;
        }
        
        .subtitle {
            color: #bb86fc;
            font-size: 1.4rem;
            margin-bottom: 10px;
            font-weight: 300;
        }
        
        .raioane-count {
            background: rgba(156, 77, 204, 0.2);
            color: #ffffff;
            padding: 8px 20px;
            border-radius: 25px;
            display: inline-block;
            margin-top: 10px;
            border: 1px solid #9c4dcc;
            font-weight: bold;
        }
        
        .cart-link {
            position: fixed;
            top: 25px;
            right: 25px;
            background: linear-gradient(135deg, #9c4dcc 0%, #6a1b9a 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            z-index: 1000;
            box-shadow: 0 8px 25px rgba(156, 77, 204, 0.5);
            border: 2px solid #bb86fc;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .cart-link:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 35px rgba(156, 77, 204, 0.7);
            background: linear-gradient(135deg, #bb86fc 0%, #9c4dcc 100%);
        }
        
        .raioane-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: 35px;
            margin-top: 30px;
        }
        
        .raion-card {
            background: linear-gradient(145deg, rgba(32, 19, 43, 0.95) 0%, rgba(45, 27, 61, 0.9) 100%);
            border-radius: 20px;
            padding: 30px;
            border: 2px solid #3a234f;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
        }
        
        .raion-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 50px rgba(156, 77, 204, 0.4);
            border-color: #9c4dcc;
        }
        
        .raion-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, 
                var(--raion-color-1), 
                var(--raion-color-2),
                var(--raion-color-1));
        }
        
        .raion-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .raion-title {
            color: #ffffff;
            font-size: 1.8rem;
            margin-bottom: 15px;
            text-align: center;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .raion-description {
            color: #c7b8d9;
            text-align: center;
            margin-bottom: 25px;
            line-height: 1.6;
            font-size: 1rem;
            min-height: 60px;
        }
        
        .produse-raion {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .produs-preview {
            background: rgba(26, 15, 35, 0.7);
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #3a234f;
            transition: all 0.3s ease;
        }
        
        .produs-preview:hover {
            background: rgba(156, 77, 204, 0.1);
            border-color: #9c4dcc;
        }
        
        .produs-preview img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
            border: 2px solid #3a234f;
        }
        
        .produs-nume {
            color: #ffffff;
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 5px;
            text-align: center;
        }
        
        .produs-brand {
            color: #9c9c9c;
            font-size: 0.85rem;
            text-align: center;
        }
        
        .btn-raion {
            background: linear-gradient(135deg, var(--btn-color-1) 0%, var(--btn-color-2) 100%);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.1rem;
            width: 100%;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-raion:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(156, 77, 204, 0.4);
            filter: brightness(1.2);
        }
        
        .produse-count {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #9c4dcc;
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }
        
        /* Culori pentru cele 4 raioane */
        .raion-floral {
            --raion-color-1: #e91e63;
            --raion-color-2: #9c27b0;
            --btn-color-1: #e91e63;
            --btn-color-2: #9c27b0;
        }
        
        .raion-oriental {
            --raion-color-1: #ff9800;
            --raion-color-2: #ff5722;
            --btn-color-1: #ff9800;
            --btn-color-2: #ff5722;
        }
        
        .raion-citric {
            --raion-color-1: #2196f3;
            --raion-color-2: #03a9f4;
            --btn-color-1: #2196f3;
            --btn-color-2: #03a9f4;
        }
        
        .raion-sport {
            --raion-color-1: #4caf50;
            --raion-color-2: #388e3c;
            --btn-color-1: #4caf50;
            --btn-color-2: #388e3c;
        }
        
        footer {
            text-align: center;
            margin-top: 60px;
            padding: 30px;
            color: #9c9c9c;
            font-size: 0.9rem;
            border-top: 2px solid #3a234f;
            background: rgba(26, 15, 35, 0.8);
            border-radius: 15px;
        }
        
        .logo {
            font-size: 3rem;
            margin-bottom: 10px;
            color: #ffffff;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        @media (max-width: 768px) {
            .raioane-grid {
                grid-template-columns: 1fr;
            }
            
            h1 {
                font-size: 2.2rem;
            }
            
            .cart-link {
                padding: 12px 20px;
                font-size: 1rem;
                top: 15px;
                right: 15px;
            }
            
            .raion-card {
                min-height: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">🌸🍊⚡🌙</div>
            <h1>PARFUMERIE NOIRE</h1>
            <p class="subtitle">Descoperă 4 raioane exclusive de parfumuri</p>
            <div class="raioane-count">🎯 4 Raioane Disponibile</div>
        </header>
        
        <a href="cos.php" class="cart-link">
            🛒 <span>Coș: <?php echo $_SESSION["nrprod"]; ?> produse</span>
        </a>
        
        <div class="raioane-grid">
            <?php 
            // Definim descrieri și iconițe pentru cele 4 raioane
            $raioane_info = [
                'FLORAL' => [
                    'icon' => '🌸',
                    'desc' => 'Arome delicate de flori și buchete rafinate. Perfect pentru momente romantice și ocazii speciale.',
                    'class' => 'raion-floral'
                ],
                'CITRIC' => [
                    'icon' => '🍊',
                    'desc' => 'Note proaspete, citrice și revitalizante. Ideal pentru zilele călduroase și energii pozitive.',
                    'class' => 'raion-citric'
                ],
                'SPORT' => [
                    'icon' => '⚡',
                    'desc' => 'Energizante și dinamice pentru stil activ. Pentru cei care iubisc mișcarea și aventura.',
                    'class' => 'raion-sport'
                ],
                'ORIENTAL' => [
                    'icon' => '🌙',
                    'desc' => 'Note calde, dulci și misterioase din Orient. Senzualitate și eleganță în fiecare picătură.',
                    'class' => 'raion-oriental'
                ]
            ];
            
            while ($linie = mysqli_fetch_row($rezultat)):
                $tip = $linie[0];
                $info = $raioane_info[$tip] ?? [
                    'icon' => '🎯', 
                    'desc' => 'Raion de parfumuri exclusive', 
                    'class' => 'raion-floral'
                ];
                
                // Obține 4 produse pentru acest raion
                $cerere_produse = "SELECT * FROM produse WHERE tip = '$tip' LIMIT 4";
                $rez_produse = mysqli_query($conn, $cerere_produse);
                
                // Numără produsele din raion
                $count_query = "SELECT COUNT(*) as count FROM produse WHERE tip = '$tip'";
                $count_result = mysqli_query($conn, $count_query);
                $count_row = mysqli_fetch_assoc($count_result);
                $prod_count = $count_row['count'];
            ?>
            <div class="raion-card <?php echo $info['class']; ?>">
                <div class="raion-icon"><?php echo $info['icon']; ?></div>
                <h2 class="raion-title">Raion <?php echo $tip; ?></h2>
                <p class="raion-description"><?php echo $info['desc']; ?></p>
                
                <div class="produse-count"><?php echo $prod_count; ?> parfumuri</div>
                
                <div class="produse-raion">
                    <?php while ($produs = mysqli_fetch_assoc($rez_produse)): 
                        // Verifică dacă imaginea există
                        $imagine_src = 'imagini/' . $produs['imagine'];
                    ?>
                    <div class="produs-preview">
                        <img src="<?php echo $imagine_src; ?>" 
                             alt="<?php echo htmlspecialchars($produs['nume']); ?>"
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjIwMCIgaGVpZ2h0PSIyMDAiIGZpbGw9IiMyRDFCM0QiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZG9taW5hbnQtYmFzZWxpbmU9Im1pZGRsZSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZmlsbD0iI0JCODZGQyIgZm9udC1zaXplPSIyMCI+PD90cGggZWNobyAkdGlwOyA/PjwvdGV4dD48L3N2Zz4K'">
                        <div class="produs-nume"><?php echo htmlspecialchars(substr($produs['nume'], 0, 15)); ?></div>
                        <div class="produs-brand"><?php echo htmlspecialchars($produs['brand']); ?></div>
                    </div>
                    <?php endwhile; ?>
                </div>
                
                <form action="cumpara.php" method="get">
                    <input type="hidden" name="tipprod" value="<?php echo htmlspecialchars($tip); ?>">
                    <button type="submit" class="btn-raion">
                        <?php echo $info['icon']; ?> Explorează raionul <?php echo $tip; ?>
                    </button>
                </form>
            </div>
            <?php endwhile; ?>
        </div>
        
        <?php mysqli_close($conn); ?>
        
        <footer>
            <p>💜🖤 Parfumerie Noire © 2025 - 4 Raioane Exclusive 🖤💜</p>
            <p style="margin-top: 10px; font-size: 0.8rem; color: #7a7a7a;">
                🌸 FLORAL • 🍊 CITRIC • ⚡ SPORT • 🌙 ORIENTAL
            </p>
            <p style="margin-top: 5px; font-size: 0.8rem; color: #9c9c9c;">
                Livrare gratuită la comenzi peste 300 lei • Retur gratuit în 30 de zile
            </p>
        </footer>
    </div>
</body>
</html>