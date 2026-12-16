const fs = require('fs');
const path = require('path');

const root = path.resolve(__dirname, '..');
const erpRoot = path.resolve(root, '..', '..');
const srcCandidates = [
	path.join(root, 'android', 'app', 'build', 'outputs', 'apk', 'release', 'app-release-unsigned.apk'),
	path.join(root, 'android', 'app', 'build', 'outputs', 'apk', 'release', 'app-release.apk'),
	path.join(root, 'android', 'app', 'build', 'outputs', 'apk', 'debug', 'app-debug.apk'),
];

const src = srcCandidates.find((p) => fs.existsSync(p));
if (!src) {
	console.error('No APK found. Build android first.');
	process.exit(1);
}

const destDir = path.join(erpRoot, 'uploads', 'pos-app');
const dest = path.join(destDir, 'pos-counter.apk');
fs.mkdirSync(destDir, { recursive: true });
fs.copyFileSync(src, dest);

const size = fs.statSync(dest).size;
const mb = (size / (1024 * 1024)).toFixed(1);
const versionPath = path.join(destDir, 'version.json');
let meta = {
	version: '1.0.0',
	version_code: 1,
	updated_at: new Date().toISOString().slice(0, 19).replace('T', ' '),
	expected_size_mb: mb,
	filename: 'POS-Counter.apk',
	notes: 'Staff Android app. Enter your store domain once after install.',
	changelog: [],
};
if (fs.existsSync(versionPath)) {
	try {
		meta = Object.assign(meta, JSON.parse(fs.readFileSync(versionPath, 'utf8')));
	} catch (e) {}
}
meta.expected_size_mb = mb;
meta.updated_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
if (!Array.isArray(meta.changelog)) meta.changelog = [];
fs.writeFileSync(versionPath, JSON.stringify(meta, null, 2));

console.log('Copied', src, '->', dest, '(' + mb + ' MB)');
