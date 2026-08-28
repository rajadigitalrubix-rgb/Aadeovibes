const { Client } = require('ssh2');
const https = require('https');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

function downloadBuffer(url) {
    return new Promise((resolve, reject) => {
        const tryGet = (u, redirects) => {
            if (redirects > 5) return reject(new Error('Too many redirects'));
            https.get(u, { headers: { 'User-Agent': 'Mozilla/5.0' } }, res => {
                if (res.statusCode === 301 || res.statusCode === 302) return tryGet(res.headers.location, redirects + 1);
                if (res.statusCode !== 200) return reject(new Error('HTTP ' + res.statusCode));
                const chunks = [];
                res.on('data', c => chunks.push(c));
                res.on('end', () => resolve(Buffer.concat(chunks)));
                res.on('error', reject);
            }).on('error', reject);
        };
        tryGet(url, 0);
    });
}

async function uploadBuffer(sftp, buffer, remotePath) {
    return new Promise((resolve, reject) => {
        const stream = sftp.createWriteStream(remotePath);
        stream.on('close', resolve);
        stream.on('error', reject);
        stream.write(buffer);
        stream.end();
    });
}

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

const seedPhp = `<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$pdo = new PDO("mysql:host=localhost;dbname=u406313474_aadeo;charset=utf8mb4", "u406313474_aadeo", "Aadeovibes1122334455", [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Check what table exists
$tables = $pdo->query("SHOW TABLES LIKE '%slider%'")->fetchAll(PDO::FETCH_COLUMN);
echo "Slider tables: " . implode(", ", $tables) . "\n";

// Also check for banners or hero tables
$tables2 = $pdo->query("SHOW TABLES LIKE '%banner%'")->fetchAll(PDO::FETCH_COLUMN);
echo "Banner tables: " . implode(", ", $tables2) . "\n";

$tables3 = $pdo->query("SHOW TABLES LIKE '%hero%'")->fetchAll(PDO::FETCH_COLUMN);
echo "Hero tables: " . implode(", ", $tables3) . "\n";

// Show all tables
$allTables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
echo "All tables: " . implode(", ", $allTables) . "\n";
`;

async function run() {
    return new Promise((resolve, reject) => {
        const conn = new Client();
        conn.on('ready', async () => {
            try {
                // Upload missing ethnic category image with different URL
                console.log('Uploading category-ethnic.jpg...');
                const ethnicBuf = await downloadBuffer('https://images.unsplash.com/photo-1583623025817-d180a2221d0a?w=600&h=800&fit=crop&auto=format&q=80');
                conn.sftp(async (err, sftp) => {
                    if (err) throw err;
                    await uploadBuffer(sftp, ethnicBuf, `${REMOTE_BASE}/public/assets/img/category-ethnic.jpg`);
                    console.log(`  ✓ category-ethnic.jpg (${ethnicBuf.length} bytes)`);

                    // Upload seed script
                    const seedPath = `${REMOTE_BASE}/seed_check.php`;
                    const stream = sftp.createWriteStream(seedPath);
                    await new Promise((res, rej) => {
                        stream.on('close', res);
                        stream.on('error', rej);
                        stream.write(seedPhp);
                        stream.end();
                    });

                    const seedOut = await execSSH(conn, `php ${seedPath}`);
                    console.log('\nDB Tables Check:\n', seedOut);
                    sftp.unlink(seedPath, () => {});

                    conn.end();
                    resolve();
                });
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
