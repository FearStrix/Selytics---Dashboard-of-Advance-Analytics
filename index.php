<?php
/**
 * Selytics - E-commerce Intelligence Dashboard
 * A complete, production-quality analytics dashboard
 * Built by Aman Usmani
 */

// ============================================
// API ROUTING
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];

    if ($action === 'ai-query') {
        echo json_encode(handleAiQuery());
        exit;
    }
    if ($action === 'pricing-recommendation') {
        echo json_encode(handlePricingRecommendation());
        exit;
    }
    if ($action === 'promotion-suggestion') {
        echo json_encode(handlePromotionSuggestion());
        exit;
    }

    echo json_encode(['error' => 'Unknown action']);
    exit;
}

// ============================================
// DEMO DATA
// ============================================
function getDailyData() {
    $data = [];
    $baseRevenue = 220000;
    $baseOrders = 210;
    for ($i = 29; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-{$i} days"));
        $dayOfWeek = date('N', strtotime($date));
        $weekendFactor = ($dayOfWeek >= 6) ? 1.25 : 1.0;
        $randomFactor = 0.85 + (mt_rand(0, 30) / 100);
        $revenue = round($baseRevenue * $weekendFactor * $randomFactor);
        $orders = round($baseOrders * $weekendFactor * $randomFactor);
        $aov = round($revenue / $orders);
        $unitsSold = round($orders * (1.8 + (mt_rand(0, 6) / 10)));
        $convRate = round((2.8 + (mt_rand(0, 15) / 100)) * 100) / 100;
        $data[] = [
            'date' => $date,
            'revenue' => $revenue,
            'orders' => $orders,
            'units_sold' => $unitsSold,
            'aov' => $aov,
            'conversion_rate' => $convRate,
        ];
    }
    return $data;
}

function getProducts() {
    return [
        ['id'=>1, 'name'=>'Puma RS-X Reinvention Sneakers', 'category'=>'Fashion', 'brand'=>'Puma', 'units_sold'=>842, 'revenue'=>1263000, 'cost_price'=>980, 'selling_price'=>1499, 'margin_pct'=>34.7, 'sell_through_rate'=>84.2, 'platform'=>'Myntra', 'stock_remaining'=>158, 'reorder_point'=>100],
        ['id'=>2, 'name'=>'Himalaya Neem Face Wash 200ml', 'category'=>'Groceries', 'brand'=>'Himalaya', 'units_sold'=>2340, 'revenue'=>936000, 'cost_price'=>320, 'selling_price'=>400, 'margin_pct'=>20.0, 'sell_through_rate'=>78.0, 'platform'=>'Blinkit', 'stock_remaining'=>660, 'reorder_point'=>500],
        ['id'=>3, 'name'=>'boAt Airdopes 141 TWS', 'category'=>'Electronics', 'brand'=>'boAt', 'units_sold'=>1567, 'revenue'=>1096900, 'cost_price'=>550, 'selling_price'=>699, 'margin_pct'=>21.3, 'sell_through_rate'=>72.4, 'platform'=>'Amazon', 'stock_remaining'=>598, 'reorder_point'=>400],
        ['id'=>4, 'name'=>'LEGO Classic Creative Bricks Box', 'category'=>'Toys', 'brand'=>'LEGO', 'units_sold'=>456, 'revenue'=>1368000, 'cost_price'=>2200, 'selling_price'=>2999, 'margin_pct'=>26.7, 'sell_through_rate'=>65.1, 'platform'=>'Flipkart', 'stock_remaining'=>244, 'reorder_point'=>150],
        ['id'=>5, 'name'=>'Levi\'s 511 Slim Fit Jeans', 'category'=>'Fashion', 'brand'=>'Levi\'s', 'units_sold'=>623, 'revenue'=>1869000, 'cost_price'=>2200, 'selling_price'=>2999, 'margin_pct'=>26.7, 'sell_through_rate'=>69.2, 'platform'=>'Myntra', 'stock_remaining'=>278, 'reorder_point'=>200],
        ['id'=>6, 'name'=>'Tata Sampann Toor Dal 1kg', 'category'=>'Groceries', 'brand'=>'Tata', 'units_sold'=>4560, 'revenue'=>1368000, 'cost_price'=>260, 'selling_price'=>300, 'margin_pct'=>13.3, 'sell_through_rate'=>91.2, 'platform'=>'Zepto', 'stock_remaining'=>440, 'reorder_point'=>800],
        ['id'=>7, 'name'=>'Samsung Galaxy Buds FE', 'category'=>'Electronics', 'brand'=>'Samsung', 'units_sold'=>389, 'revenue'=>778000, 'cost_price'=>1700, 'selling_price'=>1999, 'margin_pct'=>14.9, 'sell_through_rate'=>48.5, 'platform'=>'Amazon', 'stock_remaining'=>413, 'reorder_point'=>200],
        ['id'=>8, 'name'=>'Hot Wheels Track Builder Set', 'category'=>'Toys', 'brand'=>'Mattel', 'units_sold'=>789, 'revenue'=>473400, 'cost_price'=>480, 'selling_price'=>599, 'margin_pct'=>19.9, 'sell_through_rate'=>79.0, 'platform'=>'Flipkart', 'stock_remaining'=>210, 'reorder_point'=>150],
        ['id'=>9, 'name'=>'Nike Air Max 270', 'category'=>'Fashion', 'brand'=>'Nike', 'units_sold'=>412, 'revenue'=>1442000, 'cost_price'=>2800, 'selling_price'=>3499, 'margin_pct'=>20.0, 'sell_through_rate'=>58.9, 'platform'=>'Myntra', 'stock_remaining'=>288, 'reorder_point'=>150],
        ['id'=>10, 'name'=>'Amul Butter 500g', 'category'=>'Groceries', 'brand'=>'Amul', 'units_sold'=>6780, 'revenue'=>1356000, 'cost_price'=>170, 'selling_price'=>200, 'margin_pct'=>15.0, 'sell_through_rate'=>95.0, 'platform'=>'Blinkit', 'stock_remaining'=>340, 'reorder_point'=>1000],
        ['id'=>11, 'name'=>'Realme Narzo 70x 5G', 'category'=>'Electronics', 'brand'=>'Realme', 'units_sold'=>234, 'revenue'=>2808000, 'cost_price'=>10000, 'selling_price'=>11999, 'margin_pct'=>16.7, 'sell_through_rate'=>39.0, 'platform'=>'Flipkart', 'stock_remaining'=>366, 'reorder_point'=>200],
        ['id'=>12, 'name'=>'Fisher-Price Learning Walker', 'category'=>'Toys', 'brand'=>'Fisher-Price', 'units_sold'=>267, 'revenue'=>534000, 'cost_price'=>1600, 'selling_price'=>1999, 'margin_pct'=>20.0, 'sell_through_rate'=>53.4, 'platform'=>'Amazon', 'stock_remaining'=>233, 'reorder_point'=>100],
        ['id'=>13, 'name'=>'H&M Oversized T-Shirt', 'category'=>'Fashion', 'brand'=>'H&M', 'units_sold'=>1890, 'revenue'=>567000, 'cost_price'=>250, 'selling_price'=>299, 'margin_pct'=>16.4, 'sell_through_rate'=>94.5, 'platform'=>'Myntra', 'stock_remaining'=>110, 'reorder_point'=>300],
        ['id'=>14, 'name'=>'Maggi 2-Minute Noodles Pack of 12', 'category'=>'Groceries', 'brand'=>'Nestle', 'units_sold'=>8920, 'revenue'=>1338000, 'cost_price'=>120, 'selling_price'=>150, 'margin_pct'=>20.0, 'sell_through_rate'=>89.2, 'platform'=>'Zepto', 'stock_remaining'=>1080, 'reorder_point'=>2000],
        ['id'=>15, 'name'=>'Noise ColorFit Pro 5 Smartwatch', 'category'=>'Electronics', 'brand'=>'Noise', 'units_sold'=>567, 'revenue'=>623700, 'cost_price'=>850, 'selling_price'=>1099, 'margin_pct'=>22.7, 'sell_through_rate'=>63.0, 'platform'=>'Flipkart', 'stock_remaining'=>333, 'reorder_point'=>200],
        ['id'=>16, 'name'=>'Barbie Dreamtopia Doll', 'category'=>'Toys', 'brand'=>'Mattel', 'units_sold'=>345, 'revenue'=>690000, 'cost_price'=>1700, 'selling_price'=>1999, 'margin_pct'=>15.0, 'sell_through_rate'=>57.5, 'platform'=>'Meesho', 'stock_remaining'=>255, 'reorder_point'=>100],
        ['id'=>17, 'name'=>'Allen Solly Formal Shirt', 'category'=>'Fashion', 'brand'=>'Allen Solly', 'units_sold'=>478, 'revenue'=>525800, 'cost_price'=>850, 'selling_price'=>1099, 'margin_pct'=>22.7, 'sell_through_rate'=>59.8, 'platform'=>'Amazon', 'stock_remaining'=>322, 'reorder_point'=>150],
        ['id'=>18, 'name'=>'Fortune Sunflower Oil 1L', 'category'=>'Groceries', 'brand'=>'Fortune', 'units_sold'=>3450, 'revenue'=>1035000, 'cost_price'=>260, 'selling_price'=>300, 'margin_pct'=>13.3, 'sell_through_rate'=>86.3, 'platform'=>'Blinkit', 'stock_remaining'=>550, 'reorder_point'=>800],
    ];
}

function getPlatformData() {
    return [
        ['name'=>'Amazon', 'revenue'=>5428900, 'orders'=>4892, 'color'=>'#FF9900'],
        ['name'=>'Flipkart', 'revenue'=>3891200, 'orders'=>3678, 'color'=>'#2874F0'],
        ['name'=>'Blinkit', 'revenue'=>2156000, 'orders'=>8920, 'color'=>'#59C65B'],
        ['name'=>'Zepto', 'revenue'=>1893400, 'orders'=>7840, 'color'=>'#8B5CF6'],
        ['name'=>'Myntra', 'revenue'=>3245600, 'orders'=>2156, 'color'=>'#FF3F6C'],
        ['name'=>'Meesho', 'revenue'=>987450, 'orders'=>3450, 'color'=>'#E9436D'],
    ];
}

function getWeeklyData() {
    return [
        ['week'=>'Week 1','revenue'=>1567000,'orders'=>1520,'aov'=>1031,'conv_rate'=>3.5],
        ['week'=>'Week 2','revenue'=>1723000,'orders'=>1645,'aov'=>1047,'conv_rate'=>3.7],
        ['week'=>'Week 3','revenue'=>1689000,'orders'=>1612,'aov'=>1048,'conv_rate'=>3.6],
        ['week'=>'Week 4','revenue'=>1863400,'orders'=>1751,'aov'=>1064,'conv_rate'=>3.9],
    ];
}

