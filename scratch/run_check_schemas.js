const { Client } = require('ssh2');
const fs = require('fs');
const path = require('path');
const http = require('http');
const https = require('https');
const { URL } = require('url');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

function uploadFile(sftp, localFile, remoteFile) {
    return new Promise((resolve, reject) => {
        sftp.fastPut(localFile, remoteFile, (err) => {
            if (err) reject(err);
            else resolve();
        });
    });
}

function request(url) {
    return new Promise((resolve, reject) => {
        const u = new URL(url);
        const req = (u.protocol === 'https:' ? https : http).get(u, (res) => {
            let data = '';
            res.on('data', chunk => data += chunk);
            res.on('end', () => resolve(data));
        });
        req.on('error', reject);
    });
}

const conn = new Client();
conn.on('ready', () => {
    conn.sftp(async (err, sftp) => {
        if (err) throw err;
        try {
            await uploadFile(sftp, path.join(__dirname, 'check_schemas.php'), REMOTE_BASE + '/check_schemas.php');
            console.log('Uploaded check_schemas.php');
            
            const data = await request('https://aadeo.digitalrubix.site/check_schemas.php');
            console.log(data);
            
            sftp.unlink(REMOTE_BASE + '/check_schemas.php', () => {
                conn.end();
            });
        } catch (e) {
            console.error(e);
            conn.end();
        }
    });
}).connect({ host: HOST, port: PORT, username: USER, password: PASS });
