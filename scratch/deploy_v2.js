const { Client } = require('ssh2');
const fs = require('fs');
const path = require('path');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';
const LOCAL_BASE = 'C:/Users/yanti/Downloads/aadeo';

const FILES = [
    'app/Controllers/Customer/HomeController.php',
    'app/Controllers/Admin/HomepageSettingsController.php',
    'views/customer/home/index.php',
    'views/admin/layouts/sidebar.php',
    'views/admin/sliders/index.php',
    'views/admin/sliders/create.php',
];

function uploadFile(sftp, localPath, remotePath) {
    return new Promise((resolve, reject) => {
        sftp.fastPut(localPath, remotePath, (err) => {
            if (err) reject(err);
            else { console.log('Uploaded', remotePath.split('/').slice(-2).join('/')); resolve(); }
        });
    });
}

async function deploy() {
    return new Promise((resolve, reject) => {
        const conn = new Client();
        conn.on('ready', () => {
            conn.sftp(async (err, sftp) => {
                if (err) return reject(err);
                try {
                    for (const f of FILES) {
                        const local = path.join(LOCAL_BASE, f).replace(/\//g, '/');
                        const remote = REMOTE_BASE + '/' + f;
                        await uploadFile(sftp, local, remote);
                    }
                    console.log('\nAll files deployed successfully!');
                    conn.end();
                    resolve();
                } catch(e) {
                    console.error('Error:', e.message);
                    conn.end();
                    reject(e);
                }
            });
        }).on('error', reject)
        .connect({ host: HOST, port: PORT, username: USER, password: PASS });
    });
}

deploy();
