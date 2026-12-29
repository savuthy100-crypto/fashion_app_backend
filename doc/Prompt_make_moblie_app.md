# Prompt: Build a Flutter Mobile App for the Fashion API

Build a complete Flutter mobile application that consumes the Laravel Fashion API in this repository.

## 1. Objective

Create a production-quality Flutter app for:

- Customer registration and login
- Browsing categories and products
- Selecting product variants
- Managing a shopping cart
- Managing delivery addresses
- COD checkout
- Viewing order history and order details
- Admin dashboard and order management

The app must use the real API documented in this repository. Do not invent endpoints or replace API behavior with mock data.

## 2. Source Files to Read

Before coding, read and use these files as the API contract:

- `routes/api.php`
- `doc/route_api.md`
- `doc/database_design.md`
- `app/Http/Controllers/Api/**/*.php`
- `app/Models/*.php`

If the implementation differs from `doc/route_api.md`, follow the actual Laravel controller and route implementation.

## 3. Project Location and Setup

Create the Flutter project as a sibling directory of this backend repository, for example:

```text
E:\Mobile App\Fashion_app\fashion_app_mobile
```

Use the stable Flutter SDK and a well-supported null-safe dependency set. Use one clear state-management architecture throughout the app, preferably Riverpod or BLoC. Use clear feature-based folder structure, dependency injection, and separate API/data/domain/presentation layers where practical.

Do not modify the Laravel backend unless an actual API incompatibility is confirmed. If a backend change appears necessary, stop and report the issue and proposed fix instead of silently changing API behavior.

## 4. API Configuration

Use a configurable API base URL:

```text
http://localhost:8000/api
```

Use `dart-define` or environment configuration so the URL can be changed without editing source code, for example:

```bash
flutter run --dart-define=API_BASE_URL=http://10.0.2.2:8000/api
```

For a physical device, the API base URL must use the computer's reachable LAN IP address, not `localhost`.

Configure Android for local HTTP access only if required by the selected environment:

- Android emulator: `http://10.0.2.2:8000/api`
- Physical Android device: `http://<LAN-IP>:8000/api`

Every request must use:

```http
Accept: application/json
Content-Type: application/json
```

Protected requests must include:

```http
Authorization: Bearer <token>
```

## 5. Authentication and Session

Implement:

- Registration:
  - `POST /api/register`
  - Fields: `name`, `email`, `password`, `password_confirmation`
  - Registration creates a customer account
- Login:
  - `POST /api/login`
  - Fields: `email`, `password`
- Current user:
  - `GET /api/me`
- Logout:
  - `POST /api/logout`

Store the Sanctum token securely using platform secure storage, and remove it on logout or a valid authentication failure.

On app startup:

1. Restore the token.
2. Call `/api/me` when a token exists.
3. Route customers to the customer area.
4. Route admins to the admin area.
5. Route unauthenticated users to login.

Do not cache sensitive account data instead of validating the session.

## 6. Public Shopping Features

### Categories

Use:

- `GET /api/categories`
- `GET /api/categories/{category}`
- `GET /api/categories/{id}/products`

Implement pagination, loading, empty, error, and retry states.

### Products

Use:

- `GET /api/products`
- `GET /api/products/{product}`
- `GET /api/products/{productId}/variants`

Build:

- Product list
- Category product list
- Product detail
- Variant selection for size and color
- Stock-aware add-to-cart behavior
- Product image loading with fallback placeholders

The API exposes product `image_url` and variant `stock`. Never allow quantity to exceed the selected variant's stock.

## 7. Customer Features

### Customer Dashboard

Use `GET /api/customer/dashboard`.

Create a customer dashboard or home shell with navigation to shopping, cart, addresses, and orders.

### Cart

Use:

- `GET /api/cart`
- `POST /api/cart/items`
- `PUT /api/cart/items/{id}`
- `DELETE /api/cart/items/{id}`
- `DELETE /api/cart`

Display cart items, quantity controls, item price, subtotal, stock limits, empty state, and clear-cart confirmation.

The POST body is:

```json
{
  "product_variant_id": 1,
  "quantity": 1
}
```

The PUT body is:

```json
{
  "quantity": 2
}
```

Handle 422 stock/unavailable responses and show the API message to the user.

### Addresses

Use:

- `GET /api/addresses`
- `POST /api/addresses`
- `GET /api/addresses/{id}`
- `PUT /api/addresses/{id}`
- `DELETE /api/addresses/{id}`
- `PATCH /api/addresses/{id}/default`

Address fields are:

- `recipient_name`
- `phone`
- `address_line`
- `city`
- `province`
- `postal_code`
- `is_default`

Implement list, create, edit, delete, and set-default flows.

The first address should be automatically selected as default if no default exists. Show a confirmation before deleting an address.

### Checkout and Orders

Use:

- `POST /api/checkout`
- `GET /api/orders`
- `GET /api/orders/{id}`

Checkout is COD only and requires:

```json
{
  "address_id": 1
}
```

Build an address-selection checkout screen, order review, confirm action, loading state, success result, and navigation to order details.

