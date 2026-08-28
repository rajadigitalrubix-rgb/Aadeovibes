const { Client } = require('ssh2');
const https = require('https');
const fs = require('fs');
const path = require('path');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

// Use Unsplash Source for high-quality fashion images (free)
const IMAGES = [
    {
        name: 'slider-1.jpg',
        url: 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?w=1920&h=1080&fit=crop&auto=format',
        alt: 'Summer ethnic fashion',
    },
    {
        name: 'slider-2.jpg',
        url: 'https://images.unsplash.com/photo-1583623025817-d180a2221d0a?w=1920&h=1080&fit=crop&auto=format',
        alt: 'Elegant womens wear',
    },
    {
        name: 'slider-3.jpg',
        url: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=1920&h=1080&fit=crop&auto=format',
        alt: 'Modern fashion collection',
    },
    {
        name: 'why-choose-us.jpg',
        url: 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=900&h=1200&fit=crop&auto=format',
        alt: 'Why choose us - happy shoppers',
    },
    {
        name: 'mission-vision.jpg',
        url: 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=900&h=675&fit=crop&auto=format',
        alt: 'Mission and vision',
    },
    {
        name: 'category-women.jpg',
        url: 'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=600&h=800&fit=crop&auto=format',
        alt: 'Women category',
    },
    {
        name: 'category-men.jpg',
        url: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&h=800&fit=crop&auto=format',
        alt: 'Men category',
    },
    {
        name: 'category-ethnic.jpg',
        url: 'https://images.unsplash.com/photo-1594938298603-c8148c4b3668?w=600&h=800&fit=crop&auto=format',
        alt: 'Ethnic wear category',
    },
    {
        name: 'category-kids.jpg',
        url: 'https://images.unsplash.com/photo-1503944583220-79d8926ad5e2?w=600&h=800&fit=crop&auto=format',
        alt: 'Kids category',
    },
];

function downloadBuffer(url) {
    return new Promise((resolve, reject) => {
        const tryGet = (u, redirects) => {
            if (redirects > 5) return reject(new Error('Too many redirects'));
            https.get(u, { headers: { 'User-Agent': 'Mozilla/5.0' } }, res => {
                if (res.statusCode === 301 || res.statusCode === 302) {
                    return tryGet(res.headers.location, redirects + 1);
                }
                if (res.statusCode !== 200) return reject(new Error('HTTP ' + res.statusCode + ' for ' + u));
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

async function run() {
    return new Promise((resolve, reject) => {
        const conn = new Client();
        conn.on('ready', async () => {
            try {
                // Create upload directories
                await execSSH(conn, `mkdir -p ${REMOTE_BASE}/public/uploads/sliders`);
                await execSSH(conn, `mkdir -p ${REMOTE_BASE}/public/assets/img`);

                conn.sftp(async (err, sftp) => {
                    if (err) throw err;

                    for (const img of IMAGES) {
                        console.log(`Downloading: ${img.name}...`);
                        try {
                            const buffer = await downloadBuffer(img.url);
                            const isSlider = img.name.startsWith('slider');
                            const isCategory = img.name.startsWith('category');
                            let remotePath;
                            if (isSlider) remotePath = `${REMOTE_BASE}/public/uploads/sliders/${img.name}`;
                            else remotePath = `${REMOTE_BASE}/public/assets/img/${img.name}`;
                            
                            await uploadBuffer(sftp, buffer, remotePath);
                            console.log(`  ✓ Uploaded (${buffer.length} bytes) → ${remotePath.split('/').slice(-2).join('/')}`);
                        } catch (e) {
                            console.log(`  ✗ Failed: ${e.message}`);
                        }
                    }

                    // Now seed the hero_sliders with these images via PHP
                    const seedPhp = `<?php
$pdo = new PDO("mysql:host=localhost;dbname=u406313474_aadeo;charset=utf8mb4", "u406313474_aadeo", "Aadeovibes1122334455", [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Clear old sliders (only if none exist already for safety)
$count = $pdo->query("SELECT COUNT(*) FROM hero_sliders")->fetchColumn();
if ($count == 0) {
    $sliders = [
        ['Summer Vibes — Ethnic Wear',       'NEW ARRIVALS', '/uploads/sliders/slider-1.jpg', 'Shop Collection', '/shop'],
        ['Elegant & Graceful — Women\'s Wear','TRENDING NOW', '/uploads/sliders/slider-2.jpg', 'Explore Now',    '/category/women'],
        ['Express Yourself — Modern Fashion', 'BEST SELLERS', '/uploads/sliders/slider-3.jpg', 'Shop Now',       '/shop'],
    ];
    $stmt = $pdo->prepare("INSERT INTO hero_sliders (title, subtitle, image_path, button_text, button_link, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
    foreach ($sliders as $i => $s) {
        $stmt->execute([$s[0], $s[1], $s[2], $s[3], $s[4], $i + 1]);
        echo "Inserted slider: " . $s[0] . "\\n";
    }
} else {
    echo "Sliders already exist ($count), skipping insert.\\n";
}

// Update mission image and why image settings
$pdo->exec("UPDATE settings SET \`value\` = '/assets/img/mission-vision.jpg' WHERE \`key\` = 'home_mission_image'");
$pdo->exec("INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_mission_image', '/assets/img/mission-vision.jpg', 'string', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = '/assets/img/mission-vision.jpg'");
$pdo->exec("UPDATE settings SET \`value\` = '/assets/img/why-choose-us.jpg' WHERE \`key\` = 'home_why_image'");
$pdo->exec("INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_why_image', '/assets/img/why-choose-us.jpg', 'string', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = '/assets/img/why-choose-us.jpg'");

echo "Settings updated!\\n";
echo "Done!\\n";
`;
                    const seedPath = `${REMOTE_BASE}/seed_sliders.php`;
                    const seedStream = sftp.createWriteStream(seedPath);
                    await new Promise((res, rej) => {
                        seedStream.on('close', res);
                        seedStream.on('error', rej);
                        seedStream.write(seedPhp);
                        seedStream.end();
                    });
                    
                    const seedResult = await execSSH(conn, `php ${seedPath}`);
                    console.log('\nSeed result:', seedResult);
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
