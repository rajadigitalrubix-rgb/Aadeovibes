const { Client } = require('ssh2');
const fs = require('fs');
const path = require('path');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

const conn = new Client();
conn.on('ready', () => {
    conn.sftp((err, sftp) => {
        if (err) throw err;
        const localPath = path.join(__dirname, 'DemoSeeder.php');
        const remotePath = REMOTE_BASE + '/../scratch/DemoSeeder.php';
        
        // Ensure scratch dir exists
        conn.exec('mkdir -p /home/u406313474/domains/aadeo.digitalrubix.site/scratch', (err, stream) => {
            stream.on('close', () => {
                sftp.fastPut(localPath, remotePath, (err) => {
                    if (err) throw err;
                    console.log('Uploaded DemoSeeder.php');
                    
                    conn.exec('cd /home/u406313474/domains/aadeo.digitalrubix.site && php scratch/DemoSeeder.php', (err, stream) => {
                        if (err) throw err;
                        stream.on('close', (code, signal) => {
                            console.log('Stream :: close :: code: ' + code + ', signal: ' + signal);
                            conn.end();
                        }).on('data', (data) => {
                            console.log('STDOUT: ' + data);
                        }).stderr.on('data', (data) => {
                            console.log('STDERR: ' + data);
                        });
                    });
                });
            });
        });
    });
}).connect({ host: HOST, port: PORT, username: USER, password: PASS });
