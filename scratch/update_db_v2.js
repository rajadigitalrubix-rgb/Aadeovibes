const { Client } = require('ssh2');

const HOST = '147.93.23.184';
const PORT = 65002;
const USER = 'u406313474';
const PASS = 'Gaurav@20221';
const DB   = 'u406313474_aadeo';
const DB_USER = 'u406313474_aadeo';
const DB_PASS = 'Gaurav@20221';

const SQLS = [
    // Add is_featured column to categories if missing
    `ALTER TABLE categories ADD COLUMN IF NOT EXISTS is_featured TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Show in current offers section'`,
    
    // Mark first 4 categories as featured
    `UPDATE categories SET is_featured = 1 WHERE parent_id IS NULL AND is_active = 1 ORDER BY sort_order LIMIT 4`,
    
    // Add home_why_image setting
    `INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_why_image', '', 'string', 'homepage') ON DUPLICATE KEY UPDATE updated_at = NOW()`,
    
    // Update home_mission_text if empty
    `INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_mission_text', 'At Aadeo Vibes, our mission is to make premium fashion accessible to every Indian household. We believe every woman and man deserves to feel beautiful, confident, and expressive through their clothing — without compromising on quality or breaking the bank.', 'text', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = IF(\`value\` = '', VALUES(\`value\`), \`value\`)`,
    
    // Update home_vision_text if empty  
    `INSERT INTO settings (\`key\`, \`value\`, \`type\`, \`group\`) VALUES ('home_vision_text', 'Our vision is to become India\\'s most trusted online fashion destination — a brand that stands for authenticity, sustainability, and inclusive style. We see a future where Aadeo Vibes is the first name that comes to mind when Indians think of fashion that tells their story.', 'text', 'homepage') ON DUPLICATE KEY UPDATE \`value\` = IF(\`value\` = '', VALUES(\`value\`), \`value\`)`,
];

function execSSH(conn, cmd) {
    return new Promise((resolve, reject) => {
        conn.exec(cmd, (err, stream) => {
            if (err) return reject(err);
            let out = '', errOut = '';
            stream.on('data', d => out += d);
            stream.stderr.on('data', d => errOut += d);
            stream.on('close', () => { resolve({ out, errOut }); });
        });
    });
}

async function run() {
    return new Promise((resolve, reject) => {
        const conn = new Client();
        conn.on('ready', async () => {
            for (const sql of SQLS) {
                const safe = sql.replace(/'/g, "'\\''");
                const cmd = `mysql -u${DB_USER} -p${DB_PASS} ${DB} -e '${safe}' 2>&1`;
                const result = await execSSH(conn, cmd);
                if (result.out || result.errOut) {
                    console.log('SQL result:', (result.out + result.errOut).trim().substring(0, 200));
                }
            }
            console.log('\nDatabase updates completed!');
            conn.end();
            resolve();
        }).on('error', reject)
        .connect({ host: HOST, port: PORT, username: USER, password: PASS });
    });
}

run();
