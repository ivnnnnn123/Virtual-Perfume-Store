<?php
session_start();
if (!isset($_SESSION['cos'])) {
    $_SESSION['cos'] = [];
    $_SESSION['total'] = 0;
    $_SESSION['nrprod'] = 0;
}

// Ștergere produs
if (isset($_GET['sterge'])) {
    $codp_sterge = $_GET['sterge'];
    foreach ($_SESSION['cos'] as $key => $item) {
        if ($item['codp'] == $codp_sterge) {
            $_SESSION['total'] -= $item['subtotal'];
            $_SESSION['nrprod'] -= $item['cantitate'];
            unset($_SESSION['cos'][$key]);
            $_SESSION['cos'] = array_values($_SESSION['cos']);
            break;
        }
    }
}

// Actualizare cantități
if (isset($_POST['actualizeaza'])) {
    $new_total = 0;
    $new_nrprod = 0;
    $new_cos = [];
    
    foreach ($_SESSION['cos'] as $item) {
        $codp = $item['codp'];
        
        // Verifică dacă există o cantitate nouă pentru acest produs
        if (isset($_POST['cantitate'][$codp])) {
            $new_qty = intval($_POST['cantitate'][$codp]);
            
            // Dacă cantitatea este 0, PRODUSUL SE ȘTERGE (nu se adaugă în noul coș)
            if ($new_qty === 0) {
                // Nu adăuga produsul în noul coș (se șterge efectiv)
                continue;
            }
            // Dacă cantitatea este > 0, actualizează
            elseif ($new_qty > 0) {
                $item['cantitate'] = $new_qty;
                $item['subtotal'] = $item['pret'] * $new_qty;
                $new_total += $item['subtotal'];
                $new_nrprod += $new_qty;
                $new_cos[] = $item;
            }
        } else {
            // Dacă nu există input pentru acest produs, păstrează-l ca înainte
            $new_total += $item['subtotal'];
            $new_nrprod += $item['cantitate'];
            $new_cos[] = $item;
        }
    }
    
    $_SESSION['cos'] = $new_cos;
    $_SESSION['total'] = $new_total;
    $_SESSION['nrprod'] = $new_nrprod;
}
// Finalizare comandă
if (isset($_POST['finalizeaza'])) {
    $_SESSION['cos'] = [];
    $_SESSION['total'] = 0;
    $_SESSION['nrprod'] = 0;
    $comanda_finalizata = true;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Coș de cumpărături - Parfumerie Noire</title>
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
            max-width: 1400px;
            margin: 0 auto;
        }
        
        header {
            background: rgba(45, 27, 61, 0.95);
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 2px solid #9c4dcc;
            text-align: center;
        }
        
        h1 {
            color: #ffffff;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .link-back {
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
        
        .link-back:hover {
            background: rgba(156, 77, 204, 0.2);
            border-color: #9c4dcc;
            transform: translateX(-5px);
        }
        
        .success-message {
            background: rgba(46, 125, 50, 0.2);
            color: #a5d6a7;
            padding: 25px;
            border-radius: 10px;
            margin: 20px 0;
            border: 1px solid #388e3c;
            text-align: center;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            background: rgba(26, 15, 35, 0.9);
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #3a234f;
        }
        
        th {
            background: rgba(45, 27, 61, 0.95);
            color: #bb86fc;
            padding: 18px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #9c4dcc;
        }
        
        td {
            padding: 20px;
            border-bottom: 1px solid #3a234f;
            color: #e0d6eb;
        }
        
        tr:hover {
            background: rgba(156, 77, 204, 0.1);
        }
        
        .product-image {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #3a234f;
        }
        
        .quantity-input {
            width: 80px;
            padding: 10px;
            background: rgba(26, 15, 35, 0.8);
            border: 2px solid #3a234f;
            border-radius: 6px;
            color: #ffffff;
            text-align: center;
        }
        
        .quantity-input:focus {
            outline: none;
            border-color: #9c4dcc;
        }
        
        .delete-link {
            color: #f44336;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .delete-link:hover {
            color: #ff7961;
        }
        
        .total-row {
            background: rgba(156, 77, 204, 0.2);
            font-weight: bold;
        }
        
        .total-row td {
            color: #ffffff;
            font-size: 1.2rem;
        }
        
        .btn-group {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin: 30px 0;
        }
        
        .btn {
            padding: 15px 35px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 200px;
        }
        
        .btn-update {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            color: white;
        }
        
        .btn-checkout {
            background: linear-gradient(135deg, #9c4dcc 0%, #6a1b9a 100%);
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(156, 77, 204, 0.4);
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px;
            color: #9c9c9c;
            font-size: 1.2rem;
            background: rgba(26, 15, 35, 0.7);
            border-radius: 15px;
            border: 2px dashed #3a234f;
        }
        
        .summary-box {
            background: rgba(45, 27, 61, 0.9);
            padding: 25px;
            border-radius: 15px;
            margin-top: 30px;
            border: 1px solid #3a234f;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        
        .summary-item {
            text-align: center;
            padding: 20px;
            background: rgba(26, 15, 35, 0.7);
            border-radius: 10px;
        }
        
        .summary-label {
            color: #9c9c9c;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        
        .summary-value {
            color: #bb86fc;
            font-size: 1.8rem;
            font-weight: bold;
        }
        
        @media (max-width: 768px) {
            .summary-box {
                grid-template-columns: 1fr;
            }
            
            table {
                font-size: 0.9rem;
            }
            
            th, td {
                padding: 10px;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🛍️ Coșul tău de parfumuri</h1>
        </header>
        
        <a href="index.php" class="link-back">← Continuă cumpărăturile</a>
        
        <?php if (isset($comanda_finalizata) && $comanda_finalizata): ?>
            <div class="success-message">
                <h3>✅ Comanda a fost plasată cu succes!</h3>
                <p>Mulțumim pentru încredere! Parfumurile vor fi livrate în 2-3 zile lucrătoare.</p>
                <p style="margin-top: 15px; color: #c8e6c9;">📧 Vei primi un email de confirmare în scurt timp.</p>
            </div>
        <?php endif; ?>
        
        <?php if (empty($_SESSION['cos'])): ?>
            <div class="empty-cart">
                <p style="font-size: 1.5rem; margin-bottom: 20px;">🛒 Coșul tău este gol</p>
                <p>Adaugă parfumuri pentru a începi o experiență senzorială de neuitat!</p>
                <a href="index.php" class="link-back" style="margin-top: 20px; display: inline-block;">
                    ← Explorează parfumurile
                </a>
            </div>
        <?php else: ?>
    <form action="cos.php" method="post">
    
        <div style="background: rgba(255, 152, 0, 0.1); color: #ff9800; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #ff9800;">
            <strong>💡 Informații utile:</strong>
            <ul style="margin: 10px 0 0 20px;">
                <li>Setând cantitatea la <strong>0</strong> și apăsând "Actualizează cantități", produsul va fi șters automat.</li>
                <li>Sau folosește butonul <strong>🗑️ Șterge</strong> pentru eliminare imediată.</li>
                <li>Cantitățile pot fi între 0 și 10 bucăți.</li>
            </ul>
        </div>
        
        <table>
                <table>
                    <tr>
                        <th>Imagine</th>
                        <th>Produs</th>
                        <th>Gramaj</th>
                        <th>Preț unitar</th>
                        <th>Cantitate</th>
                        <th>Subtotal</th>
                        <th>Acțiuni</th>
                    </tr>
                    
                    <?php $total_general = 0; ?>
                    <?php foreach ($_SESSION['cos'] as $index => $item):
                        $total_general += $item['subtotal'];
                        $imagine = !empty($item['imagine']) ? $item['imagine'] : 'default.jpg';
                    ?>
                    <tr>
                        <td>
                            <img src="imagini/<?php echo htmlspecialchars($imagine); ?>" 
                                 class="product-image" 
                                 alt="<?php echo htmlspecialchars($item['nume']); ?>"
                                 onerror="this.src='imagini/default.jpg'">
                        </td>
                        <td>
                            <strong style="color: #ffffff; display: block;"><?php echo htmlspecialchars($item['nume']); ?></strong>
                            <span style="color: #9c9c9c; font-size: 0.9rem;"><?php echo htmlspecialchars($item['brand']); ?></span>
                        </td>
                        <td style="color: #bb86fc; font-weight: bold;"><?php echo htmlspecialchars($item['gramaj']); ?></td>
                        <td><?php echo htmlspecialchars($item['pret']); ?> lei</td>
                        <td>
                            <input type="number"
                                   name="cantitate[<?php echo $item['codp']; ?>]"
                                   value="<?php echo htmlspecialchars($item['cantitate']); ?>" 
                                   min="0" max="10"
                                   class="quantity-input">
                        </td>
                        <td style="color: #bb86fc; font-weight: bold; font-size: 1.1rem;">
                            <?php echo htmlspecialchars($item['subtotal']); ?> lei
                        </td>
                        <td>
                            <a href="cos.php?sterge=<?php echo $item['codp']; ?>" 
                               class="delete-link"
                               onclick="return confirm('Sigur dorești să ștergi acest produs din coș?')">
                                🗑️ Șterge
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <tr class="total-row">
                        <td colspan="5" style="text-align: right;"><strong>TOTAL GENERAL:</strong></td>
                        <td colspan="2"><strong style="color: #ffffff; font-size: 1.3rem;"><?php echo $total_general; ?> lei</strong></td>
                    </tr>
                </table>
                
                <div class="btn-group">
                    <input type="submit" name="actualizeaza" value="🔄 Actualizează cantități" class="btn btn-update">
                    <input type="submit" name="finalizeaza" value="✅ Finalizează comanda" class="btn btn-checkout"
                           onclick="return confirm('Finalizezi comanda? Coșul va fi golit după confirmare.')">
                </div>
            </form>
            
            <div class="summary-box">
                <div class="summary-item">
                    <div class="summary-label">Produse în coș</div>
                    <div class="summary-value"><?php echo $_SESSION['nrprod']; ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Valoare totală</div>
                    <div class="summary-value"><?php echo $_SESSION['total']; ?> lei</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Livrare gratuită</div>
                    <div class="summary-value" style="color: #4caf50;">
                        <?php echo $_SESSION['total'] >= 300 ? '✅ DA' : '⚠️ COMANDĂ MINIMĂ 300 LEI'; ?>
                    </div>
                </div>
            </div>
               <?php endif; ?>
    </div>
    
 
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const quantityInputs = document.querySelectorAll('.quantity-input');
        const updateBtn = document.querySelector('input[name="actualizeaza"]');
        
        quantityInputs.forEach(input => {
            // Când utilizatorul iese din input (blur)
            input.addEventListener('blur', function() {
                if (this.value === '0') {
                    // Opțional: confirmare rapidă
                    if (confirm('Cantitatea este 0. La actualizare, produsul va fi șters din coș. Continuăm?')) {
                        // Focus pe butonul de actualizare pentru comoditate
                        if (updateBtn) updateBtn.focus();
                    } else {
                        // Revine la valoarea anterioară
                        this.value = this.defaultValue || '1';
                    }
                }
            });
            
            // Validare în timp real
            input.addEventListener('input', function() {
                if (this.value < 0) this.value = 0;
                if (this.value > 10) this.value = 10;
            });
        });
        
        // Confirmare înainte de actualizare dacă există cantități 0
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                let hasZeroQuantity = false;
                quantityInputs.forEach(input => {
                    if (input.value === '0') {
                        hasZeroQuantity = true;
                    }
                });
                
                if (hasZeroQuantity) {
                    if (!confirm('Există produse cu cantitatea 0. Acestea vor fi șterse din coș. Continui cu actualizarea?')) {
                        e.preventDefault(); // Anulează trimiterea formularului
                    }
                }
            });
        }
    });
    </script>
    
</body>
</html>