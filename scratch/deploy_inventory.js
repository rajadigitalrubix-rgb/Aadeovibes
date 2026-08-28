const { Client } = require('ssh2');
const fs = require('fs');
const path = require('path');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

const filesToUpload = [
    {
        local: 'app/Controllers/Admin/InventoryController.php',
        remote: 'app/Controllers/Admin/InventoryController.php'
    }
];

function uploadFile(sftp, localFile, remoteFile) {
    return new Promise((resolve, reject) => {
        sftp.fastPut(localFile, remoteFile, (err) => {
            if (err) reject(err);
            else resolve();
        });
    });
}

const conn = new Client();
conn.on('ready', () => {
    conn.sftp(async (err, sftp) => {
        if (err) throw err;
        try {
            for (const f of filesToUpload) {
                const localPath = path.join(__dirname, '..', f.local);
                const remotePath = REMOTE_BASE + '/' + f.remote;
                await uploadFile(sftp, localPath, remotePath);
                console.log('Uploaded ' + f.local);
            }
        } catch (e) {
            console.error(e);
        }
        conn.end();
    });
}).connect({ host: HOST, port: PORT, username: USER, password: PASS });
