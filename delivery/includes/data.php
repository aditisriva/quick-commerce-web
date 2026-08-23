<?php
$deliveryOrders = [
    [
        'id' => 'QC10241',
        'customer' => 'Rahul Sharma',
        'phone' => '+91 98765 43210',
        'address' => 'B-204, Green Valley Apartments, Sector 18, Noida',
        'items' => 4,
        'amount' => 825,
        'distance' => '2.4 km',
        'eta' => '12 mins',
        'status' => 'NEW',
        'time' => '08:45 AM',
        'payment' => 'UPI',
        'badgeClass' => 'status-new'
    ],
    [
        'id' => 'QC10242',
        'customer' => 'Priya Singh',
        'phone' => '+91 98212 30210',
        'address' => 'G-18, Lotus Homes, Sector 62, Noida',
        'items' => 3,
        'amount' => 640,
        'distance' => '1.8 km',
        'eta' => '18 mins',
        'status' => 'ACCEPTED',
        'time' => '09:25 AM',
        'payment' => 'Cash on Delivery',
        'badgeClass' => 'status-accepted'
    ],
    [
        'id' => 'QC10243',
        'customer' => 'Ananya Verma',
        'phone' => '+91 98123 20580',
        'address' => 'Flat 402, Horizon Residency, Greater Noida',
        'items' => 5,
        'amount' => 1180,
        'distance' => '4.1 km',
        'eta' => '22 mins',
        'status' => 'PICKED_UP',
        'time' => '10:10 AM',
        'payment' => 'Card',
        'badgeClass' => 'status-picked'
    ],
    [
        'id' => 'QC10244',
        'customer' => 'Rohit Kumar',
        'phone' => '+91 98771 12874',
        'address' => 'House 18, Sector 15, Ghaziabad',
        'items' => 2,
        'amount' => 495,
        'distance' => '2.9 km',
        'eta' => '16 mins',
        'status' => 'OUT_FOR_DELIVERY',
        'time' => '11:05 AM',
        'payment' => 'UPI',
        'badgeClass' => 'status-out'
    ],
    [
        'id' => 'QC10245',
        'customer' => 'Neha Kapoor',
        'phone' => '+91 98171 88220',
        'address' => 'C-31, Sukhdev Vihar, Delhi',
        'items' => 6,
        'amount' => 1540,
        'distance' => '5.7 km',
        'eta' => '28 mins',
        'status' => 'DELIVERED',
        'time' => 'Yesterday',
        'payment' => 'Cash on Delivery',
        'badgeClass' => 'status-delivered'
    ],
    [
        'id' => 'QC10246',
        'customer' => 'Aman Gupta',
        'phone' => '+91 98989 77880',
        'address' => '12, Ashok Vihar, Delhi',
        'items' => 2,
        'amount' => 390,
        'distance' => '3.6 km',
        'eta' => '19 mins',
        'status' => 'CANCELLED',
        'time' => 'Yesterday',
        'payment' => 'Card',
        'badgeClass' => 'status-cancelled'
    ]
];

$deliveryDashboardCards = [
    ['label' => "Today's Deliveries", 'value' => '18', 'class' => 'primary'],
    ['label' => 'Completed', 'value' => '12', 'class' => 'success'],
    ['label' => 'Pending', 'value' => '5', 'class' => 'warning'],
    ['label' => 'Cancelled', 'value' => '1', 'class' => 'danger']
];

$earningsSummary = [
    ['label' => "Today's Earnings", 'value' => '₹1,520', 'class' => 'primary'],
    ['label' => 'This Week', 'value' => '₹8,420', 'class' => 'success'],
    ['label' => 'This Month', 'value' => '₹26,800', 'class' => 'warning'],
    ['label' => 'Total Earnings', 'value' => '₹92,400', 'class' => 'info']
];

$notifications = [
    ['title' => 'New order assigned', 'desc' => 'Order QC10241 is nearby and ready for pickup.', 'time' => '2 min ago', 'read' => false, 'type' => 'new-order'],
    ['title' => 'Delivery reminder', 'desc' => 'Please confirm pickup for QC10242 before 9:50 AM.', 'time' => '18 min ago', 'read' => false, 'type' => 'reminder'],
    ['title' => 'Bonus unlocked', 'desc' => 'You earned a ₹120 delivery bonus for 5 successful deliveries.', 'time' => '1 hour ago', 'read' => true, 'type' => 'bonus'],
    ['title' => 'Payment received', 'desc' => 'Payment for QC10239 has been credited to your wallet.', 'time' => 'Yesterday', 'read' => true, 'type' => 'payment']
];

