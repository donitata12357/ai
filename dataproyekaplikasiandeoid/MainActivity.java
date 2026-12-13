package com.dompulppob.sr;

import android.app.ActionBar;
import android.app.Activity;
import android.app.AlertDialog;
import android.content.BroadcastReceiver;
import android.content.Context;
import android.content.DialogInterface;
import android.content.Intent;
import android.content.IntentFilter;
import android.graphics.Color;
import android.graphics.Typeface;
import android.graphics.drawable.GradientDrawable;
import android.media.MediaScannerConnection;
import android.net.ConnectivityManager;
import android.net.NetworkInfo;
import android.net.Uri;
import android.os.Build;
import android.os.Bundle;
import android.os.Environment;
import android.os.Handler;
import android.os.Looper;
import android.os.PowerManager;
import android.provider.Settings;
import android.util.Base64;
import android.util.TypedValue;
import android.view.Gravity;
import android.view.View;
import android.view.ViewGroup;
import android.view.Window;
import android.webkit.CookieManager;
import android.webkit.JavascriptInterface;
import android.webkit.JsResult;
import android.webkit.ValueCallback;
import android.webkit.WebChromeClient;
import android.webkit.WebSettings;
import android.webkit.WebView;
import android.webkit.WebViewClient;
import android.widget.Button;
import android.widget.FrameLayout;
import android.widget.LinearLayout;
import android.widget.TextView;
import android.widget.Toast;

import com.google.firebase.messaging.FirebaseMessaging;

import org.json.JSONObject;

import java.io.File;
import java.io.FileOutputStream;
import java.lang.reflect.Method;

public class MainActivity extends Activity {
    private static final String START_URL = "https://dompul.shop/ppob/";

    private WebView webView;
    private View offlineOverlay;
    private TextView offlineSubText;
    private PrefsManager prefs;
    private final Handler mainHandler = new Handler(Looper.getMainLooper());
    private boolean pageHasError = false;
    private String lastRequestedUrl = START_URL;
    private String pendingOpenCategory = null;

    private final Runnable autoReconnectTask = new Runnable() {
        @Override
        public void run() {
            if (offlineOverlay != null && offlineOverlay.getVisibility() == View.VISIBLE) {
                if (isNetworkAvailable()) {
                    reloadWebClean();
                } else {
                    mainHandler.postDelayed(this, 3000);
                }
            }
        }
    };

    private final BroadcastReceiver paymentReceiver = new BroadcastReceiver() {
        @Override
        public void onReceive(Context context, Intent intent) {
            if (intent == null || webView == null) return;
            final String refId = intent.getStringExtra(DompulMonitorService.EXTRA_REF_ID);
            final long amount = intent.getLongExtra(DompulMonitorService.EXTRA_AMOUNT, 0L);
            if (refId == null || refId.isEmpty()) return;
            mainHandler.post(new Runnable() {
                @Override
                public void run() {
                    String safeRef = refId.replace("\\", "\\\\").replace("'", "\\'");
                    webView.evaluateJavascript(
                        "if(typeof window.__dt17OnNativePaid==='function'){window.__dt17OnNativePaid('" + safeRef + "'," + amount + ");}",
                        null
                    );
                }
            });
        }
    };

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        requestWindowFeature(Window.FEATURE_NO_TITLE);
        super.onCreate(savedInstanceState);

        ActionBar ab = getActionBar();
        if (ab != null) {
            ab.hide();
        }

        prefs = new PrefsManager(this);

        if (Build.VERSION.SDK_INT >= 21) {
            getWindow().setStatusBarColor(0xFF2563EB);
        }