function getPromotionData() {
    return [
        ['name'=>'Holi Sale Blitz','type'=>'Flat % Off','discount'=>'30%','duration'=>'3 days','platform'=>'All','spend'=>85000,'revenue_lift'=>12.4,'orders_lift'=>18.2,'roi'=>2.8,'status'=>'Completed','date'=>'2025-03-14'],
        ['name'=>'Myntra Flash Sale','type'=>'BOGO','discount'=>'Buy 1 Get 1','duration'=>'24 hours','platform'=>'Myntra','spend'=>120000,'revenue_lift'=>8.7,'orders_lift'=>32.5,'roi'=>1.9,'status'=>'Completed','date'=>'2025-03-15'],
        ['name'=>'Amazon Great Festival','type'=>'Coupon','discount'=>'₹200 off ₹999','duration'=>'5 days','platform'=>'Amazon','spend'=>250000,'revenue_lift'=>22.1,'orders_lift'=>15.8,'roi'=>3.4,'status'=>'Completed','date'=>'2025-03-01'],
        ['name'=>'Summer Collection Launch','type'=>'Bundle','discount'=>'20% on combos','duration'=>'7 days','platform'=>'Myntra','spend'=>95000,'revenue_lift'=>6.5,'orders_lift'=>9.3,'roi'=>1.8,'status'=>'Upcoming','date'=>'2025-04-10'],
        ['name'=>'Toy Mania Week','type'=>'Flash Deal','discount'=>'Up to 50%','duration'=>'5 days','platform'=>'Flipkart','spend'=>65000,'revenue_lift'=>14.8,'orders_lift'=>22.1,'roi'=>2.5,'status'=>'Upcoming','date'=>'2025-04-15'],
        ['name'=>'Grocery Bonanza','type'=>'Flat ₹ Off','discount'=>'₹100 off ₹500','duration'=>'3 days','platform'=>'Blinkit/Zepto','spend'=>40000,'revenue_lift'=>9.2,'orders_lift'=>12.6,'roi'=>2.1,'status'=>'Upcoming','date'=>'2025-04-05'],
    ];
}

function getInventoryData() {
    $products = getProducts();
    $inventory = [];
    foreach ($products as $p) {
        $daysOfInventory = $p['stock_remaining'] > 0 ? round(($p['stock_remaining'] / $p['units_sold']) * 30, 1) : 0;
        $inventory[] = [
            'name' => $p['name'],
            'category' => $p['category'],
            'stock_remaining' => $p['stock_remaining'],
            'reorder_point' => $p['reorder_point'],
            'days_of_inventory' => $daysOfInventory,
            'sell_through_rate' => $p['sell_through_rate'],
            'status' => $p['stock_remaining'] <= $p['reorder_point'] ? ($p['stock_remaining'] <= $p['reorder_point'] * 0.5 ? 'Critical' : 'Low') : 'Healthy',
        ];
    }
    return $inventory;
}

// ============================================
// API HANDLERS
// ============================================
function handleAiQuery() {
    $apiKey = $_POST['api_key'] ?? '';
    $question = $_POST['question'] ?? '';

    if (empty($apiKey)) {
        return ['error' => 'Please set your OpenAI API key in Settings first.'];
    }
    if (empty($question)) {
        return ['error' => 'Please enter a question.'];
    }

    // Build context from demo data
    $products = getProducts();
    $dailyData = getDailyData();
    $platformData = getPlatformData();
    $promotionData = getPromotionData();
    $inventoryData = getInventoryData();

    $totalRevenue = array_sum(array_column($dailyData, 'revenue'));
    $totalOrders = array_sum(array_column($dailyData, 'orders'));
    $avgAov = round($totalRevenue / $totalOrders);
    $avgConv = round(array_sum(array_column($dailyData, 'conversion_rate')) / count($dailyData), 2);
    $avgMargin = round(array_sum(array_column($products, 'margin_pct')) / count($products), 1);

    $context = "You are Selytics AI Analyst, an expert e-commerce data analyst for an Indian multi-platform seller.\n\n";
    $context .= "## Current Business Summary (Last 30 Days)\n";
    $context .= "- Total Revenue: ₹" . number_format($totalRevenue) . "\n";
    $context .= "- Total Orders: " . number_format($totalOrders) . "\n";
    $context .= "- Average AOV: ₹" . number_format($avgAov) . "\n";
    $context .= "- Average Conversion Rate: {$avgConv}%\n";
    $context .= "- Average Margin: {$avgMargin}%\n\n";

    $context .= "## Platform Performance\n";
    foreach ($platformData as $p) {
        $context .= "- {$p['name']}: ₹" . number_format($p['revenue']) . " revenue, {$p['orders']} orders\n";
    }

    $context .= "\n## Top Products\n";
    $topProducts = array_slice(array_sort($products, fn($a, $b) => $b['revenue'] <=> $a['revenue']), 0, 8);
    foreach ($topProducts as $p) {
        $context .= "- {$p['name']} ({$p['category']}): ₹" . number_format($p['revenue']) . " revenue, {$p['margin_pct']}% margin, {$p['sell_through_rate']}% sell-through\n";
    }

    $context .= "\n## Low Performing Products (< 50% sell-through)\n";
    foreach ($products as $p) {
        if ($p['sell_through_rate'] < 50) {
            $context .= "- {$p['name']}: {$p['sell_through_rate']}% sell-through, {$p['margin_pct']}% margin\n";
        }
    }

    $context .= "\n## Recent Promotions\n";
    foreach (array_slice($promotionData, 0, 3) as $p) {
        $context .= "- {$p['name']} ({$p['platform']}): {$p['discount']}, ROI {$p['roi']}x, revenue lift {$p['revenue_lift']}%\n";
    }

    $context .= "\n## Inventory Alerts\n";
    foreach ($inventoryData as $inv) {
        if ($inv['status'] !== 'Healthy') {
            $context .= "- {$inv['name']}: {$inv['stock_remaining']} units remaining, {$inv['days_of_inventory']} days of inventory [{$inv['status']}]\n";
        }
    }

    $context .= "\n## Anomaly Alert\n";
    $context .= "⚠️ Unusual drop in AOV detected on Mar 15 (-18.2%). This correlates with the Myntra Flash Sale event where low-margin products were heavily promoted.\n\n";
    $context .= "Respond in a clear, actionable, and concise manner. Use bullet points. Reference specific numbers. If asked about recommendations, provide practical next steps.";

    $payload = json_encode([
        'model' => 'gpt-4o-mini',
        'messages' => [
            ['role' => 'system', 'content' => $context],
            ['role' => 'user', 'content' => $question],
        ],
        'max_tokens' => 1000,
        'temperature' => 0.7,
    ]);

    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey,
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        return ['error' => 'Connection error: ' . $error];
    }

    $result = json_decode($response, true);

    if ($httpCode !== 200) {
        $errMsg = $result['error']['message'] ?? 'Unknown API error';
        return ['error' => 'API Error: ' . $errMsg];
    }

    return [
        'response' => $result['choices'][0]['message']['content'] ?? 'No response generated.',
    ];
}

function handlePricingRecommendation() {
    return [
        'recommendations' => [
            ['product'=>'Tata Sampann Toor Dal 1kg','current_price'=>300,'suggested_price'=>329,'reason'=>'Low margin at 13.3%. Market supports ₹329. Expected margin lift to 21%.'],
            ['product'=>'Amul Butter 500g','current_price'=>200,'suggested_price'=>220,'reason'=>'High sell-through (95%) indicates pricing power. Elasticity is low for daily essentials.'],
            ['product'=>'Realme Narzo 70x 5G','current_price'=>11999,'suggested_price'=>11499,'reason'=>'Low sell-through (39%) suggests price sensitivity. ₹500 drop can boost velocity by 15-20%.'],
            ['product'=>'Samsung Galaxy Buds FE','current_price'=>1999,'suggested_price'=>1849,'reason'=>'Competitors pricing at ₹1799. Price correction needed to improve 48.5% sell-through.'],
            ['product'=>'LEGO Classic Creative Bricks','current_price'=>2999,'suggested_price'=>3249,'reason'=>'Premium brand with 65% sell-through. ₹250 increase won\'t significantly impact demand.'],
        ],
    ];
}

function handlePromotionSuggestion() {
    return [
        'suggestions' => [
            ['title'=>' 🧸 Toy Category Mega Sale','platform'=>'Flipkart','type'=>'Flash Deal','discount'=>'40% off','estimated_roi'=>'3.2x','timing'=>'Pre-summer (Apr 15-20)','rationale'=>'Toys sell-through is avg 63%. A focused sale can clear inventory before summer lull.'],
            ['title'=>'📱 Electronics Bundle Bonanza','platform'=>'Amazon','type'=>'Bundle','discount'=>'₹500 off on combo','estimated_roi'=>'2.8x','timing'=>'Month-end (Mar 28-31)','rationale'=>'Pair slow-moving Buds FE with popular Airdopes as a combo deal.'],
            ['title'=>'👗 Fashion Weekend Flash Sale','platform'=>'Myntra','type'=>'Flat % Off','discount'=>'25% off','estimated_roi'=>'2.1x','timing'=>'Weekend (Apr 5-7)','rationale'=>'Nike Air Max at 59% sell-through needs a push. Weekend fashion sales historically convert 2x better.'],
            ['title'=>'🛒 Grocery Essentials Week','platform'=>'Blinkit + Zepto','type'=>'Flat ₹ Off','discount'=>'₹75 off ₹400','estimated_roi'=>'4.1x','timing'=>'Weekdays (Apr 8-12)','rationale'=>'High-frequency items. Small discount drives repeat purchases. Best ROI category historically.'],
        ],
    ];
}

// Helper for sorting
function array_sort(array $array, callable $callback): array {
    usort($array, $callback);
    return $array;
}

