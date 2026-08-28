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
      { local: 'C:/Users/yanti/Downloads/aadeo/app/Controllers/Admin/CollectionController.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/app/Controllers/Admin/CollectionController.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/app/Controllers/Admin/CurrentOfferController.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/app/Controllers/Admin/CurrentOfferController.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/app/Controllers/Admin/HomepageSettingsController.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/app/Controllers/Admin/HomepageSettingsController.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/app/Controllers/Admin/InventoryController.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/app/Controllers/Admin/InventoryController.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/app/Controllers/Admin/OrderController.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/app/Controllers/Admin/OrderController.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/app/Controllers/Admin/ReturnController.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/app/Controllers/Admin/ReturnController.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/app/Controllers/Admin/ReviewController.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/app/Controllers/Admin/ReviewController.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/app/Controllers/Admin/SettingsController.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/app/Controllers/Admin/SettingsController.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/app/Controllers/Admin/SliderController.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/app/Controllers/Admin/SliderController.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/app/Controllers/Customer/CheckoutController.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/app/Controllers/Customer/CheckoutController.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/app/Controllers/Customer/OrderController.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/app/Controllers/Customer/OrderController.php' },
      { local: 'C:/Users/yanti/Downloads/aadeo/public/run_alter.php', remote: '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/run_alter.php' }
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
           // Run the alter script
           conn.exec('php /home/u406313474/domains/aadeo.digitalrubix.site/public_html/run_alter.php', (err, stream2) => {
               if (err) throw err;
               stream2.on('data', d => process.stdout.write(d));
               stream2.on('close', () => conn.end());
               stream2.stderr.on('data', d => console.error('ERR: '+d));
           });
        }
      });
    });
  });
}).connect({ host: HOST, port: PORT, username: USER, password: PASS });
