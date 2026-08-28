const { Client } = require('ssh2');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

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

async function uploadFile(sftp, content, remotePath) {
    return new Promise((resolve, reject) => {
        const stream = sftp.createWriteStream(remotePath);
        stream.on('close', resolve);
        stream.on('error', reject);
        stream.write(content);
        stream.end();
    });
}

async function run() {
    return new Promise((resolve, reject) => {
        const conn = new Client();
        conn.on('ready', async () => {
            try {
                // First check php path
                let r = await execSSH(conn, 'which php');
                console.log('php path:', r.out.trim(), r.errOut.trim());
                
                r = await execSSH(conn, 'php -r "echo phpversion();"');
                console.log('php version:', r.out.trim());
                
                r = await execSSH(conn, `ls ${REMOTE_BASE}/.env`);
                console.log('.env exists:', r.out.trim());
                
                // Upload minimal php test
                conn.sftp(async (err, sftp) => {
                    if (err) throw err;
                    const content = '<?php echo "PHP WORKS " . PHP_VERSION . "\\n"; ?>';
                    await uploadFile(sftp, content, REMOTE_BASE + '/test_php.php');
                    
                    const r2 = await execSSH(conn, `php ${REMOTE_BASE}/test_php.php`);
                    console.log('php test:', r2.out.trim(), r2.errOut.trim());
                    
                    sftp.unlink(REMOTE_BASE + '/test_php.php', () => {});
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
