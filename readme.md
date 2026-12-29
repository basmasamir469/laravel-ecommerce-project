### Single Responsibility Principle (SRP)

- `CartController` handles request validation and HTTP responses. Cart operations such as adding products, changing quantities, removing items, clearing the cart, and calculating cart details are handled by `cartService`.
- Payment workflow logic is handled by `PaymentService`; `PaymentController` delegates payment actions and returns the corresponding HTTP response.
- Customer order status actions and admin order status actions are separated into `OrderStatusService` and `AdminOrderStatusService`.
- Notification content is built by `NotificationMessageBuilder`, while `emailNotification` sends the built message.

### Dependency Inversion Principle (DIP)

- `PaymentService` depends on the `PaymentGateway` interface. `IndipayPaymentGateway` provides the current PayU integration, and `AppServiceProvider` binds the interface to that implementation.
- Payment and order status services use the `Notification` interface to send messages instead of calling Laravel Mail directly.

### Open/Closed Principle (OCP)

- The payment gateway integration can be replaced by binding `PaymentGateway` to another implementation without changing `PaymentService`.

### Notification Message Types

`NotificationMessageBuilder` contains the content for order confirmation, payment success or failure, customer cancellation, shipping, delivery, and admin cancellation. Services select the message by passing its type through the `Notification` interface.

### Repository Separation

- `OrderRepository` handles order lookup, creation, and updates used by order status services.
- `TransactionRepository` handles saving payment transactions.

### Payment Method Values

`App\Enums\PaymentMethod` centralizes the `Online` and `COD` values and is used by checkout validation and payment flow checks. It uses class constants to remain compatible with the PHP versions declared by this project.

The controller directory and route references were also renamed from `Product_Ordering_Controller` to `ProductOrdering` for consistent naming.

<!-- <p align="left"><img src="https://rahulvijayam.com/wp-content/uploads/2021/11/1-2-1024x576.jpg" alt="Laravel Ecommerce Project " width="500"></p>

 

## Laravel Ecommerce Project with Complete Source Code

The Laravel Ecommerce Project with Complete Source Code is a PHP-based web application, For a detailed features, and functionalities of the Laravel Ecommerce Project, please visit my blog 👇 <br>
🌐 http://rahulvijayam.com/laravel-ecommerce-project-complete-source-code

## Features
- User Dashboard
- Admin Dashboard
- Mobile-Friendly Website
- 3 Step Booking Process
- Order Tracking
- Email Notifications
- Subscriber Form
- A product search form
- Payment Gateway(PayU) Integrated
- Shopping Cart in a Responsive Layout
- Pre-Defined Content with High-Resolution Photos
- Search engine optimization (SEO) for Products
- Recommendations and related products in our categories

## Requirements 
-   Laravel <=5.8
-   PHP <= 7.1.3
-   Composer Version 2 
## Installation Steps 

1.  <code> composer create-project rahulvijayam/ecommerce </code>
2. Create database for  your project with the name as <code>gainaloe</code>
3. Now Run <code>php artisan migrate</code> command for creating all the tables 
4. Add your email credentials in <code>.env</code> file
5. Add PayuMoney <code>merchant key and salt</code> on <code> config/indipay.php</code> file at line number 30 and 31
6. Start yor project using <code>php artisan serve</code>

## Generate Sample Data ( Optional)
1. Remove tables(products, users) from the  database.
2. Run two files present in this link https://github.com/RahulVijayam/ecommerce/tree/master/public/sql on your database
3. Finished, Now Check it in your browser using http://127.0.0.1:8000

### Dashboard Details
- Admin : http://127.0.0.1:8000/admin-dash
    -   Login Id : rahulvijayanagaram@gmail.com
    -   Password : 111111111
- User  : http://127.0.0.1:8000/dashboard 
 
### Watch Video
 [![Everything Is AWESOME](https://user-images.githubusercontent.com/36434065/141663839-bb06d652-1be7-4124-b3ba-76e6354bf456.png)](https://www.youtube.com/watch?v=TRr5OQ3YVIE "Watch Video")

## Security Vulnerabilities

If you discover a security vulnerability within project, please send an e-mail to me via [contact@rahulvijayam.com](mailto:contact@rahulvijayam.com). All security vulnerabilities will be promptly addressed.

## License

The project developed using laravel framework is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT). -->

