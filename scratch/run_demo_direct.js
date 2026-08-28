const { Client } = require('ssh2');
const fs = require('fs');
const path = require('path');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site';

const conn = new Client();
conn.on('ready', () => {
    conn.sftp((err, sftp) => {
        if (err) throw err;
        const localPath = path.join(__dirname, 'DemoSeeder.php');
        const remotePath = REMOTE_BASE + '/DemoSeeder.php';
        
        sftp.fastPut(localPath, remotePath, (err) => {
            if (err) throw err;
            console.log('Uploaded DemoSeeder.php');
            
            conn.exec('php ' + remotePath, (err, stream) => {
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
}).connect({ host: HOST, port: PORT, username: USER, password: PASS });
