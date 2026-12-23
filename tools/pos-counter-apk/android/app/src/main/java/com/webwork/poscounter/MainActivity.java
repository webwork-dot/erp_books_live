package com.webwork.poscounter;

import android.Manifest;
import android.annotation.SuppressLint;
import android.bluetooth.BluetoothAdapter;
import android.bluetooth.BluetoothDevice;
import android.content.Context;
import android.content.Intent;
import android.content.SharedPreferences;
import android.content.pm.PackageManager;
import android.graphics.Bitmap;
import android.graphics.Canvas;
import android.graphics.Color;
import android.net.Uri;
import android.os.Build;
import android.os.Bundle;
import android.os.Handler;
import android.os.Looper;
import android.print.PrintAttributes;
import android.print.PrintDocumentAdapter;
import android.print.PrintManager;
import android.provider.Settings;
import android.view.ViewGroup;
import android.webkit.JavascriptInterface;
import android.webkit.WebResourceError;
import android.webkit.WebResourceRequest;
import android.webkit.WebSettings;
import android.webkit.WebView;
import android.webkit.WebViewClient;
import android.widget.FrameLayout;
import android.widget.Toast;

import androidx.activity.OnBackPressedCallback;
import androidx.annotation.NonNull;
import androidx.appcompat.app.AlertDialog;
import androidx.core.app.ActivityCompat;
import androidx.core.content.ContextCompat;

import com.getcapacitor.BridgeActivity;

import java.util.ArrayList;
import java.util.List;
import java.util.Set;
import java.util.concurrent.ExecutorService;
import java.util.concurrent.Executors;

public class MainActivity extends BridgeActivity {
	private static final String PREFS = "webwork_print";
	private static final String PREF_TARGET = "target";
	private static final String PREF_NAME = "name";
	private static final String TARGET_SYSTEM = "system";
	private static final String TARGET_BT_PREFIX = "bt:";
	private static final int REQ_BT_CONNECT = 4201;
	/** Printable width of a 3-inch roll; the page is laid out at this width in CSS millimetres. */
	private static final float RECEIPT_WIDTH_MM = 72f;
	private static final int MAX_RECEIPT_DOTS_HIGH = 20000;

	private AlertDialog closeDialog;
	/** Held so the print job's WebView is not garbage collected while it renders or the print dialog is open. */
	private WebView printWebView;
	private Runnable afterBtPermission;
	private boolean printing;
	private final ExecutorService printExecutor = Executors.newSingleThreadExecutor();
	private final Handler main = new Handler(Looper.getMainLooper());

	@Override
	public void onCreate(Bundle savedInstanceState) {
		// Must run before any WebView exists, or draw() only paints the visible part of the receipt page.
		WebView.enableSlowWholeDocumentDraw();
		super.onCreate(savedInstanceState);
		stampUserAgent();
		attachPrintBridge();
		getOnBackPressedDispatcher().addCallback(this, new OnBackPressedCallback(true) {
			@Override
			public void handleOnBackPressed() {
				WebView webView = getBridge() != null ? getBridge().getWebView() : null;
				if (webView == null) {
					askToClose();
					return;
				}
				webView.evaluateJavascript(
					"(function(){try{return window.posHandleBack?String(window.posHandleBack()):'ask';}catch(e){return 'ask';}})()",
					result -> {
						String action = result == null ? "ask" : result.replace("\"", "").trim();
						if ("handled".equals(action)) {
							return;
						}
						askToClose();
					}
				);
			}
		});
	}

	private void askToClose() {
		if (isFinishing()) {
			return;
		}
		if (closeDialog != null && closeDialog.isShowing()) {
			return;
		}
		closeDialog = new AlertDialog.Builder(this)
			.setMessage("Do you want to close this app?")
			.setPositiveButton("Yes", (dialog, which) -> finish())
			.setNegativeButton("No", (dialog, which) -> dialog.dismiss())
			.setCancelable(true)
			.create();
		closeDialog.show();
	}

	/** So the live site can tell this install from an older APK. */
	private void stampUserAgent() {
		if (getBridge() == null || getBridge().getWebView() == null) {
			return;
		}
		WebSettings settings = getBridge().getWebView().getSettings();
		String ua = settings.getUserAgentString();
		String mark = "WebworkPOS/" + BuildConfig.VERSION_CODE;
		if (ua != null && ua.contains("WebworkPOS/")) {
			return;
		}
		settings.setUserAgentString((ua == null ? "" : ua + " ") + mark);
	}

