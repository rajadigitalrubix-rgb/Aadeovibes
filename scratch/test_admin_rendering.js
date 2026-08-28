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
            res.on('end', () => {
                resolve({
                    status: res.statusCode,
                    headers: res.headers,
                    data: data
                });
            });
        });
        req.on('error', reject);
        if (options.body) {
            req.write(options.body);
        }
        req.end();
    });
}

async function testLinks() {
    let res = await request(DOMAIN + '/admin/login');
    let cookies = res.headers['set-cookie'] ? res.headers['set-cookie'].map(c => c.split(';')[0]).join('; ') : '';
    let match = res.data.match(/name="csrf_token" value="([^"]+)"/);
    let csrfToken = match ? match[1] : '';

    if (!csrfToken) {
        console.log("Failed to get CSRF token");
        return;
    }

    const postData = `csrf_token=${csrfToken}&email=${encodeURIComponent('admin@aadeo.digitalrubix.site')}&password=${encodeURIComponent('Admin@123')}`;
    res = await request(DOMAIN + '/admin/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'Cookie': cookies
        },
        body: postData
    });

    if (res.headers['set-cookie']) {
        cookies = res.headers['set-cookie'].map(c => c.split(';')[0]).join('; ');
    }

    const links = [
        '/admin',
        '/admin/orders',
        '/admin/returns',
        '/admin/customers',
        '/admin/reports',
        '/admin/products',
        '/admin/inventory',
        '/admin/categories',
        '/admin/brands',
        '/admin/coupons',
        '/admin/reviews',
        '/admin/sliders',
        '/admin/homepage-settings',
        '/admin/settings',
        '/admin/staff',
        '/admin/collections',
        '/admin/current-offers'
    ];

    for (const link of links) {
        try {
            const pageRes = await request(DOMAIN + link, {
                headers: { 'Cookie': cookies }
            });
            let isComplete = pageRes.data.includes('</html>');
            console.log(`${link}: HTTP ${pageRes.status} | Length: ${pageRes.data.length} | Complete: ${isComplete}`);
            if (!isComplete) {
                // print the last 150 chars to see where it crashed
                console.log(`  -> Crashed at:`, pageRes.data.substring(pageRes.data.length - 150));
            }
        } catch(e) {
            console.error(`${link}: ERROR ${e.message}`);
        }
    }
}

testLinks();
