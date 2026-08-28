/**
 * Verify and run Phase 3 migration directly
 */
const { Client } = require('ssh2');

const SSH = { host:'147.93.23.184', port:65002, username:'u406313474', password:'Gaurav@20221' };

function exec(conn, cmd) {
    return new Promise((res,rej) => {
        conn.exec(cmd, (err, stream) => {
            if (err) return rej(err);
            let out = '';
            stream.on('data', d => out += d);
            stream.stderr.on('data', d => out += d);
            stream.on('close', () => res(out.trim()));
        });
    });
}

async function main() {
    const conn = new Client();
    await new Promise((r,j) => conn.on('ready',r).on('error',j).connect(SSH));
    console.log('Connected\n');

    // Check if tables exist
    const checkCmd = `php -r "
require '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/config/database.php';
\\$pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS);
\\$tables = ['collections','collection_products','current_offers'];
foreach(\\$tables as \\$t) {
    \\$r = \\$pdo->query(\"SHOW TABLES LIKE '\\$t'\");
    echo \\$t . ': ' . (\\$r->rowCount() ? 'EXISTS' : 'MISSING') . PHP_EOL;
}
"`;
    const checkOut = await exec(conn, checkCmd);
    console.log('Table check:\n', checkOut);

    // Run migration if tables missing
    if (checkOut.includes('MISSING')) {
        console.log('\nRunning migration SQL directly...');
        const migrationSQL = [
            "CREATE TABLE IF NOT EXISTS `collections` (`id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `name` VARCHAR(191) NOT NULL, `slug` VARCHAR(191) NOT NULL, `type` VARCHAR(50) NOT NULL DEFAULT 'day_wear', `is_active` TINYINT(1) NOT NULL DEFAULT 1, `sort_order` INT NOT NULL DEFAULT 0, `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, PRIMARY KEY (`id`), UNIQUE KEY `uk_collections_slug` (`slug`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `collection_products` (`collection_id` INT UNSIGNED NOT NULL, `product_id` INT UNSIGNED NOT NULL, PRIMARY KEY (`collection_id`, `product_id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `current_offers` (`id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `title` VARCHAR(191) NOT NULL, `category_id` INT UNSIGNED DEFAULT NULL, `product_id` INT UNSIGNED DEFAULT NULL, `discount_text` VARCHAR(100) NOT NULL DEFAULT 'Up to 40% OFF', `image` VARCHAR(512) DEFAULT NULL, `link` VARCHAR(512) DEFAULT NULL, `sort_order` INT NOT NULL DEFAULT 0, `is_active` TINYINT(1) NOT NULL DEFAULT 1, `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "INSERT IGNORE INTO `collections` (`id`,`name`,`slug`,`type`,`is_active`,`sort_order`) VALUES (1,'Occasional Wear','occasional-wear','occasional_wear',1,1),(2,'Night Wear','night-wear','night_wear',1,2),(3,'Day Wear','day-wear','day_wear',1,3),(4,'Party Wear','party-wear','party_wear',1,4),(5,'Ethnic Wear','ethnic-wear','ethnic_wear',1,5)",
            "INSERT IGNORE INTO `current_offers` (`id`,`title`,`discount_text`,`link`,`sort_order`,`is_active`) VALUES (1,'Women''s Ethnic — Festive Sale','Up to 50% OFF','/category/women',1,1),(2,'Men''s Casual Collection','Up to 40% OFF','/category/men',2,1),(3,'Kids Fashion Week','Up to 35% OFF','/category/kids',3,1),(4,'Accessories Bonanza','Up to 30% OFF','/shop',4,1)",
            "INSERT IGNORE INTO `settings` (`key`,`value`) VALUES ('social_instagram',''),('social_facebook',''),('social_pinterest',''),('social_youtube',''),('social_twitter',''),('site_logo','') ON DUPLICATE KEY UPDATE `key`=`key`"
        ];
        
        for (const sql of migrationSQL) {
            const phpCmd = `php -r "require '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/config/database.php'; try { \\$pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]); \\$pdo->exec(base64_decode('${Buffer.from(sql).toString('base64')}')); echo 'OK'; } catch(Exception \\$e){ echo 'ERR:'.\$e->getMessage(); }"`;
            const r = await exec(conn, phpCmd);
            console.log(sql.substring(0,60) + '... =>', r);
        }
    } else {
        console.log('✅ All tables already exist!');
    }

    // Verify final state
    const countCmd = `php -r "
require '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/config/database.php';
\\$pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS);
echo 'collections: '.\\$pdo->query('SELECT COUNT(*) FROM collections')->fetchColumn().PHP_EOL;
echo 'current_offers: '.\\$pdo->query('SELECT COUNT(*) FROM current_offers')->fetchColumn().PHP_EOL;
"`;
    console.log('\nRow counts:');
    console.log(await exec(conn, countCmd));

    conn.end();
}
main().catch(e => console.error('FATAL:', e.message));
