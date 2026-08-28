const http = require('http');
const https = require('https');
const { URL } = require('url');

const DOMAIN = 'https://aadeo.digitalrubix.site';

async function request(url, options = {}) {
    return new Promise((resolve, reject) => {
        const u = new URL(url);
        const req = (u.protocol === 'https:' ? https : http).request(u, options, (res) => {
            let data = '';
            res.on('data', chunk => data += chunk);
            res.on('end', () => resolve({ status: res.statusCode, headers: res.headers, data }));
        });
        req.on('error', reject);
        if (options.body) req.write(options.body);
        req.end();
    });
}

async function run() {
    let res = await request(DOMAIN + '/admin/login');
    let cookies = res.headers['set-cookie'] ? res.headers['set-cookie'].map(c => c.split(';')[0]).join('; ') : '';
    let match = res.data.match(/name="csrf_token" value="([^"]+)"/);
    let csrfToken = match ? match[1] : '';

    res = await request(DOMAIN + '/admin/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'Cookie': cookies },
        body: `csrf_token=${csrfToken}&email=${encodeURIComponent('admin@aadeo.digitalrubix.site')}&password=${encodeURIComponent('Admin@123')}`
    });

    if (res.headers['set-cookie']) {
        cookies = res.headers['set-cookie'].map(c => c.split(';')[0]).join('; ');
    }

    const testUrls = [
        '/admin/collections/1/edit',
        '/admin/current-offers/1/edit',
        '/admin/categories/1/edit',
        '/admin/products/1/edit',
        '/admin/brands/1/edit',
        '/admin/customers/1'
    ];

    for (const url of testUrls) {
        const r = await request(DOMAIN + url, { headers: { 'Cookie': cookies }});
        console.log(`${url}: ${r.status} (Length: ${r.data.length})`);
        if (r.status === 500) {
            console.log(r.data.substring(0, 500));
        } else if (!r.data.includes('</html>') && r.status !== 404) {
            console.log('  -> INCOMPLETE HTML. Crashed at:', r.data.substring(r.data.length - 150));
        }
    }
}
run().catch(console.error);
