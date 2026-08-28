const { Client } = require('ssh2');
const conn = new Client();

const HOST   = '147.93.23.184';
const PORT   = 65002;
const USER   = 'u406313474';
const PASS   = 'Gaurav@20221';

conn.on('ready', () => {
    conn.exec('php -r "require \'/home/u406313474/domains/aadeo.digitalrubix.site/public_html/vendor/autoload.php\'; print_r(\\AadeoVibes\\App\\Core\\Database::getInstance()->fetchAll(\'SHOW COLUMNS FROM current_offers\'));"', (err, stream) => {
        let out='';
        stream.on('data', d => out+=d).on('close', () => { console.log(out); conn.end(); });
        stream.stderr.on('data', d => console.error('ERR: '+d));
    });
}).connect({host: HOST, port: PORT, username: USER, password: PASS});
