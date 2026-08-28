const { Client } = require('ssh2');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

const seedPhp = `<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pdo = new PDO("mysql:host=localhost;dbname=u406313474_aadeo;charset=utf8mb4", "u406313474_aadeo", "Aadeovibes1122334455", [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Describe sliders table
$cols = $pdo->query("DESCRIBE sliders")->fetchAll(PDO::FETCH_ASSOC);
echo "Sliders columns:\\n";
foreach ($cols as $c) echo "  " . $c['Field'] . " (" . $c['Type'] . ")\\n";

// Check current count
$count = $pdo->query("SELECT COUNT(*) FROM sliders")->fetchColumn();
echo "\\nCurrent slider count: $count\\n";

if ($count == 0) {
    $sliders = [
        ['Summer Vibes — Ethnic Wear',       'NEW ARRIVALS', '/uploads/sliders/slider-1.jpg', 'Shop Collection', '/shop', 1],
        ['Elegant & Graceful — Women\\'s Wear','TRENDING NOW', '/uploads/sliders/slider-2.jpg', 'Explore Now',    '/category/women', 2],
        ['Express Yourself — Modern Fashion', 'BEST SELLERS', '/uploads/sliders/slider-3.jpg', 'Shop Now',       '/shop', 3],
    ];
    // Try with all common column names
    $stmt = $pdo->prepare("INSERT INTO sliders (title, subtitle, image_path, button_text, button_link, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
    foreach ($sliders as $s) {
        try {
            $stmt->execute([$s[0], $s[1], $s[2], $s[3], $s[4], $s[5]]);
            echo "Inserted: " . $s[0] . "\\n";
        } catch (Exception $e) {
            echo "Error inserting: " . $e->getMessage() . "\\n";
        }
    }
}

// Also check settings for mission/why
$settings = $pdo->query("SELECT \`key\`, \`value\` FROM settings WHERE \`group\` = 'homepage'")->fetchAll(PDO::FETCH_KEY_PAIR);
echo "\\nHomepage settings:\\n";
foreach ($settings as $k => $v) echo "  $k: " . substr($v, 0, 60) . "\\n";

// Describe categories for is_featured
$cats = $pdo->query("SELECT id, name, is_featured, is_active FROM categories LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
echo "\\nCategories (first 10):\\n";
foreach ($cats as $c) echo "  [{$c['id']}] {$c['name']} featured={$c['is_featured']} active={$c['is_active']}\\n";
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
                const remotePath = REMOTE_BASE + '/seed_sliders_final.php';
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