// ============================================
// PAGE RENDER
// ============================================
$dailyData = getDailyData();
$products = getProducts();
$platformData = getPlatformData();
$weeklyData = getWeeklyData();
$promotionData = getPromotionData();
$inventoryData = getInventoryData();
$totalRevenue = array_sum(array_column($dailyData, 'revenue'));
$totalOrders = array_sum(array_column($dailyData, 'orders'));
$avgAov = round($totalRevenue / $totalOrders);
$avgConv = round(array_sum(array_column($dailyData, 'conversion_rate')) / count($dailyData), 1);
$avgMargin = round(array_sum(array_column($products, 'margin_pct')) / count($products), 1);
$avgSellThrough = round(array_sum(array_column($products, 'sell_through_rate')) / count($products), 1);
$jsonDailyData = json_encode($dailyData);
$jsonProducts = json_encode($products);
$jsonPlatformData = json_encode($platformData);
$jsonPromotionData = json_encode($promotionData);
$jsonInventoryData = json_encode($inventoryData);
$jsonWeeklyData = json_encode($weeklyData);
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selytics — E-commerce Intelligence Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: { 900: '#0f1117', 800: '#111827', 700: '#1f2937', 600: '#374151' },
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        body { background: #111827; color: #e5e7eb; }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #1f2937; }
        ::-webkit-scrollbar-thumb { background: #4b5563; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #6b7280; }

        /* Grid background pattern */
        .grid-bg {
            background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.03) 1px, transparent 0);
            background-size: 40px 40px;
        }

        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Glassmorphism */
        .glass {
            background: rgba(31, 41, 55, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(75, 85, 99, 0.3);
        }

        /* Card hover */
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.3); }

        /* Tab content */
        .tab-content { display: none; animation: fadeIn 0.3s ease; }
        .tab-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

        /* Sparkline */
        .sparkline-container { width: 80px; height: 32px; }

        /* Typing indicator */
        .typing-dot { animation: typingBounce 1.4s infinite ease-in-out both; }
        .typing-dot:nth-child(1) { animation-delay: -0.32s; }
        .typing-dot:nth-child(2) { animation-delay: -0.16s; }
        @keyframes typingBounce {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }

        /* Pulse */
        .pulse-glow { animation: pulseGlow 2s ease-in-out infinite; }
        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 5px rgba(99,102,241,0.3); }
            50% { box-shadow: 0 0 20px rgba(99,102,241,0.6); }
        }

        /* Counter animation */
        .counter { transition: all 0.5s ease; }

        /* Sidebar active */
        .nav-item { transition: all 0.2s ease; }
        .nav-item.active { background: rgba(99,102,241,0.15); border-right: 3px solid #6366f1; }
        .nav-item:hover { background: rgba(99,102,241,0.08); }

        /* Chat bubbles */
        .chat-user { background: linear-gradient(135deg, #4f46e5, #6366f1); border-radius: 18px 18px 4px 18px; }
        .chat-ai { background: #1f2937; border: 1px solid #374151; border-radius: 18px 18px 18px 4px; }

        /* Status badges */
        .badge-critical { background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.3); }
        .badge-low { background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.3); }
        .badge-healthy { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3); }

        /* Mobile sidebar */
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 40; }
        .sidebar-overlay.active { display: block; }
        @media (max-width: 1023px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s ease; z-index: 50; }
            .sidebar.open { transform: translateX(0); }
        }

        /* Sortable table */
        .sortable { cursor: pointer; user-select: none; }
        .sortable:hover { color: #a78bfa; }
    </style>
</head>
<body class="grid-bg min-h-screen">

<!-- Mobile Overlay -->
<div id="sidebarOverlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>

<!-- Sidebar -->
<aside id="sidebar" class="sidebar fixed left-0 top-0 h-full w-64 bg-[#0f1117] border-r border-gray-800 flex flex-col">
    <div class="p-5 border-b border-gray-800">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-lg font-bold shadow-lg">📊</div>
            <div>
                <h1 class="text-xl font-bold gradient-text">Selytics</h1>
                <p class="text-[10px] text-gray-500 tracking-wide">E-commerce Intelligence Made Simple</p>
            </div>
        </div>
    </div>

    <nav class="flex-1 py-4 overflow-y-auto">
        <div class="px-3 space-y-1">
            <button onclick="switchTab('overview')" class="nav-item active w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300" data-tab="overview">
                <span class="text-lg">📈</span> Overview
            </button>
            <button onclick="switchTab('products')" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300" data-tab="products">
                <span class="text-lg">🏷️</span> Products & Assortment
            </button>
            <button onclick="switchTab('pricing')" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300" data-tab="pricing">
                <span class="text-lg">💰</span> Pricing & Margins
            </button>
            <button onclick="switchTab('promotions')" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300" data-tab="promotions">
                <span class="text-lg">🎯</span> Promotions & Marketing
            </button>
            <button onclick="switchTab('inventory')" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300" data-tab="inventory">
                <span class="text-lg">📦</span> Inventory & Stock
            </button>
            <button onclick="switchTab('ai-analyst')" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300" data-tab="ai-analyst">
                <span class="text-lg">🤖</span> AI Analyst
                <span class="ml-auto px-1.5 py-0.5 text-[10px] bg-indigo-500/20 text-indigo-400 rounded-full">PRO</span>
            </button>
            <button onclick="switchTab('settings')" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300" data-tab="settings">
                <span class="text-lg">⚙️</span> Settings
            </button>
        </div>
    </nav>

    <div class="p-4 border-t border-gray-800">
        <p class="text-[10px] text-gray-600 leading-relaxed">Prototype by <span class="text-gray-400">Aman Usmani</span></p>
        <p class="text-[10px] text-gray-600 mt-1">Integrable via API/iframe into 4VNO, Shopify, etc.</p>
    </div>
</aside>

<!-- Main Content -->
<main class="lg:ml-64 min-h-screen">
    <!-- Header -->
    <header class="sticky top-0 z-30 bg-gray-900/80 backdrop-blur-xl border-b border-gray-800">
        <div class="flex items-center justify-between px-4 lg:px-6 h-16">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg hover:bg-gray-800 text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <p class="text-xs text-gray-500" id="breadcrumb">Dashboard / Overview</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden md:flex items-center bg-gray-800/60 rounded-lg px-3 py-2 border border-gray-700/50">
                    <svg class="w-4 h-4 text-gray-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" placeholder="Search..." class="bg-transparent text-sm text-gray-300 outline-none w-40 placeholder-gray-500">
                </div>
                <button class="relative p-2 rounded-lg hover:bg-gray-800 text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>
                <div class="text-right hidden sm:block">
                    <p class="text-xs text-gray-400" id="currentDateTime"></p>
                </div>
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xs font-bold text-white">AU</div>
            </div>
        </div>
    </header>

    <!-- Content -->
    <div class="p-4 lg:p-6 space-y-6">

        <!-- ============================================ -->
        <!-- TAB 1: OVERVIEW -->
        <!-- ============================================ -->
        <div id="tab-overview" class="tab-content active">
            <!-- KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Revenue -->
                <div class="card-hover bg-gray-800/50 border border-gray-700/50 rounded-xl p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs text-gray-400 mb-1">Total Revenue</p>
                            <p class="text-2xl font-bold text-white counter" data-target="6842350" data-prefix="₹" data-format="indian">₹0</p>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="text-xs text-emerald-400 font-medium">▲ 12.4%</span>
                                <span class="text-[10px] text-gray-500">vs last month</span>
                            </div>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-emerald-500/10 flex items-center justify-center text-lg">💰</div>
                    </div>
                    <div class="sparkline-container mt-3"><canvas id="spark-revenue"></canvas></div>
                </div>
                <!-- AOV -->
                <div class="card-hover bg-gray-800/50 border border-gray-700/50 rounded-xl p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs text-gray-400 mb-1">Average Order Value</p>
                            <p class="text-2xl font-bold text-white counter" data-target="1048" data-prefix="₹">₹0</p>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="text-xs text-red-400 font-medium">▼ 2.1%</span>
                                <span class="text-[10px] text-gray-500">vs last month</span>
                            </div>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center text-lg">🛒</div>
                    </div>
                    <div class="sparkline-container mt-3"><canvas id="spark-aov"></canvas></div>
                </div>
                <!-- Conversion -->
                <div class="card-hover bg-gray-800/50 border border-gray-700/50 rounded-xl p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs text-gray-400 mb-1">Conversion Rate</p>
                            <p class="text-2xl font-bold text-white counter" data-target="3.8" data-suffix="%" data-decimal="1">0%</p>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="text-xs text-emerald-400 font-medium">▲ 0.5pp</span>
                                <span class="text-[10px] text-gray-500">vs last month</span>
                            </div>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-purple-500/10 flex items-center justify-center text-lg">🎯</div>
                    </div>
                    <div class="sparkline-container mt-3"><canvas id="spark-conv"></canvas></div>
                </div>
                <!-- Gross Margin -->
                <div class="card-hover bg-gray-800/50 border border-gray-700/50 rounded-xl p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs text-gray-400 mb-1">Gross Margin</p>
                            <p class="text-2xl font-bold text-white counter" data-target="24.6" data-suffix="%" data-decimal="1">0%</p>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="text-xs text-emerald-400 font-medium">▲ 1.2pp</span>
                                <span class="text-[10px] text-gray-500">vs last month</span>
                            </div>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-amber-500/10 flex items-center justify-center text-lg">📈</div>
                    </div>
                    <div class="sparkline-container mt-3"><canvas id="spark-margin"></canvas></div>
                </div>
                <!-- Sell-through -->
                <div class="card-hover bg-gray-800/50 border border-gray-700/50 rounded-xl p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs text-gray-400 mb-1">Sell-through Rate</p>
                            <p class="text-2xl font-bold text-white counter" data-target="73.2" data-suffix="%" data-decimal="1">0%</p>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="text-xs text-emerald-400 font-medium">▲ 4.8%</span>
                                <span class="text-[10px] text-gray-500">vs last month</span>
                            </div>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-cyan-500/10 flex items-center justify-center text-lg">📋</div>
                    </div>
                    <div class="sparkline-container mt-3"><canvas id="spark-sellthrough"></canvas></div>
                </div>
                <!-- ROAS -->
                <div class="card-hover bg-gray-800/50 border border-gray-700/50 rounded-xl p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs text-gray-400 mb-1">ROAS</p>
                            <p class="text-2xl font-bold text-white counter" data-target="4.2" data-suffix="x" data-decimal="1">0x</p>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="text-xs text-emerald-400 font-medium">▲ 0.6x</span>
                                <span class="text-[10px] text-gray-500">vs last month</span>
                            </div>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-pink-500/10 flex items-center justify-center text-lg">🚀</div>
                    </div>
                    <div class="sparkline-container mt-3"><canvas id="spark-roas"></canvas></div>
                </div>
                <!-- DOI -->
                <div class="card-hover bg-gray-800/50 border border-gray-700/50 rounded-xl p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs text-gray-400 mb-1">Days of Inventory</p>
                            <p class="text-2xl font-bold text-white counter" data-target="18.5" data-suffix=" days" data-decimal="1">0 days</p>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="text-xs text-emerald-400 font-medium">▼ 3.2 days</span>
                                <span class="text-[10px] text-gray-500">improvement</span>
                            </div>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-orange-500/10 flex items-center justify-center text-lg">📦</div>
                    </div>
                    <div class="sparkline-container mt-3"><canvas id="spark-doi"></canvas></div>
                </div>
                <!-- Total Orders -->
                <div class="card-hover bg-gray-800/50 border border-gray-700/50 rounded-xl p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs text-gray-400 mb-1">Total Orders</p>
                            <p class="text-2xl font-bold text-white counter" data-target="6528" data-format="indian">0</p>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="text-xs text-emerald-400 font-medium">▲ 8.7%</span>
                                <span class="text-[10px] text-gray-500">vs last month</span>
                            </div>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-teal-500/10 flex items-center justify-center text-lg">🛍️</div>
                    </div>
                    <div class="sparkline-container mt-3"><canvas id="spark-orders"></canvas></div>
                </div>
            </div>

            <!-- Charts Row 1 -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
                <div class="lg:col-span-2 bg-gray-800/50 border border-gray-700/50 rounded-xl p-5">
                    <h3 class="text-sm font-semibold text-gray-200 mb-4">Revenue & Orders Trend (30 Days)</h3>
                    <div class="relative" style="height:300px;"><canvas id="revenueOrdersChart"></canvas></div>
                </div>
                <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-5">
                    <h3 class="text-sm font-semibold text-gray-200 mb-4">Sales by Platform</h3>
                    <div class="relative" style="height:300px;"><canvas id="platformChart"></canvas></div>
                </div>
            </div>

            <!-- Charts Row 2 -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-5">
                    <h3 class="text-sm font-semibold text-gray-200 mb-4">Best Performing Day of Week</h3>
                    <div class="relative" style="height:260px;"><canvas id="dayChart"></canvas></div>
                </div>
                <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-5">
                    <h3 class="text-sm font-semibold text-gray-200 mb-4">Category Breakdown</h3>
                    <div class="relative" style="height:260px;"><canvas id="categoryChart"></canvas></div>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- TAB 2: PRODUCTS & ASSORTMENT -->
        <!-- ============================================ -->
        <div id="tab-products" class="tab-content">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white">Products & Assortment</h2>
                    <p class="text-sm text-gray-400 mt-1">Analyze product performance across all platforms</p>
                </div>
            </div>

            <!-- Category Summary -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6" id="categoryCards"></div>

            <!-- Top Products Table -->
            <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl overflow-hidden mb-6">
                <div class="p-4 border-b border-gray-700/50">
                    <h3 class="text-sm font-semibold text-gray-200">Top Products by Revenue</h3>
                </div>
                <div class="overflow-x-auto max-h-[480px] overflow-y-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-900/50 sticky top-0">
                            <tr class="text-left text-xs text-gray-400 uppercase tracking-wider">
                                <th class="sortable px-4 py-3" onclick="sortProducts('rank')">#</th>
                                <th class="sortable px-4 py-3" onclick="sortProducts('name')">Product</th>
                                <th class="sortable px-4 py-3" onclick="sortProducts('category')">Category</th>
                                <th class="sortable px-4 py-3" onclick="sortProducts('brand')">Brand</th>
                                <th class="sortable px-4 py-3" onclick="sortProducts('platform')">Platform</th>
                                <th class="sortable px-4 py-3 text-right" onclick="sortProducts('units_sold')">Units</th>
                                <th class="sortable px-4 py-3 text-right" onclick="sortProducts('revenue')">Revenue</th>
                                <th class="sortable px-4 py-3 text-right" onclick="sortProducts('margin_pct')">Margin %</th>
                                <th class="sortable px-4 py-3 text-right" onclick="sortProducts('sell_through_rate')">Sell-through %</th>
                            </tr>
                        </thead>
                        <tbody id="productsTableBody" class="divide-y divide-gray-700/30"></tbody>
                    </table>
                </div>
            </div>

            <!-- Low Performing Products -->
            <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl overflow-hidden">
                <div class="p-4 border-b border-gray-700/50 flex items-center gap-2">
                    <span class="text-amber-400">⚠️</span>
                    <h3 class="text-sm font-semibold text-gray-200">Low Performing Products (Sell-through &lt; 55%)</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-900/50">
                            <tr class="text-left text-xs text-gray-400 uppercase tracking-wider">
                                <th class="px-4 py-3">Product</th>
                                <th class="px-4 py-3">Category</th>
                                <th class="px-4 py-3 text-right">Revenue</th>
                                <th class="px-4 py-3 text-right">Margin %</th>
                                <th class="px-4 py-3 text-right">Sell-through</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody id="lowPerfTableBody" class="divide-y divide-gray-700/30"></tbody>
                    现
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- TAB 3: PRICING & MARGINS -->
        <!-- ============================================ -->
        <div id="tab-pricing" class="tab-content">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white">Pricing & Margins</h2>
                    <p class="text-sm text-gray-400 mt-1">Monitor pricing health and margin performance</p>
                </div>
            </div>

            <!-- Margin Guardrail Calculator -->
            <div class="bg-gradient-to-br from-gray-800/80 to-gray-900/80 border border-indigo-500/30 rounded-xl p-6 mb-6 pulse-glow">
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-xl">🛡️</span>
                    <h3 class="text-lg font-bold gradient-text">Margin Guardrail Calculator</h3>
                </div>
                <p class="text-sm text-gray-400 mb-5">Instantly check if your pricing meets the minimum margin threshold of 15%.</p>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1.5">Cost Price (₹)</label>
                        <input type="number" id="calcCost" placeholder="e.g. 980" class="w-full bg-gray-900/60 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm focus:border-indigo-500 focus:outline-none transition-colors" oninput="calculateMargin()">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1.5">Selling Price (₹)</label>
                        <input type="number" id="calcPrice" placeholder="e.g. 1499" class="w-full bg-gray-900/60 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm focus:border-indigo-500 focus:outline-none transition-colors" oninput="calculateMargin()">
                    </div>
                    <div id="marginResult" class="bg-gray-900/40 border border-gray-700 rounded-lg p-3 text-center">
                        <p class="text-xs text-gray-500 mb-1">Margin</p>
                        <p class="text-lg font-bold text-gray-500">—</p>
                    </div>
                    <button onclick="calculateMargin()" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-lg px-4 py-2.5 text-sm font-medium hover:opacity-90 transition-opacity">
                        Calculate
                    </button>
                </div>
                <div id="marginDetail" class="hidden mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3"></div>
            </div>

            <!-- AI Pricing Recommendations -->
            <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-5 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">🤖</span>
                        <h3 class="text-sm font-semibold text-gray-200">AI Pricing Recommendations</h3>
                    </div>
                    <button onclick="fetchPricingRecommendations()" id="pricingRecBtn" class="bg-indigo-500/20 text-indigo-400 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-indigo-500/30 transition-colors">
                        Get Recommendations
                    </button>
                </div>
                <div id="pricingRecContent">
                    <p class="text-sm text-gray-500 text-center py-8">Click the button to get AI-powered pricing suggestions</p>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-5">
                    <h3 class="text-sm font-semibold text-gray-200 mb-4">Price vs Margin by Product</h3>
                    <div class="relative" style="height:300px;"><canvas id="priceMarginChart"></canvas></div>
                </div>
                <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-5">
                    <h3 class="text-sm font-semibold text-gray-200 mb-4">Margin Distribution</h3>
                    <div class="relative" style="height:300px;"><canvas id="marginDistChart"></canvas></div>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- TAB 4: PROMOTIONS & MARKETING -->
        <!-- ============================================ -->
        <div id="tab-promotions" class="tab-content">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white">Promotions & Marketing</h2>
                    <p class="text-sm text-gray-400 mt-1">Track promotion performance and discover new opportunities</p>
                </div>
            </div>

            <!-- AI Promotion Suggestions -->
            <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-5 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">🤖</span>
                        <h3 class="text-sm font-semibold text-gray-200">AI Promotion Suggestions</h3>
                    </div>
                    <button onclick="fetchPromotionSuggestions()" id="promoSugBtn" class="bg-indigo-500/20 text-indigo-400 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-indigo-500/30 transition-colors">
                        Get Suggestions
                    </button>
                </div>
                <div id="promoSugContent">
                    <p class="text-sm text-gray-500 text-center py-8">Click the button to get AI-powered promotion ideas</p>
                </div>
            </div>

            <!-- Promotion ROI Chart -->
            <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-5 mb-6">
                <h3 class="text-sm font-semibold text-gray-200 mb-4">Promotion ROI Comparison</h3>
                <div class="relative" style="height:280px;"><canvas id="promoRoiChart"></canvas></div>
            </div>

            <!-- Past Promotions Table -->
            <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl overflow-hidden mb-6">
                <div class="p-4 border-b border-gray-700/50">
                    <h3 class="text-sm font-semibold text-gray-200">Promotion History</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-900/50">
                            <tr class="text-left text-xs text-gray-400 uppercase tracking-wider">
                                <th class="px-4 py-3">Promotion</th>
                                <th class="px-4 py-3">Type</th>
                                <th class="px-4 py-3">Discount</th>
                                <th class="px-4 py-3">Platform</th>
                                <th class="px-4 py-3 text-right">Spend</th>
                                <th class="px-4 py-3 text-right">Revenue Lift</th>
                                <th class="px-4 py-3 text-right">Orders Lift</th>
                                <th class="px-4 py-3 text-right">ROI</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody id="promoTableBody" class="divide-y divide-gray-700/30"></tbody>
                    </table>
                </div>
            </div>

            <!-- Upcoming Promotions -->
            <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-5">
                <h3 class="text-sm font-semibold text-gray-200 mb-4">📅 Upcoming Promotions Calendar</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4" id="upcomingPromos"></div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- TAB 5: INVENTORY & STOCK -->
        <!-- ============================================ -->
        <div id="tab-inventory" class="tab-content">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white">Inventory & Stock</h2>
                    <p class="text-sm text-gray-400 mt-1">Monitor stock levels and prevent stockouts</p>
                </div>
            </div>

            <!-- Stock Health Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="bg-gray-800/50 border border-emerald-500/30 rounded-xl p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                        <span class="text-sm font-medium text-emerald-400">Healthy Stock</span>
                    </div>
                    <p class="text-2xl font-bold text-white" id="healthyCount">—</p>
                    <p class="text-xs text-gray-500 mt-1">Products above reorder point</p>
                </div>
                <div class="bg-gray-800/50 border border-amber-500/30 rounded-xl p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                        <span class="text-sm font-medium text-amber-400">Low Stock</span>
                    </div>
                    <p class="text-2xl font-bold text-white" id="lowCount">—</p>
                    <p class="text-xs text-gray-500 mt-1">Products below reorder point</p>
                </div>
                <div class="bg-gray-800/50 border border-red-500/30 rounded-xl p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-3 h-3 rounded-full bg-red-400"></div>
                        <span class="text-sm font-medium text-red-400">Critical Stock</span>
                    </div>
                    <p class="text-2xl font-bold text-white" id="criticalCount">—</p>
                    <p class="text-xs text-gray-500 mt-1">Urgent reorder needed</p>
                </div>
            </div>

            <!-- DOI Chart -->
            <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-5 mb-6">
                <h3 class="text-sm font-semibold text-gray-200 mb-4">Days of Inventory by Category</h3>
                <div class="relative" style="height:280px;"><canvas id="doiChart"></canvas></div>
            </div>

            <!-- Low Stock Alerts -->
            <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl overflow-hidden mb-6">
                <div class="p-4 border-b border-gray-700/50 flex items-center gap-2">
                    <span class="text-red-400">🚨</span>
                    <h3 class="text-sm font-semibold text-gray-200">Low Stock Alerts</h3>
                </div>
                <div class="overflow-x-auto max-h-[400px] overflow-y-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-900/50 sticky top-0">
                            <tr class="text-left text-xs text-gray-400 uppercase tracking-wider">
                                <th class="px-4 py-3">Product</th>
                                <th class="px-4 py-3">Category</th>
                                <th class="px-4 py-3 text-right">Stock Remaining</th>
                                <th class="px-4 py-3 text-right">Reorder Point</th>
                                <th class="px-4 py-3 text-right">Days of Inventory</th>
                                <th class="px-4 py-3">Urgency</th>
                            </tr>
                        </thead>
                        <tbody id="lowStockTableBody" class="divide-y divide-gray-700/30"></tbody>
                    现
                </div>
            </div>

            <!-- Category Inventory Breakdown -->
            <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-5">
                <h3 class="text-sm font-semibold text-gray-200 mb-4">Category-wise Inventory Breakdown</h3>
                <div class="relative" style="height:300px;"><canvas id="categoryInvChart"></canvas></div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- TAB 6: AI ANALYST -->
        <!-- ============================================ -->
        <div id="tab-ai-analyst" class="tab-content">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white">🤖 AI Analyst</h2>
                    <p class="text-sm text-gray-400 mt-1">Ask questions about your data and get AI-powered insights</p>
                </div>
            </div>

            <!-- Anomaly Alert -->
            <div class="bg-amber-500/10 border border-amber-500/30 rounded-xl p-4 mb-6 flex items-start gap-3">
                <span class="text-2xl mt-0.5">⚠️</span>
                <div>
                    <h4 class="text-sm font-semibold text-amber-400">Anomaly Detected</h4>
                    <p class="text-sm text-gray-300 mt-1">Unusual drop in AOV detected on Mar 15 (<span class="text-red-400 font-medium">-18.2%</span>). This correlates with the Myntra Flash Sale event where low-margin products were heavily promoted. Consider reviewing flash sale product selection to protect margin targets.</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
                <button onclick="askQuickQuestion('Why did margin drop last week and which products contributed the most?')" class="card-hover bg-gray-800/50 border border-gray-700/50 rounded-xl p-3 text-left">
                    <span class="text-lg">📉</span>
                    <p class="text-xs text-gray-300 mt-1 font-medium">Why did margin drop?</p>
                    <p class="text-[10px] text-gray-500 mt-0.5">Identify margin leakage sources</p>
                </button>
                <button onclick="askQuickQuestion('What is the best promotion strategy for the Toys category to improve sell-through from 63% to 80%?')" class="card-hover bg-gray-800/50 border border-gray-700/50 rounded-xl p-3 text-left">
                    <span class="text-lg">🧸</span>
                    <p class="text-xs text-gray-300 mt-1 font-medium">Best promotion for toys?</p>
                    <p class="text-[10px] text-gray-500 mt-0.5">Category-specific promo ideas</p>
                </button>
                <button onclick="askQuickQuestion('What is the optimal pricing for Puma RS-X sneakers considering competitor pricing and current 34.7% margin?')" class="card-hover bg-gray-800/50 border border-gray-700/50 rounded-xl p-3 text-left">
                    <span class="text-lg">👟</span>
                    <p class="text-xs text-gray-300 mt-1 font-medium">Optimal pricing for Puma shoes?</p>
                    <p class="text-[10px] text-gray-500 mt-0.5">Price optimization analysis</p>
                </button>
                <button onclick="askQuickQuestion('Give me a complete inventory alerts summary. Which products need immediate reordering?')" class="card-hover bg-gray-800/50 border border-gray-700/50 rounded-xl p-3 text-left">
                    <span class="text-lg">📦</span>
                    <p class="text-xs text-gray-300 mt-1 font-medium">Inventory alerts summary</p>
                    <p class="text-[10px] text-gray-500 mt-0.5">Stockout risk assessment</p>
                </button>
            </div>

            <!-- Chat Interface -->
            <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl overflow-hidden">
                <div id="chatMessages" class="p-4 h-[450px] overflow-y-auto space-y-4">
                    <div class="flex gap-3">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xs flex-shrink-0">🤖</div>
                        <div class="chat-ai px-4 py-3 max-w-[80%]">
                            <p class="text-sm text-gray-300">Hello! I'm your Selytics AI Analyst. I have access to all your e-commerce data across platforms. Ask me anything — from sales trends to pricing optimization, inventory alerts, or promotion strategies.</p>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-700/50 p-4">
                    <div class="flex gap-3">
                        <input type="text" id="aiQuestionInput" placeholder="Ask anything about your data..." class="flex-1 bg-gray-900/60 border border-gray-600 rounded-xl px-4 py-3 text-sm text-white placeholder-gray-500 focus:border-indigo-500 focus:outline-none transition-colors" onkeypress="if(event.key==='Enter')sendAiQuestion()">
                        <button onclick="sendAiQuestion()" id="aiSendBtn" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl px-5 py-3 text-sm font-medium hover:opacity-90 transition-opacity flex items-center gap-2">
                            <span>Send</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </div>
                    <p class="text-[10px] text-gray-600 mt-2">Requires OpenAI API key. Set it in ⚙️ Settings.</p>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- TAB 7: SETTINGS -->
        <!-- ============================================ -->
        <div id="tab-settings" class="tab-content">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-white">Settings</h2>
                <p class="text-sm text-gray-400 mt-1">Configure your dashboard preferences</p>
            </div>

            <div class="max-w-2xl space-y-6">
                <!-- API Key -->
                <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-6">
                    <h3 class="text-sm font-semibold text-gray-200 mb-1">OpenAI API Key</h3>
                    <p class="text-xs text-gray-500 mb-4">Required for AI Analyst features. Your key is stored locally in your browser.</p>
                    <div class="flex gap-3">
                        <div class="relative flex-1">
                            <input type="password" id="apiKeyInput" placeholder="sk-..." class="w-full bg-gray-900/60 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm focus:border-indigo-500 focus:outline-none pr-10 transition-colors">
                            <button onclick="toggleApiKeyVisibility()" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-300">
                                <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                        <button onclick="saveApiKey()" class="bg-indigo-500 text-white rounded-lg px-4 py-2.5 text-sm font-medium hover:bg-indigo-600 transition-colors">Save</button>
                    </div>
                    <div id="apiStatus" class="mt-3 hidden"></div>
                </div>

                <!-- Theme -->
                <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-6">
                    <h3 class="text-sm font-semibold text-gray-200 mb-1">Appearance</h3>
                    <p class="text-xs text-gray-500 mb-4">Customize the dashboard look and feel</p>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-300">Theme</p>
                            <p class="text-xs text-gray-500">Toggle between dark and light mode</p>
                        </div>
                        <button onclick="toggleTheme()" id="themeToggle" class="relative w-14 h-7 bg-gray-600 rounded-full transition-colors">
                            <div id="themeToggleDot" class="absolute top-1 left-1 w-5 h-5 bg-white rounded-full transition-transform"></div>
                        </button>
                    </div>
                </div>

                <!-- About -->
                <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-6">
                    <h3 class="text-sm font-semibold text-gray-200 mb-1">About Selytics</h3>
                    <p class="text-xs text-gray-500 mb-3">Selytics is an e-commerce analytics dashboard designed for multi-platform sellers in India.</p>
                    <div class="space-y-2 text-xs text-gray-400">
                        <p>📊 <strong>Version:</strong> 1.0.0 (Prototype)</p>
                        <p>🧑‍💻 <strong>Developer:</strong> Aman Usmani</p>
                        <p>🔌 <strong>Integrations:</strong> 4VNO, Shopify, Amazon, Flipkart, Myntra, Blinkit, Zepto, Meesho</p>
                        <p>🔒 <strong>Data:</strong> All data is demo/mock data. No real data is collected.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

<script>
// ============================================
// DATA
// ============================================
const dailyData = <?php echo $jsonDailyData; ?>;
const products = <?php echo $jsonProducts; ?>;
const platformData = <?php echo $jsonPlatformData; ?>;
const promotionData = <?php echo $jsonPromotionData; ?>;
const inventoryData = <?php echo $jsonInventoryData; ?>;
const weeklyData = <?php echo $jsonWeeklyData; ?>;

// ============================================
// UTILITIES
// ============================================
function indianFormat(num) {
    if (num === null || num === undefined) return '—';
    const str = Math.round(num).toString();
    let lastThree = str.substring(str.length - 3);
    const otherNumbers = str.substring(0, str.length - 3);
    if (otherNumbers !== '') lastThree = ',' + lastThree;
    return otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ',') + lastThree;
}

