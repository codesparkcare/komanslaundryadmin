<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // CORS Headers for Flutter App (Web, iOS, Android, Desktop)
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
            exit(0);
        }


        $this->load->database();
        if (!$this->db->table_exists('admin_users')) {
            $sql = @file_get_contents(FCPATH . 'laundry_db.sql');
            if ($sql) {
                $queries = array_filter(array_map('trim', explode(';', $sql)));
                foreach ($queries as $query) {
                    if (!empty($query) && strpos($query, 'SET FOREIGN_KEY_CHECKS') !== 0) {
                        @$this->db->query($query);
                    }
                }
            }
        }

        $this->load->model('Category_model');
        $this->load->model('Product_model');
        $this->load->model('Coupon_model');
        $this->load->model('Slider_model');
        $this->load->model('Order_model');
        $this->load->model('Customer_model');
        $this->load->model('Settings_model');
    }


    private function _response($data, $status_code = 200) {
        http_response_code($status_code);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;
    }

    private function _get_post_json() {
        $raw = file_get_contents('php://input');
        $json = json_decode($raw, true);
        return is_array($json) ? $json : $_POST;
    }

    // 1. App & SMTP & Payment Settings
    public function settings() {
        $app = $this->Settings_model->get_app_settings();
        $smtp = $this->Settings_model->get_smtp_settings();

        $this->_response([
            'status' => true,
            'message' => 'Settings retrieved successfully',
            'data' => [
                'appName' => $app['app_name'],
                'currencySymbol' => $app['currency_symbol'],
                'taxRate' => (float)$app['tax_rate'],
                'standardDeliveryFee' => (float)$app['standard_delivery_fee'],
                'expressDeliveryFee' => (float)$app['express_delivery_fee'],
                'minOrderForFreeDelivery' => (float)$app['min_order_free_delivery'],
                'timeSlots' => json_decode($app['time_slots'], true),
                'enableCod' => (bool)($app['enable_cod'] ?? true),
                'enableOnlinePayment' => (bool)($app['enable_online_payment'] ?? true),
                'enableRazorpay' => (bool)($app['enable_razorpay'] ?? true),
                'razorpayKeyId' => $app['razorpay_key_id'] ?? 'rzp_test_laundry123',
                'emailNotificationsEnabled' => (bool)$smtp['enable_email'],
                'smtpHost' => $smtp['host'],
                'smtpPort' => (int)$smtp['port'],
                'senderEmail' => $smtp['sender_email'],
                'senderName' => $smtp['sender_name'],
            ]
        ]);
    }


    // 2. Home Sliders
    public function sliders() {
        $sliders = $this->Slider_model->get_all_sliders(true);
        $result = array_map(function($s) {
            return [
                'id' => (string)$s['id'],
                'title' => $s['title'],
                'subtitle' => $s['subtitle'],
                'code' => $s['promo_code'],
                'bgGradient' => $s['bg_theme'],
                'image' => $s['image_url'],
            ];
        }, $sliders);

        $this->_response([
            'status' => true,
            'data' => $result
        ]);
    }

    // 3. Categories
    public function categories() {
        $categories = $this->Category_model->get_all_categories(true);
        $result = array_map(function($c) {
            return [
                'id' => $c['id'],
                'title' => $c['title'],
                'icon' => $c['icon'],
                'imageUrl' => $c['image_url'],
                'description' => $c['description'],
                'itemCount' => (int)$c['item_count'],
                'isActive' => (bool)$c['is_active'],
            ];
        }, $categories);

        $this->_response([
            'status' => true,
            'data' => $result
        ]);
    }

    // 4. Products / Services
    public function products() {
        $cat_id = $this->input->get('category_id', true);
        $search = $this->input->get('search', true);

        $products = $this->Product_model->get_all_products($cat_id, $search, true);
        $result = array_map(function($p) {
            return [
                'id' => $p['id'],
                'title' => $p['title'],
                'categoryId' => $p['category_id'],
                'categoryTitle' => $p['category_title'],
                'imageUrl' => $p['image_url'],
                'washFoldPrice' => (float)$p['wash_fold_price'],
                'washIronPrice' => (float)$p['wash_iron_price'],
                'steamIronPrice' => (float)$p['steam_iron_price'],
                'dryCleanPrice' => (float)$p['dry_clean_price'],
                'description' => $p['description'],
                'isPopular' => (bool)$p['is_popular'],
                'isActive' => (bool)$p['is_active'],
            ];
        }, $products);

        $this->_response([
            'status' => true,
            'data' => $result
        ]);
    }

    // 5. Coupons
    public function coupons() {
        $coupons = $this->Coupon_model->get_all_coupons(true);
        $result = array_map(function($c) {
            return [
                'id' => $c['id'],
                'code' => $c['code'],
                'title' => $c['title'],
                'description' => $c['description'],
                'discountValue' => (float)$c['discount_value'],
                'isPercentage' => (bool)$c['is_percentage'],
                'minOrderValue' => (float)$c['min_order_value'],
                'maxDiscountAmount' => (float)$c['max_discount_amount'],
                'isFirstOrderOnly' => (bool)$c['is_first_order_only'],
                'expiryDate' => $c['expiry_date'],
                'isActive' => (bool)$c['is_active'],
            ];
        }, $coupons);

        $this->_response([
            'status' => true,
            'data' => $result
        ]);
    }

    // 6. Validate Coupon
    public function validate_coupon() {
        $input = $this->_get_post_json();
        $code = trim($input['code'] ?? '');
        $subtotal = (float)($input['subtotal'] ?? 0);
        $isFirstOrder = (bool)($input['isFirstOrder'] ?? false);

        $coupon = $this->Coupon_model->get_coupon_by_code($code);
        if (!$coupon) {
            $this->_response(['status' => false, 'message' => 'Invalid coupon code.'], 400);
        }

        if ($coupon['is_first_order_only'] && !$isFirstOrder) {
            $this->_response(['status' => false, 'message' => 'This promo code is valid for first-time orders only.'], 400);
        }

        if ($subtotal < $coupon['min_order_value']) {
            $this->_response(['status' => false, 'message' => "Minimum order amount of \${$coupon['min_order_value']} required."], 400);
        }

        if (strtotime($coupon['expiry_date']) < strtotime(date('Y-m-d'))) {
            $this->_response(['status' => false, 'message' => 'This coupon has expired.'], 400);
        }

        $this->_response([
            'status' => true,
            'message' => 'Coupon code applied!',
            'data' => [
                'id' => $coupon['id'],
                'code' => $coupon['code'],
                'title' => $coupon['title'],
                'discountValue' => (float)$coupon['discount_value'],
                'isPercentage' => (bool)$coupon['is_percentage'],
                'maxDiscountAmount' => (float)$coupon['max_discount_amount'],
            ]
        ]);
    }

    // 7. Customer Auth - Send OTP
    public function send_otp() {
        $input = $this->_get_post_json();
        $phone = trim($input['phone'] ?? '');

        if (empty($phone)) {
            $this->_response(['status' => false, 'message' => 'Phone number is required.'], 400);
        }

        $this->_response([
            'status' => true,
            'message' => 'OTP sent successfully.',
            'verificationId' => '123456'
        ]);
    }

    // 8. Customer Auth - Verify OTP
    public function verify_otp() {
        $input = $this->_get_post_json();
        $phone = trim($input['phone'] ?? '');
        $otp = trim($input['otp'] ?? '');
        $name = trim($input['name'] ?? 'Alex Morgan');
        $email = trim($input['email'] ?? 'alex.morgan@example.com');

        if ($otp === '123456' || strlen($otp) === 6) {
            $customer = $this->Customer_model->get_or_create_customer($phone, $name, $email);
            $this->_response([
                'status' => true,
                'message' => 'Authentication successful.',
                'user' => [
                    'id' => (int)$customer['id'],
                    'name' => $customer['name'],
                    'email' => $customer['email'],
                    'phone' => $customer['phone'],
                ]
            ]);
        } else {
            $this->_response(['status' => false, 'message' => 'Invalid OTP code entered.'], 400);
        }
    }

    // 9. Update Profile
    public function update_profile() {
        $input = $this->_get_post_json();
        $phone = trim($input['phone'] ?? '');
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');

        $customer = $this->Customer_model->get_or_create_customer($phone, $name, $email);
        $this->_response([
            'status' => true,
            'message' => 'Profile updated successfully.',
            'user' => $customer
        ]);
    }

    // 10. Place Order
    public function place_order() {
        $input = $this->_get_post_json();

        if (empty($input['items']) || !is_array($input['items'])) {
            $this->_response(['status' => false, 'message' => 'Order cart cannot be empty.'], 400);
        }

        $order_id = 'FF' . (100000 + rand(100, 999));
        $order_data = [
            'id' => $order_id,
            'customer_name' => $input['customerName'] ?? 'Guest User',
            'customer_phone' => $input['customerPhone'] ?? '+1 555-0199',
            'customer_email' => $input['customerEmail'] ?? 'customer@example.com',
            'subtotal' => (float)($input['subtotal'] ?? 0),
            'discount' => (float)($input['discount'] ?? 0),
            'tax' => (float)($input['tax'] ?? 0),
            'delivery_fee' => (float)($input['deliveryFee'] ?? 0),
            'total_amount' => (float)($input['totalAmount'] ?? 0),
            'status' => 'orderPlaced',
            'payment_status' => $input['paymentStatus'] ?? ($input['paymentMethod'] === 'Razorpay Online' ? 'paid' : 'unpaid'),
            'transaction_id' => $input['transactionId'] ?? null,
            'pickup_date' => date('Y-m-d', strtotime($input['pickupDate'] ?? 'now')),
            'pickup_time_slot' => $input['pickupTimeSlot'] ?? '08:00 AM - 10:00 AM',
            'delivery_date' => date('Y-m-d', strtotime($input['deliveryDate'] ?? '+2 days')),
            'delivery_time_slot' => $input['deliveryTimeSlot'] ?? '04:00 PM - 06:00 PM',
            'address_json' => json_encode($input['address'] ?? []),
            'payment_method' => $input['paymentMethod'] ?? 'Cash on Delivery',
            'applied_coupon_code' => $input['appliedCouponCode'] ?? null,
            'instructions' => $input['instructions'] ?? null,
            'created_at' => date('Y-m-d H:i:s')
        ];


        $items_data = [];
        foreach ($input['items'] as $item) {
            $items_data[] = [
                'product_id' => $item['productId'] ?? ($item['id'] ?? 'p1'),
                'product_name' => $item['productName'] ?? ($item['title'] ?? 'Laundry Service Item'),
                'service_type' => $item['serviceType'] ?? 'washIron',
                'unit_price' => (float)($item['unitPrice'] ?? $item['price'] ?? 0),
                'quantity' => (int)($item['quantity'] ?? 1),
                'total_price' => (float)($item['totalPrice'] ?? 0),
            ];
        }

        $created_order = $this->Order_model->create_order($order_data, $items_data);

        // Auto-register customer profile if phone exists
        if (!empty($order_data['customer_phone'])) {
            $this->Customer_model->get_or_create_customer(
                $order_data['customer_phone'],
                $order_data['customer_name'],
                $order_data['customer_email']
            );
        }

        // Dispatch Email if SMTP enabled
        $smtp = $this->Settings_model->get_smtp_settings();
        if (!empty($smtp['enable_email']) && !empty($order_data['customer_email'])) {
            $subject = "Order Confirmation #{$order_id} - Komans Laundry";
            $body = "Hello {$order_data['customer_name']},\n\nThank you for placing order #{$order_id}!\n\nTotal Amount: \${$order_data['total_amount']}\nPickup: {$order_data['pickup_date']} ({$order_data['pickup_time_slot']})\nDelivery: {$order_data['delivery_date']} ({$order_data['delivery_time_slot']})\n\nBest regards,\nKomans Laundry";
            $headers = "From: {$smtp['sender_name']} <{$smtp['sender_email']}>\r\nReply-To: {$smtp['sender_email']}\r\nX-Mailer: PHP/" . phpversion();
            @mail($order_data['customer_email'], $subject, $body, $headers);
        }

        $this->_response([
            'status' => true,
            'message' => 'Order placed successfully!',
            'data' => $created_order
        ]);
    }

    // 11. Fetch User Orders
    public function user_orders() {
        $email = $this->input->get('email', true);
        $phone = $this->input->get('phone', true);

        $orders = $this->Order_model->get_all_orders(null, $email, $phone);
        $this->_response([
            'status' => true,
            'data' => $orders
        ]);
    }

    // 12. Single Order Detail
    public function order_detail($id) {
        $order = $this->Order_model->get_order($id);
        if ($order) {
            $this->_response([
                'status' => true,
                'data' => $order
            ]);
        } else {
            $this->_response(['status' => false, 'message' => 'Order not found.'], 404);
        }
    }
}
