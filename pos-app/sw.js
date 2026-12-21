var CACHE = 'pos-app-shell-v75';
var ROOT = self.location.pathname.replace(/\/sw\.js$/, '');
var CSS = new URL('../assets/css/pos-app.css?v=151', self.location.href).href;
var OFFLINE = new URL(ROOT + '/offline.html', self.location.origin).href;
var ASSETS = [OFFLINE, CSS];
var NAV_TIMEOUT_MS = 10000;

function offlineResponse() {
	return new Response('Offline', {
		status: 503,
		statusText: 'Offline',
		headers: { 'Content-Type': 'text/plain; charset=utf-8' }
	});
}

function offlinePage() {
	return caches.match(OFFLINE).then(function (hit) {
		return hit || offlineResponse();
	});
}

function isNavigate(req) {
	return req.mode === 'navigate' || (req.headers.get('accept') || '').indexOf('text/html') !== -1;
}

function fetchWithTimeout(req, ms) {
	return new Promise(function (resolve, reject) {
		var done = false;
		var timer = setTimeout(function () {
			if (done) return;
			done = true;
			reject(new Error('timeout'));
		}, ms);
		fetch(req).then(function (res) {
			if (done) return;
			done = true;
			clearTimeout(timer);
			resolve(res);
		}).catch(function (err) {
			if (done) return;
			done = true;
			clearTimeout(timer);
			reject(err);
		});
	});
}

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
	if (url.pathname.indexOf('/pos-app/offline.html') !== -1) {
		e.respondWith(caches.match(OFFLINE).then(function (hit) {
			return hit || fetch(req);
		}));
		return;
	}
	if (/(orders\/scan_lookup|orders\/move_to_delivered|pos-books\/)/.test(url.pathname)) return;

	var navigate = isNavigate(req);
	e.respondWith(
		(navigate ? fetchWithTimeout(req, NAV_TIMEOUT_MS) : fetch(req)).then(function (res) {
			if (navigate && res && res.ok && !res.redirected) {
				var copy = res.clone();
				caches.open(CACHE).then(function (c) { c.put(req, copy); }).catch(function () {});
			}
			return res;
		}).catch(function () {
			if (navigate) {
				return caches.match(req).then(function (hit) {
					return hit || offlinePage();
				});
			}
			return caches.match(req).then(function (hit) {
				return hit || offlineResponse();
			});
		})
	);
});
