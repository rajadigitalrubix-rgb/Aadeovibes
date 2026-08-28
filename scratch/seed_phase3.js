const { Client } = require('ssh2');
const conn = new Client();
const REMOTE_PHP = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

conn.on('ready', () => {
    const phpCode = `
require '${REMOTE_PHP}/config/database.php';
$pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);

// Seed collections
$pdo->exec("INSERT IGNORE INTO collections (id,name,slug,type,is_active,sort_order) VALUES
(1,'Occasional Wear','occasional-wear','occasional_wear',1,1),
(2,'Night Wear','night-wear','night_wear',1,2),
(3,'Day Wear','day-wear','day_wear',1,3),
(4,'Party Wear','party-wear','party_wear',1,4),
(5,'Ethnic Wear','ethnic-wear','ethnic_wear',1,5)");

// Seed current offers
$pdo->exec("INSERT IGNORE INTO current_offers (id,title,discount_text,link,sort_order,is_active) VALUES
(1,'Women Ethnic Festive Sale','Up to 50% OFF','/category/women',1,1),
(2,'Mens Casual Collection','Up to 40% OFF','/category/men',2,1),
(3,'Kids Fashion Week','Up to 35% OFF','/category/kids',3,1),
(4,'Accessories Bonanza','Up to 30% OFF','/shop',4,1)");

// Seed social settings (using INSERT ... ON DUPLICATE KEY UPDATE)
$socials = [
    'social_instagram' => 'https://www.instagram.com/aadeovibes',
    'social_facebook'  => 'https://www.facebook.com/aadeovibes',
    'social_pinterest' => 'https://www.pinterest.com/aadeovibes',
    'social_youtube'   => 'https://www.youtube.com/@aadeovibes',
    'social_twitter'   => 'https://x.com/aadeovibes',
    'site_logo'        => '',
];
$stmt = $pdo->prepare("INSERT INTO settings (\`key\`,\`value\`) VALUES (?,?) ON DUPLICATE KEY UPDATE \`value\`=VALUES(\`value\`)");
foreach ($socials as $k => $v) {
    try { $stmt->execute([$k, $v]); } catch (Exception $e) { /* Column may differ */ }
}

echo "Collections: " . $pdo->query("SELECT COUNT(*) FROM collections")->fetchColumn() . PHP_EOL;
echo "Offers: " . $pdo->query("SELECT COUNT(*) FROM current_offers")->fetchColumn() . PHP_EOL;
echo "Done!" . PHP_EOL;
`;
    // Write PHP via sftp then execute
    conn.sftp((err, sftp) => {
        if (err) throw err;
        const tmpFile = '/tmp/seed_phase3_' + Date.now() + '.php';
        const buf = Buffer.from(`<?php\n${phpCode}`);
        sftp.open(tmpFile, 'w', (e, fd) => {
            if (e) throw e;
            sftp.write(fd, buf, 0, buf.length, 0, (we) => {
                sftp.close(fd, () => {
                    if (we) throw we;
                    conn.exec(`php ${tmpFile} && rm -f ${tmpFile}`, (e2, stream) => {
                        if (e2) throw e2;
                        let out = '';
                        stream.on('data', d => out += d);
                        stream.stderr.on('data', d => out += '[ERR] ' + d);
                        stream.on('close', () => {
                            console.log('RESULT:\n', out);
                            conn.end();
                        });
                    });
                });
            });
        });
    });
}).connect({ host:'147.93.23.184', port:65002, username:'u406313474', password:'Gaurav@20221' });
