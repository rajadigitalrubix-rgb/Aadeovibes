const { Client } = require('ssh2');
const conn = new Client();
const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';

conn.on('ready', () => {
  conn.sftp((err, sftp) => {
    if (err) throw err;
    
    const filesToUpload = [
      { local: 'C:/Users/yanti/Downloads/aadeo/app/Controllers/Admin/ProductController.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/app/Controllers/Admin/ProductController.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/views/admin/products/index.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/views/admin/products/index.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/views/admin/products/form.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/views/admin/products/form.php' },
    ];

    let uploaded = 0;
    filesToUpload.forEach(file => {
      sftp.fastPut(file.local, file.remote, (err) => {
        if (err) {
           console.error("Failed to upload " + file.local);
           console.error(err);
        } else {
           console.log("Uploaded " + file.local);
        }
        uploaded++;
        if (uploaded === filesToUpload.length) {
            console.log("All files uploaded.");
            conn.end();
        }
      });
    });
  });
}).connect({
  host: HOST,
  port: PORT,
  username: USER,
  password: PASS
});
