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

// Update categories with real images
$pdo->exec("UPDATE categories SET image = '/assets/img/category-women.jpg' WHERE slug = 'women'");
$pdo->exec("UPDATE categories SET image = '/assets/img/category-men.jpg' WHERE slug = 'men'");
$pdo->exec("UPDATE categories SET image = '/assets/img/category-ethnic.jpg' WHERE slug = 'accessories'");
$pdo->exec("UPDATE categories SET image = '/assets/img/category-kids.jpg' WHERE slug = 'kids' OR name LIKE '%kid%'");

// Update any other categories that are featured with a fallback
$pdo->exec("UPDATE categories SET image = '/assets/img/category-women.jpg' WHERE is_featured = 1 AND image IS NULL");

echo "Categories updated!\\n";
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
                const remotePath = REMOTE_BASE + '/update_cats.php';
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