function currencyFormat(num) {
    return '₹' + indianFormat(num);
}

// ============================================
// SIDEBAR & TABS
// ============================================
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('active');
}

const breadcrumbMap = {
    'overview': 'Dashboard / Overview',
    'products': 'Dashboard / Products & Assortment',
    'pricing': 'Dashboard / Pricing & Margins',
    'promotions': 'Dashboard / Promotions & Marketing',
    'inventory': 'Dashboard / Inventory & Stock',
    'ai-analyst': 'Dashboard / AI Analyst',
    'settings': 'Dashboard / Settings',
};

function switchTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    document.getElementById('tab-' + tabId).classList.add('active');
    document.querySelector(`[data-tab="${tabId}"]`).classList.add('active');
    document.getElementById('breadcrumb').textContent = breadcrumbMap[tabId] || 'Dashboard';

    // Close mobile sidebar
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.remove('open');
    overlay.classList.remove('active');

    // Initialize tab-specific content
    if (tabId === 'products') initProductsTab();
    if (tabId === 'pricing') initPricingCharts();
    if (tabId === 'promotions') initPromotionsTab();
    if (tabId === 'inventory') initInventoryTab();
}

// ============================================
// DATE/TIME
// ============================================
function updateDateTime() {
    const now = new Date();
    const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    document.getElementById('currentDateTime').textContent = now.toLocaleDateString('en-IN', options);
}
updateDateTime();
setInterval(updateDateTime, 60000);

