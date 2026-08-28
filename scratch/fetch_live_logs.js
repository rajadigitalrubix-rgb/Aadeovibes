const { Client } = require('ssh2');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_PATH = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/error_log';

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
                const out = await execSSH(conn, `tail -n 50 ${REMOTE_PATH}`);
                console.log(out);
                conn.end();
                resolve();
            } catch(e) {
                console.error(e);
                conn.end();
                resolve();
            }
        }).on('error', reject)
        .connect({ host: HOST, port: PORT, username: USER, password: PASS });
    });
}
run();
