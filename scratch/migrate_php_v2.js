const { Client } = require('ssh2');
const fs = require('fs');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

// We'll upload a PHP script to the server and run it via SSH (exec php)
const phpScript = `<?php
// Load autoloader and DB connection from the app
define('ROOT_PATH', __DIR__);
define('APP_PATH',  ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('STORAGE_PATH', ROOT_PATH . '/storage');

require ROOT_PATH . '/vendor/autoload.php';

$dotenv = Dotenv\\Dotenv::createImmutable(ROOT_PATH);
$dotenv->load();

$host = $_ENV['DB_HOST'] ?? 'localhost';
$db   = $_ENV['DB_DATABASE'] ?? 'u406313474_aadeo';
$u    = $_ENV['DB_USERNAME'] ?? 'u406313474_aadeo';
$p    = $_ENV['DB_PASSWORD'] ?? '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $u, $p, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "DB Connected\\n";
} catch(Exception $e) {
    die("DB Error: " . $e->getMessage() . "\\n");
}

$sqls = [
    // Add is_featured column
    "ALTER TABLE categories ADD COLUMN IF NOT EXISTS is_featured TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Show in current offers section'",
    
    // Mark top categories as featured
    "UPDATE categories SET is_featured = 1 WHERE parent_id IS NULL AND is_active = 1 LIMIT 4",
    
    // Mission text
    "INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_mission_text', 'At Aadeo Vibes, our mission is to make premium fashion accessible to every Indian household. We believe every woman and man deserves to feel beautiful and confident through their clothing — without compromising on quality or breaking the bank.', 'text', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = IF(\`value\` = '' OR \`value\` IS NULL, VALUES(\`value\`), \`value\`)",
    
    // Vision text
    "INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_vision_text', 'Our vision is to become India\\'s most trusted online fashion destination — a brand that stands for authenticity, sustainability, and inclusive style. We see a future where Aadeo Vibes is the first name that comes to mind when Indians think of fashion.', 'text', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = IF(\`value\` = '' OR \`value\` IS NULL, VALUES(\`value\`), \`value\`)",
    
    // Why image placeholder
    "INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_why_image', '/assets/img/hero-collection.jpg', 'string', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = IF(\`value\` = '' OR \`value\` IS NULL, VALUES(\`value\`), \`value\`)",
    
    // Current offers title
    "INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_current_offers_title', 'Current Offers', 'string', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = IF(\`value\` = '' OR \`value\` IS NULL, VALUES(\`value\`), \`value\`)",
    
    // Current offers desc
    "INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_current_offers_desc', 'Handpicked deals across your favourite categories. Limited time only.', 'string', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = IF(\`value\` = '' OR \`value\` IS NULL, VALUES(\`value\`), \`value\`)",
];

foreach ($sqls as $sql) {
    try {
        $pdo->exec($sql);
        echo "OK: " . substr($sql, 0, 60) . "...\\n";
    } catch(Exception $e) {
        echo "ERR: " . $e->getMessage() . "\\n";
    }
}

echo "\\nDone!\\n";
`;

function uploadAndRun(content, remoteFile, conn) {
    return new Promise((resolve, reject) => {
        conn.sftp((err, sftp) => {
            if (err) return reject(err);
            const stream = sftp.createWriteStream(remoteFile);
            stream.on('close', () => {
                // Run the PHP script
                conn.exec(`php ${remoteFile}`, (err2, exStream) => {
                    if (err2) return reject(err2);
                    let out = '';
                    exStream.on('data', d => out += d);
                    exStream.stderr.on('data', d => out += '[STDERR] ' + d);
                    exStream.on('close', () => {
                        // Clean up
                        sftp.unlink(remoteFile, () => {});
                        resolve(out);
                    });
                });
            });
            stream.write(content);
            stream.end();
        });
    });
}

async function run() {
    return new Promise((resolve, reject) => {
        const conn = new Client();
        conn.on('ready', async () => {
            try {
                const result = await uploadAndRun(phpScript, REMOTE_BASE + '/migrate_temp_v2.php', conn);
                console.log(result);
                conn.end();
                resolve();
            } catch (e) {
                console.error('Error:', e.message);
                conn.end();
                reject(e);
            }
        }).on('error', reject)
        .connect({ host: HOST, port: PORT, username: USER, password: PASS });
    });
}

run();
