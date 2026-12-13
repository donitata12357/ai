package com.dompulppob.sr;

import android.app.Notification;
import android.app.NotificationChannel;
import android.app.NotificationManager;
import android.app.PendingIntent;
import android.content.Context;
import android.content.Intent;
import android.graphics.Color;
import android.graphics.PixelFormat;
import android.graphics.Typeface;
import android.graphics.drawable.GradientDrawable;
import android.os.Build;
import android.os.Handler;
import android.os.Looper;
import android.provider.Settings;
import android.text.TextUtils;
import android.util.TypedValue;
import android.view.Gravity;
import android.view.View;
import android.view.ViewGroup;
import android.view.WindowManager;
import android.widget.Button;
import android.widget.LinearLayout;
import android.widget.ScrollView;
import android.widget.TextView;

import com.google.firebase.messaging.FirebaseMessaging;
import com.google.firebase.messaging.FirebaseMessagingService;
import com.google.firebase.messaging.RemoteMessage;

import org.json.JSONArray;
import org.json.JSONObject;

import java.text.NumberFormat;
import java.util.Locale;
import java.util.Map;

public class DompulFirebaseMessagingService extends FirebaseMessagingService {
    public static final String CH_STOCK = "dompul_stock_ch";
    public static final String CH_PAYMENT = "dompul_payment_ch";
    public static final String DEFAULT_TOPIC = "stok_xla";

    private static View activeOverlayView = null;
    private static final Handler mainHandler = new Handler(Looper.getMainLooper());

    @Override
    public void onNewToken(String token) {
        super.onNewToken(token);
        try {
            FirebaseMessaging.getInstance().subscribeToTopic(DEFAULT_TOPIC);
            PrefsManager prefs = new PrefsManager(this);
            String uTopic = buildUserPaymentTopic(prefs.getUsername());
            if (!uTopic.isEmpty()) {
                FirebaseMessaging.getInstance().subscribeToTopic(uTopic);
            }
        } catch (Exception ignored) {}
    }

    public static String buildUserPaymentTopic(String username) {
        if (username == null) return "";
        String clean = username.trim().toLowerCase(Locale.US).replaceAll("[^a-z0-9_-]", "");
        return clean.isEmpty() ? "" : ("pay_" + clean);
    }

    @Override
    public void onMessageReceived(RemoteMessage remoteMessage) {
        super.onMessageReceived(remoteMessage);
        if (remoteMessage == null) return;

        Map<String, String> data = remoteMessage.getData();
        String type = (data != null && data.get("type") != null) ? data.get("type") : "";

        // 1. JALUR SOUNDBOX PEMBAYARAN INSTAN (FCM 0% POLLING)
        if ("payment_paid".equalsIgnoreCase(type)) {
            handlePaymentFcm(data);
            return;
        }

        // 2. JALUR NOTIFIKASI STOK MENGAMBANG 2 KOLOM (XLA V1 & XDA V2)
        String title = "⚡ Live Stok Akrab";
        String body = "Pembaruan stok tersedia di dompul.shop";
        String openCategory = "AKRAB XLA V1";
        String updatedAt = "";
        String xlaTotal = "0";
        String xdaTotal = "0";
        String xlaJson = "";
        String xdaJson = "";

        if (remoteMessage.getNotification() != null) {
            if (remoteMessage.getNotification().getTitle() != null) title = remoteMessage.getNotification().getTitle();
            if (remoteMessage.getNotification().getBody() != null) body = remoteMessage.getNotification().getBody();
        }

        if (data != null && !data.isEmpty()) {
            if (data.get("title") != null) title = data.get("title");
            if (data.get("body") != null) body = data.get("body");
            if (data.get("open_category") != null) openCategory = data.get("open_category");
            if (data.get("updated_at") != null) updatedAt = data.get("updated_at");
            if (data.get("xla_total") != null) xlaTotal = data.get("xla_total");
            if (data.get("xda_total") != null) xdaTotal = data.get("xda_total");
            if (data.get("xla_json") != null) xlaJson = data.get("xla_json");
            if (data.get("xda_json") != null) xdaJson = data.get("xda_json");
        }

        showStockNotification(title, body, openCategory);
        showFloatingDualStockPopup(title, body, updatedAt, xlaTotal, xdaTotal, xlaJson, xdaJson, openCategory);
    }

