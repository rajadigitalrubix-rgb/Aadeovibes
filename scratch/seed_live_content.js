const { Client } = require('ssh2');
const conn = new Client();
const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';

conn.on('ready', () => {
    console.log('Client :: ready');
    
    // Using PDO to insert sliders and update settings
    const phpScript = `<?php
    $host = '127.0.0.1';
    $db   = 'u406313474_aadeo';
    $user = 'u406313474_aadeo';
    $pass = 'Gaurav@20221';
    $charset = 'utf8mb4';
    
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        
        // 1. Insert 5 Sliders
        $pdo->exec("TRUNCATE TABLE sliders");
        
        $sliders = [
            [
                'title' => 'Summer Collection 2026',
                'subtitle' => 'Embrace the sunshine with our vibrant new arrivals.',
                'image' => '/assets/img/hero-collection.jpg',
                'link' => '/category/women',
                'button_text' => 'Shop Collection',
                'sort_order' => 1
            ],
            [
                'title' => 'Elegant Ethnic Wear',
                'subtitle' => 'Discover the beauty of traditional craftsmanship.',
                'image' => '/assets/img/category-ethnic.jpg',
                'link' => '/category/women-ethnic',
                'button_text' => 'Explore Now',
                'sort_order' => 2
            ],
            [
                'title' => 'Minimalist Essentials',
                'subtitle' => 'Build your perfect capsule wardrobe today.',
                'image' => '/assets/img/hero-fashion-banner.jpg',
                'link' => '/category/women-tops',
                'button_text' => 'Shop Essentials',
                'sort_order' => 3
            ],
            [
                'title' => 'Evening Glamour',
                'subtitle' => 'Turn heads with our exclusive evening dresses.',
                'image' => '/assets/img/category-dresses.jpg',
                'link' => '/category/women-dresses',
                'button_text' => 'View Dresses',
                'sort_order' => 4
            ],
            [
                'title' => 'Men\\'s Collection',
                'subtitle' => 'Upgrade your everyday style with our new menswear.',
                'image' => '/assets/img/category-men.jpg',
                'link' => '/category/men',
                'button_text' => 'Shop Men\\'s',
                'sort_order' => 5
            ]
        ];
        
        $stmt = $pdo->prepare("INSERT INTO sliders (title, subtitle, image, link, button_text, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($sliders as $s) {
            $stmt->execute([$s['title'], $s['subtitle'], $s['image'], $s['link'], $s['button_text'], $s['sort_order']]);
        }
        echo "Inserted 5 sliders.\\n";
        
        // 2. Update Homepage Settings
        $settings = [
            'home_current_offers_title' => 'Current Offers',
            'home_current_offers_desc' => 'Enjoy up to 50% off on selected items this week. Do not miss out on our biggest clearance sale of the year.',
            'home_current_offers_btn_text' => 'Shop the Sale',
            'home_current_offers_btn_link' => '/shop?sale=1',
            
            'home_mission_text' => 'Our mission is to empower individuals through fashion. We believe that everyone deserves to look and feel their best, which is why we curate high-quality, sustainable clothing that fits every body and every budget.',
            'home_vision_text' => 'We envision a world where fashion is accessible, inclusive, and environmentally conscious. By partnering with ethical manufacturers, we are building a brand that you can wear with pride.',
            'home_mission_image' => '/assets/img/hero-fashion-banner.jpg',
            
            'home_testimonials' => json_encode([
                ['quote' => 'The quality is absolutely stunning. I ordered 3 dresses and each one exceeded my expectations. Will definitely shop again!', 'name' => 'Priya Sharma', 'location' => 'Mumbai, India', 'rating' => 5],
                ['quote' => 'Fast delivery, beautiful packaging, and the fabric is so comfortable. Aadeo Vibes has become my go-to fashion store.',   'name' => 'Rahul Verma',  'location' => 'Delhi, India',   'rating' => 5],
                ['quote' => 'Ordered a kurta set for a wedding and received SO many compliments. The fit guide was accurate and returns were easy.',   'name' => 'Ananya Patel',  'location' => 'Bangalore, India', 'rating' => 5],
            ])
        ];
        
        // No backticks to avoid bash expansion issues if we ever use them, or just rely on standard PDO
        $stmt = $pdo->prepare("INSERT INTO settings (\`key\`, \`value\`) VALUES (?, ?) ON DUPLICATE KEY UPDATE \`value\` = VALUES(\`value\`)");
        foreach ($settings as $k => $v) {
            $stmt->execute([$k, $v]);
        }
        echo "Updated homepage settings.\\n";
        
    } catch (\\PDOException $e) {
        echo "Error: " . $e->getMessage() . "\\n";
    }
    `;
    
    conn.sftp((err, sftp) => {
        if (err) throw err;
        const remoteScript = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/seed_temp.php';
        sftp.writeFile(remoteScript, phpScript, (err) => {
            if (err) throw err;
            conn.exec('php ' + remoteScript, (err, stream) => {
                if (err) throw err;
                stream.on('close', (code, signal) => {
                    console.log('Stream :: close :: code: ' + code);
                    sftp.unlink(remoteScript, () => {
                        conn.end();
                    });
                }).on('data', (data) => {
                    console.log('STDOUT: ' + data);
                }).stderr.on('data', (data) => {
                    console.log('STDERR: ' + data);
                });
            });
        });
    });
}).connect({ host: HOST, port: PORT, username: USER, password: PASS });

