const { Client } = require('ssh2');
const conn = new Client();

conn.on('ready', () => {
    const php = `<?php
$pdo = new PDO('mysql:host=localhost;dbname=u406313474_aadeo;charset=utf8mb4', 'u406313474_aadeo', 'Aadeovibes1122334455', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);

// Show existing tables first
echo "=== Current Tables ===\\n";
foreach($pdo->query("SHOW TABLES") as $r) echo $r[0]."\\n";

// Create collections table
$pdo->exec("CREATE TABLE IF NOT EXISTS \`collections\` (
    \`id\`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    \`name\`        VARCHAR(191) NOT NULL,
    \`slug\`        VARCHAR(191) NOT NULL,
    \`type\`        VARCHAR(50) NOT NULL DEFAULT 'day_wear',
    \`is_active\`   TINYINT(1) NOT NULL DEFAULT 1,
    \`sort_order\`  INT NOT NULL DEFAULT 0,
    \`created_at\`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    \`updated_at\`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (\`id\`),
    UNIQUE KEY \`uk_collections_slug\` (\`slug\`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
echo "OK: collections\\n";

// Create collection_products table
$pdo->exec("CREATE TABLE IF NOT EXISTS \`collection_products\` (
    \`collection_id\` INT UNSIGNED NOT NULL,
    \`product_id\`    INT UNSIGNED NOT NULL,
    PRIMARY KEY (\`collection_id\`, \`product_id\`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
echo "OK: collection_products\\n";

// Create current_offers table
$pdo->exec("CREATE TABLE IF NOT EXISTS \`current_offers\` (
    \`id\`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    \`title\`         VARCHAR(191) NOT NULL,
    \`category_id\`   INT UNSIGNED DEFAULT NULL,
    \`product_id\`    INT UNSIGNED DEFAULT NULL,
    \`discount_text\` VARCHAR(100) NOT NULL DEFAULT 'Up to 40% OFF',
    \`image\`         VARCHAR(512) DEFAULT NULL,
    \`link\`          VARCHAR(512) DEFAULT NULL,
    \`sort_order\`    INT NOT NULL DEFAULT 0,
    \`is_active\`     TINYINT(1) NOT NULL DEFAULT 1,
    \`created_at\`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    \`updated_at\`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (\`id\`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
echo "OK: current_offers\\n";

// Seed collections
$pdo->exec("INSERT IGNORE INTO \`collections\` (id,name,slug,type,is_active,sort_order) VALUES
(1,'Occasional Wear','occasional-wear','occasional_wear',1,1),
(2,'Night Wear','night-wear','night_wear',1,2),
(3,'Day Wear','day-wear','day_wear',1,3),
(4,'Party Wear','party-wear','party_wear',1,4),
(5,'Ethnic Wear','ethnic-wear','ethnic_wear',1,5)");
echo "Seeded collections: ".$pdo->query("SELECT COUNT(*) FROM collections")->fetchColumn()."\\n";

// Seed current_offers
$pdo->exec("INSERT IGNORE INTO \`current_offers\` (id,title,discount_text,link,sort_order,is_active) VALUES
(1,'Women Ethnic Festive Sale','Up to 50% OFF','/category/women',1,1),
(2,'Mens Casual Collection','Up to 40% OFF','/category/men',2,1),
(3,'Kids Fashion Week','Up to 35% OFF','/category/kids',3,1),
(4,'Accessories Bonanza','Up to 30% OFF','/shop',4,1)");
echo "Seeded offers: ".$pdo->query("SELECT COUNT(*) FROM current_offers")->fetchColumn()."\\n";

// Add social settings
$socials = [
    'social_instagram' => 'https://www.instagram.com/aadeovibes',
    'social_facebook'  => 'https://www.facebook.com/aadeovibes',
    'social_pinterest' => 'https://www.pinterest.com/aadeovibes',
    'social_youtube'   => 'https://www.youtube.com/@aadeovibes',
    'social_twitter'   => 'https://x.com/aadeovibes',
    'site_logo'        => ''
];
$chk = $pdo->query("SHOW COLUMNS FROM settings LIKE 'group'")->rowCount() > 0;
foreach($socials as $k=>$v) {
    try {
        if($chk) {
            $pdo->exec("INSERT INTO settings (\`key\`,\`value\`,\`group\`) VALUES ('$k','$v','social') ON DUPLICATE KEY UPDATE \`value\`=VALUES(\`value\`)");
        } else {
            $pdo->exec("INSERT INTO settings (\`key\`,\`value\`) VALUES ('$k','$v') ON DUPLICATE KEY UPDATE \`value\`=VALUES(\`value\`)");
        }
    } catch(Exception $e) { echo "Settings err $k: ".$e->getMessage()."\\n"; }
}
echo "Social settings seeded\\n";
echo "=== MIGRATION COMPLETE ===\\n";
`;

    conn.sftp((err, sftp) => {
        if (err) throw err;
        const tmpFile = '/tmp/aadeo_migrate_final.php';
        const buf = Buffer.from(php);
        sftp.open(tmpFile, 'w', (e, fd) => {
            if (e) throw e;
            sftp.write(fd, buf, 0, buf.length, 0, (we) => {
                sftp.close(fd, () => {
                    if (we) throw we;
                    conn.exec(`php ${tmpFile} && rm -f ${tmpFile}`, (e2, stream) => {
                        if (e2) throw e2;
                        let out = '';
                        stream.on('data', d => out += d);
                        stream.stderr.on('data', d => out += '[ERR] '+d);
                        stream.on('close', () => {
                            console.log(out);
                            conn.end();
                        });
                    });
                });
            });
        });
    });
}).connect({ host:'147.93.23.184', port:65002, username:'u406313474', password:'Gaurav@20221' });
