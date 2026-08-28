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
      { local: 'C:/Users/yanti/Downloads/aadeo/app/Controllers/Customer/PageController.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/app/Controllers/Customer/PageController.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/routes/web.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/routes/web.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/views/customer/pages/track-order.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/views/customer/pages/track-order.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/views/customer/pages/returns.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/views/customer/pages/returns.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/views/customer/pages/size-guide.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/views/customer/pages/size-guide.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/views/customer/pages/faq.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/views/customer/pages/faq.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/views/customer/pages/contact.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/views/customer/pages/contact.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/views/customer/pages/shipping.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/views/customer/pages/shipping.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/views/customer/pages/privacy.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/views/customer/pages/privacy.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/views/customer/pages/terms.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/views/customer/pages/terms.php' }
    ];

    // First ensure the directory exists
    sftp.mkdir('/home/u406313474/domains/aadeo.digitalrubix.site/public_html/views/customer/pages', (err) => {
        // Ignore error if it exists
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
  });
}).connect({
  host: HOST,
  port: PORT,
  username: USER,
  password: PASS
});
