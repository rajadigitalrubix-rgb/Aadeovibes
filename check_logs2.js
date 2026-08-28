const { Client } = require('ssh2');
const conn = new Client();

const HOST   = '147.93.23.184';
const PORT   = 65002;
const USER   = 'u406313474';
const PASS   = 'Gaurav@20221';
const TARGET = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

function runCommand(conn, cmd) {
  return new Promise((resolve, reject) => {
    conn.exec(cmd, (err, stream) => {
      if (err) return reject(err);
      let output = '';
      stream.on('data', d => output += d.toString());
      stream.stderr.on('data', d => output += '[ERR] ' + d.toString());
      stream.on('close', () => resolve(output));
    });
  });
}

async function main() {
  conn.connect({ host: HOST, port: PORT, username: USER, password: PASS });
  
  await new Promise((resolve, reject) => {
    conn.on('ready', resolve);
    conn.on('error', reject);
  });
  
  console.log('=== PHP Error Log (last 100 lines) ===');
  const errorLog = await runCommand(conn, `tail -100 ${TARGET}/storage/logs/php_error.log 2>/dev/null`);
  console.log(errorLog);

  conn.end();
}

main().catch(err => {
  console.error('SSH Error:', err.message);
  conn.end();
});
