const { Client } = require('ssh2');
const conn = new Client();
conn.on('ready', () => {
  conn.exec(`mysql -u u406313474_aadeo -pAadeovibes1122334455 u406313474_aadeo -e "DESCRIBE products; DESCRIBE users;"`, (err, stream) => {
    if(err) throw err;
    stream.on('data', d => console.log(d.toString())).on('close', () => conn.end());
  });
}).connect({host: '147.93.23.184', port: 65002, username: 'u406313474', password: 'Gaurav@20221'});