	/* ===================== Printing ===================== */

	/** WebView ignores window.print(), so pages call window.WebworkPrint.print(url) instead. */
	private void attachPrintBridge() {
		if (getBridge() == null || getBridge().getWebView() == null) {
			return;
		}
		getBridge().getWebView().addJavascriptInterface(new PrintBridge(), "WebworkPrint");
	}

	private class PrintBridge {
		@JavascriptInterface
		public void print(String url, String jobName) {
			runOnUiThread(() -> startPrint(url, jobName));
		}

		@JavascriptInterface
		public void choosePrinter() {
			runOnUiThread(() -> withBtPermission(() -> showPrinterPicker(null, null)));
		}

		@JavascriptInterface
		public String printerName() {
			return prefs().getString(PREF_NAME, "");
		}
	}

	private SharedPreferences prefs() {
		return getSharedPreferences(PREFS, Context.MODE_PRIVATE);
	}

	private void startPrint(String url, String jobName) {
		if (!isAllowedPrintUrl(url)) {
			Toast.makeText(this, "Cannot print this page.", Toast.LENGTH_SHORT).show();
			return;
		}
		final String title = (jobName == null || jobName.trim().isEmpty()) ? "Invoice" : jobName.trim();
		String target = prefs().getString(PREF_TARGET, "");
		if (TARGET_SYSTEM.equals(target)) {
			loadForPrint(url, view -> sendToSystemPrint(view, title));
			return;
		}
		if (target.startsWith(TARGET_BT_PREFIX)) {
			String address = target.substring(TARGET_BT_PREFIX.length());
			withBtPermission(() -> printToBluetooth(address, url, title));
			return;
		}
		withBtPermission(() -> showPrinterPicker(url, title));
	}

	private boolean isAllowedPrintUrl(String url) {
		WebView mainView = getBridge() != null ? getBridge().getWebView() : null;
		if (mainView == null || url == null || url.isEmpty() || mainView.getUrl() == null) {
			return false;
		}
		Uri target = Uri.parse(url);
		Uri current = Uri.parse(mainView.getUrl());
		String scheme = target.getScheme();
		return current.getHost() != null
			&& current.getHost().equalsIgnoreCase(target.getHost())
			&& ("https".equalsIgnoreCase(scheme) || "http".equalsIgnoreCase(scheme));
	}

