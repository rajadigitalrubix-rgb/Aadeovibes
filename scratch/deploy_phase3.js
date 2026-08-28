/**
 * Deploy Phase 3 — Password auth version
 * Uploads all Phase 3 files + runs DB migration
 */
const { Client } = require('ssh2');
const fs   = require('fs');
const path = require('path');

const SSH_CONFIG = {
    host:     '147.93.23.184',
    port:     65002,
    username: 'u406313474',
    password: 'Gaurav@20221',
};

const REMOTE_BASE  = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';
const LOCAL_BASE   = path.join(__dirname, '..');

const FILES = [
    'app/Controllers/Admin/CollectionController.php',
    'app/Controllers/Admin/CurrentOfferController.php',
    'app/Controllers/Customer/HomeController.php',
    'app/Core/BaseController.php',
    'routes/admin.php',
    'views/admin/layouts/sidebar.php',
    'views/admin/collections/index.php',
    'views/admin/collections/create.php',
    'views/admin/collections/edit.php',
    'views/admin/current-offers/index.php',
    'views/admin/current-offers/create.php',
    'views/admin/current-offers/edit.php',
    'views/customer/layouts/footer.php',
    'views/customer/home/index.php',
];

function execRemote(conn, cmd) {
    return new Promise((res, rej) => {
        conn.exec(cmd, (err, stream) => {
            if (err) return rej(err);
            let out = '';
            stream.on('data', d => out += d);
            stream.stderr.on('data', d => out += '[ERR] ' + d);
            stream.on('close', () => res(out.trim()));
        });
    });
}

function mkdirRemote(sftp, dir) {
    return new Promise(res => sftp.mkdir(dir, { mode: 0o755 }, () => res()));
}

function uploadFile(sftp, localAbs, remoteAbs) {
    return new Promise((res, rej) => {
        sftp.fastPut(localAbs, remoteAbs, {}, err => {
            if (err) return rej(err);
            res();
        });
    });
}

async function run() {
    const conn = new Client();
    await new Promise((res, rej) => {
        conn.on('ready', res).on('error', rej).connect(SSH_CONFIG);
    });
    console.log('✅ SSH Connected\n');

    // --- SFTP Upload ---
    const sftp = await new Promise((res, rej) => conn.sftp((e, s) => e ? rej(e) : res(s)));

    for (const file of FILES) {
        const localFull  = path.join(LOCAL_BASE, file);
        const remoteFull = REMOTE_BASE + '/' + file;
        const remoteDir  = remoteFull.substring(0, remoteFull.lastIndexOf('/'));

        if (!fs.existsSync(localFull)) {
            console.warn('⚠️  File not found locally, skip:', file);
            continue;
        }

        await mkdirRemote(sftp, remoteDir);
        try {
            await uploadFile(sftp, localFull, remoteFull);
            console.log('✅ Uploaded:', file);
        } catch(e) {
            console.error('❌ Failed:', file, e.message);
        }
    }

    // --- Run DB migration via inline PHP ---
    console.log('\n📊 Running DB migration...');

    const sqlFile  = path.join(LOCAL_BASE, 'database/migrations/2024_phase3_collections_offers.sql');
    const sqlRaw   = fs.readFileSync(sqlFile, 'utf8');
    const sqlB64   = Buffer.from(sqlRaw).toString('base64');

    const migratePhp = `<?php
require '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/config/database.php';
$pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$sql = base64_decode('${sqlB64}');
$stmts = array_filter(array_map('trim', explode(';', $sql)));
$ok = 0; $err = 0;
foreach ($stmts as $s) {
    if (!$s) continue;
    try { $pdo->exec($s); $ok++; } catch (Exception $e) { echo "ERR: ".$e->getMessage()."\\n"; $err++; }
}
echo "Migration: $ok ok, $err err\\n";
`;

    const tmpPath = '/tmp/aadeo_migrate_phase3.php';
    // Write via sftp then exec
    await new Promise((res, rej) => {
        const buf = Buffer.from(migratePhp);
        sftp.open(tmpPath, 'w', (e, fd) => {
            if (e) return rej(e);
            sftp.write(fd, buf, 0, buf.length, 0, (we) => {
                sftp.close(fd, () => we ? rej(we) : res());
            });
        });
    });
    console.log('PHP migration script uploaded to /tmp');

    const migrateOut = await execRemote(conn, `php ${tmpPath} && rm -f ${tmpPath}`);
    console.log('DB:', migrateOut);

    // --- Create offers upload directory ---
    await execRemote(conn, `mkdir -p ${REMOTE_BASE}/assets/img/offers && chmod 755 ${REMOTE_BASE}/assets/img/offers`);
    console.log('✅ Created /assets/img/offers/ directory');

    conn.end();
    console.log('\n🎉 Phase 3 Deploy Complete!');
}

run().catch(e => { console.error('FATAL:', e.message); process.exit(1); });
