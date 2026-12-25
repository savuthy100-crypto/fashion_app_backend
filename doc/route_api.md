# API Route Documentation

Base URL: `http://localhost:8000/api`

Protected requests require:

```http
Authorization: Bearer <token>
Accept: application/json
```

## Authentication

1. `GET /api/user`
   - Access: Authenticated
   - Parameters: None
   - Controller: `routes/api.php` closure
   - Description: Returns the authenticated user object.

2. `POST /api/register`
   - Access: Public, limited by `throttle:auth`
   - Parameters: `name`, `email`, `password`, `password_confirmation`
   - Controller: `AuthController@register`
   - Description: Registers a customer and returns a Sanctum token.

3. `POST /api/login`
   - Access: Public, limited by `throttle:auth`
   - Parameters: `email`, `password`
   - Controller: `AuthController@login`
   - Description: Logs in a user and returns a Sanctum token.

4. `GET /api/me`
   - Access: Authenticated
   - Parameters: None
   - Controller: `AuthController@me`
   - Description: Returns the authenticated user's profile.

5. `POST /api/logout`
   - Access: Authenticated
   - Parameters: None
   - Controller: `AuthController@logout`
   - Description: Revokes the current Sanctum token.

## Categories

6. `GET /api/categories`
   - Access: Public
   - Parameters: `per_page` optional, integer 1-100, default 20
   - Controller: `CategoryController@index`
   - Description: Lists paginated categories with recent active products.

7. `GET /api/categories/{category}`
   - Access: Public
   - Parameters: Category ID in `{category}`
   - Controller: `CategoryController@show`
   - Description: Returns one category.

8. `GET /api/categories/{id}/products`
   - Access: Public
   - Parameters: Category ID in `{id}`; `per_page` optional
   - Controller: `CategoryController@products`
   - Description: Lists active products and variants for a category.

9. `POST /api/categories`
   - Access: Admin
   - Parameters: `name` required and unique; `description` optional
   - Controller: `CategoryController@store`
   - Description: Creates a category.

10. `PUT /api/categories/{category}`
    - Access: Admin
    - Parameters: Category ID in `{category}`; `name` required; `description` optional
    - Controller: `CategoryController@update`
    - Description: Fully updates a category.

11. `PATCH /api/categories/{category}`
    - Access: Admin
    - Parameters: Category ID in `{category}`; `name` optional; `description` optional
    - Controller: `CategoryController@update`
    - Description: Partially updates a category.

12. `DELETE /api/categories/{category}`
    - Access: Admin
    - Parameters: Category ID in `{category}`
    - Controller: `CategoryController@destroy`
    - Description: Deletes a category if it has no existing products.

## Products

13. `GET /api/products`
    - Access: Public
    - Parameters: `per_page` optional, integer 1-100, default 20
    - Controller: `ProductController@index`
    - Description: Lists paginated active products with categories and variants.

14. `GET /api/products/{product}`
    - Access: Public
    - Parameters: Product ID in `{product}`
    - Controller: `ProductController@show`
    - Description: Returns one active product with category and variants.

15. `POST /api/products`
    - Access: Admin
    - Parameters: `category_id`, `name`, `price` required; `description`, `image`, `is_active` optional
    - Controller: `ProductController@store`
    - Description: Creates a product and optionally stores an image.

16. `PUT /api/products/{product}`
    - Access: Admin
    - Parameters: Product ID in `{product}`; `category_id`, `name`, `price` required for PUT
    - Controller: `ProductController@update`
    - Description: Fully updates a product and its stored image.

17. `PATCH /api/products/{product}`
    - Access: Admin
    - Parameters: Product ID in `{product}`; submitted fields are optional
    - Controller: `ProductController@update`
    - Description: Partially updates a product.

18. `DELETE /api/products/{product}`
    - Access: Admin
    - Parameters: Product ID in `{product}`
    - Controller: `ProductController@destroy`
    - Description: Deletes a product if it has no variants and removes its image.

19. `GET /api/products/{productId}/variants`
    - Access: Public
    - Parameters: Product ID in `{productId}`
    - Controller: `ProductVariantController@index`
    - Description: Lists every size/color variant for a product.

20. `POST /api/products/{productId}/variants`
    - Access: Admin
    - Parameters: Product ID in `{productId}`; `size`, `color`, `stock` required
    - Controller: `ProductVariantController@store`
    - Description: Creates a size/color variant.

21. `PUT /api/products/{productId}/variants/{variantId}`
    - Access: Admin
    - Parameters: Product ID and variant ID; `size`, `color`, `stock` required
    - Controller: `ProductVariantController@update`
    - Description: Updates a variant and prevents duplicate size/color combinations.

22. `DELETE /api/products/{productId}/variants/{variantId}`
    - Access: Admin
    - Parameters: Product ID and variant ID
    - Controller: `ProductVariantController@destroy`
    - Description: Deletes a variant unless it is used in a cart or order.

