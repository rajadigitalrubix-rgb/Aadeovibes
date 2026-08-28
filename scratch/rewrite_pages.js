const fs = require('fs');
const path = require('path');

const pagesDir = path.join(__dirname, '../views/customer/pages');
const files = [
    'contact.php',
    'faq.php',
    'privacy.php',
    'returns.php',
    'shipping.php',
    'size-guide.php',
    'terms.php',
    'track-order.php'
];

files.forEach(file => {
    const filePath = path.join(pagesDir, file);
    if (fs.existsSync(filePath)) {
        let content = fs.readFileSync(filePath, 'utf8');
        
        // Remove standard header
        content = content.replace(/<\?php[\s\S]*?require __DIR__ \. '\/\.\.\/layouts\/header\.php';\s*\?>/, '');
        // Extract title
        let pageTitle = 'Page';
        const titleMatch = content.match(/\$pageTitle\s*=\s*'([^']+)';/);
        if (titleMatch) {
            pageTitle = titleMatch[1];
        }
        
        // Remove container wrapper
        content = content.replace(/<div class="container py-5">\s*<h1 class="page-title">.*?<\/h1>\s*<div class="card p-4">/s, '');
        // Remove footer
        content = content.replace(/<\/div>\s*<\/div>\s*<\?php require __DIR__ \. '\/\.\.\/layouts\/footer\.php'; \?>/, '');
        
        // Check if there are other wrappers
        content = content.replace(/<div class="container py-5">/, '');
        content = content.replace(/<\/div>\s*<\?php require __DIR__ \. '\/\.\.\/layouts\/footer\.php'; \?>/, '');
        
        // Some specific replacements might be needed, but we can do a general cleanup
        content = `<?php\n$pageTitle = '${pageTitle}';\nrequire __DIR__ . '/layout_start.php';\n?>\n\n${content.trim()}\n\n<?php require __DIR__ . '/layout_end.php'; ?>`;
        
        fs.writeFileSync(filePath, content);
        console.log(`Updated ${file}`);
    }
});
