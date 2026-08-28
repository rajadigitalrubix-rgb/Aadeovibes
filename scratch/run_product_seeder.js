const { Client } = require('ssh2');
const fs = require('fs');
const path = require('path');

const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

const conn = new Client();
conn.on('ready', () => {
    conn.sftp((err, sftp) => {
        if (err) throw err;
        const localPath = path.join(__dirname, 'ProductSeeder.php');
        const remotePath = '/tmp/ProductSeeder.php';
        
        sftp.fastPut(localPath, remotePath, (err) => {
            if (err) throw err;
            console.log('Uploaded ProductSeeder.php to /tmp');
            
            conn.exec(`php ${remotePath} && rm -f ${remotePath}`, (err, stream) => {
                if (err) throw err;
                stream.on('close', () => {
                    console.log('Finished execution.');
                    conn.end();
                }).on('data', (data) => {
                    process.stdout.write(data);
                }).stderr.on('data', (data) => {
                    process.stderr.write(data);
                });
            });
        });
    });
}).connect({ host:'147.93.23.184', port:65002, username:'u406313474', password:'Gaurav@20221' });