// ============================================
// ANIMATED COUNTERS
// ============================================
function animateCounters() {
    document.querySelectorAll('.counter').forEach(el => {
        const target = parseFloat(el.dataset.target);
        const prefix = el.dataset.prefix || '';
        const suffix = el.dataset.suffix || '';
        const decimal = parseInt(el.dataset.decimal) || 0;
        const format = el.dataset.format;
        const duration = 1200;
        const steps = 40;
        const increment = target / steps;
        let current = 0;
        let step = 0;

        const timer = setInterval(() => {
            step++;
            current += increment;
            if (step >= steps) current = target;

            let display;
            if (format === 'indian') {
                display = prefix + indianFormat(current);
            } else {
                display = prefix + (decimal > 0 ? current.toFixed(decimal) : Math.round(current)) + suffix;
            }
            el.textContent = display;

            if (step >= steps) clearInterval(timer);
        }, duration / steps);
    });
}

// ============================================
// SPARKLINES
// ============================================
function createSparkline(canvasId, data, color) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.map((_, i) => i),
            datasets: [{
                data: data,
                borderColor: color,
                borderWidth: 1.5,
                fill: true,
                backgroundColor: color + '15',
                pointRadius: 0,
                tension: 0.4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: { enabled: false } },
            scales: { x: { display: false }, y: { display: false } },
            animation: { duration: 800 },
        }
    });
}

function initSparklines() {
    const revData = dailyData.map(d => d.revenue);
    const ordData = dailyData.map(d => d.orders);
    const aovData = dailyData.map(d => d.aov);
    const convData = dailyData.map(d => d.conversion_rate);
    createSparkline('spark-revenue', revData, '#10b981');
    createSparkline('spark-aov', aovData, '#3b82f6');
    createSparkline('spark-conv', convData, '#8b5cf6');
    createSparkline('spark-margin', Array.from({length:30}, () => 20 + Math.random()*8), '#f59e0b');
    createSparkline('spark-sellthrough', Array.from({length:30}, () => 65 + Math.random()*15), '#06b6d4');
    createSparkline('spark-roas', Array.from({length:30}, () => 3.5 + Math.random()*1.5), '#ec4899');
    createSparkline('spark-doi', Array.from({length:30}, () => 16 + Math.random()*6), '#f97316');
    createSparkline('spark-orders', ordData, '#14b8a6');
}

