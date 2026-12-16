var CACHE = 'pos-app-shell-v73';
var SHELL = self.location.origin + '/pos-app';
var ASSETS = [SHELL, self.location.origin + '/assets/css/pos-app.css?v=112'];

self.addEventListener('install', function (e) {
	e.waitUntil(caches.open(CACHE).then(function (c) {
		return c.addAll(ASSETS).catch(function () {});
	}).then(function () {
		return self.skipWaiting();
	}));
});

self.addEventListener('activate', function (e) {
	e.waitUntil(caches.keys().then(function (keys) {
		return Promise.all(keys.filter(function (k) {
			return k !== CACHE;
		}).map(function (k) {
			return caches.delete(k);
		}));
	}).then(function () {
		return self.clients.claim();
	}));
});

self.addEventListener('fetch', function (e) {
	var req = e.request;
	if (req.method !== 'GET') return;
	var url = new URL(req.url);
	if (url.origin !== self.location.origin) return;
	if (/(orders\/scan_lookup|orders\/move_to_delivered|pos-books\/)/.test(url.pathname)) return;
	e.respondWith(
		fetch(req).then(function (res) {
			return res;
		}).catch(function () {
			return caches.match(req).then(function (hit) {
				return hit || caches.match(SHELL);
			});
		})
	);
});
