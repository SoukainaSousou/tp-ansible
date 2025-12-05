<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce - Déployé avec Ansible</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 2.5em;
        }
        
        .subtitle {
            color: #666;
            font-size: 1.1em;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }
        
        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-bottom: 2px solid #f5f5f5;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-title {
            font-size: 1.4em;
            color: #333;
            margin-bottom: 10px;
        }
        
        .product-description {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        
        .product-price {
            color: #667eea;
            font-size: 1.8em;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .btn-add-to-cart {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            transition: transform 0.2s;
        }
        
        .btn-add-to-cart:hover {
            transform: scale(1.05);
        }
        
        .badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #ff4757;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: bold;
        }
        
        .card-container {
            position: relative;
        }
        
        .server-info {
            background: rgba(255,255,255,0.9);
            padding: 20px;
            border-radius: 10px;
            margin-top: 40px;
            text-align: center;
            border-left: 5px solid #667eea;
        }
        
        .success-message {
            background: #2ed573;
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
            font-weight: bold;
        }
        
        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🛒 E-commerce Premium</h1>
            <p class="subtitle">Déployé automatiquement avec Ansible 🚀</p>
        </header>
        
        <div class="success-message">
            ✅ Site déployé avec succès ! Configuration automatique via Ansible
        </div>
        
        <div class="products-grid">
            <?php
            $products = [
                [
                    'id' => 1,
                    'name' => 'Sneakers Pro 2025',
                    'description' => 'Chaussures de sport haut de gamme avec technologie de coussin d\'air',
                    'price' => '899 DH',
                    'image' => 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=400&h=400&fit=crop',
                    'badge' => 'Nouveau'
                ],
                [
                    'id' => 2,
                    'name' => 'Montre Connectée',
                    'description' => 'Montre intelligente avec suivi d\'activité et notifications',
                    'price' => '1,299 DH',
                    'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w-400&h=400&fit=crop',
                    'badge' => 'Vente Flash'
                ],
                [
                    'id' => 3,
                    'name' => 'Casque Audio Pro',
                    'description' => 'Casque sans fil avec réduction de bruit active',
                    'price' => '699 DH',
                    'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop',
                    'badge' => '-20%'
                ],
                [
                    'id' => 4,
                    'name' => 'Laptop Ultrabook',
                    'description' => 'Ordinateur portable ultra-fin avec processeur i7 et 16GB RAM',
                    'price' => '12,499 DH',
                    'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&h=400&fit=crop',
                    'badge' => 'Top Vente'
                ],
                [
                    'id' => 5,
                    'name' => 'Appareil Photo Mirrorless',
                    'description' => 'Capteur 24MP, 4K vidéo, parfait pour les créateurs',
                    'price' => '8,999 DH',
                    'image' => 'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?w=400&h=400&fit=crop',
                    'badge' => 'Édition Limitée'
                ],
                [
                    'id' => 6,
                    'name' => 'Sac à Dos Écologique',
                    'description' => 'Sac durable fabriqué à partir de matériaux recyclés',
                    'price' => '349 DH',
                    'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=400&fit=crop',
                    'badge' => 'Éco-friendly'
                ]
            ];
            
            foreach ($products as $product) {
                echo '
                <div class="product-card">
                    <div class="card-container">
                        <span class="badge">' . $product['badge'] . '</span>
                        <img src="' . $product['image'] . '" alt="' . $product['name'] . '" class="product-image">
                    </div>
                    <div class="product-info">
                        <h3 class="product-title">' . $product['name'] . '</h3>
                        <p class="product-description">' . $product['description'] . '</p>
                        <div class="product-price">' . $product['price'] . '</div>
                        <button class="btn-add-to-cart" onclick="addToCart(' . $product['id'] . ')">
                            🛒 Ajouter au panier
                        </button>
                    </div>
                </div>';
            }
            ?>
        </div>
        
        <div class="server-info">
            <h3>📊 Informations Serveur</h3>
            <p>Serveur : <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
            <p>PHP Version : <?php echo phpversion(); ?></p>
            <p>Adresse IP : <?php echo $_SERVER['SERVER_ADDR']; ?></p>
            <p>Déployé avec : <strong>Ansible</strong> - Automation Tool</p>
        </div>
    </div>
    
    <script>
        function addToCart(productId) {
            alert('✅ Produit #' + productId + ' ajouté au panier !\n\nCeci est une démonstration. En production, cette fonctionnalité serait connectée à une base de données.');
            
            const buttons = document.querySelectorAll('.btn-add-to-cart');
            buttons[productId - 1].innerHTML = '✅ Ajouté !';
            buttons[productId - 1].style.background = '#2ed573';
            
            setTimeout(() => {
                buttons[productId - 1].innerHTML = '🛒 Ajouter au panier';
                buttons[productId - 1].style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
            }, 2000);
        }
        
        console.log('🎉 Site e-commerce déployé avec Ansible !');
        console.log('📁 Fichiers : site.yml, hosts.ini, default, index.php');
    </script>
</body>
</html>