        FrameLayout root = new FrameLayout(this);
        root.setLayoutParams(new FrameLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT,
            ViewGroup.LayoutParams.MATCH_PARENT
        ));
        root.setBackgroundColor(Color.WHITE);

        webView = new WebView(this);
        webView.setLayoutParams(new FrameLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT,
            ViewGroup.LayoutParams.MATCH_PARENT
        ));
        setupWebView();
        root.addView(webView);

        offlineOverlay = buildOfflineOverlay();
        offlineOverlay.setVisibility(View.GONE);
        root.addView(offlineOverlay);

        setContentView(root);

        IntentFilter payFilter = new IntentFilter(DompulMonitorService.ACTION_PAYMENT_DETECTED);
        if (Build.VERSION.SDK_INT >= 33) {
            registerReceiver(paymentReceiver, payFilter, Context.RECEIVER_NOT_EXPORTED);
        } else {
            registerReceiver(paymentReceiver, payFilter);
        }

        requestRuntimePermissionsCompat();
        requestBatteryOptimizationExemption();
        requestOverlayPermissionCompat();
        subscribeFcmTopics();

        if (!prefs.getSessionToken().isEmpty()) {
            DompulMonitorService.startServiceCompat(this);
        }

        captureOpenCategory(getIntent());
        String targetUrl = resolveUrlFromIntent(getIntent());
        lastRequestedUrl = targetUrl;
        if (isNetworkAvailable()) {
            webView.loadUrl(targetUrl);
        } else {
            showOfflineOverlay("Tidak ada koneksi internet. Menunggu jaringan kembali...");
        }
    }

    private void subscribeFcmTopics() {
        try {
            FirebaseMessaging.getInstance().subscribeToTopic(DompulFirebaseMessagingService.DEFAULT_TOPIC);
            String uTopic = DompulFirebaseMessagingService.buildUserPaymentTopic(prefs.getUsername());
            if (!uTopic.isEmpty()) {
                FirebaseMessaging.getInstance().subscribeToTopic(uTopic);
            }
        } catch (Throwable ignored) {}
    }

    private void captureOpenCategory(Intent intent) {
        if (intent != null && intent.hasExtra("open_category")) {
            String cat = intent.getStringExtra("open_category");
            if (cat != null && !cat.trim().isEmpty()) {
                pendingOpenCategory = cat.trim();
            }
        }
    }

    private void flushPendingOpenCategory() {
        if (pendingOpenCategory == null || webView == null) return;
        final String safeCat = pendingOpenCategory.replace("\\", "\\\\").replace("'", "\\'");
        pendingOpenCategory = null;
        mainHandler.postDelayed(new Runnable() {
            @Override
            public void run() {
                if (webView != null) {
                    webView.evaluateJavascript(
                        "if(typeof openCategory==='function'){openCategory('" + safeCat + "');}",
                        null
                    );
                }
            }
        }, 1200);
    }

    @Override
    protected void onNewIntent(Intent intent) {
        super.onNewIntent(intent);
        setIntent(intent);
        captureOpenCategory(intent);
        if (pendingOpenCategory != null && webView != null) {
            flushPendingOpenCategory();
        }
        String deepUrl = resolveUrlFromIntent(intent);
        if (!START_URL.equals(deepUrl)) {
            lastRequestedUrl = deepUrl;
            hideOfflineOverlay();
            webView.loadUrl(deepUrl);
        }
    }

    @Override
    protected void onResume() {
        super.onResume();
        if (webView != null) webView.onResume();
        if (offlineOverlay != null && offlineOverlay.getVisibility() == View.VISIBLE && isNetworkAvailable()) {
            reloadWebClean();
        }
    }

    @Override
    protected void onDestroy() {
        mainHandler.removeCallbacks(autoReconnectTask);
        try { unregisterReceiver(paymentReceiver); } catch (Exception ignored) {}
        if (webView != null) {
            webView.destroy();
            webView = null;
        }
        super.onDestroy();
    }

    @Override
    public void onBackPressed() {
        if (offlineOverlay != null && offlineOverlay.getVisibility() == View.VISIBLE) {
            moveTaskToBack(true);
            return;
        }
        if (webView == null) {
            moveTaskToBack(true);
            return;
        }
        webView.evaluateJavascript(
            "(typeof window.__dt17HandleBack==='function') ? window.__dt17HandleBack() : 'minimize'",
            new ValueCallback<String>() {
                @Override
                public void onReceiveValue(String value) {
                    if (value == null || !value.contains("handled")) {
                        moveTaskToBack(true);
                    }
                }
            }
        );
    }

    private String resolveUrlFromIntent(Intent intent) {
        if (intent != null && intent.getData() != null) {
            Uri uri = intent.getData();
            if ("dompulppob".equalsIgnoreCase(uri.getScheme()) && "auth".equalsIgnoreCase(uri.getHost())) {
                String q = uri.getEncodedQuery();
                if (q != null && !q.isEmpty()) {
                    return START_URL + "?" + q;
                }
            }
        }
        return START_URL;
    }

    private String buildAppGoogleLoginUrl(String rawUrl) {
        if (rawUrl == null || rawUrl.trim().isEmpty()) {
            return "https://dompul.shop/googlelogin.php?action=redirect&client=ppob_app";
        }
        String u = rawUrl.trim();
        if (u.contains("client=ppob_app")) return u;
        if (u.contains("client=ppob")) return u.replace("client=ppob", "client=ppob_app");
        return u + (u.contains("?") ? "&" : "?") + "client=ppob_app";
    }

    private void setupWebView() {
        WebSettings ws = webView.getSettings();
        ws.setJavaScriptEnabled(true);
        ws.setDomStorageEnabled(true);
        ws.setDatabaseEnabled(true);
        ws.setAllowFileAccess(true);
        ws.setLoadWithOverviewMode(true);
        ws.setUseWideViewPort(true);
        ws.setCacheMode(WebSettings.LOAD_DEFAULT);
        ws.setSupportZoom(false);
        ws.setBuiltInZoomControls(false);
        ws.setDisplayZoomControls(false);
        ws.setJavaScriptCanOpenWindowsAutomatically(true);
        ws.setMediaPlaybackRequiresUserGesture(false);
        if (Build.VERSION.SDK_INT >= 21) {
            ws.setMixedContentMode(WebSettings.MIXED_CONTENT_ALWAYS_ALLOW);
        }

        String ua = ws.getUserAgentString();
        if (ua == null) ua = "";
        ua = ua.replace("; wv", "").replace("wv", "");
        ws.setUserAgentString(ua + " DompulPPOBApp/1.1");

        CookieManager cm = CookieManager.getInstance();
        cm.setAcceptCookie(true);
        if (Build.VERSION.SDK_INT >= 21) {
            cm.setAcceptThirdPartyCookies(webView, true);
        }

        webView.setVerticalScrollBarEnabled(false);
        webView.setHorizontalScrollBarEnabled(false);
        webView.setOverScrollMode(View.OVER_SCROLL_NEVER);
        webView.addJavascriptInterface(new DompulJsBridge(), "DompulApp");
        webView.addJavascriptInterface(new AndroidShareBridge(), "AndroidShare");

        webView.setWebChromeClient(new WebChromeClient() {
            @Override
            public boolean onJsAlert(WebView view, String url, String message, final JsResult result) {
                new AlertDialog.Builder(MainActivity.this)
                    .setTitle("dompul.shop")
                    .setMessage(message)
                    .setPositiveButton("OK", new DialogInterface.OnClickListener() {
                        @Override
                        public void onClick(DialogInterface d, int w) { result.confirm(); }
                    })
                    .setCancelable(false)
                    .show();
                return true;
            }

            @Override
            public boolean onJsConfirm(WebView view, String url, String message, final JsResult result) {
                new AlertDialog.Builder(MainActivity.this)
                    .setTitle("Konfirmasi")
                    .setMessage(message)
                    .setPositiveButton("Ya", new DialogInterface.OnClickListener() {
                        @Override
                        public void onClick(DialogInterface d, int w) { result.confirm(); }
                    })
                    .setNegativeButton("Batal", new DialogInterface.OnClickListener() {
                        @Override
                        public void onClick(DialogInterface d, int w) { result.cancel(); }
                    })
                    .setOnCancelListener(new DialogInterface.OnCancelListener() {
                        @Override
                        public void onCancel(DialogInterface d) { result.cancel(); }
                    })
                    .show();
                return true;
            }
        });

        webView.setWebViewClient(new WebViewClient() {
            @Override
            @SuppressWarnings("deprecation")
            public boolean shouldOverrideUrlLoading(WebView view, String url) {
                if (url == null || url.trim().isEmpty()) return false;
                String low = url.trim().toLowerCase();

                if (low.startsWith("rawbt:")) {
                    openExternalUri(url, "Aplikasi printer RawBT belum terpasang di HP ini.");
                    return true;
                }
                if (low.startsWith("whatsapp:") || low.startsWith("tg:") || low.startsWith("tel:")
                    || low.startsWith("mailto:") || low.contains("://wa.me/")
                    || low.contains("://api.whatsapp.com/") || low.contains("://t.me/")) {
                    openExternalUri(url, "Aplikasi tujuan belum terpasang.");
                    return true;
                }
                if (low.contains("googlelogin.php") && (low.contains("action=redirect") || low.contains("action=auth") || low.contains("action=webview"))) {
                    openExternalBrowser(buildAppGoogleLoginUrl(url));
                    return true;
                }
                if (low.contains("accounts.google.com/o/oauth2") || low.contains("accounts.google.com/signin")) {
                    openExternalBrowser("https://dompul.shop/googlelogin.php?action=redirect&client=ppob_app");
                    return true;
                }
                if (low.equals("https://dompul.shop/") || low.equals("https://www.dompul.shop/")
                    || low.equals("https://dompul.shop/index.php") || low.equals("https://www.dompul.shop/index.php")) {
                    view.loadUrl(START_URL);
                    return true;
                }
                if (low.startsWith("http://") || low.startsWith("https://")) {
                    if (low.contains("dompul.shop/ppob")) {
                        lastRequestedUrl = url;
                    }
                    return false;
                }
                return false;
            }

            @Override
            public void onPageStarted(WebView view, String url, android.graphics.Bitmap favicon) {
                super.onPageStarted(view, url, favicon);
                pageHasError = false;
            }

            @Override
            public void onPageFinished(WebView view, String url) {
                super.onPageFinished(view, url);
                if (!pageHasError && url != null && url.contains("dompul.shop")) {
                    hideOfflineOverlay();
                    flushPendingOpenCategory();
                }
            }

            @Override
            @SuppressWarnings("deprecation")
            public void onReceivedError(WebView view, int errorCode, String description, String failingUrl) {
                if (failingUrl != null && failingUrl.contains("dompul.shop")) {
                    if (!isNetworkAvailable() || errorCode == ERROR_HOST_LOOKUP || errorCode == ERROR_CONNECT || errorCode == ERROR_TIMEOUT) {
                        pageHasError = true;
                        view.stopLoading();
                        showOfflineOverlay("Koneksi internet terputus atau server tidak terjangkau. Mencoba menyambung otomatis...");
                    }
                }
            }
        });
    }

    private View buildOfflineOverlay() {
        LinearLayout bg = new LinearLayout(this);
        bg.setOrientation(LinearLayout.VERTICAL);
        bg.setGravity(Gravity.CENTER);
        bg.setPadding(dp(24), dp(24), dp(24), dp(24));
        GradientDrawable grad = new GradientDrawable(
            GradientDrawable.Orientation.TL_BR,
            new int[]{0xFF2563EB, 0xFF1E40AF}
        );
        bg.setBackground(grad);

        LinearLayout card = new LinearLayout(this);
        card.setOrientation(LinearLayout.VERTICAL);
        card.setGravity(Gravity.CENTER_HORIZONTAL);
        card.setPadding(dp(24), dp(28), dp(24), dp(24));
        GradientDrawable cardBg = new GradientDrawable();
        cardBg.setColor(Color.WHITE);
        cardBg.setCornerRadius(dp(28));
        card.setBackground(cardBg);
        card.setElevation(dp(12));

        LinearLayout logoBox = new LinearLayout(this);
        logoBox.setGravity(Gravity.CENTER);
        GradientDrawable logoBg = new GradientDrawable(
            GradientDrawable.Orientation.TL_BR,
            new int[]{0xFF2563EB, 0xFF1D4ED8}
        );
        logoBg.setCornerRadius(dp(20));
        logoBox.setBackground(logoBg);
        LinearLayout.LayoutParams lpLogo = new LinearLayout.LayoutParams(dp(64), dp(64));
        lpLogo.bottomMargin = dp(16);
        logoBox.setLayoutParams(lpLogo);

        TextView logoTxt = new TextView(this);
        logoTxt.setText("D");
        logoTxt.setTextColor(Color.WHITE);
        logoTxt.setTextSize(TypedValue.COMPLEX_UNIT_SP, 28);
        logoTxt.setTypeface(Typeface.DEFAULT_BOLD);
        logoBox.addView(logoTxt);
        card.addView(logoBox);

        TextView badge = new TextView(this);
        badge.setText("KONEKSI OFFLINE");
        badge.setTextColor(0xFFB45309);
        badge.setTextSize(TypedValue.COMPLEX_UNIT_SP, 10);
        badge.setTypeface(Typeface.DEFAULT_BOLD);
        badge.setPadding(dp(12), dp(4), dp(12), dp(4));
        GradientDrawable badgeBg = new GradientDrawable();
        badgeBg.setColor(0xFFFEF3C7);
        badgeBg.setCornerRadius(dp(99));
        badge.setBackground(badgeBg);
        LinearLayout.LayoutParams lpBadge = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        lpBadge.bottomMargin = dp(10);
        badge.setLayoutParams(lpBadge);
        card.addView(badge);

        TextView title = new TextView(this);
        title.setText("Jaringan Terputus");
        title.setTextColor(0xFF111827);
        title.setTextSize(TypedValue.COMPLEX_UNIT_SP, 19);
        title.setTypeface(Typeface.DEFAULT_BOLD);
        title.setGravity(Gravity.CENTER);
        card.addView(title);

        offlineSubText = new TextView(this);
        offlineSubText.setText("Periksa koneksi data atau WiFi Anda. Aplikasi otomatis memuat ulang saat jaringan kembali.");
        offlineSubText.setTextColor(0xFF64748B);
        offlineSubText.setTextSize(TypedValue.COMPLEX_UNIT_SP, 12);
        offlineSubText.setGravity(Gravity.CENTER);
        LinearLayout.LayoutParams lpSub = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        lpSub.topMargin = dp(8);
        lpSub.bottomMargin = dp(20);
        offlineSubText.setLayoutParams(lpSub);
        card.addView(offlineSubText);

        Button retryBtn = new Button(this);
        retryBtn.setText("Coba Sambungkan Ulang");
        retryBtn.setAllCaps(false);
        retryBtn.setTextColor(Color.WHITE);
        retryBtn.setTextSize(TypedValue.COMPLEX_UNIT_SP, 13);
        retryBtn.setTypeface(Typeface.DEFAULT_BOLD);
        GradientDrawable btnBg = new GradientDrawable(
            GradientDrawable.Orientation.TL_BR,
            new int[]{0xFF2563EB, 0xFF1E40AF}
        );
        btnBg.setCornerRadius(dp(16));
        retryBtn.setBackground(btnBg);
        LinearLayout.LayoutParams lpBtn = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, dp(46));
        retryBtn.setLayoutParams(lpBtn);
        retryBtn.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                if (isNetworkAvailable()) {
                    reloadWebClean();
                } else {
                    Toast.makeText(MainActivity.this, "Masih offline, cek sinyal internet Anda", Toast.LENGTH_SHORT).show();
                }
            }
        });
        card.addView(retryBtn);

        TextView foot = new TextView(this);
        foot.setText("dompul.shop · PPOB & Akrab Center");
        foot.setTextColor(0xFF94A3B8);
        foot.setTextSize(TypedValue.COMPLEX_UNIT_SP, 10);
        LinearLayout.LayoutParams lpFoot = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        lpFoot.topMargin = dp(14);
        foot.setLayoutParams(lpFoot);
        card.addView(foot);

        LinearLayout.LayoutParams lpCard = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        bg.addView(card, lpCard);
        return bg;
    }

    private void showOfflineOverlay(final String msg) {
        mainHandler.post(new Runnable() {
            @Override
            public void run() {
                if (offlineSubText != null && msg != null) offlineSubText.setText(msg);
                if (offlineOverlay != null) offlineOverlay.setVisibility(View.VISIBLE);
                mainHandler.removeCallbacks(autoReconnectTask);
                mainHandler.postDelayed(autoReconnectTask, 3000);
            }
        });
    }

    private void hideOfflineOverlay() {
        mainHandler.post(new Runnable() {
            @Override
            public void run() {
                mainHandler.removeCallbacks(autoReconnectTask);
                if (offlineOverlay != null) offlineOverlay.setVisibility(View.GONE);
            }
        });
    }

    private void reloadWebClean() {
        pageHasError = false;
        if (webView != null) {
            webView.loadUrl(lastRequestedUrl != null ? lastRequestedUrl : START_URL);
        }
    }

    private boolean isNetworkAvailable() {
        try {
            ConnectivityManager cm = (ConnectivityManager) getSystemService(Context.CONNECTIVITY_SERVICE);
            if (cm == null) return false;
            NetworkInfo ni = cm.getActiveNetworkInfo();
            return ni != null && ni.isConnected();
        } catch (Exception e) {
            return true;
        }
    }

    private void openExternalBrowser(String url) {
        try {
            Intent i = new Intent(Intent.ACTION_VIEW, Uri.parse(url));
            i.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK);
            startActivity(i);
        } catch (Exception e) {
            Toast.makeText(this, "Tidak ada browser untuk membuka tautan", Toast.LENGTH_SHORT).show();
        }
    }

    private void openExternalUri(String uriStr, String errMsg) {
        try {
            Intent i = new Intent(Intent.ACTION_VIEW, Uri.parse(uriStr));
            i.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK);
            startActivity(i);
        } catch (Exception e) {
            Toast.makeText(this, errMsg, Toast.LENGTH_SHORT).show();
        }
    }

    private void requestRuntimePermissionsCompat() {
        if (Build.VERSION.SDK_INT < 23) return;
        try {
            Method check = Context.class.getMethod("checkSelfPermission", String.class);
            Method req = Activity.class.getMethod("requestPermissions", String[].class, int.class);
            java.util.List<String> need = new java.util.ArrayList<String>();
            if (Build.VERSION.SDK_INT < 33) {
                if ((Integer) check.invoke(this, "android.permission.WRITE_EXTERNAL_STORAGE") != 0) {
                    need.add("android.permission.WRITE_EXTERNAL_STORAGE");
                }
            }
            if (Build.VERSION.SDK_INT >= 33) {
                if ((Integer) check.invoke(this, "android.permission.POST_NOTIFICATIONS") != 0) {
                    need.add("android.permission.POST_NOTIFICATIONS");
                }
            }
            if (!need.isEmpty()) {
                req.invoke(this, need.toArray(new String[need.size()]), 1705);
            }
        } catch (Exception ignored) {}
    }

    private void requestBatteryOptimizationExemption() {
        if (Build.VERSION.SDK_INT < 23) return;
        try {
            PowerManager pm = (PowerManager) getSystemService(Context.POWER_SERVICE);
            if (pm == null) return;
            Method m = PowerManager.class.getMethod("isIgnoringBatteryOptimizations", String.class);
            boolean ignoring = (Boolean) m.invoke(pm, getPackageName());
            if (!ignoring) {
                Intent i = new Intent("android.settings.REQUEST_IGNORE_BATTERY_OPTIMIZATIONS");
                i.setData(Uri.parse("package:" + getPackageName()));
                startActivity(i);
            }
        } catch (Exception ignored) {}
    }

    private void requestOverlayPermissionCompat() {
        if (Build.VERSION.SDK_INT >= 23 && !Settings.canDrawOverlays(this)) {
            try {
                Intent i = new Intent(
                    Settings.ACTION_MANAGE_OVERLAY_PERMISSION,
                    Uri.parse("package:" + getPackageName())
                );
                startActivity(i);
            } catch (Exception ignored) {}
        }
    }

    private File writeBytesToDownload(String fileName, byte[] data) throws Exception {
        String safeName = (fileName == null || fileName.trim().isEmpty())
            ? ("dompul_" + System.currentTimeMillis() + ".bin")
            : fileName.replaceAll("[^a-zA-Z0-9._-]", "_");
        File dir = Environment.getExternalStoragePublicDirectory(Environment.DIRECTORY_DOWNLOADS);
        if (dir == null || (!dir.exists() && !dir.mkdirs()) || !dir.canWrite()) {
            dir = getExternalFilesDir(Environment.DIRECTORY_DOWNLOADS);
        }
        if (dir != null && !dir.exists()) dir.mkdirs();
        File out = new File(dir, safeName);
        FileOutputStream fos = new FileOutputStream(out);
        fos.write(data);
        fos.flush();
        fos.close();
        MediaScannerConnection.scanFile(this, new String[]{out.getAbsolutePath()}, null, null);
        return out;
    }

    private int dp(int v) {
        return (int) TypedValue.applyDimension(TypedValue.COMPLEX_UNIT_DIP, v, getResources().getDisplayMetrics());
    }

    private class DompulJsBridge {
        @JavascriptInterface
        public void saveSession(String jsonStr) {
            try {
                JSONObject o = new JSONObject(jsonStr);
                String tok = o.optString("session_token", "");
                String usr = o.optString("username", "");
                String key = o.optString("api_key", "");
                boolean snd = o.optBoolean("sound", true);
                boolean ded = o.optBoolean("is_dedicated", false);
                prefs.saveSession(tok, usr, key, snd, ded);
                subscribeFcmTopics();
                if (!tok.isEmpty()) {
                    DompulMonitorService.startServiceCompat(MainActivity.this);
                }
            } catch (Exception ignored) {}
        }

        @JavascriptInterface
        public void onLogout() {
            String uTopic = DompulFirebaseMessagingService.buildUserPaymentTopic(prefs.getUsername());
            if (!uTopic.isEmpty()) {
                try {
                    FirebaseMessaging.getInstance().unsubscribeFromTopic(uTopic);
                } catch (Throwable ignored) {}
            }
            prefs.clearSession();
            DompulMonitorService.stopServiceCompat(MainActivity.this);
        }

        @JavascriptInterface
        public void setSoundEnabled(boolean on) {
            prefs.setSoundEnabled(on);
        }

        @JavascriptInterface
        public void markVoicedRef(String refId) {
            prefs.markVoicedRef(refId);
        }

        @JavascriptInterface
        public void syncVoicedRefs(String jsonArrayStr) {
            prefs.mergeVoicedRefsJson(jsonArrayStr);
        }

        @JavascriptInterface
        public void savePendingTicket(String ticketJson) {
            prefs.savePendingTicket(ticketJson);
        }

        @JavascriptInterface
        public void removePendingTicket(String refId) {
            prefs.removePendingTicket(refId);
        }

        @JavascriptInterface
        public void speakAmount(long amount, String refId, boolean skipChime, boolean forceTest) {
            if (amount <= 0) return;
            if (!forceTest && !prefs.isSoundEnabled()) return;
            if (!forceTest && refId != null && !refId.isEmpty()) {
                prefs.markVoicedRef(refId);
            }
            VoicePlayer.get(MainActivity.this).speakAmount(amount, skipChime);
        }

        @JavascriptInterface
        public void openGoogleLogin(final String url) {
            mainHandler.post(new Runnable() {
                @Override
                public void run() {
                    openExternalBrowser(buildAppGoogleLoginUrl(url));
                }
            });
        }

        @JavascriptInterface
        public void saveBase64Image(final String dataUrl, final String fileName) {
            try {
                String b64 = dataUrl;
                int comma = b64.indexOf(',');
                if (comma >= 0) b64 = b64.substring(comma + 1);
                byte[] bytes = Base64.decode(b64, Base64.DEFAULT);
                writeBytesToDownload(fileName, bytes);
            } catch (final Exception e) {
                mainHandler.post(new Runnable() {
                    @Override
                    public void run() {
                        Toast.makeText(MainActivity.this, "Gagal menyimpan gambar", Toast.LENGTH_SHORT).show();
                    }
                });
            }
        }

        @JavascriptInterface
        public void saveTextFile(final String fileName, final String content, final String mime) {
            try {
                writeBytesToDownload(fileName, content.getBytes("UTF-8"));
            } catch (Exception e) {
                mainHandler.post(new Runnable() {
                    @Override
                    public void run() {
                        Toast.makeText(MainActivity.this, "Gagal menyimpan file", Toast.LENGTH_SHORT).show();
                    }
                });
            }
        }
    }

    private class AndroidShareBridge {
        @JavascriptInterface
        public void shareBase64(final String dataUrl) {
            mainHandler.post(new Runnable() {
                @Override
                public void run() {
                    try {
                        String b64 = dataUrl;
                        int comma = b64.indexOf(',');
                        if (comma >= 0) b64 = b64.substring(comma + 1);
                        byte[] bytes = Base64.decode(b64, Base64.DEFAULT);
                        File dir = new File(getCacheDir(), "shared_files");
                        if (!dir.exists()) dir.mkdirs();
                        String fname = "Struk_" + System.currentTimeMillis() + ".jpg";
                        File f = new File(dir, fname);
                        FileOutputStream fos = new FileOutputStream(f);
                        fos.write(bytes);
                        fos.flush();
                        fos.close();

                        Uri uri = ShareFileProvider.getUriForFileName(fname);
                        Intent share = new Intent(Intent.ACTION_SEND);
                        share.setType("image/jpeg");
                        share.putExtra(Intent.EXTRA_STREAM, uri);
                        share.addFlags(Intent.FLAG_GRANT_READ_URI_PERMISSION);
                        startActivity(Intent.createChooser(share, "Bagikan Struk"));
                    } catch (Exception e) {
                        Toast.makeText(MainActivity.this, "Gagal membagikan gambar struk", Toast.LENGTH_SHORT).show();
                    }
                }
            });
        }
    }
}
