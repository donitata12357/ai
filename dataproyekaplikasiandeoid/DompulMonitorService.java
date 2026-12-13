package com.dompulppob.sr;

import android.app.AlarmManager;
import android.app.Notification;
import android.app.NotificationManager;
import android.app.PendingIntent;
import android.app.Service;
import android.content.Context;
import android.content.Intent;
import android.content.pm.ServiceInfo;
import android.os.Build;
import android.os.IBinder;
import android.os.SystemClock;

import org.json.JSONArray;
import org.json.JSONObject;

import java.io.BufferedReader;
import java.io.InputStream;
import java.io.InputStreamReader;
import java.io.OutputStream;
import java.lang.reflect.Constructor;
import java.lang.reflect.Method;
import java.net.HttpURLConnection;
import java.net.URL;
import java.net.URLEncoder;
import java.text.NumberFormat;
import java.util.Locale;
import java.util.concurrent.Executors;
import java.util.concurrent.ScheduledExecutorService;
import java.util.concurrent.TimeUnit;

public class DompulMonitorService extends Service {
    public static final String ACTION_PAYMENT_DETECTED = "com.dompulppob.sr.PAYMENT_DETECTED";
    public static final String EXTRA_REF_ID = "ref_id";
    public static final String EXTRA_AMOUNT = "amount";

    private static final String BASE_URL = "https://dompul.shop/";
    private static final String CH_MONITOR = "dompul_monitor_ch";
    private static final String CH_ALERT = "dompul_payment_ch";
    private static final int FG_NOTIF_ID = 1701;

    private PrefsManager prefs;
    private ScheduledExecutorService scheduler;
    private volatile boolean isTickRunning = false;

    public static void startServiceCompat(Context ctx) {
        if (ctx == null) return;
        Intent i = new Intent(ctx.getApplicationContext(), DompulMonitorService.class);
        if (Build.VERSION.SDK_INT >= 26) {
            try {
                Method m = Context.class.getMethod("startForegroundService", Intent.class);
                m.invoke(ctx.getApplicationContext(), i);
                return;
            } catch (Exception ignored) {}
        }
        try {
            ctx.getApplicationContext().startService(i);
        } catch (Exception ignored) {}
    }

    public static void stopServiceCompat(Context ctx) {
        if (ctx == null) return;
        try {
            ctx.getApplicationContext().stopService(new Intent(ctx.getApplicationContext(), DompulMonitorService.class));
        } catch (Exception ignored) {}
    }

    private int getPendingIntentFlags() {
        int flags = PendingIntent.FLAG_UPDATE_CURRENT;
        if (Build.VERSION.SDK_INT >= 23) {
            flags |= PendingIntent.FLAG_IMMUTABLE;
        }
        return flags;
    }

    private void startForegroundCompat(int id, Notification notification) {
        try {
            if (Build.VERSION.SDK_INT >= 29) {
                startForeground(id, notification, ServiceInfo.FOREGROUND_SERVICE_TYPE_DATA_SYNC);
            } else {
                startForeground(id, notification);
            }
        } catch (Throwable t) {
            try {
                startForeground(id, notification);
            } catch (Throwable ignored) {}
        }
    }

    @Override
    public void onCreate() {
        super.onCreate();
        prefs = new PrefsManager(this);
        ensureNotificationChannels();
        startForegroundCompat(FG_NOTIF_ID, buildMonitorNotification());
        startPollingLoop();
    }

    @Override
    public int onStartCommand(Intent intent, int flags, int startId) {
        if (prefs == null) prefs = new PrefsManager(this);
        if (prefs.getSessionToken().isEmpty()) {
            stopSelf();
            return START_NOT_STICKY;
        }
        startForegroundCompat(FG_NOTIF_ID, buildMonitorNotification());
        startPollingLoop();
        return START_STICKY;
    }

    @Override
    public void onTaskRemoved(Intent rootIntent) {
        super.onTaskRemoved(rootIntent);
        if (prefs != null && !prefs.getSessionToken().isEmpty()) {
            scheduleRestart();
        }
    }

    @Override
    public void onDestroy() {
        stopPollingLoop();
        if (prefs != null && !prefs.getSessionToken().isEmpty()) {
            scheduleRestart();
        }
        super.onDestroy();
    }

    @Override
    public IBinder onBind(Intent intent) {
        return null;
    }

    private void scheduleRestart() {
        try {
            Intent i = new Intent(getApplicationContext(), BootReceiver.class);
            i.setAction("com.dompulppob.sr.RESTART_SERVICE");
            PendingIntent pi = PendingIntent.getBroadcast(getApplicationContext(), 1709, i, getPendingIntentFlags());
            AlarmManager am = (AlarmManager) getSystemService(Context.ALARM_SERVICE);
            if (am != null) {
                am.set(AlarmManager.ELAPSED_REALTIME_WAKEUP, SystemClock.elapsedRealtime() + 2500L, pi);
            }
        } catch (Exception ignored) {}
    }

