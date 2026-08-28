const { Client } = require('ssh2');
const conn = new Client();
const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';

conn.on('ready', () => {
  conn.exec('tail -n 50 /home/u406313474/domains/aadeo.digitalrubix.site/public_html/storage/logs/php_error.log', (err, stream) => {
    if (err) throw err;
    stream.on('close', (code, signal) => {
      conn.end();
    }).on('data', (data) => {
      console.log(data.toString());
    }).stderr.on('data', (data) => {
      console.error(data.toString());
    });
  });
}).connect({
  host: HOST,
  port: PORT,
  username: USER,
  password: PASS
});
