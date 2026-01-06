<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PartyParts - Producten</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f8ff; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        header { background: linear-gradient(135deg, #ff6b6b, #4ecdc4); color: white; padding: 2rem; text-align: center; border-radius: 10px; margin-bottom: 2rem; }
        h1 { font-size: 2.5rem; margin-bottom: 0.5rem; }
        .subtitle { font-size: 1.2rem; opacity: 0.9; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-top: 30px; }
        .product-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .product-card:hover { transform: translateY(-5px); }
        .product-image { width: 100%; height: 200px; object-fit: cover; background: #e0e0e0; }
        .product-info { padding: 20px; }
        .product-name { font-size: 1.3rem; font-weight: bold; margin-bottom: 10px; color: #333; }
        .product-description { color: #666; margin-bottom: 15px; line-height: 1.5; }
        .product-details { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .product-price { font-size: 1.5rem; color: #4ecdc4; font-weight: bold; }
        .product-status { padding: 5px 10px; border-radius: 20px; font-size: 0.9rem; }
        .status-beschikbaar { background: #d4edda; color: #155724; }
        .status-verhuurd { background: #f8d7da; color: #721c24; }
        .status-onbeschikbaar { background: #fff3cd; color: #856404; }
        .seizoen-tag { display: inline-block; padding: 3px 8px; background: #e3f2fd; color: #1565c0; border-radius: 12px; font-size: 0.8rem; }
        footer { text-align: center; margin-top: 3rem; color: #666; padding: 1rem; }
        .success-box { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🎉 PartyParts Feestverhuur 🎉</h1>
            <p class="subtitle">Jouw feest, onze spullen - Alles voor het perfecte feest!</p>
        </header>

        <main>
            <div class="success-box">
                ✅ <strong>SUCCES!</strong> Je hebt nu werkende "Tabel uitlezen" functionaliteit!
                Database records: {{ count($products) }} producten
            </div>
            
            <h2>Onze Feestartikelen</h2>
            
            <div class="products-grid">
                @foreach($products as $product)
                <div class="product-card">
                    <div class="product-image" style="background: linear-gradient(135deg, #ff6b6b, #4ecdc4); display: flex; align-items: center; justify-content: center; color: white; font-size: 2.5rem; font-weight: bold;">
                        @if(str_contains(strtolower($product->name), 'springkussen')) 🎈
                        @elseif(str_contains(strtolower($product->name), 'disco')) 🪩
                        @elseif(str_contains(strtolower($product->name), 'fotohokje')) 📸
                        @elseif(str_contains(strtolower($product->name), 'kerst')) 🎄
                        @elseif(str_contains(strtolower($product->name), 'cocktail')) 🍹
                        @else 🎉
                        @endif
                        <br>
                        {{ Str::limit($product->name, 15) }}
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">{{ $product->name }}</h3>
                        <p class="product-description">{{ $product->description }}</p>
                        
                        <div class="product-details">
                            <span class="product-price">€{{ number_format($product->price_per_day, 2) }}/dag</span>
                            <span class="product-status status-{{ $product->status }}">
                                {{ ucfirst($product->status) }}
                            </span>
                        </div>
                        
                        <div class="product-details">
                            <span>Voorraad: {{ $product->current_stock }}/{{ $product->max_stock }}</span>
                            @if($product->seizoen)
                            <span class="seizoen-tag">🎄 {{ $product->seizoen }}</span>
                            @endif
                        </div>
                        
                        <button style="width: 100%; padding: 10px; background: #ff6b6b; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px; font-weight: bold;">
                            🎯 Reserveer nu!
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </main>

        <footer>
            <p>© 2024 PartyParts - Laravel Project</p>
            <p><strong>Functionaliteit voltooid:</strong> "1 Tabel uitlezen" - {{ count($products) }} producten geladen uit MySQL database</p>
        </footer>
    </div>
</body>
</html>