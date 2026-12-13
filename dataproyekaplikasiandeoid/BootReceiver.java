package com.dompulppob.sr;

import android.content.BroadcastReceiver;
import android.content.Context;
import android.content.Intent;

public class BootReceiver extends BroadcastReceiver {
    @Override
    public void onReceive(Context context, Intent intent) {
        if (context == null) return;
        PrefsManager prefs = new PrefsManager(context);
        if (!prefs.getSessionToken().isEmpty()) {
            DompulMonitorService.startServiceCompat(context);
        }
    }
}

