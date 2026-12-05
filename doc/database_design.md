## Database Name
fashion_e-commerce

## Main Tabel
1. users
2. categories
3. products
4. product_variants
5. addresses
6. carts
7. cart-items
8. orders
9. order_items

## relationships
- categories hasMany products 
- products hasMany product_variants
- users hasMany addresses 
- user hasMany cart
- cart hasMany cart_items
- user hasMany orders
- orders hasMany order_items

## Business Rule
- One product can have multiple varaints.
- Each variant has its own stock.
- Only Cash on delivery is supported
- Order store product information snapshot.
- Checkout must validate stock.
