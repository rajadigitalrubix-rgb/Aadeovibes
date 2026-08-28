const { Client } = require('ssh2');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

const phpScript = `<?php
$envFile = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/.env';
$content = file_get_contents($envFile);
// Show first 500 chars (no passwords)
$safe = preg_replace('/PASSWORD=.+/i', 'PASSWORD=[REDACTED]', $content);
echo substr($safe, 0, 800) . "\\n";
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
                const remotePath = REMOTE_BASE + '/check_env_temp.php';
                const stream = sftp.createWriteStream(remotePath);
                stream.on('close', async () => {
                    const r = await execSSH(conn, `php ${remotePath}`);
                    console.log('Output:', r.out);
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