    private synchronized void startPollingLoop() {
        if (scheduler != null && !scheduler.isShutdown()) return;
        scheduler = Executors.newSingleThreadScheduledExecutor();
        scheduler.scheduleWithFixedDelay(new Runnable() {
            @Override
            public void run() {
                if (isTickRunning) return;
                isTickRunning = true;
                try {
                    runMonitorCycle();
                } catch (Exception ignored) {
                } finally {
                    isTickRunning = false;
                }
            }
        }, 2, 15, TimeUnit.SECONDS);
    }

    private synchronized void stopPollingLoop() {
        if (scheduler != null) {
            try { scheduler.shutdownNow(); } catch (Exception ignored) {}
            scheduler = null;
        }
    }

    private void runMonitorCycle() {
        String token = prefs.getSessionToken();
        if (token.isEmpty()) {
            stopSelf();
            return;
        }
        JSONArray pending = prefs.getPendingTickets();
        if (pending != null && pending.length() > 0) {
            checkPendingTickets(token);
        }
    }

    private void checkPendingTickets(String token) {
        JSONArray tickets = prefs.getPendingTickets();
        long now = System.currentTimeMillis();
        for (int i = 0; i < tickets.length(); i++) {
            JSONObject t = tickets.optJSONObject(i);
            if (t == null) continue;
            String refId = PrefsManager.extractTicketId(t);
            if (refId.isEmpty()) continue;

            boolean isDedicated = t.optBoolean("is_dedicated", false)
                || refId.startsWith("TP1_")
                || "TOPUP_DEDICATED".equalsIgnoreCase(t.optString("kode_produk", ""));
            long created = t.optLong("time", now);
            long maxAge = isDedicated ? (35 * 60 * 1000L) : (65 * 60 * 1000L);
            if (now - created > maxAge) {
                prefs.removePendingTicket(refId);
                continue;
            }

            try {
                if (isDedicated) {
                    String url = BASE_URL + "api/dedicated_topup.php?action=check_topup&session_token="
                        + URLEncoder.encode(token, "UTF-8")
                        + "&api_key=" + URLEncoder.encode(prefs.getApiKey(), "UTF-8")
                        + "&_t=" + System.currentTimeMillis();
                    String resp = httpGet(url, token);
                    JSONObject j = new JSONObject(resp);
                    if (j.optBoolean("status", false)) {
                        if (j.optBoolean("matched", false)) {
                            long amt = t.optLong("unique_amount", t.optLong("nominal_transfer_raw", t.optLong("amount", 0)));
                            prefs.removePendingTicket(refId);
                            onPaymentConfirmed(refId, amt, "Topup Dedicated BRI Berhasil");
                        } else if (j.optBoolean("expired", false)) {
                            prefs.removePendingTicket(refId);
                        }
                    }
                } else {
                    JSONObject body = new JSONObject();
                    body.put("action", "check_indopay_status");
                    body.put("topup_id", refId);
                    String resp = httpPostEncrypted(BASE_URL + "api/sysdatabase/topup_api.php", body.toString(), token);
                    JSONObject j = new JSONObject(resp);
                    if (j.optBoolean("paid", false)) {
                        long amt = j.optLong("unique_amount", 0);
                        if (amt <= 0) amt = t.optLong("unique_amount", 0);
                        if (amt <= 0) amt = j.optLong("credit_amount", t.optLong("amount", 0));
                        prefs.removePendingTicket(refId);
                        String title = refId.startsWith("TP-QR-") ? "Pembayaran QRIS Toko Masuk" : "Topup Saldo Berhasil";
                        onPaymentConfirmed(refId, amt, title);
                    } else if (j.optBoolean("is_failed", false)) {
                        prefs.removePendingTicket(refId);
                    }
                }
            } catch (Exception ignored) {}
        }
    }

    private void onPaymentConfirmed(String refId, long amount, String title) {
        if (refId == null || refId.isEmpty() || amount <= 0) return;
        if (prefs.hasVoicedRef(refId)) return;
        prefs.markVoicedRef(refId);

        if (prefs.isSoundEnabled()) {
            VoicePlayer.get(this).speakAmount(amount, false);
        }
        showPaymentAlertNotification(title, amount, refId);

        Intent b = new Intent(ACTION_PAYMENT_DETECTED);
        b.setPackage(getPackageName());
        b.putExtra(EXTRA_REF_ID, refId);
        b.putExtra(EXTRA_AMOUNT, amount);
        sendBroadcast(b);
    }

    private String httpPostEncrypted(String urlStr, String plainJson, String sid) throws Exception {
        String encBody = CryptoHelper.encryptPayload(plainJson, sid);
        HttpURLConnection conn = (HttpURLConnection) new URL(urlStr).openConnection();
        try {
            conn.setRequestMethod("POST");
            conn.setConnectTimeout(10000);
            conn.setReadTimeout(12000);
            conn.setDoOutput(true);
            conn.setRequestProperty("Content-Type", "application/json");
            conn.setRequestProperty("User-Agent", "DompulPPOBApp/1.1 (Android)");
            conn.setRequestProperty("X-Client-Secure", "1");
            if (sid != null && !sid.isEmpty()) {
                conn.setRequestProperty("X-Session-Token", sid);
            }
            OutputStream os = conn.getOutputStream();
            os.write(encBody.getBytes("UTF-8"));
            os.flush();
            os.close();
            String raw = readStream(conn.getResponseCode() >= 400 ? conn.getErrorStream() : conn.getInputStream());
            return CryptoHelper.decryptResponseIfNeeded(raw, sid);
        } finally {
            conn.disconnect();
        }
    }

