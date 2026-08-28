const { Client } = require('ssh2');
const conn = new Client();
conn.on('ready', () => {
    conn.exec(`php -r "\\$p=new PDO('mysql:host=localhost;dbname=u406313474_aadeo;charset=utf8mb4','u406313474_aadeo','Aadeovibes1122334455'); foreach(\\$p->query('DESCRIBE products') as \\$r) echo \\$r[0].PHP_EOL;"`, (e, s) => {
        if (e) throw e;
        let o = '';
        s.on('data', d => o += d);
        s.stderr.on('data', d => o += d);
        s.on('close', () => {
            console.log(o);
            conn.end();
        });
    });
}).connect({ host:'147.93.23.184', port:65002, username:'u406313474', password:'Gaurav@20221' });