    private void handlePaymentFcm(Map<String, String> data) {
        try {
            String refId = data.get("ref_id") != null ? data.get("ref_id").trim() : "";
            String title = data.get("title") != null ? data.get("title").trim() : "Pembayaran Masuk";
            long amount = 0L;
            try {
                amount = Long.parseLong(data.get("amount") != null ? data.get("amount").trim() : "0");
            } catch (Exception ignored) {}

            if (amount <= 0) return;

            PrefsManager prefs = new PrefsManager(this);
            if (!refId.isEmpty()) {
                if (prefs.hasVoicedRef(refId)) return;
                prefs.markVoicedRef(refId);
                prefs.removePendingTicket(refId);
            }

            if (prefs.isSoundEnabled()) {
                VoicePlayer.get(this).speakAmount(amount, false);
            }

            showPaymentNotification(title, amount, refId);

            Intent b = new Intent(DompulMonitorService.ACTION_PAYMENT_DETECTED);
            b.setPackage(getPackageName());
            b.putExtra(DompulMonitorService.EXTRA_REF_ID, refId);
            b.putExtra(DompulMonitorService.EXTRA_AMOUNT, amount);
            sendBroadcast(b);
        } catch (Throwable ignored) {}
    }

    private void showPaymentNotification(String title, long amount, String refId) {
        try {
            NotificationManager nm = (NotificationManager) getSystemService(Context.NOTIFICATION_SERVICE);
            if (nm == null) return;

            if (Build.VERSION.SDK_INT >= 26) {
                NotificationChannel ch = new NotificationChannel(
                    CH_PAYMENT,
                    "Notifikasi Dana Masuk",
                    NotificationManager.IMPORTANCE_HIGH
                );
                ch.enableVibration(true);
                nm.createNotificationChannel(ch);
            }

            Intent intent = new Intent(this, MainActivity.class);
            intent.setFlags(Intent.FLAG_ACTIVITY_SINGLE_TOP | Intent.FLAG_ACTIVITY_CLEAR_TOP);
            int flags = PendingIntent.FLAG_UPDATE_CURRENT;
            if (Build.VERSION.SDK_INT >= 23) flags |= PendingIntent.FLAG_IMMUTABLE;
            PendingIntent pi = PendingIntent.getActivity(this, 1702, intent, flags);

            String rpStr = "Rp " + NumberFormat.getInstance(new Locale("id", "ID")).format(amount);
            Notification.Builder b = (Build.VERSION.SDK_INT >= 26)
                ? new Notification.Builder(this, CH_PAYMENT)
                : new Notification.Builder(this);

            b.setContentTitle(title)
                .setContentText("Dana masuk sebesar " + rpStr + (refId.isEmpty() ? "" : (" (" + refId + ")")))
                .setSmallIcon(android.R.drawable.stat_sys_download_done)
                .setPriority(Notification.PRIORITY_HIGH)
                .setAutoCancel(true)
                .setContentIntent(pi);

            nm.notify((int) (System.currentTimeMillis() & 0x7FFFFFFF), b.build());
        } catch (Exception ignored) {}
    }