    private String httpGet(String urlStr, String sid) throws Exception {
        HttpURLConnection conn = (HttpURLConnection) new URL(urlStr).openConnection();
        try {
            conn.setRequestMethod("GET");
            conn.setConnectTimeout(10000);
            conn.setReadTimeout(12000);
            conn.setRequestProperty("User-Agent", "DompulPPOBApp/1.1 (Android)");
            conn.setRequestProperty("X-Client-Secure", "1");
            if (sid != null && !sid.isEmpty()) {
                conn.setRequestProperty("X-Session-Token", sid);
            }
            String raw = readStream(conn.getResponseCode() >= 400 ? conn.getErrorStream() : conn.getInputStream());
            return CryptoHelper.decryptResponseIfNeeded(raw, sid);
        } finally {
            conn.disconnect();
        }
    }

    private String readStream(InputStream is) throws Exception {
        if (is == null) return "";
        BufferedReader br = new BufferedReader(new InputStreamReader(is, "UTF-8"));
        StringBuilder sb = new StringBuilder();
        String line;
        while ((line = br.readLine()) != null) sb.append(line);
        br.close();
        return sb.toString();
    }

    private void ensureNotificationChannels() {
        if (Build.VERSION.SDK_INT < 26) return;
        try {
            NotificationManager nm = (NotificationManager) getSystemService(Context.NOTIFICATION_SERVICE);
            if (nm == null) return;
            Class<?> chCls = Class.forName("android.app.NotificationChannel");
            Constructor<?> ctor = chCls.getConstructor(String.class, CharSequence.class, int.class);
            Method createMethod = NotificationManager.class.getMethod("createNotificationChannel", chCls);

            Object chMon = ctor.newInstance(CH_MONITOR, "Pemantau Pembayaran Dompul", 2);
            Method setSound = chCls.getMethod("setSound", android.net.Uri.class, android.media.AudioAttributes.class);
            setSound.invoke(chMon, null, null);
            createMethod.invoke(nm, chMon);

            Object chAlert = ctor.newInstance(CH_ALERT, "Notifikasi Dana Masuk", 4);
            createMethod.invoke(nm, chAlert);
        } catch (Exception ignored) {}
    }

    private Notification buildMonitorNotification() {
        Intent openIntent = new Intent(this, MainActivity.class);
        openIntent.setFlags(Intent.FLAG_ACTIVITY_SINGLE_TOP | Intent.FLAG_ACTIVITY_CLEAR_TOP);
        PendingIntent pi = PendingIntent.getActivity(this, 0, openIntent, getPendingIntentFlags());

        Notification.Builder b = new Notification.Builder(this)
            .setContentTitle("dompul.shop PPOB Aktif")
            .setContentText("Siap menerima notifikasi pembayaran & QRIS")
            .setSmallIcon(android.R.drawable.stat_notify_sync_noanim)
            .setOngoing(true)
            .setContentIntent(pi);

        applyChannelReflection(b, CH_MONITOR);
        return b.build();
    }

    private void showPaymentAlertNotification(String title, long amount, String refId) {
        try {
            NotificationManager nm = (NotificationManager) getSystemService(Context.NOTIFICATION_SERVICE);
            if (nm == null) return;
            Intent openIntent = new Intent(this, MainActivity.class);
            openIntent.setFlags(Intent.FLAG_ACTIVITY_SINGLE_TOP | Intent.FLAG_ACTIVITY_CLEAR_TOP);
            PendingIntent pi = PendingIntent.getActivity(this, 1702, openIntent, getPendingIntentFlags());

            String rpStr = "Rp " + NumberFormat.getInstance(new Locale("id", "ID")).format(amount);
            Notification.Builder b = new Notification.Builder(this)
                .setContentTitle(title)
                .setContentText("Dana masuk sebesar " + rpStr + " (" + refId + ")")
                .setSmallIcon(android.R.drawable.stat_sys_download_done)
                .setAutoCancel(true)
                .setContentIntent(pi);

            applyChannelReflection(b, CH_ALERT);
            nm.notify((int) (System.currentTimeMillis() & 0x7FFFFFFF), b.build());
        } catch (Exception ignored) {}
    }

    private void applyChannelReflection(Notification.Builder builder, String channelId) {
        if (Build.VERSION.SDK_INT >= 26) {
            try {
                Method m = Notification.Builder.class.getMethod("setChannelId", String.class);
                m.invoke(builder, channelId);
            } catch (Exception ignored) {}
        }
    }
}