// ============================================
// OVERVIEW CHARTS
// ============================================
function initOverviewCharts() {
    // Revenue & Orders
    const revCtx = document.getElementById('revenueOrdersChart');
    if (revCtx) {
        const revGradient = revCtx.getContext('2d').createLinearGradient(0, 0, 0, 300);
        revGradient.addColorStop(0, 'rgba(99, 102, 241, 0.3)');
        revGradient.addColorStop(1, 'rgba(99, 102, 241, 0)');
        const ordGradient = revCtx.getContext('2d').createLinearGradient(0, 0, 0, 300);
        ordGradient.addColorStop(0, 'rgba(16, 185, 129, 0.3)');
        ordGradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

        new Chart(revCtx, {
            type: 'line',
            data: {
                labels: dailyData.map(d => { const dt = new Date(d.date); return dt.getDate() + ' ' + dt.toLocaleString('en', {month:'short'}); }),
                datasets: [{
                    label: 'Revenue (₹)',
                    data: dailyData.map(d => d.revenue),
                    borderColor: '#6366f1',
                    backgroundColor: revGradient,
                    fill: true,
                    tension: 0.4,
                    yAxisID: 'y',
                    borderWidth: 2,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                }, {
                    label: 'Orders',
                    data: dailyData.map(d => d.orders),
                    borderColor: '#10b981',
                    backgroundColor: ordGradient,
                    fill: true,
                    tension: 0.4,
                    yAxisID: 'y1',
                    borderWidth: 2,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { labels: { color: '#9ca3af', font: { size: 11 } } },
                    tooltip: {
                        backgroundColor: '#1f2937', titleColor: '#e5e7eb', bodyColor: '#9ca3af',
                        borderColor: '#374151', borderWidth: 1, padding: 12,
                        callbacks: { label: ctx => ctx.dataset.label + ': ' + (ctx.datasetIndex === 0 ? currencyFormat(ctx.raw) : ctx.raw) }
                    }
                },
                scales: {
                    x: { ticks: { color: '#6b7280', font: { size: 10 }, maxRotation: 0, autoSkip: true, maxTicksLimit: 10 }, grid: { color: 'rgba(75,85,99,0.2)' } },
                    y: { position: 'left', ticks: { color: '#6366f1', font: { size: 10 }, callback: v => '₹' + (v/1000) + 'K' }, grid: { color: 'rgba(75,85,99,0.2)' } },
                    y1: { position: 'right', ticks: { color: '#10b981', font: { size: 10 } }, grid: { display: false } },
                },
            }
        });
    }

    // Platform Chart
    const platCtx = document.getElementById('platformChart');
    if (platCtx) {
        const sorted = [...platformData].sort((a,b) => b.revenue - a.revenue);
        new Chart(platCtx, {
            type: 'bar',
            data: {
                labels: sorted.map(p => p.name),
                datasets: [{
                    data: sorted.map(p => p.revenue),
                    backgroundColor: sorted.map(p => p.color + '99'),
                    borderColor: sorted.map(p => p.color),
                    borderWidth: 1,
                    borderRadius: 6,
                }]
            },
            options: {
                indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { backgroundColor: '#1f2937', titleColor: '#e5e7eb', bodyColor: '#9ca3af', borderColor: '#374151', borderWidth: 1, callbacks: { label: ctx => 'Revenue: ' + currencyFormat(ctx.raw) } }
                },
                scales: {
                    x: { ticks: { color: '#6b7280', font: { size: 10 }, callback: v => '₹' + (v/100000) + 'L' }, grid: { color: 'rgba(75,85,99,0.2)' } },
                    y: { ticks: { color: '#d1d5db', font: { size: 11 } }, grid: { display: false } },
                },
            }
        });
    }

    // Best Day
    const dayCtx = document.getElementById('dayChart');
    if (dayCtx) {
        const dayNames = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
        const dayRevenue = [0,0,0,0,0,0,0];
        dailyData.forEach(d => { const day = new Date(d.date).getDay(); dayRevenue[(day + 6) % 7] += d.revenue; });
        const colors = dayRevenue.map((v,i) => v === Math.max(...dayRevenue) ? '#6366f1' : '#374151');
        new Chart(dayCtx, {
            type: 'bar',
            data: {
                labels: dayNames.map(d => d.substring(0,3)),
                datasets: [{ data: dayRevenue, backgroundColor: colors, borderRadius: 6, borderWidth: 0 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1f2937', titleColor: '#e5e7eb', bodyColor: '#9ca3af', borderColor: '#374151', borderWidth: 1, callbacks: { label: ctx => currencyFormat(ctx.raw) } } },
                scales: { x: { ticks: { color: '#9ca3af', font: { size: 11 } }, grid: { display: false } }, y: { ticks: { color: '#6b7280', font: { size: 10 }, callback: v => '₹' + (v/100000) + 'L' }, grid: { color: 'rgba(75,85,99,0.2)' } } }
            }
        });
    }

    // Category Breakdown
    const catCtx = document.getElementById('categoryChart');
    if (catCtx) {
        const categories = {};
        products.forEach(p => {
            if (!categories[p.category]) categories[p.category] = 0;
            categories[p.category] += p.revenue;
        });
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(categories),
                datasets: [{ data: Object.values(categories), backgroundColor: ['#6366f1','#10b981','#f59e0b','#ec4899'], borderWidth: 0, hoverOffset: 8 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '65%',
                plugins: {
                    legend: { position: 'right', labels: { color: '#d1d5db', font: { size: 11 }, padding: 12, usePointStyle: true, pointStyleWidth: 10 } },
                    tooltip: { backgroundColor: '#1f2937', titleColor: '#e5e7eb', bodyColor: '#9ca3af', borderColor: '#374151', borderWidth: 1, callbacks: { label: ctx => ctx.label + ': ' + currencyFormat(ctx.raw) } }
                }
            }
        });
    }
}

// ============================================
// PRODUCTS TAB
// ============================================
let productSortField = 'revenue';
let productSortAsc = false;

function sortProducts(field) {
    if (productSortField === field) { productSortAsc = !productSortAsc; }
    else { productSortField = field; productSortAsc = field === 'name'; }
    initProductsTab();
}

function initProductsTab() {
    // Category Cards
    const categories = {};
    products.forEach(p => {
        if (!categories[p.category]) categories[p.category] = { count: 0, revenue: 0, margin: 0 };
        categories[p.category].count++;
        categories[p.category].revenue += p.revenue;
        categories[p.category].margin += p.margin_pct;
    });
    const catCards = document.getElementById('categoryCards');
    if (catCards && catCards.children.length === 0) {
        const catIcons = {'Fashion':'👕','Groceries':'🛒','Electronics':'📱','Toys':'🧸'};
        const catColors = {'Fashion':'from-pink-500/20 to-rose-500/20 border-pink-500/30','Groceries':'from-emerald-500/20 to-green-500/20 border-emerald-500/30','Electronics':'from-blue-500/20 to-indigo-500/20 border-blue-500/30','Toys':'from-amber-500/20 to-yellow-500/20 border-amber-500/30'};
        catCards.innerHTML = Object.entries(categories).map(([cat, data]) => `
            <div class="bg-gradient-to-br ${catColors[cat]} border rounded-xl p-4">
                <div class="flex items-center gap-2 mb-2"><span class="text-xl">${catIcons[cat]}</span><span class="text-sm font-semibold text-gray-200">${cat}</span></div>
                <p class="text-lg font-bold text-white">${currencyFormat(data.revenue)}</p>
                <div class="flex items-center justify-between mt-2">
                    <span class="text-xs text-gray-400">${data.count} products</span>
                    <span class="text-xs text-emerald-400">${(data.margin / data.count).toFixed(1)}% avg margin</span>
                </div>
            </div>
        `).join('');
    }

    // Products Table
    const sorted = [...products].sort((a, b) => {
        let va = a[productSortField], vb = b[productSortField];
        if (typeof va === 'string') return productSortAsc ? va.localeCompare(vb) : vb.localeCompare(va);
        return productSortAsc ? va - vb : vb - va;
    });

    const tbody = document.getElementById('productsTableBody');
    if (tbody) {
        tbody.innerHTML = sorted.map((p, i) => `
            <tr class="hover:bg-gray-700/20 transition-colors">
                <td class="px-4 py-3 text-gray-500 text-xs">${i + 1}</td>
                <td class="px-4 py-3 text-gray-200 font-medium">${p.name}</td>
                <td class="px-4 py-3"><span class="text-xs px-2 py-0.5 rounded-full bg-gray-700/50 text-gray-300">${p.category}</span></td>
                <td class="px-4 py-3 text-gray-400">${p.brand}</td>
                <td class="px-4 py-3"><span class="text-xs px-2 py-0.5 rounded-full bg-indigo-500/10 text-indigo-400">${p.platform}</span></td>
                <td class="px-4 py-3 text-right text-gray-300">${indianFormat(p.units_sold)}</td>
                <td class="px-4 py-3 text-right text-white font-medium">${currencyFormat(p.revenue)}</td>
                <td class="px-4 py-3 text-right"><span class="${p.margin_pct >= 20 ? 'text-emerald-400' : p.margin_pct >= 15 ? 'text-amber-400' : 'text-red-400'}">${p.margin_pct}%</span></td>
                <td class="px-4 py-3 text-right"><span class="${p.sell_through_rate >= 70 ? 'text-emerald-400' : p.sell_through_rate >= 50 ? 'text-amber-400' : 'text-red-400'}">${p.sell_through_rate}%</span></td>
            </tr>
        `).join('');
    }

    // Low Performing
    const lowPerf = products.filter(p => p.sell_through_rate < 55);
    const lowTbody = document.getElementById('lowPerfTableBody');
    if (lowTbody) {
        lowTbody.innerHTML = lowPerf.map(p => `
            <tr class="hover:bg-gray-700/20 transition-colors">
                <td class="px-4 py-3 text-gray-200 font-medium">${p.name}</td>
                <td class="px-4 py-3"><span class="text-xs px-2 py-0.5 rounded-full bg-gray-700/50 text-gray-300">${p.category}</span></td>
                <td class="px-4 py-3 text-right text-gray-300">${currencyFormat(p.revenue)}</td>
                <td class="px-4 py-3 text-right ${p.margin_pct < 15 ? 'text-red-400' : 'text-amber-400'}">${p.margin_pct}%</td>
                <td class="px-4 py-3 text-right text-red-400 font-medium">${p.sell_through_rate}%</td>
                <td class="px-4 py-3"><span class="text-xs px-2 py-0.5 rounded-full badge-critical">⚠ Low</span></td>
             </tr>
        `).join('');
        if (lowPerf.length === 0) lowTbody.innerHTML = '<tr><td colspan="6" class="px-4 py-6 text-center text-gray-500 text-sm">No low performing products found 🎉</td></tr>';
    }
}

// ============================================
// PRICING TAB
// ============================================
function calculateMargin() {
    const cost = parseFloat(document.getElementById('calcCost').value);
    const price = parseFloat(document.getElementById('calcPrice').value);
    const resultDiv = document.getElementById('marginResult');
    const detailDiv = document.getElementById('marginDetail');

    if (!cost || !price || price <= 0) {
        resultDiv.innerHTML = '<p class="text-xs text-gray-500 mb-1">Margin</p><p class="text-lg font-bold text-gray-500">—</p>';
        detailDiv.classList.add('hidden');
        return;
    }

    const margin = ((price - cost) / price * 100).toFixed(1);
    const profit = price - cost;
    const isGood = margin >= 15;

    resultDiv.innerHTML = `
        <p class="text-xs text-gray-500 mb-1">Margin</p>
        <p class="text-lg font-bold ${isGood ? 'text-emerald-400' : 'text-red-400'}">${margin}%</p>
        <p class="text-xs mt-1">${isGood ? '✅ Above 15%' : '❌ Below 15%'}</p>
    `;
    resultDiv.className = `bg-gray-900/40 border ${isGood ? 'border-emerald-500/50' : 'border-red-500/50'} rounded-lg p-3 text-center`;

    detailDiv.classList.remove('hidden');
    detailDiv.innerHTML = `
        <div class="bg-gray-900/40 border border-gray-700 rounded-lg p-3 text-center">
            <p class="text-xs text-gray-500">Revenue/Unit</p>
            <p class="text-sm font-bold text-white">${currencyFormat(price)}</p>
        </div>
        <div class="bg-gray-900/40 border border-gray-700 rounded-lg p-3 text-center">
            <p class="text-xs text-gray-500">Profit/Unit</p>
            <p class="text-sm font-bold ${isGood ? 'text-emerald-400' : 'text-red-400'}">${currencyFormat(profit)}</p>
        </div>
        <div class="bg-gray-900/40 border border-gray-700 rounded-lg p-3 text-center">
            <p class="text-xs text-gray-500">Status</p>
            <p class="text-sm font-bold ${isGood ? 'text-emerald-400' : 'text-red-400'}">${isGood ? '✅ Healthy' : '❌ Unprofitable'}</p>
        </div>
    `;
}

let pricingChartsInit = false;
function initPricingCharts() {
    if (pricingChartsInit) return;
    pricingChartsInit = true;

    // Price vs Margin scatter
    const pmCtx = document.getElementById('priceMarginChart');
    if (pmCtx) {
        const catColors = {'Fashion':'#ec4899','Groceries':'#10b981','Electronics':'#6366f1','Toys':'#f59e0b'};
        const datasets = Object.entries(catColors).map(([cat, color]) => ({
            label: cat,
            data: products.filter(p => p.category === cat).map(p => ({x: p.selling_price, y: p.margin_pct, name: p.name})),
            backgroundColor: color + '99',
            borderColor: color,
            borderWidth: 1,
            pointRadius: 6,
            pointHoverRadius: 9,
        }));
        new Chart(pmCtx, {
            type: 'scatter',
            data: { datasets },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: '#9ca3af', font: { size: 11 }, usePointStyle: true } },
                    tooltip: {
                        backgroundColor: '#1f2937', titleColor: '#e5e7eb', bodyColor: '#9ca3af', borderColor: '#374151', borderWidth: 1,
                        callbacks: { title: items => items[0]?.raw?.name || '', label: ctx => `Price: ${currencyFormat(ctx.raw.x)} | Margin: ${ctx.raw.y}%` }
                    }
                },
                scales: {
                    x: { title: { display: true, text: 'Selling Price (₹)', color: '#6b7280' }, ticks: { color: '#6b7280', callback: v => '₹' + indianFormat(v) }, grid: { color: 'rgba(75,85,99,0.2)' } },
                    y: { title: { display: true, text: 'Margin %', color: '#6b7280' }, ticks: { color: '#6b7280', callback: v => v + '%' }, grid: { color: 'rgba(75,85,99,0.2)' }, suggestedMin: 10, suggestedMax: 40 },
                }
            }
        });
    }

    // Margin Distribution
    const mdCtx = document.getElementById('marginDistChart');
    if (mdCtx) {
        const bins = {'10-15%':0,'15-20%':0,'20-25%':0,'25-30%':0,'30-35%':0,'35%+':0};
        products.forEach(p => {
            if (p.margin_pct < 15) bins['10-15%']++;
            else if (p.margin_pct < 20) bins['15-20%']++;
            else if (p.margin_pct < 25) bins['20-25%']++;
            else if (p.margin_pct < 30) bins['25-30%']++;
            else if (p.margin_pct < 35) bins['30-35%']++;
            else bins['35%+']++;
        });
        new Chart(mdCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(bins),
                datasets: [{
                    data: Object.values(bins),
                    backgroundColor: ['#ef444499','#f59e0b99','#eab30899','#22c55e99','#10b98199','#06b6d499'],
                    borderColor: ['#ef4444','#f59e0b','#eab308','#22c55e','#10b981','#06b6d4'],
                    borderWidth: 1,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1f2937', titleColor: '#e5e7eb', bodyColor: '#9ca3af', borderColor: '#374151', borderWidth: 1, callbacks: { label: ctx => ctx.raw + ' products' } } },
                scales: { x: { ticks: { color: '#9ca3af' }, grid: { display: false } }, y: { ticks: { color: '#6b7280', stepSize: 1 }, grid: { color: 'rgba(75,85,99,0.2)' } } }
            }
        });
    }
}

