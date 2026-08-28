const mysql = require('mysql2/promise');

async function run() {
    const conn = await mysql.createConnection({
        host: '147.93.23.184',
        port: 65002,
        user: 'u406313474',
        password: 'Gaurav@20221',
        database: 'u406313474_aadeo'
    });

    const tables = ['users', 'orders', 'order_items', 'coupons', 'reviews'];
    for (const t of tables) {
        try {
            const [rows] = await conn.query(`DESCRIBE ${t}`);
            console.log(`\n--- ${t} ---`);
            rows.forEach(r => console.log(`${r.Field} (${r.Type})`));
        } catch(e) {
            console.log(`Table ${t} not found or error.`);
        }
    }
    
    await conn.end();
}
run();
