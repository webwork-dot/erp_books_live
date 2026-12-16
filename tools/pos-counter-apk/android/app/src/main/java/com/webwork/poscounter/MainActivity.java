package com.webwork.poscounter;

import android.os.Bundle;
import android.webkit.WebSettings;
import android.webkit.WebView;

import androidx.activity.OnBackPressedCallback;
import androidx.appcompat.app.AlertDialog;

import com.getcapacitor.BridgeActivity;

public class MainActivity extends BridgeActivity {
	private AlertDialog closeDialog;

	@Override
	public void onCreate(Bundle savedInstanceState) {
		super.onCreate(savedInstanceState);
		stampUserAgent();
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
}
