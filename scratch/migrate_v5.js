const { Client } = require('ssh2');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

const phpScript = `<?php
// Use hardcoded DB creds from known .env
$host   = 'localhost';
$dbname = 'u406313474_aadeo';
$dbuser = 'u406313474_aadeo';
$dbpass = 'Aadeovibes1122334455';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo "Connected!\\n";
} catch(Exception $e) {
    die("FAIL: " . $e->getMessage() . "\\n");
}

$sqls = [
    "ALTER TABLE categories ADD COLUMN IF NOT EXISTS is_featured TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Featured in offers section'",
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
        echo "OK: " . substr($sql, 0, 60) . "\\n";
    } catch(Exception $e) {
        echo "ERR: " . $e->getMessage() . "\\n";
    }
}
echo "\\nAll done!\\n";
`;

function execSSH(conn, cmd) {
    return new Promise((resolve, reject) => {
        conn.exec(cmd, (err, stream) => {
            if (err) return reject(err);
            let out = '', errOut = '';
            stream.on('data', d => out += d);
            stream.stderr.on('data', d => errOut += d);
            stream.on('close', () => resolve({ out, errOut }));
        });
    });
}

async function run() {
    return new Promise((resolve, reject) => {
        const conn = new Client();
        conn.on('ready', () => {
            conn.sftp((err, sftp) => {
                if (err) return reject(err);
                const remotePath = REMOTE_BASE + '/migv5.php';
                const stream = sftp.createWriteStream(remotePath);
                stream.on('close', async () => {
                    const r = await execSSH(conn, `php ${remotePath}`);
                    console.log(r.out);
                    if (r.errOut) console.log('STDERR:', r.errOut);
                    sftp.unlink(remotePath, () => { conn.end(); resolve(); });
                });
                stream.write(phpScript);
                stream.end();
            });
        }).on('error', reject)
        .connect({ host: HOST, port: PORT, username: USER, password: PASS });
    });
}
run();