## Customer Dashboard

23. `GET /api/customer/dashboard`
    - Access: Customer
    - Parameters: None
    - Controller: `Customer\DashboardController@index`
    - Description: Returns the customer dashboard welcome response.

## Cart

24. `GET /api/cart`
    - Access: Customer
    - Parameters: None
    - Controller: `CartController@index`
    - Description: Returns the cart, items, variants, products, and formatted subtotal.

25. `POST /api/cart/items`
    - Access: Customer
    - Parameters: `product_variant_id` required; `quantity` required, integer minimum 1
    - Controller: `CartController@store`
    - Description: Adds a variant or increases an existing cart item quantity.

26. `PUT /api/cart/items/{id}`
    - Access: Customer
    - Parameters: Cart item ID in `{id}`; `quantity` required, integer minimum 1
    - Controller: `CartController@update`
    - Description: Updates a cart item after active-product and stock validation.

27. `DELETE /api/cart/items/{id}`
    - Access: Customer
    - Parameters: Cart item ID in `{id}`
    - Controller: `CartController@destroy`
    - Description: Removes one item from the customer's cart.

28. `DELETE /api/cart`
    - Access: Customer
    - Parameters: None
    - Controller: `CartController@clear`
    - Description: Removes all items from the customer's cart.

## Addresses

29. `GET /api/addresses`
    - Access: Customer
    - Parameters: None
    - Controller: `AddressController@index`
    - Description: Lists the customer's addresses newest first.

30. `POST /api/addresses`
    - Access: Customer
    - Parameters: `recipient_name`, `phone`, `address_line`, `city` required; `province`, `postal_code`, `is_default` optional
    - Controller: `AddressController@store`
    - Description: Creates an address. The first address is automatically default.

31. `GET /api/addresses/{id}`
    - Access: Customer
    - Parameters: Address ID in `{id}`
    - Controller: `AddressController@show`
    - Description: Returns one address owned by the customer.

32. `PUT /api/addresses/{id}`
    - Access: Customer
    - Parameters: Address ID in `{id}`; recipient, phone, address, and city fields required
    - Controller: `AddressController@update`
    - Description: Updates an address owned by the customer.

33. `DELETE /api/addresses/{id}`
    - Access: Customer
    - Parameters: Address ID in `{id}`
    - Controller: `AddressController@destroy`
    - Description: Deletes an address and assigns a remaining address as default if required.

34. `PATCH /api/addresses/{id}/default`
    - Access: Customer
    - Parameters: Address ID in `{id}`
    - Controller: `AddressController@setDefault`
    - Description: Marks one address as default and clears other default addresses.

## Checkout and Orders

35. `POST /api/checkout`
    - Access: Customer
    - Parameters: `address_id` required and owned by the authenticated customer
    - Controller: `CheckoutController@store`
    - Description: Creates a COD pending order, reduces stock, and clears the cart.

36. `GET /api/orders`
    - Access: Customer
    - Parameters: None
    - Controller: `OrderController@index`
    - Description: Lists the customer's orders with items, 10 per page.

37. `GET /api/orders/{id}`
    - Access: Customer
    - Parameters: Order ID in `{id}`
    - Controller: `OrderController@show`
    - Description: Returns one customer order and its items.

## Admin Dashboard

38. `GET /api/admin/dashboard`
    - Access: Admin
    - Parameters: None
    - Controller: `Admin\DashboardController@index`
    - Description: Returns the admin dashboard welcome response.

## Admin Orders

39. `GET /api/admin/orders`
    - Access: Admin
    - Parameters: None
    - Controller: `AdminOrderController@index`
    - Description: Lists all orders with customers and items, 10 per page.

40. `GET /api/admin/orders/{id}`
    - Access: Admin
    - Parameters: Order ID in `{id}`
    - Controller: `AdminOrderController@show`
    - Description: Returns one order with customer and item details.

41. `PATCH /api/admin/orders/{id}/status`
    - Access: Admin
    - Parameters: Order ID in `{id}`; `status` required
    - Controller: `AdminOrderController@updateStatus`
    - Description: Updates an order using allowed status transitions and restores stock when cancelled.
    - Allowed values: `confirmed`, `processing`, `shipped`, `delivered`, `cancelled`

42. `PATCH /api/admin/orders/{id}/payment-status`
    - Access: Admin
    - Parameters: Order ID in `{id}`; `payment_status=paid` required
    - Controller: `AdminOrderController@updatePaymentStatus`
    - Description: Marks a delivered COD order as paid.

## Order Status Rules

1. `pending` can change to `confirmed` or `cancelled`.
2. `confirmed` can change to `processing` or `cancelled`.
3. `processing` can change to `shipped` or `cancelled`.
4. `shipped` can change to `delivered`.
5. `delivered` and `cancelled` cannot change again.
6. COD payment status can become `paid` only after the order is `delivered`.