	private void withBtPermission(Runnable action) {
		if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.S
			&& ContextCompat.checkSelfPermission(this, Manifest.permission.BLUETOOTH_CONNECT) != PackageManager.PERMISSION_GRANTED) {
			afterBtPermission = action;
			ActivityCompat.requestPermissions(this, new String[] { Manifest.permission.BLUETOOTH_CONNECT }, REQ_BT_CONNECT);
			return;
		}
		action.run();
	}

	@Override
	public void onRequestPermissionsResult(int requestCode, @NonNull String[] permissions, @NonNull int[] grantResults) {
		super.onRequestPermissionsResult(requestCode, permissions, grantResults);
		if (requestCode != REQ_BT_CONNECT) {
			return;
		}
		Runnable next = afterBtPermission;
		afterBtPermission = null;
		if (grantResults.length > 0 && grantResults[0] == PackageManager.PERMISSION_GRANTED) {
			if (next != null) {
				next.run();
			}
		} else {
			new AlertDialog.Builder(this)
				.setTitle("Bluetooth permission needed")
				.setMessage("Allow \"Nearby devices\" for Web Work POS so it can print to your Bluetooth printer.")
				.setPositiveButton("Open settings", (d, w) -> startActivity(
					new Intent(Settings.ACTION_APPLICATION_DETAILS_SETTINGS, Uri.parse("package:" + getPackageName()))))
				.setNegativeButton("Cancel", null)
				.show();
		}
	}

	/** Lets staff pick a paired printer once; the choice is remembered. Prints right after when url is set. */
	@SuppressLint("MissingPermission")
	private void showPrinterPicker(String url, String title) {
		BluetoothAdapter adapter = BluetoothAdapter.getDefaultAdapter();
		if (adapter == null) {
			Toast.makeText(this, "This phone has no Bluetooth.", Toast.LENGTH_LONG).show();
			return;
		}
		if (!adapter.isEnabled()) {
			new AlertDialog.Builder(this)
				.setTitle("Turn on Bluetooth")
				.setMessage("Bluetooth is off. Turn it on and switch on the printer, then tap Print again.")
				.setPositiveButton("Bluetooth settings", (d, w) -> startActivity(new Intent(Settings.ACTION_BLUETOOTH_SETTINGS)))
				.setNegativeButton("Cancel", null)
				.show();
			return;
		}

		Set<BluetoothDevice> bonded = adapter.getBondedDevices();
		final List<BluetoothDevice> devices = new ArrayList<>();
		final List<String> labels = new ArrayList<>();
		if (bonded != null) {
			for (BluetoothDevice d : bonded) {
				String name = d.getName() != null ? d.getName() : d.getAddress();
				devices.add(d);
				labels.add(name);
			}
		}
		labels.add("Pair a new printer (Bluetooth settings)");
		labels.add("Other printer app (Android print dialog)");

		new AlertDialog.Builder(this)
			.setTitle(devices.isEmpty() ? "No paired printer yet" : "Choose your printer")
			.setItems(labels.toArray(new String[0]), (dialog, which) -> {
				if (which < devices.size()) {
					BluetoothDevice d = devices.get(which);
					String name = d.getName() != null ? d.getName() : d.getAddress();
					prefs().edit()
						.putString(PREF_TARGET, TARGET_BT_PREFIX + d.getAddress())
						.putString(PREF_NAME, name)
						.apply();
					Toast.makeText(this, "Printer set: " + name, Toast.LENGTH_SHORT).show();
					if (url != null) {
						printToBluetooth(d.getAddress(), url, title);
					}
				} else if (which == devices.size()) {
					startActivity(new Intent(Settings.ACTION_BLUETOOTH_SETTINGS));
				} else {
					prefs().edit()
						.putString(PREF_TARGET, TARGET_SYSTEM)
						.putString(PREF_NAME, "Android print dialog")
						.apply();
					if (url != null) {
						loadForPrint(url, view -> sendToSystemPrint(view, title));
					}
				}
			})
			.setNegativeButton("Cancel", null)
			.show();
	}

	private interface PageReady {
		void onReady(WebView view);
	}

	/** Loads the invoice in an off-screen WebView sized to the 72mm receipt width. */
	private void loadForPrint(String url, PageReady ready) {
		WebView mainView = getBridge() != null ? getBridge().getWebView() : null;
		if (mainView == null) {
			return;
		}
		releasePrintWebView();

		float density = getResources().getDisplayMetrics().density;
		int widthPx = Math.round(RECEIPT_WIDTH_MM / 25.4f * 96f * density);
		WebView pw = new WebView(this);
		printWebView = pw;
		WebSettings s = pw.getSettings();
		s.setJavaScriptEnabled(true);
		s.setDomStorageEnabled(true);
		s.setUserAgentString(mainView.getSettings().getUserAgentString());
		pw.setBackgroundColor(Color.WHITE);

		// Kept behind the app's own WebView so it renders without being seen.
		ViewGroup content = findViewById(android.R.id.content);
		content.addView(pw, 0, new FrameLayout.LayoutParams(widthPx, getResources().getDisplayMetrics().heightPixels));

		pw.setWebViewClient(new WebViewClient() {
			private boolean done = false;

			@Override
			public void onReceivedError(WebView view, WebResourceRequest request, WebResourceError error) {
				if (request.isForMainFrame() && !done) {
					done = true;
					printing = false;
					releasePrintWebView();
					Toast.makeText(MainActivity.this, "Could not load the invoice. Check internet and try again.", Toast.LENGTH_LONG).show();
				}
			}

			@Override
			public void onPageFinished(WebView view, String loadedUrl) {
				if (done || view != printWebView) {
					return;
				}
				done = true;
				// Let web fonts and the logo settle before the page is drawn.
				main.postDelayed(() -> {
					if (view == printWebView) {
						ready.onReady(view);
					}
				}, 700);
			}
		});
		pw.loadUrl(url);
	}

	private void sendToSystemPrint(WebView view, String title) {
		PrintManager pm = (PrintManager) getSystemService(Context.PRINT_SERVICE);
		if (pm == null) {
			Toast.makeText(this, "Printing is not available on this device.", Toast.LENGTH_LONG).show();
			return;
		}
		PrintDocumentAdapter adapter = view.createPrintDocumentAdapter(title);
		// 3-inch (80mm) roll; print services that do not offer it fall back to their own paper list.
		PrintAttributes.MediaSize roll80 = new PrintAttributes.MediaSize("WEBWORK_ROLL_80MM", "80mm Roll", 3150, 11690);
		PrintAttributes attrs = new PrintAttributes.Builder()
			.setMediaSize(roll80)
			.setColorMode(PrintAttributes.COLOR_MODE_MONOCHROME)
			.setMinMargins(PrintAttributes.Margins.NO_MARGINS)
			.build();
		pm.print(title, adapter, attrs);
	}

	private void printToBluetooth(String address, String url, String title) {
		if (printing) {
			Toast.makeText(this, "Already printing, please wait...", Toast.LENGTH_SHORT).show();
			return;
		}
		printing = true;
		String name = prefs().getString(PREF_NAME, "printer");
		Toast.makeText(this, "Printing to " + name + "...", Toast.LENGTH_SHORT).show();
		loadForPrint(url, view -> {
			// Grow the view to the full page height, then draw once that layout has landed.
			float density = getResources().getDisplayMetrics().density;
			int fullHeight = Math.max(1, Math.round(view.getContentHeight() * density));
			ViewGroup.LayoutParams lp = view.getLayoutParams();
			lp.height = fullHeight;
			view.setLayoutParams(lp);
			main.postDelayed(() -> {
				if (view != printWebView) {
					printing = false;
					return;
				}
				Bitmap receipt;
				try {
					receipt = drawReceipt(view);
				} catch (Throwable t) {
					printing = false;
					releasePrintWebView();
					showPrintFailed(address, url, title, "Could not prepare the invoice for printing.");
					return;
				}
				releasePrintWebView();
				printExecutor.execute(() -> {
					try {
						ThermalPrinter.print(address, receipt);
						main.post(() -> {
							printing = false;
							Toast.makeText(this, "Printed.", Toast.LENGTH_SHORT).show();
						});
					} catch (Exception e) {
						String msg = e.getMessage() != null ? e.getMessage() : "Printing failed.";
						main.post(() -> {
							printing = false;
							showPrintFailed(address, url, title, msg);
						});
					} finally {
						receipt.recycle();
					}
				});
			}, 500);
		});
	}

	/** Draws the whole page scaled to the printer's dot width. */
	private Bitmap drawReceipt(WebView view) {
		float density = getResources().getDisplayMetrics().density;
		int viewWidth = view.getWidth() > 0 ? view.getWidth() : view.getLayoutParams().width;
		int pageHeight = Math.round(view.getContentHeight() * density);
		float scale = ThermalPrinter.DOTS_WIDTH / (float) viewWidth;
		int dotsHigh = Math.min(MAX_RECEIPT_DOTS_HIGH, Math.max(1, Math.round(pageHeight * scale)));

		Bitmap bmp = Bitmap.createBitmap(ThermalPrinter.DOTS_WIDTH, dotsHigh, Bitmap.Config.ARGB_8888);
		Canvas canvas = new Canvas(bmp);
		canvas.drawColor(Color.WHITE);
		canvas.scale(scale, scale);
		view.draw(canvas);
		return bmp;
	}

	private void showPrintFailed(String address, String url, String title, String message) {
		if (isFinishing()) {
			return;
		}
		new AlertDialog.Builder(this)
			.setTitle("Print failed")
			.setMessage(message)
			.setPositiveButton("Retry", (d, w) -> withBtPermission(() -> printToBluetooth(address, url, title)))
			.setNeutralButton("Change printer", (d, w) -> withBtPermission(() -> showPrinterPicker(url, title)))
			.setNegativeButton("Cancel", null)
			.show();
	}

	private void releasePrintWebView() {
		if (printWebView == null) {
			return;
		}
		WebView pw = printWebView;
		printWebView = null;
		if (pw.getParent() instanceof ViewGroup) {
			((ViewGroup) pw.getParent()).removeView(pw);
		}
		pw.destroy();
	}

	@Override
	public void onDestroy() {
		releasePrintWebView();
		printExecutor.shutdown();
		super.onDestroy();
	}
}