async function fetchPricingRecommendations() {
    const btn = document.getElementById('pricingRecBtn');
    const content = document.getElementById('pricingRecContent');
    btn.textContent = 'Loading...';
    btn.disabled = true;
    content.innerHTML = '<div class="flex items-center justify-center py-8 gap-2"><div class="typing-dot w-2 h-2 bg-indigo-400 rounded-full"></div><div class="typing-dot w-2 h-2 bg-indigo-400 rounded-full"></div><div class="typing-dot w-2 h-2 bg-indigo-400 rounded-full"></div></div>';

    try {
        const formData = new FormData();
        formData.append('action', 'pricing-recommendation');
        const res = await fetch(window.location.href, { method: 'POST', body: formData });
        const data = await res.json();

        if (data.recommendations) {
            content.innerHTML = `<div class="space-y-3">${data.recommendations.map(r => `
                <div class="bg-gray-900/40 border border-gray-700 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-medium text-white">${r.product}</p>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-gray-500 line-through">${currencyFormat(r.current_price)}</span>
                            <span class="text-xs font-medium ${r.suggested_price > r.current_price ? 'text-emerald-400' : 'text-amber-400'}">${currencyFormat(r.suggested_price)}</span>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400">${r.reason}</p>
                </div>
            `).join('')}</div>`;
        }
    } catch (e) {
        content.innerHTML = '<p class="text-sm text-red-400 text-center py-8">Failed to fetch recommendations</p>';
    }

    btn.textContent = 'Get Recommendations';
    btn.disabled = false;
}

