<?php
$conn = mysqli_connect("localhost", "root", "", "parfumuri") or
die("Conexiune esuată: " . mysqli_connect_error());

$tipprod = isset($_GET['tipprod']) ? mysqli_real_escape_string($conn, $_GET['tipprod']) : "";
$cerere = "SELECT * FROM produse WHERE tip = '$tipprod'";
$rezultat = mysqli_query($conn, $cerere);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Parfumerie Noire - <?php echo htmlspecialchars($tipprod); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0a0a0a 0%, #2d1b3d 100%);
            color: #e0d6eb;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: rgba(45, 27, 61, 0.95);
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 2px solid #9c4dcc;
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #9c4dcc, #6a1b9a);
        }
        
        h1 {
            color: #ffffff;
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 10px;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #bb86fc;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: rgba(45, 27, 61, 0.7);
            border-radius: 8px;
            border: 1px solid #3a234f;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            background: rgba(156, 77, 204, 0.2);
            border-color: #9c4dcc;
            transform: translateX(-5px);
        }
        
        .product-detail {
            background: rgba(26, 15, 35, 0.9);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 25px;
            border: 1px solid #3a234f;
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
            transition: all 0.3s ease;
        }
        
        .product-detail:hover {
            border-color: #9c4dcc;
            box-shadow: 0 10px 30px rgba(156, 77, 204, 0.2);
        }
        
        .product-image-container {
            position: relative;
        }
        
        .product-image {
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 12px;
            border: 3px solid #3a234f;
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #9c4dcc;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        
        .product-info h2 {
            color: #ffffff;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        
        .product-brand {
            color: #bb86fc;
            font-size: 1.1rem;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .product-description {
            color: #c7b8d9;
            line-height: 1.6;
            margin-bottom: 20px;
            font-size: 1rem;
        }
        
        .note-section {
            margin: 25px 0;
            padding: 20px;
            background: rgba(45, 27, 61, 0.5);
            border-radius: 10px;
            border-left: 4px solid #9c4dcc;
        }
        
        .note-title {
            color: #bb86fc;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .note-item {
            display: inline-block;
            background: rgba(156, 77, 204, 0.2);
            color: #bb86fc;
            padding: 6px 15px;
            border-radius: 20px;
            margin-right: 10px;
            margin-bottom: 10px;
            border: 1px solid rgba(156, 77, 204, 0.3);
        }
        
        .gramaj-section {
            margin: 25px 0;
            padding: 20px;
            background: rgba(26, 15, 35, 0.7);
            border-radius: 10px;
            border: 1px solid #3a234f;
        }
        
        .gramaj-title {
            color: #ffffff;
            margin-bottom: 15px;
            font-size: 1.2rem;
        }
        
        .gramaj-options {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .gramaj-option {
            flex: 1;
            min-width: 120px;
        }
        
        .gramaj-label {
            display: block;
            background: rgba(45, 27, 61, 0.8);
            padding: 15px;
            border-radius: 8px;
            border: 2px solid #3a234f;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .gramaj-label:hover {
            border-color: #9c4dcc;
            background: rgba(156, 77, 204, 0.1);
        }
        
        .gramaj-label.selected {
            border-color: #9c4dcc;
            background: rgba(156, 77, 204, 0.2);
            box-shadow: 0 0 15px rgba(156, 77, 204, 0.3);
        }
        
        .gramaj-size {
            color: #ffffff;
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 5px;
        }
        
        .gramaj-price {
            color: #bb86fc;
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        input[type="radio"] {
            display: none;
        }
        
        .quantity-section {
            margin: 20px 0;
        }
        
        .quantity-label {
            display: block;
            color: #ffffff;
            margin-bottom: 10px;
            font-weight: 500;
        }
        
        .quantity-input {
            width: 100px;
            padding: 12px;
            background: rgba(26, 15, 35, 0.8);
            border: 2px solid #3a234f;
            border-radius: 8px;
            color: #ffffff;
            font-size: 1.1rem;
            text-align: center;
        }
        
        .quantity-input:focus {
            outline: none;
            border-color: #9c4dcc;
        }
        
        .select-checkbox {
            width: 22px;
            height: 22px;
            accent-color: #9c4dcc;
            margin-right: 10px;
            vertical-align: middle;
        }
        
        .checkbox-label {
            color: #ffffff;
            font-weight: 500;
            cursor: pointer;
        }
        
        .btn-add {
            background: linear-gradient(135deg, #9c4dcc 0%, #6a1b9a 100%);
            color: white;
            padding: 16px 40px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            margin-top: 30px;
            width: 100%;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-add:hover {
            background: linear-gradient(135deg, #bb86fc 0%, #9c4dcc 100%);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(156, 77, 204, 0.4);
        }
        
        .product-specs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        
        .spec-item {
            background: rgba(45, 27, 61, 0.5);
            padding: 12px;
            border-radius: 8px;
            text-align: center;
        }
        
        .spec-label {
            color: #9c9c9c;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .spec-value {
            color: #bb86fc;
            font-weight: bold;
        }
        
        @media (max-width: 768px) {
            .product-detail {
                grid-template-columns: 1fr;
            }
            
            .product-image {
                height: 200px;
            }
            
            .gramaj-options {
                flex-direction: column;
            }
            
            h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💎 <?php echo htmlspecialchars($tipprod); ?> 💎</h1>
        </div>
        
        <a href="index.php" class="back-link">← Înapoi la categorii</a>
        
        <form action="puneincos.php" method="post">
            <input type="hidden" name="tipprod" value="<?php echo $tipprod; ?>">
            
            <?php if(mysqli_num_rows($rezultat) == 0): ?>
                <div style="text-align: center; padding: 50px;">
                    <p style="font-size: 1.2rem;">Nu există parfumuri în această categorie momentan.</p>
                </div>
            <?php else: ?>
                <?php while ($produs = mysqli_fetch_assoc($rezultat)):
                    $imagine = !empty($produs['imagine']) ? $produs['imagine'] : 'default.jpg';
                    
                    $gramaj_cerere = "SELECT * FROM gramaje WHERE codp = " . $produs['codp'] . " ORDER BY 
                        CASE 
                            WHEN gramaj LIKE '%ml%' THEN CAST(SUBSTRING_INDEX(gramaj, 'ml', 1) AS UNSIGNED)
                            ELSE 0 
                        END";
                    $gramaj_rez = mysqli_query($conn, $gramaj_cerere);
                    $gramaje = [];
                    while($g = mysqli_fetch_assoc($gramaj_rez)) {
                        $gramaje[] = $g;
                    }
                    
                    if(empty($gramaje)) continue;
                    
                    $default_gramaj = $gramaje[0];
                ?>
                <div class="product-detail">
                    <div class="product-image-container">
                        <img src="imagini/<?php echo $imagine; ?>" class="product-image" alt="<?php echo $produs['nume']; ?>" onerror="this.src='imagini/default.jpg'">
                        <span class="product-badge"><?php echo $produs['concentratie']; ?></span>
                    </div>
                    
                    <div class="product-info">
                        <h2><?php echo $produs['nume']; ?></h2>
                        <p class="product-brand"><?php echo $produs['brand']; ?></p>
                        
                        <div class="product-specs">
                            <div class="spec-item">
                                <div class="spec-label">Culoare</div>
                                <div class="spec-value"><?php echo $produs['culoare']; ?></div>
                            </div>
                            <div class="spec-item">
                                <div class="spec-label">Durată</div>
                                <div class="spec-value"><?php echo $produs['durata']; ?></div>
                            </div>
                            <div class="spec-item">
                                <div class="spec-label">Sezon</div>
                                <div class="spec-value"><?php echo $produs['sezon']; ?></div>
                            </div>
                            <div class="spec-item">
                                <div class="spec-label">Concentrație</div>
                                <div class="spec-value"><?php echo $produs['concentratie']; ?></div>
                            </div>
                        </div>
                        
                        <p class="product-description"><?php echo $produs['descriere']; ?></p>
                        
                        <div class="note-section">
                            <div class="note-title">Note de parfum:</div>
                            <div style="margin-bottom: 15px;">
                                <span style="color: #9c9c9c; font-size: 0.9rem;">Vârf:</span>
                                <?php 
                                $note = explode(',', $produs['note_de_varf']);
                                foreach($note as $nota): ?>
                                    <span class="note-item"><?php echo trim($nota); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div style="margin-bottom: 15px;">
                                <span style="color: #9c9c9c; font-size: 0.9rem;">Mijloc:</span>
                                <?php 
                                $note = explode(',', $produs['note_de_mijloc']);
                                foreach($note as $nota): ?>
                                    <span class="note-item"><?php echo trim($nota); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div>
                                <span style="color: #9c9c9c; font-size: 0.9rem;">Bază:</span>
                                <?php 
                                $note = explode(',', $produs['note_de_baza']);
                                foreach($note as $nota): ?>
                                    <span class="note-item"><?php echo trim($nota); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <div class="gramaj-section">
                            <div class="gramaj-title">🎯 Selectează gramajul:</div>
                            <div class="gramaj-options">
                                <?php foreach($gramaje as $index => $gramaj): ?>
                                <div class="gramaj-option">
                                    <input type="radio" 
                                           name="gramaj[<?php echo $produs['codp']; ?>]" 
                                           value="<?php echo $gramaj['id_gramaj']; ?>" 
                                           id="gramaj_<?php echo $produs['codp']; ?>_<?php echo $index; ?>"
                                           data-pret="<?php echo $gramaj['pret']; ?>"
                                           data-gramaj="<?php echo $gramaj['gramaj']; ?>"
                                           <?php echo $index === 0 ? 'checked' : ''; ?>>
                                    <label class="gramaj-label <?php echo $index === 0 ? 'selected' : ''; ?>" 
                                           for="gramaj_<?php echo $produs['codp']; ?>_<?php echo $index; ?>">
                                        <div class="gramaj-size"><?php echo $gramaj['gramaj']; ?></div>
                                        <div class="gramaj-price"><?php echo $gramaj['pret']; ?> lei</div>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <div class="quantity-section">
                            <label class="quantity-label">📦 Cantitate:</label>
                            <input type="number" 
                                   name="cantitate[<?php echo $produs['codp']; ?>]" 
                                   value="1" min="1" max="10" 
                                   class="quantity-input">
                        </div>
                        
                        <div style="margin-top: 20px;">
                            <input type="checkbox" 
                                   name="produse[<?php echo $produs['codp']; ?>]" 
                                   value="1" 
                                   class="select-checkbox" 
                                   id="prod_<?php echo $produs['codp']; ?>">
                            <label for="prod_<?php echo $produs['codp']; ?>" class="checkbox-label">
                                🛒 Selectează pentru cumpărare
                            </label>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                
                <div style="text-align: center; margin: 40px 0;">
                    <input type="submit" value="➕ ADĂUGAȚI ÎN COȘ" class="btn-add">
                </div>
            <?php endif; ?>
        </form>
        
        <?php mysqli_close($conn); ?>
    </div>
    
    <script>
        document.querySelectorAll('.gramaj-label').forEach(label => {
            label.addEventListener('click', function() {
                const parent = this.closest('.gramaj-option');
                const allLabels = parent.closest('.gramaj-options').querySelectorAll('.gramaj-label');
                allLabels.forEach(l => l.classList.remove('selected'));
                this.classList.add('selected');
            });
        });
        
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const parent = this.closest('.gramaj-option');
                const allLabels = parent.closest('.gramaj-options').querySelectorAll('.gramaj-label');
                allLabels.forEach(l => l.classList.remove('selected'));
                parent.querySelector('.gramaj-label').classList.add('selected');
            });
        });
    </script>
</body>
</html>