const { Client } = require('ssh2');
const conn = new Client();
const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';

conn.on('ready', () => {
  conn.sftp((err, sftp) => {
    if (err) throw err;
    
    const execSync = require('child_process').execSync;
    const diffOutput = execSync('git diff --name-only c11c08b HEAD', { encoding: 'utf8', cwd: 'c:/Users/yanti/Downloads/aadeo' });
    const files = diffOutput.trim().split('\n').filter(f => f);

    const remoteBasePath = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html';
    
    const allFiles = [...files, 
      'views/customer/layouts/auth_header.php',
      'views/customer/layouts/auth_footer.php',
      'app/Controllers/Admin/SliderController.php',
      'views/admin/sliders/create.php',
      'views/admin/sliders/index.php'
    ];

    let uploaded = 0;
    
    // We might need to make directories but for now let's just upload 
    // assuming dirs exist, or we can use sftp.mkdir for safety.
    function uploadNext(index) {
        if (index >= allFiles.length) {
            console.log("All files uploaded.");
            conn.end();
            return;
        }
        
        const file = allFiles[index];
        const localPath = `C:/Users/yanti/Downloads/aadeo/${file}`;
        const remotePath = `${remoteBasePath}/${file}`;
        
        // ensure dir exists
        const dir = require('path').dirname(remotePath).replace(/\\/g, '/');
        
        conn.exec(`mkdir -p ${dir}`, (err, stream) => {
            if (err) console.error(err);
            
            sftp.fastPut(localPath, remotePath, (err) => {
                if (err) {
                    console.error("Failed to upload " + localPath + ": " + err.message);
                } else {
                    console.log("Uploaded " + file);
                }
                uploadNext(index + 1);
            });
        });
    }
    
    uploadNext(0);
  });
}).connect({ host: HOST, port: PORT, username: USER, password: PASS });
