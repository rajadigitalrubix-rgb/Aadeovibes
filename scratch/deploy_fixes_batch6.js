const { Client } = require('ssh2');
const fs = require('fs');
const path = require('path');

const REMOTE_BASE = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';

const filesToDeploy = [
    { local: 'views/admin/sliders/edit.php', remote: 'views/admin/sliders/edit.php' },
];

const conn = new Client();
conn.on('ready', () => {
    conn.sftp((err, sftp) => {
        if (err) throw err;
        let pending = filesToDeploy.length;
        
        filesToDeploy.forEach(f => {
            const localPath = path.join(__dirname, '..', f.local);
            const remotePath = REMOTE_BASE + '/' + f.remote;
            
            sftp.fastPut(localPath, remotePath, (err) => {
                if (err) throw err;
                console.log('Uploaded ' + f.local);
                pending--;
                if (pending === 0) {
                    console.log('All files deployed!');
                    conn.end();
                }
            });
        });
    });
}).connect({ host:'147.93.23.184', port:65002, username:'u406313474', password:'Gaurav@20221' });
