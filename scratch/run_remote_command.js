const { Client } = require('ssh2');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';

const conn = new Client();
conn.on('ready', () => {
    conn.exec('cd /home/u406313474/domains/aadeo.digitalrubix.site/public_html/.. && php scratch/DemoSeeder.php', (err, stream) => {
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
}).connect({ host: HOST, port: PORT, username: USER, password: PASS });