$helpFaqs = [
    'How do I accept an order?' => 'Open the Orders page, review the rider details, and tap Accept Order on the new assignment.',
    'How do I update delivery status?' => 'Use the order details screen and choose the appropriate next step from the action buttons.',
    'What if the customer is unavailable?' => 'Call the customer or leave a delivery note. You can reschedule from the order details view.',
    'What if an item is missing?' => 'Report the issue using the support form and notify the customer before proceeding.',
    'How are earnings calculated?' => 'Base earnings, distance bonus, and delivery performance bonus are included in each payout cycle.',
    'How do I report an issue?' => 'Use the Help & Support menu and submit a ticket with the order ID and description.'
];

$serviceIssues = [
    'Order related issue',
    'Customer unreachable',
    'Missing item',
    'Wrong address',
    'Payment problem',
    'App issue'
];

$profileData = [
    'name' => 'Rahul Sharma',
    'email' => 'rahul.delivery@quickcart.in',
    'phone' => '+91 98765 43210',
    'employee_id' => 'DC-2048',
    'join_date' => '12 Jan 2025',
    'vehicle_type' => 'Bike',
    'vehicle_number' => 'DL 8S 4182',
    'license_number' => 'DL-20240068',
    'rating' => '4.8',
    'deliveries' => '2,480',
    'status' => 'Online',
    'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80'
];

$deliveryHistory = [
    ['id'=>'QC10230','customer'=>'Priya Singh','date'=>'23 Aug 2026','time'=>'2:15 PM','amount'=>'₹620','status'=>'DELIVERED','earning'=>'₹95'],
    ['id'=>'QC10217','customer'=>'Ananya Verma','date'=>'22 Aug 2026','time'=>'5:40 PM','amount'=>'₹780','status'=>'DELIVERED','earning'=>'₹118'],
    ['id'=>'QC10208','customer'=>'Rohit Kumar','date'=>'21 Aug 2026','time'=>'11:30 AM','amount'=>'₹420','status'=>'CANCELLED','earning'=>'₹0'],
    ['id'=>'QC10196','customer'=>'Neha Kapoor','date'=>'20 Aug 2026','time'=>'6:20 PM','amount'=>'₹950','status'=>'DELIVERED','earning'=>'₹128']
];

$pickupItems = [
    ['name' => 'Amul Taaza Milk 1L', 'qty' => 2, 'checked' => true],
    ['name' => 'Britannia Bread', 'qty' => 1, 'checked' => true],
    ['name' => 'Aashirvaad Atta 5kg', 'qty' => 1, 'checked' => false],
    ['name' => 'Maggi 2-Minute Noodles', 'qty' => 3, 'checked' => false],
    ['name' => 'Lay\'s Classic Salted Chips', 'qty' => 2, 'checked' => true]
];

$currentPage = basename($_SERVER['PHP_SELF'] ?? 'dashboard.php');
$deliveryNav = [
    ['label' => 'Dashboard', 'link' => 'dashboard.php', 'icon' => 'bi-grid-1x2'],
    ['label' => 'Orders', 'link' => 'orders.php', 'icon' => 'bi-bag-check'],
    ['label' => 'Active Delivery', 'link' => 'active-delivery.php', 'icon' => 'bi-geo-alt'],
    ['label' => 'History', 'link' => 'history.php', 'icon' => 'bi-clock-history'],
    ['label' => 'Earnings', 'link' => 'earnings.php', 'icon' => 'bi-currency-rupee'],
    ['label' => 'Notifications', 'link' => 'notifications.php', 'icon' => 'bi-bell'],
    ['label' => 'Profile', 'link' => 'profile.php', 'icon' => 'bi-person-circle'],
    ['label' => 'Settings', 'link' => 'settings.php', 'icon' => 'bi-gear'],
    ['label' => 'Help & Support', 'link' => 'help.php', 'icon' => 'bi-question-circle'],
    ['label' => 'Logout', 'link' => 'login.php', 'icon' => 'bi-box-arrow-left']
];

$mobileNav = [
    ['label' => 'Home', 'link' => 'dashboard.php', 'icon' => 'bi-house'],
    ['label' => 'Orders', 'link' => 'orders.php', 'icon' => 'bi-bag-check'],
    ['label' => 'Active', 'link' => 'active-delivery.php', 'icon' => 'bi-geo-alt'],
    ['label' => 'Earnings', 'link' => 'earnings.php', 'icon' => 'bi-wallet2'],
    ['label' => 'Profile', 'link' => 'profile.php', 'icon' => 'bi-person']
];
?>
