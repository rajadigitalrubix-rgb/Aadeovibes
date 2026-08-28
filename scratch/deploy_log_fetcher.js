const fs = require('fs');
const path = require('path');
const https = require('https');

const baseDir = path.join(__dirname, '..');
const liveUrl = 'https://aadeo.digitalrubix.site/deploy_hotfix.php';

async function uploadFile(relativePath, destPath) {
    const filePath = path.join(baseDir, relativePath);
    if (!fs.existsSync(filePath)) {
        console.error(`File not found: ${filePath}`);
        return;
    }
    const content = fs.readFileSync(filePath, 'utf8');

    return new Promise((resolve, reject) => {
        const req = https.request(liveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            }
        }, (res) => {
            let data = '';
            res.on('data', chunk => data += chunk);
            res.on('end', () => {
                console.log(`Uploaded ${relativePath} to ${destPath}`);
                resolve(data);
            });
        });

        req.on('error', (e) => reject(e));
        
        const postData = new URLSearchParams();
        postData.append('file_path', destPath);
        postData.append('content', content);
        
        req.write(postData.toString());
        req.end();
    });
}

async function run() {
    await uploadFile('scratch/fetch_live_logs.php', 'public/fetch_live_logs.php');
}

run().catch(console.error);
