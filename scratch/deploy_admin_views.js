const { Client } = require('ssh2');
const fs = require('fs');
const path = require('path');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

function getFiles(dir, files = []) {
    const list = fs.readdirSync(dir);
    for (const file of list) {
        const fullPath = path.join(dir, file);
        if (fs.statSync(fullPath).isDirectory()) {
            getFiles(fullPath, files);
        } else if (fullPath.endsWith('.php')) {
            files.push(fullPath);
        }
    }
    return files;
}

const localViewsPath = path.join(__dirname, '..', 'views', 'admin');
const allViewFiles = getFiles(localViewsPath);

function uploadFile(sftp, localFile, remoteFile) {
    return new Promise((resolve, reject) => {
        const remoteDir = path.dirname(remoteFile);
        
        // Ensure remote dir exists
        sftp.mkdir(remoteDir, true, (err) => {
            // Ignore error if dir already exists
            sftp.fastPut(localFile, remoteFile, (err) => {
                if (err) reject(err);
                else resolve();
            });
        });
    });
}

const conn = new Client();
conn.on('ready', () => {
    conn.sftp(async (err, sftp) => {
        if (err) throw err;
        try {
            for (const f of allViewFiles) {
                const relativePath = path.relative(path.join(__dirname, '..'), f).replace(/\\/g, '/');
                const remotePath = REMOTE_BASE + '/' + relativePath;
                await uploadFile(sftp, f, remotePath);
                console.log('Uploaded ' + relativePath);
            }
        } catch (e) {
            console.error(e);
        }
        conn.end();
    });
}).connect({ host: HOST, port: PORT, username: USER, password: PASS });
