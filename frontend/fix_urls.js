const fs = require('fs');
const glob = require('glob');

const files = [
  'src/routes/promotions.$slug.tsx',
  'src/routes/index.tsx',
  'src/routes/promotions.index.tsx',
  'src/routes/la-marque.tsx',
  'src/routes/partenaires.tsx'
];

files.forEach(file => {
  if (fs.existsSync(file)) {
    let content = fs.readFileSync(file, 'utf8');
    content = content.replace(/http:\/\/localhost:8000\/storage/g, "${import.meta.env.VITE_STORAGE_URL || 'http://localhost:8000/storage'}");
    fs.writeFileSync(file, content);
  }
});
console.log('Done fixing URLs');
