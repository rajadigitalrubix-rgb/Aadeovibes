const mysql = require('mysql2/promise');
const fs = require('fs');

async function migrate() {
    const connection = await mysql.createConnection({
        host: '147.93.23.184',
        user: 'u406313474_aadeo',
        password: 'Aadeovibes@@@2022',
        database: 'u406313474_aadeo',
        port: 65002,
        multipleStatements: true
    });

    try {
        const sql = fs.readFileSync('database/migrations/2024_phase4_product_enhancements.sql', 'utf8');
        await connection.query(sql);
        console.log('Migration completed successfully.');
    } catch (err) {
        console.error('Migration failed:', err);
    } finally {
        await connection.end();
    }
}

migrate();
