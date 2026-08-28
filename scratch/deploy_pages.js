const fs = require('fs');
const path = require('path');
const https = require('https');
const crypto = require('crypto');

const baseDir = path.join(__dirname, '..');
const liveUrl = 'https://aadeo.digitalrubix.site/deploy_hotfix.php';

const filesToUpload = [
    'views/customer/layouts/footer.php',
    'views/customer/pages/layout_start.php',
    'views/customer/pages/layout_end.php',
    'views/customer/pages/contact.php',
    'views/customer/pages/faq.php',
    'views/customer/pages/privacy.php',
    'views/customer/pages/returns.php',
    'views/customer/pages/shipping.php',
    'views/customer/pages/size-guide.php',
    'views/customer/pages/terms.php',
    'views/customer/pages/track-order.php'
];

async function uploadFile(relativePath) {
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
                console.log(`Uploaded ${relativePath}`);
                resolve(data);
            });
        });

        req.on('error', (e) => reject(e));
        
        const postData = new URLSearchParams();
        postData.append('file_path', relativePath);
        postData.append('content', content);
        
        req.write(postData.toString());
        req.end();
    });
}

async function run() {
    for (const f of filesToUpload) {
        await uploadFile(f);
    }
    console.log("All footer & pages deployed!");
}

run().catch(console.error);