Implement order history with pagination if the API returns Laravel pagination and order-detail views with item snapshots, status, payment status, and COD information.

## 8. Admin Features

The app must include an admin area and role-based routing.

Use:

- `GET /api/admin/dashboard`
- `GET /api/admin/orders`
- `GET /api/admin/orders/{id}`
- `PATCH /api/admin/orders/{id}/status`
- `PATCH /api/admin/orders/{id}/payment-status`

Implement:

- Admin dashboard
- Admin order list with pagination
- Admin order detail
- Valid order-status transitions
- COD payment status update only for delivered orders

Do not offer invalid status transitions. The API allows:

1. `pending -> confirmed`
2. `pending -> cancelled`
3. `confirmed -> processing`
4. `confirmed -> cancelled`
5. `processing -> shipped`
6. `processing -> cancelled`
7. `shipped -> delivered`

`delivered` and `cancelled` are terminal states.

Admin APIs are protected by the `admin` role. A customer must never be shown admin navigation or be allowed to call admin features from the UI.

Optional role-relevant feature:

- Admin category, product, and variant management using the remaining admin endpoints in `routes/api.php`

This optional feature is not required to complete the initial customer/admin order flow, but should be implemented if time permits and all CRUD validation and stock rules are fully respected.

## 9. UI and UX Requirements

Create a polished, responsive, consistent fashion shopping UI:

- Material 3 design
- Light theme; dark theme is a bonus
- Responsive layouts for phones and tablets
- Reusable app bar, cards, buttons, loading indicators, empty states, and error widgets
- Client-side form validation
- API validation-error display field by field
- Safe handling of 401, 403, 404, 422, 429, and network errors
- Retry and refresh support
- Pull-to-refresh for appropriate lists
- Pagination or infinite scrolling
- Image caching
- No overflow or broken layouts in common portrait and landscape sizes
- Accessible labels and sufficient touch targets
- Keyboard-aware form screens
- Confirm destructive actions

Use localized, user-friendly status text; do not expose raw JSON or stack traces.

## 10. Technical Requirements

Implement:

- A typed HTTP client, preferably Dio
- Central API constants and route helpers
- Typed request and response models
- JSON serialization using `json_serializable` or equivalent
- Secure bearer token storage
- An authentication/HTTP interceptor
- Central error parser
- Loading and error state management
- Form validation
- Image caching
- Route guards for authenticated and role-specific areas
- Deep-link-ready or named routing, preferably `go_router`
- Unit/widget tests for critical behavior
- Offline-safe handling of network failures

No hard-coded bearer tokens.

## 11. API Error Handling

Parse Laravel JSON responses and validation errors. Typical validation responses contain `errors` keyed by field.

Show:

- 401: session expired or invalid credentials
- 403: role or authorization failure
- 404: resource not found
- 422: validation, stock, or business rule failure
- 429: too many login/register attempts
- Network timeout/no connection: clear retry state

On 401 for a protected request:

- Clear the local token
- Clear authenticated state
- Navigate to login

Do not clear the session for public API failures or ordinary 422 business-rule errors.

## 12. Security and Quality

- Never store passwords or plaintext tokens in ordinary preferences.
- Never log bearer tokens or passwords.
- Never trust the role value in the UI alone; also enforce API/route guards.
- Do not expose admin controls to customers.
- Use HTTPS-compatible API configuration for production.
- Keep dependencies and generated files out of version control as appropriate.
- Add no secrets to the repository.

## 13. Delivery

Work from the repository root and deliver:

1. A runnable Flutter project in `fashion_app_mobile`.
2. A short setup section in `fashion_app_mobile/README.md`:
   - Flutter version used
   - Dependencies
   - Base URL configuration
   - Emulator and physical-device instructions
   - How to start Laravel
   - How to run Flutter
   - Demo customer/admin credentials if available
3. Feature or integration tests for critical flows.
4. A final summary of implemented and unimplemented features.

Before finalizing, run:

```bash
flutter pub get
dart format .
flutter analyze
flutter test
flutter run
```

Fix all analyzer errors and test failures introduced by the implementation. If a device/emulator is unavailable, report exactly what could not be run.

## 14. Acceptance Checklist

The implementation is complete only when all of the following are verified:

- [ ] App starts and shows the correct authenticated or unauthenticated route
- [ ] Registration and login work with the Laravel Sanctum token
- [ ] Token is restored after app restart
- [ ] Logout revokes the token and clears local state
- [ ] Customer and admin roles navigate to separate areas
- [ ] Public category and product screens load real API data
- [ ] Product variants and stock are reflected in the UI
- [ ] Cart add/update/delete/clear flows work
- [ ] Address create/edit/delete/set-default flows work
- [ ] Checkout creates a COD order and clears the cart
- [ ] Customer order list/detail work
- [ ] Admin order list/detail work
- [ ] Invalid order-status transitions are blocked
- [ ] Delivered COD order can be marked paid
- [ ] Cancellation and stock behavior are handled consistently
- [ ] Validation and network errors are readable and recoverable
- [ ] Flutter analyze and tests pass