const mysql = require('mysql2/promise');
const fs = require('fs');

async function run() {
    const connection = await mysql.createConnection({
        host: '147.93.23.184',
        port: 65002,
        user: 'u406313474_aadeo',
        password: 'Password@123',
        database: 'u406313474_aadeo'
    });
    
    try {
        const sql = fs.readFileSync('C:/Users/yanti/Downloads/aadeo/scratch/create_testimonials_table.sql', 'utf8');
        await connection.query(sql);
        console.log("Testimonials table created!");
    } catch (e) {
        console.error("Failed!", e);
    } finally {
        await connection.end();
    }
}
run();
