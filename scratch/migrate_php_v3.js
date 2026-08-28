const { Client } = require('ssh2');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

const phpScript = `<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$envFile = __DIR__ . '/.env';
if (!file_exists($envFile)) {
    die("No .env file found at: $envFile\n");
}

// Parse .env manually
$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$env = [];
foreach ($lines as $line) {
    if (str_starts_with(trim($line), '#')) continue;
    if (strpos($line, '=') === false) continue;
    [$key, $val] = explode('=', $line, 2);
    $env[trim($key)] = trim($val, " \t\n\r\0\x0B'\"");
}

$host   = $env['DB_HOST']     ?? 'localhost';
$dbname = $env['DB_DATABASE'] ?? '';
$dbuser = $env['DB_USERNAME'] ?? '';
$dbpass = $env['DB_PASSWORD'] ?? '';

echo "Connecting to DB: $dbname as $dbuser\n";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "DB Connected!\n";
} catch(Exception $e) {
    die("DB Error: " . $e->getMessage() . "\n");
}

$sqls = [
    "ALTER TABLE categories ADD COLUMN IF NOT EXISTS is_featured TINYINT(1) NOT NULL DEFAULT 0",
    "UPDATE categories SET is_featured = 1 WHERE parent_id IS NULL AND is_active = 1 LIMIT 4",
    "INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_mission_text', 'At Aadeo Vibes, our mission is to make premium fashion accessible to every Indian household. We believe everyone deserves to feel beautiful and confident through their clothing.', 'text', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = IF(\`value\` = '' OR \`value\` IS NULL, VALUES(\`value\`), \`value\`)",
    "INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_vision_text', 'Our vision is to become India\\'s most trusted online fashion destination — a brand that stands for authenticity, sustainability, and inclusive style.', 'text', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = IF(\`value\` = '' OR \`value\` IS NULL, VALUES(\`value\`), \`value\`)",
    "INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_why_image', '/assets/img/hero-collection.jpg', 'string', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = IF(\`value\` = '' OR \`value\` IS NULL, VALUES(\`value\`), \`value\`)",
    "INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_current_offers_title', 'Current Offers', 'string', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = IF(\`value\` = '' OR \`value\` IS NULL, VALUES(\`value\`), \`value\`)",
    "INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_current_offers_desc', 'Handpicked deals across your favourite categories. Limited time only.', 'string', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = IF(\`value\` = '' OR \`value\` IS NULL, VALUES(\`value\`), \`value\`)",
];

foreach ($sqls as $sql) {
    try {
        $pdo->exec($sql);
        echo "OK: " . substr($sql, 0, 80) . "\n";
    } catch(Exception $e) {
        echo "ERR [" . substr($sql,0,50) . "]: " . $e->getMessage() . "\n";
    }
}
echo "\nAll done!\n";
`;

function uploadAndRun(content, remoteFile, conn) {
    return new Promise((resolve, reject) => {
        conn.sftp((err, sftp) => {
            if (err) return reject(err);
            const stream = sftp.createWriteStream(remoteFile);
            stream.on('close', () => {
                conn.exec(`php ${remoteFile}`, (err2, exStream) => {
                    if (err2) return reject(err2);
                    let out = '';
                    exStream.on('data', d => out += d);
                    exStream.stderr.on('data', d => out += '[STDERR] ' + d);
                    exStream.on('close', () => {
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
                const result = await uploadAndRun(phpScript, REMOTE_BASE + '/migrate_v3.php', conn);
                console.log(result || '(empty output)');
                conn.end(); resolve();
            } catch (e) { console.error('Error:', e.message); conn.end(); reject(e); }
        }).on('error', reject)
        .connect({ host: HOST, port: PORT, username: USER, password: PASS });
    });
}
run();
