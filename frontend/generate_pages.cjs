const fs = require('fs');
const path = require('path');

const documentsDir = path.join(__dirname, '../documents');
const routesDir = path.join(__dirname, 'src/routes');

const pages = [
  {
    filename: 'mentions legales.txt',
    routePath: '/mentions-legales',
    routeName: 'mentions-legales',
    componentName: 'MentionsLegales',
    title: 'Mentions Légales'
  },
  {
    filename: 'Politiques de confidentialités .txt',
    routePath: '/politique-confidentialite',
    routeName: 'politique-confidentialite',
    componentName: 'PolitiqueConfidentialite',
    title: 'Politique de Confidentialité'
  },
  {
    filename: 'coookies.txt',
    routePath: '/cookies',
    routeName: 'cookies',
    componentName: 'Cookies',
    title: 'Politique de Cookies'
  },
  {
    filename: 'conditions generale de vent.txt',
    routePath: '/cgv',
    routeName: 'cgv',
    componentName: 'CGV',
    title: 'Conditions Générales de Vente'
  }
];

function generateComponent(page, content) {
  // Split into paragraphs and remove empty lines
  const lines = content.split('\n').map(line => line.trim()).filter(line => line.length > 0);
  
  // Basic formatting: if line is short or doesn't end with punctuation, it might be a heading.
  // We'll just wrap in <p> unless it looks like a roman numeral heading (e.g. "I. ", "1. ")
  const formattedContent = lines.map(line => {
    if (line.match(/^([IVX]+\.|[0-9]+\.)\s/)) {
      return `          <h2 className="text-xl md:text-2xl font-serif mt-12 mb-6 text-foreground">${escapeHtml(line)}</h2>`;
    } else if (line.length < 100 && !line.endsWith('.') && !line.endsWith(';')) {
      return `          <h3 className="text-lg md:text-xl font-medium mt-8 mb-4">${escapeHtml(line)}</h3>`;
    } else {
      return `          <p>${escapeHtml(line)}</p>`;
    }
  }).join('\n');

  return `import { createFileRoute } from '@tanstack/react-router';
import { useEffect } from 'react';

export const Route = createFileRoute('${page.routePath}')({
  component: ${page.componentName},
});

function ${page.componentName}() {
  useEffect(() => {
    document.title = "Astrani | ${page.title}";
  }, []);

  return (
    <div className="min-h-screen bg-background text-foreground pt-32">
      <main className="max-w-[1000px] mx-auto px-6 md:px-10 py-12 md:py-24">
        <h1 className="font-serif text-4xl md:text-5xl mb-12 leading-tight">${page.title}</h1>
        <div className="prose prose-sm md:prose-base text-foreground/80 leading-loose space-y-6">
${formattedContent}
        </div>
      </main>
    </div>
  );
}
`;
}

function escapeHtml(unsafe) {
  return unsafe
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

pages.forEach(page => {
  const filePath = path.join(documentsDir, page.filename);
  if (fs.existsSync(filePath)) {
    const content = fs.readFileSync(filePath, 'utf-8');
    const componentCode = generateComponent(page, content);
    const destPath = path.join(routesDir, page.routeName + '.tsx');
    fs.writeFileSync(destPath, componentCode);
    console.log(`Generated ${destPath}`);
  } else {
    console.error(`File not found: ${filePath}`);
  }
});