    private void showFloatingDualStockPopup(
        final String title,
        final String fallbackBody,
        final String updatedAt,
        final String xlaTotal,
        final String xdaTotal,
        final String xlaJson,
        final String xdaJson,
        final String openCategory
    ) {
        if (Build.VERSION.SDK_INT >= 23 && !Settings.canDrawOverlays(this)) {
            return;
        }
        mainHandler.post(new Runnable() {
            @Override
            public void run() {
                try {
                    final WindowManager wm = (WindowManager) getSystemService(Context.WINDOW_SERVICE);
                    if (wm == null) return;

                    removeActiveOverlay(wm);

                    int screenW = getResources().getDisplayMetrics().widthPixels;
                    int cardW = Math.min(dp(356), screenW - dp(24));

                    int overlayType = (Build.VERSION.SDK_INT >= 26)
                        ? WindowManager.LayoutParams.TYPE_APPLICATION_OVERLAY
                        : WindowManager.LayoutParams.TYPE_PHONE;

                    WindowManager.LayoutParams params = new WindowManager.LayoutParams(
                        cardW,
                        WindowManager.LayoutParams.WRAP_CONTENT,
                        overlayType,
                        WindowManager.LayoutParams.FLAG_NOT_FOCUSABLE
                            | WindowManager.LayoutParams.FLAG_SHOW_WHEN_LOCKED
                            | WindowManager.LayoutParams.FLAG_TURN_SCREEN_ON,
                        PixelFormat.TRANSLUCENT
                    );
                    params.gravity = Gravity.CENTER;

                    LinearLayout root = new LinearLayout(DompulFirebaseMessagingService.this);
                    root.setOrientation(LinearLayout.VERTICAL);
                    root.setPadding(dp(12), dp(14), dp(12), dp(12));
                    GradientDrawable rootBg = new GradientDrawable();
                    rootBg.setColor(0xFFF8FAFC);
                    rootBg.setCornerRadius(dp(20));
                    rootBg.setStroke(dp(1), 0xFFCBD5E1);
                    root.setBackground(rootBg);
                    if (Build.VERSION.SDK_INT >= 21) root.setElevation(dp(16));

                    LinearLayout headerRow = new LinearLayout(DompulFirebaseMessagingService.this);
                    headerRow.setOrientation(LinearLayout.HORIZONTAL);
                    headerRow.setGravity(Gravity.CENTER_VERTICAL);
                    LinearLayout.LayoutParams lpHeader = new LinearLayout.LayoutParams(
                        ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
                    lpHeader.bottomMargin = dp(10);

                    View accentBar = new View(DompulFirebaseMessagingService.this);
                    GradientDrawable barBg = new GradientDrawable();
                    barBg.setColor(0xFF059669);
                    barBg.setCornerRadius(dp(4));
                    accentBar.setBackground(barBg);
                    LinearLayout.LayoutParams lpBar = new LinearLayout.LayoutParams(dp(4), dp(18));
                    lpBar.rightMargin = dp(8);
                    headerRow.addView(accentBar, lpBar);

                    TextView tvTitle = new TextView(DompulFirebaseMessagingService.this);
                    tvTitle.setText("Live Stok Akrab");
                    tvTitle.setTextColor(0xFF0F172A);
                    tvTitle.setTextSize(TypedValue.COMPLEX_UNIT_SP, 15);
                    tvTitle.setTypeface(Typeface.DEFAULT_BOLD);
                    headerRow.addView(tvTitle, new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 1f));

                    if (updatedAt != null && !updatedAt.isEmpty()) {
                        TextView tvTime = new TextView(DompulFirebaseMessagingService.this);
                        tvTime.setText(updatedAt);
                        tvTime.setTextColor(0xFF64748B);
                        tvTime.setTextSize(TypedValue.COMPLEX_UNIT_SP, 10);
                        headerRow.addView(tvTime);
                    }
                    root.addView(headerRow, lpHeader);

                    ScrollView scroll = new ScrollView(DompulFirebaseMessagingService.this);
                    scroll.setLayoutParams(new LinearLayout.LayoutParams(
                        ViewGroup.LayoutParams.MATCH_PARENT, dp(340)));

                    boolean hasDual = (xlaJson != null && !xlaJson.isEmpty()) || (xdaJson != null && !xdaJson.isEmpty());
                    if (hasDual) {
                        LinearLayout cols = new LinearLayout(DompulFirebaseMessagingService.this);
                        cols.setOrientation(LinearLayout.HORIZONTAL);
                        cols.setBaselineAligned(false);

                        LinearLayout leftCol = buildStockColumn("XLA V1", xlaTotal + " slot", 0xFF2563EB, xlaJson);
                        LinearLayout.LayoutParams lpLeft = new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 1f);
                        lpLeft.rightMargin = dp(5);
                        cols.addView(leftCol, lpLeft);

                        LinearLayout rightCol = buildStockColumn("XDA V2", xdaTotal + " slot", 0xFF7C3AED, xdaJson);
                        LinearLayout.LayoutParams lpRight = new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 1f);
                        lpRight.leftMargin = dp(5);
                        cols.addView(rightCol, lpRight);

                        scroll.addView(cols);
                    } else {
                        TextView tvFallback = new TextView(DompulFirebaseMessagingService.this);
                        tvFallback.setText(fallbackBody);
                        tvFallback.setTextColor(0xFF334155);
                        tvFallback.setTextSize(TypedValue.COMPLEX_UNIT_SP, 13);
                        scroll.addView(tvFallback);
                    }
                    root.addView(scroll);

                    LinearLayout btnRow = new LinearLayout(DompulFirebaseMessagingService.this);
                    btnRow.setOrientation(LinearLayout.HORIZONTAL);
                    LinearLayout.LayoutParams lpBtnRow = new LinearLayout.LayoutParams(
                        ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
                    lpBtnRow.topMargin = dp(10);

                    Button btnClose = new Button(DompulFirebaseMessagingService.this);
                    btnClose.setText("Tutup");
                    btnClose.setAllCaps(false);
                    btnClose.setTextColor(0xFF475569);
                    btnClose.setTextSize(TypedValue.COMPLEX_UNIT_SP, 12);
                    GradientDrawable closeBg = new GradientDrawable();
                    closeBg.setColor(0xFFE2E8F0);
                    closeBg.setCornerRadius(dp(12));
                    btnClose.setBackground(closeBg);
                    LinearLayout.LayoutParams lpClose = new LinearLayout.LayoutParams(0, dp(38), 1f);
                    lpClose.rightMargin = dp(6);
                    btnClose.setOnClickListener(new View.OnClickListener() {
                        @Override
                        public void onClick(View v) {
                            removeActiveOverlay(wm);
                        }
                    });
                    btnRow.addView(btnClose, lpClose);

                    Button btnOpen = new Button(DompulFirebaseMessagingService.this);
                    btnOpen.setText("Buka dompul.shop");
                    btnOpen.setAllCaps(false);
                    btnOpen.setTextColor(Color.WHITE);
                    btnOpen.setTextSize(TypedValue.COMPLEX_UNIT_SP, 12);
                    btnOpen.setTypeface(Typeface.DEFAULT_BOLD);
                    GradientDrawable openBg = new GradientDrawable();
                    openBg.setColor(0xFF2563EB);
                    openBg.setCornerRadius(dp(12));
                    btnOpen.setBackground(openBg);
                    LinearLayout.LayoutParams lpOpen = new LinearLayout.LayoutParams(0, dp(38), 1.5f);
                    btnOpen.setOnClickListener(new View.OnClickListener() {
                        @Override
                        public void onClick(View v) {
                            removeActiveOverlay(wm);
                            Intent intent = new Intent(DompulFirebaseMessagingService.this, MainActivity.class);
                            intent.setFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_SINGLE_TOP | Intent.FLAG_ACTIVITY_CLEAR_TOP);
                            intent.putExtra("open_category", openCategory);
                            startActivity(intent);
                        }
                    });
                    btnRow.addView(btnOpen, lpOpen);

                    root.addView(btnRow, lpBtnRow);

                    wm.addView(root, params);
                    activeOverlayView = root;

                    mainHandler.postDelayed(new Runnable() {
                        @Override
                        public void run() {
                            removeActiveOverlay(wm);
                        }
                    }, 30000);
                } catch (Throwable ignored) {}
            }
        });
    }

    private LinearLayout buildStockColumn(String headerTitle, String slotText, int accentColor, String jsonStr) {
        LinearLayout col = new LinearLayout(this);
        col.setOrientation(LinearLayout.VERTICAL);
        col.setPadding(dp(8), dp(8), dp(8), dp(8));
        GradientDrawable colBg = new GradientDrawable();
        colBg.setColor(Color.WHITE);
        colBg.setCornerRadius(dp(14));
        colBg.setStroke(dp(1), 0xFFE2E8F0);
        col.setBackground(colBg);

        LinearLayout head = new LinearLayout(this);
        head.setOrientation(LinearLayout.HORIZONTAL);
        head.setGravity(Gravity.CENTER_VERTICAL);
        LinearLayout.LayoutParams lpHead = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        lpHead.bottomMargin = dp(8);

        TextView tvTitle = new TextView(this);
        tvTitle.setText("● " + headerTitle);
        tvTitle.setTextColor(accentColor);
        tvTitle.setTextSize(TypedValue.COMPLEX_UNIT_SP, 11);
        tvTitle.setTypeface(Typeface.DEFAULT_BOLD);
        head.addView(tvTitle, new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 1f));

        TextView tvSlot = new TextView(this);
        tvSlot.setText(slotText);
        tvSlot.setTextColor(0xFF64748B);
        tvSlot.setTextSize(TypedValue.COMPLEX_UNIT_SP, 10);
        head.addView(tvSlot);
        col.addView(head, lpHead);

        try {
            JSONArray arr = new JSONArray(jsonStr != null && !jsonStr.isEmpty() ? jsonStr : "[]");
            for (int i = 0; i < arr.length(); i++) {
                JSONObject o = arr.optJSONObject(i);
                if (o == null) continue;
                col.addView(buildProductRow(o.optString("n", "-"), o.optInt("s", 0)));
            }
        } catch (Exception ignored) {}

        return col;
    }

    private LinearLayout buildProductRow(String name, int stock) {
        boolean ready = stock > 0;
        LinearLayout row = new LinearLayout(this);
        row.setOrientation(LinearLayout.HORIZONTAL);
        row.setGravity(Gravity.CENTER_VERTICAL);
        row.setPadding(dp(6), dp(5), dp(6), dp(5));

        GradientDrawable rowBg = new GradientDrawable();
        rowBg.setColor(0xFFF8FAFC);
        rowBg.setCornerRadius(dp(9));
        rowBg.setStroke(dp(1), 0xFFF1F5F9);
        row.setBackground(rowBg);

        LinearLayout.LayoutParams lpRow = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        lpRow.bottomMargin = dp(5);
        row.setLayoutParams(lpRow);

        View dot = new View(this);
        GradientDrawable dotBg = new GradientDrawable();
        dotBg.setShape(GradientDrawable.OVAL);
        dotBg.setColor(ready ? 0xFF10B981 : 0xFFEF4444);
        dot.setBackground(dotBg);
        LinearLayout.LayoutParams lpDot = new LinearLayout.LayoutParams(dp(6), dp(6));
        lpDot.rightMargin = dp(5);
        row.addView(dot, lpDot);

        TextView tvName = new TextView(this);
        tvName.setText(name);
        tvName.setTextColor(0xFF1E293B);
        tvName.setTextSize(TypedValue.COMPLEX_UNIT_SP, 10);
        tvName.setSingleLine(true);
        tvName.setEllipsize(TextUtils.TruncateAt.END);
        LinearLayout.LayoutParams lpName = new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 1f);
        lpName.rightMargin = dp(4);
        row.addView(tvName, lpName);

        TextView tvBadge = new TextView(this);
        tvBadge.setText(String.valueOf(stock));
        tvBadge.setTextColor(ready ? 0xFF2563EB : 0xFFEF4444);
        tvBadge.setTextSize(TypedValue.COMPLEX_UNIT_SP, 10);
        tvBadge.setTypeface(Typeface.DEFAULT_BOLD);
        tvBadge.setPadding(dp(6), dp(2), dp(6), dp(2));
        GradientDrawable badgeBg = new GradientDrawable();
        badgeBg.setColor(ready ? 0xFFEFF6FF : 0xFFFEF2F2);
        badgeBg.setCornerRadius(dp(6));
        tvBadge.setBackground(badgeBg);
        row.addView(tvBadge);

        return row;
    }

    private void removeActiveOverlay(WindowManager wm) {
        if (activeOverlayView != null && wm != null) {
            try { wm.removeView(activeOverlayView); } catch (Throwable ignored) {}
            activeOverlayView = null;
        }
    }

    private int dp(int v) {
        return (int) TypedValue.applyDimension(TypedValue.COMPLEX_UNIT_DIP, v, getResources().getDisplayMetrics());
    }

    private void showStockNotification(String title, String body, String openCategory) {
        try {
            NotificationManager nm = (NotificationManager) getSystemService(Context.NOTIFICATION_SERVICE);
            if (nm == null) return;

            if (Build.VERSION.SDK_INT >= 26) {
                NotificationChannel ch = new NotificationChannel(
                    CH_STOCK,
                    "Notifikasi Restock Akrab XLA",
                    NotificationManager.IMPORTANCE_HIGH
                );
                ch.enableVibration(true);
                nm.createNotificationChannel(ch);
            }

            Intent intent = new Intent(this, MainActivity.class);
            intent.setFlags(Intent.FLAG_ACTIVITY_SINGLE_TOP | Intent.FLAG_ACTIVITY_CLEAR_TOP);
            intent.putExtra("open_category", openCategory);

            int flags = PendingIntent.FLAG_UPDATE_CURRENT;
            if (Build.VERSION.SDK_INT >= 23) flags |= PendingIntent.FLAG_IMMUTABLE;
            PendingIntent pi = PendingIntent.getActivity(this, 1799, intent, flags);

            Notification.Builder b = (Build.VERSION.SDK_INT >= 26)
                ? new Notification.Builder(this, CH_STOCK)
                : new Notification.Builder(this);

            b.setContentTitle(title)
                .setContentText(body)
                .setStyle(new Notification.BigTextStyle().bigText(body))
                .setSmallIcon(android.R.drawable.stat_notify_more)
                .setPriority(Notification.PRIORITY_HIGH)
                .setDefaults(Notification.DEFAULT_ALL)
                .setAutoCancel(true)
                .setContentIntent(pi);

            nm.notify((int) (System.currentTimeMillis() & 0x7FFFFFFF), b.build());
        } catch (Exception ignored) {}
    }
}
