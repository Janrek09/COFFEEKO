<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Products - Coffee-Ko</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #fdf6f0;
            color: #3e2c23;
            max-width: 900px;
            margin: 24px auto;
            padding: 0 16px 80px;
        }
        nav {
            background-color: #f8f1e7;
            padding: 10px 20px;
            display: flex;
            gap: 15px;
            align-items: center;
            border-bottom: 1px solid #ddd;
            margin-bottom: 24px;
        }
        nav a {
            text-decoration: none;
            font-weight: bold;
            color: #5a4b3c;
        }
        nav a.active {
            color: #b3560e; /* Highlight active tab */
        }
        header {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 24px;
            text-align: center;
            color: #4e342e;
        }
        #searchInput {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #d7ccc8;
            margin-bottom: 16px;
        }
        #productList {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 16px;
        }
        .product-card {
            background: white;
            border-radius: 14px;
            padding: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: box-shadow 0.2s;
        }
        .product-card:hover {
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }
        .product-title {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 8px;
            color: #4e342e;
        }
        .product-description {
            font-size: 14px;
            color: #6d4c41;
            margin-bottom: 12px;
            flex-grow: 1;
        }
        .product-price {
            font-weight: 600;
            font-size: 16px;
            color: #5d4037;
            margin-bottom: 12px;
        }
        .product-stock {
            font-size: 13px;
            color: #a1887f;
            margin-bottom: 12px;
        }
        .btn-buy {
            background-color: #6d4c41;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.2s;
        }
        .btn-buy:hover {
            background-color: #5d4037;
        }
        .btn-buy:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('products.index') }}" class="active">Products</a>
        <a href="{{ route('inventory.index') }}">Inventory</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </nav>

    <header>☕ Coffee-Ko Products</header>

    <input id="searchInput" type="text" placeholder="Search products..." />

    <div id="productList">Loading products...</div>

    <script>
        let products = [];
        let searchQuery = "";

        async function fetchProducts() {
            try {
                const res = await fetch("/products"); // Your API endpoint
                if (!res.ok) throw new Error("Failed to fetch products");
                products = await res.json();
                renderProducts();
            } catch (error) {
                document.getElementById("productList").innerHTML = "Failed to load products.";
                console.error(error);
            }
        }

        function renderProducts() {
            const container = document.getElementById("productList");
            container.innerHTML = "";

            const filtered = products.filter(p =>
                p.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
                (p.description && p.description.toLowerCase().includes(searchQuery.toLowerCase()))
            );

            if (filtered.length === 0) {
                container.innerHTML = "<p>No products found.</p>";
                return;
            }

            filtered.forEach(p => {
                const card = document.createElement("div");
                card.className = "product-card";
                card.innerHTML = `
                    <div class="product-title">${p.name}</div>
                    <div class="product-description">${p.description || ''}</div>
                    <div class="product-price">₱${parseFloat(p.price).toFixed(2)}</div>
                    <div class="product-stock">${p.stock > 0 ? `In Stock (${p.stock})` : 'Out of Stock'}</div>
                    <button class="btn-buy" ${p.stock === 0 ? 'disabled' : ''}>Buy Now</button>
                `;
                container.appendChild(card);
            });
        }

        document.getElementById("searchInput").addEventListener("input", e => {
            searchQuery = e.target.value;
            renderProducts();
        });

        fetchProducts();
    </script>

</body>
</html>
