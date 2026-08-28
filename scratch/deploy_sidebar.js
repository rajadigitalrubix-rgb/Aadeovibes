const { Client } = require('ssh2');
const conn = new Client();
conn.on('ready', () => {
  conn.sftp((err, sftp) => {
    sftp.fastPut('C:/Users/yanti/Downloads/aadeo/views/admin/layouts/sidebar.php', '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/views/admin/layouts/sidebar.php', () => {
       console.log('Sidebar deployed');
       conn.end();
    });
  });
}).connect({ host: '147.93.23.184', port: 65002, username: 'u406313474', password: 'Gaurav@20221' });
