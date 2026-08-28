const fs = require('fs');
const path = require('path');
const Client = require('ssh2-sftp-client');

const sftp = new Client();

const config = {
    host: '147.93.23.184',
    port: 65002,
    username: 'u406313474',
    password: process.env.DB_PASSWORD || 'O0@0P@o6R0p!'
};

const REMOTE_DIR = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';
const LOCAL_DIR = path.join(__dirname, '..', '..'); // project root

const filesToUpload = [
    { local: 'app/Controllers/Customer/PageController.php', remote: 'app/Controllers/Customer/PageController.php' },
    { local: 'routes/web.php', remote: 'routes/web.php' },
    { local: 'views/customer/pages/track-order.php', remote: 'views/customer/pages/track-order.php' },
    { local: 'views/customer/pages/returns.php', remote: 'views/customer/pages/returns.php' },
    { local: 'views/customer/pages/size-guide.php', remote: 'views/customer/pages/size-guide.php' },
    { local: 'views/customer/pages/faq.php', remote: 'views/customer/pages/faq.php' },
    { local: 'views/customer/pages/contact.php', remote: 'views/customer/pages/contact.php' },
    { local: 'views/customer/pages/shipping.php', remote: 'views/customer/pages/shipping.php' },
    { local: 'views/customer/pages/privacy.php', remote: 'views/customer/pages/privacy.php' },
    { local: 'views/customer/pages/terms.php', remote: 'views/customer/pages/terms.php' }
];

async function deploy() {
    try {
        await sftp.connect(config);
        
        // Ensure remote views/customer/pages directory exists
        const remotePagesDir = REMOTE_DIR + '/views/customer/pages';
        const exists = await sftp.exists(remotePagesDir);
        if (!exists) {
            console.log('Creating remote directory:', remotePagesDir);
            await sftp.mkdir(remotePagesDir, true);
        }

        for (const file of filesToUpload) {
            const localPath = path.join(LOCAL_DIR, file.local);
            const remotePath = REMOTE_DIR + '/' + file.remote;
            if (fs.existsSync(localPath)) {
                await sftp.put(localPath, remotePath);
                console.log(`Uploaded ${localPath} to ${remotePath}`);
            } else {
                console.log(`Local file not found: ${localPath}`);
            }
        }
        
        console.log('All files uploaded.');
    } catch (err) {
        console.error('Error:', err);
    } finally {
        sftp.end();
    }
}

deploy();
