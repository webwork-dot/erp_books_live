/* Central Webwork POS entry — staff login, then tenant DB + branding switch */
window.POS_APP_CONFIG = {
	appName: 'Webwork',
	/* Master ERP host (not a vendor domain). After login, session picks the vendor DB. */
	loginUrl: 'https://erp.webwork.co.in/auth/login?redirect=pos-app',
	homeUrl: 'https://erp.webwork.co.in/pos-app'
};