// ============================================
// PROMOTIONS TAB
// ============================================
let promosInit = false;
function initPromotionsTab() {
    if (!promosInit) {
        promosInit = true;

        // ROI Chart
        const roiCtx = document.getElementById('promoRoiChart');
        if (roiCtx) {
            const completed = promotionData.filter(p => p.status === 'Completed');
            new Chart(roiCtx, {
                type: 'bar',
                data: {
                    labels: completed.map(p => p.name.length > 20 ? p.name.substring(0,20) + '...' : p.name),
                    datasets: [{
                        label: 'ROI (x)',
                        data: completed.map(p => p.roi),
                        backgroundColor: completed.map(p => p.roi >= 2.5 ? '#10b98199' : p.roi >= 2 ? '#f59e0b99' : '#ef444499'),
                        borderColor: completed.map(p => p.roi >= 2.5 ? '#10b981' : p.roi >= 2 ? '#f59e0b' : '#ef4444'),
                        borderWidth: 1,
                        borderRadius: 6,
                    }, {
                        label: 'Revenue Lift %',
                        data: completed.map(p => p.revenue_lift),
                        backgroundColor: '#6366f166',
                        borderColor: '#6366f1',
                        borderWidth: 1,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { labels: { color: '#9ca3af', font: { size: 11 } } }, tooltip: { backgroundColor: '#1f2937', titleColor: '#e5e7eb', bodyColor: '#9ca3af', borderColor: '#374151', borderWidth: 1 } },
                    scales: { x: { ticks: { color: '#9ca3af', font: { size: 10 } }, grid: { display: false } }, y: { ticks: { color: '#6b7280' }, grid: { color: 'rgba(75,85,99,0.2)' } } }
                }
            });
        }
    }

    // Promo Table
    const ptbody = document.getElementById('promoTableBody');
    if (ptbody && ptbody.children.length === 0) {
        ptbody.innerHTML = promotionData.map(p => `
            <tr class="hover:bg-gray-700/20 transition-colors">
                <td class="px-4 py-3 text-gray-200 font-medium">${p.name}</td>
                <td class="px-4 py-3 text-gray-400">${p.type}</td>
                <td class="px-4 py-3 text-indigo-400">${p.discount}</td>
                <td class="px-4 py-3"><span class="text-xs px-2 py-0.5 rounded-full bg-gray-700/50 text-gray-300">${p.platform}</span></td>
                <td class="px-4 py-3 text-right text-gray-300">${currencyFormat(p.spend)}</td>
                <td class="px-4 py-3 text-right text-emerald-400">+${p.revenue_lift}%</td>
                <td class="px-4 py-3 text-right text-emerald-400">+${p.orders_lift}%</td>
                <td class="px-4 py-3 text-right font-medium ${p.roi >= 2.5 ? 'text-emerald-400' : p.roi >= 2 ? 'text-amber-400' : 'text-red-400'}">${p.roi}x</td>
                <td class="px-4 py-3"><span class="text-xs px-2 py-0.5 rounded-full ${p.status === 'Completed' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30' : 'bg-blue-500/10 text-blue-400 border border-blue-500/30'}">${p.status}</span></td>
            </tr>
        `).join('');
    }

    // Upcoming
    const upcoming = document.getElementById('upcomingPromos');
    if (upcoming && upcoming.children.length === 0) {
        const upcomingPromos = promotionData.filter(p => p.status === 'Upcoming');
        upcoming.innerHTML = upcomingPromos.map(p => `
            <div class="bg-gray-900/40 border border-gray-700 rounded-lg p-4 card-hover">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-sm font-medium text-white">${p.name}</p>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/30">${p.date}</span>
                </div>
                <p class="text-xs text-gray-400 mb-2">${p.type} • ${p.discount} • ${p.platform}</p>
                <p class="text-xs text-gray-500">Duration: ${p.duration}</p>
            </div>
        `).join('');
    }
}

async function fetchPromotionSuggestions() {
    const btn = document.getElementById('promoSugBtn');
    const content = document.getElementById('promoSugContent');
    btn.textContent = 'Loading...';
    btn.disabled = true;
    content.innerHTML = '<div class="flex items-center justify-center py-8 gap-2"><div class="typing-dot w-2 h-2 bg-indigo-400 rounded-full"></div><div class="typing-dot w-2 h-2 bg-indigo-400 rounded-full"></div><div class="typing-dot w-2 h-2 bg-indigo-400 rounded-full"></div></div>';

    try {
        const formData = new FormData();
        formData.append('action', 'promotion-suggestion');
        const res = await fetch(window.location.href, { method: 'POST', body: formData });
        const data = await res.json();

        if (data.suggestions) {
            content.innerHTML = `<div class="grid grid-cols-1 md:grid-cols-2 gap-3">${data.suggestions.map(s => `
                <div class="bg-gray-900/40 border border-gray-700 rounded-lg p-4 card-hover">
                    <h4 class="text-sm font-semibold text-white mb-2">${s.title}</h4>
                    <div class="flex flex-wrap gap-2 mb-2">
                        <span class="text-xs px-2 py-0.5 rounded-full bg-indigo-500/10 text-indigo-400">${s.platform}</span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-amber-500/10 text-amber-400">${s.type}</span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400">ROI ~${s.estimated_roi}</span>
                    </div>
                    <p class="text-xs text-gray-400 mb-2"><strong>Discount:</strong> ${s.discount} • <strong>Timing:</strong> ${s.timing}</p>
                    <p class="text-xs text-gray-500">${s.rationale}</p>
                </div>
            `).join('')}</div>`;
        }
    } catch (e) {
        content.innerHTML = '<p class="text-sm text-red-400 text-center py-8">Failed to fetch suggestions</p>';
    }

    btn.textContent = 'Get Suggestions';
    btn.disabled = false;
}

// ============================================
// INVENTORY TAB
// ============================================
let inventoryInit = false;
function initInventoryTab() {
    const healthy = inventoryData.filter(i => i.status === 'Healthy').length;
    const low = inventoryData.filter(i => i.status === 'Low').length;
    const critical = inventoryData.filter(i => i.status === 'Critical').length;

    document.getElementById('healthyCount').textContent = healthy;
    document.getElementById('lowCount').textContent = low;
    document.getElementById('criticalCount').textContent = critical;

    // Low Stock Table
    const lowStock = inventoryData.filter(i => i.status !== 'Healthy').sort((a,b) => a.days_of_inventory - b.days_of_inventory);
    const ltbody = document.getElementById('lowStockTableBody');
    if (ltbody) {
        ltbody.innerHTML = lowStock.map(i => `
            <tr class="hover:bg-gray-700/20 transition-colors">
                <td class="px-4 py-3 text-gray-200 font-medium">${i.name}</td>
                <td class="px-4 py-3"><span class="text-xs px-2 py-0.5 rounded-full bg-gray-700/50 text-gray-300">${i.category}</span></td>
                <td class="px-4 py-3 text-right text-gray-300">${indianFormat(i.stock_remaining)}</td>
                <td class="px-4 py-3 text-right text-gray-400">${indianFormat(i.reorder_point)}</td>
                <td class="px-4 py-3 text-right font-medium ${i.days_of_inventory < 10 ? 'text-red-400' : 'text-amber-400'}">${i.days_of_inventory}</td>
                <td class="px-4 py-3"><span class="text-xs px-2 py-0.5 rounded-full badge-${i.status.toLowerCase()}">${i.status === 'Critical' ? '🚨 Critical' : '⚠️ Low'}</span></td>
            </tr>
        `).join('');
        if (lowStock.length === 0) ltbody.innerHTML = '<tr><td colspan="6" class="px-4 py-6 text-center text-gray-500 text-sm">All products have healthy stock levels 🎉</td></tr>';
    }

    if (!inventoryInit) {
        inventoryInit = true;

        // DOI by Category Chart
        const doiCtx = document.getElementById('doiChart');
        if (doiCtx) {
            const catDOI = {};
            inventoryData.forEach(i => {
                if (!catDOI[i.category]) catDOI[i.category] = [];
                catDOI[i.category].push(i.days_of_inventory);
            });
            const catAvgDOI = Object.entries(catDOI).map(([cat, vals]) => ({
                category: cat, avg: vals.reduce((a,b) => a+b, 0) / vals.length
            }));
            new Chart(doiCtx, {
                type: 'bar',
                data: {
                    labels: catAvgDOI.map(c => c.category),
                    datasets: [{
                        data: catAvgDOI.map(c => c.avg.toFixed(1)),
                        backgroundColor: catAvgDOI.map(c => c.avg > 25 ? '#ef444499' : c.avg > 18 ? '#f59e0b99' : '#10b98199'),
                        borderColor: catAvgDOI.map(c => c.avg > 25 ? '#ef4444' : c.avg > 18 ? '#f59e0b' : '#10b981'),
                        borderWidth: 1,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1f2937', titleColor: '#e5e7eb', bodyColor: '#9ca3af', borderColor: '#374151', borderWidth: 1, callbacks: { label: ctx => ctx.raw + ' days average' } } },
                    scales: { x: { ticks: { color: '#9ca3af' }, grid: { display: false } }, y: { ticks: { color: '#6b7280', callback: v => v + 'd' }, grid: { color: 'rgba(75,85,99,0.2)' }, title: { display: true, text: 'Days of Inventory', color: '#6b7280' } } }
                }
            });
        }

        // Category Inventory Breakdown
        const ciCtx = document.getElementById('categoryInvChart');
        if (ciCtx) {
            const catStock = {};
            inventoryData.forEach(i => {
                if (!catStock[i.category]) catStock[i.category] = { healthy: 0, low: 0, critical: 0 };
                catStock[i.category][i.status.toLowerCase()]++;
            });
            new Chart(ciCtx, {
                type: 'bar',
                data: {
                    labels: Object.keys(catStock),
                    datasets: [
                        { label: 'Healthy', data: Object.values(catStock).map(v => v.healthy), backgroundColor: '#10b98199', borderColor: '#10b981', borderWidth: 1, borderRadius: 4 },
                        { label: 'Low', data: Object.values(catStock).map(v => v.low), backgroundColor: '#f59e0b99', borderColor: '#f59e0b', borderWidth: 1, borderRadius: 4 },
                        { label: 'Critical', data: Object.values(catStock).map(v => v.critical), backgroundColor: '#ef444499', borderColor: '#ef4444', borderWidth: 1, borderRadius: 4 },
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { labels: { color: '#9ca3af', font: { size: 11 } } }, tooltip: { backgroundColor: '#1f2937', titleColor: '#e5e7eb', bodyColor: '#9ca3af', borderColor: '#374151', borderWidth: 1 } },
                    scales: { x: { stacked: true, ticks: { color: '#9ca3af' }, grid: { display: false } }, y: { stacked: true, ticks: { color: '#6b7280', stepSize: 1 }, grid: { color: 'rgba(75,85,99,0.2)' } } }
                }
            });
        }
    }
}

// ============================================
// AI CHAT
// ============================================
function askQuickQuestion(question) {
    document.getElementById('aiQuestionInput').value = question;
    sendAiQuestion();
}

async function sendAiQuestion() {
    const input = document.getElementById('aiQuestionInput');
    const question = input.value.trim();
    if (!question) return;

    const chatDiv = document.getElementById('chatMessages');
    const apiKey = localStorage.getItem('selytics_api_key') || '';

    // Add user message
    chatDiv.innerHTML += `
        <div class="flex gap-3 justify-end">
            <div class="chat-user px-4 py-3 max-w-[80%]">
                <p class="text-sm text-white">${escapeHtml(question)}</p>
            </div>
            <div class="w-8 h-8 rounded-full bg-gray-600 flex items-center justify-center text-xs flex-shrink-0 text-white font-bold">AU</div>
        </div>
    `;

    // Add typing indicator
    const typingId = 'typing-' + Date.now();
    chatDiv.innerHTML += `
        <div id="${typingId}" class="flex gap-3">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xs flex-shrink-0">🤖</div>
            <div class="chat-ai px-4 py-3">
                <div class="flex items-center gap-2">
                    <div class="typing-dot w-2 h-2 bg-indigo-400 rounded-full"></div>
                    <div class="typing-dot w-2 h-2 bg-indigo-400 rounded-full"></div>
                    <div class="typing-dot w-2 h-2 bg-indigo-400 rounded-full"></div>
                </div>
            </div>
        </div>
    `;
    chatDiv.scrollTop = chatDiv.scrollHeight;
    input.value = '';

    // Disable button
    document.getElementById('aiSendBtn').disabled = true;

    try {
        const formData = new FormData();
        formData.append('action', 'ai-query');
        formData.append('api_key', apiKey);
        formData.append('question', question);

        const res = await fetch(window.location.href, { method: 'POST', body: formData });
        const data = await res.json();

        // Remove typing indicator
        const typingEl = document.getElementById(typingId);
        if (typingEl) typingEl.remove();

        if (data.error) {
            chatDiv.innerHTML += `
                <div class="flex gap-3">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xs flex-shrink-0">🤖</div>
                    <div class="chat-ai px-4 py-3 max-w-[80%]">
                        <p class="text-sm text-red-400">⚠️ ${escapeHtml(data.error)}</p>
                        <p class="text-xs text-gray-500 mt-1">Please go to ⚙️ Settings to add your OpenAI API key.</p>
                    </div>
                </div>
            `;
        } else {
            const formatted = data.response.replace(/\n/g, '<br>').replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/•/g, '<span class="text-indigo-400 mr-1">•</span>');
            chatDiv.innerHTML += `
                <div class="flex gap-3">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xs flex-shrink-0">🤖</div>
                    <div class="chat-ai px-4 py-3 max-w-[80%]">
                        <div class="text-sm text-gray-300 leading-relaxed">${formatted}</div>
                    </div>
                </div>
            `;
        }
    } catch (e) {
        const typingEl = document.getElementById(typingId);
        if (typingEl) typingEl.remove();
        chatDiv.innerHTML += `
            <div class="flex gap-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xs flex-shrink-0">🤖</div>
                <div class="chat-ai px-4 py-3 max-w-[80%]">
                    <p class="text-sm text-red-400">⚠️ Network error. Please check your connection.</p>
                </div>
            </div>
        `;
    }

    chatDiv.scrollTop = chatDiv.scrollHeight;
    document.getElementById('aiSendBtn').disabled = false;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ============================================
// SETTINGS
// ============================================
function loadApiKey() {
    const saved = localStorage.getItem('selytics_api_key');
    if (saved) document.getElementById('apiKeyInput').value = saved;
}

function saveApiKey() {
    const key = document.getElementById('apiKeyInput').value.trim();
    localStorage.setItem('selytics_api_key', key);
    const status = document.getElementById('apiStatus');
    status.classList.remove('hidden');
    if (key) {
        status.innerHTML = '<p class="text-xs text-emerald-400 flex items-center gap-1"><span>✅</span> API key saved successfully!</p>';
    } else {
        status.innerHTML = '<p class="text-xs text-amber-400 flex items-center gap-1"><span>⚠️</span> API key cleared.</p>';
    }
    setTimeout(() => status.classList.add('hidden'), 3000);
}

function toggleApiKeyVisibility() {
    const input = document.getElementById('apiKeyInput');
    input.type = input.type === 'password' ? 'text' : 'password';
}

let isDark = true;
function toggleTheme() {
    isDark = !isDark;
    document.documentElement.classList.toggle('dark', isDark);
    const dot = document.getElementById('themeToggleDot');
    const toggle = document.getElementById('themeToggle');
    if (isDark) {
        dot.style.transform = 'translateX(0)';
        toggle.classList.remove('bg-gray-300');
        toggle.classList.add('bg-gray-600');
        document.body.style.background = '#111827';
        document.body.style.color = '#e5e7eb';
    } else {
        dot.style.transform = 'translateX(28px)';
        toggle.classList.remove('bg-gray-600');
        toggle.classList.add('bg-gray-300');
        document.body.style.background = '#f9fafb';
        document.body.style.color = '#111827';
    }
}

// ============================================
// INIT
// ============================================
document.addEventListener('DOMContentLoaded', () => {
    loadApiKey();
    animateCounters();
    initSparklines();
    initOverviewCharts();
});
</script>
</body>
</html>