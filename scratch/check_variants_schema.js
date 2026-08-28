const { Client } = require('ssh2');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';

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
                const out = await execSSH(conn, `php -r "
                    try {
                        \\$pdo = new PDO('mysql:host=localhost;dbname=u406313474_aadeo;charset=utf8mb4', 'u406313474_aadeo', 'Aadeovibes1122334455', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                        \\$stmt = \\$pdo->query('DESCRIBE product_variants');
                        print_r(\\$stmt->fetchAll(PDO::FETCH_ASSOC));
                    } catch (Exception \\$e) {
                        echo \\$e->getMessage();
                    }
                "`);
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
