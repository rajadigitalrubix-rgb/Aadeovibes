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
    // 1. Get CSRF token
    let res = await request(DOMAIN + '/admin/login');
    let cookies = res.headers['set-cookie'] ? res.headers['set-cookie'].map(c => c.split(';')[0]).join('; ') : '';
    let match = res.data.match(/name="csrf_token" value="([^"]+)"/);
    let csrfToken = match ? match[1] : '';

    if (!csrfToken) {
        console.log("Failed to get CSRF token", res.status);
        return;
    }

    // 2. Login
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
        const newCookies = res.headers['set-cookie'].map(c => c.split(';')[0]).join('; ');
        cookies = newCookies; // usually session ID changes or stays same
    }

    // 3. Check Links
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
        '/admin/media',
        '/admin/audit-logs'
    ];

    for (const link of links) {
        try {
            const pageRes = await request(DOMAIN + link, {
                headers: {
                    'Cookie': cookies
                }
            });
            console.log(`${link}: HTTP ${pageRes.status}`);
            if (pageRes.status === 200 && pageRes.data.trim() === '') {
                console.log(`  -> BLANK PAGE`);
            } else if (pageRes.status === 500) {
                console.log(`  -> 500 ERROR (HTML excerpt):`, pageRes.data.substring(0, 150));
            }
        } catch(e) {
            console.error(`${link}: ERROR ${e.message}`);
        }
    }
}

testLinks();
