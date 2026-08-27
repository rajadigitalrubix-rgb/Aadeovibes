const { Client } = require('ssh2');

const conn = new Client();
conn.on('ready', () => {
  console.log('✅ Connected to Server via SSH');
  
  const sql = `
  CREATE TABLE IF NOT EXISTS addresses (
      id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      user_id BIGINT UNSIGNED NOT NULL,
      first_name VARCHAR(100) NOT NULL,
      last_name VARCHAR(100) NOT NULL,
      phone VARCHAR(20) NOT NULL,
      address_line1 VARCHAR(255) NOT NULL,
      address_line2 VARCHAR(255),
      city VARCHAR(100) NOT NULL,
      state VARCHAR(100) NOT NULL,
      postal_code VARCHAR(20) NOT NULL,
      country VARCHAR(100) NOT NULL DEFAULT 'India',
      is_default BOOLEAN DEFAULT FALSE,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
  );
  `;
  
  // Save SQL to a file and run it
  conn.exec(`echo "${sql.replace(/\n/g, ' ')}" > ~/domains/aadeo.digitalrubix.site/addresses.sql && mysql -u u406313474_aadeo -pAadeovibes1122334455 u406313474_aadeo < ~/domains/aadeo.digitalrubix.site/addresses.sql`, (err, stream) => {
    if (err) throw err;
    stream.on('close', (code, signal) => {
      console.log('SQL Execution complete. Exit code: ' + code);
      conn.end();
    }).on('data', (data) => {
      console.log('STDOUT: ' + data);
    }).stderr.on('data', (data) => {
      console.log('STDERR: ' + data);
    });
  });
}).connect({
  host: '147.93.23.184',
  port: 65002,
  username: 'u406313474',
  password: 'Gaurav@20221'
});
