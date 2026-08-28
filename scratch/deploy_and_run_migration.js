const { Client } = require('ssh2');
const conn = new Client();
const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';

conn.on('ready', () => {
  conn.sftp((err, sftp) => {
    if (err) throw err;
    
    const file = { 
      local: 'C:/Users/yanti/Downloads/aadeo/scratch/run_migration.php', 
      remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/run_migration.php' 
    };

    sftp.fastPut(file.local, file.remote, (err) => {
      if (err) {
         console.error("Failed to upload " + file.local);
         console.error(err);
      } else {
         console.log("Uploaded " + file.local);
         require('https').get('https://aadeo.digitalrubix.site/run_migration.php', (res) => {
            let data = '';
            res.on('data', chunk => data += chunk);
            res.on('end', () => console.log('HTTP Response:', data));
         });
      }
      conn.end();
    });
  });
}).connect({
  host: HOST,
  port: PORT,
  username: USER,
  password: PASS
});
