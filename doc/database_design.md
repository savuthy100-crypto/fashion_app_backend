## Database Name
fashion_app

## Main Tables
1. users
2. tb_categories
3. tb_products
4. tb_product_variants
5. tb_addresses
6. tb_carts
7. tb_cart_items
8. tb_orders
9. tb_order_items
10. personal_access_tokens

## relationships
- categories hasMany products 
- products hasMany product_variants
- users hasMany addresses 
- users hasOne cart (unique user_id)
- cart hasMany cart_items
- user hasMany orders
- orders hasMany order_items

## Business Rule
- One product can have multiple variants.
- Each variant has its own stock.
- Only Cash on delivery is supported
- Orders store product information snapshots.
- Checkout must validate stock.
- Admin confirms COD payment after an order is delivered.
