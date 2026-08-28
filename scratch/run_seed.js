const { Client } = require('ssh2');
const conn = new Client();
const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';

conn.on('ready', () => {
  conn.sftp((err, sftp) => {
    if (err) throw err;
    sftp.fastPut('C:/Users/yanti/Downloads/aadeo/scratch/seed_live_content.sql', '/home/u406313474/seed_live_content.sql', (err) => {
      if (err) throw err;
      console.log('SQL uploaded');
      conn.exec('mysql -u u406313474_aadeo -p"Aadeovibes1122334455" u406313474_aadeo < /home/u406313474/seed_live_content.sql', (err, stream) => {
        if (err) throw err;
        stream.on('data', d => process.stdout.write(d));
        stream.stderr.on('data', d => process.stderr.write(d));
        stream.on('close', () => {
          console.log('Database seeded.');
          conn.exec('rm /home/u406313474/seed_live_content.sql', () => {
             conn.end();
          });
        });
      });
    });
  });
}).connect({ host: HOST, port: PORT, username: USER, password: PASS });
