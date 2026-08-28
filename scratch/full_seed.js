const { Client } = require('ssh2');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

// Sliders table schema: id, title, subtitle, image, link, button_text, sort_order, is_active
const seedPhp = `<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pdo = new PDO("mysql:host=localhost;dbname=u406313474_aadeo;charset=utf8mb4", "u406313474_aadeo", "Aadeovibes1122334455", [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Update existing sliders with proper content & images
$pdo->exec("DELETE FROM sliders");
echo "Cleared old sliders\\n";

$sliders = [
    ['Summer Vibes — Ethnic Wear',       'NEW ARRIVALS',  '/uploads/sliders/slider-1.jpg', '/shop',           'Shop Collection', 1],
    ["Elegant & Graceful — Women's Wear",'TRENDING NOW',  '/uploads/sliders/slider-2.jpg', '/category/women', 'Explore Now',     2],
    ['Express Yourself — Modern Fashion','BEST SELLERS',  '/uploads/sliders/slider-3.jpg', '/shop',           'Shop Now',        3],
];

$stmt = $pdo->prepare("INSERT INTO sliders (title, subtitle, image, link, button_text, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
foreach ($sliders as $s) {
    $stmt->execute([$s[0], $s[1], $s[2], $s[3], $s[4], $s[5]]);
    echo "Inserted: " . $s[0] . "\\n";
}

// Mark 4th category as featured
$pdo->exec("UPDATE categories SET is_featured = 1 WHERE id = 4 LIMIT 1");
// Check which categories are now featured
$cats = $pdo->query("SELECT id, name, is_featured FROM categories WHERE is_featured = 1")->fetchAll(PDO::FETCH_ASSOC);
echo "\\nFeatured categories:\\n";
foreach ($cats as $c) echo "  [{$c['id']}] {$c['name']}\\n";

// Upsert all homepage settings
$settings = [
    ['home_mission_text', 'At Aadeo Vibes, our mission is to make premium fashion accessible to every Indian household. We believe everyone deserves to feel beautiful and confident through their clothing.', 'text'],
    ['home_vision_text', "Our vision is to become India's most trusted online fashion destination — a brand that stands for authenticity, sustainability, and inclusive style.", 'text'],
    ['home_why_image', '/assets/img/why-choose-us.jpg', 'string'],
    ['home_mission_image', '/assets/img/mission-vision.jpg', 'string'],
    ['home_current_offers_title', 'Current Offers', 'string'],
    ['home_current_offers_desc', 'Handpicked deals across your favourite categories. Limited time only.', 'string'],
    ['home_why_title', 'Why Choose Aadeo Vibes?', 'string'],
    ['home_why_point_1', 'Premium quality fabrics sourced from across India', 'string'],
    ['home_why_point_2', 'Free shipping on orders above ₹999', 'string'],
    ['home_why_point_3', '30-day hassle-free returns & exchanges', 'string'],
    ['home_why_point_4', '100% authentic products, no counterfeits', 'string'],
    ['home_testimonials_title', 'What Our Customers Say', 'string'],
    ['home_featured_title', 'Featured Collection', 'string'],
    ['home_featured_desc', 'Curated picks from our latest season — a blend of elegance, comfort, and style.', 'string'],
];

$stmt = $pdo->prepare("INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES (?, ?, ?, 'homepage') ON DUPLICATE KEY UPDATE \`value\` = VALUES(\`value\`)");
foreach ($settings as $s) {
    $stmt->execute([$s[0], $s[1], $s[2]]);
    echo "Setting upserted: " . $s[0] . "\\n";
}

echo "\\nAll done!\\n";
`;

function execSSH(conn, cmd) {
    return new Promise((resolve, reject) => {
        conn.exec(cmd, (err, stream) => {
            if (err) return reject(err);
            let out = '';
            stream.on('data', d => out += d);
            stream.stderr.on('data', d => out += d);
            stream.on('close', () => resolve(out));
        });
    });
}

async function run() {
    return new Promise((resolve, reject) => {
        const conn = new Client();
        conn.on('ready', () => {
            conn.sftp((err, sftp) => {
                if (err) return reject(err);
                const remotePath = REMOTE_BASE + '/full_seed.php';
                const stream = sftp.createWriteStream(remotePath);
                stream.on('close', async () => {
                    const out = await execSSH(conn, `php ${remotePath}`);
                    console.log(out);
                    sftp.unlink(remotePath, () => { conn.end(); resolve(); });
                });
                stream.write(seedPhp);
                stream.end();
            });
        }).on('error', reject)
        .connect({ host: HOST, port: PORT, username: USER, password: PASS });
    });
}
run();
